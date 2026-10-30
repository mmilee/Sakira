<?php
namespace App\Services;

/** Mapping for the supplied 2026 workbook, without writing to the workbook. */
final class SakiraNv9Period
{
    public function read(string $id): array
    {
        $xlsx = app(SakiraIkkXlsx::class);
        $sheet = $xlsx->read($id, 'Data Grafik');
        $recap = $xlsx->read($id, 'Rekap S - II');
        $indicators = [];
        foreach ([6,9,10,11,12,13,14] as $r) {
            $row = $sheet[$r - 1] ?? [];
            if (!is_string($row[1] ?? null) || trim($row[1]) === '') throw new \RuntimeException('Nama indikator pada Data Grafik belum lengkap.');
            foreach ([2,3,4] as $c) if (!isset($row[$c]) || !is_numeric($row[$c])) throw new \RuntimeException('Target, realisasi, atau capaian indikator belum lengkap di baris '.$r.'.');
            $scale = in_array($r, [6,11,12,13], true) ? 100 : 1;
            $indicators[] = ['label'=>$row[1], 'target'=>(float)$row[2]*$scale, 'actual'=>(float)$row[3]*$scale, 'achievement'=>(float)$row[4]*100];
        }
        $regions = []; $ports = [];
        $target = $recap[7][3] ?? null;
        $total = $recap[7][12] ?? null;
        if (!is_numeric($target) || !is_numeric($total)) throw new \RuntimeException('Target atau capaian keseluruhan belum tersedia pada Rekap S - II baris 8.');
        $names = ['Banjarmasin','Bandara SN','Kotabaru','Batulicin','Satui','Kintap','Sei Puting'];
        foreach (range(5,11) as $column) {
            $name = $recap[6][$column] ?? null;
            if (!is_string($name) || trim($name)==='') throw new \RuntimeException('Nama wilayah pada Rekap S - II belum lengkap.');
            $values = [];
            foreach ([11,30,86,109] as $r) {
                $value = $recap[$r-1][$column] ?? null;
                if (!is_numeric($value)) throw new \RuntimeException('Nilai absolute belum lengkap pada Rekap S - II baris '.$r.'.');
                $values[] = (float)$value;
            }
            $regions[] = ['label'=>$name,'values'=>$values];
            $actual = $recap[7][$column] ?? null;
            if (!is_numeric($actual)) throw new \RuntimeException('Capaian wilayah belum tersedia pada Rekap S - II baris 8.');
            $ports[] = ['label'=>$names[$column-5], 'target'=>(float)$target, 'achievement'=>(float)$actual*100];
        }
        return ['format'=>'sakira-nv9-2026','indicators'=>$indicators,'regions'=>$regions,'ports'=>$ports,'total'=>['label'=>'Total','target'=>(float)$target,'achievement'=>(float)$total*100]];
    }
}
