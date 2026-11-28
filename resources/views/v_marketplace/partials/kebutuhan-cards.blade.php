@php
    $activeCode = $kebutuhanAktif ?? '';
    $trackId = 'spkDestTrack_' . uniqid();
@endphp
<section class="spk-dest-box" aria-label="Rekomendasi Motor Berdasarkan Kebutuhan">
    <div class="spk-dest-left">
        <span class="spk-dest-eyebrow">SPK TOPSIS</span>
        <h2 class="spk-dest-heading">
            Rekomendasi <span>Kebutuhan</span>
        </h2>
        <p class="spk-dest-sub">Pilih kebutuhan Anda, hitung otomatis dengan TOPSIS.</p>
        <div class="spk-dest-arrows">
            <button type="button" class="spk-arrow-btn" aria-label="Geser kiri"
                onclick="document.getElementById('{{ $trackId }}').scrollBy({left: -240, behavior: 'smooth'})">
                <i class="fa fa-angle-left"></i>
            </button>
            <button type="button" class="spk-arrow-btn spk-arrow-btn--dark" aria-label="Geser kanan"
                onclick="document.getElementById('{{ $trackId }}').scrollBy({left: 240, behavior: 'smooth'})">
                <i class="fa fa-angle-right"></i>
            </button>
        </div>
    </div>

    <div class="spk-dest-track" id="{{ $trackId }}">
        @foreach ($needCards as $nc)
            <a href="{{ $nc['url'] }}"
               class="spk-dest-card {{ $activeCode === $nc['kode'] ? 'active' : '' }}"
               style="background: {{ $nc['bg'] }};">
                <img src="{{ $nc['foto'] }}"
                     onerror="this.onerror=null;this.src='{{ asset('image/no-image.png') }}';"
                     alt="{{ $nc['label'] }}"
                     class="spk-dest-card-img">
                <div class="spk-dest-card-overlay"></div>
                <span class="spk-dest-card-score">V {{ $nc['skor'] }}</span>
                <div class="spk-dest-card-foot">
                    <div>
                        <h3 class="spk-dest-card-title">{{ $nc['label'] }}</h3>
                        <div class="spk-dest-card-sub">{{ $nc['sub'] }}</div>
                    </div>
                    <span class="spk-dest-card-go"><i class="fa fa-arrow-right"></i></span>
                </div>
            </a>
        @endforeach
    </div>
</section>
