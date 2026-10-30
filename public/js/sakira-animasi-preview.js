(() => {
 'use strict';
 const root=document.querySelector('.sap');if(!root)return;
 const NS='http://www.w3.org/2000/svg';
 const el=(tag,attrs={},parent,text)=>{const node=document.createElementNS(NS,tag);for(const[k,v]of Object.entries(attrs))node.setAttribute(k,v);if(text!==undefined)node.textContent=text;parent.appendChild(node);return node;};
 const format=v=>v.toLocaleString('id-ID',{maximumFractionDigits:2})+'%';
 const locations=['Banjarmasin','Bandara SN','Kotabaru','Batulicin','Satui','Kintap','Sei Puting'];
 const achievements=[100,100,100,100,75,100,100];
 const svg=document.getElementById('sap-line');const x=i=>62+i*86,y=v=>332-v/125*275;
 [0,25,50,75,100,125].forEach(v=>{el('line',{x1:52,x2:590,y1:y(v),y2:y(v),class:'sap-gridline'},svg);el('text',{x:44,y:y(v)+4,'text-anchor':'end','font-size':12},svg,v+'%');});
 el('line',{x1:52,x2:590,y1:332,y2:332,class:'sap-axis'},svg);
 locations.forEach((name,i)=>{const text=el('text',{x:x(i),y:357,'text-anchor':'middle','font-size':11},svg);name.split(' ').forEach((word,j)=>el('tspan',{x:x(i),dy:j?14:0},text,word));});
 const target=el('path',{d:locations.map((_,i)=>(i?'L':'M')+x(i)+' '+y(76)).join(' '),class:'sap-line-target'},svg);
 const result=el('path',{d:achievements.map((v,i)=>(i?'L':'M')+x(i)+' '+y(v)).join(' '),class:'sap-line-result'},svg);
 const linePoints=[];
 achievements.forEach((v,i)=>{const group=el('g',{},svg);el('circle',{cx:x(i),cy:y(v),r:4,fill:'#007f7d'},group);el('circle',{cx:x(i),cy:y(76),r:3,fill:'#345ad5'},group);el('text',{x:x(i),y:y(v)-12,'text-anchor':'middle','font-size':12,class:'sap-value'},group,v+'%');el('text',{x:x(i),y:y(76)+20,'text-anchor':'middle','font-size':10},group,'76%');linePoints.push(group);});
 const lolli=document.getElementById('sap-lollipop');const left=345,width=665,pos=v=>left+v/140*width;
 [0,50,100,140].forEach(v=>{el('line',{x1:pos(v),x2:pos(v),y1:40,y2:332,class:'sap-gridline'},lolli);el('text',{x:pos(v),y:359,'text-anchor':'middle','font-size':12},lolli,v+'%');});
 el('line',{x1:pos(100),x2:pos(100),y1:28,y2:332,stroke:'#c49a3b','stroke-width':2,'stroke-dasharray':'6 6'},lolli);el('text',{x:pos(100),y:18,'text-anchor':'middle','font-size':11},lolli,'Target tercapai · 100%');
 const indicators=[['Nilai Sistem Akuntabilitas Kinerja','Instansi Pemerintah (SAKIP)',104.94],['Kinerja Anggaran','',127.85],['Rekomendasi Badan Pemeriksa','Keuangan (BPK)',105.26],['Realisasi Anggaran','',104.23],['Layanan Dukungan Manajemen','',100],['Zero Tolerance','',100]];
 const marks=indicators.map(([name,sub,v],i)=>{const yy=58+i*49;const text=el('text',{x:left-20,y:sub?yy-5:yy+4,'text-anchor':'end','font-size':12},lolli,name);if(sub)el('tspan',{x:left-20,dy:17},text,sub);const line=el('line',{x1:left,x2:pos(v),y1:yy,y2:yy,stroke:'#007f7d','stroke-width':2.3},lolli);const dot=el('circle',{cx:pos(v),cy:yy,r:8,fill:'#007f7d',stroke:'#d2ad52','stroke-width':3},lolli);const label=el('text',{x:pos(v)+14,y:yy+4,'font-size':12,class:'sap-value'},lolli,format(v));return{v,line,dot,label};});
 const good=document.getElementById('sap-ring-good'),low=document.getElementById('sap-ring-low'),circ=2*Math.PI*88;
 let frame=0;const reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
 const ease=t=>1-Math.pow(1-t,3);const clamp=t=>Math.max(0,Math.min(1,t));
 function draw(t){const progress=ease(clamp(t/1100));good.setAttribute('stroke-dasharray',`${circ*6/7*progress} ${circ}`);low.setAttribute('stroke-dasharray',`${circ/7*progress} ${circ}`);const q=ease(clamp((t-150)/1200));[target,result].forEach(path=>{const len=path.getTotalLength();path.style.strokeDasharray=String(len);path.style.strokeDashoffset=String(len*(1-q));});linePoints.forEach((g,i)=>g.style.opacity=q>=i/6?1:0);marks.forEach((m,i)=>{const v=m.v*ease(clamp((t-350-i*85)/1000));m.line.setAttribute('x2',pos(v));m.dot.setAttribute('cx',pos(v));m.label.setAttribute('x',pos(v)+14);m.label.textContent=format(v);});}
 function play(){cancelAnimationFrame(frame);if(reduced){draw(10000);return;}const start=performance.now();draw(0);function tick(now){const t=now-start;draw(t);if(t<2000)frame=requestAnimationFrame(tick);else draw(10000);}frame=requestAnimationFrame(tick);}
 document.getElementById('sap-replay').addEventListener('click',play);play();
})();
