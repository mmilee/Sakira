<link rel="stylesheet" href="{{ asset('css/sakira-evaluasi-years.css') }}?v=20261104-sakip-links">
<link rel="stylesheet" href="{{ asset('css/sakira-evaluasi-semester-options.css') }}?v=20261104-1">
<section class="ev-archive ev-archive-floral" aria-labelledby="archive-title">
    <header class="ev-archive-heading">
        <h2 id="archive-title">Evaluasi SAKIP</h2>
        <div class="ev-archive-actions">
            <span class="ev-archive-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 3h12v18H6zM9 7h6m-6 4h6m-6 4h6"/></svg>Evaluasi {{ $selectedYear }}</span>
            @can('manage-kinerja')
                <button type="button" class="ev-add-year" data-ev-dialog="ev-year-dialog" aria-haspopup="dialog" aria-controls="ev-year-dialog"><span aria-hidden="true">+</span> Tambah Tahun</button>
            @endcan
        </div>
    </header>
    @can('manage-kinerja')
        @php
            $yearDefault = $nextEvaluationYear ?? min(2100, max(array_keys($archives)) + 1);
            $yearDraft = old('_evaluation_action') === 'add_year' ? old('evaluation_year', $yearDefault) : $yearDefault;
            $yearDraft = is_scalar($yearDraft) ? $yearDraft : $yearDefault;
        @endphp
        <dialog class="ev-link-dialog ev-year-dialog" id="ev-year-dialog" aria-labelledby="ev-year-title" @if($errors->any() && old('_evaluation_action') === 'add_year') data-auto-open @endif>
            <form class="ev-link-form ev-year-form" method="POST" action="{{ route('evaluasi.years.store') }}">
                @csrf
                <input type="hidden" name="_evaluation_action" value="add_year">
                <h4 id="ev-year-title">Tambah Tahun Evaluasi</h4>
                <label for="ev-new-year">Tahun evaluasi</label>
                <input id="ev-new-year" name="evaluation_year" type="number" min="2025" max="2100" step="1" required value="{{ $yearDraft }}">
                <small>Tahun baru otomatis memiliki Semester I dan Semester II.</small>
                <div class="ev-dialog-actions"><button type="submit">Tambah Tahun</button><button type="button" class="ev-dialog-close" data-ev-close>Batal</button></div>
            </form>
        </dialog>
    @endcan
    <div class="ev-archive-layout">
        <nav class="ev-years" aria-label="Tahun evaluasi">
            @foreach($archives as $archiveYear => $items)
                <a href="{{ route('evaluasi.index', ['year' => $archiveYear]) }}" class="ev-year {{ (int) $archiveYear === $selectedYear ? 'is-selected' : '' }}" @if((int) $archiveYear === $selectedYear) aria-current="page" @endif aria-label="Evaluasi tahun {{ $archiveYear }}"><strong>{{ $archiveYear }}</strong></a>
            @endforeach
        </nav>
        <div class="ev-semester-area">
            <div class="ev-semesters">
                @forelse($semesters as $semesterNumber => $semester)
                    @php
                        $doc = $semester['document_url'] ?? null;
                        $rec = $semester['recommendation_url'] ?? null;
                        $validGoogle = function ($url) {
                            if (!is_string($url) || trim($url) === '') return false;
                            $parts = parse_url($url);
                            return $parts && ($parts['scheme'] ?? '') === 'https'
                                && in_array(strtolower($parts['host'] ?? ''), ['docs.google.com', 'drive.google.com'], true)
                                && !isset($parts['user']) && !isset($parts['pass']) && !isset($parts['port']);
                        };
                        $hasAnyLink = $validGoogle($doc) || $validGoogle($rec);
                        $recoverOld = (int) old('semester') === (int) $semesterNumber;
                    @endphp
                    <div class="ev-semester-row">
                        <button type="button" class="ev-semester ev-semester-open" data-ev-dialog="ev-semester-dialog-{{ $semesterNumber }}" aria-haspopup="dialog" aria-controls="ev-semester-dialog-{{ $semesterNumber }}">
                            <span class="ev-doc-icon" aria-hidden="true"><svg viewBox="0 0 48 60" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3h23l11 11v43H8zM31 3v12h11M15 24h19M15 32h19M15 40h19M15 48h12"/></svg></span>
                            <span class="ev-semester-copy"><strong>{{ $semester['label'] }}</strong><span class="ev-semester-action">{{ $hasAnyLink ? 'Klik untuk membuka pilihan dokumen' : 'Belum tersedia' }}</span></span>
                            <span class="ev-semester-chevron" aria-hidden="true">›</span>
                        </button>
                        @can('manage-kinerja')
                            <button type="button" class="ev-link-trigger" data-ev-dialog="ev-edit-dialog-{{ $semesterNumber }}" aria-haspopup="dialog" aria-controls="ev-edit-dialog-{{ $semesterNumber }}" aria-label="Edit tautan {{ $semester['label'] }}" title="Edit tautan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m14 5 5 5M4 20l4.2-.8L19 8.4a2.1 2.1 0 0 0-3-3L5.2 16.2 4 20Z"/></svg></button>
                        @endcan
                    </div>

                    <dialog class="ev-link-dialog ev-options-dialog" id="ev-semester-dialog-{{ $semesterNumber }}" aria-labelledby="ev-options-title-{{ $semesterNumber }}">
                        <div class="ev-options-content">
                            <button type="button" class="ev-modal-x" data-ev-close aria-label="Tutup">×</button>
                            <span class="ev-modal-eyebrow">ARSIP EVALUASI SAKIP</span>
                            <h3 id="ev-options-title-{{ $semesterNumber }}">{{ $semester['label'] }}</h3>
                            <p class="ev-modal-intro">Pilih dokumen yang ingin dibuka.</p>
                            <div class="ev-options-grid">
                                <section class="ev-option-card">
                                    <span class="ev-option-icon ev-sheet-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M8 3h11l7 7v19H8z" fill="currentColor" opacity=".16"/><path d="M19 3v8h7M12 16h10M12 20h10M12 24h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                                    <h4>Dokumen SAKIP</h4>
                                    <p>Membuka Google Sheets berisi dokumen SAKIP {{ $semester['label'] }}.</p>
                                    @if($validGoogle($doc))
                                        <a class="ev-option-button" href="{{ $doc }}" target="_blank" rel="noopener noreferrer">Buka Dokumen <span>↗</span></a>
                                    @else
                                        <span class="ev-option-unavailable">Belum tersedia</span>
                                    @endif
                                </section>
                                <section class="ev-option-card">
                                    <span class="ev-option-icon ev-clipboard-icon" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><rect x="7" y="6" width="18" height="23" rx="2" stroke="currentColor" stroke-width="1.8"/><rect x="11" y="3" width="10" height="6" rx="2" fill="currentColor"/><path d="m11 17 2 2 4-4m-6 9h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                                    <h4>Rekomendasi &amp;<br>Rencana Tindak Lanjut</h4>
                                    <p>Membuka Google Sheets berisi rekomendasi dan rencana tindak lanjut {{ $semester['label'] }}.</p>
                                    @if($validGoogle($rec))
                                        <a class="ev-option-button" href="{{ $rec }}" target="_blank" rel="noopener noreferrer">Buka Dokumen <span>↗</span></a>
                                    @else
                                        <span class="ev-option-unavailable">Belum tersedia</span>
                                    @endif
                                </section>
                            </div>
                            <button type="button" class="ev-back-semesters" data-ev-close>← Kembali ke Semester</button>
                            <span class="ev-modal-floral" aria-hidden="true">❧</span>
                        </div>
                    </dialog>

                    @can('manage-kinerja')
                        <dialog class="ev-link-dialog" id="ev-edit-dialog-{{ $semesterNumber }}" aria-labelledby="ev-edit-title-{{ $semesterNumber }}" @if($errors->any() && $recoverOld) data-auto-open @endif>
                            <form class="ev-link-form" method="POST" action="{{ route('evaluasi.store') }}">
                                @csrf
                                <input type="hidden" name="evaluation_year" value="{{ $selectedYear }}">
                                <input type="hidden" name="semester" value="{{ $semesterNumber }}">
                                <h4 id="ev-edit-title-{{ $semesterNumber }}">Atur Tautan · Semester {{ $semesterNumber === 1 ? 'I' : 'II' }}</h4>
                                <label for="ev-period-{{ $semesterNumber }}">Tahun periode</label>
                                <input id="ev-period-{{ $semesterNumber }}" name="period_year" type="number" min="2020" max="2100" required value="{{ $recoverOld ? old('period_year', $semester['period_year']) : $semester['period_year'] }}">
                                <label for="ev-doc-{{ $semesterNumber }}">Link Google Sheets — Dokumen SAKIP</label>
                                <input id="ev-doc-{{ $semesterNumber }}" name="document_url" type="url" maxlength="2048" placeholder="https://docs.google.com/spreadsheets/..." value="{{ $recoverOld ? old('document_url', $doc) : $doc }}">
                                <label for="ev-rec-{{ $semesterNumber }}">Link Google Sheets — Rekomendasi &amp; Rencana Tindak Lanjut</label>
                                <input id="ev-rec-{{ $semesterNumber }}" name="recommendation_url" type="url" maxlength="2048" placeholder="https://docs.google.com/spreadsheets/..." value="{{ $recoverOld ? old('recommendation_url', $rec) : $rec }}">
                                <div class="ev-dialog-actions"><button type="submit">Simpan Tautan</button><button type="button" class="ev-dialog-close" data-ev-close>Batal</button></div>
                                <small>Jika tautan dikosongkan, pilihan tersebut akan menampilkan status “Belum tersedia”.</small>
                            </form>
                        </dialog>
                    @endcan
                @empty
                    <div class="ev-archive-empty"><span aria-hidden="true">▤</span><strong>Dokumen belum ditambahkan</strong><p>Daftar semester untuk tahun {{ $selectedYear }} belum tersedia.</p></div>
                @endforelse
            </div>
        </div>
    </div>
</section>
