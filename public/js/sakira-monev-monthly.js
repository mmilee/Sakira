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
function open(edit,chosenMonth){++generation;form.reset();clearPreview();status.textContent='';field('document_id').value=edit?.dataset.id||'';field('year').value=root.dataset.year;field('month').value=chosenMonth||edit?.dataset.month||root.querySelector('.mm-month-group[open]')?.dataset.mmMonth||'';field('document_date').value=edit?.dataset.date||'';field('title').value=edit?.dataset.title||'';field('description').value=edit?.dataset.description||'';field('pdf').required=!edit;document.getElementById('mm-dialog-title').textContent=edit?'Ubah Dokumen & Sampul':'Tambah Dokumen PDF';dialog.showModal();field('title').focus();}
root.querySelectorAll('[data-mm-add]').forEach(b=>b.addEventListener('click',()=>open(null,b.dataset.month)));
root.querySelectorAll('[data-mm-edit]').forEach(b=>b.addEventListener('click',()=>open(b)));
field('cover').addEventListener('change',()=>{const f=field('cover').files[0];if(f)previewFile(f,'Sampul pilihanmu');else if(!field('pdf').files.length)clearPreview();});
field('pdf').addEventListener('change',()=>{
 const file=field('pdf').files[0],serial=++generation;field('generated_cover').value='';
 if(!file){if(!field('cover').files.length)clearPreview();return;}
 if(file.size>20*1024*1024){field('pdf').value='';status.textContent='Pilih PDF berukuran maksimal 20 MB.';return;}
 status.textContent='Menyiapkan sampul halaman pertama…';
 task=(async()=>{let pdf;
  try{
   const lib=await import(root.dataset.pdfModule);lib.GlobalWorkerOptions.workerSrc=root.dataset.pdfWorker;
   pdf=await lib.getDocument({data:new Uint8Array(await file.arrayBuffer()),isEvalSupported:false}).promise;
   const page=await pdf.getPage(1),natural=page.getViewport({scale:1});const view=page.getViewport({scale:Math.min(1.5,600/natural.width,900/natural.height)});
   const canvas=document.createElement('canvas');canvas.width=Math.ceil(view.width);canvas.height=Math.ceil(view.height);
   await page.render({canvasContext:canvas.getContext('2d'),viewport:view,background:'#ffffff'}).promise;
   const blob=await new Promise(resolve=>canvas.toBlob(resolve,'image/jpeg',.86));
   if(serial!==generation||!blob)return;
   const image=new File([blob],'sampul-pdf.jpg',{type:'image/jpeg'}),dt=new DataTransfer();dt.items.add(image);field('generated_cover').files=dt.files;
   if(!field('cover').files.length)previewFile(image,'Halaman pertama PDF');
   status.textContent='PDF siap disimpan.';
  }catch(e){if(serial===generation)status.textContent='PDF tetap bisa disimpan. Pilih gambar sampul jika pratinjau tidak tersedia.';}
  finally{try{await pdf?.destroy();}catch{}}
 })();
});
let submitting=false;
form.addEventListener('submit',async e=>{
 e.preventDefault();if(submitting||!form.reportValidity())return;submitting=true;
 const button=form.querySelector('[type=submit]');button.disabled=true;status.textContent='Menyiapkan penyimpanan…';
 await Promise.race([task.catch(()=>{}),new Promise(resolve=>setTimeout(resolve,15000))]);
 // The original files remain selected while the preview finishes.
 status.textContent='Menyimpan dokumen…';HTMLFormElement.prototype.submit.call(form);
});
})();
