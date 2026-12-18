<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SaKiRa — Sistem Akuntabilitas Kinerja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/sakira-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-background.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-splash.css') }}?v=20261025-click-3">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <script>
        try {
            if (!sessionStorage.getItem('sakira_splash_seen_v2')) {
                document.documentElement.classList.add('sakira-show-splash');
            }
        } catch (e) {}
    </script>

    <link rel="stylesheet" href="{{ asset('css/sakira-sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-typography.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sakira-planning-menu.css') }}?v=20261006-1237">
    <link rel="stylesheet" href="{{ asset('css/sakira-report-menu.css') }}?v=20261007-1112">
    <link rel="stylesheet" href="{{ asset('css/sakira-sidebar-unified.css') }}?v=20261009-aligned">
    <link rel="stylesheet" href="{{ asset('css/sakira-header-luxe.css') }}?v=20261021-icons-v2">
    <link rel="stylesheet" href="{{ asset('css/sakira-redesign.css') }}?v=20261022-4">
    <link rel="stylesheet" href="{{ asset('css/sakira-panorama.css') }}?v=20261022-4">
    <link rel="stylesheet" href="{{ asset('css/sakira-oval.css') }}?v=20261026-redesign-v2">
    <link rel="stylesheet" href="{{ asset('css/sakira-emerald-hd.css') }}?v=20261026-base">
    <link rel="stylesheet" href="{{ asset('css/sakira-emerald-v2.css') }}?v=20261026-redesign-v2">
    <link rel="stylesheet" href="{{ asset('css/sakira-final-gold.css') }}?v=20261026-approved-3">
    <link rel="stylesheet" href="{{ asset('css/sakira-sidebar-state-fix.css') }}?v=20261026-state-4">
    <link rel="stylesheet" href="{{ asset('css/sakira-dialogue.css') }}?v=20261026-dialogue-drag-4">
    <link rel="stylesheet" href="{{ asset('css/sakira-unified-avatar-final.css') }}?v=20261026-unified-3">
    <link rel="stylesheet" href="{{ asset('css/sakira-dialogue-compact-drag.css') }}?v=20261026-compact-drag-1">
    <link rel="stylesheet" href="{{ asset('css/sakira-avatar-left-all.css') }}?v=20261026-left-all-1">

    <style>
        .sakira-gold-topbar .gold-home-icon svg {
            width: 22px;
            height: 22px;
            display: block;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
        }

        .sakira-gold-topbar .oval-utility svg {
            width: 23px;
            height: 23px;
            display: block;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
        }

        .sidebar-backdrop[hidden],
        .oval-calendar[hidden] {
            display: none !important;
        }
    </style>

    <!-- Tampilan beranda dan sidebar terbaru -->
    <link rel="stylesheet" href="{{ asset('css/sakira-beranda-sidebar-bunga.css') }}?v=3">
</head>

<body
    class="sakira-shell sakira-unified sakira-oval sakira-hd-v2 sakira-final-gold @yield('body-class')"
    data-presence-url="{{ route('dashboard.presence') }}"
>
    <script>
        try {
            document.body.classList.toggle(
                'oval-nav-expanded',
                !window.matchMedia('(max-width:760px)').matches &&
                localStorage.getItem('sakira:sidebar-expanded:v3') !== '0'
            );
        } catch (e) {
            document.body.classList.toggle(
                'oval-nav-expanded',
                !window.matchMedia('(max-width:760px)').matches
            );
        }
    </script>

    <div
        id="sakira-splash"
        class="sakira-splash"
        role="dialog"
        aria-label="Selamat datang di SaKiRa"
    >
        <div class="sakira-splash-stage">
            <img
                class="sakira-splash-logo"
                src="{{ asset('images/sakira.png') }}"
                alt="Logo SaKiRa"
                width="112"
                height="112"
                fetchpriority="high"
            >

            <h1 class="sakira-splash-name">SaKiRa</h1>

            <p class="sakira-splash-description">
                Sistem Akuntabilitas Kinerja Terpadu
            </p>

            <p class="sakira-splash-office">
                BKK Kelas I Banjarmasin
            </p>

            <div class="sakira-splash-accent" aria-hidden="true">
                <span></span>
            </div>

            <button
                id="sakira-splash-skip"
                class="sakira-splash-skip"
                type="button"
            >
                Masuk ke SaKiRa
                <span aria-hidden="true">→</span>
            </button>
        </div>
    </div>

    <script
        defer
        src="{{ asset('js/sakira-splash.js') }}?v=20261025-click-3"
    ></script>

    <button
        class="sidebar-backdrop"
        type="button"
        aria-label="Tutup menu"
        hidden
    ></button>

    @include('layouts.navigation')

    <main class="content">
        @include('layouts.topbar', [
            'topbarTitle' => 'SaKiRa',
            'topbarSubtitle' => 'Ruang Kinerja'
        ])

        <div class="sakira-page-body">
            @isset($slot)
                {{ $slot }}
            @else
                @yield('content')
            @endisset
        </div>

        @include('components.sakira-panorama')
    </main>

    <script
        type="module"
        src="{{ asset('js/sakira-sidebar.js') }}?v=20261009-aligned"
    ></script>

    <script
        type="module"
        src="{{ asset('js/sakira-presence.js') }}"
    ></script>

    <script
        type="module"
        src="{{ asset('js/sakira-account-menu.js') }}"
    ></script>

    @include('dashboard.export-tools')

    <script
        defer
        src="{{ asset('js/sakira-panorama.js') }}?v=20261022-4"
    ></script>

    <script
        defer
        src="{{ asset('js/sakira-oval.js') }}?v=20261026-dialogue-5"
    ></script>

    <script
        defer
        src="{{ asset('js/sakira-dialogue.js') }}?v=20261026-dialogue-drag-4"
    ></script>

    <script
        defer
        src="{{ asset('js/sakira-dialogue-drag.js') }}?v=20261026-drag-1"
    ></script>
<script defer src="{{ asset('js/sakira-visitor-history.js') }}?v=20261101-history-1" data-sakira-visitor-history></script>
<script defer src="{{ asset('js/sakira-pengunjung-bawah.js') }}?v=20261101-above-scene-1" data-sakira-visitor-bottom></script>
<script defer src="{{ asset('js/sakira-visitors.js') }}?v=20261101-above-scene-1" data-sakira-visitors-endpoint="{{ route('sakira.visitors.stats', [], false) }}"></script>
</body>
</html>