import './bootstrap';
import './sweet-alerts';

const sidebar = document.getElementById('appSidebar');
const sidebarToggle = document.getElementById('appSidebarToggle');

if (sidebar && sidebarToggle) {
    const mobileQuery = window.matchMedia('(max-width: 767.98px)');
    const icon = sidebarToggle.querySelector('i');

    const updateSidebarState = () => {
        const mobile = mobileQuery.matches;
        const expanded = mobile ? sidebar.classList.contains('show') : !sidebar.closest('.app-shell').classList.contains('sidebar-collapsed');
        sidebarToggle.setAttribute('aria-expanded', String(expanded));
        sidebarToggle.setAttribute('aria-label', expanded ? 'Collapse navigation' : 'Expand navigation');
        icon.className = mobile ? 'bi bi-list' : (expanded ? 'bi bi-layout-sidebar-inset' : 'bi bi-layout-sidebar-inset-reverse');
    };

    sidebarToggle.addEventListener('click', () => {
        if (mobileQuery.matches) {
            sidebar.classList.toggle('show');
        } else {
            sidebar.closest('.app-shell').classList.toggle('sidebar-collapsed');
        }
        updateSidebarState();
    });

    sidebar.addEventListener('click', (event) => {
        if (mobileQuery.matches && event.target.closest('a')) {
            sidebar.classList.remove('show');
            updateSidebarState();
        }
    });

    mobileQuery.addEventListener('change', () => {
        sidebar.classList.remove('show');
        updateSidebarState();
    });

    updateSidebarState();
}
