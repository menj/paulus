<?php
/**
 * The Qurʾān is quoted in English from Abdullah Yusuf Ali only (the owner's
 * rule in .claude/CLAUDE.md). No article may name another translation or carry
 * a phrase left over from the one the site used before 2.77.111.
 *
 * Run: php tests/quran-translation-test.php
 *
 * @package Paulus
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$bad = array(
	'Saheeh International',
	'Sahih International',
	'bearer of burdens will bear',
	'my Lord and your Lord, so worship Him',
	'O People of the Scripture',
	'as a criterion over it',
	'the Entirely Merciful',
	'has created [all] people',
);

$fail  = 0;
$files = glob( dirname( __DIR__ ) . '/content/articles/*.json' );
foreach ( $files as $file ) {
	$data = json_decode( file_get_contents( $file ), true );
	foreach ( $bad as $phrase ) {
		if ( false !== stripos( $data['content'], $phrase ) ) {
			++$fail;
			echo 'FAIL ' . basename( $file ) . ': "' . $phrase . "\"\n";
		}
	}
}
if ( ! $files ) {
	++$fail;
	echo "FAIL no articles found\n";
}
echo $fail ? "$fail failed\n" : 'OK ' . count( $files ) . " articles\n";
exit( $fail ? 1 : 0 );
