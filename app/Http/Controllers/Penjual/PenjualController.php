<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;

use App\Helpers\ImageHelper;
use App\Models\FotoProduk;
use App\Models\JanjiCek;
use App\Models\Merk;
use App\Models\Notifikasi;
use App\Models\Order;
use App\Models\PencairanDana;
use App\Models\Percakapan;
use App\Models\Pesan;
use App\Models\Produk;
use App\Models\ShowroomProfile;
use App\Models\Ulasan;
use App\Models\UlasanPenjual;
use App\Services\AccountDeletionService;
use App\Services\FileSecurityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PenjualController extends Controller
{
    public function __construct(private readonly AccountDeletionService $deletionService)
    {
    }
    private function getOrCreateProfile(): ShowroomProfile
    {
        $user = Auth::user();
        return ShowroomProfile::firstOrCreate(
            ['id_user' => $user->id_user],
            [
                'nama_showroom' => $user->nama,
                'slug' => Str::slug($user->nama) . '-' . strtolower($user->id_user),
                'kontak_wa' => $user->hp,
                'saldo_tersedia' => 0,
                'saldo_ditahan' => 0,
            ]
        );
    }

    private function ensureOwned(Produk $produk): void
    {
        if ($produk->id_user !== Auth::user()->id_user) {
            abort(403, 'Anda hanya berhak mengakses data milik showroom Anda sendiri.');
        }
    }

    private function getAvailable3dModels(): array
    {
        $files = [];
        foreach ([public_path('frontend/models'), public_path('models')] as $dir) {
            if (!File::isDirectory($dir)) {
                continue;
            }
            foreach (File::files($dir) as $f) {
                $ext = strtolower($f->getExtension());
                if (in_array($ext, ['glb', 'gltf'], true)) {
                    $files[] = $f->getFilename();
                }
            }
        }
        $files = array_values(array_unique($files));
        sort($files);
        return $files;
    }

    private function generateProdukId(string $merk): string
    {
        $prefix = 'P' . strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $merk) ?: 'M', 0, 1));
        do {
            $id = $prefix . str_pad((string) random_int(100, 9999), 4, '0', STR_PAD_LEFT);
        } while (Produk::where('id_produk', $id)->exists());
        return $id;
    }

    /**
     * 1. Ringkasan Dashboard Penjual
     */
    public function dashboard()
    {
        $user = Auth::user();
        $uid = $user->id_user;
        $profile = $this->getOrCreateProfile();

        $statusCounts = Produk::where('id_user', $uid)
            ->selectRaw('status_iklan, COUNT(*) as total')
            ->groupBy('status_iklan')
            ->pluck('total', 'status_iklan');

        $totalProduk = (int) $statusCounts->sum();
        $totalTayang = (int) ($statusCounts['Tayang'] ?? 0);
        $totalReview = (int) ($statusCounts['Menunggu Review'] ?? 0);
        $totalTerjual = (int) ($statusCounts['Terjual'] ?? 0);
        $totalDitolak = (int) ($statusCounts['Ditolak'] ?? 0);

        $pesananMasuk = Order::whereHas('orderItems.produk', fn ($q) => $q->where('id_user', $uid))->count();
        $janjiMenunggu = JanjiCek::where('penjual_id', $uid)->where('status', 'menunggu')->count();
        $chatBelumDibaca = Pesan::whereHas('percakapan', fn ($q) => $q->where('penjual_id', $uid))
            ->where('pengirim_id', '!=', $uid)
            ->whereNull('dibaca_at')
            ->count();

        $ratingAvg = (float) (UlasanPenjual::where('penjual_id', $uid)->avg('rating') ?? 0);
        $ratingCount = UlasanPenjual::where('penjual_id', $uid)->count();

        $produkTerbaru = Produk::where('id_user', $uid)
            ->orderByDesc('updated_at')
            ->take(5)
            ->get();

        $janjiTerbaru = JanjiCek::with(['produk', 'pembeli'])
            ->where('penjual_id', $uid)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        return view('penjual.dashboard', compact(
            'user',
            'profile',
            'totalProduk',
            'totalTayang',
            'totalReview',
            'totalTerjual',
            'totalDitolak',
            'pesananMasuk',
            'janjiMenunggu',
            'chatBelumDibaca',
            'ratingAvg',
            'ratingCount',
            'produkTerbaru',
            'janjiTerbaru'
        ));
    }

    /**
     * 2. Profil Showroom
     */
    public function profil()
    {
        $user = Auth::user();
        $profile = $this->getOrCreateProfile();
        return view('penjual.profil', compact('user', 'profile'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $profile = $this->getOrCreateProfile();

        $validated = $request->validate([
            'nama_showroom' => 'required|string|max:150',
            'kota' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
            'jam_operasional' => 'nullable|string|max:120',
            'kontak_wa' => 'required|string|min:9|max:25',
            'deskripsi' => 'nullable|string|max:2000',
            'logo' => 'nullable|file|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            FileSecurityService::validateImage($file, 2048, 'logo');

            $dir = public_path('storage/img-showroom');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if (!empty($profile->logo) && is_file($dir . '/' . $profile->logo)) {
                @unlink($dir . '/' . $profile->logo);
            }
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $fileName);
            $validated['logo'] = $fileName;
        }

        $profile->update($validated);
        $user->update([
            'nama' => $validated['nama_showroom'],
            'hp' => $validated['kontak_wa'],
        ]);

        // Sinkronkan nama penjual di produk aktif milik showroom ini
        Produk::where('id_user', $user->id_user)->update([
            'nama_penjual' => $validated['nama_showroom'],
        ]);

        return redirect()->route('penjual.showroom.profil')->with('success', 'Profil showroom berhasil diperbarui.');
    }

    public function destroyAkun(Request $request)
    {
        $user = Auth::user();
        $profile = $this->getOrCreateProfile();

        $validated = $request->validate([
            'password' => 'required|string',
            'confirmation' => 'required|in:HAPUS',
        ], [
            'password.required' => 'Masukkan password akun showroom untuk konfirmasi.',
            'confirmation.required' => 'Ketik HAPUS untuk mengonfirmasi penghapusan akun.',
            'confirmation.in' => 'Ketik HAPUS dengan huruf kapital untuk mengonfirmasi penghapusan akun.',
        ]);

        if (!Hash::check($validated['password'], $user->password)) {
            return redirect()->back()
                ->withErrors(['password' => 'Password yang Anda masukkan tidak sesuai.']);
        }

        $hasActiveEscrow = Order::where(function ($q) use ($user) {
            $q->where('penjual_id', $user->id_user)
                ->orWhereHas('orderItems.produk', fn ($pq) => $pq->where('id_user', $user->id_user));
        })->where(function ($q) {
            $q->whereIn('status', ['paid', 'shipped'])
                ->orWhereIn('status_transaksi', ['Dibayar', 'Serah Terima', 'Sengketa']);
        })->exists();

        $hasPendingPayout = PencairanDana::where('id_user', $user->id_user)
            ->where('status', 'menunggu')
            ->exists();

        if ($hasActiveEscrow || $hasPendingPayout || (float) $profile->saldo_ditahan > 0 || (float) $profile->saldo_tersedia > 0) {
            return redirect()->back()
                ->with('error', 'Akun showroom belum dapat dihapus karena masih memiliki pesanan aktif, sengketa, pengajuan pencairan menunggu, atau saldo tersisa.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $removal = $this->deletionService->removeShowroom($user, false);

        $message = $removal['accountHasHistory']
            ? 'Akun showroom Anda telah dinonaktifkan/diarsipkan dan seluruh produk non-transaksi dihapus.'
            : 'Akun showroom dan seluruh produk Anda berhasil dihapus permanen.';

        return redirect()->route('beranda')->with('success', $message);
    }

    /**
     * 3. Rekening Bank Showroom
     */
    public function rekening()
    {
        $user = Auth::user();
        $profile = $this->getOrCreateProfile();
        return view('penjual.rekening', compact('user', 'profile'));
    }

    public function updateRekening(Request $request)
    {
        $profile = $this->getOrCreateProfile();

        $validated = $request->validate([
            'nama_bank' => 'required|string|max:80',
            'nomor_rekening' => 'required|string|min:6|max:40|regex:/^[0-9\-\s]+$/',
            'atas_nama_rekening' => 'required|string|max:120',
        ], [
            'nomor_rekening.regex' => 'Nomor rekening hanya boleh berisi angka.',
        ]);

        $profile->update([
            'nama_bank' => trim($validated['nama_bank']),
            'nomor_rekening' => preg_replace('/\D+/', '', $validated['nomor_rekening']),
            'atas_nama_rekening' => strtoupper(trim($validated['atas_nama_rekening'])),
        ]);

        return redirect()->route('penjual.rekening')->with('success', 'Data rekening bank showroom berhasil disimpan.');
    }

    /**
     * 4. Produk Saya (List, Create, Store, Edit, Update, Delete Foto, Submit Review)
     */
    public function produkIndex(Request $request)
    {
        $uid = Auth::user()->id_user;
        $statusFilter = trim((string) $request->query('status', ''));
        $q = trim((string) $request->query('q', ''));
        $imageFilter = $request->boolean('tanpa_gambar');

        $baseQuery = Produk::where('id_user', $uid);
        $counts = (clone $baseQuery)
            ->selectRaw('status_iklan, COUNT(*) as total')
            ->groupBy('status_iklan')
            ->pluck('total', 'status_iklan');

        $query = clone $baseQuery;
        if ($statusFilter !== '' && in_array($statusFilter, Produk::STATUS_IKLAN_LIST, true)) {
            $query->where('status_iklan', $statusFilter);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_motor', 'like', "%{$q}%")
                    ->orWhere('merk', 'like', "%{$q}%")
                    ->orWhere('model_motor', 'like', "%{$q}%")
                    ->orWhere('warna', 'like', "%{$q}%");
            });
        }
        if ($imageFilter) {
            $missingPhotoIds = (clone $query)->get(['id_produk', 'foto'])
                ->filter(function (Produk $produk) {
                    return empty($produk->foto)
                        || (!is_file(public_path('storage/img-produk/' . $produk->foto))
                            && !is_file(public_path('storage/img-produk/thumb_lg_' . $produk->foto)));
                })
                ->pluck('id_produk');

            $query->whereIn('id_produk', $missingPhotoIds);
        }

        $produks = $query->orderByDesc('updated_at')->paginate(10)->appends($request->query());

        return view('penjual.produk.index', compact('produks', 'counts', 'statusFilter', 'q', 'imageFilter'));
    }

    public function produkUpdateKm(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwned($produk);

        if (in_array($produk->status_iklan, ['Dipesan', 'Terjual'], true)) {
            return redirect()->route('penjual.produk.index')
                ->with('error', 'Unit berstatus Dipesan atau Terjual tidak dapat diubah.');
        }

        $validated = $request->validate([
            'km' => 'required|integer|min:0|max:9999999',
        ]);

        if ((int) $produk->km === (int) $validated['km']) {
            return redirect()->route('penjual.produk.index')->with('success', 'Kilometer unit tidak berubah.');
        }

        $needsReview = $produk->status_iklan === 'Tayang';
        $produk->update([
            'km' => $validated['km'],
            'status_iklan' => $needsReview ? 'Menunggu Review' : $produk->status_iklan,
        ]);

        return redirect()->route('penjual.produk.index')->with(
            'success',
            $needsReview
                ? 'Kilometer diperbarui. Unit dialihkan ke Menunggu Review Admin.'
                : 'Kilometer unit berhasil diperbarui.'
        );
    }

    public function produkCreate()
    {
        $profile = $this->getOrCreateProfile();
        return view('penjual.produk.form', [
            'mode' => 'create',
            'produk' => null,
            'profile' => $profile,
            'merks' => Merk::aktif()->get(),
            'availableModels' => $this->getAvailable3dModels(),
        ]);
    }

    public function produkStore(Request $request)
    {
        $user = Auth::user();
        $profile = $this->getOrCreateProfile();

        $validated = $this->validateProdukRequest($request, true);

        // Validasi keamanan mendalam untuk file foto, galeri, dokumen privat, dan model 3D
        $fotoUtama = $request->file('foto');
        FileSecurityService::validateImage($fotoUtama, 2048, 'foto');

        if ($request->hasFile('dokumen_surat')) {
            FileSecurityService::validatePrivateDocument($request->file('dokumen_surat'), 4096, 'dokumen_surat');
        }
        if ($request->hasFile('model_3d_file')) {
            FileSecurityService::validate3dModel($request->file('model_3d_file'), 15, 'model_3d_file');
        }
        if ($request->hasFile('foto_tambahan')) {
            foreach (\Illuminate\Support\Arr::wrap($request->file('foto_tambahan')) as $idx => $extra) {
                if ($extra) {
                    FileSecurityService::validateImage($extra, 2048, 'foto_tambahan.' . $idx);
                }
            }
        }

        // Upload foto utama
        $dirProduk = 'storage/img-produk/';
        $fotoName = date('YmdHis') . '_' . uniqid() . '.' . (strtolower($fotoUtama->getClientOriginalExtension()) ?: 'jpg');
        ImageHelper::uploadAndResize($fotoUtama, $dirProduk, $fotoName, 800, 600);

        // Upload dokumen surat privat (disimpan di disk local / private, bukan public)
        $dokumenPath = null;
        if ($request->hasFile('dokumen_surat')) {
            $docFile = $request->file('dokumen_surat');
            $docName = date('YmdHis') . '_' . uniqid() . '.' . strtolower($docFile->getClientOriginalExtension());
            $dokumenPath = $docFile->storeAs('private-dokumen-produk', $docName, 'local');
        }

        // Upload / pilih model 3D
        $model3dValue = $this->handleModel3dUpload($request, null);

        $merkRecord = Merk::where('nama', $validated['merk'])->first();
        $statusIklan = ($validated['aksi'] ?? 'review') === 'draft' ? 'Draft' : 'Menunggu Review';
        $idProduk = $this->generateProdukId($validated['merk']);

        $namaMotor = trim((string) $validated['nama_motor']);
        $modelMotor = trim((string) $validated['model_motor']);
        $namaPenjual = Str::limit(trim((string) ($profile->nama_showroom ?: $user->nama)), 150, '');
        $kontakPenjual = Str::limit(trim((string) ($profile->kontak_wa ?: $user->hp)), 30, '');

        $produk = Produk::create([
            'id_produk' => $idProduk,
            'id_user' => $user->id_user,
            'jenis_iklan' => 'Showroom',
            'nama_penjual' => $namaPenjual,
            'kota_penjual' => trim((string) $validated['kota']),
            'kontak_penjual' => $kontakPenjual ?: null,
            'nama_motor' => $namaMotor,
            'merk' => $validated['merk'],
            'merk_id' => $merkRecord ? $merkRecord->id : null,
            'model_motor' => $modelMotor,
            'tipe' => ($validated['tipe'] ?? null) ?: 'Standar',
            'transmisi' => $validated['transmisi'],
            'warna' => trim((string) $validated['warna']),
            'warna_hex' => ($validated['warna_hex'] ?? null) ?: '#111827',
            'tahun' => $validated['tahun'],
            'kapasitas_mesin' => $validated['kapasitas_mesin'],
            'km' => $validated['km'],
            'kondisi' => strtolower($validated['kondisi']) === 'sangat baik' ? 'sangat baik' : $validated['kondisi'],
            'status_pajak' => $validated['status_pajak'],
            'ada_stnk' => $request->boolean('ada_stnk'),
            'ada_bpkb' => $request->boolean('ada_bpkb'),
            'ada_faktur' => $request->boolean('ada_faktur'),
            'nomor_rangka' => !empty($validated['nomor_rangka']) ? strtoupper(trim((string) $validated['nomor_rangka'])) : null,
            'dokumen_surat' => $dokumenPath,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'harga_nego' => $request->boolean('harga_nego', false),
            'status' => 'Tersedia',
            'status_iklan' => $statusIklan,
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoName,
            'model_3d' => $model3dValue,
        ]);

        // Upload foto galeri tambahan jika ada
        if ($request->hasFile('foto_tambahan')) {
            foreach (\Illuminate\Support\Arr::wrap($request->file('foto_tambahan')) as $extra) {
                if (!$extra) {
                    continue;
                }
                $extraName = date('YmdHis') . '_' . uniqid() . '.' . (strtolower($extra->getClientOriginalExtension()) ?: 'jpg');
                ImageHelper::uploadAndResize($extra, $dirProduk, $extraName, 800, 600);
                FotoProduk::create([
                    'id_produk' => $produk->id_produk,
                    'foto' => $extraName,
                ]);
            }
        }

        return redirect()->route('penjual.produk.index')
            ->with('success', $statusIklan === 'Menunggu Review'
                ? 'Unit motor berhasil ditambahkan dan dikirim ke antrean Review Admin.'
                : 'Unit motor berhasil disimpan sebagai Draft.');
    }

    public function produkEdit(string $id)
    {
        $produk = Produk::with('fotoProduk')->findOrFail($id);
        $this->ensureOwned($produk);

        if (in_array($produk->status_iklan, ['Dipesan', 'Terjual'], true)) {
            return redirect()->route('penjual.produk.index')
                ->with('error', 'Unit berstatus Dipesan atau Terjual tidak dapat diubah.');
        }

        $profile = $this->getOrCreateProfile();

        return view('penjual.produk.form', [
            'mode' => 'edit',
            'produk' => $produk,
            'profile' => $profile,
            'merks' => Merk::aktif()->get(),
            'availableModels' => $this->getAvailable3dModels(),
        ]);
    }

    public function produkUpdate(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwned($produk);

        if (in_array($produk->status_iklan, ['Dipesan', 'Terjual'], true)) {
            abort(403, 'Unit berstatus Dipesan atau Terjual tidak dapat diubah.');
        }

        $validated = $this->validateProdukRequest($request, false);

        if ($request->hasFile('foto')) {
            FileSecurityService::validateImage($request->file('foto'), 2048, 'foto');
        }
        if ($request->hasFile('dokumen_surat')) {
            FileSecurityService::validatePrivateDocument($request->file('dokumen_surat'), 4096, 'dokumen_surat');
        }
        if ($request->hasFile('model_3d_file')) {
            FileSecurityService::validate3dModel($request->file('model_3d_file'), 15, 'model_3d_file');
        }
        if ($request->hasFile('foto_tambahan')) {
            foreach (\Illuminate\Support\Arr::wrap($request->file('foto_tambahan')) as $idx => $extra) {
                if ($extra) {
                    FileSecurityService::validateImage($extra, 2048, 'foto_tambahan.' . $idx);
                }
            }
        }

        $dirProduk = 'storage/img-produk/';
        $fotoChanged = false;
        $fotoName = $produk->foto;
        if ($request->hasFile('foto')) {
            $fotoFile = $request->file('foto');
            $fotoName = date('YmdHis') . '_' . uniqid() . '.' . (strtolower($fotoFile->getClientOriginalExtension()) ?: 'jpg');
            ImageHelper::uploadAndResize($fotoFile, $dirProduk, $fotoName, 800, 600);
            $fotoChanged = true;
        }

        $suratChanged = false;
        $dokumenPath = $produk->dokumen_surat;
        if ($request->hasFile('dokumen_surat')) {
            $docFile = $request->file('dokumen_surat');
            $docName = date('YmdHis') . '_' . uniqid() . '.' . strtolower($docFile->getClientOriginalExtension());
            $dokumenPath = $docFile->storeAs('private-dokumen-produk', $docName, 'local');
            $suratChanged = true;
        }

        $model3dValue = $this->handleModel3dUpload($request, $produk->model_3d);

        if ($request->hasFile('foto_tambahan')) {
            foreach (\Illuminate\Support\Arr::wrap($request->file('foto_tambahan')) as $extra) {
                if (!$extra) {
                    continue;
                }
                $extraName = date('YmdHis') . '_' . uniqid() . '.' . (strtolower($extra->getClientOriginalExtension()) ?: 'jpg');
                ImageHelper::uploadAndResize($extra, $dirProduk, $extraName, 800, 600);
                FotoProduk::create([
                    'id_produk' => $produk->id_produk,
                    'foto' => $extraName,
                ]);
            }
            $fotoChanged = true;
        }

        $merkRecord = Merk::where('nama', $validated['merk'])->first();
        $kondisiNorm = strtolower($validated['kondisi']) === 'sangat baik' ? 'sangat baik' : $validated['kondisi'];
        $newNoRangka = !empty($validated['nomor_rangka']) ? strtoupper(trim((string) $validated['nomor_rangka'])) : $produk->nomor_rangka;

        // Cek apakah data motor, foto, atau surat berubah -> wajib direview ulang oleh Admin
        $dataMotorChanged = (
            $produk->nama_motor !== trim($validated['nama_motor']) ||
            $produk->merk !== $validated['merk'] ||
            (string) $produk->model_motor !== trim($validated['model_motor']) ||
            (int) $produk->tahun !== (int) $validated['tahun'] ||
            (int) $produk->km !== (int) $validated['km'] ||
            (int) $produk->kapasitas_mesin !== (int) $validated['kapasitas_mesin'] ||
            (string) $produk->transmisi !== $validated['transmisi'] ||
            (string) $produk->warna !== trim($validated['warna']) ||
            (float) $produk->harga !== (float) $validated['harga'] ||
            (string) $produk->status_pajak !== $validated['status_pajak'] ||
            (bool) $produk->ada_stnk !== $request->boolean('ada_stnk') ||
            (bool) $produk->ada_bpkb !== $request->boolean('ada_bpkb') ||
            (bool) $produk->ada_faktur !== $request->boolean('ada_faktur') ||
            (string) $produk->nomor_rangka !== (string) $newNoRangka ||
            (string) $produk->model_3d !== (string) $model3dValue
        );

        $needsReReview = $fotoChanged || $suratChanged || $dataMotorChanged;
        $requestedAction = $validated['aksi'] ?? 'review';

        if ($requestedAction === 'draft') {
            $nextStatus = 'Draft';
        } elseif ($needsReReview || in_array($produk->status_iklan, ['Draft', 'Ditolak', 'Kedaluwarsa'], true)) {
            $nextStatus = 'Menunggu Review';
        } else {
            $nextStatus = $produk->status_iklan;
        }

        $produk->update([
            'nama_motor' => trim($validated['nama_motor']),
            'merk' => $validated['merk'],
            'merk_id' => $merkRecord ? $merkRecord->id : $produk->merk_id,
            'model_motor' => trim((string) $validated['model_motor']),
            'tipe' => ($validated['tipe'] ?? null) ?: $produk->tipe,
            'transmisi' => $validated['transmisi'],
            'warna' => trim((string) $validated['warna']),
            'warna_hex' => ($validated['warna_hex'] ?? null) ?: ($produk->warna_hex ?: '#111827'),
            'tahun' => $validated['tahun'],
            'kapasitas_mesin' => $validated['kapasitas_mesin'],
            'km' => $validated['km'],
            'kondisi' => $kondisiNorm,
            'status_pajak' => $validated['status_pajak'],
            'ada_stnk' => $request->boolean('ada_stnk'),
            'ada_bpkb' => $request->boolean('ada_bpkb'),
            'ada_faktur' => $request->boolean('ada_faktur'),
            'nomor_rangka' => $newNoRangka,
            'dokumen_surat' => $dokumenPath,
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'harga_nego' => $request->boolean('harga_nego', false),
            'kota_penjual' => $validated['kota'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoName,
            'model_3d' => $model3dValue,
            'status_iklan' => $nextStatus,
            'alasan_tolak' => $nextStatus === 'Menunggu Review' ? null : $produk->alasan_tolak,
        ]);

        $msg = $nextStatus === 'Menunggu Review'
            ? 'Perubahan disimpan. Karena data/foto/surat berubah, iklan otomatis masuk antrean Review Admin.'
            : 'Draft unit motor berhasil diperbarui.';

        return redirect()->route('penjual.produk.index')->with('success', $msg);
    }

    public function produkDestroyFoto(int $fotoId)
    {
        $foto = FotoProduk::findOrFail($fotoId);
        $produk = Produk::findOrFail($foto->id_produk);
        $this->ensureOwned($produk);

        $path = public_path('storage/img-produk/' . $foto->foto);
        if (is_file($path)) {
            @unlink($path);
        }
        $foto->delete();

        // Perubahan foto pada iklan Tayang masuk review ulang
        if ($produk->status_iklan === 'Tayang') {
            $produk->update(['status_iklan' => 'Menunggu Review']);
        }

        return redirect()->back()->with('success', 'Foto tambahan dihapus. Jika iklan sedang tayang, status dialihkan ke Menunggu Review.');
    }

    public function produkSubmitReview(string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwned($produk);

        if (!in_array($produk->status_iklan, ['Draft', 'Ditolak', 'Kedaluwarsa'], true)) {
            return redirect()->back()->with('error', 'Status iklan saat ini tidak dapat diajukan review.');
        }

        $produk->update([
            'status_iklan' => 'Menunggu Review',
            'alasan_tolak' => null,
        ]);

        return redirect()->route('penjual.produk.index')
            ->with('success', 'Iklan "' . $produk->nama_motor . '" berhasil dikirim untuk direview Admin.');
    }

    public function produkDestroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        $this->ensureOwned($produk);

        if (in_array($produk->status_iklan, ['Dipesan', 'Terjual'], true)) {
            return redirect()->route('penjual.produk.index')
                ->with('error', 'Unit berstatus Dipesan atau Terjual tidak dapat dihapus.');
        }

        $namaMotor = $produk->nama_motor;
        $result = $this->deletionService->deleteProduct($produk, false);

        if (!$result['deleted']) {
            return redirect()->route('penjual.produk.index')
                ->with('error', 'Unit motor ini sudah memiliki riwayat pesanan sehingga tidak dapat dihapus.');
        }

        return redirect()->route('penjual.produk.index')
            ->with('success', 'Unit motor "' . $namaMotor . '" berhasil dihapus.');
    }

    /**
     * 5. Pesanan Masuk (khusus milik Showroom ini)
     */
    public function pesananIndex()
    {
        $uid = Auth::user()->id_user;
        $orders = Order::with(['customer.user', 'payment', 'orderItems.produk'])
            ->whereHas('orderItems.produk', fn ($q) => $q->where('id_user', $uid))
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('penjual.pesanan.index', compact('orders'));
    }

    /**
     * 6. Chat Showroom
     */
    public function chatIndex()
    {
        $uid = Auth::user()->id_user;
        $percakapans = Percakapan::with(['produk', 'pembeli', 'pesans' => fn ($q) => $q->latest()->take(1)])
            ->withCount(['pesans as unread_count' => fn ($q) => $q
                ->where('pengirim_id', '!=', $uid)
                ->whereNull('dibaca_at')])
            ->where('penjual_id', $uid)
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('penjual.chat.index', compact('percakapans'));
    }

    /**
     * 7. Janji Cek Showroom
     */
    public function janjiIndex()
    {
        $uid = Auth::user()->id_user;
        $janjiCeks = JanjiCek::with(['produk', 'pembeli'])
            ->where('penjual_id', $uid)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('penjual.janji.index', compact('janjiCeks'));
    }

    /**
     * 8. Saldo & Pencairan (siap terhubung penuh dengan escrow di Tahap 4)
     */
    public function saldoIndex()
    {
        $uid = Auth::user()->id_user;
        $profile = $this->getOrCreateProfile();
        $pencairans = \App\Models\PencairanDana::where('id_user', $uid)
            ->orderByDesc('created_at')
            ->take(20)
            ->get();
        $ledgers = \App\Models\SaldoLedger::where('id_user', $uid)
            ->orderByDesc('id')
            ->take(30)
            ->get();

        return view('penjual.saldo.index', compact('profile', 'pencairans', 'ledgers'));
    }

    /**
     * 9. Laporan Penjualan Showroom (data riil)
     */
    public function laporanIndex(Request $request)
    {
        $uid = Auth::user()->id_user;
        $mulai = $request->query('tanggal_awal');
        $akhir = $request->query('tanggal_akhir');

        $query = Order::with(['customer.user', 'orderItems.produk'])
            ->whereHas('orderItems.produk', fn ($q) => $q->where('id_user', $uid))
            ->whereIn('status', ['completed', 'selesai', 'paid', 'dibayar']);

        if ($mulai) {
            $query->whereDate('created_at', '>=', $mulai);
        }
        if ($akhir) {
            $query->whereDate('created_at', '<=', $akhir);
        }

        $orders = $query->orderByDesc('created_at')->get();
        $totalOmzet = (float) $orders->sum('total');
        $totalTransaksi = $orders->count();

        return view('penjual.laporan.index', compact('orders', 'totalOmzet', 'totalTransaksi', 'mulai', 'akhir'));
    }

    /**
     * 10. Ulasan Pembeli untuk Showroom & Unitnya
     */
    public function ulasanIndex()
    {
        $uid = Auth::user()->id_user;
        $ulasanShowroom = UlasanPenjual::with('pembeli')
            ->where('penjual_id', $uid)
            ->orderByDesc('created_at')
            ->get();

        $ulasanProduk = Ulasan::with(['user', 'orderItem.produk'])
            ->whereHas('orderItem.produk', fn ($q) => $q->where('id_user', $uid))
            ->orderByDesc('created_at')
            ->get();

        $ratingAvg = (float) ($ulasanShowroom->avg('rating') ?? 0);

        return view('penjual.ulasan.index', compact('ulasanShowroom', 'ulasanProduk', 'ratingAvg'));
    }

    private function validateProdukRequest(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'merk' => ['required', 'string', 'max:60', Rule::exists('merks', 'nama')],
            'model_motor' => 'required|string|max:100',
            'nama_motor' => 'required|string|max:120',
            'tipe' => 'nullable|string|max:50',
            'transmisi' => 'required|in:Otomatis,Manual,Semi-Otomatis',
            'warna' => 'required|string|max:50',
            'warna_hex' => 'nullable|string|max:16',
            'tahun' => 'required|integer|min:1980|max:' . (date('Y') + 1),
            'kapasitas_mesin' => 'required|integer|min:50|max:2500',
            'km' => 'required|integer|min:0|max:9999999',
            'kondisi' => 'required|in:Sangat Baik,sangat baik,Baik,Cukup,Perlu Perhatian',
            'status_pajak' => 'required|in:Hidup,Mati',
            'nomor_rangka' => 'nullable|string|max:60',
            'harga' => 'required|numeric|min:1000000|max:999999999999',
            'stok' => 'required|integer|min:1|max:10000',
            'kota' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:3000',
            'foto' => ($isCreate ? 'required' : 'nullable') . '|file|max:2048',
            'foto_tambahan' => 'nullable|array|max:6',
            'foto_tambahan.*' => 'file|max:2048',
            'dokumen_surat' => 'nullable|file|max:4096',
            'model_3d' => 'nullable|string|max:255',
            'model_3d_file' => 'nullable|file|max:15360',
            'aksi' => 'nullable|in:draft,review',
        ]);
    }

    private function handleModel3dUpload(Request $request, ?string $current): ?string
    {
        if ($request->boolean('hapus_model_3d')) {
            return null;
        }
        if ($request->hasFile('model_3d_file')) {
            $file = $request->file('model_3d_file');
            $dir = public_path('models/uploads');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $name = date('YmdHis') . '_' . uniqid() . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            return 'uploads/' . $name;
        }
        if ($request->filled('model_3d')) {
            return trim((string) $request->input('model_3d'));
        }
        return $current;
    }
}
