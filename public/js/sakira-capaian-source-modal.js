(() => {
    const dialog = document.getElementById('cd-source');
    if (!dialog || typeof dialog.showModal !== 'function') return;
    document.body.append(dialog);
    let opener;
    let previousOverflow;
    function open(event) {
        event?.preventDefault();
        if (dialog.open) return;
        const menu = document.activeElement?.closest('.cs-more');
        opener = menu?.querySelector('summary') || document.activeElement;
        if (menu) menu.open = false;
        previousOverflow = document.body.style.overflow;
        dialog.showModal();
        document.body.style.overflow = 'hidden';
    }
    document.querySelectorAll('.cd-source-link').forEach(button => button.addEventListener('click', open));
    dialog.querySelectorAll('[data-source-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
    dialog.addEventListener('close', () => {
        document.body.style.overflow = previousOverflow ?? '';
        if (opener?.isConnected) opener.focus();
    });
    dialog.addEventListener('click', event => {
        if (event.target !== dialog) return;
        const rect = dialog.getBoundingClientRect();
        if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
    });
    document.addEventListener('click', event => {
        document.querySelectorAll('.cs-more[open]').forEach(menu => {
            if (!menu.contains(event.target)) menu.open = false;
        });
    });
    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || dialog.open) return;
        document.querySelectorAll('.cs-more[open]').forEach(menu => {
            menu.open = false;
            menu.querySelector('summary')?.focus();
        });
    });
    if (dialog.dataset.autoOpen === 'true') open();
})();
