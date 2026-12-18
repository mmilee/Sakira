<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

final class SakiraCapaianCellMapper
{
    private const GROUPS = ['entry','ports','management'];

    public function emptyMapping(): array { return ['entry'=>[],'ports'=>[],'management'=>[]]; }

    public function mapping(int $year,int $semester): array {
        if (!Schema::hasTable('capaian_cell_mappings')) return $this->emptyMapping();
        $row=DB::table('capaian_cell_mappings')->where('year',$year)->where('semester',$semester)->first();
        $data=$row?json_decode($row->mappings,true):null;
        return is_array($data)?array_replace($this->emptyMapping(),$data):$this->emptyMapping();
    }

    public function save(int $year,int $semester,array $mapping): void {
        $clean=$this->emptyMapping();
        foreach(self::GROUPS as $group) foreach(($mapping[$group]??[]) as $item) {
            $clean[$group][]=[
                'name_cell'=>strtoupper(trim((string)$item['name_cell'])),
                'target_cell'=>strtoupper(trim((string)$item['target_cell'])),
                'actual_cell'=>strtoupper(trim((string)$item['actual_cell'])),
                'achievement_cell'=>strtoupper(trim((string)$item['achievement_cell'])),
            ];
        }
        $now=now();
        $exists = DB::table('capaian_cell_mappings')->where('year',$year)->where('semester',$semester)->exists();
        $values = ['mappings'=>json_encode($clean,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),'updated_at'=>$now];
        if (!$exists) $values['created_at'] = $now;
        DB::table('capaian_cell_mappings')->updateOrInsert(['year'=>$year,'semester'=>$semester],$values);
        Cache::forget($this->key($year,$semester));
    }

    public static function validCell(string $cell): bool {
        return (bool)preg_match('/\A[A-Z]{1,3}[1-9][0-9]{0,6}\z/D',strtoupper(trim($cell)));
    }

    public function read(int $year,int $semester,string $id,string $tab): ?array {
        $map=$this->mapping($year,$semester);
        if(!$map['entry']&&!$map['ports']&&!$map['management']) return null;

        // Jangan cache isi sel: tombol Perbarui data harus selalu membaca nilai terbaru.
        $ranges=[];
        foreach(self::GROUPS as $group) foreach($map[$group] as $i=>$item) foreach(['name_cell','target_cell','actual_cell','achievement_cell'] as $field){
            $cell=strtoupper(trim((string)($item[$field]??'')));
            if(!self::validCell($cell)) throw new RuntimeException("Referensi {$field} pada {$group} baris ".($i+1)." tidak valid.");
            $ranges[]="'".str_replace("'","''",$tab)."'!".$cell;
        }

        $values=app(SakiraSheetsClient::class)->read($ranges,'FORMATTED_VALUE',$id);
        $cursor=0;$out=['format'=>'sakira-cell-mapping','entry'=>[],'ports'=>[],'management'=>[]];
        foreach(self::GROUPS as $group) foreach($map[$group] as $item){
            $v=[];
            for($n=0;$n<4;$n++){$v[]=$values[$cursor][0][0]??null;$cursor++;}
            $label=trim((string)($v[0]??''));
            $row=['label'=>$label,'target'=>$this->num($v[1]),'actual'=>$this->num($v[2]),'achievement'=>$this->num($v[3])];
            $out[$group][]=$row;
        }
        return $out;
    }

    private function num(mixed $value): ?float {
        if ($value === null || $value === '') return null;
        if (is_int($value) || is_float($value)) return (float)$value;

        $value = trim(str_replace(["\xc2\xa0", ' '], '', (string)$value));
        if ($value === '' || $value === '-' || $value === '—') return null;
        // Nilai dari FORMATTED_VALUE bisa berupa "1.234,56", "1,234.56", atau "131,58%".
        $value = str_replace('%', '', $value);
        $value = preg_replace('/[^0-9,.+-]/u', '', $value);
        if ($value === '' || !preg_match('/^[+-]?[0-9.,]+$/', $value)) return null;

        $comma = strrpos($value, ',');
        $dot = strrpos($value, '.');
        if ($comma !== false && $dot !== false) {
            if ($comma > $dot) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($comma !== false) {
            $value = str_replace(',', '.', $value);
        } elseif (substr_count($value, '.') > 1) {
            $parts = explode('.', $value);
            $decimal = array_pop($parts);
            $value = implode('', $parts).'.'.$decimal;
        }
        return is_numeric($value) ? (float)$value : null;
    }

}
