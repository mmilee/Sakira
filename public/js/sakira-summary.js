(() => {
'use strict';
const configNode = document.getElementById('sk-summary-config');
if (!configNode) return;
const config = JSON.parse(configNode.textContent);
const $ = id => document.getElementById(id);
const status = $('sk-status'), year = $('sk-year'), month = $('sk-month');
const dialog = $('sk-settings'), form = $('sk-form');
let timer, activeRequest, generation = 0, interval = 60, revision = '', formBusy = false, exportPaused = false;
const formatter = new Intl.NumberFormat('id-ID', {maximumFractionDigits:2});
const period = () => ({year:Number(year.value), month:Number(month.value), semester:Number($('sk-semester').value)});
async function request(url, options = {}) {
  const response = await fetch(url, {credentials:'same-origin', cache:'no-store', ...options, headers:{Accept:'application/json', 'Content-Type':'application/json', 'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content || '', ...options.headers}});
  let payload;
  try { payload = await response.json(); } catch { throw new Error('Server tidak mengirim data JSON. Periksa login dan pemasangan rute.'); }
  if (!response.ok) { const error = new Error(Object.values(payload.errors || {}).flat().join('\n') || payload.message || `Permintaan gagal (${response.status}).`); error.fields = payload.errors || {}; throw error; }
  return payload;
}
function setCard(key, metric = {}) {
  const node = document.querySelector(`[data-sk-value="${key}"]`);
  if (!node) return;
  const valid = typeof metric.value === 'number' && Number.isFinite(metric.value);
  node.textContent = valid ? formatter.format(metric.value) : '—';
  const unit = document.querySelector(`[data-sk-unit="${key}"]`);
  if (unit && metric.unit !== undefined) unit.textContent = metric.unit || '';
  const note = document.querySelector(`[data-sk-note="${key}"]`);
  if (note) note.textContent = metric.message || metric.scope || 'Sumber belum diatur';
  node.closest('.sk-people-box, .sk-card').toggleAttribute('data-error', Boolean(metric.message));
}
function showWilkers(metric = {}) {
  const rows = metric.breakdown || [];
  document.querySelectorAll('[data-sk-wilker-value]').forEach(node => {
    const row = rows[Number(node.dataset.skWilkerValue)];
    node.textContent = typeof row?.value === 'number' ? formatter.format(row.value) : '—';
  });
  const note = document.getElementById('sk-wilker-note');
  if (note) note.textContent = rows.length === 7 ? 'Jumlah tujuh wilker di atas menjadi total pada kartu Dokumen Kesehatan.' : metric.message || (typeof metric.value === 'number' ? 'Total diambil langsung dari sel sumber. Rincian per wilker tidak tersedia untuk satu sel total.' : 'Atur sumber Dokumen Kesehatan menggunakan satu sel total atau tabel 7 wilker.');
}
function clearCards(message) { Object.keys(config.labels).forEach(key => setCard(key, {message})); showWilkers({message}); }
function render(payload) {
  showWilkers(payload.metrics?.documents || {});
  interval = Number(payload.interval) || 60;
  Object.keys(config.labels).forEach(key => setCard(key, payload.metrics?.[key] || {message:'Sumber belum diatur'}));
  const errors = Object.values(payload.metrics || {}).filter(v => v.message).length;
  status.toggleAttribute('data-error', Boolean(errors));
  if (!payload.configured) status.textContent = 'Sumber ringkasan belum diatur oleh admin.';
  else {
    const time = payload.checked_at ? new Date(payload.checked_at).toLocaleTimeString('id-ID', {timeZone:'Asia/Makassar'}) : '';
    status.textContent = `${errors ? 'Sebagian sumber belum siap' : 'Terhubung'} · diperiksa ${time} WITA · otomatis setiap ${interval / 60} menit`;
  }
}
function schedule() { clearTimeout(timer); timer = setTimeout(refresh, interval * 1000); }
async function refresh() {
  clearTimeout(timer);
  if (document.hidden || exportPaused || dialog?.open) { schedule(); return; }
  const myGeneration = ++generation;
  activeRequest?.abort(); activeRequest = new AbortController();
  const controller = activeRequest;
  const abortTimer = setTimeout(() => controller.abort(), 60000);
  $('sk-refresh').disabled = true;
  try {
    const payload = await request(`${config.data}?${new URLSearchParams(period())}`, {signal:controller.signal});
    if (myGeneration === generation) render(payload);
  } catch (error) {
    if (myGeneration !== generation) return;
    clearCards('Pembaruan gagal. Tekan Perbarui untuk mencoba lagi.');
    status.textContent = error.name === 'AbortError' ? 'Sumber belum merespons dalam 60 detik.' : error.message;
    status.setAttribute('data-error','');
  } finally {
    clearTimeout(abortTimer);
    if (myGeneration === generation) { $('sk-refresh').disabled = false; schedule(); }
  }
}
for (const control of [year, month]) control.addEventListener('change', () => { clearCards('Memuat periode…'); refresh(); });
$('sk-refresh').addEventListener('click', refresh);
document.addEventListener('visibilitychange', () => { if (!document.hidden) refresh(); });
window.addEventListener('sakira:export-freeze', () => { exportPaused = true; activeRequest?.abort(); ++generation; clearTimeout(timer); });
window.addEventListener('sakira:export-resume', () => { exportPaused = false; refresh(); });
if (form) {
  const result = $('sk-result');
  const message = (text, error = false) => { result.textContent = text; result.toggleAttribute('data-error', error); };
  const setBusy = value => { formBusy = value; for (const el of form.querySelectorAll('input,select,button')) el.disabled = value; $('sk-close').disabled = value; };
  let drafts = {}, editingKey = '';
  const averageCells = [...form.querySelectorAll('[data-average-cell]')];
  function updateAverageRange() {
    const fields = averageCells.map(el => el.value.trim().toUpperCase());
    const group = form.querySelector('[data-sk-mapping=average]');
    if (fields.every(v => !v)) return;
    const parsed = fields.map(v => /^([A-Z]{1,2})([1-9][0-9]*)$/.exec(v));
    const valid = parsed.every(Boolean) && new Set(fields).size === 7 && parsed.every(v => v[1] === parsed[0][1] && Number(v[2]) <= 20000);
    averageCells[0].setCustomValidity(valid ? '' : 'Isi 7 alamat sel yang berbeda dalam kolom yang sama, maksimal baris 20000.');
    if (!valid) return;
    const rows = parsed.map(v => Number(v[2])).sort((a,b)=>a-b);
    if (rows[6] - rows[0] > 200) { averageCells[0].setCustomValidity('Jarak tujuh sel maksimal 200 baris.'); return; }
    group.querySelector('[name=range]').value = `${parsed[0][1]}${rows[0]}:${parsed[0][1]}${rows[6]}`;
    group.querySelector('[name=exclude_rows]').value = Array.from({length:rows[6]-rows[0]+1}, (_,i)=>i+rows[0]).filter(n=>!rows.includes(n)).join(',');
  }
  averageCells.forEach(el => el.addEventListener('input', updateAverageRange));
  $('sk-add-year').addEventListener('click', () => {
    const raw = prompt('Masukkan tahun baru (2025–2100):'); if (raw === null) return;
    if (!/^(20\d{2}|2100)$/.test(raw.trim()) || Number(raw) < 2025) { alert('Masukkan tahun antara 2025 dan 2100.'); return; }
    const select = $('sk-edit-year'), value = raw.trim();
    if (![...select.options].some(o=>o.value===value)) select.add(new Option(value,value));
    select.value = value; select.dispatchEvent(new Event('change'));
  });
  const mappings = () => [...form.querySelectorAll('[data-sk-mapping]')];
  function collect() {
    const metrics = {};
    for (const group of mappings()) {
      const metric = {};
      for (const input of group.querySelectorAll('[name]')) metric[input.name] = input.type === 'checkbox' ? input.checked : input.value.trim();
      for (const key of ['range','year_column','month_column']) metric[key] = metric[key].toUpperCase();
      if (['people_target','people','environment'].includes(group.dataset.skMapping)) metric.enabled = false;
      metrics[group.dataset.skMapping] = metric;
    }
    return {charts_enabled:$('sk-charts-enabled').checked,chart_tab:$('sk-chart-tab').value.trim(),url:$('sk-url').value.trim(), interval:Number($('sk-interval').value), metrics, revision, year:Number($('sk-edit-year').value), semester:Number($('sk-edit-semester').value), month:0};
  }
  const defaults = new Map(mappings().map(group => [group.dataset.skMapping, Object.fromEntries([...group.querySelectorAll('[name]')].map(el => [el.name, el.type === 'checkbox' ? false : el.value]))]));
  function syncUnits(group) {
    const input = group.querySelector('[name=unit]'), select = group.querySelector('[data-sk-unit-choice]');
    const known = [...select.options].some(option => option.value !== '__custom' && option.value === input.value);
    select.value = known ? input.value : '__custom';
    input.hidden = known;
  }
  for (const group of mappings()) {
    const select = group.querySelector('[data-sk-unit-choice]'), input = group.querySelector('[name=unit]');
    select.addEventListener('change', () => {
      input.hidden = select.value !== '__custom';
      if (!input.hidden) { input.value = ''; input.focus(); } else input.value = select.value;
      input.dispatchEvent(new Event('input', {bubbles:true}));
    });
  }
  function loadDraft() {
    editingKey = `${$('sk-edit-year').value}-${$('sk-edit-semester').value}`;
    const chartLink = $('sk-chart-settings');
    chartLink.href = chartLink.dataset.template.replace('/2099', '/' + $('sk-edit-year').value) + '?semester=' + $('sk-edit-semester').value;
    const settings = drafts[editingKey] || {};
    $('sk-url').value = settings.url || ''; $('sk-interval').value = settings.interval || 60;
    $('sk-chart-tab').value = settings.chart_tab || 'rekap_Grafik'; $('sk-charts-enabled').checked = settings.charts_enabled ?? false;
    $('sk-save-period').textContent = $('sk-edit-semester').value;
    $('sk-period-months').textContent = $('sk-edit-semester').value === '1' ? 'Januari – Juni' : 'Juli – Desember';
    for (const group of mappings()) {
      const key = group.dataset.skMapping;
      const metric = {...defaults.get(key), ...settings.metrics?.[key]};
      if(key === 'average' && !settings.metrics?.average) Object.assign(metric, Number($('sk-edit-year').value) === 2026 && Number($('sk-edit-semester').value) === 2 ? {enabled:true,tab:'Data Grafik',range:'E6:E14',exclude_rows:'7,8',operation:'average7',unit:'%',number_format:'en'} : {enabled:true,tab:'rekap_Grafik',range:'E2:E11',operation:'average7',unit:'%',number_format:'en'});
      if(key === 'ports' && !settings.metrics?.ports && Number($('sk-edit-year').value) === 2026 && Number($('sk-edit-semester').value) === 2) Object.assign(metric,{enabled:true,tab:'IKK_1',range:'P36:P36',operation:'value',unit:'',number_format:'en',source_url:'https://docs.google.com/spreadsheets/d/1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB/edit'});
      for (const input of group.querySelectorAll('[name]')) {
        if (input.type === 'checkbox') input.checked = !['people_target','people','environment'].includes(key) && Boolean(metric.enabled);
        else if (key === 'documents' && input.name === 'operation') input.value = 'sum7';
        else input.value = metric[input.name] ?? '';
      }
      syncUnits(group);
      if (key === 'average') {
        const match = /^([A-Z]{1,2})([0-9]+):\1([0-9]+)$/.exec(metric.range || '');
        const skips = new Set((metric.exclude_rows || '').split(',').map(Number));
        const cells = match && Number(match[3])-Number(match[2]) <= 200 ? Array.from({length:Number(match[3])-Number(match[2])+1},(_,i)=>i+Number(match[2])).filter(n=>!skips.has(n)).map(n=>match[1]+n) : [];
        averageCells.forEach((el,i)=>{el.value = cells.length===7 ? cells[i] : ''; el.setCustomValidity('');});
      }
    }
    dialog.dispatchEvent(new Event('sk:reset'));
    message(settings.url ? 'Pemetaan untuk semester ini dimuat. Klik Simpan & Terapkan untuk mengaktifkannya.' : 'Semester ini belum diatur. Isi tautan Google Sheets dan pemetaannya.');
  }
  for (const control of [$('sk-edit-year'), $('sk-edit-semester')]) control.addEventListener('change', () => {
    if (editingKey) { const draft = collect(); drafts[editingKey] = draft; }
    loadDraft();
  });
  $('sk-open').addEventListener('click', async () => {
    dialog.showModal(); dialog.querySelectorAll('details.sk-advanced').forEach(el=>el.open=true); document.body.classList.add('sk-settings-open');
    clearTimeout(timer); ++generation; activeRequest?.abort(); $('sk-refresh').disabled = false;
    dialog.dispatchEvent(new Event('sk:reset')); message('Memuat pengaturan…'); setBusy(true);
    try {
      const payload = await request(config.settings, {signal:AbortSignal.timeout(15000)});
      revision = payload.revision; drafts = structuredClone(payload.profiles.profiles);
      for (const key of Object.keys(drafts)) { const yr = key.split('-')[0]; if (![...$('sk-edit-year').options].some(o=>o.value===yr)) $('sk-edit-year').add(new Option(yr,yr)); }
      if (![...$('sk-edit-year').options].some(o=>o.value===String(payload.profiles.active.year))) $('sk-edit-year').add(new Option(payload.profiles.active.year,payload.profiles.active.year));
      $('sk-edit-year').value = year.value;
      $('sk-edit-semester').value = $('sk-semester').value;
      loadDraft();
    } catch (error) { message(error.message, true); revision = ''; }
    finally { setBusy(false); if (!revision) { $('sk-test').disabled = true; $('sk-save').disabled = true; } }
  });
  dialog.addEventListener('close', () => {document.body.classList.remove('sk-settings-open'); schedule();});
  $('sk-close').addEventListener('click', () => dialog.close());
  dialog.addEventListener('cancel', e => { if (formBusy) e.preventDefault(); });
  function validate() {
    // Nilai pemetaan yang belum aktif tidak menghalangi penyimpanan sumber lain.
    updateAverageRange();
    let firstInvalid = null;
    for (const group of mappings()) for (const field of group.querySelectorAll('input:not([type=checkbox])')) {
      const enabled = group.querySelector('[name=enabled]').checked;
      field.disabled = !enabled;
      field.required = enabled && (['tab', 'range'].includes(field.name) || (field.name === 'unit' && !field.hidden));
      if (enabled && !field.checkValidity()) { group.querySelectorAll('details').forEach(detail => detail.setAttribute('open', '')); firstInvalid ||= group.dataset.skMapping; }
    }
    $('sk-chart-tab').required = $('sk-charts-enabled').checked;
    if (!$('sk-url').checkValidity() || !$('sk-chart-tab').checkValidity()) firstInvalid = 'connection';
    if (firstInvalid) dialog.dispatchEvent(new CustomEvent('sk:invalid', {detail:firstInvalid}));
    const valid = form.reportValidity();
    for (const group of mappings()) for (const field of group.querySelectorAll('input')) field.disabled = false;
    return valid;
  }
  async function submit(save) {
    if (formBusy || !validate()) return;
    const body = collect(); setBusy(true); message(save ? 'Memverifikasi dan menyimpan sambungan…' : 'Menguji tab, rentang, dan hasil perhitungan…');
    try {
      const payload = await request(save ? config.save : config.test, {method:save ? 'PUT' : 'POST', body:JSON.stringify(body), signal:AbortSignal.timeout(60000)});
      dialog.dispatchEvent(new CustomEvent('sk:tested', {detail:payload.snapshot || payload}));
      if (save) { render(payload.snapshot); revision = payload.revision; try { sessionStorage.setItem('sakira:save-toast','Semester '+body.semester+' tahun '+body.year+' berhasil diterapkan.'); } catch {} window.location.assign(payload.redirect || window.location.pathname); }
      else {
        const lines = Object.entries(body.metrics).filter(([,m])=>m.enabled).map(([key]) => {
          const metric = payload.metrics[key];
          return `${config.labels[key]}: ${metric.message || `${formatter.format(metric.value)} ${metric.unit || ''}`} `;
        });
        const failed = Boolean(payload.chart_error) || Object.entries(body.metrics).some(([key,m])=>m.enabled && payload.metrics[key]?.message);
        if (body.charts_enabled) lines.push(payload.chart_error || 'Grafik: sumber semester ini berhasil dibaca.');
        message(`${failed ? 'Ada sumber yang perlu diperbaiki.' : 'Uji berhasil. Periksa hasil sebelum menyimpan.'}\n${lines.join('\n')}`, failed);
      }
    } catch (error) { message(error.name === 'TimeoutError' ? 'Uji koneksi melewati batas waktu. Coba lagi.' : error.message, true); const field=Object.keys(error.fields || {})[0]; if (field) dialog.dispatchEvent(new CustomEvent('sk:invalid',{detail:field.startsWith('metrics.') ? field.split('.')[1] : 'connection'})); window.sakiraToast?.('Pengaturan belum tersimpan. Periksa pesan pada formulir.',true); }
    finally { setBusy(false); }
  }
  $('sk-test').addEventListener('click', () => submit(false));
  form.addEventListener('submit', e => { e.preventDefault(); submit(true); });
  // Validasi native dijalankan setelah mengabaikan pemetaan yang tidak aktif.
  form.noValidate = true;
}
refresh();
})();
