<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\JanjiCek;
use App\Models\Laporan;
use App\Models\Notifikasi;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\FotoProduk;
use App\Models\Percakapan;
use App\Models\PencairanDana;
use App\Models\Produk;
use App\Models\SaldoLedger;
use App\Models\ShowroomProfile;
use App\Models\Ulasan;
use App\Models\UlasanPenjual;
use App\Models\User;
use App\Services\AccountDeletionService;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\DB;
use App\Helpers\ImageHelper; 
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function __construct(private readonly AccountDeletionService $deletionService)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function index() 
    { 
        $user = User::whereNotIn('role', ['2', '4'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.user.index', [ 
            'judul' => 'Data Admin & Pengelola',
            'listType' => 'admins',
            'index' => $user
        ]); 
    } 

    public function showrooms(Request $request)
    {
        $showroomsArchived = $request->boolean('arsip');
        $showrooms = User::with('showroomProfile')
            ->where('role', '4')
            ->where('status', $showroomsArchived ? 0 : 1)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.user.index', [
            'judul' => $showroomsArchived ? 'Arsip Showroom' : 'Data Showroom',
            'listType' => 'showrooms',
            'showroomsArchived' => $showroomsArchived,
            'index' => $showrooms,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create', [ 
            'judul' => 'Tambah User', 
        ]); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|max:255|email|unique:user',
            'role' => 'required|in:0,2,4',
            'hp' => 'required|min:10|max:13',
            'password' => 'required|min:4|confirmed',
            'foto' => 'image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ], [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.'
        ]);

        $validatedData['status'] = 1;
        // Penjual baru default belum terverifikasi sampai diverifikasi Admin
        $validatedData['is_verified'] = (string) $validatedData['role'] === '4' ? false : true;

        // Generate ID user unik: U + roleCode + 3 digit global urutan
        do {
            $newId = User::generateUserId($request->role);
        } while (User::where('id_user', $newId)->exists());

        $validatedData['id_user'] = $newId;

        // Upload foto jika ada
        if ($request->file('foto')) {
            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory = 'storage/img-user/';
            ImageHelper::uploadAndResize($file, $directory, $originalFileName, 385, 400);
            $validatedData['foto'] = $originalFileName;
        }

        // Validasi password kombinasi
        $password = $request->input('password');
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/';

        if (!preg_match($pattern, $password)) {
            return redirect()->back()->withErrors([
                'password' => 'Password harus terdiri dari kombinasi huruf besar, huruf kecil, angka, dan simbol karakter.'
            ])->withInput();
        }

        // Enkripsi password
        $validatedData['password'] = Hash::make($password);

        DB::transaction(function () use ($validatedData) {
            $user = User::create($validatedData);

            if ((string) $user->role === '2') {
                $firstName = explode(' ', trim($user->nama))[0] ?: 'Customer';
                Customer::create([
                    'id_customer' => Customer::generateCustomerId($firstName),
                    'id_user' => $user->id_user,
                ]);
            } elseif ((string) $user->role === '4') {
                ShowroomProfile::create([
                    'id_user' => $user->id_user,
                    'nama_showroom' => $user->nama,
                    'slug' => \Illuminate\Support\Str::slug($user->nama) . '-' . strtolower($user->id_user),
                    'kontak_wa' => $user->hp,
                ]);
            }
        });

        return redirect()->route('backend.user.index')->with('success', 'Data berhasil tersimpan');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $targetUser = User::with(['customer', 'showroomProfile'])->findOrFail($id);
        $produkCount = $targetUser->isPenjual()
            ? Produk::where('id_user', $targetUser->id_user)->count()
            : 0;

        return view('admin.user.show', [
            'judul' => 'Detail Pengguna',
            'targetUser' => $targetUser,
            'produkCount' => $produkCount,
            'backRoute' => $targetUser->isPenjual() ? 'backend.showroom.index' : 'backend.user.index',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id); 
        return view('admin.user.edit', [
            'judul' => 'Ubah User', 
            'edit' => $user 
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $actor = auth()->user();

        $rules = [
            'nama' => 'required|max:255',
            'role' => 'required|in:0,2,4',
            'status' => 'required|in:0,1',
            'hp' => 'required|min:10|max:13',
            'foto' => 'image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ];
        $messages = [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.'
        ];

        if ($request->email != $user->email) {
            $rules['email'] = 'required|max:255|email|unique:user';
        }
        $validatedData = $request->validate($rules, $messages);

        $targetRole = (string) $validatedData['role'];
        $targetStatus = (int) $validatedData['status'];

        // 1. Admin tidak dapat menurunkan role atau memblokir/menonaktifkan dirinya sendiri
        if ($actor->id_user === $user->id_user) {
            if ($targetRole !== (string) $user->role) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Anda tidak diperbolehkan menurunkan atau mengubah role akun Anda sendiri.');
            }
            if ($targetStatus === 0) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Anda tidak diperbolehkan memblokir atau menonaktifkan akun Anda sendiri.');
            }
        }

        // 2. Proteksi Minimal 1 Admin Aktif di platform
        if ($user->isAdmin() && ($targetRole !== '0' || $targetStatus === 0)) {
            if (User::activeAdminCount($user->id_user) < 1) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Gagal: Platform wajib memiliki minimal 1 akun Admin yang aktif.');
            }
        }
  
        // menggunakan ImageHelper 
        if ($request->file('foto')) { 
            //hapus gambar lama 
            if ($user->foto) { 
                $oldImagePath = public_path('storage/img-user/') . $user->foto; 
                if (file_exists($oldImagePath)) { 
                    unlink($oldImagePath); 
                } 
            } 
             $file = $request->file('foto'); 
             $extension = $file->getClientOriginalExtension(); 
             $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension; 
             $directory = 'storage/img-user/'; 
             // Simpan gambar dengan ukuran yang ditentukan 
             ImageHelper::uploadAndResize($file, $directory, $originalFileName, 385, 400); // null (jika tinggi otomatis) 
             // Simpan nama file asli di database 
             $validatedData['foto'] = $originalFileName; 
         } 
  
         $user->update($validatedData); 
         return redirect()->route('backend.user.index')->with('success', 'Data berhasil diperbaharui'); 
    }

    /**
     * Halaman Profil Saya untuk Admin / Super Admin (tidak mengizinkan perubahan role/status).
     */
    public function profile()
    {
        return view('admin.user.profil', [
            'judul' => 'Profil Saya',
            'user' => auth()->user(),
        ]);
    }

    /**
     * Perbarui profil akun sendiri tanpa pernah mengubah role atau status.
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'nama' => 'required|string|max:255',
            'hp' => 'required|string|min:10|max:15',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif|file|max:1024',
            'password' => 'nullable|string|min:6|confirmed',
        ];

        if ($request->email !== $user->email) {
            $rules['email'] = 'required|email|max:255|unique:user,email';
        } else {
            $rules['email'] = 'required|email|max:255';
        }

        $validated = $request->validate($rules);

        $updateData = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'hp' => $validated['hp'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        if ($request->file('foto')) {
            if (!empty($user->foto)) {
                $oldImagePath = public_path('storage/img-user/') . $user->foto;
                if (is_file($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
            $file = $request->file('foto');
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $originalFileName, 385, 400);
            $updateData['foto'] = $originalFileName;
        }

        $user->update($updateData);

        return redirect()->route('backend.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $redirectRoute = $user->isPenjual() ? 'backend.showroom.index' : 'backend.user.index';

        if ($user->id_user === auth()->user()->id_user) {
            return redirect()->route($redirectRoute)
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Proteksi Minimal 1 Admin Aktif
        if ($user->isAdmin() && User::activeAdminCount($user->id_user) < 1) {
            return redirect()->route($redirectRoute)
                ->with('error', 'Gagal menghapus: Platform wajib memiliki minimal 1 akun Admin yang aktif.');
        }

        $force = $request->boolean('force');

        if ($user->isPenjual()) {
            $namaShowroom = optional($user->showroomProfile)->nama_showroom ?: $user->nama;
            $removal = $this->deletionService->removeShowroom($user, $force);

            if ($force) {
                $routeParams = $request->boolean('from_arsip') ? ['arsip' => 1] : [];
                return redirect()->route($redirectRoute, $routeParams)->with(
                    'success',
                    'Akun showroom "' . $namaShowroom . '", ' . $removal['deletedProductCount'] . ' produk, dan seluruh data terkait berhasil dihapus permanen.'
                );
            }

            $message = $removal['accountHasHistory']
                ? 'Showroom dipindahkan ke arsip. ' . $removal['deletedProductCount'] . ' produk tanpa riwayat dihapus; ' . $removal['archivedProductCount'] . ' produk ber-riwayat disimpan.'
                : 'Showroom dan ' . $removal['deletedProductCount'] . ' produk tanpa riwayat berhasil dihapus.';

            return redirect()->route($redirectRoute)->with('success', $message);
        }

        if (!$force && $user->produk()->exists()) {
            return redirect()->route($redirectRoute)
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki produk. Hapus produk yang dapat dihapus terlebih dahulu; produk dengan riwayat transaksi harus tetap dipertahankan.');
        }

        if ($force && $user->produk()->exists()) {
            foreach ($user->produk()->get() as $product) {
                $this->deletionService->deleteProduct($product, true);
            }
        }

        $this->deletionService->deleteUser($user);

        return redirect()->route($redirectRoute)->with('success', 'Data berhasil dihapus');
    }

    /**
     * Pulihkan akun showroom yang berada di Arsip Showroom agar kembali aktif.
     */
    public function restoreShowroom(string $id)
    {
        $user = User::where('id_user', $id)->where('role', '4')->firstOrFail();
        $user->update(['status' => 1]);

        $namaShowroom = optional($user->showroomProfile)->nama_showroom ?: $user->nama;

        return redirect()->route('backend.showroom.index', ['arsip' => 1])
            ->with('success', 'Showroom "' . $namaShowroom . '" berhasil dipulihkan ke daftar showroom aktif.');
    }

    /**
     * Admin menyetujui atau mencabut status Penjual Terverifikasi (user.is_verified).
     */
    public function toggleVerified(string $id)
    {
        $user = User::findOrFail($id);
        $nextState = !$user->is_verified;
        $user->update(['is_verified' => $nextState]);

        Notifikasi::kirim(
            $user->id_user,
            'status_iklan',
            $nextState ? 'Akun Penjual Terverifikasi' : 'Status Verifikasi Dicabut',
            $nextState
                ? 'Selamat! Akun Anda kini memiliki lencana Penjual Terverifikasi di SIMORA.'
                : 'Status lencana Penjual Terverifikasi Anda telah dicabut oleh admin.',
            route('penjual.profil', $user->id_user)
        );

        $referer = (string) request()->headers->get('referer', '');
        if (str_contains($referer, 'backend/showroom')) {
            $targetRoute = 'backend.showroom.index';
        } elseif (str_contains($referer, 'backend/customer')) {
            $targetRoute = 'backend.customer.index';
        } else {
            $targetRoute = 'backend.user.index';
        }

        return redirect()->route($targetRoute)
            ->with('success', $nextState
                ? 'User "' . $user->nama . '" berhasil diverifikasi.'
                : 'Verifikasi user "' . $user->nama . '" telah dicabut.');
    }

    public function formUser() 
    { 
        return view('admin.user.form', [ 
            'judul' => 'Laporan Data User', 
        ]); 
    } 
 
    public function cetakUser(Request $request) 
    { 
        // Menambahkan aturan validasi 
        $request->validate([ 
            'tanggal_awal' => 'required|date', 
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal', 
        ], [ 
            'tanggal_awal.required' => 'Tanggal Awal harus diisi.', 
            'tanggal_akhir.required' => 'Tanggal Akhir harus diisi.', 
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.', 
        ]); 
 
        $tanggalAwal = $request->input('tanggal_awal'); 
        $tanggalAkhir = $request->input('tanggal_akhir'); 
 
        $query =  User::whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->orderBy('id_user', 'desc'); 
 
        $user = $query->get(); 
        return view('admin.user.cetak', [ 
            'judul' => 'Laporan User', 
            'tanggalAwal' => $tanggalAwal, 
            'tanggalAkhir' => $tanggalAkhir, 
            'cetak' => $user 
        ]); 
    } 
}
