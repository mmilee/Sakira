<link rel="stylesheet" href="{{ asset('css/sakira-output-year-cards.css') }}?v=20261030-floral-year-1">
@php $outputCardYears = collect(range(2025,2029))->merge($documents->keys())->map(fn($value)=>(int)$value)->unique()->sort()->values(); @endphp
@can('manage-kinerja')<div class="oy-toolbar"><button type="button" class="oy-add-year" data-oy-open="oy-add-year-dialog">＋ Tambah Tahun</button></div>@endcan
<div class="oy-grid">
@foreach($outputCardYears as $cardYear)
@php $cardUrl = $documents->get($cardYear)?->url; @endphp
<article class="oy-card"><div class="oy-photo"><img src="{{ asset($monevArtwork) }}" alt="Ilustrasi laporan capaian output satuan kerja" loading="lazy"></div><div class="oy-caption"><h2>Capaian Output Satuan Kerja</h2><div class="oy-caption-row"><span class="oy-year">{{ $cardYear }}</span><p>Dokumen monitoring &amp; evaluasi</p><span class="oy-arrow" aria-hidden="true">→</span></div>@unless($cardUrl)<small class="oy-unavailable">Dokumen belum tersedia</small>@endunless</div>
@if($cardUrl)<a class="oy-card-link" href="{{ $cardUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Buka dokumen capaian output satuan kerja tahun {{ $cardYear }} di tab baru"></a>@endif
@can('manage-kinerja')<span class="oy-admin">Admin</span><button type="button" class="oy-plus" data-oy-open="oy-dialog-{{ $cardYear }}" aria-label="Atur dokumen tahun {{ $cardYear }}" aria-haspopup="dialog" aria-controls="oy-dialog-{{ $cardYear }}">{{ $cardUrl ? '✎ Edit Tautan' : '＋ Tambah Tautan' }}</button>@endcan
</article>
@endforeach
</div>
@can('manage-kinerja')
@foreach($outputCardYears as $cardYear)
@php $cardUrl = $documents->get($cardYear)?->url; $recover = $errors->any() && old('year_action') !== 'create' && (int) old('year') === $cardYear; @endphp
<dialog class="oy-dialog" id="oy-dialog-{{ $cardYear }}" aria-labelledby="oy-title-{{ $cardYear }}" @if($recover) data-oy-reopen @endif><header><h2 id="oy-title-{{ $cardYear }}">Atur Dokumen {{ $cardYear }}</h2><button type="button" data-oy-close aria-label="Tutup popup">×</button></header>
<form method="POST" action="{{ route('monev.documents.store', ['category' => $category]) }}">@csrf<input type="hidden" name="year" value="{{ $cardYear }}"><label for="oy-url-{{ $cardYear }}">Link Google Sheets</label><input id="oy-url-{{ $cardYear }}" type="url" name="url" maxlength="2048" value="{{ $recover ? old('url') : $cardUrl }}" placeholder="https://docs.google.com/spreadsheets/d/..."><small>Kosongkan untuk menonaktifkan dokumen tahun ini.</small><div class="oy-actions"><button type="submit">Simpan Link</button><button type="button" data-oy-close>Batal</button></div></form></dialog>
@endforeach
<dialog class="oy-dialog" id="oy-add-year-dialog" aria-labelledby="oy-add-title" @if($errors->any() && old('year_action') === 'create') data-oy-reopen @endif><header><h2 id="oy-add-title">Tambah Tahun</h2><button type="button" data-oy-close aria-label="Tutup popup">×</button></header><form method="POST" action="{{ route('monev.documents.store',['category'=>$category]) }}">@csrf<input type="hidden" name="year_action" value="create"><label for="oy-new-year">Tahun</label><input id="oy-new-year" name="year" type="number" min="2025" max="2100" required value="{{ old('year_action') === 'create' ? old('year') : '' }}"><label for="oy-new-url">Tautan Google Sheets (opsional)</label><input id="oy-new-url" name="url" type="url" maxlength="2048" value="{{ old('year_action') === 'create' ? old('url') : '' }}"><div class="oy-actions"><button type="submit">Simpan Tahun</button><button type="button" data-oy-close>Batal</button></div></form></dialog>
@endcan
<script src="{{ asset('js/sakira-output-year-cards.js') }}?v=20261030-floral-year-1" defer></script>
