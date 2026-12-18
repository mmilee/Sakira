<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MonevController extends Controller
{
    private const TITLES = [
        'ikk-tim-kerja' => 'Monev IKK Tim Kerja',
        'output-tim-kerja' => 'Monev Capaian Output Tim Kerja',
        'kompetensi-asn' => 'Monev Kompetensi ASN',
        'output-satuan-kerja' => 'Monev Capaian Output Satuan Kerja',
        'ikk-satuan-kerja' => 'Monev IKK Satuan Kerja',
    ];

    public function index(Request $request, string$category): View
    {
        abort_unless(isset(self::TITLES[$category]), 404);

        $yearRule = in_array($category, ['kompetensi-asn', 'ikk-tim-kerja', 'output-satuan-kerja', 'output-tim-kerja'], true) ? 'between:2025,2100' : 'between:2025,2029';
        $validated =$request->validate([
            'year' => ['nullable', 'integer', $yearRule],
            'month' => ['nullable', 'integer', 'between:1,12'],
        ]);
        $selectedYear = (int) ($validated['year'] ?? ($category === 'kompetensi-asn' ? 2025 : 2026));$monthly = null;
        if ($category === 'ikk-tim-kerja') {$sync = app(\App\Services\SakiraMonthlySync::class);
            $monthly =$sync->report($selectedYear, (int) ($validated['month'] ?? now()->month));
            if (!isset($validated['month'])) {
                $latest =$monthly['series']->where('status', 'ready')->max('month');
                if ($latest) $monthly =$sync->report($selectedYear, (int)$latest);
            }
        }

        $periodicYears = collect();
        if ($category === 'ikk-satuan-kerja') {$periodicYears = collect([2025, 2026]);
            foreach (['periodic_sheet_items', 'periodic_chart_sources'] as $table) {
                if (\Illuminate\Support\Facades\Schema::hasTable($table)) {$periodicYears = $periodicYears->merge(DB::table($table)->distinct()->pluck('year'));
                }
            }
            $periodicYears =$periodicYears->map(fn ($year) => (int)$year)->unique()->sortDesc()->values();
        }

        return view('monev.index', [
            'monevTitle' => self::TITLES[$category],
            'category' => $category,
            'selectedYear' => $selectedYear,
            'monthly' => $monthly,
            'ikkYears' => collect(range(2025, 2029))->merge(DB::table('monev_documents')->where('category', 'ikk-tim-kerja')->pluck('year'))->map(fn ($value) => (int)$value)->unique()->sort()->values(),
            'outputYears' => collect(range(2025, 2029))->merge(DB::table('monev_documents')->where('category', 'output-tim-kerja')->pluck('year'))->map(fn ($value) => (int)$value)->unique()->sort()->values(),
            'periodicYears' => $periodicYears,
            'documents' => DB::table('monev_documents')->where('category', $category)->get()->keyBy('year'),
            'years' => $category === 'kompetensi-asn' ? collect([2025, $selectedYear])->merge(DB::table('monev_documents')->where('category',$category)->pluck('year'))->map(fn ($year) => (int)$year)->unique()->sort()->values()->all() : [2026, 2025, 2027, 2028, 2029],
        ]);
    }

    public function storeIkkYear(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');
        $validated =$request->validate(['year' => ['required', 'integer', 'between:2025,2100']], [], ['year' => 'tahun']);
        $year = (int)$validated['year'];
        if (($year >= 2025 && $year <= 2029) || DB::table('monev_documents')->where('category', 'ikk-tim-kerja')->where('year', $year)->exists()) {
            return redirect()->route('monev.ikk-tim-kerja')->withErrors(['year' => 'Tahun ini sudah tersedia. Silakan pilih kartu tahunnya.']);
        }
        DB::table('monev_documents')->insertOrIgnore([
            'category' => 'ikk-tim-kerja', 'year' => $year, 'url' => null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        if ($request->input('return_to') === 'verifikasi') {
            return redirect()->route('monev.ikk-verval.index', ['year' => $year])->with('success', 'Tahun '.$year.' berhasil ditambahkan.');
        }
        return redirect()->route('monev.ikk-tim-kerja')->with('success', 'Tahun '.$year.' berhasil ditambahkan.');
    }

    /**
     * Menyimpan tahun baru khusus untuk Monev Output Tim Kerja.
     */
    public function storeOutputYear(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');
        $validated =$request->validate(['year' => ['required', 'integer', 'between:2025,2100']], [], ['year' => 'tahun']);
        $year = (int)$validated['year'];

        if (($year >= 2025 && $year <= 2029) || DB::table('monev_documents')->where('category', 'output-tim-kerja')->where('year',$year)->exists()) {
            return redirect()->route('monev.output-tim-kerja')->withErrors(['year' => 'Tahun ini sudah tersedia. Silakan pilih kartu tahunnya.']);
        }

        DB::table('monev_documents')->insertOrIgnore([
            'category' => 'output-tim-kerja',
            'year' => $year,
            'url' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('monev.output-tim-kerja', ['year' => $year])->with('success', 'Tahun '.$year.' berhasil ditambahkan.');
    }

    public function store(Request $request, string$category): RedirectResponse
    {
        abort_unless(isset(self::TITLES[$category]), 404);
        Gate::authorize('manage-kinerja');
        $validated =$request->validate([
            'year' => ['required', 'integer', in_array($category, ['kompetensi-asn','output-satuan-kerja', 'output-tim-kerja'], true) ? 'between:2025,2100' : 'between:2025,2029'], 'url' => ['nullable', 'string', 'max:2048', 'url', function (string$attribute, mixed $value, Closure$fail): void {
                $parts = parse_url($value);
                if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || ($parts['host'] ?? '') !== 'docs.google.com'
                    || ! str_starts_with($parts['path'] ?? '', '/spreadsheets/d/') || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {$fail('Gunakan tautan Google Sheets: https://docs.google.com/spreadsheets/d/...');
                }
            }],
        ]);

        if (in_array($category, ['kompetensi-asn','output-satuan-kerja', 'output-tim-kerja'], true) &&$request->input('year_action') === 'create' &&
            ((int) $validated['year'] === 2025 || ($category === 'output-satuan-kerja' && (int)$validated['year'] <= 2029) || DB::table('monev_documents')->where('category', $category)->where('year',$validated['year'])->exists())) {
            return back()->withInput()->withErrors(['year' => 'Tahun ini sudah ada. Pilih tahun tersebut untuk mengubah dokumennya.']);
        }

        DB::table('monev_documents')->upsert([
            ['category' => $category, 'year' => (int) $validated['year'], 'url' =>$validated['url'] ?? null,
                'created_at' => now(), 'updated_at' => now()],
        ], ['category', 'year'], ['url', 'updated_at']);

        return redirect()->route('monev.'.$category, ['year' => $validated['year']])
            ->with('success', 'Sumber Monev berhasil disimpan.');
    }
}
