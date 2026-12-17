<?php
/**
 * Abstract box built in (inc/abstract-box.php): the module loads, stands
 * aside while the plugin is loaded, takes over the plugin's settings once,
 * draws the box, and prints plain text when switched off. WordPress is
 * replaced by small stubs.
 *
 * Run: php tests/abstract-box-test.php
 *
 * @package Paulus
 */

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'PAULUS_DIR', dirname( __DIR__ ) );
define( 'PAULUS_VERSION', '0.0.0' );

$GLOBALS['t'] = array( 'actions' => array(), 'shortcodes' => array(), 'options' => array(), 'admin' => false );
function add_action( $hook, $cb, $pri = 10 ) {
	$GLOBALS['t']['actions'][ $hook ][] = $cb;
}
function add_filter( $hook, $cb ) {}
function add_shortcode( $tag, $cb ) {
	$GLOBALS['t']['shortcodes'][ $tag ] = $cb;
}
function get_option( $key, $default = false ) {
	return array_key_exists( $key, $GLOBALS['t']['options'] ) ? $GLOBALS['t']['options'][ $key ] : $default;
}
function update_option( $key, $value ) {
	$GLOBALS['t']['options'][ $key ] = $value;
	return true;
}
function get_stylesheet_directory_uri() {
	return 'https://example.org/theme';
}
function wp_parse_args( $args, $defaults = array() ) {
	return array_merge( $defaults, is_array( $args ) ? $args : array() );
}
function shortcode_atts( $pairs, $atts ) {
	return array_merge( $pairs, is_array( $atts ) ? array_intersect_key( $atts, $pairs ) : array() );
}
function sanitize_hex_color( $c ) {
	return preg_match( '/^#[0-9a-fA-F]{6}$/', (string) $c ) ? $c : '';
}
function sanitize_html_class( $c ) {
	return preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $c );
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function tag_escape( $s ) {
	return strtolower( preg_replace( '/[^a-zA-Z0-9_:]/', '', $s ) );
}
function wp_kses_post( $s ) {
	return $s;
}
function do_shortcode( $s ) {
	return $s;
}
function is_admin() {
	return $GLOBALS['t']['admin'];
}
function __( $s ) {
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

chk( true, 'stubs loaded' );
require PAULUS_DIR . '/inc/abstract-box.php';
chk( function_exists( 'paulus_abstract_box_ready' ) && paulus_abstract_box_ready(), 'the module is whole' );
chk( ! empty( $GLOBALS['t']['actions']['init'] ), 'the module starts on init' );
chk( 1 === get_option( 'paulus_abstract_box_imported' ), 'the import ran once' );

// Start the module: the init callback sets the hooks and the shortcode.
foreach ( $GLOBALS['t']['actions']['init'] as $cb ) {
	if ( $cb instanceof Closure ) {
		$cb();
	}
}
chk( isset( $GLOBALS['t']['shortcodes']['abstract'] ), 'the [abstract] shortcode keeps its name' );

$render = $GLOBALS['t']['shortcodes']['abstract'];
$o      = $render( array( 'title' => 'Summary', 'subtitle' => 'Part 1', 'style' => 'ruled' ), 'The text.' );
chk( false !== strpos( $o, 'class="paulus-abstract-box paulus-abstract-box--ruled' ), 'the box carries the theme class and style' );
chk( false !== strpos( $o, 'paulus-abstract-box__title">Summary<' ) && false !== strpos( $o, 'The text.' ), 'title and text are drawn' );
chk( false === strpos( $o, 'class="abstract-box' ), 'no class of the plugin remains' );
$o = $render( array( 'title_tag' => 'script', 'bg_color' => 'red' ), 'x' );
chk( false !== strpos( $o, '<div class="paulus-abstract-box__title"' ) && false === strpos( $o, '--paulus-ab-bg-color' ), 'a bad tag and a bad colour are refused' );

$GLOBALS['t']['options']['paulus_abstract_box'] = array( 'enabled' => false );
$o = $render( array(), 'Only the text.' );
chk( 'Only the text.' === $o, 'switched off, the text is printed without the box' );

// A second load finds the import done and keeps the stored options.
$GLOBALS['t']['options'] = array( 'abstract_box_options' => array( 'style' => 'card' ) );
paulus_abstract_box_import();
chk( array( 'style' => 'card' ) === get_option( 'paulus_abstract_box' ), 'the settings of the plugin are taken over' );
$GLOBALS['t']['options']['abstract_box_options'] = array( 'style' => 'ruled' );
paulus_abstract_box_import();
chk( array( 'style' => 'card' ) === get_option( 'paulus_abstract_box' ), 'a second import changes nothing' );

$src = file_get_contents( PAULUS_DIR . '/inc/plugin-retire.php' );
chk( false !== strpos( $src, "'abstract-box/abstract-box.php'" ) && false !== strpos( $src, 'paulus_abstract_box_ready' ), 'the plugin is on the retire list' );
$fn = file_get_contents( PAULUS_DIR . '/functions.php' );
chk( false !== strpos( $fn, "'abstract-box'" ), 'the module is on the load list' );

exit( $paulus_fail ? 1 : 0 );
