@php
$editing = $document !== null;
$recoverOld = $editing ? ((string) old('id') === (string) $key) : !old('id');
@endphp
<dialog class="pd-dialog" id="pd-dialog-{{ $key }}" aria-labelledby="pd-title-{{ $key }}" @if($errors->any() && $recoverOld) data-auto-open @endif>
<header class="pd-dialog-header"><div><h2 id="pd-title-{{ $key }}">{{ $editing ? 'Edit Buku' : 'Tambah Buku' }}</h2>@if($editing)<p>{{ $document->title }}</p>@endif</div><button type="button" class="pd-x" data-pd-close aria-label="Tutup popup">×</button></header>
<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data">
@csrf
@if($editing)<input type="hidden" name="id" value="{{ $document->id }}">@endif
<label for="pd-name-{{ $key }}">Judul buku</label><input id="pd-name-{{ $key }}" name="title" value="{{ $recoverOld ? old('title', $document->title ?? '') : $document->title }}" required maxlength="255" placeholder="Rencana Kinerja Tahun 2027">
<label for="pd-period-{{ $key }}">Tahun / periode</label><input id="pd-period-{{ $key }}" name="period" value="{{ $recoverOld ? old('period', $document->period ?? '') : $document->period }}" required maxlength="40" placeholder="2027 atau 2025–2029">
@php
$savedPublication = !empty($document->published_at) ? \Carbon\CarbonImmutable::parse($document->published_at, 'Asia/Makassar') : null;
$publicationDate = $recoverOld ? old('publication_date', $savedPublication?->format('Y-m-d') ?? '') : ($savedPublication?->format('Y-m-d') ?? '');
$publicationTime = $recoverOld ? old('publication_time', $savedPublication?->format('H:i') ?? '') : ($savedPublication?->format('H:i') ?? '');
@endphp
<div class="pd-date-fields"><div><label for="pd-date-{{ $key }}">Tanggal publikasi <span>(opsional)</span></label><input id="pd-date-{{ $key }}" type="date" name="publication_date" value="{{ $publicationDate }}"></div><div><label for="pd-time-{{ $key }}">Jam <span>(WITA)</span></label><input id="pd-time-{{ $key }}" type="time" name="publication_time" value="{{ $publicationTime }}" step="60"></div></div><small>Isi tanggal untuk menampilkannya di bawah buku. Jika jam kosong, disimpan pukul 00.00 WITA.</small>
<label for="pd-link-{{ $key }}">Tautan PDF / Google Drive</label><input id="pd-link-{{ $key }}" type="url" name="pdf_url" value="{{ $recoverOld ? old('pdf_url', $document->pdf_url ?? '') : $document->pdf_url }}" required maxlength="2048" placeholder="https://drive.google.com/file/d/.../view">
<label for="pd-cover-url-{{ $key }}">Link sampul <span>(opsional)</span></label><input id="pd-cover-url-{{ $key }}" type="url" name="cover_url" maxlength="2048" value="{{ $recoverOld ? old('cover_url', $document->cover_url ?? '') : ($document->cover_url ?? '') }}" placeholder="https://.../sampul.png">
<label for="pd-cover-{{ $key }}">{{ $editing ? 'Ganti sampul' : 'Sampul buku' }} <span>(opsional)</span></label><input id="pd-cover-{{ $key }}" type="file" name="cover" accept="image/jpeg,image/png,image/webp" data-pd-file><small>JPG, PNG, atau WebP, maksimal 2 MB. Unggahan dipakai jika link dan file diisi bersamaan. @if($editing)Kosongkan untuk mempertahankan sampul saat ini.@endif</small>
<p class="pd-file-error" data-pd-file-error hidden role="alert"></p>
<div class="pd-dialog-actions"><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit" class="pd-save">{{ $editing ? 'Simpan Perubahan' : 'Simpan Buku' }}</button><button type="button" class="pd-cancel" data-pd-close>Batal</button></div>
</form></dialog>
