<?php

/*
 * Tutorials von REDAXO fluid (deutsch). Aufbau: siehe demo/manual.php. Englisch: tutorials.en.php (gleiche Schlüssel, gleiche Reihenfolge).
 * 'top' => true: Seite in der obersten Menüebene statt unter „Tutorials“ (Erste Schritte).
 */

return [
    'eyebrow' => 'REDAXO fluid',
    'title' => 'Tutorials.',
    'lead' => 'Schritt für Schritt durch einzelne Aufgaben – mit Ziel, Voraussetzungen, Code und den typischen Stolpersteinen.',
    'cta_title' => 'Nachschlagen statt nachmachen?',
    'cta_text' => 'Im Handbuch steht alles zu einem Thema an einem Ort – zum Lesen und Nachschlagen.',
    'cta_button2' => 'Erste Schritte',

    'tracks' => [
        'website' => ['title' => 'Eine Website bauen', 'for' => 'Für Einsteiger und Admins', 'lead' => 'Von der Installation bis zur fertigen Website im Netz – ohne eigene Module.'],
        'redaktion' => ['title' => 'Inhalte pflegen', 'for' => 'Für die Redaktion', 'lead' => 'Die tägliche Arbeit auf der Website in wenigen Minuten.'],
        'entwicklung' => ['title' => 'Entwickeln', 'for' => 'Für Entwicklerinnen und Entwickler', 'lead' => 'Eigene Elemente, eigene Kits und fluid in bestehenden Projekten.'],
    ],

    'tutorials' => [

        // ============================================================ Website bauen

        'erste-schritte' => [
            'title' => 'Erste Schritte', 'top' => true, 'track' => 'website', 'level' => 'Einstieg', 'minutes' => 15, 'icon' => 'rocket',
            'summary' => 'In 15 Minuten von null zur eigenen Website mit fluid starter – installieren, anmelden, ändern, veröffentlichen.',
            'goal' => 'Eine lauffähige Website mit REDAXO 6 und fluid plus auf deinem Rechner, die du direkt auf der Seite bearbeitest.',
            'needs' => ['PHP 8.5 und MySQL 8.4 oder MariaDB 10.11', 'git und ein Terminal', 'etwa 15 Minuten'],
            'result' => 'fluid starter läuft unter http://127.0.0.1:8000/ – mit Start, Leistungen, Über uns, Kontakt, Impressum und Datenschutz, bereit für deine Inhalte.',
            'steps' => [
                ['title' => 'Voraussetzungen prüfen', 'text' => '<p>Öffne ein Terminal und prüfe PHP: <code>php -v</code> muss <strong>8.5</strong> zeigen. Auf dem Mac bekommst du PHP 8.5 mit Herd oder <code>brew install php</code>, unter Windows mit Laragon. MySQL oder MariaDB bringen Herd, Laragon und MAMP mit; sonst hilft DBngin. <code>git --version</code> sollte eine Version ausgeben. Composer lädt das Skript selbst, wenn es fehlt.</p>', 'code' => [['Terminal', 'bash', "php -v\ngit --version"]]],
                ['title' => 'Installieren', 'text' => '<p>Wechsle in den Ordner, in dem die Website entstehen soll, lade das Installationsskript und starte es. Es legt den Ordner <code>meine-seite</code> an, installiert REDAXO 6, YForm 6, fluid plus und fluid starter und startet einen Server. Kann es sich nicht mit <code>root</code> ohne Passwort verbinden, fragt es nach der Datenbank.</p>', 'code' => [['Terminal', 'bash', "curl -fsSLO https://raw.githubusercontent.com/KLXM/fluid/main/install-dev.sh\nbash install-dev.sh meine-seite\n\n# mit eigener Datenbank:\n# bash install-dev.sh meine-seite --db mysql://root:geheim@127.0.0.1:3306/meine_seite"]]],
                ['title' => 'Passwort notieren', 'text' => '<p>Nach etwa einer Minute stehen im Terminal die Adressen der Website und des Backends, der Benutzer <code>admin</code> und ein erzeugtes Passwort. <strong>Notier dir das Passwort</strong> – es wird nirgends gespeichert. Der Server läuft jetzt; <code>Strg + C</code> beendet ihn.</p>'],
                ['title' => 'Anmelden', 'text' => '<p>Öffne <code>http://127.0.0.1:8000/redaxo/</code> und melde dich mit <code>admin</code> und deinem Passwort an. Klick oben im Backend auf den Namen der Website – oder öffne <code>http://127.0.0.1:8000/</code>. Weil du angemeldet bist, steht oben auf der Website die Leiste von fluid.</p>'],
                ['title' => 'Den ersten Text ändern', 'text' => '<p>Klick in der Leiste auf <strong>Bearbeiten</strong>. Klick in die große Überschrift der Startseite und tippe den Namen deiner Firma oder deines Projekts. Der Status in der Leiste springt auf „Ungespeichert“. Klick auf <strong>Speichern</strong> (oder ⌘ S / Strg + S).</p>'],
                ['title' => 'Name und Kontakt eintragen', 'text' => '<p>Öffne <strong>⋯ → Website …</strong>. Im Reiter <strong>Stammdaten</strong> trägst du Name und Logo ein, unter <strong>Kontakt &amp; Zeiten</strong> Adresse, Telefon, E-Mail und Öffnungszeiten. Kopf, Fuß und das Element „Kontakt“ übernehmen die Angaben automatisch.</p>'],
                ['title' => 'Ein Design wählen', 'text' => '<p>Klick in der Leiste auf <strong>Design</strong>. Probier die Vorlagen durch – jede zeigt sich sofort auf der Seite. Gefällt dir eine, klick auf <strong>Speichern</strong>. Farben und Schriften passt du danach in den Gruppen „Farben“ und „Typografie“ an.</p>'],
                ['title' => 'Veröffentlichen', 'text' => '<p>Deine Änderungen stehen bisher im Entwurf. Besucher sehen noch die alte Fassung – probier es in einem privaten Fenster aus. Klick auf <strong>Veröffentlichen</strong>: Jetzt ist die Startseite live.</p>'],
                ['title' => 'Später weitermachen', 'text' => '<p>Den Server startest du später im Ordner der Website neu. Mit Herd, Laragon, MAMP oder Apache lässt du stattdessen einen Host auf den Ordner <code>public</code> zeigen.</p>', 'code' => [['Terminal', 'bash', "cd meine-seite\nphp -S 127.0.0.1:8000 -t public dev-router.php"]]],
            ],
            'tips' => ['Die Seite <strong>So ist diese Website gebaut</strong> (nicht im Menü) erklärt, welche Elemente fluid starter nutzt – und wie du sie änderst.', 'Impressum und Datenschutz enthalten Platzhalter. Ersetz sie, bevor die Website online geht.', 'Ganz ohne Inhalte starten: <code>--empty</code>. Nur der Kern für eigene Module: <code>--core</code>. Ein eigenes Kit zum Ansehen: <code>--bulma</code>.'],
            'pitfalls' => ['„PHP … ist zu alt“: Gib die richtige PHP-Version an – <code>PHP=/pfad/zu/php8.5 bash install-dev.sh meine-seite</code>.', '„Keine Verbindung zur Datenbank“: MAMP nutzt z. B. Port 8889 und root/root – <code>--db mysql://root:root@127.0.0.1:8889/meine_seite</code>.', 'Die Website hat keine Farben: Der Server zeigt nicht auf <code>public</code> – beim PHP-Server <code>-t public</code> nicht vergessen.', 'Passwort vergessen: <code>php bin/console user:set-password admin</code>.'],
            'manual' => ['installation-und-einrichtung', 'auf-der-website-bearbeiten', 'website-einstellungen'],
        ],

        'das-design-anpassen' => [
            'title' => 'Das Design anpassen', 'track' => 'website', 'level' => 'Einstieg', 'minutes' => 10, 'icon' => 'palette',
            'summary' => 'Eine Vorlage wählen, Farben und Schriften einstellen, Kopf und Fuß gestalten – und einem Bereich einen eigenen Stil geben.',
            'goal' => 'Deine Website sieht nach dir aus: eigene Farben, eigene Schrift, passender Kopf und Fuß.',
            'needs' => ['Eine Website mit fluid plus (z. B. aus „Erste Schritte“)', 'Ein Konto mit Admin-Rechten'],
            'result' => 'Ein gespeichertes Design für die ganze Website und – wenn du magst – ein eigener Stil für einen Bereich.',
            'steps' => [
                ['title' => 'Design öffnen', 'text' => '<p>Auf der Website in der Leiste auf <strong>Design</strong> klicken. Oben stehen die <strong>Vorlagen</strong>, darunter die Gruppen Farben, Typografie, Form &amp; Raum, Kopf &amp; Fuß und Bewegung &amp; Farbschema.</p>'],
                ['title' => 'Eine Vorlage wählen', 'text' => '<p>Klick nacheinander auf die Vorlagen – etwa „Handwerk · Terrakotta“, „Kanzlei · Nachtblau &amp; Serife“ oder „Gesundheit · Klar &amp; barrierearm“. Jede zeigt sich sofort. Die passendste ist dein Ausgangspunkt.</p>'],
                ['title' => 'Farben einstellen', 'text' => '<p>In <strong>Farben</strong> änderst du Akzent, Überschriften, Hintergrund und mehr – jeweils mit einem Wert für das helle und das dunkle Farbschema. Die Anzeige <strong>Kontrast prüfen</strong> warnt, wenn Text schlecht lesbar wird.</p>'],
                ['title' => 'Schriften wählen', 'text' => '<p>In <strong>Typografie</strong> wählst du Schriften für Fließtext und Überschriften. <strong>Weitere Schriften suchen …</strong> durchsucht alle Google Fonts mit Vorschau. Die gewählte Schrift kommt vom eigenen Server – Besucher laden nichts bei Google.</p>'],
                ['title' => 'Kopf und Fuß', 'text' => '<p>In <strong>Kopf &amp; Fuß</strong> legst du Aufbau und Verhalten fest: Leiste, zentriert oder Seitenleiste; beim Scrollen sichtbar oder ausblenden; Fuß mit Spalten oder großem Schriftzug. Den Button im Kopf und die Texte im Fuß pflegst du unter ⋯ → Website → Kopf, Fuß &amp; Hinweis.</p>'],
                ['title' => 'Speichern', 'text' => '<p><strong>Speichern</strong> übernimmt das Design für die ganze Website – sofort live, ohne Veröffentlichen.</p>'],
                ['title' => 'Einen Bereich anders gestalten', 'text' => '<p>Öffne eine Seite des Bereichs und dann <strong>Design</strong>. Stell oben <strong>Gilt für</strong> auf „Bereich … mit allen Seiten“ (oder „Nur diese Seite“). Jetzt änderst du Farben und Logo nur dort; alles andere erbt der Bereich. „Eigenen Stil entfernen“ setzt ihn zurück.</p>'],
            ],
            'tips' => ['Besucher können selbst nachstellen: Der Knopf <strong>Darstellung</strong> (Website → Kopf, Fuß &amp; Hinweis) bietet Farbschema, Kontrast, Schriftgröße und mehr.', 'Eine Vorlage ist nur der Anfang: Nach dem Wählen darfst du alles ändern.'],
            'pitfalls' => ['„Design“ fehlt in der Leiste? Dann hat dein Konto keine Admin-Rechte.', 'Sehr helle Akzentfarben auf weißem Grund fallen in der Kontrastprüfung durch – dann lieber „Akzent kräftig“ für Text nutzen.'],
            'manual' => ['design-und-vorlagen'],
        ],

        'ein-kontaktformular-bauen' => [
            'title' => 'Ein Kontaktformular bauen', 'track' => 'website', 'level' => 'Grundlagen', 'minutes' => 15, 'icon' => 'envelope-simple',
            'summary' => 'Ein Formular zusammenklicken, Mails einrichten und Anfragen im Postfach auf der Website lesen.',
            'goal' => 'Besucher schreiben dir über ein Formular; du bekommst eine Mail und siehst jede Anfrage im Postfach.',
            'needs' => ['Eine Website mit fluid plus und YForm', 'Zugang zu einem Mail-Server (SMTP) für den Versand'],
            'result' => 'Ein Formular auf der Kontaktseite, Bestätigung an die Absender, Anfragen unter ⋯ → Anfragen.',
            'steps' => [
                ['title' => 'Mailversand einrichten', 'text' => '<p>Trag in <code>.env.local</code> im Projektordner den Mailer ein. Ohne diese Angaben speichert das Formular, verschickt aber keine Mails.</p>', 'code' => [['.env.local', 'env', "MAILER_DSN=smtp://benutzer:passwort@smtp.example.org:587\nREX_MAILER_FROM=website@example.org"]]],
                ['title' => 'Element einfügen', 'text' => '<p>Öffne die Kontaktseite, klick auf <strong>Bearbeiten</strong>, dann unter einem Element auf <strong>+</strong> und wähl <strong>Formular</strong> (Gruppe Daten).</p>'],
                ['title' => 'Felder anlegen', 'text' => '<p>Unter <strong>Felder des eigenen Formulars</strong> legst du die Felder an: Textzeile „Name“, E-Mail „E-Mail“, Textzeile oder Hinweistext für die Nachricht, ein Häkchen für die Datenschutzerklärung. Markier Pflichtfelder. Ein Feld <strong>— Neuer Schritt —</strong> teilt lange Formulare in Schritte.</p>'],
                ['title' => 'Was nach dem Absenden passiert', 'text' => '<p>Bei <strong>Nach dem Absenden</strong> wählst du „Speichern und per E-Mail senden“. Trag unter <strong>E-Mail an</strong> deine Adresse ein und einen Betreff. Schalte <strong>Bestätigung an den Absender</strong> ein, wenn Besucher eine Kopie bekommen sollen, und schreib den <strong>Text nach dem Absenden</strong>.</p>'],
                ['title' => 'Übernehmen und veröffentlichen', 'text' => '<p><strong>Übernehmen</strong>, dann <strong>Veröffentlichen</strong>. Öffne die Seite in einem privaten Fenster und schick dir selbst eine Anfrage.</p>'],
                ['title' => 'Anfragen lesen', 'text' => '<p>Zurück auf der Website (angemeldet): <strong>⋯ → Anfragen …</strong> zeigt alle Eingänge. Auch wenn eine Mail nicht rausging, ist die Anfrage hier gespeichert.</p>'],
            ],
            'tips' => ['Das Element „Kontakt“ zeigt Adresse, Zeiten und Karte aus den Website-Einstellungen – daneben passt ein Formular gut in ein Layout mit zwei Spalten.', 'Eigene YForm-Tabelle als Ziel: „Speichern in“ wählen – Felder mit gleichem Namen werden übernommen.'],
            'pitfalls' => ['Das Formular zeigt „E-Mail-Empfänger fehlt“: Bei „E-Mail an“ steht keine Adresse.', 'Es kommen keine Mails: <code>MAILER_DSN</code> fehlt oder ist <code>null://null</code> (so setzt es das Installationsskript).', 'Kein Element „Formular“ in der Auswahl: YForm ist nicht installiert.'],
            'manual' => ['formulare-und-anfragen'],
        ],

        'news-einrichten' => [
            'title' => 'News einrichten', 'track' => 'website', 'level' => 'Grundlagen', 'minutes' => 10, 'icon' => 'newspaper',
            'summary' => 'Einen News-Bereich anlegen, Beiträge schreiben und sie auf der Startseite zeigen.',
            'goal' => 'Aktuelle Beiträge mit Datum, Autor und Schlagworten – als Übersicht, auf der Startseite und als RSS.',
            'needs' => ['Eine Website mit fluid plus'],
            'result' => 'Eine Seite „News“ mit Beiträgen, die neuesten drei auf der Startseite.',
            'steps' => [
                ['title' => 'Übersichtsseite anlegen', 'text' => '<p><strong>⋯ → Neue Seite …</strong>, Titel „News“, Art „Menüpunkt“, Inhalt „Leere Seite“, <strong>Anlegen &amp; bearbeiten</strong>.</p>'],
                ['title' => 'Zum News-Bereich machen', 'text' => '<p><strong>⋯ → Seiteneinstellungen …</strong>, im Panel <strong>News</strong> das Häkchen <strong>News-Bereich – Unterseiten sind Beiträge</strong> setzen und speichern.</p>'],
                ['title' => 'Beiträge zeigen', 'text' => '<p>Auf der Seite „News“ das Element <strong>Beiträge</strong> einfügen. Stell <strong>Beiträge je Seite</strong> ein, schalte <strong>Blättern</strong> und <strong>Schlagworte zum Filtern zeigen</strong> ein.</p>'],
                ['title' => 'Den ersten Beitrag schreiben', 'text' => '<p>In der Übersicht steht für angemeldete Redakteure <strong>Neuer Beitrag</strong>. Titel eingeben, Text und Bild einfügen. Im Panel <strong>Beitrag</strong> der Seiteneinstellungen setzt du Datum, Autor und Schlagworte (mit Komma getrennt).</p>'],
                ['title' => 'Auf der Startseite zeigen', 'text' => '<p>Auf der Startseite ebenfalls <strong>Beiträge</strong> einfügen, Variante „Karten“, höchstens 3, mit Link „Alle Beiträge“ auf die News-Seite.</p>'],
                ['title' => 'Veröffentlichen', 'text' => '<p>Beitrag, News-Seite und Startseite veröffentlichen. Der RSS-Feed steht unter der Adresse der News-Seite mit <code>?feed=rss</code>.</p>'],
            ],
            'tips' => ['News als <strong>Datensätze</strong> statt Seiten: Die YForm-Tabelle „News“ ist nach <code>migrate</code> schon da – Beispiel unter <a href="/news-tabelle">News als Datensätze</a>.', 'Ein Datum in der Zukunft plant einen Beitrag bei Datensätzen vor.'],
            'pitfalls' => ['Die Übersicht bleibt leer: Der Beitrag ist noch offline oder nicht veröffentlicht.', 'Beiträge erscheinen im Menü: Nimm sie im Seitenbaum mit „Nicht im Menü zeigen“ heraus.'],
            'manual' => ['news-und-datenlisten'],
        ],

        'live-gehen' => [
            'title' => 'Live gehen', 'track' => 'website', 'level' => 'Fortgeschritten', 'minutes' => 45, 'icon' => 'globe',
            'summary' => 'Die Website vom eigenen Rechner auf einen Server bringen – mit Domain, Mail und schönen Adressen.',
            'goal' => 'Deine Website läuft unter deiner Domain, Formulare verschicken Mails, Suchmaschinen finden die Sitemap.',
            'needs' => ['Einen Server oder Webspace mit PHP 8.5, MySQL/MariaDB, SSH und Composer', 'Eine Domain, die auf den Server zeigt', 'Die Website aus „Erste Schritte“ (lokal fertig)'],
            'result' => 'Die Website ist online; lokal entwickelst du weiter und spielst Updates mit Composer ein.',
            'steps' => [
                ['title' => 'Projekt in Git', 'text' => '<p>Leg das Projekt in ein Git-Repository. <code>vendor/</code>, <code>var/</code> und <code>.env.local</code> gehören nicht hinein – die Vorlage von REDAXO 6 bringt eine passende <code>.gitignore</code> mit.</p>'],
                ['title' => 'Auf den Server', 'text' => '<p>Klon das Projekt auf den Server und installiere die Pakete ohne Entwicklungswerkzeuge.</p>', 'code' => [['Terminal (Server)', 'bash', "git clone git@example.org:meine-seite.git\ncd meine-seite\ncomposer install --no-dev --optimize-autoloader"]]],
                ['title' => 'Wurzel auf public', 'text' => '<p>Stell die Wurzel der Domain auf den Ordner <code>public</code> (in Plesk: Hosting-Einstellungen → Dokumentenstamm). Für Apache brauchen die Regeln für schöne Adressen in <code>public/.htaccess</code> – siehe Handbuch, Installation.</p>'],
                ['title' => 'Datenbank und Zugang', 'text' => '<p>Leg auf dem Server eine Datenbank an und übertrage die lokale mit einem Dump. Die Zugangsdaten stehen in <code>.env.local</code> auf dem Server – nie im Repository.</p>', 'code' => [['.env.local (Server)', 'env', "DATABASE_URL=mysql://benutzer:passwort@127.0.0.1:3306/meine_seite\nMAILER_DSN=smtp://benutzer:passwort@smtp.example.org:587\nREX_MAILER_FROM=website@example.org"]]],
                ['title' => 'Medien übertragen', 'text' => '<p>Kopiere <code>public/media/</code> von deinem Rechner auf den Server, etwa mit <code>rsync</code>.</p>', 'code' => [['Terminal (lokal)', 'bash', 'rsync -av public/media/ benutzer@example.org:meine-seite/public/media/']]],
                ['title' => 'Migrieren und prüfen', 'text' => '<p>Auf dem Server einmal migrieren, den Cache leeren und den Selbsttest laufen lassen.</p>', 'code' => [['Terminal (Server)', 'bash', "php bin/console migrate\nphp bin/console cache:clear\nphp bin/console fluid:selftest"]]],
                ['title' => 'Domain in yrewrite', 'text' => '<p>Im Backend unter yrewrite die Domain eintragen (ohne <code>http</code>, z. B. <code>www.example.org</code>) und den Startartikel wählen. Danach antworten Sitemap und robots.txt unter der Domain.</p>'],
                ['title' => 'Updates einspielen', 'text' => '<p>Lokal <code>composer update</code>, testen, committen. Auf dem Server <code>git pull</code>, <code>composer install --no-dev</code>, <code>php bin/console migrate</code>. Vorher immer eine Sicherung von Datenbank und Medien.</p>'],
            ],
            'tips' => ['Das Installationsskript ist nur für die Entwicklung – auf dem Server nutzt du Composer direkt.', 'Nach dem Umzug einmal alle Adressen der Sitemap aufrufen: Jede sollte 200 liefern.'],
            'pitfalls' => ['Die lokale Datenbank nie über eine Live-Datenbank kopieren, in der schon Anfragen oder Änderungen stehen – erst sichern.', 'Unterseiten liefern 404: Rewrite-Regeln fehlen oder die Wurzel zeigt nicht auf <code>public</code>.', 'Keine Farben und Schriften: <code>php bin/console migrate</code> vergessen – es kopiert die Assets.'],
            'manual' => ['installation-und-einrichtung', 'adressen-seo-und-domains', 'konsole-und-betrieb'],
        ],

        // ============================================================ Redaktion

        'die-erste-aenderung' => [
            'title' => 'Die erste Änderung auf der Seite', 'track' => 'redaktion', 'level' => 'Einstieg', 'minutes' => 5, 'icon' => 'pencil-simple',
            'summary' => 'Anmelden, Bearbeiten, Text ändern, Bild tauschen, speichern – die tägliche Arbeit in fünf Minuten.',
            'goal' => 'Du änderst einen Text und ein Bild auf einer Seite und speicherst es im Entwurf.',
            'needs' => ['Ein Konto für die Website (bekommst du von der Administration)'],
            'result' => 'Die Seite ist geändert und im Entwurf gespeichert – bereit zum Veröffentlichen.',
            'steps' => [
                ['title' => 'Anmelden', 'text' => '<p>Öffne die Adresse der Website mit <code>/redaxo/</code> am Ende, melde dich an und klick oben auf den Namen der Website. Die Leiste von fluid erscheint.</p>'],
                ['title' => 'Bearbeiten einschalten', 'text' => '<p>In der Leiste auf <strong>Bearbeiten</strong>. Fährst du jetzt mit der Maus über die Seite, zeigt jedes Element einen Rahmen und seine Leiste.</p>'],
                ['title' => 'Text ändern', 'text' => '<p>Klick in einen Text und tippe. Markierst du Text, erscheint die Werkzeugleiste für Fett, Link, Liste und die Formate des Designs.</p>'],
                ['title' => 'Bild tauschen', 'text' => '<p>Klick in der Leiste des Elements auf <strong>Bearbeiten</strong>. In der Seitenleiste beim Bild auf <strong>Auswählen</strong>, ein Bild wählen oder <strong>Hochladen</strong>. Die Seite zeigt es sofort. <strong>Übernehmen</strong>.</p>'],
                ['title' => 'Ausschnitt anpassen', 'text' => '<p>Sitzt das Motiv nicht richtig, klick am Bild auf <strong>Hier anpassen</strong> und zieh den Ausschnitt zurecht. Das gilt nur für diese Stelle.</p>'],
                ['title' => 'Speichern', 'text' => '<p><strong>Speichern</strong> (⌘ S / Strg + S). Der Status zeigt „Entwurf – nicht veröffentlicht“: Besucher sehen noch die alte Fassung.</p>'],
            ],
            'tips' => ['Vertippt? ⌘ Z / Strg + Z macht es rückgängig – außerhalb eines Textes sogar ganze Schritte an Elementen.', 'Notizen für Kolleginnen: <code>[# bitte prüfen #]</code> im Text sehen nur angemeldete Redakteure.'],
            'pitfalls' => ['Keine Leiste zu sehen: Du bist nicht angemeldet oder hast keine Rechte für diese Seite.', 'Die Änderung ist für Besucher nicht sichtbar: Sie steht im Entwurf – weiter mit „Ändern, prüfen, veröffentlichen“.'],
            'manual' => ['auf-der-website-bearbeiten', 'bilder-videos-und-dateien'],
        ],

        'eine-neue-seite-anlegen' => [
            'title' => 'Eine neue Seite anlegen', 'track' => 'redaktion', 'level' => 'Einstieg', 'minutes' => 10, 'icon' => 'tree-structure',
            'summary' => 'Seite anlegen, mit Elementen füllen, ins Menü einordnen und online schalten.',
            'goal' => 'Eine neue Seite mit Einstieg, Text und Bild, die im Menü an der richtigen Stelle steht.',
            'needs' => ['Ein Konto mit dem Recht, Seiten anzulegen'],
            'result' => 'Eine veröffentlichte Seite im Menü.',
            'steps' => [
                ['title' => 'Neue Seite', 'text' => '<p><strong>⋯ → Neue Seite …</strong>: Titel eingeben, Art „Menüpunkt“, Inhalt „Leere Seite“ (oder eine Vorlage), Ort wählen, <strong>Anlegen &amp; bearbeiten</strong>. Die Seite ist zunächst offline.</p>'],
                ['title' => 'Einstieg einfügen', 'text' => '<p>Auf der leeren Seite <strong>+ Ersten Block einfügen</strong> → <strong>Einstieg (Hero)</strong>. Überschrift und Text eintragen, <strong>Übernehmen</strong>.</p>'],
                ['title' => 'Weitere Elemente', 'text' => '<p>Unter dem Einstieg mit <strong>+</strong> z. B. <strong>Text + Bild</strong> und <strong>Fragen &amp; Antworten</strong> einfügen. Die Reihenfolge änderst du durch Ziehen am Namen des Elements oder mit ↑ ↓.</p>'],
                ['title' => 'Aussehen des Abschnitts', 'text' => '<p>Im Reiter <strong>Darstellung</strong> eines Elements wählst du Variante und Hintergrund. Abwechselnde Hintergründe gliedern lange Seiten.</p>'],
                ['title' => 'Einordnen', 'text' => '<p><strong>⋯ → Seiten …</strong> öffnet den Seitenbaum. Zieh die Seite an ihre Stelle. Soll sie nicht ins Menü: „Nicht im Menü zeigen“.</p>'],
                ['title' => 'Online und veröffentlichen', 'text' => '<p>Im Seitenbaum „online schalten“ (oder in den Seiteneinstellungen „Online – für Besucher sichtbar“), dann <strong>Veröffentlichen</strong>.</p>'],
            ],
            'tips' => ['Seiten mit festem Aufbau (z. B. je Leistung eine Seite): einmal bauen, <strong>⋯ → Als Vorlage speichern</strong>, danach mit Inhalt „Vorlage“ anlegen.', 'Titel und Beschreibung für Suchmaschinen gleich mit pflegen: ⋯ → Seiteneinstellungen.'],
            'pitfalls' => ['Die Seite fehlt im Menü: Sie ist noch offline oder „Nicht im Menü zeigen“ ist gesetzt.', 'Element fehlt in der Auswahl: Deine Rolle hat kein Recht dafür – frag die Administration.'],
            'manual' => ['seiten-und-menue', 'elemente-einfuegen-und-anordnen', 'abschnitte-spalten-und-elemente'],
        ],

        'aendern-pruefen-veroeffentlichen' => [
            'title' => 'Ändern, prüfen, veröffentlichen', 'track' => 'redaktion', 'level' => 'Grundlagen', 'minutes' => 10, 'icon' => 'arrows-clockwise',
            'summary' => 'Mit dem Entwurf arbeiten, Änderungen vergleichen, freigeben – und einen alten Stand zurückholen.',
            'goal' => 'Du weißt jederzeit, was live ist und was nur im Entwurf steht, und kannst jeden früheren Stand wiederherstellen.',
            'needs' => ['Eine Seite mit gespeichertem Entwurf (z. B. aus „Die erste Änderung auf der Seite“)'],
            'result' => 'Eine geprüfte, veröffentlichte Seite – und das Wissen, wie du einen Fehler rückgängig machst.',
            'steps' => [
                ['title' => 'Live und Entwurf vergleichen', 'text' => '<p>Schalte in der Leiste auf <strong>Ansehen</strong>. Mit <strong>Live</strong> und <strong>Entwurf</strong> wechselst du zwischen dem, was Besucher sehen, und deiner Arbeitsfassung.</p>'],
                ['title' => 'Änderungen hervorheben', 'text' => '<p><strong>⋯ → Verlauf &amp; Entwürfe …</strong> → <strong>Zeitleiste mit Vorschau öffnen</strong>. <strong>Änderungen hervorheben</strong> markiert, was neu oder anders ist; <strong>Gegenüberstellen</strong> zeigt Live daneben.</p>'],
                ['title' => 'Am Handy prüfen', 'text' => '<p>In der Zeitleiste auf <strong>Mobil</strong> umschalten – so siehst du die Seite in schmaler Breite.</p>'],
                ['title' => 'Veröffentlichen', 'text' => '<p>Passt alles: <strong>Veröffentlichen</strong>. Der ganze Entwurf der Seite geht auf einmal live. Hast du kein Freigaberecht, steht im Status „Entwurf – wartet auf Freigabe“ – dann veröffentlicht jemand mit Freigaberecht.</p>'],
                ['title' => 'Einen alten Stand zurückholen', 'text' => '<p>Ein Fehler ist live gegangen? Zeitleiste öffnen, den Stand vor der Änderung wählen, <strong>Wiederherstellen</strong>. Er landet im Entwurf; mit <strong>Veröffentlichen</strong> ist er wieder live.</p>'],
                ['title' => 'Entwurf verwerfen', 'text' => '<p>Willst du alle ungespeicherten Ideen loswerden: <strong>⋯ → Entwurf verwerfen …</strong> – zurück zur veröffentlichten Fassung.</p>'],
            ],
            'tips' => ['Veröffentlichen gilt je Seite. Hast du mehrere Seiten geändert, veröffentliche jede.', 'Je Seite und Sprache hebt fluid bis zu 40 Stände auf.'],
            'pitfalls' => ['„Inzwischen von … gespeichert“: Jemand anderes hat die Seite geändert. Lies erst nach, bevor du „Trotzdem speichern“ wählst.'],
            'manual' => ['entwurf-und-versionen'],
        ],

        'eine-seite-uebersetzen' => [
            'title' => 'Eine Seite übersetzen', 'track' => 'redaktion', 'level' => 'Grundlagen', 'minutes' => 15, 'icon' => 'translate',
            'summary' => 'Eine zweite Sprache anlegen, Inhalte übernehmen, übersetzen und für Besucher freischalten.',
            'goal' => 'Deine Startseite gibt es auf Deutsch und Englisch, Besucher wechseln die Sprache im Menü.',
            'needs' => ['Admin-Rechte für das Anlegen der Sprache', 'Das Recht „Inhalte kopieren“'],
            'result' => 'Eine übersetzte, veröffentlichte Seite in der zweiten Sprache.',
            'steps' => [
                ['title' => 'Sprache anlegen', 'text' => '<p><strong>⋯ → Website … → Sprachen</strong> → <strong>Sprache hinzufügen</strong>, z. B. Englisch (<code>en</code>). Sie ist zunächst offline.</p>'],
                ['title' => 'In die Sprache wechseln', 'text' => '<p>In der Leiste erscheinen jetzt die Kürzel <strong>DE</strong> und <strong>EN</strong>. Klick auf <strong>EN</strong> – die Seite ist dort noch leer.</p>'],
                ['title' => 'Inhalt übernehmen', 'text' => '<p>Klick auf <strong>Inhalt aus DE übernehmen</strong>. Alle Elemente werden kopiert – mit Bildern, Links und Einstellungen.</p>'],
                ['title' => 'Übersetzen', 'text' => '<p>Geh Text für Text durch und übersetze direkt auf der Seite. Felder, die nicht sichtbar sind (z. B. Alternativtexte, Button-Beschriftungen), findest du in der Seitenleiste.</p>'],
                ['title' => 'Texte der Website', 'text' => '<p>Kopf, Fuß und feste Texte der Website übersetzt du unter ⋯ → Website → Sprachen je Sprache.</p>'],
                ['title' => 'Veröffentlichen und freischalten', 'text' => '<p><strong>Veröffentlichen</strong>. Sind die wichtigsten Seiten übersetzt, schalte die Sprache unter Website → Sprachen online – dann sehen Besucher die Sprachwahl.</p>'],
            ],
            'tips' => ['Übersetze zuerst die Seiten im Hauptmenü – Unterseiten können folgen.', 'Die Leiste bleibt in der Sprache deines Profils, egal welche Sprache du bearbeitest.'],
            'pitfalls' => ['„Inhalt aus … übernehmen“ fehlt: Die Seite hat in dieser Sprache schon Elemente – oder dir fehlt das Recht „Inhalte kopieren“.'],
            'manual' => ['mehrere-sprachen'],
        ],

        // ============================================================ Entwickeln

        'das-erste-eigene-element' => [
            'title' => 'Das erste eigene Element', 'track' => 'entwicklung', 'level' => 'Grundlagen', 'minutes' => 20, 'icon' => 'code',
            'summary' => 'Eine PHP-Klasse mit Feldern als Attributen – und fertig ist ein Element mit Seitenleiste, Vorschau und Bearbeiten auf der Seite.',
            'goal' => 'Ein eigenes Element „Teaser“ mit Überschrift, Text, Bild und zwei Varianten, das Redakteure auf der Seite bearbeiten.',
            'needs' => ['Eine Installation mit fluid plus (z. B. aus „Erste Schritte“)', 'Grundkenntnisse in PHP'],
            'result' => 'Das Element „Teaser“ in der Auswahl, mit Seitenleiste, Live-Vorschau und Bearbeiten direkt im Text.',
            'steps' => [
                ['title' => 'Die Klasse anlegen', 'text' => '<p>Leg im Projekt die Datei <code>src/Block/Teaser.php</code> an. <code>#[AsModule]</code> meldet das Modul an (Schlüssel und Name), <code>#[AsFluidBlock]</code> gibt Symbol und Gruppe in der Auswahl.</p>', 'code' => [['src/Block/Teaser.php', 'php', "<?php\n\nnamespace Project\\Block;\n\nuse Klxm\\Fluid\\Field\\AsFluidBlock;\nuse Klxm\\Fluid\\Field\\Text;\nuse Klxm\\Fluid\\Field\\Textarea;\nuse Klxm\\FluidPlus\\Kit\\Native\\FluidBlock;\nuse Redaxo\\Core\\Content\\AsModule;\n\nuse function Redaxo\\Core\\View\\escape;\n\n#[AsModule('fluid.teaser', 'Teaser')]\n#[AsFluidBlock(icon: 'star', group: 'Inhalt')]\nfinal class Teaser extends FluidBlock\n{\n    #[Text('Überschrift', required: true)]\n    public string \$title = '';\n\n    #[Textarea('Text')]\n    public string \$text = '';\n\n    public function output(): string\n    {\n        return '<div class=\"wrap\"><h2' . \$this->edit('title') . '>' . escape(\$this->title) . '</h2>'\n            . '<p' . \$this->edit('text', 'lines') . '>' . nl2br(escape(\$this->text), false) . '</p></div>';\n    }\n}"]]],
                ['title' => 'Anmelden lassen', 'text' => '<p>REDAXO findet die Klasse selbst. Leer einmal den Cache und prüf mit dem Selbsttest, ob das Element sauber ausgibt.</p>', 'code' => [['Terminal', 'bash', "php bin/console cache:clear\nphp bin/console fluid:selftest"]]],
                ['title' => 'Ausprobieren', 'text' => '<p>Auf der Website <strong>Bearbeiten</strong>, <strong>+</strong> und in der Gruppe Inhalt <strong>Teaser</strong> wählen. Die Seitenleiste zeigt beide Felder; Überschrift und Text kannst du auch direkt auf der Seite tippen – das macht <code>$this-&gt;edit()</code>.</p>'],
                ['title' => 'Ein Bild dazu', 'text' => '<p>Ergänze ein Bildfeld. <code>MediaPicker</code> liefert ein Medium des Core-Medienpools; für die Ausgabe baust du die Adresse über den Media Manager oder nutzt ein Bild-Element des Kits als Vorbild.</p>', 'code' => [['src/Block/Teaser.php', 'php', "use Klxm\\Fluid\\Field\\MediaPicker;\nuse Redaxo\\Core\\MediaPool\\Media;\n\n#[MediaPicker('Bild')]\npublic ?Media \$image = null;"]]],
                ['title' => 'Varianten', 'text' => '<p>Varianten stehen in <code>#[AsFluidBlock]</code>; die erste ist der Standard. In der Ausgabe fragst du sie mit <code>$this-&gt;context()-&gt;variant()</code> ab. Felder, die nur in einer Variante gelten, bekommen <code>variants: [\'…\']</code>.</p>', 'code' => [['src/Block/Teaser.php', 'php', "#[AsFluidBlock(icon: 'star', group: 'Inhalt', variants: ['box' => 'Box', 'band' => 'Band'])]\n\n// in output():\n\$variant = \$this->context()->variant();   // 'box' oder 'band'"]]],
                ['title' => 'Rechte', 'text' => '<p>Admins sehen das Element sofort. Für Redakteure bekommt ihre Rolle im Backend das Modulrecht für <code>fluid.teaser</code>.</p>'],
            ],
            'tips' => ['Ein Element ist ein normales Modul des Cores – es läuft auch im Backend.', 'Listen (z. B. mehrere Karten) baust du mit <code>#[Collection(\'Einträge\', item: TeaserItem::class)]</code> und bearbeitest sie mit <code>$this-&gt;edit("items.$i.title")</code>.', 'Die Skills <code>fluid-block</code> und <code>fluid-kit</code> im Repo von fluid führen KI-Assistenten durch dieselben Schritte.'],
            'pitfalls' => ['„not a registered module“: Cache leeren – bei optimiertem Autoloader zusätzlich <code>composer dump-autoload -o</code>.', 'Ohne fluid plus gibt es <code>FluidBlock</code> nicht: Erbe dann von <code>Klxm\\Fluid\\BlockModule</code> und gib in <code>kit()</code> das Kit zurück (<code>Kit::active()</code>).', 'Keine <code>style</code>-Attribute in der Ausgabe – die Website nutzt eine Content Security Policy. Gestaltung über Klassen.'],
            'manual' => ['eigene-elemente', 'module-und-templates'],
        ],

        'fluid-in-ein-bestehendes-projekt' => [
            'title' => 'fluid in ein bestehendes Projekt einbauen', 'track' => 'entwicklung', 'level' => 'Grundlagen', 'minutes' => 20, 'icon' => 'puzzle-piece',
            'summary' => 'Ein vorhandenes REDAXO-6-Projekt bekommt Bearbeiten auf der Website – mit eigenen Modulen und Templates oder mit fluid plus.',
            'goal' => 'Dein Projekt läuft weiter wie bisher, und angemeldete Redakteure bearbeiten es zusätzlich direkt auf der Website.',
            'needs' => ['Ein REDAXO-6-Projekt (Composer) mit PHP 8.5', 'Zugriff auf Terminal und Templates'],
            'result' => 'Die Leiste von fluid auf deiner Website; deine Module erscheinen in der Seitenleiste.',
            'steps' => [
                ['title' => 'Nur der Kern oder alles?', 'text' => '<p>Hast du eigene Module und ein eigenes Design, reicht der Kern <code>klxm/fluid</code>. Soll die Website aus fertigen Elementen entstehen, nimm <code>klxm/fluid_plus</code> – es bringt yrewrite, YForm, Suche und mehr mit.</p>', 'code' => [['Terminal', 'bash', "# nur der Kern\ncomposer require klxm/fluid:^1.0@beta\n\n# oder alles (YForm 6 kommt von GitHub)\ncomposer config repositories.yform '{\"type\": \"vcs\", \"url\": \"https://github.com/yakamara/yform\", \"no-api\": true}'\ncomposer require yakamara/yform:6.x-dev@dev klxm/fluid_plus:^1.0@beta\n\nphp bin/console migrate"]]],
                ['title' => 'Arbeitsversion einschalten', 'text' => '<p>Im Backend unter System → Einstellungen die Arbeitsversion einschalten. Dann landen Änderungen im Entwurf, bis jemand veröffentlicht.</p>'],
                ['title' => 'Schöne Adressen', 'text' => '<p>Der Webserver muss alle Anfragen ohne passende Datei an <code>public/index.php</code> geben. Für Apache ergänzt du die Regeln in <code>public/.htaccess</code>; für yrewrite legst du im Backend die Domain an.</p>', 'code' => [['public/.htaccess', 'text', "<IfModule mod_rewrite.c>\n  RewriteEngine On\n  RewriteCond %{REQUEST_FILENAME} !-f\n  RewriteCond %{REQUEST_FILENAME} !-d\n  RewriteRule ^ index.php [L]\n</IfModule>"]]],
                ['title' => 'Template ergänzen', 'text' => '<p>Bearbeiten und normale Module gehen mit jedem Template. Für Elemente und Design von fluid kommen zwei Zeilen dazu.</p>', 'code' => [['Template', 'php', "<html <?= \\Klxm\\Fluid\\KitHead::htmlAttributes() ?>>\n<head>\n    <?= \\Klxm\\Fluid\\KitHead::render() ?>\n</head>"]]],
                ['title' => 'Module prüfen', 'text' => '<p>Öffne eine Seite, <strong>Bearbeiten</strong>. Module mit Feld-Attributen zeigen ihre Felder in der Seitenleiste; Text-Felder sind direkt auf der Seite bearbeitbar, wenn der Wert unverändert ausgegeben wird. Module mit eigenem <code>input()</code> öffnen das Formular des Cores.</p>'],
                ['title' => 'Selbsttest', 'text' => '<p><code>php bin/console fluid:selftest</code> und im Backend AddOns → fluid → Status zeigen, ob alles zusammenpasst.</p>'],
            ],
            'tips' => ['Mit fluid plus startest du auf Wunsch mit Beispielseiten: <code>composer require klxm/fluid_starter:1.x-dev</code>, <code>migrate</code>, <code>php bin/console fluid:demo --set=starter</code> – nur in einer leeren Struktur.', 'Ein Modul Schritt für Schritt zum Element machen: <a href="/vom-modul-zum-element">Vom Modul zum Element</a>.'],
            'pitfalls' => ['Alle Unterseiten liefern 404: Die Rewrite-Regeln fehlen.', 'Keine Leiste: Du bist im Backend nicht angemeldet oder hast kein Recht auf die Kategorie.'],
            'manual' => ['installation-und-einrichtung', 'module-und-templates'],
        ],

        'ein-eigenes-kit' => [
            'title' => 'Ein eigenes Kit', 'track' => 'entwicklung', 'level' => 'Fortgeschritten', 'minutes' => 45, 'icon' => 'cube',
            'summary' => 'Eigene Gestaltung mit eigenem CSS: Gerüst anlegen, Farben für den Design-Editor, eigene Views und ein Template.',
            'goal' => 'Ein Kit „Nature“, das vom Kit „NativeCSS“ erbt und eigene Farben, CSS und Ansichten mitbringt.',
            'needs' => ['Eine Installation mit fluid plus', 'Kenntnisse in PHP und CSS'],
            'result' => 'Das Kit „Nature“ unter Website → Kit wählbar; alle Inhalte bleiben beim Wechsel erhalten.',
            'steps' => [
                ['title' => 'Gerüst anlegen', 'text' => '<p>Der Befehl legt das Kit unter <code>src/Kit/Nature/</code> an: Kit-Klasse, <code>kit.php</code>, <code>assets/css/kit.css</code>, die Views für Einstieg und Karten und ein Template. Ohne <code>--parent</code> erbt es von „native“.</p>', 'code' => [['Terminal', 'bash', "php bin/console fluid:kit:create nature --label=\"Nature\" --view=hero,cards --template\nphp bin/console cache:clear"]]],
                ['title' => 'Kit wählen', 'text' => '<p>Auf der Website <strong>⋯ → Website … → Kit</strong> (der Reiter erscheint, sobald es mehr als ein Kit gibt) und „Nature“ wählen. Noch sieht alles aus wie vorher – das Kit erbt alles.</p>'],
                ['title' => 'Farben für den Design-Editor', 'text' => '<p>In <code>kit.php</code> legst du fest, welche Einstellungen der Design-Editor anbietet und welche CSS-Variablen sie setzen. So bleiben Farben Sache der Redaktion, nicht des Codes.</p>'],
                ['title' => 'Eigenes CSS', 'text' => '<p><code>assets/css/kit.css</code> lädt nach dem CSS des Elternkits. Hier überschreibst du, was anders aussehen soll – am besten über die CSS-Variablen von NativeCSS.</p>'],
                ['title' => 'Eigene Ansichten', 'text' => '<p>Die Dateien in <code>views/</code> ersetzen die Ausgabe einzelner Elemente. <code>views/hero.php</code> bekommt den Block <code>$b</code> und seine Werte <code>$d</code>; <code>$b-&gt;edit(\'title\')</code> macht Felder bearbeitbar. Elemente ohne eigene View nutzen die des Elternkits.</p>'],
                ['title' => 'Je Domain ein Kit', 'text' => '<p>Sollen zwei Domains unterschiedlich aussehen, entscheidet der Extension Point <code>FLUID_KIT</code>.</p>', 'code' => [['src/Project.php (boot)', 'php', "Extension::register('FLUID_KIT', static fn (ExtensionPoint \$ep) =>\n    'shop.example.org' === Request::server('HTTP_HOST', 'string', '') ? 'nature' : \$ep->subject);"]]],
            ],
            'tips' => ['Ein Kit ganz ohne Elternkit, mit eigenen Elementen und Bulma als CSS-Framework: das Beispiel-Kit auf <a href="https://bulma.fluid.klxm.de/">bulma.fluid.klxm.de</a> mit der Anleitung „Eigenes Kit in acht Schritten“ – installierbar mit <code>bash install-dev.sh mein-kit --bulma</code>.', 'Als eigenes Paket muss ein Kit ein AddOn sein (<code>"type": "redaxo-addon"</code>).'],
            'pitfalls' => ['Der Reiter „Kit“ fehlt: Es ist nur ein Kit installiert oder der Cache ist alt.', 'Inline-Styles in Views: Die Content Security Policy blockiert sie – Klassen verwenden.'],
            'manual' => ['eigenes-kit-bauen', 'design-und-vorlagen'],
        ],
    ],
];
