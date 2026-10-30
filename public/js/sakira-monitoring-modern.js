(() => {
 'use strict';
 document.querySelectorAll('[data-monitor-root]').forEach(root => {
  const buttons = [...root.querySelectorAll('[data-monitor-year]')];
  buttons.forEach(button => button.addEventListener('click', () => {
   buttons.forEach(other => other.setAttribute('aria-pressed', String(other === button)));
   root.querySelectorAll('[data-monitor-panel]').forEach(panel => { panel.hidden = panel.dataset.monitorPanel !== button.dataset.monitorYear; });
   const settings = root.querySelector('[data-monitor-settings]');
   if (settings) { settings.dataset.pmOpen = button.dataset.monitorDialog; settings.setAttribute('aria-label', 'Pengaturan dokumen tahun ' + button.dataset.monitorYear); }
  }));
 });
 document.querySelectorAll('.monitor-modern [data-pm-open]').forEach(button => button.addEventListener('click', () => {
  const dialog = document.getElementById(button.dataset.pmOpen);
  if (dialog && !dialog.open) dialog.showModal();
 }));
 document.querySelectorAll('.monitor-modern dialog').forEach(dialog => {
  dialog.querySelectorAll('[data-pm-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
  dialog.addEventListener('click', event => { const r = dialog.getBoundingClientRect(); if (event.target === dialog && (event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom)) dialog.close(); });
  if (dialog.hasAttribute('data-pm-reopen') && !dialog.open) dialog.showModal();
 });
})();
