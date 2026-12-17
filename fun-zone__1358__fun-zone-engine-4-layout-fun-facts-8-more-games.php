/* Spider ITS Fun Zone engine 4 (17 Dec 2026)
 * Category layout (filter chips, sections, random game), tech fun facts (deck, fact of the day),
 * and eight more games: Target Rush, Connect the Network, Mini Sudoku, Four in a Row,
 * Quick Maths, Colour Clash, Word Rescue, Safe or Phish?
 * Original builds by Spider ITS. Needs sits_is_fun_page() from Fun Zone engine 1. Nothing is sent anywhere.
 */
add_action( 'wp_head', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<style id="sits-fun4-css">
.sits-fun .fz-card h3{font-size:21px;line-height:1.3;margin:0;color:var(--ink)}
.sits-fun .fz-nav{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0 0 18px}
.sits-fun .fz-chip{font:600 14px Poppins,system-ui,sans-serif;padding:8px 16px;border-radius:999px;border:1px solid var(--line);background:var(--card);color:var(--ink);cursor:pointer;display:inline-flex;gap:6px;align-items:center}
.sits-fun .fz-chip span{font-size:12px;font-weight:600;color:var(--mut)}
.sits-fun .fz-chip[aria-pressed=true]{background:linear-gradient(-137deg,#358aed 10%,#4db8f1 100%);border-color:transparent;color:#fff}
.sits-fun .fz-chip[aria-pressed=true] span{color:rgba(255,255,255,.85)}
.sits-fun .fz-rand{margin-left:auto;font:600 14px Poppins,system-ui,sans-serif;padding:8px 16px;border-radius:999px;border:1px dashed var(--b1);background:transparent;color:var(--b1);cursor:pointer}
.sits-fun .ff-today{display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin:0 0 34px;padding:16px 20px;border-radius:18px;background:linear-gradient(120deg,rgba(53,138,237,.1),rgba(77,184,241,.06));border:1px solid var(--line)}
.sits-fun .ff-today b{font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:var(--b1);white-space:nowrap}
.sits-fun .ff-today span{flex:1 1 300px;font-size:15px;line-height:1.55;color:var(--ink)}
.sits-fun .ff-today a{font-weight:600;font-size:14px;color:var(--b1);text-decoration:none;white-space:nowrap}
.sits-fun .fz-sec{margin:0 0 46px;scroll-margin-top:110px}
.sits-fun .fz-sec[hidden]{display:none}
.sits-fun .fz-sh{display:flex;align-items:baseline;gap:12px;flex-wrap:wrap;margin:0 0 16px;padding-bottom:10px;border-bottom:1px solid var(--line)}
.sits-fun .fz-sh h2{font-size:26px;line-height:1.25;margin:0;color:var(--ink)}
.sits-fun .fz-sh span{font-size:14px;color:var(--mut)}
.sits-fun .fz-sh p{flex-basis:100%;margin:0;font-size:15px;color:var(--mut)}
.sits-fun .fz-card.fz-flash{animation:fzFlash 1.6s ease-out}
@keyframes fzFlash{0%,40%{box-shadow:0 0 0 4px #4db8f1}100%{box-shadow:0 0 0 0 rgba(77,184,241,0)}}
/* facts */
.sits-fun .ff-lead{font-size:15px;color:var(--mut);margin:0 0 14px;max-width:720px}
.sits-fun .ff-chips{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 14px}
.sits-fun .ff-chip{font:500 13px Poppins,system-ui,sans-serif;padding:6px 13px;border-radius:999px;border:1px solid var(--line);background:var(--card);color:var(--ink);cursor:pointer}
.sits-fun .ff-chip[aria-pressed=true]{background:#0e0b3d;color:#fff;border-color:#0e0b3d}
html.dark-mode .sits-fun .ff-chip[aria-pressed=true]{background:#358aed;border-color:#358aed}
.sits-fun .ff-card{position:relative;max-width:820px;padding:28px 28px 22px;border-radius:22px;color:#fff;background:radial-gradient(420px 220px at 90% 0%,rgba(77,184,241,.25),rgba(77,184,241,0) 70%),linear-gradient(150deg,#202049,#0e0b3d);min-height:220px;display:flex;flex-direction:column;gap:12px}
.sits-fun .ff-tag{align-self:flex-start;font-size:12px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.12);color:#cfe6ff}
.sits-fun .ff-text{margin:0!important;font-size:21px!important;line-height:1.5!important;font-weight:500;color:#fff!important;flex:1}
.sits-fun .ff-text.in{animation:ffIn .35s ease-out}
@keyframes ffIn{from{opacity:0;transform:translateY(8px)}}
.sits-fun .ff-foot{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.sits-fun .ff-n{font-size:13px;color:#a9c6ec;font-variant-numeric:tabular-nums}
.sits-fun .ff-btns{display:flex;gap:8px;flex-wrap:wrap}
.sits-fun .ff-card .fz-btn{padding:9px 18px;font-size:14px}
.sits-fun .ff-card .fz-btn.fz-line{border-color:rgba(255,255,255,.55);color:#fff!important}
.sits-fun .ff-all{margin-top:16px;max-width:820px}
.sits-fun .ff-all summary{cursor:pointer;font-weight:600;color:var(--b1);font-size:15px}
.sits-fun .ff-list{margin:12px 0 0;padding-left:22px;columns:2 340px;column-gap:32px}
.sits-fun .ff-list li{break-inside:avoid;margin:0 0 10px;font-size:14px;line-height:1.55;color:var(--mut)}
/* games */
.sits-fun .pp-grid,.sits-fun .c4-grid{position:absolute;top:40px;bottom:12px;left:50%;transform:translateX(-50%);display:grid}
.sits-fun .pp-grid{aspect-ratio:1;grid-template-columns:repeat(5,1fr);grid-template-rows:repeat(5,1fr);gap:3px}
.sits-fun .pp-grid button{border:0;padding:0;border-radius:8px;background:rgba(255,255,255,.06);cursor:pointer;display:block}
.sits-fun .pp-grid svg{width:100%;height:100%;display:block;transition:transform .12s}
.sits-fun .pp-grid button.ok{background:rgba(77,184,241,.12)}
.sits-fun .c4-grid{aspect-ratio:7/6;grid-template-columns:repeat(7,1fr);grid-template-rows:repeat(6,1fr);gap:4px;padding:6px;border-radius:14px;background:linear-gradient(160deg,#202049,#0e0b3d)}
.sits-fun .c4-grid button{border:0;padding:0;border-radius:50%;background:var(--soft);cursor:pointer}
.sits-fun .c4-grid button.p{background:radial-gradient(circle at 35% 30%,#7cc4ff,#358aed 60%,#1f5fb0)}
.sits-fun .c4-grid button.r{background:radial-gradient(circle at 35% 30%,#ffe38a,#ffb800 60%,#c48400)}
.sits-fun .c4-grid button.w{box-shadow:0 0 0 3px #3ddc84}
.sits-fun .c4-grid button.nw{animation:c4Drop .25s ease-in}
@keyframes c4Drop{from{transform:translateY(-120px)}}
.sits-fun #fz-sudoku .fz-stage{height:340px}
.sits-fun .su-wrap{position:absolute;inset:40px 10px 10px;display:flex;gap:10px;justify-content:center;align-items:stretch}
.sits-fun .su-grid{height:100%;aspect-ratio:1;max-width:calc(100% - 64px);display:grid;grid-template-columns:repeat(6,1fr);grid-template-rows:repeat(6,1fr);border:2px solid var(--ink);border-radius:8px;overflow:hidden;background:var(--card)}
.sits-fun .su-grid button{border:0;border-right:1px solid var(--line);border-bottom:1px solid var(--line);padding:0;background:var(--card);color:#358aed;font:600 clamp(16px,4.6vw,22px) Poppins,sans-serif;cursor:pointer}
.sits-fun .su-grid button:nth-child(6n+3){border-right:2px solid var(--ink)}
.sits-fun .su-grid button:nth-child(n+7):nth-child(-n+12),.sits-fun .su-grid button:nth-child(n+19):nth-child(-n+24){border-bottom:2px solid var(--ink)}
.sits-fun .su-grid button.g{color:var(--ink);font-weight:700;cursor:default}
.sits-fun .su-grid button.hl{background:rgba(53,138,237,.08)}
.sits-fun .su-grid button.sel{background:rgba(53,138,237,.25)}
.sits-fun .su-grid button.x{color:#d93a3a;background:rgba(217,58,58,.12)}
.sits-fun .su-grid.done button{background:rgba(61,220,132,.18)}
.sits-fun .su-pad{display:grid;grid-template-columns:1fr;gap:5px;width:54px}
.sits-fun .su-pad button{border:0;border-radius:10px;background:linear-gradient(-137deg,#358aed 10%,#4db8f1 100%);color:#fff;font:700 17px Poppins,sans-serif;cursor:pointer;padding:0}
.sits-fun .su-pad button.er{background:var(--line);color:var(--ink);font-size:12px}
.sits-fun .qm-wrap,.sits-fun .cc-wrap{position:absolute;inset:40px 16px 14px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px}
.sits-fun .qm-q{margin:0!important;font-size:40px!important;font-weight:700;color:#fff!important;font-variant-numeric:tabular-nums;line-height:1.1}
.sits-fun .qm-opts,.sits-fun .cc-opts{display:grid;grid-template-columns:1fr 1fr;gap:10px;width:100%;max-width:340px}
.sits-fun .qm-opts button,.sits-fun .cc-opts button{border:0;border-radius:14px;padding:12px 8px;font:700 20px Poppins,sans-serif;background:#fff;color:#0e0b3d;cursor:pointer;box-shadow:inset 0 -3px 0 #cfd8ff}
.sits-fun .qm-opts button.no,.sits-fun .cc-opts button.no{background:#ff8f8f}
.sits-fun .qm-opts button.yes,.sits-fun .cc-opts button.yes{background:#3ddc84}
.sits-fun .cc-word{margin:0!important;font-size:46px!important;font-weight:800;letter-spacing:.04em;line-height:1.1}
.sits-fun .cc-opts button{font-size:16px;display:flex;align-items:center;justify-content:center;gap:8px}
.sits-fun .cc-opts button i{width:14px;height:14px;border-radius:50%;display:inline-block}
.sits-fun #fz-rescue .fz-stage{height:350px}
.sits-fun .wr-wrap{position:absolute;inset:38px 12px 10px;display:flex;flex-direction:column;align-items:center;gap:8px}
.sits-fun .wr-power{display:flex;gap:4px}
.sits-fun .wr-power i{width:22px;height:10px;border-radius:3px;background:#3ddc84}
.sits-fun .wr-power i.off{background:var(--line)}
.sits-fun .wr-hint{margin:0!important;font-size:13px!important;color:var(--mut)!important}
.sits-fun .wr-word{margin:0!important;font:700 clamp(22px,6vw,30px) ui-monospace,Menlo,Consolas,monospace!important;letter-spacing:.3em;color:var(--ink)!important;min-height:38px;text-align:center}
.sits-fun .wr-word.lost{color:#d93a3a!important}.sits-fun .wr-word.won{color:#14804a!important}
.sits-fun .wr-keys{display:grid;grid-template-columns:repeat(9,1fr);gap:4px;width:100%;max-width:420px;margin-top:auto}
.sits-fun .wr-keys button{border:0;border-radius:8px;padding:7px 0;font:600 15px Poppins,sans-serif;background:var(--card);color:var(--ink);box-shadow:inset 0 -2px 0 var(--line);cursor:pointer;text-transform:uppercase}
.sits-fun .wr-keys button.hit{background:#3ddc84;color:#0b3d22}
.sits-fun .wr-keys button.miss{background:var(--line);color:var(--mut);opacity:.6}
.sits-fun #fz-phish .fz-stage{height:370px}
.sits-fun .ph-wrap{position:absolute;inset:40px 14px 12px;display:flex;flex-direction:column;gap:10px}
.sits-fun .ph-card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:12px 14px;font-size:14px;line-height:1.5;color:var(--ink);overflow:auto;flex:1}
.sits-fun .ph-card dl{margin:0;display:grid;grid-template-columns:auto 1fr;gap:3px 10px}
.sits-fun .ph-card dt{color:var(--mut);font-size:12px;padding-top:2px}
.sits-fun .ph-card dd{margin:0;word-break:break-all}
.sits-fun .ph-card code{font:500 13px ui-monospace,Menlo,Consolas,monospace;color:#358aed}
.sits-fun .ph-btns{display:flex;gap:10px;justify-content:center}
.sits-fun .ph-btns .fz-btn{flex:1;max-width:160px;padding:10px 12px}
.sits-fun .ph-btns .ph-bad{background:linear-gradient(-137deg,#d93a3a 10%,#ff6b6b 100%)}
.sits-fun .ph-why{margin:0!important;font-size:13.5px!important;line-height:1.45!important;min-height:40px;color:var(--ink)!important}
.sits-fun .ph-why b.ok{color:#14804a}.sits-fun .ph-why b.bad{color:#d93a3a}
.sits-fun .ph-why button{margin-left:6px;font:600 13px Poppins,sans-serif;border:0;border-radius:999px;padding:4px 12px;background:#0e0b3d;color:#fff;cursor:pointer}
.sits-fun .pp-grid button:focus-visible,.sits-fun .c4-grid button:focus-visible,.sits-fun .su-grid button:focus-visible,.sits-fun .wr-keys button:focus-visible{outline:3px solid #ffd27a;outline-offset:1px}
@media (max-width:600px){.sits-fun .fz-rand{margin-left:0}.sits-fun .fz-sh h2{font-size:22px}.sits-fun .ff-text{font-size:18px!important}.sits-fun .ff-card{padding:22px 18px 18px}}
@media (max-width:480px){.sits-fun .fz-card h3{font-size:19px}}
@media (prefers-reduced-motion:reduce){.sits-fun .ff-text.in,.sits-fun .c4-grid button.nw,.sits-fun .fz-card.fz-flash{animation:none}}
</style>
<?php }, 45 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<script id="sits-fun4-js" data-no-optimize="1" data-no-defer="1">
(function(){
var root=document.querySelector('.sits-fun');if(!root)return;
function q(s,r){return (r||root).querySelector(s)}function qa(s,r){return [].slice.call((r||root).querySelectorAll(s))}
function rnd(a,b){return a+Math.random()*(b-a)}function ri(a,b){return Math.floor(rnd(a,b+1))}
function shuffle(a){for(var i=a.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1)),t=a[i];a[i]=a[j];a[j]=t}return a}
function share(text,hash){var url=location.href.split('#')[0]+(hash||'');if(navigator.share){navigator.share({title:'Spider ITS Fun Zone',text:text,url:url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(text+' '+url),'_blank','noopener')}}

/* ---------- layout: chips, sections, random game ---------- */
(function(){var chips=qa('.fz-chip'),secs=qa('.fz-sec');if(!chips.length)return;
 function apply(f,scroll){chips.forEach(function(c){c.setAttribute('aria-pressed',c.dataset.f===f?'true':'false')});
  secs.forEach(function(s){s.hidden=!(f==='all'||s.dataset.cat===f)});
  try{history.replaceState(null,'',f==='all'?location.pathname+location.search:'#'+f)}catch(e){}
  if(scroll){var n=q('.fz-nav');if(n&&n.getBoundingClientRect().top<0)n.scrollIntoView({behavior:'smooth',block:'start'})}}
 chips.forEach(function(c){c.addEventListener('click',function(){apply(c.dataset.f,true)})});
 var tl=q('.ff-today a');if(tl)tl.addEventListener('click',function(){apply('all',false)});
 var h=location.hash.slice(1);if(h&&chips.some(function(c){return c.dataset.f===h}))apply(h,false);
 var rb=q('.fz-rand');if(rb)rb.addEventListener('click',function(){var cards=qa('.fz-card').filter(function(c){return c.offsetParent!==null});if(!cards.length){apply('all');cards=qa('.fz-card')}
  var c=cards[Math.floor(Math.random()*cards.length)];c.scrollIntoView({behavior:'smooth',block:'center'});c.classList.remove('fz-flash');void c.offsetWidth;c.classList.add('fz-flash');
  setTimeout(function(){var p=q('.fz-play',c);if(p&&p.offsetParent)p.focus({preventScroll:true})},600)});
})();

/* ---------- fun facts ---------- */
(function(){var sec=q('#fz-facts');if(!sec)return;var all=qa('.ff-list li',sec).map(function(li,i){return {c:li.dataset.c,t:li.textContent,i:i}});if(!all.length)return;
 var NAMES={};qa('.ff-chip',sec).forEach(function(b){NAMES[b.dataset.c]=b.textContent});
 var list=all,pos=0,cat='all',txt=q('.ff-text',sec),tag=q('.ff-tag',sec),num=q('.ff-n',sec);
 var day=Math.floor((Date.now()+6*3600e3)/864e5),today=all[day%all.length],td=q('.ff-today span');if(td)td.textContent=today.t;
 function show(){var f=list[pos];txt.textContent=f.t;tag.textContent=NAMES[f.c]||'';num.textContent=(pos+1)+' / '+list.length;txt.classList.remove('in');void txt.offsetWidth;txt.classList.add('in')}
 function setCat(c){cat=c;list=c==='all'?shuffle(all.slice()):all.filter(function(f){return f.c===c});pos=0;qa('.ff-chip',sec).forEach(function(b){b.setAttribute('aria-pressed',b.dataset.c===c?'true':'false')});show()}
 qa('.ff-chip',sec).forEach(function(b){b.addEventListener('click',function(){setCat(b.dataset.c)})});
 q('.ff-next',sec).addEventListener('click',function(){pos=(pos+1)%list.length;show()});
 q('.ff-prev',sec).addEventListener('click',function(){pos=(pos-1+list.length)%list.length;show()});
 q('.ff-share',sec).addEventListener('click',function(){share('Did you know? '+list[pos].t,'#fz-facts')});
 list=[today].concat(shuffle(all.filter(function(f){return f!==today})));show();
})();

/* ---------- game shell (same pattern as engines 2 and 3) ---------- */
function load(){try{return JSON.parse(localStorage.getItem('sits_fun')||'{}')||{}}catch(e){return {}}}
var SUF={aim:' pts',pipes:' turns',sudoku:'s',four:' wins',maths:' sums',clash:' pts',rescue:' words',phish:'/10'};
function showBest(k){var el=q('.fz-best[data-k="'+k+'"]'),v=load()[k];if(el&&v!=null)el.textContent='Best: '+v+(SUF[k]||'')}
function setBest(k,v,lower){var s=load(),old=s[k],b=old==null||(lower?v<old:v>old);if(b){s[k]=v;try{localStorage.setItem('sits_fun',JSON.stringify(s))}catch(e){}showBest(k)}return b}
function fit(cv){var r=cv.getBoundingClientRect(),d=Math.min(2,window.devicePixelRatio||1);cv.width=Math.round(r.width*d);cv.height=Math.round(r.height*d);var x=cv.getContext('2d');x.setTransform(d,0,0,d,0,0);return {x:x,w:r.width,h:r.height}}
function mk(id,cfg){var card=q('#fz-'+id);if(!card)return null;var st=q('.fz-stage',card),cv=q('canvas',st),over=q('.fz-over',st),sc=q('.fz-sc',st),xh=q('.fz-x',st);
 var g={id:id,st:st,cv:cv,run:false,score:0,
  set:function(v){g.score=v;if(sc)sc.textContent=v},add:function(n){g.set(g.score+n)},info:function(t){if(xh)xh.textContent=t}};
 function loop(ts){if(!g.run)return;var dt=Math.min(.033,(ts-(g.last||ts))/1000);g.last=ts;g.t+=dt;if(cfg.update)cfg.update(g,dt);if(!g.run)return;if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop)}
 g.start=function(){if(cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h}g.set(0);g.t=0;g.last=0;g.lost=false;g.won=false;over.hidden=true;if(cfg.touch)st.classList.add('live');g.run=true;cfg.init(g);if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop);if(cfg.focus)st.focus({preventScroll:true})};
 g.end=function(){if(!g.run)return;g.run=false;st.classList.remove('live');if(cfg.draw)cfg.draw(g);if(cfg.stop)cfg.stop(g);var ok=cfg.save?cfg.save(g):(g.score>0),nb=ok?setBest(id,g.score,cfg.lower):false;
  over.innerHTML='<p><b>'+cfg.result(g)+(nb?', a new best!':'')+'</b>'+(cfg.tail?cfg.tail(g):'')+'</p><div class="fz-acts"><button type="button" class="fz-btn fz-again">Play again</button><button type="button" class="fz-btn fz-line fz-share">Challenge a friend</button></div>';over.hidden=false;
  q('.fz-again',over).addEventListener('click',g.start);q('.fz-share',over).addEventListener('click',function(){share(cfg.brag(g),'#fz-'+id)});setTimeout(function(){var b=q('.fz-again',over);if(b)b.focus({preventScroll:true})},50)};
 if(cfg.down&&cv)cv.addEventListener('pointerdown',function(e){if(!g.run)return;var r=cv.getBoundingClientRect();cfg.down(g,{x:e.clientX-r.left,y:e.clientY-r.top})});
 st.addEventListener('keydown',function(e){if(!g.run||!cfg.key||e.target.tagName==='INPUT')return;if(cfg.key(g,e.key)===true)e.preventDefault()});
 q('.fz-play',over).addEventListener('click',g.start);
 window.addEventListener('resize',function(){if(g.run&&cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h}});
 document.addEventListener('visibilitychange',function(){g.last=0});
 showBest(id);return g}
function btnGrid(el,n,cls){el.innerHTML='';var a=[];for(var i=0;i<n;i++){var b=document.createElement('button');b.type='button';b.dataset.i=i;if(cls)b.className=cls;el.appendChild(b);a.push(b)}return a}

/* 29 Target Rush */
mk('aim',{touch:true,focus:true,
 init:function(g){g.tg=[];g.sp=.2;g.left=30;g.hits=0;g.miss=0;g.fx=[]},
 update:function(g,dt){g.left-=dt;g.info(Math.ceil(Math.max(0,g.left))+'s');g.sp-=dt;
  if(g.sp<=0&&g.tg.length<3){var r=rnd(17,27),life=Math.max(.85,1.6-g.t*.025);g.tg.push({x:rnd(r+8,g.w-r-8),y:rnd(r+44,g.h-r-8),r:r,life:life,max:life});g.sp=Math.max(.32,.75-g.t*.014)}
  for(var i=g.tg.length-1;i>=0;i--){g.tg[i].life-=dt;if(g.tg[i].life<=0){g.tg.splice(i,1);g.miss++}}
  for(i=g.fx.length-1;i>=0;i--){g.fx[i].a-=dt*2.5;if(g.fx[i].a<=0)g.fx.splice(i,1)}
  if(g.left<=0)g.end()},
 down:function(g,p){for(var i=g.tg.length-1;i>=0;i--){var t=g.tg[i],cr=t.r*Math.max(.35,t.life/t.max),d=Math.hypot(p.x-t.x,p.y-t.y);if(d<=cr+4){var pts=d<cr*.38?2:1;g.add(pts);g.hits++;g.fx.push({x:t.x,y:t.y,a:1,s:'+'+pts});g.tg.splice(i,1);return}}g.miss++},
 draw:function(g){var x=g.x;x.clearRect(0,0,g.w,g.h);g.tg.forEach(function(t){var cr=t.r*Math.max(.35,t.life/t.max);[[1,'#fff'],[.68,'#358aed'],[.38,'#ff4d4d']].forEach(function(k){x.fillStyle=k[1];x.beginPath();x.arc(t.x,t.y,cr*k[0],0,7);x.fill()})});
  x.font='700 16px Poppins,sans-serif';x.textAlign='center';g.fx.forEach(function(f){x.fillStyle='rgba(255,210,122,'+f.a+')';x.fillText(f.s,f.x,f.y-20*(1-f.a)-10)})},
 result:function(g){return g.score+' points'},tail:function(g){var n=g.hits+g.miss;return 'Accuracy '+(n?Math.round(g.hits/n*100):0)+'%. Fast and precise, like a good landing page.'},brag:function(g){return 'I scored '+g.score+' in Target Rush. Beat that!'}});

/* 30 Connect the Network */
(function(){var N=5,C=12,m,btns,lit;
 function rot(v){return ((v<<1)|(v>>3))&15}
 function nb(i,d){var r=Math.floor(i/N),c=i%N;if(d===1)return r>0?i-N:-1;if(d===2)return c<N-1?i+1:-1;if(d===4)return r<N-1?i+N:-1;return c>0?i-1:-1}
 function opp(d){return d===1?4:d===2?8:d===4?1:2}
 function gen(){m=[];for(var i=0;i<N*N;i++)m.push(0);var seen={},st=[C];seen[C]=1;while(st.length){var cur=st[st.length-1],ds=shuffle([1,2,4,8]).filter(function(d){var n=nb(cur,d);return n>=0&&!seen[n]});if(!ds.length){st.pop();continue}var d=ds[0],n=nb(cur,d);m[cur]|=d;m[n]|=opp(d);seen[n]=1;st.push(n)}}
 function flood(){lit={};lit[C]=1;var st=[C];while(st.length){var c=st.pop();[1,2,4,8].forEach(function(d){if(!(m[c]&d))return;var n=nb(c,d);if(n<0||lit[n]||!(m[n]&opp(d)))return;lit[n]=1;st.push(n)})}var k=0;for(var x in lit)k++;return k}
 function svg(i){var v=m[i],on=!!lit[i],col=on?'#4db8f1':'#5a608c',s='<svg viewBox="0 0 100 100" aria-hidden="true">';
  if(v&1)s+='<line x1="50" y1="50" x2="50" y2="0"/>';if(v&2)s+='<line x1="50" y1="50" x2="100" y2="50"/>';if(v&4)s+='<line x1="50" y1="50" x2="50" y2="100"/>';if(v&8)s+='<line x1="50" y1="50" x2="0" y2="50"/>';
  s=s.replace(/<line /g,'<line stroke="'+col+'" stroke-width="14" stroke-linecap="round" ');
  if(i===C)s+='<rect x="24" y="22" width="52" height="56" rx="8" fill="#358aed"/><rect x="32" y="32" width="36" height="7" rx="3" fill="#cfe6ff"/><rect x="32" y="46" width="36" height="7" rx="3" fill="#cfe6ff"/><circle cx="62" cy="66" r="4" fill="#3ddc84"/>';
  else if([1,2,4,8].indexOf(v)>=0)s+='<rect x="28" y="30" width="44" height="32" rx="5" fill="'+(on?'#fff':'#3a3f6e')+'"/><rect x="34" y="36" width="32" height="20" rx="2" fill="'+(on?'#4db8f1':'#24285a')+'"/><rect x="42" y="64" width="16" height="6" rx="2" fill="'+(on?'#fff':'#3a3f6e')+'"/>';
  else s+='<circle cx="50" cy="50" r="9" fill="'+col+'"/>';return s+'</svg>'}
 function paint(){var k=flood();btns.forEach(function(b,i){b.innerHTML=svg(i);b.classList.toggle('ok',!!lit[i]);b.setAttribute('aria-label',(i===C?'Server':'Cable piece')+(lit[i]?', connected':', not connected'))});return k}
 var g=mk('pipes',{lower:true,
  init:function(g){gen();var sol=m.slice();var tries=0;do{for(var i=0;i<N*N;i++){var t=ri(0,3);while(t--)m[i]=rot(m[i])}tries++}while(flood()===N*N&&tries<9);
   btns=btnGrid(q('.pp-grid',g.st),N*N);btns.forEach(function(b,i){b.addEventListener('click',function(){tap(i)})});paint();g.info('Link all 25')},
  update:function(g){g.info(Math.floor(g.t)+'s')},save:function(g){return g.won},
  result:function(g){return 'Network online in '+g.score+' turns'},tail:function(g){return Math.round(g.t)+' seconds. Every device connected, just like a well planned office network.'},brag:function(g){return 'I connected the whole network in '+g.score+' turns. Can you do fewer?'}});
 if(!g)return;
 function tap(i){if(!g.run)return;m[i]=rot(m[i]);g.add(1);if(paint()===N*N){g.won=true;setTimeout(g.end,400)}}
})();

/* 31 Mini Sudoku 6x6 */
(function(){var sol,cur,giv,btns,sel=-1,grid;
 function gen(){var b=[];for(var r=0;r<6;r++)for(var c=0;c<6;c++)b.push(((r%2)*3+Math.floor(r/2)+c)%6);
  var dig=shuffle([1,2,3,4,5,6]),rows=[],bands=shuffle([0,1,2]);bands.forEach(function(bd){shuffle([0,1]).forEach(function(k){rows.push(bd*2+k)})});
  var cols=[],stacks=shuffle([0,1]);stacks.forEach(function(sk){shuffle([0,1,2]).forEach(function(k){cols.push(sk*3+k)})});
  var out=[];for(r=0;r<6;r++)for(c=0;c<6;c++)out.push(dig[b[rows[r]*6+cols[c]]]);return out}
 function bad(){var x={};function chk(idx){var seen={};idx.forEach(function(i){var v=cur[i];if(!v)return;if(seen[v]!=null){x[i]=1;x[seen[v]]=1}else seen[v]=i})}
  for(var k=0;k<6;k++){var R=[],Co=[],B=[];for(var j=0;j<6;j++){R.push(k*6+j);Co.push(j*6+k)}var br=Math.floor(k/2)*2,bc=(k%2)*3;for(var a=0;a<2;a++)for(var d=0;d<3;d++)B.push((br+a)*6+bc+d);chk(R);chk(Co);chk(B)}return x}
 function paint(){var x=bad(),sr=sel>=0?Math.floor(sel/6):-1,scl=sel>=0?sel%6:-1;btns.forEach(function(b,i){b.textContent=cur[i]||'';b.className=(giv[i]?'g':'')+(x[i]?' x':'')+(i===sel?' sel':(Math.floor(i/6)===sr||i%6===scl?' hl':''));b.setAttribute('aria-label','Row '+(Math.floor(i/6)+1)+' column '+(i%6+1)+(cur[i]?', '+cur[i]:', empty')+(giv[i]?', fixed':''))});return x}
 function put(v){if(!g.run||sel<0||giv[sel])return;cur[sel]=v;var x=paint(),full=cur.every(Boolean),clean=true;for(var k in x)clean=false;if(full&&clean){g.won=true;grid.classList.add('done');setTimeout(g.end,500)}}
 var g=mk('sudoku',{lower:true,focus:true,
  init:function(g){grid=q('.su-grid',g.st);grid.classList.remove('done');sol=gen();cur=sol.slice();giv=[];for(var i=0;i<36;i++)giv.push(true);shuffle(Array.apply(null,{length:36}).map(function(_,i){return i})).slice(0,17).forEach(function(i){cur[i]=0;giv[i]=false});
   btns=btnGrid(grid,36);btns.forEach(function(b,i){b.addEventListener('click',function(){if(!g.run)return;sel=giv[i]?-1:i;paint()})});sel=cur.indexOf(0);
   var pad=q('.su-pad',g.st);pad.innerHTML='';for(var n=1;n<=6;n++){var p=document.createElement('button');p.type='button';p.textContent=n;p.setAttribute('aria-label','Number '+n);(function(v){p.addEventListener('click',function(){put(v)})})(n);pad.appendChild(p)}
   var e=document.createElement('button');e.type='button';e.className='er';e.textContent='Clear';e.addEventListener('click',function(){put(0)});pad.appendChild(e);paint();g.info('17 to fill')},
  update:function(g){g.set(Math.floor(g.t));var left=cur.filter(function(v){return !v}).length;g.info(left?left+' to fill':'Check the red ones')},
  key:function(g,k){if(/^[1-6]$/.test(k)){put(+k);return true}if(k==='Backspace'||k==='Delete'||k==='0'){put(0);return true}
   var d={ArrowLeft:-1,ArrowRight:1,ArrowUp:-6,ArrowDown:6}[k];if(d){if(sel<0)sel=0;var n=sel+d;if(n>=0&&n<36&&!(Math.abs(d)===1&&Math.floor(n/6)!==Math.floor(sel/6)))sel=n;paint();return true}},
  save:function(g){return g.won},
  result:function(g){return 'Solved in '+g.score+(g.score===1?' second':' seconds')},tail:function(){return 'Every number in its place. That is how we like our code.'},brag:function(g){return 'I solved Mini Sudoku in '+g.score+' seconds. Can you go faster?'}});
})();

/* 32 Four in a Row */
(function(){var W=7,H=6,bd,btns,busy,rnds;
 function low(b,c){for(var r=H-1;r>=0;r--)if(!b[r*W+c])return r;return -1}
 function line(b,i){var p=b[i];if(!p)return null;var r=Math.floor(i/W),c=i%W,dirs=[[0,1],[1,0],[1,1],[1,-1]];
  for(var k=0;k<4;k++){var dr=dirs[k][0],dc=dirs[k][1],cells=[i];[1,-1].forEach(function(s){var rr=r+dr*s,cc=c+dc*s;while(rr>=0&&rr<H&&cc>=0&&cc<W&&b[rr*W+cc]===p){cells.push(rr*W+cc);rr+=dr*s;cc+=dc*s}});if(cells.length>=4)return cells}return null}
 function wins(b,c,p){var r=low(b,c);if(r<0)return false;var i=r*W+c;b[i]=p;var w=!!line(b,i);b[i]='';return w}
 function robot(){var cols=[];for(var c=0;c<W;c++)if(low(bd,c)>=0)cols.push(c);
  for(var k=0;k<cols.length;k++)if(wins(bd,cols[k],'r'))return cols[k];
  for(k=0;k<cols.length;k++)if(wins(bd,cols[k],'p'))return cols[k];
  var safe=cols.filter(function(c){var r=low(bd,c);bd[r*W+c]='r';var ok=!(r>0&&wins(bd,c,'p'));bd[r*W+c]='';return ok});if(!safe.length)safe=cols;
  if(Math.random()<.2)return safe[Math.floor(Math.random()*safe.length)];
  var best=-1e9,pick=safe[0];safe.forEach(function(c){var r=low(bd,c),s=10-Math.abs(3-c)*3+Math.random()*3;bd[r*W+c]='r';
   [[0,1],[1,0],[1,1],[1,-1]].forEach(function(d){var n=1;[1,-1].forEach(function(sg){var rr=r+d[0]*sg,cc=c+d[1]*sg;while(rr>=0&&rr<H&&cc>=0&&cc<W&&bd[rr*W+cc]==='r'){n++;rr+=d[0]*sg;cc+=d[1]*sg}});s+=n*n*2});bd[r*W+c]='';if(s>best){best=s;pick=c}});return pick}
 function paint(nw,wl){btns.forEach(function(b,i){b.className=bd[i]==='p'?'p':bd[i]==='r'?'r':'';if(i===nw)b.classList.add('nw');if(wl&&wl.indexOf(i)>=0)b.classList.add('w');b.setAttribute('aria-label','Column '+(i%W+1)+(bd[i]==='p'?', yours':bd[i]==='r'?', robot':''))})}
 function place(c,p){var r=low(bd,c);if(r<0)return -1;var i=r*W+c;bd[i]=p;paint(i);return i}
 var g=mk('four',{focus:true,
  init:function(g){btns=btnGrid(q('.c4-grid',g.st),W*H);btns.forEach(function(b,i){b.addEventListener('click',function(){tap(i%W)})});rnds=0;fresh()},
  key:function(g,k){if(/^[1-7]$/.test(k)){tap(+k-1);return true}},
  result:function(g){return g.score+(g.score===1?' win':' wins')+' in a row'},tail:function(){return 'The robot got four first this time.'},brag:function(g){return 'I beat the Four in a Row robot '+g.score+' times in a row. Your turn!'}});
 if(!g)return;
 function fresh(){bd=[];for(var i=0;i<W*H;i++)bd.push('');busy=false;rnds++;g.info('Round '+rnds);paint(-1);if(rnds%2===0){busy=true;setTimeout(function(){if(!g.run)return;place(3,'r');busy=false},450)}}
 function finish(i,p){var wl=line(bd,i);if(wl){busy=true;paint(-1,wl);if(p==='p'){g.add(1);g.info('You win!');setTimeout(function(){if(g.run)fresh()},1100)}else{g.info('Robot wins');setTimeout(g.end,1100)}return true}
  if(bd.every(Boolean)){busy=true;g.info('Draw');setTimeout(function(){if(g.run)fresh()},1000);return true}return false}
 function tap(c){if(!g.run||busy)return;var i=place(c,'p');if(i<0)return;if(finish(i,'p'))return;busy=true;setTimeout(function(){if(!g.run)return;var j=place(robot(),'r');busy=false;finish(j,'r')},420)}
})();

/* 33 Quick Maths */
(function(){var qel,opts,ans,lock;
 function make(s){var a,b,op,r;if(s<6){a=ri(2,15);b=ri(2,15);if(Math.random()<.5){op='+';r=a+b}else{if(b>a){var t=a;a=b;b=t}op='-';r=a-b}}
  else if(s<14){var k=Math.random();if(k<.4){a=ri(2,10);b=ri(2,10);op='×';r=a*b}else if(k<.7){a=ri(12,60);b=ri(5,40);op='+';r=a+b}else{a=ri(20,90);b=ri(5,a-1);op='-';r=a-b}}
  else{var k2=Math.random();if(k2<.4){a=ri(6,15);b=ri(3,12);op='×';r=a*b}else if(k2<.7){b=ri(2,12);r=ri(2,12);a=b*r;op='÷'}else{a=ri(50,250);b=ri(20,150);op='+';r=a+b}}
  return {q:a+' '+op+' '+b,r:r}}
 function next(g){var p=make(g.score);ans=p.r;qel.textContent=p.q+' = ?';var set=[p.r];while(set.length<4){var d=p.r+(Math.random()<.5?-1:1)*ri(1,Math.max(3,Math.round(p.r*.2)));if(d>=0&&set.indexOf(d)<0)set.push(d)}shuffle(set);
  opts.forEach(function(b,i){b.textContent=set[i];b.className='';b.dataset.v=set[i]});lock=false}
 function pick(g,b){if(!g.run||lock)return;lock=true;if(+b.dataset.v===ans){b.className='yes';g.add(1);setTimeout(function(){if(g.run)next(g)},220)}else{b.className='no';g.left-=3;opts.forEach(function(o){if(+o.dataset.v===ans)o.className='yes'});setTimeout(function(){if(g.run)next(g)},650)}}
 var g=mk('maths',{focus:true,
  init:function(g){qel=q('.qm-q',g.st);opts=btnGrid(q('.qm-opts',g.st),4);opts.forEach(function(b){b.addEventListener('click',function(){pick(g,b)})});g.left=60;next(g)},
  update:function(g,dt){g.left-=dt;g.info(Math.ceil(Math.max(0,g.left))+'s');if(g.left<=0)g.end()},
  key:function(g,k){if(/^[1-4]$/.test(k)){pick(g,opts[+k-1]);return true}},
  result:function(g){return g.score+(g.score===1?' sum':' sums')+' solved'},tail:function(){return 'Quick numbers, like a site that loads in under two seconds.'},brag:function(g){return 'I solved '+g.score+' sums in 60 seconds in Quick Maths. Beat me!'}});
})();

/* 34 Colour Clash */
(function(){var C=[{n:'Red',c:'#ff5a5a'},{n:'Blue',c:'#4da3ff'},{n:'Green',c:'#3ddc84'},{n:'Yellow',c:'#ffd23f'}],word,opts,ink,lock;
 function next(g){var w=ri(0,3),k=Math.random()<.78?(w+ri(1,3))%4:w;ink=k;word.textContent=C[w].n.toUpperCase();word.style.color=C[k].c;
  var order=shuffle([0,1,2,3]);opts.forEach(function(b,i){var o=C[order[i]];b.dataset.k=order[i];b.className='';b.innerHTML='<i style="background:'+o.c+'"></i>'+o.n});lock=false}
 function pick(g,b){if(!g.run||lock)return;lock=true;if(+b.dataset.k===ink){b.className='yes';g.add(1);setTimeout(function(){if(g.run)next(g)},160)}else{b.className='no';g.strikes++;g.info(g.strikes+'/3 wrong');if(g.strikes>=3){setTimeout(g.end,400);return}setTimeout(function(){if(g.run)next(g)},500)}}
 var g=mk('clash',{focus:true,
  init:function(g){word=q('.cc-word',g.st);opts=btnGrid(q('.cc-opts',g.st),4);opts.forEach(function(b){b.addEventListener('click',function(){pick(g,b)})});g.left=45;g.strikes=0;next(g)},
  update:function(g,dt){g.left-=dt;if(!g.strikes)g.info(Math.ceil(Math.max(0,g.left))+'s');if(g.left<=0)g.end()},
  key:function(g,k){if(/^[1-4]$/.test(k)){pick(g,opts[+k-1]);return true}},
  result:function(g){return g.score+' points'},tail:function(g){return g.strikes>=3?'Three mistakes. The word won this time.':'Time is up. Your brain beat the word.'},brag:function(g){return 'I scored '+g.score+' in Colour Clash. It is harder than it looks!'}});
})();

/* 35 Word Rescue */
(function(){var WORDS=[['website','Web'],['browser','Web'],['domain','Web'],['hosting','Web'],['server','Hardware'],['router','Hardware'],['keyboard','Hardware'],['monitor','Hardware'],['laptop','Hardware'],['firewall','Security'],['password','Security'],['backup','Security'],['malware','Security'],['encryption','Security'],['javascript','Code'],['python','Code'],['database','Code'],['plugin','Web'],['widget','Code'],['android','Phones'],['bluetooth','Phones'],['pixel','Design'],['gradient','Design'],['typography','Design'],['keyword','Marketing'],['newsletter','Marketing'],['analytics','Marketing'],['cloud','Web'],['download','Web'],['wireless','Hardware'],['algorithm','Code'],['variable','Code']];
 var word,hint,got,miss,keys,wel,pw,used,lock;
 function paint(){wel.textContent=word.split('').map(function(c){return got[c]?c:'_'}).join('');var p='';for(var i=0;i<6;i++)p+='<i class="'+(i<6-miss?'':'off')+'"></i>';pw.innerHTML=p}
 function next(g){var pool=WORDS.filter(function(w){return used.indexOf(w[0])<0});if(!pool.length){used=[];pool=WORDS}var w=pool[Math.floor(Math.random()*pool.length)];used.push(w[0]);word=w[0];hint.textContent='Topic: '+w[1]+', '+word.length+' letters';got={};miss=0;lock=false;wel.className='wr-word';keys.forEach(function(b){b.className='';b.disabled=false});paint()}
 function guess(g,ch){if(!g.run||lock||got[ch]||!/^[a-z]$/.test(ch))return;var b=keys[ch.charCodeAt(0)-97];if(b.disabled)return;b.disabled=true;
  if(word.indexOf(ch)>=0){got[ch]=1;b.className='hit';paint();if(word.split('').every(function(c){return got[c]})){lock=true;wel.className='wr-word won';g.add(1);g.info('Saved!');setTimeout(function(){if(g.run){next(g);g.info('')}},900)}}
  else{miss++;b.className='miss';paint();if(miss>=6){lock=true;wel.textContent=word;wel.className='wr-word lost';g.info('Server down');setTimeout(g.end,1200)}}}
 var g=mk('rescue',{focus:true,
  init:function(g){wel=q('.wr-word',g.st);hint=q('.wr-hint',g.st);pw=q('.wr-power',g.st);used=[];var kb=q('.wr-keys',g.st);keys=btnGrid(kb,26);keys.forEach(function(b,i){var ch=String.fromCharCode(97+i);b.textContent=ch;b.setAttribute('aria-label','Letter '+ch);b.addEventListener('click',function(){guess(g,ch)})});next(g)},
  key:function(g,k){if(/^[a-zA-Z]$/.test(k)){guess(g,k.toLowerCase());return true}},
  result:function(g){return g.score+(g.score===1?' word':' words')+' saved'},tail:function(){return 'The last word is shown above. Backups would have saved that server.'},brag:function(g){return 'I saved '+g.score+' words in a row in Word Rescue. Can you beat it?'}});
})();

/* 36 Safe or Phish? (all brands are made up) */
(function(){var L=[
 {s:1,f:'statements@nimbusbank.com',sub:'Your November statement is ready',l:'https://nimbusbank.com/statements',w:'The sender and the link both use the bank’s real domain, and it only asks you to view a statement.'},
 {s:0,f:'security@nimbusbank.com',sub:'Unusual sign-in. Verify now or lose access',l:'http://nimbusbank.com.secure-login.top/verify',w:'Read the address from the right. The real site is secure-login.top. The bank name at the start is a disguise.'},
 {s:0,f:'nimbusbank.support@gmail.com',sub:'Please reply with the OTP we just sent you',l:'(no link)',w:'Banks never ask for your OTP, and a free email address is not the bank.'},
 {s:0,f:'delivery@parcelgo-bd.xyz',sub:'Your parcel is on hold. Pay 45 taka to release it',l:'https://parcelgo-bd.xyz/pay',w:'A small surprise fee and a look-alike domain are classic parcel scams.'},
 {s:1,f:'tracking@parcelgo.com',sub:'Your parcel BD3921 is out for delivery',l:'https://parcelgo.com/track?id=BD3921',w:'Real domain, a tracking number, and no payment or password asked.'},
 {s:0,f:'support@nirnbusbank.com',sub:'Confirm your card details',l:'https://nirnbusbank.com/card',w:'Look closely: "rn" is pretending to be "m". nirnbusbank is not nimbusbank.'},
 {s:0,f:'prize@lucky-winner-club.net',sub:'You won a new phone! Claim within 10 minutes',l:'https://lucky-winner-club.net/claim',w:'A prize you never entered plus a countdown is pressure, the scammer’s favourite tool.'},
 {s:1,f:'accounts@bazaarly.com',sub:'Reset your password (you asked for this a minute ago)',l:'https://bazaarly.com/reset',w:'You requested it, and the link goes to the shop’s own domain.'},
 {s:0,f:'billing@bazaarly-invoices.com',sub:'Invoice attached',l:'Invoice_0921.pdf.exe',w:'The file ends in .exe, a program, not a PDF. Opening it could install malware.'},
 {s:0,f:'ceo.rahman.office@gmail.com',sub:'Urgent. Buy gift cards for a client and send me the codes',l:'(no link)',w:'Urgent secret requests for gift cards or money from a personal address are a common boss scam.'},
 {s:1,f:'no-reply@bazaarly.com',sub:'Sign in to see your order',l:'https://accounts.bazaarly.com/login',w:'accounts.bazaarly.com is a part of bazaarly.com, so this one is fine.'},
 {s:0,f:'help@bazaarly.com',sub:'Order problem, sign in to fix it',l:'https://bazaarly.com@login-check.net/fix',w:'Everything before the @ in an address is ignored. This link really goes to login-check.net.'},
 {s:1,f:'rafi@yourcompany.com',sub:'Team lunch moved to 2 pm',l:'(no link)',w:'A normal message from a colleague, with nothing to click and nothing to type in.'},
 {s:0,f:'it-desk@mail-upgrade-center.co',sub:'Your mailbox is full. Sign in to keep your emails',l:'https://mail-upgrade-center.co/login',w:'Your IT team would not use an outside domain to ask for your email password.'}];
 var set,i,card,why,lock;
 function esc(s){return String(s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
 function show(g){var m=set[i];card.innerHTML='<dl><dt>From</dt><dd>'+esc(m.f)+'</dd><dt>Subject</dt><dd>'+esc(m.sub)+'</dd><dt>Link</dt><dd><code>'+esc(m.l)+'</code></dd></dl>';why.innerHTML='';g.info((i+1)+' of 10');lock=false}
 function ans(g,safe){if(!g.run||lock)return;lock=true;var m=set[i],ok=(m.s===1)===safe;if(ok)g.add(1);
  why.innerHTML='<b class="'+(ok?'ok':'bad')+'">'+(ok?'Right.':'Not quite.')+'</b> '+(m.s?'Safe. ':'Phish. ')+esc(m.w)+' <button type="button">'+(i<9?'Next':'See score')+'</button>';
  q('button',why).addEventListener('click',function(){if(!g.run)return;i++;if(i>=10)g.end();else show(g)});setTimeout(function(){var b=q('button',why);if(b)b.focus({preventScroll:true})},30)}
 var g=mk('phish',{
  init:function(g){card=q('.ph-card',g.st);why=q('.ph-why',g.st);set=shuffle(L.slice()).slice(0,10);i=0;show(g)},
  result:function(g){return g.score+' out of 10'},tail:function(g){return g.score>=9?'Sharp eyes. Scammers will struggle with you.':'Scammers rely on speed. Slow down and read the address from the right.'},brag:function(g){return 'I spotted '+g.score+' out of 10 scams in Safe or Phish. Can you?'}});
 if(!g)return;q('#fz-phish .ph-safe').addEventListener('click',function(){ans(g,true)});q('#fz-phish .ph-bad').addEventListener('click',function(){ans(g,false)});
})();

['aim','pipes','sudoku','four','maths','clash','rescue','phish'].forEach(showBest);
})();
</script>
<?php }, 65 );
