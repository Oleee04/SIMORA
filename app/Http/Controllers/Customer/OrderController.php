<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use App\Models\Customer;
use App\Models\JanjiCek;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\OrderItem;
use App\Models\Percakapan;
use App\Services\EscrowService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;
use Midtrans\Transaction;

class OrderController extends Controller
{
    private function negotiatedPrices(array $productIds, ?string $buyerId = null): array
    {
        if (empty($productIds) || !$buyerId) {
            return [];
        }

        return Percakapan::where('pembeli_id', $buyerId)
            ->whereIn('id_produk', $productIds)
            ->whereNotNull('harga_kesepakatan')
            ->pluck('harga_kesepakatan', 'id_produk')
            ->map(fn ($price) => (float) $price)
            ->all();
    }

    private function unitPrice(Produk $produk, array $negotiatedPrices): float
    {
        return (float) ($negotiatedPrices[$produk->id_produk] ?? $produk->harga);
    }

    private function cancelPendingOrderAndRestoreStock(string $orderId, string $transactionStatus): bool
    {
        return DB::transaction(function () use ($orderId, $transactionStatus) {
            $order = Order::where('id_order', $orderId)->lockForUpdate()->first();
            if (!$order || $order->status_transaksi !== 'Menunggu Pembayaran') {
                return false;
            }

            $order->update([
                'status' => 'canceled',
                'status_transaksi' => $transactionStatus,
            ]);

            $items = OrderItem::where('id_order', $orderId)->get();
            foreach ($items as $item) {
                $produk = Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first();
                if (!$produk) {
                    continue;
                }

                $stok = (int) $produk->stok + (int) $item->quantity;
                $produk->update([
                    'stok' => $stok,
                    'status' => 'Tersedia',
                    'status_iklan' => 'Tayang',
                ]);
            }

            return true;
        });
    }

    public function index()
    {
        $orders = Order::with(['customer', 'payment', 'shipping', 'orderItems.produk'])
            ->orderBy('created_at', 'desc')
            ->get();

        $janjiCeks = JanjiCek::with(['produk', 'pembeli', 'penjual'])
            ->orderBy('tanggal_cek', 'desc')
            ->take(25)
            ->get();

        return view('admin.pesanan.index', compact('orders', 'janjiCeks'));
    }

    public function statusProses()
    {
        $orders = Order::with(['customer', 'payment', 'shipping', 'orderItems.produk'])
            ->whereIn('status', ['pending', 'paid', 'shipped'])
            ->orderBy('created_at', 'desc')
            ->get();

        $janjiCeks = JanjiCek::with(['produk', 'pembeli', 'penjual'])
            ->orderBy('tanggal_cek', 'desc')
            ->take(25)
            ->get();

        return view('admin.pesanan.index', compact('orders', 'janjiCeks'));
    }

    public function statusSelesai()
    {
        $orders = Order::with(['customer', 'payment', 'shipping', 'orderItems.produk'])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();

        $janjiCeks = JanjiCek::with(['produk', 'pembeli', 'penjual'])
            ->orderBy('tanggal_cek', 'desc')
            ->take(25)
            ->get();

        return view('admin.pesanan.index', compact('orders', 'janjiCeks'));
    }

    private function ensureOrderOwner(Order $order): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Anda tidak berhak mengakses pesanan ini.');
        }

        $customer = Customer::where('id_user', $user->id_user)->first();
        $ownsByCustomer = $customer && $order->id_customer === $customer->id_customer;
        $ownsByUser = $order->id_user && $order->id_user === $user->id_user;

        if (!$ownsByCustomer && !$ownsByUser) {
            abort(403, 'Anda tidak berhak mengakses pesanan ini.');
        }
    }

    public function statusDetail(string $id)
    {
        $order = Order::with(['customer.user', 'payment', 'shipping', 'orderItems.produk', 'orderItems.ulasan'])
            ->findOrFail($id);

        $isAdmin = request()->is('backend/*');

        if (!$isAdmin) {
            $this->ensureOrderOwner($order);
        }

        return view($isAdmin ? 'admin.pesanan.detail' : 'customer.pesanan.detail', [
            'judul' => 'Pesanan',
            'subJudul' => 'Detail Pesanan',
            'order' => $order,
            'isAdmin' => $isAdmin
        ]);
    }

    public function statusUpdate(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $shipping = $order->shipping;

        $validatedData = $request->validate([
            'status' => 'prohibited',
            'noresi' => 'nullable|string|max:30',
        ], [
            'status.prohibited' => 'Status pesanan berubah otomatis melalui alur pembayaran dan escrow.',
        ]);

        if (array_key_exists('noresi', $validatedData)) {
            if (!$shipping) {
                return back()->withErrors([
                    'noresi' => 'Data pengiriman untuk pesanan ini tidak ditemukan.',
                ])->withInput();
            }

            $shipping->update(['noresi' => $validatedData['noresi']]);
        }

        return redirect()->route('backend.pesanan.index')
            ->with('success', 'Nomor resi berhasil diperbarui.');
    }
    public function addToCart(string $id)
    {
        $produk = Produk::tayang()
            ->where('id_produk', $id)
            ->first();

        if (!$produk) {
            return redirect()->back()
                ->with('error', 'Motor tidak tersedia atau tidak ditemukan.');
        }

        if (!$produk->usesCart()) {
            return redirect()->route('produk.detail', $produk->id_produk)
                ->with('error', 'Motor Jual Sendiri dibeli langsung dari penjual tanpa keranjang.');
        }

        $cart = session()->get('cart', []);

        $cart[$id] = min((int) ($cart[$id] ?? 1), max(1, (int) $produk->stok));

        session()->put('cart', $cart);

        return redirect()->route('order.cart')
            ->with('success', 'Motor ditambahkan ke keranjang.');
    }

    /**
     * Sinkronisasi pilihan unit dari 3D Virtual Showroom ke Server Cart Session
     */
    public function syncShowroom(Request $request)
    {
        $rawIds = $request->input('ids', []);
        if (is_string($rawIds)) {
            $rawIds = array_filter(array_map('trim', explode(',', $rawIds)));
        }

        $replace = $request->boolean('replace', false);
        $cart = $replace ? [] : session()->get('cart', []);

        if ($request->input('action') === 'remove' && $request->filled('remove_id')) {
            unset($cart[$request->input('remove_id')]);
        } elseif (is_array($rawIds) && !empty($rawIds)) {
            foreach ($rawIds as $id) {
                $id = trim($id);
                if (empty($id)) continue;

                $produk = Produk::tayang()
                    ->where('id_produk', $id)
                    ->first();

                if ($produk && $produk->usesCart()) {
                    $cart[$id] = min((int) ($cart[$id] ?? 1), max(1, (int) $produk->stok));
                }
            }
        }

        session()->put('cart', $cart);

        if ($request->ajax() || $request->wantsJson()) {
            $cartProduk = empty($cart)
                ? collect()
                : Produk::whereIn('id_produk', array_keys($cart))->get(['id_produk', 'harga', 'stok']);
            $negotiatedPrices = $this->negotiatedPrices(array_keys($cart), Auth::user()?->id_user);

            return response()->json([
                'status'  => 'success',
                'message' => 'Motor pilihan berhasil disinkronkan ke keranjang belanja.',
                'count'   => $cartProduk->sum(fn ($produk) => min((int) ($cart[$produk->id_produk] ?? 1), max(1, (int) $produk->stok))),
                'total'   => (float) $cartProduk->sum(fn ($produk) => $this->unitPrice($produk, $negotiatedPrices) * min((int) ($cart[$produk->id_produk] ?? 1), max(1, (int) $produk->stok))),
                'cart'    => $cart
            ]);
        }

        return redirect()->route('order.cart')
            ->with('success', 'Motor pilihan showroom berhasil dimasukkan ke keranjang.');
    }

    private function generateIdOrder(?string $namaProduk = 'Order')
    {
        $namaProduk = trim($namaProduk ?? 'Order');

        if ($namaProduk === '') {
            $namaProduk = 'Order';
        }

        $words = explode(' ', $namaProduk);
        $code = '';

        if (count($words) >= 2) {
            $code .= strtoupper(substr($words[0], 0, 1));
            $code .= strtoupper(substr($words[1], 0, 1));
        } elseif (count($words) === 1) {
            $code .= strtoupper(substr($words[0], 0, 2));
        } else {
            $code = 'XX';
        }

        $prefix = 'O' . $code;

        $lastOrder = Order::where('id_order', 'like', $prefix . '%')
            ->orderBy('id_order', 'desc')
            ->first();

        $number = $lastOrder
            ? ((int) substr($lastOrder->id_order, -3)) + 1
            : 1;

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function viewCart()
    {
        $cart = session()->get('cart', []);

        $produkList = Produk::whereIn('id_produk', array_keys($cart))->get();
        $negotiatedPrices = $this->negotiatedPrices(array_keys($cart), Auth::user()?->id_user);

        return view('customer.pesanan.cart', compact('cart', 'produkList', 'negotiatedPrices'));
    }

    public function updateCart(Request $request, string $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $validated = $request->validate([
                'quantity' => 'required|integer|min:1|max:10000',
            ]);

            $produk = Produk::where('id_produk', $id)
                ->where('status', 'Tersedia')
                ->where('status_iklan', 'Tayang')
                ->firstOrFail();

            if ($validated['quantity'] > $produk->stok) {
                return redirect()->route('order.cart')
                    ->with('error', 'Jumlah melebihi stok tersedia (' . $produk->stok . ' unit).');
            }

            $cart[$id] = (int) $validated['quantity'];
            session()->put('cart', $cart);
        }

        return redirect()->route('order.cart')
            ->with('success', 'Jumlah unit di keranjang diperbarui.');
    }

    public function checkout(Request $request)
    {
        app(EscrowService::class)->releaseExpiredOrders();

        $validated = $request->validate([
            'quantities' => 'sometimes|array',
            'quantities.*' => 'required|integer|min:1|max:10000',
        ]);
        $requestedQuantities = $validated['quantities'] ?? [];
        $cart = session('cart');

        if (!$cart || count($cart) === 0) {
            return redirect()->route('order.cart')
                ->with('error', 'Keranjang kosong.');
        }

        $selectedItems = $request->input('selected_items', []);

        if (empty($selectedItems)) {
            return redirect()->route('order.cart')
                ->with('error', 'Pilih minimal satu motor untuk checkout.');
        }

        $produkList = Produk::whereIn('id_produk', $selectedItems)
            ->where('status', 'Tersedia')
            ->where('status_iklan', 'Tayang')
            ->where('stok', '>', 0)
            ->get();

        if ($produkList->count() === 0) {
            return redirect()->route('order.cart')
                ->with('error', 'Motor yang dipilih tidak tersedia atau sedang dipesan pembeli lain.');
        }

        // Aturan Wajib: Satu checkout hanya untuk satu showroom
        $showroomIds = $produkList->pluck('id_user')->filter()->unique();
        if ($showroomIds->count() > 1) {
            return redirect()->route('order.cart')
                ->with('error', 'Satu checkout hanya berlaku untuk satu showroom. Silakan pilih unit dari showroom yang sama terlebih dahulu.');
        }

        $checkoutCart = [];
        $subtotal = 0;
        $negotiatedPrices = $this->negotiatedPrices(
            $produkList->pluck('id_produk')->all(),
            Auth::user()->id_user
        );

        foreach ($produkList as $produk) {
            if (isset($cart[$produk->id_produk])) {
                $quantity = (int) ($requestedQuantities[$produk->id_produk] ?? $cart[$produk->id_produk]);
                if ($quantity > $produk->stok) {
                    return redirect()->route('order.cart')
                        ->with('error', 'Stok ' . $produk->nama_motor . ' berubah. Silakan perbarui jumlah di keranjang.');
                }
                $checkoutCart[$produk->id_produk] = $quantity;
                $subtotal += $this->unitPrice($produk, $negotiatedPrices) * $quantity;
            }
        }

        if (count($checkoutCart) === 0) {
            return redirect()->route('order.cart')
                ->with('error', 'Motor yang dipilih tidak ada di keranjang.');
        }

        session()->put('checkout_cart', $checkoutCart);
        session()->put('checkout_subtotal', $subtotal);

        return redirect()->route('order.checkout.page');
    }

    public function checkoutPage()
    {
        $cart = session('checkout_cart');

        if (!$cart || count($cart) === 0) {
            return redirect()->route('order.cart')
                ->with('error', 'Silakan pilih motor yang ingin di-checkout.');
        }

        $produkList = Produk::whereIn('id_produk', array_keys($cart))
            ->where('status', 'Tersedia')
            ->where('status_iklan', 'Tayang')
            ->where('stok', '>', 0)
            ->get();

        if ($produkList->count() === 0) {
            return redirect()->route('order.cart')
                ->with('error', 'Motor yang dipilih tidak tersedia.');
        }

        foreach ($produkList as $produk) {
            $quantity = max(1, (int) ($cart[$produk->id_produk] ?? 1));
            if ($quantity > $produk->stok) {
                return redirect()->route('order.cart')
                    ->with('error', 'Stok ' . $produk->nama_motor . ' berubah. Silakan perbarui jumlah di keranjang.');
            }
        }

        $negotiatedPrices = $this->negotiatedPrices(
            $produkList->pluck('id_produk')->all(),
            Auth::user()->id_user
        );
        $subtotal = $produkList->sum(
            fn ($produk) => $this->unitPrice($produk, $negotiatedPrices)
                * max(1, (int) ($cart[$produk->id_produk] ?? 1))
        );

        session()->put('checkout_subtotal', $subtotal);

        return view('customer.pesanan.checkout', [
            'judul' => 'Checkout',
            'produkList' => $produkList,
            'checkoutCart' => $cart,
            'negotiatedPrices' => $negotiatedPrices,
            'subtotal' => $subtotal,
        ]);
    }

    public function orderHistory()
    {
        $customer = Customer::where('id_user', Auth::id())->first();

        if (!$customer) {
            return redirect()->route('order.cart')
                ->with('error', 'Data customer tidak ditemukan. Silakan login ulang atau lengkapi akun.');
        }

        $status = ['pending', 'paid', 'shipped', 'completed', 'canceled'];

        $orders = Order::with(['payment', 'shipping', 'orderItems.produk', 'orderItems.ulasan'])
            ->where('id_customer', $customer->id_customer)
            ->whereIn('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.pesanan.history', compact('orders'));
    }

    public function removeFromCart(string $id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return redirect()->route('order.cart')
            ->with('success', 'Motor dihapus dari keranjang.');
    }

    public function selectShipping()
    {
        return redirect()->route('order.checkout.page');
    }

    public function setShipping(Request $request)
    {
        $checkoutCart = session('checkout_cart');

        if (!$checkoutCart || count($checkoutCart) === 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Data checkout tidak ditemukan. Silakan pilih motor kembali.'
                ], 422);
            }

            return redirect()->route('order.cart')
                ->with('error', 'Data checkout tidak ditemukan. Silakan pilih motor kembali.');
        }

        $request->validate([
            'nama_penerima' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
            'provinsi' => 'required',
            'kota' => 'required',
            'kode_pos' => 'required',
            'kurir' => 'required',
            'layanan' => 'required',
            'ongkir' => 'required|numeric|min:0',
            'estimasi' => 'required',
            'metode_pengiriman' => 'required|in:pickup,ekspedisi',
            'metode_pembayaran' => 'required|in:midtrans,tunai',
        ], [
            'metode_pembayaran.in' => 'Pilih pembayaran melalui Midtrans atau pembayaran langsung di showroom.',
        ]);

        if ($request->metode_pembayaran === 'tunai' && $request->metode_pengiriman !== 'pickup') {
            $message = 'Pembayaran langsung hanya tersedia untuk pesanan yang diambil di showroom.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['metode_pembayaran' => $message])->withInput();
        }

        app(EscrowService::class)->releaseExpiredOrders();

        $customer = Customer::with('user')
            ->where('id_user', Auth::id())
            ->first();

        $cart = session('checkout_cart');

        if (!$customer || !$cart || count($cart) === 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Data tidak lengkap. Silakan ulangi proses checkout.'
                ], 422);
            }

            return redirect()->route('order.cart')
                ->with('error', 'Data tidak lengkap. Silakan ulangi proses checkout.');
        }

        $ongkir = (int) $request->ongkir;

        // Transaksi atomik + lockForUpdate pada produk untuk mencegah pembelian ganda & menegakkan 1 checkout = 1 showroom
        try {
            $order = DB::transaction(function () use ($cart, $customer, $request, $ongkir) {
                $produkIds = array_keys($cart);
                $lockedProduks = Produk::whereIn('id_produk', $produkIds)
                    ->lockForUpdate()
                    ->get();

                if ($lockedProduks->count() !== count($produkIds)) {
                    throw new \RuntimeException('Sebagian unit motor tidak ditemukan.');
                }

                $showroomIds = $lockedProduks->pluck('id_user')->filter()->unique();
                if ($showroomIds->count() !== 1) {
                    throw new \RuntimeException('Satu checkout hanya diperbolehkan untuk satu showroom.');
                }

                $negotiatedPrices = Percakapan::where('pembeli_id', $customer->id_user)
                    ->whereIn('id_produk', $produkIds)
                    ->whereNotNull('harga_kesepakatan')
                    ->lockForUpdate()
                    ->pluck('harga_kesepakatan', 'id_produk')
                    ->map(fn ($price) => (float) $price)
                    ->all();

                $subtotal = 0;
                foreach ($lockedProduks as $p) {
                    $quantity = max(1, (int) ($cart[$p->id_produk] ?? 1));
                    if ($p->status !== 'Tersedia' || $p->status_iklan !== 'Tayang' || $quantity > (int) $p->stok) {
                        throw new \RuntimeException('Stok "' . $p->nama_motor . '" tidak mencukupi. Silakan perbarui keranjang.');
                    }
                    $subtotal += (float) ($negotiatedPrices[$p->id_produk] ?? $p->harga) * $quantity;
                }

                $penjualId = (string) $showroomIds->first();
                $total = $subtotal + $ongkir;
                $firstProduk = $lockedProduks->first();
                $id_order = $this->generateIdOrder($firstProduk->nama_motor ?? 'Order');

                $order = Order::create([
                    'id_order' => $id_order,
                    'id_customer' => $customer->id_customer,
                    'id_user' => Auth::id(),
                    'penjual_id' => $penjualId,
                    'status' => 'pending',
                    'status_transaksi' => 'Menunggu Pembayaran',
                    'subtotal' => $subtotal,
                    'total' => $total,
                    'expired_at' => now()->addHours(24),
                ]);

                if ($request->metode_pembayaran === 'tunai') {
                    Payment::create([
                        'id_order' => $id_order,
                        'metode' => 'tunai',
                        'status' => 'pending',
                        'no_invoice' => '',
                        'snap_token' => null,
                        'paid_at' => null,
                    ]);
                }

                Shipping::create([
                    'id_order' => $id_order,
                    'nama_penerima' => $request->nama_penerima,
                    'no_hp' => $request->no_hp,
                    'alamat' => $request->alamat,
                    'provinsi' => $request->provinsi,
                    'kota' => $request->kota,
                    'kode_pos' => $request->kode_pos,
                    'kurir' => $request->kurir,
                    'layanan' => $request->layanan,
                    'ongkir' => $ongkir,
                    'estimasi' => $request->estimasi,
                    'status' => 'belum dikirim',
                ]);

                foreach ($lockedProduks as $produk) {
                    $quantity = max(1, (int) ($cart[$produk->id_produk] ?? 1));
                    $remainingStock = (int) $produk->stok - $quantity;

                    OrderItem::create([
                        'id_order' => $id_order,
                        'id_produk' => $produk->id_produk,
                        'quantity' => $quantity,
                        'harga' => $negotiatedPrices[$produk->id_produk] ?? $produk->harga,
                    ]);

                    // Reserve inventory immediately so parallel checkouts cannot oversell.
                    $produk->update([
                        'stok' => $remainingStock,
                        'status' => $remainingStock > 0 ? 'Tersedia' : 'Dipesan',
                        'status_iklan' => $remainingStock > 0 ? 'Tayang' : 'Dipesan',
                    ]);
                }

                return $order;
            });
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }
            return redirect()->route('order.cart')->with('error', $e->getMessage());
        }

        $id_order = $order->id_order;
        $total = $order->total;
        $order->load(['customer.user', 'shipping', 'orderItems.produk']);

        if ($request->metode_pembayaran === 'tunai') {
            $this->clearCheckoutSession($cart);
            $message = 'Pesanan dibuat. Silakan bayar langsung di showroom; status lunas akan dikonfirmasi oleh showroom.';

            if ($request->expectsJson()) {
                return response()->json([
                    'payment_type' => 'tunai',
                    'id_order' => $id_order,
                    'redirect_url' => route('order.history'),
                    'message' => $message,
                ]);
            }

            return redirect()->route('order.history')->with('success', $message);
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $orderIdMidtrans = $id_order . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderIdMidtrans,
                'gross_amount' => (int) $total,
            ],
            'customer_details' => [
                'first_name' => $customer->user->nama ?? $request->nama_penerima ?? 'Pelanggan',
                'email' => $customer->user->email ?? 'user@example.com',
                'phone' => $customer->user->hp ?? $request->no_hp ?? '',
            ],
            'callbacks' => [
                'finish' => route('order.complete'),
                'unfinish' => route('order.history'),
                'error' => route('order.history'),
            ],
        ];

        try {
            $snapTransaction = Snap::createTransaction($params);
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap gagal membuat transaksi: ' . $e->getMessage(), ['id_order' => $id_order]);
            $this->cancelPendingOrderAndRestoreStock($id_order, 'Dibatalkan');

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Gagal terhubung ke layanan pembayaran Midtrans Sandbox. Silakan coba lagi.',
                ], 502);
            }

            return redirect()->route('order.checkout.page')
                ->with('error', 'Gagal terhubung ke layanan pembayaran Midtrans Sandbox. Silakan coba lagi.');
        }

        Payment::create([
            'id_order' => $id_order,
            'metode' => 'midtrans',
            'status' => 'pending',
            'no_invoice' => $orderIdMidtrans,
            'snap_token' => $snapTransaction->token,
            'paid_at' => null,
        ]);

        $this->clearCheckoutSession($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'payment_type' => 'midtrans',
                'id_order' => $id_order,
                'snap_token' => $snapTransaction->token,
                'finish_url' => route('order.complete'),
                'history_url' => route('order.history'),
                'update_payment_method_url' => route('order.updatePaymentMethod', $id_order),
                'message' => 'Unit dikunci untuk Anda selama 24 jam. Silakan selesaikan pembayaran melalui Midtrans.'
            ]);
        }

        return redirect()->route('order.history')
            ->with('success', 'Pesanan dibuat dan unit dikunci. Silakan selesaikan pembayaran melalui Midtrans.');
    }

    public function selectPayment()
    {
        return redirect()->route('order.checkout.page');
    }

    private function clearCheckoutSession(array $cart): void
    {
        $currentCart = session()->get('cart', []);

        foreach (array_keys($cart) as $idProdukCheckout) {
            unset($currentCart[$idProdukCheckout]);
        }

        if (count($currentCart) > 0) {
            session()->put('cart', $currentCart);
        } else {
            session()->forget('cart');
        }

        session()->forget(['checkout_cart', 'checkout_subtotal', 'shipping']);
    }

    public function updatePaymentMethod(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $this->ensureOrderOwner($order);

        $request->merge([
            'metode' => strtolower(trim((string) $request->input('metode'))),
        ]);
        $validated = $request->validate([
            'metode' => 'required|string|max:50|not_in:tunai,cash',
        ]);

        $payment = Payment::where('id_order', $id)->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Data pembayaran tidak ditemukan.'
            ], 404);
        }

        if (in_array(strtolower($payment->metode), ['tunai', 'cash'], true)) {
            return response()->json([
                'message' => 'Metode pembayaran langsung tidak dapat diubah setelah pesanan dibuat.'
            ], 409);
        }

        $payment->metode = $validated['metode'];
        $payment->save();

        return response()->json([
            'message' => 'Metode pembayaran berhasil diperbarui.',
            'metode' => $payment->metode,
        ]);
    }

    private function detectPaymentMethodFromMidtrans(Request $request): ?string
    {
        $vaNumbers = $request->input('va_numbers');

        if (is_array($vaNumbers) && count($vaNumbers) > 0) {
            $bank = $vaNumbers[0]['bank'] ?? null;

            if ($bank) {
                return strtolower($bank);
            }
        }

        if ($request->filled('permata_va_number')) {
            return 'permata';
        }

        if ($request->filled('bill_key') && $request->filled('biller_code')) {
            return 'mandiri';
        }

        if ($request->filled('payment_type')) {
            return strtolower($request->payment_type);
        }

        return null;
    }

    public function callback(Request $request)
    {
        Log::info('Midtrans Callback Diterima:', $request->all());

        $serverKey = config('midtrans.server_key');

        $signatureKey = hash(
            'sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if ($signatureKey !== $request->signature_key) {
            Log::warning('Midtrans signature tidak valid.');

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $realOrderId = explode('-', $request->order_id)[0];

        $order = Order::with(['customer', 'payment', 'orderItems.produk'])
            ->find($realOrderId);

        if (!$order) {
            Log::error('Order tidak ditemukan: ' . $realOrderId);

            return response()->json(['message' => 'Order not found'], 404);
        }

        $payment = Payment::where('no_invoice', $request->order_id)->first();

        if (!$payment) {
            $payment = Payment::where('id_order', $realOrderId)->first();
        }

        if (!$payment) {
            Log::error('Payment record tidak ditemukan untuk order: ' . $realOrderId);

            return response()->json(['message' => 'Payment record not found'], 404);
        }

        if ($request->filled('transaction_id')) {
            $payment->midtrans_transaction_id = $request->input('transaction_id');
        }

        $detectedMethod = $this->detectPaymentMethodFromMidtrans($request);

        if ($detectedMethod) {
            $payment->metode = $detectedMethod;
        }

        if ($payment->isDirty()) {
            $payment->save();
        }

        if ($payment->status === 'refunded') {
            Log::info("Notifikasi Midtrans diabaikan untuk order {$order->id_order} karena pembayaran sudah direfund.");

            return response()->json(['message' => 'Payment already refunded']);
        }

        $status = $request->transaction_status;
        $fraudStatus = $request->fraud_status ?? null;
        $escrow = app(EscrowService::class);

        if ($status === 'settlement' || ($status === 'capture' && ($fraudStatus === null || $fraudStatus === 'accept'))) {
            $escrowed = $escrow->recordSuccessfulPayment($order, 'MIDTRANS');

            $payment->status = 'paid';
            $payment->paid_at = $payment->paid_at ?? now();
            $payment->save();

            if ($escrowed) {
                Log::info("Order {$order->id_order} diverifikasi Midtrans & dana ditahan di escrow SIMORA.");
            } else {
                Log::warning("Pembayaran order {$order->id_order} terverifikasi setelah order ditutup; perlu pemeriksaan Admin.");
            }
        } elseif ($status === 'pending') {
            Log::info("Callback pending diterima untuk order {$order->id_order}.");
        } elseif (in_array($status, ['deny', 'cancel', 'expire'], true)) {
            $canceled = $this->cancelPendingOrderAndRestoreStock(
                $realOrderId,
                $status === 'expire' ? 'Kedaluwarsa' : 'Dibatalkan'
            );
            if ($canceled) {
                $payment->status = $status === 'expire' ? 'expired' : 'failed';
                $payment->save();
            }
        }

        return response()->json(['message' => 'Callback processed']);
    }

    public function complete()
    {
        return redirect()->route('order.history')
            ->with('success', 'Terima kasih! Pesanan Anda sudah masuk.');
    }

    /**
     * Sinkronisasi status pembayaran secara aman di server melalui Midtrans Sandbox Status API.
     * Tidak pernah mempercayai input klien untuk melunasi order secara sepihak.
     */
    public function forcePaid(Request $request, string $id)
    {
        $order = Order::with(['orderItems.produk'])->findOrFail($id);
        $this->ensureOrderOwner($order);

        $payment = Payment::where('id_order', $id)->first();
        if (!$payment || empty($payment->no_invoice)) {
            return response()->json(['message' => 'Data pembayaran tidak ditemukan.'], 404);
        }
        if ($payment->status === 'refunded') {
            return response()->json(['message' => 'Pembayaran ini sudah direfund dan tidak dapat ditandai lunas lagi.'], 409);
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false;

        try {
            $statusResp = (object) Transaction::status($payment->no_invoice);
            $txStatus = $statusResp->transaction_status ?? 'pending';
            $fraudStatus = $statusResp->fraud_status ?? null;

            if ($txStatus === 'settlement' || ($txStatus === 'capture' && ($fraudStatus === null || $fraudStatus === 'accept'))) {
                $escrowed = app(EscrowService::class)->recordSuccessfulPayment($order, 'MIDTRANS_SYNC');
                $payment->status = 'paid';
                $payment->paid_at = $payment->paid_at ?? now();
                if (!empty($statusResp->transaction_id)) {
                    $payment->midtrans_transaction_id = $statusResp->transaction_id;
                }
                if (!empty($statusResp->payment_type)) {
                    $payment->metode = $statusResp->payment_type;
                }
                $payment->save();
                $order->refresh();

                if (!$escrowed) {
                    return response()->json([
                        'message' => 'Pembayaran terverifikasi, tetapi dana belum ditahan di escrow dan pesanan masuk antrean pemeriksaan Admin.',
                        'id_order' => $order->id_order,
                        'order_status' => $order->status_transaksi,
                        'payment_status' => $payment->status,
                    ], 202);
                }

                return response()->json([
                    'message' => 'Pembayaran terverifikasi oleh server Midtrans dan dana ditahan di escrow SIMORA.',
                    'id_order' => $order->id_order,
                    'order_status' => $order->status_transaksi,
                    'payment_status' => $payment->status,
                ]);
            }

            return response()->json([
                'message' => 'Status Midtrans saat ini: ' . $txStatus . '. Menunggu penyelesaian pembayaran.',
                'id_order' => $order->id_order,
                'order_status' => $order->status_transaksi,
                'payment_status' => $payment->status,
            ], 202);
        } catch (\Throwable $e) {
            Log::warning('Midtrans status sync gagal: ' . $e->getMessage());
            return response()->json([
                'message' => 'Menunggu verifikasi notifikasi dari server Midtrans.',
                'id_order' => $order->id_order,
                'order_status' => $order->status_transaksi,
            ], 202);
        }
    }

    public function formOrderProses()
    {
        return $this->laporanPenjualan();
    }

    public function cetakOrderProses(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_awal.required' => 'Tanggal Awal harus diisi.',
            'tanggal_akhir.required' => 'Tanggal Akhir harus diisi.',
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.',
        ]);

        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $orders = Order::with(['customer', 'payment', 'shipping', 'user', 'orderItems.produk'])
            ->whereIn('status', ['paid', 'shipped'])
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->orderBy('id_order', 'desc')
            ->get();

        return view('admin.pesanan.cetaklaporanpenjualan', [
            'orders' => $orders,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'totalPendapatan' => $orders->sum('total'),
        ]);
    }

    public function laporanPenjualan()
    {
        $tanggalAwal = session('laporan_tanggal_awal');
        $tanggalAkhir = session('laporan_tanggal_akhir');

        $query = Order::with(['customer', 'user', 'orderItems.produk'])
            ->whereIn('status', ['paid', 'shipped', 'completed']);

        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereDate('created_at', '>=', $tanggalAwal)
                ->whereDate('created_at', '<=', $tanggalAkhir);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $totalTransaksiSelesai = $orders->count();

        $jumlahMotorTerjual = $orders->sum(function ($order) {
            return $order->orderItems->sum('quantity');
        });

        $totalPendapatan = $orders->sum('total');

        return view('admin.pesanan.laporanpenjualan', [
            'judul' => 'Laporan',
            'subJudul' => 'Laporan Penjualan',
            'orders' => $orders,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'totalTransaksiSelesai' => $totalTransaksiSelesai,
            'jumlahMotorTerjual' => $jumlahMotorTerjual,
            'totalPendapatan' => $totalPendapatan,
        ]);
    }

    public function filterLaporanPenjualan(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir tidak boleh sebelum Tanggal Awal.',
        ]);

        session([
            'laporan_tanggal_awal' => $request->tanggal_awal,
            'laporan_tanggal_akhir' => $request->tanggal_akhir,
        ]);

        return redirect()->route('backend.laporan.penjualan');
    }

    public function resetLaporanPenjualan()
    {
        session()->forget([
            'laporan_tanggal_awal',
            'laporan_tanggal_akhir',
        ]);

        return redirect()->route('backend.laporan.penjualan');
    }

    public function cetakLaporanPenjualan()
    {
        $tanggalAwal = session('laporan_tanggal_awal');
        $tanggalAkhir = session('laporan_tanggal_akhir');

        $query = Order::with(['customer', 'user', 'orderItems.produk'])
            ->whereIn('status', ['paid', 'shipped', 'completed']);

        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereDate('created_at', '>=', $tanggalAwal)
                ->whereDate('created_at', '<=', $tanggalAkhir);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $totalPendapatan = $orders->sum('total');

        return view('admin.pesanan.cetaklaporanpenjualan', [
            'orders' => $orders,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'totalPendapatan' => $totalPendapatan,
        ]);
    }
    public function cetakOrderSelesai(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $order = Order::with(['customer', 'payment', 'shipping', 'user'])
            ->where('status', 'completed')
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->orderBy('id_order', 'desc')
            ->get();

        $totalPendapatan = $order->sum('total');

        return view('admin.pesanan.cetakselesai', [
            'judul' => 'Laporan',
            'subJudul' => 'Laporan Pesanan Selesai',
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'order' => $order,
            'totalPendapatan' => $totalPendapatan
        ]);
    }

    public function invoiceBackend(string $id)
    {
        $order = Order::with(['customer.user', 'payment', 'shipping', 'orderItems.produk'])
            ->findOrFail($id);

        return view('admin.pesanan.invoice', [
            'judul' => 'Pesanan',
            'subJudul' => 'Invoice',
            'order' => $order,
        ]);
    }

    public function invoiceFrontend(string $id)
    {
        $order = Order::with(['customer.user', 'payment', 'shipping', 'orderItems.produk'])
            ->findOrFail($id);

        $this->ensureOrderOwner($order);

        return view('customer.pesanan.invoice', [
            'order' => $order,
        ]);
    }
}