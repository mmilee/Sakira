<link rel="stylesheet" href="{{ asset('css/sakira-live-charts.css') }}">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-tables.css') }}?v=20261013">
<link rel="stylesheet" href="{{ asset('css/sakira-dashboard-animated.css') }}?v=20261024-once">
<style>
.sap .sap-donut-wrap.sap-donut-only{display:block!important;grid-template-columns:1fr!important;padding:4px 8px 4px}
.sap-donut-only #dash-donut{width:100%;max-width:320px;margin:0 auto}
.sap-donut-only #dash-donut svg{display:block;width:100%;height:auto;overflow:visible}
.sap-donut-only .sap-arc-percent{font-family:Arial,sans-serif;font-size:13px;font-weight:700}
.sap .sap-stats span{min-width:0;text-align:center}
.sap .sap-grid{align-items:start}
.sap .sap-recap-compact{min-height:0!important;height:auto!important;align-self:start;padding-bottom:8px}
.sap-recap-compact .sap-card-band{padding:11px 15px}
.sap-recap-compact .sap-card-band h2{font-size:20px;line-height:1.3;margin:0}
.sap-recap-compact .sap-eyebrow{display:block;margin:12px 16px 5px;font-size:10px}
.sap-recap-compact .sap-goal{margin:0 16px 10px;font-size:12px;line-height:1.5}
.sap-recap-compact .sap-stats{margin:0 16px 7px;gap:8px}
.sap-recap-compact .sap-stats span{padding:8px 5px;min-height:0;line-height:1.4;font-size:10px;border-radius:10px}
.sap-recap-compact .sap-stats b{font-size:24px;line-height:1.2;margin-bottom:3px}
@media(max-width:600px){.sap-recap-compact .sap-card-band h2{font-size:17px}.sap-donut-only #dash-donut{max-width:300px}}
</style>
<link rel="stylesheet" href="{{ asset('css/sakira-grafik-elegan.css') }}?v=20261027-rapi-7">
<section class="cg-dashboard sap sap-live">
<header class="cg-heading"><div><small>GRAFIK CAPAIAN · DATA SUMBER SEMESTER</small><h2>Capaian Kinerja {{ $year }}</h2></div><span>Semester {{ $semester }} · {{ $semester === 1 ? 'Januari–Juni' : 'Juli–Desember' }}</span></header>
@if($source)
<div class="live-toolbar cg-status"><div><strong>Status sumber data</strong><p id="live-status" class="live-status">Menyiapkan data capaian…</p></div><button id="refresh-live" type="button">Perbarui data</button></div>
<div class="sap-motion-control"><button id="dash-replay" type="button">↻ Ulangi animasi</button></div>
  <div class="sap-grid">
    <article class="sap-panel sap-band-panel sap-recap-compact"><header class="sap-card-band"><span aria-hidden="true">@include('dashboard.summary-icon',['icon'=>'ports'])</span><h2>Rekap Capaian Pelabuhan/Bandara</h2></header><small class="sap-eyebrow">SASARAN KEGIATAN · IKK 1</small><p class="sap-goal">Meningkatnya Pintu Masuk yang Melaksanakan Deteksi Penyakit dan Faktor Risiko Kesehatan Berpotensi KLB / Wabah</p>
      <div class="sap-stats sap-recap-rows"><span class="sap-location-single"><i aria-hidden="true">@include('dashboard.summary-icon',['icon'=>'ship']) @include('dashboard.summary-icon',['icon'=>'vehicles'])</i><em>Pelabuhan/Bandara yang dipantau</em><div class="sap-location-number"><b data-count="locations">—</b><small>lokasi</small></div></span></div>
      <div class="sap-donut-wrap sap-donut-only"><div id="dash-donut" aria-live="polite">Menunggu data Google Sheets…</div><div class="sap-recap-legend"><p><i></i><span>Mencapai target</span><b id="sap-recap-pass">—</b></p><p><i></i><span>Di bawah target</span><b id="sap-recap-low">—</b></p></div></div><div class="sap-recap-total" role="status">@include('dashboard.summary-icon',['icon'=>'average'])<span>Capaian keseluruhan</span><strong id="sap-recap-total">—</strong></div>
    </article>
    <article class="sap-panel sap-band-panel"><header class="sap-card-band"><span aria-hidden="true">@include('dashboard.summary-icon',['icon'=>'average'])</span><h2>Target dan Capaian Pelabuhan/Bandara</h2></header><div class="sap-scroll"><div id="dash-line">Menunggu data Google Sheets…</div></div></article>
  </div>
  <article class="sap-panel sap-management sap-band-panel"><header class="sap-card-band"><span aria-hidden="true">@include('dashboard.summary-icon',['icon'=>'gear'])</span><h2>Capaian Dukungan Manajemen</h2><span class="sap-motion-badge">● Animasi aktif</span></header><small class="sap-eyebrow">SASARAN KEGIATAN · DUKUNGAN MANAJEMEN</small><p class="sap-goal">Meningkatnya Kualitas Layanan Dukungan Manajemen dan Pelaksanaan Tugas Teknis Lainnya</p><p class="sap-help">100% = target tercapai. Di atas 100% = melampaui target.</p><div class="sap-scroll"><div id="dash-lollipop">Menunggu data Google Sheets…</div></div><footer class="oval-management-footer"><a class="cg-dashboard-link" href="{{ route('capaian.year', ['year'=>$year,'semester'=>$semester]) }}">Buka rincian sasaran, target, realisasi &amp; capaian →</a></footer></article>

@php $liveConfig = ['initial'=>null,'links'=>$chartLinks,'sourceUrl'=>'https://docs.google.com/spreadsheets/d/'.$source->spreadsheet_id.'/edit','endpoint'=>route('capaian.data',['year'=>$year,'semester'=>$semester])]; @endphp
<script type="application/json" id="live-chart-config">{!! json_encode($liveConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script><script type="module" src="{{ asset('js/sakira-dashboard-animated.js') }}?v=20261027-rapi-7"></script>
@else
<p class="cg-empty">Sumber capaian Semester {{ $semester === 1 ? 'I' : 'II' }} tahun {{ $year }} belum diatur.</p><a class="cg-dashboard-link" href="{{ route('capaian.year',['year'=>$year,'semester'=>$semester]) }}">Atur sumber pada halaman capaian →</a>
@endif
</section>
