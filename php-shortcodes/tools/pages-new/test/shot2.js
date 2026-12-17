const { chromium } = require('/opt/node22/lib/node_modules/playwright');
const B = 'http://localhost:8765', OUT = process.argv[2], WHICH = (process.argv[3] || '').split(',').filter(Boolean);
const SL = ['hospitals-healthcare-systems-industry','clinics-surgical-centers-industry','medical-laboratories-industry','healthcare-investors-developers-industry','government-public-health-industry','international-medical-tourism-providers-industry','aesthetic-medicine-plastic-surgery-industry','employers-corporate-health-industry'];
(async () => {
  const b = await chromium.launch(); const ctx = await b.newContext();
  await ctx.route(/fonts\.(googleapis|gstatic)/, r => r.abort());
  const errs = [];
  async function open(path, w, h) { const p = await ctx.newPage(); await p.setViewportSize({ width: w, height: h });
    p.on('pageerror', e => errs.push(path + ' ' + e.message));
    p.on('console', m => { if (m.type() === 'error' && !/ERR_FAILED|404/.test(m.text())) errs.push(path + ' console ' + m.text()); });
    await p.goto(B + path, { waitUntil: 'networkidle' }); return p; }
  async function shoot(p, name) {
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 40)); } window.scrollTo(0, 0); });
    await p.addStyleTag({ content: '#rhx-gh .mm{display:none!important}' });
    await p.waitForTimeout(900);
    await p.screenshot({ path: `${OUT}/${name}.jpg`, fullPage: true, quality: 70, type: 'jpeg' }); }
  const pages = WHICH.length ? WHICH : SL;
  for (const s of pages) for (const [w, h, t] of [[1440, 900, 'desktop'], [390, 844, 'mobile']]) {
    const path = s === 'home' ? '/' : s === 'industries' ? '/industries/' : `/industries/${s}/`;
    const p = await open(path, w, h); await shoot(p, `${s}-${t}`);
    if (t === 'mobile') console.log(s, 'overflow', await p.evaluate(() => document.documentElement.scrollWidth));
    await p.close(); }
  console.log('errors', errs); await b.close(); })();
