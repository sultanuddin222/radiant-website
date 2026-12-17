import re,sys
def parse(css):
    css=re.sub(r'/\*.*?\*/','',css,flags=re.S)
    out=[];i=0;stack=[]
    def walk(s,ctx):
        i=0;n=len(s)
        while i<n:
            j=s.find('{',i)
            if j<0: break
            sel=s[i:j].strip(); d=1;k=j+1
            while d: 
                if s[k]=='{': d+=1
                elif s[k]=='}': d-=1
                k+=1
            body=s[j+1:k-1]
            if sel.startswith('@media') or sel.startswith('@supports'):
                walk(body,ctx+[' '.join(sel.split())])
            else: out.append((tuple(ctx),' '.join(sel.split()),' '.join(body.split())))
            i=k
    walk(css,[])
    return out
def get(path):
    h=open(path).read(); return parse(re.search(r'<style>(.*?)</style>',h,re.S).group(1))
