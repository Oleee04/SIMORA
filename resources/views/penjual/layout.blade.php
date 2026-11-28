<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Showroom') — SIMORA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --red: #dc2626;
            --red-dark: #b91c1c;
            --black: #0f172a;
            --white: #ffffff;
            --bg: #f5f7fb;
            --border: rgba(15, 23, 42, 0.08);
            --muted: #64748b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(circle at 85% 10%, rgba(220, 38, 38, 0.04) 0%, transparent 40%),
                var(--bg);
            color: var(--black);
        }
        .seller-shell {
            display: flex;
            min-height: 100vh;
        }
        .seller-sidebar {
            width: 258px;
            background: linear-gradient(180deg, #0b0f19 0%, #111827 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.07);
        }
        .seller-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .seller-brand-title {
            font-size: 20px;
            font-weight: 900;
            letter-spacing: -0.4px;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .seller-brand-title span { color: var(--red); }
        .seller-brand-sub {
            font-size: 12px;
            color: #a1a1aa;
            margin-top: 4px;
        }
        .seller-nav {
            padding: 12px 10px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .seller-nav a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            border-radius: 10px;
            color: #e4e4e7;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background .15s ease, color .15s ease;
        }
        .seller-nav a:hover {
            background: rgba(255,255,255,0.08);
            color: var(--white);
        }
        .seller-nav a.active {
            background: var(--red);
            color: var(--white);
            font-weight: 700;
        }
        .seller-nav a i { width: 18px; text-align: center; }
        .seller-sidebar-footer {
            padding: 14px;
            border-top: 1px solid rgba(255,255,255,0.1);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .seller-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .seller-topbar {
            background: rgba(255, 255, 255, 0.80);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .seller-content {
            padding: 24px;
            max-width: 1240px;
            width: 100%;
            margin: 0 auto;
        }
        .card-clean {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.06);
        }
        .btn-red {
            background: var(--red);
            color: var(--white);
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .btn-red:hover { background: var(--red-dark); color: var(--white); }
        .btn-dark {
            background: var(--black);
            color: var(--white);
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .btn-outline {
            background: var(--white);
            color: var(--black);
            border: 1.5px solid #d4d4d8;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .btn-outline:hover { border-color: var(--black); }
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-yellow { background: #fef9c3; color: #854d0e; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .badge-gray { background: #f4f4f5; color: #27272a; }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .alert-box {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 600;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-warn { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
        .form-group label { font-size: 13px; font-weight: 700; color: var(--black); }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #d4d4d8;
            border-radius: 10px;
            font-size: 14px;
            color: var(--black);
            background: var(--white);
        }
        .form-control:focus { outline: none; border-color: var(--red); }
        table.clean-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        table.clean-table th {
            text-align: left;
            padding: 12px 14px;
            background: #fafafa;
            border-bottom: 1.5px solid var(--border);
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        table.clean-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .mobile-menu-btn { display: none; }
        @media (max-width: 960px) {
            .seller-sidebar {
                position: fixed;
                left: -270px;
                z-index: 50;
                transition: left .2s ease;
            }
            .seller-sidebar.open { left: 0; }
            .mobile-menu-btn { display: inline-flex; }
            .form-grid { grid-template-columns: 1fr; }
            .seller-content { padding: 16px; }
        }
    </style>
</head>
<body>
<div class="seller-shell">
    <aside class="seller-sidebar" id="sellerSidebar">
        <div class="seller-brand">
            <a href="{{ route('penjual.dashboard') }}" class="seller-brand-title">
                <i class="fa-solid fa-store" style="color:var(--red);"></i>
                SIMORA <span>SHOWROOM</span>
            </a>
            <div class="seller-brand-sub">{{ auth()->user()->nama }}</div>
        </div>

        <nav class="seller-nav">
            <a href="{{ route('penjual.dashboard') }}" class="{{ request()->routeIs('penjual.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i> Ringkasan
            </a>
            <a href="{{ route('penjual.showroom.profil') }}" class="{{ request()->routeIs('penjual.showroom.profil*') ? 'active' : '' }}">
                <i class="fa-solid fa-shop"></i> Profil Showroom
            </a>
            <a href="{{ route('penjual.rekening') }}" class="{{ request()->routeIs('penjual.rekening*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-columns"></i> Rekening Bank
            </a>
            <a href="{{ route('penjual.produk.index') }}" class="{{ request()->routeIs('penjual.produk*') ? 'active' : '' }}">
                <i class="fa-solid fa-motorcycle"></i> Produk Saya
            </a>
            <a href="{{ route('penjual.pesanan.index') }}" class="{{ request()->routeIs('penjual.pesanan*') ? 'active' : '' }}">
                <i class="fa-solid fa-bag-shopping"></i> Pesanan
            </a>
            <a href="{{ route('penjual.chat.index') }}" class="{{ request()->routeIs('penjual.chat*') ? 'active' : '' }}">
                <i class="fa-solid fa-comments"></i> Chat
            </a>
            <a href="{{ route('penjual.janji.index') }}" class="{{ request()->routeIs('penjual.janji*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i> Janji Cek
            </a>
            <a href="{{ route('penjual.saldo.index') }}" class="{{ request()->routeIs('penjual.saldo*') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i> Saldo &amp; Pencairan
            </a>
            <a href="{{ route('penjual.laporan.index') }}" class="{{ request()->routeIs('penjual.laporan*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice-dollar"></i> Laporan Penjualan
            </a>
            <a href="{{ route('penjual.ulasan.index') }}" class="{{ request()->routeIs('penjual.ulasan*') ? 'active' : '' }}">
                <i class="fa-solid fa-star"></i> Ulasan
            </a>
        </nav>

        <div class="seller-sidebar-footer">
            <a href="{{ route('beranda') }}" class="btn-outline" style="background:transparent;color:#fff;border-color:rgba(255,255,255,0.2);justify-content:center;">
                <i class="fa-solid fa-globe"></i> Lihat Marketplace
            </a>
            <form action="{{ route('customer.logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-red" style="width:100%;justify-content:center;">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="seller-main">
        <header class="seller-topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button type="button" class="btn-outline mobile-menu-btn" onclick="document.getElementById('sellerSidebar').classList.toggle('open')">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <strong style="font-size:17px;">@yield('page_title', 'Ringkasan Showroom')</strong>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                @if (auth()->user()->is_verified)
                    <span class="badge-pill badge-green"><i class="fa-solid fa-circle-check"></i> Showroom Terverifikasi</span>
                @else
                    <span class="badge-pill badge-yellow"><i class="fa-solid fa-clock"></i> Menunggu Verifikasi Admin</span>
                @endif
            </div>
        </header>

        <main class="seller-content">
            @if (!auth()->user()->is_verified)
                <div class="alert-box alert-warn">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Akun showroom Anda sedang menunggu verifikasi Admin. Silakan lengkapi <strong>Profil Showroom</strong> dan <strong>Rekening Bank</strong> terlebih dahulu. Setelah diverifikasi, Anda dapat menambah dan menayangkan unit motor.
                </div>
            @endif

            @if (session('success'))
                <div class="alert-box alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-box alert-error"><i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-box alert-error">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
