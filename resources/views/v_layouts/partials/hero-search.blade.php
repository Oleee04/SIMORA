@php
    $utamaMerks = \App\Models\Merk::utama()->get();
    $utamaNames = $utamaMerks->pluck('nama')->all();
    $countsByMerk = \App\Models\Produk::tayang()
        ->selectRaw('merk, COUNT(*) as total')
        ->groupBy('merk')
        ->pluck('total', 'merk');

    $showroomCurtains = $utamaMerks->map(function ($m) use ($countsByMerk) {
        return [
            'key' => $m->nama,
            'label' => $m->nama,
            'slug' => $m->slug,
            'is_lainnya' => false,
            'unit_count' => (int) ($countsByMerk[$m->nama] ?? 0),
        ];
    })->values();

    $lainnyaSubMerks = \App\Models\Merk::lainnya()->get()->map(function ($m) use ($countsByMerk) {
        return [
            'nama' => $m->nama,
            'slug' => $m->slug,
            'unit_count' => (int) ($countsByMerk[$m->nama] ?? 0),
        ];
    })->values();

    $lainnyaTotal = (int) \App\Models\Produk::tayang()
        ->when(!empty($utamaNames), fn ($q) => $q->whereNotIn('merk', $utamaNames))
        ->count();

    $showroomCurtains->push([
        'key' => 'lainnya',
        'label' => 'Merk Lainnya',
        'slug' => 'merk-lainnya',
        'is_lainnya' => true,
        'unit_count' => $lainnyaTotal,
        'sub_merks' => $lainnyaSubMerks,
    ]);
    $displayModelCandidates = [
        'models/display.glb',
        'frontend/models/motorcycle_opt.glb',
        'frontend/models/motorcycle_std.glb',
        'frontend/models/scooter_clean.glb',
    ];
    $displayModelUrl = null;
    foreach ($displayModelCandidates as $candidate) {
        if (file_exists(public_path($candidate))) {
            $displayModelUrl = asset($candidate);
            break;
        }
    }
@endphp

<script id="vsCurtainsData" type="application/json">{!! $showroomCurtains->toJson() !!}</script>
<script id="vsEndpointsData" type="application/json">{!! json_encode([
    'brands' => route('api.showroom.brands'),
    'motors' => route('api.showroom.motors'),
    'syncCart' => route('order.syncShowroom'),
    'cart' => route('order.cart'),
    'catalog' => route('produk.all'),
    'noImage' => asset('image/no-image.png'),
    'displayModel' => $displayModelUrl,
]) !!}</script>

<section class="hero hero-3d-showroom vs-v2-showroom" id="vsHeroSection">
    {{-- Topbar HUD: Kembali ke Lobby (selalu terlihat), Lokasi Zona, & Menu Pilih Merk 2D --}}
    <div class="vs-hud-topbar vs-v2-topbar">
        <div class="vs-v2-top-left">
            <button type="button" class="vs-lobby-btn" id="vsBackToLobbyBtn" title="Kembali ke Lobby Tirai Merk">
                <i class="fa fa-home" aria-hidden="true"></i> Kembali ke Lobby
            </button>
            <span class="vs-zone-label" id="vsCurrentZoneName">
                <i class="fa fa-compass" aria-hidden="true"></i> Lobby Tirai Merk
            </span>
        </div>

        {{-- Menu Pilih Merk Biasa (tidak wajib klik tirai 3D) --}}
        <nav class="vs-brand-menu" id="vsBrandMenuBar" aria-label="Pilih merk motor">
            @foreach ($showroomCurtains as $curtain)
                <button type="button"
                    class="vs-brand-pill {{ $curtain['unit_count'] === 0 ? 'is-empty' : '' }}"
                    data-brand-key="{{ $curtain['key'] }}"
                    data-brand-label="{{ $curtain['label'] }}">
                    <span>{{ $curtain['label'] }}</span>
                    <small>{{ $curtain['unit_count'] > 0 ? $curtain['unit_count'] . ' unit' : 'Belum ada unit' }}</small>
                </button>
            @endforeach
        </nav>

        <div class="vs-v2-top-right">
            <button type="button" class="vs-hud-icon-btn" id="vsToggleHeroTextBtn" title="Tampilkan / Sembunyikan Sambutan">
                <i class="fa fa-info-circle" aria-hidden="true"></i> <span>Info</span>
            </button>
            <button type="button" class="vs-hud-icon-btn" id="vsFullscreenBtn" title="Mode Layar Penuh">
                <i class="fa fa-arrows-alt" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    {{-- Indikator Loading Aset 3D & Tombol Lewati Animasi Tirai --}}
    <div class="vs-loading-bar" id="vsLoadingIndicator" style="display:none;" role="status" aria-live="polite">
        <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
        <span id="vsLoadingText">Memuat ruang pamer 3D...</span>
        <button type="button" class="vs-skip-curtain-btn" id="vsSkipCurtainBtn" style="display:none;">
            Lewati Animasi <i class="fa fa-forward" aria-hidden="true"></i>
        </button>
    </div>

    {{-- Canvas 3D & Label Harga Terproyeksi --}}
    <div class="vs-canvas-wrap">
        <div id="vsCanvasContainer" class="vs-canvas-container" aria-label="Virtual Showroom 3D SIMORA"></div>
        <div id="vsMarkersContainer" class="vs-markers-container"></div>
    </div>

    {{-- Kartu Sambutan Kecil (Sudut Kiri Bawah, Bisa Ditutup, Tidak Menutupi Tirai/Motor) --}}
    <div class="vs-welcome-compact" id="vsWelcomeCard">
        <div class="vs-welcome-compact-head">
            <span class="vs-welcome-badge">Showroom 3D SIMORA</span>
            <button type="button" class="vs-welcome-close" id="vsCloseWelcomeBtn" aria-label="Tutup kartu sambutan" title="Tutup">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <h1 class="vs-welcome-title">Pilih Merk di Tirai 3D</h1>
        <p class="vs-welcome-text">
            Klik salah satu tirai merk di layar atau pilih dari menu merk di atas untuk melihat unit tersedia ({{ $motorTersedia ?? 0 }} unit tayang).
        </p>
        <div class="vs-welcome-actions">
            <a href="{{ route('produk.all') }}" class="vs-welcome-btn-red">Katalog Lengkap</a>
            <a href="{{ route('jual.motor') }}" class="vs-welcome-btn-outline">Jual Motor</a>
        </div>
    </div>

    {{-- Panel Daftar Motor per Merk (Kiri) + Filter Sub-Merk untuk "Merk Lainnya" + Paginasi Podium --}}
    <aside class="vs-station-panel vs-brand-list-panel" id="vsBrandListPanel" aria-label="Daftar Motor per Merk">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">RUANG MERK 3D</span>
                <h3 id="vsBrandListTitle">Daftar Motor</h3>
            </div>
            <button type="button" class="vs-station-close" id="vsCloseBrandListBtn" aria-label="Tutup daftar"><i class="fa fa-times"></i></button>
        </div>

        {{-- Filter Sub-Merk khusus ketika membuka "Merk Lainnya" --}}
        <div class="vs-submerk-bar" id="vsSubMerkBar" style="display:none;"></div>

        <div class="vs-catalog-list" id="vsBrandMotorList"></div>

        {{-- Paginasi Podium (Maksimal 6 Podium Sekaligus) --}}
        <div class="vs-podium-pager" id="vsPodiumPager" style="display:none;">
            <button type="button" class="vs-pager-btn" id="vsPrevPageBtn">
                <i class="fa fa-chevron-left" aria-hidden="true"></i> Sebelumnya
            </button>
            <span class="vs-pager-info" id="vsPageInfo">Halaman 1 / 1</span>
            <button type="button" class="vs-pager-btn" id="vsNextPageBtn">
                Berikutnya <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>

        <div class="vs-station-foot">
            <a href="{{ route('produk.all') }}" id="vsBrandCatalogLink" class="vs-station-link-btn">
                Lihat di Katalog Lengkap <i class="fa fa-external-link" aria-hidden="true"></i>
            </a>
        </div>
    </aside>

    {{-- Panel Inspeksi Motor di Podium 3D (Kanan) --}}
    <aside class="vs-inspect-drawer" id="vsInspectDrawer" aria-label="Inspeksi Unit Motor 3D">
        <div class="vs-inspect-header">
            <div class="vs-inspect-badges">
                <span class="vs-badge-merk" id="vsInspectMerk">-</span>
                <span class="vs-badge-status" id="vsInspectStatus">Tersedia</span>
            </div>
            <button type="button" class="vs-inspect-close" id="vsCloseInspectBtn" aria-label="Tutup panel inspeksi" title="Tutup">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <div class="vs-inspect-media">
            <img id="vsInspectImg" src="{{ asset('image/no-image.png') }}" alt="Foto Motor" loading="lazy">
            <button type="button" class="vs-rotate-toggle active" id="vsToggleRotateBtn" title="Putar 360 Derajat">
                <i class="fa fa-refresh" aria-hidden="true"></i> Putar 360°
            </button>
        </div>

        <div class="vs-inspect-body">
            <h2 class="vs-inspect-title" id="vsInspectTitle">Nama Motor</h2>
            <div class="vs-inspect-price" id="vsInspectPrice">Rp 0</div>

            <div class="vs-inspect-specs">
                <div class="vs-spec-box">
                    <span><i class="fa fa-calendar" aria-hidden="true"></i> Tahun</span>
                    <strong id="vsInspectTahun">-</strong>
                </div>
                <div class="vs-spec-box">
                    <span><i class="fa fa-dashboard" aria-hidden="true"></i> Kilometer</span>
                    <strong id="vsInspectKM">-</strong>
                </div>
                <div class="vs-spec-box">
                    <span><i class="fa fa-cogs" aria-hidden="true"></i> Mesin</span>
                    <strong id="vsInspectCC">-</strong>
                </div>
                <div class="vs-spec-box">
                    <span><i class="fa fa-map-marker" aria-hidden="true"></i> Lokasi</span>
                    <strong id="vsInspectKota">-</strong>
                </div>
            </div>

            <div class="vs-inspect-condition">
                <i class="fa fa-check-circle" aria-hidden="true"></i>
                <span>Kondisi: <strong id="vsInspectKondisi">-</strong></span>
            </div>

            <div class="vs-inspect-actions">
                <button type="button" class="vs-btn-basket" id="vsAddToCart3dBtn">
                    <i class="fa fa-shopping-cart" aria-hidden="true"></i> Tambah ke Keranjang
                </button>
                <div class="vs-inspect-subactions">
                    <a href="#" id="vsInspectDetailBtn" class="vs-btn-detail">
                        Lihat Detail <i class="fa fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <button type="button" class="vs-btn-back" id="vsBackToBrandBtn">
                        <i class="fa fa-th-large" aria-hidden="true"></i> Podium Lain
                    </button>
                </div>
            </div>
        </div>
    </aside>

    {{-- Station Info Singkat (Cara Beli, Tentang, Kontak) untuk kompatibilitas menu header --}}
    <aside class="vs-station-panel" id="vsStationCaraBeli" aria-label="Panduan Cara Beli">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">PANDUAN</span>
                <h3>Cara Beli di SIMORA</h3>
            </div>
            <button type="button" class="vs-station-close" data-close-station><i class="fa fa-times"></i></button>
        </div>
        <div class="vs-steps-list">
            <div class="vs-step-row"><span class="vs-step-num">01</span><div><strong>Pilih Merk &amp; Unit</strong><p>Buka tirai merk atau gunakan menu merk untuk melihat unit yang tersedia.</p></div></div>
            <div class="vs-step-row"><span class="vs-step-num">02</span><div><strong>Inspeksi &amp; Cek Detail</strong><p>Periksa foto, spesifikasi, tahun, kilometer, lokasi, dan harga.</p></div></div>
            <div class="vs-step-row"><span class="vs-step-num">03</span><div><strong>Hubungi / Pesan</strong><p>Login untuk transaksi atau jadwalkan cek motor langsung sebelum bayar.</p></div></div>
        </div>
        <div class="vs-station-foot">
            <a href="{{ route('cara-beli') }}" class="vs-station-link-btn">Buka Halaman Cara Beli <i class="fa fa-arrow-right"></i></a>
        </div>
    </aside>

    <aside class="vs-station-panel" id="vsStationTentangKami" aria-label="Tentang SIMORA">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">PROFIL</span>
                <h3>Tentang SIMORA</h3>
            </div>
            <button type="button" class="vs-station-close" data-close-station><i class="fa fa-times"></i></button>
        </div>
        <p class="vs-about-lead"><strong>SIMORA</strong> adalah marketplace dan virtual showroom motor bekas yang menampilkan unit dari pengguna dan showroom secara transparan.</p>
        <div class="vs-about-stats-grid">
            <div class="vs-about-stat"><strong>{{ $motorTersedia ?? 0 }}</strong><span>Tersedia</span></div>
            <div class="vs-about-stat"><strong>{{ $motorTerjual ?? 0 }}</strong><span>Terjual</span></div>
            <div class="vs-about-stat"><strong>{{ $pelangganTerdaftar ?? 0 }}</strong><span>Pengguna</span></div>
        </div>
        <div class="vs-station-foot">
            <a href="{{ route('about') }}" class="vs-station-link-btn">Baca Profil Lengkap <i class="fa fa-arrow-right"></i></a>
        </div>
    </aside>

    <aside class="vs-station-panel" id="vsStationKontak" aria-label="Kontak SIMORA">
        <div class="vs-station-head">
            <div>
                <span class="vs-station-tag">KONTAK &amp; LOKASI</span>
                <h3>Hubungi SIMORA</h3>
            </div>
            <button type="button" class="vs-station-close" data-close-station><i class="fa fa-times"></i></button>
        </div>
        <div class="vs-contact-address">
            <i class="fa fa-map-marker"></i>
            <span>Jl. Klp. 3 No.22, RT.7, Lenteng Agung, Kec. Jagakarsa, Jakarta Selatan 12620</span>
        </div>
        <div class="vs-station-foot">
            <a href="{{ route('lokasi') }}" class="vs-station-link-btn">Buka Halaman Kontak <i class="fa fa-arrow-right"></i></a>
        </div>
    </aside>

    {{-- Bottom HUD: Petunjuk Kontrol Navigasi Ringkas --}}
    <div class="vs-hud-bottom vs-v2-bottom">
        <div class="vs-nav-hints" aria-label="Petunjuk kontrol navigasi 3D">
            <span><i class="fa fa-hand-pointer-o" aria-hidden="true"></i> Klik tirai / motor</span>
            <span><i class="fa fa-arrows" aria-hidden="true"></i> Geser untuk putar kamera</span>
            <span><i class="fa fa-search-plus" aria-hidden="true"></i> Scroll untuk zoom</span>
            <button type="button" class="vs-reset-cam-btn" id="vsResetCamBtn" title="Reset sudut kamera">
                <i class="fa fa-refresh" aria-hidden="true"></i> Reset Kamera
            </button>
        </div>
    </div>
</section>

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="{{ asset('frontend/js/DRACOLoader.js') }}"></script>
    <script src="{{ asset('frontend/js/GLTFLoader.js') }}"></script>
    <script src="{{ asset('frontend/js/virtual-showroom-3d.js') }}?v={{ filemtime(public_path('frontend/js/virtual-showroom-3d.js')) }}"></script>
@endpush
