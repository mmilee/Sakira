(() => {
'use strict';
function clampPosition(x,y,hostWidth,hostHeight,width,height){
 const inset=8;
 return {x:Math.max(inset,Math.min(x,Math.max(inset,hostWidth-width-inset))),y:Math.max(inset,Math.min(y,Math.max(inset,hostHeight-height-inset)))};
}
for(const root of document.querySelectorAll('.sakira-dialogue')){
 const handle=root.querySelector('.oval-face-stack'),host=root.closest('.oval-welcome,.ea-hero,.cb-pagehero,.rh-hero');
 if(!handle||!host)continue;
 handle.tabIndex=0;handle.setAttribute('role','button');
 handle.setAttribute('aria-label','Geser percakapan. Gunakan tombol panah untuk memindahkan, Enter untuk mengembalikan posisi.');
 handle.title='Tarik untuk memindahkan · Klik dua kali untuk posisi awal';
 let drag=null,moved=false,frozen=false;
 function place(x,y){
  const p=clampPosition(x,y,host.clientWidth,host.clientHeight,root.offsetWidth,root.offsetHeight);
  root.style.setProperty('position','absolute','important');
  root.style.setProperty('left',p.x+'px','important');root.style.setProperty('top',p.y+'px','important');
  root.style.setProperty('right','auto','important');root.style.setProperty('bottom','auto','important');
  root.style.setProperty('margin','0','important');moved=true;return p;
 }
 function current(){const a=root.getBoundingClientRect(),b=host.getBoundingClientRect();return{x:a.left-b.left-host.clientLeft,y:a.top-b.top-host.clientTop};}
 function constrain(){if(moved&&!drag){const p=current();place(p.x,p.y);}}
 function reset(){if(drag)return;for(const k of ['position','left','top','right','bottom','margin'])root.style.removeProperty(k);moved=false;}
 function finish(event){
  if(!drag||event.pointerId!==drag.id)return;
  const id=drag.id;drag=null;root.dataset.dragging='0';root.classList.remove('is-dragging');
  if(handle.hasPointerCapture?.(id))handle.releasePointerCapture(id);constrain();
 }
 handle.addEventListener('pointerdown',event=>{
  if(frozen||drag||event.button!==0)return;
  const p=current();drag={id:event.pointerId,x:event.clientX,y:event.clientY,left:p.x,top:p.y};
  root.dataset.dragging='1';root.classList.add('is-dragging');
  handle.setPointerCapture(event.pointerId);event.preventDefault();
 });
 handle.addEventListener('pointermove',event=>{
  if(!drag||event.pointerId!==drag.id)return;
  place(drag.left+event.clientX-drag.x,drag.top+event.clientY-drag.y);
 });
 handle.addEventListener('pointerup',finish);handle.addEventListener('pointercancel',finish);
 handle.addEventListener('lostpointercapture',finish);handle.addEventListener('dblclick',reset);
 handle.addEventListener('keydown',event=>{
  if(frozen)return;
  if(event.key==='Enter'||event.key==='Home'){event.preventDefault();reset();return;}
  const directions={ArrowLeft:[-1,0],ArrowRight:[1,0],ArrowUp:[0,-1],ArrowDown:[0,1]},d=directions[event.key];
  if(!d)return;event.preventDefault();const p=current(),step=event.shiftKey?25:10;place(p.x+d[0]*step,p.y+d[1]*step);
 });
 window.addEventListener('resize',constrain);
 if(typeof ResizeObserver!=='undefined'){const observer=new ResizeObserver(constrain);observer.observe(root);observer.observe(host);}
 window.addEventListener('sakira:export-freeze',()=>{frozen=true;});
 window.addEventListener('sakira:export-resume',()=>{frozen=false;});
}
})();
