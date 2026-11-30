<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun — SIMORA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('image/simora-icon.svg') }}?v={{ file_exists(public_path('image/simora-icon.svg')) ? filemtime(public_path('image/simora-icon.svg')) : 1 }}">

    <!-- Anti-FOUC Theme Pre-loader -->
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

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --simora-red: #e11d2e;
            --simora-red-hover: #be1222;
            --simora-red-glow: rgba(225, 29, 46, 0.35);
            --simora-dark-bg: #070709;
            --simora-border: rgba(255, 255, 255, 0.08);
            --simora-text-main: #ffffff;
            --simora-text-muted: #9ca3af;
            --simora-text-sub: #6b7280;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--simora-dark-bg);
            color: var(--simora-text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient Background Glows */
        body::before {
            content: '';
            position: fixed;
            top: -15%;
            left: -10%;
            width: 55vw;
            height: 55vw;
            background: radial-gradient(circle, rgba(225, 29, 46, 0.14) 0%, transparent 65%);
            z-index: 0;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -20%;
            right: -10%;
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, rgba(225, 29, 46, 0.09) 0%, transparent 65%);
            z-index: 0;
            pointer-events: none;
        }

        .bg-grid-overlay {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 40%, transparent 80%);
            z-index: 0;
            pointer-events: none;
        }

        /* Floating Theme Toggle */
        .theme-toggle-wrap {
            position: fixed;
            top: 20px;
            right: 24px;
            z-index: 9999;
        }

        .theme-toggle-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .theme-toggle-btn:hover {
            border-color: var(--simora-red);
            transform: translateY(-1px);
        }

        /* Adaptive Logo */
        .simora-logo-light { display: none !important; }
        html[data-theme="light"] .simora-logo-dark { display: none !important; }
        html[data-theme="light"] .simora-logo-light { display: block !important; }

        /* Main Split Card */
        .auth-container {
            width: 100%;
            max-width: 1140px;
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.05fr 1.05fr;
            background: rgba(14, 14, 18, 0.65);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid var(--simora-border);
            border-radius: 28px;
            box-shadow: 0 32px 80px -15px rgba(0, 0, 0, 0.85),
                        0 0 0 1px rgba(255, 255, 255, 0.03) inset;
            overflow: hidden;
        }

        /* SHOWCASE PANEL (LEFT) */
        .showcase-panel {
            padding: 32px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at 45% 45%, rgba(225, 29, 46, 0.1) 0%, transparent 70%);
            border-right: 1px solid var(--simora-border);
        }

        .showcase-top {
            position: relative;
            z-index: 2;
        }

        .badge-live {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: rgba(225, 29, 46, 0.12);
            border: 1px solid rgba(225, 29, 46, 0.35);
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ff4d5a;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .badge-live .pulse-dot {
            width: 7px;
            height: 7px;
            background-color: var(--simora-red);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--simora-red);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(1.3); }
        }

        .showcase-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.5px;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .showcase-title span {
            background: linear-gradient(135deg, #ffffff 40%, #e11d2e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-desc {
            font-size: 13.5px;
            color: var(--simora-text-muted);
            line-height: 1.6;
            max-width: 420px;
        }

        /* 3D MOTORCYCLE STAGE */
        .motor-stage {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 14px 0 10px;
            min-height: 250px;
        }

        .stage-glow {
            position: absolute;
            width: 300px;
            height: 260px;
            background: radial-gradient(circle, rgba(225, 29, 46, 0.26) 0%, rgba(225, 29, 46, 0.05) 55%, transparent 75%);
            border-radius: 50%;
            z-index: 1;
            filter: blur(25px);
        }

        .stage-pedestal {
            position: absolute;
            bottom: 4px;
            width: 78%;
            height: 24px;
            background: radial-gradient(ellipse at 50% 50%, rgba(0, 0, 0, 0.85) 0%, rgba(225, 29, 46, 0.18) 50%, transparent 75%);
            z-index: 1;
            border-radius: 50%;
        }

        .motor-display-img {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 380px;
            max-height: 270px;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 18px 28px rgba(0, 0, 0, 0.82)) drop-shadow(0 0 18px rgba(225, 29, 46, 0.22));
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
            -webkit-user-drag: none;
        }

        .motor-stage:hover .motor-display-img {
            transform: translateY(-6px) scale(1.02);
        }

        .chip-float {
            position: absolute;
            z-index: 3;
            background: rgba(18, 18, 24, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 9px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.5);
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            animation: float 4s ease-in-out infinite alternate;
        }

        .chip-float i {
            color: var(--simora-red);
            font-size: 14px;
        }

        .chip-top { top: 6px; right: 0; }
        .chip-bottom { bottom: 10px; left: 0; animation-delay: 2s; }

        @keyframes float {
            0% { transform: translateY(0); }
            100% { transform: translateY(-7px); }
        }

        /* Showcase Stats */
        .showcase-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            position: relative;
            z-index: 2;
            padding-top: 16px;
            border-top: 1px solid var(--simora-border);
        }

        .stat-val {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
        }

        .stat-val span { color: var(--simora-red); }

        .stat-lbl {
            font-size: 11.5px;
            color: var(--simora-text-muted);
            margin-top: 2px;
        }

        /* FORM PANEL (RIGHT) */
        .form-panel {
            padding: 32px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(18, 18, 23, 0.85);
        }

        .form-header {
            margin-bottom: 18px;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            margin-bottom: 14px;
        }

        .brand-logo-img {
            height: 36px;
            width: auto;
            display: block;
        }

        .form-title {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .form-sub {
            font-size: 13px;
            color: var(--simora-text-muted);
        }

        /* Alert Error */
        .alert-box {
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 12.5px;
            margin-bottom: 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
            background: rgba(225, 29, 46, 0.12);
            border: 1px solid rgba(225, 29, 46, 0.35);
            color: #fca5a5;
        }

        .alert-box ul {
            margin: 0;
            padding-left: 16px;
        }

        /* Role Selector Pills */
        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .role-option {
            position: relative;
            cursor: pointer;
        }

        .role-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .role-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 13px;
            border-radius: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.04);
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .role-card i {
            font-size: 15px;
            color: var(--simora-text-muted);
            transition: color 0.2s ease;
        }

        .role-option input:checked + .role-card {
            border-color: var(--simora-red);
            background: rgba(225, 29, 46, 0.14);
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(225, 29, 46, 0.14);
        }

        .role-option input:checked + .role-card i {
            color: var(--simora-red);
        }

        /* Form Fields */
        .form-group {
            margin-bottom: 13px;
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .input-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #d1d5db;
            margin-bottom: 6px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 13.5px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-custom {
            width: 100%;
            height: 43px;
            padding: 0 40px 0 40px;
            background: rgba(10, 10, 14, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            color: #ffffff;
            font-family: inherit;
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .input-custom::placeholder {
            color: #6b7280;
        }

        .input-custom:focus {
            border-color: var(--simora-red);
            box-shadow: 0 0 0 3px rgba(225, 29, 46, 0.16);
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--simora-red);
        }

        .toggle-pass-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-size: 14px;
            padding: 4px;
        }

        .toggle-pass-btn:hover {
            color: #ffffff;
        }

        /* Primary CTA */
        .btn-submit {
            width: 100%;
            height: 45px;
            margin-top: 6px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #ef233c 0%, #dc2626 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 10px 24px rgba(225, 29, 46, 0.34);
            transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transform: translateY(-1px);
            box-shadow: 0 14px 28px rgba(225, 29, 46, 0.42);
        }

        .auth-footer {
            margin-top: 16px;
            text-align: center;
            font-size: 13px;
            color: var(--simora-text-muted);
        }

        .auth-footer a {
            color: #ff4d5a;
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 12px;
            width: 100%;
            color: var(--simora-text-sub);
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .back-home:hover {
            color: var(--simora-red);
        }

        /* ==========================================================================
           LIGHT MODE STYLING
           ========================================================================== */
        html[data-theme="light"] {
            --simora-dark-bg: #f4f6f9;
            --simora-border: #e2e8f0;
            --simora-text-main: #0f172a;
            --simora-text-muted: #64748b;
            --simora-text-sub: #64748b;
        }

        html[data-theme="light"] body {
            background-color: #f4f6f9;
            color: #0f172a;
        }

        html[data-theme="light"] body::before {
            background: radial-gradient(circle, rgba(225, 29, 46, 0.08) 0%, transparent 65%);
        }

        html[data-theme="light"] .theme-toggle-btn {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.10);
        }

        html[data-theme="light"] .auth-container {
            background: rgba(255, 255, 255, 0.94);
            border-color: #e2e8f0;
            box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.12);
        }

        html[data-theme="light"] .showcase-panel {
            background: radial-gradient(circle at 45% 45%, rgba(225, 29, 46, 0.06) 0%, transparent 70%);
            border-right-color: #e2e8f0;
        }

        html[data-theme="light"] .showcase-title {
            color: #0f172a;
        }

        html[data-theme="light"] .showcase-title span {
            background: linear-gradient(135deg, #0f172a 40%, #dc2626 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html[data-theme="light"] .motor-display-img {
            filter: drop-shadow(0 20px 26px rgba(15, 23, 42, 0.26)) drop-shadow(0 6px 14px rgba(225, 29, 46, 0.12));
        }

        html[data-theme="light"] .stage-pedestal {
            background: radial-gradient(ellipse at 50% 50%, rgba(15, 23, 42, 0.18) 0%, rgba(225, 29, 46, 0.08) 50%, transparent 75%);
        }

        html[data-theme="light"] .stage-glow {
            background: radial-gradient(circle, rgba(225, 29, 46, 0.14) 0%, rgba(225, 29, 46, 0.03) 55%, transparent 75%);
        }

        html[data-theme="light"] .chip-float {
            background: rgba(255, 255, 255, 0.94);
            color: #0f172a;
            border-color: #e2e8f0;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        }

        html[data-theme="light"] .stat-val { color: #0f172a; }

        html[data-theme="light"] .form-panel {
            background: #ffffff;
        }

        html[data-theme="light"] .form-title { color: #0f172a; }
        html[data-theme="light"] .input-label { color: #334155; }

        html[data-theme="light"] .role-card {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #334155;
        }

        html[data-theme="light"] .role-option input:checked + .role-card {
            background: rgba(220, 38, 38, 0.07);
            border-color: #dc2626;
            color: #0f172a;
        }

        html[data-theme="light"] .input-custom {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        html[data-theme="light"] .input-custom:focus {
            background: #ffffff;
            border-color: #dc2626;
        }

        html[data-theme="light"] .input-custom::placeholder {
            color: #94a3b8;
        }

        html[data-theme="light"] .toggle-pass-btn:hover {
            color: #0f172a;
        }

        html[data-theme="light"] .alert-box {
            background: #fef2f2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        html[data-theme="light"] .auth-footer a {
            color: #dc2626;
        }

        /* Responsive */
        @media (max-width: 960px) {
            .auth-container {
                grid-template-columns: 1fr;
                max-width: 520px;
            }
            .showcase-panel {
                display: none;
            }
            .form-panel {
                padding: 32px 26px;
            }
        }

        @media (max-width: 540px) {
            .form-row-2,
            .role-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Floating Theme Toggle -->
    <div class="theme-toggle-wrap">
        <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Ganti mode tema" aria-live="polite" title="Ganti mode tema">
            <i class="fa-solid fa-moon theme-icon-moon" style="font-size:15px;color:#f59e0b;"></i>
            <i class="fa-solid fa-sun theme-icon-sun" style="font-size:15px;color:#eab308;display:none;"></i>
        </button>
    </div>

    <div class="bg-grid-overlay"></div>

    <div class="auth-container">

        <!-- SHOWCASE PANEL (LEFT) -->
        <div class="showcase-panel">
            <div class="showcase-top">
                <div class="badge-live">
                    <span class="pulse-dot"></span>
                    SIMORA Verified Marketplace
                </div>
                <h2 class="showcase-title">
                    GABUNG SEKARANG.<br>
                    <span>BELI &amp; JUAL AMAN.</span>
                </h2>
                <p class="showcase-desc">
                    Daftar gratis sebagai Pembeli untuk cek unit &amp; bayar aman via Escrow, atau buka Showroom resmi untuk menjangkau ribuan calon pembeli.
                </p>
            </div>

            <!-- 3D DISPLAY MOTORCYCLE -->
            <div class="motor-stage">
                <div class="stage-glow"></div>
                <div class="stage-pedestal"></div>

                <div class="chip-float chip-top">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Pembayaran Aman (Escrow)</span>
                </div>

                <img src="{{ asset('image/hero-bike-popout.png') }}"
                     alt="Display Sportbike Merah SIMORA"
                     class="motor-display-img">

                <div class="chip-float chip-bottom">
                    <i class="fa-solid fa-store"></i>
                    <span>Multi-Showroom Terverifikasi</span>
                </div>
            </div>

            <!-- Stats Footer -->
            <div class="showcase-stats">
                <div class="stat-item">
                    <div class="stat-val">51<span>+</span></div>
                    <div class="stat-lbl">Unit Tersedia</div>
                </div>
                <div class="stat-item">
                    <div class="stat-val">100<span>%</span></div>
                    <div class="stat-lbl">Surat Terverifikasi</div>
                </div>
                <div class="stat-item">
                    <div class="stat-val">0<span>Rp</span></div>
                    <div class="stat-lbl">Daftar Gratis</div>
                </div>
            </div>
        </div>

        <!-- FORM PANEL (RIGHT) -->
        <div class="form-panel">
            <div class="form-header">
                <a href="{{ route('beranda') }}" class="brand-link" title="SIMORA Marketplace">
                    <img src="{{ asset('image/simora-logo-dark.svg') }}" alt="SIMORA Logo" class="brand-logo-img simora-logo-dark">
                    <img src="{{ asset('image/simora-logo-light.svg') }}" alt="SIMORA Logo" class="brand-logo-img simora-logo-light">
                </a>
                <h1 class="form-title">Buat Akun Baru</h1>
                <p class="form-sub">Lengkapi data di bawah untuk mulai menggunakan SIMORA</p>
            </div>

            @if ($errors->any())
                <div class="alert-box">
                    <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('customer.register') }}">
                @csrf

                <div class="form-group">
                    <label class="input-label">Daftar Sebagai</label>
                    <div class="role-grid">
                        <label class="role-option">
                            <input type="radio" name="role_daftar" value="customer" {{ old('role_daftar', 'customer') === 'customer' ? 'checked' : '' }}>
                            <span class="role-card">
                                <i class="fa-solid fa-user"></i>
                                <span>Pembeli (Customer)</span>
                            </span>
                        </label>
                        <label class="role-option">
                            <input type="radio" name="role_daftar" value="penjual" {{ old('role_daftar') === 'penjual' ? 'checked' : '' }}>
                            <span class="role-card">
                                <i class="fa-solid fa-store"></i>
                                <span>Showroom (Penjual)</span>
                            </span>
                        </label>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label class="input-label" for="nama">Nama Lengkap / Showroom</label>
                        <div class="input-wrapper">
                            <i class="fa-regular fa-user input-icon"></i>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="input-custom"
                                placeholder="Nama lengkap / showroom"
                                value="{{ old('nama') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="input-label" for="hp">Nomor HP / WhatsApp</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-phone input-icon"></i>
                            <input
                                type="text"
                                id="hp"
                                name="hp"
                                class="input-custom"
                                placeholder="081234567890"
                                value="{{ old('hp') }}"
                            >
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="input-label" for="email">Alamat Email</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-envelope input-icon"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="input-custom"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label class="input-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="input-custom"
                                placeholder="Minimal 6 karakter"
                                required
                            >
                            <button type="button" class="toggle-pass-btn" onclick="togglePassword('password', this)" aria-label="Tampilkan password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="input-label" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="input-custom"
                                placeholder="Ulangi password"
                                required
                            >
                            <button type="button" class="toggle-pass-btn" onclick="togglePassword('password_confirmation', this)" aria-label="Tampilkan konfirmasi password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk Sekarang</a>
            </div>

            <a href="{{ route('beranda') }}" class="back-home">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>

    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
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
