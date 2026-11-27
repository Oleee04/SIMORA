@php
    $isSimpleNav = ($isSimpleMode ?? false);
    $authUser = Auth::user();
    $isStaff = $authUser && ($authUser->isAdmin() || $authUser->isKasir());
    $showKasirMenu = $authUser && $authUser->canAccessKasir();
    $segment = request()->segment(1);
    $menuParam = request('menu');
    $cartCount = $headerCartCount ?? 0;
    $cartTotal = $headerCartTotal ?? 0;
@endphp
<header class="site-header">
    <div class="container">
        <div class="header-wrap">

            <a href="{{ route('beranda') }}" class="brand" aria-label="SIMORA - ke Beranda">
                <img src="{{ asset('image/smm.png') }}" alt="Logo SIMORA">
                <div>
                    <span class="brand-title">SIMO<span>RA</span></span>
                    <span class="brand-subtitle">Marketplace Motor Bekas</span>
                </div>
            </a>

            <button type="button" class="mobile-toggle" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mainMenu">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>

            <ul class="nav-menu" id="mainMenu">
                <li class="{{ ($segment == '' || $segment == 'beranda') && !$menuParam ? 'active' : '' }}">
                    <a href="{{ route('beranda') }}" @if(!$isSimpleNav) data-vs-menu="beranda" @endif>Beranda</a>
                </li>
                <li class="{{ $segment == 'produk' || $menuParam == 'motor' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('produk.all') : route('beranda', ['menu' => 'motor']) }}" @if(!$isSimpleNav) data-vs-menu="motor" @endif>Motor</a>
                </li>
                <li class="{{ $segment == 'cara-beli' || $menuParam == 'cara-beli' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('cara-beli') : route('beranda', ['menu' => 'cara-beli']) }}" @if(!$isSimpleNav) data-vs-menu="cara-beli" @endif>Cara Beli</a>
                </li>
                <li class="{{ $segment == 'tentang-kami' || $menuParam == 'tentang-kami' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('about') : route('beranda', ['menu' => 'tentang-kami']) }}" @if(!$isSimpleNav) data-vs-menu="tentang-kami" @endif>Tentang</a>
                </li>
                <li class="{{ $segment == 'lokasi' || $menuParam == 'kontak' ? 'active' : '' }}">
                    <a href="{{ $isSimpleNav ? route('lokasi') : route('beranda', ['menu' => 'kontak']) }}" @if(!$isSimpleNav) data-vs-menu="kontak" @endif>Kontak</a>
                </li>

                @if ($showKasirMenu)
                    <li class="{{ $segment == 'kasir' ? 'active' : '' }}">
                        <a href="{{ route('kasir.index') }}">Kasir</a>
                    </li>
                @endif

                @unless ($isStaff)
                    <li class="nav-cta {{ $segment == 'jual-motor' ? 'active' : '' }}">
                        <a href="{{ route('jual.motor') }}">
                            <i class="fa fa-plus" aria-hidden="true"></i> Jual Motor
                        </a>
                    </li>
                @endunless
            </ul>

            <ul class="header-actions">
                {{-- Tombol Mode Tampilan: 3D | Sederhana (tersimpan di session + cookie) --}}
                <li>
                    <form action="{{ route('ui.mode.update') }}" method="POST" class="mode-toggle" role="group" aria-label="Pilih mode tampilan">
                        @csrf
                        <input type="hidden" name="redirect_to" value="{{ request()->fullUrl() }}">
                        <button type="submit" name="mode" value="modern" data-mode-btn="modern"
                            aria-pressed="{{ $isSimpleNav ? 'false' : 'true' }}"
                            title="Tampilan showroom 3D">3D</button>
                        <button type="submit" name="mode" value="simple" data-mode-btn="simple"
                            aria-pressed="{{ $isSimpleNav ? 'true' : 'false' }}"
                            title="Tampilan katalog sederhana">Sederhana</button>
                    </form>
                </li>

                {{-- Satu-satunya tombol keranjang: jumlah unit & total harga --}}
                @unless ($isStaff)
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
                @endunless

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
                            @if ($authUser->isAdmin())
                                <li><a href="{{ route('backend.beranda') }}"><i class="fa fa-tachometer"></i> Dashboard Admin</a></li>
                            @endif

                            @if ($authUser->canAccessKasir())
                                <li><a href="{{ route('kasir.index') }}"><i class="fa fa-calculator"></i> Menu Kasir</a></li>
                            @endif

                            @if ($authUser->isPembeliPenjual())
                                <li><a href="{{ route('iklan.saya.index') }}"><i class="fa fa-motorcycle"></i> Iklan Saya</a></li>
                                <li><a href="{{ route('chat.index') }}"><i class="fa fa-comments"></i> Chat &amp; Janji Cek</a></li>
                                <li>
                                    <a href="{{ route('notifikasi.index') }}">
                                        <i class="fa fa-bell-o"></i> Notifikasi
                                        @if (($headerUnreadNotifCount ?? 0) > 0)
                                            <span style="background:#dc2626;color:#fff;padding:1px 7px;border-radius:999px;font-size:11px;margin-left:4px;">{{ $headerUnreadNotifCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                <li><a href="{{ route('favorit.index') }}"><i class="fa fa-heart-o"></i> Favorit</a></li>
                                <li><a href="{{ route('pencarian.simpan.index') }}"><i class="fa fa-bookmark-o"></i> Pencarian Tersimpan</a></li>
                                <li><a href="{{ route('bandingkan.index') }}"><i class="fa fa-balance-scale"></i> Bandingkan</a></li>
                                <li><a href="{{ route('customer.akun', ['id_user' => $authUser->id_user]) }}"><i class="fa fa-user-o"></i> Akun Saya</a></li>
                                <li><a href="{{ route('order.history') }}"><i class="fa fa-history"></i> Pesanan Saya</a></li>
                            @endif

                            <li><a href="#" data-open-ui-settings><i class="fa fa-cog"></i> Pengaturan Tampilan</a></li>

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
