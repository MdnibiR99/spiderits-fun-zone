/* Spider ITS Fun Zone engine 5 (17 Dec 2026)
 * Twenty more games: Cloud Hopper, Virus Slice, Keep It Up, Fibre Rush, Packet Dodge, Server Move,
 * Colour Sort, Colour Flood, Cable Maze, Pixel Logic, Higher or Lower, Number Memory, Spot the Shade,
 * Grid Recall, Acronym Quiz, Shortcut Master, Spell It Right, Binary Bits, Contrast Check, Status Code Quiz.
 * Original builds by Spider ITS. Needs sits_is_fun_page() from Fun Zone engine 1. Nothing is sent anywhere.
 */
add_action( 'wp_head', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<style id="sits-fun5-css">
.sits-fun .hn-wrap,.sits-fun .cs-wrap{position:absolute;inset:44px 12px 12px;display:flex;gap:10px;justify-content:center;align-items:stretch}
.sits-fun .hn-wrap button{flex:1;max-width:150px;border:0;padding:0 0 10px;background:transparent;cursor:pointer;display:flex;flex-direction:column-reverse;align-items:center;gap:4px;position:relative;border-radius:12px}
.sits-fun .hn-wrap button::before{content:"";position:absolute;left:50%;top:14px;bottom:10px;width:6px;margin-left:-3px;border-radius:3px;background:var(--line)}
.sits-fun .hn-wrap button::after{content:"";position:absolute;left:4px;right:4px;bottom:0;height:10px;border-radius:5px;background:#0e0b3d}
html.dark-mode .sits-fun .hn-wrap button::after{background:#4d5590}
.sits-fun .hn-wrap button.sel{background:rgba(53,138,237,.1)}
.sits-fun .hn-wrap i{position:relative;z-index:1;display:block;height:22px;border-radius:7px;box-shadow:inset 0 -3px 0 rgba(0,0,0,.2)}
.sits-fun .hn-wrap button.sel i:last-child{transform:translateY(-10px);box-shadow:0 6px 12px rgba(14,11,61,.3)}
.sits-fun .hn-wrap button.no{animation:fzShake .3s}
@keyframes fzShake{25%{transform:translateX(-5px)}75%{transform:translateX(5px)}}
.sits-fun .cs-wrap{align-items:flex-end;padding-bottom:10px}
.sits-fun .cs-wrap button{width:46px;height:178px;border:2px solid var(--line);border-top:0;border-radius:0 0 24px 24px;background:var(--card);cursor:pointer;display:flex;flex-direction:column-reverse;align-items:center;gap:4px;padding:6px 0;transition:transform .12s}
.sits-fun .cs-wrap button.sel{transform:translateY(-10px);border-color:#358aed}
.sits-fun .cs-wrap button.done{border-color:#3ddc84}
.sits-fun .cs-wrap i{width:34px;height:34px;border-radius:50%;display:block;box-shadow:inset -4px -5px 0 rgba(0,0,0,.15)}
.sits-fun #fz-flood .fz-stage{height:350px}
.sits-fun .fl-wrap{position:absolute;inset:40px 10px 10px;display:flex;flex-direction:column;align-items:center;gap:8px}
.sits-fun .fl-grid{flex:1;aspect-ratio:1;display:grid;grid-template-columns:repeat(10,1fr);border-radius:8px;overflow:hidden;min-height:0}
.sits-fun .fl-grid i{display:block;transition:background .2s}
.sits-fun .fl-btns{display:flex;gap:8px}
.sits-fun .fl-btns button{width:38px;height:38px;border-radius:50%;border:3px solid var(--card);box-shadow:0 0 0 1px var(--line);cursor:pointer}
.sits-fun #fz-pixel .fz-stage{height:340px}
.sits-fun .px-grid{position:absolute;top:40px;bottom:12px;left:50%;transform:translateX(-50%);aspect-ratio:1;display:grid;grid-template-columns:1.3fr repeat(5,1fr);grid-template-rows:1.3fr repeat(5,1fr);gap:3px}
.sits-fun .px-grid .cl{display:flex;align-items:flex-end;justify-content:center;font:600 12px Poppins,sans-serif;color:var(--ink);line-height:1.15;text-align:center}
.sits-fun .px-grid .cl.r{align-items:center;justify-content:flex-end;padding-right:5px;letter-spacing:.08em}
.sits-fun .px-grid .cl.ok{color:#14804a}
.sits-fun .px-grid button{border:1px solid var(--line);border-radius:6px;background:var(--card);cursor:pointer;padding:0;font:700 16px Poppins,sans-serif;color:var(--mut)}
.sits-fun .px-grid button.f{background:#0e0b3d;border-color:#0e0b3d}
html.dark-mode .sits-fun .px-grid button.f{background:#4db8f1;border-color:#4db8f1}
.sits-fun .px-grid.done button.f{background:#14804a;border-color:#14804a}
.sits-fun .hl-wrap{position:absolute;inset:40px 14px 14px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px}
.sits-fun .hl-card{width:110px;height:150px;border-radius:12px;background:#fff;color:#0e0b3d;display:flex;flex-direction:column;align-items:center;justify-content:center;font:700 44px Poppins,sans-serif;box-shadow:0 10px 24px rgba(0,0,0,.35);line-height:1}
.sits-fun .hl-card small{font-size:30px;margin-top:6px}
.sits-fun .hl-card.red{color:#d93a3a}
.sits-fun .hl-card.flip{animation:hlFlip .3s ease-out}
@keyframes hlFlip{from{transform:rotateY(80deg)}}
.sits-fun .hl-btns{display:flex;gap:10px}
.sits-fun .hl-btns .fz-btn{min-width:110px}
.sits-fun .nm-wrap{position:absolute;inset:40px 16px 66px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px}
.sits-fun .nm-num{margin:0!important;font:700 clamp(26px,7vw,40px) ui-monospace,Menlo,Consolas,monospace!important;letter-spacing:.12em;color:#fff!important;word-break:break-all;text-align:center}
.sits-fun .nm-num.ok{color:#3ddc84!important}.sits-fun .nm-num.bad{color:#ff8f8f!important;font-size:20px!important}
.sits-fun .nm-bar{width:70%;height:6px;border-radius:3px;background:rgba(255,255,255,.15);overflow:hidden}
.sits-fun .nm-bar i{display:block;height:100%;width:100%;background:#4db8f1}
.sits-fun .sh-grid,.sits-fun .gr-grid{position:absolute;top:40px;bottom:12px;left:50%;transform:translateX(-50%);aspect-ratio:1;display:grid;gap:5px}
.sits-fun .sh-grid button{border:0;border-radius:8px;cursor:pointer;padding:0}
.sits-fun .sh-grid button.no{animation:fzShake .3s}
.sits-fun .gr-grid button{border:0;border-radius:8px;background:rgba(255,255,255,.1);cursor:pointer;padding:0;transition:background .15s}
.sits-fun .gr-grid button.on{background:#4db8f1}
.sits-fun .gr-grid button.hit{background:#3ddc84}
.sits-fun .gr-grid button.miss{background:#ff5a5a}
.sits-fun .qz-stage{height:370px!important}
.sits-fun .qz-wrap{position:absolute;inset:40px 14px 10px;display:flex;flex-direction:column;gap:8px}
.sits-fun .qz-q{margin:0!important;font-size:19px!important;font-weight:700;color:var(--ink)!important;line-height:1.35;text-align:center;min-height:52px;display:flex;align-items:center;justify-content:center}
.sits-fun .qz-q code{font:700 22px ui-monospace,Menlo,Consolas,monospace;color:#358aed}
.sits-fun .qz-opts{display:grid;gap:7px}
.sits-fun .qz-opts button{border:1px solid var(--line);border-radius:12px;padding:9px 12px;background:var(--card);color:var(--ink);font:500 14.5px Poppins,sans-serif;cursor:pointer;text-align:left}
.sits-fun .qz-opts button b{display:inline-block;width:20px;color:var(--mut);font-weight:600}
.sits-fun .qz-opts button.yes{background:#3ddc84;border-color:#3ddc84;color:#0b3d22}
.sits-fun .qz-opts button.no{background:#ff8f8f;border-color:#ff8f8f;color:#4a0b0b}
.sits-fun .qz-why{margin:0!important;font-size:13px!important;line-height:1.45!important;color:var(--mut)!important;min-height:36px}
.sits-fun .bn-wrap{position:absolute;inset:40px 10px 12px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px}
.sits-fun .bn-target{margin:0!important;font-size:46px!important;font-weight:800;color:#fff!important;line-height:1}
.sits-fun .bn-bits{display:grid;grid-template-columns:repeat(8,1fr);gap:5px;width:100%;max-width:420px}
.sits-fun .bn-bits button{border:0;border-radius:10px;padding:6px 0 8px;background:rgba(255,255,255,.1);color:#fff;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:2px}
.sits-fun .bn-bits button small{font-size:10px;color:#a9c6ec}
.sits-fun .bn-bits button b{font:700 22px ui-monospace,Menlo,Consolas,monospace}
.sits-fun .bn-bits button.on{background:linear-gradient(-137deg,#358aed 10%,#4db8f1 100%)}
.sits-fun .bn-bits button.on small{color:#fff}
.sits-fun .bn-sum{margin:0!important;font-size:14px!important;color:#cfe6ff!important}
.sits-fun .bn-wrap.ok .bn-target{color:#3ddc84!important}
.sits-fun #fz-contrast .fz-stage{height:330px}
.sits-fun .ct-wrap{position:absolute;inset:40px 14px 12px;display:flex;flex-direction:column;gap:10px}
.sits-fun .ct-sample{flex:1;border-radius:14px;display:flex;align-items:center;justify-content:center;text-align:center;padding:12px;font:600 20px Poppins,sans-serif;border:1px solid var(--line)}
.sits-fun .ct-btns{display:flex;gap:10px;justify-content:center}
.sits-fun .ct-btns .fz-btn{flex:1;max-width:170px;padding:10px 12px}
.sits-fun .ct-btns .ct-no{background:linear-gradient(-137deg,#7a5af0 10%,#a48bff 100%)}
.sits-fun .ct-why{margin:0!important;font-size:13.5px!important;line-height:1.45!important;min-height:38px;color:var(--ink)!important}
.sits-fun .ct-why b.ok{color:#14804a}.sits-fun .ct-why b.bad{color:#d93a3a}
.sits-fun .ct-why button{margin-left:6px;font:600 13px Poppins,sans-serif;border:0;border-radius:999px;padding:4px 12px;background:#0e0b3d;color:#fff;cursor:pointer}
.sits-fun .hn-wrap button:focus-visible,.sits-fun .cs-wrap button:focus-visible,.sits-fun .px-grid button:focus-visible,.sits-fun .sh-grid button:focus-visible,.sits-fun .gr-grid button:focus-visible,.sits-fun .bn-bits button:focus-visible,.sits-fun .qz-opts button:focus-visible{outline:3px solid #ffd27a;outline-offset:1px}
@media (max-width:480px){.sits-fun .qz-stage{height:420px!important}.sits-fun .qz-opts button{padding:8px 10px;font-size:14px}.sits-fun .cs-wrap{gap:6px}.sits-fun .cs-wrap button{width:40px;height:160px}.sits-fun .cs-wrap i{width:28px;height:28px}.sits-fun .qz-q{font-size:17px!important}}
@media (prefers-reduced-motion:reduce){.sits-fun .hl-card.flip,.sits-fun .hn-wrap button.no,.sits-fun .sh-grid button.no{animation:none}}
</style>
<?php }, 46 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'sits_is_fun_page' ) || ! sits_is_fun_page() ) return; ?>
<script id="sits-fun5-js" data-no-optimize="1" data-no-defer="1">
(function(){
var root=document.querySelector('.sits-fun');if(!root)return;
function q(s,r){return (r||root).querySelector(s)}function qa(s,r){return [].slice.call((r||root).querySelectorAll(s))}
function rnd(a,b){return a+Math.random()*(b-a)}function ri(a,b){return Math.floor(rnd(a,b+1))}
function shuffle(a){for(var i=a.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1)),t=a[i];a[i]=a[j];a[j]=t}return a}
function share(text,hash){var url=location.href.split('#')[0]+(hash||'');if(navigator.share){navigator.share({title:'Spider ITS Fun Zone',text:text,url:url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(text+' '+url),'_blank','noopener')}}
function load(){try{return JSON.parse(localStorage.getItem('sits_fun')||'{}')||{}}catch(e){return {}}}
var SUF={hopper:' m',slice:'',keepup:' taps',lanes:' pts',dodge:' pts',hanoi:' moves',sort:' moves',flood:' moves',maze:'s',pixel:'s',hilo:' in a row',digits:' digits',shade:'',recall:'',acro:'/10',keys:'/10',spell:'/10',binary:'',contrast:'/10',status:'/10'};
function showBest(k){var el=q('.fz-best[data-k="'+k+'"]'),v=load()[k];if(el&&v!=null)el.textContent='Best: '+v+(SUF[k]||'')}
function setBest(k,v,lower){var s=load(),old=s[k],b=old==null||(lower?v<old:v>old);if(b){s[k]=v;try{localStorage.setItem('sits_fun',JSON.stringify(s))}catch(e){}showBest(k)}return b}
function fit(cv){var r=cv.getBoundingClientRect(),d=Math.min(2,window.devicePixelRatio||1);cv.width=Math.round(r.width*d);cv.height=Math.round(r.height*d);var x=cv.getContext('2d');x.setTransform(d,0,0,d,0,0);return {x:x,w:r.width,h:r.height}}
function mk(id,cfg){var card=q('#fz-'+id);if(!card)return null;var st=q('.fz-stage',card),cv=q('canvas',st),over=q('.fz-over',st),sc=q('.fz-sc',st),xh=q('.fz-x',st);
 var g={id:id,st:st,cv:cv,run:false,score:0,keys:{},
  set:function(v){g.score=v;if(sc)sc.textContent=v},add:function(n){g.set(g.score+n)},info:function(t){if(xh)xh.textContent=t}};
 function loop(ts){if(!g.run)return;var dt=Math.min(.033,(ts-(g.last||ts))/1000);g.last=ts;g.t+=dt;if(cfg.update)cfg.update(g,dt);if(!g.run)return;if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop)}
 g.start=function(){if(cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h}g.set(0);g.t=0;g.last=0;g.lost=false;g.won=false;g.keys={};g.ptr=null;over.hidden=true;if(cfg.touch)st.classList.add('live');g.run=true;cfg.init(g);if(cfg.draw)cfg.draw(g);requestAnimationFrame(loop);if(cfg.focus!==false)st.focus({preventScroll:true})};
 g.end=function(){if(!g.run)return;g.run=false;st.classList.remove('live');if(cfg.draw)cfg.draw(g);if(cfg.stop)cfg.stop(g);var ok=cfg.save?cfg.save(g):(g.score>0),nb=ok?setBest(id,g.score,cfg.lower):false;
  over.innerHTML='<p><b>'+cfg.result(g)+(nb?', a new best!':'')+'</b>'+(cfg.tail?cfg.tail(g):'')+'</p><div class="fz-acts"><button type="button" class="fz-btn fz-again">Play again</button><button type="button" class="fz-btn fz-line fz-share">Challenge a friend</button></div>';over.hidden=false;
  q('.fz-again',over).addEventListener('click',g.start);q('.fz-share',over).addEventListener('click',function(){share(cfg.brag(g),'#fz-'+id)});setTimeout(function(){var b=q('.fz-again',over);if(b)b.focus({preventScroll:true})},50)};
 if(cv){var P=function(e){var r=cv.getBoundingClientRect();return {x:e.clientX-r.left,y:e.clientY-r.top}};
  cv.addEventListener('pointerdown',function(e){if(!g.run)return;try{cv.setPointerCapture(e.pointerId)}catch(_){}g.ptr=P(e);if(cfg.down)cfg.down(g,g.ptr)});
  cv.addEventListener('pointermove',function(e){if(!g.run||!g.ptr)return;var p=P(e);if(cfg.move)cfg.move(g,p,g.ptr);g.ptr=p});
  ['pointerup','pointercancel'].forEach(function(t){cv.addEventListener(t,function(e){if(!g.run)return;var p=P(e);if(cfg.up)cfg.up(g,p);g.ptr=null})})}
 st.addEventListener('keydown',function(e){if(!g.run||e.target.tagName==='INPUT')return;var k=e.key;if(cfg.key&&cfg.key(g,k)===true)e.preventDefault();else if(/^Arrow/.test(k)&&cfg.hold){e.preventDefault()}g.keys[k]=true});
 st.addEventListener('keyup',function(e){g.keys[e.key]=false});
 q('.fz-play',over).addEventListener('click',g.start);
 window.addEventListener('resize',function(){if(g.run&&cv){var C=fit(cv);g.x=C.x;g.w=C.w;g.h=C.h}});
 document.addEventListener('visibilitychange',function(){g.last=0});
 showBest(id);return g}
function btnGrid(el,n,cls){el.innerHTML='';var a=[];for(var i=0;i<n;i++){var b=document.createElement('button');b.type='button';b.dataset.i=i;if(cls)b.className=cls;el.appendChild(b);a.push(b)}return a}
function rr(x,X,Y,W,H,R){x.beginPath();x.moveTo(X+R,Y);x.arcTo(X+W,Y,X+W,Y+H,R);x.arcTo(X+W,Y+H,X,Y+H,R);x.arcTo(X,Y+H,X,Y,R);x.arcTo(X,Y,X+W,Y,R);x.closePath()}
function hint(g,t){if(g.t<2.8){var x=g.x;x.fillStyle='rgba(255,255,255,'+Math.min(.8,(2.8-g.t))+')';x.font='500 13px Poppins,sans-serif';x.textAlign='center';x.fillText(t,g.w/2,g.h-14)}}

/* 37 Cloud Hopper */
mk('hopper',{touch:true,hold:true,
 init:function(g){g.p={x:g.w/2,y:g.h-60,vy:-640};g.pl=[{x:g.w/2-40,y:g.h-30,w:80,v:0}];g.cam=0;g.top=g.p.y;g.base=g.p.y;g.dir=0;var y=g.h-30;while(y>-g.h){y-=rnd(52,74);this.add(g,y)}},
 add:function(g,y){var hgt=(g.base-y)/10,mv=Math.random()<Math.min(.4,hgt/300);g.pl.push({x:rnd(0,g.w-62),y:y,w:62,v:mv?(Math.random()<.5?-1:1)*rnd(50,90):0})},
 down:function(g,p){g.dir=p.x<g.w/2?-1:1},up:function(g){g.dir=0},
 update:function(g,dt){var k=g.keys,d=(k.ArrowLeft||k.a||k.A?-1:0)+(k.ArrowRight||k.d||k.D?1:0);if(!d)d=g.dir;var p=g.p;
  p.x+=d*250*dt;if(p.x<-12)p.x=g.w+12;if(p.x>g.w+12)p.x=-12;var py=p.y;p.vy+=1500*dt;p.y+=p.vy*dt;
  g.pl.forEach(function(l){if(l.v){l.x+=l.v*dt;if(l.x<0||l.x>g.w-l.w)l.v=-l.v}});
  if(p.vy>0)for(var i=0;i<g.pl.length;i++){var l=g.pl[i];if(py+11<=l.y+2&&p.y+11>=l.y&&p.x>l.x-8&&p.x<l.x+l.w+8){p.y=l.y-11;p.vy=-650;break}}
  if(p.y-g.cam<g.h*.42)g.cam=p.y-g.h*.42;g.top=Math.min(g.top,p.y);g.set(Math.max(0,Math.floor((g.base-g.top)/10)));
  g.pl=g.pl.filter(function(l){return l.y-g.cam<g.h+30});var hi=Math.min.apply(null,g.pl.map(function(l){return l.y}));
  while(hi-g.cam>-60){hi-=rnd(52,Math.min(96,70+g.score/15));this.add(g,hi)}
  if(p.y-g.cam>g.h+20)g.end()},
 draw:function(g){var x=g.x,c=g.cam;x.clearRect(0,0,g.w,g.h);x.fillStyle='rgba(255,255,255,.35)';for(var s=0;s<30;s++){var sy=((s*97-c*.2)%g.h+g.h)%g.h;x.fillRect((s*53)%g.w,sy,2,2)}
  g.pl.forEach(function(l){x.fillStyle=l.v?'#ffd27a':'#e6f1ff';rr(x,l.x,l.y-c,l.w,12,6);x.fill();x.beginPath();x.arc(l.x+18,l.y-c,9,0,7);x.arc(l.x+36,l.y-c-2,11,0,7);x.fill()});
  var p=g.p,y=p.y-c;x.fillStyle='#4db8f1';x.beginPath();x.arc(p.x,y,11,0,7);x.fill();x.fillStyle='#0e0b3d';x.beginPath();x.arc(p.x-4,y-2,2.2,0,7);x.arc(p.x+4,y-2,2.2,0,7);x.fill();
  x.strokeStyle='#4db8f1';x.lineWidth=2;x.beginPath();x.moveTo(p.x,y-11);x.lineTo(p.x,y-17);x.stroke();hint(g,'Hold left or right side, or use the arrow keys')},
 result:function(g){return g.score+' m high'},tail:function(){return 'Sky high, like a site with great SEO.'},brag:function(g){return 'I climbed '+g.score+' m in Cloud Hopper. Beat that!'}});

/* 38 Virus Slice */
mk('slice',{touch:true,
 init:function(g){g.o=[];g.sp=.6;g.life=3;g.tr=[];g.fx=[];g.info('Lives 3')},
 hurt:function(g,x,y,t){g.life--;g.fx.push({x:x,y:y,a:1,s:t});g.info('Lives '+Math.max(0,g.life));if(g.life<=0)setTimeout(g.end,250)},
 update:function(g,dt){var self=this;g.sp-=dt;if(g.sp<=0){var n=Math.min(4,1+Math.floor(Math.random()*(1+g.t/12)));for(var i=0;i<n;i++){var xx=rnd(40,g.w-40);g.o.push({x:xx,y:g.h+24,vx:(g.w/2-xx)*rnd(.25,.6),vy:-Math.sqrt(2*900*g.h*rnd(.55,.85)),r:22,f:g.t>3&&Math.random()<.22,cut:0,rot:0})}g.sp=Math.max(.7,1.6-g.t*.02)}
  g.o.forEach(function(o){o.vy+=900*dt;o.x+=o.vx*dt;o.y+=o.vy*dt;o.rot+=dt*2;if(o.cut)o.cut+=dt});
  g.o=g.o.filter(function(o){if(o.y>g.h+40&&o.vy>0){if(!o.cut&&!o.f&&g.run)self.hurt(g,o.x,g.h-20,'Missed');return false}return true});
  g.tr=g.tr.filter(function(t){return g.t-t.t<.15});g.fx.forEach(function(f){f.a-=dt*1.5});g.fx=g.fx.filter(function(f){return f.a>0})},
 cutLine:function(g,a,b){var self=this;g.o.forEach(function(o){if(o.cut)return;var dx=b.x-a.x,dy=b.y-a.y,L=dx*dx+dy*dy||1,t=Math.max(0,Math.min(1,((o.x-a.x)*dx+(o.y-a.y)*dy)/L)),px=a.x+t*dx,py=a.y+t*dy;
  if(Math.hypot(o.x-px,o.y-py)<=o.r){o.cut=.001;if(o.f)self.hurt(g,o.x,o.y,'That was a file!');else g.add(1)}})},
 down:function(g,p){g.tr.push({x:p.x,y:p.y,t:g.t})},move:function(g,p,prev){g.tr.push({x:p.x,y:p.y,t:g.t});this.cutLine(g,prev,p)},
 draw:function(g){var x=g.x;x.clearRect(0,0,g.w,g.h);
  g.o.forEach(function(o){x.save();x.translate(o.x,o.y);x.rotate(o.rot);
   var parts=o.cut?[-1,1]:[0];parts.forEach(function(s){x.save();if(s){x.translate(s*o.cut*60,o.cut*20);x.beginPath();x.rect(s<0?-40:0,-40,40,80);x.clip()}
    if(o.f){x.fillStyle='#fff';rr(x,-15,-19,30,38,4);x.fill();x.fillStyle='#4da3ff';for(var k=0;k<4;k++)x.fillRect(-9,-11+k*7,18,3)}
    else{x.fillStyle='#ff4d4d';x.strokeStyle='#ff4d4d';x.lineWidth=3;for(var k2=0;k2<8;k2++){var an=k2*Math.PI/4;x.beginPath();x.moveTo(Math.cos(an)*14,Math.sin(an)*14);x.lineTo(Math.cos(an)*23,Math.sin(an)*23);x.stroke()}x.beginPath();x.arc(0,0,16,0,7);x.fill();x.fillStyle='#fff';x.beginPath();x.arc(-5,-3,3.5,0,7);x.arc(5,-3,3.5,0,7);x.fill()}
    x.restore()});x.restore()});
  if(g.tr.length>1){x.strokeStyle='rgba(255,255,255,.9)';x.lineWidth=4;x.lineCap='round';x.beginPath();x.moveTo(g.tr[0].x,g.tr[0].y);g.tr.forEach(function(t){x.lineTo(t.x,t.y)});x.stroke()}
  x.font='700 14px Poppins,sans-serif';x.textAlign='center';g.fx.forEach(function(f){x.fillStyle='rgba(255,140,140,'+f.a+')';x.fillText(f.s,f.x,f.y-20*(1-f.a))});hint(g,'Swipe across the red viruses')},
 result:function(g){return g.score+' viruses sliced'},tail:function(){return 'Our security team cleans real malware the same way, just with less swiping.'},brag:function(g){return 'I sliced '+g.score+' viruses in Virus Slice. Can you beat me?'}});

/* 39 Keep It Up */
mk('keepup',{touch:true,
 init:function(g){g.b={x:g.w/2,y:g.h*.35,vx:rnd(-40,40),vy:0,r:24,sp:0}},
 down:function(g,p){var b=g.b;if(Math.hypot(p.x-b.x,p.y-b.y)<b.r+30){b.vy=-(520+Math.min(180,g.score*5));b.vx=Math.max(-280,Math.min(280,(b.x-p.x)*7+rnd(-30,30)));b.sp=(b.x-p.x)*.3;g.add(1)}},
 update:function(g,dt){var b=g.b;b.vy+=(850+g.score*12)*dt;b.x+=b.vx*dt;b.y+=b.vy*dt;b.sp*=.98;
  if(b.x<b.r){b.x=b.r;b.vx=Math.abs(b.vx)*.8}if(b.x>g.w-b.r){b.x=g.w-b.r;b.vx=-Math.abs(b.vx)*.8}if(b.y<b.r+30){b.y=b.r+30;b.vy=Math.abs(b.vy)*.5}
  if(b.y-b.r>g.h)g.end()},
 draw:function(g){var x=g.x,b=g.b;x.clearRect(0,0,g.w,g.h);x.fillStyle='rgba(0,0,0,.3)';var s=Math.max(.2,1-(g.h-b.y)/g.h);x.beginPath();x.ellipse(b.x,g.h-6,b.r*s,5*s,0,0,7);x.fill();
  x.save();x.translate(b.x,b.y);x.rotate(g.t*b.sp);x.fillStyle='#fff';x.beginPath();x.arc(0,0,b.r,0,7);x.fill();x.fillStyle='#358aed';x.beginPath();for(var k=0;k<5;k++){var a=k*Math.PI*2/5-Math.PI/2;x.lineTo(Math.cos(a)*9,Math.sin(a)*9)}x.closePath();x.fill();
  for(var k2=0;k2<5;k2++){var a2=k2*Math.PI*2/5-Math.PI/2;x.beginPath();x.arc(Math.cos(a2)*20,Math.sin(a2)*20,5,0,7);x.fill()}x.restore();hint(g,'Tap the ball')},
 result:function(g){return g.score+(g.score===1?' tap':' taps')},tail:function(){return 'Keeping things up is what good hosting is all about.'},brag:function(g){return 'I kept the ball up for '+g.score+' taps in Keep It Up. Your go!'}});

/* 40 Fibre Rush */
mk('lanes',{touch:true,hold:true,
 init:function(g){g.lane=1;g.px=this.lx(g,1);g.ob=[];g.dist=0;g.gap=0;g.coins=0;g.spd=260},
 lx:function(g,l){return g.w*(.5+(l-1)*.28)},
 shift:function(g,d){g.lane=Math.max(0,Math.min(2,g.lane+d))},
 key:function(g,k){if(k==='ArrowLeft'||k==='a'){this.shift(g,-1);return true}if(k==='ArrowRight'||k==='d'){this.shift(g,1);return true}},
 down:function(g,p){g.sx=p.x},up:function(g,p){var dx=p.x-g.sx;if(Math.abs(dx)>30)this.shift(g,dx>0?1:-1);else this.shift(g,p.x<g.w/2?-1:1)},
 update:function(g,dt){g.spd=Math.min(640,260+g.t*9);var mv=g.spd*dt;g.dist+=mv;g.gap-=mv;var self=this;
  if(g.gap<=0){var lanes=shuffle([0,1,2]),nb=Math.random()<Math.min(.55,g.t/60)?2:1;for(var i=0;i<nb;i++)g.ob.push({l:lanes[i],y:-30,c:0});if(Math.random()<.6)g.ob.push({l:lanes[2],y:-30-rnd(0,60),c:1});g.gap=rnd(170,260)}
  g.ob.forEach(function(o){o.y+=mv});g.px+=(this.lx(g,g.lane)-g.px)*Math.min(1,dt*16);var py=g.h-56;
  g.ob=g.ob.filter(function(o){if(o.y>g.h+40)return false;if(Math.abs(o.y-py)<26&&Math.abs(self.lx(g,o.l)-g.px)<30){if(o.c){g.coins++;return false}g.end()}return true});
  g.set(Math.floor(g.dist/40)+g.coins*5)},
 draw:function(g){var x=g.x;x.clearRect(0,0,g.w,g.h);x.strokeStyle='rgba(255,255,255,.12)';x.lineWidth=2;x.setLineDash([18,16]);x.lineDashOffset=-g.dist%34;
  [.36,.64].forEach(function(f){x.beginPath();x.moveTo(g.w*f,0);x.lineTo(g.w*f,g.h);x.stroke()});x.setLineDash([]);var self=this;
  g.ob.forEach(function(o){var cx=self.lx(g,o.l);if(o.c){x.fillStyle='#ffd23f';x.beginPath();x.arc(cx,o.y,9,0,7);x.fill();x.fillStyle='#b88a00';x.font='700 10px Poppins';x.textAlign='center';x.fillText('1',cx,o.y+4)}else{x.fillStyle='#ff5a5a';rr(x,cx-24,o.y-16,48,32,8);x.fill();x.fillStyle='rgba(255,255,255,.8)';x.fillRect(cx-12,o.y-2,24,4)}});
  var py=g.h-56;x.fillStyle='#4db8f1';x.shadowColor='#4db8f1';x.shadowBlur=14;rr(x,g.px-15,py-18,30,36,9);x.fill();x.shadowBlur=0;x.fillStyle='#0e0b3d';x.fillRect(g.px-8,py-8,16,3);x.fillRect(g.px-8,py,16,3);hint(g,'Tap left or right side, or swipe')},
 result:function(g){return g.score+' points'},tail:function(g){return g.coins+' gold bits collected. Fast fibre, no dropped packets.'},brag:function(g){return 'I scored '+g.score+' in Fibre Rush. Can you go faster?'}});

/* 41 Packet Dodge */
mk('dodge',{touch:true,hold:true,
 init:function(g){g.p={x:g.w/2,y:g.h/2};g.e=[];g.sp=.4;g.off=null},
 down:function(g,p){g.off={x:g.p.x-p.x,y:g.p.y-p.y}},move:function(g,p){if(g.off){g.p.x=p.x+g.off.x;g.p.y=p.y+g.off.y}},up:function(g){g.off=null},
 update:function(g,dt){var k=g.keys,p=g.p,s=240*dt;if(k.ArrowLeft||k.a)p.x-=s;if(k.ArrowRight||k.d)p.x+=s;if(k.ArrowUp||k.w)p.y-=s;if(k.ArrowDown||k.s)p.y+=s;
  p.x=Math.max(10,Math.min(g.w-10,p.x));p.y=Math.max(40,Math.min(g.h-10,p.y));
  g.sp-=dt;if(g.sp<=0){var side=ri(0,3),ex=side===0?-15:side===1?g.w+15:rnd(0,g.w),ey=side===2?-15:side===3?g.h+15:rnd(40,g.h),a=Math.atan2(p.y-ey,p.x-ex)+rnd(-.35,.35),v=rnd(90,150)+g.t*4;g.e.push({x:ex,y:ey,vx:Math.cos(a)*v,vy:Math.sin(a)*v,r:rnd(7,13)});g.sp=Math.max(.16,.55-g.t*.012)}
  g.e.forEach(function(e){e.x+=e.vx*dt;e.y+=e.vy*dt});g.e=g.e.filter(function(e){return e.x>-40&&e.x<g.w+40&&e.y>-40&&e.y<g.h+40});
  for(var i=0;i<g.e.length;i++)if(Math.hypot(g.e[i].x-p.x,g.e[i].y-p.y)<g.e[i].r+8){g.end();return}g.set(Math.floor(g.t*10))},
 draw:function(g){var x=g.x;x.clearRect(0,0,g.w,g.h);g.e.forEach(function(e){x.fillStyle='#ff5a5a';x.beginPath();x.arc(e.x,e.y,e.r,0,7);x.fill();x.fillStyle='rgba(255,255,255,.85)';x.font='700 '+Math.round(e.r)+'px Poppins';x.textAlign='center';x.fillText('!',e.x,e.y+e.r*.38)});
  x.fillStyle='#4db8f1';x.shadowColor='#4db8f1';x.shadowBlur=16;x.beginPath();x.arc(g.p.x,g.p.y,9,0,7);x.fill();x.shadowBlur=0;hint(g,'Hold and drag anywhere to move')},
 result:function(g){return g.score+' points'},tail:function(g){return 'You lasted '+g.t.toFixed(1)+' seconds. A good spam filter lasts forever.'},brag:function(g){return 'I scored '+g.score+' in Packet Dodge. Dodge that!'}});

/* 42 Server Move (Tower of Hanoi) */
(function(){var N=4,pegs,sel,bs,COL=['#358aed','#4db8f1','#7a5af0','#ffb800','#3ddc84'];
 function paint(){bs.forEach(function(b,i){b.innerHTML=pegs[i].map(function(d){return '<i style="width:'+(30+d*16)+'%;background:'+COL[d-1]+'"></i>'}).join('');b.className=i===sel?'sel':'';b.setAttribute('aria-label','Rack '+(i+1)+', '+pegs[i].length+' servers'+(i===sel?', picked':''))})}
 function tap(i){if(!g.run)return;if(sel<0){if(pegs[i].length){sel=i;paint()}return}if(i===sel){sel=-1;paint();return}
  var a=pegs[sel],b=pegs[i],d=a[a.length-1];if(b.length&&b[b.length-1]<d){var bb=bs[i];bb.classList.add('no');setTimeout(function(){bb.classList.remove('no')},300);return}
  b.push(a.pop());sel=-1;g.add(1);paint();if(pegs[2].length===N){g.won=true;setTimeout(g.end,350)}}
 var g=mk('hanoi',{lower:true,
  init:function(g){pegs=[[],[],[]];for(var d=N;d>=1;d--)pegs[0].push(d);sel=-1;bs=btnGrid(q('.hn-wrap',g.st),3);bs.forEach(function(b,i){b.addEventListener('click',function(){tap(i)})});paint();g.info('Best possible: 15')},
  key:function(g,k){if(/^[1-3]$/.test(k)){tap(+k-1);return true}},save:function(g){return g.won},
  result:function(g){return 'Moved in '+g.score+' moves'},tail:function(g){return g.score===15?'A perfect migration. Zero wasted moves.':'The perfect score is 15 moves. Try again?'},brag:function(g){return 'I moved all the servers in '+g.score+' moves in Server Move. Can you do 15?'}});
})();

/* 43 Colour Sort */
(function(){var CAP=4,COL=['#ff5a5a','#4da3ff','#3ddc84','#ffd23f'],tubes,sel,bs;
 function done(t){return !t.length||(t.length===CAP&&t.every(function(c){return c===t[0]}))}
 function paint(){bs.forEach(function(b,i){b.innerHTML=tubes[i].map(function(c){return '<i style="background:'+COL[c]+'"></i>'}).join('');b.className=(i===sel?'sel':'')+(tubes[i].length===CAP&&done(tubes[i])?' done':'');b.setAttribute('aria-label','Tube '+(i+1)+', '+tubes[i].length+' balls')})}
 function tap(i){if(!g.run)return;if(sel<0){if(tubes[i].length){sel=i;paint()}return}if(i===sel){sel=-1;paint();return}
  var a=tubes[sel],b=tubes[i],c=a[a.length-1];if(b.length>=CAP||(b.length&&b[b.length-1]!==c)){sel=tubes[i].length?i:-1;paint();return}
  while(a.length&&a[a.length-1]===c&&b.length<CAP)b.push(a.pop());sel=-1;g.add(1);paint();if(tubes.every(done)){g.won=true;setTimeout(g.end,400)}}
 var g=mk('sort',{lower:true,
  init:function(g){var balls=[];for(var c=0;c<COL.length;c++)for(var k=0;k<CAP;k++)balls.push(c);do{shuffle(balls);tubes=[];for(var t=0;t<COL.length;t++)tubes.push(balls.slice(t*CAP,t*CAP+CAP))}while(tubes.some(function(t){return t.every(function(c){return c===t[0]})}));
   tubes.push([]);tubes.push([]);sel=-1;bs=btnGrid(q('.cs-wrap',g.st),tubes.length);bs.forEach(function(b,i){b.addEventListener('click',function(){tap(i)})});paint();g.info('')},
  update:function(g){g.info(Math.floor(g.t)+'s')},
  key:function(g,k){if(/^[1-6]$/.test(k)){tap(+k-1);return true}},save:function(g){return g.won},
  result:function(g){return 'Sorted in '+g.score+' moves'},tail:function(g){return Math.round(g.t)+' seconds. Neat and tidy, like a well organised database.'},brag:function(g){return 'I sorted every colour in '+g.score+' moves in Colour Sort. Can you do better?'}});
})();

/* 44 Colour Flood */
(function(){var N=10,COL=['#ff5a5a','#4da3ff','#3ddc84','#ffd23f','#b44cff','#ff9f43'],LIM=22,b,cells;
 function region(){var c=b[0],seen={0:1},st=[0];while(st.length){var i=st.pop(),r=Math.floor(i/N),cc=i%N;[[r-1,cc],[r+1,cc],[r,cc-1],[r,cc+1]].forEach(function(p){if(p[0]<0||p[1]<0||p[0]>=N||p[1]>=N)return;var j=p[0]*N+p[1];if(!seen[j]&&b[j]===c){seen[j]=1;st.push(j)}})}return seen}
 function paint(){cells.forEach(function(e,i){e.style.background=COL[b[i]]})}
 function pick(c){if(!g.run||c===b[0])return;var reg=region();for(var i in reg)b[i]=c;g.add(1);paint();var all=b.every(function(v){return v===b[0]});
  if(all){g.won=true;setTimeout(g.end,400)}else if(g.score>=LIM){g.lost=true;setTimeout(g.end,400)}else g.info((LIM-g.score)+' left')}
 var g=mk('flood',{lower:true,
  init:function(g){b=[];for(var i=0;i<N*N;i++)b.push(ri(0,COL.length-1));var gr=q('.fl-grid',g.st);gr.innerHTML='';cells=[];for(i=0;i<N*N;i++){var e=document.createElement('i');gr.appendChild(e);cells.push(e)}
   var bt=btnGrid(q('.fl-btns',g.st),COL.length);bt.forEach(function(x,k){x.style.background=COL[k];x.setAttribute('aria-label','Colour '+(k+1));x.addEventListener('click',function(){pick(k)})});paint();g.info(LIM+' left')},
  key:function(g,k){if(/^[1-6]$/.test(k)){pick(+k-1);return true}},save:function(g){return g.won},
  result:function(g){return g.won?'Flooded in '+g.score+' moves':'Out of moves'},tail:function(g){return g.won?'The whole board is yours.':'So close. Plan two colours ahead next time.'},brag:function(g){return 'I flooded the board in '+g.score+' moves in Colour Flood. Can you do it in fewer?'}});
})();

/* 45 Cable Maze */
mk('maze',{touch:true,lower:true,hold:true,
 init:function(g){var N=g.N=9,w=[],seen={},st=[0];for(var i=0;i<N*N;i++)w.push(0);seen[0]=1;
  while(st.length){var c=st[st.length-1],r=Math.floor(c/N),cc=c%N,opts=[];if(r>0&&!seen[c-N])opts.push([1,c-N,4]);if(cc<N-1&&!seen[c+1])opts.push([2,c+1,8]);if(r<N-1&&!seen[c+N])opts.push([4,c+N,1]);if(cc>0&&!seen[c-1])opts.push([8,c-1,2]);
   if(!opts.length){st.pop();continue}var o=opts[Math.floor(Math.random()*opts.length)];w[c]|=o[0];w[o[1]]|=o[2];seen[o[1]]=1;st.push(o[1])}
  g.m=w;g.pos=0;g.trail=[0];g.won=false},
 step:function(g,d){if(g.won)return;var N=g.N,m=g.m,c=g.pos,D={1:-N,2:1,4:N,8:-1},O={1:4,2:8,4:1,8:2};if(!(m[c]&d))return;
  var guard=0;do{c+=D[d];g.trail.push(c);if(c===N*N-1)break;var ex=[1,2,4,8].filter(function(k){return (m[c]&k)&&k!==O[d]});if(ex.length!==1)break;d=ex[0]}while(++guard<200);
  g.pos=c;if(c===N*N-1){g.won=true;g.set(Math.floor(g.t));setTimeout(g.end,300)}},
 key:function(g,k){var d={ArrowUp:1,w:1,ArrowRight:2,d:2,ArrowDown:4,s:4,ArrowLeft:8,a:8}[k];if(d){this.step(g,d);return true}},
 down:function(g,p){g.sw=p},up:function(g,p){if(!g.sw)return;var dx=p.x-g.sw.x,dy=p.y-g.sw.y;g.sw=null;if(Math.max(Math.abs(dx),Math.abs(dy))<18)return;this.step(g,Math.abs(dx)>Math.abs(dy)?(dx>0?2:8):(dy>0?4:1))},
 update:function(g){if(!g.won)g.set(Math.floor(g.t))},save:function(g){return g.won},
 draw:function(g){var x=g.x,N=g.N,S=Math.floor(Math.min(g.w-20,g.h-52)/N),ox=(g.w-S*N)/2,oy=40+(g.h-44-S*N)/2;x.clearRect(0,0,g.w,g.h);
  x.strokeStyle='rgba(77,184,241,.55)';x.lineWidth=Math.max(3,S*.28);x.lineCap='round';x.lineJoin='round';x.beginPath();g.trail.forEach(function(c,i){var X=ox+(c%N+.5)*S,Y=oy+(Math.floor(c/N)+.5)*S;if(i)x.lineTo(X,Y);else x.moveTo(X,Y)});x.stroke();
  x.strokeStyle='#8f97d6';x.lineWidth=2;x.lineCap='square';x.beginPath();for(var c=0;c<N*N;c++){var X=ox+(c%N)*S,Y=oy+Math.floor(c/N)*S,m=g.m[c];if(!(m&1)){x.moveTo(X,Y);x.lineTo(X+S,Y)}if(!(m&8)){x.moveTo(X,Y);x.lineTo(X,Y+S)}if(c%N===N-1&&!(m&2)){x.moveTo(X+S,Y);x.lineTo(X+S,Y+S)}if(Math.floor(c/N)===N-1&&!(m&4)){x.moveTo(X,Y+S);x.lineTo(X+S,Y+S)}}x.stroke();
  var ex=ox+(N-.5)*S,ey=oy+(N-.5)*S;x.fillStyle='#3ddc84';rr(x,ex-S*.32,ey-S*.32,S*.64,S*.64,4);x.fill();
  var pc=g.pos;x.fillStyle='#fff';x.shadowColor='#4db8f1';x.shadowBlur=12;x.beginPath();x.arc(ox+(pc%N+.5)*S,oy+(Math.floor(pc/N)+.5)*S,S*.28,0,7);x.fill();x.shadowBlur=0},
 result:function(g){return 'Connected in '+g.score+(g.score===1?' second':' seconds')},tail:function(){return 'Signal received. Clean cabling makes everything faster.'},brag:function(g){return 'I solved Cable Maze in '+g.score+' seconds. Can you beat it?'}});

/* 46 Pixel Logic (5x5 nonogram) */
(function(){var N=5,sol,st,bs,cl,grid;
 function runs(a){var o=[],n=0;a.forEach(function(v){if(v)n++;else if(n){o.push(n);n=0}});if(n)o.push(n);return o.length?o:[0]}
 function row(a,r){return a.slice(r*N,r*N+N)}function col(a,c){var o=[];for(var r=0;r<N;r++)o.push(a[r*N+c]);return o}
 function check(){var f=st.map(function(v){return v===1?1:0}),ok=true;for(var k=0;k<N;k++){var rOk=runs(row(f,k)).join()===runs(row(sol,k)).join(),cOk=runs(col(f,k)).join()===runs(col(sol,k)).join();cl.r[k].classList.toggle('ok',rOk);cl.c[k].classList.toggle('ok',cOk);if(!rOk||!cOk)ok=false}return ok}
 function paint(){bs.forEach(function(b,i){b.className=st[i]===1?'f':'';b.textContent=st[i]===2?'×':'';b.setAttribute('aria-label','Row '+(Math.floor(i/N)+1)+' column '+(i%N+1)+(st[i]===1?', filled':st[i]===2?', marked empty':''))})}
 var g=mk('pixel',{lower:true,focus:false,
  init:function(g){do{sol=[];for(var i=0;i<N*N;i++)sol.push(Math.random()<.58?1:0)}while(sol.reduce(function(a,b){return a+b})<11);
   st=[];for(i=0;i<N*N;i++)st.push(0);grid=q('.px-grid',g.st);grid.classList.remove('done');grid.innerHTML='';cl={r:[],c:[]};bs=[];
   var corner=document.createElement('span');grid.appendChild(corner);for(var c=0;c<N;c++){var s=document.createElement('span');s.className='cl';s.innerHTML=runs(col(sol,c)).join('<br>');grid.appendChild(s);cl.c.push(s)}
   for(var r=0;r<N;r++){var t=document.createElement('span');t.className='cl r';t.textContent=runs(row(sol,r)).join(' ');grid.appendChild(t);cl.r.push(t);for(c=0;c<N;c++){(function(i){var b=document.createElement('button');b.type='button';b.addEventListener('click',function(){if(!g.run)return;st[i]=(st[i]+1)%3;paint();if(check()){g.won=true;grid.classList.add('done');setTimeout(g.end,500)}});grid.appendChild(b);bs.push(b)})(r*N+c)}}
   paint();check()},
  update:function(g){g.set(Math.floor(g.t))},save:function(g){return g.won},
  result:function(g){return 'Solved in '+g.score+(g.score===1?' second':' seconds')},tail:function(){return 'Every pixel in place. That is how we build designs.'},brag:function(g){return 'I solved Pixel Logic in '+g.score+' seconds. Can you go faster?'}});
})();

/* 47 Higher or Lower */
(function(){var deck,cur,card,lock,SU=['♠','♥','♦','♣'],LB=['','A','2','3','4','5','6','7','8','9','10','J','Q','K'];
 function draw(){if(!deck.length){deck=[];for(var s=0;s<4;s++)for(var v=1;v<=13;v++)deck.push([v,s]);shuffle(deck)}return deck.pop()}
 function show(c){card.innerHTML=LB[c[0]]+'<small>'+SU[c[1]]+'</small>';card.className='hl-card'+(c[1]===1||c[1]===2?' red':'');void card.offsetWidth;card.classList.add('flip');card.setAttribute('aria-label',LB[c[0]]+' of '+['spades','hearts','diamonds','clubs'][c[1]])}
 function guess(hi){if(!g.run||lock)return;lock=true;var n=draw(),old=cur;cur=n;show(n);
  if(n[0]===old[0]){g.info('Same value, free pass');lock=false;return}
  if((n[0]>old[0])===hi){g.add(1);g.info(deck.length+' cards left');lock=false}else{g.info('Wrong guess');setTimeout(g.end,900)}}
 var g=mk('hilo',{
  init:function(g){card=q('.hl-card',g.st);deck=[];cur=draw();show(cur);lock=false;g.info('52 cards')},
  key:function(g,k){if(k==='ArrowUp'){guess(true);return true}if(k==='ArrowDown'){guess(false);return true}},
  result:function(g){return g.score+(g.score===1?' right guess':' right guesses')+' in a row'},tail:function(){return 'Good instincts. We still prefer data for big decisions.'},brag:function(g){return 'I got '+g.score+' in a row in Higher or Lower. Can you beat it?'}});
 if(!g)return;q('#fz-hilo .hl-hi').addEventListener('click',function(){guess(true)});q('#fz-hilo .hl-lo').addEventListener('click',function(){guess(false)});
})();

/* 48 Number Memory */
(function(){var num,inp,bar,L,phase,ans,tm;
 function round(){var s=String(ri(1,9));for(var i=1;i<L;i++)s+=ri(0,9);ans=s;num.textContent=s;num.className='nm-num';inp.value='';inp.disabled=true;phase='show';tm=1.2+L*.55;g.showFor=tm;g.info(L+' digits')}
 function check(){if(!g.run||phase!=='type')return;var v=inp.value.replace(/\D/g,'');if(!v)return;
  if(v===ans){g.set(L);num.textContent='Correct';num.className='nm-num ok';phase='wait';inp.disabled=true;setTimeout(function(){if(g.run){L++;round()}},700)}
  else{num.innerHTML='It was '+ans+'<br>You typed '+v;num.className='nm-num bad';phase='wait';inp.disabled=true;setTimeout(g.end,1600)}}
 var g=mk('digits',{focus:false,
  init:function(g){num=q('.nm-num',g.st);inp=q('.nm-in',g.st);bar=q('.nm-bar i',g.st);L=3;round()},
  update:function(g,dt){if(phase!=='show')return;tm-=dt;bar.style.width=Math.max(0,tm/g.showFor*100)+'%';if(tm<=0){phase='type';num.textContent='?';inp.disabled=false;inp.focus({preventScroll:true})}},
  stop:function(){inp.disabled=true},
  result:function(g){return g.score+' digits'},tail:function(g){return g.score>=8?'That is better than most people. Sharp memory.':'Most people land around 7. Keep training.'},brag:function(g){return 'I remembered a '+g.score+' digit number in Number Memory. Can you?'}});
 if(!g)return;inp=q('#fz-digits .nm-in');inp.disabled=true;inp.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();check()}});
})();

/* 49 Spot the Shade */
(function(){var grid,odd,lock;
 function level(g){var s=g.score,n=Math.min(7,2+Math.floor(s/3)),d=Math.max(5,38-s*2.4),h=ri(0,359),sat=ri(55,80),l=ri(42,58),l2=l+(Math.random()<.5?-d:d)*.6;
  grid.style.gridTemplateColumns='repeat('+n+',1fr)';var bs=btnGrid(grid,n*n);odd=ri(0,n*n-1);bs.forEach(function(b,i){b.style.background='hsl('+h+','+sat+'%,'+(i===odd?l2:l)+'%)';b.setAttribute('aria-label','Square '+(i+1));b.addEventListener('click',function(){tap(g,i,b)})});lock=false}
 function tap(g,i,b){if(!g.run||lock)return;if(i===odd){lock=true;g.add(1);level(g)}else{g.left-=3;b.classList.add('no');setTimeout(function(){b.classList.remove('no')},300)}}
 var g=mk('shade',{focus:false,
  init:function(g){grid=q('.sh-grid',g.st);g.left=40;level(g)},
  update:function(g,dt){g.left-=dt;g.info(Math.ceil(Math.max(0,g.left))+'s');if(g.left<=0)g.end()},
  result:function(g){return g.score+' found'},tail:function(g){return g.score>=15?'Designer eyes. You would be great at colour picking.':'Small colour differences are hard. That is why we use colour codes.'},brag:function(g){return 'I found '+g.score+' odd shades in Spot the Shade. Beat me!'}});
})();

/* 50 Grid Recall */
(function(){var grid,bs,set,found,phase,lives,k;
 function round(g){var n=k<6?4:k<9?5:6;grid.style.gridTemplateColumns='repeat('+n+',1fr)';bs=btnGrid(grid,n*n);set=shuffle(bs.map(function(_,i){return i})).slice(0,k);found={};phase='show';
  bs.forEach(function(b,i){b.setAttribute('aria-label','Square '+(i+1));b.addEventListener('click',function(){tap(g,i)})});set.forEach(function(i){bs[i].className='on'});
  g.info('Lives '+lives);setTimeout(function(){if(!g.run)return;set.forEach(function(i){bs[i].className=''});phase='tap'},800+k*120)}
 function tap(g,i){if(!g.run||phase!=='tap'||found[i])return;found[i]=1;if(set.indexOf(i)>=0){bs[i].className='hit';if(Object.keys(found).filter(function(f){return set.indexOf(+f)>=0}).length===set.length){phase='wait';g.set(k-2);k++;setTimeout(function(){if(g.run)round(g)},500)}}
  else{bs[i].className='miss';lives--;phase='wait';set.forEach(function(j){if(!found[j])bs[j].className='on'});g.info('Lives '+lives);if(lives<=0)setTimeout(g.end,900);else setTimeout(function(){if(g.run)round(g)},1100)}}
 var g=mk('recall',{focus:false,
  init:function(g){grid=q('.gr-grid',g.st);lives=3;k=3;round(g)},
  result:function(g){return 'Level '+g.score},tail:function(){return 'Good visual memory helps you spot what changed on a page.'},brag:function(g){return 'I reached level '+g.score+' in Grid Recall. Can you remember more?'}});
})();

/* quiz runner for 51, 52, 53 and 56 */
function quiz(id,pool,o){var qel,opts,why,set,i,lock,ans;
 function show(g){var it=set[i];qel.innerHTML='<span>'+it.q+'</span>';var ch=[it.a].concat(it.w?shuffle(it.w.slice()).slice(0,3):shuffle(pool.filter(function(p){return p.a!==it.a}).map(function(p){return p.a})).slice(0,3));shuffle(ch);ans=ch.indexOf(it.a);
  opts.forEach(function(b,k){b.innerHTML='<b>'+(k+1)+'</b>'+ch[k];b.className=''});why.textContent='';g.info((i+1)+' of 10');lock=false}
 function pick(g,k){if(!g.run||lock)return;lock=true;var it=set[i],ok=k===ans;if(ok)g.add(1);opts[k].className=ok?'yes':'no';if(!ok)opts[ans].className='yes';why.textContent=(ok?'Right. ':'Not quite. ')+(it.x||'');
  setTimeout(function(){if(!g.run)return;i++;if(i>=10)g.end();else show(g)},ok?1000:1900)}
 return mk(id,{
  init:function(g){qel=q('.qz-q',g.st);why=q('.qz-why',g.st);opts=btnGrid(q('.qz-opts',g.st),4);opts.forEach(function(b,k){b.addEventListener('click',function(){pick(g,k)})});set=shuffle(pool.slice()).slice(0,10);i=0;show(g)},
  key:function(g,k){if(/^[1-4]$/.test(k)){pick(g,+k-1);return true}},
  result:function(g){return g.score+' out of 10'},tail:function(g){return g.score>=9?o.top:o.low},brag:function(g){return o.brag.replace('#',g.score)}})}

/* 51 Acronym Quiz */
quiz('acro',[
 {q:'What does <code>HTML</code> stand for?',a:'HyperText Markup Language',w:['High Tech Modern Language','HyperText Machine Logic','Home Tool Markup Language']},
 {q:'What does <code>CSS</code> stand for?',a:'Cascading Style Sheets',w:['Computer Style System','Creative Site Styles','Colour Style Sheets']},
 {q:'What does <code>URL</code> stand for?',a:'Uniform Resource Locator',w:['Universal Route Link','Unique Resource Language','User Request Location']},
 {q:'What does <code>CPU</code> stand for?',a:'Central Processing Unit',w:['Computer Power Unit','Core Program Utility','Central Peripheral Unit']},
 {q:'What does <code>RAM</code> stand for?',a:'Random Access Memory',w:['Rapid Action Memory','Read And Modify Memory','Runtime Allocation Module']},
 {q:'What does <code>USB</code> stand for?',a:'Universal Serial Bus',w:['Unified System Board','Universal Storage Box','User Serial Bridge']},
 {q:'What does <code>PDF</code> stand for?',a:'Portable Document Format',w:['Printed Data File','Public Document File','Page Display Format']},
 {q:'What does <code>VPN</code> stand for?',a:'Virtual Private Network',w:['Verified Public Node','Visual Proxy Network','Virtual Protected Name']},
 {q:'What does <code>SEO</code> stand for?',a:'Search Engine Optimization',w:['Site Entry Order','Search Express Online','Smart Engine Output']},
 {q:'What does <code>DNS</code> stand for?',a:'Domain Name System',w:['Digital Network Server','Data Name Service','Domain Number Sequence']},
 {q:'What does <code>ISP</code> stand for?',a:'Internet Service Provider',w:['Internal Server Protocol','Internet Speed Program','Integrated Site Platform']},
 {q:'What does <code>HTTP</code> stand for?',a:'HyperText Transfer Protocol',w:['High Traffic Transfer Process','HyperText Transport Page','Host To Text Protocol']},
 {q:'What does <code>API</code> stand for?',a:'Application Programming Interface',w:['Automated Program Integration','Advanced Protocol Index','App Platform Interface']},
 {q:'What does <code>GPS</code> stand for?',a:'Global Positioning System',w:['General Position Service','Geo Path Satellite','Global Pointer Signal']},
 {q:'What does <code>OTP</code> stand for?',a:'One-Time Password',w:['Online Transfer PIN','Open Token Protocol','Only Trusted Phone']},
 {q:'What does <code>CMS</code> stand for?',a:'Content Management System',w:['Central Media Server','Code Module Software','Customer Message Service']},
 {q:'What does <code>CRM</code> stand for?',a:'Customer Relationship Management',w:['Client Record Module','Customer Response Machine','Central Resource Manager']},
 {q:'What does <code>SSD</code> stand for?',a:'Solid-State Drive',w:['Super Speed Disk','System Storage Device','Secure Static Drive']},
 {q:'What does <code>IoT</code> stand for?',a:'Internet of Things',w:['Input Output Technology','Integrated Online Tools','Internet of Terminals']},
 {q:'What does <code>UX</code> stand for?',a:'User Experience',w:['Universal Exchange','User Extension','Unified Experience']},
 {q:'What does <code>QR</code> code stand for?',a:'Quick Response',w:['Quick Read','Quality Record','Query Return']},
 {q:'What does <code>WWW</code> stand for?',a:'World Wide Web',w:['Wide World Website','World Web Wire','Worldwide Web Window']}],
 {top:'Fluent in tech speak. You could write our proposals.',low:'Tech is full of short forms. Now you know a few more.',brag:'I got # out of 10 in the Acronym Quiz. Do you know what VPN stands for?'});

/* 52 Shortcut Master (Windows) */
quiz('keys',[
 {q:'What does <code>Ctrl + C</code> do?',a:'Copy',x:'It copies what you selected.'},
 {q:'What does <code>Ctrl + V</code> do?',a:'Paste',x:'It pastes what you copied or cut.'},
 {q:'What does <code>Ctrl + X</code> do?',a:'Cut',x:'It removes the selection and keeps it ready to paste.'},
 {q:'What does <code>Ctrl + Z</code> do?',a:'Undo',x:'It takes back your last action.'},
 {q:'What does <code>Ctrl + A</code> do?',a:'Select all',x:'It selects everything in the page, file or box.'},
 {q:'What does <code>Ctrl + S</code> do?',a:'Save',x:'It saves the file you are working on.'},
 {q:'What does <code>Ctrl + P</code> do?',a:'Print',x:'It opens the print window.'},
 {q:'What does <code>Ctrl + F</code> do?',a:'Find text',x:'It searches the page or document.'},
 {q:'In a browser, what does <code>Ctrl + T</code> do?',a:'Open a new tab',x:'A fresh tab, ready for a new address.'},
 {q:'In a browser, what does <code>Ctrl + W</code> do?',a:'Close the tab',x:'It closes the tab you are on.'},
 {q:'In a browser, what does <code>Ctrl + Shift + T</code> do?',a:'Reopen the last closed tab',x:'A lifesaver after closing a tab by mistake.'},
 {q:'What does <code>Alt + Tab</code> do?',a:'Switch between open windows',x:'Keep Alt held and press Tab to move through them.'},
 {q:'What does <code>Windows key + D</code> do?',a:'Show the desktop',x:'Press it again to bring your windows back.'},
 {q:'What does <code>Windows key + L</code> do?',a:'Lock the computer',x:'Always lock your PC when you walk away.'},
 {q:'In a browser, what does <code>F5</code> do?',a:'Refresh the page',x:'It loads the page again.'},
 {q:'What does <code>Windows key + Shift + S</code> do?',a:'Take a screenshot of an area',x:'It opens the snipping tool so you can pick a part of the screen.'},
 {q:'In most editors, what does <code>Ctrl + B</code> do?',a:'Make text bold',x:'Ctrl + I makes it italic and Ctrl + U underlines it.'},
 {q:'What does <code>Ctrl + Shift + Esc</code> do?',a:'Open Task Manager',x:'Handy when an app stops responding.'},
 {q:'What does <code>Windows key + E</code> do?',a:'Open File Explorer',x:'The quick way to your files and folders.'},
 {q:'What does <code>F2</code> do on a selected file?',a:'Rename it',x:'Type the new name and press Enter.'}],
 {top:'Keyboard ninja. Your mouse must feel lonely.',low:'Learn three of these this week and you will feel faster.',brag:'I got # out of 10 in Shortcut Master. How well do you know your keyboard?'});

/* 53 Spell It Right */
(function(){var W=[['necessary','neccessary','necesary','nesessary'],['accommodate','accomodate','acommodate','accommadate'],['definitely','definately','definitly','defenitely'],['separate','seperate','separete','saperate'],['occurrence','occurence','occurrance','ocurrence'],['privilege','privelege','priviledge','privilage'],['maintenance','maintainance','maintenence','maintanance'],['guarantee','guarentee','garantee','guarantie'],['recommend','reccommend','recomend','reccomend'],['business','buisness','bussiness','busines'],['receive','recieve','receeve','receve'],['calendar','calender','calandar','calander'],['environment','enviroment','environmint','envirnment'],['successful','succesful','successfull','sucessful'],['questionnaire','questionaire','questionnair','questionnare'],['committee','commitee','comittee','committe'],['immediately','immediatly','imediately','immediatley'],['embarrass','embarass','embarras','embaress'],['restaurant','restaraunt','resturant','restuarant'],['address','adress','addres','adresss'],['software','softwear','sofware','softwere'],['password','pasword','passward','passwrod']];
 quiz('spell',W.map(function(w){return {q:'Which spelling is correct?',a:w[0],w:w.slice(1),x:'The right spelling is "'+w[0]+'".'}}),
  {top:'Spotless spelling. Your emails must look very professional.',low:'Typos cost trust on a website. A quick proofread helps.',brag:'I got # out of 10 in Spell It Right. Can you spell "accommodate"?'});
})();

/* 54 Binary Bits */
(function(){var V=[128,64,32,16,8,4,2,1],on,bs,tg,tEl,sEl,wrap,lock;
 function paint(){var s=0;bs.forEach(function(b,i){b.className=on[i]?'on':'';b.innerHTML='<small>'+V[i]+'</small><b>'+(on[i]?1:0)+'</b>';b.setAttribute('aria-label','Bit worth '+V[i]+(on[i]?', on':', off'));if(on[i])s+=V[i]});sEl.textContent='Your bits add up to '+s;return s}
 function next(g){var s=g.score,max=s<3?15:s<6?63:255;do{tg=ri(1,max)}while(tg===paint());on=[0,0,0,0,0,0,0,0];tEl.textContent=tg;wrap.classList.remove('ok');paint();lock=false}
 function flip(g,i){if(!g.run||lock)return;on[i]=on[i]?0:1;if(paint()===tg){lock=true;wrap.classList.add('ok');g.add(1);setTimeout(function(){if(g.run)next(g)},450)}}
 var g=mk('binary',{
  init:function(g){wrap=q('.bn-wrap',g.st);tEl=q('.bn-target',g.st);sEl=q('.bn-sum',g.st);on=[0,0,0,0,0,0,0,0];bs=btnGrid(q('.bn-bits',g.st),8);bs.forEach(function(b,i){b.addEventListener('click',function(){flip(g,i)})});g.left=60;next(g)},
  update:function(g,dt){g.left-=dt;g.info(Math.ceil(Math.max(0,g.left))+'s');if(g.left<=0)g.end()},
  key:function(g,k){if(/^[1-8]$/.test(k)){flip(g,+k-1);return true}},
  result:function(g){return g.score+' numbers in binary'},tail:function(){return 'Every photo, video and website is made of bits like these.'},brag:function(g){return 'I wrote '+g.score+' numbers in binary in 60 seconds in Binary Bits. Can you?'}});
})();

/* 55 Contrast Check (WCAG AA, 4.5:1 for normal text) */
(function(){var smp,why,i,lock,cur;
 function lin(c){c/=255;return c<=.03928?c/12.92:Math.pow((c+.055)/1.055,2.4)}function lum(r){return .2126*lin(r[0])+.7152*lin(r[1])+.0722*lin(r[2])}
 function ratio(a,b){var A=lum(a),B=lum(b);return (Math.max(A,B)+.05)/(Math.min(A,B)+.05)}
 function hex(r){return '#'+r.map(function(v){return ('0'+v.toString(16)).slice(-2)}).join('')}
 function pair(){var a,b,r,want=Math.random()<.5;do{a=[ri(0,255),ri(0,255),ri(0,255)];b=[ri(0,255),ri(0,255),ri(0,255)];r=ratio(a,b)}while(want?(r<5.6||r>12):(r>3.4||r<1.6));return {fg:a,bg:b,r:r}}
 function show(g){cur=pair();smp.style.background=hex(cur.bg);smp.style.color=hex(cur.fg);why.innerHTML='';g.info((i+1)+' of 10');lock=false}
 function ans(g,pass){if(!g.run||lock)return;lock=true;var real=cur.r>=4.5,ok=real===pass;if(ok)g.add(1);
  why.innerHTML='<b class="'+(ok?'ok':'bad')+'">'+(ok?'Right.':'Not quite.')+'</b> Contrast is '+cur.r.toFixed(1)+' to 1. '+(real?'That passes the 4.5 to 1 rule.':'It needs at least 4.5 to 1.')+' <button type="button">'+(i<9?'Next':'See score')+'</button>';
  q('button',why).addEventListener('click',function(){if(!g.run)return;i++;if(i>=10)g.end();else show(g)});setTimeout(function(){var b=q('button',why);if(b)b.focus({preventScroll:true})},30)}
 var g=mk('contrast',{focus:false,
  init:function(g){smp=q('.ct-sample',g.st);why=q('.ct-why',g.st);i=0;show(g)},
  result:function(g){return g.score+' out of 10'},tail:function(g){return g.score>=9?'Accessibility pro. Everyone can read your pages.':'Readable text helps everyone, not just people with low vision.'},brag:function(g){return 'I got '+g.score+' out of 10 in Contrast Check. Can you spot unreadable text?'}});
 if(!g)return;q('#fz-contrast .ct-yes').addEventListener('click',function(){ans(g,true)});q('#fz-contrast .ct-no').addEventListener('click',function(){ans(g,false)});
})();

/* 56 Status Code Quiz */
quiz('status',[
 {q:'What does status code <code>200</code> mean?',a:'OK',x:'The page loaded normally.'},
 {q:'What does status code <code>201</code> mean?',a:'Created',x:'Something new was made, like a new account or order.'},
 {q:'What does status code <code>301</code> mean?',a:'Moved permanently',x:'The page has a new address for good. Search engines pass the ranking along.'},
 {q:'What does status code <code>302</code> mean?',a:'Found, a temporary redirect',x:'The page is somewhere else for now, but the old address stays the main one.'},
 {q:'What does status code <code>304</code> mean?',a:'Not modified',x:'Nothing changed, so the browser can use its saved copy.'},
 {q:'What does status code <code>400</code> mean?',a:'Bad request',x:'The server could not understand what was sent.'},
 {q:'What does status code <code>401</code> mean?',a:'Unauthorized',x:'You need to sign in first.'},
 {q:'What does status code <code>403</code> mean?',a:'Forbidden',x:'The server knows who you are, but you are not allowed in.'},
 {q:'What does status code <code>404</code> mean?',a:'Not found',x:'The server could not find that page.'},
 {q:'What does status code <code>410</code> mean?',a:'Gone',x:'The page was removed on purpose and is not coming back.'},
 {q:'What does status code <code>429</code> mean?',a:'Too many requests',x:'You sent too many requests too fast, so the server asks you to slow down.'},
 {q:'What does status code <code>500</code> mean?',a:'Internal server error',x:'Something broke on the server side.'},
 {q:'What does status code <code>502</code> mean?',a:'Bad gateway',x:'A server in the middle got a bad answer from the server behind it.'},
 {q:'What does status code <code>503</code> mean?',a:'Service unavailable',x:'The server is down or too busy for now, often during maintenance.'},
 {q:'What does status code <code>504</code> mean?',a:'Gateway timeout',x:'A server in the middle waited too long for an answer.'}],
 {top:'You think like a web developer.',low:'Now you know what that 404 page really means.',brag:'I got # out of 10 in the Status Code Quiz. Do you know what 301 means?'});

['hopper','slice','keepup','lanes','dodge','hanoi','sort','flood','maze','pixel','hilo','digits','shade','recall','acro','keys','spell','binary','contrast','status'].forEach(showBest);
})();
</script>
<?php }, 66 );
