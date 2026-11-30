/**
 * SIMORA — Theme Toggle (Dark / Light Mode) with Cinematic Circular Reveal
 * - Reads saved preference from localStorage ('simora_theme')
 * - Falls back to OS preference (prefers-color-scheme)
 * - Uses View Transitions API for a silky circular ripple expanding from the clicked button
 * - Graceful smooth fallback for older browsers & respects prefers-reduced-motion
 * - Syncs moon/sun icons (with smooth rotate/scale morph) & Admin Panel #adminDarkCss
 */
(function () {
    'use strict';

    var STORAGE_KEY = 'simora_theme';
    var isTransitioning = false;

    // Inject universal View-Transition & icon-morph CSS so it works across ALL layouts
    // (Frontend, Login, Register, Panel Showroom, Panel Admin)
    function injectAnimationStyles() {
        if (document.getElementById('simoraThemeAnimStyles')) return;
        var style = document.createElement('style');
        style.id = 'simoraThemeAnimStyles';
        style.textContent = [
            '::view-transition-old(root),',
            '::view-transition-new(root) {',
            '    animation: none;',
            '    mix-blend-mode: normal;',
            '}',
            '::view-transition-old(root) {',
            '    z-index: 1;',
            '}',
            '::view-transition-new(root) {',
            '    z-index: 9999;',
            '}',
            '@keyframes simoraIconPop {',
            '    0%   { transform: rotate(-90deg) scale(0.45); opacity: 0; }',
            '    65%  { transform: rotate(12deg) scale(1.12); opacity: 1; }',
            '    100% { transform: rotate(0deg) scale(1); opacity: 1; }',
            '}',
            '.simora-icon-pop {',
            '    animation: simoraIconPop 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;',
            '}',
            '.theme-toggle-btn {',
            '    transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease !important;',
            '}',
            '.theme-toggle-btn:active {',
            '    transform: scale(0.88) !important;',
            '}',
            '@media (prefers-reduced-motion: reduce) {',
            '    .simora-icon-pop { animation: none !important; }',
            '}'
        ].join('\n');
        document.head.appendChild(style);
    }

    function applyTheme(theme, animateIcon) {
        document.documentElement.setAttribute('data-theme', theme);
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch (e) {}

        // Sync Admin Panel dark stylesheet if present
        var adminDarkCss = document.getElementById('adminDarkCss');
        if (adminDarkCss) {
            adminDarkCss.disabled = (theme === 'light');
        }

        syncIcons(theme, animateIcon);
    }

    function syncIcons(theme, animateIcon) {
        var moonIcons = document.querySelectorAll('.theme-icon-moon');
        var sunIcons  = document.querySelectorAll('.theme-icon-sun');

        moonIcons.forEach(function (el) {
            el.style.display = (theme === 'light') ? 'none' : '';
            if (animateIcon && theme !== 'light') {
                el.classList.remove('simora-icon-pop');
                void el.offsetWidth;
                el.classList.add('simora-icon-pop');
            }
        });

        sunIcons.forEach(function (el) {
            el.style.display = (theme === 'light') ? '' : 'none';
            if (animateIcon && theme === 'light') {
                el.classList.remove('simora-icon-pop');
                void el.offsetWidth;
                el.classList.add('simora-icon-pop');
            }
        });

        var btns = document.querySelectorAll('#themeToggleBtn, .theme-toggle-btn');
        btns.forEach(function (btn) {
            btn.setAttribute('aria-label',
                theme === 'light' ? 'Beralih ke mode gelap' : 'Beralih ke mode terang'
            );
            btn.setAttribute('title',
                theme === 'light' ? 'Mode Terang aktif — klik untuk gelap' : 'Mode Gelap aktif — klik untuk terang'
            );
        });
    }

    function getCurrentTheme() {
        return document.documentElement.getAttribute('data-theme') || 'dark';
    }

    function toggleThemeWithEffect(btn) {
        if (isTransitioning) return;

        var current = getCurrentTheme();
        var next = (current === 'light') ? 'dark' : 'light';

        var prefersReduced = window.matchMedia &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // If reduced motion or browser doesn't support View Transitions -> instant/CSS transition
        if (prefersReduced || typeof document.startViewTransition !== 'function') {
            applyTheme(next, !prefersReduced);
            return;
        }

        // Compute origin coordinates from the clicked toggle button
        var rect = btn.getBoundingClientRect();
        var x = rect.left + rect.width / 2;
        var y = rect.top + rect.height / 2;
        var endRadius = Math.hypot(
            Math.max(x, window.innerWidth - x),
            Math.max(y, window.innerHeight - y)
        );

        isTransitioning = true;

        try {
            var transition = document.startViewTransition(function () {
                applyTheme(next, true);
            });

            transition.ready.then(function () {
                document.documentElement.animate(
                    {
                        clipPath: [
                            'circle(0px at ' + x + 'px ' + y + 'px)',
                            'circle(' + endRadius + 'px at ' + x + 'px ' + y + 'px)'
                        ]
                    },
                    {
                        duration: 540,
                        easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                        pseudoElement: '::view-transition-new(root)'
                    }
                );
            }).catch(function () {});

            transition.finished.finally(function () {
                isTransitioning = false;
            });
        } catch (err) {
            applyTheme(next, true);
            isTransitioning = false;
        }
    }

    function initSimoraTheme() {
        injectAnimationStyles();

        // Sync icons & admin stylesheet to match whatever the anti-FOUC script already set
        var current = getCurrentTheme();
        var adminDarkCss = document.getElementById('adminDarkCss');
        if (adminDarkCss) {
            adminDarkCss.disabled = (current === 'light');
        }
        syncIcons(current, false);

        // Wire up all toggle buttons (deduplicated)
        var toggleBtns = document.querySelectorAll('#themeToggleBtn, .theme-toggle-btn');
        toggleBtns.forEach(function (btn) {
            if (btn.dataset.simoraThemeBound === '1') return;
            btn.dataset.simoraThemeBound = '1';
            btn.addEventListener('click', function () {
                toggleThemeWithEffect(btn);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSimoraTheme);
    } else {
        initSimoraTheme();
    }
})();
