@php
    $ka2Year = (int) $selectedYear;
    $ka2Years = collect(range(2025, 2029))->merge($years)->merge($documents->keys())->push($ka2Year)->map(fn ($value) => (int) $value)->unique()->sort()->values();
    $ka2Url = $kompetensiDocumentUrl ?? null;
    $ka2Available = (bool) ($documentAvailable ?? false);
    $ka2Next = min(2100, max(2029, (int) $ka2Years->max()) + 1);
    $ka2YearErrors = $errors->getBag('kompetensiYear');
    $ka2DocumentErrors = $errors->getBag('kompetensiDocument');
    $ka2OldYear = is_scalar(old('year')) ? (string) old('year') : '';
    $ka2OldUrl = is_string(old('url')) ? old('url') : '';
@endphp
<link rel="stylesheet" href="{{ asset('css/sakira-kompetensi-redesign.css') }}?v=20261103-kompetensi-2">
<section class="ka2-page" aria-labelledby="ka2-title">
    <header class="ka2-hero">
        <img class="ka2-hero-photo" src="{{ asset('images/sakira-kompetensi-office.webp') }}" width="1600" height="865" alt="" aria-hidden="true" fetchpriority="high">
        <div class="ka2-hero-shade" aria-hidden="true"></div>
        <div class="ka2-hero-copy">
            <a class="ka2-breadcrumb" href="{{ route('capaian.berkala') }}">Pengukuran Kinerja <span aria-hidden="true">/</span> Kompetensi ASN</a>
            <h1 id="ka2-title">Monev Peningkatan<br>Kompetensi</h1>
            <p>Pantau pengembangan kompetensi ASN secara berkala.</p>
        </div>
    </header>

    @if(session('success'))<div class="ka2-notice" role="status">{{ session('success') }}</div>@endif
    @if($errors->getBag('default')->any())<div class="ka2-error" role="alert">{{ $errors->getBag('default')->first() }}</div>@endif

    <section class="ka2-archive" aria-label="Pilihan tahun pemantauan">
        <nav class="ka2-years" aria-label="Pilihan tahun kompetensi ASN">
            @foreach($ka2Years as $ka2Option)
                <a class="ka2-year {{ $ka2Option === $ka2Year ? 'is-selected' : '' }}" href="{{ route('monev.kompetensi-asn', ['year' => $ka2Option]) }}" @if($ka2Option === $ka2Year) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4m8-4v4M4 10h16m-9 4 2 2 4-4"/></svg>
                    <span>{{ $ka2Option }}</span>
                </a>
            @endforeach
        </nav>
        @can('manage-kinerja')
            <button class="ka2-button ka2-button-add" type="button" data-ka2-open="ka2-add-year" aria-controls="ka2-add-year" aria-haspopup="dialog"><span aria-hidden="true">＋</span> Tambah Tahun</button>
        @endcan
    </section>

    <article class="ka2-document ka2-document-card" aria-labelledby="ka2-document-title">
        <div class="ka2-document-body">
            <div class="ka2-art-wrap">
                @if($ka2Url)
                    <a class="ka2-art" href="{{ $ka2Url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen monitoring kompetensi ASN tahun {{ $ka2Year }}">
                        <img src="{{ asset('images/sakira-kompetensi-learning.webp') }}" width="1000" height="1000" alt="Laptop, buku, dan dokumen monitoring kompetensi ASN" decoding="async">
                        <span class="ka2-art-arrow" aria-hidden="true">↗</span>
                    </a>
                @else
                    <div class="ka2-art">
                        <img src="{{ asset('images/sakira-kompetensi-learning.webp') }}" width="1000" height="1000" alt="Laptop, buku, dan dokumen monitoring kompetensi ASN" decoding="async">
                    </div>
                @endif
                @can('manage-kinerja')
                    <button class="ka2-edit-image" type="button" data-ka2-open="ka2-document-settings" aria-controls="ka2-document-settings" aria-haspopup="dialog" aria-label="Edit tautan dokumen tahun {{ $ka2Year }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m14 5 5 5M4 20l4.2-.9L19 8.3a2.1 2.1 0 0 0-3-3L5.2 16.1 4 20Z"/><path d="M13 20h7"/></svg>
                        <span>Edit Tautan</span>
                    </button>
                @endcan
            </div>

            <div class="ka2-document-copy">
                <div class="ka2-card-title-row">
                    <span class="ka2-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20V10h4v10M10 20V4h4v16m2 0v-8h4v8M2 20h20"/></svg></span>
                    <h2 id="ka2-document-title">Persentase Peningkatan Kompetensi ASN</h2>
                </div>
                <p class="ka2-office-name">BKK Kelas I Banjarmasin</p>
                <span class="ka2-year-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="4" y="5" width="16" height="16" rx="2"/><path d="M8 3v4m8-4v4M4 10h16m-9 4 2 2 4-4"/></svg> Tahun {{ $ka2Year }}</span>
                <p class="ka2-description">Pantau peningkatan kompetensi ASN melalui dokumen monitoring dan evaluasi.</p>
                @if(!$ka2Available)
                    <p class="ka2-empty">Dokumen tahun {{ $ka2Year }} belum ditautkan.</p>
                @else
                    <p class="ka2-info"><span aria-hidden="true">ⓘ</span> Klik gambar untuk membuka dokumen di tab baru. @can('manage-kinerja')Gunakan tombol Edit Tautan untuk mengubah alamat dokumen.@else Akses dokumen mengikuti izin Google Sheets pemilik.@endcan</p>
                @endif
            </div>
        </div>
    </article>

    @can('manage-kinerja')
    <dialog class="ka2-dialog" id="ka2-add-year" aria-labelledby="ka2-add-title" @if($ka2YearErrors->any()) data-ka2-auto-open @endif>
        <form method="POST" action="{{ route('sakira.kompetensi.years.store') }}" class="ka2-form">@csrf
            <button type="button" class="ka2-close" data-ka2-close aria-label="Tutup tambah tahun">×</button>
            <span class="ka2-eyebrow">PENGATURAN ADMIN</span><h2 id="ka2-add-title">Tambah Tahun</h2><p>Tambahkan periode pemantauan kompetensi ASN.</p>
            @if($ka2YearErrors->any())<div class="ka2-error" role="alert">{{ $ka2YearErrors->first() }}</div>@endif
            <label for="ka2-new-year">Tahun</label><input id="ka2-new-year" name="year" type="number" min="2030" max="2100" step="1" value="{{ $ka2YearErrors->any() ? $ka2OldYear : $ka2Next }}" required inputmode="numeric" autofocus>
            <label for="ka2-new-url">Tautan Google Sheets <small>(opsional)</small></label><input id="ka2-new-url" name="url" type="url" maxlength="2048" value="{{ $ka2YearErrors->any() ? $ka2OldUrl : '' }}" placeholder="https://docs.google.com/spreadsheets/d/...">
            <p class="ka2-form-hint">Tahun 2025–2029 sudah tersedia. Tahun berikutnya dapat ditambahkan hingga 2100. Tautan dapat diisi sekarang atau nanti.</p>
            <footer><button class="ka2-button ka2-button-outline" type="button" data-ka2-close>Batal</button><button class="ka2-button ka2-button-primary" type="submit">Simpan Tahun <span aria-hidden="true">→</span></button></footer>
        </form>
    </dialog>
    <dialog class="ka2-dialog" id="ka2-document-settings" aria-labelledby="ka2-settings-title" @if($ka2DocumentErrors->any()) data-ka2-auto-open @endif>
        <form method="POST" action="{{ route('sakira.kompetensi.document.store') }}" class="ka2-form">@csrf
            <input type="hidden" name="year" value="{{ $ka2Year }}">
            <button type="button" class="ka2-close" data-ka2-close aria-label="Tutup pengaturan tautan">×</button>
            <span class="ka2-eyebrow">KHUSUS ADMIN · TAHUN {{ $ka2Year }}</span><h2 id="ka2-settings-title">Edit Tautan Dokumen</h2><p>Ubah alamat Google Sheets untuk monitoring kompetensi ASN tahun {{ $ka2Year }}.</p>
            @if($ka2DocumentErrors->any())<div class="ka2-error" role="alert">{{ $ka2DocumentErrors->first() }}</div>@endif
            <label for="ka2-document-url">Link Google Sheets</label><input id="ka2-document-url" name="url" type="url" maxlength="2048" value="{{ $ka2DocumentErrors->any() ? $ka2OldUrl : $ka2Url }}" placeholder="https://docs.google.com/spreadsheets/d/...">
            <p class="ka2-form-hint">Kosongkan tautan untuk menonaktifkan dokumen tahun ini. Akses tetap mengikuti izin Google Sheets dari pemilik dokumen.</p>
            <footer><button class="ka2-button ka2-button-outline" type="button" data-ka2-close>Batal</button><button class="ka2-button ka2-button-primary" type="submit">Simpan Tautan <span aria-hidden="true">→</span></button></footer>
        </form>
    </dialog>
    @endcan
</section>
<script src="{{ asset('js/sakira-kompetensi-redesign.js') }}?v=20261103-kompetensi-2" defer></script>
