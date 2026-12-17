import re, sys
sys.path.insert(0, 'tools')
from cssrules import parse
src = open('src/cqi-v2.html', encoding='utf-8').read()
css = re.search(r'<style>(.*?)</style>', src, re.S).group(1)
R = parse(css)

HF = re.compile(r'\.(hx|ft|ft-[\w-]+|util|u-r|bar|nav|mm|mi|dd|ddb|burger|prog|logo|top|hcta)\b|#rhx-hd|#rhx-nav')
BASE_SKIP = re.compile(r'\.(sec|eye|h2|h3|lead|lnk|on-dk)\b|\.js\b|\.btn\.(gh|ol)')
first_hdr = next(i for i, (c, s, b) in enumerate(R) if s == '.rhx .hx')

def pick(sel_ok):
    out = []
    for i, (c, s, b) in enumerate(R):
        if s.startswith('@'): continue
        parts = [p.strip() for p in s.split(',')]
        base = i < first_hdr and not c and not BASE_SKIP.search(s)
        if base or (HF.search(s) and sel_ok(s)):
            out.append((c, s, b))
    return out

HEADER_ONLY = re.compile(r'\.(ft|ft-[\w-]+|top)\b')
FOOTER_ONLY = re.compile(r'\.(hx|util|u-r|bar|nav|mm|mi|dd|ddb|burger|prog|logo|hcta)\b|#rhx-hd|#rhx-nav')

def ser(rules):
    out = []; cur = None; buf = []
    def flush():
        if not buf: return
        body = '\n'.join(buf)
        out.append(body if not cur else '\n'.join('@media' + m[6:] + '{' if False else m + '{' for m in cur) + '\n' + body + '\n' + '}' * len(cur))
    for c, s, b in rules:
        if c != cur:
            flush(); buf = []; cur = c
        buf.append(f'{s}{{{b}}}')
    flush()
    return '\n'.join(out) + '\n'

hdr_rules = pick(lambda s: not HEADER_ONLY.search(s.replace('.rhx .hx', '')) or '.hx' in s)
ftr_rules = pick(lambda s: not FOOTER_ONLY.search(s))
# drop footer rules from header set and vice-versa where clean split possible
hdr_rules = [r for r in hdr_rules if not (re.search(r'\.(ft|ft-[\w-]+)\b|button\.top', r[1]) and '.hx' not in r[1])]

def scope(rules, sid):
    return [(c, re.sub(r'(^|,\s*)\.rhx\b', lambda m: m.group(1) + sid, s), b) for c, s, b in rules]
hdr_css = ser(scope(hdr_rules, '#rhx-gh')) + """
/* global header: fixed + spacer so it stays on top wherever the shortcode is placed */
#rhx-gh{background:transparent}
#rhx-gh .hx{position:fixed;top:var(--wp-admin--admin-bar--height,0px);left:0;right:0;max-width:1600px;margin:0 auto;z-index:999}
#rhx-gh .rhx-sp{height:126px}
@media (max-width:960px){#rhx-gh .rhx-sp{height:114px}#rhx-gh .dd.op .mm{max-height:820px}}
@media (max-width:600px){#rhx-gh .rhx-sp{height:74px}}
"""
ftr_css = ser(scope(ftr_rules, '#rhx-gf')) + """
#rhx-gf{background:transparent}
#rhx-gf .ft-sv a[aria-current=page]{color:var(--tlt)}
"""
open('g/header.css', 'w').write(hdr_css); open('g/footer.css', 'w').write(ftr_css)
print('header rules', len(hdr_rules), 'footer rules', len(ftr_rules))

def sym(name):
    m = re.search(r'<symbol id="rx-%s".*?</symbol>' % name, src); assert m, name
    return m.group(0).replace('id="rx-', 'id="rhg-')

U = 'https://dev2.radconsultgrp.com/wp-content/uploads/'
header = f'''<div class="rhx rhx-gh" id="rhx-gh" data-home="{{{{RHX_HOME}}}}">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>{''.join(sym(n) for n in ['down','shield','chart','micro','heart','build','globe','users','spark','screen','brief'])}</defs></svg>
    <header class="hx" id="rhx-hd">
        <div class="util">
            <div class="wrap"><span><b>International Healthcare Consulting</b> · Florida, United States</span>
                <div class="u-r"><span>{{{{RHX_EMAIL}}}}</span><span>{{{{RHX_PHONE}}}}</span><a href="{{{{RHX_CTA_URL}}}}">{{{{RHX_CTA_LABEL}}}} →</a></div>
            </div>
        </div>
        <div class="bar">
            <div class="wrap">
                <a class="logo" href="{{{{RHX_HOME}}}}"><img src="{U}2026/11/Radiant-Healthcare-Logo.png" alt="Radiant Healthcare Consultancy Group"></a>
                <button type="button" class="burger" aria-label="Open menu" aria-expanded="false" aria-controls="rhx-nav"><span></span><span></span><span></span></button>
                <nav class="nav" id="rhx-nav">
                    {{{{RHX_NAV_BEFORE}}}}
                    <div class="dd"><button type="button" class="ddb" aria-expanded="false">Services <svg class="ico"><use href="#rhg-down"/></svg></button>
                        <div class="mm">
{{{{RHX_SERVICES}}}}
                        </div>
                    </div>
                    {{{{RHX_NAV_AFTER}}}}
                    <a class="btn hcta" href="{{{{RHX_CTA_URL}}}}">{{{{RHX_CTA_LABEL}}}}</a>
                </nav>
            </div>
        </div>
        <div class="prog" aria-hidden="true"></div>
    </header>
    <div class="rhx-sp" aria-hidden="true"></div>
</div>'''
footer = f'''<div class="rhx rhx-gf" id="rhx-gf" data-home="{{{{RHX_HOME}}}}">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>{sym('up')}</defs></svg>
    <footer class="ft" id="rhx-contact">
        <div class="wrap">
            <div class="ft-g">
                <div><span class="ft-logo"><img src="{U}2026/11/Radiant-Healthcare-Logo.png" alt="Radiant Healthcare Consultancy Group"></span>
                    <p>{{{{RHX_ABOUT}}}}</p>
                </div>
                <div><b class="t">Quick Links</b>{{{{RHX_QUICK}}}}</div>
                <div class="ft-sv"><b class="t">Services</b>{{{{RHX_SERVICES}}}}</div>
                <div><b class="t">Contact</b>{{{{RHX_CONTACT}}}}</div>
            </div>
            <div class="ft-b"><span>{{{{RHX_COPY}}}}</span>
                <button type="button" class="top" aria-label="Back to top"><svg class="rg" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/></svg><svg class="ico"><use href="#rhg-up"/></svg></button></div>
        </div>
    </footer>
</div>'''
open('g/header.html', 'w').write(header); open('g/footer.html', 'w').write(footer)
