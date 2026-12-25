<?php
/**
 * Pullquotes: every article carries at least one.
 *
 * The quote is a sentence taken word for word from the article. The shipped
 * ones are chosen by hand in inc/data/pullquotes.json; a piece that is not
 * listed there, or whose sentence has since been edited away, gets a plain
 * statement picked from its own paragraphs. A piece that already has a
 * WordPress Pullquote block is left as written. Nothing is saved to the post.
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * The post types that carry a pullquote.
 *
 * @return string[]
 */
function murtadd_pullquote_types() {
	return (array) apply_filters( 'murtadd_pullquote_types', array( 'post', 'murtadd_guide', 'murtadd_rebuttal' ) );
}

/**
 * Text as a reader sees it, for comparing: no tags, entities or curly quotes.
 *
 * @param string $html Markup.
 * @return string
 */
function murtadd_pullquote_plain( $html ) {
	$text = html_entity_decode( (string) preg_replace( '/<[^>]*>/', '', (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = str_replace( array( '‘', '’', '“', '”' ), array( "'", "'", '"', '"' ), $text );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

/**
 * A sentence that can stand on its own, for a piece with no chosen one.
 * Questions, quotations and reported claims are passed over, so an objection
 * the piece answers is not lifted out as if the site said it.
 *
 * @param string $content Post content.
 * @return string Empty when nothing fits.
 */
function murtadd_pullquote_pick( $content ) {
	$content = (string) preg_split( '/<h[23][^>]*>\s*(?:Sources|Notes|References)/i', (string) $content )[0];
	// Innermost first, so a list inside a list leaves nothing behind.
	do {
		$content = (string) preg_replace( '#<(blockquote|ul|ol|figure|table|aside)\b[^>]*>(?:(?!<(?:blockquote|ul|ol|figure|table|aside)\b).)*?</\1>#is', ' ', $content, -1, $removed );
	} while ( $removed );
	$paras   = preg_split( '#</p>|\r?\n\s*\r?\n#i', $content, -1, PREG_SPLIT_NO_EMPTY );
	if ( count( $paras ) > 1 ) {
		array_shift( $paras );
	}
	$best  = '';
	$score = PHP_INT_MAX;
	foreach ( $paras as $para ) {
		foreach ( preg_split( '/(?<=[.!?])\s+/u', murtadd_pullquote_plain( $para ) ) as $sentence ) {
			$length = strlen( $sentence );
			if ( $length < 60 || $length > 190 || '.' !== substr( $sentence, -1 )
				|| preg_match( '/^(This|That|These|Those|It|He|She|They|But|And|So|Yet|Such|His|Her|Their|Here|There)\b/', $sentence )
				|| preg_match( '/["?()\[\]]|\d+:\d+|\b(argu(e|es|ed|ing)|claim(s|ed|ing)?|critics?|objections?|charges?|say(s|ing)?|said|writes?|writing|wrote|written|assert(s|ed|ing)?|contend(s|ed|ing)?|alleg(e|es|ed|edly|ing|ations?)|maintain(s|ed|ing)?|insist(s|ed|ing)?)\b/i', $sentence ) ) {
				continue;
			}
			if ( abs( $length - 115 ) < $score ) {
				$best  = $sentence;
				$score = abs( $length - 115 );
			}
		}
	}
	return $best;
}

/**
 * The quote for a post: its sentence and the words to set in bold.
 *
 * @param WP_Post $post Post.
 * @return array{0:string,1:string}
 */
function murtadd_pullquote_for( $post ) {
	static $chosen = null;
	if ( null === $chosen ) {
		$file   = get_stylesheet_directory() . '/inc/data/pullquotes.json';
		$chosen = is_readable( $file ) ? (array) json_decode( (string) file_get_contents( $file ), true ) : array();
	}
	$pick = isset( $chosen[ $post->post_name ] ) ? (array) $chosen[ $post->post_name ] : array();
	if ( ! empty( $pick[0] ) && false !== strpos( murtadd_pullquote_plain( $post->post_content ), murtadd_pullquote_plain( $pick[0] ) ) ) {
		return array( (string) $pick[0], (string) ( $pick[1] ?? '' ) );
	}
	return array( murtadd_pullquote_pick( $post->post_content ), '' );
}

/**
 * The two quote marks.
 *
 * @return array{0:string,1:string} Opening and closing.
 */
function murtadd_pullquote_marks() {
	$mark = '<svg class="murtadd-pq__mark murtadd-pq__mark--%s" width="28" height="22" viewBox="0 0 28 22" aria-hidden="true" focusable="false"><path d="%s"/></svg>';
	return array(
		sprintf( $mark, 'open', 'M0 22V12C0 6 3 2 9 0l2 3C7 5 5 7 5 10h7v12zm16 0V12c0-6 3-10 9-12l2 3c-4 2-6 4-6 7h7v12z' ),
		sprintf( $mark, 'close', 'M28 0v10c0 6-3 10-9 12l-2-3c4-2 6-4 6-7h-7V0zM12 0v10c0 6-3 10-9 12l-2-3c4-2 6-4 6-7H0V0z' ),
	);
}

/**
 * Give a WordPress Pullquote block the same two marks, on the page it belongs to.
 *
 * @param string $html Block markup.
 * @return string
 */
function murtadd_pullquote_block( $html ) {
	$start = strpos( (string) $html, '>' );
	$end   = strrpos( (string) $html, '</figure>' );
	if ( ! is_singular() || false === $start || false === $end ) {
		return $html;
	}
	list( $open, $close ) = murtadd_pullquote_marks();
	return substr( $html, 0, $start + 1 ) . $open . substr( $html, $start + 1, $end - $start - 1 ) . $close . substr( $html, $end );
}
add_filter( 'render_block_core/pullquote', 'murtadd_pullquote_block' );

/**
 * The figure. It repeats a sentence of the text, so assistive technology and
 * search snippets skip it.
 *
 * @param string $sentence Quote.
 * @param string $bold     Words within it to set in bold.
 * @return string
 */
function murtadd_pullquote_markup( $sentence, $bold = '' ) {
	$text = esc_html( wptexturize( $sentence ) );
	$bold = '' === $bold ? '' : esc_html( wptexturize( $bold ) );
	$at   = '' === $bold ? false : strpos( $text, $bold );
	if ( false !== $at ) {
		$text = substr_replace( $text, '<strong>' . $bold . '</strong>', $at, strlen( $bold ) );
	}
	list( $open, $close ) = murtadd_pullquote_marks();
	return "\n" . '<figure class="murtadd-pq" aria-hidden="true" data-nosnippet>' . $open
		. '<blockquote class="murtadd-pq__text">' . $text . '</blockquote>' . $close . '</figure>' . "\n";
}

/**
 * Put the figure between two top-level paragraphs, about a third of the way
 * down, and away from the paragraph it was taken from.
 *
 * @param string $html     Rendered text.
 * @param string $figure   Markup to add.
 * @param string $sentence The quoted sentence.
 * @return string
 */
function murtadd_pullquote_insert( $html, $figure, $sentence ) {
	preg_match_all( '#<(/?)(p|blockquote|div|ul|ol|table|figure|aside|section|details)\b[^>]*>#i', $html, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
	$depth = 0;
	$ends  = array();
	foreach ( $tags as $tag ) {
		$closing = '/' === $tag[1][0];
		if ( 'p' === strtolower( $tag[2][0] ) ) {
			if ( $closing && 0 === $depth ) {
				$ends[] = $tag[0][1] + strlen( $tag[0][0] );
			}
			continue;
		}
		$depth += $closing ? -1 : 1;
	}
	if ( ! $ends ) {
		return $html . $figure;
	}
	$count = count( $ends );
	$at    = max( 0, (int) floor( $count / 3 ) - 1 );
	$plain = murtadd_pullquote_plain( $sentence );
	// The first place from there on, then the places above, whose paragraphs on
	// both sides are free of the sentence.
	foreach ( array_merge( range( $at, $count - 1 ), $at ? range( $at - 1, 0 ) : array() ) as $i ) {
		$from = $i > 0 ? $ends[ $i - 1 ] : 0;
		$to   = $ends[ min( $i + 1, $count - 1 ) ];
		if ( false === strpos( murtadd_pullquote_plain( substr( $html, $from, $to - $from ) ), $plain ) ) {
			$at = $i;
			break;
		}
	}
	return substr( $html, 0, $ends[ $at ] ) . $figure . substr( $html, $ends[ $at ] );
}

/**
 * Whether the page being viewed takes a pullquote.
 *
 * @return bool
 */
function murtadd_pullquote_applies() {
	return murtadd_reading( 'pullquote_on' ) && ! is_feed() && is_singular( murtadd_pullquote_types() );
}

/**
 * The_content filter.
 *
 * @param string $content Rendered text.
 * @return string
 */
function murtadd_pullquote_filter( $content ) {
	global $page;
	$content = (string) $content;
	if ( ! murtadd_pullquote_applies() || ! in_the_loop() || ! is_main_query() || (int) $page > 1
		|| false !== strpos( $content, 'wp-block-pullquote' ) || false !== strpos( $content, 'class="murtadd-pq"' ) ) {
		return $content;
	}
	$post = get_post();
	if ( ! $post ) {
		return $content;
	}
	list( $sentence, $bold ) = murtadd_pullquote_for( $post );
	if ( '' === $sentence ) {
		return $content;
	}
	return murtadd_pullquote_insert( $content, murtadd_pullquote_markup( $sentence, $bold ), $sentence );
}
// After the link filters, so none of them rewrites the quote.
add_filter( 'the_content', 'murtadd_pullquote_filter', 39 );

/**
 * The stylesheet, on pages that can show a pullquote, with the chosen colour.
 */
function murtadd_pullquote_enqueue() {
	if ( ! is_singular() || ( ! murtadd_pullquote_applies() && ! has_block( 'core/pullquote' ) ) ) {
		return;
	}
	wp_enqueue_style( 'murtadd-pullquote', get_stylesheet_directory_uri() . '/assets/css/pullquote' . MURTADD_ASSET_SUFFIX . '.css', array( 'murtadd-main' ), MURTADD_VERSION );
	$colour = sanitize_hex_color( (string) murtadd_reading( 'pullquote_colour' ) );
	if ( $colour ) {
		wp_add_inline_style( 'murtadd-pullquote', ':root{--murtadd-pq-accent:' . $colour . ';}' );
	}
}
add_action( 'wp_enqueue_scripts', 'murtadd_pullquote_enqueue', 20 );
