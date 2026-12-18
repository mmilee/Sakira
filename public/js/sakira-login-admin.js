(() => {
  'use strict';
  for (const button of document.querySelectorAll('[data-sa-password-toggle]')) {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    if (!input || button.dataset.saReady) continue;
    button.dataset.saReady = '1';
    const slash = button.querySelector('[data-password-slash]');
    const conceal = () => {
      input.type = 'password';
      button.setAttribute('aria-pressed', 'false');
      button.setAttribute('aria-label', 'Tampilkan kata sandi');
      if (slash) slash.hidden = true;
    };
    conceal();
    button.hidden = false;
    button.addEventListener('click', () => {
      if (input.type === 'text') return conceal();
      input.type = 'text';
      button.setAttribute('aria-pressed', 'true');
      button.setAttribute('aria-label', 'Sembunyikan kata sandi');
      if (slash) slash.hidden = false;
    });
    input.form?.addEventListener('submit', conceal);
    window.addEventListener('pageshow', conceal);
  }
})();
