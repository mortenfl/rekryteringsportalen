# Innehållsinventering – perlasthlm.se

Inventeringen gjordes 2026-11-22 genom att läsa www.perlasthlm.se och dess WordPress REST API (`/wp-json/wp/v2/pages`, `/wp-json/wc/store/v1/products`).
Allt sidinnehåll har förts över ordagrant till `demo/content/content.json`. Produkterna ligger i `demo/content/products.csv`, som går att läsa in med WooCommerce produktimport.

## Nuvarande teknik

| Del | Används i dag | Hur det nya temat hanterar det |
|---|---|---|
| Tema | Shopkeeper + WPBakery (`js_composer`) | Ersätts av Perla |
| Sidbyggare | Elementor + Pro Elements | Stöds fullt ut. Befintliga Elementor-sidor fungerar som de är |
| Bokning av bord | **resOS** – extern länk `https://perla-sthlm.resos.com/booking` | Bokningsadaptern "resOS" är förvald: knapp och valfri inbäddning efter samtycke |
| Gammal bokning | BookingPress-sidor (`/my-bookings/`, `/thank-you/` m.fl.) | Används inte längre. Sidorna 301-omdirigeras (se `redirects.csv`) |
| Webbshop och presentkort | WooCommerce + WooPayments (kort, Klarna) | WooCommerce stöds. Presentkort är vanliga produkter i kategorin `presenkort` (100–1 000 kr) |
| Formulär | Elementor Pro-formulär | Temats förfrågningsformulär `[perla_inquiry]`, som sparar förfrågningar i admin och skickar e-post |
| Nyhetsbrev | Mailchimp for WP | `[perla_newsletter]` visar MC4WP-formuläret om pluginet är aktivt. Annars visas en länk |
| Recensioner | Widget Google Reviews | Temat kan visa egna recensioner (CPT). Google-widgeten fungerar via shortcode |
| Språk | TranslatePress (`/en/`) | Temat är översättningsbart och fungerar med TranslatePress, WPML och Polylang |
| SEO | All in One SEO | Temat hoppar över WebSite- och Breadcrumb-schema när ett SEO-plugin är aktivt |

## Kontaktuppgifter och öppettider

- **Företag:** Perla Stockholm (Megis AB), org.nr 559306-8777
- **Adress:** Grevgatan 27, 114 53 Stockholm (Östermalm). Nära Östermalmstorgs tunnelbanestation, röda linjen.
- **E-post:** info@perlasthlm.se. Bokning för grupper: bokning@perlasthlm.se
- **Telefon:** `TODO` – står inte på sajten.
- **Sociala medier:** Instagram @perlasthlm, TikTok @perlasthlm, YouTube @PerlaStockholm
- **Öppettider:**

| Dag | Sidorna Smyckescafé och Kontakt | Sidfoten |
|---|---|---|
| Måndag–tisdag | Stängt | Stängt |
| Onsdag–fredag | 15.00–19.00 | 15.00–19.00 |
| Lördag | **12.00–18.00** | **10.00–18.00** |
| Söndag | 12.00–18.00 | 12.00–18.00 |

> `TODO`: Lördagstiden skiljer sig mellan sidfoten och undersidorna. Importen använder 12.00–18.00. Kontrollera med Perla.

## Menyer

**Huvudmeny:** Boka bord (resOS) · Så här fungerar det (`/smycken/`) · Aktiviteter & Event (`/events/`) med undermenyn Afterwork, Babyshower, Födelsedag, Företagsevent, Mors dag, Möhippa, Smyckeskurs – Skapa egen smyckeskollektion, Smyckeskurs – Barn & ungdomar, Smyckesworkshop, Valentines Day, Vernissage · Presentkort · Priser

**Sidfot:** Smyckeskurs · FAQ · Samarbeten · Smyckescafé · Webshop · Nyhetsbrev · Jobba på Perla · Mors dag · Student · Kontakta oss · Handelsbetingelser · Integritets- & Cookie policy · © Perla Stockholm, Grevgatan 27 i Stockholm · sociala ikoner (TikTok, Instagram, YouTube) · öppettider

**Logotyp:** `wp-content/uploads/2024/09/PerlA.png`. Favicon: `2024/10/cropped-P-1-*.png`.

## Startsidan (i ordning)

1. Hero: "SKAPA DINA EGNA SMYCKEN" / "KOM FÖRBI ELLER BOKA BORD" + knappen BOKA BORD
2. Säsong: "🎄 Starta julmyset redan nu 🎄" + text + "Boka bord här"
3. Presentkort → kategorin Presentkort
4. Möhippa på Perla → `/mohippa/`
5. Födelsedag på Perla → `/fodelsedag/`
6. Skapa smycken hemma → Smyckeskit Armband
7. Företagsevent på Perla → `/foretagsevent/`
8. Nu har vi KKNEKKI på Perla ("3 stk för 90 kr") → Håraccessoarer
9. Smyckeskrin i vår webbutik → Smyckeskrin

Alla texter finns ordagrant i temats standardinställningar (Theme Adjustments → Startsida).

## Sidor

| URL | Sida | Mall i nya temat | Särskilt innehåll |
|---|---|---|---|
| `/` | Start | `front-page.php` | Sektioner, se ovan |
| `/boka-bord/` | Boka bord | Standard | `[perla_booking]` |
| `/smycken/` | Så här fungerar det | Standard | 3 steg |
| `/events/` | Event | Standard | `[perla_experiences]` |
| `/fodelsedag/` | Födelsedag Stockholm | Upplevelse | 4 paket (349/369/399/419 kr), 10–25 personer, förfrågan med fika |
| `/mohippa/` | Möhippa i Stockholm | Upplevelse | 4 paket, minst 10 personer |
| `/babyshower/` | Babyshower Stockholm | Upplevelse | 4 paket, minst 10 personer |
| `/foretagsevent/` | Företagsevent | Upplevelse | Förfrågan med paketval |
| `/afterwork-i-stockholm-kreativ-aw-med-smyckesworkshop/` | Afterwork | Upplevelse | Från 349 kr, 8 FAQ-svar |
| `/smyckesworkshop/` | Smyckesworkshop | Upplevelse | Blomarmband 499 kr, 20 och 27 januari 16.30–19.00 |
| `/smyckeskurs-skapa-egen-smyckeskollektion/` | Smyckeskurs – kollektion | Upplevelse | 2 950 kr, 6 tillfällen, från 12 år |
| `/smyckeskurs-for-barn/` | Smyckeskurs barn och ungdomar | Upplevelse | 2 450 kr, från 10 år |
| `/smyckeskurs-for-vuxna/` | Smyckeskurs för vuxna | Upplevelse | 2 950 kr, start 26 mars |
| `/mors-dag/` | Mors dag | Upplevelse | 349/399 kr |
| `/valentines-day/` | Valentines Day | Upplevelse | 349 kr |
| `/dejt-stockholm/` | Kreativ dejt | Upplevelse | |
| `/vernissage/` | Vernissage | Upplevelse | Kontaktformulär |
| `/student/` | Student | Upplevelse | 15 % studentrabatt ons–tors |
| `/presentkort/` | Presentkort | Standard | `[perla_gift_cards]`, giltiga 1 år |
| `/priser/` | Priser | Bred | `[perla_price_list]` |
| `/smyckescafe/` | Smyckescafé | Standard | `[perla_menu]` + `[perla_visit]` |
| `/faq/` | FAQ | Smal | `[perla_faq]` |
| `/samarbeten/`, `/influencersamarbeten/`, `/store-in-store/`, `/produktlansering/` | Samarbeten | Standard | Kontaktformulär |
| `/jobb/` | Jobba på Perla | Standard | Kontaktformulär |
| `/nyheter/` | Nyheter | Inläggssida | 1 inlägg: Ung Cancer samarbete |
| `/nyhetsbrev/` | Nyhetsbrev | Standard | `[perla_newsletter]` |
| `/kontakta-oss/` | Kontakta oss | Standard | `[perla_visit]` + kontaktformulär |
| `/handelsbetingelser/`, `/integritetspolicy/` | Villkor och policy | Smal | |
| `/webshop/`, `/cart/`, `/checkout/`, `/my-account/` | WooCommerce | WooCommerce | |

## Priser (från `/priser/`)

**Smycken:** Armband 279 kr · Fotlänk 279 kr · Halsband 299 kr · Örhängen – fiskkrok 319 kr · Örhängen – creol 319 kr · Örhängen – kedja 319 kr · Smyckeskit 349 kr
**Tillbehör:** Extra pärlor fr. 15 kr · Charms fr. 30 kr · Hattnål 10 kr · Kedja fr. 25 kr · Presentask 29 kr · Presentkort fr. 100 kr
**Fika vid förbeställning till event:** Choklad Chip Cookies 30 kr · Chokladboll 30 kr · Kanelbullar 45 kr · Chokladmuffin 45 kr · Blåbärsmuffin 45 kr

## Cafémeny (från `/smyckescafe/`)

- **Varma drycker:** Caffé Latte, Cappucino, Espresso, Matcha Latte, Varm Choklad, Te
- **Kalla drycker:** Läsk, San Pellegrino, Kiviks Lemonad, Kiviks äppelmust, Ramlösa
- **Fika:** Choklad, Chokladboll, Chocolate Chip Cookie, Kanelbullar

Menyn på sajten har inga priser och inga allergimärkningar. Fälten finns i temat men är tomma (`TODO` för Perla).

## Webbshop

33 produkter i fyra kategorier: Presentkort (10 st, 100–1 000 kr), Håraccessoarer (19 st KKNEKKI à 35 kr), Smyckeskrin (3 st à 500 kr) och Smyckeskit (Smyckeskit Armband, 349 kr).

## Att kontrollera med Perla (`TODO`)

1. Lördagens öppettid: 10.00 eller 12.00?
2. Telefonnummer: ska det visas?
3. Workshopdatumen "Onsdag 20 Januari och Onsdag 27 Januari" saknar år. Importen antar 2027.
4. Smyckeskurs för barn: sidan anger både "Torsdag 22 Januari" och tider på onsdagar.
5. Recensioner: finns det citat som får publiceras? Annars döljs sektionen.
6. Ska cafémenyn ha priser och allergimärkning?
7. Länken "WORKSHOPS" på `/events/` pekar på `/workshop` och ger 404. Den omdirigeras nu till `/smyckesworkshop/`.
8. "Smyckeskurs – Skapa egen smyckeskollektion" anger "Under 6 tillfällen i höst" men startar i november 2026. Texten är oförändrad.
