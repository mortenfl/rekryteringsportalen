# Ändringslogg – Perla-temat

## 1.0.0 – 2026-11-22

Första versionen.

- **Innehåll:** inventering av perlasthlm.se (`docs/content-inventory.md`). Alla 32 sidor, prislista, cafémeny, 17 FAQ-svar, workshopdatum och 33 webbshopsprodukter är migrerade ordagrant. Det finns en 301-lista för gamla adresser.
- **Grundtema:** klassiskt PHP-tema byggt för Elementor, med fallback-mallar och Theme Builder-platser.
- **Design:** rosa guld och vitt, lokalt hostade typsnitt (Cormorant Garamond och Jost) och CSS-variabler.
- **Theme Adjustments:** panel i Customizern med live-förhandsvisning och fyra färgscheman. Panelen styr typografi, form, header, sidfot, företagsuppgifter, öppettider, bokning, startsida och prestanda. Inställningarna kan exporteras, importeras och återställas.
- **Datamodell:** prislista, cafémeny med allergener, workshops som döljs automatiskt när de passerat, recensioner, FAQ, gallerikategorier och upplevelsedata på sidor.
- **Öppettider:** veckoschema, avvikande dagar och "Öppet nu", som även räknas om i webbläsaren.
- **Bokning:** utbytbar adapter med resOS som standard. Inbäddningar laddas efter samtycke. Förfrågningsformulär för event, kurs, kontakt och bord sparas i admin och skickas med e-post. Förfrågningarna ingår i GDPR-export och radering.
- **WooCommerce:** webbshop och presentkort i temats stil.
- **Elementor:** 16 widgetar, 8 dynamiska taggar, 3 query ID:n, synk av globala färger och typsnitt samt 3 importerbara mallar.
- **SEO:** schema.org för LocalBusiness (CafeOrCoffeeShop + Store), FAQPage, Event, OfferCatalog, WebSite och BreadcrumbList. Meta description används som reserv när inget SEO-plugin finns.
- **Admin:** dashboard-widget, sidan Kom igång med checklista och import, samt WP-CLI-kommandona `wp perla import|status|settings`.
- **Prestanda:** nya bildstorlekar sparas som WebP, hero-bilden förladdas med srcset och JS laddas bara där det behövs.
