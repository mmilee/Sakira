(() => {
 'use strict';
 const bindDialog = (dialogId, openId, closeSelector) => {
  const dialog = document.getElementById(dialogId);
  const open = document.getElementById(openId);
  if (!dialog) return;
  if (open) open.addEventListener('click', () => { if (!dialog.open) dialog.showModal(); });
  dialog.querySelectorAll(closeSelector).forEach(button => button.addEventListener('click', () => dialog.close()));
  if (dialog.dataset.autoOpen === '1' && !dialog.open) dialog.showModal();
 };
 bindDialog('yk-settings', 'yk-settings-open', '[data-yk-close]');
 bindDialog('yk-year-dialog', 'yk-year-open', '[data-yk-year-close]');
})();
