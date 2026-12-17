(function(){
  var R=document.getElementById('rhx');
  if(!R||R.dataset.ready)return;
  R.dataset.ready='1';R.classList.add('js');
  var els=[].slice.call(R.querySelectorAll('[data-r]'));
  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{rootMargin:'0px 0px -8% 0px',threshold:.08});
    els.forEach(function(e){io.observe(e);});
  }else els.forEach(function(e){e.classList.add('in');});
  /* header bottom edge (fixed global header + WP admin bar) */
  function hb(){var h=document.getElementById('rhx-hd');var b=h?h.getBoundingClientRect().bottom:0;return Math.max(0,Math.round(b));}
  window.rhxBlogHb=hb;
  /*@SINGLE@*/
})();
