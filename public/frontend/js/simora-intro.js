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
    var TOTAL_DURATION_MS = 3550;       // Fade-out begins at ~3.55s (total ~4.1s with fade)
    var REDUCED_DURATION_MS = 1600;     // Short static display when reduce-motion is enabled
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
    var imgSrc = overlay.getAttribute('data-bike-src');
    var finished = false;
    var exitTimer = null;
    var loadTimer = null;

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

        var duration = prefersReduced ? REDUCED_DURATION_MS : TOTAL_DURATION_MS;
        exitTimer = setTimeout(function () {
            finishIntro(false);
        }, duration);
    }

    // Lock scroll while intro is active
    document.body.classList.add('simora-intro-lock');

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
