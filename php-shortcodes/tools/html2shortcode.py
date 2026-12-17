#!/usr/bin/env python3
"""Split a single-file Radiant page (the HTML pasted into an Elementor HTML widget)
into a plugin template (markup) + CSS + JS asset files.

usage: html2shortcode.py <page.html> <plugin_dir> <template_name> <asset_name> [--eager N]

- markup  -> <plugin_dir>/templates/<template_name>.php
- css     -> <plugin_dir>/assets/css/<asset_name>.css
- js      -> <plugin_dir>/assets/js/<asset_name>.js   (all <script> blocks joined, in order)
Image URLs on the old dev uploads folder are rewritten to the current site's uploads folder.
The first N <img> tags (header logo + hero) load eagerly; every later image gets
loading="lazy" decoding="async" unless it already has a loading attribute.
"""
import re, sys, pathlib

OLD_UPLOADS = 'https://dev2.radconsultgrp.com/wp-content/uploads/'

def main():
    args = sys.argv[1:]
    eager = 3
    if '--eager' in args:
        i = args.index('--eager'); eager = int(args[i + 1]); del args[i:i + 2]
    src, plugin, tpl, asset = args
    html = pathlib.Path(src).read_text(encoding='utf-8')

    m = re.match(r'\s*<!--(.*?)-->', html, re.S)
    note = m.group(1).strip() if m else ''

    styles = re.findall(r'<style>(.*?)</style>', html, re.S)
    scripts = re.findall(r'<script>(.*?)</script>', html, re.S)
    assert len(styles) == 1, 'expected one <style> block'
    css = styles[0].strip('\n') + '\n'
    js = '\n;\n'.join(s.strip('\n') for s in scripts) + '\n'

    start = html.index('</style>') + len('</style>')
    end = html.index('<script>')
    markup = html[start:end].strip('\n') + '\n'
    rest = re.sub(r'<script>.*?</script>', '', html[end:], flags=re.S)
    assert rest.strip() == '', 'unexpected content after scripts: %r' % rest[:200]
    assert '<?' not in markup and '?>' not in markup

    # image loading
    n = [0]
    def img(mt):
        tag = mt.group(0)
        n[0] += 1
        if 'loading=' in tag:
            return tag
        if n[0] <= eager:
            if n[0] == 2:  # main hero photo: fetch first
                return tag[:-1] + ' fetchpriority="high">'
            return tag
        return tag[:-1] + ' loading="lazy" decoding="async">'
    markup = re.sub(r'<img\b[^>]*>', img, markup)
    markup = markup.replace(OLD_UPLOADS, '<?php echo $rhx_up; ?>')
    assert OLD_UPLOADS not in css and OLD_UPLOADS not in js

    note_php = note.replace('*/', '* /')
    head = ("<?php\n/**\n * Markup for this page. Rendered by the shortcode; CSS and JS load from assets/.\n"
            " * $rhx_up = this site's uploads URL, e.g. https://example.com/wp-content/uploads/\n *\n"
            " * Notes from the HTML version:\n * "
            + note_php.replace('\n', '\n * ') + "\n */\ndefined( 'ABSPATH' ) || exit;\n?>\n")

    p = pathlib.Path(plugin)
    (p / 'templates').mkdir(parents=True, exist_ok=True)
    (p / 'assets/css').mkdir(parents=True, exist_ok=True)
    (p / 'assets/js').mkdir(parents=True, exist_ok=True)
    (p / 'templates' / (tpl + '.php')).write_text(head + markup, encoding='utf-8')
    (p / 'assets/css' / (asset + '.css')).write_text(css, encoding='utf-8')
    (p / 'assets/js' / (asset + '.js')).write_text(js, encoding='utf-8')
    print(f'{tpl}: {len(markup)//1024} KB markup, {len(css)//1024} KB css, {len(js)//1024} KB js, {n[0]} images')

if __name__ == '__main__':
    main()
