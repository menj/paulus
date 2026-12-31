<?php
/**
 * Theme Options: field definitions, sanitization, and defaults resolution.
 *
 * Split out of inc/options.php so field data/logic and screen markup can
 * evolve independently.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field map: tab => field => [label, type].
 *
 * @return array
 */
function paulus_fields() {
	return array(
		'book'       => array(
			'label'  => __( 'Book', 'paulus' ),
			'fields' => array(
				'book_title'       => array( __( 'Title (Malay)', 'paulus' ), 'text' ),
				'book_title_en'    => array( __( 'Title (English rendering)', 'paulus' ), 'text' ),
				'book_subtitle'    => array( __( 'Subtitle (Malay)', 'paulus' ), 'text' ),
				'book_subtitle_en' => array( __( 'Subtitle (English rendering)', 'paulus' ), 'text' ),
				'book_author'      => array( __( 'Author', 'paulus' ), 'text' ),
				'author_home'      => array( __( 'Author website (the name in the author card links here)', 'paulus' ), 'url' ),
				'author_url'       => array( __( 'Author apologetics site (for structured data)', 'paulus' ), 'text' ),
				'author_bio'       => array( __( 'About the author (shown above the footer on every page; links allowed)', 'paulus' ), 'bio' ),
				'author_youtube'   => array( __( 'Author YouTube channel (optional link in the author card)', 'paulus' ), 'url' ),
				'social_links'     => array( __( 'Social profiles, one URL per line (the platform is detected from the address)', 'paulus' ), 'textarea' ),
				'author_same_as'   => array( __( 'Other pages about the author, one URL per line (structured data only: sameAs)', 'paulus' ), 'textarea' ),
				'author_books'     => array( __( 'Other books by the author, one per line: Title (Publisher, Year)', 'paulus' ), 'textarea' ),
				'book_language'    => array( __( 'Language', 'paulus' ), 'text' ),
				'book_isbn'        => array( __( 'ISBN', 'paulus' ), 'text' ),
				'book_oclc'        => array( __( 'OCLC number', 'paulus' ), 'text' ),
				'book_first_pub'   => array( __( 'First published', 'paulus' ), 'text' ),
				'cat_edition'      => array( __( 'Edition, as catalogued (footer colophon)', 'paulus' ), 'text' ),
				'cat_imprint'      => array( __( 'Imprint: place : publisher, year (footer colophon)', 'paulus' ), 'text' ),
				'book_reprint'     => array( __( 'Current printing', 'paulus' ), 'text' ),
				'book_pages'       => array( __( 'Extent (pages)', 'paulus' ), 'text' ),
				'book_format'      => array( __( 'Format', 'paulus' ), 'text' ),
				'book_price'       => array( __( 'Price', 'paulus' ), 'text' ),
				'book_buy_url'     => array( __( 'Order link', 'paulus' ), 'url' ),
				'book_blurb'       => array( __( 'Synopsis (Malay)', 'paulus' ), 'textarea' ),
				'image_license'    => array( __( 'Image licence URL (article illustrations; blank to omit)', 'paulus' ), 'url' ),
				'image_license_page' => array( __( 'Where to acquire an image licence (optional; leave blank for public-domain images)', 'paulus' ), 'url' ),
			),
		),
		'catalogue'  => array(
			'label'  => __( 'Catalogue record', 'paulus' ),
			'fields' => array(
				'cat_title'    => array( __( 'Title and statement of responsibility', 'paulus' ), 'text' ),
				'cat_extent'   => array( __( 'Physical description', 'paulus' ), 'text' ),
				'cat_language' => array( __( 'Language', 'paulus' ), 'text' ),
				'cat_note'     => array( __( 'Notes, one per line', 'paulus' ), 'textarea' ),
				'cat_subjects' => array( __( 'Subject headings, one per line', 'paulus' ), 'textarea' ),
				'cat_isbn'     => array( __( 'ISBNs as catalogued, one per line', 'paulus' ), 'textarea' ),
				'cat_bib'      => array( __( 'Library record number (Bib ID)', 'paulus' ), 'text' ),
			),
		),
		'publisher'  => array(
			'label'  => __( 'Publisher', 'paulus' ),
			'fields' => array(
				'pub_name'    => array( __( 'Name', 'paulus' ), 'text' ),
				'pub_reg'     => array( __( 'Registration number', 'paulus' ), 'text' ),
				'pub_address' => array( __( 'Address (structured data only; not shown on the page)', 'paulus' ), 'textarea' ),
				'pub_phone'   => array( __( 'Telephone (structured data only; not shown on the page)', 'paulus' ), 'text' ),
				'pub_email'   => array( __( 'Email', 'paulus' ), 'email' ),
				'pub_url'     => array( __( 'Website', 'paulus' ), 'url' ),
			),
		),
		'appearance' => array(
			'label'  => __( 'Colors', 'paulus' ),
			'fields' => array(
				'scheme'   => array( __( 'Color scheme', 'paulus' ), 'scheme' ),
				'ornament' => array( __( 'First-century ornament (textures, meander borders, rosettes, coin numerals)', 'paulus' ), 'checkbox' ),
			),
		),
		'reading'    => array(
			'label'  => __( 'Reading', 'paulus' ),
			'fields' => array(
				'read_progress' => array( __( 'Reading progress bar', 'paulus' ), 'checkbox' ),
				'read_progress_posts'   => array( __( 'Show the bar on articles', 'paulus' ), 'checkbox' ),
				'read_progress_journal' => array( __( 'Show the bar on Journal entries', 'paulus' ), 'checkbox' ),
				'read_progress_pages'   => array( __( 'Show the bar on pages (Answers, Questions, the reference pages and the rest)', 'paulus' ), 'checkbox' ),
				'read_progress_position' => array( __( 'Bar position', 'paulus' ), 'select', array( 'top' => __( 'Top of the screen', 'paulus' ), 'bottom' => __( 'Bottom of the screen', 'paulus' ) ) ),
				'read_progress_height'   => array( __( 'Bar height in pixels (1 to 12)', 'paulus' ), 'number', array( 1, 12 ) ),
				'read_progress_fg'       => array( __( 'Bar colour (a hex code such as #7a2e1a; leave empty to follow the colour scheme)', 'paulus' ), 'color' ),
				'read_progress_bg'       => array( __( 'Track colour behind the bar (a hex code; leave empty to follow the colour scheme)', 'paulus' ), 'color' ),
				'read_keys'     => array( __( 'Arrow keys move to the previous and next article in the reading order', 'paulus' ), 'checkbox' ),
				'read_memory'   => array( __( 'Offer to resume a long article or page where the reader left off (kept in the reader\'s browser only)', 'paulus' ), 'checkbox' ),
				'read_copy'     => array( __( 'Copy-link button in the share row', 'paulus' ), 'checkbox' ),
				'read_top'      => array( __( 'Back-to-top button on long pages', 'paulus' ), 'checkbox' ),
				'article_takeaways' => array( __( 'Key takeaways above an article\'s contents, where the article has some (written in the Key takeaways and review box on the post screen)', 'paulus' ), 'checkbox' ),
				'article_mid_next'  => array( __( 'One line before an article\'s third section, pointing to its study questions, or else to the next article', 'paulus' ), 'checkbox' ),
				'article_pullquote' => array( __( 'A pullquote in every article and Journal entry: a sentence from the text, set as a tablet. Place a Pullquote block in the editor to choose your own', 'paulus' ), 'checkbox' ),
				'pen_marks'         => array( __( 'Pen marks: a few chosen words in the text, and the key phrase of a pullquote, are underlined, circled or highlighted by hand as the reader reaches them, in the colours of the scheme. To mark others, write [paulus_pen style="circle"]words[/paulus_pen]; the styles are underline, circle, highlight and bracket', 'paulus' ), 'checkbox' ),
			),
		),
		'justify'    => array(
			'label'  => __( 'Justify', 'paulus' ),
			'fields' => array(
				'justify_enabled'  => array( __( 'Justify the text: paragraphs and list items are set flush on both sides, with the last line of a paragraph on the left. This switch governs the module only: the theme\'s own rules for FAQ answers, quotations, teasers, biographies and print stay as they are', 'paulus' ), 'checkbox' ),
				'justify_scope'    => array( __( 'Where to justify', 'paulus' ), 'select', array( 'blog_only' => __( 'Articles and Journal entries only', 'paulus' ), 'entire_site' => __( 'The whole site', 'paulus' ) ) ),
				'justify_mobile'   => array( __( 'Desktop only: under 768 pixels wide the text stays on the left', 'paulus' ), 'checkbox' ),
				'justify_hyphen'   => array( __( 'Hyphenate: the browser breaks long words at the end of a line, which keeps narrow columns even. It needs the page\'s language, which the theme prints', 'paulus' ), 'checkbox' ),
				'justify_fallback' => array( __( 'Fallback: also justify the text of any article element, for content outside the usual wrappers (switch it on only if the text above is not justified)', 'paulus' ), 'checkbox' ),
				'justify_exclude'  => array( __( 'Leave these unjustified (CSS selectors, separated by commas, such as .no-justify, .sidebar)', 'paulus' ), 'text' ),
			),
		),
		'media'      => array(
			'label'  => __( 'Media', 'paulus' ),
			'fields' => array(
				'media_no_sizes'  => array( __( 'Keep only the original of each upload (WordPress makes no resized copies: thumbnail, medium, large and the rest)', 'paulus' ), 'checkbox' ),
				'media_no_scaled' => array( __( 'Never scale down large uploads (WordPress otherwise saves a reduced "-scaled" copy of images wider or taller than 2560 pixels)', 'paulus' ), 'checkbox' ),
			),
		),
		'login'      => array(
			'label'  => __( 'Login', 'paulus' ),
			'fields' => array(
				'login_image'    => array( __( 'Portrait in the medallion above the login form', 'paulus' ), 'image' ),
				'login_logo_url' => array( __( 'Logo image address, in place of the medallion (leave empty for the medallion; a file named login-logo.png in wp-content is used when this is empty)', 'paulus' ), 'url' ),
				'login_tagline'  => array( __( 'Line under the site name', 'paulus' ), 'text' ),
				'login_greek'    => array( __( 'Greek inscription above the form: ΕΙΣΕΛΘΑΤΕ, "enter", Matthew 7:13', 'paulus' ), 'checkbox' ),
				'login_app_passwords' => array( __( 'Application passwords (per-application passwords for the REST API and XML-RPC, under Users, Profile; off by default, so no such password can be made or used)', 'paulus' ), 'checkbox' ),
				'security_headers'    => array( __( 'Security headers on every page: no framing by other sites, a separate browsing context from pages it opens, HTTPS only for a year once visited over HTTPS, no guessing of file types, and only the site\'s address sent with links to other sites', 'paulus' ), 'checkbox' ),
			),
		),
		'security'   => array(
			'label'  => __( 'Security', 'paulus' ),
			'fields' => array(
				'sec_xmlrpc_off' => array( __( 'Turn off XML-RPC: xmlrpc.php answers 403 and the pingback header goes. On Apache the theme also blocks it in .htaccess, and removes that block when this is switched off. The Jetpack plugin and old mobile apps need XML-RPC', 'paulus' ), 'checkbox' ),
				'sec_rest_lock'  => array( __( 'Allow REST API changes only from a logged-in browser: a request that creates, changes or deletes content while logged in must come from a browser session on this site with a valid nonce. Basic authentication and passwords sent in a header are refused. Reading through the API, and anything a visitor sends without logging in, are unchanged', 'paulus' ), 'checkbox' ),
				'sec_hide_authors' => array( __( 'Hide the user list from visitors who are not logged in: the REST API\'s user routes answer 404, and an ?author= address goes to the About the author page instead of naming a login. Logged-in users keep both', 'paulus' ), 'checkbox' ),
				'sec_spam_gate'  => array( __( 'Hold suspected gambling spam as Pending: an article, page or Journal entry whose title, address or text reads as casino or betting spam, or that is published from outside the editor, is saved as Pending, never published, and logged below. Content the theme ships is exempt', 'paulus' ), 'checkbox' ),
				'sec_gone'       => array( __( 'Answer 410 Gone on the address of removed spam: search engines drop a 410 address faster than a 404 one. Only addresses of spam moved to the trash from this tab are affected', 'paulus' ), 'checkbox' ),
			),
		),
		'upkeep'     => array(
			'label'  => __( 'Maintenance', 'paulus' ),
			'fields' => array(
				'maintenance_mode' => array( __( 'Maintenance mode: visitors see the "Back shortly" page (503, so search engines keep the pages and return), while anyone signed in sees the site. Switch it on before uploading the theme or WordPress by FTP and off when done; it is the file .paulus-maintenance in the site\'s folder, so deleting that file by FTP also ends it', 'paulus' ), 'checkbox' ),
				'error_alerts'     => array( __( 'Email the site\'s administration address when new fatal errors appear (checked hourly, at most one email in six hours)', 'paulus' ), 'checkbox' ),
			),
		),
		'links'      => array(
			'label'  => __( 'Contextual links', 'paulus' ),
			'fields' => array(
				'ctx_own'        => array( __( 'Link the first mention of a subject in the text of articles, Journal entries and pages to the article or page on this site that treats it', 'paulus' ), 'checkbox' ),
				'ctx_own_max'    => array( __( 'Links to this site on one page, at most (0 to 15)', 'paulus' ), 'number', array( 0, 15 ) ),
				'text_links'     => array( __( 'Link the first mention of a subject to the page on one of the author\'s other sites that treats it (Best of Islam, The Injil, Abrahamic Religions, Compelling Evidence, Murtadd, Lailatulqadar)', 'paulus' ), 'checkbox' ),
				'ctx_sister_max' => array( __( 'Links to the other sites on one page, at most (0 to 10)', 'paulus' ), 'number', array( 0, 10 ) ),
				'text_links_map' => array( __( 'More phrases, one per line: phrase | address. The address is a path on this site (/the-damascus-road/) or an address on one of the other sites; these lines are read before the theme\'s own list (inc/data/network-links.json), so they add to it and win over it. A phrase is matched whole, capitals aside, in the running text only (never in a heading, a quotation, a caption, a footnote or an existing link); each address is linked once a page, at the first mention of any of its phrases, and a paragraph takes one new link at most.', 'paulus' ), 'textarea' ),
				'bible_links'    => array( __( 'Link each Bible reference in the text (1 Corinthians 2:9, Romans 10:6-8, Galatians 3) to that chapter and verse in the ESV on The Bible Exposed', 'paulus' ), 'checkbox' ),
				'bible_links_base' => array( __( 'Address of The Bible Exposed (the references link to this address followed by /bible/book/chapter/)', 'paulus' ), 'url' ),
				'ctx_exclude'    => array( __( 'Pages and articles that never get these links: their slugs, one per line', 'paulus' ), 'textarea' ),
			),
		),
		'journal'    => array(
			'label'  => __( 'Journal', 'paulus' ),
			'fields' => array(
				'journal_title' => array( __( 'Title of the Journal', 'paulus' ), 'text' ),
				'journal_intro' => array( __( 'Introduction, under the title on the Journal page', 'paulus' ), 'textarea' ),
				'journal_meta'  => array( __( 'Search description of the Journal page (120 to 130 characters)', 'paulus' ), 'textarea' ),
				'll_tabs'       => array( __( 'Lead and list: show a category tab above each title (the tab names the category and links to it)', 'paulus' ), 'checkbox' ),
				'll_motion'     => array( __( 'Lead and list: show the arrows, the zoom and the fade-up (switched off, the colour changes on hover and focus stay; reduced motion never moves)', 'paulus' ), 'checkbox' ),
				'll_accent'     => array( __( 'Lead and list: accent colour for the row highlight, bar, arrows and underline (a hex code; leave empty to follow the colour scheme)', 'paulus' ), 'color' ),
			),
		),
		'front'      => array(
			'label'  => __( 'Front page', 'paulus' ),
			'fields' => array(
				'site_seo_title'  => array( __( 'Front-page title, shown before "| Apostle of Doom" (up to 32 characters)', 'paulus' ), 'text' ),
				'site_meta'       => array( __( 'Front-page meta description (120 to 130 characters, ending on a quiet invitation to read on)', 'paulus' ), 'textarea' ),
				'footer_blurb'    => array( __( 'Footer description (under the wordmark; leave empty to use the tagline from Settings, General)', 'paulus' ), 'textarea' ),
				'footer_badges'   => array( __( 'Footer badges (HTML: links and images only)', 'paulus' ), 'html' ),
				'hero_kicker'     => array( __( 'Kicker (small line above the heading)', 'paulus' ), 'text' ),
				'hero_heading'    => array( __( 'Heading', 'paulus' ), 'text' ),
				'hero_subheading' => array( __( 'Subheading', 'paulus' ), 'text' ),
				'hero_lede'       => array( __( 'Introduction', 'paulus' ), 'textarea' ),
				'hero_image'      => array( __( 'Hero image', 'paulus' ), 'image' ),
			),
		),
	);
}

/**
 * Menu entry.
 */
function paulus_options_menu() {
	add_theme_page(
		__( 'Theme Options', 'paulus' ),
		__( 'Theme Options', 'paulus' ),
		'edit_theme_options',
		'paulus-options',
		'paulus_options_page'
	);
}
add_action( 'admin_menu', 'paulus_options_menu' );

/**
 * Register setting.
 */
function paulus_register_setting() {
	register_setting(
		'paulus_options_group',
		'paulus_options',
		array( 'sanitize_callback' => 'paulus_sanitize_options' )
	);
}
add_action( 'admin_init', 'paulus_register_setting' );

/**
 * Sanitise every field by type.
 *
 * @param array $input Raw input.
 * @return array
 */
function paulus_sanitize_options( $input ) {
	$input  = is_array( $input ) ? $input : array();
	$clean  = array();
	$stored = get_option( 'paulus_options', array() );
	$stored = is_array( $stored ) ? $stored : array();
	foreach ( paulus_fields() as $tab ) {
		foreach ( $tab['fields'] as $key => $def ) {
			// This runs on every write to the option, including the theme's
			// own upgrades and structure sync, which pass only the keys they
			// store. A field absent from the input keeps its stored value, or
			// its default; it is never blanked. (Before 2.33.5 it was blanked,
			// which emptied the footer description and badges.) The form
			// always submits every field, checkboxes through a hidden input.
			if ( ! array_key_exists( $key, $input ) ) {
				if ( array_key_exists( $key, $stored ) ) {
					$clean[ $key ] = $stored[ $key ];
				}
				continue;
			}
			$value = $input[ $key ];
			switch ( $def[1] ) {
				case 'textarea':
					if ( 'text_links_map' === $key ) {
						$clean[ $key ] = paulus_ctx_sanitize_phrases( $value );
					} elseif ( 'ctx_exclude' === $key ) {
						$clean[ $key ] = paulus_ctx_sanitize_slugs( $value );
					} else {
						$clean[ $key ] = sanitize_textarea_field( $value );
					}
					break;
				case 'html':
					$clean[ $key ] = wp_kses( $value, paulus_badge_kses() );
					break;
				case 'bio':
					$clean[ $key ] = wp_kses( $value, paulus_bio_kses() );
					break;
				case 'url':
					$clean[ $key ] = esc_url_raw( $value );
					break;
				case 'email':
					$clean[ $key ] = sanitize_email( $value );
					break;
				case 'checkbox':
					$clean[ $key ] = empty( $value ) ? 0 : 1;
					break;
				case 'select':
					$choices       = isset( $def[2] ) && is_array( $def[2] ) ? $def[2] : array();
					$clean[ $key ] = array_key_exists( $value, $choices ) ? $value : (string) paulus_defaults()[ $key ];
					break;
				case 'number':
					$range         = isset( $def[2] ) && is_array( $def[2] ) ? $def[2] : array( 0, 100 );
					$clean[ $key ] = max( (int) $range[0], min( (int) $range[1], (int) $value ) );
					break;
				case 'color':
					$hex           = sanitize_hex_color( trim( (string) $value ) );
					$clean[ $key ] = $hex ? $hex : '';
					break;
				case 'scheme':
					$clean[ $key ] = array_key_exists( $value, paulus_schemes() ) ? $value : 'ochre';
					break;
				case 'image':
					$clean[ $key ] = array_key_exists( $value, paulus_images() ) ? $value : 'paul-portrait';
					break;
				default:
					$clean[ $key ] = ( 'justify_exclude' === $key && function_exists( 'paulus_justify_sanitize_exclude' ) ) ? paulus_justify_sanitize_exclude( $value ) : sanitize_text_field( $value );
			}
		}
	}
	// A lead and list accent that is hard to see on the chosen scheme's page is dropped.
	if ( ! empty( $clean['ll_accent'] ) && function_exists( 'paulus_lead_list_accent_ok' ) ) {
		$scheme = isset( $clean['scheme'] ) ? (string) $clean['scheme'] : 'ochre';
		if ( ! paulus_lead_list_accent_ok( $clean['ll_accent'], $scheme ) ) {
			$clean['ll_accent'] = '';
			add_settings_error( 'paulus_options', 'paulus_ll_accent', __( 'The lead and list accent colour was not saved: it does not reach 3:1 against the page of the chosen colour scheme. Choose a stronger colour, or leave the field empty.', 'paulus' ) );
		}
	}
	return $clean;
}

/**
 * Allowed markup in the author bio: links and light emphasis, nothing else.
 *
 * @return array
 */
function paulus_bio_kses() {
	return array(
		'a'      => array( 'href' => true, 'title' => true, 'rel' => true, 'target' => true ),
		'em'     => array(),
		'strong' => array(),
		'cite'   => array(),
	);
}

/**
 * Allowed markup for footer badges: links and images, nothing else.
 *
 * @return array
 */
function paulus_badge_kses() {
	return array(
		'a'   => array( 'href' => true, 'title' => true, 'rel' => true, 'target' => true ),
		'img' => array( 'src' => true, 'alt' => true, 'width' => true, 'height' => true, 'loading' => true ),
	);
}
