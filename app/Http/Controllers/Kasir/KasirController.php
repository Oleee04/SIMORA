<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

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
     * Halaman Kasir (hanya Kasir, Admin, SuperAdmin â€” dibatasi middleware role di server).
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

        $order = Order::with(['payment', 'orderItems.produk'])->findOrFail($id);
        $this->ensureOrderEligibleForKasir($order);
        $nextStatus = $validated['status'];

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
                if ($item->produk) {
                    $item->produk->update([
                        'status' => 'Terjual',
                        'status_iklan' => 'Terjual',
                    ]);
                }
            }
        } elseif ($nextStatus === 'canceled') {
            foreach ($order->orderItems as $item) {
                if ($item->produk && $item->produk->status === 'Terjual') {
                    $item->produk->update([
                        'status' => 'Tersedia',
                        'status_iklan' => 'Tayang',
                    ]);
                }
            }
        }

        return redirect()->route('kasir.index')
            ->with('success', 'Transaksi ' . $order->id_order . ' berhasil diperbarui menjadi ' . ucfirst($nextStatus) . '.');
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
