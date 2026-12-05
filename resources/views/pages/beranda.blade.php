@extends('layouts.app')

@section('content')
<div class="mp-home">

    {{-- 1. CINEMATIC DARK AUTOMOTIVE HERO (3D POP-OUT MOTORCYCLE) --}}
    <section class="auto-hero">
        <div class="auto-hero-bg-wrap">
            <div class="auto-hero-bg" style="background-image: url('{{ asset('image/hero-simora-dark.jpg') }}');"></div>
            <div class="auto-hero-scrim"></div>
        </div>
        <div class="auto-hero-content">
            <span class="auto-hero-eyebrow">MARKETPLACE MOTOR BEKAS MULTI-SHOWROOM</span>
            <h1 class="auto-hero-title">
                PERFORMA TERBAIK
                <span>HARGA TERJANGKAU</span>
            </h1>
            <p class="auto-hero-sub">
                {{ number_format($motorTersedia, 0, ',', '.') }} unit terverifikasi dari {{ number_format($totalShowroom, 0, ',', '.') }} showroom resmi. Bayar via Midtrans untuk perlindungan escrow, atau bayar langsung saat mengambil unit di showroom.
            </p>
            <div class="auto-hero-actions">
                <a href="{{ route('produk.all') }}" class="auto-btn-red">
                    Lihat Katalog <i class="fa fa-arrow-right"></i>
                </a>
                <a href="{{ route('spk.rekomendasi') }}" class="auto-btn-ghost">
                    Rekomendasi SPK
                </a>
            </div>
        </div>
        <img src="{{ asset('image/hero-bike-popout.png') }}" alt="Motor Sport SIMORA" class="auto-hero-bike">
    </section>

    {{-- 2. REKOMENDASI KEBUTUHAN (TEPAT DI BAWAH BANNER HERO) --}}
    @if (!empty($needCards))
        @include('katalog.partials.kebutuhan-cards', ['needCards' => $needCards, 'kebutuhanAktif' => ''])
    @endif

    {{-- 4. FEATURED INVENTORY (4-KOLOM DARK SLEEK CARDS) --}}
    <section class="mp-section">
        <div class="mp-section-head">
            <h2 class="mp-section-title">Pilihan <span>Motor Bekas</span></h2>
            <a href="{{ route('produk.all') }}" class="auto-view-all">
                Lihat Semua Motor <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        @if ($produk->count() > 0)
            <div class="mp-product-grid">
                @foreach ($produk->take(8) as $row)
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
                            <div class="mp-card-toprow">
                                <div style="min-width:0;">
                                    <h3 class="mp-card-title">{{ $row->nama_motor }}</h3>
                                    <div class="mp-card-price">Rp {{ number_format($row->harga, 0, ',', '.') }}</div>
                                </div>
                                <span class="mp-card-arrow"><i class="fa fa-angle-right"></i></span>
                            </div>
                            <div class="mp-card-specs-line">
                                <span>{{ $row->tahun }}</span>
                                <span class="sep">|</span>
                                <span>{{ $row->kapasitas_mesin }} CC</span>
                                <span class="sep">|</span>
                                <span>{{ number_format($row->km, 0, ',', '.') }} KM</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 5. DUA KARTU LAYANAN UNGGULAN (GAYA REFERENSI) --}}
    <section class="mp-section">
        <div class="auto-feature-grid">
            <a href="{{ route('cara-beli') }}" class="auto-feature-card">
                <div class="auto-feature-left">
                    <span class="auto-feature-icon"><i class="fa fa-shield"></i></span>
                    <div>
                        <h3>Pembayaran Aman (Escrow)</h3>
                        <p>Dana ditahan aman oleh SIMORA hingga Anda memeriksa unit dan mengonfirmasi serah terima.</p>
                    </div>
                </div>
                <span class="mp-card-arrow"><i class="fa fa-angle-right"></i></span>
            </a>

            <a href="{{ route('spk.rekomendasi') }}" class="auto-feature-card">
                <div class="auto-feature-left">
                    <span class="auto-feature-icon"><i class="fa fa-sliders"></i></span>
                    <div>
                        <h3>Rekomendasi Sesuai Kebutuhan</h3>
                        <p>Temukan motor bekas paling tepat untuk Ojek Online, Harian, Lifestyle, Touring, atau Keluarga.</p>
                    </div>
                </div>
                <span class="mp-card-arrow"><i class="fa fa-angle-right"></i></span>
            </a>
        </div>
    </section>

</div>
@endsection
