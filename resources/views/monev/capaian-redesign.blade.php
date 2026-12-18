@php
$ykYear = (int) $selectedYear;
$ykYears = collect(range(2025, 2029))->merge($years)->push($ykYear)->map(fn ($value) => (int) $value)->unique()->sort()->values();
$ykDocumentUrl = $documents->get($ykYear)?->url;
$ykReopen = $errors->any() && (int) old('year') === $ykYear;
$ykYearReopen = $errors->any() && old('new_year') !== null;
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-redesign.css') }}?v=20261019-2">
<section class="yk-page" aria-labelledby="yk-title">
<header class="yk-heading"><div><a class="yk-breadcrumb" href="{{ route('capaian.berkala') }}">@include('monev.capaian-icon',['ykIcon'=>'home']) <span>Pengukuran Kinerja <i>/</i> Capaian Berkala</span></a><h1 id="yk-title">Capaian Kinerja</h1><p>Pantau capaian, evaluasi pelaksanaan, dan tindak lanjut perbaikan.</p></div>
@can('manage-kinerja')<div class="yk-admin"><span>Khusus Admin</span></div>@endcan
</header>
@if(session('success'))<p class="yk-notice" role="status">{{ session('success') }}</p>@endif
@if($errors->any())<div class="yk-error" role="alert"><strong>Dokumen belum tersimpan</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<nav class="yk-years" aria-label="Pilihan tahun capaian">
@foreach($ykYears as $ykOption)<a href="{{ route('monev.'.$category, ['year'=>$ykOption]) }}" class="{{ $ykOption === $ykYear ? 'is-selected' : '' }}" @if($ykOption === $ykYear) aria-current="page" @endif>@include('monev.capaian-icon',['ykIcon'=>'calendar'])<span>{{ $ykOption }}</span></a>@endforeach
@can('manage-kinerja')<button type="button" class="yk-add-year" id="yk-year-open" aria-controls="yk-year-dialog" aria-haspopup="dialog"><span aria-hidden="true">＋</span> Tambah Tahun</button>@endcan
</nav>
<div class="yk-layout">
<article class="yk-feature" aria-labelledby="yk-feature-title">
<div class="yk-art-wrap">@if($ykDocumentUrl)<a class="yk-art" href="{{ $ykDocumentUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen Monitoring dan Evaluasi tahun {{ $ykYear }} di tab baru"><img src="{{ asset($monevArtwork) }}" alt="{{ $monevArtworkAlt }}"></a>@else<div class="yk-art"><img src="{{ asset($monevArtwork) }}" alt="{{ $monevArtworkAlt }}"></div>@endif
@can('manage-kinerja')<button type="button" class="yk-edit-link" id="yk-settings-open" aria-label="Edit tautan dokumen tahun {{ $ykYear }}" aria-controls="yk-settings" aria-haspopup="dialog"><span aria-hidden="true">✎</span> Edit Tautan</button>@endcan</div>
<div class="yk-copy"><h2 id="yk-feature-title">Monitoring &amp; Evaluasi</h2><p class="yk-office">BKK Kelas I Banjarmasin</p><span class="yk-year-pill">@include('monev.capaian-icon',['ykIcon'=>'calendar']) Tahun {{ $ykYear }}</span><p class="yk-description">Pantau pelaksanaan kegiatan dan hasil kinerja secara berkala.</p>
@if($ykDocumentUrl)<a class="yk-primary" href="{{ $ykDocumentUrl }}" target="_blank" rel="noopener noreferrer">Buka Google Sheets @include('monev.capaian-icon',['ykIcon'=>'arrow'])</a>@else<span class="yk-empty">Dokumen tahun {{ $ykYear }} belum tersedia.</span>@endif
</div>
</article>
<section class="yk-semesters" aria-labelledby="yk-semesters-title"><h2 id="yk-semesters-title">Capaian per Semester</h2><p>Pilih periode untuk melihat rincian capaian.</p><div class="yk-semester-list">
@foreach([1=>['I','Januari – Juni'],2=>['II','Juli – Desember']] as $ykSemester=>$ykPeriod)
<a class="yk-semester" href="{{ route('capaian.year', ['year'=>$ykYear,'semester'=>$ykSemester]) }}"><span class="yk-report-icon">@include('monev.capaian-icon',['ykIcon'=>'report'])</span><span><strong>Semester {{ $ykPeriod[0] }}</strong><small>{{ $ykPeriod[1] }} {{ $ykYear }}</small></span><span class="yk-chevron">@include('monev.capaian-icon',['ykIcon'=>'chevron'])</span></a>
@endforeach
</div></section>
</div>
</section>
<a class="yk-back" href="{{ route('capaian.berkala') }}">← &nbsp; Capaian Kinerja Berkala</a>
@can('manage-kinerja')
<dialog class="yk-dialog" id="yk-settings" aria-labelledby="yk-dialog-title" data-auto-open="{{ $ykReopen ? '1' : '0' }}"><header><div><small>KHUSUS ADMIN</small><h2 id="yk-dialog-title">Edit tautan {{ $ykYear }}</h2></div><button type="button" data-yk-close aria-label="Tutup pengaturan">×</button></header><form method="POST" action="{{ route('monev.documents.store', ['category'=>$category]) }}">@csrf<input type="hidden" name="year" value="{{ $ykYear }}"><label for="yk-url">Link Google Sheets</label><input id="yk-url" name="url" type="url" maxlength="2048" value="{{ $ykReopen ? old('url') : $ykDocumentUrl }}" placeholder="https://docs.google.com/spreadsheets/d/…/edit"><p>Dokumen ini untuk tahun {{ $ykYear }}. Kosongkan link untuk menonaktifkan dokumen.</p><small class="yk-source-note">Sumber data capaian Semester I dan II tetap diatur pada halaman masing-masing semester.</small><footer><button type="button" data-yk-close>Batal</button><button type="submit" class="yk-save">Simpan tautan</button></footer></form></dialog>
<dialog class="yk-dialog" id="yk-year-dialog" aria-labelledby="yk-year-title" data-auto-open="{{ $ykYearReopen ? '1' : '0' }}"><header><div><small>KHUSUS ADMIN</small><h2 id="yk-year-title">Tambah tahun capaian</h2></div><button type="button" data-yk-year-close aria-label="Tutup tambah tahun">×</button></header><form method="POST" action="{{ route('sakira.capaian.years.store') }}">@csrf<label for="yk-new-year">Tahun baru</label><input id="yk-new-year" name="new_year" type="number" min="2030" max="2100" step="1" value="{{ old('new_year') }}" placeholder="Contoh: 2030" required><p>Tahun baru akan ditambahkan sebagai pilihan. Tautan dokumen dapat diatur setelah tahun dibuat.</p><footer><button type="button" data-yk-year-close>Batal</button><button type="submit" class="yk-save">Tambah Tahun</button></footer></form></dialog>
<script src="{{ asset('js/sakira-capaian-redesign.js') }}?v=20261103-3" defer></script>
@endcan
