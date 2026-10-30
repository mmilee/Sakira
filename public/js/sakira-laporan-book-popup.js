(() => {
 'use strict';
 const dialog = document.getElementById('lr-add-book-dialog');
 if (!dialog) return;
 let opener = null;
 // Dialog berada pada top layer browser, di atas header dan kartu halaman.
 document.querySelectorAll('[data-lr-add-book]').forEach(button => {
  button.addEventListener('click', () => {
   opener = button;
   if (!dialog.open) dialog.showModal();
  });
 });
 dialog.querySelectorAll('[data-lr-book-close]').forEach(button => {
  button.addEventListener('click', () => dialog.close());
 });
 dialog.addEventListener('click', event => {
  const box = dialog.getBoundingClientRect();
  if (event.target === dialog && (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom)) dialog.close();
 });
 dialog.addEventListener('close', () => { if (opener && opener.isConnected) opener.focus(); });
 if (dialog.hasAttribute('data-lr-reopen')) dialog.showModal();
})();
