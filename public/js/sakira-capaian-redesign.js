(() => {
 'use strict';
 const dialog = document.getElementById('yk-settings');
 const open = document.getElementById('yk-settings-open');
 if (!dialog || !open) return;
 const show = () => { if (!dialog.open) dialog.showModal(); };
 open.addEventListener('click', show);
 dialog.querySelectorAll('[data-yk-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
 if (dialog.dataset.autoOpen === '1') show();
})();
