<?php
/**
 * The end mark: a small symbol that closes the last paragraph.
 *
 * Ported into the theme from the Endmark plugin, on by default. It goes inside
 * the last paragraph of a rebuttal, Journal post, guide or letter, so it sits at
 * the end of the last line. A doubt's text is not post content, so doubts carry
 * none. Theme Options, Reading sets the symbol, the colour, the shortest piece
 * and whether phones see it.
 *
 * Steps aside while the Endmark plugin is active.
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * The post types that carry the mark.
 *
 * @return string[]
 */
function murtadd_endmark_types() {
	return (array) apply_filters( 'murtadd_endmark_types', array( 'post', 'murtadd_rebuttal', 'murtadd_guide', 'murtadd_letter' ) );
}

/**
 * Whether the mark is wanted on the page being viewed.
 *
 * @return bool
 */
function murtadd_endmark_applies() {
	if ( ! murtadd_reading( 'endmark_on' ) || class_exists( 'Endmark_Plugin' ) || is_feed() ) {
		return false;
	}
	return is_singular( murtadd_endmark_types() );
}

/**
 * Put the symbol inside the last paragraph.
 *
 * @param string $html Rendered text.
 * @return string
 */
function murtadd_endmark_insert( $html ) {
	$html = (string) $html;
	$pos  = strripos( $html, '</p>' );
	if ( false === $pos ) {
		return $html;
	}
	$symbol = (string) murtadd_reading( 'endmark_symbol' );
	$mark   = ' <span class="murtadd-endmark" aria-hidden="true">' . esc_html( $symbol ) . '</span>';
	return substr( $html, 0, $pos ) . $mark . substr( $html, $pos );
}

/**
 * The_content filter.
 *
 * @param string $content Rendered text.
 * @return string
 */
function murtadd_endmark_filter( $content ) {
	if ( ! murtadd_endmark_applies() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$min = (int) murtadd_reading( 'endmark_min_words' );
	if ( $min > 0 && str_word_count( wp_strip_all_tags( (string) $content ) ) < $min ) {
		return $content;
	}
	return murtadd_endmark_insert( (string) $content );
}
add_filter( 'the_content', 'murtadd_endmark_filter', 40 );
