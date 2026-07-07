/* FPIVOT – Animations JS */
(function(){
'use strict';

/* ── Speed Lines ──────────────────────────────────────── */
function buildSpeedLines(wrap){
  if(!wrap) return;
  for(var i=0;i<14;i++){
    var l=document.createElement('div');
    l.className='speed-line';
    var top=8+Math.random()*84;
    var w=50+Math.random()*220;
    var dur=1.0+Math.random()*2.8;
    var del=Math.random()*5;
    l.style.cssText='top:'+top+'%;width:'+w+'px;animation-duration:'+dur+'s;animation-delay:'+del+'s;opacity:'+(0.2+Math.random()*0.65)+';';
    wrap.appendChild(l);
  }
}

/* ── Drone SVG factory ────────────────────────────────── */
function makeDrone(size){
  var ns='http://www.w3.org/2000/svg';
  var s=document.createElementNS(ns,'svg');
  s.setAttribute('viewBox','0 0 80 80');
  s.setAttribute('width',size||80);
  s.setAttribute('height',size||80);
  s.setAttribute('fill','none');
  s.innerHTML=
    '<g class="drone-float">'+
      '<line x1="40" y1="40" x2="13" y2="13" stroke="rgba(200,255,0,.5)" stroke-width="1.5"/>'+
      '<line x1="40" y1="40" x2="67" y2="13" stroke="rgba(200,255,0,.5)" stroke-width="1.5"/>'+
      '<line x1="40" y1="40" x2="13" y2="67" stroke="rgba(200,255,0,.5)" stroke-width="1.5"/>'+
      '<line x1="40" y1="40" x2="67" y2="67" stroke="rgba(200,255,0,.5)" stroke-width="1.5"/>'+
      /* motors */
      '<circle cx="13" cy="13" r="5.5" stroke="rgba(200,255,0,.6)" stroke-width="1"/>'+
      '<circle cx="67" cy="13" r="5.5" stroke="rgba(200,255,0,.6)" stroke-width="1"/>'+
      '<circle cx="13" cy="67" r="5.5" stroke="rgba(200,255,0,.6)" stroke-width="1"/>'+
      '<circle cx="67" cy="67" r="5.5" stroke="rgba(200,255,0,.6)" stroke-width="1"/>'+
      /* props */
      '<ellipse class="prop-spin" cx="13" cy="13" rx="9" ry="2" stroke="rgba(200,255,0,.45)" stroke-width="1"/>'+
      '<ellipse class="prop-spin" cx="67" cy="13" rx="9" ry="2" stroke="rgba(200,255,0,.45)" stroke-width="1" style="animation-delay:.025s"/>'+
      '<ellipse class="prop-spin" cx="13" cy="67" rx="9" ry="2" stroke="rgba(200,255,0,.45)" stroke-width="1" style="animation-delay:.05s"/>'+
      '<ellipse class="prop-spin" cx="67" cy="67" rx="9" ry="2" stroke="rgba(200,255,0,.45)" stroke-width="1" style="animation-delay:.075s"/>'+
      /* body */
      '<rect x="33" y="33" width="14" height="14" rx="2" fill="rgba(200,255,0,.12)" stroke="rgba(200,255,0,.75)" stroke-width="1.5"/>'+
      /* camera */
      '<circle cx="40" cy="44" r="2.5" fill="rgba(200,255,0,.9)"/>'+
      '<circle cx="40" cy="44" r="1" fill="#0c0c0c"/>'+
    '</g>';
  return s;
}

/* ── Radar HTML ───────────────────────────────────────── */
function buildRadar(wrap){
  if(!wrap) return;
  wrap.className='radar';
  wrap.innerHTML=
    '<div class="radar-ring"></div>'+
    '<div class="radar-ring"></div>'+
    '<div class="radar-ring"></div>'+
    '<div class="radar-arm"></div>'+
    '<div class="radar-blip"></div>'+
    '<div class="radar-blip"></div>'+
    '<div class="radar-blip"></div>';
}

/* ── Scroll Reveal ────────────────────────────────────── */
function initReveal(){
  if(!('IntersectionObserver' in window)) return;
  var sel='.reveal,.reveal-left,.reveal-right,.pcard,.cat-tile,.manifest-item,.sband-item,.spec-row,.contact-info-item,.shop-header,.feat-body,.feat-visual';
  var els=document.querySelectorAll(sel);
  var obs=new IntersectionObserver(function(entries){
    entries.forEach(function(e,i){
      if(e.isIntersecting){
        var el=e.target;
        var d=parseInt(el.dataset.d||0,10);
        setTimeout(function(){
          el.style.opacity='1';
          el.style.transform='translate(0,0)';
          el.classList.add('visible');
        }, d);
        obs.unobserve(el);
      }
    });
  },{threshold:.08,rootMargin:'0px 0px -32px 0px'});
  els.forEach(function(el,i){
    if(el.classList.contains('reveal-left')||el.classList.contains('reveal-right')) return;
    if(!el.style.opacity){
      el.style.opacity='0';
      el.style.transform='translateY(22px)';
      el.style.transition='opacity .5s ease '+(i%7*.06)+'s,transform .5s ease '+(i%7*.06)+'s';
    }
    obs.observe(el);
  });
}

/* ── Count-up ─────────────────────────────────────────── */
function countUp(el){
  var raw=el.textContent.trim();
  var m=raw.match(/^([^\d]*)(\d+(?:\.\d+)?)([^\d]*)$/);
  if(!m) return;
  var pre=m[1], tgt=parseFloat(m[2]), suf=m[3];
  var dur=1500, t0=performance.now();
  var isInt=Number.isInteger(tgt);
  function ease(x){ return 1-Math.pow(1-x,3); }
  (function tick(now){
    var p=Math.min((now-t0)/dur,1);
    var v=tgt*ease(p);
    el.textContent=pre+(isInt?Math.round(v):v.toFixed(1))+suf;
    if(p<1) requestAnimationFrame(tick);
  })(t0);
}
function initCountUp(){
  if(!('IntersectionObserver' in window)) return;
  var els=document.querySelectorAll('.sband-val,.hstat-val,.stat-val');
  var obs=new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      if(e.isIntersecting){ countUp(e.target); obs.unobserve(e.target); }
    });
  },{threshold:.5});
  els.forEach(function(el){ obs.observe(el); });
}

/* ── Parallax ─────────────────────────────────────────── */
function initParallax(){
  var img=document.querySelector('.hero-right img');
  if(!img) return;
  window.addEventListener('scroll',function(){
    img.style.transform='translateY('+(window.scrollY*.22)+'px) scale(1.05)';
  },{passive:true});
}

function initTileParallax(){
  document.querySelectorAll('.cat-tile').forEach(function(tile){
    tile.addEventListener('mousemove',function(e){
      var r=tile.getBoundingClientRect();
      var x=(e.clientX-r.left)/r.width-.5;
      var y=(e.clientY-r.top)/r.height-.5;
      var img=tile.querySelector('img');
      if(img) img.style.transform='scale(1.08) translate('+(x*14)+'px,'+(y*9)+'px)';
    });
    tile.addEventListener('mouseleave',function(){
      var img=tile.querySelector('img');
      if(img) img.style.transform='';
    });
  });
}

/* ── 404 drone ────────────────────────────────────────── */
function init404(){
  var wrap=document.getElementById('drone-404-wrap');
  if(!wrap) return;
  var d=makeDrone(160);
  d.style.filter='drop-shadow(0 0 16px rgba(200,255,0,.5))';
  wrap.appendChild(d);
  /* shake on click */
  wrap.style.cursor='pointer';
  wrap.addEventListener('click',function(){
    wrap.classList.remove('shake');
    void wrap.offsetWidth;
    wrap.classList.add('shake');
  });
}

/* ── Glitch init ──────────────────────────────────────── */
function initGlitch(){
  document.querySelectorAll('.glitch').forEach(function(el){
    if(!el.dataset.g) el.dataset.g=el.textContent;
  });
}

/* ── Init ─────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded',function(){

  /* Speed lines in hero right panel */
  buildSpeedLines(document.querySelector('.speed-lines'));

  /* Floating drone in hero */
  var heroSlot=document.getElementById('hero-drone');
  if(heroSlot){
    var d=makeDrone(96);
    d.style.filter='drop-shadow(0 0 14px rgba(200,255,0,.4))';
    heroSlot.appendChild(d);
  }

  /* Radar widget */
  buildRadar(document.getElementById('radar-slot'));

  /* Scroll reveals */
  initReveal();
  initCountUp();
  initParallax();
  initTileParallax();
  init404();
  initGlitch();

});
})();
