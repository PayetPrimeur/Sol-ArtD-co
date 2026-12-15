/* Sol & ArtDéco — éditeur visuel : la cliente modifie textes et photos directement sur son site. */
(function(){
"use strict";
var D;try{D=JSON.parse(document.getElementById("edit-data").textContent)}catch(e){return}
var doc=document,root=doc.documentElement,body=doc.body;
var $=function(s,c){return (c||doc).querySelector(s)},$$=function(s,c){return Array.prototype.slice.call((c||doc).querySelectorAll(s))};
var store={get:function(k){try{return sessionStorage.getItem(k)}catch(e){return null}},set:function(k,v){try{sessionStorage.setItem(k,v)}catch(e){}},del:function(k){try{sessionStorage.removeItem(k)}catch(e){}}};
var keep={get:function(k){try{return localStorage.getItem(k)}catch(e){return null}},set:function(k,v){try{localStorage.setItem(k,v)}catch(e){}}};
var el=function(tag,cls,txt){var n=doc.createElement(tag);if(cls)n.className=cls;if(txt!=null)n.textContent=txt;return n};
var plural=function(n,a,b){return n+" "+(n>1?b:a)};

/* ---------- Échanges avec le serveur ---------- */
function post(data,file){
  var fd=new FormData();fd.append("_csrf",D.csrf);
  Object.keys(data).forEach(function(k){fd.append(k,data[k])});
  if(file)fd.append("file",file,file.name||"photo.jpg");
  return fetch(D.api,{method:"POST",body:fd,credentials:"same-origin"}).then(function(r){
    return r.json().catch(function(){return {ok:false,error:"Réponse inattendue du serveur ("+r.status+")."}})
  }).catch(function(){return {ok:false,error:"Connexion impossible : vérifiez votre connexion internet."}}).then(function(res){
    if(!res.ok)toast(res.error||"Une erreur est survenue.","err");
    else if(typeof res.drafts==="number")setCount(res.drafts);
    return res;
  });
}
function reload(msg){
  store.set("edit-scroll",String(window.scrollY));
  if(msg)store.set("edit-toast",msg);
  location.reload();
}

/* ---------- Messages ---------- */
var toastBox=el("div","ed-toasts");toastBox.setAttribute("role","status");toastBox.setAttribute("aria-live","polite");
function toast(msg,kind){
  var t=el("div","ed-toast"+(kind?" ed-toast-"+kind:""),msg);toastBox.appendChild(t);
  setTimeout(function(){t.classList.add("out");setTimeout(function(){t.remove()},400)},kind==="err"?6000:3200);
}

/* ---------- Fenêtres ---------- */
var modal=null;
function openModal(title,content,actions,wide){
  closeModal();
  var ov=el("div","ed-ov"),box=el("div","ed-modal"+(wide?" ed-wide":"")),head=el("div","ed-mhead"),h=el("h2",null,title),x=el("button","ed-x","×");
  x.type="button";x.setAttribute("aria-label","Fermer");x.addEventListener("click",closeModal);
  head.appendChild(h);head.appendChild(x);box.appendChild(head);
  var bd=el("div","ed-mbody");bd.appendChild(content);box.appendChild(bd);
  if(actions&&actions.length){var ft=el("div","ed-mfoot");actions.forEach(function(a){ft.appendChild(a)});box.appendChild(ft)}
  box.setAttribute("role","dialog");box.setAttribute("aria-modal","true");box.setAttribute("aria-label",title);
  ov.appendChild(box);ov.addEventListener("mousedown",function(e){if(e.target===ov)closeModal()});
  body.appendChild(ov);modal=ov;root.classList.add("ed-locked");
  setTimeout(function(){var f=box.querySelector("input,textarea,button.ed-primary");if(f)f.focus()},30);
  return box;
}
function closeModal(){if(modal){modal.remove();modal=null;root.classList.remove("ed-locked")}}
function btn(label,cls,fn){var b=el("button","ed-btn"+(cls?" "+cls:""),label);b.type="button";if(fn)b.addEventListener("click",fn);return b}
function confirmBox(title,text,okLabel,fn,danger){
  var p=el("p","ed-text",text);
  openModal(title,p,[btn("Annuler","",closeModal),btn(okLabel,danger?"ed-danger":"ed-primary",function(){closeModal();fn()})]);
}

/* ---------- Barre d'édition ---------- */
var bar=el("div","ed-bar"),countEl=el("span","ed-count"),pubBtn,undoBtn;
function setCount(n){
  D.drafts=n;
  countEl.textContent=n?plural(n,"modification non publiée","modifications non publiées"):"Tout est publié";
  countEl.classList.toggle("has",n>0);pubBtn.disabled=!n;undoBtn.disabled=!n;
}
(function(){
  var left=el("div","ed-bar-l"),mid=el("div","ed-bar-m"),right=el("div","ed-bar-r");
  var badge=el("span","ed-badge","✎ Mode modification");left.appendChild(badge);
  var sel=el("select","ed-pages");sel.setAttribute("aria-label","Aller à la page");
  var here=location.pathname,found=false;
  D.pages.forEach(function(p){var o=el("option",null,p[0]);o.value=p[1];if(p[1]===here){o.selected=true;found=true}sel.appendChild(o)});
  if(!found){var o=el("option",null,"Autre page");o.value="";o.selected=true;sel.insertBefore(o,sel.firstChild)}
  sel.addEventListener("change",function(){if(sel.value)go(sel.value)});
  left.appendChild(sel);
  mid.appendChild(countEl);
  var hist=btn("Historique","ed-ghost",showHistory);hist.title="Revenir à une version précédente";
  undoBtn=btn("Tout annuler","ed-ghost",function(){confirmBox("Annuler les modifications ?","Toutes les modifications non publiées seront effacées et le site restera tel qu’il est en ligne.","Tout annuler",function(){post({do:"discard"}).then(function(r){if(r.ok)reload("Modifications annulées.")})},true)});
  pubBtn=btn("Publier","ed-primary",function(){confirmBox("Publier sur le site ?",plural(D.drafts,"modification sera visible","modifications seront visibles")+" immédiatement par vos visiteurs. Vous pourrez toujours revenir en arrière depuis l’historique.","Publier",function(){post({do:"publish"}).then(function(r){if(r.ok)reload("C’est en ligne ! Votre site est à jour.")})})});
  var quit=el("a","ed-btn ed-ghost ed-quit","Quitter");quit.href="/admin/";quit.title="Retour à l’administration";
  [hist,undoBtn,pubBtn,quit].forEach(function(b){right.appendChild(b)});
  bar.appendChild(left);bar.appendChild(mid);bar.appendChild(right);
  body.appendChild(bar);body.appendChild(toastBox);
  setCount(D.drafts);
})();
function go(url){
  var u=new URL(url,location.href);u.searchParams.set("edit","1");location.href=u.pathname+u.search+u.hash;
}

/* Liens internes : on reste en mode modification */
$$("a[href]").forEach(function(a){
  var h=a.getAttribute("href");if(!h||h.charAt(0)==="#"||/^(mailto|tel):/.test(h))return;
  var u;try{u=new URL(h,location.href)}catch(e){return}
  if(u.origin!==location.origin||/^\/(admin|uploads|assets)\//.test(u.pathname))return;
  u.searchParams.set("edit","1");a.setAttribute("href",u.pathname+u.search+u.hash);
});

/* ---------- Repérage des textes et photos modifiables ---------- */
var texts=D.texts||{},media=D.media||{},byPath={};
Object.keys(media).forEach(function(s){var m=media[s];if(m.url)byPath[path(m.url)]={slot:s,thumb:false};if(m.thumb)byPath[path(m.thumb)]={slot:s,thumb:true}});
function path(u){try{return new URL(u,location.href).pathname}catch(e){return u}}
function markImages(){
  $$("img").forEach(function(img){
    if(img.closest(".ed-bar,.ed-ov"))return;
    var m=byPath[path(img.getAttribute("src")||"")];
    if(m){img.setAttribute("data-edit-img",m.slot);img.setAttribute("data-edit-thumb",m.thumb?"1":"0");img.removeAttribute("srcset");if(media[m.slot].draft)img.classList.add("ed-is-draft")}
  });
}
markImages();
$$("[data-edit]").forEach(function(n){
  var t=texts[n.getAttribute("data-edit")];if(!t)return;
  if(t.draft)n.classList.add("ed-is-draft");
  if(t.pending)n.classList.add("ed-is-pending");
});

var tag=el("div","ed-tag");tag.setAttribute("aria-hidden","true");body.appendChild(tag);
var imgChip=el("button","ed-imgchip","📷 Changer la photo");imgChip.type="button";body.appendChild(imgChip);
var hoverImg=null;
function showTag(n,label){var r=n.getBoundingClientRect();tag.textContent=label;tag.style.left=Math.max(6,r.left)+"px";tag.style.top=Math.max(6,r.top-28)+"px";tag.classList.add("on")}
function hideTag(){tag.classList.remove("on")}
function imgAt(x,y){
  var list=doc.elementsFromPoint?doc.elementsFromPoint(x,y):[];
  for(var i=0;i<list.length;i++){var n=list[i];if(n.closest&&n.closest(".ed-bar,.ed-ov,.ed-tbar"))return null;if(n.tagName==="IMG"&&n.hasAttribute("data-edit-img"))return n}
  return null;
}
function textTarget(n){
  var t=n&&n.closest?n.closest("[data-edit]"):null;
  return t&&texts[t.getAttribute("data-edit")]?t:null;
}
function isList(t){return /^(list|pairs|faq)$/.test(t.getAttribute("data-type"))}
var raf=0,mx=0,my=0;
doc.addEventListener("mousemove",function(e){mx=e.clientX;my=e.clientY;if(!raf)raf=requestAnimationFrame(hover)},{passive:true});
function hover(){
  raf=0;if(modal||editing){hideTag();imgChip.classList.remove("on");return}
  var n=doc.elementFromPoint(mx,my);
  if(n&&n.closest&&n.closest(".ed-imgchip")){return}
  var t=textTarget(n);
  if(t&&!isList(t)){showTag(t,texts[t.getAttribute("data-edit")].label+" · cliquer pour modifier");imgChip.classList.remove("on");hoverImg=null;return}
  var img=imgAt(mx,my);
  if(img){var r=img.getBoundingClientRect(),vis=visibleRect(img,r);hoverImg=img;imgChip.style.left=(vis.left+12)+"px";imgChip.style.top=(vis.top+12)+"px";imgChip.classList.add("on");hideTag();return}
  imgChip.classList.remove("on");hoverImg=null;
  if(t){showTag(t,texts[t.getAttribute("data-edit")].label+" · cliquer pour modifier la liste");return}
  hideTag();
}
function visibleRect(img,r){
  var p=img.parentElement,pr=p?p.getBoundingClientRect():r;
  return {left:Math.max(r.left,pr.left,0),top:Math.max(r.top,pr.top,0)};
}
window.addEventListener("scroll",function(){hideTag();imgChip.classList.remove("on");if(editing)placeTbar()},{passive:true});
imgChip.addEventListener("click",function(e){e.preventDefault();e.stopPropagation();if(hoverImg)openImage(hoverImg.getAttribute("data-edit-img"))});

/* Un clic sur le site : texte, liste ou photo ? */
window.addEventListener("click",function(e){
  var n=e.target;
  if(n.closest(".ed-bar,.ed-ov,.ed-tbar,.ed-toasts,.ed-imgchip,.ed-help"))return;
  if(editing){
    if(editing.contains(n))return;
    e.preventDefault();e.stopPropagation();finishEdit(true);return;
  }
  var t=textTarget(n);
  if(t&&!isList(t)){e.preventDefault();e.stopPropagation();startEdit(t);return}
  var img=imgAt(e.clientX,e.clientY);
  if(img){e.preventDefault();e.stopPropagation();openImage(img.getAttribute("data-edit-img"));return}
  if(t){e.preventDefault();e.stopPropagation();openList(t);return}
},true);
/* Les détails (FAQ) ne s'ouvrent pas pendant l'édition des listes : on bloque les « summary » */
doc.addEventListener("keydown",function(e){if(e.key==="Escape"){if(modal)closeModal();else if(editing)finishEdit(false)}});

/* ---------- Modifier un texte sur place ---------- */
var editing=null,orig="",origVal="",tbar=null,counter=null;
function serialize(node,inline){
  var out="";
  Array.prototype.forEach.call(node.childNodes,function(c){
    if(c.nodeType===3){out+=c.nodeValue;return}
    if(c.nodeType!==1)return;
    var tn=c.nodeName,inner=serialize(c,inline);
    if(tn==="BR"){out+="\n";return}
    if(tn==="B"||tn==="STRONG"||(c.style&&(c.style.fontWeight==="bold"||+c.style.fontWeight>=600))){out+=wrap(inner,"**");return}
    if(tn==="EM"||tn==="I"||(c.style&&c.style.fontStyle==="italic")){out+=wrap(inner,"*");return}
    if(/^(P|DIV|LI|H\d)$/.test(tn)){if(out&&!/\n\n$/.test(out))out+=/\n$/.test(out)?"\n":"\n\n";out+=inner;return}
    out+=inner;
  });
  return out;
}
function wrap(s,m){var a=s.match(/^\s*/)[0],b=s.match(/\s*$/)[0],core=s.trim();return core?a+m+core+m+b:s}
function valueOf(n){
  var inline=n.getAttribute("data-render")!=="block";
  var v=serialize(n,inline).replace(/ /g," ");
  v=inline?v.replace(/\s+/g," ").trim():v.replace(/[ \t]+\n/g,"\n").replace(/\n{3,}/g,"\n\n").trim();
  return v;
}
function startEdit(n){
  if(editing)finishEdit(true);
  var slot=n.getAttribute("data-edit"),info=texts[slot];
  editing=n;orig=n.innerHTML;origVal=valueOf(n);
  n.classList.add("ed-on");n.setAttribute("contenteditable","true");n.setAttribute("spellcheck","true");
  n.focus();placeCaretEnd(n);hideTag();imgChip.classList.remove("on");
  tbar=el("div","ed-tbar");
  var lab=el("span","ed-tlabel",info.label);tbar.appendChild(lab);
  var b=btn("Gras","ed-tool ed-b",function(){doc.execCommand("bold");n.focus();upd()});b.title="Mettre en gras";b.addEventListener("mousedown",function(e){e.preventDefault()});
  var m=btn("Manuscrit","ed-tool ed-m",function(){doc.execCommand("italic");n.focus();upd()});m.title="Écriture manuscrite bordeaux (comme le nom Sol & ArtDéco)";m.addEventListener("mousedown",function(e){e.preventDefault()});
  tbar.appendChild(b);tbar.appendChild(m);
  counter=el("span","ed-counter");tbar.appendChild(counter);
  if(info.pending){var ok=btn("Le texte est bon","ed-tool ed-ok",function(){finishEdit(true,true)});ok.title="Ce texte a été proposé : confirmez-le pour qu’il soit publié";tbar.appendChild(ok)}
  if(info.custom||info.draft){var rs=btn("Texte d’origine","ed-tool",function(){resetText(slot)});rs.title="Remettre le texte d’origine";tbar.appendChild(rs)}
  tbar.appendChild(btn("Annuler","ed-tool",function(){finishEdit(false)}));
  tbar.appendChild(btn("Valider","ed-tool ed-save",function(){finishEdit(true)}));
  body.appendChild(tbar);placeTbar();upd();
  n.addEventListener("input",upd);
  n.addEventListener("keydown",keys);
  n.addEventListener("paste",paste);
}
function upd(){if(!editing||!counter)return;var info=texts[editing.getAttribute("data-edit")],l=valueOf(editing).length;counter.textContent=l+" / "+info.max;counter.classList.toggle("over",l>info.max)}
function keys(e){
  if(e.key==="Enter"&&editing.getAttribute("data-render")!=="block"){e.preventDefault();finishEdit(true)}
  else if(e.key==="Enter"&&(e.ctrlKey||e.metaKey)){e.preventDefault();finishEdit(true)}
}
function paste(e){
  e.preventDefault();var t=(e.clipboardData||window.clipboardData).getData("text/plain")||"";
  if(editing.getAttribute("data-render")!=="block")t=t.replace(/\s+/g," ");
  doc.execCommand("insertText",false,t);
}
function placeTbar(){
  if(!tbar||!editing)return;
  var r=editing.getBoundingClientRect(),h=tbar.offsetHeight||44,top=r.top-h-10;
  if(top<8)top=Math.min(r.bottom+10,window.innerHeight-h-90);
  tbar.style.top=Math.max(8,top)+"px";
  tbar.style.left=Math.max(8,Math.min(r.left,window.innerWidth-tbar.offsetWidth-8))+"px";
}
function placeCaretEnd(n){try{var r=doc.createRange();r.selectNodeContents(n);r.collapse(false);var s=window.getSelection();s.removeAllRanges();s.addRange(r)}catch(e){}}
function stopEdit(){
  var n=editing;if(!n)return null;
  n.removeAttribute("contenteditable");n.classList.remove("ed-on");
  n.removeEventListener("input",upd);n.removeEventListener("keydown",keys);n.removeEventListener("paste",paste);
  if(tbar)tbar.remove();tbar=null;editing=null;return n;
}
function finishEdit(save,force){
  var n=editing;if(!n)return;
  var slot=n.getAttribute("data-edit"),info=texts[slot],v=valueOf(n),before=orig;
  stopEdit();
  if(!save){n.innerHTML=before;return}
  if(v===origVal&&!force&&!info.pending)return;
  if(v.length>info.max){toast("Texte trop long : "+v.length+" caractères pour "+info.max+" au maximum.","err");n.innerHTML=before;return}
  n.classList.add("ed-saving");
  post({do:"text",slot:slot,value:v,type:info.type}).then(function(r){
    n.classList.remove("ed-saving");
    if(!r.ok){n.innerHTML=before;return}
    n.innerHTML=n.getAttribute("data-render")==="block"?r.block:r.html;
    n.classList.toggle("edit-empty",!!r.empty);
    info.value=r.value;info.draft=true;info.pending=false;info.custom=true;
    n.classList.add("ed-is-draft");n.classList.remove("ed-is-pending");
    toast("Texte modifié · pensez à publier quand vous avez fini.");
  });
}
function resetText(slot){
  stopEdit();
  post({do:"text_reset",slot:slot}).then(function(r){if(r.ok)reload("Texte d’origine remis (non publié).")});
}

/* ---------- Listes (FAQ, étapes, prestations, points forts) ---------- */
function parseList(type,v){
  v=(v||"").replace(/\r/g,"");
  if(type==="faq")return v.split(/\n{2,}/).map(function(b){var l=b.split("\n");return [(l.shift()||"").trim(),l.join("\n").trim()]}).filter(function(r){return r[0]||r[1]});
  var lines=v.split("\n").map(function(l){return l.trim()}).filter(Boolean);
  if(type==="pairs")return lines.map(function(l){var i=l.indexOf("|");return i<0?[l,""]:[l.slice(0,i).trim(),l.slice(i+1).trim()]});
  return lines.map(function(l){return [l]});
}
function joinList(type,rows){
  rows=rows.filter(function(r){return r.some(function(x){return x.trim()})});
  if(type==="faq")return rows.map(function(r){return r[0].replace(/\s+/g," ").trim()+"\n"+r[1].replace(/\n{2,}/g,"\n").trim()}).join("\n\n");
  if(type==="pairs")return rows.map(function(r){return r[0].replace(/[|\n]/g," ").trim()+" | "+r[1].replace(/\s+/g," ").trim()}).join("\n");
  return rows.map(function(r){return r[0].replace(/\s+/g," ").trim()}).join("\n");
}
function openList(n){
  var slot=n.getAttribute("data-edit"),info=texts[slot],type=info.type;
  var names={list:["Élément"],pairs:["Titre","Texte"],faq:["Question","Réponse"]}[type];
  var wrap=el("div","ed-list"),help=el("p","ed-help-t",{list:"Un élément par ligne. Utilisez les flèches pour changer l’ordre.",pairs:"Chaque élément a un titre et un court texte. Utilisez les flèches pour changer l’ordre.",faq:"Chaque question a sa réponse. Utilisez les flèches pour changer l’ordre."}[type]);
  wrap.appendChild(help);
  var listEl=el("ol","ed-rows");wrap.appendChild(listEl);
  function row(vals){
    var li=el("li","ed-row"),fields=el("div","ed-fields");
    names.forEach(function(nm,i){
      var lab=el("label","ed-field"),sp=el("span",null,nm);
      var long=(type!=="list"&&i===1);
      var inp=el(long?"textarea":"input");if(!long)inp.type="text";else inp.rows=type==="faq"?3:2;
      inp.value=vals[i]||"";lab.appendChild(sp);lab.appendChild(inp);fields.appendChild(lab);
    });
    var tools=el("div","ed-rtools");
    var up=btn("↑","ed-tool",function(){if(li.previousElementSibling)listEl.insertBefore(li,li.previousElementSibling)});up.title="Monter";up.setAttribute("aria-label","Monter");
    var dn=btn("↓","ed-tool",function(){if(li.nextElementSibling)listEl.insertBefore(li.nextElementSibling,li)});dn.title="Descendre";dn.setAttribute("aria-label","Descendre");
    var del=btn("Supprimer","ed-tool ed-del",function(){li.remove()});
    tools.appendChild(up);tools.appendChild(dn);tools.appendChild(del);
    li.appendChild(fields);li.appendChild(tools);listEl.appendChild(li);return li;
  }
  parseList(type,info.value).forEach(row);
  var add=btn("+ Ajouter","ed-add",function(){var li=row([]);var f=li.querySelector("input,textarea");if(f)f.focus()});
  wrap.appendChild(add);
  var save=btn("Enregistrer","ed-primary",function(){
    var rows=$$(".ed-row",listEl).map(function(li){return $$("input,textarea",li).map(function(i){return i.value})});
    var v=joinList(type,rows);
    if(v.length>info.max){toast("Liste trop longue : "+v.length+" caractères pour "+info.max+" au maximum.","err");return}
    save.disabled=true;
    post({do:"text",slot:slot,value:v,type:type}).then(function(r){save.disabled=false;if(r.ok){closeModal();reload("Liste modifiée · pensez à publier quand vous avez fini.")}});
  });
  var acts=[btn("Annuler","",closeModal),save];
  if(info.custom||info.draft)acts.unshift(btn("Liste d’origine","ed-ghost",function(){closeModal();resetText(slot)}));
  openModal(info.label,wrap,acts,true);
}

/* ---------- Photos ---------- */
function openImage(slot){
  var info=media[slot];if(!info)return;
  var wrap=el("div","ed-img"),prev=el("div","ed-prev"),im=el("img");
  im.src=info.draftUrl||info.url||"";im.alt="";prev.appendChild(im);wrap.appendChild(prev);
  var g=el("p","ed-help-t",(info.group?info.group+" · ":"")+info.label);wrap.appendChild(g);
  var tip=el("p","ed-help-t","Choisissez une photo de votre téléphone ou de votre ordinateur (JPG, PNG ou WebP). Elle est redimensionnée et recadrée automatiquement ; privilégiez une photo nette, prise à l’horizontale.");wrap.appendChild(tip);
  var file=el("input");file.type="file";file.accept="image/jpeg,image/png,image/webp";file.className="ed-file";
  var pick=el("label","ed-btn ed-primary ed-pick","📷 Choisir une nouvelle photo");pick.appendChild(file);
  var status=el("p","ed-status");wrap.appendChild(status);
  file.addEventListener("change",function(){
    var f=file.files&&file.files[0];if(!f)return;
    status.textContent="Préparation de la photo…";pick.classList.add("busy");
    shrink(f).then(function(blob){
      status.textContent="Envoi en cours…";
      return post({do:"image",slot:slot},blob);
    }).then(function(r){
      pick.classList.remove("busy");status.textContent="";
      if(!r.ok)return;
      info.draft=true;info.custom=true;info.draftUrl=r.url;
      $$('img[data-edit-img="'+slot+'"]').forEach(function(img){img.src=img.getAttribute("data-edit-thumb")==="1"?r.thumb:r.url;img.classList.add("ed-is-draft")});
      byPath[path(r.url)]={slot:slot,thumb:false};byPath[path(r.thumb)]={slot:slot,thumb:true};
      closeModal();toast("Photo remplacée · pensez à publier quand vous avez fini.");
    });
  });
  var acts=[btn("Fermer","",closeModal),pick];
  if(info.custom||info.draft)acts.unshift(btn("Photo d’origine","ed-ghost",function(){
    post({do:"image_reset",slot:slot}).then(function(r){if(r.ok){closeModal();reload("Photo d’origine remise (non publiée).")}});
  }));
  openModal("Changer la photo",wrap,acts);
}
/* Réduit les très grandes photos (téléphone) avant l'envoi : plus rapide, moins de data */
function shrink(f){
  return new Promise(function(res){
    if(!/^image\/(jpeg|png|webp)$/.test(f.type)||!window.URL||!doc.createElement("canvas").toBlob){res(f);return}
    var url=URL.createObjectURL(f),img=new Image();
    img.onload=function(){
      var max=2400,w=img.naturalWidth,h=img.naturalHeight,k=Math.min(1,max/Math.max(w,h));
      if(k===1&&f.size<3e6){URL.revokeObjectURL(url);res(f);return}
      var c=doc.createElement("canvas");c.width=Math.round(w*k);c.height=Math.round(h*k);
      c.getContext("2d").drawImage(img,0,0,c.width,c.height);URL.revokeObjectURL(url);
      c.toBlob(function(b){if(!b){res(f);return}b.name=(f.name||"photo").replace(/\.\w+$/,"")+".jpg";res(b)},"image/jpeg",.9);
    };
    img.onerror=function(){URL.revokeObjectURL(url);res(f)};
    img.src=url;
  });
}

/* ---------- Historique ---------- */
function showHistory(){
  var wrap=el("div","ed-hist");
  if(!D.history.length){wrap.appendChild(el("p","ed-text","Aucune publication pour l’instant. Chaque fois que vous publiez, une version est gardée ici."))}
  else{
    wrap.appendChild(el("p","ed-help-t","Chaque publication est gardée. « Revenir avant » remet les textes et photos tels qu’ils étaient : vous vérifiez sur le site, puis vous publiez."));
    var ul=el("ul","ed-hlist");
    D.history.forEach(function(h){
      var li=el("li","ed-hitem"),info=el("div"),d=new Date(h.date.replace(" ","T"));
      info.appendChild(el("b",null,isNaN(d)?h.date:d.toLocaleDateString("fr-FR",{day:"numeric",month:"long",year:"numeric"})+" à "+d.toLocaleTimeString("fr-FR",{hour:"2-digit",minute:"2-digit"})));
      info.appendChild(el("span",null,plural(h.count,"modification","modifications")+" : "+h.labels.slice(0,4).join(", ")+(h.labels.length>4?"…":"")));
      li.appendChild(info);
      li.appendChild(btn("Revenir avant","ed-tool",function(){
        confirmBox("Revenir à la version d’avant ?","Les textes et photos modifiés lors de cette publication vont reprendre leur version précédente, en brouillon. Vérifiez puis publiez.","Revenir avant",function(){
          post({do:"restore",id:h.id}).then(function(r){if(r.ok)reload("Ancienne version chargée : vérifiez puis cliquez sur « Publier ».")});
        });
      }));
      ul.appendChild(li);
    });
    wrap.appendChild(ul);
  }
  openModal("Historique des publications",wrap,[btn("Fermer","",closeModal)],true);
}

/* ---------- Aide au premier passage ---------- */
if(!keep.get("ed-help-ok")){
  var help=el("div","ed-help");
  help.appendChild(el("b",null,"Bienvenue dans la modification de votre site"));
  var ul=el("ul");
  ["Cliquez sur un texte pour l’écrire directement.","Cliquez sur une photo pour la changer.","Les listes (questions, étapes…) s’ouvrent dans une petite fenêtre.","Rien n’est visible par vos visiteurs avant « Publier »."].forEach(function(t){ul.appendChild(el("li",null,t))});
  help.appendChild(ul);
  help.appendChild(btn("J’ai compris","ed-primary",function(){keep.set("ed-help-ok","1");help.remove()}));
  body.appendChild(help);
}

/* Après un rechargement : on revient au même endroit et on affiche le message */
var sc=store.get("edit-scroll");if(sc!==null){store.del("edit-scroll");window.scrollTo(0,+sc||0)}
var tm=store.get("edit-toast");if(tm){store.del("edit-toast");setTimeout(function(){toast(tm)},200)}
})();
