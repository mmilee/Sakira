<?php
namespace App\Services;
use InvalidArgumentException;

final class SakiraSummaryMath
{
    public static function column(string $column): int
    {
        $n = 0;
        foreach (str_split(strtoupper($column)) as $c) $n = $n * 26 + ord($c) - 64;
        if ($n < 1 || $n > 52) throw new InvalidArgumentException('Kolom harus A sampai AZ.');
        return $n - 1;
    }

    public static function number($raw, string $format = 'id'): ?float
    {
        if (is_int($raw) || is_float($raw)) return is_finite((float)$raw) ? (float)$raw : null;
        $v = trim(str_replace(["\xC2\xA0", ' '], '', (string) $raw));
        if ($v === '' || $v === '—' || $v === '-') return null;
        // Pembacaan Google API memakai FORMATTED_VALUE; format Indonesia eksplisit.
        $v = rtrim($v, '%');
        if ($format === 'en') $v = str_replace(',', '', $v);
        elseif (strpos($v, ',') !== false) $v = str_replace(',', '.', str_replace('.', '', $v));
        elseif (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $v)) $v = str_replace('.', '', $v);
        if (!is_numeric($v)) throw new InvalidArgumentException('Ada isi bukan angka pada rentang nilai. Pilih baris data tanpa judul/subtotal.');
        $n = (float) $v;
        if (!is_finite($n)) throw new InvalidArgumentException('Nilai angka tidak valid.');
        return $n;
    }

    private static function selectedValues(array $rows, array $m, int $year, int $month): array
    {
        if (!preg_match('/^([A-Z]{1,2})([1-9][0-9]*):([A-Z]{1,2})([1-9][0-9]*)$/', $m['range'], $a) || $a[1] !== $a[3] || (int)$a[2] > (int)$a[4] || (int)$a[4] > 20000) {
            throw new InvalidArgumentException('Rentang harus satu kolom, misalnya H3:H100, maksimal baris 20000.');
        }
        $col = self::column($a[1]); $values = [];
        $months = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];
        for ($r = (int)$a[2] - 1; $r < (int)$a[4]; $r++) {
            if (in_array($r + 1, array_map('intval', explode(',', (string)($m['exclude_rows'] ?? ''))), true)) continue;
            $row = $rows[$r] ?? [];
            if (!empty($m['year_column']) && trim((string)($row[self::column($m['year_column'])] ?? '')) !== (string)$year) continue;
            if ($month && !empty($m['month_column'])) {
                $value = strtolower(trim((string)($row[self::column($m['month_column'])] ?? '')));
                if (!((ctype_digit($value) && (int)$value === $month) || $value === $months[$month - 1])) continue;
            }
            $value = self::number($row[$col] ?? '', $m['number_format'] ?? 'id');
            if ($value !== null) $values[] = $value;
        }
        return $values;
    }

    private static function documentValues(array $rows, array $m, int $year, int $month): array
    {
        if (!preg_match('/^([A-Z]{1,2})([1-9][0-9]*):([A-Z]{1,2})([1-9][0-9]*)$/', $m['range'], $a)) throw new InvalidArgumentException('Isi rentang tabel, misalnya F15:L22.');
        if ($a[1] === $a[3]) return self::selectedValues($rows, $m, $year, $month);
        $left = self::column($a[1]); $right = self::column($a[3]);
        if ($right - $left !== 6 || (int)$a[2] > (int)$a[4] || (int)$a[4] > 20000) throw new InvalidArgumentException('Pilih tepat 7 kolom wilker, misalnya F15:L22, tanpa kolom TOTAL.');
        $skip = array_filter(array_map('intval', explode(',', (string)($m['exclude_rows'] ?? ''))));
        $totals = array_fill(0, 7, 0.0); $found = array_fill(0, 7, false);
        $months = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];
        for ($rowNumber = (int)$a[2]; $rowNumber <= (int)$a[4]; $rowNumber++) {
            if (in_array($rowNumber, $skip, true)) continue;
            $row = $rows[$rowNumber - 1] ?? [];
            if (!empty($m['year_column']) && trim((string)($row[self::column($m['year_column'])] ?? '')) !== (string)$year) continue;
            if ($month && !empty($m['month_column'])) {
                $period = strtolower(trim((string)($row[self::column($m['month_column'])] ?? '')));
                if (!((ctype_digit($period) && (int)$period === $month) || $period === $months[$month - 1])) continue;
            }
            for ($c = 0; $c < 7; $c++) {
                $number = self::number($row[$left + $c] ?? '', $m['number_format'] ?? 'id');
                if ($number !== null) { $totals[$c] += $number; $found[$c] = true; }
            }
        }
        if (in_array(false, $found, true)) throw new InvalidArgumentException('Ada kolom wilker tanpa angka. Isi 0 jika tidak ada dokumen, lalu periksa rentang tabel.');
        return $totals;
    }

    private static function singleCell(array $m): bool
    {
        return preg_match('/^([A-Z]{1,2}[1-9][0-9]*):\\1$/', $m['range'] ?? '') === 1;
    }

    public static function wilkerBreakdown(array $rows, array $m, int $year, int $month): array
    {
        if (self::singleCell($m)) return []; // A total cell has no wilker breakdown.
        $values = self::documentValues($rows, $m, $year, $month);
        if (count($values) !== 7) throw new InvalidArgumentException('Rincian dokumen memerlukan tepat 7 nilai wilker.');
        $names = ['Banjarmasin','Bandara SN','Kotabaru','Batulicin','Satui','Kintap','Sei Puting'];
        return array_map(static function ($name, $value) { return ['name'=>$name,'value'=>$value]; }, $names, $values);
    }

    public static function aggregate(array $rows, array $m, int $year, int $month): ?float
    {
        if ($m['operation'] === 'sum7' && self::singleCell($m)) {
            $m['exclude_rows'] = ''; // A directly selected total must not be skipped.
            $values = self::selectedValues($rows, $m, $year, $month);
            return $values[0] ?? null;
        }
        $values = $m['operation'] === 'sum7' ? self::documentValues($rows, $m, $year, $month) : self::selectedValues($rows, $m, $year, $month);
        if (!$values) return null;
        if ($m['operation'] === 'sum7') {
            if (count($values) !== 7) throw new InvalidArgumentException('Dokumen kesehatan memerlukan tepat 7 angka, satu total untuk setiap wilker. Isi 0 jika tidak ada dokumen. Jangan sertakan baris total gabungan.');
            return array_sum($values);
        }
        if ($m['operation'] === 'average7') {
            if (count($values) !== 7) throw new InvalidArgumentException('Rata-rata memerlukan tepat 7 angka capaian indikator untuk periode ini.');
            return array_sum($values) / 7;
        }
        if ($m['operation'] === 'value') {
            if (count($values) !== 1) throw new InvalidArgumentException('Mode Nilai tunggal harus menghasilkan tepat satu angka.');
            return $values[0];
        }
        return array_sum($values);
    }
}
