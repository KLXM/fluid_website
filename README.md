# fluid_website – content of fluid.klxm.de

**REDAXO 6 AddOn :: The content of the website [fluid.klxm.de](https://fluid.klxm.de): pages, images and translations.**

A website project, not a building block: fluid, fluid plus and the other addons do not need it. It is public so the
server can fetch it without credentials and everybody can see how the website is built.

For a website of your own: [fluid_starter](https://github.com/KLXM/fluid_starter) (small ordinary website) or the
example kit [fluid_kit_bulma](https://github.com/KLXM/fluid_kit_bulma).

## Content

- `demo/pages.php` – all pages (German), `demo/pages.en.php` – English texts (German → English)
- `demo/media/` – images, videos, subtitles; titles and alt texts in `src/WebsiteDemo.php`

## Create and update

```bash
php bin/console fluid:demo --set=website --media --design=redaxo   # empty installation
php bin/console fluid:demo --set=website --page=start,plus --update # refill pages
php bin/console fluid:demo --set=website --lang=en --page=start      # English version
```

## License

MIT
