@php
    $editing = $module !== null;
    $recoverOld = $editing ? (old('module_id') !== null && (int) old('module_id') === (int) $key) : old('module_id') === null;
@endphp
<dialog class="ip-dialog" id="ip-dialog-{{ $key }}" aria-labelledby="ip-dialog-title-{{ $key }}" @if($errors->any() && $recoverOld) data-auto-open @endif>
    <div class="ip-dialog-heading"><h2 id="ip-dialog-title-{{ $key }}">{{ $editing ? 'Atur buku' : 'Tambah buku' }}</h2><button type="button" class="ip-close-icon" data-ip-close aria-label="Tutup popup">×</button></div>
    <form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot method="POST" action="{{ route('informasi.modules.store') }}">
        @csrf
        @if($editing)<input type="hidden" name="module_id" value="{{ $key }}">@endif
        <label for="ip-title-{{ $key }}">Judul buku</label><input id="ip-title-{{ $key }}" name="title" maxlength="120" required value="{{ $recoverOld ? old('title', $module->title ?? '') : ($module->title ?? '') }}" placeholder="Contoh: Panduan SaKiRa">
        <label for="ip-url-{{ $key }}">Link PDF Google Drive</label><input id="ip-url-{{ $key }}" type="url" name="url" maxlength="2048" required value="{{ $recoverOld ? old('url', $module->url ?? '') : ($module->url ?? '') }}" placeholder="https://drive.google.com/file/d/.../view">
        <label for="ip-description-{{ $key }}">Deskripsi (opsional)</label><textarea id="ip-description-{{ $key }}" name="description" maxlength="500" rows="3">{{ $recoverOld ? old('description', $module->description ?? '') : ($module->description ?? '') }}</textarea>
        <small>Sampul tampil dari Google Drive. Klik sampul untuk membuka PDF sesuai izin dokumennya.</small>
        <div class="ip-dialog-actions"><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan buku</button><button type="button" class="ip-close-button" data-ip-close>Tutup</button></div>
    </form>
</dialog>
