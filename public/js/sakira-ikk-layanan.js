(() => {
  'use strict';
  const panel = document.getElementById('ikk-support');
  if (!panel || panel.dataset.layananReady === '1') return;
  const body = panel.querySelector('[data-is-body]');
  const status = panel.querySelector('[data-is-status]');
  const chart = panel.querySelector('[data-sl-chart]');
  const graphView = panel.querySelector('[data-sl-graph]');
  const tableView = panel.querySelector('[data-sl-table]');
  const count = panel.querySelector('[data-sl-count]');
  const empty = panel.querySelector('[data-sl-empty]');
  const pager = panel.querySelector('[data-sl-pager]');
  const previous = panel.querySelector('[data-sl-previous]');
  const next = panel.querySelector('[data-sl-next]');
  const range = panel.querySelector('[data-sl-range]');
  const tip = panel.querySelector('[data-sl-tooltip]');
  const tipName = panel.querySelector('[data-sl-tip-name]');
  const tipValue = panel.querySelector('[data-sl-tip-value]');
  const switches = [...panel.querySelectorAll('[data-sl-mode]')];
  if ([body,status,chart,graphView,tableView,count,empty,pager,previous,next,range,tip,tipName,tipValue].some(node => !node)) return;
  panel.dataset.layananReady = '1';
  const pageSize = 8;
  const ns = 'http://www.w3.org/2000/svg';
  const format = new Intl.NumberFormat('id-ID',{maximumFractionDigits:4});
  let rows = [], page = 0, mode = 'graph', queued = false, activeHit = null, pinnedHit = null;

  // The existing table already contains the service's Indonesian formatted values.
  function parseValue(value) {
    let text = String(value ?? '').trim().replace(/[\u00a0\u202f]/g,' ').replace(/\u2212/g,'-');
    if (!text || /^(?:[—–-]|n\/?a|null|undefined)$/i.test(text) || text.startsWith('#')) return null;
    text = text.replace(/\s*%\s*$/,'').replace(/\s+/g,'');
    const negative = /^\(.*\)$/.test(text);
    if (negative) text = text.slice(1,-1);
    if (!/^[+-]?[\d.,]+$/.test(text)) return null;
    if (text.includes(',')) {
      if (!/^[+-]?(?:\d{1,3}(?:\.\d{3})+|\d+),\d+$/.test(text)) return null;
      text = text.replace(/\./g,'').replace(',','.');
    } else if (/^[+-]?\d{1,3}(?:\.\d{3})+$/.test(text)) {
      text = text.replace(/\./g,'');
    } else if (!/^[+-]?\d+(?:\.\d+)?$/.test(text)) return null;
    const result = Number(text) * (negative ? -1 : 1);
    return Number.isFinite(result) ? result : null;
  }
  function svgNode(tag, attributes = {}, text) {
    const node = document.createElementNS(ns,tag);
    for (const [key,value] of Object.entries(attributes)) node.setAttribute(key,String(value));
    if (text !== undefined) node.textContent = String(text);
    return node;
  }
  function hideTip() {
    if (activeHit) activeHit.removeAttribute('aria-describedby');
    tip.hidden = true; activeHit = null; pinnedHit = null;
  }
  function placeTip(hit, point) {
    const bounds = panel.getBoundingClientRect(), target = hit.getBoundingClientRect();
    const size = tip.getBoundingClientRect();
    const x = point && Number.isFinite(point.clientX) ? point.clientX - bounds.left : target.left - bounds.left + target.width / 2;
    const y = point && Number.isFinite(point.clientY) ? point.clientY - bounds.top : target.top - bounds.top + Math.min(target.height / 2,80);
    const left = Math.max(8,Math.min(x + 12,bounds.width - size.width - 8));
    const top = Math.max(8,Math.min(y - size.height - 12,bounds.height - size.height - 8));
    tip.style.left = left + 'px'; tip.style.top = top + 'px';
  }
  function showTip(hit, item, point) {
    if (activeHit && activeHit !== hit) activeHit.removeAttribute('aria-describedby');
    activeHit = hit; tipName.textContent = item.name; tipValue.textContent = item.display || '—';
    tip.hidden = false; hit.setAttribute('aria-describedby',tip.id); placeTip(hit,point);
  }
  function makeHit(item) {
    const hit = document.createElement('button');
    hit.type = 'button'; hit.className = 'sl-hit';
    hit.setAttribute('aria-label',item.name + ': ' + (item.display || '—'));
    hit.addEventListener('pointerenter',event => {
      if (event.pointerType !== 'touch' && !pinnedHit) showTip(hit,item,event);
    });
    hit.addEventListener('pointermove',event => {
      if (activeHit === hit && !pinnedHit && event.pointerType !== 'touch') placeTip(hit,event);
    });
    hit.addEventListener('pointerleave',() => {
      if (!pinnedHit && document.activeElement !== hit) hideTip();
    });
    hit.addEventListener('focus',() => { pinnedHit = null; showTip(hit,item); });
    hit.addEventListener('blur',() => { if (pinnedHit !== hit) hideTip(); });
    hit.addEventListener('click',() => {
      if (pinnedHit === hit) hideTip();
      else { pinnedHit = hit; showTip(hit,item); }
    });
    return hit;
  }
  function domain() {
    const values = rows.map(item => item.numeric).filter(value => value !== null);
    const min = Math.min(0,...values), max = Math.max(0,...values);
    if (min === max) return {low:0,high:1,step:.25};
    const rough = (max-min)/4, power = 10 ** Math.floor(Math.log10(rough));
    const normalized = rough/power;
    const multiplier = [1,2,2.5,5,10].find(value => value >= normalized) || 10;
    const step = multiplier * power;
    return {low:Math.floor(min/step)*step,high:Math.ceil(max/step)*step,step};
  }
  function curveFor(points) {
    let path = 'M ' + points[0].x + ' ' + points[0].y;
    for (let index=1;index<points.length;index++) {
      const a=points[index-1], b=points[index], mid=(a.x+b.x)/2;
      path += ' C ' + mid + ' ' + a.y + ' ' + mid + ' ' + b.y + ' ' + b.x + ' ' + b.y;
    }
    return path;
  }
  function draw() {
    hideTip();
    const pages = Math.max(1,Math.ceil(rows.length/pageSize)); page = Math.min(page,pages-1);
    const hasNumbers = rows.some(item => item.numeric !== null);
    pager.hidden = mode !== 'graph' || rows.length <= pageSize || !hasNumbers;
    previous.disabled = page === 0; next.disabled = page >= pages-1;
    const start = page*pageSize, end = Math.min(start+pageSize,rows.length);
    range.textContent = rows.length ? (start+1) + '–' + end + ' dari ' + rows.length + ' indikator' : '';
    empty.hidden = hasNumbers; chart.hidden = !hasNumbers;
    if (!hasNumbers) { chart.replaceChildren(); return; }
    if (mode !== 'graph') return;
    const width = chart.getBoundingClientRect().width;
    if (width < 120) return;
    const {low,high,step:tickStep} = domain();
    const height = Math.round(Math.max(300,Math.min(410,width*.24)));
    const valueFont = width>=1000 ? 20 : (width<540 ? 14 : 15);
    const axisFont = width>=1000 ? 16 : 12;
    const frameTop = 28, left = 64, right = width-10, top = valueFont*2+24, bottom = height-28;
    const scale = value => bottom - (value-low)/(high-low)*(bottom-top);
    const zeroY = scale(0), visible = rows.slice(start,end);
    const columns = width < 540 ? 4 : 8;
    const nodes = [], valueGroups = [];
    for (let offset=0;offset<visible.length;offset+=columns) {
      const items = visible.slice(offset,offset+columns);
      const slots = items.length, gap = (right-left)/slots;
      const barWidth = Math.min(112,gap*.5);
      const row = document.createElement('div'); row.className = 'sl-chart-row';
      row.style.setProperty('--sl-chart-height',height+'px');
      row.style.setProperty('--sl-value-size',valueFont+'px');
      row.style.setProperty('--sl-axis-size',axisFont+'px');
      row.style.setProperty('--sl-hit-top',frameTop+'px');
      row.style.setProperty('--sl-hit-height',(bottom-frameTop)+'px');
      const svg = svgNode('svg',{class:'sl-chart-svg',width,height,viewBox:'0 0 '+width+' '+height,role:'img','aria-label':'Nilai asli indikator '+(start+offset+1)+' sampai '+(start+offset+items.length)});
      svg.append(svgNode('title',{},'Kinerja Layanan Internal & Publik'),svgNode('desc',{},items.map(item => item.name+': '+item.display).join('; ')));
      const suffix = offset, gradientId='sl-emerald-'+suffix;
      const defs=svgNode('defs'), gradient=svgNode('linearGradient',{id:gradientId,x1:'0%',y1:'0%',x2:'100%',y2:'0%'});
      gradient.append(svgNode('stop',{offset:'0%','stop-color':'#006b53'}),svgNode('stop',{offset:'48%','stop-color':'#087c62'}),svgNode('stop',{offset:'100%','stop-color':'#00523e'}));
      defs.append(gradient); svg.append(defs);
      svg.append(svgNode('rect',{class:'sl-frame','data-chart-frame':'',x:left,y:frameTop,width:right-left,height:bottom-frameTop}));
      svg.append(svgNode('text',{class:'sl-axis axis-title','data-axis':'y',x:left,y:16},'Angka asli'));
      const ticks = Math.round((high-low)/tickStep);
      for (let tick=0;tick<=ticks;tick++) {
        const value=low+tick*tickStep,y=scale(value);
        svg.append(svgNode('line',{class:'sl-grid',x1:left,y1:y,x2:right,y2:y}),svgNode('text',{class:'sl-axis',x:left-10,y:y+4,'text-anchor':'end'},format.format(value)));
      }
      const bars=[], caps=[], labels=[], segments=[]; let segment=[];
      const hitArea=document.createElement('div'); hitArea.className='sl-hit-area'; hitArea.setAttribute('role','group'); hitArea.setAttribute('aria-label','Indikator pada grafik'); hitArea.style.setProperty('--sl-columns',String(slots));
      for (const [index,item] of items.entries()) {
        const x=left+gap*(index+.5);
        hitArea.append(makeHit(item));
        if (item.numeric === null) {
          if (segment.length) segments.push(segment); segment=[];
          labels.push(svgNode('text',{class:'sl-value sl-missing',x,y:zeroY-12,'text-anchor':'middle','data-value-label':''},'—'));
          continue;
        }
        const y=scale(item.numeric),barY=Math.min(y,zeroY),barHeight=Math.abs(y-zeroY);
        bars.push(svgNode('rect',{class:'sl-bar',x:x-barWidth/2,y:barY,width:barWidth,height:barHeight,rx:Math.min(12,barHeight/2),fill:'url(#'+gradientId+')','data-value':item.numeric,'data-indicator-index':start+offset+index}));
        if (barHeight>0) caps.push(svgNode('line',{class:'sl-cap',x1:x-barWidth/2+3,x2:x+barWidth/2-3,y1:y,y2:y,'aria-hidden':'true'}));
        segment.push({x,y});
        const labelY=item.numeric<0 ? Math.min(y+valueFont+5,height-4) : y-Math.max(14,Math.round(valueFont*.9));
        labels.push(svgNode('text',{class:'sl-value',x,y:labelY,'text-anchor':'middle','data-value-label':''},item.display));
      }
      if (segment.length) segments.push(segment);
      svg.append(...bars,...caps);
      for (const points of segments) if (points.length>1) svg.append(svgNode('path',{class:'sl-curve',d:curveFor(points),'aria-hidden':'true'}));
      svg.append(...labels);
      row.append(svg,hitArea); nodes.push(row); valueGroups.push({labels,left,right});
    }
    chart.replaceChildren(...nodes);
    for (const {labels,left,right} of valueGroups) {
      const placed=[];
      for (const label of labels) {
        if (typeof label.getBBox !== 'function') continue;
        const box=label.getBBox();
        const overlaps=placed.some(a => box.x<a.x+a.width+4 && a.x<box.x+box.width+4 && box.y<a.y+a.height+4 && a.y<box.y+box.height+4);
        if (box.x<left+2 || box.x+box.width>right-2 || overlaps) label.remove();
        else placed.push(box);
      }
    }
  }
  function readTable() {
    rows=[...body.querySelectorAll('tr')].filter(row => row.cells.length>=3 && !row.cells[0].hasAttribute('colspan')).map(row => {
      const name=row.cells[1].textContent.trim(), display=row.cells[2].textContent.trim();
      return {name,display,numeric:parseValue(display)};
    });
    const loading=!rows.length && /Memuat|Menyiapkan/i.test(status.textContent);
    count.textContent=loading ? 'Memuat…' : rows.length+' indikator';
    empty.textContent=loading ? 'Menyiapkan grafik periode ini…' : (rows.length ? 'Nilai belum tersedia untuk grafik. Nama indikator dapat dilihat pada Tabel.' : 'Grafik belum tersedia. Periksa status sumber di atas.');
    draw();
  }
  function scheduleRead() {
    if (queued) return; queued=true;
    requestAnimationFrame(() => { queued=false; readTable(); });
  }
  for (const button of switches) button.addEventListener('click',() => {
    mode=button.dataset.slMode; hideTip();
    graphView.hidden=mode!=='graph'; tableView.hidden=mode!=='table';
    for (const other of switches) other.setAttribute('aria-pressed',String(other===button));
    draw();
  });
  previous.addEventListener('click',() => { if (page>0) {page--;draw();} });
  next.addEventListener('click',() => { if ((page+1)*pageSize<rows.length) {page++;draw();} });
  panel.addEventListener('keydown',event => { if (event.key==='Escape') hideTip(); });
  document.addEventListener('pointerdown',event => { if (!event.target.closest?.('#ikk-support .sl-hit')) hideTip(); });
  document.addEventListener('visibilitychange',() => { if (document.hidden) hideTip(); });
  new MutationObserver(scheduleRead).observe(body,{childList:true,subtree:true,characterData:true});
  new MutationObserver(scheduleRead).observe(status,{childList:true,subtree:true,characterData:true});
  if (typeof ResizeObserver!=='undefined') new ResizeObserver(() => { if (mode==='graph') draw(); }).observe(chart);
  else window.addEventListener('resize',draw);
  readTable();
})();
