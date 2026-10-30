<link rel="stylesheet" href="{{ asset('css/sakira-monthly.css').'?v=20261014-1213' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-monthly-semester.css').'?v=20261020-auto-axis' }}">
@php
$monthlyLinkAdmin = auth()->user() && auth()->user()->can('manage-kinerja');
$monthlyLinkReopen = $errors->getBag('nv9Link')->any();
$monthlyIsSemester = ($monthly['kind'] ?? '') === 'semester' || ($monthly['configured'] ?? true) === false;
$monthlySelectedMonth = (int) $monthly['month'];
$monthlySemester = $monthlySelectedMonth <= 6 ? 1 : 2;
$monthlySheetUrl = app(\App\Services\SakiraMonthlyLink::class)->url($monthlySemester, (int) $year);
$monthlySemesterName = $monthlySemester === 1 ? 'I' : 'II';
$monthlyPeriodMonths = $monthlySemester === 1 ? range(0, 5) : range(6, 11);
@endphp
<details class="sm-panel" open>
<summary><span class="sm-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="5" width="16" height="16" rx="3"/><path d="M8 3v4m8-4v4M4 11h16m-11 4h2m3 0h2m-7 3h2"/></svg></span><span><small class="sm-eyebrow">PEMANTAUAN KINERJA</small><strong>{{ $monthlyIsSemester ? 'Pemantauan Capaian Semester' : 'Pemantauan Realisasi Bulanan' }}</strong></span><span class="sm-sheet-actions" data-sm-sheet-actions>
@if($monthlySheetUrl !== '')
<a class="sm-sheet-link sm-header-sheet-link" href="{{ $monthlySheetUrl }}" title="Google Sheets Semester {{ $monthlySemesterName }}" target="_blank" rel="noopener noreferrer">▤ Buka Google Sheets ↗</a>
@elseif($monthlyLinkAdmin)
<button class="sm-sheet-link sm-header-sheet-link" type="button" data-sm-link-open>＋ Up tautan</button>
@else
<span class="sm-link-empty">Tautan belum tersedia</span>
@endif
@if($monthlyLinkAdmin && $monthlySheetUrl !== '')
<button class="sm-link-edit" type="button" data-sm-link-open aria-label="Edit tautan Google Sheets" title="Edit tautan">✎ <span>Edit tautan</span></button>
@endif
</span><span class="sm-chevron" aria-hidden="true">⌄</span></summary>
<div class="sm-body" id="sakira-monthly" data-url="{{ route('pengukuran.monthly.data') }}">
@if(session('nv9_link_success'))
<p class="sm-link-notice" role="status">{{ session('nv9_link_success') }}</p>
@endif
<nav class="sm-semester-choices" aria-label="Pilih semester pemantauan">
<a href="{{ route($monthlyFilterRoute ?? 'pengukuran.index', ['year' => $year, 'month' => $monthlySemester === 1 ? $monthlySelectedMonth : 1]) }}" class="sm-semester-choice {{ $monthlySemester === 1 ? 'is-active' : '' }}" @if($monthlySemester === 1) aria-current="page" @endif><span class="sm-semester-symbol" aria-hidden="true">I</span><span><strong>Semester I</strong><small>Januari–Juni {{ $year }}</small></span><span class="sm-semester-check" aria-hidden="true">{{ $monthlySemester === 1 ? '✓' : '→' }}</span></a>
<a href="{{ route($monthlyFilterRoute ?? 'pengukuran.index', ['year' => $year, 'month' => $monthlySemester === 2 ? $monthlySelectedMonth : 7]) }}" class="sm-semester-choice {{ $monthlySemester === 2 ? 'is-active' : '' }}" @if($monthlySemester === 2) aria-current="page" @endif><span class="sm-semester-symbol" aria-hidden="true">II</span><span><strong>Semester II</strong><small>Juli–Desember {{ $year }}</small></span><span class="sm-semester-check" aria-hidden="true">{{ $monthlySemester === 2 ? '✓' : '→' }}</span></a>
</nav><p class="sm-semester-help">{{ $monthlyIsSemester ? 'Rekap parameter per pelabuhan/bandara dari sumber semester yang dipilih.' : 'Pilih semester, lalu pilih bulan untuk melihat realisasi kegiatan.' }}</p>
<div class="sm-toolbar"><form class="sm-filter" action="{{ route($monthlyFilterRoute ?? 'pengukuran.index') }}" method="GET">
<label>Tahun<input type="number" name="year" min="{{ isset($monthlyFilterRoute) ? 2025 : 2020 }}" max="{{ isset($monthlyFilterRoute) ? 2029 : 2100 }}" value="{{ $year }}" required></label>
@if($monthlyIsSemester)
<input type="hidden" name="month" value="{{ $monthlySelectedMonth }}">
@else
<label>Bulan
<select name="month">
@foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $label)
@if(in_array($i, $monthlyPeriodMonths, true))
<option value="{{ $i+1 }}" @selected($monthlySelectedMonth === $i+1)>{{ $label }}</option>
@endif
@endforeach
</select>
</label>
@endif
<button type="submit">Tampilkan <span aria-hidden="true">→</span></button>
</form></div>
<div class="sm-sync-line"><span class="sm-sync-dot" aria-hidden="true"></span><p class="sm-sync" data-sm-status role="status">Menunggu data sinkronisasi…</p></div>
<p class="sm-error" data-sm-error role="alert" @if(!$monthly['error']) hidden @endif>{{ $monthly['error'] }}</p>
@if($monthlyIsSemester)
<div class="sm-stats" aria-label="Ringkasan rekap semester"><div><span class="sm-stat-icon" aria-hidden="true">▦</span><span><small>Parameter dalam filter</small><strong data-sm-total>—</strong></span></div><div><span class="sm-stat-icon sm-stat-ready" aria-hidden="true">✓</span><span><small>Data tersedia</small><strong data-sm-ready>—</strong></span></div><div><span class="sm-stat-icon sm-stat-wait" aria-hidden="true">◷</span><span><small>Belum ada data</small><strong data-sm-empty>—</strong></span></div></div>
<div class="sm-tools sr-tools"><label>Cari parameter<input type="search" data-sm-search placeholder="Cari dokumen, pengawasan, orang…"></label><button type="button" data-sm-reset>Reset pencarian</button></div>
<section class="sm-chart"><div class="sm-chart-heading"><div><span class="sm-eyebrow">REKAP SEMESTER {{ $monthlySemesterName }}</span><h3 data-sr-chart-title>Capaian per pelabuhan/bandara</h3><p>Perbandingan nilai parameter pada tujuh wilayah kerja · {{ $year }}.</p></div><label>Pilih parameter<select data-sm-indicator><option value="">Belum ada parameter</option></select></label></div><div class="sr-selected-values"><span>Target sumber <strong data-sr-target>—</strong></span><span>Total dari sheet <strong data-sr-total>—</strong></span></div><svg data-sm-chart viewBox="0 0 1000 300" role="img" aria-label="Perbandingan capaian per pelabuhan/bandara"></svg><p class="sm-chart-note" data-sm-chart-note></p></section>
<section class="sm-register"><div class="sm-register-heading"><div><span class="sm-eyebrow">RINCIAN REKAP</span><h3>Rekap capaian Semester {{ $monthlySemesterName }}</h3></div><span class="sm-table-hint">Target, nilai per wilker, dan total dari sumber</span></div><div class="sm-table-wrap sr-table-wrap" tabindex="0" role="region" aria-label="Tabel rekap per pelabuhan/bandara, dapat digulir"><table><thead data-sr-head></thead><tbody data-sm-rows><tr><td>Memuat rekap semester…</td></tr></tbody></table></div><div class="sm-pagination"><span data-sm-count role="status"></span><div><button type="button" data-sm-prev>‹ Sebelumnya</button><button type="button" data-sm-next>Berikutnya ›</button></div></div></section>
@else
<div class="sm-stats" aria-label="Ringkasan kegiatan sesuai filter"><div><span class="sm-stat-icon" aria-hidden="true">▦</span><span><small>Kegiatan dalam filter</small><strong data-sm-total>—</strong></span></div><div><span class="sm-stat-icon sm-stat-ready" aria-hidden="true">✓</span><span><small>Data tersedia</small><strong data-sm-ready>—</strong></span></div><div><span class="sm-stat-icon sm-stat-wait" aria-hidden="true">◷</span><span><small>Belum ada data</small><strong data-sm-empty>—</strong></span></div></div>
<div class="sm-tools"><label>Penanggung jawab<select data-sm-team><option value="">Semua tim</option></select></label><label>Wilayah kerja<select data-sm-location><option value="">Semua wilayah</option></select></label><label>Cari kegiatan<input type="search" data-sm-search placeholder="Cari kapal, surveilans, anggaran…"></label><button type="button" data-sm-reset>Reset filter</button></div>
<section class="sm-chart"><div class="sm-chart-heading"><div><span class="sm-eyebrow">TREN REALISASI</span><h3>Perkembangan per bulan</h3><p>Tren Semester {{ $monthlySemesterName }} · {{ $monthlySemester === 1 ? 'Januari–Juni' : 'Juli–Desember' }} {{ $year }} · sesuai satuan kegiatan.</p></div><label>Pilih kegiatan<select data-sm-indicator><option value="">Belum ada kegiatan</option></select></label></div><svg data-sm-chart viewBox="0 0 900 230" role="img" aria-label="Grafik realisasi bulanan"></svg><p class="sm-chart-note" data-sm-chart-note></p></section>
<section class="sm-register"><div class="sm-register-heading"><div><span class="sm-eyebrow">RINCIAN KEGIATAN</span><h3>Realisasi bulan terpilih</h3></div><span class="sm-table-hint">25 kegiatan per halaman</span></div>
<div class="sm-table-wrap" tabindex="0" role="region" aria-label="Tabel realisasi bulanan, dapat digulir"><table><thead><tr><th>Parameter kegiatan</th><th>Target acuan</th><th>Realisasi</th><th>Status data</th></tr></thead><tbody data-sm-rows><tr><td colspan="4">Memuat data bulanan…</td></tr></tbody></table></div>
<div class="sm-pagination"><span data-sm-count role="status"></span><div><button type="button" data-sm-prev aria-label="Halaman sebelumnya">‹ Sebelumnya</button><button type="button" data-sm-next aria-label="Halaman berikutnya">Berikutnya ›</button></div></div></section>
@endif
<details class="sm-explanation"><summary>Cara membaca data <span aria-hidden="true">+</span></summary><p>{{ $monthlyIsSemester ? 'Angka diambil dari kolom target, setiap wilker, dan TOTAL pada tab sumber. Total dan persentase mengikuti hasil Google Sheets, tidak dijumlahkan ulang. Baris tanpa nama parameter tidak ditambahkan sebagai kegiatan terpisah.' : 'Target acuan mengikuti kolom target pada tab sumber Google Sheets' }} dan tetap mengikuti satuan serta konteks pada sumber. Grafik memakai realisasi dalam satuan sumber. Sel kosong ditampilkan sebagai “Belum ada data”; angka nol yang diisi tetap ditampilkan sebagai 0. Tautan menentukan sumber data semester yang dipilih. {{ $monthlyIsSemester ? 'Grafik membandingkan nilai antarwilker untuk satu parameter.' : 'Grafik menampilkan enam bulan semester tersebut.' }} Data sumber diperiksa otomatis saat halaman aktif; pembaruan memerlukan akses Google Sheets yang sesuai.</p></details>
</div></details>
<script type="application/json" id="sakira-monthly-data">@json($monthly)</script>
<script src="{{ asset('js/sakira-parameter-picker.js') }}?v=20261020-auto-axis" defer></script>
@if($monthlyIsSemester)
<script src="{{ asset('js/sakira-semester-recap.js') }}?v=20261020-auto-axis" defer></script>
@else
<script src="{{ asset('js/sakira-monthly.js').'?v=20261020-auto-axis' }}" defer></script>
@endif

@if($monthlyLinkAdmin)
<dialog id="sm-link-dialog" class="sm-link-dialog" aria-labelledby="sm-link-title" data-reopen="{{ $monthlyLinkReopen ? '1' : '0' }}">
<form method="POST" action="{{ route('sakira-monthly-link.update') }}">
@csrf
<input type="hidden" name="nv9_sheet_year" value="{{ $year }}">
<input type="hidden" name="nv9_sheet_semester" value="{{ $monthlySemester }}">
<header><div><small>KHUSUS ADMIN</small><h2 id="sm-link-title">{{ $monthlySheetUrl !== '' ? 'Edit tautan' : 'Up tautan' }} · Semester {{ $monthlySemesterName }}</h2></div><button type="button" data-sm-link-close aria-label="Tutup pengaturan">×</button></header>
<div class="sm-link-dialog-body">
<label for="sm-sheet-url">Tautan Google Sheets Semester {{ $monthlySemesterName }}</label>
<input id="sm-sheet-url" name="nv9_sheet_url" type="url" maxlength="2048" value="{{ $monthlyLinkReopen ? old('nv9_sheet_url') : $monthlySheetUrl }}" placeholder="https://docs.google.com/spreadsheets/d/…/edit">
<p>Tautan ini khusus Semester {{ $monthlySemesterName }}. Kosongkan lalu simpan untuk menghapusnya. Tautan tahun dan semester lain tidak berubah.</p>
<p class="sm-link-scope">Simpan tautan untuk memperbarui angka, tabel, dan grafik semester ini. Buka tab rekap semester di Google Sheets, lalu salin tautan lengkapnya. Aplikasi mengenali parameter, target, nilai per wilker, dan total untuk tahun {{ $year }}. Semester lainnya boleh kosong.</p>
@if($monthlyLinkReopen)
<p class="sm-link-error" role="alert">{{ $errors->getBag('nv9Link')->first('nv9_sheet_url') }}</p>
@endif
</div>
<footer><button type="button" data-sm-link-close>Batal</button><button type="submit" class="sm-link-save">Simpan &amp; sinkronkan</button></footer>
</form>
</dialog>
@endif
<script src="{{ asset('js/sakira-monthly-link.js') }}?v=20261020-auto-axis" defer></script>
