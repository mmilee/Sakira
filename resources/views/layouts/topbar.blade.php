<header class="sakira-gold-topbar oval-topbar oval-topbar-ivory">
    <div class="oval-topbar-pattern" aria-hidden="true"></div>
    <a class="gold-page-heading" href="{{ route('dashboard') }}" aria-label="SaKiRa — Beranda"><span class="gold-home-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10.5L12 3l9 7.5M5 9v12h5v-7h4v7h5V9"/></svg></span><div><strong>{{ $topbarTitle }}</strong><small>{{ $topbarSubtitle }}</small></div></a>
    <div class="oval-institution"><span aria-hidden="true"></span><p>BKK Kelas I Banjarmasin</p><span aria-hidden="true"></span></div>
    <div class="gold-topbar-actions" id="oval-topbar-actions">
        <div class="oval-calendar-wrap"><button type="button" id="oval-calendar-toggle" class="oval-utility" aria-label="Buka kalender" aria-expanded="false" aria-controls="oval-calendar"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v16H4zM4 9h16M8 3v4M16 3v4M8 13h.01M12 13h.01M16 13h.01M8 17h.01M12 17h.01"/></svg></button>
        <section id="oval-calendar" class="oval-calendar" aria-label="Kalender" hidden><header><button type="button" data-calendar-step="-1" aria-label="Bulan sebelumnya">‹</button><strong id="oval-calendar-label"></strong><button type="button" data-calendar-step="1" aria-label="Bulan berikutnya">›</button></header><div class="oval-calendar-days" aria-hidden="true"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div><div id="oval-calendar-grid" class="oval-calendar-days"></div><small id="oval-calendar-today"></small></section></div>
    </div>
</header>
