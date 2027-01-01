<?php
/**
 * The story: the chapters stand in the order SSOT sets, each series runs
 * unbroken from part 1, and no chapter opens on a bare heading.
 *
 * Run: php tests/story-test.php
 *
 * @package Paulus
 */

// Run from the command line only: on a web server this file does nothing.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$root  = dirname( __DIR__ );
$posts = json_decode( (string) file_get_contents( $root . '/content/manifest.json' ), true )['posts'];
$slugs = array_column( $posts, 'slug' );
$fail  = 0;

/**
 * Report one failure.
 *
 * @param string $message What is wrong.
 */
function paulus_story_fail( $message ) {
	global $fail;
	echo "FAIL: $message\n";
	++$fail;
}

// Events in the order they happen.
$runs = array(
	array( 'who-was-paul-of-tarsus', 'saul-the-persecutor', 'the-damascus-road', 'a-self-appointed-apostle', 'the-purse', 'the-roman', 'the-citizenship-and-the-appeal-to-caesar', 'a-psychological-portrait-of-paul', 'the-character-of-paul', 'the-measure' ),
	array( 'paul-the-father-of-a-new-religion', 'the-failed-prophet', 'a-death-the-scriptures-never-record', 'what-the-romans-saw', 'the-religion-of-paul-today', 'malaysia-and-southeast-asia', 'james-the-brother' ),
	array( 'james-the-brother', 'the-first-witnesses', 'the-quran-as-witness', 'paul-in-the-islamic-tradition', 'the-hostile-witnesses', 'an-epistle-to-the-churches-of-paul' ),
);
foreach ( $runs as $run ) {
	$last = -1;
	foreach ( $run as $slug ) {
		$at = array_search( $slug, $slugs, true );
		if ( false === $at || $at <= $last ) {
			paulus_story_fail( "$slug is missing or out of order" );
		}
		$last = (int) $at;
	}
}

// Sections and series are unbroken; the parts of a series count up from 1.
$seen = array();
$prev = null;
foreach ( $posts as $post ) {
	foreach ( array( 'part', 'series' ) as $key ) {
		$value = $post[ $key ] ?? null;
		if ( $value && $value !== ( $prev[ $key ] ?? null ) ) {
			if ( isset( $seen[ $key ][ $value ] ) ) {
				paulus_story_fail( "$key $value is broken up at {$post['slug']}" );
			}
			$seen[ $key ][ $value ] = true;
		}
	}
	if ( ! empty( $post['series'] ) ) {
		$want = $post['series'] === ( $prev['series'] ?? null ) ? $prev['part_no'] + 1 : 1;
		if ( $want !== $post['part_no'] ) {
			paulus_story_fail( "{$post['slug']} is part {$post['part_no']}, expected $want" );
		}
	}
	$text = (string) json_decode( (string) file_get_contents( $root . '/content/articles/' . $post['file'] ), true )['content'];
	if ( preg_match( '/^\s*<h[1-6]/', $text ) ) {
		paulus_story_fail( "{$post['slug']} opens on a heading" );
	}
	$prev = $post;
}

echo $fail ? "$fail failed\n" : "The story holds\n";
exit( $fail ? 1 : 0 );
