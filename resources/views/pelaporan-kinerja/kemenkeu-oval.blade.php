@php
$monitorRows = collect(range(2025, 2029))->map(function ($year) use ($links) { $row = $links->get($year); return ['year' => $year, 'url' => $row->url ?? null, 'image' => $row->image_path ?? null]; })->all();
$monitorKey = 'kemenkeu';
$monitorName = 'Kemenkeu';
$monitorDescription = 'Pemantauan dan evaluasi kinerja anggaran';
$monitorImage = 'images/sakira-monitoring-kemenkeu.svg';
$monitorPrefix = 'kc';
$monitorDeadline = '1–10';
$monitorAbout = 'Monitoring dan Evaluasi Kinerja Anggaran menjadi sarana untuk mengukur dan mengevaluasi nilai kinerja anggaran.';
$monitorMore = 'Pemantauan meliputi perencanaan dan pelaksanaan anggaran untuk mendukung pelaporan kinerja yang tertib dan akuntabel.';
@endphp
@include('pelaporan-kinerja.monitoring-modern')
<div class="monitor-modern">
@can('manage-kinerja')
    @foreach(range(2025, 2029) as $year)
    @php $item = $links->get($year); @endphp
    <dialog class="pm-dialog" id="kc-dialog-{{ $year }}" aria-labelledby="kc-dialog-title-{{ $year }}" @if($errors->any() && (int) old('year') === $year) data-pm-reopen @endif>
        <header><div><h2 id="kc-dialog-title-{{ $year }}">Atur laporan {{ $year }}</h2><p>Monev Kemenkeu</p></div><button type="button" data-pm-close aria-label="Tutup">×</button></header>
        <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('pelaporan.kemenkeu.links.store') }}" method="post" enctype="multipart/form-data">@csrf<input type="hidden" name="year" value="{{ $year }}"><label for="kc-url-{{ $year }}">Alamat laporan</label><input id="kc-url-{{ $year }}" type="url" name="url" maxlength="2048" required placeholder="https://…" value="{{ (int) old('year') === $year ? old('url') : ($item->url ?? '') }}">
            <label for="kc-image-{{ $year }}">Gambar pratinjau (opsional)</label><input id="kc-image-{{ $year }}" type="file" name="image" accept="image/png,image/jpeg,image/webp"><small class="pm-form-help">PNG, JPG, WebP · maksimal 5 MB</small>
            @if($errors->any() && (int) old('year') === $year)<div class="pm-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
            <footer><button type="button" data-pm-close>Batal</button><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan</button></footer>
        </form>
    </dialog>
    @endforeach
    @if($errors->any() && !in_array((int) old('year'), range(2025, 2029)))<div class="pm-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif

@endcan
</div>
