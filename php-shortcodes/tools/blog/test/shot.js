const { chromium } = require('/opt/node22/lib/node_modules/playwright');
const B='http://localhost:8766', OUT=process.argv[2];
(async()=>{
  const b=await chromium.launch(); const ctx=await b.newContext();
  await ctx.route(/fonts\.(googleapis|gstatic)/,r=>r.abort());
  const errs=[];
  async function open(path,w,h){const p=await ctx.newPage();await p.setViewportSize({width:w,height:h});
    p.on('pageerror',e=>errs.push(path+' '+e.message));p.on('console',m=>{if(m.type()==='error'&&!/ERR_FAILED/.test(m.text()))errs.push(path+' console '+m.text())});
    await p.goto(B+path,{waitUntil:'networkidle'});return p;}
  async function shoot(p,name){
    await p.evaluate(async()=>{for(let y=0;y<document.body.scrollHeight;y+=400){window.scrollTo(0,y);await new Promise(r=>setTimeout(r,40));}window.scrollTo(0,0);});
    await p.addStyleTag({content:'#rhx-gh .mm{display:none!important} .rp-prog{display:none}'});
    await p.waitForTimeout(900);
    await p.screenshot({path:`${OUT}/${name}.jpg`,fullPage:true,quality:72,type:'jpeg'});}
  const pages=(process.argv[3]||'blogs,single').split(',');
  const map={blogs:'/blogs/',page2:'/blogs/page/2/',cat:'/category/accreditation/',search:'/?s=quality',single:'/blogs/post-1/',single6:'/blogs/post-6/'};
  for(const n of pages) for(const [w,h,t] of [[1440,900,'desktop'],[390,844,'mobile']]){const p=await open(map[n],w,h);await shoot(p,`${n}-${t}`);
    if(n==='single'){console.log(t,'toc',await p.$$eval('.rp-toc li',a=>a.length),'hidden',await p.$eval('.rp-toc',e=>e.hidden), 'open',await p.$eval('.rp-toc',e=>e.open));
      await p.evaluate(()=>window.scrollTo(0,2200));await p.waitForTimeout(400);
      console.log(t,'prog',await p.$eval('.rp-prog i',e=>e.style.transform),'progtop',await p.$eval('.rp-prog',e=>e.style.top),'on',await p.$$eval('.rp-toc a.on',a=>a.map(x=>x.textContent)));
      await p.screenshot({path:`${OUT}/${n}-${t}-scrolled.jpg`,quality:72,type:'jpeg'});}
    await p.close();}
  // overflow check
  for(const n of pages){const p=await open(map[n],390,844);console.log(n,'overflow',await p.evaluate(()=>document.documentElement.scrollWidth));await p.close();}
  console.log('errors',errs);await b.close();})();
