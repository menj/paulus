<?php
/**
 * The shipped texts are not public: content/ holds Journal entries before
 * their dates, so the web server must refuse it, and no script or template
 * may ask for it over HTTP.
 *
 * Run: php tests/content-private-test.php
 *
 * @package Paulus
 */

// Run from the command line only: on a web server this file does nothing.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$root = dirname( __DIR__ );
$fail = 0;

/**
 * Report one check.
 *
 * @param string $name What is checked.
 * @param bool   $ok   Whether it holds.
 */
function paulus_private_check( $name, $ok ) {
	global $fail;
	if ( ! $ok ) {
		echo "FAIL: $name\n";
		++$fail;
	}
}

paulus_private_check( 'content/.htaccess refuses the folder', false !== strpos( (string) @file_get_contents( $root . '/content/.htaccess' ), 'Require all denied' ) );

preg_match_all( '/^RedirectMatch 403 (\S+)$/m', (string) file_get_contents( $root . '/.htaccess' ), $m );
$refused = function ( $path ) use ( $m ) {
	foreach ( $m[1] as $rule ) {
		if ( preg_match( '#' . $rule . '#', $path ) ) {
			return true;
		}
	}
	return false;
};
foreach ( array( '/wp-content/themes/paulus/content/manifest.json', '/blog/wp-content/themes/paulus/content/articles/answers.json', '/wp-content/themes/paulus/content' ) as $path ) {
	paulus_private_check( "$path is refused", $refused( $path ) );
}
foreach ( array( '/wp-content/themes/paulus/assets/css/theme.css', '/wp-content/themes/paulus/assets/docs/notes.pdf', '/wp-content/uploads/content/a.jpg', '/journal/2027/04/content/' ) as $path ) {
	paulus_private_check( "$path stays open", ! $refused( $path ) );
}

$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root . '/inc', FilesystemIterator::SKIP_DOTS ) );
foreach ( $files as $file ) {
	paulus_private_check( $file->getFilename() . ' makes no public address in content/', ! preg_match( '#PAULUS_URI\s*\.\s*[\'"]/content/#', (string) file_get_contents( $file->getPathname() ) ) );
}

echo $fail ? "$fail failed\n" : "The shipped texts are private\n";
exit( $fail ? 1 : 0 );
