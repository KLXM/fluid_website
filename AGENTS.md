# AGENTS.md – fluid_website

Inhalte der Website fluid.klxm.de. Ein Website-Projekt, kein Baustein für andere.

- `demo/pages.php` (deutsch) und `demo/pages.en.php` (deutsch → englisch) – beide gleich halten.
- `demo/media/` – Bilder, Videos, Untertitel; Titel und Alternativtexte in `src/WebsiteDemo.php` (`MEDIA_TEXTS`).
- `src/WebsiteDemo.php` – `#[AsFluidDemo('website')]`; Befehle in README.de.md.
- Verlangt fluid plus (Elemente) und fluid_demo (Orte, Versionsanzeige, Besucher-Demo).
- Aussagen über REDAXO 6 nur, wenn sie im Code des Cores (Branch 6.x) nachprüfbar sind.
- Kommentare und Commits englisch, Website-Texte deutsch mit englischer Übersetzung.
- Ausspielen: Skill `fluid-deploy` im Arbeitsordner (Server holt das Paket per Composer von GitHub).
