<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function index(Request $request): View
    {
        $archives = $this->archives();
        $validated = $request->validate(['year' => ['nullable', 'integer', Rule::in(array_keys($archives))]]);
        $selectedYear = (int) ($validated['year'] ?? 2025);

        return view('evaluasi.index', [
            'archives' => $archives,
            'selectedYear' => $selectedYear,
            'semesters' => $archives[$selectedYear],
            'nextEvaluationYear' => min(2100, max(array_keys($archives)) + 1),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');
        $validated = $request->validate([
            'evaluation_year' => ['required', 'integer', Rule::in(array_keys($this->archives()))],
            'semester' => ['required', 'integer', 'in:1,2'],
            'period_year' => ['required', 'integer', 'between:2020,2100'],
            'document_url' => ['nullable', 'string', 'max:2048', 'url', 'regex:/^https:\/\/(docs|drive)\.google\.com\//i'],
            'recommendation_url' => ['nullable', 'string', 'max:2048', 'url', 'regex:/^https:\/\/(docs|drive)\.google\.com\//i'],
        ], [
            'document_url.regex' => 'Gunakan tautan Google Sheets atau Google Drive yang diawali https://docs.google.com/ atau https://drive.google.com/.',
            'recommendation_url.regex' => 'Gunakan tautan Google Sheets atau Google Drive yang diawali https://docs.google.com/ atau https://drive.google.com/.',
        ]);

        $key = ['evaluation_year' => $validated['evaluation_year'], 'semester' => $validated['semester']];
        $values = [
            'period_year' => $validated['period_year'],
            'document_url' => $validated['document_url'] ?? null,
            'recommendation_url' => $validated['recommendation_url'] ?? null,
            'updated_at' => now(),
        ];
        if (DB::table('evaluation_documents')->where($key)->exists()) {
            DB::table('evaluation_documents')->where($key)->update($values);
        } else {
            DB::table('evaluation_documents')->insert($key + $values + ['created_at' => now()]);
        }

        return redirect()->route('evaluasi.index', ['year' => $validated['evaluation_year']])
            ->with('evaluation_status', 'Tautan semester berhasil disimpan.');
    }

    public function storeYear(Request $request): RedirectResponse
    {
        Gate::authorize('manage-kinerja');
        $validated = $request->validate([
            'evaluation_year' => ['required', 'integer', 'between:2025,2100'],
        ], [
            'evaluation_year.required' => 'Isi tahun evaluasi yang ingin ditambahkan.',
            'evaluation_year.integer' => 'Tahun evaluasi harus berupa angka bulat.',
            'evaluation_year.between' => 'Tahun evaluasi harus berada antara 2025 dan 2100.',
        ]);
        $year = (int) $validated['evaluation_year'];
        $alreadyAvailable = array_key_exists($year, $this->archives());
        if (!$alreadyAvailable) {
            DB::transaction(function () use ($year): void {
                $now = now();
                DB::table('evaluation_documents')->insertOrIgnore([
                    ['evaluation_year' => $year, 'semester' => 2, 'period_year' => $year - 1,
                        'url' => null, 'document_url' => null, 'recommendation_url' => null, 'created_at' => $now, 'updated_at' => $now],
                    ['evaluation_year' => $year, 'semester' => 1, 'period_year' => $year,
                        'url' => null, 'document_url' => null, 'recommendation_url' => null, 'created_at' => $now, 'updated_at' => $now],
                ]);
            });
        }
        return redirect()->to(route('evaluasi.index', ['year' => $year]).'#sakip')
            ->with('evaluation_status', $alreadyAvailable ? "Tahun $year sudah tersedia." : "Tahun $year berhasil ditambahkan.");
    }

    /**
     * Tahun periode sebuah semester pada evaluasi tahun $year.
     * Semester II dievaluasi pada tahun berikutnya, jadi periodenya $year - 1;
     * Semester I periodenya $year. Data lama yang tersimpan "Semester II = tahun
     * evaluasi" (akibat penyimpanan awal) dikoreksi otomatis ke $year - 1.
     */
    private function periodYear(int $year, int $semester, mixed $stored): int
    {
        $default = $semester === 2 ? $year - 1 : $year;
        $stored = (int) $stored;
        if ($stored === 0 || ($semester === 2 && $stored === $year)) {
            return $default;
        }

        return $stored;
    }

    private function archives(): array
    {
        $documents = DB::table('evaluation_documents')->whereBetween('evaluation_year', [2025, 2100])->get();
        $years = array_unique(array_merge(range(2025, 2029), $documents->pluck('evaluation_year')->map(fn ($year) => (int) $year)->all()));
        sort($years, SORT_NUMERIC);
        $archives = [];
        foreach ($years as $year) {
            $archives[$year] = [
                2 => ['label' => 'Semester II Tahun '.$this->periodYear($year, 2, null), 'period_year' => $this->periodYear($year, 2, null), 'document_url' => null, 'recommendation_url' => null],
                1 => ['label' => 'Semester I Tahun '.$this->periodYear($year, 1, null), 'period_year' => $this->periodYear($year, 1, null), 'document_url' => null, 'recommendation_url' => null],
            ];
        }
        foreach ($documents as $document) {
            $year = (int) $document->evaluation_year;
            $semester = (int) $document->semester;
            if (isset($archives[$year][$semester])) {
                $period = $this->periodYear($year, $semester, $document->period_year ?? null);
                $archives[$year][$semester] = [
                    'label' => 'Semester '.($semester === 1 ? 'I' : 'II').' Tahun '.$period,
                    'period_year' => $period,
                    'document_url' => $document->document_url ?: ($document->url ?? null),
                    'recommendation_url' => $document->recommendation_url ?? null,
                ];
            }
        }
        return $archives;
    }
}
