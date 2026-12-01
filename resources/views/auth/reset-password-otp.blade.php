@extends('auth.partials.otp-shell')

@section('title', 'Verifikasi OTP & Password Baru - SIMORA')
@section('heading', 'Verifikasi OTP Email')
@section('subheading', 'Masukkan kode OTP 6 digit yang dikirim ke email Anda (berlaku ' . $expiresInMinutes . ' menit) dan buat password baru.')

@section('form_content')
    <form method="POST" action="{{ route('password.reset.update') }}">
        @csrf

        <div class="input-group-custom">
            <label class="input-label" for="verify-email">Email Akun</label>
            <div class="input-wrap-custom">
                <i class="fa-regular fa-envelope icon-left"></i>
                <input
                    type="email"
                    name="email"
                    id="verify-email"
                    class="input-custom"
                    placeholder="nama@email.com"
                    value="{{ $email }}"
                    required
                >
            </div>
        </div>

        <div class="input-group-custom">
            <label class="input-label" for="verify-otp">Kode OTP (6 Digit)</label>
            <div class="input-wrap-custom">
                <i class="fa-solid fa-key icon-left"></i>
                <input
                    type="text"
                    name="otp"
                    id="verify-otp"
                    class="input-custom input-otp"
                    placeholder="123456"
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    autocomplete="one-time-code"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="input-group-custom">
            <label class="input-label" for="new-password">Password Baru</label>
            <div class="input-wrap-custom">
                <i class="fa-solid fa-lock icon-left"></i>
                <input
                    type="password"
                    name="password"
                    id="new-password"
                    class="input-custom"
                    placeholder="Minimal 6 karakter"
                    minlength="6"
                    required
                >
                <button type="button" class="toggle-pwd-btn" onclick="togglePassword('new-password', this)" aria-label="Lihat Password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="input-group-custom">
            <label class="input-label" for="confirm-password">Konfirmasi Password Baru</label>
            <div class="input-wrap-custom">
                <i class="fa-solid fa-lock icon-left"></i>
                <input
                    type="password"
                    name="password_confirmation"
                    id="confirm-password"
                    class="input-custom"
                    placeholder="Ulangi password baru"
                    minlength="6"
                    required
                >
                <button type="button" class="toggle-pwd-btn" onclick="togglePassword('confirm-password', this)" aria-label="Lihat Konfirmasi Password">
                    <i class="fa-regular fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <span>Simpan Password Baru</span>
            <i class="fa-solid fa-check"></i>
        </button>
    </form>

    <form method="POST" action="{{ route('password.email') }}" style="margin-top:10px;">
        @csrf
        <input type="hidden" name="email" id="resend-email" value="{{ $email }}">
        <button type="submit" class="btn-secondary" onclick="var v = document.getElementById('verify-email')?.value; if (v) document.getElementById('resend-email').value = v;">
            <i class="fa-solid fa-rotate-right"></i> Kirim Ulang Kode OTP
        </button>
    </form>

    <div class="footer-links">
        <a href="{{ route('password.request') }}">Ganti Email</a>
        <a href="{{ route('login') }}">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Login
        </a>
    </div>
@endsection
