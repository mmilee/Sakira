<?php

namespace App\Http\Controllers;

use App\Models\BappenasLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class BappenasLinkController extends Controller
{
    public function index()
    {
        $links = BappenasLink::yearlyLinks();
        $yearNumbers = array_unique(array_merge(range(2025, 2029), array_map('intval', array_keys($links))));
        sort($yearNumbers);
        $years = array_map(fn ($year) => (object) ['year' => $year, 'url' => $links[$year] ?? null], $yearNumbers);
        return view('pelaporan-kinerja.bappenas-pemantik-style', compact('years'));
    }

    public function achievement()
    {
        return view('pelaporan-kinerja.capaian-bappenas-2025', [
            'bappenasLinks' => BappenasLink::yearlyLinks(),
            'reports' => Schema::hasTable('bappenas_reports') ? DB::table('bappenas_reports')->orderBy('id')->get() : collect(),
        ]);
    }

    public function saveReport(Request $request): RedirectResponse
    {
        abort_unless($request->user() && $request->user()->can('manage-kinerja'), 403);
        $data = $request->validate([
            'report_id' => ['nullable', 'integer', 'min:1'],
            'title' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:2048', 'url', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])) {
                    $fail('Gunakan alamat HTTPS yang valid.');
                }
            }],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        if (!Schema::hasTable('bappenas_reports')) {
            return back()->withInput()->withErrors(['url' => 'Jalankan php artisan migrate terlebih dahulu.']);
        }
        $id = $data['report_id'] ?? null;
        $existing = $id !== null ? DB::table('bappenas_reports')->where('id', $id)->first() : null;
        if ($id !== null && (int) $id !== 1 && !$existing) {
            abort(404);
        }
        if ($id === null && !$request->hasFile('image')) {
            return back()->withInput()->withErrors(['image' => 'Pilih gambar pratinjau untuk laporan baru.']);
        }
        $image = $existing->image_path ?? 'images/bappenas-capaian-2025.png';
        if ($request->hasFile('image')) {
            $image = 'storage/'.$request->file('image')->store('bappenas-reports', 'public');
        }
        $values = ['title' => $data['title'], 'url' => $data['url'], 'image_path' => $image, 'updated_at' => now()];
        if ($id !== null) {
            DB::table('bappenas_reports')->updateOrInsert(['id' => $id], $values + ['created_at' => $existing->created_at ?? now()]);
        } else {
            DB::table('bappenas_reports')->insert($values + ['created_at' => now()]);
        }
        return redirect()->route('pelaporan.bappenas.2025')->with('report_status', 'Laporan berhasil disimpan.');
    }

    public function store(Request $request)
    {
        abort_unless($request->user() && $request->user()->can('manage-kinerja'), 403);
        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2025,2099'],
            'url' => ['nullable', 'string', 'max:2048', 'url', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || !in_array(strtolower($parts['host'] ?? ''), ['drive.google.com', 'docs.google.com'], true) || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
                    $fail('Gunakan tautan HTTPS Google Drive atau Google Sheets.');
                }
            }],
        ]);
        if (!Schema::hasTable('bappenas_links')) {
            return back()->withInput()->withErrors(['url' => 'Jalankan php artisan migrate terlebih dahulu agar tautan dapat disimpan.']);
        }
        if ($request->input('action') === 'create' && array_key_exists($data['year'], BappenasLink::yearlyLinks() + array_fill_keys(range(2025, 2029), null))) {
            return back()->withInput()->withErrors(['year' => 'Tahun ini sudah ada. Pilih tahun lalu klik ikon pengaturan.']);
        }
        $data['url'] = $data['url'] ?? null;
        BappenasLink::updateOrCreate(['year' => $data['year']], ['url' => $data['url']]);
        return redirect()->route('pelaporan.bappenas.index', ['year' => $data['year']])->with('bappenas_status', 'Tautan tahun '.$data['year'].' berhasil disimpan.');
    }
}
