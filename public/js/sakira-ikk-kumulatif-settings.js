(()=>{
 const panel=document.getElementById('ik-source-settings');if(!panel)return;
 const dialog=document.getElementById('ik-source-dialog'),open=document.getElementById('ik-source-open'),form=document.getElementById('ik-source-form'),msg=dialog.querySelector('[data-ik-msg]'),preview=dialog.querySelector('[data-ik-region-preview]');
 const categories=['Alat Angkut','Orang','Barang','Lingkungan'];
 const regions=['Pelabuhan Induk – Pelabuhan Trisakti Banjarmasin','Wilayah Kerja Bandara Syamsudin Noor','Wilayah Kerja Kotabaru','Wilayah Kerja Batulicin','Wilayah Kerja Satui','Wilayah Kerja Kintap','Wilayah Kerja Sei Puting'];
 const settings=JSON.parse(document.getElementById('ik-source-settings-data')?.textContent||'{}');
 const graph=JSON.parse(document.getElementById('ik-kumulatif-data')?.textContent||'{}');
 const yearInput=dialog.querySelector('#ik-config-year'),periodBox=dialog.querySelector('[data-period-settings]');
 let selectedSemester=Number(panel.dataset.semester);
 const periodButtons=[...dialog.querySelectorAll('[data-config-semester]')];
 periodButtons.forEach(button=>button.addEventListener('click',()=>{selectedSemester=Number(button.dataset.configSemester);periodButtons.forEach(b=>{const active=Number(b.dataset.configSemester)===selectedSemester;b.classList.toggle('is-active',active);b.setAttribute('aria-pressed',String(active));});const range=dialog.querySelector('.ik-period-range');if(range)range.textContent=selectedSemester===1?'Januari – Juni':'Juli – Desember';}));
 function applyPeriod(){const year=Number(yearInput.value);if(!Number.isInteger(year)||year<2020||year>2100){yearInput.focus();return;}const month=selectedSemester===1?1:7;const url=periodBox.dataset.routeTemplate.replace('__YEAR__',String(year)).replace('__MONTH__',String(month));window.location.href=url;}
 yearInput.addEventListener('change',applyPeriod);
 periodButtons.forEach(button=>button.addEventListener('click',applyPeriod));
 periodButtons.forEach(button=>button.addEventListener('dblclick',applyPeriod));
 const year=Number(panel.dataset.year),semester=Number(panel.dataset.semester),rows=[...dialog.querySelectorAll('[data-wilker-row]')],tabs=[...dialog.querySelectorAll('[data-tab]')],panes=[...dialog.querySelectorAll('[data-pane]')];
 const number=new Intl.NumberFormat('id-ID',{maximumFractionDigits:2});
 let activeCategory=0;
 function showTab(name){tabs.forEach(t=>{const a=t.dataset.tab===name;t.classList.toggle('is-active',a);t.setAttribute('aria-selected',String(a));});panes.forEach(p=>{const a=p.dataset.pane===name;p.hidden=!a;p.classList.toggle('is-active',a);});}
 function renderPreview(){const item=(graph.items||[])[activeCategory],values=item?.values||[];preview.replaceChildren();regions.forEach((name,i)=>{const tr=document.createElement('tr'),no=document.createElement('td'),label=document.createElement('td'),value=document.createElement('td');no.textContent=String(i+1);label.textContent=name;value.textContent=typeof values[i]==='number'?number.format(values[i]):'—';tr.append(no,label,value);preview.append(tr);});}
 tabs.forEach(t=>t.addEventListener('click',()=>showTab(t.dataset.tab)));
 dialog.querySelectorAll('[data-next]').forEach(b=>b.addEventListener('click',()=>showTab(b.dataset.next)));
 function fill(){yearInput.value=String(year);selectedSemester=semester;periodButtons.forEach(b=>{const active=Number(b.dataset.configSemester)===semester;b.classList.toggle('is-active',active);b.setAttribute('aria-pressed',String(active));});const range=dialog.querySelector('.ik-period-range');if(range)range.textContent=semester===1?'Januari – Juni':'Juli – Desember';form.elements.sheet_url.value=settings.id?'https://docs.google.com/spreadsheets/d/'+settings.id+'/edit':'';form.elements.tab.value=settings.tab||'dbase 2 monev IKK';rows.forEach(r=>{const ci=Number(r.dataset.categoryIndex),ri=Number(r.dataset.regionIndex),map=settings.categories?.[ci]?.regions?.[ri]||{};r.querySelector('[name=row]').value=map.row??'';r.querySelector('[name=value_col]').value=map.value_col||'Y';});activeCategory=0;renderPreview();showTab('connection');msg.textContent='Atur nomor baris ringkasan untuk setiap wilayah. Tidak ada baris yang dikunci.';}
 open?.addEventListener('click',()=>{fill();dialog.showModal();});
 dialog.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>dialog.close()));
 dialog.addEventListener('click',e=>{if(e.target===dialog)dialog.close();});
 form.addEventListener('submit',async e=>{
  e.preventDefault();if(!form.reportValidity())return;
  const fd=new FormData(form),payload={_token:fd.get('_token'),year,semester,sheet_url:fd.get('sheet_url'),tab:fd.get('tab').trim(),categories:categories.map((name,ci)=>({name,regions:regions.map((regionName,ri)=>{const row=rows.find(r=>Number(r.dataset.categoryIndex)===ci&&Number(r.dataset.regionIndex)===ri);return{name:regionName,row:row.querySelector('[name=row]').value,value_col:row.querySelector('[name=value_col]').value.trim().toUpperCase()};})}))};
  for(const c of payload.categories)for(const r of c.regions){if(!/^[A-Z]{1,3}$/.test(r.value_col)){msg.textContent='Kolom nilai harus berupa huruf seperti Y, AA, atau AB.';showTab('mapping');return;}}
  const btn=form.querySelector('[type=submit]');btn.disabled=true;msg.textContent='Menyimpan 28 pemetaan wilayah…';
  try{const response=await fetch(panel.dataset.endpoint+'/save',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':payload._token},body:JSON.stringify(payload)}),result=await response.json();if(!response.ok)throw new Error(result.message||'Pemetaan gagal disimpan.');dialog.close();window.location.reload();}
  catch(error){msg.textContent=error.message;showTab('mapping');}finally{btn.disabled=false;}
 });
 document.querySelectorAll('[data-ik-category]').forEach((button,index)=>button.addEventListener('click',()=>{activeCategory=index;renderPreview();}));
 renderPreview();
})();