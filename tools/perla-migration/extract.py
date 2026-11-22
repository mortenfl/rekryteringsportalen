import json, sys, re, os
from bs4 import BeautifulSoup
src = sys.argv[1]; out = sys.argv[2]
os.makedirs(out, exist_ok=True)
def text_of(html):
    s = BeautifulSoup(html, 'lxml')
    for t in s(['script','style','noscript','svg']): t.decompose()
    lines=[]
    for el in s.find_all(['h1','h2','h3','h4','h5','h6','p','li','a','img','td','th','span','div']):
        if el.name=='img':
            src_=el.get('data-src') or el.get('src') or ''
            if src_: lines.append(f"[img: {src_} alt=\"{el.get('alt','')}\"]")
            continue
        if el.name in ('span','div'):
            # only leaf-ish text nodes
            if el.find(['h1','h2','h3','h4','h5','h6','p','li','div','span','a','img']): continue
        if el.name=='a':
            if el.find(['h1','h2','h3','p','img']): continue
            t=el.get_text(' ',strip=True)
            if t: lines.append(f"[link: {t} -> {el.get('href','')}]")
            continue
        if el.parent and el.parent.name in ('li','p') and el.name in('span','div'): continue
        t=el.get_text(' ',strip=True)
        if not t: continue
        pre = '#'*int(el.name[1])+' ' if el.name[0]=='h' and el.name[1:].isdigit() else ('- ' if el.name=='li' else '')
        lines.append(pre+t)
    dedup=[]
    for l in lines:
        if not dedup or dedup[-1]!=l: dedup.append(l)
    return '\n'.join(dedup)
data=json.load(open(src))
for p in data:
    body=text_of(p['content']['rendered'])
    with open(os.path.join(out, p['slug']+'.md'),'w') as f:
        f.write(f"# {BeautifulSoup(p['title']['rendered'],'lxml').get_text()}\nURL: {p['link']}\n\n{body}\n")
    print(p['slug'], len(body))
