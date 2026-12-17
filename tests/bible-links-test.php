<?php
/**
 * Bible references link to The Bible Exposed (inc/bible-links.php). WordPress
 * is replaced by small stubs.
 *
 * Run: php tests/bible-links-test.php
 *
 * @package Paulus
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['paulus_bl'] = array( 'filters' => array(), 'options' => array( 'bible_links' => 1, 'bible_links_base' => 'https://thebible.exposed' ) );
function add_filter( $hook, $cb, $pri = 10 ) {
	$GLOBALS['paulus_bl']['filters'][ $hook ][ $pri ][] = $cb;
}
function paulus_option( $key ) {
	return $GLOBALS['paulus_bl']['options'][ $key ] ?? '';
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_url( $u ) {
	return $u;
}
function esc_url_raw( $u ) {
	return $u;
}
function untrailingslashit( $s ) {
	return rtrim( $s, '/' );
}
function is_admin() {
	return false;
}
function is_feed() {
	return false;
}
function is_singular() {
	return true;
}
function is_main_query() {
	return true;
}
function doing_filter( $f ) {
	return false;
}
function get_the_ID() {
	return 7;
}
function get_queried_object_id() {
	return 7;
}
function get_post() {
	return null;
}
function apply_filters( $tag, $value ) {
	return $value;
}

require dirname( __DIR__ ) . '/inc/bible-links.php';

$fail = 0;
function chk( $ok, $what ) {
	global $fail;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $what . "\n";
	$fail += $ok ? 0 : 1;
}

$B = 'https://thebible.exposed/bible/';
$t = static function ( $html ) {
	return paulus_bible_links_filter( $html );
};

$o = $t( '<p>Paul writes in 1 Corinthians 2:9 that</p>' );
chk( false !== strpos( $o, 'href="' . $B . '1-corinthians/2/#v9"' ) && false !== strpos( $o, '>1 Corinthians 2:9</a>' ), 'a verse links to its chapter and verse' );
$o = $t( '<p>see Romans 10:6–8 and Romans 10:6&#8211;8.</p>' );
chk( 2 === substr_count( $o, 'href="' . $B . 'romans/10/#v6"' ) && false !== strpos( $o, '>Romans 10:6–8</a>' ) && false !== strpos( $o, '>Romans 10:6&#8211;8</a>' ), 'a range links to its first verse, whichever dash' );
$o = $t( '<p>the whole of Galatians 3 is</p>' );
chk( false !== strpos( $o, 'href="' . $B . 'galatians/3/"' ), 'a chapter links to the chapter' );
$o = $t( '<p>1 John 3:16 and John 3:16 and 2&nbsp;Corinthians 11:25</p>' );
chk( false !== strpos( $o, $B . '1-john/3/#v16' ) && false !== strpos( $o, $B . 'john/3/#v16' ) && false !== strpos( $o, $B . '2-corinthians/11/#v25' ), 'numbered books, and a non-breaking space' );
$o = $t( '<p>1 Cor. 15:3 and Matt. 5:17 and Ps. 22:1</p>' );
chk( false !== strpos( $o, $B . '1-corinthians/15/#v3' ) && false !== strpos( $o, $B . 'matthew/5/#v17' ) && false !== strpos( $o, $B . 'psalms/22/#v1' ), 'usual abbreviations' );
$o = $t( '<p>Psalm 22:1 and Song of Songs 2:4</p>' );
chk( false !== strpos( $o, $B . 'psalms/22/#v1' ) && false !== strpos( $o, $B . 'song-of-solomon/2/#v4' ), 'Psalm and Song of Songs' );

$o = $t( '<p>The mark of the beast, a job well done, and Jude was there. Qurʾān 3:50, Sūrah 4:157.</p>' );
chk( false === strpos( $o, '<a ' ), 'a book name alone, and Qurʾān references, are never linked' );
$o = $t( '<p>King James 1611</p>' );
chk( false === strpos( $o, '<a ' ), 'a year after a name is not a chapter' );
$o = $t( '<p>Obadiah 9 and Obadiah 1:9</p>' );
chk( 1 === substr_count( $o, '<a ' ) && false !== strpos( $o, $B . 'obadiah/1/#v9' ), 'a chapter the book does not have is not linked' );

$o = $t( '<p><a href="/x/">1 Corinthians 2:9</a></p><h2>Romans 5:1</h2><blockquote><p>Romans 5:1</p></blockquote><p>x<sup><a href="#fn">1 Corinthians 2:9</a></sup></p>' );
chk( 2 === substr_count( $o, '<a ' ) && false === strpos( $o, 'thebible.exposed' ), 'nothing inside a link, a heading, a quotation or a reference mark' );
$o = $t( '<p class="arabic" lang="ar">Romans 5:1</p><p lang="grc">Romans 5:1</p>' );
chk( false === strpos( $o, 'thebible.exposed' ), 'no link in an Arabic or Greek block' );
$o = $t( '<ol class="footnotes"><li id="fn1">1 Corinthians 2:9 (ESV). <a href="#ref1">↩</a></li></ol>' );
chk( false !== strpos( $o, $B . '1-corinthians/2/#v9' ), 'a footnote is linked' );
$o = $t( '<p>Romans 5:1 and Romans 5:1</p>' );
chk( 2 === substr_count( $o, 'thebible.exposed' ), 'every reference is linked, not only the first' );

$GLOBALS['paulus_bl']['options']['bible_links'] = 0;
$o = $t( '<p>Romans 5:1</p>' );
chk( false === strpos( $o, '<a ' ), 'the switch turns the links off' );
$GLOBALS['paulus_bl']['options']['bible_links'] = 1;
$GLOBALS['paulus_bl']['options']['bible_links_base'] = 'javascript:alert(1)';
chk( 'https://thebible.exposed' === paulus_bible_base(), 'an address that is not http or https falls back' );
$GLOBALS['paulus_bl']['options']['bible_links_base'] = 'https://staging.example.org/';
chk( 'https://staging.example.org/bible/romans/5/#v1' === paulus_bible_url( 'romans', 5, 1 ), 'the address is configurable' );

// Every slug is one the site serves: the book list is the site's own.
$tbe = '/home/user/menj/tbe/data/books.json';
if ( is_readable( $tbe ) ) {
	$slugs = array_column( json_decode( file_get_contents( $tbe ), true ), 'chapters', 'slug' );
	$mine  = array();
	foreach ( paulus_bible_books() as $s => $b ) {
		$mine[ $s ] = $b[0];
	}
	chk( $slugs === $mine, 'the 66 books, slugs and chapter counts match The Bible Exposed' );
} else {
	echo "SKIP the book list is compared with The Bible Exposed when its repository is beside this one\n";
}

$o = $t( '<p>Acts 9; 22; 26 and Romans 3:23, 25; 5:8 and First Corinthians 2:9, 2 Timothy 3:16</p>' );
chk( false !== strpos( $o, '>Acts 9</a>; <a' ) && false !== strpos( $o, 'acts/22/"' ) && false !== strpos( $o, 'acts/26/"' ), 'a chapter list links each chapter' );
chk( false !== strpos( $o, 'romans/3/#v25"' ) && false !== strpos( $o, 'romans/5/#v8"' ), 'a verse list links each verse and chapter:verse' );
chk( false !== strpos( $o, '1-corinthians/2/#v9"' ) && false !== strpos( $o, '>First Corinthians 2:9</a>' ), 'First Corinthians is linked' );
chk( false !== strpos( $o, '2-timothy/3/#v16"' ) && false === strpos( $o, '1-corinthians/2/#v2"' ), 'a numbered book after a comma is its own reference' );
$o = $t( '<p>John 3:16, 5 men came. Mark 4:1; 2 Kings 2:1.</p>' );
chk( false === strpos( $o, 'john/3/#v5"' ) && false !== strpos( $o, '2-kings/2/#v1"' ), 'prose after a comma is not taken for a verse' );

$o = $t( '<p>Romans 3:23; 5:8-10 and Acts 9; 22 and 26, and John 1:1, 3-5.</p>' );
chk( false !== strpos( $o, '>5:8-10</a>' ) && false !== strpos( $o, '>3-5</a>' ), 'a ranged list item is linked whole' );
chk( false !== strpos( $o, '>26</a>' ) && false !== strpos( $o, 'acts/26/"' ), 'an item after "and" is linked' );
chk( false !== strpos( $o, 'aria-label="Romans 5:8"' ) && false !== strpos( $o, 'aria-label="Acts 22"' ), 'a list item names its book, chapter and verse' );
$o = $t( '<p>Romans 3:23 and 5 others came.</p>' );
chk( false === strpos( $o, 'romans/5/' ), '"and" before a word is not a list' );

exit( $fail ? 1 : 0 );
