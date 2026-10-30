@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-report-hub.css').'?v=20261008-1135' }}">
@php
$modules = [
    'pemantik' => ['Monev PEMANTIK', 'Pemantauan kinerja program kesehatan', 'pelaporan.pemantik'],
    'bappenas' => ['Monev Bappenas', 'Evaluasi pelaksanaan rencana pembangunan', 'pelaporan.bappenas.index'],
    'kemenkeu' => ['Monev Kemenkeu', 'Pemantauan anggaran dan kinerja keuangan', 'pelaporan.kemenkeu.index'],
    'dokumen' => ['Dokumen Laporan Kinerja', 'Arsip dan dokumen laporan kinerja', 'pelaporan.dokumen'],
];
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-pelaporan-gold-approved.css') }}?v=20261026-approved-1">
<section class="rh-workspace">
    <header class="rh-hero rh-hero-gold"><span class="rh-banner" aria-hidden="true"></span><div class="rh-hero-copy"><small>SAKIRA / PELAPORAN KINERJA</small><h1>Pelaporan Kinerja</h1><p>Pemantauan, evaluasi, dan dokumen kinerja dalam satu halaman.</p><ul class="rh-hero-benefits" aria-label="Manfaat pelaporan kinerja"><li><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M6 3h9l4 4v6M6 3v18h8M15 3v5h5M9 11h5M9 15h3M15 18l2 2 4-5"/></svg></span>Dokumen tertata</li><li><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 20h16M6 18v-6h3v6M11 18V8h3v10M16 18V4h3v14"/></svg></span>Capaian terlaporkan</li><li><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 2 8 3v6c0 5-4 9-8 11-4-2-8-6-8-11V5l8-3Z"/><path d="m8 12 3 3 5-6"/></svg></span>Akuntabilitas terjaga</li></ul></div><aside class="sakira-dialogue" data-topic="reporting" aria-label="Percakapan penjelasan kinerja"><div class="oval-chat-stack"><div class="oval-chat oval-chat-male is-speaking"><p>Apa itu pelaporan kinerja?</p></div><div class="oval-chat oval-chat-female" hidden aria-hidden="true"><p></p></div></div><div class="oval-face-stack"><span class="oval-face oval-face-male is-speaking" role="img" aria-label="Karakter laki-laki"></span><span class="oval-face oval-face-female" role="img" aria-label="Karakter perempuan" hidden aria-hidden="true"></span></div></aside></header>


<noscript><p>Pelaporan kinerja menyajikan capaian dan penggunaan sumber daya, serta membandingkan target dengan realisasi hasil kerja. Laporan ini mendukung evaluasi dan akuntabilitas.</p></noscript>
    @if(session('report_document_status'))<p class="rh-feedback" role="status">{{ session('report_document_status') }}</p>@endif
    <div class="rh-grid">
    @foreach($modules as $key => [$title, $description, $route])
        @php $external = !empty($hubLinks[$key]); $destination = $hubLinks[$key] ?? route($route); @endphp
        <article class="rh-card">
            <a class="rh-photo rh-photo-{{ $key }}" href="{{ $destination }}" @if($external) target="_blank" rel="noopener noreferrer" @endif aria-label="Buka {{ $title }}"><img src="{{ asset('images/sakira-report-hub-reference.png') }}" alt="Ilustrasi {{ $title }}"></a>
            <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="rh-plus" type="button" data-report-dialog="rh-dialog-{{ $key }}" aria-label="Ubah alamat {{ $title }}" title="Ubah alamat">＋</button>
            <div class="rh-card-body"><div><h2>{{ $title }}</h2><p>{{ $description }}</p></div><a class="rh-open" href="{{ $destination }}" @if($external) target="_blank" rel="noopener noreferrer" @endif>Buka <span aria-hidden="true">→</span></a></div>
        </article>
        <dialog class="rh-dialog" id="rh-dialog-{{ $key }}" @if($errors->any() && old('module') === $key) data-report-reopen @endif aria-labelledby="rh-title-{{ $key }}">
            <div class="rh-dialog-head"><h2 id="rh-title-{{ $key }}">Atur {{ $title }}</h2><button type="button" data-report-close aria-label="Tutup">×</button></div>
            <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('pelaporan.laporan.hub.store') }}" method="post">@csrf<input type="hidden" name="module" value="{{ $key }}">
                <label for="rh-url-{{ $key }}">Alamat tujuan</label><input id="rh-url-{{ $key }}" name="url" type="url" maxlength="2048" placeholder="https://…" value="{{ old('module') === $key ? old('url') : ($hubLinks[$key] ?? '') }}">
                <p class="rh-help">Kosongkan untuk membuka halaman {{ $title }} di aplikasi. Isi alamat HTTPS jika ingin menuju Google Drive, Google Sheets, atau situs lain.</p>
                @if($errors->any() && old('module') === $key)<div role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
                <div class="rh-actions"><button type="button" data-report-close>Batal</button><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan</button></div>
            </form>
        </dialog>
    @endforeach
    </div>
</section>
<script src="{{ asset('js/sakira-report-hub.js') }}" defer></script>
@endsection
