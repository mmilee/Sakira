(()=>{'use strict';
 const hide=node=>{if(!node)return;node.hidden=true;node.style.setProperty('display','none','important');node.setAttribute('aria-hidden','true');};
 // Secondary UI protection; authorization is enforced on the server.
 const accountPaths=new Set(['/logout','/login','/register','/forgot-password','/reset-password','/confirm-password','/password','/email/verification-notification']);
 function refresh(){
  document.querySelectorAll('form').forEach(form=>{
   const method=(form.querySelector('input[name="_method"]')?.value||form.method||'get').toUpperCase();
   if(['GET','HEAD','OPTIONS'].includes(method))return;
   let path;try{path=new URL(form.action,location.href).pathname.replace(/\/$/,'');}catch{return;}
   if(accountPaths.has(path))return;
   hide(form);
   const wrapper=form.closest('dialog,details');
   if(wrapper){hide(wrapper);if(wrapper.id)document.querySelectorAll('[aria-controls]').forEach(button=>{if(button.getAttribute('aria-controls')===wrapper.id)hide(button);});}
  });
  document.querySelectorAll('.pd-add,.pd-plus,.ip-add,.ip-plus,.rh-plus,.pm-plus,.km-plus,.km-edit,.lr-add,.lr-editor,.lr-year-editor,.lr-plus,.ev-plus,.ev-add,.oy-plus,.oy-admin,.ka-add-row,.ka-edit,.ka-edit-admin,.tp-edit,[data-target-add],[data-planning-year],.cd-source-link,.pc-manage,.monev-settings').forEach(hide);
  document.querySelectorAll('a[href]').forEach(a=>{try{const path=new URL(a.href,location.href).pathname;if(new URL(a.href,location.href).origin===location.origin && /\/(edit|create)\/?$/.test(path) && !path.includes('/password'))hide(a);}catch{}});
 }
 refresh();
})();
