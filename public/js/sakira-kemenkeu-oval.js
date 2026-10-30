document.querySelectorAll('[data-pm-open]').forEach(button => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.pmOpen);
        if (dialog && !dialog.open) dialog.showModal();
    });
});
document.querySelectorAll('.pm-dialog').forEach(dialog => {
    dialog.querySelectorAll('[data-pm-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
    dialog.addEventListener('click', event => {
        const rect = dialog.getBoundingClientRect();
        if (event.target === dialog && (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom)) dialog.close();
    });
    if (dialog.hasAttribute('data-pm-reopen') && !dialog.open) dialog.showModal();
});
const track = document.getElementById('pm-year-track');
if (track) {
    const previous = document.querySelector('.pm-prev');
    const next = document.querySelector('.pm-next');
    const refresh = () => {
        const overflow = track.scrollWidth > track.clientWidth + 2;
        previous.hidden = next.hidden = !overflow;
        previous.disabled = track.scrollLeft < 2;
        next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
    };
    const scroll = direction => {
        const card = track.querySelector('.pm-card');
        if (!card) return;
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        track.scrollBy({left: direction * (card.getBoundingClientRect().width + 17), behavior: reduced ? 'auto' : 'smooth'});
    };
    previous.addEventListener('click', () => scroll(-1));
    next.addEventListener('click', () => scroll(1));
    track.addEventListener('scroll', refresh, {passive: true});
    window.addEventListener('resize', refresh);
    refresh();
}
