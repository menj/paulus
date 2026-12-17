<?php
/**
 * Bible references link to The Bible Exposed. Where an article, a Journal
 * entry or a page names a passage ("1 Corinthians 2:9", "Romans 10:6-8",
 * "Galatians 3"), the reference links to that chapter and verse in the ESV on
 * thebible.exposed, the author's reading site for Scripture. The address is
 * <base>/bible/<book>/<chapter>/#v<verse>, the form that site's own router
 * serves; a reference to a chapter links to the chapter.
 *
 * The links are made as the text renders, so the stored text is untouched and
 * every article carries them. References are matched by the book's name in
 * full or by a usual abbreviation, with its capital, followed at once by a
 * chapter that the book has; "Mark" or "Job" alone is never a reference.
 * Footnotes are linked, since that is where a quotation names its source. No
 * link is made inside a link, a heading, a quotation, a reference mark, code,
 * Arabic, Hebrew, Syriac or Greek, or any tag.
 *
 * Theme Options, Contextual links holds the switch and the site's address.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

/**
 * The books of the Bible as thebible.exposed names them: its slug, the number
 * of chapters, and the names by which a reference may call the book.
 *
 * @return array<string,array{0:int,1:string[]}>
 */
function paulus_bible_books() {
	return array(
		'genesis' => array( 50, array( 'Genesis', 'Gen.' ) ),
		'exodus' => array( 40, array( 'Exodus', 'Ex.', 'Exod.' ) ),
		'leviticus' => array( 27, array( 'Leviticus', 'Lev.' ) ),
		'numbers' => array( 36, array( 'Numbers', 'Num.' ) ),
		'deuteronomy' => array( 34, array( 'Deuteronomy', 'Deut.' ) ),
		'joshua' => array( 24, array( 'Joshua', 'Josh.' ) ),
		'judges' => array( 21, array( 'Judges', 'Judg.' ) ),
		'ruth' => array( 4, array( 'Ruth' ) ),
		'1-samuel' => array( 31, array( '1 Samuel', '1 Sam.' ) ),
		'2-samuel' => array( 24, array( '2 Samuel', '2 Sam.' ) ),
		'1-kings' => array( 22, array( '1 Kings', '1 Kgs.' ) ),
		'2-kings' => array( 25, array( '2 Kings', '2 Kgs.' ) ),
		'1-chronicles' => array( 29, array( '1 Chronicles', '1 Chr.', '1 Chron.' ) ),
		'2-chronicles' => array( 36, array( '2 Chronicles', '2 Chr.', '2 Chron.' ) ),
		'ezra' => array( 10, array( 'Ezra' ) ),
		'nehemiah' => array( 13, array( 'Nehemiah', 'Neh.' ) ),
		'esther' => array( 10, array( 'Esther', 'Esth.' ) ),
		'job' => array( 42, array( 'Job' ) ),
		'psalms' => array( 150, array( 'Psalms', 'Psalm', 'Ps.' ) ),
		'proverbs' => array( 31, array( 'Proverbs', 'Prov.' ) ),
		'ecclesiastes' => array( 12, array( 'Ecclesiastes', 'Eccl.' ) ),
		'song-of-solomon' => array( 8, array( 'Song of Solomon', 'Song of Songs', 'Song of Sol.' ) ),
		'isaiah' => array( 66, array( 'Isaiah', 'Isa.' ) ),
		'jeremiah' => array( 52, array( 'Jeremiah', 'Jer.' ) ),
		'lamentations' => array( 5, array( 'Lamentations', 'Lam.' ) ),
		'ezekiel' => array( 48, array( 'Ezekiel', 'Ezek.' ) ),
		'daniel' => array( 12, array( 'Daniel', 'Dan.' ) ),
		'hosea' => array( 14, array( 'Hosea', 'Hos.' ) ),
		'joel' => array( 3, array( 'Joel' ) ),
		'amos' => array( 9, array( 'Amos' ) ),
		'obadiah' => array( 1, array( 'Obadiah', 'Obad.' ) ),
		'jonah' => array( 4, array( 'Jonah' ) ),
		'micah' => array( 7, array( 'Micah', 'Mic.' ) ),
		'nahum' => array( 3, array( 'Nahum', 'Nah.' ) ),
		'habakkuk' => array( 3, array( 'Habakkuk', 'Hab.' ) ),
		'zephaniah' => array( 3, array( 'Zephaniah', 'Zeph.' ) ),
		'haggai' => array( 2, array( 'Haggai', 'Hag.' ) ),
		'zechariah' => array( 14, array( 'Zechariah', 'Zech.' ) ),
		'malachi' => array( 4, array( 'Malachi', 'Mal.' ) ),
		'matthew' => array( 28, array( 'Matthew', 'Matt.' ) ),
		'mark' => array( 16, array( 'Mark' ) ),
		'luke' => array( 24, array( 'Luke' ) ),
		'john' => array( 21, array( 'John' ) ),
		'acts' => array( 28, array( 'Acts' ) ),
		'romans' => array( 16, array( 'Romans', 'Rom.' ) ),
		'1-corinthians' => array( 16, array( '1 Corinthians', '1 Cor.' ) ),
		'2-corinthians' => array( 13, array( '2 Corinthians', '2 Cor.' ) ),
		'galatians' => array( 6, array( 'Galatians', 'Gal.' ) ),
		'ephesians' => array( 6, array( 'Ephesians', 'Eph.' ) ),
		'philippians' => array( 4, array( 'Philippians', 'Phil.' ) ),
		'colossians' => array( 4, array( 'Colossians', 'Col.' ) ),
		'1-thessalonians' => array( 5, array( '1 Thessalonians', '1 Thess.' ) ),
		'2-thessalonians' => array( 3, array( '2 Thessalonians', '2 Thess.' ) ),
		'1-timothy' => array( 6, array( '1 Timothy', '1 Tim.' ) ),
		'2-timothy' => array( 4, array( '2 Timothy', '2 Tim.' ) ),
		'titus' => array( 3, array( 'Titus' ) ),
		'philemon' => array( 1, array( 'Philemon', 'Philem.' ) ),
		'hebrews' => array( 13, array( 'Hebrews', 'Heb.' ) ),
		'james' => array( 5, array( 'James', 'Jas.' ) ),
		'1-peter' => array( 5, array( '1 Peter', '1 Pet.' ) ),
		'2-peter' => array( 3, array( '2 Peter', '2 Pet.' ) ),
		'1-john' => array( 5, array( '1 John' ) ),
		'2-john' => array( 1, array( '2 John' ) ),
		'3-john' => array( 1, array( '3 John' ) ),
		'jude' => array( 1, array( 'Jude' ) ),
		'revelation' => array( 22, array( 'Revelation', 'Rev.' ) ),
	);
}

/**
 * The address of The Bible Exposed, without a closing slash.
 *
 * @return string
 */
function paulus_bible_base() {
	$base = trim( (string) paulus_option( 'bible_links_base' ) );
	$base = '' === $base ? 'https://thebible.exposed' : $base;
	if ( 0 !== strpos( $base, 'https://' ) && 0 !== strpos( $base, 'http://' ) ) {
		return 'https://thebible.exposed';
	}
	return untrailingslashit( esc_url_raw( $base ) );
}

/**
 * Whether the reference links are on.
 *
 * @return bool
 */
function paulus_bible_links_on() {
	return (bool) paulus_option( 'bible_links' );
}

/**
 * The address of a reference on The Bible Exposed.
 *
 * @param string $slug    Book slug.
 * @param int    $chapter Chapter.
 * @param int    $verse   Verse, or 0 for the chapter.
 * @return string
 */
function paulus_bible_url( $slug, $chapter, $verse = 0 ) {
	return paulus_bible_base() . '/bible/' . $slug . '/' . (int) $chapter . '/' . ( $verse > 0 ? '#v' . (int) $verse : '' );
}

/**
 * The patterns that find a reference, and the book each name belongs to.
 *
 * One pattern: a name (longest first), a space, a chapter, and optionally a
 * colon, a verse and a range. A hyphen, an en dash or either one's entity
 * may join a range. The name keeps its capital, so "job" and "mark" in the
 * running text are never taken for books.
 *
 * @return array{0:string,1:array<string,array{0:string,1:int}>}
 */
function paulus_bible_pattern() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$by_name = array();
	foreach ( paulus_bible_books() as $slug => $book ) {
		foreach ( $book[1] as $name ) {
			$by_name[ $name ] = array( $slug, (int) $book[0] );
			if ( preg_match( '/^([123]) (.+)$/', $name, $o ) && false === strpos( $name, '.' ) ) {
				$by_name[ array( '', 'First', 'Second', 'Third' )[ (int) $o[1] ] . ' ' . $o[2] ] = array( $slug, (int) $book[0] );
			}
		}
	}
	$names = array_keys( $by_name );
	usort(
		$names,
		static function ( $a, $b ) {
			return strlen( $b ) - strlen( $a );
		}
	);
	$space = '(?:\s|&nbsp;|&\#160;|&\#x[aA]0;|\x{00A0})+';
	$alts  = array();
	foreach ( $names as $name ) {
		$alts[] = str_replace( ' ', $space, preg_quote( $name, '~' ) );
	}
	$dash    = '(?:\x{2013}|\x{2011}|-|&\#8211;|&\#8209;|&ndash;)';
	$colon   = '(?::|&\#58;)';
	$num   = '\d{1,3}(?:' . $colon . '\d{1,3}(?:' . $dash . '\d{1,3})?|' . $dash . '\d{1,3})?(?![\p{N}])';
	// Further parts of a list: "; 22", ", 14", "and 26", ", and 26", ranges
	// included. A semicolon is not followed by a capital ("; 2 Timothy" has its
	// own match); a comma or "and" only by "and" or a mark, never a word.
	$tail   = '(?:;\s*' . $num . '(?!' . $space . '\p{Lu})|(?:,\s*(?:and\s+)?|and\s+)' . $num . '(?!' . $space . '(?!and\b)\p{L}))';
	$cache  = array(
		'~(?<![\p{L}\p{N}.])(' . implode( '|', $alts ) . ')(?:' . $space . ')(\d{1,3})(?:' . $colon . '(\d{1,3})(?:' . $dash . '\d{1,3})?|' . $dash . '\d{1,3})?(?![\p{N}])((?:\s*' . $tail . ')*)~u',
		$by_name,
		'~(;|,(?:\s*and)?|\band)(\s*)(\d{1,3})(?:' . $colon . '(\d{1,3}))?(?:' . $dash . '\d{1,3})?~u',
	);
	return $cache;
}

/**
 * Link the references in one run of plain text.
 *
 * @param string $text Text between tags.
 * @return string
 */
function paulus_bible_link_text( $text ) {
	list( $pattern, $by_name, $item ) = paulus_bible_pattern();
	$linked = preg_replace_callback(
		$pattern,
		static function ( $m ) use ( $by_name, $item ) {
			$name = (string) preg_replace( '/(?:\s|&nbsp;|&\#160;|&\#x[aA]0;|\x{00A0})+/u', ' ', $m[1] );
			if ( ! isset( $by_name[ $name ] ) ) {
				return $m[0];
			}
			list( $slug, $chapters ) = $by_name[ $name ];
			$chapter                 = (int) $m[2];
			$verse                   = isset( $m[3] ) ? (int) $m[3] : 0;
			if ( $chapter < 1 || $chapter > $chapters || $verse > 176 ) {
				return $m[0];
			}
			$tail = isset( $m[4] ) ? $m[4] : '';
			$main = substr( $m[0], 0, strlen( $m[0] ) - strlen( $tail ) );
			$link = static function ( $label, $c, $v, $aria = '' ) use ( $slug ) {
				$name = '' === $aria ? '' : ' aria-label="' . esc_attr( $aria ) . '"';
				return '<a class="paulus-bible-link" href="' . esc_url( paulus_bible_url( $slug, $c, $v ) ) . '"' . $name . ' rel="noopener">' . $label . '</a>';
			};
			$out  = $link( $main, $chapter, $verse );
			if ( '' !== $tail ) {
				$last_chapter = $chapter;
				$has_verse    = $verse > 0;
				$out         .= preg_replace_callback(
					$item,
					static function ( $t ) use ( &$last_chapter, &$has_verse, $link, $chapters, $slug ) {
						$n   = (int) $t[3];
						$sep = $t[1] . $t[2];
						if ( isset( $t[4] ) && '' !== $t[4] ) { // chapter:verse.
							$c = $n;
							$v = (int) $t[4];
						} elseif ( ';' !== $t[1] && $has_verse ) { // A verse of the same chapter.
							$c = $last_chapter;
							$v = $n;
						} else { // A chapter.
							$c = $n;
							$v = 0;
						}
						if ( $c < 1 || $c > $chapters || $v > 176 ) {
							return $t[0];
						}
						$last_chapter = $c;
						$has_verse    = $v > 0;
						$book = paulus_bible_books()[ $slug ][1][0];
						return $sep . $link( substr( $t[0], strlen( $sep ) ), $c, $v, $book . ' ' . $c . ( $v ? ':' . $v : '' ) );
					},
					$tail
				);
			}
			return $out;
		},
		$text
	);
	// Invalid UTF-8 makes the /u pattern fail: keep the text as it was.
	return null === $linked ? $text : $linked;
}

/**
 * Link the references in a post's text.
 *
 * @param string $content Post content.
 * @return string
 */
function paulus_bible_links_filter( $content ) {
	if ( is_admin() || is_feed() || ! is_singular() || ! is_main_query() || doing_filter( 'get_the_excerpt' ) || (int) get_the_ID() !== (int) get_queried_object_id() ) {
		return $content;
	}
	if ( ! paulus_bible_links_on() || false === strpos( $content, '<' ) ) {
		return $content;
	}
	if ( ! apply_filters( 'paulus_bible_links_enabled', true, get_post() ) ) {
		return $content;
	}
	$skip_tags  = array( 'a', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'q', 'sup', 'sub', 'code', 'pre', 'cite', 'script', 'style', 'nav', 'button', 'textarea', 'select', 'svg', 'math' );
	$skip_class = '/\bclass=(?:["\'][^"\']*)?\b(?:quran|hadith|arabic|greek|hebrew|paulus-contents|paulus-faq-index|paulus-alpha|paulus-anchor|paulus-honorific)\b/i';
	$skip_lang  = '/\blang=(["\']?)(?:ar|he|el|grc|syr)(?:-[a-z0-9-]*)?\1(?=[\s\/>])/i';
	$void       = array( 'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr' );

	$pieces = preg_split( '/(<(?:[^>"\']|"[^"]*"|\'[^\']*\')*>)/', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
	if ( false === $pieces ) {
		return $content;
	}
	$stack = array(); // Open elements that forbid links.
	$out   = '';
	foreach ( $pieces as $piece ) {
		if ( '' === $piece ) {
			continue;
		}
		if ( '<' === $piece[0] ) {
			if ( preg_match( '#^<(/?)([a-zA-Z][a-zA-Z0-9]*)#', $piece, $m ) ) {
				$tag     = strtolower( $m[2] );
				$closing = '/' === $m[1];
				if ( $closing ) {
					for ( $i = count( $stack ) - 1; $i >= 0; $i-- ) {
						if ( $stack[ $i ] === $tag ) {
							array_splice( $stack, $i );
							break;
						}
					}
				} elseif ( ! in_array( $tag, $void, true ) && '/' !== substr( $piece, -2, 1 ) && ( $stack || in_array( $tag, $skip_tags, true ) || preg_match( $skip_class, $piece ) || preg_match( $skip_lang, $piece ) ) ) {
					$stack[] = $tag;
				}
			}
			$out .= $piece;
			continue;
		}
		$out .= ( $stack || '' === trim( $piece ) ) ? $piece : paulus_bible_link_text( $piece );
	}
	return $out;
}
// After the contextual links (15), which leave a reference they have already
// linked alone, and before the contents box (20) reads the headings.
add_filter( 'the_content', 'paulus_bible_links_filter', 16 );
