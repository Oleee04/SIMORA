<?php 

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ImageHelper;

class CustomerController extends Controller
{
    public function index()
    {
        $customer = Customer::with('user')
            ->whereHas('user', function ($query) {
                $query->where('role', '2');
            })
            ->orderBy('id_customer', 'desc')
            ->get();

        return view('admin.customer.index', [
            'judul' => 'Customer',
            'sub' => 'Halaman Customer',
            'index' => $customer
        ]);
    }

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $socialUser = Socialite::driver('google')->user();

            // Cari user berdasarkan email Google
            $user = User::where('email', $socialUser->email)->first();

            // Jika user belum ada, buat user baru
            if (!$user) {
                $user = User::create([
                    'nama' => $socialUser->name,
                    'email' => $socialUser->email,
                    'role' => '2',
                    'status' => 1,
                    'is_verified' => true,
                    'password' => Hash::make(\Illuminate\Support\Str::random(24)),
                ]);
            }

            // Cek apakah user ini sudah punya data customer
            $customer = Customer::where('id_user', $user->id_user)->first();

            // Jika belum punya customer, buat customer baru
            if (!$customer) {
                $firstName = explode(' ', trim((string) $socialUser->name))[0] ?: 'Customer';
                $id_customer = Customer::generateCustomerId($firstName);

                Customer::create([
                    'id_customer' => $id_customer,
                    'id_user' => $user->id_user,
                    'google_id' => $socialUser->id,
                    'google_token' => $socialUser->token,
                ]);
            } else {
                // Jika sudah ada, update data Google-nya saja
                $customer->update([
                    'google_id' => $socialUser->id,
                    'google_token' => $socialUser->token,
                ]);
            }

            Auth::login($user);

            if ($user->role == 0 || $user->role == 1 || $user->role == '0' || $user->role == '1') {
                return redirect()->intended(route('backend.beranda'));
            }

            return redirect()->intended(route('beranda'));

        } catch (\Exception $e) {
            Log::error('Google OAuth callback error: ' . $e->getMessage(), [
                'exception' => get_class($e),
            ]);
            return redirect()->route('login')->with('error', 'Terjadi kesalahan saat login dengan Google.');
        }
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:user,email',
            'hp' => 'nullable|string|min:9|max:20',
            'role_daftar' => 'nullable|in:customer,penjual',
            'password' => 'required|min:6|confirmed',
        ]);

        $isPenjual = $request->input('role_daftar') === 'penjual';

        $user = User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'hp' => $request->hp,
            'role' => $isPenjual ? '4' : '2',
            'status' => 1,
            'is_verified' => $isPenjual ? false : true,
            'password' => Hash::make($request->password),
        ]);

        if ($isPenjual) {
            \App\Models\ShowroomProfile::create([
                'id_user' => $user->id_user,
                'nama_showroom' => $request->nama,
                'slug' => \Illuminate\Support\Str::slug($request->nama) . '-' . strtolower($user->id_user),
                'kontak_wa' => $request->hp,
            ]);

            return redirect()->route('login')
                ->with('success', 'Akun Showroom berhasil dibuat. Silakan login dan lengkapi profil; akun Anda akan diverifikasi oleh Admin sebelum dapat menayangkan iklan.');
        }

        $firstName = explode(' ', $request->nama)[0];
        $id_customer = Customer::generateCustomerId($firstName);

        Customer::create([
            'id_customer' => $id_customer,
            'id_user' => $user->id_user,
        ]);

        return redirect()->route('login')
            ->with('success', 'Akun Customer berhasil dibuat. Silakan login.');
    }

    public function login(Request $request)
    {
        return app(LoginController::class)->authenticate($request);
    }

    public function logout(Request $request)
    {
        return app(LoginController::class)->logout($request);
    }

    public function akun(string $id_user)
    {
        $loggedInUserId = Auth::user()->id_user;

        if ($id_user !== $loggedInUserId) {
            abort(403, 'Anda tidak berhak mengakses akun ini.');
        }

        $customer = Customer::where('id_user', $id_user)->firstOrFail();

        return view('customer.profil.edit', [
            'judul' => 'Customer',
            'subJudul' => 'Akun Customer',
            'edit' => $customer
        ]);
    }

    public function updateAkun(Request $request, string $id_user)
    {
        if ($id_user !== Auth::user()->id_user) {
            abort(403, 'Anda tidak berhak mengubah akun ini.');
        }

        $customer = Customer::where('id_user', $id_user)->firstOrFail();

        $rules = [
            'nama' => 'required|max:255',
            'hp' => 'required|min:10|max:13',
            'foto' => 'image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ];

        $messages = [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar maksimal adalah 1024 KB.',
        ];

        if ($request->email != $customer->user->email) {
            $rules['email'] = 'required|max:255|email|unique:user,email';
        }

        if ($request->alamat != $customer->alamat) {
            $rules['alamat'] = 'required';
        }

        if ($request->kode_pos != $customer->kode_pos) {
            $rules['kode_pos'] = 'required';
        }

        $validatedData = $request->validate($rules, $messages);

        if ($request->file('foto')) {
            if ($customer->user->foto) {
                $oldImagePath = public_path('storage/img-customer/') . $customer->user->foto;

                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory = 'storage/img-customer/';

            ImageHelper::uploadAndResize($file, $directory, $originalFileName, 385, 400);

            $validatedData['foto'] = $originalFileName;
        }

        $customer->user->update([
            'nama' => $validatedData['nama'],
            'email' => $validatedData['email'] ?? $customer->user->email,
            'hp' => $validatedData['hp'],
            'foto' => $validatedData['foto'] ?? $customer->user->foto,
        ]);

        $customer->update([
            'alamat' => $request->input('alamat'),
            'kode_pos' => $request->input('kode_pos'),
        ]);

        return redirect()->route('customer.akun', ['id_user' => $id_user])
            ->with('success', 'Data berhasil diperbarui');
    }

    
    public function destroy(string $id_customer)
    {
        $customer = Customer::where('id_customer', $id_customer)->first();

        if (!$customer) {
            return redirect()->back()->with('error', 'Customer tidak ditemukan.');
        }

        $customer->delete();

        return redirect()->route('backend.customer.index')
                        ->with('success', 'Pelanggan berhasil dihapus.');
    }
    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);

        return view('admin.customer.show', compact('customer'));
    }
}   