@extends('layouts.app')
@section('body-class', 'monev-design')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-verifikasi.css') }}?v=20261106-redesign3">
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-modal.css') }}?v=20261106-year-modal">
@php
    // Tab kategori mengikuti desain terbaru. Data tetap memakai team_key yang sudah ada.
    $ivCategories = [
        'orang' => ['label'=>'Orang', 'team'=>'surveilans'],
        'alat-angkut-barang' => ['label'=>'Alat Angkut & Barang', 'team'=>'angkut-barang'],
        'lingkungan' => ['label'=>'Lingkungan', 'team'=>'lingkungan'],
        'internal-publik' => ['label'=>'Internal & Publik', 'team'=>'layanan-publik'],
    ];
@endphp
<main class="iv-wrap iv-design-two">
    @if($isAdmin)
        <a class="iv-back" href="{{ route('monev.ikk-tim-kerja', ['year' => $year]) }}">← Kembali ke Periode Pemantauan</a>
    @endif
    <header class="iv-heading"><span>SAKIRA / MONITORING &amp; EVALUASI</span><h1>Verifikasi &amp; Validasi</h1><p>Pemeriksaan kelengkapan laporan bulanan setiap kategori.</p></header>
    <div class="iv-year-toolbar">
        <form class="iv-year" method="GET"><label for="iv-year">Tahun pemantauan</label><select id="iv-year" name="year" onchange="this.form.submit()">@foreach($availableYears as $availableYear)<option value="{{ $availableYear }}" @selected($year===$availableYear)>{{ $availableYear }}</option>@endforeach</select><span class="iv-period">Periode laporan {{ $year }}</span></form>
        @can('manage-kinerja')
            <button type="button" class="iv-add-year" data-ikk-open="iv-add-year-modal"><span aria-hidden="true">＋</span> Tambah Tahun</button>
        @endcan
    </div>
    @if(session('success'))<p class="iv-alert">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="iv-alert iv-error">{{ $errors->first() }}</div>@endif

    <nav class="iv-category-tabs" aria-label="Kategori laporan">
        @foreach($ivCategories as $categoryKey=>$category)
            <button type="button" class="iv-category-tab {{ $loop->first ? 'active' : '' }}" data-category-target="{{ $categoryKey }}">{{ $category['label'] }}</button>
        @endforeach
    </nav>

    <section class="iv-category-panels">
    @foreach($ivCategories as $categoryKey=>$category)
        @php $teamKey=$category['team']; $teamName=$teams[$teamKey]; @endphp
        <article class="iv-category-panel {{ $loop->first ? 'active' : '' }}" id="iv-category-{{ $categoryKey }}">
            <header class="iv-banner-team"><span class="iv-banner-flourish left">❧</span><h2>{{ $teamName }}</h2><span class="iv-banner-rule"></span><span class="iv-banner-flourish right">❧</span></header>
            <div class="iv-months iv-months-design-two">
            @foreach($months as $monthNumber=>$monthName)
                @php $record=$records->get($teamKey.'-'.$monthNumber); $status=$record->status ?? 'incomplete'; $hasPdf=!empty($record?->file_path); $pdfUrl=$hasPdf ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->file_path) : null; @endphp
                <section class="iv-month iv-month-design-two {{ $status==='valid'?'month-valid':($status==='pending'?'month-pending':($status==='rejected'?'month-rejected':'')) }}">
                    <div class="iv-month-top"><h3><span class="iv-calendar">▦</span>{{ $monthName }}</h3>
                        @if($hasPdf)
                            @if($status==='valid')<span class="iv-status is-valid">✓ Valid</span>
                            @elseif($status==='rejected')<span class="iv-status is-rejected">✕ Tidak Valid</span>
                            @else<span class="iv-status is-pending">◷ Proses</span>@endif
                        @endif
                    </div>
                    @if($hasPdf)
                        <div class="iv-document-row">
                            <a class="iv-pdf-file" href="{{ $pdfUrl }}" target="_blank" rel="noopener" title="Klik untuk membuka {{ $record->original_filename ?? 'dokumen PDF' }}"><span class="iv-pdf-icon">PDF</span></a>
                            <div class="iv-document-meta"><strong title="{{ $record->original_filename ?? 'Laporan PDF' }}">{{ $record->original_filename ?? 'Laporan PDF' }}</strong><small>▦ Dokumen bulan {{ $monthName }}</small>
                                @if($status==='rejected' && !empty($record->rejection_reason))<small class="iv-rejection-reason">Alasan: {{ $record->rejection_reason }}</small>@endif
                            </div>
                            <div class="iv-card-actions">
                                @if($isAdmin || $myTeamKey === $teamKey)
                                    <label class="iv-icon-btn iv-edit" title="Edit / ganti PDF">✎<form method="POST" action="{{ route('monev.ikk-verval.upload') }}" enctype="multipart/form-data">@csrf<input type="hidden" name="year" value="{{ $year }}"><input type="hidden" name="team_key" value="{{ $teamKey }}"><input type="hidden" name="month" value="{{ $monthNumber }}"><input type="file" name="report_pdf" accept="application/pdf,.pdf" required onchange="this.form.submit()"></form></label>
                                @endif
                            </div>
                        </div>
                    @else
                        @if($isAdmin || $myTeamKey === $teamKey)
                            <form method="POST" action="{{ route('monev.ikk-verval.upload') }}" enctype="multipart/form-data" class="iv-empty-upload">@csrf<input type="hidden" name="year" value="{{ $year }}"><input type="hidden" name="team_key" value="{{ $teamKey }}"><input type="hidden" name="month" value="{{ $monthNumber }}"><label><span class="iv-upload-cloud">⇧</span><strong>Unggah PDF</strong><span class="iv-upload-plus">＋</span><input type="file" name="report_pdf" accept="application/pdf,.pdf" required onchange="this.form.submit()"></label></form>
                        @else
                            <div class="iv-empty-upload iv-empty-readonly"><span class="iv-upload-cloud">⇧</span><strong>Belum ada PDF</strong></div>
                        @endif
                    @endif
                    @if($hasPdf && ($isAdmin || $myTeamKey === $teamKey))
                        <div class="iv-card-validation">
                            @if($status!=='valid')
                                <form method="POST" action="{{ route('monev.ikk-verval.validate') }}">@csrf<input type="hidden" name="year" value="{{ $year }}"><input type="hidden" name="team_key" value="{{ $teamKey }}"><input type="hidden" name="month" value="{{ $monthNumber }}"><button name="decision" value="valid">✓ Valid</button><button name="decision" value="pending" class="iv-undo">Proses</button></form>
                                <form method="POST" action="{{ route('monev.ikk-verval.validate') }}" class="iv-reject-form">@csrf<input type="hidden" name="year" value="{{ $year }}"><input type="hidden" name="team_key" value="{{ $teamKey }}"><input type="hidden" name="month" value="{{ $monthNumber }}"><input type="text" name="rejection_reason" placeholder="Alasan tidak valid" required><button name="decision" value="rejected">Belum Valid</button></form>
                            @else
                                <form method="POST" action="{{ route('monev.ikk-verval.validate') }}">@csrf<input type="hidden" name="year" value="{{ $year }}"><input type="hidden" name="team_key" value="{{ $teamKey }}"><input type="hidden" name="month" value="{{ $monthNumber }}"><button name="decision" value="pending" class="iv-undo">Batalkan Validasi</button></form>
                            @endif
                        </div>
                    @endif
                </section>
            @endforeach
            </div>
        </article>
    @endforeach
    </section>
    @can('manage-kinerja')
    <dialog class="ikk-semester-modal" id="iv-add-year-modal" aria-labelledby="iv-add-year-title"><div class="ikk-dialog-inner"><button type="button" class="ikk-modal-close" data-ikk-close aria-label="Tutup">×</button><span class="cy-eyebrow">PENGATURAN ADMIN</span><h2 id="iv-add-year-title">Tambah Tahun Pemantauan</h2><p>Tambahkan periode tahun baru untuk laporan Verifikasi &amp; Validasi.</p><form class="ikk-add-form" method="POST" action="{{ route('monev.ikk.years.store') }}">@csrf<input type="hidden" name="return_to" value="verifikasi"><label for="iv-new-year">Tahun<input id="iv-new-year" name="year" type="number" min="2025" max="2100" placeholder="Contoh: 2030" required></label><button type="submit">Simpan Tahun</button></form></div></dialog>
    @endcan
</main>
<script>
document.querySelectorAll('[data-category-target]').forEach(function(button){button.addEventListener('click',function(){var key=this.getAttribute('data-category-target');document.querySelectorAll('.iv-category-tab').forEach(function(el){el.classList.toggle('active',el===button)});document.querySelectorAll('.iv-category-panel').forEach(function(el){el.classList.toggle('active',el.id==='iv-category-'+key)});});});
// Accordion bulanan: semua bulan tertutup saat halaman dibuka.
// Saat satu bulan dibuka, bulan lain otomatis tertutup.
var ivMonthCards = Array.from(document.querySelectorAll('.iv-month-design-two'));
ivMonthCards.forEach(function(card){
    var top = card.querySelector('.iv-month-top');
    if (!top) return;

    var body = document.createElement('div');
    body.className = 'iv-month-body';
    var node = top.nextSibling;
    while (node) {
        var next = node.nextSibling;
        body.appendChild(node);
        node = next;
    }
    card.appendChild(body);

    var monthName = top.querySelector('h3')?.textContent.trim() || 'bulan';
    var toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'iv-month-toggle';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Buka rincian ' + monthName);
    toggle.innerHTML = '<span class="iv-month-toggle-icon" aria-hidden="true">⌄</span>';

    // Keadaan awal semua kartu tertutup.
    card.classList.add('is-collapsed');

    toggle.addEventListener('click', function(){
        var isCurrentlyOpen = toggle.getAttribute('aria-expanded') === 'true';

        // Tutup semua bulan terlebih dahulu.
        ivMonthCards.forEach(function(otherCard){
            otherCard.classList.add('is-collapsed');
            var otherToggle = otherCard.querySelector('.iv-month-toggle');
            if (otherToggle) {
                otherToggle.setAttribute('aria-expanded', 'false');
                var otherName = otherCard.querySelector('.iv-month-top h3')?.textContent.trim() || 'bulan';
                otherToggle.setAttribute('aria-label', 'Buka rincian ' + otherName);
                var otherIcon = otherToggle.querySelector('.iv-month-toggle-icon');
                if (otherIcon) otherIcon.textContent = '⌄';
            }
        });

        // Jika yang diklik tadi tertutup, buka hanya kartu tersebut.
        if (!isCurrentlyOpen) {
            card.classList.remove('is-collapsed');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup rincian ' + monthName);
            var icon = toggle.querySelector('.iv-month-toggle-icon');
            if (icon) icon.textContent = '⌃';
        }
    });

    top.appendChild(toggle);
});
document.querySelectorAll('[data-ikk-open]').forEach(function(button){var dialog=document.getElementById(button.dataset.ikkOpen);if(!dialog)return;button.addEventListener('click',function(){dialog.showModal();});var close=dialog.querySelector('[data-ikk-close]');if(close)close.addEventListener('click',function(){dialog.close();});dialog.addEventListener('click',function(event){if(event.target===dialog)dialog.close();});});
</script>
@endsection
