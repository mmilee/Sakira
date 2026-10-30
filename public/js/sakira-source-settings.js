(() => {
'use strict';
const dialog = document.getElementById('sk-settings');
if (!dialog) return;
const $ = id => document.getElementById(id);
let selected = 'vehicles', tested = null;
const number = new Intl.NumberFormat('id-ID', {maximumFractionDigits:2});
function preview() {
 const metric = tested?.metrics?.[selected === 'automatic' ? 'average' : selected];
 const panel = $('sk-source-preview');
 panel.hidden = !metric || ['overview','wilkers'].includes(selected);
 const ready = $('sk-source-ready');
 if (ready) ready.hidden = !panel.hidden || ['overview','automatic','wilkers'].includes(selected);
 if (!panel.hidden) {
  $('sk-preview-value').textContent = typeof metric.value === 'number' && Number.isFinite(metric.value) ? `${number.format(metric.value)} ${metric.unit || ''}` : '—';
  $('sk-preview-note').textContent = metric.message || 'Sumber semester terpilih';
 }
}
function tab(name) {
 dialog.querySelectorAll('[data-sk-tab]').forEach(button => {
  const active = button.dataset.skTab === name;
  button.setAttribute('aria-selected', String(active)); button.tabIndex = active ? 0 : -1;
 });
 $('sk-connection-panel').hidden = name !== 'connection';
 $('sk-mapping-panel').hidden = name !== 'mapping';
}
function source(key) {
 selected = key;
 tab('mapping');
 dialog.querySelectorAll('[data-sk-mapping]').forEach(group => {group.hidden = group.dataset.skMapping !== key;});
 dialog.querySelectorAll('[data-sk-info]').forEach(group => {group.hidden = group.dataset.skInfo !== key;});
 dialog.querySelectorAll('.sk-source-nav [data-sk-source]').forEach(button => button.setAttribute('aria-pressed',String(button.dataset.skSource === key)));
 $('sk-wilker-settings').hidden = key !== 'wilkers';
 preview();
}
dialog.querySelectorAll('[data-sk-source]').forEach(button => button.addEventListener('click', () => source(button.dataset.skSource)));
dialog.querySelectorAll('[data-sk-tab]').forEach(button => {
 button.addEventListener('click', () => tab(button.dataset.skTab));
 button.addEventListener('keydown', event => {
  if (!['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
  event.preventDefault();
  const name = event.key === 'Home' ? 'connection' : event.key === 'End' ? 'mapping' : button.dataset.skTab === 'mapping' ? 'connection' : 'mapping';
  tab(name); $(`sk-tab-${name}`).focus();
 });
});
$('sk-change-connection').addEventListener('click', () => {tab('connection'); $('sk-url').focus();});
$('sk-cancel').addEventListener('click', () => dialog.close());
dialog.addEventListener('sk:reset', () => {tested = null; $('sk-connection-status').textContent='Belum diuji'; source('vehicles'); const body = dialog.querySelector('.sk-dialog-body'); if (body) body.scrollTop = 0;});
dialog.addEventListener('sk:invalid', event => {event.detail === 'connection' ? tab('connection') : source(event.detail);});
dialog.addEventListener('sk:tested', event => {
 tested = event.detail;
 const failed = Object.values(tested.metrics || {}).some(metric => metric.message);
 $('sk-connection-status').textContent = failed ? 'Periksa hasil uji' : 'Uji berhasil';
 preview();
});
$('sk-form').addEventListener('input', () => {
 tested = null; preview(); $('sk-connection-status').textContent = 'Belum diuji';
});
source('vehicles');
})();
