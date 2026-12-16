import * as bootstrap from 'bootstrap';

import { initLayout } from './spark/layout';
import { initPasswordToggles } from './spark/password-toggle';

// Inclui as imagens no build para usar com Vite::asset('resources/images/...').
import.meta.glob('../images/**', { eager: true, query: '?url', import: 'default' });

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    initLayout();
    initPasswordToggles();
});
