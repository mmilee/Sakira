(() => {
'use strict';
const script = document.currentScript;
const shipUrl = script?.dataset.ship, planeUrl = script?.dataset.plane;
if (!shipUrl || !planeUrl || document.getElementById('sakira-transport-scene')) return;
const shell = document.querySelector('body.sakira-shell');
const target = shell?.querySelector('.sakira-page-body') || shell?.querySelector('main.content');
if (!target) return;
const scene = document.createElement('div');
scene.id = 'sakira-transport-scene';
scene.className = 'sakira-transport-scene';
scene.setAttribute('aria-hidden','true');
scene.dataset.sakiraMotion = 'off';
function vessel(kind, url, index) {
 const track = document.createElement('div');
 track.className = `skt-track skt-${kind}-track skt-${kind}-${index}`;
 const image = document.createElement('img');
 image.className = `skt-${kind}`;
 image.src = url; image.alt = ''; image.decoding = 'async'; image.loading = 'lazy';
 image.draggable = false;
 image.addEventListener('error',()=>{track.hidden=true;});
 track.appendChild(image);scene.appendChild(track);
}
for (let i=0;i<3;i++) vessel('ship',shipUrl,i);
for (let i=0;i<2;i++) vessel('plane',planeUrl,i);
target.appendChild(scene);
const footer = document.createElement('footer');
footer.id = 'sakira-global-footer';
footer.dataset.sakiraMotion = 'off';
footer.textContent = 'SaKiRa-BKK Kelas I Banjarmasin';
target.appendChild(footer);
let visible = !('IntersectionObserver' in window), exporting = false, loaded = 0;
const images = scene.querySelectorAll('img');
function update(){scene.classList.toggle('skt-running',visible && !document.hidden && !exporting && loaded===images.length);}
images.forEach(image=>{
 const ready=()=>{loaded++;update();};
 if(image.complete) ready();
 else {image.addEventListener('load',ready,{once:true});image.addEventListener('error',ready,{once:true});}
});
if ('IntersectionObserver' in window) {
 const observer = new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;update();},{threshold:0.05});
 observer.observe(scene);
}
document.addEventListener('visibilitychange',update);
window.addEventListener('beforeprint',()=>{exporting=true;update();});
window.addEventListener('afterprint',()=>{exporting=false;update();});
window.addEventListener('sakira:export-freeze',()=>{exporting=true;update();});
window.addEventListener('sakira:export-resume',()=>{exporting=false;update();});
update();
})();
