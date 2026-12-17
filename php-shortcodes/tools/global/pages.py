import re, sys
src_cqi = open('src/cqi-v2.html', encoding='utf-8').read()
def sym(name):
    return re.search(r'<symbol id="rx-%s".*?</symbol>' % name, src_cqi).group(0)

def common(s, note):
    def rep(a, b, cnt=1):
        nonlocal s
        assert s.count(a) == cnt, (s.count(a), a[:80]); s = s.replace(a, b)
    s = '<!-- ' + note + ' -->\n' + s
    # header + footer are now global shortcodes
    s, n = re.subn(r'\n[ \t]*<header class="hx" id="rhx-hd">.*?</header>[ \t]*\n', '\n', s, flags=re.S); assert n == 1
    s, n = re.subn(r'\n[ \t]*(<!-- FOOTER -->\s*)?<footer class="ft" id="rhx-contact">.*?</footer>[ \t]*\n', '\n', s, flags=re.S); assert n == 1
    s = s.replace('Corporate Occupational Health', 'Occupational Medicine &amp; Employee Health')
    # JS: header lives outside #rhx now
    rep("$('#rhx-hd')", "document.getElementById('rhx-hd')")
    s, n = re.subn(r"/\* mobile nav \*/.*?\$\('\.ddb'\)\.addEventListener\('click', function\(\) \{.*?\}\);",
                   "/* mobile nav lives in the global header shortcode */\n        function closeNav() {\n            if (HD) {\n                HD.classList.remove('open');\n                var b = HD.querySelector('.burger');\n                if (b) b.setAttribute('aria-expanded', 'false')\n            }\n        }", s, count=1, flags=re.S); assert n == 1
    s, n = re.subn(r"/\* back to top \*/\s*\$\('\.top'\)\.addEventListener\('click', function\(\) \{\s*goTo\(R\)\s*\}\);\s*", '', s); assert n == 1
    s, n = re.subn(r"\n\s*HD\.classList\.toggle\('sc', y - top > 40\);", '', s); assert n == 1
    rep('var t = R.querySelector(h);', 'var t = document.querySelector(h);')
    assert "$('.burger')" not in s and "$('.top')" not in s
    return s

# ---------- homepage ----------
s = open('src/home-v6.html', encoding='utf-8').read()
s = common(s, 'v7 (1 Dec 2026): header and footer removed (now global [radiant_header] / [radiant_footer]); Occupational Medicine & Employee Health and Aesthetic Medicine & Plastic Surgery added to the services explorer. New images to upload to Media Library (Dec 2026 folder): svc-occupational-medicine.jpg, svc-aesthetic-medicine.jpg.')
s = s.replace('<symbol id="rx-steps"', sym('brief') + '\n' + sym('spark') + '\n<symbol id="rx-steps"', 1)
assert 'id="rx-brief"' in s
tab6 = '<button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="5"><span class="nm">06</span>Medical Tourism &amp; International Healthcare<svg class="ico"><use href="#rx-arrow"/></svg></button>'
assert s.count(tab6) == 1
new_tabs = (tab6 +
 '\n                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="6"><span class="nm">07</span>Occupational Medicine &amp; Employee Health<svg class="ico"><use href="#rx-arrow"/></svg></button>'
 '\n                    <button type="button" class="sv-tab" role="tab" aria-selected="false" data-t="7"><span class="nm">08</span>Aesthetic Medicine &amp; Plastic Surgery<svg class="ico"><use href="#rx-arrow"/></svg></button>')
s = s.replace(tab6, new_tabs)
m = re.search(r'(<h3 class="h3">Medical Tourism &amp; International Healthcare</h3>.*?</div>\s*</div>)', s, re.S); assert m
UP = 'https://dev2.radconsultgrp.com/wp-content/uploads/'
def panel(img, alt, icon, h3, p):
    return ('\n                    <div class="sv-p" role="tabpanel">'
            f'\n                        <div class="sv-im"><img src="{UP}2026/12/{img}" alt="{alt}"></div>'
            f'\n                        <div class="sv-b"><span class="sv-ic"><svg class="ico"><use href="#rx-{icon}"/></svg></span>'
            f'\n                            <h3 class="h3">{h3}</h3>'
            f'\n                            <p>{p}</p><a class="lnk" href="#">Explore Service <svg class="ico"><use href="#rx-arrow"/></svg></a></div>'
            '\n                    </div>')
panels = (panel('svc-occupational-medicine.jpg', 'Occupational health specialist with an employee at the workplace', 'brief',
                'Occupational Medicine &amp; Employee Health',
                'Managing and monitoring employee health, assessing workplace injury and illness, and keeping your workplace compliant with laws and safety standards, so employees return to work safely.') +
          panel('svc-aesthetic-medicine.jpg', 'Modern aesthetic medicine clinic treatment room', 'spark',
                'Aesthetic Medicine &amp; Plastic Surgery',
                'A phased roadmap for aesthetic clinics, from strategic planning, licensing and clinical governance to safety protocols, workforce competency, mock survey, go-live and post-opening stabilization.'))
s = s[:m.end()] + panels + s[m.end():]
open('src/home-v7.html', 'w', encoding='utf-8').write(s)

# ---------- service pages ----------
for a, b, note in [('src/jci.html', 'src/jci-v2.html', 'v2 (1 Dec 2026): header and footer removed (now global [radiant_header] / [radiant_footer]); Occupational Medicine & Employee Health in the service list.'),
                   ('src/cqi-v2.html', 'src/cqi-v3.html', 'v3 (1 Dec 2026): header and footer removed (now global [radiant_header] / [radiant_footer]); Occupational Medicine & Employee Health in the service list.')]:
    s = common(open(a, encoding='utf-8').read(), note)
    open(b, 'w', encoding='utf-8').write(s)
print('ok')
