/**
 * SIMORA - Display Mode Preference Controls (Modern 3D vs Sederhana)
 * Handles opening/closing the Settings modal and syncing preference state.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const welcomeModal = document.getElementById('uiModeWelcomeModal');
        const settingsModal = document.getElementById('uiModeSettingsModal');
        const closeSettingsBtn = document.getElementById('uiModeSettingsCloseBtn');
        const settingsTriggers = document.querySelectorAll('[data-open-ui-settings]');

        // Lock body scroll when first-visit modal is open
        if (welcomeModal && welcomeModal.classList.contains('ui-mode-overlay--open')) {
            document.body.classList.add('ui-mode-modal-open');
        }

        // Sync current mode into localStorage for client-side awareness
        const currentMode = document.body.dataset.uiMode;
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

                // Close open header dropdowns if any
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
