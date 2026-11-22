# Perla – WordPress-tema för Perla Stockholm

Tema för **[perlasthlm.se](https://www.perlasthlm.se)**, smyckescaféet på Grevgatan 27 där besökaren fikar och skapar sina egna smycken.
Designen är ljus och luftig i rosa guld och vitt. Innehållet är migrerat ordagrant från nuvarande sajt (se `docs/content-inventory.md`).

- Klassiskt PHP-tema byggt för **Elementor** (Free och Pro), men alla sidor fungerar även utan Elementor.
- **Theme Adjustments**: en egen panel i Customizern med live-förhandsvisning. Där ändras färger, typsnitt, former, header, sidfot, öppettider, bokning, startsida och prestanda.
- **Bokning** via resOS som i dag. Bokningssystemet är utbytbart.
- Prislista, cafémeny, FAQ, workshopdatum, recensioner och galleri redigeras i WordPress utan Elementor.

Version 1.0.0 · Krav: WordPress 6.6+, PHP 8.1+. Valfritt: Elementor 3.20+, Elementor Pro, WooCommerce 9+.

---

## Installation

1. Kopiera mappen `perla` till `wp-content/themes/` och aktivera temat under *Utseende → Teman*.
   Alternativt laddar du upp zip-filen från `bin/build-zips.sh` i repots rot.
2. Gå till **Perla → Kom igång** och följ checklistan.
3. Klicka på **Importera** för att skapa prislista, cafémeny, FAQ, workshopdatum, menyer och de sidor som saknas.
   - **På nuvarande perlasthlm.se:** sidorna finns redan och lämnas orörda. Bilderna finns redan i mediebiblioteket.
   - **På en ny installation:** bocka i *Ladda ned bilder* och, om WooCommerce är aktivt, *Webbshopens produkter*.
4. Gå till *Inställningar → Permalänkar* och spara en gång.

Samma import finns i WP-CLI:

```bash
wp perla import --images --products   # ny installation
wp perla import                       # befintlig sajt: bara det som saknas
wp perla status --at="2026-12-24 13:00"   # testa "Öppet nu"
wp perla settings export > perla.json
```

### Rekommenderade tillägg

| Tillägg | Varför |
|---|---|
| Elementor (+ Pro) | Bygga och ändra sidor. Pro behövs för Theme Builder, dynamiska taggar och Loop Grid |
| WooCommerce + WooPayments | Webbshop och presentkort (används redan på sajten) |
| All in One SEO, Yoast eller Rank Math | Meta-taggar. Temat hoppar då över sina egna WebSite- och Breadcrumb-scheman |
| Complianz (eller Cookiebot/CookieYes) | Samtycke. Karta och bokningsinbäddning laddas automatiskt när samtycke finns |
| Mailchimp for WP | Nyhetsbrevet. `[perla_newsletter]` visar formuläret |
| TranslatePress, WPML eller Polylang | Engelsk version. All text i temat är översättningsbar (`languages/perla.pot`) |
| WP Mail SMTP | Så att e-post med förfrågningar inte hamnar i skräpposten |
| Redirection | Valfritt. Importen lägger in de gamla adresserna där. Utan pluginet sköter temat 301-omdirigeringarna själv |
| Ett backup-plugin | Ta en säkerhetskopia innan temat byts på den skarpa sajten |

## Så ändrar personalen innehåll

| Vad | Var |
|---|---|
| Öppettider, avvikande dagar (jul, privata event) | *Utseende → Anpassa → Theme Adjustments → Öppettider*. En avvikande dag per rad: `2026-12-24 \| stängt \| Julafton` |
| Priser | *Perla → Prislista*. Kategorierna Smycken och Tillbehör, sorteras med "Ordning" |
| Cafémeny | *Perla → Cafémeny* med allergimärkning |
| Workshops och kursdatum | *Perla → Workshops & datum*. Döljs automatiskt när sluttiden har passerat. "Platser kvar" visas om fältet är ifyllt |
| Paket, pris från, gruppstorlek, ålder | Redigera sidan (t.ex. Möhippa). Rutan *Upplevelse – uppgifter* gäller sidor med mallen "Upplevelse / event" |
| FAQ | *Perla → FAQ* (kategori Allmänt visas på /faq/) |
| Recensioner | *Perla → Recensioner*. Sektionen döljs tills det finns minst en |
| Galleri | *Media*: ge bilden en gallerikategori (t.ex. Armband, Lokalen). Kategorin `instagram` används av Instagram-blocket |
| Förfrågningar | *Perla → Förfrågningar*. Skickas även med e-post till adressen under Theme Adjustments → Bokning |
| Startsidans texter och kort | Theme Adjustments → Startsida och Startsida – utvalda kort. Om startsidan byggs i Elementor gäller Elementor-innehållet |

## Bokning

Alla bokningsknappar (header, hero, mobilens fasta knapp, menyposten "Boka bord", widgetar och `[perla_booking_button]`) hämtar sin adress från **Theme Adjustments → Bokning & förfrågningar**:

- **resOS (förvalt):** knapparna går direkt till `perla-sthlm.resos.com/booking`. Sidan */boka-bord/* kan också visa bokningen inbäddad. Den laddas först efter klick eller samtycke.
- **Extern länk:** Bokadirekt, SimplyBook.me eller annat system.
- **Egen inbäddningskod:** systemets widget-kod, som laddas efter samtycke.
- **Bokningsplugin:** Amelia, Bookly eller liknande. Lägg pluginets shortcode på sidan */boka-bord/*.
- **Temats formulär:** en enkel bordsförfrågan utan bokningssystem.

Förfrågningsformulären (`[perla_inquiry form="event|course|contact|booking"]`) sparar i admin och skickar e-post med Reply-To till besökaren.
Skydd: nonce, honeypot, minsta ifyllnadstid och max 5 inskick per IP och 10 minuter. Ingen extern captcha används.
Förfrågningarna ingår i WordPress verktyg för att exportera och radera personuppgifter (GDPR).

> **Sidcache:** formulären innehåller en nonce som gäller i 12–24 timmar. Cacha därför sidor med formulär kortare än 12 timmar, eller undanta dem från cachen.
> "Öppet nu" räknas om i besökarens webbläsare och är därför rätt även på cachade sidor.

## Elementor

- Widgetkategorin **Perla** har 16 widgetar: Booking, Förfrågan, Experiences, Paket, Price List, Menu (café), Steps, Gallery, Reviews, Opening Hours, Events, FAQ, Gift Card, Contact, Instagram och Highlights.
  Alla har stilflikar för färger, typografi, kort, ramar, skuggor, kolumner och hover. Standardvärdena är temats globala färger och typsnitt.
- **Dynamiska taggar** (Pro): Pris från prislistan, Upplevelsens pris, Öppettider idag, Öppet nu, Adress, Telefon, E-post och Bokningslänk.
- **Query ID** (Pro Posts/Loop Grid): `perla_upcoming_events`, `perla_featured_experiences`, `perla_experiences`.
- **Theme Builder:** header, footer, single och archive kan ersättas av Elementor Pro.
- **Mallar:** importera `demo/elementor/startsida.json`, `upplevelse.json` och `kontakt.json` under *Mallar → Importera*.
- **En enda sanningskälla:** när Theme Adjustments sparas skrivs färger och typsnitt till Elementors *Site Settings → Global Colors/Fonts*. Där heter de Primär, Rubriker, Text och Knappar, plus Ljus rosa guld, Pärlvit, Bakgrund, Kanter och Dämpad text. Elementors CSS byggs sedan om.
  Ändra därför färger i Theme Adjustments, inte i Elementor.
- Typsnitten Cormorant Garamond och Jost ligger lokalt i temat. De är registrerade som "Perla (lokala typsnitt)" så att Elementor inte hämtar dem från Google.

## Shortcodes

`[perla_booking]` · `[perla_booking_button label="Boka bord"]` · `[perla_inquiry form="event"]` · `[perla_price_list cat="smycken" layout="columns|table|cards"]` · `[perla_menu]` · `[perla_faq cat="allmant"]` · `[perla_experiences featured="yes" layout="carousel"]` · `[perla_packages]` · `[perla_events page="smyckesworkshop"]` · `[perla_reviews]` · `[perla_gallery cat="armband" layout="masonry" filter="yes"]` · `[perla_steps]` · `[perla_opening_hours]` · `[perla_open_status]` · `[perla_visit]` · `[perla_contact]` · `[perla_gift_cards]` · `[perla_newsletter]` · `[perla_instagram]` · `[perla_highlights]` · `[perla_social]`

## Utveckling

```bash
cd themes/perla
npm install
npm run build        # SCSS → assets/dist/css, JS (ES-moduler) → assets/dist/js, typsnitt → assets/fonts
npm run watch        # CSS under utveckling
../../vendor/bin/phpcs --standard=phpcs.xml.dist   # WordPress Coding Standards
```

De byggda filerna i `assets/dist` är incheckade, så temat fungerar utan byggsteg.

```
perla/
├── style.css, functions.php, theme.json
├── inc/
│   ├── defaults.php            # standardvärden = Perlas riktiga innehåll
│   ├── customizer/             # Theme Adjustments, CSS-variabler, export/import
│   ├── post-types.php          # prislista, meny, workshops, recensioner, FAQ, galleri
│   ├── meta-boxes.php          # fält, inkl. upplevelsedata på sidor
│   ├── opening-hours.php       # schema, avvikande dagar, "Öppet nu"
│   ├── booking/                # bokningsadapter + förfrågningsformulär
│   ├── components.php          # delade komponenter (shortcodes, widgetar, startsida)
│   ├── elementor/              # widgetar, dynamiska taggar, query ID, kit-synk
│   ├── seo/schema.php          # LocalBusiness, FAQPage, Event, meta description
│   ├── admin/                  # dashboard-widget, Kom igång
│   ├── importer.php, cli.php   # innehållsimport
│   └── redirects.php           # 301 för gamla adresser
├── templates/                  # Upplevelse, Bred, Smal, Full bredd (Elementor)
├── template-parts/
├── assets/src (SCSS, JS) → assets/dist
├── demo/content (content.json, products.csv), demo/elementor (JSON-mallar)
├── docs/ (content-inventory.md, redirects.csv)
└── languages/perla.pot
```

Innehållet i `demo/content` genererades med skripten i `tools/perla-migration/` i repots rot. De läser perlasthlm.se via REST API:et.

## Testat

Testerna kördes lokalt med WordPress 6.9, PHP 8.3, MariaDB och WP_DEBUG på:

- **PHPCS:** inga fel eller varningar (WordPress-Extra, WordPress-Docs).
- **WP_DEBUG:** inga notiser eller varningar från temat, varken på sidorna eller i admin.
- **Formulär:** felvalidering och lyckad förfrågan sparas med alla fält.
- **Öppettider:** "Öppet nu" stämmer för vardag, kväll, stängd dag, julafton och avvikande dagar.
- **Omdirigeringar:** `/workshop/` och BookingPress-adresserna ger 301.
- **Theme Adjustments:** import med ogiltiga värden saneras, och återställning fungerar.
- **Elementor:** alla 16 widgetar registreras och renderas mot en Elementor-attrapp (`tests/elementor-stub-test.php`).
  **Elementor självt kunde inte installeras i testmiljön**, så editorn och kit-synken är inte testade på riktigt. Testa på en staging-kopia.
- **Lighthouse (mobil), med bilderna i mediebiblioteket och PHP:s inbyggda server utan komprimering eller cache:**

  | Sida | Prestanda | Tillgänglighet | Bästa praxis | SEO |
  |---|---|---|---|---|
  | Start | 94 | 100 | 96 | 100 |
  | Födelsedag | 93 | 100 | 96 | 100 |
  | Priser | 97 | 100 | 96 | 100 |
  | Smyckescafé | 97 | 100 | 96 | 100 |

  Bästa praxis drogs ned av en saknad favicon i testmiljön. Den finns på den riktiga sajten.
- **Responsivt:** ingen horisontell scroll vid 390 px och 1440 px.

## Kvar att kontrollera med Perla

Se listan "Att kontrollera" i `docs/content-inventory.md`. Där finns bland annat lördagens öppettid (10 eller 12), telefonnummer, årtal för workshopdatumen och om det finns recensioner som får publiceras.
