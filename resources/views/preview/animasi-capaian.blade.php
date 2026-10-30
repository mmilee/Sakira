@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-animasi-preview.css') }}?v=20261013">
<section class="sap" aria-labelledby="sap-title">
  <div class="sap-top"><div><small>SAKIRA / PRATINJAU SEMENTARA</small><h1 id="sap-title">Pemantauan Capaian Kinerja</h1><p>Data contoh mengikuti gambar yang diberikan. Belum tersambung ke data langsung.</p></div><button id="sap-replay" type="button">↻ Ulangi animasi</button></div>
  <div class="sap-grid">
    <article class="sap-panel"><small class="sap-eyebrow">SASARAN KEGIATAN · IKK 1</small><p class="sap-goal">Meningkatnya Pintu Masuk yang Melaksanakan Deteksi Penyakit dan Faktor Risiko Kesehatan Berpotensi KLB / Wabah</p><h2>Rekap Capaian<br>Pelabuhan/Bandara</h2>
      <div class="sap-stats"><span><b>7</b>Lokasi</span><span><b>6</b>Pelabuhan</span><span><b>1</b>Bandara</span></div>
      <div class="sap-donut-wrap"><svg id="sap-donut" viewBox="0 0 240 240" role="img" aria-label="6 dari 7 lokasi mencapai acuan 76 persen, 1 lokasi di bawah acuan"><circle cx="120" cy="120" r="88" fill="none" stroke="#e5eee7" stroke-width="35"/><circle id="sap-ring-good" cx="120" cy="120" r="88" fill="none" stroke="#007e79" stroke-width="35" transform="rotate(-90 120 120)"/><circle id="sap-ring-low" cx="120" cy="120" r="88" fill="none" stroke="#d0a03b" stroke-width="35" transform="rotate(218.5714 120 120)"/><text x="120" y="119" text-anchor="middle" class="sap-center-number">7</text><text x="120" y="143" text-anchor="middle" class="sap-center-label">lokasi pemantauan</text></svg><div class="sap-donut-legend"><p><i></i><strong>≥76%: 6 lokasi</strong><small>85,71% dari seluruh lokasi</small></p><p><i class="sap-gold-dot"></i><strong>&lt;76%: 1 lokasi</strong><small>14,29% dari seluruh lokasi</small></p><div class="sap-overall">Capaian keseluruhan<b>96,43%</b><small>TOTAL bukan lokasi tambahan.</small></div></div></div>
    </article>
    <article class="sap-panel"><h2 class="sap-chart-heading">Target dan Capaian<br>Pelabuhan/Bandara</h2><div class="sap-chart-legend"><span class="sap-blue">● Target 76%</span><span>● Capaian</span></div><div class="sap-scroll"><svg id="sap-line" viewBox="0 0 640 400" role="img" aria-label="Target 76 persen pada tujuh lokasi. Capaian 100 persen kecuali Satui 75 persen."></svg></div></article>
  </div>
  <article class="sap-panel sap-management"><small class="sap-eyebrow">SASARAN KEGIATAN · DUKUNGAN MANAJEMEN</small><p class="sap-goal">Meningkatnya Kualitas Layanan Dukungan Manajemen dan Pelaksanaan Tugas Teknis Lainnya</p><h2>Capaian Dukungan Manajemen</h2><p class="sap-help">100% = target tercapai. Di atas 100% = melampaui target.</p><div class="sap-scroll"><svg id="sap-lollipop" viewBox="0 0 1100 380" role="img" aria-label="Grafik capaian enam indikator dukungan manajemen."></svg></div></article>
  <p class="sap-footnote">Pratinjau sementara · Animasi pembuka hanya diputar sekali. Gunakan Ulangi animasi untuk memutar kembali.</p>
</section>
<script src="{{ asset('js/sakira-animasi-preview.js') }}?v=20261013" defer></script>
@endsection
