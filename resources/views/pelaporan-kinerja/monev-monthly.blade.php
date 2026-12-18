@extends('layouts.app')
@section('content')
@php
$admin=auth()->user() && auth()->user()->can('manage-kinerja');
$months=[1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$groups=$documents->groupBy('month');
$conversation=[
'pemantik'=>['PEMANTIK membantu pemantauan dan evaluasi kinerja program kesehatan.','Pilih tahun untuk membuka data tahunan, atau buka bulan untuk melihat dokumen PDF.'],
'bappenas'=>['Monev Bappenas membantu pemantauan dan evaluasi pelaksanaan rencana pembangunan.','Dokumen tahunan dan laporan bulanan tersusun sesuai periode yang dipilih.'],
'kemenkeu'=>['Monev Kemenkeu membantu pemantauan anggaran dan kinerja keuangan.','Pilih tahun dan bulan untuk mengakses data serta dokumen pendukungnya.']
][$module];
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-monev-monthly.css') }}?v=20261112-cover-raw-response-10">
<section class="mm-page" data-mm-root data-year="{{ $year }}" data-month="{{ $month }}" data-label="{{ $meta['label'] }}" data-pdf-module="{{ asset('js/pdfjs/pdf.js') }}" data-pdf-worker="{{ asset('js/pdfjs/pdf.worker.js') }}">
<header class="mm-hero mm-hero-conversation" style="--photo:url('{{ asset('images/'.$meta['image']) }}')"><small>SAKIRA / PELAPORAN KINERJA</small><h1>{{ $meta['title'] }}</h1><p>{{ $meta['description'] }}</p>
<div class="mm-conversation" data-mm-conversation data-male="{{ $conversation[0] }}" data-female="{{ $conversation[1] }}"><div class="mm-face-stack" aria-hidden="true"><span class="mm-face mm-male is-speaking"></span><span class="mm-face mm-female"></span></div><div class="mm-speech"><p>{{ $conversation[0] }}</p></div></div></header>
@if(session('monthly_status'))<p class="mm-feedback" role="status">{{ session('monthly_status') }}</p>@endif
@if($errors->any())<div class="mm-feedback mm-error" role="alert"><strong>Belum tersimpan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="mm-two-columns">
<section class="mm-annual mm-panel" aria-labelledby="mm-annual-heading">
<header class="mm-panel-heading"><span class="mm-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 3h8l4 4v14H6zM14 3v5h4M9 12h6m-6 4h6"/></svg></span><h2 id="mm-annual-heading">Dokumen Tahunan</h2>@if($admin)<button class="mm-action-primary" type="button" data-mm-open="mm-add-year"><span aria-hidden="true">＋</span> Tambah Tahun</button>@endif</header>
<nav class="mm-years" aria-label="Pilih tahun">@foreach($years as $y)<a href="{{ route($meta['route'],['year'=>$y]) }}" @if($y===$year) aria-current="page" @endif>{{ $y }}</a>@endforeach</nav>
<div class="mm-annual-photo"><img src="{{ asset('images/'.$meta['image']) }}" alt="Sampul dokumen tahunan {{ $meta['label'] }}">
@if($admin)<button class="mm-annual-edit" type="button" data-mm-open="mm-annual-settings" aria-label="Edit tautan tahunan {{ $year }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15z"/></svg><span>Edit Tautan</span></button>@endif
@if($annualUrl)<a class="mm-annual-link" href="{{ $annualUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka tautan dokumen tahunan {{ $year }}" title="Buka dokumen tahunan {{ $year }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M14 3h7v7M21 3l-11 11M10 4H4v16h16v-6"/></svg></a>@endif
</div>
<div class="mm-annual-copy"><p>{{ $meta['description'] }}</p>@if($module==='pemantik')<small class="mm-deadline"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4m8-4v4M4 10h16m-11 4h2m2 0h2m-6 3h2m2 0h2"/></svg><span>Tanggal 1–10 setiap bulan</span></small>@endif
@if(!$annualUrl)<small>Tautan tahunan belum tersedia.</small>@endif

</div></section>
<section class="mm-monthly mm-panel" aria-labelledby="mm-monthly-heading">
<header class="mm-panel-heading"><span class="mm-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4m8-4v4M4 10h16m-11 4h2m2 0h2m-6 3h2m2 0h2"/></svg></span><h2 id="mm-monthly-heading">Dokumen Bulanan</h2><span class="mm-badge">{{ $year }}</span></header>
@if(!$available)<p role="status">Dokumen bulanan belum tersedia.@if($admin) Jalankan migrasi pembaruan terlebih dahulu.@endif</p>@endif
<div class="mm-semesters">
@foreach([1=>'I',2=>'II'] as $semesterNumber=>$semesterLabel)
<section class="mm-semester" aria-labelledby="mm-semester-{{ $semesterNumber }}">
<h3 id="mm-semester-{{ $semesterNumber }}" class="mm-semester-heading"><span>Semester {{ $semesterLabel }}</span></h3>
<div class="mm-month-grid">
@foreach(array_slice($months,($semesterNumber-1)*6,6,true) as $n=>$name)
<details class="mm-month-group" name="monev-months" data-mm-month="{{ $n }}" @if($month===$n) open @endif><summary><span class="mm-month-calendar" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4m8-4v4M4 10h16m-11 4h2m2 0h2m-6 3h2m2 0h2"/></svg></span><span class="mm-month-name">{{ $name }}</span><svg class="mm-month-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary><div class="mm-month-documents">
@forelse($groups->get($n,collect()) as $doc)
<article class="mm-document">
@if($admin)<div class="mm-card-actions">
<button type="button" class="mm-edit" aria-label="Ubah {{ $doc->title }}" title="Edit dokumen" data-mm-edit data-id="{{ $doc->id }}" data-title="{{ $doc->title }}" data-description="{{ $doc->description }}" data-date="{{ $doc->document_date ?? '' }}" data-month="{{ $n }}">✎</button>
<form method="POST" action="{{ route('monev.monthly.destroy',['module'=>$module,'document'=>$doc->id]) }}" onsubmit="return confirm('Hapus dokumen {{ addslashes($doc->title) }}? File PDF dan sampulnya juga akan dihapus.');">@csrf @method('DELETE')
<button type="submit" class="mm-delete" aria-label="Hapus {{ $doc->title }}" title="Hapus dokumen"><svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 2-1 14H6L5 6m4 4v6m6-6v6"/></svg></button></form></div>@endif
<a href="{{ route('monev.monthly.file',['module'=>$module,'document'=>$doc->id,'kind'=>'pdf']) }}" target="_blank" rel="noopener noreferrer" aria-label="Buka PDF {{ $doc->title }}"><div class="mm-cover"><img
    loading="lazy"
    decoding="async"
    src="{{ $doc->cover_path ? route('monev.monthly.file',['module'=>$module,'document'=>$doc->id,'kind'=>'cover']).'?v='.rawurlencode((string)$doc->cover_path).'&r=raw-image-20261112' : asset('images/sakira-monthly-cover.svg') }}"
    alt="Sampul {{ $doc->title }}"
    data-pdf-url="{{ route('monev.monthly.file',['module'=>$module,'document'=>$doc->id,'kind'=>'pdf']) }}"
    data-cover-needs-render="{{ $doc->cover_path ? '0' : '1' }}"
    width="589"
    height="900"
></div><div class="mm-nameplate"><h3>{{ $doc->title }}</h3><span>{{ !empty($doc->document_date) ? \Carbon\Carbon::parse($doc->document_date)->locale('id')->translatedFormat('j F Y') : ($months[$n].' '.$year) }}</span></div></a>
@if($doc->description)<details class="mm-description"><summary>Deskripsi</summary><p>{{ $doc->description }}</p></details>@endif
</article>
@empty<p class="mm-empty">Belum ada PDF.</p>@endforelse
@if($admin && $available)<button class="mm-new-cover" type="button" data-mm-add data-month="{{ $n }}" aria-label="Tambah PDF {{ $name }}"><span aria-hidden="true">+</span><small>Tambah PDF</small></button>@endif
</div></details>
@endforeach
</div></section>
@endforeach
</div></section></div>
@if($admin)
<dialog data-sakira-motion="off" id="mm-document-dialog" class="mm-dialog" aria-labelledby="mm-dialog-title"><form id="mm-document-form" method="POST" action="{{ route('monev.monthly.save',['module'=>$module]) }}" enctype="multipart/form-data">@csrf
<header><h2 id="mm-dialog-title">Tambah Dokumen PDF</h2><span class="mm-admin">KHUSUS ADMIN</span><button type="button" data-mm-close aria-label="Tutup">×</button></header>
<input type="hidden" name="document_id" value=""><div class="mm-form-body"><div class="mm-period-fields"><label>Tahun<select name="year">@foreach($years as $y)<option value="{{ $y }}" @selected($y===$year)>{{ $y }}</option>@endforeach</select></label><label>Bulan<select name="month" required><option value="">Pilih bulan</option>@foreach($months as $n=>$name)<option value="{{ $n }}" @selected($n===$month)>{{ $name }}</option>@endforeach</select></label></div>
<label>Tanggal dokumen (opsional)<input type="date" name="document_date"></label>
<label>Judul dokumen<input name="title" maxlength="160" required></label>
<label class="mm-upload">File PDF<input type="file" name="pdf" accept="application/pdf,.pdf" required><small>Maksimal 20 MB. Saat mengedit, kosongkan untuk mempertahankan PDF.</small></label>
<div class="mm-auto-cover-note">Sampul dibuat otomatis dari halaman pertama PDF. Tidak perlu mengunggah gambar sampul.</div>
<div class="mm-cover-preview" hidden><img alt="Pratinjau sampul"><small data-mm-cover-status></small></div><input type="file" name="generated_cover" hidden tabindex="-1" accept="image/jpeg">
<label>Deskripsi (opsional)<textarea name="description" maxlength="1000" rows="2"></textarea></label><p class="mm-form-status" role="status"></p></div>
<footer><button type="button" data-mm-close>Batal</button><button type="submit" class="mm-primary">Simpan PDF</button></footer></form></dialog>
<dialog data-sakira-motion="off" id="mm-annual-settings" class="mm-dialog mm-small" aria-labelledby="mm-annual-title"><form method="POST" action="{{ route('monev.monthly.year',['module'=>$module]) }}">@csrf<input type="hidden" name="action" value="annual_link"><header><h2 id="mm-annual-title">Tautan Tahunan</h2><button type="button" data-mm-close aria-label="Tutup">×</button></header><div class="mm-form-body"><label>Tahun<input type="number" name="year" value="{{ $year }}" readonly></label><label>Tautan Google Sheets / Drive<input type="url" name="url" value="{{ $annualUrl }}" maxlength="2048"></label></div><footer><button type="button" data-mm-close>Batal</button><button class="mm-primary" type="submit">Simpan</button></footer></form></dialog>
<dialog data-sakira-motion="off" id="mm-add-year" class="mm-dialog mm-small" aria-labelledby="mm-year-title"><form method="POST" action="{{ route('monev.monthly.year',['module'=>$module]) }}">@csrf<header><h2 id="mm-year-title">Tambah Tahun</h2><button type="button" data-mm-close aria-label="Tutup">×</button></header><div class="mm-form-body"><label>Tahun<input name="year" type="number" min="2025" max="2099" required></label><input type="hidden" name="month" value="{{ $month ?: 1 }}"></div><footer><button type="button" data-mm-close>Batal</button><button class="mm-primary" type="submit">Simpan</button></footer></form></dialog>
@endif
</section>
<script src="{{ asset('js/sakira-monev-monthly.js') }}?v=20261112-cover-fallback-11" defer></script>
@endsection
