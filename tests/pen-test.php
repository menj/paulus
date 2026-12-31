<?php
/**
 * Pen marks (inc/pen.php): each chosen phrase is in one of its article's own
 * paragraphs and is marked once, the text is otherwise unchanged, and the
 * shortcode takes only the styles there are. WordPress is replaced by stubs.
 *
 * Run: php tests/pen-test.php
 *
 * @package Paulus
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'PAULUS_DIR', dirname( __DIR__ ) );
$paulus_pen_on = true;
function add_filter() {}
function add_action() {}
function add_shortcode() {}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}
function wp_strip_all_tags( $s ) {
	return trim( strip_tags( (string) $s ) );
}
function wp_kses( $s ) {
	return strip_tags( (string) $s, '<em><strong>' );
}
function shortcode_atts( $d, $a ) {
	return array_merge( $d, array_intersect_key( (array) $a, $d ) );
}
function paulus_option() {
	global $paulus_pen_on;
	return $paulus_pen_on;
}
require PAULUS_DIR . '/inc/pullquote.php';
require PAULUS_DIR . '/inc/pen.php';

$fails = 0;
function paulus_pen_check( $ok, $what ) {
	global $fails;
	$fails += $ok ? 0 : 1;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $what . "\n";
}

$manifest = json_decode( file_get_contents( PAULUS_DIR . '/content/manifest.json' ), true );
$files    = array();
foreach ( array( 'posts', 'journal', 'pages' ) as $set ) {
	foreach ( $manifest[ $set ] as $item ) {
		if ( ! empty( $item['file'] ) ) {
			$files[ $item['slug'] ] = $item['file'];
		}
	}
}
$marks = paulus_pen_marks();
$bad   = array();
foreach ( $marks as $slug => $list ) {
	if ( ! isset( $files[ $slug ] ) ) {
		$bad[] = "$slug (no such page)";
		continue;
	}
	$html = json_decode( file_get_contents( PAULUS_DIR . '/content/articles/' . $files[ $slug ] ), true )['content'];
	$html = paulus_pullquote_insert( preg_replace( '#\[paulus_figure.*?\[/paulus_figure\]#s', '<figure></figure>', $html ), $slug );
	$out  = paulus_pen_insert( $html, $slug );
	if ( count( $list ) !== substr_count( $out, 'class="paulus-pen ' ) || $html !== preg_replace( '#<span class="paulus-pen [^>]*>(.*?)</span>#s', '$1', $out ) ) {
		$bad[] = $slug;
	}
	foreach ( $list as $m ) {
		if ( ! in_array( $m['style'], paulus_pen_styles(), true ) || count( $list ) > 2 ) {
			$bad[] = "$slug (style or number)";
		}
	}
}
paulus_pen_check( $marks && ! $bad, 'every chosen phrase is marked once and the text is otherwise unchanged (' . count( $marks ) . ' pages): ' . implode( ', ', $bad ) );
paulus_pen_check( '<p>No mark.</p>' === paulus_pen_insert( '<p>No mark.</p>', 'the-measure' ), 'a text that lost its phrase is left alone' );
paulus_pen_check( str_contains( paulus_sc_pen( array( 'style' => 'circle' ), 'a <em>b</em><script>x</script>' ), 'data-pen="circle">a <em>b</em>x</span>' ), 'the shortcode keeps emphasis and drops other markup' );
paulus_pen_check( str_contains( paulus_sc_pen( array( 'style' => '"><b' ), 'a' ), 'data-pen="underline">a<' ), 'an unknown style becomes an underline' );
$paulus_pen_on = false;
paulus_pen_check( 'a' === paulus_sc_pen( '', 'a' ), 'with the marks off the shortcode leaves the words plain' );
exit( $fails ? 1 : 0 );
