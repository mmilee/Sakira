(() => {
'use strict';
const root=document.documentElement,splash=document.getElementById('sakira-splash');
if(!splash)return;
if(!root.classList.contains('sakira-show-splash')){splash.remove();return;}
let closed=false;
function close(){if(closed)return;closed=true;try{sessionStorage.setItem('sakira_splash_seen_v2','1');}catch{}splash.classList.add('sakira-splash-exit');setTimeout(()=>{root.classList.remove('sakira-show-splash');splash.remove();},230);}
document.getElementById('sakira-splash-skip')?.addEventListener('click',close);

})();
