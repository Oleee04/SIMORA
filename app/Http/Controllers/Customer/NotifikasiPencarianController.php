<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use App\Models\Notifikasi;
use App\Models\SimpanPencarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiPencarianController extends Controller
{
    public function notifikasiIndex()
    {
        $uid = Auth::user()->id_user;

        $notifikasis = Notifikasi::where('id_user', $uid)
            ->orderByDesc('created_at')
            ->paginate(20);

        $unreadCount = Notifikasi::where('id_user', $uid)
            ->whereNull('dibaca_at')
            ->count();

        return view('customer.notifikasi', [
            'judul' => 'Notifikasi Saya',
            'notifikasis' => $notifikasis,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markRead(int $id)
    {
        $notif = Notifikasi::findOrFail($id);

        if ($notif->id_user !== Auth::user()->id_user) {
            abort(403, 'Anda tidak berhak mengakses notifikasi ini.');
        }

        if ($notif->dibaca_at === null) {
            $notif->update(['dibaca_at' => now()]);
        }

        if ($notif->tautan && (str_starts_with($notif->tautan, '/') || str_starts_with($notif->tautan, url('/')))) {
            return redirect($notif->tautan);
        }

        return redirect()->route('notifikasi.index');
    }

    public function markAllRead()
    {
        Notifikasi::where('id_user', Auth::user()->id_user)
            ->whereNull('dibaca_at')
            ->update(['dibaca_at' => now()]);

        return redirect()->route('notifikasi.index')
            ->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function pencarianIndex()
    {
        $items = SimpanPencarian::where('id_user', Auth::user()->id_user)
            ->orderByDesc('created_at')
            ->get();

        return view('customer.simpan-pencarian', [
            'judul' => 'Pencarian Tersimpan',
            'items' => $items,
        ]);
    }

    public function pencarianStore(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'q' => 'nullable|string|max:100',
            'merk' => 'nullable|string|max:60',
            'harga_min' => 'nullable|numeric|min:0',
            'harga_max' => 'nullable|numeric|min:0',
            'tahun_min' => 'nullable|integer|min:1980|max:' . (date('Y') + 1),
            'km_max' => 'nullable|integer|min:0',
            'cc_min' => 'nullable|integer|min:0',
            'kota' => 'nullable|string|max:80',
            'status_pajak' => 'nullable|in:Hidup,Mati',
            'sort' => 'nullable|in:terbaru,termurah,termahal,terdekat',
        ]);

        $params = collect($validated)->except('nama')->filter(fn ($v) => $v !== null && $v !== '')->all();

        SimpanPencarian::create([
            'id_user' => Auth::user()->id_user,
            'nama' => trim($validated['nama']),
            'query_params' => $params,
        ]);

        return redirect()->route('pencarian.simpan.index')
            ->with('success', 'Pencarian "' . trim($validated['nama']) . '" berhasil disimpan.');
    }

    public function pencarianDestroy(int $id)
    {
        $item = SimpanPencarian::findOrFail($id);

        if ($item->id_user !== Auth::user()->id_user) {
            abort(403, 'Anda tidak berhak menghapus pencarian milik pengguna lain.');
        }

        $item->delete();

        return redirect()->route('pencarian.simpan.index')
            ->with('success', 'Pencarian tersimpan berhasil dihapus.');
    }
}
