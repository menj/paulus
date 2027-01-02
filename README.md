# Paulus

The theme for **Apostle of Doom**, a Twenty Twenty-Five child theme for a site presenting the Islamic case against Paul of Tarsus. The written content is drawn from *Paulus Perosak Risalah Al-Masih* by Mohd Elfie Nieshaem Juferi (Langgam Fikir, 2025; ISBN 978-629-96135-0-3).

## At a glance

| Item | Value |
| --- | --- |
| Version | 2.78.0 (`style.css`; `PAULUS_VERSION` reads it) |
| Content version | 2.77.161 (`content/manifest.json`) |
| Parent | Twenty Twenty-Five 1.5 or later, which must stay installed |
| WordPress | 6.7 or later, tested up to 7.0 |
| PHP | 8.4 or later |
| Web server | Apache and LiteSpeed get their `.htaccess` blocks written by the theme: WordPress sets `$is_apache` when `SERVER_SOFTWARE` names Apache or LiteSpeed (`wp-includes/vars.php`), and the maintenance block checks for LiteSpeed itself as well. Nginx needs the rules under Security below |
| Multisite | The main site writes the error pages and the maintenance block; while it runs another theme, the subsite with the lowest ID that runs Paulus writes the error pages |
| Licence | GNU General Public License v3 or later; the full text is in `LICENSE` |
| Other documents | `SSOT.md` (the fixed facts and rules), `UPGRADING.md` (the notes for each update and the roadmap), `CHANGELOG.md`, `LICENSES.md` and `readme.txt` (the owner's guide) |

## Requirements

WordPress 6.7 or later, PHP 8.4 or later, and the Twenty Twenty-Five parent theme, version 1.5 or later. Paulus is a child theme (`Template: twentytwentyfive`) and cannot run without the parent: it inherits every template, pattern and style it does not override itself.

## Installation

1. Upload the theme zip (`paulus-<version>.zip`, currently 2.78.0) under Appearance, Themes, Add New, and activate it. Make the zip with `git archive --format=zip --prefix=paulus/ -o "paulus-$(sed -n 's/^Version: *//p' style.css).zip" HEAD`: it leaves out the keyword research (`docs/`), the changelog and the contributor notes in `.claude/`, as `.gitattributes` marks them, and its top folder is `paulus/`, the theme's own name. GitHub's Download ZIP names its folder after the repository and branch, so WordPress would install a second theme beside this one; do not upload it.
2. Select **Install site content** from the prompt shown on the dashboard and, to administrators, on the front page (the same button is under Appearance, Theme Options, Content). This creates the sections, articles, pages, menus, featured images and site icon, and sets word-based permalinks if they are still plain.
3. Review the Book and Publisher tabs. The order link points to the book's page at Langgam Fikir by default; clear it and the button emails the publisher instead.
4. On later updates, upload the new zip and open any page as an administrator; the structure brings itself up to date. Read UPGRADING.md first: it lists what an update changes on a live site and what it leaves to you.

## Site architecture

The site is arranged as a case file against Paul. Three sections (WordPress categories ordered by the term meta `paulus_order`) hold 56 articles, the English chapters of the book, several of them in parts; each article carries `_paulus_order` (reading order), `_paulus_label` (for example "Count·III", "The vision") and, for parts of a multi-part chapter, `_paulus_series`, `_paulus_series_title`, `_paulus_part_no` and `_paulus_parts`.

```
/                                  Front page, told as a story: hero, the man, the six counts, the witnesses, answers, the Islamic dilemma, the book
/category/the-man/                 Profile, The Roman, The vision (3 parts), The purse, The mind (2 parts), The character (3 parts)
/category/the-charges/             Count·I (1), Count·II (2), Count·III (3), Count·IV (2), Count·V (3), Count·VI (3)
/category/the-witnesses/           The early church, The brother, The Islamic tradition (3 parts), The revelation, Testimony, The region
/answers/                          Short answers to common missionary claims, each linked to its article
/questions/                        A hub of short answers to the questions people search for most, each linked to the article that owns the topic
/paul-at-a-glance/                 The story, ten facts, names, journeys, letters, legacy, quotations and pictures on one page
/islamic-dilemma/                  The "Islamic dilemma" answered from Paul's role, with links to other pieces on it
/meaning-of-the-name-paul/         What the names Paul (Latin Paulus, "small") and Saul (Shaʾul, "asked for") mean, and the Arabic Būlus
/saul-in-the-bible/                King Saul and Saul of Tarsus told apart, with Ṭālūt in the Qurʾān
/missionary-journeys-of-paul/        The three journeys of Acts and the voyage to Rome, and where Paul's letters differ
/was-paul-married/                 What Paul says of his own state, the arguments, and his teaching on marriage
/apostle-to-the-gentiles/          Who gave Paul the title, Peter and the Gentiles in Acts, and the mission of ʿĪsā ibn Maryam to Israel
/original-sin/                     Original sin from Romans 5:12, against Ezekiel 18, the teaching of ʿĪsā and the Qurʾān
/jesus-in-his-own-words/           What ʿĪsā said of God and himself in the Gospels, set beside what Paul said of him
/the-prayer-jesus-taught/          The Lord's Prayer, how ʿĪsā prayed, Paul's confession, and al-Fātiḥah
/an-invitation-to-christians/      A gentle invitation to the Christian reader, built on the fiṭrah as al Faruqi explains it
/journal/                          Dated entries by the author, each with its own address
/the-verdict/                      The epilogue in full
/reference/                        Timeline, glossary, study guide, sources, Paul in the churches
/the-book/                         The book: details, contents, order link, publisher, author
/site-map/                         Every article and page in one list
```

The installer creates the header menu (The Man, The Charges, The Witnesses, The Verdict, The book) and rebuilds it when a new version of the theme changes the structure. The footer menu is built from the site structure by `[paulus_footer_nav]`: "The Case" (the three sections and The Verdict), "The Precedent" (Original sin, ʿĪsā in his own words, The prayer ʿĪsā taught, An invitation), "Reference" (the Reference pages) and "Appendices". The header menu carries none of the four pages under The Precedent, by the owner's choice. Every article opens on a title panel with its illustration, a breadcrumb to its section and part, the standfirst, the byline and, for parts of a series, the other parts. Below the text come the author note, the previous and next article in reading order ("Previous part" and "Next part" inside a series) with a link to the article's questions in the study guide, "More from" the section, and the book teaser. The parts of a series are listed in the title panel below 1240px and in the side rail above it, so no list of parts repeats after the text. Every article reaches a set of study questions, its own or its series'. Inside the text, `inc/article.php` adds Key takeaways above the contents tablet (the article's points, from the Key takeaways and review box on the post screen, meta `_paulus_takeaways`; nothing shows without them) and, before the third section, one line pointing to the article's study questions, or to the next article when it has none. Neither is a call to buy: the book teaser stays where it was, and nothing else sells. On screens 1240px and wider a side rail beside the text lists the parts in Roman numerals and jump links to the references, the reading order and the section.

The structure keeps itself current. The manifest carries a `content_version`; whenever an administrator loads any page and that version differs from the one recorded on the site, the installer runs and adds new articles, labels, descriptions, images and menu entries. Text is refreshed only where a post still matches a version the theme shipped (`prior_hashes` in the manifest, and the hashes recorded at install); anything edited by hand is left alone.

Running the installer again is safe. It leaves existing text alone, moves articles into their current sections, restores reading order, and moves pages from earlier versions under Reference. The Install or update button runs under the same lock as the automatic sync and records the content version it reached, so a press of it while a sync runs in another tab cannot create an article twice, and the next page load does not run the pass again. The first install names the site only where it has no name of its own yet (an empty title, or the one the WordPress installer puts in); a title chosen before the theme arrived is kept. Sections, articles and pages that a newer version has dropped stay on the site but drop out of the menu and the reading order; delete them by hand if you do not need them.

## Theme Options

| Tab | Controls |
| --- | --- |
| Book | Titles in Malay and English, bibliographic data (ISBN, OCLC, extent, format, printings), description, price, order link; the author note (links allowed), the author's website, YouTube channel, social profiles (one URL per line, platform detected from the address) and other books; the image licence used in structured data |
| Catalogue record | The book's library record for the book page: title and statement of responsibility, physical description, language, notes (one per line), subject headings (one per line), ISBNs as catalogued (one per line) and Bib ID. Edition, imprint and OCLC number come from the Book tab |
| Publisher | Name, registration number, email and website (shown on the book page); address and telephone, published in the structured data only |
| Colors | First-century ornament switch (on by default). Named scheme: Ochre (book cover, default), Vellum, Oxblood, Ink, Paper, Graphite |
| Pullquotes | Every article and Journal entry, and eleven reader's guides, show one sentence of their own as an inscribed tablet: a limestone face between two Greek-key bands, the quotation mark struck on a bronze prutah over the top edge, the words in the heading face and the key phrase in the accent colour. With the Ornament switch off it is plain: double rules, and the mark in a diamond. The sentences are in `content/pullquotes.json` (`text`, `strong`, optional `at` from 0 to 1 for the depth). A post with no entry, or one edited so that the sentence is gone, gets a sentence picked from its own text. A Pullquote block placed in the editor takes the same look and replaces the automatic one. On by default; the switch is in Theme Options, Reading. The card is hidden from screen readers, search snippets, print and the PDF, since its words are already in the text (`inc/pullquote.php`, `assets/css/pullquote.css`, `assets/css/ornament.css`) |
| Pen marks | A few words in thirteen texts, and the key phrase of each pullquote, are underlined, circled, highlighted or bracketed as if by hand when the reader reaches them, in the scheme's colours. The words are in `content/pen-marks.json`; `inc/pen.php` marks them, `assets/js/pen.js` draws the strokes as SVG and draws them again when the lines break differently, and `assets/css/pen.css` colours them. Without the script the words have a plain underline or tint; with reduced motion the ink is at rest; print and the PDF leave it out. An editor marks other words with `[paulus_pen style="circle"]words[/paulus_pen]`. The switch is `pen_marks`, under Reading, on by default |
| Reading | Five reading aids, each on by default. The progress bar can be shown on articles, Journal entries and pages (each its own switch), at the top or the bottom of the screen, 1 to 12 pixels high, in a bar colour and a track colour (hex codes; left empty they follow the colour scheme), and is chosen on the server so a page that should not have it never loads it. The other aids: the left and right arrow keys for the previous and next article in the reading order (ignored in form fields and while the image viewer is open); a resume prompt on long articles and pages, which offers to return a reader to the section where they stopped and never moves the page by itself (position kept only in the reader's browser, for sixty days, and cleared on reaching the end); a copy-link button in the share row; and a back-to-top button. All respect reduced motion and are left out of print. Two switches for articles, both on by default: Key takeaways above the contents (`article_takeaways`), and a one-line next step before the third section (`article_mid_next`) |
| Media | Keep only the original of each upload (no resized copies), and never scale down large uploads |
| Login | The portrait in the login page's medallion, a logo image address in its place, the tagline, the Greek inscription, application passwords (off by default; option `login_app_passwords`) and the security headers (on by default; `security_headers`). See The login page |
| Security | Turn off XML-RPC, allow REST changes only from a logged-in browser, hide the user list from visitors (`sec_hide_authors`, on), hold suspected gambling spam as Pending, and answer 410 Gone on the address of removed spam. Below them: the spam scan and the security log |
| Maintenance | Maintenance mode (the file `.paulus-maintenance`; option `maintenance_mode`) and the email when new fatal errors appear (on; `error_alerts`). See Maintenance and the error watch |
| Contextual links | Links from the first mention of a subject to the page that treats it: a switch and a limit for links to this site (0 to 15) and to other sites (0 to 10), more phrases as `phrase \| address`, and slugs that never get links. See Links in the text The same tab holds the switch for Bible reference links (`bible_links`) and the address of The Bible Exposed (`bible_links_base`). |
| Journal | The Journal's title, introduction and search description, and the lead and list: category tabs, arrows and motion, an accent colour (`ll_tabs`, `ll_motion`, `ll_accent`; filters `paulus_lead_list_show_tabs`, `paulus_lead_list_motion`, `paulus_lead_list_accent`) |
| Front page | Search title (shown before "\| Apostle of Doom", up to 32 characters), meta description, kicker, heading, subheading, introduction, hero image, footer description and footer badges (links and images) |
| Content | Site structure installer, with the structure version on the site beside the one shipped |

The screen is styled after the site: a masthead with the site icon, "Theme Options" in Cinzel capitals, a one-line description and a version badge; a row of tabs, each with an icon, that scrolls sideways on a narrow screen and answers the arrow keys, Home and End; and one card per tab, headed by the tab's icon and a note on what it holds. Inside a card each field is a row, label on the left and control on the right, stacked below 782 pixels. Switches stand for every on-off setting, sliders show their number as they move, the progress-bar colours use the WordPress colour picker side by side, and the schemes and portraits are picture cards. The screen takes the colours of the active scheme, and previews a new one as soon as another scheme is picked (`assets/js/admin.js`); the fields themselves stay on light cards in every scheme. A sticky bar keeps "Save changes" in reach. On this screen only, the admin footer reads "Paulus, built by MENJ for Apostle of Doom", with MENJ linking to https://github.com/menj (the theme header's Author and Theme URI), in place of WordPress's line, and shows the theme version in place of WordPress's.

Defaults live in `paulus_defaults()` in `inc/defaults.php`. The fields themselves, their types and their sanitising are in `inc/options-fields.php`; the tabbed screen that renders them is in `inc/options-render.php`.

## Structure

```
paulus/
  assets/css/     theme.css, schemes.css, ornament.css, fonts.css, print.css, admin.css, article.css (the article page's additions), pullquote.css (the pullquote; its tablet form is in ornament.css), pen.css (pen marks), front.css (the front page, loaded there alone), mobile-first.css (small-screen corrections, after theme.css), lead-list.css (the head of the Journal), justify.css, login.css, security.css, error-page.css, and one sheet for each built-in module under its name (`paulus-cite-*`, `paulus-consent`, `paulus-mark-*`, `paulus-wiki-card*` and the rest)
  assets/js/      admin.js, lightbox-init.js (editor images into the lightbox), reader.js (section marking in the article rail), print.js (Print and Save as PDF), pen.js (pen marks), tablets.js (the wax tablets, front page alone), lead-list.js and lead-list-enter.js (the head of the Journal), login.js, security.js, the scripts of the built-in modules under their names, vendor/html2pdf.bundle.min.js (0.14.0, MIT; the unminified bundle and the licence files sit beside it)
  assets/fonts/   WOFF2 fonts (Cinzel, Dubidam and Dubidam Arabic, Sabon Next LT, EB Garamond, Special Elite, Arslan Wessam, KFGQPC HAFS Uthmanic Script)
  assets/icons/   share marks from the Minimalist Social Icons pack (facebook, x, whatsapp, telegram), the theme's email, print and search marks, a Save as PDF mark (a page with a folded corner and a download arrow, drawn in the text colour like the rest), and social/ with the full pack (45 platforms) for the footer
  assets/images/  cover, publisher logo, author portrait, seven illustrations and their variants, site icon
  LICENSE         the GNU General Public License, version 3, in full
  LICENSES.md     the theme's licence and what is bundled with it, in one document
  docs/           keyword-map.csv: every keyword from the Semrush research, its cluster, and where it is worked into the site
  dropins/        the maintenance, database-error and PHP-error pages, copied into wp-content (see Error pages)
  UPGRADING.md    what each update changes on a live site, and what it leaves to you
  content/        manifest.json, images.json (image titles, alt text and figure credits), articles/ (the texts the installer writes); all JSON, read and never executed
  inc/            defaults, options-fields and options-render, shortcodes, front-page (the front page's sections and the six pairs of texts), structure, importer, dev-files (the development files clean-up), redirects (every 301, through Rank Math's Redirections only), seo, schema-deep (structured data), figures (church photographs and their credits), media, journal, lead-list (the featured block at the head of the Journal), justify (justified text), contextual-links (in-text links to approved sites, set under Appearance, Contextual Links), quran-text (re-encodes Quranic verses for the Uthmanic face as they render), cite (citation boxes and exports, files in `inc/cite/`), abstract-box (the abstract box, files in `inc/abstract-box/`), read-more (the Journal fold, files in `inc/read-more/`), mark (the end mark, files in `inc/mark/`), hreflang (hreflang tags, files in `inc/hreflang/`), forms (the form editor and mail, files in `inc/forms/`), consent (the consent API, files in `inc/consent/`), wiki-card (Wikipedia cards, files in `inc/wiki-card/`), tags (the six lowercase tags of each item, tied to the glossary, `content/tags.json`), plugin-retire (switches off a plugin the theme has taken over), dashboard, bible-links (Bible references link to The Bible Exposed), links (contextual links in the text), unlist, search-permalinks, hide-login, login, dropins (error pages), honorific (calligraphy after ʿĪsā's name), search (header search, results), article (dates, Key takeaways, the mid-article next step, the study questions' FAQPage), hardening (the user list hidden from visitors)
  parts/          header, footer
  templates/      front-page, single, page, category, page-book, search, 404, and the Journal's archive-paulus_journal and single-paulus_journal
```

Color schemes are pure CSS: the active scheme is written as a body class, and `schemes.css` remaps the theme.json preset variables. No inline CSS or JavaScript is emitted.

## The front page as a story

The front page reads as one case, top to bottom, the order a hearing runs in, and is made of what a reader of first-century Jerusalem would know: red letters cut in limestone, with points between the words, like the warning stones of the Temple; a charge read from wax tablets; and a list of witnesses sealed in the groove of a deed. Its red titles are in Cinzel, the alphabet of the stonecutters, and the headings under them in the theme's display face, as on the rest of the site. The Man and The Witnesses open with the question they answer and the bridging line (`question` and `bridge` in `paulus_front_story()`, `inc/structure.php`), under a line with the section's Greek inscription. Its shortcodes are in `inc/front-page.php`, its styles in `assets/css/front.css`, loaded there alone.

On a wide screen the hero gives its text and the portrait a column each, so they cannot meet. The text starts under the title and takes its size from the portrait's height (`--tall` and `--rest` in `front.css`). Every title is sized to its line from the width of the grid (`--w`).

Buttons take the theme's corner radius (`--t-radius`, 6 pixels), as the header's do, and the tablet's frame has the same. Titles, rules, borders and the book's field keep square corners, as cut stone does.

The Charges keep the look they have had since the ornament came in: the heading over its rosette, and the six counts struck on bronze coins under wave borders, in an open list beside the tablet. Each coin turns up one of six wax tablets. On each the words of Paul stand in the wax and the words of ʿĪsā ibn Maryam are cut in the wood beneath, where a message could be hidden (Herodotus, *Histories* 7.239). The reader scrapes the wax off with a mouse, a pen, a finger or the button (`assets/js/tablets.js`, no dependencies). The pairs are in `paulus_tablet_pairs()`. Both texts are always in the page: screen readers read them, and without script or in forced colours they are printed one under the other.

| Step | Section | Its job in the story |
| --- | --- | --- |
| Hero | `[paulus_hero]` | Front-page hero: kicker and the site's Greek on one line, the heading across the page, subheading, the author's name in capitals (from the Book tab), lede, one button and the link to the book, portrait cutout, and the meander at the foot |
| First, the man | The Man | Who sent him? The coats at the stoning, the road, the title |
| Then, the charges | The Charges | Did the message arrive? The six counts on their coins beside six wax tablets to scrape, with the measure to read first |
| Next, the witnesses | The Witnesses | Who vouches for him? The testimony, from James to Paul's own side |
| Then, the replies | Answers to missionary claims | The objections heard most often, each answered briefly, with the front page's `FAQPage` built from them |
| The hardest objection | The Islamic dilemma | The strongest argument against the case, with a link to its full answer |
| Last, the whole case | The book | The next step: the book the case is drawn from |

The three sections follow their reading order on the site (`paulus_order`: the man, the charges, the witnesses), so the front page, the menu and the Site map tell the case in one order. The setup prompt sits under the hero for administrators until content exists. A front-page template saved in the Site Editor keeps its own order; reset it to take this one (see UPGRADING.md).

## Shortcodes

| Shortcode | Output |
| --- | --- |
| `[paulus_hero]` | Front-page hero: kicker and the site's Greek on one line, the heading across the page, subheading, the author's name (from the Book tab), introduction, one button and the link to the book, with the portrait cutout beside them |
| `[paulus_front_part part="the-man"]` | The Man or The Witnesses on the front page: name and Greek inscription, question, bridging line, and one entry for each article or series |
| `[paulus_tablets]` | The Charges on the front page: the heading with its rosette, the six counts on coins, and six wax tablets to scrape, with a link to each count, "The measure" and The Verdict |
| `[paulus_setup_prompt]` | Install prompt on the front page, administrators only, until content exists |
| `[paulus_parts]` | Sections with their articles; `part="the-charges"` for one, `part="current"` on section pages; `style="cards"`, `"counts"`, `"text"` or `"list"`. Overview pages show one card per series |
| `[paulus_answers_teaser count="6"]` | FAQ accordion of the first questions from the Answers page; on the front page it stands in two columns on a wide screen |
| `[paulus_dilemma_teaser]` | The Islamic dilemma on the front page: the title, one line and a link to the page. Prints nothing while the page is missing or unpublished |
| `[paulus_journal_list]` | The Journal page: the featured block, then the entries of the current view with date, title and excerpt, the page numbers, the index of months and the feed |
| `[paulus_journal_nav]` | Under a Journal entry: the newer and older entries, which the arrow keys also follow, and the way back to the Journal |
| `[paulus_story step="…"]…[/paulus_story]` | A step of the front page's story: a label and one bridging line from `paulus_front_story()`, then the enclosed section. Prints nothing when the section prints nothing, and the section alone for an unknown step. With `section="default"` or `section="charges"` it also prints the front-page section wrapper (`.paulus-front__section`, with the `--charges` modifier), so an empty section leaves no blank band |
| `[paulus_pen style="underline"]words[/paulus_pen]` | The words with a pen mark: `underline`, `circle`, `highlight` or `bracket` (beside the whole paragraph). The words are plain while the Pen marks switch is off |
| `[paulus_page_hero]` | Title panel for articles, pages and section pages; on articles the byline sets the author's name alone in Cinzel capitals as a signature, with the reading time in the label face beside it and, on a line below, the date it was published and the date it was updated when that is a later day, then "Last reviewed" when the article has a review date (`paulus_article_dates_html()`). The panel is a region named by its title, so its content sits inside a landmark. It carries the share links (Facebook, X, WhatsApp, Telegram, email, plain links; marks from the Minimalist Social Icons pack, inlined by `paulus_icon()`, which accepts only plain slugs as icon names and never passes them through `sanitize_file_name()`, since that rewrites a name such as "pdf" to "unnamed-file.pdf") |
| `[paulus_article_rail]` | Side rail, sticky, 1240px and wider: the article's sections with the current one marked, the parts of the chapter, and apparatus links |
| `[paulus_series_nav]` | "This series" list of a chapter's parts. No template places it since 2.26.5; available for manual use |
| Share row (`paulus_share_links()`, in the title panel) | Not a shortcode. Print, Save as PDF, copy link (Theme Options, Reading), then the networks and email |
| `[paulus_article_nav]` | Full-width limestone band under the meander: previous and next in reading order, and the study-questions link as a pill (a question-mark roundel, the label, and the number of questions in the set, counted from the Study guide page) that fills with the accent colour on hover |
| `[paulus_related]` | "More from" the article's section |
| `[paulus_about_author]` | Nothing; retained so older customised templates neither duplicate the author card nor print the raw shortcode. The card renders automatically above the footer on every page |
| `[paulus_book]` | Book panel; `full="1"` adds the publisher's name, registration number, email and website, and makes the title the page's h1. The order button reads "Order the book" |
| `[paulus_book_teaser]` | Book panel at the foot of the front page and every article: cover, kicker, Malay title and English title, one-paragraph case for the book, format, pages, publisher, ISBN, an Order button with the price, and a link to the book page |
| `[paulus_catalogue]` | The book's library catalogue record as a list of label and value (title, edition, author, publication, physical description, language, notes, subjects, ISBN, Bib ID, OCLC), on the book page under "Catalogue record"; the contents are left out, since the page lists them |
| Answers page navigation | Not a shortcode: a `the_content` filter (`paulus_answers_navigation()`) builds, from the question headings as the page renders, a numbered index of the questions (thirteen) under the introduction (`#questions`), a link mark (#) on each question shown on hover or focus, and "All questions ↑" after each answer. The question anchors are the heading ids in the page, for example `/answers/#was-paul-an-apostle` |
| `[paulus_download file="…"]Label[/paulus_download]` | A download link to a document bundled in `assets/docs/` (plain file names only). The archive of Dale B. Martin's notes uses it for the original PDF |
| `[paulus_sitemap]` | The Sitemap page at the wide width (the page body widens to 1,180 pixels only when it holds the Sitemap). Each section is a card with its picture, Greek inscription, description and article count, over its articles in three flowing columns, each with its own picture, label and title, a series' parts beneath its first. Then four cards, each with a drawn icon (`scales`, `book-open`, `paperclip`, `quill` in `assets/icons`): the Verdict and the book, Reference, Appendices and the Journal, every page with its picture (the author's portrait and the book cover where a page has no featured image; the illustration named in the manifest should an article's attached image be missing). Titles at about 18 pixels |
| `[paulus_chart id="…"]` | A data chart from `inc/charts.php`, drawn as labelled HTML bars in the scheme's accent, values written out, with its source linked beneath. Three kinds: paired bars (two years per row), diverging bars (losses left of a centre line, gains right) and single bars on a scale with zero and marker lines. Rows the text discusses are drawn at full strength. In chapter sources, `{{chart:id}}` places one. Four charts from the Pew Research Center, on *The Verdict*: share of the world's population 2010 and 2050, net switching 2010–2050, where the world's Christians live 2010 and 2050, and change in population size 2015–2060 |
| `[paulus_children]` | Child pages with summaries (Reference) |
| `[paulus_page_list]` | Every page with its summary (Sitemap page) |
| `[paulus_404_quip]` | The 404 page's heading: one of eight excuses for the missing page in Paul's own manner, chosen at random, with its source and a "Hear another excuse" link |
| `[paulus_404_links]` | Section and page links for the 404 template |
| `[paulus_link slug="..." /]` | Link to an article or page by slug, labelled with its current title. Enclose text (`[paulus_link slug="..."]text[/paulus_link]`) to set the label; add `anchor="s-section-slug"` to open a section (section ids are `s-` plus the heading, sanitised) |
| `[paulus_footer_brand]` | Footer brand block: wordmark, site description, publisher credit, social profiles |
| `[paulus_footer_social]` | The social profiles from Theme Options as a row of marks |
| `[paulus_footer_nav]` | Footer menu: The case, Reference |
| `[paulus_colophon]` | Footer credit in the tablet: a statement that the site's English text is drawn from the Malay original, then author, title, edition, imprint, ISBN and OCLC number, in three or four lines; edition and imprint follow the library record (Book tab) |
| `[paulus_figure name="…"]Caption[/paulus_figure]` | A bundled photograph as a captioned figure with its credit line, opening in the lightbox |
| `[paulus_search_toggle]`, `[paulus_search_form]`, `[paulus_search_results]` | Header search button and panel, the 404 page's form, and the results list |
| `[paulus_footer_badges]` | The badges from Theme Options, in the footer base row |
| `[paulus_article_meta]`, `[paulus_gallery]` | Retained from earlier versions |

The glossary page gains a letter index and per-letter anchors through a content filter; the footnotes list gains the `paulus-references` anchor the rail links to.

## Author card and footer

Two blocks are built from Theme Options, so they read the same wherever they appear: the author card, on articles and the book page, and the footer, on every page.

The author card: the author's portrait in a medallion (`assets/images/author-portrait.avif`, on the scheme's accent colour, or bronze with the ornament on; a monogram of his initials stands in if the file is missing), his name as a plain heading (the link to his website sits in the bio, where the first mention of his name carries it), the bio, and his other books behind a disclosure. The bio accepts links and light emphasis (`a`, `em`, `strong`, `cite`), filtered through `wp_kses`, and its links sit inside the text. A bio saved as plain text by an earlier version gets them added in place: the first mention of the author's name, his apologetics site, his YouTube channel and the publisher each link to the address set for it in Theme Options, and a bare "bismikaallahuma.org" is shown as "Bismika Allahuma". The card appears on articles and on the book page, the author's own writing, and nowhere else: listings, reference pages, search and the 404 page have nothing to attribute. It follows the text directly, after its references and before the series list, reading-order band, related links and book panel, which is where readers look for who wrote what they have just read. It is attached to the post-content block as that renders, so it also appears on templates customised in the Site Editor, which are stored in the database and never see changes to the theme's template files.

The footer itself is a brand block (the site icon and wordmark, the site description, the publisher credit and the social profiles) beside the link columns, filling the width. The wordmark is the site title from Settings → General, with the icon set under Site Identity beside it (outside the link, so only the wordmark is linked), or the bundled `site-icon-96.avif` when none is set; the description is the Theme Options footer description or, when that is empty, the WordPress tagline from Settings → General, followed in the same paragraph by the publisher credit, "Published by Langgam Fikir (Seri Kembangan, Selangor: 2025).", the place taken from the imprint on the Book tab and the year from "First published". The book is promoted by the header's The book button and the book banner under each article, so the footer carries no card of its own. The header masthead is a wordmark alone, set in the muted ink on the front page so the hero title leads.

Social profiles are one field: paste one profile URL per line and the platform is read from the address, with its mark drawn from the bundled Minimalist Social Icons pack (45 platforms, in `assets/icons/social/`, loaded only when used). A platform the pack does not cover is still linked, by name. The marks are drawn in the text colour, so they follow the scheme; a few in the pack hard-code black, and `paulus_icon()` converts that as it loads them. The same URLs join the author's `sameAs` in the structured data. Other pages about the author (a Wikipedia article, LinkedIn, the author's blog) go in "Other pages about the author", one URL per line: this field feeds only `sameAs`, never the author card (the blog is in the card because it is also the author website), ahead of the author's own sites, on every page, Rank Math's author node included.

## Responsive behavior

Checked at 1440, 1240, 1024, 861, 768 and 390 pixels on seventeen page types: no horizontal scrolling at any width. The comparison tables scroll inside their own frame on narrow screens.

| Width | Layout |
| --- | --- |
| 1240px and above | Side rail beside article text |
| 961px and above | Front-page hero sized to the screen's height as well as its width, so its button is on the first screen (checked at nine sizes from 360×640 to 1920×1080; a window about 600 pixels high can leave it just below); the coins stand beside the tablet |
| 960px and below | Front page in one column: title in two lines, claim and button before the portrait; the counts are a row of six coins over a tablet that runs to both edges |
| 861px and above | Title panel in two columns, image under the arch, minimum 560px tall; colonnade hairlines between listing and footer columns; footnotes in two columns; sources in two columns |
| 681 to 860px | Title panel stacks, image in a 16:9 frame; book panel in two columns down to 701px |
| 600 to 1023px | Menu button replaces the header menu, by the theme's own rules; below 600px WordPress does the same |
| 561 to 700px | Book panel stacks; cards in two columns |
| 560px and below | Single column throughout; opening paragraph set ragged with a smaller drop cap; series list stacks |

On touch screens and below 861px, small inline links (breadcrumbs, series parts, "About the book", "Full evidence", footer links) get a 44-pixel tap area without changing the layout.

## Content

Every text the installer writes into the database (articles, pages, Journal entries) ships as a JSON file in `content/articles/`, one per text: `{"name": "churches.json", "format": "wordpress-post-content", "md5": "…", "content": "…"}`, and the manifest names each by that file (`'file' => 'churches.json'`). `paulus_content_file()` is the only reader. It accepts a plain name (letters, digits, hyphens, with or without `.json`; any other ending or a path is refused), opens only `content/articles/<name>.json`, and refuses a file that is not well-formed JSON of that format, does not name itself, or does not match its MD5; nothing is installed from a refused file. The records each site keeps of the texts (the shipped hashes that tell an edited article from an untouched one, and the hand edits kept) are keyed by the same `.json` names; sites that recorded them under the earlier `.html` names have them renamed once by `paulus_migrate_text_names()`. JSON is the only format read to fill the database, and these are the only content files the theme carries. The block templates in `templates/` and `parts/` are `.html` because WordPress reads a block theme's templates only from `.html` files; WordPress renders them from disk, and the theme never writes them into the database.

The articles are full English chapters of the book, with every quotation the book gives. Long chapters are split into parts (`series`, `series_title`, `part_no`, `parts` in the manifest). Overview pages show one card per series with the number of parts; section pages list every part; the reading order runs part by part, and each article's breadcrumb shows its place in the series.

Every New Testament passage is quoted in the Greek of the SBL Greek New Testament (Holmes, 2010; apparatus sigla stripped; credited in LICENSES.md) with an English translation beneath it: the English Standard Version (ESV) in the Journal from November 2026, and the King James Version in articles not yet converted, both quoted verbatim and cited together in one footnote; Old Testament passages are quoted in the King James Version alone. Rabbinic, Arabic and Greek sources are given in the original script with transliteration and translation. Where the book quotes an English source in Malay translation, the footnote says "as rendered in the Malay edition of the book."

The articles are edited in place, in `content/articles/*.json`: change the `content` string and set `md5` to the MD5 of the new text, or the installer refuses the file. Footnotes are numbered in reading order (`<sup><a href="#fn…" id="ref…">n</a></sup>` in the text, an `<ol class="footnotes">` at the end); a scripture block is a `<blockquote class="scripture">` with the Greek in `<p class="greek" lang="grc">` above the King James wording; a figure is `[paulus_figure name="…"]caption[/paulus_figure]` and a chart `[paulus_chart id="…"]`. Until 2.62.38 the articles were built from drafts in `content/src/` by `build.py`; both were removed, since the site never used them, and are in the repository's history at commit `aaefa32`.

### Editorial conventions

- **Two Pauls.** A charge against Paul himself rests on the seven letters scholars accept as his (Romans, 1 and 2 Corinthians, Galatians, Philippians, 1 Thessalonians, Philemon), with Acts as a later and weaker witness. A charge against the religion may draw on all thirteen letters, because the church received them as his. Any other letter is introduced as "written in his name"; Hebrews is never called Paul's. The method is set out on the site in *How Paul came to own the New Testament*, section "Two Pauls".
- **Cross-references.** Any mention of another part of the site in running text ("set out under Count·II", "treated in The Islamic tradition", the book's title) is a `[paulus_link]`, pointing at the article, or the section, that holds the material.
- **Translation.** The English Standard Version is the standard of the site from November 2026 (declared on the Sources page). Journal entries quote it; articles written earlier still carry the King James Version and are converted in stages. Crossway allows up to 500 verses of the ESV without written permission, never half of one book, and never 25% or more of the work; the ESV may not appear in material released under a Creative Commons licence. Converting the articles, which hold about a thousand references, needs written permission or a licence from Crossway first.
- **The Qurʾān.** Always quoted in English from Abdullah Yusuf Ali, word for word, in the wording the later editions print, with "Allah" for "God" and "messenger" for "apostle". `tests/quran-translation-test.php` fails if an article names another translation.
- **Verification.** Every verse is quoted verbatim from the ESV (Journal) or the KJV (older articles) and the SBLGNT, ESV text taken from the ESV API and never typed from memory, with the Crossway notice (`[paulus_esv_notice]`) under every page that quotes it; every scholarly or historical claim added to the site is checked against a live source first, and figure licences against their Commons page.
- **Figures.** Roughly one figure for every 700 to 800 words (two from about 1,200 words, three from about 2,000), one per section at most, none in the first screen or in the closing section, and no work shown twice anywhere on the site. Each must document the claim of the section it sits in.

The installer protects hand edits field by field, against a record of what the site last received: body, title and excerpt each keep their own baseline, as do an article's category and a page's menu order and template. An edit to one never blocks an update to another, and an edited field stays edited through later releases. An empty summary takes the theme's only until a baseline for it is recorded; from then on a summary the owner blanked on purpose stays blank. Where no baseline has been recorded yet, as on a site upgrading from an earlier version, a value that differs from the manifest is left alone and is never assumed stale. A sync that fails part way is not recorded as complete, so the next page load retries it.

## Search engines

The theme covers the on-page basics itself and gives way to Yoast, Rank Math, All in One SEO, SEOPress or The SEO Framework when one is active.

- Titles: every page is titled "<page title> | Apostle of Doom" in at most 50 characters (`PAULUS_TITLE_MAX`), leaving 32 for the page's own part. Each article, page and section ships with a short search title (`seo_title` in the manifest, `_paulus_seo_title` on posts, `paulus_seo_title` term meta on sections); where none is set the page title is cut at a word boundary. Search results read "Search: <terms>", the 404 page "Page not found".
- Meta descriptions: every article, page and section ships with one of 120 to 130 characters, specific to the page and closing on a quiet invitation to read on. Output is capped at 130 (`PAULUS_META_MAX`) however a description was entered. Edit both fields in the "Search title and description" box in the editor sidebar; the front page's are under Theme Options, Front page. On sync, a shipped title or description is written only where the field is empty or still holds a value the theme shipped earlier (`prior_meta` in the manifest).
- With Rank Math or Yoast active, the theme supplies its title and description to the plugin through the plugin's own filters, including the Open Graph and X tags, so the format holds on every page. A title or description typed into Rank Math's own box for a post, page or section is kept.
- Rank Math counts as active only once its front end runs: until its setup wizard is completed or skipped it prints nothing, and the theme covers the page meanwhile. Under Rank Math the theme's robots choices (unlisted posts, date archives) go through `rank_math/frontend/robots`, since Rank Math removes WordPress's `wp_robots` filters; unlisted posts leave its sitemap (`rank_math/sitemap/posts_to_exclude`); its author sitemap lists no one, the author archive being a redirect; the Journal is put in its sitemap once (`paulus_journal_sitemap_on()`, recorded in the option `paulus_journal_sitemap`), and each Journal year and month keeps its own canonical (`paulus_journal_canonical()`); and its author node, named after the WordPress user, is recognised by its address and given the author's page as `url`. Tested against Rank Math 1.0.279.
- Open Graph and Twitter card tags on every page, with the article's illustration or the portrait.
- Canonical links on the front page, on archives (a section, the Journal, a tag or a date) and on search results, which WordPress core covers only for single posts and pages. The second and later pages of an archive carry a title and a description of their own ("The man: Paul of Tarsus, page 2"; "Page 2. Who was ..."), so no two pages share them.
- One author, so no author archive: `/author/<name>/` goes to the author's page (else the front page) with a permanent redirect, and the users are left out of the XML sitemap. The date archives of articles ask not to be indexed; the Journal's month and year pages, with descriptions of their own, are not date archives and stay indexed.
- Checked page by page against Google's SEO Starter Guide and its list of supported structured data (2.62.33): every page in the sitemap has its own title and description within the lengths shown, one h1 and an unbroken heading outline, alt text on every image and a canonical that names itself; the 404 page answers 404; search results are `noindex`; the Article, BreadcrumbList, Organization, ProfilePage and image-metadata nodes carry every property Google requires. An archive's canonical, og:url and WebPage node name the archive itself, with the page number from the second page on (`paulus_archive_url()`), never the first post in its loop or page one.
- Structured data, following Google's list of supported types: Organization (the publisher, with its own logo) and WebSite on every page; Person for the author, with his portrait as `image` and `sameAs` for his sites and social profiles; BreadcrumbList on every page below the front page, section pages included; Article on articles, with publisher, word count, section, series position and image metadata (caption, creator, credit and a licence, the illustrations being public domain); Book on the book page, with ISBN, OCLC as a typed identifier, extent, format, language and offer, all read from Theme Options. Language follows the site's own locale. Types Google lists for other kinds of site (Recipe, Event, Job, Product, Video, Q&A forum and the rest) do not apply and are left out.
- With Rank Math active the theme adds only the types missing from Rank Math's own graph for that request, through its `rank_math/json_ld` filter, so Rank Math owns everything it manages and nothing is duplicated; in practice this means the Book, which Rank Math has no type for, a section's ItemList, the Answers FAQPage and the ImageObjects of the photographs in the text, each added as its own node. If Rank Math is publishing no graph at all, the theme prints its own. The other four plugins cannot be inspected the same way, so alongside them the theme adds the Book only.
- Word-based URLs: the installer sets `/%category%/%postname%/` if permalinks are still plain.
- Descriptive alt text on every bundled image.
- A 404 page with a random excuse in Paul's manner (see `[paulus_404_quip]`), links to every section and a search box, and an HTML sitemap at `/sitemap/` (`/site-map/` before 2.25.4, now a permanent redirect). WordPress supplies the XML sitemap at `/wp-sitemap.xml`.

## Search

A magnifier on a bronze prutah beside the header menu opens a search panel under the header on every page; it is built on `<details>`, so it works without JavaScript and on phones beside the menu button. Results (`templates/search.html`, `[paulus_search_results]`) cover articles and pages, not attachments, twenty to a page, each numbered with a Roman numeral on a prutah and carrying its section and label, its title, and an excerpt around the first match with the search terms marked (the terms are matched in the plain text and each piece escaped afterwards, so a term such as "quot" or "amp" cannot split an entity, and the numbering follows the query's page size); a search with no results offers the section links. The `<title>` strips tags from the terms. The 404 page uses the same form. WordPress marks search results `noindex`.

## Structured data

The theme publishes one linked graph per page: Organization (the publisher, with a structured PostalAddress and an international telephone number, which appear in the structured data only), Person (the author, with portrait and sameAs), WebSite (with a SearchAction), BreadcrumbList, and a page node typed by the page: Article on chapters (with its illustration, series position and the book it is based on), CollectionPage with an ItemList of chapters on sections, FAQPage on Answers (every question with its accepted answer and its own `url`, the page address with the question's anchor), ItemPage with the Book on the book page, SearchResultsPage on search, WebPage elsewhere; an archive (the Journal, a date or author archive, a later page of a section) gets its own WebPage node at the archive's address, page number included, rather than being described as the first post in its loop. Every photograph in the text is an ImageObject carrying its licence, credit, creator and the Commons page as `acquireLicensePage`. Beyond what Google reads, every kind schema.org has for what a page holds is used (2.62.34): see the table under Structured data in depth, and the entities, some ninety people, places, works, groups and councils, each joining a page's graph only when its text names it. With Rank Math active the theme adds only what Rank Math's graph lacks, inside that graph; with other SEO plugins it adds only the Book.

## Print and PDF

`assets/css/print.css` loads with `media="print"` on every page. It removes the header, footer, rail, share row, series lists, reading-order band, related links, book panel and author note; sets black Garamond on white at 11pt with A4 margins and a page number ("2 / 3") at the foot of every page; shows the site's name above the head and the page's address under the byline (`.paulus-print-only`, hidden on screen in theme.css and shown in print and in the PDF sheet); sets the title and standfirst on the left, subheadings (h2, h3) unhyphenated and kept with the paragraph that follows, and the ESV notice small at the end; keeps the breadcrumb, title, standfirst and byline as a ruled head; prints the Greek and the King James text together; keeps quotations, headings and footnote entries from breaking across pages; prints external link addresses after their text; and sets the references in one column under a rule.

Every article's share row has a Print button, which opens the browser's print dialog, and a Save as PDF button. The PDF button loads html2pdf.js (bundled, 0.14.0, MIT) on first use, builds an off-screen sheet from the title panel and the text, styled by the `.paulus-printsheet` rules in theme.css, and saves it as `<slug>.pdf` on A4 at two-times resolution. html2pdf.js renders through a canvas, so the PDF is an image of the page; for selectable text, the Print button with "Save as PDF" as the printer gives a text PDF. If the library fails to load, the button falls back to the print dialog. html2canvas cannot read `color-mix()`, so the sheet rules use plain colours where the screen rules use it.

## Performance

What the theme does: fonts are subset to the Latin, transliteration, punctuation and Greek ranges the site uses (Arabic fonts untouched), which cuts the seven first-paint fonts from 665 KB to about 390 KB; the three fonts painted above the fold are preloaded so they load alongside the stylesheets; the hero portrait is served at 480, 720 and 962 pixels through `srcset`; every other image is lazy-loaded; the only front-end script is `assets/js/reader.js` (about 1 KB, deferred, articles only), which marks the current section in the rail. On the server, the reading-order query (`paulus_chapters()`), asked for from five places on an article, runs once a request; the structured-data pass encodes the graph once for its entity lookups and finds the mentions of a text once; option reads build the defaults once a request; and the Journal's month index is kept in a transient for a day, cleared when an entry is saved, trashed or deleted.

What only the server can do: send `Cache-Control` headers for `/wp-content/themes/paulus/assets/`, and enable gzip or Brotli compression. Asset URLs carry the theme version as a `?ver=` query string (from `wp_enqueue_style`/`wp_enqueue_script`'s own versioning, not the file name), so a year-long lifetime only stays correct for caches and CDNs that include the query string in their cache key (most do by default; check a CDN that strips query strings from static assets). Third-party scripts (Google Tag Manager and analytics plugins) load outside the theme and weigh on the score independently of it.

## Accessibility

Text colors meet WCAG AA against the Ochre ground: ink 6.2:1, muted text 4.7:1, and small accent text (labels, breadcrumbs, links, footer headings) uses a deeper oxblood at 4.5:1 through `--t-accent-deep`; headings keep the lighter oxblood, which clears the 3:1 requirement for large text. Form fields take their background from the active scheme's own surface colour, so the text in them stays legible in the dark schemes as well. Interactive links on touch screens have 44-pixel tap areas.

## Illustrations

Seven illustrations are bundled: the cover portrait (redrawn in 2.39.0 as an engraving with a Roman gladius, the short sword of Paul's century, in place of the medieval sword with a crossguard), the decayed saint, the horned figure, the dunce, the "bastard" cap, the horned figure in the cap, and the grinning horned figure. Each carries a reading (the man himself, false sanctity, deception, folly, illegitimacy, disguise, the deceiver triumphant), and 32 variants are made from them in the same style: close-ups of the face, close-ups of the hands and scroll, dark ink and oxblood duotones, mirrored versions of the three images without lettering, and limestone duotones. Every article and page has a featured image chosen to fit its topic, and so does each section page, from the `image` key of its entry in the manifest (The man, the mirrored portrait in limestone; The charges, the BASTARD cap in limestone; The witnesses, the horned figure in limestone); the full table of pairings is in CHANGELOG.md under 2.8.1. Each image has descriptive alt text (`paulus_image_alts()`). Illustrations are copied to the media library once; the MD5 of each bundled file is recorded (`paulus_attachment_hashes`), and when a bundled file changes, the next structure sync copies the new file in under a fresh name and points the same attachment at it, so featured images update without new attachments (`paulus_refresh_attachment()`), and the installer copies them to the media library once and leaves featured images an editor sets by hand.

The front-page hero uses a cutout of the portrait with its background removed (`paul-portrait-cutout.avif`) so the figure sits on the page background in every color scheme; any image with a matching `-cutout.avif` file is used the same way when chosen as the hero image. The book page shows the cover. The site icon is a crop of the portrait's head.

## Photographs

Eighty-five figures (churches, paintings, statues, manuscripts, inscriptions, sites, portraits of Isma'il R. al Faruqi and Dale B. Martin, and the author's photographs of the book and its readers on the book page), most of them from Wikimedia Commons and the rest from museum open-access collections and the author, are bundled in `assets/images/church/` at up to 1,400 pixels (two pictures of Paul, `paul-monastery-icon` and `saint-paul-daddi-1333`, are 3,840 pixels high) with 720-pixel versions for `srcset`, with the Commons metadata in `commons-meta.json`. Fetch Commons files through the standard thumbnail widths (for example `1280px-`); Wikimedia refuses bulk requests for originals. `inc/figures.php` registers each with its alt text, author, licence and source page, and `[paulus_figure name="…"]Caption[/paulus_figure]` renders it as a captioned figure with a credit line linking the licence and the Commons page. They appear in every article and on the timeline and the reference page "Paul in the churches"; the woodcut illustrations stay as the featured images. Figures fill the text column; images taller than they are wide are held to 80 per cent of the screen height, and the frame and caption shrink to the image, so no frame ever shows empty space, and each opens in a Lightbox2 viewer (bundled in `assets/vendor/lightbox2/`, 2.12.0, MIT; licence in `LICENSES.md`), styled in `assets/css/lightbox.css`: the caption and credit beneath, "Figure 3 of 8", arrow and keyboard navigation between the figures of a page. Lightbox2 and jQuery load only on pages that contain a figure or an image linked to its file; images added in the editor (Image blocks linked to the media file) get the same frame-fits-image styling and open in the same viewer, with their caption. Without JavaScript the link opens the full-size file. Only public-domain, CC0 and Creative Commons attribution (including share-alike) licences are used, with one exception, and every figure carries its credit. The exception is `paul-monastery-icon`, which is © Monastery Icons and used with permission held by the owner. A figure from outside Commons links its own source page, named by its host; one supplied with no source page takes an empty `source`, and its credit line then gives author and licence only, and its structured data omits `acquireLicensePage`. To add one: bundle the AVIF and 720-pixel WebP files, record them in `sizes.json` and `files.json`, add the entry to `paulus_figures()` and `commons-meta.json`, and place it with `[paulus_figure name="…"]Caption[/paulus_figure]` in the article's JSON (then update its `md5`).

## Koine Greek, one register

`paulus_greek_marks()` in `inc/structure.php` is the one register of the site's Koine Greek: each section or page has a single form, with its sense and verse, each checked against the SBL Greek New Testament.

| Section or page | Greek | Sense | Verse |
|---|---|---|---|
| The Man | ΣΑΥΛΟΣ | Saul | Acts 13:9 |
| The Charges | ΚΑΤΗΓΟΡΙΑ | Accusation | John 18:29 |
| The Witnesses | ΟΙ ΜΑΡΤΥΡΕΣ | The witnesses | Acts 7:58 |
| The Verdict | ΚΡΙΣΙΣ | Judgment | John 5:22 |
| Answers | ΑΠΟΛΟΓΙΑ | Defence | Acts 22:1 |
| The book | ΒΙΒΛΙΟΝ | A book, a scroll | Luke 4:17 |
| Journal | ΓΡΑΦΩ | I write | 1 John 2:1 |
| Timeline | ΧΡΟΝΟΙ | Times | Acts 1:7 |
| Glossary | ΟΝΟΜΑΤΑ | Names | Acts 18:15 |
| Study guide | ΖΗΤΗΜΑΤΑ | Questions | Acts 25:19 |
| Sources | ΠΗΓΑΙ | Springs, sources | Revelation 8:10 |
| Privacy Policy | ΚΑΤʼ ΙΔΙΑΝ | Privately | Mark 4:34 |
| Terms of Use | ΟΡΟΘΕΣΙΑΙ | Boundaries | Acts 17:26 |
| DMCA | ΑΠΟΔΟΤΕ | Render, give back | Matthew 22:21 |
| Contact | ΕΠΙΣΤΟΛΗ | A letter | Acts 15:30 |
| About the Author | Ο ΓΡΑΨΑΣ ΤΑΥΤΑ | The one who wrote these things | John 21:24 |
| Sitemap | ΟΔΗΓΟΣ | A guide | Romans 2:19 |
| 404 | ΑΠΟΛΩΛΩΣ | Lost | Luke 15:24 |
| Login page | ΕΙΣΕΛΘΑΤΕ | Enter | Matthew 7:13, "Enter by the narrow gate" |
| Search button (rollover) | ΖΗΤΕΙΤΕ | Seek | Matthew 7:7 |
| Search field (label) | ΕΡΑΥΝΑΤΕ | Search, examine | John 5:39 |
| Order the book (button) | ΑΓΟΡΑΣΑΤΕ | Buy | Matthew 25:9 |
| Header wordmark | Ο ΥΠΕΡΛΙΑΝ ΑΠΟΣΤΟΛΟΣ | The super-apostle | 2 Corinthians 12:11 (and 11:5), Paul's sneer at the Jerusalem apostles, turned back on him |

Every place that names one of them draws on the register: the title-panel inscription on the page itself (the book page's in its book panel), the front-page section headings and answers block, and, as a swap that replaces the English at once on hover or focus, the header wordmark (the Site Title block marked `paulus-site-title`, through `paulus_site_title_greek()`; the footer's wordmark is left in English), the header menu and the Journal canton, the footer's The case and Reference columns and bar, the breadcrumbs, and the Sitemap (whose section rows also carry their inscriptions). The swap is one mechanism, `paulus_greek_label()` and `paulus_greekswap()`: the English and the Greek share one cell, so nothing shifts; the tooltip gives the Greek, sense and verse (`paulus_greek_title()`); screen readers hear the English. A link is keyed to the section or page it points to (`paulus_greek_urls()` for the breadcrumbs, the link's target in the menu), so a renamed label keeps its Greek. Change a form in the register and it changes everywhere.

The buttons carry the swap too: Read the charges ΚΑΤΗΓΟΡΙΑ and About the book ΒΙΒΛΙΟΝ (the words of the section and page they open), and Order the book ΑΓΟΡΑΣΑΤΕ. They hold on the front page as elsewhere, by mouse and by keyboard; the section names there print their Greek at the other end of the same line. The search form carries two different words: its field's label, ΕΡΑΥΝΑΤΕ ("search", John 5:39, "Search the scriptures"), and its button's rollover, ΖΗΤΕΙΤΕ ("seek", Matthew 7:7).

## Bible links

`inc/bible-links.php` links each Bible reference in the running text and the footnotes of articles, Journal entries and pages to that chapter and verse in the ESV on The Bible Exposed (https://thebible.exposed), the author's reading site for Scripture. The address is `<base>/bible/<book>/<chapter>/#v<verse>`, the form that site's router serves, and a reference to a chapter alone links to the chapter. A range ("Romans 10:6-8") links to its first verse.

The links are made as the text renders (`the_content`, at 16: after the contextual links, which leave a reference they have already linked alone, and before the contents box), so the stored text is untouched and switching the option off removes every link. A reference is a book's name with its capital, or one of its usual abbreviations ("1 Cor.", "Matt.", "Ps."), followed at once by a chapter the book has, and optionally a colon, a verse and a range. "Mark" or "Job" alone is never a reference, a chapter the book lacks is not linked, and the Qurʾān is not touched. No link is made inside a link, a heading, a quotation, a reference mark, code, Arabic, Hebrew, Syriac or Greek. Every reference is linked, not only the first; each link has the class `paulus-bible-link`. The book list (`paulus_bible_books()`) carries the same 66 slugs and chapter counts as `data/books.json` in the TBE theme, and `tests/bible-links-test.php` compares the two when that repository is beside this one.

A list is linked part by part: "Acts 9; 22; 26" gives three chapter links, "Romans 3:23, 25; 5:8-10" three verse links, and an item after "and" is linked too. A range is linked whole, and each later item carries an `aria-label` with the book, chapter and verse. "First Corinthians" and its kin are matched as well as "1 Corinthians". Quotations, headings and reference marks are left as they are.

Options: `bible_links` (on by default) and `bible_links_base` (default `https://thebible.exposed`; an address that does not begin with http or https falls back to the default). Filter: `paulus_bible_links_enabled`.

## Links in the text

Where an article, a Journal entry or a page names a thing this site or another site treats at length, `inc/links.php` links its first mention in the running text to that page: the Damascus road, the Jerusalem Council or James the Just to the article here; the Ebionites, the Gospel of Thomas and the four gospels to The Injil (injil.help); Quran 4:157, the Trinity, the Talmud and Ibn Isḥāq to Best of Islam (bestofislam.org); the Council of Nicaea and the Mandaeans to Abrahamic Religions (abrahamic-religions.com); the Euthyphro dilemma and the problem of evil to Compelling Evidence (compelling-evidence.com); apostasy to Murtadd (murtadd.org); Laylat al-Qadr to Lailatulqadar (lailatulqadar.guide). Always an inner page that treats the subject, never a home page or a list.

The phrases are in `inc/data/network-links.json` (`SSOT.md` has the rule for changing it): each entry names the site that owns the page (`paulus`, `bestofislam`, `injil`, `abrahamic`, `ce`, `murtadd`, `lailatulqadar`), its path there and the phrases that lead to it, each phrase once in the whole file. Entries for this site link to `home_url( path )`, so a staging copy links to itself; entries for the others go to the address in the file's `sites`. Theme Options, Contextual links, holds more lines as `phrase | address` (a path here, or an address on one of the sites the file names; any other site is refused); they are read before the file, so they add to it and win over it. The filter `paulus_contextual_links_map` changes the file's contents, and `paulus_contextual_links_enabled` (given the post) switches the links off for a page.

The links are made as the text renders (`the_content`, at 15: after the honorific and before the Answers index and the page contents), so every article carries them, an edited one included, and the stored text is untouched: switch them off and they are gone. A phrase is matched whole, capitals aside, so "Ebionites" is not found inside "Ebionitism", and only in the running text: never inside a link, a heading, a quotation, a caption, a footnote, a reference mark, a table, an Arabic, Hebrew, Syriac or Greek block, or a tag. Each address is linked once a page, at the first mention of any of its phrases; a paragraph or list item takes one new link at most; a page never links to itself; the front page has none. Links to this site and links to the others are switched on and limited separately (four and three a page by default), and the slugs listed under Excluded never get any. A link here carries the class `paulus-ctx-link`; one to another site also carries a modifier class for links that leave the site, named in `SSOT.md` ("Names that must not change") since this file is served, and `rel="noopener"`, and opens in the same tab. Both are set like every other link in the text.

## The Journal

Dated entries (replies to missionary claims, notes on new sources, news of the book) live in their own content type, `paulus_journal` (`inc/journal.php`), kept apart from the case articles so they never enter the reading order, the counts or the sections. Write them under Journal in the admin menu; each takes a title, text, an optional excerpt and an optional featured image.

An article may carry a flow diagram: `<figure class="paulus-flow">` with a `paulus-flow__head` caption and a `paulus-flow__lanes` box of `paulus-flow__lane` columns, each an ordered list of `paulus-flow__step` items (`is-key` marks the one the text turns on). Its rules are in `assets/css/theme.css`; it takes the scheme's colours and needs no script.

Entries may set a quotation as an annotated card: `<figure class="paulus-annot"><blockquote>…<mark>…</mark>…</blockquote><figcaption>citation</figcaption></figure>` (`assets/css/theme.css`). The `<mark>` runs are drawn with a wavy underline in the scheme's accent. The card stands in for a screenshot; see Quoting commentary in `SSOT.md` for what may be quoted in full.

Addresses carry the date: an entry at `/journal/2026/09/slug/` (year and month of publication), the Journal at `/journal/`, a year at `/journal/2026/`, a month at `/journal/2026/09/`, each with `/page/2/` and so on, and the feed at `/journal/feed/`. The year and month views are Journal archives filtered by the theme's own query variables (`journal_year`, `journal_monthnum`), so WordPress does not treat them as date archives and an SEO plugin that switches date archives off leaves them working; WordPress's own date archives (`/2026/09/`) are unaffected. The address rules refresh themselves once after each theme update.

The Journal page (`archive-paulus_journal.html`) lists entries ten to a page with date, title and excerpt, then an archive of the months that have entries (cached for a day, and refreshed when an entry is saved or removed), then the feed; its title panel carries the Greek inscription ΓΡΑΦΩ ("I write", 1 John 2:1). An entry (`single-paulus_journal.html`) shows the trail Home · Journal · month and year, the date in the byline, the share row, the text, and a band with the older and newer entries (which the arrow keys follow) and the way back to the Journal. Entries appear in site search. Theme Options, Journal, holds the title, the introduction and the search description; year and month pages have their own descriptions within 120 to 130 characters.

The Journal is always the ordinary list of every entry, ten to a page, newest first. Above it on the first page sits an optional block for FEATURED entries only (`paulus_lead_list( array $posts, array $args )` in `inc/lead-list.php`, fed by `paulus_lead_featured()`): one lead, large on the left, and three entries in a list on the right. An entry is featured with the "Featured" box on its edit screen (post meta `_paulus_featured`); the block is drawn once four published entries are featured and the lead has a featured image, and nothing is drawn otherwise. Pointing at (or tabbing to) an entry in the list brings its picture, date and title into the large panel (`assets/js/lead-list.js`); leaving restores the lead. The lead's date and title sit on a dark band under a short accent rule, with the credit below. Entries are never taken out of the list below. Unlisted entries never appear. `$args` takes `heading` ("Featured"), `heading_id`, `lead_id` and `max` (at most three).

Rows and panels react to hover, focus and a tap (one `--paulus-ll-on` variable drives every state), carry a category tab (Journal entries have no category, so the tab reads "Journal" and the year and links to that year) and a date and reading-time line, and the block fades up on scroll with `assets/js/lead-list-enter.js` (the panel swap stays in `assets/js/lead-list.js`).

The credit follows the image: a registered figure (`content/images.json`, "figures") takes its own line as `[paulus_figure]` prints it (`paulus_figure_credit()` in `inc/figures.php`), one of the theme's illustrations is credited to the book's author, and any other image gives its caption. The horned and other illustrations show as they are. `assets/css/lead-list.css` loads on the first page of a Journal view (`paulus_lead_list_assets()`, `wp_enqueue_scripts` at 21, after the theme's own styles; an enqueue made while the shortcode renders would print `theme.css` above the core block styles). Columns run `minmax(0,3fr) minmax(0,2fr)` and stack under 782 pixels; the title sits on `rgb(0 0 0 / .85)`, so white type stays above 4.5:1 on any image; each card is one link with a visible focus ring; hover zoom stops under `prefers-reduced-motion`.

The theme can ship entries: those listed under `journal` in `content/manifest.json` (text in `content/articles/`, a featured image from the illustrations, a date, a search title and description) are created once, on the first sync after they appear, and their slugs recorded in `paulus_journal_shipped`, so an entry the owner edits keeps the edits and one the owner deletes is not made again. The first, "Dale B. Martin's notes on Luke and Paul, published", is dated 24 September 2026 and carries `paul-gladius-painted.jpg`.

The Journal has its own block in the header, set apart from the menu (`[paulus_journal_canton]` in `parts/header.html`, between the menu and the search): an outlined companion to the book button, the same shape, height and lettering, with a quill mark and the word Journal, and a dot while the latest entry is under a fortnight old. Below 1200 pixels it takes a round form matching the search button, and it stays in view on phones when the menu collapses. It appears once the Journal has a published entry, and it is marked as current on Journal pages. A header part customised in the Site Editor keeps its own layout; add the shortcode there to show the canton. The header menu is rebuilt for it only while it still holds exactly the links the theme placed there (a Journal link under either the current title or the default one counts); a menu edited in the Site Editor is kept, and the dashboard widget then asks for the link to be added by hand.

## Questions and Paul at a glance

Two pages exist to answer what people search for. `/questions/` (`content/articles/questions.json`) holds 27 short answers, one `h2` per question, built from the 708 question keywords of the Semrush research folded into distinct intents (who Paul was, Saul and Paul, the meaning of the name, birth and appearance, marriage, Jew and Pharisee, Roman citizen, meeting Jesus, the Twelve, who taught him, the persecutions, Damascus, his death, the founder of Christianity, the thorn in the flesh, Paul versus Jesus, the Sanhedrin, Islam, and more). Each answer rests on Paul's letters and Acts, each links to the article that sets out the evidence, and the page gets the same index, anchors and `FAQPage` markup as Answers (`is_page( array( 'answers', 'questions' ) )` in `inc/structure.php` and `inc/seo.php`). `/paul-at-a-glance/` gathers the story, ten facts, names, journeys, letters, legacy, quotations and pictures for the non-question searches (biography, facts, travels, quotes, images). The front page's questions section links to both, the 404 page and the Site map list them, and five Paul quotations on the glance page are marked `<blockquote class="paulus-quote">` with a `paulus-quote__ref` line.

## Keyword research

`docs/keyword-map.csv` records every keyword of the Semrush export (2,170 of them): its volume and difficulty, its cluster (death and martyrdom, founder of Christianity, Damascus, meeting Jesus, and so on, or a reason it was left out), the page that answers it, and whether its words now appear together on at least one page. Of the 1,923 judged relevant, 1,662 (98% of the search volume) now appear together on at least one page. They were worked in by their meaning rather than repeated word for word: the two pages above, seven glossary entries, a section of the Akyol article and the Sources, and search titles and descriptions rewritten for eighteen pages. The 247 left out are places, schools and parishes, feast days and patronage, films, study aids, other languages and unrelated names; most of the 261 relevant keywords not yet matched are misspellings. The clusters come from word matching, so treat the file as a working record.

## Build, test and release

There is no build step: the PHP, CSS and JavaScript run as shipped. The checks run from the theme folder, each without WordPress:

```bash
find . -name '*.php' -not -path './.git/*' -print0 | xargs -0 -n1 php -l
php tests/error-pages-test.php
php tests/live-logs-test.php
php tests/renamed-test.php
php tests/article-links-test.php
php tests/front-page-test.php
php tests/story-test.php
php tests/era-test.php
php tests/content-private-test.php
php tests/schema-graph-test.php
php tests/search-rewrite-test.php
php tests/security-detector-test.php
php tests/unlist-test.php
php tests/journal-seo-test.php
php tests/justify-test.php
php tests/cite-test.php
php tests/mark-test.php
php tests/hreflang-test.php
php tests/forms-test.php
php tests/consent-test.php
php tests/tags-test.php
php tests/theme-files-test.php
php tests/wiki-card-test.php
php tests/watch-report-test.php
php tests/article-test.php
php tests/pullquote-test.php
php tests/pen-test.php
php tests/unfinished-notes-test.php
php tests/lead-list-test.php
php tests/script-lang-test.php
php tests/supersede-test.php
php tests/abstract-box-test.php
php tests/bible-links-test.php
php tests/dev-files-test.php
php tests/quran-translation-test.php
php tests/read-more-test.php
php tests/redirects-test.php
php bin/build-error-pages.php --check
```

The repository has no CI workflow, so run them before every commit. Check every `seo_title` against the 32-character limit with the command in `SSOT.md`.

To release: bump the version in `style.css`, `readme.txt` (Stable tag and changelog), `assets/files.json`, the version line at the top of `SSOT.md`, the At a glance table and the zip name under Installation, add the entry to `CHANGELOG.md`, and raise `content_version` only if shipped content changed, with the Content version row of the At a glance table and the `content_version` row in `SSOT.md`. Then build the zip with `git archive`, as under Installation.

## Hooks, filters and constants

| Filter | Effect |
| --- | --- |
| `paulus_contextual_links_map` | The phrase map from `inc/data/network-links.json` |
| `paulus_contextual_links_enabled` | Contextual links on a given post |
| `paulus_bible_links_enabled` | Bible reference links on a given post |
| `pau_cl_post_types` | The post types that get contextual links (`post`) |
| `wps_hide_login_signup_enable` | Return false to let `wp-signup.php` and `wp-activate.php` through the private login address (the name the plugin used) |
| `paulus_cite_*`, `paulus_form_*`, `paulus_consent_*`, `paulus_mark_*`, `paulus_wiki_card_*`, `paulus_hreflang_*`, `paulus_abstract_box_*` | The hooks of the built-in modules, each under the module's prefix; `grep -rn "apply_filters( 'paulus_form_" inc/forms` lists a module's own |
| `wp_has_consent`, `wp_get_consent_type`, `wp_has_service_consent`, `wp_is_service_denied`, `wp_set_consent_value`, `wp_cookie_expiration`, `wp_consent_api_waitfor_consent_hook` | The consent API's published filters, which keep their names so that other plugins can use them |
| `paulus_page_contents` | Whether a post or page shows its contents list (given the post ID) |
| `paulus_image_sitemap` | Whether `/sitemap-images.xml` is served (off anyway with Rank Math or Yoast, or a site hidden from search) |
| `paulus_sec_rest_allow` | REST route prefixes exempt from the logged-in write lock |
| `paulus_security_headers` | The response headers sent with the security headers switch on |
| `paulus_sync_budget` | Seconds one structure sync may run before it stops and resumes on the next load (15) |
| `paulus_quiet_watcher_classes` | Plugin classes taken off the save hooks while the sync writes |
| `paulus_retired_plugins` | The plugins the theme switches off, keyed by plugin file, each with `name`, `where` and `ready` |
| `unlist_posts_enabled` | The built-in unlisting, under the name the Unlist Posts & Pages plugin used (true) |

| Action | Fires |
| --- | --- |
| `paulus_options_panel_after` | Inside each Theme Options tab, after its fields (given the tab ID) |
| `paulus_options_after_form` | After the Theme Options form, outside it; the Security tab's tools hang here |
| `paulus_dev_files_hourly` | WP-Cron event, hourly; when the theme folder holds a development entry it forgets the recorded version and runs the clean-up under the same lease |
| `paulus_cleanup_tick` | Before each entry the development-file clean-up tries to remove, whether or not the removal works; it renews the clean-up's lease |

| Constant | Set in | Effect |
| --- | --- | --- |
| `PAULUS_VERSION`, `PAULUS_DIR`, `PAULUS_URI` | `functions.php` | Version and theme paths |
| `PAULUS_TITLE_MAX`, `PAULUS_META_MAX` | `inc/seo.php` | 50 and 130: the whole title and the description |
| `PAULUS_SCHEMA_AUTHOR_NAME`, `PAULUS_SCHEMA_AUTHOR_URL` | `wp-config.php`, else `inc/seo.php` | The author in the structured data |
| `PAULUS_HIDE_LOGIN` | `wp-config.php` | False turns the private login address off, whatever is saved |
| `PAULUS_SECURITY_LOCK` | `wp-config.php` | False turns the remote-publishing locks off without changing the settings |
| `PAULUS_SPAM_THRESHOLD` | `wp-config.php` | The score at which the spam gate holds a post |
| `PAULUS_DISABLE_SUPERSEDE` | `wp-config.php` | True switches off everything the manifest's `supersedes` map does: the 301, the hiding, the noindex and the move to the Trash |
| `PAULUS_KEEP_DOTFILES` | `wp-config.php` | True keeps the development files on a live site |
| `PAULUS_NO_RM_REDIRECTS` | `wp-config.php` | True turns the hand-over to Rank Math off, and with it every 301 the theme made: it writes no rule into Rank Math, Redirections, and sends none itself |
| `PAULUS_ALLOW_CORE_FILES` | `wp-config.php` | True leaves out "Paulus: deny direct core files" |
| `PAULUS_FORM_LOAD_JS`, `PAULUS_FORM_LOAD_CSS`, `PAULUS_FORM_AUTOP`, `PAULUS_FORM_USE_PIPE`, `PAULUS_FORM_VERIFY_NONCE`, `PAULUS_FORM_USE_REALLY_SIMPLE_CAPTCHA`, `PAULUS_FORM_VALIDATE_CONFIGURATION`, `PAULUS_FORM_ADMIN_READ_CAPABILITY`, `PAULUS_FORM_ADMIN_READ_WRITE_CAPABILITY` | `wp-config.php`, else `inc/forms.php` | The forms module's own switches |
| `PAULUS_FORM_RECAPTCHA_SITEKEY`, `PAULUS_FORM_RECAPTCHA_SECRET` | `wp-config.php` | The reCAPTCHA keys for the forms, kept out of the database; when set they are used in place of keys saved on the Contact screen |
| `PAULUS_FORM_CAPTCHA_TMP_DIR`, `PAULUS_FORM_CAPTCHA_TMP_URL` | `wp-config.php` | Where the image captcha writes its files (a path under `wp-content`) and the address that serves them |
| `PAULUS_FORM_UPLOADS_TMP_DIR` | `wp-config.php` | The folder, under `wp-content`, that holds files sent through a form until the mail leaves |
| `PAULUS_SEC_CORE_MARKER`, `PAULUS_SEC_SPAM_MARKER` | `inc/security.php` | The names of the two blocks the theme keeps in the site's `.htaccess` ("Paulus: deny direct core files", "Paulus: gone spam addresses"); defined unless a plugin has set them first |
| `PAULUS_SECURITY_TEST` | `tests/security-detector-test.php` | Lets `inc/security-detector.php` load outside WordPress; set only by the test |

## Security

The maintenance safety net, the half-uploaded theme guard, the core-file block and the clean-up of development files are set out under Maintenance and the error watch, below. In short:

- `functions.php` checks every file in `inc/` before any loads and loads each inside a `try`. A missing or half-written file gives the maintenance page with `503`. `functions.php` itself is parsed before it runs, so it cannot guard itself.
- The Security tab turns off XML-RPC, locks REST writes to a logged-in browser with a nonce, holds gambling spam as Pending and answers 410 Gone on the address of removed spam. Application passwords are off unless the Login tab switches them on.
- Author archives go to the About the author page with a 301 before WordPress could name the account, and the users sitemap is dropped. For a visitor who is not logged in, `inc/hardening.php` (ported from the murtadd theme) also sends any `?author=` address there, whether or not the user exists, drops the REST user routes (`/wp/v2/users` and everything under it answer 404) and gives oEmbed answers the book's author and the site's address. A logged-in user keeps both. The Security switch `sec_hide_authors` (on) controls it.
- The private login address (from WPS Hide Login, option `whl_page`) is off until an address is saved. `define( 'PAULUS_HIDE_LOGIN', false );` is the way back in.

On Apache, with a writable `.htaccess`, `paulus_sec_sync_htaccess()` keeps these two blocks, at most once an hour from the admin and at once when Theme Options is saved, and `paulus_sec_remove_htaccess()` takes them out on a theme switch. For WordPress at the root of the `.htaccess` folder they read:

```apache
# BEGIN Block xmlrpc.php
<Files xmlrpc.php>
<IfModule mod_authz_core.c>
Require all denied
</IfModule>
<IfModule !mod_authz_core.c>
Order Deny,Allow
Deny from all
</IfModule>
</Files>
# END Block xmlrpc.php
# BEGIN Paulus: deny direct core files
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule ^wp-includes/(?!js/tinymce/|ms-files\.php$).+\.php$ - [F,L]
RewriteRule ^(wp-settings|wp-config-sample)\.php$ - [F,L]
RewriteRule ^readme\.html$ - [F,L]
RewriteRule ^wp-admin/install\.php$ - [F,L]
</IfModule>
# END Paulus: deny direct core files
```

"Block xmlrpc.php" is there while XML-RPC is off; the marker name is a common one, so a switch between themes that use it never writes it twice. A third block, `# BEGIN Paulus maintenance`, sits at the top of the file and acts only while `.paulus-maintenance` exists; its lines carry the site's own addresses (`paulus_htaccess_lines()` in `inc/watch.php`).

Nginx reads no `.htaccess`. Put these in the server block above every other regex `location`, the `location ~ \.php$` block that hands PHP to PHP-FPM and any static-file block among them: Nginx takes the first regex location that matches, so a rule further down never runs.

Where the host keeps such blocks in an include, merge the denials into them instead. Check for a matching `location ^~` or exact `location =` block too (for `/wp-content/` or the themes folder, say): Nginx skips every regex location after one of those matches, so put the denials inside it.

```nginx
location ~ /\.(git|claude) { return 403; }
location ~ ^/wp-content/themes/paulus[^/]*/(.+/)?\.(?!well-known(/|$)) { return 403; }
location ~ ^/wp-content/themes/paulus[^/]*/(tests|tools|bin|docs|content)(/|$) { return 403; }
location ~ ^/wp-content/themes/paulus[^/]*/(?!(README|UPGRADING|LICENSES)\.md$).+\.md$ { return 403; }
location ~ ^/wp-includes/(?!js/tinymce/|ms-files\.php$).+\.php(/|$) { return 403; }
location ~ ^/(wp-settings\.php|wp-config-sample\.php|readme\.html|wp-admin/install\.php)(/|$) { return 403; }
location = /xmlrpc.php { return 403; }
```

The first line goes further than the Apache rules, which refuse dot entries only inside the theme folder: it refuses `.git` and `.claude` anywhere on the site. The second matches the theme folder's own `.htaccess`, `.well-known` left open. The third covers `content/`, whose JSON holds Journal entries before their dates; PHP reads those files from disk, so the site works as before.

The `paulus[^/]*` in the theme rules also covers the `paulus-new` and `paulus-old` folders of an FTP update, which Nginx would otherwise serve while both sit on the server.

Leave out the last line while XML-RPC is on. For a site in a subfolder, put its path in front of every rule but the first (the `.git` and `.claude` rule stays global), as in `^/blog/wp-includes/`, and the theme-folder rules with it (`^/blog/wp-content/themes/paulus/`). Maintenance mode on Nginx works through PHP only, since the safety net is an Apache block.

The theme cannot protect a site whose WordPress core sits on the server without `wp-config.php`, since the installer then answers anyone. Upload `wp-config.php` first, or upload core to a folder the web server does not serve and rename it into place.

## Error pages

WordPress shows its plain screens when it cannot load the theme. `dropins/maintenance.php`, `db-error.php` and `php-error.php` replace them with pages in the site's dress: parchment ground between two meander bands, a card with the accent on its upper edge, the site's faces, in the ochre scheme or the ink scheme on dark displays (`assets/css/error-page.css`). They need nothing from the database. `inc/dropins.php` copies them into `wp-content/` the first time an administrator opens an admin page after an install or update (on a network, the main site's administrator, or a subsite's while the main site runs another theme), filling in the site name, the home address and the address of the theme's stylesheets; each is written to a temporary name and moved into place, and a failed write (wp-content not writable) is tried again on the next admin page load rather than recorded as done. A file there that the theme did not write is left alone, and switching themes removes them. The maintenance and database pages reload every minute.

The error pages use a copy of their stylesheet in `wp-content/paulus-error-page.css`, so they keep their look while the theme folder is being uploaded, and the drop-ins are written again whenever one of them is missing. The PHP error page tells an upload in progress (a file missing or half written in the theme or in WordPress) from any other error: the first is answered `503` "Back shortly" with a refresh, the second `500`. Each time it records the incident in `wp-content/paulus-incidents.log.php`, which begins with an `exit` so it cannot be read over the web.

Theme Options, Content ends with the error pages: each file's state (not installed, installed, outdated or another file left alone) and an **Install error pages** button that writes them at once, behind a nonce and `edit_theme_options`. `maintenance.php` and `db-error.php` answer `503` with `Retry-After`, `php-error.php` answers `500` ("Something went wrong") or `503` for an upload in progress, and all three send `noindex` and `no-store`.

For the errors the web server answers before WordPress starts, `errors/` holds static 403, 500, 502, 503 and 504 pages built from the maintenance markup (`php bin/build-error-pages.php`). They assume a site at the domain root, with the theme in `/wp-content/themes/paulus/`.

The theme also writes a copy of each into `wp-content/paulus-errors/`, with the site's own home address and theme folder, at the same times and under the same rules as the drop-ins. A site installed in a subfolder, such as `example.com/blog/`, gets links that work. Switching themes removes the copies. Theme Options, Content shows the `.htaccess` lines with this site's addresses. For a site at the root they read:

```
ErrorDocument 403 /wp-content/paulus-errors/403.html
ErrorDocument 500 /wp-content/paulus-errors/500.html
ErrorDocument 502 /wp-content/paulus-errors/502.html
ErrorDocument 503 /wp-content/paulus-errors/503.html
ErrorDocument 504 /wp-content/paulus-errors/504.html
```

On Nginx the same pages go in with `error_page 403 /wp-content/paulus-errors/403.html;` and so on for each code. These cover the errors Nginx answers itself, such as a 502 or 504 from a stalled PHP-FPM. A 500 from PHP passes through unless `fastcgi_intercept_errors on;` is set in the PHP location, and it is better left off: the theme's `php-error.php` drop-in already answers those in the site's design.

Where `wp-content` sits below a subfolder, use its real address, as in `/blog/wp-content/paulus-errors/403.html`; the Content tab's lines show it.

On a network the main site writes these files, since every site shares `wp-content`. When the main site runs another theme, the site with the lowest ID that runs Paulus writes them, and only that one. The last site to leave the theme removes them.

## Browser icons

The installer sets the site icon to the portrait (`paulus_install_site_icon()`), and WordPress then prints its own icon tags. Until one is set, `paulus_fallback_icon()` (`inc/importer.php`) prints `favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `site.webmanifest` and `theme-color` #7a2e1a on `wp_head`, `login_head` and `admin_head`.

`/favicon.ico` reaches WordPress when no such file sits in the site root. `paulus_serve_favicon()` answers it on `template_redirect` (priority 0, so HEAD is covered) and `do_faviconico` with `assets/images/favicon.ico`, `Cache-Control: public, max-age=86400` and an ETag, with a 304 on a match; with a site icon, WordPress redirects to it. The manifest is a static file with relative icon paths. The theme `.htaccess` refuses dot entries, the development folders and Markdown other than the served documents, so the icons are served. The error pages link `favicon-32.png` through `{{THEME_URL}}`. On a site in a subfolder, such as `example.com/blog/`, browsers still ask for `example.com/favicon.ico`, which WordPress never sees: put a copy of `assets/images/favicon.ico` at the domain root there. The head tags cover the pages either way. If a Site Icon is set, put that icon there, converted to an ICO file named favicon.ico, instead.

## Maintenance and the error watch

`inc/watch.php`, with the first lines of `functions.php`.

- **Maintenance mode** is the file `.paulus-maintenance` in the site's folder. Theme Options, Maintenance makes and deletes it, and the checkbox follows the file, so deleting it by FTP also ends maintenance. While it exists, visitors get `wp-content/paulus-maintenance.html` (the maintenance drop-in as static HTML) with `503` and `Retry-After`; anyone signed in, the login screen and the hidden login address, the admin, cron, AJAX and the command line pass. The check runs before any other theme file loads. The admin bar says so while it is on.
- **The web-server safety net.** On Apache and LiteSpeed the theme writes a block at the top of `.htaccess` (`# BEGIN Paulus maintenance`) that serves the same page while the flag exists, without PHP, so maintenance holds while WordPress itself is uploaded by FTP and cannot start. It acts only on the request as it arrived, lets the same paths and signed-in users through, and is removed with the theme.
- **Half-uploaded themes.** `functions.php` checks that every file in `inc/` is there before loading any, and loads each inside a `try`; a missing or half-written file gives the maintenance page instead of a fatal error.
- **The error watch.** The dashboard panel "Errors and maintenance" opens with a status strip (maintenance, the safety net, the error pages), then the errors visitors met in the last 14 days, then the server's PHP error log for the last 7 days as three figures (entries, fatal, need a look) and a short list of findings: log lines with the same meaning are merged, each finding says what raised it, when it last happened and, for the messages this site has logged, what to do, and the raw lines sit behind a toggle. Findings that need a look come first and the harmless kinds are folded under "Background noise". The text for each known message is in `inc/watch-report.php`; the styles are `assets/css/watch.css`, with the accent following the colour scheme. Every hour the theme checks for new fatal errors and emails the administration address, at most once in six hours (switchable under Theme Options, Maintenance).
- **Redirects** (`inc/redirects.php`). Every 301 the theme sends goes through `paulus_redirect( $url, $code, $source )`. With Rank Math's Redirections module on and its table present (`paulus_rm_redirections_ready()`), a fixed old address (a renamed article, a superseded text, an old image, the old `/<part>/<slug>/` form) is written into Rank Math as an exact rule on the first request (`paulus_rm_store_redirect()`), the theme sends that one 301 itself, and Rank Math answers every later request at `wp` priority 11. A redirect that depends on the query (a search from the form, `?author=N`, an author archive) is answered by Rank Math through the `rank_math/redirection/pre_search` filter (`paulus_rm_pre_search()`, which calls `paulus_author_redirect_url()` and `paulus_search_redirect_url()`), with `rank_math/redirection/add_query_string` held off for the theme's own matches. Without the module (or its table), or with `PAULUS_NO_RM_REDIRECTS`, no 301 exists apart from WordPress core's own canonical redirects, which the theme leaves alone (`?author=N` is answered with a 404 instead, so core does not send it on to `/author/<login>/`): `paulus_redirect()` returns and the request carries on, and the theme sends none of its own. The `?j=N` fold (`paulus_fold_query_trap_url()`, in `inc/watch.php`) is answered through the same filter. Deleting a theme-written rule in Rank Math has no lasting effect while the theme still has the redirect; the theme writes it again. 410 Gone is never sent to Rank Math.
- **Gone spam addresses.** The Apache block `# BEGIN Paulus: gone spam addresses`, kept with the Security tab's 410 switch (`paulus_sec_spam_lines()`, written with the other blocks by `paulus_sec_sync_htaccess()` and removed on a theme switch), answers 410 for dated post addresses, `sample-page`, `hello-world` and a last path segment holding a gambling word, with `RedirectMatch 410`, before PHP starts. `paulus_gone_spam()` and `paulus_sec_send_gone()` still answer the rest, among them `/?p=N` for a post this site never had. On Nginx the block does nothing and the PHP answers alone.
- **WordPress's own files.** On Apache the theme keeps a block in the site's `.htaccess` (`# BEGIN Paulus: deny direct core files`, written with the xmlrpc.php block by `paulus_sec_sync_htaccess()`, at most hourly from the admin, and removed on a theme switch) that answers 403 for the PHP files in `wp-includes`, `wp-settings.php`, `wp-config-sample.php`, `readme.html` and `wp-admin/install.php`. Bots ask for them by address and each such request ended in a fatal error in the log. TinyMCE's loader under `wp-includes/js/tinymce/` and `ms-files.php`, which a network's rules use for uploads, stay open. With WordPress in its own subfolder the rules carry that folder; with WordPress outside the `.htaccess` folder no block is written. `define( 'PAULUS_ALLOW_CORE_FILES', true );` in `wp-config.php` takes it out.
- **Superseded content** (`inc/supersede.php`). The manifest's `supersedes` map (old slug => new slug) retires an old text when its replacement is live: a 301 at `template_redirect` priority 1, hiding through `paulus_unlisted_ids()` (never written into the owner's `unlist_posts` option), noindex through the unlist module's robots rule, and a move to the Trash by the sync (`paulus_supersede_retire()`), never a deletion. An old item in `paulus_kept_edits` (the owner edited it) is not touched. Guards (`paulus_removal_guard()`): removals stop when a shipped text fails its checksum, when the item count fell more than 10 percent since the last good sync (`paulus_manifest_count` option), or when `PAULUS_DISABLE_SUPERSEDE` is true; the reason is stored in `paulus_supersede_blocked` and shown on the Content tab. `paulus_sync_preview()` powers the dry run on the Content tab, and `paulus_sync_log` keeps the last 100 changes. The `paulus_manifest` filter lets a test or a site add to the manifest. The dashboard's "Your edits" prompt shows a `wp_text_diff()` of your text and the theme's before you choose.
- **Housekeeping.** Files earlier releases retired (the old content sources, the build script, the Greek text) are removed from the theme folder, which an FTP upload never does, and so are the development files an upload of the repository carries: the hidden files and folders (`.git`, `.github`, `.claude`, `.gitignore` and the like; `.htaccess` stays) and the `tests`, `tools` and `docs` folders. This runs on the first request of any kind after the version changes (`paulus_cleanup_on_version_change()` on `init`, under a lease the running clean-up renews every minute; one left unrenewed for five minutes is taken over by a single compare-and-set), when the theme is activated and weekly. The code is `inc/dev-files.php`. The version is recorded only when nothing is left; when a file cannot be removed (a permission, an unreadable folder) the version stays unrecorded and the lease stays, so the retry comes every five minutes, never on every request, and one log line a day (`paulus_dev_files_log_left()`) says how many files remain and that they should be deleted by FTP. The hourly WP-Cron event `paulus_dev_files_hourly` looks again, because an upload can put `.git` back at any time; it does nothing while the folder holds no development entry, is not scheduled on a site that keeps its development files, and is cleared on `switch_theme`. It needs WP-Cron: with `DISABLE_WP_CRON` set, call `wp-cron.php` from a server cron at least hourly. A local or development site, or one that sets `PAULUS_KEEP_DOTFILES`, keeps them. Until they go, the theme's own `.htaccess` refuses them to the web server: every file and folder whose name begins with a dot (`.env` included; `.well-known` stays open), the `tests`, `tools`, `bin` and `docs` folders, and every Markdown file except `README.md`, `UPGRADING.md` and `LICENSES.md`, which Theme Options links; `assets/docs` stays open; `tests/`, `tools/`, `docs/` and `bin/` each carry their own `.htaccess` as well. The scripts in `tests/` and `bin/` exit at once when a web server runs them. Old image addresses that now exist as AVIF are redirected to it; the gambling and dated addresses from the domain's earlier life, WordPress's sample page and first post, and `/?p=<number>` for a number no post has (the spam era's posts, about 2,700 requests in nine days), answer `410 Gone`; `/?j=<number>`, which Google crawled by the hundred thousand, goes to the home page.

To upload by FTP: switch Maintenance mode on, upload the contents of the release zip, switch it off.

## Quotations, italics, the honorific and Arabic script

A quotation is a tablet: a double rule above and below, a wash of the scheme's surface colour, an oxblood opening mark in Cinzel, and the words in roman Garamond, left-aligned at the full measure; a reference line is set in the label face, in capitals, after a dash. Scripture blocks (the Greek over the English, with the accent rule) keep their own design. Italics are not used where a passage has to be read: quotations (including emphasised transliterations inside them), the editor's note on Martin's notes, the book blurb and subtitle, the teaser subtitle, the 404 line, the empty-Journal message and the login tagline are roman.

After the name of ʿĪsā ibn Maryam the written honorific ("ʿalayhi al-salām, peace be upon him") is replaced at render time by its calligraphy (`inc/honorific.php`, `assets/images/alayhi-al-salam.avif`, drawn as a CSS mask in the colour of the text), with the words kept in the page for screen readers, search engines and copying and shown as written where a browser cannot draw the mask. Other names that take the phrase (Ādam, Mūsā) keep the words.

Twice, and only where the text places it, the name of Paul is followed by the curse "laʿnat Allāh" (the curse of God) in calligraphy: at the close of the Verdict, and where the chapter on the Islamic view of Paul sums up the classical assessment ("Ibn Ḥazm and al-Thaʿlabī"). It is the shortcode `[paulus_lanah]` (`inc/honorific.php`), drawn like the honorific as a mask from `assets/images/lanat-allah.avif`, in rubric red (`--t-rubric`, set per scheme in `schemes.css` at 4.5:1 or more against the page), set in Arslan Wessam, at the same height. It is never added automatically; the words stay in the page for screen readers and a copy and paste, and excerpts and search snippets leave it out. It is kept out of titles, headings, descriptions, structured data, link previews, the Answers and Questions pages, quotations, footnotes and the archive of Martin's notes.

Arabic script is set in three fonts by what it is: a Quranic verse is marked `<p class="arabic quran" lang="ar" dir="rtl">` and set in KFGQPC HAFS Uthmanic Script; a hadith is marked `class="arabic hadith"` (or `<span class="hadith" lang="ar">` inline) and set in Dubidam Arabic; everything else in Arabic is set in Arslan Wessam, the default for every `lang="ar"` element. The families are in `theme.json` as `quran`, `hadith` and `arabic`.

## The footer bar and the site's legal pages

At the foot of the footer, under a hairline, a secondary bar (`[paulus_footer_legal]` in `parts/footer.html`) links Privacy Policy, Terms of Use, DMCA, Contact and Sitemap in one line cut like a Roman inscription: small Roman capitals (Cinzel, 0.7rem, widely spaced) divided by raised interpuncts; on hover or focus each English term is replaced at once, in the same place, by a Koine Greek word from the New Testament whose sense fits the page (Privacy Policy ΚΑΤʼ ΙΔΙΑΝ, "privately", Mark 4:34; Terms of Use ΟΡΟΘΕΣΙΑΙ, "the bounds set", Acts 17:26; DMCA ΑΠΟΔΟΤΕ, "render", Matthew 22:21; Contact ΕΠΙΣΤΟΛΗ, "a letter", Acts 15:30; Sitemap ΟΔΗΓΟΣ, "a guide", Romans 2:19; each checked against the SBL Greek New Testament), set in EB Garamond capitals, while a double hairline draws out beneath it in the accent colour. The tooltip gives the meaning and verse; screen readers hear the English. The current page keeps its ruling. Each link appears only once its page is published. The Sitemap moved there from the Reference column.

The theme ships Privacy Policy, Terms of Use and DMCA as drafts (`'status' => 'draft'` in the manifest). The Contact page's text lives in the theme: `templates/page-contact.html`, which WordPress applies to the page at `/contact/`, sets the theme's file `content/articles/legal-contact.json` as the page body through `[paulus_theme_page file="…"]`, so the page shows that text on every site whatever the page in the database holds; the page editor shows a notice saying so. Its heading reads "Contact Apostle of Doom" (`'heading'` in the manifest, shown in the title panel only); its title, and so every label, stays "Contact". The page itself is also set up with the theme: created and published at once on a fresh site; an empty Contact page already at the address takes the theme's text (`'fill_if_empty'`), and an untouched draft is published (`'publish_if_draft'`); a Contact page with anything of the owner's in it, a contact-form shortcode included, is left alone. The three drafted pages, with text written from what the site does: the Google tag found on the live site, server records, the reading position kept in the reader's browser, share buttons that send nothing until used, fonts served from the site; Malaysian law and the Personal Data Protection Act 2010; notice and counter-notice under the DMCA procedure, serving also for the Copyright Act 1987. Each opens with an HTML comment, unseen by readers, listing what the owner should confirm before publishing. The address they give comes from `[paulus_email]` (Theme Options, Book, publisher's email), shown as a mail link and obscured from harvesters. The Privacy Policy is registered as WordPress's privacy page if none is set; where WordPress's own draft privacy page still holds its untouched "Suggested text" template, the theme's text takes its place and the page stays a draft; a privacy page the owner has written or published is left alone. The dashboard widget lists the drafts awaiting review.

## Structured data in depth

`inc/schema-deep.php` describes every page and component with the most specific schema.org type true of it, and deepens the page's main nodes whichever builds them: `paulus_schema_deepen()` runs over the theme's own graph and over Rank Math's (its `rank_math/json_ld` filter), keeping Rank Math's keys and taking its identifiers for the author and publisher, so the graph never holds two unconnected copies. Nothing is declared that a page does not contain: a type that misdescribes content breaks Google's structured-data policy and states something false.

| Where | What is described |
|---|---|
| Every page | `WPHeader`, `WPFooter` and a `SiteNavigationElement` for each menu and footer-bar link; the page's `about` (Paul of Tarsus); the publisher's `ContactPoint`, `email`, `publishingPrinciples` (Terms of Use) and `correctionsPolicy` (Contact); the author's profiles and `knowsAbout`; the site's `about`, `isBasedOn` (the book) and `copyrightHolder` |
| Articles | `Article` + `ScholarlyArticle` (an SEO plugin's default BlogPosting gives way); `about`, `mentions` (the people, places and works the text names, from a table of about 50 with Wikipedia links: ʿĪsā ibn Maryam, Muḥammad ﷺ, Peter, Barnabas, the cities of Paul's journeys, his letters, the Gospels, the Quran, the Torah, Mustafa Akyol and the rest), `isBasedOn` (the book), `articleSection` (section and label), the series as `CreativeWorkSeries` with `position`, `wordCount`, `timeRequired`, `citation` (every footnote), `hasPart` (each scripture block as a `Quotation` based on the King James Version), `speakable`, `copyrightHolder`, `copyrightYear`, `isAccessibleForFree` |
| The Verdict | an article node, and each of the four charts as a `Dataset` created by the Pew Research Center, with its figures, years and source |
| Why Luke does not seem to know Paul's letters | `ScholarlyArticle`, about Paul and the Acts of the Apostles, based on Martin's manuscript |
| “Luke” versus Paul (Martin's notes) | a `Manuscript` by Dale B. Martin (2019), with its PDF as a `MediaObject` |
| Every page with headings | each section heading as a `WebPageElement` with its position and, where the page gives it an anchor, its address (taken from the headings the page really rendered, so every address resolves); each footnote as a `CreativeWork` `citation` with its address |
| Questions | an `FAQPage` of every question and its accepted answer, built the same way as Answers |
| Study guide, and any page that shows study questions | an `FAQPage` of exactly the questions in its `<ol class="paulus-questions">` lists, word for word, each with the address of its set (`paulus_study_questions_schema()`, `inc/article.php`). The page asks the questions and gives no answers, so each `Question` has `answerCount` 0 and no `acceptedAnswer`. Google Search Console reports each as missing its answer; the owner keeps the markup for generative, answer and AI search, as decided on 2026-11-03. A page without such lists gets none |
| Timeline | an `ItemList` of 17 `Event`s in Paul's life |
| Glossary | a `DefinedTermSet` of its `DefinedTerm`s |
| Study guide | a `Quiz` of 121 open-ended `Question`s, grouped by article |
| Sources | an `ItemList` bibliography of every entry, by heading |
| Reference, Appendices, Sitemap | `CollectionPage` with an `ItemList` of their pages |
| Paul in the churches | `ImageGallery` |
| Figures in the text | works of art as `VisualArtwork` with `artform` (painting, mosaic, fresco, sculpture, engraving, enamel, icon, drawing, woodcut, graffito), manuscripts as `Manuscript`, maps as `Map`, each photograph pointing to its work; photographs of places stay `ImageObject` |
| The site's own illustrations | image metadata: `creator`, `creditText`, `copyrightNotice`, `copyrightHolder`, the Terms of Use as `license`, the Contact page as `acquireLicensePage` |
| Places | cities as `City`, provinces as `AdministrativeArea`, countries as `Country`; the places photographed in the figures as `Church`, `Mosque`, `PlaceOfWorship`, `LandmarksOrHistoricalBuildings`, `Cemetery` or `Museum`, each with the photograph as its `photo` and its Wikipedia page |
| Works of art | `Painting`, `Sculpture`, `Drawing`, `Manuscript`, `Map`, else `VisualArtwork` with `artform`; known works carry their Wikipedia page |
| Photographs | a figure that photographs a place or an object is `ImageObject` and `Photograph`; a museum or library that supplied it is a `Museum` or `Library` |
| The book's chapters | a `Chapter` for each chapter the articles are drawn from, listed on the book page (`hasPart`) and named by every article in `isBasedOn` beside the book; the book carries a `BuyAction`, every article a `ReadAction` |
| Quotations | the English wording of each scripture block (ESV, or KJV in articles not yet converted) as `Quotation`; the Greek as `Quotation` in `grc` based on the SBL Greek New Testament; the Qurʾān and the hadith in Arabic |
| Tables and the rail | each table as `Table` named by its column heads; the article's side rail as `WPSideBar` with its sections |
| The book | the work on its page (`Book`, `url`, `mainEntityOfPage`, both subtitles as `alternativeHeadline`, `bookEdition`, `genre`, the catalogue subjects as `about`, `copyrightYear`, the WorldCat record as `sameAs`), and the edition in hand as its `workExample` (`bookEdition`, `isbn`, `bookFormat`, `inLanguage`, `datePublished`, `publisher`, `numberOfPages`, `exampleOfWork`); a property is left out when its field is empty |
| The 2023 edition | a `Book` edition (`bookEdition`, `exampleOfWork` the book, `datePublished` 2023-07-30), the page's main entity |
| Journal | a `Blog` with its `BlogPosting`s; each entry `BlogPosting`, part of the blog; a year or month page with `temporalCoverage` |
| Contact | `ContactPage`, its main entity the publisher |
| Front page | its `mainEntity`, an `ItemList` of the three sections; and an `FAQPage` (`#faq`) of exactly the questions its answers section shows, built from what the section rendered (in a block theme the body renders before `wp_head`), each answer in WordPress's display typography and linked to the full answer on the Answers page, which keeps its own `FAQPage` |
| Scripture (2.71.0) | each scripture block and its Greek `isPartOf` the `Chapter` its footnote names (Romans 11), which is part of the book (the site's own node for Romans, Acts and the letters, else a `Book` of the Bible) and of `The Bible` (Wikidata Q1845); the English `Quotation` is `translationOfWork` the Greek; a footnote that opens with a Bible reference names that chapter too; every footnote `citation` has a `name` |
| Articles and essays (2.71.0) | `dateCreated`, `license` (Terms of Use), `audience`, `abstract` (the standfirst), `accessMode`, `accessModeSufficient`, `accessibilityFeature` (`alternativeText`, `structuralNavigation`, `tableOfContents` where true) and `associatedMedia` (the figures and charts in the body); a page with no article node of its own carries its quotations in `hasPart` and its footnotes in `citation` |
| Series (2.71.0) | a `CreativeWorkSeries` node of its own (`#series-<key>`) with its parts in order as `hasPart`; each part points to it by `@id` |
| Charts (2.71.0) | each chart is also an `ImageObject` (`#chart-<id>-image`), the site's own work, `about` its `Dataset`, with `creditText` naming the source, `copyrightHolder`, `copyrightNotice`, `license` and `acquireLicensePage`; the `Dataset` names it as its `image` |
| Image files (2.71.0) | every figure and every bundled or uploaded illustration (the horned illustrations of Paul included) carries `encodingFormat`, and its `width` and `height` from `assets/images/sizes.json`; a figure under a licence other than public domain carries its `copyrightNotice` and `copyrightHolder` |
| Page frame (2.71.0) | archives (a section, the Journal, a year or month) are `CollectionPage`, search is `SearchResultsPage` on Rank Math's graph as on the theme's; a page with a featured image names it as `primaryImageOfPage`; pages with the page hero carry `speakable`; a Journal entry is part of the `Blog` even where its node already names the website |

The owner keeps all schema.org markup in this table, whether Google Search shows a rich result for it or not, because it serves generative, answer and AI search (GEO, AEO, AIO). Decided on 2026-11-03. The Book's `offers` appears only when Theme Options gives a numeric price above zero. The image sitemap at `/sitemap-images.xml` lists every published article, Journal entry and page with its featured image and its `[paulus_figure]` photographs; with Rank Math or Yoast SEO active the theme serves none.

Linked entities carry Wikipedia and Wikidata identifiers, each verified against Wikipedia's API: Paul the Apostle (Q9200), Jesus (Q302) and Jesus in Islam (Q51664), the Acts of the Apostles (Q40309), the King James Version (Q623398), the Pew Research Center (Q1635722), Dale Martin (Q26923442) and Tarsus (Q134287).

## Built in: unlisting, search addresses, a private login address

Three plugins are built into the theme as native modules, each a rewrite that keeps the plugin's own settings, so a site that used them carries on unchanged. Each module waits while its plugin is still active (a dashboard notice names the plugins still running); deactivate the plugins and the theme takes over. Credits and licences are in `LICENSES.md`.

| Module | From | What it does | Settings |
|---|---|---|---|
| `inc/unlist.php` | Unlist Posts & Pages (Nikschavan) | An unlisted post or page opens by its address and is left out of everything else: archives, the front page, search, feeds, the theme's own lists (section cards, reading order, rail, Sitemap page, footer columns, Journal), previous and next links, page lists, and WordPress's and Rank Math's XML sitemaps; its page is marked noindex. A request that names posts (`post__in`, a REST request with `include=`), where WordPress ignores `post__not_in`, has the unlisted ones taken out of the list itself. On the public site an unlisted item is hidden from everyone, signed-in editors included, as the plugin does; admin screens, the block editor's REST requests and AJAX sent from the admin by an editor see it. An unlisted article keeps its own reading navigation. | An "Unlist" box in the editor's sidebar; an "Unlisted" label, column and view in the lists of posts and pages, with Quick Edit and Bulk Edit; the dashboard widget lists what is unlisted. Each item's flag is post meta `_paulus_unlisted`; the plugin's option `unlist_posts` is rebuilt from the flags after each change. |
| `inc/search-permalinks.php` | Pretty Search Permalinks (Angel Costa) | Searches use clean addresses, `/search/paul/`; a search from the form is sent there with a permanent redirect that keeps its other query variables, so `?s=paul&paged=2` lands on the second page. A base whose rewrite rules were never built (the option imported from the plugin) has them rebuilt on the next admin page load. | Settings, Permalinks, "Search base", saved only for a user who may manage options. Option `wpseosearch_base`. |
| `inc/hide-login.php` | WPS Hide Login (WPServeur, Nicolas Kulka, wpformation) | The login screen moves to a private address; wp-login.php shows the site's page not found and the admin sends visitors who are not logged in away. Every login, logout, lost-password and registration link WordPress builds uses the private address. Password-protected posts, cron, AJAX and the command line are untouched: a posted password goes through only when both the address and the posted action say `postpass`, since wp-login.php reads the action from the merged request. wp-login.php is recognised whatever its capitals, for case-insensitive file systems, and the redirect to the private address with its closing slash keeps the percent-encoding of `redirect_to` and `login`. | Settings, Permalinks, "Login address" and "Blocked requests go to", saved only for a user who may manage options; the dashboard widget shows the login address. Options `whl_page` and `whl_redirect_admin`. Nothing changes until a login address is saved. |

### Modules that replace plugins

Eleven features are built into the theme, each as a module of its own, and the theme switches off a standalone plugin that did the same work. `inc/plugin-retire.php` keeps the list of those plugins (the filter `paulus_retired_plugins`): Auto Justify Content, CitePress, Endmark, HrefMaster, Contact Form 7, WP Consent API, Wikipedia Preview, WPS Hide Login, Unlist Posts & Pages and Pretty Search Permalinks. The plugin file names for Unlist and Pretty Search Permalinks are two best guesses each; a plugin under another folder needs a line added with the filter. This list, and the stand-aside check at the head of each module (the constant or class that only the plugin defines), are the only places the plugins are named. On any admin page, for a user who can activate plugins, a listed plugin that is active is deactivated, silently (its own deactivation code does not run), once the module is loaded and whole; a plugin activated by hand is switched off again at once, and an admin notice says where to find the feature now. Nothing is deleted. A plugin that is network-active or must-use cannot be switched off by the theme, and the notice says so. Each module defines `paulus_<name>_ready()`, which answers true only when every file of the module is present, so a half-uploaded theme leaves the plugin on.

Every module has its own names: functions `paulus_<name>_*`, classes `Paulus_*`, constants `PAULUS_<NAME>_*`, CSS classes `paulus-<name>-*`, script and style handles, the text domain `paulus`, and files named for the feature. What keeps an old name is stored data and public contracts: a form's post type and option, the shortcodes and blocks that existing content holds (`[cite]`, `[endmark]`, `[contact-form-7]`), hreflang post meta, the options a module reads once from an earlier standalone copy, and the consent API's function names and script handle, which other plugins call. A module's licence stays beside its code and in `LICENSES.md`.

- **Justified text** (`inc/justify.php`): six settings in Theme Options, Justify; the rules are `assets/css/justify.css`, switched on by body classes (`paulus-justify` and `--hyphen`, `--desktop`, `--fallback`). The theme's own rules for FAQ answers, quotations, teasers, biographies and print stay as they are.
- **Citations** (`inc/cite.php`, `inc/cite/`): a citation box with 20 formats and six export types, the `[cite]` and `[cite_bibliography]` shortcodes, the Citation Box block, Google Scholar tags, optional analytics (honouring Do Not Track and the consent API) and a Citations menu. The settings option is `paulus_citepress` and the analytics table `{prefix}paulus_citepress_analytics`, taken over once on the first load. Assets: `assets/css/paulus-cite-*.css`, `assets/js/paulus-cite-*.js`. `tests/cite-test.php`.
- **Abstract box** (`inc/abstract-box.php`, `inc/abstract-box/`): a framed "Abstract" section drawn by the `[abstract]` shortcode and the Abstract Box block (`abstract-box/abstract`), in eight styles (Modern, Academic, Minimal, Card, Ruled, Editorial, Summary, Bulletin), with colour presets, six font stacks, a corner radius, a live preview and optional schema.org JSON-LD (`CreativeWork` by default), on four tabs (Appearance, Schema, Advanced, Usage) under Settings, Abstract Box. It is on by default: the switch is on the Advanced tab, and off prints the text of the shortcode without the box. Nothing is added to a page on its own; an abstract appears where the shortcode or block is placed. The styles are `assets/css/paulus-abstract-box.css` (the colours are `--paulus-ab-*` variables), the settings screen `paulus-abstract-box-admin.css` and `.js`, the block `paulus-abstract-box-block.js` and `paulus-abstract-box-editor.css`. The option is `paulus_abstract_box` (the old `abstract_box_options` is copied once); filters `paulus_abstract_box_output_schema`, `_schema_type` and `_schema_payload`. The Customizer panel of the plugin is not carried over, as a block theme has none.
- **Read more** (`inc/read-more.php`, `inc/read-more/`): a long Journal entry (`paulus_journal`, and nothing else) is folded behind a fade and a "Read Full Article" button. The whole text stays in the HTML the server sends, the same for every visitor and every crawler (no user-agent check), and the gate carries `data-nosnippet`. Without JavaScript, in a browser without CSS `:has()`, and in print, the entry shows in full; an entry shorter than the minimum length (350 words) is never folded, and a footnote or anchor link into the folded part opens it. Settings are under Appearance, Read More, on three tabs: General (status, devices and mobile breakpoint, visible height, minimum length), Appearance (button label, colour scheme Automatic, Light, Dark or Custom with six colours, fade height, button corners, live preview) and Advanced (excluded entry IDs, show the full entry to logged-in users). It is on by default. The styles are `assets/css/paulus-read-more.css` (colours are `--paulus-read-more-*` variables) and `paulus-read-more-admin.css`, the scripts `assets/js/paulus-read-more.js` and `paulus-read-more-admin.js`. The option is `paulus_read_more` (the plugin's `menj_rmf_settings` is copied once, without its post types and excluded categories); filters `paulus_read_more_applies` and `paulus_read_more_content_priority` (default 9999).
- **End mark** (`inc/mark.php`, `inc/mark/`): the cameo of Paul (`assets/images/paulus-mark.webp`, 28 px) at the end of the last paragraph of an article's text, never in the questions or the notes, never twice; three tabs (Placement, Exclusions, Advanced) control where and when it shows, not what it shows. Settings are the option `paulus_endmark`, taken over once. `tests/mark-test.php`.
- **Hreflang** (`inc/hreflang.php`, `inc/hreflang/`): meta boxes, `<link rel="alternate" hreflang>` tags, a per-page `<html lang>`, a bulk editor, a generator and validation, in a tabbed Hreflang menu with four colour schemes. Options `paulus_hreflang_*`, taken over once; the tags are post and term meta `hreflang-<code>`. `tests/hreflang-test.php`.
- **Forms** (`inc/forms.php`, `inc/forms/`): the form editor, `[contact-form-7]` shortcode, mail, validation, REST route (`paulus-form/v1`), block and spam modules, in the Contact menu. Forms are the `wpcf7_contact_form` post type and the `wpcf7` option. The theme defines `WPCF7_VERSION` so that a leftover copy of the old plugin's uninstall keeps them. Constants for `wp-config.php` are `PAULUS_FORM_LOAD_JS`, `_LOAD_CSS`, `_AUTOP`, `_USE_PIPE`, `_VERIFY_NONCE`, `_USE_REALLY_SIMPLE_CAPTCHA`, `_VALIDATE_CONFIGURATION`, `_ADMIN_READ_CAPABILITY` and `_ADMIN_READ_WRITE_CAPABILITY`. The theme receives no updates for this code: replace `inc/forms/` when a fix is needed. `tests/forms-test.php`.
- **Consent API** (`inc/consent.php`, `inc/consent/`): `wp_has_consent()`, `wp_set_consent()`, the `wp_consent_api` script and a Site Health test, with no settings. It exists from `after_setup_theme`, so a plugin that calls it on `plugins_loaded` finds it missing. `tests/consent-test.php`.
- **Wikipedia cards** (`inc/wiki-card.php`, `inc/wiki-card/`): a card with the start of the article when a reader clicks or hovers over a link to Wikipedia, loaded from Wikipedia in the reader's browser, so Wikimedia sees the reader's address. Public post types by default (filter `paulus_wiki_card_post_types`); the post meta `wikipediapreview_detectlinks` switches detection off for one post. `tests/wiki-card-test.php`.
- **Hide login, Unlist and Search permalinks** (`inc/hide-login.php`, `inc/unlist.php`, `inc/search-permalinks.php`): keep their stored option names (`whl_page`, `whl_redirect_admin`, `unlist_posts_enabled`).

`inc/tags.php` and `content/tags.json` give each article and Journal entry one to six tags, all lowercase. `tags` maps a slug to its tags; `glossary` maps a tag to the glossary term it explains where the names differ (37 ties); every one of the 78 tags has an entry in the glossary (`content/articles/glossary.json`), and each tag is used by at least two items. `paulus_tags_sync()` assigns them on `init` and straight after the installer, when the file's hash changes, and only to an item that still holds the tags the theme last gave it (meta `_paulus_tags`), so an editor's own tags stay. The hash is recorded only when every item in the file exists, so the run repeats (at most every ten minutes) until the installer has made them all. Code keeps the rules for tags made later: `pre_insert_term` and `wp_update_term_data` lowercase the name, and `set_object_terms` keeps the first six (`PAULUS_MAX_TAGS`). The `post_tag` taxonomy is added to Journal entries on `init`. A tag archive (`templates/tag.html`) lists articles and Journal entries; its description is the tag's own, else the tied glossary definition with a link to the term, else a plain sentence. An archive with fewer than two items is `noindex, follow`. The glossary page gains an anchor on every term (`#term-<slug>`) and links to the archives of its tags. Each article's byline shows its tags (a small `g` links a tied tag to its term), the head prints `article:tag`, the Article schema carries `keywords`, and a tag archive is a `CollectionPage` whose `about` is the `DefinedTerm`, `inDefinedTermSet` the glossary. `tests/tags-test.php` checks the data. 81 items carry tags (the 56 articles and 25 Journal entries), 78 distinct tags in all.

## The login page

`inc/login.php` and `assets/css/login.css` dress the login page (wp-login.php, or the private login address) in the site's own look, in whichever colour scheme the site uses: the scheme's ground, with the parchment grain when the ornament is on, between two meander bands; a portrait medallion above the wordmark, linking home; the tagline; the Greek ΕΙΣΕΛΘΑΤΕ ("enter", Matthew 7:13, "Enter by the narrow gate") over a card with the accent on its upper edge and the limestone grain; labels in the typewriter face, fields and a full-width button lettered like the header's book button, whose LOG IN is replaced on hover or focus by ΕΙΣΕΛΘΑΤΕ (`assets/js/login.js` exchanges WordPress's `<input>` for an equivalent `<button>` with the same id, name, value and classes, so it can carry the swap; without JavaScript WordPress's own button stays); messages and errors in the same card; the links beneath in the label face. The login page does not load the site's global styles, so the module prints the theme.json colour presets and adds the scheme's body class itself. Every screen is covered: log in, lost password, reset password, messages, errors, and the small login a session-expiry dialogue shows in the admin. The card and field colours are drawn from the scheme, blended with the colour it sets on its accent, so text stays readable in all six schemes (contrast measured at 4.7 to 17 against the 4.5 guideline).

Theme Options, Login: the portrait in the medallion (any bundled portrait; the close-up by default), a logo image address in its place, the tagline ("Authors and editors only." by default), the Greek inscription on or off, and application passwords (option `login_app_passwords`, off by default; while off, the theme answers `wp_is_application_passwords_available` with false, so WordPress offers none on the profile screen and accepts none at the REST API or XML-RPC, and the login form is the only way in). With no address set, a file named `login-logo.png` in the wp-content folder is shown in the medallion's place, as with the Login Logo plugin (credited in `LICENSES.md`); while that plugin is active, its own logo stands.

## Editorial foundation (internal: not stated on the site)

The site, and the English book on Paul it will ground, rest on the thought of Isma'il Raji al Faruqi (1921–1986). That foundation is implicit.
- The site states its principles as its own, grounded in the Qurʾān and the Sunnah, and never presents al Faruqi as its framework. "The measure" (`c01-the-measure`), the first article of The Charges, names no scholar.
- Al Faruqi is quoted and cited only as a scholar among others, where his arguments bear on a point (Modern voices, Seven doctrines, "Lord" before the Spirit, Women, slaves and Caesar). His works are listed under "Muslim scholarship" on the Sources page.
- His distinctive coinages (peccatism, metareligion, *epochē*, Christianism) are not used in the site's own voice. Where the site needs the idea, it uses plain terms.

The principles, drawn from his *Christian Ethics* (1967), *Al Tawhid* (1982; 2nd ed. 1992) and *Divine Transcendence and Its Expression* (1983), are stated in "The measure" with Qurʾānic grounding. Every charge applies one:
- *tawḥīd*, transcendence and the unity of truth, with three rules of judgment: correspondence with reality, no ultimate contradiction, openness to evidence (4:82; 17:36; 2:111; 30:30);
- understanding before judgment;
- man's innocence (53:38);
- the law and the ethic of intention (3:50; "actions are but by intentions");
- deeds in a good world (99:7–8; 7:32).

ʿĪsā ibn Maryam upheld the law and restored its purpose; Paul abolished the law and put a dogma of salvation by the cross in the ethic's place. New content should argue from these principles in the same implicit way.

## Search titles and descriptions

- A page's search title, including the " | Apostle of Doom" ending the theme appends, stays under 50 characters: the `seo_title` in the manifest is at most 32 (the owner's rule of 2026-10-31, in `SSOT.md`). The one exception is the book's name, **Paulus Perosak Risalah Al-Masih**, which is never shortened or altered.
- A meta description is at most 130 characters (`PAULUS_META_MAX`), its closing call to action included.
- When either changes, the value it replaces goes into `prior_meta`, so installed sites take the new one. Anything typed in by hand is kept.
- An article's slug follows its title. A renamed article carries `was_slug`, and the sync renames the existing post in place. The theme manages no redirects: WordPress's old-slug record is removed after a rename, and old addresses are left for the owner to redirect.

## Image formats

The illustrations, figures, the hero and the portraits are AVIF, at every width. WebP covers the rest: link previews (social networks skip AVIF), the publisher logo and the site icon, the owner's pixel icons (`arrow-next` and `envelope`, each with a still copy), and a fallback copy of the two calligraphy masks, which a browser that cannot read AVIF uses instead (`image-set()` in `theme.css`). No PNG or JPEG ships, apart from the three control images of Lightbox2 in `assets/vendor/lightbox2/images/` and the browser icons in the table below, which take the formats browsers ask for.

| Images | Format | Where |
|---|---|---|
| Featured images and illustrations (1,024–1,600 px) | AVIF, quality 60 | `assets/images/<slug>.avif`; imported into the media library as AVIF |
| Full-size figures (about 1,400 px) | AVIF, quality 50 | `assets/images/church/<name>.avif` |
| Hero cutout (1,024 px, transparent) | AVIF, with its transparency | `assets/images/paul-portrait-cutout.avif` |
| Smaller widths: figures at 720 px, the hero at 480 and 720 px (transparent); the author's portrait (240 px); the 96-pixel icon; the honorific calligraphy (a mask) | AVIF, quality 60 (the icon 80, the calligraphy 90) | beside their full-size files, in `srcset`; each 720-pixel copy is made from its full-size AVIF |
| Publisher logo, site icon | WebP | `assets/images/publisher-logo.webp`, `assets/images/site-icon.webp` |
| Browser icons, from the site icon | PNG (128 colours), ICO, SVG | `assets/images/favicon.ico` (16, 32, 48), `favicon-32.png`, `apple-touch-icon.png`, `icon-192.png`, `icon-512.png`, `favicon.svg`, with `site.webmanifest` |
| Pixel icons and the calligraphy mask fallbacks | WebP | `assets/images/arrow-next*.webp`, `envelope*.webp`, `alayhi-al-salam.webp`, `lanat-allah.webp` |
| Link previews (Open Graph, X) | WebP, quality 78, 1,024 px | `assets/social/<slug>.webp`: social networks do not show AVIF |

`paulus_image_url()` gives an illustration's AVIF; `paulus_social_image_url()` and `paulus_social_for_url()` its WebP copy in `assets/social/`, which the theme's own preview tags and Rank Math's (`rank_math/opengraph/{facebook,twitter}/image_array`) use; a page without an image, and no default set in Rank Math, takes the portrait's copy. Dimensions come from `assets/images/sizes.json`, so no page depends on the server's PHP reading AVIF (`getimagesize()` does so only from PHP 8.2).

On sync, a featured image of the theme's still held as JPEG in the media library is converted in its entry: the old file and every size WordPress made from it are deleted first (`wp_delete_attachment_files()`), the AVIF goes in, the file type becomes `image/avif`, and the entry keeps its ID. Housekeeping keeps both places free of unused files, automatically: the moment the theme is activated (`after_switch_theme`), on the first admin page after the active theme is updated to a new version (once per version), after each content update, and weekly through WP-Cron (`paulus_image_housekeeping`, scheduled while the theme is active and cleared when another theme is switched in). `paulus_cleanup_theme_residue()` removes images in the theme's own image folders (`assets/images`, `assets/images/church`, `assets/social`) that this version does not ship, by the list in `assets/files.json`, written at packaging with the version it belongs to (`{"version": …, "files": […]}`); the clean-up acts only when that version matches the running theme, so a stale or older list removes nothing; a theme uploaded by FTP or unzipped over the old folder would otherwise keep images a newer version dropped. `paulus_cleanup_image_residue()` removes superseded copies earlier releases left in the uploads folder: files named after a bundled illustration, in JPEG or WebP, that no media entry uses. The owner's own files are never touched.

## Screen sizes

The theme is checked at twelve widths from 320 to 1920 pixels (320, 360, 375, 390, 414, 600, 768, 820, 1024, 1280, 1440, 1920) on eighteen kinds of page, 216 combinations, for sideways scrolling, elements running off the screen, text under 11 pixels on phones, and tap targets under 24 pixels on touch screens outside running text. The header keeps one row at every width (96 to 103 pixels tall): WordPress collapses the navigation behind its button only below 600 pixels, and the theme extends that to 1023 pixels, so tablets use the menu button too; at 430 pixels and under the wordmark and header tools are set smaller, and at 340 and under the header's side margin narrows too (the 360 limit before 2.77.7 left a 375-pixel phone scrolling sideways, and 320 overflowed by 28 pixels). On touch screens small links (the header wordmark, answer link marks, breadcrumbs, the Journal's year, month, entry and feed links, the Sitemap's group headings, the author card's book toggle) are given a tap area of at least 44 pixels without changing how they look. The share row wraps when it runs out of room. The opened menu is set flush left.

## Dashboard widget

The WordPress dashboard carries a status panel for users who can change the theme (`inc/dashboard.php`). It gives the theme version; whether the site's content is up to date with the theme or a structure sync is pending; the number of shipped articles and pages; and every shipped article or page edited by hand, with an edit link. A page counts as edited by hand when its content differs from the shipped file and from the baseline the sync recorded, which is exactly the condition under which the sync leaves it alone.

## Where each fact lives

Each fact has one file of record. `SSOT.md` holds the fixed facts and rules, and wins when two documents disagree; for the facts below, the file of record wins over any document.

| Fact | File of record | Notes |
| --- | --- | --- |
| Theme version | `style.css` header | `PAULUS_VERSION` reads it (`functions.php`); mirror it to `readme.txt` (Stable tag), the zip name in this README and `CHANGELOG.md` |
| Content version | `content/manifest.json`, `content_version` | Raise it with any change to shipped content, so the structure sync runs |
| Reading order, sections, counts and series | `content/manifest.json`, `posts` (array order) | Position in the array sets the reading order; `label`, `series`, `series_title`, `part_no` and `parts` set the counts |
| Article and page text | `content/articles/*.json` | Edit the `content` string, then set `md5` to the MD5 of the new text, or the file is refused. The archive of Martin's notes is verbatim and is never edited |
| Earlier shipped texts | `content/manifest.json`, `prior_hashes` and `prior_meta` | Record the old hash or description whenever shipped content changes |
| Theme Options fields and defaults | `inc/options-fields.php`, `inc/defaults.php` | |
| Figures and their licences | `content/images.json` (`figures`), `assets/images/church/commons-meta.json` | |
| Image titles and alt text | `content/images.json` (`labels`, `alts`) | |
| Charts | `inc/charts.php` | |
| Koine Greek inscriptions | `paulus_greek_marks()` in `inc/structure.php` | |

## The notes of Dale B. Martin

Two Appendices pages carry Dale B. Martin's notes on "Luke" and Paul, sent to the site's author in early 2023 (Martin died in November 2023) and published with his permission:

- **The archive** (`dale-b-martin-luke-versus-paul.json`) reproduces the notes exactly as he left them: his headings, footnotes, outline of the signs in Acts, italics and bold labels, and his own slips of spelling and reference. The page is hand-kept and must never pass through `build.py`, the writing-style pass, footnote renumbering or `linkify()`. It opens with the provenance and the owner's covering note of 19 February 2024, set apart from Martin's text; his text sits in `.paulus-archive`; three editor's notes after his footnotes flag references that point to the wrong verse (Galatians 1:20 for 1:18, 1 Thessalonians 1:9 for 1:8, 2 Corinthians for "1 Cor" in note 3) without altering his words. His headings carry fixed anchors (`#m-chronology`, `#m-missionary`, `#m-rhetorician`, `#m-converted`, `#m-signs`, `#m-question`) for citation. The original PDF is bundled in `assets/docs/`.
- **The continuation** (`why-luke-does-not-know-pauls-letters`) answers the question on which the notes end, "Why does Luke not seem to know Paul's letters?", from the Greek of Acts, the three positions in published scholarship (Vielhauer; Pervo; Tyson) and Martin's own evidence.

Articles cite the archive by section. In the footer's Appendices column the two pages appear as "Dale B. Martin on Acts" and "Why Acts ignores the letters".

## Appendices

Material set beside the case sits under its own page, Appendices (`/appendices/`, an index of its children like Reference): *Paul in the churches*, the archive of Dale B. Martin's notes and the continuation that answers his question. These three moved from Reference in 2.47.0; the manifest records `was_parent`, the sync moves each existing page in place (content, edits and ID kept); the old `/reference/…` addresses are left for the owner to redirect, as with every renamed address. The footer has three link columns, The case, Reference  and Appendices, each headed and ruled alike, sized to their content and set as one group against the right margin, while the brand block takes the free width, so the gap from the brand to the first rule and between any two columns is the same; the Journal is linked from the header menu.

## Koine Greek

The site's Koine Greek, in inscriptions and in the swaps that replace English on hover, is described under "Koine Greek, one register" above: every form comes from `paulus_greek_marks()`, one per section, page or action, each checked against the SBL Greek New Testament and set in EB Garamond capitals (Cinzel has no Greek).

## Ornament

`assets/css/ornament.css` loads when the Ornament switch is on. It gives the site its first-century Roman Judaea character without touching colors, type or layout: parchment grain on the ground and limestone on the header and footer; Herodian meander bands in place of the plain rules; six-petal ossuary rosettes under section titles and around each article's first letter; the six counts on bronze prutah roundels above wave-scroll borders; article titles on an inscribed tablet with interpunct breadcrumbs; an oil-lamp flame on the FAQ; the footer credit in a tabula ansata; hairline colonnade rules between columns; and, on wide screens, the title-panel illustration under a Roman arch with a stone surround. Everything is drawn in CSS; no image files are involved. The front page sets its own sizes for these in `front.css`, and under every scheme but Ochre it keeps the scheme's own ground.

## Fonts

All fonts are bundled in `assets/fonts/` as WOFF2 and declared in `assets/css/fonts.css`. Nothing loads from a third-party server. Every licence (fonts, scripts, icons, images) is in the one file `LICENSES.md` at the root, so only runtime assets sit under `assets/`.

| Font | Role |
| --- | --- |
| Cinzel | Roman inscriptional capitals: site title, kicker, front-page headline, section titles, the author's name, count numerals, the texts on the wax tablets, rail numerals |
| Dubidam | Article titles, FAQ questions, buttons, series and footer links |
| Sabon Next LT | Body text and the menu |
| EB Garamond | Quotations, footnotes and the book synopsis, plus the ʿ, ʾ and dotted transliteration letters Sabon Next lacks. Each face is three files: `eb-garamond-<face>.woff2` (the characters the site writes and the rest of standard Latin, 62–69 KB), `-greek` (13–17 KB) and `-extra` (everything else the font draws, 39–44 KB), each with its `unicode-range`, so a page downloads only what it uses |
| Special Elite | Labels: chapter numbers, breadcrumbs, bylines, data labels, timeline dates, footer credit |
| KFGQPC HAFS Uthmanic Script | Quranic verses in Arabic, and nothing else (class `quran`) |
| Dubidam Arabic | Hadiths in Arabic, and nothing else (class `hadith`), in regular weight; the light and bold cuts are bundled for any text set at those weights |
| Arslan Wessam | All other Arabic script (the default for every `lang="ar"` element), and the fallback beneath the other two (style A for regular, style B for bold) |

The free edition of Dubidam replaces its digits and most punctuation with a watermark. Its `@font-face` rules therefore cover letters only, and digits and punctuation in headings come from EB Garamond. The free edition of Dubidam Arabic does the same to Arabic-Indic digits, the Arabic semicolon and question mark, quotation marks and dashes, so its rules list only the letters and marks it draws properly (96 characters); everything else in a hadith comes from Arslan Wessam. A Quranic verse is marked `<p class="arabic quran" lang="ar" dir="rtl">` and a hadith `class="arabic hadith"` (or `<span class="hadith" lang="ar">` inline).

### Licensing

The theme's own code is licensed under the GNU General Public License v3 or later; the full text is in `LICENSE`. The bundled fonts, illustrations and photographs are not covered by that licence and keep their own: each one's licence is listed below and in `LICENSES.md`. A licence belongs to its owner and cannot be changed by the theme, so none of the fonts is relicensed.

EB Garamond and Cinzel (SIL Open Font License) and Special Elite (Apache License 2.0) are free for web use; their licences are in `LICENSES.md`. Check the others before the site goes public:

- **Sabon Next LT** is a Monotype font. A desktop license does not cover web embedding; a web font license is required.
- **Dubidam** is the free personal-use edition from NamelaType. A site that sells a book needs the commercial license, which also removes the watermarked glyphs.
- **KFGQPC HAFS Uthmanic Script**, King Fahd Glorious Quran Printing Complex. It is free of cost to use, copy and distribute, but its licence forbids selling, modifying, altering or reproducing it. The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped. The file is `assets/fonts/kfgqpc-hafs-uthmanic-script.woff2`, not subset. The full text is beside it in `assets/fonts/kfgqpc-hafs-uthmanic-script-LICENSE.txt`.
- **Dubidam Arabic** is the free personal-use edition from NamelaType (the font names say "FREE PERSONAL USE"), supplied by the site owner in three weights. The same licence point applies as for Dubidam: a site that sells a book needs the commercial license, which also removes the watermarked glyphs. See `LICENSES.md`.
- **Arslan Wessam** is distributed through Dev-Point.com with no license file. Its embedding flag permits web use, but confirm the terms with the author.
