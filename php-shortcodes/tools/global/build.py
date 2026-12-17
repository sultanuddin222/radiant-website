import re, sys, subprocess, pathlib
sys.path.insert(0, 'tools')
from snipgen import build, lazy_imgs
ES = 'tools/node_modules/.bin/esbuild'
def mini(text, ext, name):
    p = pathlib.Path(f'b/{name}.{ext}'); p.write_text(text, encoding='utf-8')
    subprocess.run([ES, str(p), '--minify', f'--outfile=b/{name}.min.{ext}', '--log-level=warning'], check=True)
    return pathlib.Path(f'b/{name}.min.{ext}').read_text().strip()

PAGE_USAGE = 'Then put [{tag}] in an Elementor "Shortcode" widget. Header and footer come from [radiant_header] / [radiant_footer].'
pages = [('src/home-v9.html', 'radiant-home', 'radiant_home', 'rhx_home', 'Homepage', 3),
         ('src/jci-v3.html', 'radiant-jci', 'radiant_service_jci', 'rhx_jci', 'JCI Accreditation & Readiness service page', 2),
         ('src/cqi-v4.html', 'radiant-cqi', 'radiant_service_cqi', 'rhx_cqi', 'Clinical Quality Improvement service page', 2)]
for src, out, tag, fn, title, eager in pages:
    h = open(src, encoding='utf-8').read()
    css = mini(re.search(r'<style>(.*?)</style>', h, re.S).group(1), 'css', out)
    js = mini('\n;\n'.join(re.findall(r'<script>(.*?)</script>', h, re.S)), 'js', out)
    markup = h[h.index('</style>') + 8:h.index('<script>')].strip('\n')
    markup, n = lazy_imgs(markup, eager, hero_index=1)
    sz = build(markup, css, js, f'b/{out}.php', tag, fn, title, PAGE_USAGE.format(tag=tag))
    print(out, sz // 1024, 'KB', n, 'imgs')

G = [('header', 'radiant_header', 'rhx_header', 'Global header', 1,
      'Put [radiant_header] at the top of every page: best in an Elementor Pro Theme Builder "Header" template (Display on: Entire Site), with a Shortcode widget.'),
     ('footer', 'radiant_footer', 'rhx_footer', 'Global footer', 0,
      'Put [radiant_footer] at the bottom of every page: best in an Elementor Pro Theme Builder "Footer" template (Display on: Entire Site), with a Shortcode widget.')]
for name, tag, fn, title, eager, usage in G:
    css = mini(open(f'g/{name}.css').read(), 'css', f'radiant-{name}')
    js = mini(open(f'g/{name}.js').read(), 'js', f'radiant-{name}')
    markup, n = lazy_imgs(open(f'g/{name}.html').read(), eager, hero_index=99)
    extra = open(f'g/{name}_extra.php').read()
    sz = build(markup, css, js, f'b/radiant-{name}.php', tag, fn, title, usage, always=True, reveal=False, extra_php=extra)
    print(name, sz // 1024, 'KB')
