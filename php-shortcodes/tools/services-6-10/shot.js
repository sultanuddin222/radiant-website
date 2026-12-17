const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch();
  const dir = process.argv[2], out = process.argv[3];
  for (const s of ['mt','hcb','aes','web','occ']) {
    for (const [w, h, tag] of [[1440, 900, 'd'], [390, 844, 'm']]) {
      const p = await b.newPage({ viewport: { width: w, height: h } });
      const errs = []; p.on('pageerror', e => errs.push(e.message)); p.on('requestfailed', r => errs.push('FAIL ' + r.url()));
      await p.goto('file://' + dir + '/' + s + '.html');
      await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 500) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); } window.scrollTo(0, 0); });
      await p.waitForTimeout(800);
      await p.screenshot({ path: `${out}/${s}-${tag}.jpg`, fullPage: true, quality: 60, type: 'jpeg' });
      if (errs.length) console.log(s, tag, errs.slice(0, 5));
      await p.close();
    }
  }
  await b.close();
})();
