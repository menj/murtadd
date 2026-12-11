<?php
/**
 * Photographs: the registry in inc/data/media.json, the markup that shows
 * one, and the credit list.
 *
 * Every raster file the theme ships is AVIF or WebP, under
 * assets/images/photos/. A photograph has an AVIF file with a WebP twin of
 * the same size, offered through <picture>, so a browser without AVIF still
 * gets the picture. Nothing is fetched from another site at run time.
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * Every registered photograph, keyed by id.
 *
 * Each entry: file (base name, no size or extension), widths (list of pixel
 * widths shipped), width and height (of the largest), alt, author, source
 * (wikimedia-commons, flickr, pexels, pixabay), page (source page), licence
 * and licence_url. The crop is baked into the files, so no inline style.
 *
 * @return array<string,array<string,mixed>>
 */
function murtadd_media_registry() {
	static $registry = null;
	if ( null !== $registry ) {
		return $registry;
	}
	$registry = array();
	$file     = get_stylesheet_directory() . '/inc/data/media.json';
	if ( is_readable( $file ) ) {
		$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
		if ( is_array( $data ) && isset( $data['photos'] ) && is_array( $data['photos'] ) ) {
			$registry = $data['photos'];
		}
	}
	return $registry;
}

/** Whether photographs show. Theme Options, Content, "Photographs". */
function murtadd_photos_enabled() {
	return (bool) murtadd_option( 'murtadd_content_display', 'show_photos', 1 );
}

/** Human-readable name of a source. */
function murtadd_media_source_label( $source ) {
	$labels = array(
		'wikimedia-commons' => 'Wikimedia Commons',
		'flickr'            => 'Flickr',
		'pexels'            => 'Pexels',
		'pixabay'           => 'Pixabay',
	);
	return $labels[ $source ] ?? ucfirst( (string) $source );
}

/**
 * The photograph for a key, as a <picture> with an AVIF source and a WebP
 * fallback. Empty when photographs are off, the key is unknown or a file
 * is missing.
 *
 * @param string $key  Registry id.
 * @param array  $args class (extra class on the img), sizes (the sizes
 *                     attribute), decorative (true for empty alt), loading
 *                     (lazy by default, eager for the one above the fold).
 * @return string HTML.
 */
function murtadd_photo( $key, $args = array() ) {
	$reg = murtadd_media_registry();
	if ( ! murtadd_photos_enabled() || ! isset( $reg[ $key ] ) ) {
		return '';
	}
	$m      = $reg[ $key ];
	$args   = wp_parse_args(
		$args,
		array(
			'class'      => '',
			'sizes'      => '(max-width: 760px) 100vw, 1000px',
			'decorative' => false,
			'loading'    => 'lazy',
		)
	);
	$widths = array_values( array_filter( array_map( 'absint', (array) ( $m['widths'] ?? array() ) ) ) );
	$base   = sanitize_file_name( (string) ( $m['file'] ?? '' ) );
	if ( ! $widths || '' === $base ) {
		return '';
	}
	sort( $widths );
	$dir  = get_stylesheet_directory() . '/assets/images/photos/';
	$url  = get_stylesheet_directory_uri() . '/assets/images/photos/';
	$sets = array();
	foreach ( array( 'avif', 'webp' ) as $ext ) {
		$parts = array();
		foreach ( $widths as $w ) {
			if ( is_readable( $dir . $base . '-' . $w . '.' . $ext ) ) {
				$parts[] = esc_url( $url . $base . '-' . $w . '.' . $ext ) . ' ' . $w . 'w';
			}
		}
		$sets[ $ext ] = $parts;
	}
	if ( ! $sets['webp'] ) {
		return '';
	}
	$w      = (int) ( $m['width'] ?? max( $widths ) );
	$h      = (int) ( $m['height'] ?? 0 );
	$alt    = $args['decorative'] ? '' : (string) ( $m['alt'] ?? '' );
	$class  = trim( 'murtadd-photo__img ' . sanitize_html_class( (string) $args['class'] ) );
	$source = '';
	if ( $sets['avif'] ) {
		$source = '<source type="image/avif" srcset="' . implode( ', ', $sets['avif'] ) . '" sizes="' . esc_attr( $args['sizes'] ) . '">';
	}
	$img = '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $url . $base . '-' . max( $widths ) . '.webp' ) . '"'
		. ' srcset="' . implode( ', ', $sets['webp'] ) . '" sizes="' . esc_attr( $args['sizes'] ) . '"'
		. ( $w && $h ? ' width="' . $w . '" height="' . $h . '"' : '' )
		. ' alt="' . esc_attr( $alt ) . '" loading="' . ( 'eager' === $args['loading'] ? 'eager' : 'lazy' ) . '" decoding="async">';
	return '<picture class="murtadd-photo">' . $source . $img . '</picture>';
}

/**
 * One credit line, as safe HTML: author, licence, source.
 *
 * @param array $m Registry entry.
 */
function murtadd_photo_credit_line( $m ) {
	$parts = array();
	if ( ! empty( $m['author'] ) ) {
		$parts[] = esc_html( $m['author'] );
	}
	if ( ! empty( $m['license'] ) ) {
		$parts[] = ! empty( $m['license_url'] )
			? '<a href="' . esc_url( $m['license_url'] ) . '" rel="license noopener">' . esc_html( $m['license'] ) . '</a>'
			: esc_html( $m['license'] );
	}
	$label   = murtadd_media_source_label( (string) ( $m['source'] ?? '' ) );
	$parts[] = ! empty( $m['page'] )
		? 'via <a href="' . esc_url( $m['page'] ) . '" rel="noopener">' . esc_html( $label ) . '</a>'
		: 'via ' . esc_html( $label );
	return implode( ', ', $parts );
}

/**
 * A closed list of credits for the photographs a page shows.
 *
 * @param string[] $keys Registry ids shown on the page.
 * @return string HTML, empty when there is nothing to credit.
 */
function murtadd_photo_credits( $keys ) {
	$reg = murtadd_media_registry();
	if ( ! murtadd_photos_enabled() ) {
		return '';
	}
	$items = '';
	foreach ( array_unique( (array) $keys ) as $key ) {
		if ( ! isset( $reg[ $key ] ) ) {
			continue;
		}
		$label  = (string) ( $reg[ $key ]['title'] ?? $key );
		$items .= '<li><span class="murtadd-credits__what">' . esc_html( $label ) . '</span> ' . murtadd_photo_credit_line( $reg[ $key ] ) . '</li>';
	}
	if ( '' === $items ) {
		return '';
	}
	return '<details class="murtadd-credits"><summary>' . esc_html__( 'Photograph credits', 'murtadd' ) . '</summary><ul>' . $items . '</ul></details>';
}

/**
 * The banner key for an entry: its doubt category, then its first topic
 * that has a banner, then the default. Keys are `banner-` plus the term slug.
 *
 * @param int $post_id Entry id, the current post by default.
 * @return string Registry key, or '' when there is no banner at all.
 */
function murtadd_banner_key( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$reg     = murtadd_media_registry();
	foreach ( array( 'murtadd_doubt_category', 'murtadd_topic' ) as $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );
		if ( ! is_array( $terms ) ) {
			continue;
		}
		foreach ( $terms as $term ) {
			if ( isset( $reg[ 'banner-' . $term->slug ] ) ) {
				return 'banner-' . $term->slug;
			}
		}
	}
	return isset( $reg['banner-default'] ) ? 'banner-default' : '';
}

/**
 * Print the banner at the head of a doubt, rebuttal, guide or Journal post:
 * a wide decorative photograph with its credit line under it. Prints nothing
 * when photographs are off or the entry has no banner.
 *
 * @param int $post_id Entry id, the current post by default.
 */
function murtadd_the_banner( $post_id = 0 ) {
	$key = murtadd_banner_key( $post_id );
	if ( '' === $key ) {
		return;
	}
	$photo = murtadd_photo(
		$key,
		array(
			'decorative' => true,
			'loading'    => 'eager',
			'sizes'      => '(max-width: 760px) 100vw, 1000px',
		)
	);
	if ( '' === $photo ) {
		return;
	}
	$m = murtadd_media_registry()[ $key ];
	echo '<figure class="murtadd-banner">' . $photo . '<figcaption class="murtadd-banner__credit">' . murtadd_photo_credit_line( $m ) . '</figcaption></figure>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in murtadd_photo() and murtadd_photo_credit_line().
}
