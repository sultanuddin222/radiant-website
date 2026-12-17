import re, sys, pathlib
D = pathlib.Path(sys.argv[1])

def add_css(src, css):
    i = src.index('\nRHX_CSS;')
    return src[:i] + css + src[i:]

# ---------- HOMEPAGE ----------
p = D / 'radiant-home.php'; s = p.read_text()
a = s.index('    <!-- ABOUT -->'); b = s.index('    <!-- SERVICES EXPLORER -->')
s = s[:a] + s[b:]   # remove old About block (moved up, rewritten)
NEW = '''    <!-- ABOUT US INTRO (first section after the hero) -->
    <section class="sec ai" id="rhx-about">
        <div class="wrap ai-g">
            <figure class="ai-ph" data-r="zoom">
                <img src="{{RHX_UPLOADS}}2026/12/8b.png" alt="Dr. Ashraf Khan with a hospital clinical team" decoding="async">
                <figcaption class="ai-bdg"><svg class="ico"><use href="#rx-clock"/></svg><span><b>25+ years</b>Healthcare leadership experience</span></figcaption>
            </figure>
            <div class="ai-tx">
                <span class="eye" data-r="up">About Us</span>
                <h2 class="h2" data-r="up" style="--d:.08s">Your Strategic Partner in <em>Healthcare Excellence</em></h2>
                <p class="ai-p" data-r="up" style="--d:.16s"><b>Radiant Healthcare Consultancy Group</b> is a USA-based healthcare consultancy serving the United States, the GCC and Southeast Asia. We help hospitals, health systems, clinics and laboratories achieve accreditation readiness, improve clinical quality and patient safety, prevent infections, commission new facilities and build capable teams. Healthcare leaders choose us as their partner because we are physician-led, bring international standards with practical, hands-on implementation, and stay until improvements are measurable and sustainable.</p>
                <ul class="ai-why" data-r="up" style="--d:.24s">
                    <li><svg class="ico"><use href="#rx-check"/></svg>Physician-led expertise</li>
                    <li><svg class="ico"><use href="#rx-check"/></svg>International standards</li>
                    <li><svg class="ico"><use href="#rx-check"/></svg>Measurable, lasting results</li>
                </ul>
                <div class="ai-btns" data-r="up" style="--d:.3s"><a class="btn" href="/about-us/">Learn More About Us <svg class="ico"><use href="#rx-arrow"/></svg></a><a class="btn ol" href="#rhx-services">Explore Our Services</a></div>
            </div>
        </div>
    </section>

'''
k = s.index('    <!-- SERVICE AREAS MARQUEE -->')
s = s[:k] + NEW + s[k:]
CSS = ('.rhx .ai{padding:clamp(64px,8vw,112px) 0 clamp(56px,7vw,96px)}'
'.rhx .ai-g{display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,1fr);gap:clamp(36px,5.5vw,84px);align-items:center}'
'.rhx .ai-ph{position:relative;margin:0;border-radius:28px;overflow:visible}'
'.rhx .ai-ph img{width:100%;height:auto;aspect-ratio:1445/1089;object-fit:cover;border-radius:28px;box-shadow:0 40px 80px -40px #0b1d3380}'
'.rhx .ai-bdg{position:absolute;right:-18px;bottom:-22px;display:flex;align-items:center;gap:12px;background:var(--nv);color:#c3d0dc;border-radius:18px;padding:14px 20px 14px 16px;font-size:13px;line-height:1.4;box-shadow:0 20px 40px -18px #00000080}'
'.rhx .ai-bdg b{display:block;color:#fff;font-size:17px}'
'.rhx .ai-bdg .ico{color:var(--tlt);width:26px;height:26px}'
'.rhx .ai-p{font-size:clamp(16.5px,1.35vw,18.5px);line-height:1.75;color:var(--tx);margin:0 0 26px}'
'.rhx .ai-p b{color:var(--nv)}'
'.rhx .ai-why{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 32px}'
'.rhx .ai-why li{display:inline-flex;align-items:center;gap:8px;background:#eaf3f4;color:var(--nv);border-radius:999px;padding:9px 16px;font-size:14px;font-weight:700}'
'.rhx .ai-why .ico{width:16px;height:16px;color:var(--tl);stroke-width:2.6}'
'.rhx .ai-btns{display:flex;flex-wrap:wrap;gap:14px}'
'.rhx .btn.ol{background:transparent;color:var(--nv);box-shadow:inset 0 0 0 1.5px var(--nv)}'
'.rhx .btn.ol:hover{color:#fff}'
'@media (max-width:960px){.rhx .ai-g{grid-template-columns:1fr}.rhx .ai-ph{max-width:680px}.rhx .ai-bdg{right:12px;bottom:-20px}}'
'@media (max-width:600px){.rhx .ai-ph img{border-radius:20px}.rhx .ai-bdg{padding:11px 14px;font-size:12px}.rhx .ai-bdg b{font-size:15px}.rhx .ai-btns .btn{flex:1 1 100%;justify-content:center}}')
s = add_css(s, CSS)
p.write_text(s)

# ---------- ABOUT US PAGE ----------
p = D / 'radiant-about.php'; s = p.read_text()
old = re.search(r'                <div class="sp-media ab-hm">.*?\n                </div>\n', s, re.S).group(0)
new = '''                <div class="sp-media ab-hm">
                    <figure class="ab-hp" data-r="zoom"><img src="{{RHX_UPLOADS}}2026/12/11a.png" alt="Dr. Ashraf Khan with a multidisciplinary infection prevention and clinical team" width="1602" height="982" fetchpriority="high"></figure>
                    <div class="sp-fc" data-r="right" style="--d:.45s"><span class="fi"><svg class="ico"><use href="#rx-globe"/></svg></span><span><b>US &amp; international</b>Working with clinical teams where care happens</span></div>
                </div>
'''
s = s.replace(old, new)
# photo strip under "Who We Are"
gal = '''            <div class="ab-gal">
                <figure data-r="up"><img src="{{RHX_UPLOADS}}2026/12/3b.png" alt="Physicians in a quality and governance working session" width="1448" height="1086" loading="lazy" decoding="async"></figure>
                <figure data-r="up" style="--d:.1s"><img src="{{RHX_UPLOADS}}2026/12/6a.png" alt="Healthcare executives in a strategy meeting" width="1452" height="1083" loading="lazy" decoding="async"></figure>
                <figure data-r="up" style="--d:.2s"><img src="{{RHX_UPLOADS}}2026/12/2b.png" alt="Dr. Ashraf Khan leading a discussion with clinical staff" width="1484" height="1060" loading="lazy" decoding="async"></figure>
            </div>
'''
anchor = '    <!-- WHAT SETS US APART -->'
i = s.index(anchor); j = s.rindex('        </div>\n    </section>', 0, i)
s = s[:j] + gal + s[j:]
CSS = (
'.rhx .ab-hm{padding:0 0 50px}'
'.rhx .ab-hp{margin:0;border-radius:26px;overflow:hidden;box-shadow:0 40px 80px -40px #000000b3}'
'.rhx .ab-hp img{width:100%;height:auto;aspect-ratio:1602/982;object-fit:cover}'
'.rhx .ab-hm .sp-fc{top:auto;bottom:0;right:auto;left:-22px}'
'.rhx .ab-gal{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(14px,2vw,24px);margin-top:clamp(36px,4vw,56px)}'
'.rhx .ab-gal figure{margin:0;border-radius:20px;overflow:hidden;aspect-ratio:3/2;box-shadow:0 26px 50px -30px #0b1d3366}'
'.rhx .ab-gal img{width:100%;height:100%;object-fit:cover;transition:transform .8s cubic-bezier(.2,.7,.2,1)}'
'.rhx .ab-gal figure:hover img{transform:scale(1.04)}'
'@media (max-width:960px){.rhx .ab-hm{max-width:none;padding-bottom:30px}.rhx .ab-hm .sp-fc{display:flex;left:12px}}'
'@media (max-width:600px){.rhx .ab-gal{grid-template-columns:1fr 1fr}.rhx .ab-gal figure:first-child{grid-column:1/-1}.rhx .ab-hm{padding-bottom:0}.rhx .ab-hm .sp-fc{display:none}.rhx .ab-hp{border-radius:20px}}')
s = add_css(s, CSS)
p.write_text(s)
print('ok')
