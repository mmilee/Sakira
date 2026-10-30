<?php
namespace App\Services;

// Reads one linked tab: compact monthly inputs OR wide Absolute/Status monthly pairs.
final class SakiraMonthlyLinkedMapper
{
    private function text(mixed $value): string
    {
        return strtoupper(trim(preg_replace('/\s+/u', ' ', (string) $value)));
    }

    public function map(array $sheet, string $tab, int $year, int $semester): array
    {
        if (!in_array($semester, [1, 2], true)) throw new \InvalidArgumentException('Semester tidak valid.');
        $months = $semester === 1 ? range(1, 6) : range(7, 12);
        $aliases = [['JANUARI','JAN'],['FEBRUARI','FEB'],['MARET','MAR'],['APRIL','APR'],['MEI'],['JUNI','JUN'],['JULI','JUL'],['AGUSTUS','AGT','AGS'],['SEPTEMBER','SEP'],['OKTOBER','OKT'],['NOVEMBER','NOV'],['DESEMBER','DES']];
        $headerRow = null; $labelCol = null; $teamCol = null; $unitCol = null; $targetCol = null;
        foreach (array_slice($sheet, 0, 15, true) as $rowIndex => $cells) {
            $header = array_map(fn ($v) => $this->text($v), $cells);
            $label = array_search('PARAMETER', $header, true);
            $team = array_search('PJ', $header, true);
            $unit = array_search('SATUAN TARGET', $header, true);
            if ($label === false || $team === false || $unit === false) continue;
            foreach ($header as $column => $text) {
                if ($column > $team && $column < $unit && preg_match('/\ATARGET(?:\s|$)/', $text)) { $targetCol = $column; break; }
            }
            if ($targetCol === null) continue;
            [$headerRow, $labelCol, $teamCol, $unitCol] = [$rowIndex, $label, $team, $unit];
            break;
        }
        if ($headerRow === null) throw new \RuntimeException('Tab '.$tab.' belum dikenali. Pilih tab yang memiliki kolom PARAMETER, PJ, TARGET dan SATUAN TARGET.');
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
        $monthCols = []; $monthHeader = null;
        foreach (array_slice($sheet, $headerRow + 1, 5, true) as $rowIndex => $cells) {
            $found = [];
            foreach ($cells as $col => $cell) {
                // Only the actual-value block to the right of SATUAN TARGET is eligible.
                if ($col <= $unitCol) continue;
                foreach ($months as $month) if (in_array($this->text($cell), $aliases[$month - 1], true)) $found[$month] = $col;
            }
            if (count($found) === 6) { $monthCols = $found; $monthHeader = $rowIndex; break; }
        }
        if (!$monthCols) throw new \RuntimeException('Enam kolom bulan Semester '.($semester === 1 ? 'I' : 'II').' belum ditemukan pada tab '.$tab.'. Bulan semester lain tidak diwajibkan.');
        $number = new SakiraMonthlyMapper;
        $records = []; $location = ''; $category = '';
        $tabCode = substr(hash('sha256', $tab), 0, 10);
        foreach ($sheet as $rowIndex => $cells) {
            if ($rowIndex <= $monthHeader) continue;
            $label = trim((string) ($cells[$labelCol] ?? ''));
            $team = trim((string) ($cells[$teamCol] ?? ''));
            $unit = trim((string) ($cells[$unitCol] ?? ''));
            if ($label === '') continue;
            if ($unit === '' && $team === '') {
                if (preg_match('/\A(?:Pelabuhan|Bandara|Bandar Udara|Wilker)\b/i', $label) && !preg_match('/\b(?:yang|melakukan)\b/i', $label)) $location = $label;
                else $category = $label;
                continue;
            }
            // Rows without a responsible team and unit are headings/totals, not additional activities.
            if ($unit === '' || $team === '') continue;
            $targetValue = $cells[$targetCol] ?? null;
            $target = $number->number($targetValue);
            foreach ($monthCols as $month => $col) {
                $value = $cells[$col] ?? null;
                $empty = $value === null || trim((string) $value) === '';
                $actual = $empty ? null : $number->number($value);
                $status = $empty ? 'empty' : ($actual === null || $actual < 0 ? 'error' : 'ready');
                $records[] = [
                    'year' => $year, 'month' => $month, 'code' => 'TAB_'.$tabCode.'_'.($rowIndex + 1),
                    'title' => $label, 'unit' => $unit, 'team' => $team,
                    'target' => $target, 'actual' => $status === 'ready' ? $actual : null,
                    'percentage' => null, 'status' => $status,
                    'note' => $status === 'empty' ? 'Belum ada data' : ($status === 'error' ? 'Nilai realisasi perlu diperiksa di Sheets' : ''),
                    'source_tab' => $tab, 'source_row' => $rowIndex + 1,
                    'location' => $location, 'category' => $category,
                    'target_note' => $target === null ? trim((string) $targetValue) : 'Acuan kolom target; bukan target bulanan',
                ];
            }
        }
        if (!$records) throw new \RuntimeException('Tidak ada rincian kegiatan yang dapat dibaca pada tab '.$tab.'.');
        return $records;
    }
}
