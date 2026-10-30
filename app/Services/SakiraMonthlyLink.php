<?php
namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class SakiraMonthlyLink
{
    private function links(): array
    {
        $path = storage_path('app/sakira/monthly-sheet-link.json');
        if (is_file($path)) {
            $saved = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
            // Tautan lama dipertahankan untuk Semester I saja.
            if (isset($saved['semesters']) && is_array($saved['semesters'])) return $saved['semesters'];
            return [1 => (string) ($saved['url'] ?? ''), 2 => ''];
        }
        $id = trim((string) config('sakira_sheets.spreadsheet_id', ''));
        return [1 => $id !== '' ? 'https://docs.google.com/spreadsheets/d/'.$id.'/edit' : '', 2 => ''];
    }

    public function url(int $semester, ?int $year = null): string
    {
        if (!in_array($semester, [1, 2], true)) throw new \InvalidArgumentException('Semester harus 1 atau 2.');
        $year ??= (int) config('sakira_sheets.year', 2026);
        $path = storage_path('app/sakira/monthly-sheet-links-by-year.json');
        $saved = is_file($path) ? json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR) : [];
        if (array_key_exists($semester, $saved[$year] ?? [])) return (string) $saved[$year][$semester];
        // Legacy links belong only to the configured year, never to every year.
        return $year === (int) config('sakira_sheets.year', 2026) ? (string) ($this->links()[$semester] ?? '') : '';
    }

    public function sourceId(int $semester, ?int $year = null): string
    {
        $url = $this->url($semester, $year);
        if ($url === '') return '';
        if (!self::validUrl($url)) throw new \RuntimeException('Tautan sumber tidak valid. Simpan ulang tautan Google Sheets.');
        preg_match('~/spreadsheets/d/([A-Za-z0-9_-]+)~', $url, $matches);
        return $matches[1];
    }

    public static function validUrl(?string $url): bool
    {
        if ($url === null || $url === '') return true;
        return strlen($url) <= 2048 && preg_match('~\Ahttps://docs\.google\.com/spreadsheets/d/[A-Za-z0-9_-]+(?:/[^\s<>"\x27]*)?\z~D', $url) === 1;
    }

    public function configuredYears(): array
    {
        $path = storage_path('app/sakira/monthly-sheet-links-by-year.json');
        $saved = is_file($path) ? json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR) : [];
        return array_values(array_unique([(int) config('sakira_sheets.year', 2026), ...array_map('intval', array_keys($saved))]));
    }

    public function save(int $semester, string $url, ?int $year = null): void
    {
        if (!in_array($semester, [1, 2], true)) throw new \InvalidArgumentException('Semester harus 1 atau 2.');
        $year ??= (int) config('sakira_sheets.year', 2026);
        Cache::lock('sakira-monthly-sheet-links', 10)->block(5, function () use ($semester, $url, $year) {
            $path = storage_path('app/sakira/monthly-sheet-links-by-year.json');
            $saved = is_file($path) ? json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR) : [];
            $saved[$year][$semester] = $url;
            File::ensureDirectoryExists(dirname($path));
            File::replace($path, json_encode($saved, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
        });
    }
}
