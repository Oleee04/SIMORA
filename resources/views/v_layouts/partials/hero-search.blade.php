@php
    $fallbackPhotos = [
        asset('frontend/cutouts/motor_vario.png'),
        asset('frontend/cutouts/motor_beat_black.png'),
        asset('frontend/cutouts/motor_aerox.png'),
        asset('frontend/cutouts/motor_beat_red.png'),
    ];

    // Ambil data motor realtime langsung dari database (Hanya unit Tayang yang lolos review)
    $dbMotors = \App\Models\Produk::tayang()
        ->orderBy('updated_at', 'desc')
        ->take(12)
        ->get();

    // Jika unit tersedia kurang dari 6, sertakan juga unit Terjual (tetap mengecualikan Menunggu Review / Ditolak)
    if ($dbMotors->count() < 6) {
        $extraMotors = \App\Models\Produk::whereNotIn('id_produk', $dbMotors->pluck('id_produk'))
            ->where(function ($q) {
                $q->whereIn('status_iklan', ['Tayang', 'Terjual'])
                    ->orWhereNull('status_iklan');
            })
            ->orderBy('updated_at', 'desc')
            ->take(6 - $dbMotors->count())
            ->get();
        $dbMotors = $dbMotors->concat($extraMotors);
    }

    $showroomItems = $dbMotors->values()->map(function ($item, $idx) use ($fallbackPhotos) {
        $fotoPath = $item->foto ? public_path('storage/img-produk/thumb_md_' . $item->foto) : null;
        $fotoUrl = ($fotoPath && file_exists($fotoPath))
            ? asset('storage/img-produk/thumb_md_' . $item->foto)
            : $fallbackPhotos[$idx % count($fallbackPhotos)];

        return [
            'id_produk'       => $item->id_produk,
            'nama_motor'      => $item->nama_motor,
            'merk'            => $item->merk ?? 'Honda',
            'tipe'            => $item->tipe ?? 'Matic',
            'tahun'           => (int) ($item->tahun ?? 2022),
            'kapasitas_mesin' => (int) ($item->kapasitas_mesin ?? 125),
            'km'              => (int) ($item->km ?? 5000),
            'kondisi'         => ucfirst($item->kondisi ?? 'Sangat Baik'),
            'harga'           => (float) ($item->harga ?? 16000000),
            'status'          => $item->status ?? 'Tersedia',
            'foto_url'        => $fotoUrl,
            'detail_url'      => route('produk.detail', $item->id_produk),
            'cart_url'        => route('order.addToCart', $item->id_produk),
        ];
    });
@endphp

<script id="vsMotorsData" type="application/json">{!! $showroomItems->values()->toJson() !!}</script>

<section class="hero hero-3d-showroom" id="vsHeroSection">
    {{-- Floating Top Corner Pills (No Duplicate Menu Bar) --}}
    <div class="vs-hud-topbar">
        <div class="vs-hud-brand vs-hud-pill-box">
            <span class="vs-live-badge" id="vsRealtimeLiveBadge" title="Terhubung Realtime ke Database SIMORA">
                <span class="vs-pulse"></span> LIVE REALTIME
            </span>
            <span class="vs-zone-label" id="vsCurrentZoneName">
                <i class="fa fa-compass"></i> Lobby Utama
            </span>
        </div>

        <div class="vs-hud-actions vs-hud-pill-box">
            <button type="button" class="vs-hud-icon-btn" id="vsToggleHeroTextBtn" title="Tampilkan / Sembunyikan Info Showroom">
                <i class="fa fa-info-circle"></i> <span>Info</span>
            </button>

            <button type="button" class="vs-hud-cart-pill" id="vsOpenReceiptBtn" title="Lihat Struk Pilihan Showroom">
                <i class="fa fa-shopping-basket"></i>
                <span id="vsCartCount">0</span> Unit
                <span class="vs-cart-divider">•</span>
                <strong id="vsCartTotal">Rp 0</strong>
            </button>

            <button type="button" class="vs-hud-icon-btn" id="vsFullscreenBtn" title="Mode Layar Penuh">
                <i class="fa fa-arrows-alt"></i>
            </button>
        </div>
    </div>

    {{-- 3D WebGL Showroom Canvas & Projected Markers --}}
    <div class="vs-canvas-wrap">
        <div id="vsCanvasContainer" class="vs-canvas-container" aria-label="3D Virtual Showroom SIMORA"></div>
        <div id="vsMarkersContainer" class="vs-markers-container"></div>
    </div>

    {{-- Left Welcome Glass Card (Lobby Utama) --}}
    <div class="vs-welcome-card" id="vsWelcomeCard">
        <div class="vs-welcome-header">
            <span class="hero-label">Marketplace & Virtual Showroom</span>
            <button type="button" class="vs-welcome-close" id="vsCloseWelcomeBtn" title="Tutup Info">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <h1 class="hero-title">
            Kualitas Terjamin,<br>
            <span>Harga Bersahabat.</span>
        </h1>

        <p class="hero-desc">
            Jual beli motor bekas berkualitas dari berbagai mitra showroom terverifikasi dalam <strong>3D Virtual Showroom SIMORA</strong>.
        </p>

        <div class="hero-buttons">
            <button type="button" class="hero-btn" onclick="window.vsNavigateMenu && window.vsNavigateMenu('motor')">
                Lihat Motor 3D <i class="fa fa-arrow-right"></i>
            </button>

            <a href="{{ route('jual.motor') }}" class="hero-btn secondary" style="text-decoration: none;">
                <i class="fa fa-tag"></i> Titip Jual Motor
            </a>
        </div>

        <div class="hero-stats">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-motorcycle"></i></div>
                <div>
                    <strong>{{ $motorTersedia ?? 0 }}+</strong>
                    <span>Tersedia</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-shield"></i></div>
                <div>
                    <strong>Terjamin</strong>
                    <span>Garansi</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon"><i class="fa fa-shopping-cart"></i></div>
                <div>
                    <strong>{{ $motorTerjual ?? 0 }}+</strong>
                    <span>Terjual</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================== 3D MENU STATION PANELS ======================== --}}

    {{-- 1. STATION MOTOR (Katalog & Filter Cepat di dalam 3D Showroom) --}}
    <aside class="vs-station-panel" id="vsStationMotor" aria-label="Katalog Motor 3D">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">RUANG PAMER 3D</span>
                <h3>Katalog Unit Motor</h3>
            </div>
            <button type="button" class="vs-station-close" data-close-station><i class="fa fa-times"></i></button>
        </div>

        <div class="vs-catalog-filters">
            <button type="button" class="vs-cat-chip active" data-cat-filter="all">Semua</button>
            <button type="button" class="vs-cat-chip" data-cat-filter="Honda">Honda</button>
            <button type="button" class="vs-cat-chip" data-cat-filter="Yamaha">Yamaha</button>
            <button type="button" class="vs-cat-chip" data-cat-filter="Matic">Matic</button>
            <button type="button" class="vs-cat-chip" data-cat-filter="Sport">Sport</button>
        </div>

        <div class="vs-catalog-list" id="vsCatalogList"></div>

        <div class="vs-station-foot">
            <a href="{{ route('produk.all') }}" class="vs-station-link-btn">
                Buka Halaman Katalog Lengkap <i class="fa fa-external-link"></i>
            </a>
        </div>
    </aside>

    {{-- 2. STATION CARA BELI (Papan Panduan Pembelian 3D) --}}
    <aside class="vs-station-panel" id="vsStationCaraBeli" aria-label="Panduan Cara Beli">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">PAPAN PANDUAN 3D</span>
                <h3>5 Langkah Cara Beli</h3>
            </div>
            <button type="button" class="vs-station-close" data-close-station><i class="fa fa-times"></i></button>
        </div>

        <div class="vs-steps-list">
            <div class="vs-step-row">
                <span class="vs-step-num">01</span>
                <div>
                    <strong>Pilih Motor di Podium 3D</strong>
                    <p>Klik unit motor untuk cek spesifikasi, tahun, KM, kondisi, dan harga transparan.</p>
                </div>
            </div>
            <div class="vs-step-row">
                <span class="vs-step-num">02</span>
                <div>
                    <strong>Masukkan ke Keranjang / Struk</strong>
                    <p>Tambahkan unit pilihan ke struk showroom atau keranjang belanja akun Anda.</p>
                </div>
            </div>
            <div class="vs-step-row">
                <span class="vs-step-num">03</span>
                <div>
                    <strong>Checkout Pesanan</strong>
                    <p>Pilih <b>Ambil di Showroom</b> atau <b>Kirim via Ekspedisi</b> ke alamat rumah.</p>
                </div>
            </div>
            <div class="vs-step-row">
                <span class="vs-step-num">04</span>
                <div>
                    <strong>Pilih Metode Pembayaran</strong>
                    <p>Tunai / Non-Tunai untuk ambil di showroom, atau Non-Tunai untuk pengiriman ekspedisi.</p>
                </div>
            </div>
            <div class="vs-step-row">
                <span class="vs-step-num">05</span>
                <div>
                    <strong>Pesanan Diproses & Serah Terima</strong>
                    <p>Admin memproses unit hingga siap diambil atau dikirim dengan surat lengkap.</p>
                </div>
            </div>
        </div>

        <div class="vs-station-foot vs-station-foot-grid">
            <a href="https://wa.me/6289514471233?text=Halo%20Admin%20SIMORA,%20saya%20ingin%20bertanya%20tentang%20cara%20pembelian%20motor." target="_blank" class="vs-station-wa-btn">
                <i class="fa fa-whatsapp"></i> Chat Admin
            </a>
            <a href="{{ route('cara-beli') }}" class="vs-station-outline-btn">
                Halaman Detail
            </a>
        </div>
    </aside>

    {{-- 3. STATION TENTANG KAMI (Galeri Profil & Keunggulan 3D) --}}
    <aside class="vs-station-panel" id="vsStationTentangKami" aria-label="Tentang SIMORA">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">GALERI PROFIL SHOWROOM</span>
                <h3>Tentang SIMORA</h3>
            </div>
            <button type="button" class="vs-station-close" data-close-station><i class="fa fa-times"></i></button>
        </div>

        <p class="vs-about-lead">
            <strong>SIMORA</strong> adalah showroom motor bekas berkualitas di Jakarta Selatan yang mengutamakan inspeksi menyeluruh, kelengkapan surat (STNK & BPKB), dan transaksi aman.
        </p>

        <div class="vs-about-stats-grid">
            <div class="vs-about-stat">
                <strong>{{ $motorTersedia ?? 0 }}+</strong>
                <span>Unit Ready</span>
            </div>
            <div class="vs-about-stat">
                <strong>{{ $motorTerjual ?? 0 }}+</strong>
                <span>Terjual</span>
            </div>
            <div class="vs-about-stat">
                <strong>{{ $pelangganTerdaftar ?? 0 }}+</strong>
                <span>Pelanggan</span>
            </div>
        </div>

        <div class="vs-about-perks">
            <div><i class="fa fa-check-circle"></i> Lulus Inspeksi Mesin & Rangka (Bebas Banjir/Tabrakan)</div>
            <div><i class="fa fa-check-circle"></i> Dokumen Resmi 100% Asli & Terverifikasi</div>
            <div><i class="fa fa-check-circle"></i> Harga Jujur, Transparan & Bisa Cek Langsung</div>
            <div><i class="fa fa-check-circle"></i> Layanan Ambil di Showroom atau Kirim Ekspedisi</div>
        </div>

        <div class="vs-station-foot">
            <a href="{{ route('about') }}" class="vs-station-link-btn">
                Baca Profil Selengkapnya <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </aside>

    {{-- 4. STATION KONTAK & LOKASI (Meja Resepsionis & Google Maps 3D) --}}
    <aside class="vs-station-panel" id="vsStationKontak" aria-label="Kontak dan Lokasi Showroom">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">MEJA RESEPSIONIS & LOKASI</span>
                <h3>Hubungi SIMORA</h3>
            </div>
            <button type="button" class="vs-station-close" data-close-station><i class="fa fa-times"></i></button>
        </div>

        <div class="vs-contact-grid">
            <div class="vs-contact-mini">
                <i class="fa fa-whatsapp"></i>
                <div>
                    <span>WhatsApp</span>
                    <strong>0812-3456-7890</strong>
                </div>
            </div>
            <div class="vs-contact-mini">
                <i class="fa fa-clock-o"></i>
                <div>
                    <span>Jam Buka</span>
                    <strong>08.00 - 20.00 WIB</strong>
                </div>
            </div>
        </div>

        <div class="vs-contact-address">
            <i class="fa fa-map-marker"></i>
            <span>Jl. Klp. 3 No.22, RT.7, Lenteng Agung, Kec. Jagakarsa, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12620, Indonesia</span>
        </div>

        <div class="vs-contact-map">
            <iframe
                src="https://www.google.com/maps?q=Jl.%20Klp.%203%20No.22%2C%20RT.7%2C%20Lenteng%20Agung%2C%20Kec.%20Jagakarsa%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012620&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta Lokasi SIMORA">
            </iframe>
        </div>

        <div class="vs-station-foot vs-station-foot-grid">
            <a href="https://wa.me/6281234567890" target="_blank" class="vs-station-wa-btn">
                <i class="fa fa-whatsapp"></i> Chat WhatsApp
            </a>
            <a href="{{ route('lokasi') }}" class="vs-station-outline-btn">
                Halaman Kontak
            </a>
        </div>
    </aside>

    {{-- Panel Inspeksi Produk 3D (Kanan - Rapi Tanpa Scrollbar) --}}
    <aside class="vs-inspect-drawer" id="vsInspectDrawer" aria-label="Detail Inspeksi Motor 3D">
        <div class="vs-inspect-header">
            <div class="vs-inspect-badges">
                <span class="vs-badge-merk" id="vsInspectMerk">Honda</span>
                <span class="vs-badge-status" id="vsInspectStatus">Tersedia</span>
                <span class="vs-badge-rating"><i class="fa fa-star"></i> 5.0</span>
            </div>
            <button type="button" class="vs-inspect-close" id="vsCloseInspectBtn" title="Tutup Panel">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="vs-inspect-media">
            <img id="vsInspectImg" src="{{ asset('frontend/cutouts/motor_vario.png') }}" alt="Foto Motor">
            <button type="button" class="vs-rotate-toggle active" id="vsToggleRotateBtn" title="Putar 360 Derajat">
                <i class="fa fa-refresh"></i> Putar 360°
            </button>
        </div>

        <div class="vs-inspect-body">
            <h2 class="vs-inspect-title" id="vsInspectTitle">Nama Motor</h2>
            <div class="vs-inspect-price" id="vsInspectPrice">Rp 16.000.000</div>

            <div class="vs-inspect-specs">
                <div class="vs-spec-box">
                    <span><i class="fa fa-calendar"></i> Tahun</span>
                    <strong id="vsInspectTahun">2022</strong>
                </div>
                <div class="vs-spec-box">
                    <span><i class="fa fa-sliders"></i> Tipe</span>
                    <strong id="vsInspectTipe">Matic</strong>
                </div>
                <div class="vs-spec-box">
                    <span><i class="fa fa-cogs"></i> Mesin</span>
                    <strong id="vsInspectCC">150 CC</strong>
                </div>
                <div class="vs-spec-box">
                    <span><i class="fa fa-dashboard"></i> Odometer</span>
                    <strong id="vsInspectKM">5.000 KM</strong>
                </div>
            </div>

            <div class="vs-inspect-condition">
                <i class="fa fa-check-circle"></i>
                <span>Kondisi: <strong id="vsInspectKondisi">Sangat Baik</strong> • Surat Lengkap</span>
            </div>

            <div class="vs-inspect-actions">
                <button type="button" class="vs-btn-basket" id="vsAddToBasketBtn">
                    <i class="fa fa-plus-circle"></i> Masukkan ke Struk Pilihan
                </button>

                <form id="vsInspectOrderForm" action="#" method="POST" style="display:none; width:100%;">
                    @csrf
                    <button type="submit" class="vs-btn-order">
                        <i class="fa fa-shopping-cart"></i> Pesan Motor Sekarang
                    </button>
                </form>

                <div class="vs-inspect-subactions">
                    <a href="#" id="vsInspectDetailBtn" class="vs-btn-detail">
                        Detail Unit <i class="fa fa-arrow-right"></i>
                    </a>
                    <button type="button" class="vs-btn-back" id="vsBackToShowroomBtn">
                        <i class="fa fa-compass"></i> Kembali
                    </button>
                </div>
            </div>
        </div>
    </aside>

    {{-- Modal Struk Belanja & Kasir --}}
    <div class="vs-receipt-modal" id="vsReceiptModal" role="dialog" aria-label="Struk Pilihan Showroom">
        <div class="vs-receipt-card">
            <div class="vs-receipt-top">
                <div>
                    <span class="vs-receipt-tag">MEJA KASIR & KONSULTASI</span>
                    <h3>Struk Pilihan Showroom</h3>
                </div>
                <button type="button" class="vs-receipt-close" id="vsCloseReceiptBtn">
                    <i class="fa fa-times"></i>
                </button>
            </div>

            <div class="vs-receipt-list" id="vsReceiptList"></div>

            <div class="vs-receipt-summary">
                <span>Total Estimasi Unit Pilihan</span>
                <strong id="vsReceiptTotalValue">Rp 0</strong>
            </div>

            <div class="vs-receipt-footer">
                <form id="vsReceiptCheckoutForm" action="{{ route('order.syncShowroom') }}" method="POST" style="margin: 0; width: 100%;">
                    @csrf
                    <input type="hidden" name="ids" id="vsReceiptCheckoutIds" value="">
                    <button type="submit" class="vs-receipt-btn-primary" id="vsReceiptCheckoutBtn" style="width: 100%; border: none; cursor: pointer; text-decoration: none;">
                        Buka Keranjang & Checkout <i class="fa fa-arrow-right"></i>
                    </button>
                </form>
                <a href="https://wa.me/6281234567890" target="_blank" class="vs-receipt-btn-wa">
                    <i class="fa fa-whatsapp"></i> Konsultasi Kasir / Admin
                </a>
            </div>
        </div>
    </div>

    {{-- Bottom HUD Bar (Single Slim Line, No Overlap) --}}
    <div class="vs-hud-bottom">
        <div class="vs-dpad" aria-label="Kontrol Navigasi Showroom">
            <button type="button" class="vs-dpad-btn" data-dir="left" title="Kiri (A)">
                <i class="fa fa-arrow-left"></i>
            </button>
            <button type="button" class="vs-dpad-btn" data-dir="up" title="Maju (W)">
                <i class="fa fa-arrow-up"></i>
            </button>
            <button type="button" class="vs-dpad-btn" data-dir="down" title="Mundur (S)">
                <i class="fa fa-arrow-down"></i>
            </button>
            <button type="button" class="vs-dpad-btn" data-dir="right" title="Kanan (D)">
                <i class="fa fa-arrow-right"></i>
            </button>
            <button type="button" class="vs-dpad-btn vs-dpad-reset" data-dir="reset" title="Reset Posisi Kamera">
                <i class="fa fa-refresh"></i>
            </button>
        </div>

        <div class="vs-aisle-prompt" id="vsAislePrompt">
            <span class="vs-aisle-dot"></span>
            <p id="vsAislePromptText">
                Kamu di Lobby Utama SIMORA. Pilih menu di atas atau klik unit motor di podium untuk inspeksi 3D.
            </p>
            <button type="button" class="vs-skip-intro-inline" id="vsSkipIntroBtn">
                Lewati Intro <i class="fa fa-step-forward"></i>
            </button>
        </div>

        <button type="button" class="vs-floating-basket" id="vsFloatingBasketBtn" title="Buka Struk Pilihan Showroom">
            <span class="vs-basket-badge" id="vsBasketCountBadge">0</span>
            <i class="fa fa-shopping-basket"></i>
            <span class="vs-basket-label">Struk Pilihan</span>
        </button>
    </div>
</section>

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="{{ asset('frontend/js/DRACOLoader.js') }}"></script>
    <script src="{{ asset('frontend/js/GLTFLoader.js') }}"></script>
    <script src="{{ asset('frontend/js/virtual-showroom-3d.js') }}"></script>
@endpush
