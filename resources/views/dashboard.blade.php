@extends('layouts.app')
@section('body-class', 'sakira-preview-home')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-dashboard-preview.css') }}?v=20261013-sasaran">
<link rel="stylesheet" href="{{ asset('css/sakira-dashboard-estetik.css') }}?v=20261014-1112">
<link rel="stylesheet" href="{{ asset('css/sakira-banner-curve-floral.css') }}?v=20261030-sharp-5">
<section class="sp-dashboard" aria-label="Pratinjau dashboard SaKiRa">
<header id="sakira-office-banner" class="oval-welcome oval-welcome-unified oval-welcome-diagonal">
<div class="sk-office-photo"><img src="{{ asset('images/bkk-kantor-tanpa-orang.jpg') }}" alt="Kantor BKK Kelas I Banjarmasin" fetchpriority="high"></div>
<svg class="sk-office-curve" viewBox="0 0 500 500" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sk-office-green" x2="1" y2="1"><stop stop-color="#007359"/><stop offset="1" stop-color="#003e32"/></linearGradient></defs><path d="M0 0H445C400 150 500 320 490 500H0Z" fill="url(#sk-office-green)"/><path d="M285 0H425C380 150 480 320 470 500H448C456 340 355 116 285 0Z" fill="#0c785a" opacity=".28"/><path d="M423 0H445C400 150 500 320 490 500H478C490 305 389 160 423 0Z" fill="#a4ba5a" opacity=".16"/><path d="M445 0C400 150 500 320 490 500" fill="none" stroke="#e8cb7b" stroke-width="4"/></svg>
<div class="oval-banner-ornament" aria-hidden="true"></div>
<div class="oval-welcome-copy"><span>Selamat datang di</span><h1>SaKiRa</h1><p>BKK Kelas I Banjarmasin</p><div class="oval-banner-benefits"><h2>Kinerja dalam satu ruang</h2><p>Terencana, terukur, dan mudah dipantau.</p><ul><li>Dokumen tertata</li><li>Capaian terpantau</li><li>Evaluasi mudah</li></ul></div></div>
<div class="oval-conversation sakira-dialogue" data-sakira-motion="off" aria-label="Percakapan tentang SaKiRa">
<div class="oval-chat-stack">
<div class="oval-chat oval-chat-male is-speaking"><p>Hai, kamu tahu SaKiRa itu apa?</p></div>
<div class="oval-chat oval-chat-female" aria-hidden="true" hidden><p>SaKiRa adalah Sistem Akuntabilitas Kinerja Terpadu untuk membantu pengelolaan kinerja di BKK Kelas I Banjarmasin.</p></div>
</div><div class="oval-face-stack"><span class="oval-face oval-face-male is-speaking" role="img" aria-label="Karakter laki-laki"></span><span class="oval-face oval-face-female" hidden role="img" aria-label="Karakter perempuan" aria-hidden="true"></span></div>
</div>
</header>
@include('dashboard.summary-cards')
@include('dashboard.capaian-graphs')

@php
$quickApps = [
['name'=>'e-Monev Bappenas','description'=>'Monitoring dan evaluasi','url'=>'https://e-monev.bappenas.go.id/portal/masuk','icon'=>'average'],
['name'=>'Monev Kemenkeu','description'=>'Pemantauan anggaran','url'=>'https://monev.kemenkeu.go.id/','icon'=>'coins'],
['name'=>'OM-SPAN','description'=>'Pemantauan perbendaharaan','url'=>'https://spanint.kemenkeu.go.id/spanint/latest/app/','icon'=>'clipboard'],
['name'=>'E-Performance','description'=>'Pelaporan kinerja Kemenkes','url'=>'https://e-renggar.kemkes.go.id/login','icon'=>'trend'],
['name'=>'Pemantik','description'=>'Program kesehatan','url'=>'https://p2.kemkes.go.id/pemantik/auth','icon'=>'heart'],
];
@endphp
<section class="sp-apps sp-panel oval-apps-refined"><h2>Akses Aplikasi e-Monev</h2><div class="sp-app-grid">@foreach($quickApps as $quickApp)<a href="{{ $quickApp['url'] }}" target="_blank" rel="noopener noreferrer"><i class="oval-app-icon" aria-hidden="true">@include('dashboard.summary-icon',['icon'=>$quickApp['icon']])</i><div><h3>{{ $quickApp['name'] }}</h3><p>{{ $quickApp['description'] }}</p></div><span class="oval-app-external" aria-hidden="true">↗</span></a>@endforeach</div></section>
<footer class="sp-footer"><span data-sp-period>Semester {{ ($semester ?? 1) === 1 ? 'I' : 'II' }} · {{ $year }}</span> · Ringkasan data Google Sheets</footer>
</section><script src="{{ asset('js/sakira-dashboard-preview.js') }}?v=20261013-sasaran" defer></script>
@endsection
