<?php
/**
 * Paulus: Twenty Twenty-Five child theme.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

// The theme version is kept in one place, the style.css header.
define( 'PAULUS_VERSION', (string) wp_get_theme( basename( __DIR__ ) )->get( 'Version' ) );
define( 'PAULUS_DIR', get_stylesheet_directory() );
define( 'PAULUS_URI', get_stylesheet_directory_uri() );

/*
 * Maintenance, and a theme caught half uploaded.
 *
 * Both are decided here, before any other file of the theme is read, so
 * they work when the rest of the theme cannot load. The maintenance page is
 * the static copy in wp-content (paulus-maintenance.html, written with the
 * error-page drop-ins), sent with 503 and Retry-After, so search engines
 * keep the pages they have and come back.
 */

/**
 * The file whose presence turns maintenance on: in the site's folder, so it
 * can be made or deleted by FTP when WordPress itself is down. The same file
 * drives the .htaccess rule that serves the page without PHP.
 *
 * @return string
 */
function paulus_maintenance_flag() {
	return ABSPATH . '.paulus-maintenance';
}

/**
 * Whether this request passes through maintenance: a signed-in user (going
 * by the login cookie, as the .htaccess rule does), the login screen and the
 * hidden login address, the admin, cron, AJAX and the command line (a
 * server's cron running wp-cron.php, WP-CLI).
 *
 * @return bool
 */
function paulus_maintenance_bypass() {
	if ( is_admin() || wp_doing_cron() || wp_doing_ajax() || 'cli' === PHP_SAPI || 'wp-login.php' === ( $GLOBALS['pagenow'] ?? '' ) ) {
		return true;
	}
	foreach ( array_keys( $_COOKIE ) as $name ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( 0 === strpos( (string) $name, 'wordpress_logged_in_' ) ) {
			return true;
		}
	}
	$slug = sanitize_title_with_dashes( (string) get_option( 'whl_page', '' ) );
	$path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	// On a site in a subfolder (example.com/blog/) the address begins with
	// that folder; the login address is compared with what follows it.
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path . '/', $home . '/' ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	return '' !== $slug && ( $slug === $path || isset( $_GET[ $slug ] ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

/**
 * Send the maintenance page and stop.
 */
function paulus_serve_maintenance() {
	if ( ! headers_sent() ) {
		status_header( 503 );
		header( 'Retry-After: 300' );
		header( 'Cache-Control: no-store, max-age=0' );
		header( 'Content-Type: text/html; charset=utf-8' );
	}
	$page = WP_CONTENT_DIR . '/paulus-maintenance.html';
	if ( is_readable( $page ) ) {
		readfile( $page ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	} else {
		echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="robots" content="noindex"><meta http-equiv="refresh" content="60"><title>Back shortly</title></head><body><h1>Back shortly</h1><p>The site is being updated. Please try again in a few minutes.</p></body></html>';
	}
	exit;
}

if ( file_exists( paulus_maintenance_flag() ) && ! paulus_maintenance_bypass() ) {
	paulus_serve_maintenance();
}

/**
 * The theme's PHP files, in the order they load.
 *
 * @return string[]
 */
function paulus_theme_files() {
	return array( 'defaults', 'options-fields', 'options-render', 'shortcodes', 'structure', 'importer', 'redirects', 'seo', 'figures', 'media', 'charts', 'dashboard', 'journal', 'lead-list', 'justify', 'cite', 'abstract-box', 'read-more', 'mark', 'hreflang', 'forms', 'consent', 'wiki-card', 'plugin-retire', 'schema-deep', 'unlist', 'search-permalinks', 'hide-login', 'login', 'security-detector', 'security', 'hardening', 'dev-files', 'dropins', 'honorific', 'search', 'links', 'bible-links', 'quran-text', 'watch-report', 'watch', 'renamed', 'article', 'pullquote', 'pen', 'tags', 'script-lang', 'supersede' );
}

/**
 * A theme uploaded file by file (by FTP) is incomplete for minutes: a file
 * not yet there, or there but half written. Requiring it would end the
 * request in a fatal error, for every visitor. Instead every file is checked
 * first and each is loaded inside a try, so a half-written one (a ParseError)
 * is caught; while anything is wrong, visitors and the admin get the
 * maintenance page and the theme stops loading. The login screen, cron and
 * AJAX go on without the theme. What was wrong is kept for the error log.
 *
 * @param string $name File name in inc/, without .php.
 * @return bool Whether it loaded.
 */
function paulus_require( $name ) {
	$path = PAULUS_DIR . '/inc/' . $name . '.php';
	try {
		if ( ! is_readable( $path ) ) {
			throw new RuntimeException( 'inc/' . $name . '.php is missing' );
		}
		require_once $path;
		return true;
	} catch ( Throwable $e ) {
		error_log( 'Paulus: the theme is incomplete or being uploaded (' . $e->getMessage() . '); the maintenance page is shown until it is whole.' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		if ( ! wp_doing_cron() && ! wp_doing_ajax() && 'wp-login.php' !== ( $GLOBALS['pagenow'] ?? '' ) && 'cli' !== PHP_SAPI ) {
			paulus_serve_maintenance();
		}
		return false;
	}
}

foreach ( paulus_theme_files() as $paulus_file ) {
	if ( ! is_readable( PAULUS_DIR . '/inc/' . $paulus_file . '.php' ) ) {
		paulus_require( $paulus_file );
		return;
	}
}
unset( $paulus_file );

/**
 * Warn if the parent is missing or older than the version Paulus is built against.
 */
function paulus_parent_check() {
	$parent = wp_get_theme( 'twentytwentyfive' );
	if ( ! $parent->exists() || version_compare( $parent->get( 'Version' ), '1.5', '<' ) ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'Paulus requires the Twenty Twenty-Five parent theme, version 1.5 or later. Install or update it under Appearance, Themes.', 'paulus' )
		);
	}
}
add_action( 'admin_notices', 'paulus_parent_check' );

/*
 * Multibyte helpers. WordPress core polyfills mb_strlen() and mb_substr()
 * when the mbstring extension is missing, but not the four below, which
 * the search snippets and glossary index use; without mbstring those
 * calls were fatal errors. Each uses mbstring when present and otherwise
 * falls back to UTF-8-aware PCRE, returning character (not byte) offsets.
 */

/**
 * Character length of a UTF-8 string, mbstring or not.
 *
 * @param string $s String.
 * @return int
 */
function paulus_ulen( $s ) {
	return function_exists( 'mb_strlen' ) ? mb_strlen( $s ) : (int) preg_match_all( '/./us', (string) $s );
}

/**
 * Character offset of the first match of a PCRE pattern at or after a
 * character offset, or false.
 *
 * @param string $hay     Haystack.
 * @param string $pattern PCRE pattern (with the u flag).
 * @param int    $offset  Character offset to start from.
 * @return int|false
 */
function paulus_upos_pattern( $hay, $pattern, $offset = 0 ) {
	$hay   = (string) $hay;
	$bytes = $offset > 0 ? strlen( (string) paulus_usubstr( $hay, 0, $offset ) ) : 0;
	if ( ! preg_match( $pattern, $hay, $m, PREG_OFFSET_CAPTURE, $bytes ) ) {
		return false;
	}
	return paulus_ulen( substr( $hay, 0, $m[0][1] ) );
}

/**
 * UTF-8 substring by characters.
 *
 * @param string   $s      String.
 * @param int      $start  Start character.
 * @param int|null $length Length in characters.
 * @return string
 */
function paulus_usubstr( $s, $start, $length = null ) {
	if ( function_exists( 'mb_substr' ) ) {
		return mb_substr( $s, $start, $length );
	}
	preg_match_all( '/./us', (string) $s, $m );
	return implode( '', array_slice( $m[0], $start, $length ) );
}

/**
 * mb_stripos() with a fallback.
 *
 * @param string $hay    Haystack.
 * @param string $needle Needle.
 * @param int    $offset Character offset.
 * @return int|false
 */
function paulus_ustripos( $hay, $needle, $offset = 0 ) {
	if ( function_exists( 'mb_stripos' ) ) {
		return mb_stripos( $hay, $needle, $offset );
	}
	return '' === (string) $needle ? false : paulus_upos_pattern( $hay, '/' . preg_quote( $needle, '/' ) . '/iu', $offset );
}

/**
 * mb_strpos() with a fallback.
 *
 * @param string $hay    Haystack.
 * @param string $needle Needle.
 * @param int    $offset Character offset.
 * @return int|false
 */
function paulus_ustrpos( $hay, $needle, $offset = 0 ) {
	if ( function_exists( 'mb_strpos' ) ) {
		return mb_strpos( $hay, $needle, $offset );
	}
	return '' === (string) $needle ? false : paulus_upos_pattern( $hay, '/' . preg_quote( $needle, '/' ) . '/u', $offset );
}

/**
 * mb_strrpos() with a fallback.
 *
 * @param string $hay    Haystack.
 * @param string $needle Needle.
 * @return int|false
 */
function paulus_ustrrpos( $hay, $needle ) {
	if ( function_exists( 'mb_strrpos' ) ) {
		return mb_strrpos( $hay, $needle );
	}
	$pos = strrpos( (string) $hay, (string) $needle );
	return false === $pos ? false : paulus_ulen( substr( (string) $hay, 0, $pos ) );
}

/**
 * mb_strtoupper() with a fallback. Without mbstring, only ASCII letters
 * change case; the glossary passes text through remove_accents() first,
 * so Latin initials still come out right.
 *
 * @param string $s String.
 * @return string
 */
function paulus_ustrtoupper( $s ) {
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $s ) : strtoupper( (string) $s );
}

/**
 * mb_strtolower() with the same fallback.
 *
 * @param string $s String.
 * @return string
 */
function paulus_ustrtolower( $s ) {
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( $s ) : strtolower( (string) $s );
}

if ( ! paulus_require( 'defaults' ) ) {
	return;
}

/**
 * One-time upgrade: sites that saved Theme Options before 1.2.3 stored an
 * empty order link. Fill it with the publisher's page for the book.
 */
function paulus_upgrade() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '1.2.3', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) && empty( $opts['book_buy_url'] ) ) {
		$opts['book_buy_url'] = paulus_defaults()['book_buy_url'];
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '1.2.3', false );
}

/**
 * One-time upgrade to 1.3.1: the front-page heading becomes the site name,
 * and the former heading moves to the new subheading. Only applied where the
 * heading still holds the old default.
 */
function paulus_upgrade_131() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '1.3.1', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	$old  = 'Paul of Tarsus and the corruption of the message of ʿĪsā';
	if ( is_array( $opts ) && ( $opts['hero_heading'] ?? '' ) === $old ) {
		$defaults                = paulus_defaults();
		$opts['hero_heading']    = $defaults['hero_heading'];
		$opts['hero_subheading'] = $old;
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '1.3.1', false );
}

/**
 * One-time upgrade to 1.5.0: the book's synopsis and contents move to Malay.
 * Options still at their old defaults take the new ones, and the book page is
 * replaced only if its text is exactly what an earlier installer wrote.
 */
function paulus_upgrade_150() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '1.5.0', '>=' ) ) {
		return;
	}
	$defaults = paulus_defaults();
	$opts     = get_option( 'paulus_options' );
	if ( is_array( $opts ) ) {
		$old = array(
			'book_title' => 'Paulus: Perosak Risalah al-Masih',
			'book_blurb' => 'Christianity as it is practiced today rests on the letters of one man who never met ʿĪsā. This book traces how Saul of Tarsus, persecutor of the first community of believers, recast the message of the Messiah into a new religion, and how Muslim scholars recognized the corruption a thousand years before Western criticism named it.',
		);
		foreach ( $old as $key => $value ) {
			if ( ( $opts[ $key ] ?? '' ) === $value ) {
				$opts[ $key ] = 'footer_badges' === $key ? paulus_legacy_footer_badges() : $defaults[ $key ];
			}
		}
		foreach ( array( 'book_pages', 'book_format', 'book_price' ) as $key ) {
			if ( empty( $opts[ $key ] ) ) {
				$opts[ $key ] = 'footer_badges' === $key ? paulus_legacy_footer_badges() : $defaults[ $key ];
			}
		}
		update_option( 'paulus_options', $opts );
	}
	$page = get_page_by_path( 'the-book' );
	if ( $page && '0898d6473163a9dc911372ecfd2cb5f2' === md5( $page->post_content ) ) {
		$new = paulus_content_file( 'the-book.json' );
		if ( '' !== $new ) {
			wp_update_post( array( 'ID' => $page->ID, 'post_content' => $new ) );
		}
	}
	update_option( 'paulus_db_version', '1.5.0', false );
}

/**
 * One-time upgrade to 1.6.0: illustrations are cut back to four, and the
 * articles that no longer carry one lose the image the theme gave them.
 */
function paulus_upgrade_160() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '1.6.0', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) ) {
		unset( $opts['show_gallery'], $opts['gallery_heading'] );
		if ( ! array_key_exists( $opts['hero_image'] ?? '', paulus_images() ) ) {
			$opts['hero_image'] = 'paul-portrait';
		}
		update_option( 'paulus_options', $opts );
	}
	paulus_sync_images();
	update_option( 'paulus_db_version', '1.6.0', false );
}

/**
 * One-time upgrade to 1.8.0: the header menu drops The Verdict and Reference,
 * which move to the footer.
 */
function paulus_upgrade_180() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '1.8.0', '>=' ) ) {
		return;
	}
	if ( get_option( 'paulus_nav_id' ) ) {
		paulus_install_navigation( paulus_install_parts() );
	}
	update_option( 'paulus_db_version', '1.8.0', false );
}

/**
 * One-time upgrade to 1.9.0: rebuild the header menu so "The book" carries
 * the call-to-action class.
 */
function paulus_upgrade_190() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '1.9.0', '>=' ) ) {
		return;
	}
	if ( get_option( 'paulus_nav_id' ) ) {
		paulus_install_navigation( paulus_install_parts() );
	}
	update_option( 'paulus_db_version', '1.9.0', false );
}

/**
 * One-time upgrade to 2.0.0: the chapter that opened with ʿĪsā gets its new first
 * words, so the drop cap falls on a letter, if its text was never edited.
 */
function paulus_upgrade_200() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.0.0', '>=' ) ) {
		return;
	}
	$post = get_page_by_path( 'the-foundations-of-pauline-doctrine', OBJECT, 'post' );
	if ( $post && '0a549bd2d8351ddaff1a8c2dbfb02ab9' === md5( $post->post_content ) ) {
		$new = paulus_content_file( '04-foundations-of-pauline-doctrine.json' );
		if ( '' !== $new ) {
			wp_update_post( array( 'ID' => $post->ID, 'post_content' => $new ) );
		}
	}
	$post = get_page_by_path( 'an-epistle-to-the-churches-of-paul', OBJECT, 'post' );
	if ( $post && 'c9709b5a7b978e4ff6946cb112389324' === md5( $post->post_content ) ) {
		$new = paulus_content_file( '11-epistle.json' );
		if ( '' !== $new ) {
			wp_update_post( array( 'ID' => $post->ID, 'post_content' => $new ) );
		}
	}
	update_option( 'paulus_db_version', '2.0.0', false );
}

/**
 * One-time upgrade to 2.2.0: The witnesses gains a third article. Sites with
 * the content installed get it, with the new section description if the old
 * one was never edited.
 */
function paulus_upgrade_220() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.2.0', '>=' ) ) {
		return;
	}
	if ( paulus_is_installed() ) {
		$term = get_term_by( 'slug', 'the-witnesses', 'category' );
		if ( $term && 'What Muslim scholars have said about Paul since the ninth century, and a letter from one who once followed him.' === $term->description ) {
			foreach ( paulus_manifest()['parts'] as $part ) {
				if ( 'the-witnesses' === $part['slug'] ) {
					wp_update_term( $term->term_id, 'category', array( 'description' => $part['description'] ) );
				}
			}
		}
		paulus_run_install();
	}
	update_option( 'paulus_db_version', '2.2.0', false );
}

/**
 * One-time upgrade to 2.2.1: 2.0.0 moved sites from Ochre to Vellum. That
 * move is undone: a site on Vellum returns to Ochre.
 */
function paulus_upgrade_221() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.2.1', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) && 'vellum' === ( $opts['scheme'] ?? '' ) ) {
		$opts['scheme'] = 'ochre';
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.2.1', false );
}

/**
 * One-time upgrade to 2.4.0: count labels become Roman numerals.
 */
function paulus_upgrade_240() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.4.0', '>=' ) ) {
		return;
	}
	if ( paulus_is_installed() ) {
		paulus_run_install();
	}
	update_option( 'paulus_db_version', '2.4.0', false );
}

/**
 * One-time upgrade to 2.4.1: set the site icon where none exists.
 */
function paulus_upgrade_241() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.4.1', '>=' ) ) {
		return;
	}
	paulus_install_site_icon();
	update_option( 'paulus_db_version', '2.4.1', false );
}

/**
 * One-time upgrade to 2.9.2: the hero subheading and the site tagline name
 * ʿĪsā ibn Maryam in full, where they still hold the earlier default.
 */
function paulus_upgrade_292() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.9.2', '>=' ) ) {
		return;
	}
	$old  = 'Paul of Tarsus and the corruption of the message of ʿĪsā';
	$new  = $old . ' ibn Maryam';
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) && $old === ( $opts['hero_subheading'] ?? null ) ) {
		$opts['hero_subheading'] = $new;
		update_option( 'paulus_options', $opts );
	}
	if ( $old === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', $new );
	}
	update_option( 'paulus_db_version', '2.9.2', false );
}

/**
 * One-time upgrade to 2.11.1: the front-page lede reads "This website sets
 * out the evidence" where it still holds the earlier wording.
 */
function paulus_upgrade_2111() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.11.1', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) && isset( $opts['hero_lede'] ) && false !== strpos( $opts['hero_lede'], 'The articles here set out the evidence' ) ) {
		$opts['hero_lede'] = str_replace( 'The articles here set out the evidence', 'This website sets out the evidence', $opts['hero_lede'] );
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.11.1', false );
}

/**
 * One-time upgrade to 2.19.1: the English title of the book is
 * "Apostle of Doom: How Paul of Tarsus Undid Jesus" where the options
 * still hold the earlier rendering.
 */
function paulus_upgrade_2191() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.19.1', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) ) {
		if ( 'Paul: Corrupter of the Message of the Messiah' === ( $opts['book_title_en'] ?? null ) ) {
			$opts['book_title_en'] = 'Apostle of Doom';
		}
		if ( 'A history of how Christian teaching was invented in full' === ( $opts['book_subtitle_en'] ?? null ) ) {
			$opts['book_subtitle_en'] = 'How Paul of Tarsus Undid Jesus';
		}
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.19.1', false );
}
/**
 * One-time upgrade to 2.62.17: the book's Malay title is written
 * "Paulus Perosak Risalah Al-Masih", without a colon, where the options
 * still hold the earlier form.
 */
function paulus_upgrade_26217() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.62.17', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) && in_array( $opts['book_title'] ?? null, array( 'Paulus: Perosak Risalah Al-Masih', 'Paulus: Perosak Risalah al-Masih' ), true ) ) {
		$opts['book_title'] = 'Paulus Perosak Risalah Al-Masih';
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.62.17', false );
}
/**
 * One-time upgrade to 2.63.0: the phrases of the Links tab now come from the
 * shared map (inc/data/network-links.json). A site that saved the tab holds
 * the old 28-line default, which would shadow the map (the "Injīl" line led
 * to injil.help's home page); it is emptied when it is still that default,
 * and kept as the site's own lines when it was edited. The single limit
 * text_links_max gives way to ctx_own_max and ctx_sister_max.
 */
function paulus_upgrade_2630() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.63.0', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) ) {
		if ( paulus_ctx_is_retired_default( $opts['text_links_map'] ?? '' ) ) {
			$opts['text_links_map'] = '';
		}
		unset( $opts['text_links_max'] );
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.63.0', false );
}
/**
 * One-time upgrade to 2.65.4: the author's YouTube channel is linked at its
 * handle address. The channel field and the link in the author note change
 * only where they still hold an address the theme shipped; an address the
 * owner entered is kept.
 */
function paulus_upgrade_2654() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.65.4', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) ) {
		$new = paulus_defaults()['author_youtube'];
		$old = array( 'https://themuslimapologist.online', 'https://themuslimapologist.online/', 'https://www.youtube.com/TheMuslimApologist/videos' );
		if ( in_array( (string) ( $opts['author_youtube'] ?? '' ), $old, true ) ) {
			$opts['author_youtube'] = $new;
		}
		if ( isset( $opts['author_bio'] ) ) {
			foreach ( $old as $url ) {
				$opts['author_bio'] = str_replace( 'href="' . $url . '"', 'href="' . $new . '"', (string) $opts['author_bio'] );
			}
		}
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.65.4', false );
}

/**
 * One-time repair to 2.33.5: the structure sync of 2.30.0 to 2.33.4 saved the
 * options record through a sanitiser that blanked every field it was not
 * given, emptying fields a site had never saved itself. Restore the footer
 * description, the footer badges, the front-page search title and the hero
 * kicker, where they are still empty. Runs again under 2.33.6, so a site that
 * already took the 2.33.5 repair also gets the kicker back.
 */
function paulus_upgrade_2335() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.33.6', '>=' ) ) {
		return;
	}
	$opts = get_option( 'paulus_options' );
	if ( is_array( $opts ) ) {
		$defaults = paulus_defaults();
		foreach ( array( 'footer_blurb', 'footer_badges', 'site_seo_title', 'hero_kicker' ) as $key ) {
			if ( '' === trim( (string) ( $opts[ $key ] ?? '' ) ) ) {
				$opts[ $key ] = 'footer_badges' === $key ? paulus_legacy_footer_badges() : $defaults[ $key ];
			}
		}
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.33.6', false );
}

/**
 * One-time step to 2.75.0: the footer badge is no longer a default, since its
 * image loads from another server. A site whose saved options never held the
 * field showed the old default; write that value into its options, so its
 * footer stays as it was. A fresh install starts with no badge.
 */
function paulus_upgrade_2750() {
	if ( version_compare( (string) get_option( 'paulus_db_version', '0' ), '2.75.0', '>=' ) ) {
		return;
	}
	// An existing site is one whose content the installer has run on. Its
	// footer showed the old default whenever the field was unsaved, even with
	// no options record at all, so it gets that badge written in. A fresh
	// install (no content yet) starts with none.
	$opts = get_option( 'paulus_options' );
	$opts = is_array( $opts ) ? $opts : array();
	if ( false !== get_option( 'paulus_content_version' ) && ! array_key_exists( 'footer_badges', $opts ) ) {
		$opts['footer_badges'] = paulus_legacy_footer_badges();
		update_option( 'paulus_options', $opts );
	}
	update_option( 'paulus_db_version', '2.75.0', false );
}

/**
 * Run every one-time upgrade, in the order they were introduced.
 *
 * Gated once here, rather than on each individual upgrade function: an
 * unprivileged visitor loading any wp-admin screen (admin_init fires for
 * every logged-in user, not just administrators) can never trigger a
 * content or option write through these, since none of them otherwise
 * checked who was asking.
 */
function paulus_run_upgrades() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	paulus_upgrade();
	paulus_upgrade_131();
	paulus_upgrade_150();
	paulus_upgrade_160();
	paulus_upgrade_180();
	paulus_upgrade_190();
	paulus_upgrade_200();
	paulus_upgrade_220();
	paulus_upgrade_221();
	paulus_upgrade_240();
	paulus_upgrade_241();
	paulus_upgrade_292();
	paulus_upgrade_2111();
	paulus_upgrade_2191();
	paulus_upgrade_2335();
	paulus_upgrade_26217();
	paulus_upgrade_2630();
	paulus_upgrade_2654();
	paulus_upgrade_2750();
}
add_action( 'admin_init', 'paulus_run_upgrades' );
// Built in from three GPL plugins (see LICENSES.md and the README): unlist,
// search-permalinks and hide-login each use the plugin's own settings and
// stand down while the plugin is active.
foreach ( array_slice( paulus_theme_files(), 1 ) as $paulus_file ) {
	if ( ! paulus_require( $paulus_file ) ) {
		return;
	}
}
unset( $paulus_file );

/**
 * Preload the three fonts every page paints with above the fold, so the
 * browser fetches them alongside the stylesheets instead of after them.
 */
function paulus_preload_fonts() {
	// EB Garamond's main files (regular and semibold, without Greek): the
	// title panel's standfirst and the transliteration letters are set in
	// them, and found only through fonts.css they arrived late enough to
	// move the text as they swapped in.
	foreach ( array( 'sabon-next-lt-regular', 'eb-garamond-regular', 'eb-garamond-semibold', 'dubidam-bold', 'cinzel' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( PAULUS_URI . '/assets/fonts/' . $font . '.woff2' ) );
	}
}
add_action( 'wp_head', 'paulus_preload_fonts', 1 );

/**
 * The sizes attribute of the front page's portrait.
 *
 * @return string
 */
function paulus_hero_sizes() {
	return '(max-width: 700px) 92vw, (max-width: 1024px) 50vw, 640px';
}

/**
 * The sizes attribute of the image in a title panel: the full width on a
 * narrow screen, where the image stands above the text, and half the panel
 * beside it.
 *
 * @return string
 */
function paulus_panel_image_sizes() {
	return '(max-width: 860px) 100vw, 50vw';
}

/**
 * Preload the page's largest image, the one that decides when the page
 * looks loaded: the portrait on the front page, the featured image in an
 * article's or a page's title panel. Named in the head, it is fetched at
 * once instead of after the stylesheets, with the same srcset and sizes as
 * the image itself, so the browser picks the same file.
 */
function paulus_preload_lead_image() {
	if ( is_front_page() ) {
		$src   = paulus_hero_image_url( paulus_option( 'hero_image' ) );
		$set   = paulus_hero_srcset( $src );
		$sizes = paulus_hero_sizes();
	} elseif ( is_singular() && has_post_thumbnail() ) {
		$id    = get_post_thumbnail_id();
		$src   = wp_get_attachment_image_url( $id, 'large' );
		$set   = wp_get_attachment_image_srcset( $id, 'large' );
		$sizes = paulus_panel_image_sizes();
	} else {
		return;
	}
	if ( ! $src ) {
		return;
	}
	printf(
		'<link rel="preload" as="image" href="%s"%s fetchpriority="high">' . "\n",
		esc_url( $src ),
		$set ? ' imagesrcset="' . esc_attr( $set ) . '" imagesizes="' . esc_attr( $sizes ) . '"' : ''
	);
}
add_action( 'wp_head', 'paulus_preload_lead_image', 1 );

/**
 * Claim the structure sync. add_option() cannot add an option that exists, so
 * only one of two simultaneous requests gets the claim.
 *
 * @return bool Whether this request may run the sync.
 */
function paulus_sync_lock() {
	if ( add_option( 'paulus_sync_lock', time(), '', false ) ) {
		return true;
	}
	$held = (int) get_option( 'paulus_sync_lock' );
	if ( $held && time() - $held > MINUTE_IN_SECONDS ) {
		delete_option( 'paulus_sync_lock' );
		return add_option( 'paulus_sync_lock', time(), '', false );
	}
	return false;
}

/**
 * Keep the installed structure in step with the manifest.
 *
 * Runs whenever an administrator loads a page, admin or front end, and the
 * manifest's content_version differs from the one last applied. It adds new
 * articles and sections, updates labels, descriptions and the menu, and
 * never touches text that already exists. This replaces reliance on the
 * one-time version upgrades for structural changes.
 */
function paulus_sync_structure() {
	if ( ! current_user_can( 'edit_theme_options' ) || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	$target = (string) ( paulus_manifest()['content_version'] ?? '' );
	if ( '' === $target || (string) get_option( 'paulus_content_version' ) === $target ) {
		return;
	}
	if ( ! paulus_is_installed() ) {
		return;
	}
	paulus_sync_run( $target );
}
add_action( 'admin_init', 'paulus_sync_structure', 30 );
add_action( 'template_redirect', 'paulus_sync_structure' );

/**
 * Run one pass of the installer under the lock, and record the content
 * version it reached. Shared by the automatic sync above and the Install
 * or update button on Theme Options, so the two can never run at once and
 * a pass started by the button counts as done like any other.
 *
 * @param string $target The manifest's content version.
 * @return int|false|null Items created, false when a step failed, null
 *                        when another request holds the lock.
 */
function paulus_sync_run( $target ) {
	// A mutex: this can run on both admin_init and template_redirect, so two
	// requests landing close together must not both run the sync. Adding an
	// option that already exists fails, which makes the claim atomic; a lock
	// older than a minute belongs to a request that died, and is taken over.
	if ( ! paulus_sync_lock() ) {
		return null;
	}
	paulus_sync_note( 'text records' );
	// A fatal error PHP cannot catch (the time limit, memory) is recorded
	// with the stage reached, for the dashboard.
	register_shutdown_function( static function () {
		$e = error_get_last();
		$s = get_option( 'paulus_sync_status' );
		if ( $e && in_array( $e['type'], array( E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR ), true ) && is_array( $s ) && 'running' === ( $s['state'] ?? '' ) ) {
			paulus_sync_note( (string) $s['stage'], 'failed', $e['message'] );
			delete_option( 'paulus_sync_lock' );
		}
	} );
	try {
		// The records the install reads must be under the .json names; if
		// the rename cannot be saved, the pass is a failure and is retried.
		if ( paulus_rename_text_records() ) {
			paulus_sync_note( 'articles and pages' );
			$result = paulus_run_install();
		} else {
			$result = false;
			paulus_sync_note( 'text records', 'failed', __( 'The records of the shipped texts could not be saved under their new names; this is tried again on the next page load.', 'paulus' ) );
		}
	} catch ( Throwable $e ) {
		$result = false;
		$s      = get_option( 'paulus_sync_status' );
		paulus_sync_note( is_array( $s ) ? (string) $s['stage'] : '', 'failed', $e->getMessage() . ' (' . basename( $e->getFile() ) . ':' . $e->getLine() . ')' );
	}
	delete_option( 'paulus_sync_lock' );
	// Only a fully successful pass advances the recorded version: a
	// partial failure (a wp_insert_post error, say) is retried on the
	// next page load rather than being marked done.
	if ( false !== $result ) {
		if ( '' !== $target ) {
			update_option( 'paulus_content_version', $target, false );
		}
		if ( function_exists( 'paulus_supersede_record_count' ) ) {
			paulus_supersede_record_count();
		}
		paulus_sync_note( 'finished', 'done' );
	} else {
		$s = get_option( 'paulus_sync_status' );
		if ( is_array( $s ) && 'running' === ( $s['state'] ?? '' ) ) {
			paulus_sync_note( (string) $s['stage'], 'failed', __( 'A step reported an error; it is tried again on the next page load.', 'paulus' ) );
		}
	}
	return $result;
}

/**
 * Whether the reading progress bar is shown on the page being viewed: the
 * switch is on, and the page's kind (article, Journal entry, page) is one the
 * owner chose on Theme Options, Reading.
 *
 * @return bool
 */
function paulus_progress_bar_shown() {
	// Reading Progress Bar draws its own bar while it is active.
	if ( function_exists( 'rp_show_it' ) || ! paulus_option( 'read_progress' ) ) {
		return false;
	}
	if ( is_singular( 'paulus_journal' ) ) {
		return (bool) paulus_option( 'read_progress_journal' );
	}
	if ( is_singular( 'post' ) ) {
		return (bool) paulus_option( 'read_progress_posts' );
	}
	if ( is_page() && ! is_front_page() ) {
		return (bool) paulus_option( 'read_progress_pages' );
	}
	return false;
}

/**
 * Front-end assets.
 */
function paulus_enqueue_assets() {
	// The header menu depends on WordPress's navigation stylesheet (it hides the
	// menu button on wide screens and removes the list bullets). WordPress
	// prints it only when the block renders; if something on the site stops
	// that, load it here under its own handle.
	wp_enqueue_style( 'paulus-core-navigation', includes_url( 'blocks/navigation/style.min.css' ), array(), get_bloginfo( 'version' ) );
	wp_enqueue_style( 'paulus-fonts', PAULUS_URI . '/assets/css/fonts.css', array(), PAULUS_VERSION );
	// Load after the parent stylesheet (handle registered by Twenty Twenty-Five).
	wp_enqueue_style( 'paulus-schemes', PAULUS_URI . '/assets/css/schemes.css', array( 'twentytwentyfive-style', 'paulus-fonts' ), PAULUS_VERSION );
	wp_enqueue_style( 'paulus-theme', PAULUS_URI . '/assets/css/theme.css', array( 'paulus-schemes' ), PAULUS_VERSION );
	if ( paulus_option( 'ornament' ) ) {
		wp_enqueue_style( 'paulus-ornament', PAULUS_URI . '/assets/css/ornament.css', array( 'paulus-theme' ), PAULUS_VERSION );
	}
	wp_enqueue_style( 'paulus-print', PAULUS_URI . '/assets/css/print.css', array( 'paulus-theme' ), PAULUS_VERSION, 'print' );
	$paulus_content = is_singular() ? (string) get_post_field( 'post_content', get_queried_object_id() ) : '';
	if ( $paulus_content && ( has_shortcode( $paulus_content, 'paulus_figure' ) || preg_match( '#<a[^>]+href="[^"]+\.(?:jpe?g|png|webp|avif|gif)"[^>]*>\s*<img#i', $paulus_content ) ) ) {
		// The unminified Lightbox2 sources ship beside the minified ones;
		// SCRIPT_DEBUG serves them.
		$paulus_min = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';
		wp_enqueue_style( 'lightbox2', PAULUS_URI . '/assets/vendor/lightbox2/css/lightbox' . $paulus_min . '.css', array(), '2.12.0' );
		wp_enqueue_style( 'paulus-lightbox', PAULUS_URI . '/assets/css/lightbox.css', array( 'lightbox2' ), PAULUS_VERSION );
		wp_enqueue_script( 'lightbox2', PAULUS_URI . '/assets/vendor/lightbox2/js/lightbox' . $paulus_min . '.js', array( 'jquery' ), '2.12.0', array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_enqueue_script( 'paulus-lightbox', PAULUS_URI . '/assets/js/lightbox-init.js', array( 'lightbox2' ), PAULUS_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		$paulus_lb = array(
			/* translators: Lightbox2 placeholders: %1 is the figure number, %2 the number of figures. Keep both. */
			'albumLabel'        => __( 'Figure %1 of %2', 'paulus' ),
			'wrapAround'        => true,
			'fadeDuration'      => 250,
			'imageFadeDuration' => 250,
			'resizeDuration'    => 300,
			'positionFromTop'   => 40,
			'disableScrolling'  => true,
			'sanitizeTitle'     => true,
		);
		// lightbox-init.js applies these, after Lightbox2 has run, so both
		// scripts keep their defer strategy (an inline 'after' script made
		// WordPress load Lightbox2 blocking).
		wp_localize_script( 'paulus-lightbox', 'paulusLightbox', array( 'close' => __( 'Close', 'paulus' ), 'options' => $paulus_lb ) );
	}
	if ( is_singular() ) {
		wp_enqueue_script( 'paulus-reader', PAULUS_URI . '/assets/js/reader.js', array(), PAULUS_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		// The reading aids of Theme Options, Reading, with their labels.
		$paulus_reader = array(
			'progress' => paulus_progress_bar_shown(),
			'progressPosition' => 'bottom' === paulus_option( 'read_progress_position' ) ? 'bottom' : 'top',
			'progressHeight'   => max( 1, min( 12, (int) paulus_option( 'read_progress_height' ) ) ),
			'progressFg'       => (string) sanitize_hex_color( (string) paulus_option( 'read_progress_fg' ) ),
			'progressBg'       => (string) sanitize_hex_color( (string) paulus_option( 'read_progress_bg' ) ),
			'keys'     => (bool) paulus_option( 'read_keys' ),
			'memory'   => (bool) paulus_option( 'read_memory' ),
			'copy'     => (bool) paulus_option( 'read_copy' ),
			'top'      => (bool) paulus_option( 'read_top' ),
			'resume'   => __( 'Resume reading where you left off', 'paulus' ),
			'resumeAt' => __( 'Resume reading at', 'paulus' ),
			'dismiss'  => __( 'Dismiss', 'paulus' ),
			'copied'   => __( 'Link copied', 'paulus' ),
			'toTop'    => __( 'Back to top', 'paulus' ),
		);
		wp_add_inline_script( 'paulus-reader', 'window.paulusReader = ' . wp_json_encode( $paulus_reader ) . ';', 'before' );
	}
	if ( is_single() ) {
		wp_enqueue_script( 'paulus-print', PAULUS_URI . '/assets/js/print.js', array(), PAULUS_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}
add_action( 'wp_enqueue_scripts', 'paulus_enqueue_assets', 20 );

/**
 * Theme supports and translations.
 *
 * Twenty Twenty-Five, as a block theme, already gets a title tag from core;
 * declaring both supports here keeps them if the parent ever drops them. The
 * text domain is the theme slug, paulus, loaded from the theme's languages
 * folder when one is added, and from wp-content/languages/themes otherwise.
 */
function paulus_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	load_child_theme_textdomain( 'paulus', PAULUS_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'paulus_theme_setup' );

/**
 * Editor gets the same schemes and type.
 */
function paulus_editor_styles() {
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/schemes.css', 'assets/css/theme.css', 'assets/css/pullquote.css' ) );
}
add_action( 'after_setup_theme', 'paulus_editor_styles' );

/**
 * Give the block editor iframe the active scheme's own colours.
 *
 * schemes.css scopes every scheme to `body.paulus-scheme-*`, but nothing
 * ever adds that class inside the editor iframe: the `body_class` filter
 * below is a front-end template tag, never applied there. So although
 * add_editor_style() above does load schemes.css into the editor, none of
 * its selectors can ever match, and the editor always renders un-schemed.
 * This reads the active scheme's own declaration block straight out of
 * schemes.css and adds it to the editor settings' styles, unscoped.
 *
 * @param array $settings Block editor settings.
 * @return array
 */
function paulus_editor_scheme_style( $settings ) {
	$scheme = sanitize_html_class( paulus_option( 'scheme' ) );
	$file   = PAULUS_DIR . '/assets/css/schemes.css';
	if ( ! $scheme || ! file_exists( $file ) ) {
		return $settings;
	}
	$css = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$css = preg_replace( '#/\*.*?\*/#s', '', $css );
	$out = '';
	if ( preg_match( '/body\.paulus-scheme-' . preg_quote( $scheme, '/' ) . '\s*\{([^}]*)\}/', $css, $m ) ) {
		$out .= trim( $m[1] );
	}
	if ( preg_match( '/body:where\(\[class\*="paulus-scheme-"\]\)\s*\{([^}]*)\}/', $css, $m ) ) {
		$out .= ' ' . trim( $m[1] );
	}
	if ( '' === trim( $out ) ) {
		return $settings;
	}
	// Styles passed through the editor settings are loaded inside the
	// iframed canvas, and WordPress rewrites `body` to the canvas root.
	$settings['styles']   = $settings['styles'] ?? array();
	$settings['styles'][] = array( 'css' => 'body{' . $out . '}' );
	return $settings;
}
add_filter( 'block_editor_settings_all', 'paulus_editor_scheme_style' );

/**
 * Active color scheme as a body class. CSS in assets/css/schemes.css maps
 * each class onto the theme.json preset variables, so no inline CSS is needed.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function paulus_body_class( $classes ) {
	$classes[] = 'paulus-scheme-' . sanitize_html_class( paulus_option( 'scheme' ) );
	return $classes;
}
add_filter( 'body_class', 'paulus_body_class' );

/* Contextual in-content links. */
require_once get_stylesheet_directory() . '/inc/contextual-links.php';

/**
 * Mobile-first patches, loaded after the theme's own sheets (2.77.24).
 */
function paulus_enqueue_mobile_first() {
	wp_enqueue_style( 'paulus-mobile-first', PAULUS_URI . '/assets/css/mobile-first.css', array( 'paulus-theme' ), PAULUS_VERSION );
}
add_action( 'wp_enqueue_scripts', 'paulus_enqueue_mobile_first', 30 );

/**
 * Give a table or a code block in a page or post a way to scroll on its own on a
 * narrow screen, and a way for a keyboard to reach it. A bare table is wrapped in
 * a labelled group; the theme's own `paulus-table-wrap` boxes gain the same label and
 * a tab stop; a code block takes tabindex 0 unless it has one.
 *
 * @param string $html Rendered text.
 * @return string
 */
function paulus_content_scroll_regions( $html ) {
	if ( is_admin() || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$html = (string) $html;
	if ( false !== stripos( $html, '<table' ) ) {
		$label = esc_attr__( 'Table', 'paulus' );
		$attrs = ' role="group" tabindex="0" aria-label="' . $label . '"';
		$html  = (string) preg_replace_callback(
			'#<div\b[^>]*\b(?:paulus-table-wrap|paulus-scroll)\b[^>]*>(?:(?!</table>).)*</table>|<table\b.*?</table>#is',
			static function ( $m ) use ( $attrs ) {
				$chunk = $m[0];
				if ( 0 === stripos( $chunk, '<table' ) ) {
					return '<div class="paulus-scroll"' . $attrs . '>' . $chunk . '</div>';
				}
				// The theme's own wrapper: keep it, and make it reachable by keyboard.
				if ( preg_match( '#^<div\b[^>]*\btabindex\s*=#i', $chunk ) ) {
					return $chunk;
				}
				return (string) preg_replace( '#^<div\b#i', '<div' . $attrs, $chunk, 1 );
			},
			$html
		);
	}
	if ( false !== stripos( $html, '<pre' ) ) {
		$html = (string) preg_replace( '#<pre\b(?![^>]*\btabindex\s*=)#i', '<pre tabindex="0"', $html );
	}
	return $html;
}
add_filter( 'the_content', 'paulus_content_scroll_regions', 25 );
