@php
    $heroStats = array_values(array_filter([
        [
            'value' => (int) ($motorTersedia ?? 0),
            'suffix' => 'Unit',
            'label' => 'Motor Tersedia',
            'icon' => 'fa-motorcycle',
            'accent' => 'red',
        ],
        [
            'value' => (int) ($pelangganTerdaftar ?? 0),
            'suffix' => 'Pengguna',
            'label' => 'Terdaftar di SIMORA',
            'icon' => 'fa-users',
            'accent' => 'dark',
        ],
        [
            'value' => (int) ($motorTerjual ?? 0),
            'suffix' => 'Unit',
            'label' => 'Sudah Terjual',
            'icon' => 'fa-shopping-bag',
            'accent' => 'red',
        ],
        [
            'value' => (int) ($transaksiSelesai ?? 0),
            'suffix' => 'Transaksi',
            'label' => 'Tercatat Selesai',
            'icon' => 'fa-check-circle',
            'accent' => 'dark',
        ],
    ], fn ($item) => $item['value'] > 0));
    $statCount = count($heroStats);
@endphp

<section class="simple-hero" aria-label="Selamat datang di SIMORA">
    <div class="container">
        <div class="simple-hero-box {{ $statCount === 0 ? 'simple-hero-box--single' : '' }}">
            {{-- Dekorasi Maximalism ringan (CSS/SVG) di lapisan latar, tidak menutupi teks/tombol --}}
            <div class="simple-hero-stripe" aria-hidden="true"></div>
            <div class="simple-hero-watermark" aria-hidden="true">MOTOR BEKAS</div>
            <svg class="simple-hero-geo" viewBox="0 0 220 220" fill="none" aria-hidden="true">
                <rect x="132" y="14" width="74" height="74" rx="18" fill="#DC2626" fill-opacity="0.14"/>
                <rect x="158" y="42" width="48" height="48" rx="12" fill="#111827" fill-opacity="0.10"/>
                <circle cx="118" cy="108" r="24" stroke="#DC2626" stroke-opacity="0.22" stroke-width="5"/>
                <path d="M24 196 L88 196 L108 176 L44 176 Z" fill="#111827" fill-opacity="0.09"/>
                <path d="M74 196 L116 196 L136 176 L94 176 Z" fill="#DC2626" fill-opacity="0.16"/>
            </svg>

            <div class="simple-hero-content">
                <div class="simple-hero-stickers">
                    <span class="simple-sticker simple-sticker--dark">
                        <i class="fa fa-bolt" aria-hidden="true"></i> SHOWROOM &amp; MARKETPLACE
                    </span>
                    <span class="simple-sticker simple-sticker--red">
                        <i class="fa fa-shield" aria-hidden="true"></i> REVIEW ADMIN
                    </span>
                </div>

                <h1 class="simple-hero-title">
                    JUAL BELI MOTOR BEKAS
                    <span class="simple-hero-highlight">LEBIH MUDAH.</span>
                </h1>

                <p class="simple-hero-desc">
                    Temukan motor bekas pilihan dari showroom maupun penjual terverifikasi dengan harga, tahun, dan kilometer yang transparan.
                </p>

                <div class="simple-hero-actions">
                    <a href="{{ route('produk.all') }}" class="simple-btn simple-btn-primary">
                        <i class="fa fa-motorcycle" aria-hidden="true"></i> Lihat Semua Motor
                    </a>
                    <a href="{{ route('cara-beli') }}" class="simple-btn simple-btn-outline">
                        <i class="fa fa-book" aria-hidden="true"></i> Cara Beli
                    </a>
                </div>
            </div>

            @if ($statCount > 0)
                <div class="simple-hero-summary" data-stat-count="{{ $statCount }}" aria-label="Ringkasan Data SIMORA">
                    @foreach ($heroStats as $stat)
                        <div class="simple-summary-item simple-summary-item--{{ $stat['accent'] }}">
                            <span class="simple-summary-icon" aria-hidden="true">
                                <i class="fa {{ $stat['icon'] }}"></i>
                            </span>
                            <div class="simple-summary-body">
                                <strong>{{ number_format($stat['value'], 0, ',', '.') }} {{ $stat['suffix'] }}</strong>
                                <span>{{ $stat['label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
