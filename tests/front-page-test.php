<?php
/**
 * The front page: its sections stand in the order SSOT sets, and the
 * Charges have six tablets, each with two quotations the articles cite.
 *
 * Run: php tests/front-page-test.php
 *
 * @package Paulus
 */

// Run from the command line only: on a web server this file does nothing.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ );
foreach ( array( 'add_shortcode', 'add_action' ) as $name ) {
	eval( "function $name() {}" ); // phpcs:ignore Squiz.PHP.Eval
}
$root = dirname( __DIR__ );
require $root . '/inc/front-page.php';

$fail  = 0;
$check = function ( $ok, $message ) use ( &$fail ) {
	if ( ! $ok ) {
		echo "FAIL: $message\n";
		++$fail;
	}
};

// The case in order.
$template = (string) file_get_contents( $root . '/templates/front-page.html' );
$at       = -1;
foreach ( array( '[paulus_hero]', 'part="the-man"', '[paulus_tablets]', 'part="the-witnesses"', '[paulus_answers_teaser]', '[paulus_dilemma_teaser]', '[paulus_book_teaser]' ) as $step ) {
	$next = strpos( $template, $step );
	$check( false !== $next && $next > $at, "$step is missing or out of order" );
	$at = (int) $next;
}

// Six counts, six tablets, and every verse on them cited in an article.
$articles = '';
foreach ( glob( $root . '/content/articles/*.json' ) as $file ) {
	$articles .= json_decode( (string) file_get_contents( $file ), true )['content'] ?? '';
}
$pairs = paulus_tablet_pairs();
$check( array( 'I', 'II', 'III', 'IV', 'V', 'VI' ) === array_keys( $pairs ), 'the tablets are not the six counts' );
foreach ( $pairs as $count => $pair ) {
	foreach ( array( 'over', 'under' ) as $side ) {
		$check( '' !== $pair[ $side ], "Count $count has no $side text" );
		$check( false !== strpos( $articles, str_replace( 'Mark 1:15', 'Mark 1:14–15', $pair[ $side . '_ref' ] ) ), "{$pair[ $side . '_ref' ]} is cited in no article" );
	}
	$check( 1 === preg_match( '/^(Matthew|Mark) /', $pair['under_ref'] ), "Count $count: the words beneath are not from the gospels" );
}

echo $fail ? "$fail failed\n" : "The front page holds\n";
exit( $fail ? 1 : 0 );
