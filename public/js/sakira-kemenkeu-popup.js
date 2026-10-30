(() => {
    const dialogs = Array.from(document.querySelectorAll('.kp-dialog'));
    const syncScroll = () => document.body.classList.toggle('kp-popup-open', dialogs.some(dialog => dialog.open));
    const openDialog = dialog => {
        if (!dialog || dialog.open) return;
        dialog.showModal();
        syncScroll();
        dialog.querySelector('input[name="url"]')?.focus();
    };
    document.querySelectorAll('[data-kp-dialog]').forEach(trigger => {
        trigger.addEventListener('click', () => openDialog(document.getElementById(trigger.dataset.kpDialog)));
    });
    dialogs.forEach(dialog => {
        dialog.querySelectorAll('[data-kp-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
        dialog.addEventListener('close', syncScroll);
        dialog.addEventListener('click', event => {
            if (event.target !== dialog) return;
            const rect = dialog.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
        });
    });
    openDialog(dialogs.find(dialog => dialog.hasAttribute('data-auto-open')));
    const grid = document.getElementById('kp-year-cards');
    const previous = document.querySelector('[data-kp-prev]');
    const next = document.querySelector('[data-kp-next]');
    if (!grid || !previous || !next) return;
    const updateArrows = () => {
        const overflow = grid.scrollWidth > grid.clientWidth + 2;
        previous.hidden = !overflow;
        next.hidden = !overflow;
        previous.disabled = grid.scrollLeft < 2;
        next.disabled = grid.scrollLeft + grid.clientWidth >= grid.scrollWidth - 2;
    };
    const move = direction => {
        const card = grid.querySelector('.kp-card');
        const gap = parseFloat(getComputedStyle(grid).columnGap) || 20;
        const step = card ? card.getBoundingClientRect().width + gap : grid.clientWidth;
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        grid.scrollBy({left: direction * step, behavior: reduceMotion ? 'auto' : 'smooth'});
    };
    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    grid.addEventListener('scroll', updateArrows, {passive: true});
    window.addEventListener('resize', updateArrows);
    updateArrows();
})();
