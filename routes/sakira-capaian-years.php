<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

Route::post('/monev/capaian-kinerja/tahun', function (Request $request) {
    Gate::authorize('manage-kinerja');

    $data = $request->validate([
        'new_year' => ['required', 'integer', 'between:2030,2100'],
    ], [], ['new_year' => 'tahun']);

    $year = (int) $data['new_year'];
    $category = 'ikk-satuan-kerja';

    $exists = DB::table('monev_documents')
        ->where('category', $category)
        ->where('year', $year)
        ->exists();

    if ($exists) {
        return back()->withInput()->withErrors([
            'new_year' => 'Tahun tersebut sudah tersedia. Silakan pilih tahun lainnya.',
        ]);
    }

    $inserted = DB::table('monev_documents')->insertOrIgnore([
        'category' => $category,
        'year' => $year,
        'url' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    if (! $inserted) {
        return back()->withInput()->withErrors([
            'new_year' => 'Tahun tidak dapat ditambahkan. Periksa apakah tahun tersebut sudah tersedia.',
        ]);
    }

    return redirect()->route('monev.ikk-satuan-kerja', ['year' => $year])
        ->with('success', 'Tahun '.$year.' berhasil ditambahkan. Silakan atur tautan dokumennya.');
})->middleware(['auth', 'can:manage-kinerja', 'throttle:12,1'])
  ->name('sakira.capaian.years.store');
