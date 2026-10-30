(() => {
    const editors = document.querySelectorAll('.ma-dialog');
    const previousFocus = new WeakMap();
    document.querySelectorAll('[data-ma-open]').forEach(button => {
        button.addEventListener('click', () => {
            const dialog = document.getElementById(button.dataset.maOpen);
            if (!dialog || dialog.open) return;
            previousFocus.set(dialog, button);
            dialog.showModal();
            dialog.querySelector('input[type="url"]')?.focus();
        });
    });
    editors.forEach(dialog => {
        dialog.querySelectorAll('[data-ma-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const rect = dialog.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
        });
        dialog.addEventListener('close', () => previousFocus.get(dialog)?.focus());
        if (dialog.dataset.maErrors === 'true') dialog.showModal();
    });
})();
