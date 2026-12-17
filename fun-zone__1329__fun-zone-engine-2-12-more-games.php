/* Spider ITS Fun Zone engine 2 (16 Nov 2026)
 * Twelve more small games on /fun/: Spider Drop, Code Breaker, Data Snake, Lead Catcher, Firewall Defender,
 * Pop-up Panic, Icon Memory, Server Stack, Offline Runner, Speed Typer, Pattern Recall, Mini Golf.
 * Original builds by Spider ITS. Needs sits_is_fun_page() from Fun Zone engine 1.
 */
add_action( 'wp_head', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<style id="sits-fun2-css">
.sits-fun .fz-stage:not(.dk) .fz-hud{color:var(--ink)}
.sits-fun .fz-x{font-weight:600}
/* pop-up panic */
.sits-fun .fz-pops{position:absolute;inset:0}
.sits-fun .fz-pw{position:absolute;width:170px;border-radius:12px;background:#fff;box-shadow:0 14px 30px -12px rgba(14,11,61,.55);border:1px solid #d9e3f2;overflow:hidden;animation:fzPop .2s ease-out;font-size:13px;color:#0e0b3d}
@keyframes fzPop{from{transform:scale(.6);opacity:0}}
.sits-fun .fz-pw .bar{display:flex;align-items:center;justify-content:space-between;gap:6px;padding:4px 4px 4px 10px;background:#0e0b3d;color:#fff;font-weight:600;font-size:12px}
.sits-fun .fz-pw .x{width:30px;height:26px;border:0;border-radius:7px;background:#d93a3a;color:#fff;font:700 15px/1 Poppins,sans-serif;cursor:pointer}
.sits-fun .fz-pw p{margin:8px 10px 6px;font-size:13px;line-height:1.35;color:#0e0b3d!important}
.sits-fun .fz-pw .cta{margin:0 10px 10px;padding:6px 12px;border:0;border-radius:999px;background:linear-gradient(-137deg,#ff9f1c,#ffbf69);color:#3b2400;font:600 12px Poppins,sans-serif;cursor:pointer}
/* memory */
.sits-fun .fz-mem{position:absolute;inset:42px 14px 14px;display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:repeat(4,1fr);gap:8px}
.sits-fun .fz-mc{position:relative;border:0;padding:0;background:none;cursor:pointer;perspective:500px}
.sits-fun .fz-mc span{position:absolute;inset:0;border-radius:10px;display:grid;place-items:center;backface-visibility:hidden;-webkit-backface-visibility:hidden;transition:transform .35s}
.sits-fun .fz-mc .bk{background:linear-gradient(135deg,#202049,#0e0b3d);box-shadow:inset 0 0 0 2px rgba(77,184,241,.35)}
.sits-fun .fz-mc .bk::after{content:"";width:18px;height:18px;border-radius:50%;border:2px solid rgba(77,184,241,.7)}
.sits-fun .fz-mc .fr{background:#fff;border:1px solid #d9e3f2;transform:rotateY(180deg);color:#358aed}
.sits-fun .fz-mc .fr svg{width:58%;max-width:34px;height:auto}
.sits-fun .fz-mc.on .bk{transform:rotateY(180deg)}
.sits-fun .fz-mc.on .fr{transform:rotateY(360deg)}
.sits-fun .fz-mc.ok .fr{background:#eafaf1;border-color:#14804a;color:#14804a}
/* typer */
.sits-fun .fz-words{position:absolute;inset:0 0 56px}
.sits-fun .fz-word{position:absolute;padding:3px 10px;border-radius:999px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);font-size:15px;font-weight:600;color:#fff;white-space:nowrap}
.sits-fun .fz-word.m{background:rgba(77,184,241,.35);border-color:#4db8f1}
.sits-fun .fz-word.m i{color:#ffd27a;font-style:normal}
.sits-fun .fz-type{position:absolute;left:12px;right:12px;bottom:10px;font:500 16px Poppins,sans-serif;padding:10px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.3);background:rgba(255,255,255,.1);color:#fff;z-index:2}
.sits-fun .fz-type::placeholder{color:#a9b3d3}
.sits-fun .fz-type:focus{outline:none;border-color:#4db8f1}
/* pattern */
.sits-fun .fz-pads{position:absolute;top:44px;left:50%;transform:translateX(-50%);height:calc(100% - 58px);aspect-ratio:1;max-width:calc(100% - 28px);display:grid;grid-template-columns:1fr 1fr;gap:10px}
.sits-fun .fz-pads button{border:0;border-radius:18px;cursor:pointer;opacity:.45;transition:opacity .12s,transform .12s;box-shadow:inset 0 -6px 0 rgba(0,0,0,.18)}
.sits-fun .fz-pads button.lit{opacity:1;transform:scale(1.04)}
.sits-fun .fz-pads button:nth-child(1){background:#358aed;border-top-left-radius:60px}
.sits-fun .fz-pads button:nth-child(2){background:#4db8f1;border-top-right-radius:60px}
.sits-fun .fz-pads button:nth-child(3){background:#7a5af0;border-bottom-left-radius:60px}
.sits-fun .fz-pads button:nth-child(4){background:#ffb800;border-bottom-right-radius:60px}
.sits-fun .fz-pads button:focus-visible{outline:3px solid #0e0b3d;outline-offset:2px}
html.dark-mode .sits-fun .fz-pads button:focus-visible{outline-color:#fff}
@media (prefers-reduced-motion:reduce){.sits-fun .fz-pw{animation:none}.sits-fun .fz-mc span{transition:none}}
</style>
<?php }, 43 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<script id="sits-fun2-js" data-no-optimize="1" data-no-defer="1">
(function(){
var root=document.querySelector('.sits-fun');if(!root)return;
function q(s,r){return (r||root).querySelector(s)}function qa(s,r){return [].slice.call((r||root).querySelectorAll(s))}
function rnd(a,b){return a+Math.random()*(b-a)}
function load(){try{return JSON.parse(localStorage.getItem('sits_fun')||'{}')||{}}catch(e){return {}}}
var SUF={memory:' moves',runner:' m',golf:' strokes',simon:' rounds',stack:' floors'};
function showBest(k){var el=q('.fz-best[data-k="'+k+'"]'),v=load()[k];if(el&&v!=null&&(v||k==='memory'||k==='golf'))el.textContent='Best: '+v+(SUF[k]||'')}
function setBest(k,v,lower){var s=load(),old=s[k],b=old==null||(lower?v<old:v>old);if(b){s[k]=v;try{localStorage.setItem('sits_fun',JSON.stringify(s))}catch(e){}showBest(k)}return b}
function share(text){var url=location.href.split('#')[0];if(navigator.share){navigator.share({title:'Spider ITS Fun Zone',text:text,url:url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(text+' '+url),'_blank','noopener')}}
function fit(cv){var r=cv.getBoundingClientRect(),d=Math.min(2,window.devicePixelRatio||1);cv.width=Math.round(r.width*d);cv.height=Math.round(r.height*d);var x=cv.getContext('2d');x.setTransform(d,0,0,d,0,0);return {x:x,w:r.width,h:r.height}}
function rr(x,a,b,c,d,r){x.beginPath();if(x.roundRect)x.roundRect(a,b,c,d,r);else x.rect(a,b,c,d);x.fill()}

/* shared game shell */
function mk(id,cfg){var card=q('#fz-'+id);if(!card)return null;var st=q('.fz-stage',card),cv=q('canvas',st),over=q('.fz-over',st),sc=q('.fz-sc',st),xh=q('.fz-x',st);
 var g={id:id,st:st,cv:cv,run:false,score:0,keys:{},
  set:function(v){g.score=v;if(sc)sc.textContent=v},add:function(n){g.set(g.score+n)},info:function(t){if(xh)xh.textContent=t}};
 function loop(ts){if(!g.run)return;var dt=Math.min(.033,(ts-(g.last||ts))/1000);g.last=ts;g.t+=dt;if(cfg.update)cfg.update(g,dt);if(!g.run)return;if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop)}
 g.start=function(){if(cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h}else{g.w=st.clientWidth;g.h=st.clientHeight}g.set(0);g.t=0;g.last=0;g.keys={};over.hidden=true;if(cfg.touch!==false)st.classList.add('live');g.run=true;cfg.init(g);if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop);if(cfg.focus!==false&&!cfg.noFocus)st.focus({preventScroll:true})};
 g.end=function(){if(!g.run)return;g.run=false;st.classList.remove('live');if(cfg.draw)cfg.draw(g);if(cfg.stop)cfg.stop(g);var nb=(g.score||cfg.lower)?setBest(id,g.score,cfg.lower):false;
  over.innerHTML='<p><b>'+cfg.result(g)+(nb&&(g.score||cfg.lower)?', a new best!':'')+'</b>'+(cfg.tail?cfg.tail(g):'')+'</p><div class="fz-acts"><button type="button" class="fz-btn fz-again">Play again</button><button type="button" class="fz-btn fz-line fz-share">Challenge a friend</button></div>';over.hidden=false;
  q('.fz-again',over).addEventListener('click',g.start);q('.fz-share',over).addEventListener('click',function(){share(cfg.brag(g))});setTimeout(function(){q('.fz-again',over).focus({preventScroll:true})},50)};
 function pos(e){var r=(cv||st).getBoundingClientRect();return {x:e.clientX-r.left,y:e.clientY-r.top}}
 var tgt=cv||st;
 if(cfg.down)tgt.addEventListener('pointerdown',function(e){if(!g.run)return;if(cv){e.preventDefault();try{cv.setPointerCapture(e.pointerId)}catch(_){}}cfg.down(g,pos(e),e)});
 if(cfg.move)tgt.addEventListener('pointermove',function(e){if(g.run)cfg.move(g,pos(e),e)});
 if(cfg.up){tgt.addEventListener('pointerup',function(e){if(g.run)cfg.up(g,pos(e),e)});tgt.addEventListener('pointercancel',function(e){if(g.run)cfg.up(g,null,e)})}
 st.addEventListener('keydown',function(e){if(!g.run||e.target.tagName==='INPUT')return;var k=e.key;if(/^Arrow|^ $|^[wasd]$/i.test(k)){e.preventDefault();if(!g.keys[k]&&cfg.key)cfg.key(g,k);g.keys[k]=true}});
 st.addEventListener('keyup',function(e){g.keys[e.key]=false});
 q('.fz-play',over).addEventListener('click',g.start);
 window.addEventListener('resize',function(){if(g.run&&cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h;if(cfg.resize)cfg.resize(g)}});
 document.addEventListener('visibilitychange',function(){g.last=0});
 showBest(id);return g}

/* 9 Spider Drop */
function spider(x,cx,cy,r,col){x.strokeStyle=col;x.lineWidth=2;x.lineCap='round';for(var i=0;i<4;i++){var a=-.9+i*.6;x.beginPath();x.moveTo(cx-r*.4,cy);x.quadraticCurveTo(cx-r*1.4,cy+Math.sin(a)*r*1.6-r*.6,cx-r*1.9,cy+Math.sin(a)*r*1.8+r*.3);x.stroke();x.beginPath();x.moveTo(cx+r*.4,cy);x.quadraticCurveTo(cx+r*1.4,cy+Math.sin(a)*r*1.6-r*.6,cx+r*1.9,cy+Math.sin(a)*r*1.8+r*.3);x.stroke()}
 x.fillStyle=col;x.beginPath();x.arc(cx,cy,r,0,7);x.fill();x.beginPath();x.arc(cx,cy-r*.95,r*.6,0,7);x.fill();x.fillStyle='#0e0b3d';x.beginPath();x.arc(cx-r*.25,cy-r*1.05,r*.16,0,7);x.arc(cx+r*.25,cy-r*1.05,r*.16,0,7);x.fill()}
mk('drop',{
 init:function(g){g.sx=g.w*.25;g.y=g.h/2;g.vy=0;g.p=[];g.nx=.7},
 down:function(g){g.vy=-285},key:function(g,k){if(k===' '||k==='ArrowUp')g.vy=-285},
 update:function(g,dt){g.vy+=880*dt;g.y+=g.vy*dt;g.nx-=dt;var sp=150+g.score*2.5;
  if(g.nx<=0){var gap=Math.max(108,150-g.score*2.5);g.p.push({x:g.w+30,gy:rnd(26+gap/2,g.h-26-gap/2),gap:gap,ok:false});g.nx=Math.max(1.05,1.5-g.score*.02)}
  for(var i=0;i<g.p.length;i++){var p=g.p[i];p.x-=sp*dt;if(g.sx+11>p.x&&g.sx-11<p.x+46&&(g.y-11<p.gy-p.gap/2||g.y+11>p.gy+p.gap/2))return g.end();if(!p.ok&&p.x+46<g.sx-11){p.ok=true;g.add(1)}}
  g.p=g.p.filter(function(p){return p.x>-60});if(g.y>g.h-10||g.y<10)g.end()},
 draw:function(g){var x=g.x;x.clearRect(0,0,g.w,g.h);g.p.forEach(function(p){[[0,p.gy-p.gap/2],[p.gy+p.gap/2,g.h]].forEach(function(s){x.fillStyle='#2a2f75';rr(x,p.x,s[0]-6,46,s[1]-s[0]+12,6);x.fillStyle='#3ddc84';for(var yy=s[0]+8;yy<s[1]-8;yy+=14){x.fillRect(p.x+8,yy,4,4)}x.fillStyle='rgba(255,255,255,.12)';for(yy=s[0]+8;yy<s[1]-8;yy+=14)x.fillRect(p.x+16,yy+1,22,2)})});
  x.save();x.translate(g.sx,g.y);x.rotate(Math.max(-.5,Math.min(.6,g.vy/600)));spider(x,0,4,8,'#4db8f1');x.restore()},
 result:function(g){return g.score+' racks passed'},tail:function(){return 'Light and quick, just like the websites we build.'},brag:function(g){return 'I got past '+g.score+' server racks in Spider Drop. Beat that!'}});

/* 10 Code Breaker */
mk('breaker',{
 init:function(g){g.pw=Math.min(96,g.w*.22);g.px=g.w/2;g.lives=3;g.lvl=1;g.build=function(){var cols=Math.max(6,Math.floor((g.w-20)/58)),bw=(g.w-20)/cols;g.br=[];for(var r=0;r<4;r++)for(var c=0;c<cols;c++)g.br.push({x:10+c*bw+3,y:44+r*22,w:bw-6,h:16,r:r,on:true})};g.reset=function(){g.b={x:g.px,y:g.h-34,vx:0,vy:0,stuck:true}};g.launch=function(){var s=280*(1+(g.lvl-1)*.1),a=rnd(-.5,.5);g.b.stuck=false;g.b.vx=s*Math.sin(a);g.b.vy=-s*Math.cos(a)};g.build();g.reset();g.info('3 lives')},
 down:function(g,p){g.px=p.x;if(g.b.stuck)g.launch()},move:function(g,p){g.px=p.x},key:function(g,k){if(k===' '&&g.b.stuck)g.launch()},
 update:function(g,dt){var b=g.b;if(g.keys.ArrowLeft)g.px-=480*dt;if(g.keys.ArrowRight)g.px+=480*dt;g.px=Math.max(g.pw/2,Math.min(g.w-g.pw/2,g.px));
  if(b.stuck){b.x=g.px;b.y=g.h-34;return}b.x+=b.vx*dt;b.y+=b.vy*dt;
  if(b.x<7){b.x=7;b.vx=Math.abs(b.vx)}if(b.x>g.w-7){b.x=g.w-7;b.vx=-Math.abs(b.vx)}if(b.y<7){b.y=7;b.vy=Math.abs(b.vy)}
  if(b.vy>0&&b.y>g.h-34&&b.y<g.h-18&&Math.abs(b.x-g.px)<g.pw/2+6){var s=Math.hypot(b.vx,b.vy),o=Math.max(-1,Math.min(1,(b.x-g.px)/(g.pw/2)));b.vx=s*Math.sin(o*1.05);b.vy=-s*Math.cos(o*1.05);b.y=g.h-34}
  for(var i=0;i<g.br.length;i++){var k=g.br[i];if(!k.on)continue;var cx=Math.max(k.x,Math.min(b.x,k.x+k.w)),cy=Math.max(k.y,Math.min(b.y,k.y+k.h));if(Math.hypot(b.x-cx,b.y-cy)<7){k.on=false;g.add(10);if(cx===k.x||cx===k.x+k.w)b.vx*=-1;else b.vy*=-1;break}}
  if(g.br.every(function(k){return !k.on})){g.lvl++;g.build();g.reset()}
  if(b.y>g.h+10){g.lives--;g.info(g.lives+(g.lives===1?' life':' lives'));if(g.lives<=0)return g.end();g.reset()}},
 draw:function(g){var x=g.x,C=['#ff6b6b','#ffb800','#4db8f1','#3ddc84'];x.clearRect(0,0,g.w,g.h);g.br.forEach(function(k){if(!k.on)return;x.fillStyle=C[k.r];rr(x,k.x,k.y,k.w,k.h,4)});x.fillStyle='#fff';rr(x,g.px-g.pw/2,g.h-26,g.pw,10,5);x.beginPath();x.arc(g.b.x,g.b.y,7,0,7);x.fill();
  if(g.b.stuck){x.fillStyle='rgba(255,255,255,.7)';x.font='500 13px Poppins,sans-serif';x.textAlign='center';x.fillText('Tap to launch',g.w/2,g.h-60)}},
 result:function(g){return g.score+' points'},tail:function(g){return 'You reached level '+g.lvl+'.'},brag:function(g){return 'I scored '+g.score+' in Code Breaker. Can you break more?'}});

/* 11 Data Snake */
mk('snake',{
 init:function(g){g.cs=20;g.cols=Math.floor(g.w/g.cs);g.rows=Math.floor(g.h/g.cs);g.ox=(g.w-g.cols*g.cs)/2;g.oy=(g.h-g.rows*g.cs)/2;var m=Math.floor(g.rows/2);g.sn=[{x:5,y:m},{x:4,y:m},{x:3,y:m}];g.d={x:1,y:0};g.nd={x:1,y:0};g.acc=0;g.step=.13;g.food=function(){var f;do{f={x:Math.floor(Math.random()*g.cols),y:Math.floor(Math.random()*g.rows)}}while(g.sn.some(function(s){return s.x===f.x&&s.y===f.y}));g.f=f};g.food()},
 key:function(g,k){var m={ArrowUp:[0,-1],w:[0,-1],W:[0,-1],ArrowDown:[0,1],s:[0,1],S:[0,1],ArrowLeft:[-1,0],a:[-1,0],A:[-1,0],ArrowRight:[1,0],d:[1,0],D:[1,0]}[k];if(m&&!(m[0]===-g.d.x&&m[1]===-g.d.y))g.nd={x:m[0],y:m[1]}},
 down:function(g,p){g.sw=p},up:function(g,p){if(!g.sw||!p)return;var dx=p.x-g.sw.x,dy=p.y-g.sw.y;g.sw=null;if(Math.max(Math.abs(dx),Math.abs(dy))<18)return;var k=Math.abs(dx)>Math.abs(dy)?(dx>0?'ArrowRight':'ArrowLeft'):(dy>0?'ArrowDown':'ArrowUp');this.key(g,k)},
 update:function(g,dt){g.acc+=dt;while(g.acc>=g.step){g.acc-=g.step;g.d=g.nd;var h={x:g.sn[0].x+g.d.x,y:g.sn[0].y+g.d.y};
  if(h.x<0||h.y<0||h.x>=g.cols||h.y>=g.rows||g.sn.some(function(s){return s.x===h.x&&s.y===h.y}))return g.end();g.sn.unshift(h);
  if(h.x===g.f.x&&h.y===g.f.y){g.add(1);g.step=Math.max(.065,g.step-.003);g.food()}else g.sn.pop()}},
 draw:function(g){var x=g.x,cs=g.cs;x.clearRect(0,0,g.w,g.h);x.fillStyle='rgba(255,255,255,.06)';for(var i=0;i<g.cols;i++)for(var j=0;j<g.rows;j++)x.fillRect(g.ox+i*cs+cs/2-1,g.oy+j*cs+cs/2-1,2,2);
  x.fillStyle='#ffd27a';x.save();x.translate(g.ox+g.f.x*cs+cs/2,g.oy+g.f.y*cs+cs/2);x.rotate(Math.PI/4);x.fillRect(-5,-5,10,10);x.restore();
  g.sn.forEach(function(s,k){x.fillStyle=k?'rgba(77,184,241,'+Math.max(.35,1-k*.03)+')':'#fff';rr(x,g.ox+s.x*cs+1,g.oy+s.y*cs+1,cs-2,cs-2,5)})},
 result:function(g){return g.score+' data packets'},tail:function(){return 'Swipe or use the arrow keys to steer.'},brag:function(g){return 'My Data Snake ate '+g.score+' packets. Your turn!'}});

/* 12 Lead Catcher */
mk('catcher',{
 init:function(g){g.bx=g.w/2;g.it=[];g.lives=3;g.nx=.4;g.fx=[];g.info('3 lives')},
 move:function(g,p){g.bx=p.x},down:function(g,p){g.bx=p.x},
 update:function(g,dt){if(g.keys.ArrowLeft)g.bx-=430*dt;if(g.keys.ArrowRight)g.bx+=430*dt;g.bx=Math.max(40,Math.min(g.w-40,g.bx));g.nx-=dt;
  if(g.nx<=0){g.it.push({x:rnd(18,g.w-18),y:-18,v:rnd(105,145)+g.t*3,good:Math.random()<.68});g.nx=Math.max(.32,.85-g.t*.012)}
  for(var i=g.it.length-1;i>=0;i--){var o=g.it[i];o.y+=o.v*dt;if(o.y>g.h-48&&o.y<g.h-18&&Math.abs(o.x-g.bx)<44){g.it.splice(i,1);if(o.good){g.add(1);g.fx.push({x:o.x,y:o.y,t:.6,s:'+1'})}else{g.lives--;g.fx.push({x:o.x,y:o.y,t:.8,s:'Spam!'});g.info(g.lives+(g.lives===1?' life':' lives'));if(g.lives<=0)return g.end()}}else if(o.y>g.h+20)g.it.splice(i,1)}
  g.fx.forEach(function(f){f.t-=dt;f.y-=40*dt});g.fx=g.fx.filter(function(f){return f.t>0})},
 draw:function(g){var x=g.x;x.clearRect(0,0,g.w,g.h);g.it.forEach(function(o){if(o.good){x.fillStyle='#3ddc84';x.beginPath();x.arc(o.x,o.y,13,0,7);x.fill();x.strokeStyle='#0b3d22';x.lineWidth=3;x.beginPath();x.moveTo(o.x-6,o.y);x.lineTo(o.x-1,o.y+5);x.lineTo(o.x+6,o.y-5);x.stroke()}
  else{x.fillStyle='#ff6b6b';rr(x,o.x-14,o.y-10,28,20,4);x.strokeStyle='#fff';x.lineWidth=2;x.beginPath();x.moveTo(o.x-14,o.y-9);x.lineTo(o.x,o.y+2);x.lineTo(o.x+14,o.y-9);x.stroke()}});
  x.fillStyle='#4db8f1';x.beginPath();x.moveTo(g.bx-42,g.h-44);x.lineTo(g.bx+42,g.h-44);x.lineTo(g.bx+32,g.h-14);x.lineTo(g.bx-32,g.h-14);x.fill();x.fillStyle='#0e0b3d';x.font='600 11px Poppins,sans-serif';x.textAlign='center';x.fillText('INBOX',g.bx,g.h-25);
  g.fx.forEach(function(f){x.globalAlpha=Math.min(1,f.t*2);x.fillStyle=f.s==='+1'?'#3ddc84':'#ff6b6b';x.font='700 16px Poppins,sans-serif';x.fillText(f.s,f.x,f.y);x.globalAlpha=1})},
 result:function(g){return g.score+' leads caught'},tail:function(){return 'Catch green leads, dodge red spam. <a href="https://spiderits.com/contact/">We help businesses get real leads</a>.'},brag:function(g){return 'I caught '+g.score+' leads in Lead Catcher. Beat me!'}});

/* 13 Firewall Defender */
mk('defender',{
 init:function(g){g.a=-Math.PI/2;g.bu=[];g.vi=[];g.lives=3;g.nx=.6;g.fire=false;g.cool=0;g.info('3 lives')},
 aim:function(g,p){var a=Math.atan2(p.y-(g.h-22),p.x-g.w/2);g.a=Math.max(-Math.PI+.12,Math.min(-.12,a))},
 down:function(g,p){this.aim(g,p);g.fire=true},move:function(g,p){this.aim(g,p)},up:function(g){g.fire=false},
 update:function(g,dt){if(g.keys.ArrowLeft)g.a=Math.max(-Math.PI+.12,g.a-2.6*dt);if(g.keys.ArrowRight)g.a=Math.min(-.12,g.a+2.6*dt);g.cool-=dt;
  if((g.fire||g.keys[' '])&&g.cool<=0){g.bu.push({x:g.w/2+Math.cos(g.a)*26,y:g.h-22+Math.sin(g.a)*26,vx:Math.cos(g.a)*540,vy:Math.sin(g.a)*540});g.cool=.15}
  g.nx-=dt;if(g.nx<=0){g.vi.push({x:rnd(20,g.w-20),y:-14,v:rnd(38,62)+g.t*1.6,ph:rnd(0,6)});g.nx=Math.max(.42,1.15-g.t*.014)}
  g.bu.forEach(function(b){b.x+=b.vx*dt;b.y+=b.vy*dt});g.bu=g.bu.filter(function(b){return b.y>-10&&b.x>-10&&b.x<g.w+10});
  for(var i=g.vi.length-1;i>=0;i--){var v=g.vi[i];v.y+=v.v*dt;v.x+=Math.sin(v.ph+g.t*2)*24*dt;var hit=false;for(var j=g.bu.length-1;j>=0;j--){if(Math.hypot(g.bu[j].x-v.x,g.bu[j].y-v.y)<16){g.bu.splice(j,1);hit=true;break}}
   if(hit){g.vi.splice(i,1);g.add(1);continue}if(v.y>g.h-40){g.vi.splice(i,1);g.lives--;g.info(g.lives+(g.lives===1?' life':' lives'));if(g.lives<=0)return g.end()}}},
 draw:function(g){var x=g.x;x.clearRect(0,0,g.w,g.h);x.fillStyle='rgba(255,107,107,.35)';for(var i=0;i<g.w;i+=24){rr(x,i+1,g.h-34+((i/24)%2)*0,22,8,2)}
  g.vi.forEach(function(v){x.strokeStyle='#ff6b6b';x.lineWidth=2;for(var k=0;k<8;k++){var a=k*Math.PI/4+g.t;x.beginPath();x.moveTo(v.x+Math.cos(a)*9,v.y+Math.sin(a)*9);x.lineTo(v.x+Math.cos(a)*15,v.y+Math.sin(a)*15);x.stroke()}x.fillStyle='#b44cff';x.beginPath();x.arc(v.x,v.y,10,0,7);x.fill();x.fillStyle='#fff';x.beginPath();x.arc(v.x-3,v.y-2,2,0,7);x.arc(v.x+3,v.y-2,2,0,7);x.fill()});
  x.fillStyle='#ffd27a';g.bu.forEach(function(b){x.beginPath();x.arc(b.x,b.y,3.5,0,7);x.fill()});
  x.save();x.translate(g.w/2,g.h-22);x.rotate(g.a);x.fillStyle='#cfd8ff';rr(x,0,-5,28,10,4);x.restore();x.fillStyle='#4db8f1';x.beginPath();x.arc(g.w/2,g.h-20,15,Math.PI,0);x.fill();x.fillRect(g.w/2-24,g.h-20,48,8)},
 result:function(g){return g.score+' viruses stopped'},tail:function(){return 'Real attacks never stop. <a href="https://spiderits.com/security-audit/">Get a website security audit</a>.'},brag:function(g){return 'My firewall stopped '+g.score+' viruses. Can yours?'}});

/* 14 Pop-up Panic */
(function(){var P=[['You won a phone!','Claim now'],['Subscribe now!','Yes please'],['Allow all cookies?','Accept all'],['99% off today only','Buy now'],['Download free RAM','Download'],['Your phone is slow!','Fix it'],['Rate us 5 stars','Rate'],['Spin the wheel!','Spin']];
 var box;var g=mk('popup',{touch:false,noFocus:true,
 init:function(g){box=q('.fz-pops',g.st);box.innerHTML='';g.nx=.2;g.info('0 open')},
 update:function(g,dt){g.nx-=dt;if(g.nx<=0){spawn(g);g.nx=Math.max(.42,1.05-g.t*.013)}var n=box.children.length;g.info(n+' open');if(n>=6)g.end()},
 stop:function(){},
 result:function(g){return g.score+' pop-ups closed'},tail:function(){return 'Annoying pop-ups push visitors away. The sites we build respect them.'},brag:function(g){return 'I survived Pop-up Panic and closed '+g.score+' pop-ups!'}});
 if(!g)return;
 function spawn(g){var t=P[Math.floor(Math.random()*P.length)],w=g.st.clientWidth,h=g.st.clientHeight,d=document.createElement('div');d.className='fz-pw';d.style.left=rnd(6,Math.max(8,w-176))+'px';d.style.top=rnd(36,Math.max(40,h-110))+'px';
  d.innerHTML='<div class="bar"><span>Special offer</span><button type="button" class="x" aria-label="Close pop-up">x</button></div><p></p><button type="button" class="cta"></button>';q('p',d).textContent=t[0];q('.cta',d).textContent=t[1];
  q('.x',d).addEventListener('click',function(){if(!g.run)return;d.remove();g.add(1)});q('.cta',d).addEventListener('click',function(){if(!g.run)return;spawn(g);spawn(g)});box.appendChild(d)}})();

/* 15 Icon Memory */
(function(){var I={cloud:'<path d="M7 18h10a4 4 0 0 0 .5-8 6 6 0 0 0-11.4 1.5A3.3 3.3 0 0 0 7 18z"/>',lock:'<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',cart:'<circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/><path d="M3 4h2l2.3 11h10.4L20 8H6.3"/>',phone:'<rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/>',bug:'<ellipse cx="12" cy="14" rx="5" ry="6"/><path d="M12 8V6M9 6l-2-2M15 6l2-2M7 12H4M20 12h-3M7 17l-3 2M17 17l3 2"/>',globe:'<circle cx="12" cy="12" r="8"/><path d="M4 12h16M12 4c3 3 3 13 0 16M12 4c-3 3-3 13 0 16"/>',code:'<path d="m8 8-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/>',rocket:'<path d="M12 3c4 2 6 6 5 11l-3 3h-4l-3-3c-1-5 1-9 5-11z"/><circle cx="12" cy="10" r="1.6"/><path d="M9 17l-2 4M15 17l2 4"/>'};
 var grid,first,lock,matched,timer;var g=mk('memory',{touch:false,noFocus:true,lower:true,
 init:function(g){grid=q('.fz-mem',g.st);var k=Object.keys(I),deck=k.concat(k).sort(function(){return Math.random()-.5});grid.innerHTML='';first=null;lock=false;matched=0;g.info('0s');
  deck.forEach(function(n){var b=document.createElement('button');b.type='button';b.className='fz-mc';b.dataset.n=n;b.setAttribute('aria-label','Hidden card');b.innerHTML='<span class="bk"></span><span class="fr"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'+I[n]+'</svg></span>';b.addEventListener('click',function(){flip(g,b)});grid.appendChild(b)})},
 update:function(g){g.info(Math.floor(g.t)+'s')},
 result:function(g){return 'Done in '+g.score+' moves'},tail:function(g){return Math.round(g.t)+' seconds. A sharp memory is great for spotting design details.'},brag:function(g){return 'I finished Icon Memory in '+g.score+' moves. Can you do better?'}});
 if(!g)return;
 function flip(g,b){if(!g.run||lock||b.classList.contains('on'))return;b.classList.add('on');b.setAttribute('aria-label',b.dataset.n);if(!first){first=b;return}g.add(1);
  if(first.dataset.n===b.dataset.n){first.classList.add('ok');b.classList.add('ok');first=null;matched++;if(matched===8)setTimeout(g.end,450)}
  else{lock=true;var a=first;first=null;setTimeout(function(){a.classList.remove('on');b.classList.remove('on');a.setAttribute('aria-label','Hidden card');b.setAttribute('aria-label','Hidden card');lock=false},750)}}})();

/* 16 Server Stack */
mk('stack',{
 init:function(g){var w0=Math.min(160,g.w*.42);g.bl=[{x:g.w/2-w0/2,w:w0}];g.c={x:-w0,w:w0,dir:1};g.sp=150;g.bh=22;g.cam=0;g.cut=[]},
 place:function(g){var p=g.bl[g.bl.length-1],c=g.c,l=Math.max(c.x,p.x),r=Math.min(c.x+c.w,p.x+p.w),ov=r-l;if(ov<=0){g.cut.push({x:c.x,w:c.w,y:g.bl.length,v:0});return g.end()}
  if(Math.abs(c.x-p.x)<5){l=p.x;ov=p.w}else{g.cut.push({x:c.x<p.x?c.x:r,w:c.w-ov,y:g.bl.length,v:0})}g.bl.push({x:l,w:ov});g.add(1);var dir=g.score%2?-1:1;g.c={x:dir>0?-ov:g.w,w:ov,dir:dir};g.sp=Math.min(380,g.sp+9)},
 down:function(g){this.place(g)},key:function(g,k){if(k===' ')this.place(g)},
 update:function(g,dt){var c=g.c;c.x+=c.dir*g.sp*dt;if(c.x>g.w-c.w*.3){c.dir=-1}if(c.x<-c.w*.7){c.dir=1}var tc=Math.max(0,(g.bl.length+1)*g.bh-g.h*.6);g.cam+=(tc-g.cam)*Math.min(1,dt*6);g.cut.forEach(function(k){k.v+=900*dt;k.dy=(k.dy||0)+k.v*dt})},
 draw:function(g){var x=g.x,bh=g.bh;x.clearRect(0,0,g.w,g.h);function blk(b,i,dy){var y=g.h-14-(i+1)*bh+g.cam+(dy||0);x.fillStyle='hsl('+(205+i*7)%360+',80%,'+(58-Math.min(20,i))+'%)';rr(x,b.x,y,b.w,bh-3,4);x.fillStyle='#3ddc84';if(b.w>24){x.fillRect(b.x+8,y+8,4,4);x.fillRect(b.x+16,y+8,4,4)}x.fillStyle='rgba(255,255,255,.25)';if(b.w>60)x.fillRect(b.x+28,y+9,b.w-40,2)}
  g.bl.forEach(function(b,i){blk(b,i)});g.cut.forEach(function(k){x.globalAlpha=.6;blk(k,k.y,k.dy);x.globalAlpha=1});if(g.run)blk(g.c,g.bl.length)},
 result:function(g){return g.score+' floors'},tail:function(){return 'Tap at the right moment. Perfect drops keep the full width.'},brag:function(g){return 'I stacked '+g.score+' servers in Server Stack. Go higher!'}});

/* 17 Offline Runner */
mk('runner',{
 init:function(g){g.y=0;g.vy=0;g.ob=[];g.nx=1.1;g.dist=0;g.gr=g.h-38},
 jump:function(g){if(g.y<=0.5)g.vy=560},down:function(g){this.jump(g)},key:function(g,k){if(k===' '||k==='ArrowUp'||k==='w'||k==='W')this.jump(g)},
 update:function(g,dt){var sp=250+g.t*9;g.dist+=sp*dt;g.set(Math.floor(g.dist/40));g.vy-=1550*dt;g.y+=g.vy*dt;if(g.y<0){g.y=0;g.vy=0}
  g.nx-=dt;if(g.nx<=0){var tall=Math.random()<.35;g.ob.push({x:g.w+20,w:tall?18:rnd(20,30),h:tall?rnd(40,50):rnd(22,32)});g.nx=rnd(.85,1.6)*Math.max(.6,260/sp)}
  for(var i=0;i<g.ob.length;i++){var o=g.ob[i];o.x-=sp*dt;if(o.x<74&&o.x+o.w>50&&g.y<o.h-2)return g.end()}g.ob=g.ob.filter(function(o){return o.x>-40})},
 draw:function(g){var x=g.x,gr=g.gr;x.clearRect(0,0,g.w,g.h);x.strokeStyle='rgba(255,255,255,.5)';x.lineWidth=2;x.beginPath();x.moveTo(0,gr);x.lineTo(g.w,gr);x.stroke();x.fillStyle='rgba(255,255,255,.18)';var off=(g.dist||0)%40;for(var i=-off;i<g.w;i+=40)x.fillRect(i,gr+8,14,2);
  g.ob.forEach(function(o){x.fillStyle='#ffb800';rr(x,o.x,gr-o.h,o.w,o.h,4);x.fillStyle='#0e0b3d';for(var yy=gr-o.h+6;yy<gr-4;yy+=10)x.fillRect(o.x+3,yy,o.w-6,3)});
  var by=gr-g.y,leg=g.y>0?0:Math.sin((g.dist||0)/9)*5;x.strokeStyle='#4db8f1';x.lineWidth=3;x.beginPath();x.moveTo(56,by-8);x.lineTo(54+leg,by);x.moveTo(68,by-8);x.lineTo(70-leg,by);x.stroke();x.fillStyle='#4db8f1';rr(x,50,by-34,24,26,7);x.fillStyle='#0e0b3d';x.fillRect(64,by-28,6,5);x.strokeStyle='#cfd8ff';x.lineWidth=2;x.beginPath();x.moveTo(62,by-34);x.lineTo(62,by-42);x.stroke();x.fillStyle='#ffd27a';x.beginPath();x.arc(62,by-43,3,0,7);x.fill()},
 result:function(g){return g.score+' m'},tail:function(){return 'Your site should never go offline. <a href="https://spiderits.com/web-security-maintenance/">Ask about website care</a>.'},brag:function(g){return 'I ran '+g.score+' m in Offline Runner. Catch me!'}});

/* 18 Speed Typer */
(function(){var W=['html','css','php','react','domain','server','hosting','cache','pixel','cookie','browser','laravel','wordpress','database','backup','firewall','plugin','router','script','mobile','design','logo','seo','email','cloud','token','widget','layout','button','python','mouse','laptop','wifi','upload','search','design','bkash','invoice','app','website'];
 var area,inp,ws;var g=mk('typer',{touch:false,noFocus:true,
 init:function(g){area=q('.fz-words',g.st);inp=q('.fz-type',g.st);area.innerHTML='';ws=[];g.lives=3;g.nx=.3;g.info('3 lives');inp.value='';inp.disabled=false;inp.focus({preventScroll:true})},
 update:function(g,dt){g.nx-=dt;var aw=area.clientWidth,ah=area.clientHeight;if(g.nx<=0){var t=W[Math.floor(Math.random()*W.length)],e=document.createElement('span');e.className='fz-word';e.textContent=t;area.appendChild(e);ws.push({t:t,e:e,x:rnd(8,Math.max(10,aw-e.offsetWidth-8)),y:-24,v:rnd(26,36)+g.t*.9});g.nx=Math.max(.9,2.1-g.t*.03)}
  for(var i=ws.length-1;i>=0;i--){var o=ws[i];o.y+=o.v*dt;o.e.style.transform='translate('+o.x+'px,'+o.y+'px)';if(o.y>ah-26){o.e.remove();ws.splice(i,1);g.lives--;g.info(g.lives+(g.lives===1?' life':' lives'));if(g.lives<=0)return g.end()}}},
 stop:function(){inp.disabled=true;inp.blur()},
 result:function(g){return g.score+' letters typed'},tail:function(){return 'Fast fingers! We are just as quick with support.'},brag:function(g){return 'I scored '+g.score+' in Speed Typer. Type faster than me!'}});
 if(!g)return;inp=q('#fz-typer .fz-type');inp.disabled=true;
 inp.addEventListener('input',function(){if(!g.run)return;var v=inp.value.trim().toLowerCase(),hit=-1;ws.forEach(function(o,k){var m=v&&o.t.indexOf(v)===0;o.e.classList.toggle('m',!!m);o.e.innerHTML=m?'<i>'+o.t.slice(0,v.length)+'</i>'+o.t.slice(v.length):o.t;if(o.t===v&&hit<0)hit=k});
  if(hit>=0){var o=ws[hit];o.e.remove();ws.splice(hit,1);g.add(o.t.length);inp.value=''}});})();

/* 19 Pattern Recall */
(function(){var pads,seq,idx,lock,ac;var F=[262,330,392,523];
 function tone(i){try{if(!ac)ac=new (window.AudioContext||window.webkitAudioContext)();var o=ac.createOscillator(),gn=ac.createGain();o.frequency.value=F[i];o.type='sine';gn.gain.value=.05;o.connect(gn);gn.connect(ac.destination);o.start();gn.gain.exponentialRampToValueAtTime(.0001,ac.currentTime+.25);o.stop(ac.currentTime+.26)}catch(e){}}
 function lit(i,ms){pads[i].classList.add('lit');tone(i);setTimeout(function(){pads[i].classList.remove('lit')},ms||300)}
 var g=mk('simon',{touch:false,noFocus:true,
 init:function(g){pads=qa('.fz-pads button',g.st);seq=[];g.info('Watch');next(g)},
 result:function(g){return g.score+' rounds'},tail:function(g){return 'The pattern had '+(g.score+1)+' steps when you slipped.'},brag:function(g){return 'I remembered '+g.score+' rounds in Pattern Recall. Can you?'}});
 if(!g)return;pads=qa('#fz-simon .fz-pads button');
 function next(g){seq.push(Math.floor(Math.random()*4));idx=0;lock=true;g.info('Watch');var sp=Math.max(260,560-seq.length*20);seq.forEach(function(p,k){setTimeout(function(){if(g.run)lit(p,sp*.6)},500+k*sp)});setTimeout(function(){lock=false;if(g.run)g.info('Your turn')},500+seq.length*sp)}
 pads.forEach(function(b,i){b.addEventListener('click',function(){if(!g.run||lock)return;lit(i,200);if(i!==seq[idx]){g.info('Oops');setTimeout(g.end,350);return}idx++;if(idx===seq.length){g.set(seq.length);lock=true;setTimeout(function(){next(g)},650)}})})})();

/* 20 Mini Golf */
(function(){var L=[{s:[.1,.5],h:[.9,.5],w:[[.46,0,.07,.62]]},{s:[.08,.82],h:[.9,.2],w:[[.3,.32,.06,.68],[.62,0,.06,.66]]},{s:[.1,.25],h:[.84,.5],w:[[.68,.16,.28,.06],[.68,.78,.28,.06],[.93,.16,.07,.68],[.36,.3,.08,.4]]},{s:[.08,.15],h:[.9,.85],w:[[.24,0,.06,.46],[.24,.62,.06,.38],[.56,.22,.06,.78],[.56,0,.06,.1]]}];
 var g=mk('golf',{lower:true,
 init:function(g){g.hole=0;g.on=0;g.load()},
 down:function(g,p){if(g.mv||g.sink)return;g.drag={sx:p.x,sy:p.y,x:p.x,y:p.y}},move:function(g,p){if(g.drag){g.drag.x=p.x;g.drag.y=p.y}},
 up:function(g){var d=g.drag;g.drag=null;if(!d)return;var dx=d.sx-d.x,dy=d.sy-d.y,pl=Math.min(120,Math.hypot(dx,dy));if(pl<6)return;var a=Math.atan2(dy,dx);g.b.vx=Math.cos(a)*pl*5.2;g.b.vy=Math.sin(a)*pl*5.2;g.mv=true;g.add(1);g.on++;g.info('Hole '+(g.hole+1)+' of 4')},
 update:function(g,dt){var b=g.b;if(g.sink){g.sink-=dt;if(g.sink<=0){g.sink=0;g.hole++;g.on=0;if(g.hole>=4)return g.end();g.load()}return}if(!g.mv)return;
  var steps=3;for(var s=0;s<steps;s++){var h=dt/steps;b.x+=b.vx*h;b.y+=b.vy*h;var sp=Math.hypot(b.vx,b.vy),f=Math.max(0,sp-(sp*1.3+40)*h)/Math.max(sp,1e-6);b.vx*=f;b.vy*=f;
   g.rects.concat([[-50,-50,g.w+100,50],[-50,g.h,g.w+100,50],[-50,-50,50,g.h+100],[g.w,-50,50,g.h+100]]).forEach(function(r){var cx=Math.max(r[0],Math.min(b.x,r[0]+r[2])),cy=Math.max(r[1],Math.min(b.y,r[1]+r[3])),dx=b.x-cx,dy=b.y-cy,d=Math.hypot(dx,dy);if(d<7){if(d===0){dx=0;dy=-1;d=1}var nx=dx/d,ny=dy/d;b.x=cx+nx*7;b.y=cy+ny*7;var dot=b.vx*nx+b.vy*ny;if(dot<0){b.vx-=1.85*dot*nx;b.vy-=1.85*dot*ny}}});
   var hd=Math.hypot(b.x-g.hx,b.y-g.hy);if(hd<11&&Math.hypot(b.vx,b.vy)<420){g.mv=false;b.x=g.hx;b.y=g.hy;g.sink=.8;return}}
  if(Math.hypot(b.vx,b.vy)<7){b.vx=b.vy=0;g.mv=false;if(g.on>=8){g.add(2);g.sink=.6}}},
 draw:function(g){var x=g.x,b=g.b;x.clearRect(0,0,g.w,g.h);x.fillStyle='#14804a';x.fillRect(0,0,g.w,g.h);x.fillStyle='rgba(255,255,255,.04)';for(var i=0;i<g.w;i+=28)x.fillRect(i,0,14,g.h);
  x.fillStyle='#0b3d22';x.beginPath();x.arc(g.hx,g.hy,11,0,7);x.fill();x.strokeStyle='#fff';x.lineWidth=2;x.beginPath();x.moveTo(g.hx,g.hy);x.lineTo(g.hx,g.hy-34);x.stroke();x.fillStyle='#ff6b6b';x.beginPath();x.moveTo(g.hx,g.hy-34);x.lineTo(g.hx+16,g.hy-28);x.lineTo(g.hx,g.hy-22);x.fill();
  x.fillStyle='#e9ecff';g.rects.forEach(function(r){rr(x,r[0],r[1],r[2],r[3],4)});
  if(g.drag){var dx=g.drag.sx-g.drag.x,dy=g.drag.sy-g.drag.y,pl=Math.min(120,Math.hypot(dx,dy)),a=Math.atan2(dy,dx);x.fillStyle='rgba(255,255,255,.75)';for(var k=1;k<=6;k++){x.beginPath();x.arc(b.x+Math.cos(a)*pl*.22*k,b.y+Math.sin(a)*pl*.22*k,2.2,0,7);x.fill()}}
  if(!g.sink||g.sink>.5){x.fillStyle='#fff';x.beginPath();x.arc(b.x,b.y,7,0,7);x.fill()}x.fillStyle='rgba(255,255,255,.9)';x.font='600 13px Poppins,sans-serif';x.textAlign='center';if(g.sink)x.fillText(g.on===1?'Hole in one!':(g.on>=8?'Moving on':'In the hole'),g.w/2,g.h-14)},
 resize:function(g){g.load(true)},
 result:function(g){return g.score+' strokes for 4 holes'},tail:function(g){return g.score<=8?'Tour level putting.':'Par for the course is 8. Try again?'},brag:function(g){return 'I finished Mini Golf in '+g.score+' strokes. Beat my score!'}});
 if(!g)return;g.load=function(keep){var l=L[g.hole];g.rects=l.w.map(function(r){return [r[0]*g.w,r[1]*g.h,r[2]*g.w,r[3]*g.h]});g.hx=l.h[0]*g.w;g.hy=l.h[1]*g.h;if(!keep){g.b={x:l.s[0]*g.w,y:l.s[1]*g.h,vx:0,vy:0};g.mv=false}g.info('Hole '+(g.hole+1)+' of 4')}})();
})();
</script>
<?php }, 63 );
