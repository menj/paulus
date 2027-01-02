# Upgrading Paulus

How to move a live site to a new version, and what each update does and does not change. Read the section for every version between the one installed and the one you are installing.

## The routine for every update

1. Back up the database. The structure sync writes to posts, post meta, term meta and options.
2. Upload the new zip under Appearance, Themes, Add New, and choose "Replace current with uploaded". Zips are named `paulus-<version>.zip`, with dots in the version.
3. Open any page as an administrator. The structure sync runs once when the manifest's `content_version` differs from the one recorded on the site; a release that leaves it alone runs no sync. Appearance, Theme Options, Content shows both versions afterwards; they should match.
4. Clear every page cache (plugin, server and CDN).

To update over FTP instead:

1. Switch Maintenance mode on (Theme Options, Maintenance), and turn on hidden files in the FTP program (in FileZilla: Server, Force showing hidden files), so the `.htaccess` files go up.
2. Upload the new `paulus` folder into `wp-content/themes/` as `paulus-new`.
3. Rename the live folder to `paulus-old` and at once `paulus-new` to `paulus`, with Appearance, Themes closed, at a quiet hour. A page asked for between the two renames finds no theme, and that screen switches the site to another theme if it finds the folder missing.
4. Open any page as an administrator and check the site. If WordPress switched to another theme during the renames, activate Paulus again under Appearance, Themes; while another theme runs, end maintenance by deleting the file `.paulus-maintenance` in the site's folder over FTP.
5. Switch Maintenance mode off and delete `paulus-old`.

An upload straight into the live folder works under Maintenance mode. The theme's own check covers only the PHP files in `inc/`, so keep maintenance on until the last file is up.

Never upload WordPress core to a live folder without `wp-config.php` in place. The installer answers anyone in that state.

## What the sync changes, and what it leaves alone

The sync writes the theme's text and settings only where the site still holds something the theme shipped. Anything edited by hand stays as it is.

| Field | Updated when |
| --- | --- |
| Article and page body | It still matches a shipped version (`prior_hashes` in the manifest, or the hash recorded at install) |
| Title, excerpt | Each still matches what the site last received for it |
| Search title, meta description | The field is empty or still holds a value the theme shipped (`prior_meta` in the manifest) |
| Section search title and description | As above, on the section's term meta |
| Front-page meta description option | The saved option still holds an earlier shipped default |
| Category, menu order, page template | Each still matches what the site last received |
| Featured image | It is one the theme installed; an image set by hand is kept |

To find which of your pages kept hand-edited text, compare them with the `content` of the files in `content/articles/` (JSON from 2.62.38).

## Templates customised in the Site Editor

WordPress stores a template edited in the Site Editor in the database, and from then on ignores the theme's template file. An update to that template in the theme never reaches the site. If you have customised any of these, reset them (Appearance, Editor, Templates, the template's menu, "Reset") or apply the change by hand:

| Template | Changed in | Change |
| --- | --- | --- |
| Single | 2.26.5 | `[paulus_series_nav]` removed from below the text |
| 404 | 2.32.0 | Heading and first paragraph replaced by `[paulus_404_quip]` and a plain paragraph |
| Front page | 2.78.0 | `[paulus_front_part part="the-man"]`, `[paulus_tablets]` and `[paulus_front_part part="the-witnesses"]` take the place of the three sections wrapped in `[paulus_story]` (2.77.7); the answers, the Islamic dilemma and the book follow without a wrapper, and the main group uses the default layout |

## Notes by version

### 2.77.161 to 2.78.0

- Upload the whole theme folder. `content_version` stays at 2.77.161, so no sync runs and no article or page changes.
- The hero's introduction changes only if the one in Theme Options, Front page was never saved.
- The front page is new. A front-page template saved in the Site Editor keeps the old sections under the new hero: reset it under Appearance, Editor, Templates, Front Page.
- Clear every page cache, since the front page loads a new stylesheet and script.
- Custom CSS aimed at `.paulus-hero` no longer matches; the hero's classes begin `.pf-hero`.

### 2.77.160 to 2.77.161

- Upload the whole theme folder. `content_version` is 2.77.161, so the sync updates the Privacy Policy. A policy you have edited is kept, so copy the "Advertisements" section into it by hand.
- The section names Google alone. If your AdSense account lets other advertising networks serve ads, name them there and link to their sites.

### 2.77.159 to 2.77.160

- Upload the whole theme folder, then open the dashboard once. With Rank Math active, this turns on its sitemap setting for Journal entries; `/paulus_journal-sitemap.xml` then lists them. The theme does this once only, so you can switch the setting off in Rank Math afterwards.
- `content_version` is 2.77.160, so the sync updates one text.

### 2.77.158 to 2.77.159

- Upload the whole theme folder. `content_version` is 2.77.159, so the sync adds one Journal entry and updates two entries.

### 2.77.157 to 2.77.158

- Upload the whole theme folder. `content_version` is 2.77.158, so the sync updates 55 texts. A text you have edited by hand is kept and needs its years marked by hand.

### 2.77.156 to 2.77.157

- Upload the whole theme folder. `content_version` is 2.77.157, so the sync reorders some chapters and updates 58 texts. A text you have edited by hand is kept, so it keeps its old opening; restore the shipped text in the dashboard to take the new one.
- The front page introduction changes only if the one in Theme Options, Front page was never saved.

### 2.77.155 to 2.77.156

- Upload the whole theme folder, `.htaccess` files included (some FTP programs hide them). Afterwards `/wp-content/themes/paulus/content/manifest.json` must answer 403. On Nginx, add `content` to the folder line given in README.

### 2.77.154 to 2.77.155

- Upload the whole theme folder. `content_version` is 2.77.155, so the sync renames one page in place, from `/pauls-missionary-journeys/` to `/missionary-journeys-of-paul/`, and updates the texts that link to it. With Rank Math active the old address answers with a 301. Change any menu item or custom link that names the old address by hand, and submit the sitemap again in Search Console.

### 2.77.153 to 2.77.154

- Upload the whole theme folder. `content_version` is 2.77.154, so the sync updates six Journal entries.

### 2.77.152 to 2.77.153

- Upload the whole theme folder. `content_version` is 2.77.153, so the sync adds one Journal entry and updates five entries and articles.

### 2.77.151 to 2.77.152

- Upload the whole theme folder. `content_version` is 2.77.152, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.150 to 2.77.151

- Upload the whole theme folder. `content_version` is 2.77.151, so the sync updates two articles.
- If 2.77.150 was uploaded, delete `assets/images/church/paul-icon-gold-ground.avif` from the server.

### 2.77.149 to 2.77.150

- Upload the whole theme folder. `content_version` is 2.77.150, so the sync updates one article.

### 2.77.148 to 2.77.149

- Upload the whole theme folder. `content_version` is 2.77.149, so the sync updates three articles.

### 2.77.147 to 2.77.148

- Upload the whole theme folder. `content_version` is 2.77.148, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.146 to 2.77.147

- Upload the whole theme folder. `content_version` is 2.77.147, so the sync updates 18 entries and articles. "The purse: the collection for Islamicjerusalem" is retitled "The purse: the collection for Jerusalem"; its address does not change.

### 2.77.145 to 2.77.146

- Upload the whole theme folder. `content_version` is 2.77.146, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.144 to 2.77.145

- Upload the whole theme folder. `content_version` is 2.77.145, so the sync adds one Journal entry and updates five entries and articles.

### 2.77.143 to 2.77.144

- Upload the whole theme folder. `content_version` is 2.77.144, so the sync adds one Journal entry and updates six entries and articles.

### 2.77.142 to 2.77.143

- Upload the whole theme folder. `content_version` is 2.77.143, so the sync adds one Journal entry and updates five entries and articles.

### 2.77.141 to 2.77.142

- Upload the whole theme folder. `content_version` is 2.77.142, so the sync adds one Journal entry and updates five entries and articles.

### 2.77.140 to 2.77.141

- Upload the whole theme folder. `content_version` is 2.77.141, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.139 to 2.77.140

- Upload the whole theme folder. `content_version` is 2.77.140, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.138 to 2.77.139

- Upload the whole theme folder. `content_version` is 2.77.139, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.137 to 2.77.138

- Upload the whole theme folder. `content_version` is 2.77.138, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.136 to 2.77.137

- Upload the whole theme folder. `content_version` is 2.77.137, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.135 to 2.77.136

- Upload the whole theme folder. `content_version` is 2.77.136, so the sync adds one Journal entry and updates eight entries and articles.

### 2.77.134 to 2.77.135

- Upload the whole theme folder. No text changes, so there is no sync. Clear the page cache so that the pen marks appear.
- To leave the marks out, switch them off in Theme Options, Reading.

### 2.77.133 to 2.77.134

- Upload the whole theme folder. `content_version` is 2.77.134, so the sync adds one Journal entry and updates three entries and articles.

### 2.77.132 to 2.77.133

- Upload the whole theme folder. `content_version` is 2.77.133, so the sync adds one Journal entry and updates three entries and articles.

### 2.77.131 to 2.77.132

- Upload the whole theme folder. `content_version` is 2.77.132, so the sync adds one Journal entry and updates four entries and articles.

### 2.77.130 to 2.77.131

- Upload the whole theme folder: the release adds ten image files. `content_version` is 2.77.131, so the sync updates two articles.

### 2.77.129 to 2.77.130

- Upload the whole theme folder. `content_version` is 2.77.130, so the sync adds one Journal entry and updates two articles.

### 2.77.128 to 2.77.129

- Upload the whole theme folder. `content_version` is 2.77.129, so the sync adds one Journal entry and updates four articles.

### 2.77.127 to 2.77.128

- Upload the whole theme folder. `content_version` is 2.77.128, so the sync adds one Journal entry and updates one article.

### 2.77.126 to 2.77.127

- Upload the whole theme folder. `content_version` is 2.77.127, so the sync adds one Journal entry and updates two articles.

### 2.77.125 to 2.77.126

- Upload the whole theme folder. `content_version` is 2.77.126, so the sync adds one Journal entry and updates one article.

### 2.77.124 to 2.77.125

- Upload the whole theme folder. `content_version` is 2.77.125, so the sync updates 17 texts. No new entry is added.

### 2.77.123 to 2.77.124

- Upload the whole theme folder. `content_version` is 2.77.124, so the sync adds one Journal entry and updates two others.

### 2.77.122 to 2.77.123

- Upload the whole theme folder. `content_version` is 2.77.123, so the sync adds one Journal entry and updates one article.

### 2.77.121 to 2.77.122

- Upload the whole theme folder. `content_version` is 2.77.122, so the sync adds one Journal entry and updates one article.

### 2.77.120 to 2.77.121

- Upload the whole theme folder. `content_version` is 2.77.121, so the sync adds one Journal entry and updates another.

### 2.77.119 to 2.77.120

- Upload the whole theme folder. `content_version` is 2.77.120, so the sync adds one Journal entry and updates one article.

### 2.77.118 to 2.77.119

- Upload the whole theme folder. `content_version` is 2.77.119, so the sync adds one Journal entry and updates two texts.

### 2.77.117 to 2.77.118

- Upload the whole theme folder. No text changes, so there is no sync. Clear the page cache so that the pullquotes and their stylesheet appear.
- To leave the automatic pullquotes out, switch them off in Theme Options, Reading.

### 2.77.116 to 2.77.117

- Upload the whole theme folder. `content_version` is 2.77.117, so the sync adds one Journal entry and updates one article.

### 2.77.115 to 2.77.116

- Upload the whole theme folder. `content_version` is 2.77.116, so the sync updates four texts.
- Copy `inc/data/network-links.json` to the sister themes that carry it: the file is kept the same in all of them.

### 2.77.114 to 2.77.115

- Upload the whole theme folder. `content_version` is 2.77.115, so the sync updates two texts. Nothing else changes.

### 2.77.113 to 2.77.114

- Upload the whole theme folder. `content_version` is 2.77.114, so the sync updates 23 texts. Nothing else changes.

### 2.77.112 to 2.77.113

- Upload the whole theme folder. `content_version` is 2.77.113, so the sync updates one Journal entry and four other articles. `assets/css/theme.css` gains the rules for flow diagrams.

### 2.77.111 to 2.77.112

- Upload the whole theme folder. `content_version` is 2.77.112, so the sync updates one Journal entry. Nothing else changes.

### 2.77.110 to 2.77.111

- Upload the whole theme folder. `content_version` is 2.77.111, so the sync updates 48 articles, pages and Journal entries. An article edited on the site is left as it is, so check any such article for the old translation of the Qurʾān.

### 2.77.109 to 2.77.110

- Upload the whole theme folder. `content_version` is 2.77.110, so the sync updates two Journal entries and five chapters. Nothing else changes.

### 2.77.108 to 2.77.109

- Upload the whole theme folder. `content_version` is 2.77.109, so the sync adds one Journal entry and updates one chapter. Nothing else changes.

### 2.77.107 to 2.77.108

- Upload the whole theme folder. `content_version` is 2.77.108, so the sync adds one Journal entry. Nothing else changes.

### 2.77.106 to 2.77.107

- Upload the whole theme folder. `content_version` is 2.77.107, so the sync adds one Journal entry. Nothing else changes.

### 2.77.105 to 2.77.106

- Upload the whole theme folder. `content_version` is 2.77.106, so the sync adds one Journal entry and updates one chapter and one Journal entry. Nothing else changes.

### 2.77.104 to 2.77.105

- Upload the whole theme folder. `content_version` is 2.77.105, so the sync updates five pages (the chapters named in CHANGELOG.md). Nothing else changes.

### 2.77.103 to 2.77.104

- Upload the whole theme folder. `content_version` is 2.77.104, so the sync adds the Journal entry "Sam Shamoun on Paul, checked" (dated 2026-12-26). Nothing else changes.

### 2.77.102 to 2.77.103

- Upload the whole theme folder. `content_version` is 2.77.103, so the sync adds the Journal entry "Four guesses about Paul's wife" (dated 2026-12-25). The page "Was Paul married?" is updated by the same sync. Nothing else changes.

### 2.77.101 to 2.77.102

- Upload the whole theme folder. `content_version` stays at 2.77.101, so the sync does not run. Long Journal entries fold from the first page view; to switch the fold off or to change it, see Appearance, Read More. If the standalone Read More plugin is active, the theme switches it off and copies its settings once (not its post types: the fold is for the Journal only); its files stay where they are and can be deleted when you are content. Clear any page cache. Check a long entry on a phone and on a dark colour scheme.

### 2.77.100 to 2.77.101

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.101 and the Journal entry "Is Simon Magus Paul?" is added, held as scheduled and published on 18 December 2026 at 09:00 (this relies on WordPress's scheduler running: a visit to the site on or after the day). Check its paraphrases and references against print.

### 2.77.99 to 2.77.100

- Upload the whole theme folder. `content_version` stays at 2.77.96, so the sync does not run. Keep Rank Math, Redirections on: it is now the only thing that redirects. If it is off, the renamed and superseded addresses, the old image addresses, `/?s=` searches, `?author=N` and `/?j=N` are no longer redirected. Turn the module on and load one old address once to have the theme write its rule.

### 2.77.98 to 2.77.99

- Upload the whole theme folder. `content_version` stays at 2.77.96, so the sync does not run. The Abstract box is on from the first page view; to switch it off, see Settings, Abstract Box, Advanced. If the Abstract Box plugin is active, the theme switches it off and copies its settings once; the plugin's files stay where they are and can be deleted when you are content. Clear any page cache.

### 2.77.97 to 2.77.98

- Upload the whole theme folder. `content_version` stays at 2.77.96, so the sync does not run. Clear any page cache.

### 2.77.96 to 2.77.97

- Upload the whole theme folder. `content_version` stays at 2.77.96, so the sync does not run. Lists of Bible references and "First Corinthians" forms now link; clear any page cache.

### 2.77.95 to 2.77.96

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.96 and the Journal entries "Does Paul call Satan a god?" and "Would Satan send Paul to preach Jesus?" are created, once.

### 2.77.94 to 2.77.95

- Upload the whole theme folder. `content_version` stays at 2.77.94, so the sync does not run. Bible references link to The Bible Exposed from the first page view; to switch them off, or to point them at another address, use Theme Options, Contextual links. A page cache needs clearing so that cached pages show the links.

### 2.77.93 to 2.77.94

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.94 and the chapter "Modern voices, from al-Kairanawī to Shabbir Akhtar" takes its corrected notes. A copy edited by hand is left alone.

### 2.77.92 to 2.77.93

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.93 and the chapter "Modern voices, from al-Kairanawī to Shabbir Akhtar" takes its new section. A copy of that chapter edited by hand is left alone.

### 2.77.91 to 2.77.92

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.92 and the Journal entry "What no eye has seen" is created, once.

### 2.77.90 to 2.77.91

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.91 and the Journal entry "The ransom hadith in Muslim" is created, once.

### 2.77.89 to 2.77.90

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.90 and the Journal entry "Early sources that skip the cross" is created, once.

### 2.77.88 to 2.77.89

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.89 and the Journal entry "Did Luke leave out the ransom?" is created, once.

### 2.77.87 to 2.77.88

- Upload the whole theme folder. `content_version` stays at 2.77.87, so the sync does not run. Clear any page cache so the new print rules are served.

### 2.77.86 to 2.77.87

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.87 and the Journal entry "The scapegoat was not sacrificed" is created, once.

### 2.77.85 to 2.77.86

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.86 and the Journal entry "Did ʿĪsā make all foods clean?" is created, once.

### 2.77.84 to 2.77.85

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.85 and the Journal entry "Idol meat: Paul against Jerusalem" is created, once.

### 2.77.83 to 2.77.84

- Upload the whole theme folder. `content_version` stays at 2.77.83, so the sync does not run. The theme still requires PHP 8.4 or later.

### 2.77.82 to 2.77.83

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.83 and the Journal entries "Was Paul a henotheist?" and "Dying gods before the cross" are created, once.

### 2.77.81 to 2.77.82

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.82 and the Journal entry "Forgiveness without a sacrifice" is created, once.

### 2.77.80 to 2.77.81

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.81 and "Seven doctrines: God and the cross" gains a verse at the end of its second section. A text you edited by hand is left alone.

### 2.77.79 to 2.77.80

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.80 and three CE marks go from the Dale B. Martin text. A text you edited by hand is left alone.

### 2.77.78 to 2.77.79

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.79 and one picture caption on "Was Paul married?" is corrected. A text you edited by hand is left alone.

### 2.77.77 to 2.77.78

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.78 and twelve texts lose the CE after their years. A text you edited by hand is left alone; remove the CE there yourself if you want it gone. Clear the page cache afterwards.

### 2.77.76 to 2.77.77

- Upload the whole theme folder and clear the page cache. The book page's structured data fills in from the Book fields under Theme Options; check Edition, First published and the catalogue subjects there, since they now appear in it. Test `/the-book/` in Google's Rich Results Test.

### 2.77.75 to 2.77.76

- Upload the whole theme folder and open the admin once, so the theme rewrites the Apache block for the gambling addresses. Nothing else to do.

### 2.77.74 to 2.77.75

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.75 and the Journal entry "Did Paul call ʿĪsā God?" is created, once, scheduled for 7 March 2027.

### 2.77.73 to 2.77.74

- Upload the whole theme folder. The theme now looks for development files (`.git`, `tests`, `tools`, `docs`) every hour as well as once after each update. The hourly look runs on WP-Cron, so a host that sets `DISABLE_WP_CRON` in `wp-config.php` must call `wp-cron.php` from a server cron at least hourly, for example `0 * * * * curl -s https://example.org/wp-cron.php`. Without it the files are still removed once after each update.
- If a file cannot be removed, the error log carries one line a day saying how many are left. Delete them by FTP.

### 2.77.72 to 2.77.73

- Upload the whole theme folder. With Rank Math's Redirections module on, the fixed redirects (renamed, superseded, old images, old category addresses) appear under Rank Math, Redirections as they are first requested; searches and author addresses are answered by Rank Math too but are not listed as rules. Open the admin once so the theme writes the new Apache block for the gambling addresses into `.htaccess`; on Nginx the theme's PHP answers the same addresses with 410. Add `define( 'PAULUS_NO_RM_REDIRECTS', true );` to `wp-config.php` to keep the redirects out of Rank Math.
- A rule the theme wrote cannot be removed from Rank Math for good while the theme still has the redirect. Remove the cause (an entry's `was_slug` in `content/manifest.json`) instead.

### 2.77.71 to 2.77.72

- Upload the whole theme folder. Nothing else to do. If an earlier upload left `.git`, `tests` or `tools` in the theme folder, the weekly clean-up or this release's follow-up removes them; deleting them by hand is faster.

### 2.77.70 to 2.77.71

- Upload the whole theme folder and open any page: `content_version` moves to 2.77.71. The sync gives seven chapters their further reading panel and four glossary entries their link. A chapter or glossary you edited by hand keeps your text; add the links by hand there if you want them. Clear the page cache afterwards.

### 2.77.69 to 2.77.70

- Upload the whole theme folder and open any page, as a visitor or an administrator: every article and Journal entry is given its tags on that request. Tags you chose yourself are kept. Clear the page cache afterwards.

### 2.77.68 to 2.77.69

- Upload the whole theme folder. Nothing else to do: pages lose the end mark at once.

### 2.77.67 to 2.77.68

- Upload 2.77.68 in place of 2.77.67, which put the site behind its maintenance page. Back up the database first. `content_version` stays at 2.77.65.

### 2.77.66 to 2.77.67

- Back up the database, then upload the whole theme folder. `content_version` stays at 2.77.65.
- Forms, shortcodes, blocks, hreflang tags and every saved setting keep working: stored names are unchanged.
- Two things change for anyone who customised the old forms: the forms' CSS classes are now `paulus-form-*` (and the wrapper `.paulus-form`), and a script that listened for the form events (`wpcf7submit`, `wpcf7mailsent` and the rest) must listen for `paulusFormsubmit`, `paulusFormmailsent` and so on. Hooks written for the old plugin (`wpcf7_*`) are now `paulus_form_*`.
- A scheduled citation purge is re-registered under its new name; the old one is harmless and expires with the next cron clean-up.
- The Citation, End mark, Hreflang and Forms admin addresses are now `?page=paulus-cite`, `paulus-mark`, `paulus-hreflang` and `paulus-form`; a bookmark of the old address needs updating.

### 2.77.65 to 2.77.66

- Upload the whole theme folder. Nothing else to do: the end mark moves to the end of the last paragraph of the text, ahead of the questions section.

### 2.77.64 to 2.77.65

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.65 and the Privacy Policy's search description changes (a description you typed by hand is kept).
- The Endmark mark is the cameo on every site from 2.77.57, as before; the one-time step that also added posts and Journal entries to a saved type list is gone, so a list you saved is used as it is. Add Journal entries on the Endmark screen if you want the mark on them.
- CitePress analytics now honour Do Not Track. With "require consent" on, nothing is recorded unless the theme's consent API or a recognised consent cookie says yes: a site that required consent but had no consent plugin used to record by default and now records nothing.
- A plugin on the list is switched off only if the theme's copy of it is whole. After an interrupted upload the plugin stays on until the upload is complete.

### 2.77.63 to 2.77.64

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.64 and the Journal entry "Who was lying at Antioch?" is created, once.

### 2.77.62 to 2.77.63

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.63 and the Privacy Policy takes its new section. A policy you have edited is kept, so copy the "Previews from Wikipedia" section into it. The one exception is a draft that still holds WordPress's own placeholder text (it contains `privacy-policy-tutorial`), which the theme replaces.

### 2.77.61 to 2.77.62

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.62 and the Journal entry "The three wishes" is created, once.

### 2.77.60 to 2.77.61

- Upload the whole theme folder. `content_version` stays at 2.77.60.
- Wikipedia Preview is built into the theme and switched off as a plugin on the first admin page. Nothing is copied or deleted. To keep the plugin, remove `wikipedia-preview/wikipediapreview.php` from the `paulus_retired_plugins` list with the filter.
- The cards load from Wikipedia in the reader's browser. The Privacy Policy says so from 2.77.63.

### 2.77.59 to 2.77.60

- Upload the whole theme folder, then run Install or update under Theme Options, Content: `content_version` moves to 2.77.60 and the Glossary page takes its 48 new entries (an edited Glossary page is offered, not overwritten).
- The tags are revised on the first page request. An item whose tags you changed keeps your tags.

### 2.77.58 to 2.77.59

- Upload the whole theme folder. `content_version` stays at 2.77.49. On the first page request the theme gives every article and Journal entry its tags. Tags you chose yourself are kept, and the theme changes an item only while it holds the tags the theme last gave it.
- Tags used by one item only are set to `noindex`, so thin tag pages stay out of search results. They enter the index once a second item shares the tag.
- Check Settings, Permalinks once, so the tag address (`/tag/damascus-road/`) is registered.

### 2.77.57 to 2.77.58

- The theme now requires PHP 8.4 or later. Check the PHP version under Tools, Site Health, Info, Server before you upload the theme, and switch the host to 8.4 first. `content_version` stays at 2.77.49.

### 2.77.56 to 2.77.57

- Upload the whole theme folder. `content_version` stays at 2.77.49.
- The Endmark screen no longer offers a symbol, image or size. The mark is always the cameo of Paul. Placement, exclusions and the other controls are unchanged.

### 2.77.55 to 2.77.56

- Upload the whole theme folder. `content_version` stays at 2.77.49.
- On the first page view, every site switches its Endmark to the cameo of Paul, replacing any symbol or image set before. From 2.77.57 the mark cannot be changed on the Endmark screen.

### 2.77.54 to 2.77.55

- Upload the whole theme folder. `content_version` stays at 2.77.49.
- On the first page view, a site whose Endmark symbol is still the plain `∎` switches to the theme's end mark image, on posts and Journal entries. The mark could be changed afterwards; from 2.77.57 it cannot.

### 2.77.53 to 2.77.54

- Upload the whole theme folder, after a database backup. `content_version` stays at 2.77.49.
- WP Consent API is built into the theme. It has no settings and stores nothing in the database; its cookies (one per consent category, and the consented services) are set in the browser only when a consent plugin records a reader's choice. The API exists from the time the theme loads, which is after `plugins_loaded`, so a plugin that calls `wp_has_consent()` on `plugins_loaded` itself finds it missing; call it on `init` or later. The theme switches the plugin off on the first admin page.
- The theme also switches off WPS Hide Login, Unlist Posts & Pages and Pretty Search Permalinks. Their settings keep their names. Nothing is deleted.
- To keep any of them as plugins, remove its file from the `paulus_retired_plugins` list with the filter.

### 2.77.52 to 2.77.53

- Upload the whole theme folder, after a database backup. `content_version` stays at 2.77.49.
- Contact Form 7 is built into the theme. Forms and settings keep their names, so nothing is copied. On the first admin page the theme switches the plugin off; nothing is deleted. Deleting the plugin afterwards is safe, because the theme defines `WPCF7_VERSION` and the plugin's uninstall then keeps the data.
- The built-in copy does not receive the plugin's updates. Replace `inc/cf7/` to update it.
- To keep the plugin as a plugin, remove `contact-form-7/wp-contact-form-7.php` from the `paulus_retired_plugins` list with the filter.

### 2.77.51 to 2.77.52

- Upload the whole theme folder. `content_version` stays at 2.77.49, so the structure sync does not run. Take a database backup first: Endmark's per-post switch is renamed in one query.
- Endmark and HrefMaster are built into the theme. On the first page view without the plugin loaded, each one's settings are copied under the theme's own names (`paulus_endmark*`, `paulus_hreflang_*`); on the first admin page the theme switches both plugins off. Nothing is deleted. Endmark's per-post "no endmark" switch moves to `_paulus_endmark_disable`. HrefMaster's tags are post and term meta that keep their names. The settings screens are Settings, Endmark and the HrefMaster menu. Once you have looked at them, it is safe to delete the plugins: their uninstall removes only the old option names.
- HrefMaster adds `<link rel="alternate" hreflang>` tags only to the content types selected on its Dashboard tab, so a single-language site with none selected prints none.
- To keep either plugin as a plugin, remove `endmark/endmark.php` or `hrefmaster/hrefmaster.php` from the `paulus_retired_plugins` list with the filter.

### 2.77.50 to 2.77.51

- Upload the whole theme folder. `content_version` stays at 2.77.49, so the structure sync does not run.
- CitePress is built into the theme (`inc/citepress.php`, `inc/citepress/`). On the first page view without the plugin loaded, its settings option is copied to `paulus_citepress` and its analytics table is renamed `{prefix}paulus_citepress_analytics`; on the first admin page the theme switches the plugin off. Take a database backup first, because the table is renamed. Nothing is deleted: the plugin stays in the Plugins list, deactivated. Once you have looked at the CitePress menu (settings and Analytics), it is safe to delete the plugin: its uninstall removes only the old names.
- The citation box, the `[cite]` and `[cite_bibliography]` shortcodes and the Citation Box block keep working. The theme prints its own Open Graph tags and JSON-LD, so CitePress now prints only the Google Scholar tags; its JSON-LD and Open Graph switches change nothing.
- To keep the plugin as a plugin, remove `citepress/citepress.php` from the list with the `paulus_retired_plugins` filter, as for Auto Justify Content in the note below. The theme then does nothing while the plugin is loaded, and the data it copied is not read again by the plugin.

### 2.77.49 to 2.77.50

- Upload the whole theme folder. `content_version` stays at 2.77.49, so the structure sync does not run.
- Auto Justify Content is built into the theme. On the first page view the plugin's options (`ajc_*`) are copied into Theme Options, Justify, and on the first admin page the theme switches the plugin off and says so in a notice. Nothing is deleted: the plugin stays in the Plugins list, deactivated, and you can delete it once you have looked at the Justify tab. A site that never used the plugin gets its defaults: justified text on articles and Journal entries, with hyphenation.
- To keep the plugin as a plugin, filter it out of the list: `add_filter( 'paulus_retired_plugins', function ( $list ) { unset( $list['auto-justify-content/auto-justify-content.php'] ); return $list; } );`. The theme then does nothing while the plugin's class exists.
- A plugin that is network-active or must-use cannot be switched off by the theme, and the notice says so.

### 2.77.33 to 2.77.34

Upload the whole theme folder. Nothing else to do.

### 2.77.32 to 2.77.33

Upload the whole theme folder. Nothing else to do.

### 2.77.31 to 2.77.32

Upload the whole theme folder. Nothing else to do. Only a test file changed.

### 2.77.30 to 2.77.31

Upload the whole theme folder. Nothing else to do. Only a site that runs the Unlist Posts plugin is affected, and only once a pair is added to the empty `supersedes` map.

### 2.77.29 to 2.77.30

Upload the whole theme folder. Nothing else to do. The `supersedes` map is still empty. Only a site that runs the Unlist Posts plugin is affected, and only once a pair is added.

### 2.77.28 to 2.77.29

Upload the whole theme folder. Nothing else to do. The `supersedes` map is still empty. When a pair is added, the old item is retired only if its text is still one the theme shipped.

### 2.77.27 to 2.77.28

Upload the whole theme folder. Nothing else to do. The manifest's `supersedes` map is empty, so nothing is redirected, hidden or trashed yet. When a pair is added, the old item moves to the Trash only if you did not edit it, and its address keeps redirecting. To switch it all off, add `define( 'PAULUS_DISABLE_SUPERSEDE', true );` to `wp-config.php`.

### 2.77.26 to 2.77.27

Upload the whole theme folder. Nothing else to do. Only a developer script changed.

### 2.77.25 to 2.77.26

Upload the whole theme folder, then run Install or update under Theme Options, Content (the automatic sync does it on the first visit because `content_version` changed to 2.77.26). The corrected article text reaches pages you have not edited; for a page you edited, the installer offers the theme's text beside yours. The three new Journal entries are created once each and dated 3, 10 and 17 January 2027. Citations to modern works in those entries, now listed on the Sources page (Metzger, Lieu, Harnack, von Campenhausen, Attridge) need a human check against the books.

### 2.77.24 to 2.77.25

Upload the whole theme folder. No setting changes. WCAG 2.2 AA register (scratch WordPress, `WP_DEBUG` on with an empty log; axe-core with wcag2a, wcag2aa, wcag21a, wcag21aa, wcag22aa and best-practice tags at 1280 and 375 px on 12 templates and the open search panel and menu; keyboard walk, 320 px reflow, text-spacing override):

| Id | Severity | WCAG | Component | Finding | Status |
|---|---|---|---|---|---|
| PA-01 | Major | 3.1.2 | Article content | Inline Arabic and Greek words without `lang` | Fixed in `inc/script-lang.php` |
| PA-02 | Minor | 1.3.1 | wp-login.php | No `main` landmark in core's login markup | Manual review, core markup |

Everything else passed: no axe violations on the front end, no hidden focus, no reflow overflow at 320 px, `prefers-reduced-motion` honoured. Manual review still open: a screen-reader pass over the lead and list tabs, the lightbox and the PDF export. The code audit found no state-changing handler without nonce and capability check and no remote assets. Licences are in `LICENSES.md`. Folder name: nothing in the code assumes `paulus`; none renamed.

### 2.77.23 to 2.77.24

Upload the whole theme folder. The new file is `assets/css/mobile-first.css`. Nothing else to do. Audit: scratch WordPress with seeded long titles, URLs, a wide table, code, an embed, a gallery and comments; Playwright at 320, 360, 375, 390, 414, 480, 768, 1024 and 1280 px over 14 page types, axe-core 4.

| Id | Severity | Risk of fix | Finding | Status |
|---|---|---|---|---|
| MF-01 | High | Low | A long word in a hero title, standfirst, chapter title, excerpt or snippet widened the page (scrollWidth 937 to 2515) on four page types, at every width | Fixed |
| MF-02 | High | Medium | Bare tables and `pre` in pages and posts overflowed and had no keyboard scroll (`scrollable-region-focusable`) | Fixed (wrapper filter and CSS) |
| MF-03 | Medium | Low | 73 targets under 24 px at 375 px (timeline links, contents list, footnotes, heading anchors) | 38 left (skip link, core markup, inline links) |
| MF-04 | Low | Low | Footnote text at 15.2 px | Kept at 15 px minimum, flagged |
| MF-05 | Low | Medium | Kickers, labels and colophon at 12 to 13.6 px | Manual review, design choice |
| MF-06 | Low | Medium | Chronology page layout shift 0.075 at 375 px | Manual review |
| MF-07 | Info | None | Header tools row at 320 px fits (portrait, search, menu); no change needed | Verified |

Overflow count per width before and after: 4 to 0 at every one of the nine widths. axe: `scrollable-region-focusable` gone, nothing new; the login page keeps core's `landmark-one-main` and `region`. Desktop pages grow 5 to 74 px where list links take the 24 px minimum.

Remaining risks: the filter changes the markup of tables in `the_content` (a labelled group wrapper); the `anywhere` wrapping could split an unbroken string in a narrow card. Follow-up: raise the 12 to 13.6 px labels, reserve space on the chronology page.

### 2.77.22 to 2.77.23

Upload the whole theme folder. The new file is `assets/js/lead-list-enter.js`. The Journal tab gains three lead and list settings, all on, with no accent override. Nothing else to do.

### 2.77.18 to 2.77.19

- Upload the whole theme folder. Five articles change their English quotations from the King James Version to the English Standard Version, and `content_version` moves to 2.77.19, so the structure sync runs and refreshes each of them where it still matches a shipped text. Text edited by hand stays. Nothing else changes.

### 2.77.17 to 2.77.18

- Upload the whole theme folder. Four pages change their English quotations from the King James Version to the English Standard Version, and `content_version` moves to 2.77.18, so the structure sync runs and refreshes each of them where it still matches a shipped text. Text edited by hand stays. Nothing else changes.

### 2.77.16 to 2.77.17

- Upload the whole theme folder. Six articles change their English quotations from the King James Version to the English Standard Version, and `content_version` moves to 2.77.17, so the structure sync runs and refreshes each of them where it still matches a shipped text. Text edited by hand stays. Nothing else changes.

### 2.77.15 to 2.77.16

- Upload the whole theme folder. Seven articles change their English quotations from the King James Version to the English Standard Version, and `content_version` moves to 2.77.16, so the structure sync runs and refreshes each of them where it still matches a shipped text. Text edited by hand stays. Nothing else changes.

### 2.77.14 to 2.77.15

- Upload the whole theme folder. Nothing else changes. On a site in a subfolder, put a copy of `assets/images/favicon.ico` in the domain root (or, with a Site Icon set, that icon converted to an ICO file named `favicon.ico`), since browsers ask for `/favicon.ico` there.

### 2.77.13 to 2.77.14

- Upload the whole theme folder. The new files are `inc/lead-list.php`, `assets/css/lead-list.css` and `tests/lead-list-test.php`. `content_version` stays at 2.77.3, so the structure sync does not run.
- (Superseded in 2.77.20: the block is for featured entries only.) The Journal opens with the newest entry large and the next five beside it. It needs no setting. The Journal template is unchanged, so a copy customised in the Site Editor shows it too, as long as it keeps `[paulus_journal_list]`.

### 2.77.12 to 2.77.13

- Upload the whole theme folder. The new files are in `assets/images/`: `favicon.ico`, `favicon.svg`, `favicon-32.png`, `apple-touch-icon.png`, `icon-192.png`, `icon-512.png` and `site.webmanifest`. Open one admin page so the error pages are written again with the icon.
- The installer sets the site icon to the portrait, so most sites keep WordPress's own icon tags. The theme's set covers a site with no site icon. If a `favicon.ico` file sits in the site root, the web server sends it and the theme never answers.

### 2.77.11 to 2.77.12

- Upload the whole theme folder. No file is added or removed, and `content_version` stays at 2.77.3, so the structure sync does not run.
- The Study guide is an FAQPage of its questions again, with its `Quiz`, as 2.77.10 built it. Search Console will report its questions as FAQ items missing their answers once Google reads the page again. The owner keeps the markup for generative, answer and AI search (the decision of 2026-11-03), so leave that report as it is.

### 2.77.10 to 2.77.11

- Upload the whole theme folder. No file is added or removed, and `content_version` stays at 2.77.3, so the structure sync does not run.
- The Study guide is a WebPage again, with its `Quiz`, and no longer an FAQPage. Search Console reported each of its questions as an FAQ item missing its answer; that report clears once Google reads the page again. You can ask for this under URL Inspection.

### 2.77.9 to 2.77.10

- Upload the whole theme folder. The new files are `LICENSE`, `inc/article.php`, `inc/hardening.php`, `assets/css/article.css` and, in a working copy, `tests/article-test.php`. `content_version` stays at 2.77.3, so the structure sync does not run.
- Articles show their dates under the byline at once. Key takeaways and "Last reviewed" show once you fill them in the Key takeaways and review box on an article's screen.
- Theme Options, Reading, has two new switches, both on: Key takeaways, and the one line before the third section. Security has "Hide the user list from visitors", on.
- The REST API's user routes now answer 404 to visitors who are not logged in, and `?author=` addresses go to the About the author page. If a service outside the site reads `/wp-json/wp/v2/users` without logging in, switch the Security option off.
- The theme is now under the GNU General Public License, version 3 or later.

### 2.77.8 to 2.77.9

- Nothing to run. The release adds `SSOT.md` and changes the documents only. `content_version` stays at 2.77.3, so the structure sync does not run.
- As after any version change, the first request removes development files from the theme folder, and the first admin page runs the image housekeeping and rewrites the error pages.

### 2.77.7 to 2.77.8

- **Upload the whole theme folder, the new `.htaccess` in it included** (FTP clients often hide files that begin with a dot; turn on "show hidden files"). On the first page load afterwards the theme removes `.git`, `.claude`, `tests`, `tools` and `docs` from its folder on the server.
- If you run the theme from a git working copy on a live site, add `define( 'PAULUS_KEEP_DOTFILES', true );` to `wp-config.php` first.
- The first admin page writes the "Paulus: deny direct core files" block into the site's `.htaccess`. If a plugin or the host needs one of those files by address, add `define( 'PAULUS_ALLOW_CORE_FILES', true );` to `wp-config.php`; the next admin page within the hour takes the block out.

### 2.77.6 to 2.77.7

- **Upload the whole theme folder.** Nothing to run, and no article changes.
- A front page customised in the Site Editor keeps its own order and shows no step lines. Reset it to take the new order, or wrap each section in `[paulus_story]` by hand.

### 2.77.5 to 2.77.6

- **Upload the whole theme folder.** The first admin page writes the copies of the static error pages into `wp-content/paulus-errors/`.
- If `.htaccess` carries the old `ErrorDocument` lines, which point at the theme's `errors/` folder, replace them with the lines from Theme Options, Content. The old lines still work on a site at the domain root.

### 2.77.0 to 2.77.1

- **Upload the whole theme folder.** Nothing to run.

### 2.76.0 to 2.77.0

- **Upload the whole theme folder.** The new files are `errors/*.html` and `bin/build-error-pages.php`. The first admin page rewrites the error pages in `wp-content` with the new database wording.
- To use the static pages, add the `ErrorDocument` lines from Theme Options, Content, to `.htaccess`.

### 2.75.1 to 2.76.0

- **Upload the whole theme folder.** The new file is `assets/js/unlist-quick-edit.js`.
- The first page load after the update rebuilds the rewrite rules once. Clear caches afterwards so old `?paged=` search addresses are not served from a cache.
- If Reading Progress Bar, Unlist Posts & Pages or Pretty Search Permalinks is active, the theme leaves that feature to the plugin. Deactivate the plugin to use the theme's own.

### 2.69.0 to 2.70.0

- **Upload the whole theme folder.** The new file is `inc/renamed.php`; without it the maintenance page shows until the upload is whole.
- On the first page load as an administrator, the sync renames the 2023 edition to `/appendices/the-first-edition/`. The old address answers with a 301, as do `/site-map/` and the old Ibn Hazm address. Clear caches afterwards.

### 2.65.7 to 2.66.3

- **Upload the whole theme folder.** This release combines the 2.66.x work (the Security tab, the contextual links and sixty new photographs; see below) with the 2.65.x releases of `main`. Read the three notes below, 2.66.1 to 2.66.2, 2.66.0 to 2.66.1 and 2.65.6 to 2.66.0, before updating: the Security tab is on by default and changes how XML-RPC and the REST API answer.
- The articles that gained photographs refresh on the first page load as an administrator, where they still match a shipped text. Clear caches afterwards.

### 2.67.3 to 2.67.4

- Upload the whole theme folder, including the new `inc/watch-report.php` and `assets/css/watch.css`; a partial upload without the first shows the maintenance page until it is there. Nothing in the content changes.
- The panel looks different on the dashboard; no setting is involved.

### 2.67.2 to 2.67.3

- Upload the whole theme folder. Nine pages change their English quotations from the KJV to the ESV; the sync refreshes each where it still matches a shipped text, and hand-edited text stays.

### 2.67.1 to 2.67.2

- Upload the whole theme folder. Ten articles change (seven converted to the ESV, three with corrected captions); the sync refreshes each where it still matches a shipped text, and hand-edited text stays.

### 2.67.0 to 2.67.1

- Upload the whole theme folder. Six articles change their English quotations from the KJV to the ESV; the sync refreshes each where it still matches a shipped text, and hand-edited text stays. Nothing else changes.

### 2.66.8 to 2.67.0

- Upload the whole theme folder. The three new Journal entries are created on the first page load as an administrator after the update; WordPress holds each as scheduled and publishes it on its date, which relies on WordPress's scheduler running (a visit to the site on or after the day). Upload before 8 November 2026 so the first goes out on time.
- The Sources page and "Was Paul a Pharisee or a Sadducee?" refresh where they still match a shipped text; hand-edited text stays.

### 2.66.7 to 2.66.8

- Upload the whole theme folder. The new Journal entry is created on the first page load as an administrator after the update, with its featured image and search title; nothing existing is changed.

### 2.66.6 to 2.66.7

- Upload the whole theme folder: eight articles need the new files in `assets/images/church/`. The sync refreshes them where they still match a shipped text; hand-edited text stays.

### 2.66.5 to 2.66.6

- Upload the whole theme folder: ten articles need the new files in `assets/images/church/`. The sync refreshes them where they still match a shipped text; hand-edited text stays.

### 2.66.4 to 2.66.5

- Upload the whole theme folder: ten articles need the new files in `assets/images/church/`. The sync refreshes them where they still match a shipped text; hand-edited text stays.

### 2.66.3 to 2.66.4

- Upload the whole theme folder: ten articles need the new files in `assets/images/church/`. The sync refreshes them where they still match a shipped text; hand-edited text stays.

### 2.66.1 to 2.66.2

- Upload the whole theme folder: ten more articles need the new files in `assets/images/church/`. The sync refreshes them where they still match a shipped text; hand-edited text stays.

### 2.66.0 to 2.66.1

- **Upload the whole theme folder.** The old `assets/social/*.jpg`, the four PNGs in `assets/images/` and `screenshot.png` are replaced by WebP files, and ten articles gain figures that need the new files in `assets/images/church/`. The sync refreshes the ten articles where they still match a shipped text; hand-edited text stays.
- A site that set its own image address to a `.jpg` link preview or `site-icon.png` of the theme should point to the `.webp` file.

### 2.65.6 to 2.66.0

- **New files** `inc/security.php`, `inc/security-detector.php`, `inc/contextual-links.php` and their `assets/css` and `assets/js` files. Upload the whole theme folder; a partial upload shows the maintenance page until they are there.
- **The Security tab is on by default.** XML-RPC and REST changes from outside a logged-in browser stop at once. If a lock breaks a tool you rely on, `define( 'PAULUS_SECURITY_LOCK', false );` in `wp-config.php` turns the XML-RPC and REST locks off without changing the options.
- After updating, change every administrator password, press "Log out all sessions" and "Revoke all application passwords" on the Security tab, and run the spam scan.

### 2.65.6 to 2.65.7

- **A short passage added to "The measure"**, with a source note to al Faruqi's foreword to *Toward Islamic Anthropology*. An unedited copy refreshes on the first page load as an administrator (or press Install or update under Appearance, Theme Options, Content); hand-edited text stays. Clear caches afterwards.

### 2.65.5 to 2.65.6

- **New featured images** on four pages. They change on the first page load as an administrator (or Install or update under Appearance, Theme Options, Content), on any page whose current featured image is one the theme installed; one you chose by hand is kept. Four new images go into the media library. Clear caches afterwards.

### 2.65.4 to 2.65.5

- **A short addition to each of three articles**: one phrase in two of them and one added sentence in The failed prophet (Tarsus and a persona for every audience; The failed prophet; No prophet between me and ʿĪsā ibn Maryam). Unedited copies refresh on the first page load as an administrator; a copy edited by hand keeps its text. Clear caches afterwards.

### 2.65.3 to 2.65.4

- **Text added to three pages.** Unedited copies of An invitation to the Christian reader, Original sin, Who is Christ? and About the author refresh on the first page load as an administrator (or press Install or update under Appearance, Theme Options, Content). A copy edited by hand keeps its text. Clear caches afterwards.
- **YouTube address.** The About the author page refreshes the same way. On the first admin page load, Theme Options' author YouTube field and the link in the author note change to https://www.youtube.com/@TheMuslimApologist if they still hold an address the theme shipped (`themuslimapologist.online` or `youtube.com/TheMuslimApologist/videos`). If you typed your own address there, it is kept; check Theme Options, Book, afterwards.

### 2.65.2 to 2.65.3

- **Renamed footer column.** The footer column and Sitemap group added in 2.65.0 and 2.65.2 now read "The Precedent", and "The case" reads "The Case" in the footer and the Sitemap. Nothing to do but clear caches.

### 2.65.1 to 2.65.2

- **New footer column.** "The message of ʿĪsā" appears in the footer as soon as the theme is uploaded, because the footer menu is built from the site structure; no menu needs editing and the header menu does not change. Clear caches.

### 2.65.0 to 2.65.1

- **Link fix in four pages.** Unedited copies of Was Paul married?, The apostle to the Gentiles, Paul's missionary journeys and The Islamic dilemma and the letters of Paul refresh on the first page load as an administrator. A copy edited by hand keeps its text; change `#s-two-pauls` to `#s-two-pauls-the-man-and-the-canon` in it yourself.

### 2.64.1 to 2.65.0

- **Four new pages** (`original-sin`, `jesus-in-his-own-words`, `the-prayer-jesus-taught`, `an-invitation-to-christians`), created by the structure sync on the first page load as an administrator, with their featured images. They appear in the Sitemap under "The message of ʿĪsā, without Paul". No existing text changes, and no menu changes: link them from a menu by hand if you want them there. Clear caches afterwards.

### 2.63.2 to 2.63.3

- **Font file swapped back to WOFF2.** `assets/fonts/kfgqpc-hafs-uthmanic-script.ttf` is replaced by `kfgqpc-hafs-uthmanic-script.woff2`. An upload over the old folder leaves the TTF behind; nothing reads it, and it can be deleted by FTP. Clear caches so visitors fetch the new `fonts.css`.

### 2.63.1 to 2.63.2

- **New file** `inc/quran-text.php`. Upload the whole theme folder; a partial upload without it shows the maintenance page until the file is there. No setting changes.

### 2.63.0 to 2.63.1

- **Font file swapped.** `assets/fonts/kfgqpc-hafs-uthmanic-script.woff2` is replaced by `kfgqpc-hafs-uthmanic-script.ttf` and its licence text. An upload over the old folder leaves the WOFF2 behind; nothing reads it, and it can be deleted by FTP. Clear caches so visitors fetch the new `fonts.css`.

### 2.62.41 to 2.62.42

- **Hidden files go.** On activation, and on the first admin page after the update, the theme deletes the hidden files and folders at the top of its folder (`.git`, `.github`, `.gitignore` and the like). If you run the theme from a git working copy on a live site, add `define( 'PAULUS_KEEP_DOTFILES', true );` to `wp-config.php` first; a site set to `WP_ENVIRONMENT_TYPE` `local` or `development` keeps them without it.

### 2.62.40 to 2.62.41

- **Uploading by FTP.** Switch on Maintenance mode first (Appearance, Theme Options, Maintenance), upload, then switch it off. Upload the contents of the release zip, not a copy of the repository: the zip leaves out the files the site does not need. While maintenance is on, visitors see "Back shortly" and you, signed in, see the site. If the admin is unreachable, delete the file `.paulus-maintenance` in the site's folder by FTP to end it.
- **Updating WordPress itself.** Prefer Dashboard, Updates, which takes seconds. If it must go by FTP, switch on Maintenance mode first: the rule the theme writes into `.htaccess` keeps the maintenance page up while WordPress cannot run.
- **New in wp-content:** `paulus-maintenance.html`, `paulus-error-page.css` and, after the first error, `paulus-incidents.log.php`. All are the theme's and go when it is switched off, except the incident log.

### 2.62.39 to 2.62.40

- **Security headers** are on by default (Theme Options, Login). If the site is shown inside a frame on another site, or your host already sends these headers, switch them off there. The HTTPS header tells browsers to use HTTPS for a year, so leave it on only if the site stays on HTTPS.
- **Images and fonts:** the WebP images and the single-file EB Garamond fonts are replaced. Upload the zip as a whole theme; over FTP, the old WebP files are removed by the weekly clean-up.

### 2.62.38 to 2.62.39

- **Nothing to do.** The texts are now named by their `.json` files everywhere. On the first page load after the update the theme renames its own records of them once, so your edited articles stay protected and the dashboard's list of kept edits still works. The texts themselves are unchanged.

### 2.62.37 to 2.62.38

- **Content files are JSON.** The texts in `content/articles/` are now `.json` files, and the `.html` files are gone. Upload the new zip as a whole theme (Appearance, Themes, Add New, replace), not over the old folder by FTP: an FTP copy leaves the old `.html` files behind. They are harmless, since nothing reads them, but you can delete them. Your articles are not touched: each text is byte for byte what it was, so an unedited article is still recognised as unedited.
- **Build files removed.** `content/src/`, `build.py` and `sblgnt/` are no longer in the theme. The site never read them, so nothing changes on it; an FTP copy over the old folder leaves them behind, and they can be deleted.
- **Five new figures, and three photographs on the book page,** reach the articles that hold them on the first admin page load.

### 2.62.35 to 2.62.36

- **Rank Math.** A title or description you typed into Rank Math's own box for a post, page or section now shows; before, the theme's replaced it. Clear Rank Math's field on any page where you want the theme's text back. Nothing else to do.

### 2.62.32 to 2.62.33

- **Author archive.** `/author/<name>/` now redirects permanently to the About the Author page. If you had linked it anywhere, link the author's page instead. Nothing else to do: the other changes are head tags and heading levels.

### 2.62.31 to 2.62.32

- **Links in the text.** The first mention of twenty-eight phrases (the Ebionites, the Islamic Dilemma, Matthew 5:17, the Talmud and the rest) in an article, an entry or a page now links to the page on bestofislam.org or injil.help that treats it. On by default; the switch, the limit and the phrases are on the new Links tab of Theme Options. The stored text is not changed.

### 2.62.29 to 2.62.31

- **Application passwords** are off from 2.62.30. A site that uses one (a mobile app, a publishing tool, a connector) must switch them back on under Appearance, Theme Options, Login, or that tool is refused at the REST API and XML-RPC until it does.
- **Error pages** are now written when an administrator opens an admin page, not on a visitor's page load. After updating, open the dashboard once so the pages carry the new version; on a network, only the main site writes them, so open its dashboard. A write that fails (wp-content not writable) is tried again on the next admin page load.
- **Search base.** If clean search addresses returned a page not found on your site, the first admin page load after the update rebuilds the rewrite rules.
- Nothing else to do: the other changes of 2.62.31 are fixes with no new options or files.

### 2.62.18 to 2.62.29

- **Error pages.** The first page load after the update copies `maintenance.php`, `db-error.php` and `php-error.php` into `wp-content/`. A file with one of those names that the theme did not write is left alone; one written by Paulus (or by the Abrahamic theme, whose files say they are safe to delete) is replaced. Switching to another theme removes them.
- **New pages and entries.** The sync adds `/questions/` and `/paul-at-a-glance/` (structure version 2.62.22) and the Journal entry "Did Paul ever meet Jesus?". Texts you edited by hand are kept: an unedited article or page refreshes where it still matches a shipped version, and `prior_hashes` now lists the earlier shipped texts of the files changed since 2.62.17, so a site that never recorded a hash still refreshes. The articles that hold Arabic carry new `quran` and `hadith` classes, and the Akyol section and the new figures come in the same way.
- **Sync lock.** The structure sync now claims its lock with an option (`paulus_sync_lock`) instead of a transient, so two simultaneous administrator requests cannot both run it; a lock over a minute old is taken over. Nothing to do unless a sync ever stops with a lock still set, in which case delete that option.
- **Images.** `assets/files.json` is written for the current version again, so the weekly clean-up of images a release no longer ships works; it lists every image in `assets/images`, `assets/images/church` and `assets/social`. Add any image you place there by hand to the list, or it is removed.
- **Fonts and styles.** New files: `dubidam-arabic-*.woff2` and `kfgqpc-hafs-uthmanic-script.woff2` in `assets/fonts/`, and the calligraphy `assets/images/alayhi-al-salam.avif`. Clear caches so visitors fetch the new `theme.css` (the stylesheet address carries the version).
- **Reading progress.** New options on Theme Options, Reading: which pages show the bar, its position, height and colours. The defaults keep the old behaviour.
- **Licences.** The `licenses/` folder is gone; `LICENSES.md` at the root replaces it.

### 2.39.0

The portrait and its variants are redrawn. On the first page load as an administrator after updating, the structure sync copies the eight new portrait files into the media library and points the existing attachments at them; featured images change in place. Clear the page cache and any CDN afterwards. A site icon set under Site Identity is not touched; the bundled fallback icon is redrawn.

### 2.49.0

The footer gains a secondary bar, and the theme drafts four pages for it: Privacy Policy, Terms of Use, DMCA and Contact. They arrive as drafts, listed on the dashboard under "To review". Open each, read the note at the top of the text (visible in the code editor, hidden from readers), confirm or correct what it lists, and publish; its link then appears in the bar. The Privacy Policy mentions the Google tag found on the site; if you use another analytics service, or plugins that load outside services, add them before publishing. If WordPress's own draft Privacy Policy was still untouched, the theme's text replaces it; a privacy page you had written is kept. If you have customised the footer in the Site Editor, reset that part or add a Shortcode block with `[paulus_footer_legal]`.

### 2.48.0

The Journal leaves the header menu and takes its own block in the header, beside THE BOOK. The header part (`parts/header.html`) carries it; if you have customised the header in the Site Editor, reset that part to the theme's version, or add a Shortcode block with `[paulus_journal_canton]` between the Navigation block and the search. The menu is rebuilt once to drop the Journal link that 2.46 added, and only if the menu still holds the theme's own links.

### 2.47.0

Three pages move from Reference to the new Appendices section: *Paul in the churches*, *“Luke” versus Paul: the notes of Dale B. Martin* and *Why Luke does not seem to know Paul's letters*. On the next admin page load the sync creates the Appendices page and moves the three pages under it in place, keeping their content and any edits. Their old addresses under `/reference/` redirect permanently to the new ones under `/appendices/`. Clear the page cache afterwards. If an SEO plugin keeps its own redirects, nothing needs adding there.

### 2.46.0

The Journal arrives. Its addresses work at once: the theme refreshes the address rules itself after the update, with no visit to Settings, Permalinks. The header menu gains a Journal link on the next admin page load, unless the menu has been edited in the Site Editor, in which case it is kept and the dashboard widget says so. In Rank Math, under Sitemap Settings, switch on the Journal post type so its entries are listed.

### 2.33.5 and 2.33.6

Open any admin page once as an administrator after updating. A one-time repair restores the footer description, the footer badges, the front-page search title and the hero kicker where they are empty. Check the Front page tab of Theme Options afterwards: other fields a site had never saved may also have been emptied between 2.30.0 and 2.33.4, and those are left for you to refill, since an empty field may be deliberate.

### 2.33.0

No action beyond the routine. The front-page hero and the article title panel are built in PHP, so the new author lines appear even where the templates were customised in the Site Editor.

### 2.32.2

Removes two figures that repeated works already on the site and adds a Roman military diploma from Judaea to *The Roman*. Two image files are deleted from the theme; nothing on the site refers to them after the sync.

### 2.32.0 and 2.32.1

The 404 excuse is chosen when the page is built. A page cache that stores 404 responses serves one excuse until it clears, and the "Hear another excuse" link then returns the same one. Exclude 404 responses from the cache if you want the rotation.

2.32.1 turns 26 in-text references into links. Articles whose body you have edited keep their old, unlinked text.

### 2.30.0

Titles and descriptions follow the site format: "<page title> | Apostle of Doom" in 50 characters or fewer, and descriptions of 120 to 130 characters.

- With Rank Math or Yoast active, the theme now supplies the title and description to the plugin, including the Open Graph and X tags. Titles and descriptions you typed into the plugin's own fields are no longer used. Move any you want to keep into the theme's "Search title and description" box, which respects the limits.
- After the sync, check a few pages with the plugin's preview or in the page source.

### 2.29.0 and 2.31.0

Most articles are rebuilt from source: footnotes renumbered in reading order (2.29.0), and passages relying on disputed letters reattributed (2.31.0). An article whose body was edited by hand keeps its old numbering and wording; rebuild it from `content/src` and paste it in, or leave it.

### 2.26.5 to 2.28.2

No action beyond the routine. The Single template change in 2.26.5 is listed above.

## Roadmap

Everything below is a plan, open to change. Each item says why it is here. An item leaves this list when it ships, and goes into `CHANGELOG.md`.

### Next

- Check the Journal quotations against print. The entries from 2.77.82 to 2.77.92 quote or paraphrase the ESV, the Didache, Justin, Plutarch, Herodotus, Livy, al-Nawawī, Origen, Jerome, 1 Clement and Thomas, and each footnote that says "check against print" waits for the owner or an editor with the volume and page.
- Check the Print and Save as PDF layout on the live site. It was tested through Chromium with fallback fonts only; look at the theme's own fonts, the page numbers and the "References" heading, and clear the page caches first.
- Mobile follow-ups from the 2.77.24 audit: raise the 12 to 13.6 px kickers, labels and colophon to 14 px, and reserve space on the chronology page (layout shift 0.075 at 375 px). Both change the design, so they wait for the owner.
- Finish the move to the ESV. Articles written before 1 November 2026 still quote the King James Version beneath the Greek, and the Sources page says so. Each moves across whole, picture captions included, so no article mixes two translations. The largest are left for last: *ʿĪsā in his own words*, *The prayer ʿĪsā taught*, *Original sin*, *The Greek body and the Jewish bed* and *Justification by faith*.
- Key takeaways for the shipped articles. The box shows only an article's own points, and none of the 56 articles in `content/manifest.json` has any yet; a `takeaways` field in the manifest, synced like the excerpt, would fill them (with `prior_hashes` and a new `content_version`).
- Keep the `.htaccess` blocks on a network. `paulus_sec_remove_htaccess()` takes them out on any theme switch, while the error pages already stay for a site that still runs Paulus.
- Run the tests on every push. The repository has thirty-six test files and no CI workflow. They were last run on PHP 8.3, so the 8.4 requirement has been checked by search alone.
- Make the header and footer easy to read in the dark schemes while the Ornament switch is on. The limestone stays light there and the lettering is light too. The 2.78.0 checks found this; it is older than that version.
- Load the Wikipedia card script only where a page has a card. It is 271 KB and the largest file on the front page, which has no card.
- Test the renamed modules on the live site. The forms module (`inc/forms/`) was renamed throughout in 2.77.67 and checked only by tests outside WordPress: submit each form, open the Contact menu, and check the Citations, End mark and Hreflang screens.
- Update the forms module by hand. `inc/forms/` receives no security fixes from anywhere; compare it with each release of the plugin it came from.
- Confirm the plugin file names for Unlist Posts & Pages and Pretty Search Permalinks against a live site, so `inc/plugin-retire.php` switches them off.

### Later

- Licences for Sabon Next LT and the Dubidam fonts, which `readme.txt` lists as not free for a public site. This waits on the owner.
- Test on WordPress 7.1 and raise "Tested up to", which reads 7.0.
- Find what still sends reports to `/wp-json/wp-perf-shield/v1/csp-report`. The logs from 26 October to 4 November show 746 such requests answered 404, from a plugin that is no longer on the site.

### Ideas

- Gap list of Journal entries, fourth round, from a third search of every article. Open: none. Done: the law given by angels (Galatians 3:19), in "The law given by angels"; buried with him in baptism (Romans 6:3-5), in "Buried with him in baptism"; the signs of a true apostle (2 Corinthians 12:12), in "The signs of a true apostle"; Timothy circumcised (Acts 16:3), in "The circumcision of Timothy"; beasts at Ephesus (1 Corinthians 15:32), in "The beasts at Ephesus"; nature, hair and the veil (1 Corinthians 11:3-16), in "Hair, nature and the veil"; "deliver this man to Satan" (1 Corinthians 5:5), in "Deliver this man to Satan"; the body of Christ (1 Corinthians 12:27), in "The body of Christ".
- The third gap list, from a second search of every article, is finished (done: the supper, in "The supper Paul says he received from the Lord"; the potter and the clay, in "The potter and the clay"; the pagan poets, in "The pagan poets Paul quotes"; the chapter on love, in "Love is patient"; the lost letters, in "The lost letters of Paul"; speaking in tongues, in "Paul and speaking in tongues"; Romans 11:26, in "All Israel will be saved").
- The second gap list is finished (done: Habakkuk 2:4, in "The righteous shall live by his faith"; the veil of Moses, in "The veil of Moses"; the last Adam and the "spiritual body", in "The last Adam"; the "lawless one", in "The lawless one"; baptism on behalf of the dead, in "Baptism for the dead"; believers before unbelieving judges, in "Why not rather suffer wrong?").
- The first gap list is finished (done: Jauhar, in "Muhammad Ali Jauhar on Paul"; the critics' PAUL acronym, in "P, A, U, L: four arguments for Paul, answered"; al-Qurṭubī, in "Al-Qurṭubī on Paul"; Rashīd Riḍā, in the chapter "Modern voices"; Ibn Taymiyyah, in "Ibn Taymiyyah on Paul"; the Ebionites and the Pseudo-Clementines, in "Is Simon Magus Paul?"; the guesses about Paul's wife, in "Four guesses about Paul's wife").
- A pinned lead among the featured entries. The newest featured entry leads; a pinned one would need a field and a rule for when it stops leading.

- Refuse `wp-admin/includes/*.php` and `wp-config.php` by address in the core-file block. `wp-config.php` holds the database password, and the error logs show bots asking for core files by address.
- Send `/wp-content/uploads/2026/09/paul-dunce-face.jpg` and the like to the AVIF illustration. The same logs show 26 requests for that one file, answered 404.
- Confirm the terms of Arslan Wessam with its author, as `LICENSES.md` asks.
- `lastReviewed` for articles. "Last reviewed" shows in the byline, but an article is described by its Article node, which has no such property, and the page has no WebPage node to carry it.

