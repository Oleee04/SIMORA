<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    /**
     * Halaman Kasir (hanya Kasir, Admin, SuperAdmin — dibatasi middleware role di server).
     * Tahap ini hanya menampilkan daftar transaksi; proses transaksi kasir dibuat di tahap berikutnya.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:pending,paid,shipped,completed,canceled',
        ]);

        $query = Order::with(['customer.user', 'payment', 'orderItems.produk'])
            ->orderBy('created_at', 'desc');

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return view('v_kasir.index', [
            'judul' => 'Kasir',
            'orders' => $query->paginate(15)->appends($request->query()),
            'statusAktif' => $validated['status'] ?? '',
        ]);
    }
}
