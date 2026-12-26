// Modelo paramétrico de ruedas E&M. Medidas en mm; 1 unidad de escena = 100 mm.
import * as T from 'three';
const S = .01;
const col = {
  poliamida:{casa:0xa3abb2,aro:0x596066,tapa:0x6d767e,banda:0x9aa2a9,pedal:0x59626a},
  conductiva:{casa:0x6e757b,aro:0x2d3236,tapa:0x565e65,banda:0x3a3f44,pedal:0xb8982e},
  acero:{casa:0xc9ced3,aro:0x4b5258,tapa:0xb4bbc1,banda:0x8a9197,pedal:0x474e54},
  marca:{casa:0x8fa0b0,aro:0x0a3150,tapa:0x07508a,banda:0x9aa7b3,pedal:0x07508a}
};
const plast=(c,r=.42)=>new T.MeshPhysicalMaterial({color:c,roughness:r,metalness:0,clearcoat:.25,clearcoatRoughness:.4});
const metal=(c=0xd4d9de,r=.24)=>new T.MeshStandardMaterial({color:c,roughness:r,metalness:1});
function hull(p){p=p.slice().sort((a,b)=>a[0]-b[0]||a[1]-b[1]);const c=(o,a,b)=>(a[0]-o[0])*(b[1]-o[1])-(a[1]-o[1])*(b[0]-o[0]);
  const h=q=>{const r=[];for(const x of q){while(r.length>1&&c(r[r.length-2],r[r.length-1],x)<=0)r.pop();r.push(x)}r.pop();return r};return h(p).concat(h(p.slice().reverse()))}
const circ=(x,y,r,n=48)=>Array.from({length:n},(_,i)=>[x+r*Math.cos(i/n*2*Math.PI),y+r*Math.sin(i/n*2*Math.PI)]);
const shp=p=>new T.Shape(p.map(a=>new T.Vector2(a[0],a[1])));
// extruye un perfil lateral (z,y) a lo ancho de x
function side(shape,w,b=1){const g=new T.ExtrudeGeometry(shape,{depth:Math.max(.2,w-2*b),bevelEnabled:true,bevelSize:b,bevelThickness:b,bevelOffset:-b,bevelSegments:3,curveSegments:40});
  g.translate(0,0,-(w-2*b)/2);g.rotateY(-Math.PI/2);return g}
const lathe=(p,n=96)=>new T.LatheGeometry(p.map(a=>new T.Vector2(a[0],a[1])),n);
const mesh=(g,m)=>{const o=new T.Mesh(g,m);o.castShadow=o.receiveShadow=true;return o};
function wheel(R,w,c,out,spokes){ // eje = x ; out = lado de la tapa (+1/-1/0 ambos)
  const G=new T.Group(),r=Math.min(w*.32,R*.12),ri=R*.8,p=[[ri,-w/2]];
  for(let i=0;i<=10;i++){const a=-Math.PI/2+i/10*Math.PI/2;p.push([R-r+r*Math.cos(a),-w/2+r+r*Math.sin(a)])}
  for(let i=0;i<=10;i++){const a=i/10*Math.PI/2;p.push([R-r+r*Math.cos(a),w/2-r+r*Math.sin(a)])}
  p.push([ri,w/2],[ri-.5,w/2-1.5],[ri-.5,-w/2+1.5],[ri,-w/2]);
  const tr=mesh(lathe(p,128),plast(c.banda,.55));tr.rotation.z=-Math.PI/2;G.add(tr);
  const rim=mesh(lathe([[0,-w/2+3],[ri-.3,-w/2+2],[ri-.3,w/2-2],[0,w/2-3]],96),plast(c.aro,.5));rim.rotation.z=-Math.PI/2;G.add(rim);
  for(const s of (out?[out]:[1,-1])){
    const sh=new T.Shape();sh.absarc(0,0,ri-2.2,0,Math.PI*2);
    if(spokes)for(let i=0;i<6;i++){const a=i/6*Math.PI*2,h=new T.Path();const r1=ri*.44,r2=ri*.8,d=.34;h.absarc(0,0,r2,a-d,a+d,false);h.absarc(0,0,r1,a+d*.72,a-d*.72,true);h.closePath();sh.holes.push(h)}
    const cg=side(sh,3.2,.9),cv=mesh(cg,plast(c.tapa,.36));cv.position.x=s*(w/2-.9);G.add(cv);
    const cap=mesh(lathe([[0,2.4],[R*.13,2],[R*.17,.6],[R*.18,-2]],48),metal(0xc3ccd4,.3));cap.rotation.z=-s*Math.PI/2;cap.position.x=s*(w/2+.2);G.add(cap);
  }
  return G}
export function caster(o){
  const {D=75,H=90,w=18,tipo='doble',fij='perno',freno='',off=D*.3,acab='poliamida',placa=[55,55],spokes=false,rosca=10,largo=15}=o;
  const c=col[acab]||col.poliamida,G=new T.Group(),R=D/2,rh=Math.min(D*.23,20)+(D<60?2:0),parts={wheels:[],head:new T.Group(),fix:new T.Group(),body:new T.Group(),lever:new T.Group()};
  const steel=metal(),house=acab==='acero'?metal(0xc4cad0,.34):plast(c.casa);
  let wide;
  if(tipo==='doble'){
    const gap=Math.max(9,D*.15);wide=gap+2*w+2;
    for(const s of [1,-1]){const a=wheel(R,w,c,s,spokes);const g=new T.Group();g.add(a);g.position.set(s*(gap/2+w/2+.8),R,0);parts.wheels.push(g);G.add(g)}
    parts.body.add(mesh(side(shp(hull([...circ(0,R,R*.9,150),[off-rh*.8,H-9],[off+rh*.86,H-9],[off+rh*.86,D*.86]])),gap,1.2),house));
    const arc=new T.Shape(),a0=.36*Math.PI,a1=.93*Math.PI;arc.absarc(0,0,R+4.6,a0,a1,false);arc.absarc(0,0,R+1.6,a1,a0,true);arc.closePath();
    const f=mesh(side(arc,wide*.86,.7),house);f.position.y=R;parts.body.add(f);
  }else{
    wide=w+16;const a=wheel(R,w,c,0,spokes),g=new T.Group();g.add(a);g.position.set(0,R,0);parts.wheels.push(g);G.add(g);
    for(const s of [1,-1]){const m=mesh(side(shp(hull([...circ(0,R,R*.24),[off-rh*.95,D+5],[off+rh*.95,D+5],[off+rh*.95,D*.9]])),3.4,.8),house);m.position.x=s*(w/2+5.2);parts.body.add(m);
      const n=mesh(new T.CylinderGeometry(R*.12,R*.12,4,6),steel);n.rotation.z=Math.PI/2;n.position.set(s*(w/2+8.4),R,0);parts.body.add(n)}
    const cr=mesh(side(shp([[off-rh*1.02,D+3],[off+rh*1.02,D+3],[off+rh*.9,D+9],[off-rh*.9,D+9]]),w+14,1.2),house);parts.body.add(cr);
  }
  const y0=tipo==='doble'?D-1:D+7,top=H,rr=Math.max(rh,tipo==='simple'?rh*1.05:rh);
  const hd=mesh(lathe([[0,y0],[rr*.96,y0],[rr,y0+1.2],[rr,top-6.4],[rr*.96,top-5.4],[rr*.9,top-5.2],[rr*.9,top-4.2],[rr*.94,top-3.8],[rr*.9,top-.8],[rr*.8,top],[fij==='agujero'?rosca*.55:0,top],[fij==='agujero'?rosca*.55:0,top-14]],72),house);parts.head.add(hd);
  const zinc=mesh(lathe([[rr*.92,top-5.1],[rr*.925,top-4.3]],72),steel);parts.head.add(zinc);
  if(fij==='perno'){
    const s=rosca*.95,nut=mesh(new T.ExtrudeGeometry(shp(circ(0,0,s,6)),{depth:rosca*.55,bevelEnabled:true,bevelSize:.6,bevelThickness:.6,bevelSegments:2}),steel);nut.rotation.x=-Math.PI/2;nut.position.y=top+.6;parts.fix.add(nut);
    const p=[],r=rosca/2,y=top+rosca*.55+1.4,L=largo+8,n=Math.round(L/1.5);p.push([0,y-3],[r*.9,y-3]);for(let i=0;i<n;i++){p.push([r*.84,y+i*1.5],[r,y+i*1.5+.75])}p.push([r*.8,y+L],[0,y+L]);
    parts.fix.add(mesh(lathe(p,40),metal(0xd9dee2,.3)));
  }else if(fij==='placa'){
    const [a,b]=placa,q=new T.Shape(),k=5,x=a/2,z=b/2;q.moveTo(-x+k,-z);q.lineTo(x-k,-z);q.quadraticCurveTo(x,-z,x,-z+k);q.lineTo(x,z-k);q.quadraticCurveTo(x,z,x-k,z);q.lineTo(-x+k,z);q.quadraticCurveTo(-x,z,-x,z-k);q.lineTo(-x,-z+k);q.quadraticCurveTo(-x,-z,-x+k,-z);
    for(const i of[1,-1])for(const j of[1,-1]){const h=new T.Path();h.absarc(i*(x-8.5),j*(z-8.5),3.4,0,Math.PI*2);q.holes.push(h)}
    const pl=mesh(new T.ExtrudeGeometry(q,{depth:2,bevelEnabled:true,bevelSize:.4,bevelThickness:.4,bevelSegments:2,curveSegments:16}),steel);pl.rotation.x=-Math.PI/2;pl.position.y=top-1.6;parts.fix.add(pl);
  }else if(fij==='vastago'){
    parts.fix.add(mesh(lathe([[0,top-1],[19,top-1],[19,top+2],[16,top+3],[16,top+44],[14.6,top+50],[6,top+50],[6,top+40]],64),metal(0xcfd5da,.28)));
    const h=mesh(new T.CylinderGeometry(5.4,5.4,32.6,6),metal(0x20262b,.6));h.rotation.z=Math.PI/2;h.position.y=top+24;parts.fix.add(h);
  }
  if(freno){ // pedal
    const c1=new T.CatmullRomCurve3([[-R*.55,D*.985],[-R*.98,D*.93],[-R*1.28,D*.8],[-R*1.62,D*.79]].map(a=>new T.Vector3(a[0],a[1],0))),n=24,a=[],b=[];
    for(let i=0;i<=n;i++){const p=c1.getPoint(i/n),t=c1.getTangent(i/n),h=(2.6+1.4*Math.sin(i/n*Math.PI))/1;a.push([p.x-t.y*h/2,p.y+t.x*h/2]);b.unshift([p.x+t.y*h/2,p.y-t.x*h/2])}
    parts.lever.add(mesh(side(shp([...a,...b]),wide*(freno==='rueda'?.42:.62),.9),plast(c.pedal,.4)));
  }
  parts.fix.position.z=parts.head.position.z=off;
  // en coordenadas z el perfil lateral queda con el giro en +off
  G.add(parts.head,parts.fix,parts.body,parts.lever);
  // side() mapea el x del perfil a +z
  G.scale.setScalar(S);G.userData={parts,R,D,H,wide,off};
  // origen en el eje de giro
  const P=new T.Group();G.position.z=-off*S;P.add(G);P.userData=G.userData;return P}
export function studio(renderer,dark){ // entorno de cajas de luz
  const s=new T.Scene();s.background=new T.Color(dark?0x03101e:0x9aa4ad);
  const b=(x,y,z,w,h,i,c=0xffffff)=>{const m=new T.Mesh(new T.PlaneGeometry(w,h),new T.MeshBasicMaterial({color:new T.Color(c).multiplyScalar(i),side:2}));m.position.set(x,y,z);m.lookAt(0,0,0);s.add(m)};
  if(dark){b(0,7,1,6,3,9);b(-7,2,-3,1.4,7,8,0x6fb4ff);b(7,2.5,2,1.6,6,7);b(2,1,8,4,1,1.6);b(5,1,-7,5,2,4,0x3d8fe8)}
  else{b(0,7,0,8,8,5);b(-7,3,3,3,6,4);b(7,3,2,2.4,6,3.4);b(0,2,8,6,3,1.3);b(0,-6,0,14,14,.75)}
  const p=new T.PMREMGenerator(renderer),t=p.fromScene(s,.03).texture;p.dispose();return t}
