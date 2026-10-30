@php
$isNew = $item === null;
$dialogKey = $isNew ? 'new' : $item->year;
$hasOld = old('action') === ($isNew ? 'create' : 'update') && ($isNew || (int) old('year') === (int) $item->year);
@endphp
<dialog class="pm-dialog" id="pm-dialog-{{ $dialogKey }}" aria-labelledby="pm-dialog-title-{{ $dialogKey }}" @if($hasOld && $errors->any()) data-pm-reopen @endif>
    <header><div><h2 id="pm-dialog-title-{{ $dialogKey }}">{{ $isNew ? 'Tambah tahun' : 'Atur dokumen '.$item->year }}</h2><p>Monev PEMANTIK</p></div><button type="button" data-pm-close aria-label="Tutup pengaturan">×</button></header>
    <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('pelaporan.pemantik.documents.store') }}" method="post">@csrf<input type="hidden" name="action" value="{{ $isNew ? 'create' : 'update' }}">
        @if($isNew)<label for="pm-year-input">Tahun</label><input id="pm-year-input" type="number" name="year" min="2025" max="2099" value="{{ $hasOld ? old('year') : '' }}" placeholder="2030" required>@else<input type="hidden" name="year" value="{{ $item->year }}">@endif
        <label for="pm-url-{{ $dialogKey }}">Alamat Google Drive / Sheets</label><input id="pm-url-{{ $dialogKey }}" type="url" name="url" maxlength="2048" value="{{ $hasOld ? old('url') : ($item->url ?? '') }}" placeholder="https://drive.google.com/…">
        <p class="pm-form-help">Gambar akan membuka alamat ini saat diklik. Alamat boleh diisi nanti.</p>
        @if($hasOld && $errors->any())<div class="pm-errors" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        <footer><button type="button" data-pm-close>Batal</button><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">{{ $isNew ? 'Tambah tahun' : 'Simpan' }}</button></footer>
    </form>
</dialog>
