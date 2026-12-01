@extends('auth.partials.otp-shell')

@section('title', 'Lupa Password - SIMORA')
@section('heading', 'Lupa Kata Sandi')
@section('subheading', 'Masukkan alamat email akun SIMORA Anda. Kami akan mengirimkan kode OTP 6 digit ke email tersebut.')

@section('form_content')
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="input-group-custom">
            <label class="input-label" for="reset-email">Email Akun</label>
            <div class="input-wrap-custom">
                <i class="fa-regular fa-envelope icon-left"></i>
                <input
                    type="email"
                    name="email"
                    id="reset-email"
                    class="input-custom"
                    placeholder="nama@email.com"
                    value="{{ $prefillEmail }}"
                    required
                    autofocus
                >
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <span>Kirim Kode OTP ke Email</span>
            <i class="fa-solid fa-paper-plane"></i>
        </button>
    </form>

    <div class="footer-links">
        <a href="{{ route('password.reset.form') }}">
            Sudah punya kode OTP?
        </a>
        <a href="{{ route('login') }}">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Login
        </a>
    </div>
@endsection
