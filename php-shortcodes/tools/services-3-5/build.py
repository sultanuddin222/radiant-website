import re, sys, json, subprocess, pathlib
sys.path.insert(0, 'tools'); sys.path.insert(0, '.')
from snipgen import build, lazy_imgs
from pages import PAGES, build_page
ES = 'node_modules/.bin/esbuild'
UP = 'https://dev2.radconsultgrp.com/wp-content/uploads/2026/12/'
def mini(text, ext, name):
    p = pathlib.Path(f'b/{name}.{ext}'); p.write_text(text, encoding='utf-8')
    subprocess.run([ES, str(p), '--minify', f'--outfile=b/{name}.min.{ext}', '--log-level=warning'], check=True)
    return pathlib.Path(f'b/{name}.min.{ext}').read_text().strip()
META = {'epi': ('radiant-epidemiology', 'radiant_service_epidemiology', 'rhx_epi', 'Healthcare Epidemiology & Infection Prevention service page', 'service-epidemiology-infection-prevention.html'),
        'psg': ('radiant-patient-safety', 'radiant_service_patient_safety', 'rhx_psg', 'Patient Safety & Clinical Governance service page', 'service-patient-safety-clinical-governance.html'),
        'hco': ('radiant-commissioning', 'radiant_service_commissioning', 'rhx_hco', 'Hospital Commissioning & Operations service page', 'service-hospital-commissioning-operations.html')}
from imgs import IMGS
maps = {k: {s: f for s, (f, a) in v.items()} for k, v in IMGS.items()}
LOCAL = len(sys.argv) > 1 and sys.argv[1] == 'local'
for p in PAGES:
    out, tag, fn, title, html = META[p['slug']]
    A = IMGS[p['slug']]
    p['hero']['alt1'], p['hero']['alt2'], p['ov']['alt'] = A['hero1'][1], A['hero2'][1], A['ov'][1]
    for i, t in enumerate(p['scope']['tabs']): t['alt'] = A['x%d' % i][1]
    m = {k: UP + v for k, v in maps[p['slug']].items()}
    note = (f'<!-- Radiant Healthcare: Service page "{title.replace(" service page","")}" (v1, 3 Dec 2026). Built from the Clinical Quality Improvement page.\n'
            '     No header/footer: they come from the global [radiant_header] / [radiant_footer] shortcodes.\n'
            '     Images (WordPress Media Library, uploads/2026/12/, original file names):\n' +
            ''.join(f'       {v}  ({k})\n' for k, v in sorted(maps[p['slug']].items())) + '-->')
    h, keys = build_page(p, m, note)
    pathlib.Path('out/services').mkdir(parents=True, exist_ok=True)
    pathlib.Path('out/services/' + html).write_text(h, encoding='utf-8')
    if LOCAL:
        pathlib.Path('out/local').mkdir(parents=True, exist_ok=True)
        pathlib.Path('out/local/' + p['slug'] + '.html').write_text(h.replace(UP, 'img/'), encoding='utf-8')
    css = mini(re.search(r'<style>(.*?)</style>', h, re.S).group(1), 'css', out)
    js = mini('\n;\n'.join(re.findall(r'<script>(.*?)</script>', h, re.S)), 'js', out)
    markup = h[h.index('</style>') + 8:h.index('<script>')].strip('\n')
    markup, n = lazy_imgs(markup, 2, hero_index=1)
    pathlib.Path('out/snippets').mkdir(parents=True, exist_ok=True)
    sz = build(markup, css, js, f'out/snippets/{out}.php', tag, fn, title,
               f'Then put [{tag}] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].')
    print(out, sz // 1024, 'KB', n, 'imgs')

# ---------------- About Us + homepage
from about import build_about
PHC = open('phc.css', encoding='utf-8').read()
def snip(h, out, tag, fn, title, eager):
    css = mini(re.search(r'<style>(.*?)</style>', h, re.S).group(1), 'css', out)
    js = mini('\n;\n'.join(re.findall(r'<script>(.*?)</script>', h, re.S)), 'js', out)
    markup = h[h.index('</style>') + 8:h.index('<script>')].strip('\n')
    markup, n = lazy_imgs(markup, eager, hero_index=1)
    sz = build(markup, css, js, f'out/snippets/{out}.php', tag, fn, title,
               f'Then put [{tag}] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].')
    print(out, sz // 1024, 'KB', n, 'imgs')
from pages import BASE
ab = build_about(BASE, PHC)
pathlib.Path('out/pages').mkdir(parents=True, exist_ok=True)
pathlib.Path('out/pages/about-us.html').write_text(ab, encoding='utf-8')
snip(ab, 'radiant-about', 'radiant_about', 'rhx_about', 'About Us page', 2)
home = open('/mnt/project-files/elementor-alt/radiant-homepage-interactive-v10.html', encoding='utf-8').read()
snip(home, 'radiant-home', 'radiant_home', 'rhx_home', 'Homepage', 3)
if LOCAL:
    pathlib.Path('out/local/about.html').write_text(ab.replace(UP, 'img/'), encoding='utf-8')
    pathlib.Path('out/local/home.html').write_text(home.replace(UP, 'img/').replace('https://dev2.radconsultgrp.com/wp-content/uploads/2026/11/', 'img11/'), encoding='utf-8')
