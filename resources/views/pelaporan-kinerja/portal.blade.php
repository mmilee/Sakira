@extends('layouts.app')
@section('content')
@if(request()->routeIs('pelaporan.bappenas.index'))
    @include('pelaporan-kinerja.bappenas-oval')
@else
<link rel="stylesheet" href="{{ asset('css/sakira-bappenas-horizontal.css').'?v=20261007-1120' }}">
<section class="report-portal {{ request()->routeIs('pelaporan.bappenas.*') ? 'report-bappenas-design' : '' }}">
    @if(request()->routeIs('pelaporan.bappenas.2025'))
        <div class="report-page-actions"><a class="report-year-choice" href="{{ route('pelaporan.bappenas.index') }}">← Monev Bappenas</a></div>
    @endif
    <header class="report-portal-header">
        <small>SAKIRA / PELAPORAN KINERJA</small>
        <h1>{{ $reportTitle }}</h1>
        <p>{{ $reportDescription }}</p>
        @if(request()->routeIs('pelaporan.bappenas.index'))
            <a class="report-year-choice report-header-choice" href="{{ route('pelaporan.bappenas.2025') }}"><span aria-hidden="true">▦</span> Capaian Tahun 2025</a>
        @endif
    </header>
    @if(request()->routeIs('pelaporan.pemantik'))
        <div class="report-pemantik-banner"><img src="{{ asset('images/sakira-pemantik.svg') }}" alt="Ilustrasi pemantauan grafik dan indikator kinerja"><div><span>MONITORING &amp; EVALUASI</span><h2>Monev PEMANTIK</h2><p>Pilih tahun untuk mengakses dokumen pemantauan kinerja.</p></div></div>
        <div class="report-year-list">
            @foreach(range(2025, 2029) as $pemantikYear)
                @php $pemantikLink = config('pemantik.links.'.$pemantikYear); @endphp
                <section class="report-year-row">
                    <div class="report-year-picture">
                        @if($pemantikLink)
                            <a href="{{ $pemantikLink }}" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen PEMANTIK tahun {{ $pemantikYear }} di tab baru"><img src="{{ asset('images/sakira-pemantik.svg') }}" alt="Ilustrasi pemantauan kinerja tahun {{ $pemantikYear }}"><span>Buka PEMANTIK {{ $pemantikYear }} ↗</span></a>
                        @else
                            <img src="{{ asset('images/sakira-pemantik.svg') }}" alt="Ilustrasi pemantauan kinerja tahun {{ $pemantikYear }}"><span class="report-picture-pending">Tautan tahun {{ $pemantikYear }} belum tersedia</span>
                        @endif
                    </div>
                    <details class="report-year-card" @if($pemantikYear === 2026) open @endif>
                        <summary><span><small>MONITORING &amp; EVALUASI</small><strong>Tahun {{ $pemantikYear }}</strong></span><span class="report-year-chevron" aria-hidden="true">⌄</span></summary>
                        <div class="report-year-body">
                            <p>PEMANTIK adalah Sistem Pelaporan, Evaluasi dan Monitoring Berbasis Sistem Informasi dan Komunikasi yang dikelola oleh Ditjen P2.</p>
                            <p>Laporan PEMANTIK meliputi hasil pemantauan secara berkala terhadap target dan pelaksanaan kegiatan, permasalahan, strategi dan kegiatan, waktu dan penanggung jawab penyelesaian permasalahan yang telah ditetapkan secara berkala, serta arahan pimpinan dalam rangka peningkatan capaian kinerja.</p>
                            <div class="report-deadline"><span>Jadwal pelaporan</span><strong>Tanggal 1–10 setiap bulan</strong></div>
                        </div>
                    </details>
                </section>
            @endforeach
        </div>
    @elseif(request()->routeIs('pelaporan.bappenas.*'))
        @if(session('bappenas_status'))<p class="report-link-feedback" role="status">{{ session('bappenas_status') }}</p>@endif
        @if($errors->any())<div class="report-link-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        <div class="report-year-list">
            @foreach(request()->routeIs('pelaporan.bappenas.2025') ? [2025] : range(2025, 2029) as $bappenasYear)
                @php $bappenasLink = $bappenasLinks[$bappenasYear] ?? null; @endphp
                <section class="report-year-row">
                    <div class="report-year-picture report-bappenas-picture">
                        @if($bappenasLink)
                            <a class="report-direct-image" href="{{ $bappenasLink }}" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen Bappenas tahun {{ $bappenasYear }} di tab baru" title="Buka dokumen {{ $bappenasYear }}"><img src="{{ asset('images/sakira-bappenas.svg') }}" alt="Ilustrasi capaian Bappenas tahun {{ $bappenasYear }}"><svg class="report-external-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="M14 4h6v6M20 4l-9 9M10 5H5v14h14v-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                        @else
                            <img src="{{ asset('images/sakira-bappenas.svg') }}" alt="Ilustrasi capaian Bappenas tahun {{ $bappenasYear }}; tautan belum tersedia">
                        @endif
                        <details class="report-link-editor report-plus-editor" @if((int) old('year') === $bappenasYear && $errors->any()) open @endif>
                            <summary aria-label="Tambah atau edit tautan tahun {{ $bappenasYear }}" title="Tambah atau edit tautan {{ $bappenasYear }}"><span aria-hidden="true">+</span></summary>
                            <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot method="POST" action="{{ route('pelaporan.bappenas.links.store') }}">
                                @csrf
                                <input type="hidden" name="year" value="{{ $bappenasYear }}">
                                <label for="bappenas-url-{{ $bappenasYear }}">Tautan Google Drive / Sheets · {{ $bappenasYear }}</label>
                                <input id="bappenas-url-{{ $bappenasYear }}" type="url" name="url" value="{{ (int) old('year') === $bappenasYear ? old('url') : $bappenasLink }}" placeholder="https://drive.google.com/..." maxlength="2048" required>
                                <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan Tautan</button>
                            </form>
                        </details>
                    </div>
                    <details class="report-bappenas-copy report-bappenas-explanation">
                        <summary><span><small>MONITORING &amp; EVALUASI</small><h2>Tahun {{ $bappenasYear }}</h2></span><svg class="report-explanation-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
                        <div class="report-bappenas-description">
                            <p>e-Monev Bappenas menjadi sarana pelaporan realisasi hasil pemantauan rencana kerja Kementerian/Lembaga secara triwulanan. Pemantauan ini mendukung evaluasi pelaksanaan rencana pembangunan, pencapaian target, serta integrasi data antara pusat dan daerah.</p>
                            <p>Pelaporan capaian kinerja hingga ke level komponen.</p>
                            <div class="report-bappenas-notice"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="16" rx="3" stroke="currentColor" stroke-width="2"/><path d="M7 3v4m10-4v4M3 10h18M7 14h2m3 0h2m3 0h1M7 17h2m3 0h2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><div><span>Jadwal pelaporan</span><strong>Tanggal 1–5 setiap bulan</strong></div></div>
                            @if(!$bappenasLink)<p class="report-explanation-pending">Dokumen tahun {{ $bappenasYear }} belum tersedia.</p>@endif
                        </div>
                    </details>
                </section>
            @endforeach
        </div>
    @else
    <div class="report-portal-content">
        <h2>{{ $reportYear ? 'Capaian Tahun '.$reportYear : 'Dokumen & Tautan' }}</h2>
        <p>Tautan dokumen belum tersedia.</p>
    </div>
    @endif
</section>
@endif
@endsection
