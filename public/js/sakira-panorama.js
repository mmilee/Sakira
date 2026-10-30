(() => {
 'use strict';
 const scenes=[...document.querySelectorAll('.sk-panorama')];
 if(!scenes.length || window.sakiraPanoramaReady) return;
 window.sakiraPanoramaReady=true;
 const reduce=matchMedia('(prefers-reduced-motion: reduce)');
 const visible=new Set();let printing=false;
 function update(){scenes.forEach(scene=>scene.classList.toggle('sk-panorama-running',visible.has(scene)&&!document.hidden&&!reduce.matches&&!printing));}
 if('IntersectionObserver' in window){
  const observer=new IntersectionObserver(entries=>{entries.forEach(e=>{if(e.isIntersecting)visible.add(e.target);else visible.delete(e.target);});update();},{threshold:0.05});
  scenes.forEach(scene=>observer.observe(scene));
 }
 document.addEventListener('visibilitychange',update);
 reduce.addEventListener('change',update);
 window.addEventListener('beforeprint',()=>{printing=true;update();});
 window.addEventListener('afterprint',()=>{printing=false;update();});
 window.addEventListener('pagehide',()=>{visible.clear();update();});
 window.addEventListener('pageshow',()=>{scenes.forEach(s=>{const r=s.getBoundingClientRect();if(r.bottom>0&&r.top<innerHeight)visible.add(s);});update();});
 update();
})();
