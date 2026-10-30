(() => {
    const dialog = document.getElementById('planning-editor');
    if (!dialog) return;
    const year = document.getElementById('planning-year');
    const satker = document.getElementById('planning-satker');
    const individu = document.getElementById('planning-individu');
    const title = document.getElementById('planning-editor-title');
    const script = document.querySelector('[data-planning-default-year]');
    let trigger = null;
    const show = (button, editing) => {
        trigger = button;
        year.readOnly = editing;
        year.value = editing ? button.dataset.planningYear : script.dataset.planningDefaultYear;
        satker.value = editing ? button.dataset.satker : '';
        individu.value = editing ? button.dataset.individu : '';
        title.textContent = editing ? `Atur dokumen ${year.value}` : 'Kelola tahun & dokumen';
        dialog.showModal();
        (editing ? satker : year).focus();
    };
    document.querySelectorAll('[data-planning-year]').forEach(button => button.addEventListener('click', () => show(button, true)));
    document.querySelector('[data-planning-new]')?.addEventListener('click', event => show(event.currentTarget, false));
    dialog.querySelectorAll('[data-planning-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
    dialog.addEventListener('click', event => {
        const bounds = dialog.getBoundingClientRect();
        if (event.target === dialog && (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom)) dialog.close();
    });
    dialog.addEventListener('close', () => trigger?.focus());
    if (script?.dataset.planningError === 'true') dialog.showModal();
})();
