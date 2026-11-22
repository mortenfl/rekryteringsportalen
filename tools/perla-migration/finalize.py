import json, re, sys, csv, html as H
sys.path.insert(0, '')
CONV, PCAT_PRODUCTS, POSTS, OUTDIR = sys.argv[1:5]
pages = {p['slug']: p for p in json.load(open(CONV))}
strip = lambda b: re.sub(r'<[^>]+>', '', b).strip()

def p(t): return f'<!-- wp:paragraph -->\n<p>{t}</p>\n<!-- /wp:paragraph -->'
def h(t, lvl=2):
    a = '' if lvl == 2 else f' {{"level":{lvl}}}'
    return f'<!-- wp:heading{a} -->\n<h{lvl} class="wp-block-heading">{t}</h{lvl}>\n<!-- /wp:heading -->'
def sc(c): return f'<!-- wp:shortcode -->\n{c}\n<!-- /wp:shortcode -->'
def img(src, alt): return f'<!-- wp:image {{"sizeSlug":"large"}} -->\n<figure class="wp-block-image size-large"><img src="{src}" alt="{alt}"/></figure>\n<!-- /wp:image -->'
U = 'https://www.perlasthlm.se/wp-content/uploads/'
blocks = lambda c: c.split('\n\n')
join = lambda b: '\n\n'.join(b)

def replace_packages(slug):
    """Replace runs of package headings/lists/prices with [perla_packages]."""
    out, inpk, done = [], False, False
    for b in blocks(pages[slug]['content']):
        t = strip(b).lower()
        is_head = b.startswith('<!-- wp:heading')
        if is_head and 'paket' in t and 'förfrågan' not in t:
            inpk = True
            if not done: out.append(sc('[perla_packages]')); done = True
            continue
        if inpk and (is_head or b.startswith('<!-- wp:shortcode')) and 'paket' not in t:
            inpk = False
        if inpk: continue
        out.append(b)
    pages[slug]['content'] = join(out)

for s in ('fodelsedag', 'mohippa', 'babyshower', 'mors-dag', 'valentines-day'):
    replace_packages(s)

# Hand-made pages whose data lives in structured content types.
pages['priser']['content'] = join([
 p('Till alla smycken kan du fritt välja mellan <strong>mer än 80 olika småpärlor</strong>, som ingår i priset. Du kan kombinera färger och former precis som du vill för att skapa ett smycke som passar din stil. Vill du göra ditt smycke ännu mer personligt finns det även möjlighet att lägga till större pärlor, charms och andra extra detaljer mot en extra kostnad.'),
 sc('[perla_price_list]'),
 img(U + '2026/05/Perla-skapa-dina-egna-smycken.png', 'Skapa dina egna smycken'),
 p('Drömmer du om att <a href="/">skapa egna smycken</a>, där varje pärla och detalj är handplockad av dig? Hos Perla får du chansen att förverkliga dina idéer och designa smycken som är helt unika!'),
 p('För dig som vill sätta en extra personlig prägel på ditt smycke finns också möjligheten att välja ut unika pärlor och detaljer utöver basutbudet. Kanske vill du lägga till en speciell pärla som sticker ut eller ett hänge som ger smycket en personlig touch?'),
 p('Hos <a href="/">Perla</a> står kreativiteten i fokus, och vi ser fram emot att hjälpa dig skapa smycken som du kommer att älska. Kom och upplev glädjen i att skapa något eget, vi har allt du behöver för att lyckas.'),
 sc('[perla_booking_button label="Boka bord"]'),
])
pages['smyckescafe']['content'] = join([
 h('Smyckescafé'),
 p('I vårt <a href="/">smyckescafé</a> kan du njuta av välsmakande drycker samtidigt som du skapar dina egna unika smycken. För kaffeälskaren har vi klassiker som caffè latte, cappuccino och espresso, noggrant tillagade med bästa kvalitet på kaffebönor. För dig som önskar något sött och värmande finns även krämig varm choklad, med grädde och marshmallows.'),
 p('Om du föredrar något svalkande erbjuder vi fräscha juicer, uppfriskande lemonad och ett urval av läskande drycker.'),
 sc('[perla_menu]'),
 img(U + '2025/02/varmchoklad.jpg', 'smyckescafé Perla'),
 sc('[perla_visit]'),
])
pages['kontakta-oss']['content'] = join([b for b in blocks(pages['kontakta-oss']['content']) if not b.startswith('<!-- wp:shortcode') and 'Grevgatan-27' not in b and 'ÖPPETIDER' not in b.upper() and 'Östermalmstorg' not in b and 'Du hittar vårt' not in b and not strip(b).startswith('Onsdag') and strip(b) != 'Perla Stockholm']
 + [sc('[perla_visit]'), h('Skicka ett meddelande'), sc('[perla_inquiry form="contact"]')])
pages['boka-bord']['content'] = join([
 p('Det är gratis att boka bord på Perla, man betalar enbart för smycken man skapar.'),
 p('Om du önskar att boka bord för mer än 10 personer, kontakta oss gärna direkt via <a href="/events/">denna länk</a>'),
 p('Vi erbjuder 15 % studentrabatt på onsdagar och torsdagar, gäller ej helgdagar.'),
 sc('[perla_booking]'),
 img(U + '2026/06/perla-stockholm-bokning.png', 'perla stockholm -- bokning'),
])
pages['presentkort']['content'] = join([
 p('Letar du efter en gåva som verkligen sticker ut och erbjuder en minnesvärd upplevelse? Ett presentkort från Perla, där du kan designa och skapa egna smycken, är ett perfekt val! Perla är en plats där kreativitet möter hantverk, och med ett presentkort får du och dina nära chansen att tillsammans skapa något unikt och personligt.'),
 h('En minnesvärd present till en speciell person.', 3),
 p('Till skillnad från att köpa ett färdigt smycke ger presentkortet möjligheten att skapa ett personligt smycke. Tillsammans med kunnig personal på Perla får man en introduktion till smyckestillverkning och tillgång till ett brett urval av pärlor, stenar och andra smyckesdelar.'),
 p('Ett presentkort till Perla är:'),
 '<!-- wp:list -->\n<ul class="wp-block-list">' + ''.join(f'<!-- wp:list-item -->\n<li>{i}</li>\n<!-- /wp:list-item -->' for i in [
   '<strong>Personligt och unikt</strong> – Varje smycke blir helt unikt eftersom man själv väljer färger, material och design.',
   '<strong>En kreativ upplevelse</strong> – Perfekt för den som älskar att skapa något med händerna och uppskattar unika hantverk.',
   '<strong>Minnesvärd tid tillsammans</strong> – En aktivitet att göra med någon speciell. Det är perfekt för mamma-dotter, syskon, bästa vänner eller för en romantisk dejt.',
   '<strong>Passar alla åldrar</strong> – Smyckestillverkning är roligt och lätt för både unga och äldre, vilket gör det till en utmärkt familjeaktivitet.']) + '</ul>\n<!-- /wp:list -->',
 p('För att köpa ett presentkort kan du besöka Perlas butik på Östermalm eller du kan köpa ett digitalt presentkort direkt här på vår hemsida.'),
 p('Presentkort säljs från 100 kr. och är giltiga i 1 år från köpsdatumet.'),
 sc('[perla_gift_cards]'),
])
pages['faq']['content'] = join([h('Vanliga frågor', 2), sc('[perla_faq]')])
ev = [b for b in blocks(pages['events']['content'])]
pages['events']['content'] = join(ev[:3] + [sc('[perla_experiences]')])
pages['nyheter']['content'] = ''
pages['nyhetsbrev']['content'] = join([h('Prenumerera på vårt nyhetsbrev'), sc('[perla_newsletter]')])
pages['home'] = dict(pages['home'], content='', title='Perla – Skapa dina egna smycken')

# Experience meta (page template "Upplevelse").
PK_EVENT = [
 {'name': 'Paket #1', 'price': '349', 'unit': 'kr. per person', 'items': ['Armband och välj fritt mellan 80+ småpärlor.', '4 extra pärlor', 'En valfri dryck (alkoholfri)', 'Eget rum/område']},
 {'name': 'Paket #2', 'price': '369', 'unit': 'kr. per person', 'items': ['Armband och välj fritt mellan 80+ småpärlor.', '6 extra pärlor', 'En valfri dryck (alkoholfri)', 'Eget rum/område']},
 {'name': 'Paket #3', 'price': '399', 'unit': 'kr. per person', 'items': ['Halsband och välj fritt mellan 80+ småpärlor.', '4 extra pärlor', 'En valfri dryck (alkoholfri)', 'Eget rum/område']},
 {'name': 'Paket #4', 'price': '419', 'unit': 'kr. per person', 'items': ['Halsband och välj fritt mellan 80+ småpärlor.', '6 extra pärlor', 'En valfri dryck (alkoholfri)', 'Eget rum/område']},
]
def named(prefix, note='Min 10 personer per sällskap.'):
    return [dict(x, name=x['name'].replace('Paket', prefix), note=note) for x in PK_EVENT]
FIKA = ['Choklad Chip Cookies – 30 kr. per st.', 'Chokladboll – 30 kr. per st.', 'Kanelbullar – 45 kr. per st.', 'Chokladmuffin – 45 kr. per st.', 'Blåbärsmuffin – 45 kr. per st.']
EXP = {
 'fodelsedag': dict(label='Födelsedag', price_from='349', duration='2 timmar', group_min='10', group_max='25', age='Från 10 år', packages=named('Födelsedagspaket', ''), fika=FIKA, cta='inquiry', featured=True, order=1, extra_field='age'),
 'mohippa': dict(label='Möhippa', price_from='349', duration='2 timmar', group_min='10', packages=named('Möhippapaket'), fika=FIKA, cta='inquiry', featured=True, order=2),
 'foretagsevent': dict(label='Företagsevent', price_from='349', packages=named('Paket', ''), fika=FIKA[:3], cta='inquiry', featured=True, order=3),
 'babyshower': dict(label='Babyshower', price_from='349', group_min='10', packages=named('Babyshowerpaket'), fika=FIKA[:3], cta='inquiry', featured=True, order=4),
 'afterwork-i-stockholm-kreativ-aw-med-smyckesworkshop': dict(label='Afterwork', price_from='349', duration='1,5–2 timmar', cta='booking', featured=True, order=5),
 'smyckesworkshop': dict(label='Smyckesworkshop', price_from='499', duration='2 timmar', cta='inquiry', featured=True, order=6),
 'smyckeskurs-skapa-egen-smyckeskollektion': dict(label='Smyckeskurs – Skapa egen smyckeskollektion', price_from='2950', age='Från 12 år', cta='inquiry', order=7, slots=['Torsdagar kl. 16.00 - 17.00', 'Torsdagar kl. 17.30 - 18.30']),
 'smyckeskurs-for-barn': dict(label='Smyckeskurs – Barn & ungdomar', price_from='2450', age='Från 10 år', cta='inquiry', order=8, slots=['Onsdagar kl. 16.00 - 17.00', 'Onsdagar kl. 17.30 - 18.30']),
 'smyckeskurs-for-vuxna': dict(label='Smyckeskurs för vuxna', price_from='2950', cta='inquiry', order=9),
 'mors-dag': dict(label='Mors dag', price_from='349', cta='booking', order=10, packages=[
   {'name': 'Paket – Armband', 'price': '349', 'unit': 'kr. per person', 'items': ['Pärlor, tråd, lås och verktyg för att skapa ett armband inkl. 4 extra större pärlor', 'Glas bubbel (alkoholfri)', 'Choklad']},
   {'name': 'Paket – Halsband', 'price': '399', 'unit': 'kr. per person', 'items': ['Pärlor, tråd, lås och verktyg för att skapa ett halsband inkl. 4 extra större pärlor', 'Glas bubbel (alkoholfri)', 'Choklad']}]),
 'valentines-day': dict(label='Valentines Day', price_from='349', cta='booking', order=11, packages=[
   {'name': 'Valentines Day paket', 'price': '349', 'unit': 'kr. per person', 'items': ['Armband med 4 större pärlor', 'Glas bubbel (alkoholfri)', 'Choklad']}]),
 'dejt-stockholm': dict(label='Dejt', cta='booking', order=12),
 'vernissage': dict(label='Vernissage', cta='inquiry', order=13),
 'student': dict(label='Student', cta='booking', order=14),
}
IMAGES = {
 'fodelsedag': U + '2025/11/Perla-Fodelsedag-mobile.jpg', 'mohippa': U + '2024/12/Mohippa-Perla-skapa-egna-smycken.jpg',
 'foretagsevent': U + '2026/06/perla-stockholm-bokning.png', 'smyckesworkshop': U + '2025/05/Workshop-blomarmband.png',
 'afterwork-i-stockholm-kreativ-aw-med-smyckesworkshop': U + '2026/05/Perla-skapa-dina-egna-smycken-5.png',
 'babyshower': U + '2025/11/Perla-parlor.jpg',
}
for slug, meta in EXP.items():
    pages[slug]['template'] = 'templates/template-experience.php'
    pages[slug]['experience'] = meta
    first_img = re.search(r'<img src="([^"]+)"', pages[slug]['content'])
    pages[slug]['image'] = IMAGES.get(slug) or (first_img.group(1) if first_img else '')

TEMPLATES = {'priser': 'templates/template-wide.php', 'faq': 'templates/template-narrow.php',
             'handelsbetingelser': 'templates/template-narrow.php', 'integritetspolicy': 'templates/template-narrow.php'}
for k, v in TEMPLATES.items(): pages[k]['template'] = v

order = ['home','boka-bord','smycken','events'] + list(EXP) + ['presentkort','priser','smyckescafe','faq','samarbeten','influencersamarbeten','store-in-store','produktlansering','jobb','nyheter','nyhetsbrev','kontakta-oss','handelsbetingelser','integritetspolicy']
final = [pages[s] for s in order if s in pages] + [v for k, v in pages.items() if k not in order]
for x in final: x.pop('old_url', None)

data = {
 'pages': final,
 'posts': [{'slug': 'ung-cancer-samarbete', 'title': 'Ung Cancer samarbete', 'date': '2025-07-19 10:00:00', 'category': 'Samarbeten',
            'content': join([p('Vi är stolta att kunna berätta att vi nu påbörjar ett samarbete med Ung Cancer. Med vårt samarbete kan man nu båda skapa Ung Cancer armband och köpa färdiga armband i vårt smyckescafé. Såklart går al intäkt från detta till Ung Cancer.'),
                             p('Vi kommer även att ha event tillsammans med Ung Cancer där man kan hjälpa att laga armband till försäljning för att stötta Ung Cancer. Mer information kommer inom kort.'),
                             img(U + '2025/07/Ung-Cancer-Armband.jpg', 'Ung Cancer - Armband'), img(U + '2025/07/Ung-Cancer-Kit.jpg', 'Ung Cancer - Kit')])}],
 'prices': [
  {'cat': 'Smycken', 'items': [['Armband', '279', ''], ['Fotlänk', '279', ''], ['Halsband', '299', ''], ['Örhängen – fiskkrok', '319', ''], ['Örhängen – creol', '319', ''], ['Örhängen – kedja', '319', ''], ['Smyckeskit', '349', '']]},
  {'cat': 'Tillbehör', 'items': [['Extra pärlor', '15', 'fr.'], ['Charms', '30', 'fr.'], ['Hattnål', '10', ''], ['Kedja', '25', 'fr.'], ['Presentask', '29', ''], ['Presentkort', '100', 'fr.']]},
 ],
 'menu': [
  {'cat': 'Varma drycker', 'items': ['Caffé Latte', 'Cappucino', 'Espresso', 'Matcha Latte', 'Varm Choklad', 'Te']},
  {'cat': 'Kalla drycker', 'items': ['Läsk', 'San Pellegrino', 'Kiviks Lemonad', 'Kiviks äppelmust', 'Ramlösa']},
  {'cat': 'Fika', 'items': ['Choklad', 'Chokladboll', 'Chocolate Chip Cookie', 'Kanelbullar']},
 ],
 'faq': [],
 'events': [
  {'title': 'Workshop: Blomarmband', 'start': '2027-01-20 16:30', 'end': '2027-01-20 19:00', 'price': '499', 'seats': '', 'page': 'smyckesworkshop', 'note': 'TODO: kontrollera år – sidan anger "Onsdag 20 Januari".'},
  {'title': 'Workshop: Blomarmband', 'start': '2027-01-27 16:30', 'end': '2027-01-27 19:00', 'price': '499', 'seats': '', 'page': 'smyckesworkshop', 'note': 'TODO: kontrollera år – sidan anger "Onsdag 27 Januari".'},
  {'title': 'Smyckeskurs – Barn & ungdomar (kursstart)', 'start': '2027-01-22 16:00', 'end': '2027-01-22 18:30', 'price': '2450', 'seats': '', 'page': 'smyckeskurs-for-barn', 'note': 'TODO: sidan anger både torsdag 22 januari och onsdagar.'},
 ],
 'settings': {
  'perla_business_name': 'Perla Stockholm', 'perla_company': 'Megis AB', 'perla_org_nr': '559306-8777',
  'perla_street': 'Grevgatan 27', 'perla_postcode': '114 53', 'perla_city': 'Stockholm',
  'perla_directions': 'Det är nära Östermalmstorg´s Tunnelbana station, där man enkelt tar sig till med röda linjen.',
  'perla_map_url': 'https://www.google.com/maps/place/Grevgatan+27,+114+53+Stockholm',
  'perla_email': 'info@perlasthlm.se', 'perla_booking_email': 'bokning@perlasthlm.se', 'perla_phone': '',
  'perla_instagram': 'https://www.instagram.com/perlasthlm', 'perla_tiktok': 'https://www.tiktok.com/@perlasthlm', 'perla_youtube': 'https://www.youtube.com/@PerlaStockholm', 'perla_facebook': '',
  'perla_booking_provider': 'resos', 'perla_booking_url': 'https://perla-sthlm.resos.com/booking',
  'perla_hours_mon': '', 'perla_hours_tue': '', 'perla_hours_wed': '15:00-19:00', 'perla_hours_thu': '15:00-19:00', 'perla_hours_fri': '15:00-19:00', 'perla_hours_sat': '12:00-18:00', 'perla_hours_sun': '12:00-18:00',
  'perla_topbar_text': 'Kom förbi eller boka bord – det är gratis att boka',
  'perla_hero_title': 'Skapa dina egna smycken', 'perla_hero_subtitle': 'Kom förbi eller boka bord',
  'perla_season_title': '🎄 Starta julmyset redan nu 🎄',
  'perla_season_text': 'Ta med en vän, familjen eller någon du håller kär och njut av en kreativ och mysig stund tillsammans. Kanske blir det årets finaste julklapp – eller ett nytt favoritsmycke till dig själv? 💕',
  'perla_price_range': '279–419 kr',
 },
 'menus': {
  'primary': [['Boka bord', '/boka-bord/'], ['Så här fungerar det', '/smycken/'], ['Aktiviteter & Event', '/events/', [
     ['Afterwork', '/afterwork-i-stockholm-kreativ-aw-med-smyckesworkshop/'], ['Babyshower', '/babyshower/'], ['Födelsedag', '/fodelsedag/'], ['Företagsevent', '/foretagsevent/'],
     ['Mors dag', '/mors-dag/'], ['Möhippa', '/mohippa/'], ['Smyckeskurs – Skapa egen smyckeskollektion', '/smyckeskurs-skapa-egen-smyckeskollektion/'],
     ['Smyckeskurs – Barn & ungdomar', '/smyckeskurs-for-barn/'], ['Smyckesworkshop', '/smyckesworkshop/'], ['Valentines Day', '/valentines-day/'], ['Vernissage', '/vernissage/']]],
     ['Presentkort', '/presentkort/'], ['Priser', '/priser/']],
  'footer': [['Smyckeskurs', '/smyckeskurs-skapa-egen-smyckeskollektion/'], ['FAQ', '/faq/'], ['Samarbeten', '/samarbeten/'], ['Smyckescafé', '/smyckescafe/'], ['Webshop', '/webshop/'],
     ['Nyhetsbrev', '/nyhetsbrev/'], ['Jobba på Perla', '/jobb/'], ['Mors dag', '/mors-dag/'], ['Student', '/student/'], ['Kontakta oss', '/kontakta-oss/']],
  'legal': [['Handelsbetingelser', '/handelsbetingelser/'], ['Integritets- & Cookie policy', '/integritetspolicy/']],
 },
}
# FAQ from converted details blocks.
from bs4 import BeautifulSoup
conv = {p_['slug']: p_ for p_ in json.load(open(CONV))}
for m in re.finditer(r'<!-- wp:details -->\n<details class="wp-block-details"><summary>(.*?)</summary>(.*?)</details>\n<!-- /wp:details -->', conv['faq']['content'], re.S):
    data['faq'].append({'q': BeautifulSoup(m.group(1), 'lxml').get_text(), 'a': m.group(2), 'cat': 'Allmänt'})
for q, a in [('Behöver man ha gjort smycken tidigare?', 'Nej. Inga förkunskaper krävs. Vi guidar er genom processen och hjälper till under hela workshopen.'),
             ('Ingår material?', 'Ja, materialet som behövs för den bokade workshopen ingår.'),
             ('Passar aktiviteten för företag?', 'Ja. Perla passar mycket bra för företags-AW, teambuilding, kickoff och andra gruppaktiviteter.'),
             ('Kan mindre grupper boka?', 'Ja. Afterwork hos Perla passar både mindre kompisgäng och större grupper.'),
             ('Hur lång tid tar en afterwork?', 'Tiden beror på vilket upplägg ni väljer, men ooftast 1,5-2 timmar.'),
             ('Var ligger Perla?', 'Perla ligger på Grevgatan 27 på Östermalm i Stockholm.'),
             ('Behöver alla skapa samma typ av smycke?', 'Upplägget kan variera beroende på vilken workshop ni bokar. Vi hjälper er att välja ett alternativ som passar gruppen.'),
             ('Kan man boka Perla för en privat grupp?', 'Kontakta oss med antal personer och önskat datum så hjälper vi er med ett passande upplägg.')]:
    data['faq'].append({'q': q, 'a': p(a), 'cat': 'Afterwork'})

# Workshops: only the dated blomarmband workshop (2027 assumed, both dates are Wednesdays then).
data['events'] = [dict(e, note='Datumet på perlasthlm.se saknar år ("Onsdag 20/27 Januari"). 2027 är antaget eftersom dagarna är onsdagar det året.',
    excerpt='Lär dig att skapa ditt eget blomarmband. I priset ingår material till ett blomarmband, en valfri dryck (kall eller varm) och lite snacks.')
    for e in data['events'] if e['page'] == 'smyckesworkshop']
import html as _h
def _trim(t):
    out = ''
    for snt in re.split(r'(?<=[.!?])\s+', t):
        if out and len(out) + len(snt) > 240: break
        out = (out + ' ' + snt).strip()
    return out
def _headings(content):
    pat = re.compile(r'<!-- wp:heading(?: \{"level":(\d)\})? -->\n<h(\d) class="wp-block-heading">(.*?)</h\2>\n<!-- /wp:heading -->', re.S)
    levels = [int(m.group(2)) for m in pat.finditer(content)]
    if not levels: return content
    rank = {l: i + 2 for i, l in enumerate(sorted(set(levels)))}
    offset = rank[levels[0]] - 2
    def fix(m):
        n = max(2, rank[int(m.group(2))] - offset)
        return ('<!-- wp:heading -->' if n == 2 else '<!-- wp:heading {"level":%d} -->' % n) + '\n<h%d class="wp-block-heading">%s</h%d>\n<!-- /wp:heading -->' % (n, m.group(3), n)
    return pat.sub(fix, content)
for pg in data['pages']:
    if pg['slug'] == 'faq': pg['content'] = pg['content'].replace('[perla_faq]', '[perla_faq cat="allmant"]')
    if pg['slug'] == 'smyckesworkshop':
        pg['content'] = pg['content'].replace('<!-- wp:heading -->\n<h2 class="wp-block-heading">Boka din plats', '<!-- wp:shortcode -->\n[perla_events page="smyckesworkshop"]\n<!-- /wp:shortcode -->\n\n<!-- wp:heading -->\n<h2 class="wp-block-heading">Boka din plats', 1)
    pg['content'] = _headings(pg['content'])
    paras = [_h.unescape(re.sub(r'<[^>]+>', '', x)).strip() for x in re.findall(r'<!-- wp:paragraph -->\n<p>(.*?)</p>', pg['content'], re.S)]
    paras = [x for x in paras if len(x) > 60]
    pg['excerpt'] = '' if pg['slug'] == 'home' or not paras else _trim(paras[0])
for po in data['posts']: po['content'] = _headings(po['content'])
json.dump(data, open(OUTDIR + '/content.json', 'w'), ensure_ascii=False, indent=1)

# WooCommerce product CSV (standard importer columns).
prods = json.load(open(PCAT_PRODUCTS))
with open(OUTDIR + '/products.csv', 'w', newline='') as f:
    w = csv.writer(f)
    w.writerow(['Type', 'SKU', 'Name', 'Published', 'Short description', 'Description', 'Regular price', 'Categories', 'Images', 'Tax status', 'In stock?'])
    catname = {'haraccessoarer': 'Håraccessoarer', 'presenkort': 'Presentkort', 'smyckeskit': 'Smyckeskit', 'smyckeskrin': 'Smyckeskrin'}
    for pr in prods:
        price = int(pr['prices']['price']) / (10 ** pr['prices']['currency_minor_unit'])
        price = str(int(price)) if price == int(price) else str(price)
        w.writerow(['simple', pr['sku'] or pr['slug'], H.unescape(pr['name']) + (f' {price} kr' if pr['slug'].startswith('presentkort') else ''), 1,
                    BeautifulSoup(pr['short_description'], 'lxml').get_text(' ', strip=True), pr['description'], price,
                    ', '.join(catname.get(c['slug'], c['name']) for c in pr['categories']),
                    ', '.join(i['src'] for i in pr['images'][:4]), 'taxable', 1])
print(len(final), 'pages;', len(data['faq']), 'faq;', len(prods), 'products')
