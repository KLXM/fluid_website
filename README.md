# fluid_website – content of fluid.klxm.de

**REDAXO 6 AddOn :: The content of the website [fluid.klxm.de](https://fluid.klxm.de): pages, images and translations.**

A website project, not a building block: fluid, fluid plus and the other addons do not need it. It is public so the
server can fetch it without credentials and everybody can see how the website is built.

For a website of your own: [fluid_starter](https://github.com/KLXM/fluid_starter) (small ordinary website) or the
example kit [fluid_kit_bulma](https://github.com/KLXM/fluid_kit_bulma).

## Content

- `demo/pages.php` – all pages (German), `demo/pages.en.php` – English texts (German → English)
- `demo/media/` – images, videos, subtitles; titles and alt texts in `src/WebsiteDemo.php`
- `src/Places/` – maps example: table "Orte (Beispiel)" (`rex_yf_place`, with YForm), data sources
  `fluid_website_places`/`_en`, profile `fluid_website.places`, PDF "Directions" (endpoint `fluid_website_pdf`, with klxm/pdf)
- `src/Picks/` – element "Selected places" (with klxm/data_picker)
- `src/FluidVersion.php` – placeholder `{fluid-version}` in the output
- `assets/brand/` – wordmarks and icons (OFL licences of the fonts), `tools/` – wordmarks (`wordmark.py`) and
  trailer (`video/trailer.mjs`, Playwright + ffmpeg; access only via `SITE`, `LOGIN_USER`, `LOGIN_PASS`)
- `docs/website-konzept.md` – concept of the website (German)

## Create and update

```bash
php bin/console fluid:demo --set=website --media --design=redaxo   # empty installation
php bin/console fluid:demo --set=website --page=start,plus --update # refill pages
php bin/console fluid:demo --set=website --lang=en --page=start      # English version
php bin/console fluid-website:places                                  # sample places for maps (--reset)
php bin/console fluid-website:brand                                   # look: kit, wordmark, favicon (--keep-design, --plus)
php bin/console fluid-website:restructure                             # reorder menu (idempotent)
```

## License

MIT
