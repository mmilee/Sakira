import {normalizeSheet,formatNumber,normalizeLabel} from './sakira-sheet-data.js';
const configNode=document.getElementById('live-chart-config');
if(configNode){
 const config=JSON.parse(configNode.textContent),status=document.getElementById('live-status'),button=document.getElementById('refresh-live');
 const ns='http://www.w3.org/2000/svg',reduced=matchMedia('(prefers-reduced-motion: reduce)');let data=null,busy=false,frame=0,fingerprint='',exportPaused=false;
 const node=(tag,attrs={},text)=>{const n=document.createElementNS(ns,tag);for(const[k,v]of Object.entries(attrs))n.setAttribute(k,v);if(text!==undefined)n.textContent=text;return n;};
 const add=(parent,tag,attrs,text)=>{const n=node(tag,attrs,text);parent.append(n);return n;};
 const percent=v=>formatNumber(v)+'%';
 const wrap=(label,max=35)=>{const words=label.split(/\s+/),lines=[];let line='';for(const word of words){if((line+' '+word).trim().length>max&&line){lines.push(line);line=word;}else line=(line+' '+word).trim();}if(line)lines.push(line);return lines;};
 const isTotal=r=>/^(total|jumlah|rekap)\b/i.test(r.label.trim());
 const isAirport=r=>/bandara|airport|syamsudin|syamsuddin|^sn$/i.test(r.label);
 const svg=(id,box,label)=>{const s=node('svg',{viewBox:box,role:'img','aria-label':label});const defs=add(s,'defs',{}),g=add(defs,'linearGradient',{id:id+'-teal',x1:'0%',x2:'100%',y1:'0%',y2:'100%'});add(g,'stop',{offset:'0%','stop-color':'#21c996'});add(g,'stop',{offset:'55%','stop-color':'#00805c'});add(g,'stop',{offset:'100%','stop-color':'#004329'});document.getElementById(id).replaceChildren(s);return s;};
 let motions=[];
 const plotStats=(rows)=>{const airport=rows.filter(isAirport).length;for(const[key,v]of Object.entries({locations:rows.length,ports:rows.length-airport,airports:airport})){{const el=document.querySelector(`[data-count="${key}"]`);if(el)el.textContent=v;}}
  const stats=document.querySelectorAll('.sp-stats>article');
  const all=[...data.entry,...data.management];if(all.length&&stats[1]){stats[1].querySelector('strong').textContent=percent(all.reduce((s,r)=>s+r.achievement,0)/all.length);const note=stats[1].querySelector('small');if(note)note.textContent='Dihitung dari data sumber semester';}
 };
 function donut(rows,total){
  const pass=rows.filter(r=>r.achievement>=r.target).length,low=rows.length-pass,circ=2*Math.PI*88;
  const s=svg('dash-donut',document.getElementById('sap-recap-total')?'0 0 320 230':'0 0 320 283',`${rows.length} pelabuhan/bandara; ${pass} mencapai target (${percent(pass/rows.length*100)}) dan ${low} di bawah target (${percent(low/rows.length*100)}).`);
  add(s,'circle',{cx:160,cy:120,r:88,fill:'none',stroke:'#e2ede8','stroke-width':38});
  const arc=add(s,'circle',{cx:160,cy:120,r:88,fill:'none',stroke:'url(#dash-donut-teal)','stroke-width':38,transform:'rotate(-90 160 120)'});
  const gold=add(s,'circle',{cx:160,cy:120,r:88,fill:'none',stroke:'#d7a631','stroke-width':38, 'stroke-linecap':'butt',transform:`rotate(${-90+360*pass/rows.length} 160 120)`});
  add(s,'text',{x:160,y:117,'text-anchor':'middle',class:'sap-center-number'},rows.length);
  add(s,'text',{x:160,y:142,'text-anchor':'middle',class:'sap-center-label'},'Pelabuhan/Bandara');
  motions.push(t=>{arc.setAttribute('stroke-dasharray',`${circ*pass/rows.length*t} ${circ}`);gold.setAttribute('stroke-dasharray',`${circ*low/rows.length*t} ${circ}`);});
  let offset=0;
  for(const [label,count,color]of [['Mencapai target',pass,'#ffffff'],['Di bawah target',low,'#183f40']]){
   if(count){
    const angle=(-90+(offset+count/2)/rows.length*360)*Math.PI/180;
    const text=add(s,'text',{x:160+88*Math.cos(angle),y:120+88*Math.sin(angle)+4,'text-anchor':'middle','font-size':13,'font-weight':700,fill:color,class:'sap-arc-percent '+(label==='Mencapai target'?'sap-arc-pass':'sap-arc-low')},percent(count/rows.length*100));
    add(text,'title',{},`${label}: ${count} pelabuhan/bandara`);
   }
   offset+=count;
  }
  const recapTotal=document.getElementById('sap-recap-total');
  if(recapTotal){document.getElementById('sap-recap-pass').textContent=pass;document.getElementById('sap-recap-low').textContent=low;recapTotal.textContent=total?percent(total.achievement):'Belum tersedia';return;}
  for(const [x,label,count,color]of [[18,'Mencapai target',pass,'#007e79'],[174,'Di bawah target',low,'#d0a03b']]){
   add(s,'circle',{cx:x,cy:245,r:4,fill:color});
   add(s,'text',{x:x+9,y:249,'font-size':10,fill:'#34595a'},`${label}: ${count}`);
  }
  const overall=add(s,'text',{x:160,y:276,'text-anchor':'middle','font-size':12,fill:'#34595a'},'Capaian keseluruhan  ');
  add(overall,'tspan',{'font-size':16,'font-weight':700,fill:'#00635b'},total?percent(total.achievement):'Belum tersedia');
 }
 function line(rows){const s=svg('dash-line',`0 0 760 350`,'Target dan capaian tiap pelabuhan/bandara, sesuai Google Sheets.');const left=68,right=700,top=64,bottom=280,max=Math.ceil(Math.max(120,...rows.flatMap(r=>[r.target*1.12,r.achievement*1.12]))/20)*20;
  const x=i=>rows.length===1?(left+right)/2:left+i*(right-left)/(rows.length-1),y=v=>bottom-v/max*(bottom-top);
  for(let tick=0;tick<=max;tick+=20){const yy=y(tick);add(s,'line',{x1:left,x2:right,y1:yy,y2:yy,class:'sap-gridline'});add(s,'text',{x:left-10,y:yy+4,'text-anchor':'end','font-size':12},percent(tick));}
  add(s,'line',{x1:415,x2:438,y1:22,y2:22,stroke:'#345ad5','stroke-width':3});add(s,'circle',{cx:426,cy:22,r:4,fill:'#345ad5'});add(s,'text',{x:446,y:26,'font-size':13},'Target');add(s,'line',{x1:537,x2:560,y1:22,y2:22,stroke:'#00825c','stroke-width':3});add(s,'circle',{cx:548,cy:22,r:5,fill:'#00825c',stroke:'#d4ac40','stroke-width':2});add(s,'text',{x:568,y:26,'font-size':13},'Capaian');
  const area=add(s,'path',{d:'M'+x(0)+' '+bottom+' '+rows.map((r,i)=>'L'+x(i)+' '+y(r.achievement)).join(' ')+' L'+x(rows.length-1)+' '+bottom+' Z',fill:'#3eb89b',opacity:'.07'});motions.push(t=>area.style.opacity=String(.07*t));
  for(const[key,color]of [['target','#345ad5'],['achievement','#007e79']]){const curve=rows.map((r,i)=>i?' C '+(x(i-1)+(x(i)-x(i-1))/2)+' '+y(rows[i-1][key])+' '+(x(i-1)+(x(i)-x(i-1))/2)+' '+y(r[key])+' '+x(i)+' '+y(r[key]):'M'+x(i)+' '+y(r[key])).join('');const path=add(s,'path',{d:curve,fill:'none',stroke:color,'stroke-width':3});const len=path.getTotalLength();motions.push(t=>{path.style.strokeDasharray=String(len);path.style.strokeDashoffset=String(len*(1-t));});
   rows.forEach((r,i)=>{const g=add(s,'g',{}),dot=add(g,'circle',{cx:x(i),cy:y(r[key]),r:key==='achievement'?6:5,fill:color,stroke:key==='achievement'?'#d3ab3e':'#ffffff','stroke-width':key==='achievement'?2:1});add(dot,'title',{},r.label+' · '+percent(r[key]));add(g,'text',{x:x(i),y:y(r[key])+(key==='target'?21:-13),'text-anchor':'middle','font-size':13,'font-weight':600},percent(r[key]));motions.push(t=>g.style.opacity=t>=i/Math.max(rows.length-1,1)?'1':'0');});}
  rows.forEach((r,i)=>{const label=add(s,'text',{x:x(i),y:306,'text-anchor':'middle','font-size':13});wrap(r.label,13).forEach((l,j)=>add(label,'tspan',{x:x(i),dy:j?15:0},l));});
 }
 function lollipop(rows){
  const widths=rows.map(r=>wrap(r.label,42)), heights=widths.map(lines=>Math.max(60,lines.length*18+20));
  const starts=[]; let cursor=54; for(const h of heights){starts.push(cursor);cursor+=h;}
  const height=cursor+24,s=svg('dash-lollipop',`0 0 1200 ${height}`,'Persentase capaian indikator dukungan manajemen.');
  const left=410,right=1040,max=Math.ceil(Math.max(140,...rows.map(r=>r.achievement))*1.08/20)*20,pos=v=>left+v/max*(right-left);
  for(let v=0;v<=max;v+=20){add(s,'line',{x1:pos(v),x2:pos(v),y1:42,y2:height-16,class:'sap-gridline'});if(v!==100)add(s,'text',{x:pos(v),y:31,'text-anchor':'middle','font-size':12},percent(v));}
  add(s,'text',{x:24,y:31,'font-size':14,'font-weight':700},'Indikator');
  add(s,'line',{x1:pos(100),x2:pos(100),y1:40,y2:height-16,stroke:'#c59b3d','stroke-width':2,'stroke-dasharray':'6 6'});
  add(s,'rect',{x:pos(100)-25,y:5,width:50,height:22,rx:11,fill:'#f3d992'});add(s,'text',{x:pos(100),y:21,'text-anchor':'middle','font-size':12,'font-weight':700},'100%');
  rows.forEach((r,i)=>{const top=starts[i], h=heights[i], yy=top+h/2,lines=widths[i];
   if(i%2===0)add(s,'rect',{x:8,y:top,width:1184,height:h-4,rx:8,fill:'#edf7f1'});
   const label=add(s,'text',{x:24,y:yy-(lines.length-1)*9+5,'font-size':14});lines.forEach((l,j)=>add(label,'tspan',{x:24,dy:j?18:0},l));
   const stem=add(s,'rect',{x:left,y:yy-7,width:Math.max(0,pos(r.achievement)-left),height:14,rx:7,fill:'url(#dash-lollipop-teal)'});
   const dot=add(s,'circle',{cx:pos(r.achievement),cy:yy,r:8,fill:'url(#dash-lollipop-teal)',stroke:'#d0a03b','stroke-width':2});add(dot,'title',{},`${r.label} · Capaian ${percent(r.achievement)} · Target ${formatNumber(r.target)} · Realisasi ${formatNumber(r.actual)}`);
   const pill=add(s,'rect',{x:pos(r.achievement)+14,y:yy-14,width:90,height:28,rx:14,fill:'#fff6df',stroke:'#ecd6a6'});const value=add(s,'text',{x:pos(r.achievement)+59,y:yy+4,'text-anchor':'middle','font-size':15,'font-weight':700},percent(r.achievement));
   motions.push(t=>{const v=r.achievement*t;stem.setAttribute('width',Math.max(0,pos(v)-left));dot.setAttribute('cx',pos(v));pill.setAttribute('x',pos(v)+14);value.setAttribute('x',pos(v)+59);});
  });
 }
 function animate(){cancelAnimationFrame(frame);if(exportPaused){motions.forEach(fn=>fn(1));return;}if(reduced.matches||document.hidden){motions.forEach(fn=>fn(1));return;}const start=performance.now();motions.forEach(fn=>fn(0));function tick(now){if(document.hidden){motions.forEach(fn=>fn(1));return;}const t=Math.min(1,(now-start)/900),e=1-(1-t)**3;motions.forEach(fn=>fn(e));if(t<1)frame=requestAnimationFrame(tick);}frame=requestAnimationFrame(tick);}
 function render(){cancelAnimationFrame(frame);motions=[];const ports=data.ports.filter(r=>!isTotal(r)),total=data.ports.find(isTotal);plotStats(ports);
  if(ports.length){donut(ports,total);line(ports);}else for(const id of ['dash-donut','dash-line'])document.getElementById(id).textContent='Belum ada data pelabuhan/bandara.';
  if(data.management.length)lollipop(data.management);else document.getElementById('dash-lollipop').textContent='Belum ada data dukungan manajemen.';animate();
 }
 function apply(payload){if(exportPaused)return;if(!payload.table){status.textContent=(data?'Grafik sebelumnya tetap ditampilkan. ':'')+(payload.message||'Belum ada data grafik.');status.className='live-status live-warning';return;}
  const next=normalizeSheet(payload.table),signature=JSON.stringify(next);data=next;if(signature!==fingerprint){fingerprint=signature;render();}
  const time=payload.updatedAt?new Date(payload.updatedAt).toLocaleString('id-ID',{timeZone:'Asia/Makassar'}):'';
  status.textContent=(payload.origin==='live'?'Google Sheets berhasil dibaca':payload.origin==='last_good'?'Data Sheets terakhir yang berhasil dibaca':'Data awal dari unggahan')+(time?' · '+time+' WITA':'')+'. '+(payload.message||'');status.className='live-status '+(payload.origin==='live'?'live-ok':'live-warning');
  window.sakiraDashboardExport={data:JSON.parse(JSON.stringify(data)),updatedAt:payload.updatedAt||null,origin:payload.origin||null};
 }
 async function refresh(){if(busy||!config.endpoint)return;busy=true;button.disabled=true;try{const response=await fetch(config.endpoint,{headers:{Accept:'application/json'},cache:'no-store',signal:AbortSignal.timeout(90000)});if(!response.ok)throw new Error('HTTP '+response.status);apply(await response.json());}catch(error){status.textContent=(data?'Grafik tetap memakai data sebelumnya. ':'')+'Pembaruan belum berhasil. Periksa sumber Sheets dan koneksi. '+error.message;status.className='live-status live-warning';}finally{busy=false;button.disabled=false;}}
 window.addEventListener('sakira:export-freeze',()=>{exportPaused=true;cancelAnimationFrame(frame);motions.forEach(fn=>fn(1));});window.addEventListener('sakira:export-resume',()=>{exportPaused=false;if(data)animate();});
 document.getElementById('dash-replay').addEventListener('click',()=>{if(data)animate();});button.addEventListener('click',refresh);if(config.initial)try{apply(config.initial);}catch(error){status.textContent=error.message;}refresh();setInterval(()=>{if(!document.hidden)refresh();},60000);document.addEventListener('visibilitychange',()=>{if(document.hidden){cancelAnimationFrame(frame);}else{if(data)animate();refresh();}});reduced.addEventListener('change',()=>{if(data)animate();});
}
