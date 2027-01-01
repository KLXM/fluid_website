<?php

/*
 * Manual of REDAXO fluid (English). Structure: see demo/manual.php. German: handbuch.php (same keys, same order).
 * UI labels as in lang/en_gb.lang of fluid – if something changes there, update it here.
 */

return [
    'eyebrow' => 'REDAXO fluid',
    'title' => 'The manual.',
    'lead' => 'Everything about REDAXO fluid in one place – from installation and editing on the website to your own elements and kits. Short explanations, with examples.',
    'cta_title' => 'Prefer step by step?',
    'cta_text' => 'The tutorials guide you through individual tasks – from your first change to your own kit.',
    'cta_button2' => 'Getting started',

    'groups' => [
        'start' => ['eyebrow' => '#start', 'title' => 'Get started', 'intro' => 'What REDAXO fluid is, which package you need and how to install it.'],
        'redaktion' => ['eyebrow' => '#editing', 'title' => 'Editing content', 'intro' => 'For everyone who maintains texts, images and pages – all directly on the website.'],
        'gestaltung' => ['eyebrow' => '#design', 'title' => 'Design', 'intro' => 'Colors, fonts, presets and page structure – without a single line of CSS.'],
        'website' => ['eyebrow' => '#website', 'title' => 'Setting up the website', 'intro' => 'Forms, news, data, addresses, search and permissions – for website admins.'],
        'entwicklung' => ['eyebrow' => '#development', 'title' => 'Development', 'intro' => 'Your own elements, kits and extensions – small PHP classes instead of big configuration.'],
    ],

    'chapters' => [

        // ============================================================ Get started

        'was-ist-redaxo-fluid' => [
            'title' => 'What is REDAXO fluid?', 'icon' => 'sparkle', 'group' => 'start',
            'lead' => 'Editing directly on the website for REDAXO 6 – the packages, the terms and what is meant for what.',
            'tutorials' => ['erste-schritte', 'die-erste-aenderung'],
            'sections' => [
                ['h' => 'Edit where the content is', 'text' => '<p><strong>REDAXO fluid</strong> is an AddOn for <a href="https://redaxo.org">REDAXO 6</a>. When you are logged in to the backend, you see a bar at the top of the website and edit texts, images and whole pages right where they are – with drafts, versions and the permissions of REDAXO. The name “fluid” has nothing to do with the Fluid template engine of TYPO3.</p><p>Everything stays REDAXO: pages are articles, elements are modules, permissions are roles. The backend keeps working as usual – fluid is a second door to the same content.</p>'],
                ['h' => 'The packages', 'text' => '<p>REDAXO fluid consists of a lean core and a package for complete websites. You choose how much you need:</p><ul><li><strong>fluid</strong> (<code>klxm/fluid</code>) – the core: editing on the website, drafts and versions, page tree, design editor, kit system. Without a kit, fluid edits the modules and templates of your project.</li><li><strong>fluid plus</strong> (<code>klxm/fluid_plus</code>) – everything for a complete website without your own modules: the “NativeCSS” kit with around 30 elements, design presets, news, forms, data lists, search, glossary, charts, maps and an MCP server for AI tools.</li><li><strong>fluid starter</strong> (<code>klxm/fluid_starter</code>) – a small typical website as a starting point: Home, Services, About us, Contact, Imprint and Privacy.</li><li><strong>Bulma example kit</strong> (<code>klxm/fluid_kit_bulma</code>) – shows what a custom kit with its own elements looks like.</li></ul>'],
                ['h' => 'The most important terms', 'text' => '<dl><dt>Element</dt><dd>A content building block on a page: intro, text, image, cards, form … Technically a REDAXO module; in the bar it is called “block”.</dd><dt>Kit</dt><dd>Provides the elements, their styling and the template. fluid plus comes with the “NativeCSS” kit; your own kits inherit from it or are completely independent.</dd><dt>Draft (working version)</dt><dd>Changes go to the draft first. Visitors only see them after “Publish”.</dd><dt>Section</dt><dd>The frame around an element: background, spacing, anchor, fade-in effect.</dd><dt>Design</dt><dd>Colors, fonts and shapes of the whole website or of one area – in the design editor on the page.</dd></dl>'],
                ['note' => '<p><strong>Who is what for?</strong> Editors work only on the website. Admins also set up the website, languages and permissions on the website. You need the backend for installation, users and roles, the media pool and AddOns.</p>'],
            ],
        ],

        'installation-und-einrichtung' => [
            'title' => 'Installation and setup', 'icon' => 'terminal-window', 'group' => 'start',
            'lead' => 'One command to a development installation – or add fluid to an existing REDAXO 6 project.',
            'tutorials' => ['erste-schritte', 'fluid-in-ein-bestehendes-projekt'],
            'sections' => [
                ['h' => 'What you need', 'text' => '<ul><li><strong>PHP 8.5</strong> with <code>pdo_mysql</code>, <code>pdo_sqlite</code>, <code>intl</code>, <code>mbstring</code>, <code>fileinfo</code> and <code>gd</code> or <code>imagick</code> – Mac: Herd or Homebrew, Windows: Laragon, Linux: package manager.</li><li><strong>MySQL 8.4</strong> or <strong>MariaDB 10.11</strong> (or newer).</li><li><strong>git</strong>. Composer 2.9+ is downloaded by the install script if needed.</li><li>Optionally <strong>ffmpeg</strong> for web versions and stills of videos.</li></ul><p>Check: <code>php -v</code> must show 8.5.</p>'],
                ['code' => [['Terminal', 'bash', "curl -fsSLO https://raw.githubusercontent.com/KLXM/fluid/main/install-dev.sh\nbash install-dev.sh meine-seite"]], 'h' => 'Development installation with one command', 'intro' => 'Creates the folder “meine-seite”: REDAXO 6, YForm 6, fluid plus with fluid starter. After about a minute, the address, user and password appear in the terminal.'],
                ['h' => 'Variants', 'text' => '<ul><li><code>bash install-dev.sh meine-seite</code> – fluid plus with <strong>fluid starter</strong> (default)</li><li><code>--empty</code> – fluid plus without content; the website shows “Welcome to fluid” with “Create an empty home page” or “Start with sample pages”</li><li><code>--core</code> – only the core, without fluid plus: fluid edits the modules and templates of the project</li><li><code>--bulma</code> – the core with the Bulma example kit and its sample pages</li><li><code>--db mysql://benutzer:passwort@127.0.0.1:3306/name</code>, <code>--port 8080</code>, <code>--admin name</code>, <code>--no-start</code></li></ul><p>All options: <code>bash install-dev.sh --help</code>. The script is meant for development only, not for servers.</p>'],
                ['code' => [['Terminal', 'bash', "cd meine-seite\nphp -S 127.0.0.1:8000 -t public dev-router.php"]], 'h' => 'Starting again later', 'intro' => 'The built-in PHP server. With Herd, Laragon, MAMP or Apache, point a host to the public folder instead.'],
                ['code' => [['Terminal', 'bash', "composer config repositories.yform '{\"type\": \"vcs\", \"url\": \"https://github.com/yakamara/yform\", \"no-api\": true}'\ncomposer require yakamara/yform:6.x-dev@dev klxm/fluid_plus:^1.0@beta\n# or just the core:\n# composer require klxm/fluid:^1.0@beta\nphp bin/console migrate"]], 'h' => 'In an existing project', 'intro' => 'You already have a REDAXO 6 project? fluid and the text editor come from Packagist, YForm 6 from GitHub.'],
                ['h' => 'Web server: clean URLs', 'text' => '<p>The web server root is always the <code>public</code> folder. All requests without a matching file go to <code>public/index.php</code>. The install script sets the rules itself. If you install with Composer, they are missing in <code>public/.htaccess</code> – then every subpage returns 404. Take yrewrite’s <code>.htaccess</code>: it also handles <code>sitemap.xml</code>, <code>robots.txt</code> and image sizes. The REDAXO fluid status page in the backend warns when the rules are missing and sets them with one click.</p><p>Domains, URLs and SEO fields come from yrewrite 3 (included in fluid plus). After installing, add the domain in yrewrite.</p>'],
                ['code' => [['Terminal', 'bash', "cp vendor/yakamara/yrewrite/setup/.htaccess public/.htaccess"], ['nginx', 'text', "root /path/to/project/public;\nlocation / {\n    try_files \$uri \$uri/ /index.php?\$query_string;\n}"]], 'h' => 'Rules for Apache and nginx', 'intro' => 'Apache: copy yrewrite’s file. nginx: send everything unknown to index.php (sitemap and media: see the REDAXO fluid README).'],
                ['h' => 'After updates', 'text' => '<p>After every <code>composer update</code>, run <code>php bin/console migrate</code> once – it updates tables and copies the assets again. <code>php bin/console fluid:selftest</code> checks whether everything fits together; the backend shows the same check under AddOns → fluid → Status.</p>'],
                ['note' => '<p><strong>Mail:</strong> Forms and notifications use the mailer of the core. Enter <code>MAILER_DSN</code> and <code>REX_MAILER_FROM</code> in <code>.env.local</code> – the install script sets <code>null://null</code>, so no mail goes out.</p>'],
            ],
        ],

        // ============================================================ Editing content

        'auf-der-website-bearbeiten' => [
            'title' => 'Editing on the website', 'icon' => 'pencil-simple', 'group' => 'redaktion',
            'lead' => 'The bar, edit mode, texts directly on the page and all fields in the sidebar.',
            'tutorials' => ['die-erste-aenderung'],
            'sections' => [
                ['h' => 'The bar', 'text' => '<p>If you are logged in to the backend and may edit the page, the fluid bar appears at the top of the website. Visitors don’t see it. From left to right:</p><ul><li><strong>R</strong> – back to the backend</li><li><strong>Page</strong> with name and status: “Published”, “Unsaved” or “Draft – not published”</li><li><strong>View / Edit</strong> – the switch for edit mode</li><li><strong>DE / EN …</strong> – the languages of the page, if there are several</li><li>in edit mode: undo ↶, redo ↷, <strong>Save</strong> and <strong>Publish</strong></li><li><strong>Design</strong> (admins only) and <strong>⋯</strong> for everything else: Pages, New page, Page settings, History &amp; drafts, Website, Templates, Log out</li></ul><p>From the backend, “Edit on the website” on the content page of an article takes you straight into edit mode.</p>'],
                ['h' => 'Texts directly on the page', 'text' => '<p>In edit mode, click into a text and type. For formatted text, a slim toolbar floats above it; rarely used tools are behind “⋯”. Only the formats defined by the kit are available – in their real look. The editor discards everything else, even when pasting from Word.</p><p><strong>Shift + Enter</strong> makes a line break without a new paragraph. Text in <code>[# … #]</code> is a note for editors only; clicking it offers “Use as text” or “Delete note”.</p>'],
                ['h' => 'The sidebar', 'text' => '<p>When you hover over an element, its bar appears: name (for dragging), <strong>Edit</strong>, ↑ ↓, online/offline, <strong>⋯</strong> and ✕. “Edit” opens all fields in the sidebar – with live preview: the page shows every change immediately.</p><ul><li><strong>Content</strong> tab – the fields of the element</li><li><strong>Appearance</strong> tab – variant and the section: background, spacing top/bottom, jump mark (anchor), fade-in effect</li><li>at the very top <strong>“Visible on the website”</strong> – hides the element without deleting it</li><li><strong>Apply</strong> saves the element, <strong>Cancel</strong> restores the previous state</li></ul>'],
                ['h' => 'Saving', 'text' => '<p>Changes made directly in the text are “Unsaved” until you click <strong>Save</strong> or press ⌘ S or Ctrl + S. If you try to leave the page with unsaved changes, fluid asks. If someone else is editing the same page, the bar shows it; if they have saved in the meantime, fluid asks before saving.</p>'],
                ['h' => 'Keyboard shortcuts', 'text' => '<ul><li><strong>Save or apply sidebar</strong> – Mac ⌘ S · Windows/Linux Ctrl + S</li><li><strong>Close sidebar without applying</strong> – Mac Esc · Windows/Linux Esc</li><li><strong>Undo / Redo</strong> – Mac ⌘ Z / ⌘ ⇧ Z · Windows/Linux Ctrl + Z / Ctrl + Y</li><li><strong>Bold, italic, underline</strong> – Mac ⌘ B, I, U · Windows/Linux Ctrl + B, I, U</li><li><strong>Link</strong> – Mac ⌘ K · Windows/Linux Ctrl + K</li><li><strong>Add to glossary (fluid plus)</strong> – Mac ⌥ G · Windows/Linux Alt + G</li><li><strong>Into the text editor toolbar</strong> – Mac ⌥ F10 · Windows/Linux Alt + F10</li></ul><p>Outside a text, undo and redo reverse whole steps on elements.</p>'],
            ],
        ],

        'elemente-einfuegen-und-anordnen' => [
            'title' => 'Inserting and arranging elements', 'icon' => 'squares-four', 'group' => 'redaktion',
            'lead' => 'Choose new elements, move, duplicate, copy between pages and place them in columns.',
            'tutorials' => ['eine-neue-seite-anlegen'],
            'sections' => [
                ['steps' => [['Plus', 'Hover over an element and click the round + at the bottom (“Insert block”). On an empty page: “+ Insert first block”.'], ['Choose', 'At the top are the elements used most often on your website, below them all elements by group: Header, Content, Media, Layout, Data, Website. The search filters across all of them.'], ['Fill in', 'The new element opens its sidebar right away. Fill in the fields, “Apply”.']], 'h' => 'Inserting an element'],
                ['h' => 'Move, duplicate, copy', 'text' => '<ul><li><strong>Move:</strong> drag the element by its name – or use ↑ ↓ in its bar.</li><li><strong>⋯ → Duplicate</strong> creates a copy directly below.</li><li><strong>⋯ → Copy</strong> remembers the element; on this or another page you insert it via ⋯ → <strong>Paste below</strong>.</li><li><strong>⋯ → Cut</strong> and then “Move here” brings an element to another page.</li><li><strong>online/offline</strong> in the bar hides an element from visitors.</li><li><strong>✕</strong> deletes it from the draft – the live page stays unchanged until you publish.</li></ul>'],
                ['h' => 'Columns and spacing', 'text' => '<p>The <strong>Layout</strong> element (Layout group) splits a section into columns. You add an element to each column via “+ Block into this column”. Drag the handle with the mouse to change the column width; a double click snaps it back to the grid. The spacing above and below a section can be dragged the same way.</p><p>The <a href="/elemente">Elements</a> page shows which elements and variants exist; sections and columns to try out are under <a href="/abschnitte-spalten">Sections &amp; columns</a>.</p>'],
                ['note' => '<p><strong>Locked elements</strong> show a padlock: you can move them but not change them – only roles with “Design and lock blocks” may do that. Elements marked <strong>M</strong> are regular REDAXO modules; you edit them on the page too.</p>'],
            ],
        ],

        'entwurf-und-versionen' => [
            'title' => 'Draft, publishing and versions', 'icon' => 'arrows-clockwise', 'group' => 'redaktion',
            'lead' => 'Work in the draft first, then publish – and view, compare and restore any earlier state.',
            'tutorials' => ['aendern-pruefen-veroeffentlichen'],
            'sections' => [
                ['h' => 'The draft', 'text' => '<p>Everything you save goes to the <strong>draft</strong> first (REDAXO’s working version). Visitors keep seeing the published version. <strong>Publish</strong> takes the page’s whole draft live at once.</p><ul><li>In “View” mode you switch between <strong>Live</strong> (what visitors see) and <strong>Draft</strong>.</li><li>If you leave edit mode with a draft, fluid asks: “Publish”, “Keep editing” or “View draft”.</li><li><strong>⋯ → Discard draft …</strong> deletes all changes since the last publication.</li><li>Without the publish permission you only save the draft; the status shows “Draft – awaiting approval”, and someone with the publish permission can publish it.</li></ul>'],
                ['h' => 'History and versions', 'text' => '<p><strong>⋯ → History &amp; drafts</strong> shows the versions of the page, open drafts and the activity. <strong>Open timeline with preview</strong> opens the large view:</p><ul><li>on the left every saved state, sorted by day</li><li>on the right the page as it looked back then – on desktop or on mobile</li><li><strong>Highlight changes</strong> marks new and changed elements</li><li><strong>Side by side</strong> shows the live version next to it, both scroll together</li><li><strong>Restore</strong> brings a state into the draft – it only goes live with “Publish”</li></ul><p>fluid keeps up to 40 states per page, language and version.</p>'],
                ['note' => '<p>You turn on the working version in the backend under System → Settings. The installation with fluid starter and “Create an empty home page” do this automatically.</p>'],
            ],
        ],

        'seiten-und-menue' => [
            'title' => 'Pages and menu', 'icon' => 'tree-structure', 'group' => 'redaktion',
            'lead' => 'Create pages, move them, remove them from the menu, save them as templates – and the page settings.',
            'tutorials' => ['eine-neue-seite-anlegen'],
            'sections' => [
                ['h' => 'The page tree', 'text' => '<p><strong>⋯ → Pages …</strong> opens the page tree. Drag pages into place or move them with the arrow keys. Per page: switch online/offline, “hide from menu” (the page stays reachable), “Add to menu”, “Add subpage” and delete. You can only delete a page with subpages once they have been moved or deleted; the home page and the error page cannot be deleted.</p>'],
                ['steps' => [['Title', 'The name of the page – its address is also created from it.'], ['Kind', '“Menu item” appears in the navigation, “Page without menu entry” does not.'], ['Content', '“Empty page”, “Copy of this page” or a saved template.'], ['Location', 'Below the current page, on the same level or at the very top.'], ['Create & edit', 'The new page opens in edit mode. It is offline at first.']], 'h' => 'New page', 'intro' => '⋯ → New page … asks for five things:'],
                ['h' => 'Page settings', 'text' => '<p><strong>⋯ → Page settings …</strong> bundles everything about the current page: title, “Online – visible to visitors”, address and the fields for search engines and social networks – title and description for search engines, image for social networks, “Exclude from search engines”, “Exclude from sitemap and llms.txt”, redirect and the kind of page (schema.org). With fluid plus and routes, short links are added.</p>'],
                ['h' => 'Templates', 'text' => '<p><strong>⋯ → Save as template …</strong> keeps the current page as a starting point for new pages, for example a service page with a fixed structure. Templates live in the “Page templates” category, which visitors don’t see. Admins and roles with permission for this category may save them.</p>'],
            ],
        ],

        'bilder-videos-und-dateien' => [
            'title' => 'Images, videos and files', 'icon' => 'image', 'group' => 'redaktion',
            'lead' => 'Select and upload media, adjust the image crop in one place and edit images.',
            'tutorials' => ['die-erste-aenderung'],
            'sections' => [
                ['h' => 'Selecting media', 'text' => '<p>Image fields in the sidebar have a <strong>Select</strong> button. It opens “Select media” with the categories of the media pool, a search and <strong>Upload</strong> – you can also drag files in. Roles with media pool permissions may upload. The media pool itself stays in the backend.</p>'],
                ['h' => 'Image in this place', 'text' => '<p>In edit mode, every image on the page has <strong>Adjust here</strong>. With it you set effect, display, crop with zoom, saturation, brightness and contrast for exactly this use. The image in the media pool stays unchanged – elsewhere it looks as before.</p>'],
                ['h' => 'Editing images and videos', 'text' => '<p>With the <a href="https://github.com/KLXM/image_editor">image_editor</a> AddOn (included in fluid plus) you crop, rotate and correct images directly on the website. These changes apply to the image in the media pool, so everywhere. With video_editor, videos get trimming, a poster image, subtitles and a web version; this requires ffmpeg on the server.</p>'],
                ['note' => '<p><strong>Alt texts:</strong> You maintain the title and description of an image in the media pool. A good alt text describes what is important in the image – it is for people who cannot see it.</p>'],
            ],
        ],

        'mehrere-sprachen' => [
            'title' => 'Multiple languages', 'icon' => 'translate', 'group' => 'redaktion',
            'lead' => 'Create languages, copy and translate content, the language switch for visitors.',
            'tutorials' => ['eine-seite-uebersetzen'],
            'sections' => [
                ['h' => 'Creating languages', 'text' => '<p>Admins create languages under <strong>⋯ → Website … → Languages</strong> with “Add language”. A new language is offline at first, until the content is translated. A language can only be deleted in the backend.</p>'],
                ['h' => 'Translating', 'text' => '<p>As soon as there are several languages, their codes appear in the bar. A click opens the same page in the other language. If it is still empty there, fluid offers <strong>“Copy content from …”</strong>: all elements are copied, you translate text by text and publish. The role needs the “Copy content” permission for this.</p><p>Images, links and settings come along; texts of the website itself (such as in the header and footer) are maintained per language under Website → Languages.</p>'],
                ['note' => '<p>The fluid bar speaks the language of your user profile – regardless of the language of the page you are editing.</p>'],
            ],
        ],

        // ============================================================ Design

        'design-und-vorlagen' => [
            'title' => 'Design and presets', 'icon' => 'palette', 'group' => 'gestaltung',
            'lead' => 'The design editor on the page: presets, colors, fonts, header and footer – also per area of the website.',
            'tutorials' => ['das-design-anpassen'],
            'sections' => [
                ['h' => 'The design editor', 'text' => '<p><strong>Design</strong> in the bar (admins only) opens the design presets and all settings of the kit. Clicking a preset shows it on the page immediately; “Save” applies it to the whole website. Then you fine-tune details:</p><ul><li><strong>Colors</strong> with contrast check – light and dark</li><li><strong>Fonts</strong> from all Google Fonts with search and live preview; they are loaded on demand and served from your own server, not from Google</li><li><strong>Shapes</strong> such as rounded corners and shadows</li><li><strong>Header and footer</strong>: your own call to action, “Compact” density, sticky header</li></ul>'],
                ['h' => 'Style per area', 'text' => '<p>A page or main category can get its own style – different colors, its own logo. That is why the “plus” area of this website looks different from the rest. The area inherits everything you don’t change from the website’s design.</p>'],
                ['h' => 'Text formats', 'text' => '<p>The kit defines which paragraph and heading styles, colors, lists and buttons the text editor offers. The “NativeCSS” kit includes, among others, a large heading, eyebrow, notice boxes and dash lists – shown in the editor with their real styling.</p>'],
                ['h' => '“Display” for visitors', 'text' => '<p>The “NativeCSS” kit has a <strong>Display</strong> button for visitors: color scheme, contrast, motion, font size, reading font, text spacing and focus outline. This is not an “accessibility overlay”, but an addition to an accessible website.</p>'],
                ['note' => '<p>Switching kits: <strong>⋯ → Website … → Kit</strong> (as soon as more than one kit is installed). The content is kept when switching.</p>'],
            ],
        ],

        'abschnitte-spalten-und-elemente' => [
            'title' => 'Sections, columns and elements', 'icon' => 'layout', 'group' => 'gestaltung',
            'lead' => 'How a page is built: elements, their variants, sections with background and columns.',
            'tutorials' => ['eine-neue-seite-anlegen'],
            'sections' => [
                ['h' => 'Elements and variants', 'text' => '<p>Every element has fields and often several <strong>variants</strong> – for example cards as a grid, stacked or as a horizontal scroller. You choose the variant in the “Appearance” tab; the content is kept when switching. An overview of all elements of the “NativeCSS” kit with examples is under <a href="/elemente">Elements</a>.</p>'],
                ['h' => 'Sections', 'text' => '<p>Every element sits in a section. In the “Appearance” tab you set:</p><ul><li><strong>Background</strong> – e.g. muted, tinted, accent, dark or “Flowing”</li><li><strong>Spacing top / bottom</strong> – also directly on the page via the handle</li><li><strong>Jump mark (anchor)</strong> – for links like <code>/seite#kontakt</code></li><li><strong>Fade-in effect</strong> when scrolling</li></ul>'],
                ['h' => 'Columns', 'text' => '<p>The <strong>Layout</strong> element creates columns; each column gets its own elements. You drag the widths with the mouse. Everything to try out: <a href="/abschnitte-spalten">Sections &amp; columns</a>.</p>'],
            ],
        ],

        // ============================================================ Setting up the website

        'website-einstellungen' => [
            'title' => 'Website settings', 'icon' => 'gear-six', 'group' => 'website',
            'lead' => 'Name, logo, contact, header and footer, legal, languages and domains – all under ⋯ → Website.',
            'tutorials' => ['erste-schritte'],
            'sections' => [
                ['h' => 'The tabs', 'text' => '<p><strong>⋯ → Website …</strong> (admins only) has these tabs:</p><ul><li><strong>Basic data</strong> – name, tagline, logo</li><li><strong>Contact &amp; hours</strong> – address, phone, email, opening hours; elements such as “Contact” use them</li><li><strong>Header, footer &amp; notice</strong> – call to action in the header, footer texts, a notice bar at the top</li><li><strong>Legal &amp; search engines</strong> – imprint, privacy, defaults for search engines</li><li><strong>Editorial</strong> – e.g. the edit lock while someone else is editing a page</li><li><strong>Kit</strong> – as soon as several kits are installed</li><li><strong>Languages</strong>, <strong>Websites &amp; domains</strong>, <strong>Redirects</strong></li><li>with fluid plus: <strong>Glossary</strong> and <strong>App &amp; icon</strong> (favicon and installable web app)</li></ul>'],
                ['note' => '<p>Many elements use what you enter here automatically – the name in the header, the contact details in the footer, the structured data for search engines. Maintain it once, up to date everywhere.</p>'],
            ],
        ],

        'formulare-und-anfragen' => [
            'title' => 'Forms and inquiries', 'icon' => 'envelope-simple', 'group' => 'website',
            'lead' => 'Click together contact forms, also in steps – stored and sent by email, with an inbox for inquiries.',
            'tutorials' => ['ein-kontaktformular-bauen'],
            'sections' => [
                ['h' => 'The Form element', 'text' => '<p>With fluid plus and YForm you build forms as an element: add fields, mark required fields, validation rules and file upload. You split longer forms into <strong>steps</strong>. Entries are stored and/or sent by email, with a confirmation for the sender. If the mail fails, no entry is lost.</p>'],
                ['h' => 'Inquiries', 'text' => '<p><strong>⋯ → Inquiries …</strong> is the inbox: all received forms to read and tick off – on the website, without the backend.</p>'],
                ['note' => '<p>For mails to arrive, the mailer must be set up (<code>MAILER_DSN</code> and <code>REX_MAILER_FROM</code> in <code>.env.local</code>). Without YForm there are no forms – the rest of fluid plus still works.</p>'],
            ],
        ],

        'news-und-datenlisten' => [
            'title' => 'News and data lists', 'icon' => 'newspaper', 'group' => 'website',
            'lead' => 'News as pages or records, events, projects and lists with their own address per entry.',
            'tutorials' => ['news-einrichten'],
            'sections' => [
                ['h' => 'News', 'text' => '<p>There are two ways to do news: as <strong>pages</strong> below an overview page or as <strong>records</strong> in a YForm table. Both show date, author and tags, sorted by date, with RSS. The <strong>Posts</strong> element lists them as cards or a list, with paging and tag filter; “New post” is right there in the overview. Examples: <a href="/neuigkeiten">News</a> (pages) and <a href="/news-tabelle">News as records</a>.</p>'],
                ['h' => 'Data lists', 'text' => '<p>The <strong>Data list</strong> element shows the entries of a YForm table as cards, a list or a sortable table – with its own address per entry, a search field for visitors and list templates. Events get “Add to calendar” (.ics), entries can appear as sub-items in the menu. Examples under <a href="/daten">Data</a>.</p>'],
                ['h' => 'Editing records on the website', 'text' => '<p>Logged-in editors edit entries directly in the list or on their detail page. Tables with the “Fluid blocks” field have content made of elements – like a page, just as a record.</p>'],
            ],
        ],

        'adressen-seo-und-domains' => [
            'title' => 'URLs, SEO and domains', 'icon' => 'globe', 'group' => 'website',
            'lead' => 'Clean URLs, title and description, multiple domains, redirects, short links and llms.txt.',
            'tutorials' => ['live-gehen'],
            'sections' => [
                ['h' => 'yrewrite and routes', 'text' => '<p>URLs, domains, SEO fields and the sitemap come from <a href="https://github.com/yakamara/yrewrite">yrewrite</a> 3. fluid plus adds <a href="/addon-routes">routes</a>: llms.txt and Markdown versions of pages for AI, short links, redirects with placeholders and 410, a 404 log, IndexNow and optimization hints.</p>'],
                ['h' => 'SEO & AI', 'text' => '<p><strong>⋯ → SEO &amp; AI …</strong> checks the current page or the whole website and sorts hints into “Open”, “Tips” and “Good”, with a score up to 100. You enter title, description and image for social networks in the page settings.</p>'],
                ['h' => 'Multiple domains', 'text' => '<p>Under Website → <strong>Websites &amp; domains</strong>, each domain gets its own starting point in the page tree, its own menu and, if you like, its own design. With routes you log in once and switch between all domains via “Switch domain”.</p>'],
                ['h' => 'App & icon', 'text' => '<p>Favicon, app icons and the installable web app come from the <a href="https://github.com/KLXM/webapp">webapp</a> AddOn: upload an icon, choose name and color – fluid generates all sizes and the manifest.</p>'],
            ],
        ],

        'suche-glossar-karten-und-mehr' => [
            'title' => 'Search, glossary, maps and more', 'icon' => 'magnifying-glass', 'group' => 'website',
            'lead' => 'What else fluid plus brings: search, glossary, charts, maps, video and AI tools.',
            'tutorials' => [],
            'sections' => [
                ['h' => 'Search', 'text' => '<p>The <a href="/addon-search">search</a> AddOn only finds what is publicly on the website – with typo tolerance and results as you type. It reads fluid’s elements and the fields of regular modules. You set the search page under Website.</p>'],
                ['h' => 'Glossary', 'text' => '<p>With <a href="/addon-glossary">glossary</a> the website explains technical terms in the text. Select a term, <strong>Alt + G</strong> – and it’s in the glossary. It is maintained under ⋯ → Glossary.</p>'],
                ['h' => 'Charts, maps, video', 'text' => '<ul><li><a href="/diagramme">Charts</a> with ECharts – enter data as a table or from a source</li><li><a href="/karten">Maps</a> with <a href="/addon-maps">maps</a> – without cookies, everything via your own server</li><li><a href="/video">Video &amp; audio</a> – player with chapters, subtitles, playlist and transcript</li></ul>'],
                ['h' => 'AI tools (MCP)', 'text' => '<p>fluid plus includes an MCP server (endpoint <code>/fluid-mcp</code>). You switch it on and create access keys in the backend under fluid plus → MCP. AI assistants can then read and edit the website with the same rules as the editor.</p>'],
            ],
        ],

        'rollen-und-rechte' => [
            'title' => 'Roles and permissions', 'icon' => 'shield-check', 'group' => 'website',
            'lead' => 'Who may do what: REDAXO roles apply on the website just as in the backend.',
            'tutorials' => [],
            'sections' => [
                ['h' => 'Permissions as in the backend', 'text' => '<p>You create users and roles in the backend. They apply unchanged on the website:</p><ul><li><strong>Categories</strong> – which pages someone may edit</li><li><strong>Modules</strong> – which elements someone may insert and change</li><li><strong>Options</strong> – e.g. “Publish (live version)”, “Move blocks”, “Switch blocks online/offline”, “Copy content”, “Create articles”</li></ul>'],
                ['h' => 'Design in two levels', 'text' => '<p>fluid adds two options: <strong>“fluid: design blocks”</strong> allows the section tab (background, spacing …); <strong>“fluid: design and lock blocks”</strong> additionally allows locking elements. Design and website settings remain reserved for admins.</p>'],
                ['note' => '<p><strong>Tip:</strong> An “Editors” role with permissions for the content pages, all elements and without “Publish” – then a second person approves. The status then shows “Draft – awaiting approval”.</p>'],
            ],
        ],

        // ============================================================ Development

        'eigene-elemente' => [
            'title' => 'Your own elements', 'icon' => 'code', 'group' => 'entwicklung',
            'lead' => 'An element is a small PHP class: fields as attributes, output in output() – fluid handles sidebar, preview and saving.',
            'tutorials' => ['das-erste-eigene-element'],
            'sections' => [
                ['h' => 'Structure', 'text' => '<p>An element is a core module with a different base class. <code>#[AsModule]</code> registers it, <code>#[AsFluidBlock]</code> sets icon, group and variants. The fields are properties with field attributes. <code>$this-&gt;edit(\'feld\')</code> makes a field editable directly on the page. The class lives anywhere under <code>src/</code> of your project or AddOn; after creating it, run <code>php bin/console cache:clear</code> once.</p>'],
                ['code' => [['src/Block/Teaser.php', 'php', "<?php\n\nnamespace Project\\Block;\n\nuse Klxm\\Fluid\\Field\\AsFluidBlock;\nuse Klxm\\Fluid\\Field\\Text;\nuse Klxm\\Fluid\\Field\\Textarea;\nuse Klxm\\FluidPlus\\Kit\\Native\\FluidBlock;\nuse Redaxo\\Core\\Content\\AsModule;\n\nuse function Redaxo\\Core\\View\\escape;\n\n#[AsModule('fluid.teaser', 'Teaser')]\n#[AsFluidBlock(icon: 'star', group: 'Content')]\nfinal class Teaser extends FluidBlock\n{\n    #[Text('Heading', required: true)]\n    public string \$title = '';\n\n    #[Textarea('Text')]\n    public string \$text = '';\n\n    public function output(): string\n    {\n        return '<div class=\"wrap\"><h2' . \$this->edit('title') . '>' . escape(\$this->title) . '</h2>'\n            . '<p' . \$this->edit('text', 'lines') . '>' . nl2br(escape(\$this->text), false) . '</p></div>';\n    }\n}"]], 'h' => 'An element with fluid plus', 'intro' => 'Inherits from FluidBlock of the “NativeCSS” kit. Without fluid plus, you inherit from BlockModule and return the kit in kit().'],
                ['h' => 'Fields', 'text' => '<p>The field attributes in <code>Klxm\\Fluid\\Field</code> are named like those of the core and can do a bit more (<code>width: \'half\'</code>, only for certain <code>variants</code>):</p><ul><li><code>Text</code>, <code>Textarea</code>, <code>Email</code>, <code>Url</code>, <code>Number</code>, <code>Checkbox</code> (switch, <code>bool</code>), <code>Choice</code></li><li><code>DatePicker</code>, <code>TimePicker</code>, <code>DateTimePicker</code>, <code>ArticlePicker</code>, <code>MediaPicker</code></li><li><code>Collection</code> – a list of entries with its own small class (<code>item:</code>)</li><li>only in fluid: <code>RichText</code> (formatted text), <code>Link</code>, <code>Icon</code>, <code>Geo</code>, <code>Hotspots</code>, <code>YFormTable</code>, <code>YFormForm</code></li><li>Markers: <code>Design</code> (field in the Appearance tab), <code>VisibleIf</code> (only show if …), the core’s <code>Fieldset</code> for sections</li></ul><p>Each field is stored in the slice’s JSON column under its name in snake_case.</p>'],
                ['h' => 'Editing on the page', 'text' => '<ul><li><code>$this-&gt;edit(\'title\')</code> – single-line text</li><li><code>$this-&gt;edit(\'text\', \'lines\')</code> – multi-line</li><li><code>$this-&gt;edit(\'text\', \'rich\')</code> – formatted text with the text editor</li><li><code>$this-&gt;edit("items.$i.title")</code> – a field in a list</li></ul><p>You query variants with <code>$this-&gt;context()-&gt;variant()</code>. Instead of <code>output()</code>, the kit can provide a view file <code>views/{typ}.php</code>.</p>'],
                ['note' => '<p>Check: <code>php bin/console fluid:selftest</code>. For editors to see the element, their role needs the module permission for the key (<code>fluid.teaser</code>). More in the <a href="https://github.com/KLXM/fluid/blob/main/docs/entwickler.md">developer reference</a>.</p>'],
            ],
        ],

        'module-und-templates' => [
            'title' => 'Modules and templates with fluid', 'icon' => 'puzzle-piece', 'group' => 'entwicklung',
            'lead' => 'Regular REDAXO modules just work – and so does any template. What you add for elements and design.',
            'tutorials' => ['fluid-in-ein-bestehendes-projekt'],
            'sections' => [
                ['h' => 'Regular modules', 'text' => '<p>fluid shows a core module with field attributes in the sidebar without any change. Non-empty text, textarea and editor fields even become editable directly on the page if their value appears unchanged in the output. Modules with their own <code>input()</code> open the core’s form. In the selection dialog they are in the “REDAXO modules” group. Example and comparison: <a href="/native-module">Native modules</a>.</p>'],
                ['h' => 'From module to element', 'text' => '<p>A module becomes an element when it inherits from <code>FluidBlock</code> (or <code>BlockModule</code>), carries <code>#[AsFluidBlock]</code> and uses <code>$this-&gt;edit()</code> in its output. Then you get variants, sections, kits and editing in columns. Everything step by step: <a href="/vom-modul-zum-element">From module to element</a>.</p>'],
                ['code' => [['template.php', 'php', "<!doctype html>\n<html <?= \\Klxm\\Fluid\\KitHead::htmlAttributes() ?>>\n<head>\n    <?= \\Klxm\\Fluid\\KitHead::render() ?>\n</head>\n<body>\n    <?= \$this->getArticle() ?>\n</body>\n</html>"]], 'h' => 'Your own template', 'intro' => 'Editing and regular modules work with any template. For fluid’s elements and design, add two lines: title, SEO, styles and scripts of the kit.'],
                ['code' => [['template.php', 'php', "use Klxm\\Nav\\Nav;\nuse Klxm\\Nav\\NavItem;\n\necho '<ul>' . new Nav(depth: 1)->walk(static fn (NavItem \$item, Closure \$children): string\n    => '<li><a href=\"' . escape(\$item->url) . '\">' . escape(\$item->label) . '</a>'\n    . (\$item->hasChildren() ? '<ul>' . \$children() . '</ul>' : '') . '</li>') . '</ul>';"]], 'h' => 'Navigation', 'intro' => 'fluid plus builds its menu with klxm/nav – usable in your own template just the same. Per domain, the menu starts at its starting point.'],
            ],
        ],

        'eigenes-kit-bauen' => [
            'title' => 'Building your own kit', 'icon' => 'cube', 'group' => 'entwicklung',
            'lead' => 'From the kit class through your own views, CSS, design editor, fonts and text formats to a standalone kit with its own elements – step by step with code.',
            'tutorials' => ['ein-eigenes-kit'],
            'sections' => [
                ['h' => 'What a kit is', 'text' => '<p>A kit decides how the whole website looks: page frame with header, menu and footer, CSS, the output of every element, the options in the design editor, the text formats in the editor and the fonts. Technically it is a class with <code>#[AsFluidKit]</code> plus a folder of files – usually you don’t write any methods.</p><p><strong>Content belongs to no kit.</strong> Elements such as <code>fluid.hero</code> or <code>fluid.cards</code> only store their data; the selected kit renders them. Switch the kit and every page stays, in the new look.</p>'],
                ['h' => 'Three ways to your own kit', 'text' => '<dl><dt>Derived kit (<code>parent: \'native\'</code>)</dt><dd>The usual way with fluid plus: your kit inherits everything from the “NativeCSS” kit and only brings what it changes – its own CSS, single views, a different template. All elements are there right away, and fluid plus updates arrive too.</dd><dt>Standalone kit</dt><dd>Your own CSS framework, your own elements, your own page frame – without a parent kit. That is how the Bulma example kit is built; it only needs REDAXO fluid, not fluid plus.</dd><dt>Design only, for your own template</dt><dd>Without fluid plus and without elements: an empty kit class with <code>kit.php</code>, so the design editor changes colours and shapes of your existing template.</dd></dl>'],
                ['code' => [['Terminal', 'bash', 'php bin/console fluid:kit:create nature --label="Nature" --view=hero,cards --template']], 'h' => 'Step 1: create the skeleton', 'intro' => 'Creates src/Kit/Nature/ in the project. Without --parent the kit inherits from “native”. --view copies the named views for you to adapt, --template copies the page frame.'],
                ['h' => 'What’s in the folder', 'text' => '<dl><dt><code>NatureKit.php</code></dt><dd>The registration: key, name and parent kit.</dd><dt><code>kit.php</code></dt><dd>The definition – only what differs from the parent kit.</dd><dt><code>assets/css/kit.css</code></dt><dd>Your CSS, loaded after the parent kit’s.</dd><dt><code>views/hero.php</code>, <code>views/cards.php</code></dt><dd>Copied output of single elements.</dd><dt><code>template.view.php</code></dt><dd>The copied page frame (header, menu, footer).</dd></dl><p>Every file in the kit folder replaces the parent kit’s file of the same name; anything missing comes from there. Delete a copied view and the kit uses the parent’s again.</p>'],
                ['code' => [['src/Kit/Nature/NatureKit.php', 'php', <<<'PHP'
<?php

namespace Project\Kit\Nature;

use Klxm\Fluid\AsFluidKit;
use Klxm\Fluid\Kit;

#[AsFluidKit('nature', 'Nature', parent: 'native')]
final class NatureKit extends Kit {}
PHP]], 'h' => 'Step 2: the kit class', 'intro' => 'Key (lower case, no spaces), name in the selection and the parent kit. After adding a class, run php bin/console cache:clear once.'],
                ['code' => [['src/Kit/Nature/kit.php', 'php', <<<'PHP'
<?php

return [
    'label' => 'Nature',
    'css' => ['css/kit.css'],                          // stylesheets on every page (appended)
    'backgrounds' => ['sand' => 'Sand'],               // new section background, CSS class bg-sand
    'assets' => ['css/b-gallery.css' => ['gallery']],  // CSS only on pages with a gallery
    'blocks' => [
        'hero' => ['variants' => ['leaf' => 'With leaf']],  // new variant of the hero
    ],
    'design' => $parent['design'],                     // style editor of the parent kit
];
PHP]], 'h' => 'Step 3: kit.php – only the differences', 'intro' => '$parent holds the parent kit’s definition. backgrounds and assets are merged per key, css is appended, text is merged per group, everything else is replaced. Under blocks, variants are merged and fields appended.'],
                ['code' => [['src/Kit/Nature/views/hero.php', 'php', <<<'PHP'
<?php
/** @var Klxm\Fluid\Block $b  @var array $d */
$leaf = 'leaf' === $b->variant();
?>
<div class="wrap nature-hero<?= $leaf ? ' nature-hero--leaf' : '' ?>">
  <h1<?= $b->edit('title') ?>><?= e($d['title'] ?? '') ?></h1>
  <?php if ('' !== ($d['text'] ?? '') || is_editing()): ?>
    <p<?= $b->edit('text', 'lines') ?>><?= nl2br(e($d['text'] ?? ''), false) ?></p>
  <?php endif ?>
</div>
PHP]], 'h' => 'Step 4: replace an output', 'intro' => 'A view gets the element as $b and its data as $d. $b->edit(\'field\') makes the text editable on the page, $b->variant() returns the chosen variant – here the new “Mit Blatt” variant from kit.php. An element’s fields are defined in its class (fluid plus: kits/native/src/Module/).'],
                ['h' => 'Step 5: CSS and files', 'text' => '<ul><li><code>assets/css/kit.css</code> loads on every page, after the parent kit’s CSS – your rules win without <code>!important</code>.</li><li>CSS that only one element needs belongs under <code>assets</code> in <code>kit.php</code>: it only loads on pages that use the element.</li><li>A file with the same name as in the parent kit (e.g. <code>assets/css/b-cards.css</code>) replaces that file.</li><li>REDAXO fluid publishes the files to <code>assets/fluid-kits/nature/</code> – completely on <code>php bin/console migrate</code>, otherwise per file as soon as it changes. Relative paths in the CSS point to the kit’s <code>assets</code> folder.</li><li>No <code>style</code> attributes and no inline JavaScript in the HTML: the website runs with a Content Security Policy.</li></ul>'],
                ['code' => [['src/Kit/Nature/kit.php', 'php', <<<'PHP'
'design' => ['groups' => [
    ['id' => 'colours', 'label' => 'Colours', 'tokens' => [
        ['name' => 'accent', 'label' => 'Accent', 'type' => 'color', 'var' => '--accent', 'default' => '#2f6b3b'],
        ['name' => 'radius', 'label' => 'Corners', 'type' => 'range', 'var' => '--radius', 'min' => 0, 'max' => 2, 'step' => 0.125, 'default' => 0.5, 'unit' => 'rem'],
        ['name' => 'scheme', 'label' => 'Colour scheme', 'type' => 'choice', 'class' => 'theme-{value}', 'default' => 'auto',
            'options' => ['auto' => 'Automatic', 'light' => 'Light', 'dark' => 'Dark']],
    ]],
]],
PHP], ['assets/css/kit.css', 'css', <<<'CSS'
.nature-hero { border-radius: var(--radius); }
.nature-hero h1 { color: var(--accent); }
CSS]], 'h' => 'Step 6: the design editor', 'intro' => 'Every value in the design editor is a token: colour, slider, choice or font. It ends up on the page as a CSS variable (var) or class (class), and your CSS uses it. Each kit stores its own design values; as long as your kit has none, it takes over the parent kit’s.'],
                ['code' => [['src/Kit/Nature/design.php', 'php', <<<'PHP'
'fonts' => [
    'fraunces' => ['label' => 'Fraunces', 'stack' => 'Fraunces,ui-serif,Georgia,serif', 'fontsource' => 'fraunces'],
    'lato' => ['label' => 'Lato', 'stack' => 'Lato,ui-sans-serif,sans-serif', 'fontsource' => 'lato',
        'variable' => false, 'weights' => [300, 400, 700]],
],
PHP]], 'h' => 'Step 7: fonts', 'intro' => 'Kits don’t ship font files. They name their fonts, and klxm/fonts fetches them once from the catalogue on php bin/console migrate and then serves them from your own domain. Until then, stack applies. In the design editor they are chosen through tokens of type font.'],
                ['code' => [['src/Kit/Nature/kit.php', 'php', <<<'PHP'
'text' => [
    'paragraphs' => ['t-quote' => 'Large quote'],
    'headings' => ['h-line' => 'With line'],
    'colors' => ['c-brand' => ['label' => 'Brand colour', 'swatch' => 'accent']],
    'lists' => ['list-steps' => ['label' => 'Steps', 'list' => 'ol']],
    'links' => ['button' => 'Button'],
    'design' => ['font_head' => 'Like headings'],
],
PHP]], 'h' => 'Step 8: text formats in the editor', 'intro' => 'What editors can apply in text comes with the kit, matching its CSS: paragraph, heading, colour, list and link formats as class => label. Under design, fonts and colours of the design editor become text formats. The output keeps only these classes.'],
                ['h' => 'Standalone: a kit with its own elements', 'text' => '<p>Without a parent kit, the kit brings everything itself. The kit class says where its files are (<code>path()</code>) and builds the page head (<code>head()</code>) with the helpers <code>titleTags()</code>, <code>stylesheets()</code> and <code>script()</code>. Every element is a module like any other: fields as properties, <code>output()</code> for the HTML – and <code>kit()</code> says which kit it belongs to. The page frame is an ordinary template with <code>#[AsTemplate]</code>.</p>'],
                ['code' => [['src/Module/Notice.php', 'php', <<<'PHP'
#[AsModule('nature.notice', 'Notice')]
#[AsFluidBlock(icon: 'info', group: 'Content', nestable: true)]
final class Notice extends BlockModule
{
    #[Text('Heading')]
    public string $title = '';

    #[Textarea('Text')]
    public string $text = '';

    public static function kit(): Kit
    {
        return NatureKit::instance();
    }

    public function output(): string
    {
        return '<aside class="notice"><h3' . $this->edit('title') . '>' . escape($this->title) . '</h3>'
            . '<p' . $this->edit('text', 'lines') . '>' . nl2br(escape($this->text), false) . '</p></aside>';
    }
}
PHP]], 'h' => 'Your own element', 'intro' => 'This is what an element in a standalone kit looks like. The key carries the kit’s key (nature.notice), nestable: true allows the element in columns. The Bulma example kit has twelve commented elements to learn from.'],
                ['code' => [['template.view.php', 'php', <<<'PHP'
<!DOCTYPE html>
<html lang="de" <?= KitHead::htmlAttributes() ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= KitHead::render() ?>
</head>
<body>
    <main id="main"><?= $content->renderContent() ?></main>
</body>
</html>
PHP]], 'h' => 'The page frame', 'intro' => 'Two lines are enough: KitHead::render() writes the title, SEO data, the kit’s styles and only the CSS of elements the page actually uses. KitHead::htmlAttributes() puts the design’s classes on <html>. No <title> of your own. Build the menu with klxm/nav, for example.'],
                ['h' => 'Select, per domain, distribute', 'text' => '<ul><li><strong>Select:</strong> as soon as there is more than one kit, admins pick it on the website under ⋯ → Website → Kit. Content stays.</li><li><strong>Check:</strong> select the kit, look at a few pages – light and dark, on a phone – and click every changed element once in edit mode.</li><li><strong>Per domain:</strong> the <code>FLUID_KIT</code> extension point picks the kit per request.</li><li><strong>For several projects:</strong> a kit as a Composer package must be an add-on (<code>"type": "redaxo-addon"</code> with an add-on class). REDAXO only looks for attribute classes in the project and in active add-ons.</li></ul>'],
                ['code' => [['src/Project.php', 'php', <<<'PHP'
Extension::register('FLUID_KIT', static fn (ExtensionPoint $ep) =>
    'shop.example.org' === Request::server('HTTP_HOST', 'string', '') ? 'nature' : $ep->subject);
PHP], ['composer.json', 'json', <<<'JSON'
{
    "name": "acme/fluid-kit-nature",
    "type": "redaxo-addon",
    "require": { "klxm/fluid": "^1.0@beta" },
    "autoload": { "psr-4": { "Acme\\FluidKitNature\\": "src/" } },
    "extra": { "redaxo": { "addon-class": "Acme\\FluidKitNature\\NatureAddon" } }
}
JSON]], 'h' => 'Kit per domain and as a package', 'intro' => 'Top: a different kit for a second domain. Bottom: the kit as its own add-on; NatureAddon is an empty add-on class, the kit class, kit.php, views/ and assets/ sit next to it in src/.'],
                ['note' => '<ul><li><strong>Kit doesn’t show up in the selection:</strong> run <code>php bin/console cache:clear</code> after adding a class; as a package it must be an active add-on.</li><li><strong>CSS doesn’t arrive:</strong> <code>php bin/console migrate</code> publishes the files; give the path in <code>kit.php</code> without <code>assets/</code> (<code>css/kit.css</code>).</li><li><strong>Design editor changes nothing:</strong> the CSS must use the token’s variable (<code>var(--accent)</code>).</li><li><strong>Text not editable:</strong> the view lacks <code>$b-&gt;edit(\'field\')</code> on the HTML element.</li><li><strong>Formatting disappears:</strong> the output keeps only classes from <code>text</code> in <code>kit.php</code>.</li></ul><p>The complete example with twelve elements: <a href="https://bulma.fluid.klxm.de/">bulma.fluid.klxm.de</a>, code on <a href="https://github.com/KLXM/fluid_kit_bulma">GitHub</a>. More on the kit system: <a href="/eigenes-kit">Own kit</a>.</p>', 'h' => 'Pitfalls'],
            ],
        ],

        'erweitern-fuer-addons' => [
            'title' => 'Extending: interfaces for AddOns', 'icon' => 'plug', 'group' => 'entwicklung',
            'lead' => 'Your own dialogs, panels, field types, content sets and API actions – registered via attributes as in the core.',
            'tutorials' => [],
            'sections' => [
                ['h' => 'Attributes', 'text' => '<ul><li><code>#[AsFluidDialog]</code> – your own dialog, e.g. on images (button in the element’s bar)</li><li><code>#[AsFluidPanel]</code> – your own panel in the page settings, based on a core <code>MetaSchema</code></li><li><code>#[AsFluidFieldType]</code> – a field type of another AddOn in the sidebar (example: data_picker)</li><li><code>#[AsFluidApi]</code> – your own action for the editor, in the browser with <code>await window.fluid.api(\'x.y\', data)</code></li><li><code>#[AsFluidDemo]</code> – your own content set for <code>fluid:demo --set=…</code> (this is how fluid starter and this website are created)</li><li><code>#[AsFluidSelfTest]</code> – your own checks for <code>fluid:selftest</code></li></ul>'],
                ['code' => [['src/Project.php', 'php', "// kit per domain\nExtension::register('FLUID_KIT', static fn (ExtensionPoint \$ep) =>\n    'shop.example.org' === Request::server('HTTP_HOST', 'string', '') ? 'nature' : \$ep->subject);\n\n// hide the design editor for everyone\nExtension::register('FLUID_EDITOR_CONFIG', static fn (ExtensionPoint \$ep): array =>\n    ['design' => null] + (array) \$ep->subject);"]], 'h' => 'Extension points', 'intro' => 'At all important places: FLUID_BLOCK_DEFINITION, FLUID_BLOCK_VIEW, FLUID_SETTINGS_SCHEMA, FLUID_EDITOR_CONFIG, FLUID_KIT, FLUID_PAGE_SETTINGS and more. Two examples for boot() in the project:'],
                ['note' => '<p>The rule for AddOns that use fluid only optionally: files that inherit from fluid classes start with <code>if (!class_exists(FluidBlock::class)) { return; }</code>. The complete list is in the <a href="https://github.com/KLXM/fluid/blob/main/docs/erweiterungs-api.md">extension API</a>; examples under <a href="/erweitern">Extending</a>.</p>'],
            ],
        ],

        'konsole-und-betrieb' => [
            'title' => 'Console and operation', 'icon' => 'terminal-window', 'group' => 'entwicklung',
            'lead' => 'fluid’s commands, updates, self test and common problems.',
            'tutorials' => ['live-gehen'],
            'sections' => [
                ['h' => 'Commands', 'text' => '<ul><li><code>fluid:demo</code> – create content sets: <code>--set=starter</code>, <code>--page=slug</code> for single pages, <code>--update</code> refills existing pages, <code>--lang=en</code> creates the translation, <code>--media</code> fetches the images</li><li><code>fluid:kit:create &lt;key&gt;</code> – scaffold for a kit (<code>--label</code>, <code>--parent</code>, <code>--view</code>, <code>--template</code>)</li><li><code>fluid:selftest</code> – checks setup, elements and extensions</li><li><code>fluid:upgrade:defaults</code> – apply new default values to existing elements (runs with <code>migrate</code>)</li><li><code>fluid:upgrade:slices</code> – move old databases (columns <code>value1</code> …) into the core’s JSON column</li><li><code>fluid:kit:ncss-update</code> (fluid plus) – update NativeCSS in the kit</li></ul>'],
                ['h' => 'Common problems', 'text' => '<dl><dt>“PHP … is too old”</dt><dd>REDAXO 6 needs PHP 8.5: <code>PHP=/pfad/zu/php8.5 bash install-dev.sh meine-seite</code></dd><dt>The website has no colors and fonts</dt><dd>The web server doesn’t point to <code>public</code>.</dd><dt>Subpages return 404, the home page works</dt><dd>The rewrite rules are missing (see Installation).</dd><dt>After <code>composer update</code> something looks old</dt><dd><code>php bin/console migrate</code> copies the assets again.</dd><dt>Forgot your password</dt><dd><code>php bin/console user:set-password admin</code></dd></dl>'],
            ],
        ],
    ],
];
