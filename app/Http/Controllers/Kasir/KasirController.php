<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    /**
     * Pastikan pesanan hanya berisi unit Showroom (bukan Jual Sendiri).
     */
    private function ensureOrderEligibleForKasir(Order $order): void
    {
        $hasJualSendiri = $order->orderItems->contains(function ($item) {
            return $item->produk && ($item->produk->jenis_iklan ?? 'Showroom') === 'Jual Sendiri';
        });

        if ($hasJualSendiri) {
            abort(403, 'Transaksi unit Jual Sendiri dilakukan langsung dengan penjual, bukan melalui Kasir showroom.');
        }
    }

    /**
     * Halaman Kasir (hanya Kasir, Admin, SuperAdmin — dibatasi middleware role di server).
     * Hanya menampilkan transaksi unit Showroom.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,paid,shipped,completed,canceled',
        ]);

        $query = Order::with(['customer.user', 'payment', 'orderItems.produk'])
            ->whereDoesntHave('orderItems.produk', function ($q) {
                $q->where('jenis_iklan', 'Jual Sendiri');
            })
            ->orderBy('created_at', 'desc');

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return view('kasir.index', [
            'judul' => 'Kasir',
            'orders' => $query->paginate(15)->appends($request->query()),
            'statusAktif' => $validated['status'] ?? '',
        ]);
    }

    /**
     * Proses transaksi showroom oleh Kasir / Admin: Lunas (paid), Selesai (completed), atau Batal (canceled).
     */
    public function proses(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:paid,completed,canceled',
            'metode' => 'nullable|in:tunai,transfer,midtrans',
        ]);

        $nextStatus = $validated['status'];

        DB::transaction(function () use ($id, $nextStatus, $validated) {
            $order = Order::with(['payment', 'orderItems.produk'])
                ->where('id_order', $id)
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensureOrderEligibleForKasir($order);
            $previousStatus = $order->status;

            $order->update(['status' => $nextStatus]);

            if (in_array($nextStatus, ['paid', 'completed'], true)) {
                if ($order->payment) {
                    $order->payment->update([
                        'status' => 'paid',
                        'metode' => $validated['metode'] ?? ($order->payment->metode ?: 'tunai'),
                        'paid_at' => $order->payment->paid_at ?? now(),
                    ]);
                } else {
                    Payment::create([
                        'id_order' => $order->id_order,
                        'metode' => $validated['metode'] ?? 'tunai',
                        'status' => 'paid',
                        'no_invoice' => $order->id_order,
                        'paid_at' => now(),
                    ]);
                }

                foreach ($order->orderItems as $item) {
                    $produk = $item->produk
                        ? Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first()
                        : null;
                    if ($produk) {
                        $tersedia = (int) $produk->stok > 0;
                        $produk->update([
                            'status' => $tersedia ? 'Tersedia' : 'Terjual',
                            'status_iklan' => $tersedia ? 'Tayang' : 'Terjual',
                        ]);
                    }
                }
            } elseif ($nextStatus === 'canceled' && $previousStatus !== 'canceled') {
                foreach ($order->orderItems as $item) {
                    $produk = $item->produk
                        ? Produk::where('id_produk', $item->id_produk)->lockForUpdate()->first()
                        : null;
                    if ($produk) {
                        $stok = (int) $produk->stok + (int) $item->quantity;
                        $produk->update([
                            'stok' => $stok,
                            'status' => 'Tersedia',
                            'status_iklan' => 'Tayang',
                        ]);
                    }
                }
            }
        });

        return redirect()->route('kasir.index')
            ->with('success', 'Transaksi ' . $id . ' berhasil diperbarui menjadi ' . ucfirst($nextStatus) . '.');
    }

    /**
     * Cetak struk / invoice transaksi oleh Kasir & Admin.
     */
    public function invoice(string $id)
    {
        $order = Order::with(['customer.user', 'payment', 'shipping', 'orderItems.produk'])
            ->findOrFail($id);

        $this->ensureOrderEligibleForKasir($order);

        return view('admin.pesanan.invoice', [
            'judul' => 'Struk Kasir',
            'subJudul' => 'Invoice Transaksi',
            'order' => $order,
        ]);
    }
}
