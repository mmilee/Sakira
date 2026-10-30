(() => {
 const root=document.getElementById('sakira-monthly');if(!root)return;
 let report=JSON.parse(document.getElementById('sakira-monthly-data').textContent),page=0,filtered=[];
 const get=s=>root.querySelector(s),indicator=get('[data-sm-indicator]'),team=get('[data-sm-team]'),locationFilter=get('[data-sm-location]'),search=get('[data-sm-search]');
 const fmt=n=>n===null||n===undefined?'—':new Intl.NumberFormat('id-ID',{maximumFractionDigits:4}).format(Number(n));
 const clean=v=>String(v||''),normal=v=>clean(v).toLocaleLowerCase('id-ID');
 function options(select,values,placeholder){const previous=select.value;select.replaceChildren(new Option(placeholder,''));for(const v of [...new Set(values.filter(Boolean))].sort((a,b)=>a.localeCompare(b,'id')))select.add(new Option(v,v));if(values.includes(previous))select.value=previous;}
 function chart(){
  const svg=get('[data-sm-chart]');svg.replaceChildren();
  const selected=(report.rows||[]).find(r=>r.code===indicator.value);
  const semester=Number(report.semester)||(Number(report.month)<=6?1:2),firstMonth=semester===1?1:7;
  const series=Array.from({length:6},(_,i)=>(report.series||[]).find(r=>r.code===indicator.value&&Number(r.month)===firstMonth+i));
  const valid=series.filter(r=>r&&r.status==='ready'&&r.actual!==null&&Number.isFinite(Number(r.actual)));
  const max=Math.max(1,...valid.map(r=>Number(r.actual)));const base=10**Math.floor(Math.log10(max));const ceiling=Math.ceil(max/base)*base;
  const el=(tag,attrs,value)=>{const n=document.createElementNS('http://www.w3.org/2000/svg',tag);Object.entries(attrs).forEach(([k,v])=>n.setAttribute(k,String(v)));if(value!==undefined)n.textContent=value;svg.appendChild(n);return n;};
  const compact=false,width=1000,left=75,right=955;
  svg.setAttribute('viewBox','0 0 '+width+' 260');
  const x=i=>left+i*(right-left)/5,y=v=>207-v/ceiling*155;
  for(let i=0;i<=4;i++){const v=ceiling*i/4;el('line',{x1:left,y1:y(v),x2:right,y2:y(v),stroke:'#dce8de'});el('text',{x:left-8,y:y(v)+4,'text-anchor':'end',fill:'#62796d','font-size':compact?9:11},fmt(v));}
  const names=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'].slice(firstMonth-1,firstMonth+5);names.forEach((m,i)=>el('text',{x:x(i),y:238,'text-anchor':'middle',fill:'#577363','font-size':compact?9:12},m));
  let previous=null;series.forEach((r,i)=>{if(!r||r.status!=='ready'||r.actual===null||!Number.isFinite(Number(r.actual))){previous=null;return;}const point=[x(i),y(Number(r.actual))];if(previous)el('line',{x1:previous[0],y1:previous[1],x2:point[0],y2:point[1],stroke:'#096250','stroke-width':3});const dot=el('circle',{cx:point[0],cy:point[1],r:5,fill:'#c8a650',stroke:'#075247','stroke-width':1,tabindex:0,'aria-label':names[i]+': '+fmt(r.actual)+' '+clean(selected?.unit)});const title=document.createElementNS(svg.namespaceURI,'title');title.textContent=names[i]+': '+fmt(r.actual)+' '+clean(selected?.unit);dot.appendChild(title);
    el('text',{x:point[0],y:point[1]-14,'text-anchor':'middle',fill:'#064f3e','font-size':12,'font-weight':700,'paint-order':'stroke','stroke':'#fffef7','stroke-width':5,'stroke-linejoin':'round','data-sm-point-value':''},fmt(r.actual));
    previous=point;});
  svg.setAttribute('aria-label',selected?'Realisasi bulanan '+selected.title+' dalam satuan '+selected.unit:'Belum ada data grafik');
  get('[data-sm-chart-note]').textContent=selected?(selected.title+' · '+(selected.location||selected.team)+' · Satuan: '+selected.unit+'. '+(valid.length?'Bulan kosong tidak disambungkan dengan garis.':'Belum ada realisasi untuk kegiatan ini.')):'Pilih kegiatan setelah sinkronisasi berhasil.';
 }
 function table(){
  const body=get('[data-sm-rows]');body.replaceChildren();page=Math.min(page,Math.max(0,Math.ceil(filtered.length/25)-1));
  for(const r of filtered.slice(page*25,page*25+25)){
   const tr=document.createElement('tr'),title=document.createElement('td'),strong=document.createElement('strong'),small=document.createElement('small');strong.textContent=r.title;
   small.textContent=[r.team,r.location,r.category].filter(Boolean).join(' · ');title.title=r.source_tab+' · baris '+r.source_row;title.append(strong,small);tr.appendChild(title);
   const numberCell=(value,kind)=>{const td=document.createElement('td'),number=document.createElement('span'),unit=document.createElement('small');number.className=kind;number.textContent=value===null?'—':fmt(value);unit.className='sm-unit';unit.textContent=value===null?(kind==='sm-target'?r.target_note||'Belum diisi':''):r.unit;td.append(number,unit);tr.appendChild(td);};
   numberCell(r.target,'sm-target');numberCell(r.actual,'sm-value');
   const state=document.createElement('td'),badge=document.createElement('span');badge.className='sm-badge sm-badge-'+r.status;badge.textContent=r.status==='ready'?'Data tersedia':r.status==='empty'?'Belum diisi':'Perlu diperiksa';state.appendChild(badge);
   if(r.status==='error'&&r.note){const note=document.createElement('small');note.className='sm-data-note';note.textContent=r.note;state.appendChild(note);}tr.appendChild(state);body.appendChild(tr);
  }
  if(!filtered.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=4;td.textContent=(report.rows||[]).length?'Tidak ada kegiatan yang cocok dengan filter.':'Belum ada data tersinkron untuk semester dan tahun ini.';tr.appendChild(td);body.appendChild(tr);}
  get('[data-sm-count]').textContent=filtered.length?(page*25+1)+'–'+Math.min((page+1)*25,filtered.length)+' dari '+filtered.length+' kegiatan':'0 kegiatan';
  get('[data-sm-prev]').disabled=page===0;get('[data-sm-next]').disabled=(page+1)*25>=filtered.length;
  get('[data-sm-total]').textContent=fmt(filtered.length);get('[data-sm-ready]').textContent=fmt(filtered.filter(r=>r.status==='ready').length);get('[data-sm-empty]').textContent=fmt(filtered.filter(r=>r.status==='empty').length);
 }
 function applyFilter(reset=true){
  if(reset)page=0;const query=normal(search.value);
  filtered=(report.rows||[]).filter(r=>(!team.value||r.team===team.value)&&(!locationFilter.value||r.location===locationFilter.value)&&(!query||normal([r.title,r.team,r.location,r.category].join(' ')).includes(query)));
  const previous=indicator.value;indicator.replaceChildren();for(const r of filtered)indicator.add(new Option([r.title,r.location||r.team,r.category].filter(Boolean).join(' · '),r.code));
  if(filtered.some(r=>r.code===previous))indicator.value=previous;else if(!filtered.length)indicator.add(new Option('Belum ada kegiatan',''));
  table();chart();
 }
 function render(){
  options(team,(report.rows||[]).map(r=>r.team),'Semua tim');options(locationFilter,(report.rows||[]).map(r=>r.location),'Semua wilayah');applyFilter(false);
  get('[data-sm-status]').textContent=report.configured===false?'Tautan semester ini belum diisi. Admin dapat memilih Up tautan.':!report.installed?'Pembaruan pemantauan belum dipasang. Jalankan php artisan migrate.':!report.enabled?'Koneksi Google Sheets belum diaktifkan.':report.synced_at?'Terakhir diperbarui: '+report.synced_at+' · Asia/Makassar':'Menunggu sinkronisasi pertama untuk sumber semester ini.';
  const error=get('[data-sm-error]');error.hidden=!report.error;error.textContent=report.error||'';
 }
 indicator.addEventListener('change',chart);team.addEventListener('change',()=>applyFilter());locationFilter.addEventListener('change',()=>applyFilter());search.addEventListener('input',()=>applyFilter());
 window.addEventListener('resize',chart);
 get('[data-sm-reset]').addEventListener('click',()=>{team.value='';locationFilter.value='';search.value='';applyFilter();});
 get('[data-sm-prev]').addEventListener('click',()=>{page--;table();get('.sm-table-wrap').scrollTop=0;});get('[data-sm-next]').addEventListener('click',()=>{page++;table();get('.sm-table-wrap').scrollTop=0;});render();
 let loading=false;async function refresh(){if(loading||document.hidden)return;loading=true;try{const url=new URL(root.dataset.url,window.location.href);url.searchParams.set('year',report.year);url.searchParams.set('month',report.month);const response=await fetch(url,{headers:{Accept:'application/json'},credentials:'same-origin'});if(!response.ok)throw new Error('refresh');const next=await response.json();if(next.kind==='semester'){window.location.reload();return;}report=next;render();}catch{get('[data-sm-status]').textContent='Pembaruan tampilan belum berhasil. Data terakhir tetap ditampilkan.';}finally{loading=false;}}
 setInterval(refresh,60000);
})();
