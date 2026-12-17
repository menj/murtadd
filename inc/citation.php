<?php
/**
 * The citation box: how to cite this page, in 20 styles.
 *
 * Ported into the theme from the CitePress plugin, on by default. It prints at
 * the foot of doubts, rebuttals, Journal posts and guides (switch: Theme
 * Options, Reading) and answers the [cite] shortcode anywhere. The author of
 * every citation is the site name, never a person. Six file exports (BibTeX,
 * RIS, EndNote, CSL JSON, CFF, Dublin Core) are built in the browser by
 * assets/js/citation.js from the data the box carries.
 *
 * Not carried over from the plugin: its analytics, its inline and bibliography
 * shortcodes, and its extra meta tags.
 *
 * Steps aside while the CitePress plugin is active.
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * The styles: id => name, full name and template. Filter: murtadd_citation_formats.
 *
 * @return array<string,array{name:string,full:string,template:string}>
 */
function murtadd_citation_formats() {
	static $formats = null;
	if ( null === $formats ) {
		$raw     = file_get_contents( get_stylesheet_directory() . '/inc/data/citation-formats.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file.
		$decoded = is_string( $raw ) ? json_decode( $raw, true ) : null;
		$formats = (array) apply_filters( 'murtadd_citation_formats', is_array( $decoded ) ? $decoded : array() );
	}
	return $formats;
}

/**
 * The file exports.
 *
 * @return array<string,array{label:string}>
 */
function murtadd_citation_exports() {
	return array(
		'bibtex'      => array( 'label' => 'BibTeX' ),
		'ris'         => array( 'label' => 'RIS' ),
		'endnote'     => array( 'label' => 'EndNote' ),
		'csl-json'    => array( 'label' => 'CSL JSON' ),
		'cff'         => array( 'label' => 'CFF' ),
		'dublin-core' => array( 'label' => 'Dublin Core' ),
	);
}

/**
 * The post types that get the box without a shortcode.
 *
 * @return string[]
 */
function murtadd_citation_types() {
	return (array) apply_filters( 'murtadd_citation_types', array( 'post', 'murtadd_doubt', 'murtadd_rebuttal', 'murtadd_guide' ) );
}

/**
 * Whether the box can appear on the page being viewed.
 *
 * @return bool
 */
function murtadd_citation_on_this_page() {
	if ( ! murtadd_reading( 'citation_on' ) || defined( 'CITEPRESS_VERSION' ) || ! is_singular() ) {
		return false;
	}
	return ( murtadd_reading( 'citation_auto' ) && is_singular( murtadd_citation_types() ) ) || murtadd_reading_has_shortcode( 'cite' );
}

/**
 * The words that fill a template.
 *
 * @param WP_Post $post The page cited.
 * @return array<string,string> Placeholder (with braces) => value, ready to print.
 */
function murtadd_citation_values( $post ) {
	$title  = wp_specialchars_decode( get_the_title( $post ), ENT_QUOTES );
	$url    = (string) get_permalink( $post );
	$ts     = (int) get_post_time( 'U', true, $post );
	$author = (string) apply_filters( 'murtadd_citation_author', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $post );
	$now    = time();
	return array(
		'{author}'               => esc_html( $author ),
		'{sitename}'             => esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
		'{title}'                => esc_html( $title ),
		'{date}'                 => esc_html( wp_date( get_option( 'date_format' ), $now ) ),
		'{date_dmy}'             => esc_html( wp_date( 'j F Y', $now ) ),
		'{publication_date}'     => esc_html( wp_date( get_option( 'date_format' ), $ts ) ),
		'{publication_date_dmy}' => esc_html( wp_date( 'j F Y', $ts ) ),
		'{publication_year}'     => esc_html( wp_date( 'Y', $ts ) ),
		'{permalink}'            => '<a href="' . esc_url( $url ) . '">' . esc_html( $url ) . '</a>',
		'{permalink_url}'        => esc_url( $url ),
		'{language}'             => esc_html( substr( get_locale(), 0, 2 ) ),
	);
}

/**
 * One citation, as safe HTML.
 *
 * @param string  $id   Style id.
 * @param WP_Post $post The page cited.
 * @return string Empty when the style is unknown.
 */
function murtadd_citation_text( $id, $post ) {
	$formats = murtadd_citation_formats();
	if ( ! isset( $formats[ $id ] ) ) {
		return '';
	}
	$html = strtr( (string) $formats[ $id ]['template'], murtadd_citation_values( $post ) );
	return wp_kses( $html, array( 'em' => array(), 'a' => array( 'href' => array() ) ) );
}

/**
 * The box.
 *
 * @param array $args style (opening style id), formats (ids to offer), copy, exports (ids), post (WP_Post).
 * @return string
 */
function murtadd_citation_box( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'style'   => (string) murtadd_reading( 'citation_style' ),
			'formats' => (array) murtadd_reading( 'citation_formats' ),
			'copy'    => (bool) murtadd_reading( 'citation_copy' ),
			'exports' => (array) murtadd_reading( 'citation_exports' ),
			'post'    => get_post(),
		)
	);
	$post    = $args['post'];
	$formats = murtadd_citation_formats();
	if ( ! $post instanceof WP_Post || ! $formats ) {
		return '';
	}
	$offered = array_values( array_intersect( array_keys( $formats ), array_map( 'sanitize_key', (array) $args['formats'] ) ) );
	if ( ! $offered ) {
		return '';
	}
	$open    = in_array( $args['style'], $offered, true ) ? $args['style'] : $offered[0];
	$exports = array_values( array_intersect( array_keys( murtadd_citation_exports() ), array_map( 'sanitize_key', (array) $args['exports'] ) ) );
	static $n = 0;
	$uid     = 'murtadd-cite-' . ( ++$n );

	$data = array(
		'title'    => wp_specialchars_decode( get_the_title( $post ), ENT_QUOTES ),
		'author'   => (string) apply_filters( 'murtadd_citation_author', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $post ),
		'site'     => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
		'url'      => (string) get_permalink( $post ),
		'year'     => (string) get_post_time( 'Y', true, $post ),
		'iso'      => (string) get_post_time( 'Y-m-d', true, $post ),
		'language' => substr( get_locale(), 0, 2 ),
	);

	$html  = '<section class="murtadd-citation" aria-labelledby="' . esc_attr( $uid ) . '-title" data-murtadd-citation="' . esc_attr( (string) wp_json_encode( $data ) ) . '">';
	$html .= '<h2 class="murtadd-citation__title" id="' . esc_attr( $uid ) . '-title">' . esc_html__( 'Cite this page', 'murtadd' ) . '</h2>';
	if ( count( $offered ) > 1 ) {
		$html .= '<p class="murtadd-citation__pick"><label for="' . esc_attr( $uid ) . '-style">' . esc_html__( 'Style', 'murtadd' ) . '</label> <select id="' . esc_attr( $uid ) . '-style" data-murtadd-cite-style hidden>';
		foreach ( $offered as $id ) {
			$html .= '<option value="' . esc_attr( $id ) . '"' . selected( $id, $open, false ) . '>' . esc_html( $formats[ $id ]['name'] ) . '</option>';
		}
		$html .= '</select></p>';
	}
	foreach ( $offered as $id ) {
		$html .= '<p class="murtadd-citation__text" data-format="' . esc_attr( $id ) . '"' . ( $id === $open ? '' : ' hidden' ) . '>' . murtadd_citation_text( $id, $post ) . '</p>';
	}
	if ( $args['copy'] || $exports ) {
		$html .= '<div class="murtadd-citation__actions">';
		if ( $args['copy'] ) {
			$html .= '<button type="button" class="murtadd-citation__button" data-murtadd-cite-copy data-done="' . esc_attr__( 'Copied', 'murtadd' ) . '" hidden>' . esc_html__( 'Copy', 'murtadd' ) . '</button>';
		}
		foreach ( $exports as $id ) {
			$html .= '<button type="button" class="murtadd-citation__button" data-murtadd-cite-export="' . esc_attr( $id ) . '" hidden>' . esc_html( murtadd_citation_exports()[ $id ]['label'] ) . '</button>';
		}
		$html .= '<span class="murtadd-citation__status" data-murtadd-cite-status role="status"></span></div>';
	}
	return $html . '</section>';
}

/**
 * Print the box where a template places it, when the switch allows.
 */
function murtadd_the_citation() {
	if ( murtadd_reading( 'citation_on' ) && murtadd_reading( 'citation_auto' ) && ! defined( 'CITEPRESS_VERSION' ) && is_singular( murtadd_citation_types() ) ) {
		echo murtadd_citation_box(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	}
}

/**
 * The [cite] shortcode: style, formats, exports, show_copy and show_export.
 *
 * @param array|string $atts Attributes.
 * @return string
 */
function murtadd_citation_shortcode( $atts = array() ) {
	if ( ! murtadd_reading( 'citation_on' ) ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'style'          => '',
			'formats'        => '',
			'exclude_formats' => '',
			'show_copy'      => '',
			'show_export'    => '',
			'page'           => '',
		),
		$atts,
		'cite'
	);
	$args = array();
	if ( '' !== $atts['style'] ) {
		$args['style'] = sanitize_key( $atts['style'] );
	}
	$list = '' !== $atts['formats'] ? array_map( 'sanitize_key', explode( ',', (string) $atts['formats'] ) ) : (array) murtadd_reading( 'citation_formats' );
	if ( '' !== $atts['exclude_formats'] ) {
		$list = array_diff( $list, array_map( 'sanitize_key', explode( ',', (string) $atts['exclude_formats'] ) ) );
	}
	$args['formats'] = $list;
	if ( '' !== $atts['show_copy'] ) {
		$args['copy'] = filter_var( $atts['show_copy'], FILTER_VALIDATE_BOOLEAN );
	}
	if ( '' !== $atts['show_export'] && ! filter_var( $atts['show_export'], FILTER_VALIDATE_BOOLEAN ) ) {
		$args['exports'] = array();
	}
	if ( '' !== $atts['page'] ) {
		$page = get_post( absint( $atts['page'] ) );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			$args['post'] = $page;
		}
	}
	return murtadd_citation_box( $args );
}

/**
 * Register the shortcode, unless the plugin does.
 */
function murtadd_citation_register() {
	if ( defined( 'CITEPRESS_VERSION' ) ) {
		return;
	}
	add_shortcode( 'cite', 'murtadd_citation_shortcode' );
}
add_action( 'init', 'murtadd_citation_register' );
