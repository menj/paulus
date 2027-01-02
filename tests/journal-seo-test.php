<?php
/**
 * The Journal under an SEO plugin (inc/seo.php): a year or month names itself
 * as its canonical, and the Journal is put in Rank Math's sitemap once.
 * WordPress is replaced by small stubs, and the two functions are read out of
 * inc/seo.php, so the test runs the shipped code.
 *
 * Run: php tests/journal-seo-test.php
 *
 * @package Paulus
 */

// Run from the command line only: on a web server this file does nothing.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$t_options = array();
$t_vars    = array();
$t_type    = 'paulus_journal';
$t_hooks   = array();

function add_filter( $name, $fn ) {
	$GLOBALS['t_hooks'][ $name ] = $fn;
}
function add_action( $name, $fn ) {
	$GLOBALS['t_hooks'][ $name ] = $fn;
}
function get_option( $name ) {
	return $GLOBALS['t_options'][ $name ] ?? false;
}
function update_option( $name, $value ) {
	$GLOBALS['t_options'][ $name ] = $value;
}
function get_query_var( $name ) {
	return $GLOBALS['t_vars'][ $name ] ?? '';
}
function is_post_type_archive( $type ) {
	return $type === $GLOBALS['t_type'];
}
function paulus_archive_url() {
	return 'https://x.test/journal/2026/12/page/2/';
}
eval( 'namespace RankMath\\Sitemap; class Cache { public static $cleared = 0; public static function invalidate_storage() { ++self::$cleared; } }' );

$source = (string) file_get_contents( dirname( __DIR__ ) . '/inc/seo.php' );
$start  = strpos( $source, 'function paulus_journal_canonical(' );
$last   = "add_action( 'admin_init', 'paulus_journal_sitemap_on' );";
$end    = strpos( $source, $last );
if ( false === $start || false === $end ) {
	echo "FAIL: the Journal functions are not in inc/seo.php\n";
	exit( 1 );
}
eval( substr( $source, $start, $end + strlen( $last ) - $start ) );

$fail = 0;

/**
 * Report one check.
 *
 * @param string $name What is checked.
 * @param bool   $ok   Whether it holds.
 */
function paulus_journal_seo_check( $name, $ok ) {
	global $fail;
	if ( ! $ok ) {
		echo "FAIL: $name\n";
		++$fail;
	}
}

$canonical = $t_hooks['rank_math/frontend/canonical'];
$journal   = 'https://x.test/journal/';
paulus_journal_seo_check( 'the whole Journal keeps the plugin\'s canonical', $journal === $canonical( $journal ) );
$t_vars = array( 'journal_year' => '2026', 'journal_monthnum' => '12' );
paulus_journal_seo_check( 'a month names itself', 'https://x.test/journal/2026/12/page/2/' === $canonical( $journal ) );
$t_type = 'other';
paulus_journal_seo_check( 'another archive is left alone', $journal === $canonical( $journal ) );
paulus_journal_seo_check( 'Yoast is answered too', isset( $t_hooks['wpseo_canonical'] ) );

$run = $t_hooks['admin_init'];
$key = 'rank-math-options-sitemap';
$run();
paulus_journal_seo_check( 'nothing is written without Rank Math', array() === $t_options );
define( 'RANK_MATH_VERSION', '1' );
$run();
paulus_journal_seo_check( 'nothing is written before Rank Math is set up', array() === $t_options );
$t_options[ $key ] = array( 'pt_post_sitemap' => 'on', 'items_per_page' => 200 );
$run();
paulus_journal_seo_check( 'the Journal is switched on', 'on' === ( $t_options[ $key ]['pt_paulus_journal_sitemap'] ?? '' ) );
paulus_journal_seo_check( 'the other settings are kept', 'on' === $t_options[ $key ]['pt_post_sitemap'] && 200 === $t_options[ $key ]['items_per_page'] );
paulus_journal_seo_check( 'the sitemap cache is cleared', 1 === \RankMath\Sitemap\Cache::$cleared );
$t_options[ $key ]['pt_paulus_journal_sitemap'] = 'off';
$run();
paulus_journal_seo_check( 'the owner can switch it off afterwards', 'off' === $t_options[ $key ]['pt_paulus_journal_sitemap'] );

echo $fail ? "$fail failed\n" : "Journal search checks passed\n";
exit( $fail ? 1 : 0 );
