/* Spider ITS Fun Zone engine 3 (10 Dec 2026)
 * Eight more games on /fun/: Spider Swing, Merge the Stack, Bug Finder, Tic Tac Code,
 * Perfect Loader, Word Unscramble, Slide Puzzle, Server Lights.
 * Original builds by Spider ITS. Needs sits_is_fun_page() from Fun Zone engine 1. Nothing is sent anywhere.
 */
add_action( 'wp_head', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<style id="sits-fun3-css">
.sits-fun .fz-new{display:inline-block;vertical-align:middle;margin-left:6px;font-size:10px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;padding:2px 8px;border-radius:999px;background:#e7f7ee;color:#14804a}
html.dark-mode .sits-fun .fz-new{background:#16382a;color:#7fe0ab}
/* merge */
.sits-fun .mg-board{position:absolute;top:40px;bottom:12px;left:50%;transform:translateX(-50%);aspect-ratio:1;max-width:calc(100% - 24px);display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:repeat(4,1fr);gap:6px;padding:6px;border-radius:12px;background:rgba(255,255,255,.08)}
.sits-fun .mg-board i{border-radius:8px;background:rgba(255,255,255,.06)}
.sits-fun .mg-t{display:flex;flex-direction:column;align-items:center;justify-content:center;border-radius:8px;font-weight:700;color:#0e0b3d;line-height:1.05;overflow:hidden}
.sits-fun .mg-t b{font-size:clamp(13px,4.2vw,20px)}
.sits-fun .mg-t small{font-size:9px;font-weight:600;opacity:.75;text-transform:uppercase;letter-spacing:.04em}
.sits-fun .mg-t.pop{animation:mgPop .18s ease-out}
.sits-fun .mg-t.nw{animation:mgNew .18s ease-out}
@keyframes mgPop{50%{transform:scale(1.12)}}
@keyframes mgNew{from{transform:scale(.4);opacity:.2}}
/* bug finder */
.sits-fun .bf-grid{position:absolute;top:40px;bottom:12px;left:50%;transform:translateX(-50%);aspect-ratio:1;max-width:calc(100% - 24px);display:grid;grid-template-columns:repeat(8,1fr);grid-template-rows:repeat(8,1fr);gap:3px}
.sits-fun .bf-grid button{border:0;border-radius:5px;padding:0;background:linear-gradient(160deg,#358aed,#2a6fd0);color:#fff;font:700 14px Poppins,sans-serif;cursor:pointer;box-shadow:inset 0 -2px 0 rgba(0,0,0,.18)}
.sits-fun .bf-grid button.o{background:#fff;box-shadow:none;cursor:default;border:1px solid #e3e8f2}
.sits-fun .bf-grid button.o.n1{color:#358aed}.sits-fun .bf-grid button.o.n2{color:#14804a}.sits-fun .bf-grid button.o.n3{color:#d93a3a}.sits-fun .bf-grid button.o.n4{color:#7a5af0}.sits-fun .bf-grid button.o.n5,.sits-fun .bf-grid button.o.n6{color:#b86e00}
.sits-fun .bf-grid button.f{background:#ffb800}
.sits-fun .bf-grid button.b{background:#d93a3a}
.sits-fun .bf-flag{position:absolute;right:10px;top:8px;z-index:2;font:600 12px Poppins,sans-serif;padding:4px 12px;border-radius:999px;border:1px solid #d9e3f2;background:#fff;color:#0e0b3d;cursor:pointer}
.sits-fun .bf-flag[aria-pressed=true]{background:#ffb800;border-color:#ffb800}
.sits-fun #fz-finder .fz-hud{right:120px}
/* tic tac code */
.sits-fun .tt-grid{position:absolute;top:40px;bottom:14px;left:50%;transform:translateX(-50%);aspect-ratio:1;display:grid;grid-template-columns:repeat(3,1fr);grid-template-rows:repeat(3,1fr);gap:8px}
.sits-fun .tt-grid button{border:0;border-radius:14px;background:#fff;box-shadow:0 6px 16px -10px rgba(14,11,61,.5);font:700 clamp(22px,6vw,34px) ui-monospace,Menlo,Consolas,monospace;cursor:pointer;color:#0e0b3d}
.sits-fun .tt-grid button.p{color:#358aed}.sits-fun .tt-grid button.r{color:#7a5af0}
.sits-fun .tt-grid button.w{background:#e7f7ee}
.sits-fun .tt-grid button:disabled{cursor:default}
/* loader */
.sits-fun .ld-wrap{position:absolute;inset:44px 20px 14px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px}
.sits-fun .ld-pct{margin:0!important;font-size:40px!important;font-weight:700;color:#fff!important;font-variant-numeric:tabular-nums;line-height:1}
.sits-fun .ld-bar{position:relative;width:100%;height:22px;border-radius:999px;background:rgba(255,255,255,.12);overflow:hidden}
.sits-fun .ld-bar i{position:absolute;left:0;top:0;bottom:0;width:0;border-radius:999px;background:linear-gradient(90deg,#358aed,#4db8f1)}
.sits-fun .ld-bar.over i{background:#d93a3a}
.sits-fun .ld-bar::after{content:"";position:absolute;right:0;top:0;bottom:0;width:2px;background:#ffd27a}
.sits-fun .ld-msg{margin:0!important;min-height:22px;font-size:15px!important;font-weight:600;color:#ffd27a!important}
.sits-fun .ld-rounds{list-style:none;margin:0;padding:0;display:flex;gap:6px}
.sits-fun .ld-rounds li{min-width:44px;padding:3px 8px;border-radius:8px;background:rgba(255,255,255,.1);font-size:13px;text-align:center;color:#fff}
/* scramble */
.sits-fun .ws-tiles{position:absolute;inset:46px 12px 64px;display:flex;flex-wrap:wrap;align-content:center;justify-content:center;gap:6px}
.sits-fun .ws-tiles span{display:grid;place-items:center;width:38px;height:44px;border-radius:9px;background:#fff;color:#0e0b3d;font:700 22px Poppins,sans-serif;text-transform:uppercase;box-shadow:inset 0 -3px 0 #cfd8ff}
.sits-fun .ws-tiles.ok span{background:#3ddc84;color:#0b3d22}
.sits-fun .ws-skip{position:absolute;right:12px;bottom:66px;z-index:2;font:600 12px Poppins,sans-serif;padding:4px 12px;border-radius:999px;border:1px solid rgba(255,255,255,.4);background:transparent;color:#fff;cursor:pointer}
.sits-fun #fz-scramble .fz-type{right:12px}
/* slide */
.sits-fun .sp-grid{position:absolute;top:40px;bottom:14px;left:50%;transform:translateX(-50%);aspect-ratio:1}
.sits-fun .sp-grid button{position:absolute;width:calc(33.333% - 6px);height:calc(33.333% - 6px);border:0;border-radius:12px;background:linear-gradient(140deg,#202049,#358aed);color:#fff;font:700 clamp(20px,6vw,30px) Poppins,sans-serif;cursor:pointer;transition:left .12s,top .12s;box-shadow:inset 0 -4px 0 rgba(0,0,0,.2)}
.sits-fun .sp-grid button.ok{background:linear-gradient(140deg,#14804a,#3ddc84)}
/* lights */
.sits-fun .lo-grid{position:absolute;top:40px;bottom:14px;left:50%;transform:translateX(-50%);aspect-ratio:1;display:grid;grid-template-columns:repeat(5,1fr);grid-template-rows:repeat(5,1fr);gap:6px}
.sits-fun .lo-grid button{border:0;border-radius:10px;background:#1f2560;cursor:pointer;box-shadow:inset 0 0 0 2px rgba(255,255,255,.08);transition:background .15s,box-shadow .15s}
.sits-fun .lo-grid button.on{background:#ff4d4d;box-shadow:0 0 14px rgba(255,77,77,.7),inset 0 0 0 2px rgba(255,255,255,.35)}
.sits-fun .lo-grid button:focus-visible,.sits-fun .tt-grid button:focus-visible,.sits-fun .sp-grid button:focus-visible,.sits-fun .bf-grid button:focus-visible{outline:3px solid #ffd27a;outline-offset:1px}
html.dark-mode .sits-fun .tt-grid button,html.dark-mode .sits-fun .bf-grid button.o{background:#202552;color:#eef2ff;border-color:#2c3160}
html.dark-mode .sits-fun .tt-grid button.p{color:#7cc4ff}html.dark-mode .sits-fun .tt-grid button.r{color:#b9a6ff}html.dark-mode .sits-fun .tt-grid button.w{background:#16382a}
html.dark-mode .sits-fun .bf-flag{background:#202552;color:#eef2ff;border-color:#2c3160}
@media (prefers-reduced-motion:reduce){.sits-fun .mg-t.pop,.sits-fun .mg-t.nw{animation:none}.sits-fun .sp-grid button,.sits-fun .lo-grid button{transition:none}}
</style>
<?php }, 44 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<script id="sits-fun3-js" data-no-optimize="1" data-no-defer="1">
(function(){
var root=document.querySelector('.sits-fun');if(!root)return;
function q(s,r){return (r||root).querySelector(s)}function qa(s,r){return [].slice.call((r||root).querySelectorAll(s))}
function rnd(a,b){return a+Math.random()*(b-a)}
function shuffle(a){for(var i=a.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1)),t=a[i];a[i]=a[j];a[j]=t}return a}
function load(){try{return JSON.parse(localStorage.getItem('sits_fun')||'{}')||{}}catch(e){return {}}}
var SUF={swing:' m',finder:'s',ttt:' wins',loader:' pts',scramble:' words',slide:' moves',lights:' moves',merge:''};
function showBest(k){var el=q('.fz-best[data-k="'+k+'"]'),v=load()[k];if(el&&v!=null)el.textContent='Best: '+v+(SUF[k]||'')}
function setBest(k,v,lower){var s=load(),old=s[k],b=old==null||(lower?v<old:v>old);if(b){s[k]=v;try{localStorage.setItem('sits_fun',JSON.stringify(s))}catch(e){}showBest(k)}return b}
function share(text){var url=location.href.split('#')[0];if(navigator.share){navigator.share({title:'Spider ITS Fun Zone',text:text,url:url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(text+' '+url),'_blank','noopener')}}
function fit(cv){var r=cv.getBoundingClientRect(),d=Math.min(2,window.devicePixelRatio||1);cv.width=Math.round(r.width*d);cv.height=Math.round(r.height*d);var x=cv.getContext('2d');x.setTransform(d,0,0,d,0,0);return {x:x,w:r.width,h:r.height}}

/* shared shell, same pattern as engine 2 */
function mk(id,cfg){var card=q('#fz-'+id);if(!card)return null;var st=q('.fz-stage',card),cv=q('canvas',st),over=q('.fz-over',st),sc=q('.fz-sc',st),xh=q('.fz-x',st);
 var g={id:id,st:st,cv:cv,run:false,score:0,keys:{},
  set:function(v){g.score=v;if(sc)sc.textContent=v},add:function(n){g.set(g.score+n)},info:function(t){if(xh)xh.textContent=t}};
 function loop(ts){if(!g.run)return;var dt=Math.min(.033,(ts-(g.last||ts))/1000);g.last=ts;g.t+=dt;if(cfg.update)cfg.update(g,dt);if(!g.run)return;if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop)}
 g.start=function(){if(cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h}else{g.w=st.clientWidth;g.h=st.clientHeight}g.set(0);g.t=0;g.last=0;g.keys={};g.lost=false;g.won=false;over.hidden=true;if(cfg.touch!==false)st.classList.add('live');g.run=true;cfg.init(g);if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop);if(!cfg.noFocus)st.focus({preventScroll:true})};
 g.end=function(){if(!g.run)return;g.run=false;st.classList.remove('live');if(cfg.draw)cfg.draw(g);if(cfg.stop)cfg.stop(g);var ok=cfg.save?cfg.save(g):(g.score>0),nb=ok?setBest(id,g.score,cfg.lower):false;
  over.innerHTML='<p><b>'+cfg.result(g)+(nb?', a new best!':'')+'</b>'+(cfg.tail?cfg.tail(g):'')+'</p><div class="fz-acts"><button type="button" class="fz-btn fz-again">Play again</button><button type="button" class="fz-btn fz-line fz-share">Challenge a friend</button></div>';over.hidden=false;
  q('.fz-again',over).addEventListener('click',g.start);q('.fz-share',over).addEventListener('click',function(){share(cfg.brag(g))});setTimeout(function(){var b=q('.fz-again',over);if(b)b.focus({preventScroll:true})},50)};
 function pos(e){var r=(cv||st).getBoundingClientRect();return {x:e.clientX-r.left,y:e.clientY-r.top}}
 var tgt=cv||st;
 if(cfg.down)tgt.addEventListener('pointerdown',function(e){if(!g.run)return;if(cfg.touch!==false){try{tgt.setPointerCapture(e.pointerId)}catch(_){}}cfg.down(g,pos(e),e)});
 if(cfg.up){tgt.addEventListener('pointerup',function(e){if(g.run)cfg.up(g,pos(e),e)});tgt.addEventListener('pointercancel',function(e){if(g.run)cfg.up(g,null,e)})}
 st.addEventListener('keydown',function(e){if(!g.run||e.target.tagName==='INPUT'||e.target.tagName==='BUTTON'&&e.key===' '&&!cfg.space)return;var k=e.key;if(/^Arrow|^ $|^[wasd]$/i.test(k)){e.preventDefault();if(!g.keys[k]&&cfg.key)cfg.key(g,k);g.keys[k]=true}});
 st.addEventListener('keyup',function(e){g.keys[e.key]=false;if(g.run&&cfg.keyup)cfg.keyup(g,e.key)});
 q('.fz-play',over).addEventListener('click',g.start);
 window.addEventListener('resize',function(){if(g.run&&cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h}});
 document.addEventListener('visibilitychange',function(){g.last=0});
 showBest(id);return g}

/* 21 Spider Swing */
mk('swing',{space:true,
 init:function(g){g.an=[];g.lastAx=0;for(var i=0;i<6;i++)this.addA(g);var a=g.an[1];g.p={x:a.x-70,y:a.y+110};g.v={x:220,y:0};g.hook=a;g.len=Math.hypot(g.p.x-a.x,g.p.y-a.y);g.held=true;g.max=0;g.cam=0;g.info('')},
 addA:function(g){g.lastAx+=rnd(120,175);g.an.push({x:g.lastAx,y:rnd(26,g.h*.36)})},
 grab:function(g){var best=null,bd=1e9;g.an.forEach(function(a){var d=Math.hypot(a.x-g.p.x,a.y-g.p.y);if(a.x>g.p.x-30&&a.y<g.p.y-20&&d<300&&d<bd){bd=d;best=a}});if(best){g.hook=best;g.len=bd;g.held=true}},
 down:function(g){this.grab(g)},up:function(g){g.held=false;g.hook=null},key:function(g,k){if(k===' '||k==='ArrowUp')this.grab(g)},keyup:function(g,k){if(k===' '||k==='ArrowUp'){g.held=false;g.hook=null}},
 update:function(g,dt){var p=g.p,v=g.v;v.y+=900*dt;p.x+=v.x*dt;p.y+=v.y*dt;
  if(g.held&&g.hook){var dx=p.x-g.hook.x,dy=p.y-g.hook.y,d=Math.hypot(dx,dy);if(d>g.len){var nx=dx/d,ny=dy/d;p.x=g.hook.x+nx*g.len;p.y=g.hook.y+ny*g.len;var rv=v.x*nx+v.y*ny;if(rv>0){v.x-=rv*nx;v.y-=rv*ny}}}
  v.x*=1-.02*dt;if(p.y<8){p.y=8;if(v.y<0)v.y=0}
  while(g.lastAx<g.cam+g.w+200)this.addA(g);g.an=g.an.filter(function(a){return a.x>g.cam-80});
  g.cam+=(Math.max(g.cam,p.x-g.w*.32)-g.cam)*Math.min(1,dt*8);g.max=Math.max(g.max,p.x);g.set(Math.max(0,Math.floor((g.max-80)/40)));
  if(p.y>g.h+30||p.x<g.cam-40)g.end()},
 draw:function(g){var x=g.x,c=g.cam;x.clearRect(0,0,g.w,g.h);x.fillStyle='rgba(255,255,255,.05)';for(var i=-(c*.3)%60;i<g.w;i+=60)x.fillRect(i,g.h-30,30,30);
  g.an.forEach(function(a){x.fillStyle=g.hook===a?'#ffd27a':'rgba(207,216,255,.9)';x.beginPath();x.arc(a.x-c,a.y,6,0,7);x.fill();x.strokeStyle='rgba(207,216,255,.25)';x.beginPath();x.moveTo(a.x-c,0);x.lineTo(a.x-c,a.y);x.stroke()});
  var px=g.p.x-c,py=g.p.y;if(g.held&&g.hook){x.strokeStyle='rgba(255,255,255,.85)';x.lineWidth=1.5;x.beginPath();x.moveTo(g.hook.x-c,g.hook.y);x.lineTo(px,py);x.stroke()}
  x.strokeStyle='#4db8f1';x.lineWidth=2;for(var k=0;k<4;k++){var a=-.8+k*.55;x.beginPath();x.moveTo(px,py);x.lineTo(px-14,py+Math.sin(a)*12);x.moveTo(px,py);x.lineTo(px+14,py+Math.sin(a)*12);x.stroke()}
  x.fillStyle='#4db8f1';x.beginPath();x.arc(px,py,8,0,7);x.fill();x.fillStyle='#0e0b3d';x.beginPath();x.arc(px-3,py-2,1.8,0,7);x.arc(px+3,py-2,1.8,0,7);x.fill();
  if(g.t<2.5){x.fillStyle='rgba(255,255,255,.75)';x.font='500 13px Poppins,sans-serif';x.textAlign='center';x.fillText('Let go to fly, hold to grab the next anchor',g.w/2,g.h-14)}},
 result:function(g){return g.score+' m'},tail:function(){return 'Every great website hangs on a strong web.'},brag:function(g){return 'I swung '+g.score+' m in Spider Swing. Beat that!'}});

/* 22 Merge the Stack */
(function(){var N=['','HTML','CSS','JS','PHP','SQL','API','App','Cloud','DevOps','AI','Robot','Legend'],COL=['','#e9ecff','#d7e6ff','#bfe6ff','#9fd4ff','#7cc4ff','#4db8f1','#358aed','#7a5af0','#b44cff','#ffb800','#ff7a59','#3ddc84'];
 var board,cells,el={};
 var g=mk('merge',{noFocus:false,
  init:function(g){board=q('.mg-board',g.st);board.innerHTML='';for(var i=0;i<16;i++)board.appendChild(document.createElement('i'));cells=[];for(i=0;i<16;i++)cells.push(0);this.spawn();this.spawn();this.paint(-1,{});g.top=1;g.info('Top: HTML')},
  spawn:function(){var e=[];cells.forEach(function(v,i){if(!v)e.push(i)});if(!e.length)return -1;var i=e[Math.floor(Math.random()*e.length)];cells[i]=Math.random()<.9?1:2;return i},
  paint:function(nw,pop){var bs=qa('i',board);bs.forEach(function(b,i){var v=cells[i];b.innerHTML=v?'<span class="mg-t'+(i===nw?' nw':pop[i]?' pop':'')+'" style="background:'+COL[Math.min(v,12)]+';width:100%;height:100%;'+(v>=7?'color:#fff':'')+'"><b>'+Math.pow(2,v)+'</b><small>'+N[Math.min(v,12)]+'</small></span>':''})},
  move:function(g,dir){var moved=false,pop={},self=this;function idx(r,c){return dir===0?r*4+c:dir===1?r*4+(3-c):dir===2?c*4+r:(3-c)*4+r}
   for(var r=0;r<4;r++){var line=[],ids=[];for(var c=0;c<4;c++){ids.push(idx(r,c));if(cells[idx(r,c)])line.push(cells[idx(r,c)])}var out=[],m=[];for(var i=0;i<line.length;i++){if(line[i]===line[i+1]){out.push(line[i]+1);m.push(true);g.add(Math.pow(2,line[i]+1));i++}else{out.push(line[i]);m.push(false)}}
    for(c=0;c<4;c++){var v=out[c]||0;if(cells[ids[c]]!==v)moved=true;cells[ids[c]]=v;if(m[c])pop[ids[c]]=1}}
   if(!moved)return;var nw=self.spawn();self.paint(nw,pop);var top=Math.max.apply(null,cells);if(top>g.top){g.top=top;g.info('Top: '+N[Math.min(top,12)])}
   if(!self.can())setTimeout(g.end,350)},
  can:function(){for(var i=0;i<16;i++){if(!cells[i])return true;if(i%4<3&&cells[i]===cells[i+1])return true;if(i<12&&cells[i]===cells[i+4])return true}return false},
  key:function(g,k){var m={ArrowLeft:0,a:0,A:0,ArrowRight:1,d:1,D:1,ArrowUp:2,w:2,W:2,ArrowDown:3,s:3,S:3}[k];if(m!=null)this.move(g,m)},
  down:function(g,p){g.sw=p},up:function(g,p){if(!g.sw||!p)return;var dx=p.x-g.sw.x,dy=p.y-g.sw.y;g.sw=null;if(Math.max(Math.abs(dx),Math.abs(dy))<20)return;this.move(g,Math.abs(dx)>Math.abs(dy)?(dx>0?1:0):(dy>0?3:2))},
  result:function(g){return g.score+' points'},tail:function(g){return 'You built up to '+N[Math.min(g.top,12)]+'. Real projects stack up the same way.'},brag:function(g){return 'I scored '+g.score+' in Merge the Stack and reached '+N[Math.min(g.top,12)]+'. Your turn!'}});
})();

/* 23 Bug Finder */
(function(){var S=8,B=10,grid,btns,bugs,open,flag,first,fm,lp;
 var g=mk('finder',{touch:false,noFocus:true,lower:true,
  init:function(g){grid=q('.bf-grid',g.st);grid.innerHTML='';btns=[];bugs=[];open=[];flag=[];first=true;fm=false;var fb=q('.bf-flag',g.st);fb.setAttribute('aria-pressed','false');
   for(var i=0;i<S*S;i++){var b=document.createElement('button');b.type='button';b.setAttribute('aria-label','Hidden square');b.dataset.i=i;grid.appendChild(b);btns.push(b);bugs.push(false);open.push(false);flag.push(false)}g.info(B+' bugs')},
  update:function(g){g.set(Math.floor(g.t))},
  save:function(g){return !g.lost},
  result:function(g){return g.lost?'A bug got through':'Shipped in '+g.score+'s'},tail:function(g){return g.lost?'Testing catches bugs before your visitors do.':'Clean code, zero bugs. Nice work.'},brag:function(g){return 'I cleared Bug Finder in '+g.score+' seconds. Can you beat it?'}});
 if(!g)return;
 function nb(i){var r=Math.floor(i/S),c=i%S,o=[];for(var dr=-1;dr<=1;dr++)for(var dc=-1;dc<=1;dc++){if(!dr&&!dc)continue;var rr=r+dr,cc=c+dc;if(rr>=0&&cc>=0&&rr<S&&cc<S)o.push(rr*S+cc)}return o}
 function place(safe){var ban=nb(safe).concat([safe]),n=0;while(n<B){var i=Math.floor(Math.random()*S*S);if(!bugs[i]&&ban.indexOf(i)<0){bugs[i]=true;n++}}}
 function reveal(i){if(open[i]||flag[i])return;open[i]=true;var n=nb(i).filter(function(k){return bugs[k]}).length,b=btns[i];b.className='o'+(n?' n'+n:'');b.textContent=n||'';b.setAttribute('aria-label',n?n+' bugs nearby':'Clear');if(!n)nb(i).forEach(reveal)}
 function check(){var c=0;open.forEach(function(o){if(o)c++});if(c===S*S-B){g.set(Math.floor(g.t));btns.forEach(function(b,i){if(bugs[i]){b.className='f';b.textContent='🐞'}});g.end()}}
 function tog(i){if(open[i])return;flag[i]=!flag[i];btns[i].className=flag[i]?'f':'';btns[i].textContent=flag[i]?'⚑':'';var f=flag.filter(Boolean).length;g.info((B-f)+' bugs')}
 function hit(i){if(!g.run)return;if(fm)return tog(i);if(flag[i]||open[i])return;if(first){first=false;place(i)}if(bugs[i]){g.lost=true;btns.forEach(function(b,k){if(bugs[k]){b.className='b';b.textContent='🐞'}});setTimeout(g.end,500);return}reveal(i);check()}
 var grd=q('#fz-finder .bf-grid'),longed=false;
 grd.addEventListener('click',function(e){var b=e.target.closest('button');if(!b)return;if(longed){longed=false;return}hit(+b.dataset.i)});
 grd.addEventListener('contextmenu',function(e){var b=e.target.closest('button');if(!b)return;e.preventDefault();if(g.run)tog(+b.dataset.i)});
 grd.addEventListener('pointerdown',function(e){var b=e.target.closest('button');if(!b||e.pointerType==='mouse')return;clearTimeout(lp);lp=setTimeout(function(){if(g.run){longed=true;tog(+b.dataset.i)}},420)});
 ['pointerup','pointerleave','pointercancel'].forEach(function(t){grd.addEventListener(t,function(){clearTimeout(lp)})});
 q('#fz-finder .bf-flag').addEventListener('click',function(){fm=!fm;this.setAttribute('aria-pressed',fm?'true':'false')});
})();

/* 24 Tic Tac Code */
(function(){var L=[[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]],bd,bs,busy,rnds;
 function win(b){for(var i=0;i<8;i++){var l=L[i];if(b[l[0]]&&b[l[0]]===b[l[1]]&&b[l[1]]===b[l[2]])return {p:b[l[0]],l:l}}return b.every(Boolean)?{p:'d'}:null}
 function mm(b,me){var w=win(b);if(w)return w.p==='r'?10:w.p==='p'?-10:0;var best=me?-99:99;for(var i=0;i<9;i++){if(b[i])continue;b[i]=me?'r':'p';var s=mm(b,!me);b[i]='';best=me?Math.max(best,s):Math.min(best,s)}return best}
 function robot(){var free=[];bd.forEach(function(v,i){if(!v)free.push(i)});var pick=-1;
  free.forEach(function(i){if(pick<0){bd[i]='r';if(win(bd)&&win(bd).p==='r')pick=i;bd[i]=''}});
  if(pick<0)free.forEach(function(i){if(pick<0){bd[i]='p';if(win(bd)&&win(bd).p==='p')pick=i;bd[i]=''}});
  if(pick<0&&Math.random()<.3)pick=free[Math.floor(Math.random()*free.length)];
  if(pick<0){var bv=-99;free.forEach(function(i){bd[i]='r';var s=mm(bd,false);bd[i]='';if(s>bv){bv=s;pick=i}})}return pick}
 var g=mk('ttt',{touch:false,noFocus:true,
  init:function(g){bs=qa('.tt-grid button',g.st);if(!bs.length){var gr=q('.tt-grid',g.st);for(var i=0;i<9;i++){var b=document.createElement('button');b.type='button';b.dataset.i=i;gr.appendChild(b)}bs=qa('.tt-grid button',g.st);bs.forEach(function(b){b.addEventListener('click',function(){tap(+b.dataset.i)})})}rnds=0;fresh()},
  result:function(g){return g.score+(g.score===1?' win':' wins')+' in a row'},tail:function(){return 'The robot got you this time.'},brag:function(g){return 'I beat the Tic Tac Code robot '+g.score+' times in a row. Can you?'}});
 if(!g)return;
 function paint(w){bs.forEach(function(b,i){b.textContent=bd[i]==='p'?'</>':bd[i]==='r'?'{ }':'';b.className=bd[i]==='p'?'p':bd[i]==='r'?'r':'';b.disabled=!!bd[i]||busy;b.setAttribute('aria-label',bd[i]==='p'?'Yours':bd[i]==='r'?'Robot':'Empty square '+(i+1))});if(w&&w.l)w.l.forEach(function(i){bs[i].classList.add('w')})}
 function fresh(){bd=['','','','','','','','',''];busy=false;rnds++;g.info('Round '+rnds);if(rnds%2===0){busy=true;paint();setTimeout(function(){bd[[0,2,4,6,8][Math.floor(Math.random()*5)]]='r';busy=false;paint()},350)}else paint()}
 function done(w){busy=true;paint(w);if(w.p==='p'){g.add(1);g.info('You win!');setTimeout(function(){if(g.run)fresh()},900)}else if(w.p==='d'){g.info('Draw');setTimeout(function(){if(g.run)fresh()},900)}else{g.info('Robot wins');setTimeout(g.end,900)}}
 function tap(i){if(!g.run||busy||bd[i])return;bd[i]='p';var w=win(bd);if(w)return done(w);busy=true;paint();setTimeout(function(){if(!g.run)return;bd[robot()]='r';busy=false;var w2=win(bd);if(w2)return done(w2);paint()},380)}
})();

/* 25 Perfect Loader */
(function(){var pct,bar,fill,msg,list,phase,v,spd,round,wait;
 var g=mk('loader',{space:true,
  init:function(g){var s=g.st;pct=q('.ld-pct',s);bar=q('.ld-bar',s);fill=q('.ld-bar i',s);msg=q('.ld-msg',s);list=q('.ld-rounds',s);list.innerHTML='';round=0;next(g)},
  update:function(g,dt){if(phase==='wait'){wait-=dt;if(wait<=0){phase='go';msg.textContent=''}return}if(phase!=='go')return;v+=spd*dt;if(v>=103){stop(g,true);return}show()},
  down:function(g){if(phase==='go')stop(g,false)},key:function(g,k){if(k===' '&&phase==='go')stop(g,false)},
  result:function(g){return g.score+' points'},tail:function(){return 'Out of 500. Our sites aim for 100% uptime, no crashes.'},brag:function(g){return 'I scored '+g.score+' out of 500 in Perfect Loader. Beat that!'}});
 if(!g)return;
 function show(){var p=Math.min(v,103);fill.style.width=Math.min(100,p)+'%';pct.textContent=p.toFixed(1)+'%';bar.classList.toggle('over',p>100)}
 function next(g){round++;if(round>5)return g.end();v=0;spd=55+round*16+rnd(-6,6);phase='wait';wait=.8;bar.classList.remove('over');show();msg.textContent='Round '+round+' of 5. Get ready...';g.info('Round '+round+'/5')}
 function stop(g,crash){phase='done';var pts=crash||v>100?0:Math.max(0,Math.round(100-(100-v)*5));g.add(pts);msg.textContent=crash||v>100?'Overflow! Server crashed. 0 points':v>=99.5?'Perfect! '+pts+' points':pts+' points';var li=document.createElement('li');li.textContent=pts;list.appendChild(li);show();setTimeout(function(){if(g.run)next(g)},1100)}
})();

/* 26 Word Unscramble */
(function(){var W=['website','server','domain','browser','cookie','backup','plugin','router','database','firewall','hosting','laptop','pixel','layout','python','script','search','upload','widget','mobile','cache','cloud','email','design','coding','keyboard','monitor','network','android','iphone','invoice','payment','password','security','sitemap','traffic','content','channel','storage','program'];
 var tiles,inp,skip,word,used;
 var g=mk('scramble',{touch:false,noFocus:true,
  init:function(g){tiles=q('.ws-tiles',g.st);inp=q('.ws-in',g.st);skip=q('.ws-skip',g.st);used=[];g.left=60;inp.disabled=false;inp.value='';inp.focus({preventScroll:true});next()},
  update:function(g,dt){g.left-=dt;g.info(Math.ceil(Math.max(0,g.left))+'s');if(g.left<=0)g.end()},
  stop:function(){inp.disabled=true;inp.blur();tiles.innerHTML='<span style="width:auto;padding:0 12px">'+word+'</span>'},
  result:function(g){return g.score+(g.score===1?' word':' words')},tail:function(){return 'The last word was shown above.'},brag:function(g){return 'I unscrambled '+g.score+' tech words in 60 seconds. Beat me!'}});
 if(!g)return;inp=q('#fz-scramble .ws-in');inp.disabled=true;
 function next(){var pool=W.filter(function(w){return used.indexOf(w)<0});if(!pool.length){used=[];pool=W}word=pool[Math.floor(Math.random()*pool.length)];used.push(word);var s;do{s=shuffle(word.split('')).join('')}while(s===word);tiles.classList.remove('ok');tiles.innerHTML=s.split('').map(function(c){return '<span>'+c+'</span>'}).join('')}
 inp.addEventListener('input',function(){if(!g.run)return;if(inp.value.trim().toLowerCase()===word){g.add(1);tiles.classList.add('ok');inp.value='';setTimeout(function(){if(g.run)next()},300)}});
 q('#fz-scramble .ws-skip').addEventListener('click',function(){if(!g.run)return;g.left-=3;inp.value='';next();inp.focus({preventScroll:true})});
})();

/* 27 Slide Puzzle */
(function(){var gr,pos,tiles;
 var g=mk('slide',{touch:false,lower:true,
  init:function(g){gr=q('.sp-grid',g.st);gr.innerHTML='';tiles=[];pos=[1,2,3,4,5,6,7,8,0];var last=-1;for(var n=0;n<120;n++){var e=pos.indexOf(0),opt=adj(e).filter(function(k){return k!==last});var k=opt[Math.floor(Math.random()*opt.length)];last=e;pos[e]=pos[k];pos[k]=0}
   if(solved())return this.init(g);
   for(var i=1;i<=8;i++){var b=document.createElement('button');b.type='button';b.textContent=i;b.dataset.n=i;b.setAttribute('aria-label','Tile '+i);gr.appendChild(b);tiles[i]=b;b.addEventListener('click',function(){tap(+this.dataset.n)})}paint();g.info('')},
  key:function(g,k){var e=pos.indexOf(0),r=Math.floor(e/3),c=e%3,t=-1;if(k==='ArrowLeft'&&c<2)t=e+1;if(k==='ArrowRight'&&c>0)t=e-1;if(k==='ArrowUp'&&r<2)t=e+3;if(k==='ArrowDown'&&r>0)t=e-3;if(t>=0)tap(pos[t])},
  update:function(g){g.info(Math.floor(g.t)+'s')},
  save:function(g){return g.won},
  result:function(g){return 'Solved in '+g.score+' moves'},tail:function(g){return Math.round(g.t)+' seconds. Order from chaos, just like a good site map.'},brag:function(g){return 'I solved the Slide Puzzle in '+g.score+' moves. Can you do fewer?'}});
 if(!g)return;
 function adj(e){var r=Math.floor(e/3),c=e%3,o=[];if(r>0)o.push(e-3);if(r<2)o.push(e+3);if(c>0)o.push(e-1);if(c<2)o.push(e+1);return o}
 function solved(){for(var i=0;i<8;i++)if(pos[i]!==i+1)return false;return true}
 function paint(){pos.forEach(function(n,i){if(!n)return;var b=tiles[n];b.style.left='calc('+(i%3)*33.333+'% + 3px)';b.style.top='calc('+Math.floor(i/3)*33.333+'% + 3px)';b.classList.toggle('ok',n===i+1)})}
 function tap(n){if(!g.run)return;var i=pos.indexOf(n),e=pos.indexOf(0);if(adj(e).indexOf(i)<0)return;pos[e]=n;pos[i]=0;g.add(1);paint();if(solved()){g.won=true;setTimeout(g.end,250)}}
})();

/* 28 Server Lights */
(function(){var N=5,gr,on,bs;
 var g=mk('lights',{touch:false,noFocus:true,lower:true,
  init:function(g){gr=q('.lo-grid',g.st);gr.innerHTML='';bs=[];on=[];for(var i=0;i<N*N;i++){on.push(false);var b=document.createElement('button');b.type='button';b.dataset.i=i;gr.appendChild(b);bs.push(b);b.addEventListener('click',function(){press(+this.dataset.i,true)})}
   var picks=shuffle(Array.apply(null,{length:N*N}).map(function(_,i){return i})).slice(0,6+Math.floor(Math.random()*3));picks.forEach(function(i){press(i,false)});if(on.every(function(v){return !v}))press(12,false);g.par=picks.length;paint();g.info('Solvable in '+picks.length)},
  update:function(){},
  save:function(g){return g.won},
  result:function(g){return 'All off in '+g.score+' moves'},tail:function(g){return g.score<=g.par?'That is the shortest route. Brilliant!':'It could be done in '+g.par+'. Try again?'},brag:function(g){return 'I switched off every Server Light in '+g.score+' moves. Can you?'}});
 if(!g)return;
 function flip(i){on[i]=!on[i]}
 function press(i,user){var r=Math.floor(i/N),c=i%N;flip(i);if(r>0)flip(i-N);if(r<N-1)flip(i+N);if(c>0)flip(i-1);if(c<N-1)flip(i+1);if(!user)return;if(!g.run)return;g.add(1);paint();if(on.every(function(v){return !v})){g.won=true;setTimeout(g.end,300)}}
 function paint(){bs.forEach(function(b,i){b.classList.toggle('on',on[i]);b.setAttribute('aria-label','Light '+(i+1)+(on[i]?', on':', off'))})}
})();

['swing','merge','finder','ttt','loader','scramble','slide','lights'].forEach(showBest);
})();
</script>
<?php }, 64 );
