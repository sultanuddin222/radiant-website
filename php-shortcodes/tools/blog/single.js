  var P=R.querySelector('.rp-prog'),PI=P&&P.querySelector('i'),C=R.querySelector('.rp-c');
  function top(){var t=hb();R.style.setProperty('--rp-top',(t+24)+'px');if(P)P.style.top=t+'px';return t;}
  function prog(){if(!PI||!C)return;var r=C.getBoundingClientRect(),vh=window.innerHeight,t=top();var tot=r.height-(vh-t)*.6;var p=tot>0?Math.min(1,Math.max(0,(t-r.top)/tot)):0;PI.style.transform='scaleX('+p.toFixed(4)+')';}
  /* table of contents from the article's h2 / h3 */
  var toc=R.querySelector('.rp-toc'),list=toc&&toc.querySelector('ol'),hs=C?[].slice.call(C.querySelectorAll('h2,h3')):[],links=[];
  if(toc&&hs.length>=2){
    var used={};
    hs.forEach(function(h,i){
      var t=(h.textContent||'').trim();if(!t)return;
      if(!h.id){var s=t.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'').slice(0,60)||('section-'+(i+1));var b=s,n=2;while(used[s]||document.getElementById(s)){s=b+'-'+n++;}h.id=s;}
      used[h.id]=1;
      var li=document.createElement('li');li.className=h.tagName==='H3'?'l3':'l2';
      var a=document.createElement('a');a.href='#'+h.id;a.textContent=t;li.appendChild(a);list.appendChild(li);links.push([h,a]);
      a.addEventListener('click',function(e){e.preventDefault();var y=h.getBoundingClientRect().top+window.pageYOffset-top()-20;window.scrollTo({top:y,behavior:'smooth'});if(history.replaceState)history.replaceState(null,'','#'+h.id);if(window.innerWidth<=960)toc.open=false;});
    });
    toc.hidden=false;
    if(window.innerWidth<=960)toc.open=false;
  }
  function spy(){if(!links.length)return;var t=top()+60,cur=null;links.forEach(function(x){if(x[0].getBoundingClientRect().top<=t)cur=x;});links.forEach(function(x){x[1].classList.toggle('on',x===cur);});}
  var tk=false;function on(){if(tk)return;tk=true;requestAnimationFrame(function(){tk=false;prog();spy();});}
  window.addEventListener('scroll',on,{passive:true});window.addEventListener('resize',on);on();setTimeout(on,600);
  /* copy link */
  var cp=R.querySelector('.rp-share button[data-copy]');
  if(cp)cp.addEventListener('click',function(){var u=cp.getAttribute('data-copy');function ok(){cp.classList.add('ok');setTimeout(function(){cp.classList.remove('ok');},1800);}
    if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(u).then(ok,fb);}else fb();
    function fb(){var ta=document.createElement('textarea');ta.value=u;ta.setAttribute('readonly','');ta.style.position='fixed';ta.style.opacity='0';document.body.appendChild(ta);ta.select();try{document.execCommand('copy');ok();}catch(e){}document.body.removeChild(ta);}
  });
  /* open share links in a small window */
  [].forEach.call(R.querySelectorAll('.rp-share a[data-pop]'),function(a){a.addEventListener('click',function(e){var w=window.open(a.href,'rhxshare','width=620,height=640');if(w){try{w.opener=null;}catch(x){}e.preventDefault();}});});
