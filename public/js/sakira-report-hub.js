document.querySelectorAll('[data-report-dialog]').forEach(button => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.reportDialog);
        if (dialog && !dialog.open) dialog.showModal();
    });
});
document.querySelectorAll('.rh-dialog').forEach(dialog => {
    dialog.querySelectorAll('[data-report-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
    dialog.addEventListener('click', event => {
        const box = dialog.getBoundingClientRect();
        if (event.target === dialog && (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom)) dialog.close();
    });
    if (dialog.hasAttribute('data-report-reopen') && !dialog.open) dialog.showModal();
});
