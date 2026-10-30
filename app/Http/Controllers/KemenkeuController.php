<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class KemenkeuController extends Controller
{
    public function index(): View
    {
        $links = Schema::hasTable('kemenkeu_links') ? DB::table('kemenkeu_links')->get()->keyBy('year') : collect();
        $yearNumbers = array_unique(array_merge(range(2025, 2029), $links->keys()->map(fn ($year) => (int) $year)->all()));
        sort($yearNumbers);
        $years = array_map(fn ($year) => (object) ['year' => $year, 'url' => $links->get($year)->url ?? null], $yearNumbers);
        return view('pelaporan-kinerja.kemenkeu-pemantik-style', compact('years'));
    }

    public function achievement(): View
    {
        return view('pelaporan-kinerja.capaian-kemenkeu-2025', [
            'reports' => Schema::hasTable('kemenkeu_reports') ? DB::table('kemenkeu_reports')->orderBy('id')->get() : collect(),
        ]);
    }

    private function page(bool $achievement): View
    {
        $links = Schema::hasTable('kemenkeu_links') ? DB::table('kemenkeu_links')->get()->keyBy('year') : collect();
        return view('pelaporan-kinerja.kemenkeu', compact('links', 'achievement'));
    }

    public function saveReport(Request $request): RedirectResponse
    {
        abort_unless($request->user() && $request->user()->can('manage-kinerja'), 403);
        $data = $request->validate([
            'report_id' => ['nullable', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:120'],
            'url' => ['nullable', 'string', 'max:2048', 'url', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])) {
                    $fail('Gunakan alamat HTTPS yang valid.');
                }
            }],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if (!Schema::hasTable('kemenkeu_reports')) {
            return back()->withInput()->withErrors(['url' => 'Jalankan php artisan migrate terlebih dahulu.']);
        }
        $id = $data['report_id'] ?? null;
        $existing = $id !== null ? DB::table('kemenkeu_reports')->where('id', $id)->first() : null;
        if ($id !== null && (int) $id !== 1 && !$existing) {
            abort(404);
        }
        if ($id === null && !$request->hasFile('image')) {
            return back()->withInput()->withErrors(['image' => 'Pilih gambar pratinjau untuk laporan baru.']);
        }
        $image = $existing->image_path ?? 'images/kemenkeu-capaian-2025.png';
        if ($request->hasFile('image')) {
            $image = 'storage/'.$request->file('image')->store('kemenkeu-reports', 'public');
        }
        $values = ['title' => $data['title'], 'url' => $data['url'] ?? '', 'image_path' => $image, 'updated_at' => now()];
        if ($id !== null) {
            DB::table('kemenkeu_reports')->updateOrInsert(['id' => $id], $values + ['created_at' => $existing->created_at ?? now()]);
        } else {
            DB::table('kemenkeu_reports')->insert($values + ['created_at' => now()]);
        }
        return redirect()->route('pelaporan.kemenkeu.2025')->with('report_status', 'Laporan berhasil disimpan.');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user() && $request->user()->can('manage-kinerja'), 403);
        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2025,2099'],
            'url' => ['nullable', 'string', 'url', 'max:2048', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])) {
                    $fail('Gunakan alamat HTTPS yang valid.');
                }
            }],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if (!Schema::hasTable('kemenkeu_links')) {
            return back()->withInput()->withErrors(['url' => 'Jalankan php artisan migrate terlebih dahulu.']);
        }
        if (!Schema::hasColumn('kemenkeu_links', 'description')) {
            return back()->withInput()->withErrors(['description' => 'Jalankan php artisan migrate untuk mengaktifkan deskripsi.']);
        }
        $existing = DB::table('kemenkeu_links')->where('year', $data['year'])->first();
        if ($request->input('action') === 'create' && ($existing || in_array((int) $data['year'], range(2025, 2029), true))) {
            return back()->withInput()->withErrors(['year' => 'Tahun ini sudah ada. Pilih tahun lalu klik ikon pengaturan.']);
        }
        $image = $existing->image_path ?? null;
        if ($request->hasFile('image')) {
            $image = 'storage/'.$request->file('image')->store('kemenkeu', 'public');
        }
        DB::table('kemenkeu_links')->updateOrInsert(['year' => $data['year']], [
            'url' => $data['url'] ?? '', 'image_path' => $image,
            'description' => $data['description'] ?? ($existing->description ?? null),
            'created_at' => $existing->created_at ?? now(), 'updated_at' => now(),
        ]);
        return redirect()->route('pelaporan.kemenkeu.index', ['year' => $data['year']])->with('kemenkeu_status', 'Tautan tahun '.$data['year'].' berhasil disimpan.');
    }
}
