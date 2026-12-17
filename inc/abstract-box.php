<?php
/**
 * The abstract box: a framed "Abstract" section for an article, drawn by the
 * [abstract] shortcode and the Abstract Box block, in eight styles with
 * colours, a font and a corner radius set on one screen (Settings, Abstract
 * Box), a live preview, and optional schema.org JSON-LD. On by default; the
 * switch is on the Advanced tab. The code is in inc/abstract-box/; the
 * stylesheets and scripts are assets/css/paulus-abstract-box*.css and
 * assets/js/paulus-abstract-box-*.js.
 *
 * On the first load, paulus_abstract_box_import() takes over the settings of
 * an earlier standalone copy, under the theme's own names. The shortcode and
 * the block keep their old names, so existing posts need no change.
 *
 * inc/plugin-retire.php switches a leftover copy of that earlier plugin off,
 * and this module adds nothing while it is still loaded.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Defined before anything can stand aside: inc/plugin-retire.php switches
 * the plugin off only while this module is loaded.
 *
 * @return bool
 */
function paulus_abstract_box_ready() {
	foreach ( array( 'class-abstract-box-helpers', 'class-abstract-box-assets', 'class-abstract-box-shortcode', 'class-abstract-box-schema', 'class-abstract-box-block', 'class-abstract-box-settings', 'templates/shortcode', 'templates/admin-settings', 'templates/usage' ) as $file ) {
		if ( ! is_readable( PAULUS_DIR . '/inc/abstract-box/' . $file . '.php' ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Take over the plugin's settings, once.
 */
function paulus_abstract_box_import() {
	if ( get_option( 'paulus_abstract_box_imported' ) ) {
		return;
	}
	$old = get_option( 'abstract_box_options', null );
	if ( is_array( $old ) && false === get_option( 'paulus_abstract_box', false ) ) {
		update_option( 'paulus_abstract_box', $old );
	}
	update_option( 'paulus_abstract_box_imported', 1, false );
}

if ( defined( 'ABSTRACT_BOX_VERSION' ) || class_exists( '\Menj\AbstractBox\Helpers' ) ) {
	return;
}

// A half-uploaded theme: without every file the module stays out, and the
// plugin is not switched off (the ready function says so).
if ( ! paulus_abstract_box_ready() ) {
	return;
}

define( 'PAULUS_ABSTRACT_BOX_DIR', PAULUS_DIR . '/inc/abstract-box/' );
define( 'PAULUS_ABSTRACT_BOX_URL', get_stylesheet_directory_uri() . '/' );

paulus_abstract_box_import();

require_once PAULUS_ABSTRACT_BOX_DIR . 'class-abstract-box-helpers.php';
require_once PAULUS_ABSTRACT_BOX_DIR . 'class-abstract-box-assets.php';
require_once PAULUS_ABSTRACT_BOX_DIR . 'class-abstract-box-shortcode.php';
require_once PAULUS_ABSTRACT_BOX_DIR . 'class-abstract-box-schema.php';
require_once PAULUS_ABSTRACT_BOX_DIR . 'class-abstract-box-block.php';
require_once PAULUS_ABSTRACT_BOX_DIR . 'class-abstract-box-settings.php';

add_action(
	'init',
	static function () {
		( new Paulus_Abstract_Box_Settings() )->init();
		( new Paulus_Abstract_Box_Block() )->init();
		( new Paulus_Abstract_Box_Shortcode() )->init();
		( new Paulus_Abstract_Box_Schema() )->init();
		( new Paulus_Abstract_Box_Assets() )->init();
	},
	1
);
