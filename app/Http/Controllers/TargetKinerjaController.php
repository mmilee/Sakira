<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\TargetKinerja;



class TargetKinerjaController extends Controller
{


    /*
    |--------------------------------------------------------------------------
    | TARGET 2026
    |--------------------------------------------------------------------------
    */

    public function index2026()
    {


        $data = TargetKinerja::where(
            'tahun',
            '2026'
        )
        ->with('indikator')
        ->get();



        return view(
            'target.target2026',
            compact('data')
        );


    }





    /*
    |--------------------------------------------------------------------------
    | TARGET 2025
    |--------------------------------------------------------------------------
    */


    public function index2025()
    {


        $data = TargetKinerja::where(
            'tahun',
            '2025'
        )
        ->with('indikator')
        ->get();



        return view(
            'target.target2025',
            compact('data')
        );


    }






    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */


    public function store(Request $request)
    {


        $request->validate([

            'indikator_id'=>'required',

            'tahun'=>'required',

            'target'=>'required',

            'satuan'=>'required',

            'status'=>'required'


        ]);




        TargetKinerja::create([


            'indikator_id'=>$request->indikator_id,

            'tahun'=>$request->tahun,

            'target'=>$request->target,

            'satuan'=>$request->satuan,

            'status'=>$request->status


        ]);





        return back()->with(
            'success',
            'Target berhasil ditambahkan'
        );


    }






    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */


    public function edit($id)
    {


        $data = TargetKinerja::findOrFail($id);



        return view(
            'target.edit',
            compact('data')
        );


    }







    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */


    public function update(
        Request $request,
        $id
    )
    {


        $data = TargetKinerja::findOrFail($id);



        $data->update([


            'indikator_id'=>$request->indikator_id,

            'target'=>$request->target,

            'satuan'=>$request->satuan,

            'status'=>$request->status


        ]);





        return redirect()
        ->route(
            'target2025'
        )
        ->with(
            'success',
            'Data berhasil diperbarui'
        );


    }







    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */


    public function destroy($id)
    {


        TargetKinerja::findOrFail($id)
        ->delete();



        return back()
        ->with(
            'success',
            'Data berhasil dihapus'
        );


    }




    public function planningIndex(): \Illuminate\View\View
    {
        $planningYears = \Illuminate\Support\Facades\DB::table('planning_sheet_links')
            ->orderByDesc('year')
            ->get();

        return view('perencanaan-kinerja.index', compact('planningYears'));
    }

    public function savePlanningLinks(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2020,2100'],
            'satker_url' => ['nullable', 'string', 'max:2048', 'url', 'regex:~\Ahttps://docs\.google\.com/spreadsheets/d/[A-Za-z0-9_-]+(?:/[^\s]*)?\z~'],
            'individu_url' => ['nullable', 'string', 'max:2048', 'url', 'regex:~\Ahttps://docs\.google\.com/spreadsheets/d/[A-Za-z0-9_-]+(?:/[^\s]*)?\z~'],
        ], [
            'year.between' => 'Tahun harus berada antara 2020 dan 2100.',
            'satker_url.regex' => 'Gunakan tautan Google Sheets yang dimulai dengan https://docs.google.com/spreadsheets/d/.',
            'individu_url.regex' => 'Gunakan tautan Google Sheets yang dimulai dengan https://docs.google.com/spreadsheets/d/.',
        ]);

        \Illuminate\Support\Facades\DB::table('planning_sheet_links')->upsert([
            [
                'year' => (int) $validated['year'],
                'satker_url' => $validated['satker_url'] ?? null,
                'individu_url' => $validated['individu_url'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['year'], ['satker_url', 'individu_url', 'updated_at']);

        return redirect()->route('perencanaan.index')
            ->with('success', 'Tautan tahun '.$validated['year'].' berhasil disimpan.');
    }

    public function documentIndex(): \Illuminate\View\View
    {
        $documents = \Illuminate\Support\Facades\DB::table('planning_documents')->orderBy('id')->get();

        return view('perencanaan-kinerja.dokumen', compact('documents'));
    }

    public function saveDocument(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:planning_documents,id'],
            'title' => ['required', 'string', 'max:255'],
            'publication_date' => ['nullable', 'date_format:Y-m-d'],
            'publication_time' => ['nullable', 'date_format:H:i'],
            'pdf_url' => ['required', 'string', 'max:2048', 'url', 'regex:~\Ahttps://~'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'pdf_url.regex' => 'Tautan dokumen harus dimulai dengan https://.',
            'cover.max' => 'Ukuran sampul maksimal 2 MB.',
        ]);

        $coverPath = null;
        try {
            if ($request->hasFile('cover')) {
                $coverPath = $request->file('cover')->store('document-covers', 'public');
                if (! $coverPath) {
                    throw new \RuntimeException('Gagal menyimpan sampul.');
                }
            }

            \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $coverPath): void {
                $existing = ! empty($validated['id'])
                    ? \Illuminate\Support\Facades\DB::table('planning_documents')->where('id', $validated['id'])->first()
                    : null;

                // Kolom period tetap diisi otomatis untuk menjaga kompatibilitas database lama.
                // Tahun diambil dari judul; jika judul tidak memuat tahun, gunakan nilai lama/current year.
                preg_match('/\b(?:19|20)\d{2}\b/', $validated['title'], $yearMatch);
                $period = $yearMatch[0] ?? ($existing->period ?? (string) now()->year);

                $data = [
                    'title' => $validated['title'],
                    'period' => $period,
                    'published_at' => empty($validated['publication_date']) ? null : \Carbon\CarbonImmutable::createFromFormat('!Y-m-d H:i', $validated['publication_date'].' '.($validated['publication_time'] ?? '00:00'), 'Asia/Makassar')->format('Y-m-d H:i:s'),
                    'pdf_url' => $validated['pdf_url'],
                    'updated_at' => now(),
                ];

                // Tautan sampul lama tetap dipertahankan; unggahan baru menggantikannya.
                if ($coverPath !== null) {
                    $data['cover_path'] = $coverPath;
                    $data['cover_url'] = null;
                } elseif (! $existing) {
                    $data['cover_url'] = null;
                }

                if (! empty($validated['id'])) {
                    \Illuminate\Support\Facades\DB::table('planning_documents')->where('id', $validated['id'])->update($data);
                } else {
                    $data['created_at'] = now();
                    \Illuminate\Support\Facades\DB::table('planning_documents')->insert($data);
                }
            });
        } catch (\Throwable $exception) {
            if ($coverPath) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($coverPath);
            }
            throw $exception;
        }

        return redirect()->route('dokumen.index')->with('success', 'Dokumen berhasil disimpan.');
    }

    public function destroyPlanningDocument(int $id): \Illuminate\Http\RedirectResponse
    {
        $document = \Illuminate\Support\Facades\DB::table('planning_documents')
            ->where('id', $id)
            ->first();

        if (! $document) {
            return redirect()->route('dokumen.index')
                ->with('error', 'Buku yang ingin dihapus tidak ditemukan.');
        }

        \Illuminate\Support\Facades\DB::table('planning_documents')
            ->where('id', $id)
            ->delete();

        if (! empty($document->cover_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($document->cover_path);
        }

        return redirect()->route('dokumen.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    public function measurementIndex(Request $request): \Illuminate\View\View
    {
        // The measurement menu opens the existing performance overview directly.
        return $this->periodicOverview();
    }

    public function saveMeasurement(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'target_id' => ['required', 'integer', 'exists:target_kinerjas,id'],
            'realisasi' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);
        $year = \Illuminate\Support\Facades\DB::transaction(function () use ($validated): int {
            $target = TargetKinerja::query()->lockForUpdate()->findOrFail($validated['target_id']);
            if (! is_numeric($target->target) || (float) $target->target <= 0) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'realisasi' => 'Target harus berupa angka lebih dari nol sebelum realisasi dapat disimpan.',
                ]);
            }
            $percentage = round((float) $validated['realisasi'] / (float) $target->target * 100, 2);
            if (! is_finite($percentage) || $percentage > 9999999999.99) {
                throw \Illuminate\Validation\ValidationException::withMessages(['realisasi' => 'Hasil capaian terlalu besar. Periksa target dan realisasi.']);
            }
            $achievement = \App\Models\CapaianKinerja::query()->where('target_id', $target->id)
                ->where('periode', 'Tahunan')->orderByDesc('id')->first();
            $data = [
                'target_id' => $target->id,
                'realisasi' => $validated['realisasi'],
                'persentase' => $percentage,
                'periode' => 'Tahunan',
                'status' => 'Aktif',
            ];
            if ($achievement) {
                $achievement->update($data);
            } else {
                \App\Models\CapaianKinerja::create($data);
            }

            return (int) $target->tahun;
        });

        return redirect()->route('pengukuran.index', ['year' => $year])->with('success', 'Realisasi tahunan berhasil disimpan.');
    }
    public function reportingIndex(Request $request): \Illuminate\View\View
    {
        $validated = $request->validate(['year' => ['nullable', 'integer', 'between:2020,2100']]);
        $years = TargetKinerja::query()->select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        $year = (int) ($validated['year'] ?? $years->first() ?? date('Y'));
        $targets = TargetKinerja::with(['indikator', 'capaian' => function ($query): void {
            $query->where('periode', 'Tahunan')->orderByDesc('id');
        }])->where('tahun', $year)->orderBy('id')->get();

        return view('target.pelaporan', compact('years', 'year', 'targets'));
    }
    public function periodicOverview(): \Illuminate\View\View
    {
        $periodicYears = \Illuminate\Support\Facades\DB::table('periodic_sheet_items')->distinct()->pluck('year')
            ->merge([2025, 2026])->unique()->sortDesc()->values();

        if (\Illuminate\Support\Facades\Schema::hasTable('periodic_chart_sources')) {
            $periodicYears = $periodicYears->merge(\Illuminate\Support\Facades\DB::table('periodic_chart_sources')->pluck('year'))->unique()->sortDesc()->values();
        }

        return view('target.capaian-berkala', compact('periodicYears'));
    }

    public function periodicYear(Request $request, int $year): \Illuminate\View\View
    {
        abort_unless($year >= 2020 && $year <= 2100, 404);
        $validated = $request->validate(['semester' => ['nullable', 'integer', 'in:1,2']]);
        $semester = isset($validated['semester']) ? (int) $validated['semester'] : null;
        if ($semester) $request->session()->put('sakira.view_period', ['year'=>$year, 'semester'=>$semester]);
        $items = $semester ? \Illuminate\Support\Facades\DB::table('periodic_sheet_items')
            ->where('year', $year)->where('semester', $semester)->orderBy('sort_order')->orderBy('id')->get() : collect();

        $source = $semester && \Illuminate\Support\Facades\Schema::hasTable('periodic_chart_sources')
            ? \Illuminate\Support\Facades\DB::table('periodic_chart_sources')->where('year', $year)->where('semester', $semester)->first()
            : null;
        $initialChart = $source ? $this->periodicFallback($source, 'Mencoba membaca pembaruan Google Sheets…') : null;
        $cellMappings = $semester && \Illuminate\Support\Facades\Schema::hasTable('capaian_cell_mappings')
            ? app(\App\Services\SakiraCapaianCellMapper::class)->mapping($year, $semester)
            : ['entry' => [], 'ports' => [], 'management' => []];

        return view('target.capaian-semester', compact('year', 'semester', 'items', 'source', 'initialChart', 'cellMappings'));
    }

    public function savePeriodicItem(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:periodic_sheet_items,id'],
            'year' => ['required', 'integer', 'between:2020,2100'],
            'semester' => ['required', 'integer', 'in:1,2'],
            'title' => ['required', 'string', 'max:255'],
            'section' => ['required', 'string', 'max:255'],
            'kind' => ['required', 'in:graph,indicator'],
            'sheet_url' => ['nullable', 'string', 'max:2048', 'url', 'regex:~\Ahttps://docs\.google\.com/spreadsheets/d/[A-Za-z0-9_-]+(?:/[^\s]*)?\z~'],
            'sort_order' => ['required', 'integer', 'between:0,999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $storedImage = null;
        try {
            if ($request->hasFile('image')) {
                $storedImage = $request->file('image')->store('periodic-charts', 'public');
                if (! $storedImage) {
                    throw new \RuntimeException('Gagal menyimpan gambar grafik.');
                }
            }
            $data = array_intersect_key($validated, array_flip(['year', 'semester', 'title', 'section', 'kind', 'sheet_url', 'sort_order']));
            $data['sheet_url'] = $validated['sheet_url'] ?? null;
            $data['updated_at'] = now();
            if ($storedImage !== null) {
                $data['image_path'] = 'storage/'.$storedImage;
            }
            if (! empty($validated['id'])) {
                \Illuminate\Support\Facades\DB::table('periodic_sheet_items')->where('id', $validated['id'])->update($data);
            } else {
                $data['created_at'] = now();
                \Illuminate\Support\Facades\DB::table('periodic_sheet_items')->insert($data);
            }
        } catch (\Throwable $exception) {
            if ($storedImage) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($storedImage);
            }
            throw $exception;
        }

        return redirect()->route('capaian.year', ['year' => $validated['year'], 'semester' => $validated['semester']])
            ->with('success', 'Gambar dan tautan capaian berhasil disimpan.');
    }
    public function savePeriodicSource(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2020,2100'],
            'semester' => ['required', 'integer', 'in:1,2'],
            'sheet_url' => ['required', 'string', 'max:2048', 'url', 'regex:~\Ahttps://docs\.google\.com/spreadsheets/d/[A-Za-z0-9_-]+(?:/[^\s]*)?\z~'],
            'sheet_name' => ['required', 'string', 'max:100'],
        ]);
        if (! \Illuminate\Support\Facades\Schema::hasTable('periodic_chart_sources')) {
            return back()->withErrors(['sheet_url' => 'Impor sakira-grafik-dinamis.sql terlebih dahulu.'])->withInput();
        }
        preg_match('~/spreadsheets/d/([A-Za-z0-9_-]+)~', $validated['sheet_url'], $matches);
        if (strlen($matches[1]) > 100) {
            throw \Illuminate\Validation\ValidationException::withMessages(['sheet_url' => 'ID Google Sheets tidak sesuai.']);
        }
        $query = \Illuminate\Support\Facades\DB::table('periodic_chart_sources');
        $existing = (clone $query)->where('year', $validated['year'])->where('semester', $validated['semester'])->first();
        $data = ['year' => $validated['year'], 'semester' => $validated['semester'],
            'spreadsheet_id' => $matches[1], 'sheet_name' => $validated['sheet_name'], 'updated_at' => now()];
        if ($existing) {
            if ($existing->spreadsheet_id !== $matches[1] || $existing->sheet_name !== $validated['sheet_name']) {
                $data['live_json'] = null;
                $data['fetched_at'] = null;
                $data['snapshot_json'] = null;
                $data['snapshot_label'] = null;
            }
            $query->where('id', $existing->id)->update($data);
        } else {
            $data['created_at'] = now();
            $query->insert($data);
        }

        return redirect()->route('capaian.year', ['year' => $validated['year'], 'semester' => $validated['semester']])
            ->with('success', 'Sumber grafik disimpan. Grafik akan mencoba membaca data terbaru.');
    }

    public function saveCellMappings(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2020,2100'],
            'semester' => ['required', 'integer', 'in:1,2'],
            'mapping' => ['required', 'array'],
            'mapping.entry' => ['present', 'array', 'max:100'],
            'mapping.ports' => ['present', 'array', 'max:50'],
            'mapping.management' => ['present', 'array', 'max:100'],
            'mapping.*.*.name_cell' => ['required', 'string', 'max:12', 'regex:/\\A[A-Za-z]{1,3}[1-9][0-9]{0,6}\\z/'],
            'mapping.*.*.target_cell' => ['required', 'string', 'max:12', 'regex:/\\A[A-Za-z]{1,3}[1-9][0-9]{0,6}\\z/'],
            'mapping.*.*.actual_cell' => ['required', 'string', 'max:12', 'regex:/\\A[A-Za-z]{1,3}[1-9][0-9]{0,6}\\z/'],
            'mapping.*.*.achievement_cell' => ['required', 'string', 'max:12', 'regex:/\\A[A-Za-z]{1,3}[1-9][0-9]{0,6}\\z/'],
        ]);
        if (!\Illuminate\Support\Facades\Schema::hasTable('capaian_cell_mappings')) {
            return response()->json(['message' => 'Tabel pemetaan belum tersedia. Jalankan php artisan migrate.'], 422);
        }
        app(\App\Services\SakiraCapaianCellMapper::class)->save((int)$validated['year'], (int)$validated['semester'], $validated['mapping']);
        return response()->json(['message' => 'Pemetaan sel berhasil disimpan.']);
    }

    public function periodicChartData(Request $request, int $year): \Illuminate\Http\JsonResponse
    {
        abort_unless($year >= 2020 && $year <= 2100, 404);
        $validated = $request->validate(['semester' => ['required', 'integer', 'in:1,2']]);
        if (! \Illuminate\Support\Facades\Schema::hasTable('periodic_chart_sources')) {
            return response()->json(['message' => 'Impor sakira-grafik-dinamis.sql terlebih dahulu.'], 422);
        }
        $source = \Illuminate\Support\Facades\DB::table('periodic_chart_sources')->where('year', $year)->where('semester', $validated['semester'])->first();
        if (! $source) {
            return response()->json(['message' => 'Sumber Google Sheets untuk semester ini belum diatur.'], 422);
        }
        try {
            $cellTable = app(\App\Services\SakiraCapaianCellMapper::class)->read($year, (int)$validated['semester'], $source->spreadsheet_id, $source->sheet_name);
            if ($cellTable !== null) {
                return response()->json(['table'=>$cellTable,'origin'=>'live','updatedAt'=>now()->toIso8601String(),'message'=>'Data dibaca berdasarkan referensi sel Google Sheets.'])->header('Cache-Control','no-store');
            }
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json(['table'=>null,'origin'=>'error','message'=>'Pembacaan referensi sel gagal: '.$exception->getMessage()])->header('Cache-Control','no-store');
        }

        if ($year === 2026 && (int)$validated['semester'] === 2 && $source->spreadsheet_id === '1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB' && $source->sheet_name === 'Data Grafik') {
            try {
                $table = \Illuminate\Support\Facades\Cache::remember('sakira-nv9-period-v2-'.$source->id, 60, fn () => app(\App\Services\SakiraNv9Period::class)->read($source->spreadsheet_id));
                return response()->json(['table'=>$table,'origin'=>'live','updatedAt'=>now()->toIso8601String(),'message'=>'Data dari file NV9.'])->header('Cache-Control','no-store');
            } catch (\Throwable $e) {
                report($e);
                return response()->json(['table'=>null,'origin'=>'error','message'=>'Data NV9 belum terbaca: '.$e->getMessage()])->header('Cache-Control','no-store');
            }
        }
        $cacheKey = 'periodic-chart-v2-'.$source->id.'-'.hash('sha256', $source->spreadsheet_id.'|'.$source->sheet_name);
        $payload = \Illuminate\Support\Facades\Cache::remember($cacheKey, 60, function () use ($source): array {
            $stage = 'CONNECTION';
            try {
                $response = \Illuminate\Support\Facades\Http::connectTimeout(5)->timeout(12)
                    ->withOptions(['allow_redirects' => false])
                    ->get('https://docs.google.com/spreadsheets/d/'.$source->spreadsheet_id.'/gviz/tq', [
                        'sheet' => $source->sheet_name, 'range' => 'B1:L11', 'headers' => 0, 'tqx' => 'out:json',
                    ]);
                if (! $response->successful()) {
                    $stage = 'HTTP_'.$response->status();
                    throw new \RuntimeException('Sumber tidak dapat dibaca.');
                }
                $stage = 'RESPONSE_FORMAT';
                $body = $response->body();
                if (strlen($body) > 1048576 || ! preg_match('~google\.visualization\.Query\.setResponse\((\{.*\})\);?\s*$~s', $body, $matches)) {
                    throw new \RuntimeException('Respons Google tidak sesuai.');
                }
                $decoded = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
                $stage = 'GOOGLE_QUERY';
                if (($decoded['status'] ?? '') !== 'ok') {
                    throw new \RuntimeException('Google belum mengizinkan pembacaan data.');
                }
                $table = $decoded['table'] ?? [];
                $stage = 'STRUCTURE';
                $this->validatePeriodicTable($table);
                $stage = 'SAVE';
                $fetchedAt = now();
                \Illuminate\Support\Facades\DB::table('periodic_chart_sources')->where('id', $source->id)
                    ->where('spreadsheet_id', $source->spreadsheet_id)->where('sheet_name', $source->sheet_name)
                    ->update(['live_json' => json_encode($table, JSON_THROW_ON_ERROR), 'fetched_at' => $fetchedAt, 'updated_at' => $fetchedAt]);

                return ['table' => $table, 'origin' => 'live', 'updatedAt' => $fetchedAt->toIso8601String(),
                    'message' => 'Data berhasil dibaca dari Google Sheets.'];
            } catch (\Throwable $exception) {
                $diagnostic = $this->periodicFailureDiagnostic($exception, $stage);
                $fallback = $this->periodicFallback($source, '['.$diagnostic['code'].'] '.$diagnostic['message']);
                $fallback['diagnostic'] = $diagnostic['code'];

                return $fallback;
            }
        });

        return response()->json($payload)->header('Cache-Control', 'no-store');
    }

    /**
     * @return array{code: string, message: string}
     */
    private function periodicFailureDiagnostic(\Throwable $exception, string $stage): array
    {
        if ($stage === 'CONNECTION') {
            $detail = strtolower($exception->getMessage());
            if (str_contains($detail, 'curl error 60')) {
                return ['code' => 'TLS_CERTIFICATE', 'message' => 'PHP belum dapat memverifikasi sertifikat HTTPS Google. Pengaturan sertifikat CA PHP perlu diperiksa.'];
            }
            if (str_contains($detail, 'curl error 6:')) {
                return ['code' => 'DNS', 'message' => 'PHP tidak dapat menemukan alamat Google. Periksa DNS dan koneksi internet komputer.'];
            }
            if (str_contains($detail, 'curl error 28')) {
                return ['code' => 'TIMEOUT', 'message' => 'Koneksi PHP ke Google melewati batas waktu. Coba kembali setelah memeriksa koneksi internet.'];
            }

            return ['code' => 'CONNECTION', 'message' => 'PHP belum dapat terhubung ke Google Sheets. Periksa koneksi internet dan konfigurasi jaringan PHP.'];
        }
        if (preg_match('/\AHTTP_([0-9]{3})\z/', $stage, $matches)) {
            $status = (int) $matches[1];
            $message = match (true) {
                $status === 401 || $status === 403 => 'Google menolak akses data tanpa login. Periksa izin baca sumber Google Sheets.',
                $status === 404 => 'Alamat data Google Sheets tidak ditemukan. Periksa ID pada tautan sumber.',
                $status >= 300 && $status < 400 => 'Google mengalihkan permintaan data. Akses melalui browser saja belum memastikan akses aplikasi; periksa izin baca Sheets.',
                $status === 429 => 'Google membatasi jumlah permintaan. Tunggu sebentar sebelum mencoba lagi.',
                default => 'Google mengembalikan respons HTTP '.$status.'. Coba lagi atau periksa akses sumber.',
            };

            return ['code' => $stage, 'message' => $message];
        }
        $message = match ($stage) {
            'RESPONSE_FORMAT' => 'Respons Google bukan data grafik yang diharapkan. Periksa akses sumber dan pastikan file dapat dibaca sebagai Google Sheets.',
            'GOOGLE_QUERY' => 'Google menolak permintaan tabel. Periksa nama tab rekap_Grafik dan izin baca sumber.',
            'STRUCTURE' => 'Susunan data belum sesuai: B1:E11 untuk indikator dan J2:L9 untuk lokasi. Periksa angka, sel kosong, dan nama tab sumber.',
            'SAVE' => 'Data Google diterima, tetapi belum berhasil disimpan. Periksa tabel periodic_chart_sources pada database SaKiRa.',
            default => 'Pembacaan grafik belum berhasil. Periksa pengaturan sumber data.',
        };

        return ['code' => $stage, 'message' => $message];
    }

    private function periodicFallback(object $source, string $message): array
    {
        $live = $source->live_json ? json_decode($source->live_json, true) : null;
        $snapshot = $source->snapshot_json ? json_decode($source->snapshot_json, true) : null;

        return ['table' => $live ?? $snapshot, 'origin' => $live ? 'last_good' : ($snapshot ? 'upload' : 'none'),
            'updatedAt' => $live && $source->fetched_at ? \Illuminate\Support\Carbon::parse($source->fetched_at)->toIso8601String() : null,
            'message' => $message, 'snapshotLabel' => $source->snapshot_label];
    }

    private function validatePeriodicTable(array $table): void
    {
        $rows = $table['rows'] ?? [];
        if (count($rows) < 11 || ! str_contains(strtoupper((string) ($rows[0]['c'][0]['v'] ?? '')), 'INDIKATOR')) {
            throw new \RuntimeException('Struktur rekap_Grafik tidak sesuai.');
        }
        foreach ([1, 5, 6, 7, 8, 9, 10] as $row) {
            if (! is_string($rows[$row]['c'][0]['v'] ?? null) || trim($rows[$row]['c'][0]['v']) === '') {
                throw new \RuntimeException('Nama indikator belum tersedia.');
            }
            foreach ([1, 2, 3] as $column) {
                $value = $rows[$row]['c'][$column]['v'] ?? null;
                if ((! is_int($value) && ! is_float($value)) || ! is_finite((float) $value) || $value < 0) {
                    throw new \RuntimeException('Nilai grafik belum lengkap.');
                }
            }
        }
        foreach (range(1, 8) as $row) {
            if (! is_string($rows[$row]['c'][8]['v'] ?? null) || trim($rows[$row]['c'][8]['v']) === '') {
                throw new \RuntimeException('Nama pelabuhan belum tersedia.');
            }
            foreach ([9, 10] as $column) {
                $value = $rows[$row]['c'][$column]['v'] ?? null;
                if ((! is_int($value) && ! is_float($value)) || ! is_finite((float) $value) || $value < 0) {
                    throw new \RuntimeException('Nilai rekap pelabuhan belum lengkap.');
                }
            }
        }
    }
}
