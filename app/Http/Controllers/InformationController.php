<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class InformationController extends Controller
{
    public function index(): View
    {
        $manual = Schema::hasTable('information_manual_settings')
            ? DB::table('information_manual_settings')->where('id', 1)->first() : null;
        $modules = collect([
            (object) [
                'id' => 0,
                'title' => $manual->title ?? 'User Manual Book',
                'description' => $manual->description ?? 'Panduan penggunaan SaKiRa — BKK Kelas I Banjarmasin.',
                'url' => $manual->url ?? 'https://drive.google.com/file/d/1PbhkfMPRp9XHF52UovClW3sKRRq1q787/view',
            ],
        ])->concat(DB::table('information_modules')->orderByDesc('id')->get());

        return view('informasi.index', ['modules' => $modules]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'module_id' => ['nullable', 'integer', 'min:0'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'url' => ['required', 'string', 'url', 'max:2048', function (string $attribute, mixed $value, Closure $fail): void {
                $parts = parse_url($value);
                if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || ($parts['host'] ?? '') !== 'drive.google.com'
                    || ! preg_match('~^/file/d/[A-Za-z0-9_-]+/(view|preview)/?$~', $parts['path'] ?? '')
                    || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) {
                    $fail('Gunakan tautan PDF Google Drive: https://drive.google.com/file/d/.../view');
                }
            }],
        ]);

        $values = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'url' => $validated['url'],
            'updated_at' => now(),
        ];
        $moduleId = $validated['module_id'] ?? null;
        if ($moduleId !== null && (int) $moduleId === 0) {
            if (!Schema::hasTable('information_manual_settings')) {
                return back()->withInput()->withErrors(['url' => 'Jalankan php artisan migrate untuk mengaktifkan pengaturan buku utama.']);
            }
            $existing = DB::table('information_manual_settings')->where('id', 1)->first();
            DB::table('information_manual_settings')->updateOrInsert(['id' => 1], $values + ['created_at' => $existing->created_at ?? now()]);
        } elseif ($moduleId !== null) {
            abort_unless(DB::table('information_modules')->where('id', $moduleId)->exists(), 404);
            DB::table('information_modules')->where('id', $moduleId)->update($values);
        } else {
            DB::table('information_modules')->insert($values + ['created_at' => now()]);
        }

        return redirect()->route('informasi.index')->with('success', $moduleId !== null ? 'Buku berhasil diperbarui.' : 'Buku berhasil ditambahkan.');
    }

    public function destroy(int $id): RedirectResponse
    {
        // Buku utama (id 0) bukan baris tabel, jadi tidak dapat dihapus.
        if ($id === 0) {
            return redirect()->route('informasi.index')->withErrors(['url' => 'Buku utama tidak dapat dihapus. Ubah saja judul atau tautannya.']);
        }
        abort_unless(DB::table('information_modules')->where('id', $id)->exists(), 404);
        DB::table('information_modules')->where('id', $id)->delete();

        return redirect()->route('informasi.index')->with('success', 'Buku berhasil dihapus.');
    }
}
