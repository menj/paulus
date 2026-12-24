<?php
/**
 * Pullquotes: every article, Journal entry and reader's guide shows at least
 * one, a sentence of its own set as a card in the middle of the text.
 *
 * The chosen sentences are in content/pullquotes.json, by slug: "text" is a
 * sentence word for word from the article, "strong" the phrase in bold, and
 * "at" (optional, 0 to 1) how far down the text the card goes. The card is
 * added when the page is shown, so the saved text is never changed. Where a
 * post has no entry, or its text no longer holds the sentence, the theme takes
 * a sentence from the text itself. A post in which the editor placed a
 * Pullquote block keeps that one and gets no other.
 *
 * The sentence is already in the text, so the card is hidden from screen
 * readers, search snippets and print. Styles: assets/css/pullquote.css,
 * and its tablet form in assets/css/ornament.css.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

/**
 * The chosen sentences, by slug.
 *
 * @return array<string,array>
 */
function paulus_pullquotes() {
	static $all = null;
	if ( null === $all ) {
		$file = PAULUS_DIR . '/content/pullquotes.json';
		$all  = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		$all  = is_array( $all ) ? $all : array();
	}
	return $all;
}

/**
 * Whether this page takes a pullquote: articles, Journal entries, and the
 * pages that have a chosen sentence.
 *
 * @return bool
 */
function paulus_pullquote_applies() {
	if ( ! paulus_option( 'article_pullquote' ) ) {
		return false;
	}
	return is_singular( array( 'post', 'paulus_journal' ) )
		|| ( is_page() && isset( paulus_pullquotes()[ (string) get_post_field( 'post_name', get_queried_object_id() ) ] ) );
}

/**
 * Text as a reader sees it, on one line: note numbers and tags out, straight
 * quotation marks, single spaces.
 *
 * @param string $html Markup.
 * @return string
 */
function paulus_pullquote_plain( $html ) {
	$text = (string) preg_replace( '#<sup\b.*?</sup>#is', '', (string) $html );
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = strtr( $text, array( '’' => "'", '‘' => "'", '“' => '"', '”' => '"' ) );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * The paragraphs that stand by themselves in the text, outside quotations,
 * tables, lists, boxes and the notes.
 *
 * @param string $html Rendered text.
 * @return array<int,array{start:int,end:int,html:string,after:bool}> "after" is whether the previous block is such a paragraph too.
 */
function paulus_pullquote_paragraphs( $html ) {
	$out   = array();
	$depth = 0;
	$last  = -1;
	if ( ! preg_match_all( '#<(/?)(blockquote|table|figure|aside|details|section|nav|div|ul|ol|dl|p|h[1-6])\b([^>]*)>#i', (string) $html, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
		return $out;
	}
	$open = null;
	foreach ( $tags as $tag ) {
		$name  = strtolower( $tag[2][0] );
		$close = '/' === $tag[1][0];
		$at    = (int) $tag[0][1];
		$end   = $at + strlen( $tag[0][0] );
		if ( 'ol' === $name && ! $close && str_contains( $tag[3][0], 'footnotes' ) ) {
			break;
		}
		if ( 'p' === $name ) {
			if ( ! $close ) {
				$open = ( 0 === $depth && ! str_contains( $tag[3][0], 'class' ) ) ? $at : null;
			} elseif ( null !== $open ) {
				$out[] = array(
					'start' => $open,
					'end'   => $end,
					'html'  => substr( $html, $open, $end - $open ),
					'after' => $last >= 0 && '' === trim( substr( $html, $last, $open - $last ) ),
				);
				$last  = $end;
				$open  = null;
			}
		} elseif ( 'h' !== $name[0] ) {
			$depth = max( 0, $depth + ( $close ? -1 : 1 ) );
		}
	}
	return $out;
}

/**
 * A sentence for a text with no chosen one: plain prose of a readable length
 * that stands without the sentence before it, and names the subject if one
 * does. A text with no such sentence gives its longest paragraph's first.
 *
 * @param array $paragraphs From paulus_pullquote_paragraphs().
 * @return string
 */
function paulus_pullquote_pick( $paragraphs ) {
	$best  = '';
	$score = -INF;
	$spare = '';
	foreach ( $paragraphs as $p ) {
		foreach ( (array) preg_split( '/(?<=[.?!])\s+(?=[\p{Lu}ʿʾ])/u', paulus_pullquote_plain( $p['html'] ) ) as $s ) {
			$n = mb_strlen( $s );
			if ( '' === $spare && $n >= 30 && $n <= 260 ) {
				$spare = $s;
			}
			if ( $n < 50 || $n > 200 || ! str_ends_with( $s, '.' ) || preg_match( '/["\d(:\[]|\b(?:above|below|next|article|chapter|entry|page)\b|^(?:He|She|They|It|This|That|These|Those|His|Its|But|And|So|Yet|Both|Each|There)\b/u', $s ) ) {
				continue;
			}
			$v = 3 * preg_match_all( '/\b(?:Paul|God|law|gospel|prophets?)\b|ʿĪsā/u', $s ) + ( preg_match( '/\b(?:never|no|not|only)\b/u', $s ) ? 2 : 0 ) - abs( $n - 110 ) / 25;
			if ( $v > $score ) {
				$score = $v;
				$best  = $s;
			}
		}
	}
	return '' !== $best ? $best : $spare;
}

/**
 * The card.
 *
 * @param string $text   Sentence.
 * @param string $strong Phrase in it to set in bold.
 * @return string
 */
function paulus_pullquote_html( $text, $strong = '' ) {
	$html = esc_html( $text );
	$bold = esc_html( $strong );
	if ( '' !== $bold && str_contains( $html, $bold ) ) {
		$html = substr_replace( $html, '<strong>' . $bold . '</strong>', (int) strpos( $html, $bold ), strlen( $bold ) );
	}
	return '<div class="paulus-pullquote" aria-hidden="true" data-nosnippet><p class="paulus-pullquote__text">' . $html . '</p></div>';
}

/**
 * Put a pullquote into a text.
 *
 * @param string $html Rendered text.
 * @param string $slug Post slug.
 * @return string
 */
function paulus_pullquote_insert( $html, $slug ) {
	$html = (string) $html;
	if ( str_contains( $html, 'wp-block-pullquote' ) || str_contains( $html, 'paulus-pullquote' ) ) {
		return $html;
	}
	$paragraphs = paulus_pullquote_paragraphs( $html );
	if ( ! $paragraphs ) {
		return $html;
	}
	$entry = paulus_pullquotes()[ $slug ] ?? array();
	$text  = (string) ( $entry['text'] ?? '' );
	if ( '' === $text || ! str_contains( paulus_pullquote_plain( $html ), paulus_pullquote_plain( $text ) ) ) {
		$entry = array();
		$text  = paulus_pullquote_pick( $paragraphs );
	}
	if ( '' === $text ) {
		return $html;
	}
	// Between two paragraphs near the chosen depth, and away from the
	// paragraph that holds the sentence; else before any later paragraph.
	$aim    = (float) ( $entry['at'] ?? 0.45 ) * end( $paragraphs )['end'];
	$needle = paulus_pullquote_plain( $text );
	$best   = null;
	foreach ( $paragraphs as $i => $p ) {
		if ( 0 === $i ) {
			continue;
		}
		$near = str_contains( paulus_pullquote_plain( $paragraphs[ $i - 1 ]['html'] . ' ' . $p['html'] ), $needle );
		$cost = abs( $p['start'] - $aim ) + ( $p['after'] ? 0 : 1e6 ) + ( $near ? 1e5 : 0 );
		if ( null === $best || $cost < $best[0] ) {
			$best = array( $cost, $p['start'] );
		}
	}
	$at = $best[1] ?? $paragraphs[0]['end'];
	return substr( $html, 0, $at ) . paulus_pullquote_html( $text, (string) ( $entry['strong'] ?? '' ) ) . substr( $html, $at );
}

/**
 * Add the pullquote after the link filters, so nothing in it is linked.
 *
 * @param string $content Rendered text.
 * @return string
 */
function paulus_pullquote_filter( $content ) {
	if ( ! in_the_loop() || ! is_main_query() || ! paulus_pullquote_applies() ) {
		return $content;
	}
	return paulus_pullquote_insert( $content, (string) get_post_field( 'post_name', get_the_ID() ) );
}
add_filter( 'the_content', 'paulus_pullquote_filter', 26 );

/**
 * The styles, on any single page, since an editor can place a Pullquote block
 * on any of them.
 *
 * @return void
 */
function paulus_pullquote_assets() {
	if ( is_singular() ) {
		wp_enqueue_style( 'paulus-pullquote', PAULUS_URI . '/assets/css/pullquote.css', array( 'paulus-theme' ), PAULUS_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'paulus_pullquote_assets', 21 );
