<?php
namespace App\Services;

use Illuminate\Support\Facades\File;

final class SakiraSemesterRecap
{
    private function text(mixed $value): string
    {
        return strtoupper(trim(preg_replace('/\s+/u', ' ', (string) $value)));
    }

    public function supports(array $sheet): bool
    {
        foreach (array_slice($sheet, 0, 15) as $cells) {
            $headers = array_map(fn ($value) => $this->text($value), $cells);
            if (in_array('PARAMETER', $headers, true) && in_array('SATUAN TARGET', $headers, true) && in_array('TOTAL', $headers, true) && !in_array('PJ', $headers, true)) return true;
        }
        return false;
    }

    private function number(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) return is_finite((float) $value) ? (float) $value : null;
        if (!is_string($value) || trim($value) === '' || str_starts_with(trim($value), '#')) return null;
        $value = trim($value);
        // Numeric API values are numbers. Also accept English grouped text used in this workbook.
        if (preg_match('/\A-?\d{1,3}(,\d{3})+(?:\.\d+)?\z/', $value)) $value = str_replace(',', '', $value);
        return (new SakiraMonthlyMapper)->number($value);
    }

    public function map(array $sheet, array $formatted, string $tab, int $year, int $semester): array
    {
        if (!in_array($semester, [1, 2], true)) throw new \InvalidArgumentException('Semester tidak valid.');
        $headerRow = null; $parameter = null; $target = null; $unit = null; $total = null;
        foreach (array_slice($sheet, 0, 15, true) as $row => $cells) {
            $headers = array_map(fn ($value) => $this->text($value), $cells);
            $parameter = array_search('PARAMETER', $headers, true);
            $unit = array_search('SATUAN TARGET', $headers, true);
            $total = array_search('TOTAL', $headers, true);
            if ($parameter === false || $unit === false || $total === false) continue;
            foreach ($headers as $col => $label) if ($col > $parameter && $col < $unit && preg_match('/\ATARGET(?:\s|$)/', $label)) { $target = $col; break; }
            if ($target !== null) { $headerRow = $row; break; }
        }
        if ($headerRow === null) throw new \RuntimeException('Header rekap belum dikenali. Diperlukan PARAMETER, TARGET, SATUAN TARGET dan TOTAL.');
        $sourceYears = [];
        foreach (array_slice($sheet, 0, $headerRow + 1) as $cells) foreach ($cells as $cell) {
            if (preg_match_all('/\b(?:TAHUN|TARGET)\s*[:\-]?\s*(20\d{2})\b/i', $this->text($cell), $matches)) {
                $sourceYears = array_merge($sourceYears, array_map('intval', $matches[1]));
            }
        }
        if (!$sourceYears && preg_match_all('/\b(20\d{2})\b/', $tab, $matches)) $sourceYears = array_map('intval', $matches[1]);
        if (!in_array($year, $sourceYears, true)) {
            $detected = $sourceYears ? implode(', ', array_unique($sourceYears)) : 'belum terdeteksi';
            throw new \RuntimeException('Tahun sumber: '.$detected.'. Halaman yang dipilih: '.$year.'. Pilih tahun yang sesuai atau pasang tab Sheets untuk tahun '.$year.'. Jika tahunnya benar, pastikan judul header mencantumkan TAHUN '.$year.'.');
        }
        $locations = []; $locationRow = $headerRow + 1;
        foreach ($sheet[$locationRow] ?? [] as $col => $label) if ($col > $unit && $col < $total && trim((string) $label) !== '') $locations[$col] = trim((string) $label);
        if (!$locations) throw new \RuntimeException('Nama pelabuhan/bandara pada baris di bawah header tidak ditemukan.');
        $rows = []; $category = '';
        foreach ($sheet as $rowIndex => $cells) {
            if ($rowIndex <= $locationRow) continue;
            $title = trim((string) ($cells[$parameter] ?? ''));
            if ($title === '') continue;
            $sourceUnit = trim((string) ($cells[$unit] ?? ''));
            $isPercent = false;
            foreach ([...array_keys($locations), $total] as $col) if (str_contains((string) ($formatted[$rowIndex][$col] ?? ''), '%')) $isPercent = true;
            $values = [];
            foreach ($locations as $col => $name) {
                $value = $this->number($cells[$col] ?? null);
                // Google UNFORMATTED_VALUE returns 0.9643 for a cell displayed as 96.43%.
                if ($value !== null && $isPercent && str_contains((string) ($formatted[$rowIndex][$col] ?? ''), '%')) $value *= 100;
                $values[] = ['name' => $name, 'value' => $value];
            }
            $actual = $this->number($cells[$total] ?? null);
            if ($actual !== null && $isPercent && str_contains((string) ($formatted[$rowIndex][$total] ?? ''), '%')) $actual *= 100;
            $hasValue = $actual !== null || count(array_filter($values, fn ($item) => $item['value'] !== null)) > 0;
            $targetValue = $this->number($cells[$target] ?? null);
            if (!$hasValue && $sourceUnit === '' && $targetValue === null) { $category = $title; continue; }
            $rows[] = [
                'code' => 'REKAP_'.substr(hash('sha256', $tab), 0, 10).'_'.($rowIndex + 1),
                'title' => $title, 'target' => $targetValue, 'target_unit' => $sourceUnit,
                'unit' => $isPercent ? '%' : $sourceUnit, 'actual' => $actual, 'ports' => $values,
                'status' => $hasValue ? 'ready' : 'empty', 'category' => $category,
                'source_tab' => $tab, 'source_row' => $rowIndex + 1,
            ];
        }
        if (!$rows) throw new \RuntimeException('Tidak ada parameter rekap yang dapat dibaca.');
        return ['kind' => 'semester', 'year' => $year, 'semester' => $semester, 'tab' => $tab, 'locations' => array_values($locations), 'rows' => $rows];
    }

    private function path(string $id, int $year, int $semester, ?string $url): string
    {
        $gid = $url && preg_match('/(?:[?&#])gid=(\d+)(?:[&#]|$)/', $url, $match) ? $match[1] : '';
        return storage_path('app/private/sakira/semester-recaps/'.hash('sha256', $id.'|'.$year.'|'.$semester.'|'.$gid).'.json');
    }

    public function save(string $id, int $year, int $semester, ?string $url, array $report): void
    {
        $path = $this->path($id, $year, $semester, $url);
        File::ensureDirectoryExists(dirname($path));
        $report['synced_at'] = (string) now('Asia/Makassar');
        File::replace($path, json_encode($report, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    }

    public function remove(string $id, int $year, int $semester, ?string $url): void
    {
        $path = $this->path($id, $year, $semester, $url);
        if (is_file($path)) unlink($path);
    }

    public function load(string $id, int $year, int $semester, ?string $url): ?array
    {
        $path = $this->path($id, $year, $semester, $url);
        return is_file($path) ? json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR) : null;
    }
}
