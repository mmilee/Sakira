<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SakiraKompetensiController extends Controller
{
    private const CATEGORY = 'kompetensi-asn';

    public function index(Request $request): View
    {
        $input = $request->validate(['year' => ['nullable', 'integer', 'between:2025,2100']]);
        $year = (int) ($input['year'] ?? 2025);
        $documents = DB::table('monev_documents')->where('category', self::CATEGORY)->get()->keyBy('year');
        $years = collect(range(2025, 2029))->merge($documents->keys())->push($year)->map(fn ($value) => (int) $value)->unique()->sort()->values();
        $url = $documents->get($year)?->url;
        $available = self::isSheetUrl($url);
        return view('monev.sakira-kompetensi-page', [
            'selectedYear' => $year, 'years' => $years, 'documents' => $documents,
            'documentAvailable' => $available,
            // The document may be opened by users; Google Sheets sharing permissions remain controlled by its owner.
            // Only the edit form and write routes are restricted to manage-kinerja admins.
            'kompetensiDocumentUrl' => $available ? $url : null,
        ]);
    }

    public function storeYear(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');
        $data = $this->validated($request, 'kompetensiYear');
        $year = (int) $data['year'];
        if ($year <= 2029 || DB::table('monev_documents')->where('category', self::CATEGORY)->where('year', $year)->exists()) {
            return back()->withInput($request->only('year', 'url'))->withErrors(['year' => 'Tahun ini sudah tersedia. Pilih tahunnya untuk mengatur tautan.'], 'kompetensiYear');
        }
        $inserted = DB::table('monev_documents')->insertOrIgnore([
            'category' => self::CATEGORY, 'year' => $year, 'url' => $data['url'] ?? null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        if (! $inserted) return back()->withInput($request->only('year', 'url'))->withErrors(['year' => 'Tahun ini sudah tersedia. Pilih tahunnya untuk mengatur tautan.'], 'kompetensiYear');
        return redirect()->route('monev.kompetensi-asn', ['year' => $year])->with('success', 'Tahun '.$year.' berhasil ditambahkan.');
    }

    public function storeDocument(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');
        $data = $this->validated($request, 'kompetensiDocument');
        DB::table('monev_documents')->upsert([
            ['category' => self::CATEGORY, 'year' => (int) $data['year'], 'url' => $data['url'] ?? null, 'created_at' => now(), 'updated_at' => now()],
        ], ['category', 'year'], ['url', 'updated_at']);
        return redirect()->route('monev.kompetensi-asn', ['year' => $data['year']])->with('success', 'Tautan kompetensi ASN tahun '.$data['year'].' disimpan.');
    }

    private function validated(Request $request, string $bag): array
    {
        return $request->validateWithBag($bag, [
            'year' => ['required', 'integer', 'between:2025,2100'],
            'url' => ['nullable', 'string', 'max:2048', 'url', function (string $attribute, mixed $value, Closure $fail): void {
                if (! self::isSheetUrl($value)) $fail('Gunakan tautan Google Sheets: https://docs.google.com/spreadsheets/d/...');
            }],
        ], [], ['year' => 'tahun', 'url' => 'tautan Google Sheets']);
    }

    private static function isSheetUrl(mixed $url): bool
    {
        if (! is_string($url) || $url === '' || strlen($url) > 2048) return false;
        $parts = parse_url($url);
        return is_array($parts) && ($parts['scheme'] ?? '') === 'https' && ($parts['host'] ?? '') === 'docs.google.com'
            && ! isset($parts['user']) && ! isset($parts['pass']) && ! isset($parts['port'])
            && (bool) preg_match('~\A/spreadsheets/d/[a-zA-Z0-9_-]+(?:/|\z)~', $parts['path'] ?? '');
    }
}
