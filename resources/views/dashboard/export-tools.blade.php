<link rel="stylesheet" href="{{ asset('css/sakira-export.css') }}?v=20261026-original-style-3">
<div class="sx-tools">
    <button type="button" class="sx-more" id="sx-more" aria-label="Pilihan cetak dan unduh" aria-haspopup="menu" aria-expanded="false" aria-controls="sx-menu"><svg width="24" height="28" viewBox="0 0 24 28" aria-hidden="true" fill="currentColor"><circle cx="12" cy="6" r="2.3"/><circle cx="12" cy="14" r="2.3"/><circle cx="12" cy="22" r="2.3"/></svg></button>
    <div class="sx-menu" id="sx-menu" role="menu" hidden><small class="oval-menu-title">Tindakan halaman</small>
        <button type="button" role="menuitem" data-sx-open="print"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="7" y="14" width="10" height="7" rx="1"/><path d="M17 11h1"/></svg>Cetak halaman</button>
        <button type="button" role="menuitem" data-sx-open="pdf"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8zM14 3v5h5M8 11h5M12 13v5m-3-3 3 3 3-3"/></svg>Unduh PDF</button>
        <button type="button" role="menuitem" data-sx-open="png"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="15" rx="2"/><circle cx="8" cy="8" r="1.5"/><path d="m4 16 5-5 4 4 3-3 4 4M12 19v3m-3-2 3 2 3-2"/></svg>Unduh PNG</button>
        <button type="button" role="menuitem" data-sx-open="jpg"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="15" rx="2"/><circle cx="8" cy="8" r="1.5"/><path d="m4 16 5-5 4 4 3-3 4 4M12 19v3m-3-2 3 2 3-2"/></svg>Unduh JPG</button>
        @if(\App\Services\SakiraSummarySource::isAdmin(auth()->user()) && request()->routeIs('dashboard'))
        <hr><button type="button" role="menuitem" id="oval-settings-menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/></svg>Pengaturan sumber data <small class="oval-admin">ADMIN</small></button>
        @endif
    </div>
</div>
<dialog id="sx-dialog" aria-labelledby="sx-title" class="sx-dialog">
    <div class="sx-shell">
        <header class="sx-header"><div class="sx-brand-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6 9V3h12v6M6 17H3V9h18v8h-3M6 14h12v7H6zM17 12h1"/></svg></div><div><h2 id="sx-title">Cetak &amp; Unduh</h2><p>Atur isi laporan, periksa pratinjau, lalu cetak atau unduh.</p></div><button type="button" class="sx-close" aria-label="Tutup" data-sx-close>×</button></header>
        <div class="sx-scroll">
            <fieldset class="sx-scope"><legend>Cakupan cetak</legend><div>
                <label><input type="radio" name="sx-scope" value="all"><span>▤ &nbsp; Keseluruhan</span></label>
                <label><input type="radio" name="sx-scope" value="outputs"><span>☷ &nbsp; Per output</span></label>
                <label><input type="radio" name="sx-scope" value="pages" checked><span>▱ &nbsp; Pilih halaman</span></label>
            </div></fieldset>
            <div class="sx-content">
                <section class="sx-selection" aria-label="Pilihan isi laporan">
                    <div class="sx-selection-heading"><h3 id="sx-selection-title">Halaman SaKiRa</h3><label id="sx-all-label" hidden><input type="checkbox" id="sx-select-all"> Pilih semua</label></div>
                    <div id="sx-all-note" class="sx-all-note">Semua halaman menu utama SaKiRa akan disertakan.</div>
                    <div id="sx-output-list" class="sx-output-list" hidden></div>
                    <div id="sx-page-options"><p class="sx-page-help">Pilih halaman menu aplikasi yang ingin dicetak atau diunduh.</p><div id="sx-page-list" class="sx-output-list"></div></div>
                    <div id="sx-output-page" hidden><label class="sx-range-label" for="sx-page-source">Halaman sumber output</label><select id="sx-page-source"></select><button type="button" id="sx-load-outputs" class="sx-cancel">Tampilkan output</button></div>
            <fieldset class="sx-format"><legend>Format unduhan</legend><div><label><input type="radio" name="sx-format" value="pdf" checked><span>▤ &nbsp; PDF</span></label><label><input type="radio" name="sx-format" value="png"><span>▧ &nbsp; PNG</span></label><label><input type="radio" name="sx-format" value="jpg"><span>▧ &nbsp; JPG</span></label></div></fieldset>

                    <fieldset class="sx-orientation"><legend>Orientasi kertas Ultra HD 600 DPI</legend><div>
                        <label><input type="radio" name="sx-orientation" value="landscape" checked><span><i class="sx-paper-icon sx-landscape-icon" aria-hidden="true"></i>Lanskap <small>Dengan sidebar</small></span></label>
                        <label><input type="radio" name="sx-orientation" value="portrait"><span><i class="sx-paper-icon sx-portrait-icon" aria-hidden="true"></i>Potret <small>Tanpa sidebar</small></span></label>
                    </div></fieldset>
                    <p id="sx-count" class="sx-count" aria-live="polite"></p>
                </section>
                <section class="sx-preview"><h3 id="sx-preview-title">Pratinjau hasil cetak</h3><div class="sx-preview-well"><svg class="sx-preview-watermark" viewBox="0 0 100 75" fill="none" aria-hidden="true"><rect x="7" y="5" width="86" height="60" rx="6"/><path d="M20 20h35M20 28h23M20 54l16-14 12 8 20-21 12 27M31 70h38"/></svg><img id="sx-preview-image" alt="Pratinjau laporan yang akan dicetak"><p id="sx-preview-empty" hidden>Pilih setidaknya satu output atau halaman.</p></div><nav class="sx-preview-nav" aria-label="Navigasi pratinjau"><button type="button" id="sx-prev" aria-label="Halaman sebelumnya">‹</button><span id="sx-preview-count"></span><button type="button" id="sx-next" aria-label="Halaman berikutnya">›</button></nav><p class="sx-paper">Unduhan mengikuti ukuran isi halaman</p></section>
            </div>

            
        </div>
        <footer class="sx-footer"><section class="sx-footer-info"><p id="sx-hint">Hanya bagian terpilih yang disertakan.</p><p id="sx-status" class="sx-status" role="status" aria-live="polite"></p></section><div><button type="button" class="sx-cancel" data-sx-close>Batal</button><button type="button" id="sx-prepare" class="sx-print">Pratinjau</button><button type="button" class="sx-print" id="sx-print">Cetak</button><button type="button" class="sx-download" id="sx-download">Unduh PDF</button></div></footer>
    </div>
</dialog>
<script type="module" src="{{ asset('js/sakira-export.js') }}?v=20261026-original-style-3"></script>
