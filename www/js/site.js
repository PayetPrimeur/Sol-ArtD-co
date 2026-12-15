(function(){
"use strict";
var root=document.documentElement;
var calm=window.matchMedia("(prefers-reduced-motion:reduce)").matches||document.documentElement.classList.contains("is-editing");
var $=function(s,c){return (c||document).querySelector(s)},$$=function(s,c){return [].slice.call((c||document).querySelectorAll(s))};

/* ---------- Menu mobile ---------- */
var nav=$(".nav"),burger=$(".burger");
if(nav&&burger){
  var setMenu=function(open){
    nav.classList.toggle("open",open);root.classList.toggle("menu-open",open);
    burger.setAttribute("aria-expanded",String(open));
  };
  burger.addEventListener("click",function(){setMenu(!nav.classList.contains("open"))});
  $$(".nav-links a",nav).forEach(function(a){a.addEventListener("click",function(){setMenu(false)})});
  document.addEventListener("keydown",function(e){if(e.key==="Escape")setMenu(false)});
  window.matchMedia("(min-width:1181px)").addEventListener("change",function(e){if(e.matches)setMenu(false)});
}

/* ---------- Menu déroulant « Nos services » ---------- */
var dd=$(".dd"),ddBtn=$(".dd-btn");
if(dd&&ddBtn){
  var pinned=false,desktop=window.matchMedia("(min-width:1181px) and (hover:hover)");
  var setDD=function(open){dd.classList.toggle("open",open);ddBtn.setAttribute("aria-expanded",String(open));if(!open)pinned=false};
  ddBtn.addEventListener("click",function(e){
    e.stopPropagation();
    if(!dd.classList.contains("open")){setDD(true);pinned=true}
    else if(pinned||!desktop.matches){setDD(false)}
    else{pinned=true}
  });
  document.addEventListener("click",function(e){if(!dd.contains(e.target))setDD(false)});
  dd.addEventListener("keydown",function(e){if(e.key==="Escape"&&dd.classList.contains("open")){e.stopPropagation();setDD(false);ddBtn.focus()}});
  dd.addEventListener("focusout",function(e){if(desktop.matches&&!dd.contains(e.relatedTarget))setDD(false)});
  dd.addEventListener("mouseenter",function(){if(desktop.matches)setDD(true)});
  dd.addEventListener("mouseleave",function(){if(desktop.matches&&!pinned)setDD(false)});
}

/* ---------- Carte Google Maps (chargée au clic uniquement) ---------- */
$$("[data-map] [data-map-load]").forEach(function(b){
  b.addEventListener("click",function(){
    var box=b.closest("[data-map]"),f=document.createElement("iframe");
    f.src=box.getAttribute("data-map");f.title="Google Maps";f.loading="lazy";f.referrerPolicy="no-referrer-when-downgrade";f.allowFullscreen=true;
    box.innerHTML="";box.appendChild(f);box.classList.add("on");
  });
});

/* ---------- Mini showroom (accueil) ---------- */
$$("[data-mini]").forEach(function(m){
  var floor=$("[data-mini-floor]",m),name=$("[data-mini-name]",m),sws=$$("[data-mini-sw]",m);
  sws.forEach(function(b){b.addEventListener("click",function(){
    floor.style.backgroundImage="url("+b.getAttribute("data-mini-sw")+")";name.textContent=b.getAttribute("data-name");
    sws.forEach(function(x){x.setAttribute("aria-pressed",String(x===b))});
  })});
});

/* ---------- Showroom moquette de pierre ----------
   Le sol est « posé » grain par grain sur un canevas : chaque grain prend une couleur tirée de
   la photo de l'échantillon choisi, sa taille suit la perspective de la photo (homographie),
   et la zone (fond, bordure, motif) est calculée dans le plan réel du sol, en mètres. */
var sr=$("[data-sr]");
if(sr){(function(){
  var data=JSON.parse($("[data-sr-data]",sr).textContent),photos=JSON.parse(sr.getAttribute("data-photos")||"{}");
  var st={fond:sr.getAttribute("data-init")||"azur",bord:"noir",motif:"blanc-pur",useBord:true,kind:"vague",scene:"allee",role:"fond"};
  if(st.fond==="noir")st.bord="blanc-pur";
  var view=$("[data-sr-view]",sr),cv=$("[data-sr-canvas]",sr),img=$("[data-sr-photo]",sr),busy=$("[data-sr-busy]",sr),cap=$("[data-sr-cap]",sr),cta=$("[data-sr-cta]",sr);
  var ctx=cv.getContext("2d");

  /* Couleurs réelles des échantillons */
  var pal={},palWait={};
  var loadPal=function(slug,cb){
    if(pal[slug]){cb();return}
    if(palWait[slug]){palWait[slug].push(cb);return}
    palWait[slug]=[cb];
    var im=new Image();im.onload=function(){
      var c=document.createElement("canvas"),n=40;c.width=c.height=n;var x=c.getContext("2d");x.drawImage(im,0,0,n,n);
      var d=x.getImageData(0,0,n,n).data,arr=[];
      for(var i=0;i<d.length;i+=4)arr.push([d[i],d[i+1],d[i+2],d[i]*.3+d[i+1]*.59+d[i+2]*.11]);
      arr.sort(function(a,b){return a[3]-b[3]});
      var g=arr[Math.floor(arr.length*.06)],cols=arr.slice(Math.floor(arr.length*.12),Math.floor(arr.length*.97));
      pal[slug]={c:cols.map(function(a){return a.slice(0,3)}),g:"rgb("+Math.round(g[0]*.8)+","+Math.round(g[1]*.8)+","+Math.round(g[2]*.8)+")"};
      palWait[slug].forEach(function(f){f()});delete palWait[slug];
    };
    im.src=data[slug].t;
  };

  /* Homographie carré unité -> quadrilatère (Heckbert) */
  var sq2q=function(q){
    var x0=q[0][0],y0=q[0][1],x1=q[1][0],y1=q[1][1],x2=q[2][0],y2=q[2][1],x3=q[3][0],y3=q[3][1];
    var sx=x0-x1+x2-x3,sy=y0-y1+y2-y3,a,b,c,d,e,f,g,h;
    if(Math.abs(sx)<1e-9&&Math.abs(sy)<1e-9){a=x1-x0;b=x2-x1;c=x0;d=y1-y0;e=y2-y1;f=y0;g=0;h=0}
    else{var dx1=x1-x2,dx2=x3-x2,dy1=y1-y2,dy2=y3-y2,den=dx1*dy2-dx2*dy1;
      g=(sx*dy2-dx2*sy)/den;h=(dx1*sy-sx*dy1)/den;
      a=x1-x0+g*x1;b=x3-x0+h*x3;c=x0;d=y1-y0+g*y1;e=y3-y0+h*y3;f=y0}
    return [a,b,c,d,e,f,g,h,1];
  };
  var inv3=function(m){
    var a=m[0],b=m[1],c=m[2],d=m[3],e=m[4],f=m[5],g=m[6],h=m[7],i=m[8];
    var A=e*i-f*h,B=-(d*i-f*g),C=d*h-e*g,D=-(b*i-c*h),E=a*i-c*g,F=-(a*h-b*g),G=b*f-c*e,H=-(a*f-c*d),I=a*e-b*d,det=a*A+b*B+c*C;
    return [A/det,D/det,G/det,B/det,E/det,H/det,C/det,F/det,I/det];
  };
  var ap=function(m,x,y){var w=m[6]*x+m[7]*y+m[8];return [(m[0]*x+m[1]*y+m[2])/w,(m[3]*x+m[4]*y+m[5])/w]};

  /* Motifs, dans le repère du champ : s = longueur, t = largeur (mètres) */
  var motif=function(s,t,S,T){
    var k=st.kind,d,i;
    if(k==="vague"){var c=T/2+T*.27*Math.sin(2*Math.PI*s/(Math.max(S,T)*.95)+.7),hw=Math.max(.08,T*.085);d=Math.abs(t-c);return d<hw?"motif":(d<hw+.025?"line":null)}
    if(k==="bandes"){var r=[.3,.7];for(i=0;i<2;i++){d=Math.abs(t-T*r[i]);if(d<T*.045)return "motif";if(d<T*.045+.02)return "line"}return null}
    if(k==="eventail"){
      var R=Math.min(T*.42,S*.3),ends=[[0,1],[S,-1]];
      for(i=0;i<2;i++){var ds=(s-ends[i][0])*ends[i][1],dt=t-T/2,rr=Math.sqrt(ds*ds+dt*dt);
        if(ds<0)continue;
        if(rr<R){var an=Math.atan2(ds,dt);if(Math.floor(an/(Math.PI/9))%2===0)return "motif";return null}
        if(rr>R*1.1&&rr<R*1.24)return "motif";
        if(rr>=R*1.07&&rr<=R*1.27)return "line"}
      return null}
    if(k==="losanges"){var p=Math.min(T*.95,S/3),ss=((s%p)+p)%p-p/2,v=Math.abs(t-T/2)/(T*.3)+Math.abs(ss)/(p*.4);return v<1?"motif":(v<1.08?"line":null)}
    return null;
  };
  /* Zones d'un sol rectangulaire avec bordure sur les côtés (et le fond si far) */
  var field=function(W,L,b,alongV,far,near){
    return function(u,v){
      if(st.useBord&&(u<b||u>W-b||(far&&v<b)||(near&&v>L-b)||(!alongV&&(v<b||v>L-b))))return "bord";
      var s=alongV?v-(far?b:0):u-b,t=alongV?u-b:v-b,S=alongV?L-(far?b:0)-(near?b:0):W-2*b,T=alongV?W-2*b:L-2*b;
      if(!st.useBord){s=alongV?v:u;t=alongV?u:v;S=alongV?L:W;T=alongV?W:L}
      return st.kind==="aucun"?"fond":(motif(s,t,S,T)||"fond");
    };
  };

  /* Scènes : coordonnées en pixels de la photo d'origine */
  var scenes={
    allee:{w:1672,h:941,photo:"allee",size:.016,
      clip:[[[0,728],[855,346],[1515,357],[1672,690],[1672,941],[0,941]]],
      faces:[{q:[[855,346],[1515,357],[1790,941],[-477,941]],W:4.2,L:7,fn:function(){return field(4.2,7,.26,true,true,false)}}]},
    entree:{w:877,h:735,photo:"entree",size:.011,rule:"nonzero",
      clip:[[[243,345],[605,345],[857,735],[62,735]],[[252,262],[590,262],[608,304],[608,346],[236,346],[236,304],[249,267]]],
      faces:[
        {q:[[243,345],[605,345],[857,735],[62,735]],W:1.5,L:3.4,fn:function(){return field(1.5,3.4,.1,true,false,false)}},
        {q:[[252,262],[590,262],[592,267],[249,267]],W:1.5,L:.3,fn:function(){return function(){return "fond"}}},
        {q:[[249,267],[592,267],[592,299],[249,299]],W:1.5,L:.17,shade:.16,fn:function(){return function(){return st.useBord?"bord":"fond"}}},
        {q:[[249,299],[592,299],[608,304],[236,304]],W:1.5,L:.3,fn:function(){return function(){return "fond"}}},
        {q:[[236,304],[608,304],[608,346],[236,346]],W:1.5,L:.17,shade:.16,fn:function(){return function(){return st.useBord?"bord":"fond"}}}
      ],nosing:[[[252,263],[590,263]],[[236,304],[608,304]]]},
    piscine:{w:1672,h:941,photo:"piscine",size:.016,
      clip:[[[430,349],[1672,349],[1672,941],[0,941],[0,592],[200,474]],[[545,367],[1153,367],[1535,691],[236,691]]],
      faces:[{q:[[548,370],[1150,370],[1530,688],[240,688]],W:9,L:5,ext:true,top:345,fn:function(){
        return function(u,v){
          var out=Math.max(-u,u-9,-v,v-5);
          if(st.useBord&&out<.4)return "bord";
          if(st.kind!=="aucun"&&v>5.5&&v<6.7&&u>-1.5&&u<10.5){var m=motif(u+1.5,v-5.5,12,1.2);if(m)return m}
          return "fond";
        }}}]},
    plan:{w:1000,h:625,bg:"#2D2F35",size:.03,
      faces:[{q:[[30,30],[970,30],[970,595],[30,595]],W:6,L:3.6,fn:function(){return field(6,3.6,.24,false,false,false)}}]},
    escalier:{w:1000,h:625,bg:"#E9E6DF",size:.016,stairs:true,faces:[],nosing:[]}
  };
  (function(){ /* escalier : 5 marches vues de face, en légère perspective */
    var sc=scenes.escalier,y=625,w=820,n=5,i,cx=500,steps=[];
    for(i=0;i<n;i++){var k=1-i*.085,rh=72*k,th=40*k,wb=w*k,wt=w*(k-.085);steps.push({y:y,rh:rh,th:th,wb:wb,wt:wt});y=y-rh-th}
    steps.forEach(function(t){
      var yr=t.y-t.rh,yt=yr-t.th;
      sc.faces.push({q:[[cx-t.wb/2,yr],[cx+t.wb/2,yr],[cx+t.wb/2,t.y],[cx-t.wb/2,t.y]],W:1.4,L:.17,shade:.18,fn:function(){return function(){return st.useBord?"bord":"fond"}}});
      sc.faces.push({q:[[cx-t.wt/2,yt],[cx+t.wt/2,yt],[cx+t.wb/2,yr],[cx-t.wb/2,yr]],W:1.4,L:.3,fn:function(){return function(){return "fond"}}});
      sc.nosing.push([[cx-t.wb/2,yr],[cx+t.wb/2,yr]]);
    });
    var top=steps[n-1],yt2=top.y-top.rh-top.th;
    sc.faces.push({q:[[cx-top.wt/2+60,0],[cx+top.wt/2-60,0],[cx+top.wt/2,yt2],[cx-top.wt/2,yt2]],W:1.4,L:1.2,fn:function(){return function(){return "fond"}}});
    sc.nosing.push([[cx-top.wt/2,yt2],[cx+top.wt/2,yt2]]);
    sc.walls=[[[0,0],[cx-top.wt/2+60,0],[cx-w/2,625],[0,625]],[[1000,0],[cx+top.wt/2-60,0],[cx+w/2,625],[1000,625]]];
  })();

  /* Générateur pseudo-aléatoire reproductible : les grains restent à la même place quand on change de teinte */
  var rng=function(seed){return function(){seed|=0;seed=seed+0x6D2B79F5|0;var t=Math.imul(seed^seed>>>15,1|seed);t=t+Math.imul(t^t>>>7,61|t)^t;return((t^t>>>14)>>>0)/4294967296}};

  var job=0;
  var draw=function(){
    var sc=scenes[st.scene],my=++job;
    var need=[st.fond,st.bord,st.motif],left=need.length;
    busy.hidden=false;
    need.forEach(function(sl){loadPal(sl,function(){if(--left===0)requestAnimationFrame(function(){if(my===job)paint(sc)})})});
  };
  var paint=function(sc){
    var box=view.getBoundingClientRect(),dpr=Math.min(window.devicePixelRatio||1,2);
    var Wc=Math.max(320,Math.min(1500,Math.round(box.width*dpr))),k=Wc/sc.w;
    cv.width=Wc;cv.height=Math.round(sc.h*k);
    ctx.setTransform(1,0,0,1,0,0);ctx.clearRect(0,0,cv.width,cv.height);
    var S=function(p){return [p[0]*k,p[1]*k]};
    var path=function(pts){ctx.moveTo(pts[0][0]*k,pts[0][1]*k);for(var i=1;i<pts.length;i++)ctx.lineTo(pts[i][0]*k,pts[i][1]*k);ctx.closePath()};
    if(sc.bg){ctx.fillStyle=sc.bg;ctx.fillRect(0,0,cv.width,cv.height)}
    if(sc.walls){sc.walls.forEach(function(w,i){ctx.beginPath();path(w);ctx.fillStyle=i?"#DCD6CB":"#E5E0D6";ctx.fill()})}
    ctx.save();
    if(sc.clip){ctx.beginPath();sc.clip.forEach(path);ctx.clip(sc.rule||"evenodd")}
    var R=rng(sc.w*7+sc.h),pick={fond:pal[st.fond],bord:pal[st.bord],motif:pal[st.motif]};
    sc.faces.forEach(function(fc){
      var Q=fc.q.map(S),H=sq2q(Q),Hi=inv3(H),fn=fc.fn(),W=fc.W,L=fc.L;
      var P=function(u,v){return ap(H,u/W,v/L)};
      ctx.save();
      var x0,x1,y0,y1;
      if(fc.ext){ /* sol qui déborde du repère (plage de piscine) : on couvre toute la zone détourée */
        ctx.fillStyle=pal[st.fond].g;ctx.fillRect(0,0,cv.width,cv.height);
        x0=0;y0=fc.top*k;x1=cv.width;y1=cv.height;
      }else{
        ctx.beginPath();ctx.moveTo(Q[0][0],Q[0][1]);for(var i=1;i<4;i++)ctx.lineTo(Q[i][0],Q[i][1]);ctx.closePath();
        ctx.fillStyle=pal[st.fond].g;ctx.fill();ctx.clip();
        var xs=Q.map(function(p){return p[0]}),ys=Q.map(function(p){return p[1]});
        x0=Math.max(0,Math.min.apply(0,xs));x1=Math.min(cv.width,Math.max.apply(0,xs));y0=Math.max(0,Math.min.apply(0,ys));y1=Math.min(cv.height,Math.max.apply(0,ys));
      }
      var scaleAt=function(u,v){var a=P(u,v),b=P(u+.05,v),c=P(u,v+.05);return Math.max(Math.hypot(b[0]-a[0],b[1]-a[1]),Math.hypot(c[0]-a[0],c[1]-a[1]))/.05};
      var y=y0;
      while(y<y1){
        var xm=(x0+x1)/2,uv=ap(Hi,xm,y),u=uv[0]*W,v=uv[1]*L,sr0=sc.size*scaleAt(Math.min(Math.max(u,0),W),Math.min(Math.max(v,0),L)),sRow=Math.max(1.3,sr0);
        var x=x0+R()*sRow;
        while(x<x1){
          var px=x+(R()-.5)*sRow*.5,py=y+(R()-.5)*sRow*.5,q=ap(Hi,px,py),uu=q[0]*W,vv=q[1]*L;
          var s=Math.max(1.3,sc.size*scaleAt(uu,vv));
          if(fc.ext||(uu>=-.05&&uu<=W+.05&&vv>=-.05&&vv<=L+.05)){
            var z=fn(uu,vv),r1=R(),r2=R(),r3=R(),r4=R();
            if(z==="line"){ctx.fillStyle="#D9DCDF";ctx.fillRect(px-s*.5,py-s*.5,s,s)}
            else{
              var pp=pick[z]||pick.fond,c=pp.c[Math.floor(r1*pp.c.length)],j=.9+r2*.2;
              ctx.fillStyle="rgb("+Math.min(255,c[0]*j|0)+","+Math.min(255,c[1]*j|0)+","+Math.min(255,c[2]*j|0)+")";
              ctx.beginPath();
              if(s<2.2)ctx.rect(px-s*.45,py-s*.4,s*.9,s*.8);
              else ctx.ellipse(px,py,s*(.42+r3*.18),s*(.3+r4*.17),r1*Math.PI,0,6.2832);
              ctx.fill();
              if(s>3.2){ctx.fillStyle="rgba(255,255,255,.28)";ctx.beginPath();ctx.ellipse(px-s*.14,py-s*.12,s*.16,s*.09,-.6,0,6.2832);ctx.fill()}
            }
          }
          x+=Math.max(1.1,s*(.62+R()*.18));
        }
        y+=Math.max(1.1,sRow*.56);
      }
      if(fc.shade){ctx.fillStyle="rgba(0,0,0,"+fc.shade+")";ctx.fillRect(x0,y0,x1-x0,y1-y0)}
      ctx.restore();
    });
    if(sc.photo){
      /* reprend la lumière et les ombres de la photo d'origine */
      ctx.globalCompositeOperation="soft-light";ctx.globalAlpha=.55;ctx.drawImage(img,0,0,cv.width,cv.height);
      ctx.globalCompositeOperation="source-over";ctx.globalAlpha=1;
    }
    ctx.restore();
    if(sc.nosing){ctx.lineCap="round";sc.nosing.forEach(function(l){ctx.strokeStyle="#C8CCD0";ctx.lineWidth=Math.max(2,5*k);ctx.beginPath();ctx.moveTo(l[0][0]*k,l[0][1]*k);ctx.lineTo(l[1][0]*k,l[1][1]*k);ctx.stroke()})}
    busy.hidden=true;
  };

  var setScene=function(){
    var sc=scenes[st.scene];
    view.style.aspectRatio=sc.w+"/"+sc.h;
    view.setAttribute("data-scene-on",st.scene);
    if(sc.photo){
      var u=photos[sc.photo];
      if(img.getAttribute("src")!==u){img.onload=function(){draw()};img.src=u;img.hidden=false;return}
      img.hidden=false;
    }else{img.hidden=true}
    draw();
  };

  var names=function(){
    var t="Fond : "+data[st.fond].n;
    if(st.useBord)t+=" · Bordure : "+data[st.bord].n;
    if(st.kind!=="aucun"&&["escalier"].indexOf(st.scene)<0)t+=" · Motif "+$('[data-motif="'+st.kind+'"] span',sr).textContent.toLowerCase()+" : "+data[st.motif].n;
    return t;
  };
  var ui=function(){
    ["fond","bord","motif"].forEach(function(r){
      $('[data-chip="'+r+'"]',sr).style.backgroundImage="url("+data[st[r]].t+")";
      $('[data-label="'+r+'"]',sr).textContent=data[st[r]].n;
    });
    $('[data-role="bord"]',sr).disabled=!st.useBord;
    $('[data-role="motif"]',sr).disabled=st.kind==="aucun";
    if((st.role==="bord"&&!st.useBord)||(st.role==="motif"&&st.kind==="aucun"))setRole("fond");
    $$("[data-teinte]",sr).forEach(function(b){b.setAttribute("aria-pressed",String(b.getAttribute("data-teinte")===st[st.role]))});
    var cur=data[st[st.role]];
    $("[data-zoom-img]",sr).style.backgroundImage="url("+cur.u+")";
    $("[data-zoom-name]",sr).textContent=cur.n;$("[data-zoom-fam]",sr).textContent=cur.f;$("[data-zoom-full]",sr).href=cur.u;
    var t=names();cap.textContent=t+(st.scene==="escalier"&&st.kind!=="aucun"?" (motif non affiché sur l’escalier)":"");
    cta.href=cta.getAttribute("href").split("?")[0]+"?sujet=moquette&config="+encodeURIComponent(t)+"#formulaire";
  };
  var render=function(){ui();draw()};
  var setRole=function(r){st.role=r;$$("[data-role]",sr).forEach(function(b){b.setAttribute("aria-pressed",String(b.getAttribute("data-role")===r))})};
  $$("[data-role]",sr).forEach(function(b){b.addEventListener("click",function(){setRole(b.getAttribute("data-role"));ui()})});
  $$("[data-teinte]",sr).forEach(function(b){b.addEventListener("click",function(){st[st.role]=b.getAttribute("data-teinte");render()})});
  $$("[data-scene]",sr).forEach(function(b){b.addEventListener("click",function(){
    st.scene=b.getAttribute("data-scene");$$("[data-scene]",sr).forEach(function(x){x.setAttribute("aria-selected",String(x===b))});ui();setScene();
  })});
  $$("[data-motif]",sr).forEach(function(b){b.addEventListener("click",function(){
    st.kind=b.getAttribute("data-motif");$$("[data-motif]",sr).forEach(function(x){x.setAttribute("aria-pressed",String(x===b))});
    if(st.kind!=="aucun")setRole("motif");render();
  })});
  var tg=$('[data-opt="bord"]',sr);tg.addEventListener("change",function(){st.useBord=tg.checked;if(st.useBord)setRole("bord");render()});
  $$("[data-fam]",sr).forEach(function(b){b.addEventListener("click",function(){
    var f=b.getAttribute("data-fam");$$("[data-fam]",sr).forEach(function(x){x.setAttribute("aria-pressed",String(x===b))});
    $$("[data-fam-of]",sr).forEach(function(li){li.hidden=f!==""&&li.getAttribute("data-fam-of")!==f});
  })});
  var rt=null;window.addEventListener("resize",function(){clearTimeout(rt);rt=setTimeout(draw,250)});
  ui();setScene();
})()}

/* ---------- Avant / après ---------- */
$$("[data-ba]").forEach(function(ba){
  var r=$(".ba-range",ba);
  r.addEventListener("input",function(){ba.style.setProperty("--pos",r.value+"%")});
});

/* ---------- Filtre des réalisations ---------- */
var flt=$("[data-filter]");
if(flt){
  var chips=$$("[data-f]",flt),reals=$$("[data-tags]",flt),empty=$("[data-empty]",flt);
  chips.forEach(function(c){c.addEventListener("click",function(){
    var f=c.getAttribute("data-f"),shown=0;
    chips.forEach(function(x){x.setAttribute("aria-pressed",String(x===c))});
    reals.forEach(function(r){var on=f===""||(" "+r.getAttribute("data-tags")+" ").indexOf(" "+f+" ")>=0;r.hidden=!on;if(on)shown++});
    if(empty)empty.hidden=shown>0;
    try{history.replaceState(null,"",f?"?service="+f:location.pathname)}catch(e){}
  })});
}

/* ---------- Visionneuse de photos ---------- */
var lb=$("[data-lb]");
if(lb){
  var lbImg=$("[data-lb-img]",lb),lbCap=$("[data-lb-cap]",lb),prev=$("[data-lb-prev]",lb),next=$("[data-lb-next]",lb),list=[],idx=0,opener=null;
  var show=function(i){idx=(i+list.length)%list.length;var a=list[idx];lbImg.src=a.getAttribute("href");lbImg.alt=(a.querySelector("img")||{}).alt||"";lbCap.textContent=a.getAttribute("data-cap")||"";prev.hidden=next.hidden=list.length<2};
  var close=function(){lb.hidden=true;root.classList.remove("lb-open");lbImg.removeAttribute("src");if(opener)opener.focus()};
  document.addEventListener("click",function(e){
    var a=e.target.closest("[data-lb-item]");if(!a)return;
    e.preventDefault();opener=a;
    var g=a.getAttribute("data-lb-group");list=g?$$('[data-lb-item][data-lb-group="'+g+'"]').filter(function(x){return !x.closest("[hidden]")}):[a];
    show(list.indexOf(a));lb.hidden=false;root.classList.add("lb-open");$("[data-lb-close]",lb).focus();
  });
  $("[data-lb-close]",lb).addEventListener("click",close);
  prev.addEventListener("click",function(){show(idx-1)});next.addEventListener("click",function(){show(idx+1)});
  lb.addEventListener("click",function(e){if(e.target===lb||e.target.classList.contains("lb-fig"))close()});
  document.addEventListener("keydown",function(e){if(lb.hidden)return;if(e.key==="Escape")close();if(e.key==="ArrowLeft")show(idx-1);if(e.key==="ArrowRight")show(idx+1)});
  var x0=null;lb.addEventListener("touchstart",function(e){x0=e.touches[0].clientX},{passive:true});
  lb.addEventListener("touchend",function(e){if(x0===null)return;var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>45)show(idx+(dx<0?1:-1));x0=null},{passive:true});
}


/* ---------- Animations « vivantes » ---------- */
if(!calm){
  /* Éléments de liste qui apparaissent en cascade */
  $$(".offer-grid>*,.proc>li,.faq-list>*,.oth-grid>*,.use-grid>*,.checks>li,.gal>*,.real-steps>li,.sr-grid>li,.foot-grid>*").forEach(function(el){el.classList.add("reveal")});
  /* Titres : les mots montent un par un */
  $$(".hero-title,.phead h1").forEach(function(h){
    var i=0,walk=function(n){Array.prototype.slice.call(n.childNodes).forEach(function(c){
      if(c.nodeType===3){var f=document.createDocumentFragment();c.textContent.split(/(\s+)/).forEach(function(w){if(!w)return;if(/^\s+$/.test(w)){f.appendChild(document.createTextNode(w));return}var sp=document.createElement("span");sp.className="w";sp.style.setProperty("--i",i++);sp.textContent=w;f.appendChild(sp)});c.parentNode.replaceChild(f,c)}
      else if(c.nodeType===1)walk(c)})};
    walk(h);h.classList.add("words");
  });
  /* Étoiles scintillantes dans les grands bandeaux */
  $$(".hero,.phead,.band,.method").forEach(function(sec){
    var box=document.createElement("div");box.className="sparkles";box.setAttribute("aria-hidden","true");
    var pts=[[6,18],[44,10],[92,22],[58,78],[14,82],[80,64],[33,48],[70,30]];
    pts.forEach(function(p,k){var s=document.createElement("span");s.textContent="✦";s.style.left=p[0]+"%";s.style.top=p[1]+"%";s.style.setProperty("--k",k);s.style.fontSize=(10+(k*7)%16)+"px";box.appendChild(s)});
    sec.appendChild(box);
  });
  /* Barre de navigation qui se pose au défilement */
  var navS=function(){nav&&nav.classList.toggle("is-scrolled",window.scrollY>8)};navS();
  window.addEventListener("scroll",navS,{passive:true});
}
/* Compteurs des repères (18, 4, 1) */
var cnt=$$(".mark b");
if(cnt.length&&!calm&&"IntersectionObserver" in window){
  var cIo=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;cIo.unobserve(e.target);
    var el=e.target,end=parseInt(el.textContent,10);if(!(end>1))return;var t0=null,d=1400;
    var step=function(t){if(!t0)t0=t;var k=Math.min((t-t0)/d,1),v=Math.round(end*(1-Math.pow(1-k,3)));el.textContent=v;if(k<1)requestAnimationFrame(step)};
    el.textContent="0";requestAnimationFrame(step)})},{threshold:.6});
  cnt.forEach(function(el){cIo.observe(el)});
}
/* Avant / après : le curseur se présente tout seul la première fois */
var bas=$$("[data-ba]");
if(bas.length&&!calm&&"IntersectionObserver" in window){
  var bIo=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;bIo.unobserve(e.target);
    var ba=e.target,r=$(".ba-range",ba),stop=false,t0=null,keys=[[0,50],[.3,24],[.65,76],[1,50]],d=2600;
    var halt=function(){stop=true};["pointerdown","touchstart","keydown"].forEach(function(ev){ba.addEventListener(ev,halt,{once:true,passive:true})});
    var ease=function(x){return x<.5?2*x*x:1-Math.pow(-2*x+2,2)/2};
    var step=function(t){if(stop)return;if(!t0)t0=t;var k=Math.min((t-t0)/d,1),v=50;
      for(var i=1;i<keys.length;i++){if(k<=keys[i][0]){var a=keys[i-1],b=keys[i],u=ease((k-a[0])/(b[0]-a[0]));v=a[1]+(b[1]-a[1])*u;break}}
      ba.style.setProperty("--pos",v.toFixed(2)+"%");r.value=Math.round(v);if(k<1)requestAnimationFrame(step)};
    setTimeout(function(){requestAnimationFrame(step)},500)})},{threshold:.55});
  bas.forEach(function(b){bIo.observe(b)});
}

/* ---------- Apparition au défilement ---------- */
var items=$$(".reveal,.hero-vis");
if(items.length){
  if(calm||!("IntersectionObserver" in window)){items.forEach(function(el){el.classList.add("in")})}
  else{
    var groups=new Map();
    items.forEach(function(el){var p=el.parentNode,n=groups.get(p)||0;groups.set(p,n+1);el.style.setProperty("--d",Math.min(n,6)*80+"ms")});
    var io=new IntersectionObserver(function(entries){entries.forEach(function(en){if(en.isIntersecting){en.target.classList.add("in");io.unobserve(en.target)}})},{threshold:.1,rootMargin:"0px 0px -5% 0px"});
    items.forEach(function(el){io.observe(el)});
  }
}

/* ---------- Léger effet de profondeur sur les grandes photos ---------- */
var pars=$$("[data-par]");
if(pars.length&&!calm&&window.matchMedia("(min-width:901px) and (pointer:fine)").matches&&"IntersectionObserver" in window){
  var pOn=new Set(),pTick=false;
  var pRun=function(){pTick=false;var vh=window.innerHeight;pOn.forEach(function(img){var r=img.parentNode.getBoundingClientRect();img.style.transform="translate3d(0,"+((r.top+r.height/2-vh/2)*-.08).toFixed(1)+"px,0)"})};
  var pIo=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting)pOn.add(e.target);else pOn.delete(e.target)});pRun()},{rootMargin:"120px 0px"});
  pars.forEach(function(img){pIo.observe(img)});
  window.addEventListener("scroll",function(){if(!pTick&&pOn.size){pTick=true;requestAnimationFrame(pRun)}},{passive:true});
  window.addEventListener("resize",pRun);
}
})();
