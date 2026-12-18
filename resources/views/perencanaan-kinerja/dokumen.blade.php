@extends('layouts.app')
@section('body-class', 'planning-documents-premium')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-planning-documents.css') }}?v=20261112-actions-inline-fixed-3">
<section class="pd-workspace">
<header class="pd-hero"><div class="pd-hero-copy"><small>SAKIRA / PERENCANAAN KINERJA</small><h1>Koleksi Dokumen Perencanaan</h1><p>Rencana, perjanjian, dan arah kegiatan dalam satu tempat.</p></div><div class="pd-hero-side"><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="pd-add" data-pd-dialog="pd-dialog-new" aria-controls="pd-dialog-new" aria-haspopup="dialog">＋ Tambah Buku</button></div></header>
@if(session('success'))<div class="pd-notice" role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="pd-errors" role="alert"><strong>Dokumen belum tersimpan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="pd-grid">
@forelse($documents as $document)
@php
    // Prioritaskan sampul lama yang sudah tersimpan. Jika belum ada, ambil thumbnail
    // otomatis dari PDF Google Drive (file harus dapat diakses melalui tautan).
    $coverSource = ($document->cover_url ?? null)
        ?: ($document->cover_path ? asset('storage/'.$document->cover_path) : null);

    if (!$coverSource && !empty($document->pdf_url)) {
        $driveFileId = null;
        $pdfUrl = $document->pdf_url;

        if (preg_match('~drive\\.google\\.com/file/d/([a-zA-Z0-9_-]+)~', $pdfUrl, $match)
            || preg_match('~(?:drive|docs)\\.google\\.com/(?:open|uc)\\?[^#]*\\bid=([a-zA-Z0-9_-]+)~', $pdfUrl, $match)) {
            $driveFileId = $match[1];
        }

        if ($driveFileId) {
            $coverSource = 'https://drive.google.com/thumbnail?id=' . rawurlencode($driveFileId) . '&sz=w1000';
        }
    }
@endphp
<article class="pd-document"><div class="pd-cover-area"><a class="pd-cover" href="{{ $document->pdf_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka {{ $document->title }} di tab baru">
@if($coverSource)<img src="{{ $coverSource }}" alt="Sampul {{ $document->title }}" loading="lazy" data-pd-cover>@endif
<span class="pd-fallback" data-pd-fallback @if($coverSource) hidden @endif><span>SAKIRA</span><strong>{{ $document->title }}</strong><span>{{ $document->period }}</span></span>
</a><div class="pd-card-actions" @cannot('manage-kinerja') hidden aria-hidden="true" @endcannot
     style="position:absolute!important;top:8px!important;left:auto!important;right:calc(50% - 75px)!important;bottom:auto!important;transform:none!important;z-index:30!important;display:flex!important;flex-direction:row!important;flex-wrap:nowrap!important;align-items:center!important;justify-content:flex-end!important;gap:7px!important;width:75px!important;height:36px!important;margin:0!important;padding:0!important;">
<button type="button" class="pd-plus" data-pd-dialog="pd-dialog-{{ $document->id }}" aria-controls="pd-dialog-{{ $document->id }}" aria-haspopup="dialog" aria-label="Edit {{ $document->title }}" title="Edit dokumen"
        style="position:static!important;inset:auto!important;display:inline-flex!important;flex:0 0 34px!important;align-items:center!important;justify-content:center!important;width:34px!important;min-width:34px!important;height:34px!important;min-height:34px!important;margin:0!important;padding:0!important;border:1px solid #f4d77c!important;border-radius:50%!important;background:#005746!important;color:#fff0b2!important;box-shadow:0 3px 9px rgba(12,43,34,.28)!important;">
<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15z"/></svg>
</button>
<form class="pd-delete-form" method="POST" action="{{ route('dokumen.destroy', $document->id) }}" onsubmit="return confirm('Hapus buku {{ addslashes($document->title) }}? Dokumen ini tidak dapat dikembalikan.');"
      style="position:static!important;inset:auto!important;display:inline-flex!important;flex:0 0 34px!important;align-items:center!important;justify-content:center!important;width:34px!important;min-width:34px!important;height:34px!important;min-height:34px!important;margin:0!important;padding:0!important;border:0!important;background:transparent!important;float:none!important;">
@csrf
@method('DELETE')
<button type="submit" class="pd-delete" aria-label="Hapus {{ $document->title }}" title="Hapus buku"
        style="position:static!important;inset:auto!important;display:inline-flex!important;flex:0 0 34px!important;align-items:center!important;justify-content:center!important;box-sizing:border-box!important;width:34px!important;min-width:34px!important;height:34px!important;min-height:34px!important;margin:0!important;padding:0!important;border:1px solid #efc2b8!important;border-radius:50%!important;background:#fff8f5!important;color:#b44737!important;box-shadow:0 3px 9px rgba(12,43,34,.22)!important;cursor:pointer!important;">
<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg>
</button>
</form>
</div>
</div>
<div class="pd-caption"><div class="pd-title-row"><h2>{{ $document->title }}</h2><span class="pd-period">{{ $document->period }}</span></div>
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
<script src="{{ asset('js/sakira-planning-documents-popup.js') }}?v=20261112-actions-inline-fixed-3" defer></script>
@endsection
