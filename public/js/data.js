document.addEventListener('DOMContentLoaded', () => {

    const sidebar = document.querySelector('[data-sidebar]');
    const overlay = document.querySelector('[data-sidebar-overlay]');
    const menuToggleButtons = document.querySelectorAll('[data-menu-toggle]');

    function openSidebar() {
        if (!sidebar) return;

        sidebar.classList.add('is-open');
        overlay?.classList.add('is-visible');
    }

    function closeSidebar() {
        if (!sidebar) return;

        sidebar.classList.remove('is-open');
        overlay?.classList.remove('is-visible');
    }

    menuToggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {

            if (sidebar?.classList.contains('is-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }

        });
    });

    overlay?.addEventListener('click', closeSidebar);

    const currentPage = document.body.dataset.page;

    document.querySelectorAll('.ns-menu-item').forEach((link) => {

        if (link.dataset.page === currentPage) {
            link.classList.add('is-active');
        } else {
            link.classList.remove('is-active');
        }

    });

    window.addEventListener('resize', () => {

        if (window.innerWidth > 1024) {
            closeSidebar();
        }

    });

});