@extends('layouts.app')

@section('content')
@section('body-class', 'planning-design')

<link rel="stylesheet" href="{{ asset('css/sakira-planning-approved.css').'?v=20261009-0924' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-planning-pretty.css').'?v=20261009-0924' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-planning-sasaran.css') }}?v=20261013">
<link rel="stylesheet" href="{{ asset('css/sakira-planning-mockup.css') }}?v=20261015-2">
<link rel="stylesheet" href="{{ asset('css/sakira-planning-document-fix.css') }}?v=20261015-3">
<div class="planning planning-approved"><section class="pa-hero"><div><span class="pa-eyebrow">SAKIRA / PERENCANAAN</span><h1>Perencanaan Kinerja</h1><p>Rencana aksi kegiatan, rencana kinerja, dan perjanjian kinerja.</p></div></section>
@if(session('success'))
    <div class="message" role="status">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="message error" role="alert"><strong>Belum tersimpan:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<a class="ph-documents" href="{{ route('dokumen.index') }}">
<div class="ph-books" aria-hidden="true"><img src="{{ asset('images/sakira-planning-topic-pretty.png') }}" alt=""></div>
<div class="ph-doc-copy"><span class="ph-eyebrow">DOKUMEN &amp; ARSIP</span><h2>Dokumen Perencanaan Kinerja</h2><p>Rencana aksi kegiatan, rencana kinerja, dan perjanjian kinerja.</p></div><span class="ph-doc-arrow" aria-hidden="true">↗</span></a>
<div class="ph-section-heading"><h2>Target Kinerja per Tahun</h2><p>Pilih tahun untuk mengakses sasaran, target satker, dan rencana kinerja individu.</p></div>
<div class="pa-manage-row">
<button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="pa-manage" data-planning-new><span aria-hidden="true">+</span> Kelola tahun &amp; dokumen</button>
</div>
<style>
/* Tombol kelola berada di bawah judul Target Kinerja, rata kanan dan tidak melebar. */
body.sakira-shell.planning-design .planning-approved .pa-manage-row{display:flex;justify-content:flex-end;align-items:center;margin:-5px 3px 14px;}
body.sakira-shell.planning-design .planning-approved .pa-manage-row .pa-manage{display:inline-flex;width:auto;max-width:100%;margin:0;padding:8px 14px;gap:9px;border-radius:999px;white-space:nowrap;}
body.sakira-shell.planning-design .planning-approved .pa-manage-row .pa-manage>span{flex-basis:27px;width:27px;height:27px;font-size:21px;border-radius:9px;}
@media(max-width:600px){body.sakira-shell.planning-design .planning-approved .pa-manage-row{margin:0 2px 12px;}}
</style>
<div class="plan-grid">
@forelse($planningYears->sortBy('year', SORT_NUMERIC) as $planningYear)
<section class="year-card pa-year-{{ ((int) $planningYear->year - 2025) % 4 }}">
<button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="pa-edit" data-planning-year="{{ $planningYear->year }}" data-satker="{{ $planningYear->satker_url }}" data-individu="{{ $planningYear->individu_url }}" aria-label="Atur dokumen tahun {{ $planningYear->year }}">+</button>
<div class="pa-year-art" aria-hidden="true"><img src="{{ asset('images/sakira-planning-topic-pretty.png') }}" alt=""></div>
    <div class="year-top"><div><span class="year-label"><span aria-hidden="true">▦</span> TAHUN KINERJA</span><h2>{{ $planningYear->year }}</h2></div><span class="year-tag">{{ (int) (bool) $planningYear->satker_url + (int) (bool) $planningYear->individu_url }} / 2 dokumen tersedia</span></div>
<a class="ps-sasaran" href="{{ route('target.plan.year', ['year' => $planningYear->year]) }}" aria-label="Buka Sasaran dan Indikator Kinerja tahun {{ $planningYear->year }}">
<span class="ps-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><circle cx="15" cy="17" r="11" stroke="currentColor" stroke-width="1.6"/><circle cx="15" cy="17" r="6" stroke="currentColor" stroke-width="1.6"/><path d="m15 17 12-12m-1 0h-4m4 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></span>
<span class="ps-copy"><small>ARAH &amp; UKURAN KINERJA</small><strong>Sasaran &amp; Indikator Kinerja</strong><span>Lihat rincian sasaran dan indikator tahun {{ $planningYear->year }}</span></span>
<span class="ps-arrow" aria-hidden="true">→</span></a>
<div class="sak-doc-list">
@if(filled($planningYear->satker_url))
<a class="sak-doc-item sak-doc-active" href="{{ $planningYear->satker_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka Target Kinerja Satker {{ $planningYear->year }}">
<span class="sak-doc-symbol" aria-hidden="true">▤</span><span class="sak-doc-detail"><strong>Target Kinerja Satker</strong><small>Buka dokumen tahun {{ $planningYear->year }}</small></span><span class="sak-doc-open" aria-hidden="true">↗</span></a>
@else
<div class="sak-doc-item sak-doc-disabled"><span class="sak-doc-symbol" aria-hidden="true">▤</span><span class="sak-doc-detail"><strong>Target Kinerja Satker</strong><small>Belum tersedia</small></span></div>
@endif
@if(filled($planningYear->individu_url))
<a class="sak-doc-item sak-doc-active" href="{{ $planningYear->individu_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka Rencana dan Target Kinerja Individu {{ $planningYear->year }}">
<span class="sak-doc-symbol" aria-hidden="true">▤</span><span class="sak-doc-detail"><strong>Rencana &amp; Target Kinerja Individu</strong><small>Buka dokumen tahun {{ $planningYear->year }}</small></span><span class="sak-doc-open" aria-hidden="true">↗</span></a>
@else
<div class="sak-doc-item sak-doc-disabled"><span class="sak-doc-symbol" aria-hidden="true">▤</span><span class="sak-doc-detail"><strong>Rencana &amp; Target Kinerja Individu</strong><small>Belum tersedia</small></span></div>
@endif
</div>



</section>
@empty
<p>Belum ada tahun. Gunakan formulir Tambah Tahun di atas.</p>
@endforelse
</div><p class="plan-note">Tautan disimpan di aplikasi. Dokumen dibuka sesuai izin akses Google dari pemiliknya.</p></div>

<dialog class="pa-dialog" id="planning-editor" aria-labelledby="planning-editor-title">
<header><div><span class="pa-eyebrow">DOKUMEN PERENCANAAN</span><h2 id="planning-editor-title">Kelola tahun &amp; dokumen</h2></div><button type="button" class="pa-close" data-planning-close aria-label="Tutup formulir">×</button></header>
<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="pa-form" method="POST" action="{{ route('perencanaan.links.store') }}">
@csrf
<label for="planning-year">Tahun</label><input id="planning-year" name="year" type="number" min="2020" max="2100" value="{{ old('year', date('Y')) }}" required>
<label for="planning-satker">Target Kinerja Satker</label><input id="planning-satker" name="satker_url" type="url" maxlength="2048" value="{{ old('satker_url') }}" placeholder="https://docs.google.com/spreadsheets/d/...">
<label for="planning-individu">Rencana &amp; Target Kinerja Individu</label><input id="planning-individu" name="individu_url" type="url" maxlength="2048" value="{{ old('individu_url') }}" placeholder="https://docs.google.com/spreadsheets/d/...">
<p>Tahun baru akan ditambahkan. Untuk tahun yang sudah ada, tautannya diperbarui. Kolom kosong menonaktifkan tautan dokumen tersebut.</p>
@if($errors->any())<div class="pa-form-errors" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<footer><button type="button" class="pa-cancel" data-planning-close>Batal</button><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit" class="pa-save">Simpan</button></footer>
</form></dialog>
<script src="{{ asset('js/sakira-planning-approved.js') }}" defer data-planning-error="{{ $errors->any() ? 'true' : 'false' }}" data-planning-default-year="{{ date('Y') }}"></script>
@endsection
