<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use App\Models\Customer;
use App\Models\OrderItem;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanController extends Controller
{
    public function create(string $id_orderItem)
    {
        $customer = Customer::where('id_user', Auth::user()->id_user)->firstOrFail();

        $orderItem = OrderItem::with(['order', 'produk', 'ulasan'])
            ->findOrFail($id_orderItem);

        // Pastikan item yang diulas memang milik customer yang login
        if ($orderItem->order->id_customer !== $customer->id_customer) {
            abort(403, 'Anda tidak berhak mengakses ulasan ini.');
        }

        // Ulasan hanya boleh diberikan jika pesanan sudah selesai
        if ($orderItem->order->status !== 'completed') {
            return redirect()
                ->route('order.detail', $orderItem->id_order)
                ->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
        }

        // Satu item hanya boleh diulas satu kali
        if ($orderItem->ulasan) {
            return redirect()
                ->route('order.detail', $orderItem->id_order)
                ->with('error', 'Motor ini sudah pernah diulas.');
        }

        return view('customer.ulasan.create', [
            'judul' => 'Beri Ulasan',
            'orderItem' => $orderItem,
        ]);
    }

    public function store(Request $request, string $id_orderItem)
    {
        $customer = Customer::where('id_user', Auth::user()->id_user)->firstOrFail();

        $orderItem = OrderItem::with(['order', 'produk', 'ulasan'])
            ->findOrFail($id_orderItem);

        // Pastikan item yang diulas memang milik customer yang login
        if ($orderItem->order->id_customer !== $customer->id_customer) {
            abort(403, 'Anda tidak berhak mengakses ulasan ini.');
        }

        // Ulasan hanya boleh diberikan jika pesanan sudah selesai
        if ($orderItem->order->status !== 'completed') {
            return redirect()
                ->route('order.detail', $orderItem->id_order)
                ->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
        }

        // Satu item hanya boleh diulas satu kali
        if ($orderItem->ulasan) {
            return redirect()
                ->route('order.detail', $orderItem->id_order)
                ->with('error', 'Motor ini sudah pernah diulas.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Rating harus dipilih.',
            'rating.integer' => 'Rating tidak valid.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        Ulasan::create([
            'id_orderItem' => $orderItem->id_orderItem,
            'id_user' => Auth::user()->id_user,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
        ]);

        return redirect()
            ->route('order.detail', $orderItem->id_order)
            ->with('success', 'Ulasan berhasil dikirim.');
    }
}