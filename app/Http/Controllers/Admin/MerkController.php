<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Merk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MerkController extends Controller
{
    public function index()
    {
        $merks = Merk::withCount([
            'produks as unit_tayang_count' => function ($q) {
                $q->tayang();
            },
            'produks as total_produk_count',
        ])
            ->orderByDesc('is_utama')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.merk.index', [
            'judul' => 'Kelola Merk Motor',
            'merks' => $merks,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:60|unique:merks,nama',
            'urutan' => 'nullable|integer|min:1|max:999',
            'is_utama' => 'nullable|boolean',
            'aktif' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama merk wajib diisi.',
            'nama.unique' => 'Merk tersebut sudah terdaftar.',
        ]);

        $nama = trim($validated['nama']);
        $slugBase = Str::slug($nama) ?: 'merk';
        $slug = $slugBase;
        $i = 1;
        while (Merk::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $i++;
        }

        Merk::create([
            'nama' => $nama,
            'slug' => $slug,
            'urutan' => $validated['urutan'] ?? 100,
            'is_utama' => $request->boolean('is_utama'),
            'aktif' => $request->has('aktif') ? $request->boolean('aktif') : true,
        ]);

        return redirect()->route('backend.merk.index')
            ->with('success', 'Merk "' . $nama . '" berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $merk = Merk::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:60|unique:merks,nama,' . $merk->id,
            'urutan' => 'nullable|integer|min:1|max:999',
            'is_utama' => 'nullable|boolean',
            'aktif' => 'nullable|boolean',
        ], [
            'nama.required' => 'Nama merk wajib diisi.',
            'nama.unique' => 'Nama merk sudah digunakan.',
        ]);

        $oldNama = $merk->nama;
        $newNama = trim($validated['nama']);

        $merk->update([
            'nama' => $newNama,
            'slug' => Str::slug($newNama) ?: $merk->slug,
            'urutan' => $validated['urutan'] ?? $merk->urutan,
            'is_utama' => $request->boolean('is_utama'),
            'aktif' => $request->boolean('aktif'),
        ]);

        // Sinkronkan nama merk pada produk yang terhubung agar selalu konsisten
        if ($oldNama !== $newNama) {
            Produk::where('merk_id', $merk->id)->update(['merk' => $newNama]);
        }

        return redirect()->route('backend.merk.index')
            ->with('success', 'Merk "' . $newNama . '" berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $merk = Merk::findOrFail($id);
        $dipakai = Produk::where('merk_id', $merk->id)
            ->orWhere('merk', $merk->nama)
            ->exists();

        if ($dipakai) {
            $merk->update(['aktif' => false]);

            return redirect()->route('backend.merk.index')
                ->with('success', 'Merk "' . $merk->nama . '" masih digunakan oleh data motor, sehingga dinonaktifkan agar data motor tetap aman.');
        }

        $nama = $merk->nama;
        $merk->delete();

        return redirect()->route('backend.merk.index')
            ->with('success', 'Merk "' . $nama . '" berhasil dihapus.');
    }
}
