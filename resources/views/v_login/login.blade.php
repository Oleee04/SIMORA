<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMORA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #fff5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #111;
        }

        .login-card {
            width: 100%;
            max-width: 410px;
            background: #ffffff;
            border: 1px solid #f4d7d9;
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(229, 9, 20, 0.08);
            padding: 30px 28px 26px;
        }

        .brand {
            text-align: center;
            margin-bottom: 22px;
        }

        .brand-logo {
            width: 74px;
            height: 74px;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
        }

        .brand h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: #111;
            letter-spacing: -.4px;
        }

        .brand h1 span {
            color: #e50914;
        }

        .brand p {
            margin: 8px 0 0;
            color: #e50914;
            font-size: 14px;
            font-weight: 500;
        }

        .alert {
            padding: 10px 12px;
            border-radius: 7px;
            font-size: 12px;
            margin-bottom: 16px;
            line-height: 1.5;
        }

        .alert-error {
            background: #fff1f1;
            border: 1px solid #f2b8bc;
            color: #c40812;
        }

        .alert-success {
            background: #f1fff4;
            border: 1px solid #b8f2c1;
            color: #168a2f;
        }

        .alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #c40812;
            font-size: 12px;
            font-weight: 700;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .left-icon {
            position: absolute;
            top: 50%;
            left: 13px;
            transform: translateY(-50%);
            color: #e97d83;
            font-size: 14px;
        }

        .input-wrap .right-icon {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            color: #e97d83;
            font-size: 14px;
            cursor: pointer;
        }

        .form-control {
            width: 100%;
            height: 38px;
            padding: 0 40px 0 38px;
            border: 1px solid #f2b8bc;
            border-radius: 7px;
            background: #fffafa;
            color: #111;
            font-size: 13px;
            outline: none;
            transition: .2s ease;
        }

        .form-control:focus {
            border-color: #e50914;
            box-shadow: 0 0 0 3px rgba(229, 9, 20, .12);
        }

        .form-control::placeholder {
            color: #d98d92;
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 18px 0 20px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #c40812;
            font-size: 12px;
            font-weight: 500;
        }

        .remember input {
            width: 13px;
            height: 13px;
            margin: 0;
            accent-color: #e50914;
        }

        .forgot {
            color: #c40812;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
        }

        .forgot:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            height: 37px;
            border: none;
            border-radius: 7px;
            background: #e50914;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 7px 14px rgba(229, 9, 20, .18);
        }

        .btn-login:hover {
            background: #c40812;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 26px 0 18px;
            color: #c40812;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f2cdd0;
        }

        .social-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .social-btn {
            height: 36px;
            border: 1px solid #f2b8bc;
            border-radius: 7px;
            background: #fff;
            color: #c40812 !important;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            text-decoration: none;
            transition: .2s ease;
        }

        .social-btn:hover {
            background: #fff6f6;
            border-color: #e88b92;
        }

        .bottom-text {
            margin-top: 26px;
            text-align: center;
            color: #c40812;
            font-size: 12px;
            font-weight: 500;
        }

        .bottom-text a {
            color: #e50914;
            text-decoration: none;
            font-weight: 700;
        }

        .bottom-text a:hover {
            text-decoration: underline;
        }

        .bottom-note {
            margin-top: 8px;
            text-align: center;
            color: #d37a80;
            font-size: 12px;
            font-weight: 500;
        }

        .back-home {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #8f8f8f;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .back-home:hover {
            color: #e50914;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .login-card {
                padding: 26px 20px 22px;
            }

            .brand-logo {
                width: 66px;
                height: 66px;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">

        <div class="brand">
            <img src="{{ asset('image/simora-logo-light.svg') }}" alt="SIMORA" class="brand-logo" style="width:auto;height:54px;">
            <h1>SIMO<span>RA</span></h1>
            <p>Portal Login Admin & Customer</p>
        </div>

        @if (isset($errors) && $errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Email atau Username</label>
                <div class="input-wrap">
                    <i class="fa fa-user-o left-icon"></i>
                    <input 
                        type="text" 
                        name="email"
                        class="form-control" 
                        placeholder="Masukkan email atau username"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fa fa-lock left-icon"></i>
                    <input 
                        type="password" 
                        name="password"
                        id="password"
                        class="form-control" 
                        placeholder="Masukkan password"
                        required
                    >
                    <i class="fa fa-eye right-icon" onclick="togglePassword('password', this)"></i>
                </div>
            </div>

            <div class="form-row">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat Saya
                </label>

                <a href="javascript:void(0)" class="forgot" onclick="alert('Silakan hubungi Administrator jika lupa kata sandi.');">Lupa password?</a>
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>
        </form>

        <div class="divider">atau login dengan</div>

        <div class="social-grid">
            <a href="{{ route('auth.redirect') }}" class="social-btn">
                <i class="fa fa-google"></i>
                Google
            </a>
        </div>

        <div class="bottom-text">
            Belum punya akun Customer?
            <a href="{{ route('customer.register.form') }}">Daftar Sekarang</a>
        </div>

        <div class="bottom-note">
            Sistem Otomatis Mengenali Akun Admin & Customer
        </div>

        <a href="{{ route('beranda') }}" class="back-home">
            <i class="fa fa-arrow-left"></i> Kembali ke Beranda
        </a>

    </div>

    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>