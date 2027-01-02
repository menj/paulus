# Changelog

All notable changes to this theme are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [2.78.0] - 2027-01-02

The front page is rebuilt from what a reader of first-century Roman Judaea would know: letters cut in limestone, wax tablets and a sealed list of witnesses. `content_version` stays at 2.77.161, since no article or page changes.

### Added
- `[paulus_tablets]`: The Charges as six wax tablets, one to a count, with the words of Paul in the wax and the words of ʿĪsā ibn Maryam cut in the wood beneath. The wax comes off under a mouse, a pen, a finger or the button, and the tablet then leads to the count. The counts are tabs with arrow keys; without script, and in forced colours, both texts are printed; with reduced motion the button works at once. `assets/js/tablets.js`, loaded on the front page alone.
- `[paulus_front_part]`: The Man as a table of contents, and The Witnesses as the list of a Roman deed, each name sealed in the groove.
- `assets/css/front.css`, the front page's own stylesheet, and `tests/front-page-test.php`.

### Changed
- `[paulus_hero]`: the title is one line of inscription across the page, with points between the words. Above it stand the kicker and, at the right, the Greek of the site's name, as every section opens; below it the claim, the author's name in capitals, the lede and the button, with the portrait beside them and the meander at the foot. On a phone the title takes two lines and the portrait comes last.
- The answers and the Islamic dilemma stand in the same columns as the sections above; the book closes the page on a field of the accent colour.
- On the front page the header fills the width of the page's grid and its targets are at least 44 pixels high.
- Under every colour scheme but Ochre the front page keeps the scheme's own ground, which the ornament layer painted ochre.
- The Charges and the answers keep the rosette under the heading, the counts on bronze coins under wave borders, and the oil-lamp flame on each question. The counts stand in an open list beside the tablet, not on cards; the questions stand in two columns on a wide screen.
- The buttons on the front page take the theme's own corner radius, as the header's do, and the tablet's wooden frame has slightly worn corners.
- The hero's default introduction is the owner's own wording: "Saul of Tarsus hunted the followers of the Messiah, then claimed to speak for him." It replaces the one that began with the men who stoned Stephen. An introduction saved under Theme Options, Front page is left alone.
- The hero's text and the portrait have a column each on a wide screen, and the text is sized to fill the height beside the portrait.
- Less empty space through the page: The Man stands in two columns, and every title fills its line.
- `README.md` lists the three shortcodes, the six tests and the stylesheets and scripts it had left out, and gives the right widths for the menu button (600 to 1023 pixels).

### Removed
- The styles of the old hero in `theme.css` and `ornament.css`. `[paulus_story]` and `[paulus_parts]` stay, for templates saved in the Site Editor.

## [2.77.161] - 2027-01-02

The Privacy Policy covers advertising. `content_version` is 2.77.161, since shipped text changes.

### Added
- Privacy Policy: a section "Advertisements" on Google AdSense, what Google receives, the cookies set, and how to turn off personalised advertising.

### Changed
- Privacy Policy: the sentence on fonts and images now speaks of the site's own and says that Google's advertisements and statistics load from Google. The search description and the summary name advertising cookies.

## [2.77.160] - 2027-01-02

Two search faults of the Journal, found in an audit of the live site. `content_version` is 2.77.160, since shipped text changes.

### Fixed
- Under Rank Math the Journal and its entries were missing from the XML sitemap, because Rank Math's own setting for the entry type was not on. `paulus_journal_sitemap_on()` turns it on once, clears Rank Math's sitemap cache and records it in the option `paulus_journal_sitemap`.
- Under Rank Math or Yoast SEO, a Journal year or month named `/journal/` as its canonical address. `paulus_journal_canonical()` gives each its own, with its page number.
- "The religion of Paul today": the footnote link to the Charisma News article led to a missing page and now goes to the article's present address.

### Added
- `tests/journal-seo-test.php`.

## [2.77.159] - 2027-01-01

One new Journal entry. `content_version` is 2.77.159, since shipped text changes.

### Added
- Journal entry "Did Paul give ʿĪsā the name of God? Philippians 2 and the name above every name" (`did-paul-give-isa-name-of-god`), dated 2027-05-04, with its search title, tags and pullquote. It reads Philippians 2:5–11 beside Exodus 23:21, Isaiah 45:23, the Apocalypse of Abraham and 1 Corinthians 15:28.

### Changed
- "Did Paul call ʿĪsā God?" and "Was Paul a henotheist?" point to the new entry.

## [2.77.158] - 2027-01-01

Every year before the modern era carries BCE or CE. `content_version` is 2.77.158, since shipped text changes. No address changes.

### Changed
- CE is written after 171 dates before 1500 in 55 texts, among them every entry of the timeline, and in three picture credits and the titles and descriptions of two Journal entries. Quotations and book titles keep their own wording.
- The owner's rule on BCE and CE in `.claude/CLAUDE.md` and `SSOT.md` is replaced.

### Added
- `tests/era-test.php`, which fails on a bare year from 100 to 1499 after a word that dates it.

## [2.77.157] - 2027-01-01

The site tells one story: Paul is a false apostle. `content_version` is 2.77.157, since shipped text changes. No address changes.

### Changed
- **Three questions.** An apostle is one who is sent. The Man asks who sent him, The Charges whether the message arrived, The Witnesses who vouches for him. The section descriptions, the front page's bridging lines and its default introduction now put those questions. A section description edited on the site is kept.
- **Order.** In The Man, the two articles on the Roman follow "The purse", so Paul appeals to Caesar after his arrest and no longer before he has persecuted anyone. In Count VI, the failed prophecy and the death of Paul come before the Romans and his heirs. The study guide follows the same order, with James first among the witnesses.
- **Openings.** 49 articles open on a scene or a pair of texts, with the verse named, before any judgment.
- **Endings.** 38 articles close on a line that leads to the next.
- **The Verdict** returns to the coats of Acts 7:58 and answers the three questions first.
- "Paul at a glance" states the three questions.

### Added
- SSOT: "The story", the rule for the order and for each chapter.
- `tests/story-test.php`.

## [2.77.156] - 2027-01-01

The shipped texts are no longer public. No content change: `content_version` stays 2.77.155.

### Security
- The web server refuses the theme's `content/` folder (403). Its JSON files hold every scheduled Journal entry in full, and anyone with the address could read one before its date. The theme's `.htaccess` names the folder, `content/.htaccess` refuses it wherever the theme sits, and README has the matching Nginx line. WordPress reads the files from disk and is not affected.

### Added
- `tests/content-private-test.php`.

## [2.77.155] - 2027-01-01

One page has a new address. `content_version` is 2.77.155, since shipped text changes.

### Changed
- `/pauls-missionary-journeys/` is now `/missionary-journeys-of-paul/`, at the owner's request. The manifest entry carries `was_slug`, so the sync renames the page in place and keeps its ID, text and history, and the old address redirects to the new one. Its title is unchanged, and so is the name of its file.
- Every text that links to the page uses the new address.
- `[paulus_link]` follows a renamed address, so a text edited by hand on the site that still names the old one keeps its link.

## [2.77.154] - 2027-01-01

Broken links repaired. `content_version` is 2.77.154, since shipped text changes.

### Added
- `tests/article-links-test.php`: every `[paulus_link]` in the shipped text must name an address in the manifest.

### Changed
- README: the licence of `paul-monastery-icon` and the size of the two 4K pictures are stated.

### Fixed
- Six Journal entries linked to an article by its file name instead of its address, so the page printed the bare name: `the-potter-and-the-clay`, `the-pagan-poets-paul-quotes`, `the-circumcision-of-timothy`, `cunning-in-corinth-deception-in-rome`, `before-god-i-do-not-lie` and `paul-in-athens`.

## [2.77.153] - 2027-01-01

A new Journal entry. `content_version` is 2.77.153, since shipped text changes.

### Added
- Journal: "Paul and the villages of Kedar" (`journal-paul-and-the-villages-of-kedar.json`, dated 2027-04-27 09:00, cover `mountain-peak-above-clouds-15295796`). Acts 13:47 beside Isaiah 49 and 42, Kedar in Genesis and Ezekiel, Barnes and Gill on Isaiah 42:11, the description of the Prophet ﷺ in al-Bukhārī no. 2125, a table, and an answer from Matthew 12 and Luke 2.

### Changed
- `apostle-to-the-gentiles.json`, `c10-no-prophet-between-2.json`, `pauls-missionary-journeys.json`, `journal-damascus-road-three-versions.json` and `journal-hagar-the-mother-paul-cast-out.json` have new text that links to the entry.

## [2.77.152] - 2027-01-01

A new Journal entry. `content_version` is 2.77.152, since shipped text changes.

### Added
- Journal: "Hagar, the mother Paul cast out" (`journal-hagar-the-mother-paul-cast-out.json`, dated 2027-04-20 09:00, cover `desert-footprints`). Galatians 4:21-31 beside Genesis 16, 17 and 21 in a table, Philo's earlier allegory of Hagar, Barnes, Luther, Meyer and Baur on the argument, and the Hājar of al-Bukhārī no. 3364 with a second table.

### Changed
- `c06-twisting-the-scriptures-2.json`, `c07-borrowings-from-the-rabbis.json`, `journal-all-israel-will-be-saved.json` and `journal-paul-onesimus-and-slavery.json` have new text that links to the entry.

## [2.77.151] - 2027-01-01

Two images at 4K, in two articles. `content_version` is 2.77.151, since shipped text changes.

### Added
- The image `saint-paul-daddi-1333` (2880 × 3840), a detail of Bernardo Daddi's panel in the National Gallery of Art, Washington (CC0), in `c13-lies-curses-and-guile.json`.
- The image `paul-monastery-icon` (2928 × 3840), enlarged from a clean copy, in `c04-by-their-fruits-2.json`. Credited to Monastery Icons and used with permission.

### Fixed
- The structured data for a figure says "via Wikimedia Commons" only when its source is there.

### Removed
- The image `paul-icon-gold-ground`, a small crop of the same icon, wrongly marked public domain in 2.77.150.

## [2.77.150] - 2027-01-01

A new image in one article. `content_version` is 2.77.150, since shipped text changes.

### Added
- The image `paul-icon-gold-ground`, an icon supplied by the owner, credited to an unknown iconographer and marked public domain.

### Changed
- `c04-by-their-fruits-2.json`: the section "Paul on Paul" shows the icon in place of the statue.

## [2.77.149] - 2027-01-01

New text in three articles. `content_version` is 2.77.149, since shipped text changes.

### Added
- `c04-by-their-fruits-2.json`: a section, "Paul on Paul", with a table of Paul's admissions in his own words (Romans 3:7; 7:14, 19, 21; 1 Corinthians 9:20; 2 Corinthians 12:7, 16).

### Changed
- `c13-lies-curses-and-guile.json` and `c02-who-was-paul-2.json` link to the new section.

## [2.77.148] - 2027-01-01

A new Journal entry. `content_version` is 2.77.148, since shipped text changes.

### Added
- Journal: "The decree Paul never mentions" (`journal-the-decree-paul-never-mentions.json`, dated 2027-04-15 09:00, cover `parchment-scroll-wax-seal-5425649`). A table of the places in Paul's letters where the decree of Acts 15 should appear, the silence in Galatia and Corinth, Ellicott and Meyer on it, Gangra and Augustine on its later history, and a table of the four rules beside Qurʾān 5:3-5.

### Changed
- `c04-the-jerusalem-council.json`, `c15-james-the-brother.json`, `journal-idol-meat-paul-against-jerusalem.json` and `journal-peter-against-paul-at-antioch.json` have new text that links to the entry.

## [2.77.147] - 2027-01-01

The name of the city follows the period. `content_version` is 2.77.147, since shipped text changes.

### Changed
- "Islamicjerusalem" becomes "Jerusalem" wherever the text speaks of a time before the Islamic conquest, including the title, description and pull quote of "The purse". The name "Islamicjerusalem" stays in `c09-the-religion-of-paul-today.json`, which speaks of the present day, and now also describes four modern photographs. Files: `12-first-witnesses.json`, `answers.json`, `c02-who-was-paul.json`, `c04-the-jerusalem-council-2.json`, `c04-the-jerusalem-council.json`, `c05-the-letters-of-a-man-2.json`, `c06-the-gospels-and-the-new-covenant.json`, `c07-borrowings-from-the-rabbis.json`, `c09-the-church-that-followed-paul.json`, `c13-lies-curses-and-guile.json`, `c14-the-purse.json`, `c14-the-roman-2.json`, `c14-the-roman.json`, `c15-james-the-brother.json`, `journal-before-god-i-do-not-lie.json`, `journal-cunning-in-corinth-deception-in-rome.json`, `study-questions.json`, `was-paul-married.json`.
- `.claude/CLAUDE.md` and `SSOT.md` record the rule.

## [2.77.146] - 2027-01-01

A new Journal entry. `content_version` is 2.77.146, since shipped text changes.

### Added
- Journal: "Before God, I do not lie" (`journal-before-god-i-do-not-lie.json`, dated 2027-04-13 09:00, cover `quill-pen-ink-manuscript-12944758`). A table of the oaths and what each answers, Matthew 5:34-37 and James 5:12, Augustine's defence in On Lying 28, two oaths against Acts 9, Qurʾān 68:10, 63:2 and 16:94, and al-Bukhārī 6108 and 4770 read at al-Maktabah al-Shāmilah.

### Changed
- `c13-lies-curses-and-guile.json`, `journal-who-was-lying-at-antioch.json`, `c03-a-self-appointed-apostle.json` and `journal-damascus-road-three-versions.json` have new text that links to the entry.

## [2.77.145] - 2027-01-01

A new Journal entry. `content_version` is 2.77.145, since shipped text changes.

### Added
- Journal: "Paul in Athens: Acts 17 taken apart" (`journal-paul-in-athens.json`, dated 2027-04-08 09:00, cover `acropolis-and-areopagus`). It goes through the whole chapter: a table of Acts 17 against Paul's letters, the Berean test, the altar (Pausanias and Jerome), the hymn to Zeus, the missing gospel, Acts 17:30 against Romans 1, the origin of the speech (Thucydides and Xenophon), and Ibrāhīm in Qurʾān 21:66-67. One new image, a photograph from Wikimedia Commons.

### Changed
- `pauls-missionary-journeys.json`, `c05-adapting-the-message.json`, `c04-the-jerusalem-council-2.json`, `journal-the-pagan-poets-paul-quotes.json` and `journal-sam-shamoun-on-paul.json` have new text that links to the entry. The pagan poets entry also drops its praise of the speech.

## [2.77.144] - 2027-01-01

A new Journal entry. `content_version` is 2.77.144, since shipped text changes.

### Added
- Journal: "Enemies of the cross" (`journal-enemies-of-the-cross.json`, dated 2027-04-06 09:00, cover `papyrus-46`). It develops an argument by Dr. Ali Ataie, credited in the first note: five passages of Paul in a table, Mark 8:31-33 beside Philippians 3:19, Daniel 9:26, 1 Corinthians 15:11 and Galatians 5:11 answered, Ignatius and Irenaeus, and Qurʾān 4:157-158.

### Changed
- `c15-the-quran-as-witness.json`, `c10-no-prophet-between.json`, `journal-paul-and-apollos.json`, `journal-who-was-lying-at-antioch.json`, `journal-deliver-this-man-to-satan.json` and `journal-paul-and-thecla.json` have new text. The first four link to the entry. The Antioch entry also gains a passage on Marcion's copy of Galatians, from Tertullian and Harnack, and the Satan and Thecla entries each lose a sentence that gave Paul undue credit.

## [2.77.143] - 2027-01-01

A new Journal entry. `content_version` is 2.77.143, since shipped text changes.

### Added
- Journal: "The body of Christ" (`journal-the-body-of-christ.json`, dated 2027-03-30 09:00, cover `roman-mosaic-floor-ancient-37650503`). It reads 1 Corinthians 12:12-27 with Chrysostom and Augustine, sets it beside Livy's fable and a line of Seneca, lists five passages in a table, and answers from five passages of the Qurʾān and three hadiths read on Shamela.

### Changed
- `c05-seven-doctrines.json`, `c06-the-gospels-and-the-new-covenant-2.json`, `journal-the-supper-paul-received.json`, `journal-paul-and-speaking-in-tongues.json` and `journal-the-pagan-poets-paul-quotes.json` have new text that links to the entry.

## [2.77.142] - 2027-01-01

A new Journal entry. `content_version` is 2.77.142, since shipped text changes.

### Added
- Journal: "Paul and Thecla" (`journal-paul-and-thecla.json`, dated 2027-03-25 09:00, cover `etchmiadzin-thecla`). It tells the legend scene by scene in a table, from M. R. James's translation, answers whether there was anything between the two, sets the story beside 1 Corinthians 7 and 1 Timothy, and has a section on her shrine at Maaloula in Syria, and answers from the Qurʾān and a hadith read on Shamela. Three new figures: `thecla-in-flames-tarragona` (Turol Jones, CC BY 2.0), `paul-theoclia-ephesus` (public domain) and `maaloula-saint-thecla` (Heretiq, CC BY-SA 3.0).

### Changed
- `c06-owning-the-new-testament.json`, `was-paul-married.json`, `c05-the-letters-of-a-man-2.json`, `journal-women-paul-greeted.json` and `journal-the-beasts-at-ephesus.json` have new text that links to the entry.

## [2.77.141] - 2027-01-01

A new Journal entry. `content_version` is 2.77.141, since shipped text changes.

### Added
- Journal: "Deliver this man to Satan" (`journal-deliver-this-man-to-satan.json`, dated 2027-03-23 09:00, cover `closed-old-wooden-door-34422178`). It sets 1 Corinthians 5:1-13 beside Deuteronomy 17 and Matthew 18, compares four readings of "the destruction of the flesh" in a table, weighs 2 Corinthians 2 and 7, and answers from five passages of the Qurʾān and two hadiths read on Shamela.

### Changed
- `c13-lies-curses-and-guile.json`, `c13-the-flesh-2.json`, `journal-the-love-chapter-and-the-curses.json` and `journal-does-paul-call-satan-a-god.json` have new text that links to the entry.

## [2.77.140] - 2027-01-01

A new Journal entry. `content_version` is 2.77.140, since shipped text changes.

### Added
- Journal: "Hair, nature and the veil" (`journal-hair-nature-and-the-veil.json`, dated 2027-03-18 09:00, cover `augustus-veiled-head`). It goes through the six reasons of 1 Corinthians 11:3-16 in a table, sets "nature" beside the Nazirite vow, Calvin and Paul's own vow in Acts, and the bare head beside Roman worship and Aaron's turban, and compares the covering with six passages of the Qurʾān and three hadiths read on Shamela.
- Figure `augustus-veiled-head` (Via Labicana Augustus, Fabrizio Garrisi, CC0, Wikimedia Commons), at 1,280 and 720 pixels.

### Changed
- `c06-owning-the-new-testament-2.json`, `c07-borrowings-from-the-rabbis.json`, `c13-women-slaves-and-caesar.json` and `journal-women-paul-greeted.json` have new text that links to the entry.

## [2.77.139] - 2027-01-01

A new Journal entry. `content_version` is 2.77.139, since shipped text changes.

### Added
- Journal: "The beasts at Ephesus" (`journal-the-beasts-at-ephesus.json`, dated 2027-03-16 09:00, cover `ancient-stone-seats-amphitheatre-emp-33678797`). It sets 1 Corinthians 15:32 beside Acts 19-20 and Paul's own lists of dangers, the law on Roman citizens, five readings of the verse, the lion of the *Acts of Paul* with Tertullian and Jerome on its author, three passages of the Qurʾān and a hadith read on Shamela.

### Changed
- `c05-the-letters-of-a-man.json`, `pauls-missionary-journeys.json`, `c09-the-failed-prophet-2.json` and `journal-was-paul-a-roman-citizen.json` have a new paragraph each that links to the entry.

## [2.77.138] - 2027-01-01

A new Journal entry. `content_version` is 2.77.138, since shipped text changes.

### Added
- Journal: "Cunning in Corinth, deception in Rome" (`journal-cunning-in-corinth-deception-in-rome.json`, dated 2027-03-11 09:00, cover `chameleon-on-branch-21774684`). It sets out Mark D. Given's case that Paul used ambiguity, cunning and deception, from three of Given's papers, a list message and Samuel Byrskog's review, with Clement, John Chrysostom, Jerome and the objector in Macarius Magnes, four passages of the Qurʾān and two hadiths read on Shamela.

### Changed
- `c05-adapting-the-message.json` and `c04-by-their-fruits-2.json` have a new paragraph each, and `c13-lies-curses-and-guile.json` and `journal-the-circumcision-of-timothy.json` link to the entry.

## [2.77.137] - 2027-01-01

A new Journal entry. `content_version` is 2.77.137, since shipped text changes.

### Added
- Journal: "The circumcision of Timothy" (`journal-the-circumcision-of-timothy.json`, dated 2027-03-09 09:00, cover `dirt-road-fork-desert-two-ways-5075777`). It sets Acts 16:1-4 beside Galatians 2, 5 and 6, 1 Corinthians 7 and Philippians 3:2, the letters of Jerome and Augustine on the scene, the Qurʾān (16:123) and four hadiths read on Shamela.

### Changed
- `c05-seven-doctrines-2.json` has a new paragraph on Timothy under circumcision, `c05-adapting-the-message.json` gives the scene as an example, and `c05-the-letters-of-a-man-2.json` and `journal-peter-against-paul-at-antioch.json` link to the entry.

## [2.77.136] - 2027-01-01

A new Journal entry. `content_version` is 2.77.136, since shipped text changes.

### Added
- Journal: "The signs of a true apostle" (`journal-the-signs-of-a-true-apostle.json`, dated 2027-03-04 09:00, cover `corinth-apollo`). It sets 2 Corinthians 12:12 beside Acts 18, Deuteronomy 13:1-5, Exodus 7, Matthew 7 and 24, John 10:41, the Qurʾān (3:49-50; 13:38; 29:51; 54:1) and four hadiths read on Shamela.

### Changed
- `c04-by-their-fruits.json` has a new paragraph on the signs claimed at Corinth, and `c03-a-self-appointed-apostle.json` and `journal-satan-paul-and-damascus.json` link to the entry.

### Fixed
- Six footnotes whose arrow led nowhere, in `c04-by-their-fruits.json` and five other texts, lead back to their place again.

## [2.77.135] - 2026-12-31

Pen marks. `content_version` stays 2.77.134, since no shipped text changes.

### Added
- A few chosen words in twelve articles and Journal entries, and the key phrase of every pullquote, are underlined, circled, highlighted or bracketed by hand as the reader reaches them, in the colours of the scheme (`inc/pen.php`, `assets/js/pen.js`, `assets/css/pen.css`, `content/pen-marks.json`). They stand still for readers who ask for less motion, and print and the PDF leave them out.
- The shortcode `[paulus_pen style="circle"]words[/paulus_pen]` marks other words in the editor.
- Theme Options, Reading: a switch for the marks (`pen_marks`, on by default).
- `tests/pen-test.php`.

## [2.77.134] - 2026-12-28

A new Journal entry. `content_version` is 2.77.134, since shipped text changes.

### Added
- Journal: "Buried with him in baptism" (`journal-buried-with-him-in-baptism.json`, dated 2027-03-02 09:00, cover `reflection-in-still-lake-water-40431281`). It sets Romans 6:3-7 beside Mark 1:4-5, Luke 3:8-14, Acts 2:38 and 19:3-7, Josephus, Apuleius, the Qurʾān (2:138; 5:6; 25:70) and three hadiths read on Shamela.

### Changed
- `c05-seven-doctrines.json` has a new paragraph on baptism into a death, and `c06-twisting-the-scriptures-2.json` and `journal-baptism-for-the-dead.json` link to the entry.

## [2.77.133] - 2026-12-28

A new Journal entry. `content_version` is 2.77.133, since shipped text changes.

### Added
- Journal: "The law given by angels" (`journal-the-law-given-by-angels.json`, dated 2027-02-25 09:00, cover `mountain-peak-above-clouds-15295796`). It sets Galatians 3:19-20 beside the Torah, Genesis 22:15-18, Josephus, Acts 7:53, the Qurʾān (2:97; 4:164; 5:44; 7:144-145; 20:14; 42:51) and two hadiths read on Shamela.

### Changed
- `c05-seven-doctrines-2.json` and `c06-twisting-the-scriptures-2.json` each have a new paragraph on the argument, with a link to the entry. `journal-the-veil-of-moses.json` links to it too.

## [2.77.132] - 2026-12-28

A new Journal entry. `content_version` is 2.77.132, since shipped text changes.

### Added
- Journal: "All Israel will be saved" (`journal-all-israel-will-be-saved.json`, dated 2027-02-23 09:00, cover `jerusalem-olive-trees`). It sets Romans 11:26 beside 1 Thessalonians 2:16 and Isaiah 59:20, and beside the Qurʾān (2:122-124; 3:113-114; 4:123; 5:13) and two hadiths read on Shamela.

### Changed
- `c05-seven-doctrines-2.json` has a new paragraph on who Israel is, and `c13-lies-curses-and-guile.json` a new sentence on the two verdicts. Both link to the new entry, as do the entries on Sam Shamoun and the potter.
- A footnote's link back to the text works again in `c05-seven-doctrines-2.json`.

## [2.77.131] - 2026-12-28

Annotated book pages for the lost letters. `content_version` is 2.77.131, since shipped text changes.

### Added
- Five figures in `assets/images/church/`, each a scan of a printed page from the Internet Archive with the passage highlighted and numbered: `calvin-1848-lost-epistle`, `wesley-1850-not-extant`, `robertson-plummer-1911-now-lost`, `post-1901-letter-not-preserved`, `lightfoot-1879-laodiceans`. All are out of copyright and recorded in `content/images.json`.
- "The lost letters of Paul" shows all five, and quotes Post's Arabic Bible dictionary and Bart Ehrman. "The letters of a man" shows Calvin's page.

### Changed
- The footnotes of the entry give the editions and pages shown. The torn-paper figure is out.

## [2.77.130] - 2026-12-28

A new Journal entry. `content_version` is 2.77.130, since shipped text changes.

### Added
- Journal: "Paul and speaking in tongues" (`journal-paul-and-speaking-in-tongues.json`, dated 2027-02-18 09:00, cover `foggy-forest-path-3408552`). It sets 1 Corinthians 14 beside Acts 2, Plato on Delphi, the Qurʾān (4:43; 14:4) and two reports in al-Bukhārī read on Shamela.

### Changed
- `c07-witnesses-and-angels.json` has a new section, "Speech that no one understands", and `c06-owning-the-new-testament-2.json` a new paragraph on 1 Corinthians 14:22-23. Both link to the new entry.

## [2.77.129] - 2026-12-28

A new Journal entry. `content_version` is 2.77.129, since shipped text changes.

### Added
- Journal: "The lost letters of Paul" (`journal-the-lost-letters-of-paul.json`, dated 2027-02-16 09:00, cover `bundle-of-old-letters-envelopes-18690578`). It covers the letters in 1 Corinthians 5:9, 2 Corinthians 2:4 and Colossians 4:16, with Calvin, Wesley, Lightfoot, and Robertson and Plummer read in their own texts.

### Changed
- "The letters of a man" has a new section, "The letters that are missing", and "The Injīl and the letters" a new paragraph on how the two records were kept. Both link to the new entry, as does "Thirteen letters or fourteen?".
- "The loving Paul", in `c13-lies-curses-and-guile.json`, now quotes the chapter on love itself.

## [2.77.128] - 2026-12-28

A new Journal entry. `content_version` is 2.77.128, since shipped text changes.

### Added
- Journal: "Love is patient: Paul's love chapter beside his curses" (`journal-the-love-chapter-and-the-curses.json`, dated 2027-02-11 09:00, cover `row-of-candles-31098134`). It sets 1 Corinthians 13:4-5 beside Galatians, Philippians and Acts, and beside reports in al-Bukhārī and Muslim read on Shamela.

### Changed
- `c13-lies-curses-and-guile.json` links to the new entry.

## [2.77.127] - 2026-12-28

A new Journal entry. `content_version` is 2.77.127, since shipped text changes.

### Added
- Journal: "The pagan poets Paul quotes, and the hymn to Zeus" (`journal-the-pagan-poets-paul-quotes.json`, dated 2027-02-09 09:00, cover `areopagus`). It sets Acts 17:28, 1 Corinthians 15:33, Titus 1:12 and Acts 26:14 beside Aratus, Cleanthes, Callimachus, Euripides, Jerome and the Qurʾān.

### Changed
- `c05-adapting-the-message.json` and `c13-lies-curses-and-guile.json` link to the new entry.

## [2.77.126] - 2026-12-28

A new Journal entry. `content_version` is 2.77.126, since shipped text changes.

### Added
- Journal: "The potter and the clay: what Paul did with Jeremiah's picture" (`journal-the-potter-and-the-clay.json`, dated 2027-02-04 09:00, cover `cracked-clay-pot-8890065`). It sets Romans 9:18-23 beside Jeremiah 18, Exodus 7-9, Ben Sira, Josephus, Origen, Chrysostom, Calvin and the Qurʾān.

### Changed
- `c09-the-church-that-followed-paul-2.json` links to the new entry.

## [2.77.125] - 2026-12-28

Footnotes finished. `content_version` is 2.77.125, since shipped text changes.

### Fixed
- Footnotes in 17 texts told the reader to check a source before quoting it. Each has been checked and now cites its source, or says plainly what was not seen.
- "Is Simon Magus Paul?": F. Stanley Jones rejects the name "Ascents of James" for the source of Recognitions 1.27-71; the entry had said that he used it.
- "What no eye has seen": Jerome does not call the Elijah apocryphon later or dependent; the entry now gives what he says.
- "Four guesses about Paul's wife": Clement of Alexandria is quoted from the printed translation, "to greet his wife".
- "Sam Shamoun on Paul": the reading of the "super-apostles" is given as that of some scholars, with a source.

### Added
- `tests/unfinished-notes-test.php` fails if a shipped text tells the reader to check a source before it is quoted.

## [2.77.124] - 2026-12-28

A new Journal entry. `content_version` is 2.77.124, since shipped text changes.

### Added
- Journal: "The supper Paul says he received from the Lord" (`journal-the-supper-paul-received.json`, dated 2027-02-02 09:00, cover `old-bread-loaf-wooden-table-19987202`). It sets 1 Corinthians 11:23-30 beside the four Gospels, the Didache, Leviticus 17, Justin Martyr and Sūrah al-Māʾidah.

### Changed
- `journal-what-paul-never-said-about-jesus.json` and `journal-early-sources-that-skip-the-cross.json` link to the new entry.
- `journal-early-sources-that-skip-the-cross.json`: the Didache is now quoted and cited from the translation of M. B. Riddle, in place of two notes that asked for the wording to be checked.

## [2.77.123] - 2026-12-28

A new Journal entry. `content_version` is 2.77.123, since shipped text changes.

### Added
- Journal: "Why not rather suffer wrong? Paul and the courts" (`journal-paul-and-the-courts.json`, dated 2027-01-28 09:00, cover `courthouse-stone-columns-16603615`). It sets 1 Corinthians 6:1-8 beside Romans 13, the trials in Acts, Deuteronomy 1, the Qurʾān and al-Bukhārī nos. 2416-2417 and 6967.

### Changed
- `c14-the-roman-2.json` links to the new entry.
- `UPGRADING.md`: the second gap list is finished, and a third is opened.

## [2.77.122] - 2026-12-28

A new Journal entry. `content_version` is 2.77.122, since shipped text changes.

### Added
- Journal: "Baptism for the dead: the custom Paul let pass" (`journal-baptism-for-the-dead.json`, dated 2027-01-26 09:00, cover `rock-cut-tomb-entrance-stone-38072625`). It sets 1 Corinthians 15:29 beside Tertullian, Chrysostom, the African canons, Ezekiel 18, the Qurʾān and al-Bukhārī nos. 1360, 1388 and 1852.

### Changed
- `original-sin.json` links to the new entry.

## [2.77.121] - 2026-12-28

A new Journal entry. `content_version` is 2.77.121, since shipped text changes.

### Added
- Journal: "The lawless one: a riddle in Paul's name" (`journal-the-lawless-one.json`, dated 2027-01-21 09:00, cover `dark-thunderclouds-storm-1019991`). It sets 2 Thessalonians 2 beside 1 Thessalonians, Augustine, 1 Corinthians 9:21, Matthew, the Qurʾān and al-Bukhārī nos. 50, 3057 and 7131.

### Changed
- `journal-paul-and-the-return-that-failed.json` links to the new entry.

## [2.77.120] - 2026-12-28

A new Journal entry. `content_version` is 2.77.120, since shipped text changes.

### Added
- Journal: "The last Adam: the half-verse Paul added to Genesis" (`journal-the-last-adam.json`, dated 2027-01-19 09:00, cover `wind-blowing-dust-desert-5976943`). It sets 1 Corinthians 15:35-50 beside Genesis 2:7, Philo, Luke 24, the prophets, the Qurʾān and al-Bukhārī nos. 3349 and 4935.

### Changed
- `c06-twisting-the-scriptures-2.json` links to the new entry.

## [2.77.119] - 2026-12-28

A new Journal entry. `content_version` is 2.77.119, since shipped text changes.

### Added
- Journal: "The veil of Moses: the motive Paul added" (`journal-the-veil-of-moses.json`, dated 2027-01-14 09:00, cover `rembrandt-moses`). It sets 2 Corinthians 3 beside Exodus 34, with Targum Onkelos, Rashi, Ibn Ezra, the Gospels, the Qurʾān and al-Bukhārī no. 3.

### Changed
- `c06-the-gospels-and-the-new-covenant.json` links to the new entry.

### Fixed
- `answers.json`: "is a "the ministry of death"" in the answer on the law now reads as a sentence.

## [2.77.118] - 2026-12-28

Pullquotes. `content_version` stays 2.77.117, since no shipped text changes.

### Added
- Every article, Journal entry and eleven reader's guides (112 texts) show a pullquote: a sentence from the text on an inscribed tablet with Greek-key bands and the quotation mark on a bronze prutah, or between double rules with the mark in a diamond when the Ornament switch is off (`inc/pullquote.php`, `assets/css/pullquote.css`, `assets/css/ornament.css`, `content/pullquotes.json`).
- The editor's Pullquote block has the same look, and replaces the automatic pullquote in the post that holds it.
- Theme Options, Reading: a switch for the automatic pullquotes (`article_pullquote`, on by default).
- `tests/pullquote-test.php`.

## [2.77.117] - 2026-12-28

A new Journal entry. `content_version` is 2.77.117, since shipped text changes.

### Added
- Journal: "The righteous shall live by his faith: the word Paul left out" (`journal-habakkuk-the-word-paul-cut.json`, dated 2027-01-12 09:00, cover `paul-dunce-ink`). It sets Habakkuk 2:4 in Hebrew and Greek beside Romans 1:17 and Galatians 3:11, with the Qumran commentary, Makkot 24a, Hebrews, James and the opening of al-Bukhārī's Book of Faith.

### Changed
- `c06-twisting-the-scriptures-3.json` links to the new entry.

### Fixed
- `c06-twisting-the-scriptures-3.json`: the Greek given for "as it is written" was not Paul's. It now reads *kathōs gegraptai*, as in 1 Corinthians 2:9.

## [2.77.116] - 2026-12-28

The Islamic view of Paul is answered in brief on the pages that treat it, and the contextual links stop passing through redirects. `content_version` is 2.77.116, since shipped text changes in four files.

### Added
- `c10-no-prophet-between.json`: a direct answer to "What do Muslims believe about Paul?" near the opening, and a closing table of eleven scholars with volume and page.
- `c10-no-prophet-between-2.json`: Ibn Kathīr's own argument on Sūrah Yā Sīn 36:14, quoted from vol. 6, p. 573, in place of two paragraphs that rested on the word *mursalīn*; al-Baghawī on 9:30; and a table of the reports said to favour Paul.
- `answers.json`: "Did Muslims invent the charge against Paul?", answering the Christ Community Chapel talk of 2015.

### Fixed
- `inc/data/network-links.json`: 56 paths on this site carried the old section prefix (`/the-charges/typology/`) and reached the article through a 301. They now give the current address (`/typology/`). The sister themes' copies of the file need the same change.
- The example address in Theme Options, Contextual links, is a current one.
- `appendices.json`: a broken `span` tag around the Arabic of the hadith of the prison called Būlus.

## [2.77.115] - 2026-12-28

Two texts link to the full Muslim reply on islamicdilemma.info. `content_version` is 2.77.115, since shipped text changes in two files.

### Changed
- `islamic-dilemma.json`: the "Further reading on the Islamic dilemma" box lists Islamic Dilemma Is No Dilemma, linked to `https://islamicdilemma.info/muslim-response/`.
- `answers.json`: the answer to "Does the Qurʾān confirm the New Testament?" ends with a link to the same page.

## [2.77.114] - 2026-12-28

The older notes to Islamic sources were checked in Arabic on al-Maktabah al-Shāmilah. `content_version` is 2.77.114, since shipped text changes in 23 files.

### Changed
- Notes to al-Bukhārī, Muslim, al-Tirmidhī, al-Ṭabarī, al-Baghawī, al-Qurṭubī, Ibn Kathīr, al-Thaʿlabī, al-Nawawī, Ibn Hishām, Ibn Taymiyyah, Ibn ʿAsākir, ʿAbd al-Jabbār, al-Malaṭī and al-Shahrastānī give edition, volume, page and a link to the page.
- `journal-sam-shamoun-on-paul.json` links its sentence on Paul's marriage to `was-paul-married` and `four-guesses-about-pauls-wife`.

### Fixed
- `c10-the-early-islamic-record-2.json`: two quotations given to ʿAbd al-Jabbār were not found in the printed *Tathbīt*, and are replaced with passages from vol. 1, pp. 156 and 158. The quotation from al-Shahrastānī did not match the book and now does. The two chapters in part 13 that repeated the first are corrected with it.
- The same article no longer gives al-Malaṭī as a source for the saying about Paul, which is not in the printed text consulted.
- Ibn ʿAsākir's report from Wahb ibn Munabbih is in vol. 15, p. 333, and not vol. 5.
- The pages given for al-Ṭabarī's *Tārīkh* and al-Qurṭubī on 61:14 were wrong. They are vol. 1, p. 603 and vol. 18, p. 90.
- `c10-no-prophet-between-2.json` gives the names of the three messengers in 36:14 as the commentaries have them.
- `journal-the-ransom-hadith-in-muslim.json` follows what al-Nawawī writes, and the notes asking for a check are removed there and in `journal-what-no-eye-has-seen.json`.

## [2.77.113] - 2026-12-28

Sam Shamoun's words on Paul were compared with the transcript of the programme. `content_version` is 2.77.113, since shipped text changes. The transcript itself has not been compared with the sound of the video.

### Added
- Flow diagrams for articles: `<figure class="paulus-flow">` in `assets/css/theme.css`, two lanes of steps joined by arrows, in plain HTML lists that follow the colour scheme. No script.

### Changed
- `journal-sam-shamoun-on-paul.json` is rewritten. His words are now quoted in full, in blockquotes that match the transcript word for word, and each footnote links to the time in the video. Every passage is answered.
- The comparison of Paul with the Prophet has two tables (what Paul said of his opponents, and the two side by side) and two diagrams (who speaks for each man, and where each places marriage).
- New sections answer his comparison of Paul with the Prophet, and his use of Romans 5:13 for those who never heard.

### Fixed
- What the entry says of Paul's marriage now agrees with `was-paul-married.json` and `journal-four-guesses-about-pauls-wife.json`: unmarried when he wrote, and unknown before that. The opening of `was-paul-married.json` says "with him", since Clement of Alexandria, whom it quotes, believed that Paul had a wife at home.
- The quotation on husbands had lost its last words, "than Muhammad".
- The reply on Romans 11 left out that Paul calls Israel "beloved for the sake of their forefathers" there. It now says so.
- Paul's share of the New Testament is counted from the SBL Greek New Testament: 23.5 per cent for the thirteen letters, 17.4 for the seven. The notes asking for a check are removed here and in `c06-owning-the-new-testament.json`.
- `c13-women-slaves-and-caesar.json` quotes "the hero of Christianity" exactly, and `c05-seven-doctrines-2.json` no longer implies that he named Galatians 3:16.

## [2.77.112] - 2026-12-28

The Yusuf Ali quotations were compared with scans of three printed editions (1946, Delhi 1961, and a later revised edition). `content_version` is 2.77.112, since shipped text changes.

### Fixed
- `journal-the-ransom-hadith-in-muslim.json` quotes 35:18 as printed, "bear another's burden". The online text has "burdens".

## [2.77.111] - 2026-12-28

The Qurʾān is quoted in the translation of Abdullah Yusuf Ali throughout the site, by the owner's rule. `content_version` is 2.77.111, since shipped text changes.

### Changed
- 48 texts in `content/articles/` move from Saheeh International to Abdullah Yusuf Ali: the quotations, the figure captions, the footnotes and the entry on the Sources page. Sentences that lead into a quotation are adjusted where the new wording needs it. The old texts are added to `prior_hashes`.
- The wording is that of the later editions, with "Allah" for "God" and "messenger" for "apostle". The online text reads "one Allah" in 4:171, 5:73, 9:31 and 18:110; these are corrected to "One God", as the 1946 printing has it.
- The rule is recorded in `.claude/CLAUDE.md`, `README.md` and `SSOT.md`, and `LICENSES.md` names the translation.

### Added
- `tests/quran-translation-test.php` fails if an article names another translation or carries a phrase of the old one.

## [2.77.110] - 2026-12-28

Corrections after the Bible and Qurʾān quotations in the six latest Journal entries, and in the matching chapter sections, were compared with the ESV and Saheeh International. The quoted words all matched. `content_version` is 2.77.110, since shipped text changes.

### Fixed
- `journal-four-guesses-about-pauls-wife.json` said that the usual critical text of Matthew 19:29 lacks "wife". That holds for Nestle-Aland 28, but the SBL Greek New Testament prints it, and the entry now names the editions.
- `journal-sam-shamoun-on-paul.json` notes that the ESV prints 1 Corinthians 7:1 as words from the Corinthians' letter. Two notes asking for a check are removed, since it is done.
- `c13-women-slaves-and-caesar.json`: the section on the PBD Podcast now includes Paul's allowance in 1 Corinthians 7:21.
- `c05-seven-doctrines-2.json`: Philippians 3:7-9 is described more exactly.
- A doubled "about" in one footnote of each of the five chapters with a PBD Podcast section.

## [2.77.109] - 2026-12-28

A new Journal entry. `content_version` is 2.77.109, since shipped text changes.

### Added
- Journal: "Muhammad Ali Jauhar on Paul: pages from prison" (`journal-muhammad-ali-jauhar-on-paul.json`, dated 2027-01-07 09:00, cover `paul-portrait-oxblood`). It quotes his *My Life: A Fragment* (Lahore, 1942) from the scan at archive.org, with page numbers read from the page images, and notes three points where he should be quoted with care.

### Changed
- `c10-from-ibn-hazm-to-al-faruqi-2.json` links to the new entry. The old text is added to `prior_hashes`.
- The gap list of Journal entries in `UPGRADING.md` is finished.

## [2.77.108] - 2026-12-28

A new Journal entry. `content_version` is 2.77.108, since a shipped text is added.

### Added
- Journal: "P, A, U, L: four arguments for Paul, answered" (`journal-four-arguments-for-paul.json`, dated 2027-01-05 09:00, cover `paul-portrait-face`). It answers the four-letter case Vocab Malone made in debate (Preserved, Apostolic, Understanding, Life) from Paul's letters and the gospels, and takes up only what he said of Paul. His words come from an automatic transcript and are flagged to be checked against the video.

### Fixed
- The roadmap in `UPGRADING.md` called this the "PULL test". The acronym is PAUL.

## [2.77.107] - 2026-12-28

A new Journal entry. `content_version` is 2.77.107, since a shipped text is added.

### Added
- Journal: "Al-Qurṭubī on Paul: who may speak for God?" (`journal-al-qurtubi-on-paul.json`, dated 2026-12-31 09:00, cover `paul-portrait-ink`). It gives the argument of Abū al-ʿAbbās al-Qurṭubī (d. 1258) in *al-Iʿlām*, read at shamela.ws, that Paul's rulings bind no one because he is neither a prophet nor a messenger. It tells him apart from the Qurʾān commentator, sets the story of King Paul apart from history, and flags its translations to be checked against print.

### Changed
- The roadmap in `UPGRADING.md` drops Rashīd Riḍā from the gap list, since the chapter "Modern voices" already gives his verdict on Paul.

## [2.77.106] - 2026-12-27

A new Journal entry and two corrections. `content_version` is 2.77.106, since shipped text changes.

### Added
- Journal: "Ibn Taymiyyah on Paul" (`journal-ibn-taymiyyah-on-paul.json`, dated 2026-12-29 09:00, cover `paul-portrait-stone`). It gives his passages on Paul from *Minhāj al-Sunnah*, *al-Jawāb al-Ṣaḥīḥ* and *Majmūʿ al-Fatāwā*, read at shamela.ws, with volume and page, his judgement on the al-Shaʿbī report, and a note that the letter *al-Jawāb al-Ṣaḥīḥ* answers is by Paul of Antioch. The translations are ours and are flagged to be checked against print.

### Fixed
- `c10-the-early-islamic-record-2.json`: the Arabic quoted from *Majmūʿ al-Fatāwā* 28:483 is not on that page. The sentence that is there replaces it, with its transliteration and translation, and the section links to the new entry.
- `journal-sam-shamoun-on-paul.json`: the promise of a separate entry on his claims about Islam is removed, since the site answers only what he said of Paul.

## [2.77.105] - 2026-12-27

Five pages gain a section. `content_version` is 2.77.105, since shipped text changes.

### Changed
- `c09-the-church-that-followed-paul.json`, `c04-by-their-fruits.json`, `c06-owning-the-new-testament.json`, `c05-seven-doctrines-2.json` and `c13-women-slaves-and-caesar.json` each gain a short section (and one footnote) answering what Sam Shamoun said of Paul on PBD Podcast 907: his admission that Christianity is Pauline, the character claim, "half the New Testament", the seed and "rubbish" readings, and the charge against Islam over slavery set beside Paul's own words. Each links to "Sam Shamoun on Paul, checked". The old texts are added to `prior_hashes`. His claims about Islam are not taken up, since they are not about Paul.

## [2.77.104] - 2026-12-26

A new Journal entry. `content_version` is 2.77.104, since a shipped text is added.

### Added
- Journal: "Sam Shamoun on Paul, checked" (`journal-sam-shamoun-on-paul.json`, dated 2026-12-26 09:00, cover `paul-portrait-mirror`). It sets the claims he made about Paul on the PBD Podcast, episode 907 (16 December 2026), beside the letters and the sources, with the time code of each, keeps what he concedes (Pauline Christianity, Jesus wrote nothing, Paul's reach) and names him. Quotations come from the automatic transcript and are flagged to be checked against the video and in print.

## [2.77.103] - 2026-12-24

A new Journal entry. `content_version` is 2.77.103, since a shipped text is added.

### Added
- Journal: "Four guesses about Paul's wife" (`journal-four-guesses-about-pauls-wife.json`, dated 2026-12-25 09:00, cover `el-greco-peter-paul`). It sets out four Christian answers (a widower, a wife left behind, a loss, a broken betrothal) from Denny Burk, Wyatt Houtz (The PostBarthian), the Walking With Giants summary of Houtz, and Alwyn Lau on Medium; tests the steps against Galatians 1 and 2, 1 Corinthians 7 and 9:5 and the church writers; and closes on what the page "Was Paul married?" already holds. Every quotation and reference is flagged to be checked against print.

### Changed
- "Was Paul married?" (`was-paul-married.json`) gains a short section, "Later guesses", a line in "In short" and a footnote, answering the widower and the abandoned-wife claims from Paul's own text and linking to the new entry. The old text is added to `prior_hashes`.

## [2.77.102] - 2026-12-18

A new module. `content_version` stays at 2.77.101, since no shipped text changes.

### Added
- The Read More feature (from the standalone plugin, 1.1.0) is built in: `inc/read-more.php` and `inc/read-more/`. A long Journal entry folds behind a fade and a "Read Full Article" button; the whole text stays in the HTML for every visitor and crawler, and the entry shows in full without JavaScript, without CSS `:has()` and in print. Three tabs under Appearance, Read More (General, Appearance, Advanced), colour schemes Automatic, Light, Dark and Custom, and a live preview. On by default. The styles and scripts are `assets/css/paulus-read-more*.css` and `assets/js/paulus-read-more*.js`, the classes `paulus-read-more-*`, the variables `--paulus-read-more-*`, the option `paulus_read_more`, the filters `paulus_read_more_applies` and `paulus_read_more_content_priority`. The plugin's settings are copied once from `menj_rmf_settings`; the plugin is on the retire list. `tests/read-more-test.php` has 12 checks, and the fold was tried in Chromium: 600 px folded, the full entry on click, no script errors.

### Changed
- The fold applies to Journal entries only. The plugin's post-type list and its excluded categories are left out (the Journal has no categories), and are not carried over from the plugin's settings.

## [2.77.101] - 2026-12-17

A new Journal entry. `content_version` is 2.77.101, since a shipped text is added.

### Added
- Journal: "Is Simon Magus Paul?" (`journal-is-simon-magus-paul.json`), from the gap list. It sets out the Pseudo-Clementine Homilies and Recognitions (the letter of Peter to James, the debate with Simon in Homily 17, the enemy at the temple in Recognitions 1.70-71), Epiphanius on the Ascents of James and Irenaeus on the Ebionites, and the two readings of Simon (a cipher for Paul, or an anti-gnostic figure from Acts 8). It gives the entry's own judgement as a judgement, answers whether the Ebionites were right about Jesus (the Qurʾān on the virgin birth) and whether Islam drew on them (likeness is not descent), and flags every paraphrase and reference to be checked against print. Footnotes `fnj36-1` to `fnj36-13`; tags ebionites, jewish christians, paul and peter, law of moses; cover `met-papyrus-letter`; ESV notice for Galatians 1:11-12. Dated 18 December 2026, 09:00, so WordPress holds it as scheduled and publishes it that morning. One figure, `epiphanius-ohrid` (public domain, already registered), after the section on the enemy at the temple.

## [2.77.100] - 2026-12-17

A change to the redirects. `content_version` stays at 2.77.96, since no shipped text changes.

### Changed
- Every 301 goes through Rank Math's Redirections module and nowhere else. `paulus_redirect()` returns without redirecting when the module (or its table) is missing, when `PAULUS_NO_RM_REDIRECTS` is set, when the address has no fixed source, or when Rank Math could not store the rule; the theme no longer sends a 301 of its own. WordPress core's canonical redirects are the one exception and are left alone; because core would send `?author=N` on to `/author/<login>/`, that query answers 404 while Rank Math's Redirections is off. With the rule stored, the theme sends the one 301 of the request that wrote it, and Rank Math answers every later one. The `?j=N` fold on the home page is now answered through Rank Math's `pre_search` filter (`paulus_fold_query_trap_url()`) and no longer runs on `init`.
- `tests/redirects-test.php` checks that `paulus_redirect()` sends nothing and returns when Rank Math is off.

## [2.77.99] - 2026-12-17

A new module. `content_version` stays at 2.77.96, since no shipped text changes.

### Added
- The Abstract Box plugin (2.2.9) is built in: `inc/abstract-box.php` and `inc/abstract-box/`. The `[abstract]` shortcode and the `abstract-box/abstract` block keep their names, so posts written for the plugin need no change. Eight styles, colour presets, six font stacks, a corner radius, a live preview, optional schema.org JSON-LD, and a tabbed screen (Appearance, Schema, Advanced, Usage) under Settings, Abstract Box. The module is on by default; a switch on the Advanced tab turns it off, and the shortcode then prints its text without the box. The styles and scripts are `assets/css/paulus-abstract-box*.css` and `assets/js/paulus-abstract-box-*.js`, the classes `paulus-abstract-box*`, the colour variables `--paulus-ab-*`. The settings of the plugin are copied once from `abstract_box_options` to `paulus_abstract_box`; the plugin is on the retire list and is switched off once the module is whole. `tests/abstract-box-test.php` has 14 checks.

### Changed
- Review notes on the screen and the styles: the page heading is visually hidden instead of `display: none`; the undefined `--paulus-ab-ui-border-light` is the existing `-border-med`; the copy button has a visible focus outline; the editor list styles use the class WordPress makes for the block (`.wp-block-abstract-box-abstract`); the hover lift stops under `prefers-reduced-motion`; the live preview clears the Bulletin class; the tab links are plain navigation (`aria-current="page"`), not an incomplete tab pattern.
- Without Rank Math's Redirections, an author archive (`/author/<login>/`) answers 404 as `?author=N` does, so neither names a login. On the settings screen the subtle text colour is darkened to pass 4.5:1 contrast, and each switch carries its field label as its accessible name.
- A colour attribute that is not a valid hex colour is left out of the box's inline style, where the plugin wrote an empty variable.
- The Customizer panel of the plugin and its retired empty stylesheet are not carried over.

## [2.77.98] - 2026-12-17

Review notes on the Bible link lists. `content_version` stays at 2.77.96, since no shipped text changes.

### Fixed
- A ranged item in a list ("Romans 3:23; 5:8-10", "John 1:1, 3-5") is linked whole, not only up to the range.
- An item after "and" ("Acts 9; 22 and 26", ", and 26") is linked; "and" before a word ("3:23 and 5 others") still is not. A non-breaking space entity counts as a space in the checks.

### Changed
- Each link made for a later item in a list carries an `aria-label` with the full book, chapter and verse ("Romans 5:8"), so it is clear when links are read out of order. The visible text is unchanged. `tests/bible-links-test.php` gains four checks.

## [2.77.97] - 2026-12-17

A change to the Bible links. `content_version` stays at 2.77.96, since no shipped text changes.

### Changed
- `inc/bible-links.php` links every part of a list of references, not only the first: "Acts 9; 22; 26" gives three chapter links, "Romans 3:23, 25; 5:8" gives three verse links (a comma after a verse reads as another verse of that chapter, a semicolon as a new chapter or chapter:verse). A comma is followed only by "and" or a number, so "John 3:16, 5 men" is left alone, and "; 2 Timothy" is read as the book. The forms "First", "Second" and "Third" before the numbered books ("First Corinthians 2:9") are matched too. Quotations, headings and reference marks are still left unlinked. `tests/bible-links-test.php` gains five checks.

## [2.77.96] - 2026-12-13

Two new Journal entries. `content_version` is 2.77.96, since shipped texts are added.

### Added
- Journal: "Does Paul call Satan a god?" (`journal-does-paul-call-satan-a-god.json`). A reader's objection that the "god" of 2 Corinthians 4:4 is a small-g title like "the ruler of this world" in John 12:31. The entry sets the Greek (`theos` against `archōn`) side by side, reads 1 Corinthians 8:5-6, and sets Sūrah Yā Sīn 36:60 and Ibrāhīm 14:22 against Paul's usage.
- Journal: "Would Satan send Paul to preach Jesus?" (`journal-satan-paul-and-damascus.json`). A reader's argument that a Satanic Damascus light would not have told Saul to stop persecuting and to preach. The entry says who reports the words (Luke, three times, and not Paul in Galatians), sets 2 Corinthians 11:14-15, Deuteronomy 13:1-3, Galatians 1:8 and 1 John 4:1 as the test, and answers Ananias, the apostles (Galatians 2:9), 2 Peter 3:15 and "a chosen vessel", with short replies on the thorn and Galatians 3:13.

### Changed
- A footnote in "The verdict" (`c11-the-verdict.json`) no longer adds that neither verse says Paul's teaching came from Satan; it keeps the quotations and the label "the site's own judgment". "Was Paul a henotheist?" links to "Does Paul call Satan a god?" at 2 Corinthians 4:4. Earlier hashes are recorded in `prior_hashes`.

## [2.77.95] - 2026-12-11

A new module. `content_version` stays at 2.77.94, since no shipped text changes.

### Added
- Bible references link to The Bible Exposed. `inc/bible-links.php` links each reference in the running text and the footnotes ("1 Corinthians 2:9", "Romans 10:6-8", "Galatians 3") to that chapter and verse in the ESV on https://thebible.exposed, as `<base>/bible/<book>/<chapter>/#v<verse>`. A name alone ("Mark", "Job"), a chapter a book lacks and the Qurʾān are left alone, and nothing is linked inside a link, heading, quotation, reference mark, code or Arabic, Hebrew, Syriac or Greek text. The shipped text reaches 1,367 references. Two options on Theme Options, Contextual links: `bible_links` (on) and `bible_links_base`. Filter `paulus_bible_links_enabled`. Test: `tests/bible-links-test.php`.

## [2.77.94] - 2026-12-11

A changed chapter. `content_version` is 2.77.94, since a shipped text changes.

### Changed
- The White and Hendrix section of "Modern voices, from al-Kairanawī to Shabbir Akhtar" (`c10-from-ibn-hazm-to-al-faruqi-2.json`) is checked against the transcripts of both parts of the film. Confirmed in the film: White on Paul as the first writer (Part II, 07:42), Hendrix on the end time (Part I, 59:08) and on the threat to a Roman official (Part I, 93:37). Two quotations ("never expected to die before the kingdom would arrive" and "slightly odd from certain perspectives") are on the PBS page and not in the film's transcript, and the footnotes say so. The film's transcripts name no speakers, so the attributions follow the PBS pages. The old text is in `prior_hashes` (`#r77.94`).

## [2.77.93] - 2026-12-11

A changed chapter. `content_version` is 2.77.93, since a shipped text changes.

### Changed
- "Modern voices, from al-Kairanawī to Shabbir Akhtar" (`c10-from-ibn-hazm-to-al-faruqi-2.json`) gains a section on L. Michael White and Holland Lee Hendrix, from the PBS Frontline series "From Jesus to Christ" (1998): Paul as the earliest voice in the New Testament, the expected kingdom, the dying Messiah as "slightly odd", and the end-time message as a threat to a Roman official. The closing paragraphs now sit under "What the voices show" and read "the other Muslim scholars". The old text is in `prior_hashes` (`#r77.93`). The quotations come from the PBS pages and are still to be checked against the live pages; one is attributed to White by the layout of the page only.

## [2.77.92] - 2026-12-12

A new Journal entry. `content_version` is 2.77.92, since a shipped text is added.

### Added
- Journal: "What no eye has seen" (`journal-what-no-eye-has-seen.json`). The source of 1 Corinthians 2:9: the claim that Paul took it from the Gospel of Thomas (dating), Isaiah 64:4 and 65:17 as the source of the two halves, 1 Clement 34:8, Origen and Jerome on the Elijah apocryphon, and the Muslim report (Ṣaḥīḥ Muslim 2824a, with al-Sajdah 32:17 and al-Māʾidah 5:48) answered as no copy of Paul. Tags: `corinthians`, `old testament`, `paul and the tanakh`, `islamic tradition`. The Thomas wording and dating, the 1 Clement, Origen and Jerome references and the wording of the hadith are paraphrases and are still to be checked against print, with volume and page, before the entry is final.

## [2.77.91] - 2026-12-11

A new Journal entry. `content_version` is 2.77.91, since a shipped text is added.

### Added
- Journal: "The ransom hadith in Muslim" (`journal-the-ransom-hadith-in-muslim.json`). The report (Abū Mūsā al-Ashʿarī, with ʿUmar ibn ʿAbd al-ʿAzīz's request for an oath) claimed by Christian writers as Islamic substitution, read against Fāṭir 35:18, al-Najm 53:38 and Āl ʿImrān 3:91 (Saheeh International) and the commentators (al-Nawawī, Qāḍī ʿIyāḍ), with four differences from the doctrine of the cross. Tags: `islamic tradition`, `atonement`, `islam and christianity`, `muslim scholars`. The wording of the hadith and the commentators' reading are paraphrases and are still to be checked against the printed texts, with volume and page, before the entry is final.

## [2.77.90] - 2026-12-10

A new Journal entry. `content_version` is 2.77.90, since a shipped text is added.

### Added
- Journal: "Early sources that skip the cross" (`journal-early-sources-that-skip-the-cross.json`). The reconstructed sayings source Q (labelled as a hypothesis), Luke 11:4, the Letter of James (2:24), the *Didache* (9-10 and 4:6, paraphrased), and Āl ʿImrān 3:31 (Saheeh International). Stated as an argument from silence, with what it does and does not show. Tags: `gospels`, `paul and james`, `jewish christians`, `atonement`. All quotations, and the *Didache* paraphrases and date, are still to be checked against print.

## [2.77.89] - 2026-12-10

A new Journal entry. `content_version` is 2.77.89, since a shipped text is added.

### Added
- Journal: "Did Luke leave out the ransom?" (`journal-did-luke-leave-out-the-ransom.json`). Mark 10:45 against Luke 22:27, the speeches of Acts (5:31, 3:19, 10:43), and the three passages a Christian will cite (Luke 24:46-47, Acts 20:28 with its textual variants, Luke 22:19-20 with its short text), with Āl ʿImrān 3:135 (Saheeh International). The reason for Luke's omission is stated as an inference. Tags: `acts of the apostles`, `gospels`, `atonement`, `pauline doctrine`. All quotations, and the notes on the manuscripts, are still to be checked against print.

## [2.77.88] - 2026-12-10

A better print and PDF layout. `content_version` stays at 2.77.87, since no shipped text changes.

### Changed
- `assets/css/print.css`: page numbers ("2 / 3") at the foot of every page through an `@page` margin box; Garamond for the text and the display face for headings; title, breadcrumb and standfirst left-aligned, the standfirst in italic; h2 and h3 unhyphenated and kept with the paragraph after them; lists indented; the References heading no longer clipped at the left edge (the screen rule's negative margin is reset); references indented and aligned; the ESV notice small, italic and ruled off.
- `inc/structure.php` (`paulus_sc_page_hero()`): two print-only lines, `.paulus-print-masthead` (the site's name above the breadcrumb) and `.paulus-print-source` (the page's address under the byline, single pages only). `assets/css/theme.css` hides them on screen and shows them in the PDF sheet that `assets/js/print.js` builds.
- Checked by printing a sample article through Chromium to A4 and reading the pages. The sample used fallback fonts, so the final look depends on the theme's own.

## [2.77.87] - 2026-12-10

A new Journal entry. `content_version` is 2.77.87, since a shipped text is added.

### Added
- Journal: "The scapegoat was not sacrificed" (`journal-the-scapegoat-was-not-sacrificed.json`). Leviticus 16:8-22 (the live goat sent out, the lot for Azazel), the other goat's blood for the sanctuary (16:15-16), the flour offering of 5:11-13, Hebrews 9:22's "almost", Deuteronomy 24:16 and Ezekiel 18:20, Leviticus 18:21 and Jeremiah 7:31 against human sacrifice, Genesis 22:12, al-Ṣāffāt 37:107 and al-Najm 53:38 (Saheeh International), and Paul's Galatians 3:13 and 2 Corinthians 5:21. Tags: `atonement`, `law of moses`, `old testament`, `pauline doctrine`. All quotations, and the statement that Paul's letters do not name the scapegoat, are still to be checked against print.

## [2.77.86] - 2026-12-10

A new Journal entry. `content_version` is 2.77.86, since a shipped text is added.

### Added
- Journal: "Did ʿĪsā make all foods clean?" (`journal-did-isa-make-all-foods-clean.json`). Mark 7:19 as the evangelist's own comment, Matthew 15:17-20 without it, Matthew 5:17-18, Peter in Acts 10:14, the decree of Acts 15:29, Paul in Romans 14:14, the King James reading of the Greek participle, and Āl ʿImrān 3:50 (Saheeh International). Tags: `law of moses`, `paul and peter`, `gospels`, `isa ibn maryam`. All quotations, and the note on the Greek manuscripts, are still to be checked against print.

## [2.77.85] - 2026-12-10

A new Journal entry. `content_version` is 2.77.85, since a shipped text is added.

### Added
- Journal: "Idol meat: Paul against Jerusalem" (`journal-idol-meat-paul-against-jerusalem.json`). The Jerusalem decree (Acts 15:29, 21:25), Paul's answer to Corinth (1 Corinthians 8:8, 10:20, 10:25), Revelation 2:14 and 2:20, the *Didache* 6:3 and Justin, *Dialogue* 35 as later witnesses, and al-Baqarah 2:173 (Saheeh International). Tags: `jerusalem council`, `paul and james`, `corinthians`, `law of moses`. The *Didache* and Justin lines are paraphrases and, with the ESV and Saheeh International quotations, are still to be checked against print.

## [2.77.84] - 2026-12-10

PHP 8.4 check. `content_version` stays at 2.77.83, since no shipped text changes.

### Changed
- The minimum stays PHP 8.4 (`Requires PHP: 8.4` in `style.css` and `readme.txt`; README and SSOT agree). A search of every PHP file outside `assets/vendor` found no `PHP_VERSION` or `version_compare` guard, no `function_exists` shim for a function PHP 8.4 has, no implicit nullable parameter (deprecated in 8.4), and none of the calls removed or deprecated in 8.1 to 8.4. All PHP files lint clean and the tests pass on PHP 8.3, the only PHP in this environment; they have not been run on 8.4.
- `tests/mark-test.php`: `ReflectionMethod::setAccessible()` is dropped, since it has done nothing since PHP 8.1.

## [2.77.83] - 2026-12-08

Two new Journal entries. `content_version` is 2.77.83, since shipped texts are added.

### Added
- Journal: "Was Paul a henotheist?" (`journal-was-paul-a-henotheist.json`). Dr. Ali Ataie's claim (a recorded lecture, cited as such) set against 1 Corinthians 8:4-6, 2 Corinthians 4:4, Philippians 2:9, 1 Corinthians 15:28, Galatians 4:8 and Romans 3:30. The label "henotheist" is presented as his argument; the site's own claim is the narrower one, that Paul keeps God and the Lord apart, with the Qurʾān (112, 42:11) as the contrast. Tags: `pauline christology`, `paul and jesus`, `corinthians`, `trinity`.
- Journal: "Dying gods before the cross" (`journal-dying-gods-before-the-cross.json`). The lecture's list of dying and rising saviours (Osiris, Adonis, Inanna, Zalmoxis, Romulus, Mithras) with what Plutarch, Herodotus and Livy say of each, J. Z. Smith (1987) and T. N. D. Mettinger (2001) on the category, and al-Tawbah 9:30. The parallels are labelled as setting, not as proof of borrowing, and the 1875 "sixteen crucified saviours" list is named as unreliable. Tags: `hellenism`, `pauline doctrine`, `paul and jesus`, `resurrection`. The ESV and Saheeh International quotations, and the Smith and Mettinger references, are still to be checked against print.

## [2.77.82] - 2026-12-06

A new Journal entry. `content_version` is 2.77.82, since a shipped text is added.

### Added
- Journal: "Forgiveness without a sacrifice" (`journal-forgiveness-without-a-sacrifice.json`), dated 6 December 2026. The lost son (Luke 15:20-22), the tax collector (Luke 18:13-14) and the paralysed man (Luke 5:20) are forgiven with no sacrifice named; ʿĪsā quotes Hosea 6:6 (Matthew 9:13); Psalm 51:16-17 and Micah 6:8 say the same; al-Zumar 39:53 and al-Ḥajj 22:37 (Saheeh International) state the Islamic position. Three questions answered, including the objection that the forgiveness waited for the cross and the word *hilasthēti* in Luke 18:13. Tags: `atonement`, `original sin`, `isa ibn maryam`, `pauline doctrine`. ESV quotations are from memory of the text and are still to be checked against the printed page, as are the Saheeh International verses.

## [2.77.81] - 2026-12-01

A verse. `content_version` is 2.77.81, since a shipped text changes.

### Added
- "Seven doctrines: God and the cross" (`c05-seven-doctrines.json`) closes section 2, "Crucifixion and resurrection as the price of sin", with a lead-in sentence on al-Furqān 25:58 (Saheeh International, checked against the translation) and a four-line verse the owner supplied, on the Ever-Living who does not die and the cross. The old text is recorded in `prior_hashes` (`#r77.81`), so a site whose text is untouched takes the new one and a text edited by hand is left alone.

## [2.77.80] - 2026-12-01

The era marks in the Dale B. Martin text. `content_version` is 2.77.80, since a shipped text changes.

### Changed
- In `dale-b-martin-luke-versus-paul.json`, CE is dropped after "34 or 35", "the 50's" and "80 to 150", under the era-mark rule of 2026-11-30, at the owner's request. It stays in "before 70 CE", where "the first century before 70" would read as BCE. The old text is recorded in `prior_hashes` (`#r77.80`), so a site whose text is untouched takes the new one and a text edited by hand is left alone.
- The ESV quotations in the Journal entry "Did Paul call ʿĪsā God?" were checked word for word against the ESV text of 1 Timothy 5:21 and 6:13 to 16, 1 Corinthians 8:5 to 6, 9:5 and 15:28, Philippians 2:9 to 11, Hebrews 5:7 and 1 Peter 3:6. All match; nothing changed.

## [2.77.79] - 2026-12-01

A typo. `content_version` is 2.77.79, since a shipped text changes.

### Fixed
- The caption of the papyrus picture on "Was Paul married?" read "no right to take about a wife"; it now reads "take along a wife", as 1 Corinthians 9:5 does in the ESV. Clement of Alexandria's own wording further down, as quoted, is left as it was. The old text is recorded in `prior_hashes` (`#r77.79`), so a site whose text is untouched takes the new one and a text edited by hand is left alone.

## [2.77.78] - 2026-11-30

The era marks. `content_version` is 2.77.78, since shipped texts change.

### Changed
- CE is no longer written after years whose era is plain from the text, in twelve texts: "Who was Paul", "Seven doctrines", "Owning the New Testament", "The gospels and the new covenant", both parts of "The church that followed Paul" and of "The failed prophet", the timeline (`chronology`), "Paul's missionary journeys", the questions page and "Was Paul married". BCE dates, the span "c. 4 BCE to c. 33 CE", the BCE and CE table on the page about Saul, the Roman military diploma caption ("90 CE", a bare year) and the words of Dale B. Martin, a quoted author, are left as they were. In 665 gains a comma ("In 665, Pope Vitalian"). The old texts are recorded in `prior_hashes` (`#r77.78`), so a site whose texts are untouched takes the new ones and a text edited by hand is left alone.
- The timeline's structured data (`paulus_schema_*` in `inc/schema-deep.php`) took a year from a row only if the row said CE. It now takes it from every row except one marked BCE, since the timeline's introduction states its dates are Common Era.
- Owner rule of 2026-11-30 recorded in `.claude/CLAUDE.md` and `SSOT.md`: BCE and CE are used only where the context requires them.

## [2.77.77] - 2026-11-26

The book's structured data gains the properties it lacked. `content_version` stays at 2.77.75.

### Added
- `paulus_book_schema()` (`inc/seo.php`) adds, from fields the site already holds: `url` and `mainEntityOfPage`; `alternativeHeadline` (the Malay and English subtitles); `bookEdition` (Edition, as catalogued); `genre`; `about` (the catalogue subject headings, each a `Thing`); `copyrightYear` (from First published); `sameAs` (the WorldCat record, from the OCLC number); and `workExample`, the edition in hand as a `Book` with its `bookEdition`, `isbn`, `bookFormat`, `inLanguage`, `datePublished`, `publisher`, `numberOfPages` and `exampleOfWork` pointing back at the work. Nothing is invented: a field left empty leaves its property out. Not added, for want of facts the site holds: reviews and ratings, an illustrator, a copyright holder.

## [2.77.76] - 2026-11-24

Fixes from the review of the 2.77.73 redirects and Apache block. `content_version` stays at 2.77.75.

### Fixed
- The Apache block "Paulus: gone spam addresses" answered 410 before WordPress could check that the page exists. It now leaves out the dated-address rule when the permalink structure carries `%year%`, `%monthnum%` or `%day%`, and the gambling-word rule when a published post or page has one of the words in its slug. The block is rewritten when the permalink structure changes.
- A request whose query string was `0` counted as having none, so a redirect rule could be stored with the query in its destination. It is now compared as a string.
- `UPGRADING.md` said every redirect is listed in Rank Math; searches and author addresses are answered by Rank Math through its filter and are not listed as rules.
- The `paulus_cleanup_tick` row in `README.md` says the action fires before each attempt, whether or not the removal works.
- `tests/redirects-test.php` now exercises the Rank Math hand-over with stand-ins for its classes, and finds a 301 sent over several lines or with `wp_redirect`.

## [2.77.75] - 2026-11-24

A new Journal entry. `content_version` is 2.77.75, since a shipped text is added.

### Added
- Journal: "Did Paul call ʿĪsā God?" (`journal-did-paul-call-jesus-god.json`), scheduled for 7 March 2027. It sets 1 Timothy 5:21, 1 Timothy 6:13 to 16, 1 Corinthians 15:28 and 1 Corinthians 8:6 side by side, where Paul names God and Christ Jesus together and gives the title God to the Father. It states that 1 Timothy is a disputed Pastoral letter, that the "Lord" argument does not settle the matter by itself, and answers the verses a Christian will cite (Romans 9:5, Titus 2:13, Philippians 2:6, Hebrews 5:7, which is anonymous and not Paul's). Quotations are the ESV, with the notice. The tags are "pauline christology", "trinity", "pastoral epistles" and "letters of paul".

## [2.77.74] - 2026-11-24

The development files clean-up looks again every hour, and tells you when it cannot finish. `content_version` stays at 2.77.71.

### Changed
- The clean-up moved from `inc/watch.php` into its own file, `inc/dev-files.php`.
- It records the version only when nothing is left. A file that cannot be removed leaves the version unrecorded and the lease held, so the retry comes every five minutes and never on every request, and the error log gets one line a day with the number of files left, to be deleted by FTP.

### Added
- An hourly WP-Cron event, `paulus_dev_files_hourly`, runs the clean-up again when the theme folder holds a development entry (an upload can put `.git` back at any time). It does nothing on a clean folder, is not scheduled on a site that keeps its development files, and is cleared when the theme is switched.
- `tests/dev-files-test.php` checks the clean-up against a temporary theme folder.

### Removed
- The 15-minute follow-up of 2.77.72 (`paulus_cleanup_followup`); the hourly event replaces it.

## [2.77.73] - 2026-11-24

Every 301 goes through Rank Math, and the old gambling addresses are answered by Apache. `content_version` stays at 2.77.71.

### Changed
- All the theme's 301s (renamed articles, superseded texts, old images, author archives and `?author=N`, searches from the form) go through `paulus_redirect()` (`inc/redirects.php`). With Rank Math's Redirections module on, the fixed ones are written into Rank Math as rules on their first request, so they are listed and counted under Rank Math, Redirections, and Rank Math answers later requests before WordPress builds a page. The ones that depend on the query are answered through Rank Math's `rank_math/redirection/pre_search` filter. Without the module the theme sends them itself, as before. `PAULUS_NO_RM_REDIRECTS` in `wp-config.php` turns the hand-over off. The `?j=N` fold stays the theme's own, because it must run before WordPress queries the database.

### Added
- The old category address of an article, `/the-charges/justification-by-faith/`, now gets a 301 from the theme (and so a Rank Math rule) to the article. The logs of 19 to 23 November show crawlers and AI bots asking for these 43 addresses, which WordPress answered by guessing.
- The Apache block `Paulus: gone spam addresses` answers 410 Gone for the dated post addresses, `sample-page`, `hello-world` and the gambling slugs of the spam era before PHP starts. It is not a redirect and does not go through Rank Math. It follows the Security tab's 410 switch.

## [2.77.72] - 2026-11-24

Two fixes from the server logs of the 20 November upload. `content_version` stays at 2.77.71.

### Fixed
- The clean-up of development files runs once, on the first request after a version change, and an FTP upload of the working copy is still sending files then. On 20 November the clean-up ran 30 seconds into the upload and `.git`, `tests` and `tools` arrived afterwards. When the clean-up removes anything it now schedules a follow-up (`paulus_cleanup_followup`) a quarter of an hour later, which repeats every quarter of an hour for as long as it finds something to remove.
- The daily citation analytics purge (`paulus_cite_do_daily_purge()`) ran its `DELETE` on a table that is made only on `admin_init`, so a site no administrator had opened since the upload logged "Table doesn't exist". It now skips the purge while the table is absent.

## [2.77.71] - 2026-11-23

Further reading on bismikaallahuma.org for seven chapters and four glossary terms. `content_version` is 2.77.71.

### Added
- Seven chapters end with a "Further reading" panel (`aside.paulus-network`, the style of the Islamic dilemma page), placed before the notes, each linking articles on bismikaallahuma.org that argue the same point:
  - "Who was Paul of Tarsus in the Bible?": "Paul in Islam: The False Apostle From Tarsus" and "The Problem of Paul".
  - "The Jerusalem Council" and "The parting with Barnabas, and open conflict with Peter": "Paul, Jesus And Meat Sacrificed To Idols: Whose Ruling Stands?".
  - "Seven doctrines: God, the cross and faith": "Can God Die?" and "State of Flux: Contested Doctrines in Early Christianity".
  - "Suffering that atones, and the third heaven": "al Faruqi on Christian Ethics", "The Invalidity of the Crucifixion of Jesus as an Atonement of Sin" and "Original Sin Or Original Forgiveness?".
  - "How Paul came to own the New Testament": "How We Got the New Testament" and "The Influence of the Pauline Epistles Upon The Gospels of The New Testament".
  - "The Injīl and the letters": "The Authentic Gospel of Jesus".
- The glossary entries Atonement, Original sin, Trinity and Injīl each end with a link to an article on bismikaallahuma.org.
- The old texts are recorded in `prior_hashes` (`#r77.71`), so a site whose chapters are untouched takes the new ones and a chapter edited by hand is left alone.

## [2.77.70] - 2026-11-20

Tags no longer wait for an administrator. `content_version` stays at 2.77.65.

### Fixed
- `paulus_tags_sync()` ran only on `admin_init` and only for a user who can manage options, so a site whose owner had not opened the dashboard after the upload showed no tags. It now runs on `init` for any request, once per version of `content/tags.json`, throttled to every ten minutes while an item is still missing. Tags an editor changed are still kept.

## [2.77.69] - 2026-11-20

Pages never carry the end mark. `content_version` stays at 2.77.65.

### Fixed
- `Paulus_Mark::get_settings()` removes `page` from the content types, so the Sitemap, Contact, Privacy Policy, Terms of Use, DMCA, About the Author, the book page and every other page stay clean even when an earlier saved list (taken over from an older copy) includes pages. The End mark screen no longer offers Pages, and saving drops it. Checked on a running WordPress with a saved list that named pages: all 33 pages had no mark and the articles kept theirs.

## [2.77.68] - 2026-11-20

Fixes to 2.77.67, whose renames broke the site. Do not use 2.77.67. `content_version` stays at 2.77.65.

### Fixed
- `paulus_theme_files()` still named `consent-api` and `paulus-wiki-card`, files that had been renamed. The theme's completeness guard treated them as missing and showed the maintenance page on every request. They are `consent` and `wiki-card`. `tests/theme-files-test.php` now fails if any file in the list is missing.
- The bundled form libraries did not load: renaming their namespace left them in the autoloader's wrong letter bucket (`P` for `PaulusFormLibs`), so the first form request ended in a fatal error. `tests/forms-test.php` now loads them.
- The end mark's block name had become `end mark/end mark`, which WordPress refuses; it is `endmark/endmark` again, as stored in existing content. Its schema `@id` fragment no longer contains a space.
- Script handles damaged by the rename: the Wikipedia card start-up script depended on a handle that did not exist (so it never printed), the consent API's data was attached to the wrong handle, and the hreflang screen's handle was the bare word `admin`.
- The end mark image carries alt text, "End of the article: a portrait of Paul of Tarsus" (translatable; the filter `paulus_mark_alt` changes it), and its wrapper is no longer hidden from assistive technology.
- The end mark also ends at a reading or sources list (`<h2>` ids containing `further-reading`, `sources` or `bibliography`), so an article whose last section is a bibliography takes the mark in the last paragraph of its text.

### Checked
- On a running WordPress (SQLite, this theme and Twenty Twenty-Five, the installer run, the pages served): the installer completed; all 80 articles and Journal entries returned 200 with exactly one end mark, in the last paragraph of the text, as the paragraph's last child, before the "Back to top" line, the questions, the notes and any reading list, and none on the home page, lists, tag pages, glossary, answers, contact page or feeds; the Citations, End mark, Hreflang and Forms screens, the post editor, the Journal list, Plugins and Site Health loaded with no PHP notice; a form rendered with its `paulus-form-*` markup, validated in the browser, and reached the mail step; the consent API and the Wikipedia card library loaded with no console error.

## [2.77.67] - 2026-11-20

The built-in modules lose every trace of the plugins they replace, by the owner's request. `content_version` stays at 2.77.65, since no shipped text changes.

### Changed
- Renamed throughout, in code, markup, scripts, styles, handles, file names, text domain and comments: citations (`inc/cite*`, `paulus_cite_*`, `paulus-cite-*`), the end mark (`inc/mark*`, `paulus_mark_*`, `Paulus_Mark*`, `assets/images/paulus-mark.webp`), hreflang (`inc/hreflang*`, `paulus_hreflang_*`), forms (`inc/forms*`, `paulus_form_*`, `Paulus_Form_*`, `PAULUS_FORM_*`, REST namespace `paulus-form/v1`, CSS `paulus-form-*`, the script object `paulusForm` and its events), the consent API's internals (`inc/consent*`, `Paulus_Consent*`, `PAULUS_CONSENT_*`) and Wikipedia cards (`inc/wiki-card*`, `paulus_wiki_card_*`, the library's global `paulusWikiCard` and its CSS classes, REST namespace `paulus-wiki-card/v1`). The bundled form libraries' namespace is `PaulusFormLibs`. The admin menus read Citations, End mark, Hreflang, Forms and Wikipedia cards, and the screens no longer name the plugins.
- Removed: the forms module's news feed, support box, update notice, plugin action links and links to the plugin's site; the hreflang version comment in the page head; the consent API's special case for its own plugin file; the plugins' own author, version and `@package` lines in comments.
- Kept: the list of plugins that are switched off, and the check at the head of each module for what only the plugin defines (`CITEPRESS_VERSION`, `Endmark_Plugin`, `HREFMASTER_VERSION`, `WPCF7_VERSION`, `WP_Consent_API`, `WIKIPEDIA_PREVIEW_PLUGIN_VERSION`, `AutoJustifyContent`); stored data and what existing content holds (`wpcf7_contact_form` and the `wpcf7` option, the shortcodes `[cite]`, `[endmark]`, `[contact-form-7]`, the blocks, hreflang post meta, `paulus_endmark*`, `paulus_citepress*`, the Wikipedia detection meta and options); the options a module reads once from an earlier copy; the consent API's function names, filters and script handle `wp-consent-api`, which other plugins call; and `WPCF7_VERSION`, defined so that a leftover copy of the old plugin's uninstall keeps the forms. The licence files (`inc/forms/license.txt`, `inc/consent/license.txt`, `inc/wiki-card/license.txt`) and `LICENSES.md` stay, because the licences require them.
- Tests renamed: `tests/cite-test.php`, `mark-test.php`, `hreflang-test.php`, `forms-test.php`, `consent-test.php`, `wiki-card-test.php`.
- Documents: the README describes the modules by what they do; `SSOT.md` records the rule.
- Not done: the Wikipedia card library's `data-wikipedia-preview` attribute (stored in the links of existing posts) keeps its name, and the form module's legacy `_old_cf7_unit_id` meta key and `cf7_unit_id` column keep theirs.

## [2.77.66] - 2026-11-20

The end mark sat in the wrong places. `content_version` stays at 2.77.65, since no shipped text changes.

### Fixed
- The theme puts a "Back to top" line before every section, before the questions and before the notes, after Endmark had chosen nothing yet; Endmark then took that line for the last paragraph and printed the cameo beside it. It now skips the theme's own furniture (`paulus-faq-back`, the contents label, share and credit lines).
- The article's text ends where its questions section (`<h2 id="questions">`) or its notes begin, whichever comes first, so the mark is never inside the questions.
- An article that ends in a quotation takes the mark in the quotation's last paragraph, not before it.
- One mark for one item in one request, however often its text is filtered.
- `tests/endmark-test.php` checks the placement on a themed article and on one that ends in a quotation.

## [2.77.65] - 2026-11-19

Fixes from the CodeAnt review of the last twelve pull requests. `content_version` is 2.77.65, since the Privacy Policy's search description changes.

### Fixed
- Tags (`inc/tags.php`): the tag file's hash is recorded only when every item in it exists, so a first admin page that comes before the installer no longer leaves the articles untagged; the run repeats at most every ten minutes and straight after the installer. The sync needs `manage_options`, looks again just before it writes so a tag an editor adds in between is kept, and a seventh tag is dropped by the order the tags were given, with older ones first. The tag row shows under the title even when the book author is blank, and Rank Math's article node carries the tags as `keywords`. The glossary link in the row keeps a readable hover colour.
- Plugins switched off: `paulus_retired_plugins()` now calls each module's `ready` function and needs a true answer, and the modules answer false when a file of theirs is missing (Auto Justify Content, CitePress, Endmark, HrefMaster, Contact Form 7, WP Consent API, Wikipedia Preview), so a half-uploaded theme leaves the working plugin on. The notice reads "Where to find it now: ...".
- Endmark: the one-time `paulus_endmark_adopt_image()` is removed. The mark has been forced to the cameo since 2.77.57, so the step was redundant, and it changed post types an owner had chosen. A saved post-type list is respected. The admin preview keeps the mark the server drew instead of being emptied by the script.
- WP Consent API: a service's category ignores administrator cookies; the script reads the consented-services cookie PHP stores URL-encoded (`assets/js/wp-consent-api.js` and `.min.js`); Site Health counts network-activated plugins on a multisite.
- `.paulus-annot` shows no curly quote over the passage and no theme blockquote background.
- Documents: the zip command in the README writes `paulus-<version>.zip` and the README says not to upload GitHub's Download ZIP (its folder is not `paulus/`); `readme.txt` no longer says the theme sends no data to other servers; the UPGRADING notes on edited policies and on the consent cookies are exact; `LICENSES.md` counts seven plugins; `tests/tags-test.php` runs without mbstring.
- Privacy Policy search description: "visitor statistics, server records and Wikipedia previews", no longer "and nothing else". The old text is in `prior_meta`.

- CitePress: Clear All on the format list leaves the first format checked (an empty list reset the setting to every format); the block's format list shows only enabled formats; the bibliography alias `[citepress_cite_bibliography]` sets bibliography mode; analytics honour Do Not Track, use the theme's consent API (`wp_has_consent( 'statistics' )`) when a consent plugin feeds it, and record nothing when consent is required and no consent cookie says yes; the settings tab returns to the tab you were on after saving; the AIP preview shows the year for any date format; the control shown after switching the format display mode marks the format the preview shows; a failed clipboard copy is not reported as a success; the analytics totals use one cache group and the settings tab reads them from the cache; the table rename (or copy, when both tables exist) must succeed before the import is recorded; radio and checkbox cards show keyboard focus; the block inspector spacing applies to CitePress panels only. The privacy text says plainly what is kept for a minute and that no address is stored with the analytics.
- HrefMaster: unchecking every post type is saved as none; a code such as `en-US` is read in full; the language list loads WordPress's translation file before asking for it; the scripts load on the HrefMaster screen; WooCommerce is found when network-activated; term fields save under the taxonomy's own capability; deleting all tags covers drafts and pending posts.
- Endmark: a site with no settings of its own uses the network's; the schema is decided from the item itself, because the head is printed before the content; the admin header wraps on a phone.
- Auto Justify Content: the option's label says it governs the module only, not the theme's own rules for FAQ answers, quotations, teasers, biographies and print.

### Notes
- Not fixed, by the nature of a theme: the consent functions exist from `after_setup_theme`, so a plugin that calls `wp_has_consent()` on `plugins_loaded` finds them missing. Two writes can still cross in the instant between a read and a write of the same option or term list; the code now reads again just before writing.

## [2.77.64] - 2026-11-19

A new Journal entry and a style for annotated quotations. `content_version` is 2.77.64, since a shipped text is added.

### Added
- Journal: "Who was lying at Antioch?" (`journal-who-was-lying-at-antioch.json`), dated 19 November 2026. Jerome read the quarrel between Paul and Peter in Galatians 2 as staged; Augustine, in *On Lying* 43 (trans. H. Browne) and Letter 82 (trans. J. G. Cunningham), said that made Paul a liar and a perjurer, and so gave up Peter's conduct to save Paul's word. A note from the *Faithlife Study Bible* (a short quotation, cited) records that Paul's accusers likely said he altered the gospel for the Gentiles. Tags: `paul and peter`, `antioch`, `galatians`, `paul character`.
- `.paulus-annot` (`assets/css/theme.css`): a quotation set as a card with the lines a reader would underline marked in a wavy accent underline, in the colours of the six schemes. It stands in for screenshots of the Bible app and study Bible the owner supplied; those carry the publishers' text and menus, so only Augustine's public-domain translation is set in full, and the study note is quoted briefly.

## [2.77.63] - 2026-11-19

The Privacy Policy covers the Wikipedia previews. `content_version` is 2.77.63, since a shipped text changes.

### Changed
- The Privacy Policy gains "Previews from Wikipedia": a card is loaded from Wikipedia when a reader clicks or hovers over a link to Wikipedia, so Wikimedia receives the reader's IP address and browser details at that moment, and nothing is sent before. It links to Wikimedia's privacy policy. The "last revised" date is 19 November 2026. The old text is recorded in `prior_hashes` (`legal-privacy-policy.json#r77.63`).

## [2.77.62] - 2026-11-19

A new Journal entry, by the owner's request. `content_version` is 2.77.62, since a shipped text is added.

### Added
- Journal: "The three wishes" (`journal-the-three-wishes.json`), a joke the owner supplied, dated 19 November 2026. Its wording is the owner's, except that the opening dash is rewritten as a colon for the house style. A short note, "Why the joke works", links it to the entry on the return that never came and to the measure of the case. Tags: `second coming`, `islam and paul`, `case against paul`, `paul and jesus`.
- Links in: the Journal entry on the return that never came and the article "The failed prophet" each carry a link to it on the words "some explaining to do", inside a sentence of the running text (no "see also" line, and the joke is not named). Their earlier texts are recorded in `prior_hashes` (`#r77.62`), so an untouched page takes the link.

## [2.77.61] - 2026-11-19

Wikipedia Preview is built into the theme, and the theme switches the plugin off. `content_version` stays at 2.77.60, since no shipped text changes.

### Added
- Wikipedia previews (`inc/wikipedia-preview.php`, `inc/wikipedia-preview/`): Wikipedia Preview 1.17.1 by the Wikimedia Foundation (MIT) as a native module. A card with the start of the article opens when a reader clicks or hovers over a link to Wikipedia. The script and styles are `assets/js/wikipedia-preview*.js` and `assets/css/wikipedia-preview*.css`; the plugin's own source-map link is removed.
- Left out: the plugin's review banner, welcome page and activation redirect. Kept: the per-post switch (`wikipediapreview_detectlinks`), the post-type filter and the editor's REST routes.
- `inc/plugin-retire.php` lists the plugin; `tests/wikipedia-preview-test.php`.

### Notes
- The cards fetch text and images from Wikipedia in the reader's browser, so the reader's address reaches Wikimedia. The Privacy Policy page does not mention this yet.

## [2.77.60] - 2026-11-19

The tags are revised, and each is explained in the glossary, by the owner's request. `content_version` is 2.77.60, since the glossary text changes.

### Changed
- 78 tags instead of 149, each used by at least two items, so every tag page is a real list. The catch-all `apostle paul` (on 57 items) is gone, as are single-use Bible references and one-off names; they are folded into `romans`, `galatians`, `corinthians`, `paul and women`, `muslim scholars`, `false prophet` and similar tags.
- The glossary gains 48 entries, one for every tag that had no term (from `acts of the apostles` and `atonement` to `thorn in the flesh` and `yā sīn`), each with a link to the article that treats it. It now has 84 terms. The Glossary page's old text is recorded in `prior_hashes` as `glossary.json#r77.60`.
- `tests/tags-test.php` now fails when a tag has no glossary entry, or is used by fewer than two items.

## [2.77.59] - 2026-11-19

Tags for every article and Journal entry, by the owner's request: at most six, all lowercase, tied to the glossary and linked both ways. `content_version` stays at 2.77.49, since no shipped text changes; the tags have their own file and sync.

### Added
- `content/tags.json` and `inc/tags.php`: 149 tags over the 56 articles and 22 Journal entries, each item with one to six. Each is a phrase a reader searches for (`damascus road`, `roman citizenship`, `justification by faith`, `islam and paul`). Tags a person set are kept; the theme assigns only to an item that still holds what it gave last.
- New tags are lowercased and capped at six in code, whoever adds them. Journal entries can take tags.
- The glossary: 34 tags are tied to a term. A tag archive shows the term's definition with a link to the glossary, every glossary term has an anchor and links to the archives of its tags, and a tied tag in the byline carries a small `g` linking to its term.
- A tag page (`templates/tag.html`) listing articles and Journal entries, with a title `<Tag> | Apostle of Doom` and a description from the tag, the glossary or a plain sentence. An archive with fewer than two items is `noindex, follow`.
- `article:tag` in the head, `keywords` in the Article schema, and a `DefinedTerm` on a tied tag's page.
- `tests/tags-test.php`.

### Fixed
- `assets/files.json` now lists `assets/images/endmark.webp`. The image clean-up removes any image in `assets/images` that the list does not name, so without this line it would have deleted the end mark on a live site.

## [2.77.58] - 2026-11-19

The minimum PHP version is 8.4, by the owner's request. `content_version` stays at 2.77.49, since no shipped text changes.

### Changed
- `Requires PHP: 8.4` in `style.css` and `readme.txt`; README and SSOT agree. WordPress refuses to activate the theme on an older PHP.

## [2.77.57] - 2026-11-19

Endmark controls where and when the mark shows, not what it shows, by the owner's request. `content_version` stays at 2.77.49, since no shipped text changes.

### Changed
- The Appearance tab is gone, with the symbol, image, size and SVG fields. `Endmark_Plugin::get_settings()` always returns the cameo (`assets/images/endmark.webp`, 28 px), so a symbol or image saved earlier is ignored.
- The Placement, Exclusions and Advanced tabs stay: content types, insertion point, manual placement, word count, categories, tags, posts, mobile and AMP, spacing and schema. The live preview sits at the top of Placement.

## [2.77.56] - 2026-11-19

The cameo of Paul is the Endmark image on every site, by the owner's request. `content_version` stays at 2.77.49, since no shipped text changes.

### Changed
- `paulus_endmark_adopt_image()` now sets the cameo once on every site, whatever symbol or image it had before (flag `paulus_endmark_cameo`). Placement, exclusions and colours are kept; posts and Journal entries are added to the types. Later changes on the Endmark screen stick.
- An image type with no image (the picture removed) shows the cameo instead of a bare symbol.

## [2.77.55] - 2026-11-19

An end mark image closes every article and Journal entry. `content_version` stays at 2.77.49, since no shipped text changes.

### Added
- `assets/images/endmark.webp`: Paul's portrait as a cameo, cut from the theme's own artwork, cleared of its cross background and reduced to a hard two-tone print (dark ink and parchment, fine detail dropped so that he is suggested rather than shown) on a gold disc with an oxblood ring, so that it differs from the coloured favicon. It is the Endmark default: image type, 28 px, for posts (the articles) and Journal entries.
- `paulus_endmark_adopt_image()` (`inc/endmark.php`) gives a site that still has the plugin's plain default symbol (`∎`) the new image, once. A symbol, image or post type list the owner chose is left alone, and later changes on the Endmark screen stick.
- Endmark 4.4.0 was uploaded again and is the version already built in; nothing else changed.

## [2.77.54] - 2026-11-19

WP Consent API is built into the theme, and the theme switches off three more plugins it already contains. `content_version` stays at 2.77.49, since no shipped text changes.

### Added
- Consent API (`inc/consent-api.php`, `inc/consent-api/`): WP Consent API 2.1.0 by the WordPress Contributors (GPL v2 or later) as a native module: `wp_has_consent()`, `wp_set_consent()`, the `wp_consent_api` script, plugin registration and the Site Health test. Its script and stylesheet are `assets/js/wp-consent-api*.js` and `assets/css/wp-consent-api*.css`. It has no settings, so nothing is copied.
- `inc/plugin-retire.php` lists WP Consent API, WPS Hide Login, Unlist Posts & Pages and Pretty Search Permalinks. The three older modules define a ready marker before they stand aside. They keep their option names, so nothing is lost. The plugin file names for Unlist and Pretty Search Permalinks are best guesses (two each); a plugin under another folder name needs a line added with the `paulus_retired_plugins` filter.
- `tests/consent-api-test.php`.

## [2.77.53] - 2026-11-19

Contact Form 7 is built into the theme, and the theme switches the plugin off. `content_version` stays at 2.77.49, since no shipped text changes.

### Added
- Contact forms (`inc/cf7.php`, `inc/cf7/`): Contact Form 7 6.2.5 by Rock Lobster Inc. (GPL v2 or later) as a native module, with the form editor, shortcode, form tags, mail, validation, REST route, block and spam modules. The plugin keeps its own folder layout (`includes/js`, `includes/css`, `admin/includes`, `modules`) so that its asset manifests keep working.
- `wpcf7_plugin_url()` points into the theme. The plugin's `plugins_loaded` and activation hooks are replaced by a direct `wpcf7()` call and a one-time `wpcf7_install()` on `admin_init`.
- The forms keep their names (`wpcf7_contact_form`, option `wpcf7`). The theme defines `WPCF7_VERSION`, so the plugin's uninstall keeps them.
- `inc/plugin-retire.php` lists Contact Form 7. `tests/cf7-test.php`.

### Notes
- The built-in copy no longer receives the plugin's own security updates. Replace `inc/cf7/` when the plugin issues a fix.

## [2.77.52] - 2026-11-19

Endmark and HrefMaster are built into the theme, and the theme switches both plugins off. `content_version` stays at 2.77.49, since no shipped text changes.

### Added
- End-of-article symbol (`inc/endmark.php`, `inc/endmark/`): Endmark 4.4.0 by MENJ as a native module, with its placement rules, exclusions, per-post switch, shortcode, block and optional schema. Its stylesheets and script are `assets/css/endmark-*.css` and `assets/js/endmark-admin.js`. The admin screen no longer loads DM Sans from Google. The plugin's options become `paulus_endmark*` and the per-post meta becomes `_paulus_endmark_disable`, once, so deleting the plugin later removes nothing the theme uses.
- Hreflang tags (`inc/hrefmaster.php`, `inc/hrefmaster/`): HrefMaster 3.0.1 as a native module, with the meta boxes, head tags, per-page HTML lang, bulk editor, code generator, validation tools and the tabbed screen with four colour schemes. The taxonomy fields are added on `init`. The plugin's five options become `paulus_hreflang_*`; the tags keep their meta names.
- `inc/plugin-retire.php` lists both beside Auto Justify Content and CitePress.
- `tests/endmark-test.php` and `tests/hrefmaster-test.php`.
- Not built in: Contact Form 7. It is a third-party plugin of about 38,000 lines with its own REST routes, file uploads and integrations, and a theme that embeds it stops receiving its security fixes. A smaller native contact form would replace it.
- Upload the whole theme folder, after a database backup.

## [2.77.51] - 2026-11-19

CitePress is built into the theme, and the theme switches the plugin off. `content_version` stays at 2.77.49, since no shipped text changes.

### Added
- Citations (`inc/citepress.php`, `inc/citepress/`): CitePress 3.0.1 by MENJ as a native module. The citation box (20 formats, six export types), the `[cite]` and `[cite_bibliography]` shortcodes, the Citation Box block, the Google Scholar tags, the optional analytics with its privacy exporter, eraser and daily purge, and the tabbed CitePress settings and Analytics screens are the plugin's own code. The stylesheets and scripts are `assets/css/citepress-*.css` and `assets/js/citepress-*.js`; the text domain is the theme's.
- The module takes over the plugin's data once, under the theme's own names: the option `citepress_setting` becomes `paulus_citepress`, the schema version `citepress_db_version` becomes `paulus_citepress_db`, and the analytics table is renamed `{prefix}paulus_citepress_analytics`, so the history stays and deleting the plugin later removes nothing the theme uses.
- Paulus prints its own Open Graph tags and JSON-LD graph, so CitePress prints only the Google Scholar tags; its two switches for the others say so and change nothing.
- `inc/plugin-retire.php` lists CitePress beside Auto Justify Content: an active plugin is switched off silently on the next admin page and again if it is activated by hand.
- `tests/citepress-test.php`: the module loads every file, stands aside while the plugin is active, registers the shortcodes, keeps the Scholar tags past the SEO guard, and copies the settings.
- Upload the whole theme folder, after a database backup (the analytics table is renamed).

## [2.77.50] - 2026-11-19

Auto Justify Content is built into the theme, and the theme switches the plugin off. `content_version` stays at 2.77.49, since no shipped text changes.

### Added
- Justified text (`inc/justify.php`, `assets/css/justify.css`): a native form of the Auto Justify Content plugin by MENJ. Its six settings are in Theme Options, Justify (a new tab), and the plugin's own options (`ajc_*`) are copied into them once, so the site keeps its choices. The scope "blog posts only" covers articles and Journal entries. The rules are a stylesheet switched on by body classes; only excluded selectors are written inline. The stylesheet keeps low specificity and drops the plugin's `!important`, so the theme's own left-aligned lists stay left-aligned. Elementor selectors are not carried over.
- Plugin retirement (`inc/plugin-retire.php`): a list of plugins the theme has taken over, today only Auto Justify Content. An active plugin in the list is deactivated on the next admin page for a user who can activate plugins, silently so its own deactivation code does not run, and only once the native module is loaded. A plugin activated by hand is switched off again at once. An admin notice says where the settings now are. Nothing is deleted. A network-active plugin is left, with a notice. The filter `paulus_retired_plugins` extends the list.
- `tests/justify-test.php`.
- The plugin and its settings: `LICENSES.md` credits MENJ and the GPL v2 or later licence.
- Upload the whole theme folder. On the first visit the plugin's options are copied; on the first admin page the plugin is switched off. If it is the plugin you want to keep, remove its name from the list with the filter.

## [2.77.49] - 2026-11-18

The references in two scheduled Journal entries were checked against their sources. `content_version` rises to 2.77.49 because one shipped text changes.

### Changed
- *Was Paul a Roman citizen?*: the Cicero line is now quoted from Yonge's translation of *Against Verres* 2.5.170 ("It is a crime to bind a Roman citizen; to scourge him is a wickedness; to put him to death is almost parricide"), and "outrage" becomes "wickedness". The unsourced sentence that rods were "the punishment of non-citizens in the provinces" is replaced by "Roman law protected citizens from this treatment", which the Cicero line supports.
- *Paul sent Onesimus back* is unchanged. Its three Qurʾān references hold: 90:13 is "the freeing of a slave", 4:92 prescribes freeing a believing slave as expiation for killing by mistake, and 24:33 provides a contract toward emancipation.
- Upload the whole theme folder. Nothing else changes.

## [2.77.48] - 2026-11-18

The last King James word in a page title is gone: "the whited wall" is now "the whitewashed wall", as the ESV has it in Acts 23:3. `content_version` rises to 2.77.48 because the shipped title and text change.

### Changed
- *Perjury, curses and the whitewashed wall* (`the-character-of-paul`): the title, the section heading "The whitewashed wall" and the excerpt use the ESV word. The search title is now "Paul's whitewashed wall curse" (29 characters, inside the limit of 32); the slug and address are unchanged.
- The old title, search title and excerpt are recorded in `prior_meta`, so the page takes the new wording on the sync while an edited one keeps its edits.
- The contextual-link phrase "whited wall" stays, since readers still search for it, and "whitewashed wall" is added beside it in `inc/data/network-links.json`.
- Upload the whole theme folder. Nothing else changes.

## [2.77.47] - 2026-11-18

A new Journal entry, scheduled for 28 February 2027: *Was Paul a Roman citizen?* It fills the last slot of the November to February calendar. `content_version` rises to 2.77.47 because the shipped content gains an entry.

### Added
- *Was Paul a Roman citizen?* sets Acts 16:37, 22:25–28 and 25:11 against Paul's letters, which never mention citizenship, a Roman name or an appeal to Rome, and against his record of three beatings with rods in 2 Corinthians 11:25. It adds the Philippians credential list, which omits citizenship in a letter to a Roman colony, and the use Luke has for the claim. About 910 words, ending on a verdict. It carries the Crossway notice, links to four pages, and has a `seo_title` of 25 characters.
- Upload the whole theme folder. The entry is created once, as a scheduled post.

## [2.77.46] - 2026-11-18

A new Journal entry, scheduled for 21 February 2027: *Paul sent Onesimus back: Philemon and slavery*. `content_version` rises to 2.77.46 because the shipped content gains an entry.

### Added
- *Paul sent Onesimus back* reads Philemon, Galatians 3:28 and 1 Corinthians 7:20–21 against the instructions to slaves in Colossians, Ephesians, Titus and 1 Timothy. Paul returned a slave to his owner, used the debt Philemon owed him and still never asked for freedom, and his own advice to slaves is to stay as they are. About 1,070 words, ending on a verdict. It carries the Crossway notice, links to two pages, and has a `seo_title` of 26 characters.
- Upload the whole theme folder. The entry is created once, as a scheduled post.

## [2.77.45] - 2026-11-17

A new Journal entry, scheduled for 14 February 2027: *We who are alive: Paul and the return that never came*. `content_version` rises to 2.77.45 because the shipped content gains an entry.

### Added
- *We who are alive* sets Paul's promise in 1 Thessalonians 4:15–17, "by a word from the Lord", that he would be alive at the return, beside 1 Corinthians 15:51–52, Romans 13:11–12 and 1 Corinthians 7:29. It adds his later turn to expecting death in Philippians 1:23 with no correction of the earlier promise, ʿĪsā's admission in Mark 13:32 that not even the Son knows the hour, and the delay as it shows in 2 Peter 3:3–4. About 1,100 words, ending on a verdict. It carries the Crossway notice, links to three pages, and has a `seo_title` of 31 characters.
- Upload the whole theme folder. The entry is created once, as a scheduled post.

## [2.77.44] - 2026-11-17

A new Journal entry, scheduled for 7 February 2027: *Peter against Paul at Antioch: who won?* `content_version` rises to 2.77.44 because the shipped content gains an entry.

### Added
- *Peter against Paul at Antioch* reads Galatians 2:9–14 and Acts 15:39–40. Every party Paul names at Antioch (Peter, Barnabas, the Jewish believers and the men from James) took the other side, Paul reports his own speech and no reply, and Acts leaves the episode out. It carries the Crossway notice, links to four pages, and has a `seo_title` of 29 characters.
- Three recent entries grow to about 1,000 words each with new sourced sections: *Damascus road* ("What happened next", "Escape from Damascus", where Acts and 2 Corinthians name different enemies), *Born of a woman* ("What the Gospels add later": Mark has no birth story, and Matthew and Luke give different fathers for Joseph) and *The thorn* ("A habit of revelations"). *Peter against Paul at Antioch* includes "The decree Paul never mentions": Acts has Paul carry the Jerusalem decree on idol meat, and he tells Corinth to eat whatever is sold in the meat market.
- Upload the whole theme folder. The entry is created once, as a scheduled post.

## [2.77.43] - 2026-11-17

A new Journal entry, scheduled for 31 January 2027: *Three tellings of the Damascus road*. Two canon-history entries gain a short section on what they mean for Paul. `content_version` rises to 2.77.43 because the shipped content changes.

### Added
- *Three tellings of the Damascus road* sets Acts 9, 22 and 26 against each other and against Galatians 1. The companions stand in one telling and fall in another, hear the voice in one and do not in the next, and Ananias drops out of the third. Paul's own letter leaves out the light, the voice, the companions and Ananias. It carries the Crossway notice, links to three pages, and has a `seo_title` of 29 characters.
- *Did Marcion make the first New Testament?* and *Thirteen letters or fourteen?* each gain "What it means for Paul": the church kept Marcion's author and enlarged him, and six of the thirteen letters in the canon are not Paul's own on this site's reading. The 382 entry is unchanged, since the claim it examines is false.
- Upload the whole theme folder. The new entry is created once, as a scheduled post.

## [2.77.42] - 2026-11-17

The Journal stops giving Paul the benefit of the doubt. Twelve entries had hedged, conceded points or praised him where the evidence they set out points the other way. Every verdict is now rewritten to say plainly what his own letters show. `content_version` rises to 2.77.42 because the shipped texts change.

### Changed
- All eleven verdicts, and the new *Born of a woman* and *Paul's thorn in the flesh*, are rewritten in plain accusatory prose, each resting on a quotation from his own letters or from Acts: no credential and no teacher (*Did Paul ever meet Jesus?*, *Gamaliel*), a new face for every audience in his own words, "all things to all people" (*Pharisee or Sadducee*), contradictory orders to Galatia and Rome (*holy days*), a revelation nobody can examine (*the thorn*), a prisoner by his own choice of court (*prison*), a forecast that left no trace (*Spain*), and a man who collected the divine honours Luke has him refuse (*Lystra*, from Galatians 4:14).
- The hedges are gone: "it may be true", "I hold the question open", "I cannot tell which", "the honesty is plain", "nothing here is a criticism of that man" and "I do not claim that Paul denied it".
- *The women Paul greeted* ends on Paul's own rule in 1 Corinthians 14:34–35 instead of blaming a forger.
- A style pass removed the "not X, but Y" constructions, the anaphoric runs and the padded triads from the same entries, and one line of hedging in the Gamaliel entry.
- Upload the whole theme folder. Entries the owner has not edited take the new text on the sync; an edited entry keeps its edits.

## [2.77.41] - 2026-11-16

Stage 8, last part: the remaining articles that quoted the King James Version now quote the ESV. 59 pages and 8 Journal entries now carry the Crossway notice (earlier entries in this changelog counted these differently and overstated the total by a few). `content_version` rises to 2.77.41 because the shipped texts change.

### Changed
- *The Greek body and the Jewish bed*, *Twisting the Scriptures*, *The prayer ʿĪsā taught*, *Original sin* and *ʿĪsā in his own words* quote the ESV. Scripture blocks were rebuilt verse by verse from the ESV API; quotations in the running text, headings, captions and footnotes were replaced by hand and checked word for word against the same text.
- KJV wording in the arguments follows the ESV: "workers of iniquity" is "workers of lawlessness", "I have begotten you through the gospel" is "I became your father in Christ Jesus through the gospel", "Good Master" is "Good Teacher", "Godhead" is "deity", and "we establish the law" is "we uphold the law". In *ʿĪsā in his own words* the Matthew 19:17 paragraph now says the King James text kept Mark's question and that the ESV follows the oldest manuscripts.
- Two more pages that still carried King James wording follow the ESV: *Paul's own titles* ("called by his grace", "a prophet to the nations", "among the Gentiles") and the footnote of *An epistle to the churches of Paul* on Galatians 6:11. *Paul's own titles* now carries the Crossway notice.
- Upload the whole theme folder. Nothing else changes.

## [2.77.40] - 2026-11-16

Stage 8, fourth part: *The Tanakh rewritten* and *Justification by faith* quote the ESV, and 60 pages now carry the Crossway notice. `content_version` rises to 2.77.40 because the shipped texts change.

### Changed
- Scripture blocks rebuilt verse by verse from the ESV API; quotations in the running text, the Hebrew glosses and a footnote replaced by hand and checked word for word against the same text. The argument about Hebrews 8:9 is unchanged: the ESV keeps "though I was their husband" in Jeremiah 31:32 and "so I showed no concern for them" in Hebrews 8:9. "Seed" in the Genesis 12:7 discussion is now "offspring", as in the ESV.
- Upload the whole theme folder. Nothing else changes.

## [2.77.39] - 2026-11-16

A new Journal entry, scheduled for 24 January 2027: *Paul's thorn in the flesh: what was it?* `content_version` rises to 2.77.39 because the shipped content gains an entry.

### Added
- *Paul's thorn in the flesh* reads 2 Corinthians 12 and Galatians 4 and 6, sets out the guesses (eyes, headaches, epilepsy, opponents) and ends on a verdict: the visions come with no witness and no content, and the thorn is Paul's answer to a charge of weakness. It carries the Crossway notice, links to four pages and has a `seo_title` of 25 characters.
- Upload the whole theme folder. The entry is created once, as a scheduled post.

## [2.77.38] - 2026-11-16

Stage 8, third part: *Seven doctrines: the law and the covenant* and *Letters that contradict themselves* quote the ESV, and 58 pages now carry the Crossway notice. `content_version` rises to 2.77.38 because the shipped texts change.

### Changed
- Scripture blocks rebuilt verse by verse from the ESV API; quotations in the running text replaced by hand and checked word for word against the same text. KJV wording follows the ESV: "dung" is "rubbish", "delivered from the law" is "released from the law", "neither male nor female" is "no male and female", and "the head of the woman is the man" is "the head of a wife is her husband". Junia is "well known to the apostles", a phrase the sentence now says many scholars read as "among the apostles".
- Upload the whole theme folder. Nothing else changes.

## [2.77.37] - 2026-11-16

Four existing articles now answer the common reply that Paul was loving and humble, that only Muslims accuse him and that Muslims offer no proof. Two more pages quote the ESV, and 56 pages now carry the Crossway notice. `content_version` rises to 2.77.37 because the shipped texts change.

### Added
- *Lies, curses and guile* (`the-character-of-paul`) gains "The loving Paul": his humility and love are in the letters, and so are three curses on Christians who disagree, the handing of a church member to Satan, and Saul's approval of Stephen's death. The section says plainly that Paul never calls for anyone to be killed.
- *The purse* gains "The tentmaker who took money": he worked with his hands, yet claimed the right to support, took it from Philippi and admits to "robbing" other churches.
- *The Jerusalem council* (`paul-against-the-disciples`) gains "Critics before Islam": Cephas opposed at Antioch, the charge in Acts 21:21, James 2:24 and Irenaeus on the Ebionites, with the point that the Qurʾān does not name Paul and the case is built from his own letters.
- *The letters of a man* gains "Words put in his mouth": "Preach the word, in season and out of season" is 2 Timothy 4:2, a letter in Paul's name, and is in no Gospel.

### Changed
- *Seven doctrines* and *Apostle to the Gentiles* quote the ESV instead of the King James Version, checked word for word against the ESV text.
- Upload the whole theme folder. Edited pages keep their edits, so paste the new sections in by hand where you changed a page.

## [2.77.36] - 2026-11-16

A new Journal entry, scheduled for 20 December 2026: *Born of a woman: all Paul says of ʿĪsā's birth*. `content_version` rises to 2.77.36 because the shipped content gains an entry.

### Added
- *Born of a woman* reads Galatians 4:4 and the two other verses where Paul mentions the birth (Romans 1:3, Philippians 2:7), sets them beside the Gospels and Sūrah Maryam, and ends on a verdict. It carries the Crossway notice, links to five pages on the site and has a `seo_title` of 30 characters.
- Upload the whole theme folder. The entry is created once, as a scheduled post, and shows in the Journal on its date.

## [2.77.35] - 2026-11-16

Stage 8, second part: *A self-appointed apostle* and *Paul's missionary journeys* quote the ESV, and 54 pages now carry the Crossway notice. `content_version` rises to 2.77.35 because the shipped texts change.

### Changed
- Scripture blocks rebuilt verse by verse from the ESV API; quotations in the running text and captions replaced by hand and checked word for word against the same text. KJV names follow the ESV too: Jupiter and Mercurius are Zeus and Hermes, Diana is Artemis, "unknown by face" is "unknown in person".
- Upload the whole theme folder. Nothing else changes.

## [2.77.34] - 2026-11-09

Follow-up to 2.77.33, from CodeAnt's review of it. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26. The `supersedes` map is still empty.

### Fixed
- `paulus_supersede_maybe_retry()` ran at `admin_init` priority 30, the same as the sync, and before it. If the replacement was one the pending sync would create, the retry saw no pair, cached that, and recorded the state as handled. It now runs at priority 40, after the sync; the retire steps read the pairs fresh (`paulus_superseded_pairs( true )`) instead of reusing the copy kept for the request; and the state key includes which replacements are published (`paulus_supersede_state_key( $map, $reason, $ready )`), so a replacement that appears later changes the key and the retire runs.

## [2.77.33] - 2026-11-09

Follow-up to 2.77.32, from a check of every button added in 2.77.28 to 2.77.32. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26. The `supersedes` map is still empty.

### Fixed
- `inc/supersede.php`: the sync runs only when the content version changes, so a retire that a guard blocked (a count drop, the kill switch) was never tried again once the block cleared. `paulus_supersede_maybe_retry()` (`admin_init`, administrators only) judges a retry by `paulus_supersede_state_key()`, the map and the guard state together, and runs the retire again when it changes.

### Checked in a browser (no change needed)
- On the dashboard, "Use the theme's text" and "Keep mine" each post `paulus_kept_edit` and do what they say; the `wp_text_diff()` shows for every kept edit; no nested form.
- The Theme Options Content tab, with the dry run, has no nested form, and no button there posts the settings form.

### Changed
- `tests/supersede-test.php`: the old assertion that looked for `wp_get_referer()` and `admin_url()` in the source is gone (the behavioural cases cover it), and three cases pin the state key.

## [2.77.32] - 2026-11-09

Follow-up to 2.77.31, from CodeAnt's review of it. Tests only. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26.

### Changed
- `tests/supersede-test.php` calls `paulus_supersede_hides()` with stubbed requests: a front-end request hides, an admin screen does not, an editor's AJAX call from a wp-admin screen does not, an editor's AJAX call from the public site does, and a visitor's AJAX call with an admin referer does.

## [2.77.31] - 2026-11-09

Follow-up to 2.77.30, from CodeAnt's late review of it. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26. The `supersedes` map is still empty.

### Fixed
- `paulus_supersede_hides()` in `inc/supersede.php` now also exempts an editor's admin-side AJAX request whose referer is under `admin_url()`, as the native unlist rule does, so the fallback for the Unlist Posts plugin never hides a superseded item from an editor at work.

## [2.77.30] - 2026-11-09

Follow-up to 2.77.29, from CodeAnt's review of it. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26. The `supersedes` map is still empty.

### Fixed
- `inc/supersede.php`, the fallback that runs when the Unlist Posts plugin is active (the unlist module stands down then): it now mirrors the native module. Rank Math gets the same noindex (`rank_math/frontend/robots`), the same sitemap exclusion (`rank_math/sitemap/posts_to_exclude`, with `rank_math/sitemap/entry` as a second line) and Yoast stands aside as it does for an unlisted item. A query that sets `post__in` loses the superseded IDs from that list itself, and an emptied list becomes `[0]` (`paulus_supersede_cut_includes()`), because WordPress ignores `post__not_in` when `post__in` is set.

### Checked end to end
On a scratch site, with a temporary pair set through the `paulus_manifest` filter on two shipped articles: the old address answered 301 to the new one; the old article was gone from the category list and the Sitemap page (it was in both without the pair); its own page carried noindex; the sync moved it to the Trash; its address still answered 301 afterwards; the core sitemap query excluded it and a `post__in` query no longer returned it.

## [2.77.29] - 2026-11-09

Follow-up to 2.77.28, from CodeAnt's review of it. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26.

### Fixed
- `inc/supersede.php`: an old item is retired only while its body hashes to a text the theme shipped (`paulus_is_shipped_text()`: the recorded baselines and every `prior_hashes` value). The check reads the body, so an edit made since the last sync counts even when the old item is no longer in the manifest. The dry run uses the same pairs.
- `paulus_manifest_intact()` fails when an item has no `file`, or the value is not a string, and reads each text by the exact manifest value.
- The 10 percent guard compares with the count recorded when a sync finished completely (`paulus_supersede_record_count()`, called where the content version is recorded), not after the retire step.
- With the Unlist Posts plugin active, `supersede.php` hides superseded items itself (lists, search, feeds, the XML sitemap, noindex), because the unlist module stands down in that case.

## [2.77.28] - 2026-11-09

Superseded content, a dry run and guards. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26.

### Added
- `inc/supersede.php` (module `supersede`): the manifest's `supersedes` map, old slug to new slug. While the new item is published the old one is redirected with a 301 (`template_redirect`, priority 1; after it is in the Trash its address still redirects), hidden from lists, search, feeds, adjacent links and sitemaps (`paulus_unlisted_ids()` includes it, and the owner's `unlist_posts` option is not changed), marked noindex, and moved to the Trash by the sync, never deleted. An old item the owner edited is left alone. The manifest carries `"supersedes": {}` for now.
- Guards: removals stop when a shipped text is missing or fails its checksum, when the manifest lists more than 10 percent fewer items than at the last good sync, or when `PAULUS_DISABLE_SUPERSEDE` is true in `wp-config.php` (which also switches off the redirect and the hiding).
- A dry run of the next sync on the Theme Options Content tab (`paulus_sync_preview()`), and a log of the last 100 changes.
- The dashboard's "Your edits" prompt shows a `wp_text_diff()` of your text against the theme's.
- The `paulus_manifest` filter.
- `tests/supersede-test.php`.

## [2.77.27] - 2026-11-09

Follow-up to 2.77.25. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` stays 2.77.26.

### Fixed
- `tools/axe-audit.js`: a page that fails to load or scan now sets the exit status to 1, and the usage line points to `tools/axe-audit.js` and the paulus cookie instead of `bin/` and murtadd.

## [2.77.26] - 2026-11-09

The canon claim corrected, three Journal entries and a new source, all from Samuel Davidson's *The Canon of the Bible* (1877). No feature removed; the horned illustrations, the book teaser, all schema.org markup and every `seo_title` (all 32 characters or fewer) are unchanged. `content_version` is 2.77.26.

### Changed
- `content/articles/c06-the-gospels-and-the-new-covenant.json`: the paragraph that said a council at Rome in 382 banned every gospel that disagreed with Paul, and that the canon was assembled a priori, now says no single council banned the rest and that the surviving lists date from the late fourth century onward. Footnote 8 cites Davidson pp. 100 to 101 and 103 and Metzger on the Gelasian Decree. The old hash is in `prior_hashes` as `#r77.26`. The two older descriptions that mentioned 382 stay in `prior_meta` as history.
- `content/articles/answers.json`: the fourteen-letter count now says the church long counted fourteen, where Marcion gave ten and the Muratorian list thirteen.
- `content/articles/sources.json`: Davidson added to the scholarship list.

### Added
- Three Journal entries, dated 3, 10 and 17 January 2027: "Did a council at Rome ban the other gospels in 382?" (`seo_title` "Did Rome ban gospels in 382?", 28 characters), "Did Marcion make the first New Testament?" (30) and "Thirteen letters or fourteen?" (29). The slug of the first has no digit, as `tests/renamed-test.php` requires.

## [2.77.25] - 2026-11-09

WCAG 2.2 AA audit and fixes. No feature removed, the horned illustrations, the book teaser, all schema.org markup and every `seo_title` are unchanged, and `content_version` is untouched.

### Fixed
- `inc/script-lang.php` (new module `script-lang`): `paulus_script_lang_filter()` (`the_content`, priority 100) wraps each run of Arabic-script or Greek-script text that sits outside an element with its own `lang` in `<span lang="ar">` or `<span lang="grc">` (WCAG 3.1.2). The audit found 800 unmarked runs in the articles. The stored content, its hashes and its manifest do not change.

### Added
- `tools/axe-audit.js`: an axe-core and Playwright scan of a list of URLs at a given width.
- `tests/script-lang-test.php`.

## [2.77.24] - 2026-11-09

Mobile-first audit and fixes. No feature removed, the horned illustrations, the book teaser and every `seo_title` are unchanged, and `content_version` is untouched.

### Fixed
- `assets/css/mobile-first.css` (new, loaded after `theme.css`): a long word in a hero title, standfirst, chapter title, excerpt, search snippet or prose paragraph wraps instead of widening the page (the hero panel and chapter grid now use `minmax(0, 1fr)`); `pre` and wide tables scroll inside their own box; embeds scale with the column; links in the timeline, the contents list, the footnotes, the FAQ back link and the heading anchors take a 24 px minimum target.
- `functions.php`: `paulus_enqueue_mobile_first()` loads the sheet; `paulus_content_scroll_regions()` (`the_content`, priority 25, main query) wraps a bare table in a labelled, focusable scroll box and gives a code block `tabindex="0"`. Texts that carry the theme's own table wrapper are left alone.

### Audit record
Findings, remaining risks and follow-ups are in `UPGRADING.md` under 2.77.23 to 2.77.24.

## [2.77.23] - 2026-11-09

The lead and list reacts to the pointer, the keyboard and a tap. No feature removed, the horned illustrations and every `seo_title` are unchanged, and `content_version` stays at 2.77.22.

### Added
- Row states: a soft tint of the accent that grows past the row, an accent bar sliding in on the left edge, a 6% zoom on the thumbnail, the title in the deep accent with an animated underline, an arrow sliding in at the end of the row, and the row's rule in the accent. Focus and pressed states match, with a 2px outline on focus. Pointing at a row still brings its panel forward.
- Panel states: the image zooms 5%, a darker veil fades in, the rule above the headline doubles in length and a Read arrow appears, on hover and focus.
- A category tab above each title and on each panel, in one of five colour pairs from the scheme's own tokens, as a link to the category archive. A category takes its colour from its slug. The pairs are the scheme's designed pairs, checked at 4.5:1 in all six schemes.
- A line under each title with the date and the reading time at 220 words a minute, replacing the date line.
- The first list item carries the bar at rest and gives it up while another row is in use.
- A staggered fade-up when the block scrolls into view, in `assets/js/lead-list-enter.js` (listed in `assets/files.json`). Reduced motion turns off all movement and zoom and keeps the colour changes. Hover styles sit under `(hover: hover)`; on touch screens the arrows stay faint at rest and tapping uses `:active`.
- Three settings on the Journal tab: category tabs and arrows and motion (both on) and an accent colour, `ll_tabs`, `ll_motion` and `ll_accent` in `paulus_options`. An accent that is under 3:1 against the chosen scheme's page is refused with a notice; the hovered title keeps the scheme's text colour. The filters `paulus_lead_list_show_tabs`, `paulus_lead_list_motion` and `paulus_lead_list_accent` set the same three.

## [2.77.22] - 2026-11-07

Stage 8 of the move to the English Standard Version, first part: two more articles quote the ESV, and 52 pages now carry the Crossway notice. `content_version` rises to 2.77.22 because the shipped texts change.

### Changed
- *Was Paul married?* and *The purse* quote the ESV instead of the King James Version. Scripture blocks were rebuilt verse by verse from the ESV API text; quotations in the running text, footnotes and captions were replaced by hand and checked word for word against the same text. KJV wording the prose took without quotation marks follows the ESV too ("true yokefellow" is "true companion", "brass" is "copper").
- Upload the whole theme folder. Nothing else changes.

## [2.77.21] - 2026-11-06

Ten Journal entries about Paul now end on a verdict. They had explained the evidence and stopped short of judging it. `content_version` rises to 2.77.21 because the shipped texts change.

### Changed
- A closing section, "The verdict", is added to: *Did Paul ever meet Jesus?*, *Paul and Apollos*, *Lystra*, *Pharisee or Sadducee*, *What did Paul never say about ʿĪsā?*, *Holy days*, *Gamaliel*, *Spain*, *Paul in prison* and *The women Paul greeted*. Each states what the evidence shows against Paul's authority and teaching, using only points the entry already makes.
- Upload the whole theme folder. Entries the owner has not edited take the new text on the sync; an edited entry keeps its edits and needs the section added by hand.

## [2.77.20] - 2026-11-06

The Journal is the full list of entries again. The lead and list had taken the six newest entries out of it; it is now a separate block for featured entries only. `content_version` stays at 2.77.19 because no shipped text changes.

### Changed
- `[paulus_journal_list]` shows every entry, ten to a page, and no entry leaves it.
- The lead and list holds one lead and three entries, not five, and only entries marked "Featured" (a box on the entry's edit screen, post meta `_paulus_featured`). With fewer than four featured, nothing is drawn and the Journal is the plain list. Nothing is featured on upgrade.
- Pointing at, or tabbing to, an entry in the list brings its picture, date and title into the large panel; leaving restores the lead (`assets/js/lead-list.js`).
- Upload the whole theme folder, then tick "Featured" on four entries to show the block.

## [2.77.19] - 2026-11-06

Stage 7 of the move to the English Standard Version: five more articles quote the ESV beneath the Greek, and 50 pages now carry the Crossway notice. `content_version` rises to 2.77.19 because the shipped texts change.

### Changed
- Five articles quote the ESV instead of the King James Version: *Tarsus, and a persona for every audience*, *The flesh: licence, lust and the war within*, *The letters of a man*, *Who was Paul of Tarsus in the Bible?* and *Perjury, curses and the whited wall* (`the-character-of-paul`).
- Scripture blocks were rebuilt verse by verse from the ESV text the ESV API supplies, with footnotes reading "(SBLGNT; ESV)" or "(ESV; Greek from the SBLGNT)". Quotations in the running text and in the picture captions were replaced by hand and checked word for word against the same text. Words the prose took from the King James Version without quotation marks follow the ESV too: "vile affections" and "changed the natural use" are "dishonorable passions" and "exchanged natural relations for those contrary to nature", "adultery, fornication, uncleanness and lasciviousness" is "sexual immorality, impurity and sensuality", "false brethren" is "false brothers", and "slow bellies" is "lazy gluttons". Paul's "I speak as a fool" is "I am talking like a madman".
- In *The flesh* the King James terms "effeminate" and "abusers of themselves with mankind" become the ESV's single phrase "men who practice homosexuality", since the ESV renders the two Greek words (*malakoi* and *arsenokoitai*) together. The footnote on the Greek says so. The sentence on Galatians 5:17 is rebuilt on the ESV.
- The title, search title and the section heading "The whited wall" of `the-character-of-paul` are left as they are. "Whited" is the King James word, but the phrase is how readers search for Acts 23:3, and the ESV's "whitewashed" would not fit the 32 characters a search title may have. The text itself quotes the ESV, "you whitewashed wall". The owner may want to choose.
- Each edited article's earlier hash is in `prior_hashes` (`#r77.19`), so an untouched copy takes the new text and a hand-edited one stays.

## [2.77.18] - 2026-11-06

Stage 6 of the move to the English Standard Version: four more pages quote the ESV beneath the Greek, and 45 pages now carry the Crossway notice. `content_version` rises to 2.77.18 because the shipped texts change.

### Changed
- Four pages quote the ESV instead of the King James Version: *Answers to missionary claims*, *The Islamic dilemma and the letters of Paul*, *Saul in the Bible* and *The meaning of the name Paul*.
- Scripture blocks were rebuilt verse by verse from the ESV text the ESV API supplies, and their footnotes now read "(ESV)" or "(ESV; Greek from the SBLGNT)". Quotations in the running text were replaced by hand and checked word for word against the same text. Where the ESV words differ from the King James Version the sentence follows the ESV: "God forbid" is "By no means!", "delivered from the law" is "released from the law", "all his epistles" is "all his letters", "laboured more abundantly than they all" is "worked harder than any of them", and "not a whit behind the very chiefest apostles" is "not in the least inferior to these super-apostles". In *The meaning of the name Paul* the note on the other men named Saul now says "Shaul in the ESV", since the ESV spells it that way too.
- *Answers to missionary claims* now agrees with *The three accounts compared* on Acts 22:9: the companions "did not understand the voice" in the ESV, where the Greek says "did not hear".
- Each edited page's earlier hash is in `prior_hashes` (`#r77.18`), so an untouched copy takes the new text and a hand-edited one stays.

## [2.77.17] - 2026-11-06

Stage 5 of the move to the English Standard Version: six more articles quote the ESV beneath the Greek, and 41 pages now carry the Crossway notice. `content_version` rises to 2.77.17 because the shipped texts change.

### Changed
- Six articles quote the ESV instead of the King James Version: *Saul the persecutor*, *The three accounts compared*, *"Lord" before the Spirit, and Christ as an angel*, *Seven doctrines: God, the cross and faith*, *Suffering that atones, and the third heaven* and *By their fruits*.
- Scripture blocks were rebuilt verse by verse from the ESV text the ESV API supplies, with footnotes reading "(SBLGNT; ESV)". Quotations in the running text, the comparison table and the picture captions were replaced by hand and checked word for word against the same text. Two passages that the block converter does not reach, the plain quotations of 1 Corinthians 2:9 and Isaiah 64:4 in *Suffering that atones*, were converted by hand, and that article's section heading "Eye hath not seen" is now "What no eye has seen". Where the ESV words differ from the King James Version the sentence follows the ESV: "babes in Christ" is "infants in Christ", "unspeakable words" is "things that cannot be told", and "Christ our passover" is "Christ, our Passover lamb".
- **A change of sense, in *The three accounts compared*.** Acts 22:9 has the companions who "did not hear" the voice in the Greek (οὐκ ἤκουσαν), and the ESV prints "did not understand". The article keeps its argument and now shows both: the comparison table gives the ESV words with the Greek beside them, and the paragraph on the voice says that the ESV's rendering is the harmonizing defence the article describes. Nothing else in the argument moves. The *Answers* page still quotes the King James Version on this verse until its turn.
- Each edited article's earlier hash is in `prior_hashes` (`#r77.17`), so an untouched copy takes the new text and a hand-edited one stays.

## [2.77.16] - 2026-11-06

Stage 4 of the move to the English Standard Version: seven more articles quote the ESV beneath the Greek, and 35 pages now carry the Crossway notice. `content_version` rises to 2.77.16 because the shipped texts change.

### Changed
- Seven articles quote the ESV instead of the King James Version: *The citizenship and the appeal to Caesar*, *The Roman: name and tongue*, *Curses for dissenters, and the break with Barnabas*, *Women, slaves, Caesar and the witnesses of conscience*, *James, the brother of ʿĪsā ibn Maryam*, *The parting with Barnabas, and open conflict with Peter* and *"Them which say they are apostles, and are not"*.
- Each scripture block was rebuilt verse by verse from the ESV text the ESV API supplies, and its footnote now reads "(SBLGNT; ESV)". Quotations in the running text and in the picture captions were replaced by hand and checked word for word against the same text. Where the ESV words differ from the King James Version, the sentence follows the ESV: Paul "rude in speech" is "unskilled in speaking", Barnabas carried away "with their dissimulation" is "led astray by their hypocrisy", "all things to all men" is "all things to all people", and the "tares" of the picture caption are "weeds". Each page ends with the Crossway notice.
- Each edited article's earlier hash is in `prior_hashes` (`#r77.16`), so an untouched copy takes the new text and a hand-edited one stays.

## [2.77.15] - 2026-11-05

The settings and readme speak of the other sites in plain words, and the docs name the subfolder favicon step. No article, page, title or setting changes, and `content_version` stays at 2.77.3.

### Changed
- The Theme Options Links tab summary and the code comments in `inc/dropins.php`, `inc/links.php` and `inc/security.php` say "the other sites". The `paulus-ctx-link--sister` class and the `sister` link kind keep their names.
- `readme.txt` and `README.md` say that a site in a subfolder needs a copy of `favicon.ico` at the domain root, because browsers ask for it there and WordPress never sees the request.

## [2.77.14] - 2026-11-05

The Journal opens with a lead and list. No article, page, title or setting changes, and `content_version` stays at 2.77.3.

### Added
- On the first page of the Journal, and of a year or a month, the newest entry leads, large, with its date and title on a dark band at the foot of its image and a short accent rule above them. The image credit sits below it. The next five entries stand in a list on the right, each a 16:9 thumbnail with the title and date beside it. On a phone the lead comes first.
- The six entries it shows leave the list below, so each page still holds ten and page 2 starts where it did. The month index and the feed link follow as before.
- With fewer than five entries, or a newest entry without a featured image, nothing changes. Unlisted entries never appear in it.
- `inc/lead-list.php` (`paulus_lead_list()`), `assets/css/lead-list.css`, loaded on the first page of a Journal view, and `tests/lead-list-test.php`.

### Changed
- The credit line of `[paulus_figure]` moves into `paulus_figure_credit()` in `inc/figures.php`, so the lead can credit a figure the same way. The figure's output is unchanged.
- `[paulus_related]`, the front page and the illustrations are not touched.

## [2.77.13] - 2026-11-05

The browser icon set is complete. No article, page or setting changes, and `content_version` stays at 2.77.3.

### Added
- `assets/images/favicon.ico` (16, 32 and 48px), `favicon-32.png`, `apple-touch-icon.png` (180px), `icon-192.png`, `icon-512.png`, `favicon.svg` (a 64px copy inside an SVG, since the mark is a drawing) and `site.webmanifest`, all from `site-icon.webp`. The portrait fills its square, so the manifest lists `icon-512.png` as the maskable icon too. The PNGs use 128 colours, which keeps the 512px file under the WebP it comes from.
- `paulus_fallback_icon()` prints the SVG, 32px, touch icon, manifest and `theme-color` (#7a2e1a), on the login screen and the admin as well as the site, until a site icon is set.
- `paulus_serve_favicon()` answers `/favicon.ico` with the icon: a day's cache and an ETag, with a 304 while it is unchanged, and HEAD gets the headers alone. With a site icon, WordPress redirects to it.
- The drop-ins and static error pages link `favicon-32.png` through `{{THEME_URL}}`, the same path rule as their stylesheets, so a subfolder copy gets a working icon. `tests/error-pages-test.php` checks the subfolder copy.
- `assets/files.json` lists the new files, so the theme-residue clean-up keeps them.

### Changed
- The fallback no longer links the 322 KB `site-icon.webp` as the tab and touch icon. The file stays, for the installer's site icon.

## [2.77.12] - 2026-11-05

The Study guide gets back the FAQPage that 2.77.11 took out. No article, page or setting changes, and `content_version` stays at 2.77.3.

### Restored
- The FAQPage of the Study guide's questions, exactly as 2.77.10 built it. `paulus_study_questions_schema()`, `paulus_article_question_sets()` and `paulus_article_plain()` return to `inc/article.php`, and `paulus_schema_additions()` and `paulus_webpage_schema()` in `inc/seo.php` call them again. Each `Question` has `answerCount` 0 and no `acceptedAnswer`, because the page shows none.
- One change from review: `paulus_article_plain()` runs the text through `wptexturize()` first, as `the_content` does, so a question with an apostrophe reads in the FAQPage as the page shows it. The theme's other FAQPages do the same (`inc/schema-deep.php`).
- 2.77.11 broke the owner decision recorded under 2.69.0 (2026-11-03): "All schema.org markup stays. The owner keeps every type, whether Google Search supports it or not, for generative, answer and AI search (GEO, AEO, AIO)." This release keeps to it. Search Console's report of missing answers is expected.

### Changed
- `tests/article-test.php` checks the question sets again, word for word and texturized, with their addresses, and that both hooks in `inc/seo.php` call `paulus_study_questions_schema()`.
- `SSOT.md` carries the 2026-11-03 decision word for word under Owner decisions.
- The roadmap in `UPGRADING.md` no longer says the FAQPage would return later.
- `.claude/skills/theme-docs/SKILL.md` says to do the two renames of an FTP update straight after each other with the admin closed.

## [2.77.11] - 2026-11-05

The Study guide gives up the FAQPage that 2.77.10 added. No article, page or setting changes, and `content_version` stays at 2.77.3.

### Removed
- The FAQPage of the Study guide's 132 questions. The page shows the questions and no answers, so no `Question` had an `acceptedAnswer`, and Google Search Console reported each one as an error. Structured data describes only what a page shows, and an FAQPage needs answers on the page. The Study guide is a WebPage again, with its `Quiz`. `paulus_study_questions_schema()`, `paulus_article_question_sets()` and `paulus_article_plain()` leave `inc/article.php`, and `paulus_schema_additions()` and `paulus_webpage_schema()` in `inc/seo.php` no longer call them. The questions on the page are as they were.

### Changed
- `tests/article-test.php` checks that no FAQPage is built from the study questions and that the Study guide still shows its question lists.
- The roadmap in `UPGRADING.md` says the FAQPage can return once the page shows an answer to each question.
- `.claude/skills/theme-docs/SKILL.md`: an FTP update is staged inside `wp-content/themes/` under a temporary name, with the `.htaccess` and deny files sent first, then renamed into place.

## [2.77.10] - 2026-11-05

The article page gets the pieces it lacked, the study questions become an FAQPage, the user list closes to visitors, and the theme moves to the GNU GPL, version 3 or later. No article, page or setting is removed, and no public identifier is renamed. `content_version` stays at 2.77.3.

### Added
- The byline of an article shows, on a line under the name, the date it was published and, when it changed on a later day, the date it was updated (`paulus_article_dates_html()`). The name and the reading time are as they were.
- "Last reviewed": a line under the dates, from the date in a new Key takeaways and review box on the post screen (`_paulus_reviewed`).
- Key takeaways: the article's points, one a line, from the same box (`_paulus_takeaways`), in a ruled box above the contents tablet. The shipped articles have none yet, so the box shows only once you write them.
- One line before the third section of an article points to its study questions, or to the next article in reading order when it has none. Theme Options, Reading, switches it and the takeaways (`article_mid_next`, `article_takeaways`, both on).
- The Study guide is an FAQPage of its 132 questions, word for word, each with the address of its set. Only a page that shows `paulus-questions` lists gets one. The page gives no answers, so no Question carries one.
- `inc/hardening.php`, ported from the murtadd theme: for visitors who are not logged in, the REST API's user routes answer 404, any `?author=` address goes to the About the author page with a 301, and oEmbed answers name the book's author. Security tab switch `sec_hide_authors`, on.
- `tests/article-test.php`.

### Changed
- The title panel is a region named by its title, so its content sits in a landmark; axe reported it outside one on every article and page.
- The reading-order band and the new line share one rule for which study questions an article points to (`paulus_article_questions_anchor()`).
- The theme is licensed under the GNU General Public License, version 3 or later, as the owner decided on 5 November 2026. `style.css` and `readme.txt` name it, `LICENSE` holds the full, unmodified text, and `LICENSES.md` keeps its third-party sections.
- `SSOT.md` records the owner's decision on the book teaser, and `.claude/skills/theme-docs/SKILL.md` is the final documentation standard, with its Licence section.

### Fixed
- `LICENSES.md` counted Login Logo as a fourth rewritten module. The theme follows its logo-file convention and stands aside while it is active; three plugins are rewritten as modules, as `README.md` says.

## [2.77.9] - 2026-11-05

Documentation only. No article, page or setting changes.

### Added
- `SSOT.md`, the single source of truth: identity, purpose, the owner decisions copied word for word from `.claude/CLAUDE.md` (the horned illustrations, 2026-10-29; the title rule, 2026-10-31), the title and description limits with a check for every `seo_title`, the content manifest rules (`md5`, `prior_hashes`, `prior_meta`, `content_version`), the folders and files, the names that must not change, the contributor rules, a release checklist and the credits that must stay. The theme `.htaccess` already refuses it, as it refuses every Markdown file but `README.md`, `UPGRADING.md` and `LICENSES.md`.
- `README.md` gains an At a glance table, the build, test and release commands, the filters and constants, and a Security section with the exact `.htaccess` blocks and their Nginx equivalents.
- `UPGRADING.md` gains the FTP routine and a roadmap.
- `.claude/skills/theme-docs/SKILL.md` holds the documentation standard, and `.claude/CLAUDE.md` points to it.

### Changed
- `readme.txt` covers installing and updating over FTP, with Maintenance mode, hidden files shown and a temporary folder renamed into place, and never WordPress core without `wp-config.php`. It gains two FAQ answers and upgrade notices for 2.77.8 and 2.77.9, and its changelog keeps the last five releases; the full history stays here.
- `README.md` and `readme.txt` are served, so they no longer speak of the sites the text links to as a network or as sister sites.

### Fixed
- The README and the readme counted 33 articles; the manifest holds 56, in three sections.
- The README's Theme Options table lacked the Media, Security and Journal tabs and described the old Links tab; it now lists all thirteen tabs in their order.
- The README said link previews are JPEG, the logo and icon PNG and the calligraphy fallbacks PNG, and that no WebP file ships. All of these are WebP, and the only PNG files are the three Lightbox2 controls.
- The README held a page's `seo_title` to 31 characters. The owner's rule is 32.
- `assets/files.json` carries version 2.77.9, so the image clean-up keeps working.

`content_version` stays at 2.77.3: no article or page changed.

## [2.77.8] - 2026-11-05

Fixes from nine days of the live logs (access, FTP and PHP error logs, 26 October to 4 November).

### Fixed
- `/?p=<number>` for a number no post has answered 404, about 2,700 times, nearly all on numbers from the domain's spam era. `paulus_gone_spam()` now answers 410 Gone when the request asks for a post by number alone and WordPress found nothing (`paulus_is_gone_post_number()`); a preview, a search or `p=0` is left alone.
- The owner uploads the theme by FTP from a working copy, which puts `.git`, `.claude`, `tests` and the like on the live server, and the clean-up ran only on the first admin page after an update, so they could sit there for days. It now runs on the first request of any kind after the version changes (`paulus_cleanup_on_version_change()` on `init`). One request runs it, under a lease taken with `add_option()` and renewed every minute while the clean-up works (a tick fires for every entry it removes), so a long run is never displaced, and at the end swapped one last time (which fails if another request took it over), the version recorded, and only then released (`paulus_release_lock()`). A run that lost its lease frees nothing and records nothing, and no request can start a second clean-up between the record and the release. A request that holds the lease reads the version again from the database first, so one that passed the check and then paused while another finished runs nothing. The version is recorded only after the clean-up returns, so a run that dies part-way is retried once its lease has gone five minutes unrenewed; a stale lease is taken over with one compare-and-set UPDATE (`paulus_swap_lock()`) that only one request can win. The clean-up also removes the `tests`, `tools` and `docs` folders. A local or development site, or one with `PAULUS_KEEP_DOTFILES`, keeps everything.
- Until the clean-up runs, a new `.htaccess` in the theme folder refuses those files to the web server: every file and folder whose name begins with a dot (`.git`, `.claude`, `.env`, `.htaccess` and the like; `.well-known` stays open), the `tests`, `tools`, `bin` and `docs` folders, and every Markdown file except `README.md`, `UPGRADING.md` and `LICENSES.md`. `assets/docs` stays open. `tests/`, `tools/`, `docs/` and `bin/` also carry their own `.htaccess` (`tools/` holds only that file, kept out of the release zip), which refuses them wherever the theme folder sits. Checked on Apache 2.4 (with the theme under `wp-content/themes/` and under a moved content folder in a site subfolder): every denied path answers 403, the three documents, the PDF in `assets/docs` and the stylesheets answer 200, and a missing theme image still reaches WordPress for its redirect to the AVIF.
- Every script in `tests/` and `bin/` exits at once unless PHP runs it from the command line.
- Each theme update logged up to 266 database errors from Rank Math's analytics watcher, which writes to tables its module never created on this site whenever a post is saved. `paulus_run_install()` now takes the watcher off the save hooks for the length of the sync and puts it back afterwards (`paulus_without_post_watchers()`, classes in `paulus_quiet_watcher_classes()`). The sync already skips a save when the text has not changed.
- Bots asked for WordPress's own PHP files by address (`wp-includes/blocks/rss.php`, `wp-settings.php` and others), and each request ended in a fatal error in the log. On Apache the theme now keeps a block in the site's `.htaccess`, `# BEGIN Paulus: deny direct core files`, beside the xmlrpc.php block, that answers 403 for the PHP files in `wp-includes` (TinyMCE's loader and `ms-files.php` excepted), `wp-settings.php`, `wp-config-sample.php`, `readme.html` and `wp-admin/install.php`. It follows WordPress into its own subfolder, is removed on a theme switch, and `PAULUS_ALLOW_CORE_FILES` takes it out. Checked on Apache 2.4 at the root and with WordPress in `wp/`.
- The dashboard's hints for the Rank Math and core-file findings say what this release changes.

### Added
- `tests/live-logs-test.php`, 42 checks of the above.

`content_version` stays at 2.77.3: no article or page changed.

## [2.77.7] - 2026-11-05

### Changed
- The front page reads as one story: the man, the charges, the witnesses, the missionaries' replies, the hardest objection, then the book. The man now comes before the charges and the witnesses before the replies, so the page follows the sections' own reading order (`paulus_order`). No section was removed or renamed.
- Each section after the hero opens with a step label and one bridging line ("First, the man", "Then, the charges" and so on) from the new `[paulus_story]` shortcode, whose copy lives in `paulus_front_story()`. A step whose section prints nothing prints nothing either. `[paulus_parts]` now prints nothing, where it printed an empty wrapper, when the section it names has no published article, so an empty section takes its step with it. The front-page section wrapper (`.paulus-front__section`) moved from a block group in the template into `[paulus_story section="…"]`, since a group cannot see that the shortcode inside it came out empty; an empty section now leaves no band of padding and rule. The rendered page is pixel-identical at 1280 pixels.
- README.md sets out the front page's story and each section's job in it; UPGRADING.md lists the front-page template among those a Site Editor copy holds back.
- `assets/files.json` carries version 2.77.7, so the image clean-up keeps working.

### Fixed
- On phones from 361 to 413 pixels wide (a 375-pixel iPhone among them) the header ran up to 36 pixels past the screen, so every page scrolled sideways; at 320 pixels it ran 28 pixels past. The smaller wordmark and closer header tools now apply up to 430 pixels, and at 340 and under the header's side margin and gap narrow as well. Checked at 320, 360, 375, 390, 412, 428, 431 and 480 pixels on the front page, a section and the Answers and Sitemap pages.

`content_version` stays at 2.77.3: no article or page changed.

## [2.77.6] - 2026-11-05

### Changed
- `CLAUDE.md` and `FARUQI.md` move from the theme folder to `.claude/`, where Claude Code reads them. `.gitattributes` leaves out `/.claude` in place of the two old root entries, so neither file reaches a `git archive` zip. `.claude/.htaccess` denies the folder to the web server, in case a working copy is uploaded; `paulus_hidden_entries()` already removes it from a live theme folder.
- `assets/files.json` carries version 2.77.6, so the image clean-up keeps working.

### Fixed
- The static error pages in `errors/` link the home page at `/` and their stylesheets under `/wp-content/themes/paulus/`, so on a site installed in a subfolder they lost their style and their button led out of the site. `paulus_dropin_extras()` now lists a copy of each, written to `wp-content/paulus-errors/` with the site's home address and theme folder, under the drop-ins' marker, stamp and retry rules. The card lists the copies, `paulus_error_htaccess_snippet()` points at them, and `paulus_remove_dropins()` deletes them with the folder. `errors/` stays as the copy for a site at the root.
- On a network whose main site had switched to another theme, no site wrote the drop-ins again, so they kept the old version for good. `paulus_dropins_writer()` lets one subsite write them while the main site runs another theme: the one with the lowest ID that runs Paulus (`paulus_dropins_first_theme_site()`), so two subsites never overwrite each other's addresses.
- `README.md` named version 2.66.3 in its install step; it names 2.77.6.
- `paulus_dropin_is_ours()` read a file it had not checked was readable, which raised a warning for an unreadable file in wp-content.

`content_version` stays at 2.77.3: no article changed.

## [2.77.5] - 2026-11-05

### Fixed
- On a network, switching the main site to another theme deleted the shared drop-ins while a subsite still ran Paulus. `paulus_remove_dropins()` now skips the removal when `paulus_dropins_in_use_elsewhere()` finds another site, whose `stylesheet` or `template` option names the theme. It reads the sites from `get_sites()` 500 at a time until the list runs out.
- On a network whose main site had already switched away, the last subsite to leave Paulus left the drop-ins behind. Whichever site is the last to run the theme now removes the theme's own files.
- When a sister theme's marked drop-in could not be replaced, the error pages card still read "Another file is there; left alone", since `paulus_dropin_state()` calls such a file `foreign`. `paulus_render_dropins_status()` now shows the saved `failed` for a `foreign` file that `paulus_dropin_is_replaceable()` accepts.

`content_version` stays at 2.77.3: no article changed.

## [2.77.4] - 2026-11-05

### Fixed
- `dropins/php-error.php` answered a real fatal as an update in progress (503, "Back shortly", Retry-After 120). It looked for `wp-includes/` in the file and the whole message, and the message carries the stack trace, which names `wp-includes/class-wp-hook.php` for any "Call to undefined function" raised through a hook. The check now reads the file and the first line of the message only, with its own " in /path:line" cut off. A fatal on `template_redirect` gets the 500 page. A missing core or theme file ("Failed opening required '.../wp-includes/...'") still gets the 503.
- Only the Abrahamic theme's leftover drop-ins could be replaced. `paulus_dropin_is_replaceable()` lets the installer write over any file a sister theme marked "Written by the ... theme; safe to delete". A file without such a mark is left alone, and a theme switch removes the same files as before.

### Added
- `errors/504.html` for a gateway timeout, in the same design as the 502 page, and an `ErrorDocument 504` line in the .htaccess snippet and the README.

`content_version` stays at 2.77.3: no article changed.

## [2.77.3] - 2026-11-05

### Fixed
- *What did Paul say about holy days?* (`journal-paul-on-holy-days.json`): "a journal on the three Abrahamic faiths" reads "a journal on the four Abrahamic faiths". The linked site treats Judaism, Christianity, Islam and Mandaeism. The article carries its new `md5`, the manifest records the 2.77.2 hash (`#r77.2`) in `prior_hashes`, and `content_version` is 2.77.3, so an unedited article takes the new text and an edited one is left alone.

## [2.77.2] - 2026-11-04

### Changed
- The front end no longer presents other sites as related to this one. Every link stays.
  - *The Islamic dilemma* (`islamic-dilemma.json`): the box at the end is headed "Further reading on the Islamic dilemma", in place of "The Islamic dilemma across the network". Its six links are unchanged.
  - *What did Paul say about holy days?* (`journal-paul-on-holy-days.json`): "the Journal of our sister site, Abrahamic Religions, takes up how it came to be set in December" reads "a journal on the three Abrahamic faiths takes up how it came to be set in December", with the link on the new words.
  - The `assets/css/theme.css` comment above `.paulus-network` no longer calls the box "Across the network".
- Both files carry their new `md5`. The manifest records the previous hashes (`#r77.1`) in `prior_hashes`, and `content_version` is 2.77.2, so an unedited article takes the new text on the next admin page load and an edited one is left alone.
- The author Person in the structured data is named "Mohd Elfie Nieshaem Juferi", with `url` `https://menj.bio`, whatever the visible Author option holds (`PAULUS_SCHEMA_AUTHOR_NAME`, `PAULUS_SCHEMA_AUTHOR_URL` in `inc/seo.php`). The addresses that were its `url` stay in `sameAs`, and `https://menj.bio` ends that list. Existing entries keep their order; stored options are untouched. It keeps its `@id`, which every article, Journal entry and the book reference, and under Rank Math it is still merged into one Person. Dale B. Martin's notes keep Martin as their author.
- Under Rank Math, the author Person it builds from the WordPress user takes the owner's name and `https://menj.bio` as its url (`paulus_schema_deepen_node()`), so the merged graph names one author.
- `assets/files.json` carries version 2.77.2, so the theme-image clean-up runs for this release.
- `tests/schema-graph-test.php` checks every graph: one author Person, its url and sameAs, every Article, ScholarlyArticle, BlogPosting and Book author pointing to it, and an author Person wherever such a node names an author.

## [2.77.1] - 2026-11-04

### Fixed
- **Install error pages** said "written again" whatever happened. `paulus_install_dropins()` now returns each file's result (written, kept or failed), saves it as `paulus_dropins_status`, and the handler adds `paulus_dropins=failed` when a file failed. The card then shows an error notice, and the file's row reads "Could not be written (wp-content not writable or source file unreadable)".
- On a multisite subsite the card hides the button and shows the network note the sister themes use, and the handler writes nothing there.
- A source file the theme could not read, or a wp-content it could not write, made every admin page try again. A failed attempt now sets the `paulus_dropins_retry` transient for an hour, and admin pages wait for it to lapse. The button always tries, and a full write clears the wait.
- `tests/error-pages-test.php`: the notices, the failed row, the subsite note and the hour wait.

## [2.77.0] - 2026-11-04

Error pages, checked against the brief for all eight themes. The three drop-ins, their stylesheet and the maintenance page were already written from `dropins/`, each from its own source. No option key, hook, shortcode or function was renamed or removed, and no page title changed except the database error page's.

### Added
- **Install error pages** at the foot of Theme Options, Content (`admin_post_paulus_install_dropins`, nonce and `edit_theme_options`, the capability the installer asks for). It writes the files at once (`paulus_install_dropins( true )`). The table beside it reads each file as not installed, installed, outdated or another file left alone (`paulus_dropin_state()`), and `paulus_dropin_text()` builds the text the installer writes, so both compare the same thing.
- `errors/403.html`, `500.html`, `502.html` and `503.html` for the web server's `ErrorDocument` lines, built from the maintenance markup by `bin/build-error-pages.php`. They link the theme's `fonts.css` and `error-page.css`. The `.htaccess` lines are under the button (`paulus_error_htaccess_snippet()`).
- `tests/error-pages-test.php`.

### Changed
- `db-error.php` is titled and headed "We cannot reach our database" (it read "Temporarily unavailable").
- All three drop-ins send `X-Robots-Tag: noindex` beside the robots meta tag.
- The 404 page sends `noindex, follow`, through `wp_robots` and Rank Math's robots filter.
- Each write goes through a temporary file without a PHP warning when `wp-content` is not writable.

### Kept
- The installer still runs on the first admin page after an update and still replaces copies the Abrahamic theme marked safe to delete, as before. Any other file is left alone.

## [2.76.0] - 2026-11-04

The owner's brief of 4 November: build four plugins into the theme where it lacks them. All four were already built in, at least in part, so this release fills the gaps. No option key, hook, shortcode or function was renamed or removed, and no page title changed.

### Already in the theme
- Social icons: profile addresses on Theme Options (`social_links`, one per line, the network read from the host), the footer row from `[paulus_footer_social]`, 45 marks in `assets/icons/social/` with the label as screen-reader text and the SVG hidden, a visible focus outline, 32-pixel targets, colours from the scheme variables. The licence and the Font Awesome credit are in `LICENSES.md` and `readme.txt`. Nothing added.
- Reading progress bar (`assets/js/reader.js`, Theme Options, Reading): on/off, colour, track colour, height, position, and articles, Journal entries and pages as separate switches. It is `aria-hidden`, painted from a passive scroll listener through `requestAnimationFrame`, and has no transition.
- Unlisted items (`inc/unlist.php`) and clean search addresses (`inc/search-permalinks.php`), with the Settings, Permalinks field and the 301.

### Added
- Unlisted items: an Unlisted column, a Quick Edit checkbox and a Bulk Edit choice (`assets/js/unlist-quick-edit.js`, loaded on post lists only), as in the plugin's 1.2.0. `paulus_unlist_set()` writes the list; the meta box save is now `paulus_unlist_save()`. Rank Math's `rank_math/sitemap/entry` drops an unlisted entry, and its exclusion list accepts a comma-separated string (`paulus_unlist_rank_math_exclude()`). Yoast's robots array is emptied on an unlisted item, as the plugin does.
- `paulus_search_pretty_url()` builds the clean address.

### Changed
- The search redirect puts the page number into the path: `/?s=paul&paged=2` goes to `/search/paul/page/2/`, where it went to `/search/paul/?paged=2`.
- The rewrite rules are flushed once when the theme version or the search base changes, from the marker `paulus_search_rewrite_built` (`version|base`). The 2.75 check, which read every saved rule on each admin page load, is gone; it covered the same case, a base the rules did not know.
- `paulus_progress_bar_shown()` returns false while Reading Progress Bar is active (`rp_show_it()`), so the page never shows two bars.
- Below 601 pixels the progress bar sits at the top of the window for signed-in editors, under the admin bar, which scrolls away there. It had kept 46 pixels from the top and left a gap.

### Fixed (CodeAnt review of #52)
- `paulus_unlist_set()` read the whole `unlist_posts` option and wrote it back, so two editors saving different items at once could lose one change. Each item's flag is now post meta `_paulus_unlisted` ("1" or "0"), and `paulus_unlist_rebuild()` writes the option from the flags, read fresh past the object cache. IDs the plugin stored without a flag stay listed until the item is listed here. The plugin still reads the same option.
- The search flush marker was written whatever the flush did. It is now written only when the saved rules hold a rule for the base (`paulus_search_rules_ready()`), so a failed flush is tried again on the next load.
- README said editors see everything. On the public site an unlisted item is hidden from signed-in editors too, as in the plugin, whose SQL filter runs on every front-end query; admin screens, editor REST requests and admin-sent AJAX see it. README now says so.
- The progress bar repaints when the page grows after load (lazy images, late fonts), through a `ResizeObserver` on the body, with a `load` listener where that is missing.

### Tests
- `tests/unlist-test.php`: list queries, single-item queries, `post__in`, editors and AJAX, the enable filter, adjacent links, page lists, both sitemaps, both robots filters, `paulus_unlist_set()`, a concurrent save to another item and the rebuild from flags.
- `tests/search-rewrite-test.php`: the clean address, encoding, page numbers, other query variables, empty searches, the base option, the flush marker, and a failed flush that is retried.

## [2.75.1] - 2026-11-04

A CodeAnt finding on the sister themes: Theme Options built every panel on every load. Here the Content panel ran `paulus_importer_panel()`, one `get_page_by_path()` per article and page of the manifest, whatever tab was open. No option key, hook or function was renamed or removed.

### Fixed
- `paulus_options_page()` builds the Content panel only on `?tab=content`. On other loads the panel holds an "Open the Content tab" link, and `admin.js` fetches the panel the first time the tab is shown, through the new `wp_ajax_paulus_importer_panel` action (`paulus_ajax_importer_panel()`), which checks `edit_theme_options` and the `paulus_importer_panel` nonce. The security reports were already fetched this way.
- A save returned to the first tab, since the fragment never reaches the server. `admin.js` writes the open tab into `_wp_http_referer` as `?tab=`, and the server opens that tab. Every settings field stays in its panel, so a save keeps the fields of the other tabs.
- The server printed `tabindex="-1"` on every tab but the first, here and on the Contextual Links screen. The scripts set the roving tabindex; arrow keys, Home and End are unchanged. Without JavaScript the panel named by `?tab=` shows.
- Without JavaScript the tab buttons do nothing, so `.no-js` rules in `admin.css` and `security.css` show every panel and the save button. The Content panel then shows its link to `?tab=content`.
- The Content placeholder gets `aria-busy` from `admin.js` when the fetch starts, so it is never left busy where the script or `fetch` is missing.
- `?tab[]=x` made `$_GET['tab']` an array, and `sanitize_key()` threw a TypeError on PHP 8. The read checks `is_string()` first.
- `assets/files.json` carries 2.75.1, so the image clean-up keeps working for this version.

## [2.75.0] - 2026-11-04

The owner's upgrade rules of 4 November, applied in priority order: security, stability, compatibility, performance, accessibility, maintainability. The theme folder keeps its name, by the owner's decision. Every option key, shortcode, block, handle and taxonomy is unchanged, and so is the schema markup. The audit and its exceptions are in the release report.

### Changed
- Theme Options is rebuilt to the owner's admin design system. Each tab is a card with an icon, a title and a note on what it holds; the field rows put the label left and the control right, and stack below 782 pixels. The form tables are gone. Every on-off setting is a switch (a checkbox with `role="switch"`). The three number settings are sliders that show their value as they move. The two progress-bar colours use the core `wp-color-picker`, side by side in a grid. The schemes and portraits stay as picture cards, now grouped as radio groups. The tabs take Home and End beside the arrow keys, scroll sideways on a narrow screen, and the panels can take focus. A footer links README, UPGRADING and Site Health. Field names, ids and the sanitiser are unchanged, so saving works as before. The CSS and JS stay in `assets/` and load on `appearance_page_paulus-options` only.
- The Contextual Links screen's tabs carry `aria-controls`, `aria-selected` and roving `tabindex`, answer the arrow keys, Home and End, and its two text boxes are named by their tabs.
- The footer badge is no longer a default. Its image came from another server on every page of a fresh install. `paulus_upgrade_2750()` writes the old badge into the options of any site the installer has run on and whose options lack the field. That includes a site with no options record at all. So the live footer does not change, and the 2.33.5 repair restores the same badge. A fresh install starts without it.
- The Lightbox2 counter, "Figure %1 of %2", is translatable. The settings now go to `lightbox-init.js` with `wp_localize_script()`, and it applies them. The inline `lightbox.option()` call is gone. It had made WordPress drop `defer` from Lightbox2, which now loads deferred again.

### Added
- `add_theme_support( 'title-tag' )` and `add_theme_support( 'automatic-feed-links' )`, and `load_child_theme_textdomain( 'paulus' )`, in `paulus_theme_setup()`.
- Unminified sources and licences beside the minified vendor files: `lightbox.js`, `lightbox.css` and `LICENSE` for Lightbox2 2.12.0, and `html2pdf.bundle.js`, `html2pdf.bundle.min.js.LICENSE.txt` and `html2pdf-LICENSE` for html2pdf.js 0.14.0. All come from the npm packages, whose minified files match the shipped ones byte for byte. `SCRIPT_DEBUG` serves the unminified Lightbox2.
- readme.txt has Features, Usage (one line per Theme Options tab), FAQ, Privacy and Upgrade Notice sections. The second Copyright section at its end is merged into the first.
- LICENSES.md names the source of each vendor file, and covers the social images, the screenshot and the Martin PDF.

## [2.74.0] - 2026-11-04

Two owner briefs from 4 November drove this release: the mobile-first theme audit and the WCAG 2.2 AA policy. Both were tested on a local copy at 9 widths, from 320 to 1280 pixels, with axe-core 4.10 and keyboard passes. The desktop layout at 1024 and 1280 measures the same as before.

### Fixed
- The skip link shows when it gets focus. The theme's `.screen-reader-text` set `clip: rect(0, 0, 0, 0)`, and WordPress's own focus rule clears `clip-path` only, so a keyboard user tabbed onto a link nobody could see (WCAG 2.4.7).
- Running text outside the article prose holds 16px on phones. The Medium preset shrank to 14px at 320 pixels. From 750 pixels up the preset is larger than 16px already, so nothing changes there.
- The menu button on phones and tablets has a 44px tap area. It was 28px. An empty layer 8px wider on each side takes the taps, so the header row stays where it was; the close button in the open menu gets the same.
- One banner and one contentinfo landmark per page. The article hero panel was a top-level `<header>`, and the footer part put a second `<footer>` inside the template part's own. Both are now `<div>`s with the same classes.
- The hero illustration carries its alt text. `paulus_sc_page_hero()` forced `alt=""`, so the portrait, the decayed saint, the dunce and the horned figures went unannounced. The alt now comes from the media library, which the importer fills from `content/images.json`. The illustrations themselves are unchanged.
- The Lightbox2 viewer names its close control ("Close"), gives the large image the thumbnail's alt text, and puts focus on the close control when it opens. Lightbox2 had left focus on its overlay, outside the dialog. Its controls show a focus outline; the library set `outline: 0`.
- In the viewer, Previous and Next keep focus when they change the image. Lightbox2 puts focus on its overlay after every image, and 2.74.0 first sent it to Close each time. Now only the opening goes to Close. Enter and Space work on Previous and Next too; Lightbox2 draws them as links with no address, so those keys did nothing.
- The viewer's "Close" label is translatable. `functions.php` passes it to the script with `wp_localize_script()` and `__( 'Close', 'paulus' )`.
- The arrow keys turn images in the viewer again. The Journal's keyboard shortcut checked whether the viewer was open with `offsetParent`, which is always null for Lightbox2's fixed box, so ArrowRight left the page for the next entry.
- Paired charts hatch the earlier series. 2010 and 2050 had differed by shade alone (WCAG 1.4.1).
- In the ochre scheme the Greek word in the hero panel reads at 4.5:1. It measured 4.34:1.

## [2.73.1] - 2026-11-04

### Fixed
- `isAccessibleForFree` is a real boolean on every node of Rank Math's graph, nested ones too. Rank Math sends "1", and the Schema Markup Validator flagged it as INVALID_BOOLEAN on the Article and ScholarlyArticle nodes. The theme's own `true` never reached them, since `paulus_node_default()` fills only missing keys. Now "1", 1, "true" and "yes" become `true`; "0", 0, "false", "no" and "" become `false`.
- `sameAs` keeps only http and https addresses. The live Person node held the plain text "Mohd Elfie Nieshaem Juferi", and the validator gave TYPE_CONVERSION_FAILED. `paulus_same_as()` drops anything `paulus_is_http_url()` rejects, and the last pass over Rank Math's graph applies it to every `sameAs`, its own Person and Organization nodes included. A list left empty is removed.
- `tests/schema-graph-test.php` feeds a stand-in Rank Math graph with both faults through the filter, and walks ten rendered pages for any `sameAs` that is not a URL or any `isAccessibleForFree` that is not a boolean.

## [2.73.0] - 2026-11-03

### Added
- Five Journal entries, from the owner's approved plan. Two are backdated and publish on the next sync: *Paul and Apollos: the rival at Corinth* (18 October) and *Lystra: the day Paul was taken for Hermes* (25 October). Three wait as scheduled entries until their day: *Days, months and seasons: what Paul said of holy days* (29 November, Advent Sunday), *Did Paul ever reach Spain?* (13 December) and *Phoebe, Prisca, Junia: the women Paul greeted* (27 December). Each is a `journal` item in `content/manifest.json` with its text in `content/articles/journal-*.json`, a `seo_title` within 32 characters and a description within 130. Content version 2.73.0.
- The two backdated entries sit between 10 October and 1 November, so *Did Paul ever meet Jesus?* now has *Paul and Apollos* as its newer entry, and *Was Paul a Pharisee or a Sadducee?* has *Lystra* as its older one. `[paulus_journal_nav]` takes both from the post dates.

### Notes
- ESV count. Counting every verse cited on the 27 pages that carry the Crossway notice, as if each were quoted, gives 398 distinct verses before this release and 414 after it. The real count of quoted verses is lower. Of the new entries only the Lystra entry quotes the ESV, and only Acts 14:15, which the site already quoted. The other four cite scripture by reference and carry no Crossway notice. The ESV API was not reachable from the build, so no new ESV wording was added.
- The holy-days entry links the Abrahamic Religions Journal, since its Christmas post is not due until 20 December. Point the link at that post once it is live.

## [2.72.0] - 2026-11-03

### Added
- Pixel icons from the owner: an arrow after the Next label at the foot of an article, and an envelope beside the publisher's email address on the book page (`assets/images/`, styled in `assets/css/theme.css`, listed in `assets/files.json`). Each is animated WebP drawn at its own pixel size, for decoration only; the link text is unchanged. Readers who ask for reduced motion see a still first frame. The arrow also shows on the Journal's "Newer entry" link, which works as the same next link. The icon gaps use logical margins, so they sit on the right side in right-to-left text.

### Fixed
- `assets/files.json` names version 2.72.0 again. It had stayed at 2.63.3, so the image clean-up, which acts only when the list matches the running version, removed nothing. The list matches every image in the three folders.

## [2.71.0] - 2026-11-03

### Added
- **Scripture as chapters of the Bible.** Each scripture block, its English `Quotation` and its Greek, is `isPartOf` the `Chapter` its footnote names (Romans 11). The chapter is part of its book and of `The Bible`. Romans, Acts and the letters keep the site's own entity nodes; other books get a `Book` of their own. The English quotation is `translationOfWork` the Greek. A footnote that opens with a Bible reference names its chapter, and every footnote `citation` has a `name`. Free text is never parsed for references: only the footnote a block links.
- **Charts as images.** Each `[paulus_chart]` is an `ImageObject` (`#chart-<id>-image`) as well as a `Dataset`: the site's own drawing, `about` the dataset, with its credit, holder, notice, licence and licence page.
- **Article details.** `dateCreated`, `license`, `audience`, `abstract` (the standfirst), `accessMode`, `accessModeSufficient`, `accessibilityFeature` and `associatedMedia` (the figures and charts in the body). An essay among the pages with no article node of its own carries its quotations and footnotes on its page node.
- **Series nodes.** Each series is a `CreativeWorkSeries` with its own `@id` and its parts in order. The articles point to it.
- **Image files.** Every figure and every bundled or uploaded illustration has `encodingFormat`, and `width` and `height` from `assets/images/sizes.json`. The horned illustrations of Paul are marked like every other image. A figure under a licence other than public domain carries `copyrightNotice` and `copyrightHolder`.
- **Page kinds on Rank Math's graph.** Sections, the Journal and its periods are `CollectionPage` and search is `SearchResultsPage`, as on the theme's own graph. A page with a featured image names it as `primaryImageOfPage`, and every page with the page hero carries `speakable`.
- `tests/schema-graph-test.php` renders sample pages with stubbed WordPress functions, on the theme's graph and through Rank Math's filter. It checks one graph per page, that the JSON parses, that each top-level `@id` is unique, the required properties and each piece above. Given the schema.org vocabulary file as its argument, it checks that the new types and properties exist there.

### Fixed
- A Journal entry on the theme's own graph is part of the `Blog`. Its node already named the website, so the Blog was never added.
- Tag archives and plain date archives carry no `speakable`. `paulus_sc_page_hero()` shows no hero there, so the selectors named nothing on the page.
- A featured image registered as a figure (a painting) now gets `encodingFormat`, `width` and `height` along with its credit. The early return skipped them.
- The parts of a series name each article by the fragment the graph uses: `#richSnippet` under Rank Math, `#article` on the theme's graph. The old `#article` links under Rank Math pointed at no node.
- An uploaded image under `/wp-content/uploads/` takes its `width` and `height` from the attachment's metadata, through `attachment_url_to_postid()` and `wp_get_attachment_metadata()`.
- `tests/schema-graph-test.php` now checks references into page addresses as well. A reference into the page itself must resolve, and one into another page must use a fragment this graph uses. The credit check for the horned illustration now needs a `creditText` on the image node that holds `paul-horned-stone.avif`. Any AVIF in the graph used to pass it.

## [2.70.0] - 2026-11-03

### Changed
- **The 2023 edition moves** from `/appendices/the-2023-edition/` to `/appendices/the-first-edition/`. The owner ruled on 2026-11-03 that no address carries a verse number, a count or a year. The title, heading and description keep "2023". The manifest entry carries `was_slug`, so the structure sync renames the page in place, with its ID, text and edits. The Journal entry on how the site began links the new address, and its old text joins `prior_hashes`, so an unedited copy takes the new link. The `Book` node in the schema follows the new slug. Content version 2.70.0.
- **`inc/data/network-links.json`** takes the current addresses on every sister site and is the same file in all seven themes again: `/journal/prophet-like-moses/` on Abrahamic Religions, the Best of Islam articles without counts in their addresses, `/articles/sword-verse-jizya/` on Compelling Evidence, `/rebuttals/quran-wife-beating-verse-in-context/` on murtadd.org and the injil.help paths from its 3.11.0.

### Added
- **301s for renamed addresses**, in the new `inc/renamed.php`. Every manifest entry with a `was_slug` answers its old address with a permanent redirect to the post's permalink: the 2023 edition, `/site-map/` (now `/sitemap/`) and `/the-witnesses/from-ibn-hazm-to-al-faruqi/` (now `ibn-hazm-and-al-thalabi`). The redirect reads the manifest, never WordPress's old-slug note, which the sync still removes, so it holds through later syncs. It runs only on a 404.
- `tests/renamed-test.php` checks that the old paths resolve, that no live slug carries a digit and that no renamed slug is still live.

### Fixed
- The Journal entry on how the site began carries the MD5 of its new text. With the old one, `paulus_content_file()` rejected the file, so an existing site kept the old link and a new install had no entry text.
- A renamed article redirects only from its whole old path, `/<part>/<old slug>/` under the theme's permalink structure. An unrelated 404 that ends in an old slug stays a 404. A structure with any other tag redirects nothing. Journal entries match `/journal/<year>/<month>/<old slug>/` and are looked up as Journal entries.
- `tests/renamed-test.php` compares whole paths when it checks that no old address is still live, so a page slug reused under another parent passes. It also checks three paths that end in the old article slug and must not redirect.

## [2.69.0] - 2026-11-03

- The image sitemap reads `[paulus_figure]` the way WordPress parses shortcodes, so attribute order and quoting no longer matter, and it reads entries in batches of 200 so none is left out.

### Changed
- **All schema.org markup stays.** The owner keeps every type, whether Google Search supports it or not, for generative, answer and AI search (GEO, AEO, AIO), as decided on 2026-11-03. FAQPage on the Answers, Questions and front pages, the chronology's `Event` nodes, the study guide's `Quiz`, the Pew `Dataset`s, the glossary's `DefinedTermSet`, the `ItemList`s, the `WPHeader`, `WPFooter`, `WPSideBar` and `SiteNavigationElement` nodes, `speakable` and the WebSite `SearchAction` are all as in 2.68.0.
- **The Book's `offers`** appears only when the price in Theme Options holds a number above zero.
- **Seventeen descriptions** that ran past 130 characters, and so were cut mid-sentence, are rewritten to end on a full stop within the limit: `the-man`, eight articles, four Journal entries and `paul-at-a-glance`, `chronology`, `glossary`, `sources` and `paul-in-the-churches`. The old texts are in `prior_meta`, so copies on live sites that still hold them take the new ones. Content version 2.69.0.

### Added
- **An image sitemap at `/sitemap-images.xml`**, named in robots.txt: every published article, Journal entry and page with its featured image and its `[paulus_figure]` photographs. With Rank Math or Yoast SEO active the theme serves none, since their sitemaps carry the images.

## [2.68.0] - 2026-11-02

### Changed
- **Writing-style pass over every article** (`content/articles/`, 27 files), to the owner's style (anti-ai-writing-style, v2). Two contractions in the Answers headings are spelled out ("Does the Bible not say", "Does the Book of Acts not confirm"). Banned words give way to plain ones: "stood as", "served as" and "offers a" become "was" and "gives"; "aligned with" becomes "allied with", "fitted to" or "agrees with"; "pioneered" becomes "was the first to"; "surpassing" becomes "overtaking"; "elevation", "redefined", "rich in", "nobody", "the turning point" and "it is worth" are rewritten. Seventeen sentences that denied one framing before stating another now state the claim alone, among them "more than a spiritual transformation" in *The persecutor and his guilt*, "more than a controversial figure" in *Ego, epilepsy and narcissism* and "He is not the one being prayed to" in *The prayer Jesus taught*. No fact, figure, citation, footnote or link changed.
- Left as written: quotations, scripture, hadith, the titles of cited books, the archive of Dale B. Martin's notes, and the 2023 preface and chapter in *The 2023 edition*, which stay as the owner published them. Literal uses stay too: Paul's missionary journeys, the tapestry cartoons of Raphael, a desert landscape, the rich young man.
- Content version 2.68.0, with the earlier hash of each changed file in `prior_hashes` (`#r68.0`), so unedited copies on live sites refresh.

## [2.67.6] - 2026-11-01

### Fixed
- **Security review, second pass** (`inc/security.php`, `inc/security-detector.php`, `assets/js/security.js`, `inc/importer.php`, `tests/security-detector-test.php`). The spam gate exempts a post only when it carries the `_paulus_seed` marker or is saved by the theme's own seeding run (`paulus_run_install()`, now wrapped by `paulus_sec_seed_run()`, which also marks the starter items it finds); a title or slug alone no longer exempts, so a new post on a deleted starter slug is checked. Private posts are flagged but never changed to pending. WP-CLI counts as publishing from outside the editor. Past-day tally rows are deleted only if their value is unchanged since it was read, and the counts keep thirty days including today. Failed logins older than 24 hours are left out of the notice and the report, and a count whose first failure is over a day old starts again. Trashed spam reached as `/?p=ID` answers 410. The gambling patterns carry the `i` flag, so uppercase Cyrillic matches without mbstring. The "Move selected to Trash" button stays disabled while a scan or trash run is going. The reports load through AJAX when the Security tab is first shown. The detector self-test fails when the manifest or a content file is missing or not valid JSON.

## [2.67.5] - 2026-11-01

### Fixed
- **Security review** (`inc/security.php`). Blocked XML-RPC requests and other attack counters now add one atomic row per key and day instead of rewriting the whole counts option on every hit; `paulus_sec_counts()` folds past days into `paulus_security_counts` when the notice or the Security tab reads it. The spam gate skips posts being moved to the Trash, so trashing no longer logs a "flagged-draft". The .htaccess state reads "unavailable" when `insert_with_markers()` fails instead of claiming the block was written.

## [2.67.4] - 2026-11-01

### Changed
- **The dashboard panel "Errors and maintenance" is redesigned** (`inc/watch.php`, `assets/css/watch.css`). Before, it was a run of paragraphs and one long list of raw log lines. Now it has a status strip (maintenance mode, the web-server safety net, the error pages, each with a coloured dot), then "Visitors, last 14 days", then "Server log, last 7 days" with three figures (entries, fatal, need a look) and the log gathered into findings. Each finding has a count, a plain title, where it came from and when it last happened, what it means and what to do, and the raw log lines behind a "Show the log lines" toggle. Findings that need a look come first, unrecognised messages next, upload mishaps after, and the harmless kinds are folded under "Background noise". The styles are in their own stylesheet, loaded only on the dashboard, and the accent follows the colour scheme chosen in Theme Options.
- **Related log lines are merged.** The 175 Rank Math Analytics table errors (two different messages) are one finding, and the four bot fatals are one finding of 16 hits marked harmless, where before they ran to six items. Which kind a line is comes from the raw line when it is first read, because grouping blanks the quoted values (the table name) that identify it.
- The text explaining a known message moved to `inc/watch-report.php` (`paulus_error_hint_info()`), with a title and a level for each. `paulus_error_hint()` still returns the text, so the fatal-error email is unchanged.

### Added
- `tests/watch-report-test.php` checks the grouping against the messages the live site showed on 1 November 2026. Run `php tests/watch-report-test.php`.

## [2.67.3] - 2026-11-01

### Changed
- **Stage 3 of the move to the ESV.** Nine more pages now quote the English Standard Version: *Was Paul the founder of Christianity?*, *The measure*, *Five hundred witnesses and an angel of light* (Revelation or borrowing), *The failed prophet*, *The Damascus road*, *Borrowings from the rabbis*, *Modern voices, from al-Kairanawī to Akhtar*, *Paul at a glance* (its five quoted sentences and the line that named the King James Version) and the Journal entry "Did Paul ever meet Jesus?". Scripture blocks were rebuilt verse by verse from the ESV API, with footnotes reading "(ESV)" (the Deuteronomy block, which has no Greek, included). Quotations in the text and in the picture captions were replaced by hand and checked word for word against the ESV text. Each page ends with the Crossway notice.
- **A change of sense, in the Journal entry.** The ESV renders Acts 22:9 as the companions who "saw the light but did not understand the voice", where the King James Version has them not hearing it. The entry now says "do not understand the voice" instead of "do not hear the voice", since the ESV does not support the stronger claim. *The three accounts compared* turns on the same verse and will need the same care when it is converted.
- Left as their authors wrote them: the Exodus phrases inside the translated rabbinic commentary in *Borrowings from the rabbis*, and the quoted sayings of modern writers.
- Each edited page's previous hash is in `prior_hashes` (`#r67.3`). Content version 2.67.3.

## [2.67.2] - 2026-11-01

### Changed
- **Stage 2 of the move to the ESV.** Seven more articles now quote the English Standard Version: *The Jerusalem Council* (Paul against the disciples), *An epistle to the churches of Paul*, *Why Luke does not know Paul's letters*, *An invitation to the Christian reader*, *Paul and the New Testament*, *The religion of Paul today* and *How did Paul die?*. Scripture blocks were rebuilt verse by verse from the ESV API; the quotations in the running text and the footnote glosses on Mark's Aramaic words were replaced by hand and checked word for word against the ESV text. Each page ends with the Crossway notice and its footnotes read "(ESV)".
- In *Paul and the New Testament* the spelling follows the ESV: "Eloi, Eloi, lema sabachthani".
- The short phrases that Bishop Spong and the ancient writers are quoted as saying (in *The religion of Paul today* and *How did Paul die?*) are left as their authors wrote them.
- **Captions.** The picture captions added in 2.66.4 to 2.66.7 quoted the King James Version. In every article converted so far, the captions now quote the ESV as well, so no converted article mixes the two: *A psychological portrait of Paul* (Romans 7:19), *The gospels and the new covenant* (Luke 22:20), *Typology* (Colossians 2:17), *The Jerusalem Council* (Galatians 2:11) and *An epistle to the churches of Paul* (Galatians 6:11; 2 Corinthians 3:2). Captions in articles not yet converted stay in the KJV until their turn.
- Each edited article's previous hash is in `prior_hashes` (`#r67.2`). Content version 2.67.2.

## [2.67.1] - 2026-11-01

### Changed
- **Stage 1 of the move to the ESV.** Six articles now quote the English Standard Version beneath the Greek instead of the King James Version: *The verdict*, *The persecutor and his guilt* (A psychological portrait of Paul), *The gospels and the new covenant*, *Typology*, *The fruit at Corinth* and *Adapting the message to the pagans*. Each scripture block was rebuilt verse by verse from the ESV API and its footnote now reads "(SBLGNT; ESV)". Quotations in the running text were replaced by hand and checked word for word against the ESV text: the Romans 5:14, Galatians 4:26, 1 Corinthians 10:4 and 5:7 fragments in *Typology*, the 1 Corinthians 5:1 phrase in *The fruit at Corinth*, and the fourteen Jesus-and-Paul pairs in the table of *Adapting the message to the pagans*. In *The fruit at Corinth* "puffed up", the King James word, becomes "arrogant", the ESV word. Each converted page ends with the Crossway notice.
- A passage that begins or ends inside a speech keeps its single opening or closing mark, as an excerpt does (Matthew 24:4–5 in *The verdict*).
- Each edited article's 2.67.0 hash is in `prior_hashes` (`#r67.1`), so unedited copies refresh and hand edits stay. Content version 2.67.1.
- The remaining articles still quote the King James Version, as the Sources page says, and move across in later stages.

## [2.67.0] - 2026-11-01

### Added
- **The ESV is the standard English translation.** The Sources page declares it (the introduction, the Scripture list and the full Crossway notice), the README records the rule, and every Journal entry quotes it. Articles written earlier keep the King James Version beneath the Greek until they are converted in stages; the Sources page says so. The ESV text was taken from the ESV API (api.esv.org) and every quotation was checked word for word against it.
- `[paulus_esv_notice]` (`inc/shortcodes.php`) prints Crossway's required notice, in one place, under every page that quotes the ESV, with a small style in `assets/css/theme.css`.
- Three Journal entries, with dates set so WordPress holds each as scheduled until its day: "Paul in prison: Philippi, Caesarea and Rome" (8 November 2026), "What did Paul never say about ʿĪsā?" (22 November) and "Did Paul really study under Gamaliel?" (6 December). Each links to six or more existing pages, has four questions readers ask and three photographs (nine in all, from Pexels) with a caption tying each to a verse.

### Changed
- "Was Paul a Pharisee or a Sadducee?" now quotes the ESV instead of the King James Version, with its 2.66.8 hash in `prior_hashes` (`#r67.0`) so an unedited copy refreshes.
- `[paulus_link]` now resolves Journal entries, so one entry can link to another. A link to an entry that is still scheduled or in draft shows its title as plain text instead of a dead address.
- Content version 2.67.0, with the earlier Sources hash in `prior_hashes` (`#r67.0`).

### Notes
- Crossway allows up to 500 verses of the ESV without written permission, never half of one book and never 25% or more of a work, and forbids quoting the ESV in material released under a Creative Commons licence. Converting the existing articles (about a thousand scripture references) needs Crossway's written permission or a licence first. The API application is registered for "Social media", which may not cover a website; confirm the terms before the conversion.

## [2.66.8] - 2026-11-01

### Added
- A Journal entry, "Was Paul a Pharisee or a Sadducee?" (`journal-paul-pharisee-or-sadducee.json`, about 1,060 words, 14 footnotes, four questions readers ask), answering a group of searches the site had no page for. It sets Paul's own claim to the name (Philippians 3:5; Acts 23:6; 26:5) beside the fact that he worked for the Sadducee high priest (Acts 5:17; 9:1–2), with the Pharisee Gamaliel's counsel of restraint between them (Acts 5:34–39). All verses are in the KJV; Josephus is cited by the section numbers of the Whiston text at Lexundria (Antiquities 13.297 and 18.12–17; Jewish War 2.162–166). Three Pexels photographs (the Qumran caves, ancient theatre seating and a rock-cut tomb) are registered in `content/images.json`. Search title "Paul: Pharisee or Sadducee?" (27 characters, within the 32 the page-title rule allows).
- Content version 2.66.8. The entry is made once, on the first sync after the update, dated 1 November 2026; an entry the owner edits or deletes is not made again.

## [2.66.7] - 2026-11-01

### Added
- Ten photographs as inline figures in eight articles: two each in At the crossroads of the message and An epistle to the churches of Paul, and one each in Saul the persecutor, The citizenship and the appeal to Caesar, A psychological portrait of Paul, The fruit at Corinth, The letters of a man (`c05-the-letters-of-a-man.json`) and Borrowings from the rabbis. All from Pexels (Pexels License); each caption ties the picture to a verse or to the article's argument, and none shows a person. Dale B. Martin's page and Chronology keep their single figure: their text sits wholly in quotation blocks or a list, where a figure cannot go.
- Content version 2.66.7, with each edited article's 2.66.6 hash in `prior_hashes` (`#r66.7`).

## [2.66.6] - 2026-10-31

### Added
- Nineteen photographs as inline figures in ten articles that had one: Tarsus and a persona for every audience, The Damascus road (one, since the text is nearly all quotation), Women, slaves and Caesar, By their fruits, Them which say they are apostles, The Gospels and the new covenant, Typology, James the brother, From Khushaysh to al-Shahrastani, and Ibn Ḥazm and al-Thaʿlabī. All from Pexels (Pexels License); each caption ties the picture to a verse or to the article's argument, and none shows a person.
- Content version 2.66.6, with each edited article's 2.66.5 hash in `prior_hashes` (`#r66.6`).

## [2.66.5] - 2026-10-31

### Added
- Twenty photographs as inline figures, two more in each of ten articles that had one: What the Romans saw, Who was Paul of Tarsus?, A self-appointed apostle, The three accounts compared, Ego, epilepsy and narcissism, The Tanakh rewritten, The character of Paul, Paul against the disciples, The purse, and Seven doctrines: the law and the covenant. All from Pexels (Pexels License); each caption ties the picture to a verse or to the article's argument, and none shows a person. A figure goes only after a paragraph outside any quotation, list or footnote block, and clear of another figure.
- Content version 2.66.5, with each edited article's 2.66.4 hash in `prior_hashes` (`#r66.5`).

## [2.66.4] - 2026-10-31

### Added
- Twenty-five photographs as inline figures in ten more articles: three each in The flesh, Letters that contradict themselves (`c06-owning-the-new-testament-2.json`), Why Luke does not know Paul's letters, The hostile witnesses and Curses for dissenters (`c03-a-self-appointed-apostle-2.json`), and two more each in The failed prophet, Seven doctrines, The first witnesses, The Qurʾān as witness (`c15-the-quran-as-witness.json`) and Revelation or borrowing (`c07-witnesses-and-angels.json`). All from Pexels (Pexels License); each caption ties the picture to a verse or to the article's argument, and the alt text is the photograph's own description. A figure goes only after a paragraph outside any quotation, list or footnote block, and never within 700 characters of another figure.
- Content version 2.66.4, with each edited article's 2.66.3 hash in `prior_hashes` (`#r66.4`).

## [2.66.3] - 2026-10-31

### Changed
- The branches combined into one: `claude/funny-archimedes-88woqj` (which already held the Security tab, the contextual links, the passage in The measure and sixty new photographs as 2.66.0 to 2.66.2) brought level with `main`'s 2.65.7. No new feature: the merge keeps both histories, takes the article of The measure with its three photographs, and moves the versions on to 2.66.3.
- Content version 2.66.3. Every shipped text that changed between 2.65.7 and 2.66.3 has its 2.65.7 hash in `prior_hashes` (`#r66.3`), so a site still on 2.65.7 refreshes the unedited copies and keeps hand edits.

## [2.66.2] - 2026-10-31

### Added
- Thirty photographs, three inline figures in each of ten more articles: The Roman, Was Paul married?, The parting with Barnabas (`c04-the-jerusalem-council-2.json`), Paul's own titles (`c10-no-prophet-between-2.json`), Suffering that atones (`c07-borrowings-from-the-rabbis-2.json`), Justification by faith (`c06-the-gospels-and-the-new-covenant-2.json`), Twisting the Scriptures, The Injil and the letters (`c15-the-quran-as-witness-2.json`), Lord before the Spirit (`c07-witnesses-and-angels-2.json`) and The measure. All from Pexels (Pexels License); the alt text is the photograph's own description, the caption ties it to a verse or to the argument, and none shows a person. Where an article has no headings a figure goes only after a paragraph outside any quotation, list or footnote block and before another paragraph.
- Content version 2.66.2, with each edited article's 2.66.1 hash in `prior_hashes` (`#r66.2`).

## [2.66.1] - 2026-10-31

### Added
- Thirty photographs, three inline figures in each of ten articles that had none: Paul's missionary journeys, The apostle to the Gentiles, Saul in the Bible, The meaning of the name Paul, The Islamic dilemma, The Greek body and the Jewish bed (`c05-the-letters-of-a-man-2.json`), Original sin, ʿĪsā in his own words, The prayer ʿĪsā taught and An invitation to the Christian reader. Each is placed after the first paragraph under a heading, never beside one, with a caption that names the place or the verse it recalls, alt text describing the picture, and a credit line (author, licence, source) from `content/images.json`. Chosen from Wikimedia Commons (CC BY, CC BY-SA, public domain), Pexels and Pixabay; none shows a prophet, a saint or any figure meant for devotion (`FARUQI.md`, "Design and art"). Stored as AVIF at up to 1,400 pixels with a 720-pixel copy, in `assets/images/church/`.

### Changed
- Every image the theme ships is AVIF or WebP (the lightbox library's own icons excepted). Link previews (`assets/social/<slug>.webp`, quality 78), the honorific masks, the publisher logo, the site icon and `screenshot.webp` move from JPEG and PNG to WebP; the code and CSS that named the old files follow. Some link-preview crawlers read WebP less reliably than JPEG, so check a shared link after updating.
- Content version 2.66.1, with the 2.66.0 hash of each edited article in `prior_hashes` (`#r66.1`), so unedited copies refresh and hand edits stay.

## [2.66.0 content] - 2026-10-31

### Changed
- *The measure* gains a short methodological passage paraphrasing al Faruqi's foreword to Akbar S. Ahmed's *Toward Islamic Anthropology* (consistency, evidence, moral responsibility, openness to correction), with a source note; footnotes renumbered in reading order. Merged from `codex/faruqi-methodology-2.65.5`. Content version 2.66.0, with the previous hash in `prior_hashes` (`#r66.0`), so unedited copies refresh and hand edits stay.

## [2.66.0] - 2026-10-31

### Added
- A Security tab on Theme Options (`inc/security.php`, `inc/security-detector.php`, `assets/js/security.js`, `assets/css/security.css`), merged from `claude/cool-lovelace-qwhkqo` (written as 2.65.0 there): XML-RPC off, REST changes only from a cookie session with a valid nonce, a spam gate that holds gambling spam and remote posts as Pending, a spam scan with a move to the trash, 410 Gone for removed spam, and reports. Switches `sec_xmlrpc_off`, `sec_rest_lock`, `sec_spam_gate`, `sec_gone`, all on by default; `PAULUS_SECURITY_LOCK` in `wp-config.php` turns the locks off. Shipped content is identified from `content/manifest.json`. `php tests/security-detector-test.php` checks the detector.
- Neutral in-content contextual links (`inc/contextual-links.php`, with admin CSS and JS), merged from `claude/stoic-wozniak-cxgu25`.

## [2.65.7] - 2026-10-31

### Changed
- Added a short methodological passage to "The measure", paraphrasing Isma'il Raji al Faruqi's foreword to Akbar S. Ahmed's *Toward Islamic Anthropology*: consistency, evidence, moral responsibility and openness to correction. The new source note identifies the foreword's author and opening paragraphs; existing footnotes are renumbered in reading order. The paraphrase was checked against the foreword's text (internal coherence, correspondence with reality, enhancement of human life and morality; bending to valid evidence with humility; no claim to the finality that belongs to revelation).
- Content version 2.65.7, with the 2.65.6 hash of the article in `prior_hashes` (`#r65.7`), so unedited copies refresh and hand edits are kept. Brought up to date from the owner's pull request menj/paulus#32, which claimed version 2.65.5 and conflicted with the manifest of 2.65.6; the article text is the owner's, unchanged.
- The installation step in `README.md` names the current version.


## [2.65.6] - 2026-10-30

### Added
- A photograph as the featured image of each page added in 2.65.0, chosen so that none shows a prophet, a saint or any figure meant for devotion (`FARUQI.md`, "Design and art"). Each is cropped square at 1024 pixels, in AVIF with a JPEG copy for link previews, and recorded in `content/images.json` (label, alt text, and a figure entry for its credit), `assets/images/sizes.json` and `assets/files.json`:
  - `photo-newborn-hand` for Original sin: a baby's hand gripping an adult's finger, black and white (Alexander Grigorian, Pexels). The fiṭrah and the child born innocent.
  - `photo-carpenters-tools` for Who is Christ?: an old cabinet of hand planes and chisels (hrohmann, Pixabay). The trade ʿĪsā is named for in Mark 6:3.
  - `photo-dawn-tree` for The prayer ʿĪsā taught: a lone tree in morning mist (Thomas P, Pexels). "A solitary place" at dawn (Mark 1:35).
  - `photo-open-doorway` for An invitation to the Christian reader: an open door onto a sunlit courtyard (travelers_tw, Pexels). The open door of *tawbah*.
- `LICENSES.md` lists the Pexels and Pixabay licences.

### Changed
- Content version 2.65.6. The sync swaps each page's featured image where the theme installed the one it holds; an image chosen by hand is kept.

## [2.65.5] - 2026-10-30

### Changed
- A coverage check (TF*IDF over 80 items) found three articles silent on their own subject term, so each gets a short addition, a phrase in two and one sentence in the third, and no fact changes: *Tarsus, and a persona for every audience* names Tarsus as "the city the Bible gives as his own (Acts 21:39)"; *The failed prophet* adds "Was Paul a prophet? His own prediction is the test."; *No prophet between me and ʿĪsā ibn Maryam* reads "the authoritative view of Paul in Islam", so that "Islam" appears as its keyword does. Adapted from the coverage commit of the earlier branch `claude/cool-lovelace-qwhkqo` (menj/paulus#23), rebased onto the JSON manifest and the current content version.
- Content version 2.65.5, with the 2.65.4 hashes of the three edited files in `prior_hashes` (`#r65.5`), so unedited copies refresh on update.

## [2.65.4] - 2026-10-30

### Changed
- Three of the pages added in 2.65.0 draw on Isma'il R. al Faruqi's *Christian Ethics* (McGill University Press, 1967), only where it treats Paul or what followed from him, with quotations checked against the supplied transcription and page numbers taken from the printed pagination (scan page minus 13, matching the pages the site already cites):
  - `/an-invitation-to-christians/`: the Apostolic Fathers on the newborn child (p. 207), the synoptic Gospels and the doctrine of inherited sin (p. 203), Paul's idea "dormant" until Augustine (p. 208), the faith of ʿĪsā as the surviving "cornerstone" (p. 310), and a new section, "A brother in the same cause", from the Epilogue (pp. 312–313) and Hendrik Kraemer's preface (p. ix). Its "Talk to a Muslim" step now links the author's YouTube channel, [The Muslim Apologist](https://www.youtube.com/@TheMuslimApologist).
  - `/original-sin/`: a new section, "How the doctrine grew: Genesis, Paul and Augustine" (pp. 201–208), conceding al Faruqi's point that Paul's letters do not directly teach an original guilt, and the Qurʾān's Ādam as "the father of the Prophets" (p. 202).
  - `/jesus-in-his-own-words/`: Luke's "son of God" for Ādam set against Paul's "image of the invisible God" for ʿĪsā (p. 158; Luke 3:38), and, from al Faruqi's *Divine Transcendence and Its Expression* (ABIM, 1983), his judgement that Paul misread the disciples' "Lord" and, with John, made "sonship" metaphysical. That transcription carries no page numbers, so the note cites part II, section C.1.
- The author's YouTube channel is linked at https://www.youtube.com/@TheMuslimApologist everywhere: the `author_youtube` default and the link in the default author note (`inc/defaults.php`), the About the author page (its 2.65.1 hash in `prior_hashes`, `#r65.4`) and the invitation page. A one-time upgrade (`paulus_upgrade_2654()` in `functions.php`) moves a site's saved channel field and author-note link to the new address where they still hold an address the theme shipped; an address the owner entered is kept.
- Content version 2.65.4, with the 2.65.1 hashes of the three edited files in `prior_hashes` (`#r65.4`), so unedited copies refresh on update.

## [2.65.3] - 2026-10-30

### Changed
- The footer column "The message of ʿĪsā" and the Sitemap group "The message of ʿĪsā, without Paul" are renamed "The Precedent", a short name in the case-file register of the other footer headings: what ʿĪsā taught before Paul (`inc/structure.php`, `inc/seo.php`).
- "The case" reads "The Case" in the footer and as the Sitemap's heading, in the title case of The Verdict and The Precedent.

## [2.65.2] - 2026-10-30

### Added
- A footer column, "The message of ʿĪsā", between "The case" and "Reference", linking the four pages added in 2.65.0 under short labels: Original sin, ʿĪsā in his own words, The prayer ʿĪsā taught, An invitation (`paulus_sc_footer_nav()` in `inc/structure.php`). Each link shows only while its page is published. The header menu is unchanged, by the owner's choice.

## [2.65.1] - 2026-10-30

### Fixed
- Was Paul married?, The apostle to the Gentiles, Paul's missionary journeys and The Islamic dilemma and the letters of Paul linked to `#s-two-pauls`, an id no heading renders; the section id is `s-two-pauls-the-man-and-the-canon`. Every other anchored `[paulus_link]` in the content was checked against the ids its target renders.
- Content version 2.65.1, with the 2.65.0 hashes of the four edited files in `prior_hashes` (`#r65.1`), so unedited copies refresh on update.

## [2.65.0] - 2026-10-30

### Added
- **Four new pages** answering the "sin", "identity in Christ" and "prayer to accept Jesus" pages of the missionary site islamicdilemma.com, each over 1,600 words, quoting the KJV verbatim (checked verse by verse against the KJV text), Qurʾān verses checked against api.quran.com (Saheeh International), and hadith in the Arabic of Ṣaḥīḥ al-Bukhārī:
  - `/original-sin/`: Romans 5:12 and Augustine's *in quo*, Deuteronomy 24:16 and Ezekiel 18, the prodigal son and the publican, the little child of Matthew 18, graded sins (Matthew 23:23; John 19:11), al-Baqarah 2:37, Ṭā Hā 20:121–122, al-Najm 53:38, al-Zumar 39:53, al-Bukhārī 1385, and al Faruqi on man's innocence and the image of God (*Al Tawhid*, pp. 23, 67, 70).
  - `/jesus-in-his-own-words/`: the Shema as the first commandment (Mark 12:28–30), "Why callest thou me good?", John 17:3, John 20:17, Mark 13:32, Acts 2:22, set beside Philippians 2:6 and Colossians 1:15–16, with Maryam 19:30, al-Māʾidah 5:116–117 and al Faruqi on Semitic titles (*Al Tawhid*, p. 22).
  - `/the-prayer-jesus-taught/`: the Lord's Prayer (Matthew 6:9–13), Gethsemane, "Lord, Lord" (Matthew 7:21) against Romans 10:9, the origin of the sinner's prayer, and al-Fātiḥah side by side.
  - `/an-invitation-to-christians/`: a gentle invitation built on the *fiṭrah* as Isma'il Raji al Faruqi explains it (*Al Tawhid*, pp. 7, 23–24, 47–48, 67, 77, 123): al-Rūm 30:30, al-Bukhārī 1359, what Islam shares with Christians (Āl ʿImrān 3:84; al-Māʾidah 5:82–83), *tawḥīd* and the open door of *tawbah* (Āl ʿImrān 3:64; al-Māʾidah 5:74), no compulsion (al-Baqarah 2:256), and al-Bukhārī 3435 on the testimony of faith.
- A Sitemap group, "The message of ʿĪsā, without Paul", for the four pages (`inc/seo.php`).

### Changed
- Content version 2.65.0 in `content/manifest.json`.

## [2.64.3] - 2026-10-29

### Changed
- Seed data is JSON throughout. `content/manifest.php` becomes `content/manifest.json`, and the image titles, alt text and figure credits move out of `paulus_images()`, `paulus_image_alts()` (`inc/defaults.php`) and `paulus_figures()` (`inc/figures.php`) into `content/images.json`. The files are read with `json_decode()` and never executed; a missing or malformed file loads as empty, so the installer creates nothing instead of failing. The decoded data is identical to the old arrays, so `content_version` stays at 2.64.2 and nothing on a live site changes.
- `paulus_manifest()` always returns `parts`, `posts` and `pages` as arrays, even when the file holds something else there, so a damaged manifest cannot stop the installer with a type error. Neither reader caches a failed read, so a later call in the same request tries the file again.

## [2.64.2] - 2026-10-29

### Changed
- The Islamic dilemma and the letters of Paul, and The Qurʾān as witness to the letters (part 2), name the parts of the Islamic dilemma its claims ("the second claim of the Islamic dilemma", "a third claim it never states"), the term the sister sites use. Unedited copies refresh on update; the 2.64.1 texts are in `prior_hashes`.

### Added
- `FARUQI.md` sets out the Faruqian core, al-tawḥīd as al-Fārūqī set it out in *Al Tawhid: Its Implications for Thought and Life*, which every site in the network rests on. `CLAUDE.md` points contributors to it first. Both stay out of the release archive.

## [2.64.1] - 2026-10-27

### Changed
- Malaysia and Southeast Asia: the paragraph on the March 2025 MCMC complaint is back to the owner's original wording, naming the Impact Evangelism channel and Johnny P. MacAllister, with footnote 4 as first written. Unedited copies refresh on update.

## [2.64.0] - 2026-10-27

### Added
- Five new pages, each the single owner of its keyword in `docs/keyword-map.csv`, quoting the KJV verbatim (checked verse by verse against the KJV text; Greek from the SBLGNT), with Qurʾān verses checked against api.quran.com and Arabic sources from shamela.ws:
  - `/meaning-of-the-name-paul/` ("what does paul mean"): Latin *Paulus*, Hebrew Shaʾul, Acts 13:9, the Arabic Būlus and the Tirmidhī hadith (al-Albānī: *ḥasan*).
  - `/saul-in-the-bible/` ("saul in the bible"): King Saul and Saul of Tarsus told apart, Acts 13:21–22, Ṭālūt in al-Baqarah 2:247 with Ibn Kathīr.
  - `/pauls-missionary-journeys/` ("apostle paul preaching"): the three journeys and the voyage to Rome, where Acts and the letters differ, and Ibn Kathīr on the Antioch reading of Yā Sīn 36:13–14.
  - `/was-paul-married/` ("was paul married"): 1 Corinthians 7 and 9, Clement of Alexandria in Eusebius, Sanhedrin 36b, al-Raʿd 13:38, al-Ḥadīd 57:27 and Ibn Mājah 1846 (al-Albānī: *ḥasan*).
  - `/apostle-to-the-gentiles/` ("apostle to the gentiles"): Romans 11:13, Galatians 2:7–9, Peter in Acts 15:7, Matthew 15:24, Āl ʿImrān 3:49 and al-Bukhārī 335.
- A Sitemap group, "Questions about Paul, answered", for the five pages (`inc/seo.php`).

### Changed
- Search titles, titles (H1) and descriptions retargeted on "Was Paul the founder of Christianity?" (`paul-the-father-of-a-new-religion`), "Who was Paul of Tarsus in the Bible?", "How did Paul die? A death the scriptures never record", "Was Paul an apostle? A self-appointed one", "Did Paul ever meet Jesus?" and "The Roman: name and tongue". New sections: a short answer and "Did Paul create Christianity?"; "Was Paul a Pharisee? Was Paul Jewish?"; the early sources and "How old was Paul when he died?", facts first; "Was Paul one of the twelve?"; a questions block on the Journal entry, whose quotations of 1 Corinthians 15:8, 9:1, 2 Corinthians 5:16 and Acts 1:21–22 now follow the KJV exactly.
- The Questions page is a hub: one short answer per question, each linking to the article that owns the topic, with its headings no longer phrased as those articles' primary keywords. Its quotations follow the KJV.
- Every search title now fits the 32-character limit (nine shortened), and every changed description is 120 to 130 characters. The previous values are in `prior_meta`.
- `docs/keyword-map.csv` gains `owner_site`, `owner_page` and `role`: each keyword has one owner, each owner page one primary, and the Questions page owns none.
- Content version 2.64.0, with the 2.63.6 hashes of the nine edited files in `prior_hashes` (`#r64`).
- Prose revised to the house style. Content version 2.64.0.1, with the earlier 2.64.0 hashes of the ten revised files in `prior_hashes` (`#r64.1`).

## [2.63.6] - 2026-10-26

### Added
- A front-page teaser for "The Islamic dilemma and the letters of Paul": `[paulus_dilemma_teaser]` (`inc/structure.php`) prints a kicker, the title, one line and a pill link to the page, resolved by its slug (`islamic-dilemma`); it prints nothing if the page is missing or unpublished. It sits after `[paulus_answers_teaser]` in `templates/front-page.html`, styled by `.paulus-dilemma` in `assets/css/theme.css` (the theme radius and a pill link).
- The page is linked from two articles: one sentence in "The Verdict" (`c11-the-verdict.json`, after the Injīl that came from God) and one in "The Injīl and the letters" (`c15-the-quran-as-witness-2.json`, after the dilemma's third claim), each with `[paulus_link slug="islamic-dilemma"]`.

### Changed
- Content version 2.63.6, with the 2.63.5 hashes of the two edited files in `prior_hashes` (`#r63.6`), so untouched copies on existing sites are refreshed and hand-edited ones left alone.

### Note
- WordPress renders `templates/front-page.html` from disk, and the theme copies or syncs no template into the database. A site that has customised the front-page template in the Site Editor holds its own copy (a `wp_template` post), which overrides the file; that site will not show the teaser until the customisation is cleared (Appearance → Editor → Templates → Front Page → Reset) or `[paulus_dilemma_teaser]` is added to it by hand.

## [2.63.5] - 2026-10-26

### Fixed
- In forced-colours (high-contrast) mode the system paints a masked background in `Canvas`, so the calligraphic honorific and the curse after the name of Paul (`[paulus_lanah]`) could vanish. `.paulus-honorific`, which both carry, is now drawn in `CanvasText` there (`assets/css/theme.css`).

### Checked
- The two placements of `[paulus_lanah]` were checked against the network policy (by hand, rare, only after Paul of Tarsus, never in titles, excerpts, descriptions, menus, alt text, structured data or quotations): the closing sentence of the Verdict (`c11-the-verdict.json`) and the summing up of the classical Islamic assessment (`c10-from-ibn-hazm-to-al-faruqi.json`). Both are in the site's own prose, outside quotations; no title, excerpt or other field carries the shortcode. They are unchanged, and every article's MD5 still matches.
- Font licence: the calligraphy (`assets/images/lanat-allah.avif` and `.png`) is drawn from Dubidam Arabic (NamelaType), whose metadata names a free personal-use licence. A web licence is the site owner's to hold.

## [2.63.4] - 2026-10-26

### Added
- "The Islamic dilemma and the letters of Paul" (`/islamic-dilemma/`, `islamic-dilemma.json`), a page answering the apologists' "Islamic dilemma" from Paul's role: the Injīl the Qurʾān confirms was given to ʿĪsā ibn Maryam, while the book the argument puts in its place is a canon in which Paul's letters lead. It covers what Tawrāh and Injīl mean in the Qurʾān, *muhaymin* in 5:48, *taḥrīf al-maʿnā* and *al-lafẓ*, "the People of the Gospel" in 5:47 and 5:68, and 10:94, from al-Ṭabarī (Shākir ed.), Ibn Kathīr (al-Salāmah ed.) and Ibn Ḥazm's *al-Fiṣal*, each footnote giving the print reference and its shamela.ws page. Verses checked against api.quran.com; the Bible in the KJV, verbatim, with the SBLGNT for Galatians 1:11–12. It ends with "The Islamic dilemma across the network", a box linking the six sister pieces (`.paulus-network` in theme.css), and is listed on the Sitemap with The Verdict and the book.

### Fixed
- A living person is no longer named or characterised in "Malaysia and Southeast Asia". The complaint to the MCMC is described without the preacher's name or the unsourced "right-wing" and "openly insults Islam"; the footnote says the complaint is unpublished.
- The Būlus hadith is quoted and graded as al-Tirmidhī gives it ("The early Islamic record"): «يُحْشَرُ المُتَكَبِّرُونَ…» in place of «يُحشر الجبارون…», from Jāmiʿ al-Tirmidhī 2492 (Shākir ed., 4:655, shamela.ws/book/1435/4295); al-Albānī's grading (*ḥasan*) and al-Tirmidhī's («هَذَا حَدِيثٌ حَسَنٌ») replace "*ḥasan ṣaḥīḥ* by the scholars of hadith". The unverified "Musnad Aḥmad, vol. 6, p. 232" is removed, and the hadith is introduced as al-Tirmidhī's.
- Eutychus is brought away alive ("The failed prophet", part 2), as Acts 20:10–12 says; "no resurrection … too weary to go on living" is gone.
- The article on 1 Clement 5 now says ancient readers already took it as Paul's martyrdom; Raymond Brown is no longer called the first.
- In "The verdict", the New Testament books were *written* in Greek, where the text had said "manuscripts exist only in Greek"; the 2 Corinthians 11:14 and 12:7 footnote no longer suggests the verses say Paul's teaching came from Satan, which is marked as the site's judgment; the Trinity sentence now speaks of the foundations of the later creed defined at Nicaea (325) and Constantinople (381).
- Content version 2.63.4, with the earlier hashes of the four files in `prior_hashes`, so untouched copies on existing sites are refreshed.

## [2.63.3] - 2026-10-26

### Changed
- **The Quranic face is served as a WOFF2 conversion** (`assets/fonts/kfgqpc-hafs-uthmanic-script.woff2`, 107 KB) in place of the supplied TrueType file (298 KB, removed). The owner chose on 2026-10-26 to serve a WOFF2 conversion of the KFGQPC HAFS Uthmanic Script (107 KB, from 298 KB), accepting that the KFGQPC licence forbids modifying the font. The conversion is lossless for glyphs, cmap and OpenType layout; the digital signature (DSIG) is dropped. Recorded in LICENSES.md and the README credits.

### Fixed
- **The retired default of phrases no longer wins before the upgrade runs.** The 2.63.0 upgrade empties an untouched copy of the old 28-line field, but only on the first wp-admin visit by an editor; until then the field was read as overrides, so "Injīl" still led to injil.help's home page. The contextual links now read that exact field as empty (`paulus_ctx_is_retired_default()`, the same check the upgrade uses).
- **An own-site line that already carries the install folder** ("/blog/the-man/" or a full address under home "/blog") no longer doubles it to "/blog/blog/the-man/" (`paulus_ctx_own_url()`).
- **Single-quoted and unquoted `class` and `lang` attributes** now mark a region where no link is made, as double-quoted ones did.
- **A void element inside a region where no link is made** (`embed`, `col`, `area`, `track`, `param`, `base`) no longer keeps the region open to the end of the page; closing an element also closes any element left open inside it.
- **A post with one invalid UTF-8 byte is no longer emptied.** The verse mapping (`inc/quran-text.php`) ran a `/u` pattern over the whole content and returned its null result, so a post naming the Quran with a stray byte anywhere rendered blank; the pattern is now byte-wise and a failure returns the content as it came. The contextual links likewise keep a paragraph whose bytes the `/u` pattern refuses, where before its text was dropped.
- **A phrase list too large to compile no longer blanks the text, nor switches the links off.** Thousands of extra lines on the Contextual links tab could push the pattern past PCRE's size limit. The apostrophe and space forms are now defined once in the pattern and called by name (`(?&q)`, `(?&s)`), which keeps the shared map in one pattern of about 19 KB; a longer list is split into patterns that each compile (`paulus_ctx_patterns_of()`) and matched together in the text's order, the leftmost match first and the longest at the same place (`paulus_ctx_replace()`), so the output is the same as one pattern's. A single phrase that will not compile is left out and named in the error log.
- **One malformed line no longer drops the whole Contextual links field.** The lines are split without the `/u` flag, so an invalid byte in one line leaves the others in force.
- **Unquoted `class` attributes** (`<p class=greek>`) now mark a region where no link is made, as the entry above already said.
- **A `>` inside a quoted attribute value** (`title="see > Paul of Tarsus"`) no longer ends the tag early, so no link is written into the attribute.
- **The Mushaf face is applied only to mapped verses** (`.quran[data-quran-encoding="kfgqpc"]`). In the block editor, where the mapping does not run, the stored Tanzil text showed round sukun and stray circles in that face; it now stays in Arslan Wessam there, and every verse on the site is mapped and set in the Mushaf face as before.
- **Phrases with an apostrophe link on the live page.** wptexturize (10) runs before the links (15) and writes "Mark's gospel" as "Mark&#8217;s gospel", so a phrase with an apostrophe never matched the rendered text. Every form of apostrophe (straight, curly, modifier letter, or an entity) now matches every other, in the pattern and in the lookup (`paulus_ctx_apostrophes()`, `paulus_ctx_phrase_pattern()`).
- **Contextual links no longer depend on the loop.** The filter linked only inside `in_the_loop()`, so a block template that renders the post content outside the loop would get no links at all. It now checks that the text being filtered is the queried post (`get_the_ID()` against `get_queried_object_id()`), which also keeps another post's text shown on the same page unlinked.
- **A phrase with a space matches a non-breaking space.** "Paul&nbsp;of Tarsus", "Paul&#160;of Tarsus" or a U+00A0 between the words never matched "Paul of Tarsus"; a space in a phrase now matches any run of spaces, and the lookup reads them all as one space (`paulus_ctx_key()`).
- **A phrase passed by no longer hides one that overlaps it.** When a match could not be linked (its page already linked, the page itself, a limit reached, or the paragraph's link taken), the pattern had already consumed its text, so an overlapping phrase was never tried: in "Peter and Paul of Tarsus", with "Peter and Paul" already linked, "Paul of Tarsus" stayed plain. The search now starts again one character after a match it passes by (`paulus_ctx_replace()`); a phrase wholly inside the match passed by stays unlinked, so "Barnabas" in "Gospel of Barnabas" never links. The 78 bodies in `content/articles` render the same as before.
- **One new link to a list item, however many paragraphs it holds.** A `<p>` inside an `<li>` reset the paragraph's allowance, so a list item of two paragraphs could take two links; a paragraph inside a list item now shares the item's one link. A list item left unclosed ends with its list.
- **Percent-encoded addresses and slugs survive a save.** `sanitize_textarea_field()` strips every `%XX` octet, so a line "phrase | /the-man/%D8%A7/" was saved as "/the-man//" and linked to a broken address, and a non-ASCII slug in Excluded pages never matched. The two fields are now cleaned line by line (`paulus_ctx_sanitize_phrases()`: the phrase as text, a path to URL path characters with non-ASCII letters encoded, a full address through `esc_url_raw()`; `paulus_ctx_sanitize_slugs()`: each slug through `sanitize_title()`, as WordPress stores it).

## [2.63.2] - 2026-10-26

### Fixed
- **Quranic verses render with their Madani marks.** The sixteen verses in the articles follow the Tanzil encoding (sukun U+0652, the small rounded zero over a silent letter U+06DF). The KFGQPC face follows the Complex's own encoding (Madani sukun U+06E1, rounded zero U+0652) and draws U+06DF as a spacing ornament, so every sukun showed as a round circle and eight verses carried a stray dotted circle. `inc/quran-text.php` maps the text of each element with class `quran` as it renders (`the_content` at 6); the stored text is untouched, a verse already in the Complex's encoding is left alone, a mapped element carries `data-quran-encoding="kfgqpc"` and is skipped on any second pass (so a verse with a rounded zero and no sukun cannot have its zeros mapped to sukun), and hadiths and other Arabic are never touched. The same fix ships in Abrahamic 2.84.0.

## [2.63.1] - 2026-10-26

### Changed
- **Quranic verses are set in the supplied KFGQPC HAFS Uthmanic Script file, unmodified.** The font's licence forbids modifying or altering it, so the WOFF2 re-encoding (107 KB, without the digital-signature table) is replaced by the signed TrueType file as supplied (298 KB), byte for byte, with its licence text beside it in `assets/fonts/kfgqpc-hafs-uthmanic-script-LICENSE.txt`. The face still applies to Quranic verses in Arabic and nothing else (class `quran`); hadiths stay in Dubidam Arabic and every other Arabic passage in Arslan Wessam. The face has no `unicode-range` and no preload, so the file is fetched only on a page with a verse.
- The family is named "KFGQPC HAFS Uthmanic Script", as in the font itself, in `fonts.css` and `theme.json` (CSS family names ignore capitals, so nothing else changes).
- A verse paragraph's line height is 2.2 (was 2.35), measured against the face's stacked marks.

### Removed
- `assets/fonts/kfgqpc-hafs-uthmanic-script.woff2`.

## [2.63.0] - 2026-10-26

### Added
- **Contextual links to this site's own articles and pages**, alongside those to the author's other sites: the first mention of the Damascus road, the Jerusalem Council, James the Just, justification by faith and some sixty other subjects in the running text links to the article here that treats it (`home_url( path )`, so a staging copy links to itself). Theme Options, Contextual links: on (`ctx_own`), at most four a page (`ctx_own_max`, 0 to 15).
- **Links to all six other sites of the network**, no longer two: Abrahamic Religions, Compelling Evidence, Murtadd and Lailatulqadar join Best of Islam and The Injil, always to an inner page that treats the subject. At most three a page (`ctx_sister_max`, 0 to 10).
- **`inc/data/network-links.json`**, the phrase map shared by the seven themes and identical in each: 404 inner pages and 913 phrases, each path checked against the theme that owns it, each phrase in one entry only. Filters `paulus_contextual_links_map` and `paulus_contextual_links_enabled`.
- **Excluded pages** (`ctx_exclude`): slugs, one per line, that never get these links.

### Changed
- **The Links tab is now Contextual links.** Its field of phrases (`text_links_map`) is empty by default and holds only the site's own lines, read before the shared map so they win; a line may give a path on this site or an address on one of the network's sites, and any other site is refused. The 28 default lines are in the map (the "Injīl" line, which led to injil.help's home page, now leads to Best of Islam's page on where the Injīl is; the bare "4:157" gives way to "Quran 4:157"). A site that saved the old default untouched has it emptied once (`paulus_upgrade_2630()`); edited lines are kept.
- **One new link to a paragraph or list item at most**, and none on the front page, in a feed or in an excerpt. Hebrew and Syriac (`lang`) join Arabic and Greek as text that is never linked.
- **A region where no link may go now ends only at its own closing tag.** Before, a nested element of the same name (a `div` inside the footnotes `div`) closed the region early and the text after it could be linked; every element inside a skip region is now tracked.
- **The links carry the class `paulus-ctx-link`** (with `paulus-ctx-link--sister` for the other sites) in place of `paulus-xlink`; no stylesheet used the old class.

### Removed
- `text_links_max` (one limit for all links), replaced by the two limits above.

## [2.62.42] - 2026-10-25

### Added
- **The author's `sameAs`** names his Malay Wikipedia article (`https://ms.wikipedia.org/wiki/Mohd_Elfie_Nieshaem_Juferi`), his LinkedIn profile (`https://my.linkedin.com/in/mohd-elfie-nieshaem-bin-juferi`) and his blog (`https://menj.blog/`), ahead of the apologetics site and the YouTube channel. They are a new field, Theme Options, Book, "Other pages about the author" (`author_same_as`, one URL per line), shown only in the structured data. Addresses that differ only by a final slash are listed once.

### Fixed
- **The author's profiles reached only the home page.** On every other page the author is Rank Math's node for the WordPress user, which already has a `sameAs` (the website field of the user's profile, usually this site), and the theme only filled what was empty, so the profiles never joined it. The lists are now merged, the site's own address dropped. Checked on the home page, an article, the author's page and two section pages: each lists all five.

### Changed
- **Hidden files and folders are removed from the theme folder** when the theme is activated, and with the retired files once per version and weekly: everything at the top of the folder whose name begins with a dot (`.git`, `.github`, `.gitignore`, `.gitattributes`, `.vscode`, `.idea`, `.claude`, `.DS_Store`), which an upload of a working copy carries and the web server may serve (a public `.git` gives away the whole repository). `.htaccess`, `.user.ini` and `.well-known` stay, since they may be the host's. Links are removed, never followed, and nothing outside the theme folder is touched (`paulus_remove_tree()`). A site whose environment type is `local` or `development`, or that sets `PAULUS_KEEP_DOTFILES`, keeps them, so a theme run from a working copy keeps its repository. Tested on a copy of the theme with a full `.git` (its read-only pack files included), `.github`, `.vscode`, `.DS_Store`, a link to a file outside the site and a folder holding a link to the repository: 47 files removed, `.htaccess` and the linked targets intact; nothing removed in a development environment or with the constant.

## [2.62.41] - 2026-10-25

From the site's own logs: the PHP error logs (3 to 25 October), the access logs over HTTPS and HTTP (25 September to 25 October) and the FTP logs, 750,790 lines in all, each classified (none left over). What they showed, and what changed:

### Added
- **Maintenance mode** (Theme Options, Maintenance). It is the file `.paulus-maintenance` in the site's folder (`paulus_maintenance_flag()`): the checkbox makes and deletes it, and a file made or deleted by FTP sets the checkbox on the next admin page. While it exists, visitors get the maintenance page with `503` and `Retry-After: 300`; anyone signed in (the login cookie), the login screen and the hidden login address, the admin, cron, AJAX and the command line pass. The check is the first thing `functions.php` does, before any other theme file loads. The admin bar shows "Maintenance mode is on" while it is.
- **A web-server safety net** for maintenance: a block at the top of `.htaccess` (between `# BEGIN Paulus maintenance` and `# END`), written by `paulus_install_htaccess()` on Apache and LiteSpeed when the file is writable, and removed when the theme is switched off. It serves the static `wp-content/paulus-maintenance.html` with `503` while the flag file exists, without PHP, so maintenance holds while WordPress itself is uploaded file by file (on 10 October a core upload by FTP, 3,343 files, left WordPress unable to start for about an hour, from 11:50 to 12:50 local time, and nothing could answer: the logs show 260 fatal errors and 101 warnings from missing WordPress files). It acts only on the request as it arrived (`%{ENV:REDIRECT_STATUS}` empty), so WordPress's own rewrite to `index.php` and the error page's internal fetch pass. Tested on Apache 2.4 with WordPress broken and working: the page, its stylesheet, the login screen, the hidden login, the admin and signed-in users pass; everything else is 503.
- **A guard against half-uploaded themes.** `functions.php` checks that every file in `inc/` is there before loading any (`paulus_theme_files()`), and loads each through `paulus_require()` inside a `try`, so a file not yet uploaded or half written (a `ParseError`) gives the maintenance page instead of a fatal error, for visitors and the admin alike; the login screen, cron and AJAX go on without the theme. The logs had 15 such fatal errors (24 entries with their warnings) on 9 and 25 October, during uploads of 1,150 to 2,200 files that took 12 to 22 minutes each.
- **The error watch** (`inc/watch.php`): the PHP error page now records each incident in `wp-content/paulus-incidents.log.php` (it begins with an `exit`, so it cannot be read over the web; kept under 256 KB). A dashboard panel, "Errors and maintenance", shows maintenance, the safety net, the error pages, the errors visitors met in the last 14 days, and the server's PHP error log for the last 7 days, grouped by message, with what raised each (this theme, a named plugin, WordPress, the database) and, for the messages this site has logged, what it means and what to do. An hourly check emails the administration address when new fatal errors appear, at most once in six hours (Theme Options, Maintenance); errors held back by that limit, or by an email that failed, go in the next one. The incident log is shortened under a lock, so an incident recorded meanwhile is never lost.
- **Retired files removed.** An FTP upload copies files but deletes none, so what 2.62.38 and 2.62.39 removed (the `.html` and `.txt` content sources, `content/src/`, `build.py`, `sblgnt/`, `__pycache__/`) stayed on the server, and the uploads of 25 October were still sending `build.py`. `paulus_cleanup_retired_files()` removes exactly those paths, inside the theme folder, once per version and weekly.

### Changed
- **The PHP error page** tells an upload in progress from an error: a file missing or half written in the theme or in WordPress is answered `503` with "Back shortly" and a refresh; anything else `500` as before.
- **The error pages keep their look while the theme is uploaded:** they use a copy of their stylesheet in `wp-content/paulus-error-page.css` (the logs show `fonts.css` and `error-page.css` missing during uploads), and the drop-ins are written again whenever one is missing, not only when the version changes (a deleted drop-in was never restored).
- **`?author=N` no longer reveals login names.** The theme's redirect of author archives to the author's page runs before WordPress's `redirect_canonical`, which first sent `?author=N` to `/author/<login>/` (401 such probes in the logs). No author archive renders, so Rank Math's author snippet no longer warns there (17 warnings).

### Fixed
- **The endless `/?j=<number>` addresses.** From 25 September the site was asked for 488,274 of them, 488,057 by Googlebot (its own addresses, 66.249.x), up to 128,156 a day, 80% of all requests to the site in late September, each a full render of the home page; the theme never made such links. They are sent to `/` with a `301` before WordPress queries the database (`paulus_fold_query_trap()`).
- **Old image addresses** (`.webp` before 2.62.40, `.jpg` before that) that still have an AVIF are sent to it with a `301`, so they keep their place in image search.
- **Spam from the domain's earlier life** answers `410 Gone` when WordPress finds nothing: gambling addresses in several languages (`casino`, `pokies`, `gokkasten`, `speelautomaten`, `hracich automatech`, `spielbanken` and others, 2,527 requests), dated addresses (`/2025/12/19/…`, 1,026 requests; this site has never used dates in its addresses) and WordPress's `sample-page` and `hello-world`.

### Not the theme's, for the owner
- **Rank Math's Analytics table is missing** (`rank_math_analytics_objects`, 137 database errors, from post saves during the sync and from page views): switch Rank Math's Analytics module off and on, or recreate its tables under Status & Tools, Database Tools.
- **Installing a theme from the dashboard is refused** (`theme-install.php` answered 500 38 times; most likely `DISALLOW_FILE_MODS` in `wp-config.php` or a security plugin), which is why updates go by FTP.
- **`wp-login.php` is open and brute-forced** (11,287 login attempts in October, 7,093 of them from three addresses in 91.92.243.x): set the hidden login address (Settings, Permalinks, "Login address").
- **`edit.php?post_type=shop_order`** (WooCommerce orders) answered 500 15 times: a link to WooCommerce, which is not active.
- **Compression and cache lifetimes** are still off on the server (see 2.62.40).

## [2.62.40] - 2026-10-25

### Changed
- Every image the theme shows is AVIF, the smaller widths included. The 75 figure copies at 720 px, the hero cutout at 480 and 720 px, the author's portrait, the 96-pixel icon and the honorific calligraphy were WebP; each is now AVIF, the 720-pixel copies made afresh from their full-size AVIF rather than from the WebP, and the WebP files are removed. Together they go from 5,712 KB to 4,506 KB; the heaviest gain most (the Daddi panel 286 KB to 154 KB, the catacomb fresco 172 KB to 136 KB). `figures.php`, `paulus_hero_srcset()`, the author card, the footer icon, the site-map thumbnails and the calligraphy mask point to the AVIF files; `sizes.json` and `files.json` list them, so the weekly clean-up removes the old WebP files from a site updated over FTP.
- EB Garamond's three faces are split by script (`assets/fonts/eb-garamond-<face>.woff2`, `-greek`, `-extra`, each with its `unicode-range` in `fonts.css`). The main file holds the characters the theme's texts and templates use plus the rest of standard Latin; a page fetches the Greek and the rest only when it shows them. Each page's EB Garamond download falls from 106–116 KB a face to 62–69 KB. The outlines are unchanged; the SIL Open Font License allows the subsetting.
- The page's largest image is preloaded from the head (`paulus_preload_lead_image()`): the portrait on the front page, the featured image in a title panel, with the image's own `srcset` and `sizes`, so the browser fetches it at once instead of after the stylesheets (PageSpeed measured a 2.1–2.5 s delay before it started).
- The title panel's featured image is given its true `sizes` (`(max-width: 860px) 100vw, 50vw`), not WordPress's default of up to 1,024 px, so a phone downloads the copy it shows.
- EB Garamond regular and semibold are preloaded with the other fonts. Found only through `fonts.css`, the semibold arrived late enough to move the title panel's standfirst as it swapped in (a layout shift of 0.078 on mobile).
- Linked images in AVIF open in the lightbox like JPEG, PNG and WebP, and the match ignores capitals, so a camera's `.JPG` (or an `.AVIF`) opens too; the enqueue test already ignored them.
- The two calligraphy masks (the honorific and the curse) keep a small PNG beside their AVIF (34 KB and 23 KB): the CSS names the PNG first and then an `image-set()` that gives the AVIF to every browser that knows its `type()`. A browser that draws masks but cannot read AVIF (Safari before 16.4, iPhones held at iOS 15) otherwise hid the words and showed nothing. Chromium fetches only the AVIF.

### Added
- The curse "laʿnat Allāh" (the curse of God) after the name of Paul, in calligraphy, in two places only: the closing sentence of the Verdict ("the wicked man named Paul") and the sentence that sums up the classical Islamic assessment in "Ibn Ḥazm and al-Thaʿlabī" (chapter 10, the Islamic view of Paul). It is the shortcode `[paulus_lanah]` in `inc/honorific.php`, never added automatically, drawn like the honorific as a mask, in rubric red, the red a manuscript gives a formula it sets apart (`--t-rubric`, from a new `--paulus-rubric` in each scheme: `#680b06` on ochre, `#b0291c` on vellum and paper, `#f2785a` on oxblood, ink and graphite, each at 4.5:1 or more against its page ground) (`assets/images/lanat-allah.avif`, set in Arslan Wessam without vowel marks, 900 by 304 px), at the honorific's height and alignment. The words "laʿnat Allāh, the curse of God" stay in the page for screen readers and copying; excerpts and search snippets, which strip shortcodes, leave it out. The content version moves to 2.62.40 so both texts take it where they were never edited (their earlier texts are in `prior_hashes` as `#r40`).
- Security headers, on by default (Theme Options, Login): `Content-Security-Policy: frame-ancestors 'self'` and `X-Frame-Options: SAMEORIGIN` (no framing by other sites), `Cross-Origin-Opener-Policy: same-origin-allow-popups`, `Strict-Transport-Security: max-age=31536000` over HTTPS only (subdomains left out), `X-Content-Type-Options: nosniff` and `Referrer-Policy: strict-origin-when-cross-origin`. None limits the site's own scripts, so Google's tag and the plugins keep working. The list can be changed with the `paulus_security_headers` filter.

### Fixed
- The front-page portrait took the 962 by 1,024 size of the default cutout whatever image was chosen under Theme Options, so a picture of other proportions (such as the 1,600 by 1,200 `paul-halo-2023`) was given the wrong space and the page shifted as it loaded. The image and its largest `srcset` width now take the chosen file's own dimensions from `sizes.json`.
- Contrast in the ochre scheme: the "In 4 parts" note on the chapter cards (3.36:1) and the breadcrumb links over the title panel (4.35:1) were set in the lighter accent; both take the deeper accent (4.52:1 and 5.85:1), as in every other scheme.
- The calligraphy of "ʿalayhi al-salām" after the name of ʿĪsā ibn Maryam (`.paulus-honorific` in `theme.css`) was drawn two text-heights tall, so its strokes ran into the lines above and below. Its box was also pulled down by negative margins, so it hung half below the baseline. It is now set like a glyph of the text: 1.64em by 1.25em (the image's own proportions), its foot at the depth of the descenders (`vertical-align: -0.3em`), its top just above the capitals, with no negative margins. It stays inside its line at every width, and the line spacing is unchanged.

## [2.62.39] - 2026-10-25

### Changed
- Every text the theme writes into the database is named by its JSON file. The manifest named each text by its earlier `.html` name (`'file' => 'churches.html'`), and so did the `name` field inside each file, the earlier-hash keys in `prior_hashes`, three one-time upgrades in `functions.php`, the check for articles in two parts (`paulus_is_divided()`) and the Contact template's `[paulus_theme_page file="…"]`. All now use the `.json` name (`'file' => 'churches.json'`); the texts themselves are unchanged, byte for byte, with the same MD5.
- `paulus_content_file()` accepts only a plain name, with or without `.json`. A name ending in `.html`, `.txt` or anything else, or holding a path, is refused, and nothing is read. JSON is the only format ever read to fill the database.

### Added
- `paulus_migrate_text_names()` renames, once, the records each site keeps under the old names: the shipped hashes (`paulus_content_hashes`) and the hand edits kept (`paulus_kept_edits`). It runs on `init` under the sync lock, so a sync in another request cannot write a record between its read and its save, and the sync itself runs it first under its own lock, so no pass ever reads the records by the old names. Whether it is needed is judged from the records themselves, never from a stored flag: it is done once both read back with no `.html` name left, a site rolled back to 2.62.38 (which writes the old names again) is renamed again on its next update, and a failed save is retried on the next request, and a sync that cannot save it fails and is retried without advancing the content version. It runs only for an administrator, since only the sync and the dashboard read these records, so a visitor's request never takes the lock; it clears the cached copies (the `alloptions` cache included) before reading and before checking; and a rename that cannot be saved is shown on the dashboard as a failure at its own stage, "text records". The dashboard's "use the theme's text" maps a row still under its old name, so it works even when a sync held the lock as the request began. Every article keeps its edit protection and the dashboard's list of kept edits still opens the right text.
- A Contact template customised in the Site Editor before this release keeps `file="legal-contact.html"` in the database; the shortcode maps that name to `legal-contact.json`.

### Checked
- All 80 files: valid JSON, exactly the keys `name`, `format`, `md5`, `content`, each named for itself, each MD5 matching, valid UTF-8; the manifest lists exactly these 80, and its 435 earlier-hash keys all name `.json` files.
- An upgrade from 2.62.38 (keys under the old names, one article edited by hand): all 80 keys renamed, no unedited article rewritten, the edit kept and listed, and restored from the theme's text by its new name.
- A new site, populated from an empty database: all 80 texts installed, each exactly equal to its file.

The block templates in `templates/` and `parts/` stay `.html`: WordPress reads a block theme's templates only from `.html` files and renders them from disk; the theme never writes them into the database.

## [2.62.38] - 2026-10-25

### Added
- Three figures, each identified on Wikimedia Commons (the files supplied match the Commons files pixel for pixel), checked against every image the theme ships by perceptual fingerprint so none repeats an existing one, and credited by the theme's own figure caption:
  - Raphael, *Saint Paul Preaching in Athens* (1515), tapestry cartoon, Royal Collection, on loan to the Victoria and Albert Museum. Public domain. In "Adapting the message to the pagans", beside the Areopagus.
  - Enrique Simonet, *The Beheading of Saint Paul* (1887), Málaga Cathedral. Public domain. In "A death the scriptures never record", after the Tre Fontane relief and the tomb.
  - Pierre-Étienne Monnot, statue of Paul in the nave of the Basilica of Saint John Lateran, photographed by Jastrow, CC BY 2.5. In "Paul in the churches", beside the Lateran ciborium.
- A fourth: Giovanni Antonio Molineri, *The Martyrdom of Saint Paul* (about 1620), Galleria Sabauda, Turin, public domain, found on Commons by its perceptual fingerprint (the file supplied matches it at 5 of 256). In "Paul in the churches", beside the Tre Fontane relief.
- A fifth: the beheading of Paul in the Saint-Bertin picture book of the saints, Saint-Omer, about 1200 (The Hague, Koninklijke Bibliotheek, 76 F 5, fol. 29r), public domain, from the copy the owner found on PICRYL; it is not on Commons. In "The failed prophet", after "beheaded in Rome", the first figure in that article. A faithful photograph of a medieval page carries no new copyright (Article 14 of the EU copyright directive of 2019, law in the Netherlands since 2020), so it is credited as public domain, with the library and shelfmark.
- The book page has a section "The book in readers' hands", before the catalogue record: three of the author's photographs (a family of readers at a signing, a reader with his copy, the book in hand), credited "MENJ, All rights reserved" like his other own work. They sit in a grid (`.paulus-readers` in `theme.css`): the first across the column, the other two side by side, one column on a phone. The selfie was mirrored by the phone camera, so the cover read backwards; it is flipped back. Each is cropped to its subject (the sofa ends and the table clutter, the clock and monitor behind the book, the restaurant ceiling), the pair below to one shape so their tops and bottoms align, with a light contrast, colour and sharpening pass.
- `assets/images/church/` holds each at up to 1400 pixels (AVIF) and 720 (WebP), recorded in `sizes.json`, `files.json` and `commons-meta.json`. The content version moves to 2.62.38, so the five texts take the new figures on every site where they were never edited by hand (their earlier shipped texts are in `prior_hashes` as `#r38`); an edited copy is kept and listed on the dashboard.

### Changed
- The texts the installer writes into the database ship as JSON, one file per text in `content/articles/` (`name`, `format`, `md5`, `content`), and the `.html` files are removed. `paulus_content_file()`, the only reader, accepts only a plain name, opens only that name's `.json` file, and refuses one that is malformed, misnamed, of another format or not matching its MD5. Each text is byte for byte what it was (all 80 checked), so the hashes every site keeps still tell an edited article from an untouched one, and the manifest keeps the texts' first names for that reason. `build.py` writes JSON.
- The chapter sources move from `content/src/*.txt` to `content/src/*.json` too (`name`, `format: "paulus-article-source"`, `md5`, `source`), each byte for byte the text it was, and the `.txt` files are removed; `build.py` reads them and refuses one whose format or MD5 does not hold. Twenty Arabic passages in ten sources lacked the `quran` or `hadith` class their articles had carried since 2.62.27 (the class was added to the built text only), so a rebuild would have dropped it; the sources now carry it, and rebuilt articles match the shipped ones.
- The chapter drafts (`content/src/`), the script that built the articles from them (`build.py`) and the Greek text it quoted from (`sblgnt/`) are removed from the theme. The site never read them; the articles it installs are complete in `content/articles/`, and are edited there from now on. All three are in the repository's history at commit `aaefa32`. The credit the Greek text's licence (CC BY 4.0) requires, which only `sblgnt/LICENSE` carried, is now in `LICENSES.md`, under Scripture.
- The format does not by itself make the content safer, since the same markup is stored either way; what guards the database is that only an administrator runs the installer and only named files inside the theme are read, and the JSON adds a structure and a checksum that a damaged or altered file fails.

### Fixed
- A bundled text that fails to load (missing, malformed or not matching its MD5) is no longer inserted as an empty article or page, or written over the WordPress privacy draft or an empty Contact page. The sync reports the failure and runs again on the next admin load, and the article is created once its file is sound.
- The "Review before publishing" notes in the legal pages stay in the editor but are removed from the published page, its feed and its REST rendering, so they never appear in the page source.

## [2.62.37] - 2026-10-25

### Fixed
- Pressing Install or update site structure (Theme Options, Content, or the install notice) showed no notice afterwards. The handler sends a press from the front page's prompt back to the front page, and judged where a press came from by checking that the referring address began with the full admin address. But `wp_get_referer()` prefers the nonce field's `_wp_http_referer`, a bare path (`/wp-admin/themes.php?page=paulus-options`) that never begins with `https://…/wp-admin/`, so every press in the admin was taken for a front-page one and sent back without its result. The check now compares paths: a press in the admin lands on Theme Options, Content, with the notice; a press on the front page still returns there.
- When nothing new was installed, the notice now reads "The site is up to date: nothing new to install. Sections, reading order and page hierarchy were checked." The result is removed from the address after the page loads, so a refresh does not show the notice again.

## [2.62.36] - 2026-10-25

### Fixed: Rank Math
Tested on a local WordPress 7.1.3 against Rank Math 1.0.279, reading its source for each hook the theme uses. With Rank Math set up, every page carries one title, one description, one canonical, one robots tag and one JSON-LD graph (Rank Math's, with the theme's nodes merged in through `rank_math/json_ld`), and the theme's titles, descriptions and page numbers reach Rank Math's tags through its own filters.
- Rank Math keeps its whole front end off (no title, description, robots, Open Graph or schema) until its setup wizard is completed or skipped, but the theme stood down whenever the plugin's class existed. A site with Rank Math installed and not yet set up had no description, no preview tags and no structured data at all. `paulus_rank_math_active()` now asks Rank Math whether its registration is valid, so the theme covers the page until Rank Math does.
- A title or description the owner set in Rank Math's own box for a post, page or section (`rank_math_title`, `rank_math_description`) is kept; the theme supplies its own only where none is set. Before, the theme's replaced it.
- Rank Math removes every `wp_robots` filter on the front end, so the theme's `noindex` on date archives of articles was lost under it. The same choice now also goes through `rank_math/frontend/robots`. (Rank Math's default redirects date archives to the front page; the filter matters when that setting is off.)
- The author archive redirects to the author's page, so Rank Math's author sitemap, if switched on, now lists no one (`rank_math/sitemap/author/query`), instead of a redirecting address.
- Rank Math names its author node after the WordPress user and gives it the author archive's address. The theme matched the author only by the book author's name, so it missed the node and added a second Person for the same author. The node is now recognised by its address, its `url` becomes the author's page, and the theme's references point to it: one author per graph.

### Fixed: the CodeAnt nitpicks of the last pull request
Each checked against the code and the rendered page first.
- `numberOfChapters` is not a schema.org property; it is gone. The book still lists its chapters as `hasPart`.
- The timeline's events take their place from the first place the entry names, not the first in the list (the first journey is Cyprus, not Antioch), and a range such as "c. 5–10 CE" gives `startDate` 0005 and `endDate` 0010 rather than 0010 alone.
- A manuscript among the sources (a "manuscript", "MS", codex or papyrus) is a `Manuscript`, not a `Book`.
- A photographer or maker recorded as unknown in any wording ("Photographer unknown") is left unnamed, not published as a Person.
- The page number of an archive's later pages counts inside the 50-character title limit; the title is fitted around it.
- The second and later pages of search results name their own address as canonical and in the page node.
- Without mbstring, a phrase in the text links matched in accented capitals still finds its address.
- Two lines of the text-link list for the same phrase in different capitals lead to the first one's address either way; before, the capitals could change the destination.
- A site name so long that it would leave a page's title under ten characters gives way in the title, so the 50-character limit holds on every page, later pages included.

## [2.62.35] - 2026-10-25

### Changed
- The release zip leaves out what the running theme never reads: `content/src/` (the chapter sources), `build.py`, `sblgnt/` (the Greek text the build quotes from), `docs/` (the keyword research), `CHANGELOG.md` and git's own files, about 2.6 MB. `.gitattributes` marks them `export-ignore`, which `git archive` and GitHub's "Download ZIP" both honour, so a zip made either way installs only what the site uses: `content/articles/` (the installer reads them), `assets/docs/` (the Martin notes are served), README.md and UPGRADING.md (the owner reads them beside the theme). Nothing is deleted from an installed theme, and nothing changes for a site that already has the files: a theme must not edit its own folder, and a later upload would put them back.

## [2.62.34] - 2026-10-25

### Added
- Structured data in every kind schema.org has for what the pages hold, whether or not Google reads it (`inc/schema-deep.php`, `inc/seo.php`):
  - Places by their kind: the cities (Tarsus, Damascus, Jerusalem, Rome, Antioch, Corinth, Ephesus, Philippi, Thessalonica, Athens, Caesarea, Lystra, Kufa, Córdoba) are `City`, Galatia, Cilicia, Macedonia and Syria `AdministrativeArea`, Cyprus, Egypt, Malta and Malaysia `Country`.
  - Works of art by their kind: a painting or fresco is a `Painting`, a statue, bust or relief a `Sculpture`, a cartoon a `Drawing`, a codex, papyrus or scroll a `Manuscript`, the map a `Map`; the rest stay `VisualArtwork` with the form named. Sixteen known works and manuscripts (Caravaggio's and Parmigianino's conversions, Rembrandt's prison and self-portrait, Raphael's cartoons, Papyrus 46, Codex Sinaiticus and Alexandrinus, the Isaiah Scroll, the Nag Hammadi library, the Birmingham Qurʾān, the Alexamenos graffito, the Arch of Titus) carry their Wikipedia page as `sameAs`.
  - Photographs: a figure that photographs a place or an object is an `ImageObject` and a `Photograph`; a museum that supplied one is a `Museum`, a library a `Library`. The places photographed are nodes of their own kind, each with the photograph as its `photo` and its Wikipedia page: `Church` (Saint Paul Outside the Walls, the Lateran, Tre Fontane, Saint Paul's Grotto, Santa Costanza, Etchmiadzin, St Paul's in Malacca, St George's in Penang), `Mosque` (the Umayyad Mosque, Habib-i Neccar, the Great Mosque of Kufa), `PlaceOfWorship` (the Dome of the Rock, the Mosque–Cathedral of Córdoba), `LandmarksOrHistoricalBuildings` (Cleopatra's Gate, the Street called Straight, Bab Kisan, the Temple of Apollo, the Library of Celsus, Saint Peter's Square, the catacombs, Pella, the Tomb of Benei Hezir, Herodium, the Arch of Titus, the Areopagus, the Tughrul Tower), a `Cemetery` and a `Museum`.
  - The book's chapters: a `Chapter` node for each chapter the articles are drawn from, numbered from the articles' source files; the book page lists them as `hasPart`, and every article names its chapter beside the book in `isBasedOn`.
  - Quotations in their languages: the Greek of each scripture block as a `Quotation` in `grc` based on the SBL Greek New Testament, the Qurʾān in Arabic based on the Qurʾān, the hadith reports in Arabic.
  - Tables (`Table`, named by their column heads), the article's side rail (`WPSideBar`, with its sections), a `ReadAction` on every article and a `BuyAction` on the book, the Journal's year and month pages with `temporalCoverage`, the gallery page with its images as `associatedMedia`.
  - The timeline: each event with its `location` where the entry names a place the site knows, its `startDate`, and the list's `temporalCoverage`; the study guide with its `EducationalAudience`, language and what it `teaches`; the sources by kind (`Book`, `ScholarlyArticle`, `WebPage`, `Photograph`); the 2023 edition as a `Book` edition (`bookEdition`, `exampleOfWork` the book, published 30 July 2023) and the page's main entity.
  - The site with its `audience`, the author with `knowsLanguage`, the publisher with its registration number as an `identifier`.
  - Forty more linked entities a text can mention, each joining the graph only when the page names it: Philo, Josephus, Tacitus, Marcion, Epiphanius, Irenaeus, Origen, Ignatius, Hegesippus, Augustine, Constantine, Felix, Festus, Agrippa, Gallio, Ananias, Silas, Apollos, Luther, Calvin, Jefferson, Nietzsche, Baur, Spong, al-Faruqi, al-Shahrastānī, al-Thaʿlabī, al-Ṭabarī, Ibn Kathīr, Ibn Taymiyyah, Kairanawi and Shabbir Akhtar; Ephesians, Colossians, 2 Thessalonians, 1 and 2 Timothy, Titus, Hebrews, 2 Peter, the Gospel of Thomas, the Talmud, Ṣaḥīḥ al-Bukhārī, Ṣaḥīḥ Muslim, al-Tirmidhī, the Musnad and the SBL Greek New Testament; the Ebionites and the Nazarenes as `Organization`; the councils of Nicaea and Jerusalem as `Event`.

## [2.62.33] - 2026-10-25

The theme checked, page by page on a local WordPress with the site's content, against Google's Search Engine Optimization Starter Guide and its list of the structured data Google Search supports. Every page in the XML sitemap has a title and a description of its own within the lengths Google shows, one h1, a canonical link that names itself, and alt text on every image; the 404 page answers 404; search results are not indexed; the Article, BreadcrumbList, Organization, ProfilePage and image-metadata nodes carry every property Google requires. What the check found is fixed here.

### Fixed
- The front page had no canonical link (WordPress writes one for single posts and pages only). It names itself now.
- The second and later pages of a section (`/category/the-man/page/2/`) carried the first page's title and description, which the guide counts as duplicates. They now read "The man: Paul of Tarsus, page 2" and "Page 2. Who was Paul the apostle? ...".
- The author archive (`/author/<name>/`) repeated the sections' listings under a second address with no description, and the users appeared in the XML sitemap. The site has one author: the archive now goes to the author's page (else the front page) with a permanent redirect, and the users are left out of the sitemap.
- The date archives of articles (`/2026/08/`), another repeat of the listings, ask not to be indexed. The Journal's own month and year pages are untouched.
- On a section page the chapter titles were h3 straight under the h1, a missing level in the outline. They are h2 there, and remain h3 on the front page under each section's h2.
- From the CodeAnt reviews of the two earlier pull requests, each checked against the code first: the error-page drop-ins are written through a temporary name unique to the request, so two administrators' requests cannot cross; Install or update pressed while another request holds the sync lock says so, instead of reporting success; a force-deleted Journal entry clears the month index (the post row is gone by `deleted_post`, so the type is read from the object the hook passes); search terms are matched longest first, so "Paul" no longer cuts "Paulus" short; the page node of search results and of the later pages of a section carries the same address as the canonical; the reading-order cache keeps the listed and unfiltered lists apart, so an unlisted article's navigation is whole; the Contact page's summary follows the same baseline rule as every page's; `build.py` escapes the Bible text as it is set, so a cache written before the check is covered; in the text links, an inline `<q>` counts as a quotation, and the text is walked in its own order so the first mention on the page is the one linked whatever the order of the list.
- The Journal's year and month pages (`/journal/2026/`, `/journal/2026/09/`) showed the whole Journal under the Journal page's title, description and canonical: `add_rewrite_tag()` registers a query variable only when it is given no query of its own, and the theme's date tags carried one, so WordPress dropped `journal_year` and `journal_monthnum` on reading the address. The two are registered as query variables now; a year or month page lists its own entries, is titled "Journal: September 2026", describes that period and names its own address as canonical.

## [2.62.32] - 2026-10-25

### Added
- Links in the text to the author's other sites, bestofislam.org and injil.help (`inc/links.php`, Theme Options, Links). Where an article, a Journal entry or a page names a thing those sites treat at length, the first mention in the running text links to the page there: the Ebionites and the Nazarenes to injil.help's page on the Ebionites, the Islamic Dilemma to its answer, the Gospel of Thomas and each of the four gospels to their pages, the Synoptic Gospels to the synoptic problem, the false apostles, the Jerusalem church, the seven letters, the table from heaven and the Injīl likewise; Matthew 5:17 to Best of Islam's "Paul and the Law", Quran 4:157 and the crucifixion to "The crucifixion and the Quran", the Son of God and the Trinity to "Why Muslims believe that Jesus is not God", the Talmud and midrash to the borrowing claims, Papyrus 46 to manuscript transmission, 2 Peter to the page on 2 Peter, Ibn Isḥāq to the Sira, the Dome of the Rock to its inscriptions. Twenty-eight phrases, one per line as `phrase | address`, in a field the owner can edit.
- The links are made as the text renders, so every article carries them, an edited one included, and the stored text is untouched. A phrase is matched whole, capitals aside, in the running text only: never inside a link, a heading, a quotation, a caption, a footnote, a reference mark, a table, Arabic or Greek, or a tag. Each address is linked once a page, at the first mention of any of its phrases, up to eight a page (a setting). A page never links to itself. Options `text_links` (on), `text_links_max` (8), `text_links_map`.

## [2.62.31] - 2026-10-25

Findings of a review of the whole codebase, each checked against the code before it was changed.

### Security
- The private login address (`inc/hide-login.php`) let a request through when the address said `action=postpass` and a password was posted, without looking at the posted action. wp-login.php reads the action from the merged request, where a posted value wins, so a POST to the public wp-login.php carrying `action=login` reached the login handler, and the form it drew named the private address. The posted action, when there is one, must now be `postpass` too.
- The error-page drop-ins (`inc/dropins.php`) were written into wp-content on any page load, a visitor's included. They are written when an administrator loads an admin page, through a temporary file moved into place, and a failed write is tried again rather than recorded as done. On a network only the main site writes or removes them.
- The login address and the search base on Settings, Permalinks are saved only for a user who may manage options, in addition to the nonce.
- wp-login.php is recognised whatever its capitals, for servers with case-insensitive file systems.
- The Answers index escapes the heading ids it rebuilds, and the login page escapes the site name in its heading.

### Fixed
- Install or update on Theme Options, Content runs under the same lock as the automatic sync and records the content version it reached, so a press of the button during a sync in another tab cannot create the articles twice, and the next page load does not run the whole pass again.
- The first install no longer replaces a site title chosen before the theme arrived; only an empty title, or the WordPress installer's own, takes the theme's.
- A page summary the owner blanked stays blank once a baseline for it is recorded; before, it was refilled from the manifest on every sync.
- The header menu is still recognised as the theme's, and so rebuilt, after the Journal has been renamed.
- The structured data, canonical link and og:url of an archive name the archive itself, page number included: the Journal page, a date or author archive and the later pages of a section were described as the first post in their loop, or as page one.
- Unlisted posts stay out of a request that names posts (`post__in`, a REST request with `include=`), where WordPress ignores `post__not_in`.
- Search highlighting matches the plain text and escapes each piece, so a term such as "quot" or "amp" no longer splits an entity into visible junk. The result numbering follows the query's page size.
- A search sent to its clean address keeps its other query variables, so the second page of results stays the second page. A search base whose rewrite rules were never built (the option imported from the plugin) has them built on the next admin page load.
- The redirect to the private login address with its closing slash keeps the percent-encoding of `redirect_to` and `login`.
- Rank Math's structured-data filter is handled when it passes something other than an array; the search title and description are not saved on autosaves and revisions; the dashboard reads the sync status without notices.
- `build.py` reads and writes its files as UTF-8 whatever the locale, escapes the Bible text it fetches before setting it in HTML, stops with a message when the fetch fails, and loses a dead expression.

### Performance
- The reading-order query (`paulus_chapters()`), asked for from five places on an article, runs once a request. The structured-data pass encodes the graph once for its lookups instead of once per entity, and the entity mentions of a text are found once. Option reads no longer rebuild the defaults each time. The Journal's month index is cached for a day and cleared when an entry is saved or removed.

### Removed
- `paulus_redirect_old_page_slugs()`, unhooked since redirects were left to the site owner.

### Changed
- `screenshot.png` is captured again from this release, at 1200 by 900 (rendered at double resolution and scaled down) from WordPress 7.1.3 with the site's content installed by the theme's own installer, composed as before: the header and the hero only, the hero given the frame's height beneath the header, its text starting close under the header's border and the portrait, at 665 pixels, standing on the lower border. The site itself is unchanged.

## [2.62.30] - 2026-10-25

### Added
- Application passwords (the per-application passwords WordPress offers under Users, Profile for the REST API and XML-RPC) are off by default: the theme answers `wp_is_application_passwords_available` with false, so the section is not shown and an existing application password is not accepted. A switch on Theme Options, Login turns them back on (option `login_app_passwords`).

### Fixed
- The `<title>` of the search results page took the search terms as typed. Through `pre_get_document_title` that text bypasses the escaping WordPress applies to its own title, so a search for markup was printed as markup. The terms are stripped of tags first.

## [2.62.29] - 2026-10-10

### Changed
- The licence file is one flowing document. `LICENSES.md` now says in about 860 words what the theme is made of and on what terms (the GPL v2 or later for the theme's code, the four built-in plugins, the two scripts, the typefaces and the Quran font's conditions, the icons and the images), with links to the licences themselves in place of the reproduced texts. The earlier file, with every licence text word for word, is in the repository history at commit `97246e5`. It also states plainly that the free personal-use fonts (Dubidam, Dubidam Arabic) and Sabon Next LT need commercial or web licences for a public site, and that the LinkedIn and Scribd icons need the credit "Icons by Font Awesome (fontawesome.com), CC BY 4.0".
- Documentation brought up to date: the README (installation, site architecture with the Questions, Paul at a glance and Journal addresses, the Reading options, the structure of the folders, the structured data table, the photograph count, and new sections on the Questions and glance pages, the keyword research, the error pages, and quotations, italics, the honorific and Arabic script); UPGRADING.md (a note for 2.62.18 to 2.62.29: the error pages, new pages and refresh of edited text, the sync lock, the image list, fonts, reading options and licences); and the `readme.txt` changelog from 2.62.18 on.

## [2.62.28] - 2026-10-10

### Changed
- One licence file. The twelve licence texts that sat in `licenses/` and beside the fonts (SIL Open Font License for Cinzel and EB Garamond, Apache for Special Elite, Dubidam Arabic, KFGQPC, html2pdf.js and its bundle notices, Lightbox2, the built-in plugins, the icon pack, the Met's open access terms and the portraits) are now sections of `LICENSES.md` at the root (Markdown, each text word for word in its own code block), with the GPL v2 or later notice for the theme's own code at the top and notes for the fonts that have no licence file. The `licenses/` folder is gone. Terms are unchanged by the merge.

## [2.62.27] - 2026-10-10

### Changed
- Arabic script is now set in three fonts by what it is: Quranic verses in KFGQPC Hafs Uthmanic Script (the Mushaf script of the King Fahd Glorious Quran Printing Complex), hadiths in Dubidam Arabic, and everything else in Arabic in Arslan Wessam. The 16 Quranic verses (the measure; borrowings from the rabbis, part 2; the religion of Paul today; the verdict; the flesh, part 2; the Quran as witness, parts 1 and 2) carry the class `quran`; the 5 hadith passages (the hadith qudsi and the report of the prison called Būlus among them) carry `hadith`. The earlier choice of Dubidam Arabic as the default for all Arabic is withdrawn, and the families are in `theme.json` as `quran`, `hadith` and `arabic`.
- Quotations no longer set emphasised words (transliterations, titles) in italics.
- The KFGQPC font is bundled as WOFF2 (107 KB, from 298 KB). Every glyph outline, advance width and character-map entry was compared with the supplied TrueType file and is identical; the font's digital-signature table is left out, which WOFF2 cannot carry. Its licence (free to use, copy and distribute; no selling, modifying or altering) is reproduced in `licenses/kfgqpc-hafs-uthmanic-script.txt`. Every other bundled font was already WOFF2.
- Licences: the README and readme.txt now say that the theme's code is GPL v2 or later and that the bundled fonts, illustrations and photographs keep the licences of their owners. A licence belongs to its owner, so none of them is relicensed.

## [2.62.26] - 2026-10-10

### Changed
- Arabic script is set in Dubidam Arabic, in the light, regular and bold cuts supplied by the author (`assets/fonts/dubidam-arabic-*.woff2`), with Arslan Wessam beneath it. Text and quotations use the regular cut (the page body is set at weight 300, so Arabic is pinned to 400 for legibility), and bold Arabic the bold. The free edition replaces Arabic-Indic digits, the Arabic semicolon and question mark, quotation marks and dashes with a watermark, so the font's `unicode-range` lists only the 96 letters and marks it draws properly; digits, punctuation and the characters it lacks (the ﷺ ligature, some Quranic marks, 56 uses in the text) come from Arslan Wessam. Licence note in `licenses/dubidam-arabic.txt` and the README: the free edition is for personal use, and a public site that sells a book needs NamelaType's commercial licence.

## [2.62.25] - 2026-10-10

### Changed
- Quotations are redrawn in the theme's own language: a tablet with a double rule above and below, a wash of the scheme's surface colour, an oxblood opening mark in Cinzel, and the quoted words in roman Garamond, left-aligned at the full measure. A quotation with a reference sets it in the label face, in capitals, after a dash, on the right. Scripture blocks (the Greek over the English, with the accent rule) are unchanged. In print a quotation keeps the plain left rule.
- No italics where a passage has to be read: quotations, the editor's note on Martin's notes, the book blurb and subtitle, the teaser subtitle, the 404 line, the empty Journal message and the login tagline are set in roman. Emphasis and titles marked in the text itself keep theirs.

## [2.62.24] - 2026-10-10

### Fixed
Findings from the CodeAnt reviews of the earlier pull requests, each checked against the code first.
- The quotation style added for "Paul of Tarsus at a glance" applied to every classless blockquote on the site, which would have shrunk and right-aligned the last paragraph of any one-paragraph quotation (Akhtar's, Akyol's). It now applies only to a quotation marked `paulus-quote`.
- The section addresses in the structured data used the wrong anchors for articles and Journal entries (the rail's `s-` ids) and for pages without ids. They now come from the headings the page really renders, and a heading with no address is listed without one. Checked on 88 pages: every address resolves.
- A Journal entry or article that names "James" (the son of Zebedee, say) no longer links to James, the brother of Jesus; the pattern now needs "the brother", "the Lord's brother" or "the Just".
- The 404 page no longer lists a page that is a draft or private.
- The structure sync's lock was a transient checked and then set in two steps, so two simultaneous administrator requests could both run it and create a page twice. The lock is now claimed atomically (adding an option fails if it exists) and a lock over a minute old is taken over.
- Sites that never recorded a content hash for a changed text (churches, glossary, Martin's notes, the Questions and glance pages and Akyol's article) now still refresh: the earlier shipped texts are listed in `prior_hashes`.
- "Paul of Tarsus at a glance" cited Acts 21:39 for his birth; Acts 22:3 says he was born in Tarsus, and 21:39 only names it as his city. The ivory plaque of the sixth or seventh century was said to be "a century or two" before the medallion of about 1100; it is five centuries.
- The front page's questions section now links to the Questions page as well as the Answers. The 2.62.20 note that the Questions page was linked from the front-page cards was wrong: the cards belong to the Site map page.

## [2.62.23] - 2026-10-10

### Added
- The honorific after the name of ʿĪsā ibn Maryam is shown in calligraphy (ʿalayhi al-salām, "peace be upon him"), from the author's artwork (`assets/images/alayhi-al-salam.webp`). It is drawn as a mask in the colour of the text, so it follows every colour scheme and prints. The words stay in the stored text and in the page, hidden from the eye and open to screen readers, search engines and copying; a browser that cannot draw the mask shows them as written. It replaces "(ʿalayhi al-salām, peace be upon him)" and "(ʿalayhi al-salām)" straight after his name at render time (`inc/honorific.php`); other names that take the phrase, such as Ādam and Mūsā, keep the words.
- Reading progress options on Theme Options, Reading: which pages show the bar (articles, Journal entries, pages), its position (top or bottom of the screen), its height (1 to 12 pixels) and its colour and track colour (hex codes; left empty they follow the colour scheme). The bar is chosen on the server, so a page that should not have it never loads it. Defaults keep the old behaviour: articles and Journal entries, at the top, 3 pixels, scheme colours.

## [2.62.22] - 2026-10-10

### Added
- Five images of Paul from Wikimedia Commons, each with its author, licence and source link in the figure's credit line: the marble statue in the Grotto of Saint Paul at Rabat, Malta (CC BY-SA 4.0, Augustyński); a painted statue of Paul with a scroll and a sword (CC BY 3.0, Jayzl Nebre-Villfania); Gregorio Fernández's carving of 1606 for the high altar of San Miguel y San Julián, Valladolid (CC BY-SA 3.0, 3Félix); a Byzantine ivory plaque of Paul, Musée de Cluny (CC BY-SA 3.0, Clio20); and a panel attributed to Lucas van Leyden, about 1520, oil on panel, Yale University Art Gallery 1961.52 (public domain). They stand in "Paul in the churches", in four new sections ("The attributes fixed", "Carved for the altar", "The grotto at Rabat", and the ivory under "The Byzantine saint"), and three of them also in "Paul of Tarsus at a glance".
- A portrait of Dale B. Martin on his Journal entry and on the page of his notes, drawn from a still of the author's video in the site's engraving style (head and shoulders, ink hatching on ochre paper, oxblood on the collar), credited "Portrait by MENJ, drawn from a still of his video".

### Changed
- `assets/files.json` is written for the current version again (it had stayed at 2.62.17, which switched off the clean-up of images a release no longer ships); it lists all 256 images.

## [2.62.21] - 2026-10-10

### Added
- A page, "Paul of Tarsus at a glance: story, facts and timeline" (`/paul-at-a-glance/`): the story of Saul and Paul in the Bible, ten facts, his names, journeys, letters and teachings, death, legacy, five quotations (King James Version), pictures, Paul and Jesus, Paul in Islam, and the primary sources, each section linked to its evidence. Written to answer the non-question searches (story, facts, biography, travels, legacy, quotes, images).
- Six more questions on the Questions page: the apostle to the Gentiles, whether Paul is a Jewish name, the thorn in the flesh, whether he was a homosexual (no source says so), Paul vs Jesus, and whether he sat on the Sanhedrin. The headings take in the phrasings people search ("Saul vs Paul", "Did Paul persecute Christians?", "What caused Paul to stop persecuting and become a missionary?").
- Seven glossary entries: Apostle to the Gentiles, Cilicia, Corinth, Ephesus, Paul the Apostle, Paulinism and Saul of Tarsus.

### Added (continued)
- Mustafa Akyol in "Modern voices from al-Kairanawi to Akhtar": a section giving his view that Paul was no conspirator and that the one informed Islamic critique is that he parted ways with Judaism too much, quoted from *The Islamic Jesus* (St. Martin's Press, 2017), pp. 56–57, with the site's answer. The concluding paragraph now speaks of "the other scholars here". He is also in the Sources and in the structured data as a named person.

### Changed
- Search titles and descriptions rewritten for eighteen pages and articles from the keyword research: who Paul was, Tarsus, Saul the persecutor, the Damascus road and its three accounts, whether he was an apostle, Saul to Paul, Roman citizenship, whether he founded Christianity, how he died, his letters and books, the timeline, pictures, the section pages, the glossary, the sources and Barnabas. Every description is 160 characters or fewer.
- The keyword map (`docs/keyword-map.csv`) now records, for each of the 1,923 relevant keywords, whether it is worked into the site and on which page. 1,660 are (98% of search volume); the rest are misspellings and names unrelated to Paul, left out on purpose.
- Plain quotations carry their reference as a right-aligned citation line.

## [2.62.20] - 2026-10-10

### Added
- A Questions page, "Questions about Paul of Tarsus" (`/questions/`): 21 short answers to the questions people search for most (who Paul was, Saul and Paul, the name's meaning, birth and appearance, marriage, Jew and Pharisee, Roman citizen, meeting Jesus, the Twelve, who taught him, what he did before his call, Damascus, his death, the founder of Christianity, why he mattered, his arrests, the letters, his teaching, whether he was real, Islam, his wrongs). Each links to the full evidence; the page has its own index, anchors and FAQPage markup like Answers, and is linked from the Site map cards and the 404 page. Chosen from the Semrush question export (708 questions, folded into 21 intents); the full keyword list is classified in `docs/keyword-map.csv` (2,170 keywords: cluster, where each is used, 258 marked irrelevant with the reason: places, schools and parishes, feast days and patronage, films, study aids, other languages and names).
- Structured data across the site: every section heading as a WebPageElement with its anchor; each footnote as a linked CreativeWork citation; the people, places and works a page names (ʿĪsā ibn Maryam, Muḥammad ﷺ, Peter, James, Barnabas, Gamaliel, Stephen, Luke, Clement, Eusebius, Nero, the cities of Paul's journeys, his letters, the Gospels, the Quran, the Torah and the Tanakh) as `mentions`, each linked to its Wikipedia page; the Quiz on the study guide no longer carries a property schema.org does not allow on it. Checked on 88 pages against the current schema.org vocabulary: no unknown types or properties, no dangling references.
- The end of Dale B. Martin's notes is marked: after the last heading ("E. Why does Luke not seem to know Paul's letters?") a centred ellipsis and an editor's note, set in a ruled panel with its own label, say that the notes stop there and link to this site's answer. Marked as editorial, apart from his text.
- A Journal entry, "Did Paul ever meet Jesus?" (about 450 words, dated 10 October 2026): Paul never met Jesus in his life on earth, and the one meeting he claims, after the crucifixion, has no witness but himself. It cites 1 Corinthians 9:1 and 15:5–8, Galatians 1:11–19, 2 Corinthians 5:16, and Acts 1:21–22, 9:7, 22:9 and 26:12–18, and links to the Damascus road, the three accounts compared, and "A self-appointed apostle". Content version 2.62.20.

## [2.62.19] - 2026-10-10

### Fixed
- The error pages are copied into wp-content on the first page load after an install or update, not only when the admin is opened, so they exist before WordPress needs them.
- The theme always loads WordPress's navigation stylesheet under its own handle; the earlier check for whether WordPress had queued it did not trigger when WordPress queued it but never printed it.

## [2.62.18] - 2026-10-10

### Fixed
- The header menu showing both the open and close buttons and a bulleted list on wide screens when WordPress does not print its navigation stylesheet. The theme now loads that stylesheet itself, and keeps the desktop menu inline with its own rules as well.

### Added
- Error pages in the site's own dress, for when WordPress cannot run the theme: maintenance (`maintenance.php`), database error (`db-error.php`) and PHP fatal error (`php-error.php`). The theme copies them from its `dropins` folder into wp-content, filling in the site name and addresses; a file there that the theme did not write is left alone, and switching themes removes them. They carry the parchment ground between meander bands, the card with the accent on its upper edge and the site's faces, with colours as variables in `assets/css/error-page.css` (ochre, and the ink scheme for dark displays). The maintenance and database pages reload themselves every minute.

## [2.62.17] - 2026-10-09

### Added
- Bernardo Daddi's *Saint Paul and a Group of Worshippers* (Florence, 1333; National Gallery of Art, Washington, 1937.1.3) in "Paul in the churches", section "The sword and the book", placed in date order ahead of the Burgundian statue. The image is the gallery's open-access (CC0) file, credited as the gallery asks: AVIF at 1000 px, WebP at 720 px.
- Figure credits from nga.gov read "via the National Gallery of Art's collection".
- The panel's white surround removed: the image is cut to the shape of the gabled frame, and shaped figures drop the square border and shadow for one that follows the outline.
- Captions under tall (portrait) figures run to a reading width of up to 36rem, centred under the image, instead of being squeezed to the image's own width.

- A Media tab in Theme Options with two switches, both on by default: WordPress makes no resized copies of new uploads (thumbnail, medium, large and the other registered sizes), and no reduced "-scaled" copy of images over 2560 pixels. Each upload is kept as the original file only. Copies made before this release stay on disk until removed by hand.

- Every article and page with three or more sections (all but the front page) has a numbered table of contents above its first section, a # anchor link on every section heading, and a "Back to top" link at the end of each section that returns to the contents. They are built from the page's headings as it renders, so a hand-edited copy gets them too. A page can be left out through the `paulus_page_contents` filter. The Answers page keeps its own index of questions and "All questions" links, now set in the same tablet design.
- The contents are set as a Roman inscribed tablet (tabula ansata): a double-ruled frame with dovetail handles, "Contents" in Roman capitals between interpuncts, and sections numbered in Roman numerals. With the first-century ornament on, the tablet takes the limestone face of the title panels, a meander band runs under the heading, and each numeral is struck on a bronze prutah, as are the counts. "Back to top" is set in Roman capitals beside a small prutah arrow. The side rail on wide screens no longer repeats the section list ("In this article") where the contents tablet shows it; it keeps the series parts and the apparatus links, and lists sections only in an article with fewer than three. Contents entries are set ragged right, never justified. Checked on desktop, tablet (portrait and landscape) and phone across articles, the Answers, Study questions, Sources, legal, book and author pages.

### Removed
- The note at the foot of "Paul in the churches" saying every photograph came from Wikimedia Commons. Each caption already carries its own credit, licence and source link, and the note was no longer accurate now that images also come from the Met and the National Gallery of Art.

### Changed
- The book's Malay title is written "Paulus Perosak Risalah Al-Masih", without a colon, in the settings default, the book page's search title and description, the citations in three articles and the theme notes. A one-time upgrade corrects the stored setting where it still holds the colon form; earlier shipped values are listed so unedited copies update.

## [2.62.16] - 2026-10-02

### Added

From the owner's copy of E. P. Sanders's Britannica article on Paul. Each quotation is taken word for word from that page. Sanders is named in the text; the encyclopedia appears only in the footnotes.
- How Paul came to own the New Testament:
  - his measure of Paul's share: about half of the New Testament "stems from Paul and the people whom he influenced", and Paul is "often considered to be the most important person after Jesus in the history of Christianity";
  - his "Only 7 of the 13 letters… can be accepted as being entirely authentic" as the authority for the site's existing sentence on the seven letters.
- The three accounts compared, new section "The conflict conceded": Paul "states that he saw the Lord" while "Acts claims that near Damascus he saw a blinding bright light" (1 Corinthians 9:1, KJV verified); Acts "secondhand", "sometimes in direct conflict with the letters".
- The parting with Barnabas: the division of labour with the pillars judged "a political bargain not to interfere in each other's spheres". The existing note on Galatians 1:16 and 2:7–9 stays on its own sentence.
- His points the site already makes in its own words, on the curse on rival preachers and the tradition of execution under Nero, were not added again.
- The second file supplied, the Islamic Paradigm article, was already answered in 2.62.14–15.

### Fixed

- Dale B. Martin's notes were still cited informally, 'notes on "Luke" and Paul, 2019', in seven articles; 2.61.2 had corrected only two places. Each article now gives the full form at its first citation, naming the section cited, and "Martin, op. cit." thereafter.
- Tested across all 56 articles: no informal citation remains, every footnote resolves, no raw shortcode; the changed articles update on sync (previous texts recorded).

## [2.62.15] - 2026-10-02

### Changed

At the owner's direction, the material of 2.62.14 now carries a footnote for every claim, and each quotation in its original language beside its translation.
- "Eye hath not seen" (Borrowings from the rabbis, part 2):
  - 1 Corinthians 2:9 in the SBL Greek beside the KJV.
  - Isaiah 64 in full, the Masoretic Hebrew of 64:3 beside the KJV of 64:4, so the original and translation correspond word for word.
  - The hadith qudsī in Arabic (*Ṣaḥīḥ Muslim* 2824a) and Qurʾān 32:17 in Arabic beside Saheeh International.
  - Footnotes added for the comparison of Isaiah with Paul, and for the argument answered: the Islamic Paradigm article, "Allah Says He Sent Paul the Apostle as a Messenger", Point #4.
  - The aside on Midrash Tehillim removed: Sefaria refused automated access, so the reference could not be verified (NOT_FOUND), and the argument does not rest on it.
- "Al-Ṣaff 61:14, and the argument from early sympathy" (Paul's own titles):
  - al-Qurṭubī quoted in Arabic with translation and cited to vol. 18, p. 81, as the Islamweb text gives it; its record names no edition, so none is claimed.
  - The two arguments answered are cited to the same article, Points #2 and #3.
  - Sayf placed in the second Islamic century on the authority of Sean Anthony, *Der Islam* 85 (2010); Ibn Isḥāq's death in 767 from *Encyclopaedia Britannica*. These replace the unsourced "around 800".
  - The hadith "no prophet between me and him" in Arabic with translation.
  - The retold Christian narrative cited to Ibn Isḥāq's list of envoys, Guillaume, p. 653.

### Fixed

- The Islamic tradition, part 1: the hadith "there has been no prophet between me and him" was cited as *Ṣaḥīḥ al-Bukhārī* 3258. In sunnah.com's numbering it is 3442 (Book 60, Hadith 112), verified, and is now cited so.
- Tested: the three articles update on sync (previous texts recorded); every footnote resolves; the Greek, Hebrew and Arabic render; the prose passes the house rules.

## [2.62.14] - 2026-10-02

### Added

Answers to an article the owner supplied, "Allah says Paul the Apostle is his Messenger". It argues from Qurʾān 36:14 and 61:14, from early chroniclers, and from a hadith qudsī. 36:14 and Ibn Isḥāq were already answered; the rest is now.
- Paul's own titles, and the tafsīr of Yā Sīn, new section "Al-Ṣaff 61:14, and the argument from early sympathy".
  - In al-Qurṭubī's commentary on 61:14, read in his text, the believers' victory is explained through the coming of the Prophet (Ibn ʿAbbās), over the factions that called ʿĪsā God or the son of God, and by proof (Zayd ibn ʿAlī, Qatādah). Paul appears only after a weaker view introduced "it is said", within Ibn Isḥāq's list of envoys.
  - The "early sympathy" thesis is answered by chronology: Sayf ibn ʿUmar wrote within a generation of Ibn Isḥāq, and the Prophet's judgment that no prophet stands between him and ʿĪsā is older than both. The neutral reports retell the Christian narrative and pronounce no verdict.
  - Linked to The disciples, The early Islamic record and the first part of the Islamic tradition.

### Fixed

- Borrowings from the rabbis, "Eye hath not seen", rewritten.
  - It said 1 Corinthians 2:9 "exists in neither the Torah nor any book of the prophets", and that its words are rabbinic. The Hebrew it quoted, עַיִן לֹא־רָאָתָה אֱלֹהִים זוּלָתְךָ, is Isaiah 64:3 (64:4 in the KJV), verified against the Masoretic text; Midrash Tehillim quotes Isaiah.
  - The section now argues from what is true. Paul cites the words "as it is written". Jerome traced them to Isaiah, against those who named an apocryphal Revelation of Elijah, and conceded that "the apostle has not rendered his original word for word" (Letter 57, §9, verified). Paul changed Isaiah's "him that waiteth for him" to "them that love him", added a clause on the heart, and still called his wording written.
  - It also answers the claim that God quotes Paul in the hadith qudsī "I have prepared for My righteous servants…" (*Forty Hadith Qudsi* 37; *Ṣaḥīḥ Muslim* 2824a, which names its confirmation in Qurʾān 32:17). By Paul's own "as it is written", the form stood in a text older than his letter.
- Tested: both articles update on sync (previous texts recorded); footnotes and cross-links resolve; the new prose passes the house rules.

## [2.62.13] - 2026-09-30

### Fixed

- The early Islamic record, al-Qummī: the English translation gave "Martiyān (Marcion)" where the Arabic (تمرتيان) and the transliteration have Tamartiyān. It now reads "Tamartiyān (Marcion)". Found while checking, at the owner's question, that the site gives Sayf ibn ʿUmar and al-Qummī in full. It does: al-Qummī's report in Arabic, transliteration and translation (*Tafsīr*, vol. 1, p. 49), and Sayf's report with van Koningsveld and Sean Anthony, matching the book's notes 402 and 403.

## [2.62.12] - 2026-09-30

### Fixed

- The book page's search title restored to the book's full name, "Paulus: Perosak Risalah Al-Masih", at the owner's direction. It had been shortened in 2.62.10 to meet the title limit. The book's name is never shortened or altered; the README records it as the one exception.
  - The shortened form is listed among earlier shipped values, so an installed site takes the full name back.
  - Rendered: "Paulus: Perosak Risalah Al-Masih | Apostle of Doom" (50 characters, within the theme's trim limit, so shown whole).

## [2.62.11] - 2026-09-30

### Changed

- The theme manages no redirects, at the owner's direction.
  - When the sync renames an article or page (`was_slug`), it removes WordPress's record of the old slug, from which WordPress would otherwise redirect.
  - The theme's own redirect for renamed pages, `paulus_redirect_old_page_slugs()`, is no longer hooked.
  - Old addresses return 404 until the owner redirects them.
  - Tested from the live site's state: the Ibn Ḥazm article renamed in place, one copy, no old-slug record; `/the-witnesses/from-ibn-hazm-to-al-faruqi/` returns 404 and the new address serves the article.

## [2.62.10] - 2026-09-30

### Changed

- Search titles and meta descriptions reviewed across all 75 articles and pages against the owner's rules: a title under 50 characters including " | Apostle of Doom", a description under 130 including its call to action.
  - 33 titles rewritten to 31 characters or fewer, keeping each article's key terms.
  - Four descriptions sat at exactly 130; each lost a word or two.
  - Measured as served on WordPress 7.1.2: the longest title is 49 characters, the longest description 129.
- The Islamic tradition, part 5: the address follows the title of 2.62.9, `/from-ibn-hazm-to-al-faruqi/` becoming `/ibn-hazm-and-al-thalabi/`. Its four internal links are updated.

### Fixed

- Articles could not be renamed. The manifest's `was` key records a renamed content file, not a slug, and a first attempt left two copies of the article on the test site, one at each address.
  - Articles now take `was_slug`, as pages already did: the sync renames the existing post in place, keeping its ID, content and history, and WordPress records the old slug.
  - Tested: one post, the old address returning 301 to the new.
- New search titles and descriptions did not reach existing articles. The sync replaces a stored value only when it is empty or one the theme shipped before (`prior_meta`), and the replaced values had never been recorded.
  - 101 earlier shipped values are now listed: those of 2.62.9 and of 2.60.1, the 2.62.0 values of "The measure", and article titles stored as search titles by earlier releases.
  - Values typed in by hand are still kept.

## [2.62.9] - 2026-09-30

### Fixed

- Two titles that misdescribed their articles since the restructure of 2.61.0, found by setting every title beside the sections its article holds. The owner identified inaccurate titles as the real problem behind the repetition he noticed.
  - The Islamic tradition, part 5: "From Ibn Ḥazm to Isma'il R. al Faruqi" became "Ibn Ḥazm and al-Thaʿlabī". Al Faruqi moved to part 6 when the article was divided. SEO title to match.
  - The character, part 2: "Slaves, Caesar and the witnesses of conscience" became "Women, slaves, Caesar and the witnesses of conscience". The article opens with "Women, by the school of Paul", which the title omitted.
  - That article's meta description and lead still promised "the verdict of Jefferson, Bentham and Shaw", moved to "The hostile witnesses" in 2.62.5. Both are rewritten to what the page holds.
  - Addresses unchanged. Tested: an existing site takes the new titles and descriptions on sync.

### Changed

- Modern voices: al Faruqi's "Christianism, the religion of Paul, Athanasius, Tertullian, Augustine, of the imperial Roman Church" (*Al Tawhid*, p. 159) restored at the owner's direction, word for word as before. The other changes of 2.62.8 stand.

## [2.62.8] - 2026-09-30

### Changed

"Modern voices, from al-Kairanawī to Shabbir Akhtar", after the owner noticed repetition on the live pages of the Islamic tradition's last two parts. The two parts share no section; the repetition was within part 2. It stated the verdict that Paul founded or corrupted Christianity five times in succession, two of them echoes.
- Riḍā said it twice: "the first to lay down this Christian creed" (vol. 6, p. 45) and "laid the foundation of the present Christian religion" (vol. 10, p. 293). He also retold the account of Paul entering among the Christians to corrupt them from within, the tale part 1 has just told through al-Thaʿlabī. Vol. 6, p. 45 now points back to part 1: Riḍā "accepted the old account of Paul's feigned conversion, which al-Thaʿlabī tells". Vol. 10 stays as his one statement of the verdict, in Arabic.
- Al Faruqi's "Christianism, the religion of Paul, Athanasius, Tertullian, Augustine" (*Al Tawhid*, p. 159), added in 2.61.5, removed as a further statement of the same verdict. His analysis of Paul's doctrine of sin stays.
- Kept, each adding its own point: al-Kairanawī via Riḍā (the forbidden made lawful), Jauhar (the theology of the cross), the Persian authors (the verdict as common ground).
- The verdict now appears twice on the page, where it appeared five times.

### Fixed

- Three notes in part 2 gave the Waardenburg volume in full. The second and third now take the short form, "in Waardenburg (ed.), op. cit.".
- The pointer links to the top of part 1. The heading's anchor carries the encoded letter ʿ (`s-al-tha%ca%bflabi`), which the link shortcode would encode twice.
- Tested: the page updates on sync (previous text recorded); footnotes resolve; no raw shortcode.

## [2.62.7] - 2026-09-29

### Added

- "The Greek body and the Jewish bed": the owner's section "The undefiled bed", placed after the Talmud material and before "The thorn in the flesh", which keeps each subject together and leaves the handoff to the next part at the end.
  - Every citation verified live:
    - Revelation 14:4, Hebrews 13:4 (ἀμίαντος in the SBL Greek), 1 Timothy 4:1–3 and Matthew 19:12 (KJV);
    - Qurʾān 57:27 and 30:21 (Arabic and Saheeh International);
    - *Ṣaḥīḥ al-Bukhārī* 5063 and 5073, in sunnah.com's exact wording;
    - Eusebius, *Church History* 6.8.1–3, NPNF: "in too literal and extreme a sense"; Demetrius "admired greatly the daring nature of the act".
  - Goulder's wording, "had the gift of celibate continence and wished others did too", verified in the project's copy of the book, and his reading of the 144,000 as Jewish Christians confirmed. That copy has no page numbers, so pp. 65–67 stand on the owner's citation.
  - The link in note 3 was given its closing slash.
- Study questions for "The measure" (six) and "The hostile witnesses" (five), in reading order; both articles now link to their own sets. The Malaysia questions moved under Count 6, retitled, after the article's move in 2.61.0. The guide now holds 132 questions.

### Changed

- Privacy Policy, Terms of Use and DMCA: reviewed against the theme and the live site, and set to publish while still untouched drafts (`publish_if_draft`), as the Contact page is. A draft edited by hand stays a draft.
  - The Privacy Policy's claims hold. Google's tag runs on the live site through Site Kit. Fonts and images are served locally: the one Cloudflare address in the theme is an unused setting inside the bundled PDF library. The reading position is kept for 60 days (`60 * 864e5`). The share buttons are plain links.
- Tested on WordPress 7.1.2:
  - the untouched Privacy Policy and DMCA drafts published, and a hand-edited Terms of Use draft stayed a draft;
  - both questions links reach their sets;
  - the new section renders with every footnote resolved;
  - structured data validates.

## [2.62.6] - 2026-09-29

### Changed

The continuity pass, completing the owner's request that the text connect. Every article's opening and closing was read in reading order across the three sections. Most junctions already connect: a part closes on the question the next answers, and Count IV hands to Count V on the question of revelation or plagiarism. Eight did not, and each gained one sentence:
- Profile, part 2: from the uncertain family to the city the sources describe.
- The Roman, part 2: "The name and the tongues served Paul in speech; the citizenship served him in law."
- Count II closes into Count III: Paul answered the disciples' opposition by remaking his message, the third count (linked).
- Count III closes into Count IV: where the doctrines came from, revelation or the schools of his day (linked).
- Count V, part 3: the gospels took form after the letters and bear their mark.
- The revelation, part 2: missionaries answer the Qurʾān's witness with a dilemma.
- The Islamic tradition, part 1: "the witnesses so far" now includes the revelation, which precedes it since 2.61.0.
- The Islamic tradition, part 2: the tradition turned first to the titles Paul claimed.

No bridge restates what its article goes on to argue. Each passes the house rules.

Tested: the changed articles update on sync (previous texts recorded). Across all 56 articles, internal links resolve, footnotes resolve, and no raw shortcode is visible.

## [2.62.5] - 2026-09-29

### Changed

Repetitions removed across the case, at the owner's direction: each point made in one place, other places pointing to it with a link. A repetition that serves its own article's argument stays, as the owner allowed.
- Audit, across all articles and the main pages: quotations of six or more words in more than one article; verse blocks printed more than once; shared runs of ten or more words; Bible passages cited in three or more articles, each read in context.
- Replaced with pointers:
  - Scripture reprinted:
    - the three Damascus accounts in "Revelation or borrowing?";
    - "all things to all men" in "Them which say they are apostles";
    - Revelation 2:2 in "Twisting the scriptures";
    - Acts 15:19–21 in "James, the brother";
    - Galatians 2:16 in Seven doctrines;
    - four title verses in "Paul's own titles";
    - Galatians 1:12 in "Borrowings from the rabbis".
  - Prose restated: Christian Zionism in the Malaysia article; the Barnabas opening of "By their fruits".
  - Quotations of Wrede in "What the Romans saw", and of Jefferson, Bentham and Shaw in "Women, slaves and Caesar".
- "The hostile witnesses" keeps the three verdicts on Paul as a whole: Jefferson, now with Gaustad's account of his compilation; Wrede; Shaw. Bentham, Nietzsche, Buber and Goulder are named there with links to the articles that quote them.
- "The failed prophet" has a new two-sentence opening that points to the hostile witnesses and turns to its subject. Its Jefferson material moved to "The hostile witnesses", which also takes a compilation title out of the body text.
- Kept by design:
  - "Tarsus, and a persona", which first defines "all things to all men";
  - "Saul the persecutor", which ends on the opening of the vision as a bridge;
  - "The purse", where "being crafty" bears on the money;
  - the comparison table in "The foundations of Pauline doctrine";
  - the high priest's daughter as biography and as motive;
  - the Answers page, Timeline and study guide, which summarise and link by design.

### Fixed

- "Twisting the scriptures" cited Levine and Brettler by "op. cit." with no author; the names are restored. Every "Ibid." and "op. cit." in the changed articles was checked against the note before it.
- Tested: the changed articles update on sync (previous texts recorded). Across all 56 articles: 150 links resolve with no missing anchor, no broken footnote, no raw shortcode. Structured data validates. A re-run of the duplicate check finds only the repetitions kept by design.

## [2.62.4] - 2026-09-29

### Added

- The Witnesses, sixth witness: "The hostile witnesses" (label "The dissenters"), before the closing Testimony. The owner noticed the section had shrunk to five when Malaysia moved to Count VI in 2.61.0.
  - Critics from the Christian and Jewish world Paul's religion shaped, who owed nothing to Islam: Jefferson (1820), Bentham (1823), Nietzsche, Wrede, Buber, Goulder and Shaw.
  - Every quotation and citation is taken exactly as the site already carries it, verified when first added; no new source enters unverified.
  - Framed by the courtroom principle of testimony against interest. It names al Faruqi nowhere, keeping the foundation implicit.

### Changed

- The Witnesses' introduction names its six witnesses in order. The sync now recognises the two earlier shipped versions of that introduction, so an installed site takes the new one; an owner's own wording is still kept. Tested from the live site's current text and from an owner's text.
- The Charges on the front page: "The measure" is set above the grid as "Read first", so the six counts keep two full rows. It had stood alone on a third row since 2.62.0. The section's archive still lists it first as a card.

### Fixed

- Card grids drew a separating rule on the left of every card after the first, including the card that opens each new row. At three columns (861 pixels and wider, the only width with rules), a card that opens a row now takes none. Checked on every card grid of the front page and a section archive.

## [2.62.2] - 2026-09-29

### Changed

At the owner's direction, the site stays firmly based on al Faruqi's principles without stating so.
- "The measure" is rewritten in the site's own voice, retitled "The measure: the standard of this case", with Count I's picture in place of al Faruqi's portrait.
  - Every principle stands in the same order and is applied to Paul the same way, now grounded in the Qurʾān and the Sunnah, each verified live: 4:82, 17:36, 2:111, 30:30, 53:38, 3:50, 99:7–8, 7:32, and *Ṣaḥīḥ al-Bukhārī* 1 / *Muslim* 1907 on intentions.
  - No scholar is named or quoted. Qurʾān 3:50 carries the reconciliation on the law in ʿĪsā's own words: "confirming what was before me of the Torah and to make lawful for you some of what was forbidden to you".
- Glossary: the coinages (Christianism, *epochē*, metareligion, peccatism) removed; "Transvaluation" defined in plain terms (29 terms).
- Sources: the section presenting al Faruqi's works as the site's measure removed. His works return to "Muslim scholarship", still listed since the site cites them.
- The portrait leaves the featured-image set and stays as the figure in Modern voices.
- Al Faruqi's quotations as a scholar, in four articles, are unchanged; the count sentences and The Verdict already spoke only of "the measure".
- The README records the foundation for this and later work, marked as internal and not stated on the site.
- Tested: The measure names no scholar and every footnote resolves. The count links reach their section anchors. No page presents al Faruqi as the site's framework, by a site-wide search. Structured data validates.

## [2.62.1] - 2026-09-29

### Added

From the owner's copy of al Faruqi, *Divine Transcendence and Its Expression* (Kuala Lumpur: ABIM, 1983). Each passage was read against the page image; the scan runs three pages ahead of the printed numbers.
- The site's existing quotation from it ("Christian thought has not yet outgrown its linkage to the mystery religions") verified at p. 21, as cited.
- The measure, "The unity of truth": transcendence as the heart of *tawḥīd*.
  - Every human is "endowed with a *fitrah*, i.e., an innate *sensus communis*, by which to understand that God is, that He is One, and that He is transcendent" (p. 22).
  - Applied to Paul's Christ "in the form of God" (Philippians 2:6, 10).
- "Lord" before the Spirit: al Faruqi on how the titles changed meaning.
  - "Son of man" meant a well-bred and noble man, and "Lord" a form of address that "implies respect and honor but not divinity" (pp. 11, 13).
  - Sonship becomes metaphysical only in John and Paul: "This fact bears evidence of the foreign Greek source of the new meaning imposed upon the Hebrew/Aramaic word" (p. 11).
  - "If Paul and other men with Hellenized minds misunderstood the term as meaning God, the fact tells about him, not about Jesus" (p. 13).
  - The printed "methaphysical" on p. 11 is a typesetting slip, so that clause is paraphrased and the clean sentence after it quoted.
- Tested: both pages update on sync (previous texts recorded), footnotes resolve, structured data validates.

## [2.62.0] - 2026-09-29

### Added

The site founded on the thought of Isma'il Raji al Faruqi, at the owner's direction: his works at its core, explicitly and implicitly.

- "The measure: al Faruqi's standard for this case", a new article opening The Charges, with al Faruqi's portrait as its picture. Framed by Qurʾān 3:64 ("a word that is equitable between us and you"), verified in Arabic.
  - It sets out his method: *epochē*, then judgment by overarching principles (*Christian Ethics*, pp. 3–8).
  - It sets out his principles, each quoted from its printed page:
    - the unity of God and of truth, with its three rules of method (*Al Tawhid*, p. 43);
    - man's innocence (p. 67);
    - the ethic of intention (p. 74);
    - the metareligious principles that actual being is good and malleable, its perfection a human burden (*Christian Ethics*, pp. 27–30);
    - world-affirmation (*Al Tawhid*, p. 82).
  - It applies each principle to Paul, and closes with the charges mapped to the principle each tests.
- The reconciliation on the law, as the owner directed: ʿĪsā ibn Maryam upheld the law and restored its purpose, the ethic of intention against the literalism of his day (al Faruqi, *Al Tawhid*, p. 74). Paul abolished the law and put a dogma of salvation by the cross in its place: the Christianist transvaluation (*Christian Ethics*, Part Two, pp. 157ff.). Both hold.
- Each count's first article now names, in one sentence after its opening paragraph, the principle it tests, linked to its section of "The measure". The Verdict opens as the judgment the measure delivers.
- Glossary: Christianism, *epochē*, metareligion, peccatism, transvaluation, in al Faruqi's senses (33 terms).
- Sources: a first section, "The measure: the works of Isma'il Raji al Faruqi". His works moved up from "Muslim scholarship", *Al Tawhid* corrected to the second edition the site cites (a duplicate entry merged), and "The Muslim Family" added.
- The README records the editorial foundation, so later work argues from the same principles.
- Tested on WordPress 7.1.2:
  - "The measure" is first in The Charges, with its picture and 13 footnotes.
  - Across 63 pages, 166 links resolve with no missing anchor, and no raw shortcode is visible.
  - The changed pages update on sync (previous texts recorded), and structured data validates.
  - Every new passage passes the house rules; "al Faruqi" is unhyphenated throughout.

## [2.61.5] - 2026-09-29

### Added

From the owner's copies of four books by Isma'il R. al Faruqi. Every quotation was read against the printed page image, not the OCR text, and cited to its printed page (the *Christian Ethics* scan runs 13 pages ahead of the printed numbers, a constant offset confirmed at four numbered pages).
- Modern voices, "Isma'il R. al Faruqi":
  - His analysis of Paul's doctrine of sin, from *Christian Ethics* (1967): "Jesus never entertained the peccatist thesis" (p. 203).
  - Romans 5:20 "clearly suggests the working of his blasphemously constructive mind" (p. 204).
  - The doctrine made man "the utterly powerless creature that Christianist salvation theory requires him to be", "sheer construction, designed to serve dogma" (pp. 205–206).
  - His later verdict in *Al Tawhid* (2nd ed., 1992): a new religiosity "transformed the religion of Jesus into Christianism, the religion of Paul, Athanasius, Tertullian, Augustine" (p. 159).
- Seven doctrines, "Two gods in place of one": *barnash*, "son of man", "acquired in St. Paul a mysterious metaphysical dimension" (*Al Tawhid*, p. 22).
- Women, slaves and Caesar, after 1 Timothy 2:11–15: "St. Paul's condemnation of woman as the vehicle through which death came into the world … is totally absent in Islam. Woman, therefore, is innocent." (*Essential Writings*, ed. Imtiyaz Yusuf, 2021, p. 182; the essay "The Muslim Family", first published in *Islam: Religion, Practice, Culture & World Order*.)
- Deliberately not used, as errors a critic could correct:
  - *Islam and the Problem of Israel*, p. 13, credits Paul with the "outcry that Athens had nothing to do with Jerusalem", which is Tertullian's.
  - *Christian Ethics*, p. 204, reads Paul's quotation "I will destroy the wisdom of the wise" (1 Corinthians 1:19, from Isaiah 29:14) against the rise of Cyrus, which is the setting of Isaiah 44:25.
  - Al Faruqi's own view that Jesus emancipated his followers from Jewish law (p. 119) is not presented as agreeing with the site's case.
- Tested: the three articles update on sync (previous texts recorded); footnote chains resolve, with "op. cit." where the preceding note cites two works; no raw shortcode; structured data validates; "al Faruqi" unhyphenated throughout.

## [2.61.4] - 2026-09-29

### Added

- Modern voices, "Isma'il R. al Faruqi": the owner's black-and-white portrait of al Faruqi (1921–1986) heads the section, before his assessment of Paul; the figure of his grave follows later in the section as before.
  - Credited "Photographer unknown, Public domain". It was supplied to the owner as a public-domain photograph; its original publication and photographer are not recorded.
  - `licenses/portraits.txt` records that basis, so the credit's grounds are on file should its status ever be questioned.
  - The pale scan border was trimmed on all four edges. The figure is AVIF, 1,121 by 1,400 pixels, with a 720-pixel WebP in its `srcset`; it opens in the lightbox and is described in the structured data. The name is written without a hyphen, as the site writes it.
- Tested: the portrait loads under the section heading with its caption and credit; the article updates on sync (its previous text recorded); structured data validates.

## [2.61.3] - 2026-09-29

### Fixed

- `[paulus_link]` looked pages up with `get_page_by_path()`, which finds a child page only by its full path. So links to the Appendices' own pages printed their bare slug as plain text, with no link. The owner noticed it in the citation of Dale B. Martin's notes. It now finds the published page or article by name wherever it sits.
  - The three affected targets now link: Martin's notes, The 2023 edition, and Why Luke does not know Paul's letters.
  - All 38 link targets on the site render as links.
- 72 link shortcodes in 11 articles were written without their closing slash (`[paulus_link slug="x"]`). WordPress reads such a tag as the start of a wrapped link and pairs it with a later closing tag, swallowing or garbling the text between. Readers saw "See ." with the link gone, or raw shortcode text, in The citizenship and the appeal to Caesar, The character of Paul, and Women, slaves and Caesar.
  - Every opening tag followed by another opening tag before any closing tag is now self-closing; genuinely wrapped links are untouched.
  - Fixed in sources and built pages alike. The previous texts are recorded, so the sync updates unedited copies.
- The earlier link crawl followed only rendered links, so text that should have been a link passed unseen. The release checks now also search every page's visible text for raw shortcodes and bare link slugs.
  - Tested across 66 pages (all 54 articles and the main pages): 3,182 links rendered, no raw shortcode or slug visible.

## [2.61.2] - 2026-09-29

### Added

The rest of the owner's Riḍā citations, as requested.
- Modern voices:
  - Riḍā took Paul's own letters as evidence that the corruption of the Injīl "began in the first century" (Galatians 1:6–7; 2 Corinthians 11:13, which he cites as 11:15–16 in the Arabic numbering). KJV verified; *Tafsīr al-Manār*, vol. 6, p. 240.
  - His reading of the quarrel with Barnabas: the two parted "on the reality of the teaching of the Messiah", and without Barnabas the apostles "would not have trusted his claim of repentance and faith" (vol. 6, pp. 240–241).
  - Riḍā's appeal to the Gospel of Barnabas remains left out.
- The Qurʾān as witness, "The crucifixion": Riḍā's finding that the story "has no connected chain" (*sanad muttaṣil*) to those it is reported from, and that its reporters "are not known with certainty" (vol. 6, p. 45).

### Fixed

- Dale B. Martin's notes were cited informally, as 'notes on "Luke" and Paul, 2019', in the Answers page and in "Why Luke does not know Paul's letters". The notes as received confirm the details, which the Appendices page also records. They are now cited in full: "'Luke' versus Paul," unpublished notes toward a book, written 18 March 2019 and revised 31 May and 5 June 2019, sent to the author in early 2023, with a link to the Appendices page. The year was right; the rest was missing.
- Tested: all four changed pages update on sync; footnote chains checked (Ibid. and op. cit. each resolve on the page); structured data validates.

## [2.61.1] - 2026-09-29

### Added

- "Your edits", in the dashboard's Paulus panel, at the owner's request.
  - The content sync refreshes an article only when its text matches a version the theme shipped; an article edited by hand is left alone, which until now happened silently. Those articles are now recorded (`paulus_kept_edits`) and listed, each linked to its editor.
  - Each has two choices. "Use the theme's text" replaces the body with the current text. "Keep mine" hides it until the theme's own text for that article changes again (`paulus_kept_edits_dismissed`).
  - An article that was divided in 2.61.0 carries a warning: keeping the old text repeats the sections that now open its next part.
  - An article that matches the theme, or is updated, leaves the list by itself. The choices are nonce-checked and need the right to edit the article.
- Tested on WordPress 7.1.2 from the 2.60.1 state, with two divided articles edited by hand.
  - The sync left both alone and listed them with the warning, along with a Journal entry carrying a paragraph added in an earlier test. That was a genuine edit: the stored text matched the theme byte for byte up to the added paragraph.
  - "Use the theme's text" gave the Damascus road exactly the theme's text. "Keep mine" kept the edit to The flesh and removed it from the list.

## [2.61.0] - 2026-09-29

### Changed

The case restructured, at the owner's request, so that it can be read slowly, one step of the argument at a time.

- 20 long articles divided at their own headings into parts of about 700 to 1,200 words; Twisting the scriptures into three. 33 articles become 54. Each new part takes its first heading as its title and opens on that section's text, so no argument is cut mid-thought.
  - The Man: Who was Paul of Tarsus?, The Roman, The Damascus road, A self-appointed apostle, The flesh.
  - The Charges: The Jerusalem Council, By their fruits, Seven doctrines, The letters of a man, Five hundred witnesses, Borrowings from the rabbis, How Paul came to own the New Testament, The gospels and the new covenant, Twisting the scriptures, The church that followed Paul, The failed prophet.
  - The Witnesses: No prophet between me and ʿĪsā, The early Islamic record, From Ibn Ḥazm to al Faruqi, The Qurʾān as witness.
  - Every first part keeps its address, so existing links and rankings stand; new parts have new addresses. Standalone articles that divided (the profile, The Roman, The Qurʾān as witness) became two-part series. Every series was renumbered in reading order.
- Order corrected in two places. The Qurʾān as witness now comes before the Islamic tradition, whose scholars read it. The religion of Paul in Malaysia and Southeast Asia moves to The Charges as the close of Count VI, after The religion of Paul today; its old address redirects (301).
- Each new part has its own title, SEO title, meta description (at most 130 characters) and lead, checked against its text; later parts reuse their article's picture. First parts whose descriptions named material that moved were rewritten to match what they now hold. Two first parts were retitled: The Roman: name and tongue; The Jerusalem Council; Seven doctrines: God, the cross and faith.
- Cross-references re-pointed: five links into sections that moved (the Answers page, the Timeline, The Qurʾān as witness). Footnotes cut from their antecedents were checked on every page; none was left orphaned.
- A part without its own study questions now links to those of the nearest earlier part of its series, the article it was divided from; previously it took the first set in the series.

### Added

- The modern Muslim critique of Paul, opening Modern voices: Raḥmatullāh al-Kairanawī (the Agra debate, 1854; in Arabic from 1867), Rashīd Riḍā, Muhammad Ali Jauhar, and the Persian authors, from Jacques Waardenburg (ed.), *Muslim Perceptions of Other Religions* (Oxford University Press, 1999), pp. 234, 255, 273–275. Riḍā in his own words, from the owner's citations, each verified on Islamweb's text of *Tafsīr al-Manār* (al-Hayʾa al-Miṣriyya al-ʿĀmma lil-Kitāb, 1990): vol. 6, p. 45; vol. 6, pp. 240–241; vol. 10, p. 293 (the page the owner's note lacked), set in Arabic with its translation. Vol. 9, p. 215 is attributed to al-Kairanawī, quoted in the part of the commentary taken from his treatise, as its headings show. Riḍā's appeal to the Gospel of Barnabas is deliberately left out.
- The three accounts compared: "Who hunted Paul at Damascus?" Paul blames the governor of King Aretas (2 Corinthians 11:32–33); Luke blames the Jews, with the disciples lowering him (Acts 9:23–25). KJV verified.
- A death the scriptures never record: the 2009 radiocarbon dating Pope Benedict XVI announced, and Ulderico Santamaria, director of the Vatican Museums' diagnostic laboratory, saying the result "doesn't make certain, but also doesn't exclude" (CNN, 29 June 2009; National Catholic Reporter, 3 July 2009).
- What the Romans saw: William Wrede's verdict, Paul "the second founder of Christianity" (*Paul*, trans. Lummis, 1907, p. 179).
- Seven doctrines: Martin Buber's *emunah* and *pistis*, from the Internet Encyclopedia of Philosophy, with the scholarly challenge to his philology noted.
- The Timeline: Aretas IV (reigned to about 40 CE) and Gallio, proconsul of Achaia about 51–52 CE by the Delphi inscription (Bible Odyssey), the one fixed date in Paul's life.

### Fixed

- The Verdict cited Michael Gary Duncan by "op. cit." with no full citation on the page; it is now given in full.

### Tested

On WordPress 7.1.2 from the 2.60.1 state, in one sync:
- All 54 articles exist, each in its section with correct series numbering and a picture. First parts were updated (their previous texts recorded).
- The Malaysia article's old address redirects 301.
- Across the 54 articles and the main pages: 153 internal links resolve, no section anchor is missing, every footnote has its target.
- Every article's questions link points to its own set. Structured data validates (1,507 nodes, no problems).
- Every passage written is clear of banned words, contrastive negation, contractions and em dashes.

## [2.60.1] - 2026-09-28

### Added

At the owner's direction, three arguments raised in the debate transcripts, written from verified sources.

- The failed prophet, after the Torah's test (Deuteronomy 18:22):
  - The same chapter names the end of the presumptuous prophet, "even that prophet shall die" (Deuteronomy 18:20).
  - The Prophet Muhammad ﷺ died an old man, at sixty-three (*Ṣaḥīḥ al-Bukhārī*, no. 3536, from ʿĀʾishah).
  - Paul died under the executioner's sword, beheaded in Rome (Eusebius, *Church History* 2.25.5).
  - The passage closes by joining this to the article's existing argument from the unfulfilled prophecy: Paul's end fails the Torah's test twice over.
- Seven doctrines, "Two gods in place of one": the foundation Paul laid for the Trinity, in his own words. He made ʿĪsā ibn Maryam a figure who existed "in the form of God", before whose name "every knee should bow" (Philippians 2:6, 10).
- Owning the New Testament, "Paul wrote first": the earliest complete copy of the New Testament, Codex Sinaiticus, dates from the middle of the fourth century, about three hundred years after ʿĪsā ibn Maryam (University of Birmingham, Codex Sinaiticus project).
- Verified live: Deuteronomy 18:20 and 18:22 and Philippians 2:6 and 2:10–11 (KJV); al-Bukhārī 3536 (sunnah.com); Eusebius 2.25.5 (the standard translation); the dating of Codex Sinaiticus (University of Birmingham; St Catherine's Monastery). Each rebuilt article was compared word by word with its previous version: only the new material changed. The previous texts are recorded, so the sync updates unedited copies.

## [2.60.0] - 2026-09-28

### Added

The two arguments about Paul that the owner's nine debate transcripts return to most often, answered from primary sources. The transcripts themselves (anonymous auto-captions) are cited nowhere.

- The Qurʾān as witness, new section "The Injīl and the letters", on the missionaries' "Islamic dilemma". The dilemma is a *petitio principii*: it assumes that the Qurʾān's Injīl is the New Testament. The Qurʾān defines the Injīl as a book God revealed (Āl ʿImrān 3:3) and gave to ʿĪsā ibn Maryam (al-Māʾidah 5:46). Thirteen of the New Testament's twenty-seven books are letters in Paul's name, with Hebrews long counted a fourteenth. The People of the Injīl are bidden to judge "by what Allah has revealed therein" (5:47), and the Qurʾān comes as "a criterion over" the scripture before it (5:48).
- The Qurʾān as witness, "The disciples", extended with the rest of al-Ṣaff 61:14 and Āl ʿImrān 3:55, against the missionary reading that the church which prevailed must be that of ʿĪsā's followers.
  - Al-Ṭabarī on 61:14 records from Ibn ʿAbbās (through Saʿīd ibn Jubayr) that ʿĪsā's followers split three ways, and that the two factions of disbelief killed the believing one. He explains the victory as the Prophet's confirmation of its witness, a victory of proof. A footnote notes the report's anachronistic sect names.
  - Al-Ṭabarī on 3:55 reads "those who follow you" as the people of Islam, with Qatādah (Shākir ed., vol. 6, no. 7149). He records Ibn Zayd's contrary view, stated openly (no. 7155).
  - Ibn Kathīr concludes that the Muslims are the true believers in ʿĪsā.
- Answers: "Does the Qurʾān confirm the New Testament?" and "Did the Qurʾān promise that the followers of Jesus would prevail?", each linked to its section. The Answers page's FAQ markup now carries 16 questions.
- Verified live: the five verses in Arabic and Saheeh International; al-Ṭabarī's Arabic commentary on both verses, and Ibn Kathīr's (abridged English), through the quran.com interface. The Arabic excerpts were cut by word position from the Uthmani edition and each confirmed an exact extract, after typed Arabic was found to differ from the edition in its diacritics. Report numbers are cited where the edition's page markers could not fix a page.
- Audited to the house rules: no banned word, contrastive negation, contraction or em dash; one Latinism. The previous texts of both pages are recorded, so the sync updates unedited copies.

## [2.59.6] - 2026-09-26

### Added

- Paul in the churches, "The sword and the book": the owner's photograph of the Met's *Saint Paul*, Circle of Claus de Werve, about 1420–30, French (Burgundian), limestone with traces of paint, 22.31.1. It is the Met's own primary image (DP144066); public domain (CC0), checked against the Museum's record. It stands before Tadolini's nineteenth-century statue, with a paragraph: tradition had fixed the attributes by the fifteenth century (bald and long-bearded, a book for his letters, a sword for the manner of his death), and the statue stood in the de Plaine family's private chapel at Poligny. The figure is AVIF at 1,050 by 1,400 pixels with a 720-pixel WebP in its `srcset`, opens in the lightbox, and is described in the structured data. The previous page text is recorded, so the sync updates an unedited copy.

### Fixed

- A figure's credit named every source "Wikimedia Commons". It now names the site the link goes to: Wikimedia Commons, the Met's collection, or the site's own name.
- The theme-folder clean-up of 2.59.1 trusted `assets/files.json` whatever it held. A list that did not match the theme's files would have removed shipped images: in testing, a stale list removed the two new images. The list now records the theme version it was written for, and the clean-up acts only when that version matches the running theme; a stale list, or one from before lists carried their version, removes nothing. Tested: a stale list removed nothing and kept the new images; the matching list removed one planted stray and nothing else.

## [2.59.5] - 2026-09-26

### Changed

- Appendices, "Why 'Apostle of Doom'", rewritten to the owner's voice profile (menj-voice-profile), with the anti-ai-writing-style line rules and a sprinkling of the Faruqian register.
  - Editorial *we* throughout, in place of the third-person "the site"; the piece names its purpose in its second sentence (*in shāʾ Allāh*, God willing).
  - The opponent's frame refused: once disputed, Paul's self-given title is carried in scare quotes ("apostle").
  - Islamic framing brackets: Sūrah al-Baqarah 2:79 opens the section ("So woe to those who write the scripture with their own hands, then say, 'This is from God'"), in the wording the site already uses and checked against the Arabic. The ḥadīth stands at the point of judgment. The verse's second half closes it ("woe to them for what their hands have written"), under an H3 verdict.
  - Honorifics as the site uses them: *ʿalayhi al-salām* after ʿĪsā ibn Maryam, ﷺ after the Prophet.
  - Faruqian register: two Latinisms at their pivots. *Ex concessis* is paired, as the book pairs its methods, with *al-iḥtijāj bi-kalām al-khaṣm ʿalayh* (in Arabic, transliterated and translated), arguing against an opponent with his own words, at the argument from Paul's own Greek. *In nuce* stands at the verdict.
- Audited: no banned word, contrastive negation, contraction or em dash; paragraphs of one to three sentences; sentence lengths from 7 to 57 words. The previous text is recorded, so the sync updates an unedited copy.

## [2.59.4] - 2026-09-26

### Added

- Appendices: a section, "Why 'Apostle of Doom'", above the list of appendices (no new page), from the owner's account of the name.
  - "Apostle" is the title Paul gave himself (Galatians 1:1, 12).
  - "Doom" names the ruin his teaching brought on the message of ʿĪsā ibn Maryam, linked to the Charges.
  - It names the end awaiting his followers. The hadith of the prison in Hell called Būlus (Jāmiʿ al-Tirmidhī, no. 2492, graded ḥasan) is given in Arabic, transliterated and translated. It is presented as the echo the book weighs, since the report speaks of the arrogant and names no man; linked to the early Islamic record.
  - It is the New Testament's word ἀπώλεια, destruction, which Paul turned on his opponents (Philippians 3:19; cf. Matthew 7:13).
  - It is the end Paul foretold within his lifetime, which never came (1 Thessalonians 4:15–17; 1 Corinthians 7:29, 31), linked to the failed prophet.
- Every quotation was checked live: the KJV wording of each verse, the Greek against the SBL Greek New Testament, and the hadith's Arabic and grade against sunnah.com. Verse numbers and the book's title are in footnotes. One Latinism, *in nuce*, sits at the closing verdict. No contraction, contrastive negation, triad or em dash. The page's lead now names the section; the page's previous text is recorded, so the sync updates an unedited copy.

### Fixed

- `[paulus_link]` linked only to pages and articles and fell back to plain text for anything else. It now links to a section of the case (a category) when no page or article has the name.

## [2.59.3] - 2026-09-26

### Fixed

- The image conversion of 2.59.0 deleted a featured image's old file before uploading its AVIF. Had an upload failed, the entry would have been left with no file. It now writes and checks the new file first and deletes the old one only then; a failed upload leaves the entry exactly as it was, and the conversion is tried again. On the live site, the update step had not reached the conversion, so no file was lost: all 50 media entries load, checked through the REST interface.
- The live site had not taken any content update since 2.56.0: About the Author kept its first text and had no photograph, and none of the pictures added since 2.58.1 were in its media library. The cause cannot be seen from outside. The update step is now resumable and observable, so it cannot fail unseen.
  - A time budget: image imports and conversions stop after about 15 seconds per page load (`paulus_sync_budget`), well inside PHP's usual limit, and continue on the next. The version is recorded only once every image is done; housekeeping waits for that.
  - Stage notes, with errors caught and recorded, and a shutdown check that records fatal errors PHP cannot catch (the time limit, memory).
  - The dashboard's Paulus panel shows "Content sync": up to date, waiting to run, in progress with the images still to do, or stopped with the stage and the error.
- Tested on WordPress 7.1.2 in the live site's condition: theme media back to JPEG, the new pictures absent, content 2.56.0, with a 6-second budget and 0.5-second thumbnails. Five page loads finished it (12 conversions each, then the new pictures), no entry ever without its file, and the version recorded only at the end. About the Author then had its photograph and current text.

## [2.59.2] - 2026-09-26

### Added

- Old image files are removed the moment the theme is activated, at the owner's request. The housekeeping of 2.59.1 runs on `after_switch_theme`, across the uploads and the theme's own image folders.
- The same happens when the active theme is updated to a new version, where no activation takes place. A hook fired during the update would run the old version's code before the new files and their list exist, so the new version runs the clean-up on the first admin page it serves, once per version (`paulus_housekeeping_version`).
- Tested on WordPress 7.1.2. On activation, three planted old files (a figure and an illustration in the theme folder, a copy in the uploads) were removed, and the owner's file kept. On the first admin page after an update, three more were removed and the version recorded. A later admin page does not run it again.

## [2.59.1] - 2026-09-26

### Added

- Image housekeeping, at the owner's request: unused files are removed from the live site automatically, after each content update and weekly through WP-Cron (`paulus_image_housekeeping`, scheduled while the theme is active, cleared when another theme is switched in).
  - The uploads: superseded copies of the theme's own illustrations that no media entry uses, as in 2.59.0, now run weekly as well as once per version.
  - The theme folder: images in its own image folders (`assets/images`, `assets/images/church`, `assets/social`) that this version does not ship, by the list in `assets/files.json`, written at packaging (240 files). A theme uploaded by FTP, or unzipped over the old folder, overwrites files but deletes none, so images a newer version dropped would otherwise stay.
  - The owner's own uploads, used or not, are never removed.
  - Each run is recorded; the dashboard widget shows the last run, the files it removed, the total, and the next run.
- Tested on WordPress 7.1.2, with the event fired as WP-Cron fires it. Two strays in the theme folder (a JPEG illustration and a full-size WebP figure of the previous version) and one in the uploads were removed; all 240 shipped files remain; an unused file of the owner's was kept; the schedule is cleared on switching themes.

### Fixed

- WP-Cron passes an empty argument to an event scheduled without any, which the housekeeping read as "not forced", so a scheduled run would have skipped the uploads once they had been cleaned for the version. The scheduled run now always forces it.

## [2.59.0] - 2026-09-26

### Changed

- Images, at the owner's direction: AVIF for large images, WebP for small ones.
  - 55 featured images and illustrations, 1,024–1,600 pixels, from JPEG to AVIF at quality 60: 11.7 MB to 6.0 MB. The engravings' fine lines keep that quality.
  - 63 full-size figures from WebP to AVIF at quality 50: about 11.8 MB to 7.9 MB. They were re-encoded from the original WebP files, never twice. The quality was chosen by measurement on six figures: 36 per cent smaller than WebP with SSIM of 0.954 or better, where 42 fell to 0.926.
  - The hero cutout to AVIF, keeping its transparency.
  - The smaller widths stay WebP: figures at 720, the hero at 480 and 720, the author's portrait at 240, the 96-pixel icon.
  - The publisher logo and site icon stay PNG, which structured data and home-screen icons require.
  - What visitors load falls by about 9.5 MB, a third.
- Link previews use JPEG copies (`assets/social/`, 1,024 pixels, quality 75), since Facebook, WhatsApp, LinkedIn and X do not show AVIF: the theme's own tags, and Rank Math's through `rank_math/opengraph/{facebook,twitter}/image_array`, with the type set to `image/jpeg`. A page without an image, the front page and the Journal page among them, had published no preview; it now takes the portrait's copy unless a default is set in Rank Math.
- Dimensions are read from `assets/images/sizes.json` (184 images), so figures keep their width and height on servers whose PHP cannot read AVIF (before 8.2).
- The old files are removed. On sync, each featured image of the theme's still held as JPEG in the media library is converted in its own entry: the old file and every size WordPress made from it are deleted first (`wp_delete_attachment_files()`), the AVIF goes in, the file type becomes `image/avif`, the ID stays. A one-time clean-up (`paulus_cleanup_image_residue()`) then removes superseded copies earlier refreshes left in the uploads folder: files named after a bundled illustration, in JPEG or WebP, that no media entry uses. The owner's files are never touched. The theme itself no longer ships the JPEG illustrations or the full-size WebP figures.
- Tested on WordPress 7.1.2 with the media library of the previous releases. Before: 56 theme JPEG and WebP files in uploads. After: none, and 54 entries, all AVIF with no missing file. No page's featured-image ID changed (54 of 54). A planted leftover was removed; two files of the owner's (one named like an illustration) were kept. Across eight page types: 41 AVIF, 13 WebP and 13 PNG requests, no broken image. Figures serve AVIF with the WebP variant in `srcset`; the hero likewise. Link previews are JPEG and load. Structured data validates.

## [2.58.7] - 2026-09-26

### Changed

- The search form carries two different Greek words, at the owner's direction, where 2.58.6 had kept one: the button's rollover returns (ΖΗΤΕΙΤΕ, "seek", Matthew 7:7), and the field's label takes a word of its own, ΕΡΑΥΝΑΤΕ ("search", John 5:39, "Search the scriptures"; the SBL text's Koine spelling ἐραυνᾶτε, checked against it), the New Testament's verb for searching texts closely. It joins the register as `search-label`. It is a second-person plural present form read as an imperative, standing on its own as ΖΗΤΕΙΤΕ does. The label keeps its style (EB Garamond capitals, widely spaced, in the accent colour, centred against the field). Checked on the header's search panel and on the results page: each word appears once, the button keeps its width (133 pixels), and a phone shows no sideways scrolling.

## [2.58.6] - 2026-09-26

### Changed

- The search form showed ΖΗΤΕΙΤΕ twice, as the Greek label beside the field and again on the Search button's rollover (added in 2.52.3), as the owner noticed. The label keeps it, standing as the form's inscription as the site's pages and sections carry theirs; the button stays in English, with no rollover or tooltip. This holds in the header's search panel and on the search results page, which share the form.

## [2.58.5] - 2026-09-26

### Fixed

- The Koine Greek audited for grammar as standalone labels, all 23 forms in the register. Single words stand in the nominative, the natural case for a label, even where the verse has another (ΚΑΤΗΓΟΡΙΑ, where John 18:29 has κατηγορίαν; ΚΡΙΣΙΣ, ΧΡΟΝΟΙ, ΟΝΟΜΑΤΑ, ΠΗΓΑΙ, ΟΡΟΘΕΣΙΑΙ, ΟΔΗΓΟΣ likewise). The imperatives (ΑΠΟΔΟΤΕ, ΖΗΤΕΙΤΕ, ΑΓΟΡΑΣΑΤΕ, ΕΙΣΕΛΘΑΤΕ), ΓΡΑΦΩ, the participles (ΑΠΟΛΩΛΩΣ, masculine as in Luke 15:24; Ο ΓΡΑΨΑΣ ΤΑΥΤΑ), ΟΙ ΜΑΡΤΥΡΕΣ and the elided ΚΑΤʼ ΙΔΙΑΝ are all well formed. One was not: the header wordmark's ΥΠΕΡΛΙΑΝ ΑΠΟΣΤΟΛΟΣ. ὑπερλίαν is an adverb, and in 2 Corinthians 11:5 and 12:11 it acts as an adjective only in the attributive position between article and noun (τῶν ὑπερλίαν ἀποστόλων); without the article the phrase does not stand. It now reads Ο ΥΠΕΡΛΙΑΝ ΑΠΟΣΤΟΛΟΣ, "the super-apostle". Set at 0.84em with 0.06em spacing, it fits within the English wordmark's width (225 against 233 pixels), so the header keeps its size and the menu its single row at 1,024 pixels.
- Three glosses (the tooltips) now say only what the Greek says. ΒΙΒΛΙΟΝ, "A book, a scroll", where it had read "The book", an article the Greek does not have. ΟΡΟΘΕΣΙΑΙ, "Boundaries", where it had read "The bounds set". ΑΠΟΔΟΤΕ, "Render, give back", where it had read "Render to each his own", words the Greek does not have.

## [2.58.4] - 2026-09-26

### Changed

- Footer bar in the owner's order: About the Author, Terms of Use, Privacy Policy, DMCA, Contact Us, Sitemap. The Contact page is named "Contact Us" in the bar and in the footer's navigation in the structured data only. Its title and every other label stay "Contact" (breadcrumb, Sitemap, browser tab), and its heading stays "Contact Apostle of Doom". Each link keeps its Greek on hover. Structured data validates.

## [2.58.3] - 2026-09-26

### Added

- About the Author joins the footer bar, between DMCA and Contact, with its Koine Greek on hover: Ο ΓΡΑΨΑΣ ΤΑΥΤΑ, "the one who wrote these things", said of the disciple behind the Fourth Gospel (John 21:24, checked against the SBL Greek New Testament). The word joins the register, so the page carries it as its title-panel inscription, and its links in the Sitemap and breadcrumbs carry the swap. The footer's navigation in the structured data lists it. The bar now reads Privacy Policy, Terms of Use, DMCA, About the Author, Contact, Sitemap. It keeps its width on hover (1,180 pixels at desktop) and wraps to three rows on a phone without sideways scrolling. Structured data validates (1,491 nodes).
- Terms of Use was already in the bar with its Greek, ΟΡΟΘΕΣΙΑΙ (Acts 17:26), on the live site as in the theme; unchanged.

## [2.58.2] - 2026-09-26

### Changed

- The pages' lead paragraphs (their excerpts, shown beside the featured image in the title panel since 2.58.0) are rewritten, at the owner's direction. They had been one-line summaries of 6 to 26 words, 12 typically, where the articles' leads run 18 to 38. All eighteen pages, the book page excepted, now have two sentences of 36 to 47 words: what the page holds, and what the reader will find there. Each factual claim was checked against its page (the timeline runs from birth to death; the glossary includes Arabic terms; the Terms permit short quotation with a link; the Martin page carries editor's notes).
- House rules held: no contractions, contrastive negation, em dashes, rhetorical triads or banned words, and no titles of works in the running text.
- The sync updated all eighteen excerpts on a site holding the old ones (WordPress 7.1.2). The index pages that list these excerpts, Reference and Appendices, read well at the new length. The lead is set at 20 pixels on desktop and 17.6 on phones, larger than the body text.

## [2.58.1] - 2026-09-26

### Added

- Every item on the site now shows a featured image beside its lead paragraph in the title panel, at the owner's direction. An audit of all 58 articles, pages, Journal entries and section pages found six without a picture: Privacy Policy, Terms of Use, DMCA, Contact, About the Author and the Journal page. The book page keeps its own panel, the cover beside the title and the book's opening question as its lead.
- All 47 bundled illustrations were already featured elsewhere, and the figures in the articles each appear once already. So five new pictures come from The Metropolitan Museum of Art's Open Access collection, CC0, each public-domain status read from the Museum's record, each object chosen for the page's Greek word:
  - Privacy Policy (ΚΑΤʼ ΙΔΙΑΝ, "privately"): a Roman bronze ring key, 3rd–4th century CE, 98.11.2.
  - Terms of Use: a Roman bronze military diploma of about 149 CE, a grant engraved in Latin, 23.160.32a, b.
  - DMCA (ΑΠΟΔΟΤΕ, "render unto Caesar"): a Roman gold ring with a carnelian portrait of Tiberius, the Caesar of Matthew 22:21, 14–37 CE, 1994.230.7.
  - Contact (ΕΠΙΣΤΟΛΗ, "a letter"): a papyrus letter in Greek, Roman Egypt, early 3rd century CE, 25.8.
  - The Journal (ΓΡΑΦΩ, "I write"): a Roman terracotta inkwell, 1st–2nd century CE, 26.60.34.
- About the Author shows the author's photograph from the 2023 site, squared; it is the largest photograph available (358 by 417 pixels).
- Each picture is squared to 1,024 pixels like the other featured images, with alt text. Each carries its Museum credit and the CC0 dedication in the structured data (registered as figures, so the rule for the site's own illustrations does not credit them to the author); `licenses/met-open-access.txt` lists them. A Cubit measuring rod, first chosen for Terms of Use, was dropped: in a title panel it reads as a thin line.
- Tested on WordPress 7.1.2: every item has both image and lead; structured data validates (1,469 nodes).

## [2.58.0] - 2026-09-26

### Changed

- The Sitemap is redesigned at the owner's direction. The text was too small, the organisation weak, and the page had no pictures or icons.
  - The page now runs at the wide width: its body widens to 1,180 pixels only when it holds the Sitemap, and every other page keeps the 720-pixel reading width.
  - Each section of the case is a card with its picture, Greek inscription, description and article count. Its articles follow in three flowing columns (one on phones), each with its own picture, label and title, and the parts of a series nested beneath the first part, with no entry split between columns.
  - The rest of the site follows as four cards, each with a newly drawn icon in the style of the theme's quill and search marks: scales (the Verdict and the book, now including About the Author), an open book (Reference), a paperclip (Appendices) and the quill (the Journal). They sit four across at desktop width, two by two at tablet width and one per row on phones.
  - Every entry has a picture. An article falls back to the illustration the manifest names should its attached image be missing; the author's page shows the author's portrait and the book's page its cover.
  - Text is larger: titles about 18 pixels, section names 32, descriptions 17, and nothing under 12.8 (the typewriter labels).
  - Checked on WordPress 7.1.2 at 1,440, 1,024 and 390 pixels: no empty or broken picture, no sideways scrolling, headings in one colour, titles aligned.
- Every page now shows its lead paragraph (its excerpt) beside its featured image in the title panel, as articles, sections and Journal entries do. The panel had left it out on pages. Two pages opened their body with nearly the same sentence, Appendices and the Sitemap; those openings are removed. The Sitemap's lead is rewritten for the purpose, and the previous texts and excerpt are recorded, so the sync updates unedited copies.

## [2.57.2] - 2026-09-26

### Changed

- The Contact page's heading reads "Contact Apostle of Doom", at the owner's request, and nothing else changes. A page may now carry a heading of its own (`'heading'` in the manifest), shown in the title panel only. The page's title stays "Contact", and with it every label that uses the title: the browser tab ("Contact | Apostle of Doom"), the breadcrumb, the footer bar and the Sitemap. Checked on WordPress 7.1.2; other pages keep their own headings.

## [2.57.1] - 2026-09-26

### Changed

- The Contact page's text is built into the theme, at the owner's direction. `templates/page-contact.html`, which WordPress applies to the page at `/contact/`, mirrors the page template and sets the theme's file `content/articles/legal-contact.html` as the page body through a new shortcode, `[paulus_theme_page file="…"]`. That shortcode reads only from `content/articles`, with the name stripped to a bare file name. The page shows the theme's text on every site the moment the theme is installed, whatever the page in the database holds; the live site's empty Contact page included. The text is changed by changing that file. It keeps the post-content block's wrapper, so the page has the site's prose width, face and justification, the same as other pages (720 pixels, Sabon Next LT, justified). The page editor shows a notice that the page's text comes from the theme. Tested on WordPress 7.1.2 with the Contact page emptied, as on the live site: the full text renders, with the email, book and DMCA links; other pages keep their own text; structured data validates (1,467 nodes).

## [2.57.0] - 2026-09-26

### Changed

- The Contact page is set up automatically with the theme. It had shipped as a draft with the three legal pages, and on the live site the address held an empty page titled Contact (page 366), which the sync left alone as an existing page, so visitors saw a title and nothing below it. Now the sync creates and publishes the page on a fresh site, fills an empty Contact page already at the address with the theme's text, and publishes an untouched draft. A Contact page holding anything of the owner's is left as it is: text, or a contact-form shortcode or block. Empty means nothing but block comments and blank paragraphs. Two new manifest fields carry it, `fill_if_empty` and `publish_if_draft`. Tested on WordPress 7.1.2 in six cases: an empty published page, an empty page of blank paragraph blocks, the untouched draft, a page holding only a contact-form shortcode, a page the owner wrote, and a fresh site.
- Contact page text: the review note is removed, since the page now publishes itself, and the wording follows the house style. It is in the active voice ("Mohd Elfie Nieshaem Juferi publishes…", "We read every message…"), and the triad "corrections, questions about the sources, and replies" is cut to two items. The previous text is recorded, so the sync updates an unedited copy.
- Privacy Policy, Terms of Use and DMCA still ship as drafts for the owner's review.

## [2.56.3] - 2026-09-25

### Changed

- About the Author, the Journal entry "How Apostle of Doom began" and the note that opens The 2023 edition are rewritten to the owner's English style (anti-ai-writing-style) and the Faruqian register. The 2023 preface and chapter stay as the owner published them.
- The Journal entry dropped one negate-and-replace sentence ("did not run beyond its first chapter… was finished instead"); it now says what happened. Paragraphs run one to three sentences, and sentence length now varies between 5 and 40 words.
- Faruqian register: one Latinism in the Journal entry, *raison d'être*, at the sentence that names the site's founding purpose. The biography and the archival note take none, as the register test requires for non-analytical prose.
- About the Author: shorter paragraphs, a broken rhythm, and the puffery cut ("where readers come to learn and to debate"; "his training in computing serves his work").
- Audited mechanically: no banned word, dead phrase or dead transition; no negate-and-replace, triad or anaphoric run; no contraction or em dash.

### Fixed

- Journal entries the theme ships now take revised text on the next sync, as pages do, while they still hold a text the theme shipped; an entry the owner has edited is left alone. They had been created once and never refreshed. Tested on WordPress 7.1.2 for both cases.

## [2.56.2] - 2026-09-25

### Fixed

- About the Author: the education sentence said the author holds a bachelor's degree, taken from the 2023 page. At the owner's correction it now reads that he studied Computer Science and Information Technology at a private university and holds an Advanced Diploma in Computing, with a specialism in Software Engineering. The page's previous text is recorded, so the sync updates it on sites that installed 2.56.0 (checked on WordPress 7.1.2). The 2.56.0 entry below records what that release shipped.

## [2.56.1] - 2026-09-25

### Changed

- The painting of Paul with a halo from the 2023 edition is credited to its painter, from the source the owner found: Giuseppe Franchi, *Portrait of Saint Paul the Apostle*, oil on canvas, 66 × 51 cm, Pinacoteca Ambrosiana, Milan, inv. 1519 (per Bridgeman Images' record). Verified live: Franchi (about 1550 to 1627/28), a Lombard painter, made a long series of half-length portraits of saints and popes for Cardinal Federico Borromeo, now in the Ambrosiana, oil on canvas at about 51 by 65 cm, recorded in the Lombardy heritage catalogue; the record of this portrait itself could not be read directly (Bridgeman refuses automated access, and the catalogue pages found did not include it). The painting is in the public domain. Updated in the figure record (credit and description), the caption on The 2023 edition (whose previous text is recorded so the sync updates it on sites that installed 2.56.0), and the featured-image list. No link to Bridgeman, which licenses its photographs.

### Fixed

- Structured data: a featured image that is someone else's work was credited to the site's author, under the Terms of Use, by the rule for the site's own illustrations. A featured image that is also a registered figure now takes that figure's credit and licence, whether it stands as a node of its own or is nested in an article (the Journal's entry nests its featured image); the site's own illustrations are credited to the author as before. Checked on The 2023 edition, the Journal entry and an article; structured data validates (1,467 nodes, no unknown term or broken reference).

## [2.56.0] - 2026-09-25

### Added

From the site's backup of 21 August 2023 (the WordPress database and uploads of the site as it opened on 30 July 2023), at the owner's direction:

- Journal: "How Apostle of Doom began" (25 September 2026), from the 2023 page "About Apostle of Doom": the site's opening as an English book in progress, its Malay origin, the plan to publish free with a PDF to follow, its purpose and the maxim al-kufr millatun wāḥidah (in Arabic script, transliterated and translated), what it published, and how the Malay book came to be published by Langgam Fikir in 2025. First person, as the Journal's entries are; the working titles and the book in footnotes.
- About the Author (`/about-the-author/`), from the 2023 page "About The Author", rewritten: early life and education (San Jose, 1980; Sri Inai Junior and SMK Abdullah Munshi, Penang; a degree in Computer Science and Information Technology), apologetics (Bismika Allahuma, The Muslim Apologist), writing and publishing, and work. Marked up as a ProfilePage whose subject is the author; listed in the Sitemap beside the book; the author card on articles links to it ("More about the author").
- Appendices: The 2023 edition (`/appendices/the-2023-edition/`), the preface and first chapter the site published on 30 July 2023, in the wording in which they first appeared, with the two images that went with them: a painting of Paul with a halo (artist not recorded; public domain, as supplied by the site's owner; also the Journal entry's featured image) and Parmigianino's *The Conversion of Saint Paul*, 1527, Kunsthistorisches Museum, Vienna, GG 2035 (public domain; verified from the museum's photograph on Wikimedia Commons). The Appendices footer column lists it.
- The new prose was checked against the house rules: no contractions, em dashes, contrastive negation or banned words. Search descriptions of 115 to 127 characters. No redirects were added for the 2023 addresses, at the owner's direction.
- Tested on WordPress 7.1.2: the sync creates the two pages and the entry; each renders without error; structured data validates (1,467 nodes, no unknown term or broken reference).

## [2.55.1] - 2026-09-25

### Added

- Login page: on hover or keyboard focus, LOG IN is replaced at once by ΕΙΣΕΛΘΑΤΕ ("enter", Matthew 7:13), the register's word for the page, as on the inscription above the card. WordPress draws the button as an `<input>`, which holds text only, so `assets/js/login.js` exchanges it for an equivalent `<button>` (the same id, name, value and classes) carrying the English and the Greek in one cell; without JavaScript WordPress's own button stays. The Greek is set in EB Garamond capitals, the swap styles are in `assets/css/login.css`. Tested on WordPress 7.1.2: the button keeps its width (340 pixels) on hover, its tooltip gives the Greek, sense and verse, screen readers hear "Log In", and logging in through it reaches the dashboard.

## [2.55.0] - 2026-09-25

### Added

- The login page in the site's own dress (`inc/login.php`, `assets/css/login.css`), after the owner's sample: the colour scheme's ground, with the parchment grain when the ornament is on, between two meander bands; a portrait medallion ringed in the accent above the APOSTLE OF DOOM wordmark in Roman capitals, linking home; the tagline in italic; the Greek ΕΙΣΕΛΘΑΤΕ ("enter", Matthew 7:13, "Enter by the narrow gate", checked against the SBL Greek New Testament and added to the register) over a card with the accent on its upper edge and the limestone grain; typewriter labels, fields of at least 44 pixels, and a full-width button lettered like the header's book button; messages and errors in the same card; the links beneath in the label face. It covers log in, lost password, reset password, messages, errors and the session-expiry login in the admin, on the private login address as on wp-login.php. The login page does not load the site's global styles, so the module prints the theme.json colour presets and adds the scheme's body class; card and field colours are drawn from the scheme, blended with the colour it sets on its accent, so every scheme reads well: text contrast measured in all six schemes at 4.7 to 17, against the 4.5 guideline. No sideways scrolling on a phone of 390 pixels. The WordPress language menu under the form is left out.
- Theme Options, Login (a new tab): the portrait in the medallion (any bundled portrait; the close-up by default), a logo image address in its place, the tagline ("Authors and editors only." by default), and the Greek inscription on or off.
- The logo follows Login Logo by Mark Jaquith (GPL v2 or later): with no address set, a file named `login-logo.png` in the wp-content folder takes the medallion's place; while that plugin is active, its own logo stands. Credited in `licenses/built-in-plugins.txt`.

## [2.54.1] - 2026-09-25

### Changed

- The private login address's emergency switch takes the owner's form: `define( 'PAULUS_HIDE_LOGIN', false );` in `wp-config.php` switches the module off and restores wp-login.php; with the line left out, or set to `true`, the module runs. It replaces the constant `PAULUS_HIDE_LOGIN_OFF` of 2.54.0. Tested on WordPress 7.1.2 in all three positions: with no line and with `true`, wp-login.php shows the page not found and the private address shows the login form; with `false`, wp-login.php shows the login form and the private address is not found.

## [2.54.0] - 2026-09-25

### Added

- Three plugins built into the theme as native modules, at the owner's request, each a rewrite in the theme's conventions that reads and writes the plugin's own options, so the site's present settings carry over. Each waits while its plugin is active, and a dashboard notice names any still running. Credits and licences (all GPL v2 or later) in `licenses/built-in-plugins.txt`.
  - Unlisting (`inc/unlist.php`, from Unlist Posts & Pages): an unlisted post or page opens by its address and is left out of every list. Beyond the plugin, which filtered only the main SQL, the theme applies it on `pre_get_posts` and to `get_pages()`, so the theme's own lists (section cards, reading order, rail, Sitemap page, footer columns, Journal) leave the item out too, and it adds WordPress's and Rank Math's XML sitemaps (`wp_sitemaps_posts_query_args`, `rank_math/sitemap/posts_to_exclude`). Its page is marked noindex through WordPress and Rank Math. An unlisted article keeps its own reading navigation, to its listed neighbours. Editors see everything; an "Unlist" box in the editor's sidebar, an "Unlisted" label and view in the post lists, and the dashboard widget's list.
  - Search addresses (`inc/search-permalinks.php`, from Pretty Search Permalinks): `/search/paul/` in place of `/?s=paul`, with a permanent redirect from the form's address; the base is set on Settings, Permalinks.
  - A private login address (`inc/hide-login.php`, from WPS Hide Login): the plugin's request handling followed step by step, its first step moved from `plugins_loaded` (before any theme loads) to `after_setup_theme`, the rest on `wp_loaded` as in the plugin. Settings on Settings, Permalinks, which refuse reserved addresses and the address of an existing page; the dashboard widget shows the login address. Nothing changes until an address is saved, and `define( 'PAULUS_HIDE_LOGIN', false );` in `wp-config.php` switches the module off.
- Tested on WordPress 7.1.2 with Rank Math: an unlisted article and page open by address with noindex, and are absent from the front page, section and Reference pages, the Sitemap page, search, the feed's items, the reading order and Rank Math's sitemap exclusions; `/?s=paul` goes to `/search/paul/`; with the address "masuk", wp-login.php shows the page not found, the admin sends visitors away, `/masuk/` logs in to the dashboard, and the logout, lost-password and registration links use it; the password form for protected posts, AJAX and cron are untouched. With the three plugins active as well, the site runs without error, the plugins do the work, and the notice names them.

## [2.53.1] - 2026-09-25

### Changed

- Koine Greek checked for consistency across the whole site, in two ways. In the source, every run of Greek capitals in the theme's code, templates, pages and documentation was compared with the register (`paulus_greek_marks()`, 20 entries): all code and content draw on it. On the rendered site, 24 kinds of page were crawled and all 581 Greek labels a reader can see (inscriptions, hover swaps, the search label) were recorded with what they name: every section, page or action is given exactly one form, and no form stands for two different places; where one Greek form goes with two English labels, both lead to the same place (ΒΙΒΛΙΟΝ for "The book" and "About the book", ΚΑΤΗΓΟΡΙΑ for "The Charges" and "Read the charges", ΧΡΟΝΟΙ for "Timeline" and "Timeline of Paul's life").

### Fixed

- The Journal canton's tooltip began with the date of the latest entry; like every other label's, it now begins with the Greek, its sense and verse ("ΓΡΑΦΩ: I write (1 John 2:1)"), followed by the date. Every Greek form now carries the same sense and verse wherever it appears.
- README: the older "Koine Greek" section still listed the first seven inscriptions, with the retired forms ΣΑΥΛΟΣ Ο ΚΑΙ ΠΑΥΛΟΣ, and said the Greek appeared in no navigation, button or footer; it now points to the register. The Journal paragraph gave ΤΑΥΤΑ ΓΡΑΦΩ ΥΜΙΝ; it gives ΓΡΑΦΩ. The retired forms remain only in the changelog, as the record of earlier releases.

## [2.53.0] - 2026-09-25

### Fixed

An audit of eighteen kinds of page at eleven widths from 320 to 1920 pixels (198 combinations) on WordPress 7.1.2, for sideways scrolling, elements running off the screen, text too small on phones and tap targets too small on touch screens, found these and they are fixed:

- Phones of 320 pixels: the header was 364 pixels wide, so every page scrolled sideways by 44 pixels. At 360 pixels and under, the wordmark (0.86rem, narrower spacing) and the header tools (closer, 2rem buttons) are set smaller; the header now fits.
- Article and Journal-entry title panels on phones held a width of 428 pixels, scrolling sideways by up to 108 pixels: the share row, nine buttons since the copy link of 2.45, did not wrap. It wraps now.
- Tablets of 600 to 1023 pixels: the menu wrapped onto a second row, making the header 147 pixels tall at 768 and 820. WordPress collapses the navigation only below 600 pixels; the theme now extends that collapse to 1023, so tablets use the menu button and the header keeps one row (99 pixels).
- The "Count" word on the front page's article cards was 8 pixels at every width; it is 11.2 pixels.
- Touch screens: the header wordmark (22 pixels tall), the answer link marks (16), breadcrumbs, the Journal's year (19), month (20), entry and feed links, the Sitemap's group headings (13) and the author card's book toggle (22) are given a tap area of at least 44 pixels, without changing how they look. Links within running text are left as they are, as the guideline allows.
- The opened menu: labels carrying the Greek swap sat at different indents, centred in cells as wide as their Greek; the open menu is now set flush left.

The audit now finds no sideways scrolling, no element off the screen, no text under 11 pixels on phones and no tap target under 24 pixels outside running text, and a one-row header at every width (96 to 103 pixels). The search panel, which measured as overflowing while closed, fits the screen when open at every width and needed no change.

## [2.52.3] - 2026-09-25

### Added

- The buttons carry the Greek swap: Read the charges ΚΑΤΗΓΟΡΙΑ and About the book ΒΙΒΛΙΟΝ, in the hero and in the book panel and banner, take the words of the section and page they open; Order the book ΑΓΟΡΑΣΑΤΕ ("buy", Matthew 25:9, "go… and buy for yourselves"), in all three of its forms including the email one; and the search button ΖΗΤΕΙΤΕ ("seek", Matthew 7:7). The two new words join the register, checked against the SBL Greek New Testament, and the search field's own ΖΗΤΕΙΤΕ label now reads from it. The shared hover rule covers buttons as well as links. In the buttons the Greek is set in EB Garamond at the buttons' weight and a little larger, to match their heavy capitals. Checked on WordPress 7.1.2: every button keeps its width on hover, shows its Greek with its tooltip, and is heard in English.

## [2.52.2] - 2026-09-25

### Added

- Header wordmark: on hover or keyboard focus, APOSTLE OF DOOM is replaced at once by ΥΠΕΡΛΙΑΝ ΑΠΟΣΤΟΛΟΣ, "super-apostle", Paul's sarcastic name for the Jerusalem apostles (2 Corinthians 11:5; 12:11, checked against the SBL Greek New Testament), turned back on Paul at the owner's choice. The Greek joins the register (key `site`) and is added to the Site Title block marked `paulus-site-title` as it renders (`paulus_site_title_greek()`), so the footer's wordmark, built separately, stays in English. Set in EB Garamond capitals in the accent colour, flush left; the wordmark keeps its width (240 pixels at rest and on hover at 1440 and 1024 wide, the menu still on one line). On phones, where nothing hovers and the header is full, the Greek is left out and reserves no width. The tooltip gives the Greek, sense and verse; screen readers hear "Apostle of Doom".

### Fixed

- `readme.txt`: the 2.52.0 entry carried the heading "2.52.1".

## [2.52.1] - 2026-09-25

### Changed

- `screenshot.png` follows the composition of the owner's capture of the live front page, in which Paul is drawn large beside the headline with the cross rising close under the header. The capture itself (1846 by 972, nearly 1.9 to 1) could not fill WordPress's 4:3 frame without a band of added space above the header or below the hero, or an empty band in the frame; so the screenshot is drawn from the theme at 4:3 with the portrait enlarged to 665 pixels. That is the largest size that keeps at least 20 pixels between the illustration's outline and every line of text, measured pixel by pixel beside the introduction and the buttons (680 comes within 8 pixels; 700 and above overlap the introduction). The text starts close under the header; the portrait stands on the lower border. The site itself is unchanged.

## [2.52.0] - 2026-09-25

### Added

- The Reference pages join the Greek register, each word checked against the SBL Greek New Testament: Timeline ΧΡΟΝΟΙ ("times", Acts 1:7, "the times or the seasons"), Glossary ΟΝΟΜΑΤΑ ("names", Acts 18:15, "a question of words and names"), Study guide ΖΗΤΗΜΑΤΑ ("questions", Acts 25:19), Sources ΠΗΓΑΙ ("springs, sources", Revelation 8:10). The footer's Reference column replaces each name with its Greek on hover, as the other menus do; the four pages carry the same word as their title-panel inscription, and breadcrumbs and the Sitemap's links to them carry it too. The breadcrumb lookup now finds a page in the register wherever it sits, where it had looked only at top-level addresses. A crawl of fourteen pages finds 21 sections and pages named in Greek, each with one form throughout.

### Fixed

- Footer link columns: the swap cell centred its text, which set the shorter English names in a column slightly in from the left edge. The footer columns now align it flush left (every label in a column measured on one edge); the menu and the bar keep it centred.

## [2.51.5] - 2026-09-24

### Changed

- `screenshot.png`: with the hero text starting close under the header, the portrait had stood low, with over 150 pixels of empty space above it. It is now drawn larger for the capture (640 pixels wide in place of 569), still standing on the lower border as in the design, so that Paul's head comes level with the headline and the cross rises behind him from the subtitle; the sword stays clear of the text. Centring the portrait instead was tried and rejected, since it left the cut edge of the illustration floating above the border. The site itself is unchanged.

## [2.51.4] - 2026-09-24

### Changed

- `screenshot.png`: the hero text now starts close under the header's border, 26 pixels below it against the design's 30, where the previous capture had centred it in the enlarged hero and left over 100 pixels of space above the kicker. The portrait still stands on the lower border. The site itself is unchanged; the space was only in the capture.

## [2.51.3] - 2026-09-24

### Changed

- `screenshot.png` shows the first screen only: the header and the hero, ending on the hero's meander border, with nothing of the section below. WordPress frames theme screenshots at 4:3 (1200 by 900), and the header and hero at desktop widths are wider than that (1.39 to 1.61 to 1 above the 1025-pixel breakpoint; below it the Journal canton takes its round form), so for the capture the hero is given the frame's height beneath the header, its text column centred and the portrait standing on the lower border as in the design. Nothing is scaled, cropped or distorted. Captured at double resolution from WordPress 7.1.2 running this release with the site's content.

## [2.51.2] - 2026-09-24

### Changed

- `screenshot.png`, the image WordPress shows in Appearance, Themes, is replaced with the front page as it now stands, captured at 1200 by 900 pixels (rendered at double resolution and scaled down) from WordPress 7.1.2 running this release with the site's content: the header menu with The Man, The Charges, The Witnesses and The Verdict, the book button, the Journal canton and search; the hero with the engraved gladius portrait, the author's name and the justified introduction; and the opening of The Charges beneath its inscription ΚΑΤΗΓΟΡΙΑ. The previous screenshot showed the menu of the book's order (with Answers), no Journal and no search, and the portrait before the gladius redrawing.

## [2.51.1] - 2026-09-24

### Changed

- Koine Greek is used consistently for every section and page, from one register (`paulus_greek_marks()`), where the menu, the footer bar and the pages had held separate lists that disagreed. Each section or page now has a single form: The Man ΣΑΥΛΟΣ (its page inscription had read ΣΑΥΛΟΣ Ο ΚΑΙ ΠΑΥΛΟΣ, the menu ΣΑΥΛΟΣ; same verse, Acts 13:9), the Journal ΓΡΑΦΩ (the page had read ΤΑΥΤΑ ΓΡΑΦΩ ΥΜΙΝ; same verse, 1 John 2:1); the others as before. The shorter forms are the ones a menu can carry without widening. Pages that were named in Greek in the menus but carried no inscription now carry it in their title panel: the book (ΒΙΒΛΙΟΝ, in its book panel), Privacy Policy, Terms of Use, DMCA, Contact and Sitemap. The Greek swap now also runs on the footer's The case column, the breadcrumbs and the Sitemap's page links, and the Sitemap's section rows carry their inscriptions. The footer bar's separate swap is folded into the shared one.
- Checked on WordPress 7.1.2 by crawling fifteen pages: twelve sections and pages named in Greek, each with exactly one form wherever it is named, and each the same as its own page's inscription.

### Fixed

- Before release, the check of every page's heading caught a fault introduced in this change: the breadcrumb tooltip reused the variable holding the page's heading, which emptied the section pages' headings and would have put Greek in the articles'. Fixed; every kind of page shows its own heading.

## [2.51.0] - 2026-09-24

### Added

- Main menu: on hover or keyboard focus each term is replaced at once, in the same place, by Koine Greek from the New Testament, as in the footer bar: The Man, ΣΑΥΛΟΣ ("Saul", Acts 13:9); The Charges, ΚΑΤΗΓΟΡΙΑ ("accusation", John 18:29); The Witnesses, ΟΙ ΜΑΡΤΥΡΕΣ ("the witnesses", Acts 7:58); The Verdict, ΚΡΙΣΙΣ ("judgment", John 5:22); The book, ΒΙΒΛΙΟΝ ("the book", Luke 4:17); and the Journal canton, ΓΡΑΦΩ ("I write", 1 John 2:1). The sections and the verdict take the Greek inscribed on their own pages; each word is checked against the SBL Greek New Testament. The Greek is chosen by the section or page a link points to (`paulus_nav_greek()`), so a renamed label keeps it. The English and the Greek share one cell (`paulus_greekswap()`), so the menu never shifts: measured at 819 pixels at rest and on every hover. Text links draw the double hairline beneath; the book button and the Journal canton keep their fills. The tooltip gives the meaning and verse, and screen readers hear the English only.

## [2.50.3] - 2026-09-24

### Added

- Footer bar: on hover or keyboard focus each English term is replaced at once, in the same place, by a Koine Greek word from the New Testament whose sense fits the page, each checked against the SBL Greek New Testament: Privacy Policy, ΚΑΤʼ ΙΔΙΑΝ ("privately", Mark 4:34); Terms of Use, ΟΡΟΘΕΣΙΑΙ ("the bounds set", Acts 17:26); DMCA, ΑΠΟΔΟΤΕ ("render", Matthew 22:21, "render unto Caesar the things which are Caesar's"); Contact, ΕΠΙΣΤΟΛΗ ("a letter", Acts 15:30); Sitemap, ΟΔΗΓΟΣ ("a guide", Romans 2:19). The English and the Greek share one cell, so the line never shifts width; the Greek is set in EB Garamond capitals (Cinzel has no Greek) and takes the accent colour, with the double-hairline ruling beneath. The swap is immediate, without fade or slide. The tooltip gives the meaning and verse, and screen readers hear the English only.

## [2.50.2] - 2026-09-24

### Changed

- Footer bar: set like a line of a Roman inscription. Small Roman capitals (Cinzel, 0.7rem where the label face had been 0.78rem, letter-spaced 0.14em) divided by raised interpuncts in the accent colour. On hover or keyboard focus a double hairline, the ruling of an inscribed tablet, draws out from the centre of the word and the word takes the accent; the current page keeps its ruling. Reduced motion shows the ruling without the drawing.

## [2.50.1] - 2026-09-24

### Added

- Front page: an `FAQPage` (`#faq`) for the questions in its answers section, at the owner's direction. The section records the questions and answers it shows (`$GLOBALS['paulus_front_faq']`; a block theme renders the body before `wp_head`), and the markup is built from that record, so it follows any change in the number shown. Each answer is the text the reader sees, without the "Full evidence" line and in WordPress's display typography (curly apostrophes and quotes); each question and answer links to the full, referenced answer on the Answers page, which keeps its own `FAQPage` under its own identifier. Tested on WordPress 7.1.2 with Rank Math active and without: six questions shown, six in the markup, every question and answer identical to the page; the whole site still validates against the schema.org vocabulary with no unknown term and no reference left unresolved.

## [2.50.0] - 2026-09-24

### Added

- Structured data in depth (`inc/schema-deep.php`, `paulus_schema_deepen()`). Every page and component is described with the most specific schema.org type true of it, and the page's main nodes are deepened, whether the theme or Rank Math builds them; with Rank Math the theme keeps its keys and uses its identifiers for the author and publisher. See the README's table. In short: header, footer and navigation on every page; articles as scholarly articles with their subject, source book, section, series, reading time, every footnote as a citation and every scripture block as a quotation; the Verdict's charts as Pew datasets; Martin's notes as a manuscript with its PDF; the timeline as events, the glossary as a defined-term set, the study guide as a quiz of 121 questions, the sources as a bibliography; the index pages as collections; the gallery as an image gallery; photographed works of art, manuscripts and maps as what they are; the Journal as a blog; the contact page and the publisher's contact point and policies; image metadata crediting the author on the site's own illustrations. Linked entities carry Wikipedia and Wikidata identifiers, each verified.
- Only what a page contains is declared: types that would misdescribe the content (products, events for sale, recipes and the like) are not used, since that breaks Google's structured-data policy and states something false.

Tested on WordPress 7.1.2 with the site's content, with Rank Math 1.0.279 active (as live) and without it: 22 kinds of page, 1,450 and 1,428 nodes; every type and property checked against the current schema.org vocabulary (1,017 types, 1,696 properties), no unknown term, no reference to a node absent from the page, and no duplicated page or article node. The one flag, `query-input` on the site's SearchAction, is schema.org's standard annotation for an action's input.

## [2.49.0] - 2026-09-24

### Added

- A secondary bar at the foot of the footer (`[paulus_footer_legal]`), under a hairline: Privacy Policy · Terms of Use · DMCA · Contact · Sitemap, in one line of the label face with oxblood separators, centred and wrapping on phones. Each link appears once its page is published. The Sitemap moves there from the Reference column, which now holds four links, so the three columns stand at four, four and three.
- Four pages, shipped as drafts for the owner's review (`'status' => 'draft'`, a new manifest field): Privacy Policy, Terms of Use, DMCA and Contact, 80 to 359 words each, written from what the site does (the Google tag found on the live site, server records, the reading position kept in the reader's browser, share buttons that send nothing until used, fonts served from the site), under Malaysian law and the Personal Data Protection Act 2010, with the DMCA notice and counter-notice procedure also serving for the Copyright Act 1987. Each opens with a note, hidden from readers, listing what to confirm before publishing. Checked against the house rules. Search descriptions of 125 to 127 characters.
- `[paulus_email]`: the publisher's address from Theme Options as a mail link, obscured from harvesters, so every page that gives it follows a change of address.
- The Privacy Policy becomes WordPress's privacy page if none is set. WordPress's own draft privacy page, created at install at the same address, is replaced by the theme's text only while it is an untouched draft holding WordPress's "Suggested text" template; a privacy page the owner has written or published is left alone.
- The dashboard widget lists the drafted pages awaiting review, with edit links.

Tested on WordPress 7.1.2 with the site's content: the sync creates the four drafts and registers the privacy page; while they are drafts the bar shows Sitemap alone; once published it shows all five, each page renders its title and mail link with the note hidden and no errors; an untouched WordPress privacy draft takes the theme's text, and an owner's own privacy text is kept. Content version 2.49.0.

## [2.48.3] - 2026-09-24

### Changed

- "The Verdict" is spelt the same way wherever the page is named, in the sections' title case: the page title (so its heading, breadcrumb, cards and every link that takes the page's title), its search title "The Verdict on Paul", the header menu and the footer's The case column, the Sitemap's group "The Verdict and the book", the link to it in *The religion of Paul in Malaysia and Southeast Asia*, code comments, the README and the release notes. The sync retitles the page and replaces the search title only while each still holds what the theme shipped ("The verdict on Paul" is recorded among the earlier shipped values); a title typed by hand is kept. Ordinary uses of the word stay as they are ("the man, the charges, the witnesses and the verdict" in the site description; "The verdict of the region…" beginning a sentence), as does the changelog entry that records the site's first four sections under their names of the time. Tested on WordPress 7.1.2 from a page titled "The verdict": after the sync the heading, breadcrumb, browser title, header menu, footer and Sitemap all read "The Verdict". Content version 2.48.3.

## [2.48.2] - 2026-09-24

### Changed

- Header menu: The Verdict takes the place of Answers, after the three sections, so the menu follows the case in order (The Man, The Charges, The Witnesses, The Verdict, then The book). Answers is linked from the front page's answers block and nowhere in the menus. The footer's The case column names the verdict "The Verdict", matching the menu and the sections' title case; the page's own title is unchanged.
- The menu is rebuilt once (`nav_version` 7), and only while it holds a set of links the theme placed there: the check now recognises the current set and the earlier ones with Answers, each with or without the Journal link of 2.46, compared without regard to capitals. A menu edited in the Site Editor is kept. Tested on WordPress 7.1.2 with the site's content: from the previous menu (The Man, The Charges, The Witnesses, Answers, The book) the sync builds The Man, The Charges, The Witnesses, The Verdict, The book; a menu with a hand-added link is left as it is. The test also caught a fault before release, a variable in the check that overwrote the list of sections and emptied the rebuilt menu of them, fixed before packaging. Content version 2.48.2.

## [2.48.1] - 2026-09-24

### Changed

- The Sitemap page is rebuilt as a table of contents (`[paulus_sitemap]`, new). It had repeated the front page's article cards, with excerpts, Greek lines and part counters, and then run every other page into one flat list with descriptions, Reference, Appendices, their pages and the book together. It now sets out the case first, each section as a row with its name and description beside a numbered list of its articles in reading order, each under its label (Profile, Count·II and so on), the parts of a series indented beneath the first on a hairline; then, two by two, the pages that close the case (the verdict, the Answers, the book), Reference, Appendices and the Journal's five latest entries with their dates. Titles only. The section descriptions stay justified, with hyphenation. Checked by installing the theme with its content on WordPress 7.1.2 and rendering the page: 18 articles, 15 series parts and four groups. Content version 2.48.1.

## [2.48.0] - 2026-09-24

### Changed

- The Journal leaves the header menu and takes a block of its own in the header, set apart from the menu as the owner asked (`[paulus_journal_canton]`, placed in `parts/header.html` between the menu and the search). It is the book button's companion: the same shape, lettering and height (line height matched to it, measured at 39 against 40 pixels), outlined in the accent colour where the book is filled, with a quill mark drawn on the icons' 24-point grid, and a dot while the latest entry is under a fortnight old; the title gives the date of the latest entry, and the accessible name says "new entry" while the dot shows. It fills with the accent colour on hover, focus and Journal pages. Below 1200 pixels it takes a round form the size of the search button, so the menu stays on one line at 1024 pixels, and on phones it stays in view beside the search when the menu collapses. It appears once the Journal has a published entry. Checked on the live header at 1440, 1280, 1024, 700 and 390 pixels.
- The menu builder no longer adds a Journal link, and the menu is rebuilt once (`nav_version` 6), only while it holds the theme's own links, to drop the link 2.46 added. The dashboard's note about adding the link by hand is withdrawn. Content version 2.48.0.

## [2.47.6] - 2026-09-24

### Fixed

- The section names are title case again, The Man, The Charges and The Witnesses, as set at the owner's request in 2.22.2 and lost in a later release. The manifest holds the title-case names; on the next sync an existing section whose name differs from the manifest's only in capitals is renamed, and a name the owner has changed in any other way is kept. Because the names are the sections themselves, the header and footer menus, the front-page section headings, the section title panels and the breadcrumbs all follow.
- Header menu: a section link whose stored label is the section's name in other capitals now shows the section's current name as the page renders, so a menu built before the rename reads The Man at once; a label written differently by hand is kept. The check that decides whether the theme may rebuild the menu (to add the Journal) now compares labels without regard to capitals, so the capital change alone does not count as a hand edit. Content version 2.47.6.

## [2.47.5] - 2026-09-24

### Fixed

- Footer on phones and small tablets: the link columns kept the right alignment meant for wide screens after wrapping below the brand, so they began about a third of the way across. Below 900 pixels they now take the full width and start at the left margin, level with the description (measured at 390 and 820 pixels wide on the live front page). Wide screens are unchanged.

## [2.47.4] - 2026-09-24

### Changed

- Footer: the site description and the publisher credit are one paragraph, as the owner set it: "A case file against Paul of Tarsus: the man, the charges, the witnesses and the verdict, drawn from the book by Mohd Elfie Nieshaem Juferi. Published by Langgam Fikir (Seri Kembangan, Selangor: 2025)." The place comes from the imprint on the Book tab and the year from "First published", so the line follows the book's details; Langgam Fikir links to the publisher's site. The separate publisher line and its styles are removed.

## [2.47.3] - 2026-09-24

### Removed

- The book card in the footer's brand column (added in 2.39.1): a cover thumbnail with "The book", the Malay title and "About the book". It repeated the header's The book button and the book banner under every article. Its markup, its styles and its thumbnail (`book-cover-160.webp`, used nowhere else) are removed; the brand column now holds the wordmark, the description and the publisher line.

## [2.47.2] - 2026-09-24

### Fixed

- Footer: with the link columns sized to their content, the free width fell between the brand block and the first column, a gap of 64 pixels against 20 between the columns. The brand block now takes the free width (its description and publisher line no longer capped at 46 characters, the book card at 30rem), and the row's horizontal gap is the columns' own half-gap. Measured on the live front page, every gap from text to the next rule is now the same: 20 pixels at 1440 wide and 15 at 1024; at 820 the link columns wrap below the brand as before.

## [2.47.1] - 2026-09-24

### Fixed

- Footer: with the three link columns at equal widths, the short labels of Reference left a wide empty stretch before the Appendices rule. The columns now take their own width and sit as one group against the right margin, so every gap is the same and each rule falls midway between the text either side (measured on the live front page: 20 and 21 pixels at 1440 wide, 15 and 16 at 1024). "Why Acts ignores the letters" now fits on one line at desktop width.

## [2.47.0] - 2026-09-24

### Added

- Appendices, a section of its own for material set beside the case: a new page, `/appendices/`, indexing its children as Reference does, with its own title, description (126 characters) and illustration. *Paul in the churches*, *“Luke” versus Paul: the notes of Dale B. Martin* and *Why Luke does not seem to know Paul's letters* move there from Reference, so their trails read Home · Appendices · … and their addresses move to `/appendices/…`.
- Moving a page between parents (`was_parent` in the manifest): the sync moves the existing page in place, keeping its content, edits and ID, and `paulus_redirect_old_page_slugs()` sends the old address to the new one with a permanent redirect.

### Changed

- Footer: a third link column, Appendices, headed and ruled like the others and linked to its page, so Reference holds the timeline, glossary, study guide, sources and sitemap. The three columns take equal widths, and the link area takes three parts of the row to the brand column's one, so the columns stand level with each other at desktop and tablet widths (checked at 1440 and 1024 pixels on the live front page). The short footer labels are shared by all columns. The Journal link leaves the footer, where it had lengthened Reference to six links, and remains in the header menu. Content version 2.47.0.

## [2.46.2] - 2026-09-24

### Fixed

- Journal page: an entry's title in the list took the justification of article text, spreading its words across the line, and the top margin of article headings, leaving a gap under its date. List titles are now set flush left, directly under the date.
- Journal entry: the date and reading time wrapped as two separate pieces under the author's name, leaving a separator dot at the start of a line. They now form one line of their own beneath the name, "24 September 2026 · About 3 minutes". Both found by rendering the two pages on the live site's layout with the new stylesheets.

## [2.46.1] - 2026-09-24

### Added

- The Journal's first entry, "Dale B. Martin's notes on Luke and Paul, published", dated 24 September 2026, at `/journal/2026/09/dale-b-martin-notes-published/`. It records how the notes came to the author in early 2023 and their publication with Martin's permission; states their argument, with two quotations checked against the archive ("cannot responsibly be harmonized", "It is fiction."); gives the site's answer to the question on which they end; points to the six places where his findings now stand, the Answers question included; and states plainly that Martin did not share the site's conclusions and is cited only for what he argued. 522 words, checked against the house rules. Search title "Dale B. Martin's notes published"; search description of 127 characters.
- Its featured image, `paul-gladius-painted.jpg`: the painted rendering of the gladius portrait from the owner's set, distinct from the engraved version used as the site's portrait since 2.39.0, registered with alt text and offered in the illustration picker.
- Shipped Journal entries (`journal` in the manifest), created once by the sync with their image, date and search fields, and never recreated or overwritten afterwards (`paulus_install_journal()`, `paulus_journal_shipped`). Content version 2.46.1.

## [2.46.0] - 2026-09-24

### Added

- The Journal, for dated entries (replies to missionary claims, notes on new sources, news of the book), as its own content type, `paulus_journal`, so entries never enter the reading order, the counts or the sections. Addresses carry the date: entries at `/journal/2026/09/slug/`, the Journal at `/journal/`, years at `/journal/2026/`, months at `/journal/2026/09/`, with pagination and a feed. The year and month views filter the Journal by the theme's own query variables, so WordPress does not treat them as date archives and Rank Math, which sends date archives to the front page, leaves them working; WordPress's own date archives are unaffected. The address rules refresh themselves once after each theme update. Tested: every kind of Journal address routes to its view, entry addresses take the entry's date, and articles, pages, sections and `/2026/09/` are untouched.
- The Journal page lists entries ten to a page (date, title, excerpt, link), then an archive of the months that have entries with their counts, then the feed; its title panel carries ΤΑΥΤΑ ΓΡΑΦΩ ΥΜΙΝ ("these things write I unto you", 1 John 2:1, checked against the SBL Greek New Testament). Year and month pages are titled "Journal: 2026" and "Journal: September 2026", with trails and search descriptions of their own, each within 120 to 130 characters.
- An entry shows the trail Home · Journal · month and year, the date in the byline, the share row, the text, a band with the older and newer entries (followed by the arrow keys) and the way back, and the book teaser.
- Theme Options, Journal: title, introduction and search description. Journal entries appear in site search, labelled with the Journal and their date. The footer's Reference column links the Journal; the header menu gains it between Answers and The book, rebuilt only while the menu still holds exactly the theme's links, so a menu edited in the Site Editor is kept (the dashboard widget then asks for the link to be added by hand). The dashboard widget counts published entries and links to a new one.

## [2.45.8] - 2026-09-23

### Fixed

- The header menu linked the three sections as /category/the-man/, /category/the-charges/ and /category/the-witnesses/ after Rank Math had been set to strip the category base. The installer writes each menu link's full address into the navigation when it builds the menu, and those three were recorded before the category base was removed; every address built as a page renders (footer, cards, breadcrumbs, structured data) already followed Rank Math. On the live site these three were the only such addresses; the old form redirected (301) to the clean one. Menu links that name their section or page by ID now take that item's current address as the page renders (`paulus_nav_link_live_url()`), so the menu follows Rank Math or any later permalink change; custom links are left as they are. The stored menu itself is not rebuilt, so changes made to it in the Site Editor are kept.

## [2.45.7] - 2026-09-23

### Reverted

- The 1.5 line spacing of 2.45.6 is withdrawn at the owner's direction, and every value returns to what it was in 2.45.5: article text 1.75, the base in theme.json 1.65, and the site's other running text at its own earlier values (footnotes 1.55, captions 1.45, the front-page introduction 1.65); print and the saved PDF 1.45 for text and 1.35 for notes. The justification of 2.45.5 stays.

## [2.45.6] - 2026-09-23

### Changed

- Line spacing is 1.5 for all running text. Article text had been 1.75, the site's base (theme.json) 1.65, the front-page introduction 1.65, footnotes 1.55, captions 1.45, and print and the saved PDF 1.45 for text and 1.35 for notes; every one is now 1.5. The rule covers the same blocks of running text as the justification rule of 2.45.5, and the base in theme.json follows. Headings keep their tighter leading (the article title measures 1.06). Measured on the live site by injecting the rules: every kind of running text reads 1.50.

## [2.45.5] - 2026-09-23

### Changed

- All running text is justified, with hyphenation to keep the word spacing even. Article text was already justified; the rule now covers every block of running text on the site: footnotes, figure captions, scripture and other quotations, table cells, the catalogue record, chart sources and the Answers index; the front-page introduction (set ragged-left in 2.27.3), card excerpts and section descriptions; title-panel standfirsts; the author's bio and the book panels; search snippets; the footer description, publisher line and colophon; and the 404 page. On phones the first paragraph of an article, which had been kept ragged beside the drop cap, is justified too. Blocks centred by design (article cards, section headings, the centred section panel, the stacked teaser and author card on phones) keep their centred look: their lines are justified and the last line centred. Print and the Save as PDF sheet are justified with hyphenation, where they had been ragged-left. Headings, buttons, menus, labels, chart bars and right-to-left Arabic keep their own alignment. Checked on the live site by injecting the rules and reading the computed alignment of each kind of text.

## [2.45.4] - 2026-09-23

### Changed

- *How Paul came to own the New Testament*, "The gospels that were set aside": at the owner's direction, the identification of Luke as Paul's personal physician is restored, stated as the tradition ("Luke, traditionally identified as the author of the Gospel of Luke and of Acts, was Paul's personal physician"), with the owner's account that he brought Paul's teachings into his gospel and exalted Paul in Acts. Dale B. Martin's judgment that the traditional ascription is almost certainly mistaken moves from the body to the note, with the link to his notes, so the article stays consistent with the archive. Content version 2.45.4.

## [2.45.3] - 2026-09-23

### Changed

- *How Paul came to own the New Testament*, "The gospels that were set aside": at the owner's direction, the account that the gospels set aside come from the records of the followers of ʿĪsā ibn Maryam, the twelve apostles foremost, and are the gospels closest to the original Injīl, never yet infiltrated by the teachings of Paul, is restored. The description of those texts added in 2.45.2 (Coptic translations of the second and third centuries, mostly Gnostic, standing no nearer to him than the four) is withdrawn with it, so the section does not contradict itself. The restored note, which said "most" of the gospels named were found at Nag Hammadi, now names those that were (Thomas, Philip, Truth) and where the Gospels of Mary and Judas survive, from Scholer. The corrections of 2.45.2 on Luke and on the four Gospels stand, as does the paragraph on the lost gospels of the Jewish followers who kept the law. Content version 2.45.3.

## [2.45.2] - 2026-09-23

### Fixed

- *How Paul came to own the New Testament*, "The gospels that were set aside": the section said that the gospels found at Nag Hammadi came from the records of the twelve apostles and were "the gospels closest to the original Injīl"; that the four canonical Gospels "teach the false doctrines"; and that the author of Luke and Acts was Paul's personal physician. The first is contrary to the evidence, since those texts are Coptic translations of Greek writings of the second and third centuries, most of them Gnostic; the second sat at odds with the rest of the site, which quotes the Gospels as a record of ʿĪsā ibn Maryam's words; the third contradicted Dale B. Martin's notes, now published on the site. The section now gives the Nag Hammadi find and the Berlin and Tchacos codices as they are (David M. Scholer, *Christian History* 96, 2007); the lost gospels of the Jewish followers who kept the law, known only from quotations by their opponents (Goulder, p. 108); the Qurʾān's statement that ʿĪsā ibn Maryam was given the Injīl, which none of these books is (5:46); and the anonymity of Luke and Acts, with the traditional ascription to Paul's companion and Martin's judgment against it. The point of the section stands: the churches that followed Paul chose which gospels to keep. Content version 2.45.2.

## [2.45.1] - 2026-09-23

### Added

- Michael Goulder, *St. Paul versus St. Peter: A Tale of Two Missions* (Westminster John Knox, 1995), cited from the owner's copy with page numbers checked against the text, and introduced at each first use as Goulder presents it, his own reading and a revival of Ferdinand Baur's proposal of 1831 (p. 194). *The Jerusalem Council*, "Open conflict with Peter": by Paul's own account the Jewish believers and Barnabas followed Peter at Antioch, and Goulder concludes that "the Peter party, the Petrines, had won the round" (p. 3); the first recorded dispute between Paul and the disciples ended in his defeat. *How Paul came to own the New Testament*: the New Testament "was selected by the winning mission, that is the Paulines" (p. x). *The early church*, "The Ebionites": the Ebionites traced their descent to the Jerusalem church, and "there never was such a person as Ebion" (p. 70); the Aramaic churches were driven out as "heretical sects" when the Paulines won in the second century (p. 108); their doctrine held ʿĪsā ibn Maryam "a straightforwardly human being" and gave the cross no significant part in the good news, the teaching Paul opposed (pp. 109–10); the page's notes are renumbered, nine in all. *Why Luke does not seem to know Paul's letters*: Goulder reaches the site's answer by another road, "it was Luke who invented the united virginal church theory, and Acts is his steady and skilful attempt to paper over all the cracks" (pp. x–xi). Goulder's view that Paul went "to the synagogue first" (p. 6), which follows Acts and which Martin's notes reject, is not used. Content version 2.45.1.

## [2.45.0] - 2026-09-23

### Added

- Reading aids, adapted from the owner's Book WP theme and switched in a new Theme Options tab, Reading (all on by default): a progress bar across the top of articles, measured over the article text; the left and right arrow keys for the previous and next article in the reading order, ignored in form fields, with modifier keys and while the image viewer is open, and announced on the links with `aria-keyshortcuts`; a resume prompt on long articles and pages (over two and a half screens) that offers to return to the section where the reader stopped, naming it, and never moves the page by itself and withdraws once the reader is at the saved place by any route (a browser that restores the position on reload or Back shows no prompt), with the position kept only in the reader's browser for sixty days and cleared on reaching the end; a copy-link button in the share row, with a matching single-colour link icon, a confirmation announced to screen readers and a fallback for browsers without the clipboard interface; and a back-to-top button after a screen and a half, which returns focus to the main content. The reader script now loads on pages as well as articles. All aids respect reduced motion, sit clear of the admin bar and the phone's safe areas, and are left out of print.
- Dashboard widget, also adapted from Book WP: the theme version, whether the content is up to date or a structure sync is pending, the number of shipped articles and pages, and each shipped article or page edited by hand (with an edit link), judged by the same test the sync uses to leave a page alone.
- README: "Where each fact lives", a file-of-record table after Book WP's single-source-of-truth document.

### Changed

- The theme version is kept in one place: `PAULUS_VERSION` now reads the `style.css` header, where it had been written again by hand in `functions.php`.
- The counts no longer follow the book's chapter order. *The letters of a man*, which tests Paul's claim to revelation against the ordinary content of his letters, moves from Count III to open Count IV, "Revelation or borrowing?", now in three parts (the letters, the witnesses and angels, the rabbinic borrowings); its close now hands on to the witnesses. Count III keeps *Adapting the message to the pagans* and *Seven doctrines* and is retitled "The message remade", since only one of its articles dealt with the law. Three links that named *The letters of a man* as Count·III now read Count·IV, and the study guide's Count 3 heading follows the new title. Content version 2.45.0.

## [2.44.1] - 2026-09-23

### Changed

- Reading flow. The articles were written in the book's order, and eight openings and closings still pointed to it. Each now follows the site's reading order: *A self-appointed apostle* hands on to the third count by name, where it had promised "the next articles"; *The persecutor and his guilt* opens from the articles before it (Tarsus, the claim of apostleship, the purse), where it had claimed that Paul's doctrine was already examined; *The letters of a man* ends by introducing the seven doctrines, where it ended on a dangling "These doctrines"; *Twisting the scriptures* hands on to Count VI, where it had promised that "the next articles" would examine the sources of Paul's teaching, which Count IV had already done; *How Paul came to own the New Testament* opens from Count IV's question about those sources, where it had answered Count III; *No prophet between* opens from the witnesses before it, where it had recalled the psychological portrait of another section; *At the crossroads* (Count I) refers to the Paul of the first section, where it had introduced him afresh; the epistle notes that on the site it closes the witnesses before the verdict.
- The witnesses are reordered to follow their own logic: *James* first (it opens "The first witness against Paul"), then *The early church*, which ends by handing on to the Islamic verdict; the Islamic tradition in its three parts; *Malaysia and Southeast Asia*; *The Qurʾān as witness*, whose close ("Every other witness on this site can be argued with") now ends the argued witnesses; and the epistle as the coda before the verdict.
- *The Damascus road*, "A Yale scholar's verdict": a sentence leads from Martin's published book to his notes on this site.

Content version 2.44.1.

## [2.44.0] - 2026-09-23

### Added

- Reference, "“Luke” versus Paul: the notes of Dale B. Martin": the notes the late Dale B. Martin of Yale sent to the site's author in early 2023, setting out why the Paul of Acts and the Paul of the letters cannot be reconciled, published with his permission. They are reproduced exactly as he left them, recovered from the PDF by layout (paragraph indents, headings in bold, footnotes by their line spacing, italic and bold runs, superscript markers), with words run together at page joins separated again and nothing else changed; his spelling and reference slips stand. The page opens with provenance and the owner's covering note of 19 February 2024, kept apart from Martin's text; three editor's notes after his footnotes give the correct verses for three references. His headings carry fixed anchors for citation, and the original PDF is offered for download (`[paulus_download]`, new).
- Reference, "Why Luke does not seem to know Paul's letters": the continuation, answering the question on which the notes end. From the Greek of Acts: *epistolē* occurs five times and never for a letter of Paul's; *apostolos* occurs in 29 verses and includes Paul only twice, jointly with Barnabas at Lystra (14:4, 14), against the test of Acts 1:21–22; the Antioch quarrel is replaced by a parting over John Mark; the collection shrinks to "alms to my nation" (24:17). The three scholarly answers, each verified: Vielhauer on the gap between the portraits; Pervo on an author who knew and mined the letters, writing about 115; Tyson on Luke-Acts as an answer to Marcion, 120–125. The site's answer: Acts departs from the letters by pattern, falling silent where they press Paul's claims and adding where they would forbid its portrait, which is the course of a writer who knew them.
- Martin's findings in six articles, each citing the archive by section: *A self-appointed apostle* (Galatians 1:22, "unknown by face", against Acts 8:3); *The Jerusalem Council* (the apostle to the Gentiles against the synagogue-first mission, with Thessalonica as the test case, 1 Thessalonians 1:9 against Acts 17:1–4); *The Roman* (the orator of Acts against "his speech contemptible", 2 Corinthians 10:10, 11:6); *No prophet between* (Paul's call in the words of Jeremiah 1:5 and Isaiah 49:1, Galatians 1:15–16); *The church that followed Paul* (the marks of a new religion in Acts 11:26, 14:23, 20:7, 24:5, 14); *How Paul came to own the New Testament* (the anonymity and date of Acts, 80 to 150 CE).
- Answers, a fourteenth question, "Doesn't the Book of Acts confirm Paul's story?", leading to the continuation; the page's description reads "Fourteen claims…". Study questions: one on Galatians 1:22 against Acts (Count 2).

Content version 2.44.0; the two pages are created, and the eight changed pages refresh, on the next structure sync.

## [2.43.1] - 2026-09-23

### Added

- *Seven doctrines*, "The law abolished and cursed": after Paul's statements that Christ is the end of the law (Romans 7:6, 10:4; Galatians 3:24–25), Matthew 5:19 is set in Greek and English, the saying that whoever breaks the least of the commandments and teaches men so shall be called least in the kingdom of heaven, with a sentence drawing the contrast: Paul told his congregations in writing that they were delivered from the law, and the letters became scripture. The site had cited Matthew 5:17 and 5:18 but never 5:19.
- Study questions, Count 3: one on Matthew 5:19 and the teacher who told his congregations they were delivered from the law.

Content version 2.43.1.

## [2.43.0] - 2026-09-23

### Added

- Answers, a thirteenth question: "Doesn't the Bible say that all scripture is inspired by God?" The proof text, 2 Timothy 3:16, is read with the verse before it, which names the scripture meant as the holy scriptures Timothy had known "from a child", the Jewish scriptures, since no Gospel existed in his childhood; and 2 Timothy is one of the Pastoral letters most scholars assign to Paul's school (Dale B. Martin, Lecture 19, the source the site already cites for the Two Pauls method). Its "Full evidence" link opens *How Paul came to own the New Testament* at "Two Pauls: the man and the canon". Notes 24 to 26; the index, the link marks and the FAQPage data take the question up automatically. The Answers page's search description reads "Thirteen claims…"; the old wording is recorded so an untouched description updates on sync.
- *Seven doctrines*, "Crucifixion and resurrection as the price of sin": a paragraph setting Mark 10:45, where the Son of man gives his life "a ransom for many", beside Luke 22:24–27, where Luke, writing with Mark before him, tells the same quarrel over greatness and ends the saying at service, "I am among you as he that serveth". One Gospel writer kept the saying on service and set the ransom aside.
- *How Paul came to own the New Testament*, "Two Pauls": the verse most often cited for the inspiration of the whole Bible stands in 2 Timothy, one of the letters written in Paul's name, and the verse before it names the Jewish scriptures.
- Study questions: one on the ransom saying (Count 3) and one on 2 Timothy 3:15–16 (Count 5).

Both points were drawn from a public debate, which is not cited; each rests on the biblical text, checked against the KJV and the SBL Greek New Testament. Content version 2.43.0.

## [2.42.1] - 2026-09-23

### Changed

- Answers, "Did Peter endorse Paul's letters?": the answer cited the United States Conference of Catholic Bishops' introduction to 2 Peter (*New American Bible, Revised Edition*), whose page refuses automated requests; checked against a saved copy, both claims drawn from it stand. The answer now also gives what the introduction says further: that many date the letter to the first or even the second quarter of the second century; that it counts the very passage on Paul (2 Peter 3:14–16) among the reasons, since the passage presupposes a known collection of Paul's letters already in dispute; and that some local churches still excluded the letter from the canon in the fifth century.
- Answers, "Were the other gospels left out…?": the sentence on 2 Peter, doubted for centuries and placed by many scholars last of the New Testament writings, had no note; it now cites the same introduction (note 22), and the notes after it are renumbered, 23 in all. Content version 2.42.1.

## [2.42.0] - 2026-09-23

### Added

- Answers page navigation. Each question already had an anchor (its heading id, for example `/answers/#was-paul-an-apostle`), but nothing exposed it. Under the introduction a numbered index now lists the twelve questions, in two columns on wide screens, each linking to its answer; each question heading carries a link mark (#), shown on hover or keyboard focus and faintly on touch screens, for readers to copy; and each answer ends with "All questions ↑" back to the index. All three are built from the headings as the page renders (`paulus_answers_navigation()`), so an edited copy of the page gets them too, and all are left out of print.
- FAQPage structured data: the Answers page already published all twelve questions with their accepted answers; each Question now also carries its own `url`, the page address with the question's anchor, so a search result can open at the answer.

## [2.41.0] - 2026-09-23

### Added

- Data charts. `inc/charts.php` draws charts as plain HTML bars in the active scheme's accent, each value written on its bar (so the numbers reach screen readers and print), with the source linked beneath; no script and no images. Three kinds: paired bars for two years, diverging bars for gains and losses, and single bars on a scale with a zero line and a marker line. Rows the text discusses are drawn at full strength and the rest muted. On narrow screens each label sits above its bars. `build.py` places a chart with `{{chart:id}}`.
- *The Verdict*: the Pew material moves from the closing section on colonial legitimation into a section of its own, "What the demographers project", with a chart after each paragraph, redrawn from the figures in Pew's own charts and printed to the decimals Pew prints: share of the world's population in 2010 and 2050 (Christians 31.4 and 31.4 per cent, Muslims 23.2 and 29.7, the unaffiliated 16.4 and 13.2, Hindus 15.0 and 14.9, Buddhists 7.1 and 5.2); net change through religious switching, 2010–2050 (the unaffiliated +61.49 million, Muslims +3.22, Christians −66.05, and the smaller groups); where the world's Christians live in 2010 and 2050 (sub-Saharan Africa 23.9 and 38.1 per cent, Europe 25.5 and 15.6, the Middle East and North Africa 0.6 and 0.6, and the other regions); and change in population size, 2015–2060 (Muslims +70 per cent, Christians +34, against world growth of 32, marked by a dashed line). Content version 2.41.0.

## [2.40.1] - 2026-09-23

### Added

- *The Verdict*: a second paragraph of figures from two further Pew sources, each checked against the live page. From the report's chapter on Christians (2 April 2015): in 2010 a quarter of the world's Christians lived in Europe and less than 1 per cent in the Middle East and North Africa, where Christianity began; by 2050 Europe's share falls to about 16 per cent and sub-Saharan Africa's rises from 24 to 38 per cent. From Michael Lipka and Conrad Hackett's update of 6 April 2017: between 2015 and 2060 the world's population grows by 32 per cent and the number of Muslims by 70 per cent, from 1.8 billion to nearly 3 billion (24.1 to 31.1 per cent); Muslim women average 2.9 children against 2.6 among Christians; the median Muslim age in 2015 was 24 against 32 for non-Muslims; and switching costs Christianity some 72 million adherents over the period, with no net loss to Islam. The second note points to Pew's analysis of 10 June 2025 for its latest figures. Content version 2.40.1.

## [2.40.0] - 2026-09-23

### Fixed

- Web addresses in footnotes were plain text: 35 addresses on 15 pages, among them the bit.ly and pewrsr.ch short links, the Yale lecture page, the USCCB Bible page and the Pew reports. The build script now links every bare address in the finished page (`linkify()`), leaving addresses already in a tag or link alone and keeping trailing punctuation outside the link; external links open in a new tab with `rel="noopener"`. Every article was rebuilt and the two hand-kept pages with addresses, Answers and Sources, were passed through the same step; a comparison against the previous build confirms that links are the only change. Long addresses may now break anywhere, so a footnote never runs off a phone screen. Content version 2.40.0.
- Every address was resolved. The short links all lead where their footnotes say, with one exception: `https://pewrsr.ch/4mTed0z`, cited in *The Verdict* as the report's "United States" chapter, led to the report's overview; Pew has no such chapter, and its United States figures sit in the North America chapter. The footnote now cites "Projected Religious Population Changes in North America," 2 April 2015, at its full address.

### Known

- `https://bit.ly/4kw6wv8`, in *The religion of Paul today*, leads to a Charisma article on red heifers that has been removed (404) and is not held by the Wayback Machine. The link is kept, since the footnote records what was cited; a replacement source is needed. Pages at academia.edu, bible.usccb.org and theendtimenews.com refuse automated requests (403) but open in a browser.

## [2.39.3] - 2026-09-23

### Added

- *The Verdict*: a paragraph before the closing declaration gives the figures behind it, from the Pew Research Center's "The Future of World Religions: Population Growth Projections, 2010–2050" (2 April 2015; Conrad Hackett, lead researcher): Christianity at 2.2 billion (31 per cent) and Islam at 1.6 billion (23 per cent) in 2010; near parity by 2050, Muslims at 2.8 billion and Christians at 2.9 billion; equal shares of about 32 per cent around 2070; about 40 million switching into Christianity by 2050 against 106 million leaving, the largest net loss of any group; and Europe's Christians falling from 553 million to 454 million, from three-quarters of the population to less than two-thirds. Every figure was checked against the live report. The first footnote records Pew's 2025 note that the 2010 baseline has since been revised and that no projections beyond 2020 have yet been published. Content version 2.39.3.

## [2.39.2] - 2026-09-23

### Changed

- *From Ibn Ḥazm to al Faruqi*: the section heading "Al-Attas" reads "Syed Muhammad Naquib al-Attas", in the article and in its contents rail. The section's anchor becomes `#s-syed-muhammad-naquib-al-attas`; nothing on the site linked to the old one. Content version 2.39.2.

## [2.39.1] - 2026-09-23

### Changed

- Footer brand column: it held the wordmark, the description and the publisher line and then stopped, well short of the link columns beside it, leaving a dead block. Below a hairline it now carries a small card for the book the site is drawn from: the cover (a 160px thumbnail, 8.6 KB) beside "The book", the Malay title in italic and "About the book →", the whole card linking to the book page. On hover the cover lifts slightly and the link underlines; the lift is off for readers who ask for reduced motion. On the live footer the column now ends level with the Reference column.
- The first link column (The case) is ruled off from the brand column by the same hairline that already parted Reference from The case, so every footer column is divided alike.

## [2.39.0] - 2026-09-23

### Changed

- The cover portrait is redrawn, from the owner's 8K engraving (`paul-gladius-historical-engraved-8k.png`, chosen from six versions for its engraved line and historical sword). Paul now holds a gladius, the Roman short sword of the first century, with its round pommel, in place of the medieval sword with a crossguard. The composition matches the old portrait, so every variant keeps its framing, measured by template matching against the old files: the face crop (223, 38 to 843, 658), the hands band (the lower 614 rows), the mirror, and the ink, oxblood and limestone duotones (each fitted to its old pair to within 2 to 4 levels per channel), with the mirrored limestone of 2.38.0. The front-page hero cutout is rebuilt at 962 by 1024 with the paper removed and the cross kept, including the pocket of paper enclosed by the cross arm, the sword and the robe; the 480 and 720 sizes follow. The bundled fallback site icon (512 and 96 pixels) is recropped from the new head. Alt text describes the engraving and the gladius.

### Added

- Featured images refresh in place when an illustration is redrawn. Imports now record the MD5 of each bundled file; when it changes, the structure sync copies the new file into the uploads folder under a fresh name (so no cache serves the old one), points the existing attachment at it and regenerates its sizes. Imports made before hashes were kept are refreshed once if the illustration is one redrawn since (`paulus_replaced_images()`, holding the old files' MD5s), and otherwise simply recorded. Content version 2.39.0 so the sync runs.

## [2.38.0] - 2026-09-23

### Added

- Section pages carry featured images in their title panels, which now take the two-column layout of every other page. All 42 existing illustrations were already in use, so three new variants are made in the collection's limestone duotone (fitted to the existing pair, portrait and portrait-stone, to within about 2 levels per channel), each following the readings the illustrations carry: The man takes the portrait, mirrored (the man himself); The charges takes the cap lettered BASTARD (illegitimacy, the self-appointed apostle); The witnesses takes the horned figure (deception, which the witnesses expose). The images are named in the manifest's section entries (`image`), registered in the illustration picker with alt text, and bundled as `paul-portrait-mirror-stone.jpg`, `paul-bastard-stone.jpg` and `paul-horned-stone.jpg`. The centred layout added in 2.37.4 remains for any panel without an image.

## [2.37.4] - 2026-09-23

### Fixed

- Section pages (The man, The charges, The witnesses): their title panel has no image, so its text sat in a narrow left-aligned column right of centre inside a full-width box, leaving empty space on three sides. The panel is now a centred title block (breadcrumb, Greek line, title and description centred, the description held to 58 characters a line) with tighter vertical padding, matching the centred section headings on the front page and the centred cards below. Measured on the live section page, the panel is 80px shorter. Panels with an image are unchanged.

## [2.37.3] - 2026-09-23

### Fixed

- Title-panel breadcrumbs were inconsistent. The last item switched from the typewriter face to Cinzel capitals, on a different baseline from the items before it; section pages ended the trail with the word "Section"; and pages such as Answers and The Verdict had no item for themselves, so "Home" took the current-page style. The trail now uses the typewriter face throughout, aligned on one baseline, and always ends with the current place in the ink colour: "Home · The man" on a section page, "Home · Answers to missionary claims" on a page, "Home · Reference · Glossary" under a parent, and the section, label and part on an article as before.
- The Greek line in the title panel takes the breadcrumb's size and sits the same distance above the title on every page.

## [2.37.2] - 2026-09-23

### Changed

- The Save as PDF button used a full-colour PDF file icon (red page, white fill, grey lettering), the only mark in the share row not drawn in the text colour; it looked pasted in at rest and turned into a red block on the filled hover state. It is redrawn on the 24-point grid of the print and email marks as a single-colour line drawing, a page with a folded corner and a download arrow, so it takes the text colour at rest and the cream on hover like every other mark.

## [2.37.1] - 2026-09-23

### Changed

- The "Study questions for this article" link in the reading-order band was a plain underlined line. It is now a pill with a 1px accent outline: an oxblood roundel carrying a question mark (in the manner of the prutah on the search button), the label, and after a hairline the number of questions in the set ("6 questions"), counted from the Study guide page. On hover or keyboard focus the pill fills with the accent colour and the roundel inverts; transitions are off for readers who ask for reduced motion. The pill is at least 44px tall, so it leaves the small-links tap-area rule.

## [2.37.0] - 2026-09-23

### Added

- Koine Greek inscriptions, each a New Testament word or phrase set small in uncials above an English heading that stays, with a tooltip giving meaning and verse: ΣΑΥΛΟΣ Ο ΚΑΙ ΠΑΥΛΟΣ ("Saul, who is also Paul", Acts 13:9) above The man; ΚΑΤΗΓΟΡΙΑ ("accusation", John 18:29) above The charges; ΟΙ ΜΑΡΤΥΡΕΣ ("the witnesses", Acts 7:58, the witnesses who laid their clothes at Saul's feet) above The witnesses; ΑΠΟΛΟΓΙΑ ("defence", Acts 22:1) above Answers; ΚΡΙΣΙΣ ("judgment", John 5:22) above The Verdict; and ΑΠΟΛΩΛΩΣ ("lost", Luke 15:24) beside "Error 404" on the not-found page. The section words appear on the front page and on the section pages, the Answers word on the front page's answers block and the Answers page. All checked against the SBL Greek New Testament and set in EB Garamond, since Cinzel has no Greek. The words live in `paulus_greek_marks()`; the search label added in 2.36.4 shares the style.

## [2.36.4] - 2026-09-23

### Changed

- The search field's label is Koine Greek in place of Latin: ΖΗΤΕΙΤΕ, "seek", from Matthew 7:7 (ζητεῖτε, καὶ εὑρήσετε, "seek, and ye shall find"), set in uncials without accents as the manuscripts wrote it, and marked `lang="grc"`. Cinzel has no Greek, so the label is set in EB Garamond. A tooltip gives the English and the verse. It had read "Quaere".

## [2.36.3] - 2026-09-23

### Fixed

- Front-page hero: with the kicker and the author's name added, the hero grew taller than a laptop screen, and its bottom meander border fell below the fold (70px below at 1366×768, 117px at 1280×720). On screens 1025px and wider the heading, subheading, name and introduction now scale with the screen's height as well as its width, the vertical spacing is tightened, and the portrait is held to the screen height less the header. Measured on the live front page, the border now sits inside the first screen at 1280×720, 1366×768, 1440×900, 1536×864 and 1727×978.

## [2.36.2] - 2026-09-23

### Changed

- The publisher's address and telephone return to the structured data (the Organization's PostalAddress and international telephone number), with the two helpers that build them. The book page still does not show them. The Theme Options labels say "structured data only".

## [2.36.1] - 2026-09-23

### Changed

- Book page: the publisher's address and telephone number are no longer shown; the name, registration number, email and website remain. The structured data stops publishing them as well (the Organization's PostalAddress and telephone), and the two helpers that built them are removed. Both fields stay in Theme Options, Publisher, marked as kept on record.
- The order button reads "Order the book" on the book page, as it does in the book panel under every article. It had read "Order from Langgam Fikir", and "Order from the publisher" where only an email was set.

## [2.36.0] - 2026-09-23

### Added

- Book page: a "Catalogue record" section after the contents, giving the second printing's library record as a list of label and value: title and statement of responsibility, edition, author, publication, physical description, language, notes, the seven subject headings, both ISBNs, the Bib ID and the OCLC number. The contents are left out, since the page already lists them in Malay. Values are set ragged-left in every width; below 560px the label sits above its value. Content version 2.36.0: an unedited copy of the book page gains the section on the next structure sync.
- `[paulus_catalogue]`, and a Theme Options tab, Catalogue record, holding the fields the Book tab does not (title statement, physical description, language, notes, subjects, ISBNs, Bib ID), each defaulting to the library record.

## [2.35.3] - 2026-09-23

### Changed

- Footer credit: the tablet opens "The English text of this site is drawn from the Malay original:" before the book's details, so the site reads as an English work taken from the Malay book, and the book as its source.

## [2.35.2] - 2026-09-23

### Changed

- Footer credit: the catalogue card is withdrawn and the tabula ansata restored. Its text is shortened to run three or four lines: "Mohd Elfie Nieshaem Juferi, *Paulus: Perosak Risalah Al-Masih*. Cetakan kedua. Seri Kembangan, Selangor : Langgam Fikir, 2025. ISBN 978-629-96135-0-3. OCLC 1531949453." The edition and imprint follow the library record of the second printing; the ISBN and OCLC number each stay on one line.
- Theme Options: the Catalogue card tab is removed. Its two fields still in use, Edition and Imprint, move to the Book tab. The 2.35.1 one-time upgrade for the card's fields is removed with them.

## [2.35.1] - 2026-09-23

### Changed

- Catalogue card: the entry follows the library record of the second printing. The heading is "Mohd Elfie Nieshaem Juferi."; the title paragraph adds the edition, "Cetakan kedua", before the imprint "Seri Kembangan, Selangor : Langgam Fikir, 2025"; the physical description is "xxvi, 193 pages : illustrations ; 21 cm"; two notes follow ("In Malay, with quotations from the Qur'an, hadith, etc., in Arabic." and "Includes bibliographical references."), then the contents, both ISBNs as catalogued ("9786299613503 (paperback)" and "6299613505 (paperback)"), seven subject tracings with the title tracing, and "Bib ID 300162873" beside the OCLC number at the foot. The record's "Islam -- Apologetic works", listed twice, is traced once.
- The card's design is pared back: plain cream stock, a hairline edge and a softer shadow, with the punched hole kept. The blue ruling and the red margin line are removed.

### Added

- Catalogue card tab: Edition, Contents, ISBNs as catalogued (one per line) and Bib ID; Notes now takes one note per line. A one-time upgrade moves fields still holding the 2.35.0 defaults to the new record.

## [2.35.0] - 2026-09-23

### Changed

- Footer credit: the colophon in a tabula ansata becomes a library catalogue card. The entry follows the book's national-library record: the author heading "Mohd. Elfie Nieshaem Juferi."; the title and statement of responsibility with the imprint "Seri Kembangan, Selangor : Langgam Fikir Enterprise, 2025"; "xxvi, 193 pages, 2 unnumbered pages ; 21 cm"; the ISBN; "Text in Malay"; the tracings "1. Paul, the Apostle, Saint. 2. Christianity -- Origin. 3. Apostasy -- Islam. I. Title."; and "OCLC 1531949453" at the foot. It is typed in Special Elite in catalogue indention on cream card stock with pale blue ruling and a red margin line, and a punched hole near the foot is cut with a CSS mask so the footer texture shows through it, with the drop shadow following the hole. The card keeps its cream stock and ink in every scheme. The tabula ansata rules are removed from ornament.css.

### Added

- Theme Options, Catalogue card tab: the author heading, title and statement of responsibility, publication, physical description, note and subject headings (one per line), each defaulting to the national-library record.

## [2.34.4] - 2026-09-23

### Changed

- Footer wordmark: the site icon sat inside the home link, so the link's focus ring and hover state wrapped icon and name together. The icon now sits outside the link, and only the wordmark "Apostle of Doom" is linked.

## [2.34.3] - 2026-09-23

### Added

- *The Verdict*: a portrait of Isma'il R. al Faruqi (1921–1986), placed after the passage of his that the page quotes, in the section "The other side has had its say". Supplied by the site owner as public domain; bundled in grey at 1,400 and 720 pixels. *The Verdict* now carries two figures.

### Changed

- Figures from outside Wikimedia Commons: a registry entry with an empty `source` gets a credit line of author and licence alone ("Image: Unknown photographer, Public domain."), and its ImageObject omits the Commons credit and `acquireLicensePage`. Content version 2.34.3.

## [2.34.2] - 2026-09-23

### Changed

- Writing-style pass (anti-AI style) over every page's own prose, the manifest's titles, descriptions and excerpts, the Theme Options defaults, the 404 excuses, the image alt text and the documentation, with quotations, scripture and titles left as written. Site text: one "in order to" cut from a caption; three contrastive constructions rewritten (the Eastern reading of redemption in *The church that followed Paul*, the milk in the Syriac martyrdom in *The failed prophet*, the council's ruling in *James*); padded sets cut in *By their fruits* ("hypocrisy, deviation, falsehood and lies" to "hypocrisy and falsehood", and "lazy, misguided and hypocritical" to "hypocrites", the charge Galatians 2:13 supports), *The letters of a man*, *How Paul came to own the New Testament*, *Twisting the scriptures* and *From Ibn Ḥazm to al Faruqi*. No anaphoric runs or clause tricolons were found. Nine articles rebuilt; content version 2.34.2.
- Documentation: the "rather than" and "instead of" reframes, em dashes, contractions, "actually" and "highlight" rewritten throughout README.md, readme.txt and this changelog, earlier entries included.

## [2.34.1] - 2026-09-23

### Changed

- Timeline, c. 5–10 CE: "a Jew of the tribe of Benjamin (allegedly), with Roman citizenship." The tribe rests on Paul's own word alone, as *Saul the persecutor* notes. Content version 2.34.1.

## [2.34.0] - 2026-09-23

### Added

- Timeline interaction. On hover or keyboard focus an entry takes a faint oxblood wash, its diamond marker grows and glows in the accent colour, and its date darkens. The spine, now drawn entry by entry, lights up in oxblood from the first entry down to the marker of the one under the pointer, with every earlier marker lit, so a reader sees how far into Paul's life the moment falls. At rest the spine is drawn at 35 per cent of the rule colour, so the lit stretch shows in every scheme, including Ochre, where the rule colour and the accent are the same oxblood. Transitions are switched off for readers who ask their device to reduce motion. Pure CSS; the spine fill uses `:has()`, and browsers without it keep the lit entry.
- Fourteen of the seventeen dates now link to the articles that treat them, each link labelled with the article's title and an arrow that moves on hover: Tarsus and Gamaliel to the profile, the persecution and the vision to *Saul the persecutor* and *The Damascus road*, Arabia to *A self-appointed apostle*, the first Jerusalem visit to *James*, Antioch to *The church that followed Paul*, Cyprus to *The Roman*, the council to *The Jerusalem Council*, Greece to *Adapting the message*, Ephesus to *By their fruits*, the collection year to *The purse*, the Temple vow to its section in *The Jerusalem Council*, the appeal to Caesar to its section in *The Roman*, and the death to *The failed prophet*. The links stay visible at all times, so they work by touch. Print drops them and greys the spine. Content version 2.34.0.

## [2.33.9] - 2026-09-23

### Fixed

- Timeline: all 17 dates read "c. 5–10" and so on, relying on the introduction's note that dates are in the Common Era. Each now carries CE ("c. 5–10 CE"), as does the range for Paul's death in the introduction. Content version 2.33.9; an unedited copy of the page refreshes on the next structure sync.

## [2.33.8] - 2026-09-23

### Fixed

- Footer base row: the colophon tablet sat at the far left and the badges at the far right, with nothing between them on wide screens. The two now sit together as one centred group with a 3rem gap, and stack centred on narrow screens. The row is centred both in `parts/footer.html` and in the stylesheet, so a footer customised in the Site Editor follows too.
- The tabula ansata handles on the colophon were drawn as borders clipped to a dovetail shape, and the clip left only two thin vertical strokes, seen as stray "|" marks either side of the tablet. They are now solid dovetails in the ink colour, narrow where they meet the tablet and wide at the outer edge.

## [2.33.7] - 2026-09-23

### Changed

- Front-page hero: the author's name stands alone under the subtitle, as on a book cover. The "By" label and the "Author of *Paulus: Perosak Risalah Al-Masih*" line are removed; the book is already named across the page.
- Article byline: "By" removed; the name in Cinzel capitals stands on its own beside the reading time.

## [2.33.6] - 2026-09-23

### Fixed

- The one-time repair also restores the hero kicker ("The case against Paul of Tarsus", the line above the front-page heading), emptied by the same sync fault. It runs again for sites that already took the 2.33.5 repair, and fills only fields that are still empty.

## [2.33.5] - 2026-09-23

### Fixed

- Theme Options fields emptied by the theme itself. The sanitiser registered for the options record runs on every write to it, and wrote an empty value for any field not in its input. The theme's own writes pass only the keys they change: from 2.30.0 the structure sync updated the front-page description this way, and every field the site had never saved (so showing its default) was blanked. On apostleofdoom.org this removed the footer description, the AI Visibility badge and the front-page search title, so the home page was titled with the site name alone. The sanitiser now keeps a field's stored value when the field is absent from the input, and blanks nothing.
- A one-time repair (`paulus_upgrade_2335()`) restores the footer description, the footer badges and the front-page search title to their defaults where they are empty. Other fields are left alone, since an empty field may be deliberate; UPGRADING.md asks for a check of the Front page tab.

## [2.33.4] - 2026-09-23

### Fixed

- The footer showed no site description when the Theme Options footer description was saved empty, printing only "Published by Langgam Fikir (2025)." It now falls back to the WordPress tagline (Settings, General), so the site's own description always appears under the wordmark. The field's label says so.

### Changed

- The description and the publisher credit are two lines: the description in the body face, then "Published by Langgam Fikir (2025)." in a smaller, muted line. They had been joined into one sentence, which read correctly only with the default description.

## [2.33.3] - 2026-09-23

### Changed

- Theme Options footer credit: "Paulus, built by MENJ for Apostle of Doom", with MENJ linking to https://github.com/menj. Both come from the theme header (Author, Theme URI).

## [2.33.2] - 2026-09-23

### Changed

- Theme Options redesigned. The screen had kept WordPress's stock form layout. It now opens on a masthead in the active scheme's colours: the site icon in an accent ring, the site name and theme version in the label face, "Theme Options" in Cinzel capitals, and a "View site" button. Tabs carry an accent underline; fields sit in rounded cards with hairline rules between rows and accent focus rings; the colour schemes are larger swatch cards and the hero images a grid with accent selection. The screen follows the chosen scheme at once, before saving, so a scheme can be judged in place. "Save options" becomes "Save changes" on a sticky bar at the foot of the form. The theme's bundled fonts load on this screen only.

### Added

- Admin footer credit on Theme Options: "Paulus, designed and built by Mohd Elfie Nieshaem Juferi for Apostle of Doom", with the author's site and the front page linked, in place of WordPress's "Thank you for creating with WordPress", and "Paulus <version>" in place of the WordPress version. Other admin screens keep WordPress's text.

## [2.33.1] - 2026-09-23

### Fixed

- The admin menu entry under Appearance and the screen's heading read "Theme options"; both now read "Theme Options", as do the references in the code comments, README.md, UPGRADING.md and readme.txt. Earlier changelog entries keep the wording they were written with.

## [2.33.0] - 2026-09-23

### Added

- Front-page hero: the author's name, under the subheading and above the introduction, in Cinzel capitals in the accent colour, with "Author of *Paulus: Perosak Risalah Al-Masih*" beneath it. Both come from the Book tab (author, Malay title).

### Changed

- Article byline: the author's name is set as a signature in Cinzel capitals at up to 1.25rem in the ink colour, where it had been the same small typewriter label as the reading time. "By" and the reading time stay in the label face beside it. The Save as PDF sheet and the print stylesheet set the name at 12pt.

### Fixed

- The Save as PDF button showed a text label in place of its icon on every site. `paulus_icon()` passed icon names through WordPress's `sanitize_file_name()`, which turns a bare name that is also a file extension into "unnamed-file.<ext>", so "pdf" was looked up as `unnamed-file.pdf.svg` and never found; the other marks were unaffected because their names are not extensions. Icon names are now checked as plain slugs, segment by segment, which still refuses any path outside the icon folder.

## [2.32.2] - 2026-09-23

### Added

- UPGRADING.md: the routine for updating a live site, what the structure sync changes and what it leaves alone, the templates that need resetting if they were customised in the Site Editor, and notes for each version from 2.26.5.

### Changed

- README.md brought up to date: the article layout after the removal of the "This series" list; the front-page search title option; `[paulus_404_quip]`, `[paulus_link]` with its self-closing form and `anchor` attribute, and the status of `[paulus_series_nav]`; the author card's plain-heading name; the footer site icon and the muted front-page masthead; the build details (reading-order notes, every apparatus mark stripped, `{{fig:}}`); a new "Editorial conventions" section (the two Pauls, cross-references, verification, figure placement); the title and description rules and their behaviour with SEO plugins; the 404 page; and the photograph count, sourcing and licensing notes. The installation step names the current zip, and the last em dashes are gone.
- readme.txt: description and installation updated to match.
- `commons-meta.json` carries every registered figure; 21 entries were missing.

### Fixed

- Two figures added in 2.29.0 repeated works already on the site: the Poussin in *Ego, epilepsy and narcissism* is the same Louvre painting as the one in *Five hundred witnesses and an angel of light*, and the Veneziano engraving in *The Roman* reproduces the Raphael cartoon already shown in *Perjury, curses and the whited wall*. Both are removed, with their files and registry entries. *The Roman* now shows a Roman military diploma from Judaea, 90 CE (CC BY-SA 3.0, licence checked), in its section on citizenship.
- Content version 2.32.2.

## [2.32.1] - 2026-09-23

### Fixed

- Cross-references. Eight articles named other parts of the site in their running text ("set out under Count·II," "examined in The vision," "treated in The Islamic tradition," "answered in the Answers," the book's title) without linking them; some linked only from a footnote, some not at all. All 26 such references are now links, each to the article that holds the material: a reference to Count·V on the disputed letters opens the "Two Pauls" section, Count·V's typology opens the Typology section, and so on.
- *The religion of Paul in Malaysia and Southeast Asia*: a note said "The full list is given below," but notes print after the article's Further reading list, so the list stood above the note. The note now links to Further reading by name.
- Content version 2.32.1.

## [2.32.0] - 2026-09-23

### Changed

- The not-found page. Its heading is now one of eight excuses for the missing page, chosen at random on each visit and each drawn from Paul's own record: the page went to Arabia for three years (Galatians 1:15–18), saw a light on the road that no two witnesses agree on (Acts 9, 22, 26), was seen by five hundred nameless witnesses (1 Corinthians 15:6), was let down the wall in a basket (2 Corinthians 11:32–33), became all things to all men (1 Corinthians 9:20–22), was shipwrecked thrice (2 Corinthians 11:25), swears before God that it lies not (Galatians 1:20, against Acts 9), or is absent in body and present in spirit (1 Corinthians 5:3). Each carries its reference and a "Hear another excuse" link that draws a new one. Only the letters Paul wrote, and Acts, are used. "Error 404 · Page not found" stays above the joke, and the plain explanation, the links and the search form follow below a rule, so a lost reader still finds the way.

## [2.31.0] - 2026-09-23

### Added

- *How Paul came to own the New Testament*: a section, "Two Pauls: the man and the canon," setting out the site's method. Charges against Paul himself rest on the seven letters scholars accept as his, with Acts as a later and weaker witness; charges against the religion that bears his name draw on all thirteen, because the church received all thirteen as his. The section notes the six disputed letters and the anonymous Hebrews, and the second-century contest between the Pastoral letters and the Acts of Paul and Thecla, each claiming Paul. Notes to Dale B. Martin's Yale lectures 17, 19 and 20.
- *Seven doctrines*: a reply to the reading of Paul "within Judaism," which holds that he closed the law to Gentiles only. His own words to those "that know the law" (Romans 7:1, 6), "not being myself under the law" (1 Corinthians 9:20, in the Greek of the critical text), the rebuke of Peter at Antioch (Galatians 2:14) and "but dung" (Philippians 3:5–8).
- *Twisting the scriptures* and the law answer: Hebrews 8:13, "ready to vanish away," set against the verse of Jeremiah it quotes, which writes the law on the heart.
- *Adapting the message to the pagans*: the Hellenistic background of divine fathers and mortal mothers and of gods renamed across peoples, after Martin's lecture on the Greco-Roman world.
- Thirteen figures for The charges and The witnesses, each licence checked on its Commons page: El Greco's Peter and Paul; the Areopagus; Rembrandt's Moses with the tablets; La Hyre's Paul on Malta; Guercino's Hagar and Ishmael; the Etchmiadzin relief of Paul and Thecla; Bloemaert's Moses striking the rock; the Habib-i Neccar Mosque at Antakya; the Great Mosque of Kufa in 1915; the Tughrul Tower at Rayy; the grave of Isma'il R. and Lois Lamya al Faruqi; St George's Church, Penang; and a page of Codex Sinaiticus, the first figure on *The Verdict*.

### Fixed

- Attribution of the disputed letters. Every passage that made a charge against Paul himself from a letter scholars do not accept as his now either argues from an undisputed letter or says plainly that the letter was written in his name. The Jesus-and-Paul table in *Adapting the message* quotes Philippians 2:6 and Romans 5:9 in place of Colossians and Hebrews; *Seven doctrines* quotes Galatians 2:16 and Romans 14:14 in place of Ephesians and Colossians; the passages on women and on slavery, in *How Paul came to own the New Testament* and *Slaves, Caesar and the witnesses of conscience*, now rest on 1 Corinthians 11 and 7:21, with Ephesians, Colossians and 1 Timothy marked as his school; the typology note cites Romans 5:14 and 1 Corinthians 10; the Logos vocabulary, the Qurʾān article, the Jannes and Jambres passage, the Ephesians quotation of Psalm 68, and several footnotes are relabelled to match.

### Changed

- *The letters of a man*: a note that three of its letters are held to be his school's, weighed as the scripture the church made them.
- Content version 2.31.0. Unedited copies of the 18 changed pages refresh on the next structure sync.

## [2.30.0] - 2026-09-23

### Changed

- Titles. Every page now takes the form "<page title> | Apostle of Doom" in at most 50 characters: articles, pages, the three sections, the front page, search results and the not-found page. Each article, page and section has a short search title in the manifest (32 characters at most, the room left after " | Apostle of Doom"), and the front page has its own in Theme options > Front page. Where no short title is set, the page's own title is used and cut at a word boundary if it would run past the limit; the site name is never cut.
- Descriptions. All 47 descriptions are rewritten to 120 to 130 characters, each describing its own page and closing on a quiet invitation in place of the old imperatives ("Read the record.", "Order the book."). The sections have descriptions of their own for the first time, in place of their long archive introductions. Any description, however it was entered, is held to 130 characters on output.
- With Rank Math or Yoast active, the theme supplies the same title and description to the plugin, including its Open Graph and X tags, so the format holds whichever plugin writes the head. Titles or descriptions typed into the plugin's own fields are replaced by the theme's.
- The editor's side box is now "Search title and description", with a title field limited to the available 32 characters and the description limited to 130.
- Sync: shipped titles and descriptions reach existing posts, pages and sections, and the front-page description option, wherever the stored value is empty or still one this theme shipped earlier (listed in the manifest as `prior_meta`). Values written by hand are kept.
- Content version 2.30.0.

## [2.29.1] - 2026-09-23

### Fixed

- Answers, "Did Paul abolish the law?": the answer set Romans 3:31 against Ephesians 2:15. Ephesians is among the letters most scholars do not accept as Paul's, and the site itself says only seven letters are his, so the argument rested on a text an opponent could disown. It now sets Romans 3:31 against Romans 7:6, where Paul uses the same verb, *katargeō*, in the same undisputed letter ("delivered from the law"), and adds Galatians 4:9–10, where he calls Gentile law-keeping a return to "the weak and beggarly elements." The page's notes are renumbered in reading order (21 in all). The matching study question now names Romans.

### Added

- *A self-appointed apostle*: Paul's own itinerary in Galatians 1:17–19 (Arabia, Damascus, and Jerusalem only after three years, seeing Peter and James alone) set against Acts 9:26–27, where Barnabas brings the new convert "to the apostles," with Paul's oath in Galatians 1:20 and a note to Dale B. Martin's Yale lectures on which account historians prefer.

### Changed

- Content version 2.29.1.

## [2.29.0] - 2026-09-23

### Fixed

- Footnote numbering. In 23 of the 31 articles the shipped notes were numbered out of reading order (scripture blocks took the first numbers wherever they fell), so a reader met note 13 before note 1. Every article is now rebuilt from its source in `content/src`, and each one's notes run 1, 2, 3 in the order they appear. An audit before the rebuild confirmed that the text and the notes themselves were identical to the shipped files in all 23; only the numbering changes.
- Study-question links. *Saul the persecutor* and *A self-appointed apostle* linked to a study-questions section that did not exist. The section now exists.
- Answer links. Each "Full evidence" link now shows the title of the article it opens, drawn from the article itself, so the label cannot drift again. Two links were also retargeted to the article that holds the evidence: the Muslim scholars answer now opens *The early Islamic record* (where Khushaysh ibn Aṣram and ʿAbd al-Jabbār are treated), and the law answer opens *Seven doctrines* at "The law abolished and cursed" (the first part of that series, which the link used to open, does not discuss the law).

### Added

- Study questions for eight articles that had none: *Saul the persecutor*, *The Roman*, *The purse*, *The first witnesses against Paul*, *James, the brother of ʿĪsā ibn Maryam*, *The Qurʾān as witness*, *An epistle to the churches of Paul*, and *The religion of Paul in Malaysia and Southeast Asia*. Every article now reaches a set of questions, its own or its series'.
- Figures for the section The man, following the placement rule of 2.27.0: Herodium in *Who was Paul of Tarsus?*; Agostino Veneziano's 1516 engraving after Raphael's blinding of Elymas in *The Roman*; the spoils relief on the Arch of Titus in *Saul the persecutor*; Caravaggio's Odescalchi conversion in *The persecutor and his guilt*; Poussin's rapture of Paul in *Ego, epilepsy and narcissism*; the Ohrid fresco of Epiphanius in *The flesh*. Each licence was checked on its Commons page.

### Changed

- *The religion of Paul today*: the 1807 abridged Bible gives way to a photograph of John Shelby Spong (Scott Griessel, CC BY-SA 2.0), beside the passage that quotes him. The 1807 files and their registry entry are removed, along with the schema rule for printers that existed only for them.
- Front page: the masthead is set in the muted ink colour, so the hero title leads; on every other page it is unchanged.
- Content version 2.29.0. Unedited copies of the 27 changed pages refresh on the next structure sync.

## [2.28.2] - 2026-09-23

### Added

- Study questions: one question added to each of the four sections whose articles or answers changed in 2.28.0, so the questions follow the new material. The Damascus road asks about φωνή read as a voice in one verse and a sound in the next; Paul against the disciples, about 2 Peter as the only letter in which Peter praises Paul; The law as a curse, about *katargeō* in Romans 3:31 and Ephesians 2:15; How Paul came to own the New Testament, about the tests said to have excluded the other gospels. The existing questions are unchanged: none of them relied on the details corrected in 2.28.0.

### Changed

- Content version 2.28.2. An unedited copy of the page refreshes on the next structure sync.

## [2.28.1] - 2026-09-23

### Fixed

- The "Full evidence:" line under each answer was pulled up into the paragraph above by a negative margin, so it sat hard against the last line of text, closer still where that line carried a footnote marker. Its small typewriter label and the much larger bold link beside it also sat unevenly. The line now stands 0.75rem below the answer as its own row, the label and link are laid out on a shared baseline with a fixed gap, and the size gap between them is narrowed (label 0.8rem, link 1rem). The front-page accordion gets the same treatment.

## [2.28.0] - 2026-09-23

### Added

- Answers: four new questions, for twelve in all. Did Paul abolish the law, or only deny that it saves (the same verb, *katargeō*, in Romans 3:31 and Ephesians 2:15)? Do the three accounts of the Damascus road agree (the men who "stood speechless" against "we were all fallen," and the φωνή that is a voice in one verse and a sound in the other)? Did Peter endorse Paul's letters (2 Peter, its authorship and its late reception)? Were the other gospels left out because they were anonymous, late or Gnostic (the anonymous canonical gospels and Hebrews, and the law-keeping Ebionites who rejected Paul)? Every verse was checked against the KJV and SBLGNT text, and each scholarly claim against a live source; the notes continue the page's numbering (10 to 20).
- The Damascus road: a paragraph on the "sound, not voice" reading of φωνή, answering it from Acts 9:4 and 22:9.

### Fixed

- The Damascus road: the comparison table said "Paul alone" fell in the first two accounts. Acts 9 has Paul fall while the men "stood speechless," and Acts 22 does not say what the companions did, so the cells now say exactly that. The contradiction the article draws, Acts 9:7 against 26:14, stands on those two verses alone.
- How Paul came to own the New Testament: the justification example paired Romans 3:28 ("without the deeds of the law") with Romans 2:6 ("according to his deeds"), which let a reader answer that the law's works and good deeds are different things. It now pairs Romans 2:13 ("the doers of the law shall be justified") with Romans 3:20 ("by the deeds of the law there shall no flesh be justified"), where both verses speak of the law. The article's footnote numbering is unchanged.
- `build.py` now strips the SBLGNT apparatus mark ⸁ along with the others; Romans 2:13 carries one, and it would otherwise have appeared in the Greek text.

### Changed

- Content version 2.28.0. Unedited copies of the Answers page and the two articles refresh on the next structure sync.

## [2.27.4] - 2026-09-23

### Added

- The footer wordmark carries the site icon beside the name, in a round frame with the oxblood ring of the author portrait. It uses the icon set under Site Identity, and the bundled icon (a 96px copy of 3 KB, in place of the 512px original of 240 KB) when none is set. The icon is decorative and sits inside the home link, so the name stays the link text. The header masthead remains a wordmark alone.

## [2.27.3] - 2026-09-23

### Fixed

- The front-page lede was justified with automatic hyphenation. Four short lines cannot absorb the stretch, so the first line opened with wide gaps between words ("Saul of Tarsus hunted the") and "centuries" broke across lines as "cen-turies". The lede is now set ragged-right with no automatic hyphens, like the other display text above it.
- The hero's actions still paired a filled button with a plain underlined link, the mismatch 2.26.4 removed from the book panel. About the book is now the same outlined button used there, so Read the charges and About the book read as a pair; the gap between them is tightened to suit two buttons.

## [2.27.2] - 2026-09-23

### Changed

- Saul the persecutor, under "Letters from the high priest": the arrest passage names the book in the text again, now with its publisher and year, and keeps the first person: "In *Polis Raja Di Malaysia* (Langgam Fikir, 2026), I recount how…". The footnote with the full reference and pages is unchanged. Unedited copies refresh on the next structure sync.

## [2.27.1] - 2026-09-23

### Fixed

- Saul the persecutor, under "Letters from the high priest": the passage on the arrest described the site's own author in the third person ("the author recounts how, after his own arrest"), as though someone else had written the book it cites. It now speaks in the first person, as testimony should, and the book's title leaves the body text for the footnote, which already carries it in full. Unedited copies refresh on the next structure sync.

## [2.27.0] - 2026-09-23

### Added

- More figures in the chapter *Paul, the father of a new religion*, the pilot for placing figures by length (about one for every 700 to 800 words, one per section at most, none in the first screen or in the closing section). The church that followed Paul gains two: Marcion in the woodcut portraits of the Nuremberg chronicle of 1493 (Rijksmuseum, CC0), and a 1904 reproduction of the Alexamenos graffito from the Palatine (public domain). The religion of Paul today gains the title page of the 1807 Bible abridged for enslaved Africans in the British West Indies, which kept "Servants, be obedient" and cut the Exodus (public domain). The failed prophet already carried three and is unchanged. Each licence was checked on its Commons file page; the files are bundled at the house sizes in `assets/images/church/` and registered in `paulus_figures()`, so the credit lines, the lightbox sequence and the ImageObject schema pick them up.
- Image schema: a printing house named as a figure's author is described as an Organization.

### Changed

- Content version 2.27.0. Unedited copies of the two articles refresh on the next structure sync; copies edited by hand are left alone.

## [2.26.5] - 2026-09-23

### Removed

- The "This series" list after an article. It was the third listing of the same parts on one page: the side rail carries them under "In this chapter" through the whole text on wide screens, the title panel carries them on narrower screens, and the reading-order band directly beneath gives the previous and next part at every width. The `[paulus_series_nav]` shortcode remains available for manual placement; only its place in the single-article template is gone.

## [2.26.4] - 2026-09-23

### Changed

- The book panel's actions are redesigned. The price had been set inside the order button ("ORDER THE BOOK, RM 45.00"), where the display face has no figures, so the number fell back to a smaller face and the button read as a price tag. The price now stands on its own, in Cinzel capitals with the format above it in the typewriter face ("Paperback / RM 45.00"), and the button simply says Order the book. About the book, which was a plain underlined link beside a filled button, is now a matching outlined button of the same size that fills on hover, so the two read as a pair of choices.
- In the details line, each item keeps together: the ISBN no longer breaks across two lines at its hyphen.

## [2.26.3] - 2026-09-23

### Fixed

- The side rail ran on past the end of the article: it stayed pinned beside the author card and the "This series" list, which repeated its own list of parts side by side, and slid under the reading-order band. The rail now stops where the article text ends (measured by the reader script, kept current as the page and images load and on resize), so after the text there is one list of parts only.
- "More from" under an article listed every part of every chapter in the section, thirteen entries on The Charges, including the parts of the reader's own chapter already listed under "This series" just above. It now leaves out the reader's own chapter and lists each other chapter once, by its title and first part, as the section page does.

## [2.26.2] - 2026-09-23

### Fixed

- On screens 1240px and wider the parts of a chapter were listed twice within one screen: in the title panel under the byline, and in the side rail under "In this chapter". The title-panel list now gives way wherever the rail is shown; below 1240px, where there is no rail, it remains, and the "This series" list after the text is unchanged.
- The first part of The character of Paul said "These two articles examine his conduct" although the chapter has had three parts since 2.16.0. It now says three. Unedited copies refresh on the next structure sync.

## [2.26.1] - 2026-09-23

### Changed

- The author's name at the head of the author card is a plain heading again. It linked to the author's site, and so did the same name opening the bio directly beneath it, which put two links to one address a line apart; the one in the bio remains, where a link reads as part of the sentence. The heading's underline and hover styles are removed with it.

## [2.26.0] - 2026-09-23

### Added

- Structured data for the parts of the site the graph did not yet describe. Section pages are a CollectionPage whose main entity is an ItemList of their chapters in reading order, one entry per series as the page lists them. The Answers page is an FAQPage, each h2 a Question and the paragraphs under it, up to the "Full evidence" link, its Answer, with footnote markers stripped. The book page is an ItemPage whose main entity is the Book; search results are a SearchResultsPage; the front page and reference pages are WebPages, the front page about Paul of Tarsus. The WebSite carries a SearchAction for the new site search.
- Every photograph placed with `[paulus_figure]` is described as an ImageObject with its licence (Creative Commons URL, or the Public Domain Mark), the Commons page as `acquireLicensePage`, the credit line and the creator (a person, or an organisation for museums and firms; none for unknown painters and scribes). This is the licence metadata Google reads for Images results.

### Fixed

- The publisher's address was one string holding street, postcode, town and state together; it is now split into `streetAddress`, `postalCode`, `addressLocality` and `addressRegion`. The telephone is given in international form (+60-11-7346 8081).

### With Rank Math

- Rank Math keeps the page node, the article, breadcrumbs, the organisation and the site. The theme adds, into Rank Math's own graph and only where Rank Math has no node of that type, the section ItemList, the Answers FAQPage, the photographs' ImageObjects, and, as before, the Book and the author. Checked with a simulated Rank Math graph: one JSON-LD script per page, no type duplicated.

## [2.26.0] - 2026-09-23

### Changed

- The footer credit gives the year of publication after the publisher: "…published by Langgam Fikir (2025).", the year taken from the "First published" field so a new edition updates it.
- The publisher's address in structured data is split into its parts (street, postcode, town, state, country) where it had been one string, and the telephone is given in international form (+60-11-7346 8081).

### Added

- Structured data describes every kind of page, not only articles and the book: sections as a CollectionPage whose main entity is an ItemList of their six pieces in reading order; the Answers page as an FAQPage of its eight questions, each answer taken from the text under its heading; the book page as an ItemPage whose main entity is the Book; search as a SearchResultsPage; other pages as a WebPage; and the WebSite with a SearchAction pointing at the new site search.
- Every photograph placed in the text is published as an ImageObject with its licence (Creative Commons or the public-domain mark), the Commons page as the place to acquire the licence, its credit and its creator: the image-licence metadata Google shows in Images.
- With Rank Math active, its own page node, breadcrumbs, organisation, person and website stand; the theme adds only what Rank Math does not publish (the Book, a section's ItemList, the Answers FAQPage and the photograph ImageObjects), each as a separate node. Checked on all page types with and without Rank Math's graph: valid JSON-LD and no reference to an entity that is not in the graph.

## [2.25.6] - 2026-09-23

### Changed

- The publisher credit in the footer brand block was a separate line in the typewriter face ("Published by Langgam Fikir"), which read as a label detached from the description above it. It now closes the description as one sentence in the body face: "…drawn from the book by Mohd Elfie Nieshaem Juferi, published by Langgam Fikir.", with the publisher's name linked. Either half still stands alone if the other field is empty.

## [2.25.5] - 2026-09-23

### Fixed

- An empty band sat between the footer's brand block and its link columns. The brand block could grow to 30rem while its description stopped at 34 characters a line, so the unused width, plus the gap, pooled beside it, and the link columns were pushed across to take what remained. The brand block and each link column now take equal thirds of the width, and the description may run to 46 characters, filling its third.

## [2.25.4] - 2026-09-23

### Changed

- The sitemap page moves from `/site-map/` to `/sitemap/`. On the next structure sync the installer renames the existing page in place, so its content, edits and ID carry over; this is driven by a new `was_slug` key in the manifest, usable for any future page move. The old address answers with a 301 redirect to the new one, since WordPress redirects the old slugs of posts but not of pages. Rank Math's and WordPress's own XML sitemaps (`*.xml`) are unaffected. `content_version` moves to 2.25.4.

## [2.25.3] - 2026-09-23

### Changed

- The HTML sitemap page is titled "Sitemap" (formerly "Site map"), and so is its link in the footer, on the 404 page and in breadcrumbs, which all read the page title. `content_version` moves to 2.25.3 so existing sites pick up the new title on their next structure sync; a title already changed by hand in WordPress is left as it is. The address stays `/site-map/`, so existing links and search listings keep working.

## [2.25.2] - 2026-09-23

### Changed

- The author card appears only on articles and the book page. Since 2.24.0 it had been on every page, including the front page, section listings, reference pages, search and the 404 page, where there is no piece of the author's writing to attribute; that went further than the usual practice of an author box on articles. The fallback that placed it above the footer is removed.

## [2.25.1] - 2026-09-23

### Changed

- The author card moves up to follow the text directly on articles and pages, after the references and before the series list, reading-order band, related links and book panel, where readers look for who wrote what they have just read, and where authorship sits beside the content it vouches for. It had been attached to the footer, which put five other blocks between the end of an article and its author. Pages without body text of their own (front page, section listings, search, 404) keep it above the footer. It is attached to the post-content block as that renders, so Site Editor templates get it too; it appears once per page, and post content rendered for other posts inside a query loop is left alone.

## [2.25.0] - 2026-09-23

### Added

- The author card's medallion shows the author's portrait, where it had shown his initials: `assets/images/author-portrait.webp`, cropped head and shoulders from the supplied photograph to 240×240 (8.6 KB), its transparent background letting the scheme's accent colour (or the bronze prutah, with the ornament on) show behind it. The medallion grows to 7.5rem (6.5rem on phones) so the face reads at a glance, and the photograph is inset so its rings still show. The monogram remains as a fallback if the file is removed.
- Person structured data carries the portrait as `image`.

## [2.24.1] - 2026-09-23

### Fixed

- The author card's links belong inside the bio text, but on a site whose bio was saved as plain text by an earlier version they appeared instead as a separate row of bare addresses under it. That row is removed. A plain-text bio now gets its links added in place: the author's name, Bismika Allahuma (a bare "bismikaallahuma.org" is shown by that name), The Muslim Apologist and the publisher, each linking to the address set in Theme options, so the saved bio needs no retyping. A bio that already contains links is used as written.

## [2.24.0] - 2026-09-23

### Added

- "Saul the persecutor" gains a section, "Letters from the high priest", excerpting the author's own account of the Paul parallel from *Polis Raja Di Malaysia* (Langgam Fikir, 2026), pp. 142–144, verbatim.
- "Who was Paul" no longer presents Paul's Benjamite lineage and Pharisee affiliation as established fact, matching the new note; the note on those claims now also cites Acts 26:5 and Romans 11:1 and records that these self-descriptions have no independent, contemporaneous corroboration.
- The footer credit line now carries the book's OCLC control number after the ISBN, and the Book structured data carries it as an `identifier` with `propertyID` OCLC. Both are omitted when the field is empty.
- Social profiles: a Theme options field (Book tab), one URL per line, the platform detected from the address. They appear as a row of marks in the footer brand block and are added to the author's `sameAs`. The full Minimalist Social Icons pack is bundled in `assets/icons/social/` (45 platforms; its readme is in `licenses/`), and a platform it does not cover is linked by name. `paulus_icon()` now reaches that subfolder, refuses `.` and `..` path segments, and converts the pack's hard-coded black fills to the text colour so every mark follows the scheme.
- The footer gains a brand block: the site wordmark, a description of the site, and the publisher credit. The description is a new Theme options field (Front page tab), since sites often leave the WordPress tagline at its default.
- The author bio is now a single card (monogram medallion, name, bio, links to the author's site, YouTube channel and publisher, and a collapsible list of his other books), rendered above the footer on every page as well as under articles.
- The author card links out: the name to menj.blog, and, in the bio, Bismika Allahuma, The Muslim Apologist and Langgam Fikir to their own sites. The bio field now accepts links and light emphasis (`a`, `em`, `strong`, `cite`), filtered through `wp_kses`; the separate links row is shown only when the bio has no links of its own.
- Three new Theme options fields on the Book tab: the author's website (which the card's name links to), the author's YouTube channel, and "Other books by the author", one per line as Title (Publisher, Year).
- `content_version` moves to 2.24.0, so sites pick these up on the next structure sync; only text still unedited since the last sync is refreshed.

### Changed

- The footer link columns were capped at `max-width: 560px` inside an 1180px footer, so they crowded into the left half and left the right half empty. The cap is gone and the footer is now a brand block beside the link columns, filling the width. The wordmark moves out of the bottom row into that block.
- Footer columns use flex, since `grid-template-columns: repeat(auto-fit, …)` renders inconsistently; the ornament layer's hairline between columns was rewritten to match (it relied on a negative margin sized for the old grid).
- Rank Math now takes precedence over the theme's structured data, type by type. The theme hooks `rank_math/json_ld` and adds only the types absent from Rank Math's own graph for that request, so anything Rank Math manages is left untouched (subtypes count: BlogPosting or NewsArticle means it owns the article), while what it does not emit (the Book above all, since its schema module has no Book type) still gets published. Entities added this way inline their own author and publisher, with no reference to Rank Math's `@id` values, and are keyed `paulus_*`, which Rank Math's own entity-linking pass leaves untouched (it only rewrites `schema-*` and `richSnippet` keys). The filter runs at priority 100, after that pass, so it sees the final graph. Checked against Rank Math 1.0.279: on an article with Rank Math's defaults the theme adds nothing at all. If Rank Math is active but publishing no graph at all (its schema module switched off), the theme prints its own.
- The other detected SEO plugins (Yoast, AIOSEO, SEOPress, The SEO Framework) can't be inspected the same way, so there the theme still adds only the Book, which none of them emits.
- The bio pasted into the book page content is removed; the card renders it from Theme options instead, so it can't drift out of step between pages. A book page that has been hand-edited keeps the old pasted copy and will show the bio twice; delete its "About the author" and "Other books" sections.
- Person structured data now lists the author's site, apologetics site and YouTube channel under `sameAs`, uses the author website as `url`, and strips the bio's markup out of `description`.
- `[paulus_about_author]` now renders nothing, kept registered only so a customised template neither duplicates the card nor prints the raw shortcode.

### Fixed

- `wordCount` in Article schema counted with `str_word_count()`, which is not UTF-8 aware and miscounted the Greek, Arabic and transliterated words throughout these articles, and counted shortcode syntax as words. It now strips shortcodes first and counts with a Unicode-aware pattern.
- Article illustrations now declare an image licence, since they are public domain: `license` points at the Public Domain Mark by default and no `copyrightNotice` is asserted over them, while credit is still given. Two new Theme options fields (Book tab) make both the licence URL and an optional licence-acquisition page configurable; clearing the licence URL restores the previous `copyrightNotice` behaviour. The book cover and publisher logo are deliberately excluded, since neither is public domain.
- Organization structured data used the book cover as the publisher's `logo`. Langgam Fikir's own logo now ships as `assets/images/publisher-logo.png` (500×500, transparent, quantised to 64 colours: 470 KB down to 78 KB with no visible change) and is used instead, with its dimensions declared. The cover remains the Book entity's `image`, which is what it should be.
- `inLanguage` on Article and WebSite was hard-coded to `en`; both now follow the site's own locale.
- The Save as PDF icon was drawn so that its "PDF" lettering filled in the same direction as the page shape, cancelling into a solid block. It is replaced with a full-colour PDF file mark (red page, folded corner, "PDF" lettering), the one exception to the share row's text-coloured marks. `paulus_icon()` now strips any width and height an icon file declares on its root before setting its own 16px: this file ships at 75mm, and since a browser keeps the first of two duplicate attributes, the button would otherwise have rendered at that size.
- The Print and Save as PDF buttons rendered as an empty circle whenever their icon file could not be read (the social links already skip themselves in that case); they now show a short text label instead.
- Documentation brought up to date with this release: the Theme options table, the file tree (`options-fields`/`options-render`, `licenses/`, the publisher logo), the shortcode table (including the figure, search and footer-badge shortcodes, which were never listed), a new section on the author card and footer, the structured-data and Rank Math behaviour, the field-by-field edit protection, and the portable build. The duplicate "Search" heading is fixed: the first of the two is about search engines. `readme.txt` gets its article count corrected (26 to 33) and changelog entries for 2.22.2 and 2.23.0.
- Theme options, Book tab: the image licence fields moved to the end of the tab, where they no longer split the bibliographic fields.

## [2.23.0] - 2026-09-22

### Fixed

- Importer: manual edits to an article's body could be silently discarded the second time a release changed the shipped text for that article, even though the edit correctly survived the first such change. Title and excerpt are now protected independently of the body, so a body refresh no longer overwrites them.
- Importer: a legacy upgrade (2.0.0) could write an empty article body if its bundled source file were ever renamed or removed; all `paulus_content_file()` results used in one-time upgrades are now checked for an empty return before writing.
- Importer: a manual recategorisation of an article was reset on every reinstall; category assignment is now tracked against a recorded baseline, so a manual change is recognised and left alone. On a site upgrading through this fix (no baseline yet), a category is only reassigned when the article is plainly untouched (no category, the default one, or already the target).
- Importer: `menu_order` and `page_template` were never brought in line with the manifest for a page that already existed; they are now reconciled the same way, protected by the same baseline tracking so a manual reorder or template change is not undone; with no baseline yet, a differing value is left alone and treated as a deliberate edit.
- Importer: a failed or partial site-structure sync could still be marked complete, so it was never retried; the sync is now marked complete only when nothing failed, and a simple lock prevents two overlapping sync attempts.
- Every one-time upgrade function (`paulus_upgrade_*`) is now gated behind a single `current_user_can( 'edit_theme_options' )` check, run once; previously none of them checked who was asking, and all ran on `admin_init`, which fires for any logged-in user on any wp-admin screen.
- Installer: article publish dates were computed in UTC but written to `post_date`, which WordPress treats as the site's local time; the site's local-time conversion and the true UTC value are now set correctly and separately.
- Search: marking search terms could corrupt the markup it had just inserted. Searching "Paul mark" would match the literal word "mark" inside the `<mark>` tag the first replacement added. Term matching is now done in a single pass over the original text.
- The Answers page's front-page teaser ignored password protection and would still show its questions and answers if the page were password-protected; it now checks `post_password_required()`.
- Category archives were built from a separate query (inside `[paulus_parts part="current"]`) that implicitly excluded any post without a recorded reading order, silently dropping ordinary posts from the section; it now includes them, matching the already-correct logic in the `pre_get_posts` filter that this query bypassed. The query's own hard 100-item cap and disabled pagination are also removed.
- A heading with a manually added HTML anchor (`id="…"`) got a side-rail link pointing to a different, computed id that was never applied to the page, since the id is preserved but the rail's link was not computed from it. The rail now reuses an existing id when a heading already has one.
- The block editor never reflected the site's active colour scheme: `schemes.css` is scoped entirely to `body.paulus-scheme-*`, and nothing ever added that class inside the editor's iframe. The active scheme's own declaration is now also passed to the editor through its settings' styles, which load inside the editor canvas.
- The search field's background was a fixed colour regardless of scheme; on the three darker schemes (oxblood, ink, graphite) this put near-white text on a near-white background (contrast ratios of 1.00–1.08, against a 4.5:1 requirement). It now uses the scheme's own surface colour, which is designed to contrast with its text colour in every scheme.
- A CSS custom property (`--wp--preset--color--accent-deep`) referenced itself in its own fallback value, which is an invalid, cyclic declaration; because that declaration also came later in the file at equal selector specificity, it silently overrode every scheme's own accent-deep colour, including the one explicitly set colour (ochre's). Fixed with `:where()` so each scheme's own value, where it declares one, always wins.
- Rapid or repeated clicks on the PDF export button could start more than one concurrent export, since `aria-busy` was set for accessibility and never checked. It is now the real guard: the button disables itself for the duration of an export and ignores further clicks until it finishes or fails.
- Four of the site's `-720.webp` responsive image variants (the portrait-oriented figures, resized to a fixed height) were declared as `720w` in their `srcset` although they were narrower than 720 pixels. The descriptor is now read from the image's own dimensions.
- Structured data for the book page had several fields hard-coded regardless of the corresponding Theme options field: page count, first-publication date, language and format all now come from their admin fields (`book_pages`, `book_first_pub`, `book_language`, `book_format`). Page count and date are omitted when the field has no parseable value; language is mapped to a language code (falling back to `ms`).
- Activating an SEO plugin (Rank Math and others) previously dropped the book's structured data entirely, since no mainstream SEO plugin has an equivalent Book schema type; a self-contained version of it is now still output on the book page even when a plugin is handling everything else.
- No `<link rel="canonical">` was ever output for category archives or search results; WordPress core's own canonical output only covers singular content. A canonical link is now added for both, when no SEO plugin is active.
- `build.py`: `{{kjv:}}` scripture references and `[[fn:]]` plain footnotes were numbered in two separate passes, so an article that interleaves both got footnote numbers out of reading order (confirmed on 23 of the 33 bundled articles). Both are now substituted together in one left-to-right pass. The bundled `content/articles/*.html` files have not been regenerated in this release, so the 23 affected articles still ship with their existing numbering until `build.py` is rerun with network access (or a populated `kjv-cache.json`) and the output compared against the current files.
- `build.py`: several paths were hard-coded to one specific checkout location and failed silently (exiting successfully with no output) when run from anywhere else. Paths are now resolved relative to the script's own location, and a missing source directory now raises a clear error instead.
- Search snippets, search-term marking, the meta-description save and the glossary index called `mb_stripos()`, `mb_strpos()`, `mb_strrpos()` and `mb_strtoupper()` directly; WordPress core polyfills only `mb_strlen()` and `mb_substr()`, so on hosting without the mbstring extension those were fatal errors. They now go through theme helpers that use mbstring when present and a UTF-8-aware fallback otherwise (checked against Arabic and accented text with mbstring absent).
- README: corrected the article count (33, not 34) and the caching guidance, which described asset URLs as carrying the version in the file name; they carry it as a `?ver=` query string instead, which most but not all caches key on.

## [2.22.2] - 2026-09-22

### Changed

- `inc/options.php` split into `inc/options-fields.php` (field definitions, sanitisation, registration) and `inc/options-render.php` (the tabbed screen markup and field rendering), for readability as the settings screen grows.
- Vendor and font license files (`html2pdf.bundle.min.js.LICENSE.txt`, `html2pdf-LICENSE.txt`, `lightbox2/LICENSE.txt`, `special-elite-license.txt`) moved out of `assets/js/vendor/` and `assets/fonts/` into a new top-level `licenses/` directory, so only runtime code and font files ship under `assets/`.

## [2.22.1] - 2026-09-20

### Changed

- The search is dressed in the first-century layer, and so follows the Ornament switch. The header magnifier sits on a bronze prutah like the counts; the panel is an inscribed limestone tablet closed by a meander band, with the field on parchment; the form carries QVAERE in Cinzel capitals; the result count rests on a meander rule; each result is numbered with a Roman numeral on a prutah, continuing across pages; and the page links are inscribed tablets, the current one a prutah. With the ornament off, the same elements appear as plain ringed numerals and hairlines.

## [2.22.0] - 2026-09-20

### Added

- Site search. A magnifier in a ringed roundel beside the header menu opens a search panel under the header, on every page and on phones; it is built on `<details>` and needs no script. The results page has its own template in the theme's style: a title panel, the search form, the number of results, and for each result its section and label in the typewriter face, its title in Dubidam and an excerpt around the first match with the terms marked, twenty to a page with numbered page links. Articles and pages are searched in full, footnotes included; attachments are left out. A search with no results offers the section links. The 404 page uses the same form.

## [2.21.3] - 2026-09-20

### Changed

- The figure rules now apply to every image in the text. Image blocks added in the editor get the same treatment as the theme's figures: the frame is the image, with no empty space; tall images are held to 80 per cent of the screen height with the caption shrinking to their width; and when linked to the media file they open in Lightbox2 with their caption, grouped with the page's other figures. Lightbox2 now loads on any page with a figure or a linked image.
- Audited every image on all 44 pages at 1440, 1024 and 390 pixels: the title-panel illustrations fill their panels (cropped to cover, never letterboxed), the book covers keep their true proportions, and all 45 figures fill their frames.

## [2.21.2] - 2026-09-20

### Fixed

- Figure frames showed empty bands. The image was sized to fill a box capped at 85 per cent of the screen height and letterboxed inside it on a surface colour, so tall images sat in a frame wider than themselves. The frame is now the image: wide images fill the column at their natural proportion with no height cap; images taller than they are wide are held to 80 per cent of the screen height and the frame and caption shrink to the image's width. Checked on all 45 figures across 35 pages at desktop and phone widths: no empty space in any frame, no caption wider than its image.

## [2.21.1] - 2026-09-20

### Changed

- Figures open in the supplied Lightbox2 (2.12.0, MIT, bundled in `assets/vendor/lightbox2/` with its licence), in place of opening the image file in a new tab: a dark overlay, the image in a limestone frame with a thin stone rule, the caption and credit beneath in Garamond, "Figure 3 of 8" in the typewriter face, and arrows and keyboard navigation through all the figures on the page, wrapping at the ends. Lightbox2 and jQuery load only on pages containing a figure. Without JavaScript the link still opens the full-size image.

## [2.21.0] - 2026-09-20

### Added

- Thirty-one further figures, so that every article carries at least one, each chosen for its page, licence-checked through the Commons API and credited: Cleopatra's Gate at Tarsus; Rembrandt's *Stoning of Saint Stephen*; the Street called Straight; Bab Kisan; Hogarth's *Paul before Felix*; Rembrandt's *Saint Paul in Prison* and *Self-Portrait as the Apostle Paul*; Raphael's *Conversion of the Proconsul* and *Sacrifice at Lystra*; a bust of Nero; the Temple of Apollo at Corinth; the Minaret of ʿĪsā; the Second Temple model; the Library of Celsus; Papyrus 46; Damaskinos's Nicaea icon; Poussin's *Ecstasy of Saint Paul*; the Munich Talmud; Nag Hammadi Codex II; Codex Alexandrinus; the Great Isaiah Scroll; the Dome of the Rock; Pella; the Hezir tomb; a Marinid manuscript of al-Bukhārī; the Umayyad prayer hall; the Great Mosque of Córdoba; the Birmingham Qurʾān; Valentin de Boulogne's *Saint Paul Writing His Epistles*; St Paul's Church, Malacca; and a 1695 map of Paul's journeys on the timeline. Only sources of at least 900 pixels on the short side were accepted; two candidates below that (Codex Sinaiticus, Codex Vaticanus) were replaced. Al-Bīrūnī's illustrated Edinburgh manuscript was excluded because it depicts the Prophet ﷺ.

### Changed

- Figures are larger: all 39 images are now bundled at 1,400 pixels with 720-pixel versions served through `srcset`; figures fill the text column, tall images cap at 600 pixels wide and 85 per cent of the screen height, and every figure opens its full-size image on click.

## [2.20.0] - 2026-09-20

### Added

- Photographs of Paul in the churches, from Wikimedia Commons, each licence checked through the Commons API before download: Caravaggio's *Conversion of Saint Paul* (public domain); the *Traditio Legis* of Santa Costanza (José Luiz, CC BY-SA 4.0); Christ between Peter and Paul in the Catacombs of Saints Marcellinus and Peter (public domain); the Byzantine medallion of Paul at the Metropolitan Museum (CC0); Tadolini's statue before Saint Peter's (AngMoKio, CC BY-SA 2.5); the beheading relief at Tre Fontane (Yong Woo Park, CC BY 4.0); the tomb at Saint Paul Outside the Walls (StPaul.jpg, CC BY 4.0); and the Lateran ciborium (Jastrow, CC BY 2.5). Bundled as WebP at 960 pixels, lazy-loaded.
- Figures in the text, each with a caption tied to the argument and a credit line: Caravaggio in The Damascus road; the catacomb fresco in The Roman; the *Traditio Legis* in The church that followed Paul; Tre Fontane, the tomb and the Lateran in The failed prophet.
- "Paul in the churches," a reference page on the church's portrait of Paul from the catacombs to the Vatican, showing the originals of the sword and the book that the site's illustrations turn against him.
- `inc/figures.php` (registry and `[paulus_figure]`), a `{{fig:…}}` build syntax, figure styles for screen and print, a Photographs section on the sources page, and a limestone variant of the grinning figure for the new page's featured image.

## [2.19.2] - 2026-09-20

### Added

- A "Footer badges" field under Theme options, Front page, taking links and images only (anything else is stripped), rendered under the footer credit by `[paulus_footer_badges]`. It carries the AI Visibility 10/10 Platinum badge for apostleofdoom.org by default, linked to its directory page, lazy-loaded.

## [2.19.1] - 2026-09-20

### Changed

- The English title of the book is "Apostle of Doom: How Paul of Tarsus Undid Jesus" (title and subtitle fields under Theme options, Book), in place of the descriptive rendering used until now. It appears on the book page's gloss line, in the book panel under the Malay title, and as the book's alternate name in the structured data. Sites still holding the earlier wording are updated once.

## [2.19.0] - 2026-09-20

### Added

- `assets/css/print.css`, loaded for print on every page: chrome removed (header, footer, rail, share, series lists, reading-order band, related, book panel, author note); black Garamond on white at 11pt, A4 with 18/16/20mm margins; a ruled head of breadcrumb, title, standfirst and byline; Greek and King James text kept together; quotations, headings and footnote entries kept from breaking across pages; external link addresses printed after their text; references in one column under a rule; the drop cap flattened.
- Print and Save as PDF buttons in the share row of every article, with marks drawn to the icon pack's convention. Print opens the browser dialog. Save as PDF loads the supplied html2pdf.js (0.14.0, MIT, in `assets/js/vendor/` with its licence files) on first use only, builds an off-screen sheet from the title panel and text, and saves `<slug>.pdf` on A4 at double resolution, with page breaks kept out of quotations, headings, rows and list items; if the library fails to load it falls back to the print dialog. The sheet's rules live in theme.css because html2canvas reads screen styles, and they avoid `color-mix()`, which html2canvas cannot parse. Verified on the Damascus road article: the browser print produces a text PDF; html2pdf produces the file in under two seconds.

## [2.18.0] - 2026-09-20

### Changed

- The book panel at the foot of the front page and of every article was a 64-pixel thumbnail beside one sentence and a text link. Since the site exists in part to sell the book, it is rebuilt as a bookseller's panel: the cover at up to 220px, set slightly askew and righting itself on hover, with a deep shadow; the kicker THE BOOK BEHIND THE CASE in Cinzel capitals; the Malay title in Dubidam with the English title beneath in italic Garamond; a sentence that says what the book is (the full argument in print, with its apparatus and sources); the format, pages, publisher and date, and ISBN in the typewriter face; an oxblood Order button carrying the price, opening the publisher's page; and the About the book link. On phones the panel stacks and centres.

## [2.17.1] - 2026-09-20

### Changed

- The share marks are now the supplied Minimalist Social Icons pack (Facebook, X, WhatsApp, Telegram, single-path 24×24 glyphs), kept in `assets/icons/` with the pack's README and inlined by `paulus_icon()` with the fill set to the current colour, in place of the marks I had drawn. The pack has no email glyph, so the theme keeps an email mark drawn to the same convention. Telegram is added to the row.

## [2.17.0] - 2026-09-20

Four reading aids, taken from a review of a long-form site and set inside the theme as it stands.

### Added

- The side rail lists the article's own sections ("In this article") above the parts of the chapter and the apparatus, and it now follows the reader: the rail's inner block is sticky, and the section on screen is marked with a rule in the accent colour. The marking is done by `assets/js/reader.js`, about 1 KB, deferred, loaded on articles only; the theme's first front-end script. Every h2 in an article receives an id through a content filter, so the links work with the script disabled.
- Reading time beside the byline in the title panel: "About 13 minutes," at 220 words a minute, in the typewriter face.
- Share links under the byline: Facebook, X, WhatsApp and email, as plain links with small line-drawn marks in ringed roundels, no scripts and no tracking.
- The reading-order block (study questions, previous, next) is now a full-width limestone band across the page under a meander, set off from the text, in place of a ruled block inside the column.

## [2.16.1] - 2026-09-20

### Added

- Every New Testament passage quoted on the site, 112 of them across the chapters, now carries the original Greek above the King James text: the SBL Greek New Testament (Holmes, 2010), taken verbatim from the published text with the apparatus sigla removed, verse by verse, in the same block as the English and cited with it in one footnote ("Acts 9:3–9 (SBLGNT; KJV)"). Old Testament passages keep the King James Version alone. The Greek is set in EB Garamond, whose Greek range the subset fonts carry, above a hairline.

## [2.16.0] - 2026-09-20

### Added

- "The flesh: licence, lust and the war within," the third part of The character of Paul. It states its limit first: no source records a sexual act of Paul's, so the deviance is documented in the mind and the teaching. Then: the war within (Romans 7; 1 Corinthians 9:27, "I keep under my body," with the Greek for bruising; Galatians 5:17); the vocabulary of lust (Romans 1:26–27; 1 Corinthians 6:9–11 with <em>malakoi</em> and <em>arsenokoitai</em>, the latter Paul's coinage; Galatians 5:19) against the single sentence of ʿĪsā ibn Maryam on the subject; the doctrine of licence (1 Corinthians 6:12, 10:23; Romans 14:14; Titus 1:15) and ʿAbd al-Jabbār's <em>ibāḥah</em>; its fruit at Corinth (incest, 1 Corinthians 5:1–2; prostitutes, 6:15–16; drunkenness at the supper, 11:21); the Ebionite tradition in Epiphanius that Paul apostatized over the high priest's daughter; Spong's reading of a repressed homosexual who never acted, verified against his text, with the book's citations of Ehrman and Engberg-Pedersen and the circumcision of Timothy; and the Islamic measure, <em>fiṭrah</em>, Sūrah al-Rūm 30:21 and al-Nūr 24:32 in Arabic and Saheeh International, al-Ḥadīd 57:27 on monasticism, and the hadith on turning from the Prophet's practice (Ṣaḥīḥ al-Bukhārī 5063).
- A limestone variant of the horned figure in the cap, for the glossary, so the new part takes the face crop. A study question added; Nock on the sources page.

## [2.15.0] - 2026-09-20

The man and The witnesses each hold six pieces, matching the six counts.

### Added

- The man: "The Roman: name, tongue and citizenship" (Saul becomes Paulus in the house of Sergius Paulus, Acts 13:7–9; Greek to the officer and Hebrew to the crowd, Acts 21:37–40; citizenship produced at Philippi and in Islamicjerusalem, Acts 16:37–39, 22:25–29; the appeal to Caesar, Acts 25:11–12; Eisenman on the Herodian alignment) and "The purse: the collection for Islamicjerusalem" (the tentmaker, Acts 18:3; the right to wages claimed and renounced, 1 Corinthians 9; the fund as the price of fellowship, Galatians 2:10, Romans 15:25–27; the suspicion at Corinth, 2 Corinthians 8:20–21, 12:16–18; Felix waiting for money, Acts 24:26, with Bentham; the messengers who ask no reward, Sūrah al-Shuʿarāʾ).
- The witnesses: "James, the brother of ʿĪsā ibn Maryam" (the pillar named first, Galatians 2:9; the judgment at the council, Acts 15:19–21; faith without works, James 2:17–24 against Romans 3:28, with Luther's "epistle of straw" and its later withdrawal; the stoning in 62, Josephus, Antiquities 20.9.1; the witness effaced, Eisenman) and "The Qurʾān as witness" (4:157 on the crucifixion; 5:72–73, 5:116–117 and 19:30 on the divinity; 9:31 and 57:27 on lords and monasticism; 3:78, 5:14 and 2:79 on altered scripture; 61:14 on the disciples; 15:9 and 5:75), given in Arabic with the Saheeh International rendering, fetched from the text before quotation.
- Each article links to the pages that already carry related material and repeats none of it. Two new image variants, limestone duotones of the portrait and the decayed saint. The witnesses' description names the new pieces.

## [2.14.1] - 2026-09-20

### Fixed

- The character chapter as shipped in 2.14.0 repeated material already on other pages: the lie for the gospel, the guile, "all things to all men," the Temple vow, the anathemas, the ledger of sufferings and the rule of silence, all of which the counts already quote in full. It also carried unreferenced generalizations (slaveholders' pulpits, "every Christian empire," "nineteen centuries") and a sentence that misstated Islamic doctrine on the prophets. Both parts are rebuilt. What the counts already carry is now cited in one paragraph with links to the pages that carry it; the chapter keeps only what is new to the site: Bentham on the Temple vow as perjury and on the Sanhedrin "stratagem," the wish of mutilation (Galatians 5:12), "dogs" and "the concision," the pillars dismissed, the whited wall (Acts 23:3–5), the Jews "contrary to all men" (1 Thessalonians 2:15–16), the Cretan slur of the school, Nietzsche's "genius for hatred," "I robbed other churches," the school's rule for women (1 Timothy 2:11–15) with Shaw, slaves and Onesimus, Romans 13 under Nero with Spong, and the verdicts of Jefferson, Bentham, Shaw and ʿAbd al-Jabbār. The closing paragraph now states the doctrine of <em>ʿiṣmah</em> correctly. Titles: "Perjury, curses and the whited wall" and "Slaves, Caesar and the witnesses of conscience." Every claim carries its reference; the unreferenced generalizations are gone.

## [2.14.0] - 2026-09-20

### Added

- "The character of Paul," a two-part chapter in The man, after The mind. The book scatters Paul's moral record across its chapters; the site gathers it, adds what further research supplied, and references every point in the manner of the other articles.
- Part 1, "Lies, curses and guile": the lie that serves the gospel (Romans 3:7), preaching in pretence (Philippians 1:18), guile admitted (2 Corinthians 12:16), the Temple vow sworn against his own letters (Acts 21, with Bentham's charge of "notorious perjury"), the anathemas on the disciples (Galatians 1:8–9; 1 Corinthians 16:22), the wish that the circumcisers mutilate themselves (Galatians 5:12), "dogs" and "the concision" (Philippians 3:2), the pillars dismissed (Galatians 2:6), the whited wall and the plea of ignorance (Acts 23:3–5, with Bentham's "stratagem"), the Jews "contrary to all men" (1 Thessalonians 2:15–16), the Cretan slur of his school (Titus 1:12–13), Nietzsche's "genius for hatred," and "I robbed other churches" (2 Corinthians 11:8).
- Part 2, "Women, slaves and Caesar": boasting and "imitate me" (2 Corinthians 11; 1 Corinthians 4:15–16 against Matthew 23:9), the rule of silence (1 Corinthians 14:34–35; 1 Timothy 2:11–15; Ephesians 5:22–24) with Shaw's "eternal enemy of Woman," slaves commanded to obey and Onesimus returned (Ephesians 6:5; Colossians 3:22; Philemon), the powers ordained of God under Nero (Romans 13:1–4, with Spong), the verdicts of Jefferson ("first corrupter of the doctrines of Jesus," letter to William Short, 1820), Bentham, Shaw ("a more monstrous imposition") and ʿAbd al-Jabbār, and the test of fruits, opened and closed on Sūrah al-Ṣaff 61:2–3.
- Thirty scripture passages quoted in full from the King James Version; Jefferson, Bentham, Shaw and Nietzsche verified against the Founders Online transcript, the 1823 text and the Project Gutenberg editions before quotation. Five study questions; the two new sources on the sources page.

## [2.13.0] - 2026-09-20

The site addresses a global reader; the regional evidence has its own article.

### Added

- "The religion of Paul in Malaysia and Southeast Asia," a fourth piece in The witnesses, after the epistle: the colonial mission in the region, Christian Zionism's arrival (Buchanan), Penang as laboratory (Dewan Negara Hansard, 19 April 2017), the missionary claims as heard in the region, the 2025 MCMC complaint against Impact Evangelism, the Malay-language literature of reply, and the book's place in it. It carries the "Further reading" list of Malay studies that stood on the sources page.

### Changed

- Answers opens "Christian missionaries everywhere"; the Islamic-tradition article says "in Christian usage" where it said "above all in the Malay world"; Count·VI, part 3 has a section "Christian Zionism" ending on the global point, with a pointer to the regional article in place of the Malaysian paragraph and the MCMC footnote.
- The Pendekar Bujang Lapok comparison in Count·III, part 2 stays. Its footnote now explains the film for readers outside the Malay world: the 1959 P. Ramlee comedy, the three bachelors, Tauke Sampan and his itemized bill, and why the joke lands; the text glosses Jalan Ampas as the studio where the film was made.
- The sources page's "Malaysia and Southeast Asia" section becomes "Regional sources," pointing to the article for the works it carries, and its "Further reading" list moves there.
- The witnesses' section description names the regional article. Existing sites gain the article and the edits at the next admin page load.

## [2.12.2] - 2026-09-20

### Changed

- Final sweep of every piece of the site's own text (articles, pages, theme strings, the 404 template, README) against the house writing style: banned vocabulary, dead phrases, contrastive negation, em dashes and contractions. Thirteen phrases corrected ("in order to," "boast," "honestly," "the fact that," nine instances of "no longer"). What remains of those forms is inside quotations, which stand as written.

## [2.12.1] - 2026-09-20

### Fixed

- A stray fragment of markup (`" width="962" height="1024" fetchpriority="high">`) printed as text under the hero portrait since 2.11.0, from a mis-edited image tag. Removed.

### Changed

- The space between the meander band and the hero is reduced from about 60px to about 28px above the kicker and 24px above the portrait on desktop; the hero's top padding and the text block's inner padding are both tightened. On phones the portrait now sits 16px under the band.

## [2.12.0] - 2026-09-19

### Changed

- Editorial pass over all 27 chapters, the Count I article, the first witnesses and the Answers page against the house style, the apologist's voice and the Faruqian register.
- Faruqian register: one to two analytical Latinisms per chapter, each at the pivot it names and never two in a paragraph: <em>prima facie</em> for evidence that shifts the burden (the persecution record, the five hundred witnesses, the private letters); <em>de jure</em> / <em>de facto</em> for the Temple vow against the letters; <em>ex hypothesi</em> for the Damascus inference and the epileptic reading; <em>ipso facto</em> for the self-conferred title; <em>a fortiori</em> for the ledger of sufferings and for Ibn Ḥazm on <em>isnād</em>; <em>petitio principii</em> for the Ephesus defence; <em>sine qua non</em> for consistency of revelation, for miracles and for deeds; <em>a priori</em> for the canon; <em>ex post</em> for typology and for the martyrdom legends; <em>modus vivendi</em> and <em>raison d'être</em> for the accommodation with paganism; <em>modus operandi</em> for the shifting identity and the personal revelations; <em>qua</em> for Paul as theologian and for the conversion as event and as claim; <em>per se</em>, <em>ab initio</em>, <em>in toto</em>, <em>vis-à-vis</em>, <em>mutatis mutandis</em>, <em>pari passu</em>, <em>non sequitur</em>, <em>ipsissima verba</em>, <em>par excellence</em>, and <em>definiens</em> / <em>definiendum</em> for <em>apostolos</em> against <em>rasūl</em>.
- Thirty sentences of the form "no X, but Y" in the site's own prose, a variant of contrastive negation the earlier sweep did not catch, are rewritten as plain assertions. Quotations that carry the form (the King James text, Tacitus, Wells) stand as written.
- Unedited chapters refresh on existing sites.

## [2.11.1] - 2026-09-19

### Changed

- The front-page lede reads "This website sets out the evidence" in place of "The articles here set out the evidence." Sites still holding the earlier wording are updated once.

## [2.11.0] - 2026-09-19

Fixes for the findings in the PageSpeed Insights report of 19 September 2026 (mobile: performance 69, accessibility 91).

### Changed

- Fonts subset to the character ranges the site uses (Latin, Latin Extended, combining marks, transliteration letters, punctuation, Greek where the face has it). EB Garamond regular 147 → 103 KB, semibold 165 → 113 KB; Sabon Next LT regular 100 → 60 KB, bold 102 → 62 KB; Dubidam 40 → 25 KB each. The Arabic fonts are unchanged. Coverage of ʿ ʾ ḥ ṣ ṭ ā ī ū and Greek verified after subsetting.
- Sabon Next LT regular, Dubidam bold and Cinzel are preloaded, so the fonts painted above the fold no longer wait behind the stylesheets; this shortens the critical chain the report measured at 5.6 s and reduces the layout shift from late fonts.
- The hero portrait is recompressed (247 → 168 KB) and served with `srcset` at 480, 720 and 962 pixels, so a phone downloads about 52 KB, down from 247.
- Contrast: small accent text (labels, breadcrumbs, links, footer headings, rail labels) uses a deeper oxblood, #5c1f10, at 4.5:1 on the Ochre ground where the accent gave 3.4:1; muted text deepens from #4a3d2c (3.8:1) to #3a2f22 (4.7:1); the footer credit and text use ink. Headings keep the lighter oxblood, which meets the 3:1 threshold for large text.
- Touch targets: the footer heading links gain the 44-pixel tap area and footer and series links stand further apart on touch screens.

### Server-side, outside the theme

- Cache lifetimes: the report shows no `Cache-Control` on any asset. Set a one-year lifetime for `/wp-content/themes/paulus/assets/`; file names carry the version.
- Compression: the report shows none applied. Enable gzip or Brotli on the server.
- Google Tag Manager (167 KB) and the sconto.cz analytics requests come from plugins, not the theme.

## [2.10.3] - 2026-09-19

### Changed

- Theme header in style.css: Author is MENJ, Author URI https://menj.blog, Theme URI https://github.com/menj. The author name shown under articles and in structured data is unchanged and comes from Theme options.

## [2.10.2] - 2026-09-19

### Changed

- README.md rewritten where it had fallen behind: site architecture with the series and parts, the self-updating installer, the full shortcode table, the current breakpoints (rail at 1240px, arch and colonnade at 861px), the seven illustrations and their variants, the ornament layer, and the Theme options fields added since 2.0. readme.txt description and installation steps updated; it still described eight articles and a manual install.

## [2.10.1] - 2026-09-19

### Fixed

- Title panels varied in height with the shape of their illustration, from 468px under a wide crop to 790px under a square one. The image now fills a column whose height the text sets, at a minimum of 560px, so every article and page panel stands at the same height; the title size and inner spacing are tightened to match. On stacked layouts the image keeps a 16:9 frame.
- On phones the opening paragraph, with its drop cap, is set ragged right and the drop cap is smaller, which removes the wide word gaps that justification produced beside the diamond.

Checked at 1440, 1240, 1024, 861, 768 and 390 pixels on seventeen page types: no overflow, the rail appears only from 1240px, the arch and colonnade only from 861px.

## [2.10.0] - 2026-09-19

Structured data checked against Google's list of supported types and extended.

### Added

- Organization for the publisher (name, URL, logo, address, telephone, email) and WebSite, on every page, joined by id.
- Person for the author, with the biography and a website (new field under Theme options, Book), referenced by every Article and by the Book.
- BreadcrumbList on section pages and on every page below the front page; it was on articles only.
- Image metadata on the Article image: caption, creator, credit and copyright notice, per Google's image-license guidance.
- Article gains publisher, mainEntityOfPage, language, word count, section, and its position in a series.
- Book gains page count, publication date, availability and seller.

### Not applicable

- Recipe, Event, Job posting, Local business, Product, Software app, Video, Course, Dataset, Discussion forum, Q&A page, Speakable, Vacation rental, Math solver, Employer rating, Paywalled content, Movie, Carousel and Profile page: none describes this site's content, so none is emitted. FAQ markup no longer earns a rich result outside government and health sites, so the answers page carries none.

## [2.9.3] - 2026-09-19

### Changed

- On screens up to 700px the hero stacks with the portrait first, above the kicker and headline, as it did below the buttons before.

## [2.9.2] - 2026-09-19

### Changed

- ʿĪsā ibn Maryam is named in full throughout: every article and page, two article titles, the front-page subheading, section descriptions, summaries and the glossary. Only one meta description keeps the short form, where the full name would exceed 130 characters. The forms ʿĪsā al-Masīḥ and, in the hadith, "ʿĪsā the son of Maryam" stand as they were.
- Sites still holding the earlier default subheading and tagline are updated once; unedited articles refresh.

## [2.9.1] - 2026-09-19

### Changed

- The front-page kicker, THE CASE AGAINST PAUL OF TARSUS, is set in spaced Cinzel capitals, matching the site title and section headings.

## [2.9.0] - 2026-09-19

Enhancements taken from the design review, within the theme as it stands: no change to palette, type, layout or section order.

### Added

- Colonnade: hairline rules part the columns of the front-page listings, the footer columns and the previous/next links, as rules part a roll into columns. Part of the ornament layer, so the Ornament switch governs it.
- One arch per page: on wide screens the title-panel illustration sits under a Roman arch with a thin stone surround. The front-page portrait keeps its cutout.
- A side rail beside the article text on screens 1240px and wider: "In this chapter" with the parts in Roman numerals, then "Apparatus" with jump links to the references, the reading order and the section. Narrower screens keep the parts in the title panel.
- A kicker above the front-page headline, "The case against Paul of Tarsus," editable under Theme options, Front page.
- A letter index on the glossary, with an anchor on the first term of each letter.
- Tabular figures wherever numbers stand as figures: breadcrumbs, labels, book details, timeline dates, tables, footnotes.
- The sources page sets in two columns on wide screens.

### Not taken from the review

- The proposed sand and Tyrian-purple palette and the Merriweather and Playfair type stack; the review itself rejects them, and the site's fonts and colors are your choices.
- Matting the front-page portrait as a plate; the cutout on the ground was your decision.
- The mosaic index and arched buttons, which the review cuts.

## [2.8.3] - 2026-09-19

### Changed

- The boxed series panel of 2.8.2 is gone. The parts of a series now sit in the title panel, on a line under the byline in the same typewriter face as the breadcrumb, each with a small numbered ring; and below the text they appear as a "This series" list in the same form as "More from", beside the previous/next links.

## [2.8.2] - 2026-09-19

### Added

- Series navigation (`[paulus_series_nav]`) on every part of a multi-part chapter, above the text and again below it: the series title with its number of parts, then the parts in order, each linked, with the current one marked. The previous/next links read "Previous part" and "Next part" while inside a series.

## [2.8.1] - 2026-09-19

### Changed

- Featured images reassigned so that each matches the topic of its page. The seven illustrations carry seven readings: the portrait is the man himself; the decayed saint with its cracked halo is false sanctity; the horned figure is deception; the dunce is folly; the "bastard" cap is illegitimacy; the horned figure in the cap is disguise; the grinning horned figure is the deceiver triumphant. Each page takes the reading that fits it, and a variant (face, hands, ink, oxblood, mirror) keeps every image distinct. The Islamic tradition runs in oxblood throughout.

| Page | Image | Reading |
| --- | --- | --- |
| who-was-paul-of-tarsus | paul-portrait | the man himself, as on the cover |
| saul-the-persecutor | paul-horned-ink | hatred without cause, in dark ink |
| the-damascus-road | paul-decayed | the cracked halo of a false vision |
| a-self-appointed-apostle | paul-bastard | a title he gave himself |
| a-psychological-portrait-of-paul | paul-portrait-ink | the brooding face of guilt |
| ego-epilepsy-and-narcissism | paul-horned-grin-face | self-mythologizing, grinning |
| at-the-crossroads-of-the-message | paul-portrait-mirror | two portraits, one reversed |
| paul-against-the-disciples | paul-decayed-face | feigned piety in the Temple |
| by-their-fruits | paul-horned-face | the false prophet unmasked |
| the-foundations-of-pauline-doctrine | paul-horned-bastard | a disguise for the pagans |
| the-letters-of-a-man | paul-portrait-hands | the hands that wrote the letters |
| seven-doctrines | paul-horned-hands | doctrine in the wrong hands |
| revelation-or-borrowing | paul-decayed-oxblood | an angel of light, in oxblood |
| borrowings-from-the-rabbis | paul-decayed-hands | an old scroll copied |
| paul-and-the-new-testament | paul-bastard-ink | an illegitimate ownership |
| the-gospels-and-the-new-covenant | paul-horned-bastard-hands | the gospels in his grip |
| twisting-the-scriptures | paul-horned-grin-hands | scripture twisted, and pleased with it |
| paul-the-father-of-a-new-religion | paul-horned-mirror | the church built in his image |
| the-failed-prophet | paul-dunce | the prophecy that failed |
| the-religion-of-paul-today | paul-horned-grin | the deceiver triumphant today |
| the-first-witnesses | paul-bastard-face | rejected by those who knew ʿĪsā |
| paul-in-the-islamic-tradition | paul-portrait-oxblood | the Islamic record, in oxblood |
| the-early-islamic-record | paul-horned-oxblood | the corrupter named, in oxblood |
| from-ibn-hazm-to-al-faruqi | paul-bastard-oxblood | the modern verdict, in oxblood |
| an-epistle-to-the-churches-of-paul | paul-dunce-hands | a letter in his own form |
| answers | paul-dunce-face | the claims answered |
| the-verdict | paul-horned-bastard-ink | the condemnation |
| reference | paul-portrait-face | the study material |
| chronology | paul-decayed-mirror | time-worn |
| glossary | paul-horned-bastard-face | the vocabulary of the case |
| study-questions | paul-horned-grin-ink | questions to put to him |
| sources | paul-bastard-hands | the scroll of sources |
| site-map | paul-decayed-ink | the whole case at a glance |

## [2.8.0] - 2026-09-19

### Added

- All seven of the illustrations supplied for the site are now bundled: the cover portrait, the decayed saint, the horned figure, the dunce, the "bastard" cap, the horned figure in the cap, and the grinning horned figure. Three were unused before.
- Thirty-two variants made from them in the same style: close-ups of the face, close-ups of the hands and scroll, dark ink duotones, oxblood duotones, and mirrored versions of the three images without lettering. Each carries its own alt text.
- Every article and page now has a featured image, 33 in all, chosen to suit the piece: the persecutor in dark ink, the Damascus road on the decayed saint, the psychological portrait on the horned figures, the self-appointed apostle in the cap, the failed prophet in the dunce cap, the Islamic tradition in oxblood. Featured images an editor has set by hand are left alone.

## [2.7.2] - 2026-09-19

### Changed

- Editorial pass over the 27 chapters against the house writing style and the apologist's voice: body paragraphs hold at most three sentences (quotations, footnotes and tables are left whole); Paul's "apostleship" carries scare quotes as a contested claim; Christian proselytism is <em>dakyah</em>; the city is Islamicjerusalem in the site's own prose, with the Jerusalem Council and quoted texts unchanged. The build script now enforces the paragraph limit.
- Chapters refresh on existing sites unless edited by hand.

## [2.7.1] - 2026-09-19

### Fixed

- The sources page listed about 60 works, missed more than 70 cited in the chapters (among them the hadith collections, al-Qummī, Sayf ibn ʿUmar, al-Thaʿlabī, al-Shahrastānī, Pines, Toland, Wells, Aslan, the psychobiographical and neurological studies, and the Roman writers), and carried two works cited nowhere in the book (F. F. Bruce's <em>Paul: Apostle of the Heart Set Free</em> and Craig Keener's Acts commentary). It is rebuilt from the chapter footnotes and the book's bibliography, in eight sections, with the book's further-reading list of Malay studies.
- A name-expansion slip in 2.6.1 had produced "Isma'il R. Isma'il R. al Faruqi" on the sources page and in the epistle. Corrected.

## [2.7.0] - 2026-09-19

The site now carries the whole book.

### Changed

- Every article is rebuilt as a full English chapter with all the quotations the book gives: 88 scripture passages quoted in full from the King James Version, the Talmudic and midrashic texts in Hebrew and Aramaic with transliteration, the Arabic of the hadith and of al-Qummī, ʿAbd al-Jabbār, Ibn ʿAsākir, Ibn Taymiyyah and al-Shahrastānī, and the English of Martin, Jung, Watt, Aslan, al-Attas, Isma'il R. al Faruqi, Akhtar, Spong, 1 Clement, Tacitus, Pliny and Celsus. The articles grow from about 8,000 words to about 40,000.
- Long chapters are split into parts: The vision (3), The mind (2), Count II (2), Count III (3), Count IV (2), Count V (3), Count VI (3), The Islamic tradition (3). Existing slugs stay on the first part of each series, so no link breaks. The verdict is the epilogue in full.
- Overview pages show one card per series with "In N parts"; section pages list every part with "Part n of N"; the reading order runs part by part; study questions link from every part to the series' questions.
- Two comparison tables from the book (the three Damascus accounts; ʿĪsā and Paul side by side), with horizontal scrolling on phones.
- Scripture quotations are styled as left-ruled blocks with verse numbers; Hebrew and Arabic blocks run right to left.
- Where the book quotes an English source in Malay, the footnote notes that the quotation is rendered from the Malay edition.
- Existing sites get the new chapters on the next admin page load. Articles edited by hand are kept.

### Added

- `content/src/` chapter sources and `build.py`, which fetches scripture verbatim and numbers footnotes.

## [2.6.2] - 2026-09-19

### Changed

- "THE BOOK" in the header, and every other button (Read the charges, Order from Langgam Fikir, Install site content), is set in spaced capitals, slightly smaller to compensate.

## [2.6.1] - 2026-09-19

### Changed

- Isma'il R. al Faruqi is named in full wherever he appears: article text, a section heading, footnotes, the sources page, the answers and a meta description. Unedited articles are refreshed on existing sites.

## [2.6.0] - 2026-09-19

Applies the on-page practices in Google's Search Engine Optimization Starter Guide.

### Added

- Meta descriptions for every article and page, each under 130 characters and ending with a call to action, stored as `_paulus_meta` and editable from a "Search description" box in the editor. The front page's description is a Theme options field.
- Open Graph and Twitter card tags: title, description, URL, type and image.
- Structured data: BreadcrumbList and Article on articles; Book, with ISBN, publisher and offer, on the book page.
- A 404 template with links to every section, the answers, the verdict, the book and the site map, plus a search box.
- An HTML site map page at `/site-map/`, listing the sections with their articles and every page, linked from the footer.
- Descriptive alt text for each bundled illustration, applied to the hero image and to the media library copies.
- The installer sets word-based permalinks (`/%category%/%postname%/`) when a site still uses plain ones.

### Changed

- The book page's title is its `<h1>`; it had none. Article titles in section listings are `<h3>` under the section's `<h2>`, so heading levels no longer skip.
- The earlier Open Graph image function moved into the new `inc/seo.php`, and every head tag there yields to an active SEO plugin.

## [2.5.4] - 2026-09-19

### Changed

- Editorial pass over every English article and page against the house writing style. Sentences that negated one framing before asserting another were rewritten as plain statements, in the profile of Paul, the article on the new religion, The Verdict, Answers and the glossary.
- The theme now records the text of each article as installed. On later updates, an article whose text still matches what the theme shipped is refreshed from the new file; an article edited by hand is left alone. The hashes of every file shipped in 2.5.3 are included, so this works on sites installed earlier.

## [2.5.3] - 2026-09-19

### Fixed

- Structural changes shipped since 1.8.0 (the five-item menu, the third witness, the Roman numeral labels, the new section description) were not reaching sites where the one-time version upgrades had not run. The theme now carries a `content_version` in its manifest and, whenever an administrator loads any page, admin or front end, applies the structure if that version differs from the one recorded. Existing text is never overwritten.
- The witnesses section description is refreshed when it still holds the pre-2.2.0 wording.
- The Content tab shows the structure version on the site beside the one shipped with the theme.

## [2.5.2] - 2026-09-19

### Fixed

- An empty band of about 90 pixels sat between the header and the hero, from top padding on the hero and a block gap WordPress adds above the main content. Both are removed. The portrait now rises to just under the meander band, and the headline block centers on it.

## [2.5.1] - 2026-09-19

### Fixed

- The count roundels showed "COUNT" with no numeral. The numeral was read from the stored label by a byte-level string function, which failed on the middle dot and on sites whose labels still read "Count 3". Labels are now split in PHP into word and numeral, with Arabic digits converted to Roman, and the numeral is real text on the coin, where it had been a CSS attribute.

## [2.5.0] - 2026-09-19

### Added

- Ornament layer (`assets/css/ornament.css`) giving the site a first-century Roman Judaea feel, all drawn in code: parchment grain on the ground and limestone on the header and footer, Herodian meander bands in place of the plain rules, six-petal ossuary rosettes under section titles and around each article's first letter, the six counts numbered on bronze prutah roundels above wave-scroll borders, article titles on an inscribed stone tablet with interpunct breadcrumbs, an oil-lamp flame on the FAQ, and the footer credit in a tabula ansata.
- "First-century ornament" switch under Theme options, Colors, on by default. Colors, fonts and layout are unchanged either way.

### Changed

- The hero portrait is larger: its column is now the wider of the two, the transparent margins are trimmed from the cutout, and the figure aligns to the right edge.

## [2.4.1] - 2026-09-19

### Added

- A 512-pixel site icon cropped from Paul's portrait (`assets/images/site-icon.png`). The installer, and a one-time upgrade on existing sites, sets it as the WordPress site icon when none is set, so WordPress serves it as the favicon, Apple touch icon and app icon. It can be changed under Settings, General, Site Icon.
- Until a site icon exists, the theme links its own icon file as a fallback favicon.

## [2.4.0] - 2026-09-19

### Added

- Cinzel (SIL Open Font License), a typeface modeled on first-century Roman inscriptions, bundled as a variable WOFF2 with its license. It sets the site title in the header and footer, the front-page headline, the section titles (The charges, The man, The witnesses, the answers heading) and the count labels.
- The six counts are numbered in Roman numerals, Count·I to Count·VI, with the interpunct Roman stonecutters used between words. Existing sites are renumbered on the next admin page load.

### Unchanged

- Dubidam keeps the article titles, the hero subheading, FAQ questions and buttons; Sabon Next LT, EB Garamond, Special Elite and Arslan Wessam keep their roles; the Ochre colors stay.

## [2.3.0] - 2026-09-19

### Changed

- The font roles from before 2.0.0 are restored. Dubidam sets headings, the site title, section titles, article titles in lists, FAQ questions and buttons, in normal case. Special Elite sets the labels again: chapter numbers, breadcrumbs, bylines and data labels. The menu is back in Sabon Next LT.
- The Ochre scheme uses its original colors throughout: header, footer, cards and the article title panel sit on the ochre ground with dark ink rules, headings are oxblood, and the dark brown title panel is gone.
- The theme.json palette defaults and the theme screenshot match.

## [2.2.1] - 2026-09-19

### Changed

- Ochre, the book-cover scheme, is the default again, and the theme.json palette defaults match it. Vellum remains available as an option.
- The 2.0.0 upgrade no longer moves sites from Ochre to Vellum. Sites it already moved return to Ochre on the next admin page load.
- The drop-cap diamond is drawn in oxblood in the Ochre and Paper schemes, matching their accent.

## [2.2.0] - 2026-09-19

### Added

- "The first witnesses against Paul," a third article in The witnesses, drawn from chapter 9 of the book: the Ebionites, the Nazarenes, the Elkesaites, the Pseudo-Clementine writings, Symmachus, and the early Arabic source published by Shlomo Pines. It opens the section, so the witnesses run in historical order.
- `paulus_run_install()`, the installer's work separated from the button handler so upgrades can add content.

### Changed

- The witnesses now lists three articles, matching The man, with the labels The early church, The Islamic tradition and Testimony. The section description names all three.
- Existing sites with the content installed get the new article, labels and description on the next admin page load. A section description edited by hand is kept.

## [2.1.0] - 2026-09-19

### Changed

- The answers section on the front page is an FAQ accordion. It shows six questions (set with `count`), each opening to its short answer and a link to the article with the full evidence. It is built on the native `<details>` and `<summary>` elements, so it needs no script and works with the keyboard and screen readers.
- Questions and answers are read from the Answers page (`paulus_answers()`), so editing that page updates the accordion. Footnote markers are left out on the front page; the Answers page keeps them with their references.

## [2.0.0] - 2026-09-19

A redesign modeled on the conventions of a scholarly journal site.

### Added

- Vellum color scheme, now the default: warm cream ground, white header and footer, ink text, rust headings, gold rules and diamonds, and a dark brown title panel. Every scheme gains four colors for this: gold, rule, panel and on-panel.
- Title panel (`[paulus_page_hero]`) on articles, pages and section pages: a meta line with gold diamond separators, the title, the standfirst, a gold rule and the byline. Articles with an illustration show it on the left half; others run the panel full width.
- Drop cap in a gold diamond on the first paragraph of each article.
- "References" heading over the footnotes, set in two columns on wide screens.
- About the author, centered under each article, with a new Theme options field.
- "More from" list of the other articles in the same section (`[paulus_related]`).

### Changed

- Headings move to Sabon Next LT semibold; Dubidam becomes the interface face, uppercase and tracked, for the menu, meta lines, labels, buttons and section headings.
- Section headings on the front page are centered with a short gold rule beneath, and articles are listed as centered cards; the six charges sit on white cards topped with gold.
- White header and footer bars with hairline rules replace the heavy black rules.
- The book panel loses its frame; the cover casts a soft shadow.
- Quotations are centered and italic; section headings inside articles are rust.
- Sites still on the Ochre scheme move to Vellum once; any other choice is kept. Ochre remains available under Theme options, Colors.
- One chapter now opens "The Prophet ʿĪsā" so its drop cap falls on a letter, and the epistle's framing note is marked so it takes no drop cap. Both are updated on existing sites only if never edited.
- Theme screenshot recaptured.

## [1.9.0] - 2026-09-19

### Changed

- "The book" in the header menu is a call-to-action button in the accent color, and in the phone menu it sits below the other links as a button. The installer marks it with the `paulus-nav-cta` class; existing sites get the rebuilt menu on the next admin page load.
- Buttons have rounded corners, set once by the new `--t-radius` variable (6px).
- Running text is justified with automatic hyphenation: article and page prose, footnotes, the glossary, summaries, section descriptions, the hero introduction, the book synopsis and the footer credit. Headings, labels, menus, buttons and Arabic blocks keep their own alignment.

## [1.8.0] - 2026-09-19

### Added

- Footer menu in two columns: "The case" (The man, The charges, The witnesses, The Verdict) and "Reference" (Timeline, Glossary, Study guide, Sources). It is generated from the site structure by the new `[paulus_footer_nav]` shortcode, so it needs no menu editing.

### Changed

- The header menu has five items: The man, The charges, The witnesses, Answers, The book. The Verdict and the Reference dropdown move to the footer.
- With five items the full header menu fits down to 681 pixels, so tablets in portrait show it again. The menu button now takes over from 680 pixels down.
- Existing sites get the new header menu on the next admin page load.

## [1.7.2] - 2026-09-19

### Added

- An admin notice with an install button, shown until the articles and the book page exist.
- A front-page prompt with the same button, visible to administrators only, in place of the empty sections. Installing from the front page returns to the front page.

### Fixed

- A newly activated theme showed only the hero on the front page, with no sign that the content still had to be installed from Theme options.

## [1.7.1] - 2026-09-18

### Fixed

- The hero portrait showed as a square of its own ochre, a shade off the page background in the Ochre scheme and plainly boxed in the others. The hero now uses a transparent cutout (`assets/images/paul-portrait-cutout.webp`) with the background removed and the figure, sword, scroll and cross intact, so it sits on the page in every color scheme.

### Added

- `paulus_hero_image_url()`, which prefers a bundled `-cutout.webp` version of the chosen hero image.

## [1.7.0] - 2026-09-18

### Added

- Page template (`templates/page.html`) for Answers, The Verdict and the reference pages, using the same title, image and prose styles as articles. These pages previously fell back to Twenty Twenty-Five's smaller body text.
- Documented breakpoints: 1024, 860, 700 and 560 pixels.

### Changed

- From 600 to 860 pixels, the menu button replaces the header menu, which had wrapped onto two ragged lines.
- The menu overlay takes the active color scheme, left-aligned in the display font, with the Reference pages indented beneath it. It was white with right-aligned links.
- The hero and book panel stay in two columns down to 701 pixels, so tablets in portrait no longer show a stacked hero with a half-width image.
- Book details fit two or three to a row on tablets and phones.
- Small inline links get a 44-pixel tap area on touch screens.

## [1.6.1] - 2026-09-18

### Changed

- The theme screenshot (`screenshot.png`, 1200 × 900) now shows the front page as the theme renders it, where it previously showed the book cover.

## [1.6.0] - 2026-09-18

### Changed

- Illustrations are cut back to four and placed deliberately: the portrait for the hero and the book, the decayed saint for the Damascus road and the verdict, the horned figure for the psychological portrait, and the dunce for the satirical epistle. The other seven articles have no illustration.
- The front page and section pages list articles as text cards, matching the numbered list of charges.
- The hero image choice in Theme options offers only the four remaining images. A site set to a removed image falls back to the portrait.
- The installer, and a one-time upgrade on the next admin page load, bring article illustrations in line. Only images the theme itself installed are changed; a featured image chosen by hand is kept.

### Added

- `og:image` and `twitter:card` tags for link previews when no SEO plugin (Yoast, Rank Math, All in One SEO, SEOPress) is active.
- `style="text"` and `part="current"` options for `[paulus_parts]`.

### Removed

- The three "BASTARD" caricatures, from the theme and from every place they appeared.
- The portrait gallery and its two Theme options fields. The `[paulus_gallery]` shortcode now outputs nothing.

## [1.5.0] - 2026-09-18

### Added

- Format field (Paperback) in the book details, with the extent (xxvi + 195 pages) and price (RM 45.00) filled in from the book's catalog record.

### Changed

- The book page gives the synopsis, the structure and themes, and the table of contents in Malay, marked `lang="ms"`. The chapter names match the printed book. A short English note introduces them, and the author note stays in English.
- The description in the book panel is now the opening question of the Malay synopsis, set in italic EB Garamond. The Theme options field is renamed "Synopsis (Malay)".
- The title is written "Paulus: Perosak Risalah Al-Masih" throughout, matching the cover.
- Sites still holding the old defaults are updated once on the next admin page load: the synopsis, the title, the empty extent, format and price, and the book page text if it was never edited.

## [1.4.0] - 2026-09-18

### Added

- Answers page: short replies to eight common missionary claims, each linked to the article with the full evidence.
- `[paulus_link]` shortcode, which links to an article or page by slug so links survive permalink changes.
- `[paulus_answers_teaser]` shortcode, used on the front page.
- A numbered "counts" style for `[paulus_parts]`.

### Changed

- The site no longer follows the order of the book. It is arranged as a case file: The man (profile, the vision, the mind), The charges (six numbered counts), and The witnesses (Muslim scholarship and the former follower's letter).
- The epilogue is now a standalone page, The verdict.
- Two articles are retitled for their new place: "Two portraits of ʿĪsā" (Count 1) and "The law as a curse" (Count 3).
- The front page leads with the six counts, then the man, the answers and the witnesses. The hero button reads "Read the charges."
- The study guide is arranged by article, with anchors on article slugs, and the first question of each set now stands on its own.
- The installer rebuilds the primary menu when the structure changes, and takes sections and articles that are no longer used out of the reading order.

### Removed

- The Start here page from new installs. The front page now does its job.

## [1.3.1] - 2026-09-18

### Changed

- The front-page heading is now the site name, Apostle of Doom. The former heading, "Paul of Tarsus and the corruption of the message of ʿĪsā," becomes a subheading beneath it, with its own field in Theme options.
- Sites still showing the old default heading are updated once on the next admin page load. A heading edited by hand is left alone.

## [1.3.0] - 2026-09-18

### Added

- Bundled fonts in `assets/fonts/`, declared in the new `assets/css/fonts.css`: Dubidam for headings, Sabon Next LT for body text, EB Garamond for footnotes and quotations, Special Elite for labels, and Arslan Wessam for Arabic script.
- theme.json presets for the label, Garamond and Arabic families.

### Changed

- Google Fonts removed. The theme makes no requests to third-party font servers.

### Fixed

- The ʿayn in ʿĪsā and other transliterated names now renders from EB Garamond, which has the glyph; it had fallen back to an unrelated system font.

## [1.2.4] - 2026-09-18

### Fixed

- Paragraphs in chapters and pages sat indented from their headings. Prose now uses the theme's content width throughout.
- The publisher's contact block on the book page had large gaps, because WordPress wrapped the shortcode markup in extra paragraphs. Shortcode output is now compacted.
- Chapter illustrations lost the top of the head in the 16:9 crop. The single-chapter image is now 3:2 and anchored near the top.

## [1.2.3] - 2026-09-18

### Changed

- The order link now defaults to the book's page at Langgam Fikir, and the button reads "Order from Langgam Fikir".
- Sites that saved Theme options with an empty order link get the new link once, on the next admin page load. A link set by hand is left alone.

## [1.2.2] - 2026-09-18

### Changed

- Editorial pass on every article, page, excerpt and part description against the house anti-AI writing style. Long paragraphs are split to three sentences at most, and meta commentary ("the subject of this article", "the articles that follow") is cut.
- Vague attributions now name their sources: Hyam Maccoby and Gerd Lüdemann in chapter 1, Arzy and Schurr in chapter 8. Unsupported claims about "neurologists" and "several modern readers" are removed.
- Coordinated triads and an anaphoric run on Start here are rewritten.
- "Saviour" corrected to the US "savior" outside al Faruqi's own term "saviourism."

## [1.2.1] - 2026-09-18

### Added

- The installer sets the site title to Apostle of Doom on its first run, and sets the tagline if it is still empty or the WordPress default. Later runs leave both alone.

### Changed

- Start here and the theme description name the site as Apostle of Doom.

## [1.2.0] - 2026-09-18

### Added

- Site architecture modeled on the book: four parts (The man, The break, The sources, The verdict) as ordered categories, each holding its chapters in reading order.
- Four new chapters from the book: At the crossroads of the message (chapter 1), How Paul came to own the New Testament (chapter 6), the epilogue, and the afterword epistle.
- Start here page with the full table of contents.
- Reference section: timeline, glossary, study questions for every chapter, and sources from the book's bibliography.
- Primary navigation menu created by the installer, with Reference as a submenu.
- Breadcrumbs on chapters, previous and next links in reading order, and a link to each chapter's study questions.
- Part archive template listing chapters in reading order.
- Page excerpts, used as summaries on the Reference index.

### Changed

- The front page groups chapters by part.
- The hero button now leads to Start here.
- The installer updates structure on every run: part assignment, reading order and page hierarchy. The 1.0 chronology page moves under Reference.
- All site text, admin text and documentation use US English spelling and punctuation.

## [1.1.0] - 2026-09-18

### Added

- `[paulus_book_teaser]` shortcode: a compact cover, title and link pointing to the book page.

### Changed

- The book's details (description, bibliographic data, order link and publisher contact) now appear only on the book page. The front page and single articles show the teaser in their place.
- The hero's "About the book" link is hidden when the book page does not exist, where it previously fell back to an anchor on the front page.

## [1.0.1] - 2026-09-18

### Added

- Admin notice when Twenty Twenty-Five is missing or older than 1.5.

### Changed

- Minimum WordPress version raised from 6.5 to 6.7 to match the parent.
- Paulus stylesheets now load after the parent stylesheet.

### Fixed

- Parent templates and patterns lost their colors because the child palette dropped the accent-1 to accent-6 presets. The presets are restored and follow the active Paulus scheme.
- The parent's Manrope and Fira Code font presets are restored as aliases, so parent blocks that reference them keep a defined font.

## [1.0.0] - 2026-09-18

### Added

- Twenty Twenty-Five child theme with front page, single article and Book landing templates.
- Tabbed Theme options screen covering the book, the publisher, colors, the front page and content installation.
- Five named color schemes: Ochre, Oxblood, Ink, Paper and Graphite.
- Starter content installer with 8 articles, a book page and a chronology page, plus bundled illustrations.
- Shortcodes for the hero, the book feature, the portrait gallery and the footer colophon.
