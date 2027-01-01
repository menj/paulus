<?php
/**
 * Every year from 100 to 1499 that a word dates ("about 200", "in 325",
 * "d. 767") carries CE or BCE. Quotations and the pages that reprint
 * another author keep their own wording.
 *
 * Run: php tests/era-test.php
 *
 * @package Paulus
 */

// Run from the command line only: on a web server this file does nothing.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$year  = '(?:[1-9]\d{2}|1[0-4]\d{2})';
$bare  = '/(?:\b(?:in|about|around|until|year)\s|\b(?:c|d)\.\s)' . $year . '(?:\s?[–-]\s?\d{1,4}|\sto\s\d{2,4})?(?![\d\/]|[:,.]\d|\s?[–-]\d|\s(?:CE|BCE|disciples|ringgit|per|words|verses|pages|million)\b|\sto\s\d|\s?–c\.)/u';
$fail  = 0;
$files = glob( dirname( __DIR__ ) . '/content/articles/*.json' );

foreach ( $files as $file ) {
	if ( 'dale-b-martin-luke-versus-paul.json' === basename( $file ) ) {
		continue;
	}
	$text = (string) json_decode( (string) file_get_contents( $file ), true )['content'];
	$text = preg_replace( '#<sup.*?</sup>|<blockquote.*?</blockquote>#s', '', $text );
	$text = preg_replace( '#<[^>]+>|\[/?paulus_[^\]]*\]#', ' ', $text );
	$text = preg_replace( '/"[^"\n]*"|“[^”\n]*”/u', '""', $text );
	if ( preg_match_all( $bare, $text, $m ) ) {
		foreach ( $m[0] as $hit ) {
			echo 'FAIL: ' . basename( $file ) . ": $hit\n";
			++$fail;
		}
	}
}

echo $fail ? "$fail failed\n" : "Every early year carries its era\n";
exit( $fail ? 1 : 0 );
