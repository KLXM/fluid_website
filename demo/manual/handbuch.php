<?php

/*
 * Handbuch von REDAXO fluid (deutsch). Aufbau: siehe demo/manual.php. Englisch: handbuch.en.php (gleiche Schlüssel, gleiche Reihenfolge).
 * Beschriftungen der Oberfläche wie in lang/de_de.lang von fluid – ändert sich dort etwas, hier nachziehen.
 */

return [
    'eyebrow' => 'REDAXO fluid',
    'title' => 'Das Handbuch.',
    'lead' => 'Alles über REDAXO fluid an einem Ort – vom Installieren über das Bearbeiten auf der Website bis zu eigenen Elementen und Kits. Kurz erklärt, mit Beispielen.',
    'cta_title' => 'Lieber Schritt für Schritt?',
    'cta_text' => 'Die Tutorials führen dich durch einzelne Aufgaben – von der ersten Änderung bis zum eigenen Kit.',
    'cta_button2' => 'Erste Schritte',

    'groups' => [
        'start' => ['eyebrow' => '#start', 'title' => 'Loslegen', 'intro' => 'Was REDAXO fluid ist, welches Paket du brauchst und wie du es installierst.'],
        'redaktion' => ['eyebrow' => '#redaktion', 'title' => 'Inhalte pflegen', 'intro' => 'Für alle, die Texte, Bilder und Seiten pflegen – alles direkt auf der Website.'],
        'gestaltung' => ['eyebrow' => '#gestaltung', 'title' => 'Gestalten', 'intro' => 'Farben, Schriften, Vorlagen und Aufbau der Seiten – ohne eine Zeile CSS.'],
        'website' => ['eyebrow' => '#website', 'title' => 'Die Website einrichten', 'intro' => 'Formulare, News, Daten, Adressen, Suche und Rechte – für Admins einer Website.'],
        'entwicklung' => ['eyebrow' => '#entwicklung', 'title' => 'Entwickeln', 'intro' => 'Eigene Elemente, Kits und Erweiterungen – kleine PHP-Klassen statt großer Konfiguration.'],
    ],

    'chapters' => [

        // ============================================================ Loslegen

        'was-ist-redaxo-fluid' => [
            'title' => 'Was ist REDAXO fluid?', 'icon' => 'sparkle', 'group' => 'start',
            'lead' => 'Bearbeiten direkt auf der Website für REDAXO 6 – die Pakete, die Begriffe und was wofür gedacht ist.',
            'tutorials' => ['erste-schritte', 'die-erste-aenderung'],
            'sections' => [
                ['h' => 'Bearbeiten, wo der Inhalt steht', 'text' => '<p><strong>REDAXO fluid</strong> ist ein AddOn für <a href="https://redaxo.org">REDAXO 6</a>. Wer im Backend angemeldet ist, sieht oben auf der Website eine Leiste und bearbeitet Texte, Bilder und ganze Seiten direkt dort, wo sie stehen – mit Entwurf, Versionen und den Rechten von REDAXO. Der Name „fluid“ hat nichts mit der Template-Engine Fluid von TYPO3 zu tun.</p><p>Alles bleibt REDAXO: Seiten sind Artikel, Elemente sind Module, Rechte sind Rollen. Das Backend funktioniert weiter wie gewohnt – fluid ist eine zweite Tür zu denselben Inhalten.</p>'],
                ['h' => 'Die Pakete', 'text' => '<p>REDAXO fluid besteht aus einem schlanken Kern und einem Paket für ganze Websites. Du wählst, wie viel du brauchst:</p><ul><li><strong>fluid</strong> (<code>klxm/fluid</code>) – der Kern: Bearbeiten auf der Website, Entwurf und Versionen, Seitenbaum, Design-Editor, Kit-System. Ohne Kit bearbeitet fluid die Module und Templates deines Projekts.</li><li><strong>fluid plus</strong> (<code>klxm/fluid_plus</code>) – alles für eine komplette Website ohne eigene Module: das Kit „NativeCSS“ mit rund 30 Elementen, Design-Vorlagen, News, Formulare, Datenlisten, Suche, Glossar, Diagramme, Karten und MCP-Server für KI-Werkzeuge.</li><li><strong>fluid starter</strong> (<code>klxm/fluid_starter</code>) – eine kleine übliche Website als Startpunkt: Start, Leistungen, Über uns, Kontakt, Impressum und Datenschutz.</li><li><strong>Beispiel-Kit Bulma</strong> (<code>klxm/fluid_kit_bulma</code>) – zeigt, wie ein eigenes Kit mit eigenen Elementen aussieht.</li></ul>'],
                ['h' => 'Die wichtigsten Begriffe', 'text' => '<ul><li><strong>Element</strong> – Ein Inhaltsbaustein auf einer Seite: Einstieg, Text, Bild, Karten, Formular … Technisch ein Modul von REDAXO; in der Leiste heißt es „Block“.</li><li><strong>Kit</strong> – Liefert die Elemente, ihre Gestaltung und das Template. fluid plus bringt das Kit „NativeCSS“ mit; eigene Kits erben davon oder sind ganz eigenständig.</li><li><strong>Entwurf (Arbeitsversion)</strong> – Änderungen landen zuerst im Entwurf. Besucher sehen sie erst nach „Veröffentlichen“.</li><li><strong>Abschnitt</strong> – Der Rahmen um ein Element: Hintergrund, Abstände, Sprungmarke, Einblend-Effekt.</li><li><strong>Design</strong> – Farben, Schriften und Formen der ganzen Website oder eines Bereichs – im Design-Editor auf der Seite.</li></ul>'],
                ['note' => '<p><strong>Für wen ist was?</strong> Redakteurinnen und Redakteure arbeiten nur auf der Website. Admins richten Website, Sprachen und Rechte ebenfalls auf der Website ein. Das Backend brauchst du für die Installation, Benutzer und Rollen, den Medienpool und AddOns.</p>'],
            ],
        ],

        'installation-und-einrichtung' => [
            'title' => 'Installation und Einrichtung', 'icon' => 'terminal-window', 'group' => 'start',
            'lead' => 'Mit einem Befehl zur Entwicklungs-Installation – oder fluid in ein bestehendes REDAXO-6-Projekt einbauen.',
            'tutorials' => ['erste-schritte', 'fluid-in-ein-bestehendes-projekt'],
            'sections' => [
                ['h' => 'Das brauchst du', 'text' => '<ul><li><strong>PHP 8.5</strong> mit <code>pdo_mysql</code>, <code>pdo_sqlite</code>, <code>intl</code>, <code>mbstring</code>, <code>fileinfo</code> und <code>gd</code> oder <code>imagick</code> – Mac: Herd oder Homebrew, Windows: Laragon, Linux: Paketverwaltung.</li><li><strong>MySQL 8.4</strong> oder <strong>MariaDB 10.11</strong> (oder neuer).</li><li><strong>git</strong>. Composer 2.9+ lädt das Installationsskript bei Bedarf selbst.</li><li>Optional <strong>ffmpeg</strong> für Web-Fassungen und Standbilder von Videos.</li></ul><p>Prüfen: <code>php -v</code> muss 8.5 zeigen.</p>'],
                ['code' => [['Terminal', 'bash', "curl -fsSLO https://raw.githubusercontent.com/KLXM/fluid/main/install-dev.sh\nbash install-dev.sh meine-seite"]], 'h' => 'Entwicklungs-Installation mit einem Befehl', 'intro' => 'Legt den Ordner „meine-seite“ an: REDAXO 6, YForm 6, fluid plus mit fluid starter. Nach etwa einer Minute stehen Adresse, Benutzer und Passwort im Terminal.'],
                ['h' => 'Varianten', 'text' => '<ul><li><code>bash install-dev.sh meine-seite</code> – fluid plus mit <strong>fluid starter</strong> (Standard)</li><li><code>--empty</code> – fluid plus ohne Inhalte; die Website zeigt „Willkommen bei fluid“ mit „Leere Startseite anlegen“ oder „Mit Beispielseiten starten“</li><li><code>--core</code> – nur der Kern, ohne fluid plus: fluid bearbeitet die Module und Templates des Projekts</li><li><code>--bulma</code> – der Kern mit dem Beispiel-Kit Bulma und seinen Beispielseiten</li><li><code>--db mysql://benutzer:passwort@127.0.0.1:3306/name</code>, <code>--port 8080</code>, <code>--admin name</code>, <code>--no-start</code></li></ul><p>Alle Optionen: <code>bash install-dev.sh --help</code>. Das Skript ist nur für die Entwicklung gedacht, nicht für Server.</p>'],
                ['code' => [['Terminal', 'bash', "cd meine-seite\nphp -S 127.0.0.1:8000 -t public dev-router.php"]], 'h' => 'Später wieder starten', 'intro' => 'Der eingebaute PHP-Server. Mit Herd, Laragon, MAMP oder Apache lässt du stattdessen einen Host auf den Ordner public zeigen.'],
                ['code' => [['Terminal', 'bash', "composer config repositories.yform '{\"type\": \"vcs\", \"url\": \"https://github.com/yakamara/yform\", \"no-api\": true}'\ncomposer require yakamara/yform:6.x-dev@dev klxm/fluid_plus:^1.0@beta\n# oder nur der Kern:\n# composer require klxm/fluid:^1.0@beta\nphp bin/console migrate"]], 'h' => 'In ein bestehendes Projekt', 'intro' => 'Du hast schon ein REDAXO-6-Projekt? fluid und der Texteditor kommen von Packagist, YForm 6 von GitHub.'],
                ['h' => 'Webserver: schöne Adressen', 'text' => '<p>Die Wurzel des Webservers ist immer der Ordner <code>public</code>. Alle Anfragen ohne passende Datei gehen an <code>public/index.php</code>. Das Installationsskript setzt die Regeln selbst. Installierst du per Composer, fehlen sie in <code>public/.htaccess</code> – dann liefern alle Unterseiten 404. Übernimm die <code>.htaccess</code> von yrewrite: Sie bringt auch <code>sitemap.xml</code>, <code>robots.txt</code> und die Bildgrößen mit. Die Statusseite von REDAXO fluid im Backend warnt, wenn die Regeln fehlen, und setzt sie mit einem Klick.</p><p>Domains, Adressen und SEO-Felder kommen von yrewrite 3 (in fluid plus enthalten). Nach der Installation in yrewrite die Domain anlegen.</p>'],
                ['code' => [['Terminal', 'bash', "cp vendor/yakamara/yrewrite/setup/.htaccess public/.htaccess"], ['nginx', 'text', "root /pfad/zum/projekt/public;\nlocation / {\n    try_files \$uri \$uri/ /index.php?\$query_string;\n}"]], 'h' => 'Regeln für Apache und nginx', 'intro' => 'Apache: die Datei von yrewrite kopieren. nginx: alles Unbekannte an index.php geben (Sitemap und Medien siehe README von REDAXO fluid).'],
                ['h' => 'Nach Updates', 'text' => '<p>Nach jedem <code>composer update</code> einmal <code>php bin/console migrate</code> – das aktualisiert Tabellen und kopiert die Assets neu. <code>php bin/console fluid:selftest</code> prüft, ob alles zusammenpasst; dieselbe Prüfung zeigt das Backend unter AddOns → fluid → Status.</p>'],
                ['note' => '<p><strong>Mails:</strong> Formulare und Benachrichtigungen nutzen den Mailer des Cores. Trag <code>MAILER_DSN</code> und <code>REX_MAILER_FROM</code> in <code>.env.local</code> ein – das Installationsskript setzt <code>null://null</code>, dann gehen keine Mails raus.</p>'],
            ],
        ],

        // ============================================================ Inhalte pflegen

        'auf-der-website-bearbeiten' => [
            'title' => 'Auf der Website bearbeiten', 'icon' => 'pencil-simple', 'group' => 'redaktion',
            'lead' => 'Die Leiste, der Bearbeiten-Modus, Texte direkt auf der Seite und alle Felder in der Seitenleiste.',
            'tutorials' => ['die-erste-aenderung'],
            'sections' => [
                ['h' => 'Die Leiste', 'text' => '<p>Bist du im Backend angemeldet und darfst die Seite bearbeiten, steht oben auf der Website die Leiste von fluid. Besucher sehen sie nicht. Von links nach rechts:</p><ul><li><strong>R</strong> – zurück ins Backend</li><li><strong>Seite</strong> mit Name und Status: „Veröffentlicht“, „Ungespeichert“ oder „Entwurf – nicht veröffentlicht“</li><li><strong>Ansehen / Bearbeiten</strong> – der Schalter für den Bearbeiten-Modus</li><li><strong>DE / EN …</strong> – die Sprachen der Seite, wenn es mehrere gibt</li><li>im Bearbeiten-Modus: Rückgängig ↶, Wiederholen ↷, <strong>Speichern</strong> und <strong>Veröffentlichen</strong></li><li><strong>Design</strong> (nur Admins) und <strong>⋯</strong> für alles Weitere: Seiten, Neue Seite, Seiteneinstellungen, Verlauf &amp; Entwürfe, Website, Vorlagen, Abmelden</li></ul><p>Aus dem Backend kommst du über „Auf der Website bearbeiten“ auf der Inhaltsseite eines Artikels direkt in den Bearbeiten-Modus.</p>'],
                ['h' => 'Texte direkt auf der Seite', 'text' => '<p>Im Bearbeiten-Modus klickst du in einen Text und tippst. Bei formatiertem Text schwebt eine schlanke Werkzeugleiste darüber; seltene Werkzeuge stehen hinter „⋯“. Es gibt nur die Formate, die das Kit festlegt – in ihrer echten Optik. Alles andere verwirft der Editor, auch beim Einfügen aus Word.</p><p><strong>Umschalt + Enter</strong> macht einen Zeilenumbruch ohne neuen Absatz. Text in <code>[# … #]</code> ist eine Notiz nur für die Redaktion; ein Klick darauf bietet „Als Text übernehmen“ oder „Notiz löschen“.</p>'],
                ['h' => 'Die Seitenleiste', 'text' => '<p>Fährst du mit der Maus über ein Element, erscheint seine Leiste: Name (zum Ziehen), <strong>Bearbeiten</strong>, ↑ ↓, online/offline, <strong>⋯</strong> und ✕. „Bearbeiten“ öffnet alle Felder in der Seitenleiste – mit Live-Vorschau: Die Seite zeigt jede Änderung sofort.</p><ul><li>Reiter <strong>Inhalt</strong> – die Felder des Elements</li><li>Reiter <strong>Darstellung</strong> – Variante und der Abschnitt: Hintergrund, Abstand oben/unten, Sprungmarke (Anker), Einblend-Effekt</li><li>ganz oben <strong>„Auf der Website sichtbar“</strong> – blendet das Element aus, ohne es zu löschen</li><li><strong>Übernehmen</strong> speichert das Element, <strong>Abbrechen</strong> stellt den alten Stand wieder her</li></ul>'],
                ['h' => 'Speichern', 'text' => '<p>Änderungen direkt im Text sind „Ungespeichert“, bis du auf <strong>Speichern</strong> klickst oder ⌘ S bzw. Strg + S drückst. Willst du die Seite mit ungespeicherten Änderungen verlassen, fragt fluid nach. Bearbeitet jemand anderes dieselbe Seite, steht das in der Leiste; hat er inzwischen gespeichert, fragt fluid vor dem Speichern.</p>'],
                ['h' => 'Tastenkürzel', 'text' => '<ul><li><strong>Speichern bzw. Seitenleiste übernehmen</strong> – Mac ⌘ S · Windows/Linux Strg + S</li><li><strong>Seitenleiste schließen, ohne zu übernehmen</strong> – Mac Esc · Windows/Linux Esc</li><li><strong>Rückgängig / Wiederholen</strong> – Mac ⌘ Z / ⌘ ⇧ Z · Windows/Linux Strg + Z / Strg + Y</li><li><strong>Fett, kursiv, unterstrichen</strong> – Mac ⌘ B, I, U · Windows/Linux Strg + B, I, U</li><li><strong>Link</strong> – Mac ⌘ K · Windows/Linux Strg + K</li><li><strong>Ins Glossar (fluid plus)</strong> – Mac ⌥ G · Windows/Linux Alt + G</li><li><strong>In die Werkzeugleiste des Texteditors</strong> – Mac ⌥ F10 · Windows/Linux Alt + F10</li></ul><p>Außerhalb eines Textes machen Rückgängig und Wiederholen ganze Schritte an Elementen rückgängig.</p>'],
            ],
        ],

        'elemente-einfuegen-und-anordnen' => [
            'title' => 'Elemente einfügen und anordnen', 'icon' => 'squares-four', 'group' => 'redaktion',
            'lead' => 'Neue Elemente wählen, verschieben, verdoppeln, zwischen Seiten kopieren und in Spalten setzen.',
            'tutorials' => ['eine-neue-seite-anlegen'],
            'sections' => [
                ['steps' => [['Plus', 'Mit der Maus über ein Element fahren und unten auf das runde + klicken („Block einfügen“). Auf einer leeren Seite: „+ Ersten Block einfügen“.'], ['Wählen', 'Oben stehen die auf deiner Website häufig verwendeten Elemente, darunter alle nach Gruppe: Kopf, Inhalt, Medien, Layout, Daten, Website. Die Suche filtert über alle.'], ['Ausfüllen', 'Das neue Element öffnet sofort seine Seitenleiste. Felder ausfüllen, „Übernehmen“.']], 'h' => 'Ein Element einfügen'],
                ['h' => 'Verschieben, verdoppeln, kopieren', 'text' => '<ul><li><strong>Verschieben:</strong> am Namen des Elements ziehen – oder ↑ ↓ in seiner Leiste.</li><li><strong>⋯ → Verdoppeln</strong> legt eine Kopie direkt darunter an.</li><li><strong>⋯ → Kopieren</strong> merkt sich das Element; auf dieser oder einer anderen Seite fügst du es über ⋯ → <strong>Einfügen darunter</strong> ein.</li><li><strong>⋯ → Ausschneiden</strong> und dann „Verschieben hierher“ bringt ein Element auf eine andere Seite.</li><li><strong>online/offline</strong> in der Leiste blendet ein Element für Besucher aus.</li><li><strong>✕</strong> löscht es aus dem Entwurf – bis zum Veröffentlichen ist die Live-Seite unverändert.</li></ul>'],
                ['h' => 'Spalten und Abstände', 'text' => '<p>Das Element <strong>Layout</strong> (Gruppe Layout) teilt einen Abschnitt in Spalten. In jede Spalte kommt über „+ Block in diese Spalte“ ein Element. Die Spaltenbreite ziehst du mit der Maus am Greifer; ein Doppelklick setzt sie aufs Raster zurück. Abstände oben und unten eines Abschnitts lassen sich ebenso ziehen.</p><p>Welche Elemente und Varianten es gibt, zeigt die Seite <a href="/elemente">Elemente</a>; Abschnitte und Spalten zum Ausprobieren stehen unter <a href="/abschnitte-spalten">Abschnitte &amp; Spalten</a>.</p>'],
                ['note' => '<p><strong>Gesperrte Elemente</strong> erkennst du am Schloss: Du kannst sie verschieben, aber nicht ändern – das dürfen nur Rollen mit „Blöcke gestalten und sperren“. Elemente mit dem Kürzel <strong>M</strong> sind normale REDAXO-Module; auch sie bearbeitest du auf der Seite.</p>'],
            ],
        ],

        'entwurf-und-versionen' => [
            'title' => 'Entwurf, Veröffentlichen und Versionen', 'icon' => 'arrows-clockwise', 'group' => 'redaktion',
            'lead' => 'Erst im Entwurf arbeiten, dann veröffentlichen – und jeden früheren Stand ansehen, vergleichen und zurückholen.',
            'tutorials' => ['aendern-pruefen-veroeffentlichen'],
            'sections' => [
                ['h' => 'Der Entwurf', 'text' => '<p>Alles, was du speicherst, landet zuerst im <strong>Entwurf</strong> (der Arbeitsversion von REDAXO). Besucher sehen weiter die veröffentlichte Fassung. <strong>Veröffentlichen</strong> bringt den ganzen Entwurf der Seite auf einmal live.</p><ul><li>Im Modus „Ansehen“ schaltest du zwischen <strong>Live</strong> (was Besucher sehen) und <strong>Entwurf</strong> um.</li><li>Verlässt du den Bearbeiten-Modus mit einem Entwurf, fragt fluid: „Veröffentlichen“, „Weiter bearbeiten“ oder „Entwurf ansehen“.</li><li><strong>⋯ → Entwurf verwerfen …</strong> löscht alle Änderungen seit der letzten Veröffentlichung.</li><li>Ohne Freigaberecht speicherst du nur den Entwurf; der Status zeigt „Entwurf – wartet auf Freigabe“, veröffentlichen kann jemand mit Freigaberecht.</li></ul>'],
                ['h' => 'Verlauf und Versionen', 'text' => '<p><strong>⋯ → Verlauf &amp; Entwürfe</strong> zeigt die Versionen der Seite, offene Entwürfe und die Aktivität. <strong>Zeitleiste mit Vorschau öffnen</strong> öffnet die große Ansicht:</p><ul><li>links jeder gespeicherte Stand, nach Tagen sortiert</li><li>rechts die Seite, wie sie damals aussah – am Desktop oder am Handy</li><li><strong>Änderungen hervorheben</strong> markiert neue und geänderte Elemente</li><li><strong>Gegenüberstellen</strong> zeigt die Live-Fassung daneben, beide scrollen gemeinsam</li><li><strong>Wiederherstellen</strong> holt einen Stand in den Entwurf – live wird er erst mit „Veröffentlichen“</li></ul><p>fluid hebt je Seite, Sprache und Fassung bis zu 40 Stände auf.</p>'],
                ['note' => '<p>Die Arbeitsversion schaltest du im Backend unter System → Einstellungen ein. Die Installation mit fluid starter und „Leere Startseite anlegen“ tun das automatisch.</p>'],
            ],
        ],

        'seiten-und-menue' => [
            'title' => 'Seiten und Menü', 'icon' => 'tree-structure', 'group' => 'redaktion',
            'lead' => 'Seiten anlegen, verschieben, aus dem Menü nehmen, als Vorlage speichern – und die Seiteneinstellungen.',
            'tutorials' => ['eine-neue-seite-anlegen'],
            'sections' => [
                ['h' => 'Der Seitenbaum', 'text' => '<p><strong>⋯ → Seiten …</strong> öffnet den Seitenbaum. Seiten ziehst du an ihren Platz oder verschiebst sie mit den Pfeiltasten. Je Seite: online/offline schalten, „Nicht im Menü zeigen“ (die Seite bleibt erreichbar), „Ins Menü aufnehmen“, „Unterseite anlegen“ und löschen. Eine Seite mit Unterseiten löschst du erst, wenn diese verschoben oder gelöscht sind; Startseite und Fehlerseite lassen sich nicht löschen.</p>'],
                ['steps' => [['Titel', 'Den Namen der Seite – daraus entsteht auch ihre Adresse.'], ['Art', '„Menüpunkt“ erscheint in der Navigation, „Seite ohne Menüeintrag“ nicht.'], ['Inhalt', '„Leere Seite“, „Kopie dieser Seite“ oder eine gespeicherte Vorlage.'], ['Ort', 'Unter der aktuellen Seite, auf derselben Ebene oder ganz oben.'], ['Anlegen & bearbeiten', 'Die neue Seite öffnet sich im Bearbeiten-Modus. Sie ist zunächst offline.']], 'h' => 'Neue Seite', 'intro' => '⋯ → Neue Seite … fragt nach fünf Dingen:'],
                ['h' => 'Seiteneinstellungen', 'text' => '<p><strong>⋯ → Seiteneinstellungen …</strong> bündelt alles zur aktuellen Seite: Titel, „Online – für Besucher sichtbar“, Adresse und die Felder für Suchmaschinen und soziale Netzwerke – Titel und Beschreibung für Suchmaschinen, Bild für soziale Netzwerke, „Nicht in Suchmaschinen aufnehmen“, „Nicht in Sitemap und llms.txt“, Weiterleitung und die Art der Seite (schema.org). Mit fluid plus und routes kommen Kurzlinks dazu.</p>'],
                ['h' => 'Vorlagen', 'text' => '<p><strong>⋯ → Als Vorlage speichern …</strong> merkt sich die aktuelle Seite als Ausgangspunkt für neue Seiten, etwa für eine Leistungsseite mit festem Aufbau. Vorlagen liegen in der Kategorie „Seitenvorlagen“, die Besucher nicht sehen. Speichern dürfen Admins und Rollen mit Recht auf diese Kategorie.</p>'],
            ],
        ],

        'bilder-videos-und-dateien' => [
            'title' => 'Bilder, Videos und Dateien', 'icon' => 'image', 'group' => 'redaktion',
            'lead' => 'Medien auswählen und hochladen, den Bildausschnitt an einer Stelle anpassen und Bilder bearbeiten.',
            'tutorials' => ['die-erste-aenderung'],
            'sections' => [
                ['h' => 'Medien auswählen', 'text' => '<p>Bildfelder in der Seitenleiste haben den Knopf <strong>Auswählen</strong>. Er öffnet „Medien auswählen“ mit den Kategorien des Medienpools, einer Suche und <strong>Hochladen</strong> – Dateien lassen sich auch hineinziehen. Hochladen dürfen Rollen mit Rechten für den Medienpool. Der Medienpool selbst bleibt im Backend.</p>'],
                ['h' => 'Bild an dieser Stelle', 'text' => '<p>An jedem Bild auf der Seite steht im Bearbeiten-Modus <strong>Hier anpassen</strong>. Damit stellst du für genau diese Verwendung Effekt, Darstellung, Ausschnitt mit Zoom, Sättigung, Helligkeit und Kontrast ein. Das Bild im Medienpool bleibt unverändert – an anderer Stelle sieht es aus wie vorher.</p>'],
                ['h' => 'Bilder und Videos bearbeiten', 'text' => '<p>Mit dem AddOn <a href="https://github.com/KLXM/image_editor">image_editor</a> (in fluid plus enthalten) schneidest du Bilder zu, drehst und korrigierst sie direkt auf der Website. Diese Änderungen gelten für das Bild im Medienpool, also überall. Mit video_editor bekommen Videos Schnitt, Vorschaubild, Untertitel und Web-Fassung; dafür braucht der Server ffmpeg.</p>'],
                ['note' => '<p><strong>Alternativtexte:</strong> Titel und Beschreibung eines Bildes pflegst du im Medienpool. Ein guter Alternativtext beschreibt, was auf dem Bild wichtig ist – er ist für Menschen, die es nicht sehen.</p>'],
            ],
        ],

        'mehrere-sprachen' => [
            'title' => 'Mehrere Sprachen', 'icon' => 'translate', 'group' => 'redaktion',
            'lead' => 'Sprachen anlegen, Inhalte übernehmen und übersetzen, die Sprachwahl für Besucher.',
            'tutorials' => ['eine-seite-uebersetzen'],
            'sections' => [
                ['h' => 'Sprachen anlegen', 'text' => '<p>Admins legen Sprachen unter <strong>⋯ → Website … → Sprachen</strong> mit „Sprache hinzufügen“ an. Eine neue Sprache ist zunächst offline, bis die Inhalte übersetzt sind. Löschen lässt sich eine Sprache nur im Backend.</p>'],
                ['h' => 'Übersetzen', 'text' => '<p>Sobald es mehrere Sprachen gibt, stehen ihre Kürzel in der Leiste. Ein Klick öffnet dieselbe Seite in der anderen Sprache. Ist sie dort noch leer, bietet fluid <strong>„Inhalt aus … übernehmen“</strong> an: Alle Elemente werden kopiert, du übersetzt Text für Text und veröffentlichst. Dafür braucht die Rolle das Recht „Inhalte kopieren“.</p><p>Bilder, Links und Einstellungen kommen mit; Texte der Website selbst (etwa im Kopf und Fuß) pflegst du unter Website → Sprachen je Sprache.</p>'],
                ['note' => '<p>Die Leiste von fluid spricht die Sprache deines Benutzerprofils – unabhängig von der Sprache der Seite, die du bearbeitest.</p>'],
            ],
        ],

        // ============================================================ Gestalten

        'design-und-vorlagen' => [
            'title' => 'Design und Vorlagen', 'icon' => 'palette', 'group' => 'gestaltung',
            'lead' => 'Der Design-Editor auf der Seite: Vorlagen, Farben, Schriften, Kopf und Fuß – auch je Bereich der Website.',
            'tutorials' => ['das-design-anpassen'],
            'sections' => [
                ['h' => 'Der Design-Editor', 'text' => '<p><strong>Design</strong> in der Leiste (nur Admins) öffnet die Design-Vorlagen und alle Einstellungen des Kits. Ein Klick auf eine Vorlage zeigt sie sofort auf der Seite; „Speichern“ übernimmt sie für die ganze Website. Danach stellst du Einzelnes nach:</p><ul><li><strong>Farben</strong> mit Kontrastprüfung – hell und dunkel</li><li><strong>Schriften</strong> aus allen Google Fonts mit Suche und Live-Vorschau; sie werden bei Bedarf geladen und vom eigenen Server ausgeliefert, nicht von Google</li><li><strong>Formen</strong> wie Rundungen und Schatten</li><li><strong>Kopf und Fuß</strong>: eigener Handlungsaufruf, Dichte „Kompakt“, haftender Kopf</li></ul>'],
                ['h' => 'Stil je Bereich', 'text' => '<p>Eine Seite oder Hauptkategorie kann einen eigenen Stil bekommen – andere Farben, ein eigenes Logo. So sieht auf dieser Website der Bereich „plus“ anders aus als der Rest. Der Bereich erbt alles, was du nicht änderst, vom Design der Website.</p>'],
                ['h' => 'Textformate', 'text' => '<p>Welche Absatz- und Überschriftenstile, Farben, Listen und Buttons der Texteditor anbietet, legt das Kit fest. Das Kit „NativeCSS“ bringt unter anderem große Überschrift, Dachzeile, Hinweis-Boxen und Listen mit Strichen mit – im Editor in ihrer echten Gestaltung.</p>'],
                ['h' => '„Darstellung“ für Besucher', 'text' => '<p>Das Kit „NativeCSS“ hat einen Knopf <strong>Darstellung</strong> für Besucher: Farbschema, Kontrast, Bewegung, Schriftgröße, Lese-Schrift, Textabstände und Fokus-Rahmen. Das ist kein „Barrierefreiheits-Overlay“, sondern eine Ergänzung zu einer barrierearmen Website.</p>'],
                ['note' => '<p>Ein Kit wechseln: <strong>⋯ → Website … → Kit</strong> (sobald mehr als ein Kit installiert ist). Die Inhalte bleiben beim Wechsel erhalten.</p>'],
            ],
        ],

        'abschnitte-spalten-und-elemente' => [
            'title' => 'Abschnitte, Spalten und Elemente', 'icon' => 'layout', 'group' => 'gestaltung',
            'lead' => 'Wie eine Seite aufgebaut ist: Elemente, ihre Varianten, Abschnitte mit Hintergrund und Spalten.',
            'tutorials' => ['eine-neue-seite-anlegen'],
            'sections' => [
                ['h' => 'Elemente und Varianten', 'text' => '<p>Jedes Element hat Felder und oft mehrere <strong>Varianten</strong> – etwa Karten als Raster, gestapelt oder als Querlauf. Die Variante wählst du im Reiter „Darstellung“; die Inhalte bleiben beim Wechsel erhalten. Eine Übersicht aller Elemente des Kits „NativeCSS“ mit Beispielen steht unter <a href="/elemente">Elemente</a>.</p>'],
                ['h' => 'Abschnitte', 'text' => '<p>Jedes Element steht in einem Abschnitt. Im Reiter „Darstellung“ stellst du ein:</p><ul><li><strong>Hintergrund</strong> – z. B. gedämpft, getönt, Akzent, dunkel oder „Fließend“</li><li><strong>Abstand oben / unten</strong> – auch direkt auf der Seite per Greifer</li><li><strong>Sprungmarke (Anker)</strong> – für Links wie <code>/seite#kontakt</code></li><li><strong>Einblend-Effekt</strong> beim Scrollen</li></ul>'],
                ['h' => 'Spalten', 'text' => '<p>Das Element <strong>Layout</strong> legt Spalten an; in jede Spalte kommen eigene Elemente. Die Breiten ziehst du mit der Maus. Alles zum Ausprobieren: <a href="/abschnitte-spalten">Abschnitte &amp; Spalten</a>.</p>'],
            ],
        ],

        // ============================================================ Website einrichten

        'website-einstellungen' => [
            'title' => 'Website-Einstellungen', 'icon' => 'gear-six', 'group' => 'website',
            'lead' => 'Name, Logo, Kontakt, Kopf und Fuß, Recht, Sprachen und Domains – alles unter ⋯ → Website.',
            'tutorials' => ['erste-schritte'],
            'sections' => [
                ['h' => 'Die Reiter', 'text' => '<p><strong>⋯ → Website …</strong> (nur Admins) hat diese Reiter:</p><ul><li><strong>Stammdaten</strong> – Name, Zusatz, Logo</li><li><strong>Kontakt &amp; Zeiten</strong> – Adresse, Telefon, E-Mail, Öffnungszeiten; Elemente wie „Kontakt“ nutzen sie</li><li><strong>Kopf, Fuß &amp; Hinweis</strong> – Handlungsaufruf im Kopf, Texte im Fuß, ein Hinweis-Band oben</li><li><strong>Recht &amp; Suchmaschinen</strong> – Impressum, Datenschutz, Standards für Suchmaschinen</li><li><strong>Redaktion</strong> – z. B. die Bearbeitungssperre, wenn jemand anderes eine Seite bearbeitet</li><li><strong>Kit</strong> – sobald mehrere Kits installiert sind</li><li><strong>Sprachen</strong>, <strong>Websites &amp; Domains</strong>, <strong>Weiterleitungen</strong></li><li>mit fluid plus: <strong>Glossar</strong> und <strong>App &amp; Icon</strong> (Favicon und installierbare Web-App)</li></ul>'],
                ['note' => '<p>Was hier steht, nutzen viele Elemente automatisch – der Name im Kopf, die Kontaktdaten im Fuß, die strukturierten Daten für Suchmaschinen. Einmal pflegen, überall aktuell.</p>'],
            ],
        ],

        'formulare-und-anfragen' => [
            'title' => 'Formulare und Anfragen', 'icon' => 'envelope-simple', 'group' => 'website',
            'lead' => 'Kontaktformulare zusammenklicken, auch in Schritten – gespeichert und per E-Mail, mit Postfach für Anfragen.',
            'tutorials' => ['ein-kontaktformular-bauen'],
            'sections' => [
                ['h' => 'Das Element Formular', 'text' => '<p>Mit fluid plus und YForm baust du Formulare als Element: Felder hinzufügen, Pflichtfelder markieren, Prüfregeln und Datei-Upload. Längere Formulare teilst du in <strong>Schritte</strong>. Eingaben werden gespeichert und/oder per E-Mail verschickt, mit Bestätigung für die Absenderin. Schlägt die Mail fehl, geht keine Eingabe verloren.</p>'],
                ['h' => 'Anfragen', 'text' => '<p><strong>⋯ → Anfragen …</strong> ist das Postfach: alle eingegangenen Formulare zum Lesen und Abhaken – auf der Website, ohne Backend.</p>'],
                ['note' => '<p>Damit Mails ankommen, muss der Mailer eingerichtet sein (<code>MAILER_DSN</code> und <code>REX_MAILER_FROM</code> in <code>.env.local</code>). Ohne YForm gibt es keine Formulare – der Rest von fluid plus läuft trotzdem.</p>'],
            ],
        ],

        'news-und-datenlisten' => [
            'title' => 'News und Datenlisten', 'icon' => 'newspaper', 'group' => 'website',
            'lead' => 'News als Seiten oder Datensätze, Termine, Projekte und Listen mit eigener Adresse je Eintrag.',
            'tutorials' => ['news-einrichten'],
            'sections' => [
                ['h' => 'News', 'text' => '<p>News gibt es auf zwei Wegen: als <strong>Seiten</strong> unter einer Übersichtsseite oder als <strong>Datensätze</strong> in einer YForm-Tabelle. Beide zeigen Datum, Autor und Schlagworte, sortiert nach Datum, mit RSS. Das Element <strong>Beiträge</strong> listet sie als Karten oder Liste, mit Blättern und Schlagwort-Filter; „Neuer Beitrag“ steht direkt in der Übersicht. Beispiele: <a href="/neuigkeiten">News</a> (Seiten) und <a href="/news-tabelle">News als Datensätze</a>.</p>'],
                ['h' => 'Datenlisten', 'text' => '<p>Das Element <strong>Datenliste</strong> zeigt die Einträge einer YForm-Tabelle als Karten, Liste oder sortierbare Tabelle – mit eigener Adresse je Eintrag, Suchfeld für Besucher und Listen-Vorlagen. Termine bekommen „In den Kalender“ (.ics), Einträge können als Unterpunkte im Menü stehen. Beispiele unter <a href="/daten">Daten</a>.</p>'],
                ['h' => 'Datensätze auf der Website bearbeiten', 'text' => '<p>Angemeldete Redakteure bearbeiten Einträge direkt in der Liste oder auf ihrer Detailseite. Tabellen mit dem Feld „Fluid-Blöcke“ haben Inhalte aus Elementen – wie eine Seite, nur als Datensatz.</p>'],
            ],
        ],

        'adressen-seo-und-domains' => [
            'title' => 'Adressen, SEO und Domains', 'icon' => 'globe', 'group' => 'website',
            'lead' => 'Schöne Adressen, Titel und Beschreibung, mehrere Domains, Weiterleitungen, Kurzlinks und llms.txt.',
            'tutorials' => ['live-gehen'],
            'sections' => [
                ['h' => 'yrewrite und routes', 'text' => '<p>Adressen, Domains, SEO-Felder und Sitemap kommen von <a href="https://github.com/yakamara/yrewrite">yrewrite</a> 3. fluid plus bringt dazu <a href="/addon-routes">routes</a> mit: llms.txt und Markdown-Fassungen der Seiten für KI, Kurzlinks, Weiterleitungen mit Platzhaltern und 410, ein 404-Protokoll, IndexNow und Hinweise zur Optimierung.</p>'],
                ['h' => 'SEO & KI', 'text' => '<p><strong>⋯ → SEO &amp; KI …</strong> prüft die aktuelle Seite oder die ganze Website und sortiert Hinweise nach „Offen“, „Tipps“ und „Gut“, mit einer Punktzahl bis 100. Titel, Beschreibung und Bild für soziale Netzwerke trägst du in den Seiteneinstellungen ein.</p>'],
                ['h' => 'Mehrere Domains', 'text' => '<p>Unter Website → <strong>Websites &amp; Domains</strong> gibt es je Domain einen eigenen Startpunkt im Seitenbaum, ein eigenes Menü und auf Wunsch ein eigenes Design. Mit routes meldest du dich einmal an und wechselst per „Domain wechseln“ zwischen allen Domains.</p>'],
                ['h' => 'App & Icon', 'text' => '<p>Favicon, App-Icons und die installierbare Web-App kommen vom AddOn <a href="https://github.com/KLXM/webapp">webapp</a>: Icon hochladen, Name und Farbe wählen – fluid erzeugt alle Größen und das Manifest.</p>'],
            ],
        ],

        'suche-glossar-karten-und-mehr' => [
            'title' => 'Suche, Glossar, Karten und mehr', 'icon' => 'magnifying-glass', 'group' => 'website',
            'lead' => 'Was fluid plus sonst noch mitbringt: Suche, Glossar, Diagramme, Karten, Video und KI-Werkzeuge.',
            'tutorials' => [],
            'sections' => [
                ['h' => 'Suche', 'text' => '<p>Das AddOn <a href="/addon-search">search</a> findet nur, was öffentlich auf der Website steht – mit Tippfehler-Toleranz und Treffern beim Tippen. Es liest die Elemente von fluid und die Felder normaler Module. Die Suchseite legst du unter Website fest.</p>'],
                ['h' => 'Glossar', 'text' => '<p>Mit <a href="/addon-glossary">glossary</a> erklärt die Website Fachbegriffe im Text. Begriff markieren, <strong>Alt + G</strong> – schon steht er im Glossar. Gepflegt wird unter ⋯ → Glossar.</p>'],
                ['h' => 'Diagramme, Karten, Video', 'text' => '<ul><li><a href="/diagramme">Diagramme</a> mit ECharts – Daten als Tabelle eingeben oder aus einer Quelle</li><li><a href="/karten">Karten</a> mit <a href="/addon-maps">maps</a> – ohne Cookies, alles über den eigenen Server</li><li><a href="/video">Video &amp; Audio</a> – Player mit Kapiteln, Untertiteln, Playlist und Transkript</li></ul>'],
                ['h' => 'KI-Werkzeuge (MCP)', 'text' => '<p>fluid plus bringt einen MCP-Server mit (Endpunkt <code>/fluid-mcp</code>). Eingeschaltet und mit Zugangsschlüsseln versehen wird er im Backend unter fluid plus → MCP. Damit lesen und bearbeiten KI-Assistenten die Website mit denselben Regeln wie der Editor.</p>'],
            ],
        ],

        'rollen-und-rechte' => [
            'title' => 'Rollen und Rechte', 'icon' => 'shield-check', 'group' => 'website',
            'lead' => 'Wer was darf: Rollen von REDAXO gelten auf der Website genauso wie im Backend.',
            'tutorials' => [],
            'sections' => [
                ['h' => 'Rechte wie im Backend', 'text' => '<p>Benutzer und Rollen legst du im Backend an. Sie gelten auf der Website unverändert:</p><ul><li><strong>Kategorien</strong> – welche Seiten jemand bearbeiten darf</li><li><strong>Module</strong> – welche Elemente jemand einfügen und ändern darf</li><li><strong>Optionen</strong> – z. B. „Veröffentlichen (Liveversion)“, „Blöcke verschieben“, „Blöcke online/offline schalten“, „Inhalte kopieren“, „Artikel anlegen“</li></ul>'],
                ['h' => 'Gestaltung in zwei Stufen', 'text' => '<p>fluid ergänzt zwei Optionen: <strong>„fluid: Blöcke gestalten“</strong> erlaubt den Reiter Abschnitt (Hintergrund, Abstände …); <strong>„fluid: Blöcke gestalten und sperren“</strong> erlaubt zusätzlich, Elemente zu sperren. Design und Website-Einstellungen bleiben Admins vorbehalten.</p>'],
                ['note' => '<p><strong>Tipp:</strong> Eine Rolle „Redaktion“ mit Rechten auf die Inhaltsseiten, allen Elementen und ohne „Veröffentlichen“ – dann gibt eine zweite Person frei. Der Status zeigt dann „Entwurf – wartet auf Freigabe“.</p>'],
            ],
        ],

        // ============================================================ Entwickeln

        'eigene-elemente' => [
            'title' => 'Eigene Elemente', 'icon' => 'code', 'group' => 'entwicklung',
            'lead' => 'Ein Element ist eine kleine PHP-Klasse: Felder als Attribute, Ausgabe in output() – Seitenleiste, Vorschau und Speichern erledigt fluid.',
            'tutorials' => ['das-erste-eigene-element'],
            'sections' => [
                ['h' => 'Aufbau', 'text' => '<p>Ein Element ist ein Modul des Cores mit einer anderen Basisklasse. <code>#[AsModule]</code> meldet es an, <code>#[AsFluidBlock]</code> gibt Symbol, Gruppe und Varianten. Die Felder sind Eigenschaften mit Feld-Attributen. <code>$this-&gt;edit(\'feld\')</code> macht ein Feld direkt auf der Seite bearbeitbar. Die Klasse liegt irgendwo unter <code>src/</code> deines Projekts oder AddOns; nach dem Anlegen einmal <code>php bin/console cache:clear</code>.</p>'],
                ['code' => [['src/Block/Teaser.php', 'php', "<?php\n\nnamespace Project\\Block;\n\nuse Klxm\\Fluid\\Field\\AsFluidBlock;\nuse Klxm\\Fluid\\Field\\Text;\nuse Klxm\\Fluid\\Field\\Textarea;\nuse Klxm\\FluidPlus\\Kit\\Native\\FluidBlock;\nuse Redaxo\\Core\\Content\\AsModule;\n\nuse function Redaxo\\Core\\View\\escape;\n\n#[AsModule('fluid.teaser', 'Teaser')]\n#[AsFluidBlock(icon: 'star', group: 'Inhalt')]\nfinal class Teaser extends FluidBlock\n{\n    #[Text('Überschrift', required: true)]\n    public string \$title = '';\n\n    #[Textarea('Text')]\n    public string \$text = '';\n\n    public function output(): string\n    {\n        return '<div class=\"wrap\"><h2' . \$this->edit('title') . '>' . escape(\$this->title) . '</h2>'\n            . '<p' . \$this->edit('text', 'lines') . '>' . nl2br(escape(\$this->text), false) . '</p></div>';\n    }\n}"]], 'h' => 'Ein Element mit fluid plus', 'intro' => 'Erbt von FluidBlock des Kits „NativeCSS“. Ohne fluid plus erbst du von BlockModule und gibst in kit() das Kit an.'],
                ['h' => 'Felder', 'text' => '<p>Die Feld-Attribute in <code>Klxm\\Fluid\\Field</code> heißen wie die des Cores und können etwas mehr (<code>width: \'half\'</code>, nur für bestimmte <code>variants</code>):</p><ul><li><code>Text</code>, <code>Textarea</code>, <code>Email</code>, <code>Url</code>, <code>Number</code>, <code>Checkbox</code> (Schalter, <code>bool</code>), <code>Choice</code></li><li><code>DatePicker</code>, <code>TimePicker</code>, <code>DateTimePicker</code>, <code>ArticlePicker</code>, <code>MediaPicker</code></li><li><code>Collection</code> – eine Liste von Einträgen mit eigener kleiner Klasse (<code>item:</code>)</li><li>nur in fluid: <code>RichText</code> (formatierter Text), <code>Link</code>, <code>Icon</code>, <code>Geo</code>, <code>Hotspots</code>, <code>YFormTable</code>, <code>YFormForm</code></li><li>Marker: <code>Design</code> (Feld im Reiter Darstellung), <code>VisibleIf</code> (nur zeigen, wenn …), <code>Fieldset</code> des Cores für Abschnitte</li></ul><p>Gespeichert wird jedes Feld in der JSON-Spalte des Slices unter seinem Namen in snake_case.</p>'],
                ['h' => 'Bearbeiten auf der Seite', 'text' => '<ul><li><code>$this-&gt;edit(\'title\')</code> – einzeiliger Text</li><li><code>$this-&gt;edit(\'text\', \'lines\')</code> – mehrzeilig</li><li><code>$this-&gt;edit(\'text\', \'rich\')</code> – formatierter Text mit dem Texteditor</li><li><code>$this-&gt;edit("items.$i.title")</code> – ein Feld in einer Liste</li></ul><p>Varianten fragst du mit <code>$this-&gt;context()-&gt;variant()</code> ab. Statt <code>output()</code> kann das Kit eine View-Datei <code>views/{typ}.php</code> liefern.</p>'],
                ['note' => '<p>Prüfen: <code>php bin/console fluid:selftest</code>. Damit Redakteure das Element sehen, braucht ihre Rolle das Modulrecht für den Schlüssel (<code>fluid.teaser</code>). Mehr in der <a href="https://github.com/KLXM/fluid/blob/main/docs/entwickler.md">Entwickler-Referenz</a>.</p>'],
            ],
        ],

        'module-und-templates' => [
            'title' => 'Module und Templates mit fluid', 'icon' => 'puzzle-piece', 'group' => 'entwicklung',
            'lead' => 'Normale REDAXO-Module laufen mit – und jedes Template funktioniert. Was du für Elemente und Design ergänzt.',
            'tutorials' => ['fluid-in-ein-bestehendes-projekt'],
            'sections' => [
                ['h' => 'Normale Module', 'text' => '<p>Ein Modul des Cores mit Feld-Attributen zeigt fluid ohne Änderung in der Seitenleiste. Nicht leere Text-, Textarea- und Editor-Felder werden sogar direkt auf der Seite bearbeitbar, wenn ihr Wert unverändert in der Ausgabe steht. Module mit eigenem <code>input()</code> öffnen das Formular des Cores. Im Auswahldialog stehen sie in der Gruppe „REDAXO-Module“. Beispiel und Vergleich: <a href="/native-module">Native Module</a>.</p>'],
                ['h' => 'Vom Modul zum Element', 'text' => '<p>Aus einem Modul wird ein Element, wenn es von <code>FluidBlock</code> (bzw. <code>BlockModule</code>) erbt, <code>#[AsFluidBlock]</code> trägt und in der Ausgabe <code>$this-&gt;edit()</code> nutzt. Dann gibt es Varianten, Abschnitte, Kits und Bearbeiten in Spalten. Alles Schritt für Schritt: <a href="/vom-modul-zum-element">Vom Modul zum Element</a>.</p>'],
                ['code' => [['template.php', 'php', "<!doctype html>\n<html <?= \\Klxm\\Fluid\\KitHead::htmlAttributes() ?>>\n<head>\n    <?= \\Klxm\\Fluid\\KitHead::render() ?>\n</head>\n<body>\n    <?= \$this->getArticle() ?>\n</body>\n</html>"]], 'h' => 'Eigenes Template', 'intro' => 'Bearbeiten und normale Module gehen mit jedem Template. Für Elemente und Design von fluid kommen zwei Zeilen dazu: Titel, SEO, Styles und Skripte des Kits.'],
                ['code' => [['template.php', 'php', "use Klxm\\Nav\\Nav;\nuse Klxm\\Nav\\NavItem;\n\necho '<ul>' . new Nav(depth: 1)->walk(static fn (NavItem \$item, Closure \$children): string\n    => '<li><a href=\"' . escape(\$item->url) . '\">' . escape(\$item->label) . '</a>'\n    . (\$item->hasChildren() ? '<ul>' . \$children() . '</ul>' : '') . '</li>') . '</ul>';"]], 'h' => 'Navigation', 'intro' => 'fluid plus baut sein Menü mit klxm/nav – im eigenen Template genauso nutzbar. Je Domain beginnt das Menü bei ihrem Startpunkt.'],
            ],
        ],

        'eigenes-kit-bauen' => [
            'title' => 'Ein eigenes Kit bauen', 'icon' => 'cube', 'group' => 'entwicklung',
            'lead' => 'Eigene Gestaltung mit eigenem CSS-Framework: vom Kit, das nur Farben ändert, bis zum Kit mit eigenen Elementen.',
            'tutorials' => ['ein-eigenes-kit'],
            'sections' => [
                ['h' => 'Was ein Kit ist', 'text' => '<p>Ein Kit liefert Elemente, Views, CSS, Design-Einstellungen und das Template. Es ist eine Klasse mit <code>#[AsFluidKit]</code>; Methoden musst du keine schreiben. Daneben liegt <code>kit.php</code> mit den Einstellungen des Design-Editors und den Textformaten. Ein Kit kann vom Kit „NativeCSS“ erben (<code>parent: \'native\'</code>) und nur CSS, Views oder Template ersetzen – oder ganz eigenständig sein wie das Beispiel-Kit Bulma.</p>'],
                ['code' => [['Terminal', 'bash', "php bin/console fluid:kit:create nature --label=\"Nature\" --view=hero,cards --template"]], 'h' => 'Gerüst anlegen', 'intro' => 'Legt src/Kit/Nature/ an: Kit-Klasse, kit.php, assets/css/kit.css, die Views hero und cards und ein Template. Ohne --parent erbt das Kit von „native“.'],
                ['code' => [['src/Kit/GaertnereiKit.php', 'php', "#[AsFluidKit('gaertnerei', 'Gärtnerei')]\nfinal class GaertnereiKit extends Kit {}"]], 'h' => 'Das kleinste Kit', 'intro' => 'Eine leere Klasse und eine kit.php mit Farben für den Design-Editor – mehr braucht ein Kit ohne eigene Elemente nicht.'],
                ['h' => 'Auswahl und Verteilung', 'text' => '<ul><li>Admins wählen das Kit unter ⋯ → Website → Kit. Die Inhalte bleiben beim Wechsel.</li><li>Je Domain ein anderes Kit: über den Extension Point <code>FLUID_KIT</code>.</li><li>Als Composer-Paket muss ein Kit ein AddOn sein (<code>"type": "redaxo-addon"</code>), damit REDAXO es findet.</li></ul><p>Das vollständige Beispiel mit zwölf Elementen und der Anleitung „Eigenes Kit in acht Schritten“: <a href="https://bulma.fluid.klxm.de/">bulma.fluid.klxm.de</a>, Code auf <a href="https://github.com/KLXM/fluid_kit_bulma">GitHub</a>. Mehr zum Kit-System: <a href="/eigenes-kit">Eigenes Kit</a>.</p>'],
            ],
        ],

        'erweitern-fuer-addons' => [
            'title' => 'Erweitern: Schnittstellen für AddOns', 'icon' => 'plug', 'group' => 'entwicklung',
            'lead' => 'Eigene Dialoge, Panels, Feldtypen, Inhalts-Sets und API-Aktionen – angemeldet über Attribute wie im Core.',
            'tutorials' => [],
            'sections' => [
                ['h' => 'Attribute', 'text' => '<ul><li><code>#[AsFluidDialog]</code> – eigener Dialog, z. B. an Bildern (Knopf in der Leiste des Elements)</li><li><code>#[AsFluidPanel]</code> – eigenes Panel in den Seiteneinstellungen, auf Basis eines <code>MetaSchema</code> des Cores</li><li><code>#[AsFluidFieldType]</code> – Feldtyp eines anderen AddOns in der Seitenleiste (Beispiel: data_picker)</li><li><code>#[AsFluidApi]</code> – eigene Aktion für den Editor, im Browser mit <code>await window.fluid.api(\'x.y\', data)</code></li><li><code>#[AsFluidDemo]</code> – eigenes Inhalts-Set für <code>fluid:demo --set=…</code> (so kommen fluid starter und diese Website)</li><li><code>#[AsFluidSelfTest]</code> – eigene Prüfungen für <code>fluid:selftest</code></li></ul>'],
                ['code' => [['src/Project.php', 'php', "// Kit je Domain\nExtension::register('FLUID_KIT', static fn (ExtensionPoint \$ep) =>\n    'shop.example.org' === Request::server('HTTP_HOST', 'string', '') ? 'nature' : \$ep->subject);\n\n// Design-Editor für alle ausblenden\nExtension::register('FLUID_EDITOR_CONFIG', static fn (ExtensionPoint \$ep): array =>\n    ['design' => null] + (array) \$ep->subject);"]], 'h' => 'Extension Points', 'intro' => 'An allen wichtigen Stellen: FLUID_BLOCK_DEFINITION, FLUID_BLOCK_VIEW, FLUID_SETTINGS_SCHEMA, FLUID_EDITOR_CONFIG, FLUID_KIT, FLUID_PAGE_SETTINGS und mehr. Zwei Beispiele für boot() im Projekt:'],
                ['note' => '<p>Die Regel für AddOns, die fluid nur optional nutzen: Dateien, die von fluid-Klassen erben, beginnen mit <code>if (!class_exists(FluidBlock::class)) { return; }</code>. Die vollständige Liste steht in der <a href="https://github.com/KLXM/fluid/blob/main/docs/erweiterungs-api.md">Erweiterungs-API</a>; Beispiele unter <a href="/erweitern">Erweitern</a>.</p>'],
            ],
        ],

        'konsole-und-betrieb' => [
            'title' => 'Konsole und Betrieb', 'icon' => 'terminal-window', 'group' => 'entwicklung',
            'lead' => 'Die Befehle von fluid, Updates, Selbsttest und häufige Probleme.',
            'tutorials' => ['live-gehen'],
            'sections' => [
                ['h' => 'Befehle', 'text' => '<ul><li><code>fluid:demo</code> – Inhalts-Sets anlegen: <code>--set=starter</code>, <code>--page=slug</code> für einzelne Seiten, <code>--update</code> füllt bestehende Seiten neu, <code>--lang=en</code> legt die Übersetzung an, <code>--media</code> holt die Bilder</li><li><code>fluid:kit:create &lt;key&gt;</code> – Gerüst für ein Kit (<code>--label</code>, <code>--parent</code>, <code>--view</code>, <code>--template</code>)</li><li><code>fluid:selftest</code> – prüft Einrichtung, Elemente und Erweiterungen</li><li><code>fluid:upgrade:defaults</code> – neue Standardwerte in bestehende Elemente übernehmen (läuft bei <code>migrate</code> mit)</li><li><code>fluid:upgrade:slices</code> – alte Datenbanken (Spalten <code>value1</code> …) in die JSON-Spalte des Cores übernehmen</li><li><code>fluid:kit:ncss-update</code> (fluid plus) – NativeCSS im Kit aktualisieren</li></ul>'],
                ['h' => 'Häufige Probleme', 'text' => '<ul><li><strong>„PHP … ist zu alt“</strong> – REDAXO 6 braucht PHP 8.5: <code>PHP=/pfad/zu/php8.5 bash install-dev.sh meine-seite</code></li><li><strong>Die Website hat keine Farben und Schriften</strong> – Der Webserver zeigt nicht auf <code>public</code>.</li><li><strong>Unterseiten liefern 404, die Startseite geht</strong> – Die Rewrite-Regeln fehlen (siehe Installation).</li><li><strong>Nach <code>composer update</code> sieht etwas alt aus</strong> – <code>php bin/console migrate</code> kopiert die Assets neu.</li><li><strong>Passwort vergessen</strong> – <code>php bin/console user:set-password admin</code></li></ul>'],
            ],
        ],
    ],
];
