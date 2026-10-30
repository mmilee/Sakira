<?php

namespace App\Http\Controllers;

use App\Services\SakiraPemantikContent;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PemantikController extends Controller
{
    public function index(): View
    {
        $years = Schema::hasTable('pemantik_documents')
            ? DB::table('pemantik_documents')->orderBy('year')->get()
            : collect(range(2025, 2029))->map(fn ($year) => (object) ['year' => $year, 'url' => config('pemantik.links.'.$year)]);

        $appearance = app(SakiraPemantikContent::class)->all();
        return view('pelaporan-kinerja.pemantik', compact('years', 'appearance'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user() && $request->user()->can('manage-kinerja'), 403, 'Hanya admin yang dapat mengubah dokumen PEMANTIK.');
        if ($request->input('action') === 'edit_content') {
            $content = $request->validate([
                'action' => ['required', 'in:edit_content'],
                'year' => ['required', 'integer', 'between:2025,2099'],
                'url' => ['nullable', 'string', 'url', 'max:2048', function ($attribute, $value, $fail) {
                    if (!SakiraPemantikContent::validDocumentUrl($value)) $fail('Gunakan alamat HTTPS Google Drive atau Google Sheets.');
                }],
            ]);
            $year = (int) $content['year'];
            if (!Schema::hasTable('pemantik_documents')) {
                return back()->withInput()->withErrors(['year' => 'Jalankan php artisan migrate terlebih dahulu.']);
            }
            abort_unless(DB::table('pemantik_documents')->where('year', $year)->exists(), 404);
            DB::transaction(function () use ($year, $content) {
                DB::table('pemantik_documents')->where('year', $year)->update([
                    'url' => $content['url'] ?? null, 'updated_at' => now(),
                ]);
            });
            return redirect()->route('pelaporan.pemantik', ['year' => $year])->with('pemantik_status', 'Dokumen tahun '.$year.' berhasil diperbarui.');
        }
        $data = $request->validate([
            'action' => ['required', 'in:create,update'],
            'year' => ['required', 'integer', 'between:2025,2099'],
            'url' => ['nullable', 'string', 'url', 'max:2048', function ($attribute, $value, $fail) {
                $parts = parse_url($value);
                if (($parts['scheme'] ?? '') !== 'https' || !in_array(strtolower($parts['host'] ?? ''), ['drive.google.com', 'docs.google.com'], true) || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
                    $fail('Gunakan alamat HTTPS Google Drive atau Google Sheets.');
                }
            }],
        ]);

        if (!Schema::hasTable('pemantik_documents')) {
            return back()->withInput()->withErrors(['year' => 'Jalankan php artisan migrate terlebih dahulu.']);
        }

        if ($data['action'] === 'create') {
            $inserted = DB::table('pemantik_documents')->insertOrIgnore([
                'year' => $data['year'], 'url' => $data['url'] ?? null,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            if (!$inserted) {
                return back()->withInput()->withErrors(['year' => 'Tahun ini sudah ada. Pilih tahun tersebut lalu gunakan Edit.']);
            }
        } else {
            if (!DB::table('pemantik_documents')->where('year', $data['year'])->exists()) {
                abort(404);
            }
            DB::table('pemantik_documents')->where('year', $data['year'])->update([
                'url' => $data['url'] ?? null, 'updated_at' => now(),
            ]);
        }

        return redirect()->route('pelaporan.pemantik', ['year' => $data['year']])->with('pemantik_status', 'Dokumen tahun '.$data['year'].' berhasil disimpan.');
    }
}
