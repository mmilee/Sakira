(() => {
'use strict';
const root=document.querySelector('[data-mm-root]');if(!root)return;
const picker=root.querySelector('.mm-month');
document.addEventListener('click',e=>{if(picker&&!picker.contains(e.target))picker.open=false;});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&picker)picker.open=false;});
root.querySelectorAll('[data-mm-open]').forEach(b=>b.addEventListener('click',()=>document.getElementById(b.dataset.mmOpen)?.showModal()));
root.querySelectorAll('[data-mm-close]').forEach(b=>b.addEventListener('click',()=>b.closest('dialog').close()));
root.querySelectorAll('dialog').forEach(d=>d.addEventListener('click',e=>{if(e.target!==d)return;const r=d.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)d.close();}));
const monthGroups=[...root.querySelectorAll('.mm-month-group')];
monthGroups.forEach(group=>group.addEventListener('toggle',()=>{if(group.open)monthGroups.forEach(other=>{if(other!==group)other.open=false;});}));
const chat=root.querySelector('[data-mm-conversation]');
if(chat){let female=false;let timer;function draw(){chat.querySelector('.mm-male').classList.toggle('is-speaking',!female);chat.querySelector('.mm-female').classList.toggle('is-speaking',female);chat.querySelector('.mm-speech p').textContent=female?chat.dataset.female:chat.dataset.male;}function schedule(){clearTimeout(timer);if(!document.hidden)timer=setTimeout(()=>{female=!female;draw();schedule();},6500);}document.addEventListener('visibilitychange',schedule);draw();schedule();}
const form=document.getElementById('mm-document-form'),dialog=document.getElementById('mm-document-dialog');if(!form)return;
let objectUrl,task=Promise.resolve(),generation=0;
const field=n=>form.elements.namedItem(n),status=form.querySelector('.mm-form-status'),preview=form.querySelector('.mm-cover-preview');
function clearPreview(){if(objectUrl)URL.revokeObjectURL(objectUrl);objectUrl=null;preview.hidden=true;field('generated_cover').value='';}
function previewFile(file,text){if(objectUrl)URL.revokeObjectURL(objectUrl);objectUrl=URL.createObjectURL(file);preview.querySelector('img').src=objectUrl;preview.querySelector('small').textContent=text;preview.hidden=false;}

// Render halaman pertama PDF sebagai sampul cadangan jika file sampul belum ada
// atau URL sampul lama mengarah ke file yang sudah tidak tersedia.
let pdfModulePromise;
function loadPdfJs(){
 if(!pdfModulePromise){
  pdfModulePromise=(async()=>{
   const moduleUrl=new URL(root.dataset.pdfModule,document.baseURI).href;
   const workerUrl=new URL(root.dataset.pdfWorker,document.baseURI).href;
   const lib=await import(moduleUrl);
   if(typeof lib.getDocument!=='function')throw new Error('PDF.js tidak menyediakan getDocument.');
   lib.GlobalWorkerOptions.workerSrc=workerUrl;
   return lib;
  })();
 }
 return pdfModulePromise;
}
async function renderDocumentCover(img){
 if(!img||img.dataset.coverRendered==='1'||img.dataset.coverRendering==='1')return;
 const pdfUrl=img.dataset.pdfUrl;
 if(!pdfUrl)return;
 img.dataset.coverRendering='1';
 try{
  const lib=await loadPdfJs();
  const response=await fetch(pdfUrl,{credentials:'same-origin',cache:'no-store'});
  if(!response.ok)throw new Error('PDF tidak dapat dibaca (HTTP '+response.status+').');
  const bytes=new Uint8Array(await response.arrayBuffer());
  const pdf=await lib.getDocument({data:bytes,isEvalSupported:false}).promise;
  try{
   const page=await pdf.getPage(1);
   const natural=page.getViewport({scale:1});
   const viewport=page.getViewport({scale:Math.min(1.5,600/natural.width,900/natural.height)});
   const canvas=document.createElement('canvas');
   canvas.width=Math.ceil(viewport.width);canvas.height=Math.ceil(viewport.height);
   const context=canvas.getContext('2d');
   if(!context)throw new Error('Canvas tidak tersedia pada browser.');
   await page.render({canvasContext:context,viewport,background:'#ffffff'}).promise;
   img.onload=()=>{img.dataset.coverRendered='1';img.dataset.coverRendering='0';};
   img.src=canvas.toDataURL('image/jpeg',.88);
  }finally{try{await pdf.destroy();}catch{}}
 }catch(error){
  img.dataset.coverRendering='0';
  img.dataset.coverFailed='1';
  console.warn('Sampul PDF gagal dirender:',error);
 }
}
function prepareMonthCovers(group){
 group.querySelectorAll('.mm-cover img').forEach(img=>{
  if(img.dataset.coverBound==='1')return;
  img.dataset.coverBound='1';
  img.addEventListener('error',()=>renderDocumentCover(img));
  if(img.dataset.coverNeedsRender==='1')renderDocumentCover(img);
 });
}
monthGroups.forEach(group=>{
 group.addEventListener('toggle',()=>{if(group.open){monthGroups.forEach(other=>{if(other!==group)other.open=false;});prepareMonthCovers(group);}});
 if(group.open)prepareMonthCovers(group);
});
function open(edit,chosenMonth){++generation;form.reset();clearPreview();status.textContent='';field('document_id').value=edit?.dataset.id||'';field('year').value=root.dataset.year;field('month').value=chosenMonth||edit?.dataset.month||root.querySelector('.mm-month-group[open]')?.dataset.mmMonth||'';field('document_date').value=edit?.dataset.date||'';field('title').value=edit?.dataset.title||'';field('description').value=edit?.dataset.description||'';field('pdf').required=!edit;document.getElementById('mm-dialog-title').textContent=edit?'Ubah Dokumen & Sampul':'Tambah Dokumen PDF';dialog.showModal();field('title').focus();}
root.querySelectorAll('[data-mm-add]').forEach(b=>b.addEventListener('click',()=>open(null,b.dataset.month)));
root.querySelectorAll('[data-mm-edit]').forEach(b=>b.addEventListener('click',()=>open(b)));

field('pdf').addEventListener('change',()=>{
 const file=field('pdf').files[0],serial=++generation;field('generated_cover').value='';
 if(!file){clearPreview();return;}
 if(file.size>20*1024*1024){field('pdf').value='';status.textContent='Pilih PDF berukuran maksimal 20 MB.';return;}
 status.textContent='Menyiapkan sampul halaman pertama…';
 task=(async()=>{let pdf;
  try{
   const moduleUrl=new URL(root.dataset.pdfModule,document.baseURI).href;
   const workerUrl=new URL(root.dataset.pdfWorker,document.baseURI).href;
   const lib=await import(moduleUrl);
   if(typeof lib.getDocument!=='function') throw new Error('PDF.js tidak berhasil dimuat dari '+moduleUrl);
   lib.GlobalWorkerOptions.workerSrc=workerUrl;
   pdf=await lib.getDocument({data:new Uint8Array(await file.arrayBuffer()),isEvalSupported:false}).promise;
   const page=await pdf.getPage(1),natural=page.getViewport({scale:1});const view=page.getViewport({scale:Math.min(1.5,600/natural.width,900/natural.height)});
   const canvas=document.createElement('canvas');canvas.width=Math.ceil(view.width);canvas.height=Math.ceil(view.height);
   const context=canvas.getContext('2d');
   if(!context) throw new Error('Browser tidak dapat membuat canvas untuk sampul PDF.');
   await page.render({canvasContext:context,viewport:view,background:'#ffffff'}).promise;
   const blob=await new Promise((resolve,reject)=>canvas.toBlob(b=>b?resolve(b):reject(new Error('Gagal membuat gambar sampul dari halaman pertama PDF.')),'image/jpeg',.86));
   if(serial!==generation||!blob)return;
   const image=new File([blob],'sampul-pdf.jpg',{type:'image/jpeg'}),dt=new DataTransfer();dt.items.add(image);field('generated_cover').files=dt.files;
   previewFile(image,'Halaman pertama PDF');
   status.textContent='PDF siap disimpan.';
  }catch(e){if(serial===generation){clearPreview();status.textContent='Sampul otomatis gagal dibuat: '+(e?.message||'PDF.js tidak dapat membaca PDF.');}}
  finally{try{await pdf?.destroy();}catch{}}
 })();
});
let submitting=false;
form.addEventListener('submit',async e=>{
 e.preventDefault();
 if(submitting||!form.reportValidity())return;
 const replacingPdf=!!field('pdf').files?.length;
 submitting=true;
 const button=form.querySelector('[type=submit]');
 button.disabled=true;
 status.textContent=replacingPdf?'Membuat sampul dari halaman pertama PDF…':'Menyimpan dokumen…';
 try {
   // Do not send a newly uploaded/replacement PDF until its first-page cover is ready.
   await task;
   if(replacingPdf && !field('generated_cover').files?.length) {
     throw new Error('Sampul otomatis belum berhasil dibuat. Periksa PDF.js atau coba PDF lain.');
   }
   status.textContent='Menyimpan dokumen…';
   HTMLFormElement.prototype.submit.call(form);
 } catch(error) {
   submitting=false;
   button.disabled=false;
   status.textContent=error?.message || 'Sampul otomatis gagal dibuat. PDF belum disimpan agar dokumen tidak kehilangan sampul.';
 }
});
})();
