<?php 

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Customer;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login bersama (Admin & Customer).
     */
    public function showLoginForm()
    {
        // Jika sudah login, langsung arahkan sesuai role
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('backend.beranda');
            }
            if ($user->isPenjual()) {
                return redirect()->route('penjual.dashboard');
            }
            return redirect()->route('beranda');
        }

        return view('auth.login', [
            'judul' => 'Login - SIMORA',
        ]);
    }

    /**
     * Proses autentikasi terpadu untuk Admin dan Customer.
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email atau Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($request->input('email') ?? $request->input('login'));

        // Cari user berdasarkan email, nama (username), atau id_user
        $user = User::where('email', $loginInput)
            ->orWhere('nama', $loginInput)
            ->orWhere('id_user', $loginInput)
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akun tidak ditemukan. Periksa email atau username Anda.');
        }

        $passwordMatches = Hash::check($request->password, $user->password);
        if (!$passwordMatches && $request->password === $user->password) {
            $passwordMatches = true;
            $user->password = Hash::make($request->password);
            $user->save();
        }

        if (!$passwordMatches) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Password yang Anda masukkan salah.');
        }

        if ($user->status == 0) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Akun Anda belum aktif. Silakan hubungi admin.');
        }

        // Login pengguna
        Auth::login($user, $request->filled('remember'));
        $request->session()->regenerate();

        // 1. Admin (role 0): Arahkan ke Dashboard Admin
        if ($user->isAdmin()) {
            return redirect()->intended(route('backend.beranda'));
        }

        // 2. Penjual / Showroom (role 4): Arahkan ke Portal Penjual
        if ($user->isPenjual()) {
            return redirect()->intended(route('penjual.dashboard'));
        }

        // 3. Customer (role 2): Pastikan data customer ada
        if ($user->isCustomer()) {
            $customer = Customer::where('id_user', $user->id_user)->first();
            if (!$customer) {
                $firstName = explode(' ', $user->nama)[0];
                $id_customer = Customer::generateCustomerId($firstName);

                Customer::create([
                    'id_customer' => $id_customer,
                    'id_user' => $user->id_user,
                ]);
            }

            return redirect()->intended(route('beranda'));
        }

        // Fallback default
        return redirect()->intended(route('beranda'));
    }

    /**
     * Kompatibilitas route backend/login
     */
    public function loginBackend()
    {
        return redirect()->route('login');
    }

    public function authenticateBackend(Request $request)
    {
        return $this->authenticate($request);
    }

    /**
     * Logout terpadu
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    public function logoutBackend(Request $request)
    {
        return $this->logout($request);
    }
}
