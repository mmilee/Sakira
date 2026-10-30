<?php
namespace App\Services;

final class SakiraMonthlyMapper
{
    // NV-9 detail tabs: rows with PARAMETER, PJ and SATUAN TARGET are actual inputs.
    public const TABS = [
        'TK2' => 'dbase IKK_TK-2',
        'TK14' => 'dbase IKK_TK-1 & 4',
        'TK3' => 'dbase IKK_TK-3',
        'ADUM' => 'dbase IKK_SB Adum & TK-5',
    ];
    // G:L and P:U only; N/W/Y are semester, quarter and annual totals.
    public const MONTH_COLUMNS = [6,7,8,9,10,11,15,16,17,18,19,20];
    public const MONTH_NAMES = ['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];

    public function number(mixed $value): ?float
    {
        if ($value === null || is_bool($value)) return null;
        if (is_int($value) || is_float($value)) return is_finite((float)$value) ? (float)$value : null;
        $value = trim((string)$value);
        if ($value === '' || str_starts_with($value, '#') || str_starts_with($value, '=')) return null;
        // Text 80,96 in NV-9 is decimal-comma input; numeric cells stay numeric.
        if (str_contains($value, ',') && !str_contains($value, '.')) $value = str_replace(',', '.', $value);
        return is_numeric($value) && is_finite((float)$value) ? (float)$value : null;
    }

    public function map(array $sheets, array $rawSheets, int $year): array
    {
        $records = [];
        foreach (self::TABS as $key => $tab) {
            $sheet = $sheets[$key] ?? throw new \RuntimeException('Tab sumber tidak tersedia: '.$tab);
            $raw = $rawSheets[$key] ?? throw new \RuntimeException('Data input sumber tidak lengkap: '.$tab);
            if (!preg_match('/\bTAHUN\s+'.$year.'\b/i', (string)($sheet[2][1] ?? '')) ||
                strtoupper(trim((string)($sheet[5][2] ?? ''))) !== 'PARAMETER' ||
                strtoupper(trim((string)($sheet[5][3] ?? ''))) !== 'PJ') {
                throw new \RuntimeException('Judul, tahun, atau struktur sumber berubah pada '.$tab.'. Periksa pemetaan.');
            }
            foreach (self::MONTH_COLUMNS as $index => $column) {
                if (strtoupper(trim((string)($sheet[6][$column] ?? ''))) !== self::MONTH_NAMES[$index]) {
                    throw new \RuntimeException('Urutan bulan sumber berubah pada '.$tab.'. Periksa pemetaan.');
                }
            }
            $location = '';
            $category = '';
            $found = 0;
            foreach ($sheet as $index => $cells) {
                if ($index < 7) continue;
                $row = $index + 1;
                $label = trim((string)($cells[2] ?? ''));
                $team = trim((string)($cells[3] ?? ''));
                $unit = trim((string)($cells[5] ?? ''));
                $marker = trim((string)($cells[1] ?? ''));
                if ($label !== '' && $marker !== '' && $team === 'Status') {
                    if (preg_match('/^(?:[A-G]|7\))$/', $marker)) { $location = $label; $category = ''; }
                    else { $location = ''; $category = $label; }
                } elseif ($label !== '' && $team === '' && $unit === '') {
                    $category = $label;
                }
                if ($label === '' || $team === '' || $unit === '' || !preg_match('/^(?:Timker|Sub\s*Bagian)/i', $team)) continue;
                $found++;
                $targetRaw = $cells[4] ?? null;
                $target = $this->number($targetRaw);
                $targetNote = $target === null ? trim((string)$targetRaw) : 'Acuan kolom E; bukan target bulanan';
                foreach (self::MONTH_COLUMNS as $monthIndex => $column) {
                    $input = $raw[$index][$column] ?? null;
                    $value = $cells[$column] ?? null;
                    $empty = $input === null || trim((string)$input) === '';
                    $formula = is_string($input) && str_starts_with($input, '=');
                    $actual = $empty ? null : $this->number($value);
                    // Input rows in the uploaded NV-9 are literals. Do not treat a new formula-zero as confirmed input.
                    $status = $empty ? 'empty' : ($formula || $actual === null || $actual < 0 ? 'error' : 'ready');
                    $note = $empty ? 'Belum ada data' : ($formula ? 'Realisasi berupa rumus; pemetaan sumber perlu diperiksa' : ($status === 'error' ? 'Nilai realisasi perlu diperiksa di Sheets' : ''));
                    if ($status !== 'ready') $actual = null;
                    $records[] = [
                        'year'=>$year, 'month'=>$monthIndex+1, 'code'=>'NV9_'.$key.'_'.$row,
                        'title'=>$label, 'unit'=>$unit, 'target'=>$target, 'actual'=>$actual,
                        'percentage'=>null, 'status'=>$status, 'note'=>$note,
                        'source_tab'=>$tab, 'source_row'=>$row, 'team'=>$team,
                        'location'=>$location, 'category'=>$category, 'target_note'=>$targetNote,
                    ];
                }
            }
            if ($found === 0) throw new \RuntimeException('Tidak ada rincian kegiatan pada '.$tab.'. Data lama dipertahankan.');
        }
        return $records;
    }
}
