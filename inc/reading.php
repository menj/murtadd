<?php
/**
 * Reading: the abstract box, the citation box and the end mark.
 *
 * Three small features that began as separate plugins and now belong to the
 * theme, all on by default. This file holds what they share: the option, its
 * defaults and sanitiser, the stylesheets and the Reading tab of Theme Options.
 * The features live in inc/abstract-box.php, inc/citation.php and inc/endmark.php.
 *
 * One option, murtadd_reading. Colours left empty follow the theme's own tokens,
 * so the Colours tab still sets the look of all three.
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * The defaults.
 *
 * @return array<string,mixed>
 */
function murtadd_reading_defaults() {
	return array(
		'abstract_on'        => 1,
		'abstract_style'     => 'modern',
		'abstract_schema'    => 1,
		'abstract_hover'     => 1,
		'abstract_radius'    => 8,
		'abstract_font'      => 'theme',
		'abstract_accent'    => '',
		'abstract_bg'        => '',
		'abstract_bg_end'    => '',
		'abstract_text'      => '',
		'abstract_title'     => '',
		'citation_on'        => 1,
		'citation_auto'      => 1,
		'citation_style'     => 'apa',
		'citation_formats'   => array_keys( murtadd_citation_formats() ),
		'citation_exports'   => array_keys( murtadd_citation_exports() ),
		'citation_copy'      => 1,
		'pullquote_on'       => 1,
		'pullquote_colour'   => '',
		'endmark_on'         => 1,
		'endmark_symbol'     => '∎',
		'endmark_min_words'  => 0,
		'endmark_hide_small' => 0,
		'endmark_colour'     => '',
	);
}

/**
 * One setting, with its default.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function murtadd_reading( $key ) {
	$defaults = murtadd_reading_defaults();
	$saved    = get_option( 'murtadd_reading', array() );
	$saved    = is_array( $saved ) ? $saved : array();
	if ( array_key_exists( $key, $saved ) ) {
		return $saved[ $key ];
	}
	return $defaults[ $key ] ?? null;
}

/**
 * The abstract box styles: value => label.
 *
 * @return array<string,string>
 */
function murtadd_abstract_styles() {
	return array(
		'modern'    => __( 'Modern', 'murtadd' ),
		'academic'  => __( 'Academic', 'murtadd' ),
		'minimal'   => __( 'Minimal', 'murtadd' ),
		'card'      => __( 'Card', 'murtadd' ),
		'ruled'     => __( 'Ruled', 'murtadd' ),
		'editorial' => __( 'Editorial', 'murtadd' ),
		'summary'   => __( 'Summary', 'murtadd' ),
		'bulletin'  => __( 'Bulletin', 'murtadd' ),
	);
}

/**
 * The font stacks the abstract box can use. 'theme' follows the theme.
 *
 * @return array<string,array{label:string,stack:string}>
 */
function murtadd_abstract_fonts() {
	return array(
		'theme'      => array( 'label' => __( 'Theme sans-serif', 'murtadd' ), 'stack' => '' ),
		'serif'      => array( 'label' => __( 'Theme serif', 'murtadd' ), 'stack' => 'var(--murtadd-font-serif)' ),
		'humanist'   => array( 'label' => __( 'Humanist', 'murtadd' ), 'stack' => "Seravek, 'Gill Sans Nova', Ubuntu, Calibri, sans-serif" ),
		'monospace'  => array( 'label' => __( 'Monospace', 'murtadd' ), 'stack' => "ui-monospace, 'Cascadia Code', Menlo, Consolas, monospace" ),
		'slab'       => array( 'label' => __( 'Slab serif', 'murtadd' ), 'stack' => "Rockwell, 'Rockwell Nova', 'Roboto Slab', Georgia, serif" ),
		'system'     => array( 'label' => __( 'System', 'murtadd' ), 'stack' => 'system-ui, -apple-system, Segoe UI, sans-serif' ),
	);
}

/**
 * The end mark symbols.
 *
 * @return string[]
 */
function murtadd_endmark_symbols() {
	return array( '∎', '◆', '❧', '■', '●', '※', '❖', '◾', '▪', '#' );
}

/**
 * Sanitise the Reading tab.
 *
 * @param mixed $input Posted values.
 * @return array<string,mixed>
 */
function murtadd_sanitize_reading( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = murtadd_reading_defaults();
	$flag     = static function ( $key ) use ( $input ) {
		return empty( $input[ $key ] ) ? 0 : 1;
	};
	$colour   = static function ( $key ) use ( $input ) {
		$value = isset( $input[ $key ] ) ? sanitize_hex_color( trim( (string) $input[ $key ] ) ) : '';
		return $value ? $value : '';
	};
	$styles   = murtadd_abstract_styles();
	$style    = sanitize_key( $input['abstract_style'] ?? '' );
	$fonts    = murtadd_abstract_fonts();
	$font     = sanitize_key( $input['abstract_font'] ?? '' );
	$formats  = murtadd_citation_formats();
	$cstyle   = sanitize_key( $input['citation_style'] ?? '' );
	$picked   = isset( $input['citation_formats'] ) && is_array( $input['citation_formats'] ) ? array_map( 'sanitize_key', $input['citation_formats'] ) : array();
	$picked   = array_values( array_intersect( array_keys( $formats ), $picked ) );
	$exports  = isset( $input['citation_exports'] ) && is_array( $input['citation_exports'] ) ? array_map( 'sanitize_key', $input['citation_exports'] ) : array();
	$exports  = array_values( array_intersect( array_keys( murtadd_citation_exports() ), $exports ) );
	$symbol   = isset( $input['endmark_symbol'] ) ? sanitize_text_field( (string) $input['endmark_symbol'] ) : '';
	if ( '' === $symbol || mb_strlen( $symbol ) > 4 ) {
		$symbol = $defaults['endmark_symbol'];
	}
	// A list with every box ticked off would leave a citation box with nothing in it.
	if ( ! $picked ) {
		$picked = array_keys( $formats );
	}
	return array(
		'abstract_on'        => $flag( 'abstract_on' ),
		'abstract_style'     => isset( $styles[ $style ] ) ? $style : 'modern',
		'abstract_schema'    => $flag( 'abstract_schema' ),
		'abstract_hover'     => $flag( 'abstract_hover' ),
		'abstract_radius'    => max( 0, min( 32, absint( $input['abstract_radius'] ?? 8 ) ) ),
		'abstract_font'      => isset( $fonts[ $font ] ) ? $font : 'theme',
		'abstract_accent'    => $colour( 'abstract_accent' ),
		'abstract_bg'        => $colour( 'abstract_bg' ),
		'abstract_bg_end'    => $colour( 'abstract_bg_end' ),
		'abstract_text'      => $colour( 'abstract_text' ),
		'abstract_title'     => $colour( 'abstract_title' ),
		'citation_on'        => $flag( 'citation_on' ),
		'citation_auto'      => $flag( 'citation_auto' ),
		'citation_style'     => isset( $formats[ $cstyle ] ) ? $cstyle : 'apa',
		'citation_formats'   => $picked,
		'citation_exports'   => $exports,
		'citation_copy'      => $flag( 'citation_copy' ),
		'pullquote_on'       => $flag( 'pullquote_on' ),
		'pullquote_colour'   => $colour( 'pullquote_colour' ),
		'endmark_on'         => $flag( 'endmark_on' ),
		'endmark_symbol'     => $symbol,
		'endmark_min_words'  => max( 0, min( 5000, absint( $input['endmark_min_words'] ?? 0 ) ) ),
		'endmark_hide_small' => $flag( 'endmark_hide_small' ),
		'endmark_colour'     => $colour( 'endmark_colour' ),
	);
}

/**
 * Register the option with the Reading tab's settings group.
 */
function murtadd_reading_register_setting() {
	register_setting( 'murtadd_reading', 'murtadd_reading', array( 'sanitize_callback' => 'murtadd_sanitize_reading' ) );
}
add_action( 'admin_init', 'murtadd_reading_register_setting' );

/**
 * The inline custom properties for the abstract box, from the saved colours.
 *
 * @return string CSS, or an empty string when every value follows the theme.
 */
function murtadd_abstract_inline_css() {
	$vars = array(
		'--ab-accent-color'  => (string) murtadd_reading( 'abstract_accent' ),
		'--ab-bg-color'      => (string) murtadd_reading( 'abstract_bg' ),
		'--ab-bg-color-end'  => (string) murtadd_reading( 'abstract_bg_end' ),
		'--ab-text-color'    => (string) murtadd_reading( 'abstract_text' ),
		'--ab-title-color'   => (string) murtadd_reading( 'abstract_title' ),
		'--ab-border-radius' => (int) murtadd_reading( 'abstract_radius' ) . 'px',
	);
	$fonts = murtadd_abstract_fonts();
	$font  = (string) murtadd_reading( 'abstract_font' );
	if ( isset( $fonts[ $font ] ) && '' !== $fonts[ $font ]['stack'] ) {
		$vars['--ab-font-family'] = $fonts[ $font ]['stack'];
	}
	$css = '';
	foreach ( $vars as $name => $value ) {
		if ( '' !== $value && '8px' !== $value ) {
			$css .= $name . ':' . $value . ';';
		}
	}
	return '' === $css ? '' : ':root{' . $css . '}';
}

/**
 * Whether the post being viewed uses a shortcode.
 *
 * @param string $tag Shortcode tag.
 * @return bool
 */
function murtadd_reading_has_shortcode( $tag ) {
	$post = get_post();
	return $post instanceof WP_Post && has_shortcode( (string) $post->post_content, $tag );
}

/**
 * Stylesheets and the script, only where the page uses them.
 */
function murtadd_reading_enqueue() {
	if ( ! is_singular() ) {
		return;
	}
	$base = get_stylesheet_directory_uri() . '/assets/';
	if ( murtadd_reading( 'abstract_on' ) && murtadd_reading_has_shortcode( 'abstract' ) ) {
		wp_enqueue_style( 'murtadd-abstract-box', $base . 'css/abstract-box' . MURTADD_ASSET_SUFFIX . '.css', array( 'murtadd-main' ), MURTADD_VERSION );
		$inline = murtadd_abstract_inline_css();
		if ( '' !== $inline ) {
			wp_add_inline_style( 'murtadd-abstract-box', $inline );
		}
	}
	if ( murtadd_citation_on_this_page() ) {
		wp_enqueue_style( 'murtadd-citation', $base . 'css/citation' . MURTADD_ASSET_SUFFIX . '.css', array( 'murtadd-main' ), MURTADD_VERSION );
		wp_enqueue_script( 'murtadd-citation', $base . 'js/citation' . MURTADD_ASSET_SUFFIX . '.js', array(), MURTADD_VERSION, true );
	}
	if ( murtadd_endmark_applies() ) {
		wp_enqueue_style( 'murtadd-endmark', $base . 'css/endmark' . MURTADD_ASSET_SUFFIX . '.css', array( 'murtadd-main' ), MURTADD_VERSION );
		$colour = (string) murtadd_reading( 'endmark_colour' );
		$css    = '';
		if ( '' !== $colour ) {
			$css .= ':root{--murtadd-endmark-colour:' . $colour . ';}';
		}
		if ( murtadd_reading( 'endmark_hide_small' ) ) {
			$css .= '@media (max-width:600px){.murtadd-endmark{display:none}}';
		}
		if ( '' !== $css ) {
			wp_add_inline_style( 'murtadd-endmark', $css );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'murtadd_reading_enqueue', 20 );

/**
 * The Reading tab.
 */
function murtadd_render_reading_tab() {
	$name = 'murtadd_reading';

	murtadd_admin_card_open( __( 'Abstract box', 'murtadd' ), __( 'A boxed summary at the head of a piece. Write [abstract title="Abstract"]…[/abstract] in the text. Colours left empty follow the theme.', 'murtadd' ), 'media-text' );
	murtadd_admin_toggle_row( __( 'Abstract box', 'murtadd' ), 'murtadd_abstract_on', $name . '[abstract_on]', murtadd_reading( 'abstract_on' ), __( 'Turn the [abstract] shortcode on', 'murtadd' ) );
	murtadd_admin_row_open( __( 'Style', 'murtadd' ), 'murtadd_abstract_style' );
	echo '<select id="murtadd_abstract_style" name="' . esc_attr( $name ) . '[abstract_style]">';
	foreach ( murtadd_abstract_styles() as $value => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( murtadd_reading( 'abstract_style' ), $value, false ), esc_html( $label ) );
	}
	echo '</select>';
	murtadd_admin_row_close();
	murtadd_admin_row_open( __( 'Font', 'murtadd' ), 'murtadd_abstract_font' );
	echo '<select id="murtadd_abstract_font" name="' . esc_attr( $name ) . '[abstract_font]">';
	foreach ( murtadd_abstract_fonts() as $value => $font ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( murtadd_reading( 'abstract_font' ), $value, false ), esc_html( $font['label'] ) );
	}
	echo '</select>';
	murtadd_admin_row_close();
	murtadd_admin_row_open( __( 'Corner radius', 'murtadd' ), 'murtadd_abstract_radius' );
	murtadd_admin_range( 'murtadd_abstract_radius', $name . '[abstract_radius]', (int) murtadd_reading( 'abstract_radius' ), 0, 32, __( 'pixels', 'murtadd' ) );
	murtadd_admin_row_close();
	echo '<div class="murtadd-color-grid">';
	$colours = array(
		'abstract_accent' => __( 'Accent', 'murtadd' ),
		'abstract_bg'     => __( 'Background', 'murtadd' ),
		'abstract_bg_end' => __( 'Background, far end', 'murtadd' ),
		'abstract_text'   => __( 'Text', 'murtadd' ),
		'abstract_title'  => __( 'Title', 'murtadd' ),
	);
	foreach ( $colours as $key => $label ) {
		printf(
			'<div class="murtadd-color"><label class="murtadd-color__label" for="murtadd_%1$s">%2$s</label><input type="text" id="murtadd_%1$s" name="%3$s[%1$s]" value="%4$s" class="murtadd-color-field" data-default-color=""></div>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $name ),
			esc_attr( (string) murtadd_reading( $key ) )
		);
	}
	echo '</div>';
	murtadd_admin_toggle_row( __( 'Lift on hover', 'murtadd' ), 'murtadd_abstract_hover', $name . '[abstract_hover]', murtadd_reading( 'abstract_hover' ), __( 'Raise the box a little when a pointer rests on it', 'murtadd' ) );
	murtadd_admin_toggle_row( __( 'Structured data', 'murtadd' ), 'murtadd_abstract_schema', $name . '[abstract_schema]', murtadd_reading( 'abstract_schema' ), __( 'Describe the abstract to search engines', 'murtadd' ), __( 'Adds an abstract entry to the page for a post that uses the shortcode. With Rank Math on, it joins Rank Math\'s graph; the author is the site name.', 'murtadd' ) );
	murtadd_admin_card_close();

	murtadd_admin_card_open( __( 'Citation box', 'murtadd' ), __( 'How to cite this page, in 20 styles, with a copy button and six export formats. The author is always the site name.', 'murtadd' ), 'format-quote' );
	murtadd_admin_toggle_row( __( 'Citation box', 'murtadd' ), 'murtadd_citation_on', $name . '[citation_on]', murtadd_reading( 'citation_on' ), __( 'Turn the citation box and the [cite] shortcode on', 'murtadd' ) );
	murtadd_admin_toggle_row( __( 'Show on entries', 'murtadd' ), 'murtadd_citation_auto', $name . '[citation_auto]', murtadd_reading( 'citation_auto' ), __( 'Print the box at the foot of doubts, rebuttals, Journal posts and guides', 'murtadd' ) );
	murtadd_admin_row_open( __( 'Opens in', 'murtadd' ), 'murtadd_citation_style' );
	echo '<select id="murtadd_citation_style" name="' . esc_attr( $name ) . '[citation_style]">';
	foreach ( murtadd_citation_formats() as $value => $format ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( murtadd_reading( 'citation_style' ), $value, false ), esc_html( $format['name'] ) );
	}
	echo '</select>';
	murtadd_admin_row_close();
	murtadd_admin_row_open( __( 'Styles offered', 'murtadd' ), 'murtadd_citation_formats_0' );
	echo '<div class="murtadd-checklist">';
	$on = (array) murtadd_reading( 'citation_formats' );
	$i  = 0;
	foreach ( murtadd_citation_formats() as $value => $format ) {
		printf(
			'<label><input type="checkbox" id="murtadd_citation_formats_%1$d" name="%2$s[citation_formats][]" value="%3$s"%4$s> %5$s</label> ',
			(int) $i++,
			esc_attr( $name ),
			esc_attr( $value ),
			checked( in_array( $value, $on, true ), true, false ),
			esc_html( $format['name'] )
		);
	}
	echo '</div>';
	murtadd_admin_row_close();
	murtadd_admin_row_open( __( 'Exports offered', 'murtadd' ), 'murtadd_citation_exports_0' );
	echo '<div class="murtadd-checklist">';
	$on = (array) murtadd_reading( 'citation_exports' );
	$i  = 0;
	foreach ( murtadd_citation_exports() as $value => $export ) {
		printf(
			'<label><input type="checkbox" id="murtadd_citation_exports_%1$d" name="%2$s[citation_exports][]" value="%3$s"%4$s> %5$s</label> ',
			(int) $i++,
			esc_attr( $name ),
			esc_attr( $value ),
			checked( in_array( $value, $on, true ), true, false ),
			esc_html( $export['label'] )
		);
	}
	echo '</div>';
	murtadd_admin_row_close();
	murtadd_admin_toggle_row( __( 'Copy button', 'murtadd' ), 'murtadd_citation_copy', $name . '[citation_copy]', murtadd_reading( 'citation_copy' ), __( 'Let readers copy the citation in one click', 'murtadd' ) );
	murtadd_admin_card_close();

	murtadd_admin_card_open( __( 'Pullquotes', 'murtadd' ), __( 'One sentence from the piece, set in a framed card, on every Journal post, guide and rebuttal. A piece with a WordPress Pullquote block of its own keeps that one instead.', 'murtadd' ), 'format-quote' );
	murtadd_admin_toggle_row( __( 'Pullquotes', 'murtadd' ), 'murtadd_pullquote_on', $name . '[pullquote_on]', murtadd_reading( 'pullquote_on' ), __( 'Show a pullquote in every article', 'murtadd' ) );
	echo '<div class="murtadd-color-grid"><div class="murtadd-color"><label class="murtadd-color__label" for="murtadd_pullquote_colour">' . esc_html__( 'Frame colour', 'murtadd' ) . '</label>';
	printf( '<input type="text" id="murtadd_pullquote_colour" name="%s[pullquote_colour]" value="%s" class="murtadd-color-field" data-default-color=""></div></div>', esc_attr( $name ), esc_attr( (string) murtadd_reading( 'pullquote_colour' ) ) );
	murtadd_admin_card_close();

	murtadd_admin_card_open( __( 'End mark', 'murtadd' ), __( 'A small symbol that closes the last paragraph of a rebuttal, Journal post, guide or letter.', 'murtadd' ), 'editor-paragraph' );
	murtadd_admin_toggle_row( __( 'End mark', 'murtadd' ), 'murtadd_endmark_on', $name . '[endmark_on]', murtadd_reading( 'endmark_on' ), __( 'Close each piece with a symbol', 'murtadd' ) );
	murtadd_admin_row_open( __( 'Symbol', 'murtadd' ), 'murtadd_endmark_symbol' );
	echo '<select id="murtadd_endmark_symbol" name="' . esc_attr( $name ) . '[endmark_symbol]">';
	foreach ( murtadd_endmark_symbols() as $symbol ) {
		printf( '<option value="%1$s"%2$s>%1$s</option>', esc_attr( $symbol ), selected( murtadd_reading( 'endmark_symbol' ), $symbol, false ) );
	}
	echo '</select>';
	murtadd_admin_row_close();
	murtadd_admin_row_open( __( 'Shortest piece', 'murtadd' ), 'murtadd_endmark_min_words' );
	printf( '<input type="number" id="murtadd_endmark_min_words" name="%s[endmark_min_words]" value="%d" min="0" max="5000" step="50" class="small-text"> %s', esc_attr( $name ), (int) murtadd_reading( 'endmark_min_words' ), esc_html__( 'words (0 marks every piece)', 'murtadd' ) );
	murtadd_admin_row_close();
	echo '<div class="murtadd-color-grid"><div class="murtadd-color"><label class="murtadd-color__label" for="murtadd_endmark_colour">' . esc_html__( 'Colour', 'murtadd' ) . '</label>';
	printf( '<input type="text" id="murtadd_endmark_colour" name="%s[endmark_colour]" value="%s" class="murtadd-color-field" data-default-color=""></div></div>', esc_attr( $name ), esc_attr( (string) murtadd_reading( 'endmark_colour' ) ) );
	murtadd_admin_toggle_row( __( 'Hide on phones', 'murtadd' ), 'murtadd_endmark_hide_small', $name . '[endmark_hide_small]', murtadd_reading( 'endmark_hide_small' ), __( 'Leave the symbol off screens under 600 pixels wide', 'murtadd' ) );
	murtadd_admin_card_close();
}
