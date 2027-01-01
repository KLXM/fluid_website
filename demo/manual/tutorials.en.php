<?php

/*
 * Tutorials of REDAXO fluid (English). Structure: see demo/manual.php. German: tutorials.php (same keys, same order).
 * 'top' => true: page in the top menu level instead of under “Tutorials” (Getting started).
 */

return [
    'eyebrow' => 'REDAXO fluid',
    'title' => 'Tutorials.',
    'lead' => 'Step by step through individual tasks – with goal, prerequisites, code and the typical pitfalls.',
    'cta_title' => 'Look things up instead of following along?',
    'cta_text' => 'The manual has everything about a topic in one place – for reading and looking things up.',
    'cta_button2' => 'Getting started',

    'tracks' => [
        'website' => ['title' => 'Build a website', 'for' => 'For beginners and admins', 'lead' => 'From installation to a finished website online – without your own modules.'],
        'redaktion' => ['title' => 'Editing content', 'for' => 'For editors', 'lead' => 'Everyday work on the website in a few minutes.'],
        'entwicklung' => ['title' => 'Development', 'for' => 'For developers', 'lead' => 'Your own elements, your own kits and fluid in existing projects.'],
    ],

    'tutorials' => [

        // ============================================================ Build a website

        'erste-schritte' => [
            'title' => 'Getting started', 'top' => true, 'track' => 'website', 'level' => 'Beginner', 'minutes' => 15, 'icon' => 'rocket',
            'summary' => 'From zero to your own website with fluid starter in 15 minutes – install, log in, change, publish.',
            'goal' => 'A working website with REDAXO 6 and fluid plus on your computer that you edit directly on the page.',
            'needs' => ['PHP 8.5 and MySQL 8.4 or MariaDB 10.11', 'git and a terminal', 'about 15 minutes'],
            'result' => 'fluid starter runs at http://127.0.0.1:8000/ – with Home, Services, About us, Contact, Imprint and Privacy, ready for your content.',
            'steps' => [
                ['title' => 'Check the prerequisites', 'text' => '<p>Open a terminal and check PHP: <code>php -v</code> must show <strong>8.5</strong>. On a Mac you get PHP 8.5 with Herd or <code>brew install php</code>, on Windows with Laragon. Herd, Laragon and MAMP include MySQL or MariaDB; otherwise DBngin helps. <code>git --version</code> should print a version. The script downloads Composer itself if it is missing.</p>', 'code' => [['Terminal', 'bash', "php -v\ngit --version"]]],
                ['title' => 'Install', 'text' => '<p>Change to the folder where the website should be created, download the install script and run it. It creates the folder <code>meine-seite</code>, installs REDAXO 6, YForm 6, fluid plus and fluid starter and starts a server. If it can’t connect as <code>root</code> without a password, it asks for the database.</p>', 'code' => [['Terminal', 'bash', "curl -fsSLO https://raw.githubusercontent.com/KLXM/fluid/main/install-dev.sh\nbash install-dev.sh meine-seite\n\n# with your own database:\n# bash install-dev.sh meine-seite --db mysql://root:geheim@127.0.0.1:3306/meine_seite"]]],
                ['title' => 'Note the password', 'text' => '<p>After about a minute, the terminal shows the addresses of the website and the backend, the user <code>admin</code> and a generated password. <strong>Write down the password</strong> – it isn’t stored anywhere. The server is running now; <code>Ctrl + C</code> stops it.</p>'],
                ['title' => 'Log in', 'text' => '<p>Open <code>http://127.0.0.1:8000/redaxo/</code> and log in with <code>admin</code> and your password. Click the website’s name at the top of the backend – or open <code>http://127.0.0.1:8000/</code>. Because you are logged in, the fluid bar appears at the top of the website.</p>'],
                ['title' => 'Change your first text', 'text' => '<p>Click <strong>Edit</strong> in the bar. Click into the large heading of the home page and type the name of your company or project. The status in the bar switches to “Unsaved”. Click <strong>Save</strong> (or ⌘ S / Ctrl + S).</p>'],
                ['title' => 'Enter name and contact', 'text' => '<p>Open <strong>⋯ → Website …</strong>. In the <strong>Basic data</strong> tab you enter name and logo, under <strong>Contact &amp; hours</strong> address, phone, email and opening hours. Header, footer and the “Contact” element pick up the details automatically.</p>'],
                ['title' => 'Choose a design', 'text' => '<p>Click <strong>Design</strong> in the bar. Try the presets – each one shows up on the page immediately. If you like one, click <strong>Save</strong>. Afterwards you adjust colors and fonts in the “Colors” and “Typography” groups.</p>'],
                ['title' => 'Publish', 'text' => '<p>So far your changes are in the draft. Visitors still see the old version – try it in a private window. Click <strong>Publish</strong>: now the home page is live.</p>'],
                ['title' => 'Continue later', 'text' => '<p>Later you restart the server in the website’s folder. With Herd, Laragon, MAMP or Apache, point a host to the <code>public</code> folder instead.</p>', 'code' => [['Terminal', 'bash', "cd meine-seite\nphp -S 127.0.0.1:8000 -t public dev-router.php"]]],
            ],
            'tips' => ['The page <strong>How this website is built</strong> (not in the menu) explains which elements fluid starter uses – and how you change them.', 'Imprint and Privacy contain placeholders. Replace them before the website goes online.', 'Start without any content: <code>--empty</code>. Only the core for your own modules: <code>--core</code>. A custom kit to look at: <code>--bulma</code>.'],
            'pitfalls' => ['“PHP … is too old”: specify the right PHP version – <code>PHP=/pfad/zu/php8.5 bash install-dev.sh meine-seite</code>.', '“No connection to the database”: MAMP, for example, uses port 8889 and root/root – <code>--db mysql://root:root@127.0.0.1:8889/meine_seite</code>.', 'The website has no colors: the server doesn’t point to <code>public</code> – don’t forget <code>-t public</code> with the PHP server.', 'Forgot your password: <code>php bin/console user:set-password admin</code>.'],
            'manual' => ['installation-und-einrichtung', 'auf-der-website-bearbeiten', 'website-einstellungen'],
        ],

        'das-design-anpassen' => [
            'title' => 'Customizing the design', 'track' => 'website', 'level' => 'Beginner', 'minutes' => 10, 'icon' => 'palette',
            'summary' => 'Choose a preset, set colors and fonts, style header and footer – and give an area its own style.',
            'goal' => 'Your website looks like you: your own colors, your own font, a fitting header and footer.',
            'needs' => ['A website with fluid plus (e.g. from “Getting started”)', 'An account with admin permissions'],
            'result' => 'A saved design for the whole website and – if you like – a separate style for one area.',
            'steps' => [
                ['title' => 'Open Design', 'text' => '<p>On the website, click <strong>Design</strong> in the bar. At the top are the <strong>Presets</strong>, below them the groups Colors, Typography, Shape &amp; space, Header &amp; footer and Motion &amp; color scheme.</p>'],
                ['title' => 'Choose a preset', 'text' => '<p>Click through the presets – for example “Craft business · Terracotta”, “Law firm · Midnight blue &amp; serif” or “Health · Clear &amp; accessible”. Each one shows up immediately. The best fit is your starting point.</p>'],
                ['title' => 'Set colors', 'text' => '<p>In <strong>Colors</strong> you change accent, headings, background and more – each with a value for the light and the dark color scheme. The <strong>Check contrast</strong> indicator warns you when text becomes hard to read.</p>'],
                ['title' => 'Choose fonts', 'text' => '<p>In <strong>Typography</strong> you choose fonts for body text and headings. <strong>Find more fonts …</strong> searches all Google Fonts with preview. The chosen font is served from your own server – visitors load nothing from Google.</p>'],
                ['title' => 'Header and footer', 'text' => '<p>In <strong>Header &amp; footer</strong> you set layout and behavior: bar, centered or sidebar; visible or hidden when scrolling; footer with columns or a large wordmark. You maintain the button in the header and the footer texts under ⋯ → Website → Header, footer &amp; notice.</p>'],
                ['title' => 'Save', 'text' => '<p><strong>Save</strong> applies the design to the whole website – live immediately, without publishing.</p>'],
                ['title' => 'Style an area differently', 'text' => '<p>Open a page of the area and then <strong>Design</strong>. At the top, set <strong>Applies to</strong> to “Section … with all its pages” (or “Only this page”). Now you change colors and logo only there; the area inherits everything else. “Remove own style” resets it.</p>'],
            ],
            'tips' => ['Visitors can adjust things themselves: the <strong>Display</strong> button (Website → Header, footer &amp; notice) offers color scheme, contrast, font size and more.', 'A preset is just the beginning: after choosing one, you may change everything.'],
            'pitfalls' => ['“Design” is missing from the bar? Then your account has no admin permissions.', 'Very light accent colors on a white background fail the contrast check – then better use “Strong accent” for text.'],
            'manual' => ['design-und-vorlagen'],
        ],

        'ein-kontaktformular-bauen' => [
            'title' => 'Building a contact form', 'track' => 'website', 'level' => 'Basics', 'minutes' => 15, 'icon' => 'envelope-simple',
            'summary' => 'Click together a form, set up mail and read inquiries in the inbox on the website.',
            'goal' => 'Visitors write to you via a form; you get an email and see every inquiry in the inbox.',
            'needs' => ['A website with fluid plus and YForm', 'Access to a mail server (SMTP) for sending'],
            'result' => 'A form on the contact page, a confirmation to senders, inquiries under ⋯ → Inquiries.',
            'steps' => [
                ['title' => 'Set up mail sending', 'text' => '<p>Enter the mailer in <code>.env.local</code> in the project folder. Without these settings, the form stores entries but doesn’t send any mail.</p>', 'code' => [['.env.local', 'env', "MAILER_DSN=smtp://benutzer:passwort@smtp.example.org:587\nREX_MAILER_FROM=website@example.org"]]],
                ['title' => 'Insert the element', 'text' => '<p>Open the contact page, click <strong>Edit</strong>, then <strong>+</strong> below an element and choose <strong>Form</strong> (Data group).</p>'],
                ['title' => 'Create fields', 'text' => '<p>Under <strong>Fields of the own form</strong> you create the fields: single line “Name”, email “Email”, single line or notice text for the message, a checkbox for the privacy policy. Mark required fields. A <strong>— New step —</strong> field splits long forms into steps.</p>'],
                ['title' => 'What happens after submitting', 'text' => '<p>Under <strong>After submitting</strong> choose “Save and send by email”. Enter your address and a subject under <strong>Email to</strong>. Turn on <strong>Confirmation to the sender</strong> if visitors should get a copy, and write the <strong>Text after submitting</strong>.</p>'],
                ['title' => 'Apply and publish', 'text' => '<p><strong>Apply</strong>, then <strong>Publish</strong>. Open the page in a private window and send yourself an inquiry.</p>'],
                ['title' => 'Read inquiries', 'text' => '<p>Back on the website (logged in): <strong>⋯ → Inquiries …</strong> shows everything received. Even if a mail didn’t go out, the inquiry is stored here.</p>'],
            ],
            'tips' => ['The “Contact” element shows address, hours and map from the website settings – a form fits nicely next to it in a two-column layout.', 'Your own YForm table as the target: choose “Save in” – fields with the same name are taken over.'],
            'pitfalls' => ['The form shows “email recipient missing”: there is no address under “Email to”.', 'No mails arrive: <code>MAILER_DSN</code> is missing or is <code>null://null</code> (that’s what the install script sets).', 'No “Form” element in the selection: YForm is not installed.'],
            'manual' => ['formulare-und-anfragen'],
        ],

        'news-einrichten' => [
            'title' => 'Setting up news', 'track' => 'website', 'level' => 'Basics', 'minutes' => 10, 'icon' => 'newspaper',
            'summary' => 'Create a news area, write posts and show them on the home page.',
            'goal' => 'Current posts with date, author and tags – as an overview, on the home page and as RSS.',
            'needs' => ['A website with fluid plus'],
            'result' => 'A “News” page with posts, the latest three on the home page.',
            'steps' => [
                ['title' => 'Create the overview page', 'text' => '<p><strong>⋯ → New page …</strong>, title “News”, kind “Menu item”, content “Empty page”, <strong>Create &amp; edit</strong>.</p>'],
                ['title' => 'Make it a news area', 'text' => '<p><strong>⋯ → Page settings …</strong>, in the <strong>News</strong> panel tick <strong>News area – subpages are posts</strong> and save.</p>'],
                ['title' => 'Show posts', 'text' => '<p>Insert the <strong>Posts</strong> element on the “News” page. Set <strong>Posts per page</strong>, turn on <strong>Paging</strong> and <strong>Show tags for filtering</strong>.</p>'],
                ['title' => 'Write the first post', 'text' => '<p>In the overview, logged-in editors see <strong>New post</strong>. Enter a title, insert text and an image. In the <strong>Post</strong> panel of the page settings you set date, author and tags (separated by commas).</p>'],
                ['title' => 'Show on the home page', 'text' => '<p>Also insert <strong>Posts</strong> on the home page, variant “Cards”, at most 3, with an “All posts” link to the news page.</p>'],
                ['title' => 'Publish', 'text' => '<p>Publish the post, the news page and the home page. The RSS feed is at the news page’s address with <code>?feed=rss</code>.</p>'],
            ],
            'tips' => ['News as <strong>records</strong> instead of pages: the YForm table “News” already exists after <code>migrate</code> – example under <a href="/news-tabelle">News as records</a>.', 'With records, a date in the future schedules a post.'],
            'pitfalls' => ['The overview stays empty: the post is still offline or not published.', 'Posts appear in the menu: remove them in the page tree with “hide from menu”.'],
            'manual' => ['news-und-datenlisten'],
        ],

        'live-gehen' => [
            'title' => 'Going live', 'track' => 'website', 'level' => 'Advanced', 'minutes' => 45, 'icon' => 'globe',
            'summary' => 'Move the website from your computer to a server – with domain, mail and clean URLs.',
            'goal' => 'Your website runs under your domain, forms send mail, search engines find the sitemap.',
            'needs' => ['A server or web hosting with PHP 8.5, MySQL/MariaDB, SSH and Composer', 'A domain pointing to the server', 'The website from “Getting started” (finished locally)'],
            'result' => 'The website is online; you keep developing locally and deploy updates with Composer.',
            'steps' => [
                ['title' => 'Project in Git', 'text' => '<p>Put the project into a Git repository. <code>vendor/</code>, <code>var/</code> and <code>.env.local</code> don’t belong in it – the REDAXO 6 skeleton comes with a suitable <code>.gitignore</code>.</p>'],
                ['title' => 'Onto the server', 'text' => '<p>Clone the project onto the server and install the packages without development tools.</p>', 'code' => [['Terminal (server)', 'bash', "git clone git@example.org:meine-seite.git\ncd meine-seite\ncomposer install --no-dev --optimize-autoloader"]]],
                ['title' => 'Root on public', 'text' => '<p>Set the domain’s document root to the <code>public</code> folder (in Plesk: Hosting settings → Document root). Apache needs the rules for clean URLs in <code>public/.htaccess</code> – see the manual, Installation.</p>'],
                ['title' => 'Database and credentials', 'text' => '<p>Create a database on the server and transfer the local one with a dump. The credentials go into <code>.env.local</code> on the server – never into the repository.</p>', 'code' => [['.env.local (server)', 'env', "DATABASE_URL=mysql://benutzer:passwort@127.0.0.1:3306/meine_seite\nMAILER_DSN=smtp://benutzer:passwort@smtp.example.org:587\nREX_MAILER_FROM=website@example.org"]]],
                ['title' => 'Transfer media', 'text' => '<p>Copy <code>public/media/</code> from your computer to the server, for example with <code>rsync</code>.</p>', 'code' => [['Terminal (local)', 'bash', 'rsync -av public/media/ benutzer@example.org:meine-seite/public/media/']]],
                ['title' => 'Migrate and check', 'text' => '<p>On the server, migrate once, clear the cache and run the self test.</p>', 'code' => [['Terminal (server)', 'bash', "php bin/console migrate\nphp bin/console cache:clear\nphp bin/console fluid:selftest"]]],
                ['title' => 'Domain in yrewrite', 'text' => '<p>In the backend under yrewrite, enter the domain (without <code>http</code>, e.g. <code>www.example.org</code>) and choose the start article. After that, the sitemap and robots.txt respond under the domain.</p>'],
                ['title' => 'Deploying updates', 'text' => '<p>Locally <code>composer update</code>, test, commit. On the server <code>git pull</code>, <code>composer install --no-dev</code>, <code>php bin/console migrate</code>. Always back up the database and media first.</p>'],
            ],
            'tips' => ['The install script is for development only – on the server you use Composer directly.', 'After the move, open every address in the sitemap once: each should return 200.'],
            'pitfalls' => ['Never copy the local database over a live database that already contains inquiries or changes – back it up first.', 'Subpages return 404: rewrite rules are missing or the root doesn’t point to <code>public</code>.', 'No colors and fonts: you forgot <code>php bin/console migrate</code> – it copies the assets.'],
            'manual' => ['installation-und-einrichtung', 'adressen-seo-und-domains', 'konsole-und-betrieb'],
        ],

        // ============================================================ Editing content

        'die-erste-aenderung' => [
            'title' => 'Your first change on the page', 'track' => 'redaktion', 'level' => 'Beginner', 'minutes' => 5, 'icon' => 'pencil-simple',
            'summary' => 'Log in, edit, change text, swap an image, save – everyday work in five minutes.',
            'goal' => 'You change a text and an image on a page and save it in the draft.',
            'needs' => ['An account for the website (you get it from your administrator)'],
            'result' => 'The page is changed and saved in the draft – ready to publish.',
            'steps' => [
                ['title' => 'Log in', 'text' => '<p>Open the website’s address with <code>/redaxo/</code> at the end, log in and click the website’s name at the top. The fluid bar appears.</p>'],
                ['title' => 'Turn on editing', 'text' => '<p>Click <strong>Edit</strong> in the bar. When you now hover over the page, each element shows a frame and its bar.</p>'],
                ['title' => 'Change text', 'text' => '<p>Click into a text and type. When you select text, the toolbar appears for bold, link, list and the formats of the design.</p>'],
                ['title' => 'Swap an image', 'text' => '<p>Click <strong>Edit</strong> in the element’s bar. In the sidebar, click <strong>Select</strong> at the image, choose an image or <strong>Upload</strong>. The page shows it immediately. <strong>Apply</strong>.</p>'],
                ['title' => 'Adjust the crop', 'text' => '<p>If the subject isn’t positioned well, click <strong>Adjust here</strong> on the image and drag the crop into place. This only applies to this spot.</p>'],
                ['title' => 'Save', 'text' => '<p><strong>Save</strong> (⌘ S / Ctrl + S). The status shows “Draft – not published”: visitors still see the old version.</p>'],
            ],
            'tips' => ['Typo? ⌘ Z / Ctrl + Z undoes it – outside a text even whole steps on elements.', 'Notes for colleagues: <code>[# please check #]</code> in the text is only visible to logged-in editors.'],
            'pitfalls' => ['No bar visible: you are not logged in or have no permissions for this page.', 'The change isn’t visible to visitors: it is in the draft – continue with “Change, review, publish”.'],
            'manual' => ['auf-der-website-bearbeiten', 'bilder-videos-und-dateien'],
        ],

        'eine-neue-seite-anlegen' => [
            'title' => 'Creating a new page', 'track' => 'redaktion', 'level' => 'Beginner', 'minutes' => 10, 'icon' => 'tree-structure',
            'summary' => 'Create a page, fill it with elements, place it in the menu and switch it online.',
            'goal' => 'A new page with intro, text and image that sits in the right place in the menu.',
            'needs' => ['An account with permission to create pages'],
            'result' => 'A published page in the menu.',
            'steps' => [
                ['title' => 'New page', 'text' => '<p><strong>⋯ → New page …</strong>: enter a title, kind “Menu item”, content “Empty page” (or a template), choose the location, <strong>Create &amp; edit</strong>. The page is offline at first.</p>'],
                ['title' => 'Insert an intro', 'text' => '<p>On the empty page <strong>+ Insert first block</strong> → <strong>Intro (hero)</strong>. Enter heading and text, <strong>Apply</strong>.</p>'],
                ['title' => 'More elements', 'text' => '<p>Below the intro, use <strong>+</strong> to insert e.g. <strong>Text + image</strong> and <strong>Questions &amp; answers</strong>. You change the order by dragging the element’s name or with ↑ ↓.</p>'],
                ['title' => 'Look of the section', 'text' => '<p>In an element’s <strong>Appearance</strong> tab you choose variant and background. Alternating backgrounds structure long pages.</p>'],
                ['title' => 'Place it', 'text' => '<p><strong>⋯ → Pages …</strong> opens the page tree. Drag the page into place. If it shouldn’t be in the menu: “hide from menu”.</p>'],
                ['title' => 'Online and publish', 'text' => '<p>In the page tree “switch online” (or in the page settings “Online – visible to visitors”), then <strong>Publish</strong>.</p>'],
            ],
            'tips' => ['Pages with a fixed structure (e.g. one page per service): build once, <strong>⋯ → Save as template</strong>, then create new ones with content “Template”.', 'Maintain title and description for search engines right away: ⋯ → Page settings.'],
            'pitfalls' => ['The page is missing from the menu: it is still offline or “hide from menu” is set.', 'An element is missing from the selection: your role has no permission for it – ask your administrator.'],
            'manual' => ['seiten-und-menue', 'elemente-einfuegen-und-anordnen', 'abschnitte-spalten-und-elemente'],
        ],

        'aendern-pruefen-veroeffentlichen' => [
            'title' => 'Change, review, publish', 'track' => 'redaktion', 'level' => 'Basics', 'minutes' => 10, 'icon' => 'arrows-clockwise',
            'summary' => 'Work with the draft, compare changes, approve – and restore an old state.',
            'goal' => 'You always know what is live and what is only in the draft, and can restore any earlier state.',
            'needs' => ['A page with a saved draft (e.g. from “Your first change on the page”)'],
            'result' => 'A reviewed, published page – and the knowledge of how to undo a mistake.',
            'steps' => [
                ['title' => 'Compare live and draft', 'text' => '<p>Switch the bar to <strong>View</strong>. With <strong>Live</strong> and <strong>Draft</strong> you switch between what visitors see and your working version.</p>'],
                ['title' => 'Highlight changes', 'text' => '<p><strong>⋯ → History &amp; drafts …</strong> → <strong>Open timeline with preview</strong>. <strong>Highlight changes</strong> marks what is new or different; <strong>Side by side</strong> shows live next to it.</p>'],
                ['title' => 'Check on mobile', 'text' => '<p>In the timeline, switch to <strong>Mobile</strong> – this shows you the page at a narrow width.</p>'],
                ['title' => 'Publish', 'text' => '<p>If everything fits: <strong>Publish</strong>. The page’s whole draft goes live at once. If you don’t have the publish permission, the status shows “Draft – awaiting approval” – then someone with the publish permission publishes it.</p>'],
                ['title' => 'Restore an old state', 'text' => '<p>A mistake went live? Open the timeline, choose the state before the change, <strong>Restore</strong>. It goes into the draft; with <strong>Publish</strong> it is live again.</p>'],
                ['title' => 'Discard draft', 'text' => '<p>If you want to get rid of all unpublished ideas: <strong>⋯ → Discard draft …</strong> – back to the published version.</p>'],
            ],
            'tips' => ['Publishing applies per page. If you changed several pages, publish each one.', 'fluid keeps up to 40 states per page and language.'],
            'pitfalls' => ['“Saved by … in the meantime”: someone else has changed the page. Check first before you choose “Save anyway”.'],
            'manual' => ['entwurf-und-versionen'],
        ],

        'eine-seite-uebersetzen' => [
            'title' => 'Translating a page', 'track' => 'redaktion', 'level' => 'Basics', 'minutes' => 15, 'icon' => 'translate',
            'summary' => 'Create a second language, copy content, translate and enable it for visitors.',
            'goal' => 'Your home page exists in German and English, visitors switch the language in the menu.',
            'needs' => ['Admin permissions for creating the language', 'The “Copy content” permission'],
            'result' => 'A translated, published page in the second language.',
            'steps' => [
                ['title' => 'Create the language', 'text' => '<p><strong>⋯ → Website … → Languages</strong> → <strong>Add language</strong>, e.g. English (<code>en</code>). It is offline at first.</p>'],
                ['title' => 'Switch to the language', 'text' => '<p>The bar now shows the codes <strong>DE</strong> and <strong>EN</strong>. Click <strong>EN</strong> – the page is still empty there.</p>'],
                ['title' => 'Copy content', 'text' => '<p>Click <strong>Copy content from DE</strong>. All elements are copied – with images, links and settings.</p>'],
                ['title' => 'Translate', 'text' => '<p>Go through text by text and translate directly on the page. Fields that aren’t visible (e.g. alt texts, button labels) are in the sidebar.</p>'],
                ['title' => 'Website texts', 'text' => '<p>You translate the header, footer and fixed texts of the website per language under ⋯ → Website → Languages.</p>'],
                ['title' => 'Publish and enable', 'text' => '<p><strong>Publish</strong>. Once the most important pages are translated, switch the language online under Website → Languages – then visitors see the language switch.</p>'],
            ],
            'tips' => ['Translate the pages in the main menu first – subpages can follow.', 'The bar stays in the language of your profile, no matter which language you edit.'],
            'pitfalls' => ['“Copy content from …” is missing: the page already has elements in this language – or you lack the “Copy content” permission.'],
            'manual' => ['mehrere-sprachen'],
        ],

        // ============================================================ Development

        'das-erste-eigene-element' => [
            'title' => 'Your first own element', 'track' => 'entwicklung', 'level' => 'Basics', 'minutes' => 20, 'icon' => 'code',
            'summary' => 'A PHP class with fields as attributes – and you have an element with sidebar, preview and editing on the page.',
            'goal' => 'Your own “Teaser” element with heading, text, image and two variants that editors edit on the page.',
            'needs' => ['An installation with fluid plus (e.g. from “Getting started”)', 'Basic PHP knowledge'],
            'result' => 'The “Teaser” element in the selection, with sidebar, live preview and editing directly in the text.',
            'steps' => [
                ['title' => 'Create the class', 'text' => '<p>Create the file <code>src/Block/Teaser.php</code> in the project. <code>#[AsModule]</code> registers the module (key and name), <code>#[AsFluidBlock]</code> sets the icon and group in the selection.</p>', 'code' => [['src/Block/Teaser.php', 'php', "<?php\n\nnamespace Project\\Block;\n\nuse Klxm\\Fluid\\Field\\AsFluidBlock;\nuse Klxm\\Fluid\\Field\\Text;\nuse Klxm\\Fluid\\Field\\Textarea;\nuse Klxm\\FluidPlus\\Kit\\Native\\FluidBlock;\nuse Redaxo\\Core\\Content\\AsModule;\n\nuse function Redaxo\\Core\\View\\escape;\n\n#[AsModule('fluid.teaser', 'Teaser')]\n#[AsFluidBlock(icon: 'star', group: 'Content')]\nfinal class Teaser extends FluidBlock\n{\n    #[Text('Heading', required: true)]\n    public string \$title = '';\n\n    #[Textarea('Text')]\n    public string \$text = '';\n\n    public function output(): string\n    {\n        return '<div class=\"wrap\"><h2' . \$this->edit('title') . '>' . escape(\$this->title) . '</h2>'\n            . '<p' . \$this->edit('text', 'lines') . '>' . nl2br(escape(\$this->text), false) . '</p></div>';\n    }\n}"]]],
                ['title' => 'Let it register', 'text' => '<p>REDAXO finds the class itself. Clear the cache once and use the self test to check that the element outputs cleanly.</p>', 'code' => [['Terminal', 'bash', "php bin/console cache:clear\nphp bin/console fluid:selftest"]]],
                ['title' => 'Try it out', 'text' => '<p>On the website, <strong>Edit</strong>, <strong>+</strong> and choose <strong>Teaser</strong> in the Content group. The sidebar shows both fields; you can also type heading and text directly on the page – that’s what <code>$this-&gt;edit()</code> does.</p>'],
                ['title' => 'Add an image', 'text' => '<p>Add an image field. <code>MediaPicker</code> returns a medium from the core media pool; for the output you build the URL via the Media Manager or use an image element of the kit as a model.</p>', 'code' => [['src/Block/Teaser.php', 'php', "use Klxm\\Fluid\\Field\\MediaPicker;\nuse Redaxo\\Core\\MediaPool\\Media;\n\n#[MediaPicker('Image')]\npublic ?Media \$image = null;"]]],
                ['title' => 'Variants', 'text' => '<p>Variants are listed in <code>#[AsFluidBlock]</code>; the first one is the default. In the output you query them with <code>$this-&gt;context()-&gt;variant()</code>. Fields that only apply to one variant get <code>variants: [\'…\']</code>.</p>', 'code' => [['src/Block/Teaser.php', 'php', "#[AsFluidBlock(icon: 'star', group: 'Content', variants: ['box' => 'Box', 'band' => 'Band'])]\n\n// in output():\n\$variant = \$this->context()->variant();   // 'box' or 'band'"]]],
                ['title' => 'Permissions', 'text' => '<p>Admins see the element immediately. For editors, their role in the backend gets the module permission for <code>fluid.teaser</code>.</p>'],
            ],
            'tips' => ['An element is a regular core module – it also works in the backend.', 'You build lists (e.g. several cards) with <code>#[Collection(\'Entries\', item: TeaserItem::class)]</code> and edit them with <code>$this-&gt;edit("items.$i.title")</code>.', 'The <code>fluid-block</code> and <code>fluid-kit</code> skills in the fluid repo guide AI assistants through the same steps.'],
            'pitfalls' => ['“not a registered module”: clear the cache – with an optimized autoloader also run <code>composer dump-autoload -o</code>.', 'Without fluid plus there is no <code>FluidBlock</code>: inherit from <code>Klxm\\Fluid\\BlockModule</code> instead and return the kit in <code>kit()</code> (<code>Kit::active()</code>).', 'No <code>style</code> attributes in the output – the website uses a Content Security Policy. Style via classes.'],
            'manual' => ['eigene-elemente', 'module-und-templates'],
        ],

        'fluid-in-ein-bestehendes-projekt' => [
            'title' => 'Adding fluid to an existing project', 'track' => 'entwicklung', 'level' => 'Basics', 'minutes' => 20, 'icon' => 'puzzle-piece',
            'summary' => 'An existing REDAXO 6 project gets editing on the website – with your own modules and templates or with fluid plus.',
            'goal' => 'Your project keeps running as before, and logged-in editors can additionally edit it directly on the website.',
            'needs' => ['A REDAXO 6 project (Composer) with PHP 8.5', 'Access to the terminal and templates'],
            'result' => 'The fluid bar on your website; your modules appear in the sidebar.',
            'steps' => [
                ['title' => 'Just the core or everything?', 'text' => '<p>If you have your own modules and your own design, the core <code>klxm/fluid</code> is enough. If the website should be built from ready-made elements, take <code>klxm/fluid_plus</code> – it brings yrewrite, YForm, search and more.</p>', 'code' => [['Terminal', 'bash', "# core only\ncomposer require klxm/fluid:^1.0@beta\n\n# or everything (YForm 6 comes from GitHub)\ncomposer config repositories.yform '{\"type\": \"vcs\", \"url\": \"https://github.com/yakamara/yform\", \"no-api\": true}'\ncomposer require yakamara/yform:6.x-dev@dev klxm/fluid_plus:^1.0@beta\n\nphp bin/console migrate"]]],
                ['title' => 'Turn on the working version', 'text' => '<p>In the backend under System → Settings, turn on the working version. Then changes go into the draft until someone publishes.</p>'],
                ['title' => 'Clean URLs', 'text' => '<p>The web server must pass all requests without a matching file to <code>public/index.php</code>. For Apache, add the rules to <code>public/.htaccess</code>; for yrewrite, create the domain in the backend.</p>', 'code' => [['public/.htaccess', 'text', "<IfModule mod_rewrite.c>\n  RewriteEngine On\n  RewriteCond %{REQUEST_FILENAME} !-f\n  RewriteCond %{REQUEST_FILENAME} !-d\n  RewriteRule ^ index.php [L]\n</IfModule>"]]],
                ['title' => 'Extend the template', 'text' => '<p>Editing and regular modules work with any template. For fluid’s elements and design, add two lines.</p>', 'code' => [['Template', 'php', "<html <?= \\Klxm\\Fluid\\KitHead::htmlAttributes() ?>>\n<head>\n    <?= \\Klxm\\Fluid\\KitHead::render() ?>\n</head>"]]],
                ['title' => 'Check modules', 'text' => '<p>Open a page, <strong>Edit</strong>. Modules with field attributes show their fields in the sidebar; text fields are editable directly on the page if the value is output unchanged. Modules with their own <code>input()</code> open the core’s form.</p>'],
                ['title' => 'Self test', 'text' => '<p><code>php bin/console fluid:selftest</code> and, in the backend, AddOns → fluid → Status show whether everything fits together.</p>'],
            ],
            'tips' => ['With fluid plus you can start with sample pages if you like: <code>composer require klxm/fluid_starter:1.x-dev</code>, <code>migrate</code>, <code>php bin/console fluid:demo --set=starter</code> – only in an empty structure.', 'Turn a module into an element step by step: <a href="/vom-modul-zum-element">From module to element</a>.'],
            'pitfalls' => ['All subpages return 404: the rewrite rules are missing.', 'No bar: you are not logged in to the backend or have no permission for the category.'],
            'manual' => ['installation-und-einrichtung', 'module-und-templates'],
        ],

        'ein-eigenes-kit' => [
            'title' => 'Your own kit', 'track' => 'entwicklung', 'level' => 'Advanced', 'minutes' => 45, 'icon' => 'cube',
            'summary' => 'Your own design with your own CSS: create the scaffold, colors for the design editor, your own views and a template.',
            'goal' => 'A “Nature” kit that inherits from the “NativeCSS” kit and brings its own colors, CSS and views.',
            'needs' => ['An installation with fluid plus', 'Knowledge of PHP and CSS'],
            'result' => 'The “Nature” kit can be chosen under Website → Kit; all content is kept when switching.',
            'steps' => [
                ['title' => 'Create the scaffold', 'text' => '<p>The command creates the kit under <code>src/Kit/Nature/</code>: kit class, <code>kit.php</code>, <code>assets/css/kit.css</code>, the views for intro and cards and a template. Without <code>--parent</code> it inherits from “native”.</p>', 'code' => [['Terminal', 'bash', "php bin/console fluid:kit:create nature --label=\"Nature\" --view=hero,cards --template\nphp bin/console cache:clear"]]],
                ['title' => 'Choose the kit', 'text' => '<p>On the website <strong>⋯ → Website … → Kit</strong> (the tab appears as soon as there is more than one kit) and choose “Nature”. Everything still looks as before – the kit inherits everything.</p>'],
                ['title' => 'Colors for the design editor', 'text' => '<p>In <code>kit.php</code> you define which settings the design editor offers and which CSS variables they set. This way colors stay a matter for editors, not for code.</p>'],
                ['title' => 'Your own CSS', 'text' => '<p><code>assets/css/kit.css</code> loads after the parent kit’s CSS. Here you override what should look different – ideally via NativeCSS’s CSS variables.</p>'],
                ['title' => 'Your own views', 'text' => '<p>The files in <code>views/</code> replace the output of individual elements. <code>views/hero.php</code> gets the block <code>$b</code> and its values <code>$d</code>; <code>$b-&gt;edit(\'title\')</code> makes fields editable. Elements without their own view use the parent kit’s.</p>'],
                ['title' => 'One kit per domain', 'text' => '<p>If two domains should look different, the <code>FLUID_KIT</code> extension point decides.</p>', 'code' => [['src/Project.php (boot)', 'php', "Extension::register('FLUID_KIT', static fn (ExtensionPoint \$ep) =>\n    'shop.example.org' === Request::server('HTTP_HOST', 'string', '') ? 'nature' : \$ep->subject);"]]],
            ],
            'tips' => ['A kit without any parent kit, with its own elements and Bulma as CSS framework: the example kit at <a href="https://bulma.fluid.klxm.de/">bulma.fluid.klxm.de</a> with the guide “Your own kit in eight steps” – installable with <code>bash install-dev.sh mein-kit --bulma</code>.', 'As a separate package, a kit must be an AddOn (<code>"type": "redaxo-addon"</code>).'],
            'pitfalls' => ['The “Kit” tab is missing: only one kit is installed or the cache is stale.', 'Inline styles in views: the Content Security Policy blocks them – use classes.'],
            'manual' => ['eigenes-kit-bauen', 'design-und-vorlagen'],
        ],
    ],
];
