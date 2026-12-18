(() => {
  'use strict';
  const chart=document.querySelector('[data-ik-chart]');
  const host=chart?.closest('.ik-graph-scroll');
  if (!chart || !host || chart.dataset.ikpReady==='1') return;
  chart.dataset.ikpReady='1';host.classList.add('ikp-host');
  const layer=document.createElement('div');layer.className='ikp-hit-layer';layer.setAttribute('role','group');layer.setAttribute('aria-label','Keterangan indikator per wilayah kerja');layer.hidden=true;host.append(layer);
  const tip=document.createElement('div');tip.id='sakira-port-tooltip';tip.setAttribute('role','tooltip');tip.hidden=true;
  const indicator=document.createElement('strong');indicator.className='ikp-indicator';
  const region=document.createElement('div');region.className='ikp-region';
  const bottom=document.createElement('div');bottom.className='ikp-bottom';
  const period=document.createElement('span');period.className='ikp-period';
  const value=document.createElement('b');value.className='ikp-value';
  bottom.append(period,value);tip.append(indicator,region,bottom);document.body.append(tip);
  let activeHit=null,pinnedHit=null,queued=false,bounds=null;
  const number=(node,key)=>Number.parseFloat(node.getAttribute(key));
  const clean=text=>String(text??'').replace(/\s+/g,' ').trim();
  function hide(){
    activeHit?.removeAttribute('aria-describedby');tip.hidden=true;activeHit=null;pinnedHit=null;
  }
  function place(hit,event){
    const size=tip.getBoundingClientRect(), target=hit.getBoundingClientRect();
    const x=event&&Number.isFinite(event.clientX)?event.clientX:target.left+target.width/2;
    const y=event&&Number.isFinite(event.clientY)?event.clientY:target.top+Math.min(90,target.height/2);
    tip.style.left=Math.max(12,Math.min(x+12,window.innerWidth-size.width-12))+'px';
    tip.style.top=Math.max(12,Math.min(y-size.height-12,window.innerHeight-size.height-12))+'px';
  }
  function show(hit,item,event){
    if(activeHit!==hit)activeHit?.removeAttribute('aria-describedby');
    activeHit=hit;indicator.textContent=item.indicator;region.textContent=item.region;period.textContent=item.period;value.textContent=item.value;
    tip.hidden=false;hit.setAttribute('aria-describedby',tip.id);place(hit,event);
  }
  function makeHit(item){
    const hit=document.createElement('button');hit.type='button';hit.className='ikp-hit';
    hit.setAttribute('aria-label',[item.indicator,item.region,item.period,item.value].filter(Boolean).join('. '));
    hit.addEventListener('pointerenter',event=>{if(event.pointerType!=='touch'&&!pinnedHit)show(hit,item,event);});
    hit.addEventListener('pointermove',event=>{if(activeHit===hit&&!pinnedHit&&event.pointerType!=='touch')place(hit,event);});
    hit.addEventListener('pointerleave',()=>{if(!pinnedHit&&document.activeElement!==hit)hide();});
    hit.addEventListener('focus',()=>{pinnedHit=null;show(hit,item);});
    hit.addEventListener('blur',()=>{if(pinnedHit!==hit)hide();});
    hit.addEventListener('click',()=>{if(pinnedHit===hit)hide();else{pinnedHit=hit;show(hit,item);}});
    return hit;
  }
  function position(){
    if(!bounds||!layer.children.length){layer.hidden=true;return;}
    const matrix=chart.getScreenCTM?.();
    if(!matrix){layer.hidden=true;return;}
    const start={x:matrix.a*bounds.left+matrix.c*bounds.top+matrix.e,y:matrix.b*bounds.left+matrix.d*bounds.top+matrix.f};
    const end={x:matrix.a*bounds.right+matrix.c*bounds.bottom+matrix.e,y:matrix.b*bounds.right+matrix.d*bounds.bottom+matrix.f};
    if(end.x<=start.x||end.y<=start.y){layer.hidden=true;return;}
    const box=host.getBoundingClientRect();
    layer.style.left=(start.x-box.left+host.scrollLeft-host.clientLeft)+'px';
    layer.style.top=(start.y-box.top+host.scrollTop-host.clientTop)+'px';
    layer.style.width=(end.x-start.x)+'px';layer.style.height=(end.y-start.y)+'px';layer.hidden=false;
  }
  function sync(){
    const focused=[...layer.children].indexOf(document.activeElement);hide();
    const locations=[...chart.querySelectorAll('text.location')];
    const values=[...chart.querySelectorAll('text.value')];
    const grids=[...chart.querySelectorAll('line.grid')];
    if(!locations.length||!grids.length){bounds=null;layer.replaceChildren();position();return;}
    const x1=grids.map(node=>number(node,'x1')),x2=grids.map(node=>number(node,'x2')),ys=grids.map(node=>number(node,'y1'));
    bounds={left:Math.min(...x1),right:Math.max(...x2),top:Math.min(...ys),bottom:Math.max(...ys)};
    if(!Object.values(bounds).every(Number.isFinite)){bounds=null;layer.replaceChildren();position();return;}
    const selected=document.querySelector('[data-ik-category][aria-pressed="true"]');
    const heading=document.querySelector('[data-ik-title]');
    const category=clean(selected?.textContent);
    const label=category?'Pengawasan '+category:(clean(heading?.textContent)||'Pengawasan pelabuhan/bandara');
    const semester=heading?.dataset.semester,year=heading?.dataset.year;
    const when=[semester?'Semester '+semester:'',year||''].filter(Boolean).join(' · ');
    const items=locations.map(location=>{
      const x=number(location,'x');
      const found=values.find(node=>Math.abs(number(node,'x')-x)<.01);
      const title=location.querySelector('title');
      const name=title?clean(title.textContent):[...location.querySelectorAll('tspan')].map(node=>clean(node.textContent)).join(' ');
      return{x,region:name,indicator:label,period:when,value:found?clean(found.textContent):'—'};
    }).filter(item=>Number.isFinite(item.x)&&item.region).sort((a,b)=>a.x-b.x);
    layer.style.setProperty('--ikp-columns',String(items.length||1));layer.replaceChildren(...items.map(makeHit));position();
    if(focused>=0&&layer.children[focused])layer.children[focused].focus({preventScroll:true});
  }
  function schedule(){
    hide();if(queued)return;queued=true;
    requestAnimationFrame(()=>{queued=false;sync();});
  }
  new MutationObserver(schedule).observe(chart,{childList:true,subtree:true,characterData:true});
  if(typeof ResizeObserver!=='undefined'){
    const observer=new ResizeObserver(position);observer.observe(chart);observer.observe(host);
  }
  window.addEventListener('resize',()=>{hide();position();});
  window.addEventListener('scroll',hide,true);
  document.addEventListener('pointerdown',event=>{if(!layer.contains(event.target))hide();});
  document.addEventListener('keydown',event=>{if(event.key==='Escape')hide();});
  document.addEventListener('visibilitychange',()=>{if(document.hidden)hide();});
  sync();
})();
