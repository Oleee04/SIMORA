@php
    $introBikeUrl = asset('image/hero-bike-popout.png');
    $introAudioFile = public_path('frontend/audio/motor-intro.mp3');
    $introAudioUrl = asset('frontend/audio/motor-intro.mp3') . '?v=' . (file_exists($introAudioFile) ? filemtime($introAudioFile) : 1);
@endphp

<div class="simora-intro" id="simoraIntro" role="dialog" aria-modal="true" aria-label="Intro SIMORA"
     data-bike-src="{{ $introBikeUrl }}"
     data-audio-src="{{ $introAudioUrl }}"
     style="--intro-bike-mask: url('{{ $introBikeUrl }}');">
    <script>
        (function() {
            try {
                var force = window.location.search.indexOf('intro=1') !== -1;
                if (!force && sessionStorage.getItem('simora_intro_seen') === '1') {
                    var el = document.getElementById('simoraIntro');
                    if (el) {
                        el.classList.add('is-hidden');
                        el.setAttribute('aria-hidden', 'true');
                    }
                }
            } catch (e) {}
        })();
    </script>

    <div class="simora-intro-controls">
        <button type="button" class="simora-intro-sound" id="simoraIntroSound" aria-label="Nyalakan atau matikan suara motor" aria-pressed="true">
            <i class="fa fa-volume-up" aria-hidden="true"></i>
            <span class="simora-intro-sound-label">Suara Motor</span>
        </button>

        <button type="button" class="simora-intro-skip" id="simoraIntroSkip" aria-label="Lewati intro">
            Lewati <i class="fa fa-angle-right" aria-hidden="true"></i>
        </button>
    </div>

    <div class="simora-intro-aura" aria-hidden="true"></div>
    <div class="simora-intro-floor" aria-hidden="true"></div>

    <div class="simora-intro-stage">
        <div class="simora-intro-bike-wrap">
            <img src="{{ $introBikeUrl }}" alt="Motor Sport SIMORA" class="simora-intro-bike-img" width="888" height="767" decoding="async">
            <div class="simora-intro-sweep" aria-hidden="true"></div>
            <div class="simora-intro-headlight" aria-hidden="true"></div>
        </div>

        <div class="simora-intro-shadow" aria-hidden="true"></div>

        <div class="simora-intro-reflection-wrap" aria-hidden="true">
            <img src="{{ $introBikeUrl }}" alt="" class="simora-intro-reflection-img" width="888" height="767">
        </div>

        <div class="simora-intro-brand">
            <h1 class="simora-intro-title">SIMO<span>RA</span></h1>
            <div class="simora-intro-divider" aria-hidden="true"></div>
            <p class="simora-intro-tagline">PERFORMA TERBAIK &bull; HARGA TERJANGKAU</p>
        </div>
    </div>
</div>
