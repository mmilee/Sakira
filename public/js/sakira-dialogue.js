(() => {
'use strict';
const homeScenes = [
 {male:true,text:'Hai, kamu tahu SaKiRa itu apa?',duration:4500},
 {male:false,text:'SaKiRa adalah Sistem Akuntabilitas Kinerja Terpadu di BKK Kelas I Banjarmasin.',duration:7500},
 {male:true,text:'Apa manfaatnya untuk kita?',duration:4500},
 {male:false,text:'Data dan dokumen kinerja lebih tertata serta mudah diakses dalam satu tempat.',duration:7500},
 {male:true,text:'Bisa memantau capaian juga?',duration:4500},
 {male:false,text:'Bisa! Target dan capaian dapat dipantau untuk membantu evaluasi dan pelaporan kinerja.',duration:8000}
];
const evaluationScenes = [
 {male:true,text:'Apa itu evaluasi akuntabilitas kinerja?',duration:4500},
 {male:false,text:'Evaluasi ini menilai pertanggungjawaban instansi atas keberhasilan dan kegagalan pelaksanaan misi organisasi.',duration:10000},
 {male:true,text:'Apa tujuan evaluasi ini?',duration:4500},
 {male:false,text:'Meningkatkan efektivitas, efisiensi penggunaan anggaran, dan kinerja yang berorientasi hasil melalui SAKIP.',duration:10000},
 {male:true,text:'SAKIP itu apa?',duration:4500},
 {male:false,text:'SAKIP adalah Sistem Akuntabilitas Kinerja Instansi Pemerintah.',duration:6500}
];
const measurementScenes=[
 {male:true,text:'Apa itu capaian kinerja berkala?',duration:4500},
 {male:false,text:'Capaian kinerja berkala membandingkan hasil kegiatan dengan target yang telah ditetapkan.',duration:7500},
 {male:true,text:'Apa manfaat pengukuran ini?',duration:4500},
 {male:false,text:'Kita dapat mengenali hambatan dan menentukan tindak lanjut untuk meningkatkan kinerja.',duration:7500}
];
const reportingScenes=[
 {male:true,text:'Apa itu pelaporan kinerja?',duration:4500},
 {male:false,text:'Pelaporan kinerja menyajikan capaian dan penggunaan sumber daya, serta membandingkan target dengan realisasi.',duration:8500},
 {male:true,text:'Apa manfaat laporan kinerja?',duration:4500},
 {male:false,text:'Laporan membantu evaluasi, perbaikan kinerja, dan pertanggungjawaban tugas secara transparan.',duration:7500}
];
for (const root of document.querySelectorAll('.sakira-dialogue')) {
 const scenes=({evaluation:evaluationScenes,measurement:measurementScenes,reporting:reportingScenes})[root.dataset.topic]||homeScenes;
 const maleBubble=root.querySelector('.oval-chat-male'),femaleBubble=root.querySelector('.oval-chat-female');
 const maleFace=root.querySelector('.oval-face-male'),femaleFace=root.querySelector('.oval-face-female');
 if(!maleBubble||!femaleBubble||!maleFace||!femaleFace)continue;
 let index=0,timer=null,frozen=false;
 function paint(){
  const scene=scenes[index];
  (scene.male?maleBubble:femaleBubble).querySelector('p').textContent=scene.text;
  root.classList.toggle('is-female',!scene.male);
  for(const [node,active] of [[maleBubble,scene.male],[maleFace,scene.male],[femaleBubble,!scene.male],[femaleFace,!scene.male]]){
   node.hidden=!active;node.classList.toggle('is-speaking',active);node.setAttribute('aria-hidden',String(!active));
  }
 }
 function schedule(){
  clearTimeout(timer);timer=null;
  if(document.hidden||frozen)return;
  timer=setTimeout(()=>{
   if(root.dataset.dragging==='1'||document.getElementById('sk-settings')?.open){schedule();return;}
   index=(index+1)%scenes.length;paint();schedule();
  },scenes[index].duration);
 }
 document.addEventListener('visibilitychange',schedule);
 window.addEventListener('pagehide',()=>{clearTimeout(timer);timer=null;});
 window.addEventListener('pageshow',schedule);
 window.addEventListener('sakira:export-freeze',()=>{frozen=true;clearTimeout(timer);timer=null;});
 window.addEventListener('sakira:export-resume',()=>{frozen=false;schedule();});
 paint();schedule();
}
})();
