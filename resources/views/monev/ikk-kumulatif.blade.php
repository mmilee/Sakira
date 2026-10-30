@php
    $ikkSemester = (int) request('month', 1) <= 6 ? 1 : 2;
    $ikkKumulatif = app(\App\Services\SakiraIkkKumulatif::class)->get((int) $selectedYear, $ikkSemester);
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-kumulatif.css') }}?v=20261029-chart-leaf-1">
<section class="ik-chart-panel" aria-label="Capaian Kumulatif Bulanan">
    <header class="ik-chart-header"><span aria-hidden="true">▥</span><h2>Capaian Kumulatif Bulanan</h2></header>
    <div class="ik-chart-body">
        <div class="ik-period-controls">
        <nav class="ik-semesters" aria-label="Pilih semester">
            @foreach([1, 2] as $sem)
            <a href="{{ route('monev.ikk-tim-kerja', ['year' => $selectedYear, 'month' => $sem === 1 ? 1 : 7]) }}" class="{{ $ikkSemester === $sem ? 'is-active' : '' }}" @if($ikkSemester === $sem) aria-current="page" @endif>Semester {{ $sem }}</a>
            @endforeach
        </nav>
        <div class="ik-categories" aria-label="Pilih kategori" role="group">
            @foreach(['Alat Angkut', 'Orang', 'Barang', 'Lingkungan'] as $i => $category)
            <button type="button" data-ik-category="{{ $i }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}">{{ $category }}</button>
            @endforeach
        </div>
        </div>
        <div class="ik-graph-card">
            <div class="ik-graph-status"><span data-ik-status role="status">{{ $ikkKumulatif['error'] ?? 'Menyiapkan grafik…' }}</span></div>
            <h3 id="ik-graph-title" class="ik-graph-title" data-ik-title data-year="{{ (int) $selectedYear }}" data-semester="{{ $ikkSemester }}" aria-live="polite">Pelabuhan/Bandara yang Melakukan Pengawasan Alat Angkut Semester {{ $ikkSemester }} Tahun {{ (int) $selectedYear }}</h3>
            <div class="ik-graph-top"><strong>Total: <span data-ik-total>—</span></strong>@if($ikkKumulatif['url'])<a href="{{ $ikkKumulatif['url'] }}" target="_blank" rel="noopener noreferrer" class="ik-source-icon" aria-label="Buka sumber Google Sheets" title="Buka Google Sheets"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3h7v7M21 3l-11 11M10 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5"/></svg></a>@endif</div>
            <div class="ik-graph-scroll"><svg data-ik-chart viewBox="0 0 1050 360" role="img" aria-label="Grafik capaian tujuh wilayah kerja"><text x="525" y="160" text-anchor="middle">Menyiapkan grafik…</text></svg></div>
            <noscript>Aktifkan JavaScript untuk menampilkan grafik.</noscript>
        </div>
    </div>
</section>
<script type="application/json" id="ik-kumulatif-data">@json($ikkKumulatif)</script>
<script src="{{ asset('js/sakira-ikk-kumulatif.js') }}?v=20261029-chart-leaf-1" defer></script>

@include('monev.ikk-support')
