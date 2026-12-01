<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Reset Password - SIMORA')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('image/simora-icon.svg') }}?v={{ file_exists(public_path('image/simora-icon.svg')) ? filemtime(public_path('image/simora-icon.svg')) : 1 }}">

    <script>
        (function() {
            try {
                var savedTheme = localStorage.getItem('simora_theme');
                var systemPrefersLight = window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches;
                var theme = savedTheme ? savedTheme : (systemPrefersLight ? 'light' : 'dark');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --simora-red: #e11d2e;
            --simora-dark-bg: #070709;
            --simora-card-bg: rgba(18, 18, 23, 0.9);
            --simora-border: rgba(255, 255, 255, 0.08);
            --simora-border-focus: rgba(225, 29, 46, 0.55);
            --simora-text-main: #f8fafc;
            --simora-text-muted: #94a3b8;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--simora-dark-bg);
            color: var(--simora-text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: fixed;
            inset: -15% auto auto -10%;
            width: 52vw;
            height: 52vw;
            background: radial-gradient(circle, rgba(225, 29, 46, 0.16) 0%, transparent 65%);
            pointer-events: none;
            filter: blur(40px);
        }
        .auth-card {
            width: 100%;
            max-width: 470px;
            background: var(--simora-card-bg);
            border: 1px solid var(--simora-border);
            border-radius: 24px;
            padding: 34px 30px;
            position: relative;
            z-index: 2;
            box-shadow: 0 24px 60px -15px rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(16px);
        }
        .brand-logo-img { height: 34px; width: auto; display: block; margin-bottom: 16px; }
        html[data-theme="light"] .simora-logo-dark { display: none; }
        html:not([data-theme="light"]) .simora-logo-light { display: none; }
        .form-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .form-sub { font-size: 13.5px; color: var(--simora-text-muted); line-height: 1.55; margin-bottom: 22px; }
        .alert-box {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 18px;
        }
        .alert-box.success { background: rgba(16, 185, 129, 0.14); border: 1px solid rgba(16, 185, 129, 0.35); color: #34d399; }
        .alert-box.error { background: rgba(239, 68, 68, 0.14); border: 1px solid rgba(239, 68, 68, 0.35); color: #fca5a5; }
        .alert-box ul { margin: 0; padding-left: 16px; }
        .input-group-custom { margin-bottom: 16px; }
        .input-label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; color: #e2e8f0; }
        .input-wrap-custom { position: relative; }
        .icon-left {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 14px;
        }
        .input-custom {
            width: 100%;
            height: 46px;
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid var(--simora-border);
            border-radius: 12px;
            padding: 0 42px 0 40px;
            color: var(--simora-text-main);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: .2s;
        }
        .input-custom:focus {
            border-color: var(--simora-border-focus);
            box-shadow: 0 0 0 3px rgba(225, 29, 46, 0.15);
        }
        .input-otp {
            letter-spacing: 6px;
            font-weight: 700;
            font-family: monospace;
            font-size: 18px;
        }
        .toggle-pwd-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
        }
        .btn-submit {
            width: 100%;
            height: 46px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #e11d2e, #b91c1c);
            color: #fff;
            font-weight: 700;
            font-size: 14.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: .2s;
            margin-top: 6px;
        }
        .btn-submit:hover { filter: brightness(1.06); transform: translateY(-1px); }
        .btn-secondary {
            width: 100%;
            height: 42px;
            border-radius: 12px;
            border: 1px solid var(--simora-border);
            background: transparent;
            color: var(--simora-text-muted);
            font-weight: 600;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: .2s;
        }
        .btn-secondary:hover { border-color: rgba(225, 29, 46, 0.4); color: var(--simora-text-main); }
        .footer-links {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid var(--simora-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 13px;
        }
        .footer-links a { color: var(--simora-text-muted); text-decoration: none; font-weight: 600; }
        .footer-links a:hover { color: var(--simora-red); }

        html[data-theme="light"] {
            --simora-dark-bg: #f8fafc;
            --simora-card-bg: #ffffff;
            --simora-border: #cbd5e1;
            --simora-text-main: #0f172a;
            --simora-text-muted: #64748b;
        }
        html[data-theme="light"] .auth-card { box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08); }
        html[data-theme="light"] .input-label { color: #334155; }
        html[data-theme="light"] .input-custom { background: #ffffff; color: #0f172a; }
        html[data-theme="light"] .alert-box.success { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
        html[data-theme="light"] .alert-box.error { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        html[data-theme="light"] .theme-toggle-btn { background: #ffffff !important; border: 1px solid #cbd5e1 !important; }
    </style>
</head>
<body>
    <div style="position:fixed;top:20px;right:24px;z-index:9999;">
        <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Ganti mode tema" title="Ganti mode tema"
            style="width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;cursor:pointer;">
            <i class="fa-solid fa-moon theme-icon-moon" style="font-size:15px;color:#f59e0b;"></i>
            <i class="fa-solid fa-sun theme-icon-sun" style="font-size:15px;color:#eab308;display:none;"></i>
        </button>
    </div>

    <div class="auth-card">
        <a href="{{ route('beranda') }}" title="SIMORA Marketplace">
            <img src="{{ asset('image/simora-logo-dark.svg') }}" alt="SIMORA Logo" class="brand-logo-img simora-logo-dark">
            <img src="{{ asset('image/simora-logo-light.svg') }}" alt="SIMORA Logo" class="brand-logo-img simora-logo-light">
        </a>

        <h1 class="form-title">@yield('heading')</h1>
        <p class="form-sub">@yield('subheading')</p>

        @if (isset($errors) && $errors->any())
            <div class="alert-box error">
                <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert-box success">
                <i class="fa-solid fa-circle-check" style="margin-top:2px;"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-box error">
                <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @yield('form_content')
    </div>

    <script>
        function togglePassword(inputId, btn) {
            var input = document.getElementById(inputId);
            var icon = btn.querySelector('i');
            if (!input || !icon) return;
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
    <script src="{{ asset('frontend/js/simora-theme.js') }}?v={{ file_exists(public_path('frontend/js/simora-theme.js')) ? filemtime(public_path('frontend/js/simora-theme.js')) : 1 }}"></script>
</body>
</html>
