import subprocess, sys, re
sys.path.insert(0,'/mnt/project-files/php-shortcodes/tools/pages-new')
from guard import guard
import base
ES='node_modules/.bin/esbuild'
def mini(t,ext):
    return subprocess.run([ES,'--minify','--loader='+ext],input=t.encode(),capture_output=True,check=True).stdout.decode().strip()
css=mini(base.build()+'\n'+open('blog.css').read(),'css')
cj=open('common.js').read()
ja=mini(cj,'js'); js=mini(cj.replace('/*@SINGLE@*/',open('single.js').read()),'js')
assert 'RHX_' not in css+js
com=open('common.php').read()
for src,out,p,tag,j in (('archive.php','radiant-blog-archive.php','radiant_blogarc','RADIANT_BLOGARC_TAG',ja),('single.php','radiant-blog-post.php','radiant_blogpost','RADIANT_BLOGPOST_TAG',js)):
    c=com.replace('__P__',p).replace('__TAGC__',tag).replace('%%CSS%%',css).replace('%%JS%%',j)
    s=open(src).read().replace('%%COMMON%%',c.rstrip('\n'))
    s,n=guard(s)
    open('out/'+out,'w').write(s); print(out,n,'guarded',len(s))
