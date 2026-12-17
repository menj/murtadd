<?php
/**
 * The abstract box: [abstract title="Abstract"]…[/abstract].
 *
 * A boxed summary at the head of a piece, in eight styles. Ported into the
 * theme from the Abstract Box plugin, on by default; Theme Options, Reading
 * sets the style, the colours and the structured data. The stylesheet,
 * assets/css/abstract-box.css, loads only on a page that uses the shortcode.
 *
 * Steps aside while the Abstract Box plugin is active, so the shortcode is not
 * registered twice.
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * The shortcode.
 *
 * @param array|string $atts    Attributes: title, subtitle, title_tag, style and five colours.
 * @param string       $content The summary.
 * @return string
 */
function murtadd_abstract_shortcode( $atts = array(), $content = '' ) {
	if ( ! murtadd_reading( 'abstract_on' ) ) {
		return '';
	}
	$atts = shortcode_atts(
		array(
			'title'        => __( 'Abstract', 'murtadd' ),
			'subtitle'     => '',
			'title_tag'    => 'div',
			'style'        => '',
			'bg_color'     => '',
			'bg_color_end' => '',
			'text_color'   => '',
			'title_color'  => '',
			'accent_color' => '',
		),
		$atts,
		'abstract'
	);

	$tag = strtolower( (string) $atts['title_tag'] );
	$tag = in_array( $tag, array( 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' ), true ) ? $tag : 'div';

	$styles = murtadd_abstract_styles();
	$style  = sanitize_key( (string) $atts['style'] );
	$style  = isset( $styles[ $style ] ) ? $style : (string) murtadd_reading( 'abstract_style' );

	$classes = array( 'abstract-box', 'abstract-box--' . $style );
	if ( murtadd_reading( 'abstract_hover' ) ) {
		$classes[] = 'abstract-box--hover';
	}

	$map    = array(
		'bg_color'     => '--ab-bg-color',
		'bg_color_end' => '--ab-bg-color-end',
		'text_color'   => '--ab-text-color',
		'title_color'  => '--ab-title-color',
		'accent_color' => '--ab-accent-color',
	);
	$inline = '';
	foreach ( $map as $attribute => $property ) {
		$colour = '' !== (string) $atts[ $attribute ] ? sanitize_hex_color( (string) $atts[ $attribute ] ) : '';
		if ( $colour ) {
			$inline .= $property . ':' . $colour . ';';
		}
	}

	$html  = '<div class="' . esc_attr( implode( ' ', $classes ) ) . '"' . ( '' !== $inline ? ' style="' . esc_attr( $inline ) . '"' : '' ) . '>';
	$html .= '<' . $tag . ' class="abstract-box__title">' . esc_html( (string) $atts['title'] ) . '</' . $tag . '>';
	if ( '' !== (string) $atts['subtitle'] ) {
		$html .= '<div class="abstract-box__subtitle">' . esc_html( (string) $atts['subtitle'] ) . '</div>';
	}
	$html .= '<div class="abstract-box__content">' . wp_kses_post( do_shortcode( (string) $content ) ) . '</div></div>';
	return $html;
}

/**
 * Register the shortcode, unless the plugin does.
 */
function murtadd_abstract_register() {
	if ( defined( 'ABSTRACT_BOX_VERSION' ) ) {
		return;
	}
	add_shortcode( 'abstract', 'murtadd_abstract_shortcode' );
}
add_action( 'init', 'murtadd_abstract_register' );

/**
 * The plain text of the first abstract in the post being viewed.
 *
 * @return string
 */
function murtadd_abstract_text() {
	$post = get_post();
	if ( ! $post instanceof WP_Post || ! has_shortcode( (string) $post->post_content, 'abstract' ) ) {
		return '';
	}
	if ( ! preg_match( '/' . get_shortcode_regex( array( 'abstract' ) ) . '/s', (string) $post->post_content, $m ) ) {
		return '';
	}
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( do_shortcode( (string) $m[5] ) ) ) );
}

/**
 * The structured data entry for the abstract, or an empty array.
 *
 * @return array<string,mixed>
 */
function murtadd_abstract_schema_node() {
	if ( ! is_singular() || ! murtadd_reading( 'abstract_on' ) || ! murtadd_reading( 'abstract_schema' ) ) {
		return array();
	}
	$text = murtadd_abstract_text();
	if ( '' === $text ) {
		return array();
	}
	$url = (string) get_permalink();
	return apply_filters(
		'murtadd_abstract_schema',
		array(
			'@type'    => 'WebPageElement',
			'@id'      => $url . '#abstract',
			'name'     => (string) get_the_title(),
			'abstract' => $text,
			'isPartOf' => array( '@id' => $url ),
		)
	);
}

/**
 * Print the entry as its own JSON-LD block, unless Rank Math prints the graph.
 */
function murtadd_abstract_print_schema() {
	if ( murtadd_rank_math_schema_active() ) {
		return;
	}
	$node = murtadd_abstract_schema_node();
	if ( ! $node ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array_merge( array( '@context' => 'https://schema.org' ), $node ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON, tags escaped.
}
add_action( 'wp_head', 'murtadd_abstract_print_schema', 20 );

/**
 * With Rank Math printing the graph, the abstract joins it as one more node.
 *
 * @param array $data Rank Math's graph.
 * @return array
 */
function murtadd_abstract_rank_math( $data ) {
	$node = murtadd_abstract_schema_node();
	if ( ! $node || ! is_array( $data ) ) {
		return $data;
	}
	$data['murtaddAbstract'] = $node;
	return $data;
}
add_filter( 'rank_math/json_ld', 'murtadd_abstract_rank_math', 30 );
