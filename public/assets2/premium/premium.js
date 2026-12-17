(function(){
  'use strict';
  var d=document;
  /* nav */
  var nav=d.querySelector('.nav'),burger=d.querySelector('.burger'),menu=d.querySelector('.menu');
  function sc(){nav&&nav.classList.toggle('scrolled',window.scrollY>40)}
  sc();window.addEventListener('scroll',sc,{passive:true});
  if(burger){burger.addEventListener('click',function(){var o=menu.classList.toggle('open');burger.setAttribute('aria-expanded',o)});
    menu.addEventListener('click',function(e){if(e.target.tagName==='A'){menu.classList.remove('open');burger.setAttribute('aria-expanded','false')}})}
  /* reveal */
  var rv=d.querySelectorAll('.rv');
  if('IntersectionObserver' in window){var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.12});rv.forEach(function(el){io.observe(el)})}
  else rv.forEach(function(el){el.classList.add('in')});
  /* hero slider */
  var slides=d.querySelectorAll('.hero-slide'),dots=d.querySelectorAll('.dots button'),cur=0,t;
  function go(i){if(!slides.length)return;cur=(i+slides.length)%slides.length;slides.forEach(function(s,k){s.classList.toggle('on',k===cur)});dots.forEach(function(b,k){b.classList.toggle('on',k===cur)})}
  function auto(){clearInterval(t);if(slides.length>1)t=setInterval(function(){go(cur+1)},6000)}
  dots.forEach(function(b,k){b.addEventListener('click',function(){go(k);auto()})});auto();
  /* date inputs: checkout >= checkin */
  var ci=d.getElementById('check_in_date'),co=d.getElementById('check_out_date');
  if(ci&&co){ci.addEventListener('change',function(){co.min=ci.value;if(co.value&&co.value<ci.value)co.value=ci.value})}
  /* lightbox (any [data-lb] group) */
  var lb=d.getElementById('lb');
  if(lb){
    var im=lb.querySelector('img'),ct=lb.querySelector('.c'),list=[],ix=0;
    function show(i){ix=(i+list.length)%list.length;im.src=list[ix];ct.textContent=(ix+1)+' / '+list.length}
    function open(l,i){list=l;show(i);lb.classList.add('open');d.body.style.overflow='hidden';lb.querySelector('.x').focus()}
    function close(){lb.classList.remove('open');d.body.style.overflow=''}
    d.querySelectorAll('[data-lb]').forEach(function(el){el.addEventListener('click',function(){
      var grp=el.getAttribute('data-lb'),els=[].slice.call(d.querySelectorAll('[data-lb="'+grp+'"]'));
      open(els.map(function(x){return x.getAttribute('data-src')}),els.indexOf(el))})});
    lb.querySelector('.x').onclick=close;lb.querySelector('.p').onclick=function(){show(ix-1)};lb.querySelector('.n').onclick=function(){show(ix+1)};
    lb.addEventListener('click',function(e){if(e.target===lb)close()});
    d.addEventListener('keydown',function(e){if(!lb.classList.contains('open'))return;if(e.key==='Escape')close();if(e.key==='ArrowLeft')show(ix-1);if(e.key==='ArrowRight')show(ix+1)});
  }
  /* room detail gallery */
  var gm=d.getElementById('galMain');
  if(gm&&window.__gal&&window.__gal.length){
    var g=window.__gal,gi=0,th=d.querySelectorAll('.thumbs button');
    function gs(i){gi=(i+g.length)%g.length;gm.src=g[gi];th.forEach(function(b,k){b.classList.toggle('on',k===gi)})}
    th.forEach(function(b,k){b.addEventListener('click',function(){gs(k)})});
    var pp=d.getElementById('galP'),nn=d.getElementById('galN');
    if(pp)pp.onclick=function(){gs(gi-1)};if(nn)nn.onclick=function(){gs(gi+1)};
  }
})();
