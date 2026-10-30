<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate(['year' => ['nullable', 'integer', 'between:2025,2029']]);
        $selectedYear = (int) ($validated['year'] ?? 2025);
        $archives = [];
        for ($year = 2025; $year <= 2029; $year++) {
            $archives[$year] = [
                2 => ['label' => 'Semester II Tahun '.($year - 1), 'period_year' => $year - 1, 'url' => null],
                1 => ['label' => 'Semester I Tahun '.$year, 'period_year' => $year, 'url' => null],
            ];
        }
        foreach (DB::table('evaluation_documents')->get() as $document) {
            if (isset($archives[$document->evaluation_year][$document->semester])) {
                $archives[$document->evaluation_year][$document->semester] = [
                    'label' => 'Semester '.($document->semester === 1 ? 'I' : 'II').' Tahun '.$document->period_year,
                    'period_year' => $document->period_year,
                    'url' => $document->url,
                ];
            }
        }

        return view('evaluasi.index', [
            'archives' => $archives,
            'selectedYear' => $selectedYear,
            'semesters' => $archives[$selectedYear],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'evaluation_year' => ['required', 'integer', 'between:2025,2029'],
            'semester' => ['required', 'integer', 'in:1,2'],
            'period_year' => ['required', 'integer', 'between:2020,2100'],
            'url' => ['nullable', 'string', 'max:2048', 'url', function (string $attribute, mixed $value, \Closure $fail): void {
                $parts = parse_url($value);
                if (! $parts || ($parts['scheme'] ?? '') !== 'https' || ($parts['host'] ?? '') !== 'drive.google.com' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
                    $fail('Gunakan alamat Google Drive yang diawali https://drive.google.com/.');
                }
            }],
        ]);
        DB::table('evaluation_documents')->upsert([
            'evaluation_year' => $validated['evaluation_year'],
            'semester' => $validated['semester'],
            'period_year' => $validated['period_year'],
            'url' => $validated['url'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ], ['evaluation_year', 'semester'], ['period_year', 'url', 'updated_at']);

        return redirect()->route('evaluasi.index', ['year' => $validated['evaluation_year']])->with('evaluation_status', 'Evaluasi berhasil disimpan.');
    }
}
