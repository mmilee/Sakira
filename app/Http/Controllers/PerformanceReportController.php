<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PerformanceReportController extends Controller
{
    public function index(): View
    {
        $reports = Schema::hasTable('performance_reports')
            ? DB::table('performance_reports')->orderByDesc('year')->orderBy('id')->get()
            : collect(config('laporan.defaults', []))->map(fn (array $report) => (object) ($report + ['id' => null, 'url' => null, 'cover_path' => null]));
        $years = Schema::hasTable('performance_report_years')
            ? DB::table('performance_report_years')->orderBy('year')->get()
            : collect([2025 => '31 Januari 2026', 2026 => 'Semester I: 30 Juli 2026', 2027 => null, 2028 => null, 2029 => null])->map(fn ($deadline, $year) => (object) ['year' => $year, 'deadline' => $deadline, 'url' => null, 'image_path' => null]);
        if (!request()->routeIs('pelaporan.dokumen')) {
            $hubLinks = Schema::hasTable('performance_report_hub_links')
                ? DB::table('performance_report_hub_links')->pluck('url', 'module')->all()
                : [];
            return view('pelaporan-kinerja.laporan-hub', ['hubLinks' => $hubLinks]);
        }
        return view('pelaporan-kinerja.laporan', ['reports' => $reports, 'years' => $years, 'documentsPage' => request()->routeIs('pelaporan.dokumen')]);
    }

    public function storeHub(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'module' => ['required', 'in:pemantik,bappenas,kemenkeu,dokumen'],
            'url' => ['nullable', 'string', 'url', 'max:2048', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])) {
                    $fail('Gunakan alamat HTTPS yang valid.');
                }
            }],
        ]);
        if (!Schema::hasTable('performance_report_hub_links')) {
            return back()->withInput()->withErrors(['url' => 'Jalankan php artisan migrate terlebih dahulu.']);
        }
        if (empty($data['url'])) {
            DB::table('performance_report_hub_links')->where('module', $data['module'])->delete();
        } else {
            DB::table('performance_report_hub_links')->updateOrInsert(
                ['module' => $data['module']], ['url' => $data['url'], 'updated_at' => now()]
            );
        }
        return redirect()->route('pelaporan.laporan.index')->with('report_document_status', 'Alamat berhasil disimpan.');
    }

    public function storeYear(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'year_action' => ['required', 'in:create,update'],
            'year' => ['required', 'integer', 'between:2025,2099'],
            'url' => ['nullable', 'string', 'url', 'max:2048', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || !in_array(strtolower($parts['host'] ?? ''), ['drive.google.com', 'docs.google.com'], true) || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
                    $fail('Gunakan alamat HTTPS Google Drive atau Google Sheets.');
                }
            }],
            'deadline' => ['nullable', 'string', 'max:160'],
            'year_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if (!Schema::hasTable('performance_report_years')) {
            return back()->withInput()->withErrors(['year' => 'Jalankan php artisan migrate terlebih dahulu.']);
        }
        $existing = DB::table('performance_report_years')->where('year', $data['year'])->first();
        if ($data['year_action'] === 'create' && $existing) {
            return back()->withInput()->withErrors(['year' => 'Tahun ini sudah ada. Gunakan tanda + pada kartunya.']);
        }
        if ($data['year_action'] === 'update' && !$existing) {
            abort(404);
        }
        $imagePath = $existing->image_path ?? null;
        if ($request->hasFile('year_image')) {
            $imagePath = 'storage/'.$request->file('year_image')->store('performance-report-years', 'public');
        }
        $values = ['url' => $data['url'] ?? null, 'deadline' => $data['deadline'] ?? null, 'image_path' => $imagePath, 'updated_at' => now()];
        if ($existing) {
            DB::table('performance_report_years')->where('year', $data['year'])->update($values);
        } else {
            DB::table('performance_report_years')->insert($values + ['year' => $data['year'], 'created_at' => now()]);
        }
        return redirect()->route('pelaporan.laporan.index')->with('report_document_status', 'Pengaturan tahun '.$data['year'].' berhasil disimpan.');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'report_id' => ['nullable', 'integer', 'min:1'],
            'year' => ['required', 'integer', 'between:2025,2099'],
            'period' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:120'],
            'url' => ['nullable', 'string', 'url', 'max:2048', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])) {
                    $fail('Gunakan alamat HTTPS yang valid.');
                }
            }],
            'published_at' => ['nullable', 'date'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if (!Schema::hasTable('performance_reports')) {
            return back()->withInput()->withErrors(['title' => 'Jalankan php artisan migrate terlebih dahulu.']);
        }
        $id = $data['report_id'] ?? null;
        $existing = $id ? DB::table('performance_reports')->where('id', $id)->first() : null;
        if ($id && !$existing) {
            abort(404);
        }
        $coverPath = $existing->cover_path ?? null;
        $coverKind = $existing->cover_kind ?? null;
        if ($request->hasFile('cover')) {
            $coverPath = 'storage/'.$request->file('cover')->store('performance-reports', 'public');
            $coverKind = null;
        }
        $values = [
            'year' => $data['year'], 'period' => $data['period'], 'title' => $data['title'],
            'url' => $data['url'] ?? null, 'cover_path' => $coverPath, 'cover_kind' => $coverKind,
            'published_at' => !empty($data['published_at']) ? \Illuminate\Support\Carbon::parse($data['published_at'], 'Asia/Makassar')->format('Y-m-d H:i:s') : null,
            'updated_at' => now(),
        ];
        if ($id) {
            DB::table('performance_reports')->where('id', $id)->update($values);
        } else {
            DB::table('performance_reports')->insert($values + ['created_at' => now()]);
        }
        return back()->with('report_document_status', 'Dokumen berhasil disimpan.');
    }
}
