const yearSelect = document.getElementById('cd-year');
yearSelect?.addEventListener('change', () => {
    const destination = new URL(yearSelect.value, window.location.origin);
    if (destination.origin === window.location.origin) window.location.assign(destination.href);
});
