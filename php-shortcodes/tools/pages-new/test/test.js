const { chromium } = require('playwright');
const fs = require('fs');
const B = 'http://localhost:8765', OUT = process.argv[2];
(async () => {
  const b = await chromium.launch();
  const ctx = await b.newContext();
  await ctx.route(/dev2\.radconsultgrp\.com|fonts\.(googleapis|gstatic)/, r => r.abort());
  await ctx.route(/dev2\.radconsultgrp\.com.*Logo/, r => r.fulfill({ path: __dirname + '/assets/radiant-logo.png' }));
  const errs = [];
  async function open(path, w, h) {
    const p = await ctx.newPage(); await p.setViewportSize({ width: w, height: h });
    p.on('pageerror', e => errs.push(path + ' ' + e.message));
    p.on('console', m => { if (m.type() === 'error' && !/ERR_FAILED|404/.test(m.text())) errs.push(path + ' console ' + m.text()); });
    await p.goto(B + path);
    return p;
  }
  async function shoot(p, name) {
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 50)); } window.scrollTo(0, 0); });
    await p.addStyleTag({ content: '#rhx-gh .mm{display:none!important}' });
    await p.waitForTimeout(900);
    await p.screenshot({ path: `${OUT}/${name}.jpg`, fullPage: true, quality: 70, type: 'jpeg' });
  }
  for (const [path, n] of [['/industries/', 'industries'], ['/medical-tourism/', 'medical-tourism'], ['/contact-us/', 'contact']]) {
    for (const [w, h, t] of [[1440, 900, 'desktop'], [390, 844, 'mobile']]) {
      const p = await open(path, w, h); await shoot(p, `${n}-${t}`); await p.close();
    }
  }
  // interactions
  let p = await open('/industries/', 1440, 900);
  await p.click('.in-tl[data-x="4"]'); await p.waitForTimeout(1200);
  console.log('tile->tab', await p.$eval('.sp-xt.on', e => e.textContent.trim()), await p.$eval('.sp-xp.on h3', e => e.textContent));
  await p.click('.in-rb:nth-child(6)'); await p.waitForTimeout(300);
  console.log('role', await p.$eval('.in-rn', e => e.textContent), await p.$$eval('.in-sg.hit .k', a => a.map(x => x.textContent).join(',')));
  console.log('nav current', await p.$$eval('#rhx-nav > a.cur', a => a.map(x => x.textContent)));
  await p.locator('#in-roles').scrollIntoViewIfNeeded(); await p.waitForTimeout(800);
  await p.locator('#in-roles').screenshot({ path: `${OUT}/industries-roles.jpg`, quality: 70, type: 'jpeg' });
  await p.close();
  p = await open('/medical-tourism/', 1440, 900);
  await p.click('#mt-sb2'); await p.waitForTimeout(700);
  console.log('stage', await p.$eval('.mt-sp.on h3', e => e.textContent), await p.$eval('.mt-ln', e => getComputedStyle(e).getPropertyValue('--p')));
  await p.locator('#mt-path').scrollIntoViewIfNeeded(); await p.waitForTimeout(800);
  await p.locator('#mt-path').screenshot({ path: `${OUT}/mt-path.jpg`, quality: 70, type: 'jpeg' });
  await p.close();
  // contact form (own handler) with stale nonce -> refresh -> send
  p = await open('/contact-us/?service=infection', 1440, 900);
  console.log('preselect', await p.$eval('select[name=interest]', s => s.value));
  await p.$eval('#rhx-form', f => f.setAttribute('data-nonce', 'stale'));
  await p.waitForTimeout(3200);
  await p.fill('input[name=name]', 'Test Person'); await p.fill('input[name=organization]', 'Test Hospital');
  await p.fill('input[name=email]', 'test@example.com'); await p.fill('textarea[name=message]', 'Hello from the test.');
  await p.check('input[name=consent]', { force: true });
  await p.click('#rhx-form .cf-btn'); await p.waitForTimeout(1500);
  console.log('contact status', await p.$eval('#rhx-form .cf-st', e => e.className + ' | ' + e.textContent));
  await p.locator('#rhx-form').screenshot({ path: `${OUT}/contact-form-sent.jpg`, quality: 70, type: 'jpeg' });
  await p.close();
  // existing page form via footer
  p = await open('/services/clinical-quality-improvement/', 1440, 900);
  await p.waitForTimeout(3200);
  await p.fill('#rhx-form input[name=name]', 'Page Form'); await p.fill('#rhx-form input[name=organization]', 'Org');
  await p.fill('#rhx-form input[name=email]', 'page@example.com');
  await p.click('#rhx-form .cf-btn'); await p.waitForTimeout(1500);
  console.log('cqi status', await p.$eval('#rhx-form .cf-st', e => e.className + ' | ' + e.textContent));
  await p.close();
  // too fast submit -> silently "ok" but no mail
  console.log('errors', errs);
  await b.close();
})();
