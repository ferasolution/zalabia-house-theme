/* Zalabia House pages. Data comes from window.ZH (set in functions.php). Every block checks its own elements, so it runs on any page. */
{
const Z=window.ZH||{};
const WA=Z.wa||'',IG=Z.ig||'#';
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const wa=t=>`https://wa.me/${WA}`+(t?`?text=${encodeURIComponent(t)}`:'');
const money=n=>'$'+Number(n||0).toFixed(2).replace(/\.00$/,'');
const $=id=>document.getElementById(id);
const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
const fine=matchMedia('(pointer:fine)').matches;
const M=Z.media||'';const MV=Z.mv?'?v='+Z.mv:'';
/* menu items come from WP Admin > Menu items: a = drawing key for the pair builder, img = photo URL */
const PLATE=['syrup','choc','pista','lotus','cinn','cream'],CUP=['latte','esp','arabic','ice','karak','mint'];
const menu=(Z.menu||[]).map(i=>({...i,a:[PLATE.includes(i.a)?'plate':CUP.includes(i.a)?'cup':'',i.a]}));
const cats=[['all','Everything'],...(Z.cats||[['sweet','Zalabia and desserts'],['coffee','Coffee'],['tea','Tea']])].filter(([id])=>id==='all'||menu.some(m=>m.c===id));
const trays=Z.trays&&Z.trays.length?Z.trays:[{n:'Box of 12',pc:12,s:[1,3],p:6.99}];
const H=Z.hours&&Z.hours.length===7?Z.hours:[[12,22],[14,22],[14,22],[14,22],[14,22],[14,24],[12,24]];
const DISC=Z.discount==null?10:Z.discount;
const DAYS=['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

document.querySelectorAll('.wa-link').forEach(a=>a.href=wa());
document.querySelectorAll('.wa-order').forEach(a=>a.href=wa("Hi Zalabia House, I'd like to place an order"));
document.querySelectorAll('.ig-link').forEach(a=>a.href=IG);
if($('sigBtn'))$('sigBtn').href=wa("Hi Zalabia House, I'd like a box of classic zalabia.");

/* ZH wordmark: wrap every "Zalabia House" in visible text */
const ZH='<span class="zh">Z<span class="s">alabia</span> H<span class="s">ouse</span></span>';
{const walker=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT,{acceptNode:n=>n.nodeValue.includes('Zalabia House')&&!n.parentElement.closest('script,style,svg,title,.zh,.giant,#wpadminbar,.screen-reader-text')?NodeFilter.FILTER_ACCEPT:NodeFilter.FILTER_REJECT});
const nodes=[];while(walker.nextNode())nodes.push(walker.currentNode);
nodes.forEach(n=>{const parts=n.nodeValue.split('Zalabia House');const frag=document.createDocumentFragment();parts.forEach((p,i)=>{if(i){const t=document.createElement('template');t.innerHTML=ZH;frag.append(t.content);}frag.append(p);});n.replaceWith(frag);});}

/* logo with the same ZH treatment on its arc */


/* ---------- loader ---------- */
if($('loader')){const L=$('loader'),fill=$('lfill'),bar=$('lbar'),pct=$('lpct'),word=$('lword');
let seen=false;try{seen=sessionStorage.getItem('zh-seen')==='1';sessionStorage.setItem('zh-seen','1');}catch(e){}
const letters=[['Z',1],['A',0],['L',0],['A',0],['B',0],['I',0],['A',0],[' ',2],['H',1],['O',0],['U',0],['S',0],['E',0]];
word.innerHTML=letters.map(([c,big],i)=>c===' '?'<span class="sp"></span>':`<span class="ch" style="animation-delay:${.15+i*.05}s;font-size:${big?'1em':'.68em'};align-self:flex-end">${c}</span>`).join('');
const minT=reduce?200:(seen?900:2300);const t0=performance.now();let loaded=document.readyState!=='loading',p=0;
addEventListener('DOMContentLoaded',()=>loaded=true);
const finish=()=>{L.classList.add('done');setTimeout(()=>{L.classList.add('out');document.body.classList.remove('loading');document.body.classList.add('ready');},reduce?0:350);setTimeout(()=>L.remove(),reduce?50:1500);};
const tick=now=>{const el=now-t0;const k=Math.min(1,el/minT);p=Math.min(loaded?100:92,(1-Math.pow(1-k,3))*100);
const v=Math.round(p);pct.textContent=v+'%';bar.style.width=v+'%';fill.setAttribute('transform',`translate(0 ${200-v*1.12})`);
if(v>=100){finish();return;}requestAnimationFrame(tick);};
requestAnimationFrame(tick);
setTimeout(()=>{if(document.getElementById('loader')&&!L.classList.contains('done')){loaded=true;}},6000);}

/* ---------- open status ---------- */
{/* use the shop's own time zone, not the visitor's */
const tzNow=tz=>{try{const p={};new Intl.DateTimeFormat('en-US',{timeZone:tz,weekday:'short',hour:'numeric',minute:'numeric',hourCycle:'h23'}).formatToParts(new Date()).forEach(x=>p[x.type]=x.value);return{d:['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].indexOf(p.weekday),h:(+p.hour%24)+(+p.minute)/60};}catch(e){return null;}};
const local=new Date(),t=tzNow(Z.tz||'America/New_York')||{d:local.getDay(),h:local.getHours()+local.getMinutes()/60};const d=t.d,h=t.h;const fmt=x=>{x=x%24;return x===0?'12 am':x===12?'12 pm':x>12?(x-12)+' pm':x+' am';};
const [o,c]=H[d];const open=h>=o&&h<c;const yo=H[(d+6)%7];const lateOpen=yo[1]>24&&h<yo[1]-24;
const isOpen=open||lateOpen;
const next=h<o?`Opens today at ${fmt(o)}`:`Opens ${DAYS[(d+1)%7]} at ${fmt(H[(d+1)%7][0])}`;
const ns=$('navStatus');ns.querySelector('span').textContent=isOpen?`Open until ${fmt(c)}`:'Closed now';if(!isOpen)ns.classList.add('closed');
if($('openBig')){$('openBig').textContent=isOpen?'Open now':'Closed now';$('openBig').className='big '+(isOpen?'on':'off');}
if($('openSub'))$('openSub').textContent=isOpen?`Serving until ${fmt(c)} today`:next;
if($('hours'))$('hours').innerHTML=[1,2,3,4,5,6,0].map(i=>`<tr class="${i===d?'today':''}"><td>${DAYS[i]}${i===d?' (today)':''}</td><td>${fmt(H[i][0])} to ${fmt(H[i][1])}</td></tr>`).join('');}



/* hero bar status mirrors the nav */
if($('hbOpen')){const ns=$('navStatus');$('hbOpen').textContent=ns.querySelector('span').textContent;if(ns.classList.contains('closed'))$('hbDot').classList.add('off');}

/* film: play once the loader is gone */
if($('film')){const v=$('film');/* the film loads only after the loader, so it never competes with the first paint */
const pick=()=>{const sm=v.dataset.srcSmall;return sm&&matchMedia('(max-width: 760px)').matches?sm:v.dataset.src;};
const go=()=>{if(reduce)return;if(!v.getAttribute('src')){v.src=pick();}const p=v.play();if(p&&p.catch)p.catch(()=>{});};
const obs=new MutationObserver(()=>{if(document.body.classList.contains('ready')){go();obs.disconnect();}});obs.observe(document.body,{attributes:true,attributeFilter:['class']});
v.addEventListener('playing',()=>{v.previousElementSibling.style.opacity=0;});}

/* ---------- illustrations ---------- */
const PILE=[[112,138],[146,142],[180,140],[212,138],[130,112],[163,110],[196,114],[147,86],[178,88]];
const TOP={syrup:([x,y])=>`<path d="M${x-12} ${y-12}q12 -6 24 0" stroke="#ffd060" stroke-width="4" fill="none" stroke-linecap="round"/>`,
choc:([x,y])=>`<path d="M${x-18} ${y-6}q18 -14 36 0q-6 8 -18 6q-12 2 -18 -6z" fill="#4a2410"/>`,
pista:([x,y])=>[0,1,2,3].map(k=>`<rect x="${x-12+k*7}" y="${y-14+(k%2)*5}" width="6" height="4" rx="2" fill="${k%2?'#6f9e34':'#a8cf62'}"/>`).join(''),
lotus:([x,y])=>`<path d="M${x-17} ${y-7}q17 -12 34 0q-6 7 -17 5q-11 2 -17 -5z" fill="#c47a2c"/><rect x="${x-4}" y="${y-16}" width="9" height="6" rx="1" fill="#e9b46a"/>`,
cinn:([x,y])=>[0,1,2,3,4,5].map(k=>`<circle cx="${x-12+k*5}" cy="${y-10+(k%3)*6}" r="1.8" fill="#7a3a10"/>`).join(''),
cream:([x,y])=>`<path d="M${x-16} ${y-6}q16 -14 32 0q-8 6 -16 4q-8 2 -16 -4z" fill="#fffaf0"/><circle cx="${x+4}" cy="${y-12}" r="3" fill="#d8455f"/>`};
const beansBg=(a,b)=>`<use href="#bean" x="${a[0]}" y="${a[1]}" width="28" height="38" opacity=".5" transform="rotate(30 ${a[0]+14} ${a[1]+19})"/><use href="#bean" x="${b[0]}" y="${b[1]}" width="26" height="36" opacity=".5" transform="rotate(-40 ${b[0]+13} ${b[1]+18})"/>`;
const plate=(top,bg)=>(bg?`<rect width="320" height="200" fill="${bg}"/>`+beansBg([14,12],[270,140]):'')+`<ellipse cx="160" cy="166" rx="118" ry="22" fill="#2e160b" opacity=".13"/><ellipse cx="160" cy="156" rx="116" ry="26" fill="#fff" stroke="#eedfd2" stroke-width="1.5"/><ellipse cx="160" cy="152" rx="98" ry="19" fill="#f4ede4"/>`+PILE.map(pt=>`<circle cx="${pt[0]}" cy="${pt[1]}" r="21" fill="url(#ball)"/><ellipse cx="${pt[0]-7}" cy="${pt[1]-8}" rx="6" ry="3.5" fill="#fff6d8" opacity=".75"/>${TOP[top](pt)}`).join('');
const DR={esp:'url(#coffee)',latte:'#c99467',karak:'#c8915c',mint:'#c9a24a',ice:'#a8683a',arabic:'#b98a3a'};
const cup=(type,bg)=>{const f=DR[type];let s=bg?`<rect width="320" height="200" fill="${bg}"/>`+beansBg([22,130],[268,18]):'';
if(type==='ice'||type==='mint'){s+=`<ellipse cx="160" cy="180" rx="54" ry="9" fill="#2e160b" opacity=".16"/><path d="M118 40h84l-10 136h-64z" fill="#fff" stroke="#eedfd2" stroke-width="1.5"/><path d="M122 66h76l-8 106h-60z" fill="${f}"/>`+(type==='ice'?`<path d="M122 66h76l-2 22h-72z" fill="#f2e2cc"/><rect x="138" y="96" width="18" height="18" rx="3" fill="#fff" opacity=".55"/><rect x="162" y="116" width="18" height="18" rx="3" fill="#fff" opacity=".55"/>`:`<path d="M150 60c6-14 20-16 26-8-10 2-16 6-26 8z" fill="#4f9a3a"/><path d="M166 58c10-8 22-4 22 4-8 0-14-2-22-4z" fill="#6fbf52"/>`)+`<ellipse cx="160" cy="40" rx="42" ry="7" fill="#fff" stroke="#eedfd2" stroke-width="1.5"/>`;}
else if(type==='arabic'){s+=`<ellipse cx="160" cy="172" rx="60" ry="10" fill="#2e160b" opacity=".16"/><path d="M110 112h44l-5 56h-34z" fill="#fff" stroke="#eedfd2" stroke-width="1.5"/><path d="M113 117h38" stroke="${f}" stroke-width="8"/><path d="M196 60c22 0 30 20 28 44l-8 44h-24l-6-44c-2-24 0-44 10-44z" fill="#c8a24a"/><path d="M192 60l-14-10" stroke="#c8a24a" stroke-width="8" stroke-linecap="round"/><circle cx="206" cy="54" r="6" fill="#c8a24a"/>`;}
else{s+=`<ellipse cx="160" cy="172" rx="90" ry="16" fill="#2e160b" opacity=".14"/><ellipse cx="160" cy="164" rx="88" ry="16" fill="#fff" stroke="#eedfd2" stroke-width="1.5"/><path d="M208 96c26-6 34 22 14 36-8 6-18 8-26 8" fill="none" stroke="url(#cupG)" stroke-width="10" stroke-linecap="round"/><path d="M102 88h116c0 44-18 70-58 72-40-2-58-28-58-72z" fill="url(#cupG)"/><ellipse cx="160" cy="88" rx="58" ry="10" fill="#5a2a10"/><ellipse cx="160" cy="89" rx="52" ry="7" fill="${f}"/>`+(type==='latte'?`<path d="M148 89c4-6 20-6 24 0-4 4-20 4-24 0z" fill="#fff" opacity=".85"/>`:'')+`<g class="steam" stroke="#a85326" stroke-width="4" fill="none" stroke-linecap="round" opacity=".5"><path d="M146 70c-8-10 8-14 0-26"/><path d="M172 70c-8-10 8-14 0-26"/></g>`;}
return s;};
const art=a=>`<svg viewBox="0 0 320 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true">${a[0]==='plate'?plate(a[1],a[2]):cup(a[1],a[2])}</svg>`;





/* marquee */
if($('row1')){const bean='<svg viewBox="-30 -40 60 80" aria-hidden="true"><use href="#bean" x="-30" y="-40" width="60" height="80"/></svg>';
const r1=['Fresh zalabia','Kunafa','Baklava','Dubai strawberry cup','Party trays','Karak chai'].map(t=>`<span>${t}${bean}</span>`).join('');
const r2=['No regrets','Just dessert','Fried to order','Made for sharing'].map(t=>`<span>${t}${bean}</span>`).join('');
$('row1').innerHTML=r1+r1;$('row2').innerHTML=r2+r2+r2;}

/* menu list with floating photo preview */
if($('mlist')){const list=$('mlist'),tabs=$('mtabs'),fl=$('floatimg'),fs=$('floatsrc');let cur='all';
const render=()=>{list.innerHTML=menu.filter(i=>cur==='all'||i.c===cur).map((i,k)=>`<${i.url?'a':'article'} class="mrow"${i.url?` href="${esc(i.url)}"`:''} data-img="${esc(i.img)}" style="animation-delay:${k*.04}s"><div class="th"><img src="${esc(i.img)}" alt="" loading="lazy"></div><div><h3>${esc(i.n)}${i.t?`<span class="tag">${esc(i.t)}</span>`:''}</h3><p>${esc(i.d)}</p></div><span class="price">${i.pf?'<small>from</small> ':''}${money(i.p)}</span></${i.url?'a':'article'}>`).join('');
tabs.innerHTML=cats.map(([id,l])=>`<button type="button" class="chip" data-c="${id}" aria-pressed="${cur===id}">${l}<small>${id==='all'?menu.length:menu.filter(m=>m.c===id).length}</small></button>`).join('');};
tabs.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;cur=b.dataset.c;render();});render();
if(fine&&!reduce){let fx=0,fy=0,tx=0,ty=0,raf=0;const loop=()=>{fx+=(tx-fx)*.15;fy+=(ty-fy)*.15;fl.style.left=fx+'px';fl.style.top=fy+'px';raf=requestAnimationFrame(loop);};
list.addEventListener('pointerover',e=>{const r=e.target.closest('.mrow');if(!r)return;const src=r.dataset.img;if(fs.getAttribute('src')!==src)fs.src=src;fl.classList.add('on');if(!raf){fx=tx;fy=ty;loop();}});
list.addEventListener('pointermove',e=>{tx=e.clientX+170;ty=e.clientY;});
list.addEventListener('pointerleave',()=>{fl.classList.remove('on');cancelAnimationFrame(raf);raf=0;});}}

/* process: pinned stage that changes with the step in view */
if($('pstage')){const st=$('pstage');
const balls=(cx,cy,n,r)=>Array.from({length:n},(_,i)=>{const a=i/n*6.283;return `<circle cx="${cx+Math.cos(a)*r*1.6*(i%2?1:.6)}" cy="${cy+Math.sin(a)*r*.7}" r="${r}" fill="url(#ball)"/>`;}).join('');
const scenes=[
`<g class="st"><use href="#bean" x="150" y="120" width="70" height="94" transform="rotate(-20 185 167)"/><use href="#bean" x="280" y="150" width="60" height="80" transform="rotate(30 310 190)"/><circle cx="250" cy="300" r="90" fill="url(#ball)"/><ellipse cx="220" cy="265" rx="26" ry="14" fill="#fff6d8" opacity=".7"/><use href="#bean" x="190" y="360" width="50" height="66" transform="rotate(70 215 393)"/></g>`,
`<g class="st"><ellipse cx="250" cy="380" rx="170" ry="34" fill="#000" opacity=".25"/><path d="M90 250h320l-30 130H120z" fill="#c9ccd1"/><path d="M90 250h320" stroke="#e6e8eb" stroke-width="10" stroke-linecap="round"/><ellipse cx="250" cy="270" rx="150" ry="40" fill="#f4e9d6"/>${[[190,262],[240,276],[300,266],[270,252],[215,282]].map(([x,y])=>`<path d="M${x-22} ${y}q22-30 44 0q-4 18-22 18t-22-18z" fill="#fbf3e4" stroke="#e7d6b8"/>`).join('')}<g fill="#fff" opacity=".6">${[210,250,290].map((x,i)=>`<circle cx="${x}" cy="${250-i*6}" r="4"/>`).join('')}</g></g>`,
`<g class="st"><path d="M80 260h340l-26 120H106z" fill="#3a3d42"/><ellipse cx="250" cy="260" rx="170" ry="40" fill="#5a5f66"/><ellipse cx="250" cy="262" rx="150" ry="32" fill="#e8a33a"/>${balls(250,262,7,24)}<g fill="#fff3c4" opacity=".7">${Array.from({length:12},(_,i)=>`<circle cx="${130+i*21}" cy="${250+(i%3)*8}" r="${3+i%3}"/>`).join('')}</g><path d="M420 240l50-40" stroke="#5a5f66" stroke-width="12" stroke-linecap="round"/></g>`,
`<g class="st"><ellipse cx="250" cy="390" rx="160" ry="30" fill="#000" opacity=".25"/><path d="M100 280h300l-24 100H124z" fill="#f4ede4"/><ellipse cx="250" cy="280" rx="150" ry="36" fill="#fff"/><ellipse cx="250" cy="284" rx="130" ry="26" fill="#ffc94a"/>${balls(250,276,6,26)}<path d="M330 120q30 40 0 80" stroke="#ffc94a" stroke-width="14" fill="none" stroke-linecap="round"/><path d="M300 110h70l-10-40h-50z" fill="#c8a24a"/></g>`,
`<g class="st"><ellipse cx="250" cy="400" rx="190" ry="30" fill="#000" opacity=".25"/><ellipse cx="250" cy="370" rx="180" ry="40" fill="#fff"/><ellipse cx="250" cy="364" rx="150" ry="28" fill="#f4ede4"/>${[[190,340],[240,346],[290,342],[330,338],[210,312],[260,310],[305,314],[235,286],[280,288],[258,262]].map(([x,y])=>`<circle cx="${x}" cy="${y}" r="26" fill="url(#ball)"/><path d="M${x-22} ${y-6}q22-16 44 0q-8 9-22 7q-14 2-22-7z" fill="#4a2410"/>`).join('')}<g fill="#a8cf62">${[200,250,300,230,280].map((x,i)=>`<rect x="${x}" y="${300-i*10}" width="8" height="5" rx="2"/>`).join('')}</g></g>`];
st.innerHTML=scenes.join('');const gs=[...st.querySelectorAll('.st')];gs[0].classList.add('on');
const steps=[...document.querySelectorAll('.step')];
const ioS=new IntersectionObserver(es=>{es.forEach(e=>{if(e.isIntersecting){const i=+e.target.dataset.i;steps.forEach(s=>s.classList.toggle('on',s===e.target));gs.forEach((g,k)=>g.classList.toggle('on',k===i));$('pcount').textContent=i===0?'Our process':`Step ${i} of 4`;}});},{rootMargin:'-45% 0px -45% 0px'});
steps.forEach(s=>ioS.observe(s));}



/* sideways gallery: vertical scroll drives the track */
if($('hsTrack')){const sec=$('gallery'),track=$('hsTrack'),count=$('hsCount');
const cards=(Z.gallery&&Z.gallery.length)?Z.gallery:[['latte-top','Spanish latte','Our best seller',1],['zalabia-bowl','Zalabia in syrup','Fresh from the fryer']];
track.innerHTML=cards.map(([img,b,s,w])=>{const v=img.startsWith('v:'),n=img.replace('v:','');const media=v?`<span class="live">Video</span><video class="lv" muted loop playsinline preload="none" poster="${M}${n}-poster.webp${MV}" data-src="${M}${n}.mp4${MV}" aria-label="${b}"></video>`:`<img src="${M}${n}.webp${MV}" alt="${b}" loading="lazy">`;return `<figure class="hs-card${w?' wide':''}" style="margin:0"><div class="ph">${media}</div><figcaption><b>${b}</b><br><span>${s}</span></figcaption></figure>`;}).join('');
let dist=0;const size=()=>{dist=Math.max(0,track.scrollWidth-innerWidth);sec.style.height=(innerHeight+dist)+'px';};
const roH=new ResizeObserver(size);roH.observe(track);size();
const upd=()=>{const r=sec.getBoundingClientRect();const p=Math.min(1,Math.max(0,-r.top/(dist||1)));track.style.transform=`translateX(${-p*dist}px)`;count.textContent=`${Math.min(cards.length,1+Math.round(p*(cards.length-1)))} / ${cards.length}`;};
addEventListener('scroll',()=>requestAnimationFrame(upd),{passive:true});addEventListener('resize',()=>{size();upd();});upd();}

/* pair builder */
if($('pairArt')){const S=menu.filter(m=>m.a[0]==='plate'),D=menu.filter(m=>m.a[0]==='cup');if(!S.length||!D.length){const ps=$('pair');if(ps)ps.style.display='none';}else{let s=S[0],d=D[Math.min(1,D.length-1)],last={};
const draw=()=>{const full=s.p+d.p,deal=Math.round(full*(100-DISC))/100;
$('pairArt').innerHTML=`<g class="${last.s!==s.id?'swap':''}"><g transform="translate(10 20)">${plate(s.a[1])}</g></g><g class="${last.d!==d.id?'swap':''}"><g transform="translate(300 20)">${cup(d.a[1])}</g></g>`;
last={s:s.id,d:d.id};
$('pairName').textContent=`${s.n} + ${d.n}`;$('pairWas').textContent=money(full);$('pairNow').textContent=money(deal);
$('pairBtn').href=wa(`Hi Zalabia House, I'd like the pair: ${s.n} with ${d.n} (${money(deal)}).`);
$('pickS').innerHTML=S.map(x=>`<button type="button" class="chip" data-id="${x.id}" aria-pressed="${x===s}">${esc(x.n.replace(/ zalabia$/i,''))}</button>`).join('');
$('pickD').innerHTML=D.map(x=>`<button type="button" class="chip" data-id="${x.id}" aria-pressed="${x===d}">${esc(x.n)}</button>`).join('');};
$('pickS').addEventListener('click',e=>{const b=e.target.closest('button');if(b){s=S.find(x=>x.id===b.dataset.id);draw();}});
$('pickD').addEventListener('click',e=>{const b=e.target.closest('button');if(b){d=D.find(x=>x.id===b.dataset.id);draw();}});draw();}}

/* party tray calculator + WhatsApp form */
if($('guests')){const g=$('guests'),sel=$('f-size');let chosen='';
sel.innerHTML=trays.map(t=>`<option>${esc(t.n)}</option>`).join('');
const pick=n=>trays.find(t=>n<=t.s[1])||trays[trays.length-1];
const tray=pc=>{const n=Math.min(26,Math.max(5,Math.round(pc/6)));let out='',row=0,left=n,k=0;while(left>0){const inRow=Math.min(left,Math.max(1,9-row*2));for(let i=0;i<inRow;i++){const x=200-(inRow-1)*15+i*30,y=116-row*22;out+=`<g class="tb" style="animation-delay:${k++*.02}s"><circle cx="${x}" cy="${y}" r="16" fill="url(#ball)"/><ellipse cx="${x-5}" cy="${y-6}" rx="5" ry="3" fill="#fff6d8" opacity=".7"/></g>`;}left-=inRow;row++;}
return `<ellipse cx="200" cy="146" rx="180" ry="20" fill="#2e160b" opacity=".1"/><ellipse cx="200" cy="136" rx="176" ry="28" fill="#fff" stroke="#eedfd2" stroke-width="2"/>`+out;};
let lastPc=0;
const upd=()=>{const n=+g.value,r=pick(n);$('gOut').textContent=n;const t=trays.find(x=>x.n===chosen)||r;
$('recName').textContent=t.n;$('recInfo').textContent=t.pc?`About ${t.pc} pieces, serves ${t.s[0]} to ${t.s[1]}`:`Serves ${t.s[0]} to ${t.s[1]} people`;$('recPrice').textContent=money(t.p);
const tpc=t.pc||t.s[1]*5;if(tpc!==lastPc){$('trayArt').innerHTML=tray(tpc);lastPc=tpc;}
sel.value=t.n;
$('tsizes').innerHTML=trays.map(x=>`<button type="button" class="chip" data-n="${esc(x.n)}" aria-pressed="${x===t}">${esc(x.n)}<small>${money(x.p)}</small></button>`).join('');};
g.addEventListener('input',()=>{chosen='';upd();});
$('tsizes').addEventListener('click',e=>{const b=e.target.closest('button');if(b){chosen=b.dataset.n;upd();}});
sel.addEventListener('change',()=>{chosen=sel.value;upd();});upd();
const f=$('orderForm'),msg=$('msg');
f.addEventListener('submit',e=>{e.preventDefault();const v=k=>f.elements[k].value.trim();msg.className='msg show';
if(!v('name')){msg.classList.add('err');msg.textContent='Add your name so we know who the order is for.';f.elements.name.focus();return;}
const text=`Hi Zalabia House, this is ${v('name')}. I'd like to order: ${v('size')} for about ${g.value} people`+(v('date')?`, on ${v('date')}`:'')+(v('time')?` at ${v('time')}`:'')+(v('notes')?`. Notes: ${v('notes')}`:'')+'.';
const url=wa(text);msg.textContent='Your order is ready. ';const a=document.createElement('a');a.href=url;a.target='_blank';a.rel='noopener';a.textContent='Open WhatsApp to send it';msg.append(a);
try{window.open(url,'_blank','noopener');}catch(err){}});}



/* lazy videos: load and play only while on screen */
{const ioV=new IntersectionObserver(es=>es.forEach(e=>{const v=e.target;if(e.isIntersecting){if(!v.src&&v.dataset.src)v.src=v.dataset.src;if(!reduce){const p=v.play();if(p&&p.catch)p.catch(()=>{});}}else v.pause();}),{rootMargin:'200px'});
document.querySelectorAll('video.lv').forEach(v=>ioV.observe(v));}

/* instagram grid */
if($('gal'))$('gal').innerHTML=((Z.grid&&Z.grid.length)?Z.grid:['zalabia-bowl','latte-flowers','mint-pour','karak','zalabia-caramel','latte-top']).map(i=>`<a href="${IG}" target="_blank" rel="noopener" aria-label="Open Zalabia House on Instagram"><img src="${M}${i}.webp${MV}" alt="" loading="lazy"><svg class="igi"><use href="#ig"/></svg></a>`).join('');

/* reveal photos once, parallax, progress, nav */
{const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}}),{rootMargin:'0px 0px -12% 0px'});
document.querySelectorAll('.rv').forEach(el=>io.observe(el));
const pars=[...document.querySelectorAll('.par')];const prog=$('prog'),top=$('top');let tick=false;
const onS=()=>{const y=scrollY,max=document.documentElement.scrollHeight-innerHeight;prog.style.transform=`scaleX(${max>0?y/max:0})`;top.classList.toggle('min',y>40);
if(!reduce)pars.forEach(el=>{const r=el.getBoundingClientRect();const c=r.top+r.height/2-innerHeight/2;el.style.transform=`translateY(${c*(+el.dataset.speed)}px)`;});tick=false;};
addEventListener('scroll',()=>{if(!tick){tick=true;requestAnimationFrame(onS);}},{passive:true});onS();}

/* cursor + magnetic buttons */
if(fine&&!reduce){const c=$('cur'),d=$('curDot');let x=innerWidth/2,y=innerHeight/2,cx=x,cy=y;
addEventListener('pointermove',e=>{x=e.clientX;y=e.clientY;d.style.transform=`translate(${x}px,${y}px)`;const t=e.target.closest('a,button,.item,input,select,textarea,#gl');c.classList.toggle('big',!!t);});
const loop=()=>{cx+=(x-cx)*.18;cy+=(y-cy)*.18;c.style.transform=`translate(${cx}px,${cy}px)`;requestAnimationFrame(loop);};loop();
document.querySelectorAll('.mag').forEach(b=>{b.addEventListener('pointermove',e=>{const r=b.getBoundingClientRect();b.style.transform=`translate(${(e.clientX-r.left-r.width/2)*.18}px,${(e.clientY-r.top-r.height/2)*.28}px)`;});b.addEventListener('pointerleave',()=>{b.style.transform='';});});}


if(fine&&!reduce){const c=$('cur');document.addEventListener('pointerover',e=>{c.classList.toggle('view',!!e.target.closest('.hs-card,.grid6 a,.mrow'));});}

/* ---------- WebGL: 3D coffee beans ---------- */
if($('gl')){
const cv=$('gl');const hero=cv.parentElement;
let gl=null;try{gl=cv.getContext('webgl',{alpha:true,antialias:true,premultipliedAlpha:false});}catch(e){}
/* devices without a graphics chip draw WebGL on the CPU and stutter: they get the light SVG beans */
if(gl){try{const di=gl.getExtension('WEBGL_debug_renderer_info');const rn=di?String(gl.getParameter(di.UNMASKED_RENDERER_WEBGL)):'';if(/swiftshader|llvmpipe|softpipe|software|basic render/i.test(rn))gl=null;}catch(e){}}
const fallback=()=>{document.documentElement.classList.add('nogl');cv.style.display='none';
const fb=$('fallback');const sp=[[4,10],[40,6],[62,4],[92,8],[86,26],[96,46]];
fb.setAttribute('viewBox','0 0 100 100');fb.setAttribute('preserveAspectRatio','none');
fb.innerHTML='';hero.querySelectorAll('.fb').forEach(n=>n.remove());
sp.forEach(([x,y],i)=>{const s=document.createElementNS('http://www.w3.org/2000/svg','svg');s.setAttribute('class','fb');s.setAttribute('viewBox','-30 -40 60 80');s.style.cssText=`position:absolute;left:${x}%;top:${y}%;width:44px;height:58px;transform:rotate(${i*55}deg);z-index:0`;s.innerHTML='<use href="#bean" x="-30" y="-40" width="60" height="80"/>';hero.appendChild(s);});};
if(!gl){fallback();}else{
const VS=`attribute vec3 p;attribute vec3 n;attribute float g;uniform mat4 M,VP;varying vec3 vn,vw;varying float vg;
void main(){vec4 w=M*vec4(p,1.);vw=w.xyz;vn=(M*vec4(n,0.)).xyz;vg=g;gl_Position=VP*w;}`;
const FS=`precision mediump float;varying vec3 vn,vw;varying float vg;uniform vec3 C,cam,bg;uniform float A;
void main(){vec3 N=normalize(vn);vec3 V=normalize(cam-vw);if(dot(N,V)<0.)N=-N;vec3 L=normalize(vec3(-.5,.8,.7));
float d=max(dot(N,L),0.);float h=pow(max(dot(N,normalize(L+V)),0.),36.);float rim=pow(1.-max(dot(N,V),0.),2.5);
vec3 base=C*(1.-vg*.85);
vec3 col=base*(.30+.9*d)+vec3(1.,.86,.7)*h*.5*(1.-vg)+vec3(.98,.72,.48)*rim*.22;
float fog=smoothstep(13.,23.,length(cam-vw))*.9;
gl_FragColor=vec4(mix(col,bg,fog),A);}`;
const sh=(t,s)=>{const o=gl.createShader(t);gl.shaderSource(o,s);gl.compileShader(o);if(!gl.getShaderParameter(o,gl.COMPILE_STATUS))throw gl.getShaderInfoLog(o);return o;};
let prog;try{prog=gl.createProgram();gl.attachShader(prog,sh(gl.VERTEX_SHADER,VS));gl.attachShader(prog,sh(gl.FRAGMENT_SHADER,FS));gl.linkProgram(prog);if(!gl.getProgramParameter(prog,gl.LINK_STATUS))throw 'link';}catch(e){gl=null;fallback();}
if(gl){
gl.useProgram(prog);
/* procedural bean: flattened ellipsoid with an S-shaped crease on the flat side */
const P=(u,v)=>{const su=Math.sin(u),cu=Math.cos(u),sv=Math.sin(v),cvv=Math.cos(v);
let x=.78*sv*cu,y=.62*sv*su,z=1.12*cvv;const flat=y<0;if(flat)y*=.5;
const cx=.13*Math.sin(z*2.4);const gg=flat?Math.exp(-(((x-cx)/.1)**2))*Math.pow(sv,1.5):0;y+=gg*.2;return[x,y,z,gg];};
const U=56,Vn=36,pos=[],nor=[],gro=[],idx=[];
for(let j=0;j<=Vn;j++){const v=.002+(Math.PI-.004)*j/Vn;for(let i=0;i<=U;i++){const u=2*Math.PI*i/U;const a=P(u,v),e=.002;
const du=P(u+e,v),dv=P(u,v+e);const tu=[du[0]-a[0],du[1]-a[1],du[2]-a[2]],tv=[dv[0]-a[0],dv[1]-a[1],dv[2]-a[2]];
let nx=tu[1]*tv[2]-tu[2]*tv[1],ny=tu[2]*tv[0]-tu[0]*tv[2],nz=tu[0]*tv[1]-tu[1]*tv[0];const l=Math.hypot(nx,ny,nz)||1;
pos.push(a[0],a[1],a[2]);nor.push(-nx/l,-ny/l,-nz/l);gro.push(a[3]);}}
for(let j=0;j<Vn;j++)for(let i=0;i<U;i++){const a=j*(U+1)+i,b=a+U+1;idx.push(a,b,a+1,b,b+1,a+1);}
const buf=(data,loc,size)=>{const b=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,b);gl.bufferData(gl.ARRAY_BUFFER,new Float32Array(data),gl.STATIC_DRAW);const L=gl.getAttribLocation(prog,loc);gl.enableVertexAttribArray(L);gl.vertexAttribPointer(L,size,gl.FLOAT,false,0,0);};
buf(pos,'p',3);buf(nor,'n',3);buf(gro,'g',1);
const ib=gl.createBuffer();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,ib);gl.bufferData(gl.ELEMENT_ARRAY_BUFFER,new Uint16Array(idx),gl.STATIC_DRAW);
const uM=gl.getUniformLocation(prog,'M'),uVP=gl.getUniformLocation(prog,'VP'),uC=gl.getUniformLocation(prog,'C'),uCam=gl.getUniformLocation(prog,'cam'),uBg=gl.getUniformLocation(prog,'bg'),uA=gl.getUniformLocation(prog,'A');
gl.uniform3f(uBg,.13,.07,.04);gl.enable(gl.DEPTH_TEST);gl.enable(gl.BLEND);gl.blendFunc(gl.SRC_ALPHA,gl.ONE_MINUS_SRC_ALPHA);

/* tiny matrix helpers (column-major) */
const mul=(a,b)=>{const r=new Float32Array(16);for(let c=0;c<4;c++)for(let w=0;w<4;w++){let s=0;for(let k=0;k<4;k++)s+=a[k*4+w]*b[c*4+k];r[c*4+w]=s;}return r;};
const persp=(f,asp,n,fa)=>{const t=1/Math.tan(f/2);return new Float32Array([t/asp,0,0,0,0,t,0,0,0,0,(fa+n)/(n-fa),-1,0,0,2*fa*n/(n-fa),0]);};
const look=(e,c)=>{let z=[e[0]-c[0],e[1]-c[1],e[2]-c[2]];let l=Math.hypot(...z);z=z.map(v=>v/l);let x=[z[2],0,-z[0]];l=Math.hypot(...x);x=x.map(v=>v/l);const y=[z[1]*x[2]-z[2]*x[1],z[2]*x[0]-z[0]*x[2],z[0]*x[1]-z[1]*x[0]];
return new Float32Array([x[0],y[0],z[0],0,x[1],y[1],z[1],0,x[2],y[2],z[2],0,-(x[0]*e[0]+x[1]*e[1]+x[2]*e[2]),-(y[0]*e[0]+y[1]*e[1]+y[2]*e[2]),-(z[0]*e[0]+z[1]*e[1]+z[2]*e[2]),1]);};
const model=(tx,ty,tz,ax,ay,az,s)=>{const ca=Math.cos(ax),sa=Math.sin(ax),cb=Math.cos(ay),sb=Math.sin(ay),cc=Math.cos(az),sc=Math.sin(az);
const m00=cb*cc,m01=cb*sc,m02=-sb,m10=sa*sb*cc-ca*sc,m11=sa*sb*sc+ca*cc,m12=sa*cb,m20=ca*sb*cc+sa*sc,m21=ca*sb*sc-sa*cc,m22=ca*cb;
return new Float32Array([m00*s,m01*s,m02*s,0,m10*s,m11*s,m12*s,0,m20*s,m21*s,m22*s,0,tx,ty,tz,1]);};

/* beans */
let seed=7;const rnd=()=>(seed=seed*16807%2147483647)/2147483647;
const small=innerWidth<700;const COUNT=small?14:24;const CAM=14,FOV=35*Math.PI/180;
const tints=[[.42,.2,.09],[.36,.17,.07],[.48,.24,.11],[.3,.14,.06]];
const beans=Array.from({length:COUNT},(_,i)=>{const side=rnd();const fx=small?(rnd()<.5?rnd()*.12:.88+rnd()*.12):(side<.72?.47+rnd()*.55:rnd()*.47);
const far=small||fx<.47;return{fx,fy:rnd(),z:far?-9+rnd()*3:-4.5+rnd()*5.5,s:small?.42+rnd()*.2:.3+rnd()*.2,ax:rnd()*6.3,ay:rnd()*6.3,az:rnd()*6.3,
sx:(rnd()-.5)*.9,sy:(rnd()-.5)*.9,sz:(rnd()-.5)*.6,vy:.08+rnd()*.14,ph:rnd()*6.3,ox:0,oy:0,vx:0,vvy:0,spin:0,c:tints[i%4]};});

let W=1,H=1,dpr=1,hw=1,hh=1;
const resize=()=>{dpr=Math.min(devicePixelRatio||1,2);W=cv.clientWidth;H=cv.clientHeight;cv.width=Math.round(W*dpr);cv.height=Math.round(H*dpr);gl.viewport(0,0,cv.width,cv.height);hh=Math.tan(FOV/2)*CAM;hw=hh*W/H;};
const roGL=new ResizeObserver(resize);roGL.observe(cv);resize();

/* pointer, scroll and taps */
const ptr={x:0,y:0,tx:0,ty:0,wx:99,wy:99,on:false};
hero.addEventListener('pointermove',e=>{const r=cv.getBoundingClientRect();const px=(e.clientX-r.left)/r.width,py=(e.clientY-r.top)/r.height;ptr.tx=px*2-1;ptr.ty=py*2-1;ptr.wx=(px*2-1)*hw;ptr.wy=-(py*2-1)*hh;ptr.on=true;});
hero.addEventListener('pointerleave',()=>{ptr.on=false;ptr.tx=0;ptr.ty=0;});
hero.addEventListener('pointerdown',e=>{if(e.target.closest('a,button'))return;const r=cv.getBoundingClientRect();const wx=((e.clientX-r.left)/r.width*2-1)*hw,wy=-((e.clientY-r.top)/r.height*2-1)*hh;
beans.forEach(b=>{const bx=b.x+b.ox,by=b.y+b.oy;const dx=bx-wx,dy=by-wy,d=Math.hypot(dx,dy)||1;const k=Math.max(0,1-d/5);b.vx+=dx/d*k*9;b.vvy+=dy/d*k*9;b.spin+=k*14;});});
let scrollP=0;addEventListener('scroll',()=>{scrollP=Math.min(1,Math.max(0,scrollY/(hero.offsetHeight||1)));},{passive:true});

let visible=true;const io=new IntersectionObserver(es=>{visible=es[0].isIntersecting;if(visible&&!reduce)requestAnimationFrame(frame);});io.observe(hero);
let last=performance.now(),t=0;
const frame=now=>{const dt=Math.min(.05,(now-last)/1000);last=now;t+=dt;
ptr.x+=(ptr.tx-ptr.x)*Math.min(1,dt*3);ptr.y+=(ptr.ty-ptr.y)*Math.min(1,dt*3);
const eye=[ptr.x*1.4,-ptr.y*.9,CAM+scrollP*5];const VP=mul(persp(FOV,W/H,.1,60),look(eye,[0,0,0]));
gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);
gl.uniformMatrix4fv(uVP,false,VP);gl.uniform3f(uCam,eye[0],eye[1],eye[2]);
for(const b of beans){
/* position from screen fractions so beans keep to their lanes at any width */
const depthScale=(CAM-b.z)/CAM;b.x=(b.fx*2-1)*hw*depthScale;
b.fy+=(reduce?0:b.vy*dt*.12);if(b.fy>1.12){b.fy=-.12;b.ox=b.oy=0;}
b.y=-(1-b.fy*2)*hh*depthScale+Math.sin(t*.8+b.ph)*.18;
/* pointer repel */
if(ptr.on){const dx=b.x+b.ox-ptr.wx,dy=b.y+b.oy-ptr.wy,d=Math.hypot(dx,dy);if(d<2.2&&b.z>-5){const k=(2.2-d)/2.2;b.vx+=dx/(d||1)*k*dt*40;b.vvy+=dy/(d||1)*k*dt*40;b.spin+=k*dt*8;}}
b.vx*=Math.pow(.04,dt);b.vvy*=Math.pow(.04,dt);b.ox+=b.vx*dt;b.oy+=b.vvy*dt;b.ox*=Math.pow(.35,dt);b.oy*=Math.pow(.35,dt);
b.spin*=Math.pow(.2,dt);const sp=1+b.spin+scrollP*3;
b.ax+=b.sx*dt*sp;b.ay+=b.sy*dt*sp;b.az+=b.sz*dt*sp;
const spread=1+scrollP*.8;
gl.uniformMatrix4fv(uM,false,model((b.x+b.ox)*spread,b.y+b.oy+scrollP*2,b.z,b.ax,b.ay,b.az,b.s));
gl.uniform3f(uC,b.c[0],b.c[1],b.c[2]);gl.uniform1f(uA,1);
gl.drawElements(gl.TRIANGLES,idx.length,gl.UNSIGNED_SHORT,0);}
if(visible&&!reduce)requestAnimationFrame(frame);};
requestAnimationFrame(frame);
window.__beans=beans.length;
}}
}
}
