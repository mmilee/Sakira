(() => {
const dialog = document.getElementById('target-plan-editor');
if (!dialog) return;
const script = document.querySelector('[data-current-year]');
const year = document.getElementById('tp-year');
const sasaran = document.getElementById('tp-sasaran');
const title = document.getElementById('target-dialog-title');
let trigger = null;
const show = (button, newYear) => {
 trigger = button;
 dialog.querySelector('form').reset();
 year.value = newYear ? Math.min(2100, Number(script.dataset.currentYear) + 1) : script.dataset.currentYear;
 sasaran.value = button.dataset.sasaran || '';
 title.textContent = newYear ? 'Tambah Tahun & Target' : 'Tambah Sasaran & Indikator';
 dialog.showModal();
 (newYear ? year : sasaran).focus();
};
document.querySelectorAll('[data-target-new-year]').forEach(button => button.addEventListener('click', () => show(button, true)));
document.querySelectorAll('[data-target-add]').forEach(button => button.addEventListener('click', () => show(button, false)));
dialog.querySelectorAll('[data-target-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
dialog.addEventListener('click', event => {
 const rect = dialog.getBoundingClientRect();
 if (event.target === dialog && (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom)) dialog.close();
});
dialog.addEventListener('close', () => trigger?.focus());
if (script.dataset.hasErrors === 'true') dialog.showModal();
})();
