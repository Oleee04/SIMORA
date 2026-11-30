<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMORA Marketplace Motor Bekas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --simora-red: #e11d2e;
            --simora-red-glow: rgba(225, 29, 46, 0.4);
            --simora-dark-bg: #070709;
            --simora-card-bg: rgba(18, 18, 23, 0.82);
            --simora-border: rgba(255, 255, 255, 0.08);
            --simora-border-focus: rgba(225, 29, 46, 0.55);
            --simora-text-main: #f8fafc;
            --simora-text-muted: #94a3b8;
            --simora-text-sub: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--simora-dark-bg);
            color: var(--simora-text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 24px 16px;
        }

        /* Ambient Background Lighting */
        body::before {
            content: '';
            position: fixed;
            top: -10%;
            left: -5%;
            width: 55vw;
            height: 55vw;
            background: radial-gradient(circle, rgba(225, 29, 46, 0.16) 0%, transparent 65%);
            z-index: 0;
            pointer-events: none;
            filter: blur(40px);
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -15%;
            right: -10%;
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, rgba(225, 29, 46, 0.12) 0%, transparent 60%);
            z-index: 0;
            pointer-events: none;
            filter: blur(50px);
        }

        .bg-grid-overlay {
            position: fixed;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
            pointer-events: none;
        }

        /* Container & Layout */
        .login-container {
            width: 100%;
            max-width: 1180px;
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1.15fr 0.95fr;
            background: rgba(14, 14, 18, 0.6);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid var(--simora-border);
            border-radius: 28px;
            box-shadow: 0 32px 80px -15px rgba(0, 0, 0, 0.85),
                        0 0 0 1px rgba(255, 255, 255, 0.03) inset;
            overflow: hidden;
        }

        /* SHOWCASE SECTION (LEFT) */
        .showcase-panel {
            padding: 32px 38px;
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
            margin-bottom: 20px;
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
            font-size: 34px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.5px;
            color: #ffffff;
            margin-bottom: 12px;
        }

        .showcase-title span {
            background: linear-gradient(135deg, #ffffff 40%, #e11d2e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .showcase-desc {
            font-size: 14px;
            color: var(--simora-text-muted);
            line-height: 1.6;
            max-width: 440px;
        }

        /* 3D MOTORCYCLE STAGE */
        .motor-stage {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 14px 0 12px;
            min-height: 255px;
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
            max-width: 390px;
            max-height: 280px;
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

        /* Floating Feature Chips */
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
            gap: 10px;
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

        .chip-top {
            top: 10px;
            right: 0px;
            animation-delay: 0s;
        }

        .chip-bottom {
            bottom: 12px;
            left: 0px;
            animation-delay: 2s;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            100% { transform: translateY(-8px); }
        }

        /* Showcase Stats */
        .showcase-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            position: relative;
            z-index: 2;
            padding-top: 18px;
            border-top: 1px solid var(--simora-border);
        }

        .stat-item {
            text-align: left;
        }

        .stat-val {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stat-val span {
            color: var(--simora-red);
        }

        .stat-lbl {
            font-size: 11px;
            color: var(--simora-text-sub);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* LOGIN FORM PANEL (RIGHT) */
        .form-panel {
            padding: 48px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--simora-card-bg);
            position: relative;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            margin-bottom: 18px;
        }

        .brand-logo-img {
            height: 38px;
            width: auto;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .brand-name span {
            color: var(--simora-red);
        }

        .form-title {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .form-sub {
            font-size: 13px;
            color: var(--simora-text-muted);
        }

        /* Alerts */
        .alert-box {
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .alert-box.error {
            background: rgba(225, 29, 46, 0.12);
            border: 1px solid rgba(225, 29, 46, 0.35);
            color: #fca5a5;
        }

        .alert-box.success {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.35);
            color: #86efac;
        }

        .alert-box ul {
            margin: 0;
            padding-left: 18px;
        }

        /* Form Inputs */
        .input-group-custom {
            margin-bottom: 18px;
        }

        .input-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #cbd5e1;
            letter-spacing: 0.2px;
        }

        .input-wrap-custom {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrap-custom i.icon-left {
            position: absolute;
            left: 16px;
            color: #64748b;
            font-size: 15px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-custom {
            width: 100%;
            height: 46px;
            background: rgba(255, 255, 255, 0.04);
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 0 44px 0 44px;
            color: #ffffff;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: all 0.25s ease;
        }

        .input-custom:focus {
            background: rgba(255, 255, 255, 0.07);
            border-color: var(--simora-red);
            box-shadow: 0 0 0 4px var(--simora-red-glow);
        }

        .input-custom:focus + i.icon-left,
        .input-wrap-custom:focus-within i.icon-left {
            color: var(--simora-red);
        }

        .input-custom::placeholder {
            color: #475569;
        }

        .toggle-pwd-btn {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #64748b;
            font-size: 15px;
            cursor: pointer;
            padding: 6px;
            transition: color 0.2s ease;
        }

        .toggle-pwd-btn:hover {
            color: #e2e8f0;
        }

        /* Checkbox & Forgot */
        .form-aux {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 18px 0 22px;
            font-size: 13px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--simora-text-muted);
            user-select: none;
            font-weight: 500;
        }

        .checkbox-label input {
            appearance: none;
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.04);
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .checkbox-label input:checked {
            background-color: var(--simora-red);
            border-color: var(--simora-red);
        }

        .checkbox-label input:checked::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 10px;
            color: #ffffff;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .forgot-link {
            color: var(--simora-text-muted);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: var(--simora-red);
            text-decoration: underline;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            height: 48px;
            background: linear-gradient(135deg, #e11d2e 0%, #b91c1c 100%);
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            letter-spacing: 0.3px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 24px -5px rgba(225, 29, 46, 0.45);
            transition: all 0.25s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px -5px rgba(225, 29, 46, 0.65);
            background: linear-gradient(135deg, #ef233c 0%, #dc2626 100%);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 22px 0 18px;
            color: var(--simora-text-sub);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        /* Google Social Button */
        .btn-google {
            width: 100%;
            height: 44px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .btn-google:hover {
            background: rgba(255, 255, 255, 0.09);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }

        .btn-google svg {
            width: 18px;
            height: 18px;
        }

        /* Footer & Extra Info */
        .form-footer {
            margin-top: 24px;
            text-align: center;
        }

        .register-prompt {
            font-size: 13px;
            color: var(--simora-text-muted);
            margin-bottom: 12px;
        }

        .register-prompt a {
            color: var(--simora-red);
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
            transition: text-decoration 0.2s ease;
        }

        .register-prompt a:hover {
            text-decoration: underline;
        }

        .auth-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 999px;
            font-size: 11px;
            color: var(--simora-text-sub);
            margin-bottom: 16px;
        }

        .auth-chip i {
            color: #22c55e;
            font-size: 10px;
        }

        .back-home-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--simora-text-sub);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .back-home-link:hover {
            color: var(--simora-red);
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 992px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 540px;
                border-radius: 24px;
            }

            .showcase-panel {
                border-right: none;
                border-bottom: 1px solid var(--simora-border);
                padding: 32px 28px 24px;
                text-align: center;
            }

            .showcase-desc {
                margin: 0 auto;
            }

            .motor-stage {
                min-height: 220px;
                margin: 16px 0;
            }

            .motor-display-img {
                max-width: 320px;
            }

            .chip-float {
                display: none;
            }

            .showcase-stats {
                display: none;
            }

            .form-panel {
                padding: 36px 28px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
            }

            .login-container {
                border-radius: 20px;
            }

            .showcase-panel {
                padding: 24px 20px 16px;
            }

            .showcase-title {
                font-size: 24px;
            }

            .motor-stage {
                min-height: 180px;
            }

            .motor-display-img {
                max-width: 260px;
            }

            .form-panel {
                padding: 26px 20px;
            }

            .form-title {
                font-size: 20px;
            }
        }

        /* Adaptive Logo Dark/Light */
        .simora-logo-light { display: none !important; }
        html[data-theme="light"] .simora-logo-dark { display: none !important; }
        html[data-theme="light"] .simora-logo-light { display: block !important; }

        /* LIGHT MODE STYLING */
        html[data-theme="light"] {
            --simora-dark-bg: #f8fafc;
            --simora-card-bg: rgba(255, 255, 255, 0.95);
            --simora-border: rgba(15, 23, 42, 0.1);
            --simora-text-main: #0f172a;
            --simora-text-muted: #64748b;
            --simora-text-sub: #94a3b8;
        }

        html[data-theme="light"] body {
            background-color: #f8fafc;
            color: #0f172a;
        }

        html[data-theme="light"] body::before {
            background: radial-gradient(circle, rgba(225, 29, 46, 0.08) 0%, transparent 65%);
        }

        html[data-theme="light"] .login-container {
            background: rgba(255, 255, 255, 0.88);
            border-color: #e2e8f0;
            box-shadow: 0 24px 60px -15px rgba(15, 23, 42, 0.12);
        }

        html[data-theme="light"] .showcase-panel {
            background: radial-gradient(circle at 45% 45%, rgba(225, 29, 46, 0.06) 0%, transparent 70%);
            border-color: #e2e8f0;
        }

        html[data-theme="light"] .showcase-title {
            color: #0f172a;
        }

        html[data-theme="light"] .showcase-title span {
            background: linear-gradient(135deg, #0f172a 40%, #e11d2e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        html[data-theme="light"] .chip-float {
            background: rgba(255, 255, 255, 0.92);
            color: #0f172a;
            border-color: #e2e8f0;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        }

        html[data-theme="light"] .showcase-stats {
            border-top-color: #e2e8f0;
        }

        html[data-theme="light"] .stat-val {
            color: #0f172a;
        }

        html[data-theme="light"] .form-panel {
            background: #ffffff;
        }

        html[data-theme="light"] .brand-name,
        html[data-theme="light"] .form-title {
            color: #0f172a;
        }

        html[data-theme="light"] .input-label {
            color: #334155;
        }

        html[data-theme="light"] .input-custom {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        html[data-theme="light"] .input-custom::placeholder {
            color: #94a3b8;
        }

        html[data-theme="light"] .checkbox-label {
            color: #475569;
        }

        html[data-theme="light"] .checkbox-label input {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        html[data-theme="light"] .btn-google {
            background: #ffffff;
            border-color: #cbd5e1;
            color: #1e293b;
        }

        html[data-theme="light"] .btn-google:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        html[data-theme="light"] .auth-chip {
            background: #f1f5f9;
            border-color: #e2e8f0;
            color: #475569;
        }

        html[data-theme="light"] .auth-divider {
            color: #94a3b8;
        }

        html[data-theme="light"] .auth-divider::before,
        html[data-theme="light"] .auth-divider::after {
            background: #e2e8f0;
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

        html[data-theme="light"] .theme-toggle-btn {
            background: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.10) !important;
        }

        .brand-logo-img {
            height: 38px !important;
            width: auto !important;
            display: block;
        }
    </style>
</head>
<body>

    <!-- Floating Theme Toggle Button -->
    <div style="position:fixed;top:20px;right:24px;z-index:9999;">
        <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Ganti mode tema" aria-live="polite" title="Ganti mode tema"
            style="width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;cursor:pointer;">
            <i class="fa-solid fa-moon theme-icon-moon" style="font-size:15px;color:#f59e0b;"></i>
            <i class="fa-solid fa-sun theme-icon-sun" style="font-size:15px;color:#eab308;display:none;"></i>
        </button>
    </div>

    <div class="bg-grid-overlay"></div>

    <div class="login-container">

        <!-- SHOWCASE PANEL (LEFT) -->
        <div class="showcase-panel">
            <div class="showcase-top">
                <div class="badge-live">
                    <span class="pulse-dot"></span>
                    SIMORA Verified Marketplace
                </div>
                <h2 class="showcase-title">
                    PERFORMA TERBAIK.<br>
                    <span>PILIHAN TERPERCAYA.</span>
                </h2>
                <p class="showcase-desc">
                    Jual beli motor bekas resmi bergaransi. Cek fisik langsung di showroom terverifikasi & nikmati transaksi aman tanpa risiko.
                </p>
            </div>

            <!-- 3D DISPLAY MOTORCYCLE -->
            <div class="motor-stage">
                <div class="stage-glow"></div>
                <div class="stage-pedestal"></div>

                <!-- Floating Badges -->
                <div class="chip-float chip-top">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>100% Inspeksi Fisik & Mesin</span>
                </div>

                <img src="{{ asset('image/hero-bike-popout.png') }}"
                     alt="Display Sportbike Merah SIMORA"
                     class="motor-display-img">

                <div class="chip-float chip-bottom">
                    <i class="fa-solid fa-bolt"></i>
                    <span>51+ Unit Motor Siap Pakai</span>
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
                    <div class="stat-lbl">Bebas Biaya Admin</div>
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
                <h1 class="form-title">Selamat Datang</h1>
                <p class="form-sub">Masuk ke akun untuk mengelola transaksi & pesanan Anda</p>
            </div>

            {{-- Flash Messages --}}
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

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="input-group-custom">
                    <label class="input-label" for="login-email">Email atau Username</label>
                    <div class="input-wrap-custom">
                        <i class="fa-regular fa-envelope icon-left"></i>
                        <input
                            type="text"
                            name="email"
                            id="login-email"
                            class="input-custom"
                            placeholder="nama@email.com atau username"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="input-group-custom">
                    <label class="input-label" for="login-password">
                        <span>Password</span>
                    </label>
                    <div class="input-wrap-custom">
                        <i class="fa-solid fa-lock icon-left"></i>
                        <input
                            type="password"
                            name="password"
                            id="login-password"
                            class="input-custom"
                            placeholder="Masukkan kata sandi akun"
                            required
                        >
                        <button type="button" class="toggle-pwd-btn" onclick="togglePassword('login-password', this)" aria-label="Lihat Password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-aux">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember">
                        Ingat Saya
                    </label>
                    <a href="javascript:void(0)" class="forgot-link" onclick="alert('Silakan hubungi tim Administrator SIMORA via WhatsApp / Support untuk bantuan reset kata sandi.');">
                        Lupa password?
                    </a>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Masuk ke Akun</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="auth-divider">atau masuk dengan</div>

            {{-- Google OAuth --}}
            <a href="{{ route('auth.redirect') }}" class="btn-google">
                <svg viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                </svg>
                <span>Akun Google</span>
            </a>

            <div class="form-footer">
                <p class="register-prompt">
                    Belum punya akun Customer?
                    <a href="{{ route('customer.register.form') }}">Daftar Sekarang</a>
                </p>

                <div>
                    <span class="auth-chip">
                        <i class="fa-solid fa-circle-check"></i>
                        Single Sign-On: Deteksi Otomatis Admin & Customer
                    </span>
                </div>

                <a href="{{ route('beranda') }}" class="back-home-link">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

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
