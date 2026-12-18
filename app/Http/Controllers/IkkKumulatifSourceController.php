<?php

namespace App\Http\Controllers;

use App\Services\SakiraIkkSupport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

final class IkkKumulatifSourceController extends Controller
{
    private function filePath(): string
    {
        return 'sakira/ikk-kumulatif-sources.json';
    }

    private function defaults(): array
    {
        return config('sakira_ikk_kumulatif', []);
    }

    private function saved(): array
    {
        $path = $this->filePath();
        if (!Storage::disk('local')->exists($path)) {
            return [];
        }

        $data = json_decode(Storage::disk('local')->get($path), true);
        return is_array($data) ? $data : [];
    }

    private function sourceId(string $url): string
    {
        if (!preg_match('~\Ahttps://docs\.google\.com/spreadsheets/d/([A-Za-z0-9_-]{1,100})(?:/[^\s]*)?\z~', $url, $match)) {
            abort(422, 'Tautan harus berupa URL Google Sheets yang valid.');
        }

        return $match[1];
    }

    public function tabs(Request $request, SakiraIkkSupport $support)
    {
        abort_unless($request->user()?->can('manage-kinerja'), 403);
        $data = $request->validate([
            'sheet_url' => ['required', 'url', 'max:2048'],
        ]);
        $id = $this->sourceId($data['sheet_url']);

        try {
            return response()->json(['tabs' => $support->tabs($id)]);
        } catch (\Throwable $exception) {
            return response()->json(['message' => $support->errorMessage($exception)], 422);
        }
    }

    public function save(Request $request)
    {
        abort_unless($request->user()?->can('manage-kinerja'), 403);
        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2025,2100'],
            'semester' => ['required', 'integer', 'in:1,2'],
            'sheet_url' => ['required', 'url', 'max:2048'],
            'sheet' => ['required', 'string', 'max:100'],
            'rows' => ['required', 'array', 'size:4'],
            'rows.*' => ['required', 'integer', 'between:1,1000'],
        ]);

        $id = $this->sourceId($data['sheet_url']);
        $names = ['Alat Angkut', 'Orang', 'Barang', 'Lingkungan'];
        $rows = array_values(array_map('intval', $data['rows']));
        $existing = $this->saved();
        $key = $data['year'].'_'.$data['semester'];
        $existing[$key] = [
            'id' => $id,
            'sheet' => trim($data['sheet']),
            'rows' => array_combine($names, $rows),
            'updated_at' => now()->toIso8601String(),
        ];

        Storage::disk('local')->put($this->filePath(), json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        return response()->json(['message' => 'Sumber grafik kumulatif berhasil disimpan. Muat ulang halaman grafik untuk melihat data terbaru.']);
    }
}
