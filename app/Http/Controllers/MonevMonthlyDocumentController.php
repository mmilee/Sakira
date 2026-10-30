<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MonevMonthlyDocumentController extends Controller
{
    private const MODULES = [
        'pemantik'=>['title'=>'Monev PEMANTIK','label'=>'PEMANTIK','image'=>'sakira-pemantik-desk.png','description'=>'Pemantauan dan evaluasi kinerja program kesehatan','route'=>'pelaporan.pemantik'],
        'bappenas'=>['title'=>'Monev Bappenas','label'=>'Bappenas','image'=>'sakira-bappenas-desk.png','description'=>'Pemantauan dan evaluasi pelaksanaan rencana pembangunan','route'=>'pelaporan.bappenas.index'],
        'kemenkeu'=>['title'=>'Monev Kemenkeu','label'=>'Kemenkeu','image'=>'sakira-kemenkeu-desk.png','description'=>'Pemantauan anggaran dan kinerja keuangan','route'=>'pelaporan.kemenkeu.index'],
    ];
    private function module(string $module): array { abort_unless(isset(self::MODULES[$module]),404);return self::MODULES[$module]; }
    private function admin(Request $r): void { abort_unless($r->user() && $r->user()->can('manage-kinerja'),403,'Hanya admin yang dapat mengubah dokumen.'); }
    private function ready(): void { if(!Schema::hasTable('monev_monthly_documents')) throw ValidationException::withMessages(['pdf'=>'Penyimpanan dokumen belum tersedia. Jalankan php artisan migrate.']); }
    public function index(Request $r, string $module)
    {
        $meta=$this->module($module);
        $period=$r->validate(['year'=>'nullable|integer|between:2025,2099','month'=>'nullable|integer|between:1,12']);
        $year=(int)($period['year']??now('Asia/Makassar')->year);$month=(int)($period['month']??0);
        $legacy=[];
        if($module==='pemantik') {
            $legacy=Schema::hasTable('pemantik_documents')?DB::table('pemantik_documents')->pluck('url','year')->all():config('pemantik.links',[]);
        } elseif($module==='bappenas') $legacy=\App\Models\BappenasLink::yearlyLinks();
        elseif(Schema::hasTable('kemenkeu_links')) $legacy=DB::table('kemenkeu_links')->pluck('url','year')->all();
        $available=Schema::hasTable('monev_monthly_documents');
        $extra=$available?DB::table('monev_monthly_documents')->where('module',$module)->distinct()->pluck('year')->all():[];
        $added=Schema::hasTable('monev_monthly_years')?DB::table('monev_monthly_years')->where('module',$module)->pluck('year')->all():[];
        $years=array_unique(array_map('intval',array_merge(range(2025,2029),array_keys($legacy),$extra,$added,[$year])));sort($years);
        $documents=$available?DB::table('monev_monthly_documents')->where('module',$module)->where('year',$year)->orderBy('month')->orderBy('id')->get():collect();
        $annualUrl=$legacy[$year]??null;
        if(!is_string($annualUrl)||!preg_match('~^https://~i',$annualUrl))$annualUrl=null;
        return view('pelaporan-kinerja.monev-monthly',compact('meta','module','year','month','years','documents','annualUrl','available'));
    }
    public function year(Request $r,string $module)
    {
        $this->module($module);$this->admin($r);$this->ready();
        if ($r->input('action') === 'annual_link') {
            $data=$r->validate(['year'=>'required|integer|between:2025,2099','url'=>['nullable','url','max:2048',function($attribute,$value,$fail){if(!\App\Services\SakiraPemantikContent::validDocumentUrl($value))$fail('Gunakan tautan HTTPS Google Sheets atau Google Drive.');}]]);
            $table=['pemantik'=>'pemantik_documents','bappenas'=>'bappenas_links','kemenkeu'=>'kemenkeu_links'][$module];
            if(!Schema::hasTable($table))throw ValidationException::withMessages(['url'=>'Tabel dokumen tahunan belum tersedia.']);
            $query=DB::table($table)->where('year',$data['year']);
            $values=['url'=>$data['url']??null,'updated_at'=>now()];
            if($query->exists())$query->update($values);else DB::table($table)->insert($values+['year'=>$data['year'],'created_at'=>now()]);
            return redirect()->route(self::MODULES[$module]['route'],['year'=>$data['year']])->with('monthly_status','Tautan tahunan berhasil disimpan.');
        }
        $data=$r->validate(['year'=>'required|integer|between:2025,2099','month'=>'nullable|integer|between:1,12']);
        DB::table('monev_monthly_years')->insertOrIgnore(['module'=>$module,'year'=>$data['year'],'created_at'=>now(),'updated_at'=>now()]);
        return redirect()->route(self::MODULES[$module]['route'],['year'=>$data['year'],'month'=>$data['month']??1])->with('monthly_status','Tahun berhasil ditambahkan.');
    }
    public function save(Request $r,string $module)
    {
        $meta=$this->module($module);$this->admin($r);$this->ready();
        $data=$r->validate([
            'document_id'=>'nullable|integer|min:1','year'=>'required|integer|between:2025,2099','month'=>'required|integer|between:1,12',
            'title'=>'required|string|max:160','description'=>'nullable|string|max:1000','document_date'=>'nullable|date_format:Y-m-d',
            'pdf'=>($r->filled('document_id')?'nullable':'required').'|file|mimes:pdf|max:20480',
            'cover'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'generated_cover'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        if (!empty($data['document_date']) && substr($data['document_date'],0,7)!==sprintf('%04d-%02d',$data['year'],$data['month'])) {
            throw ValidationException::withMessages(['document_date'=>'Tanggal dokumen harus sesuai tahun dan bulan yang dipilih.']);
        }
        $existing=null;
        if(!empty($data['document_id'])) { $existing=DB::table('monev_monthly_documents')->where('id',$data['document_id'])->where('module',$module)->first();abort_unless($existing,404); }
        $paths=[];$disk=Storage::disk('local');
        try {
            $values=['module'=>$module,'year'=>$data['year'],'month'=>$data['month'],'title'=>$data['title'],'description'=>$data['description']??null,'document_date'=>$data['document_date']??null,'updated_at'=>now()];
            if($r->hasFile('pdf')) {
                $f=$r->file('pdf');$handle=fopen($f->getRealPath(),'rb');$signature=fread($handle,5);fclose($handle);
                if($signature!=='%PDF-')throw ValidationException::withMessages(['pdf'=>'Berkas harus berupa PDF yang valid.']);
                $values['pdf_path']=$f->store('sakira/monev-monthly/'.$module,'local');
                if(!$values['pdf_path'])throw new \RuntimeException('PDF gagal disimpan.');$paths[]=$values['pdf_path'];
                $values['original_name']=mb_substr(basename($f->getClientOriginalName()),0,200);
                $values['cover_path']=null;
            }
            $cover=$r->file('cover')??$r->file('generated_cover');
            if($cover){$values['cover_path']=$cover->store('sakira/monev-monthly/'.$module,'local');if(!$values['cover_path'])throw new \RuntimeException('Sampul gagal disimpan.');$paths[]=$values['cover_path'];}
            DB::transaction(function()use($values,$existing){if($existing)DB::table('monev_monthly_documents')->where('id',$existing->id)->update($values);else DB::table('monev_monthly_documents')->insert($values+['created_at'=>now()]);});
        } catch(\Throwable $e){foreach($paths as $path)$disk->delete($path);throw $e;}
        // Delete replaced files only after the record was saved successfully.
        if($existing){foreach(['pdf_path','cover_path'] as $key)if(array_key_exists($key,$values)&&$existing->$key&&$existing->$key!==$values[$key])$disk->delete($existing->$key);}
        return redirect()->route($meta['route'],['year'=>$data['year'],'month'=>$data['month']])->with('monthly_status','Dokumen berhasil disimpan.');
    }
    public function file(string $module,int $document,string $kind='pdf')
    {
        $this->module($module);abort_unless(in_array($kind,['pdf','cover'],true),404);
        abort_unless(Schema::hasTable('monev_monthly_documents'),404);
        $row=DB::table('monev_monthly_documents')->where('module',$module)->where('id',$document)->first();abort_unless($row,404);
        $path=$kind==='pdf'?$row->pdf_path:$row->cover_path;
        abort_unless($path&&str_starts_with($path,'sakira/monev-monthly/'.$module.'/')&&!str_contains($path,'..')&&Storage::disk('local')->exists($path),404);
        return response()->file(Storage::disk('local')->path($path),['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, max-age=300']);
    }
}
