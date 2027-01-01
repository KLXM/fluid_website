# fluid_website – Inhalte von fluid.klxm.de

**REDAXO 6 AddOn :: Die Inhalte der Website [fluid.klxm.de](https://fluid.klxm.de): Seiten, Bilder und Übersetzungen.**

Ein Website-Projekt, kein Baustein: fluid, fluid plus und die anderen AddOns brauchen es nicht. Es liegt öffentlich,
damit der Server es ohne Zugangsdaten holen kann und jeder sieht, wie die Website gebaut ist.

Für eine eigene Website: [fluid_starter](https://github.com/KLXM/fluid_starter) (kleine übliche Website) oder das
Beispiel-Kit [fluid_kit_bulma](https://github.com/KLXM/fluid_kit_bulma).

## Inhalt

- `demo/pages.php` – alle Seiten (deutsch), `demo/pages.en.php` – englische Texte (deutsch → englisch)
- `demo/media/` – Bilder, Videos, Untertitel; Titel und Alternativtexte in `src/WebsiteDemo.php`
- `src/Places/` – Beispiel für maps: Tabelle „Orte (Beispiel)“ (`rex_yf_place`, mit YForm), Datenquellen
  `fluid_website_places`/`_en`, Profil `fluid_website.places`, PDF „Anfahrt“ (Endpunkt `fluid_website_pdf`, mit klxm/pdf)
- `src/Picks/` – Element „Ausgewählte Orte“ (mit klxm/data_picker)
- `src/FluidVersion.php` – Platzhalter `{fluid-version}` in der Ausgabe
- `assets/brand/` – Wortmarken und Icons (OFL-Lizenzen der Schriften), `tools/` – Wortmarken (`wordmark.py`) und
  Trailer (`video/trailer.mjs`, Playwright + ffmpeg; Zugang nur über `SITE`, `LOGIN_USER`, `LOGIN_PASS`)
- `docs/website-konzept.md` – Konzept der Website

## Anlegen und aktualisieren

```bash
php bin/console fluid:demo --set=website --media --design=redaxo   # leere Installation
php bin/console fluid:demo --set=website --page=start,plus --update # Seiten neu füllen
php bin/console fluid:demo --set=website --lang=en --page=start      # englische Fassung
php bin/console fluid-website:places                                  # Beispielorte für maps (--reset)
php bin/console fluid-website:brand                                   # Auftritt: Kit, Wortmarke, Favicon (--keep-design, --plus)
php bin/console fluid-website:restructure                             # Menü umordnen (idempotent)
```

## Herkunft der Medien

- Kurzfilm, Untertitel, Kapitel und Musik (`ncss-*`) aus der Demo von [NativeCSS](https://github.com/skerbis/nativecss) –
  für NativeCSS erzeugt (gerenderte Szenen, synthetisierte Musik, eigene Untertitel), MIT, © Thomas Skerbis / KLXM Crossmedia
- Foto Wohnzimmer: Curtis Adams, [Pexels](https://www.pexels.com/photo/empty-living-room-6835103/) (Pexels-Lizenz), „Vorher“ flau bearbeitet
- Screenshots: © KLXM Crossmedia (MIT)
- Das REDAXO-Logo gehört dem REDAXO-Projekt; es kommt aus dem Core.

## Lizenz

MIT
