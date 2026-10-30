(() => {
 'use strict';
 document.querySelectorAll('[data-pkm-root]').forEach(root => {
  const yearButtons=[...root.querySelectorAll('[data-pkm-year]')];
  yearButtons.forEach(button=>button.addEventListener('click',()=>{
   const year=button.dataset.pkmYear;
   yearButtons.forEach(item=>item.setAttribute('aria-pressed',String(item===button)));
   root.querySelectorAll('[data-pkm-panel]').forEach(panel=>{panel.hidden=panel.dataset.pkmPanel!==year;});
   root.querySelectorAll('[data-pkm-edit]').forEach(item=>{item.dataset.pkmOpen='pkm-edit-'+year;item.setAttribute('aria-label','Pengaturan tautan tahun '+year);});
   const url=new URL(window.location.href);url.searchParams.set('year',year);window.history.replaceState(null,'',url);
  }));
  root.querySelectorAll('[data-pkm-open]').forEach(button=>button.addEventListener('click',()=>{
   const dialog=document.getElementById(button.dataset.pkmOpen);
   if(dialog&&!dialog.open)dialog.showModal();
  }));
  root.querySelectorAll('dialog').forEach(dialog=>{
   dialog.querySelectorAll('[data-pkm-close]').forEach(button=>button.addEventListener('click',()=>dialog.close()));
   dialog.addEventListener('click',event=>{const rect=dialog.getBoundingClientRect();if(event.target===dialog&&(event.clientX<rect.left||event.clientX>rect.right||event.clientY<rect.top||event.clientY>rect.bottom))dialog.close();});
   if(dialog.hasAttribute('data-pkm-reopen'))dialog.showModal();
  });
 });
})();
