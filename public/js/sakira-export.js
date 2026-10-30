import {makePdf,makeZip,dataUrlBytes} from './sakira-export-core.js?v=20261026-original-style-3';
import {acquirePage,outputNodes,captureNode,allowedUrl,printMarkup,paperLayout} from './sakira-page-capture.js?v=20261026-original-style-3';

const dialog=document.getElementById('sx-dialog');
if(dialog) {
  const $=id=>document.getElementById(id),more=$('sx-more'),menu=$('sx-menu');
  document.body.append(dialog);
  const tools=more.closest('.sx-tools'),heading=document.querySelector('.sp-heading');
  const topActions=document.getElementById('oval-topbar-actions');
  if(topActions)topActions.append(tools);
  else if(heading)heading.append(tools);
  else{const row=document.createElement('div');row.className='sx-global-row';row.append(tools);document.querySelector('.sakira-page-body')?.prepend(row);}
  const create=(tag,cls,text)=>{const e=document.createElement(tag);if(cls)e.className=cls;if(text!==undefined)e.textContent=text;return e;};
  let menus=[],chosen=new Set(),outputChoices=[],outputSelected=new Set(),outputContext=null,scope='pages',format='pdf',orientation='landscape',result=[],current=0,busy=false,epoch=0;
  function menuOpen(open){menu.hidden=!open;more.setAttribute('aria-expanded',String(open));}
  more.addEventListener('click',()=>menuOpen(menu.hidden));
  $('oval-settings-menu')?.addEventListener('click',()=>{menuOpen(false);$('sk-open')?.click();});
  document.addEventListener('click',e=>{if(!e.target.closest('.sx-tools'))menuOpen(false);});
  more.addEventListener('keydown',e=>{if(e.key==='ArrowDown'){e.preventDefault();menuOpen(true);menu.querySelector('button').focus();}});
  menu.addEventListener('keydown',e=>{if(e.key==='Escape'){menuOpen(false);more.focus();}if(['ArrowDown','ArrowUp'].includes(e.key)){e.preventDefault();const b=[...menu.querySelectorAll('button')],i=b.indexOf(document.activeElement);b[(i+(e.key==='ArrowDown'?1:b.length-1))%b.length].focus();}});
  function status(text,error=false){$('sx-status').textContent=text;$('sx-status').dataset.error=String(error);}
  function selectedMenus(){return scope==='all'?menus:menus.filter(m=>chosen.has(m.id));}
  function invalidate(){result=[];current=0;status('Pilihan berubah. Klik Pratinjau.');update();}
  function update(){
    const paper=paperLayout(orientation);
    dialog.dataset.orientation=orientation;
    dialog.style.setProperty('--sx-paper-ratio',paper.mmWidth+'/'+paper.mmHeight);
    dialog.querySelector('.sx-paper').textContent='A4 · '+(orientation==='portrait'?'Potret':'Lanskap')+' · Margin 10 mm · '+(orientation==='landscape'?'Dengan sidebar':'Tanpa sidebar');
    $('sx-selection-title').textContent={all:'Seluruh halaman SaKiRa',pages:'Pilih halaman menu',outputs:'Pilih output'}[scope];
    $('sx-all-note').hidden=scope!=='all';$('sx-page-options').hidden=scope!=='pages';$('sx-output-page').hidden=scope!=='outputs';$('sx-output-list').hidden=scope!=='outputs';$('sx-all-label').hidden=scope==='all';
    const n=scope==='outputs'?outputSelected.size:chosen.size,total=scope==='outputs'?outputChoices.length:menus.length;
    $('sx-select-all').checked=n>0&&n===total;$('sx-select-all').indeterminate=n>0&&n<total;
    $('sx-count').textContent=scope==='outputs'?outputSelected.size+' output dipilih':selectedMenus().length+' dari '+menus.length+' halaman menu dipilih';
    const image=$('sx-preview-image'),empty=$('sx-preview-empty'),page=result[current];image.hidden=!page?.canvas;empty.hidden=!!page?.canvas;
    if(page){if(page.preview)image.src=page.preview;image.alt=page.label;$('sx-preview-title').textContent=page.label;if(!page.canvas)empty.textContent='Pratinjau gambar dibatasi browser. Cetak / Unduh PDF tetap dapat digunakan melalui dialog cetak.';}
    else{$('sx-preview-title').textContent='Pratinjau hasil cetak';empty.textContent='Klik Pratinjau untuk memeriksa hasil, atau langsung Cetak / Unduh.';}
    $('sx-preview-count').textContent=result.length?(current+1)+' / '+result.length:'0 halaman cetak';
    $('sx-prev').disabled=busy||current===0;$('sx-next').disabled=busy||current>=result.length-1;
    const hasSelection=scope==='outputs'?outputSelected.size>0:selectedMenus().length>0;
    $('sx-print').disabled=$('sx-download').disabled=busy||!hasSelection;
    $('sx-download').textContent=format==='pdf'?'Unduh PDF':result.length>1?'Unduh '+format.toUpperCase()+' (ZIP)':'Unduh '+format.toUpperCase();
    $('sx-prepare').disabled=busy||(scope==='outputs'?!outputSelected.size:!selectedMenus().length);
    $('sx-load-outputs').disabled=busy;
    dialog.querySelectorAll('input,select').forEach(n=>n.disabled=busy);
    dialog.setAttribute('aria-busy',String(busy));
    $('sx-hint').textContent=scope==='all'?'Semua halaman menu utama disertakan.':scope==='pages'?'Hanya halaman menu yang dicentang disertakan.':'Hanya output yang dicentang disertakan.';
  }
  function getMenus(){
    const found=[];
    document.querySelectorAll('#sakira-sidebar nav a').forEach((a,i)=>{
      const u=allowedUrl(a.href),label=a.querySelector('span:last-child')?.textContent.trim()||a.textContent.trim();
      if(!found.some(m=>m.url===u.href))found.push({id:'menu-'+i,label,url:u.href});
    });
    let active=found.find(m=>new URL(m.url).pathname===location.pathname);
    if(!active && ['/','/dashboard'].includes(location.pathname))active=found.find(m=>m.label==='Beranda');
    if(active){active.url=location.href;active.current=true;}
    else{const label=document.querySelector('.sakira-page-body h1')?.textContent.replace(/\s+/g,' ').trim()||'Halaman saat ini';active={id:'current',label:label+' (halaman saat ini)',url:location.href,current:true};found.push(active);}
    return found;
  }
  function listMenus(){
    $('sx-page-list').replaceChildren();$('sx-page-source').replaceChildren();
    for(const item of menus){
      const label=create('label','sx-output'),body=create('span'),box=create('input');box.type='checkbox';box.value=item.id;box.checked=chosen.has(item.id);
      body.append(create('strong','',item.label),create('small','',item.current?'Halaman yang sedang dibuka':'Isi halaman menu SaKiRa'));
      box.addEventListener('change',()=>{box.checked?chosen.add(item.id):chosen.delete(item.id);invalidate();});label.append(create('span','sx-output-icon','▤'),body,box);$('sx-page-list').append(label);
      const option=create('option','',item.label);option.value=item.id;option.selected=!!item.current;$('sx-page-source').append(option);
    }
    const list=create('ul','sx-all-list');menus.forEach(m=>list.append(create('li','',m.label)));$('sx-all-note').replaceChildren(document.createTextNode('Isi seluruh halaman menu berikut akan disertakan:'),list);
  }
  function open(mode){
    menuOpen(false);epoch++;menus=getMenus();chosen=new Set(menus.filter(m=>m.current).map(m=>m.id));scope='pages';format=['png','jpg'].includes(mode)?mode:'pdf';result=[];current=0;busy=false;outputChoices=[];outputSelected.clear();
    $('sx-output-list').replaceChildren();listMenus();dialog.querySelectorAll('[name=sx-scope]').forEach(n=>n.checked=n.value===scope);dialog.querySelectorAll('[name=sx-format]').forEach(n=>n.checked=n.value===format);
    status('Pilih halaman, lalu langsung klik Cetak atau Unduh. Pratinjau disiapkan otomatis.');update();dialog.showModal();document.body.classList.add('sx-modal-open');
  }
  document.querySelectorAll('[data-sx-open]').forEach(b=>b.addEventListener('click',()=>open(b.dataset.sxOpen)));
  dialog.querySelectorAll('[data-sx-close]').forEach(b=>b.addEventListener('click',()=>dialog.close()));
  dialog.addEventListener('close',()=>{epoch++;outputContext?.release();outputContext=null;result=[];busy=false;document.body.classList.remove('sx-modal-open');more.focus();});
  dialog.querySelectorAll('[name=sx-scope]').forEach(n=>n.addEventListener('change',()=>{scope=n.value;invalidate();if(scope==='outputs'&&!outputChoices.length)status('Pilih halaman sumber lalu klik Tampilkan output.');}));
  dialog.querySelectorAll('[name=sx-format]').forEach(n=>n.addEventListener('change',()=>{format=n.value;update();}));
  dialog.querySelectorAll('[name=sx-orientation]').forEach(n=>n.addEventListener('change',()=>{orientation=n.value;invalidate();}));
  $('sx-page-source').addEventListener('change',()=>{outputContext?.release();outputContext=null;outputChoices=[];outputSelected.clear();$('sx-output-list').replaceChildren();invalidate();status('Klik Tampilkan output untuk halaman sumber ini.');});
  $('sx-select-all').addEventListener('change',e=>{
    if(scope==='outputs'){outputSelected=new Set(e.target.checked?outputChoices.map(o=>o.id):[]);$('sx-output-list').querySelectorAll('input').forEach(b=>b.checked=outputSelected.has(b.value));}
    else{chosen=new Set(e.target.checked?menus.map(m=>m.id):[]);$('sx-page-list').querySelectorAll('input').forEach(b=>b.checked=chosen.has(b.value));}invalidate();
  });
  $('sx-load-outputs').addEventListener('click',async()=>{
    const token=epoch;busy=true;invalidate();status('Memuat daftar output…');
    let acquired=null;
    try{
      const item=menus.find(m=>m.id===$('sx-page-source').value);acquired=await acquirePage(item);
      if(token!==epoch){acquired.release();return;}
      outputContext?.release();outputContext=acquired;acquired=null;outputChoices=outputNodes(outputContext.doc);
      if(!outputChoices.length){const node=outputContext.doc.querySelector('.sakira-page-body');outputChoices=[{id:'whole-page',node,title:'Isi halaman '+item.label}];}
      outputSelected=new Set(outputChoices.map(o=>o.id));$('sx-output-list').replaceChildren();
      for(const item of outputChoices){const label=create('label','sx-output'),box=create('input');box.type='checkbox';box.value=item.id;box.checked=true;box.addEventListener('change',()=>{box.checked?outputSelected.add(item.id):outputSelected.delete(item.id);invalidate();});label.append(create('span','',item.title),box);$('sx-output-list').append(label);}
      status('Centang output yang diinginkan, lalu klik Pratinjau.');
    }catch(err){if(token===epoch)status(err.message,true);acquired?.release();}
    finally{if(token===epoch){busy=false;update();}}
  });
  async function prepareReport(){
    if(busy)return;const token=epoch;busy=true;result=[];update();
    try{
      const prepared=[];
      if(scope==='outputs'){
        if(!outputContext)throw new Error('Tampilkan daftar output lebih dahulu.');
        const selected=outputChoices.filter(o=>outputSelected.has(o.id));
        for(const [i,o]of selected.entries()){status('Menyiapkan output '+(i+1)+' dari '+selected.length+'…');prepared.push(...await captureNode(outputContext,o.node,o.title,o.id,orientation));if(token!==epoch)return;}
      }else{
        const selected=selectedMenus();
        for(const [i,item]of selected.entries()){
          status('Menyiapkan '+item.label+' ('+(i+1)+'/'+selected.length+')…');
          const context=await acquirePage(item);
          try{prepared.push(...await captureNode(context,context.doc.querySelector('.sakira-page-body'),item.label,item.id,orientation));}
          finally{context.release();}if(token!==epoch)return;
        }
      }
      if(token!==epoch)return;
      result=prepared;current=0;
      for(const p of result){if(!p.canvas)continue;const c=document.createElement('canvas');c.width=orientation==='portrait'?840:1188;c.height=orientation==='portrait'?1188:840;c.getContext('2d').drawImage(p.canvas,0,0,c.width,c.height);p.preview=c.toDataURL('image/png');}
      const notes=[...new Set(result.flatMap(p=>p.notes))];status(result.length+' halaman cetak siap.'+(notes.length?' '+notes.join(' '):''));
    }catch(err){if(token===epoch){result=[];status('Belum dapat menyiapkan laporan: '+err.message+' Coba satu halaman atau per output.',true);console.error(err);}}
    finally{if(token===epoch){busy=false;update();}}
  }
  $('sx-prepare').addEventListener('click',prepareReport);
  $('sx-prev').addEventListener('click',()=>{current=Math.max(0,current-1);update();});$('sx-next').addEventListener('click',()=>{current=Math.min(result.length-1,current+1);update();});
  function save(blob,name){const url=URL.createObjectURL(blob),a=create('a');a.href=url;a.download=name;document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),60000);}
  $('sx-download').addEventListener('click',async()=>{
    if(busy)return;
    if(!result.length){await prepareReport();if(!result.length)return;}
    busy=true;update();status('Menyiapkan berkas unduhan…');
    try{
      await new Promise(resolve=>requestAnimationFrame(resolve));const pages=[...result],base='SaKiRa-'+new Date().toISOString().slice(0,10);
      if(pages.some(p=>!p.canvas)){
        if(format!=='pdf')throw new Error('Browser membatasi penyalinan gambar. Pilih PDF atau Cetak untuk bagian ini.');
        printPages(pages);status('Pilih Simpan sebagai PDF / Save to PDF pada dialog cetak yang terbuka.');return;
      }
      if(format==='pdf')save(new Blob([makePdf(pages.map(p=>({data:dataUrlBytes(p.canvas.toDataURL('image/jpeg',1)),width:p.canvas.width,height:p.canvas.height})),pages[0].canvas.width,pages[0].canvas.height)],{type:'application/pdf'}),base+'.pdf');
      else if(pages.length===1){const blob=await new Promise(resolve=>pages[0].canvas.toBlob(resolve,format==='jpg'?'image/jpeg':'image/png',1));if(!blob)throw new Error('Gambar belum dapat dibuat.');save(blob,base+'.'+format);}
      else{const files=pages.map((p,i)=>({name:base+'-'+String(i+1).padStart(3,'0')+'-'+p.label.replace(/[^a-z0-9]+/gi,'-').slice(0,70)+'.'+format,data:dataUrlBytes(p.canvas.toDataURL(format==='jpg'?'image/jpeg':'image/png',1))}));save(new Blob([makeZip(files)],{type:'application/zip'}),base+'-'+format.toUpperCase()+'.zip');}
      status('Berkas siap. Periksa daftar unduhan browser.');
    }catch(err){status('Unduhan gagal: '+err.message,true);}finally{busy=false;update();}
  });
  $('sx-print').addEventListener('click',async()=>{
    if(busy)return;
    if(!result.length){await prepareReport();if(!result.length)return;}
    printPages(result);
  });
  function printPages(pages){
    const frame=create('iframe');frame.title='Laporan SaKiRa';const paper=paperLayout(orientation);frame.style.cssText='position:fixed;left:-14000px;width:'+Math.ceil(paper.mmWidth*96/25.4)+'px;height:'+Math.ceil(paper.mmHeight*96/25.4)+'px;border:0';
    frame.onload=async()=>{try{await Promise.all([...frame.contentDocument.images].map(i=>i.decode()));frame.contentWindow.addEventListener('afterprint',()=>setTimeout(()=>frame.remove(),1000),{once:true});frame.contentWindow.focus();frame.contentWindow.print();}catch(err){frame.remove();status(err.message,true);}};
    frame.srcdoc=printMarkup(pages,orientation);
    document.body.append(frame);setTimeout(()=>frame.remove(),300000);
  }
}
