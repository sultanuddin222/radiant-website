import re, sys, subprocess, pathlib
sys.path.insert(0, 'tools')
from snipgen import build, lazy_imgs
ES = 'tools/node_modules/.bin/esbuild'
def mini(text, ext, name):
    p = pathlib.Path(f'b/{name}.{ext}'); p.write_text(text, encoding='utf-8')
    subprocess.run([ES, str(p), '--minify', f'--outfile=b/{name}.min.{ext}', '--log-level=warning'], check=True)
    return pathlib.Path(f'b/{name}.min.{ext}').read_text().strip()
G = [('header', 'radiant_header', 'rhx_header', 'Global header', 1,
      'Put [radiant_header] at the top of every page: best in an Elementor Pro Theme Builder "Header" template (Display on: Entire Site), with a Shortcode widget.'),
     ('footer', 'radiant_footer', 'rhx_footer', 'Global footer', 0,
      'Put [radiant_footer] at the bottom of every page: best in an Elementor Pro Theme Builder "Footer" template (Display on: Entire Site), with a Shortcode widget.')]
for name, tag, fn, title, eager, usage in G:
    css = mini(open(f'g/{name}.css').read(), 'css', f'radiant-{name}')
    js = mini(open(f'g/{name}.js').read(), 'js', f'radiant-{name}')
    markup, n = lazy_imgs(open(f'g/{name}.html').read(), eager, hero_index=99)
    extra = open(f'g/{name}_extra.php').read()
    sz = build(markup, css, js, f'out/snippets/radiant-{name}.php', tag, fn, title, usage, always=True, reveal=False, extra_php=extra)
    print(name, sz // 1024, 'KB')
