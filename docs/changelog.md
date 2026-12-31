# Murtadd changelog

## 1.70.3 (2026-12-31)

### Fixed
- Abstract-box lists, centred blocks and side rails are left out of justification and hyphenation.

## 1.70.2 (2026-12-31)

### Changed
- Running text is justified, with hyphenation. Side rails and centred blocks stay as they were.

## 1.70.1 (2026-12-25)

### Fixed
- Fixes to pullquotes: the automatic picker passes over more reported claims and nested lists, the card keeps clear of the paragraph it quotes, and a WordPress Pullquote block now shows both quote marks. Journal posts no longer add their own quote border inside the card. Card styles follow the text direction.

## 1.70.0 (2026-12-24)

No setting renamed, no written content changed.

### Added
- Every Journal post, guide and rebuttal shows a pullquote: a sentence taken word for word from the piece, in a card with a thin frame and two large quote marks. The 78 shipped pieces have hand-chosen sentences in `inc/data/pullquotes.json`. A piece without one, or whose sentence was edited away, gets a plain statement from its own paragraphs; questions, quotations and reported objections are passed over. New files `inc/pullquote.php` and `assets/css/pullquote.css`.
- A WordPress Pullquote block takes the same design, and a piece that has one gets no second quote.
- Theme Options, Reading, Pullquotes: `pullquote_on` (on by default) and `pullquote_colour`, in the `murtadd_reading` option.

## 1.69.1 (2026-12-24)

One guide links to the full reply on islamicdilemma.info. No setting renamed, no feature changed.

### Changed
- `islamic-dilemma` in `inc/data/seed/guides.json` gains two sentences, each linking to `https://islamicdilemma.info/muslim-response/`. One follows the Compelling Evidence and Best of Islam links in the paragraph on what the Islamic dilemma gets right. The other closes the section on *muhaymin* and links to that page's section on 5:48 (`#muhaymin`). No box of outside links is added, as `tests/GuidesTest.php` requires.
- `inc/data/seed/guide-wording.json` is at version 3 with two pairs, each at version 3, that carry the sentences to guides seeded earlier. A guide whose stored text still matches the shipped text takes them; a guide you edited is left alone.
- `inc/data/seed/checksums.json` rewritten by `bin/seed-checksums.php`.

## 1.69.0 (2026-12-24)

Fixes from a search audit of the live site. No setting renamed, no written content changed.

### Fixed
- The home page's description was the editor's note in the seeded Home page, and its title was the site name alone when the tagline is empty. Placeholder notes are now replaced or dropped in Rank Math's description, and the title falls back to "Doubts About Islam, Answered".
- Rank Math's sitemap left out the guides. The post type is switched on once; a later change in Rank Math is kept.
- A site still using the seeded Blog page as its posts page is moved to the Journal once, and the Blog page is drafted. A Blog page with its own text is left alone.

### Changed
- The unedited WordPress sample page is moved to draft once.

### Added
- `inc/search-setup.php`, `tests/SearchSetupTest.php`.

## 1.68.0 (2026-12-18)

The Journal posts get key points and sources. No setting renamed, no body text changed.

### Added
- `points` (a list of strings) and `sources` (a list of `citation_text` and `url`) on the entries in `inc/data/seed/journal.json`, both optional. `inc/seed-journal.php` writes them to `_murtadd_takeaways` and `_murtadd_sources` when it creates a post. All eight posts now have four points and a source list: every hadith and verse the text numbers, plus the books named in the text.
- `tests/JournalTest.php`: each post has three to five points, no em dash or contraction in a point, and every `al-Bukhari`, `Muslim` or `Abu Dawud` number in the body is also in the sources.

### Changed
- The content sync (`inc/content-sync.php`) now carries a Journal post's points and sources with its text, so Upkeep can bring them to a site that already has the posts. A post with no recorded fingerprint for the new fields shows as "newer version available".
- The links are sunnah.com for hadith and quran.com for verses. They were not opened by the theme author this release, because sunnah.com refuses automated requests; the numbers follow the posts' own note that they use sunnah.com numbering.

## 1.67.1 (2026-12-18)

Two topics get a banner photograph of their own. No setting renamed, no content changed.

### Added
- `banner-theodicy` (the Milky Way over the Paranal Observatory, ESO/H.H. Heyer, CC BY 4.0) and `banner-women-in-islam` (carved arches in the Court of the Lions, Alhambra, Jebulon, CC0), each in 800 and 1600 as AVIF and WebP, registered in `inc/data/media.json`. Topics `theodicy` and `women-in-islam` stop showing the default banner.

## 1.67.0 (2026-12-17)

Three reading features join the theme, on by default. No setting renamed, no content changed.

### Added
- `inc/reading.php`, `inc/abstract-box.php`, `inc/citation.php`, `inc/endmark.php`: the abstract box (`[abstract]`, eight styles, structured data), the citation box (`[cite]`, 20 styles from `inc/data/citation-formats.json`, a copy button and six exports) and the end mark. Each began as a plugin of the owner's (Abstract Box 2.2.9, CitePress 3.0.1, Endmark 4.4.0) and steps aside while that plugin is active.
- A Reading tab in Theme Options with one option, `murtadd_reading`: switches, a style, a font and a radius for the abstract box, five colours that follow the theme when empty, the citation styles and exports offered, and the end mark's symbol, colour, minimum length and phone setting.
- `assets/css/abstract-box.css`, `citation.css`, `endmark.css` and `assets/js/citation.js`, each with a `.min` twin. They load only on a page that uses them.
- `tests/ReadingTest.php`, and `tests/bootstrap.php` stubs for the new helpers.

### Changed
- `single-murtadd_doubt.php`, `single-murtadd_rebuttal.php` and `single.php` print the citation box before the entry footer (after the sources on a post).

### Not carried over
- CitePress's analytics and consent table, its inline and bibliography shortcodes and its extra meta tags; Abstract Box's block-editor block.

## 1.66.0 (2026-12-17)

Every 301 goes through Rank Math. No setting renamed, no content changed.

### Changed
- `inc/redirects.php` (new) holds the one place a permanent redirect is sent, `murtadd_permanent_redirect( $url, $from )`. It sends the 301 only while Rank Math is active with its Redirections module on, and first adds the pair to Rank Math's own list so Rank Math serves it from then on. With Rank Math off it returns false and the request carries on: a 404 stays a 404, a page stays a page. Owner's rule of 2026-12-17.
- The legacy map (`inc/legacy-redirects.php`), renamed slugs (`inc/slug-renames.php`), superseded items, trashed or not (`inc/content-sync.php`) and the retired `/doubt-category/` and `/doubts/kind/` addresses (`inc/taxonomy-doubt-category.php`) use it. The temporary 302 for a rename still pending is not a permanent redirect and is unchanged.
- Author archives and `?author=` still go to the home page through the gate. With Rank Math off an author archive answers 404, so it still names no one.
- `/?s=term` is no longer redirected to `/search/term/`. One redirect per search term does not belong in Rank Math's list; the search form and the theme's links use the readable address.

### Added
- `tests/RedirectsTest.php`: nothing is sent without Rank Math, no module outside `inc/redirects.php` calls a redirect with 301, and the gate holds the only 301.

### Removed
- `murtadd_redirect_search()` and five of its tests in `tests/SearchPermalinksTest.php`.

## 1.65.0 (2026-12-11)

Entries get a banner photograph. No setting renamed, no content changed.

### Added
- `murtadd_banner_key()` and `murtadd_the_banner()` in `inc/media.php`. A banner is a 4:1 decorative `<picture>` with a credit line under it, printed above the header of doubts (`single-murtadd_doubt.php`), rebuttals (`single-murtadd_rebuttal.php`) and Journal posts and guides (`single.php`). The key is `banner-` plus the slug of the doubt category, then of the topic; with no match it is `banner-default`. It prints nothing when the Photographs switch is off.
- Seven registry entries in `inc/data/media.json`, each in two sizes (800 and 1600) as AVIF and WebP: `banner-intellectual`, `banner-scriptural`, `banner-emotional`, `banner-identity`, `banner-default`, `banner-reason-and-faith` (the Long Room) and `banner-hadith-authenticity` (the manuscript). They re-crop the five home page photographs and carry the same credits. The topic `identity` shares `banner-identity`.
- `.murtadd-banner` rules in `assets/css/photos.css` and `photos.min.css`.
- Five tests in `tests/MediaTest.php`: the key follows category then topic, the default fallback, the markup and credit, the off switch, and the 4:1 shape.

### Changed
- The Photographs switch now covers the banners as well as the home page.
- Banner `sizes` is `(max-width: 760px) 100vw, 780px`, the entry column's width, so a phone or desktop column takes the 800 file. The entry header loses its top padding when a banner precedes it.
- `docs/ssot.md`: owner decision of 2026-12-11 to keep the rain-on-glass photograph on the Emotional card.

## 1.64.0 (2026-12-10)

The home page gets photographs, and the small uppercase labels get their own face. No setting renamed, no content changed.

### Added
- Photographs: `inc/media.php`, `inc/data/media.json` and `assets/images/photos/`. A wide image under the opening line (`home-hero`) and one on each category card (`category-<slug>`). Each is an AVIF file with a WebP twin in two sizes, printed as a `<picture>`, and credited in a closed list above the footer. The five images are from Wikimedia Commons: Home page: Diego Delso, CC BY-SA 4.0; Intellectual: Diliff, CC BY-SA 4.0; Scriptural: Unknown scribe; held by the University of Birmingham, Public domain; Emotional: Osman Rana, CC0; Identity: Basssant Meligy, CC BY-SA 4.0.
- Theme Options, Content: a "Photographs" switch (`show_photos`, on by default). Off, no image prints and `photos.css` does not load.
- `assets/css/photos.css` and `photos.min.css`.
- Bebas Neue, two WOFF2 subsets and its OFL text in `assets/fonts/`, declared in `tokens.css` with `size-adjust: 128%`, and `--murtadd-font-label`. `assets/css/labels.css` applies it, loaded after the section stylesheets, to the small uppercase labels: kickers, chips, footer headings, the rail and claim labels, datelines and the comment form labels. Headings, text, buttons, links and Arabic keep their faces.
- `tests/MediaTest.php`: registry fields, both formats present for every size, the `<picture>` markup, the off switch, credits, and a scan that fails on any raster in `assets/` that is not AVIF or WebP (the platform icons and `screenshot.png` excepted). `tests/bootstrap.php` loads `inc/media.php` and stubs three more WordPress helpers.

### Changed
- `docs/ssot.md`, Imagery: the rule that allowed documentary images only is replaced by the owner decision of 2026-12-10, with the limits that stay binding.

## 1.63.3 (2026-12-10)

Two blocks are centred like the rest. No feature removed, no setting renamed.

### Fixed
- `.murtadd-quiz-card` ("Not sure where to start?") and `.murtadd-struggling` (the support notice) set `margin: 24px 0`, which cancelled the auto side margins that `.murtadd-main > *` gives every block. On a wide screen they sat at the left edge while the category cards beside them were centred. They now use `margin: 24px auto` and `24px auto 56px`. `assets/css/main.css` and `main.min.css` are both updated.

## 1.63.2 (2026-12-10)

One sentence in one doubt is corrected. No feature removed, no setting renamed.

### Fixed
- `polygamy-is-a-mans-right-and-it-hurt-us` (`inc/data/seed/doubts.json`) said that "some schools, the Hanbali among them" give effect to a marriage-contract clause that rules out a second wife. The sources name the Hanbali school alone. The doubt now says that the Hanbali school gives effect to the clause and lets the wife annul the marriage if he breaks it, and that the Hanafis and Malikis do not treat the clause itself as binding.
- Checked on shamela.ws: Ibn Qasim, *Hashiyat al-Rawd al-Murbi'*, vol. 6, p. 314 (the Zad al-Mustaqni' text: the clause is valid, and she may annul if he breaks it); al-Uthaymin's commentary on Zad, p. 465; al-Shashi, *Hilyat al-'Ulama'*, vol. 6, p. 449 (Ahmad holds the conditions valid, Abu Hanifa and Malik hold them void, and the marriage stands). The hadith is al-Bukhari 2721, read earlier.
- `inc/data/seed/checksums.json` rewritten by `bin/seed-checksums.php`.

### Changed
- Documentation brought up to date for the PHP 8.4 minimum: the Installation section of `readme.txt`, the CI line in `docs/readme.md` and a "PHP minimum" fact in `docs/ssot.md`.

### Notes for owners
- The content sync updates the doubt on the next admin page load, unless you edited it. No Setup step is needed.

## 1.63.1 (2026-12-10)

One guide loses its box of outside links. No feature removed, no setting renamed.

### Changed
- `islamic-dilemma` in `inc/data/seed/guides.json` no longer ends with the "Further reading on the Islamic dilemma" box, which listed six outside sites and so presented them as one set. The guide text and its sources are unchanged.
- `inc/data/seed/guide-wording.json` is at version 2 with one pair that carries the removal to guides seeded earlier. A guide whose stored text still matches the old shipped text takes the new text, through `wp_update_post()` with a revision. A guide you edited is left alone.
- `murtadd_update_guide_wording()` (`inc/seed-guides.php`) now tries the match at each version that introduced a pair. A pair may carry its introducing version as a third element, and 1 is assumed when it is absent. A guide that already took the version 1 pairs and still shows the box is therefore updated, where reversing every pair would have hidden it from the match. Pinned in `tests/GuidesTest.php`. Reported by CodeAnt on #61.
- `tests/GuidesTest.php` asserts the box is absent, in place of asserting its six links.
- `inc/data/seed/checksums.json` rewritten by `bin/seed-checksums.php`.
- The outbound cards on the front page and the per-rebuttal links are unchanged.

## 1.63.0 (2026-12-10)

The minimum PHP version is now 8.4. No feature removed, no setting renamed, no content changed.

### Changed
- `Requires PHP` in `style.css` and `readme.txt` reads 8.4. WordPress refuses to install or update the theme on an older PHP, and shows the reason on the Themes screen.
- `composer.json` requires `php >=8.4` and PHPUnit `^11.5 || ^12`, the lines that support it.
- The Checks workflow runs the syntax check and the PHPUnit suite on PHP 8.4 and 8.5, in place of 8.1 and 8.3.
- The code needed no change to run on 8.4: a scan found no implicitly nullable parameter types, the pattern 8.4 deprecates, and no version checks that guarded an older PHP.

### Notes for owners
- Check the PHP version your host runs before you update (Tools, Site Health, Info, Server). Ask the host to switch the site to 8.4 first.

## 1.62.0 (2026-12-08)

Nine new doubts. No feature removed, no setting renamed, no rebuttal changed.

### Added
- Nine doubts in `inc/data/seed/doubts.json`, bringing the total to 62. Each is written from questions people describe on leaving, with every identifying detail removed, and each links to a rebuttal that already exists.
  - `why-does-god-need-to-be-worshipped` (intellectual), linked to `is-islamic-faith-irrational`. It answers from 51:56 to 51:58, 35:15 and 29:6, from the report that God gains nothing from worship (Muslim 2577), and from the report on the opening chapter as a conversation (Muslim 395).
  - `told-my-father-suffers-in-his-grave-because-of-me` (emotional), linked to `honour-culture-and-the-sources`. It sets 6:164, 35:18 and 53:38 beside the reports on weeping for the dead and A'isha's answer (al-Bukhari 1286 to 1288).
  - `hudud-and-the-reasons-i-was-given` (scriptural), linked to `apostasy-and-the-classical-law`. It gives the reasons the Qur'an itself states (5:38, 2:179) and the limits on proof and equal application (24:4, al-Bukhari 6824 and 3475).
  - `am-i-a-murtadd-if-i-reject-hadith` (identity), linked to `the-slide-from-hadith-to-nothing`. It sets out the caution in the texts against calling a Muslim a disbeliever (al-Bukhari 6104, 4:94) and states the disagreement over hadith fairly.
  - `polygamy-is-a-mans-right-and-it-hurt-us` (scriptural), linked to `polygamy-and-the-condition`. It reads 4:3 with 4:129 and gives the reports on the Prophet's own response and on a wife's conditions (al-Bukhari 3729 and 2721).
  - `told-i-am-leading-others-astray` (identity), linked to `the-fragility-argument`. It answers from 2:256, 18:29, 10:99 and 88:21 to 88:22.
  - `pilgrimage-looked-like-religion-for-sale` (intellectual), linked to `the-state-of-muslims-argument`. It grants what the reader saw, then sets out what the Qur'an says about trade during the rite and about those who profit from religion (2:197, 2:198, 3:97, 9:34, 22:28, al-Bukhari 1521).
  - `told-abuse-happens-because-of-how-women-dress` (emotional), linked to `modesty-and-the-visual-argument`. It puts the first duty on the man (24:30, 24:31), cites the report in which the Prophet turned a man's gaze away (al-Bukhari 1513), and says plainly that abuse is the abuser's act. It carries no detail from any one person's account.
  - `told-not-to-ask-about-aisha` (scriptural), linked to `the-age-of-aisha`. It states the report (al-Bukhari 5158), the weakness of its chain and the competing chronology, and the sources on consent (al-Bukhari 5136 and 5137, 4:6).
- Every hadith number in the nine answers was read on shamela.ws, and the Qur'an wording was checked against a printed translation.
- `inc/data/seed/checksums.json` rewritten by `bin/seed-checksums.php`. The counts in the readme now read 62 doubts and 58 rebuttals.

### Notes for owners
- An existing site does not gain the nine doubts by itself. The content sync only updates posts the theme already created, so choose Appearance, Theme Options, Setup, Create anything missing after the update. It adds only what is absent and never changes a post you edited.
- The four new Emotional and Identity doubts (two in each category) get no contextual links, as for every doubt in those categories.

## 1.61.1 (2026-12-06)

A rebuttal keeps the doubt it already points to. No feature removed, no setting renamed, no seed text changed.

### Fixed
- Several doubts can share one rebuttal, but a rebuttal holds a single link back to a doubt, which feeds its "The short answer" card. The seeder used to overwrite that link each time it created a doubt, so the last doubt created took the card from the earlier ones. It now writes the link only when the rebuttal has never had one, so the first doubt keeps it. A doubt you pick yourself in the rebuttal editor, including "None", is never overwritten.
- The fix applies to doubts created from now on. A site that already created the five doubts under 1.61.0 keeps any link the seeder overwrote, because Setup skips doubts that exist. `docs/upgrading.md` says how to restore a card.
- The two new doubts that reuse an existing rebuttal, `threatened-for-asking-questions-online` and `harassed-on-pilgrimage`, no longer displace the doubts that were there first.
- `tests/SeedTest.php` has a test for the shared rebuttal case.

## 1.61.0 (2026-12-05)

Five new doubts. No feature removed, no setting renamed, no rebuttal changed.

### Added
- Five doubts in `inc/data/seed/doubts.json`, bringing the total to 53. Each is written from questions and experiences people describe on leaving, with every identifying detail removed, and each links to a rebuttal that already exists.
  - `dogs-are-unclean-and-i-was-scolded` (scriptural), linked to `is-it-illegal-to-sell-dogs`. It sets out that the schools differ on a dog's ritual purity, with the Maliki view that the washing is an act of worship and the texts of mercy toward dogs.
  - `why-was-i-taught-rules-for-a-slave` (scriptural), linked to `captives-and-slavery`. It explains that the manuals record the law of their day and that the sources close the doors to slavery one by one.
  - `harassed-on-pilgrimage` (emotional), linked to `religion-as-licence-for-abuse`. It is written care-first and blames the individuals who did it, never a people.
  - `threatened-for-asking-questions-online` (emotional), linked to `what-leaving-actually-costs`. It treats a threat as a crime and a sin and gives the reader practical steps.
  - `shamed-for-not-covering` (identity), linked to `modesty-and-the-morality-police`. It separates the command from the practice of shaming.
- Every hadith reference in the five answers was checked against the printed text on shamela.ws before it was added: al-Bukhari 10, 172, 173, 2517 and 4907, and Muslim 40, 279, 2244 and 2584. The positions of the schools on a dog's purity were checked against the same source.
- `inc/data/seed/checksums.json` rewritten by `bin/seed-checksums.php`. The counts in the readme now read 53 doubts and 58 rebuttals.

### Notes for owners
- An existing site does not gain the five doubts by itself. The content sync only updates posts the theme already created, so choose Appearance, Theme Options, Setup, Create anything missing after the update. It adds only what is absent and never changes a doubt you edited.
- The two new Emotional doubts and the new Identity doubt get no contextual links, as for every doubt in those categories.

## 1.60.4 (2026-12-05)

Documentation only. No theme code, seed text or setting changed, no feature removed and no public identifier renamed. The version number still changes, so, as with every release, the first admin page load after the files are replaced runs the normal upgrade steps.

### Changed
- `docs/readme.md` has a new section, "The content sync and what it stores", listing the options, transient and post meta keys the sync keeps, and the guards around a write.
- The entry for 1.60.3 left out parts of what that release shipped after review. They are recorded here:
  - `murtadd_sync_write()` takes an atomic lock (the option `murtadd_sync_lock`) for each write, on every path. A write that cannot get the lock counts as failed and is tried again. A lock older than two minutes is cleared.
  - An automatic update reads the post again under the lock and goes ahead only when the item is still untouched. The owner's own choice on Upkeep to take the bundled text skips that check.
  - The rollback restores only the fields the write changed, and only while each still holds what the write stored.
  - A run is not recorded when a write holds the lock or when the write counter (the option `murtadd_sync_writes`) moved by more than the run's own writes. A write that rolls back clears `murtadd_sync_fp`.
  - When the owner takes the bundled text and the write fails, the log says so and the item stays on Upkeep.

## 1.60.3 (2026-12-05)

The content sync puts an item back when saving it fails half way. No feature removed, no setting renamed.

### Fixed
- `murtadd_sync_write()` saves the post fields first and the meta after. When a meta field did not take, the fields were already new, the stored text no longer matched the fingerprint on record, and the next plan read the item as edited and listed it on Upkeep instead of retrying it (1.60.1 documented this as a limit). The function now takes a snapshot of the post fields and the meta before writing, and a failed read-back restores both. The item then matches its record, reads as untouched, and a later admin page load, at least 15 minutes after the failure, writes it again. `murtadd_sync_write()` now takes an atomic lock (`murtadd_sync_lock`) for each write on every path, and the rollback skips any field an editor changed in the meantime (CodeAnt, #55).
- If the restore itself fails, the item stays as before: listed on Upkeep, never overwritten.

## 1.60.2 (2026-11-26)

Documentation only. No theme code, seed text or setting changed, no feature removed and no public identifier renamed. The version number still changes, so, as with every release, the first admin page load after the files are replaced runs the normal upgrade steps.

### Changed
- `docs/ssot.md` records that `murtadd_sync_write()` reads each meta field back and fails the item when it did not take (added in 1.60.1, not described there). It also says what follows a failure after the post fields were saved: the item is listed under Upkeep for the owner to take the bundled text, not rewritten by the retry. The counts in the readme and the docs were checked against the seed files again (48 doubts, 58 rebuttals, 12 guides, 8 Journal posts) and match.

## 1.60.1 (2026-11-23)

The content sync retries what failed. No feature removed, no setting renamed.

### Fixed
- `murtadd_sync_maybe_run()` recorded the sync fingerprint (`murtadd_sync_fp`) even when an item failed to update or move to the Trash, so later admin loads skipped it and the item kept its old text. `murtadd_sync_apply()` now counts failures (`failed` in its result), the fingerprint is recorded only when there are none, and after a failure the next attempt waits 15 minutes (transient `murtadd_sync_retry`). Reported by CodeAnt on #51. `murtadd_sync_write()` also reads each meta field back after writing it and reports failure when it did not take, so a rebuttal or doubt whose fields stayed stale is not recorded as done (CodeAnt, #52).

## 1.60.0 (2026-11-23)

One new rebuttal. No feature removed and no public identifier renamed.

- `iblis-and-the-command-to-prostrate`, under Theodicy and Reason and faith: the claim that Iblis, a jinn, was condemned for an order given to the angels. It answers from 7:12 and 38:75, where God addresses the command to Iblis, from Ibn Kathir on 2:34 and 18:50 and al-Qurtubi on 2:34 (the Arabic matched in the Shamela texts), and from Sahih Muslim 2996 (graded on dorar.net). It has no counterpart slug on the companion site yet.
- `inc/data/seed/checksums.json` rewritten by `bin/seed-checksums.php`. The readme counts now read 48 doubts and 58 rebuttals, and `docs/readme.md`, which still said 38 and 47, matches them.

## 1.59.3 (2026-11-19)

Documentation only. No theme code, seed text or setting changed, no feature removed and no public identifier renamed. The version number still changes, so, as with every release, the first admin page load after the files are replaced runs the normal upgrade steps.

### Changed
- `docs/readme.md` lists `bin/axe-audit.js` among the development commands. The counts in the readme and the starter-content notes were checked against the seed files (48 doubts, 57 rebuttals, 12 guides, 8 Journal posts) and match.

## 1.59.2 (2026-11-17)

Documentation only. No theme code, seed text or setting changed, no feature removed and no public identifier renamed. The version number still changes, so, as with every release, the first admin page after the update runs the theme's version-gated upgrade steps: the content-sync check, the rewrite-rule flush and the development-file cleanup.

### Changed
- Five hadith cited in the seed entries were read in the text of the printed editions on shamela.ws on 2026-11-17 (Sahih al-Bukhari, the Sultaniyya edition, book 1681; Sahih Muslim, Abd al-Baqi's edition, book 1727), each by its number and its wording. All five match what the entries say:
  - al-Bukhari **5136**: a previously married woman is not married until she is consulted, a virgin not until she gives permission, which is her silence.
  - al-Bukhari **5138**: the woman whose father married her against her will, and whose marriage the Prophet rejected.
  - Muslim **1421**: the previously married woman has more right over herself than her guardian, and a virgin is asked, her silence being her consent.
  - Muslim **1433**: Rifa'a's wife, and "until you taste his honey" as the first husband did.
  - Muslim **1472**: Ibn 'Abbas reports that in the time of the Prophet, Abu Bakr and two years of 'Umar's caliphate, three divorces counted as one, and 'Umar said people had hurried. This is the report the triple-talaq entries give, with the attribution to Ibn 'Abbas.
- Not covered by this check: al-Bukhari 5260, the muhallil reports (Abu Dawud 2076, Ibn Majah 1935 and 1936), the women reports (al-Bukhari 304 and 29), every other hadith in the seed, and every al-Albani grading. The 1.57.0 note that the rest were read on shamela.ws is unchanged, and this entry does not repeat it.

## 1.59.1 (2026-11-09)

Follow-up to 1.59.0, from CodeAnt's review of it. No feature removed and no public identifier renamed. The fatwa filters are untouched.

### Fixed
- The "Starter content and the bundle" card was drawn inside the Upkeep settings form, and forms cannot nest, so its buttons submitted the settings form instead. `murtadd_render_settings_panel()` now draws the card after the form closes. A browser check on the scratch site confirmed: no nested form, the grouped notice and the diff show, and "Keep mine" records the choice and clears the notice.
- `MURTADD_DISABLE_CONTENT_SYNC` is checked before any choice is processed in both handlers, and the card offers no buttons while it is on. Before, "Take the bundled text" could write and the Trash choice could trash despite the switch.
- The automatic sync's fingerprint now includes the guard state, so a sync that removals blocked (a stale checksum, say) runs again once the block clears.
- `tests/ContentSyncTest.php` pins all three.

## 1.59.0 (2026-11-09)

Starter content follows the bundle, safely. No setting key renamed, no feature removed, and the fatwa filters are untouched.

### Added
- `inc/content-sync.php`. For each doubt, rebuttal, guide and Journal post the theme created (marked `_murtadd_seeded`), the stored text is fingerprinted and the fingerprint is recorded in post meta `_murtadd_sync_fp` whenever the theme writes it (the seeders now record it on creation). An item is edited when its stored text no longer matches the record, and also when no record exists.
- Untouched items take a changed bundled text. Items dropped from the bundle go to the Trash if untouched, never deleted. Edited items are never overwritten or trashed: one grouped admin notice lists "Newer version available" and "Removed from the bundle or replaced", with a link to Appearance, Murtadd, Upkeep.
- Upkeep tab, card "Starter content and the bundle": a dry run of the next sync, a `wp_text_diff()` of your text against the bundled text for each "newer" item, "Take the bundled text" or "Keep mine" for each item (stored as `_murtadd_sync_ack` for that version of the bundle, so a newer one asks again), "Run the sync now", and a log of the last 100 changes (`murtadd_sync_log`).
- The `supersedes` map, `inc/data/seed/supersedes.json` (`{ post type: { old slug: new slug } }`, and the `murtadd_supersedes` filter), shipped empty. While the new item is published and the old one is untouched, the old one answers with a 301 (`template_redirect`, priority 1, and still after it is in the Trash), is hidden through the unlist module (`murtadd_unlisted_ids()` includes it; the stored list is not changed), carries noindex, and is moved to the Trash. When the unlist module stands down, the same hiding runs from `content-sync.php`, covering `post__in` queries, the WordPress and Rank Math sitemaps and robots.
- Guards: removals stop when a seed file fails its checksum (`inc/data/seed/checksums.json`, written by `bin/seed-checksums.php`; `tests/ContentSyncTest.php` fails while it is stale), when the number of bundled items fell more than 10 percent since the last good sync (`murtadd_sync_count`), or when `MURTADD_DISABLE_CONTENT_SYNC` is true in `wp-config.php`, which also switches off updates, the redirect and the hiding.
- `tests/ContentSyncTest.php`.

### Notes
- The sync only touches items marked `_murtadd_seeded`. Posts the owner created, and posts the seeder only adopted, are never read or changed.
- The slug rename map in `inc/slug-renames.php` is unchanged: a renamed item keeps its post, its text and its record.
- Pages made on activation are outside this release.

## 1.58.7 (2026-11-09)

Follow-up to 1.58.6. No feature removed and no public identifier renamed.

### Fixed
- `inc/docs.php`: the code-block rule skipped any `<pre>` whose attributes held the word `tabindex`, so a class such as `language-tabindex` left a scrollable block out of keyboard reach. New `murtadd_docs_focusable_pre()` removes quoted values and then looks for a real `tabindex=` attribute (a CodeAnt finding on 1.58.6). The match needs whitespace or the start of the attribute list before the name, so `data-tabindex` does not count either. `tests/AccessibilityTest.php` renders four cases, including the class case.

## 1.58.6 (2026-11-09)

Follow-up to 1.58.5. No feature removed and no public identifier renamed.

### Fixed
- `inc/docs.php`: the Docs article is a labelled region with `tabindex="0"`, because it now scrolls sideways (1.58.5) and a scroll box must be reachable by keyboard (WCAG 2.1.1). `assets/css/docs.css` and `docs.min.css` give it a visible focus ring (a CodeAnt finding on 1.58.5). `murtadd_docs_render()` also gives each code block `tabindex="0"` after the allow-list filter, because axe reported six scrollable code blocks on the tab (`scrollable-region-focusable`), with a focus ring in `docs.css`.

## 1.58.5 (2026-11-09)

Follow-up to 1.58.4. No feature removed and no public identifier renamed.

### Fixed
- `assets/css/docs.css` and `docs.min.css`: `.murtadd-docs-body` now has `overflow-x: auto`. The `minmax(0, 1fr)` track of 1.58.4 let the body shrink, but a table wider than the body still spilled out of it. Checked at 375 px with a table of twelve nowrap cells: the page stays 375 px wide and the body scrolls.

## 1.58.4 (2026-11-09)

Theme Options audit. No feature removed and no public identifier renamed.

### Fixed
- `assets/css/docs.css` and `docs.min.css`: below 783 px the Docs tab grid used `1fr`, which lets a wide table or code block widen the whole page (scrollWidth 595 at 375 px). It now uses `minmax(0, 1fr)`, so the document body scrolls inside its own box.
- `bin/axe-audit.js`: a page that fails to load or scan now sets the exit status to 1 (a CodeAnt finding on the 1.58.2 script).

### Audit record
The settings page already met the settings-UI criteria: header with version badge, tabs with arrow keys, cards, switches, live range value, selector cards, labelled fields, footer. At 1280, 782 and 375 px no tab had an unlabelled field, and only the Docs tab overflowed at 375 px. The tables on the Setup, Security, Upkeep and Docs tabs are data tables.

## 1.58.3 (2026-11-09)

Mobile-first audit and fixes. No feature removed and no public identifier renamed.

### Fixed
- Pages, rebuttals, letters and guides let a wide table push the page sideways (up to 851 px on a 320 px screen), and a fixed-width embed did the same on posts. `inc/article.php` adds `murtadd_content_scroll_regions()` on `the_content` (priority 25, main query only). It wraps tables in the scroll region article bodies already use, and gives code blocks `tabindex="0"`, which clears the axe `scrollable-region-focusable` finding.
- `assets/css/mobile-first.css` and `mobile-first.min.css` (new, loaded last, handle `murtadd-mobile-first`): scoped scroll boxes for tables and `pre`, `max-width` for embeds with a 16:9 ratio for YouTube and Vimeo frames, long-word wrapping in cards, 24 px minimum targets for chips, the back and more links, breadcrumbs and footer links (36 px on coarse pointers), and 16 px for four body-copy classes that sat at 14 to 15 px.

### Audit record
Findings table, remaining risks and follow-ups are in `docs/upgrading.md` under 1.58.2 to 1.58.3.

## 1.58.2 (2026-11-09)

WCAG 2.2 AA audit and fixes. No feature removed and no public identifier renamed.

### Fixed
- `searchform.php`: the label pointed at an id the input never had. The input now carries it (WCAG 1.3.1, 3.3.2, 4.1.2).
- `assets/js/fatwa-filters.js`: a change in a filter select no longer submits the form, and the Filter button stays visible (WCAG 3.2.2). Moving through the options with the arrow keys used to reload the page at every step.
- `archive-murtadd_doubt.php`: a table row is now a `div`; the statement is the link and its `::after` covers the row. An anchor may not carry `role="row"` (WCAG 4.1.2).
- `assets/css/main.css`: `html { scroll-padding-block }` keeps a focused control clear of the fixed back-to-top button (WCAG 2.4.11).

### Added
- `bin/axe-audit.js`: an axe-core and Playwright scan of a list of URLs at a given width.
- `tests/AccessibilityTest.php`: guards for the four fixes and for removed focus outlines.

### Audit record
Issue register, inventory and manual-review items are in `docs/upgrading.md` under 1.58.1 to 1.58.2.

## 1.58.1 (2026-11-07)

The chains figure now draws the Qatada route, and the research notes behind the 1.58.0 guide are corrected. No feature removed and no public identifier renamed.

### Changed
- `assets/images/isnad-leaving-islam.svg`: a strip under the left tree draws the second route for "whoever changes his religion, kill him", Ibn 'Abbas, then 'Ikrima or Anas, then Qatada, to al-Nasa'i, Ahmad and Ibn Hibban. The figure keeps its light ground and has no dark-mode rule.
- The research notes in `.claude/research/hadithgraph/` no longer say the saying reaches the collections by one route. They give the counts from the full corpus (14 chains through Ayyub, 6 through Qatada), and the curated chain data and the generators are kept beside them. `.claude/` is export-ignored.

## 1.58.0 (2026-11-07)

The apostasy-penalty guide now prints every chain of narration for the reports on leaving Islam, with a figure and a table of what the classical dictionaries say about the narrators. No feature removed and no public identifier renamed.

### Added
- Guide `the-apostasy-penalty`: a section "The chains of narration" with all 62 chains the standard index of the ten collections lists: 20 for "whoever changes his religion, kill him", 21 for Ibn Mas'ud's three grounds, 12 for 'Uthman and 9 for 'A'isha. Each row gives the collection and number as printed, the chain in Arabic and the grade printed. A table gives the dictionary verdicts the Hadith Transmitters Encyclopedia returned, and names the narrators it returned none for.
- `assets/images/isnad-leaving-islam.svg`: the figure, drawn for a light ground with no dark-mode rule. `assets/css/isnad.css` and `isnad.min.css` style it and the tables, and load on single guide views only (`murtadd-isnad`).
- The `{{theme:/path}}` seed token resolves to the theme folder, next to `{{url:/path/}}` for the site.
- Sources for the chains: the printed index (shamela.ws book 13285, pages 8144, 38 and 8282) and the encyclopedia.

### Changed
- The guide's paragraph on the report in al-Bukhari 3017 and 6922 points to the full chains, and the doubt `the-hadith-about-leaving` and the rebuttal `apostasy-and-the-classical-law` each carry a sentence pointing to the guide.
- Existing guides keep their text: the seeder never rewrites a post. See `docs/upgrading.md`.

## 1.57.1 (2026-11-06)

Two of the 1.57.0 entries are reworded, and the triple-talaq answers label a disputed report as disputed. No feature removed and no public identifier renamed.

### Changed
- `told-not-to-befriend-non-muslims`: the statement no longer sets a trusted friend against a stranger, a contrast taken almost word for word from one account. It says the Qur'an is taught to forbid friendship across faiths, which is the claim that recurs.
- `three-divorces-and-a-stranger` (now titled "Three divorces and a husband for one night") and `muhallil-marriage-and-triple-talaq`: the statement and the rebuttal no longer carry the anger-and-regret detail of one account. The slugs do not change.
- The same two answers no longer state as settled that three divorces at once counted as one. They give the report (Muslim 1472) and say that scholars read it differently: some count three at once as one, and most of the schools followed Umar and count three. No scholar is named, because no source in the entry supports a named attribution.
- Entries already created from 1.57.0 keep their wording: the seeder never rewrites existing posts.

## 1.57.0 (2026-11-06)

Three new doubts and three new rebuttals, on claims that recur in accounts of leaving Islam. No feature removed and no public identifier renamed. The theme now ships 48 doubts and 57 rebuttals.

### Added
- `told-not-to-befriend-non-muslims` (Identity) with `awliya-and-friendship-with-non-muslims`: what *awliya'* means in 5:51 and 3:28, the verses that draw the line (60:8-9, 5:5, 4:36), and the Prophet's own practice. The stricter reading is named as a common sermon that goes past the text.
- `women-deficient-and-fill-hell` (Scriptural) with `women-deficiency-and-the-fire-reports`: the two reports in al-Bukhari 304 and 29, the Prophet's own explanation of "deficient in reason and religion", and the same reward for the same deeds in the Qur'an.
- `three-divorces-and-a-stranger` (Scriptural) with `muhallil-marriage-and-triple-talaq`: the rule of 2:229-230, the requirement of a real marriage, the curse on the *muhallil*, and three divorces counted as one in the earliest period.
- Emotional and Intellectual gain no doubts; Identity gains one and Scriptural two.

### Changed
- Every hadith number and al-Albani grading in the new entries was read on shamela.ws, and the Qur'an references were checked on api.quran.com. sunnah.com and dorar.net answer automated requests with a Cloudflare block, so they were not used; the numbers can be cross-checked there by hand.
- The entries name no person and quote no book, as the content model requires.

## 1.56.2 (2026-11-06)

The 14 entries added in 1.56.0 are rewritten as patterns that recur in accounts of leaving Islam, not as the scenes of one life. The scriptural answers, the slugs and the counterpart links do not change. No feature removed and no public identifier renamed.

### Changed
- `inc/data/seed/doubts.json` and `inc/data/seed/rebuttals.json`: the seven doubts and seven rebuttals lose the distinctive incidents (weapons and thrown objects, a particular written piece, a motive attributed to grooming, a named conspiracy claim, a particular kind of mosque room, public shaming of a teenager). Statements and titles say what recurs, and the sources answer it as before.
- `docs/changelog.md` no longer says where the 1.56.0 entries came from.
- Sites that already created the 14 posts keep them: the seeder never rewrites existing posts. Edit those in the post editor, or delete them and run Create anything missing.

## 1.56.1 (2026-11-06)

One more spam address answers 410 Gone. No feature removed and no public identifier renamed.

### Changed
- The Egypt citation in `a-wifes-right-to-end-a-marriage` (Law No. 1 of 2000, article 20) is checked against secondary sources. Notes in `docs/upgrading.md` and `readme.txt` no longer ask for it.

### Added
- `/?cateitems/*` joins the Spam presets in `murtadd_gone_presets()`. The Search Console coverage export of 2026-11-06 lists it beside the 721,260 `/?items/<number>.sthml` addresses, and WordPress answered it 301 to the home page. It now answers 410 on the home page, like the others, and stays off inner pages. Pinned in `tests/LiveLogsTest.php`.

## 1.56.0 (2026-11-06)

Seven new doubts and seven new rebuttals, written from points that recur in accounts of leaving Islam. No feature removed and no public identifier renamed. The theme now ships 45 doubts and 54 rebuttals.

### Added
- `father-beat-mother-in-gods-name` (Emotional) with `religion-as-licence-for-abuse`: violence in a religious home excused as being for someone's own good, obedience and its limit, and the routes out. It carries a safety line and names no helpline.
- `family-honour-came-before-me` (Identity) with `honour-culture-and-the-sources`: family honour set against what the sources protect and what they condemn.
- `told-muslims-do-not-feel-empty` (Emotional) with `grief-despair-and-the-prophets-tears`: grief and emptiness in the Qur'an and the Prophet's example, despair as the forbidden thing, and a plain line to a doctor or crisis service.
- `eyebrows-a-sin-god-loves-beauty` (Scriptural) with `eyebrows-and-the-love-of-beauty`: the two reports, the majority position and the narrower one, and the motive the text never states.
- `what-i-was-taught-about-jews-was-false` (Intellectual) with `inherited-hatred-and-the-record`: falsehoods about history, among them Holocaust denial and the Protocols, named as false, the Qur'an's rule of justice, and the hard texts met.
- `womens-room-at-the-mosque` (Identity) with `women-and-the-mosque`: the rows of the Prophet's mosque, the prohibition on barring women, and the report that their homes are better for them.
- `a-wife-cannot-leave` (Scriptural) with `a-wifes-right-to-end-a-marriage`: khul', judicial dissolution and delegated divorce, with the practical limits stated.
- Emotional, Identity and Scriptural gain two doubts each, and Intellectual gains one.

### Changed
- Nothing in an existing entry. The seeder does not rewrite existing posts.
- The hadith numbers and al-Albani's gradings in the new entries were checked on shamela.ws, and the Qur'an references on api.quran.com. Two references changed: the Jewish funeral report is Muslim 960, and the report on tribal partisanship at Abu Dawud 5121, which al-Albani grades weak, gave way to al-Bukhari 3518 and Muslim 1848.
- The entries name no person and quote no book, as the content model requires. They are written as patterns, not as one person's account (see 1.56.2). Titles fit the 45-character page part, so `inc/data/seo-titles.json` is unchanged.

## 1.55.12 (2026-11-06)

Two doubts gain a counterpart on the companion site. No feature removed and no public identifier renamed.

### Changed
- `inc/data/seed/doubts.json`: `i-cannot-bear-to-disappoint-my-parents` and `the-community-let-me-down-as-a-convert` carry `ce_slug` `why-people-leave-honour-fate-home`, a new article on the companion site (honour, free will and fear at home). Both had no counterpart before. `murtadd_backfill_ce_slugs()` fills the value on sites seeded earlier, only where it is empty, so an editor's own value stays. The counterpart count rises from 72 pages to 74.


## 1.55.11 (2026-11-05)

The settings and readme speak of the other sites in plain words, and readme.txt names the subfolder favicon step. No feature removed and no public identifier renamed.

### Changed
- The Contextual links card (its help text, the two switch labels and the extra-phrases hint), `languages/murtadd.pot`, `docs/settings.md` and the code and CSS comments say "the other sites". The `sister_enabled` option keys keep their names.
- `readme.txt` and `docs/readme.md` say that a site in a subfolder needs a copy of `favicon.ico` at the domain root, because browsers ask for it there and WordPress never sees the request.
- `inc/data/seed/guide-wording.json` keeps its old sentences: the update matches them against stored guides, so they must stay as they were.

## 1.55.10 (2026-11-05)

The browser icon set is complete. No feature removed and no public identifier renamed.

### Added
- `assets/icons/apple-touch-icon.png` (180px, on solid green), `site-icon-maskable-512.png` (the mark at 80% on solid green) and `site.webmanifest`, composited from `site-icon-512.png`, so the letter keeps the brand serif.
- `murtadd_fallback_site_icon()` prints the manifest link, and its touch icon is the new solid one. `site-icon-180.png` stays, with transparent corners.
- `murtadd_serve_favicon()` answers `/favicon.ico` with `assets/icons/favicon.ico`: a day's cache and an ETag, with a 304 while it is unchanged, and HEAD gets the headers alone. With a Site Icon, core redirects to it.
- `theme-color` on the login screen too.
- `/favicon.ico` answers during maintenance mode too, and with a Site Icon set, HEAD gets the same redirect as GET.
- The drop-ins and static error pages link the 32px icon, by the same path rule as their stylesheets: `{{ICON_URL}}` in `dropins/`, and the `/wp-content/themes/murtadd/assets/icons/` prefix rewritten to the theme's real path in the copies, so a subfolder install gets a working icon.

## 1.55.9 (2026-11-05)

A Journal post gets the parts a long article needs, in reading order, and the theme moves to the GNU GPL, version 3 or later. No feature removed and no public identifier renamed. Doubts, rebuttals, guides and letters look as they did.

### Added
- Under the title of a Journal post, the excerpt as a dek. The date line above the title adds "Last reviewed" once a post is edited more than a day after it went up, as doubts and rebuttals do.
- "In short": the post's key points, one a line, in a tinted box under the title. They are written in a new Journal fields box on the post screen; a post without any shows no box.
- "On this page": the sections of a post with three or more level-two headings, built on the server so it shows without JavaScript. The script that marks the section being read and the back-to-top button now run on Journal posts too.
- The sources panel the rebuttals have, under the text. The same Journal fields box holds the rows, and they become the post's `citation` in the structured data.
- A next step after the text: the next post in the Journal, "Check the sources" and "Ask a question" (the Contact page). A one-line version can go before the third heading; it is off by default.
- Three related posts as cards, ranked by shared topics, tags and categories, then by date.
- Tables in a post scroll on a phone, can be scrolled from the keyboard and carry their caption. A FAQ style for the Details block, with the pattern "Questions and answers". Only those questions feed an FAQPage, and only on a post that shows them.
- Journal posts take topics. The post screen has the Topics box, the topic pages list Journal posts with the rest, and a post's topics show under its text and rank its related posts first.
- A "Journal posts" card on the Content tab switches "In short", the contents, the one-line next step and related posts.
- Structured data: the speakable parts of a post are its title, the dek and "In short", and the page carries `lastReviewed` when "Last reviewed" shows.

### Changed
- The theme is licensed under the GNU General Public License, version 3 or later, as the owner decided on 5 November 2026. `style.css`, `readme.txt` and `composer.json` name it, `LICENSE` holds the full, unmodified text, and `license.txt` points to it. The fonts keep their own licences.
- `.claude/skills/theme-docs/SKILL.md` gains its Licence section.

## 1.55.8 (2026-11-05)

Documentation only. Nothing on the site changes, and no public identifier is renamed.

### Changed
- `readme.txt` covers installing and updating over FTP: hidden files shown, a temporary folder renamed into place, and never WordPress core without `wp-config.php`. It gains an Updating section, two FAQ answers (Back shortly, Nginx) and upgrade notices for 1.55.7 and 1.55.8.
- `readme.txt` is served by the web server, so it no longer describes the sites it links to as related. Two old changelog lines about another theme's error pages say "another theme".
- `docs/readme.md` gains the technical reference: the boot sequence and the build, test and release commands. It also has the tabs and their options, the filters and constants, and the upload guard. The security part covers the private login address, the theme `.htaccess`, the development-file clean-up, the exact `.htaccess` blocks with their Nginx equivalents and the installer, and the error pages add their Retry-After values, Nginx and multisite. A performance list closes it.
- `docs/upgrading.md` gains the general update steps and a roadmap.
- `docs/ssot.md` gains the public wording rule and a release checklist.
- `.claude/skills/theme-docs/SKILL.md` holds the documentation standard, and `.claude/CLAUDE.md` points to it.

### Fixed
- The readme's data-removal list named 19 options and one user meta key. It now names every option the theme writes, the security log, the failed-login records and the daily security tallies among them, and `_murtadd_last_login`, which holds each account's last login IP address. `ssot.md` no longer calls them six.
- The overview said activation scaffolds the site on `after_switch_theme`. Activation only raises a flag that `init` acts on at priority 90. It now also says how `inc/seed-data.php`, which `murtadd_theme_files()` does not list, comes under the upload guard.
- The overview listed the settings tabs of an old release (Colours, Cross-links, Content display, Taxonomies, Setup). It now lists the ten tabs in their order, Setup to Docs.
- The overview counted 12 doubts and 17 rebuttals, and the readme 19 and 37. The theme ships 38 doubts, 47 rebuttals, 12 guides and 8 Journal posts.
- The directory map and `ssot.md`'s template list left out `template-parts/rail/`, the quiz card, `counterpart.php`, `dropins/`, `errors/`, `bin/`, `config/`, `tests/` and `vendor/`.
- `ssot.md` and `upgrading.md` used em dashes; they now use colons and semicolons, and this file's title loses its own. The menu location "Footer — Site column" keeps its name, as the code registers it. Older entries here keep their wording.

## 1.55.7 (2026-11-05)

Fixes from the live logs of October and November 2026. murtadd.org was compromised: random root files such as `ox-*.php` were live, and spam addresses were served. No feature removed and no public identifier renamed.

### Fixed
- `/?items/<number>.sthml` was answered 200 with the home page 12,529 times. `/index.php/sitemap<n>.xml` (with `sitemapimages` and `sitemapmobile` among them) was asked for 260 times, 177 answered 200 and 83 answered 301, and `/contents/event/kansyasai/` was answered 200 once. `/goods.php` was asked for 37 times. They now answer 410 Gone, as presets behind a new Upkeep switch, "Spam presets", on by default (`murtadd_gone_presets()`). Since WordPress serves its home page for a query or a path it cannot read, `murtadd_send_gone_spam()` answers them on a 404 and on the home page, at `template_redirect` priority 1, before the legacy and canonical redirects. The home page answers 410 only for an address that matches a pattern; a post, page or archive WordPress resolves is never answered 410, and `/index.php/sitemap*` is left out on a site whose permalinks begin with `/index.php/`.
- The Upkeep list matches query strings and wildcards. `murtadd_gone_matches()` takes the query string as a third argument, a `*` may stand anywhere, and a line such as `/?items/*.sthml` matches the path and the whole query string. `murtadd_gone_clean()` refuses `/?*`, and any query string whose key could be one WordPress or a tracking link uses (`murtadd_gone_reserved_keys()`), so a line can never retire a post, a search or a shared link.
- On Apache the `.htaccess` sync keeps a new block, `# BEGIN Murtadd: only WordPress root PHP`, that lets the web server run only WordPress's own root PHP files (index.php, wp-login.php, wp-cron.php, xmlrpc.php and the rest of `murtadd_sec_root_php_names()`). Any other name, `ox-*.php` among them, answers 403, whether the file exists or not; a request for a root file that does not exist still reaches WordPress, so `/goods.php` gets the 410. With WordPress in its own subfolder its folder gets the same rule. `MURTADD_ALLOW_ROOT_PHP` takes the block out, and the filter `murtadd_root_php_allow` adds a name. The Security tab lists the root PHP files the block refuses, so they can be deleted by FTP (`murtadd_sec_unknown_root_php()`).
- Bots asked for `wp-settings.php`, `wp-includes/blocks/*.php` and `wp-config-sample.php` by address. A second block, `# BEGIN Murtadd: deny direct core files`, answers 403 for the PHP files in `wp-includes` (TinyMCE's loader and `ms-files.php` excepted), `wp-settings.php`, `wp-config-sample.php`, `readme.html` and `wp-admin/install.php`. `MURTADD_ALLOW_CORE_FILES` takes it out. Both blocks are written whatever the XML-RPC switch, and go on a theme switch.
- An FTP upload that sent `functions.php` before `inc/` ended in a fatal error for every visitor (237 for `inc/cpt-doubt.php` and 64 for `inc/taxonomy-topic.php` in the logs). The 48 `require_once` lines are now `murtadd_theme_files()`, checked before any file loads and loaded inside a `try`, so a half-written file is caught too. Visitors get the "Back shortly" page (the site's copy in `wp-content/murtadd-errors/`, else the theme's) with a 503 and `Retry-After: 300`, and the log gets one line per problem every ten minutes (`murtadd_incomplete_theme()`). A missing file leaves the admin alone; a file that breaks part-way sends the page to the admin too. The login screen, AJAX, cron and the command line never get it (`murtadd_incomplete_serves()`).
- The working copy put `.git`, `.github`, `.claude`, `tests`, `config`, Composer's files and its development packages (`vendor/phpunit` among them) on the live server. A new theme `.htaccess` refuses every dot entry (`.well-known` stays open), the `tests`, `tools`, `bin`, `docs`, `config` and `vendor` folders, Markdown, `composer.json`, `composer.lock` and `phpunit.xml*`, with a mod_rewrite fallback where mod_alias is missing. `tests/`, `bin/`, `docs/`, `config/` and `vendor/` carry their own deny file (`.gitignore` keeps `vendor/.htaccess`). The Docs tab still reads `docs/*.md` from disk.
- `inc/dev-files.php` removes those files on the first request of any kind after the version changes: the dot entries, `tests`, `config`, `composer.json`, `composer.lock`, `phpunit.xml.dist` and everything in `vendor/` but Parsedown. One request runs it, under a lease (`add_option()`, renewed once a minute while the walk runs, taken over after five minutes by one compare-and-set UPDATE). The version is recorded only when nothing is left; an entry that cannot be removed is tried again five minutes later and logged once a day. A local or development site keeps everything, and so does `MURTADD_KEEP_DOTFILES`. `bin/` and `docs/` ship and stay.
- Every PHP file in `tests/` and `bin/` exits at once unless PHP runs it from the command line.

### Already in place
- `/wp/v2/users` and `/wp/v2/users/<id>` are removed for visitors who are not logged in, and `?author=N` redirects home (`inc/hardening.php`, "Hide authors").
- XML-RPC is off (`xmlrpc_enabled` false, no methods, 403) and denied by the "Block xmlrpc.php" section. The XML-RPC switch and `MURTADD_SECURITY_LOCK` still turn it back on, for Jetpack.

### Tests
- `tests/LiveLogsTest.php` pins every fix above. `GoneTest` now expects `/x*y` to be kept, and `GuidesTest` and `JournalTest` read the module list from `murtadd_theme_files()`. 459 tests pass.
- Apache 2.4 with mod_php, with and without mod_alias: every denied path answers 403; the login screen, the admin, the REST API, TinyMCE's loader, the stylesheets, scripts and error pages, `.well-known` and WordPress's own root files answer 200. A request for a missing root file, `/?items/…` and `/index.php/sitemap298.xml` reach WordPress. With a stubbed WordPress, a missing or half-written `inc/` file gives the 503 page and one log line.

## 1.55.6 (2026-11-05)

### Changed
- The home page reads as one story: the claim, the reader's question, help for a reader who cannot name it, the questions underneath, then the footer's next steps. The sections were already in that order and stay there. `docs/readme.md` sets out each step and its job.
- The hero lede is two sentences and drops its dash. The doubt grid gains a one-line lede (`.murtadd-section-lede`, in `main.css` and `main.min.css`). The cross-link block's heading reads "When the doubt runs deeper", with a line that names what each card answers (the older questions, such as whether God exists, and the arguments made against Islam), true with one card or both. `languages/murtadd.pot` carries the new strings.
- The docblocks of `murtadd_dropins_writer()` and `murtadd_maybe_install_dropins()` said any subsite that runs the theme writes the drop-ins when the main site runs another. Since 1.55.5 only the lowest-ID one does, and they say so.
- `docs/readme.md` named version 1.55.1; it names 1.55.6.

### Fixed
- axe reported two moderate findings on every page. The site sidebar and the starting-point card were both unnamed `<aside>` landmarks (landmark-unique): the sidebar is now labelled "Site menu and search" and the card takes its heading as its name (`aria-labelledby`). The reading progress bar was added at the end of `<body>`, outside every landmark (region): `progress.js` and its `.min` pair now put it first in `<main>`, and `progress.css` and its `.min` pair undo the measure `<main>` sets on its children, so the bar still spans the viewport. axe reports no violations on the home page at 1280 and 375 pixels, nor on Start Here, a doubt category or a rebuttal. `tests/AssetsTest.php` checks all four changes.

## 1.55.5 (2026-11-05)

### Changed
- `CLAUDE.md` and `FARUQI.md` move from the theme folder to `.claude/`, where Claude Code reads them. `.gitattributes` leaves out `/.claude` in place of the two old root entries, so neither file reaches a `git archive` zip. `.claude/.htaccess` denies the folder to the web server, in case a working copy is uploaded.

### Fixed
- The static error pages in `errors/` link the home page at `/` and their stylesheets under `/wp-content/themes/murtadd/`, so on a site installed in a subfolder they lost their style and their button led out of the site. `murtadd_dropin_files()` now lists a copy of each, written to `wp-content/murtadd-errors/` with the site's home address and theme folder. The copies follow the drop-ins' rules: marker, stamp, the Upkeep switch, the network writer and removal on a theme switch, with the folder. `murtadd_error_htaccess_snippet()` points at them. `errors/` stays as the copy for a site at the root.
- With the main site on another theme, every subsite that ran Murtadd passed `murtadd_dropins_writer()`, so each wrote the shared files with its own addresses in turn. Only the subsite with the lowest ID that runs the theme writes now (`murtadd_dropins_first_theme_site()`), and its Error pages switch rules the network.
- With Error pages off, the Upkeep tab still offered the `.htaccess` lines for copies the theme had removed. It now says to remove those lines instead.
- `docs/ssot.md` still said only the main site of a network writes the drop-ins. It now names `murtadd_dropins_writer()` and the last-site removal.

## 1.55.4 (2026-11-05)

### Fixed
- On a network, switching the main site to another theme deleted the shared drop-ins while a subsite still ran Murtadd. `murtadd_dropins_on_switch()` now skips the removal when `murtadd_dropins_in_use_elsewhere()` finds another site, whose `stylesheet` or `template` option names the theme. It reads the sites from `get_sites()` 500 at a time until the list runs out.
- On a network whose main site had already switched away, the last subsite to leave Murtadd left the drop-ins behind. Whichever site is the last to run the theme now removes the theme's own files.
- A subsite that switched to Murtadd while another site switched away could lose the drop-ins with no way to write them back, since only the main site wrote them. `murtadd_dropins_writer()` lets a subsite that runs the theme write them when the main site runs another theme, so its next admin page puts them back.
- When a sister theme's marked drop-in could not be replaced, the Upkeep tab still read "Another file is there; left alone", since `murtadd_dropin_state()` calls such a file `kept`. `murtadd_render_dropins_status()` now shows the saved `failed` for a `kept` file that `murtadd_dropin_is_replaceable()` accepts.

## 1.55.3 (2026-11-05)

### Fixed
- `dropins/php-error.php` answered a real fatal as an update in progress (503, "Back shortly", Retry-After 120). It looked for `wp-includes/` in the file and the whole message, and the message carries the stack trace, which names `wp-includes/class-wp-hook.php` for any "Call to undefined function" raised through a hook. The check now reads the file and the first line of the message only, with its own " in /path:line" cut off. A fatal on `template_redirect` gets the 500 page. A missing core or theme file ("Failed opening required '.../wp-includes/...'") still gets the 503.
- A drop-in left in wp-content by a sister theme, marked "Written by the ... theme; safe to delete", blocked the install as someone else's file. `murtadd_dropin_is_replaceable()` lets the installer write over it. A file without such a mark is still left alone, and a theme switch still removes only the theme's own files.

### Added
- `errors/504.html` for a gateway timeout, in the same design as the 502 page, and an `ErrorDocument 504` line on the Upkeep tab and in `docs/readme.md`.

## 1.55.2 (2026-11-04)

### Changed
- The guides no longer present other sites as related to this one. Every link stays.
  - `islamic-dilemma`: "The sister site apostleofdoom.org takes up that assumption in detail, in its piece on Paul and the Islamic dilemma." reads "That assumption is taken up in detail in a study of Paul and the Islamic dilemma." The closing box is headed "Further reading on the Islamic dilemma", in place of "The Islamic dilemma across the network". Its six links are unchanged.
  - `is-islam-false`: "is made at length on our sister site. Read Is Islam false? The evidence, on Compelling Evidence." reads "is made at length in Is Islam false? The evidence, on Compelling Evidence."

### Added
- `inc/data/seed/guide-wording.json` lists the changed sentences as old and new pairs. `murtadd_update_guide_wording()` (`inc/seed-guides.php`, on `admin_init`) gives the new text to a guide whose stored content matches the shipped content with the old sentences put back. An edited guide is left alone. The run is recorded in `murtadd_guide_wording` once every write has landed.
- `murtadd_schema_with_menj()` (`inc/schema.php`) appends `https://menj.bio` to the Organization's sameAs when it has one, and the author Person always carries it after any saved profiles. Existing entries keep their order and stored profiles are untouched. `tests/SocialTest.php` checks it.
- The structured data names one author: a Person, `#author` at the site root, named "Mohd Elfie Nieshaem Juferi", with `url` `https://menj.bio` and the saved profiles, then `https://menj.bio`, in `sameAs` (`murtadd_author_node()`, `murtadd_author_id()`). Every Article, BlogPosting and page node points to it by `@id`; before, each embedded its own copy, or the Organization when no Author name was set. `murtadd_schema_one_author()` runs on the theme's graph and, through `rank_math/json_ld`, on Rank Math's: it repoints every `author`, gives the page nodes that lack one the reference, drops the Person Rank Math made for the WordPress user (keeping its `sameAs`), and adds the author Person where it is missing. The publisher stays the site. Nothing visible names the author. The Author name setting is kept; its help text says it is no longer read.
- `tests/StructuredDataTest.php`, `JournalTest.php` and `SocialTest.php` check one author Person on each graph, its name, url and sameAs, every author pointing to it, and the Rank Math fold.
- The wording update leaves the translated Sources heading out of the match, so a guide seeded under another locale is still recognised as unedited, and it records nothing while `guides.json` cannot be read, so it runs again later.
- `tests/GuidesTest.php`: no guide says "sister site" or "across the network"; an unedited guide takes the new wording and an edited one keeps its own.

## 1.55.1 (2026-11-04)

### Fixed
- On a multisite subsite the Upkeep tab showed "Write the error pages now", and pressing it gave a green "written again" notice while nothing was written: the whole network shares wp-content and only the main site writes there. A subsite now shows the network note the sister themes use, the handler sends it back without the notice, and `murtadd_handle_write_dropins()` writes nothing there.
- A file that failed no longer always blames wp-content. It reads "Could not be written (wp-content not writable or source file unreadable)", and the error notice says the same.
- `tests/MaintenanceTest.php`: the subsite shows the note in place of the button, and the failed label.

## 1.55.0 (2026-11-04)

Error pages, checked against the brief for all eight themes. The drop-ins, their button and maintenance mode were already here and stay as they were; this release fills three gaps. No option key, function or handle was renamed or removed.

### Changed
- `db-error.php` is titled and headed "We cannot reach our database". It read "Back shortly", the maintenance wording. `php-error.php` is titled "Something went wrong" when it answers 500, and keeps "Back shortly" when it answers 503 for an upload in progress.

### Added
- `murtadd_dropin_state()` reads each file as missing, written, outdated or kept, and the Upkeep table shows "Written by the theme, outdated" for a copy of the theme's own from another version or with other addresses. `murtadd_dropin_text()` builds the text the theme writes, so the installer and the table compare the same thing.
- `errors/403.html`, `500.html`, `502.html` and `503.html` for the web server's `ErrorDocument` lines, built by `bin/build-error-pages.php`. Like the drop-ins they carry no inline style or script (rule 1) and link the theme's `tokens.min.css` and `error-page.min.css`. The Upkeep tab prints the `.htaccess` lines (`murtadd_error_htaccess_snippet()`).
- `tests/MaintenanceTest.php`: each drop-in's status and Retry-After, the four states, and the static pages current.

### Checked, not changed
- The drop-ins link the error-page stylesheet the theme copies into `wp-content` instead of inlining it: the pages carry no inline style or script by rule 1 of `docs/ssot.md`.
- The 404 page already had search, the doubt and rebuttal archives, `noindex, follow` and "Page not found | Murtadd". Every template and include file already opened with an `ABSPATH` check.
- No drop-in writer copied one page into another file: each file comes from its own source in `dropins/`.

## 1.54.0 (2026-11-04)

The owner asked for the features of 4 plugins to be built into the theme. Two were here in part: rebuttals had a reading progress bar, and the footer had the profile icons from the Minimalist Social & Platform Icons Pack. I kept both and filled the gaps. Unlisting and readable search addresses are new. No option key, function or handle was renamed or removed.

### Unlisting (from Unlist Posts & Pages 1.2.1)
- `inc/unlist.php`: an Unlist box in the editor sidebar of every public post type, Quick Edit and Bulk Edit fields, an Unlisted column and an Unlisted view, all as the plugin had them. The Quick Edit script is `assets/js/unlist-admin.js`, loaded on post lists only.
- An unlisted entry opens from its own link and is left out of every listing query, previous and next links, `wp_list_pages()`, the core sitemaps and Rank Math's sitemap. It is `noindex` through `wp_robots`, through `rank_math/frontend/robots` when Rank Math is active, and Yoast's robots array is emptied.
- The list is `murtadd_unlisted`. The plugin's `unlist_posts` is imported on first use, and its `unlist_posts_enabled` filter is honoured.

### Search addresses (from Pretty Search Permalinks 1.3)
- `inc/search-permalinks.php`: `/?s=term` answers with a 301 to `/search/term/`. The page number and other arguments are kept. An empty search is not redirected, where the plugin redirected it.
- The base word is set in Settings, Permalinks, as in the plugin, or on the Content tab. Both save `murtadd_search`. A changed base rebuilds the rewrite rules once through the existing flusher; nothing flushes on an ordinary load.

### Reading progress bar (options from Reading Progress Bar 1.3.1)
- The bar moved from `longform.js` to `inc/reading-progress.php`, `assets/css/progress.css` and `assets/js/progress.js`. A card on the Content tab sets it on or off, its colour in WordPress's colour picker, its height on a slider, the top or bottom edge on cards, and the entry types. The defaults keep rebuttals as they were and add guides, Journal posts and pages.
- Doubts are never offered, and are refused if saved.
- It keeps the labelled `role="progressbar"` and gains `aria-valuemin` and `aria-valuemax`. It updates from a passive scroll listener once per animation frame, has no transition under `prefers-reduced-motion`, and from 601 pixels starts below the admin bar, which it used to sit under.

### Profile icons
- `[murtadd_social_icons]` and the Profile icons pattern print the profile row anywhere, in the text colour.
- Each icon is a 32-pixel target, up from 20, with a visible focus ring. The colour is the `--murtadd-social-ink` variable. The hover lift is off under `prefers-reduced-motion`.

### Fixed in review
- Unlisting kept its list in one option, read and rewritten on every save, so two saves on different entries could erase each other. Each entry now carries its own flag in post meta (`_murtadd_unlisted`), and `murtadd_unlisted` and the plugin's `unlist_posts` are rebuilt from the flags after every change.
- The plugin's list is imported on the first read of any request, front end included, and again whenever it has changed since the last sync (`murtadd_unlisted_synced`).
- Rank Math's sitemap, the core sitemaps and the image sitemap read the plugin's list while the plugin is active. The image sitemap kept its batches of 200 counting the IDs fetched, not the IDs kept.
- `murtadd_rewrite_version` is written only after the flush, and only once the stored rules hold the search rule for the current base.
- The search redirect keeps array arguments such as `post_type[]` intact.
- The base is cleaned with `sanitize_key`, and a base the theme already routes (doubts, rebuttals, fatwa, letters, guides, journal, topic, school, any post type or taxonomy base) is refused with a notice. The help text says so.
- Saving the base in Settings, Permalinks merges it into the saved option, so the readable-addresses switch keeps its value.
- The bar takes the Reading Progress Bar plugin's saved height, colour, edge, post types and single-entry switch (`rp_settings`) until it is saved on the Content tab.
- A static front page is a page, and gets the bar when pages do.
- The bar measures again when the page height changes, through a ResizeObserver.
- The bar's post types accept only strings.

### Tests
- `tests/UnlistTest.php`, `tests/SearchPermalinksTest.php`, `tests/ReadingProgressTest.php`, and 2 tests in `tests/SocialTest.php`.

## 1.53.1 (2026-11-04)

- A schema check found Article nodes with no `image` on the front page, doubts, rebuttals and the FAQ page of the live site, which runs an older theme. The theme's own Articles carry an image since 1.47.0. The gap left is an Article Rank Math prints on a view where the theme has no Article to merge (the front page, a doubt, the FAQ page).
- `murtadd_article_backfill()` runs after the merge in `murtadd_rank_math_json_ld()`. Every Article-family node without `image` gets the featured image as an ImageObject (full size, with width and height) where the post has one, else `murtadd_schema_image()`: the 1200 by 630 card on a doubt, rebuttal or fatwa entry, else the site icon. On a single view, a missing `datePublished` or `dateModified` comes from the post. Other views get no date. Fields Rank Math set stay.
- 3 tests in `tests/RankMathTest.php`.

## 1.53.0 (2026-11-04)

The owner's upgrade rules of 2026-11-04, applied in priority order: security, stability, compatibility, performance, accessibility, maintainability. The theme folder keeps its name. The audit ran on a local WordPress with WP_DEBUG on and logged no notices.

### Theme Options
- Rebuilt to the owner's admin design system. Cards and field rows replace `form-table`. Booleans are toggle switches, the contextual-link caps are range sliders with a live value, the fatwa sort is three radio cards, and the accents use `wp-color-picker` in a grid. The layout stacks below 782 pixels and the tab row scrolls sideways.
- Only the active panel renders on load, so only its queries run. Another panel is fetched once over admin-ajax (nonce, `manage_options`) when its tab is first chosen; `security.js` binds its tools on the `murtadd:panel` event. The tabs are an ARIA tab list: arrow keys, Home and End move between them, no reload, and the address keeps `?tab=` and the Docs `?doc=`. Without JavaScript each tab is a plain link.
- Each tab still posts to `options.php` with its own group. `murtadd_settings_form_fields()` prints the fields `settings_fields()` would, without ids, and with the tab's own address as the referer, so a save lands back on its tab. Option keys, sanitisers and saved values are unchanged; a save of every untouched form left every option as it was.
- The screen calls `settings_errors()`. Core prints settings messages only on Settings screens, so the refused-login-address error had never been shown.
- The assets load on the hook suffix `add_theme_page()` returns (`murtadd_settings_hook()`). The Security tab's script now loads on the screen whatever tab opened it.
- The contrast check's messages come from PHP through `wp_localize_script()`, and its colours are classes.
- The scripture box's verse and reference fields have labels.

### Elsewhere
- `<main>` takes `tabindex="-1"`, so the skip link moves focus into it.
- `<main>` closes before the footer. It used to wrap the footer bar, which then lost its contentinfo landmark. `<div class="murtadd-main">` is the column, and `murtadd_open_site_footer()` closes `<main>` and opens one `<footer class="murtadd-site-footer">` for the front page's columns and the bar. axe on 7 views at 1280 and 375 pixels: no new violations.
- With the latest posts on the front page, the footer bar shows the Journal and secondary links. It hid them on every front page, though only `front-page.php` prints the columns that carry them.
- `frontpage_template` gives way to `home.php` when Settings, Reading shows the latest posts.
- JSON-LD is encoded with `JSON_HEX_TAG`, so "</script>" in a title cannot end the block.
- The missing-pages notice has a Dismiss link (nonce, `manage_options`), stored per user against the set of missing pages. The attack notice is dismissible.
- `tests/RoutingTest.php` uses the `DataProvider` attribute, which clears PHPUnit's deprecation.
- `languages/murtadd.pot` regenerated. `.gitattributes` fixes line endings and keeps development files out of `git archive`.
- readme.txt gains Features, Installation, Usage per tab, FAQ, Privacy, Copyright and Upgrade Notice sections.

## 1.52.0 (2026-11-04)

The owner sent two briefs on 2026-11-04: a mobile-first audit and a WCAG 2.2 AA policy. Both were run against a local copy of the site at 9 widths from 320 to 1280 pixels, with axe-core and a keyboard pass. The reports sit outside the repository.

### Markup
- `single-murtadd_doubt.php` and `single-murtadd_rebuttal.php` opened the article without its closing ">" and put a spare one after the next div. Browsers read the layout div as an attribute, printed ">" above the title and closed the main column early. The footer bar then fell outside it and ran 20 pixels past a phone screen (48 on a desktop). With the bracket back in place the rail sits beside the article above 900 pixels, as `rail.css` always meant. This is the one change desktop readers will see.
- The menu divider in `sidebar.php` carried `role="separator"` inside a list, which axe flags. It is now `aria-hidden="true"`.

### Phones (main.css and rail.css, with their `.min` pairs)
- Below 900 pixels: the menu button, the Start here button and both search buttons are at least 44 pixels tall. Submenu links have more padding. Footer links and the rail's "Start here" link get 8 pixels above and below.
- Search fields are 16 pixels below 900 pixels. At 12.5 and 14 pixels, iOS zoomed the page on focus.
- Long URLs in an entry break instead of pushing the page sideways (`overflow-wrap: break-word` on the main column). A guide at 320 pixels ran 4 pixels wide.
- Menu transitions stop for readers who ask for reduced motion.
- Review fixes: footer links and the rail's Start here link are `inline-flex` with `min-height: 44px` on phones. Padding alone left them 28 to 33 pixels tall.
- When a doubt or rebuttal shows the counterpart link, the rail spans both grid rows (`:has()` in `rail.css`), so it stays beside the article and the counterpart sits under it. Browsers without `:has()` put the rail below, as before.

### Accessibility (main.js and inc/contact.php)
- Escape closes the open phone menu and puts focus back on the Menu button.
- Topics, Fatwa and Doubts report `aria-expanded`. Escape dismisses an open submenu and returns focus to its link; moving focus into it opens it again, so a focused link is never hidden.
- A contact field with an error gets `aria-invalid` and `aria-describedby`, pointing at the notice that explains it. The message label says "(required)".
- Contrast: the tagline (4.25 to 4.97), the current menu item (4.27 to 5.25), the sidebar search button (4.23 to 4.80) and the archive tab counts (1.99 to 6.20). The counts are the accent green now, white on the active tab.

## 1.51.0 (2026-11-03)

The site has a Journal. The owner decided on 2026-11-03 to keep the guides as they are and add dated posts beside them.

### The Journal
- Standard posts, listed at `/journal/` by the existing blog template (`home.php`) and shown by `single.php`. The heading reads Journal, a line under it says what the Journal is for, and each post leads with its date.
- New stylesheet `assets/css/journal.css`, with `journal.min.css`, loaded only on the Journal and its posts. Light only, like the rest of the site.
- The sidebar link reads Journal and goes to the posts page. The footer bar on every inner page starts with a Journal link, and the front page's Browse column has one too.
- A post is a BlogPosting in the one graph: headline, dates, image, author, `description` from the excerpt, and `isPartOf` the WebSite and the Journal as a Blog. The WebPage names it as its `mainEntity`, and the footer node lists the Journal link.

### The posts
- 8 posts in `inc/data/seed/journal.json`, inserted by `inc/seed-journal.php` with a fixed `post_date`. A date already past is published. A date still ahead is stored as `future`, and WordPress publishes it on the day. Slugs are recorded under `post` in `murtadd_seeded_slugs`, so a second run creates nothing and a deleted post stays deleted.
- The calendar: 8 October, the hypocrites the Prophet spared; 17 October, the Hudaybiyyah clause; 27 October, who may call a Muslim kafir; 16 November, faith that rises and falls; 3 December, the questions the Qur'an answered; 10 December, 1 Rajab 1448 by the Umm al-Qura calendar and the sacred months; 17 December, when someone who left Islam dies; 28 December, taking stock at the year's end.

### Upgrading
- Activation now creates a `journal` page where it used to create `blog`. On an existing site, `murtadd_journal_page_once()` renames the seeded Blog page in place (same ID) and points the posts page at it only when the posts page was unset or still that page. A Blog page an editor made is left alone. If a Journal page already exists beside the seeded Blog page, the Blog page goes back to draft and the posts page moves to the Journal. `/blog/` answers with a 301 to the posts page, wherever it is set.
- The seeder takes a lock so two admin requests cannot insert the same post, and records the list only once every post exists, so a failed insert is retried.
- With Rank Math, its Article becomes a BlogPosting and gains the Journal in `isPartOf`.
- Guide pages, which share `single.php`, link back to Guides; only posts link back to the Journal.
- `docs/setup.md` no longer says the Contact page needs a form or an address. It ships with one.

### Tests
- New `tests/JournalTest.php` checks the calendar, titles under 60 characters, 700 to 1,100 words a post, links that resolve, one sister link a post, the copy rules, statuses by date, a second run that changes nothing, the page move, the BlogPosting node, and the CSS with its `.min` twin. `TitleTest` now counts the Journal titles.

## 1.50.0 (2026-11-03)

- Pixel icons from the owner: an open book beside the Sources heading of a rebuttal and on the Read the primary source button of a fatwa, and an envelope at the head of the contact form (`assets/images/`; `rebuttal-template.css`, `fatwa-index.css` and `contact.css` with their `.min` pairs). Each is animated WebP drawn at its own pixel size, for decoration only; the link text is unchanged. Readers who ask for reduced motion see a still first frame.

## 1.49.0 (2026-11-03)

The JSON-LD graph now describes the whole page, and every type it had before stays.

### Main nodes
- A doubt is still one QAPage. It gains `about` (its topic), `mentions` (the glossary terms it defines and any verse marked in its text) and `citation` (the "Read the full case" link, where set).
- A rebuttal keeps its Claim. The Claim gets an `@id` and `appearance`, pointing at the rebuttal itself, since the claim box shows it there. There is no `firstAppearance`: the editor records the kind of source a claim came from, never a link to it. The sources panel becomes `citation` entries, each a CreativeWork with its link where one is shown. No ClaimReview: the page shows no rating.
- A fatwa entry keeps the scholar or body as `about` and adds its school. Its position summary is the `abstract`. The scholar is not shown on the entry page, so the author stays the site's.
- A letter is now an Article with `genre` "open letter", `dateCreated` from its dateline and `isBasedOn` the original publication.
- Rebuttals, fatwa entries and letters carry `inLanguage`, `isAccessibleForFree`, `wordCount`, `copyrightHolder`, `copyrightYear` and the access modes. A rebuttal gets `articleSection` from its topic.
- No HowTo is printed by the theme. Rank Math's, where a guide has one, stays as it is.

### Page frame
- Every view gets a page node of the right type: CollectionPage for archives and taxonomy pages, SearchResultsPage, AboutPage, ContactPage, WebPage elsewhere. The doubt keeps its QAPage and the FAQ page its FAQPage, and those take the same frame properties: `inLanguage`, `isPartOf`, `breadcrumb`, `primaryImageOfPage`, `speakable` and `lastReviewed` where "Last reviewed" shows.
- A school page is a CollectionPage `about` its school.
- The sidebar is a WPSideBar holding the primary SiteNavigationElement and its links. The rail on doubt and rebuttal singles is a second WPSideBar. The footer bar is a WPFooter, with the secondary links where they show. The theme has no header element, so it prints no WPHeader.

### Scripture, glossary, images
- A verse shown on the page is a Quotation, `isPartOf` a Chapter (the surah, with its `position`) that is `isPartOf` the Book "The Qur'an". That covers the rail verse, the verse box on the blog page (with its translation as a second Quotation carrying `translationOfWork`) and any `murtadd-ayah` element in an entry. Free text is never parsed for verses.
- The glossary terms an entry defines are DefinedTerms in one DefinedTermSet, and the entry `mentions` each by `@id`. Emotional and Identity doubts get none, as they get no definitions.
- The featured image on a doubt or rebuttal is an ImageObject with its size, format and, where a caption shows, `caption` and `creditText`.

### Rank Math
- WebPage subtypes merge as one family, so Rank Math's WebPage stands and takes the frame properties it lacks. Sidebars, verses and images are added each under its own key. A node whose `@id` Rank Math already has is filled, never repeated.

### Code and tests
- New file `inc/schema-graph.php`. `inc/schema.php` calls `murtadd_schema_complete_graph()` from `murtadd_structured_data_node()`.
- New `tests/SchemaGraphTest.php` renders sample views and checks that each graph parses, that every `@id` is unique and that each type has the properties it needs. Two older tests now check that the main node and the trail lead the graph, since the frame follows them.

## 1.48.0 (2026-11-03)

Addresses without verse numbers, with 301s from the old ones.

### Renamed
- `/doubts/quran-4-34-wife-beating/` is now `/doubts/quran-wife-beating-verse/`.
- `/rebuttals/quran-4-34-in-context/` is now `/rebuttals/quran-wife-beating-verse-in-context/`.
- The titles keep "Qur'an 4:34". The owner's rule of 2026-11-03: an address names its subject, and the verse number stays in the title, the heading and the description.

### How a live site moves
- The seeder never touches a post it has made, so a slug changed in the seed data would never reach a live site, and the seeder would then add a second post at the new slug. The new `inc/slug-renames.php` closes that gap. `murtadd_rename_seeded_slugs()` runs once per change to its map (on `init`, before setup) and renames the existing post in place: ID, content, edits, comments and the doubt-rebuttal pointers carry over. The new slug inherits the old one's record in `murtadd_seeded_slugs`, so the seeder adopts the renamed post, and a post an editor deleted stays deleted.
- `murtadd_redirect_renamed_slugs()` answers each old address with a 301 to the post's permalink. It reads the map in the same file, never WordPress's `_wp_old_slug`, so it holds through later updates. It runs only on a 404. Filter: `murtadd_slug_renames`.
- A rename counts only when the post ends up at exactly the new slug. If `wp_update_post()` fails, or WordPress hands out a `-2` suffix, the new slug is left out of `murtadd_seeded_slugs` and the run is retried on the next request. Until then the old address still serves the post, the new one sends a 302 to it, and the seeder skips the new slug (`murtadd_slug_rename_pending()`), so it never adds a second copy.

### Links
- The seed data (`doubts.json`, `rebuttals.json`, the three guides that link the pair) uses the new slugs. A guide already on a site keeps its old links, and they redirect.
- `inc/data/network-links.json` takes the current addresses on every sister site, and is the same file in all seven themes.
- Tests: `tests/SlugRenameTest.php` checks that the old paths resolve, that a live post is renamed once and adopted, that a deleted post is not brought back, and that a failed rename records nothing and succeeds on the retry.

## 1.47.0 (2026-11-03)

Google's SEO Starter Guide, applied to the whole theme.

### Titles
- Every title tag reads `<page title> | <site name>` and stays under 60 characters. Before this release the theme set no title rule, and WordPress printed "Title – Site name" at any length. The builder is `murtadd_document_title()` in the new `inc/seo-title.php`.
- With Rank Math active, `rank_math/frontend/title` runs the same builder. The two guides seeded with a bare `rank_math_title` no longer print without the site name.
- `inc/data/seo-titles.json` holds a page part for 3 pages: the two guides whose titles run past the 45 characters left beside " | murtadd.org", and the doubt "Women as witnesses", which shared its title with a rebuttal. The file is read at render time, so existing sites get it with no migration. A long title not in the file is cut at a word.
- The seeder no longer writes `rank_math_title`, and `seo_title` is gone from `guides.json`.

### Structured data
- The owner keeps all schema.org markup, whether Google lists a rich result for it or not, because it serves generative, answer and AI search (GEO, AEO, AIO). Decided on 2026-11-03. A doubt stays a `QAPage`, the FAQ page and the doubt category archives keep their `FAQPage`, and the front page `WebSite` keeps its `SearchAction`. With Rank Math the theme removes nothing from its graph, and adds a node only where the graph has none of its family, so no graph prints twice.
- Every rebuttal and fatwa entry Article carries `image` (the featured image, else the generated card) and `mainEntityOfPage`. The author Person carries a `url`: the About page, else the home page.
- With Rank Math, its Article gains the theme's image when it has none, and its author gains the theme's author url when it has none, on the embedded author or on the Person node it points to.

### Other
- Archives (taxonomy, post type, posts page, and their paged views) print `<link rel="canonical">` when Rank Math is off. Core prints one only on single views.
- Descriptions stop at 160 characters, cut at a word. Each doubt category archive has its own description, built from the term's description; the four used to share the doubt archive's.
- An image sitemap at `/murtadd-image-sitemap.xml` lists every published entry with its featured and attached images, read in batches of 200 with the batch's meta and featured images loaded in one query each. robots.txt names it. Rank Math's sitemap lists images itself, so with its sitemap module on the theme's stands down.
- Two description strings lost their em dashes.
- Title and description cuts count characters with a `/u` pattern, so they never split a UTF-8 character and work without mbstring.
- Tests: `tests/StructuredDataTest.php` and `tests/TitleTest.php` are new; `tests/FaqSchemaTest.php` stays. `TitleTest` checks every seeded title against the budget and for duplicates.

### Existing sites
- Nothing to run. Titles, schema, canonicals and the sitemap are computed on each request. The stored `rank_math_title` on the two guides stays in the database and is overridden.

## 1.46.0 (2026-11-03)

- Until the Linked sites options are saved, the starting-point card links to https://compelling-evidence.com. An address saved as empty still hides it.

### Added
- A "Not sure where to start?" card on the home page and the Start Here page. Its button, "Find your starting point", opens the Compelling Evidence persona quiz at `<ce_base_url>/quiz/?from=murtadd` in the same tab. The only query argument is `from=murtadd`.
- A "Starting-point card" switch on the Linked sites tab (`murtadd_cross_links[show_quiz_card]`, on by default). The card reuses the evidential case base URL, so clearing that URL hides it too.
- The card is `template-parts/cards/card-quiz.php`, the address comes from `murtadd_quiz_url()` in `inc/template-tags.php`, and its styles sit in `assets/css/main.css` and `main.min.css`. `tests/QuizCardTest.php` covers the address, the switch and the markup.

## 1.45.2 (2026-11-02)

### Changed (wording)
- The seed copy in `inc/data/seed/` (doubts, rebuttals and guides) follows the owner's writing style. About 40 sentences that said what something is not before saying what it is now state the claim alone. Four rhetorical uses of "nobody" read "no one", "showcase" and "boast" give way to plain words, and two runs of sentences with the same opening are varied. Facts, figures, citations, links and quotations are unchanged.

### Existing sites
- The seeder never rewrites an entry that exists, so the new wording reaches new installs only. On a live site, paste a revised entry from the seed files by hand if you want it.

## 1.45.1 (2026-11-01)

### Fixed (Security)
- The "Move selected to Trash" button stays off while a scan runs. Ticking boxes during the scan no longer turns it on; it comes on when the scan ends.
- Every spam pattern carries the `i` and `u` flags, so capital Cyrillic ("КАЗИНО") is caught on a server without mbstring. `mb_strtolower()` is still used when it exists.
- Folding a past day's tally row deletes it only if it still holds the value read. A hit that lands in between is kept and folded on a later call. The report shows 30 days including today, not 31.
- Failed logins older than 24 hours are ignored in the admin notice and the report. A row whose first failure is more than a day old starts a new count.
- The `.htaccess` state reads "written" only when `insert_with_markers()` returned true, and "unavailable" otherwise.
- Starter content is exempt from the spam gate and the scan only when it carries the `_murtadd_seeded` meta, or during the theme's own seeding run (`$GLOBALS['murtadd_seeding']`) for a post that carries it. A matching title or slug no longer exempts anything, so a new post at the slug of a deleted seeded post is checked like any other. The seeders write the meta through `meta_input`. `murtadd_sec_backfill_seed_marker()` marks the starter content seeded before this release once, on `admin_init`.
- Private posts are no longer moved to Pending. Only `publish` and `future` count as public; a private post that reads as spam is logged as `flagged-private`.
- WP-CLI counts as publishing from outside the editor, as XML-RPC and header-login REST do. The theme's seeders stay exempt through the seed marker.
- Spam moved to the Trash also answers 410 at its query permalink, `/?p=ID`.
- `php tests/security-detector-test.php` fails with exit code 1 when a seed or content file it reads is missing or is not valid JSON.
- `inc/hardening.php` reads the XML-RPC switch through `murtadd_sec_on()`, so `MURTADD_SECURITY_LOCK` set to false turns the RSD link, the pingback header and the method filters back on as well.

### Docs
- `docs/ssot.md` lists the `login_tagline` and `login_privacy` keys of `murtadd_security`.

## 1.45.0 (2026-11-01)

### Fixed (Security)
- Security counters (refused XML-RPC, forged Jetpack, failed logins) now write one small upsert row per hit (`murtadd_security_tally_{key}_{Ymd}`), folded into `murtadd_security_counts` once a day, instead of rewriting the option on every blocked request. Moving spam to the Trash no longer runs the spam gate, which logged a "flagged-draft" line per trashed post and pushed real entries out of the capped log.

### Added (Security: remote-publishing lockdown and spam clean-up)
Ported from the sister theme Abrahamic, written after the October 2026 attack on a sister site: password guessing through xmlrpc.php under forged Jetpack user agents, then a casino post every 18 to 20 minutes through wp.newPost. `inc/security.php`, `inc/security-detector.php`, `assets/js/security.js`, `assets/css/security.css` and their `.min` twins. All settings sit on the existing Security tab (option `murtadd_security`), on by default.
- XML-RPC off now answers 403 before WordPress parses the call, with daily counters (all requests, forged Jetpack agents). The one existing "Switch XML-RPC off" option also keeps a "Block xmlrpc.php" section in `.htaccess` on Apache (Apache 2.4 and 2.2 rules), checked at most hourly on `admin_init`, re-synced on save and on `after_switch_theme`, removed on `switch_theme` or when switched off. The tab says when the file cannot be written. The marker name is shared with the sister themes.
- Application passwords off. REST writes while logged in only from a cookie session with a valid `wp_rest` nonce; reads, visitors and the contact form are unchanged.
- Passwords sent through XML-RPC are refused, counted and logged, with an admin notice. Failed logins are counted by account name; ten in a day on a real account raise a notice.
- Spam gate: a post, page, doubt, rebuttal, fatwa, letter or guide that reads as gambling spam, or is published from outside the editor, is saved as Pending and logged. Seeded content (`murtadd_seeded_slugs`, the activation pages and the seed files) is exempt.
- Tools: batch scan and move to Trash, 410 Gone for trashed spam (through a new `murtadd_gone_match` filter in `inc/gone.php`), empty spam categories deleted on request only, revoke application passwords, log out everyone else, reports and a capped security log.
- Emergency switch: `define( 'MURTADD_SECURITY_LOCK', false );` in `wp-config.php` turns the XML-RPC, application password and REST locks off.

### Tests
- `tests/SecurityTest.php`: the gate, the REST lock, the `.htaccess` sync and the 410 match.
- `php tests/security-detector-test.php`: zero false positives over every seed doubt, rebuttal, guide, page, topic and glossary entry.

## 1.43.3 (2026-10-29)

### Changed (seed data)
- The default terms are JSON in `inc/data/seed/`, like the rest of the seed data: the five schools (`schools.json`, was `murtadd_seed_schools()`), the four doubt categories with their descriptions (`doubt-categories.json`, was `murtadd_seed_doubt_categories()`) and the six default topics (`default-topics.json`, was `murtadd_seed_topics()`, whose names were built from the slugs with `ucwords()`; the file spells out the same names).
- A file that cannot be read, or a malformed entry, now leaves the "seeded" flag unset, so the terms are made on a later load instead of never.
- Checked against the old code with stubbed WordPress calls: the same terms, names, descriptions and options. `SeedDataTest` covers the three new files. The PHPUnit suite was not run here.

## 1.43.2 (2026-10-29)

### Changed (wording)
- The guide The Islamic Dilemma: A Fair Guide for Doubters (`islamic-dilemma`, `inc/data/seed/guides.json`) now reads "it is not caught by either claim of the Islamic dilemma", the term the sister sites use.
- `FARUQI.md` sets out the Faruqian core, al-tawḥīd as al-Fārūqī set it out in *Al Tawhid: Its Implications for Thought and Life*, which every site in the network rests on. `CLAUDE.md` points contributors to it first.

### Existing sites
- The guide seeder never rewrites a guide that exists, so the new wording reaches new installs only. On murtadd.org, edit the guide by hand: in the paragraph that ends "it is not caught by either … of the Islamic dilemma", replace the word after "either" with "claim".

## 1.43.1 (2026-10-27)

### Removed (open letters)
- The open letters 1.43.0 added are gone. The owner did not ask for them. Removed: `inc/data/seed/letters.json`, `murtadd_seed_letters()`, `murtadd_seed_letter_posts()`, the `letters` count in the seeder's report and the activation notice, the letter kind (`_murtadd_letter_kind`, the Kind meta box, the open-letter frame on the single view, "Open letter" in the dateline), and the open-letter tests in `tests/SeedTest.php`. Letters are no longer seeded, as before 1.43.0. The Letters post type, its templates and `letter.css` are unchanged.
- Copy: the About page and the Letters archive no longer mention open letters. The About paragraph on letters is back to its 1.42 wording. `docs/ssot.md` matches.

### Existing sites
- `murtadd_retire_open_letters()` (on `admin_init`) moves each of the four seeded open letters back to draft, only when the seeder recorded its slug in `murtadd_seeded_slugs`, it is still published, and its body still matches what 1.43.0 seeded (an md5 of the stored markup after `murtadd_normalise_markup()`, with each link's scheme and host dropped). A letter edited in any way stays as it is. Nothing is deleted. The flag `murtadd_open_letters_retired` is set once every write has landed; a failed write is retried on the next admin request.

### Tests
- `tests/PageCopyTest.php` (+6): the recorded hashes match the 1.43.0 bodies at any host (`tests/fixtures/open-letters-1.43.json`); only unedited letters are drafted, and an edited body or link is kept; a slug the seeder did not record is skipped; the pass is idempotent; a failed write is retried; the hook is registered.
- `tests/SeedTest.php`: the seeder creates no letters again.

## 1.43.0 (2026-10-26)

- Prose revised to the house style.
- No named helplines. Specific Malaysian helpline names and numbers are removed from the doubts, the Is Islam False guide and the pages; readers are pointed to local emergency services, a helpline in their own country and findahelpline.com, as the Where to Find Support guide does.

### Added (guide: Is Islam false?)
- `/guides/is-islam-false/`, "Is Islam False? A Fair Guide for Doubters" (`inc/data/seed/guides.json`, Rank Math focus keyword "is Islam false" and SEO title). A care-first frame for the question, with a short summary of each angle (born into it, the Islamic dilemma, scientific miracles, hadith, morals, suffering, disagreement, hurt, the echo chamber) that links out to the page owning it rather than repeating it, and to the evidence article at `https://compelling-evidence.com/articles/is-islam-false/`. Safety and helpline guidance up front and on leaving. Hadith checked on shamela.ws (Muslim 132, al-Bukhari 1385); Qur'an 2:111, 2:170, 2:256, 3:190, 4:82, 17:36, 39:53 checked against api.quran.com. No existing page owned the question, so nothing was retitled.
- `tests/GuidesTest.php`: the guide count bound is now 9 to 12.

### Added (laʿnat Allāh mark)
- `[murtadd_lanah]` (`inc/lanah.php`): لعنة الله, "the curse of God", set after the name of Paul of Tarsus as calligraphy. `.murtadd-lanah` (`assets/css/main.css` and `main.min.css`) draws `assets/images/lanat-allah.svg` (copied from injil.help) as a mask in `--murtadd-accent-strike`, the palette's red; light only, with no dark-mode rule, per the Exclusions; `CanvasText` in forced-colours mode. The words "laʿnat Allāh, the curse of God" stay inside, visually hidden, for screen readers, search and a copy and paste, and show as written where the browser cannot draw a mask. The contextual-link engine skips `.murtadd-lanah`.
- No placement. The site is care-first and no seeded doubt, rebuttal, page or glossary entry discusses Paul, so nothing uses the shortcode. It is for the owner to place by hand, only where the text gives the site's own verdict on Paul, never in titles, headings, excerpts, descriptions, menus, alt text, structured data or quotations.
- Font licence: the calligraphy is drawn from the outlines of Dubidam Arabic (NamelaType), whose metadata names a free personal-use licence. A web licence is the site owner's to hold.

### Added (cross-links with Compelling Evidence)
- Counterpart switch. Theme Options → Cross-links → "Show the counterpart link" (`murtadd_cross_links[show_counterpart]`, on by default) turns the "Read it on Compelling Evidence" aside off on every doubt and rebuttal without clearing the base URL. The aside still renders on both single types and links to `<ce_base_url>/articles/<ce_slug>/` with `rel="noopener"`.
- ce_slug backfill. `murtadd_backfill_ce_slugs()` (on `admin_init`) writes the seed data's `ce_slug` into `_murtadd_ce_slug` on posts the seeder created (`murtadd_seeded_slugs`), only where the meta is empty, so a counterpart added to the seed data reaches existing installs without touching an editor's value. It records a hash of the mapping in `murtadd_ce_slug_backfill` and does nothing until the mapping changes.
- Every `ce_slug` in the seed data was checked against the Compelling Evidence article batches: all exist. The six entries without one (sects, the movement, the dare, music) have no clearly matching article and stay unmapped. Compelling Evidence now links back from each mapped article (its `inc/data/murtadd-counterparts.json`).
- Tests: `CeSlugBackfillTest`, and counterpart rendering, switch and sanitiser tests in `CounterpartTest`.

### Changed (login screen)
- Rebuilt login screen, in line with the sister themes. A green brand panel (the wordmark, a line of text, a soft gradient and ring) sits beside the form on wide screens and becomes a rounded band above it on phones. The form is a rounded card with 48px rounded inputs, pill buttons, a pill show-password toggle and accessible focus rings in the accent. Every screen wp-login.php serves uses it: log in, lost password, reset password, registration. The interim (session expired) login hides the panel.
- Notices: the owner's note, information, success and error messages are rounded cards with a coloured dot. Errors are tinted in the strike red, and core's flagged fields take a red border.
- Privacy note under the log-in, lost-password and registration forms (Theme Options → Security → Login page, on by default). It is always the last item in the card.
- New setting: "Line on the brand panel" (plain text, up to 160 characters). When it is empty, the site tagline is used.
- The links under the card are pills, and the language switcher is styled to match. Colours still come from tokens.css and the Colours tab through `wp_add_inline_style`. The wordmark's `logo.css` is now enqueued on the login screen.
- Still light only, per the Exclusions in docs/ssot.md: the screen declares `color-scheme: light`, so a device set to dark gets the same ivory and green screen. The hide-login address keeps working, because the screen is styled only through core's login hooks and builds no login URL of its own.

### Fixed (content review, High findings)
- The monkeys report (`were-monkeys-stoned-for-adultery`, doubt `hadith-contain-inhumane-things`): 'Amr ibn Maymun is a Successor who lived through the Jahiliyya, not a Companion, so the report is *maqtu'*, not *mawquf*. Cited as al-Bukhari 3849. New glossary term `maqtu'`.
- The first glance (`the-head-cover-and-modesty`): the source was al-Bukhari 2285, an unrelated hadith. Now Abu Dawud 2149 and al-Tirmidhi 2777 (al-Albani: hasan; al-Tirmidhi: gharib).
- The challenge verses (`the-challenge`): the order now runs from the whole book (17:88, 52:34) to ten suras (11:13) to one (10:38, 2:23).
- Qur'an 4:34 (`quran-4-34-in-context`): the dead bismikaallahuma.org source is removed; Muslim 1218 (*ghayr mubarrih*) replaces it. "a English" corrected.
- Guardian compulsion (`marriage-requires-consent`, `married-off-without-consent`, `the-age-of-aisha`): *ijbar* is stated as the Maliki, Shafi'i and better-known Hanbali position, with the Hanafi and Ibn Taymiyya dissent, after Ibn Rushd's *Bidayat al-Mujtahid*. Khansa bint Khidam is identified as previously married (al-Bukhari 5138); the virgin case is Ibn Majah 1875 / Abu Dawud 2096. Mixed USC-MSA numbers replaced.
- Women's testimony (`women-as-witnesses`, `womens-testimony-half`): the majority did not accept women's testimony in *hudud*; the entries now concede this instead of saying 2:282 extends to it.
- Morality police (`modesty-and-the-morality-police`): the classical *hisba* office and modern Sunni bodies are acknowledged; the sectarian line is gone.
- Tone: the fear doubt and the Irtidad page no longer read fear as attachment or promise that "nobody is coming for you"; they acknowledge real danger and point to help. The credential entries no longer say a person who left "never met Islam".
- Seeding never overwrites, so these corrections reach new installs; an existing site keeps its posts until an editor updates them.

### Added (content)
- Nine doubts: `if-it-was-all-written`, `why-so-much-suffering`, `born-into-it`, `verses-that-were-cancelled`, `the-music-i-love`, `written-down-centuries-later`, `alone-on-the-other-side` (Identity), `can-i-come-back` (Identity), `doubting-through-ramadan` (Emotional).
- Eight rebuttals: `qadar-and-the-charge-of-fatalism`, `the-argument-from-evil`, `why-this-religion-and-not-another`, `abrogation-and-the-edited-book`, `music-images-and-the-schools`, `return-after-leaving`, `hadith-and-the-two-centuries-gap`, `finite-sins-and-the-fire`. Each is paired with its companion-site article through `ce_slug` where one exists, and compresses what that article argues.
- Ten Emotional and Identity doubts, written care-first: `my-family-will-not-let-me-stop`, `my-spouse-does-not-know`, `i-stopped-praying-and-feel-guilty`, `i-cannot-bear-to-disappoint-my-parents`, `doubts-after-a-death`, `hurt-by-a-religious-teacher` (Emotional); `the-community-let-me-down-as-a-convert`, `i-feel-like-a-hypocrite-at-the-mosque`, `how-do-i-raise-my-children`, `what-the-law-says-in-malaysia` (Identity). Each points at an existing rebuttal through `related`, except where a new one was needed. Every doubt touching danger, abuse, self-harm or crisis carries a safety line and helpline guidance. Counterparts: `social-cost-of-leaving`, `the-dual-life` (two), `religious-trauma`, `apostasy-and-freedom`. 14 Emotional and Identity doubts became 24; 38 doubts, 47 rebuttals.
- Two rebuttals: `doubt-is-not-hypocrisy` (the hypocrite is defined by knowing deception, 63:1 and al-Bukhari 33; Hanzala, Muslim 2750; "that is clear faith", Muslim 132; 2:260; 49:14) and `leaving-islam-under-malaysian-law` (the claim that leaving is punished by death, answered from Articles 3, 11 and 121(1A), Act 355's sentencing cap, the Negeri Sembilan and Perlis procedures, the unapplied Kelantan and Terengganu provisions, and *Soon Singh*, *Lina Joy*, *Indira Gandhi* and *Rosliza*). It describes law, gives no advice to evade it, and points the reader elsewhere to his own jurisdiction. Hadith checked on shamela.ws and verses on api.quran.com.

### Added (contact form, pages, glossary, letters)
- Contact form (`inc/contact.php`, shortcode `[murtadd_contact]`, `assets/css/contact.css`, `assets/js/contact.js`, each with a `.min` twin). Name and email optional, message required. A nonce, a honeypot and a per-connection limit of 3 an hour, kept in a transient keyed by an HMAC of the IP address, so no address is stored. Every field is sanitised and capped, and the email field cannot inject a header. Sent with `wp_mail()` to the administration email, or to the new **Contact form recipient** on the Content tab (`murtadd_content_display[contact_recipient]`). Success and error notices; the reader's words survive an error. Works without JavaScript, which only stops a double send. Light only, pill button, rounded fields. No address is published anywhere.
- Contact page rewritten around the form, care-first: a reader in danger is sent to local emergency services or a helpline before anything else, and the page says what happens to a message.
- Privacy page written from what the theme does: no analytics (the reading time is computed on the server), self-hosted fonts, share and search, the contact form and what it sends and keeps, comments, cookies, Rank Math, and the host's server logs in general terms. The "Site owner" note is gone, and nothing on the page needs an operator's name.
- About page expanded to about 700 words from the site's stated purpose: who it is for, the four kinds of doubt, the two kinds of letter, where to begin, how it is written, what it does not do, corrections. It makes no claim about people or credentials.
- Existing sites: `murtadd_retire_placeholder_copy()` now also replaces the Contact and Privacy copy 1.41.0 to 1.43.0 seeded (the pages with the owner's HTML-comment note), matched by an md5 of the stored markup after `murtadd_normalise_markup()`, so a page converted to blocks still matches and any edit, even removing the note, does not. `murtadd_placeholder_copy_retired` now records a version (2); a site at 1 runs the pass once more.
- Glossary: 50 new terms (92 in all), from words the doubts, rebuttals and pages use: the schools of law and creed, the hadith collections, grades and genres, places and rites, *hisbah* and the *muhtasib*, *ijbar*, *ma'ruf*, *fitra*, *la darar wa la dirar*, *ghayr mubarrih*. Terms that appear only in Emotional or Identity doubts (*iftar*, Ramadan, *deen*) are left out, since those pages carry no definitions. Ibn Majah 2340 (al-Albani: sahih), Muslim 1218, and al-Bukhari 1385 and 5590 were checked against the Shamela editions.
- Open letters from the site (`inc/data/seed/letters.json`, loaded by `murtadd_seed_letters()`, inserted by `murtadd_seed_letter_posts()`): *To a parent whose child has stopped believing*, *To someone who has just left*, *To a convert who feels let down*, *To someone afraid to say it out loud*. Each is signed by the site and carries an editor's note saying it is an open letter from the site. No reader is invented. A new letter kind, `_murtadd_letter_kind` = `open` (meta box: Kind), changes the frame on the single view and adds "Open letter" to the dateline. Seeded like everything else: recorded in `murtadd_seeded_slugs`, never overwritten, never resurrected.

### Added (long-form guides)
- Guides post type (`murtadd_guide`, `inc/cpt-guide.php`) at `/guides/{slug}/`, index at `/guides/`. Guides are evergreen reference of 1,500 words and more, and the sister sites link to a fixed address, so they get their own type and skip the blog's permalink structure. Singles render through `single.php`, the index through `archive.php`; topics are the shared `murtadd_topic` terms. The rules reach sites already stamped 1.43.0 because `murtadd_guide_rewrite_once()` (init, 98) clears `murtadd_rewrite_version` once (flag `murtadd_guide_rules`) and the existing flusher at init 99 rewrites the full rule set.
- Eleven guides in `inc/data/seed/guides.json`: `islamic-dilemma` (at `/guides/islamic-dilemma/`, linked from the six sister sites, with the network cross-link block), `what-is-apostasy`, `the-apostasy-penalty`, `how-to-assess-a-doubt`, `hadith-grading-explained`, `reading-the-quran-in-context`, `doubt-and-the-inner-life`, `supporting-someone-who-doubts`, `where-to-find-support`, `leaving-and-the-law`, `coming-back-tawbah`. Hadith and classical texts are cited with shamela.ws book and page links; Qur'an citations were checked against api.quran.com. No guide gives a verdict on Paul of Tarsus, so none carries `[murtadd_lanah]`.
- Loader and seeder (`inc/seed-guides.php`): `murtadd_seed_guides()` validates the file all or nothing and caches it; `murtadd_seed_guide_posts()` never overwrites, adopts an existing post, records every slug under `murtadd_guide` in `murtadd_seeded_slugs` and never recreates a deleted guide. `murtadd_maybe_seed_guides()` runs it on `admin_init` once per change to the slug list (`murtadd_guides_seeded`). The excerpt is the meta description (and fills Rank Math's when empty); the Islamic dilemma guide also carries `rank_math_focus_keyword` and `rank_math_title`.

### Tests
- `tests/ContactTest.php` (new, 17): mailing, optional fields, nonce, honeypot, rate limit across connections, only a keyed hash stored, sanitising and caps, header injection, refused messages not counted, mail failure, recipient override and its sanitiser, markup, notices, page copy, assets.
- `tests/PageCopyTest.php`: Contact and Privacy need no operator; About within bounds; the 1.41.0 Contact and Privacy copy is replaced when unedited (block-converted included) and kept when edited; the pass is idempotent; the recorded hashes match the shipped copy (`tests/fixtures/pages-1.41.json`).
- `tests/SeedTest.php`: open letters are seeded once, marked open, dated, signed, never resurrected, never written over an editor's letter, and their links resolve.
- `tests/LoginTest.php` (+3): the brand panel escapes its line, falls back to the tagline, adds no second link home and goes away with the switch; the privacy note is on all three forms and can be switched off; the stylesheet has pills and focus rings, stays light, and its `.min` twin is current.
- `tests/GuidesTest.php` (new, 13): count, length, excerpts, the Islamic dilemma route, keyword density and network links, one rewrite flush, internal links resolve, topics exist, idempotent seeding, no resurrection, adoption, bad data.

## 1.42.1 — 2026-10-26
Security hardening. The starter content is data again, not code: no seeded article or page is executed as PHP to be loaded. Nothing that is seeded changes.

### Changed
- **Seed data is JSON.** The topics, rebuttals, doubts and page copy that lived as PHP arrays and strings in `inc/seed-data.php` (some 1,200 lines) are now `inc/data/seed/topics.json`, `rebuttals.json`, `doubts.json` and `pages.json`. `inc/seed-data.php` keeps only the loaders, with the same names and return shapes as before (`murtadd_starter_topics()`, `murtadd_seed_rebuttals()`, `murtadd_seed_doubts()`, `murtadd_seed_page_bodies()`), so `inc/seed-content.php`, `inc/activation.php` and the tests are unchanged. Each file is read with `file_get_contents()`, decoded with `json_decode()` and cached for the request. The same change the sister theme Abrahamic made to its seed files.
- **Links in the page copy are tokens.** `pages.json` writes each internal link as `{{url:/path/}}`; `murtadd_seed_page_bodies()` resolves it with `esc_url( home_url() )` on each call, as the `home_url()` closure did before, so a site in a subdirectory still links correctly.
- **A broken seed file seeds nothing instead of failing.** A file that is missing, unreadable, not valid JSON, or not the expected shape (an entry without its slug, a page body that is not a string) loads as an empty array. Activation then skips the written page it cannot fill, so it is created with its copy on a later run instead of empty and then never overwritten.
- **Verified identical.** The old functions and the new loaders return byte-identical values (compared with `serialize()` under WordPress stubs, at three `home_url()` bases with `esc_url()` marked on every link), so pages, entries, the placeholder retirement and its md5 comparisons behave exactly as in 1.42.0.

### Tests
- `tests/SeedDataTest.php` (4 tests): the seed files decode and the data directory holds no PHP; the loaders return what the files hold; every `{{url:}}` token resolves through `home_url()`; a missing file or a malformed entry loads as nothing.

## 1.42.0 — 2026-10-26
Breadcrumbs, FAQ structured data, a glossary of terms, and the tooling to test the theme in CI. The settings screen takes the name the other themes of the network use: Theme Options.

### Added (search engines)
- **Breadcrumbs:** a visible trail above entries, pages and archives (doubt through its category, rebuttal through its topic, fatwa through its school, letter, page parents) and the BreadcrumbList that mirrors it. Switch on Theme Options → Content display (on by default). With Rank Math's breadcrumbs switched on, Rank Math's trail and BreadcrumbList are used instead. Styles in `assets/css/breadcrumbs.css` with its `.min` twin.
- **FAQPage structured data** on /faq/ (from its question headings and the answers beneath them) and on doubt-category archives (each doubt's statement and short response). The Emotional and Identity categories get none: they are written care-first, not as a question set. `tests/FaqSchemaTest.php`.

### Added (Glossary of terms)
- **Glossary of terms.** The first mention of an Arabic or Malay term on an entry (irtidad, riddah, nafaqah, mahr, 'ayb, tudung, hudud, nushuz, i'jaz, dhimma, jizya and some thirty more) carries a short definition and its source, shown on hover, keyboard focus or tap. Each definition says what the word means in the sense the entries use it, never what a ruling is, and cites a work the seed already cites or the entry that explains it. Data in `inc/data/glossary.json`; engine in `inc/glossary.php`.
- **Where it applies:** the_content (21, after the contextual links), the doubt short response and the fatwa summary, once per term per page across all three. Never inside a link, heading, quotation, verse, the sources panel, the disclaimer or a button; a mention the text already glosses in parentheses is left as written. Emotional and Identity doubts get none.
- **Accessible and still:** a `<button>` with `aria-describedby` and a `role="tooltip"` definition laid over the text, so opening it never moves a line. Hover and focus need no script; `assets/js/glossary.js` adds tap to open and close, Escape to dismiss, and keeps the box inside the viewport. `assets/css/glossary.css` and the script, with their `.min` twins, load only on entries that mention a term.
- **Switch:** Appearance → Theme Options → Content display, "Glossary of terms" (on by default).

### Tests
- `tests/GlossaryTest.php` (19 tests): data complete and in house style; every term used in the seed; every "(this site)" source names a real entry; first mention only; accessible markup with unique ids; skip regions; self-glossed mentions; apostrophe forms and capitals; whole words; one definition per entry across render paths; queried entry, feeds, the switch and the care-first doubts; assets only where a term appears; the setting's sanitiser; the `.min` twins. Mutation-checked: removing the care-first guard, the once-per-page record, the gloss skip, the skip regions, the queried-entry check or the malformed-UTF-8 fallback each fails the suite.

### Changed (admin and tooling)
- **No inline styles in the admin.** The ten `style` attributes in `inc/settings-page.php` and the gaps widget in `inc/dashboard.php` are classes in `assets/css/admin.css` (`murtadd-gaps-none`, `murtadd-gaps-label`, `murtadd-gaps-list`, `murtadd-admin-note`, `murtadd-admin-spaced`, with the existing `murtadd-admin-table` and `murtadd-status-missing`), scoped so they still win over core admin CSS. The dashboard loads `admin.css` for the widget. Rendered against WordPress 6.6.2's admin CSS, every element computes as before.
- **The long-form script's words are translatable.** "Reading progress", "On this page" and "Back to top" in `assets/js/longform.js` come from `wp_localize_script()` (`murtaddLongform`), with the English kept as a fallback, and are in `languages/murtadd.pot`.
- **The block editor shows the front end's type.** `add_editor_style()` loads `tokens.css` and a new `assets/css/editor.css` into the editor canvas: ivory ground, Source Serif body at 17px/1.75, the green link, the serif and sans headings, the tinted quotation and the Arabic stack with right-to-left verse layout. The Qur'an face stays front-end only, because the editor shows verse text before `inc/quran-text.php` fits it.
- **`.gitignore`.** Test caches, `node_modules/`, `composer.lock` and Composer's `vendor/` are ignored; the vendored `vendor/parsedown/` still ships. The committed `.phpunit.result.cache` is removed from the repository.
- **Composer and CI.** `composer.json` (development only: PHPUnit) with `composer lint` and `composer test`, and `.github/workflows/checks.yml`, which runs the PHP syntax check and the PHPUnit suite on PHP 8.1 and 8.3 for every pull request and every push to main.

### Changed
- **The settings screen is called Theme Options** (Appearance → Theme Options), as in the other themes of the network. Its address (`themes.php?page=murtadd`) and its tabs are unchanged, so saved links keep working; the docs, notices and comments name it accordingly.

### Fixed
- **Glossary:** a two-word term (usul al-fiqh, ahl al-fatrah, fard al-'ayn) written with a non-breaking space, a line break or a double space is now defined; it was matched and then dropped. A definition added from text the stored entry does not hold (a synced pattern, a shortcode) now loads the glossary stylesheet and script, in the footer, instead of showing a bare button.
- **Structured data:** breadcrumb names and FAQ questions and answers are plain text, with entities decoded (`Don’t`, `Law & state`), not `Don&#8217;t` or `Law &amp; state`.
- **Breadcrumbs with Rank Math:** Rank Math's trail is printed as a paragraph inside the theme's `<nav>`, so the page has one breadcrumb landmark, not one nested in another.
- **Private login address:** a personal-data confirmation email now links to `wp-login.php` with the request's key, whatever the permalink structure. Without a closing slash, or without pretty permalinks, it carried the private address. `HardeningTest::test_confirmation_email_never_reveals_the_address`.

### Not in this release
- Speakable markup (the third search-engine item in the gap list) was not started; it remains on the list.

## 1.41.0 — 2026-10-26
Hardening, Rank Math, upkeep pages, written pages, and the Qur'an face. The placeholders are retired. Activation published five pages reading "Placeholder. Replace this text." and two lorem-ipsum letters, all public the moment the theme was switched on, and /irtidad/ is both the second route from Start Here and the target of the legacy redirects. Every page now ships with its copy written, and nothing the theme seeds says it is a placeholder.

### Added
- **Security tab** (`murtadd_security`, `inc/hardening.php`). The site at this domain was compromised in August 2024; the defaults now close what WordPress leaves open, each behind its own switch.
  - **Author names kept private** (on): the REST user list, `?author=` addresses and author archives (301 to the home page), and the users sitemap are closed. Feeds and oEmbed name the author from the Profiles tab, or the site. wp-admin keeps the real names.
  - **XML-RPC off** (on): no method answers, and the `X-Pingback` header and RSD link are removed.
  - **Security headers** (on): `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options` and `Permissions-Policy` on every front-end response. A header the server already sends is not sent twice. Filter: `murtadd_security_headers`.
- **Private login address** (`inc/hide-login.php`), a port of the WPS Hide Login request handling. Off until an address is saved. A reserved, malformed or page-colliding address is refused and the previous one kept. `define( 'MURTADD_HIDE_LOGIN', false );` in `wp-config.php` turns it off whatever is saved. It stands down while the WPS Hide Login plugin is active.
- **Rank Math compatibility** (`inc/rank-math.php`). With Rank Math active, the page used to carry two descriptions, two Open Graph blocks and two JSON-LD graphs, and the docs asked the owner to switch the theme's tags off by hand. Now the meta tags stand down by themselves and the page carries one graph, Rank Math's. A theme node is added only when Rank Math's graph has no node of its family, and otherwise fills empty fields without overwriting any: a doubt adds its QAPage; a rebuttal's Article gains its Claim and sources; a fatwa entry's Article gains its subject and primary source. An empty Rank Math description is filled from the content model, and search results and 404s stay noindex. With Rank Math's Schema module off, the theme prints its own graph as before.

### Changed
- **`inc/schema.php` builds the graph apart from printing it.** `murtadd_structured_data_node()` returns the node; `murtadd_structured_data()` prints it unless Rank Math is printing structured data.

### Added (Upkeep)
- **Upkeep tab** (`murtadd_upkeep`) with **Removed for good (410)**. Addresses that never belonged to this site, such as spam pages left by the 2024 compromise, are answered `410 Gone` with `noindex` and a branded page (`410.php`, built from the 404's classes), so search engines drop them instead of returning. One per line, exact or a prefix ending in `*`. It runs only on a 404, and after the legacy redirects, so a live page or a recovered pre-2024 address is never retired. The list ships empty, because no spam path from the compromise survives in the record.
- **Maintenance mode** (Upkeep tab, off). Visitors get a branded "Back shortly" page with `503` and `Retry-After`, so search engines keep the pages; anyone who can change the theme's options sees the site, and the admin bar says maintenance is on. The login screen stays open.
- **Branded error pages** (Upkeep tab, on, `inc/maintenance.php`, `dropins/`). After a compromise, a bare "critical error" screen reads as the site being hacked again. WordPress updates, fatal PHP errors (`503` for an upload in progress, `500` otherwise) and database failures now show one calm page in the theme's colours and fonts. The theme writes the three drop-ins and their stylesheet into `wp-content` from wp-admin, refreshes them when the version, site name or addresses change, never overwrites a file it did not write, and removes its copies when switched off or when the theme changes. A table on the tab shows each file's state, with a button to write them now. The pages carry no inline style or script.
- **Branded login screen** (Security tab, on, `inc/login.php`, `assets/css/login.css`). The login screen now looks like the site: ivory ground, a white card with the accent on its upper edge, and the self-hosted Source Serif and Public Sans. The mark is the custom logo, then the Site Icon, then the theme's own mark. It links to the site rather than WordPress.org and carries the site name, and the accents follow the Colours tab. It covers every screen `wp-login.php` serves and works at the private login address. An optional plain-text note can be set to show above the form.

### Changed
- **`/irtidad/` written.** The two words and their root; what the classical law meant by apostasy, from the confessional-state framing and the conditions the jurists attached; what does not take a person out of Islam (a question, a verdict pronounced over oneself, a registry entry, the fear); the law as it stands across Muslim-majority states; and a closing word for the reader tonight. It links into `apostasy-and-the-classical-law`, `religion-by-registration`, `i-was-never-asked`, `afraid-of-what-happens-if-i-leave`, `what-leaving-actually-costs`, `the-hadith-about-leaving`, `the-death-threat-charge` and the Apostasy law topic. Every claim rests on a source the seed already cites.
- **`/about/` and `/faq/` written** from what `docs/ssot.md` says the site is and does: the four content types, the forensic register, no individuals named, Malaysia as home and not frame, no testimonials, no tracking. The FAQ answers only questions the docs answer, and its support answer reuses the struggling notice's wording and the Talian Kasih example from the seed.
- **`/contact/` written** for readers (corrections with sources, questions not yet answered, and do not wait for a reply in a crisis). It invents no address: an HTML comment, which does not render, tells the owner to add a form or an address.
- **`/privacy/` written** from what the theme demonstrably does: no analytics or tracking scripts, self-hosted fonts, share buttons as plain links, generated share images, on-site search kept out of search engines, WordPress's own comment storage and Gravatar avatars, no theme cookies. An HTML comment lists what the owner must add (host and server logs, plugins, legal basis, retention, a contact route).
- **Letters are no longer seeded.** `murtadd_seed_letters()` and `murtadd_seed_letter_posts()` are gone, the seeder's report drops its `letters` count, and the Setup tab counts doubts and rebuttals only.
- **The empty fatwa index says so.** With no published entry, `/fatwa/` shows that the index is in preparation, links to the rebuttals and to Irtidad, hides the filter form, and is `noindex`. The sidebar, the front-page footer, the search page and the 404 page leave the Fatwa link out until the first entry is published (`murtadd_fatwa_index_has_entries()`). No fatwa entry is invented to fill it.
- **Activation and Setup notices** now ask for a contact method and the Privacy details in place of "replace the placeholder copy".
- **WordPress coding standards on the new code:** the contextual-links pattern cache keys on `wp_json_encode()` in place of `serialize()`; the private login's post-password check unslashes the posted action before its exact comparison (deliberately not `sanitize_key()`, which would lowercase "POSTPASS" and pass it to the login handler); the core constant `WP_USE_THEMES` carries a documented exception to the prefix rule.

### Upgrading
- **`murtadd_retire_placeholder_copy()`** runs on `admin_init` until every write has landed (flag `murtadd_placeholder_copy_retired`). A page that still holds the exact placeholder text, compared as a reader sees it so that one opened and saved unchanged in the block editor still counts, gets its written copy. Each lorem-ipsum letter whose text still matches the seeded body goes back to draft. Any page or letter an editor has changed fails the comparison and is left exactly as it is. This is the one narrow exception to "never overwrite, never destroy", and `inc/activation.php` says so. A placeholder stored under another locale is matched against the placeholder as translated in every language installed on the site (`murtadd_legacy_placeholder_strings()` under `switch_to_locale()`), so only a genuine translation of the placeholder can match and no page an editor wrote is ever mistaken for it; a translation whose language has since been removed is left alone.

### Tests
- `tests/PageCopyTest.php` (15 tests): no seeded text is placeholder or lorem; every rendered page has copy of substance; house style (no em dash, no contraction, no "actually"); every link in the page copy leads to seeded content; Contact and Privacy carry owner notes and no invented address; a fresh install gets the written copy; retirement replaces only unedited pages, drafts only unedited letters, is idempotent, and does nothing on an empty site. Mutation-checked: removing either comparison guard, the letter status check, or restoring a placeholder each fails the suite.
- `tests/SeedTest.php` updated for the retired letters.

### Added (Qur'an face)
- **Qur'anic verses in KFGQPC HAFS Uthmanic Script**, the face all seven sister themes use for the Arabic of a verse and for nothing else. Token `--murtadd-font-quran` on a mapped `.murtadd-ayah:lang(ar)` and on a mapped Arabic rail verse (`data-quran-encoding="kfgqpc"`); every other Arabic run, a hadith or a term, takes a system Arabic stack (`--murtadd-font-arabic`). Verses are set right to left at line-height 2.2 with no letter-spacing. Not preloaded.
- **Served as WOFF2** (`assets/fonts/kfgqpc-hafs-uthmanic-script.woff2`, 107 KB), with its licence text beside it. The owner chose this on 2026-10-26, accepting that the KFGQPC licence forbids modifying the font; the conversion keeps every glyph, the character map and the OpenType layout, and drops the digital signature.
- **`inc/quran-text.php`** maps verse text in the Tanzil encoding to the face's own as it renders (sukun U+0652 to U+06E1, rounded zero U+06DF to U+0652) and drops ornate brackets round an ayah number, which the face already draws as a medallion. Without it every sukun draws as a circle and every silent letter carries a stray ornament. Stored text is unchanged; a mapped element is marked `data-quran-encoding="kfgqpc"` so no pass maps it twice. Runs on `the_content` (6), the doubt short response, the fatwa position summary, the homepage ayah and an Arabic rail verse.

### Changed (housekeeping)
- **`languages/murtadd.pot`** regenerated from the code: 389 strings (was 296, last built at 1.23.0).
- **readme.txt** lists the new options to delete when the theme is retired: `murtadd_security`, `murtadd_upkeep`, `murtadd_dropins_stamp`, `murtadd_dropins_status`, `murtadd_placeholder_copy_retired`.

### Fixed (review)
- **The private login address can no longer take a page the theme creates.** `home`, `start-here`, `irtidad`, `about`, `faq`, `contact` and `privacy` join the reserved list. Before, a saved address matching one of those pages while the page was missing was accepted; when setup later created the page, the login screen answered at its address and the page could not be reached. A saved address that is now reserved is ignored, so the login screen returns to `wp-login.php` until a new one is saved.
- **Placeholder retirement finishes before it marks itself done.** The flag `murtadd_placeholder_copy_retired` is set after the writes, and only when every one landed; a failed `wp_update_post()` is retried on the next admin request.
- **Added markup counts as an edit.** A placeholder page or lorem letter that carries a link, an image or any element beyond the seeded paragraphs is left alone even when its visible text still matches (`murtadd_copy_has_added_markup()`).
- **Switching Error pages off cleans up after a partial install.** A first install that wrote some drop-ins and failed on another saved a status but no stamp, so switching the pages off removed nothing and the written drop-ins stayed active. Removal now runs when either option is present.
- **The login note is cut to 500 characters without mbstring too** (PCRE in UTF-8 mode in place of `mb_substr()`).

### Fixed (bug hunt)
- **A malformed byte no longer blanks a page.** Every pattern here with the `u` flag gives up on malformed UTF-8, and text imported from the old site can carry such a byte. The verse mapper returned an empty string for the whole post body when one was present (`murtadd_quran_verses()`, and the rail verse through `murtadd_quran_text_for_font()`); the contextual links emptied the paragraph that held it. Both now keep the text as it came.
- **Contextual links survive a phrase list too large for one pattern.** Past the PCRE size limit (about 58 KB of pattern, reachable through extra phrases on the tab) the single pattern failed to compile and every paragraph lost its text. The phrases are now compiled in as many patterns as compile (`murtadd_ctx_patterns()`), their matches merged in text order with the longer one winning at the same place (`murtadd_ctx_matches()`).
- **Saving the Contextual links tab with a malformed byte** no longer stops with a fatal error ("Never link on") or wipes every saved line ("Extra phrases"). Lines are split without the `u` flag, as `sanitize_text_field()` and `sanitize_title()` already drop bad bytes.
- **Phrases in non-ASCII capitals link without mbstring.** "IBN ISḤĀQ" missed its key when only ASCII letters could be lower-cased; a missed key is now compared phrase by phrase without regard to capitals (`murtadd_ctx_lookup()`).
- **Editors and authors keep the block editor's author panel.** "Author names kept private" removed the REST user routes for everyone but administrators, and the editor reads them for the author selector and the current user. They are now removed for visitors only; core already limits what each role may see there.
- **The Qur'an face goes only on verse text fitted to its encoding.** It was set on every `.murtadd-ayah` in Arabic, so a verse rendered on a path the mapper does not run showed round sukun and stray ornaments. The face now needs `data-quran-encoding="kfgqpc"`, which the mapper adds; an unmapped verse keeps the system Arabic stack at the same size.

### Fixed (second bug hunt)
- **Split phrase patterns no longer hide a link.** When the phrases are compiled in several patterns, each pattern's own scan consumed a match the merge then dropped as overlapping, and with it any phrase inside that match: in "alpha beta gamma" with "alpha beta" in one pattern and "beta gamma" and "gamma" in another, "gamma" was never found. The patterns are now scanned together from the end of the last match, as one pattern would be (`murtadd_ctx_matches()`).
- **A malformed byte elsewhere in a post no longer drops its verses out of the Qur'an face.** The verse mapper's pattern had the `u` flag, so one bad byte anywhere returned the markup unmapped and unmarked, and the face (which needs `data-quran-encoding`) fell back to Naskh on every verse. The pattern is now byte-wise: all its literals are ASCII and the mapping is `strtr()`.
- **Percent-encoded addresses in Extra phrases survive a save.** Each line went whole through `sanitize_text_field()`, which removes every percent-encoded octet, so "/gospels/%D8%A7/" was saved as "/gospels//". The phrase and the address are now cleaned apart: the phrase with `sanitize_text_field()`, the address with `esc_url_raw()`.
- **A match passed over no longer hides a phrase that overlaps it.** When a match was passed over (its page already linked, this page, a full limit, a used paragraph), the scan resumed after its end, so "Paul of Tarsus" in "Peter and Paul of Tarsus" never linked once "Peter and Paul" had been. The search now resumes one character after a match it passes over (`murtadd_ctx_next()`); a phrase wholly inside it ("Barnabas" in "Gospel of Barnabas") stays unlinked. Output on the seeded rebuttals and doubts is unchanged.
- **Phrases match across a non-breaking space.** A space in a phrase now matches a space, `&nbsp;`, `&#160;` or U+00A0, and the lookup key folds all of them to one space, so "Ibn&nbsp;Isḥāq" links like "Ibn Isḥāq".
- **A ">" inside a quoted attribute value no longer ends the tag.** The tag splitter stopped at the first ">", so the rest of a `title` or `alt` value became text that could take a link and break the markup; a tag now ends at the first ">" outside quotes.

### Tests
- Suite: 166 tests. New: `RobustnessTest` (malformed bytes in the mapper, the rail verse, the links and the tab; a phrase list past the PCRE limit; the no-mbstring lookup; REST routes for logged-in staff). New: `HardeningTest`, `RankMathTest`, `GoneTest`, `MaintenanceTest`, `LoginTest`, `PageCopyTest`, `QuranTextTest`. The `has_term()` stub now answers only for `murtadd_doubt_category`, so a guard querying the wrong taxonomy fails.

## 1.40.0 — 2026-10-26
Contextual links. In the running text of a single entry, the first mention of a known phrase now links to the page that treats it: another rebuttal or doubt here, or the inner page on one of the six sister sites. No section, widget or list is added; the links sit in the prose.

### Added
- **`inc/contextual-links.php`** — the link pass. Whole-phrase, case-insensitive matching that survives texturised apostrophes and diacritics; each address once a page at its first mention; never the page itself; one added link a paragraph or list item; separate caps for this site (4) and sister sites (3). Never inside links, headings, quotations, figures, captions, citations, code, tables, Arabic, Hebrew, Greek or Syriac text, the verse and ayah boxes, the sources panel or the fatwa disclaimer. Runs on `the_content` (priority 20) and on the two meta-field render paths that bypass it: the doubt short response and the fatwa position summary.
- **`inc/data/network-links.json`** — the phrase map shared byte-for-byte by all seven themes, 404 inner pages and 913 phrases, each phrase owned by exactly one page. Entries for this site resolve through `home_url()`.
- **Theme Options → Contextual links** — switches and caps for each kind, extra phrases that override the map, and slugs that never get links.
- **`.murtadd-ctx-link`** in `main.css` and its `.min` twin: body-link colour, underline set clear of descenders. Sister links look the same; the front end states no relationship.

### Unchanged by design
- **Emotional and Identity doubts get no contextual links,** and none may be a target in the map, following the fear and grief precedent. The counterpart box and the homepage cross-link cards are untouched.

### Tests
- `ContextualLinksTest`: 15 tests (markup, headings, skipped regions including a nested element inside one, first mention, self page, paragraph cap, both caps, diacritics and apostrophes, whole-phrase match, admin override and host refusal, care-first and excluded entries, every own-site map path seeded here, one owner per phrase, seed rebuttals within the caps with text unchanged). Mutation-checked.
- Suite green: 61 tests.

## 1.39.0 — 2026-07-18
Wider frame. The content leaned too heavily on Malaysia, partly because the overlap doctrine made "Malaysian ground" this site's differentiator from the companion site. That rule is replaced: the differentiator is now comparative and forensic, the specific charge answered from its primary evidence and from the law as it stands across Muslim-majority states. Malaysia stays as one example among several and is no longer the frame.

### Changed
- **Rewritten to a comparative frame:** `religion-by-registration` (religion on identity documents in Egypt, Indonesia, and Malaysia; claim generalised), `apostasy-and-the-classical-law` (the legal position across Muslim-majority states, with the reader directed to his own jurisdiction), `is-islam-a-cult` (al-Azhar, national fatwa councils, and the classical heresiographers in place of one country's register), `the-head-cover-and-modesty` (states that compel and states that forbid, both violating 2:256), `what-leaving-actually-costs` (the legal column wherever family law is administered by religion), `the-age-of-aisha` (minimum-age legislation in Morocco, Egypt, and Indonesia), `marital-consent-and-the-rape-charge` (the uneven statutory picture, Turkey to Malaysia).
- **Widened in place:** `where-was-god-when-i-was-hurt` (*'ayb* as a pan-Muslim pattern of silence), `i-was-hurt-and-nobody-helped` (helplines generally, Talian Kasih as one example), `are-all-non-muslims-damned` (neighbours of other faiths anywhere), `polygamy-and-the-condition` (Tunisia, Pakistan, Morocco, Malaysia), `afraid-of-what-happens-if-i-leave` (law varies by country).
- **Sources broadened** on the rewritten entries to cite the other jurisdictions now named in their bodies.
- **Overlap doctrine** in `docs/ssot.md` and the counterpart-field hint updated to match.
- **House-style sweep** across all seed prose: banned filler words and every remaining em dash removed. Two titles lose "actually" (`What the testimonies do`, `What leaving costs`); their slugs are unchanged so live URLs hold.

### Tests
- Suite green: 46 tests, 1,069 assertions.

## 1.38.0 — 2026-07-18
Three rebuttals and one doubt answering arguments circulating among Malaysian apostate bloggers, and the Theodicy topic brought into the seed. The live site already carried a Theodicy topic with nothing filed under it; it now has two entries. 19 doubts, 37 rebuttals.

As with every entry on this site, the arguments are answered as claims. No individual is named, described, or profiled, and the source material was used only to identify which arguments are in circulation.

### Added
- **`where-was-god-when-i-was-hurt`** (Theodicy, Identity) — the argument from childhood abuse. Opens by naming the abuse a crime and refusing to reach for theology first. The forensic move: the complaint is addressed to God, and its evidence concerns men who abused and adults who stayed silent, each of whom Islamic law names as wrongdoers (the hadith on restraining the wrongdoer; 4:75; 4:135). The Malaysian move: the culture of *aib* that keeps abuse inside the family has no warrant in the religion, and the Sexual Offences Against Children Act 2017 exists partly because that silence had to be broken by statute. The general problem of suffering is left to the companion site. Counterpart: `suffering-and-god`.
- **`the-slide-from-hadith-to-nothing`** (Hadith authenticity) — the route from rejecting hadith, to Qur'an-only, to unbelief. The slide proves the hadith are load-bearing: the Qur'an commands obedience to the Messenger (59:7, 4:80, 16:44) and gives no form for the prayer it commands. Notes the Malaysian Qur'an-only position and its 1986 founding text, cited in the sources only. Counterpart: `hadith-reliability`.
- **`the-dare`** (Theodicy) — "I challenged God to punish me and nothing happened." The Qur'an records the same dare from the Makkan opposition (8:32) and answers it; the doctrine of *imhal*, respite (16:61, 35:45, 3:178), was stated before the challenge, so the challenge tests a proposition Islam never held. No counterpart.
- **`i-was-hurt-and-nobody-helped`** (Emotional) — the doubt beneath the first rebuttal, written care-first, with Talian Kasih (15999) named and no theological demand made of the reader. Deliberately unlinked to the rebuttal, following the grief-doubt precedent. Counterpart: `religious-trauma`.
- **`theodicy`** added to the starter topics, matching the live term.

### Tests
- Suite green: 46 tests, 1,069 assertions.

## 1.37.1 — 2026-07-18
Second source on `what-the-testimonies-actually-do`. The peer-reviewed speech-acts study that grounds the entry is now joined by a book-length one making the same finding: Radzuwan Ab Rashid and Azweed Mohamad, *New Media Narratives and Cultural Influence in Malaysia* (Springer, 2020), which extends the pattern from social-media postings to a sustained blog. The entry's argument is unchanged; its footing is stronger. Cited for the genre-level finding only, not as a reading of the individual the book studies.

### Tests
- Suite green: 46 tests, 1,049 assertions.

## 1.37.0 — 2026-07-18
Author profiles, shown and structured from one source. A new **Profiles** settings tab holds a URL for each of 42 platforms and identifier services; every URL entered does two jobs at once — it renders as an icon in the footer, and it is emitted as a `sameAs` on the author in the structured data. A footer link and a schema entry are the same datum and cannot drift apart.

### Added
- **`inc/social.php`** — the registry: 42 platforms, each a label plus a 24×24 `currentColor` glyph, as the single source of truth. Covers the major social networks, the messaging apps already used by the share row, and the scholarly identifiers that matter for an author: ORCID, ISNI, VIAF, OCLC Entities, Academia.edu, Goodreads, Wikidata, WordPress.
- **Profiles settings tab** — an author-name field plus a URL field per platform, each row labelled with its glyph. Blank fields appear nowhere.
- **Footer profile row** — the entered links as a quiet monochrome strip, `rel="me noopener"`, accent on hover.
- **`sameAs` in the structured data** — the same saved URLs attached to the publisher Organization and to a new author **Person** node (`#author`), which is set as the `author` on every rebuttal and doubt Article. With no author name configured the Person node is omitted rather than emitted empty, and authorship falls back to the Organization.
- **Icons vendored** at `assets/icons/social/` (Simple Icons, CC0; identifier and wordmark marks redrawn to match), with the pack README alongside. All 42 SVGs share the `0 0 24 24` viewBox; nine multi-element marks (ORCID, SoundCloud, OCLC Entities, LinkedIn, Scribd, and the redrawn wordmarks) are stored as raw markup with fills normalised to `currentColor`, the rest as single paths.

### Notes
- `rel="me"` on the footer links makes them usable for IndieAuth and identity verification, which is why the row is real anchors rather than icon buttons.
- Two options added: `murtadd_profiles`, `murtadd_author_name`. Both in the manual-removal list in readme.txt.

### Tests
- **`tests/SocialTest.php`** — six invariants: the registry is complete, every glyph renders as a single-viewBox `currentColor` SVG with no leaked hardcoded fill, unknown slugs render empty, the profiles helper filters blanks and orders by the registry, and — the one the feature exists for — the footer link set and the Person `sameAs` set are asserted identical. Suite: 46 tests, 1,049 assertions.

## 1.36.1 — 2026-07-18
Cleaner share-row icons. The WhatsApp and Telegram marks in the share row were hand-drawn approximations; the WhatsApp one in particular read as a rough handset rather than the recognised glyph. Both are now the Simple Icons versions (CC0) from the minimalist social pack, matched to the same 24x24 viewBox and `currentColor` fill as the email and copy icons beside them.

### Changed
- `murtadd_share_icon()` — WhatsApp and Telegram paths replaced with the standard glyphs. Email and copy stay hand-drawn: they are function icons, not brand marks, and did not need replacing.

### Not done, on purpose
- The pack ships 84 icons. None of the other 82 were vendored. This is a private share row for a site with no social accounts of its own, so a library of platform logos would be weight with no use. If a footer with real social or scholarly links (ORCID, Academia, Mastodon) is ever wanted, the pack is the right source and the glyphs are already the correct shape and viewBox to drop in.

### Tests
- Suite green: 40 tests, 535 assertions. No behaviour changed, only two path strings.

## 1.36.0 — 2026-07-18
The overlap doctrine applied across the whole catalogue. Every pairing was audited at the level of argument moves rather than vocabulary, because two pieces on the hijab share the word "hijab" whatever their approach and a keyword score cannot tell duplication from subject matter.

### The audit
Most pairings were already distinct, and for a structural reason worth recording: this site answers specific charges where the companion site surveys a field. Three entries on individual hadith against one article on hadith science; six entries on particular rulings about women against one overview. Different objects, not merely different tones. Eight pairs were genuinely running the same moves, and those are rewritten below.

### Changed
- **`is-islam-a-cult`** now leaves the cult-studies criteria to the companion article and turns on the fact that Malaysia operates a functioning apparatus for designating cults, through state fatwa committees and the *ajaran sesat* determinations. A closed group does not staff an office whose function is to identify closed groups and publish its reasoning.
- **`the-challenge`** cedes the literary argument, which the companion site sets out at four times the length, and takes the narrower forensic question instead: an argument from silence requires the silence to be established, and the objector is asked which treatment of the challenge he has actually read.
- **`what-leaving-actually-costs`** keeps the ledger and adds the Malaysian column the companion article cannot write: religion as a field on an identity document, the syariah court as the route to changing it, and the consequences that follow for marriage, inheritance, and the registration of children. The prospectus promising there is nothing to lose was written in countries where leaving costs a family rather than a legal status.
- **`captives-and-slavery`** drops the trajectory narrative for the legal mechanism: *kaffara*, *mukataba*, *umm al-walad*, and the *zakat* category for freeing necks, set against a supply restricted to captivity in lawful war. Several exits and one narrow entrance is what legal engineering looks like when abolition at a stroke would be disobeyed.
- **`apostasy-and-the-classical-law`** now leads with what actually applies in Malaysia, including that no state imposes death for apostasy, that the hudud enactments were never brought into force, and that the real difficulty is jurisdictional and administrative. The global political history is left to the companion site.
- **`are-all-non-muslims-damned`** takes the question in the form a Malaysian meets it, which is not about exclusivism in the abstract but about the neighbour whose wedding he ate at.
- **`the-head-cover-and-modesty`** keeps the order of the verses and spends the rest on what is actually being resisted here: school regulations, workplace expectation, and enforcement by gossip, none of which the Qur'an legislates.
- **`religion-by-registration`** leads with Article 160 and the argument that Islam is not an ethnicity, and compresses the compulsion material the companion site covers in full.

### Tests
- Suite green: 40 tests, 535 assertions.

## 1.35.0 — 2026-07-18
Pairing a topic with the companion site is not enough; the approach has to differ too. A comparison of the two Aisha treatments showed they ran the same two arguments, source criticism and presentism, with the companion piece doing it at more than double the length. Different tone, same article. This release fixes the exemplar and writes down the rule.

### Changed
- **`the-age-of-aisha` re-angled.** The source-critical and presentism material is compressed to two paragraphs with a pointer across, and the entry is spent on ground the companion site's universal register cannot occupy: how this report is used inside Malaysian child-marriage arguments. The move it makes is that the polemicist and the local apologist read the report identically and differ only on whether to be pleased about it, and that both have mistaken a report of a particular circumstance for a general licence, which no school has ever held. Closes on s. 8 of the Islamic Family Law Act and the syariah court exception, which is a question about judicial discretion under a statute rather than about whether the Qur'an is true.
- **Sources** on that entry replaced to match the new angle: the transmission chain noted and delegated, the Malaysian statute added.

### Added
- **The overlap doctrine, in `docs/ssot.md`** — a table setting direction, posture, use of scripture, ground, length, and ending for each site, and one operative test: if the companion article already makes an argument, do not make it again. Compress, point across, and spend the entry on what only this site can say.
- The same rule, in short, on the counterpart field in the meta box, where it will be read at the moment a pairing is created rather than in a document nobody opens.

### Notes
- The remaining 48 pairings have not been audited against this rule. On the evidence of the structural comparison the forensic and pastoral registers already diverge, but several pairs are likely to be running the same argument twice, and `is-islam-a-cult` is the most probable: both sites work through the cult-studies criteria.

### Tests
- Suite green: 40 tests, 535 assertions.

## 1.34.0 — 2026-07-18
Entry-level relay to the companion site. A catalogue diff found that 35 of this site's 52 entries have a counterpart on Compelling Evidence, in one case under an identical slug. The two treatments do different jobs and both are wanted; what was missing was any way for a reader to get from one to the other.

### Added
- **`ce_slug` on rebuttals and doubts.** A bare article slug, stored in `_murtadd_ce_slug`, editable in the meta box under the claim field. 49 entries mapped.
- **`template-parts/counterpart.php`** renders a quiet aside beneath the sources panel on both single templates: this page answers the charge, the companion site works the question through at length. Renders only when the entry names a counterpart *and* a base URL is set under Theme Options → Linked sites, so clearing the link removes every aside at once.
- **`assets/css/counterpart.css`** and its `.min` twin. Deliberately flatter than the front-page cross-link cards: this is a pointer for a reader who has finished reading, not an advertisement competing with the argument above it.
- The seeder now persists `ce_slug`, so the mapping reaches the database on a fresh install rather than living only in the source file.

### Notes
- The URL is assembled as `{base}/articles/{slug}/`. If the companion site's permalink structure changes, that concatenation in `template-parts/counterpart.php` is the single place to edit.
- The mapping is one-directional. The companion site linking back is work on that side, and until it happens the relay only runs one way.
- `is-islam-a-cult` exists on both sites under the same slug. That is now a deliberate pair rather than an accident, and each links to the other's treatment.

### Tests
- **`tests/CounterpartTest.php`** — four invariants: counterpart slugs are bare and URL-shaped (a stored URL or stray slash produces a broken link that nothing else would catch), the mapping stays populated, an identical slug on both sites is legitimate rather than a loop, and a doubt with a counterpart still carries its own response, because the link is an addition and never a substitute. Suite: 40 tests, 535 assertions.

## 1.33.0 — 2026-07-18
Six rebuttals closing the gaps a survey of the ex-Muslim testimony corpus exposed, and one doubt written to the grievance underneath all of them. 18 doubts, 34 rebuttals.

### Why these six
A thematic pass over roughly 173,000 words of published apostate testimony ranked the arguments actually in circulation. Six recurring ones had no entry on this site at all, including the single most circulated charge against the Prophet in English. The register analysis pointed somewhere else again: the corpus presents as intellectual (reason and evidence are its densest vocabulary) while its emotional substrate is compulsion, fear, and shame, and its stated outcome is liberation by a factor of more than twenty over peace of mind. The doctrinal objections are the vocabulary of the grievance. Conscription is the grievance.

### Added
- **`religion-by-registration`** — Article 160(2), religion assigned by ethnicity, no consent sought. Concedes the legal fact without qualification, then files the objection where it belongs: tying Islam to Malayness would have excluded Bilal, Salman, and Suhayb, and *iman* requires *tasdiq*, which no ministry can issue. The strongest position available to this site, and it is only available by agreeing with the complainant about the facts.
- **`the-age-of-aisha`** — answered in two parts: the transmission is more contested than the polemic allows (the Ibn Ishaq conversion list, al-Tabari on Asma), and even granting the reports, the standard being applied is younger than most of recorded history while the Prophet's own enemies, who attacked everything else, never raised it.
- **`polygamy-and-the-condition`** — 4:3 quoted to its end, alongside 4:129, which states the condition is beyond ordinary capacity. Concedes the abuse and cites Malaysia's own s. 23 permission requirement as Muslims legislating against Muslims.
- **`the-inheritance-shares`** — *faraid* is thirty-odd configurations, not one ratio; the differential share is encumbered by *nafaqah* while hers is absolute. Concedes that the maintenance premise is doing heavy lifting and that jurists are debating it.
- **`dhimmi-status-and-jizya`** — separates the tax, the category, and the abuses, and concedes the third without hedging.
- **`blasphemy-and-the-rushdie-case`** — describes, advocates nothing. The 1989 pronouncement was one state's act, rejected at al-Azhar and by the Islamic Conference on grounds internal to the law, and the Qur'an's own instruction on meeting mockery is to leave the gathering.
- **`i-was-never-asked`** — the doubt beneath the whole corpus, linked to the registration rebuttal.

### Tests
- Suite green: 36 tests, 367 assertions.

## 1.32.0 — 2026-07-18
The first two entries that argue for something rather than against something, and a correction to how this site describes its sibling. 17 doubts, 28 rebuttals.

### Added
- **`the-challenge`** — the *tahaddi*. The Qur'an stakes itself on a falsifiable dare (2:23, 10:38, 11:13, 17:88) issued to the audience best equipped and most motivated to meet it, and the Makkan opposition answered with boycott, exile and war rather than with a sura. Locates the claim where the classical literature located it, in *nazm*, and closes by stating its limits: it is a judgment about language, most available to those with deep Arabic, and it does not reach the prior question of whether God exists at all.
- **`what-leaving-actually-costs`** — answers the prospectus that leaving costs nothing. Runs the ledger in both directions, states plainly that cost has no bearing on truth, and lands on the narrow thing it does establish: the decision is being taken on a false description of what is on the other side.

### Changed
- **The Compelling Evidence cross-link card was inaccurate.** It described that site as "manuscripts, history, prophecy", which is not what it publishes: its lead articles are the ontological argument, the argument from reason, the hard problem of consciousness, fine-tuning, and the moral argument. The card now reads "The questions beneath this one", and the section blurb states the division of labour outright: this site answers what is said against Islam, the linked sites carry the arguments it sits on top of.

### Notes
- Both entries use the existing rebuttal type rather than a new one. A positive-case CPT was considered and rejected at this scale: two entries do not justify a post type, an archive template, and its own tests. If the positive case grows past four or five, revisit — the "what this does not establish" section is doing the work a dedicated field would do, and it is doing it in prose.
- Neither entry's claim was invented to be knocked down. Both are in circulation: that Muslims never make a positive case, and that there is nothing on the other side to lose.

### Tests
- Suite green: 36 tests, 350 assertions. `test_every_rebuttal_has_at_least_one_source` caught the second entry shipping unsourced while making empirical claims about ex-Muslim accounts; the sources were added rather than the test relaxed.

## 1.31.0 — 2026-07-18
Five rebuttals answering arguments currently in circulation among former Malaysian Muslims, and a sharpening pass on three existing entries. 17 doubts, 26 rebuttals.

### Added
Each of these answers an argument documented in Hashmi et al.'s speech-act study of 291 postings, so the claims are current, local, and quoted from the discourse rather than reconstructed from the 2006 book.

- **`the-fragility-argument`** — that a religion needing protection from criticism cannot be true. The inference fails on its own form: adherents' conduct is evidence about adherents. The premise fails too, against a tradition that produced *kalam*, the Ghazali-Ibn Rushd exchange, and an entire science for auditing its own transmission.
- **`the-death-threat-charge`** — the fact is conceded at the outset, then the inference is cut: *hudud* belong to constituted authority alone, vigilantism is itself an offence, and the threatener and the polemicist agree with each other against fourteen centuries of jurists.
- **`marital-consent-and-the-rape-charge`** — the most serious argument in the set. Answered from 4:19, 30:21, 2:187 and the maxim *la darar wa la dirar*; a duty owed has never licensed private force in any chapter of *fiqh*. Concedes what is true: Malaysia's s. 375 exception is real and its scholars are divided, which indicts legislators rather than the Qur'an.
- **`modesty-and-the-morality-police`** — separates the command in 24:31 from a post-1979 state apparatus with no classical counterpart, and declines the premise that uncovering releases a woman into neutrality.
- **`the-movement-and-its-self-description`** — checks "we only want to be left alone" against the coded record: argument, persuasion, warning, directives, and organised outreach to those still inside. Names it a missionary movement, grants its right to exist, and refuses it the double posture.

### Changed
Three entries whose closings trailed into concession now land the verdict last. `captives-and-slavery` dispatches the origination charge on the historical record. `is-islam-a-cult` keeps its concession and then takes the word away from the objector. `the-head-cover-and-modesty` names the substitution of difficulty for truth outright.

### Tests
- Suite green: 36 tests, 346 assertions.

## 1.30.0 — 2026-07-18
Three entries drawn from outside the 2006 book: the first seed content on this site with a source other than its author. 17 doubts, 21 rebuttals.

### Added
- **`what-the-testimonies-actually-do`** (Testimony Patterns) retires a claim from our own side. Older apologetic writing on apostasy, this author's included, described those who left as psychologically insecure and their public statements as projection. A peer-reviewed speech-act analysis of 291 postings by former Malaysian Muslims (Hashmi et al., *3L*, 2022) measured what that discourse actually does: at both sentence and posting level the dominant act is **argument**, ahead of rejection and denial. The insecurity framing is not merely uncharitable, it is inaccurate, and the entry drops it while keeping the study's live distinction between arguing, denying, and asserting without evidence. The entry also states plainly that the study's closing suggestion — that authorities could use such findings to identify this discourse — is not what the citation is for, and that a doubting reader is not a target.
- **`leaving-would-cost-me-my-family`** and **`losing-the-whole-world-not-just-the-belief`** answer the gap a thematic survey of ex-Muslim memoir made obvious: family rupture and loss of belonging dominate those accounts, far ahead of any scriptural or scientific argument, and the seed had no entry for either. The 2006 book waved this away as a handful of relatives being unwelcoming. Both responses hold the cost apart from the truth question rather than resolving one with the other, and neither is linked to a rebuttal, following the precedent set by the fear doubt: a grief is not a claim awaiting refutation.

### Notes
- Both new doubts are filed under Identity and left deliberately unlinked. `afraid-of-what-happens-if-i-leave` remains distinct: that one is about safety, these are about loss.

### Tests
- Suite green: 36 tests, 336 assertions. Word-cap, category, slug-uniqueness, and source invariants hold for the new entries.

## 1.29.0 — 2026-07-18
Recovers the pre-2024 URL structure. The site that stood at this domain until August 2024 was lost when its database was replaced during a compromise, and no dump of the posts survives — but the URL list does, left behind in Rank Math sitemap caches under `wp-content/uploads`. Nine posts and two utility pages, all still requested by search engines and inbound links, all currently returning 404.

### Added
- **`inc/legacy-redirects.php`** — a 301 map from the recovered paths to their closest live equivalent. The definitional cluster (`/definition/`, `/related-definitions/`, `/irtidad-ridda/`, `/who-murtadd/`) lands on the Irtidad page; `/conclusion/` on Start Here; `/privacy-policy/` on Privacy; `/sitemap/` on the front page.
- The four pages that carried named scholars' positions on apostasy (`/yasir-qadhi-on-murtadd/`, `/bilal-philips-on-murtadd/`, `/zakir-naik-on-murtadd/`, `/sheikh-assim-al-hakeem-on-murtadd/`) resolve to the **Apostasy Law** topic archive — the one place on this site that treats the subject as legal history with the contemporary debate stated as open, rather than as one man's ruling reproduced without context. That traffic is arriving with a real question; the topic page is the honest answer to it.

### Notes
- Targets are stored as descriptors (`page`, `topic`, `home`) and resolved at request time, so the map holds no hard-coded URLs and survives a renamed page or term. A target that does not exist is skipped rather than chained into a second 404.
- Runs on `template_redirect` and returns immediately unless the request is already a 404, so normal traffic never touches it. The map is filterable via `murtadd_legacy_redirect_map`.

### Tests
- **`tests/RedirectTest.php`** — six invariants: every recovered URL is mapped, descriptors are well-formed and carry a stated reason, page targets are pages setup actually scaffolds, topic targets exist in the starter taxonomy, the scholar pages land on Apostasy Law, and nothing redirects onto another redirect. Suite: 36 tests, 326 assertions.

## 1.28.0 — 2026-07-18
The manual moved inside the theme. **Appearance → Murtadd → Docs** renders `/docs/*.md` in the admin, so the documentation is readable where the settings are, by whoever is holding the site — no repository checkout, no second copy to fall out of date.

### Added
- **Docs tab** (`inc/docs.php`), listing the seven shipped documents in reading order: Overview, Setup, Content model, Settings, Reference, Upgrading, Changelog. The sidebar is sticky; the reading surface is capped at 72ch and set in the theme's own serif, because this tab exists to be read rather than filled in.
- **Parsedown 1.8.0 vendored** at `vendor/parsedown/` (MIT, Emanuil Rusev), with its licence file alongside. Run in safe mode, output passed through `wp_kses()` with an explicit tag whitelist. Belt and braces: the docs are files on disk, and anything able to rewrite them can already do worse, but a viewer that prints disk content into wp-admin should not be the weak link.
- **`assets/css/docs.css`** and its `.min` twin, scoped under `.murtadd-docs`, inheriting the `--ma-*` variables from the admin skin and the owner's accent.

### Notes
- The manifest in `murtadd_docs_manifest()` is the one place to edit when a document is added or renamed. `murtadd_docs_path()` whitelists the slug against that manifest and then `realpath()`-checks the result against the docs directory, so a manifest edit cannot reach outside it.
- The tab keys in the settings page carry a comment noting that `setup`, `taxonomies`, and now `docs` register no settings group; they render their own markup.

### Tests
- **`tests/DocsTest.php`** — six invariants: every manifest document ships and is readable, manifest entries are complete and URL-safe, unknown slugs resolve to nothing, traversal attempts are refused, rendered output carries no script or `javascript:` payload, and the changelog renders with the current version in it. Suite: 30 tests, 220 assertions.

## 1.27.0 — 2026-07-18
Deployment-safety release, driven by a live-site audit of murtadd.org ahead of the 1.26.x rollout.

### Audited
- **Every live slug verified against the seed.** All 17 rebuttals, all 12 doubts, and both placeholder letters on murtadd.org match the seed slug-for-slug, with category distribution identical (5/4/1/2 across the four doors). Running setup on the live site therefore creates exactly the six new 1.26.x entries and touches nothing else.

### Fixed
- **The seeder can no longer resurrect deleted content.** Its documentation has promised since 1.19.0 that deleting a seeded post is permanent and setup will not undo it — but the skip check was `get_page_by_path()` alone, which lies twice: WordPress renames a trashed post's slug to `{slug}__trashed`, and a deleted post is simply gone, so both read as "missing" and got rebuilt. The failure was about to ship in the live deployment sequence itself, whose two steps are "delete the placeholder letters" and "press Create anything missing." Every slug the seeder creates (or adopts, on installs that predate the record) is now written to the `murtadd_seeded_slugs` option, and a recorded slug is never seeded again.
- **`murtadd_seed_missing_count()` honours the record**, so the Setup tab no longer nags forever about entries an editor removed on purpose.

### Tests
- **`tests/SeedTest.php`** — four new invariants: seeding is idempotent; deleted content stays deleted; the missing-count ignores deliberate deletions; and a pre-record install (the live-site case exactly) is adopted without duplicates, creating only the three genuinely new rebuttals. The bootstrap gains a fake post store so `inc/seed-content.php` runs under test. Suite: 24 tests, 145 assertions.

### Note
- New option written: `murtadd_seeded_slugs`. Added to the manual-removal list in readme.txt.

## 1.26.1 — 2026-07-18
Taxonomy alignment against the live site. An audit of murtadd.org found two topics sitting in the main navigation with nothing filed under them: **Apostasy Law** and **Testimony Patterns** — dead doors, the exact defect class the dashboard gap-widget exists to catch, except these terms were created on the site and the seed never knew about them.

### Changed
- `murtadd_starter_topics()` now carries `apostasy-law` and `testimony-patterns`, named exactly as production names them, so fresh installs and the live site agree.
- `apostasy-and-the-classical-law` and its doubt `the-hadith-about-leaving` are filed under **Apostasy Law**; `the-polemical-echo-chamber` and `websites-confirmed-my-doubts` under **Testimony Patterns** (with Reason and faith as the secondary). Running the seeder on the live site therefore populates both empty topic pages in the same stroke that creates the entries.

## 1.26.0 — 2026-07-18
Second wave of starter content from the source book: 15 doubts, 20 rebuttals. Seeded on activation like everything else; existing installs pick it up from **Theme Options → Setup → Create anything missing**, which never overwrites.

### Added
- **Three rebuttals.** `the-polemical-echo-chamber` (the book's ch. 6.1–6.2 as a single entry on method: confirmation by echo, the anecdote offered as evidence, the inherited polemic); `the-scientific-miracles-genre` (concedes the post-hoc critique of i'jaz 'ilmi openly, citing the internal Muslim criticism, then separates the failed genre from the classical inimitability case); `apostasy-and-the-classical-law` (Hamidullah's confessional-state analysis, the Byzantine parallel, and the live contemporary debate — written as history, advocating nothing, and closing with the line the frightened reader needs first).
- **Three doubts**, each wired to its rebuttal: `websites-confirmed-my-doubts`, `the-miracles-argument-collapsed`, and `the-hadith-about-leaving`. The last carries the scriptural form of the fear question; `afraid-of-what-happens-if-i-leave` is untouched and stays deliberately unlinked.

### Changed
- **`is-islam-a-cult` expanded** with a cult-studies section (Lifton's totalism markers, Hassan's BITE model), two new source rows, and a closing concession: a family or community can behave cultically, and a person who lived that is entitled to the word — for their experience, which the religion does not share. Because the seeder never overwrites, the expanded body reaches fresh installs only; on a live site, paste it into the editor by hand (see UPGRADING).

### Tests
- Suite green against the merged data: 20 tests, 131 assertions. The word-cap, category-coverage, slug-uniqueness, source-presence, and related-link invariants all hold for the new entries.

## 1.25.0 — 2026-07-13
### Added
- **The site icon now appears in Theme Options**, beside the wordmark in the hero. It uses core's Site Icon where one is set, and falls back to the theme's own mark otherwise — the same precedence `inc/site-icon.php` already applies on the front end.

### Fixed
- **The admin hero contained a third hand-written copy of the wordmark.** Georgia fallback, a hardcoded strike, hardcoded colours. `murtadd_the_logo()` was built in 1.8.0 precisely so the mark could not drift, and then a fresh copy was hand-rolled for the admin anyway — the identical mistake that produced the footer-mark drift, made a second time.
- The hero now renders **the component itself**, `murtadd_the_logo( 'on-dark', false )`, in its on-dark variant, exactly as the sidebar does.

### Changed — the root fix
The mark could drift because the admin could not reach the front-end stylesheet. So the shared parts were extracted:

- **`assets/css/tokens.css`** — the `:root` design tokens and the two `@font-face` declarations.
- **`assets/css/logo.css`** — the wordmark component, in full.

Both are now loaded by **the front end and the Theme Options screen**, in the order `tokens → logo → main` and `tokens → logo → admin`. There is exactly one definition of the mark and one definition of the brand colours in the codebase, and both contexts read from them. Hand-writing a fourth copy is now impossible without deleting the component first.

- The owner's accent colour also applies to the admin screen, injected through `wp_add_inline_style` as it is on the front end. Change the accent under Colours and Theme Options changes with the site.
- The logo's `prefers-reduced-motion` rule moved into `logo.css` with the rest of the component. Genuine consumer rules (the footer's `:not(.murtadd-logo)` exclusion, the footer sizing) correctly remain in `main.css`, since they style placements rather than the mark.

## 1.24.1 — 2026-07-13
### Changed
- **Theme Options tabs now run in the order the work is actually done.** Setup scaffolds the site and was sitting last; Colours is the final polish and was the default landing tab. The sequence was backwards.

| | Was | Now |
|---|---|---|
| 01 | Colours | **Setup** — build the site |
| 02 | Cross-links | **Content** — decide what it shows |
| 03 | Content display | **Topics & schools** — file the content |
| 04 | Taxonomies | **Linked sites** — point outward |
| 05 | Setup | **Colours** — make it yours |

- **Labels stopped being jargon.** "Taxonomies" is a WordPress implementation word, not a thing a person has; it is now "Topics & schools", which names what is actually on the tab. "Cross-links" became "Linked sites". "Content display" became "Content".
- The default landing tab is now the first tab rather than a hardcoded `colours`, so it follows the array and cannot fall out of step with it.
- Tabs are numbered `01`–`05` by a CSS counter rather than by markup, so reordering the PHP array renumbers them automatically and the labels never have to carry the sequence.

### Note
- **The tab keys are unchanged and must stay that way.** `settings_fields( 'murtadd_' . $active )` maps each key to its registered settings group; renaming a key silently detaches a tab from its settings. Labels and order are free to change, keys are not. Recorded in `docs/ssot.md`.

## 1.24.0 — 2026-07-13
### Added
- **Theme Options, properly designed.** Appearance → Murtadd has always used the Settings API with five tabs, but it rendered in stock WordPress admin chrome: grey tables and 2011 form rows. `assets/css/admin.css` restyles the whole screen.
- **Gradient hero** carrying the wordmark (strike and full stop intact), a **version badge reading the live `MURTADD_VERSION`**, and three live stat cards: doubts, rebuttals, and content gaps. The gaps card turns amber when the dashboard gap-checker finds anything, so the screen tells you the state of the site before you touch a control.
- **Pill tabs** on a rounded rail, the active tab carrying the accent gradient. **Rounded panel card** with generous spacing, restyled form fields with soft focus rings, gradient primary buttons, and rounded notices.

### Design note
The gradient is confined to the hero, the active tab, and the primary button. Everything else is flat, spacious, and rounded. A gradient on every control would be a 2013 admin theme rather than a 2026 one, and the restraint that governs the front end governs here too. Motion is suppressed under `prefers-reduced-motion`.

### Note
- **The Settings API is untouched.** The markup is still `form-table`, so every field, nonce, sanitiser, and capability check works exactly as before. Only the surface changed. Everything is scoped under `.murtadd-admin`, so nothing leaks into the rest of wp-admin.

## 1.23.0 — 2026-07-13
Ten items: three design, six adapted from Book-WP 3.6.0, one adapted rather than copied.

### The doubts index is now a table
The site murtadd.org answers led with a table of names — people who had left, each row a link, each row a story. That table was the emotional engine of the page; everything else was scaffolding around it. The doubts index now takes the same furniture: solid header strip, alternating rows, every row a link, the accumulating weight of row after row. Where theirs listed people who walked out, this lists questions that were met, each one in the reader's own voice, so that a person scrolling it finds their own sentence already written down and already answered. It closes with a count: *N doubts answered so far. If yours is not here, it is not because it cannot be answered.*

### Added
- **Generated social cards** (`inc/social-card.php`). Every doubt, rebuttal, and fatwa entry gets its own share image, built from content already in the database and served at `/murtadd-card/{id}.svg`. No stock photography: the doubt itself, set as an object. When a page is sent to a friend who is struggling, the doubt arrives in the message thread rather than a bare site icon. A featured image, where one is set, outranks the card.
- **Featured image support** on all four content types — for **documentary** images that earn their place (a folio, a court document, the claim as it actually circulates), never mood photography. Captions render beneath.
- **Reading time** (`inc/analytics.php`), adapted from Book-WP. It reads postmeta, because a doubt's substance is its statement and short response and its `post_content` is empty; counting the editor body would report every doubt as a nought-minute read. "3 min read" tells a frightened reader at 2am that the thing in front of them is finite.
- **Share row** (`inc/share.php`) on doubts and rebuttals. Plain anchor links and inline SVG. No SDKs, no pixels, nothing that phones home — the support notice on this site promises "no preaching, no tracking", and a share widget loading a third-party script would make that a lie on the very page it is printed on. WhatsApp first, since that is how a link actually travels between two people who trust each other.
- **Mini table of contents, reading progress, and back-to-top** — **rebuttals only**. Doubts are capped at a few hundred words by design; giving them a table of contents would advertise a length they must never have.
- **Dashboard content-gap widget** (`inc/dashboard.php`), adapted rather than copied: it flags empty doubt categories, doubts with no rebuttal attached, and rebuttals with no sources filed. Every defect it looks for actually shipped on this site and was caught by a person.
- **`config/lighthouserc.json`** — a performance, accessibility, and SEO budget for CI.

### Tests
- **`tests/`** — a PHPUnit suite with WordPress stubs, modelled on Book-WP's bootstrap. 20 tests, 97 assertions.
- Every assertion corresponds to a defect that actually shipped and was found by a person rather than by the software: a doubt pointing at a rebuttal that did not exist; a doubt category left empty, so one of the four doors on the homepage read "0 responses"; a rebuttal with no sources on a site whose entire promise is that the reader can check; a doubt slug colliding with a category URL and becoming unreachable; the eleven-way routing table that was previously verified by hand.
- The suite was mutation-checked: each historical defect was re-introduced, and the suite caught **4 of 4**. A test that cannot fail is worth nothing.

## 1.22.0 — 2026-07-13
### Added
- **The rail.** Doubt and rebuttal singles gain a sticky right-hand column of framed cards: a scripture box, a route into Start Here, and a recently-added list. The stacked right-hand column is the most recognisable feature of the site this one answers, and it is quoted as a silhouette — same position, same rhythm of panels.
- **The scripture box is the point of the gesture.** The site being answered placed a verse on freedom of belief in that exact position and read it as a licence to leave. The same furniture here answers the other way. Verse text, reference, and visibility are all editable under Appearance → Murtadd → Content display; the choice of rendering is an editorial decision and belongs to the site owner rather than to the theme.
- `assets/css/rail.css`, conditionally enqueued. `template-parts/rail/rail-single.php`.

### Design note
The echo is structural. Execution is current, and the period tells were deliberately not carried across:

- **No serif navigation.** The recognition lives in the panel's position, not in its typeface; a serif nav would read as pastiche.
- **No filled header strips** on the cards. Hairline borders and small tracked labels instead.
- **No olive attribution lines, no centred foot rule, no beveled chrome.**
- The rail is sticky, the grid is fluid, the cards are rounded and generously set, motion respects `prefers-reduced-motion`, and the rail drops below the article under 900px and disappears in print.

Same bones. Different body. Nothing of the original's assets, copy, or markup is reproduced — this is an echo of a layout, not a copy of a site.

### Changed
- Doubt and rebuttal singles widen to a 1060px column to carry the rail. The prose keeps its own measure (68ch) inside the grid, so only the column widens and the reading line does not.

## 1.21.1 — 2026-07-13
### Added
- **Two placeholder letters** (lorem ipsum), seeded with the rest of the starter content, so the Letters archive and single templates render and the layout can be reviewed before any real correspondence is filed. One carries an Editor's note and one does not, exercising both template paths. Each has an outlet, a dateline, and one has a "replying to" line, so every field is visible in situ.
- Both publish immediately and are titled as placeholders. Replace or delete them before announcing the site.
- The Setup tab counts and the activation notice now report letters alongside doubts and rebuttals, and `murtadd_seed_missing_count()` includes them — without which the Setup tab would have reported "all present" while the Letters archive sat empty.

### Note
- Same invariant as everything else the seeder touches: a letter already at that slug is skipped whatever state it is in. Deleting a placeholder is permanent; setup will not resurrect it against you.

## 1.21.0 — 2026-07-13
### Added
- **Letters** — a fourth post type (`murtadd_letter`, `/letters/`) for editorial correspondence and opinion pieces published in other outlets and archived here in their original form.
- Fields: **Published in** (outlet), **Date of original publication** (required; it drives the dateline), **Replying to**, **Link to the original**, and an optional **Editor's note** rendered above the letter in the site's present voice, for framing an archived position for a reader arriving at it today.
- Templates: `archive-murtadd_letter.php`, `single-murtadd_letter.php`, `assets/css/letter.css` (conditionally enqueued). The letter body is inset behind a rule so it reads as a reproduced document rather than as the site speaking now.

### Structural separation
Letters are walled off from the triage architecture on purpose. Doubts, Rebuttals, and Fatwa entries exist to meet a reader who arrived carrying a question; a letter is the author addressing an editor at a fixed moment, often years ago. Presenting the two as though they did the same job would be a category error, and on this site a harmful one. Concretely, Letters:

- do **not** appear on the homepage triage grid;
- carry **no** Doubt Category, so they cannot enter the four doors;
- are **excluded from site search**, so a reader searching their doubt is never handed an archived letter as though it were an answer;
- are **excluded from the main feed**;
- sit **below a divider** in the sidebar, outside the triage spine;
- carry a **mandatory dateline** on every surface, and an archival frame above the text on the single view, stating what the reader is looking at before they read a word of it.

They remain fully public, indexable, and reachable from `/letters/` and from the sidebar. The separation is about not answering a question nobody asked, rather than about hiding anything.

### Note
- The Topic taxonomy is shared, so letters can be filed by topic alongside everything else.
- Rewrite rules flush automatically on first load via the version-stamped flusher; `/letters/` is live immediately.

## 1.20.0 — 2026-07-13
Closes the last content gaps against the source book. Every substantive chapter is now represented: 12 doubts, 17 rebuttals.

### Added
- **"The credential claim"** (ch. 2.1) with its doubt **"I studied it, and I still left"**. The claim is a credential offered to close the argument, and it is testable: a person who knows the religion well describes its rulings accurately. The rulings usually advanced under this credential are each contradicted by the primary sources. What was mastered was a syllabus, often a badly taught one. The failure belongs to the teaching.
- **"Sects and division"** (ch. 6.4b) with its doubt **"Nobody agrees"**. The seventy-three is a Semitic idiom for multiplicity rather than a census; the division was predicted rather than denied; most of what is counted as schism is jurisprudence, and four schools held each other valid for a millennium. The argument also fails its own test, since every tradition and every school of philosophy has fractured comparably.
- **"The visual argument"** (ch. 4), written against the grain of its source chapter. The Emory fMRI finding is verified and holds (Hamann et al., *Nature Neuroscience* 7, 2004): men show stronger amygdala and hypothalamic activation than women to identical stimuli, even when women report greater arousal. Two claims built on top of it do not survive checking and are not published: that the female brain plays no role in arousal (the same study found similar activation across multiple regions, including reward circuitry), and an inference drawn from reporting about brain activity during orgasm, which is a different phenomenon. The rebuttal also argues that the head-cover should not be defended on male biology at all, since that implies men cannot govern their eyes — which contradicts Qur'an 24:30, where the duty is placed on the man first.

### Not built, deliberately
- Ch. 1.1 and 1.2 (apostasy punishment, the Apostasy Bill): excluded.
- Ch. 1.4 and 6.2 (the psychological insecurity of apostates, projection): the ad hominem register, incompatible with a site addressed to the doubting reader rather than to an opponent.
- Ch. 6.1: a 2006 list of websites, now dead links.

## 1.19.1 — 2026-07-13
### Fixed
- **The Start Here page had no stylesheet.** Eight classes emitted by `templates/page-start-here.php` — `murtadd-start-routes`, `murtadd-start-route`, `murtadd-route-num`, `murtadd-route-title`, `murtadd-route-desc`, `murtadd-route-arrow`, `murtadd-start-lede` — matched nothing in any stylesheet. The three routes therefore rendered as bare anchors run together into a single underlined paragraph. This is the page the sidebar's primary call to action points at and the first page a frightened reader sees. `assets/css/start-here.css` supplies the rules, enqueued conditionally on the page template like every other per-view stylesheet.
- Each route is now a numbered door: a large tap target, the reader's own sentence as the title, a plain description beneath, and an arrow that advances on hover. Motion is suppressed under `prefers-reduced-motion`; the arrow drops on narrow screens and in print.
- `murtadd-blog-main` gained `min-width: 0`. Without it a long unbroken string in a post blows the blog grid column out. `murtadd-blog-rail` and `murtadd-category-grid-wrap` were also emitting without rules.

### Process
- Every `murtadd-` class emitted by every template is now checked against the stylesheets before packaging. A template that ships markup with no matching CSS is invisible to lint, to the load harness, and to a page that is never opened during development — which is exactly how this shipped.

## 1.19.0 — 2026-07-13
The full enhancement list from the theme review, plus two new doubts and a rebuttal.

### Fixed
- **Site search can now see the content.** A Doubt's statement and short response are postmeta and its post_content is empty, so WordPress search returned nothing for the site's own core material. `inc/search.php` joins the searchable meta (`_murtadd_doubt_statement`, `_murtadd_short_response`, `_murtadd_claim`, `_murtadd_position_summary`, `_murtadd_scholar_or_body`) into the front-end main search, per term, keeping multi-word AND behaviour, with DISTINCT to prevent duplicate rows.
- The sidebar "Topics" link pointed at `/blog/` — a stray placeholder. It points at the doubts archive.

### Added
- **Meta description, Open Graph, and Twitter cards** (`inc/meta-tags.php`). Descriptions come from the fields the content model already forces: the Doubt statement, the Rebuttal claim, the Fatwa position summary; archives and the front page carry written ones. Skipped on search and 404, which are now `noindex,follow` via `wp_robots`.
- **Current-page state in the sidebar** — `aria-current="page"` plus an `.is-current` treatment on the active section. The nav previously rendered identically on every page.
- **Font preload** for both variable woff2 files, with `crossorigin` (required even same-origin, or the preload is discarded and the font fetched twice). First paint no longer swaps out of Georgia.
- **"More in this category"** on single doubts: three sibling doubts from the same door, so the page stops dead-ending after the rebuttal link.
- **Visible review date** on doubt and rebuttal singles ("Last reviewed" when meaningfully after publication, "Published" otherwise). `dateModified` was in the schema and never shown to a human.
- **Doubts, Rebuttals, and Fatwa entries in the main RSS feed** (`inc/feeds.php`), with meta-driven types rendered into real feed bodies — a Doubt item carries its statement and response, since its post_content is empty. Per-type feeds keep their own scope.
- **Print stylesheet.** Navigation, search, and interactive affordances drop; external source links print their URLs after the anchor text; the support notice deliberately stays.

### Content
- **"The fear itself"** — Identity door, support notice on. The doubt the site was silent about: what happens to me if I leave. Plain about the law in Malaysia, honest that the classical position exists and that scholars have disputed its scope for centuries, and clear that doubting and reading endanger no one. It routes the reader to a person, and it has no rebuttal by design — there is no claim to defeat, only a fear to meet.
- **"The broken ummah"** (Intellectual door) with its rebuttal **"The state of the Muslims"** — the chapter 1 diagnostic material recast: al-Attas on stunted religious education, the fard al-'ayn / fard al-kifayah imbalance, and why a civilisation's nadir indicts its stewardship rather than its creed. Starter content now totals 10 doubts and 14 rebuttals; the Setup tab counts are computed rather than hardcoded.

## 1.18.0 — 2026-07-13
### Changed
- **Doubt category URLs are now `/doubts/intellectual/`** — the `/kind/` segment introduced in 1.7.0 is gone. It was a junk token in the middle of every category URL: it carried no meaning, diluted the keyword path, and added a directory level that told crawlers nothing.
- The reason 1.7.0 avoided this shape was rule collision: a wildcard one segment after `/doubts/` matches both a term and a single doubt. The taxonomy is exactly four locked terms, which is the case explicit rules solve outright. `murtadd_doubt_category_rewrites()` registers the four URLs (plus pagination) as `top` rules ahead of the CPT rules; only those exact slugs match, and everything else under `/doubts/` falls through to the single rule as before.
- The taxonomy's generated rewrite is disabled and a `term_link` filter is the single source of the public shape, so the sidebar, cards, tabs, JSON-LD, and both legacy redirects all emit the clean URL.
- The four slugs are reserved against doubt posts via `wp_unique_post_slug`: a doubt titled "Emotional" gets `emotional-2`, because at `emotional` the term rule would shadow it and the post would be unreachable.

### Redirects
- `/doubts/kind/{slug}/` → 301 → `/doubts/{slug}/`, on `template_redirect`, only when the request is already a 404.
- The older `/doubt-category/{slug}/` redirect resolves through `get_term_link()`, which passes through the new filter — so it lands on the clean URL in a single hop, not a chain.
- Rewrite rules flush automatically on first load via the existing version-stamped flusher.

### Note
- Routing verified against eleven URL shapes: archive, archive pagination, all four term URLs, term pagination, two single doubts, a reserved-slug collision, and the legacy path.
- The 1.7.0 note reserving the slug `kind` is obsolete; the reserved slugs are now the four category names, enforced in code rather than by documentation.

## 1.17.0 — 2026-07-13
### Changed
- **All Markdown documentation moved into `docs/` and renamed to lowercase**: `docs/readme.md`, `docs/changelog.md`, `docs/upgrading.md`, `docs/ssot.md`, alongside the existing `setup.md`, `settings.md`, and `content-model.md`. Four documents were sitting at the theme root in SCREAMING case for no reason, while a `docs/` directory already existed.
- Only files WordPress requires at the theme root remain there: `style.css`, `theme.json`, `functions.php`, `screenshot.png`, `readme.txt`, `license.txt`, and the template hierarchy. `readme.txt` is the WordPress-format readme and stays by convention.
- All cross-references between documents repointed.

### Fixed
- **`ssot.md` had been stranded at version 1.10.0 for six releases.** The version line was being bumped by a string replace with no assertion, so once the header text drifted the replace silently matched nothing and did nothing, release after release. The content sections were current; the stated version was not.
- **`readme.md` was three releases behind**, still describing 1.14.0. It never gained the starter-content seeding, the Setup tab, or the current directory structure. Rewritten.
- Version bumps are now asserted at every one of the six locations that state a version, and a consistency check compares them before packaging. A bump that matches nothing now fails loudly instead of passing quietly, which is the whole reason the drift went unnoticed.

## 1.16.1 — 2026-07-13
### Changed
- **The footer wordmark is no longer a link.** It closes the page; it is a statement rather than a way out of one, and a second link home sitting directly above a footer already full of links is noise. `murtadd_the_logo()` takes a `$linked` argument and renders a `span` when it is false. The span carries `cursor: default` and no hover state, so nothing that is not clickable behaves as though it is.
- **The sidebar rollover now acts on the strike.** It was a colour nudge on the letters, which reads as a rendering glitch rather than as a response to the pointer. On hover the strike carries further through the word (from 3% overhang to 11%) and thickens, on a 0.22s ease. The strike is the mark's whole idea, so it is the part that should answer.
- Hover and focus states are scoped to `a.murtadd-logo`, so they cannot apply to the footer span.
- The rollover is mirrored on `:focus-visible`, so keyboard users get the same signal as pointer users.
- Motion is suppressed under `prefers-reduced-motion`. The state change still reads without the slide.

## 1.16.0 — 2026-07-13
### Changed
- **Hero is now two columns**: headline left, lede right, bottom-aligned so the two blocks close on the same line. The hero shares the 1000px column with the category grid below it, and the lede carried a 560px cap, which protected its line length and left 440px of dead space to its right.
- Removing the cap was not the fix. A single run of prose across 1000px reaches roughly 110 characters per line, well past the 75 where the eye starts losing its place on the return sweep; the space would have been filled at the cost of the sentence. Setting the lede beside the headline uses the full width and keeps both measures short.
- The lede measure is now specified in `ch` (46ch) rather than px, so it stays a measure rather than a guess if the type scale ever changes.
- Headline up to 46px, now that it has a column of its own.
- On narrow screens the hero stacks and the lede runs full width, which is correct: the column is already short there.

### Note
- No template change. `h1` and `p` were already siblings inside `.murtadd-hero`, so the grid applies to the existing markup.

## 1.15.2 — 2026-07-13
### Fixed
- **The footer wordmark was not rendering as the wordmark.** `.murtadd-footer-col a` (specificity 0,1,1) outranked `.murtadd-logo` (0,1,0), so the generic footer link rule forced the mark to 13px, weight 400, sans-serif. It lost its size, its weight and its typeface, and the `--murtadd-logo-size` set for it was being read by a rule that had already lost the cascade. The link rule is now `.murtadd-footer-col a:not(.murtadd-logo)`, so the component keeps ownership of its own typography.
- Footer mark enlarged to 34px, above the sidebar's 24px. It is the closing brand statement and was previously specified smaller than the sidebar mark for no reason.
- The strike was a fixed 2px, so it thinned out visually as the mark grew. It is now `max(2px, 0.075em)` and holds the same weight relative to the letterforms at any size.

## 1.15.1 — 2026-07-13
### Fixed
- **Fatal error on every request (HTTP 500).** `inc/seed-data.php` declared `murtadd_seed_topics()`, a name already taken by `inc/taxonomy-topic.php`, which has seeded the six default topics since 1.0.0. PHP cannot redeclare a function, so the theme killed the site the moment it loaded, front end and admin alike. The starter-content function is renamed `murtadd_starter_topics()`.

### Process
- A name collision of this kind passes `php -l` on every file individually, because each file is syntactically valid; the fatal only exists once both are loaded together. The theme is now checked by loading `functions.php` in full under a WordPress stub, which reproduces the failure the way PHP does and additionally verifies that all 31 registered hook callbacks resolve to real functions.

## 1.15.0 — 2026-07-13
### Added
- **The theme populates its own content on activation.** `inc/seed-content.php` and `inc/seed-data.php` publish 8 Doubts and 13 Rebuttals with their claims, short responses, source lists, topics, doubt categories, and doubt-to-rebuttal cross-links, all wired. Requiring a separate importer plugin to load a site with its own content was a step that should not have existed.
- Rebuttals are inserted before Doubts, because each Doubt stores its related Rebuttal by ID and the target must exist before the pointer can be written. The WXR route could not do this at all, which is why `inc/relations.php` existed; it is retained for anyone importing the XML by hand.
- Setup tab now reports starter-content status and creates anything missing, so a site already running the theme can pull the content in without switching themes.

### Fixed
- **A doubt pointed at a rebuttal that was never written.** "Belief without knowing" referenced the slug `is-islamic-faith-irrational`, which did not exist, so its "go deeper" link would have arrived empty. The rebuttal is now written (chapter 7.1, on faith with an intellectual basis), bringing the total to 13.
- **The Identity category had no doubts in it.** All four doubt categories drive the homepage triage grid, so one of the four doors would have displayed "0 responses" on a freshly seeded site. "Friends, and hell" is about belonging and its topic was already `identity`; it is now filed there.
- Both defects were present in the `murtadd-content.xml` shipped earlier. That file has been regenerated.

### Note
- Seeding obeys the same two invariants as the page scaffolding: it never overwrites (a post already at that slug is skipped whatever state it is in, so editing a seeded Doubt and re-running setup will not undo the edit) and it never destroys.
- New option written: `murtadd_content_seeded`. Added to the manual-removal list in readme.txt.

## 1.14.0 — 2026-07-13
### Changed
- **All build assets moved under `assets/`**: `assets/css/`, `assets/js/`, `assets/fonts/`, `assets/icons/`. This adopts the Book-WP v2.0.0 layout. Only files WordPress requires at the theme root remain there: `style.css`, `theme.json`, `functions.php`, `screenshot.png`, and the template hierarchy.
- The `@font-face` rules use `url('../fonts/…')`, which resolved to the theme root before the move and resolves to `assets/fonts/` after it. The relative path required no change.

### Fixed
- **`rtl.css` had never loaded.** It was added at the theme root in 1.12.0 on the assumption that WordPress picks it up automatically, which it does only for a stylesheet enqueued from `style.css`. This theme never enqueues `style.css`; it enqueues `assets/css/main.css` under its own handle, so the RTL file was inert from the moment it shipped. It is now `assets/css/main-rtl.css`, enqueued explicitly under `is_rtl()`, with a minified counterpart.

## 1.13.0 — 2026-07-13
File structure, aligned with the reference themes.

### Changed
- **`assets/icons/` → `assets/icons/`.** The icons directory was the only asset folder nested under `assets/` while `css/`, `js/`, and `fonts/` sat at the root. Asset directories are now uniformly root-level. (Book-WP v2.0.0 nests assets; UP6 does not. UP6 is the closer analogue, being a Twenty Twenty-Five child theme, and root-level directories are the project standard.)
- **`template-parts/` grouped by kind**, following the Book-WP v2.0.0 pattern of subdivided parts: `cards/`, `rows/`, `notices/`. The directory was flat with five files and no grouping.
- **Page templates moved to `templates/`.** `page-start-here.php` now lives at `templates/page-start-here.php`, matching Book-WP v2.0.0. WordPress scans one directory deep for page templates, so it remains discoverable in the editor.

### Fixed
- Migration for the page-template path. WordPress stores the template in `_wp_page_template`, so a Start Here page assigned the old root-level path would silently fall back to the default page template and lose its three routes. `murtadd_migrate_template_paths()` rewrites the meta once, on `admin_init`.

### Note
- New option written: `murtadd_template_paths_migrated`. Added to the manual-removal list in readme.txt.

## 1.12.0 — 2026-07-13
Brings the theme in line with the conventions established in the UP6 Suara Semasa child theme and the Book-WP v2.0.0 rebuild. Six were missing here.

### Added
- **`theme.json`** (schema v3). The block editor was showing WordPress default colours and type while the front end used the theme's own, so editor-authored content looked nothing like the published page. The palette, type scale, and layout widths now come from one place.
- **`inc/schema.php`** — JSON-LD, following the `schema.php` pattern from UP6. Doubts emit `QAPage` with an `acceptedAnswer`, Rebuttals emit `Article` with the claim under `about` and the sources under `citation`, Fatwa entries emit `Article`, and the front page emits `WebSite` plus `Organization`. Readers reach this site by typing a question into a search box, which makes the markup load-bearing rather than decorative.
- **Minified assets and a `SCRIPT_DEBUG` gate.** Every file in `/css` and `/js` now ships as a source and a `.min` pair. `MURTADD_ASSET_SUFFIX` serves sources when `SCRIPT_DEBUG` is on and minified files otherwise. `main.css` drops from 20.9 KB to 16.1 KB.
- **`languages/murtadd.pot`** — 226 translatable strings. `load_theme_textdomain()` was being called against a directory that did not exist, so the theme was untranslatable in practice.
- **`rtl.css`** — the shell, comment nesting, quote rules, and directional affordances flip correctly under an RTL locale.
- **`license.txt`** — GPLv2, with the OFL attributions for both bundled typefaces.
- **`docs/readme.md`** — completing the document set (SSOT, CHANGELOG, UPGRADING, readme.txt, docs/).

### Security
- `defined( 'ABSPATH' ) || exit;` on every PHP file. 16 of 41 files carried the guard; the remaining 25 did not, so template files were directly reachable if the server ever served them outside WordPress.

## 1.11.1 — 2026-07-13
### Changed
- The sidebar "Start here" call to action is set in caps, with tracking added since caps at that size crowd without it. Applied through `text-transform` rather than by rewriting the string, so the label remains translatable and scripts without letter case are not handed a hardcoded English convention.

## 1.11.0 — 2026-07-13
### Added
- `inc/relations.php`. A WXR import cannot carry a post ID, because WordPress assigns new ones on the way in, so imported Doubts would land with their "related rebuttal" link empty. The import writes the target's slug into a temporary meta key; this resolves each slug into the ID it now refers to, then deletes the temporary key behind it. It runs once and then does nothing.

## 1.10.0 — 2026-07-13
### Changed
- Removed the secondary link list from the bottom of the sidebar. The `footer_site` menu location was being rendered twice — once in `sidebar.php` and once in the front page's footer columns — so About / FAQ / Contact / Privacy appeared twice on the homepage. It also put utility links inside the triage navigation, which is meant to carry one job: routing a doubting reader to the right door.
- Those links now live in the footer only: as a column on the front page, as a centred row in the slim bar on inner pages. That bar renders on every inner page, which is why the sidebar copy existed in the first place; it now covers the case properly.
- `.murtadd-secondary-list` was styled for the green panel (white links at 60% opacity) while also being the class the front-page footer column used. Only source order kept those links legible. The class is now footer-scoped and styled for the ivory ground.
- The slim footer bar stacks on narrow screens instead of crowding three items onto one line.

### Fixed
- Mobile menu toggle. Removing the sidebar block left a dangling selector that absorbed the following rule, so `.murtadd-sidebar.is-open .murtadd-nav` lost its `display: block` and the hamburger menu opened nothing. Caught before release; the rule is restored.

## 1.9.1 — 2026-07-13
### Fixed
- The "Start here" button was absent from the sidebar. It renders only when a page with the slug `start-here` exists, and on a site upgraded in place that page was never created: activation fires on `after_switch_theme`, which a file replacement does not trigger. Two defects, both now fixed.
- **The theme no longer fails silently.** When a required page is missing, an admin notice names which ones and links to the fix. Previously the button simply did not render, with nothing to explain why.

### Added
- **Setup tab** at Appearance → Murtadd. Shows the status of every required page, the footer menu, and the Reading settings, then runs the scaffolding on demand — no need to switch themes away and back. Nonce-protected, `manage_options` only.
- `murtadd_run_setup()` and `murtadd_missing_pages()` in `inc/activation.php`. The activation routine is now reusable rather than fused to the activation hook.

### Note
- Setup remains idempotent: it never overwrites an existing page, an assigned menu, or Reading options already chosen, and it never deletes anything. Pressing the button on a configured site changes nothing.

## 1.9.0 — 2026-07-13
### Added
- Theme activation scaffolding (`inc/activation.php`). Activating the theme now creates the pages the templates assume (home, blog, start-here with its template assigned, irtidad, about, faq, contact, privacy), builds a "Site" menu from About / FAQ / Contact / Privacy and assigns it to the footer location, points Reading at the new Home and Blog pages, and flushes rewrite rules. An admin notice reports exactly what it did. The manual setup checklist is gone.
- **Never overwrites, never destroys.** Existing pages, an already-assigned footer menu, and Reading options you have already chosen are all left untouched. The routine only fills gaps, so re-activating on a live site is safe and changes nothing.

### Fixed
- `after_switch_theme` fires from `after_setup_theme` (priority 99), before `init` — so flushing rewrite rules there would write an incomplete rule set, and the post types would not yet exist. Activation now only raises a flag at that point; the work runs on `init` at priority 90, after the CPTs register, and clears the rewrite stamp so the existing `init`/99 flusher writes the complete set.

### Note
- New pages are published immediately and carry placeholder text. Replace it before announcing the site.
- New option written: `murtadd_needs_setup` (transient flag, deleted as soon as it is consumed). Added to the manual-removal list in readme.txt.

## 1.8.0 — 2026-07-13
### Fixed
- The footer wordmark was a different mark from the sidebar wordmark. It was hand-written as a separate `.murtadd-logo-small` span: no strike at all, an accent-green full stop instead of the teal one, and 19px against the sidebar's 24px. The two had been built twice and drifted.
- `--murtadd-accent-strike` (`#c0392b`) had been sitting in the tokens since 1.0.0 commented "logo strike on light bg" and was never used by anything. The footer mark was always meant to carry a strike on the ivory ground and never got one. It does now.
- The footer "Site" column rendered as a bare heading with nothing under it when no menu is assigned and the About/FAQ/Contact/Privacy pages do not exist. The column is now suppressed when it would be empty.

### Added
- `murtadd_the_logo( $variant )` in `inc/template-tags.php` — one wordmark component, used by both the sidebar and the footer. Variants `on-dark` and `on-light` set the ground; the strike and full stop are constant. A future placement cannot drift again.
- `murtadd_secondary_links()` and `murtadd_has_secondary_links()`, so the secondary-link list is derived once rather than rebuilt in the fallback.

### Changed
- Footer wordmark rendered at 22px (from 19px) via `--murtadd-logo-size`, a step below the sidebar rather than an unrelated size.
- `.murtadd-logo-small` is retired. No references remain.

## 1.7.2 — 2026-07-13
### Fixed
- Logo hover. `.murtadd-logo` set a white colour but declared no `:hover`, so the global `a:hover` rule (a dark green intended for links on the ivory ground) took over and turned the wordmark to mud against the green sidebar. The word now holds white on hover; the strike brightens and the full stop goes white instead, both on a short transition. It was the only link in the sidebar missing its own hover rule.
- Focus ring in the sidebar. `:focus-visible` drew a 2px outline in the accent green — invisible against the accent-green panel. Sidebar focus rings are now white, so keyboard navigation is actually visible there.

## 1.7.1 — 2026-07-13
### Fixed
- Column alignment. The 1.3.1 centering fix capped individual blocks (`.murtadd-archive-header` at 760px) while leaving others at 960px, and centered each one independently — so on the fatwa index the header, the filter form, and the table each landed on a different left edge. Width is now set once per view through `--murtadd-measure` on `.murtadd-main`, and every direct child inherits it. Blocks cannot drift out of alignment, and a new block needs no rule to stay in line. Prose views take 780px; the front page, blog, fatwa index, and school archive take 1000px.
- The fatwa "no positions match" message rendered inside the table grid, producing a tall hollow box under a stranded header row. The table is now suppressed entirely when empty, and the empty state carries a "Clear filters" route. Same fix on the school archive.
- Sidebar search field was truncated ("Search the s…") because the button sat beside it in a 230px column. Field and button now stack.

## 1.7.0 — 2026-07-12
### Changed
- Doubt category URLs move from `/doubt-category/emotional/` to `/doubts/kind/emotional/`. The old slug was WordPress admin vocabulary describing the database object; the new one nests the taxonomy under the content type it belongs to and reads as part of the doubts section. `with_front` is off, so no blog base is prefixed.
- Old `/doubt-category/…` URLs are 301-redirected to the matching term. The hook runs on `template_redirect` and returns immediately unless the request is already a 404, so normal traffic pays nothing.
- Rewrite rules now flush once automatically after a version change, tracked by the `murtadd_rewrite_version` option. No manual trip to Settings → Permalinks after an update.

### Note
- `kind` is now a reserved slug under `/doubts/`. Do not give a doubt post that slug.
- Only the public URL changed; `inc/taxonomy-doubt-category.php` and `template-parts/card-doubt-category.php` keep their filenames, and the taxonomy key remains `murtadd_doubt_category`. No content or term data is touched.

## 1.6.0 — 2026-07-12
### Added
- `screenshot.png` (1200×900, the size WordPress requires). The theme previously showed a grey placeholder in Appearance → Themes. Rendered from the theme's own tokens and real fonts, showing the sidebar, hero, triage grid, and fatwa table.
- Site icon fallback: `assets/icons/` carries the mark as SVG plus 512/192/180/32/16 PNGs and a multi-resolution `favicon.ico`. `inc/site-icon.php` prints the tags on the front end, admin, and login screen, and outputs nothing at all once a core Site Icon is set — core always wins.
- `theme-color` meta tag, following the accent set on the Colours tab.
- The two variable fonts are now shipped: `fonts/SourceSerif4-Variable.woff2` and `fonts/PublicSans-Variable.woff2`, with their OFL licences. `css/main.css` had referenced these paths since 1.0.0 with nothing behind them, so the theme had been silently falling back to Georgia and system-ui.

## 1.5.0 — 2026-07-12
### Added
- Comments support on blog posts and pages. `comments.php` renders a threaded, paginated thread plus the response form; `murtadd_render_comment()` in `inc/template-tags.php` supplies the per-comment markup. Previously comments could be submitted through the REST API and appeared nowhere, since no template called `comments_template()`.
- `css/comments.css` — thread and form styling in the theme's own register (serif comment bodies, accent-tint highlight on author replies, moderation notice). Enqueued only on singular views that have an open form or an existing thread.
- `comment-form` and `comment-list` added to the `html5` theme support declaration, so core emits modern markup rather than the legacy XHTML fallback.
- The core `comment-reply` script enqueues only where threaded replies are actually enabled.

### Changed
- `single.php` and `page.php` call `comments_template()` behind a `comments_open() || get_comments_number()` guard.

## 1.4.0 — 2026-07-12
### Added
- `search.php` — search results were falling through to the bare `index.php`: no header, no query echoed, no result count, no type labels. Results now render as the theme's standard list with a header, a live result count, a refine form, and a routed empty state.
- `searchform.php` — one form shape for both the sidebar and the results page. `get_search_form()` was previously emitting WordPress default markup, which is why the sidebar showed a raw browser-default button.
- `404.php` — previously fell to `index.php` and printed "Nothing found." with no way out. Now carries a header, a search field, and four routes.
- `archive.php` — generic date archives had no template and fell through bare.
- `taxonomy-murtadd_school.php` — school term pages are linked from the sidebar dropdown yet fell to `index.php` as a plain title list. They now reuse the fatwa index table, so `/school/hanafi/` matches `/fatwa/` exactly.
- `template-parts/row-list-entry.php` — one shared mixed-type list row (type chip, title, summary, topic chip). Search, the topic archive, the date archive, and the fallback template all use it.
- `murtadd_type_label()` in `inc/template-tags.php`; the label map was previously inlined in `taxonomy-murtadd_topic.php`.

### Changed
- `index.php` now renders an archive header rather than an unheaded list.
- The `pre_get_posts` sort and filter handler extends to `is_tax( 'murtadd_school' )`, so the school archive honours the default-sort setting instead of falling back to date order.
- Doubt rows in mixed lists show the doubt statement in quotation marks, matching the doubt archive.

## 1.3.1 — 2026-07-12
### Fixed
- Content column now centers in the main area (`width: 100%; max-width: 960px; margin-inline: auto`). Previously the 760px column pinned to the left edge, leaving a large dead zone on wide monitors.
- Footer columns no longer escape the content width (`max-width: 100%` removed); Browse/Topics/Site now align with the column above them.
- Prose views (singles, pages, archives, Start Here) keep a 760px reading measure inside the centered column; grid-bearing sections (hero, category grid, cross-links, footer columns, blog layout) share the 960px cap.
- Sidebar search submit button is now styled to match the input; previously it rendered as an unstyled browser-default button.
- Doubt category grid and category tabs render in triage order — Intellectual, Scriptural, Emotional, Identity — via `murtadd_doubt_categories_ordered()`. `get_terms()` alphabetical order had scrambled the 01–04 numbering.
- Slim footer bar padding restructured so its full-bleed background survives the centered column.

## 1.3.0 — 2026-07-12
### Fixed
- Removed `uninstall.php`. WordPress never executes it for themes, and readme.txt claimed options were removed on uninstall when they were not. Data-removal steps are now documented honestly in readme.txt and docs/ssot.md.
- Moved `murtadd_secondary_fallback()` out of `sidebar.php` into `inc/template-tags.php`. The function is used by both the sidebar and the front-page footer; defining it inside a template made the front page depend on the sidebar having loaded first.
- Sanitized the `tab` query argument in the settings screen before it is used as an array key.
- readme.txt stable tag was stuck at 1.1.0 while the theme was at 1.2.0; the two now move together.

### Added
- `/fonts/` directory with a README naming the two required woff2 files and their sources. `css/main.css` already referenced `../fonts/`; the directory now exists.
- docs/ssot.md, docs/changelog.md, docs/upgrading.md, and `docs/` (setup, settings, content model).

## 1.2.0
- Fatwa archive GET filters and sorting via `pre_get_posts`; works with JS disabled.
- Live WCAG contrast check on the Colours tab.
- Editor word count with soft cap on the doubt short response.

## 1.1.0
- Tabbed settings screen (Colours, Cross-links, Content display, Taxonomies).
- Sources repeater on rebuttals.

## 1.0.0
- Initial structure: three CPTs, three taxonomies with seed terms, two-column shell, full classic template set.
