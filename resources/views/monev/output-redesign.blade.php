@php
$ykYear = (int) $selectedYear;
$ykYears = collect(range(2025, 2029))->merge($years)->push($ykYear)->map(fn ($value) => (int) $value)->unique()->sort()->values();
$ykDocumentUrl = $documents->get($ykYear)?->url;
$ykReopen = $errors->any() && (int) old('year') === $ykYear;
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-redesign.css') }}?v=20261019-output">
<link rel="stylesheet" href="{{ asset('css/sakira-output-redesign.css') }}?v=20261019-hero-2">
<section class="yk-page op-page" aria-labelledby="op-title">
<header class="yk-heading op-hero"><div><a class="yk-breadcrumb" href="{{ route('capaian.berkala') }}">@include('monev.capaian-icon',['ykIcon'=>'home']) <span>Pengukuran Kinerja <i>/</i> Output Tim Kerja</span></a><h1 id="op-title">Progress &amp; Volume Output</h1><p>Pantau target, realisasi, dan pelaporan output secara berkala.</p></div>
@can('manage-kinerja')<div class="yk-admin"><button type="button" id="yk-settings-open" aria-label="Atur dokumen tahun {{ $ykYear }}" aria-controls="yk-settings" aria-haspopup="dialog" title="Atur dokumen {{ $ykYear }}">@include('monev.capaian-icon',['ykIcon'=>'gear'])</button><span>Khusus Admin</span></div>@endcan
</header>
@if(session('success'))<p class="yk-notice" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<div class="yk-error" role="alert"><strong>Dokumen belum tersimpan</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<nav class="yk-years" aria-label="Pilihan tahun output tim kerja">
@foreach($ykYears as $ykOption)<a href="{{ route('monev.'.$category, ['year'=>$ykOption]) }}" class="{{ $ykOption === $ykYear ? 'is-selected' : '' }}" @if($ykOption === $ykYear) aria-current="page" @endif>@include('monev.capaian-icon',['ykIcon'=>'report'])<span>{{ $ykOption }}</span></a>@endforeach
</nav>
<div class="op-main">
<article class="yk-feature op-feature" aria-labelledby="op-feature-title">
@if($ykDocumentUrl)<a class="yk-art" href="{{ $ykDocumentUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka Google Sheets output tim kerja tahun {{ $ykYear }} di tab baru"><img src="{{ asset($monevArtwork) }}" alt="{{ $monevArtworkAlt }}"></a>@else<div class="yk-art"><img src="{{ asset($monevArtwork) }}" alt="{{ $monevArtworkAlt }}"></div>@endif
<div class="yk-copy"><h2 id="op-feature-title"><span class="op-feature-icon">@include('monev.capaian-icon',['ykIcon'=>'chart'])</span>Monitoring Output Tim Kerja</h2><p class="yk-office">BKK Kelas I Banjarmasin</p><span class="yk-year-pill">@include('monev.capaian-icon',['ykIcon'=>'calendar']) Tahun {{ $ykYear }}</span><p class="yk-description">Pantau pelaksanaan kegiatan dan hasil kinerja tim secara berkala untuk mendukung pencapaian kinerja organisasi.</p>
@if($ykDocumentUrl)<a class="yk-primary" href="{{ $ykDocumentUrl }}" target="_blank" rel="noopener noreferrer">@include('monev.capaian-icon',['ykIcon'=>'report']) Buka Google Sheets @include('monev.capaian-icon',['ykIcon'=>'arrow'])</a>@else<span class="yk-empty">Dokumen tahun {{ $ykYear }} belum tersedia.</span>@endif
</div></article>
<aside class="op-deadline" aria-labelledby="op-deadline-title"><span class="op-calendar-decoration" aria-hidden="true">@include('monev.capaian-icon',['ykIcon'=>'calendar'])</span><div class="op-deadline-heading"><span class="op-clock">@include('monev.capaian-icon',['ykIcon'=>'clock'])</span><h2 id="op-deadline-title">Deadline pengisian</h2></div>
<strong class="op-date">1–3</strong><span class="op-frequency">setiap bulan</span>
<span class="op-gold-rule" aria-hidden="true"></span><p>Realisasi capaian output.</p></aside>
</div>
<div class="op-info-grid">
<section class="op-info" aria-labelledby="op-flow-title"><header><span class="op-section-icon">@include('monev.capaian-icon',['ykIcon'=>'report'])</span><h2 id="op-flow-title">Alur pelaporan</h2></header><p>Realisasi output dilaporkan melalui SAKTI dan dikonfirmasi serta divalidasi pada OMSPAN.</p><div class="op-flow"><div><span class="op-section-icon">@include('monev.capaian-icon',['ykIcon'=>'report'])</span><span><strong>SAKTI</strong><small>Pelaporan realisasi</small></span></div><span class="op-flow-arrow" aria-hidden="true">→</span><div><span class="op-section-icon">@include('monev.capaian-icon',['ykIcon'=>'shield'])</span><span><strong>OMSPAN</strong><small>Konfirmasi &amp; validasi</small></span></div></div></section>
<section class="op-info" aria-labelledby="op-monthly-title"><header><span class="op-section-icon">@include('monev.capaian-icon',['ykIcon'=>'chart'])</span><h2 id="op-monthly-title">Monitoring bulanan</h2></header><ol class="op-steps"><li><span class="op-number" aria-hidden="true">01</span><div><h3>Penyusunan target kinerja kegiatan</h3><p>Progress dan volume output setiap bulan.</p></div></li><li><span class="op-number" aria-hidden="true">02</span><div><h3>Pengisian realisasi kinerja kegiatan</h3><p>Progress dan volume output setiap bulan.</p></div></li></ol></section>
</div>
</section>
<a class="yk-back" href="{{ route('capaian.berkala') }}">← &nbsp; Capaian Kinerja Berkala</a>
@include('monev.output-settings')
