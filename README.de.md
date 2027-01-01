# fluid_website – Inhalte von fluid.klxm.de

**REDAXO 6 AddOn :: Die Inhalte der Website [fluid.klxm.de](https://fluid.klxm.de): Seiten, Bilder und Übersetzungen.**

Ein Website-Projekt, kein Baustein: fluid, fluid plus und die anderen AddOns brauchen es nicht. Es liegt öffentlich,
damit der Server es ohne Zugangsdaten holen kann und jeder sieht, wie die Website gebaut ist.

Für eine eigene Website: [fluid_starter](https://github.com/KLXM/fluid_starter) (kleine übliche Website) oder das
Beispiel-Kit [fluid_kit_bulma](https://github.com/KLXM/fluid_kit_bulma).

## Inhalt

- `demo/pages.php` – alle Seiten (deutsch), `demo/pages.en.php` – englische Texte (deutsch → englisch)
- `demo/media/` – Bilder, Videos, Untertitel; Titel und Alternativtexte in `src/WebsiteDemo.php`

## Anlegen und aktualisieren

```bash
php bin/console fluid:demo --set=website --media --design=redaxo   # leere Installation
php bin/console fluid:demo --set=website --page=start,plus --update # Seiten neu füllen
php bin/console fluid:demo --set=website --lang=en --page=start      # englische Fassung
```

## Herkunft der Medien

- Kurzfilm, Untertitel, Kapitel und Musik (`ncss-*`) aus der Demo von [NativeCSS](https://github.com/skerbis/nativecss) –
  für NativeCSS erzeugt (gerenderte Szenen, synthetisierte Musik, eigene Untertitel), MIT, © Thomas Skerbis / KLXM Crossmedia
- Foto Wohnzimmer: Curtis Adams, [Pexels](https://www.pexels.com/photo/empty-living-room-6835103/) (Pexels-Lizenz), „Vorher“ flau bearbeitet
- Screenshots: © KLXM Crossmedia (MIT)
- Das REDAXO-Logo gehört dem REDAXO-Projekt; es kommt aus dem Core.

## Lizenz

MIT
