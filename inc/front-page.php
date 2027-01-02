<?php
/**
 * The front page, as a reader of first-century Jerusalem would know it: red
 * letters cut in limestone, like the warning stones of the Temple; a
 * charge read from wax tablets; and a list of witnesses with their seals, as
 * a Roman deed closed. The Charges are six tablets. Paul's words stand in the
 * wax, and the words of ʿĪsā ibn Maryam are cut in the wood beneath, as a
 * message could be hidden (Herodotus, Histories 7.239). The reader scrapes
 * the wax off (assets/js/tablets.js). Without script both texts are printed.
 *
 * @package Paulus
 */

defined( 'ABSPATH' ) || exit;

/**
 * The six pairs of the tablets, by count. Each is quoted on the site already:
 * I, II, V and VI in "Adapting the message to the pagans" (its table "ʿĪsā
 * ibn Maryam and Paul, side by side"), III at the head of "Seven doctrines:
 * the law and the covenant", IV in "The Islamic dilemma". English Standard
 * Version throughout.
 *
 * @return array<string,array{over:string,over_ref:string,under:string,under_ref:string}>
 */
function paulus_tablet_pairs() {
	return array(
		'I'   => array(
			'over'      => 'Who, though he was in the form of God, did not count equality with God a thing to be grasped.',
			'over_ref'  => 'Philippians 2:6',
			'under'     => 'Why do you call me good? No one is good except God alone.',
			'under_ref' => 'Mark 10:18',
		),
		'II'  => array(
			'over'      => 'From now on I will go to the Gentiles.',
			'over_ref'  => 'Acts 18:6',
			'under'     => 'Go nowhere among the Gentiles … but go rather to the lost sheep of the house of Israel.',
			'under_ref' => 'Matthew 10:5–6',
		),
		'III' => array(
			'over'      => 'For Christ is the end of the law for righteousness to everyone who believes.',
			'over_ref'  => 'Romans 10:4',
			'under'     => 'Do not think that I have come to abolish the Law or the Prophets; I have not come to abolish them but to fulfill them.',
			'under_ref' => 'Matthew 5:17',
		),
		'IV'  => array(
			'over'      => 'For I did not receive it from any man, nor was I taught it, but I received it through a revelation of Jesus Christ.',
			'over_ref'  => 'Galatians 1:12',
			'under'     => 'The time is fulfilled, and the kingdom of God is at hand; repent and believe in the gospel.',
			'under_ref' => 'Mark 1:15',
		),
		'V'   => array(
			'over'      => 'If you confess with your mouth that Jesus is Lord and believe in your heart that God raised him from the dead, you will be saved.',
			'over_ref'  => 'Romans 10:9',
			'under'     => 'Not everyone who says to me, ‘Lord, Lord,’ will enter the kingdom of heaven, but the one who does the will of my Father who is in heaven.',
			'under_ref' => 'Matthew 7:21',
		),
		'VI'  => array(
			'over'      => 'For I became your father in Christ Jesus through the gospel.',
			'over_ref'  => '1 Corinthians 4:15',
			'under'     => 'And call no man your father on earth, for you have one Father, who is in heaven.',
			'under_ref' => 'Matthew 23:9',
		),
	);
}

/**
 * The articles of a section as the front page names them: one entry for each
 * series, under the series' title.
 *
 * @param WP_Term $term Section.
 * @return array<int,array{title:string,label:string,url:string,excerpt:string,parts:int}>
 */
function paulus_front_chapters( $term ) {
	$seen = array();
	$out  = array();
	foreach ( paulus_chapters( $term->term_id ) as $post ) {
		$series = get_post_meta( $post->ID, '_paulus_series', true );
		if ( $series && isset( $seen[ $series ] ) ) {
			continue;
		}
		$seen[ $series ] = true;
		$parts           = (int) get_post_meta( $post->ID, '_paulus_parts', true );
		$title           = $parts > 1 ? get_post_meta( $post->ID, '_paulus_series_title', true ) : '';
		$out[]           = array(
			'title'   => $title ? $title : get_the_title( $post ),
			'label'   => (string) get_post_meta( $post->ID, '_paulus_label', true ),
			'url'     => (string) get_permalink( $post ),
			'excerpt' => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
			'parts'   => $parts,
		);
	}
	return $out;
}

/**
 * A line of text with its typographic quotation marks, escaped.
 *
 * @param string $text Text.
 * @return string
 */
function paulus_front_text( $text ) {
	return esc_html( html_entity_decode( wptexturize( $text ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * A line with a point between its words, as Roman stonecutters set it. The
 * point is drawn in the stylesheet; the text keeps its spaces, written as
 * entities since the hero drops white space between tags.
 *
 * @param string $text Text.
 * @return string
 */
function paulus_front_interpuncts( $text ) {
	return str_replace( ' ', '<span class="pf-point">&#32;</span>', esc_html( $text ) );
}

/**
 * "In 3 parts", or nothing for an article that stands alone.
 *
 * @param int $parts Number of parts.
 * @return string
 */
function paulus_front_parts_note( $parts ) {
	/* translators: %s: number of parts. */
	return $parts > 1 ? sprintf( _n( 'In %s part', 'In %s parts', $parts, 'paulus' ), number_format_i18n( $parts ) ) : '';
}

/**
 * A section's heading: its name and its Greek on one line, then the question it answers.
 *
 * @param string $key      Key in the Greek register.
 * @param string $name     Section name.
 * @param string $url      Its address.
 * @param string $question The question.
 * @param string $id       Id for the heading.
 * @return string
 */
function paulus_front_heading( $key, $name, $url, $question, $id ) {
	return '<h2 class="pf-head" id="' . esc_attr( $id ) . '"><span class="pf-head__run"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a><span class="screen-reader-text">: </span><span class="pf-head__greek" aria-hidden="true">' . paulus_greek_mark( $key ) . '</span></span>'
		. '<span class="pf-head__q">' . paulus_front_interpuncts( $question ) . '</span></h2>';
}

/**
 * [paulus_front_part part="the-man"] The Man or The Witnesses on the front
 * page: the question, the scene that raises it, and the articles that answer.
 *
 * @param array $atts Attributes: part, the section's slug.
 * @return string
 */
function paulus_sc_front_part( $atts ) {
	$atts  = shortcode_atts( array( 'part' => 'the-man' ), $atts, 'paulus_front_part' );
	$term  = get_term_by( 'slug', $atts['part'], 'category' );
	$story = paulus_front_story()[ $atts['part'] ] ?? null;
	$items = $term ? paulus_front_chapters( $term ) : array();
	if ( ! $items || ! $story ) {
		return '';
	}
	$id  = 'pf-' . $term->slug;
	$out = '<section class="pf-part pf-part--' . esc_attr( $term->slug ) . '" id="' . esc_attr( $term->slug ) . '" aria-labelledby="' . esc_attr( $id ) . '">'
		. paulus_front_heading( $term->slug, $term->name, get_term_link( $term ), $story['question'], $id )
		. '<p class="pf-part__scene">' . paulus_front_text( $story['bridge'] ) . '</p><ol class="pf-index">';
	foreach ( $items as $item ) {
		$note = paulus_front_parts_note( $item['parts'] );
		$out .= '<li class="pf-index__row"><p class="pf-index__label">' . esc_html( $item['label'] ) . '</p>'
			. '<h3 class="pf-index__title"><a href="' . esc_url( $item['url'] ) . '">' . paulus_front_text( $item['title'] ) . '</a></h3>'
			. '<p class="pf-index__text">' . paulus_front_text( $item['excerpt'] ) . ( $note ? ' <span class="pf-index__parts">' . esc_html( $note ) . '</span>' : '' ) . '</p></li>';
	}
	return $out . '</ol></section>';
}
add_shortcode( 'paulus_front_part', 'paulus_sc_front_part' );

/**
 * [paulus_tablets] The Charges: the six counts on their coins, and a tablet to each.
 *
 * The markup is complete without script: the numerals are links to the
 * tablets, and each tablet prints both texts. The script turns the numerals into
 * tabs and lays the wax with Paul's text over the other.
 *
 * @return string
 */
function paulus_sc_tablets() {
	$term = get_term_by( 'slug', 'the-charges', 'category' );
	if ( ! $term ) {
		return '';
	}
	$story  = paulus_front_story()['the-charges'];
	$pairs  = paulus_tablet_pairs();
	$first  = '';
	$tabs   = '';
	$leaves = '';
	foreach ( paulus_front_chapters( $term ) as $item ) {
		if ( ! preg_match( '/^Count[\s·]+([IVX]+)$/u', $item['label'], $m ) ) {
			$first .= '<p class="paulus-part__first"><span class="paulus-part__first-label">' . esc_html__( 'Read first', 'paulus' ) . '</span> <a href="' . esc_url( $item['url'] ) . '">' . paulus_front_text( $item['title'] ) . '</a></p>';
			continue;
		}
		if ( ! isset( $pairs[ $m[1] ] ) ) {
			continue;
		}
		$n    = $m[1];
		$pair = $pairs[ $n ];
		$id   = 'count-' . strtolower( $n );
		$note = paulus_front_parts_note( $item['parts'] );
		/* translators: %s: Roman numeral. */
		$count   = sprintf( __( 'Count %s', 'paulus' ), $n );
		$tabs   .= '<li role="presentation"><a class="pf-tab" id="tab-' . esc_attr( $id ) . '" href="#' . esc_attr( $id ) . '"><span class="pf-coin"><span class="pf-coin__word">' . esc_html__( 'Count', 'paulus' ) . ' </span>' . esc_html( $n ) . '</span><span class="pf-tab__t">' . paulus_front_text( $item['title'] ) . '</span></a></li>';
		$leaves .= '<article class="pf-leaf" id="' . esc_attr( $id ) . '">'
			. '<div class="pf-leaf__page">'
			. '<blockquote class="pf-leaf__over"><p>' . esc_html( $pair['over'] ) . '</p><footer>' . esc_html__( 'Paul', 'paulus' ) . ', <cite>' . esc_html( $pair['over_ref'] ) . '</cite></footer></blockquote>'
			. '<blockquote class="pf-leaf__under"><p>' . esc_html( $pair['under'] ) . '</p><footer>' . esc_html__( 'ʿĪsā ibn Maryam', 'paulus' ) . ', <cite>' . esc_html( $pair['under_ref'] ) . '</cite></footer></blockquote>'
			. '</div>'
			. '<div class="pf-leaf__foot"><h4 class="pf-leaf__title"><span class="pf-leaf__count">' . esc_html( $count ) . '</span> ' . paulus_front_text( $item['title'] ) . '</h4>'
			. '<p class="pf-leaf__text">' . paulus_front_text( $item['excerpt'] ) . ( $note ? ' <span class="paulus-chapter__parts">' . esc_html( $note ) . '</span>' : '' ) . '</p>'
			. '<p class="pf-leaf__acts"><button type="button" class="pf-scrape" hidden data-on="' . esc_attr__( 'Pour the wax back', 'paulus' ) . '">' . esc_html__( 'Scrape off the wax', 'paulus' ) . '</button>'
			. '<a class="pf-read" href="' . esc_url( $item['url'] ) . '">' . esc_html( sprintf( /* translators: %s: "Count III". */ __( 'Read %s', 'paulus' ), $count ) ) . '<span class="screen-reader-text">: ' . paulus_front_text( $item['title'] ) . '</span></a></p></div>'
			. '</article>';
	}
	if ( '' === $leaves ) {
		return '';
	}
	wp_enqueue_script( 'paulus-tablets', PAULUS_URI . '/assets/js/tablets.js', array(), PAULUS_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	$verdict = get_page_by_path( 'the-verdict' );
	$verdict = $verdict && 'publish' === $verdict->post_status ? '<a href="' . esc_url( get_permalink( $verdict ) ) . '">' . esc_html__( 'Read the verdict', 'paulus' ) . '</a>' : '';
	$greek   = paulus_greek_mark( $term->slug );
	return '<section class="pf-charges" id="the-charges" aria-labelledby="pf-the-charges" data-tablets><div class="pf-charges__in">'
		. '<div class="pf-charges__head"><p class="paulus-story"><span class="paulus-story__label">' . esc_html( $story['label'] ) . '</span> ' . paulus_front_text( $story['bridge'] ) . '</p>'
		. '<header class="paulus-part__head">' . ( $greek ? '<p class="paulus-greek-line">' . $greek . '</p>' : '' ) . '<h2 class="paulus-part__title" id="pf-the-charges"><a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></h2>'
		. ( $term->description ? '<p class="paulus-part__description">' . paulus_front_text( $term->description ) . '</p>' : '' ) . '</header>' . $first . '</div>'
		. '<h3 class="pf-charges__how" id="pf-tablets">' . paulus_front_text( __( 'Paul wrote in the wax. Scrape it off, and read what ʿĪsā said, cut in the wood beneath.', 'paulus' ) ) . '</h3>'
		. '<ul class="pf-tabs" aria-label="' . esc_attr__( 'The six counts', 'paulus' ) . '">' . $tabs . '</ul>'
		. '<div class="pf-leaves">' . $leaves . '</div>'
		/* translators: 1: tablets scraped, 2: all tablets. */
		. '<p class="pf-charges__tally" role="status" data-tally="' . esc_attr__( '%1$s of %2$s tablets scraped.', 'paulus' ) . '"><span></span> ' . $verdict . '</p>'
		. '</div></section>';
}
add_shortcode( 'paulus_tablets', 'paulus_sc_tablets' );

/**
 * The front page's own stylesheet.
 */
function paulus_front_assets() {
	if ( is_front_page() ) {
		wp_enqueue_style( 'paulus-front', PAULUS_URI . '/assets/css/front.css', array( 'paulus-theme' ), PAULUS_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'paulus_front_assets', 40 );
