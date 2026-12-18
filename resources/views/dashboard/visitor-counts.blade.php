<link rel="stylesheet" href="{{ asset('css/sakira-visitors.css') }}?v=20261101-compact-two-1">
<section class="sv-visitors sv-compact" data-sv-root aria-label="Statistik pengunjung SaKiRa">
    <div class="sv-brand">
        <span class="sv-heading"><span class="sv-eye" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></span>Pengunjung</span>
        <span class="sv-floral" aria-hidden="true"></span>
    </div>
    <span class="sv-stat sv-today" title="Browser yang berkunjung hari ini, berdasarkan waktu WITA."><span>Hari ini</span><strong data-sv-value="today">—</strong></span>
    <span class="sv-stat sv-total" title="Jumlah kunjungan harian sejak pencatatan dipasang. Browser yang sama dihitung sekali per hari."><span>Total kunjungan</span><strong data-sv-value="total">—</strong></span>
    <span class="sv-status" data-sv-status role="status">Memuat statistik pengunjung…</span>
    @include('dashboard.visitor-history')
</section>
