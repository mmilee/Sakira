export function initializePasswordToggles(root) {
    for (const button of root.querySelectorAll('[data-password-toggle]')) {
        const input = root.getElementById(button.getAttribute('aria-controls'));
        if (!input || button.dataset.initialized) continue;
        button.dataset.initialized = 'true';
        const label = button.querySelector('[data-password-label]');
        const slash = button.querySelector('[data-password-slash]');
        const conceal = () => {
            input.type = 'password';
            button.setAttribute('aria-pressed', 'false');
            button.setAttribute('aria-label', 'Tampilkan kata sandi');
            label.textContent = 'Tampilkan';
            slash.hidden = true;
            slash.style.display = 'none';
        };
        conceal();
        button.hidden = false;
        button.addEventListener('click', () => {
            if (input.type === 'text') {
                conceal();
                return;
            }
            input.type = 'text';
            button.setAttribute('aria-pressed', 'true');
            button.setAttribute('aria-label', 'Sembunyikan kata sandi');
            label.textContent = 'Sembunyikan';
            slash.hidden = false;
            slash.style.display = '';
        });
        input.form?.addEventListener('submit', conceal);
        root.defaultView?.addEventListener('pageshow', conceal);
    }
}

if (typeof document !== 'undefined') initializePasswordToggles(document);
