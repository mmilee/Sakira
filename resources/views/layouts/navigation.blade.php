<link rel="stylesheet" href="{{ asset('css/sakira-sidebar-brand-refined.css') }}?v=20261029-approved-final-5">
@php
    $sidebarItems = [
        ['dashboard', 'Beranda', request()->is('/') || request()->is('dashboard'), 'M3 10.5L12 3l9 7.5M5 9v12h5v-7h4v7h5V9', 'UTAMA'],
        ['perencanaan.index', 'Perencanaan Kinerja', request()->routeIs('perencanaan.*', 'target.plan.*', 'target2026', 'target2025', 'dokumen.*', 'target.*'), 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18 M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10', 'MANAJEMEN KINERJA'],
        ['pengukuran.index', 'Pengukuran Kinerja', request()->routeIs('pengukuran.*', 'monev.*', 'capaian.*'), 'M5 20V10M12 20V4M19 20V8', null],
        ['pelaporan.laporan.index', 'Pelaporan Kinerja', request()->routeIs('pelaporan.*'), 'M6 3h12v18H6z M9 7h6M9 11h6M9 15h4', null],
        ['evaluasi.index', 'Evaluasi Akuntabilitas Kinerja', request()->routeIs('evaluasi.*'), 'M4 12l5 5L20 6', null],
        ['informasi.index', 'Informasi', request()->routeIs('informasi.*'), 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18 M12 10v7M12 7h.01', 'REFERENSI'],
    ];
@endphp
<button type="button" class="sidebar-toggle sidebar-edge-toggle" aria-label="Tutup menu" aria-controls="sakira-sidebar" aria-expanded="true" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
<aside id="sakira-sidebar" class="sidebar unified-sidebar oval-sidebar" aria-label="Menu utama">
    <button id="oval-nav-toggle" type="button" aria-controls="sakira-sidebar" aria-expanded="false" aria-label="Perluas menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg></button>
    <div class="brand unified-brand"><a href="{{ route('dashboard') }}" aria-label="SaKiRa — Beranda"><img class="unified-logo" src="{{ asset('images/sakira.png') }}" alt="Logo SaKiRa"><span><img class="unified-wordmark" src="{{ asset('images/sakira-wordmark-refined.svg').'?v=3' }}" alt="SaKiRa"><small>BKK Kelas I Banjarmasin</small></span></a></div>
    <div class="unified-tagline"><span>Sistem Akuntabilitas</span><span>Kinerja Terpadu</span></div>
    <nav aria-label="Navigasi kinerja"><ul class="menu">
    @foreach($sidebarItems as [$menuRoute, $menuLabel, $menuActive, $menuPath, $menuGroup])
        @if($menuGroup)<li class="menu-title">{{ $menuGroup }}</li>@endif
        <li><a aria-label="{{ $menuLabel }}" data-oval-tip="{{ $menuLabel }}" href="{{ route($menuRoute) }}" class="{{ $menuActive ? 'active' : '' }} {{ $menuRoute === 'evaluasi.index' ? 'sk-evaluation-menu' : '' }}" @if($menuActive) aria-current="page" @endif><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="{{ $menuPath }}"/></svg></span><span class="sk-menu-label">{{ $menuLabel }}</span></a></li>
    @endforeach
    </ul></nav>
    <div class="sidebar-sasirangan-field" aria-hidden="true"></div>
    @auth
        <details class="sidebar-account sidebar-account-menu">
            <summary class="sidebar-identity"><span class="sidebar-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><span class="sidebar-account-name"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->is_admin ? 'Admin' : 'Pelihat' }}</small></span><span class="sidebar-account-chevron" aria-hidden="true">›</span></summary>
            <div class="sidebar-account-popup">
                <div class="sidebar-account-info"><small>Profil Saya</small><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span><span class="sidebar-current-account">● Sedang digunakan</span></div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="sidebar-sign-out" type="submit"><span aria-hidden="true">↪</span><span>Keluar</span></button></form>
            </div>
        </details>
    @else
        <div class="sidebar-account sidebar-account-menu" style="padding:12px">
            <a href="{{ route('login') }}" class="sidebar-switch-account" aria-label="Login Admin" title="Login Admin" style="display:block;text-align:center;text-decoration:none"><svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 4H4v16h5M12 12h9m-4-4 4 4-4 4"/></svg><span class="sidebar-login-label">Masuk Admin</span></a>
        </div>
    @endauth
</aside>
