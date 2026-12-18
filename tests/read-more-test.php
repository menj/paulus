<?php
/**
 * Read more fold built in (inc/read-more.php): the module loads, stands aside
 * while the plugin is loaded, takes over the plugin's settings once without
 * its post types, and folds Journal entries and nothing else. WordPress is
 * replaced by small stubs.
 *
 * Run: php tests/read-more-test.php
 *
 * @package Paulus
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'PAULUS_DIR', dirname( __DIR__ ) );
define( 'PAULUS_VERSION', '0.0.0' );

class WP_Post {
	public $ID           = 7;
	public $post_content = '';
	public $post_type    = 'paulus_journal';
}
$GLOBALS['t'] = array( 'actions' => array(), 'options' => array(), 'type' => 'paulus_journal', 'post' => null, 'logged' => false, 'filters' => array() );
function add_action( $hook, $cb, $pri = 10 ) {
	$GLOBALS['t']['actions'][ $hook ][] = $cb;
}
function add_filter( $hook, $cb, $pri = 10 ) {
	$GLOBALS['t']['filters'][ $hook ][] = $cb;
}
function apply_filters( $tag, $value ) {
	return $value;
}
function get_option( $key, $default = false ) {
	return array_key_exists( $key, $GLOBALS['t']['options'] ) ? $GLOBALS['t']['options'][ $key ] : $default;
}
function update_option( $key, $value ) {
	$GLOBALS['t']['options'][ $key ] = $value;
	return true;
}
function wp_parse_args( $args, $defaults = array() ) {
	return array_merge( $defaults, is_array( $args ) ? $args : array() );
}
function __( $s ) {
	return $s;
}
function is_admin() {
	return false;
}
function did_action() {
	return 1;
}
function is_feed() {
	return false;
}
function is_singular( $type = '' ) {
	return in_array( $GLOBALS['t']['type'], (array) $type, true );
}
function is_user_logged_in() {
	return $GLOBALS['t']['logged'];
}
function get_queried_object() {
	return $GLOBALS['t']['post'];
}
function post_password_required() {
	return false;
}
function wp_strip_all_tags( $s ) {
	return strip_tags( $s );
}
function absint( $n ) {
	return abs( (int) $n );
}
function strip_shortcodes( $s ) {
	return $s;
}

$paulus_fail = 0;
function chk( $ok, $what ) {
	global $paulus_fail;
	echo ( $ok ? 'PASS ' : 'FAIL ' ) . $what . "\n";
	if ( ! $ok ) {
		++$paulus_fail;
	}
}

$GLOBALS['t']['options']['menj_rmf_settings'] = array( 'height' => 520, 'post_types' => array( 'post' ), 'exclude_terms' => array( 3 ) );
require PAULUS_DIR . '/inc/read-more.php';
chk( paulus_read_more_ready(), 'the module is whole' );
chk( class_exists( 'Paulus_Read_More' ), 'the module is loaded' );
chk( 1 === get_option( 'paulus_read_more_imported' ), 'the import ran once' );
$saved = get_option( 'paulus_read_more' );
chk( 520 === $saved['height'] && ! isset( $saved['post_types'] ) && ! isset( $saved['exclude_terms'] ), 'the plugin settings are taken over without post types or categories' );

$post               = new WP_Post();
$post->post_content = str_repeat( 'word ', 500 );
$GLOBALS['t']['post'] = $post;
$gate               = Paulus_Read_More::instance();
chk( true === $gate->applies(), 'a long Journal entry is folded' );

$ref = new ReflectionClass( $gate );
$prop = $ref->getProperty( 'applies' );
$prop->setAccessible( true );

$GLOBALS['t']['type'] = 'post';
$prop->setValue( $gate, null );
chk( false === $gate->applies(), 'a post of another type is not folded' );
$GLOBALS['t']['type'] = 'page';
$prop->setValue( $gate, null );
chk( false === $gate->applies(), 'a page is not folded' );

$GLOBALS['t']['type']  = 'paulus_journal';
$post->post_content    = str_repeat( 'word ', 100 );
$prop->setValue( $gate, null );
chk( false === $gate->applies(), 'a short Journal entry shows in full' );

$post->post_content = str_repeat( 'word ', 500 );
$GLOBALS['t']['logged'] = true;
$sp = $ref->getProperty( 'settings' );
$sp->setAccessible( true );
$sp->setValue( $gate, null );
$GLOBALS['t']['options']['paulus_read_more'] = array( 'skip_logged_in' => 1 );
$prop->setValue( $gate, null );
chk( false === $gate->applies(), 'the logged-in switch shows the full entry' );

$src = file_get_contents( PAULUS_DIR . '/inc/plugin-retire.php' );
chk( false !== strpos( $src, "'read-more-gate/read-more-gate.php'" ) && false !== strpos( $src, 'paulus_read_more_ready' ), 'the plugin is on the retire list' );
chk( false !== strpos( file_get_contents( PAULUS_DIR . '/functions.php' ), "'read-more'" ), 'the module is on the load list' );
$leftover = '';
foreach ( array( 'inc/read-more/class-read-more.php', 'assets/css/paulus-read-more.css', 'assets/js/paulus-read-more.js', 'assets/css/paulus-read-more-admin.css', 'assets/js/paulus-read-more-admin.js' ) as $f ) {
	if ( preg_match( '/\brmf-|menjRmf|menj_rmf/', (string) file_get_contents( PAULUS_DIR . '/' . $f ) ) ) {
		$leftover .= $f . ' ';
	}
}
chk( '' === $leftover, 'no name of the plugin remains in the module (' . $leftover . ')' );

exit( $paulus_fail ? 1 : 0 );
