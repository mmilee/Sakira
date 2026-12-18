import {normalizeSheet, formatNumber} from './sakira-sheet-data.js';
const configNode = document.getElementById('live-chart-config');
if (configNode) {
 const config = JSON.parse(configNode.textContent);
 const status = document.getElementById('live-status');
 const button = document.getElementById('refresh-live');
 let busy = false, previous = false;
 function detailTable(container, rows, port = false) {
   const table=document.createElement('table');table.className='live-table';
   const head=document.createElement('thead'),header=document.createElement('tr');
   for(const name of port?['Wilayah Kerja','Target','Realisasi','Capaian']:['Indikator','Target','Realisasi','Capaian (%)']) {const th=document.createElement('th');th.scope='col';th.textContent=name;header.append(th);}
   head.append(header);table.append(head);const body=document.createElement('tbody');
   for(const row of rows){
     const tr=document.createElement('tr'),label=document.createElement('td');
     label.textContent=row.label;tr.append(label);
     if(port && /total/i.test(row.label))tr.className='cp-total';
     for(const key of ['target','actual','achievement']){
       const td=document.createElement('td');
       if(key==='achievement'){
         const pill=document.createElement('span');pill.className='cp-value'+(port && row.achievement < row.target?' cp-below':'');pill.textContent=formatNumber(row[key]);td.append(pill);
       }else td.textContent=formatNumber(row[key]);
       tr.append(td);
     }body.append(tr);
   }table.append(body);container.replaceChildren(table);
 }
 function message(text, good=false){status.textContent=text;status.className='live-status '+(good?'live-ok':'live-warning');}
 function apply(payload){
   if(!payload.table){message((previous?'Data terakhir tetap ditampilkan. ':'')+(payload.message||'Data belum tersedia.'));return;}
   const data=normalizeSheet(payload.table);
   const names = ['Kantor Induk – Pelabuhan Banjarmasin','Wilayah Kerja Bandara SN','Wilayah Kerja Kotabaru','Wilayah Kerja Batulicin','Wilayah Kerja Satui','Wilayah Kerja Kintap','Wilayah Kerja Sei Puting'];
   for(const key of ['entry','management','ports']){
     const container=document.getElementById('live-table-'+key);
     if (!container) continue;
     let rows = data[key] || [];
     if (key === 'ports') {
       rows = rows.filter(row => !/^total(?:\s|$)/i.test(String(row.label).trim()));
       if (rows.length === 7) rows = rows.map((row,index) => ({...row,label:String(row.label||'').trim() ? row.label : names[index]}));
     }
     detailTable(container,rows,key==='ports');
   }
   const row=data.entry[0]||{};
   for(const [id,value] of [['cp-target',row.target],['cp-actual',row.actual],['cp-achievement',row.achievement]]){
     const node=document.getElementById(id);if(node)node.textContent=formatNumber(value)+(id==='cp-achievement'?'%':'');
   }
   const time=payload.updatedAt?new Date(payload.updatedAt).toLocaleString('id-ID',{timeZone:'Asia/Makassar'}):'';
   const label=payload.origin==='live'?'Data tersinkron':payload.origin==='last_good'?'Memakai data terakhir':'Data awal dari unggahan';
   message(label+(time?' · '+time+' WITA':''),payload.origin==='live');
   status.title=payload.message||label;previous=true;
 }
 async function refresh(){
   if(busy||!config.endpoint)return;busy=true;if(button)button.disabled=true;
   try{
     const response=await fetch(config.endpoint,{headers:{Accept:'application/json'},cache:'no-store',signal:AbortSignal.timeout(90000)});
     if(!response.ok){message('Pembaruan gagal ('+response.status+'). '+(previous?'Data terakhir tetap ditampilkan.':'Periksa sesi login dan server.'));return;}
     apply(await response.json());
   }catch{message((previous?'Data terakhir tetap ditampilkan. ':'')+'Pembaruan belum berhasil. Periksa koneksi dan sumber data.');}
   finally{busy=false;if(button)button.disabled=false;}
 }
 try{if(config.initial)apply(config.initial);}catch{message('Data awal belum lengkap. Periksa sumber data semester ini.');}
 button?.addEventListener('click',refresh);
 refresh();setInterval(()=>{if(!document.hidden)refresh();},60000);
 document.addEventListener('visibilitychange',()=>{if(!document.hidden)refresh();});
}
