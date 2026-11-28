<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('image/simora-icon.svg') }}">
    <title>Admin Login — SIMORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background:
                radial-gradient(circle at 20% 20%, rgba(225, 29, 46, 0.14), transparent 36%),
                radial-gradient(circle at 80% 80%, rgba(225, 29, 46, 0.08), transparent 40%),
                #09090b;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #f4f4f5;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #141419;
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 24px;
            box-shadow: 0 28px 64px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.05);
            padding: 36px 32px 30px;
        }
        .brand {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-logo {
            height: 44px;
            width: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto 12px;
        }
        .brand-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            background: rgba(225, 29, 46, 0.15);
            border: 1px solid rgba(225, 29, 46, 0.32);
            color: #ff6b78;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .alert-danger {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid rgba(225, 29, 46, 0.35);
            border-radius: 12px;
            background: rgba(225, 29, 46, 0.14);
            color: #fca5a5;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.45;
        }
        .alert-danger i { margin-right: 6px; color: #ff5b6b; }
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #cbd5e1;
            font-size: 12.5px;
            font-weight: 700;
        }
        .input-wrap { position: relative; }
        .input-wrap .left-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #71717a;
            font-size: 14px;
        }
        .form-control-admin {
            width: 100%;
            height: 44px;
            padding: 0 14px 0 42px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            background: #0c0c10;
            color: #ffffff;
            font-size: 14px;
            outline: none;
            transition: all .18s ease;
        }
        .form-control-admin:focus {
            border-color: #e11d2e;
            box-shadow: 0 0 0 3px rgba(225, 29, 46, 0.2);
        }
        .form-control-admin::placeholder { color: #52525b; }
        .btn-login {
            width: 100%;
            height: 46px;
            margin-top: 6px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #e11d2e 0%, #c81424 100%);
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(225, 29, 46, 0.34);
            transition: transform .15s ease, background .18s ease;
        }
        .btn-login:hover { background: #be123c; transform: translateY(-1px); }
        .login-footer {
            margin-top: 24px;
            text-align: center;
            color: #71717a;
            font-size: 12px;
        }
        .login-footer a {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 600;
        }
        .login-footer a:hover { color: #ffffff; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="brand">
        <img src="{{ asset('image/simora-logo-dark.svg') }}" alt="SIMORA" class="brand-logo">
        <span class="brand-badge">Panel Administrator</span>
    </div>

    @if(session()->has('error'))
        <div class="alert-danger" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('backend.login') }}" method="post">
        @csrf
        <div class="form-group">
            <label class="form-label">Email Administrator</label>
            <div class="input-wrap">
                <i class="fas fa-envelope left-icon"></i>
                <input type="text" name="email" class="form-control-admin"
                       placeholder="admin@simora.id"
                       value="{{ session('error') == 'Password salah' || session('error') == 'User belum aktif' ? old('email') : '' }}"
                       required
                       oninvalid="this.setCustomValidity('Email wajib diisi')"
                       oninput="this.setCustomValidity('')">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock left-icon"></i>
                <input type="password" name="password" class="form-control-admin"
                       placeholder="Masukkan password"
                       required
                       oninvalid="this.setCustomValidity('Password wajib diisi')"
                       oninput="this.setCustomValidity('')">
            </div>
        </div>

        <button type="submit" class="btn-login">Masuk ke Dashboard</button>
    </form>

    <div class="login-footer">
        <a href="{{ url('/') }}"><i class="fas fa-arrow-left" style="margin-right:4px;"></i> Kembali ke Beranda SIMORA</a>
    </div>
</div>
</body>
</html>
