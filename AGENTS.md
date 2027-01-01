# AGENTS.md – fluid_website

Inhalte der Website fluid.klxm.de. Ein Website-Projekt, kein Baustein für andere.

- `demo/pages.php` (deutsch) und `demo/pages.en.php` (deutsch → englisch) – beide gleich halten.
- `demo/manual.php` baut Erste Schritte, Handbuch und Tutorials aus `demo/manual/handbuch.php`, `tutorials.php` und den `.en.php`-Fassungen (gleiche Reihenfolge, englisch wird nach Position zugeordnet). Seitentitel müssen eindeutig sein.
- `demo/media/` – Bilder, Videos, Untertitel; Titel und Alternativtexte in `src/WebsiteDemo.php` (`MEDIA_TEXTS`).
- `src/WebsiteDemo.php` – `#[AsFluidDemo('website')]`; Befehle in README.de.md.
- Verlangt fluid plus (Elemente); optional YForm, klxm/maps, klxm/pdf, klxm/data_picker (Orte-Beispiel).
- `src/Places/`, `src/Picks/`, `src/FluidVersion.php`, `src/Console/` (`fluid-website:brand|places|restructure`),
  `assets/brand/`, `tools/` – Texte in `lang/` (Schlüssel `fluid_website_*`, beide Sprachen pflegen).
- Aussagen über REDAXO 6 nur, wenn sie im Code des Cores (Branch 6.x) nachprüfbar sind.
- Kommentare und Commits englisch, Website-Texte deutsch mit englischer Übersetzung.
- Ausspielen: Skill `fluid-deploy` im Arbeitsordner (Server holt das Paket per Composer von GitHub).
