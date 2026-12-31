# Upgrading Murtadd

## Updating an existing site

1. Turn on hidden files in the FTP program (in FileZilla: Server, Force showing hidden files). The theme carries `.htaccess` files in its own folder and in `tests/`, `bin/`, `docs/`, `config/` and `vendor/`.
2. Upload the new `murtadd` folder into `wp-content/themes/` as `murtadd-new`.
3. Rename the live folder to `murtadd-old` and at once `murtadd-new` to `murtadd`, at a quiet hour and with Appearance, Themes closed. A page asked for between the two renames finds no theme, and that screen switches the site to another theme if it finds the folder missing. If WordPress did switch to another theme, activate the theme again under Appearance, Themes. Delete the old one once the site looks right.
4. Open any admin page as an administrator. The error pages are brought up to date, and the first request after the version change removes the development files. The `.htaccess` blocks are checked at most once an hour, so they follow on the next check. Changing a Security setting and saving runs the check at once; a save that changes nothing does not.
5. Read the note below for every version you pass.

Upgrading in place does not run the activation steps. If something is missing, use Appearance, Theme Options, Setup, Create anything missing.

An upload straight into the live folder is riskier. While one of the files in `inc/` is missing, visitors see the 503 "Back shortly" page, but nothing checks `functions.php`, the templates, the stylesheets or the scripts, so the temporary folder and the rename stay the safe way.

Never upload WordPress core to a live folder without `wp-config.php` in place. The installer answers anyone in that state.

## 1.70.2 → 1.70.3

Replace the theme files and clear any page cache.

## 1.70.1 → 1.70.2

Replace the theme files and clear any page cache.

## 1.70.0 → 1.70.1

Replace the theme files and clear any page cache.

## 1.69.1 → 1.70.0

Replace the theme files and clear any page cache.

What changed for you: every Journal post, guide and rebuttal shows a pullquote. To turn it off, open Appearance, Murtadd, Reading.

## 1.69.0 → 1.69.1

Replace the theme files. Nothing else to do. The next admin page load adds the two new sentences to the Islamic dilemma guide, unless you edited that guide by hand. An edited guide keeps its text, and you can add the sentences in the editor from `inc/data/seed/guides.json`.

What changed for you: the Islamic dilemma guide links to the full reply on islamicdilemma.info.

## 1.68.0 → 1.69.0

Replace the theme files, open any admin page as an administrator, then clear any page cache.

If Rank Math's Redirections module is on, `/blog/` then redirects to `/journal/`. With it off, `/blog/` answers 404. A home page description you typed in Rank Math is kept. A title typed there is not: the theme builds every title, from your tagline on the home page.

## 1.67.1 → 1.68.0

Replace the theme files and clear any page cache. Then open Appearance, Murtadd, Upkeep.

What changed for you: the eight Journal posts gain an "In short" box and a Sources panel. The sync cannot prove you never edited a post made before this version, so each one is listed as "newer version available". Choose "Take the bundled text" for the ones you never edited, or "Keep mine". Open a few source links before you rely on them: the hadith links point at sunnah.com and were not opened when they were written.

## 1.67.0 → 1.67.1

Replace the theme files and clear any page cache. Nothing else to do.

What changed for you: entries on the topics Theodicy and Women in Islam open with their own photograph instead of the mosque interior.

## 1.66.0 → 1.67.0

Replace the theme files and clear any page cache. Nothing else to do.

What changed for you: doubts, rebuttals, Journal posts and guides end with a "Cite this page" box, rebuttals, Journal posts, guides and letters end with a small symbol, and the `[abstract]` and `[cite]` shortcodes work. Everything is on the new Reading tab. If the Abstract Box, CitePress or Endmark plugin is still active, the theme leaves that feature to it; deactivate the plugin to use the theme's own, then check Reading. The plugins' own settings are not imported.

## 1.65.0 → 1.66.0

Replace the theme files and clear any page cache. One step: in Rank Math, switch Redirections on.

What changed for you: the theme sends no 301 of its own. Old addresses, renamed slugs, replaced entries and the retired doubt-category addresses redirect only while Rank Math, with its Redirections module, is active. The theme adds each one to Rank Math's list the first time it is visited, so it appears under Rank Math, Redirections. With Rank Math off, those addresses answer 404. `/?s=term` is no longer redirected.

## 1.64.0 → 1.65.0

Replace the theme files and clear any page cache. Nothing else to do.

What changed for you: doubts, rebuttals, guides and Journal posts open with a wide photograph and its credit. The picture follows the doubt category or the topic; a topic without one of its own shows the mosque interior from the home page. The "Photographs" switch under Theme Options, Content turns every photograph off, banners included.

## 1.63.3 → 1.64.0

Replace the theme files and clear any page cache. Nothing else to do.

What changed for you: the home page shows five photographs, each credited under "Photograph credits" above the footer, and the small uppercase labels are drawn in Bebas Neue. To go back to the page without photographs, turn off "Photographs" under Theme Options, Content. The label face has no switch; remove `labels.css` from `functions.php` to drop it.

## 1.63.2 → 1.63.3

Replace the theme files and clear any page cache, since the fix is in the stylesheet. Nothing else to do.

## 1.63.1 → 1.63.2

Replace the theme files. Nothing else to do. The next admin page load corrects one sentence in the polygamy doubt, unless you edited that doubt by hand.

## 1.63.0 → 1.63.1

Replace the theme files. Nothing else to do. The next admin page load removes the box of outside links from the Islamic dilemma guide, unless you edited that guide by hand. An edited guide keeps its text, and you can delete the box in the editor.

What changed for you: one guide ends without a list of outside links.

## 1.62.0 → 1.63.0

Switch the site to PHP 8.4 or newer at your host, then replace the theme files. WordPress refuses to install or update the theme on an older version, so the update stops with a message if the switch is missed. Nothing else to do.

What changed for you: the stated minimum is now PHP 8.4. Nothing on the site looks different.

## 1.61.1 → 1.62.0

Replace the theme files, then open Appearance, Theme Options, Setup and choose Create anything missing. The Setup tab should report nine doubts missing before you do. Existing posts are left as they are.

What changed for you: nine new doubts appear in the list, the homepage grid and the doubt archive. Posts you edited stay as you left them.

## 1.61.0 → 1.61.1

Replace the theme files. Nothing else to do. If 1.61.0 was already installed and the five new doubts were created, a rebuttal that two or more doubts share may already show the newer doubt on its card. Open that rebuttal in the editor and choose the doubt you want in the related doubt box.

## 1.60.4 → 1.61.0

Replace the theme files, then open Appearance, Theme Options, Setup and choose Create anything missing. The Setup tab should report five doubts missing before you do. Existing posts are left as they are.

What changed for you: five new doubts appear in the list, the homepage grid and the doubt archive. Doubts you edited stay as you left them.

## 1.60.3 → 1.60.4

Replace the theme files, then open any admin page as an administrator. Nothing else to do.

What changed for you: nothing in the theme itself. The developer notes describe the content sync more fully.

## 1.60.2 → 1.60.3

Replace the theme files, then open any admin page once as an administrator. Nothing else to do.

What changed for you: when saving one field of a doubt or rebuttal fails, the sync restores the item and tries again on a later admin page load, at least 15 minutes after the failure. Before, such an item waited on Appearance, Murtadd, Upkeep for you to take the bundled text.

## 1.60.1 → 1.60.2

Documentation only: no theme code, seed text or setting changes. Replace the theme files, then open any admin page once as an administrator, so the steps that follow every version change run as usual. Nothing else to do.

## 1.60.0 → 1.60.1

Replace the theme files, then open any admin page once as an administrator. Nothing else to do.

What changed for you: a failed item no longer marks the sync as finished. The sync tries it again on a later admin page load, at least 15 minutes after the failure.

## 1.59.3 → 1.60.0

Replace the theme files, then open any admin page once as an administrator. The content sync adds the new rebuttal, `iblis-and-the-command-to-prostrate`, from `inc/data/seed/rebuttals.json`; `checksums.json` was rewritten for it. Nothing else to do.

## 1.59.2 → 1.59.3

Documentation only: no theme code, seed text or setting changes. Replace the theme files, then open any admin page once as an administrator, so the steps that follow every version change run as usual. Nothing else to do.

## 1.59.1 → 1.59.2

Documentation only: no theme code, seed text or setting changes. Replace the theme files, then open any admin page once as an administrator, so the steps that follow every version change run as usual (the content-sync check, the rewrite-rule flush and the development-file cleanup). Nothing else to do.

## 1.59.0 → 1.59.1

Replace the theme files. Nothing else to do. The fatwa filters are untouched and the owner decision on them stays open.

## 1.58.7 → 1.59.0

Replace the theme files. Nothing to do by hand, but expect one notice. The doubts, rebuttals, guides and Journal posts created by earlier versions have no recorded fingerprint, so the theme cannot prove you never edited them. Any whose text differs from the bundle is listed under Appearance, Murtadd, Upkeep as "newer version available". Choose "Take the bundled text" for the ones you never edited, or "Keep mine". An item identical to the bundle is recorded at once and updates by itself from then on. Nothing is overwritten or trashed without your choice, and a dropped item goes to the Trash, never deleted. After a change to any file in `inc/data/seed/` that the sync reads, run `php bin/seed-checksums.php`. To switch the whole behaviour off, add `define( 'MURTADD_DISABLE_CONTENT_SYNC', true );` to `wp-config.php`. The fatwa filters are untouched and the owner decision on them stays open.

## 1.58.6 → 1.58.7

Replace the theme files. Nothing else to do. The fatwa filters are untouched and the owner decision on them stays open.

## 1.58.5 → 1.58.6

Replace the theme files. Nothing else to do. Presentation only. The fatwa filters are untouched and the owner decision on them stays open.

## 1.58.4 → 1.58.5

Replace the theme files. Nothing else to do. Presentation only. The fatwa filters are untouched and the owner decision on them stays open.

## 1.58.3 → 1.58.4

Replace the theme files. Nothing else to do. Presentation only. The fatwa filters stay as 1.58.2 left them; whether a change in a filter should submit the form is an owner decision still open, and this release does not touch it.

## 1.58.2 → 1.58.3

Drop-in update, no settings change. Mobile-first audit: scratch WordPress with seeded content (long article, long titles and URLs, wide table, code, embed, gallery, comments, archives), Playwright at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 px over 15 page types, axe-core 4 (wcag2a to wcag22aa and best-practice).

| Id | Severity | Risk of fix | Finding | Status |
|---|---|---|---|---|
| MF-01 | High | Medium | Bare tables overflowed pages, rebuttals, letters and guides (scrollWidth 830 to 1131). Overflow at 5 page types up to 480 px, 4 at 768 and 1024, none at 1280 | Fixed (PHP filter and CSS) |
| MF-02 | High | Low | Fixed-width embed overflowed a post (580 px) | Fixed (CSS) |
| MF-03 | Medium | Medium | `scrollable-region-focusable` on code blocks | Fixed (`tabindex="0"`) |
| MF-04 | Medium | Low | 66 targets under 24 px at 375 px (chips, back and more links, breadcrumbs, footer links) | Fixed, 7 left (core markup: skip link, comment checkbox, login) |
| MF-05 | Low | Low | Body copy under 16 px (17 at 375 px) | Four classes fixed; labels and notes of 11.5 to 14 px left |
| MF-06 | Low | Medium | wp-login.php: layout shift 0.04, no `main` landmark (core markup) | Manual review |

Overflow count per width before and after: 320 to 480 px 5 to 0, 768 and 1024 px 4 to 0, 1280 px 0 to 0. No axe rule fails on the front end afterwards except core's login markup. Desktop (1024, 1280) pages grow by 8 to 60 px in height because chips take a 24 px minimum and four paragraphs take 16 px.

Remaining risks: the filter changes markup of every main text (a table gets a labelled, focusable region); a theme or plugin that relies on bare tables inside `the_content` could see an extra wrapper. Follow-ups: pin the image width and height attributes in the seeded galleries, reserve space on the login page, review microcopy under 14 px.

## 1.58.1 → 1.58.2

Drop-in update, no settings change. The WCAG 2.2 AA register (scratch WordPress, axe-core 4 with the wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa and best-practice tags, at 1280 and 375 px; keyboard walk, 320 px reflow, text-spacing override):

| Id | Severity | WCAG | Component | Finding | Status |
|---|---|---|---|---|---|
| MU-01 | Major | 3.2.2 | Fatwa filters | A select change submitted the form | Fixed |
| MU-02 | Major | 1.3.1, 4.1.2 | Search form | The label named an id the input lacked | Fixed |
| MU-03 | Minor | 4.1.2 | Doubts list | Anchor with `role="row"` | Fixed |
| MU-04 | Major | 2.4.11 | Back-to-top button | Fixed element could cover a focused control | Fixed |
| MU-05 | Minor | 1.3.1 | wp-login.php | No `main` landmark in core's login markup | Manual review, core markup |

Manual review still open: a screen-reader pass (NVDA, VoiceOver) of the glossary pop-ups and the reading-progress bar. Code audit against the upgrade rules found no unescaped output, no state-changing handler without nonce and capability check (the `murtadd_sec_*` handlers go through `murtadd_sec_check()`), no remote assets and no debug-mode notices. Licences of every bundled asset are listed in `license.txt` and `readme.txt` (Copyright). The theme folder name is not assumed by code; the docs ask for `murtadd`.

## 1.58.0 → 1.58.1

Replace the theme files. Nothing else changes: the figure is a file in the theme folder, so it updates with the upload. The guide's text for the figure (its description and caption) is in the post body and keeps the 1.58.0 wording unless you paste the guide again.

## 1.57.1 → 1.58.0

Replace the theme files. The new section is in `inc/data/seed/guides.json`, in the guide `the-apostasy-penalty`.

A site that already created that guide keeps the old text, because the seeder never rewrites a post. To take the new section, open the guide in the editor, switch to the code editor and replace the body with the guide's `body` from `guides.json` followed by its Sources list (an ordered list of the entries in `sources`, which the theme appends on a fresh guide, four of them new in 1.58.0), with each `{{url:...}}` token replaced by the site address and `{{theme:/assets/images/isnad-leaving-islam.svg}}` by the full address of that file in the theme folder. The one-sentence pointers added to the doubt `the-hadith-about-leaving` and the rebuttal `apostasy-and-the-classical-law` are not applied to existing posts either; add them by hand in the editor if you want them, or leave those two as they are.

Nothing else changes.

## 1.57.0 → 1.57.1

Replace the theme files. Nothing else changes. A site that already created the 1.57.0 entries keeps their wording; edit the three affected posts in the editor to take the new text.

## 1.56.2 → 1.57.0

Replace the theme files. The new entries are in `inc/data/seed/doubts.json` and `inc/data/seed/rebuttals.json`.

An existing site does not gain them by itself. Open Appearance, Theme Options, Setup and choose Create anything missing to add the six new posts. Existing posts are left as they are.

## 1.56.1 → 1.56.2

Replace the theme files. Nothing else changes. The 14 entries from 1.56.0 are reworded in `inc/data/seed/doubts.json` and `inc/data/seed/rebuttals.json`, with the same slugs. A site that already created them keeps the old text, because the seeder never rewrites existing posts. To take the new text, edit each post in the editor, or move the 14 posts to the trash, empty the trash and choose Appearance, Theme Options, Setup, Create anything missing. Do the second only if nobody has edited them and no other page links to the old text.

## 1.56.0 → 1.56.1

Replace the theme files. Nothing else changes. The new preset needs no setting: the Spam presets switch on the Upkeep tab covers it.

Clearing the spam from Search Console is a separate job, done outside the theme:

1. Replace the `robots.txt` file in the site root. The live file lists 19 `sitemap-N.xml` files that do not exist. Delete it so WordPress and Rank Math answer for `/robots.txt`, or save it with only `User-agent: *`, `Allow: /` and `Sitemap: https://murtadd.org/sitemap_index.xml`.
2. In Search Console, open Sitemaps, remove each `sitemap-N.xml` and submit `sitemap_index.xml`.
3. Do not block `/?items/` or `/?cateitems/` in `robots.txt`. Google has to fetch an address to see its 410.
4. Open Indexing, Removals, New request, Remove all URLs with this prefix, and enter `https://murtadd.org/?items/`, then `https://murtadd.org/?cateitems/`. Each hides the addresses from results for about six months while the 410s are recrawled.
5. Watch Indexing, Pages. The Valid count falls as Google recrawls, which takes weeks for hundreds of thousands of addresses.

## 1.55.12 → 1.56.0

Replace the theme files. The new entries are in `inc/data/seed/doubts.json` and `inc/data/seed/rebuttals.json`.

An existing site does not gain them by itself. Open Appearance, Theme Options, Setup and choose Create anything missing. The Setup tab should report 14 entries missing before you do. Existing posts are left as they are.

The hadith numbers and gradings in the new entries were checked on shamela.ws, and the Qur'an references on api.quran.com, on 2026-11-06. The Egypt citation (Law No. 1 of 2000, article 20, on khul') in the entry on a wife's right to end a marriage was checked on 2026-11-06 against legal commentary and a fatwa from Dar al-Ifta. The official gazette text was not consulted.

## 1.55.11 → 1.55.12

Replace the theme files. Nothing else changes. The first admin page fills the two new counterpart links on pages the theme created; a page you edited keeps its own value.


## 1.55.10 → 1.55.11

Replace the theme files. Nothing else changes. On a site in a subfolder, put a copy of `assets/icons/favicon.ico` in the domain root (or, with a Site Icon set, that icon converted to an ICO file named `favicon.ico`), since browsers ask for `/favicon.ico` there.

## 1.55.9 → 1.55.10

Upload the whole theme folder. The new files are in `assets/icons/`: `apple-touch-icon.png`, `site-icon-maskable-512.png` and `site.webmanifest`. Open one admin page so the error pages are written again with the icon. If a `favicon.ico` file sits in the site root, the web server sends it and the theme never answers; delete it to use the theme's.

## 1.55.8 → 1.55.9

Upload the whole theme folder. The new files are `LICENSE`, `inc/article.php`, `assets/css/article.css` and `assets/css/article.min.css`, and `tests/ArticleTest.php` in a working copy. Nothing needs running.

- The Content tab has a Journal posts card. "In short", the contents and related posts are on; the one-line next step in the text is off.
- "In short" and the sources show only on a post that has them. Write them in the Journal fields box on the post screen. The seeded posts carry none, so they show the contents, the next step and related posts until you add them.
- Journal posts now have a Topics box. Topic pages list a post once it has a topic.
- The theme is now under the GNU GPL, version 3 or later.

## 1.55.7 → 1.55.8

Drop-in. Nothing to run. The release changes documents only.

## 1.55.6 → 1.55.7

Upload the whole theme folder, the new `.htaccess` files in it included. FTP clients often hide files whose names begin with a dot; turn on "show hidden files" (in FileZilla: Server, Force showing hidden files) before the upload. The new files are `.htaccess`, `inc/dev-files.php`, `tests/LiveLogsTest.php` and the `.htaccess` in `tests/`, `bin/`, `docs/`, `config/` and `vendor/`.

- On the first page load afterwards the theme removes `.git`, `.github`, `.claude`, `tests`, `config`, Composer's files and everything in `vendor/` but Parsedown from its folder on the server. To keep them on a live site run from a working copy, add `define( 'MURTADD_KEEP_DOTFILES', true );` to `wp-config.php` first.
- On Apache, with a writable `.htaccess`, the first admin page writes two sections into it: "Murtadd: only WordPress root PHP" and "Murtadd: deny direct core files". On another server, or with a read-only `.htaccess`, nothing is written; ask the host to refuse the same files (`murtadd_sec_root_lines()` and `murtadd_sec_core_lines()` in `inc/security.php` hold the rules). Then open Appearance, Theme Options, Security: "Files at the top of the site" lists every root PHP file that is not WordPress's own. Delete each one you did not put there (the `ox-*.php` files from the compromise among them).
- If the site runs another PHP file at its root by design, add `define( 'MURTADD_ALLOW_ROOT_PHP', true );` to `wp-config.php`, or add its name with the `murtadd_root_php_allow` filter. If a plugin or the host needs one of the core files by address, add `define( 'MURTADD_ALLOW_CORE_FILES', true );`. The next admin page within the hour takes the section out.
- The spam presets are on. Clear page caches so the cached home page stops answering `/?items/…`, then switch "Spam presets" off on the Upkeep tab only if one of those addresses is real.

## 1.55.5 → 1.55.6

Drop-in. Upload the whole theme folder. Nothing to run. A translation of the theme needs the three changed home-page strings, the new lede and the sidebar's label ("Site menu and search") translated.

## 1.55.4 → 1.55.5

Upload the whole theme folder. The first admin page writes the copies of the static error pages into `wp-content/murtadd-errors/`. If `.htaccess` carries the old `ErrorDocument` lines, which point at the theme's `errors/` folder, replace them with the lines from the Upkeep tab. The old lines still work on a site at the domain root.

## 1.55.3 → 1.55.4

Drop-in. Upload the whole theme folder. No new files and no settings to change.

## 1.55.2 → 1.55.3

Drop-in. Upload the whole theme folder: the new file is `errors/504.html`. The first admin page rewrites the drop-ins in wp-content. To use the 504 page, add its `ErrorDocument` line from the Upkeep tab to `.htaccess`.

## 1.55.1 → 1.55.2

Drop-in. Upload the whole theme folder: the new file is `inc/data/seed/guide-wording.json`. On the first admin visit, the `islamic-dilemma` and `is-islam-false` guides take the new wording if nobody has edited them. An edited guide keeps its text: change the sentences by hand, as `docs/changelog.md` gives them.

## 1.55.0 → 1.55.1

Drop-in. Upload the whole theme folder. Nothing to run.

## 1.54.0 → 1.55.0

Replace the theme and open any admin page as an administrator: the error pages are rewritten once, with the new database wording. To use the static pages, add the `ErrorDocument` lines from the Upkeep tab to `.htaccess`.

## 1.49.0 → 1.50.0

Drop-in. Upload the whole theme folder: the new files are four images in `assets/images/`.

## 1.48.0 → 1.49.0

Drop-in. Upload the whole theme folder: the new file is `inc/schema-graph.php`. Nothing to run; the graph is built on each request. Check a doubt, a rebuttal and a school page in the Schema Markup Validator once, with Rank Math on and off.

## 1.47.0 → 1.48.0

Drop-in. Upload the whole theme folder: the new file is `inc/slug-renames.php`. On the first request after the upload, the doubt and the rebuttal on Qur'an 4:34 take their new addresses, and the old ones answer with a 301. Nothing to run.

1. Clear any page cache.
2. In Google Search Console, the old addresses will report as redirects. That is expected.

## 1.46.0 → 1.47.0

Drop-in. Upload the whole theme folder: the new file is `inc/seo-title.php`. Nothing to run; titles, structured data, canonicals and the image sitemap are built on each request.

1. **Rank Math.** With Rank Math active, the theme now builds the title tag itself (`<page title> | <site name>`, under 60 characters), and its Article gains the theme's image and the author's url where it has none. The theme removes nothing from Rank Math's graph. Check one doubt and one rebuttal in a structured-data validator.
2. Clear any page cache.

## 1.43.3 → 1.45.0

Additive. Upload the whole theme folder: new files are `inc/security.php`, `inc/security-detector.php`, `assets/js/security.js`, `assets/css/security.css` and their `.min` twins. No database step.

1. **New Security switches, on by default:** application passwords off, REST changes only from a logged-in browser, the spam gate and 410 Gone for removed spam. Anything that publishes with an application password or through XML-RPC stops working; posts it sends wait as Pending.
2. **XML-RPC off now also writes `.htaccess` on Apache** (a "Block xmlrpc.php" section). Switching XML-RPC back on removes it.
3. **Locked out of a remote tool?** Add `define( 'MURTADD_SECURITY_LOCK', false );` to `wp-config.php`.
4. Clear any page cache.

## 1.42.0 → 1.42.1

Drop-in. Upload the whole theme folder: new files are `inc/data/seed/topics.json`, `rebuttals.json`, `doubts.json` and `pages.json`, and `inc/seed-data.php` now holds only the code that reads them. Ship the four JSON files with it; without them the seeder creates no entries and activation leaves the five written pages uncreated until the files are back; nothing fails. No database step, and nothing already on the site changes.

Where earlier notes say to paste a revised entry from `inc/seed-data.php`, take it from `inc/data/seed/rebuttals.json` or `doubts.json` instead.

## 1.41.0 → 1.42.0

Additive. Upload the whole theme folder: new files are `inc/glossary.php`, `inc/data/glossary.json`, `assets/css/glossary.css`, `assets/js/glossary.js`, `assets/css/breadcrumbs.css`, `assets/css/editor.css` and their `.min` twins. No database step.

1. **The settings screen is now Appearance → Theme Options.** Same page, same tabs, same address.
2. **Breadcrumbs and the glossary are on by default** (Theme Options → Content display). Turn either off there.
3. **With Rank Math's breadcrumbs on**, Rank Math's trail replaces the theme's.

## 1.40.0 → 1.41.0

Additive, with one narrow content step. Upload the whole theme folder: new files are `inc/hardening.php`, `inc/hide-login.php`, `inc/login.php`, `inc/rank-math.php`, `inc/gone.php`, `inc/maintenance.php`, `inc/quran-text.php`, `410.php`, `dropins/`, `assets/css/login.css`, `assets/css/error-page.css`, `assets/fonts/kfgqpc-hafs-uthmanic-script.woff2` and its licence.

1. **Security tab (new).** On by default: author names kept private (`?author=` and author archives now 301 to the home page; the REST user list and users sitemap close), XML-RPC off, security headers. Check that nothing on the site relied on XML-RPC (the Jetpack app, old blog editors) before leaving it off.
2. **Private login address (off).** If you set one, `wp-login.php` and `wp-admin` stop answering visitors. If the address is lost, add `define( 'MURTADD_HIDE_LOGIN', false );` to `wp-config.php` and log in at `wp-login.php`. It stands down while the WPS Hide Login plugin is active.
3. **Rank Math.** With Rank Math active, the theme no longer prints its own description, Open Graph tags or JSON-LD graph; it adds its QAPage, Claim and fatwa fields into Rank Math's graph. If you had switched the theme's tags off by hand as the old docs asked, nothing more is needed. Check one doubt and one rebuttal in a structured-data validator.
4. **Upkeep tab (new).** Maintenance mode is off. Branded error pages are on: on the first admin page after the update the theme writes `maintenance.php`, `php-error.php` and `db-error.php` (and their stylesheet) into `wp-content`. It never overwrites a file it did not write; if you already have one, the tab says so and leaves it. The tab has a button to write them now. The 410 list ships empty; add spam paths there as you find them.
5. **Placeholder pages and letters.** On the first admin page after the update, each of `irtidad`, `about`, `faq`, `contact` and `privacy` that still reads exactly "Placeholder. Replace this text." gets its written copy, and each of the two lorem-ipsum letters still unedited goes to draft. Pages and letters you have edited are left alone. Then add a contact method to Contact and the host and plugin details to Privacy (see the comments in each, visible in the editor).
6. **Fatwa index.** While no Fatwa entry is published, `/fatwa/` says it is in preparation and the Fatwa links leave the sidebar, front-page footer, search page and 404 page.
7. **Qur'an face.** Verses in Arabic now use KFGQPC HAFS Uthmanic Script. Mark a verse as `<p class="murtadd-ayah" lang="ar" dir="rtl">` with bare digits for its number. Clear any page cache so visitors fetch the new stylesheets.

## 1.39.0 → 1.40.0

Additive. No content, template-structure or existing-option changes.

1. Replace the theme directory with the 1.40.0 build. Include `inc/contextual-links.php` and `inc/data/network-links.json`.
2. Contextual links are on by default: up to four links to this site and three to other sites in the text of each entry. To change that, go to **Theme Options → Contextual links**.
3. `inc/data/network-links.json` must stay byte for byte the same wherever it is carried. Update it everywhere or nowhere.

## 1.38.0 → 1.39.0

Content edits to existing bodies, so the seeder will not apply them to a live site. Either paste each revised entry from `inc/seed-data.php`, or, if the site is not yet public, clear the seeded posts and re-seed. Revised: `religion-by-registration`, `apostasy-and-the-classical-law`, `is-islam-a-cult`, `the-head-cover-and-modesty`, `what-leaving-actually-costs`, `the-age-of-aisha`, `marital-consent-and-the-rape-charge`, `where-was-god-when-i-was-hurt`, `i-was-hurt-and-nobody-helped`, `are-all-non-muslims-damned`, `polygamy-and-the-condition`, `afraid-of-what-happens-if-i-leave`, plus the style sweep, which touches most entries lightly.

## 1.37.1 → 1.38.0

Content only.

1. Replace the theme directory with the 1.38.0 build.
2. **Theme Options → Setup → Create anything missing** creates the three rebuttals and the doubt, and files them under the existing Theodicy term. If the term was ever deleted, setup recreates it.

## 1.36.1 → 1.37.0

Additive. No content or template-structure changes.

1. Replace the theme directory with the 1.37.0 build. Include `assets/icons/social/` and `inc/social.php`.
2. Go to **Theme Options → Profiles**. Set the author name and paste a URL for each platform the author is on. Save.
3. The icons appear in the footer immediately, and the `sameAs` set appears in the page structured data. Confirm with any structured-data validator on an article URL: the author Person node should list every URL you entered.
4. Nothing renders for a platform left blank, so there is no need to clear unused rows.

## 1.36.0 → 1.36.1

Drop-in. Two SVG path strings changed in `inc/share.php`; no content, option, or template structure touched. Replace the theme directory and the share row renders the cleaner marks. If 1.36.0's content edits were not yet pasted on the live site, see the 1.35.0 → 1.36.0 notes below; they still apply.

## 1.35.0 → 1.36.0

Content only, and all of it edits to existing bodies.

1. Replace the theme directory with the 1.36.0 build.
2. The seeder never rewrites an existing post, so on a live site none of these nine revisions apply automatically. Paste each from `inc/seed-data.php`: `the-age-of-aisha`, `is-islam-a-cult`, `the-challenge`, `what-leaving-actually-costs`, `captives-and-slavery`, `apostasy-and-the-classical-law`, `are-all-non-muslims-damned`, `the-head-cover-and-modesty`, `religion-by-registration`.
3. If the site is not yet public, clearing the seeded posts and re-seeding is faster.

## 1.34.0 → 1.35.0

1. Replace the theme directory with the 1.35.0 build.
2. `the-age-of-aisha` is an edit to an existing body, so the seeder will not apply it to a live site. Paste it from `inc/seed-data.php`, along with its three replacement sources.

## 1.33.0 → 1.34.0

1. Replace the theme directory with the 1.34.0 build.
2. Check **Theme Options → Linked sites** has the Compelling Evidence URL set. No URL means no counterpart asides render anywhere.
3. On a live site the seeder will not rewrite existing posts, so the 49 mappings apply to fresh installs only. To adopt them on an existing site, open each entry and fill the counterpart field, or clear the seeded posts and re-seed if the site is not yet public.

## 1.32.0 → 1.33.0

Content only.

1. Replace the theme directory with the 1.33.0 build.
2. **Theme Options → Setup → Create anything missing** creates the six rebuttals and the doubt.
3. `i-was-never-asked` links to `religion-by-registration`, so seed both or neither; the seeder handles the order.

## 1.31.0 → 1.32.0

1. Replace the theme directory with the 1.32.0 build.
2. **Theme Options → Setup → Create anything missing** creates the two new rebuttals.
3. The front-page cross-link card text changed in the template, so it updates on upload with no action needed. Check **Theme Options → Linked sites** if the Compelling Evidence URL was ever cleared; the card only renders when a URL is set.

## 1.30.0 → 1.31.0

Content only.

1. Replace the theme directory with the 1.31.0 build.
2. **Theme Options → Setup → Create anything missing** creates the five new rebuttals.
3. The three sharpened entries are edits to existing bodies, so the seeder will not apply them to a live site. Paste them from `inc/seed-data.php` if you want them: `captives-and-slavery`, `is-islam-a-cult`, `the-head-cover-and-modesty`.

## 1.29.0 → 1.30.0

Content only.

1. Replace the theme directory with the 1.30.0 build.
2. **Theme Options → Setup → Create anything missing** creates the three new entries. Nothing existing is touched.
3. The new rebuttal fills the Testimony Patterns topic further; the two new doubts appear under Identity.

## 1.28.0 → 1.29.0

Additive. No content, setting, or template changes.

1. Replace the theme directory with the 1.29.0 build.
2. The redirects depend on two things setup creates: the **Irtidad** page and the **Apostasy Law** topic term. If either is missing, its redirects are skipped and those URLs keep 404ing: run **Create anything missing** on the Setup tab to be sure.
3. Verify with any old URL, e.g. `/definition/` should land on `/irtidad/`.
4. If you later rename the Irtidad page slug, the map follows the descriptor rather than a stored URL, so nothing breaks. Renaming the `apostasy-law` term slug does break it; add a filter on `murtadd_legacy_redirect_map` if you do.

## 1.27.0 → 1.28.0

Additive. No content, setting, or template changes.

1. Replace the theme directory with the 1.28.0 build. Make sure `vendor/` and `docs/` are both uploaded: the Docs tab reads the markdown at runtime, and a build stripped of either shows an error notice explaining what is missing.
2. Open **Appearance → Theme Options → Docs**. No setup step, no option to enable.

## 1.26.x → 1.27.0

Seeder behaviour only. No content, template, or asset changes beyond 1.26.1.

1. Replace the theme directory with the 1.27.0 build.
2. On the live site the safe order is now genuinely order-independent, but the intended sequence is: delete the two placeholder letters (they are visible to readers at /letters/), then press **Create anything missing** on the Setup tab. The run creates the six new entries, adopts the 31 existing posts into the seeded-slug record, and does not resurrect the letters: before this build, it would have.
3. If you deleted seeded content in the past and it kept coming back, that is this bug; it will not recur. To deliberately re-create a seeded post after deletion, remove its slug from the `murtadd_seeded_slugs` option (WP-CLI: `wp option get murtadd_seeded_slugs`) and press the button again.
4. The expanded `is-islam-a-cult` body still requires the manual paste described in the 1.25.0 → 1.26.0 notes; the seeder never overwrites.

## 1.26.0 → 1.26.1

Content taxonomy only. If you never deployed 1.26.0, go straight to this build and follow the 1.25.0 → 1.26.0 steps below; they are unchanged.

1. If 1.26.0's seeder already ran, the four retopiced entries exist with the old terms. Re-file them by hand in the editor (Apostasy Law on the apostasy pair, Testimony Patterns on the echo-chamber pair); the seeder will not touch existing posts.
2. The live site's empty **Apostasy Law** and **Testimony Patterns** topic pages fill as soon as the entries carry the terms.

## 1.25.0 → 1.26.0

Content only. No template, asset, or setting changes.

1. Replace the theme directory with the 1.26.0 build.
2. Go to **Theme Options → Setup**. The starter-content row will report 6 entries missing; press **Create anything missing**. The six new posts (3 rebuttals, 3 doubts) are created and cross-linked. Nothing existing is touched.
3. The expanded `is-islam-a-cult` body does not auto-apply, because the seeder never overwrites an existing post. To adopt it, open the rebuttal in the editor and replace the body with the version in `inc/seed-data.php` (the new "cult-studies criteria" and closing sections). Skipping this step is safe; the 1.24.0 body remains valid.
4. The main RSS feed will carry the six new entries as new items once.

## 1.24.0 → 1.25.0

1. Replace the theme directory with the 1.25.0 build. Two new stylesheets ship: `assets/css/tokens.css` and `assets/css/logo.css` (with their `.min` pairs).
2. If any custom CSS depended on `main.css` defining `:root` tokens or the `@font-face` rules, they now live in `tokens.css`, which loads first and is a declared dependency of `main.css`. Nothing on the front end changes visually.
3. Set a Site Icon at **Settings → General** to have it appear in the Theme Options hero; without one, the theme's own mark is used.

## 1.24.0 → 1.24.1

Admin labels and ordering. No settings are lost: the tab keys are unchanged, so every stored option stays bound to its tab. Replace the theme directory.

Bookmarks to `?page=murtadd&tab=…` still work; only the labels and the order changed.

## 1.23.0 → 1.24.0

Admin styling only. No front-end, database, option, or URL changes. Replace the theme directory and open **Appearance → Theme Options**.

## 1.22.0 → 1.23.0

1. Replace the theme directory with the 1.23.0 build. Rewrite rules flush automatically (the card endpoint needs it).
2. Verify a card renders: `/murtadd-card/{id}.svg` for any published doubt.
3. Featured images are now available on the content types. Use them for documentary images only: a folio, a court document, a screenshot of a claim as it circulates. Where none is set, the generated card carries the doubt.
4. Run the tests: `phpunit` (config in `phpunit.xml.dist`).

## 1.21.1 → 1.22.0

1. Replace the theme directory with the 1.22.0 build.
2. Doubt and rebuttal singles now carry a rail. Set the verse and reference under **Appearance → Theme Options → Content display → Scripture box**, or clear the checkbox to hide it.
3. The rendering of the verse is yours to choose. The theme ships a short default and does not impose a translation.

## 1.21.0 → 1.21.1

1. Replace the theme directory with the 1.21.1 build.
2. **Appearance → Theme Options → Setup → Create anything missing** publishes the two placeholder letters.
3. They are lorem ipsum and are titled as placeholders. Replace or delete them before the site is announced.

## 1.20.0 → 1.21.0

Adds the Letters post type. No existing content, option, or URL is touched.

1. Replace the theme directory with the 1.21.0 build. Rewrite rules flush automatically, so `/letters/` works on the first request.
2. **Letters** appears in the admin menu. The date of original publication is required: it drives the dateline that appears on every surface.
3. Letters are deliberately absent from site search, the main feed, and the homepage triage grid. This is by design, not an oversight: see the changelog.

## 1.19.1 → 1.20.0

Content only. Replace the theme directory, then **Appearance → Theme Options → Setup → Create anything missing** to publish the five new entries. Everything already present is skipped, and nothing you have edited is touched.

## 1.19.0 → 1.19.1

`assets/css/` and one conditional enqueue. Replace the theme directory. New file: `assets/css/start-here.css` (and its `.min` pair).

## 1.18.0 → 1.19.0

1. Replace the theme directory with the 1.19.0 build.
2. Appearance → Theme Options → Setup → **Create anything missing** publishes the three new entries ("The fear itself", "The broken ummah", "The state of the Muslims"). Everything already present is skipped.
3. Search behaviour changes: site search now matches doubt statements, responses, claims, and fatwa summaries. Expect more results, correctly.
4. The main RSS feed now carries doubts, rebuttals, and fatwa entries alongside posts. Subscribers will see the starter content appear as new items once.
5. If any SEO plugin is later installed that emits its own description/OG tags, disable `inc/meta-tags.php`'s output first: two sets of tags is worse than either alone.

## 1.17.0 → 1.18.0

A public URL change, in the right direction. No content or term data is touched.

1. Replace the theme directory with the 1.18.0 build. Rewrite rules flush automatically on the first request.
2. Verify: `/doubts/intellectual/` loads the term archive; `/doubts/kind/intellectual/` 301s to it; `/doubt-category/intellectual/` 301s to it in one hop.
3. Update the sitemap submission in Search Console. The 301s protect existing equity, but the sooner crawlers see the clean URLs as canonical, the better.
4. Doubt posts can no longer take the slugs `intellectual`, `scriptural`, `emotional`, or `identity`; WordPress appends `-2` automatically.

## 1.16.1 → 1.17.0

Documentation only. No code, template, database, or option changes.

1. **Delete the old theme directory before uploading**, or the four root-level Markdown files (`README.md`, `CHANGELOG.md`, `UPGRADING.md`, `SSOT.md`) linger beside their replacements in `docs/`.
2. Documentation now lives entirely in `docs/`, in lowercase. `readme.txt` and `license.txt` remain at the theme root.

## 1.16.0 → 1.16.1

1. Replace the theme directory with the 1.16.1 build.
2. `murtadd_the_logo()` takes a second argument: `murtadd_the_logo( 'on-light', false )` renders the mark as a `span` rather than a link. Existing calls without it keep the linked behaviour.

## 1.15.2 → 1.16.0

`assets/css/main.css` and its minified pair only. No template, database, or option changes. Replace the theme directory.

## 1.15.1 → 1.15.2

`assets/css/main.css` and its minified pair only. Replace the theme directory; asset version strings bumped, so caches invalidate automatically.

## 1.15.0 → 1.15.1

**Install this immediately if 1.15.0 is on the server.** 1.15.0 declares a function twice and takes the whole site down with a fatal error.

1. Replace the theme directory with the 1.15.1 build. If the admin is unreachable, replace the folder over SFTP or the host's file manager; no database access is needed.
2. No data was touched by the fault. Nothing needs repairing.

## 1.14.0 → 1.15.0

Adds content seeding. No importer plugin is needed any more.

1. Replace the theme directory with the 1.15.0 build.
2. Go to **Appearance → Theme Options → Setup** and press **Create anything missing**. This publishes the 8 doubts and 13 rebuttals along with anything else absent. (Upgrading in place does not fire the activation hook, so the button is the route on an existing site.)
3. If you already imported `murtadd-content.xml`, the seeder skips every post it finds and adds only the one rebuttal that was missing from that file.
4. Nothing you have edited is overwritten. A post at a given slug is skipped whatever state it is in.

## 1.13.0 → 1.14.0

Asset paths change. No database or option changes.

1. **Delete the old theme directory before uploading.** Do not merge, or the old root-level `css/`, `js/`, `fonts/`, `icons/`, and `rtl.css` linger as orphans.
2. Custom code referencing `/css/`, `/js/`, `/fonts/`, or `/icons/` must now use `/assets/css/`, `/assets/js/`, `/assets/fonts/`, `/assets/icons/`.
3. RTL overrides moved from the root `rtl.css` to `assets/css/main-rtl.css` and are now actually loaded. If the site runs an RTL locale, expect the layout to flip for the first time.

## 1.12.0 → 1.13.0

Files move. No content or setting is lost, but the paths change.

1. **Delete the old theme directory before uploading the new one.** Do not merge. Uploading over the top leaves the old `assets/icons/`, the flat `template-parts/*.php`, and the root `page-start-here.php` behind as orphans, and WordPress will happily keep serving some of them.
2. Load any admin page once. The Start Here page's template path migrates itself from `page-start-here.php` to `templates/page-start-here.php`.
3. If custom code calls `get_template_part()` on a part, the paths are now `template-parts/cards/card-*`, `template-parts/rows/row-*`, `template-parts/notices/notice-*`.
4. If custom code references `/assets/icons/`, it is now `/icons/`.

## 1.11.1 → 1.12.0

No database or option changes. No URL changes.

1. Replace the theme directory with the 1.12.0 build.
2. **Editor appearance will change.** `theme.json` now supplies the palette and type scale, so the block editor renders posts and pages the way the front end does. Any custom colour previously picked from the WordPress default palette will no longer be offered; the theme's own palette replaces it.
3. Minified assets are served by default. To debug CSS or JS, set `define( 'SCRIPT_DEBUG', true );` in `wp-config.php` and the unminified sources load instead.
4. **If editing CSS or JS, edit the source and regenerate the `.min` file.** A source edit alone has no effect on a live site, because the minified file is what gets served.

## 1.11.0 → 1.11.1

`css/main.css` only. Replace the theme directory; asset version strings bumped, so caches invalidate automatically.

## 1.10.0 → 1.11.0

Adds the relation resolver needed by the content import. No database or option changes.

1. Replace the theme directory with the 1.11.0 build.
2. Import `murtadd-content.xml` via Tools → Import → WordPress.
3. Load any admin page once. The doubt-to-rebuttal links resolve themselves, and the temporary meta keys are removed.

## 1.9.1 → 1.10.0

Templates and CSS only. No database, option, or URL changes.

1. Replace the theme directory with the 1.10.0 build.
2. The sidebar no longer carries About / FAQ / Contact / Privacy. Those links are in the footer: a column on the front page, a row in the slim bar everywhere else. The `footer_site` menu location is unchanged: assign a menu there and both placements pick it up.
3. If custom CSS targeted `.murtadd-sidebar-secondary`, it is retired. `.murtadd-secondary-list` still exists but is now styled for the light ground.

## 1.9.0 → 1.9.1

1. Replace the theme directory with the 1.9.1 build.
2. Go to **Appearance → Theme Options → Setup** and press **Create anything missing**. This creates the pages, the footer menu, and the Reading settings that the templates depend on: including `start-here`, without which the sidebar's "Start here" button cannot render.
3. The button never overwrites: existing pages, an assigned menu, and Reading options you have already chosen are left untouched.
4. Replace the placeholder copy on the new pages.

## 1.8.0 → 1.9.0

Adds activation scaffolding. Safe on a configured site.

1. Replace the theme directory with the 1.9.0 build.
2. Upgrading in place does **not** trigger the routine: it runs on `after_switch_theme`, not on file replacement. To scaffold an existing site, switch to another theme and back, or create the pages by hand.
3. If you do re-activate: nothing you have already set is overwritten. Existing pages are skipped, an assigned footer menu is left alone, and a front page or posts page you have already chosen is not reassigned.
4. Any page created carries placeholder text and is public immediately. Replace the copy.

## 1.7.2 → 1.8.0

No database, option, or URL changes.

1. Replace the theme directory with the 1.8.0 build.
2. `.murtadd-logo-small` is retired. If any custom CSS targeted it, retarget to `.murtadd-footer-about .murtadd-logo`.
3. To place the wordmark anywhere else, call `murtadd_the_logo( 'on-dark' )` or `murtadd_the_logo( 'on-light' )` rather than writing the markup again.
4. The footer "Site" column now hides itself when empty. To show it, assign a menu to "Footer — Site column" or create the about / faq / contact / privacy pages.

## 1.7.1 → 1.7.2

`css/main.css` only. No database, option, URL, or template changes. Replace the theme directory; asset version strings bumped, so caches invalidate automatically.

## 1.7.0 → 1.7.1

Layout fixes. No database changes; no option changes; no URL changes.

1. Replace the theme directory with the 1.7.1 build.
2. `css/main.css` and two fatwa templates changed. Asset version strings bumped, so caches invalidate automatically.
3. If you add a new top-level block to any template, it now inherits the view's column width automatically: do not add a per-element `max-width`. To change a view's width, set `--murtadd-measure` on `.murtadd-main` for that body class.

## 1.6.0 → 1.7.0

A public URL change. No database migration; no term or content data is altered.

1. Replace the theme directory with the 1.7.0 build.
2. Rewrite rules flush automatically on the first request after the update.
3. Verify: `/doubts/kind/emotional/` should load, and `/doubt-category/emotional/` should 301 to it.
4. Update any external links or sitemap submissions still pointing at `/doubt-category/`. The redirect covers them, but a 301 is a courtesy, not a permanent plan.
5. Do not create a doubt post with the slug `kind`: it is now reserved by the taxonomy path.
6. New option written: `murtadd_rewrite_version`. Add it to the manual-removal list in readme.txt if the theme is ever retired.

## 1.5.0 → 1.6.0

Assets only. No database changes; no option changes.

1. Replace the theme directory with the 1.6.0 build.
2. The fonts are now bundled: no manual upload step. Expect a visible change: the site finally renders in Source Serif 4 and Public Sans rather than the Georgia / system-ui fallback.
3. Set the real favicon at **Settings → General → Site Icon**. That is the correct route: an icon set there also drives the admin bar, the login screen, and the mobile apps. `icons/site-icon-512.png` is ready to upload. Until you do, the theme's fallback mark is served automatically.
4. Asset version strings bumped to 1.6.0.

## 1.4.0 → 1.5.0

Comments support. No database changes; no option changes.

1. Replace the theme directory with the 1.5.0 build.
2. New files: `comments.php`, `css/comments.css`.
3. Settings → Discussion governs everything: enable "Comment must be manually approved" (recommended), set threading depth, and decide on the cookies-consent checkbox. The theme styles whatever core emits.
4. Comments are off for the three custom post types by design. To enable them on rebuttals, add `'comments'` to the `supports` array in `inc/cpt-rebuttal.php`; the same template handles it with no further work.
5. Asset version strings bumped to 1.5.0: caches invalidate automatically.

## 1.3.1 → 1.4.0

New templates only. No database changes, no option changes, no renamed functions.

1. Replace the theme directory with the 1.4.0 build.
2. Six new files: `search.php`, `searchform.php`, `404.php`, `archive.php`, `taxonomy-murtadd_school.php`, `template-parts/row-list-entry.php`.
3. Any custom code that duplicated the post-type label map can now call `murtadd_type_label( $post_type )`.
4. Asset version strings bumped to 1.4.0: caches invalidate automatically.

## 1.3.0 → 1.3.1

Layout fixes only, all in `css/main.css` plus one new template tag. No database or option changes.

1. Replace the theme directory with the 1.3.1 build.
2. `murtadd_doubt_categories_ordered()` is new in `inc/template-tags.php`; `front-page.php` and `taxonomy-murtadd_doubt_category.php` now call it instead of raw `get_terms()`.
3. Asset version strings bumped to 1.3.1: caches invalidate automatically.

## 1.2.0 → 1.3.0

No database changes. No option keys renamed. No template signature changes.

1. Replace the theme directory with the 1.3.0 build.
2. `uninstall.php` no longer exists: nothing to do; it never ran.
3. If any custom code called `murtadd_secondary_fallback()`, it still works: the function now loads from `inc/template-tags.php` on every request instead of only after `sidebar.php` was included.
4. Add the two woff2 files to the new `/fonts/` directory if not already present on the server (see `fonts/docs/readme.md`).
5. Hard-refresh: asset version strings bumped from 1.2.0 to 1.3.0, so caches invalidate automatically.

## Roadmap

Everything below is a plan, open to change. Each item says why it is here. An item leaves this list when it ships, and goes into `changelog.md`.

### Next

- Banner photographs for five topics: `moral-scriptural`, `head-cover`, `war-and-violence`, `apostasy-law` and `testimony-patterns`. They show the default banner (1.65.0) until each gets an image under the rules in `docs/ssot.md`, Imagery, and a `banner-<slug>` line in `inc/data/media.json`. Wikimedia Commons refused the downloads on 2026-12-11. Asked for by the owner on 2026-12-10.
- Give guides the Journal post's parts: the contents, "In short" and the next step. Guides share `single.php` with Journal posts, run past 1,500 words and have no contents list; their sources are already in the text, so the panel would repeat them.
- Keep the `.htaccess` blocks on a network. `murtadd_sec_remove_htaccess()` takes them out on any theme switch, while another site may still run Murtadd; the error pages already stay.
- Refuse `wp-admin/includes/*.php` by address as well. "Murtadd: deny direct core files" leaves it out, and the error log shows bots calling `wp-admin/includes/admin.php` directly on 2 November. (`wp-config.php` at the top of the site or of WordPress's folder is already refused by the root-PHP block, which allows only WordPress's entry points.)
- Refuse the core files on a server without mod_rewrite. Both Murtadd blocks sit inside `<IfModule mod_rewrite.c>`; an Apache 2.4 `<If>` would cover that case.

### Later

- Test on WordPress 7.1 and raise "Tested up to" in `readme.txt`, which still reads 6.8. WordPress 7.0 and 7.1 have come out since 6.8.
- A lock for the installer. The error log shows 3,907 fatal errors on 4 November, between 16:01 and 19:41, while `wp-includes/version.php` was missing during a core upload. The theme cannot run then; a lock rule for `wp-admin/install.php` and `setup-config.php` would close the worst case.

### Ideas

- Build `site.webmanifest` from the Colours setting, so an installed web app takes the chosen accent. Today the file holds the default #0f6e56 (CodeAnt review of 1.55.10).
- A digest of the PHP error log on the dashboard, so a run of fatal errors like the one above is seen the same day.
- Check that the Rank Math warning about the author's `url` (4 times between 25 and 27 October) has not come back since 1.47.0 gave the author a url.

