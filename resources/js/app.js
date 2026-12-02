document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('[data-app-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const openButtons = document.querySelectorAll('[data-sidebar-open]');
    const closeButtons = document.querySelectorAll('[data-sidebar-close]');

    if (sidebar && backdrop) {
        const openSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        };

        const closeSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
        };

        openButtons.forEach((button) => {
            button.addEventListener('click', openSidebar);
        });

        closeButtons.forEach((button) => {
            button.addEventListener('click', closeSidebar);
        });

        backdrop.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });
    }

    const landingToggle = document.querySelector('[data-mobile-nav-toggle]');
    const landingMenu = document.querySelector('[data-mobile-nav-menu]');

    if (landingToggle && landingMenu) {
        landingToggle.addEventListener('click', () => {
            const isHidden = landingMenu.classList.toggle('hidden');
            landingToggle.setAttribute('aria-expanded', String(!isHidden));
        });
    }
});
