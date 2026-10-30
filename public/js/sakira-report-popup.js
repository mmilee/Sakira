(() => {
 'use strict';
 const dialog=document.getElementById('report-add-dialog');
 if(!dialog)return;
 document.querySelectorAll('[data-report-add]').forEach(button=>button.addEventListener('click',()=>{if(!dialog.open)dialog.showModal();}));
 dialog.querySelectorAll('[data-report-close]').forEach(button=>button.addEventListener('click',()=>dialog.close()));
 dialog.addEventListener('click',event=>{const r=dialog.getBoundingClientRect();if(event.target===dialog&&(event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom))dialog.close();});
 if(dialog.hasAttribute('data-report-reopen'))dialog.showModal();
})();
