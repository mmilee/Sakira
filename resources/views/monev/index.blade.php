@extends('layouts.app')
@section('body-class', 'monev-design')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-monev.css') }}">
<link rel="stylesheet" href="{{ asset('css/sakira-monev-refined.css').'?v=20261012-topic-v2' }}">
@php
    $monevArtwork = match ($category) {
        'ikk-tim-kerja' => 'images/sakira-monev-ikk-tim-v2.png',
        'output-tim-kerja' => 'images/sakira-monev-output-tim-v2.png',
        'kompetensi-asn' => 'images/sakira-monev-kompetensi-asn-v2.png',
        'output-satuan-kerja' => 'images/sakira-monev-output-satker-v2.png',
        'ikk-satuan-kerja' => 'images/sakira-monev-ikk-satker-v2.png',
        default => 'images/sakira-monev-ikk-tim-v2.png',
    };
    $monevArtworkAlt = match ($category) {
        'ikk-tim-kerja' => 'Ilustrasi dokumen indikator dan pemantauan kinerja tim',
        'output-tim-kerja' => 'Ilustrasi laporan dan hasil kegiatan tim kerja',
        'kompetensi-asn' => 'Ilustrasi perangkat pembelajaran dan pelatihan ASN',
        'output-satuan-kerja' => 'Ilustrasi laporan capaian output satuan kerja',
        'ikk-satuan-kerja' => 'Ilustrasi dashboard evaluasi indikator satuan kerja',
        default => 'Ilustrasi pemantauan kinerja',
    };
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-monthly-premium.css') }}?v=20261014-1213">
@if($category === 'ikk-satuan-kerja')
@include('monev.capaian-redesign')
@elseif($category === 'output-tim-kerja')
@include('monev.output-redesign')
@elseif($category === 'kompetensi-asn')
@include('monev.kompetensi-redesign')
@else
<div class="monev-workspace {{ $category === 'ikk-tim-kerja' ? 'ikk-elegant' : '' }}">
<header class="monev-heading"><div><span>SAKIRA / MONITORING &amp; EVALUASI</span><h1>{{ $category === 'kompetensi-asn' ? 'Monev Peningkatan Kompetensi' : $monevTitle }}</h1><p>{{ $category === 'kompetensi-asn' ? 'Pantau pengembangan kompetensi ASN secara berkala.' : ($category === 'output-tim-kerja' ? 'Pantau progress kegiatan dan volume output.' : 'Pantau hasil, evaluasi pelaksanaan, dan langkah perbaikan.') }}</p></div><span class="monev-heading-icon" aria-hidden="true">◎</span></header>
@if($category === 'kompetensi-asn')
@include('monev.kompetensi-tambah-tahun')
@endif
@if($category === 'ikk-satuan-kerja')
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-year-archive.css') }}?v=20261013">
<section class="iy-archive" aria-labelledby="iy-title"><header><div><small>ARSIP CAPAIAN SATUAN KERJA</small><h2 id="iy-title">Capaian per Tahun</h2><p>Pilih tahun untuk melihat capaian Semester I dan Semester II.</p></div><span class="iy-calendar" aria-hidden="true">▦</span></header><nav class="iy-years" aria-label="Tahun capaian satuan kerja">
@forelse($periodicYears as $periodicYear)
<a href="{{ route('capaian.year', ['year' => $periodicYear]) }}"><span><small>TAHUN CAPAIAN</small><strong>{{ $periodicYear }}</strong><em>Semester I &amp; Semester II</em></span><b aria-hidden="true">→</b></a>
@empty<p>Belum ada arsip tahun tersedia.</p>@endforelse
</nav></section>
@endif
@if($category === 'ikk-tim-kerja')
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-monthly.css') }}?v=20261013">

@endif
@if($category !== 'ikk-tim-kerja')
@if(session('success'))<p class="monev-notice" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<div class="monev-error" role="alert"><strong>Belum tersimpan</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if($category === 'output-satuan-kerja')
@include('monev.output-year-cards')
@else
<div class="monev-years">
@foreach([$selectedYear] as $monevYear)
@php $documentUrl = $documents->get($monevYear)?->url; @endphp
<section class="monev-year {{ $category === 'output-tim-kerja' && $monevYear === 2026 ? 'monev-featured-year' : '' }}">
    <div class="monev-year-content">
        <div class="monev-year-heading"><span class="monev-year-label">TAHUN KINERJA</span><h2>{{ $monevYear }}</h2><span class="monev-year-gold-line" aria-hidden="true"></span><span class="monev-status {{ $documentUrl ? 'is-ready' : '' }}">{{ $documentUrl ? 'Dokumen tersedia' : 'Belum tersedia' }}</span></div>
        @if($category === 'kompetensi-asn')<div class="ka-picture-wrap">@endif
        @if($documentUrl)
        <a class="monev-art" href="{{ $documentUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka Google Sheets {{ $monevTitle }} tahun {{ $monevYear }} di tab baru"><img src="{{ asset($monevArtwork) }}" alt="{{ $monevArtworkAlt }}"><span class="monev-art-arrow" aria-hidden="true">↗</span></a>
        @else
        <div class="monev-art is-unavailable"><img src="{{ asset($monevArtwork) }}" alt="{{ $monevArtworkAlt }}"></div>
        @endif
        @if($category === 'kompetensi-asn')
        @can('manage-kinerja')<button type="button" class="ka-edit" data-oy-open="ka-edit-{{ $monevYear }}" aria-controls="ka-edit-{{ $monevYear }}" aria-haspopup="dialog">✎ Edit Link</button><span class="ka-edit-admin">Admin</span>@endcan
        </div>
        @endif
        <div class="monev-year-copy"><h3>{{ $category === 'kompetensi-asn' ? 'Persentase Peningkatan Kompetensi ASN' : ($category === 'output-tim-kerja' ? 'Progress & Volume Output' : 'Monitoring & Evaluasi') }}</h3><p class="monev-office">BKK Kelas I Banjarmasin</p><p>{{ $category === 'kompetensi-asn' ? 'Pantau peningkatan kompetensi ASN melalui data pada dokumen monitoring dan evaluasi.' : 'Pantau pelaksanaan kegiatan dan hasil kinerja tim secara berkala untuk mendukung pencapaian kinerja organisasi.' }}</p>@if($documentUrl)@if($category !== 'kompetensi-asn')<a class="monev-document-link" href="{{ $documentUrl }}" target="_blank" rel="noopener noreferrer">Buka Google Sheets <span aria-hidden="true">↗</span></a>@endif<small>Dokumen dibuka di tab baru.</small>@else<small>Tambahkan dokumen melalui pengaturan di bawah.</small>@endif</div>
    </div>
    @if($category === 'output-tim-kerja' && $monevYear === 2026)
    <div class="monev-output-explanation">
        <div class="monev-output-intro"><span class="monev-section-label">ALUR PELAPORAN</span><h3>Alur pelaporan</h3><p>Pelaporan realisasi capaian output dilakukan melalui Sistem Aplikasi Keuangan Tingkat Instansi (SAKTI) dan aplikasi Online Monitoring Sistem Perbendaharaan dan Anggaran Negara (OMSPAN). Data yang dilaporkan oleh satuan kerja pada SAKTI dikonfirmasi dan divalidasi secara sistem pada OMSPAN.</p><div class="monev-system-flow"><span>SAKTI<small>Pelaporan realisasi</small></span><span aria-hidden="true">→</span><span>OMSPAN<small>Konfirmasi &amp; validasi</small></span></div></div>
        <div class="monev-output-steps"><span class="monev-section-label">MONITORING BULANAN</span><h3>Monitoring bulanan</h3><ol><li><span aria-hidden="true">01</span><div><strong>Penyusunan target kinerja kegiatan</strong><p>Progress dan volume output setiap bulan.</p></div></li><li><span aria-hidden="true">02</span><div><strong>Pengisian realisasi kinerja kegiatan</strong><p>Progress dan volume output setiap bulan.</p></div></li></ol></div>
    </div>
    <div class="monev-deadline"><span class="monev-deadline-icon" aria-hidden="true">◷</span><div><strong>Jadwal pengisian</strong><span>Tanggal 1–3 setiap bulan</span></div><small>Realisasi capaian output</small></div>
    @endif
    @if($category === 'kompetensi-asn')
    <div class="monev-output-explanation">
        <div class="monev-output-intro"><span class="monev-section-label">PENGEMBANGAN ASN</span><h3>Tentang monitoring</h3><p>Dokumen ini digunakan untuk melihat data peningkatan kompetensi ASN tahun {{ $monevYear }} di BKK Kelas I Banjarmasin. Rincian data dapat dilihat pada dokumen monitoring yang terhubung.</p></div>
        <div class="monev-output-steps"><span class="monev-section-label">AKSES DOKUMEN</span><h3>Cara mengakses</h3><ol><li><span aria-hidden="true">01</span><div><strong>Klik gambar pelatihan</strong><p>Dokumen tahun {{ $monevYear }} dibuka di tab baru.</p></div></li><li><span aria-hidden="true">02</span><div><strong>Lihat data kompetensi ASN</strong><p>Akses mengikuti izin dokumen dari pemiliknya.</p></div></li></ol></div>
    </div>
    @endif
    @if($category !== 'kompetensi-asn')
    <details @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="monev-settings" @if($errors->any() && (int) old('year') === $monevYear) open @endif><summary>Atur dokumen {{ $monevYear }}</summary><form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot method="POST" action="{{ route('monev.documents.store', ['category' => $category]) }}">@csrf<input type="hidden" name="year" value="{{ $monevYear }}"><label for="monev-url-{{ $monevYear }}">Alamat Google Sheets</label><input id="monev-url-{{ $monevYear }}" name="url" type="url" maxlength="2048" value="{{ $errors->any() && (int) old('year') === $monevYear ? old('url') : $documentUrl }}" placeholder="https://docs.google.com/spreadsheets/d/..."><small>Tempel tautan sesuai tahun. Kosongkan untuk menonaktifkan dokumen.</small><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan dokumen</button></form></details>
    @else
    @include('monev.kompetensi-edit-link', ['editYear' => $monevYear, 'editUrl' => $documentUrl])
    @endif
</section>
@endforeach
</div>
@if(count($years) > 1)
<div class="monev-archive-heading"><h2>Tahun lainnya</h2><p>Pilih tahun dokumen yang ingin dilihat.</p></div>
<nav class="monev-archives" aria-label="Pilihan tahun Monev">
@foreach($years as $archiveYear)
@if($archiveYear !== $selectedYear)
<a href="{{ route('monev.'.$category, ['year' => $archiveYear]) }}"><span class="monev-archive-icon" aria-hidden="true">▤</span><strong>{{ $archiveYear }}</strong><span aria-hidden="true">›</span></a>
@endif
@endforeach
</nav>
@endif
@endif
@endif
@if($category === 'ikk-tim-kerja')
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-years.css').'?v=20261025-ikk-years' }}">
@if(!request()->has('month'))
@if(session('success'))<p class="monev-notice" role="status">{{ session('success') }}</p>@endif
@if($errors->has('year'))<p class="monev-error" role="alert">{{ $errors->first('year') }}</p>@endif
<section class="cy-year-section" aria-labelledby="ikk-years-title"><header><span class="cy-eyebrow">PERIODE PELAPORAN</span><h2 id="ikk-years-title">Tahun Capaian Kinerja</h2>@can('manage-kinerja')<button type="button" class="ikk-add-year" data-ikk-open="ikk-add-year-modal"><span aria-hidden="true">＋</span> Tambah Tahun <small>Admin</small></button>@endcan</header><nav class="cy-years cy-ikk-years" aria-label="Tahun IKK Tim Kerja">
@foreach($ikkYears as $ikkYear)
<button type="button" class="ikk-year-button" data-ikk-open="ikk-semester-{{ $ikkYear }}" aria-label="Buka semester tahun {{ $ikkYear }}"><small>CAPAIAN KINERJA</small><strong>{{ $ikkYear }}</strong><span><b aria-hidden="true">→</b></span></button>
@endforeach
</nav></section>
@foreach($ikkYears as $ikkYear)
<dialog class="ikk-semester-modal" id="ikk-semester-{{ $ikkYear }}" aria-labelledby="ikk-title-{{ $ikkYear }}"><div class="ikk-dialog-inner"><button type="button" class="ikk-modal-close" data-ikk-close aria-label="Tutup pilihan semester">×</button><span class="cy-eyebrow">PERIODE PEMANTAUAN</span><h2 id="ikk-title-{{ $ikkYear }}">Capaian Kinerja {{ $ikkYear }}</h2><p>Pilih semester untuk membuka laporan bulanan.</p><div class="ikk-modal-options ikk-modal-options-three">
@foreach([1 => ['I', 'Januari–Juni', 1], 2 => ['II', 'Juli–Desember', 7]] as $ikkSemester => $ikkPeriod)
<a href="{{ route('monev.ikk-tim-kerja', ['year' => $ikkYear, 'month' => $ikkPeriod[2]]) }}"><span class="ikk-calendar" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="16" rx="3"/><path d="M8 3v4m8-4v4M4 11h16M8 15h2m4 0h2"/></svg></span><h3>Semester {{ $ikkPeriod[0] }}</h3><p>{{ $ikkPeriod[1] }} {{ $ikkYear }}</p><span class="ikk-modal-action">Buka laporan bulanan <b aria-hidden="true">→</b></span></a>
@endforeach
<a href="{{ route('monev.ikk-verval.index', ['year' => $ikkYear]) }}"><span class="ikk-calendar" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10V6l8-3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg></span><h3>Verifikasi &amp; Validasi</h3><p>Pemeriksaan kelengkapan laporan 4 tim kerja</p><span class="ikk-modal-action">Buka verifikasi <b aria-hidden="true">→</b></span></a>
</div>
<style>
.ikk-modal-options-three{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.ikk-modal-options-three>a{min-width:0}
@media(min-width:760px){.ikk-modal-options-three>a:last-child{grid-column:1 / -1;max-width:calc(50% - 9px);width:100%;justify-self:center}}
@media(max-width:560px){.ikk-modal-options-three{grid-template-columns:1fr}.ikk-modal-options-three>a:last-child{grid-column:auto;max-width:none}}
</style></div></dialog>
@endforeach
@else
<a class="ikk-return-years" href="{{ route('monev.ikk-tim-kerja') }}">← Kembali ke pilihan tahun</a>
@endif
@can('manage-kinerja')
<dialog class="ikk-semester-modal" id="ikk-add-year-modal" aria-labelledby="ikk-add-title"><div class="ikk-dialog-inner"><button type="button" class="ikk-modal-close" data-ikk-close aria-label="Tutup">×</button><span class="cy-eyebrow">PENGATURAN ADMIN</span><h2 id="ikk-add-title">Tambah Tahun</h2><p>Tambahkan tahun capaian kinerja. Pilihan Semester I dan II tersedia otomatis.</p><form class="ikk-add-form" method="POST" action="{{ route('monev.ikk.years.store') }}">@csrf<label for="ikk-new-year">Tahun<input id="ikk-new-year" name="year" type="number" min="2025" max="2100" placeholder="Contoh: 2030" required></label><button type="submit">Simpan Tahun</button></form></div></dialog>
@endcan
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-modal.css').'?v=20261025-year-design' }}">
<script src="{{ asset('js/sakira-ikk-modal.js').'?v=20261025-year-design' }}" defer></script>
@if(request()->has('month'))
@include('monev.ikk-kumulatif')
@endif
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-elegant.css').'?v=20261025-fix-years' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-years-leaf.css') }}?v=20261029-leaf-1">
@endif
<a class="monev-back" href="{{ route('capaian.berkala') }}">← Capaian Kinerja Berkala</a>
</div>
@endif
@endsection
