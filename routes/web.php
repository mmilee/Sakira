<?php

    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\TargetPlanController;
    use App\Http\Controllers\PerformanceReportController;
    use App\Http\Controllers\KemenkeuController;
    use App\Http\Controllers\BappenasLinkController;
    use App\Http\Controllers\EvaluationController;
    use App\Http\Controllers\MonevController;
    use App\Http\Controllers\InformationController;
    use App\Http\Controllers\TargetKinerjaController;
    use App\Http\Controllers\SakiraOutputTimController;
    use Illuminate\Support\Facades\Route;

    Route::group([], function () {
        Route::post('/monev/{category}/dokumen', [MonevController::class, 'store'])->name('monev.documents.store');
        Route::get('/monev/ikk-tim-kerja', [MonevController::class, 'index'])->defaults('category', 'ikk-tim-kerja')->name('monev.ikk-tim-kerja');
        
        // Rute utama Monev Capaian Output Tim Kerja (SakiraOutputTimController)
        Route::get('/monev/output-tim-kerja', [SakiraOutputTimController::class, 'index'])->name('monev.output-tim-kerja');
        
        Route::get('/monev/kompetensi-asn', [\App\Http\Controllers\SakiraKompetensiController::class, 'index'])->defaults('category', 'kompetensi-asn')->name('monev.kompetensi-asn');
        Route::get('/monev/output-satuan-kerja', [MonevController::class, 'index'])->defaults('category', 'output-satuan-kerja')->name('monev.output-satuan-kerja');
        Route::get('/monev/ikk-satuan-kerja', [MonevController::class, 'index'])->defaults('category', 'ikk-satuan-kerja')->name('monev.ikk-satuan-kerja');
        Route::get('/informasi', [InformationController::class, 'index'])->name('informasi.index');
        Route::post('/informasi/modul', [InformationController::class, 'store'])->name('informasi.modules.store');
        Route::delete('/informasi/modul/{id}', [InformationController::class, 'destroy'])->whereNumber('id')->middleware(['auth', 'can:manage-kinerja'])->name('informasi.modules.destroy');
        Route::get('/evaluasi-akuntabilitas', [EvaluationController::class, 'index'])->name('evaluasi.index');
        Route::post('/evaluasi-akuntabilitas', [EvaluationController::class, 'store'])->name('evaluasi.store');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::middleware('auth')->get('/dashboard/pengguna-aktif', [DashboardController::class, 'presence'])->name('dashboard.presence');
        Route::get('/perencanaan-kinerja', [TargetKinerjaController::class, 'planningIndex'])->name('perencanaan.index');
        Route::post('/perencanaan-kinerja/tautan', [TargetKinerjaController::class, 'savePlanningLinks'])->name('perencanaan.links.store')->middleware(['auth', 'can:manage-kinerja']);
        Route::get('/dokumen-perencanaan', [TargetKinerjaController::class, 'documentIndex'])->name('dokumen.index');
        Route::post('/dokumen-perencanaan', [TargetKinerjaController::class, 'saveDocument'])->name('dokumen.store')->middleware(['auth', 'can:manage-kinerja']);
        Route::delete('/dokumen-perencanaan/{id}', [TargetKinerjaController::class, 'destroyPlanningDocument'])->whereNumber('id')->name('dokumen.destroy')->middleware(['auth', 'can:manage-kinerja']);
        Route::get('/capaian-kinerja-berkala', [TargetKinerjaController::class, 'periodicOverview'])->name('capaian.berkala');
        Route::get('/capaian-kinerja/{year}', [TargetKinerjaController::class, 'periodicYear'])->whereNumber('year')->name('capaian.year');
        Route::get('/capaian-kinerja/{year}/data', [TargetKinerjaController::class, 'periodicChartData'])->whereNumber('year')->name('capaian.data');
        Route::post('/capaian-kinerja/sumber', [TargetKinerjaController::class, 'savePeriodicSource'])->name('capaian.source.store');
        Route::post('/capaian-kinerja/pemetaan-sel', [TargetKinerjaController::class, 'saveCellMappings'])->middleware(['auth', 'can:manage-kinerja'])->name('capaian.cell-mappings.store');
        Route::post('/capaian-kinerja/tautan', [TargetKinerjaController::class, 'savePeriodicItem'])->name('capaian.item.store');
        Route::get('/pelaporan-kinerja/pemantik', [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'index'])->defaults('module', 'pemantik')->name('pelaporan.pemantik');
        Route::post('/pelaporan-kinerja/pemantik/dokumen', [\App\Http\Controllers\PemantikController::class, 'store'])->name('pelaporan.pemantik.documents.store');
        Route::get('/pelaporan-kinerja/bappenas', [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'index'])->defaults('module', 'bappenas')->name('pelaporan.bappenas.index');
        Route::post('/pelaporan-kinerja/bappenas/tautan', [BappenasLinkController::class, 'store'])->name('pelaporan.bappenas.links.store');
        Route::post('/pelaporan-kinerja/bappenas/laporan', [BappenasLinkController::class, 'saveReport'])->name('pelaporan.bappenas.reports.store');
        Route::get('/pelaporan-kinerja/bappenas/2025', [BappenasLinkController::class, 'achievement'])->name('pelaporan.bappenas.2025');
        Route::get('/pelaporan-kinerja/kemenkeu', [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'index'])->defaults('module', 'kemenkeu')->name('pelaporan.kemenkeu.index');
        Route::post('/pelaporan-kinerja/kemenkeu/tautan', [KemenkeuController::class, 'store'])->name('pelaporan.kemenkeu.links.store');
        Route::post('/pelaporan-kinerja/kemenkeu/laporan', [KemenkeuController::class, 'saveReport'])->name('pelaporan.kemenkeu.reports.store');
        Route::get('/pelaporan-kinerja/kemenkeu/2025', [KemenkeuController::class, 'achievement'])->name('pelaporan.kemenkeu.2025');
        Route::get('/pelaporan-kinerja/laporan-kinerja', [PerformanceReportController::class, 'index'])->name('pelaporan.laporan.index');
        Route::post('/pelaporan-kinerja/laporan-kinerja/tahun', [PerformanceReportController::class, 'storeYear'])->name('pelaporan.laporan.years.store')->middleware(['auth', 'can:manage-kinerja']);
        Route::post('/pelaporan-kinerja/laporan-kinerja/dokumen', [PerformanceReportController::class, 'store'])->name('pelaporan.laporan.store')->middleware(['auth', 'can:manage-kinerja']);
        Route::get('/pelaporan-kinerja/dokumen', [PerformanceReportController::class, 'index'])->name('pelaporan.dokumen');
        Route::get('/pelaporan-kinerja', [TargetKinerjaController::class, 'reportingIndex'])->name('pelaporan.index');
        Route::get('/pengukuran-kinerja', [TargetKinerjaController::class, 'measurementIndex'])->name('pengukuran.index');
        Route::post('/pengukuran-kinerja', [TargetKinerjaController::class, 'saveMeasurement'])->name('pengukuran.store');
        Route::get('/perencanaan-kinerja/target/{year}', [TargetPlanController::class, 'index'])->whereNumber('year')->name('target.plan.year');
        Route::post('/perencanaan-kinerja/target', [TargetPlanController::class, 'store'])->name('target.plan.store')->middleware(['auth', 'can:manage-kinerja']);
        Route::get('/target-kinerja-2026', [TargetPlanController::class, 'index2026'])->name('target2026');
        Route::get('/target-kinerja-2025', [TargetPlanController::class, 'index2025'])->name('target2025');
        Route::post('/target-kinerja', [TargetKinerjaController::class, 'store'])->name('target.store');
        Route::middleware(['auth', 'can:manage-kinerja'])->get('/target-kinerja/{id}/edit', [TargetKinerjaController::class, 'edit'])->name('target.edit');
        Route::put('/target-kinerja/{id}', [TargetKinerjaController::class, 'update'])->name('target.update');
        Route::delete('/target-kinerja/{id}', [TargetKinerjaController::class, 'destroy'])->name('target.delete');
    });

    require __DIR__.'/auth.php';
    require __DIR__.'/sakira-report-hub.php';

    require __DIR__.'/sakira-monthly.php';

    require __DIR__.'/sakira-preview-animasi.php';

    // Kartu ringkasan SaKiRa: satu sumber Google Sheets.
    require_once __DIR__.'/sakira-summary.php';

    // Tautan tombol Google Sheets NV-9.
    require_once __DIR__.'/sakira-monthly-link.php';

    // Tambah tahun Monev IKK Tim Kerja (khusus Admin)
    Route::post('/monev/ikk-tim-kerja/tambah-tahun', [\App\Http\Controllers\MonevController::class, 'storeIkkYear'])->middleware(['auth', 'can:manage-kinerja'])->name('monev.ikk.years.store');

    // RUTE MODUL OUTPUT TIM KERJA (Khusus Admin / SakiraOutputTimController)
    Route::post('/monev/output-tim-kerja/tambah-tahun', [SakiraOutputTimController::class, 'storeYear'])->middleware(['auth', 'can:manage-kinerja'])->name('sakira.output-tim.years.store');
    Route::post('/monev/output-tim-kerja/dokumen', [SakiraOutputTimController::class, 'storeDocument'])->middleware(['auth', 'can:manage-kinerja'])->name('sakira.output-tim.documents.store');

    // Monthly PDF collections: only the three Monev modules.
    Route::prefix('pelaporan-kinerja/{module}/bulanan')->where(['module'=>'pemantik|bappenas|kemenkeu'])->group(function () {
        Route::get('/{document}/{kind}', [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'file'])->whereNumber('document')->whereIn('kind',['pdf','cover'])->name('monev.monthly.file');
        Route::post('/dokumen', [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'save'])->middleware(['auth','can:manage-kinerja'])->name('monev.monthly.save');
        Route::delete('/dokumen/{document}', [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'destroy'])->whereNumber('document')->middleware(['auth','can:manage-kinerja'])->name('monev.monthly.destroy');
        Route::post('/tahun', [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'year'])->middleware(['auth','can:manage-kinerja'])->name('monev.monthly.year');
    });

    // Pengelolaan kartu Akses Aplikasi e-Monev (khusus Admin).
    Route::middleware(['auth', 'can:manage-kinerja'])->prefix('pengaturan/kartu-aplikasi')->name('quick-apps.')->group(function () {
        Route::post('/', [\App\Http\Controllers\SakiraQuickAppController::class, 'store'])->name('store');
        Route::put('/{id}', [\App\Http\Controllers\SakiraQuickAppController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\SakiraQuickAppController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });

    // Statistik pengunjung SaKiRa.
    require_once __DIR__.'/sakira-visitors.php';

    // Riwayat harian pengunjung SaKiRa.
    require_once __DIR__.'/sakira-visitor-history.php';

    // Tambah tahun arsip evaluasi SAKIP (khusus admin).
    require_once __DIR__.'/sakira-evaluation-years.php';

    // SAKIRA KOMPETENSI ASN — rute admin
    require __DIR__.'/sakira-kompetensi.php';

    // SAKIRA CAPAIAN KINERJA — tambah tahun khusus admin
    require __DIR__.'/sakira-capaian-years.php';

    require __DIR__.'/sakira-ikk-verifikasi.php';