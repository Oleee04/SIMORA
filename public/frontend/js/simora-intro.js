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
    var finished = false;
    var exitTimer = null;
    var loadTimer = null;

    var audioCtx = null;
    var masterGain = null;
    var soundStarted = false;
    var isMuted = false;

    try {
        isMuted = localStorage.getItem(MUTE_KEY) === '1';
    } catch (e) {}

    function updateSoundButton(needsUnlock) {
        if (!soundBtn) return;
        var icon = soundBtn.querySelector('i');
        var label = soundBtn.querySelector('.simora-intro-sound-label');

        soundBtn.classList.toggle('is-muted', isMuted);
        soundBtn.classList.toggle('needs-unlock', !!needsUnlock && !isMuted);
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

    function createSaturationCurve(amount) {
        var samples = 1024;
        var curve = new Float32Array(samples);
        var deg = Math.PI / 180;
        for (var i = 0; i < samples; i++) {
            var x = (i * 2) / samples - 1;
            curve[i] = ((3 + amount) * x * 20 * deg) / (Math.PI + amount * Math.abs(x));
        }
        return curve;
    }

    function stopEngineSound(immediate) {
        if (!audioCtx || !masterGain) return;
        try {
            var now = audioCtx.currentTime;
            masterGain.gain.cancelScheduledValues(now);
            masterGain.gain.setValueAtTime(Math.max(masterGain.gain.value, 0.0001), now);
            if (immediate) {
                masterGain.gain.setValueAtTime(0.0001, now);
                audioCtx.close().catch(function () {});
            } else {
                masterGain.gain.exponentialRampToValueAtTime(0.0001, now + 0.28);
                var ctxRef = audioCtx;
                setTimeout(function () {
                    ctxRef.close().catch(function () {});
                }, 320);
            }
        } catch (e) {}
        audioCtx = null;
        masterGain = null;
    }

    function buildAndPlayEngineSound() {
        if (soundStarted || finished || isMuted) return;
        var AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;

        try {
            audioCtx = new AudioCtx();
            var now = audioCtx.currentTime;

            masterGain = audioCtx.createGain();
            masterGain.gain.setValueAtTime(0.0001, now);
            masterGain.connect(audioCtx.destination);

            // Exhaust filter & soft saturation for throaty 4-cylinder sportbike tone
            var shaper = audioCtx.createWaveShaper();
            shaper.curve = createSaturationCurve(18);
            shaper.oversample = '2x';

            var exhaustFilter = audioCtx.createBiquadFilter();
            exhaustFilter.type = 'lowpass';
            exhaustFilter.Q.setValueAtTime(2.6, now);
            exhaustFilter.frequency.setValueAtTime(220, now);
            exhaustFilter.frequency.linearRampToValueAtTime(340, now + 0.6);
            exhaustFilter.frequency.exponentialRampToValueAtTime(1750, now + 2.9);
            exhaustFilter.frequency.exponentialRampToValueAtTime(420, now + 4.3);
            exhaustFilter.frequency.exponentialRampToValueAtTime(2250, now + 6.4);
            exhaustFilter.frequency.exponentialRampToValueAtTime(1700, now + 7.1);
            exhaustFilter.frequency.exponentialRampToValueAtTime(340, now + 9.0);

            shaper.connect(exhaustFilter);
            exhaustFilter.connect(masterGain);

            // Fundamental + detuned harmonic oscillators (10s curve: crank -> idle -> rev 1 -> idle -> rev 2 -> decel)
            function scheduleRpmCurve(osc, multiplier) {
                osc.frequency.setValueAtTime(26 * multiplier, now);
                osc.frequency.exponentialRampToValueAtTime(52 * multiplier, now + 0.45); // ignition catch
                osc.frequency.linearRampToValueAtTime(56 * multiplier, now + 1.55);      // warm idle
                osc.frequency.exponentialRampToValueAtTime(195 * multiplier, now + 2.95); // first rev
                osc.frequency.exponentialRampToValueAtTime(64 * multiplier, now + 4.35);  // drop to idle
                osc.frequency.linearRampToValueAtTime(60 * multiplier, now + 4.85);       // idle hold
                osc.frequency.exponentialRampToValueAtTime(245 * multiplier, now + 6.45); // second deep rev
                osc.frequency.linearRampToValueAtTime(220 * multiplier, now + 7.15);      // peak hold
                osc.frequency.exponentialRampToValueAtTime(62 * multiplier, now + 9.05);  // decel overrun
            }

            var oscPrimary = audioCtx.createOscillator();
            oscPrimary.type = 'sawtooth';
            scheduleRpmCurve(oscPrimary, 1.0);
            var g1 = audioCtx.createGain();
            g1.gain.setValueAtTime(0.55, now);
            oscPrimary.connect(g1);
            g1.connect(shaper);

            var oscDetune = audioCtx.createOscillator();
            oscDetune.type = 'sawtooth';
            scheduleRpmCurve(oscDetune, 1.008);
            var g2 = audioCtx.createGain();
            g2.gain.setValueAtTime(0.45, now);
            oscDetune.connect(g2);
            g2.connect(shaper);

            var oscSub = audioCtx.createOscillator();
            oscSub.type = 'triangle';
            scheduleRpmCurve(oscSub, 0.5);
            var gSub = audioCtx.createGain();
            gSub.gain.setValueAtTime(0.65, now);
            oscSub.connect(gSub);
            gSub.connect(exhaustFilter);

            // Subtle exhaust air / decel burble noise
            var noiseSize = Math.floor(audioCtx.sampleRate * 9.5);
            var noiseBuffer = audioCtx.createBuffer(1, noiseSize, audioCtx.sampleRate);
            var output = noiseBuffer.getChannelData(0);
            for (var i = 0; i < noiseSize; i++) {
                output[i] = Math.random() * 2 - 1;
            }
            var noiseSrc = audioCtx.createBufferSource();
            noiseSrc.buffer = noiseBuffer;

            var noiseFilter = audioCtx.createBiquadFilter();
            noiseFilter.type = 'bandpass';
            noiseFilter.frequency.setValueAtTime(420, now);
            noiseFilter.frequency.linearRampToValueAtTime(860, now + 2.95);
            noiseFilter.frequency.linearRampToValueAtTime(440, now + 4.4);
            noiseFilter.frequency.linearRampToValueAtTime(1020, now + 6.45);
            noiseFilter.frequency.linearRampToValueAtTime(340, now + 9.05);
            noiseFilter.Q.setValueAtTime(1.4, now);

            var noiseGain = audioCtx.createGain();
            noiseGain.gain.setValueAtTime(0.08, now);
            noiseGain.gain.linearRampToValueAtTime(0.16, now + 2.95);
            noiseGain.gain.linearRampToValueAtTime(0.09, now + 4.4);
            noiseGain.gain.linearRampToValueAtTime(0.19, now + 6.45);
            noiseGain.gain.linearRampToValueAtTime(0.08, now + 9.05);

            noiseSrc.connect(noiseFilter);
            noiseFilter.connect(noiseGain);
            noiseGain.connect(masterGain);

            // Overall volume envelope across 9.35s
            masterGain.gain.exponentialRampToValueAtTime(0.22, now + 0.25);
            masterGain.gain.setValueAtTime(0.22, now + 1.55);
            masterGain.gain.linearRampToValueAtTime(0.29, now + 2.95);
            masterGain.gain.linearRampToValueAtTime(0.20, now + 4.4);
            masterGain.gain.linearRampToValueAtTime(0.32, now + 6.45);
            masterGain.gain.linearRampToValueAtTime(0.16, now + 8.3);
            masterGain.gain.exponentialRampToValueAtTime(0.0001, now + 9.35);

            oscPrimary.start(now);
            oscDetune.start(now);
            oscSub.start(now);
            noiseSrc.start(now);

            var stopAt = now + 9.4;
            oscPrimary.stop(stopAt);
            oscDetune.stop(stopAt);
            oscSub.stop(stopAt);
            noiseSrc.stop(stopAt);

            soundStarted = true;

            if (audioCtx.state === 'suspended') {
                updateSoundButton(true);
                audioCtx.resume().then(function () {
                    if (audioCtx && audioCtx.state === 'running') {
                        updateSoundButton(false);
                    }
                }).catch(function () {});
            } else {
                updateSoundButton(false);
            }
        } catch (e) {
            soundStarted = false;
        }
    }

    function unlockOrStartAudio() {
        if (finished || isMuted) return;
        if (!soundStarted) {
            buildAndPlayEngineSound();
            return;
        }
        if (audioCtx && audioCtx.state === 'suspended') {
            audioCtx.resume().then(function () {
                updateSoundButton(false);
            }).catch(function () {});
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
            buildAndPlayEngineSound();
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
                soundStarted = false;
                buildAndPlayEngineSound();
                updateSoundButton(false);
            } else if (audioCtx && audioCtx.state === 'suspended') {
                unlockOrStartAudio();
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
