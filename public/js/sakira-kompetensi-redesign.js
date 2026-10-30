(() => {
 'use strict';
 document.querySelectorAll('[data-kn-open]').forEach(button => {
  button.addEventListener('click', () => {
   const dialog = document.getElementById(button.dataset.knOpen);
   if (dialog && !dialog.open) dialog.showModal();
  });
 });
 document.querySelectorAll('.kn-dialog [data-kn-close]').forEach(button => {
  button.addEventListener('click', () => button.closest('dialog').close());
 });
 const recover = document.querySelector('.kn-dialog[data-kn-reopen]');
 if (recover && !recover.open) recover.showModal();
})();
