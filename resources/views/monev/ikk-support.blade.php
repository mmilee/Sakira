@php($supportSettings = app(\App\Services\SakiraIkkSupport::class)->settings((int) $selectedYear, $ikkSemester))
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-support.css') }}?v=20261029-emerald-table-1">
<section id="ikk-support" class="is-panel" data-year="{{ (int) $selectedYear }}" data-semester="{{ $ikkSemester }}" data-endpoint="{{ url('/monev/ikk-support') }}">
 <header><div><h2>Rincian Nilai Dukungan Manajemen</h2><p>Semester {{ $ikkSemester }} Tahun {{ (int) $selectedYear }}</p></div><a data-is-link class="is-source" href="#" hidden target="_blank" rel="noopener noreferrer" aria-label="Buka sumber Google Sheets" title="Buka sumber Google Sheets">↗</a></header>
 <p data-is-status role="status">Menyiapkan tabel…</p>
 <div class="is-table-scroll"><table><thead><tr><th scope="col">No.</th><th scope="col">Indikator</th><th scope="col">Nilai</th></tr></thead><tbody data-is-body><tr><td colspan="3">Memuat data periode ini…</td></tr></tbody></table></div>
</section>
@can('manage-kinerja')
<button type="button" id="is-open" hidden>⚙ Atur Sumber Tabel</button>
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
<script src="{{ asset('js/sakira-ikk-support.js') }}?v=20261029-emerald-table-1" defer></script>
