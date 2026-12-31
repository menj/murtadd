=== Murtadd ===
Contributors: murtadd.org
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 8.4
Stable tag: 1.70.3
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Doubts, taken seriously. A child theme of Twenty Twenty-Five: short answers to doubts, rebuttals of circulated claims, and an on-site fatwa index.

== Description ==
Murtadd is a classic-template child theme of Twenty Twenty-Five, built for murtadd.org. It answers doubts about Islam in short, sourced entries, rebuts claims as they circulate, and keeps an index of scholarly positions on apostasy.

The parent supplies the block library styles. Every front-end view is a PHP template in this theme.

== Features ==
* Doubts: short answers, grouped into four fixed categories (intellectual, scriptural, emotional, identity) that drive the home page grid.
* Rebuttals: the claim, the answer and its sources, with a table of contents and a reading-progress bar.
* Fatwa index: positions by scholar or body, filterable by school, topic and era with a plain GET form.
* Guides at /guides/ and a Journal of dated posts at /journal/. A Journal post shows its excerpt under the title, an "In short" box, a list of its sections, its sources, a next step and related posts.
* Photographs on the home page: a wide image under the opening line and one on each of the four category cards. Each is AVIF with a WebP fallback, carries a credit at the foot of the page, and can be switched off under Theme Options, Content.
* Letters: an archive of past correspondence, kept outside search and the home page.
* JSON-LD for every view (QAPage, FAQPage, Article, BlogPosting, BreadcrumbList and more), handed to Rank Math's graph when Rank Math is active.
* Contextual links from the first mention of a subject to the page that treats it, here or on another site, and a glossary of Arabic and Malay terms.
* A contact form shortcode, [murtadd_contact], which mails messages and stores nothing.
* Security switches, a private login address, a spam scan, maintenance mode, branded error pages and 410 answers for removed spam.
* Starter content: the pages, 62 doubts, 58 rebuttals, 12 guides and 8 Journal posts, inserted once. A later content sync updates only the items you have not edited.

== Installation ==
Install Twenty Twenty-Five first and keep it installed. It is the parent theme and need not be active.

The theme needs PHP 8.4 or newer. WordPress refuses to install or update it on an older version, so ask your host to switch the site first. Tools, Site Health, Info, Server shows the version in use.

With the WordPress uploader: go to Appearance, Themes, Add New, Upload Theme, choose the murtadd zip, install it and activate it.

With FTP:
1. Turn on hidden files in your FTP program first. In FileZilla it is Server, Force showing hidden files. The theme has files whose names start with a dot (.htaccess), and they must go up too.
2. Upload the murtadd folder into wp-content/themes under a temporary name, such as murtadd-new.
3. When every file is up, rename the old folder (if there is one) to murtadd-old, then at once rename murtadd-new to murtadd. Do the two renames one straight after the other, at a quiet hour, with Appearance, Themes closed. A page asked for in the moment between them finds no theme and shows an error, and if WordPress opens that screen while the folder is missing, it switches the site to another theme.
4. Activate Murtadd under Appearance, Themes if it is not active yet. Delete murtadd-old once the site looks right.

The folder must be called murtadd, all lower case.

Uploading into the live folder file by file is riskier. While one of the theme's PHP files in inc/ is missing or half written, visitors see the "Back shortly" page instead of an error. That page covers only those files: functions.php, the templates, the stylesheets and the scripts are not checked, so the temporary folder and the rename stay the safe way.

Never upload WordPress itself (wp-admin, wp-includes and the files beside them) to a live folder that has no wp-config.php. In that state the WordPress installer answers anyone who finds it. Put wp-config.php in place first, or upload WordPress to a folder the web server does not serve (one outside public_html), then move it into place.

On activation the theme creates the pages it needs, a footer menu, and the starter content, and points Settings, Reading at the Home and Journal pages if the site still shows its latest posts. Nothing you have already set is overwritten, so activating again is safe. Upgrading in place does not re-run this; use Appearance, Theme Options, Setup.

Set the Site Icon at Settings, General (assets/icons/site-icon-512.png is ready to upload).

== Updating ==
Upload the new version the same way, then open any admin page as an administrator. The theme writes its error pages again if they changed and removes the development files a working copy carries.

It checks its server rules at most once an hour. Changing a Security setting and saving checks them at once; saving without a change does not.

Entries you have edited keep your text. Upgrading does not re-run the activation steps: if something is missing, use Appearance, Theme Options, Setup, Create anything missing.

docs/upgrading.md has a note for each version and says what is planned next. It is also on the Docs tab.

== Usage ==
Everything is at Appearance, Theme Options. Pick a tab, or use the arrow keys on the tab row; each tab saves on its own.

* Setup: shows which pages, menus and starter entries exist, and creates anything missing.
* Content: the soft word cap for a doubt's short answer, the "If you are struggling" notice, breadcrumbs, the glossary, the scripture box in the rail, the fatwa index's default order (three cards), the contact form's recipient, the footer note, the parts of a Journal post ("In short", the contents, a one-line next step in the text, related posts), the reading progress bar and readable search addresses.
* Reading: the abstract box (eight styles, colours, font, corner radius), the citation box (20 styles, copy button, six exports) and the end mark (symbol, colour, shortest piece). All three are on by default.
* Reading also covers pullquotes: a framed card in every Journal post, guide and rebuttal, on by default, with a switch and a frame colour.
* Topics & schools: links to the WordPress screens for topics and schools. The 4 doubt categories are locked.
* Linked sites: the Compelling Evidence address, the counterpart link, the "Not sure where to start?" card, and the polemics address.
* Contextual links: switches for links to this site and to other sites, sliders for how many a page gets, extra phrases and pages to skip.
* Colours: the accent and its tint, with WordPress's colour picker and a live contrast check against white.
* Profiles: the author's name and a URL for each of 42 platforms. Each one shows as a footer icon and as sameAs in the structured data.
* Security: author privacy, XML-RPC, application passwords, REST changes, headers, the spam gate, the private login address and the login screen design. Below them: the spam scan, sessions, attack counts and the security log.
* Upkeep: maintenance mode, the branded error pages, and addresses to answer with 410 Gone.
* Docs: the manual in docs/, rendered in the admin.

== Frequently Asked Questions ==
= Where do I write a Journal post's key points and sources? =
In the Journal fields box on the post screen. Key points go one a line and show in the "In short" box. Each source needs its citation text; the address is optional.

= I set a private login address and cannot log in. =
Add define( 'MURTADD_HIDE_LOGIN', false ); to wp-config.php, log in at wp-login.php, clear the address on the Security tab, then remove the line.

= My front page shows the latest posts instead of the home page. =
That is what Settings, Reading asks for. Choose "A static page" there and pick Home. The theme follows whichever you choose.

= I see "Back shortly" on the site. =
The theme is incomplete on the server, usually because an upload is still running or stopped part-way. Upload the missing files, or the whole folder again. The login screen keeps working, unless the file missing or broken is functions.php itself.

= My host runs Nginx. =
The theme writes its server rules only on Apache. On Nginx, give your host the rules in docs/readme.md (the Overview on the Docs tab) to add to the server settings.

= Does the theme work with Rank Math? =
Yes. The theme's meta tags stand down and its schema nodes go into Rank Math's graph without overwriting anything there.

= Can I add a fifth doubt category? =
No. The 4 categories are locked, and their addresses are fixed rules in the code.

= My site is in a subfolder. Where does the browser icon go? =

Browsers ask for /favicon.ico at the top of the domain, such as example.com/favicon.ico, even when the site lives in example.com/blog/. WordPress never sees that request, so put a copy of the theme's favicon.ico in the domain root folder. The icon tags in each page cover the pages either way. If you have set a Site Icon, put that icon there, converted to an ICO file named favicon.ico, instead.

== Privacy ==
The theme loads nothing from another server. Fonts, icons and scripts ship inside it, and it adds no analytics or tracking.

* The contact form sends each message by email and keeps no copy. To limit abuse it stores a keyed hash of the sender's IP address for 1 hour; the address itself is never written.
* The security module records failed logins for a day by account name, with the IP addresses they came from, counts attacks per day for 30 days, and keeps each account's last login time and IP address. Only administrators see these, on the Security tab.
* Comment avatars come from Gravatar when Settings, Discussion, Show Avatars is on, which is WordPress's own setting. Turn it off to stop those requests.
* Links to other sites and the Compelling Evidence quiz are plain links. Nothing is fetched from them.

== Copyright ==
Murtadd WordPress Theme, Copyright (C) 2026 Langgam Fikir Enterprise.
Murtadd is distributed under the terms of the GNU General Public License v3 or later. The full text is in the LICENSE file, and license.txt lists the bundled fonts.

Bundled resources:
* Source Serif 4, Copyright 2014-2023 Adobe, SIL Open Font License 1.1. Source: https://github.com/adobe-fonts/source-serif (assets/fonts/OFL-SourceSerif4.md).
* Public Sans, Copyright 2015 The Public Sans Project Authors, SIL Open Font License 1.1. Source: https://github.com/uswds/public-sans (assets/fonts/OFL-PublicSans.txt).
* KFGQPC HAFS Uthmanic Script, King Fahd Glorious Quran Printing Complex, under the Complex's own licence (assets/fonts/kfgqpc-hafs-uthmanic-script-LICENSE.txt). Served as a WOFF2 conversion by the owner's decision of 2026-10-26.
* Bebas Neue, Copyright 2010 Dharma Type, SIL Open Font License 1.1. Source: https://github.com/dharmatype/Bebas-Neue (assets/fonts/OFL-BebasNeue.txt). Used for small uppercase labels only.
* Photographs on the home page (assets/images/photos), all from Wikimedia Commons and credited at the foot of the page: Home page: Diego Delso, CC BY-SA 4.0; Intellectual: Diliff, CC BY-SA 4.0; Scriptural: Unknown scribe; held by the University of Birmingham, Public domain; Emotional: Osman Rana, CC0; Identity: Basssant Meligy, CC BY-SA 4.0; topic banners: Theodicy: ESO/H.H. Heyer, CC BY 4.0; Women in Islam: Jebulon, CC0.
* Parsedown 1.8.0, Copyright 2013-2018 Emanuil Rusev, MIT. Source: https://github.com/erusev/parsedown (vendor/parsedown/LICENSE.txt).
* Unlisting, readable search addresses and the reading progress bar options are adapted from Unlist Posts & Pages by Nikhil Chavan, Pretty Search Permalinks by Angel Costa and Reading Progress Bar by Jean-Baptiste Audras, all GPLv2 or later.
* Social icons (assets/icons/social): Simple Icons, CC0 1.0 (https://simpleicons.org); LinkedIn, Scribd and ORCID from Font Awesome Free, CC BY 4.0 (https://fontawesome.com); SoundCloud from IcoMoon Free, CC BY 4.0 or GPL (https://icomoon.io); WordPress from Bootstrap Icons, MIT (https://icons.getbootstrap.com); ISNI, VIAF, Suno and OCLC Entities redrawn for the pack. Details in assets/icons/social/PACK-README.txt.
* The site icon, the pixel book and envelope images, the calligraphy in assets/images and screenshot.png were made for this theme and are GPL v3 or later with it.

== Changelog ==
= 1.70.3 =
* Abstract-box lists, centred blocks and side rails are left out of justification and hyphenation.

= 1.70.2 =
* Running text is justified, with hyphenation. Side rails and centred blocks stay as they were.

= 1.70.1 =
* Fixes to pullquotes: the automatic picker passes over more reported claims and nested lists, the card keeps clear of the paragraph it quotes, and a WordPress Pullquote block now shows both quote marks. Journal posts no longer add their own quote border inside the card.

= 1.70.0 =
* Every Journal post, guide and rebuttal carries a pullquote: one sentence from the piece in a framed card. Theme Options, Reading turns it off or changes the frame colour.

= 1.69.1 =
* The Islamic dilemma guide links twice to the full reply on islamicdilemma.info: after the Compelling Evidence and Best of Islam links, and in the section on 5:48. A copy you edited keeps its text.

= 1.69.0 =
* The home page has a proper title and description. Notes meant for the editor no longer reach search results.
* With Rank Math, guides are listed in the sitemap.
* The Journal takes over as the posts page from the old Blog page, and the untouched sample page moves to drafts.

= 1.68.0 =
* The eight Journal posts now carry an "In short" box with four key points and a Sources panel listing every hadith and verse the text numbers. Upkeep lists each post as a newer version; take the bundled text for any you never edited.

= 1.67.1 =
* Entries on the topics Theodicy and Women in Islam open with a photograph of their own, credited under the image.

= 1.67.0 =
* Three reading features that were separate plugins now belong to the theme and are on by default. The abstract box ([abstract title="Abstract"]…[/abstract]) comes in eight styles. A citation box at the foot of doubts, rebuttals, Journal posts and guides gives the page in 20 citation styles, with a copy button and exports to BibTeX, RIS, EndNote, CSL JSON, CFF and Dublin Core; the author is the site name. An end mark closes the last paragraph of rebuttals, Journal posts, guides and letters. Everything is set on the new Reading tab.

= 1.66.0 =
* Every permanent redirect (301) now goes through Rank Math. With Rank Math or its Redirections module off, the theme sends none, and WordPress core's own canonical redirects are the only ones left. Old addresses, renamed slugs, replaced entries and the retired doubt-category addresses are the redirects affected. The readable search address no longer redirects /?s=term.

= 1.65.0 =
* Doubts, rebuttals, guides and Journal posts open with a wide photograph, credited under the image. It follows the doubt category or the topic, and an entry whose topic has no picture of its own gets the mosque interior from the home page. The "Photographs" switch turns these off too.

= 1.64.0 =
* The home page has photographs: a wide image under the opening line and one on each of the four category cards. They are AVIF files with a WebP fallback, credited at the foot of the page, and a "Photographs" switch under Theme Options, Content turns them off.
* Small uppercase labels (the section kickers, chips, the footer headings and similar) are set in Bebas Neue, which ships with the theme. Headings, text, buttons and Arabic keep their faces.

= 1.63.3 =
* On the home page, the "Not sure where to start?" card sat at the left edge while everything else was centred. It now lines up with the rest. The support notice had the same fault and is fixed too.

= 1.63.2 =
* The doubt on polygamy now names the school that gives effect to a marriage-contract clause against a second wife. It is the Hanbali school, and it lets the wife annul the marriage if the clause is broken.

= 1.63.1 =
* The Islamic dilemma guide no longer ends with a box of six outside links. The guide text is unchanged. A copy you edited keeps its text.

= 1.63.0 =
* The theme now needs PHP 8.4 or newer. WordPress refuses to install or update it on an older version. Ask your host to switch the site to PHP 8.4 first.

= 1.62.0 =
* Nine new doubts, each answering a question people raise on leaving: why God needs to be worshipped, being told a dead parent suffers because of a child's doubt, the reasons given for the hudud, whether rejecting hadith makes a person a murtadd, being told polygamy is a man's right, being told that speaking honestly leads others astray, a pilgrimage that looked like religion for sale, being told abuse comes from how women dress, and being told not to ask about A'isha. Each links to an existing rebuttal.

= 1.61.1 =
* A rebuttal that several doubts share keeps the doubt it already shows. A newly created doubt no longer takes its place.

= 1.61.0 =
* Five new doubts, each answering a question people raise on leaving: being told a dog makes you unclean, being taught rules written for slaves, being harassed in the crowd on pilgrimage, being threatened for asking questions in public, and being shamed at school for not covering. Each links to an existing rebuttal.

= 1.60.4 =
* Documentation only. The developer notes now describe every part of the content sync that guards a write: the lock, the check under the lock, and the write counter.

= 1.60.3 =
* The content sync puts an item back as it was when saving one of its fields fails half way, so the next run sees it as untouched and tries it again. Before, such an item waited for a choice on the Upkeep tab.

= 1.60.2 =
* Documentation only. The developer notes now say that the content sync reads each saved field back and treats one that did not take as a failed item.

= 1.60.1 =
* The content sync is recorded as done only when every item went through. A failed item is tried again, at most every 15 minutes, instead of staying out of date.

= 1.60.0 =
* One new rebuttal: the claim that God condemned Iblis for a command given only to the angels. It answers from 7:12, where God says "when I commanded you", and from Ibn Kathir and al-Qurtubi, read in their Shamela texts. There are now 48 doubts and 58 rebuttals.

= 1.59.3 =
* Documentation only. The developer notes list the accessibility scan.

= 1.59.2 =
* Documentation only. Five hadith cited in the entries on consent in marriage and on triple talaq were read again in the text of Sahih al-Bukhari and Sahih Muslim.

= 1.59.1 =
* Upkeep: the buttons of the starter content card now work (they sat inside the settings form, which swallowed them), they are switched off together with the content sync when the kill switch is on, and a sync that was blocked tries again once the block clears. Nothing removed, nothing renamed.

= 1.59.0 =
* Starter content now follows the theme safely. A doubt, rebuttal, guide or Journal post you never edited takes a corrected text when the theme ships one, and moves to the Trash if the theme drops it. One you edited is never overwritten or trashed: a notice lists it, and under Upkeep you can see the differences and take the bundled text or keep yours. Upkeep also shows what the next update would do and keeps a short log. A replaced old item can redirect to its new one, drop out of lists and search, and move to the Trash. Nothing removed, nothing renamed.

= 1.58.7 =
* Theme Options, Docs tab: every code block can be reached by keyboard, including one whose class name contains the word tabindex. Nothing removed, nothing renamed.

= 1.58.6 =
* Theme Options, Docs tab: the document text takes keyboard focus, so a wide table can be scrolled without a mouse. Nothing removed, nothing renamed.

= 1.58.5 =
* Theme Options, Docs tab: a table wider than the page scrolls inside its own box on a phone. Nothing removed, nothing renamed.

= 1.58.4 =
* Theme Options, Docs tab: a wide table or code block no longer pushes the page sideways on a phone. The accessibility scan script reports a failed page as a failure. Nothing removed, nothing renamed.

= 1.58.3 =
* Phone layout pass: tables and code blocks in pages, rebuttals, letters and guides scroll inside their own box, video embeds scale with the column, and small links are easier to tap.

= 1.58.2 =
* Accessibility pass (WCAG 2.2 AA): the search box label is tied to its field, the fatwa filters no longer reload the page on every change, the doubts list uses valid table markup, and focus is never hidden behind the back-to-top button. Nothing removed, nothing renamed.

= 1.58.1 =
* The chains figure in the apostasy-penalty guide now draws the Qatada route.

= 1.58.0 =
* The apostasy-penalty guide prints every chain of narration for the reports on leaving Islam, with a figure and a table of what the dictionaries say about the narrators.

= 1.57.1 =
* Two of the 1.57.0 entries are reworded, and the entries on three divorces now say that the report about them is read in more than one way.

= 1.57.0 =
* Three new doubts, each with a rebuttal: being told a Muslim cannot befriend non-Muslims, the reports that call women deficient and fill the Fire with them, and the paid one-night husband after three divorces. There are now 48 doubts and 57 rebuttals.

= 1.56.2 =
* The 14 entries added in 1.56.0 are reworded as patterns that recur in accounts of leaving Islam. The answers and addresses stay the same.

= 1.56.1 =
* The spam addresses that begin /?cateitems/ now answer 410 Gone too, like the other spam addresses, so search engines drop them.

= 1.56.0 =
* Seven new doubts, each with a rebuttal: violence in a religious home, family honour, being told a Muslim cannot feel empty, shaping the eyebrows, hatred and denial taught at home, the women's room at the mosque, and a wife's right to end a marriage. There are now 45 doubts and 54 rebuttals.

= 1.55.12 =
* Two doubts, "I cannot bear to disappoint my parents" and "The community let me down as a convert", now point to the matching article on the companion site, on honour, free will and fear at home.


= 1.55.11 =
* The settings and the readme speak of the other sites in plain words. Links to them stay.
* The readme says where the browser icon goes on a site in a subfolder: a copy of favicon.ico in the domain root.

= 1.55.10 =
* The browser icon set is complete: a home screen icon on a solid background, a maskable icon and a web app manifest join the mark's existing sizes. The site answers /favicon.ico with the icon, the login screen gets the theme colour, and the error pages show the icon in the tab. A Site Icon you set still wins.

= 1.55.9 =
* A Journal post shows its excerpt under the title, "Last reviewed" once it is edited later, an "In short" box with its key points, a list of its sections, its sources, a next step (the next post, the sources or a question) and three related posts.
* Tables in a post scroll on a phone. A FAQ style for Details blocks, with a pattern.
* The theme is now licensed under the GNU General Public License, version 3 or later. The full text is in the LICENSE file.

= 1.55.8 =
* Documentation only. The readme covers updating over FTP, the overview gains the technical reference (boot, commands, options, filters, constants, server rules with their Nginx form), and the upgrade notes gain a roadmap. The counts of shipped entries are corrected.

= 1.55.7 =
* Fixes from the live logs. The spam addresses the logs show (/?items/….sthml, /index.php/sitemap…, /sitemapimages…, /contents/… and /goods.php) answer 410 Gone, and the Upkeep list takes query strings and wildcards.
* On Apache the web server runs only WordPress's own PHP files at the top of the site, and refuses WordPress's internal files. The Security tab lists any other PHP file it finds there.
* A theme caught half uploaded shows the maintenance page with a 503 status instead of a fatal error. Development files a working copy carries (.git, tests, Composer's packages) are refused and removed from a live site.

= 1.55.6 =
* The home page reads as one story, from the claim to the reader's question, the help for a reader who cannot name it, and the questions underneath, with headings that read as steps.
* The sidebar and the starting-point card are named for screen readers, and the reading progress bar sits inside the main content.

= 1.55.5 =
* CLAUDE.md and FARUQI.md move into the .claude folder, which the release zip leaves out and the web server never serves.
* On a site installed in a subfolder, the static error pages linked the home page and their stylesheets at the domain root. The theme now writes a copy of each into wp-content/murtadd-errors/ with the site's own addresses, and the .htaccess lines on the Upkeep tab point there.

= 1.55.4 =
* On a multisite install, a theme switch on the main site leaves the error pages in place while another site still runs Murtadd.
* The Upkeep tab shows a failed write over another theme's error page as failed.

= 1.55.3 =
* A real PHP error gets the 500 page again. A fault raised through a hook was shown as "Back shortly" with a 503.
* Error pages another theme marked as safe to delete are replaced. Any other file is left alone.
* A static 504 page in the errors folder, with its .htaccess line.

= 1.55.2 =
* Three guides take new wording about the other websites they link to. Every link stays.
* The structured data names the author as Mohd Elfie Nieshaem Juferi, at https://menj.bio. Nothing visible changes.

= 1.55.1 =
* On a multisite subsite the Upkeep tab shows a network note in place of the Write the error pages now button, which gave a false success notice there.
* A file that could not be written no longer always blames wp-content: the source file may be unreadable.

= 1.55.0 =
* The database error page now says "We cannot reach our database", and the PHP error page is titled "Something went wrong".
* The Upkeep tab tells an outdated copy of an error page from a current one, and lists the .htaccess lines for the new static 403, 500, 502 and 503 pages in the errors folder.

= 1.54.0 =
* Unlist any entry from its editor box, Quick Edit or Bulk Edit. It still opens from its own link, but no listing, search, feed or sitemap shows it, and it is marked noindex. Post lists gain an Unlisted column and an Unlisted view.
* Searches use readable addresses such as /search/apostasy/. Set the base word in Settings, Permalinks or on the Content tab.
* The reading progress bar, which only rebuttals had, is set on the Content tab: on or off, colour, height, top or bottom, and the entry types. It now runs on guides, Journal posts and pages too by default. Doubts never get it.
* The [murtadd_social_icons] shortcode and the Profile icons pattern put the profile icons anywhere. Each icon is a 32-pixel target with a visible focus ring.

= 1.53.1 =
* With Rank Math on, an Article it prints where the theme has none of its own (the front page, a doubt, the FAQ page) gains an image: the featured image where the post has one, else the share image. On a single post it also gains the post's publish and modified dates where it lacks them. Nothing Rank Math set is changed.

= 1.53.0 =
* Theme Options is rebuilt as cards with tabs. The tabs switch without a reload and work from the keyboard. Booleans are toggle switches, the link caps are sliders that show their value, the fatwa sort is three cards, and the accents use WordPress's colour picker. Every option key and saved value is unchanged.
* A refused login address now shows its error after saving. The screen never printed settings messages before.
* The skip link moves focus into the page content, and the footer sits outside the main content, as its own landmark.
* Theme Options builds only the tab you open. Other tabs load when you choose them.
* With "Your latest posts" chosen under Settings, Reading, the front page shows the posts, with the footer links.
* The structured data escapes "<" and ">", so text in a title cannot close its script tag.
* The missing-pages notice can be dismissed, and the security warning can be closed.
* The contrast check's messages are translatable, and languages/murtadd.pot is regenerated.

= 1.52.0 =
* Doubt and rebuttal pages were missing one ">" in their markup, so a stray character showed above the title, the side rail sat below the article, and the footer bar ran 20 to 48 pixels past the screen edge. Fixed, and the rail sits beside the article again on wide screens.
* Phones get 44-pixel tap targets in the menu and footer, and 16-pixel search fields, so iOS no longer zooms in.
* Escape closes the phone menu and any open submenu. Submenu links report aria-expanded.
* The contact form ties each error to its field and marks the message as required in text.
* 4 colour pairs that failed WCAG AA contrast now pass.

= 1.51.0 =
* A Journal at /journal/: dated posts on doubt, leaving and the rulings on apostasy, beside the guides, which stay as they are. The menu and the footer link to it.
* 8 posts ship with fixed dates: 3 from October, 1 on 16 November and 4 in December, one of them for 1 Rajab. A past date is published, a future date is scheduled, and a second run of the seeder changes nothing.
* Each post is a BlogPosting in the page's one graph, part of the Journal as a Blog.
* A site set up before this release keeps its posts page: the seeded Blog page becomes the Journal page, and /blog/ redirects to /journal/.
= 1.50.0 =
* A small pixel book beside a rebuttal's sources and a fatwa's primary source, and an envelope on the contact form. Still for readers who ask for reduced motion.
= 1.49.0 =
* The JSON-LD graph describes the whole page: the page type, the sidebar, rail and footer, the verses shown, the glossary terms defined and the featured image. Every type printed before stays, doubts stay QAPages and rebuttals keep their Claim. Letters become open-letter Articles.
* A glossary term gets a DefinedTerm only where the page shows its tooltip. A term found only in a heading, a quotation or Arabic text gets none.
* Search results and the blog page carry their own address as url and @id. Before, both took the home page's.
* The sidebar node lists the Topics, Fatwa and Doubts dropdown links that sidebar.php prints.
* Word counts and reading times count Arabic words. str_word_count() saw only Latin letters.
* A doubt links its rebuttal as significantLink only once the rebuttal is published, as the page does.

= 1.48.0 =
* The doubt and the rebuttal on Qur'an 4:34 move to /doubts/quran-wife-beating-verse/ and /rebuttals/quran-wife-beating-verse-in-context/. A live site renames them in place once, and the old addresses answer with a 301.

= 1.47.0 =
* Every title tag reads "page title | site name" and stays under 60 characters, with or without Rank Math.
* All schema.org markup stays, as the owner decided on 2026-11-03 for GEO, AEO and AIO. Rebuttal and fatwa Articles gain an image, and the author a url.
* Archives print a canonical link, descriptions stop at 160 characters, and an image sitemap lists featured and attached images.

= 1.46.0 =
* The home page and the Start Here page carry a "Not sure where to start?" card. Its button opens the Compelling Evidence quiz in the same tab, at the evidential case base URL plus /quiz/?from=murtadd.
* A switch on the Linked sites tab turns the card off. It is on by default.

See docs/changelog.md for earlier releases.

== Upgrade Notice ==
= 1.70.3 =
Replace the theme files, then clear any page cache.

= 1.70.2 =
Replace the theme files, then clear any page cache.

= 1.70.1 =
Replace the theme files, then clear any page cache.

= 1.70.0 =
Replace the theme files, then clear any page cache.

= 1.69.1 =
Replace the theme files. The Islamic dilemma guide takes its two new links on the next admin page load, unless you edited that guide.

= 1.69.0 =
Replace the theme files, open any admin page, then clear any page cache.

= 1.68.0 =
Replace the theme files. Upkeep will list the Journal posts as newer versions; take the bundled text for any you never edited.

= 1.67.1 =
Replace the theme files. Nothing else to do.

= 1.67.0 =
Replace the theme files. If the Abstract Box, CitePress or Endmark plugin is active, the theme leaves that feature to it; deactivate the plugin to use the theme's own. Settings are on the new Reading tab.

= 1.66.0 =
Turn on Rank Math, Redirections, before you upload, or the old addresses stop redirecting. The theme sends no 301 of its own.

= 1.65.0 =
Replace the theme files and clear any page cache. Entries open with a photograph; switch it off under Theme Options, Content, Photographs.

= 1.64.0 =
Replace the theme files and clear any page cache. The home page shows five photographs and the small uppercase labels change face. Switch the photographs off under Theme Options, Content if you prefer the page without them.

= 1.63.3 =
Replace the theme files and clear any page cache. The quiz card and the support notice are centred like the other blocks.

= 1.63.2 =
Replace the theme files. The polygamy doubt is corrected on the next admin page load, unless you edited it.

= 1.63.1 =
Replace the theme files. The Islamic dilemma guide loses its box of outside links on the next admin page load, unless you edited that guide.

= 1.63.0 =
The theme needs PHP 8.4 or newer. Check Tools, Site Health, Info, Server for your PHP version, and ask your host to switch to 8.4 before you update.

= 1.62.0 =
Nine new doubts. Replace the theme files, then choose Appearance, Theme Options, Setup, Create anything missing. It adds the new doubts and leaves every post you have edited alone.

= 1.61.1 =
Replace the theme files. If 1.61.0 was already installed and you ran Setup, a rebuttal shared by several doubts may show the newer doubt on its card. Open that rebuttal and pick the doubt you want in the related doubt box.

= 1.61.0 =
Five new doubts. Replace the theme files, then choose Appearance, Theme Options, Setup, Create anything missing. It adds the new doubts and leaves every post you have edited alone.

= 1.60.4 =
Documentation only. Replace the theme files, then open any admin page once. Nothing else to do.

= 1.60.3 =
Replace the theme files, then open any admin page once. Nothing else to do.

= 1.60.2 =
Documentation only. Replace the theme files, then open any admin page once. Nothing else to do.

= 1.60.1 =
Replace the theme files, then open any admin page once. If an item could not be written before, the sync now tries it again.

= 1.60.0 =
Replace the theme files, then open any admin page once. The new rebuttal is added by the content sync.

= 1.59.3 =
Documentation only. Replace the theme files, then open any admin page once. Nothing else to do.

= 1.59.2 =
Documentation only. Replace the theme files, then open any admin page once. Nothing else to do.

= 1.59.1 =
Replace the theme files. Nothing else to do.

= 1.59.0 =
Items created by earlier versions have no record of their original text, so the theme treats any that differ from the bundle as edited and lists them under Upkeep for you to decide. Nothing is overwritten or trashed without your choice.

= 1.58.7 =
Replace the theme files. Nothing else to do.

= 1.58.6 =
Replace the theme files. Nothing else to do.

= 1.58.5 =
Replace the theme files. Nothing else to do.

= 1.58.4 =
Replace the theme files. Nothing else to do.

= 1.58.3 =
Phone layout fixes. A drop-in update.

= 1.58.2 =
Accessibility fixes. On the fatwa index, press the Filter button to apply the choices.

= 1.58.1 =
Replace the theme files. Nothing else to do.

= 1.58.0 =
Replace the theme files. A site that already created the apostasy-penalty guide keeps its old text; see docs/upgrading.md to paste the new section.

= 1.57.1 =
Replace the theme files. Nothing else to do. Entries already created from 1.57.0 keep their wording; edit them in the post editor to take the new text.

= 1.57.0 =
Replace the theme files, then open Appearance, Theme Options, Setup and choose Create anything missing to add the six new posts.

= 1.56.2 =
Replace the theme files. Nothing else to do. Sites that already created the 14 entries from 1.56.0 keep them as they are; edit them in the post editor or delete them and choose Create anything missing.

= 1.56.1 =
Replace the theme files. Nothing else to do. To clear the spam from Google, see the steps in docs/upgrading.md.

= 1.56.0 =
Replace the theme files, then open Appearance, Theme Options, Setup and choose Create anything missing to add the 14 new posts.

= 1.55.12 =
Replace the theme files. Nothing else to do: the first admin page fills in the two new links on the pages the theme created.


= 1.55.11 =
Replace the theme files. On a site in a subfolder, also put a copy of assets/icons/favicon.ico in the domain root folder (or, with a Site Icon set, that icon converted to an ICO file named favicon.ico); otherwise nothing to do.

= 1.55.10 =
Upload the whole theme folder. Open one admin page so the error pages are written again with the icon.

= 1.55.9 =
Upload the whole theme folder. Nothing else needs doing. The new parts of a Journal post are on the Content tab, under Journal posts; key points and sources are written on the post screen.

= 1.55.8 =
Documentation only. Nothing needs doing.

= 1.55.7 =
Upload with hidden files shown, so the new .htaccess files go up. Then check the Security tab for PHP files at the top of the site that are not WordPress's own.

= 1.54.0 =
Readable search addresses and the reading progress bar are on by default. Check both on the Content tab.

= 1.53.1 =
Structured data fix. Nothing needs doing.

= 1.53.0 =
Theme Options has a new layout. Settings keep their values; nothing needs doing.

== Data removal ==
WordPress does not execute an uninstall routine for themes. If the theme is removed permanently, delete these options manually (WP-CLI: wp option delete <name>): murtadd_search, murtadd_unlisted, murtadd_security_log, murtadd_security_gone, murtadd_security_counts, murtadd_security_failed, murtadd_security_htaccess, murtadd_sec_seed_marked, murtadd_ce_slug_backfill, murtadd_dev_files_lock, murtadd_dev_files_version, murtadd_guide_rules, murtadd_guide_wording, murtadd_guides_seeded, murtadd_journal_seeded, murtadd_journal_seeding, murtadd_open_letters_retired, murtadd_slug_renames_done, murtadd_unlisted_synced, murtadd_colours, murtadd_cross_links, murtadd_contextual_links, murtadd_content_display, murtadd_security, murtadd_upkeep, murtadd_dropins_stamp, murtadd_dropins_status, murtadd_placeholder_copy_retired, murtadd_topics_seeded, murtadd_schools_seeded, murtadd_doubt_categories_seeded, murtadd_rewrite_version, murtadd_needs_setup, murtadd_template_paths_migrated, murtadd_content_seeded, murtadd_seeded_slugs, murtadd_profiles, murtadd_author_name.

The theme also keeps unlist_posts, the Unlist Posts & Pages plugin's own option, in step with its unlisted entries. Delete it too unless that plugin stays in use.

Also delete the daily security tallies, one row a day per counter, named murtadd_security_tally_<counter>_<date> (WP-CLI, whose --search takes * as its wildcard: wp option list --search='murtadd_security_tally_*' --field=option_name | xargs -n1 wp option delete).

Then delete two kinds of user meta, which are stored per user: murtadd_setup_notice_dismissed, and _murtadd_last_login, which holds each account's last login time and IP address (WP-CLI: wp user meta delete <user> <key>, for each user).

All CPT posts and taxonomy terms persist by design.
