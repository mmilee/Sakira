(() => {
'use strict';
if (window.sakiraHoverMotionLoaded) return;
window.sakiraHoverMotionLoaded = true;
const reduce = matchMedia('(prefers-reduced-motion: reduce)');
const mouse = matchMedia('(hover: hover) and (pointer: fine)');
const cards = '.card,.stat-card,.card-stat,.sk-card,.document-card,.ea-sakip-card,.ip-book,.oy-card,.km-card,.rh-card,.lr-overview-card,.lr-book,.report-year-card,.cb-card,.sc-card,.sap-card,.ph-book,[data-sakira-bounce]';
const controls = 'button,a[href],summary,[role="button"],input[type="submit"],input[type="button"]';
const parts = '.sk-traffic-grid > div,.sk-tile-body,.sk-document-total,.sk-wilker-box,.sk-sasaran-value,.sk-icon,.nav-icon,[data-sakira-bounce-inner]';
const running = new Map();
let frozen = false;
function stop() { for (const animation of running.values()) animation.cancel(); running.clear(); }
function bounce(node, small = false) {
 if (!node?.animate || running.has(node)) return;
 const lift = small ? 1.5 : 3;
 const animation = node.animate([
  {translate:'0 0',offset:0,easing:'cubic-bezier(.22,.61,.36,1)'},
  {translate:`0 -${lift}px`,offset:.48,easing:'cubic-bezier(.4,0,.2,1)'},
  {translate:'0 0',offset:1}
 ],{duration:680,iterations:1});
 running.set(node,animation);
 const done=()=>{if(running.get(node)===animation)running.delete(node);};
 animation.onfinish=done; animation.oncancel=done;
}
function handle(event) {
 if (reduce.matches || frozen || document.hidden) return;
 if (event.type==='pointerover' && (!mouse.matches || event.pointerType!=='mouse')) return;
 if (!(event.target instanceof Element)) return;
 const control=event.target.closest(controls);
 const inner=event.target.closest(parts);
 const node=control || inner || event.target.closest(cards);
 if (!node || node.matches(':disabled,[aria-disabled="true"],.sidebar-backdrop')
  || node.closest('[data-sakira-motion="off"],#sakira-splash,.sakira-splash')) return;
 // Moving between descendants is not a new entry into the card or button.
 if (event.relatedTarget instanceof Node && node.contains(event.relatedTarget)) return;
 bounce(node,Boolean(control || inner));
 const icon=node.querySelector('.nav-icon svg,.sk-icon svg,svg');
 if(icon) bounce(icon,true);
 const value=node.querySelector('[data-sk-value],[data-sk-wilker-value]');
 if(value) bounce(value,true);
}
document.addEventListener('pointerover',handle,{passive:true});
document.addEventListener('focusin',handle);
reduce.addEventListener('change',()=>{if(reduce.matches)stop();});
document.addEventListener('visibilitychange',()=>{if(document.hidden)stop();});
window.addEventListener('beforeprint',()=>{frozen=true;stop();});
window.addEventListener('afterprint',()=>{frozen=false;});
window.addEventListener('sakira:export-freeze',()=>{frozen=true;stop();});
window.addEventListener('sakira:export-resume',()=>{frozen=false;});
})();
