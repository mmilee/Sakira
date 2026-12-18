@extends('layouts.app')
@section('body-class', 'sakira-preview-home')
@section('content')
<link rel="stylesheet" href="{{ asset('css/sakira-dashboard-preview.css') }}?v=20261013-sasaran">
<link rel="stylesheet" href="{{ asset('css/sakira-dashboard-estetik.css') }}?v=20261014-1112">
<link rel="stylesheet" href="{{ asset('css/sakira-banner-curve-floral.css') }}?v=20261030-sharp-5">
<section class="sp-dashboard" aria-label="Pratinjau dashboard SaKiRa">
{{-- SAKIRA HOME BOTANICAL START --}}
<link rel="stylesheet" href="{{ asset('css/sakira-home-botanical.css') }}?v=20261101-home-botanical-4">
<div data-sakira-home-frame>
<header data-sakira-home-hero="botanical" id="sakira-office-banner" class="oval-welcome oval-welcome-unified oval-welcome-diagonal">
<img class="sk-home-botanical-panel" src="{{ asset('images/sakira-home-botanical-curve.svg') }}" alt="" aria-hidden="true">
<div class="sk-office-photo"><img src="{{ asset('images/bkk-kantor-tanpa-orang.jpg') }}" alt="Kantor BKK Kelas I Banjarmasin" fetchpriority="high"></div>
<svg class="sk-office-curve" viewBox="0 0 500 500" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="sk-office-green" x2="1" y2="1"><stop stop-color="#007359"/><stop offset="1" stop-color="#003e32"/></linearGradient></defs><path d="M0 0H445C400 150 500 320 490 500H0Z" fill="url(#sk-office-green)"/><path d="M285 0H425C380 150 480 320 470 500H448C456 340 355 116 285 0Z" fill="#0c785a" opacity=".28"/><path d="M423 0H445C400 150 500 320 490 500H478C490 305 389 160 423 0Z" fill="#a4ba5a" opacity=".16"/><path d="M445 0C400 150 500 320 490 500" fill="none" stroke="#e8cb7b" stroke-width="4"/></svg>
<div class="oval-banner-ornament" aria-hidden="true"></div>
<div class="oval-welcome-copy"><span>Selamat datang di</span><h1>SaKiRa</h1><p>BKK Kelas I Banjarmasin</p><div class="oval-banner-benefits"><h2>Kinerja dalam satu ruang</h2><p>Terencana, terukur, dan mudah dipantau.</p><ul><li>Dokumen tertata</li><li>Capaian terpantau</li><li>Evaluasi mudah</li></ul></div></div>
<div class="oval-conversation sakira-dialogue" data-sakira-motion="off" aria-label="Percakapan tentang SaKiRa">
<div class="oval-chat-stack">
<div class="oval-chat oval-chat-male is-speaking"><p>Hai, kamu tahu SaKiRa itu apa?</p></div>
<div class="oval-chat oval-chat-female" aria-hidden="true" hidden><p>SaKiRa adalah Sistem Akuntabilitas Kinerja Terpadu untuk membantu pengelolaan kinerja di BKK Kelas I Banjarmasin.</p></div>
</div><div class="oval-face-stack"><span class="oval-face oval-face-male is-speaking" role="img" aria-label="Karakter laki-laki"></span><span class="oval-face oval-face-female" hidden role="img" aria-label="Karakter perempuan" aria-hidden="true"></span></div>
</div>
</header>
</div>
{{-- SAKIRA HOME BOTANICAL END --}}
@include('dashboard.summary-cards')
@include('dashboard.capaian-graphs')

<section class="sp-apps sp-panel oval-apps-refined">
 <div class="sp-apps-heading"><h2>Akses Aplikasi e-Monev</h2>@can('manage-kinerja')<button type="button" class="sp-app-add" data-quick-app-add><span>＋</span> Tambah</button>@endcan</div>
 <div class="sp-app-grid">
 @foreach($quickApps as $quickApp)
  <article class="sp-app-card">
   <a class="sp-app-open" href="{{ $quickApp->url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka {{ $quickApp->name }}">
    <i class="oval-app-icon" aria-hidden="true">@include('dashboard.summary-icon',['icon'=>$quickApp->icon])</i><div><h3>{{ $quickApp->name }}</h3><p>{{ $quickApp->description }}</p></div><span class="oval-app-external">↗</span>
   </a>
   @can('manage-kinerja')
    @if($quickApp->id)<div class="sp-app-actions"><button type="button" data-quick-app-edit data-id="{{ $quickApp->id }}" data-name="{{ $quickApp->name }}" data-description="{{ $quickApp->description }}" data-url="{{ $quickApp->url }}" data-icon="{{ $quickApp->icon }}" aria-label="Ubah {{ $quickApp->name }}">✎</button></div>@endif
   @endcan
  </article>
 @endforeach
 </div>
</section>
@can('manage-kinerja')
<div class="sp-app-modal" data-quick-app-modal hidden>
 <div class="sp-app-modal-backdrop" data-quick-app-close></div>
 <section class="sp-app-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="quick-app-modal-title">
  <header class="sp-app-modal-header">
   <span class="sp-app-modal-mark" aria-hidden="true">✎</span>
   <h2 id="quick-app-modal-title">Ubah Kartu Aplikasi</h2>
   <button type="button" class="sp-app-modal-x" data-quick-app-close aria-label="Tutup">×</button>
  </header>
  <form method="POST" data-quick-app-form action="{{ route('quick-apps.store') }}">
   @csrf
   <input type="hidden" name="_method" value="POST" data-quick-app-method>
   <div class="sp-app-edit-main">
    <aside class="sp-app-icon-panel">
     <label>Ikon Aplikasi</label>
     <div class="sp-app-icon-preview" data-quick-app-preview>
      @include('dashboard.summary-icon',['icon'=>'clipboard'])
     </div>
     <button type="button" class="sp-app-change-icon" data-quick-app-change-icon>♧ &nbsp; Ganti Ikon</button>
    </aside>
    <div class="sp-app-fields">
     <label>Nama Aplikasi <b>*</b><input name="name" maxlength="100" required placeholder="Contoh: MyIntress"></label>
     <label>Deskripsi <b>*</b><input name="description" maxlength="180" required placeholder="Keterangan singkat aplikasi"></label>
     <label>Tautan (URL) <b>*</b><input name="url" type="url" maxlength="2048" required placeholder="https://"></label>
    </div>
   </div>
   <div class="sp-app-icon-chooser" data-quick-app-icon-chooser>
    <div class="sp-app-icon-chooser-title">Pilih Ikon Bawaan</div>
    <div class="sp-app-icon-options">
     @foreach(['average'=>'Grafik','coins'=>'Koin','clipboard'=>'Dokumen','trend'=>'Kinerja','heart'=>'Kesehatan','people'=>'Pengguna','ship'=>'Kapal','ports'=>'Pelabuhan','vehicles'=>'Alat angkut','goods'=>'Barang','environment'=>'Lingkungan','documents'=>'Arsip','gear'=>'Pengaturan'] as $iconKey=>$iconLabel)
      <button type="button" class="sp-app-icon-option{{ $iconKey === 'clipboard' ? ' is-selected' : '' }}" data-quick-app-icon="{{ $iconKey }}" aria-label="Ikon {{ $iconLabel }}" title="{{ $iconLabel }}">
       @include('dashboard.summary-icon',['icon'=>$iconKey])
      </button>
     @endforeach
    </div>
   </div>
   <select name="icon" data-quick-app-icon-select required aria-label="Ikon aplikasi" class="sp-app-icon-native-select">
    @foreach(['average'=>'Grafik','coins'=>'Koin','clipboard'=>'Dokumen','trend'=>'Kinerja','heart'=>'Kesehatan','people'=>'Pengguna','ship'=>'Kapal','ports'=>'Pelabuhan','vehicles'=>'Alat angkut','goods'=>'Barang','environment'=>'Lingkungan','documents'=>'Arsip','gear'=>'Pengaturan'] as $iconKey=>$iconLabel)
     <option value="{{ $iconKey }}">{{ $iconLabel }}</option>
    @endforeach
   </select>
   <footer>
    <button type="button" class="sp-app-cancel" data-quick-app-close>Batal</button>
    <button type="submit" class="sp-app-save"><span aria-hidden="true">▣</span> Simpan</button>
   </footer>
  </form>
  <div class="sp-app-modal-flourish" aria-hidden="true"></div>
 </section>
</div>
<script>
(()=>{
 const modal=document.querySelector('[data-quick-app-modal]');if(!modal)return;
 const form=modal.querySelector('[data-quick-app-form]'),method=modal.querySelector('[data-quick-app-method]'),title=modal.querySelector('#quick-app-modal-title');
 const iconSelect=modal.querySelector('[data-quick-app-icon-select]'),preview=modal.querySelector('[data-quick-app-preview]'),chooser=modal.querySelector('[data-quick-app-icon-chooser]');
 const iconButtons=[...modal.querySelectorAll('[data-quick-app-icon]')];
 const setIcon=(key)=>{const button=iconButtons.find(item=>item.dataset.quickAppIcon===key)||iconButtons[0];if(!button)return;iconSelect.value=button.dataset.quickAppIcon;preview.innerHTML=button.innerHTML;iconButtons.forEach(item=>item.classList.toggle('is-selected',item===button));};
 const open=(data)=>{
  form.reset();form.action='{{ route('quick-apps.store') }}';method.value='POST';title.textContent='Tambah Kartu Aplikasi';
  form.elements.name.value='';form.elements.description.value='';form.elements.url.value='';setIcon('average');
  if(data){form.action='{{ url('/pengaturan/kartu-aplikasi') }}/'+data.id;method.value='PUT';title.textContent='Ubah Kartu Aplikasi';form.elements.name.value=data.name||'';form.elements.description.value=data.description||'';form.elements.url.value=data.url||'';setIcon(data.icon||'documents');}
  modal.hidden=false;document.body.classList.add('sp-app-modal-open');form.elements.name.focus();
 };
 const close=()=>{modal.hidden=true;document.body.classList.remove('sp-app-modal-open');};
 document.querySelector('[data-quick-app-add]')?.addEventListener('click',()=>open());
 document.querySelectorAll('[data-quick-app-edit]').forEach(btn=>btn.addEventListener('click',()=>open(btn.dataset)));
 iconButtons.forEach(btn=>btn.addEventListener('click',()=>setIcon(btn.dataset.quickAppIcon)));
 modal.querySelector('[data-quick-app-change-icon]')?.addEventListener('click',()=>{chooser.scrollIntoView({behavior:'smooth',block:'nearest'});iconButtons[0]?.focus();});
 modal.querySelectorAll('[data-quick-app-close]').forEach(btn=>btn.addEventListener('click',close));
 document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!modal.hidden)close();});
})();
</script>
@endcan
<link rel="stylesheet" href="{{ asset('css/sakira-quick-apps.css') }}?v=20261109-compact-2">
@include('dashboard.visitor-counts')
<footer class="sp-footer"><span data-sp-period>Semester {{ ($semester ?? 1) === 1 ? 'I' : 'II' }} · {{ $year }}</span> · Ringkasan data Google Sheets</footer>
</section><script src="{{ asset('js/sakira-dashboard-preview.js') }}?v=20261013-sasaran" defer></script>
@endsection
