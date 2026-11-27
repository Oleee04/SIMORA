<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Helpers\ImageHelper;
use App\Models\FotoProduk;
use App\Exports\ProdukExport;
use Maatwebsite\Excel\Facades\Excel;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('updated_at', 'desc')->get();

        return view('backend.v_produk.index', [
            'judul' => 'Data Produk',
            'index' => $produk
        ]);
    }

    public function exportExcel(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        if (!$tanggalAwal || !$tanggalAkhir) {
            return redirect()->back()->with('error', 'Silakan pilih rentang tanggal terlebih dahulu.');
        }

        $namaFile = 'laporan-data-produk-' . $tanggalAwal . '-sampai-' . $tanggalAkhir . '.xlsx';

        return Excel::download(new ProdukExport($tanggalAwal, $tanggalAkhir), $namaFile);
    }

    public function create()
    {
        return view('backend.v_produk.create', [
            'judul' => 'Tambah Produk'
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_motor' => 'required|max:100',
            'merk' => 'required|in:Yamaha,Honda,Suzuki,Kawasaki,Benelli,Yadea',
            'tipe' => 'required|max:50',
            'tahun' => 'required|integer',
            'kapasitas_mesin' => 'required|integer',
            'kondisi' => 'required|in:sangat baik,Baik,Cukup,Perlu Perhatian',
            'harga' => 'required|numeric',
            'status' => 'required|in:Tersedia,Terjual',
            'deskripsi' => 'required',
            'foto' => 'required|image|mimes:jpeg,jpg,png,gif|max:1024',
            'km' => 'required|integer',
        ], [
            'nama_motor.required' => 'Nama motor harus diisi.',
            'nama_motor.max' => 'Nama motor maksimal 100 karakter.',
            

            'merk.required' => 'Merk harus diisi.',
            'merk.in' => 'Merk yang dipilih tidak valid.',

            'tipe.required' => 'Tipe harus diisi.',
            'tipe.max' => 'Tipe maksimal 50 karakter.',

            'tahun.required' => 'Tahun harus diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',

            'kapasitas_mesin.required' => 'Kapasitas mesin harus diisi.',
            'kapasitas_mesin.integer' => 'Kapasitas mesin harus berupa angka.',

            'kondisi.required' => 'Kondisi harus dipilih.',
            'kondisi.in' => 'Kondisi yang dipilih tidak valid.',

            'harga.required' => 'Harga harus diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',

            'status.required' => 'Status harus dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',

            'foto.required' => 'Foto motor harus diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran gambar maksimal 1024 KB.',
            
            'km.required' => 'Jarak tempuh harus diisi.',
            'km.integer' => 'Kilometer harus berupa angka.',

            'deskripsi.required' => 'Deskripsi harus diisi.',
        ]);

        $kodeNama = strtoupper(substr($request->nama_motor, 0, 1));
        $kodeMerk = strtoupper(substr($request->merk, 0, 1));
        $prefix = 'P' . $kodeNama . $kodeMerk;

        $lastProduk = Produk::where('id_produk', 'like', $prefix . '%')
            ->orderBy('id_produk', 'desc')
            ->first();
        $lastNumber = $lastProduk ? (int) substr($lastProduk->id_produk, -3) : 0;
        $newNumber = $lastNumber + 1;
        $newIdProduk = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        $validatedData['id_produk'] = $newIdProduk;
        $validatedData['id_user'] = auth()->user()->id_user;
        $validatedData['status_iklan'] = $validatedData['status'] === 'Terjual' ? 'Terjual' : 'Tayang';

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $dir = 'storage/img-produk/';

            ImageHelper::uploadAndResize($file, $dir, $filename);
            ImageHelper::uploadAndResize($file, $dir, 'thumb_lg_' . $filename, 800, null);
            ImageHelper::uploadAndResize($file, $dir, 'thumb_md_' . $filename, 500, 519);
            ImageHelper::uploadAndResize($file, $dir, 'thumb_sm_' . $filename, 100, 110);

            $validatedData['foto'] = $filename;
        }

        Produk::create($validatedData);

        return redirect()->route('backend.produk.index')
            ->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        $produk = Produk::with('gambar')->findOrFail($id);

        return view('backend.v_produk.show', [
            'judul' => 'Detail Produk',
            'show' => $produk
        ]);
    }

    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);

        return view('backend.v_produk.edit', [
            'judul' => 'Ubah Produk',
            'edit' => $produk
        ]);
    }

    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $validatedData = $request->validate([
            'nama_motor' => 'required|max:100',
            'merk' => 'required|in:Yamaha,Honda,Suzuki,Kawasaki,Benelli,Yadea',
            'tipe' => 'required|max:50',
            'tahun' => 'required|integer',
            'kapasitas_mesin' => 'required|integer',
            'kondisi' => 'required|in:sangat baik,Baik,Cukup,Perlu Perhatian',
            'harga' => 'required|numeric',
            'status' => 'required|in:Tersedia,Terjual',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:1024',
            'km' => 'required|integer',
        ], [
            'nama_motor.required' => 'Nama motor harus diisi.',
            'nama_motor.max' => 'Nama motor maksimal 100 karakter.',
            'nama_motor.unique' => 'Nama motor sudah digunakan.',

            'merk.required' => 'Merk harus diisi.',
            'merk.in' => 'Merk yang dipilih tidak valid.',

            'tipe.required' => 'Tipe harus diisi.',
            'tipe.max' => 'Tipe maksimal 50 karakter.',

            'tahun.required' => 'Tahun harus diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',

            'kapasitas_mesin.required' => 'Kapasitas mesin harus diisi.',
            'kapasitas_mesin.integer' => 'Kapasitas mesin harus berupa angka.',

            'kondisi.required' => 'Kondisi harus dipilih.',
            'kondisi.in' => 'Kondisi yang dipilih tidak valid.',

            'harga.required' => 'Harga harus diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',

            'status.required' => 'Status harus dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',

            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran gambar maksimal 1024 KB.',

            'km.required' => 'Jarak tempuh harus diisi.',
            'km.integer' => 'Kilometer harus berupa angka.',

            'deskripsi.required' => 'Deskripsi harus diisi.',
            
        ]);

        $validatedData['id_user'] = auth()->user()->id_user;
        if ($validatedData['status'] === 'Terjual') {
            $validatedData['status_iklan'] = 'Terjual';
        } elseif (($produk->status_iklan ?? null) === 'Terjual') {
            $validatedData['status_iklan'] = 'Tayang';
        }

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                $oldFiles = [
                    $produk->foto,
                    'thumb_lg_' . $produk->foto,
                    'thumb_md_' . $produk->foto,
                    'thumb_sm_' . $produk->foto
                ];

                foreach ($oldFiles as $fileName) {
                    $path = public_path('storage/img-produk/' . $fileName);

                    if (file_exists($path)) {
                        unlink($path);
                    }
                }
            }

            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $dir = 'storage/img-produk/';

            ImageHelper::uploadAndResize($file, $dir, $filename);
            ImageHelper::uploadAndResize($file, $dir, 'thumb_lg_' . $filename, 800, null);
            ImageHelper::uploadAndResize($file, $dir, 'thumb_md_' . $filename, 500, 519);
            ImageHelper::uploadAndResize($file, $dir, 'thumb_sm_' . $filename, 100, 110);

            $validatedData['foto'] = $filename;
        }

        $produk->update($validatedData);

        return redirect()->route('backend.produk.index')
            ->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        $dir = public_path('storage/img-produk/');

        if ($produk->foto) {
            $oldFiles = [
                $produk->foto,
                'thumb_lg_' . $produk->foto,
                'thumb_md_' . $produk->foto,
                'thumb_sm_' . $produk->foto
            ];

            foreach ($oldFiles as $file) {
                $path = $dir . $file;

                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }

        FotoProduk::where('id_produk', $id)->each(function ($foto) use ($dir) {
            $fotoPath = $dir . $foto->foto;

            if (file_exists($fotoPath)) {
                unlink($fotoPath);
            }

            $foto->delete();
        });

        $produk->delete();

        return redirect()->route('backend.produk.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function storeFoto(Request $request)
    {
        $request->validate([
            'id_produk' => 'required|exists:produk,id_produk',
            'foto_produk.*' => 'image|mimes:jpeg,jpg,png,gif|max:1024',
        ], [
            'id_produk.required' => 'ID produk harus tersedia.',
            'id_produk.exists' => 'Produk tidak ditemukan.',
            'foto_produk.*.image' => 'File harus berupa gambar.',
            'foto_produk.*.mimes' => 'Format gambar harus jpeg, jpg, png, atau gif.',
            'foto_produk.*.max' => 'Ukuran gambar maksimal 1024 KB.'
        ]);

        if ($request->hasFile('foto_produk')) {
            foreach ($request->file('foto_produk') as $file) {
                $extension = $file->getClientOriginalExtension();
                $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;
                $dir = 'storage/img-produk/';

                ImageHelper::uploadAndResize($file, $dir, $filename, 800, null);

                FotoProduk::create([
                    'id_produk' => $request->id_produk,
                    'foto' => $filename
                ]);
            }
        }

        return redirect()->route('backend.produk.show', $request->id_produk)
            ->with('success', 'Foto berhasil ditambahkan.');
    }

    public function destroyFoto(string $id)
    {
        $foto = FotoProduk::findOrFail($id);
        $produkId = $foto->id_produk;
        $path = public_path('storage/img-produk/') . $foto->foto;

        if (file_exists($path)) {
            unlink($path);
        }

        $foto->delete();

        return redirect()->route('backend.produk.show', $produkId)
            ->with('success', 'Foto berhasil dihapus.');
    }

    public function formProduk()
    {
        return view('backend.v_produk.form', [
            'judul' => 'Laporan Data Produk',
        ]);
    }

    public function cetakProduk(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_awal.required' => 'Tanggal Awal harus diisi.',
            'tanggal_akhir.required' => 'Tanggal Akhir harus diisi.',
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.',
        ]);

        $produk = Produk::whereBetween('updated_at', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ])
            ->orderBy('id_produk', 'desc')
            ->get();

        return view('backend.v_produk.cetak', [
            'judul' => 'Laporan Produk',
            'tanggalAwal' => $request->tanggal_awal,
            'tanggalAkhir' => $request->tanggal_akhir,
            'cetak' => $produk
        ]);
    }

    /**
     * Admin menyetujui iklan yang menunggu review agar tayang di marketplace.
     */
    public function approve(string $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->update([
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'alasan_tolak' => null,
            'reviewed_by' => auth()->user()->id_user,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('backend.produk.index')
            ->with('success', 'Iklan motor "' . $produk->nama_motor . '" berhasil disetujui dan sekarang tayang.');
    }

    /**
     * Admin menolak iklan yang menunggu review.
     */
    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'alasan_tolak' => 'nullable|string|max:500',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update([
            'status_iklan' => 'Ditolak',
            'alasan_tolak' => $validated['alasan_tolak'] ?? 'Data atau foto belum memenuhi syarat.',
            'reviewed_by' => auth()->user()->id_user,
            'reviewed_at' => now(),
        ]);

        return redirect()->route('backend.produk.index')
            ->with('success', 'Iklan motor "' . $produk->nama_motor . '" telah ditolak.');
    }

    public function detail(string $id)
    {
        $detail = Produk::with('user')->findOrFail($id);

        if (!$detail->isVisibleToPublic()) {
            $user = auth()->user();
            $canInspect = $user && ($user->isAdmin() || $detail->id_user === $user->id_user);
            if (!$canInspect) {
                abort(404);
            }
        }

        $fotoProdukTambahan = FotoProduk::where('id_produk', $id)->get();

        return view('v_produk.detail', [
            'judul' => 'Detail Produk',
            'row' => $detail,
            'fotoProdukTambahan' => $fotoProdukTambahan
        ]);
    }

    public function produkAll(Request $request)
    {
        $validated = $request->validate([
            'merk' => 'nullable|in:Yamaha,Honda,Suzuki,Kawasaki,Benelli,Yadea',
            'tahun' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'tipe' => 'nullable|string|max:50',
            'harga' => 'nullable|in:dibawah_10,10_15,15_20,20_25,diatas_25',
        ], [
            'merk.in' => 'Merk yang dipilih tidak valid.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.min' => 'Tahun tidak valid.',
            'tahun.max' => 'Tahun tidak boleh melebihi tahun sekarang.',
            'tipe.max' => 'Tipe maksimal 50 karakter.',
            'harga.in' => 'Rentang harga yang dipilih tidak valid.',
        ]);

        $query = Produk::with('user')->tayang();

        if (!empty($validated['merk'])) {
            $query->where('merk', $validated['merk']);
        }

        if (!empty($validated['tahun'])) {
            $query->where('tahun', $validated['tahun']);
        }

        if (!empty($validated['tipe'])) {
            $query->where('tipe', 'LIKE', '%' . $validated['tipe'] . '%');
        }

        if (!empty($validated['harga'])) {
            if ($validated['harga'] == 'dibawah_10') {
                $query->where('harga', '<', 10000000);
            } elseif ($validated['harga'] == '10_15') {
                $query->whereBetween('harga', [10000000, 15000000]);
            } elseif ($validated['harga'] == '15_20') {
                $query->whereBetween('harga', [15000000, 20000000]);
            } elseif ($validated['harga'] == '20_25') {
                $query->whereBetween('harga', [20000000, 25000000]);
            } elseif ($validated['harga'] == 'diatas_25') {
                $query->where('harga', '>', 25000000);
            }
        }

        $produk = $query
            ->orderBy('updated_at', 'desc')
            ->paginate(6)
            ->appends($request->query());

        return view('v_produk.index', [
            'judul' => 'Semua Produk',
            'produk' => $produk
        ]);
    }

    /**
     * API Real-Time Showroom Motors untuk 3D Showroom & Live Sync
     */
    public function apiShowroomMotors()
    {
        $fallbackPhotos = [
            asset('frontend/cutouts/motor_vario.png'),
            asset('frontend/cutouts/motor_beat_black.png'),
            asset('frontend/cutouts/motor_aerox.png'),
            asset('frontend/cutouts/motor_beat_red.png'),
        ];

        // Ambil hanya unit motor yang sudah lolos review (Tayang) atau Terjual (tidak menampilkan Menunggu Review/Ditolak)
        $motors = Produk::where(function ($q) {
                $q->whereIn('status_iklan', ['Tayang', 'Terjual'])
                    ->orWhereNull('status_iklan');
            })
            ->orderByRaw("CASE WHEN status = 'Tersedia' THEN 0 ELSE 1 END")
            ->orderBy('updated_at', 'desc')
            ->take(12)
            ->get()
            ->values()
            ->map(function ($item, $idx) use ($fallbackPhotos) {
                $fotoPath = $item->foto ? public_path('storage/img-produk/thumb_md_' . $item->foto) : null;
                $fotoUrl = ($fotoPath && file_exists($fotoPath))
                    ? asset('storage/img-produk/thumb_md_' . $item->foto)
                    : $fallbackPhotos[$idx % count($fallbackPhotos)];

                return [
                    'id_produk'       => $item->id_produk,
                    'nama_motor'      => $item->nama_motor,
                    'merk'            => $item->merk ?? 'Honda',
                    'tipe'            => $item->tipe ?? 'Matic',
                    'tahun'           => (int) ($item->tahun ?? 2022),
                    'kapasitas_mesin' => (int) ($item->kapasitas_mesin ?? 125),
                    'km'              => (int) ($item->km ?? 5000),
                    'kondisi'         => ucfirst($item->kondisi ?? 'Sangat Baik'),
                    'harga'           => (float) ($item->harga ?? 16000000),
                    'harga_formatted' => 'Rp ' . number_format($item->harga, 0, ',', '.'),
                    'status'          => $item->status ?? 'Tersedia',
                    'foto_url'        => $fotoUrl,
                    'detail_url'      => route('produk.detail', $item->id_produk),
                    'cart_url'        => route('order.addToCart', $item->id_produk),
                    'updated_at'      => $item->updated_at ? $item->updated_at->toIso8601String() : now()->toIso8601String(),
                ];
            });

        return response()->json([
            'status'      => 'success',
            'count'       => $motors->count(),
            'server_time' => now()->toIso8601String(),
            'motors'      => $motors
        ]);
    }

    /**
     * Halaman Marketplace: Titip Jual / Jual Motor Saya
     */
    public function jualMotor()
    {
        return view('v_produk.jual', [
            'judul' => 'Jual Motor di Marketplace SIMORA',
            'sub'   => 'Titip jual motor bekas Anda di Marketplace & Virtual Showroom SIMORA'
        ]);
    }

    /**
     * Proses Pengajuan Jual Motor oleh Customer / Mitra Showroom
     */
    public function prosesJualMotor(Request $request)
    {
        $request->validate([
            'nama_penjual' => 'required|string|max:100',
            'no_wa'        => 'required|string|max:20',
            'kota'         => 'required|string|max:50',
            'nama_motor'   => 'required|string|max:100',
            'merk'         => 'required|in:Yamaha,Honda,Suzuki,Kawasaki,Benelli,Yadea',
            'tahun'        => 'required|numeric|min:2000|max:2030',
            'harga'        => 'required|numeric|min:1000000',
            'kondisi'      => 'required|in:Sangat Baik,sangat baik,Baik,Cukup,Perlu Perhatian',
            'foto'         => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ], [
            'nama_penjual.required' => 'Nama pemilik/mitra wajib diisi.',
            'no_wa.required'        => 'Nomor WhatsApp wajib diisi.',
            'kota.required'         => 'Kota/Lokasi wajib diisi.',
            'nama_motor.required'   => 'Nama dan tipe motor wajib diisi.',
            'merk.required'         => 'Merk motor wajib dipilih.',
            'merk.in'               => 'Merk motor yang dipilih tidak valid.',
            'tahun.required'        => 'Tahun pembuatan wajib diisi.',
            'harga.required'        => 'Ekspektasi harga jual wajib diisi.',
            'kondisi.required'      => 'Kondisi fisik & mesin wajib dipilih.',
            'kondisi.in'            => 'Kondisi fisik & mesin tidak valid.',
        ]);

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoName = 'jual_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/img-produk'), $fotoName);
        }

        // Generate id_produk unik
        $idProduk = 'P' . strtoupper(substr($request->merk, 0, 1)) . rand(100, 999);
        while (Produk::where('id_produk', $idProduk)->exists()) {
            $idProduk = 'P' . strtoupper(substr($request->merk, 0, 1)) . rand(100, 999);
        }

        $kondisiNormalized = strtolower($request->kondisi) === 'sangat baik'
            ? 'sangat baik'
            : $request->kondisi;

        // Simpan kontak penjual di kolom terpisah (bukan di deskripsi publik) dan masuk status Menunggu Review
        Produk::create([
            'id_produk'       => $idProduk,
            'nama_motor'      => $request->nama_motor,
            'merk'            => $request->merk,
            'tipe'            => $request->tipe ?? 'Matic',
            'tahun'           => $request->tahun,
            'kapasitas_mesin' => $request->kapasitas_mesin ?? 125,
            'km'              => $request->km ?? 10000,
            'kondisi'         => $kondisiNormalized,
            'harga'           => $request->harga,
            'status'          => 'Tersedia',
            'status_iklan'    => 'Menunggu Review',
            'deskripsi'       => $request->deskripsi ?: 'Motor bekas yang diajukan penjual melalui SIMORA.',
            'foto'            => $fotoName,
            'id_user'         => auth()->user()->id_user,
            'nama_penjual'    => $request->nama_penjual,
            'kota_penjual'    => $request->kota,
            'kontak_penjual'  => $request->no_wa,
        ]);

        return redirect()->route('jual.motor')->with('success_submission', [
            'nama_motor'   => $request->nama_motor,
            'nama_penjual' => $request->nama_penjual,
            'harga'        => $request->harga,
            'id_produk'    => $idProduk,
            'status_iklan' => 'Menunggu Review',
        ]);
    }
}