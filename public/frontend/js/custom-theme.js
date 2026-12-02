/**
 * Menteng Motor - Custom Theme JS
 * Handles interactive components: Dropdowns, Custom Selects, and Mobile Navigation
 */
document.addEventListener('DOMContentLoaded', function () {
    // Dropdown Handling
    const dropdowns = document.querySelectorAll('.dropdown');

    dropdowns.forEach(dropdown => {
        const toggle = dropdown.querySelector('.dropdown-toggle');

        if (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                dropdowns.forEach(item => {
                    if (item !== dropdown) {
                        item.classList.remove('open');
                    }
                });

                dropdown.classList.toggle('open');
            });
        }
    });

    document.addEventListener('click', function () {
        dropdowns.forEach(dropdown => {
            dropdown.classList.remove('open');
        });
    });

    // Custom Select Handling
    const customSelects = document.querySelectorAll('.custom-select');

    customSelects.forEach(select => {
        const trigger = select.querySelector('.custom-select-trigger');
        const input = select.querySelector('.custom-select-input');
        const triggerText = select.querySelector('.custom-select-trigger span');
        const options = select.querySelectorAll('.custom-select-option');

        if (trigger) {
            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                customSelects.forEach(item => {
                    if (item !== select) {
                        item.classList.remove('open');
                    }
                });

                select.classList.toggle('open');
            });
        }

        options.forEach(option => {
            option.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const value = option.dataset.value;
                const text = option.textContent.trim();

                if (input) input.value = value;
                if (triggerText) triggerText.textContent = text;

                options.forEach(item => item.classList.remove('active'));
                option.classList.add('active');
                select.classList.remove('open');
            });
        });
    });

    document.addEventListener('click', function () {
        customSelects.forEach(select => {
            select.classList.remove('open');
        });
    });

    // Mobile Navigation Drawer Handling
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mainMenu = document.getElementById('mainMenu');
    const backdrop = document.getElementById('mobileBackdrop');

    function closeMobileMenu() {
        if (mainMenu) mainMenu.classList.remove('active');
        if (backdrop) backdrop.classList.remove('active');
        if (mobileBtn) {
            mobileBtn.setAttribute('aria-expanded', 'false');
            mobileBtn.setAttribute('aria-label', 'Buka menu navigasi');
        }
        document.body.classList.remove('menu-open');
    }

    if (mobileBtn && mainMenu) {
        mobileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = mainMenu.classList.toggle('active');
            if (backdrop) backdrop.classList.toggle('active', isOpen);
            mobileBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            mobileBtn.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            document.body.classList.toggle('menu-open', isOpen);
        });

        mainMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeMobileMenu);
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth > 991) {
            closeMobileMenu();
        }
    });

    // Keyboard support: Escape closes menus and dropdowns
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMobileMenu();
            dropdowns.forEach(dropdown => dropdown.classList.remove('open'));
            customSelects.forEach(select => select.classList.remove('open'));
        }
    });
});
