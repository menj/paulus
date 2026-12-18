<?php
/**
 * The read-more fold for the Journal: a long entry is cut short behind a fade
 * and a "Read Full Article" button, with the whole text left in the HTML. It
 * applies to Journal entries only. The code is in inc/read-more/; the
 * stylesheets and scripts are assets/css/paulus-read-more*.css and
 * assets/js/paulus-read-more*.js. On by default; the switch and the rest of
 * the settings are under Appearance, Read More.
 *
 * On the first load, paulus_read_more_import() takes over the settings of an
 * earlier standalone copy (the plugin Read More Gate), under the theme's own
 * names. inc/plugin-retire.php switches a leftover copy of that plugin off,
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
function paulus_read_more_ready() {
	foreach ( array( 'inc/read-more/class-read-more.php', 'assets/css/paulus-read-more.css', 'assets/css/paulus-read-more-admin.css', 'assets/js/paulus-read-more.js', 'assets/js/paulus-read-more-admin.js' ) as $file ) {
		if ( ! is_readable( PAULUS_DIR . '/' . $file ) ) {
			return false;
		}
	}
	return true;
}

/**
 * Take over the plugin's settings, once. The post types and the excluded
 * categories are not carried over: the fold is for the Journal only.
 */
function paulus_read_more_import() {
	if ( get_option( 'paulus_read_more_imported' ) ) {
		return;
	}
	$old = get_option( 'menj_rmf_settings', null );
	if ( is_array( $old ) && false === get_option( 'paulus_read_more', false ) ) {
		unset( $old['post_types'], $old['exclude_terms'] );
		update_option( 'paulus_read_more', $old );
	}
	update_option( 'paulus_read_more_imported', 1, false );
}

if ( class_exists( 'MENJ_Read_More' ) ) {
	return;
}

// A half-uploaded theme: without every file the module stays out, and the
// plugin is not switched off (the ready function says so).
if ( ! paulus_read_more_ready() ) {
	return;
}

paulus_read_more_import();

require_once PAULUS_DIR . '/inc/read-more/class-read-more.php';

Paulus_Read_More::instance();
