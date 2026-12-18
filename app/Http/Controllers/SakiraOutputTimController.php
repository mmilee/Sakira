<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SakiraOutputTimController extends Controller
{
    private const CATEGORY = 'output-tim-kerja';

    public function index(Request $request): View
    {
        $validated = $request->validate(['year' => ['nullable', 'integer', 'between:2025,2100']]);
        $year = (int) ($validated['year'] ?? 2026);
        $documents = DB::table('monev_documents')->where('category', self::CATEGORY)->get()->keyBy('year');
        $years = collect(range(2025, 2029))->merge($documents->keys())->push($year)
            ->map(fn ($value) => (int) $value)->unique()->sort()->values();

        return view('monev.index', [
            'monevTitle' => 'Monev Capaian Output Tim Kerja', 
            'category' => self::CATEGORY,
            'selectedYear' => $year, 
            'documents' => $documents, 
            'years' => $years,
            'outputDocumentUrl' => self::isSheetUrl($documents->get($year)?->url) ? $documents->get($year)->url : null,
        ]);
    }

    public function storeYear(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');
        
        $data = $request->validateWithBag('outputYear', [
            'year' => ['required', 'integer', 'between:2025,2100']
        ], [], ['year' => 'tahun']);

        $year = (int) $data['year'];

        if ($year <= 2029 || DB::table('monev_documents')->where('category', self::CATEGORY)->where('year', $year)->exists()) {
            return back()->withInput($request->only('year'))->withErrors(['year' => 'Tahun ini sudah tersedia. Pilih tahunnya untuk mengatur tautan.'], 'outputYear');
        }

        $inserted = DB::table('monev_documents')->insertOrIgnore([
            'category' => self::CATEGORY, 
            'year' => $year, 
            'url' => null, 
            'created_at' => now(), 
            'updated_at' => now(),
        ]);

        if (! $inserted) {
            return back()->withInput($request->only('year'))->withErrors(['year' => 'Tahun ini sudah tersedia. Pilih tahunnya untuk mengatur tautan.'], 'outputYear');
        }

        return redirect()->route('monev.output-tim-kerja', ['year' => $year])
            ->with('success', 'Tahun '.$year.' ditambahkan. Anda dapat mengatur tautannya sekarang.');
    }

    public function storeDocument(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');

        $data = $request->validateWithBag('outputDocument', [
            'year' => ['required', 'integer', 'between:2025,2100'],
            'url' => ['nullable', 'string', 'max:2048', 'url', function (string $attribute, mixed $value, Closure $fail): void {
                if (! self::isSheetUrl($value)) {
                    $fail('Gunakan tautan Google Sheets: https://docs.google.com/spreadsheets/d/...');
                }
            }],
        ], [], ['year' => 'tahun', 'url' => 'tautan Google Sheets']);

        DB::table('monev_documents')->upsert([
            [
                'category' => self::CATEGORY, 
                'year' => (int) $data['year'], 
                'url' => $data['url'] ?? null, 
                'created_at' => now(), 
                'updated_at' => now()
            ],
        ], ['category', 'year'], ['url', 'updated_at']);

        return redirect()->route('monev.output-tim-kerja', ['year' => $data['year']])
            ->with('success', 'Tautan output tim kerja tahun '.$data['year'].' disimpan.');
    }

    private static function isSheetUrl(mixed $url): bool
    {
        if (! is_string($url) || $url === '' || strlen($url) > 2048) return false;
        $parts = parse_url($url);
        return is_array($parts) 
            && ($parts['scheme'] ?? '') === 'https' 
            && ($parts['host'] ?? '') === 'docs.google.com'
            && ! isset($parts['user']) 
            && ! isset($parts['pass']) 
            && ! isset($parts['port'])
            && (bool) preg_match('~\A/spreadsheets/d/[a-zA-Z0-9_-]+(?:/|\z)~', $parts['path'] ?? '');
    }
}