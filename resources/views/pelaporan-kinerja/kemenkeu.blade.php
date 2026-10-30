@extends('layouts.app')
@section('content')
@if(!$achievement)
    @include('pelaporan-kinerja.kemenkeu-oval')
@else
<link rel="stylesheet" href="{{ asset('css/sakira-kemenkeu.css').'?v=20261007-1130' }}">
<section class="km-workspace">
    <header class="km-header">
        <div><span class="km-eyebrow">SAKIRA / PELAPORAN KINERJA</span><h1>{{ $achievement ? 'Capaian Tahun 2025' : 'Monev Kemenkeu' }}</h1><p>Pemantauan dan evaluasi kinerja anggaran</p></div>
        <a class="km-nav" href="{{ route($achievement ? 'pelaporan.kemenkeu.index' : 'pelaporan.kemenkeu.2025') }}">{{ $achievement ? '← Monev Kemenkeu' : 'Capaian Tahun 2025 →' }}</a>
    </header>
    @if(session('kemenkeu_status'))<p class="km-feedback" role="status">{{ session('kemenkeu_status') }}</p>@endif
    @if($errors->any())<div class="km-feedback" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @unless($achievement)
        <nav class="km-years" aria-label="Pilih tahun">@foreach(range(2025,2029) as $year)<a href="#km-year-{{ $year }}">{{ $year }}</a>@endforeach</nav>
    @endunless
    <div class="km-cards {{ $achievement ? 'km-detail' : '' }}">
        @foreach($achievement ? [2025] : range(2025,2029) as $year)
            @php $item = $links->get($year); @endphp
            <article class="km-card" id="km-year-{{ $year }}">
                <div class="km-picture">
                    @if($item)
                        <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka laporan Kemenkeu {{ $year }} di tab baru"><img src="{{ asset($item->image_path ?? 'images/sakira-kemenkeu.svg') }}" alt="{{ $item->image_path ? 'Pratinjau laporan Kemenkeu' : 'Ilustrasi pemantauan anggaran' }} {{ $year }}"></a>
                    @else
                        <img src="{{ asset('images/sakira-kemenkeu.svg') }}" alt="Ilustrasi pemantauan anggaran">
                    @endif
                    <button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="km-edit" type="button" data-km-editor="km-editor-{{ $year }}" aria-controls="km-editor-{{ $year }}" aria-expanded="{{ $errors->any() && (int) old('year') === $year ? 'true' : 'false' }}">{{ $item ? '✎ Ubah' : '＋ Tambah' }}</button>
                </div>
                <h2 class="km-year">{{ $year }}</h2>
                <div class="km-editor" id="km-editor-{{ $year }}" @unless($errors->any() && (int) old('year') === $year) hidden @endunless>
                    <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('pelaporan.kemenkeu.links.store') }}" method="POST" enctype="multipart/form-data">@csrf
                        <input type="hidden" name="year" value="{{ $year }}">
                        <label for="km-url-{{ $year }}">Alamat laporan<input id="km-url-{{ $year }}" type="url" name="url" value="{{ (int) old('year') === $year ? old('url') : ($item->url ?? '') }}" placeholder="https://…" maxlength="2048" required></label>
                        <label for="km-image-{{ $year }}">Gambar pratinjau (opsional)<input id="km-image-{{ $year }}" type="file" name="image" accept="image/png,image/jpeg,image/webp"></label>
                        <small>PNG, JPG, WebP · maksimal 5 MB</small><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan</button>
                    </form>
                </div>
                <details class="km-description">
                    <summary>Tentang pemantauan <span aria-hidden="true">⌄</span></summary>
                    <div><p>Monitoring dan Evaluasi Kinerja Anggaran sebagai sarana untuk mengukur dan mengevaluasi nilai kinerja anggaran.</p><div class="km-tags"><span>Perencanaan Anggaran</span><span>Pelaksanaan Anggaran</span></div><p class="km-deadline">Pelaporan: tanggal 1–10 setiap bulan</p></div>
                </details>
                @unless($item)<p class="km-pending">Tambahkan alamat agar gambar bisa dibuka.</p>@endunless
            </article>
        @endforeach
    </div>
</section>
<script src="{{ asset('js/sakira-kemenkeu.js') }}" defer></script>
@endif
@endsection
