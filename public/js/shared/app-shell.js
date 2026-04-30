document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const sidebar = document.querySelector('[data-shell-sidebar]');
    const overlay = document.querySelector('[data-shell-overlay]');
    const userMenu = document.querySelector('[data-user-menu]');
    const userMenuToggle = document.querySelector('[data-user-menu-toggle]');
    const userMenuDropdown = document.querySelector('[data-user-menu-dropdown]');
    const panelMain = document.querySelector('.panel-main--mobile-overlay');
    const topbar = panelMain?.querySelector('.panel-topbar');
    const mobileBreakpoint = 960;
    const mobileOverlayBreakpoint = 720;

    const closeSidebar = () => {
        if (!sidebar) {
            return;
        }

        sidebar.classList.remove('is-open');

        if (overlay) {
            overlay.hidden = true;
        }
    };

    const openSidebar = () => {
        if (!sidebar) {
            return;
        }

        sidebar.classList.add('is-open');

        if (overlay && window.innerWidth <= mobileBreakpoint) {
            overlay.hidden = false;
        }
    };

    const closeUserMenu = () => {
        if (!userMenuToggle || !userMenuDropdown) {
            return;
        }

        userMenuToggle.setAttribute('aria-expanded', 'false');
        userMenuDropdown.hidden = true;
    };

    const openUserMenu = () => {
        if (!userMenuToggle || !userMenuDropdown) {
            return;
        }

        userMenuToggle.setAttribute('aria-expanded', 'true');
        userMenuDropdown.hidden = false;
    };

    const syncMobileOverlayTopbar = () => {
        if (!panelMain || !topbar) {
            return;
        }

        const shouldTintTopbar = window.innerWidth <= mobileOverlayBreakpoint && panelMain.scrollTop > 8;
        topbar.classList.toggle('is-scrolled', shouldTintTopbar);
    };

    if (userMenu && userMenuToggle && userMenuDropdown) {
        userMenuToggle.addEventListener('click', (event) => {
            event.stopPropagation();

            if (userMenuDropdown.hidden) {
                openUserMenu();
                return;
            }

            closeUserMenu();
        });
    }

    if (toggle && sidebar) {
        toggle.addEventListener('click', () => {
            if (sidebar.classList.contains('is-open')) {
                closeSidebar();
                return;
            }

            openSidebar();
        });
    }

    overlay?.addEventListener('click', closeSidebar);
    panelMain?.addEventListener('scroll', syncMobileOverlayTopbar, { passive: true });

    document.addEventListener('click', (event) => {
        if (sidebar && toggle) {
            const insideSidebar = sidebar.contains(event.target);
            const isToggle = toggle.contains(event.target);

            if (!insideSidebar && !isToggle && window.innerWidth <= mobileBreakpoint) {
                closeSidebar();
            }
        }

        if (userMenu && userMenuToggle && userMenuDropdown && !userMenu.contains(event.target)) {
            closeUserMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
            closeUserMenu();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > mobileBreakpoint) {
            closeSidebar();
        }

        syncMobileOverlayTopbar();
    });

    syncMobileOverlayTopbar();
});
