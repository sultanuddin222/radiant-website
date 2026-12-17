import sys,re; sys.path.insert(0,'/mnt/project-files/php-shortcodes/tools')
from cssrules import parse
def kf(css):
    return re.findall(r'@keyframes [a-zA-Z]+\{(?:[^{}]*\{[^}]*\})*\}',css)
def ok(sel,pat):
    return all(re.search(pat,p.strip()) for p in sel.split(','))
CT=r'^\.rhx(\.js)?( (h1|h2|h3|h4|p|ul|li|figure|a(?!\.)|img|button(?!\.)|svg|\[data-r[^ ]*|\.ico|\.wrap|\.sec|\.eye|\.on-dk|\.h2|\.h3|\.lead|\.btn|\.lnk|\.tag|\.ht|\.hp|\.hbtns|\.ticks|\.sp-hero|\.sp-crumb|\.sp-hero-g)\b.*|,.*|| \*.*)$'
HM=r'^\.rhx \.(bl-[a-z0-9]+|feat|lc|mt|badge|br|bc)\b'
def build():
    out=[]
    for path,pat in (('/tmp/ct.css',CT),('/tmp/home.css',HM)):
        css=open(path).read()
        for c,s,b in parse(css):
            if s.startswith('@') or s in('from','to') or re.match(r'^[\d.%, ]+$',s): continue
            if c and 'prefers-reduced' in c[0] and path=='/tmp/ct.css': ok2=True
            else: ok2=ok(s,pat)
            if s.startswith('.rhx,.rhx *') : ok2=path=='/tmp/ct.css'
            if s=='.rhx' and path!='/tmp/ct.css': ok2=False
            if ok2:
                r=s+'{'+b+'}'
                for m in reversed(c): r=m+'{'+r+'}'
                out.append(r)
    out+=kf(open('/tmp/ct.css').read())
    return '\n'.join(out)
if __name__=='__main__':
    b=build(); open('base.css','w').write(b); print(len(b)); print(b[:6000])
