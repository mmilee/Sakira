(() => {
  'use strict';
  const dataEl = document.getElementById('ik-kumulatif-data');
  const chart = document.querySelector('[data-ik-chart]');
  const status = document.querySelector('[data-ik-status]');
  const total = document.querySelector('[data-ik-total]');
  const title = document.querySelector('[data-ik-title]');
  const parameters = ['Alat Angkut', 'Orang', 'Barang', 'Lingkungan'];
  const buttons = [...document.querySelectorAll('[data-ik-category]')];
  if (!dataEl || !chart || !status || !total || !buttons.length) return;
  const labels = ['Kantor Induk - Pelabuhan Banjarmasin', 'Wilayah Kerja Bandara SN', 'Wilayah Kerja Kotabaru', 'Wilayah Kerja Batulicin', 'Wilayah Kerja Satui', 'Wilayah Kerja Kintap', 'Wilayah Kerja Sei Puting'];
  const shortLabels = [['Kantor Induk', 'Pelabuhan Banjarmasin'], ['Wilayah Kerja', 'Bandara SN'], ['Wilayah Kerja', 'Kotabaru'], ['Wilayah Kerja', 'Batulicin'], ['Wilayah Kerja', 'Satui'], ['Wilayah Kerja', 'Kintap'], ['Wilayah Kerja', 'Sei Puting']];
  const ns = 'http://www.w3.org/2000/svg';
  const num = new Intl.NumberFormat('id-ID', {maximumFractionDigits: 2});
  let data; try { data = JSON.parse(dataEl.textContent); } catch (_) { return; }
  let active = 0;
  const element = (tag, attrs, content) => {
    const node = document.createElementNS(ns, tag);
    for (const [key, value] of Object.entries(attrs)) node.setAttribute(key, String(value));
    if (content !== undefined) node.textContent = content;
    return node;
  };
  function niceStep(max) {
    const rough = max / 5;
    const power = Math.pow(10, Math.floor(Math.log10(rough || 1)));
    const normalized = rough / power;
    return (normalized <= 1 ? 1 : normalized <= 2 ? 2 : normalized <= 5 ? 5 : 10) * power;
  }
  function render() {
    if (title) {
      const year = Number(title.dataset.year || data.year);
      const semester = Number(title.dataset.semester || data.semester);
      const introduction = document.createElement('span');
      introduction.className = 'ik-title-line';
      introduction.textContent = 'Pelabuhan/Bandara yang Melakukan Pengawasan';
      const period = document.createElement('span');
      period.className = 'ik-title-line';
      period.textContent = parameters[active] + ' Semester ' + semester + ' Tahun ' + year;
      title.replaceChildren(introduction, document.createTextNode(' '), period);
      chart.setAttribute('aria-label', title.textContent);
    }
    buttons.forEach((button, index) => button.setAttribute('aria-pressed', index === active ? 'true' : 'false'));
    chart.replaceChildren();
    const item = (data.items || [])[active];
    total.textContent = item && typeof item.total === 'number' ? num.format(item.total) : '—';
    const values = item && Array.isArray(item.values) ? item.values : [];
    const valid = values.filter(value => typeof value === 'number' && Number.isFinite(value));
    if (data.error || !item || item.error || !valid.length || valid.some(value => value < 0)) {
      const message = data.error || item?.error || (valid.some(value => value < 0) ? 'Nilai negatif belum dapat ditampilkan pada grafik ini.' : 'Belum ada data untuk kategori ini.');
      status.textContent = message;
      chart.append(element('text', {x:525,y:160,'text-anchor':'middle',class:'axis'}, message));
      return;
    }
    status.textContent = data.updated ? 'Diperbarui: ' + data.updated : (data.source_label || 'Sumber: Google Sheets');
    const max = Math.max(...valid, 0); const step = niceStep(max || 1); const top = Math.max(step, Math.ceil(max / step) * step);
    const left=84, right=1025, baseline=285, height=215, width=right-left, stepX=width/7;
    const defs=element('defs',{}); const gradient=element('linearGradient',{id:'ik-emerald',x1:'0%',y1:'0%',x2:'100%',y2:'0%'});
    [['0%','#005043'],['50%','#08775d'],['100%','#00483c']].forEach(([offset,color])=>gradient.append(element('stop',{offset,'stop-color':color})));
    defs.append(gradient); chart.append(defs);
    for (let n=0; n<=5; n++) {
      const value=top*n/5, y=baseline-height*n/5;
      chart.append(element('line',{x1:left,y1:y,x2:right,y2:y,class:'grid'}));
      chart.append(element('text',{x:left-12,y:y+4,'text-anchor':'end',class:'axis'},num.format(value)));
    }
    const points=[];
    labels.forEach((label,i)=>{
      const x=left+stepX*(i+.5), v=values[i];
      const location = element('text',{x,y:baseline+23,'text-anchor':'middle',class:'location'});
      location.append(element('title',{},label));
      shortLabels[i].forEach((part,line)=>location.append(element('tspan',{x,dy:line===0?0:16},part)));
      chart.append(location);
      if (typeof v !== 'number' || !Number.isFinite(v)) { points.push(null); chart.append(element('text',{x,y:baseline-8,'text-anchor':'middle',class:'value'},'—')); return; }
      const barHeight=Math.max(0,height*v/top), y=baseline-barHeight, barWidth=Math.min(62,stepX*.55);
      if (v > 0) {
        const group=element('g',{class:'bar'});
        group.append(element('title',{}, label + ': ' + num.format(v)));
        group.append(element('rect',{x:x-barWidth/2,y,width:barWidth,height:barHeight,rx:8,fill:'url(#ik-emerald)'}));
        group.append(element('rect',{x:x-barWidth/2,y,width:barWidth,height:Math.min(5,barHeight),rx:3,fill:'#dca72a'}));
        chart.append(group);
      }
      chart.append(element('text',{x,y:Math.max(17,y-10),'text-anchor':'middle',class:'value'},num.format(v)));
      points.push({x,y});
    });
    let path='',prev=null;
    points.forEach(p=>{if (!p){prev=null;return;} if(!prev){path+='M '+p.x+' '+p.y+' ';}else{const m=(prev.x+p.x)/2;path+='C '+m+' '+prev.y+' '+m+' '+p.y+' '+p.x+' '+p.y+' ';}prev=p;});
    if(path) chart.append(element('path',{d:path,class:'line'}));
  }
  buttons.forEach((button,index)=>button.addEventListener('click',()=>{active=index;render();}));
  render();
  setInterval(async () => {
    if (document.hidden) return;
    try {
      const res=await fetch(window.location.href,{credentials:'same-origin',cache:'no-store',headers:{'X-Requested-With':'XMLHttpRequest'}});
      if(!res.ok) return;
      const page=new DOMParser().parseFromString(await res.text(),'text/html');
      const next=page.getElementById('ik-kumulatif-data');
      if(next){const parsed=JSON.parse(next.textContent); if(JSON.stringify(parsed)!==JSON.stringify(data)){data=parsed;render();}}
    } catch (_) { /* Keep last successfully rendered values. */ }
  }, 90000);
})();
