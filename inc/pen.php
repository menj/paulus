<?php
/**
 * Pen marks: a few words in a text underlined, circled, highlighted or
 * bracketed as if by hand, in the colours of the scheme, and drawn when the
 * reader reaches them. The key phrase of a pullquote is underlined too.
 *
 * The chosen words are in content/pen-marks.json, by slug: "text" is a phrase
 * word for word from one of the article's own paragraphs, and "style" one of
 * paulus_pen_styles(). The mark is added when the page is shown, so the saved
 * text is never changed. An editor marks other words with the shortcode
 * [paulus_pen style="circle"]words[/paulus_pen].
 *
 * assets/js/pen.js draws the ink and assets/css/pen.css colours it. Without
 * the script the words carry a plain underline or tint. Print and the PDF
 * leave the marks out.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

/**
 * The marks there are.
 *
 * @return string[]
 */
function paulus_pen_styles() {
	return array( 'underline', 'circle', 'highlight', 'bracket' );
}

/**
 * The chosen words, by slug.
 *
 * @return array<string,array<int,array{text:string,style:string}>>
 */
function paulus_pen_marks() {
	static $all = null;
	if ( null === $all ) {
		$file = PAULUS_DIR . '/content/pen-marks.json';
		$all  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$all  = is_array( $all ) ? $all : array();
	}
	return $all;
}

/**
 * Words with a mark on them.
 *
 * @param string $html  Safe markup.
 * @param string $style One of paulus_pen_styles(); anything else is an underline.
 * @return string
 */
function paulus_pen_html( $html, $style ) {
	$style = in_array( $style, paulus_pen_styles(), true ) ? $style : 'underline';
	return '<span class="paulus-pen paulus-pen--' . $style . '" data-pen="' . $style . '">' . $html . '</span>';
}

/**
 * [paulus_pen style="underline|circle|highlight|bracket"]words[/paulus_pen]
 *
 * @param array|string $atts    Attributes.
 * @param string|null  $content The words.
 * @return string
 */
function paulus_sc_pen( $atts, $content = null ) {
	$atts  = shortcode_atts( array( 'style' => 'underline' ), $atts, 'paulus_pen' );
	$words = wp_kses(
		(string) $content,
		array(
			'em'     => array(),
			'strong' => array(),
			'i'      => array(),
			'b'      => array(),
		)
	);
	return paulus_option( 'pen_marks' ) ? paulus_pen_html( $words, (string) $atts['style'] ) : $words;
}
add_shortcode( 'paulus_pen', 'paulus_sc_pen' );

/**
 * Put the chosen marks into a text. A phrase is marked once, in the first
 * paragraph of its own that holds it unbroken by a tag.
 *
 * @param string $html Rendered text.
 * @param string $slug Post slug.
 * @return string
 */
function paulus_pen_insert( $html, $slug ) {
	$html = (string) $html;
	foreach ( paulus_pen_marks()[ $slug ] ?? array() as $mark ) {
		$words = (string) ( $mark['text'] ?? '' );
		if ( '' === $words ) {
			continue;
		}
		// Texturized text has curly apostrophes and quotation marks.
		$find = '#' . strtr(
			preg_quote( $words, '#' ),
			array(
				"'" => "(?:'|’|‘|&\#8217;|&\#8216;|&\#039;)",
				'"' => '(?:"|“|”|&\#8220;|&\#8221;|&quot;)',
			)
		) . '#u';
		foreach ( paulus_pullquote_paragraphs( $html ) as $p ) {
			if ( ! preg_match( $find, $p['html'], $m, PREG_OFFSET_CAPTURE ) ) {
				continue;
			}
			$at   = $p['start'] + (int) $m[0][1];
			$html = substr( $html, 0, $at ) . paulus_pen_html( $m[0][0], (string) ( $mark['style'] ?? '' ) ) . substr( $html, $at + strlen( $m[0][0] ) );
			break;
		}
	}
	return $html;
}

/**
 * After the link filters and the pullquote (26).
 *
 * @param string $content Rendered text.
 * @return string
 */
function paulus_pen_filter( $content ) {
	if ( ! paulus_option( 'pen_marks' ) || ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	return paulus_pen_insert( $content, (string) get_post_field( 'post_name', get_the_ID() ) );
}
add_filter( 'the_content', 'paulus_pen_filter', 27 );

/**
 * The script and the styles, on single pages while the marks are on.
 *
 * @return void
 */
function paulus_pen_assets() {
	if ( ! is_singular() || ! paulus_option( 'pen_marks' ) ) {
		return;
	}
	wp_enqueue_style( 'paulus-pen', PAULUS_URI . '/assets/css/pen.css', array( 'paulus-theme' ), PAULUS_VERSION );
	wp_enqueue_script( 'paulus-pen', PAULUS_URI . '/assets/js/pen.js', array(), PAULUS_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'paulus_pen_assets', 22 );
