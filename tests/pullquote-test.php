<?php
/**
 * Pullquotes (inc/pullquote.php): every article, Journal entry and reader's
 * guide that ships shows one; each chosen sentence is in its article word for
 * word; an editor's own block is kept; a text without an entry gets a sentence
 * of its own. WordPress is replaced by small stubs.
 *
 * Run: php tests/pullquote-test.php
 *
 * @package Paulus
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'PAULUS_DIR', dirname( __DIR__ ) );
function add_filter() {}
function add_action() {}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}
function wp_strip_all_tags( $s ) {
	return trim( strip_tags( (string) $s ) );
}
require PAULUS_DIR . '/inc/pullquote.php';

$fails = 0;
function paulus_pq_check( $ok, $what ) {
	global $fails;
	$fails += $ok ? 0 : 1;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $what . "\n";
}

$manifest = json_decode( file_get_contents( PAULUS_DIR . '/content/manifest.json' ), true );
$quotes   = paulus_pullquotes();
$files    = array();
foreach ( array( 'posts', 'journal', 'pages' ) as $set ) {
	foreach ( $manifest[ $set ] as $item ) {
		if ( ! empty( $item['file'] ) && ( 'pages' !== $set || isset( $quotes[ $item['slug'] ] ) ) ) {
			$files[ $item['slug'] ] = $item['file'];
		}
	}
}
$bad = array( 'missing' => array(), 'words' => array(), 'strong' => array(), 'one' => array(), 'auto' => array(), 'inside' => array() );
foreach ( $files as $slug => $file ) {
	$html = json_decode( file_get_contents( PAULUS_DIR . '/content/articles/' . $file ), true )['content'];
	$html = preg_replace( '#\[paulus_figure.*?\[/paulus_figure\]#s', '<figure><figcaption>x</figcaption></figure>', $html );
	$html = preg_replace( '#\[/?paulus_[^\]]*\]#', '', $html );
	if ( ! isset( $quotes[ $slug ] ) ) {
		$bad['missing'][] = $slug;
		continue;
	}
	$q = $quotes[ $slug ];
	if ( ! str_contains( paulus_pullquote_plain( $html ), paulus_pullquote_plain( $q['text'] ) ) ) {
		$bad['words'][] = $slug;
	}
	if ( 1 !== substr_count( $q['text'], $q['strong'] ) ) {
		$bad['strong'][] = $slug;
	}
	$out = paulus_pullquote_insert( $html, $slug );
	if ( 1 !== substr_count( $out, '<div class="paulus-pullquote"' ) || ! str_contains( $out, '<strong>' . esc_html( $q['strong'] ) . '</strong>' ) || $html !== preg_replace( '#<div class="paulus-pullquote".*?</p></div>#s', '', $out ) ) {
		$bad['one'][] = $slug;
	}
	$before = substr( $out, 0, strpos( $out, '<div class="paulus-pullquote"' ) );
	foreach ( array( 'blockquote', 'table', 'figure', 'div', 'p' ) as $t ) {
		if ( preg_match_all( "#<$t\\b#", $before ) !== substr_count( $before, "</$t>" ) ) {
			$bad['inside'][] = "$slug ($t)";
		}
	}
	if ( 1 !== substr_count( paulus_pullquote_insert( $html, 'no-such-slug' ), '<div class="paulus-pullquote"' ) ) {
		$bad['auto'][] = $slug;
	}
}
$count = count( $files );
paulus_pq_check( ! $bad['missing'], "every article and Journal entry has a chosen sentence ($count): " . implode( ', ', $bad['missing'] ) );
paulus_pq_check( ! $bad['words'], 'each sentence is in its article word for word: ' . implode( ', ', $bad['words'] ) );
paulus_pq_check( ! $bad['strong'], 'each bold phrase is in its sentence once: ' . implode( ', ', $bad['strong'] ) );
paulus_pq_check( ! $bad['one'], 'each text shows one card and is otherwise unchanged: ' . implode( ', ', $bad['one'] ) );
paulus_pq_check( ! $bad['inside'], 'no card falls inside a quotation, table, figure or box: ' . implode( ', ', $bad['inside'] ) );
paulus_pq_check( ! $bad['auto'], 'a text with no entry gets a sentence of its own: ' . implode( ', ', $bad['auto'] ) );
paulus_pq_check( ! array_diff_key( $quotes, $files ), 'no sentence is left for a page that is gone' );
$own = '<p>One.</p><figure class="wp-block-pullquote"><blockquote><p>Mine</p></blockquote></figure><p>Two.</p>';
paulus_pq_check( paulus_pullquote_insert( $own, 'the-flesh' ) === $own, "an editor's own Pullquote block is kept, and no other is added" );
paulus_pq_check( '' === paulus_pullquote_insert( '', 'the-flesh' ), 'an empty text stays empty' );
exit( $fails ? 1 : 0 );
