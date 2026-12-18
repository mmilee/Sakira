@php($supportSettings = app(\App\Services\SakiraIkkSupport::class)->settings((int) $selectedYear, $ikkSemester))
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-support.css') }}?v=20261218-source-inline-3">
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-layanan.css') }}?v=20261101-layanan-match-2">
<section id="ikk-support" class="is-panel sl-panel" data-year="{{ (int) $selectedYear }}" data-semester="{{ $ikkSemester }}" data-endpoint="{{ url('/monev/ikk-support') }}">
  <header class="sl-header">
    <span class="sl-header-flower" aria-hidden="true"></span>
    <div class="sl-heading">
      <div class="sl-eyebrow">PENGUKURAN KINERJA</div>
      <h2>Kinerja Layanan <span class="sl-title-tail">Internal <em>&amp;</em> Publik</span></h2>
      <p class="sl-period">Semester {{ $ikkSemester }} Tahun {{ (int) $selectedYear }}</p>
    </div>
    <div class="sl-header-actions">
      <div class="sl-switch" role="group" aria-label="Pilihan tampilan layanan">
        <button type="button" data-sl-mode="table" aria-pressed="false" aria-controls="sl-ikk-table">Tabel</button>
        <button type="button" data-sl-mode="graph" aria-pressed="true" aria-controls="sl-ikk-graph">Grafik</button>
      </div>
      @can('manage-kinerja')
      <button type="button" id="is-open" class="is-source-inline-button" aria-haspopup="dialog" aria-controls="is-dialog">⚙ Atur Sumber Tabel</button>
      @endcan
      <a data-is-link class="is-source" href="#" hidden target="_blank" rel="noopener noreferrer" aria-label="Buka sumber Google Sheets" title="Buka sumber Google Sheets">↗</a>
    </div>
  </header>
  <div class="sl-body">
    <div class="sl-source">
      <p data-is-status role="status">Menyiapkan data periode ini…</p>
      <span data-sl-count>Memuat…</span>
    </div>
    <div id="sl-ikk-graph" data-sl-graph>
      <div class="sl-chart" data-sl-chart></div>
      <p data-sl-empty role="status">Menyiapkan grafik periode ini…</p>
      <nav class="sl-pager" data-sl-pager aria-label="Halaman indikator" hidden>
        <button type="button" data-sl-previous disabled>‹ Sebelumnya</button>
        <span data-sl-range aria-live="polite"></span>
        <button type="button" data-sl-next>Berikutnya ›</button>
      </nav>
    </div>
    <div id="sl-ikk-table" class="is-table-scroll" data-sl-table hidden>
      <table aria-label="Rincian seluruh nilai kinerja layanan internal dan publik">
        <thead><tr><th scope="col">No.</th><th scope="col">Indikator</th><th scope="col">Nilai</th></tr></thead>
        <tbody data-is-body><tr><td colspan="3">Memuat data periode ini…</td></tr></tbody>
      </table>
    </div>
    <footer class="sl-footer"><span>Angka asli · satuan mengikuti sumber</span><span class="sl-vine" aria-hidden="true"></span></footer>
  </div>
  <div id="sl-ikk-tooltip" class="sl-tooltip" data-sl-tooltip role="tooltip" hidden>
    <div data-sl-tip-name></div><strong data-sl-tip-value></strong>
  </div>
</section>
@can('manage-kinerja')
<dialog id="is-dialog" aria-labelledby="is-title">
 <header><div><h2 id="is-title">Atur Sumber Tabel</h2><p>Rincian Nilai Dukungan Manajemen</p></div><button type="button" data-is-close aria-label="Tutup">×</button></header>
 <p class="is-period">Semester {{ $ikkSemester }} · Tahun {{ (int) $selectedYear }} <small>Mengikuti pilihan grafik di atas</small></p>
 <form id="is-form">@csrf
 <label>Tautan Google Sheets<input type="url" name="sheet_url" required maxlength="2048" value="{{ $supportSettings['id'] ? 'https://docs.google.com/spreadsheets/d/'.$supportSettings['id'].'/edit' : '' }}"></label>
 <label>Nama tab<input list="is-tab-list" name="sheet" required maxlength="100" value="{{ $supportSettings['sheet'] }}"><select id="is-tab-select" hidden aria-label="Pilih tab dari file"></select></label>
 <datalist id="is-tab-list"></datalist><div class="is-source-actions"><button type="button" data-is-tabs class="is-outline">Pilih tab dari file</button> <button type="button" data-is-load class="is-outline">↻ Muat Indikator</button></div>
 <h3>Indikator yang Ditampilkan</h3><div id="is-rows"></div>
 <button type="button" data-is-add class="is-outline">＋ Tambah Indikator</button>
 <p data-is-message role="status">Pilih indikator dari sumber. Gunakan Tambah manual jika belum tersedia.</p>
 <footer><button type="button" data-is-load class="is-outline">Uji Koneksi</button><button type="button" data-is-close class="is-outline">Batal</button><button type="submit" class="is-save">Simpan Sumber</button></footer>
 </form>
</dialog>
<script type="application/json" id="is-settings">{!! json_encode($supportSettings, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
@endcan
<script src="{{ asset('js/sakira-ikk-support.js') }}?v=20261218-source-inline-3" defer></script>
<script src="{{ asset('js/sakira-ikk-layanan.js') }}?v=20261101-layanan-match-2" defer></script>
