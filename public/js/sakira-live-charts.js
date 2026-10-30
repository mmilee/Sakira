import {normalizeSheet, formatNumber, normalizeLabel, safeSheetUrl} from './sakira-sheet-data.js';
const configNode = document.getElementById('live-chart-config');
if (configNode) {
 const config = JSON.parse(configNode.textContent);
 const status = document.getElementById('live-status');
 const state = {data: null, busy: false};
 const colors = {target: '#8b5cf6', actual: '#ec4899', achievement: '#3292ed'};
 const titles = {target: 'Target', actual: 'Realisasi', achievement: 'Capaian (%)'};
 const sourceUrl = safeSheetUrl(config.sourceUrl);
 const linkMap = new Map(config.links.map(item => [normalizeLabel(item.title), safeSheetUrl(item.url)]));
 const svgNode = (name, attributes = {}, text) => {
   const node = document.createElementNS('http://www.w3.org/2000/svg', name);
   for (const [key, value] of Object.entries(attributes)) node.setAttribute(key, String(value));
   if (text !== undefined) node.textContent = text;
   return node;
 };
 const splitLabel = (text, limit = 36) => {
   const words = text.split(/\s+/), lines = []; let line = '';
   for (const word of words) { if ((line + ' ' + word).trim().length > limit && line) {lines.push(line); line = word;} else line = (line + ' ' + word).trim(); }
   if (line) lines.push(line); return lines;
 };
 const legend = (svg, series, start = 295, palette = colors) => series.forEach((key, index) => {
   const x = start + index * 170;
   svg.append(svgNode('rect', {x, y: 15, width: 17, height: 17, rx: 3, fill: palette[key]}), svgNode('text', {x: x + 23, y: 30, fill: '#365e57', 'font-size': 18}, titles[key]));
 });
 const shortLabel = text => {
   const label = normalizeLabel(text);
   if(label.includes('sakip')) return 'Nilai SAKIP';
   if(label.includes('kinerja anggaran')) return 'Kinerja Anggaran';
   if(label.includes('rekomendasi')) return 'Rekomendasi BPK';
   if(label.includes('realisasi anggaran')) return 'Realisasi Anggaran';
   if(label.includes('layanan')) return 'Layanan Dukungan';
   if(label.includes('toleran') || label.includes('tolerance')) return 'Zero Tolerance';
   return text;
 };
 function bars(container, rows) {
   const series = ['target', 'actual', 'achievement'];
   const left = 68, right = 940, top = 90, bottom = 420;
   const rawMax = Math.max(...rows.flatMap(row => series.map(key => row[key])), 1);
   const increment = rawMax <= 160 ? 20 : 10 ** Math.floor(Math.log10(rawMax));
   const max = Math.ceil(rawMax / increment) * increment;
   const svg = svgNode('svg', {viewBox:'0 0 980 560', role:'img', 'aria-label':'Grafik batang vertikal: target, realisasi, dan capaian sesuai data sumber'});
   legend(svg, series, 210);
   for(let i=0;i<=5;i++) {
     const y=bottom-i*(bottom-top)/5;
     svg.append(svgNode('line',{x1:left,x2:right,y1:y,y2:y,stroke:'#dbe9e5'}),svgNode('text',{x:left-12,y:y+6,'text-anchor':'end','font-size':17,fill:'#567970'},formatNumber(i*max/5)));
   }
   const groupWidth=(right-left)/rows.length;
   const barWidth=Math.min(29,groupWidth/5), gap=7;
   rows.forEach((row,i)=>{
     const center=left+groupWidth*(i+.5);
     series.forEach((key,j)=>{
       const height=row[key]/max*(bottom-top), x=center+(j-1)*(barWidth+gap)-barWidth/2, y=bottom-height;
       const bar=svgNode('rect',{x,y,width:barWidth,height,rx:4,fill:colors[key]});
       bar.append(svgNode('title',{},`${row.label} — ${titles[key]}: ${formatNumber(row[key])}`));
       const label=svgNode('text',{x:x+barWidth/2,y:y-9,transform:`rotate(-45 ${x+barWidth/2} ${y-9})`,'font-size':15,fill:'#214d49'},formatNumber(row[key]));
       svg.append(bar,label);
     });
     splitLabel(shortLabel(row.label),16).forEach((line,j)=>svg.append(svgNode('text',{x:center,y:bottom+30+j*22,'text-anchor':'middle','font-size':17,fill:'#234d50'},line)));
   });
   svg.append(svgNode('text',{x:(left+right)/2,y:535,'text-anchor':'middle','font-size':14,fill:'#67847f'},'Nilai target/realisasi sesuai satuan indikator • Capaian dalam %'));
   container.replaceChildren(svg);
 }
 function lines(container, rows) {
   const svg=svgNode('svg',{viewBox:'0 0 800 560',role:'img','aria-label':'Target dan capaian per pelabuhan atau bandara, dalam persen'});
   const left=66,right=746,top=90,bottom=420;
   const max=Math.ceil(Math.max(...rows.flatMap(row=>[row.target,row.achievement]),100)/20)*20;
   const lineColors={target:colors.target,achievement:'#00a4a4'};
   legend(svg,['target','achievement'],185,lineColors);
   for(let i=0;i<=5;i++){
     const y=bottom-i*(bottom-top)/5;
     svg.append(svgNode('line',{x1:left,x2:right,y1:y,y2:y,stroke:'#dbe9e5'}),svgNode('text',{x:left-12,y:y+6,'text-anchor':'end','font-size':17,fill:'#55766b'},formatNumber(i*max/5)+'%'));
   }
   for(const key of ['target','achievement']){
     const pts=rows.map((row,i)=>[left+i*(right-left)/(rows.length-1),bottom-row[key]/max*(bottom-top)]);
     svg.append(svgNode('polyline',{points:pts.map(p=>p.join(',')).join(' '),fill:'none',stroke:lineColors[key],'stroke-width':3.5}));
     pts.forEach(([x,y],i)=>{
       const point=svgNode('circle',{cx:x,cy:y,r:5.5,fill:lineColors[key]});point.append(svgNode('title',{},`${rows[i].label} — ${titles[key]}: ${formatNumber(rows[i][key])}%`));
       svg.append(point,svgNode('text',{x,y:y+(key==='target'?25:-15),'text-anchor':'middle','font-size':15,fill:lineColors[key]},formatNumber(rows[i][key])+'%'));
     });
   }
   const locationLabel=text=>{
     const normalized=normalizeLabel(text);
     if(normalized.includes('total'))return 'TOTAL';
     if(normalized.includes('banjarmasin'))return 'BJM';
     if(normalized.includes('bandara'))return 'SN';
     if(normalized.includes('kotabaru'))return 'KTB';
     if(normalized.includes('batulicin'))return 'BTL';
     if(normalized.includes('puting'))return 'SEI P.';
     return text;
   };
   rows.forEach((row,i)=>{
     const label=svgNode('text',{x:left+i*(right-left)/(rows.length-1),y:bottom+32,'text-anchor':'middle','font-size':16,fill:'#345c51'},locationLabel(row.label));
     label.append(svgNode('title',{},row.label));svg.append(label);
   });
   svg.append(svgNode('text',{x:400,y:535,'text-anchor':'middle','font-size':14,fill:'#67847f'},'Nama lokasi lengkap tersedia pada tabel di bawah'));
   container.replaceChildren(svg);
 }
 function detailTable(container, rows, port = false) {
   const table=document.createElement('table');table.className='live-table';
   const head=document.createElement('thead'),header=document.createElement('tr');
   for(const name of port?['Lokasi','Target (%)','Capaian (%)']:['Indikator','Target','Realisasi','Capaian (%)']) {const th=document.createElement('th');th.scope='col';th.textContent=name;header.append(th);}head.append(header);table.append(head);
   const body=document.createElement('tbody');
   for(const row of rows){
     const tr=document.createElement('tr'),label=document.createElement('td'),url=linkMap.get(normalizeLabel(row.label));
     if(url){const a=document.createElement('a');a.href=url;a.target='_blank';a.rel='noopener noreferrer';a.textContent=row.label+' ↗';label.append(a);}else label.textContent=row.label;
     tr.append(label);
     for(const key of port?['target','achievement']:['target','actual','achievement']){const td=document.createElement('td');td.textContent=formatNumber(row[key]);tr.append(td);}body.append(tr);
   }table.append(body);container.replaceChildren(table);
 }
 function apply(payload) {
   if (!payload.table) {
     status.textContent=(state.data?'Grafik sebelumnya tetap ditampilkan. ':'')+(payload.message || 'Belum ada data grafik.');
     status.className='live-status live-warning';
     if(!state.data) for(const key of ['entry','ports','management']) {
       const missingPlot=document.getElementById('live-'+key), missingTable=document.getElementById('live-table-'+key);
       if(missingTable)missingTable.textContent='Data belum dapat dibaca. Lihat Status sumber data.';
       if(missingPlot)missingPlot.textContent='Data belum dapat dibaca. Lihat pesan pada Status sumber data.';
     }
     return;
   }
   const data=normalizeSheet(payload.table);state.data=data;
   for(const key of ['entry','ports','management']){
     const plot=document.getElementById('live-'+key), details=document.getElementById('live-table-'+key);
     if(plot){if(key==='ports')lines(plot,data[key]);else bars(plot,data[key]);}
     if(details)detailTable(details,data[key],key==='ports');
   }
   const time=payload.updatedAt?new Date(payload.updatedAt).toLocaleString('id-ID',{timeZone:'Asia/Makassar'}):'';
   const label=payload.origin==='live'?'Google Sheets berhasil dibaca':payload.origin==='last_good'?'Data Sheets terakhir yang berhasil dibaca':'Data awal dari file Excel unggahan';
   status.textContent=label+(time?' · '+time+' WITA':'')+'. '+(payload.message || '');
   status.className='live-status '+(payload.origin==='live'?'live-ok':'live-warning');
 }
 for(const anchor of document.querySelectorAll('.live-chart-link')){
   if(sourceUrl){anchor.href=sourceUrl;anchor.target='_blank';anchor.rel='noopener noreferrer';}
 }
 async function refresh(){
   if(state.busy || !config.endpoint)return;state.busy=true;
   const button=document.getElementById('refresh-live');button.disabled=true;
   try{
     const response=await fetch(config.endpoint,{headers:{Accept:'application/json'},cache:'no-store',signal:AbortSignal.timeout(20000)});
     if(!response.ok){
       status.textContent='[APP_HTTP_'+response.status+'] Permintaan data ke SaKiRa gagal. Periksa sesi login dan server aplikasi.';
       status.className='live-status live-warning';
       return;
     }
     apply(await response.json());
   }catch(error){status.textContent=(state.data?'Grafik tetap memakai data sebelumnya. ':'')+'Pembaruan belum berhasil. Periksa izin baca Sheets, internet, dan pengaturan sumber.';status.className='live-status live-warning';}
   finally{state.busy=false;button.disabled=false;}
 }
 try{if(config.initial)apply(config.initial);}catch{status.textContent='Data awal tidak lengkap. Silakan periksa sumber grafik.';}
 document.getElementById('refresh-live').addEventListener('click',refresh);
 refresh();setInterval(()=>{if(!document.hidden)refresh();},60000);
 document.addEventListener('visibilitychange',()=>{if(!document.hidden)refresh();});
}
