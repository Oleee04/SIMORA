<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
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
    <title>@yield('title', 'Panel Showroom') — SIMORA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --red: #e11d2e;
            --red-dark: #be1222;
            --black: #0a0a0c;
            --white: #ffffff;
            --bg: #0a0a0c;
            --card: #141418;
            --input: #101014;
            --border: rgba(255, 255, 255, 0.09);
            --muted: #9ca3af;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: #e5e7eb;
        }
        .seller-shell {
            display: flex;
            min-height: 100vh;
        }
        .seller-sidebar {
            width: 248px;
            background: #0f0f13;
            color: var(--white);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .seller-brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border);
        }
        .seller-brand-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: var(--white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .seller-brand-title span { color: var(--red); }
        .seller-brand-sub {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }
        .seller-nav {
            padding: 12px 10px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .seller-nav a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 9px 13px;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: background .15s ease, color .15s ease;
        }
        .seller-nav a:hover {
            background: rgba(255, 255, 255, 0.06);
            color: var(--white);
        }
        .seller-nav a.active {
            background: rgba(225, 29, 46, 0.16);
            color: #ff4d5a;
            font-weight: 700;
            border: 1px solid rgba(225, 29, 46, 0.35);
        }
        .seller-nav a i { width: 18px; text-align: center; }
        .seller-nav-badge {
            margin-left: auto;
            min-width: 20px;
            padding: 2px 6px;
            border-radius: 999px;
            background: #e11d2e;
            color: #ffffff;
            font-size: 11px;
            font-weight: 900;
            line-height: 1.4;
            text-align: center;
        }
        .seller-sidebar-footer {
            padding: 14px;
            border-top: 1px solid var(--border);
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
            background: rgba(15, 15, 19, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 20;
            color: var(--white);
        }
        .seller-content {
            padding: 24px;
            max-width: 1240px;
            width: 100%;
            margin: 0 auto;
        }
        .card-clean {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 28px rgba(0,0,0,0.35);
            color: #e5e7eb;
        }
        .card-clean h3, .card-clean h4, .card-clean strong { color: var(--white); }
        .btn-red {
            background: var(--red);
            color: var(--white);
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .btn-red:hover { background: var(--red-dark); color: var(--white); }
        .btn-dark {
            background: rgba(255,255,255,0.09);
            color: var(--white);
            border: 1px solid rgba(255,255,255,0.16);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .btn-dark:hover { background: rgba(255,255,255,0.16); color: var(--white); }
        .btn-outline {
            background: transparent;
            color: #e5e7eb;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .btn-outline:hover { border-color: var(--red); color: var(--white); }
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }
        .badge-green { background: rgba(22, 163, 74, 0.18); color: #86efac; border: 1px solid rgba(22,163,74,0.35); }
        .badge-yellow { background: rgba(234, 179, 8, 0.16); color: #fde047; border: 1px solid rgba(234,179,8,0.35); }
        .badge-red { background: rgba(225, 29, 46, 0.18); color: #fca5a5; border: 1px solid rgba(225,29,46,0.35); }
        .badge-gray { background: rgba(255,255,255,0.08); color: #d4d4d8; }
        .badge-blue { background: rgba(59, 130, 246, 0.18); color: #93c5fd; }
        .alert-box {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 13.5px;
            font-weight: 600;
        }
        .alert-success { background: rgba(22, 163, 74, 0.16); color: #86efac; border: 1px solid rgba(22,163,74,0.35); }
        .alert-error { background: rgba(225, 29, 46, 0.16); color: #fca5a5; border: 1px solid rgba(225,29,46,0.35); }
        .alert-warn { background: rgba(234, 179, 8, 0.14); color: #fde047; border: 1px solid rgba(234,179,8,0.32); }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }
        .form-group label { font-size: 12.5px; font-weight: 600; color: #cbd5e1; }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 10px;
            font-size: 14px;
            color: var(--white);
            background: var(--input);
        }
        .form-control:focus { outline: none; border-color: var(--red); }
        .form-control option { background: #141418; color: #ffffff; }
        table.clean-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        table.clean-table th {
            text-align: left;
            padding: 12px 14px;
            background: #101014;
            border-bottom: 1px solid var(--border);
            color: var(--muted);
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        table.clean-table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
            color: #e5e7eb;
        }
        .mobile-menu-btn { display: none; }

        /* Theme Toggle Button */
        .seller-theme-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.06);
            color: #f59e0b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 15px;
            transition: background .18s ease, border-color .18s ease;
        }
        .seller-theme-btn:hover {
            border-color: var(--red);
            background: rgba(225, 29, 46, 0.14);
        }

        /* LIGHT MODE — Panel Showroom */
        html[data-theme="light"] {
            --red: #dc2626;
            --red-dark: #b91c1c;
            --black: #0f172a;
            --white: #0f172a;
            --bg: #f4f6f9;
            --card: #ffffff;
            --input: #f8fafc;
            --border: rgba(15, 23, 42, 0.09);
            --muted: #64748b;
        }
        html[data-theme="light"] body {
            background: #f4f6f9;
            color: #334155;
        }
        html[data-theme="light"] .seller-sidebar {
            background: #ffffff;
            color: #0f172a;
            border-right: 1px solid rgba(15, 23, 42, 0.09);
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.04);
        }
        html[data-theme="light"] .seller-nav a {
            color: #475569;
        }
        html[data-theme="light"] .seller-nav a:hover {
            background: #f1f5f9;
            color: #0f172a;
        }
        html[data-theme="light"] .seller-nav a.active {
            background: rgba(220, 38, 38, 0.09);
            color: #dc2626;
            border-color: rgba(220, 38, 38, 0.25);
        }
        html[data-theme="light"] .seller-topbar {
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid rgba(15, 23, 42, 0.09);
            color: #0f172a;
        }
        html[data-theme="light"] .card-clean {
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.09);
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            color: #334155;
        }
        html[data-theme="light"] .btn-red,
        html[data-theme="light"] .btn-red:hover {
            color: #ffffff;
        }
        html[data-theme="light"] .btn-dark {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
        }
        html[data-theme="light"] .btn-dark:hover {
            background: #1e293b;
            color: #ffffff;
        }
        html[data-theme="light"] .btn-outline {
            color: #334155;
            border-color: rgba(15, 23, 42, 0.18);
            background: #ffffff;
        }
        html[data-theme="light"] .btn-outline:hover {
            color: #dc2626;
            border-color: #dc2626;
        }
        html[data-theme="light"] .seller-theme-btn {
            background: #f8fafc;
            border-color: rgba(15, 23, 42, 0.14);
            color: #d97706;
        }
        html[data-theme="light"] .badge-green { background: #dcfce7; color: #166534; border-color: #86efac; }
        html[data-theme="light"] .badge-yellow { background: #fef3c7; color: #92400e; border-color: #fde68a; }
        html[data-theme="light"] .badge-red { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
        html[data-theme="light"] .badge-gray { background: #f1f5f9; color: #475569; }
        html[data-theme="light"] .badge-blue { background: #dbeafe; color: #1d4ed8; }
        html[data-theme="light"] .alert-success { background: #dcfce7; color: #166534; border-color: #86efac; }
        html[data-theme="light"] .alert-error { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
        html[data-theme="light"] .alert-warn { background: #fef3c7; color: #92400e; border-color: #fde68a; }
        html[data-theme="light"] .form-group label { color: #334155; }
        html[data-theme="light"] .form-control {
            background: #f8fafc;
            color: #0f172a;
            border-color: rgba(15, 23, 42, 0.18);
        }
        html[data-theme="light"] .form-control option { background: #ffffff; color: #0f172a; }
        html[data-theme="light"] table.clean-table th {
            background: #f8fafc;
            color: #475569;
        }
        html[data-theme="light"] table.clean-table td {
            color: #334155;
        }
        /* Pagination styling (Dark + Light) */
        nav .pagination,
        ul.pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        ul.pagination .page-item .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.04);
            color: #e5e7eb;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: .16s ease;
        }
        ul.pagination .page-item .page-link:hover {
            border-color: var(--red);
            color: #ffffff;
            background: rgba(225, 29, 46, 0.16);
        }
        ul.pagination .page-item.active .page-link {
            background: var(--red);
            border-color: var(--red);
            color: #ffffff;
        }
        ul.pagination .page-item.disabled .page-link {
            opacity: 0.42;
            pointer-events: none;
        }
        html[data-theme="light"] ul.pagination .page-item .page-link {
            background: #ffffff;
            border-color: rgba(15, 23, 42, 0.14);
            color: #334155;
        }
        html[data-theme="light"] ul.pagination .page-item .page-link:hover {
            border-color: #dc2626;
            color: #dc2626;
            background: #fef2f2;
        }
        html[data-theme="light"] ul.pagination .page-item.active .page-link {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }
        .seller-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.62);
            z-index: 45;
            backdrop-filter: blur(2px);
        }
        .seller-backdrop.show { display: block; }
        @media (max-width: 960px) {
            .seller-sidebar {
                position: fixed;
                left: -270px;
                z-index: 50;
                transition: left .22s ease;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
            }
            .seller-sidebar.open { left: 0; }
            .mobile-menu-btn { display: inline-flex; }
            .form-grid { grid-template-columns: 1fr; }
            .seller-content { padding: 14px; }
            .seller-topbar { padding: 10px 14px; gap: 8px; }
            .seller-topbar strong { font-size: 14.5px !important; }
        }
        @media (max-width: 600px) {
            .stats-grid { grid-template-columns: 1fr !important; }
            .card-clean { padding: 14px; border-radius: 12px; }
            .seller-topbar .badge-pill { font-size: 11px; padding: 4px 8px; }
        }
    </style>
</head>
<body>
<div class="seller-backdrop" id="sellerBackdrop" onclick="toggleSellerSidebar(false)"></div>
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
                @if (($sellerUnreadChatCount ?? 0) > 0)
                    <span class="seller-nav-badge" aria-label="{{ $sellerUnreadChatCount }} pesan belum dibaca">
                        {{ $sellerUnreadChatCount > 99 ? '99+' : $sellerUnreadChatCount }}
                    </span>
                @endif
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
            <a href="{{ route('beranda') }}" class="btn-outline" style="justify-content:center;">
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
                <button type="button" class="btn-outline mobile-menu-btn" onclick="toggleSellerSidebar()" aria-label="Buka menu showroom">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <strong style="font-size:17px;">@yield('page_title', 'Ringkasan Showroom')</strong>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <button type="button" class="seller-theme-btn theme-toggle-btn" id="themeToggleBtn"
                    aria-label="Beralih mode tema" aria-live="polite" title="Ganti mode tema">
                    <i class="fa-solid fa-moon theme-icon-moon" aria-hidden="true"></i>
                    <i class="fa-solid fa-sun theme-icon-sun" aria-hidden="true" style="display:none;"></i>
                </button>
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
<script>
function toggleSellerSidebar(force) {
    var sb = document.getElementById('sellerSidebar');
    var bd = document.getElementById('sellerBackdrop');
    if (!sb) return;
    var next = typeof force === 'boolean' ? force : !sb.classList.contains('open');
    sb.classList.toggle('open', next);
    if (bd) bd.classList.toggle('show', next);
}
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') toggleSellerSidebar(false);
});
</script>
<script src="{{ asset('frontend/js/simora-theme.js') }}?v={{ file_exists(public_path('frontend/js/simora-theme.js')) ? filemtime(public_path('frontend/js/simora-theme.js')) : 1 }}"></script>
</body>
</html>
