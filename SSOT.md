# Paulus: single source of truth

Version 2.78.0. This file holds the fixed facts of the theme and the rules every change follows.

It settles any disagreement between documents on a matter of fact. Where a document and the code or a data file of record disagree, the code or data file is right and the document is fixed, as `README.md`, "Where each fact lives", says. `.claude/FARUQI.md` holds the principle these facts serve; if the two ever pull apart, stop and ask the owner.

The theme `.htaccess` refuses this file to the web server, as it refuses every Markdown file but `README.md`, `UPGRADING.md` and `LICENSES.md`.

## Identity

| Item | Value |
|---|---|
| Site name | Apostle of Doom |
| Domain | https://apostleofdoom.org |
| Theme name | Paulus (`style.css`) |
| Theme folder | `paulus`, all lower case, on the live server and in the zip |
| Text domain | `paulus` |
| Parent theme | Twenty Twenty-Five (`Template: twentytwentyfive`), version 1.5 or later |
| Requirements | WordPress 6.7 or later (tested up to 7.0), PHP 8.4 or later (set by the owner on 2026-11-19) |
| Theme author | MENJ (`Author` and `Author URI` in `style.css`; `Theme URI` is the GitHub page) |
| Author for schema | Mohd Elfie Nieshaem Juferi (`PAULUS_SCHEMA_AUTHOR_NAME`, `inc/seo.php`) |
| Source book | *Paulus Perosak Risalah Al-Masih*, Mohd Elfie Nieshaem Juferi (Langgam Fikir, 2025; ISBN 978-629-96135-0-3). Its name is never shortened or altered |
| Licence | GNU General Public License v3 or later for the code (owner decision, 5 November 2026), full text in `LICENSE`. The articles and illustrations belong to the book's author and publisher |

## Purpose and position

The site presents the Islamic case against Paul of Tarsus as a case file: the man, six charges, the witnesses, answers to missionary claims and the verdict, with a book page. It draws the line between ʿĪsā ibn Maryam and the theology built on him, as `.claude/FARUQI.md` sets out.

The editorial foundation is the thought of Ismāʿīl Rājī al-Fārūqī, and it stays implicit. The site states its principles as its own, grounded in the Qurʾān and the Sunnah, and cites al-Fārūqī only as one scholar among others. `README.md`, "Editorial foundation", has the detail.

## Owner decisions

Copied word for word from `.claude/CLAUDE.md`.

- The horned illustrations of Paul (`paul-horned-*`, with the decayed saint, the dunce and the BASTARD cap) stay. The owner decided on 2026-10-29 to keep them after weighing them against `FARUQI.md`. Do not remove, replace or soften them, and do not raise the question again unless the owner does.
- The Journal entry "The three wishes" (`the-three-wishes`, a joke the owner supplied about a judge, Jesus, Paul and a Muslim) stays, with the two links to it on the words "some explaining to do" in "Paul and the return that never came" and "The failed prophet". The owner decided on 2026-11-19 to publish it, when `FARUQI.md` still ruled out mockery; the owner had that rule removed on 2026-12-24. Do not remove, replace or soften it, and do not raise the question again unless the owner does.
- Every page title reads `<page title, keyword or description> | <site name>` and stays under 60 characters. The theme builds it in `paulus_seo_title()` (`inc/seo.php`) and holds it to `PAULUS_TITLE_MAX`, 50, the stricter limit in force; with " | Apostle of Doom" that leaves 32 characters for a page's `seo_title` in `content/manifest.json`. Any new page, article or section gets a `seo_title` within that, and a changed one is checked before it is committed. The owner set this rule on 2026-10-31.
- Never concede any point to the Islamophobes or critics of Islam. This is a hard rule that must never be violated. The owner set it on 2026-11-30.
- Every year before the modern era carries BCE or CE: "62 CE", "c. 56–120 CE", "the 90s CE", "4 BCE". The modern era is taken to begin in 1500; years from then on carry neither. A range takes it once, at the end, unless it crosses from BCE to CE. A life that runs past 1500 (Luther, 1483–1546) carries neither. Quotations, book titles and named centuries keep their own wording. The owner set this rule on 2027-01-01, in place of the one of 2026-11-30 that left the era out where the text made it plain.
- The city is "Jerusalem" in every period before the Islamic conquest, which covers all of Paul's life, and "Islamicjerusalem" from the conquest onwards, the present day included. Quotations, book titles and the names of institutions keep their own wording.
- Islamic sources, those on the Sīrah above all, are taken from al-Maktabah al-Shāmilah (https://shamela.ws): read there in Arabic, and cited with the edition, volume, page and the address of the page. The owner set this rule on 2026-12-24.

Made in the owner's brief of 5 November 2026 and not yet in `.claude/CLAUDE.md`; when the owner adds them there, these lines are their copy:

- The `[paulus_book_teaser]` block, with its price and buy button, stays on every article. The owner decided this on 2026-11-05, after ruling out new sales calls to action elsewhere.
- Every theme is licensed under the GNU General Public License, version 3 or later (2026-11-05).
- "Only use this style of layout (not the colours) where it makes sense to do so" (2026-11-05), of the lead and list, clarified by the owner on 2026-11-06: it is for FEATURED entries only and must never replace the Journal's ordinary list of every entry. One lead and three entries in the list, no more; pointing at a list entry brings its picture into the lead panel. An entry is featured by the "Featured" box on its edit screen (`_paulus_featured`); with fewer than four featured, the block is not drawn. `[paulus_related]` and the front page keep their own layouts.

Recorded in `CHANGELOG.md` under 2.69.0 (2026-11-03), word for word:

- All schema.org markup stays. The owner keeps every type, whether Google Search supports it or not, for generative, answer and AI search (GEO, AEO, AIO).

Other decisions recorded in `README.md` and `LICENSES.md`:

- 2026-10-26: serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script, accepting that its licence forbids modifying the font.
- 2026-12-11: the site links Bible references to The Bible Exposed (https://thebible.exposed), the author's reading site for Scripture (`README.md`, Bible links).
- 2026-12-17: every 301 goes through Rank Math's Redirections module and nowhere else, with the exception of WordPress core's own canonical redirects; with the module off, the theme sends no 301 and the address is not redirected, and `?author=N` for a visitor answers 404 so core does not name a login (`inc/redirects.php`; `README.md`, Redirects). The owner set this on 2026-12-17.
- 2026-12-18: the Read More feature is built into the theme as a module, on by default, and it folds Journal entries (`paulus_journal`) only; articles and pages are never folded (`README.md`, Read more). The owner set this on 2026-12-18.
- 2026-12-17: the Abstract Box plugin is built into the theme as a module, on by default (`README.md`, Abstract box). The owner asked for it on 2026-12-17.
- 2026-11-01: the English Standard Version is the standard English translation of Scripture, declared on the Sources page. Articles written earlier move across in stages (`README.md`, Editorial conventions, Translation). The owner stated on 2026-11-01 that he holds the licence and permission for it.
- The header menu carries none of the four pages under The Precedent.

## Titles and descriptions

| Rule | Value | Where it is held |
|---|---|---|
| Title format | `<seo_title> \| Apostle of Doom` | `paulus_seo_title()`, `inc/seo.php` |
| Whole title | at most 50 characters | `PAULUS_TITLE_MAX` |
| A page's `seo_title` | at most 32 characters | `content/manifest.json`, every part, post, Journal entry and page |
| Front-page title | at most 32 characters, before "\| Apostle of Doom" | Theme Options, Front page (`site_seo_title`) |
| Meta description | at most 130 characters, its closing call to action included | `PAULUS_META_MAX` |
| The book's name | never shortened, the one exception to the title length | |

Check every `seo_title` before a commit. The command exits with 1 when one is missing or too long:

```bash
python3 -c "import json, sys; m=json.load(open('content/manifest.json')); bad=[(x.get('slug'), len(x.get('seo_title') or '')) for k in ('parts','posts','journal','pages') for x in m[k] if not x.get('seo_title') or len(x['seo_title']) > 32]; print(bad or 'all within 32'); sys.exit(1 if bad else 0)"
```

The suffix " | Apostle of Doom" is 18 characters (3 for " | ", 15 for the name), so 50 leaves 32. On 2.77.14 the longest `seo_title` is 32 characters ("Was Paul an apostle or disciple?"), which makes a 50-character title, and none is missing.

## The story

The owner set it on 2027-01-01: **Paul is a false apostle.** Every page serves that, and shows it before saying it.

An apostle is one who is sent, so the three sections ask three questions, and The Verdict answers them together.

| Section | Question | From | To |
|---|---|---|---|
| The Man | Who sent him? | Saul minding the coats at the stoning of Stephen (Acts 7:58) | Rome, his mind and his conduct |
| The Charges | Did the message arrive? | "The Lord our God, the Lord is one" (Mark 12:29) | Malacca, where the worship of ʿĪsā came ashore |
| The Witnesses | Who vouches for him? | James and the elders in Jerusalem (Acts 21:18–24) | The letter of a man who used to follow Paul |
| The Verdict | | Back to the coats | "He was a false apostle" |

Rules for a chapter:

- It opens on a scene, a quotation or a pair of texts side by side, from a source that is named. The judgment comes after the evidence. Four articles that answer a search ("Who was Paul", "Was Paul an apostle", "founder of Christianity", "How did Paul die") keep the short answer first and put the scene second.
- It closes on a line that leads to the next chapter. A change to the order of `posts` means rereading the lines on both sides of the move.
- The Man runs in the order of his life: Tarsus, the persecution, Damascus, the title, the money, the appeal to Caesar, then his mind and character. Count VI runs founder, failed prophecy, death, heirs, today, Southeast Asia.
- `tests/story-test.php` checks the order of the chapters and that none begins with a heading.
- The front page looks as a reader of first-century Roman Judaea would know it (the owner, 2027-01-02: "the site needs to feel first-century ROMAN"): letters cut in Jerusalem limestone, wax tablets, a deed's list of sealed witnesses. Use nothing from a later century there, and no black ground. The six counts are six tablets (2.78.0), Paul's words in the wax and the words of ʿĪsā ibn Maryam in the wood beneath, and the reader scrapes the wax off. The pairs stand in `paulus_tablet_pairs()` in `inc/front-page.php`, in the English Standard Version; both texts of every pair stay in the page for readers without script. `tests/front-page-test.php` checks the order of the sections and the pairs.
- On the front page the owner keeps (2027-01-02) the rosette under a heading, the counts on bronze coins, the wave borders, the oil-lamp flame on the questions, the theme's own typefaces (Cinzel for the red titles, the display face for the headings under them), and the wording of the hero. The owner wants no cards there, no empty space, and no text over the portrait.
- Rounded corners are used sparingly (the owner, 2027-01-02: "dont overdo it"): the front page's buttons and the tablet's frame take `--t-radius`, 6 pixels. Titles, rules, borders and the book's field stay square.
- The Greek that replaces the English on hover and focus stays on every link and button that has it, on the front page too.

## The content manifest

`content/manifest.json` is the record of what the theme ships.

| Key | Holds | Rule |
|---|---|---|
| `content_version` | The version of the shipped content (2.77.161) | The automatic sync runs only when this differs from the site's record; Install or update under Theme Options, Content runs it at any time. Raise it with any change the sync carries: shipped text, titles, search titles, descriptions, images, the structure or the menu. Leave it alone when none of these changes |
| `nav_version` | The version of the header menu | Raise it, with `content_version`, when the menu's shipped links change |
| `parts` | The three sections, in order | Each has `slug`, `name`, `description`, `seo_title`, `meta` and an image |
| `posts` | The 56 articles of the reading path (16 in The Man, 28 in The Charges, 12 in The Witnesses) | Array order is the reading order. `part` names the section, and `label`, `series`, `series_title`, `part_no` and `parts` set the counts. `was` names a text's earlier file, so its recorded hashes carry over; `was_slug` renames a post in place |
| `journal` | Shipped Journal entries | Created once each, recorded in `paulus_journal_shipped`, never made again once deleted |
| `pages` | The pages | `order` and, for a moved page, `was_parent` |
| `prior_hashes` | MD5 of every earlier shipped text, keyed `<file>#r<release>` | Add the old hash whenever a shipped text changes, so an untouched page still takes the new one |
| `supersedes` | Old slug => new slug, for a text a newer one replaces | While the new item is published the old one answers with a 301 to it (`template_redirect`, priority 1), is hidden from lists, search, feeds, adjacent links and sitemaps through the unlist module, carries noindex, and is moved to the Trash (never deleted) by the sync. An old item is retired only while its body is still a text the theme shipped (a recorded baseline or an earlier release's hash); any other body counts as the owner's and is left alone. After it is in the Trash the old address still redirects. Leave it `{}` when nothing is replaced. Adding a pair raises `content_version` |
| `prior_meta` | Every earlier shipped description and title | Add the old value whenever one changes, and raise `content_version`, so installed sites take the new one; a value typed by hand is kept |

Each text lives in `content/articles/<name>.json` as `{"name": …, "format": "wordpress-post-content", "md5": …, "content": …}`. `paulus_content_file()` is the only reader: it opens only that folder, and refuses a file that does not name itself or whose `md5` does not match its `content`. After an edit, set `md5` to the MD5 of the new text.

The archive of Dale B. Martin's notes (`dale-b-martin-luke-versus-paul.json`) is verbatim and is never edited, restyled or renumbered.

## Folders and files

| Path | Fact |
|---|---|
| `content/articles/` | The only content files the installer reads, JSON only. `content/` is refused to the web server (403), since it holds scheduled entries; never delete it from a live site, the sync and the Contact page read it |
| `content/images.json` | Figure licences, image titles and alt text |
| `assets/images/` | Illustrations as AVIF; `sizes.json` gives their dimensions |
| `assets/images/church/` | The figures, with `commons-meta.json` |
| `assets/social/` | Link-preview copies |
| `assets/files.json` | The images the release ships in `assets/images/`, `assets/images/church/` and `assets/social/`, the folders the image clean-up manages, with the version they belong to. Its `version` must equal `style.css`, or the clean-up removes nothing |
| `assets/docs/` | The PDF of Martin's notes, served on purpose |
| `inc/data/network-links.json` | The phrase map for contextual links. It is kept byte for byte the same in every theme that carries it: change it in all of them or in none |
| `dropins/` | Sources of the three wp-content error pages |
| `errors/` | Static 403, 500, 502, 503 and 504 pages for a site at the domain root |
| `docs/` | The keyword research. Not shipped |
| `tests/`, `tools/`, `bin/` | Checks and scripts. `tests/` and `tools/` are not shipped; every PHP script in them exits outside the command line |
| `.claude/` | Contributor rules and skills. Not shipped, refused by the web server, removed from a live site |
| `CHANGELOG.md` | Not shipped: `.gitattributes` leaves it out of the zip. This is the theme's one exception to the shared documentation standard in `.claude/skills/theme-docs/SKILL.md`, which says the docs ship |
| `README.md`, `UPGRADING.md`, `LICENSES.md` | Shipped and served on purpose: Theme Options links the first two |
| `LICENSE` | The GNU General Public License, version 3, unmodified. Shipped |

On a live site the first request after a version change removes the dot entries, `tests`, `tools` and `docs` from the theme folder, unless the site is `local` or `development` or defines `PAULUS_KEEP_DOTFILES`.

## The article page

An article shows, in order: the title panel (breadcrumb, title, standfirst, byline with the reading time, then the dates and "Last reviewed"), the share row, the text with Key takeaways above its contents tablet and one line before its third section, the references, the author note, the reading-order band, "More from" the section and `[paulus_book_teaser]`. The byline names `book_author` as it always has. No piece but the book teaser mentions the book's price or its order link, and no new piece may (`tests/article-test.php`). The FAQPage of the study questions is built only from the `paulus-questions` lists a page shows, word for word. It stays although the page shows no answers, under the owner decision of 2026-11-03 above.

Every article and Journal entry shows at least one pullquote. A new one gets an entry in `content/pullquotes.json` before it is committed: a sentence word for word from its own text, never a quotation from scripture or another writer, with one phrase in bold. `tests/pullquote-test.php` fails when an entry is missing or its sentence is no longer in the text. The card is added when the page is shown and is never written into the saved text.

Pen marks (`inc/pen.php`) underline, circle, highlight or bracket a few words by hand. The words are in `content/pen-marks.json`, at most two marks a page: the site's own words, from a paragraph of the page, never a quotation from scripture or another writer. A page without an entry is right as it is. The mark is added when the page is shown and is never written into the saved text; `tests/pen-test.php` fails when a phrase is no longer in its text. Print and the PDF leave the marks out, and the ink takes its colour from the scheme.

## Print and PDF

- The printed page and the saved PDF carry the site name above the title and, on singular pages, the page address under the byline. Both come from `paulus_sc_page_hero()` in `inc/structure.php` as `.paulus-print-only` elements, hidden on screen. Page numbers ("n / N") sit at the foot of the printed page. The rules are in `assets/css/print.css`, and in `theme.css` for the sheet that `assets/js/print.js` renders to PDF.

## Tags

- Every article and Journal entry has one to six tags, all lowercase, by the owner's decision of 2026-11-19. The data is `content/tags.json`; code lowercases new tags and keeps at most six (`PAULUS_MAX_TAGS`). Every tag has an entry in the glossary, so that it makes sense to the reader (the owner's decision of 2026-11-19), and is used by at least two items; a new tag needs its glossary entry in the same change. Tags are tied to the glossary (`glossary` in the same file where the names differ) and link both ways: tag page to term, term to tag page. A tag is a search phrase a reader would use, so it is a name or a short topic, never a sentence.

## Plugins the theme has taken over

- A plugin whose work the theme does itself is built in as a module, and the theme switches the plugin off (`inc/plugin-retire.php`, the filter `paulus_retired_plugins`), silently, only once the module is loaded and whole (`paulus_<name>_ready()` answers true), and deletes nothing. The owner set this on 2026-11-19. The plugins are Auto Justify Content, Abstract Box, Read More, CitePress, Endmark, HrefMaster, Contact Form 7, WP Consent API, Wikipedia Preview, WPS Hide Login, Unlist Posts & Pages and Pretty Search Permalinks.
- A built-in module carries no trace of the plugin it replaces, by the owner's decision of 2026-11-20: its functions, classes, constants, hooks, CSS classes, handles, text domain, file names, menu labels, comments and documents use the theme's own names and the name of the feature. Four things keep an old name, and no others: the detection (the list in `inc/plugin-retire.php` and the check at the head of a module for what only the plugin defines); stored data and the public contracts that existing content holds (a form's post type and option, shortcodes and blocks, hreflang post meta, the options a module reads once from an earlier copy); the consent API's function names and script handle, which other plugins call; and the licence notices (`LICENSES.md` and a `license.txt` beside the code), which the GPL and MIT licences require for other people's code and which the owner's request to remove them did not override.
- The end mark is fixed by the owner's decision of 2026-11-19: the cameo of Paul, `assets/images/paulus-mark.webp`, 28 px. The End mark screen controls where and when it appears, not what it shows; pages never carry it (`get_settings()` removes `page` from the types, and the screen does not offer it); `get_settings()` forces the symbol, image, size and SVG settings.
- A plugin taken over needs its licence checked first: GPL v2 or later, MIT, or the owner's own. A plugin without such a licence is not copied into the theme.

## Names that must not change

| Kind | Names |
|---|---|
| Option | `paulus_options` (every Theme Options field, among them the six `justify_*` keys), `paulus_journal_shipped`, `paulus_journal_sitemap` (set once the Journal has been put in Rank Math's sitemap), `paulus_justify_imported` (set once the Auto Justify Content options have been copied), the plugin's own `ajc_*` options, read once and left in place, and the CitePress options `paulus_citepress` (its settings), `paulus_citepress_db` (the analytics table's schema version) and `paulus_citepress_imported`; the analytics table is `{prefix}paulus_citepress_analytics`; the Abstract Box options `paulus_abstract_box` (its settings, among them `enabled`, on by default) and `paulus_abstract_box_imported`; the Read More options `paulus_read_more` (its settings, among them `enabled`, on by default) and `paulus_read_more_imported`; the Endmark options `paulus_endmark`, `paulus_endmark_presets`, `paulus_endmark_version`, `paulus_endmark_network` and `paulus_endmark_imported`; and the HrefMaster options `paulus_hreflang_post_types`, `paulus_hreflang_admin_bar`, `paulus_hreflang_html_lang`, `paulus_hreflang_woo_shop`, `paulus_hreflang_scheme` and `paulus_hreflang_imported` |
| Post meta | `_paulus_endmark_disable` (renamed from the plugin's `_endmark_disable`), `hreflang-<code>` and `_hrefmaster_html_lang` (HrefMaster's, kept), `_paulus_order`, `_paulus_label`, `_paulus_series`, `_paulus_series_title`, `_paulus_part_no`, `_paulus_parts`, `_paulus_takeaways`, `_paulus_reviewed` |
| Term meta | `paulus_order` |
| Constants | `PAULUS_HIDE_LOGIN`, `PAULUS_SECURITY_LOCK`, `PAULUS_SPAM_THRESHOLD`, `PAULUS_KEEP_DOTFILES`, `PAULUS_ALLOW_CORE_FILES`, `PAULUS_SCHEMA_AUTHOR_NAME`, `PAULUS_SCHEMA_AUTHOR_URL` |
| `.htaccess` markers | `Block xmlrpc.php`, `Paulus: deny direct core files`, `Paulus maintenance` |
| Files in wp-content | `paulus-errors/`, `paulus-error-page.css`, `paulus-maintenance.html`, `paulus-incidents.log.php` |
| Maintenance flag | `.paulus-maintenance` in the site's folder |
| CSS class and options for Bible links | `paulus-bible-link` on every one; the options `bible_links` and `bible_links_base` (`inc/bible-links.php`); the address form `<base>/bible/<book>/<chapter>/#v<verse>` is the one thebible.exposed serves |
| CSS classes for contextual links | `paulus-ctx-link` on every one, and `paulus-ctx-link--sister` as well on a link to another site (`inc/links.php`); custom CSS targets these |

## Contributor rules

### Writing

All English prose follows the `anti-ai-writing-style` skill: no contractions, no em dashes, none of the banned words or negative parallelisms, and short paragraphs. Quotations and reproduced texts keep their authors' wording.

ʿĪsā ibn Maryam is named so in the site's own voice, with the written honorific the theme turns into calligraphy. The Koine Greek comes only from `paulus_greek_marks()`.

### Scripture

The Greek of the New Testament is the SBL Greek New Testament. The English beneath it is the English Standard Version, except in articles not yet moved across, which still carry the King James Version. ESV wording comes from the text the ESV API supplies and is never typed from memory, and every quoted phrase is checked word for word against it. A page that quotes the ESV ends with `[paulus_esv_notice]`, Crossway's notice, and its footnotes read "(SBLGNT; ESV)". An article moves across whole, picture captions included, so no article mixes two translations. Quotations from scholars, ancient writers and translated commentary keep their authors' wording. The ESV is never quoted in material released under a Creative Commons licence.

The Qurʾān is quoted in English from Abdullah Yusuf Ali only, in the wording the later editions print, with "Allah" for "God" and "messenger" for "apostle" (from 2.77.111). The Sources page declares it.

### Quoting commentary

A passage from a modern commentary or study Bible is quoted briefly, in text, with its full citation (the *Faithlife Study Bible* allows 125 characters). A page, note or app screen is never published as a screenshot, since it carries the publisher's text and menus. A church father is set in full only from a translation in the public domain (the Nicene and Post-Nicene Fathers series), with the translator named. The card for such a quotation is `.paulus-annot` (`assets/css/theme.css`): the passage in a bordered card, with the lines a reader would underline in `<mark>`. Set by the owner's request of 2026-11-19, when screenshots of a Bible app and a study Bible were offered for a Journal entry.

### Public wording

`README.md`, `UPGRADING.md`, `LICENSES.md` and `readme.txt` are served, and the pages are public. None of them says that the site is related to other sites or belongs to a group of them. Links to other sites are ordinary links.

### Images

The illustrations, figures, the hero and the portraits are AVIF. WebP is kept for link previews (`assets/social/`), the publisher logo and the site icon, the pixel icons (`arrow-next`, `envelope`) and the fallback copies of the two calligraphy masks. No PNG or JPEG ships, apart from the three control images of Lightbox2 in `assets/vendor/lightbox2/images/` and the browser icons in `assets/images/` (`favicon-32.png`, `apple-touch-icon.png`, `icon-192.png`, `icon-512.png`, with `favicon.ico` and `favicon.svg`). Those take the formats browsers ask for, all drawn from `site-icon.webp`, at the owner's request of 2026-11-05: "make sure you have favicon too".

Each figure shows its credit and its licence, recorded in `content/images.json`. On 2.77.22 these are the Pexels License (141 figures), the public domain or CC0 (55), Creative Commons attribution licences, BY or BY-SA (34), the Pixabay Content License (1), and "All rights reserved" for the 4 images the author made himself (the reader photographs, the book in hand and the portrait of Dale B. Martin). 2.77.131 adds five public-domain book pages from the Internet Archive, annotated by us. `LICENSES.md` sets out the terms. A new figure from outside these needs the owner's say.

### Release checklist

1. The version is the same in `style.css`, `readme.txt` (Stable tag and changelog), the zip name and the At a glance table in `README.md`, `assets/files.json`, the top entry of `CHANGELOG.md` and the version line at the top of this file. `PAULUS_VERSION` reads `style.css`.
2. `content_version` moves only when shipped content changes, and `prior_hashes` and `prior_meta` record what it replaced.
3. Every `seo_title` is 32 characters or fewer (the check above).
4. `CHANGELOG.md` has the new entry, `readme.txt` the short form, and `UPGRADING.md` a note when the owner must act; its roadmap drops what shipped.
5. `README.md` covers any new hook, filter, constant, setting, file or rule.
6. Every path named in a document exists.
7. Every test in `tests/` passes, and `php bin/build-error-pages.php --check` passes.

## Credits that must stay

- `LICENSES.md`, whole: the four built-in plugin authors, Lightbox2 and html2pdf.js with their libraries, the typefaces and the KFGQPC licence decision.
- The licence files beside each bundled library and font.
- The credit line beneath every figure and in its structured data.
- The book's bibliographic data on the book page.
