<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use App\Models\Merk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class IklanSayaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $statusFilter = trim((string) $request->query('status', ''));

        $baseQuery = Produk::where('id_user', $user->id_user);
        $counts = (clone $baseQuery)
            ->selectRaw('status_iklan, COUNT(*) as total')
            ->groupBy('status_iklan')
            ->pluck('total', 'status_iklan');

        $query = clone $baseQuery;
        if ($statusFilter !== '' && in_array($statusFilter, Produk::STATUS_IKLAN_LIST, true)) {
            $query->where('status_iklan', $statusFilter);
        }

        $iklan = $query->orderBy('updated_at', 'desc')->paginate(12)->appends($request->query());

        return view('customer.iklan.index', [
            'judul' => 'Iklan Saya',
            'iklan' => $iklan,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
            'isMitra' => $user->isMitra(),
        ]);
    }

    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwner($produk);

        if (!in_array($produk->status_iklan, ['Draft', 'Ditolak'], true)) {
            return redirect()->route('iklan.saya.index')
                ->with('error', 'Hanya iklan berstatus Draft atau Ditolak yang dapat diedit.');
        }

        return view('customer.iklan.edit', [
            'judul' => 'Edit Iklan Motor',
            'produk' => $produk,
            'merks' => Merk::aktif()->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwner($produk);

        if (!in_array($produk->status_iklan, ['Draft', 'Ditolak'], true)) {
            abort(403, 'Hanya iklan Draft atau Ditolak yang dapat diubah.');
        }

        $validated = $request->validate([
            'jenis_iklan' => 'required|in:Jual Sendiri',
            'nama_motor' => 'required|string|max:100',
            'merk' => ['required', 'string', 'max:60', Rule::exists('merks', 'nama')],
            'tipe' => 'nullable|string|max:50',
            'transmisi' => 'nullable|in:Otomatis,Manual,Semi-Otomatis',
            'tahun' => 'required|integer|min:1980|max:' . (date('Y') + 1),
            'kapasitas_mesin' => 'required|integer|min:50|max:2500',
            'km' => 'required|integer|min:0',
            'kondisi' => 'required|in:Sangat Baik,sangat baik,Baik,Cukup,Perlu Perhatian',
            'status_pajak' => 'required|in:Hidup,Mati',
            'harga' => 'required|numeric|min:1000000',
            'kota' => 'required|string|max:80',
            'deskripsi' => 'nullable|string|max:2000',
            'aksi' => 'nullable|in:draft,review',
        ]);

        $merkRecord = Merk::where('nama', $validated['merk'])->first();
        $kondisiNormalized = strtolower($validated['kondisi']) === 'sangat baik'
            ? 'sangat baik'
            : $validated['kondisi'];

        $nextStatus = ($validated['aksi'] ?? 'draft') === 'review' ? 'Menunggu Review' : 'Draft';

        $produk->update([
            'jenis_iklan' => $validated['jenis_iklan'],
            'nama_motor' => $validated['nama_motor'],
            'merk' => $validated['merk'],
            'merk_id' => $merkRecord ? $merkRecord->id : $produk->merk_id,
            'tipe' => $validated['tipe'] ?? $produk->tipe,
            'transmisi' => $validated['transmisi'] ?? $produk->transmisi,
            'tahun' => $validated['tahun'],
            'kapasitas_mesin' => $validated['kapasitas_mesin'],
            'km' => $validated['km'],
            'kondisi' => $kondisiNormalized,
            'status_pajak' => $validated['status_pajak'],
            'ada_stnk' => $request->boolean('ada_stnk'),
            'ada_bpkb' => $request->boolean('ada_bpkb'),
            'ada_faktur' => $request->boolean('ada_faktur'),
            'harga' => $validated['harga'],
            'harga_nego' => $request->boolean('harga_nego', true),
            'kota_penjual' => $validated['kota'],
            'deskripsi' => $validated['deskripsi'] ?? $produk->deskripsi,
            'status_iklan' => $nextStatus,
            'alasan_tolak' => $nextStatus === 'Menunggu Review' ? null : $produk->alasan_tolak,
        ]);

        return redirect()->route('iklan.saya.index')
            ->with('success', $nextStatus === 'Menunggu Review'
                ? 'Iklan berhasil dikirim untuk review admin.'
                : 'Draft iklan berhasil disimpan.');
    }

    public function updateStatus(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwner($produk);

        $validated = $request->validate([
            'status_iklan' => 'required|in:Menunggu Review,Dipesan,Terjual,Tayang',
        ]);

        $target = $validated['status_iklan'];

        // Validasi transisi status agar penjual tidak bisa melompati review admin!
        if ($target === 'Menunggu Review' && !in_array($produk->status_iklan, ['Draft', 'Ditolak'], true)) {
            return redirect()->back()->with('error', 'Hanya iklan Draft atau Ditolak yang dapat dikirim ke review.');
        }

        if ($target === 'Tayang' && $produk->status_iklan !== 'Dipesan') {
            abort(403, 'Iklan harus melalui persetujuan admin sebelum tayang.');
        }

        if (in_array($target, ['Dipesan', 'Terjual'], true) && !in_array($produk->status_iklan, ['Tayang', 'Dipesan'], true)) {
            return redirect()->back()->with('error', 'Hanya iklan yang sedang Tayang atau Dipesan yang dapat ditandai ' . $target . '.');
        }

        $produk->update([
            'status_iklan' => $target,
            'status' => $target === 'Terjual' ? 'Terjual' : 'Tersedia',
            'alasan_tolak' => $target === 'Menunggu Review' ? null : $produk->alasan_tolak,
        ]);

        return redirect()->route('iklan.saya.index')
            ->with('success', 'Status iklan "' . $produk->nama_motor . '" diperbarui menjadi ' . $target . '.');
    }

    /**
     * Kelola banyak unit sekaligus khusus Mitra Showroom (role 4).
     */
    public function bulkAction(Request $request)
    {
        $user = Auth::user();
        if (!$user->isMitra()) {
            abort(403, 'Aksi kelola banyak unit hanya tersedia untuk akun Mitra Showroom.');
        }

        $validated = $request->validate([
            'action' => 'required|in:submit_review,mark_sold,mark_booked',
            'ids' => 'required|array|min:1',
            'ids.*' => 'string',
        ]);

        $items = Produk::whereIn('id_produk', $validated['ids'])
            ->where('id_user', $user->id_user)
            ->get();

        $updated = 0;
        foreach ($items as $item) {
            if ($validated['action'] === 'submit_review' && in_array($item->status_iklan, ['Draft', 'Ditolak'], true)) {
                $item->update(['status_iklan' => 'Menunggu Review', 'alasan_tolak' => null]);
                $updated++;
            } elseif ($validated['action'] === 'mark_sold' && in_array($item->status_iklan, ['Tayang', 'Dipesan'], true)) {
                $item->update(['status_iklan' => 'Terjual', 'status' => 'Terjual']);
                $updated++;
            } elseif ($validated['action'] === 'mark_booked' && $item->status_iklan === 'Tayang') {
                $item->update(['status_iklan' => 'Dipesan']);
                $updated++;
            }
        }

        return redirect()->route('iklan.saya.index')
            ->with('success', $updated . ' unit berhasil diperbarui.');
    }

    /**
     * Sundul iklan (menaikkan iklan ke urutan atas, cooldown 24 jam).
     */
    public function sundul(string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwner($produk);

        if ($produk->status_iklan !== 'Tayang' || $produk->status !== 'Tersedia') {
            return redirect()->back()->with('error', 'Hanya iklan yang sedang Tayang yang dapat disundul.');
        }

        if ($produk->terakhir_disundul_at && $produk->terakhir_disundul_at->gt(now()->subHours(24))) {
            return redirect()->back()->with('error', 'Iklan ini baru saja disundul. Anda dapat menyundul kembali setelah 24 jam.');
        }

        $produk->update([
            'terakhir_disundul_at' => now(),
        ]);

        return redirect()->route('iklan.saya.index')
            ->with('success', 'Iklan "' . $produk->nama_motor . '" berhasil disundul ke urutan atas.');
    }

    private function ensureOwner(Produk $produk): void
    {
        if ($produk->id_user !== Auth::user()->id_user) {
            abort(403, 'Anda tidak berhak mengelola iklan milik pengguna lain.');
        }
    }
}
