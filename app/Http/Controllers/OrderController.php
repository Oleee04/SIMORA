<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\JanjiCek;
use App\Models\Order;
use App\Models\Produk;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'payment', 'shipping', 'orderItems.produk'])
            ->orderBy('created_at', 'desc')
            ->get();

        $janjiCeks = JanjiCek::with(['produk', 'pembeli', 'penjual'])
            ->orderBy('tanggal_cek', 'desc')
            ->take(25)
            ->get();

        return view('backend.v_pesanan.index', compact('orders', 'janjiCeks'));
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

        return view('backend.v_pesanan.index', compact('orders', 'janjiCeks'));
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

        return view('backend.v_pesanan.index', compact('orders', 'janjiCeks'));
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

        return view($isAdmin ? 'backend.v_pesanan.detail' : 'v_order.detail', [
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

        $rules = [];

        if ($request->status != $order->status) {
            $rules['status'] = 'required|in:pending,paid,shipped,completed,canceled';
        }

        $validatedData = $request->validate($rules);

        if (isset($validatedData['status'])) {
            $order->status = $validatedData['status'];
            $order->save();
        }

        if ($shipping && $request->filled('noresi')) {
            $shipping->update([
                'noresi' => $request->noresi,
            ]);
        }

        return redirect()->route('backend.pesanan.index')
            ->with('success', 'Data berhasil diperbaharui');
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

        // Motor bekas hanya 1 unit, jadi quantity tetap 1.
        $cart[$id] = 1;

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
                    $cart[$id] = 1;
                }
            }
        }

        session()->put('cart', $cart);

        if ($request->ajax() || $request->wantsJson()) {
            $cartProduk = empty($cart)
                ? collect()
                : Produk::whereIn('id_produk', array_keys($cart))->get(['id_produk', 'harga']);

            return response()->json([
                'status'  => 'success',
                'message' => 'Motor pilihan berhasil disinkronkan ke keranjang belanja.',
                'count'   => $cartProduk->count(),
                'total'   => (float) $cartProduk->sum('harga'),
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

        return view('v_order.cart', compact('cart', 'produkList'));
    }

    public function updateCart(Request $request, string $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id] = 1;
            session()->put('cart', $cart);
        }

        return redirect()->route('order.cart')
            ->with('success', 'Data keranjang diperbarui.');
    }

    public function checkout(Request $request)
    {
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
            ->get();

        if ($produkList->count() === 0) {
            return redirect()->route('order.cart')
                ->with('error', 'Motor yang dipilih tidak tersedia.');
        }

        $checkoutCart = [];
        $subtotal = 0;

        foreach ($produkList as $produk) {
            if (isset($cart[$produk->id_produk])) {
                $checkoutCart[$produk->id_produk] = 1;
                $subtotal += $produk->harga;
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
            ->get();

        if ($produkList->count() === 0) {
            return redirect()->route('order.cart')
                ->with('error', 'Motor yang dipilih tidak tersedia.');
        }

        $subtotal = $produkList->sum('harga');

        session()->put('checkout_subtotal', $subtotal);

        return view('v_order.checkout', [
            'judul' => 'Checkout',
            'produkList' => $produkList,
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

        return view('v_order.history', compact('orders'));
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
            'metode_pembayaran' => 'required|in:tunai,midtrans',
        ]);

        if ($request->metode_pengiriman === 'ekspedisi' && $request->metode_pembayaran === 'tunai') {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Pembayaran tunai hanya tersedia untuk pengambilan langsung di showroom.'
                ], 422);
            }

            return redirect()->route('order.checkout.page')
                ->with('error', 'Pembayaran tunai hanya tersedia untuk pengambilan langsung di showroom.');
        }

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

        $metodePembayaran = $request->metode_pembayaran;
        $metodePengiriman = $request->metode_pengiriman;

        $subtotal = 0;

        foreach ($cart as $id => $qty) {
            $produk = Produk::find($id);

            if (!$produk) {
                session()->forget("checkout_cart.$id");
                continue;
            }

            $subtotal += $produk->harga;
        }

        if ($subtotal <= 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Produk tidak valid atau checkout kosong.'
                ], 422);
            }

            return redirect()->route('order.cart')
                ->with('error', 'Produk tidak valid atau checkout kosong.');
        }

        $ongkir = (int) $request->ongkir;
        $total = $subtotal + $ongkir;

        $firstProdukId = array_key_first($cart);
        $firstProduk = Produk::find($firstProdukId);

        $namaProduk = $firstProduk && !empty($firstProduk->nama_motor)
            ? $firstProduk->nama_motor
            : 'Order';

        $id_order = $this->generateIdOrder($namaProduk);

        /*
        |--------------------------------------------------------------------------
        | MODE SIMULASI
        |--------------------------------------------------------------------------
        | Tunai dan Midtrans langsung dianggap paid.
        | Produk langsung berubah dari Tersedia menjadi Terjual.
        |
        | Ambil di Showroom:
        | - order.status = completed
        | - shipping.status = sampai
        |
        | Kirim via Ekspedisi:
        | - order.status = paid
        | - shipping.status = belum dikirim
        */
        $order = Order::create([
            'id_order' => $id_order,
            'id_customer' => $customer->id_customer,
            'id_user' => Auth::id(),
            'status' => $metodePengiriman === 'pickup' ? 'completed' : 'paid',
            'subtotal' => $subtotal,
            'total' => $total,
        ]);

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
            'status' => $metodePengiriman === 'pickup' ? 'sampai' : 'belum dikirim',
        ]);

        foreach ($cart as $id => $qty) {
            $produk = Produk::find($id);

            if ($produk) {
                OrderItem::create([
                    'id_order' => $id_order,
                    'id_produk' => $produk->id_produk,
                    'quantity' => 1,
                    'harga' => $produk->harga,
                ]);
            }
        }

        $order->load(['customer.user', 'shipping', 'orderItems.produk']);

        foreach ($order->orderItems as $item) {
            if ($item->produk) {
                $item->produk->update([
                    'status' => 'Terjual'
                ]);
            }
        }

        if ($metodePembayaran === 'tunai') {
            Payment::create([
                'id_order' => $id_order,
                'metode' => 'tunai',
                'status' => 'paid',
                'no_invoice' => $id_order,
                'snap_token' => null,
                'paid_at' => now(),
            ]);

            $this->clearCheckoutSession($cart);

            if ($request->expectsJson()) {
                return response()->json([
                    'payment_type' => 'tunai',
                    'redirect_url' => route('order.history'),
                    'message' => 'Pesanan tunai berhasil dibuat. Status pembayaran sudah tercatat lunas.'
                ]);
            }

            return redirect()->route('order.history')
                ->with('success', 'Pesanan tunai berhasil dibuat. Status pembayaran sudah tercatat lunas.');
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
            $order->update(['status' => 'pending']);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Gagal terhubung ke layanan pembayaran Midtrans. Silakan coba lagi atau pilih pembayaran tunai.',
                ], 502);
            }

            return redirect()->route('order.checkout.page')
                ->with('error', 'Gagal terhubung ke layanan pembayaran Midtrans. Silakan coba lagi atau pilih pembayaran tunai.');
        }

        Payment::create([
            'id_order' => $id_order,
            'metode' => 'midtrans',
            'status' => 'paid',
            'no_invoice' => $orderIdMidtrans,
            'snap_token' => $snapTransaction->token,
            'paid_at' => now(),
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
                'message' => 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran melalui Midtrans.'
            ]);
        }

        return redirect()->route('order.history')
            ->with('success', 'Pesanan Midtrans berhasil dibuat. Status pembayaran sudah tercatat lunas.');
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

        $request->validate([
            'metode' => 'required|string|max:50',
        ]);

        $payment = Payment::where('id_order', $id)->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Data pembayaran tidak ditemukan.'
            ], 404);
        }

        $payment->metode = strtolower($request->metode);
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

        $detectedMethod = $this->detectPaymentMethodFromMidtrans($request);

        if ($detectedMethod) {
            $payment->metode = $detectedMethod;
        }

        $status = $request->transaction_status;

        if (in_array($status, ['capture', 'settlement'])) {
            if ($order->status !== 'paid' && $order->status !== 'completed') {
                foreach ($order->orderItems as $item) {
                    if ($item->produk) {
                        $item->produk->update([
                            'status' => 'Terjual'
                        ]);
                    }
                }
            }

            if ($order->status !== 'completed') {
                $order->status = 'paid';
            }

            $payment->status = 'paid';
            $payment->paid_at = now();

            Log::info("Order {$order->id_order} berhasil dibayar");
        } elseif ($status === 'pending') {
            Log::info("Callback pending diterima untuk order {$order->id_order}, status simulasi tetap {$order->status}");
        } elseif (in_array($status, ['deny', 'cancel', 'expire'])) {
            Log::info("Callback {$status} diterima untuk order {$order->id_order}, status simulasi tetap {$order->status}");
        }

        $order->save();
        $payment->save();

        Log::info("Status order {$order->id_order} => {$order->status}");
        Log::info("Status payment {$payment->id_payments} => {$payment->status}");

        return response()->json(['message' => 'Callback processed']);
    }

    public function complete()
    {
        return redirect()->route('order.history')
            ->with('success', 'Terima kasih! Pesanan Anda sudah masuk.');
    }

    public function forcePaid(Request $request, string $id)
    {
        $order = Order::with(['orderItems.produk'])->findOrFail($id);
        $this->ensureOrderOwner($order);

        $payment = Payment::where('id_order', $id)->first();

        if (!$payment) {
            return response()->json([
                'message' => 'Payment tidak ditemukan',
                'id_order' => $id
            ], 404);
        }

        foreach ($order->orderItems as $item) {
            if ($item->produk) {
                $item->produk->update([
                    'status' => 'Terjual'
                ]);
            }
        }

        if ($order->status !== 'completed') {
            $order->status = 'paid';
        }

        $order->save();

        $payment->status = 'paid';
        $payment->paid_at = now();

        if ($request->filled('payment_type')) {
            $payment->metode = $request->payment_type;
        }

        $payment->save();

        return response()->json([
            'message' => 'Pembayaran berhasil diperbarui',
            'id_order' => $order->id_order,
            'order_status' => $order->status,
            'payment_status' => $payment->status,
        ]);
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

        return view('backend.v_pesanan.cetaklaporanpenjualan', [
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

        return view('backend.v_pesanan.laporanpenjualan', [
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

        return view('backend.v_pesanan.cetaklaporanpenjualan', [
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

        return view('backend.v_pesanan.cetakselesai', [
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

        return view('backend.v_pesanan.invoice', [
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

        return view('v_order.invoice', [
            'order' => $order,
        ]);
    }
}