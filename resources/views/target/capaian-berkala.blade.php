@extends('layouts.app')
@section('body-class', 'capaian-refined-design')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-pengukuran.css').'?v=20261006-1320' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-monev-hub.css').'?v=20261008-1420' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-refined.css').'?v=20261012-refined' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-monev-topic-images.css').'?v=20261012-topic-v2' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-elegant.css').'?v=20261025-gold' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-gold-approved.css') }}?v=20261026-capaian-1">
<div class="cb-redesign cb-refined cb-elegant">
<section class="pm-hero cb-pagehero"><small>SAKIRA / PENGUKURAN KINERJA</small><h1>Capaian Kinerja Berkala</h1><p>Pantau hasil kinerja, temukan perkembangan,<br>dan tentukan langkah perbaikan.</p><ul class="cb-hero-benefits" aria-label="Manfaat pengukuran kinerja"><li><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="13" r="8"/><circle cx="11" cy="13" r="4"/><path d="m11 13 9-10M16 3h4v4"/></svg></span>Target terukur</li><li><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 21h16M6 18V11h3v7M11 18V7h3v11M16 18V3h3v15"/></svg></span>Capaian terpantau</li><li><span aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M9 4H5v18h14V4h-4M9 2h6v5H9zM8 14l3 3 5-6"/></svg></span>Tindak lanjut terarah</li></ul><aside class="sakira-dialogue" data-topic="measurement" aria-label="Percakapan penjelasan kinerja"><div class="oval-chat-stack"><div class="oval-chat oval-chat-male is-speaking"><p>Apa itu capaian kinerja berkala?</p></div><div class="oval-chat oval-chat-female" hidden aria-hidden="true"><p></p></div></div><div class="oval-face-stack"><span class="oval-face oval-face-male is-speaking" role="img" aria-label="Karakter laki-laki"></span><span class="oval-face oval-face-female" role="img" aria-label="Karakter perempuan" hidden aria-hidden="true"></span></div></aside></section>


<noscript><p class="cb-guide-static">Capaian kinerja berkala membandingkan hasil kegiatan dengan target, mengenali hambatan dan tindak lanjut, serta mendukung pelaporan yang sistematis dan transparan.</p></noscript>
<link rel="stylesheet" href="{{ asset('css/sakira-capaian-years.css').'?v=20261025-explanation' }}">
@php
$monevMenus = [
    ['monev.ikk-tim-kerja', 'IKK Tim Kerja', 'Indikator kinerja kegiatan tim kerja', 'team', 'TIM KERJA'],
    ['monev.output-tim-kerja', 'Capaian Output Tim Kerja', 'Pantau hasil dan capaian output setiap tim', 'output-team', 'TIM KERJA'],
    ['monev.kompetensi-asn', 'Kompetensi ASN', 'Pemantauan pengembangan kompetensi aparatur', 'training', 'APARATUR'],
    ['monev.output-satuan-kerja', 'Capaian Output Satuan Kerja', 'Lihat perkembangan output pada tingkat satuan kerja', 'output-unit', 'SATUAN KERJA'],
    ['monev.ikk-satuan-kerja', 'IKK Satuan Kerja', 'Pantau indikator kinerja kegiatan satuan kerja', 'indicator-unit', 'SATUAN KERJA'],
];
@endphp
<section class="cb-hub" aria-labelledby="cb-monev-heading">
<header><div><small>PEMANTAUAN &amp; EVALUASI</small><h2 id="cb-monev-heading">Monev Kinerja</h2><p>Pilih ruang pemantauan sesuai kebutuhan.</p></div><span class="cb-hub-count">{{ count($monevMenus) }} ruang pemantauan</span></header>
<div class="cb-grid">
@foreach($monevMenus as [$menuRoute, $menuTitle, $menuDescription, $menuIcon, $menuGroup])
<a class="cb-card" href="{{ route($menuRoute) }}" aria-label="Buka Monev {{ $menuTitle }}">
<div class="cb-photo cb-photo-{{ $menuIcon }}"><span aria-hidden="true"></span><b class="cb-photo-number" aria-hidden="true"><svg viewBox="0 0 24 24">@switch($menuIcon)
@case('team')<circle cx="9" cy="8" r="3"/><circle cx="18" cy="9" r="2"/><path d="M3 21v-3a6 6 0 0 1 12 0v3M17 15a4 4 0 0 1 4 4v2"/>@break
@case('output-team')<path d="M6 3h9l4 4v14H6zM14 3v5h5M9 12h7M9 16h7"/>@break
@case('training')<path d="m2 9 10-5 10 5-10 5zM6 11v7q6 5 12 0v-7M22 9v9"/>@break
@case('output-unit')<path d="M4 21V13h4v8M10 21V9h4v12M16 21V3h4v18"/>@break
@case('indicator-unit')<path d="M5 21V7h14v14M9 7V3h6v4M9 11h1m4 0h1m-6 4h1m4 0h1M10 21v-3h4v3"/>@break
@endswitch</svg></b></div>
<div class="cb-card-body"><div class="cb-card-copy"><small class="cb-category">{{ $menuGroup }}</small><h3>{{ $menuTitle }}</h3><p>{{ $menuDescription }}</p></div><span class="cb-card-action">Buka pemantauan <span class="cb-arrow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span></span></div>
</a>
@endforeach
</div>
</section>

</div>
@endsection
