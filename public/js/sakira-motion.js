/* Progressive enhancement: content stays visible when JS is unavailable. */
(() => {
 'use strict';
 if (window.sakiraMotionReady) return;
 window.sakiraMotionReady = true;
 const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
 const root = document.querySelector('.sakira-page-body') || document.querySelector('main') || document.body;
 const played = new WeakSet();
 const active = new Set();
 const selector = 'article,[class$="-card"],.sp-welcome,.sakira-luxe-heading,.sp-app-grid>a,[data-sk-motion]';
 let observer;
 function play(el) {
   if (played.has(el) || reduced.matches || document.hidden || !el.animate) return;
   if (el.closest('dialog,[role="dialog"],[hidden]') || !el.getClientRects().length) return;
   played.add(el);
   // Opacity only: no transformed ancestors to disturb fixed popups/export menus.
   const animation = el.animate([{opacity:0.45},{opacity:1}], {duration:280,easing:'ease-out'});
   active.add(animation);
   animation.onfinish = animation.oncancel = () => active.delete(animation);
 }
 function scan(node) {
   if (!(node instanceof Element) || reduced.matches) return;
   const items = [...(node.matches(selector) ? [node] : []),...node.querySelectorAll(selector)];
   items.forEach(el => {
     if (el.closest('dialog,[role="dialog"],[hidden]') || played.has(el)) return;
     if (observer) observer.observe(el); else play(el);
   });
 }
 if ('IntersectionObserver' in window) {
   observer = new IntersectionObserver(entries => entries.forEach(entry => {
     if (entry.isIntersecting && !document.hidden) {play(entry.target);observer.unobserve(entry.target);}
   }), {threshold:0.08});
 }
 scan(root);
 const hero = document.querySelector('.sk-office-hero');
 let heroVisible = false;
 const updateArt = () => hero?.classList.toggle('sk-art-visible',heroVisible && !document.hidden && !reduced.matches);
 if (hero && 'IntersectionObserver' in window) {
   const artObserver = new IntersectionObserver(entries => {heroVisible=entries[0].isIntersecting;updateArt();},{threshold:0.1});
   artObserver.observe(hero);
   document.addEventListener('visibilitychange',updateArt);
   reduced.addEventListener('change',updateArt);
   window.addEventListener('beforeprint',()=>hero.classList.remove('sk-art-visible'));
   window.addEventListener('afterprint',updateArt);
 }
 // Only additions, not every value/attribute change; no polling or network request.
 const changes = new MutationObserver(records => {
   records.forEach(record => record.addedNodes.forEach(node => scan(node)));
 });
 changes.observe(root,{childList:true,subtree:true});
 function finish() {active.forEach(animation => animation.cancel());active.clear();}
 reduced.addEventListener('change', () => {finish();if (reduced.matches) observer?.disconnect();else scan(root);});
 document.addEventListener('visibilitychange', () => {if(document.hidden) finish();else scan(root);});
 window.addEventListener('beforeprint',finish);
 window.addEventListener('pagehide',finish);
})();
