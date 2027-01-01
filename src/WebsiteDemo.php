<?php

namespace Klxm\FluidWebsite;

use Klxm\Fluid\Extension\AsFluidDemo;

use function dirname;

/**
 * Content of fluid.klxm.de for `bin/console fluid:demo --set=website` (pages, English texts, images).
 */
#[AsFluidDemo('website')]
final class WebsiteDemo
{
    /** Title and alt text of the images in demo/media */
    private const array MEDIA_TEXTS = [
        'fluid-module-leiste2.jpg' => ['Leiste über einem gewöhnlichen Modul', 'Bearbeiten auf der Website: Über dem Textmodul „Willkommen in der Gärtnerei“ einer Beispielseite schwebt die Leiste mit „Modul“, „Bearbeiten“, Verschieben und „Online“'],
        'fluid-yrewrite-seite.jpg' => ['Seiteneinstellungen mit Adresse und Suchmaschinen-Angaben', 'Seiteneinstellungen in fluid: rechts die Felder für Adresse, Titel und Beschreibung für Suchmaschinen, links die Seite „Schöne Adressen – für Seiten und Daten“'],
        'fluid-handbuch-tutorials.jpg' => ['Handbuch von REDAXO fluid', 'Übersicht des Handbuchs auf fluid.klxm.de mit der Überschrift „Das Handbuch.“ und dem Abschnitt „Loslegen“'],
        'fluid-tiptap-seite.jpg' => ['Text direkt auf der Seite bearbeiten', 'Bearbeiten auf der Website: Über dem Absatz „Mit oder ohne Kit“ schwebt die Werkzeugleiste von TipTap mit Formaten, Fett, Kursiv, Links und Listen; oben die Leiste von REDAXO fluid mit Speichern und Veröffentlichen'],
        'fluid-tiptap-seitenleiste.jpg' => ['Seitenleiste mit den Feldern eines Elements', 'Bearbeiten auf der Website: Links das Element „Merkmale / Leistungen“ mit drei Karten, rechts die Seitenleiste mit den Reitern Inhalt, Darstellung und Abschnitt und Feldern wie Dachzeile und Überschrift'],
        'fluid-website.jpg' => ['Startseite von REDAXO fluid', 'Startseite von REDAXO fluid: große Überschrift „Bearbeiten. Direkt auf der Seite.“, darunter die Knöpfe „So funktioniert’s“ und „Auf GitHub“, rechts eine orange Tropfenform'],
        'fluid-bearbeiten-datensatz.jpg' => ['Blöcke in einem Datensatz', 'Projekt-Detailseite im Bearbeiten-Modus: Block „Kennzahlen“ gewählt, rechts die Seitenleiste mit seinen Feldern'],
        'fluid-formular-schritte.jpg' => ['Formular in Schritten', 'Anmeldeformular mit drei Schritten: Kontakt, Teilnahme, Abschluss'],
        'fluid-blog.jpg' => ['Blog-Übersicht', 'Blog-Übersicht mit großem Aufmacher, Schlagworten und Beitragskarten'],
        'fluid-yform-maske.jpg' => ['Eingabemaske von YForm', 'Eingabemaske eines Projekts im REDAXO-Backend (YForm) mit Bild, Kurztext und den Blöcken der Fallstudie'],
        'fluid-backend-status.jpg' => ['Statusseite im Backend', 'Statusseite von fluid im REDAXO-Backend mit Prüfungen und Wartung'],
        'fluid-design.jpg' => ['Design-Leiste', 'Startseite im Bearbeiten-Modus, rechts die Design-Leiste mit den Vorlagen zum Wechseln'],
        'fluid-trailer-redaxo6.mp4' => ['Trailer: fluid für REDAXO 6', ''],
        'fluid-trailer-redaxo6.jpg' => ['Trailer: Vorschaubild', 'Schriftzug „fluid“ auf dunkelblauem Grund, darunter „In-place editing :: REDAXO like ;-)“'],
        'fluid-trailer-redaxo6.de.vtt' => ['Trailer: deutsche Untertitel', ''],
        'kaetzchen.mp4' => ['Kätzchen spielt', ''],
        'fluid-video-panel.jpg' => ['Video-Editor: Panel im Medienpool', 'Panel des Video-Editors: Vorschau des Kätzchens, Web-Tauglichkeit 100, Angaben zu Dauer, Auflösung und Codec, darunter die Knöpfe Optimieren, Schneiden und Poster wählen'],
        'fluid-video-optimieren.jpg' => ['Video-Editor: Video optimieren', 'Dialog „Video optimieren“: Web 1080p, 720p und 480p angekreuzt, darunter „als neue Fassung speichern“ und der Hinweis „3 Aufträge, sie laufen nacheinander“'],
        'fluid-video-schneiden.jpg' => ['Video-Editor: Schneiden', 'Schnitt-Editor mit Video, Zeitleiste aus Vorschaubildern und einem entfernten, schraffierten Abschnitt'],
        'fluid-video-schnell.jpg' => ['Video-Editor: schneller Schnitt', 'Zeitleiste im Modus „Schnell“ mit Markierungen der Schlüsselbilder und einem gelb markierten Vorlauf'],
        'fluid-video-untertitel.jpg' => ['Video-Editor: Untertitel', 'Untertitel-Editor: Video mit eingeblendetem Untertitel, daneben die Einträge mit Anfang, Ende und Text'],
        'fluid-video-poster.jpg' => ['Video-Editor: Poster wählen', 'Dialog „Poster wählen“ mit dem Video und Knöpfen für eine Sekunde und ein Bild vor und zurück'],
        'fluid-video-warteschlange.jpg' => ['Video-Editor: Warteschlange', 'Medienliste mit dem Hinweis „Video-Editor: ein Auftrag läuft (71 %)“ über den neuen Fassungen des Videos'],
        'fluid-backend-raster.jpg' => ['Backend: Layout als Raster', 'Slice-Liste im Backend: Block „Layout (Spalten)“ mit zwei Spalten nebeneinander, links Fließtext, rechts ein Ring-Diagramm, je Spalte „+ Block in Spalte“'],
        'fluid-backend-baum.jpg' => ['Backend: Layout als Baum', 'Slice-Liste im Backend in der Ansicht „Baum“: Layout mit Rasterskizze, darunter die Spalten-Blöcke eingerückt an einer orangen Linie'],
        'fluid-backend-menue.jpg' => ['Backend: Menü eines Spalten-Blocks', 'Schwebende Leiste über einem Spalten-Block mit geöffnetem Menü: Verdoppeln, Kopieren, Ausschneiden, Einfügen darunter, löschen, online'],
        'fluid-backend-overlay.jpg' => ['Backend: Spalten-Block im Overlay bearbeiten', 'Formular des Blocks „Diagramm“ aus Spalte 2 in einem Dialog über der Slice-Liste, unten Abbrechen, Block speichern, Block übernehmen'],
        'redaxo6-backend-struktur.jpg' => ['Backend: Struktur', 'Strukturverwaltung im Backend von REDAXO 6 mit Kategorien, Artikeln, Status und Funktionen'],
        'redaxo6-backend-inhalte.jpg' => ['Backend: Artikel bearbeiten', 'Artikel im Backend von REDAXO 6: Arbeitsversion, „Block hinzufügen“ und ein Block mit seiner Leiste, rechts die Metadaten'],
        'redaxo6-backend-block-hell.jpg' => ['Backend: Block bearbeiten (hell)', 'Formular eines Blocks im Backend von REDAXO 6 im hellen Farbschema'],
        'redaxo6-backend-block-dunkel.jpg' => ['Backend: Block bearbeiten (dunkel)', 'Formular eines Blocks im Backend von REDAXO 6 im dunklen Farbschema'],
        'redaxo6-backend-medienpool.jpg' => ['Backend: Medienpool im Overlay', 'Medienpool als Overlay über dem Backend von REDAXO 6, mit Sprachumschaltung und Medienliste'],
        'redaxo6-backend-linkmap.jpg' => ['Backend: Linkmap', 'Linkmap als Overlay mit Kategorien links und Artikeln rechts'],
        'redaxo6-backend-mobil.jpg' => ['Backend auf dem Telefon', 'Strukturverwaltung von REDAXO 6 auf einem schmalen Bildschirm mit eingeklapptem Menü'],
        'fluid-kit-bulma-start.jpg' => ['Bulma-Kit', 'Startseite des Bulma-Kits: „Dein Framework, dein Kit“ in Türkis, daneben das Foto eines hellen Wohnzimmers'],
        'redaxo6-kit-nature.jpg' => ['Kit „Nature“: Handlungsaufruf', 'Handlungsaufruf im Beispiel-Kit „Nature“ mit sandfarbenem Hintergrund und Blatt über der Dachzeile'],
        // From the demo of NativeCSS (MIT, Thomas Skerbis / KLXM) – video, subtitles, chapters, audio
        'ncss-film.mp4' => ['Kurzfilm: Vier Stimmungen', ''],
        'ncss-film-poster.jpg' => ['Kurzfilm: Vorschaubild', 'Gezeichnete Hügellandschaft im Morgenlicht mit Wolken und Nadelbäumen'],
        'ncss-film.de.vtt' => ['Kurzfilm: deutsche Untertitel', ''],
        'ncss-film.en.vtt' => ['Kurzfilm: englische Untertitel', ''],
        'ncss-film-kapitel.de.vtt' => ['Kurzfilm: Kapitel (deutsch)', ''],
        'ncss-film-kapitel.en.vtt' => ['Kurzfilm: Kapitel (englisch)', ''],
        'ncss-gezeiten.m4a' => ['Gezeiten', ''],
        'ncss-morgenrot.m4a' => ['Morgenrot', ''],
        'ncss-gezeiten-kapitel.de.vtt' => ['Gezeiten: Kapitel', ''],
        'ncss-gezeiten-cover.svg' => ['Gezeiten: Cover', 'Stilisierte Wellen in Blau und Türkis'],
        // Pexels licence: Curtis Adams, https://www.pexels.com/photo/empty-living-room-6835103/ (before = the same photo, edited dull)
        'pexels-wohnzimmer-vorher.jpg' => ['Wohnzimmer vorher (Foto: Curtis Adams, Pexels)', 'Leeres Wohnzimmer mit Deckenventilator und Holzboden, flau und gelbstichig'],
        'pexels-wohnzimmer-nachher.jpg' => ['Wohnzimmer nachher (Foto: Curtis Adams, Pexels)', 'Dasselbe Wohnzimmer mit klaren, hellen Farben: weiße Wände, warmer Holzboden, Licht durch das Fenster'],
        'addon-fluid-1.jpg' => ['fluid: Design-Leiste: Vorlagen direkt auf der Seite wechseln', 'Design-Leiste: Vorlagen direkt auf der Seite wechseln'],
        'addon-fluid-2.jpg' => ['fluid: Element gewählt, rechts die Seitenleiste mit seinen Feldern', 'Element gewählt, rechts die Seitenleiste mit seinen Feldern'],
        'addon-fluid-3.jpg' => ['fluid: Im Backend: Layout mit Spalten – echte Slices', 'Im Backend: Layout mit Spalten – echte Slices'],
        'addon-fluid-plus-1.jpg' => ['fluid_plus: Elemente aus dem Kit NativeCSS', 'Elemente aus dem Kit NativeCSS'],
        'addon-fluid-plus-2.jpg' => ['fluid_plus: Formular in Schritten mit YForm', 'Formular in Schritten mit YForm'],
        'addon-fluid-plus-3.jpg' => ['fluid_plus: News: Übersicht mit Aufmacher und Schlagworten', 'News: Übersicht mit Aufmacher und Schlagworten'],
        'addon-fluid-demo-1.jpg' => ['fluid_demo: „Demo starten“: Besucher bearbeiten, gespeichert wird nichts', '„Demo starten“: Besucher bearbeiten, gespeichert wird nichts'],
        'addon-fluid-kit-bulma-1.jpg' => ['fluid_kit_bulma: Startseite des Bulma-Kits', 'Startseite des Bulma-Kits'],
        'addon-tiptap-1.jpg' => ['tiptap: Der Editor mit Werkzeugleiste', 'Der Editor mit Werkzeugleiste'],
        'addon-tiptap-2.jpg' => ['tiptap: Inline: die Seite selbst wird zum Editor', 'Inline: die Seite selbst wird zum Editor'],
        'addon-tiptap-3.jpg' => ['tiptap: Toolbar-Builder für Profile', 'Toolbar-Builder für Profile'],
        'addon-image-editor-1.jpg' => ['image_editor: Zuschneiden, Drehen und Anpassen – das Original bleibt', 'Zuschneiden, Drehen und Anpassen – das Original bleibt'],
        'addon-image-editor-2.jpg' => ['image_editor: Bearbeiten direkt im Medienpool', 'Bearbeiten direkt im Medienpool'],
        'addon-video-editor-1.jpg' => ['video_editor: Panel im Medienpool mit Bewertung der Web-Tauglichkeit', 'Panel im Medienpool mit Bewertung der Web-Tauglichkeit'],
        'addon-video-editor-2.jpg' => ['video_editor: Schneiden auf der Zeitleiste', 'Schneiden auf der Zeitleiste'],
        'addon-video-editor-3.jpg' => ['video_editor: Untertitel mit Live-Vorschau', 'Untertitel mit Live-Vorschau'],
        'addon-search-1.jpg' => ['search: Treffer aus Datensätzen mit Art und Datum', 'Treffer aus Datensätzen mit Art und Datum'],
        'addon-search-2.jpg' => ['search: Tippfehler: „elemnte“ findet „Elemente“', 'Tippfehler: „elemnte“ findet „Elemente“'],
        'addon-routes-1.jpg' => ['routes: „SEO & KI“: Hinweise für die Redaktion', '„SEO & KI“: Hinweise für die Redaktion'],
        'addon-routes-2.jpg' => ['routes: Weiterleitungen mit Platzhaltern', 'Weiterleitungen mit Platzhaltern'],
        'addon-routes-3.jpg' => ['routes: Domains und Einstellungen', 'Domains und Einstellungen'],
        'addon-nav-1.jpg' => ['nav: Menü aus nav – das Markup bleibt im Template', 'Menü aus nav – das Markup bleibt im Template'],
        'addon-maps-1.jpg' => ['maps: Karte in den Farben der Website', 'Karte in den Farben der Website'],
        'addon-maps-2.jpg' => ['maps: Eigene Symbole und Legende', 'Eigene Symbole und Legende'],
        'addon-maps-3.jpg' => ['maps: Theme-Editor im Backend', 'Theme-Editor im Backend'],
        'addon-videojs-1.jpg' => ['videojs: Video im Element von fluid plus', 'Video im Element von fluid plus'],
        'addon-videojs-2.jpg' => ['videojs: Gestaltung mit Live-Vorschau', 'Gestaltung mit Live-Vorschau'],
        'addon-videojs-3.jpg' => ['videojs: YouTube erst nach Einwilligung', 'YouTube erst nach Einwilligung'],
        'addon-consent-kit-1.jpg' => ['consent_kit: Der Hinweis – „Alle ablehnen“ gleichwertig', 'Der Hinweis – „Alle ablehnen“ gleichwertig'],
        'addon-consent-kit-2.jpg' => ['consent_kit: Einstellungen je Dienst', 'Einstellungen je Dienst'],
        'addon-glossary-1.jpg' => ['glossary: Erklärung beim Darüberfahren', 'Erklärung beim Darüberfahren'],
        'addon-glossary-2.jpg' => ['glossary: Übersicht A–Z', 'Übersicht A–Z'],
        'addon-glossary-3.jpg' => ['glossary: Begriffe im Backend', 'Begriffe im Backend'],
        'addon-meta-extras-1.jpg' => ['meta_extras: Alternativtext je Sprache und „dekorativ“ im Medienpool', 'Alternativtext je Sprache und „dekorativ“ im Medienpool'],
        'addon-quickbar-1.jpg' => ['quickbar: Befehlspalette mit ⌘K', 'Befehlspalette mit ⌘K'],
        'addon-quickbar-2.jpg' => ['quickbar: Strukturbaum in der Kopfleiste', 'Strukturbaum in der Kopfleiste'],
        'addon-quickbar-3.jpg' => ['quickbar: Live-Suche im Medienpool', 'Live-Suche im Medienpool'],
        'addon-a11y-1.jpg' => ['a11y: Übersicht im Backend', 'Übersicht von a11y im Backend: Durchschnittswert, geprüfte Seiten, offene Befunde und häufigste Probleme je Website und Sprache'],
        'addon-a11y-2.jpg' => ['a11y: Befunde einer Seite', 'Befunde einer Seite mit Regel, WCAG-Kriterium, betroffenem Bild und Feldern für Alternativtext oder „dekorativ“'],
        'addon-a11y-3.jpg' => ['a11y: Prüf-Ansicht auf der Website', 'Prüf-Ansicht auf einer Beispielseite: Panel mit Befunden wie Schaltfläche ohne Namen und Bild-Link ohne Linkziel'],
        'addon-fonts-1.jpg' => ['fonts: Schriften unter System', 'Schriften unter System'],
        'addon-fonts-2.jpg' => ['fonts: Schriftsuche im Style-Editor von fluid', 'Schriftsuche im Style-Editor von fluid'],
        'addon-proxy-1.jpg' => ['proxy: Quellen unter System › Proxy', 'Quellen unter System › Proxy'],
        'addon-pdf-1.jpg' => ['pdf: Beispiel-PDF mit SVG-Karten: Anfahrt zum Dom', 'Beispiel-PDF mit SVG-Karten: Anfahrt zum Dom'],
    ];

    public static function file(?string $language = null): ?string
    {
        $file = dirname(__DIR__) . '/demo/pages' . (null !== $language ? '.' . $language : '') . '.php';

        return is_file($file) ? $file : null;
    }

    public static function media(): string
    {
        return dirname(__DIR__) . '/demo/media';
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function mediaTexts(): array
    {
        return self::MEDIA_TEXTS;
    }
}
