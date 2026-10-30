@php $useOld = $report ? (string) old('report_id') === (string) $report->id : !old('report_id'); @endphp
<form @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot action="{{ route('pelaporan.laporan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($report)<input type="hidden" name="report_id" value="{{ $report->id }}">@endif
    <label for="lr-title-{{ $fieldKey }}">Judul dokumen<input id="lr-title-{{ $fieldKey }}" name="title" value="{{ $useOld ? old('title', $report->title ?? '') : ($report->title ?? '') }}" maxlength="120" required></label>
    <div class="lr-fields"><label for="lr-year-{{ $fieldKey }}">Tahun<input id="lr-year-{{ $fieldKey }}" type="number" name="year" min="2025" max="2099" value="{{ $useOld ? old('year', $report->year ?? 2026) : ($report->year ?? 2026) }}" required></label><label for="lr-period-{{ $fieldKey }}">Periode<input id="lr-period-{{ $fieldKey }}" name="period" value="{{ $useOld ? old('period', $report->period ?? '') : ($report->period ?? '') }}" placeholder="Semester I / Triwulan III / Tahunan" maxlength="60" required></label></div>
    <label for="lr-url-{{ $fieldKey }}">Alamat laporan (opsional)<input id="lr-url-{{ $fieldKey }}" type="url" name="url" value="{{ $useOld ? old('url', $report->url ?? '') : ($report->url ?? '') }}" maxlength="2048" placeholder="https://drive.google.com/…"></label>
    @php $publication = !empty($report->published_at) ? \Illuminate\Support\Carbon::parse($report->published_at, 'Asia/Makassar')->format('Y-m-d\TH:i') : ''; @endphp
    <label for="lr-published-{{ $fieldKey }}">Tanggal publikasi (opsional)<input id="lr-published-{{ $fieldKey }}" type="datetime-local" name="published_at" value="{{ $useOld ? old('published_at', $publication) : $publication }}"></label>
    <label for="lr-cover-{{ $fieldKey }}">{{ $report ? 'Ganti sampul (opsional)' : 'Sampul (opsional)' }}<input id="lr-cover-{{ $fieldKey }}" type="file" name="cover" accept="image/png,image/jpeg,image/webp"></label>
    <small>PNG, JPG, atau WebP · maksimal 5 MB. Isi alamat agar sampul bisa diklik.</small><button @cannot('manage-kinerja') hidden style="display:none!important" aria-hidden="true" @endcannot type="submit">Simpan dokumen</button>
</form>
