<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class IkkKumulatifSettingsController extends Controller
{
    public function save(Request $request)
    {
        abort_unless($request->user()?->can('manage-kinerja'),403);
        $v = $request->validate([
            'year'=>'required|integer|between:2025,2100',
            'semester'=>'required|integer|in:1,2',
            'sheet_url'=>['required','string','max:2048','regex:~\Ahttps://docs\.google\.com/spreadsheets/d/([A-Za-z0-9_-]{10,100})(?:/[^\s]*)?\z~'],
            'tab'=>'required|string|max:100',
            'categories'=>'required|array|size:4',
            'categories.*.name'=>'required|string|max:50',
            'categories.*.regions'=>'required|array|size:7',
            'categories.*.regions.*.name'=>'required|string|max:150',
            'categories.*.regions.*.row'=>'required|integer|min:1|max:20000',
            'categories.*.regions.*.value_col'=>['required','string','regex:/\A[A-Z]{1,3}\z/'],
        ]);
        preg_match('~/spreadsheets/d/([A-Za-z0-9_-]+)~',$v['sheet_url'],$match);
        $id = $match[1] ?? '';
        if (!$id) return response()->json(['message'=>'ID Google Sheets tidak valid.'],422);
        if (!Schema::hasTable('ikk_kumulatif_sources')) return response()->json(['message'=>'Tabel pengaturan belum tersedia. Jalankan php artisan migrate.'],422);

        $categoryNames = ['Alat Angkut','Orang','Barang','Lingkungan'];
        $regionNames = [
            'Pelabuhan Induk – Pelabuhan Trisakti Banjarmasin',
            'Wilayah Kerja Bandara Syamsudin Noor',
            'Wilayah Kerja Kotabaru',
            'Wilayah Kerja Batulicin',
            'Wilayah Kerja Satui',
            'Wilayah Kerja Kintap',
            'Wilayah Kerja Sei Puting',
        ];
        $categories = [];
        foreach ($categoryNames as $ci=>$categoryName) {
            $mapped = [];
            foreach ($regionNames as $ri=>$regionName) {
                $input = $v['categories'][$ci]['regions'][$ri];
                $mapped[] = [
                    'name'=>$regionName,
                    'row'=>(int)$input['row'],
                    'value_col'=>strtoupper($input['value_col']),
                ];
            }
            $categories[] = ['name'=>$categoryName,'regions'=>$mapped];
        }
        $settings = ['id'=>$id,'tab'=>trim($v['tab']),'categories'=>$categories];
        DB::table('ikk_kumulatif_sources')->updateOrInsert(
            ['year'=>(int)$v['year'],'semester'=>(int)$v['semester']],
            ['settings'=>json_encode($settings,JSON_UNESCAPED_UNICODE),'updated_at'=>now(),'created_at'=>now()]
        );
        return response()->json(['message'=>'Pemetaan tujuh wilayah berhasil disimpan.']);
    }
}
