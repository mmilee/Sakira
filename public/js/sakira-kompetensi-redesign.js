(() => {
    'use strict';
    const root = document.querySelector('.ka2-page');
    if (!root || root.dataset.ka2Ready) return;
    root.dataset.ka2Ready = '1';
    const openers = new WeakMap();
    function openDialog(dialog, opener) {
        if (!(dialog instanceof HTMLDialogElement)) return;
        if (opener) openers.set(dialog, opener);
        if (dialog.open) return;
        if (typeof dialog.showModal === 'function') dialog.showModal();
        else dialog.setAttribute('open', '');
        dialog.querySelector('input:not([type="hidden"])')?.focus();
    }
    function closeDialog(dialog) {
        if (!dialog) return;
        if (typeof dialog.close === 'function') dialog.close();
        else { dialog.removeAttribute('open'); openers.get(dialog)?.focus(); }
    }
    root.addEventListener('click', event => {
        const opener = event.target.closest('[data-ka2-open]');
        if (opener) openDialog(document.getElementById(opener.dataset.ka2Open), opener);
        if (event.target.closest('[data-ka2-close]')) closeDialog(event.target.closest('dialog'));
    });
    root.querySelectorAll('dialog.ka2-dialog').forEach(dialog => {
        dialog.addEventListener('close', () => openers.get(dialog)?.focus());
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const box = dialog.getBoundingClientRect();
            if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) closeDialog(dialog);
        });
        if (dialog.hasAttribute('data-ka2-auto-open')) openDialog(dialog);
    });
})();
