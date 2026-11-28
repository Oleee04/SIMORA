@extends('v_layouts.app')

@section('content')
@php
    $spotlightSpk = $topSpk[0] ?? null;
    $spotlightUnit = $spotlightSpk ? ($produkSpkMap[$spotlightSpk['id_produk']] ?? null) : null;
@endphp

<div class="mp-home">

    {{-- HERO MARKETPLACE SPLIT — MAXIMALISM + NEUMORPHISM --}}
    <section class="mp-hero">
        <div class="mp-hero-grid">
            <div>
                <span class="mp-hero-pill">
                    <i class="fa fa-shield"></i> Marketplace Multi-Showroom &amp; Escrow Midtrans
                </span>
                <h1 class="mp-hero-title">
                    Temukan Motor Bekas <span>Terverifikasi</span> dari Banyak Showroom
                </h1>
                <p class="mp-hero-sub">
                    Bandingkan unit asli, cek rekomendasi SPK TOPSIS, jadwalkan Janji Cek langsung di showroom, dan bayar aman non-tunai lewat SIMORA (dana ditahan hingga unit diterima).
                </p>

                <form action="{{ route('produk.all') }}" method="GET" class="mp-search-bar">
                    <input type="text" name="q" class="mp-search-input" placeholder="Cari merk, model, atau warna (NMAX, R15, Scoopy)...">
                    <select name="merk" class="mp-search-input">
                        <option value="">Semua Merk</option>
                        @foreach ($merks as $m)
                            <option value="{{ $m->nama }}">{{ $m->nama }} ({{ $m->unit_tayang }})</option>
                        @endforeach
                    </select>
                    <select name="harga_max" class="mp-search-input">
                        <option value="">Semua Budget</option>
                        <option value="15000000">Maks Rp 15 Juta</option>
                        <option value="25000000">Maks Rp 25 Juta</option>
                        <option value="40000000">Maks Rp 40 Juta</option>
                        <option value="75000000">Maks Rp 75 Juta</option>
                    </select>
                    <button type="submit" class="mp-search-btn">
                        <i class="fa fa-search"></i> Cari Motor
                    </button>
                </form>

                <div class="mp-hero-stats">
                    <div class="mp-hero-stat">
                        <span class="mp-hero-stat-icon"><i class="fa fa-motorcycle"></i></span>
                        <div>
                            <strong>{{ number_format($motorTersedia, 0, ',', '.') }}</strong>
                            <span>Unit Tayang</span>
                        </div>
                    </div>
                    <div class="mp-hero-stat">
                        <span class="mp-hero-stat-icon"><i class="fa fa-check-circle"></i></span>
                        <div>
                            <strong>{{ number_format($totalShowroom, 0, ',', '.') }}</strong>
                            <span>Showroom Resmi</span>
                        </div>
                    </div>
                    <div class="mp-hero-stat">
                        <span class="mp-hero-stat-icon"><i class="fa fa-users"></i></span>
                        <div>
                            <strong>{{ number_format($pelangganTerdaftar, 0, ',', '.') }}</strong>
                            <span>Pembeli</span>
                        </div>
                    </div>
                    <div class="mp-hero-stat">
                        <span class="mp-hero-stat-icon"><i class="fa fa-lock"></i></span>
                        <div>
                            <strong>{{ number_format($transaksiSelesai, 0, ',', '.') }}</strong>
                            <span>Transaksi</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT SPOTLIGHT CARD: #1 REKOMENDASI SPK TOPSIS --}}
            @if ($spotlightUnit)
                <a href="{{ route('produk.detail', $spotlightUnit->id_produk) }}" class="mp-hero-spotlight">
                    <div class="mp-spotlight-top">
                        <span class="mp-badge mp-badge--red"><i class="fa fa-trophy"></i> #1 SPK TOPSIS</span>
                        <span class="mp-badge mp-badge--black">Skor {{ number_format($spotlightSpk['nilai_preferensi'], 4) }}</span>
                    </div>
                    <div class="mp-spotlight-img">
                        <img src="{{ $spotlightUnit->foto ? asset('storage/img-produk/' . $spotlightUnit->foto) : asset('image/no-image.png') }}"
                             onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                             alt="{{ $spotlightUnit->nama_motor }}">
                    </div>
                    <div style="font-size:11.5px;font-weight:800;color:#dc2626;text-transform:uppercase;">
                        {{ $spotlightUnit->merk }} • {{ $spotlightUnit->warna ?? 'Standar' }}
                    </div>
                    <h3 class="mp-spotlight-name">{{ $spotlightUnit->nama_motor }}</h3>
                    <div class="mp-spotlight-price">Rp {{ number_format($spotlightUnit->harga, 0, ',', '.') }}</div>
                    <div class="mp-spotlight-meta">
                        <span>{{ $spotlightUnit->tahun }} • {{ $spotlightUnit->kapasitas_mesin }} CC • {{ number_format($spotlightUnit->km, 0, ',', '.') }} KM</span>
                        <span style="color:#111;font-weight:900;">Detail &rarr;</span>
                    </div>
                </a>
            @endif
        </div>
    </section>

    {{-- JELAJAH MERK (NEUMORPHIC TILES — DATA RIIL) --}}
    <section class="mp-section">
        <div class="mp-section-head">
            <div>
                <span class="mp-section-tag">MERK MOTOR</span>
                <h2 class="mp-section-title">Jelajah Berdasarkan <span>Merk</span></h2>
            </div>
            <a href="{{ route('produk.all') }}" class="mp-btn-outline">
                Lihat Semua Katalog <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        <div class="mp-brand-grid">
            @foreach ($merks as $m)
                <a href="{{ route('produk.all', ['merk' => $m->nama]) }}" class="mp-brand-card {{ $m->unit_tayang === 0 ? 'mp-brand-card--empty' : '' }}">
                    <span class="mp-brand-mono">{{ strtoupper(substr($m->nama, 0, 1)) }}</span>
                    <div>
                        <strong>{{ $m->nama }}</strong>
                        <span>{{ $m->unit_tayang }} unit tayang</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- REKOMENDASI SPK TOPSIS --}}
    @if (count($topSpk) > 0)
    <section class="mp-section">
        <div class="mp-section-head">
            <div>
                <span class="mp-section-tag mp-section-tag--red">SPK TOPSIS</span>
                <h2 class="mp-section-title">Top 3 Rekomendasi <span>Terbaik Hari Ini</span></h2>
            </div>
            <a href="{{ route('spk.rekomendasi') }}" class="mp-btn-outline">
                Lihat Semua Ranking SPK <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        {{-- Pintasan Rekomendasi TOPSIS Berdasarkan Kebutuhan --}}
        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
            @foreach ([
                'ojol' => ['Ojek Online', 'fa-motorcycle'],
                'harian' => ['Harian Kuliah/Kerja', 'fa-briefcase'],
                'lifestyle' => ['Lifestyle', 'fa-star'],
                'touring' => ['Touring', 'fa-road'],
                'keluarga' => ['Keluarga', 'fa-users'],
            ] as $kKode => [$kLabel, $kIkon])
                <a href="{{ route('spk.rekomendasi', ['kebutuhan' => $kKode]) }}" class="mp-btn-outline" style="padding:7px 14px;font-size:12.5px;border-radius:999px;">
                    <i class="fa {{ $kIkon }}" style="color:#dc2626;"></i> {{ $kLabel }}
                </a>
            @endforeach
        </div>

        <div class="mp-product-grid" style="grid-template-columns:repeat(auto-fit,minmax(290px,1fr));">
            @foreach ($topSpk as $spk)
                @php $unit = $produkSpkMap[$spk['id_produk']] ?? null; @endphp
                @if ($unit)
                    <a href="{{ route('produk.detail', $unit->id_produk) }}" class="mp-card">
                        <div class="mp-card-media">
                            <div class="mp-card-badges">
                                <span class="mp-badge mp-badge--red">SPK #{{ $spk['ranking'] }}</span>
                                <span class="mp-badge mp-badge--black">Skor V: {{ number_format($spk['nilai_preferensi'], 4) }}</span>
                            </div>
                            <img src="{{ $unit->foto ? asset('storage/img-produk/' . $unit->foto) : asset('image/no-image.png') }}"
                                 onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                 alt="{{ $unit->nama_motor }}">
                        </div>
                        <div class="mp-card-body">
                            <div style="font-size:11.5px;font-weight:800;color:#dc2626;margin-bottom:3px;text-transform:uppercase;">
                                {{ $unit->merk }} • {{ $unit->warna ?? 'Standar' }}
                            </div>
                            <h3 class="mp-card-title">{{ $unit->nama_motor }}</h3>
                            <div class="mp-card-price">Rp {{ number_format($unit->harga, 0, ',', '.') }}</div>
                            <div class="mp-card-specs">
                                <span class="mp-spec-pill">{{ $unit->tahun }}</span>
                                <span class="mp-spec-pill">{{ $unit->kapasitas_mesin }} CC</span>
                                <span class="mp-spec-pill">{{ number_format($unit->km, 0, ',', '.') }} KM</span>
                                <span class="mp-spec-pill">{{ $unit->transmisi ?? 'Otomatis' }}</span>
                            </div>
                            <div class="mp-card-seller">
                                <span><i class="fa fa-check-circle" style="color:#16a34a;"></i> {{ $unit->nama_penjual ?: optional($unit->user)->nama }}</span>
                                <span><i class="fa fa-map-marker" style="color:#dc2626;"></i> {{ $unit->kota_penjual ?: 'Indonesia' }}</span>
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach
        </div>
    </section>
    @endif

    {{-- GRID PRODUK MARKETPLACE --}}
    <section class="mp-section">
        <div class="mp-section-head">
            <div>
                <span class="mp-section-tag">UNIT TERBARU</span>
                <h2 class="mp-section-title">Pilihan Motor <span>Bekas Siap Pakai</span></h2>
            </div>
            <a href="{{ route('produk.all') }}" class="mp-btn-outline">
                Filter Lengkap <i class="fa fa-sliders"></i>
            </a>
        </div>

        @if ($produk->count() > 0)
            <div class="mp-product-grid">
                @foreach ($produk as $row)
                    <a href="{{ route('produk.detail', $row->id_produk) }}" class="mp-card">
                        <div class="mp-card-media">
                            <div class="mp-card-badges">
                                <span class="mp-badge mp-badge--black">{{ $row->merk ?? '-' }}</span>
                                @if ($row->warna)
                                    <span class="mp-badge mp-badge--white">
                                        <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:{{ $row->warna_hex ?? '#111' }};border:1px solid #111;margin-right:4px;"></span>{{ $row->warna }}
                                    </span>
                                @endif
                            </div>
                            <img src="{{ $row->foto ? asset('storage/img-produk/' . $row->foto) : asset('image/no-image.png') }}"
                                 onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                                 alt="{{ $row->nama_motor }}">
                        </div>
                        <div class="mp-card-body">
                            <h3 class="mp-card-title">{{ $row->nama_motor }}</h3>
                            <div class="mp-card-price">Rp {{ number_format($row->harga, 0, ',', '.') }}</div>
                            <div class="mp-card-specs">
                                <span class="mp-spec-pill">{{ $row->tahun }}</span>
                                <span class="mp-spec-pill">{{ $row->transmisi ?? 'Otomatis' }}</span>
                                <span class="mp-spec-pill">{{ $row->kapasitas_mesin }} CC</span>
                                <span class="mp-spec-pill">{{ number_format($row->km, 0, ',', '.') }} KM</span>
                            </div>
                            <div class="mp-card-seller">
                                <span>
                                    @if (optional($row->user)->is_verified)
                                        <i class="fa fa-check-circle" style="color:#16a34a;"></i>
                                    @endif
                                    {{ $row->nama_penjual ?: optional($row->user)->nama }}
                                </span>
                                <span><i class="fa fa-map-marker" style="color:#dc2626;"></i> {{ $row->kota_penjual ?: 'Indonesia' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div style="margin-top:28px;display:flex;justify-content:center;">
                {{ $produk->links() }}
            </div>
        @else
            <div style="background:#fff;border:2px solid #111;border-radius:18px;padding:32px;text-align:center;">
                <strong>Belum ada unit motor yang tayang saat ini.</strong>
            </div>
        @endif
    </section>

    {{-- SHOWROOM TERVERIFIKASI --}}
    @if ($showrooms->count() > 0)
    <section class="mp-section">
        <div class="mp-section-head">
            <div>
                <span class="mp-section-tag">MITRA RESMI</span>
                <h2 class="mp-section-title">Showroom <span>Terverifikasi</span></h2>
            </div>
        </div>
        <div class="mp-brand-grid" style="grid-template-columns:repeat(auto-fill,minmax(260px,1fr));">
            @foreach ($showrooms as $sh)
                <a href="{{ route('penjual.profil', $sh->id_user) }}" class="mp-brand-card">
                    <span class="mp-brand-mono" style="background:#dc2626;box-shadow:3px 3px 0 #111111;">
                        <i class="fa fa-shield"></i>
                    </span>
                    <div>
                        <strong><i class="fa fa-check-circle" style="color:#16a34a;"></i> {{ optional($sh->showroomProfile)->nama_showroom ?? $sh->nama }}</strong>
                        <span style="color:#4b5563;">{{ optional($sh->showroomProfile)->kota ?? 'Indonesia' }} &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
