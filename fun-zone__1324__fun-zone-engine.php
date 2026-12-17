/* Spider ITS Fun Zone engine (16 Nov 2026)
 * Twenty small browser games on /fun/ (8 here, 12 in Fun Zone engine 2). Original builds by Spider ITS, no libraries, nothing sent anywhere.
 * Best scores live in the visitor's localStorage (key sits_fun).
 */
if ( ! function_exists( 'sits_is_fun_page' ) ) {
function sits_is_fun_page() {
	if ( ! is_page() ) return false;
	$p = get_queried_object();
	return $p && $p->post_name === 'fun' && ! $p->post_parent;
}
}
add_action( 'wp_head', function () {
	if ( ! sits_is_fun_page() ) return;
	$p = get_queried_object();
	$ld = array(
		'@context' => 'https://schema.org', '@type' => 'CollectionPage',
		'name' => 'Fun Zone: tiny browser games by Spider ITS', 'url' => get_permalink( $p ),
		'description' => 'Small browser games and a tech fact or myth quiz made by Spider Infotech Services.',
		'publisher' => array( '@type' => 'Organization', 'name' => 'Spider Infotech Services', 'url' => 'https://spiderits.com/' ),
		'hasPart' => array_map( function ( $n ) { return array( '@type' => 'VideoGame', 'name' => $n, 'gamePlatform' => 'Web browser', 'applicationCategory' => 'Game', 'operatingSystem' => 'Any', 'offers' => array( '@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'BDT' ) ); },
			array( 'Bug Squash', 'Web Archer', 'Pixel Pong', 'Sorting Race', 'The Worst Form Ever', 'Reaction Test', 'Guess the Colour Code', 'Tech Fact or Myth?', 'Spider Drop', 'Code Breaker', 'Data Snake', 'Lead Catcher', 'Firewall Defender', 'Pop-up Panic', 'Icon Memory', 'Server Stack', 'Offline Runner', 'Speed Typer', 'Pattern Recall', 'Mini Golf', 'Spider Swing', 'Merge the Stack', 'Bug Finder', 'Tic Tac Code', 'Perfect Loader', 'Word Unscramble', 'Slide Puzzle', 'Server Lights', 'Target Rush', 'Connect the Network', 'Mini Sudoku', 'Four in a Row', 'Quick Maths', 'Colour Clash', 'Word Rescue', 'Safe or Phish?', 'Cloud Hopper', 'Virus Slice', 'Keep It Up', 'Fibre Rush', 'Packet Dodge', 'Server Move', 'Colour Sort', 'Colour Flood', 'Cable Maze', 'Pixel Logic', 'Higher or Lower', 'Number Memory', 'Spot the Shade', 'Grid Recall', 'Acronym Quiz', 'Shortcut Master', 'Spell It Right', 'Binary Bits', 'Contrast Check', 'Status Code Quiz' ) ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n"; ?>
<style id="sits-fun-css">
.sits-fun{--ink:#0e0b3d;--mut:#5b5f7a;--line:#e3e8f2;--card:#fff;--soft:#f4f8fe;--b1:#358aed;--b2:#4db8f1;font-family:Poppins,system-ui,sans-serif;color:var(--ink)}
.sits-fun .fz-intro p{font-size:17px;line-height:1.65;color:var(--mut);max-width:760px;margin:0 0 28px}
.sits-fun .fz-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,440px),1fr));gap:24px}
.sits-fun .fz-card{background:var(--card);border:1px solid var(--line);border-radius:22px;padding:22px;display:flex;flex-direction:column;gap:10px;min-width:0}
.sits-fun .fz-head{display:flex;justify-content:space-between;align-items:baseline;gap:10px}
.sits-fun .fz-card h2{font-size:21px;line-height:1.3;margin:0;color:var(--ink)}
.sits-fun .fz-best{font-size:13px;font-weight:600;color:var(--b1);white-space:nowrap}
.sits-fun .fz-card>p{font-size:15px;line-height:1.55;color:var(--mut);margin:0 0 6px}
.sits-fun .fz-stage{position:relative;height:300px;border-radius:16px;overflow:hidden;background:var(--soft);border:1px solid var(--line);user-select:none;-webkit-user-select:none;margin-top:auto}
.sits-fun .fz-stage.live.fz-touch{touch-action:none}
.sits-fun .fz-stage.dk{background:radial-gradient(300px 200px at 80% 10%,rgba(77,184,241,.18),rgba(77,184,241,0) 70%),linear-gradient(160deg,#181660,#050428);border-color:transparent;color:#fff}
.sits-fun .fz-stage:focus-visible{outline:3px solid var(--b2);outline-offset:2px}
.sits-fun .fz-stage.fz-auto{height:auto;min-height:300px;padding:18px;display:flex;flex-direction:column;gap:12px;justify-content:center}
.sits-fun .fz-cv{display:block;width:100%;height:100%}
.sits-fun .fz-hud{position:absolute;left:14px;right:14px;top:10px;display:flex;justify-content:space-between;font-size:14px;font-weight:600;pointer-events:none;z-index:2;color:inherit}
.sits-fun .fz-bugs .fz-hud{color:var(--ink)}
.sits-fun .fz-over{position:absolute;inset:0;z-index:3;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:20px;text-align:center;background:rgba(14,11,61,.8);-webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px);color:#fff}
.sits-fun .fz-over[hidden]{display:none}
.sits-fun .fz-over p{margin:0;font-size:15px;line-height:1.55;max-width:340px;color:#fff!important}
.sits-fun .fz-over p b{font-size:22px;display:block;margin-bottom:4px}
.sits-fun .fz-over a{color:#8fd3ff}
.sits-fun .fz-over .fz-acts{display:flex;gap:10px;flex-wrap:wrap;justify-content:center}
.sits-fun .fz-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;font:600 15px Poppins,system-ui,sans-serif;padding:11px 24px;border:0;border-radius:999px;color:#fff!important;text-decoration:none;cursor:pointer;background:linear-gradient(-137deg,#358aed 10%,#4db8f1 100%);background-origin:border-box;transition:transform .15s}
.sits-fun .fz-btn:active{transform:scale(.97)}
.sits-fun .fz-btn:focus-visible{outline:3px solid var(--b2);outline-offset:2px}
.sits-fun .fz-btn.fz-line{background:transparent;border:1px solid var(--b1);color:var(--b1)!important}
.sits-fun .fz-over .fz-btn.fz-line{border-color:rgba(255,255,255,.7);color:#fff!important}
/* bugs */
.sits-fun .fz-site{position:absolute;left:50%;top:50%;width:96px;height:70px;margin:-35px 0 0 -48px;border-radius:10px;background:#fff;border:2px solid #0e0b3d;box-shadow:0 10px 26px -10px rgba(14,11,61,.5);display:flex;flex-direction:column;gap:6px;padding:0 10px 8px;box-sizing:border-box}
.sits-fun .fz-site span{display:flex;gap:4px;margin:0 -10px;padding:6px 8px;background:#0e0b3d}
.sits-fun .fz-site span i{width:6px;height:6px;border-radius:50%;background:#4db8f1}
.sits-fun .fz-site b{height:6px;border-radius:4px;background:#d9e3f2}
.sits-fun .fz-site b:nth-of-type(2){width:70%}
.sits-fun .fz-site.hit{animation:fzHit .4s}
@keyframes fzHit{25%{transform:translateX(-6px);border-color:#c23b3b}75%{transform:translateX(6px);border-color:#c23b3b}}
.sits-fun .fz-bug{position:absolute;left:0;top:0;width:38px;height:38px;margin:-19px 0 0 -19px;cursor:pointer;z-index:1;will-change:transform}
.sits-fun .fz-bug svg{width:100%;height:100%;display:block;transition:transform .2s,opacity .3s}
.sits-fun .fz-bug.sq{pointer-events:none}
.sits-fun .fz-bug.sq svg{transform:scale(1.5,.35);opacity:0}
/* race */
.sits-fun .fz-res{list-style:none;margin:4px 0 0;padding:0;display:flex;flex-direction:column;gap:6px;font-size:14px;color:var(--mut)}
.sits-fun .fz-res li{display:flex;justify-content:space-between;gap:10px;padding:8px 12px;border-radius:10px;background:var(--soft)}
.sits-fun .fz-res b{color:var(--ink)}
/* form */
.sits-fun .fz-l{display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:600;color:var(--ink)}
.sits-fun .fz-phone{width:100%;accent-color:var(--b1)}
.sits-fun .fz-pv{font-size:22px;font-weight:700;letter-spacing:.06em;font-variant-numeric:tabular-nums;color:var(--ink)}
.sits-fun .fz-chk{display:flex;align-items:center;gap:8px;font-size:15px;color:var(--ink);cursor:pointer}
.sits-fun .fz-chk input{width:18px;height:18px;accent-color:var(--b1)}
.sits-fun .fz-run{position:relative;height:56px}
.sits-fun .fz-send{position:absolute;left:0;top:6px;transition:left .25s,top .25s}
.sits-fun .fz-bad,.sits-fun .fz-good{display:flex;flex-direction:column;gap:14px}
.sits-fun .fz-good[hidden],.sits-fun .fz-bad[hidden]{display:none}
.sits-fun .fz-in{font:inherit;font-weight:400;font-size:16px;padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:var(--card);color:var(--ink)}
.sits-fun .fz-in:focus{outline:none;border-color:var(--b1);box-shadow:0 0 0 3px rgba(53,138,237,.2)}
.sits-fun .fz-good .fz-btn{align-self:flex-start}
.sits-fun .fz-msg,.sits-fun .fz-msg2{margin:0;font-size:14px;color:var(--mut);min-height:20px}
.sits-fun .fz-row{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;border-top:1px solid var(--line);padding-top:12px}
.sits-fun .fz-time{font-size:14px;color:var(--mut)}
/* reaction */
.sits-fun .fz-react{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;text-align:center;cursor:pointer;background:#202049;color:#fff;transition:background .12s;padding:20px}
.sits-fun .fz-react b{font-size:26px}
.sits-fun .fz-react span{font-size:15px;opacity:.85}
.sits-fun .fz-react.wait{background:#0e0b3d}
.sits-fun .fz-react.go{background:#358aed}
.sits-fun .fz-react.early{background:#b83434}
.sits-fun .fz-react:focus-visible{outline:3px solid #4db8f1;outline-offset:-6px}
/* hex */
.sits-fun .fz-sw{height:120px;border-radius:14px;box-shadow:inset 0 0 0 1px rgba(0,0,0,.08);transition:background .25s}
.sits-fun .fz-opts{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.sits-fun .fz-opts button{font:600 16px Poppins,system-ui,sans-serif;font-variant-numeric:tabular-nums;letter-spacing:.04em;padding:12px;border-radius:12px;border:1px solid var(--line);background:var(--card);color:var(--ink);cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px}
.sits-fun .fz-opts button i{width:14px;height:14px;border-radius:4px;display:none}
.sits-fun .fz-opts.done button i{display:inline-block}
.sits-fun .fz-opts button.ok{border-color:#14804a;background:#eafaf1;color:#0b5a33}
.sits-fun .fz-opts button.no{border-color:#c23b3b;background:#fdeeee;color:#8e2323}
.sits-fun .fz-hexmsg{margin:0;font-size:15px;font-weight:600;color:var(--ink);text-align:center}
/* quiz */
.sits-fun .fz-qn{margin:0;font-size:13px;font-weight:600;color:var(--b1)}
.sits-fun .fz-q{margin:0;font-size:19px;line-height:1.45;font-weight:600;color:var(--ink)}
.sits-fun .fz-qb{display:flex;gap:10px;flex-wrap:wrap}
.sits-fun .fz-qb .fz-btn[disabled]{opacity:.45;cursor:default}
.sits-fun .fz-exp{margin:0;font-size:15px;line-height:1.6;color:var(--mut);min-height:24px}
.sits-fun .fz-exp b.ok{color:#14804a}
.sits-fun .fz-exp b.no{color:#c23b3b}
.sits-fun .fz-next{align-self:flex-start}
.sits-fun .fz-next[hidden]{display:none}
/* cta */
.sits-fun .fz-cta{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:18px;padding:28px;border-radius:24px;background:linear-gradient(135deg,#0e0b3d,#202049);color:#fff;margin-top:32px}
.sits-fun .fz-cta h2{color:#fff;font-size:22px;margin:0 0 4px}
.sits-fun .fz-cta p{color:#c9d4f2;margin:0;font-size:15px;max-width:560px}
.sits-fun .fz-ctab{display:flex;gap:10px;flex-wrap:wrap}
.sits-fun .fz-cta .fz-btn.fz-line{border-color:rgba(255,255,255,.7);color:#fff!important}
html.dark-mode .sits-fun{--ink:#eef2ff;--mut:#a9b3d3;--line:#2c3160;--card:#161a3d;--soft:#1c2150}
html.dark-mode .sits-fun .fz-site{background:#e9eef8}
html.dark-mode .sits-fun .fz-bugs .fz-hud{color:#eef2ff}
html.dark-mode .sits-fun .fz-opts button.ok{background:#123d29;color:#bff0d4}
html.dark-mode .sits-fun .fz-opts button.no{background:#4a1d1d;color:#ffd0d0}
@media (max-width:480px){.sits-fun .fz-card{padding:16px}.sits-fun .fz-stage{height:280px}}
@media (prefers-reduced-motion:reduce){.sits-fun .fz-site.hit{animation:none}.sits-fun .fz-send{transition:none}}
</style>
<?php }, 42 );

add_action( 'wp_footer', function () {
	if ( ! sits_is_fun_page() ) return; ?>
<script id="sits-fun-js" data-no-optimize="1" data-no-defer="1">
(function(){
var root=document.querySelector('.sits-fun');if(!root)return;
function q(s,r){return (r||root).querySelector(s)}function qa(s,r){return [].slice.call((r||root).querySelectorAll(s))}
var store={};try{store=JSON.parse(localStorage.getItem('sits_fun')||'{}')||{}}catch(e){}
var LBL={bugs:'Best: ',archer:'Best: ',pong:'Wins: ',race:'',form:'',react:'Best: ',hex:'Best streak: ',quiz:'Best: '};
function showBest(k){var el=q('.fz-best[data-k="'+k+'"]');if(!el||store[k]==null)return;el.textContent=LBL[k]+(k==='react'?store[k]+' ms':k==='quiz'?store[k]+'/12':store[k])}
function setBest(k,v,lower){var old=store[k],better=old==null||(lower?v<old:v>old);if(better){store[k]=v;try{var s0=JSON.parse(localStorage.getItem('sits_fun')||'{}')||{};s0[k]=v;localStorage.setItem('sits_fun',JSON.stringify(s0))}catch(e){}showBest(k)}return better}
Object.keys(LBL).forEach(showBest);
function share(text){var url=location.href.split('#')[0];if(navigator.share){navigator.share({title:'Spider ITS Fun Zone',text:text,url:url}).catch(function(){})}else{window.open('https://wa.me/?text='+encodeURIComponent(text+' '+url),'_blank','noopener')}}
function endScreen(over,html,shareText,again){over.innerHTML='<p>'+html+'</p><div class="fz-acts"><button type="button" class="fz-btn fz-again">Play again</button>'+(shareText?'<button type="button" class="fz-btn fz-line fz-share">Challenge a friend</button>':'')+'</div>';over.hidden=false;q('.fz-again',over).addEventListener('click',again);if(shareText)q('.fz-share',over).addEventListener('click',function(){share(shareText)});setTimeout(function(){var b=q('.fz-again',over);if(b)b.focus({preventScroll:true})},50)}
function fit(cv){var r=cv.getBoundingClientRect(),d=Math.min(2,window.devicePixelRatio||1);cv.width=Math.round(r.width*d);cv.height=Math.round(r.height*d);var x=cv.getContext('2d');x.setTransform(d,0,0,d,0,0);return {x:x,w:r.width,h:r.height}}
function rnd(a,b){return a+Math.random()*(b-a)}

/* 1 Bug Squash */
(function(){var card=q('#fz-bugs');if(!card)return;var st=q('.fz-stage',card),site=q('.fz-site',st),over=q('.fz-over',st),sc=q('.fz-sc',st),lv=q('.fz-lives',st);
 var BUG='<svg viewBox="0 0 40 40" aria-hidden="true"><g stroke="#0e0b3d" stroke-width="2" stroke-linecap="round"><path d="M12 14 5 9M11 21H3M12 28l-7 5M28 14l7-5M29 21h8M28 28l7 5M17 8l-3-5M23 8l3-5"/></g><ellipse cx="20" cy="23" rx="9" ry="11" fill="#d93a3a"/><path d="M20 12v22" stroke="#0e0b3d" stroke-width="1.6"/><circle cx="20" cy="11" r="5" fill="#0e0b3d"/><circle cx="16" cy="20" r="1.8" fill="#0e0b3d"/><circle cx="24" cy="26" r="1.8" fill="#0e0b3d"/></svg>';
 var bugs=[],run=false,score,lives,last,t0,next;
 function setL(){lv.textContent=lives+(lives===1?' life':' lives')}
 function spawn(w,h){var s=Math.floor(Math.random()*4),x,y;if(s===0){x=rnd(0,w);y=-20}else if(s===1){x=w+20;y=rnd(0,h)}else if(s===2){x=rnd(0,w);y=h+20}else{x=-20;y=rnd(0,h)}
  var el=document.createElement('span');el.className='fz-bug';el.innerHTML=BUG;var b={el:el,x:x,y:y,dead:false,wob:rnd(0,6)};
  el.addEventListener('pointerdown',function(e){e.preventDefault();if(b.dead||!run)return;b.dead=true;el.classList.add('sq');score++;sc.textContent=score;setTimeout(function(){el.remove()},300)});
  st.appendChild(el);bugs.push(b)}
 function loop(ts){if(!run)return;var dt=Math.min(.05,(ts-(last||ts))/1000);last=ts;var el=(ts-t0)/1000,w=st.clientWidth,h=st.clientHeight,cx=w/2,cy=h/2,sp=55+el*4;
  if(ts>=next){spawn(w,h);next=ts+Math.max(330,1050-el*22)}
  bugs=bugs.filter(function(b){if(b.dead)return false;var dx=cx-b.x,dy=cy-b.y,d=Math.hypot(dx,dy);if(d<40){b.el.remove();lives--;setL();site.classList.remove('hit');void site.offsetWidth;site.classList.add('hit');if(lives<=0)end();return false}
   b.wob+=dt*8;var a=Math.atan2(dy,dx)+Math.sin(b.wob)*.35;b.x+=Math.cos(a)*sp*dt;b.y+=Math.sin(a)*sp*dt;b.el.style.transform='translate('+b.x+'px,'+b.y+'px) rotate('+(a*180/Math.PI+90)+'deg)';return true});
  if(run)requestAnimationFrame(loop)}
 function start(){bugs.forEach(function(b){b.el.remove()});bugs=[];qa('.fz-bug',st).forEach(function(e){e.remove()});score=0;lives=3;sc.textContent=0;setL();over.hidden=true;st.classList.add('live');run=true;last=0;t0=performance.now();next=t0+300;requestAnimationFrame(loop)}
 function end(){run=false;st.classList.remove('live');var nb=setBest('bugs',score);
  endScreen(over,'<b>'+score+' bugs squashed'+(nb&&score?', a new best!':'')+'</b>Real bugs and malware are much harder to spot. <a href="https://spiderits.com/web-security-maintenance/">See how we protect websites</a>.','I squashed '+score+' bugs in Bug Squash. Can you beat me?',start)}
 q('.fz-play',over).addEventListener('click',start);
 document.addEventListener('visibilitychange',function(){if(document.hidden&&run){last=0}})})();

/* 2 Web Archer */
(function(){var card=q('#fz-archer');if(!card)return;var st=q('.fz-stage',card),cv=q('canvas',st),over=q('.fz-over',st),sc=q('.fz-sc',st),ar=q('.fz-ar',st);
 var C,run=false,score,left,arrow=null,stuck=[],drag=null,tt=0,last=0,G=620,msg='',msgT=0;
 function bow(){return {x:56,y:C.h*.62}}
 function tgt(){return {x:C.w-46,y:C.h/2+Math.sin(tt*1.3)*(C.h/2-70)}}
 function draw(){var x=C.x,w=C.w,h=C.h,b=bow(),t=tgt();x.clearRect(0,0,w,h);
  x.fillStyle='rgba(255,255,255,.06)';x.fillRect(0,h-26,w,26);
  [[34,'#ffffff'],[24,'#4db8f1'],[14,'#358aed'],[6,'#ffd23f']].forEach(function(r){x.beginPath();x.ellipse(t.x,t.y,r[0]*.42,r[0],0,0,7);x.fillStyle=r[1];x.fill()});
  stuck.forEach(function(s){line(t.x+s.dx,t.y+s.dy,s.a,'#ffd27a')});
  var pull=drag?Math.min(110,Math.hypot(drag.sx-drag.x,drag.sy-drag.y)):0,ang=drag?Math.atan2(drag.sy-drag.y,drag.sx-drag.x):0,px=-Math.cos(ang)*pull*.35,py=-Math.sin(ang)*pull*.35;
  x.strokeStyle='#cfd8ff';x.lineWidth=4;x.lineCap='round';x.beginPath();x.arc(b.x,b.y,44,-1.15,1.15);x.stroke();
  var e1={x:b.x+Math.cos(-1.15)*44,y:b.y+Math.sin(-1.15)*44},e2={x:b.x+Math.cos(1.15)*44,y:b.y+Math.sin(1.15)*44},nx=b.x+px+(drag?0:0),ny=b.y+py;
  x.lineWidth=1.5;x.strokeStyle='#fff';x.beginPath();x.moveTo(e1.x,e1.y);x.lineTo(drag?nx:b.x+18,drag?ny:b.y);x.lineTo(e2.x,e2.y);x.stroke();
  if(drag&&pull>8){var vx=Math.cos(ang)*pull*7.4,vy=Math.sin(ang)*pull*7.4;line(nx,ny,ang,'#ffd27a');x.fillStyle='rgba(255,255,255,.45)';for(var i=1;i<9;i++){var s=i*.06;x.beginPath();x.arc(nx+vx*s,ny+vy*s+.5*G*s*s,2,0,7);x.fill()}}
  else if(!arrow&&run&&left>0)line(b.x+18,b.y,0,'#ffd27a');
  if(arrow)line(arrow.x,arrow.y,Math.atan2(arrow.vy,arrow.vx),'#ffd27a');
  if(msgT>0){x.globalAlpha=Math.min(1,msgT*2);x.fillStyle='#fff';x.font='600 22px Poppins,sans-serif';x.textAlign='center';x.fillText(msg,w/2,64);x.globalAlpha=1}}
 function line(px,py,a,c){var x=C.x;x.strokeStyle=c;x.lineWidth=3;x.beginPath();x.moveTo(px,py);x.lineTo(px-Math.cos(a)*34,py-Math.sin(a)*34);x.stroke();x.fillStyle=c;x.beginPath();x.moveTo(px+Math.cos(a)*6,py+Math.sin(a)*6);x.lineTo(px+Math.cos(a+2.5)*7,py+Math.sin(a+2.5)*7);x.lineTo(px+Math.cos(a-2.5)*7,py+Math.sin(a-2.5)*7);x.fill()}
 function say(m){msg=m;msgT=1.2}
 function loop(ts){if(!run)return;var dt=Math.min(.05,(ts-(last||ts))/1000);last=ts;tt+=dt;msgT=Math.max(0,msgT-dt);
  if(arrow){arrow.vy+=G*dt;var ox=arrow.x;arrow.x+=arrow.vx*dt;arrow.y+=arrow.vy*dt;var t=tgt();
   if(ox<t.x-4&&arrow.x>=t.x-4){var d=Math.abs(arrow.y-t.y),p=d<7?10:d<15?6:d<25?3:d<35?1:0;if(p){score+=p;sc.textContent=score;stuck.push({dx:-4,dy:arrow.y-t.y,a:Math.atan2(arrow.vy,arrow.vx)});say(p===10?'Bullseye! +10':'+'+p);arrow=null;after()}}
   if(arrow&&(arrow.x>C.w+40||arrow.y>C.h+40||arrow.x<-40)){say('Missed');arrow=null;after()}}
  draw();requestAnimationFrame(loop)}
 function after(){if(left<=0)setTimeout(end,700)}
 function pos(e){var r=cv.getBoundingClientRect();return {x:e.clientX-r.left,y:e.clientY-r.top}}
 cv.addEventListener('pointerdown',function(e){if(!run||arrow||left<=0)return;var p=pos(e);drag={sx:p.x,sy:p.y,x:p.x,y:p.y};try{cv.setPointerCapture(e.pointerId)}catch(_){}e.preventDefault()});
 cv.addEventListener('pointermove',function(e){if(!drag)return;var p=pos(e);drag.x=p.x;drag.y=p.y});
 function release(){if(!drag)return;var pull=Math.min(110,Math.hypot(drag.sx-drag.x,drag.sy-drag.y));if(pull>8){var a=Math.atan2(drag.sy-drag.y,drag.sx-drag.x),b=bow(),px=-Math.cos(a)*pull*.35,py=-Math.sin(a)*pull*.35;arrow={x:b.x+px,y:b.y+py,vx:Math.cos(a)*pull*7.4,vy:Math.sin(a)*pull*7.4};left--;ar.textContent=left}drag=null}
 cv.addEventListener('pointerup',release);cv.addEventListener('pointercancel',function(){drag=null});
 function start(){C=fit(cv);score=0;left=5;stuck=[];arrow=null;sc.textContent=0;ar.textContent=5;over.hidden=true;st.classList.add('live');run=true;last=0;requestAnimationFrame(loop)}
 function end(){run=false;st.classList.remove('live');var nb=setBest('archer',score);endScreen(over,'<b>'+score+' points'+(nb&&score?', a new best!':'')+'</b>'+(score>=30?'Sharp shooting. We aim our marketing just as carefully.':'Tip: a gentle pull with a slight upward angle goes a long way.'),'I scored '+score+' points in Web Archer. Your turn!',start)}
 q('.fz-play',over).addEventListener('click',start);window.addEventListener('resize',function(){if(run)C=fit(cv)})})();

/* 3 Pixel Pong */
(function(){var card=q('#fz-pong');if(!card)return;var st=q('.fz-stage',card),cv=q('canvas',st),over=q('.fz-over',st);
 var C,run=false,last=0,P,A,B,ps,as,keys={},PH=60,PW=10,WIN=5,serveT=0;
 function serve(dir){B={x:C.w/2,y:C.h/2,vx:dir*250,vy:rnd(-140,140),s:250};serveT=.6}
 function start(){C=fit(cv);P=C.h/2;A=C.h/2;ps=0;as=0;serve(Math.random()<.5?1:-1);over.hidden=true;st.classList.add('live');run=true;last=0;st.focus({preventScroll:true});requestAnimationFrame(loop)}
 function draw(){var x=C.x,w=C.w,h=C.h;x.clearRect(0,0,w,h);x.fillStyle='rgba(255,255,255,.18)';for(var y=8;y<h;y+=18)x.fillRect(w/2-1,y,2,9);
  x.fillStyle='#fff';x.font='700 34px Poppins,sans-serif';x.textAlign='center';x.globalAlpha=.85;x.fillText(ps,w/2-50,46);x.fillText(as,w/2+50,46);x.globalAlpha=1;
  x.fillStyle='#4db8f1';rr(16,P-PH/2,PW,PH);x.fillStyle='#ffd27a';rr(w-16-PW,A-PH/2,PW,PH);x.fillStyle='#fff';x.beginPath();x.arc(B.x,B.y,7,0,7);x.fill()}
 function rr(a,b,c,d){var x=C.x;x.beginPath();if(x.roundRect)x.roundRect(a,b,c,d,5);else x.rect(a,b,c,d);x.fill()}
 function loop(ts){if(!run)return;var dt=Math.min(.033,(ts-(last||ts))/1000);last=ts;var w=C.w,h=C.h;
  if(keys.ArrowUp)P-=360*dt;if(keys.ArrowDown)P+=360*dt;P=Math.max(PH/2,Math.min(h-PH/2,P));
  var target=B.vx>0?B.y:h/2;A+=Math.max(-215*dt,Math.min(215*dt,target-A));A=Math.max(PH/2,Math.min(h-PH/2,A));
  if(serveT>0)serveT-=dt;else{B.x+=B.vx*dt;B.y+=B.vy*dt;if(B.y<7){B.y=7;B.vy*=-1}if(B.y>h-7){B.y=h-7;B.vy*=-1}
   if(B.vx<0&&B.x-7<16+PW&&B.x>16&&Math.abs(B.y-P)<PH/2+7){B.s*=1.06;var o=(B.y-P)/(PH/2);B.vx=B.s;B.vy=o*B.s*.8;B.x=16+PW+7}
   if(B.vx>0&&B.x+7>w-16-PW&&B.x<w-16&&Math.abs(B.y-A)<PH/2+7){B.s*=1.06;var o2=(B.y-A)/(PH/2);B.vx=-B.s;B.vy=o2*B.s*.8;B.x=w-16-PW-7}
   if(B.x<-10){as++;if(as>=WIN)return end();serve(1)}if(B.x>w+10){ps++;if(ps>=WIN)return end();serve(-1)}}
  draw();requestAnimationFrame(loop)}
 function end(){run=false;st.classList.remove('live');draw();var won=ps>as;if(won){store.pong=(store.pong||0)+1;try{var s0=JSON.parse(localStorage.getItem('sits_fun')||'{}')||{};s0.pong=store.pong;localStorage.setItem('sits_fun',JSON.stringify(s0))}catch(e){}showBest('pong')}
  endScreen(over,'<b>'+(won?'You win '+ps+' to '+as+'!':'Robot wins '+as+' to '+ps)+'</b>'+(won?'Our robot needs a software update.':'It never gets tired. Try again?'),won?'I beat the Spider ITS robot at Pixel Pong '+ps+' to '+as+'.':'',start)}
 st.addEventListener('pointermove',function(e){if(!run)return;var r=cv.getBoundingClientRect();P=e.clientY-r.top});
 st.addEventListener('keydown',function(e){if(run&&(e.key==='ArrowUp'||e.key==='ArrowDown')){keys[e.key]=true;e.preventDefault()}});
 st.addEventListener('keyup',function(e){keys[e.key]=false});
 q('.fz-play',over).addEventListener('click',start);window.addEventListener('resize',function(){if(run)C=fit(cv)})})();

/* 4 Sorting Race */
(function(){var card=q('#fz-race');if(!card)return;var st=q('.fz-stage',card),cv=q('canvas',st),over=q('.fz-over',st),res=q('.fz-res',card);
 function sw(a,i,j){var t=a[i];a[i]=a[j];a[j]=t}
 function* bubble(a){for(let i=0;i<a.length;i++)for(let j=0;j<a.length-1-i;j++){yield [j,j+1];if(a[j]>a[j+1])sw(a,j,j+1)}}
 function* insertion(a){for(let i=1;i<a.length;i++){let j=i;while(j>0){yield [j-1,j];if(a[j-1]>a[j]){sw(a,j-1,j);j--}else break}}}
 function* quick(a,lo,hi){if(lo===undefined){lo=0;hi=a.length-1}if(lo>=hi)return;let p=a[hi],i=lo;for(let j=lo;j<hi;j++){yield [j,hi];if(a[j]<p){sw(a,i,j);i++}}sw(a,i,hi);yield* quick(a,lo,i-1);yield* quick(a,i+1,hi)}
 var L=[['Bubble sort','O(n²)',bubble],['Insertion sort','O(n²)',insertion],['Quick sort','O(n log n)',quick]],lanes,run=false,C,place;
 function setup(){var base=[];for(var i=1;i<=40;i++)base.push(i);for(i=base.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1));sw(base,i,j)}
  lanes=L.map(function(l){var a=base.slice();return {name:l[0],big:l[1],a:a,g:l[2](a),hi:[],n:0,done:false,place:0}});place=0}
 function draw(){var x=C.x,w=C.w,h=C.h,lh=h/3;x.clearRect(0,0,w,h);lanes.forEach(function(ln,k){var top=k*lh,bw=(w-24)/40;
  x.fillStyle='rgba(255,255,255,.85)';x.font='600 12px Poppins,sans-serif';x.textAlign='left';x.fillText(ln.name+'  '+ln.big,12,top+16);x.textAlign='right';x.fillText(ln.done?('#'+ln.place+'  '+ln.n+' steps'):(ln.n+' steps'),w-12,top+16);
  ln.a.forEach(function(v,i){var bh=(lh-30)*v/40;x.fillStyle=ln.done?'#3ddc84':(ln.hi.indexOf(i)>=0?'#ffd27a':'#4db8f1');x.fillRect(12+i*bw+1,top+lh-6-bh,Math.max(1,bw-2),bh)})})}
 function loop(){if(!run)return;var all=true;lanes.forEach(function(ln){if(ln.done)return;for(var s=0;s<3;s++){var r=ln.g.next();if(r.done){ln.done=true;ln.hi=[];ln.place=++place;break}ln.hi=r.value;ln.n++}if(!ln.done)all=false});draw();if(all)return end();requestAnimationFrame(loop)}
 function start(){C=fit(cv);setup();res.innerHTML='';over.hidden=true;run=true;requestAnimationFrame(loop)}
 function end(){run=false;draw();var s=lanes.slice().sort(function(a,b){return a.place-b.place});res.innerHTML=s.map(function(l){return '<li><span><b>#'+l.place+' '+l.name+'</b> '+l.big+'</span><span>'+l.n+' comparisons</span></li>'}).join('');
  endScreen(over,'<b>'+s[0].name+' wins</b>Same bars, '+Math.round(s[2].n/Math.max(1,s[0].n))+' times fewer steps. Smart code is why good websites feel fast.','',start);q('.fz-again',over).textContent='Race again'}
 q('.fz-play',over).addEventListener('click',start);
 if('IntersectionObserver' in window){var io=new IntersectionObserver(function(e){if(e[0].isIntersecting){C=fit(cv);setup();draw();io.disconnect()}});io.observe(cv)}})();

/* 5 The Worst Form Ever */
(function(){var card=q('#fz-form');if(!card)return;var bad=q('.fz-bad',card),good=q('.fz-good',card),rng=q('.fz-phone',card),pv=q('.fz-pv',card),agree=q('.fz-agree',card),send=q('.fz-send',card),runA=q('.fz-run',card),msg=q('.fz-msg',card),tm=q('.fz-time',card),fix=q('.fz-fix',card),t0=null,timer,flees=0,unticks=0;
 function startT(){if(t0)return;t0=Date.now();timer=setInterval(function(){tm.textContent='Time spent: '+Math.round((Date.now()-t0)/1000)+'s'},1000)}
 rng.addEventListener('input',function(){startT();pv.textContent=String(rng.value).padStart(11,'0')});
 agree.addEventListener('change',function(){startT();if(agree.checked&&unticks<2){unticks++;setTimeout(function(){agree.checked=false;msg.textContent=unticks===1?'Are you sure you agree? Please agree again.':'Hmm, it unticked itself. One more time.'},450)}else if(agree.checked)msg.textContent='Thank you for agreeing to agree.'});
 function flee(){if(flees>=6)return false;flees++;var w=runA.clientWidth-send.offsetWidth,nx=Math.random()*Math.max(0,w);send.style.left=nx+'px';msg.textContent=['Catch me if you can.','Too slow!','Nope.','Almost!','Getting tired...','Fine, one more try.'][flees-1];return true}
 send.addEventListener('pointerenter',function(e){if(e.pointerType==='mouse')flee()});
 send.addEventListener('click',function(e){startT();if(flees<3&&flee()){e.preventDefault();return}var ok=rng.value.length>=10&&/^0?1[3-9]/.test(String(rng.value).padStart(11,'0'))&&agree.checked;
  msg.textContent=ok?'Sent! Just kidding, nothing was sent. You beat the worst form ever.':'The form says: something is wrong. It will not say what. (Good forms always tell you.)'});
 fix.addEventListener('click',function(){startT();clearInterval(timer);var s=Math.round((Date.now()-t0)/1000);bad.hidden=true;good.hidden=false;fix.hidden=true;tm.textContent='You spent '+s+'s on the bad form. Try the fixed one.';var inp=q('.fz-in',good);inp.focus({preventScroll:true});var g0=Date.now();
  q('.fz-send2',good).addEventListener('click',function(){var v=inp.value.replace(/\D/g,''),m=q('.fz-msg2',good);if(!/^01[3-9]\d{8}$/.test(v)){m.textContent='Please type an 11-digit mobile number, like 01712345678.';inp.focus();return}var n=Math.max(1,Math.round((Date.now()-g0)/1000));m.textContent='Done in '+n+(n>1?' seconds':' second')+'. That is the kind of form we build. (Demo only, nothing was sent.)'})})})();

/* 6 Reaction Test */
(function(){var box=q('#fz-react .fz-react');if(!box)return;var b=q('b',box),s=q('span',box),state='idle',t,tg,hist=[];
 function set(c,x,y){box.className='fz-react '+c;b.textContent=x;s.textContent=y}
 function hit(){if(state==='idle'||state==='res'||state==='early'){state='wait';set('wait','Wait for blue...','Do not tap yet');t=setTimeout(function(){state='go';tg=performance.now();set('go','Tap!','Now!')},rnd(1300,3800))}
  else if(state==='wait'){clearTimeout(t);state='early';set('early','Too soon!','Tap to try again')}
  else if(state==='go'){var ms=Math.round(performance.now()-tg);state='res';hist.push(ms);if(hist.length>5)hist.shift();var nb=setBest('react',ms,true),avg=Math.round(hist.reduce(function(a,c){return a+c},0)/hist.length);set('res',ms+' ms'+(nb?', new best!':''),(hist.length>1?'Average of last '+hist.length+': '+avg+' ms. ':'')+'Tap to go again')}}
 box.addEventListener('pointerdown',function(e){e.preventDefault();hit()});box.addEventListener('keydown',function(e){if(e.key===' '||e.key==='Enter'){e.preventDefault();hit()}})})();

/* 7 Guess the Colour Code */
(function(){var card=q('#fz-hex');if(!card)return;var sw=q('.fz-sw',card),opts=q('.fz-opts',card),msg=q('.fz-hexmsg',card),streak=0,lock=false;
 function hx(c){return '#'+c.map(function(v){v=Math.max(0,Math.min(255,Math.round(v)));return (v<16?'0':'')+v.toString(16)}).join('').toUpperCase()}
 function round(){lock=false;opts.classList.remove('done');var c=[rnd(0,255),rnd(0,255),rnd(0,255)],ans=hx(c),set=[ans];
  while(set.length<4){var d=c.map(function(v){var k=Math.random()<.5?-1:1;return v+k*rnd(40,140)}),h=hx(d);if(set.indexOf(h)<0)set.push(h)}
  set.sort(function(){return Math.random()-.5});sw.style.background=ans;opts.innerHTML='';
  set.forEach(function(h){var bt=document.createElement('button');bt.type='button';bt.innerHTML='<i style="background:'+h+'"></i>'+h;bt.addEventListener('click',function(){if(lock)return;lock=true;opts.classList.add('done');
   qa('button',opts).forEach(function(x){if(x.textContent===ans)x.classList.add('ok')});
   if(h===ans){streak++;setBest('hex',streak);msg.textContent='Correct! Streak: '+streak;setTimeout(round,900)}else{bt.classList.add('no');msg.textContent='Not quite. Streak ended at '+streak+'. Next colour coming...';streak=0;setTimeout(round,1800)}});opts.appendChild(bt)})}
 round()})();

/* 8 Tech Fact or Myth? */
(function(){var card=q('#fz-quiz');if(!card)return;var qn=q('.fz-qn',card),qt=q('.fz-q',card),ex=q('.fz-exp',card),nx=q('.fz-next',card),bs=qa('.fz-qb .fz-btn',card);
 var F=[
 ['The first website ever made is still online today.',1,'CERN put the first website back online at info.cern.ch, so you can still visit it.'],
 ['The first web page went live in 1991.',1,'Tim Berners-Lee published the first website at CERN in 1991.'],
 ['The first .com domain ever registered was symbolics.com.',1,'Symbolics, a computer maker, registered it on 15 March 1985.'],
 ['Error 404 is named after an office, room 404, at CERN.',0,'A popular story, but no. HTTP status codes are simply numbered by type, and 4xx means a problem with the request.'],
 ['Google was once called BackRub.',1,'Larry Page and Sergey Brin called their early search project BackRub before renaming it Google.'],
 ['JavaScript is a lighter version of Java.',0,'They are different languages. The similar name was a marketing choice in 1995.'],
 ['The first version of JavaScript was written in about 10 days.',1,'Brendan Eich wrote the first version at Netscape in May 1995 in roughly ten days.'],
 ['The word "bug" for a computer fault comes from a moth found in a computer in 1947.',0,'Engineers already said "bug" long before. The 1947 moth, taped into a Harvard logbook, was famous as the "first actual case of bug being found", which is a joke on the older word.'],
 ['The first YouTube video was filmed at a zoo.',1,'"Me at the zoo" was uploaded on 23 April 2005 and is still on YouTube.'],
 ['Ray Tomlinson chose the @ sign for email addresses.',1,'He sent the first network email between two computers in 1971 and picked @ to join the user and computer names.'],
 ['An 8-character password with one number is strong enough.',0,'Short passwords can be guessed quickly by modern computers. Use 12 to 16 characters or more, or try our free password generator.'],
 ['One of the first webcams was pointed at a coffee pot.',1,'Researchers at Cambridge University watched the Trojan Room coffee pot from 1991 so they would not walk to an empty pot.']
 ],order,i,score,fin=false;
 function start(){order=F.map(function(_,k){return k}).sort(function(){return Math.random()-.5});i=0;score=0;show()}
 function show(){var f=F[order[i]];qn.textContent='Question '+(i+1)+' of 12';qt.textContent=f[0];ex.innerHTML='';nx.hidden=true;bs.forEach(function(b){b.disabled=false;b.hidden=false})}
 bs.forEach(function(b){b.addEventListener('click',function(){var f=F[order[i]],ok=+b.getAttribute('data-a')===f[1];if(ok)score++;bs.forEach(function(x){x.disabled=true});
  ex.innerHTML='<b class="'+(ok?'ok':'no')+'">'+(ok?'Correct. ':'Not quite. ')+'It is a '+(f[1]?'fact':'myth')+'.</b> '+f[2]+(order[i]===10?' <a href="https://spiderits.com/tools/password-generator/">Open the password generator</a>.':'');
  nx.textContent=i<11?'Next':'See my score';nx.hidden=false;nx.focus({preventScroll:true})})});
 nx.addEventListener('click',function(){if(fin){fin=false;start();return}if(i<11){i++;show();return}fin=true;var nb=setBest('quiz',score);qn.textContent='Finished';qt.textContent='You scored '+score+' out of 12'+(nb?', your best so far!':'.');
  ex.innerHTML=score>=10?'Impressive. You know your tech history.':score>=7?'Good going. A few of those myths are very convincing.':'Now you know a few more stories to share.';bs.forEach(function(b){b.hidden=true});nx.textContent='Play again'});
 start()})();
})();
</script>
<?php }, 62 );
