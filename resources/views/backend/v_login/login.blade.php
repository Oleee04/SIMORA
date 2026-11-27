<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="{{ asset('image/simora-icon.svg') }}">
    <title>Login Admin - SIMORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Reset dan global */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { min-height: 100vh; font-family: 'Roboto', sans-serif; background: #fff5f5; display: flex; align-items: center; justify-content: center; padding: 24px; color: #111; }

        /* Card login */
        .login-card { width: 100%; max-width: 410px; background: #ffffff; border: 1px solid #f4d7d9; border-radius: 14px; box-shadow: 0 10px 28px rgba(229, 9, 20, 0.08); padding: 30px 28px 26px; }

        /* Brand/logo */
        .brand { text-align: center; margin-bottom: 22px; }
        .brand-logo { width: 74px; height: 74px; object-fit: contain; display: block; margin: 0 auto 12px; }
        .brand h1 { margin: 0; font-size: 24px; font-weight: 800; color: #111; letter-spacing: -.4px; }
        .brand h1 span { color: #e50914; }
        .brand p { margin: 8px 0 0; color: #e50914; font-size: 14px; font-weight: 500; }

        /* Alert error */
        .alert-danger { margin-bottom: 16px; padding: 11px 13px; border: 1px solid #f2b8bc; border-radius: 7px; background: #fff4f4; color: #b70710; font-size: 12px; font-weight: 600; line-height: 1.45; }
        .alert-danger i { margin-right: 6px; color: #e50914; }

        /* Form */
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; margin-bottom: 8px; color: #c40812; font-size: 12px; font-weight: 700; }
        .input-wrap { position: relative; }
        .input-wrap .left-icon { position: absolute; top: 50%; left: 13px; transform: translateY(-50%); color: #e97d83; font-size: 14px; }
        .form-control-admin { width: 100%; height: 38px; padding: 0 14px 0 38px; border: 1px solid #f2b8bc; border-radius: 7px; background: #fffafa; color: #111; font-size: 13px; outline: none; transition: .2s ease; }
        .form-control-admin:focus { border-color: #e50914; box-shadow: 0 0 0 3px rgba(229, 9, 20, .12); background: #fff; }
        .form-control-admin::placeholder { color: #d98d92; }

        /* Button login */
        .btn-login { width: 100%; height: 37px; margin-top: 4px; border: none; border-radius: 7px; background: #e50914; color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; box-shadow: 0 7px 14px rgba(229, 9, 20, .18); transition: .2s ease; }
        .btn-login:hover { background: #cf0812; }

        /* Footer */
        .login-footer { margin-top: 22px; text-align: center; color: #d37a80; font-size: 12px; font-weight: 500; }

        /* Responsive */
        @media (max-width: 480px) {
            body { padding: 16px; }
            .login-card { padding: 26px 20px 22px; }
            .brand-logo { width: 66px; height: 66px; }
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="brand">
        <img src="{{ asset('image/simora-logo-light.svg') }}" alt="SIMORA" class="brand-logo" style="width:auto;height:54px;">
        <h1>SIMO<span>RA</span></h1>
        <p>Admin Login</p>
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
            <label class="form-label">Username</label>
            <div class="input-wrap">
                <i class="fas fa-user left-icon"></i>
                <input type="text" name="email" class="form-control-admin"
                       placeholder="Masukkan username"
                       value="{{ session('error') == 'Password salah' || session('error') == 'User belum aktif' ? old('email') : '' }}"
                       required
                       oninvalid="this.setCustomValidity('Username wajib diisi')"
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

        <button type="submit" class="btn-login">Masuk</button>
    </form>

    <div class="login-footer">SIMORA</div>
</div>

</body>
</html>