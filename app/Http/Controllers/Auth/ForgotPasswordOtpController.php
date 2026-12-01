<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordOtpMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordOtpController extends Controller
{
    public const OTP_EXPIRY_MINUTES = 10;
    public const MAX_OTP_ATTEMPTS = 5;

    /**
     * Tampilkan halaman permintaan OTP reset password.
     */
    public function showRequestForm(Request $request)
    {
        return view('auth.forgot-password', [
            'prefillEmail' => old('email', (string) $request->query('email', '')),
        ]);
    }

    /**
     * Hasilkan OTP 6 digit dan kirim ke email pengguna yang terdaftar & aktif.
     */
    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && (int) $user->status === 1) {
            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($otp),
                    'created_at' => now(),
                ]
            );

            Cache::forget($this->attemptCacheKey($user->email));

            try {
                Mail::to($user->email)->send(new ResetPasswordOtpMail(
                    $user->nama ?: 'Pengguna SIMORA',
                    $otp,
                    self::OTP_EXPIRY_MINUTES
                ));
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email OTP reset password: ' . $e->getMessage(), [
                    'email' => $user->email,
                    'exception' => get_class($e),
                ]);

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Gagal mengirim email OTP. Pastikan layanan email (SMTP) sudah dikonfigurasi atau hubungi Admin SIMORA.');
            }
        }

        $request->session()->put('otp_reset_email', $user ? $user->email : $email);

        return redirect()->route('password.reset.form')
            ->with('success', 'Jika email terdaftar dan aktif, kode OTP 6 digit telah dikirim. Periksa kotak masuk atau folder spam Anda.');
    }

    /**
     * Tampilkan halaman input OTP dan kata sandi baru.
     */
    public function showResetForm(Request $request)
    {
        $email = old('email')
            ?? $request->query('email')
            ?? $request->session()->get('otp_reset_email', '');

        return view('auth.reset-password-otp', [
            'email' => (string) $email,
            'expiresInMinutes' => self::OTP_EXPIRY_MINUTES,
        ]);
    }

    /**
     * Verifikasi OTP email dan simpan kata sandi baru.
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'otp' => 'required|digits:6',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $normalizedEmail = strtolower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (!$user || (int) $user->status !== 1) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Kode OTP tidak valid atau sudah kedaluwarsa.');
        }

        $record = DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->first();

        if (!$record) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Kode OTP tidak ditemukan atau sudah digunakan. Silakan minta kode baru.');
        }

        $createdAt = $record->created_at ? Carbon::parse($record->created_at) : null;
        if (!$createdAt || $createdAt->copy()->addMinutes(self::OTP_EXPIRY_MINUTES)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            Cache::forget($this->attemptCacheKey($user->email));

            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang OTP baru.');
        }

        $attemptKey = $this->attemptCacheKey($user->email);
        $attempts = (int) Cache::get($attemptKey, 0);

        if (!Hash::check($validated['otp'], $record->token)) {
            $attempts++;
            Cache::put($attemptKey, $attempts, now()->addMinutes(self::OTP_EXPIRY_MINUTES));

            if ($attempts >= self::MAX_OTP_ATTEMPTS) {
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();
                Cache::forget($attemptKey);

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Terlalu banyak percobaan OTP salah. Silakan minta kode OTP baru.');
            }

            $remaining = self::MAX_OTP_ATTEMPTS - $attempts;

            return back()
                ->withInput($request->only('email'))
                ->with('error', "Kode OTP salah. Sisa percobaan: {$remaining} kali.");
        }

        $user->password = Hash::make($validated['password']);
        $user->setRememberToken(Str::random(60));
        $user->save();

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        Cache::forget($attemptKey);
        $request->session()->forget('otp_reset_email');

        return redirect()->route('login')
            ->with('success', 'Password berhasil diperbarui. Silakan login dengan password baru Anda.');
    }

    private function attemptCacheKey(string $email): string
    {
        return 'pwd_otp_attempts:' . sha1(strtolower(trim($email)));
    }
}
