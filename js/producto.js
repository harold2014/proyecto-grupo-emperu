// Visor de la ficha: fotos
(()=>{
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)],D=JSON.parse($('#dato').textContent),img=$('#foto');
$$('.th button').forEach(b=>b.onclick=()=>{img.src=b.dataset.src;$$('.th button').forEach(x=>x.setAttribute('aria-pressed',x===b))});
const q=$('#cant');$('#menos').onclick=()=>q.value=Math.max(1,(+q.value||1)-1);$('#mas').onclick=()=>q.value=Math.min(9999,(+q.value||1)+1);
$('#cotizar').onclick=()=>EMwa(true,'ventas',`Hola E&M, quiero cotizar:\n${Math.max(1,+q.value||1)} × Serie ${D.serie}, ref. ${D.ref} (Ø ${D.D} mm, ${D.kg} kg, ${D.det}).`);
$$('.tabs button').forEach(b=>b.onclick=()=>$$('.tabs button').forEach(x=>{x.setAttribute('aria-selected',x===b);$('#'+x.getAttribute('aria-controls')).hidden=x!==b}));
})();
