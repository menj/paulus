<?php
/**
 * Links between articles: every [paulus_link] in the shipped text names a page,
 * an article, a Journal entry or a section that the manifest ships.
 *
 * A file's name is not always its address ("c05-adapting-the-message.json" is
 * at "the-foundations-of-pauline-doctrine"), and a link to an address that
 * does not exist prints the bare slug on the page.
 *
 * Run: php tests/article-links-test.php
 *
 * @package Paulus
 */

// Run from the command line only: on a web server this file does nothing.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$root     = dirname( __DIR__ );
$manifest = json_decode( (string) file_get_contents( $root . '/content/manifest.json' ), true );
$slugs    = array();

array_walk_recursive(
	$manifest,
	function ( $value, $key ) use ( &$slugs ) {
		if ( 'slug' === $key ) {
			$slugs[ $value ] = true;
		}
	}
);

$fail  = 0;
$links = 0;

foreach ( glob( $root . '/content/articles/*.json' ) as $file ) {
	$data = json_decode( (string) file_get_contents( $file ), true );
	preg_match_all( '/\[paulus_link\b[^\]]*\bslug="([^"]*)"/', (string) ( $data['content'] ?? '' ), $m );
	foreach ( $m[1] as $slug ) {
		++$links;
		if ( ! isset( $slugs[ $slug ] ) ) {
			echo 'FAIL: ' . basename( $file ) . ' links to "' . $slug . "\", which is not in the manifest\n";
			++$fail;
		}
	}
}

if ( ! $links ) {
	echo "FAIL: no links found\n";
	++$fail;
}

echo $fail ? "$fail failed\n" : "All $links article links resolve\n";
exit( $fail ? 1 : 0 );
