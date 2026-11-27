/**
 * SIMORA - Display Mode Preference Controls (Modern 3D vs Sederhana)
 * Menangani deteksi WebGL otomatis, modal pengaturan, dan sinkronisasi mode tampilan.
 */
(function () {
    'use strict';

    function supportsWebGL() {
        try {
            const canvas = document.createElement('canvas');
            return !!(
                window.WebGLRenderingContext &&
                (canvas.getContext('webgl') || canvas.getContext('experimental-webgl'))
            );
        } catch (err) {
            return false;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const welcomeModal = document.getElementById('uiModeWelcomeModal');
        const settingsModal = document.getElementById('uiModeSettingsModal');
        const closeSettingsBtn = document.getElementById('uiModeSettingsCloseBtn');
        const settingsTriggers = document.querySelectorAll('[data-open-ui-settings]');

        const currentMode = document.body.dataset.uiMode;

        // Jika perangkat tidak mendukung WebGL dan sedang di Mode Modern 3D, otomatis alihkan ke Mode Sederhana
        if (currentMode === 'modern' && document.body.classList.contains('is-3d-home') && !supportsWebGL()) {
            const simpleBtn = document.querySelector('.mode-toggle button[data-mode-btn="simple"]');
            if (simpleBtn && !sessionStorage.getItem('simora_webgl_fallback_done')) {
                sessionStorage.setItem('simora_webgl_fallback_done', '1');
                simpleBtn.click();
                return;
            }
        }

        // Lock body scroll when first-visit modal is open
        if (welcomeModal && welcomeModal.classList.contains('ui-mode-overlay--open')) {
            document.body.classList.add('ui-mode-modal-open');
        }

        // Sync current mode into localStorage for client-side awareness
        if (currentMode === 'modern' || currentMode === 'simple') {
            try {
                localStorage.setItem('simora_ui_mode', currentMode);
            } catch (err) {
                // Ignore storage errors in restricted environments
            }
        }

        function openSettingsModal() {
            if (!settingsModal) return;
            settingsModal.classList.add('ui-mode-overlay--open');
            settingsModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('ui-mode-modal-open');

            if (closeSettingsBtn) {
                closeSettingsBtn.focus();
            }
        }

        function closeSettingsModal() {
            if (!settingsModal) return;
            settingsModal.classList.remove('ui-mode-overlay--open');
            settingsModal.setAttribute('aria-hidden', 'true');

            if (!welcomeModal || !welcomeModal.classList.contains('ui-mode-overlay--open')) {
                document.body.classList.remove('ui-mode-modal-open');
            }
        }

        settingsTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                document.querySelectorAll('.dropdown.open').forEach(function (dd) {
                    dd.classList.remove('open');
                });

                openSettingsModal();
            });
        });

        if (closeSettingsBtn) {
            closeSettingsBtn.addEventListener('click', closeSettingsModal);
        }

        if (settingsModal) {
            settingsModal.addEventListener('click', function (e) {
                if (e.target === settingsModal) {
                    closeSettingsModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && settingsModal && settingsModal.classList.contains('ui-mode-overlay--open')) {
                closeSettingsModal();
            }
        });
    });
})();
