/* Capture isi halaman SaKiRa dengan sesi pengguna yang sama. Tidak merayapi tautan eksternal. */
const OMIT='script,style,link,noscript,template,dialog,button,input,select,textarea,form[method="POST"],form[method="post"],.sx-tools,.sx-global-row,#sx-dialog,.sap-motion-control,.sap-motion-badge,.cg-dashboard-link,.sakira-splash,[hidden],.sidebar-account-popup';
const styles=['display','position','box-sizing','width','height','min-width','max-width','min-height','max-height','margin','padding','border','border-radius','border-collapse','border-spacing','background-color','background-image','background-size','background-position','background-repeat','color','font-family','font-size','font-weight','font-style','line-height','letter-spacing','text-align','text-decoration','text-transform','white-space','word-break','overflow-wrap','vertical-align','flex','flex-direction','flex-wrap','justify-content','align-items','align-self','gap','grid-template-columns','grid-template-rows','grid-column','grid-row','object-fit','object-position','opacity','box-shadow','fill','stroke','stroke-width','stroke-dasharray','stroke-dashoffset','text-anchor','transform','transform-origin','inset','top','left','right','bottom','z-index','isolation','overflow','visibility'];
export function allowedUrl(value,base=location.href) {
  const u=new URL(value,base);if(u.origin!==new URL(base).origin||!/^https?:$/.test(u.protocol))throw new Error('Halaman harus berasal dari aplikasi SaKiRa yang sama.');return u;
}
export function outputNodes(doc) {
  const root=doc.querySelector('.sakira-page-body');if(!root)return [];
  const candidates=[...root.querySelectorAll('.sp-stats,.sp-about,.sp-function,.sap-panel,.mh-feature,.ip-book,.ea-about,.ea-sakip,article,table')]
    .filter(n=>!n.closest('dialog,[hidden],form') && n.getBoundingClientRect().height>10);
  return candidates.filter(n=>!candidates.some(other=>other!==n&&other.contains(n))).map((node,i)=>({id:'output-'+i,node,title:(node.querySelector('h2,h3,summary,strong')?.textContent||node.getAttribute('aria-label')||'Output '+(i+1)).replace(/\s+/g,' ').trim().slice(0,150)}));
}
const delay=ms=>new Promise(resolve=>setTimeout(resolve,ms));
export async function acquirePage(item) {
  const url=allowedUrl(item.url);
  // Gunakan DOM yang sudah dimuat ketika URL sama, termasuk parameter periode.
  if(url.pathname===location.pathname && url.search===location.search)return {doc:document,win:window,release(){}};
  const frame=document.createElement('iframe');frame.title='Menyiapkan '+item.label;
  frame.style.cssText='position:fixed;left:-14000px;top:0;width:1200px;height:900px;opacity:0;pointer-events:none;border:0';
  const loaded=new Promise((resolve,reject)=>{
    const timer=setTimeout(()=>reject(new Error('Waktu muat '+item.label+' habis.')),30000);
    frame.onload=()=>{clearTimeout(timer);resolve();};frame.onerror=()=>{clearTimeout(timer);reject(new Error('Halaman '+item.label+' tidak dapat dimuat.'));};
  });
  frame.src=url.href;document.body.append(frame);
  try {
    await loaded;const doc=frame.contentDocument,win=frame.contentWindow;
    if(!doc?.querySelector('.sakira-page-body') || new URL(win.location.href).origin!==location.origin)throw new Error('Halaman '+item.label+' tidak tersedia atau perlu login.');
    if(doc.fonts?.ready)await doc.fonts.ready;
    const config=doc.getElementById('live-chart-config');
    if(config){for(let i=0;i<80;i++){if(win.sakiraDashboardExport?.data || /belum|gagal|tidak|sesuai/i.test(doc.getElementById('live-status')?.textContent||''))break;await delay(150);}}
    await delay(400);
    return {doc,win,release:()=>frame.remove()};
  }catch(err){frame.remove();throw err;}
}
async function dataImage(url,base,cache) {
  if(!url || url==='none')return null;
  const absolute=new URL(url,base).href;if(absolute.startsWith('data:'))return absolute;
  if(cache.has(absolute))return cache.get(absolute);
  const pending=(async()=>{
    try {
      const response=await fetch(absolute,{credentials:new URL(absolute).origin===location.origin?'same-origin':'omit',mode:'cors',signal:AbortSignal.timeout(12000)});
      if(!response.ok)throw new Error('HTTP '+response.status);
      const blob=await response.blob();if(!blob.type.startsWith('image/'))return null;
      return await new Promise((resolve,reject)=>{const reader=new FileReader();reader.onload=()=>resolve(reader.result);reader.onerror=reject;reader.readAsDataURL(blob);});
    }catch{return null;}
  })();cache.set(absolute,pending);return pending;
}
async function cloneDecoration(node,pseudo,win,base,cache){
  const css=win.getComputedStyle(node,pseudo);
  if(!css.content||css.content==='none'||css.content==='normal'||css.display==='none')return null;
  const copy=document.createElement('span');
  for(const key of css){const value=css.getPropertyValue(key);if(value)copy.style.setProperty(key,value);}
  copy.style.animation='none';copy.style.transition='none';copy.style.pointerEvents='none';
  if(css.content!==''&&css.content!=='""'&&css.content!=="''")copy.textContent=css.content.replace(/^["']|["']$/g,'');
  let bg=css.backgroundImage||'none';
  for(const match of bg.matchAll(/url\(["']?([^"')]+)["']?\)/g)){
    const encoded=await dataImage(match[1],base,cache);bg=bg.replace(match[0],encoded?'url("'+encoded+'")':'none');
  }
  copy.style.backgroundImage=bg;return copy;
}
async function cloneStyled(node,win,base,cache,notes) {
  if(node.nodeType===3)return document.createTextNode(node.textContent);
  if(node.nodeType!==1 || node.matches(OMIT))return null;
  const css=win.getComputedStyle(node);if(css.display==='none'||css.visibility==='hidden')return null;
  if(node.tagName==='IFRAME'||node.tagName==='OBJECT'||node.tagName==='EMBED'){
    const box=document.createElement('div');box.style.cssText='padding:18px;border:1px solid #c8d7ce;background:#eff5ee;color:#31574c;font:14px Arial;margin:12px 0;overflow-wrap:anywhere';
    const target=node.src||node.data;box.textContent='Dokumen tertaut'+(target?' — '+target:'')+' (isi dokumen dibuka dari sumber aslinya)';notes.add('Dokumen/iframe eksternal disertakan sebagai tautan, bukan seluruh isi dokumennya.');return box;
  }
  if(node.tagName==='CANVAS'){
    const img=document.createElement('img');try{img.src=node.toDataURL('image/png');}catch{notes.add('Ada kanvas yang tidak dapat disalin.');return document.createTextNode('[Grafik belum dapat disalin]');}img.style.width=node.clientWidth+'px';return img;
  }
  const copy=node.cloneNode(false);if(node.namespaceURI!=='http://www.w3.org/2000/svg')copy.removeAttribute('id');copy.removeAttribute('srcset');copy.removeAttribute('loading');
  for(const attr of [...copy.attributes])if(attr.name.startsWith('on'))copy.removeAttribute(attr.name);
  copy.removeAttribute('style');
  for(const key of css){const value=css.getPropertyValue(key);if(value)copy.style.setProperty(key,value);}
  if(node.namespaceURI==='http://www.w3.org/2000/svg')for(const key of ['fill','stroke'])copy.style.setProperty(key,copy.style.getPropertyValue(key).replace(/url\(["']?[^#)]*#([^"')]+)["']?\)/g,'url(#$1)'));
  copy.style.animation='none';copy.style.transition='none';copy.style.caretColor='transparent';
  // Kontrol dan formulir administrasi tidak disertakan.
  if(node.tagName==='DETAILS')copy.open=node.open;
  if(node.tagName==='IMG'){
    const encoded=await dataImage(node.currentSrc||node.src,base,cache);
    if(encoded)copy.src=encoded;
    else {copy.removeAttribute('src');copy.alt=node.alt||'Gambar belum tersedia';notes.add('Ada gambar eksternal yang tidak mengizinkan penyalinan; isi lainnya tetap disertakan.');}
  }
  const bg=css.backgroundImage;
  if(bg && /url\(/.test(bg)){
    let result=bg;
    for(const match of bg.matchAll(/url\(["']?([^"')]+)["']?\)/g)){
      const encoded=await dataImage(match[1],base,cache);result=result.replace(match[0],encoded?'url("'+encoded+'")':'none');
    }copy.style.backgroundImage=result;
  }
  const before=await cloneDecoration(node,'::before',win,base,cache);if(before)copy.append(before);
  for(const child of node.childNodes){const next=await cloneStyled(child,win,base,cache,notes);if(next)copy.append(next);}
  const after=await cloneDecoration(node,'::after',win,base,cache);if(after)copy.append(after);
  return copy;
}
function breaksFor(node,height,pageHeight) {
  const rootTop=node.getBoundingClientRect().top;
  const blocks=[...node.querySelectorAll('article,section,table,tr,svg,img,h1,h2,h3,p,li')].filter(n=>!n.closest(OMIT)).map(n=>{const r=n.getBoundingClientRect();return {top:r.top-rootTop,bottom:r.bottom-rootTop,height:r.height};}).filter(b=>b.height>0);
  const cuts=[0];let start=0;
  while(start<height){
    let end=Math.min(start+pageHeight,height);
    if(end<height){
      const crossing=blocks.filter(b=>b.height<=pageHeight*.85 && b.top>start+pageHeight*.4 && b.top<end && b.bottom>end);
      if(crossing.length)end=Math.min(...crossing.map(b=>b.top));
    }
    end=Math.max(start+1,Math.floor(end));cuts.push(end);start=end;
  }
  return cuts;
}
async function exportSidebar(context,base,cache,height,notes){
  const source=context.doc.querySelector('#sakira-sidebar');if(!source)return null;
  const sidebar=await cloneStyled(source,context.win,base,cache,notes);if(!sidebar)return null;
  const rect=source.getBoundingClientRect(),width=Math.max(1,Math.ceil(rect.width));
  sidebar.style.cssText+=';position:absolute!important;left:0!important;top:0!important;right:auto!important;bottom:auto!important;margin:0!important;transform:none!important;width:'+width+'px!important;min-width:'+width+'px!important;max-width:'+width+'px!important;height:'+height+'px!important;max-height:none!important';
  return {node:sidebar,width,source};
}
export async function captureNode(context,node,label,outputKey='page',orientation='landscape') {
  const paper=paperLayout(orientation),bodyWidth=paper.width-paper.margin*2,bodyHeight=paper.height-paper.margin*2;
  const {win}=context,base=context.doc.location.href,notes=new Set(),cache=new Map();
  win.dispatchEvent(new win.Event('sakira:export-freeze'));
  try {
  if(context.doc.fonts?.ready)await context.doc.fonts.ready;
  await Promise.all([...node.querySelectorAll('img')].map(img=>img.decode?.().catch(()=>{})));
  const rootRect=node.getBoundingClientRect();
  const width=Math.max(600,Math.ceil(rootRect.width));let height=Math.ceil(node.scrollHeight||rootRect.height);
  if(height>50000)throw new Error('Halaman terlalu panjang. Pilih per output agar hasilnya lebih ringan.');
  const clone=await cloneStyled(node,win,base,cache,notes);
  if(!clone)throw new Error('Bagian '+label+' belum terlihat. Buka bagiannya dahulu sebelum mencetak.');
  clone.style.cssText+=';position:relative!important;margin:0!important;left:0!important;top:0!important;transform:none!important;width:'+width+'px!important;min-width:'+width+'px!important;max-width:'+width+'px!important;height:auto!important;overflow:visible!important';
  const wrapper=document.createElementNS('http://www.w3.org/1999/xhtml','div');wrapper.style.cssText='background:#fffdf7;width:'+width+'px;position:relative';wrapper.append(clone);
  const isWholePage=node===context.doc.querySelector('.sakira-page-body');
  const sidebar=isWholePage&&orientation==='landscape'?await exportSidebar(context,base,cache,height,notes):null;
  const topbarSource=isWholePage?context.doc.querySelector('.sakira-gold-topbar'):null;
  const topbar=topbarSource?await cloneStyled(topbarSource,win,base,cache,notes):null;
  const headerHeight=topbar?Math.ceil(topbarSource.getBoundingClientRect().height)+18:0;
  height+=headerHeight;
  const sideWidth=sidebar?sidebar.width:0;
  const gap=sidebar?Math.max(12,Math.round(rootRect.left-sidebar.source.getBoundingClientRect().right)):0;
  const totalWidth=width+sideWidth+gap;
  wrapper.style.width=totalWidth+'px';wrapper.style.height=height+'px';
  clone.style.setProperty('position','absolute','important');clone.style.setProperty('left',(sideWidth+gap)+'px','important');clone.style.setProperty('top',headerHeight+'px','important');
  if(topbar){
    topbar.style.cssText+=';position:absolute!important;left:'+(sideWidth+gap)+'px!important;top:0!important;margin:0!important;transform:none!important;width:'+width+'px!important;max-width:'+width+'px!important';wrapper.prepend(topbar);
  }
  if(sidebar){sidebar.node.style.setProperty('height',height+'px','important');wrapper.prepend(sidebar.node);}
  const html=new XMLSerializer().serializeToString(wrapper),scale=fitScale(totalWidth,height,bodyWidth,bodyHeight),cuts=[0,height],pages=[];let compatibleOnly=false;
  for(let i=0;i<cuts.length-1;i++){
    const y=cuts[i],h=cuts[i+1]-y;
    const density=paper.pixelWidth/paper.width;
    const rasterWidth=Math.max(1,Math.ceil(totalWidth*scale*density)),rasterHeight=Math.max(1,Math.ceil(h*scale*density));
    const svg='<svg xmlns="http://www.w3.org/2000/svg" width="'+rasterWidth+'" height="'+rasterHeight+'" viewBox="0 0 '+totalWidth+' '+h+'"><foreignObject x="0" y="'+(-y)+'" width="'+totalWidth+'" height="'+height+'">'+html+'</foreignObject></svg>';
    const nativePrint={html,width:totalWidth,height,y,label,part:i+1,total:cuts.length-1,orientation};
    if(compatibleOnly){pages.push({canvas:null,label,output:outputKey,notes:[...notes],nativePrint});continue;}
    try {
    const image=new Image();image.src='data:image/svg+xml;charset=utf-8,'+encodeURIComponent(svg);
    await Promise.race([image.decode(),new Promise((_,reject)=>setTimeout(()=>reject(new Error('Pratinjau gambar belum dapat dimuat.')),12000))]);
    // A4 canvas with the same 10mm safe margin in every format.
    const canvas=document.createElement('canvas');
    canvas.width=paper.pixelWidth;canvas.height=paper.pixelHeight;
    const c=canvas.getContext('2d');
    c.imageSmoothingEnabled=true;c.imageSmoothingQuality='high';
    c.fillStyle='#fffdf7';c.fillRect(0,0,canvas.width,canvas.height);
    const drawWidth=rasterWidth,drawHeight=rasterHeight;
    c.drawImage(image,(canvas.width-drawWidth)/2,(canvas.height-drawHeight)/2,drawWidth,drawHeight);
    // Pemeriksaan segera: canvas yang ditolak browser tidak boleh menghasilkan unduhan kosong.
    canvas.toDataURL('image/png');pages.push({canvas,label,output:outputKey,notes:[...notes],nativePrint});
    } catch(error) {
      compatibleOnly=true;
      notes.add('Mode kompatibel: gunakan Cetak/PDF melalui dialog cetak browser. PNG belum tersedia untuk bagian yang dibatasi browser.');
      pages.push({canvas:null,label,output:outputKey,notes:[...notes],nativePrint});
    }
  }
  return pages;
  } finally {win.dispatchEvent(new win.Event('sakira:export-resume'));}
}

export function paperLayout(orientation='landscape') {
  return orientation==='portrait'?{margin:1188*10/210,width:1188,height:1680,mmWidth:210,mmHeight:297,pixelWidth:4961,pixelHeight:7016}:{margin:1680*10/297,width:1680,height:1188,mmWidth:297,mmHeight:210,pixelWidth:7016,pixelHeight:4961};
}
export function printMarkup(pages,orientation='landscape') {
  const paper=paperLayout(orientation),margin=10,contentWidth=paper.mmWidth-margin*2,contentHeight=paper.mmHeight-margin*2-.5;
  const escape=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  // Size sheets to the printable area, not to the entire paper plus browser margins.
  const css=`@page{size:A4 ${orientation==='portrait'?'portrait':'landscape'};margin:${margin}mm}*{box-sizing:border-box}html,body{margin:0!important;padding:0!important;width:${contentWidth}mm;line-height:0}.sx-print-sheet{position:relative;display:block;width:${contentWidth}mm;height:${contentHeight}mm;break-inside:avoid;page-break-inside:avoid;break-after:page;overflow:hidden;background:#fffdf7}.sx-print-sheet:last-child{break-after:auto;page-break-after:auto}.sx-print-img{position:absolute;display:block;left:-${margin}mm;top:-${margin}mm;width:${paper.mmWidth}mm;height:${paper.mmHeight}mm;max-width:none}.sx-native-clip{position:absolute;left:0;top:0;width:${contentWidth}mm;height:${contentHeight}mm;overflow:hidden;line-height:normal}body{-webkit-print-color-adjust:exact;print-color-adjust:exact}`;
  return '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Laporan SaKiRa</title><style>'+css+'</style></head><body>'+pages.map(p=>{
    if(p.canvas)return '<div class="sx-print-sheet"><img class="sx-print-img" alt="'+escape(p.label)+'" src="'+p.canvas.toDataURL('image/png')+'"></div>';
    const n=p.nativePrint,maxWidth=contentWidth*96/25.4,maxHeight=contentHeight*96/25.4,scale=fitScale(n.width,n.height,maxWidth,maxHeight),left=(maxWidth-n.width*scale)/2,top=(maxHeight-n.height*scale)/2;
    return '<div class="sx-print-sheet"><div class="sx-native-clip"><div style="position:relative;left:'+left+'px;top:'+top+'px;transform-origin:0 0;transform:scale('+scale+');width:'+n.width+'px"><div style="position:relative;top:'+(-n.y)+'px">'+n.html+'</div></div></div></div>';
  }).join('')+'</body></html>';
}

export function fitScale(width,height,maxWidth,maxHeight){
  if(![width,height,maxWidth,maxHeight].every(v=>Number.isFinite(v)&&v>0))throw new Error('Ukuran halaman tidak valid.');
  return Math.min(maxWidth/width,maxHeight/height);
}
