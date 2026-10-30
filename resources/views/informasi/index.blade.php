@extends('layouts.app')
@section('body-class', 'information-premium')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-information-premium.css').'?v=20261008-0934' }}">
<section class="ip-workspace">
    <header class="ip-hero"><div><span class="ip-eyebrow">PANDUAN APLIKASI</span><h1>Informasi</h1><p>Akses buku dan dokumen kerja dengan mudah.</p></div><img class="ip-hero-art" src="{{ asset('images/informasi-book-outline.svg') }}" alt="" aria-hidden="true"><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="ip-add" data-ip-dialog="ip-dialog-new" aria-controls="ip-dialog-new" aria-haspopup="dialog"><span aria-hidden="true">+</span> Tambah Buku</button></header>
    @if(session('success'))<p class="ip-feedback" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="ip-feedback ip-error" role="alert"><strong>Buku belum tersimpan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <h2 class="ip-collection-title"><span aria-hidden="true">▤</span> Buku &amp; Panduan</h2>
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
            </a><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="ip-plus" data-ip-dialog="ip-dialog-{{ $key }}" aria-haspopup="dialog" aria-controls="ip-dialog-{{ $key }}" aria-label="Atur buku {{ $module->title }}" title="Atur buku">+</button></div>
            <div class="ip-book-title"><h3>{{ $module->title }}</h3><p>{{ $key === 0 ? 'Panduan SaKiRa · 2025' : 'Panduan & dokumen kerja' }}</p></div>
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
<script src="{{ asset('js/sakira-information-popup.js').'?v=20261008-0934' }}" defer></script>
@endsection
