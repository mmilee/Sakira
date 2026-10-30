(() => {
    const month = document.getElementById('sp-month');
    const year = document.getElementById('sp-year');
    const label = document.querySelector('[data-sp-period]');
    if (!month || !year || !label) return;
    const update = () => { label.textContent = month.value + ' ' + year.value; };
    month.addEventListener('change', update);
    year.addEventListener('change', update);
})();

(() => {
    'use strict';
    const svg = document.querySelector('[data-sp-animated-chart]');
    const button = document.querySelector('[data-sp-motion]');
    if (!svg || !button) return;
    const ns = 'http://www.w3.org/2000/svg';
    const element = (tag, attrs, content) => {
        const node = document.createElementNS(ns, tag);
        Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
        if (content !== undefined) node.textContent = content;
        svg.append(node);
        return node;
    };
    const left = 48, right = 735, top = 22, bottom = 245;
    [0,25,50,75,100].forEach(value => {
        const y = bottom - value / 100 * (bottom - top);
        element('line', {x1:left,x2:right,y1:y,y2:y,stroke:value === 100 ? '#bea25e' : '#e3e9dc','stroke-dasharray':value === 100 ? '5 5' : '0'});
        element('text', {x:left-8,y:y+4,'text-anchor':'end',fill:'#778875','font-size':12},value+'%');
    });
    const gradients = element('defs', {});
    const gradient = document.createElementNS(ns, 'linearGradient');
    gradient.id = 'sp-demo-bar'; gradient.setAttribute('x2','0'); gradient.setAttribute('y2','1');
    [['0%','#39a486'],['100%','#095b42']].forEach(([offset,color]) => {const stop = document.createElementNS(ns,'stop');stop.setAttribute('offset',offset);stop.setAttribute('stop-color',color);gradient.append(stop);});
    gradients.append(gradient);
    const bars = [], labels = [];
    for (let i=0;i<7;i++) {
        const center = left + (i+.5)*(right-left)/7;
        element('rect',{x:center-24,y:top,width:48,height:bottom-top,rx:7,fill:'#eef3e7'});
        bars.push(element('rect',{x:center-24,y:bottom,width:48,height:0,rx:7,fill:'url(#sp-demo-bar)'}));
        labels.push(element('text',{x:center,y:bottom-10,'text-anchor':'middle',fill:'#165640','font-size':13,'font-weight':600},''));
        element('text',{x:center,y:bottom+25,'text-anchor':'middle',fill:'#6a7d66','font-size':12},'IK '+(i+1));
    }
    element('text',{x:392,y:292,'text-anchor':'middle',fill:'#9b7b39','font-size':11},'Nilai simulasi · Tidak digunakan untuk rata-rata capaian');
    const samples = [[63,78,55,86,69,92,74],[76,64,82,71,90,62,85],[58,88,73,95,65,80,70]];
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    let paused = reduced.matches, elapsed = 0, last = 0, frame = null;
    const render = () => {
        const cycle = Math.floor(elapsed / 7000);
        const progress = paused && reduced.matches ? 1 : Math.min((elapsed % 7000) / 1600,1);
        const eased = 1-Math.pow(1-progress,3);
        const previous = cycle ? samples[(cycle-1)%samples.length] : samples[0].map(()=>0);
        const next = samples[cycle%samples.length];
        bars.forEach((bar,i) => {
            const value = previous[i]+(next[i]-previous[i])*eased;
            const height = value/100*(bottom-top);
            bar.setAttribute('height',height.toFixed(2));bar.setAttribute('y',(bottom-height).toFixed(2));
            labels[i].setAttribute('y',(bottom-height-10).toFixed(2));labels[i].textContent=Math.round(value)+'%';
        });
        svg.dataset.demoCycle=String(cycle);
    };
    const updateButton = () => {button.textContent=paused?'Lanjut animasi':'Jeda animasi';button.setAttribute('aria-pressed',String(paused));};
    const tick = timestamp => {
        frame=null;
        if (paused || document.hidden) return;
        if (last) elapsed+=Math.min(timestamp-last,80);
        last=timestamp;render();frame=requestAnimationFrame(tick);
    };
    const start = () => {last=0;if (!paused && !document.hidden && frame===null) frame=requestAnimationFrame(tick);};
    const stop = () => {if(frame!==null)cancelAnimationFrame(frame);frame=null;last=0;};
    button.addEventListener('click',()=>{paused=!paused;updateButton();if(paused)stop();else start();});
    document.addEventListener('visibilitychange',()=>{if(document.hidden)stop();else start();});
    reduced.addEventListener('change',event=>{if(event.matches){paused=true;stop();render();updateButton();}});
    render();updateButton();start();
})();

(() => {
    const link = document.querySelector('[data-sp-sasaran]');
    const year = document.getElementById('sp-year');
    if (!link || !year) return;
    const update = () => {
        const destination = new URL(link.getAttribute('href'), window.location.href);
        destination.pathname = destination.pathname.replace(/\/\d+\/?$/, '/' + year.value);
        link.setAttribute('href', destination.href);
        link.setAttribute('aria-label', 'Buka Sasaran dan Indikator Kinerja tahun ' + year.value);
    };
    year.addEventListener('change', update);
    update();
})();
