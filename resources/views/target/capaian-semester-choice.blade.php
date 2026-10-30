<header class="sc-hero">
<div class="sc-hero-copy"><a class="sc-breadcrumb" href="{{ route('capaian.berkala') }}">Pengukuran Kinerja / Capaian Berkala</a><h1>Capaian Kinerja {{ $year }}</h1><p>Pemantauan capaian indikator per semester.</p>
<form action="{{ route('capaian.berkala') }}" class="sc-year-form"><label for="cd-year">Tahun</label><select id="cd-year" aria-label="Pilih tahun">@foreach(range(2025, max(2029, $year)) as $optionYear)<option value="{{ route('capaian.year', ['year' => $optionYear]) }}" @selected($optionYear === $year)>{{ $optionYear }}</option>@endforeach</select><button type="submit">Semua tahun</button></form>
</div><img class="sc-hero-art" src="{{ asset('images/sakira-semester-calendar.svg') }}" alt="" width="240" height="240">
</header>
