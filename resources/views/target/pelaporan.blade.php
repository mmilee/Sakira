@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-pengukuran.css') }}">
<link rel="stylesheet" href="{{ asset('css/sakira-pelaporan.css') }}">
@php
    $filledCount = $targets->filter(fn ($item) => $item->capaian->first() !== null)->count();
    $reachedCount = $targets->filter(function ($item) {
        $result = $item->capaian->first();
        return $result && is_numeric($item->target) && (float) $item->target > 0
            && (float) $result->realisasi >= (float) $item->target;
    })->count();
@endphp
<section class="pm-hero report-screen"><small>SAKIRA / PELAPORAN KINERJA</small><h1>Laporan Kinerja Tahunan</h1><p>Ringkas target dan realisasi menjadi laporan yang siap dicetak.</p></section>
@if($errors->any())<div class="pm-notice pm-error report-screen" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="pm-filter report-screen"><form method="GET" action="{{ route('pelaporan.index') }}"><label for="report-year">Tahun laporan</label><select id="report-year" name="year">@if(!$years->contains($year))<option value="{{ $year }}" selected>{{ $year }}</option>@endif @foreach($years as $availableYear)<option value="{{ $availableYear }}" @selected((int) $availableYear === $year)>{{ $availableYear }}</option>@endforeach</select><button class="pm-button">Tampilkan</button></form><div class="report-actions"><a class="pm-button" href="{{ route('pengukuran.index', ['year' => $year]) }}">Lengkapi realisasi ↗</a><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot class="pm-button" type="button" id="print-report">Cetak / Simpan PDF</button></div></div>
<p class="pm-notice pm-note report-screen">Untuk menyimpan PDF, klik tombol cetak, lalu pilih tujuan <strong>Save as PDF / Simpan sebagai PDF</strong> pada jendela browser. Laporan ini merupakan ringkasan data, belum mencakup narasi analisis atau pengesahan.</p>
<article class="report-paper"><header class="report-heading"><img src="{{ asset('images/sakira.png') }}" alt="Logo SaKiRa"><p>BALAI KEKARANTINAAN KESEHATAN KELAS I BANJARMASIN</p><h2>Ringkasan Kinerja Tahunan {{ $year }}</h2><p>Sistem Akuntabilitas Kinerja · SaKiRa</p></header>
<div class="report-meta"><span>Periode: Tahunan {{ $year }}</span><span>Dicetak: {{ now()->timezone('Asia/Makassar')->format('d/m/Y H:i') }} WITA</span></div>
<div class="report-stats"><div class="report-stat"><strong>{{ $targets->count() }}</strong><span>Target kinerja</span></div><div class="report-stat"><strong>{{ $filledCount }}</strong><span>Realisasi sudah diisi</span></div><div class="report-stat"><strong>{{ $reachedCount }}</strong><span>Target tercapai</span></div></div>
<div class="report-table-wrap"><table class="report-table"><thead><tr><th scope="col" style="width:5%">No.</th><th scope="col" style="width:30%">Indikator kinerja</th><th scope="col" style="width:12%">Target</th><th scope="col" style="width:12%">Realisasi</th><th scope="col" style="width:12%">Satuan</th><th scope="col" style="width:12%">Capaian</th><th scope="col" style="width:17%">Status capaian</th></tr></thead><tbody>
@forelse($targets as $target)
@php
    $achievement = $target->capaian->first();
    $validTarget = is_numeric($target->target) && (float) $target->target > 0;
    $percentage = $achievement && $validTarget ? round((float) $achievement->realisasi / (float) $target->target * 100, 2) : null;
@endphp
<tr><td>{{ $loop->iteration }}</td><td>{{ $target->indikator->nama_indikator ?? 'Indikator belum ditentukan' }}</td><td>{{ $target->target }}</td><td>{{ $achievement ? number_format((float) $achievement->realisasi, 2, ',', '.') : 'Belum diisi' }}</td><td>{{ $target->satuan }}</td><td>{{ $percentage === null ? '—' : number_format($percentage, 2, ',', '.').'%' }}</td><td class="report-status {{ $percentage !== null && $percentage < 100 ? 'report-status-low' : '' }}">{{ !$validTarget ? 'Target belum dapat dihitung' : (!$achievement ? 'Belum diisi' : ($percentage >= 100 ? 'Tercapai' : 'Di bawah target')) }}</td></tr>
@empty<tr><td colspan="7" class="report-empty">Belum ada target tersimpan untuk tahun {{ $year }}.</td></tr>@endforelse
</tbody></table></div>
<p class="report-note"><strong>Catatan perhitungan:</strong> Capaian = realisasi ÷ target × 100%. Rumus digunakan untuk indikator yang semakin tinggi nilainya semakin baik. Persentase dapat melebihi 100%. Nilai yang belum diisi tidak dianggap sebagai realisasi nol.</p>
<footer class="report-footer">Ringkasan ini bersumber dari data target dan realisasi tahunan yang tersimpan di SaKiRa saat halaman dibuka.</footer></article>
<script>document.getElementById('print-report').addEventListener('click', function () { window.print(); });</script>
@endsection
