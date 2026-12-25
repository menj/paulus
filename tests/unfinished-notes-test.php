<?php
/**
 * No shipped text may carry a note to its own editor, such as "check the
 * wording before it is quoted". Run: php tests/unfinished-notes-test.php
 */
$pattern = '/before (?:it|they|either|the \w+) (?:is|are) (?:quoted|used|cited)|(?:is|are|must) (?:to )?be checked|\b[Cc]heck (?:it|them|this|both|each|the [a-zA-Z ,]+) (?:against|before)|\b[Cc]heck them, and/u';
$fail    = 0;
$count   = 0;
foreach ( glob( __DIR__ . '/../content/articles/*.json' ) as $file ) {
	$data = json_decode( (string) file_get_contents( $file ), true );
	$text = wp_strip( (string) ( $data['content'] ?? '' ) );
	++$count;
	if ( preg_match( $pattern, $text, $m ) ) {
		echo 'FAIL ' . basename( $file ) . ': "' . $m[0] . "\"\n";
		++$fail;
	}
}

/** Drops tags, so that a note is found across inline markup. */
function wp_strip( string $html ): string {
	return (string) preg_replace( '/<[^>]+>/', '', $html );
}

echo $fail ? "{$fail} of {$count} texts carry an unfinished note.\n" : "ok   {$count} texts, no unfinished notes.\n";
exit( $fail ? 1 : 0 );
