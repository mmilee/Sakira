@extends('layouts.app')
@section('body-class', 'planning-documents-premium')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-planning-documents.css') }}?v=20261030-year-top-5">
<section class="pd-workspace">
<header class="pd-hero"><div class="pd-hero-copy"><small>SAKIRA / PERENCANAAN KINERJA</small><h1>Koleksi Dokumen Perencanaan</h1><p>Rencana, perjanjian, dan arah kegiatan dalam satu tempat.</p></div><div class="pd-hero-side"><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="pd-add" data-pd-dialog="pd-dialog-new" aria-controls="pd-dialog-new" aria-haspopup="dialog">＋ Tambah Buku</button></div></header>
@if(session('success'))<div class="pd-notice" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="pd-errors" role="alert"><strong>Dokumen belum tersimpan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="pd-grid">
@forelse($documents as $document)
@php $coverSource = ($document->cover_url ?? null) ?: ($document->cover_path ? asset('storage/'.$document->cover_path) : null); @endphp
<article class="pd-document"><div class="pd-cover-area"><a class="pd-cover" href="{{ $document->pdf_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka {{ $document->title }} di tab baru">
@if($coverSource)<img src="{{ $coverSource }}" alt="Sampul {{ $document->title }}" loading="lazy" data-pd-cover>@endif
<span class="pd-fallback" data-pd-fallback @if($coverSource) hidden @endif><span>SAKIRA</span><strong>{{ $document->title }}</strong><span>{{ $document->period }}</span></span>
</a><span class="pd-period pd-period-top">{{ $document->period }}</span><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="pd-plus" data-pd-dialog="pd-dialog-{{ $document->id }}" aria-controls="pd-dialog-{{ $document->id }}" aria-haspopup="dialog" aria-label="Edit {{ $document->title }}" title="Edit dokumen"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15z"/></svg></button></div>
<div class="pd-caption"><h2>{{ $document->title }}</h2>
@if(!empty($document->published_at))
@php $publishedDate = \Carbon\CarbonImmutable::parse($document->published_at, 'Asia/Makassar'); @endphp
<div class="pd-published"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v5m10-5v5M3 11h18"/></svg><time datetime="{{ $publishedDate->toIso8601String() }}">Dipublikasikan: {{ $publishedDate->locale('id')->translatedFormat('d F Y') }} · {{ $publishedDate->format('H:i') }} WITA</time></div>
@endif
</div></article>
@empty<p class="pd-empty">Belum ada dokumen. Pilih Tambah Dokumen untuk menambahkan.</p>@endforelse
</div>
@include('perencanaan-kinerja.popup-dokumen', ['document' => null, 'key' => 'new'])
@foreach($documents as $document)
@include('perencanaan-kinerja.popup-dokumen', ['document' => $document, 'key' => $document->id])
@endforeach
</section>
<script src="{{ asset('js/sakira-planning-documents-popup.js') }}?v=20261030-year-top-5" defer></script>
@endsection
