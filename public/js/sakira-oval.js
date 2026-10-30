(() => {
'use strict';
const body=document.body;
if(!body.classList.contains('sakira-oval'))return;
// Desktop expands the content grid; mobile uses a drawer at usable width.
const nav=document.getElementById('sakira-sidebar'),navToggle=document.getElementById('oval-nav-toggle'),edgeToggle=document.querySelector('.sidebar-toggle'),navShade=document.querySelector('.sidebar-backdrop'),navMobile=matchMedia('(max-width:760px)');
let navExpanded=true,navMobileOpen=false;
try{navExpanded=localStorage.getItem('sakira:sidebar-expanded:v3')!=='0';}catch{}
function renderNav(){if(!nav)return;const expanded=navMobile.matches?navMobileOpen:navExpanded;body.classList.toggle('oval-nav-expanded',!navMobile.matches&&navExpanded);body.classList.toggle('nav-mobile-open',navMobile.matches&&navMobileOpen);body.classList.remove('nav-collapsed');nav.inert=navMobile.matches&&!navMobileOpen;if(navShade)navShade.hidden=!(navMobile.matches&&navMobileOpen);for(const b of [navToggle,edgeToggle]){if(!b)continue;b.hidden=false;b.setAttribute('aria-expanded',String(expanded));b.setAttribute('aria-label',expanded?'Ciutkan menu':'Buka menu');}if(!expanded){const accountMenu=nav.querySelector('details.sidebar-account');if(accountMenu)accountMenu.open=false;}}
function toggleNav(){if(navMobile.matches)navMobileOpen=!navMobileOpen;else{navExpanded=!navExpanded;try{localStorage.setItem('sakira:sidebar-expanded:v3',navExpanded?'1':'0');}catch{}}hideTip();renderNav();}
navToggle?.addEventListener('click',toggleNav);edgeToggle?.addEventListener('click',toggleNav);
navShade?.addEventListener('click',()=>{navMobileOpen=false;renderNav();edgeToggle?.focus();});
navMobile.addEventListener('change',()=>{navMobileOpen=false;renderNav();});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&navMobile.matches&&navMobileOpen){navMobileOpen=false;renderNav();edgeToggle?.focus();}});
nav?.addEventListener('click',e=>{if(navMobile.matches&&e.target.closest('a')){navMobileOpen=false;renderNav();}});renderNav();
// One shared tooltip outside the narrow sidebar, also available on keyboard focus.
const tooltip=document.createElement('div');tooltip.className='oval-nav-tooltip';tooltip.hidden=true;tooltip.id='oval-nav-tooltip';tooltip.setAttribute('role','tooltip');body.append(tooltip);
let owner=null,touchArmed=null;
function hideTip(){if(owner)owner.removeAttribute('aria-describedby');owner=null;tooltip.hidden=true;}
function showTip(link){if(body.classList.contains('oval-nav-expanded')||body.classList.contains('nav-mobile-open'))return;hideTip();owner=link;tooltip.textContent=link.dataset.ovalTip;tooltip.hidden=false;link.setAttribute('aria-describedby',tooltip.id);const r=link.getBoundingClientRect();tooltip.style.left=Math.min(r.right+10,window.innerWidth-tooltip.offsetWidth-8)+'px';tooltip.style.top=Math.max(8,Math.min(r.top+(r.height-tooltip.offsetHeight)/2,window.innerHeight-tooltip.offsetHeight-8))+'px';}
for(const link of document.querySelectorAll('[data-oval-tip]')){link.addEventListener('mouseenter',()=>showTip(link));link.addEventListener('mouseleave',hideTip);link.addEventListener('focus',()=>showTip(link));link.addEventListener('blur',hideTip);link.addEventListener('click',event=>{if(!body.classList.contains('oval-nav-expanded')&&!body.classList.contains('nav-mobile-open')&&window.matchMedia('(pointer:coarse)').matches&&event.detail!==0&&touchArmed!==link){event.preventDefault();showTip(link);touchArmed=link;}});}
document.addEventListener('click',event=>{if(!event.target.closest('[data-oval-tip]'))touchArmed=null;});
window.addEventListener('resize',hideTip);window.addEventListener('scroll',hideTip,{passive:true});
const account=document.querySelector('.sidebar-identity');if(account){account.setAttribute('aria-label','Akun saya dan keluar');account.setAttribute('title','Akun saya dan keluar');}
// Account profile panel: right of sidebar, clamped inside mobile viewport.
const accountDetails=nav?.querySelector('details.sidebar-account');
const accountPanel=accountDetails?.querySelector('.sidebar-account-popup');
function placeAccount(){if(!accountDetails?.open||!accountPanel)return;const r=accountDetails.getBoundingClientRect(),n=nav.getBoundingClientRect();const width=Math.min(260,innerWidth-24);let left=n.right+12;if(left+width>innerWidth-12)left=Math.max(12,innerWidth-width-12);accountPanel.style.setProperty('--account-width',width+'px');accountPanel.style.setProperty('--account-left',left+'px');const height=accountPanel.offsetHeight;const top=left<n.right?Math.max(12,r.top-height-10):Math.max(12,Math.min(r.bottom-height,innerHeight-height-12));accountPanel.style.setProperty('--account-top',top+'px');}
accountDetails?.addEventListener('toggle',()=>{account?.setAttribute('aria-expanded',String(accountDetails.open));placeAccount();});
account?.setAttribute('aria-expanded','false');
document.addEventListener('click',e=>{if(accountDetails?.open&&!accountDetails.contains(e.target))accountDetails.open=false;});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&accountDetails?.open){accountDetails.open=false;account?.focus();}});
window.addEventListener('resize',placeAccount);nav?.addEventListener('transitionend',placeAccount);
// Local calendar, based on Makassar's current date, with correct weekday placement.
const toggle=document.getElementById('oval-calendar-toggle'),calendar=document.getElementById('oval-calendar');
if(toggle&&calendar){const parts=new Intl.DateTimeFormat('en-CA',{timeZone:'Asia/Makassar',year:'numeric',month:'2-digit',day:'2-digit'}).formatToParts(new Date());const get=p=>Number(parts.find(v=>v.type===p).value);const today={year:get('year'),month:get('month')-1,day:get('day')};let shown=new Date(today.year,today.month,1);
function draw(){const year=shown.getFullYear(),month=shown.getMonth();document.getElementById('oval-calendar-label').textContent=new Intl.DateTimeFormat('id-ID',{month:'long',year:'numeric'}).format(shown);const grid=document.getElementById('oval-calendar-grid');grid.replaceChildren();const offset=(new Date(year,month,1).getDay()+6)%7,count=new Date(year,month+1,0).getDate();for(let i=0;i<offset;i++){const blank=document.createElement('span');blank.setAttribute('aria-hidden','true');grid.append(blank);}for(let n=1;n<=count;n++){const day=document.createElement('span');day.textContent=n;if(n===today.day&&month===today.month&&year===today.year){day.classList.add('is-today');day.setAttribute('aria-current','date');}grid.append(day);}document.getElementById('oval-calendar-today').textContent='Hari ini: '+today.day+' '+new Intl.DateTimeFormat('id-ID',{month:'long',year:'numeric'}).format(new Date(today.year,today.month,1));}
function close(){calendar.hidden=true;toggle.setAttribute('aria-expanded','false');}
toggle.addEventListener('click',()=>{const open=calendar.hidden;calendar.hidden=!open;toggle.setAttribute('aria-expanded',String(open));if(open){draw();document.getElementById('sx-menu')?.setAttribute('hidden','');document.getElementById('sx-more')?.setAttribute('aria-expanded','false');}});calendar.querySelectorAll('[data-calendar-step]').forEach(button=>button.addEventListener('click',()=>{shown=new Date(shown.getFullYear(),shown.getMonth()+Number(button.dataset.calendarStep),1);draw();}));document.addEventListener('click',event=>{if(!event.target.closest('.oval-calendar-wrap'))close();});document.addEventListener('keydown',event=>{if(event.key==='Escape'&&!calendar.hidden){close();toggle.focus();}});}
// Lightweight toast without browser alerts or a layout shift.
const toast=document.createElement('div');toast.className='oval-toast';toast.hidden=true;toast.setAttribute('role','status');toast.setAttribute('aria-live','polite');const copy=document.createElement('span'),close=document.createElement('button');close.type='button';close.setAttribute('aria-label','Tutup notifikasi');close.textContent='×';toast.append(copy,close);body.append(toast);let toastTimer;
window.sakiraToast=(message,error=false)=>{clearTimeout(toastTimer);copy.textContent=message;toast.dataset.error=String(error);toast.hidden=false;toastTimer=setTimeout(()=>{toast.hidden=true},6500);};close.addEventListener('click',()=>{toast.hidden=true;});try{const message=sessionStorage.getItem('sakira:save-toast');if(message){sessionStorage.removeItem('sakira:save-toast');window.sakiraToast(message);}}catch{}
})();
