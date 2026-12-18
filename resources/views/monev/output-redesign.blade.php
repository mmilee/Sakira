@php
    $otYear = (int) $selectedYear;
    $otYears = collect(range(2025, 2029))->merge($years)->merge($documents->keys())->push($otYear)->map(fn ($value) => (int) $value)->unique()->sort()->values();
    $otUrl = $outputDocumentUrl ?? null;
    $otNext = min(2100, max(2029, (int) $otYears->max()) + 1);
    $otYearErrors = $errors->getBag('outputYear');
    $otDocumentErrors = $errors->getBag('outputDocument');
    $otOldYear = is_scalar(old('year')) ? (string) old('year') : '';
    $otOldUrl = is_string(old('url')) ? old('url') : '';
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-output-redesign.css') }}?v=20261102-output-tim-1">

<style>
    /* Styling agar modal dialog native HTML5 terposisi persis di tengah layar */
    dialog.ot-dialog {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        margin: 0;
        border: none;
        border-radius: 1rem;
        padding: 0;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        max-width: 90vw;
        width: 480px;
        background: #ffffff;
        overflow: hidden;
    }

    dialog.ot-dialog[open] {
        display: flex;
        flex-direction: column;
    }

    /* Penyesuaian latar belakang overlay transparan gelap */
    dialog.ot-dialog::backdrop {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
    }

    .ot-dialog .ot-form {
        padding: 1.75rem;
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .ot-dialog .ot-close {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        background: transparent;
        border: none;
        font-size: 1.5rem;
        line-height: 1;
        color: #64748b;
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .ot-dialog .ot-close:hover {
        color: #0f172a;
    }

    .ot-dialog footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }
</style>

<section class="ot-page" aria-labelledby="ot-title">
    <header class="ot-hero">
        <img class="ot-hero-photo" src="{{ asset('images/sakira-output-tim-banner.webp') }}" width="1600" height="552" alt="" aria-hidden="true" fetchpriority="high">
        <div class="ot-hero-shade" aria-hidden="true"></div>
        <div class="ot-hero-copy">
            <a class="ot-breadcrumb" href="{{ route('capaian.berkala') }}">Pengukuran Kinerja <span aria-hidden="true">/</span> Output Tim Kerja</a>
            <span class="ot-eyebrow ot-eyebrow-light">MONITORING &amp; EVALUASI</span>
            <h1 id="ot-title">Progress &amp; Volume <em>Output</em></h1>
            <p>Pantau target, realisasi, dan pelaporan output tim kerja secara berkala.</p>
        </div>
        <span class="ot-hero-label">BKK Kelas I Banjarmasin</span>
    </header>

    @if(session('success'))
        <div class="ot-notice" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->getBag('default')->any())
        <div class="ot-error" role="alert">{{ $errors->getBag('default')->first() }}</div>
    @endif

    <section class="ot-archive" aria-labelledby="ot-archive-title">
        <header class="ot-archive-heading">
            <div>
                <span class="ot-eyebrow">PERIODE PEMANTAUAN</span>
                <h2 id="ot-archive-title">Arsip tahunan</h2>
            </div>
            @can('manage-kinerja')
                <button class="ot-button ot-button-outline" type="button" data-ot-open="ot-add-year" aria-haspopup="dialog" aria-controls="ot-add-year">
                    <span aria-hidden="true">＋</span> Tambah tahun
                </button>
            @endcan
        </header>
        <nav class="ot-years" aria-label="Tahun output tim kerja">
            @foreach($otYears as $otOption)
                <a class="ot-year {{ $otOption === $otYear ? 'is-selected' : '' }}" href="{{ route('monev.output-tim-kerja', ['year' => $otOption]) }}" @if($otOption === $otYear) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="16" rx="4"/>
                        <path d="M8 3v4m8-4v4M4 11h16M8 15h3"/>
                    </svg>
                    <span>{{ $otOption }}</span>
                    <span class="ot-year-dot" aria-hidden="true"></span>
                </a>
            @endforeach
        </nav>
    </section>

    <div class="ot-main-grid">
        <article class="ot-document" aria-labelledby="ot-document-title">
            <div class="ot-document-heading">
                <span class="ot-eyebrow">DOKUMEN MONITORING</span>
                <span class="ot-status {{ $otUrl ? 'is-ready' : '' }}"><i aria-hidden="true"></i>{{ $otUrl ? 'Tersedia' : 'Belum tersedia' }}</span>
            </div>
            <div class="ot-document-body">
                @if($otUrl)
                    <a class="ot-art" href="{{ $otUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen output tim kerja tahun {{ $otYear }}">
                @else
                    <div class="ot-art">
                @endif
                    <img src="{{ asset('images/sakira-output-tim-desk.webp') }}" width="900" height="900" alt="Dokumen laporan, laptop, dan perlengkapan monitoring output tim kerja" decoding="async">
                    <span class="ot-art-year">{{ $otYear }}</span>
                @if($otUrl)</a>@else</div>@endif
                
                <div class="ot-document-copy">
                    <span class="ot-period">Tahun {{ $otYear }}</span>
                    <h2 id="ot-document-title">Monitoring output<br class="ot-desktop-break"> tim kerja</h2>
                    <p>Pantau pelaksanaan kegiatan dan hasil kinerja tim untuk mendukung pencapaian kinerja organisasi.</p>
                    @if($otUrl)
                        <a class="ot-button ot-button-primary" href="{{ $otUrl }}" target="_blank" rel="noopener noreferrer">Buka Google Sheets <span aria-hidden="true">↗</span></a>
                    @else
                        <p class="ot-empty">Dokumen tahun {{ $otYear }} belum ditautkan.</p>
                    @endif
                    @can('manage-kinerja')
                        <button class="ot-edit" type="button" data-ot-open="ot-document-settings" aria-haspopup="dialog" aria-controls="ot-document-settings">
                            <span aria-hidden="true">⚙</span> {{ $otUrl ? 'Ubah tautan' : 'Atur tautan' }}
                        </button>
                    @endcan
                </div>
            </div>
        </article>

        <aside class="ot-deadline" aria-labelledby="ot-deadline-title">
            <div class="ot-clock" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <h2 id="ot-deadline-title">Deadline pengisian</h2>
            <span class="ot-eyebrow">TANGGAL</span>
            <strong class="ot-date">1–3</strong>
            <span class="ot-frequency">setiap bulan</span>
            <p>Pelaporan realisasi<br>capaian output.</p>
            <img class="ot-deadline-vine" src="{{ asset('images/sakira-output-tim-vine.webp') }}" alt="" width="1100" height="367" aria-hidden="true" loading="lazy">
        </aside>
    </div>

    <div class="ot-info-grid">
        <section class="ot-info" aria-labelledby="ot-flow-title">
            <header>
                <span class="ot-section-number" aria-hidden="true">01</span>
                <h2 id="ot-flow-title">Alur pelaporan</h2>
            </header>
            <p>Realisasi output dilaporkan melalui SAKTI, kemudian dikonfirmasi dan divalidasi pada OMSPAN.</p>
            <div class="ot-flow">
                <div><strong>SAKTI</strong><span>Pelaporan realisasi</span></div>
                <span class="ot-flow-arrow" aria-hidden="true">→</span>
                <div><strong>OMSPAN</strong><span>Konfirmasi &amp; validasi</span></div>
            </div>
        </section>
        <section class="ot-info" aria-labelledby="ot-monthly-title">
            <header>
                <span class="ot-section-number" aria-hidden="true">02</span>
                <h2 id="ot-monthly-title">Monitoring bulanan</h2>
            </header>
            <ol class="ot-steps">
                <li>
                    <span class="ot-step-dot" aria-hidden="true"></span>
                    <div>
                        <h3>Penyusunan target kinerja kegiatan</h3>
                        <p>Progress dan volume output setiap bulan.</p>
                    </div>
                </li>
                <li>
                    <span class="ot-step-dot" aria-hidden="true"></span>
                    <div>
                        <h3>Pengisian realisasi kinerja kegiatan</h3>
                        <p>Progress dan volume output setiap bulan.</p>
                    </div>
                </li>
            </ol>
            <img class="ot-info-vine" src="{{ asset('images/sakira-output-tim-vine.webp') }}" alt="" aria-hidden="true" width="1100" height="367" loading="lazy">
        </section>
    </div>

    <a class="ot-back" href="{{ route('capaian.berkala') }}">← Kembali ke Capaian Kinerja Berkala</a>

    @can('manage-kinerja')
        <!-- Dialog Tambah Tahun -->
        <dialog class="ot-dialog" id="ot-add-year" aria-labelledby="ot-add-title" @if($otYearErrors->any()) data-ot-auto-open @endif>
            <form method="POST" action="{{ route('sakira.output-tim.years.store') }}" class="ot-form">
                @csrf
                <button type="button" class="ot-close" data-ot-close aria-label="Tutup tambah tahun">×</button>
                <span class="ot-eyebrow">PENGATURAN ADMIN</span>
                <h2 id="ot-add-title">Tambah tahun</h2>
                <p>Tambahkan periode baru untuk monitoring output tim kerja.</p>
                @if($otYearErrors->any())
                    <div class="ot-error" role="alert">{{ $otYearErrors->first() }}</div>
                @endif
                <label for="ot-new-year">Tahun</label>
                <input id="ot-new-year" name="year" type="number" min="2025" max="2100" step="1" value="{{ $otYearErrors->any() ? $otOldYear : $otNext }}" required inputmode="numeric" autofocus>
                <p class="ot-form-hint">Tahun 2025–2029 sudah tersedia. Tautan dokumen dapat ditambahkan setelah tahun disimpan.</p>
                <footer>
                    <button class="ot-button ot-button-outline" type="button" data-ot-close>Batal</button>
                    <button class="ot-button ot-button-primary" type="submit">Simpan tahun <span aria-hidden="true">→</span></button>
                </footer>
            </form>
        </dialog>

        <!-- Dialog Pengaturan Tautan Dokumen -->
        <dialog class="ot-dialog" id="ot-document-settings" aria-labelledby="ot-settings-title" @if($otDocumentErrors->any()) data-ot-auto-open @endif>
            <form method="POST" action="{{ route('sakira.output-tim.document.store') }}" class="ot-form">
                @csrf
                <input type="hidden" name="year" value="{{ $otYear }}">
                <button type="button" class="ot-close" data-ot-close aria-label="Tutup pengaturan tautan">×</button>
                <span class="ot-eyebrow">DOKUMEN TAHUN {{ $otYear }}</span>
                <h2 id="ot-settings-title">Atur tautan</h2>
                <p>Hubungkan dokumen monitoring output tim kerja untuk tahun {{ $otYear }}.</p>
                @if($otDocumentErrors->any())
                    <div class="ot-error" role="alert">{{ $otDocumentErrors->first() }}</div>
                @endif
                <label for="ot-document-url">Tautan Google Sheets</label>
                <input id="ot-document-url" name="url" type="url" maxlength="2048" value="{{ $otDocumentErrors->any() ? $otOldUrl : $otUrl }}" placeholder="https://docs.google.com/spreadsheets/d/..." autofocus>
                <p class="ot-form-hint">Kosongkan tautan untuk menonaktifkan dokumen tahun ini. Akses dokumen mengikuti izin pemilik Google Sheets.</p>
                <footer>
                    <button class="ot-button ot-button-outline" type="button" data-ot-close>Batal</button>
                    <button class="ot-button ot-button-primary" type="submit">Simpan tautan <span aria-hidden="true">→</span></button>
                </footer>
            </form>
        </dialog>
    @endcan
</section>
<script src="{{ asset('js/sakira-output-tim.js') }}?v=20261102-output-tim-1" defer></script>