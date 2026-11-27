<header class="site-header">
    <div class="container">
        <div class="header-wrap">

            <a href="{{ route('beranda') }}" class="brand">
                <img src="{{ asset('image/smm.png') }}" alt="SIMORA Logo">
                <div>
                    <h1 class="brand-title">SIMO<span>RA</span></h1>
                    <span class="brand-subtitle">Showroom Motor Bekas</span>
                </div>
            </a>

            <button type="button" class="mobile-toggle" id="mobileMenuBtn" aria-label="Buka navigasi menu" aria-expanded="false">
                <i class="fa fa-bars"></i>
            </button>

            @php
                $isSimpleNav = ($isSimpleMode ?? false);
            @endphp
            <ul class="nav-menu" id="mainMenu">
                <li class="{{ (request()->segment(1) == '' || request()->segment(1) == 'beranda') && !request('menu') ? 'active' : '' }}">
                    <a href="{{ route('beranda') }}" @if(!$isSimpleNav) data-vs-menu="beranda" @endif>Beranda</a>
                </li>

                <li class="{{ request()->segment(1) == 'produk' || request('menu') == 'motor' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('produk.all') : route('beranda', ['menu' => 'motor']) }}" @if(!$isSimpleNav) data-vs-menu="motor" @endif>Motor</a>
                </li>

                <li class="{{ request()->segment(1) == 'cara-beli' || request('menu') == 'cara-beli' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('cara-beli') : route('beranda', ['menu' => 'cara-beli']) }}" @if(!$isSimpleNav) data-vs-menu="cara-beli" @endif>Cara Beli</a>
                </li>

                <li class="{{ request()->segment(1) == 'tentang-kami' || request('menu') == 'tentang-kami' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('about') : route('beranda', ['menu' => 'tentang-kami']) }}" @if(!$isSimpleNav) data-vs-menu="tentang-kami" @endif>Tentang Kami</a>
                </li>

                <li class="{{ request()->segment(1) == 'lokasi' || request('menu') == 'kontak' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('lokasi') : route('beranda', ['menu' => 'kontak']) }}" @if(!$isSimpleNav) data-vs-menu="kontak" @endif>Kontak</a>
                </li>

                @if (!$isSimpleNav)
                    <li class="{{ request('menu') == 'cashier' ? 'active' : '' }}">
                        <a href="{{ route('beranda', ['menu' => 'cashier']) }}" data-vs-menu="cashier">Kasir</a>
                    </li>
                @endif

                <li class="{{ request()->segment(1) == 'jual-motor' ? 'active' : '' }}">
                    <a href="{{ route('jual.motor') }}" style="color: #e50914; font-weight: 700;">
                        <i class="fa fa-tag"></i> Jual Motor
                    </a>
                </li>
            </ul>

            <ul class="header-actions">
                <li>
                    <button type="button" class="header-action-link header-settings-btn" data-open-ui-settings aria-label="Pengaturan Tampilan" title="Pengaturan Tampilan">
                        <span class="circle-btn">
                            <i class="fa fa-cog"></i>
                        </span>
                        <strong>Pengaturan</strong>
                    </button>
                </li>

                <li>
                    <a href="{{ route('order.cart') }}" class="header-action-link" aria-label="Keranjang Belanja">
                        <span class="circle-btn">
                            <i class="fa fa-shopping-cart"></i>
                        </span>
                        <strong>Keranjang</strong>
                    </a>
                </li>

                @if (Auth::check())
                    @php
                        $authUser = Auth::user();
                        $authNama = $authUser->nama ?? 'User';
                        $authNamaParts = preg_split('/\s+/', trim($authNama));
                        $authInitials = '';

                        foreach ($authNamaParts as $part) {
                            if ($part !== '') {
                                $authInitials .= strtoupper(substr($part, 0, 1));
                            }

                            if (strlen($authInitials) >= 2) {
                                break;
                            }
                        }

                        if ($authInitials === '') {
                            $authInitials = 'U';
                        }
                    @endphp

                    <li class="dropdown default-dropdown">
                        <div class="dropdown-toggle header-action-link" role="button" tabindex="0">
                            @if ($authUser->foto)
                                <img
                                    src="{{ asset('storage/img-customer/' . $authUser->foto) }}"
                                    alt="Foto Profil"
                                    class="header-profile-photo"
                                >
                            @else
                                <span class="header-profile-initial">
                                    {{ $authInitials }}
                                </span>
                            @endif

                            <strong>
                                {{ $authUser->nama }}
                                <i class="fa fa-caret-down"></i>
                            </strong>
                        </div>

                        <ul class="custom-menu">
                            @if ($authUser->role == 0 || $authUser->role == 1 || $authUser->role == '0' || $authUser->role == '1')
                                <li>
                                    <a href="{{ route('backend.beranda') }}">
                                        <i class="fa fa-tachometer"></i> Dashboard Admin
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a href="{{ route('customer.akun', ['id_user' => $authUser->id_user]) }}">
                                        <i class="fa fa-user-o"></i> Akun Saya
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('order.history') }}">
                                        <i class="fa fa-history"></i> Pesanan Saya
                                    </a>
                                </li>
                            @endif

                            <li>
                                <a href="#" data-open-ui-settings>
                                    <i class="fa fa-cog"></i> Pengaturan Tampilan
                                </a>
                            </li>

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
                        <a href="{{ route('login') }}" class="header-action-link" aria-label="Masuk Akun">
                            <span class="circle-btn">
                                <i class="fa fa-user-o"></i>
                            </span>
                            <strong>Login</strong>
                        </a>
                    </li>
                @endif
            </ul>

        </div>
    </div>
</header>
<div class="mobile-backdrop" id="mobileBackdrop"></div>

