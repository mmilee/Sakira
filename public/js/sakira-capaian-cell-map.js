(() => {
 const node=document.getElementById('cell-map-config'),dialog=document.getElementById('cell-map-dialog'),open=document.getElementById('open-cell-map');
 if(!node||!dialog||!open)return;
 const cfg=JSON.parse(node.textContent),groups=['entry','ports','management'];
 const initial=cfg.mapping||{entry:[],ports:[],management:[]};
 const defaults={entry:[],ports:['Kantor Induk – Pelabuhan Banjarmasin','Wilayah Kerja Bandara SN','Wilayah Kerja Kotabaru','Wilayah Kerja Batulicin','Wilayah Kerja Satui','Wilayah Kerja Kintap','Wilayah Kerja Sei Puting'].map(name=>({name,name_cell:'',target_cell:'',actual_cell:'',achievement_cell:''})),management:[]};
 let data=structuredClone(defaults);
 groups.forEach(g=>{data[g]=Array.isArray(initial[g])&&initial[g].length?initial[g]:defaults[g];});
 const status=document.getElementById('cell-map-status'),save=document.getElementById('cell-map-save');
 const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 function render(){
  groups.forEach(group=>{
   const host=dialog.querySelector(`[data-map-list="${group}"]`);host.replaceChildren();
   data[group].forEach((item,index)=>{
    const row=document.createElement('div');row.className='cell-map-row';
    row.innerHTML=`${[['name_cell','Sel Nama','B6'],['target_cell','Sel Target','C6'],['actual_cell','Sel Realisasi','D6'],['achievement_cell','Sel Capaian (%)','E6']].map(([field,label,ph])=>`<label><span>${label}</span><input data-field="${field}" value="${esc(item[field])}" placeholder="${ph}" maxlength="12" autocomplete="off"></label>`).join('')}
     <button type="button" class="cell-map-delete" aria-label="Hapus pemetaan">Hapus</button>`;
    row.querySelectorAll('input').forEach(input=>input.addEventListener('input',()=>{item[input.dataset.field]=input.value;}));
    row.querySelector('.cell-map-delete').addEventListener('click',()=>{data[group].splice(index,1);render();});
    host.append(row);
   });
  });
 }
 open.addEventListener('click',()=>{render();status.textContent='';dialog.showModal();});
 dialog.querySelectorAll('[data-cell-map-close]').forEach(b=>b.addEventListener('click',()=>dialog.close()));
 dialog.querySelectorAll('[data-add-map]').forEach(b=>b.addEventListener('click',()=>{
  const group=b.dataset.addMap;data[group].push({name:'',name_cell:'',target_cell:'',actual_cell:'',achievement_cell:''});render();
 }));
 save.addEventListener('click',async()=>{
  const cell=/^[A-Z]{1,3}[1-9][0-9]{0,6}$/i;
  for(const group of groups)for(let i=0;i<data[group].length;i++){
   const item=data[group][i];
   for(const field of ['name_cell','target_cell','actual_cell','achievement_cell']){
    item[field]=String(item[field]||'').trim().toUpperCase();
    if(!cell.test(item[field])){status.textContent=`Periksa ${field.replace('_',' ')} pada kelompok ${group}, baris ${i+1}. Contoh alamat sel: C10.`;return;}
   }
  }
  const token=cfg.csrf||document.querySelector('meta[name="csrf-token"]')?.content||document.querySelector('input[name="_token"]')?.value||'';
  save.disabled=true;status.textContent='Menyimpan pemetaan…';
  try{
   const response=await fetch(cfg.endpoint,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':token},body:JSON.stringify({year:cfg.year,semester:cfg.semester,mapping:data})});
   const result=await response.json();
   if(!response.ok)throw new Error(result.message||'Pemetaan gagal disimpan.');
   status.textContent='Pemetaan berhasil disimpan. Memuat ulang data…';
   dialog.close();location.reload();
  }catch(error){status.textContent=error.message||'Terjadi kesalahan saat menyimpan.';}
  finally{save.disabled=false;}
 });
})();
