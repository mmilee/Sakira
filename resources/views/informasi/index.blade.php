@extends('layouts.app')
@section('body-class', 'information-premium')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-information-premium.css').'?v=20261030-oval-flower-1' }}">
<section class="ip-workspace">
    <header class="ip-hero"><div><span class="ip-eyebrow">PANDUAN APLIKASI</span><h1>Informasi</h1><p>Akses buku dan dokumen kerja dengan mudah.</p></div><img class="ip-hero-art" src="{{ asset('images/informasi-book-outline.svg') }}" alt="" aria-hidden="true"><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="ip-add" data-ip-dialog="ip-dialog-new" aria-controls="ip-dialog-new" aria-haspopup="dialog"><span aria-hidden="true">+</span> Tambah Buku</button></header>
    @if(session('success'))<p class="ip-feedback" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="ip-feedback ip-error" role="alert"><strong>Buku belum tersimpan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <h2 class="ip-collection-title"><span class="ip-section-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 27V8C12 4 7 4 3 3v20c5 0 9 1 13 4Zm0 0V8c4-4 9-4 13-5v20c-5 0-9 1-13 4ZM6 8c3 0 5 1 7 3M6 13c3 0 5 1 7 3M6 18c3 0 5 1 7 3m6-10c2-2 4-3 7-3m-7 8c2-2 4-3 7-3m-7 8c2-2 4-3 7-3"/></svg></span><span class="ip-section-text">Buku <span class="ip-gold-amp">&amp;</span> Panduan</span><span class="ip-section-rule" aria-hidden="true"></span><span class="ip-section-flower" aria-hidden="true"></span></h2>
    <div class="ip-books">
    @forelse($modules as $module)
        @php
            $key = (int) $module->id;
            preg_match('~/file/d/([A-Za-z0-9_-]+)~', $module->url, $match);
            $driveId = $match[1] ?? null;
        @endphp
        <article class="ip-book">
            <div class="ip-cover-space"><a class="ip-cover" href="{{ $module->url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka PDF {{ $module->title }} di tab baru">
                @if($driveId)<img src="https://drive.google.com/thumbnail?id={{ $driveId }}&amp;sz=w1000" alt="Sampul {{ $module->title }}" loading="lazy" data-ip-cover>@endif
                <span class="ip-fallback" data-ip-fallback @if($driveId) hidden @endif><span>SAKIRA</span><strong>{{ $module->title }}</strong><span>PDF ↗</span></span>
                <span class="ip-open-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M14 3h7v7M21 3 10 14M10 4H4v16h16v-6"/></svg></span>
            </a><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="ip-plus" data-ip-dialog="ip-dialog-{{ $key }}" aria-haspopup="dialog" aria-controls="ip-dialog-{{ $key }}" aria-label="Atur buku {{ $module->title }}" title="Atur buku"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15z"/></svg></button></div>
            <div class="ip-book-title"><h3>{{ $module->title }}</h3><p>{{ $key === 0 ? 'Panduan SaKiRa · 2025' : 'Panduan & dokumen kerja' }}</p></div>
            <details class="ip-description"><summary><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg><span>Deskripsi</span></summary><p>{{ trim((string)($module->description ?? '')) !== '' ? $module->description : 'Deskripsi belum ditambahkan.' }}</p></details>
        </article>
    @empty
        <p class="ip-empty">Belum ada buku. Pilih Tambah Buku untuk menambahkan panduan.</p>
    @endforelse
    </div>
    @include('informasi.popup-buku', ['module' => null, 'key' => 'new'])
    @foreach($modules as $module)
        @include('informasi.popup-buku', ['module' => $module, 'key' => (int) $module->id])
    @endforeach
</section>
<script src="{{ asset('js/sakira-information-popup.js').'?v=20261030-oval-flower-1' }}" defer></script>
@endsection
