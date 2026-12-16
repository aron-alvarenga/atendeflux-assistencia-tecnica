/*
 * Mostrar/ocultar senha, adaptado de assets/js/auth.js do Spark Admin.
 * Uso: <button data-password-toggle="id-do-input">.
 */

export function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const icon = button.querySelector('i');

        if (!input) {
            return;
        }

        button.addEventListener('click', () => {
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', show ? 'Ocultar senha' : 'Mostrar senha');
            button.setAttribute('aria-pressed', String(show));

            if (icon) {
                icon.classList.toggle('bi-eye', !show);
                icon.classList.toggle('bi-eye-slash', show);
            }
        });
    });
}
