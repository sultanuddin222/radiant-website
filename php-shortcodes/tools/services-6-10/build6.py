import re, sys, subprocess, pathlib
sys.path.insert(0, 'tools'); sys.path.insert(0, '.')
from snipgen import build, lazy_imgs
from pages6 import PAGES, build_page
from imgs6 import IMGS
ES = 'node_modules/.bin/esbuild'
UP = 'https://dev2.radconsultgrp.com/wp-content/uploads/2026/12/'
def mini(text, ext, name):
    p = pathlib.Path(f'b/{name}.{ext}'); p.parent.mkdir(exist_ok=True); p.write_text(text, encoding='utf-8')
    subprocess.run([ES, str(p), '--minify', f'--outfile=b/{name}.min.{ext}', '--log-level=warning'], check=True)
    return pathlib.Path(f'b/{name}.min.{ext}').read_text().strip()
META = {'mt': ('radiant-medical-tourism', 'radiant_service_medical_tourism', 'rhx_mt', 'Medical Tourism & International Healthcare service page', 'service-medical-tourism-international-healthcare.html'),
        'hcb': ('radiant-capacity-building', 'radiant_service_capacity_building', 'rhx_hcb', 'Healthcare Capacity Building service page', 'service-healthcare-capacity-building.html'),
        'aes': ('radiant-aesthetic', 'radiant_service_aesthetic', 'rhx_aes', 'Aesthetic Medicine & Plastic Surgery service page', 'service-aesthetic-medicine-plastic-surgery.html'),
        'web': ('radiant-webinars', 'radiant_service_webinars', 'rhx_web', 'Webinars & Seminars service page', 'service-webinars-seminars.html'),
        'occ': ('radiant-occupational-health', 'radiant_service_occupational_health', 'rhx_occ', 'Occupational Medicine & Employee Health service page', 'service-occupational-medicine-employee-health.html')}
LOCAL = len(sys.argv) > 1 and sys.argv[1] == 'local'
for p in PAGES:
    out, tag, fn, title, html = META[p['slug']]
    A = IMGS[p['slug']]
    p['hero']['alt1'], p['hero']['alt2'], p['ov']['alt'] = A['hero1'][1], A['hero2'][1], A['ov'][1]
    for i, t in enumerate(p['scope']['tabs']): t['alt'] = A['x%d' % i][1]
    m = {k: UP + v[0] for k, v in A.items()}
    note = (f'<!-- Radiant Healthcare: Service page "{title.replace(" service page","")}" (v1, 4 Dec 2026). Built from the Clinical Quality Improvement page.\n'
            '     No header/footer: they come from the global [radiant_header] / [radiant_footer] shortcodes.\n'
            '     Images (WordPress Media Library, uploads/2026/12/, original file names):\n' +
            ''.join(f'       {v[0]}  ({k})\n' for k, v in sorted(A.items())) + '-->')
    h, keys = build_page(p, m, note)
    assert sorted(keys) == sorted(A), (p['slug'], set(A) ^ set(keys))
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
