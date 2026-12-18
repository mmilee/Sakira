<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class SakiraQuickAppController extends Controller {
 private const ICONS=['average','coins','clipboard','trend','heart','people','ship','ports','vehicles','goods','environment','documents','gear'];
 public function store(Request $request): RedirectResponse { $data=$this->validated($request); $data['sort_order']=(int)DB::table('sakira_quick_apps')->max('sort_order')+1; DB::table('sakira_quick_apps')->insert($data+['created_at'=>now(),'updated_at'=>now()]); return redirect()->route('dashboard')->with('status','Kartu aplikasi berhasil ditambahkan.'); }
 public function update(Request $request,int $id): RedirectResponse { $data=$this->validated($request); DB::table('sakira_quick_apps')->where('id',$id)->update($data+['updated_at'=>now()]); return redirect()->route('dashboard')->with('status','Kartu aplikasi berhasil diperbarui.'); }
 public function destroy(int $id): RedirectResponse { DB::table('sakira_quick_apps')->where('id',$id)->delete(); return redirect()->route('dashboard')->with('status','Kartu aplikasi berhasil dihapus.'); }
 private function validated(Request $request): array { return $request->validate(['name'=>['required','string','max:100'],'description'=>['required','string','max:180'],'url'=>['required','url','max:2048'],'icon'=>['required',Rule::in(self::ICONS)]]); }
}
