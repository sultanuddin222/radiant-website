import re
HB = ("/* bottom edge of the global header (includes the WP admin bar offset) */\n"
      "        function hb() {\n            return HD ? Math.max(0, HD.getBoundingClientRect().bottom) : 0\n        }\n\n        ")
for a, b in [('src/home-v8.html', 'src/home-v9.html'), ('src/jci-v2.html', 'src/jci-v3.html'), ('src/cqi-v3.html', 'src/cqi-v4.html')]:
    s = open(a, encoding='utf-8').read()
    n0 = s.count('(HD ? HD.offsetHeight : 0)')
    s = s.replace('(HD ? HD.offsetHeight : 0)', 'hb()')
    s = s.replace("R.style.setProperty('--hh', (HD ? HD.offsetHeight : 70) + 'px')", "R.style.setProperty('--hh', (HD ? Math.round(hb()) : 70) + 'px')")
    # define hb() right before the first function after HD is declared
    i = s.index("document.getElementById('rhx-hd')")
    j = s.index('function ', i)
    s = s[:j] + HB + s[j:]
    if 'function hh()' in s:
        s, n = re.subn(r'(function onScroll\(\) \{\s*tick = false;)', r'\1\n            hh();', s, count=1); assert n == 1
    assert 'HD.offsetHeight' not in s, a
    s = re.sub(r'^<!-- ', '<!-- fix (1 Dec 2026): sticky sub-menu and anchor offsets follow the global header bottom edge (admin bar aware). -->\n<!-- ', s, count=1)
    open(b, 'w', encoding='utf-8').write(s)
    print(b, n0, 'offsets replaced')
