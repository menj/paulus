<?php
/**
 * Search: meta descriptions, Open Graph, structured data, 404, sitemap.
 * Everything here steps aside when a dedicated SEO plugin is active.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether an SEO plugin is handling the head.
 *
 * @return bool
 */
function paulus_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || paulus_rank_math_active() || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Is Rank Math running?
 *
 * @return bool
 */
function paulus_rank_math_active() {
	if ( ! class_exists( 'RankMath' ) ) {
		return false;
	}
	// Rank Math keeps its whole front end off (no title, description,
	// robots, Open Graph or schema) until its setup wizard is completed or
	// skipped. While it is in that state the theme does not stand down for
	// it, or the page would carry none of these at all.
	if ( class_exists( '\\RankMath\\Helper' ) && method_exists( '\\RankMath\\Helper', 'is_invalid_registration' ) && \RankMath\Helper::is_invalid_registration() ) {
		return false;
	}
	return true;
}

/**
 * Does a Rank Math graph already carry one of these schema types?
 *
 * Rank Math may use a subtype (BlogPosting for Article, NewsMediaOrganization
 * for Organization) and @type may itself be an array, so every candidate is
 * compared against the flattened list.
 *
 * @param array $data  Rank Math's entities.
 * @param array $types Type names that would count as "already covered".
 * @return bool
 */
function paulus_schema_type_present( $data, $types ) {
	foreach ( (array) $data as $entity ) {
		if ( ! is_array( $entity ) || ! isset( $entity['@type'] ) ) {
			continue;
		}
		foreach ( (array) $entity['@type'] as $type ) {
			if ( in_array( $type, $types, true ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * The "Format" admin field ("Paperback", "Hardcover", "E-book"…) as the
 * schema.org bookFormat URI it names, rather than a value hard-coded
 * regardless of what the field actually says.
 *
 * @param string $format Free-text format, as entered under Theme Options.
 * @return string
 */
function paulus_book_format_uri( $format ) {
	$map = array(
		'paperback' => 'https://schema.org/Paperback',
		'hardcover' => 'https://schema.org/Hardcover',
		'hardback'  => 'https://schema.org/Hardcover',
		'e-book'    => 'https://schema.org/EBook',
		'ebook'     => 'https://schema.org/EBook',
		'audiobook' => 'https://schema.org/AudiobookFormat',
	);
	foreach ( $map as $needle => $uri ) {
		if ( false !== stripos( (string) $format, $needle ) ) {
			return $uri;
		}
	}
	return 'https://schema.org/Paperback';
}

/**
 * The "Language" admin field as a BCP 47 code for schema.org. The field is
 * free text ("Malay (Bahasa Melayu)" by default), so a code is used as
 * given, a recognised language name is mapped, and anything else falls
 * back rather than publishing free text where a code is expected.
 *
 * @param string $value    Field value.
 * @param string $fallback Code to use when the value isn't recognised.
 * @return string
 */
function paulus_language_code( $value, $fallback ) {
	$value = trim( (string) $value );
	if ( preg_match( '/^[a-z]{2,3}(-[A-Za-z0-9]{2,8})*$/', $value ) ) {
		return $value;
	}
	$names = array(
		'malay'      => 'ms',
		'melayu'     => 'ms',
		'english'    => 'en',
		'indonesian' => 'id',
		'arabic'     => 'ar',
	);
	foreach ( $names as $name => $code ) {
		if ( false !== stripos( $value, $name ) ) {
			return $code;
		}
	}
	return $fallback;
}

/**
 * Length limits for search snippets. Every title reads
 * "<page title> | <site name>" in at most PAULUS_TITLE_MAX characters;
 * every description stays at or under PAULUS_META_MAX.
 */
const PAULUS_TITLE_MAX = 50;
const PAULUS_META_MAX  = 130;

/**
 * Trim text to a length at a word boundary, without an ellipsis.
 *
 * @param string $text  Text.
 * @param int    $limit Maximum characters.
 * @return string
 */
function paulus_fit( $text, $limit ) {
	$text = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	if ( paulus_ulen( $text ) <= $limit ) {
		return $text;
	}
	$cut = paulus_usubstr( $text, 0, $limit + 1 );
	$cut = preg_match( '/^(.*)\s/su', $cut, $m ) ? $m[1] : paulus_usubstr( $text, 0, $limit );
	return rtrim( $cut, ' ,;:-' );
}

/**
 * The page's own part of the title, before " | <site name>": the short
 * search title stored on the article, page or section when there is one,
 * otherwise its ordinary name.
 *
 * @return string
 */
function paulus_title_part() {
	if ( is_front_page() ) {
		return (string) paulus_option( 'site_seo_title' );
	}
	if ( is_singular() ) {
		$short = get_post_meta( get_queried_object_id(), '_paulus_seo_title', true );
		return $short ? $short : wp_strip_all_tags( single_post_title( '', false ) );
	}
	if ( is_category() ) {
		$term  = get_queried_object();
		$short = get_term_meta( $term->term_id, 'paulus_seo_title', true );
		return $short ? $short : $term->name;
	}
	if ( is_tag() ) {
		// Tags are stored in lower case; the title starts with a capital.
		$name = (string) single_tag_title( '', false );
		return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( mb_substr( $name, 0, 1 ) ) . mb_substr( $name, 1 ) : ucfirst( $name );
	}
	if ( is_post_type_archive( 'paulus_journal' ) ) {
		$period = paulus_journal_period();
		/* translators: 1: Journal title, 2: month and year, or year. */
		return $period ? sprintf( __( '%1$s: %2$s', 'paulus' ), paulus_option( 'journal_title' ), $period ) : (string) paulus_option( 'journal_title' );
	}
	if ( is_search() ) {
		/* translators: %s: search terms. */
		return sprintf( __( 'Search: %s', 'paulus' ), wp_strip_all_tags( get_search_query( false ) ) );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'paulus' );
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() );
	}
	return '';
}

/**
 * Full title for the current view: "<page title> | <site name>", at most
 * PAULUS_TITLE_MAX characters. A page part too long for the limit is cut at
 * a word boundary; the site name is never cut.
 *
 * @return string
 */
function paulus_seo_title() {
	$site = get_bloginfo( 'name' );
	$sep  = ' | ';
	$part = paulus_title_part();
	if ( '' === $part || $part === $site ) {
		return $site;
	}
	// The second and later pages of an archive are pages of their own and
	// say so, rather than repeating the first page's title. The page number
	// counts toward the limit, so the title is fitted around it.
	$paged  = max( 1, (int) get_query_var( 'paged' ) );
	/* translators: %d: page number. */
	$suffix = $paged > 1 && ! is_singular() ? sprintf( __( ', page %d', 'paulus' ), $paged ) : '';
	$room   = PAULUS_TITLE_MAX - paulus_ulen( $sep . $site ) - paulus_ulen( $suffix );
	// A site name so long that it leaves the page under ten characters gives
	// way: the page's own title (and page number) within the limit matters
	// more than the site name, and the limit always holds.
	if ( $room < 10 ) {
		$room = PAULUS_TITLE_MAX - paulus_ulen( $suffix );
		return paulus_fit( $part, max( 1, $room ) ) . $suffix;
	}
	return paulus_fit( $part, $room ) . $suffix . $sep . $site;
}
add_filter( 'pre_get_document_title', 'paulus_seo_title', 99 );

/**
 * Meta description for the current view: the stored one on articles,
 * pages and sections, the front-page option, otherwise the excerpt or the
 * section description, always within PAULUS_META_MAX characters.
 *
 * @return string
 */
function paulus_meta_description() {
	$meta = '';
	if ( is_front_page() ) {
		$meta = paulus_option( 'site_meta' );
	} elseif ( is_singular() ) {
		$meta = get_post_meta( get_queried_object_id(), '_paulus_meta', true );
		if ( ! $meta && has_excerpt( get_queried_object_id() ) ) {
			$meta = wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) );
		}
	} elseif ( is_post_type_archive( 'paulus_journal' ) ) {
		$period = paulus_journal_period();
		/* translators: %s: month and year, or year. */
		if ( $period && ! get_query_var( 'journal_monthnum' ) ) {
			/* translators: %s: year. */
			$period = sprintf( __( 'the year %s', 'paulus' ), $period );
		}
		/* translators: %s: month and year, or "the year" and a year. */
		$meta = $period ? sprintf( __( 'Journal entries from %s: replies to missionary claims, notes on new sources and news of the case. Read them in order.', 'paulus' ), $period ) : paulus_option( 'journal_meta' );
	} elseif ( is_category() || is_tag() ) {
		$term = get_queried_object();
		$meta = get_term_meta( $term->term_id, 'paulus_meta', true );
		if ( ! $meta ) {
			$meta = wp_strip_all_tags( term_description( $term ) );
		}
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( '' !== (string) $meta && $paged > 1 && ! is_singular() ) {
		/* translators: 1: page number, 2: the description. */
		$meta = sprintf( __( 'Page %1$d. %2$s', 'paulus' ), $paged, $meta );
	}
	return paulus_fit( $meta, PAULUS_META_MAX );
}

/**
 * The same title and description when an SEO plugin writes the head, so
 * every page follows one format whichever plugin is active. Only titles
 * and descriptions are replaced; the plugin keeps everything else.
 *
 * @param string $value The plugin's value.
 * @return string
 */
function paulus_plugin_title( $value ) {
	if ( is_admin() || '' !== paulus_rank_math_own( 'rank_math_title' ) ) {
		return $value;
	}
	return paulus_seo_title();
}

/**
 * A title or description the owner set in Rank Math's own box for the post,
 * page or section being viewed, or ''. Rank Math stores them as
 * rank_math_title and rank_math_description, on the post or the term.
 *
 * @param string $key Rank Math's meta key.
 * @return string
 */
function paulus_rank_math_own( $key ) {
	if ( ! paulus_rank_math_active() ) {
		return '';
	}
	if ( is_singular() ) {
		return trim( (string) get_post_meta( get_queried_object_id(), $key, true ) );
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return trim( (string) get_term_meta( get_queried_object_id(), $key, true ) );
	}
	return '';
}

/**
 * Plugin description filter: the theme's description when it has one.
 *
 * @param string $value The plugin's value.
 * @return string
 */
function paulus_plugin_description( $value ) {
	if ( is_admin() || '' !== paulus_rank_math_own( 'rank_math_description' ) ) {
		return $value;
	}
	$desc = paulus_meta_description();
	return '' !== $desc ? $desc : paulus_fit( $value, PAULUS_META_MAX );
}
foreach ( array( 'rank_math/frontend/title', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/twitter_title', 'wpseo_title', 'wpseo_opengraph_title', 'wpseo_twitter_title' ) as $paulus_hook ) {
	add_filter( $paulus_hook, 'paulus_plugin_title', 99 );
}
foreach ( array( 'rank_math/frontend/description', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description', 'wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description' ) as $paulus_hook ) {
	add_filter( $paulus_hook, 'paulus_plugin_description', 99 );
}
unset( $paulus_hook );

/**
 * The address of the archive being viewed, with its page number: a section
 * (category), the Journal (post type archive), a tag or term, an author, a
 * date. Empty on any other view.
 *
 * @return string
 */
function paulus_archive_url() {
	$url = '';
	if ( is_category() || is_tag() || is_tax() ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( is_post_type_archive( 'paulus_journal' ) && get_query_var( 'journal_year' ) && function_exists( 'paulus_journal_url' ) ) {
		// A year or month of the Journal is a page of its own.
		$url = paulus_journal_url( (int) get_query_var( 'journal_year' ), (int) get_query_var( 'journal_monthnum' ) );
	} elseif ( is_post_type_archive() ) {
		$url = get_post_type_archive_link( (string) get_query_var( 'post_type' ) );
	} elseif ( is_author() ) {
		$url = get_author_posts_url( (int) get_query_var( 'author' ) );
	} elseif ( is_day() ) {
		$url = get_day_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ), (int) get_query_var( 'day' ) );
	} elseif ( is_month() ) {
		$url = get_month_link( (int) get_query_var( 'year' ), (int) get_query_var( 'monthnum' ) );
	} elseif ( is_year() ) {
		$url = get_year_link( (int) get_query_var( 'year' ) );
	}
	if ( ! is_string( $url ) || '' === $url ) {
		return '';
	}
	// The second and later pages are addresses of their own; a canonical
	// that always named the first page would hide them from search engines.
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( $paged > 1 ) {
		$url = get_pagenum_link( $paged );
	}
	return $url;
}

/**
 * Head tags: description, Open Graph, Twitter card, canonical is WP's own.
 */
function paulus_head_meta() {
	if ( paulus_seo_plugin_active() ) {
		return;
	}
	$desc  = paulus_meta_description();
	$title = wp_get_document_title();
	$url   = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : paulus_archive_url() );
	$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : paulus_image_url( 'paul-portrait' );
	// Link previews take the JPEG copy: social networks do not show AVIF.
	$image = paulus_social_for_url( $image ) ? paulus_social_for_url( $image ) : paulus_social_image_url( 'paul-portrait' );
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_single() ? 'article' : 'website' );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $url && ! is_wp_error( $url ) ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	}
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action( 'wp_head', 'paulus_head_meta', 5 );

/**
 * Canonical link for views WordPress core doesn't cover on its own: core's
 * rel_canonical() only ever outputs a <link> for is_singular(). Category
 * archives and search results get no canonical tag at all without a
 * plugin — og:url above already computes a URL for the former, which
 * isn't a substitute (a canonical link, not an Open Graph property, is
 * what tells search engines which URL is authoritative).
 */
/**
 * The address of the search results being viewed, with the page number from
 * the second page on (the clean address where the site uses one).
 *
 * @return string
 */
function paulus_search_url() {
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	return $paged > 1 ? get_pagenum_link( $paged ) : get_search_link();
}

function paulus_canonical_link() {
	if ( paulus_seo_plugin_active() || is_singular() ) {
		return;
	}
	$url = is_front_page() ? home_url( '/' ) : ( is_search() ? paulus_search_url() : paulus_archive_url() );
	if ( $url && ! is_wp_error( $url ) ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
}
add_action( 'wp_head', 'paulus_canonical_link', 5 );

/**
 * The canonical of a Journal year or month under an SEO plugin. Rank Math and
 * Yoast give every view of a post type archive the address of the archive, so
 * /journal/2026/12/ would name /journal/; each view names itself instead.
 *
 * @param string $url Canonical the plugin worked out.
 * @return string
 */
function paulus_journal_canonical( $url ) {
	if ( ! is_post_type_archive( 'paulus_journal' ) || ! get_query_var( 'journal_year' ) ) {
		return $url;
	}
	return paulus_archive_url() ?: $url;
}
add_filter( 'rank_math/frontend/canonical', 'paulus_journal_canonical' );
add_filter( 'wpseo_canonical', 'paulus_journal_canonical' );

/**
 * Put the Journal in Rank Math's XML sitemap, once. Rank Math lists a post
 * type only when its own setting for it is on, and it sets that for the types
 * it finds when it is first installed. `paulus_journal_sitemap` records that
 * this has been done, so the owner can switch the setting off afterwards.
 */
function paulus_journal_sitemap_on() {
	if ( get_option( 'paulus_journal_sitemap' ) || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$settings = get_option( 'rank-math-options-sitemap' );
	if ( ! is_array( $settings ) || ! $settings ) {
		return; // Rank Math has not been set up yet.
	}
	if ( 'on' !== ( $settings['pt_paulus_journal_sitemap'] ?? '' ) ) {
		$settings['pt_paulus_journal_sitemap'] = 'on';
		update_option( 'rank-math-options-sitemap', $settings );
		if ( is_callable( array( '\\RankMath\\Sitemap\\Cache', 'invalidate_storage' ) ) ) {
			\RankMath\Sitemap\Cache::invalidate_storage();
		}
	}
	update_option( 'paulus_journal_sitemap', 1, false );
}
add_action( 'admin_init', 'paulus_journal_sitemap_on' );

/**
 * The site has one author, so WordPress's author archive would only repeat
 * the sections' listings under a second address. It sends the visitor to
 * the author's page (else the front page), permanently; the users are left
 * out of the XML sitemap; and the date archives of articles, which repeat
 * the listings too, ask not to be indexed (the Journal's own month and
 * year pages, with descriptions of their own, are not date archives).
 */
function paulus_author_archive_redirect() {
	$url = paulus_author_redirect_url();
	// Without Rank Math's Redirections there is no 301 (inc/redirects.php), and
	// WordPress's own canonical redirect would send ?author=N on to
	// /author/<login>/ and name the login, and /author/<login>/ names it too:
	// both answer 404 instead.
	if ( '' !== $url && ! is_admin() && function_exists( 'paulus_rm_redirections_ready' ) && ! paulus_rm_redirections_ready() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
		return;
	}
	if ( '' !== $url ) {
		paulus_redirect( $url );
	}
}

/**
 * Where an author address goes: the author archive, and for a visitor who
 * is not logged in any ?author=N, which redirect_canonical would otherwise
 * send on to /author/<login>/ and so name the login, also when no such user
 * exists. Rank Math asks for it too (inc/redirects.php).
 *
 * @return string The address, or '' when the request is not an author address.
 */
function paulus_author_redirect_url() {
	$by_query = function_exists( 'paulus_hide_authors' ) && paulus_hide_authors() && ! is_admin() && isset( $_GET['author'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only to refuse it.
	if ( ! $by_query && ! is_author() ) {
		return '';
	}
	$about = get_page_by_path( 'about-the-author' );
	return $about && 'publish' === $about->post_status ? get_permalink( $about ) : home_url( '/' );
}
// Before redirect_canonical (priority 10), which would first send ?author=N
// on to /author/<login>/, telling anyone who asks the login name of each
// user; it also leaves no author archive for Rank Math's author snippet,
// which warns there when author archives are switched off in its settings.
add_action( 'template_redirect', 'paulus_author_archive_redirect', 0 );
add_filter( 'wp_sitemaps_add_provider', static function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'wp_robots', static function ( $robots ) {
	return is_date() && ! is_post_type_archive( 'paulus_journal' ) ? wp_robots_no_robots( $robots ) : $robots;
} );
// The 404 page is not indexed; its links are still followed.
add_filter( 'wp_robots', static function ( $robots ) {
	if ( is_404() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );
// Rank Math removes every wp_robots filter on the front end, so the same
// choice goes through its own robots filter too.
add_filter( 'rank_math/frontend/robots', static function ( $robots ) {
	if ( ( is_date() && ! is_post_type_archive( 'paulus_journal' ) ) || is_404() ) {
		$robots['index'] = 'noindex';
	}
	return $robots;
} );
/**
 * Whether the theme serves its own image sitemap. Rank Math and Yoast SEO
 * list each page's images in their own sitemaps, so the theme leaves the job
 * to them.
 *
 * @return bool
 */
function paulus_image_sitemap_enabled() {
	return ! defined( 'RANK_MATH_VERSION' ) && ! defined( 'WPSEO_VERSION' ) && (bool) get_option( 'blog_public' ) && (bool) apply_filters( 'paulus_image_sitemap', true );
}

/**
 * The images of one post or page, as absolute URLs: the featured image, the
 * photographs placed with [paulus_figure] and the theme's own images in the
 * text.
 *
 * @param WP_Post $post Post.
 * @return string[]
 */
function paulus_image_sitemap_images( $post ) {
	$images = array();
	$thumb  = get_the_post_thumbnail_url( $post, 'full' );
	if ( $thumb ) {
		$images[] = $thumb;
	}
	$content = (string) $post->post_content;
	// Read [paulus_figure] the way WordPress does, so attribute order and quoting do not matter.
	if ( preg_match_all( '/' . get_shortcode_regex( array( 'paulus_figure' ) ) . '/', $content, $m, PREG_SET_ORDER ) ) {
		$figs = function_exists( 'paulus_figures' ) ? paulus_figures() : array();
		foreach ( $m as $tag ) {
			if ( '[' === $tag[1] && ']' === $tag[6] ) {
				continue; // Escaped [[paulus_figure]].
			}
			$atts = shortcode_parse_atts( $tag[3] );
			$name = is_array( $atts ) && isset( $atts['name'] ) ? (string) $atts['name'] : '';
			if ( '' !== $name && isset( $figs[ $name ] ) ) {
				$images[] = PAULUS_URI . '/assets/images/church/' . $name . '.avif';
			}
		}
	}
	if ( preg_match_all( '#<img[^>]+src="([^"]+)"#i', $content, $m ) ) {
		foreach ( $m[1] as $src ) {
			$src = html_entity_decode( $src, ENT_QUOTES );
			if ( 0 === strpos( $src, home_url( '/' ) ) || 0 === strpos( $src, PAULUS_URI ) ) {
				$images[] = $src;
			}
		}
	}
	return array_values( array_unique( $images ) );
}

/**
 * Serves /sitemap-images.xml: every published article, Journal entry and
 * page with its images, in the image sitemap format the guide recommends.
 *
 * @param WP $wp Request.
 */
function paulus_serve_image_sitemap( $wp ) {
	if ( 'sitemap-images.xml' !== $wp->request || ! paulus_image_sitemap_enabled() ) {
		return;
	}
	$types = array( 'post', 'page' );
	if ( post_type_exists( 'paulus_journal' ) ) {
		$types[] = 'paulus_journal';
	}
	// Read in batches of 200 so no published entry is left out.
	$posts = array();
	for ( $page = 1; ; $page++ ) {
		$batch = get_posts(
			array(
				'post_type'      => $types,
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'paged'          => $page,
				'has_password'   => false,
				'orderby'        => 'modified',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);
		$posts = array_merge( $posts, $batch );
		if ( count( $batch ) < 200 ) {
			break;
		}
	}
	status_header( 200 );
	header( 'Content-Type: application/xml; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex, follow' );
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
	foreach ( $posts as $post ) {
		$images = paulus_image_sitemap_images( $post );
		if ( ! $images ) {
			continue;
		}
		echo "\t<url>\n\t\t<loc>" . esc_url( get_permalink( $post ) ) . "</loc>\n";
		foreach ( $images as $image ) {
			echo "\t\t<image:image><image:loc>" . esc_url( $image ) . "</image:loc></image:image>\n";
		}
		echo "\t</url>\n";
	}
	echo "</urlset>\n";
	exit;
}
add_action( 'parse_request', 'paulus_serve_image_sitemap', 1 );
add_filter( 'robots_txt', static function ( $output, $public ) {
	if ( $public && paulus_image_sitemap_enabled() ) {
		$output .= "\nSitemap: " . esc_url_raw( home_url( '/sitemap-images.xml' ) ) . "\n";
	}
	return $output;
}, 20, 2 );
// The author archive redirects to the author's page, so Rank Math's author
// sitemap, if switched on, lists no one: a user query for ID 0 matches none.
add_filter( 'rank_math/sitemap/author/query', static function ( $args ) {
	$args['include'] = array( 0 );
	return $args;
} );

/**
 * Structured data: breadcrumbs on articles, the book on its page.
 */
function paulus_structured_data() {
	if ( paulus_seo_plugin_active() ) {
		return;
	}
	paulus_print_schema_graph();
}
add_action( 'wp_head', 'paulus_structured_data', 6 );

/**
 * Build and print the theme's own full graph: the plugin-free case, and the
 * fallback when Rank Math is active but publishing no graph of its own.
 */
function paulus_print_schema_graph() {
	$home   = home_url( '/' );
	$org_id = $home . '#publisher';
	$web_id = $home . '#website';
	$per_id = $home . '#author';
	$author = array( '@id' => $per_id );
	$pub    = array( '@id' => $org_id );
	$graph  = array();

	$graph[] = array( '@id' => $org_id ) + paulus_org_schema();
	$graph[] = array( '@id' => $per_id ) + paulus_person_schema();
	$graph[] = array( '@id' => $web_id ) + paulus_website_schema( $pub );

	$crumbs = paulus_breadcrumb_schema();
	if ( $crumbs ) {
		$graph[] = $crumbs;
	}
	if ( is_single() ) {
		$graph[] = array( '@id' => get_permalink() . '#article' ) + paulus_article_schema( $author, $pub, array( '@id' => $web_id ) );
	}
	if ( is_page( 'the-book' ) ) {
		$graph[] = paulus_book_schema( $author, $pub );
	}
	$page = paulus_webpage_schema( array( '@id' => $web_id ) );
	if ( $page ) {
		$graph[] = $page;
	}
	$list = paulus_itemlist_schema();
	if ( $list ) {
		$graph[] = $list;
	}
	foreach ( paulus_figure_images_schema() as $img ) {
		$graph[] = $img;
	}
	// Deepen every node and add the components the page holds.
	paulus_print_json_ld( array_values( paulus_schema_deepen( $graph ) ) );
}

/**
 * Organization: the publisher.
 *
 * @return array
 */
function paulus_org_schema() {
	$org = array(
		'@type' => 'Organization',
		'name'  => paulus_option( 'pub_name' ),
		'url'   => paulus_option( 'pub_url' ),
		// The publisher's own logo, not the book cover: Google expects an
		// organisation logo here, and a cover is a different thing.
		'logo'  => array(
			'@type'  => 'ImageObject',
			'url'    => PAULUS_URI . '/assets/images/publisher-logo.webp',
			'width'  => 500,
			'height' => 500,
		),
	);
	if ( paulus_option( 'pub_email' ) ) {
		$org['email'] = paulus_option( 'pub_email' );
	}
	if ( paulus_option( 'pub_phone' ) ) {
		$org['telephone'] = paulus_phone_e164( paulus_option( 'pub_phone' ) );
	}
	if ( paulus_option( 'pub_address' ) ) {
		$org['address'] = paulus_address_schema( paulus_option( 'pub_address' ) );
	}
	return $org;
}

/**
 * Whether a value is an absolute http(s) address. sameAs takes URLs only:
 * Rank Math has been seen to put the author's plain name there, which the
 * Schema Markup Validator rejects with TYPE_CONVERSION_FAILED.
 *
 * @param mixed $url Candidate.
 * @return bool
 */
function paulus_is_http_url( $url ) {
	if ( ! is_string( $url ) ) {
		return false;
	}
	$url = trim( $url );
	return (bool) preg_match( '#^https?://[^\s/?\#]+#i', $url ) && false !== filter_var( $url, FILTER_VALIDATE_URL );
}

/**
 * Walk a JSON-LD structure, nested nodes included, and fix two values
 * Rank Math gets wrong: isAccessibleForFree comes as "1" (INVALID_BOOLEAN)
 * and is cast to a real boolean, and sameAs keeps only http(s) addresses.
 *
 * @param mixed $data Graph, node or value.
 * @return mixed
 */
function paulus_schema_fix_values( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	foreach ( $data as $k => $v ) {
		if ( 'isAccessibleForFree' === $k && ! is_bool( $v ) ) {
			// "1", "true", "yes" and 1 are true; "0", "false", "no", "" and 0 false.
			$data[ $k ] = is_string( $v ) ? in_array( strtolower( trim( $v ) ), array( '1', 'true', 'yes' ), true ) : (bool) $v;
		} elseif ( 'sameAs' === $k ) {
			$same = paulus_same_as( $v );
			if ( $same ) {
				$data[ $k ] = is_array( $v ) ? $same : $same[0];
			} else {
				unset( $data[ $k ] );
			}
		} elseif ( is_array( $v ) ) {
			$data[ $k ] = paulus_schema_fix_values( $v );
		}
	}
	return $data;
}

/**
 * A sameAs list with one entry per page, the first spelling kept: the
 * scheme and host are compared without case and the final slash is
 * ignored (https://menj.blog and https://menj.blog/ are one page), while
 * the path keeps its case. This site's own address is dropped: sameAs
 * names other pages about the same thing.
 *
 * @param array $urls Addresses.
 * @return array
 */
function paulus_same_as( $urls ) {
	$urls = array_map( static function ( $u ) {
		return is_string( $u ) ? trim( $u ) : $u;
	}, (array) $urls );
	$urls = array_filter( $urls, 'paulus_is_http_url' );
	$key  = static function ( $url ) {
		$url = untrailingslashit( trim( (string) $url ) );
		return preg_replace_callback( '#^[a-z][a-z0-9+.-]*://[^/?\#]*#i', static function ( $m ) {
			return strtolower( $m[0] );
		}, $url );
	};
	$home = $key( home_url( '/' ) );
	$list = array();
	foreach ( $urls as $url ) {
		$k = $key( $url );
		if ( '' !== $k && $home !== $k && ! isset( $list[ $k ] ) ) {
			$list[ $k ] = $url;
		}
	}
	return array_values( $list );
}

if ( ! defined( 'PAULUS_SCHEMA_AUTHOR_NAME' ) ) {
	define( 'PAULUS_SCHEMA_AUTHOR_NAME', 'Mohd Elfie Nieshaem Juferi' );
}
if ( ! defined( 'PAULUS_SCHEMA_AUTHOR_URL' ) ) {
	define( 'PAULUS_SCHEMA_AUTHOR_URL', 'https://menj.bio' );
}

/**
 * Person: the author, shared by every article and the book.
 *
 * @return array
 */
function paulus_person_schema() {
	// The owner ruled on 4 November 2026 that the structured data names
	// him, with https://menj.bio as the address, whatever the visible
	// byline option holds. His other sites stay in sameAs below.
	$person = array(
		'@type' => 'Person',
		'name'  => PAULUS_SCHEMA_AUTHOR_NAME,
		'url'   => PAULUS_SCHEMA_AUTHOR_URL,
	);
	// The pages about the author listed in Theme Options come first, then
	// the author's own sites.
	$same = preg_split( '/\s+/', trim( (string) paulus_option( 'author_same_as' ) ), -1, PREG_SPLIT_NO_EMPTY );
	$same = array_filter( array_map( 'esc_url_raw', $same ) );
	foreach ( array( 'author_home', 'author_url', 'author_youtube' ) as $paulus_key ) {
		if ( paulus_option( $paulus_key ) ) {
			$same[] = paulus_option( $paulus_key );
		}
	}
	// The social profiles from Theme Options join the author's own sites in
	// sameAs, which is what that property is for.
	foreach ( paulus_social_profiles() as $profile ) {
		$same[] = $profile[2];
	}
	// https://menj.bio always ends the list (owner rule, 4 November 2026).
	$same[] = PAULUS_SCHEMA_AUTHOR_URL;
	$person['sameAs'] = paulus_same_as( $same );
	if ( function_exists( 'paulus_author_portrait_url' ) && paulus_author_portrait_url() ) {
		$person['image'] = paulus_author_portrait_url();
	}
	if ( paulus_option( 'author_bio' ) ) {
		// The bio may contain links; schema.org wants plain text.
		$person['description'] = wp_strip_all_tags( paulus_option( 'author_bio' ) );
	}
	return $person;
}

/**
 * WebSite.
 *
 * @param array $publisher Publisher reference.
 * @return array
 */
function paulus_website_schema( $publisher ) {
	return array(
		'@type'      => 'WebSite',
		'url'        => home_url( '/' ),
		'name'       => get_bloginfo( 'name' ),
		'inLanguage' => paulus_site_language(),
		'publisher'  => $publisher,
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);
}

/**
 * The site's language as a BCP 47 code, from its own locale rather than a
 * fixed value.
 *
 * @return string
 */
function paulus_site_language() {
	return str_replace( '_', '-', get_bloginfo( 'language' ) ) ?: 'en';
}

/**
 * BreadcrumbList for everything below the front page, or an empty array.
 *
 * @return array
 */
function paulus_breadcrumb_schema() {
	$crumbs = array( array( __( 'Home', 'paulus' ), home_url( '/' ) ) );
	if ( is_category() ) {
		$crumbs[] = array( get_queried_object()->name, get_term_link( get_queried_object() ) );
	} elseif ( is_single() ) {
		$part = paulus_part_of( get_the_ID() );
		if ( $part ) {
			$crumbs[] = array( $part->name, get_term_link( $part ) );
		}
		$crumbs[] = array( get_the_title(), get_permalink() );
	} elseif ( is_page() ) {
		$post = get_post();
		if ( $post->post_parent ) {
			$crumbs[] = array( get_the_title( $post->post_parent ), get_permalink( $post->post_parent ) );
		}
		$crumbs[] = array( get_the_title(), get_permalink() );
	}
	if ( count( $crumbs ) < 2 ) {
		return array();
	}
	$list = array();
	foreach ( $crumbs as $i => $c ) {
		$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] );
	}
	return array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
}

/**
 * Article, with image metadata.
 *
 * @param array      $author    Author reference.
 * @param array      $publisher Publisher reference.
 * @param array|null $website   WebSite reference, when one is in the graph.
 * @return array
 */
function paulus_article_schema( $author, $publisher, $website = null ) {
	$post  = get_post();
	$image = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : paulus_image_url( 'paul-portrait' );
	$slug  = has_post_thumbnail() ? (string) array_search( (int) get_post_thumbnail_id(), array_map( 'intval', (array) get_option( 'paulus_attachments', array() ) ), true ) : 'paul-portrait';
	$alt   = paulus_image_alts()[ $slug ] ?? '';
	$part  = paulus_part_of( $post->ID );
	$art   = array(
		'@type'            => 'Article',
		'mainEntityOfPage' => get_permalink(),
		'headline'         => get_the_title(),
		'description'      => paulus_meta_description(),
		'author'           => $author,
		'publisher'        => $publisher,
		'datePublished'    => get_the_date( 'c' ),
		'dateModified'     => get_the_modified_date( 'c' ),
		'inLanguage'       => paulus_site_language(),
		'wordCount'        => paulus_word_count( $post->post_content ),
		'image'            => paulus_article_image_schema( $image, $alt, $author ),
		'isBasedOn'        => array( '@type' => 'Book', 'name' => paulus_option( 'book_title' ), 'isbn' => paulus_option( 'book_isbn' ), 'author' => $author ),
	);
	if ( $website ) {
		$art['isPartOf'] = $website;
	}
	if ( $part ) {
		$art['articleSection'] = $part->name;
	}
	if ( function_exists( 'paulus_tags_keywords' ) && '' !== paulus_tags_keywords( $post->ID ) ) {
		$art['keywords'] = paulus_tags_keywords( $post->ID );
	}
	$series = function_exists( 'paulus_series_parts' ) ? paulus_series_parts( $post->ID ) : null;
	if ( $series ) {
		$art['position'] = (int) get_post_meta( $post->ID, '_paulus_part_no', true );
		$art['isPartOf'] = array( '@type' => 'CreativeWorkSeries', 'name' => $series['title'] );
	}
	return $art;
}

/**
 * The article illustration as an ImageObject.
 *
 * The site's article illustrations are public domain, so the licence URL
 * doubles as the terms Google asks for and no copyrightNotice is asserted
 * over them; credit is still given. A licence-acquisition page is only
 * emitted when one is set, since public-domain images need none. The book
 * cover and the publisher logo are not covered here: neither is public
 * domain, and neither carries these fields.
 *
 * @param string $url    Image URL.
 * @param string $alt    Alt text.
 * @param array  $author Author reference.
 * @return array
 */
function paulus_article_image_schema( $url, $alt, $author ) {
	$image   = array(
		'@type'      => 'ImageObject',
		'url'        => $url,
		'caption'    => $alt,
		'creator'    => $author,
		'creditText' => paulus_option( 'pub_name' ),
	);
	$license = (string) paulus_option( 'image_license' );
	if ( $license ) {
		$image['license'] = $license;
		$acquire          = (string) paulus_option( 'image_license_page' );
		if ( $acquire ) {
			$image['acquireLicensePage'] = $acquire;
		}
	} else {
		$image['copyrightNotice'] = paulus_option( 'pub_name' );
	}
	return $image;
}

/**
 * Visible words in post content: shortcodes and markup removed first, and
 * counted with a Unicode-aware pattern, since str_word_count() misreads
 * the Greek, Arabic and transliterated words these articles are full of.
 *
 * @param string $content Post content.
 * @return int
 */
function paulus_word_count( $content ) {
	$text = wp_strip_all_tags( strip_shortcodes( (string) $content ) );
	return (int) preg_match_all( '/[\p{L}\p{N}][\p{L}\p{N}\p{M}\'’\-]*/u', $text );
}

/**
 * The Book entity, built from the admin's own book/publisher fields.
 *
 * @param array $author    Author reference: either an inline Person or an
 *                          {@id} pointer into the surrounding graph.
 * @param array $publisher Publisher reference, same shape.
 * @return array
 */
function paulus_book_schema( $author, $publisher ) {
	$book = array(
		'@type'         => 'Book',
		'@id'           => get_permalink() . '#book',
		'name'          => paulus_option( 'book_title' ),
		'alternateName' => paulus_option( 'book_title_en' ),
		'author'        => $author,
		'publisher'     => $publisher,
		'isbn'          => paulus_option( 'book_isbn' ),
		'inLanguage'    => paulus_language_code( paulus_option( 'book_language' ), 'ms' ),
		'bookFormat'    => paulus_book_format_uri( paulus_option( 'book_format' ) ),
		'image'         => paulus_image_url( 'book-cover' ),
		'description'   => paulus_option( 'book_blurb' ),
	);
	// What the book page already says, said to machines too: where the book
	// lives, its subtitles, its edition, its subject and its catalogue record.
	$book['url']              = get_permalink();
	$book['mainEntityOfPage'] = array( '@id' => get_permalink() );
	$subtitles                = array_values( array_filter( array( paulus_option( 'book_subtitle' ), paulus_option( 'book_subtitle_en' ) ) ) );
	if ( $subtitles ) {
		$book['alternativeHeadline'] = $subtitles;
	}
	if ( paulus_option( 'cat_edition' ) ) {
		$book['bookEdition'] = paulus_option( 'cat_edition' );
	}
	$book['genre'] = 'Religion';
	// The catalogue subjects, one heading per line, as the topics the book is about.
	$about = array();
	foreach ( preg_split( '/\R/', (string) paulus_option( 'cat_subjects' ) ) as $subject ) {
		$subject = trim( $subject );
		if ( '' !== $subject ) {
			$about[] = array( '@type' => 'Thing', 'name' => $subject );
		}
	}
	if ( $about ) {
		$book['about'] = $about;
	}
	// schema.org has no OCLC property, so the control number goes in the
	// standard identifier slot with its scheme named.
	if ( paulus_option( 'book_oclc' ) ) {
		$book['identifier'] = array(
			'@type'      => 'PropertyValue',
			'propertyID' => 'OCLC',
			'value'      => paulus_option( 'book_oclc' ),
		);
	}
	// "Extent (pages)" is free text such as "xxvi + 195 pages"; the
	// schema property wants a page count, so the last number in the
	// string is used (the convention for such notation is roman front
	// matter followed by the arabic body count). Left out entirely
	// rather than guessed at when no number is present.
	if ( preg_match_all( '/\d+/', (string) paulus_option( 'book_pages' ), $nums ) ) {
		$book['numberOfPages'] = (int) end( $nums[0] );
	}
	// "First published" is also free text ("August 2025"); parsed to a
	// schema-friendly date where possible, otherwise left out.
	$published = strtotime( (string) paulus_option( 'book_first_pub' ) );
	if ( false !== $published ) {
		$book['datePublished'] = gmdate( 'Y-m', $published );
		$book['copyrightYear'] = (int) gmdate( 'Y', $published );
	}
	if ( paulus_option( 'book_oclc' ) ) {
		$book['sameAs'] = 'https://search.worldcat.org/title/' . rawurlencode( paulus_option( 'book_oclc' ) );
	}
	// The edition in hand, which is what Google reads for format, ISBN and
	// date; the work above stays the book as a whole.
	$edition = array(
		'@type'         => 'Book',
		'@id'           => get_permalink() . '#edition',
		'name'          => $book['name'],
		'bookEdition'   => $book['bookEdition'] ?? null,
		'isbn'          => $book['isbn'],
		'bookFormat'    => $book['bookFormat'],
		'inLanguage'    => $book['inLanguage'],
		'datePublished' => $book['datePublished'] ?? null,
		'publisher'     => $publisher,
		'exampleOfWork' => array( '@id' => $book['@id'] ),
	);
	if ( isset( $book['numberOfPages'] ) ) {
		$edition['numberOfPages'] = $book['numberOfPages'];
	}
	$book['workExample'] = array_filter( $edition, static function ( $v ) {
		return null !== $v && '' !== $v;
	} );
	// An offer only with a real price: the option is free text, and a price
	// of "" or "RM" alone would describe an offer the page does not make.
	$price = preg_match( '/\d+(?:\.\d+)?/', str_replace( ',', '', (string) paulus_option( 'book_price' ) ), $pm ) ? $pm[0] : '';
	if ( paulus_option( 'book_buy_url' ) && '' !== $price && (float) $price > 0 ) {
		$book['offers'] = array(
			'@type'         => 'Offer',
			'url'           => paulus_option( 'book_buy_url' ),
			'price'         => $price,
			'priceCurrency' => 'MYR',
			'availability'  => 'https://schema.org/InStock',
			'seller'        => $publisher,
		);
	}
	return $book;
}

/**
 * The author and publisher as self-contained entities, for schema added
 * alongside another plugin's graph: that graph has its own @id values for
 * these, so a reference into it would be a guess, and repeating our own
 * ids would introduce a second, competing Person or Organization.
 *
 * @return array [ author, publisher ]
 */
function paulus_schema_parties() {
	$author = array( '@type' => 'Person', 'name' => paulus_option( 'book_author' ) );
	if ( paulus_option( 'author_home' ) ) {
		$author['url'] = paulus_option( 'author_home' );
	}
	$publisher = array( '@type' => 'Organization', 'name' => paulus_option( 'pub_name' ) );
	if ( paulus_option( 'pub_url' ) ) {
		$publisher['url'] = paulus_option( 'pub_url' );
	}
	return array( $author, $publisher );
}

/**
 * Schema this theme can supply that Rank Math's graph doesn't already
 * contain, for the current request.
 *
 * Only types absent from $data are returned, so Rank Math always wins
 * wherever the two overlap; what it doesn't emit (its schema module has no
 * Book type) still gets published rather than being lost.
 *
 * @param array $data Rank Math's entities.
 * @return array
 */
function paulus_schema_additions( $data ) {
	list( $author, $publisher ) = paulus_schema_parties();
	$add = array();

	// Book, on the book page. Rank Math's schema module has no Book type,
	// so in practice this is the one the theme always supplies.
	if ( is_page( 'the-book' ) && ! paulus_schema_type_present( $data, array( 'Book' ) ) ) {
		$add[] = paulus_book_schema( $author, $publisher );
	}

	// Anything else Rank Math isn't emitting for this request. Subtypes
	// count as covered: BlogPosting or NewsArticle means Rank Math is
	// describing the article, so the theme stays out of it.
	if ( is_single() && ! paulus_schema_type_present( $data, array( 'Article', 'BlogPosting', 'NewsArticle', 'ScholarlyArticle', 'TechArticle' ) ) ) {
		$add[] = paulus_article_schema( $author, $publisher );
	}
	if ( ! paulus_schema_type_present( $data, array( 'BreadcrumbList' ) ) ) {
		$crumbs = paulus_breadcrumb_schema();
		if ( $crumbs ) {
			$add[] = $crumbs;
		}
	}
	if ( ! paulus_schema_type_present( $data, array( 'Organization', 'NewsMediaOrganization', 'OnlineBusiness', 'LocalBusiness', 'Corporation' ) ) ) {
		$add[] = paulus_org_schema();
	}
	if ( ! paulus_schema_type_present( $data, array( 'Person' ) ) ) {
		$add[] = paulus_person_schema();
	}
	if ( ! paulus_schema_type_present( $data, array( 'WebSite' ) ) ) {
		$add[] = paulus_website_schema( $publisher );
	}
	// Rank Math describes the page itself (WebPage, CollectionPage and so on);
	// what it cannot know is the site's own structure. The article list of a
	// section, the questions on the Answers page and the licensed photographs
	// in the text are added as their own nodes, never replacing its page node.
	if ( is_category() && ! paulus_schema_type_present( $data, array( 'ItemList' ) ) ) {
		$list = paulus_itemlist_schema();
		if ( $list ) {
			$add[] = $list;
		}
	}
	if ( is_page( array( 'answers', 'questions' ) ) && ! paulus_schema_type_present( $data, array( 'FAQPage' ) ) ) {
		$faq = paulus_faq_schema( get_queried_object() ? get_queried_object()->post_name : 'answers' );
		if ( $faq ) {
			$add[] = $faq;
		}
	} elseif ( is_singular() && function_exists( 'paulus_study_questions_schema' ) && ! paulus_schema_type_present( $data, array( 'FAQPage' ) ) ) {
		// The study questions a page shows, word for word (inc/article.php).
		$faq = paulus_study_questions_schema( get_queried_object() );
		if ( $faq ) {
			$add[] = $faq;
		}
	}
	foreach ( paulus_figure_images_schema() as $img ) {
		$add[] = $img;
	}
	return $add;
}

/**
 * A Malaysian telephone number in international form: "011-7346 8081"
 * becomes "+60-11-7346 8081". Numbers already international are kept.
 *
 * @param string $phone As entered.
 * @return string
 */
function paulus_phone_e164( $phone ) {
	$phone = trim( (string) $phone );
	if ( '' === $phone || '+' === $phone[0] ) {
		return $phone;
	}
	if ( '0' === $phone[0] ) {
		return '+60-' . ltrim( substr( $phone, 1 ), ' -' );
	}
	return $phone;
}

/**
 * The publisher's address, entered as free lines, split into the parts a
 * PostalAddress has: street, postcode and town, state, country.
 *
 * @param string $raw Address as entered, one line per part.
 * @return array
 */
function paulus_address_schema( $raw ) {
	$lines = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $raw ) ) ) );
	$addr  = array( '@type' => 'PostalAddress', 'addressCountry' => 'MY' );
	$street = array();
	foreach ( $lines as $line ) {
		if ( preg_match( '/^(\d{5})\s+(.+)$/u', $line, $m ) ) {
			$addr['postalCode']      = $m[1];
			$addr['addressLocality'] = $m[2];
		} elseif ( preg_match( '/^([^,]+),\s*Malaysia$/iu', $line, $m ) ) {
			$addr['addressRegion'] = $m[1];
		} elseif ( ! preg_match( '/^Malaysia$/iu', $line ) ) {
			$street[] = rtrim( $line, ',' );
		}
	}
	if ( $street ) {
		$addr['streetAddress'] = implode( ', ', $street );
	}
	return $addr;
}

/**
 * The page node for the current request, typed by what the page is:
 * CollectionPage for sections, FAQPage for Answers, ItemPage for the book,
 * SearchResultsPage for search, WebPage otherwise. Articles are described
 * by their Article node, so none is added for them.
 *
 * @param array $website WebSite reference.
 * @return array
 */
function paulus_webpage_schema( $website ) {
	if ( is_single() || is_404() ) {
		return array();
	}
	// An archive (a section, the Journal, a date) is a page of its own, not
	// the first post in its loop, so its address and name are the archive's.
	if ( is_search() ) {
		// The same address as the canonical: the clean one where the site
		// uses clean search addresses.
		$url  = paulus_search_url();
		$name = sprintf( /* translators: %s: search terms. */ __( 'Search results for “%s”', 'paulus' ), get_search_query( false ) );
	} elseif ( is_front_page() ) {
		$url  = home_url( '/' );
		$name = get_bloginfo( 'name' );
	} elseif ( is_category() ) {
		// With the page number, as the canonical carries it.
		$url  = paulus_archive_url();
		$name = single_cat_title( '', false );
	} elseif ( is_tag() ) {
		$url  = paulus_archive_url();
		$name = paulus_title_part();
	} elseif ( is_archive() ) {
		$url  = paulus_archive_url();
		$name = paulus_title_part();
		if ( '' === $url ) {
			$url = home_url( '/' );
		}
	} else {
		$url  = get_permalink();
		$name = get_the_title();
	}
	$node = array(
		'@type'      => 'WebPage',
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => wp_strip_all_tags( $name ),
		'isPartOf'   => $website,
		'inLanguage' => paulus_site_language(),
	);
	$desc = paulus_meta_description();
	if ( $desc && ! is_search() ) {
		$node['description'] = $desc;
	}
	if ( is_tag() ) {
		$node['@type'] = 'CollectionPage';
		$gloss         = function_exists( 'paulus_tag_term' ) ? paulus_tag_term( (string) single_tag_title( '', false ) ) : null;
		if ( $gloss ) {
			$node['about'] = array(
				'@type'            => 'DefinedTerm',
				'name'             => $gloss['name'],
				'description'      => $gloss['def'],
				'url'              => paulus_glossary_url( $gloss ),
				'inDefinedTermSet' => get_permalink( get_page_by_path( 'glossary' ) ) . '#glossary',
			);
		}
	} elseif ( is_category() ) {
		$node['@type']      = 'CollectionPage';
		$node['mainEntity'] = array( '@id' => $url . '#articles' );
	} elseif ( is_search() ) {
		$node['@type'] = 'SearchResultsPage';
	} elseif ( is_page( 'the-book' ) ) {
		$node['@type']      = 'ItemPage';
		$node['mainEntity'] = array( '@id' => get_permalink() . '#book' );
	} elseif ( is_page( array( 'answers', 'questions' ) ) ) {
		$faq = paulus_faq_schema( get_queried_object() ? get_queried_object()->post_name : 'answers' );
		if ( $faq ) {
			unset( $faq['@id'] );
			$node = array_merge( $node, $faq, array( '@id' => $node['@id'] ) );
		}
	} elseif ( is_front_page() ) {
		$node['about'] = array( '@type' => 'Person', 'name' => 'Paul of Tarsus' );
	} elseif ( is_page() && function_exists( 'paulus_study_questions_schema' ) ) {
		// A page that shows study questions (the Study guide): an FAQPage of
		// exactly those questions (inc/article.php). Any other page shows
		// none and stays a WebPage.
		$faq = paulus_study_questions_schema( get_queried_object() );
		if ( $faq ) {
			unset( $faq['@id'] );
			$node = array_merge( $node, $faq, array( '@id' => $node['@id'] ) );
		}
	}
	return $node;
}

/**
 * On a section page, its articles in reading order as an ItemList: one entry
 * per series (its first part) and per stand-alone article, as the page lists them.
 *
 * @return array
 */
function paulus_itemlist_schema() {
	if ( ! is_category() || ! function_exists( 'paulus_chapters' ) ) {
		return array();
	}
	$term  = get_queried_object();
	$items = array();
	$seen  = array();
	foreach ( paulus_chapters( $term->term_id ) as $c ) {
		$series = get_post_meta( $c->ID, '_paulus_series', true );
		if ( $series && isset( $seen[ $series ] ) ) {
			continue;
		}
		if ( $series ) {
			$seen[ $series ] = true;
		}
		$title   = $series ? ( get_post_meta( $c->ID, '_paulus_series_title', true ) ?: get_the_title( $c ) ) : get_the_title( $c );
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => count( $items ) + 1,
			'url'      => get_permalink( $c ),
			'name'     => wp_strip_all_tags( $title ),
		);
	}
	if ( ! $items ) {
		return array();
	}
	return array(
		'@type'           => 'ItemList',
		'@id'             => get_term_link( $term ) . '#articles',
		'name'            => $term->name,
		'numberOfItems'   => count( $items ),
		'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
		'itemListElement' => $items,
	);
}

/**
 * The Answers or Questions page as an FAQPage: each h2 is a question, and the
 * paragraphs under it, up to the "Full evidence" link, are its answer.
 *
 * @param string $slug Page slug: answers (default) or questions.
 * @return array
 */
function paulus_faq_schema( $slug = 'answers' ) {
	$post = get_page_by_path( in_array( $slug, array( 'answers', 'questions' ), true ) ? $slug : 'answers' );
	if ( ! $post ) {
		return array();
	}
	$html = preg_replace( '#<sup[^>]*>.*?</sup>|<ol class="footnotes">.*?</ol>#s', '', (string) $post->post_content );
	$html = strip_shortcodes( $html );
	if ( ! preg_match_all( '#<h2([^>]*)>(.*?)</h2>(.*?)(?=<h2|\z)#s', $html, $m, PREG_SET_ORDER ) ) {
		return array();
	}
	$qs = array();
	foreach ( $m as $row ) {
		$id   = preg_match( '#\sid="([^"]+)"#', $row[1], $idm ) ? $idm[1] : '';
		$row  = array( $row[0], $row[2], $row[3] );
		$body = preg_replace( '#<p class="paulus-readmore">.*?</p>#s', '', $row[2] );
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $body ) ) );
		if ( '' === $text ) {
			continue;
		}
		$q = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $row[1] ),
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $text ),
		);
		if ( $id ) {
			// Each question's own address, so a result can open at its answer.
			$q['url'] = get_permalink( $post ) . '#' . $id;
		}
		$qs[] = $q;
	}
	if ( ! $qs ) {
		return array();
	}
	return array(
		'@type'      => 'FAQPage',
		'@id'        => get_permalink( $post ) . '#faq',
		'mainEntity' => $qs,
	);
}

/**
 * The photographs placed with [paulus_figure] on this page, as ImageObjects
 * carrying their licence, the Commons page to acquire it, the credit and the
 * creator: the image-licence metadata Google reads for Images results.
 *
 * @return array
 */
function paulus_figure_images_schema() {
	if ( ! is_singular() || ! function_exists( 'paulus_figures' ) ) {
		return array();
	}
	$content = (string) get_post_field( 'post_content', get_queried_object_id() );
	if ( ! preg_match_all( '#\[paulus_figure name="([a-z0-9-]+)"[^\]]*\](.*?)\[/paulus_figure\]#s', $content, $m, PREG_SET_ORDER ) ) {
		return array();
	}
	$figs = paulus_figures();
	$out  = array();
	foreach ( $m as $row ) {
		if ( ! isset( $figs[ $row[1] ] ) ) {
			continue;
		}
		$f   = $figs[ $row[1] ];
		$url = PAULUS_URI . '/assets/images/church/' . $row[1] . '.avif';
		$lic = $f['license_url'] ? $f['license_url'] : ( 'Public domain' === $f['license'] ? 'https://creativecommons.org/publicdomain/mark/1.0/' : '' );
		// A photograph of a place or an object is a Photograph as well as an
		// image; a reproduction of a work of art is an image of that work.
		$form = function_exists( 'paulus_schema_artform' ) ? paulus_schema_artform( $f['alt'] ) : '';
		$img = array(
			'@type'              => '' === $form ? array( 'ImageObject', 'Photograph' ) : 'ImageObject',
			'@id'                => $url . '#image',
			'contentUrl'         => $url,
			'url'                => $url,
			'caption'            => trim( wp_strip_all_tags( $row[2] ) ),
			'description'        => $f['alt'],
			'creditText'         => $f['author'] . ', ' . $f['license'] . ( false !== strpos( (string) $f['source'], 'wikimedia.org' ) ? ', via Wikimedia Commons' : '' ),
		);
		if ( $f['source'] ) {
			$img['acquireLicensePage'] = $f['source'];
		}
		// Unknown painters and scribes get no creator; museums and firms are
		// organisations, everyone else a person.
		if ( ! preg_match( '/\\bunknown\\b/i', $f['author'] ) ) {
			$kind = 'Person';
			if ( preg_match( '/Museum|Gallery/i', $f['author'] ) ) {
				$kind = 'Museum';
			} elseif ( preg_match( '/Library/i', $f['author'] ) ) {
				$kind = 'Library';
			} elseif ( preg_match( '/Company|Monastery Icons/i', $f['author'] ) ) {
				$kind = 'Organization';
			}
			$img['creator'] = array( '@type' => $kind, 'name' => preg_replace( '/^Photograph:\s*/', '', $f['author'] ) );
		}
		if ( $lic ) {
			$img['license'] = $lic;
		}
		$out[] = $img;
	}
	return $out;
}

/**
 * Merge those additions into Rank Math's own JSON-LD graph.
 *
 * Going through Rank Math's filter, rather than printing a second script
 * tag, means the theme can see exactly what Rank Math is emitting for this
 * request and stay out of its way: anything it manages (titles, canonicals,
 * robots, Article, Breadcrumb, Organization, Person, WebSite) is left
 * untouched, including a type the site owner has deliberately switched off
 * — an absent type is not re-added by us unless the theme is its only
 * source.
 *
 * @param array $data Rank Math's entities.
 * @return array
 */
function paulus_rank_math_json_ld( $data ) {
	$GLOBALS['paulus_rank_math_json_ld_ran'] = true;
	// Keys are prefixed rather than appended numerically: Rank Math's
	// connect_schema_entities() only rewrites entries whose key starts with
	// "schema-" (or "richSnippet"), so a paulus_* key is passed through
	// untouched instead of being folded into its own entity graph.
	$data = is_array( $data ) ? $data : array();
	foreach ( paulus_schema_additions( $data ) as $i => $entity ) {
		$data[ 'paulus_' . $i ] = $entity;
	}
	// Deepen Rank Math's own nodes and the theme's, and add the components
	// the page holds; keys are kept for Rank Math's entity linking.
	// Last, over every node and nested node: real booleans and URL-only
	// sameAs lists, whoever filled them.
	return paulus_schema_fix_values( paulus_schema_deepen( $data ) );
}
// Priority 100: Rank Math's own entity-linking pass runs at 99, so this
// sees the final graph rather than racing it on registration order.
add_filter( 'rank_math/json_ld', 'paulus_rank_math_json_ld', 100 );

/**
 * Schema for the other supported SEO plugins, and for a Rank Math whose
 * JSON-LD never ran.
 *
 * Yoast, AIOSEO, SEOPress and The SEO Framework are detected but not
 * inspected, so only the Book is added there: it's the one type none of
 * them emits, which makes duplication impossible. If Rank Math is active
 * but its filter didn't fire (its schema module switched off, so it is
 * publishing no graph at all), the theme's own full graph is printed
 * instead, since nothing would otherwise be output.
 */
function paulus_schema_alongside_plugin() {
	if ( ! paulus_seo_plugin_active() ) {
		return;
	}
	if ( paulus_rank_math_active() ) {
		if ( empty( $GLOBALS['paulus_rank_math_json_ld_ran'] ) ) {
			paulus_print_schema_graph();
		}
		return;
	}
	if ( ! is_page( 'the-book' ) ) {
		return;
	}
	list( $author, $publisher ) = paulus_schema_parties();
	paulus_print_json_ld( array( paulus_book_schema( $author, $publisher ) ) );
}
add_action( 'wp_head', 'paulus_schema_alongside_plugin', 99 );

/**
 * Print a JSON-LD graph.
 *
 * @param array $graph Entities.
 */
function paulus_print_json_ld( $graph ) {
	if ( ! $graph ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}

/**
 * Meta description field in the editor sidebar.
 */
function paulus_meta_box() {
	add_meta_box( 'paulus_meta', __( 'Search title and description', 'paulus' ), 'paulus_meta_box_html', array( 'post', 'page' ), 'side' );
}
add_action( 'add_meta_boxes', 'paulus_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function paulus_meta_box_html( $post ) {
	wp_nonce_field( 'paulus_meta', 'paulus_meta_nonce' );
	$room = PAULUS_TITLE_MAX - paulus_ulen( ' | ' . get_bloginfo( 'name' ) );
	$t    = get_post_meta( $post->ID, '_paulus_seo_title', true );
	$v    = get_post_meta( $post->ID, '_paulus_meta', true );
	/* translators: 1: characters available, 2: site name. */
	echo '<p><label for="paulus-seo-title">' . esc_html( sprintf( __( 'Title, up to %1$d characters, shown before "| %2$s". Leave empty to use the page title.', 'paulus' ), $room, get_bloginfo( 'name' ) ) ) . '</label></p>';
	echo '<input type="text" id="paulus-seo-title" name="paulus_seo_title" maxlength="' . (int) $room . '" value="' . esc_attr( $t ) . '" style="width:100%">';
	echo '<p><label for="paulus-meta">' . esc_html__( 'Description, 120 to 130 characters, ending on a quiet invitation to read on.', 'paulus' ) . '</label></p>';
	echo '<textarea id="paulus-meta" name="paulus_meta" rows="4" maxlength="' . (int) PAULUS_META_MAX . '" style="width:100%">' . esc_textarea( $v ) . '</textarea>';
}

/**
 * Save the meta description.
 *
 * @param int $post_id Post ID.
 */
function paulus_meta_save( $post_id ) {
	// Autosaves and revisions carry no meta box of their own.
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['paulus_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['paulus_meta_nonce'] ), 'paulus_meta' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$room   = PAULUS_TITLE_MAX - paulus_ulen( ' | ' . get_bloginfo( 'name' ) );
	$fields = array(
		'_paulus_meta'      => paulus_fit( sanitize_text_field( wp_unslash( $_POST['paulus_meta'] ?? '' ) ), PAULUS_META_MAX ),
		'_paulus_seo_title' => paulus_fit( sanitize_text_field( wp_unslash( $_POST['paulus_seo_title'] ?? '' ) ), $room ),
	);
	foreach ( $fields as $key => $v ) {
		if ( '' !== $v ) {
			update_post_meta( $post_id, $key, $v );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}
}
add_action( 'save_post', 'paulus_meta_save' );

/**
 * Sitemap page: every page with its summary, for the HTML sitemap.
 *
 * @return string
 */
function paulus_sc_page_list() {
	$pages = get_pages( array( 'sort_column' => 'menu_order,post_title' ) );
	$out   = '<ul class="paulus-children">';
	foreach ( $pages as $page ) {
		if ( in_array( $page->post_name, array( 'sitemap', 'site-map' ), true ) ) {
			continue;
		}
		$out .= '<li><a class="paulus-children__title" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a>';
		if ( $page->post_excerpt ) {
			$out .= '<p>' . esc_html( $page->post_excerpt ) . '</p>';
		}
		$out .= '</li>';
	}
	return $out . '</ul>';
}
add_shortcode( 'paulus_page_list', 'paulus_sc_page_list' );

/**
 * [paulus_sitemap] The whole site at a glance, laid out at the wide width.
 * The case first: each section as a card with its picture, Greek
 * inscription, description and count, and its articles beneath, each with
 * its own picture, label and title, the parts of a series set under the
 * first. Then the rest of the site as four cards, each with an icon: the
 * verdict and the book, Reference, Appendices and the Journal.
 *
 * @return string
 */
function paulus_sc_sitemap() {
	// Each article's picture: its featured image, or, should that be missing,
	// the illustration the theme names for it, so no card shows an empty box.
	$named = array();
	foreach ( (array) ( paulus_manifest()['posts'] ?? array() ) as $mp ) {
		if ( ! empty( $mp['slug'] ) && ! empty( $mp['image'] ) ) {
			$named[ $mp['slug'] ] = $mp['image'];
		}
	}
	$thumb = static function ( $post ) use ( $named ) {
		$url = get_the_post_thumbnail_url( $post, 'thumbnail' );
		if ( ! $url && isset( $named[ $post->post_name ] ) && array_key_exists( $named[ $post->post_name ], paulus_images() ) ) {
			$url = paulus_image_url( $named[ $post->post_name ] );
		}
		// Two pages carry no featured image: the author's page shows the
		// author's portrait, the book's page its cover.
		if ( ! $url && 'about-the-author' === $post->post_name && file_exists( PAULUS_DIR . '/assets/images/author-portrait.avif' ) ) {
			$url = PAULUS_URI . '/assets/images/author-portrait.avif';
		}
		if ( ! $url && 'the-book' === $post->post_name ) {
			$url = paulus_image_url( 'book-cover' );
		}
		return $url
			? '<img class="paulus-sm__thumb" src="' . esc_url( $url ) . '" alt="" width="72" height="72" loading="lazy" decoding="async">'
			: '<span class="paulus-sm__thumb paulus-sm__thumb--none" aria-hidden="true"></span>';
	};
	$item = static function ( $post, $label = '' ) use ( $thumb ) {
		$title = esc_html( get_the_title( $post ) );
		$key   = 'page' === $post->post_type ? $post->post_name : '';
		$tip   = $key ? paulus_greek_title( $key ) : '';
		return '<a class="paulus-sm__item" href="' . esc_url( get_permalink( $post ) ) . '"' . ( $tip ? ' title="' . esc_attr( $tip ) . '"' : '' ) . '>'
			. $thumb( $post )
			. '<span class="paulus-sm__text">' . ( '' !== $label ? '<span class="paulus-sm__label">' . esc_html( $label ) . '</span>' : '' )
			. '<span class="paulus-sm__title">' . ( $tip ? paulus_greek_label( $key, $title ) : $title ) . '</span></span></a>';
	};

	$out = '<div class="paulus-sm alignwide"><section class="paulus-sm__case" aria-labelledby="paulus-sm-case"><h2 class="paulus-sm__heading" id="paulus-sm-case">' . esc_html__( 'The Case', 'paulus' ) . '</h2>';
	$images = array();
	foreach ( (array) ( paulus_manifest()['parts'] ?? array() ) as $p ) {
		if ( ! empty( $p['slug'] ) && ! empty( $p['image'] ) ) {
			$images[ $p['slug'] ] = $p['image'];
		}
	}
	foreach ( paulus_parts() as $part ) {
		$chapters = paulus_chapters( $part->term_id );
		if ( ! $chapters ) {
			continue;
		}
		$greek = paulus_greek_mark( $part->slug );
		$img   = isset( $images[ $part->slug ] ) ? '<img class="paulus-sm__part-img" src="' . esc_url( paulus_image_url( $images[ $part->slug ] ) ) . '" alt="" width="160" height="160" loading="lazy" decoding="async">' : '';
		/* translators: %d: number of articles. */
		$count = sprintf( _n( '%d article', '%d articles', count( $chapters ), 'paulus' ), count( $chapters ) );
		$out  .= '<article class="paulus-sm__part"><header class="paulus-sm__part-head">' . $img . '<div class="paulus-sm__part-text">'
			. ( $greek ? '<p class="paulus-greek-line">' . $greek . '</p>' : '' )
			. '<h3 class="paulus-sm__part-name"><a href="' . esc_url( get_term_link( $part ) ) . '">' . esc_html( $part->name ) . '</a></h3>'
			. ( $part->description ? '<p class="paulus-sm__part-desc">' . esc_html( $part->description ) . '</p>' : '' )
			. '<p class="paulus-sm__count">' . esc_html( $count ) . '</p></div></header><ol class="paulus-sm__list">';
		$open = '';
		foreach ( $chapters as $post ) {
			$series = (string) get_post_meta( $post->ID, '_paulus_series', true );
			$no     = (int) get_post_meta( $post->ID, '_paulus_part_no', true );
			if ( $series && $series === $open && $no > 1 ) {
				/* translators: %d: part number. */
				$out .= '<li><a href="' . esc_url( get_permalink( $post ) ) . '"><span class="paulus-sm__no">' . esc_html( sprintf( __( 'Part %d', 'paulus' ), $no ) ) . '</span> ' . esc_html( get_the_title( $post ) ) . '</a></li>';
				continue;
			}
			if ( $open ) {
				$out .= '</ol></li>';
				$open = '';
			}
			$out .= '<li class="paulus-sm__entry">' . $item( $post, (string) get_post_meta( $post->ID, '_paulus_label', true ) );
			if ( $series && 1 === $no ) {
				$out .= '<ol class="paulus-sm__parts">';
				$open = $series;
			} else {
				$out .= '</li>';
			}
		}
		if ( $open ) {
			$out .= '</ol></li>';
		}
		$out .= '</ol></article>';
	}
	$out .= '</section>';

	// The rest of the site: four cards, each with an icon.
	$groups = array();
	$pages  = array();
	foreach ( array( 'the-verdict', 'answers', 'questions', 'paul-at-a-glance', 'islamic-dilemma', 'the-book', 'about-the-author' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$pages[] = $item( $page );
		}
	}
	if ( $pages ) {
		$groups[] = array( 'scales', __( 'The Verdict and the book', 'paulus' ), '', $pages, '' );
	}
	// The short pages that each answer one question about Paul.
	$answers = array();
	foreach ( array( 'meaning-of-the-name-paul', 'saul-in-the-bible', 'missionary-journeys-of-paul', 'was-paul-married', 'apostle-to-the-gentiles' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$answers[] = $item( $page );
		}
	}
	if ( $answers ) {
		$groups[] = array( 'search', __( 'Questions about Paul, answered', 'paulus' ), '', $answers, '' );
	}
	// The pages that set the teaching of ʿĪsā beside Paul's, and the invitation.
	$message = array();
	foreach ( array( 'original-sin', 'jesus-in-his-own-words', 'the-prayer-jesus-taught', 'an-invitation-to-christians' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$message[] = $item( $page );
		}
	}
	if ( $message ) {
		$groups[] = array( 'book-open', __( 'The Precedent', 'paulus' ), '', $message, '' );
	}
	foreach ( array( 'reference' => 'book-open', 'appendices' => 'paperclip' ) as $slug => $icon ) {
		$parent = get_page_by_path( $slug );
		if ( ! $parent || 'publish' !== $parent->post_status ) {
			continue;
		}
		$items = array();
		foreach ( get_pages( array( 'parent' => $parent->ID, 'sort_column' => 'menu_order' ) ) as $child ) {
			$items[] = $item( $child );
		}
		$groups[] = array( $icon, get_the_title( $parent ), get_permalink( $parent ), $items, '' );
	}
	if ( post_type_exists( 'paulus_journal' ) ) {
		$entries = get_posts( array( 'post_type' => 'paulus_journal', 'post_status' => 'publish', 'numberposts' => 5 ) );
		if ( $entries ) {
			$items = array();
			foreach ( $entries as $e ) {
				$items[] = $item( $e, get_the_date( 'j F Y', $e ) );
			}
			$groups[] = array( 'quill', (string) paulus_option( 'journal_title' ), paulus_journal_url(), $items, 'journal' );
		}
	}
	if ( $groups ) {
		$out .= '<div class="paulus-sm__groups">';
		foreach ( $groups as $g ) {
			list( $icon, $name, $url, $items, $key ) = $g;
			$head = esc_html( $name );
			if ( $url ) {
				$tip  = $key ? paulus_greek_title( $key ) : '';
				$head = '<a href="' . esc_url( $url ) . '"' . ( $tip ? ' title="' . esc_attr( $tip ) . '"' : '' ) . '>' . ( $tip ? paulus_greek_label( $key, $head ) : $head ) . '</a>';
			}
			$out .= '<section class="paulus-sm__group"><h2 class="paulus-sm__group-head"><span class="paulus-sm__icon" aria-hidden="true">' . paulus_icon( $icon ) . '</span>' . $head . '</h2><ul class="paulus-sm__group-list"><li>' . implode( '</li><li>', $items ) . '</li></ul></section>';
		}
		$out .= '</div>';
	}
	return $out . '</div>';
}
add_shortcode( 'paulus_sitemap', 'paulus_sc_sitemap' );

/**
 * Sections and pages as plain links, for the 404 page.
 *
 * @return string
 */
function paulus_sc_404_links() {
	$out = '<ul class="paulus-404__list">';
	foreach ( paulus_parts() as $part ) {
		$out .= '<li><a href="' . esc_url( get_term_link( $part ) ) . '">' . esc_html( $part->name ) . '</a></li>';
	}
	foreach ( array( 'answers', 'questions', 'paul-at-a-glance', 'the-verdict', 'the-book', 'sitemap' ) as $slug ) {
		$page = 'sitemap' === $slug ? paulus_sitemap_page() : get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$out .= '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a></li>';
		}
	}
	return $out . '</ul>';
}
add_shortcode( 'paulus_404_links', 'paulus_sc_404_links' );

/**
 * The not-found page's excuses: each one a lost page explained in Paul's
 * own manner, with the passage it borrows from. Only letters Paul wrote,
 * and Acts, are drawn on (see "Two Pauls" in Count·V).
 *
 * @return array<int, array{0:string,1:string,2:string}> Heading, line, source.
 */
function paulus_404_quips() {
	return array(
		array( __( 'This page went to Arabia.', 'paulus' ), __( 'After Damascus, Paul vanished into Arabia and came back three years later with a gospel no apostle had given him. This page went the same way, and has come back with even less.', 'paulus' ), 'Galatians 1:15–18' ),
		array( __( 'This page saw a light on the road.', 'paulus' ), __( 'Luke tells that story three times, and the witnesses cannot agree whether they stood, fell or heard anything at all. We cannot agree where this page went either.', 'paulus' ), 'Acts 9:7; 22:9; 26:14' ),
		array( __( 'Five hundred witnesses saw this page.', 'paulus' ), __( 'Not one of them left a name, and none of them wrote it down. You may take our word for it, as Corinth took Paul\'s.', 'paulus' ), '1 Corinthians 15:6' ),
		array( __( 'This page was let down the wall in a basket.', 'paulus' ), __( 'It slipped out by night, as Paul slipped out of Damascus. The governor\'s men are still waiting at the gate.', 'paulus' ), '2 Corinthians 11:32–33' ),
		array( __( 'This page became all things to all men.', 'paulus' ), __( 'A Jew to the Jews, lawless to the lawless, and in the end nothing at all to anyone. Paul called it a mission strategy. Here it is a broken link.', 'paulus' ), '1 Corinthians 9:20–22' ),
		array( __( 'Thrice shipwrecked. This page is still at sea.', 'paulus' ), __( 'Paul counted his shipwrecks with some pride. We count this one as a loss, and invite you back to dry land below.', 'paulus' ), '2 Corinthians 11:25' ),
		array( __( 'Behold, before God, this page lies not.', 'paulus' ), __( 'Paul swore as much about his travels, and Acts tells them differently. We swear nothing. The page is simply gone.', 'paulus' ), 'Galatians 1:20; Acts 9:26–27' ),
		array( __( 'Absent in body, present in spirit.', 'paulus' ), __( 'Paul passed judgement on Corinth from a distance on those terms. This page is absent in body, and its spirit has left with it.', 'paulus' ), '1 Corinthians 5:3' ),
	);
}

/**
 * [paulus_404_quip] One excuse at random, with a link for another.
 *
 * @return string
 */
function paulus_sc_404_quip() {
	$quips = paulus_404_quips();
	list( $title, $line, $source ) = $quips[ random_int( 0, count( $quips ) - 1 ) ];
	$again = esc_url( add_query_arg( array() ) );
	return '<p class="paulus-404__kicker">' . paulus_greek_mark( '404' ) . ' <span aria-hidden="true">·</span> ' . esc_html__( 'Error 404 · Page not found', 'paulus' ) . '</p>'
		. '<h1 class="paulus-page__title paulus-404__title">' . esc_html( $title ) . '</h1>'
		. '<p class="paulus-404__quip">' . esc_html( $line ) . '</p>'
		. '<p class="paulus-404__source"><span>' . esc_html( $source ) . '</span> <a href="' . $again . '" rel="nofollow">' . esc_html__( 'Hear another excuse', 'paulus' ) . '</a></p>';
}
add_shortcode( 'paulus_404_quip', 'paulus_sc_404_quip' );

/**
 * Rank Math's link previews (Facebook, X) take the WebP copy of a featured
 * image of the theme's, since social networks do not show AVIF.
 */
foreach ( array( 'facebook', 'twitter' ) as $paulus_network ) {
	add_filter( "rank_math/opengraph/{$paulus_network}/image_array", static function ( $attachment ) {
		$url    = is_array( $attachment ) ? (string) ( $attachment['url'] ?? '' ) : '';
		$social = '' !== $url ? paulus_social_for_url( $url ) : '';
		if ( $social ) {
			$path                   = PAULUS_DIR . '/assets/social/' . basename( (string) wp_parse_url( $social, PHP_URL_PATH ) );
			$size                   = @getimagesize( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			$attachment['url']      = $social;
			$attachment['type']     = 'image/webp';
			$attachment['width']    = $size ? $size[0] : ( $attachment['width'] ?? '' );
			$attachment['height']   = $size ? $size[1] : ( $attachment['height'] ?? '' );
			unset( $attachment['secure_url'] );
		}
		return $attachment;
	} );
	// A page with no image of its own (the front page) and no default set
	// in Rank Math would publish no preview: it takes the site's portrait.
	add_filter( "rank_math/opengraph/{$paulus_network}/image", static function ( $url ) {
		return '' === trim( (string) $url ) ? paulus_social_image_url( 'paul-portrait' ) : $url;
	} );
}
unset( $paulus_network );
