"""Converts perlasthlm.se pages (REST JSON) to clean Gutenberg block markup."""
import json, re, sys, html as H
from bs4 import BeautifulSoup, NavigableString, Tag
SRC, OUT = sys.argv[1], sys.argv[2]
SITE = 'https://www.perlasthlm.se'
RESOS = 'perla-sthlm.resos.com'
ALLOWED = {'a','strong','em','b','i','br'}

def fix_href(h):
    if not h: return h
    if RESOS in h: return '/boka-bord/'
    h = h.replace('https://perlasthlm.se', SITE)
    if h.startswith(SITE):
        h = h[len(SITE):] or '/'
        if not h.endswith('/') and '?' not in h and '#' not in h and '.' not in h.split('/')[-1]: h += '/'
    if h == '/workshop/': h = '/smyckesworkshop/'
    if h == '/boka-bord/': pass
    return h

def full_img(src):
    src = src.replace('https://perlasthlm.se', SITE)
    return re.sub(r'-\d+x\d+(\.\w+)$', r'\1', src)

def inline(el):
    out = []
    for c in el.children:
        if isinstance(c, NavigableString):
            out.append(H.escape(str(c), quote=False))
        elif isinstance(c, Tag):
            if c.name == 'br': out.append('<br>'); continue
            inner = inline(c)
            if c.name == 'a':
                out.append(f'<a href="{H.escape(fix_href(c.get("href","")))}">{inner}</a>')
            elif c.name in ('strong','b'): out.append(f'<strong>{inner}</strong>' if inner.strip() else inner)
            elif c.name in ('em','i'): out.append(f'<em>{inner}</em>' if inner.strip() else inner)
            elif c.name == 'img':
                if 'emoji' in c.get('class',[]) or 's.w.org/images/core/emoji' in c.get('src',''):
                    out.append(c.get('alt',''))
            else: out.append(inner)
    s = ''.join(out)
    return re.sub(r'\s+', ' ', s.replace('\xa0',' ')).strip()

def p(t): return f'<!-- wp:paragraph -->\n<p>{t}</p>\n<!-- /wp:paragraph -->'
def h(t, lvl):
    lvl = max(2, min(4, lvl))
    a = '' if lvl == 2 else f' {{"level":{lvl}}}'
    return f'<!-- wp:heading{a} -->\n<h{lvl} class="wp-block-heading">{t}</h{lvl}>\n<!-- /wp:heading -->'
def ul(items, ordered=False):
    tag = 'ol' if ordered else 'ul'
    a = ' {"ordered":true}' if ordered else ''
    li = ''.join(f'<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->' for i in items)
    return f'<!-- wp:list{a} -->\n<{tag} class="wp-block-list">{li}</{tag}>\n<!-- /wp:list -->'
def img(src, alt):
    return f'<!-- wp:image {{"sizeSlug":"large"}} -->\n<figure class="wp-block-image size-large"><img src="{H.escape(full_img(src))}" alt="{H.escape(alt)}"/></figure>\n<!-- /wp:image -->'
def sc(code): return f'<!-- wp:shortcode -->\n{code}\n<!-- /wp:shortcode -->'
def button(label, href):
    if RESOS in href or fix_href(href) == '/boka-bord/':
        return sc(f'[perla_booking_button label="{H.escape(label)}"]')
    return ('<!-- wp:buttons -->\n<div class="wp-block-buttons"><!-- wp:button -->\n'
            f'<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{H.escape(fix_href(href))}">{H.escape(label)}</a></div>\n'
            '<!-- /wp:button --></div>\n<!-- /wp:buttons -->')

def flow(container, blocks):
    """Convert generic HTML flow (text editor / block pages)."""
    for c in container.children:
        if isinstance(c, NavigableString):
            t = re.sub(r'\s+',' ',str(c)).strip()
            if t: blocks.append(p(H.escape(t, quote=False)))
            continue
        if not isinstance(c, Tag): continue
        n = c.name
        if n in ('script','style','form','noscript'): continue
        if re.fullmatch(r'h[1-6]', n):
            t = inline(c)
            if t: blocks.append(h(t, int(n[1])))
        elif n == 'p':
            t = inline(c)
            if t: blocks.append(p(t))
        elif n in ('ul','ol'):
            items = [inline(li) for li in c.find_all('li', recursive=False)]
            items = [i for i in items if i]
            if items: blocks.append(ul(items, n == 'ol'))
        elif n == 'img':
            if c.get('src') and 'emoji' not in c.get('src'): blocks.append(img(c.get('data-src') or c['src'], c.get('alt','')))
        elif n == 'figure':
            i = c.find('img')
            if i: blocks.append(img(i.get('data-src') or i['src'], i.get('alt','')))
        elif n == 'table':
            blocks.append('<!-- wp:table -->\n<figure class="wp-block-table">' + re.sub(r'\s(style|class|width)="[^"]*"', '', str(c)) + '</figure>\n<!-- /wp:table -->')
        elif n in ('div','section','span','blockquote'):
            flow(c, blocks)
        elif n == 'a':
            t = inline(c)
            if t: blocks.append(p(f'<a href="{H.escape(fix_href(c.get("href","")))}">{t}</a>'))
        else:
            t = inline(c)
            if t: blocks.append(p(t))

def convert(html, form_shortcode):
    s = BeautifulSoup(html, 'lxml')
    blocks = []
    widgets = s.select('[data-widget_type]')
    if not widgets:
        flow(s.body or s, blocks)
    for w in widgets:
        cls = w.get('class', [])
        if 'elementor-hidden-desktop' in cls: continue
        t = w.get('data-widget_type')
        if t == 'heading.default':
            e = w.find(re.compile(r'h[1-6]')) or w.find(['p','div','span'])
            if e:
                lvl = int(e.name[1]) if re.fullmatch(r'h[1-6]', e.name) else 3
                txt = inline(e)
                if txt: blocks.append(h(txt, lvl))
        elif t == 'text-editor.default':
            c = w.select_one('.elementor-widget-container') or w
            flow(c, blocks)
        elif t == 'image.default':
            i = w.find('img')
            if i: blocks.append(img(i.get('data-src') or i['src'], i.get('alt','')))
        elif t == 'button.default':
            a = w.find('a')
            if a: blocks.append(button(a.get_text(' ', strip=True), a.get('href','')))
        elif t == 'call-to-action.default':
            ti = w.select_one('.elementor-cta__title'); de = w.select_one('.elementor-cta__description'); bt = w.select_one('.elementor-cta__button')
            bg = w.select_one('.elementor-cta__bg')
            if bg and bg.get('style'):
                m = re.search(r'url\(([^)]+)\)', bg['style'])
                if m: blocks.append(img(m.group(1).strip('\'"'), inline(ti) if ti else ''))
            if ti: blocks.append(h(inline(ti), 3))
            if de: blocks.append(p(inline(de)))
            if bt: blocks.append(button(bt.get_text(' ', strip=True), bt.get('href','') or (bt.find_parent('a') or {}).get('href','')))
        elif t == 'form.default':
            if form_shortcode: blocks.append(sc(form_shortcode))
        elif t == 'nested-accordion.default':
            for item in w.select('details'):
                q = item.find('summary'); body = item.select_one('[role=region]') or item
                qt = inline(q) if q else ''
                inner = []
                flow(body, inner)
                inner = [b for b in inner if qt not in b or len(b) > len(qt) + 60]
                blocks.append(f'<!-- wp:details -->\n<details class="wp-block-details"><summary>{qt}</summary>' + '\n'.join(inner) + '</details>\n<!-- /wp:details -->')
    out = []
    for b in blocks:
        if out and re.sub(r'<[^>]+>','',out[-1]).strip() == re.sub(r'<[^>]+>','',b).strip(): continue
        if out and b.startswith('<!-- wp:heading') and out[-1].startswith('<!-- wp:heading') and re.sub(r'<[^>]+>','',out[-1]).strip().lower() == re.sub(r'<[^>]+>','',b).strip().lower(): continue
        out.append(b)
    return '\n\n'.join(out)

FORMS = {
 'fodelsedag': '[perla_inquiry form="event"]', 'mohippa': '[perla_inquiry form="event"]',
 'babyshower': '[perla_inquiry form="event"]', 'foretagsevent': '[perla_inquiry form="event"]',
 'smyckesworkshop': '[perla_inquiry form="contact" subject="Workshop"]', 'vernissage': '[perla_inquiry form="contact" subject="Vernissage"]',
 'smyckeskurs-for-barn': '[perla_inquiry form="course"]', 'smyckeskurs-skapa-egen-smyckeskollektion': '[perla_inquiry form="course"]',
 'smyckeskurs-for-vuxna': '[perla_inquiry form="contact" subject="Smyckeskurs för vuxna"]',
 'jobb': '[perla_inquiry form="contact" subject="Jobbansökan"]', 'samarbeten': '[perla_inquiry form="contact" subject="Samarbete"]',
 'store-in-store': '[perla_inquiry form="contact" subject="Store in Store"]', 'produktlansering': '[perla_inquiry form="contact" subject="Produktlansering"]',
 'influencersamarbeten': '[perla_inquiry form="contact" subject="Influencersamarbete"]', 'kontakta-oss': '[perla_inquiry form="contact"]',
 'nyhetsbrev': '[perla_newsletter]',
}
SKIP = {'bookingpress-waiting-payment','bookingpress-complete-payment','appointment-reschedule','tack-for-din-bokning',
        'appointment-cancellation-confirmation','cancel-payment','cancel-appointment','thank-you','my-bookings','boka-bord-2',
        'wishlist-2','cart','checkout','my-account','webshop'}
data = json.load(open(SRC))
pages = []
for pg in data:
    slug = pg['slug']
    if slug in SKIP: continue
    title = BeautifulSoup(pg['title']['rendered'], 'lxml').get_text()
    exc = BeautifulSoup(pg['excerpt']['rendered'], 'lxml').get_text(' ', strip=True)
    exc = re.sub(r'\s*(\[…\]|…|\[&hellip;\])\s*$', '', exc)
    pages.append({'slug': slug, 'title': title, 'excerpt': exc[:300], 'old_url': pg['link'],
                  'content': convert(pg['content']['rendered'], FORMS.get(slug))})
json.dump(pages, open(OUT, 'w'), ensure_ascii=False, indent=1)
print(len(pages), 'pages')
