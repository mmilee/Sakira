@php
    $ikkSemester = (int) request('month', 1) <= 6 ? 1 : 2;
    $ikkKumulatif = app(\App\Services\SakiraIkkKumulatif::class)->get((int) $selectedYear, $ikkSemester);
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-kumulatif.css') }}?v=20261029-chart-leaf-1">
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-kumulatif-settings.css') }}?v=20261218-design-4-topright">
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-kumulatif-preview.css') }}?v=20261218-7wilker-v5-inline-trigger">
<section class="ik-chart-panel" aria-label="Capaian Kumulatif Bulanan">
    <header class="ik-chart-header">
        <span aria-hidden="true">▥</span>
        <h2>Capaian Kumulatif Bulanan</h2>
        @can('manage-kinerja')
        <div id="ik-source-settings" class="ik-source-admin ik-source-admin-inline" data-year="{{ (int)$selectedYear }}" data-semester="{{ $ikkSemester }}" data-endpoint="{{ url('/monev/ikk-kumulatif') }}">
            <button type="button" id="ik-source-open" class="ik-source-config-button">⚙ Atur Sumber &amp; Pemetaan Data</button>
        </div>
        @endcan
    </header>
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
@can('manage-kinerja')
@php($ikSourceSettings = app(\App\Services\SakiraIkkKumulatif::class)->settings((int)$selectedYear, $ikkSemester))
<dialog id="ik-source-dialog" class="ik-source-dialog" aria-labelledby="ik-source-title"><div class="ik-dialog-shell">
<header class="ik-dialog-header"><div><span class="ik-dialog-eyebrow">KONFIGURASI DATA</span><h2 id="ik-source-title">Atur Capaian Kumulatif Bulanan</h2><p>Kelola sumber spreadsheet, empat kategori pengawasan, dan rincian tujuh wilayah kerja.</p></div><button type="button" class="ik-dialog-x" data-close aria-label="Tutup">×</button></header>
<form id="ik-source-form">@csrf
<div class="ik-period-settings" data-period-settings
 data-route-template="{{ route('monev.ikk-tim-kerja', ['year' => '__YEAR__', 'month' => '__MONTH__']) }}">
 <label class="ik-period-year"><span>Tahun</span><input type="number" id="ik-config-year" min="2020" max="2100" value="{{ (int)$selectedYear }}" aria-label="Tahun pengaturan"></label>
 <div class="ik-period-semester"><span>Semester</span><div role="group" aria-label="Pilih semester">
  <button type="button" data-config-semester="1" class="{{ $ikkSemester === 1 ? 'is-active' : '' }}" aria-pressed="{{ $ikkSemester === 1 ? 'true' : 'false' }}">Semester 1</button>
  <button type="button" data-config-semester="2" class="{{ $ikkSemester === 2 ? 'is-active' : '' }}" aria-pressed="{{ $ikkSemester === 2 ? 'true' : 'false' }}">Semester 2</button>
 </div></div>
 <span class="ik-period-range">{{ $ikkSemester === 1 ? 'Januari – Juni' : 'Juli – Desember' }}</span>
</div>
<div class="ik-config-tabs" role="tablist" aria-label="Bagian pengaturan"><button type="button" class="is-active" role="tab" aria-selected="true" data-tab="connection"><span>01</span> Koneksi Sumber</button><button type="button" role="tab" aria-selected="false" data-tab="mapping"><span>02</span> Pemetaan Data</button></div>
<section class="ik-config-pane is-active" role="tabpanel" data-pane="connection"><div class="ik-pane-heading"><div><h3>Koneksi Google Sheets</h3><p>Masukkan tautan file dan nama tab. GID akan dicari otomatis oleh sistem.</p></div><span class="ik-step-icon">↗</span></div>
<label class="ik-field ik-field-full"><span>Tautan Google Sheets</span><input name="sheet_url" type="url" required value="{{ !empty($ikSourceSettings['id']) ? 'https://docs.google.com/spreadsheets/d/'.$ikSourceSettings['id'].'/edit' : '' }}" placeholder="https://docs.google.com/spreadsheets/d/.../edit"><small>Gunakan tautan file sumber yang dapat diakses oleh akun layanan SaKiRa.</small></label>
<label class="ik-field ik-field-full"><span>Nama tab sumber</span><input name="tab" maxlength="100" required value="{{ $ikSourceSettings['tab'] ?? ($ikkSemester === 1 ? 'Rekap S - I' : 'Rekap S - II') }}" placeholder="Contoh: Rekap S - I"><small>Contoh: Rekap S - I atau Rekap S - II. Tidak perlu mengisi GID.</small></label>
<div class="ik-info-note"><span>i</span><p>Pengaturan ini berlaku untuk <strong>Tahun {{ (int)$selectedYear }} · Semester {{ $ikkSemester }}</strong>. Semester lainnya memiliki konfigurasi tersendiri.</p></div><div class="ik-pane-actions"><button type="button" class="ik-primary-next" data-next="mapping">Lanjut ke Pemetaan <span>→</span></button></div></section>
<section class="ik-config-pane" role="tabpanel" data-pane="mapping" hidden>
<div class="ik-pane-heading"><div><h3>Pemetaan 7 Wilayah Kerja</h3><p>Ambil nilai dari baris ringkasan berwarna cokelat/oranye pada NV10 – Matriks IKK Timker.</p></div><span class="ik-step-icon">▦</span></div>
<div class="ik-mapping-hint"><strong>Petunjuk:</strong> isi nomor baris untuk setiap wilayah sesuai posisi baris ringkasan cokelat/oranye. Kolom nilai awal adalah Y (Total Kinerja Tahunan), tetapi semua nomor baris dan kolom tetap dapat diedit.</div>
<div class="ik-wilker-category-list">
@foreach(['Alat Angkut','Orang','Barang','Lingkungan'] as $ci=>$categoryName)
 @php($categoryMap=$ikSourceSettings['categories'][$ci]['regions'] ?? [])
 <details class="ik-wilker-category" {{ $ci===0 ? 'open' : '' }}>
  <summary><span class="ik-category-dot ik-dot-{{ $ci+1 }}"></span><strong>{{ $categoryName }}</strong><span class="ik-category-count">7 wilayah</span></summary>
  <div class="ik-wilker-table-wrap">
   <div class="ik-wilker-head"><span>Wilayah Kerja</span><span>Baris Data</span><span>Kolom Nilai</span></div>
   @foreach(['Pelabuhan Induk – Pelabuhan Trisakti Banjarmasin','Wilayah Kerja Bandara Syamsudin Noor','Wilayah Kerja Kotabaru','Wilayah Kerja Batulicin','Wilayah Kerja Satui','Wilayah Kerja Kintap','Wilayah Kerja Sei Puting'] as $ri=>$regionName)
    @php($regionMap=$categoryMap[$ri] ?? [])
    <div class="ik-wilker-row" data-wilker-row data-category-index="{{ $ci }}" data-region-index="{{ $ri }}">
     <strong>{{ $regionName }}</strong>
     <label><span class="sr-only">Baris {{ $regionName }} – {{ $categoryName }}</span><input name="row" type="number" min="1" max="20000" required value="{{ $regionMap['row'] ?? '' }}" placeholder="Nomor baris"></label>
     <label><span class="sr-only">Kolom nilai {{ $regionName }} – {{ $categoryName }}</span><input name="value_col" maxlength="3" required value="{{ $regionMap['value_col'] ?? 'Y' }}" placeholder="Y"></label>
    </div>
   @endforeach
  </div>
 </details>
@endforeach
</div>
<div class="ik-preview-region"><div class="ik-preview-heading"><strong>Pratinjau Data Wilayah Kerja</strong><span>7 Wilayah</span></div><p>Nilai diambil langsung dari kolom Y (Total Kinerja Tahunan) pada baris ringkasan setiap wilayah.</p><div class="ik-preview-table-wrap"><table class="ik-preview-table"><thead><tr><th>No</th><th>Wilayah Kerja</th><th>Total Tahunan</th></tr></thead><tbody data-ik-region-preview><tr><td colspan="3">Membaca pratinjau data…</td></tr></tbody></table></div></div>
<div class="ik-info-note"><span>i</span><p>Baris tidak dikunci. Jika posisi baris cokelat/oranye berubah di Google Sheets, ubah nomor baris di sini lalu simpan.</p></div>
<p class="ik-save-message" data-ik-msg role="status" aria-live="polite">Pemetaan disimpan terpisah untuk tahun dan semester yang dipilih.</p>
<div class="ik-pane-actions ik-pane-actions-split"><button type="button" class="ik-back-button" data-next="connection">← Kembali</button><div><button type="button" class="ik-cancel-button" data-close>Batal</button><button type="submit" class="ik-save-button">Simpan Pemetaan <span>✓</span></button></div></div>
</section></form></div></dialog>
<script type="application/json" id="ik-source-settings-data">{!! json_encode($ikSourceSettings, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) !!}</script>
<script src="{{ asset('js/sakira-ikk-kumulatif-settings.js') }}?v=20261218-7wilker-v5-inline-trigger" defer></script>
@endcan
<script type="application/json" id="ik-kumulatif-data">@json($ikkKumulatif)</script>
<script src="{{ asset('js/sakira-ikk-kumulatif.js') }}?v=20261029-chart-leaf-1" defer></script>

@include('monev.ikk-support')

{{-- SAKIRA PORT TOOLTIP START --}}
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-port-tooltip.css') }}?v=20261101-port-hover-2">
<script src="{{ asset('js/sakira-ikk-port-tooltip.js') }}?v=20261101-port-hover-2" defer></script>
{{-- SAKIRA PORT TOOLTIP END --}}
