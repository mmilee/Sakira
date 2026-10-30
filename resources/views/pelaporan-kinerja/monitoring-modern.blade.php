@php
$availableYears = array_column($monitorRows, 'year');
$preferredYear = (int) old('year', request('year', date('Y')));
$selectedYear = in_array($preferredYear, $availableYears, true) ? $preferredYear : ($availableYears[0] ?? null);
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-monitoring-modern.css').'?v=20261019-r2' }}">
<section class="monitor-modern" data-monitor-root>
 <div class="mm-topbar">
  @can('manage-kinerja')
   @if($selectedYear)<button class="mm-settings" type="button" data-monitor-settings data-pm-open="{{ $monitorPrefix }}-dialog-{{ $selectedYear }}" aria-label="Pengaturan dokumen tahun {{ $selectedYear }}"><span aria-hidden="true">⚙</span> Khusus Admin</button>@endif
  @endcan
 </div>
 <header class="mm-hero" style="--mm-image: url('{{ asset($monitorImage) }}')">
  <div class="mm-hero-copy"><small>SAKIRA / PELAPORAN KINERJA</small><h1>Monev {{ $monitorName }}</h1><p>{{ $monitorDescription }}</p></div>

 </header>
 @if(session($monitorKey.'_status'))<p class="mm-feedback" role="status">{{ session($monitorKey.'_status') }}</p>@endif
 <div class="mm-toolbar">
  <nav class="mm-years" aria-label="Pilih tahun dokumen {{ $monitorName }}">
  @foreach($monitorRows as $row)<button type="button" data-monitor-year="{{ $row['year'] }}" data-monitor-dialog="{{ $monitorPrefix }}-dialog-{{ $row['year'] }}" aria-controls="mm-{{ $monitorKey }}-{{ $row['year'] }}" aria-pressed="{{ $selectedYear === $row['year'] ? 'true' : 'false' }}">{{ $row['year'] }}</button>@endforeach
  </nav>
  @if($monitorKey === 'pemantik')
   @can('manage-kinerja')<button type="button" class="mm-add" data-pm-open="pm-dialog-new">＋ Tambah tahun</button>@endcan
  @else
   <a class="mm-achievement" href="{{ route('pelaporan.'.$monitorKey.'.2025') }}">Capaian Tahun 2025 ↗</a>
  @endif
 </div>
 @forelse($monitorRows as $row)
 <article class="mm-document" id="mm-{{ $monitorKey }}-{{ $row['year'] }}" data-monitor-panel="{{ $row['year'] }}" @if($selectedYear !== $row['year']) hidden @endif>
  @if($row['url'])<a class="mm-picture" href="{{ $row['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen {{ $monitorName }} tahun {{ $row['year'] }} di tab baru">@else<div class="mm-picture">@endif
   <img src="{{ asset($row['image'] ?: $monitorImage) }}" alt="Dokumen pemantauan {{ $monitorName }} tahun {{ $row['year'] }}"><span class="mm-picture-label">{{ $monitorName }} · {{ $row['year'] }}</span>
   @if($row['url'])<span class="mm-external" aria-hidden="true">↗</span>@endif
  @if($row['url'])</a>@else</div>@endif
  <div class="mm-copy"><h2>Dokumen Pemantauan {{ $monitorName }}</h2><p class="mm-institution">BKK Kelas I Banjarmasin</p><span class="mm-year-label"><span aria-hidden="true">▦</span> Tahun {{ $row['year'] }}</span><p>Dokumen pemantauan dan evaluasi {{ $monitorKey === 'kemenkeu' ? 'kinerja anggaran' : 'capaian kinerja' }} untuk mendukung pelaporan yang terarah dan berkelanjutan.</p><div class="mm-hint">{{ $row['url'] ? 'Klik gambar untuk membuka dokumen di tab baru.' : 'Tautan dokumen belum tersedia. Admin dapat menambahkannya melalui ikon pengaturan.' }}</div></div>
 </article>
 @empty<p class="mm-feedback">Belum ada tahun pelaporan. Admin dapat menambahkan tahun melalui tombol di atas.</p>@endforelse
 <div class="mm-information">
  <details><summary><span class="mm-info-icon" aria-hidden="true">i</span><span class="mm-summary-copy"><strong>Tentang {{ $monitorName }}</strong><small>Informasi pemantauan {{ $monitorKey === 'kemenkeu' ? 'kinerja anggaran' : 'kinerja' }}.</small></span><span class="mm-chevron" aria-hidden="true">⌄</span></summary><div class="mm-details-body"><p>{{ $monitorAbout }}</p><p>{{ $monitorMore }}</p><div class="mm-deadline"><span>Deadline pelaporan</span><strong>Tanggal {{ $monitorDeadline }} setiap bulan</strong></div></div></details>
  <details><summary><span class="mm-info-icon" aria-hidden="true">↗</span><span class="mm-summary-copy"><strong>Cara mengakses</strong><small>Panduan membuka dokumen.</small></span><span class="mm-chevron" aria-hidden="true">⌄</span></summary><div class="mm-details-body"><ol><li>Pilih tahun pelaporan di atas.</li><li>Klik gambar dokumen untuk membukanya di tab baru.</li><li>Jika Google meminta akses, gunakan akun yang memiliki izin pada dokumen tersebut.</li></ol>@can('manage-kinerja')<p>Untuk mengganti tautan, pilih tahun lalu klik ikon pengaturan di bagian atas. Simpan alamat Google Drive atau Google Sheets yang baru.</p>@endcan</div></details>
 </div>
 <a class="mm-back" href="{{ route('pelaporan.laporan.index') }}">← Pelaporan Kinerja</a>
</section>
<script src="{{ asset('js/sakira-monitoring-modern.js').'?v=20261019-r2' }}" defer></script>
