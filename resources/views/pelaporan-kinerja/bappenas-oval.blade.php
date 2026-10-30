@php
$monitorRows = collect(range(2025, 2029))->map(fn ($year) => ['year' => $year, 'url' => $bappenasLinks[$year] ?? null, 'image' => null])->all();
$monitorKey = 'bappenas';
$monitorName = 'Bappenas';
$monitorDescription = 'Pemantauan dan evaluasi pelaksanaan rencana pembangunan';
$monitorImage = 'images/sakira-monitoring-bappenas.svg';
$monitorPrefix = 'bp';
$monitorDeadline = '1–5';
$monitorAbout = 'e-Monev Bappenas menjadi sarana pelaporan realisasi hasil pemantauan rencana kerja Kementerian/Lembaga secara triwulanan.';
$monitorMore = 'Pemantauan mendukung evaluasi pelaksanaan rencana pembangunan, pencapaian target, integrasi data pusat dan daerah, serta pelaporan capaian kinerja hingga ke level komponen.';
@endphp
@include('pelaporan-kinerja.monitoring-modern')
<div class="monitor-modern">
@can('manage-kinerja')
    @foreach(range(2025, 2029) as $year)
    @php $link = $bappenasLinks[$year] ?? null; @endphp
    <dialog class="pm-dialog" id="bp-dialog-{{ $year }}" aria-labelledby="bp-dialog-title-{{ $year }}" @if($errors->any() && (int) old('year') === $year) data-pm-reopen @endif>
        <header><div><h2 id="bp-dialog-title-{{ $year }}">Atur dokumen {{ $year }}</h2><p>Monev Bappenas</p></div><button type="button" data-pm-close aria-label="Tutup">×</button></header>
        <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('pelaporan.bappenas.links.store') }}" method="post">@csrf<input type="hidden" name="year" value="{{ $year }}"><label for="bp-url-{{ $year }}">Tautan Google Drive / Sheets · {{ $year }}</label><input id="bp-url-{{ $year }}" type="url" name="url" maxlength="2048" required placeholder="https://drive.google.com/..." value="{{ (int) old('year') === $year ? old('url') : $link }}">
            @if($errors->any() && (int) old('year') === $year)<div class="pm-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
            <footer><button type="button" data-pm-close>Batal</button><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan Tautan</button></footer>
        </form>
    </dialog>
    @endforeach
    @if($errors->any() && !in_array((int) old('year'), range(2025, 2029)))<div class="pm-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

@endcan
</div>
