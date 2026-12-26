{const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const reduce=matchMedia('(prefers-reduced-motion: reduce)');
const {ic,wa}=TPL;
/* ---------- favoritos: se guardan en el navegador ---------- */
let mem={};const load=()=>{try{const v=JSON.parse(localStorage.getItem('em-favoritos'));if(v&&typeof v==='object')mem=v}catch{}return mem};
const save=()=>{try{localStorage.setItem('em-favoritos',JSON.stringify(mem))}catch{}paint()};
let tt;const toast=t=>{const e=$('.toast');e.textContent=t;e.classList.add('on');clearTimeout(tt);tt=setTimeout(()=>e.classList.remove('on'),2400)};
function paint(){load();const n=Object.keys(mem).length;$$('.badge').forEach(b=>b.textContent=n||'');
 $$('[data-fav]').forEach(b=>{const on=b.dataset.fav in mem;b.setAttribute('aria-pressed',on);$('span',b).textContent=on?'En favoritos':'Añadir a favoritos'})}
window.EMfav={get:load,set(r,q){mem[r]=q;save()},del(r){delete mem[r];save()}};
document.addEventListener('click',e=>{const b=e.target.closest('[data-fav]');if(!b)return;const r=b.dataset.fav;load();if(r in mem){delete mem[r];toast('Quitado de favoritos')}else{mem[r]=+($('#cant')?.value)||1;toast('Añadido a favoritos')}save()});
addEventListener('storage',paint);addEventListener('pageshow',paint);
/* ---------- cabecera ---------- */
const top=$('.top');if(document.body.classList.contains('home')){const f=()=>top.classList.toggle('solid',scrollY>60);addEventListener('scroll',f,{passive:true});f()}
$('.burger').onclick=e=>{const on=$('.nav').classList.toggle('on');e.currentTarget.setAttribute('aria-expanded',on);e.currentTarget.innerHTML=ic(on?'x':'menu',26);document.body.style.overflow=on?'hidden':''};
/* ---------- whatsapp multiagente ---------- */
const lima=()=>{const p=Object.fromEntries(new Intl.DateTimeFormat('en-US',{timeZone:'America/Lima',weekday:'short',hour:'numeric',minute:'numeric',hourCycle:'h23'}).formatToParts(new Date()).map(x=>[x.type,x.value]));return{d:['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(p.weekday),h:+p.hour+p.minute/60}};
const abierto=()=>{const{d,h}=lima(),r=EM.horario[d];return!!r&&h>=r[0]&&h<r[1]};
const ini=n=>n.split(' ').map(x=>x[0]).slice(0,2).join('');
const panel=$('.wap'),btn=$('.wab');let msg='';
const base=()=>document.body.dataset.wa||'Hola E&M, quisiera información sobre sus ruedas.';
function lista(){const on=abierto();panel.innerHTML=`<header><div><h2>¿Con quién quieres hablar?</h2><p>${on?'Estamos en línea. Elige un área.':'Fuera de horario. Déjanos tu mensaje y te respondemos al abrir.'}</p></div><button class="tool" data-x aria-label="Cerrar">${ic('x')}</button></header><div class="wl">${EM.asesores.map(a=>`<button type="button" data-a="${a.id}"><span class="av ${on?'on':''}">${ini(a.nombre)}</span><span><b>${a.area}</b><small>${a.nombre} · ${a.ayuda}</small></span>${wa(24)}</button>`).join('')}</div>`}
function chat(id){const a=EM.asesores.find(x=>x.id===id),on=abierto();panel.innerHTML=`<header><button class="tool" data-back aria-label="Volver" style="margin:0 -6px 0 -10px">${ic('left')}</button><span class="av">${ini(a.nombre)}</span><div><h2>${a.nombre}</h2><p>${a.area}</p></div><button class="tool" data-x aria-label="Cerrar">${ic('x')}</button></header><div class="wm"><p class="bub">Hola, soy ${a.nombre.split(' ')[0]}. ${on?'Cuéntame qué necesitas.':'Ahora estamos fuera de horario; escríbeme y te respondo al abrir.'}</p><label><span class="sr">Tu mensaje</span><textarea id="wamsg"></textarea></label><a class="btn wa" target="_blank" rel="noopener">${wa(22)}Abrir WhatsApp</a></div>`;
 const t=$('#wamsg',panel),l=$('.btn',panel),u=()=>l.href=`https://wa.me/${a.tel}?text=${encodeURIComponent(t.value)}`;t.value=msg;t.oninput=()=>{msg=t.value;u()};u();t.focus({preventScroll:true})}
function abrir(on,id,m){panel.classList.toggle('on',on);panel.inert=!on;btn.setAttribute('aria-expanded',on);btn.innerHTML=on?ic('x',28):wa(34);if(on){msg=m||base();id?chat(id):lista()}}
window.EMwa=abrir;abrir(false);
btn.onclick=()=>abrir(!panel.classList.contains('on'));
panel.addEventListener('click',e=>{const a=e.target.closest('[data-a]');if(a)return chat(a.dataset.a);if(e.target.closest('[data-back]'))lista();if(e.target.closest('[data-x]')){abrir(false);btn.focus()}});
addEventListener('keydown',e=>{if(e.key==='Escape'&&panel.classList.contains('on')){abrir(false);btn.focus()}});
document.addEventListener('click',e=>{const b=e.target.closest('[data-wa-open]');if(b){e.preventDefault();abrir(true,b.dataset.waOpen||'',b.dataset.msg)}});
$$('.agents').forEach(g=>{const on=abierto();g.innerHTML=EM.asesores.map(a=>`<button class="ag" type="button" data-wa-open="${a.id}"><span class="av">${ini(a.nombre)}</span><span><strong>${a.area}</strong><small>${a.nombre}. ${a.ayuda}.</small></span><span class="st ${on?'on':''}">${on?'En línea':'Fuera de horario'}</span></button>`).join('')});
/* ---------- hero ---------- */
const hero=$('.hero');if(hero){const v=$$('video',hero),s=$$('.slide',hero),p=$$('.p',hero),pp=$('[data-pp]',hero);let i=0,t,left=8000,t0,off=reduce.matches;
 const run=()=>{clearTimeout(t);if(off)return;t0=Date.now();t=setTimeout(()=>go(i+1),left)};
 const play=()=>v.forEach((x,k)=>{if(k===i&&!off)x.play().catch(()=>{});else x.pause()});
 function go(n){i=(n+v.length)%v.length;left=8000;[v,s,p].forEach(l=>l.forEach((x,k)=>x.classList.toggle('on',k===i)));s.forEach((x,k)=>x.inert=k!==i);p.forEach((x,k)=>x.setAttribute('aria-current',k===i));try{v[i].currentTime=0}catch{}v[(i+1)%v.length].preload='auto';play();run()}
 const st=()=>{hero.classList.toggle('paused',off);pp.innerHTML=ic(off?'play':'pause');pp.setAttribute('aria-label',off?'Reproducir':'Pausar')};
 p.forEach((b,k)=>b.onclick=()=>go(k));$('[data-prev]',hero).onclick=()=>go(i-1);$('[data-next]',hero).onclick=()=>go(i+1);
 pp.onclick=()=>{off=!off;if(off){left-=Date.now()-t0||0;left=Math.max(400,left);clearTimeout(t)}else run();play();st()};
 let x0;hero.addEventListener('touchstart',e=>x0=e.touches[0].clientX,{passive:true});hero.addEventListener('touchend',e=>{const d=e.changedTouches[0].clientX-x0;if(Math.abs(d)>50)go(i+(d<0?1:-1))},{passive:true});
 document.addEventListener('visibilitychange',()=>{if(document.hidden)clearTimeout(t);else if(!off)go(i)});st();go(0)}
/* ---------- carruseles ---------- */
$$('.rail').forEach(r=>{const sec=r.closest('section'),a=$('[data-l]',sec),b=$('[data-r]',sec),m=$('.meter i',sec);
 const step=d=>r.scrollBy({left:d*(r.firstElementChild.offsetWidth+18),behavior:reduce.matches?'auto':'smooth'});
 const u=()=>{const max=r.scrollWidth-r.clientWidth;a.disabled=r.scrollLeft<4;b.disabled=r.scrollLeft>max-4;const w=r.clientWidth/r.scrollWidth;m.style.width=w*100+'%';m.style.transform=`translateX(${max>0?r.scrollLeft/max*(1/w-1)*100:0}%)`};
 a.onclick=()=>step(-1);b.onclick=()=>step(1);r.tabIndex=0;r.addEventListener('keydown',e=>{if(e.target!==r)return;if(e.key==='ArrowRight'){e.preventDefault();step(1)}if(e.key==='ArrowLeft'){e.preventDefault();step(-1)}});r.addEventListener('scroll',u,{passive:true});new ResizeObserver(u).observe(r);u()});
/* ---------- buscador rápido y búsqueda ---------- */
$('#rapido')?.addEventListener('submit',e=>{e.preventDefault();const o={};for(const[k,v]of new FormData(e.target))if(v)o[k]=[v];try{sessionStorage.setItem('em-filtro',JSON.stringify(o))}catch{}location.href=(TPL.raiz||'')+'catalogo.html'});
/* ---------- formulario de contacto ---------- */
$('#contacto')?.addEventListener('submit',e=>{e.preventDefault();const d=Object.fromEntries(new FormData(e.target));abrir(true,d.area,`Hola E&M, soy ${d.nombre}${d.empresa?' de '+d.empresa:''}.\n${d.mensaje}${d.correo?'\nMi correo: '+d.correo:''}`)});
/* ---------- aparición ---------- */
const io=new IntersectionObserver(l=>l.forEach(x=>{if(x.isIntersecting){x.target.classList.add('in');io.unobserve(x.target)}}),{rootMargin:'0px 0px -8% 0px'});$$('.rv').forEach((e,i)=>io.observe(e));
paint();window.EMtoast=toast}
