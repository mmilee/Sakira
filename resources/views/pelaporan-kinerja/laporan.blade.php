@extends('layouts.app')
@section('body-class', $documentsPage ? 'report-clear-design' : '')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-laporan.css').'?v=20261015-glass2' }}">
@if($documentsPage)<link rel="stylesheet" href="{{ asset('css/sakira-report-clear-final.css').'?v=20261015-0956' }}">@endif
<link rel="stylesheet" href="{{ asset('css/sakira-laporan-book-popup.css').'?v=20261019-1' }}">
<section class="lr-workspace">
    <header class="lr-hero"><div><small>PELAPORAN KINERJA</small><h1>{{ $documentsPage ? 'Dokumen Laporan Kinerja' : 'Laporan Kinerja' }}</h1><p>Dokumen pelaporan dan akuntabilitas kinerja</p></div><a href="{{ route($documentsPage ? 'pelaporan.laporan.index' : 'pelaporan.dokumen') }}">{{ $documentsPage ? '← Laporan Kinerja' : 'Dokumen Laporan Kinerja →' }}</a></header>
    @if(session('report_document_status'))<p class="lr-feedback" role="status">{{ session('report_document_status') }}</p>@endif
    @if($errors->any())<div class="lr-feedback" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @unless($documentsPage)
        <div class="lr-year-tools"><details class="lr-new-year" @if($errors->any() && old('year_action') === 'create') open @endif><summary>＋ Tambah tahun</summary><div class="lr-form">@include('pelaporan-kinerja.laporan-year-form', ['yearCard' => null])</div></details></div>
        <div class="lr-year-carousel">
        <div class="lr-overview-grid" id="lr-year-grid">
            @foreach($years as $yearCard)
                @php $year = $yearCard->year; @endphp
                <article class="lr-overview-card" id="lr-year-card-{{ $year }}">
                    @if($yearCard->url)<a class="lr-overview-art" href="{{ $yearCard->url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka Google Drive tahun {{ $year }} di tab baru">@else<div class="lr-overview-art">@endif
                        @if($yearCard->image_path)
                            <img class="lr-year-upload" src="{{ asset($yearCard->image_path) }}" alt="Ilustrasi laporan tahun {{ $year }}">
                            <span class="lr-year-badge">{{ $year }}</span>
                        @elseif(in_array((int) $year, [2025, 2026, 2027]))
                            <span class="lr-year-illustration lr-year-art-{{ $year }}"><img src="{{ asset('images/laporan-year-illustrations.png') }}" alt="Ilustrasi dokumen laporan tahun {{ $year }}"></span>
                        @else
                            <img class="lr-year-upload" src="{{ asset('images/laporan-year-archive.svg') }}" alt="Ilustrasi arsip laporan tahun {{ $year }}"><span class="lr-year-badge">{{ $year }}</span>
                        @endif
                        @if($yearCard->url)<span class="lr-year-external" aria-hidden="true">↗</span>@endif
                    @if($yearCard->url)</a>@else</div>@endif
                    <h2 class="lr-year-title">Tahun {{ $year }}</h2>
                    <details class="lr-overview-description">
                        <summary>Deadline pelaporan <span aria-hidden="true">⌄</span></summary>
                        <div><p>{{ $yearCard->deadline ?: 'Belum ditentukan' }}</p></div>
                    </details>
                    <details class="lr-year-editor" @if($errors->any() && old('year_action') === 'update' && (int) old('year') === (int) $year) open @endif>
                        <summary aria-label="Atur alamat Google Drive tahun {{ $year }}" title="Atur tahun {{ $year }}">＋</summary>
                        <div class="lr-form">@include('pelaporan-kinerja.laporan-year-form', ['yearCard' => $yearCard])</div>
                    </details>
                </article>
            @endforeach
        </div>
        <button type="button" class="lr-year-next" aria-label="Geser ke tahun berikutnya" hidden>›</button>
        </div>
        <nav class="lr-year-stepper" aria-label="Navigasi tahun">@foreach($years as $yearCard)<a href="#lr-year-card-{{ $yearCard->year }}">{{ $yearCard->year }}</a>@endforeach</nav>
    @else
    <div class="lr-toolbar lr-doc-toolbar">
        <details class="lr-schedule"><summary>Deadline pelaporan <span aria-hidden="true">⌄</span></summary><div><p><strong>Laporan 2025:</strong> 31 Januari 2026</p><p><strong>Semester I 2026:</strong> 30 Juli 2026</p><small>Jadwal mengikuti referensi halaman lama yang diberikan.</small></div></details>
        @can('manage-kinerja')
        <button type="button" class="lr-add-book-trigger" data-lr-add-book aria-haspopup="dialog" aria-controls="lr-add-book-dialog">＋ Tambah Buku</button>
        @endcan
    </div>
    <div id="sakira-report-gallery" class="lr-doc-gallery" aria-label="Koleksi dokumen laporan kinerja">
        @forelse($reports as $report)
            <article class="lr-book">
                @can('manage-kinerja')
                    <button type="button" class="lr-book-plus" aria-label="Tambah buku laporan" title="Tambah Buku" data-lr-add-book aria-haspopup="dialog" aria-controls="lr-add-book-dialog">＋</button>
                @endcan
                <div class="lr-cover-wrap">
                    @if($report->url)<a class="lr-cover" href="{{ $report->url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka {{ $report->title }} tahun {{ $report->year }} di tab baru">@else<div class="lr-cover">@endif
                        @if($report->cover_path)<img class="lr-cover-upload" src="{{ asset($report->cover_path) }}" alt="Sampul {{ $report->title }} {{ $report->year }}" loading="lazy">
                        @elseif($report->cover_kind)<span class="lr-cover-sprite lr-sprite-{{ $report->cover_kind }}"><img src="{{ asset('images/laporan-covers-'.$report->year.'.png') }}" alt="Sampul {{ $report->title }} {{ $report->year }}" loading="lazy"></span>
                        @else<span class="lr-cover-fallback"><small>SAKIRA</small><strong>{{ $report->title }}</strong><span>{{ $report->period }}</span><b>{{ $report->year }}</b></span>@endif
                        @if($report->url)<span class="lr-external" aria-hidden="true">↗</span>@endif
                    @if($report->url)</a>@else</div>@endif
                </div>
                <h2>{{ $report->title }}</h2>
                <p class="lr-year">Tahun {{ $report->year }}</p>
                <span class="lr-status {{ $report->url ? 'lr-available' : '' }}">{{ $report->url ? '✓ Tersedia' : 'Belum tersedia' }}</span>
                <p class="lr-published">Published: {{ !empty($report->published_at) ? \Illuminate\Support\Carbon::parse($report->published_at, 'Asia/Makassar')->format('Y/m/d \a\t h.i a') : '-' }}</p>
                @can('manage-kinerja')
                    @if($report->id)
                        <details class="lr-editor" @if($errors->any() && (int) old('report_id') === (int) $report->id) open @endif><summary>✎ Ubah</summary><div class="lr-form">@include('pelaporan-kinerja.laporan-form', ['report' => $report, 'fieldKey' => $report->id])</div></details>
                    @endif
                @endcan
            </article>
        @empty
            <p class="lr-feedback">Belum ada dokumen laporan yang ditambahkan.</p>
        @endforelse
    </div>
    @endunless

    @if($documentsPage)
    @can('manage-kinerja')
    <dialog class="lr-add-book-dialog" id="lr-add-book-dialog" aria-labelledby="lr-add-book-title" @if($errors->any() && !old('report_id') && !old('year_action')) data-lr-reopen @endif>
        <header class="lr-add-book-heading"><div><small>PELAPORAN KINERJA</small><h2 id="lr-add-book-title">Tambah Buku</h2><p>Tambahkan dokumen laporan beserta sampulnya.</p></div><button type="button" data-lr-book-close aria-label="Tutup formulir">×</button></header>
        <div class="lr-add-book-body">
            @if($errors->any() && !old('report_id') && !old('year_action'))<div class="lr-add-book-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
            <div class="lr-form">@include('pelaporan-kinerja.laporan-form', ['report' => null, 'fieldKey' => 'new'])</div>
            <button type="button" class="lr-add-book-cancel" data-lr-book-close>Batal</button>
        </div>
    </dialog>
    @endcan
    @endif
</section>
<script src="{{ asset('js/sakira-report-years.js') }}" defer></script>
<script src="{{ asset('js/sakira-laporan-book-popup.js').'?v=20261019-1' }}" defer></script>
@endsection
