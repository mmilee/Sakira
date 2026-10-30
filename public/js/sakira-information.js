document.querySelectorAll('[data-manual-cover]').forEach((manualCover) => {
    const fallback = manualCover.parentElement.querySelector('[data-manual-fallback]');
    const showFallback = () => {
        manualCover.hidden = true;
        if (fallback) fallback.hidden = false;
    };
    manualCover.addEventListener('error', showFallback);
    if (manualCover.complete && manualCover.naturalWidth === 0) showFallback();
});

// Native <details> keeps the form and descriptions usable without JavaScript.
const addModule = document.getElementById('add-module');
const addShortcut = document.querySelector('[data-add-module]');
const closeModule = document.querySelector('[data-close-module]');
if (addModule && addShortcut) {
    document.querySelector('.information-workspace')?.classList.add('information-js');
    const syncExpanded = () => addShortcut.setAttribute('aria-expanded', String(addModule.open));
    addModule.addEventListener('toggle', syncExpanded);
    syncExpanded();
    addShortcut.addEventListener('click', (event) => {
        event.preventDefault();
        addModule.open = !addModule.open;
        syncExpanded();
        if (addModule.open) {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            addModule.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest' });
            document.getElementById('module-title')?.focus({ preventScroll: true });
        }
    });
    if (closeModule) {
        closeModule.hidden = false;
        closeModule.addEventListener('click', () => {
            addModule.open = false;
            syncExpanded();
            addShortcut.focus({ preventScroll: true });
        });
    }
}
