const accountMenu = document.querySelector('.sidebar-account-menu');
if (accountMenu) {
    document.addEventListener('click', (event) => {
        if (accountMenu.open && !accountMenu.contains(event.target)) accountMenu.open = false;
    });
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !accountMenu.open) return;
        accountMenu.open = false;
        accountMenu.querySelector('summary')?.focus();
        event.preventDefault();
        event.stopImmediatePropagation();
    }, true);
    const sidebar = document.getElementById('sakira-sidebar');
    if (sidebar) new MutationObserver(() => {
        if (sidebar.inert) accountMenu.open = false;
    }).observe(sidebar, { attributes: true, attributeFilter: ['inert'] });
}
