"""Link the homepage "Who We Work With" industry panels to the industry pages (5 Dec 2026).
Usage: python3 home_ind_patch.py radiant-home.php [radiant-homepage-interactive-v10.html]  (edits in place; safe to re-run)."""
import re, sys
URLS = ['/industries/hospitals-healthcare-systems-industry/', '/industries/clinics-surgical-centers-industry/',
        '/industries/medical-laboratories-industry/', '/industries/healthcare-investors-developers-industry/']
MORE = ('\n            <div class="ex-all" data-r="up"><a class="btn ol" href="/industries/">View All 8 Industries '
        '<svg class="ico"><use href="#rx-arrow"/></svg></a></div>')
CSS = '.rhx .ex-all{display:flex;justify-content:center;margin-top:36px}'
CSS_PRETTY = '\n    .rhx .ex-all {\n        display: flex;\n        justify-content: center;\n        margin-top: 36px\n    }\n'
for f in sys.argv[1:]:
    s = open(f, encoding='utf-8').read()
    i = s.index('id="rhx-serve"'); j = s.index('</section>', i)
    sec = s[i:j]
    k = [0]
    def rep(m):
        u = URLS[k[0]]; k[0] += 1
        return m.group(1) + u + '"'
    sec = re.sub(r'(<a class="ex-p[^"]*" href=")[^"]*"', rep, sec)
    assert k[0] == 4, k
    sec = sec.replace('Healthcare Investors &amp; Institutions', 'Healthcare Investors &amp; Developers')
    if 'class="ex-all"' not in sec:
        e = sec.rindex('</a>') + 4
        e = sec.index('</div>', e) + 6  # end of .ex
        sec = sec[:e] + MORE + sec[e:]
    s = s[:i] + sec + s[j:]
    if f.endswith('.php'):
        if CSS not in s:
            s = s.replace('.rhx .ex-p.on{flex:2.2}', '.rhx .ex-p.on{flex:2.2}' + CSS, 1); assert CSS in s
        # phones: every panel is already open-sized, so a tap goes straight to the page
        old = 't.classList.contains("on")?t.getAttribute("href")==="#"&&n.preventDefault():(n.preventDefault(),e())'
        new = 't.classList.contains("on")||window.innerWidth<=960?t.getAttribute("href")==="#"&&n.preventDefault():(n.preventDefault(),e())'
        if new not in s:
            assert s.count(old) == 1; s = s.replace(old, new)
    else:
        if '.rhx .ex-all {' not in s:
            s = s.replace('    .rhx .ex-p.on {', CSS_PRETTY.lstrip('\n') + '\n    .rhx .ex-p.on {', 1); assert '.rhx .ex-all {' in s
        old = "                if (!p.classList.contains('on')) {\n                    e.preventDefault();"
        new = "                if (!p.classList.contains('on') && window.innerWidth > 960) {\n                    e.preventDefault();"
        if new not in s:
            assert s.count(old) == 1; s = s.replace(old, new)
    open(f, 'w', encoding='utf-8').write(s)
    print('patched', f)
