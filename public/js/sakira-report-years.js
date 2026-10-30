const yearGrid = document.getElementById('lr-year-grid');
const yearNext = document.querySelector('.lr-year-next');
if (yearGrid && yearNext) {
    yearNext.hidden = false;
    yearNext.addEventListener('click', () => {
        const card = yearGrid.querySelector('.lr-overview-card');
        if (!card) return;
        const atEnd = yearGrid.scrollLeft + yearGrid.clientWidth >= yearGrid.scrollWidth - 3;
        const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
        yearGrid.scrollTo({left: atEnd ? 0 : yearGrid.scrollLeft + card.getBoundingClientRect().width + 16, behavior});
    });
}
