// Visor de la ficha: fotos, modelo 3D y plano
(()=>{
// El 3D pesa: se descarga solo cuando alguien abre el modelo
const cargar3D=()=>window.EM3D?Promise.resolve(window.EM3D):new Promise((si,no)=>{const e=document.createElement('script');e.src=(window.TPL&&TPL.raiz||'')+'js/visor3d.js';e.onload=()=>si(window.EM3D);e.onerror=no;document.body.append(e)});
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)],D=JSON.parse($('#dato').textContent),img=$('#foto'),plano=$('.plano'),tip=$('.tip');let v3;
function modo(m){$$('.modes [data-m]').forEach(b=>b.setAttribute('aria-pressed',b.dataset.m===m));img.hidden=m!=='foto';plano.toggleAttribute('hidden',m!=='plano');tip.hidden=m!=='3d';if(v3)v3.on(m==='3d');if(m==='3d'&&!v3)ver()}
$$('.modes [data-m]').forEach(b=>b.onclick=()=>modo(b.dataset.m));
$$('.th button').forEach(b=>b.onclick=()=>{img.src=b.dataset.src;$$('.th button').forEach(x=>x.setAttribute('aria-pressed',x===b));modo('foto')});
async function ver(){tip.textContent='Cargando modelo 3D…';let cv;
 try{const {T,OrbitControls,caster,studio}=await cargar3D();
  cv=document.createElement('canvas');const r=new T.WebGLRenderer({canvas:cv,antialias:true,alpha:true});$('.view').prepend(cv);r.toneMapping=T.ACESFilmicToneMapping;r.toneMappingExposure=.95;r.shadowMap.enabled=true;r.shadowMap.type=T.PCFSoftShadowMap;
  const s=new T.Scene();s.environment=studio(r,false);s.environmentIntensity=.75;const c=caster(D.m);s.add(c);
  const l=new T.DirectionalLight(0xffffff,1.7);l.position.set(-2,5,3.5);l.castShadow=true;l.shadow.mapSize.set(1024,1024);l.shadow.normalBias=.02;const q=l.shadow.camera;q.left=q.bottom=-3;q.right=q.top=3;s.add(l);
  const f=new T.Mesh(new T.PlaneGeometry(20,20),new T.ShadowMaterial({opacity:.2,color:0x04182c}));f.rotation.x=-Math.PI/2;f.receiveShadow=true;s.add(f);
  const b=new T.Box3().setFromObject(c),ce=b.getCenter(new T.Vector3()),z=b.getSize(new T.Vector3()).length(),cam=new T.PerspectiveCamera(26,1,.05,60);cam.position.set(ce.x+z*2,ce.y+z*.6,ce.z+z*1.5);
  const o=new OrbitControls(cam,cv);o.target.copy(ce);o.enableDamping=true;o.enablePan=false;o.enableZoom=false;o.maxPolarAngle=1.56;o.autoRotate=!matchMedia('(prefers-reduced-motion: reduce)').matches;o.autoRotateSpeed=1.4;o.addEventListener('start',()=>o.autoRotate=false);cv.style.touchAction='pan-y';
  const rs=()=>{const w=$('.view').clientWidth,h=$('.view').clientHeight;r.setPixelRatio(Math.min(devicePixelRatio,2));r.setSize(w,h,false);cam.aspect=w/h;cam.updateProjectionMatrix()};new ResizeObserver(rs).observe($('.view'));rs();
  const loop=()=>{o.update();r.render(s,cam)};v3={on(x){cv.hidden=!x;r.setAnimationLoop(x?loop:null)}};v3.on(!$('.tip').hidden);tip.textContent='Arrastra para girar el modelo'}
 catch(e){cv?.remove();tip.textContent='Tu navegador no pudo mostrar el modelo 3D. Mira las fotos o el plano.'}}
const q=$('#cant');$('#menos').onclick=()=>q.value=Math.max(1,(+q.value||1)-1);$('#mas').onclick=()=>q.value=Math.min(9999,(+q.value||1)+1);
$('#cotizar').onclick=()=>EMwa(true,'ventas',`Hola E&M, quiero cotizar:\n${Math.max(1,+q.value||1)} × Serie ${D.serie}, ref. ${D.ref} (Ø ${D.D} mm, ${D.kg} kg, ${D.det}).`);
$('#copiar').onclick=async()=>{const t=$$('.spec tr').map(r=>[...r.cells].map(c=>c.textContent).join(': ')).join('\n');try{await navigator.clipboard.writeText(`Serie ${D.serie} · ${D.ref}\n${t}`);EMtoast('Ficha técnica copiada')}catch{EMtoast('No se pudo copiar. Selecciona la tabla a mano')}};
$$('.tabs button').forEach(b=>b.onclick=()=>$$('.tabs button').forEach(x=>{x.setAttribute('aria-selected',x===b);$('#'+x.getAttribute('aria-controls')).hidden=x!==b}));
})();
