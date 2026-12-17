# Build the 8 industry page snippets (+ local preview HTML). Run from the work dir (tools/, src/cqi-v4.html, np/).
import re, sys, subprocess, pathlib
sys.path.insert(0, 'tools'); sys.path.insert(0, 'np')
from snipgen import build, lazy_imgs
from guard import guard
import content
from newpages import EXTRA_SYM, COMMON_CSS, IND_CSS
from ind8 import IND, IY_CSS, body, url, UP
ES = 'tools/node_modules/.bin/esbuild'
BASE = open('src/cqi-v4.html', encoding='utf-8').read()
PHC = open('np/phc.css', encoding='utf-8').read()
KEYS = ['hospitals', 'clinics', 'laboratories', 'investors', 'government', 'medical_tourism', 'aesthetic', 'employers']


def mini(text, ext, name):
    p = pathlib.Path(f'b/{name}.{ext}'); p.write_text(text, encoding='utf-8')
    subprocess.run([ES, str(p), '--minify', f'--outfile=b/{name}.min.{ext}', '--log-level=warning'], check=True)
    return pathlib.Path(f'b/{name}.min.{ext}').read_text().strip()


def assemble(bd, css, note, cta):
    h = BASE
    a = h.index('    <!-- PAGE HERO -->'); b = h.index('    <!-- CTA + FORM')
    h = h[:a] + bd.lstrip('\n') + '\n' + h[b:]
    h, n = re.subn(r'Start Your <em>Quality Improvement</em> Conversation', cta[0], h); assert n == 1
    h, n = re.subn(r'discuss your clinical quality goals', 'discuss your ' + cta[1], h); assert n == 1
    h = h.replace('<option selected>Clinical Quality Improvement</option>', '<option>Clinical Quality Improvement</option>')
    h = h.replace('<option value="" disabled>Select a service area</option>', '<option value="" disabled selected>Select a service area</option>')
    syms = ''.join(s for s in re.findall(r'<symbol id="[^"]+".*?</symbol>', EXTRA_SYM, re.S) if re.search(r'id="[^"]+"', s).group(0) not in h)
    h = h.replace('</defs></svg>', syms + '\n</defs></svg>', 1)
    h = h.replace('</style>', css + '\n</style>', 1)
    assert '{{IMG' not in h
    return note + '\n' + h[h.index('<link rel="preconnect"'):]


for d_ in ('out/snippets', 'out/pages/industries', 'out/local/industries'):
    pathlib.Path(d_).mkdir(parents=True, exist_ok=True)
css = PHC + COMMON_CSS + IND_CSS + IY_CSS
for i, (ind, key) in enumerate(zip(IND, KEYS)):
    name = re.sub('&amp;', '&', ind['name'])
    note = (f'<!-- Radiant Healthcare: {name} industry page (5 Dec 2026). URL {url(ind)} (child of /industries/). Built on the service-page template.\n'
            '     No header/footer (global shortcodes). Copy is PLACEHOLDER until the client sends details. Stock photos only (3, not used on other industry pages). -->')
    h = assemble(body(i), css, note, ind['cta'])
    out, tag, fn = f'radiant-industry-{key.replace("_", "-")}', f'radiant_industry_{key}', f'radiant_ind_{key}'
    pathlib.Path(f'out/pages/industries/{ind["slug"]}.html').write_text(h, encoding='utf-8')
    c = mini(re.search(r'<style>(.*?)</style>', h, re.S).group(1), 'css', out)
    js = mini('\n;\n'.join(re.findall(r'<script>(.*?)</script>', h, re.S)), 'js', out)
    markup = h[h.index('</style>') + 8:h.index('<script>')].strip('\n')
    markup, n = lazy_imgs(markup, 2, hero_index=1)
    f = f'out/snippets/{out}.php'
    build(markup, c, js, f, tag, fn, f'{name} industry page (URL {url(ind)})',
          f'Then put [{tag}] in an Elementor "Shortcode" widget on the page {url(ind)} (parent page: Industries). Header and footer come from [radiant_header] / [radiant_footer].')
    s, g = guard(open(f, encoding='utf-8').read()); open(f, 'w', encoding='utf-8').write(s)
    print(out, len(s) // 1024, 'KB', n, 'imgs', g, 'guarded')
    loc = re.sub(re.escape(UP) + r'2026/1[12]/', '/img/', h)
    pathlib.Path(f'out/local/industries/{ind["slug"]}.html').write_text(loc, encoding='utf-8')
