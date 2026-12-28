// Visor de la ficha: fotos, medidas y variantes
(()=>{
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)],D=JSON.parse($('#dato').textContent),img=$('#foto');
const variants=JSON.parse($('#variantes')?.textContent||'[]');
const thumbs=$$('.th button');
let unit=localStorage.getItem('em-unidad')==='in'?'in':'mm';
let photo=0;

const inches=mm=>(mm/25.4).toFixed(2).replace('.',',');
const label=(mm)=>unit==='in'?inches(mm):String(mm);
const unitName=()=>unit==='in'?'in':'mm';

function paintUnits(){
  $$('[data-len]').forEach(el=>{el.textContent=label(+el.dataset.len)});
  $$('[data-unit]').forEach(el=>{el.textContent=unitName()});
  $$('[data-unit-set]').forEach(b=>b.setAttribute('aria-pressed',b.dataset.unitSet===unit?'true':'false'));
  const sub=$('#medida');
  if(sub)sub.innerHTML=`${D.modelo}, Ø <span data-len="${D.D}">${label(D.D)}</span> <span data-unit>${unitName()}</span>`;
}

$$('[data-unit-set]').forEach(b=>b.onclick=()=>{unit=b.dataset.unitSet;localStorage.setItem('em-unidad',unit);paintUnits();if(!$('#opciones').hidden)openPick(pickKey)});

function showPhoto(i){
  if(!thumbs.length)return;
  photo=(i+thumbs.length)%thumbs.length;
  const src=thumbs[photo].dataset.src;
  img.src=src;
  thumbs.forEach((b,n)=>b.setAttribute('aria-pressed',n===photo?'true':'false'));
  const box=$('#lbox-img');
  if(box&&$('#lbox').open){box.src=src;box.alt=img.alt;$('#lbox-count').textContent=(photo+1)+' / '+thumbs.length}
}

thumbs.forEach((b,i)=>b.onclick=()=>showPhoto(i));

const box=$('#lbox');
$('#abrir-foto').onclick=()=>{box.showModal();showPhoto(photo);document.body.style.overflow='hidden'};
box.addEventListener('close',()=>{document.body.style.overflow=''});
$('[data-lbox-close]').onclick=()=>box.close();
$('[data-lbox-prev]').onclick=()=>showPhoto(photo-1);
$('[data-lbox-next]').onclick=()=>showPhoto(photo+1);
box.addEventListener('click',e=>{if(e.target===box)box.close()});
addEventListener('keydown',e=>{
  if(!box.open)return;
  if(e.key==='ArrowLeft')showPhoto(photo-1);
  if(e.key==='ArrowRight')showPhoto(photo+1);
});
let swipeX=null;
box.addEventListener('pointerdown',e=>{swipeX=e.clientX});
box.addEventListener('pointerup',e=>{
  if(swipeX==null)return;
  const dx=e.clientX-swipeX;swipeX=null;
  if(Math.abs(dx)>40)showPhoto(photo+(dx<0?1:-1));
});

const panel=$('#opciones');
let pickKey='D';
const titles={D:'Diámetro',kg:'Carga por rueda',H:'Altura'};

function optionText(v){
  const d=unit==='in'?inches(v.D)+' in':v.D+' mm';
  const h=unit==='in'?inches(v.H)+' in':v.H+' mm';
  return `${v.ref} · ${d} · ${v.kg} kg · ${h} · ${v.fij} ${v.det} · ${v.freno}${v.cond?' · conductora':''}`;
}

function openPick(key){
  pickKey=key;
  const rows=[...variants].sort((a,b)=>a[key]-b[key]||a.D-b.D);
  panel.hidden=false;
  panel.innerHTML=`<p>${titles[key]} de la serie ${D.serie}</p>`+rows.map(v=>`<a href="${v.url}" class="${v.current?'on':''}" ${v.current?'aria-current="true"':''}><b>${key==='kg'?v.kg+' kg':label(v[key])+' '+unitName()}</b><span>${optionText(v)}</span></a>`).join('');
  $$('[data-pick]').forEach(b=>b.setAttribute('aria-expanded',b.dataset.pick===key?'true':'false'));
}

$$('[data-pick]').forEach(b=>b.onclick=()=>{
  if(!panel.hidden&&pickKey===b.dataset.pick){panel.hidden=true;b.setAttribute('aria-expanded','false');return}
  openPick(b.dataset.pick);
});
document.addEventListener('click',e=>{
  if(panel.hidden)return;
  if(e.target.closest('#opciones')||e.target.closest('[data-pick]'))return;
  panel.hidden=true;
  $$('[data-pick]').forEach(b=>b.setAttribute('aria-expanded','false'));
});

paintUnits();

const q=$('#cant');$('#menos').onclick=()=>q.value=Math.max(1,(+q.value||1)-1);$('#mas').onclick=()=>q.value=Math.min(9999,(+q.value||1)+1);
$('#cotizar').onclick=()=>EMwa(true,'ventas',`Hola E&M, quiero cotizar:\n${Math.max(1,+q.value||1)} × Serie ${D.serie}, ref. ${D.ref} (Ø ${D.D} mm, ${D.kg} kg, ${D.det}).`);
$$('.tabs button').forEach(b=>b.onclick=()=>$$('.tabs button').forEach(x=>{x.setAttribute('aria-selected',x===b);$('#'+x.getAttribute('aria-controls')).hidden=x!==b}));
})();
