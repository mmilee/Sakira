@extends('layouts.app')
@section('body-class', 'capaian-design')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-pengukuran.css') }}"><link rel="stylesheet" href="{{ asset('css/sakira-capaian.css') }}"><link rel="stylesheet" href="{{ asset('css/sakira-live-charts.css') }}"><link rel="stylesheet" href="{{ asset('css/sakira-capaian-design.css') }}"><link rel="stylesheet" href="{{ asset('css/sakira-capaian-cell-map.css') }}?v=20261218-cell-map-1">
<link rel="stylesheet" href="{{ asset('css/sakira-semester-choice.css') }}">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-tables.css') }}?v=20261013">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-premium.css') }}?v=20261014-1133">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-years.css').'?v=20261025' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-source-modal.css') }}?v=20261218-cell-map-1">
<div class="cd-workspace {{ !$semester ? 'sc-workspace' : '' }}">
@if(!$semester)
@include('target.capaian-semester-choice')
@include('target.capaian-explanation')
@else
<header class="cd-header"><div><a class="cd-breadcrumb" href="{{ route('capaian.berkala') }}">Pengukuran Kinerja / Capaian Berkala</a><h1>Capaian Kinerja {{ $year }}</h1><p>Pemantauan capaian indikator per semester.</p></div>
<nav class="cd-controls" aria-label="Pilihan tahun dan semester"><form action="{{ route('capaian.berkala') }}" class="cd-year-form"><label for="cd-year">Tahun</label><select id="cd-year" aria-label="Pilih tahun">@foreach(range(2025, max(2029, $year)) as $optionYear)<option value="{{ route('capaian.year', ['year' => $optionYear, 'semester' => $semester ?? 1]) }}" @selected($optionYear === $year)>{{ $optionYear }}</option>@endforeach</select><button type="submit" class="cd-go">Semua tahun</button></form><div class="cd-semesters"><a href="{{ route('capaian.year', ['year' => $year, 'semester' => 1]) }}" class="{{ $semester === 1 ? 'is-active' : '' }}" @if($semester === 1) aria-current="page" @endif>Semester I</a><a href="{{ route('capaian.year', ['year' => $year, 'semester' => 2]) }}" class="{{ $semester === 2 ? 'is-active' : '' }}" @if($semester === 2) aria-current="page" @endif>Semester II</a></div>@can('manage-kinerja')<details class="cs-more"><summary aria-label="Opsi pengaturan admin" title="Opsi admin">⋮</summary><div class="cs-more-menu"><button type="button" class="cd-source-link" aria-haspopup="dialog" aria-controls="cd-source">⚙ Atur Sumber <span class="cp-admin">Admin</span></button></div></details>@endcan</nav></header>
@endif
@if(session('success'))<div class="pm-notice" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="pm-notice pm-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if(!$semester)<section class="sc-intro"><span class="sc-info" aria-hidden="true">i</span><div><h2>Target, realisasi, dan indikator</h2><p>Capaian membandingkan hasil pelaksanaan kegiatan dengan target. Tiap semester memiliki sumber data tersendiri.</p></div></section>
<div class="sc-semesters">
@foreach([1 => ['I', 'Januari – Juni'], 2 => ['II', 'Juli – Desember']] as $number => $period)
<a class="sc-card" href="{{ route('capaian.year', ['year' => $year, 'semester' => $number]) }}">
<img src="{{ asset('images/sakira-semester-calendar.svg') }}" alt="" width="144" height="144">
<div><span class="sc-eyebrow">CAPAIAN KINERJA {{ $year }}</span><h2>Semester {{ $period[0] }}</h2><p>{{ $period[1] }}</p></div><span class="sc-arrow" aria-hidden="true">→</span>
</a>
@endforeach
</div>
<p class="sc-hint">Pilih semester untuk melihat data indikator.</p>
<a class="sc-back" href="{{ route('capaian.berkala') }}">← Capaian Kinerja Berkala</a>
@else

@if($source)
<div class="pm-panel live-toolbar"><div><strong class="cp-status-title">Status sinkronisasi</strong><p id="live-status" class="live-status live-warning" role="status">Mencoba membaca data Google Sheets…</p></div>@can('manage-kinerja')<div class="live-toolbar-actions"><button type="button" class="pm-button" id="open-cell-map">⚙ Pemetaan Sel</button><button type="button" class="pm-button" id="refresh-live">↻ Perbarui data</button></div>@endcan</div>
<div class="cg-tables">
<section class="cg-group cp-entry"><header class="cp-section-head"><div class="cp-section-title"><span class="cp-icon" aria-hidden="true">✚</span><div><span class="cp-eyebrow">01 · PROGRAM</span><h2>Program Sistem Ketahanan Kesehatan</h2></div></div></header><details class="cp-goal" open><summary>Sasaran kegiatan</summary><p>Meningkatnya Pintu Masuk yang Melaksanakan Deteksi Penyakit dan Faktor Risiko Kesehatan Berpotensi KLB / Wabah</p></details><div id="live-table-entry" class="live-table-wrap"></div></section>
<details class="cg-group cp-ports" open><summary>02 · Rincian Capaian per Pelabuhan &amp; Bandara</summary><div id="live-table-ports" class="live-table-wrap"></div></details>
<section class="cg-group cp-management"><header class="cp-section-head"><div class="cp-section-title"><span class="cp-icon" aria-hidden="true">▤</span><div><span class="cp-eyebrow">03 · PROGRAM</span><h2>Program Dukungan Manajemen</h2></div></div></header><details class="cp-goal" open><summary>Sasaran kegiatan</summary><p>Meningkatnya Kualitas Layanan Dukungan Manajemen dan Pelaksanaan Tugas Teknis Lainnya</p></details><div id="live-table-management" class="live-table-wrap"></div></section>

</div>
@php
    $liveConfig = ['initial' => $initialChart, 'endpoint' => route('capaian.data', ['year' => $year, 'semester' => $semester])];
@endphp
<script type="application/json" id="live-chart-config">{!! json_encode($liveConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script><script type="module" src="{{ asset('js/sakira-capaian-premium.js') }}?v=20261218-cell-map-1"></script>
@else<div class="pm-panel"><h2>Sumber grafik belum diatur</h2><p class="pm-note">Sumber data semester ini belum tersedia. Admin dapat mengaturnya melalui Atur sumber. Data semester lain tidak akan digunakan sebagai pengganti.</p></div>@endif
@can('manage-kinerja')
<dialog id="cd-source" class="cs-source-dialog" aria-labelledby="cs-source-title" data-auto-open="{{ $errors->any() ? 'true' : 'false' }}">
<header class="cs-source-heading"><span class="cs-source-icon" aria-hidden="true">⚙</span><div><h2 id="cs-source-title">Atur Sumber</h2><p>Google Sheets · Tahun &amp; semester</p></div><button type="button" class="cs-source-close" data-source-close aria-label="Tutup pengaturan">×</button></header>
<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot method="POST" action="{{ route('capaian.source.store') }}">@csrf<div class="pc-fields"><label>Tahun<input type="number" name="year" value="{{ old('year', $year) }}" min="2020" max="2100" required></label><label>Semester<select name="semester"><option value="1" @selected((int) old('semester', $semester) === 1)>Semester I</option><option value="2" @selected((int) old('semester', $semester) === 2)>Semester II</option></select></label><label class="pc-full">Tautan Google Sheets<input type="url" name="sheet_url" value="{{ old('sheet_url', $source ? 'https://docs.google.com/spreadsheets/d/'.$source->spreadsheet_id.'/edit' : '') }}" maxlength="2048" required></label><label class="pc-full">Nama tab rekap grafik<input name="sheet_name" value="{{ old('sheet_name', $source->sheet_name ?? 'rekap_Grafik') }}" maxlength="100" required></label></div><p class="pm-note">Gunakan tab dan tautan yang sesuai dengan semester. Untuk NV9 Semester II 2026, pilih tab Data Grafik; rincian absolute dibaca dari Rekap S - II.</p><footer class="cs-source-actions"><button type="button" data-source-close class="cs-source-cancel">Batal</button><button type="submit" class="cs-source-save">Simpan sumber</button></footer></form></dialog>

<dialog id="cell-map-dialog" class="cell-map-dialog" aria-labelledby="cell-map-title">
 <header class="cell-map-head"><div><span class="cell-map-kicker">KONFIGURASI DATA</span><h2 id="cell-map-title">Pemetaan Sel Google Sheets</h2><p>Nama indikator/wilayah dan nilainya seluruhnya dibaca langsung dari alamat sel Google Sheets.</p></div><button type="button" data-cell-map-close aria-label="Tutup">×</button></header>
 <div class="cell-map-body">
  <div class="cell-map-note">Isi alamat sel Google Sheets. Contoh: B6 untuk nama indikator/wilayah, C6 untuk target, D6 untuk realisasi, dan E6 untuk capaian. Tidak perlu mengisi nama secara terpisah.</div>
  <section class="cell-map-group"><header><h3>01 · Program Sistem Ketahanan Kesehatan</h3><button type="button" data-add-map="entry">＋ Tambah Indikator</button></header><div data-map-list="entry"></div></section>
  <section class="cell-map-group"><header><h3>02 · Rincian Capaian per Pelabuhan &amp; Bandara</h3><button type="button" data-add-map="ports">＋ Tambah Wilayah</button></header><div data-map-list="ports"></div></section>
  <section class="cell-map-group"><header><h3>03 · Program Dukungan Manajemen</h3><button type="button" data-add-map="management">＋ Tambah Indikator</button></header><div data-map-list="management"></div></section>
 </div>
 <footer class="cell-map-foot"><span id="cell-map-status" role="status"></span><button type="button" data-cell-map-close class="cell-map-cancel">Batal</button><button type="button" id="cell-map-save" class="cell-map-save">Simpan Pemetaan</button></footer>
</dialog>
<script type="application/json" id="cell-map-config">{!! json_encode(['year'=>$year,'semester'=>$semester,'endpoint'=>route('capaian.cell-mappings.store'),'csrf'=>csrf_token(),'mapping'=>$cellMappings ?? ['entry'=>[],'ports'=>[],'management'=>[]]], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) !!}</script>
@endcan
<p class="pm-notice pm-note">Saat halaman terbuka, data diperiksa setiap satu menit. Google dapat memerlukan waktu untuk menghitung dan memperbarui hasil. Grafik capaian periode ini ditampilkan pada Dashboard; tabel di sini memakai sumber semester yang sama.</p>
@endif
</div>
<script src="{{ asset('js/sakira-capaian-cell-map.js') }}?v=20261218-cell-map-1" defer></script>
<script src="{{ asset('js/sakira-capaian-design.js') }}?v=20261218-cell-map-1" defer></script>
<script src="{{ asset('js/sakira-capaian-source-modal.js') }}?v=20261218-cell-map-1" defer></script>
@endsection
