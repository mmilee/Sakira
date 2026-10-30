@extends('layouts.app')
@section('body-class', 'evaluasi-premium')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-evaluasi-premium.css').'?v=20261008-0845' }}">
<link rel="stylesheet" href="{{ asset('css/sakira-evaluasi-dialogue.css') }}?v=20261026-eval-1">
<link rel="stylesheet" href="{{ asset('css/sakira-evaluasi-proportion-fix.css') }}?v=20261026-proportion-4">
<div class="ea-workspace">
    @if(session('evaluation_status'))<p class="ea-feedback" role="status">{{ session('evaluation_status') }}</p>@endif
    @if($errors->any())<div class="ea-feedback ea-error" role="alert"><strong>Evaluasi belum tersimpan.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <header class="ea-hero ea-hero-conversation">
        <div class="ea-hero-copy"><span class="ea-eyebrow">EVALUASI KINERJA</span><h1>Evaluasi Akuntabilitas<br>Kinerja</h1><p>Balai Kekarantinaan Kesehatan Kelas I Banjarmasin</p></div>
        <img class="ea-hero-art" src="{{ asset('images/evaluasi-document.svg') }}" alt="" aria-hidden="true">

        <div class="sakira-dialogue ea-dialogue" data-topic="evaluation" aria-label="Percakapan tentang Evaluasi Akuntabilitas">
            <div class="oval-chat-stack">
                <div class="oval-chat oval-chat-male is-speaking"><p>Apa itu evaluasi akuntabilitas kinerja?</p></div>
                <div class="oval-chat oval-chat-female" hidden aria-hidden="true"><p>Evaluasi akuntabilitas kinerja menilai pertanggungjawaban instansi atas keberhasilan dan kegagalan pelaksanaan misi organisasi.</p></div>
            </div>
            <div class="oval-face-stack">
                <span class="oval-face oval-face-male is-speaking" role="img" aria-label="Karakter laki-laki"></span>
                <span class="oval-face oval-face-female" role="img" aria-label="Karakter perempuan" hidden aria-hidden="true"></span>
            </div>
        </div>
    </header>
    <details class="ea-sakip" id="sakip" @if(request()->has('year') || $errors->any() || session('evaluation_status')) open @endif>
        <summary class="ea-sakip-card"><svg class="ea-shield" viewBox="0 0 80 90" fill="none" aria-hidden="true"><path d="M40 5 70 18v28c0 18-15 30-30 38C25 76 10 64 10 46V18L40 5Z" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/><path d="m25 43 10 10 22-23" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="ea-sakip-copy"><strong>SAKIP</strong><span>Sistem Akuntabilitas Kinerja Instansi Pemerintah</span></span><span class="ea-sakip-action"><span class="ea-open-label">Buka SAKIP</span><span class="ea-close-label">Tutup SAKIP</span><span aria-hidden="true">→</span></span></summary>
        <div class="ea-archive-content">@include('evaluasi.arsip')</div>
    </details>
</div>
<script src="{{ asset('js/sakira-evaluasi-popup.js').'?v=20261008-0845' }}" defer></script>
@endsection
