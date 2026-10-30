@php
    $isNew = $yearCard === null;
    $useOld = $isNew ? old('year_action') === 'create' : old('year_action') === 'update' && (int) old('year') === (int) $yearCard->year;
    $key = $isNew ? 'new-year' : 'year-'.$yearCard->year;
@endphp
<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot method="POST" action="{{ route('pelaporan.laporan.years.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="year_action" value="{{ $isNew ? 'create' : 'update' }}">
    @if($isNew)<label for="lr-year-{{ $key }}">Tahun<input id="lr-year-{{ $key }}" type="number" name="year" min="2025" max="2099" value="{{ $useOld ? old('year') : '' }}" placeholder="2030" required></label>@else<input type="hidden" name="year" value="{{ $yearCard->year }}">@endif
    <label for="lr-drive-{{ $key }}">Alamat Google Drive<input id="lr-drive-{{ $key }}" type="url" name="url" maxlength="2048" placeholder="https://drive.google.com/…" value="{{ $useOld ? old('url', $yearCard->url ?? '') : ($yearCard->url ?? '') }}"></label>
    <label for="lr-deadline-{{ $key }}">Deadline pelaporan<input id="lr-deadline-{{ $key }}" name="deadline" maxlength="160" placeholder="Contoh: Semester I: 30 Juli 2030" value="{{ $useOld ? old('deadline', $yearCard->deadline ?? '') : ($yearCard->deadline ?? '') }}"></label>
    <label for="lr-year-image-{{ $key }}">Gambar (opsional)<input id="lr-year-image-{{ $key }}" type="file" name="year_image" accept="image/png,image/jpeg,image/webp"></label>
    <small>PNG/JPG/WebP maksimal 5 MB. Isi alamat agar gambar bisa membuka Google Drive.</small><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">{{ $isNew ? 'Tambah tahun' : 'Simpan' }}</button>
</form>
