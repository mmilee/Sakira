@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-kemenkeu-achievement.css').'?v=20261007-1147' }}">
<section class="report-portal kemenkeu-achievement achievement-premium">
    <header class="achievement-hero">
        <a class="achievement-back" href="{{ route('pelaporan.kemenkeu.index') }}">← Monev Kemenkeu</a>
        <div class="achievement-hero-copy">
            <small>MONEV KEMENKEU</small>
            <h1>Capaian Tahun 2025</h1>
            <p>Pemantauan dan evaluasi kinerja anggaran</p>
        </div>
        <svg class="achievement-book-art" aria-hidden="true" viewBox="0 0 320 180" fill="none">
            <g stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M133 158c-34-28-74-32-113-24l42-95c30-4 63 9 78 32 25-23 59-31 98-18l57 92c-59-12-114-9-162 13Z"/>
                <path d="m140 71-7 87M20 134l-8 13c47-10 86-2 121 23 45-29 103-29 168-12l-6-13"/>
                <path d="m67 54 58 31m-62-20 60 30m-64-18 62 28m-66-17 64 28m-68-16 66 27m-70-15 69 25M156 81c25-17 49-19 77-10m-81 20c28-18 54-18 85-9m-89 19c31-17 59-15 96-5m-100 16c35-15 64-12 105-1m-109 12c36-10 68-8 116 5"/>
                <path d="M24 162C0 117 9 64 24 15m-5 26C-2 17 7 4 11 0c16 21 18 40 8 41Zm0 27C-10 47-9 34-7 27c19 8 32 23 26 41Zm-5 26c24-17 35-39 29-49-21 8-30 26-29 49Zm3 24c-21-11-29-27-24-36 18 2 27 18 24 36Z"/>
            </g>
        </svg>
    </header>
    @if(session('report_status'))
        <p class="achievement-notice" role="status">{{ session('report_status') }}</p>
    @endif
    @if($errors->any())
        <div class="achievement-notice" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
    @endif
    @php
        $displayReports = $reports->isNotEmpty() ? $reports : collect([(object) ['id' => 1, 'title' => 'Pratinjau capaian kinerja', 'url' => '', 'image_path' => 'images/kemenkeu-capaian-2025.png']]);
    @endphp
    @foreach($displayReports as $report)
        <figure class="achievement-preview">
            <div class="achievement-preview-toolbar">
                <span>{{ $report->title }}</span>
            </div>
            @if($report->image_path === 'images/kemenkeu-capaian-2025.png')
                <div class="km-empty-preview">Pratinjau belum diunggah</div>
            @elseif($report->url)
                <a class="achievement-preview-link" href="{{ $report->url }}" target="_blank" rel="noopener noreferrer"><span class="achievement-upload-preview"><img src="{{ asset($report->image_path) }}" alt="{{ $report->title }}"></span></a>
            @else
                <span class="achievement-upload-preview"><img src="{{ asset($report->image_path) }}" alt="{{ $report->title }}"></span>
            @endif
            <details id="edit-report-{{ $report->id }}" class="km-native-editor" @if($errors->any() && (int) old('report_id') === (int) $report->id) open @endif>
                <summary>✎ Ubah</summary>
                <div class="achievement-form">
                <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot method="POST" action="{{ route('pelaporan.kemenkeu.reports.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="report_id" value="{{ $report->id }}">
                    <label>Judul<input name="title" value="{{ (string) old('report_id') === (string) $report->id ? old('title', $report->title) : $report->title }}" maxlength="120" required></label>
                    <label>Alamat laporan (opsional)<input type="url" name="url" value="{{ (string) old('report_id') === (string) $report->id ? old('url', $report->url) : $report->url }}" maxlength="2048"></label>
                    <label>Ganti gambar (opsional)<input type="file" name="image" accept="image/png,image/jpeg,image/webp"></label>
                    <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan perubahan</button>
                </form>
                </div>
            </details>
        </figure>
    @endforeach
    <details class="achievement-add" @if($errors->any() && !old('report_id')) open @endif>
        <summary><span>＋ Tambah laporan</span><span aria-hidden="true">⌄</span></summary>
        <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot method="POST" action="{{ route('pelaporan.kemenkeu.reports.store') }}" enctype="multipart/form-data" class="achievement-form">
            @csrf
            <label>Judul laporan<input name="title" value="{{ !old('report_id') ? old('title') : '' }}" maxlength="120" required></label>
            <label>Alamat laporan (opsional)<input type="url" name="url" value="{{ !old('report_id') ? old('url') : '' }}" placeholder="https://…" maxlength="2048"></label>
            <label>Gambar pratinjau<input type="file" name="image" accept="image/png,image/jpeg,image/webp" required></label>
            <small>PNG, JPG, atau WebP, maksimal 5 MB.</small>
            <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">＋ Simpan laporan</button>
        </form>
    </details>
</section>
@endsection
