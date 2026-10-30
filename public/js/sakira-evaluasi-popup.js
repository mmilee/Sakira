(() => {
    const dialogs = Array.from(document.querySelectorAll('.ev-link-dialog'));
    const syncScroll = () => document.body.classList.toggle('ev-popup-open', dialogs.some(dialog => dialog.open));
    const openDialog = dialog => {
        if (!dialog || dialog.open) return;
        dialog.showModal();
        syncScroll();
        dialog.querySelector('input[name="url"]')?.focus();
    };
    document.querySelectorAll('[data-ev-dialog]').forEach(trigger => {
        trigger.addEventListener('click', () => openDialog(document.getElementById(trigger.dataset.evDialog)));
    });
    dialogs.forEach(dialog => {
        dialog.querySelector('[data-ev-close]')?.addEventListener('click', () => dialog.close());
        dialog.addEventListener('close', syncScroll);
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const rect = dialog.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
        });
    });
    openDialog(dialogs.find(dialog => dialog.hasAttribute('data-auto-open')));
})();
