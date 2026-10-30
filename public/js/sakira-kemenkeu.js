document.querySelectorAll('[data-km-editor]').forEach((button) => {
    const panel = document.getElementById(button.dataset.kmEditor);
    button.addEventListener('click', () => {
        panel.hidden = !panel.hidden;
        button.setAttribute('aria-expanded', String(!panel.hidden));
    });
});
