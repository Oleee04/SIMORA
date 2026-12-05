<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Merk;
use App\Models\Notifikasi;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\User;
use App\Helpers\ImageHelper;
use App\Models\FotoProduk;
use App\Exports\ProdukExport;
use App\Services\AccountDeletionService;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ProdukController extends Controller
{
    public function __construct(private readonly AccountDeletionService $deletionService)
    {
    }
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $merk = trim((string) $request->query('merk', ''));
        $jenisIklan = trim((string) $request->query('jenis_iklan', ''));
        $statusIklan = trim((string) $request->query('status_iklan', ''));
        $sort = trim((string) $request->query('sort', 'terbaru'));

        $query = Produk::query();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_motor', 'like', "%{$q}%")
                    ->orWhere('id_produk', 'like', "%{$q}%")
                    ->orWhere('kode', 'like', "%{$q}%")
                    ->orWhere('merk', 'like', "%{$q}%")
                    ->orWhere('tipe', 'like', "%{$q}%")
                    ->orWhere('nama_penjual', 'like', "%{$q}%");
            });
        }

        if ($merk !== '') {
            $query->where('merk', $merk);
        }

        if ($jenisIklan !== '' && in_array($jenisIklan, Produk::JENIS_IKLAN_LIST, true)) {
            $query->where('jenis_iklan', $jenisIklan);
        }

        if ($statusIklan !== '' && in_array($statusIklan, Produk::STATUS_IKLAN_LIST, true)) {
            $query->where('status_iklan', $statusIklan);
        }

        switch ($sort) {
            case 'harga_asc':
                $query->orderBy('harga', 'asc');
                break;
            case 'harga_desc':
                $query->orderBy('harga', 'desc');
                break;
            case 'tahun_desc':
                $query->orderBy('tahun', 'desc')->orderBy('updated_at', 'desc');
                break;
            default:
                $query->orderBy('updated_at', 'desc');
                break;
        }

        $produk = $query->paginate(15)->withQueryString();

        return view('admin.produk.index', [
            'judul' => 'Data Produk',
            'index' => $produk,
            'merks' => Merk::orderBy('urutan')->orderBy('nama')->get(),
            'totalSemua' => Produk::count(),
            'totalTayang' => Produk::tayang()->count(),
            'totalTerjual' => Produk::where('status', 'Terjual')->count(),
            'totalMenungguReview' => Produk::where('status_iklan', 'Menunggu Review')->count(),
            'filters' => [
                'q' => $q,
                'merk' => $merk,
                'jenis_iklan' => $jenisIklan,
                'status_iklan' => $statusIklan,
                'sort' => $sort,
            ],
        ]);
    }

    private function showroomProductsWithoutCoverPhoto()
    {
        $missing = collect();

        Produk::where('jenis_iklan', 'Showroom')
            ->select(['id_produk', 'foto', 'nama_motor', 'nama_penjual', 'id_user', 'status_iklan', 'status'])
            ->chunkById(500, function ($products) use ($missing) {
                foreach ($products as $product) {
                    if (!$this->hasCoverPhoto($product)) {
                        $missing->push($product);
                    }
                }
            }, 'id_produk');

        return $missing;
    }

    private function hasCoverPhoto(Produk $product): bool
    {
        if (empty($product->foto)) {
            return false;
        }

        $filename = basename($product->foto);
        $directory = public_path('storage/img-produk/');

        return is_file($directory . $filename)
            || is_file($directory . 'thumb_lg_' . $filename);
    }

    private function protectedProductIdsWithOrderHistory($products)
    {
        $ids = collect();

        foreach ($products->pluck('id_produk')->chunk(500) as $productIds) {
            $ids = $ids->merge(
                OrderItem::whereIn('id_produk', $productIds)->distinct()->pluck('id_produk')
            );
        }

        return $ids->unique()->values();
    }

    private function hasProtectedSalesStatus(Produk $product): bool
    {
        return $product->status === 'Terjual'
            || in_array($product->status_iklan, ['Dipesan', 'Terjual'], true);
    }

    public function missingShowroomPhotos()
    {
        $missingProducts = $this->showroomProductsWithoutCoverPhoto();
        $historyProductIds = $this->protectedProductIdsWithOrderHistory($missingProducts);

        $deletableProducts = $missingProducts
            ->reject(function (Produk $product) use ($historyProductIds) {
                return $historyProductIds->contains($product->id_produk)
                    || $this->hasProtectedSalesStatus($product);
            })
            ->sortBy('nama_motor')
            ->values();

        $historyProtectedCount = $missingProducts
            ->filter(fn (Produk $product) => $historyProductIds->contains($product->id_produk))
            ->count();
        $statusProtectedCount = $missingProducts
            ->filter(fn (Produk $product) => !$historyProductIds->contains($product->id_produk)
                && $this->hasProtectedSalesStatus($product))
            ->count();

        return view('admin.produk.missing-photos', [
            'missingCount' => $missingProducts->count(),
            'deletableProducts' => $deletableProducts,
            'historyProtectedCount' => $historyProtectedCount,
            'statusProtectedCount' => $statusProtectedCount,
        ]);
    }

    public function destroyShowroomProductsWithoutPhotos(Request $request)
    {
        $request->validate([
            'confirmation' => 'required|in:HAPUS',
        ]);

        $candidates = $this->showroomProductsWithoutCoverPhoto();
        $deletedCount = 0;
        $skippedCount = 0;
        $failedFileCleanupCount = 0;

        foreach ($candidates as $candidate) {
            $cleanup = DB::transaction(function () use ($candidate) {
                $product = Produk::whereKey($candidate->id_produk)->lockForUpdate()->first();
                if (
                    !$product
                    || $product->jenis_iklan !== 'Showroom'
                    || $this->hasCoverPhoto($product)
                    || $this->hasProtectedSalesStatus($product)
                    || OrderItem::where('id_produk', $product->id_produk)->exists()
                ) {
                    return null;
                }

                $directory = public_path('storage/img-produk/');
                $imageNames = [];
                if (!empty($product->foto)) {
                    $filename = basename($product->foto);
                    $imageNames = [
                        $filename,
                        'thumb_lg_' . $filename,
                        'thumb_md_' . $filename,
                        'thumb_sm_' . $filename,
                    ];
                }

                $galleryNames = FotoProduk::where('id_produk', $product->id_produk)->pluck('foto');
                $imagePaths = collect($imageNames)
                    ->merge($galleryNames)
                    ->filter()
                    ->map(fn ($filename) => $directory . basename($filename))
                    ->filter(fn ($path) => is_file($path))
                    ->unique()
                    ->values()
                    ->all();

                $documentPath = $product->dokumen_surat;
                $modelPath = str_starts_with((string) $product->model_3d, 'uploads/')
                    ? public_path('models/uploads/' . basename($product->model_3d))
                    : null;

                FotoProduk::where('id_produk', $product->id_produk)->delete();
                $product->delete();

                return [
                    'id_produk' => $product->id_produk,
                    'image_paths' => $imagePaths,
                    'document_path' => $documentPath,
                    'model_path' => $modelPath,
                ];
            });

            if ($cleanup === null) {
                $skippedCount++;
                continue;
            }

            foreach ($cleanup['image_paths'] as $path) {
                if (is_file($path) && !File::delete($path)) {
                    $failedFileCleanupCount++;
                }
            }
            if ($cleanup['document_path'] && !Storage::disk('local')->delete($cleanup['document_path'])) {
                $failedFileCleanupCount++;
            }
            if ($cleanup['model_path'] && is_file($cleanup['model_path']) && !File::delete($cleanup['model_path'])) {
                $failedFileCleanupCount++;
            }

            $deletedCount++;
        }

        if ($failedFileCleanupCount > 0) {
            Log::warning('Bulk showroom product cleanup left some files behind.', [
                'deleted_products' => $deletedCount,
                'failed_file_deletions' => $failedFileCleanupCount,
            ]);
        }

        $message = "{$deletedCount} produk showroom tanpa foto berhasil dihapus. {$skippedCount} produk dilewati karena riwayat pesanan, status terlindungi, atau foto sudah diperbarui.";
        if ($failedFileCleanupCount > 0) {
            $message .= " {$failedFileCleanupCount} file terkait gagal dibersihkan dan perlu diperiksa.";
        }

        return redirect()->route('backend.produk.missing_photos')->with('success', $message);
    }

    /**
     * Halaman review iklan; status stok/transaksi dikelola di halaman data produk.
     */
    public function reviewIndex(Request $request)
    {
        $reviewStatuses = ['Draft', 'Menunggu Review', 'Tayang', 'Ditolak'];
        $statusAktif = trim((string) $request->query('status', 'Menunggu Review'));
        if ($statusAktif !== 'semua' && !in_array($statusAktif, $reviewStatuses, true)) {
            $statusAktif = 'Menunggu Review';
        }
        $q = trim((string) $request->query('q', ''));

        $query = Produk::with('user')
            ->whereIn('status_iklan', $reviewStatuses)
            ->orderBy('updated_at', 'desc');

        if ($statusAktif !== 'semua') {
            $query->where('status_iklan', $statusAktif);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_motor', 'like', "%{$q}%")
                    ->orWhere('id_produk', 'like', "%{$q}%")
                    ->orWhere('kode', 'like', "%{$q}%")
                    ->orWhere('merk', 'like', "%{$q}%")
                    ->orWhere('nama_penjual', 'like', "%{$q}%");
            });
        }

        $counts = Produk::whereIn('status_iklan', $reviewStatuses)
            ->selectRaw('status_iklan, COUNT(*) as total')
            ->groupBy('status_iklan')
            ->pluck('total', 'status_iklan')
            ->all();

        return view('admin.produk.review', [
            'judul' => 'Review Iklan',
            'items' => $query->paginate(15)->withQueryString(),
            'statusAktif' => $statusAktif,
            'reviewStatuses' => $reviewStatuses,
            'counts' => $counts,
            'totalSemua' => array_sum($counts),
            'q' => $q,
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

    private function getAvailable3dModels(): array
    {
        $files = glob(public_path('frontend/models/*.glb')) ?: [];

        return array_values(array_map(function ($absPath) {
            return 'frontend/models/' . basename($absPath);
        }, $files));
    }

    public function create()
    {
        abort(403, 'Admin tidak berjualan dan tidak dapat membuat iklan motor. Penambahan unit hanya dilakukan oleh Penjual (Showroom).');
    }

    public function store(Request $request)
    {
        abort(403, 'Admin tidak berjualan dan tidak dapat menambahkan iklan motor.');
        $validatedData = $request->validate([
            'nama_motor' => 'required|max:100',
            'merk' => ['required', 'string', 'max:60', Rule::exists('merks', 'nama')],
            'tipe' => 'required|max:50',
            'tahun' => 'required|integer',
            'kapasitas_mesin' => 'required|integer',
            'kondisi' => 'required|in:sangat baik,Baik,Cukup,Perlu Perhatian',
            'harga' => 'required|numeric',
            'status' => 'required|in:Tersedia,Terjual',
            'deskripsi' => 'required',
            'foto' => 'required|image|mimes:jpeg,jpg,png,gif|max:1024',
            'model_3d' => 'nullable|string|max:255',
            'model_3d_file' => 'nullable|file|max:15360',
            'km' => 'required|integer',
        ], [
            'nama_motor.required' => 'Nama motor harus diisi.',
            'nama_motor.max' => 'Nama motor maksimal 100 karakter.',
            

            'merk.required' => 'Merk harus diisi.',
            'merk.exists' => 'Merk yang dipilih tidak valid.',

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

        $merkRecord = Merk::where('nama', $validatedData['merk'])->first();
        $validatedData['id_produk'] = $newIdProduk;
        $validatedData['id_user'] = auth()->user()->id_user;
        $validatedData['merk_id'] = $merkRecord ? $merkRecord->id : null;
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

        if ($request->hasFile('model_3d_file')) {
            $glb = $request->file('model_3d_file');
            if (strtolower($glb->getClientOriginalExtension()) !== 'glb') {
                return redirect()->back()->withErrors(['model_3d_file' => 'File model 3D harus berekstensi .glb.'])->withInput();
            }
            $glbName = 'model_' . date('YmdHis') . '_' . uniqid() . '.glb';
            $glb->move(public_path('frontend/models'), $glbName);
            $validatedData['model_3d'] = 'frontend/models/' . $glbName;
        }
        unset($validatedData['model_3d_file']);

        Produk::create($validatedData);

        return redirect()->route('backend.produk.index')
            ->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        $produk = Produk::with('gambar')->findOrFail($id);

        return view('admin.produk.show', [
            'judul' => 'Detail Produk',
            'show' => $produk
        ]);
    }

    public function edit(string $id)
    {
        abort(403, 'Admin tidak diperbolehkan mengubah harga atau isi iklan milik Penjual. Gunakan fitur Review Iklan.');
    }

    public function update(Request $request, string $id)
    {
        abort(403, 'Admin tidak diperbolehkan mengubah harga atau isi iklan milik Penjual.');
        $produk = Produk::findOrFail($id);

        $validatedData = $request->validate([
            'nama_motor' => 'required|max:100',
            'merk' => ['required', 'string', 'max:60', Rule::exists('merks', 'nama')],
            'tipe' => 'required|max:50',
            'tahun' => 'required|integer',
            'kapasitas_mesin' => 'required|integer',
            'kondisi' => 'required|in:sangat baik,Baik,Cukup,Perlu Perhatian',
            'harga' => 'required|numeric',
            'status' => 'required|in:Tersedia,Terjual',
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:1024',
            'model_3d' => 'nullable|string|max:255',
            'model_3d_file' => 'nullable|file|max:15360',
            'km' => 'required|integer',
        ], [
            'nama_motor.required' => 'Nama motor harus diisi.',
            'nama_motor.max' => 'Nama motor maksimal 100 karakter.',
            'nama_motor.unique' => 'Nama motor sudah digunakan.',

            'merk.required' => 'Merk harus diisi.',
            'merk.exists' => 'Merk yang dipilih tidak valid.',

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

        $merkRecord = Merk::where('nama', $validatedData['merk'])->first();
        $validatedData['merk_id'] = $merkRecord ? $merkRecord->id : $produk->merk_id;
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

        if ($request->hasFile('model_3d_file')) {
            $glb = $request->file('model_3d_file');
            if (strtolower($glb->getClientOriginalExtension()) !== 'glb') {
                return redirect()->back()->withErrors(['model_3d_file' => 'File model 3D harus berekstensi .glb.'])->withInput();
            }
            $glbName = 'model_' . date('YmdHis') . '_' . uniqid() . '.glb';
            $glb->move(public_path('frontend/models'), $glbName);
            $validatedData['model_3d'] = 'frontend/models/' . $glbName;
        }
        unset($validatedData['model_3d_file']);

        $produk->update($validatedData);

        return redirect()->route('backend.produk.index')
            ->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);
        $force = $request->boolean('force');
        $redirectRoute = str_contains((string) url()->previous(), 'review-iklan')
            ? 'backend.review.index'
            : 'backend.produk.index';

        $result = $this->deletionService->deleteProduct($produk, $force);
        if (!$result['deleted']) {
            return redirect()->route($redirectRoute)
                ->with('error', $result['reason'] ?? 'Produk tidak dapat dihapus.');
        }

        return redirect()->route($redirectRoute)
            ->with('success', $force
                ? 'Produk "' . $produk->nama_motor . '" dan seluruh riwayat terkait berhasil dihapus permanen.'
                : 'Data berhasil dihapus');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'string',
            'force' => 'nullable|boolean',
        ], [
            'ids.required' => 'Pilih minimal satu produk untuk dihapus.',
            'ids.min' => 'Pilih minimal satu produk untuk dihapus.',
        ]);

        $force = $request->boolean('force');
        $deletedCount = 0;
        $skippedCount = 0;

        $products = Produk::whereIn('id_produk', $validated['ids'])->get();
        foreach ($products as $produk) {
            $res = $this->deletionService->deleteProduct($produk, $force);
            if ($res['deleted']) {
                $deletedCount++;
            } else {
                $skippedCount++;
            }
        }

        $message = "{$deletedCount} produk berhasil dihapus.";
        if ($skippedCount > 0) {
            $message .= " {$skippedCount} produk dilewati karena memiliki riwayat pesanan.";
        }

        $type = $deletedCount > 0 ? 'success' : 'error';

        return redirect()->route('backend.produk.index')->with($type, $message);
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
        return view('admin.produk.form', [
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

        return view('admin.produk.cetak', [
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
        if ($produk->status_iklan !== 'Menunggu Review') {
            return redirect()->back()
                ->with('error', 'Hanya iklan berstatus Menunggu Review yang dapat disetujui Admin.');
        }

        $produk->update([
            'status' => 'Tersedia',
            'status_iklan' => 'Tayang',
            'alasan_tolak' => null,
            'reviewed_by' => auth()->user()->id_user,
            'reviewed_at' => now(),
            'kedaluwarsa_at' => now()->addDays(60),
        ]);

        if ($produk->id_user) {
            Notifikasi::kirim(
                $produk->id_user,
                'status_iklan',
                'Iklan Disetujui & Tayang',
                'Iklan motor "' . $produk->nama_motor . '" telah disetujui admin dan sekarang tayang di SIMORA.',
                route('produk.detail', $produk->id_produk)
            );
        }

        $redirectRoute = str_contains((string) url()->previous(), 'review-iklan')
            ? 'backend.review.index'
            : 'backend.produk.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Iklan motor "' . $produk->nama_motor . '" berhasil disetujui dan sekarang tayang.');
    }

    /**
     * Admin mengaktifkan atau menonaktifkan status Iklan Unggulan.
     */
    public function toggleUnggulan(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);
        $durasiHari = (int) $request->input('durasi_hari', 7);
        $durasiHari = max(1, min(90, $durasiHari));

        $aktifkan = !$produk->isUnggulanAktif();
        $produk->update([
            'is_unggulan' => $aktifkan,
            'unggulan_sampai' => $aktifkan ? now()->addDays($durasiHari) : null,
        ]);

        if ($produk->id_user && $aktifkan) {
            Notifikasi::kirim(
                $produk->id_user,
                'status_iklan',
                'Iklan Anda Menjadi Unggulan',
                'Iklan motor "' . $produk->nama_motor . '" kini tampil sebagai Iklan Unggulan selama ' . $durasiHari . ' hari.',
                route('produk.detail', $produk->id_produk)
            );
        }

        return redirect()->route('backend.produk.index')
            ->with('success', $aktifkan
                ? 'Iklan "' . $produk->nama_motor . '" dijadikan Unggulan selama ' . $durasiHari . ' hari.'
                : 'Status Unggulan untuk "' . $produk->nama_motor . '" telah dicabut.');
    }

    /**
     * Hanya pemilik unit (Penjual) dan Admin yang berhak mengunduh/melihat dokumen surat rahasia (STNK/BPKB).
     */
    public function downloadDokumen(string $id)
    {
        $produk = Produk::findOrFail($id);
        $user = auth()->user();

        if (!$user || (!$user->isAdmin() && $produk->id_user !== $user->id_user)) {
            abort(403, 'Dokumen surat dan nomor rangka hanya dapat diakses oleh pemilik unit dan Admin.');
        }

        if (empty($produk->dokumen_surat) || !Storage::disk('local')->exists($produk->dokumen_surat)) {
            abort(404, 'Dokumen surat tidak ditemukan.');
        }

        return Storage::disk('local')->response($produk->dokumen_surat);
    }

    /**
     * Admin menolak iklan yang menunggu review.
     */
    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'alasan_tolak' => 'required|string|min:5|max:500',
        ], [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi agar penjual mengetahui perbaikannya.',
            'alasan_tolak.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $produk = Produk::findOrFail($id);
        if ($produk->status_iklan !== 'Menunggu Review') {
            return redirect()->back()
                ->with('error', 'Admin hanya dapat menolak iklan yang sedang menunggu review.');
        }

        $alasan = trim($validated['alasan_tolak']);
        $produk->update([
            'status_iklan' => 'Ditolak',
            'alasan_tolak' => $alasan,
            'reviewed_by' => auth()->user()->id_user,
            'reviewed_at' => now(),
        ]);

        if ($produk->id_user) {
            Notifikasi::kirim(
                $produk->id_user,
                'status_iklan',
                'Iklan Ditolak Admin',
                'Iklan motor "' . $produk->nama_motor . '" ditolak. Alasan: ' . $alasan,
                route('iklan.saya.index', ['status' => 'Ditolak'])
            );
        }

        $redirectRoute = str_contains((string) url()->previous(), 'review-iklan')
            ? 'backend.review.index'
            : 'backend.produk.index';

        return redirect()->route($redirectRoute)
            ->with('success', 'Iklan motor "' . $produk->nama_motor . '" telah ditolak.');
    }

    private function resolveModel3dUrl(?string $model3d, ?Produk $unit = null): ?string
    {
        return null;
    }

    private function buildUnitDetailPayload(Produk $unit): array
    {
        $photos = [];
        $mainPhoto = ($unit->foto && is_file(public_path('storage/img-produk/thumb_lg_' . $unit->foto)))
            ? asset('storage/img-produk/thumb_lg_' . $unit->foto)
            : (($unit->foto && is_file(public_path('storage/img-produk/' . $unit->foto)))
                ? asset('storage/img-produk/' . $unit->foto)
                : asset('image/no-image.png'));
        $photos[] = $mainPhoto;

        $extras = FotoProduk::where('id_produk', $unit->id_produk)->get();
        foreach ($extras as $ex) {
            if ($ex->foto && is_file(public_path('storage/img-produk/' . $ex->foto))) {
                $photos[] = asset('storage/img-produk/' . $ex->foto);
            }
        }

        return [
            'id_produk' => $unit->id_produk,
            'nama_motor' => $unit->nama_motor,
            'merk' => $unit->merk ?? '-',
            'model_motor' => $unit->model_motor ?? $unit->nama_motor,
            'warna' => $unit->warna ?? 'Standar',
            'warna_hex' => $unit->warna_hex ?? '#111827',
            'harga' => (float) $unit->harga,
            'harga_formatted' => 'Rp ' . number_format((float) $unit->harga, 0, ',', '.'),
            'harga_nego' => (bool) ($unit->harga_nego ?? false),
            'tahun' => $unit->tahun ?? '-',
            'km' => (int) ($unit->km ?? 0),
            'km_formatted' => $unit->km ? number_format((int) $unit->km, 0, ',', '.') . ' KM' : '-',
            'kapasitas_mesin' => $unit->kapasitas_mesin ?? '-',
            'transmisi' => $unit->transmisi ?? 'Otomatis',
            'tipe' => $unit->tipe ?? '-',
            'kondisi' => ucfirst((string) ($unit->kondisi ?? '-')),
            'status' => $unit->status ?? 'Tersedia',
            'status_iklan' => $unit->status_iklan ?? 'Tayang',
            'status_pajak' => $unit->status_pajak ?? 'Hidup',
            'ada_stnk' => (bool) $unit->ada_stnk,
            'ada_bpkb' => (bool) $unit->ada_bpkb,
            'ada_faktur' => (bool) $unit->ada_faktur,
            'kota_penjual' => $unit->kota_penjual ?: (optional(optional($unit->user)->showroomProfile)->kota ?: 'Indonesia'),
            'deskripsi' => $unit->deskripsi_publik ? strip_tags($unit->deskripsi_publik) : 'Motor siap pakai. Silakan lakukan Janji Cek langsung di showroom sebelum checkout.',
            'photos' => $photos,
            'model_3d_url' => $this->resolveModel3dUrl($unit->model_3d, $unit),
            'detail_url' => route('produk.detail', $unit->id_produk),
            'cart_url' => route('order.addToCart', $unit->id_produk),
            'chat_url' => route('chat.start', $unit->id_produk),
            'janji_url' => route('janji.store', $unit->id_produk),
            'favorit_url' => route('favorit.toggle', $unit->id_produk),
            'bandingkan_url' => route('bandingkan.toggle', $unit->id_produk),
        ];
    }

    public function detail(string $id)
    {
        $detail = Produk::with(['user.showroomProfile'])->findOrFail($id);

        if (!$detail->isVisibleToPublic()) {
            $user = auth()->user();
            $canInspect = $user && ($user->isAdmin() || $detail->id_user === $user->id_user);
            if (!$canInspect) {
                abort(404);
            }
        }

        $fotoProdukTambahan = FotoProduk::where('id_produk', $id)->get();

        // Pilihan warna: HANYA dari unit tersedia (Tayang & Tersedia) dengan model_motor & showroom (id_user) yang sama
        $varianQuery = Produk::with('user.showroomProfile')
            ->where('id_user', $detail->id_user)
            ->where('status', 'Tersedia')
            ->where('status_iklan', 'Tayang');

        if (!empty($detail->model_motor)) {
            $varianQuery->where('model_motor', $detail->model_motor);
        } else {
            $varianQuery->where('id_produk', $detail->id_produk);
        }

        $varianUnits = $varianQuery->orderBy('warna')->get();
        if (!$varianUnits->contains('id_produk', $detail->id_produk)) {
            $varianUnits->prepend($detail);
        }

        $variantPayloads = [];
        foreach ($varianUnits as $vu) {
            $variantPayloads[$vu->id_produk] = $this->buildUnitDetailPayload($vu);
        }

        return view('katalog.detail', [
            'judul' => $detail->nama_motor,
            'row' => $detail,
            'fotoProdukTambahan' => $fotoProdukTambahan,
            'activePayload' => $variantPayloads[$detail->id_produk],
            'variantPayloads' => $variantPayloads,
        ]);
    }

    public function produkAll(Request $request)
    {
        $validated = $request->validate([
            'q' => 'nullable|string|max:100',
            'merk' => 'nullable|string|max:60',
            'showroom' => 'nullable|string|max:50',
            'tahun' => 'nullable|integer|min:1980|max:' . (date('Y') + 1),
            'tahun_min' => 'nullable|integer|min:1980|max:' . (date('Y') + 1),
            'tahun_max' => 'nullable|integer|min:1980|max:' . (date('Y') + 1),
            'tipe' => 'nullable|string|max:50',
            'harga' => 'nullable|in:dibawah_10,10_15,15_20,20_25,diatas_25',
            'harga_min' => 'nullable|numeric|min:0',
            'harga_max' => 'nullable|numeric|min:0',
            'km_max' => 'nullable|integer|min:0',
            'cc_min' => 'nullable|integer|min:0',
            'cc_max' => 'nullable|integer|min:0',
            'kota' => 'nullable|string|max:80',
            'jarak' => 'nullable|numeric|min:1|max:500',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'status_pajak' => 'nullable|in:Hidup,Mati',
            'sort' => 'nullable|in:terbaru,termurah,termahal,terdekat',
        ], [
            'tahun.integer' => 'Tahun harus berupa angka.',
            'harga_min.numeric' => 'Harga minimum harus berupa angka.',
            'harga_max.numeric' => 'Harga maksimum harus berupa angka.',
            'km_max.integer' => 'Kilometer maksimal harus berupa angka.',
            'status_pajak.in' => 'Status pajak harus Hidup atau Mati.',
            'sort.in' => 'Pilihan urutan tidak valid.',
        ]);

        $query = Produk::with(['user', 'merkRelasi'])->tayang();

        // Pencarian kata kunci
        if (!empty($validated['q'])) {
            $kw = '%' . trim($validated['q']) . '%';
            $query->where(function ($sub) use ($kw) {
                $sub->where('nama_motor', 'LIKE', $kw)
                    ->orWhere('merk', 'LIKE', $kw)
                    ->orWhere('tipe', 'LIKE', $kw)
                    ->orWhere('kota_penjual', 'LIKE', $kw)
                    ->orWhere('deskripsi', 'LIKE', $kw);
            });
        }

        // Filter merk (termasuk kelompok khusus "lainnya" = selain 5 merk utama)
        if (!empty($validated['merk'])) {
            if (strtolower($validated['merk']) === 'lainnya') {
                $utamaNames = Merk::utama()->pluck('nama')->all();
                if (!empty($utamaNames)) {
                    $query->whereNotIn('merk', $utamaNames);
                }
            } else {
                $query->where('merk', $validated['merk']);
            }
        }

        // Filter showroom (berdasarkan id_user penjual)
        if (!empty($validated['showroom'])) {
            $query->where('id_user', $validated['showroom']);
        }

        // Filter tahun
        if (!empty($validated['tahun'])) {
            $query->where('tahun', $validated['tahun']);
        }
        if (!empty($validated['tahun_min'])) {
            $query->where('tahun', '>=', $validated['tahun_min']);
        }
        if (!empty($validated['tahun_max'])) {
            $query->where('tahun', '<=', $validated['tahun_max']);
        }

        // Filter tipe
        if (!empty($validated['tipe'])) {
            $query->where('tipe', 'LIKE', '%' . $validated['tipe'] . '%');
        }

        // Filter harga (rentang cepat maupun angka min/max)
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
        if (isset($validated['harga_min']) && $validated['harga_min'] !== null && $validated['harga_min'] !== '') {
            $query->where('harga', '>=', (float) $validated['harga_min']);
        }
        if (isset($validated['harga_max']) && $validated['harga_max'] !== null && $validated['harga_max'] !== '') {
            $query->where('harga', '<=', (float) $validated['harga_max']);
        }

        // Filter KM, CC, Kota, Status Pajak
        if (!empty($validated['km_max'])) {
            $query->where('km', '<=', (int) $validated['km_max']);
        }
        if (!empty($validated['cc_min'])) {
            $query->where('kapasitas_mesin', '>=', (int) $validated['cc_min']);
        }
        if (!empty($validated['cc_max'])) {
            $query->where('kapasitas_mesin', '<=', (int) $validated['cc_max']);
        }
        if (!empty($validated['kota'])) {
            $query->where('kota_penjual', 'LIKE', '%' . trim($validated['kota']) . '%');
        }
        if (!empty($validated['status_pajak'])) {
            $query->where('status_pajak', $validated['status_pajak']);
        }

        // Filter jarak & pengurutan terdekat menggunakan rumus Haversine bila koordinat tersedia
        $hasCoords = isset($validated['lat'], $validated['lng'])
            && $validated['lat'] !== null && $validated['lng'] !== null;

        if ($hasCoords) {
            $lat = (float) $validated['lat'];
            $lng = (float) $validated['lng'];
            $haversine = '(6371 * acos(LEAST(1, GREATEST(-1, cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))))';

            $query->select('produk.*')
                ->selectRaw("CASE WHEN latitude IS NOT NULL AND longitude IS NOT NULL THEN {$haversine} ELSE NULL END AS jarak_km", [$lat, $lng, $lat]);

            if (!empty($validated['jarak'])) {
                $query->whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->whereRaw("{$haversine} <= ?", [$lat, $lng, $lat, (float) $validated['jarak']]);
            }
        }

        // Pengurutan
        $sort = $validated['sort'] ?? 'terbaru';
        if ($sort === 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($sort === 'termahal') {
            $query->orderBy('harga', 'desc');
        } elseif ($sort === 'terdekat' && $hasCoords) {
            $query->orderByRaw('jarak_km IS NULL ASC')
                ->orderBy('jarak_km', 'asc');
        } else {
            $query->urutanMarketplace();
        }

        $produk = $query
            ->paginate(12)
            ->appends($request->query());

        $merks = Merk::aktif()->get();
        $kotaList = Produk::tayang()
            ->whereNotNull('kota_penjual')
            ->where('kota_penjual', '!=', '')
            ->distinct()
            ->orderBy('kota_penjual')
            ->pluck('kota_penjual');

        $unitCountsBySeller = Produk::tayang()
            ->selectRaw('id_user, COUNT(*) as total')
            ->groupBy('id_user')
            ->pluck('total', 'id_user');

        $showroomList = User::with('showroomProfile')
            ->where('role', '4')
            ->where('status', 1)
            ->where(function ($sub) use ($unitCountsBySeller) {
                $sub->where('is_verified', true)
                    ->orWhereIn('id_user', $unitCountsBySeller->keys()->all());
            })
            ->get()
            ->map(function ($u) use ($unitCountsBySeller) {
                return [
                    'id_user' => $u->id_user,
                    'nama' => optional($u->showroomProfile)->nama_showroom ?: $u->nama,
                    'total' => (int) ($unitCountsBySeller[$u->id_user] ?? 0),
                ];
            })
            ->sortBy('nama', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('katalog.index', [
            'judul' => 'Daftar Motor Bekas',
            'produk' => $produk,
            'merks' => $merks,
            'kotaList' => $kotaList,
            'showroomList' => $showroomList,
            'sortAktif' => $sort,
        ]);
    }

    /**
     * API Daftar Merk & Jumlah Unit Realtime untuk Tirai Lobby Showroom 3D.
     */
    public function apiShowroomBrands()
    {
        $utama = Merk::utama()->get();
        $utamaNames = $utama->pluck('nama')->all();

        $countsByMerk = Produk::tayang()
            ->selectRaw('merk, COUNT(*) as total')
            ->groupBy('merk')
            ->pluck('total', 'merk');

        $curtains = $utama->map(function ($m) use ($countsByMerk) {
            return [
                'key' => $m->nama,
                'label' => $m->nama,
                'slug' => $m->slug,
                'is_lainnya' => false,
                'unit_count' => (int) ($countsByMerk[$m->nama] ?? 0),
            ];
        })->values();

        // Hitung sub-merk di luar merk utama untuk tirai "Merk Lainnya"
        $lainnyaMerks = Merk::lainnya()->get()->map(function ($m) use ($countsByMerk) {
            return [
                'nama' => $m->nama,
                'slug' => $m->slug,
                'unit_count' => (int) ($countsByMerk[$m->nama] ?? 0),
            ];
        })->values();

        $lainnyaTotal = (int) Produk::tayang()
            ->when(!empty($utamaNames), fn ($q) => $q->whereNotIn('merk', $utamaNames))
            ->count();

        $curtains->push([
            'key' => 'lainnya',
            'label' => 'Merk Lainnya',
            'slug' => 'merk-lainnya',
            'is_lainnya' => true,
            'unit_count' => $lainnyaTotal,
            'sub_merks' => $lainnyaMerks,
        ]);

        return response()->json([
            'status' => 'success',
            'server_time' => now()->toIso8601String(),
            'curtains' => $curtains,
        ]);
    }

    /**
     * API Real-Time Showroom Motors untuk 3D Showroom & Live Sync (mendukung filter per merk & sub_merk).
     */
    public function apiShowroomMotors(Request $request)
    {
        $merkParam = trim((string) $request->query('merk', ''));
        $subMerkParam = trim((string) $request->query('sub_merk', ''));

        $query = Produk::with('user')->tayang();

        if ($merkParam !== '') {
            if (strtolower($merkParam) === 'lainnya') {
                $utamaNames = Merk::utama()->pluck('nama')->all();
                if (!empty($utamaNames)) {
                    $query->whereNotIn('merk', $utamaNames);
                }
                if ($subMerkParam !== '' && strtolower($subMerkParam) !== 'all') {
                    $query->where('merk', $subMerkParam);
                }
            } else {
                $query->where('merk', $merkParam);
            }
        }

        $motors = $query
            ->urutanMarketplace()
            ->get()
            ->values()
            ->map(function ($item) {
                $fotoThumb = $item->foto ? public_path('storage/img-produk/thumb_md_' . $item->foto) : null;
                $fotoOrig = $item->foto ? public_path('storage/img-produk/' . $item->foto) : null;

                if ($fotoThumb && file_exists($fotoThumb)) {
                    $fotoUrl = asset('storage/img-produk/thumb_md_' . $item->foto);
                } elseif ($fotoOrig && file_exists($fotoOrig)) {
                    $fotoUrl = asset('storage/img-produk/' . $item->foto);
                } else {
                    $fotoUrl = asset('image/no-image.png');
                }

                $model3dUrl = null;
                if (!empty($item->model_3d)) {
                    $candidate = public_path(ltrim($item->model_3d, '/'));
                    if (file_exists($candidate)) {
                        $model3dUrl = asset(ltrim($item->model_3d, '/'));
                    }
                }

                return [
                    'id_produk'       => $item->id_produk,
                    'nama_motor'      => $item->nama_motor,
                    'merk'            => $item->merk ?? '-',
                    'tipe'            => $item->tipe ?? 'Matic',
                    'tahun'           => (int) ($item->tahun ?? 2022),
                    'kapasitas_mesin' => (int) ($item->kapasitas_mesin ?? 125),
                    'km'              => (int) ($item->km ?? 0),
                    'kondisi'         => ucfirst($item->kondisi ?? 'Baik'),
                    'kota'            => $item->kota_penjual ?: 'Lokasi belum diisi',
                    'harga'           => (float) ($item->harga ?? 0),
                    'harga_formatted' => 'Rp ' . number_format((float) $item->harga, 0, ',', '.'),
                    'status'          => $item->status ?? 'Tersedia',
                    'foto_url'        => $fotoUrl,
                    'has_3d_model'    => $model3dUrl !== null,
                    'model_3d_url'    => $model3dUrl,
                    'detail_url'      => route('produk.detail', $item->id_produk),
                    'cart_url'        => route('order.addToCart', $item->id_produk),
                    'updated_at'      => $item->updated_at ? $item->updated_at->toIso8601String() : now()->toIso8601String(),
                ];
            });

        return response()->json([
            'status'      => 'success',
            'merk'        => $merkParam ?: 'all',
            'count'       => $motors->count(),
            'server_time' => now()->toIso8601String(),
            'motors'      => $motors,
        ]);
    }

    /**
     * Halaman Marketplace: Titip Jual / Jual Motor Saya
     */
    public function jualMotor()
    {
        return view('customer.iklan.jual', [
            'judul' => 'Jual Motor di Marketplace SIMORA',
            'sub'   => 'Pasang iklan motor bekas Anda di Marketplace & Virtual Showroom SIMORA',
            'merks' => Merk::aktif()->get(),
        ]);
    }

    /**
     * Proses Pengajuan Jual Motor oleh Customer / Mitra Showroom
     */
    public function prosesJualMotor(Request $request)
    {
        $request->validate([
            'jenis_iklan'     => 'nullable|in:Jual Sendiri',
            'nama_penjual'    => 'required|string|max:100',
            'no_wa'           => 'required|string|max:20',
            'kota'            => 'required|string|max:50',
            'nama_motor'      => 'required|string|max:100',
            'merk'            => ['required', 'string', 'max:60', Rule::exists('merks', 'nama')],
            'tipe'            => 'nullable|string|max:50',
            'transmisi'       => 'nullable|in:Otomatis,Manual,Semi-Otomatis',
            'tahun'           => 'required|numeric|min:1980|max:' . (date('Y') + 1),
            'kapasitas_mesin' => 'nullable|integer|min:50|max:2500',
            'km'              => 'nullable|integer|min:0',
            'harga'           => 'required|numeric|min:1000000',
            'harga_nego'      => 'nullable|boolean',
            'kondisi'         => 'required|in:Sangat Baik,sangat baik,Baik,Cukup,Perlu Perhatian',
            'status_pajak'    => 'nullable|in:Hidup,Mati',
            'nomor_rangka'    => 'nullable|string|max:60',
            'dokumen_surat'   => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:4096',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'foto_tambahan.*' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'aksi'            => 'nullable|in:draft,review',
        ], [
            'nama_penjual.required' => 'Nama pemilik/mitra wajib diisi.',
            'no_wa.required'        => 'Nomor WhatsApp wajib diisi.',
            'kota.required'         => 'Kota/Lokasi wajib diisi.',
            'nama_motor.required'   => 'Nama dan tipe motor wajib diisi.',
            'merk.required'         => 'Merk motor wajib dipilih.',
            'merk.exists'           => 'Merk motor yang dipilih tidak valid.',
            'tahun.required'        => 'Tahun pembuatan wajib diisi.',
            'harga.required'        => 'Harga jual wajib diisi.',
            'kondisi.required'      => 'Kondisi fisik & mesin wajib dipilih.',
            'kondisi.in'            => 'Kondisi fisik & mesin tidak valid.',
            'dokumen_surat.mimes'   => 'Dokumen surat harus berformat JPG, PNG, atau PDF.',
        ]);

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoName = 'jual_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/img-produk'), $fotoName);
        }

        // Dokumen surat disimpan di storage privat (tidak dapat diakses lewat URL publik)
        $dokumenPath = null;
        if ($request->hasFile('dokumen_surat')) {
            $dokumenPath = $request->file('dokumen_surat')->store('private/dokumen-iklan', 'local');
        }

        // Generate id_produk unik
        $idProduk = 'P' . strtoupper(substr($request->merk, 0, 1)) . rand(100, 999);
        while (Produk::where('id_produk', $idProduk)->exists()) {
            $idProduk = 'P' . strtoupper(substr($request->merk, 0, 1)) . rand(100, 999);
        }

        $kondisiNormalized = strtolower($request->kondisi) === 'sangat baik'
            ? 'sangat baik'
            : $request->kondisi;

        $merkRecord = Merk::where('nama', $request->merk)->first();
        $statusIklan = $request->input('aksi') === 'draft' ? 'Draft' : 'Menunggu Review';
        $jenisIklan = $request->input('jenis_iklan') ?: 'Jual Sendiri';

        Produk::create([
            'id_produk'       => $idProduk,
            'jenis_iklan'     => $jenisIklan,
            'nama_motor'      => $request->nama_motor,
            'merk'            => $request->merk,
            'merk_id'         => $merkRecord ? $merkRecord->id : null,
            'tipe'            => $request->tipe ?? 'Matic',
            'transmisi'       => $request->transmisi ?? 'Otomatis',
            'tahun'           => $request->tahun,
            'kapasitas_mesin' => $request->kapasitas_mesin ?? 125,
            'km'              => $request->km ?? 10000,
            'kondisi'         => $kondisiNormalized,
            'status_pajak'    => $request->status_pajak ?? 'Hidup',
            'ada_stnk'        => $request->has('ada_stnk') ? $request->boolean('ada_stnk') : true,
            'ada_bpkb'        => $request->has('ada_bpkb') ? $request->boolean('ada_bpkb') : true,
            'ada_faktur'      => $request->boolean('ada_faktur'),
            'nomor_rangka'    => $request->nomor_rangka,
            'dokumen_surat'   => $dokumenPath,
            'harga'           => $request->harga,
            'harga_nego'      => $request->has('harga_nego') ? $request->boolean('harga_nego') : true,
            'status'          => 'Tersedia',
            'status_iklan'    => $statusIklan,
            'deskripsi'       => $request->deskripsi ?: 'Motor bekas yang diajukan penjual melalui SIMORA.',
            'foto'            => $fotoName,
            'id_user'         => auth()->user()->id_user,
            'nama_penjual'    => $request->nama_penjual,
            'kota_penjual'    => $request->kota,
            'kontak_penjual'  => $request->no_wa,
        ]);

        // Simpan multi-foto tambahan bila ada
        if ($request->hasFile('foto_tambahan')) {
            foreach ($request->file('foto_tambahan') as $extraFile) {
                $extraName = 'jual_ext_' . time() . '_' . uniqid() . '.' . $extraFile->getClientOriginalExtension();
                $extraFile->move(public_path('storage/img-produk'), $extraName);
                FotoProduk::create([
                    'id_produk' => $idProduk,
                    'foto' => $extraName,
                ]);
            }
        }

        return redirect()->route('jual.motor')->with('success_submission', [
            'nama_motor'   => $request->nama_motor,
            'nama_penjual' => $request->nama_penjual,
            'harga'        => $request->harga,
            'id_produk'    => $idProduk,
            'status_iklan' => $statusIklan,
            'jenis_iklan'  => $jenisIklan,
        ]);
    }
}