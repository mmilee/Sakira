(() => {
  'use strict';
  const dialog = document.getElementById('sm-link-dialog');
  document.querySelectorAll('[data-sm-sheet-actions]').forEach(actions => {
    actions.addEventListener('click', event => event.stopPropagation());
    actions.addEventListener('keydown', event => event.stopPropagation());
  });
  if (!dialog) return;
  const open = () => { if (!dialog.open) dialog.showModal(); };
  document.querySelectorAll('[data-sm-link-open]').forEach(button => button.addEventListener('click', open));
  dialog.querySelectorAll('[data-sm-link-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
  dialog.querySelector('form').addEventListener('submit', () => {
    const save = dialog.querySelector('[type=submit]');
    save.disabled = true; save.textContent = 'Membaca Google Sheets…';
  });
  if (dialog.dataset.reopen === '1') open();
})();
