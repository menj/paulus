=== Paulus ===
Contributors: menj
Requires at least: 6.7
Tested up to: 7.0
Requires PHP: 8.4
Stable tag: 2.78.0
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Twenty Twenty-Five child theme presenting the Islamic case against Paul of Tarsus, with a book landing page and starter content.

== Description ==

Paulus is the theme of Apostle of Doom, the English site of the book Paulus Perosak Risalah Al-Masih by Mohd Elfie Nieshaem Juferi. It is a block child theme of Twenty Twenty-Five, built for that one site.

The site reads as a case file: the man, six charges, the witnesses, answers to missionary claims and the verdict. The theme ships the book's chapters as 56 articles in three sections, with the reference pages, a Journal and a book page.

README.md is the full technical reference. Read UPGRADING.md before you update a live site; it also says what is planned next.

== Features ==

* A content installer for the articles, pages, Journal entries and menu. It keeps your edits field by field, and offers the theme's text beside any article you changed.
* A tabbed Theme Options screen under Appearance, with six named colour schemes and an optional first-century ornament layer.
* An author card and footer brand block, both filled from Theme Options.
* Reading aids: a progress bar, arrow-key paging, resume reading, a copy-link button and back to top. Each can be switched off.
* On every article: the dates under the byline, an optional "Last reviewed" line, Key takeaways above the contents, and one line in the text pointing to its study questions.
* A Lightbox2 viewer for the figures, and Print and Save as PDF buttons on every article.
* Shortcodes for figures, charts, the Journal and the footer blocks, listed in README.md.
* Titles in the form "<page> | Apostle of Doom", with page descriptions handed to any active SEO plugin.
* Structured data. Alongside Rank Math, the theme adds only the nodes Rank Math does not print itself.
* A private login address, clean search addresses, and application passwords off until you switch them on.
* Security switches for XML-RPC, REST API writes, the user list and gambling spam, with a cleanup tool and reports.
* Maintenance mode, and an email when new fatal errors appear.
* Tags on every article and Journal entry: at most six, all lowercase, shown under the byline and linked to a tag page. A tag that names a glossary term shows its definition and links to the glossary, and the glossary links back.
* Contextual links from the first mention of a subject to the page that treats it, on this site or another.
* Bible references (1 Corinthians 2:9, Romans 10:6-8, Galatians 3) that link to the verse on The Bible Exposed.
* Built in, so no separate plugin is needed: justified text, citation boxes and exports, the end mark, hreflang tags, forms (the Contact menu), the consent API, Wikipedia cards, a private login address, unlisted items and clean search addresses. If an older plugin that did the same work is still active, the theme switches it off on your first admin visit and keeps its settings.
* Bundled fonts, illustrations and licensed photographs, each with its credit line.

== Usage ==

Open Appearance, Theme Options. Each tab is a card with a short note at the top. Switches turn a feature on or off, sliders show their value as you move them, and Save changes stores every tab at once.

* Book: titles, author, catalogue figures and the order link. The author card, the book page and the structured data read these fields.
* Catalogue record: the national library record, as the footer colophon prints it.
* Publisher: name, registration, address, telephone, email and website. The address and telephone go into the structured data only.
* Colors: pick a scheme from the cards. The screen takes the scheme at once, so you can judge it before you save. The ornament switch adds the textures and borders.
* Reading: the progress bar (where it shows, top or bottom, its height and its two colours), arrow-key paging, resume reading, the copy-link button and back to top. Leave a colour empty to follow the scheme. Two switches for articles: Key takeaways, and the line before the third section. The Pen marks switch turns off the underlines, circles and highlights drawn by hand on a few chosen words.
* Justify: sets paragraphs and list items flush on both sides, with the last line on the left. Choose articles and Journal entries only or the whole site, keep the text on the left on narrow phones, switch hyphenation on, and list any parts of the page to leave alone.
* Media: stop WordPress making resized copies of uploads, or scaled copies of large ones.
* Login: the medallion or logo, the tagline and Greek inscription, application passwords and the security headers.
* Security: XML-RPC, REST API writes from a browser session only, the user list hidden from visitors, the spam gate and 410 Gone for removed spam. The cleanup tools and reports load under the switches.
* Maintenance: maintenance mode for FTP updates, and the fatal-error email.
* Contextual links: links to this site and to other sites, the limit for each, your own phrases and the pages to leave alone, and the switch and address for the links from Bible references to The Bible Exposed.
* Journal: the title, introduction and search description of the Journal page, and three lead and list settings (category tabs, arrows and motion, an accent colour).
* Front page: the hero, the front-page title and description, and the footer text and badges.
* Content: install or update the shipped content. Text you have edited is kept.

Appearance, Contextual Links holds a second, smaller set of link rules: approved domains, site-wide phrases, a per-post limit and whether links open in a new tab.

== Installation ==

Twenty Twenty-Five 1.5 or later must be installed first, and must stay installed, since Paulus inherits its templates, patterns and styles. It need not be active.

With the WordPress uploader:

1. Go to Appearance, Themes, Add New, Upload Theme, choose the Paulus zip, install it and activate it.
2. Select Install site content from the prompt on the dashboard or the front page (or under Appearance, Theme Options, Content). The installer also sets word-based permalinks and the site icon.

With FTP:

1. Turn on hidden files in your FTP program first. In FileZilla it is Server, Force showing hidden files. The theme has files whose names start with a dot (.htaccess), and they must go up too.
2. Upload the paulus folder into wp-content/themes under a temporary name, such as paulus-new.
3. When every file is up, rename the old folder (if there is one) to paulus-old, then at once rename paulus-new to paulus. Do the two renames one straight after the other, at a quiet hour, with Appearance, Themes closed. With Maintenance mode on, on Apache or LiteSpeed, visitors who ask for a page in the moment between them get the "Back shortly" page from the web server. On Nginx, or without that mode, they may see an error. And if WordPress opens that screen for an administrator while the folder is missing, it switches the site to another theme.
4. Activate Paulus if it is not active yet, then install the site content as above. Delete paulus-old once the site looks right.

The folder must be called paulus, all lower case.

Never upload WordPress itself (wp-admin, wp-includes and the files beside them) to a live folder that has no wp-config.php. In that state the WordPress installer answers anyone who finds it. Put wp-config.php in place first, or upload WordPress to a folder the web server does not serve (one outside public_html), then move it into place.

== Updating ==

Read UPGRADING.md first. Then:

1. Switch Maintenance mode on (Theme Options, Maintenance). Visitors see "Back shortly" while you work; you still see the site.
2. Upload the new version the same way as above, with hidden files shown.
3. Open any page as an administrator. The structure brings itself up to date, and an article you edited keeps your text.
4. Switch Maintenance mode off.

Uploading into the live folder file by file is riskier. The theme checks only its PHP files in inc/ and shows the maintenance page while one is missing; functions.php, the templates, the stylesheets and the images are not checked. Keep Maintenance mode on for the whole upload: on Apache and LiteSpeed the web server itself then serves the maintenance page, even while a PHP file is missing.

== Frequently Asked Questions ==

= Does the theme load anything from other servers? =

Not by default. Fonts, scripts, styles and images are all served from the theme folder. The one exception is anything you put in the footer badges yourself, such as a badge image hosted elsewhere. Sites updated from 2.74.0 or earlier keep the AI Visibility badge they showed before; a fresh install has none.

= Will an update overwrite my edits? =

No. The installer records what it shipped, and an article or page you changed keeps your text. The dashboard lists those articles so you can take the theme's text or keep yours.

= Why are some typefaces marked as needing a licence? =

Sabon Next LT and the Dubidam fonts are not free for a public site. LICENSES.md gives the terms of every font, image and script.

= I see "Back shortly" on the site. =

Either Maintenance mode is on, or the theme is incomplete on the server because an upload is still running or stopped part-way. Switch Maintenance mode off, or upload the missing files. Deleting the file .paulus-maintenance in the site's folder by FTP also ends maintenance.

= My host runs Nginx. =

The theme writes its server rules only on Apache and LiteSpeed. On Nginx, give your host the rules in README.md to add to the server settings.

= Where do I write an article's key takeaways? =
In the Key takeaways and review box on the article's screen, one a line. The same box takes the date you last checked the article against its sources. Leave both empty and nothing shows.

= What is under Theme Options, Content? =

The installer. It shows which articles and pages are installed, and one button installs or updates the rest.

= My site is in a subfolder. Where does the browser icon go? =

Browsers ask for /favicon.ico at the top of the domain, such as example.com/favicon.ico, even when the site lives in example.com/blog/. WordPress never sees that request, so put a copy of the theme's favicon.ico in the domain root folder. The icon tags in each page cover the pages either way. If you have set a Site Icon, put that icon there, converted to an ICO file named favicon.ico, instead.

== Privacy ==

The theme adds no analytics or tracking. When a reader clicks or hovers over a link to Wikipedia, a card is loaded from Wikipedia, so Wikimedia then receives the reader's address; the theme sends nothing else to other servers. It sets no cookies of its own: the consent API sets a cookie only when a consent plugin records a reader's choice.

It stores a few things on the site itself:

* The security log, up to 200 entries, records the time, the user, the request type and the IP address of each blocked or held action. Clear it from Theme Options, Security.
* The error watch reads the PHP error log and keeps a count of new errors. With the fatal-error email on, a summary goes to the site's administration address.
* Resume reading, when switched on, keeps the reader's place in that reader's own browser (localStorage). Nothing reaches the server.
* The Contextual Links screen remembers its last tab in the administrator's browser.

The share buttons are plain links. Facebook or X sees a visit only when a reader clicks one.

== Copyright ==

Paulus, Copyright 2023-2026 MENJ. The theme's code is licensed under the GNU General Public License v3 or later; the full text is in the LICENSE file. Article text and illustrations are copyright Mohd Elfie Nieshaem Juferi and Langgam Fikir.

Bundled resources keep the licences of their owners and are not relicensed. LICENSES.md holds the full list.

* Cinzel and EB Garamond: SIL Open Font License 1.1.
* Special Elite: Apache License 2.0.
* Sabon Next LT: Monotype commercial font; a web font licence is required.
* Dubidam and Dubidam Arabic: NamelaType, free personal-use edition; a commercial licence is required for a public site that sells a book.
* KFGQPC HAFS Uthmanic Script: King Fahd Glorious Quran Printing Complex (free of cost to use, copy and distribute, not to be sold or modified), served as a WOFF2 conversion of the supplied file by the owner's decision of 2026-10-26, accepting that restriction. Licence text in assets/fonts/kfgqpc-hafs-uthmanic-script-LICENSE.txt.
* Arslan Wessam: distributed through Dev-Point.com with no licence file.
* Photographs and images: the licence stated in each figure's credit line (Wikimedia Commons, Pexels, Pixabay, The Met, the National Gallery of Art, Yale University Art Gallery); see LICENSES.md.
* Lightbox2 2.12.0 (MIT, Lokesh Dhakar): assets/vendor/lightbox2, with its LICENSE and unminified sources.
* html2pdf.js 0.14.0 (MIT, Erik Koopmans) and the libraries it bundles: assets/js/vendor, with html2pdf-LICENSE, the bundle's licence notices and the unminified bundle.
* Social icons: Minimalist Social & Platform Icons Pack (GPL), with LinkedIn and Scribd from Font Awesome Free (CC BY 4.0).

== Changelog ==

= 2.78.0 =
* A new front page. The six counts are six wax tablets. Scrape off the words of Paul with a finger, a mouse or the button, and read the words of ʿĪsā ibn Maryam in the wood beneath.
* The coins, rosettes, flames and typefaces of the earlier front page stay, and the page has less empty space.

= 2.77.161 =
* The Privacy Policy says that the site shows Google advertisements and how to turn off personalised ones.

= 2.77.160 =
* The Journal is listed in the XML sitemap under Rank Math, and each Journal year and month names itself as its canonical address.
* One dead link in a footnote now goes to the article it cites.

= 2.77.159 =
* New Journal entry: Did Paul give ʿĪsā the name of God?

= 2.77.158 =
* Every year before 1500 now carries CE or BCE.

= 2.77.157 =
* The site now tells one story from the first article to the verdict: who sent Paul, did the message arrive, and who vouches for him.
* The chapters on the Roman citizen and on Paul's failed prophecy and death move to their place in the order of events.

= 2.77.156 =
* The web server no longer serves the theme's content files, which hold Journal entries before their dates.

= 2.77.155 =
* The page on the missionary journeys moves to `/missionary-journeys-of-paul/`, and the old address redirects to it.

= 2.77.154 =
* Six links between Journal entries and articles that showed a bare address now work.

= 2.77.153 =
* New Journal entry: Paul and the villages of Kedar.

= 2.77.152 =
* New Journal entry: Hagar, the mother Paul cast out.

= 2.77.151 =
* Two pictures of Paul at 4K: the Monastery Icons icon in "Paul on Paul", and a painting by Bernardo Daddi (1333) in the article on lies, curses and guile.

= 2.77.150 =
* An icon of Paul in the section "Paul on Paul".

= 2.77.149 =
* "Paul on Paul": a table of what Paul admits about himself, set beside the image the church made of him.

= 2.77.148 =
* New Journal entry: The decree Paul never mentions.

= 2.77.147 =
* The city is now called Jerusalem for the time of Paul, and Islamicjerusalem only after the Islamic conquest.

= 2.77.146 =
* New Journal entry: "Before God, I do not lie".

= 2.77.145 =
* New Journal entry: Paul in Athens: Acts 17 taken apart.

= 2.77.144 =
* New Journal entry: Enemies of the cross.

= 2.77.143 =
* New Journal entry: The body of Christ.

= 2.77.142 =
* New Journal entry: Paul and Thecla.

= 2.77.141 =
* New Journal entry: Deliver this man to Satan.

= 2.77.140 =
* New Journal entry: Hair, nature and the veil.

= 2.77.139 =
* New Journal entry: The beasts at Ephesus.

= 2.77.138 =
* New Journal entry: Cunning in Corinth, deception in Rome.

= 2.77.137 =
* New Journal entry: The circumcision of Timothy.

= 2.77.136 =
* New Journal entry: The signs of a true apostle.

= 2.77.135 =
* New: a few chosen words in the articles, and the key phrase of each pullquote, are underlined, circled or highlighted by hand as the reader reaches them. The switch is in Theme Options, Reading.

= 2.77.134 =
* New Journal entry: Buried with him in baptism.

= 2.77.133 =
* New Journal entry: The law given by angels.

= 2.77.132 =
* New Journal entry: All Israel will be saved.

= 2.77.131 =
* Five annotated book pages in "The lost letters of Paul".

= 2.77.130 =
* New Journal entry: Paul and speaking in tongues.

= 2.77.129 =
* New Journal entry: The lost letters of Paul.

= 2.77.128 =
* New Journal entry: Love is patient: Paul's love chapter beside his curses.

= 2.77.127 =
* New Journal entry: The pagan poets Paul quotes, and the hymn to Zeus.

= 2.77.126 =
* New Journal entry: The potter and the clay: what Paul did with Jeremiah's picture.

= 2.77.125 =
* Footnotes: unfinished checking notes replaced with sources, and errors corrected, in 17 articles and Journal entries.

= 2.77.124 =
* New Journal entry: The supper Paul says he received from the Lord.

= 2.77.123 =
* New Journal entry: Why not rather suffer wrong? Paul and the courts.

= 2.77.122 =
* New Journal entry: Baptism for the dead: the custom Paul let pass.

= 2.77.121 =
* New Journal entry: The lawless one: a riddle in Paul's name.

= 2.77.120 =
* New Journal entry: The last Adam: the half-verse Paul added to Genesis.

= 2.77.119 =
* New Journal entry: The veil of Moses: the motive Paul added.

= 2.77.118 =
* New: a pullquote in every article and Journal entry, set as an inscribed tablet that follows the colour scheme. The Pullquote block has the same look. The switch is in Theme Options, Reading.

= 2.77.117 =
* New Journal entry: The righteous shall live by his faith: the word Paul left out.

= 2.77.116 =
* The Islamic view of Paul is answered in brief, with a table of the scholars who judged him, a table of the reports said to favour him, and a new answer on whether Muslims invented the charge. Contextual links now go straight to the current addresses, without a redirect.

= 2.77.115 =
* "The Islamic dilemma and the letters of Paul" and the Answers page link to the full Muslim reply on Islamic Dilemma Is No Dilemma.

= 2.77.114 =
* Footnotes to hadith, tafsīr, Sīrah and history now give the edition, volume and page, with a link to the page on al-Maktabah al-Shāmilah. Quotations from ʿAbd al-Jabbār and al-Shahrastānī are replaced with the printed text.

= 2.77.113 =
* The Journal entry on Sam Shamoun is rewritten: his words are quoted in full from the transcript, with links to the time in the video, and each is answered. Two tables and two diagrams set out the comparison he makes.

= 2.77.112 =
* One word corrected in a quotation of the Qurʾān (35:18), after a check against printed editions.

= 2.77.111 =
* The Qurʾān is now quoted in the translation of Abdullah Yusuf Ali throughout the site.

= 2.77.110 =
* Scripture quotations in the recent Journal entries checked, and four passages corrected or made more exact.

= 2.77.109 =
* New Journal entry: "Muhammad Ali Jauhar on Paul: pages from prison". The chapter "Modern voices" links to it.

= 2.77.108 =
* New Journal entry: "P, A, U, L: four arguments for Paul, answered".

= 2.77.107 =
* New Journal entry: "Al-Qurṭubī on Paul: who may speak for God?", with pages for each passage.

= 2.77.106 =
* New Journal entry: "Ibn Taymiyyah on Paul", with volume and page for each passage.
* The chapter on the early Islamic record quotes Ibn Taymiyyah in the words found on the page it cites.
* "Sam Shamoun on Paul, checked" no longer promises a second entry.

= 2.77.105 =
* Five core pages gain a short section each, answering what Sam Shamoun said of Paul on the PBD Podcast: "Was Paul the founder of Christianity?", "By their fruits", "How Paul came to own the New Testament", "Seven doctrines: the law and the covenant" and "Women, slaves, Caesar and the witnesses of conscience". Each links to the Journal entry.

= 2.77.104 =
* New Journal entry: "Sam Shamoun on Paul, checked". It sets what he said of Paul on the PBD Podcast (episode 907, 16 December 2026) beside the letters and the sources, keeps what he concedes, and names him. Dated 26 December 2026.

= 2.77.103 =
* New Journal entry: "Four guesses about Paul's wife", from four Christian writers on the question. It sets out what each answer rests on, tests the steps against Galatians and 1 Corinthians, and ends on what the verses allow. Dated 25 December 2026. The page "Was Paul married?" gains a short section on the same claims.

= 2.77.102 =
* Read More is now part of the theme, for Journal entries only: a long entry folds behind a fade and a "Read Full Article" button, with the whole text left in the page for search engines. Settings under Appearance, Read More. On by default.

= 2.77.101 =
* New Journal entry: "Is Simon Magus Paul?", on the Pseudo-Clementine writings and the Jewish followers of Jesus who kept the law. Scheduled for 18 December 2026.

= 2.77.100 =
* Every permanent redirect now goes through Rank Math Redirections and nowhere else. With that module off, the theme sends no 301.

= 2.77.99 =
* The Abstract Box plugin is now part of the theme: the [abstract] shortcode and block, eight styles, colours and font on one tabbed screen under Settings, Abstract Box. On by default.

= 2.77.98 =
* Bible link lists: a range or an "and" item is linked whole, and each list link carries a full name for screen readers.

= 2.77.97 =
* Bible links now cover lists ("Acts 9; 22; 26", "Romans 3:23, 25; 5:8") and "First Corinthians" style names.

= 2.77.96 =
* Two new Journal entries answering a reader's objections: "Does Paul call Satan a god?", on 2 Corinthians 4:4 and the Greek words for god and ruler, and "Would Satan send Paul to preach Jesus?", on who reports the voice at Damascus and how a message is tested.

= 2.77.95 =
* Every Bible reference in the text and the footnotes now links to that verse in the ESV on The Bible Exposed. A switch and the site's address are under Theme Options, Contextual links.

= 2.77.94 =
* The White and Hendrix section of "Modern voices" is checked against the film, and its notes say where each quotation comes from.

= 2.77.93 =
* The chapter "Modern voices, from al-Kairanawī to Shabbir Akhtar" has a new section on two American scholars of early Christianity, L. Michael White and Holland Lee Hendrix, quoted from PBS Frontline.

= 2.77.92 =
* A new Journal entry, "What no eye has seen", on the source of 1 Corinthians 2:9: Isaiah, not the Gospel of Thomas, and the Muslim report as no copy of Paul.

= 2.77.91 =
* A new Journal entry, "The ransom hadith in Muslim", on the report claimed as Islamic substitution, the Qurʾān's rule that no bearer bears another's burden, and how the commentators read it.

= 2.77.90 =
* A new Journal entry, "Early sources that skip the cross", on the sayings source Q, the Letter of James and the Didache.

= 2.77.89 =
* A new Journal entry, "Did Luke leave out the ransom?", on Mark 10:45 and Luke 22:27, the speeches in Acts and the Qurʾān on forgiveness.

= 2.77.88 =
* Print and Save as PDF: the page prints with the site name above the title, the page address under the byline, page numbers ("2 / 3") at the foot, left-aligned title and standfirst, and tidier references.

= 2.77.87 =
* A new Journal entry, "The scapegoat was not sacrificed", on Leviticus 16, the principle that no one bears another's sin, and the Torah and the Qurʾān on human sacrifice.

= 2.77.86 =
* A new Journal entry, "Did ʿĪsā make all foods clean?", on Mark 7:19, its parallel in Matthew, Peter in Acts 10 and the Qurʾān on the Torah.

= 2.77.85 =
* A new Journal entry, "Idol meat: Paul against Jerusalem", on the council's decree, Paul's answer to Corinth, and the later witnesses.

= 2.77.84 =
* The code is checked against the PHP 8.4 minimum: no version guards, no implicit nullable parameters and no removed or deprecated calls remain. One call that does nothing since PHP 8.1 is dropped from a test.

= 2.77.83 =
* Two new Journal entries: "Was Paul a henotheist?", on 1 Corinthians 8:5-6 and the places where Paul keeps God and the Lord apart, and "Dying gods before the cross", on what the ancient sources say about Osiris, Adonis, Inanna, Zalmoxis, Romulus and Mithras.

= 2.77.82 =
* A new Journal entry, "Forgiveness without a sacrifice", on the parables of the lost son and the tax collector, the prophets who put mercy before offerings, and the Qurʾān on forgiveness.

= 2.77.81 =
* "Seven doctrines: God and the cross" ends its section on the crucifixion with a short verse on the Ever-Living who does not die.

= 2.77.80 =
* Three CE marks after years in the Dale B. Martin lecture text are dropped under the era-mark rule; the one in "before 70 CE" stays, since "the first century before 70" would read as BCE.

= 2.77.79 =
* A typo in a picture caption on "Was Paul married?" ("take about a wife") is corrected to "take along a wife".

= 2.77.78 =
* The texts no longer write CE after years whose era is plain from the text, in twelve articles and the timeline. BCE dates, spans from BCE to CE and a quoted author's own words are left as they were.

= 2.77.77 =
* The book page's structured data says more: the book's address, both subtitles, the edition, its subject headings, the copyright year, a WorldCat link, and the edition in hand (format, ISBN, language, date and page count) as a `workExample`.

= 2.77.76 =
* The Apache 410 block for the old gambling addresses now leaves out a rule when this site could own a matching address: dated addresses on a site with date permalinks, and the gambling words when a page already has one in its slug.

= 2.77.75 =
* A new Journal entry, "Did Paul call ʿĪsā God?", on the passages where Paul names God and Christ Jesus together, with the verses a Christian reader will cite back. It is scheduled for 7 March 2027.

= 2.77.74 =
* The clean-up of development files (.git, tests, tools) looks again every hour, and logs once a day when it cannot remove a file.

= 2.77.73 =
* Every permanent redirect goes through Rank Math's Redirections when it is on, so the rules are listed there; the old category addresses of articles now redirect to the article; the old gambling addresses get a 410 from Apache before WordPress starts.

= 2.77.72 =
* Development files that an FTP upload sends after the theme's clean-up are removed a quarter of an hour later, and the citation analytics purge no longer logs an error on a site without its table.

= 2.77.71 =
* Seven chapters end with further reading on bismikaallahuma.org, and the glossary entries Atonement, Original sin, Trinity and Injīl each link to an article there.

= 2.77.70 =
* Tags are given to every article and Journal entry on the first request of any kind after the upload, not only on an administrator's first dashboard visit.

= 2.77.69 =
* Pages (Sitemap, Contact, Privacy Policy, Terms of Use and the rest) never carry the end mark, whatever the Endmark screen has saved.

= 2.77.68 =
* Fixes to 2.77.67, which must not be used: the renamed modules were not all loaded, so the site could show its maintenance page. Checked now on a running WordPress, page by page.

= 2.77.67 =
* The built-in modules carry the theme's own names throughout, with no trace of the plugins they replace. Detection of an older plugin, and every stored form, shortcode and setting, are unchanged.

= 2.77.66 =
* The end mark now closes the last paragraph of the article text, and nowhere else: not after the "Back to top" lines, not in the questions section, not before a closing quotation.

= 2.77.65 =
* Fixes from the code review: tags are given to every article even when the installer runs after the first admin page, the Wikipedia cards and the consent API are described in the privacy text, a plugin is switched off only while the theme's own copy of it is whole, and several smaller fixes.

= 2.77.64 =
* A new Journal entry, "Who was lying at Antioch?", on Jerome, Augustine and the quarrel between Paul and Peter, with the quoted passages set as annotated cards.

= 2.77.63 =
* The Privacy Policy now says that Wikipedia previews load from Wikipedia when a reader clicks or hovers over a link.

= 2.77.62 =
* A new Journal entry, "The three wishes", a joke supplied by the owner, with a short note on the argument behind it.

= 2.77.61 =
* Wikipedia Preview is built into the theme: a card with the start of the Wikipedia article opens when a reader clicks or hovers over a link to Wikipedia. The theme switches the plugin off.

= 2.77.60 =
* The tags are revised: 78 tags, each used by at least two items, each explained by an entry in the glossary (48 new entries).

= 2.77.59 =
* Every article and Journal entry now has up to six lowercase tags, tied to the glossary and linked both ways, with a tag page for each.

= 2.77.58 =
* The theme now requires PHP 8.4 or later.

= 2.77.57 =
* The Endmark screen controls where and when the mark appears, not what it shows: the Appearance tab, symbol, image, size and SVG fields are gone and the mark is always the cameo of Paul.

= 2.77.56 =
* The cameo of Paul is now the Endmark image on every site, whatever symbol or image it had, and the fallback when the image is removed.

= 2.77.55 =
* The end of every article and Journal entry now carries a small cameo of Paul on an oxblood seal (assets/images/endmark.webp), set once for sites still on the plain default symbol (the mark can no longer be changed; see 2.77.57).

= 2.77.54 =
* WP Consent API is built into the theme, and the theme now also switches off WPS Hide Login, Unlist Posts & Pages and Pretty Search Permalinks.

= 2.77.53 =
* Contact Form 7 is built into the theme (the Contact menu keeps its forms), and the theme switches the plugin off.

= 2.77.52 =
* Endmark (end-of-article symbol) and HrefMaster (hreflang tags) are built into the theme, and the theme switches both plugins off.

= 2.77.51 =
* CitePress is built into the theme (the CitePress menu keeps its settings and analytics), and the theme switches the plugin off.

= 2.77.50 =
* Auto Justify Content is built into the theme (Theme Options, Justify), and the theme switches the plugin off.

= 2.77.49 =
* A Journal entry's Cicero reference is quoted from a named translation and one unsourced sentence is replaced.

= 2.77.48 =
* "The whited wall" in a page title becomes "the whitewashed wall", as in the ESV.

= 2.77.47 =
* New Journal entry for 28 February: Was Paul a Roman citizen?

= 2.77.46 =
* New Journal entry for 21 February: Paul sent Onesimus back, on Philemon and slavery.

= 2.77.45 =
* New Journal entry for 14 February: We who are alive, on Paul's promise that he would see the return.

= 2.77.44 =
* New Journal entry for 7 February: Peter against Paul at Antioch.

= 2.77.43 =
* New Journal entry for 31 January: Three tellings of the Damascus road. Two canon entries gain a section on what they mean for Paul.

= 2.77.42 =
* The Journal verdicts are rewritten without concessions to Paul, each resting on a quotation from his own letters.

= 2.77.41 =
* The last five articles that quoted the King James Version now quote the ESV.

= 2.77.40 =
* Two more articles (The Tanakh rewritten, Justification by faith) quote the ESV.

= 2.77.39 =
* New Journal entry for 24 January: Paul's thorn in the flesh.

= 2.77.38 =
* Two more articles (Seven doctrines: the law and the covenant, Letters that contradict themselves) quote the ESV.

= 2.77.37 =
* Four articles answer the reply that Paul was loving and humble and that only Muslims criticise him; two more pages quote the ESV.

= 2.77.36 =
* New Journal entry for 20 December: Born of a woman, on what Paul says of the birth of ʿĪsā.

= 2.77.35 =
* Two more articles (A self-appointed apostle, Paul's missionary journeys) quote the ESV.

= 2.77.34 =
* The retry of a replacement that an update guard blocked now waits for the update to finish, and also runs when the replacement text appears later. Nothing removed, nothing renamed.

= 2.77.33 =
* A replacement that an update guard blocked is tried again once the guard clears. Nothing removed, nothing renamed.

= 2.77.32 =
* Tests only: the rule that shows replaced old texts to an editor at work is now tested by behaviour. Nothing removed, nothing renamed.

= 2.77.31 =
* With the Unlist Posts plugin active, an editor working in the admin sees replaced old texts in admin-side requests, as with the theme's own rule. Nothing removed, nothing renamed.

= 2.77.30 =
* A replaced old text is now also hidden when the Unlist Posts plugin is active: it stays out of Rank Math's sitemap, carries Rank Math's noindex, and stays out of queries that list posts by ID. Nothing removed, nothing renamed.

= 2.77.29 =
* Safer replacement of old texts. An old item is only redirected, hidden or moved to the Trash while its text is still exactly a text the theme shipped, so an edit you made is never lost. The check for missing texts is stricter, the item-count guard uses the last complete update, and the hiding works with the Unlist Posts plugin too. Nothing removed, nothing renamed.

= 2.77.28 =
* A newer text can now replace an older one safely. The old one redirects to the new one, drops out of lists, search, feeds and sitemaps, asks search engines not to index it, and moves to the Trash if you have not edited it. Under Theme Options, Content, a dry run shows what the next update would do, and the dashboard shows the differences between your text and the theme's before you choose. Updates stop removing anything if a shipped text fails its check or the item count drops by more than a tenth. Nothing removed, nothing renamed.

= 2.77.27 =
* The accessibility scan script reports a page that fails to load as a failure, and its usage line names the right folder. Nothing removed, nothing renamed.

= 2.77.26 =
* The claim that Rome banned gospels in 382 is corrected in the article on the gospels and the new covenant. Three Journal entries added, on Rome and 382, on Marcion and on Paul's thirteen or fourteen letters. Samuel Davidson's history of the canon is added to the Sources page. Nothing removed, nothing renamed.

= 2.77.25 =
* Accessibility pass (WCAG 2.2 AA): Arabic and Greek words inside English sentences now carry a language tag, so screen readers pronounce them. An axe audit script and a test were added. Nothing removed, nothing renamed.

= 2.77.24 =
* Phone layout pass: long words in titles, excerpts and search snippets wrap, wide tables and code blocks in pages scroll inside their own box, embeds scale with the column, and small links are easier to tap. The look on larger screens is unchanged.

= 2.77.23 =
* The lead and list on the Journal reacts. A row under the pointer or the keyboard focus gets a soft tint that grows past it, an accent bar on its left edge, a zoom on its thumbnail, an underlined accent title and an arrow. The first row carries the bar at rest.
* Each entry shows its category as a coloured tab that links to the category, with its date and reading time under the title. The large panel shows a Read arrow on hover and focus.
* The block fades up in turn as it scrolls into view. Visitors who ask for reduced motion see colour changes only.
* The Journal tab has three new settings: category tabs, arrows and motion, and an accent colour.

= 2.77.22 =
* Two more articles (Was Paul married?, The purse) quote the ESV.

= 2.77.21 =
* Ten Journal entries about Paul end on a verdict, a closing section that judges the evidence they set out.

= 2.77.20 =
* The Journal lists every entry again. The lead and list is now a block for featured entries only (one lead, three in the list); pointing at a list entry brings its picture forward.

= 2.77.19 =
* Five more articles quote the English Standard Version beneath the Greek: Tarsus and a persona for every audience, the flesh, the letters of a man, who was Paul of Tarsus, and the character of Paul. The rest follow in later releases.

= 2.77.18 =
* Four more pages quote the English Standard Version beneath the Greek: the answers to missionary claims, the Islamic dilemma, Saul in the Bible, and the meaning of the name Paul. The rest follow in later releases.

= 2.77.17 =
* Six more articles quote the English Standard Version beneath the Greek: Saul the persecutor, the three accounts compared, "Lord" before the Spirit, seven doctrines, suffering that atones, and by their fruits. The rest follow in later releases.

= 2.77.16 =
* Seven more articles quote the English Standard Version beneath the Greek: the citizenship and the appeal to Caesar, the Roman, curses for dissenters, women, slaves and Caesar, James the brother, the parting with Barnabas, and "Them which say they are apostles". The rest follow in later releases.

= 2.77.15 =
* The settings and the readme speak of the other sites in plain words. Links to them stay.
* The readme says where the browser icon goes on a site in a subfolder: a copy of favicon.ico in the domain root.

= 2.77.14 =
* The Journal opens with the newest entry large, with its image credit, and the next five in a list beside it. The other entries follow as before. With fewer than five entries, or a newest entry without an image, the Journal looks as it did.

= 2.77.13 =
* The browser icon set is complete: favicon.ico, an SVG icon, 32px, touch, 192px and 512px icons and a web app manifest, all from the portrait the site icon uses. Until the site icon is set, they show on the site, the login screen and the admin, and the site answers /favicon.ico with the icon. The error pages show it in the tab.

= 2.77.12 =
* The Study guide gives search engines its questions as an FAQPage again, word for word, as in 2.77.10. Search Console may list them as questions without answers. The owner keeps them for AI and answer search. The questions on the page are unchanged.

= 2.77.11 =
* The Study guide no longer gives search engines an FAQPage. The page shows questions without answers, and Google counts an FAQPage question without a shown answer as an error. The questions on the page are unchanged.

= 2.77.10 =
* Each article shows the date it was published, and the date it was updated, under the byline. A "Last reviewed" date and Key takeaways show once you fill them in on the article's screen.
* One line in the middle of an article points to its study questions, or to the next article.
* The Study guide's questions are given to search engines as an FAQPage, word for word.
* Visitors who are not logged in can no longer list the site's accounts through the REST API or ?author= addresses.
* The theme is now licensed under the GNU General Public License, version 3 or later. The full text is in the LICENSE file.

= 2.77.9 =
* Documentation only, and no article changes. A single source of truth joins the readme, the README, the upgrade notes and the changelog.
* The readme covers updating over FTP, the README gains its security and hosting sections, and the upgrade notes a roadmap.

= 2.77.8 =
* Old spam-era addresses such as /?p=739 answer 410 Gone.
* Development files uploaded with the theme (.git, tests and the like) are refused by the web server and removed on the first request after an update.
* Theme updates no longer fill the error log with Rank Math database errors, and bots asking for WordPress's own files get 403.

= 2.77.7 =
* The front page reads as one story, from the man to the charges, the witnesses, the replies and the book, with a short step line before each section.
* On phones narrower than 414 pixels the header no longer makes the page scroll sideways.

= 2.77.6 =
* CLAUDE.md and FARUQI.md move into the .claude folder, which the release zip leaves out and the web server never serves.
* On a site installed in a subfolder, the static error pages linked the home page and their stylesheets at the domain root. The theme now writes a copy of each into wp-content/paulus-errors/ with the site's own addresses, and the .htaccess lines on the Content tab point there.
* On a multisite install whose main site runs another theme, a subsite that runs Paulus now keeps the error pages up to date.

Earlier releases, back to 1.0.0, are in CHANGELOG.md in the theme's repository.

== Upgrade Notice ==

= 2.78.0 =
The front page is rebuilt. If you have edited its template in the Site Editor, reset it to see the new one. The introduction changes only if you never saved your own. No text of the articles changes.

= 2.77.161 =
The Privacy Policy takes a section on advertisements on the next sync.

= 2.77.160 =
The Journal joins the XML sitemap the first time you open the dashboard. One text changes on the next sync.

= 2.77.159 =
One new Journal entry, and changes to two entries on the next sync.

= 2.77.158 =
Years before 1500 are marked CE or BCE on the next sync. No address changes.

= 2.77.157 =
A new order for some chapters, and new openings and endings for nearly all of them, on the next sync. No address changes.

= 2.77.156 =
Closes public access to the texts of scheduled Journal entries. Recommended for every site.

= 2.77.155 =
One page changes its address on the next sync; the old address redirects.

= 2.77.154 =
Changes to six Journal entries on the next sync.

= 2.77.153 =
One new Journal entry, and changes to five entries and articles on the next sync.

= 2.77.152 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.151 =
Changes to two articles on the next sync, and two new images.

= 2.77.150 =
A change to one article on the next sync, and one new image.

= 2.77.149 =
Changes to three articles on the next sync.

= 2.77.148 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.147 =
Corrects the name of the city in 18 entries and articles on the next sync.

= 2.77.146 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.145 =
One new Journal entry, and changes to five entries and articles on the next sync.

= 2.77.144 =
One new Journal entry, and changes to six entries and articles on the next sync.

= 2.77.143 =
One new Journal entry, and changes to five entries and articles on the next sync.

= 2.77.142 =
One new Journal entry, and changes to five entries and articles on the next sync.

= 2.77.141 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.140 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.139 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.138 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.137 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.136 =
One new Journal entry, and changes to eight entries and articles on the next sync.

= 2.77.135 =
Chosen words in the text now carry hand-drawn marks. Clear the page cache after the update.

= 2.77.134 =
One new Journal entry, and changes to three entries and articles on the next sync.

= 2.77.133 =
One new Journal entry, and changes to three entries and articles on the next sync.

= 2.77.132 =
One new Journal entry, and changes to four entries and articles on the next sync.

= 2.77.131 =
Five new images, and two articles updated on the next sync.

= 2.77.130 =
One new Journal entry, and changes to two articles on the next sync.

= 2.77.129 =
One new Journal entry, and changes to four articles on the next sync.

= 2.77.128 =
One new Journal entry, and a link from one article on the next sync.

= 2.77.127 =
One new Journal entry, and links from two articles on the next sync.

= 2.77.126 =
One new Journal entry, and a link from one article on the next sync.

= 2.77.125 =
Corrected footnotes in 17 articles and Journal entries on the next sync.

= 2.77.124 =
One new Journal entry, and small changes in two others on the next sync.

= 2.77.123 =
One new Journal entry, and a small change in one article on the next sync.

= 2.77.122 =
One new Journal entry, and a small change in one article on the next sync.

= 2.77.121 =
One new Journal entry, and a small change in another on the next sync.

= 2.77.120 =
One new Journal entry, and a small change in one article on the next sync.

= 2.77.119 =
One new Journal entry, and small changes in two texts on the next sync.

= 2.77.118 =
Every article and Journal entry now shows a pullquote. Clear the page cache after the update.

= 2.77.117 =
One new Journal entry, and small changes in one article on the next sync.

= 2.77.116 =
Four texts change on the next sync. Contextual links use the current addresses.

= 2.77.115 =
Two texts gain a link on the next sync. No other change.

= 2.77.114 =
Footnotes and a few quotations change in 23 texts on the next sync. No other change.

= 2.77.113 =
A rewritten Journal entry and small corrections to four other articles on the next sync. No other change.

= 2.77.112 =
One word corrected in one Journal entry on the next sync. No other change.

= 2.77.111 =
The English of the Qurʾān changes to Abdullah Yusuf Ali in 48 texts on the next sync. No other change.

= 2.77.110 =
Corrections to two Journal entries and five chapters on the next sync. No other change.

= 2.77.109 =
One new Journal entry and one updated chapter on the next sync. No other change.

= 2.77.108 =
One new Journal entry on the next sync. No other change.

= 2.77.107 =
One new Journal entry on the next sync. No other change.

= 2.77.106 =
One new Journal entry and two corrected texts on the next sync. No other change.

= 2.77.105 =
Five pages are updated on the next sync. No other change.

= 2.77.104 =
A new Journal entry is added on the next sync. No other change.

= 2.77.103 =
A new Journal entry is added on the next sync. No other change.

= 2.77.102 =
No action needed. Long Journal entries fold from the first page view; if the standalone Read More plugin is active, the theme switches it off and keeps its settings.

= 2.77.101 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.100 =
Keep Rank Math, Redirections on: without it the old addresses are no longer redirected.

= 2.77.99 =
No action needed. If the Abstract Box plugin is active, the theme switches it off and keeps its settings.

= 2.77.98 =
No action needed.

= 2.77.97 =
No action needed.

= 2.77.96 =
Run Install or update under Theme Options, Content, to bring in the two new Journal entries.

= 2.77.95 =
No action needed. The links appear on their own; switch them off under Theme Options, Contextual links.

= 2.77.94 =
Run Install or update under Theme Options, Content, to bring in the checked chapter.

= 2.77.93 =
Run Install or update under Theme Options, Content, to bring in the changed chapter.

= 2.77.92 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.91 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.90 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.89 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.88 =
No action needed.

= 2.77.87 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.86 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.85 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.84 =
No action needed. The theme still requires PHP 8.4.

= 2.77.83 =
Run Install or update under Theme Options, Content, to bring in the two new Journal entries.

= 2.77.82 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.81 =
Run Install or update under Theme Options, Content. A text you edited by hand is left alone.

= 2.77.80 =
Run Install or update under Theme Options, Content. A text you edited by hand is left alone.

= 2.77.79 =
Run Install or update under Theme Options, Content. A text you edited by hand is left alone.

= 2.77.78 =
Run Install or update under Theme Options, Content. Twelve texts you have not edited by hand are replaced; one you edited is left alone.

= 2.77.77 =
Nothing to do. Upload the whole theme folder and clear the page cache.

= 2.77.76 =
Nothing to do. Upload the whole theme folder and open the admin once.

= 2.77.75 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.74 =
Upload the whole theme folder. The hourly check needs WP-Cron; see UPGRADING.md if your host turns it off.

= 2.77.73 =
Nothing to do. Upload the whole theme folder. Rank Math, Redirections will list the redirects as they are first used.

= 2.77.72 =
Nothing to do. Upload the whole theme folder.

= 2.77.71 =
Nothing to do. Upload the whole theme folder and open any page once: the chapters and the glossary take the new links. A chapter you edited by hand is left alone.

= 2.77.70 =
Nothing to do. Upload the whole theme folder; open any page once and the tags appear.

= 2.77.69 =
Nothing to do. Upload the whole theme folder.

= 2.77.68 =
Upload this version, not 2.77.67. Nothing else to do.

= 2.77.67 =
Back up the database first, then upload the whole theme folder. Nothing else to do.

= 2.77.66 =
Nothing to do. Upload the whole theme folder.

= 2.77.65 =
Run Install or update under Theme Options, Content, to bring in the Privacy Policy's new search description.

= 2.77.64 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.63 =
Run Install or update under Theme Options, Content, to bring in the new Privacy Policy section (a policy you have edited is kept).

= 2.77.62 =
Run Install or update under Theme Options, Content, to bring in the new Journal entry.

= 2.77.61 =
Wikipedia Preview is now part of the theme and is switched off as a plugin on your first admin visit. The cards fetch text from Wikipedia in the reader's browser; consider a line in the privacy policy.

= 2.77.60 =
Run Install or update under Theme Options, Content, to bring in the 48 new glossary entries. Tags are revised on the first page request; tags you set yourself are kept.

= 2.77.59 =
Tags are added to every article and Journal entry on the first page request. Tags you set yourself are kept.

= 2.77.58 =
The theme now requires PHP 8.4. Check your host runs 8.4 or later before you update, or WordPress will refuse to activate it.

= 2.77.57 =
The Endmark screen no longer lets you change the mark itself, only where and when it appears.

= 2.77.56 =
The cameo of Paul replaces any earlier Endmark symbol or image, once. 

= 2.77.55 =
A new end mark image appears at the end of articles and Journal entries.

= 2.77.54 =
WP Consent API is now part of the theme, and the three older built-in plugins are switched off on your first admin visit. Back up the database first.

= 2.77.53 =
Contact Form 7 is now part of the theme and no longer receives the plugin's own security updates. Back up the database first. The plugin is switched off on your first admin visit.

= 2.77.52 =
Endmark and HrefMaster are now part of the theme. Back up the database first. Both plugins are switched off on your first admin visit.

= 2.77.51 =
CitePress is now part of the theme. Back up the database first: the analytics table is renamed. The plugin is switched off on your first admin visit.

= 2.77.50 =
Justified text is now a theme setting; the Auto Justify Content plugin is switched off on your first admin visit and its settings are carried over.

= 2.77.49 =
One Journal entry's reference is corrected. Unedited entries update on their own.

= 2.77.48 =
One page title follows the ESV wording. Unedited pages update on their own.

= 2.77.47 =
A new Journal entry is added and scheduled.

= 2.77.46 =
A new Journal entry is added and scheduled.

= 2.77.45 =
A new Journal entry is added and scheduled.

= 2.77.44 =
A new Journal entry is added and scheduled.

= 2.77.43 =
A new Journal entry is added and scheduled.

= 2.77.42 =
The Journal verdicts are made more critical. Unedited entries update on their own.

= 2.77.41 =
The move to the ESV is complete for the articles. Unedited pages update on their own.

= 2.77.40 =
Two more articles move to the ESV. Unedited pages update on their own.

= 2.77.39 =
A new Journal entry is added and scheduled.

= 2.77.38 =
Two more articles move to the ESV. Unedited pages update on their own.

= 2.77.37 =
Four articles gain sections answering common replies, and two move to the ESV. Unedited pages update on their own.

= 2.77.36 =
A new Journal entry is added and scheduled.

= 2.77.35 =
Two more articles move to the ESV. Unedited pages update on their own.

= 2.77.34 =
Upload the whole theme folder. Nothing else to do.

= 2.77.33 =
Upload the whole theme folder. Nothing else to do.

= 2.77.32 =
Upload the whole theme folder. Nothing else to do.

= 2.77.31 =
Upload the whole theme folder. Nothing else to do.

= 2.77.30 =
Upload the whole theme folder. Nothing else to do.

= 2.77.29 =
Upload the whole theme folder. Nothing else to do.

= 2.77.28 =
Upload the whole theme folder. Nothing else to do.

= 2.77.27 =
Upload the whole theme folder. Nothing else to do.

= 2.77.26 =
Upload the whole theme folder, then run Install or update under Theme Options, Content. Three Journal entries arrive on their dates, and edited texts are offered beside your own.

= 2.77.25 =
Upload the whole theme folder. Nothing else to do.

= 2.77.24 =
Upload the whole theme folder. Nothing else to do.

= 2.77.23 =
Upload the whole theme folder. Nothing else to do; the three new Journal tab settings start with everything on.

= 2.77.22 =
Two more articles move to the ESV. Unedited pages update on their own.

= 2.77.21 =
Ten Journal entries gain a closing verdict. Unedited entries update on their own.

= 2.77.20 =
The Journal shows every entry again; tick "Featured" on four entries to show the featured block.

= 2.77.19 =
Upload the whole theme folder. Five articles change their English quotations from the King James Version to the English Standard Version; nothing else needs doing.

= 2.77.18 =
Upload the whole theme folder. Four pages change their English quotations from the King James Version to the English Standard Version; nothing else needs doing.

= 2.77.17 =
Upload the whole theme folder. Six articles change their English quotations from the King James Version to the English Standard Version; nothing else needs doing.

= 2.77.16 =
Upload the whole theme folder. Seven articles change their English quotations from the King James Version to the English Standard Version; nothing else needs doing.

= 2.77.15 =
Upload the whole theme folder. On a site in a subfolder, also put a copy of assets/images/favicon.ico in the domain root folder (or, with a Site Icon set, that icon converted to an ICO file named favicon.ico); otherwise nothing to do.

= 2.77.14 =
Upload the whole theme folder. Nothing else needs doing.

= 2.77.13 =
Upload the whole theme folder. Open one admin page so the error pages are written again with the icon.

= 2.77.12 =
Upload the whole theme folder. Nothing else needs doing. Search Console may report the Study guide's questions as missing answers; the owner keeps them on purpose.

= 2.77.11 =
Upload the whole theme folder. Nothing else needs doing. Search Console's FAQ error on the Study guide clears once Google reads the page again.

= 2.77.10 =
Upload the whole theme folder. Key takeaways and "Last reviewed" are written on an article's screen. If something outside the site reads the user list through the REST API, switch "Hide the user list" off under Security.

= 2.77.9 =
Documentation only. Nothing needs doing.

= 2.77.8 =
Upload with hidden files shown, so the new .htaccess files go up.

= 2.75.0 =
Theme Options has a new layout; every setting keeps its value. A fresh install no longer shows the AI Visibility footer badge.
