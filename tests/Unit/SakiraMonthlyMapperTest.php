<?php
namespace Tests\Unit;
use App\Services\SakiraMonthlyMapper;
use PHPUnit\Framework\TestCase;

final class SakiraMonthlyMapperTest extends TestCase
{
    private function fixture(): array
    {
        $values=[];
        foreach(SakiraMonthlyMapper::TABS as $key=>$name) {
            $sheet=array_fill(0,16,[]);
            $sheet[2][1]='SEMESTER II TAHUN 2026';$sheet[5][2]='PARAMETER';$sheet[5][3]='PJ';
            foreach(SakiraMonthlyMapper::MONTH_COLUMNS as $i=>$col) $sheet[6][$col]=SakiraMonthlyMapper::MONTH_NAMES[$i];
            $sheet[12]=[1=>'A',2=>'Pelabuhan Trisakti',3=>'Status'];
            $sheet[14]=[2=>'Pengawasan Kapal'];
            $sheet[15]=[2=>'Jumlah kapal diperiksa',3=>'Timker 2',4=>1000,5=>'Kapal',6=>0,7=>80,8=>'80,96',13=>9999,22=>8888,24=>7777];
            $values[$key]=$sheet;
        }
        return [$values,$values];
    }

    public function test_maps_exact_month_columns_and_preserves_blank_zero_and_reference_target(): void
    {
        [$values,$raw]=$this->fixture();$rows=(new SakiraMonthlyMapper)->map($values,$raw,2026);
        $this->assertCount(48,$rows);
        $this->assertSame(0.0,$rows[0]['actual']);$this->assertSame('ready',$rows[0]['status']);
        $this->assertSame(80.96,$rows[2]['actual']);$this->assertNull($rows[3]['actual']);
        $this->assertSame('empty',$rows[3]['status']);$this->assertNull($rows[0]['percentage']);
        $this->assertSame(1000.0,$rows[0]['target']);$this->assertSame('Pelabuhan Trisakti',$rows[0]['location']);
        $this->assertSame('Pengawasan Kapal',$rows[0]['category']);
        $this->assertSame('NV9_TK2_16',$rows[0]['code']);
        $this->assertNotContains(9999.0,array_column($rows,'actual'));
    }

    public function test_missing_target_does_not_hide_valid_monthly_actual(): void
    {
        [$values,$raw]=$this->fixture();$values['TK2'][15][4]='isi target';
        $rows=(new SakiraMonthlyMapper)->map($values,$raw,2026);
        $this->assertSame('ready',$rows[0]['status']);$this->assertNull($rows[0]['target']);
        $this->assertSame('isi target',$rows[0]['target_note']);
    }

    public function test_formula_and_invalid_actual_are_visible_as_errors(): void
    {
        [$values,$raw]=$this->fixture();$raw['TK2'][15][6]='=SUM(G17:G18)';$values['TK2'][15][7]='#VALUE!';
        $rows=(new SakiraMonthlyMapper)->map($values,$raw,2026);
        $this->assertSame('error',$rows[0]['status']);$this->assertNull($rows[0]['actual']);
        $this->assertSame('error',$rows[1]['status']);
    }

    public function test_rejects_wrong_year_before_replacing_snapshot(): void
    {
        [$values,$raw]=$this->fixture();$this->expectException(\RuntimeException::class);
        (new SakiraMonthlyMapper)->map($values,$raw,2027);
    }

    public function test_rejects_shifted_month_headers(): void
    {
        [$values,$raw]=$this->fixture();$values['TK2'][6][15]='TOTAL';
        $this->expectException(\RuntimeException::class);(new SakiraMonthlyMapper)->map($values,$raw,2026);
    }
}
