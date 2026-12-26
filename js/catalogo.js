{const $=s=>document.querySelector(s),P=window.PRODUCTOS,{ic,card}=TPL,fija=document.body.dataset.app||'';
const APP=window.APLICACIONES,rango=k=>k<=50?'≤ 50 kg':k<=75?'51 – 75 kg':k<=100?'76 – 100 kg':k<=125?'101 – 125 kg':k<=150?'126 – 150 kg':'> 150 kg';
const F={app:['Aplicación',p=>p.app,v=>APP[v]],modelo:['Modelo de rueda',p=>[p.modelo]],serie:['Serie',p=>[p.serie]],D:['Ø de rueda (mm)',p=>[''+p.D]],kg:['Capacidad de carga',p=>[rango(p.kg)]],fij:['Fijación',p=>[p.fij]],
 H:['Dimensiones ruedas',p=>[p.H<=90?'Altura hasta 90 mm':p.H<=125?'Altura 91 – 125 mm':'Altura más de 125 mm']],freno:['Bloqueo/Freno',p=>[p.freno]],dur:['Características ruedas',p=>[p.dur,'Banda '+p.mat]],casa:['Categorías ruedas',p=>['Carcasa de '+p.casa.toLowerCase()]],esp:['Funciones especiales',p=>[p.cond?'Conductora':'No conductora',...(p.frenoKey.startsWith('central')?['Control central']:[])]]};
const main=Object.keys(F).slice(0,6),extra=Object.keys(F).slice(6);let sel={},q='',pag=1,orden='pop',abierto='';const N=9;
for(const k in F)sel[k]=new Set();
try{const s=JSON.parse(sessionStorage.getItem('em-filtro'));sessionStorage.removeItem('em-filtro');for(const k in s||{})if(sel[k])s[k].forEach(v=>sel[k].add(v))}catch{}
const base=fija?P.filter(p=>p.app.includes(fija)):P;
const pasa=(p,sin)=>Object.keys(F).every(k=>k===sin||!sel[k].size||F[k][1](p).some(v=>sel[k].has(v)))&&(!q||(p.serie+' '+p.ref+' '+TPL.desc(p)).toLowerCase().includes(q));
const vals=k=>{const o=k==='kg'?['≤ 50 kg','51 – 75 kg','76 – 100 kg','101 – 125 kg','126 – 150 kg','> 150 kg']:null,s=[...new Set(base.flatMap(F[k][1]))];return o?o.filter(v=>s.includes(v)):s.sort((a,b)=>parseFloat(a)-parseFloat(b)||a.localeCompare(b,'es'))};
const ops=k=>vals(k).map(v=>{const n=base.filter(p=>pasa(p,k)&&F[k][1](p).includes(v)).length,l=F[k][2]?F[k][2](v):v;return`<label class="op ${n?'':'z'}"><input type="checkbox" data-k="${k}" value="${v}" ${sel[k].has(v)?'checked':''}>${l}<span>${n}</span></label>`}).join('');
$('.frow').innerHTML=main.filter(k=>!(fija&&k==='app')).map(k=>`<div class="dd" data-d="${k}"><button type="button" aria-expanded="false"><span></span>${ic('down',18)}</button><div class="pop" hidden></div></div>`).join('')+(fija?`<a class="btn line" style="min-height:46px;padding:6px 12px;font-size:14px" href="${TPL.raiz}catalogo.html">Todo el catálogo</a>`:'');
$('.more').innerHTML=extra.map(k=>`<button type="button" data-m="${k}" aria-expanded="false"></button>`).join('');
function lista(){let l=base.filter(p=>pasa(p));if(orden==='asc')l=[...l].sort((a,b)=>a.serie.localeCompare(b.serie));if(orden==='desc')l=[...l].sort((a,b)=>b.serie.localeCompare(a.serie));if(orden==='d')l=[...l].sort((a,b)=>a.D-b.D);if(orden==='kg')l=[...l].sort((a,b)=>b.kg-a.kg);return l}
function pint(){const l=lista(),T=Math.max(1,Math.ceil(l.length/N));pag=Math.min(pag,T);
 $('.cnt').innerHTML=`<b>${l.length} ${l.length===1?'producto':'productos'}</b> ${l.length===1?'encontrado':'encontrados'}.`;
 document.querySelectorAll('.pages').forEach(e=>e.innerHTML=`<button data-p="1" ${pag<2?'disabled':''} aria-label="Primera">«</button><button data-p="${pag-1}" ${pag<2?'disabled':''} aria-label="Anterior">‹</button>`+Array.from({length:T},(_,i)=>`<button data-p="${i+1}" ${pag===i+1?'aria-current="page"':''}>${i+1}</button>`).join('')+`<button data-p="${pag+1}" ${pag>=T?'disabled':''} aria-label="Siguiente">›</button><button data-p="${T}" ${pag>=T?'disabled':''} aria-label="Última">»</button>`);
 $('.grid').innerHTML=l.length?l.slice((pag-1)*N,pag*N).map(card).join(''):`<div class="none"><h3>Ninguna rueda cumple con todo eso</h3><p>Quita un filtro o pídele ayuda a un asesor técnico.</p><button class="btn" type="button" data-wa-open="tecnico">${TPL.wa(20)}Consultar</button></div>`;
 document.querySelectorAll('.dd').forEach(d=>{const k=d.dataset.d,n=sel[k].size;d.classList.toggle('has',!!n);d.querySelector('button span').textContent=F[k][0]+(n?` (${n})`:'');const o=abierto===k;d.querySelector('button').setAttribute('aria-expanded',o);const pp=d.querySelector('.pop'),st=pp.scrollTop;pp.hidden=!o;if(o){pp.innerHTML=ops(k);pp.scrollTop=st}});
 document.querySelectorAll('.more button').forEach(b=>{const k=b.dataset.m,o=abierto===k;b.textContent=`[${o?'–':'+'}] ${F[k][0]}${sel[k].size?` (${sel[k].size})`:''}`;b.setAttribute('aria-expanded',o)});
 const pn=$('.panel');pn.hidden=!extra.includes(abierto);if(!pn.hidden)pn.innerHTML=ops(abierto);
 const c=Object.keys(F).flatMap(k=>[...sel[k]].map(v=>`<button type="button" data-k="${k}" data-v="${v}" aria-label="Quitar ${v}">${F[k][2]?F[k][2](v):k==='D'?'Ø '+v+' mm':k==='serie'?'Serie '+v:v}${ic('x',14)}</button>`));$('.chips').innerHTML=c.length?c.join('')+'<button type="button" data-clear>Limpiar filtros</button>':'';
 document.querySelectorAll('[data-fav]').forEach(b=>{const on=b.dataset.fav in EMfav.get();b.setAttribute('aria-pressed',on);b.querySelector('span').textContent=on?'En favoritos':'Añadir a favoritos'})}
document.addEventListener('click',e=>{const t=e.target,d=t.closest('.dd>button'),m=t.closest('[data-m]'),p=t.closest('[data-p]'),c=t.closest('.chips button');
 if(d){const k=d.parentNode.dataset.d;abierto=abierto===k?'':k;pint()}else if(m){abierto=abierto===m.dataset.m?'':m.dataset.m;pint()}
 else if(p){pag=+p.dataset.p;pint();$('.cat').scrollIntoView()}else if(c){if('clear'in c.dataset)for(const k in sel)sel[k].clear();else sel[c.dataset.k].delete(c.dataset.v);pag=1;pint()}
 else if(main.includes(abierto)&&!t.closest('.pop')&&t.isConnected){abierto='';pint()}});
document.addEventListener('change',e=>{const i=e.target;if(i.dataset.k){i.checked?sel[i.dataset.k].add(i.value):sel[i.dataset.k].delete(i.value);pag=1;const k=i.dataset.k,v=i.value;pint();[...document.querySelectorAll(`input[data-k="${k}"]`)].find(x=>x.value===v)?.focus({preventScroll:true})}if(i.id==='orden'){orden=i.value;pag=1;pint()}});
addEventListener('keydown',e=>{if(e.key==='Escape'&&abierto){const k=abierto;abierto='';pint();document.querySelector(`[data-d="${k}"] button,[data-m="${k}"]`)?.focus()}});
$('#buscar').addEventListener('input',e=>{q=e.target.value.trim().toLowerCase();pag=1;pint()});
pint()}
