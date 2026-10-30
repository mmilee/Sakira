@extends('layouts.app')
@section('body-class', 'measurement-hub-design')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-pengukuran.css') }}">
<link rel="stylesheet" href="{{ asset('css/sakira-measurement-hub.css').'?v=20261009-0936' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-measurement-refined.css').'?v=20261012-refined' }}">
<section class="mh-hero"><span>SAKIRA / PENGUKURAN KINERJA</span><h1>Pengukuran Kinerja</h1><p>Realisasi bulanan yang tertata.<br>Lebih mudah dipantau, lebih jelas untuk dievaluasi.</p></section>
<a class="mh-feature" href="{{ route('capaian.berkala') }}"><img src="{{ asset('images/sakira-measurement-topic.png') }}" alt=""><div><span>MONITORING & PELAPORAN</span><h2>Capaian Kinerja Berkala</h2><p>Lihat laporan per semester dan hasil monitoring kinerja.</p></div><b aria-hidden="true">↗</b></a>
@include('target.monthly')
<details class="mh-guidance"><summary><span><strong>Tentang Pengukuran Kinerja</strong><small>Kenali alur target, realisasi, dan evaluasi capaian.</small></span><b aria-hidden="true">+</b></summary><div class="mh-guidance-body"><article><span>01</span><div><h3>Target kinerja</h3><p>Target satuan kerja menjadi acuan pemantauan. Target acuan NV-9 mengikuti nilai pada Sheets.</p></div></article><article><span>02</span><div><h3>Realisasi bulanan</h3><p>Isi realisasi pada Google Sheets. SaKiRa membacanya ketika penjadwal sinkronisasi aktif.</p></div></article><article><span>03</span><div><h3>Evaluasi capaian</h3><p>Gunakan tren realisasi dan laporan berkala untuk menilai perkembangan serta tindak lanjut.</p></div></article></div></details>
@endsection
