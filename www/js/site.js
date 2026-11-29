(function(){
"use strict";
var root=document.documentElement;
var calm=window.matchMedia("(prefers-reduced-motion:reduce)").matches;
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

/* ---------- Showroom moquette de pierre ---------- */
var sr=$("[data-sr]");
if(sr){(function(){
  var data=JSON.parse($("[data-sr-data]",sr).textContent),keys=Object.keys(data);
  var st={fond:sr.getAttribute("data-init")||"azur",bord:"noir",motif:"blanc-pur",useBord:true,kind:"vague",scene:"terrasse",role:"fond"};
  if(st.fond==="noir")st.bord="blanc-pur";
  var view=$("[data-sr-view]",sr),floor=$("[data-sr-floor]",sr),flat=$("[data-sr-flat]",sr),cap=$("[data-sr-cap]",sr),cta=$("[data-sr-cta]",sr);
  var uid=0;
  var pat=function(id,slug,s){
    return '<pattern id="'+id+'" patternUnits="userSpaceOnUse" width="'+s+'" height="'+s+'"><image href="'+data[slug].p+'" width="'+s+'" height="'+s+'"/></pattern>';
  };
  var motifShapes=function(w,h,b){
    var x0=b,y0=b,W=w-2*b,H=h-2*b,big=W>=H,o="";
    if(st.kind==="vague"){
      var d;
      if(big){d="M"+(x0+W*.18)+" "+(y0+H*1.02)+"C"+(x0+W*.28)+" "+(y0+H*.55)+" "+(x0+W*.34)+" "+(y0+H*.18)+" "+(x0+W*.52)+" "+(y0+H*.16)+"S"+(x0+W*.74)+" "+(y0+H*.36)+" "+(x0+W*.86)+" "+(y0+H*.08)}
      else{d="M"+(x0+W*.3)+" "+(y0+H*1.01)+"C"+(x0+W*.95)+" "+(y0+H*.8)+" "+(x0+W*.05)+" "+(y0+H*.55)+" "+(x0+W*.55)+" "+(y0+H*.38)+"S"+(x0+W*.6)+" "+(y0+H*.1)+" "+(x0+W*.7)+" "+(y0-H*.01)}
      var sw=Math.min(W,H)*(big?.075:.16);
      o+='<path d="'+d+'" fill="none" stroke="rgba(255,255,255,.75)" stroke-width="'+(sw+8)+'" stroke-linecap="round"/>';
      o+='<path d="'+d+'" fill="none" stroke="url(#M)" stroke-width="'+sw+'" stroke-linecap="round"/>';
    }else if(st.kind==="bandes"){
      if(big){[.34,.62].forEach(function(p){o+='<rect x="'+x0+'" y="'+(y0+H*p)+'" width="'+W+'" height="'+(H*.07)+'" fill="url(#M)" stroke="rgba(255,255,255,.7)" stroke-width="3"/>'})}
      else{o+='<rect x="'+(x0+W*.44)+'" y="'+y0+'" width="'+(W*.12)+'" height="'+H+'" fill="url(#M)" stroke="rgba(255,255,255,.7)" stroke-width="3"/>'}
    }else if(st.kind==="eventail"){
      var fan=function(cx,cy,r,flip){
        var g="",n=9,i,a0,a1,sx=flip?-1:1;
        for(i=0;i<n;i++){
          if(i%2)continue;
          a0=Math.PI+i*Math.PI/n;a1=Math.PI+(i+1)*Math.PI/n;
          g+='<path d="M'+cx+' '+cy+'L'+(cx+r*Math.cos(a0))+' '+(cy+sx*r*Math.sin(a0))+'A'+r+' '+r+' 0 0 '+(flip?0:1)+' '+(cx+r*Math.cos(a1))+' '+(cy+sx*r*Math.sin(a1))+'Z" fill="url(#M)" stroke="rgba(255,255,255,.7)" stroke-width="2"/>';
        }
        var r2=r*1.18,r3=r*1.3;
        g+='<path d="M'+(cx-r3)+' '+cy+'A'+r3+' '+r3+' 0 0 '+(flip?0:1)+' '+(cx+r3)+' '+cy+'L'+(cx+r2)+' '+cy+'A'+r2+' '+r2+' 0 0 '+(flip?1:0)+' '+(cx-r2)+' '+cy+'Z" fill="url(#M)" stroke="rgba(255,255,255,.7)" stroke-width="2"/>';
        return g;
      };
      var r=Math.min(W*.3,H*.36);
      o+=fan(x0+W/2,y0+H,r,false)+fan(x0+W/2,y0,r,true);
    }else if(st.kind==="losanges"){
      var n=big?5:4,i,c,s2;
      for(i=0;i<n;i++){
        if(big){c=[x0+W*(i+.5)/n,y0+H/2];s2=Math.min(W/n,H)*.32}else{c=[x0+W/2,y0+H*(i+.5)/n];s2=Math.min(H/n,W)*.34}
        o+='<path d="M'+c[0]+' '+(c[1]-s2)+'L'+(c[0]+s2*.8)+' '+c[1]+'L'+c[0]+' '+(c[1]+s2)+'L'+(c[0]-s2*.8)+' '+c[1]+'Z" fill="url(#M)" stroke="rgba(255,255,255,.7)" stroke-width="3"/>';
      }
    }
    return o;
  };
  var planSVG=function(w,h,s){
    var b=st.useBord?Math.round(Math.min(w,h)*.06):0,p=String(++uid);
    var h1='<svg viewBox="0 0 '+w+' '+h+'" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice"><defs>'+pat("F"+p,st.fond,s)+pat("B"+p,st.bord,s)+pat("M"+p,st.motif,s)+'<clipPath id="C'+p+'"><rect x="'+b+'" y="'+b+'" width="'+(w-2*b)+'" height="'+(h-2*b)+'"/></clipPath></defs>';
    h1+='<rect width="'+w+'" height="'+h+'" fill="url(#'+(st.useBord?"B":"F")+p+')"/>';
    if(st.useBord)h1+='<rect x="'+b+'" y="'+b+'" width="'+(w-2*b)+'" height="'+(h-2*b)+'" fill="url(#F'+p+')" stroke="rgba(255,255,255,.6)" stroke-width="3"/>';
    if(st.kind!=="aucun")h1+='<g clip-path="url(#C'+p+')">'+motifShapes(w,h,b).replace(/url\(#M\)/g,"url(#M"+p+")")+'</g>';
    return h1+'</svg>';
  };
  var stairSVG=function(){
    var W=1000,H=700,p=String(++uid),s=60,n=5,i,y=H,w=880,o="";
    var riser=st.useBord?st.bord:st.fond;
    o+='<svg viewBox="0 0 '+W+' '+H+'" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice"><defs>'+pat("F"+p,st.fond,s)+pat("R"+p,riser,s)+'<linearGradient id="G'+p+'" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#D8CCB8"/><stop offset="1" stop-color="#EDE5D7"/></linearGradient></defs>';
    o+='<rect width="'+W+'" height="'+H+'" fill="url(#G'+p+')"/>';
    o+='<path d="M0 '+H+'L0 0L70 0L'+(W/2-w/2)+' '+H+'Z" fill="#E4D9C6"/><path d="M'+W+' '+H+'L'+W+' 0L'+(W-70)+' 0L'+(W/2+w/2)+' '+H+'Z" fill="#DDD1BC"/>';
    var steps=[];
    for(i=0;i<n;i++){
      var k=1-i*.09,rh=96*k,th=48*k,wb=w*k,wt=w*(k-.09);
      steps.push({y:y,rh:rh,th:th,wb:wb,wt:wt});y=y-rh-th;
    }
    steps.forEach(function(t,i){
      var cx=W/2,yr=t.y-t.rh,yt=yr-t.th;
      o+='<rect x="'+(cx-t.wb/2)+'" y="'+yr+'" width="'+t.wb+'" height="'+t.rh+'" fill="url(#R'+p+')"/><rect x="'+(cx-t.wb/2)+'" y="'+yr+'" width="'+t.wb+'" height="'+t.rh+'" fill="rgba(0,0,0,.2)"/>';
      o+='<path d="M'+(cx-t.wb/2)+' '+yr+'L'+(cx-t.wt/2)+' '+yt+'L'+(cx+t.wt/2)+' '+yt+'L'+(cx+t.wb/2)+' '+yr+'Z" fill="url(#F'+p+')"/>';
      o+='<path d="M'+(cx-t.wb/2)+' '+yr+'L'+(cx+t.wb/2)+' '+yr+'" stroke="#C9CDD0" stroke-width="'+(7*(1-i*.09))+'"/><path d="M'+(cx-t.wb/2)+' '+(yr+4)+'L'+(cx+t.wb/2)+' '+(yr+4)+'" stroke="rgba(0,0,0,.25)" stroke-width="2"/>';
    });
    var top=steps[n-1],ytop=top.y-top.rh-top.th;
    o+='<path d="M'+(W/2-top.wt/2)+' '+ytop+'L'+(W/2-top.wt/2+40)+' 0L'+(W/2+top.wt/2-40)+' 0L'+(W/2+top.wt/2)+' '+ytop+'Z" fill="url(#F'+p+')"/><path d="M'+(W/2-top.wt/2)+' '+ytop+'L'+(W/2+top.wt/2)+' '+ytop+'" stroke="#C9CDD0" stroke-width="5"/>';
    return o+'</svg>';
  };
  var names=function(){
    var t="Fond : "+data[st.fond].n;
    if(st.useBord)t+=" · Bordure : "+data[st.bord].n;
    if(st.kind!=="aucun"&&st.scene!=="escalier")t+=" · Motif "+$('[data-motif="'+st.kind+'"] span',sr).textContent.toLowerCase()+" : "+data[st.motif].n;
    return t;
  };
  var render=function(){
    view.setAttribute("data-scene-on",st.scene);
    if(st.scene==="terrasse")floor.innerHTML=planSVG(1000,700,52);
    else if(st.scene==="allee")floor.innerHTML=planSVG(460,1400,52);
    else floor.innerHTML="";
    if(st.scene==="escalier")flat.innerHTML=stairSVG();
    else if(st.scene==="plan")flat.innerHTML=planSVG(1000,625,110);
    else flat.innerHTML="";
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
    var base=cta.getAttribute("href").split("?")[0];
    cta.href=base+"?sujet=moquette&config="+encodeURIComponent(t)+"#formulaire";
  };
  var setRole=function(r){st.role=r;$$("[data-role]",sr).forEach(function(b){b.setAttribute("aria-pressed",String(b.getAttribute("data-role")===r))})};
  $$("[data-role]",sr).forEach(function(b){b.addEventListener("click",function(){setRole(b.getAttribute("data-role"));render()})});
  $$("[data-teinte]",sr).forEach(function(b){b.addEventListener("click",function(){st[st.role]=b.getAttribute("data-teinte");render()})});
  $$("[data-scene]",sr).forEach(function(b){b.addEventListener("click",function(){
    st.scene=b.getAttribute("data-scene");$$("[data-scene]",sr).forEach(function(x){x.setAttribute("aria-selected",String(x===b))});render();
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
  keys.forEach(function(k){var i=new Image();i.src=data[k].p});
  render();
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

/* ---------- Apparition au défilement ---------- */
var items=$$(".reveal,.hero-vis");
if(items.length){
  if(calm||!("IntersectionObserver" in window)){items.forEach(function(el){el.classList.add("in")})}
  else{
    var groups=new Map();
    items.forEach(function(el){var p=el.parentNode,n=groups.get(p)||0;groups.set(p,n+1);el.style.setProperty("--d",Math.min(n,4)*90+"ms")});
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
