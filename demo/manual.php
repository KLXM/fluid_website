<?php

/*
 * Manual (Handbuch) and tutorials of fluid.klxm.de – built from the data in manual/handbuch.php and manual/tutorials.php.
 *
 * Returns ['pages' => [...], 'pages_en' => fn]: the German page definitions for demo/pages.php and a builder for the same
 * pages from the English data (manual/*.en.php, same keys and order) – demo/pages.en.php pairs the texts of both.
 *
 * Handbook chapter:  slug => ['title', 'icon', 'group', 'lead', 'sections' => [section, …], 'tutorials' => [slug, …]]
 * Tutorial:          slug => ['title', 'track', 'level', 'minutes', 'icon', 'summary', 'goal', 'needs' => [...],
 *                             'steps' => [['title', 'text' (HTML), 'code' => [[file, lang, code], …]?], …],
 *                             'result', 'tips' => [...], 'pitfalls' => [...], 'manual' => [chapter slug, …]]
 * Section:           ['h' => heading, 'text' => HTML] | ['code' => [[file, lang, code], …], 'h' => …, 'intro' => …]
 *                    | ['note' => HTML, 'h' => …] | ['steps' => [[title, text], …], 'h' => …]
 */

// everything in a function: this file is required inside fluid:demo, variables must not leak into its scope
return (static function (): array {
    $fixed = [
        'handbook' => 'Handbuch',
        'tutorials' => 'Tutorials',
        'chapter' => 'Kapitel',
        'goal' => 'Ziel',
        'needs' => 'Du brauchst',
        'result' => 'Ergebnis',
        'overview' => 'Die Schritte',
        'step' => 'Schritt',
        'tips' => 'Tipps',
        'pitfalls' => 'Stolpersteine',
        'minutes' => 'Min.',
        'open' => 'Öffnen',
        'read' => 'Lesen',
        'next' => 'Weiter',
        'more' => 'Mehr dazu',
        'in_handbook' => 'Im Handbuch',
        'related' => 'Passende Tutorials',
        'all_tutorials' => 'Alle Tutorials',
        'to_handbook' => 'Zum Handbuch',
        'gut' => 'Gut zu wissen',
        'docs' => 'Doku',
        'docs_eyebrow' => 'Lernen',
        'docs_title' => 'Handbuch und Tutorials',
        'docs_lead' => 'Alles zum Lernen an einem Ort: das Handbuch zum Nachschlagen und Tutorials zum Nachmachen – auf Deutsch und Englisch.',
        'docs_start' => 'Neu hier?',
        'docs_start_title' => 'Erste Schritte',
        'docs_start_text' => 'In 15 Minuten von null zur eigenen Website.',
        'start' => 'Loslegen',
    ];

    $code = static fn (array $items, string $title, string $intro): array => ['type' => 'code', 'data' => ['eyebrow' => '', 'title' => $title, 'intro' => $intro, 'note' => '',
        'items' => array_map(static fn (array $c): array => ['file' => $c[0], 'lang' => $c[1], 'code' => $c[2]], $items)]];

    $section = static function (array $s, array $L) use ($code): array {
        if (isset($s['code'])) {
            return $code($s['code'], $s['h'] ?? '', $s['intro'] ?? '');
        }
        if (isset($s['note'])) {
            return ['type' => 'richtext', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'standard', 'eyebrow' => $L['gut'], 'title' => $s['h'] ?? '', 'intro' => '', 'measure' => 'normal', 'toc' => false, 'text' => $s['note']]];
        }
        if (isset($s['steps'])) {
            return ['type' => 'steps', 'data' => ['variant' => 'process', 'eyebrow' => '', 'title' => $s['h'] ?? '', 'intro' => $s['intro'] ?? '', 'marker' => 'auto', 'colors' => 'auto', 'motion' => 'none',
                'items' => array_map(static fn (array $x): array => ['meta' => '', 'title' => $x[0], 'text' => $x[1], 'icon' => ''], $s['steps'])]];
        }

        return ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => '', 'title' => $s['h'] ?? '', 'intro' => '', 'measure' => 'normal', 'toc' => false, 'text' => $s['text']]];
    };

    $build = static function (array $hb, array $tut, array $L) use ($section, $code): array {
        $pages = [];
        $chapters = $hb['chapters'];
        $tutorials = $tut['tutorials'];

        // docs overview: handbook and tutorials (main menu item, both are subpages)
        $pages[] = ['slug' => 'doku', 'title' => $L['docs'], 'menu' => true, 'blocks' => [
            ['type' => 'hero', 'tunes' => ['background' => 'fluid'], 'data' => ['variant' => 'compact', 'eyebrow' => $L['docs_eyebrow'], 'title' => $L['docs_title'], 'text' => $L['docs_lead']]],
            ['type' => 'features', 'data' => ['variant' => 'cards', 'eyebrow' => '', 'title' => '', 'intro' => '', 'size' => 'm', 'items' => [
                ['icon' => 'book-open', 'title' => $L['handbook'], 'text' => $hb['lead'], 'link_label' => $L['open'], 'link' => '/handbuch'],
                ['icon' => 'graduation-cap', 'title' => $L['tutorials'], 'text' => $tut['lead'], 'link_label' => $L['open'], 'link' => '/tutorials'],
            ]]],
            ['type' => 'cta', 'tunes' => ['background' => 'accent'], 'data' => ['variant' => 'band', 'eyebrow' => $L['docs_start'], 'title' => $L['docs_start_title'], 'text' => $L['docs_start_text'],
                'button_label' => $L['start'], 'button_link' => '/erste-schritte', 'button2_label' => $L['all_tutorials'], 'button2_link' => '/tutorials']],
        ]];

        // handbook overview: one cards block per group
        $blocks = [['type' => 'hero', 'tunes' => ['background' => 'fluid'], 'data' => ['variant' => 'compact', 'eyebrow' => $hb['eyebrow'], 'title' => $hb['title'], 'text' => $hb['lead']]]];
        foreach ($hb['groups'] as $gKey => $group) {
            $items = [];
            foreach ($chapters as $slug => $c) {
                if (($c['group'] ?? '') === $gKey) {
                    $items[] = ['icon' => $c['icon'] ?? 'book-open', 'title' => $c['title'], 'text' => $c['lead'], 'link_label' => $L['read'], 'link' => '/' . $slug];
                }
            }
            $blocks[] = ['type' => 'features', 'tunes' => 0 === count($blocks) % 2 ? ['background' => 'muted'] : [], 'data' => ['variant' => 'cards', 'eyebrow' => $group['eyebrow'], 'title' => $group['title'], 'intro' => $group['intro'] ?? '', 'size' => 'm', 'items' => $items]];
        }
        $blocks[] = ['type' => 'cta', 'tunes' => ['background' => 'accent'], 'data' => ['variant' => 'band', 'eyebrow' => $L['tutorials'], 'title' => $hb['cta_title'], 'text' => $hb['cta_text'],
            'button_label' => $L['all_tutorials'], 'button_link' => '/tutorials', 'button2_label' => $hb['cta_button2'], 'button2_link' => '/einstieg']];
        $pages[] = ['slug' => 'handbuch', 'title' => $L['handbook'], 'menu' => true, 'parent' => 'doku', 'blocks' => $blocks];

        // chapters
        $slugs = array_keys($chapters);
        foreach ($slugs as $i => $slug) {
            $c = $chapters[$slug];
            $blocks = [['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact', 'eyebrow' => $L['handbook'] . ' · ' . $L['chapter'] . ' ' . ($i + 1), 'title' => $c['title'], 'text' => $c['lead']]]];
            foreach ($c['sections'] as $s) {
                $blocks[] = $section($s, $L);
            }
            $related = array_values(array_filter($c['tutorials'] ?? [], static fn (string $t): bool => isset($tutorials[$t])));
            if ([] !== $related) {
                $blocks[] = ['type' => 'features', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'cards', 'eyebrow' => $L['tutorials'], 'title' => $L['related'], 'intro' => '', 'size' => 's',
                    'items' => array_map(static fn (string $t): array => ['icon' => $tutorials[$t]['icon'] ?? 'graduation-cap', 'title' => $tutorials[$t]['title'], 'text' => $tutorials[$t]['summary'], 'link_label' => $L['open'], 'link' => '/' . $t], $related)]];
            }
            $next = $slugs[$i + 1] ?? null;
            $blocks[] = ['type' => 'cta', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'band', 'eyebrow' => $L['next'],
                'title' => null !== $next ? $chapters[$next]['title'] : $L['all_tutorials'], 'text' => null !== $next ? $chapters[$next]['lead'] : $tut['lead'],
                'button_label' => $L['next'], 'button_link' => '/' . ($next ?? 'tutorials'), 'button2_label' => $L['to_handbook'], 'button2_link' => '/handbuch']];
            $pages[] = ['slug' => $slug, 'title' => $c['title'], 'menu' => true, 'parent' => 'handbuch', 'blocks' => $blocks];
        }

        // tutorials overview: one block per track
        $blocks = [['type' => 'hero', 'tunes' => ['background' => 'fluid'], 'data' => ['variant' => 'compact', 'eyebrow' => $tut['eyebrow'], 'title' => $tut['title'], 'text' => $tut['lead']]]];
        foreach ($tut['tracks'] as $tKey => $track) {
            $items = [];
            foreach ($tutorials as $slug => $t) {
                if ($t['track'] === $tKey) {
                    $items[] = ['icon' => $t['icon'] ?? 'graduation-cap', 'title' => $t['title'], 'text' => $t['level'] . ' · ' . $t['minutes'] . ' ' . $L['minutes'] . "\n" . $t['summary'], 'link_label' => $L['open'], 'link' => '/' . $slug];
                }
            }
            $blocks[] = ['type' => 'features', 'tunes' => 0 === count($blocks) % 2 ? ['background' => 'muted'] : [], 'data' => ['variant' => 'cards', 'eyebrow' => $track['for'], 'title' => $track['title'], 'intro' => $track['lead'], 'size' => 'm', 'items' => $items]];
        }
        $blocks[] = ['type' => 'cta', 'tunes' => ['background' => 'accent'], 'data' => ['variant' => 'band', 'eyebrow' => $L['handbook'], 'title' => $tut['cta_title'], 'text' => $tut['cta_text'],
            'button_label' => $L['to_handbook'], 'button_link' => '/handbuch', 'button2_label' => $tut['cta_button2'], 'button2_link' => '/einstieg']];
        $pages[] = ['slug' => 'tutorials', 'title' => $L['tutorials'], 'menu' => true, 'parent' => 'doku', 'blocks' => $blocks];

        // tutorial pages
        $tSlugs = array_keys($tutorials);
        foreach ($tSlugs as $i => $slug) {
            $t = $tutorials[$slug];
            $track = $tut['tracks'][$t['track']];
            $blocks = [['type' => 'hero', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'compact',
                'eyebrow' => $L['tutorials'] . ' · ' . $track['title'] . ' · ' . $t['level'] . ' · ' . $t['minutes'] . ' ' . $L['minutes'], 'title' => $t['title'], 'text' => $t['summary']]]];
            $blocks[] = ['type' => 'features', 'data' => ['variant' => 'icons', 'eyebrow' => '', 'title' => '', 'intro' => '', 'size' => 'm', 'items' => [
                ['icon' => 'flag', 'title' => $L['goal'], 'text' => $t['goal'], 'link_label' => '', 'link' => ''],
                ['icon' => 'list-checks', 'title' => $L['needs'], 'text' => implode("\n", array_map(static fn (string $n): string => '– ' . $n, $t['needs'])), 'link_label' => '', 'link' => ''],
                ['icon' => 'check-circle', 'title' => $L['result'], 'text' => $t['result'], 'link_label' => '', 'link' => ''],
            ]]];
            $blocks[] = ['type' => 'steps', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'numbers', 'eyebrow' => '', 'title' => $L['overview'], 'intro' => '', 'marker' => 'auto', 'colors' => 'auto', 'motion' => 'none',
                'items' => array_map(static fn (array $s): array => ['meta' => '', 'title' => $s['title'], 'text' => '', 'icon' => ''], $t['steps'])]];
            foreach ($t['steps'] as $n => $s) {
                $blocks[] = ['type' => 'richtext', 'data' => ['variant' => 'standard', 'eyebrow' => $L['step'] . ' ' . ($n + 1), 'title' => $s['title'], 'intro' => '', 'measure' => 'normal', 'toc' => false, 'text' => $s['text']]];
                if (!empty($s['code'])) {
                    $blocks[] = $code($s['code'], '', '');
                }
            }
            $extra = '';
            if (!empty($t['tips'])) {
                $extra .= '<h2>' . $L['tips'] . '</h2><ul><li>' . implode('</li><li>', $t['tips']) . '</li></ul>';
            }
            if (!empty($t['pitfalls'])) {
                $extra .= '<h2>' . $L['pitfalls'] . '</h2><ul><li>' . implode('</li><li>', $t['pitfalls']) . '</li></ul>';
            }
            if ('' !== $extra) {
                $blocks[] = ['type' => 'richtext', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'standard', 'eyebrow' => $L['gut'], 'title' => '', 'intro' => '', 'measure' => 'normal', 'toc' => false, 'text' => $extra]];
            }
            $manual = array_values(array_filter($t['manual'] ?? [], static fn (string $c): bool => isset($chapters[$c])));
            if ([] !== $manual) {
                $blocks[] = ['type' => 'features', 'data' => ['variant' => 'cards', 'eyebrow' => $L['in_handbook'], 'title' => $L['more'], 'intro' => '', 'size' => 's',
                    'items' => array_map(static fn (string $c): array => ['icon' => $chapters[$c]['icon'] ?? 'book-open', 'title' => $chapters[$c]['title'], 'text' => $chapters[$c]['lead'], 'link_label' => $L['read'], 'link' => '/' . $c], $manual)]];
            }
            $next = $tSlugs[$i + 1] ?? null;
            $blocks[] = ['type' => 'cta', 'tunes' => ['background' => 'accent'], 'data' => ['variant' => 'band', 'eyebrow' => $L['next'],
                'title' => null !== $next ? $tutorials[$next]['title'] : $L['to_handbook'], 'text' => null !== $next ? $tutorials[$next]['summary'] : $hb['lead'],
                'button_label' => $L['next'], 'button_link' => '/' . ($next ?? 'handbuch'), 'button2_label' => $L['all_tutorials'], 'button2_link' => '/tutorials']];
            $pages[] = ['slug' => $slug, 'title' => $t['title'], 'menu' => true, ...(empty($t['top']) ? ['parent' => 'tutorials'] : []), 'blocks' => $blocks];
        }

        return $pages;
    };

    $en = [
        'handbook' => 'Manual',
        'tutorials' => 'Tutorials',
        'chapter' => 'Chapter',
        'goal' => 'Goal',
        'needs' => 'You need',
        'result' => 'Result',
        'overview' => 'The steps',
        'step' => 'Step',
        'tips' => 'Tips',
        'pitfalls' => 'Pitfalls',
        'minutes' => 'min',
        'open' => 'Open',
        'read' => 'Read',
        'next' => 'Next',
        'more' => 'Learn more',
        'in_handbook' => 'In the manual',
        'related' => 'Matching tutorials',
        'all_tutorials' => 'All tutorials',
        'to_handbook' => 'To the manual',
        'gut' => 'Good to know',
        'docs' => 'Docs',
        'docs_eyebrow' => 'Learn',
        'docs_title' => 'Manual and tutorials',
        'docs_lead' => 'Everything for learning in one place: the manual to look things up and tutorials to follow along – in English and German.',
        'docs_start' => 'New here?',
        'docs_start_title' => 'Getting started',
        'docs_start_text' => 'From zero to your own website in 15 minutes.',
        'start' => 'Get started',
    ];

    // German pages for pages.php; the English build has the same structure, pages.en.php pairs the texts of both
    return [
        'pages' => $build(require __DIR__ . '/manual/handbuch.php', require __DIR__ . '/manual/tutorials.php', $fixed),
        'pages_en' => static fn (): array => $build(require __DIR__ . '/manual/handbuch.en.php', require __DIR__ . '/manual/tutorials.en.php', $en),
    ];
})();
