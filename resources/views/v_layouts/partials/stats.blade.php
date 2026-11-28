@php
    $stripStats = array_values(array_filter([
        [
            'value' => (int) ($motorTersedia ?? 0),
            'label' => 'Motor Tersedia',
            'icon' => 'fa-check-circle',
            'accent' => 'red',
        ],
        [
            'value' => (int) ($pelangganTerdaftar ?? 0),
            'label' => 'Pengguna Terdaftar',
            'icon' => 'fa-users',
            'accent' => 'dark',
        ],
        [
            'value' => (int) ($motorTerjual ?? 0),
            'label' => 'Motor Terjual',
            'icon' => 'fa-motorcycle',
            'accent' => 'red',
        ],
        [
            'value' => (int) ($transaksiSelesai ?? 0),
            'label' => 'Transaksi Selesai',
            'icon' => 'fa-lock',
            'accent' => 'dark',
        ],
    ], fn ($item) => $item['value'] > 0));
@endphp

@if (count($stripStats) > 0)
<section class="stats-section">
    <div class="container">
        <div class="stats-strip">
            <div class="stats-strip-inner">

                <div class="stats-intro">
                    <div class="stats-label">Data Realtime</div>
                    <h2 class="stats-title">
                        Ringkasan <span>SIMORA</span>
                    </h2>
                </div>

                @foreach ($stripStats as $item)
                    <div class="stats-item stats-item--{{ $item['accent'] }}">
                        <div class="stats-icon" aria-hidden="true">
                            <i class="fa {{ $item['icon'] }}"></i>
                        </div>
                        <div>
                            <h3 class="stats-number">{{ number_format($item['value'], 0, ',', '.') }}</h3>
                            <p class="stats-text">{{ $item['label'] }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</section>
@endif
