/*
 * Interações do layout app, adaptadas de assets/js/dashboard.js do Spark Admin:
 * menu lateral no celular, minimizar menu no desktop e tela cheia.
 * Cada bloco sai cedo se o elemento não existir na página.
 */

const MINIMIZED_KEY = 'atendeflux.sidebar-minimized';

function initMobileSidebar() {
    const sidebar = document.querySelector('.sidebar-wrapper');
    const toggleBtn = document.querySelector('.sidebar-toggle-btn');

    if (!sidebar || !toggleBtn) {
        return;
    }

    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    const setOpen = (open) => {
        sidebar.classList.toggle('show', open);
        overlay.classList.toggle('show', open);
        toggleBtn.setAttribute('aria-expanded', String(open));
    };

    toggleBtn.addEventListener('click', (event) => {
        event.stopPropagation();
        setOpen(!sidebar.classList.contains('show'));
    });

    overlay.addEventListener('click', () => setOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && sidebar.classList.contains('show')) {
            setOpen(false);
        }
    });
}

function initDesktopSidebarToggle() {
    const button = document.querySelector('#desktop-sidebar-toggle');

    if (!button) {
        return;
    }

    const icon = button.querySelector('i');

    const apply = (minimized) => {
        document.body.classList.toggle('sidebar-minimized', minimized);

        if (icon) {
            icon.className = minimized ? 'bi bi-chevron-bar-right' : 'bi bi-chevron-bar-left';
        }

        button.setAttribute('aria-pressed', String(minimized));
    };

    apply(localStorage.getItem(MINIMIZED_KEY) === '1');

    button.addEventListener('click', () => {
        const minimized = !document.body.classList.contains('sidebar-minimized');

        apply(minimized);
        localStorage.setItem(MINIMIZED_KEY, minimized ? '1' : '0');

        // Gráficos e widgets que dependem da largura precisam redesenhar.
        setTimeout(() => window.dispatchEvent(new Event('resize')), 300);
    });
}

function initFullscreenToggle() {
    const button = document.querySelector('#btn-fullscreen');

    if (!button || !document.fullscreenEnabled) {
        button?.classList.add('d-none');

        return;
    }

    const icon = button.querySelector('i');

    const updateIcon = () => {
        if (icon) {
            icon.className = document.fullscreenElement ? 'bi bi-fullscreen-exit' : 'bi bi-arrows-fullscreen';
        }
    };

    button.addEventListener('click', () => {
        const action = document.fullscreenElement
            ? document.exitFullscreen()
            : document.documentElement.requestFullscreen();

        action.catch((error) => console.error(`Tela cheia indisponível: ${error.message}`));
    });

    document.addEventListener('fullscreenchange', updateIcon);
}

function initDismissibleAlerts() {
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-dismiss="alert-custom"]');

        button?.closest('.alert-custom')?.remove();
    });
}

export function initLayout() {
    initMobileSidebar();
    initDesktopSidebarToggle();
    initFullscreenToggle();
    initDismissibleAlerts();
}
