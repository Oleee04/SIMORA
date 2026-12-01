/**
 * SIMORA — Cinematic Splash Intro Controller
 * - Runs once per browser session (sessionStorage)
 * - Supports ?intro=1 query param for easy preview/testing
 * - Preloads the motorcycle PNG before starting animations; skips cleanly on error
 * - Respects prefers-reduced-motion
 * - Supports "Lewati" button & Escape key
 */
(function () {
    'use strict';

    var SESSION_KEY = 'simora_intro_seen';
    var MUTE_KEY = 'simora_intro_muted';
    var TOTAL_DURATION_MS = 9350;       // Fade-out begins at ~9.35s (total ~10.0s with fade)
    var REDUCED_DURATION_MS = 2400;     // Short static display when reduce-motion is enabled
    var LOAD_TIMEOUT_MS = 4500;         // Failsafe if image stalls

    var overlay = document.getElementById('simoraIntro');
    if (!overlay) return;

    var forcePreview = false;
    try {
        forcePreview = new URLSearchParams(window.location.search).get('intro') === '1';
    } catch (e) {}

    // Already shown in this session? Hide immediately
    try {
        if (!forcePreview && sessionStorage.getItem(SESSION_KEY) === '1') {
            overlay.classList.add('is-hidden');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('simora-intro-lock');
            return;
        }
    } catch (e) {}

    var skipBtn = document.getElementById('simoraIntroSkip');
    var soundBtn = document.getElementById('simoraIntroSound');
    var imgSrc = overlay.getAttribute('data-bike-src');
    var audioSrc = overlay.getAttribute('data-audio-src');
    var finished = false;
    var exitTimer = null;
    var loadTimer = null;

    var BASE_VOLUME = 0.65;
    var introAudio = null;
    var fadeTimer = null;
    var needsUnlock = false;
    var isMuted = false;

    try {
        isMuted = localStorage.getItem(MUTE_KEY) === '1';
    } catch (e) {}

    if (audioSrc && typeof Audio !== 'undefined') {
        try {
            introAudio = new Audio(audioSrc);
            introAudio.preload = 'auto';
            introAudio.volume = BASE_VOLUME;
        } catch (e) {
            introAudio = null;
        }
    }

    function updateSoundButton(unlockPrompt) {
        needsUnlock = !!unlockPrompt && !isMuted;
        if (!soundBtn) return;
        var icon = soundBtn.querySelector('i');
        var label = soundBtn.querySelector('.simora-intro-sound-label');

        soundBtn.classList.toggle('is-muted', isMuted);
        soundBtn.classList.toggle('needs-unlock', needsUnlock);
        soundBtn.setAttribute('aria-pressed', isMuted ? 'false' : 'true');

        if (icon) {
            icon.className = isMuted ? 'fa fa-volume-off' : 'fa fa-volume-up';
        }
        if (label) {
            if (isMuted) {
                label.textContent = 'Suara Mati';
            } else if (needsUnlock) {
                label.textContent = 'Nyalakan Suara';
            } else {
                label.textContent = 'Suara Motor';
            }
        }
    }

    function stopEngineSound(immediate) {
        if (fadeTimer) {
            clearInterval(fadeTimer);
            fadeTimer = null;
        }
        if (!introAudio) return;

        if (immediate || introAudio.paused) {
            try {
                introAudio.pause();
                introAudio.currentTime = 0;
            } catch (e) {}
            return;
        }

        var step = 0;
        var steps = 8;
        var startVol = introAudio.volume;
        fadeTimer = setInterval(function () {
            step++;
            if (!introAudio || step >= steps) {
                clearInterval(fadeTimer);
                fadeTimer = null;
                if (introAudio) {
                    try {
                        introAudio.pause();
                        introAudio.currentTime = 0;
                        introAudio.volume = BASE_VOLUME;
                    } catch (e) {}
                }
                return;
            }
            try {
                introAudio.volume = Math.max(0, startVol * (1 - step / steps));
            } catch (e) {}
        }, 40);
    }

    function playEngineSound() {
        if (!introAudio || finished || isMuted) return;
        if (fadeTimer) {
            clearInterval(fadeTimer);
            fadeTimer = null;
        }
        try {
            introAudio.volume = BASE_VOLUME;
            var playPromise = introAudio.play();
            if (playPromise && typeof playPromise.then === 'function') {
                playPromise.then(function () {
                    updateSoundButton(false);
                }).catch(function () {
                    // Browser memblokir autoplay sebelum ada interaksi pengguna
                    updateSoundButton(true);
                });
            } else {
                updateSoundButton(false);
            }
        } catch (e) {
            updateSoundButton(true);
        }
    }

    function unlockOrStartAudio() {
        if (finished || isMuted || !introAudio) return;
        if (introAudio.paused || needsUnlock) {
            playEngineSound();
        }
    }

    function markSeen() {
        try {
            sessionStorage.setItem(SESSION_KEY, '1');
        } catch (e) {}
    }

    function finishIntro(immediate) {
        if (finished) return;
        finished = true;

        if (exitTimer) clearTimeout(exitTimer);
        if (loadTimer) clearTimeout(loadTimer);

        stopEngineSound(immediate);
        markSeen();
        document.body.classList.remove('simora-intro-lock');
        overlay.setAttribute('aria-hidden', 'true');

        if (immediate) {
            overlay.classList.add('is-hidden');
            return;
        }

        overlay.classList.add('is-exiting');
        setTimeout(function () {
            overlay.classList.add('is-hidden');
        }, 680);
    }

    function startSequence() {
        if (finished) return;
        if (loadTimer) clearTimeout(loadTimer);

        var prefersReduced = window.matchMedia &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Trigger CSS timeline
        requestAnimationFrame(function () {
            overlay.classList.add('is-playing');
        });

        if (!prefersReduced && !isMuted) {
            playEngineSound();
        }

        var duration = prefersReduced ? REDUCED_DURATION_MS : TOTAL_DURATION_MS;
        exitTimer = setTimeout(function () {
            finishIntro(false);
        }, duration);
    }

    // Lock scroll while intro is active
    document.body.classList.add('simora-intro-lock');
    updateSoundButton(false);

    // Wire Sound toggle & autoplay unlock on first user interaction
    if (soundBtn) {
        soundBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (isMuted) {
                isMuted = false;
                try { localStorage.setItem(MUTE_KEY, '0'); } catch (err) {}
                playEngineSound();
            } else if (needsUnlock || (introAudio && introAudio.paused)) {
                playEngineSound();
            } else {
                isMuted = true;
                try { localStorage.setItem(MUTE_KEY, '1'); } catch (err) {}
                stopEngineSound(false);
                updateSoundButton(false);
            }
        });
    }

    overlay.addEventListener('pointerdown', function (e) {
        if (skipBtn && skipBtn.contains(e.target)) return;
        unlockOrStartAudio();
    });

    // Wire Skip button & Escape key
    if (skipBtn) {
        skipBtn.addEventListener('click', function () {
            finishIntro(false);
        });
    }

    document.addEventListener('keydown', function (e) {
        if (!finished && e.key === 'Escape') {
            finishIntro(false);
        }
    });

    // If no image URL, enter website immediately
    if (!imgSrc) {
        finishIntro(true);
        return;
    }

    // Preload image BEFORE starting animation
    var preloader = new Image();
    preloader.onload = function () {
        startSequence();
    };
    preloader.onerror = function () {
        // Image failed -> go directly to website
        finishIntro(true);
    };

    // Failsafe timeout in case image hangs
    loadTimer = setTimeout(function () {
        if (!overlay.classList.contains('is-playing')) {
            finishIntro(true);
        }
    }, LOAD_TIMEOUT_MS);

    preloader.src = imgSrc;
    if (preloader.complete && preloader.naturalWidth > 0) {
        startSequence();
    }
})();
