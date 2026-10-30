const button = document.querySelector('.sidebar-toggle');
const sidebar = document.getElementById('sakira-sidebar');
const backdrop = document.querySelector('.sidebar-backdrop');
if (!document.body.classList.contains('sakira-oval') && button && sidebar && backdrop) {
    const mobile = window.matchMedia('(max-width:760px)');
    let desktopOpen = true;
    let open = !mobile.matches;
    function render() {
        document.body.classList.toggle('nav-collapsed', !open);
        document.body.classList.toggle('nav-mobile-open', mobile.matches && open);
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        sidebar.inert = !open;
        if (!open) {
            const account = sidebar.querySelector('.sidebar-account-menu');
            if (account) account.open = false;
        }
        backdrop.hidden = !(mobile.matches && open);
    }
    function close() { open = false; render(); button.focus(); }
    document.body.classList.add('nav-ready');
    button.hidden = false;
    render();
    button.addEventListener('click', () => {
        open = !open;
        if (!mobile.matches) desktopOpen = open;
        render();
    });
    backdrop.addEventListener('click', close);
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && open) close(); });
    sidebar.addEventListener('click', event => { if (mobile.matches && event.target.closest('a')) close(); });
    mobile.addEventListener('change', () => { open = mobile.matches ? false : desktopOpen; render(); });
    let start = null;
    document.addEventListener('touchstart', event => {
        if (!mobile.matches || event.touches.length !== 1 || event.target.closest('input,select,textarea')) return;
        const touch = event.touches[0];
        start = (!open && touch.clientX < 28) || (open && sidebar.contains(event.target))
            ? { x: touch.clientX, y: touch.clientY } : null;
    }, { passive: true });
    document.addEventListener('touchend', event => {
        if (!start || !event.changedTouches.length) return;
        const touch = event.changedTouches[0];
        const dx = touch.clientX - start.x;
        const dy = touch.clientY - start.y;
        start = null;
        if (Math.abs(dx) < 75 || Math.abs(dx) < Math.abs(dy) * 1.5) return;
        if (!open && dx > 0) { open = true; render(); }
        else if (open && dx < 0) close();
    }, { passive: true });
    document.addEventListener('touchcancel', () => { start = null; }, { passive: true });
}
