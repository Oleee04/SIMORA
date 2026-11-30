@php
    $authUser = Auth::user();
    $isAdmin = $authUser && $authUser->isAdmin();
    $isPenjual = $authUser && $authUser->isPenjual();
    $isCustomer = $authUser && $authUser->isCustomer();
    $segment = request()->segment(1);
    $cartCount = $headerCartCount ?? 0;
    $cartTotal = $headerCartTotal ?? 0;
@endphp
<header class="site-header">
    <div class="container">
        <div class="header-wrap">

            <a href="{{ route('beranda') }}" class="brand" aria-label="SIMORA - ke Beranda">
                <img src="{{ asset('image/simora-logo-dark.svg') }}" alt="Logo SIMORA" class="simora-brand-logo simora-logo-dark">
                <img src="{{ asset('image/simora-logo-light.svg') }}" alt="Logo SIMORA" class="simora-brand-logo simora-logo-light">
            </a>

            <button type="button" class="mobile-toggle" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mainMenu">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>

            <ul class="nav-menu" id="mainMenu">
                <li class="{{ ($segment == '' || $segment == 'beranda') ? 'active' : '' }}">
                    <a href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="{{ $segment == 'produk' ? 'active' : '' }}">
                    <a href="{{ route('produk.all') }}">Katalog Motor</a>
                </li>
                <li class="{{ $segment == 'rekomendasi-spk' ? 'active' : '' }}">
                    <a href="{{ route('spk.rekomendasi') }}">Rekomendasi</a>
                </li>
                <li class="{{ $segment == 'bandingkan' ? 'active' : '' }}">
                    <a href="{{ route('bandingkan.index') }}">Bandingkan</a>
                </li>
                <li class="{{ $segment == 'cara-beli' ? 'active' : '' }}">
                    <a href="{{ route('cara-beli') }}">Cara Beli</a>
                </li>

                @if ($isPenjual)
                    <li class="nav-cta">
                        <a href="{{ route('penjual.dashboard') }}">
                            <i class="fa fa-store" aria-hidden="true"></i> Panel Showroom
                        </a>
                    </li>
                @elseif (!$authUser)
                    <li class="nav-cta">
                        <a href="{{ route('customer.register.form') }}">
                            <i class="fa fa-plus" aria-hidden="true"></i> Buka Showroom
                        </a>
                    </li>
                @endif
            </ul>

            <ul class="header-actions">
                <li>
                    <button type="button" id="themeToggleBtn" class="theme-toggle-btn" aria-label="Ganti mode tema" title="Ganti mode tema">
                        <span class="circle-btn theme-toggle-circle">
                            <i class="fa fa-moon-o theme-icon-moon" aria-hidden="true"></i>
                            <i class="fa fa-sun-o theme-icon-sun" aria-hidden="true"></i>
                        </span>
                    </button>
                </li>
                @if (!$isAdmin && !$isPenjual)
                    <li>
                        <a href="{{ route('order.cart') }}" class="header-action-link header-cart"
                            aria-label="Keranjang: {{ $cartCount }} unit, total Rp {{ number_format($cartTotal, 0, ',', '.') }}">
                            <span class="circle-btn">
                                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                            </span>
                            <span class="header-cart-badge" data-header-cart-count>{{ $cartCount }}</span>
                            <span class="header-cart-text">
                                <span class="header-cart-label">Keranjang</span>
                                <span class="header-cart-total" data-header-cart-total>Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                            </span>
                        </a>
                    </li>
                @endif

                @if ($authUser)
                    @php
                        $authNama = $authUser->nama ?? 'User';
                        $authInitials = '';
                        foreach (preg_split('/\s+/', trim($authNama)) as $part) {
                            if ($part !== '') {
                                $authInitials .= strtoupper(substr($part, 0, 1));
                            }
                            if (strlen($authInitials) >= 2) {
                                break;
                            }
                        }
                        $authInitials = $authInitials ?: 'U';
                    @endphp

                    <li class="dropdown default-dropdown">
                        <div class="dropdown-toggle header-action-link" role="button" tabindex="0" aria-haspopup="true" aria-label="Menu akun {{ $authNama }}">
                            @if ($authUser->foto)
                                <img src="{{ asset('storage/img-customer/' . $authUser->foto) }}" alt="Foto profil" class="header-profile-photo">
                            @else
                                <span class="header-profile-initial">{{ $authInitials }}</span>
                            @endif
                            <strong class="header-user-name">
                                {{ $authNama }}
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </strong>
                        </div>

                        <ul class="custom-menu">
                            @if ($isAdmin)
                                <li><a href="{{ route('backend.beranda') }}"><i class="fa fa-tachometer"></i> Dashboard Admin</a></li>
                                <li><a href="{{ route('backend.review.index') }}"><i class="fa fa-clipboard"></i> Review Iklan</a></li>
                                <li><a href="{{ route('backend.pencairan.index') }}"><i class="fa fa-money"></i> Pencairan Dana</a></li>
                            @elseif ($isPenjual)
                                <li><a href="{{ route('penjual.dashboard') }}"><i class="fa fa-store"></i> Dashboard Showroom</a></li>
                                <li><a href="{{ route('penjual.produk.index') }}"><i class="fa fa-motorcycle"></i> Produk Saya</a></li>
                                <li><a href="{{ route('penjual.pesanan.index') }}"><i class="fa fa-shopping-bag"></i> Pesanan Masuk</a></li>
                                <li><a href="{{ route('penjual.saldo.index') }}"><i class="fa fa-wallet"></i> Saldo &amp; Pencairan</a></li>
                                <li><a href="{{ route('penjual.chat.index') }}"><i class="fa fa-comments"></i> Chat Pembeli</a></li>
                            @elseif ($isCustomer)
                                <li><a href="{{ route('order.history') }}"><i class="fa fa-history"></i> Riwayat Transaksi</a></li>
                                <li><a href="{{ route('chat.index') }}"><i class="fa fa-comments"></i> Chat &amp; Janji Cek</a></li>
                                <li><a href="{{ route('favorit.index') }}"><i class="fa fa-heart-o"></i> Favorit</a></li>
                                <li><a href="{{ route('bandingkan.index') }}"><i class="fa fa-balance-scale"></i> Bandingkan</a></li>
                                <li>
                                    <a href="{{ route('notifikasi.index') }}">
                                        <i class="fa fa-bell-o"></i> Notifikasi
                                        @if (($headerUnreadNotifCount ?? 0) > 0)
                                            <span style="background:#dc2626;color:#fff;padding:1px 7px;border-radius:999px;font-size:11px;margin-left:4px;">{{ $headerUnreadNotifCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li><a href="{{ route('pencarian.simpan.index') }}"><i class="fa fa-bookmark-o"></i> Pencarian Tersimpan</a></li>
                                <li><a href="{{ route('customer.akun', ['id_user' => $authUser->id_user]) }}"><i class="fa fa-user-o"></i> Profil Akun</a></li>
                            @endif

                            <li>
                                <a href="#" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">
                                    <i class="fa fa-power-off"></i> Keluar
                                </a>
                                <form id="keluar-app" action="{{ route('customer.logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}" class="header-action-link header-login" aria-label="Masuk akun">
                            <span class="circle-btn"><i class="fa fa-user-o" aria-hidden="true"></i></span>
                            <span class="header-login-text">Masuk</span>
                        </a>
                    </li>
                @endif
            </ul>

        </div>
    </div>
</header>
<div class="mobile-backdrop" id="mobileBackdrop"></div>
