@extends('v_layouts.app')

@section('content')
<div class="mp-home">

    {{-- HERO MARKETPLACE + PENCARIAN LANGSUNG --}}
    <section class="mp-hero">
        <span class="mp-hero-pill">
            <i class="fa fa-shield"></i> Marketplace Motor Bekas Multi-Showroom &amp; Escrow Midtrans
        </span>
        <h1 class="mp-hero-title">
            Temukan Motor Bekas <span>Terverifikasi</span> dari Banyak Showroom
        </h1>
        <p class="mp-hero-sub">
            Bandingkan unit asli, cek rekomendasi SPK TOPSIS, jadwalkan Janji Cek langsung di showroom, dan bayar aman non-tunai lewat SIMORA (dana ditahan hingga unit diterima).
        </p>

        <form action="{{ route('produk.all') }}" method="GET" class="mp-search-bar">
            <input type="text" name="q" class="mp-search-input" placeholder="Cari merk, model, atau warna (misal: NMAX, R15, Scoopy)...">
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
                <i class="fa fa-motorcycle" style="color:#ff2e38;font-size:20px;"></i>
                <div>
                    <strong>{{ number_format($motorTersedia, 0, ',', '.') }}</strong>
                    <span>Unit Tayang Siap Cek</span>
                </div>
            </div>
            <div class="mp-hero-stat">
                <i class="fa fa-check-circle" style="color:#ff2e38;font-size:20px;"></i>
                <div>
                    <strong>{{ number_format($totalShowroom, 0, ',', '.') }}</strong>
                    <span>Showroom Terverifikasi</span>
                </div>
            </div>
            <div class="mp-hero-stat">
                <i class="fa fa-users" style="color:#ff2e38;font-size:20px;"></i>
                <div>
                    <strong>{{ number_format($pelangganTerdaftar, 0, ',', '.') }}</strong>
                    <span>Pembeli Terdaftar</span>
                </div>
            </div>
            <div class="mp-hero-stat">
                <i class="fa fa-lock" style="color:#ff2e38;font-size:20px;"></i>
                <div>
                    <strong>{{ number_format($transaksiSelesai, 0, ',', '.') }}</strong>
                    <span>Transaksi Tercatat</span>
                </div>
            </div>
        </div>
    </section>

    {{-- JELAJAH MERK (DATA RIIL) --}}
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
                <a href="{{ route('produk.all', ['merk' => $m->nama]) }}" class="mp-brand-card">
                    <strong>{{ $m->nama }}</strong>
                    <span>{{ $m->unit_tayang }} unit tayang</span>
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

        <div class="mp-product-grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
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
                            <h3 class="mp-card-title">{{ $unit->nama_motor }}</h3>
                            <div class="mp-card-price">Rp {{ number_format($unit->harga, 0, ',', '.') }}</div>
                            <div class="mp-card-specs">
                                <span class="mp-spec-pill">{{ $unit->tahun }}</span>
                                <span class="mp-spec-pill">{{ $unit->kapasitas_mesin }} CC</span>
                                <span class="mp-spec-pill">{{ number_format($unit->km, 0, ',', '.') }} KM</span>
                                <span class="mp-spec-pill">{{ $unit->warna ?? 'Standar' }}</span>
                            </div>
                            <div class="mp-card-seller">
                                <span><i class="fa fa-check-circle" style="color:#16a34a;"></i> {{ $unit->nama_penjual ?: optional($unit->user)->nama }}</span>
                                <span>{{ $unit->kota_penjual ?: 'Indonesia' }}</span>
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
                                    <span class="mp-badge mp-badge--white">{{ $row->warna }}</span>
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
                                <span><i class="fa fa-map-marker"></i> {{ $row->kota_penjual ?: 'Indonesia' }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div style="margin-top:26px;display:flex;justify-content:center;">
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
        <div class="mp-brand-grid" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr));">
            @foreach ($showrooms as $sh)
                <a href="{{ route('penjual.profil', $sh->id_user) }}" class="mp-brand-card">
                    <strong><i class="fa fa-check-circle" style="color:#16a34a;"></i> {{ optional($sh->showroomProfile)->nama_showroom ?? $sh->nama }}</strong>
                    <span style="color:#4b5563;">{{ optional($sh->showroomProfile)->kota ?? 'Indonesia' }}</span>
                </a>
            @endforeach
        </div>
    </section>
    @endif

</div>
@endsection
