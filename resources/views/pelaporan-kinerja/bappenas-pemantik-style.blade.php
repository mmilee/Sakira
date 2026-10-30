@extends('layouts.app')
@section('content')
<?php
$pkmAdmin = auth()->user() && auth()->user()->can('manage-kinerja');
$pkmYears = [];
foreach ($years as $item) $pkmYears[] = $item;
usort($pkmYears, fn ($a, $b) => (int) $a->year <=> (int) $b->year);
$pkmPreferred = (int) old('year', request('year', date('Y')));
$pkmSelected = isset($pkmYears[0]) ? (int) $pkmYears[0]->year : null;
foreach ($pkmYears as $item) if ((int) $item->year === $pkmPreferred) $pkmSelected = $pkmPreferred;
$pkmAppearance = [];
$pkmDefaults = ['title' => 'Dokumen Pemantauan Bappenas', 'description' => 'Dokumen pemantauan dan evaluasi capaian kinerja untuk mendukung pelaporan yang terarah dan berkelanjutan.'];
$pkmIcon = static function ($name) {
    $paths = [
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'gear' => '<path d="m9 3-1 3-3 1 1 3-2 2 2 2-1 3 3 1 1 3h6l1-3 3-1-1-3 2-2-2-2 1-3-3-1-1-3Z"/><circle cx="12" cy="12" r="3"/>',
        'edit' => '<path d="m16 3 5 5-12 12-6 1 1-6Z M14 5l5 5"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="16" rx="3"/><path d="M8 3v4m8-4v4M4 11h16m-11 4h2m3 0h2m-7 3h2"/>',
        'arrow' => '<path d="M6 18 18 6M6 6h12v12"/>',
        'chevron' => '<path d="m6 9 6 6 6-6"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$name] ?? '').'</svg>';
};
?>
<link rel="stylesheet" href="<?= e(asset('css/sakira-bappenas-pemantik.css')) ?>?v=20261020-1">
<section class="pkm-page" data-pkm-root>
<header class="pkm-hero" style="--pkm-photo:url('<?= e(asset('images/sakira-bappenas-desk.png')) ?>')"><div><small>SAKIRA / PELAPORAN KINERJA</small><h1>Monev Bappenas</h1><p>Pemantauan dan evaluasi capaian kinerja</p></div></header>
<?php if (session('bappenas_status')): ?>
<p class="pkm-feedback" role="status"><?= e(session('bappenas_status')) ?></p>
<?php endif; ?>
<?php if ($errors->any()): ?>
<div class="pkm-feedback pkm-error" role="alert"><strong>Perubahan belum tersimpan.</strong><ul><?php foreach ($errors->all() as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<div class="pkm-toolbar">
<nav class="pkm-years" aria-label="Pilih tahun Bappenas">
<?php foreach ($pkmYears as $item): $itemYear = (int) $item->year; ?>
<button type="button" data-pkm-year="<?= e($itemYear) ?>" aria-controls="pkm-year-<?= e($itemYear) ?>" aria-pressed="<?= $itemYear === $pkmSelected ? 'true' : 'false' ?>"><?= e($itemYear) ?></button>
<?php endforeach; ?>
</nav>
<div class="bp-shortcut"><a href="<?= e(route('pelaporan.bappenas.2025')) ?>">Capaian Tahun 2025 ↗</a></div>
<?php if ($pkmAdmin): ?>
<div class="pkm-actions" aria-label="Pengaturan Bappenas khusus admin">
<button type="button" data-pkm-open="pkm-add"><?= $pkmIcon('plus') ?> Tambah tahun</button>
<button type="button" data-pkm-edit title="Pengaturan tautan" aria-label="Pengaturan tautan tahun <?= e($pkmSelected) ?>" data-pkm-open="pkm-edit-<?= e($pkmSelected) ?>" <?= $pkmSelected === null ? 'disabled' : '' ?>><?= $pkmIcon('gear') ?></button>
</div>
<?php endif; ?>
</div>
<?php foreach ($pkmYears as $item):
$itemYear = (int) $item->year;
$copy = array_replace($pkmDefaults, $pkmAppearance[(string) $itemYear] ?? []);
$url = trim((string) ($item->url ?? ''));
if (!(filter_var($url, FILTER_VALIDATE_URL) && parse_url($url, PHP_URL_SCHEME) === 'https' && in_array(strtolower(parse_url($url, PHP_URL_HOST) ?? ''), ['docs.google.com','drive.google.com'], true) && !isset(parse_url($url)['user']) && !isset(parse_url($url)['pass']) && !isset(parse_url($url)['port']))) $url = '';
?>
<article class="pkm-document" id="pkm-year-<?= e($itemYear) ?>" data-pkm-panel="<?= e($itemYear) ?>" <?= $itemYear !== $pkmSelected ? 'hidden' : '' ?>>
<?php if ($url !== ''): ?>
<a class="pkm-photo" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen Bappenas tahun <?= e($itemYear) ?> di tab baru">
<?php else: ?>
<div class="pkm-photo">
<?php endif; ?>
<img src="<?= e(asset('images/sakira-bappenas-desk.png')) ?>" alt="Buku laporan, kalkulator, dan dokumen pemantauan capaian kinerja" width="1536" height="1024">
<span class="pkm-photo-caption"><?= $url !== '' ? 'Klik gambar untuk membuka dokumen ↗' : 'Tautan dokumen belum ditambahkan' ?></span>
<?php if ($url !== ''): ?><span class="pkm-external"><?= $pkmIcon('arrow') ?></span><?php endif; ?>
<?php if ($url !== ''): ?></a><?php else: ?></div><?php endif; ?>
<div class="pkm-copy"><small class="pkm-eyebrow">DOKUMEN PEMANTAUAN</small><h2><?= e($copy['title']) ?></h2><p class="pkm-institution">BKK Kelas I Banjarmasin</p><span class="pkm-year-badge"><?= $pkmIcon('calendar') ?> Tahun <?= e($itemYear) ?></span><p class="pkm-description"><?= e($copy['description']) ?></p>
<?php if ($url === ''): ?><div class="pkm-deadline"><span class="pkm-calendar">i</span><span>Tautan belum tersedia</span></div><?php endif; ?>
</div>
</article>
<?php endforeach; ?>
<?php if (!$pkmYears): ?><p class="pkm-feedback">Belum ada tahun pelaporan. Admin dapat memilih Tambah tahun.</p><?php endif; ?>
<div class="pkm-info-grid">
<details><summary><span class="pkm-info-icon">i</span><span><strong>Tentang Bappenas</strong><small>Informasi pemantauan kinerja.</small></span><?= $pkmIcon('chevron') ?></summary><div class="pkm-info-body"><p>e-Monev Bappenas menjadi sarana pelaporan realisasi hasil pemantauan rencana kerja Kementerian/Lembaga secara triwulanan.</p><p>Pemantauan mendukung evaluasi pelaksanaan rencana pembangunan, pencapaian target, serta integrasi data pusat dan daerah.</p></div></details>
<details><summary><span class="pkm-info-icon"><?= $pkmIcon('arrow') ?></span><span><strong>Cara mengakses</strong><small>Panduan membuka dokumen.</small></span><?= $pkmIcon('chevron') ?></summary><div class="pkm-info-body"><ol><li>Pilih tahun pelaporan di atas.</li><li>Klik gambar untuk membuka dokumen di tab baru.</li><li>Jika Google meminta akses, gunakan akun yang memiliki izin pada dokumen tersebut.</li></ol><?php if ($pkmAdmin): ?><p>Klik ikon pengaturan untuk mengubah tautan dokumen pada tahun yang dipilih.</p><?php endif; ?></div></details>
</div>
<a class="pkm-back" href="<?= e(route('pelaporan.laporan.index')) ?>">← Pelaporan Kinerja</a>
<?php if ($pkmAdmin): ?>
<?php
$pkmDialogs = [['year' => null, 'mode' => 'create', 'url' => null]];
foreach ($pkmYears as $item) {
    $pkmDialogs[] = ['year' => (int) $item->year, 'mode' => 'update', 'url' => $item->url];
}
foreach ($pkmDialogs as $dialog):
$isNew = $dialog['mode'] === 'create'; $isEdit = $dialog['mode'] === 'update';
$dialogYear = $dialog['year'];
$dialogId = $isNew ? 'pkm-add' : 'pkm-edit-'.$dialogYear;
$reopen = $errors->any() && old('action') === $dialog['mode'] && ($isNew || (int) old('year') === $dialogYear);
$copy = array_replace($pkmDefaults, $pkmAppearance[(string) $dialogYear] ?? []);
?>
<dialog class="pkm-dialog" id="<?= e($dialogId) ?>" aria-labelledby="<?= e($dialogId) ?>-title" <?= $reopen ? 'data-pkm-reopen' : '' ?>>
<form action="<?= e(route('pelaporan.bappenas.links.store')) ?>" method="POST">
<?= csrf_field() ?>
<input type="hidden" name="action" value="<?= e($dialog['mode']) ?>">
<header><div><small>KHUSUS ADMIN</small><h2 id="<?= e($dialogId) ?>-title"><?= $isNew ? 'Tambah tahun' : 'Edit dokumen '.e($dialogYear) ?></h2></div><button type="button" data-pkm-close aria-label="Tutup pengaturan">×</button></header>
<div class="pkm-dialog-body">
<?php if ($isNew): ?>
<label for="pkm-new-year">Tahun</label><input id="pkm-new-year" type="number" name="year" min="2025" max="2099" value="<?= e($reopen ? old('year') : '') ?>" placeholder="2030" required>
<?php else: ?>
<input type="hidden" name="year" value="<?= e($dialogYear) ?>">
<?php endif; ?>
<label for="<?= e($dialogId) ?>-url">Tautan Google Drive / Sheets</label><input id="<?= e($dialogId) ?>-url" type="url" name="url" maxlength="2048" value="<?= e($reopen ? old('url') : ($dialog['url'] ?? '')) ?>" placeholder="https://docs.google.com/spreadsheets/d/…"><p>Gambar dokumen akan membuka tautan ini. Kosongkan untuk menonaktifkan tautan.</p>

</div><footer><button type="button" data-pkm-close>Batal</button><button type="submit" class="pkm-save"><?= $isNew ? 'Tambah tahun' : 'Simpan perubahan' ?></button></footer>
</form></dialog>
<?php endforeach; ?>
<?php endif; ?>
</section>
<script src="<?= e(asset('js/sakira-bappenas-pemantik.js')) ?>?v=20261020-1" defer></script>
@endsection
