(()=>{'use strict';
const sync=()=>document.body.classList.toggle('oy-modal-open',Boolean(document.querySelector('.oy-dialog[open]')));
const open=dialog=>{if(dialog&&!dialog.open){dialog.showModal();sync();}};
document.querySelectorAll('[data-oy-open]').forEach(button=>button.addEventListener('click',()=>open(document.getElementById(button.dataset.oyOpen))));
document.querySelectorAll('.oy-dialog').forEach(dialog=>{dialog.querySelectorAll('[data-oy-close]').forEach(button=>button.addEventListener('click',()=>dialog.close()));dialog.addEventListener('close',sync);dialog.addEventListener('click',event=>{if(event.target!==dialog)return;const box=dialog.getBoundingClientRect();if(event.clientX<box.left||event.clientX>box.right||event.clientY<box.top||event.clientY>box.bottom)dialog.close();});});
open(document.querySelector('[data-oy-reopen]'));
})();
