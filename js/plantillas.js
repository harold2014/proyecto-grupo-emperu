// Plantillas compartidas entre el generador y el navegador
(function(g){
const raiz=/(?:^|[\\/])(productos|aplicacion)[\\/][^\\/]+$/i.test(decodeURIComponent((typeof location!=='undefined'?location.pathname:'').replace(/\\/g,'/')))?'../':'';
const I={
 heart:'<path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 7.9 3.6 4.5 7 4.5c2.1 0 3.9 1.2 5 3 1.1-1.8 2.9-3 5-3 3.4 0 5.6 3.4 4.3 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/>',
 arrow:'<path d="M4 12h15M13 6l6 6-6 6"/>', left:'<path d="M20 12H5M11 6l-6 6 6 6"/>', down:'<path d="M6 9l6 6 6-6"/>',
 search:'<circle cx="11" cy="11" r="6.5"/><path d="M16 16l5 5"/>', menu:'<path d="M3 7h18M3 12h18M3 17h18"/>', x:'<path d="M5 5l14 14M19 5L5 19"/>',
 pause:'<path d="M8 5v14M16 5v14"/>', play:'<path d="M7 4.5v15l12-7.5z"/>', plus:'<path d="M12 5v14M5 12h14"/>', check:'<path d="M4 12.5l5 5L20 6.5"/>',
 alt:'<circle cx="9" cy="14" r="6"/><path d="M9 8V4h6M20 4v16M17.5 6.5L20 4l2.5 2.5M17.5 17.5L20 20l2.5-2.5"/>',
 dia:'<circle cx="12" cy="14" r="6.5"/><circle cx="12" cy="14" r="1.5"/><path d="M5.5 4v3M18.5 4v3M5.5 5.5h13"/>',
 kg:'<path d="M6 9h12l2.5 11.5h-17z"/><circle cx="12" cy="6" r="3"/><path d="M9.5 13v5M9.5 15.8l3-2.8M10.6 14.9l2.2 3.1"/>',
 cube:'<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9"/>', plano:'<path d="M4 4h16v16H4zM4 9h16M9 9v11"/>', foto:'<path d="M3 6h18v13H3z"/><circle cx="9" cy="11" r="2"/><path d="M4 18l5-4 3 2 4-4 5 5"/>', copy:'<path d="M8 8h12v12H8zM4 16V4h12"/>',
 mail:'<path d="M3 6h18v12H3zM3 7l9 7 9-7"/>', clock:'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>', pin:'<path d="M12 21s-7-6.5-7-11.5a7 7 0 0114 0C19 14.5 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>'
};
const ic=(n,s=22)=>`<svg class="ic" width="${s}" height="${s}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${I[n]}</svg>`;
const wa=(s=24)=>`<svg class="ic" width="${s}" height="${s}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2a9.7 9.7 0 00-8.4 14.6L2.2 21.8l5.2-1.4A9.7 9.7 0 1012 2.2zm0 1.8a7.9 7.9 0 11-4 14.7l-.3-.2-3 .8.8-2.9-.2-.3A7.9 7.9 0 0112 4zM8.6 7.6c-.2 0-.5.1-.7.3-.3.3-.9.9-.9 2.1s.9 2.4 1 2.6c.1.2 1.8 2.8 4.4 3.9 2.2.9 2.6.7 3.1.7.5 0 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.2-.2-.5-.3l-1.7-.8c-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1-.3-.1-1.1-.4-2-1.3-.8-.7-1.3-1.5-1.4-1.8-.1-.2 0-.4.1-.5l.4-.5.2-.4v-.4l-.8-1.9c-.2-.4-.4-.4-.6-.4z"/></svg>`;
const conPerno=p=>p.fij==='Perno'?`perno ${p.det}`:p.fij==='Agujero pasante'?`agujero pasante ${p.det}`:p.fij==='Placa de atornillado'?`placa ${p.det}`:`perno ${p.det} para cierre centralizado`;
const desc=p=>`${p.modelo}, ${p.freno.toLowerCase()}, ${conPerno(p)}, diámetro ${p.D} mm, capacidad de carga ${p.kg} kg, banda gris que no deja huella (${p.mat}) / ${p.dur}${p.cond?', conductora':''}`;
const ficha=p=>raiz+'productos/'+p.slug+'.html';
const foto=p=>raiz+'img/productos/'+p.slug+'-1.webp';
const card=p=>`<article class="card" data-ref="${p.ref}">
<a class="card-top" href="${ficha(p)}"><h3 class="serie">Serie<b>${p.serie}</b></h3><p class="sub">${p.modelo.replace(' doble','').replace(' simple','')}, Ø ${p.D} mm, N.º ref. ${p.ref}</p>
<span class="foto"><img src="${foto(p)}" alt="Serie ${p.serie}, ${p.modelo.toLowerCase()} de ${p.D} mm" width="720" height="720" loading="lazy"><i>Imagen referencial</i></span></a>
<p class="desc">${desc(p)}</p>
<ul class="mini"><li title="Altura de construcción (mm)">${ic('alt')}<span>${p.H}</span></li><li title="Diámetro de rueda (mm)">${ic('dia')}<span>${p.D}</span></li><li title="Capacidad de carga (kg)">${ic('kg')}<span>${p.kg}</span></li></ul>
<button class="fav" type="button" data-fav="${p.ref}" aria-pressed="false">${ic('heart',20)}<span>Añadir a favoritos</span></button>
<a class="mas" href="${ficha(p)}">${ic('arrow',20)}<span>Más detalles</span></a></article>`;
g.TPL={ic,wa,desc,card,conPerno,raiz,ficha,foto};
})(typeof window==='undefined'?globalThis:window);
