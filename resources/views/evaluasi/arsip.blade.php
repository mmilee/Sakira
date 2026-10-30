<section class="ev-archive ev-archive-floral" aria-labelledby="archive-title">
    <header class="ev-archive-heading">
        <h2 id="archive-title">Arsip Evaluasi SAKIP</h2>
        <span class="ev-archive-badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 3h12v18H6zM9 7h6m-6 4h6m-6 4h6"/></svg>Evaluasi {{ $selectedYear }}</span>
    </header>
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
                        $link = $semester['url'] ?? null;
                        $parts = is_string($link) ? parse_url($link) : false;
                        $hasLink = $parts && ($parts['scheme'] ?? '') === 'https' && ($parts['host'] ?? '') === 'drive.google.com' && !isset($parts['user']) && !isset($parts['pass']) && !isset($parts['port']);
                        $recoverOld = (int) old('semester') === (int) $semesterNumber;
                    @endphp
                    <div class="ev-semester-row">
                        @if($hasLink)
                            <a class="ev-semester" href="{{ $link }}" target="_blank" rel="noopener noreferrer">
                                <span class="ev-doc-icon" aria-hidden="true"><svg viewBox="0 0 48 60" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3h23l11 11v43H8zM31 3v12h11M15 24h19M15 32h19M15 40h19M15 48h12"/></svg></span>
                                <span class="ev-semester-copy"><strong>{{ $semester['label'] }}</strong><span class="ev-semester-action">Buka dokumen <span aria-hidden="true">↗</span></span></span>
                            </a>
                        @else
                            <div class="ev-semester ev-semester-pending">
                                <span class="ev-doc-icon" aria-hidden="true"><svg viewBox="0 0 48 60" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3h23l11 11v43H8zM31 3v12h11M15 24h19M15 32h19M15 40h19M15 48h12"/></svg></span>
                                <span class="ev-semester-copy"><strong>{{ $semester['label'] }}</strong><span class="ev-semester-action">Belum tersedia</span></span>
                            </div>
                        @endif
                        <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="button" class="ev-link-trigger" data-ev-dialog="ev-link-dialog-{{ $semesterNumber }}" aria-haspopup="dialog" aria-controls="ev-link-dialog-{{ $semesterNumber }}" aria-label="{{ $hasLink ? 'Ubah' : 'Tambah' }} link {{ $semester['label'] }}" title="{{ $hasLink ? 'Ubah' : 'Tambah' }} link">+</button>
                        <dialog class="ev-link-dialog" id="ev-link-dialog-{{ $semesterNumber }}" aria-labelledby="ev-dialog-title-{{ $semesterNumber }}" @if($errors->any() && $recoverOld) data-auto-open @endif>
                            <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="ev-link-form" method="POST" action="{{ route('evaluasi.store') }}">
                                @csrf
                                <input type="hidden" name="evaluation_year" value="{{ $selectedYear }}">
                                <input type="hidden" name="semester" value="{{ $semesterNumber }}">
                                <h4 id="ev-dialog-title-{{ $semesterNumber }}">{{ $hasLink ? 'Ubah link' : 'Tambah link' }} · Semester {{ $semesterNumber === 1 ? 'I' : 'II' }}</h4>
                                <label for="ev-period-{{ $semesterNumber }}">Tahun periode</label>
                                <input id="ev-period-{{ $semesterNumber }}" name="period_year" type="number" min="2020" max="2100" required value="{{ $recoverOld ? old('period_year', $semester['period_year']) : $semester['period_year'] }}">
                                <label for="ev-drive-{{ $semesterNumber }}">Link Google Drive</label>
                                <input id="ev-drive-{{ $semesterNumber }}" name="url" type="url" maxlength="2048" placeholder="https://drive.google.com/..." value="{{ $recoverOld ? old('url', $semester['url']) : $semester['url'] }}">
                                <div class="ev-dialog-actions"><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan link</button><button type="button" class="ev-dialog-close" data-ev-close>Tutup</button></div>
                                <small>Kosongkan link dan simpan untuk menonaktifkan dokumen.</small>
                            </form>
                        </dialog>
                    </div>
                @empty
                    <div class="ev-archive-empty"><span aria-hidden="true">▤</span><strong>Dokumen belum ditambahkan</strong><p>Daftar semester untuk tahun {{ $selectedYear }} belum tersedia.</p></div>
                @endforelse
            </div>
        </div>
    </div>
</section>
