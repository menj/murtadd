<?php
/**
 * PHPUnit bootstrap.
 *
 * Lightweight WordPress stubs, so the modules under inc/ can be loaded and
 * tested in isolation without a WordPress installation. Modelled on Book-WP's
 * test bootstrap.
 *
 * This exists because of what actually went wrong on this theme. A function
 * redeclaration took the whole site down with a fatal, and it passed `php -l`
 * on every file individually, because each file was valid alone. A doubt
 * pointed at a rebuttal that did not exist, and an entire doubt category
 * shipped empty, so one of the four doors on the homepage read "0 responses".
 * None of those are syntax errors. All of them are testable.
 *
 * @package Murtadd\Tests
 */

// Run from the command line only (phpdbg included): on a web server this file does nothing.
if ( ! in_array( PHP_SAPI, array( 'cli', 'phpdbg' ), true ) ) {
	exit;
}

define( 'ABSPATH', dirname( __DIR__ ) . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'DAY_IN_SECONDS', 86400 );

$GLOBALS['murtadd_hooks']   = array();
$GLOBALS['murtadd_options'] = array();

function add_action( $hook, $cb, $priority = 10, $args = 1 ) {
	$GLOBALS['murtadd_hooks'][] = array( $hook, $cb, $priority );
}
function add_filter( $hook, $cb, $priority = 10, $args = 1 ) {
	$GLOBALS['murtadd_hooks'][] = array( $hook, $cb, $priority );
}
/** The priority a named callback was hooked at, or null. */
function murtadd_test_hook_priority( $hook, $cb ) {
	foreach ( $GLOBALS['murtadd_hooks'] as $h ) {
		if ( $h[0] === $hook && $h[1] === $cb ) {
			return $h[2];
		}
	}
	return null;
}
function apply_filters( $hook, $value ) {
	return $value;
}
function get_stylesheet_directory() {
	return $GLOBALS['murtadd_test_theme_dir'] ?? dirname( __DIR__ );
}
function get_stylesheet_directory_uri() {
	return 'https://murtadd.org' . ( $GLOBALS['murtadd_test_subfolder'] ?? '' ) . '/wp-content/themes/murtadd';
}
function get_template_directory() {
	return dirname( __DIR__ );
}
function home_url( $path = '/' ) {
	return 'https://murtadd.org' . ( $GLOBALS['murtadd_test_subfolder'] ?? '' ) . $path;
}
function get_option( $name, $default = false ) {
	return $GLOBALS['murtadd_options'][ $name ] ?? $default;
}
function update_option( $name, $value ) {
	$GLOBALS['murtadd_options'][ $name ] = $value;
	return true;
}
function __( $s, $d = null ) {
	$locale = $GLOBALS['murtadd_locale'] ?? 'en_US';
	return $GLOBALS['murtadd_l10n'][ $locale ][ $s ] ?? $s;
}
function get_available_languages() {
	return array_keys( $GLOBALS['murtadd_l10n'] ?? array() );
}
function switch_to_locale( $locale ) {
	$GLOBALS['murtadd_locale_stack'][] = $GLOBALS['murtadd_locale'] ?? 'en_US';
	$GLOBALS['murtadd_locale']         = $locale;
	return true;
}
function restore_previous_locale() {
	$GLOBALS['murtadd_locale'] = array_pop( $GLOBALS['murtadd_locale_stack'] ) ?? 'en_US';
	return $GLOBALS['murtadd_locale'];
}
function _x( $s, $c, $d = null ) {
	return $s;
}
function _n( $s, $p, $n, $d = null ) {
	return 1 === $n ? $s : $p;
}
function esc_html__( $s, $d = null ) {
	return $s;
}
function esc_attr__( $s, $d = null ) {
	return $s;
}
function wptexturize( $s ) {
	return $s;
}

function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}
function esc_url( $s ) {
	return $s;
}
function esc_url_raw( $s ) {
	return $s;
}
function esc_sql( $s ) {
	return $s;
}
function wp_strip_all_tags( $s ) {
	return trim( wp_kses_no_tags( $s ) );
}
function wp_kses_no_tags( $s ) {
	return strip_tags( (string) $s );
}
function wp_check_invalid_utf8( $s ) {
	// As core without $strip: invalid UTF-8 gives an empty string.
	$s = (string) $s;
	return ( '' === $s || preg_match( '//u', $s ) ) ? $s : '';
}
function sanitize_text_field( $s ) {
	// As core's _sanitize_text_fields(): tags out, whitespace collapsed, and
	// every percent-encoded octet removed.
	$s = trim( (string) preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( (string) $s ) ) );
	while ( preg_match( '/%[a-f0-9]{2}/i', $s, $m ) ) {
		$s = str_replace( $m[0], '', $s );
	}
	return trim( (string) preg_replace( '/ +/', ' ', $s ) );
}
function sanitize_title( $s ) {
	return strtolower( preg_replace( '/[^a-z0-9]+/i', '-', (string) $s ) );
}
function wp_json_encode( $d, $f = 0 ) {
	return json_encode( $d, $f );
}
function is_admin() {
	return ! empty( $GLOBALS['murtadd_test_is_admin'] );
}
function load_theme_textdomain() {}
function add_theme_support() {}
function register_nav_menus() {}
function add_image_size() {}
function get_the_ID() {
	return isset( $GLOBALS['murtadd_view']['post'] ) ? (int) $GLOBALS['murtadd_view']['post']->ID : 0;
}
function mb_strtoupper_shim( $s ) {
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $s ) : strtoupper( $s );
}


// ---- Fake post store, so inc/seed-content.php can run under test. ----
$GLOBALS['murtadd_posts'] = array(); // type => slug => post object
$GLOBALS['murtadd_next_id'] = 1;

function murtadd_test_reset_posts() {
	$GLOBALS['murtadd_posts']   = array();
	$GLOBALS['murtadd_options'] = array();
	$GLOBALS['murtadd_next_id'] = 1;
	$GLOBALS['murtadd_written_meta'] = array();
}
function get_page_by_path( $slug, $output = OBJECT, $type = 'page' ) {
	return $GLOBALS['murtadd_posts'][ $type ][ $slug ] ?? null;
}
function wp_insert_post( $args ) {
	if ( ! empty( $GLOBALS['murtadd_fail_insert'] ) && in_array( $args['post_name'], (array) $GLOBALS['murtadd_fail_insert'], true ) ) {
		return 0;
	}
	$id = $GLOBALS['murtadd_next_id']++;
	$post = (object) array_merge( array( 'ID' => $id ), $args );
	$GLOBALS['murtadd_posts'][ $args['post_type'] ][ $args['post_name'] ] = $post;
	return $id;
}
function murtadd_test_delete_post( $type, $slug ) {
	unset( $GLOBALS['murtadd_posts'][ $type ][ $slug ] );
}
function is_wp_error( $x ) {
	return false;
}
function update_post_meta( $id, $k, $v ) {
	$GLOBALS['murtadd_written_meta'][ $id ][ $k ] = $v;
	return true;
}
function wp_set_object_terms( $id, $terms, $tax ) {
	return true;
}
function term_exists( $slug, $tax = '' ) {
	return true; // Terms are not under test here.
}
function wp_insert_term( $name, $tax, $args = array() ) {
	return array( 'term_id' => 1 );
}
if ( ! defined( 'OBJECT' ) ) {
	define( 'OBJECT', 'OBJECT' );
}

require_once __DIR__ . '/../inc/seed-content.php';


// ---- Stubs for the docs viewer. ----
function wp_kses( $html, $allowed ) {
	// Not WordPress's kses, but enough to prove the viewer's contract under
	// test: strip script/style blocks and event handlers, keep the rest.
	$html = preg_replace( '#<(script|style)\b.*?</\1>#is', '', (string) $html );
	$html = preg_replace( '#\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $html );
	$html = preg_replace( '#(href|src)\s*=\s*("|\')\s*javascript:[^"\']*\2#i', '$1="#"', $html );
	return $html;
}
function add_query_arg( $args, $url = '' ) {
	return $url . '?' . http_build_query( $args );
}
function admin_url( $path = '' ) {
	return 'https://murtadd.org/wp-admin/' . $path;
}
function esc_attr_e( $s, $d = null ) {
	echo esc_attr( $s );
}
function esc_html_e( $s, $d = null ) {
	echo esc_html( $s );
}
if ( ! defined( 'MURTADD_VERSION' ) ) {
	define( 'MURTADD_VERSION', trim( (string) preg_replace( '/.*Version:\s*([0-9.]+).*/s', '$1', file_get_contents( dirname( __DIR__ ) . '/style.css' ) ) ) );
}

require_once __DIR__ . '/../inc/docs.php';


// ---- Legacy redirect map (data-level tests only; stubs above suffice). ----
require_once __DIR__ . '/../inc/legacy-redirects.php';
require_once __DIR__ . '/../inc/gone.php';

// ---- Renamed slugs. wp_update_post() moves a stub post to its new slug. ----
function wp_update_post( $args, $wp_error = false ) {
	if ( ! empty( $GLOBALS['murtadd_fail_update'] ) ) {
		return 0;
	}
	foreach ( $GLOBALS['murtadd_posts'] as $type => $posts ) {
		foreach ( $posts as $slug => $post ) {
			if ( (int) $post->ID === (int) $args['ID'] ) {
				unset( $GLOBALS['murtadd_posts'][ $type ][ $slug ] );
				foreach ( $args as $k => $v ) {
					$post->$k = $v;
				}
				$GLOBALS['murtadd_posts'][ $type ][ $post->post_name ] = $post;
				return (int) $post->ID;
			}
		}
	}
	return 0;
}
require_once __DIR__ . '/../inc/slug-renames.php';

require_once __DIR__ . '/../inc/social.php';
function get_bloginfo( $k = '' ) { return 'Murtadd'; }
function get_site_icon_url( $s = 512 ) { return $GLOBALS['murtadd_test_site_icon'] ?? ''; }

require_once __DIR__ . '/../inc/schema.php';
require_once __DIR__ . '/../inc/schema-graph.php';
require_once __DIR__ . '/../inc/rank-math.php';
require_once __DIR__ . '/../inc/seo-title.php';

require_once __DIR__ . '/../inc/seed-data.php';
require_once __DIR__ . '/../inc/analytics.php';


// ---- Contextual links. The engine is pure; these stubs serve its guards. ----
$GLOBALS['murtadd_test_terms'] = array(); // post ID => doubt category slugs.
$GLOBALS['murtadd_test_types'] = array(); // post ID => post type.
$GLOBALS['murtadd_test_slugs'] = array(); // post ID => post_name.
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function absint( $n ) {
	return abs( (int) $n );
}
function has_term( $terms, $taxonomy = '', $post_id = 0 ) {
	// The fixtures are doubt categories; any other taxonomy holds none of them.
	if ( 'murtadd_doubt_category' !== $taxonomy ) {
		return false;
	}
	return (bool) array_intersect( (array) $terms, $GLOBALS['murtadd_test_terms'][ $post_id ] ?? array() );
}
function get_post_type( $post_id = 0 ) {
	if ( ! $post_id && isset( $GLOBALS['murtadd_view']['post'] ) ) {
		return $GLOBALS['murtadd_view']['post']->post_type;
	}
	return $GLOBALS['murtadd_test_types'][ $post_id ] ?? 'post';
}
function get_post_field( $field, $post_id = 0 ) {
	if ( isset( $GLOBALS['murtadd_test_fields'][ $post_id ][ $field ] ) ) {
		return $GLOBALS['murtadd_test_fields'][ $post_id ][ $field ];
	}
	return 'post_name' === $field ? ( $GLOBALS['murtadd_test_slugs'][ $post_id ] ?? '' ) : '';
}
function get_post( $post_id = 0 ) {
	if ( ! $post_id && isset( $GLOBALS['murtadd_view']['post'] ) ) {
		return $GLOBALS['murtadd_view']['post'];
	}
	return (object) array( 'ID' => $post_id );
}


/*
 * The current view, for template tags and structured data. Tests set
 * $GLOBALS['murtadd_view'] to array( 'front' => bool, 'post' => object,
 * 'term' => object, 'archive' => post type ) and the conditionals below read it.
 */
$GLOBALS['murtadd_view'] = array();
function murtadd_test_view( $view ) {
	$GLOBALS['murtadd_view'] = $view;
}
function is_front_page() {
	if ( isset( $GLOBALS['murtadd_test_request']['front'] ) ) {
		return (bool) $GLOBALS['murtadd_test_request']['front'];
	}
	return ! empty( $GLOBALS['murtadd_view']['front'] );
}
function is_singular( $types = '' ) {
	if ( isset( $GLOBALS['murtadd_test_request']['singular'] ) || empty( $GLOBALS['murtadd_view'] ) && isset( $GLOBALS['murtadd_test_request'] ) ) {
		return (bool) ( $GLOBALS['murtadd_test_request']['singular'] ?? true );
	}
	$post = $GLOBALS['murtadd_view']['post'] ?? null;
	if ( ! $post ) {
		return false;
	}
	return '' === $types || array() === $types || in_array( $post->post_type, (array) $types, true );
}
function is_page( $page = '' ) {
	$post = $GLOBALS['murtadd_view']['post'] ?? null;
	if ( ! $post || 'page' !== $post->post_type ) {
		return false;
	}
	return '' === $page || in_array( $post->post_name, (array) $page, true ) || in_array( $post->ID, (array) $page, true );
}
function is_tax( $taxonomy = '' ) {
	$term = $GLOBALS['murtadd_view']['term'] ?? null;
	return $term && ( '' === $taxonomy || in_array( $term->taxonomy, (array) $taxonomy, true ) );
}
function is_category() {
	return false;
}
function is_tag() {
	return false;
}
function is_post_type_archive( $types = '' ) {
	$type = $GLOBALS['murtadd_view']['archive'] ?? '';
	return '' !== $type && ( '' === $types || in_array( $type, (array) $types, true ) );
}
function get_queried_object() {
	$v = $GLOBALS['murtadd_view'];
	if ( isset( $v['post'] ) ) {
		return $v['post'];
	}
	if ( isset( $v['term'] ) ) {
		return $v['term'];
	}
	if ( isset( $v['archive'] ) ) {
		return get_post_type_object( $v['archive'] );
	}
	return null;
}
function get_queried_object_id() {
	if ( isset( $GLOBALS['murtadd_test_request']['queried'] ) ) {
		return (int) $GLOBALS['murtadd_test_request']['queried'];
	}
	$o = get_queried_object();
	return isset( $o->ID ) ? (int) $o->ID : ( isset( $o->term_id ) ? (int) $o->term_id : 0 );
}
function get_query_var( $var ) {
	return 'post_type' === $var ? ( $GLOBALS['murtadd_view']['archive'] ?? '' ) : ( $GLOBALS['murtadd_test_query_vars'][ $var ] ?? '' );
}
function get_post_type_object( $type ) {
	$names = array( 'murtadd_doubt' => 'Doubts', 'murtadd_rebuttal' => 'Rebuttals', 'murtadd_fatwa' => 'Fatwa', 'murtadd_letter' => 'Letters' );
	return isset( $names[ $type ] ) ? (object) array( 'name' => $type, 'labels' => (object) array( 'name' => $names[ $type ] ) ) : null;
}
function get_post_type_archive_link( $type ) {
	$slugs = array( 'murtadd_doubt' => 'doubts', 'murtadd_rebuttal' => 'rebuttals', 'murtadd_fatwa' => 'fatwa', 'murtadd_letter' => 'letters' );
	return isset( $slugs[ $type ] ) ? 'https://murtadd.org/' . $slugs[ $type ] . '/' : false;
}
function get_the_terms( $post_id, $taxonomy ) {
	return $GLOBALS['murtadd_view']['terms'][ $taxonomy ] ?? false;
}
function get_term_link( $term ) {
	$bases = array( 'murtadd_doubt_category' => 'doubt-category', 'murtadd_topic' => 'topic', 'murtadd_school' => 'school' );
	return 'https://murtadd.org/' . ( $bases[ $term->taxonomy ] ?? $term->taxonomy ) . '/' . $term->slug . '/';
}
function get_post_ancestors( $post ) {
	return $GLOBALS['murtadd_view']['ancestors'] ?? array();
}
function get_the_title( $post = 0 ) {
	if ( is_object( $post ) ) {
		return $post->post_title ?? '';
	}
	return $GLOBALS['murtadd_view']['titles'][ $post ] ?? ( isset( $GLOBALS['murtadd_view']['post'] ) ? $GLOBALS['murtadd_view']['post']->post_title : '' );
}
function get_permalink( $post = 0 ) {
	$id = is_object( $post ) ? $post->ID : (int) $post;
	if ( isset( $GLOBALS['murtadd_view']['links'][ $id ] ) ) {
		return $GLOBALS['murtadd_view']['links'][ $id ];
	}
	if ( is_object( $post ) && isset( $post->post_name ) ) {
		return $post->link ?? 'https://murtadd.org/x/' . $post->post_name . '/';
	}
	$p = $GLOBALS['murtadd_view']['post'] ?? null;
	return $p ? ( $p->link ?? 'https://murtadd.org/' . $p->post_name . '/' ) : '';
}
function wp_count_posts( $type ) {
	return (object) array( 'publish' => $GLOBALS['murtadd_view']['published'][ $type ] ?? 0 );
}
function post_type_archive_title( $prefix = '', $display = true ) {
	$o = get_post_type_object( $GLOBALS['murtadd_view']['archive'] ?? '' );
	return $o ? $o->labels->name : '';
}
function get_post_meta( $post_id, $key = '', $single = false ) {
	return $GLOBALS['murtadd_view']['meta'][ $post_id ][ $key ] ?? $GLOBALS['murtadd_test_meta'][ $post_id ][ $key ] ?? $GLOBALS['murtadd_written_meta'][ $post_id ][ $key ] ?? '';
}
function get_the_date( $format = '' ) {
	return '2026-01-01T00:00:00+00:00';
}
function get_the_modified_date( $format = '' ) {
	return '2026-01-02T00:00:00+00:00';
}
function wp_trim_words( $text, $num_words = 55, $more = null ) {
	$words = preg_split( '/[\n\r\t ]+/', trim( wp_strip_all_tags( (string) $text ) ), -1, PREG_SPLIT_NO_EMPTY );
	if ( count( $words ) > $num_words ) {
		return implode( ' ', array_slice( $words, 0, $num_words ) ) . ( null === $more ? '&hellip;' : $more );
	}
	return implode( ' ', $words );
}
function wp_kses_post( $html ) {
	return $html;
}

require_once __DIR__ . '/../inc/template-tags.php';
require_once __DIR__ . '/../inc/media.php';
require_once __DIR__ . '/../inc/redirects.php';

// ---- Reading: the abstract box, the citation box and the end mark. ----
if ( ! class_exists( 'WP_Post' ) ) {
	class WP_Post {
		public $ID           = 0;
		public $post_title   = '';
		public $post_name    = '';
		public $post_type    = 'post';
		public $post_status  = 'publish';
		public $post_content = '';
		public $post_date    = '2026-03-05 10:00:00';
	}
}
if ( ! function_exists( 'wp_date' ) ) {
	function wp_date( $format, $ts = null ) {
		return gmdate( $format, null === $ts ? time() : $ts );
	}
}
if ( ! function_exists( 'get_post_time' ) ) {
	function get_post_time( $format = 'U', $gmt = false, $post = null ) {
		return gmdate( $format, strtotime( ( $post->post_date ?? '2026-03-05 10:00:00' ) . ' UTC' ) );
	}
}
if ( ! function_exists( 'get_locale' ) ) {
	function get_locale() {
		return 'en_US';
	}
}
if ( ! function_exists( 'selected' ) ) {
	function selected( $a, $b, $echo = true ) {
		return (string) $a === (string) $b ? ' selected="selected"' : '';
	}
}
if ( ! function_exists( 'checked' ) ) {
	function checked( $a, $b = true, $echo = true ) {
		return (string) $a === (string) $b ? ' checked="checked"' : '';
	}
}
if ( ! function_exists( 'shortcode_atts' ) ) {
	function shortcode_atts( $defaults, $atts, $tag = '' ) {
		return array_merge( $defaults, array_intersect_key( (array) $atts, $defaults ) );
	}
}
if ( ! function_exists( 'do_shortcode' ) ) {
	function do_shortcode( $content ) {
		return $content;
	}
}
if ( ! function_exists( 'in_the_loop' ) ) {
	function in_the_loop() {
		return true;
	}
}
require_once __DIR__ . '/../inc/reading.php';
require_once __DIR__ . '/../inc/abstract-box.php';
require_once __DIR__ . '/../inc/citation.php';
require_once __DIR__ . '/../inc/endmark.php';
require_once __DIR__ . '/../inc/pullquote.php';
require_once __DIR__ . '/../inc/contextual-links.php';
require_once __DIR__ . '/../inc/quran-text.php';

// The request a page render sees: a single entry's own view unless a test says otherwise.
function murtadd_test_request( $key, $default ) {
	return $GLOBALS['murtadd_test_request'][ $key ] ?? $default;
}
function is_feed() {
	return murtadd_test_request( 'feed', false );
}
function is_main_query() {
	return murtadd_test_request( 'main', true );
}
function doing_filter( $hook = null ) {
	return murtadd_test_request( 'excerpt', false ) && 'get_the_excerpt' === $hook;
}
function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false ) {
	$GLOBALS['murtadd_test_enqueued'][] = 'style:' . $handle;
}
function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = false, $footer = false ) {
	$GLOBALS['murtadd_test_enqueued'][] = 'script:' . $handle;
}
require_once __DIR__ . '/../inc/glossary.php';


// ---- Security: hardening and the private login address. ----
$GLOBALS['murtadd_test_caps']       = array(); // Capabilities the current user has.
$GLOBALS['murtadd_settings_errors'] = array(); // Codes passed to add_settings_error().
function current_user_can( $cap ) {
	return in_array( $cap, $GLOBALS['murtadd_test_caps'], true );
}
$GLOBALS['murtadd_test_user'] = 0; // ID of the logged-in user; 0 is a visitor.
function is_user_logged_in() {
	return ! empty( $GLOBALS['murtadd_test_user'] );
}
function wp_doing_ajax() {
	return false;
}
function remove_action( $hook, $cb, $priority = 10 ) {
	return true;
}
function trailingslashit( $s ) {
	return rtrim( (string) $s, '/\\' ) . '/';
}
function untrailingslashit( $s ) {
	return rtrim( (string) $s, '/\\' );
}
function add_settings_error( $setting, $code, $message, $type = 'error' ) {
	$GLOBALS['murtadd_settings_errors'][] = $code;
}
function sanitize_textarea_field( $s ) {
	return trim( strip_tags( (string) $s ) );
}

require_once __DIR__ . '/../inc/hardening.php';
require_once __DIR__ . '/../inc/hide-login.php';
require_once __DIR__ . '/../inc/settings-page.php';


// ---- Upkeep: maintenance mode and the error-page drop-ins. ----
define( 'WP_CONTENT_DIR', sys_get_temp_dir() . '/murtadd-test-content-' . getmypid() );
if ( ! defined( 'MURTADD_ASSET_SUFFIX' ) ) {
	define( 'MURTADD_ASSET_SUFFIX', '.min' );
}
function content_url( $path = '' ) {
	return 'https://murtadd.org' . ( $GLOBALS['murtadd_test_subfolder'] ?? '' ) . '/wp-content' . $path;
}
function wp_specialchars_decode( $s, $q = ENT_NOQUOTES ) {
	return htmlspecialchars_decode( (string) $s, $q );
}
if ( ! function_exists( 'wp_nonce_field' ) ) {
	function wp_nonce_field( $action = -1, $name = '_wpnonce', $referer = true, $display = true ) {
		echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="nonce-' . esc_attr( $action ) . '">';
	}
}
if ( ! function_exists( 'submit_button' ) ) {
	function submit_button( $text = '' ) {
		echo '<button type="submit">' . htmlspecialchars( (string) $text ) . '</button>';
	}
}
function is_multisite() {
	return ! empty( $GLOBALS['murtadd_test_subsite'] );
}
function is_main_site() {
	return empty( $GLOBALS['murtadd_test_subsite'] );
}
function get_current_blog_id() {
	return $GLOBALS['murtadd_test_blog_id'] ?? 2;
}
function get_sites( $args = array() ) {
	return empty( $args['offset'] ) ? array( 1, 2, 3 ) : array();
}
function get_main_site_id() {
	return 1;
}
function get_blog_option( $id, $name ) {
	// The main site runs this theme unless a test names another one.
	return 1 === $id ? ( $GLOBALS['murtadd_test_main_theme'] ?? basename( dirname( __DIR__ ) ) ) : basename( dirname( __DIR__ ) );
}
function delete_option( $name ) {
	unset( $GLOBALS['murtadd_options'][ $name ] );
	return true;
}

require_once __DIR__ . '/../inc/maintenance.php';


// ---- The login screen. ----
$GLOBALS['murtadd_test_theme_mods'] = array();
function get_theme_mod( $name, $default = false ) {
	return $GLOBALS['murtadd_test_theme_mods'][ $name ] ?? $default;
}
function wp_get_attachment_image_url( $id, $size = 'thumbnail' ) {
	return $id ? 'https://murtadd.org/wp-content/uploads/logo-' . (int) $id . '.png' : false;
}
function sanitize_hex_color( $color ) {
	return preg_match( '/^#([A-Fa-f0-9]{3}){1,2}$/', (string) $color ) ? $color : null;
}
function sanitize_key( $key ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) );
}
function wp_unslash( $value ) {
	return is_string( $value ) ? stripslashes( $value ) : $value;
}

require_once __DIR__ . '/../inc/login.php';


// ---- The contact form. ----
if ( ! defined( 'HOUR_IN_SECONDS' ) ) {
	define( 'HOUR_IN_SECONDS', 3600 );
}
$GLOBALS['murtadd_transients'] = array(); // name => value.
$GLOBALS['murtadd_mail']       = array(); // Each wp_mail() call.
$GLOBALS['murtadd_mail_fails'] = false;
function get_transient( $name ) {
	return $GLOBALS['murtadd_transients'][ $name ] ?? false;
}
function set_transient( $name, $value, $expiry = 0 ) {
	$GLOBALS['murtadd_transients'][ $name ] = $value;
	return true;
}
function wp_mail( $to, $subject, $message, $headers = '' ) {
	$GLOBALS['murtadd_mail'][] = compact( 'to', 'subject', 'message', 'headers' );
	return ! $GLOBALS['murtadd_mail_fails'];
}
function is_email( $email ) {
	return false !== filter_var( (string) $email, FILTER_VALIDATE_EMAIL ) ? $email : false;
}
function sanitize_email( $email ) {
	// As core: characters outside the allowed set go, so no line break survives.
	return (string) preg_replace( '/[^a-z0-9+_.@-]/i', '', (string) $email );
}
function wp_verify_nonce( $nonce, $action = -1 ) {
	return 'nonce-' . $action === $nonce ? 1 : false;
}
function wp_salt( $scheme = 'auth' ) {
	return 'test-salt-' . $scheme;
}
function add_shortcode( $tag, $cb ) {
	$GLOBALS['murtadd_hooks'][] = array( 'shortcode:' . $tag, $cb, 10 );
}

require_once __DIR__ . '/../inc/contact.php';

/*
 * Stubs for the page frame and image nodes (inc/schema-graph.php). Tests set
 * $GLOBALS['murtadd_view']['search'|'home'|'404'|'thumbnail'] to drive them.
 */
foreach ( array(
	'has_nav_menu'                => static function ( $location ) { return ! empty( $GLOBALS['murtadd_view']['menus'][ $location ] ); },
	'get_locale'                  => static function () { return 'en_US'; },
	'is_home'                     => static function () { return ! empty( $GLOBALS['murtadd_view']['home'] ); },
	'is_search'                   => static function () { return ! empty( $GLOBALS['murtadd_view']['search'] ); },
	'get_search_link'             => static function () { return 'https://murtadd.org/search/' . rawurlencode( (string) ( $GLOBALS['murtadd_view']['search'] ?? '' ) ) . '/'; },
	'get_terms'                   => static function ( $args = array() ) { return $GLOBALS['murtadd_view']['all_terms'][ $args['taxonomy'] ?? '' ] ?? array(); },
	'get_post_status'             => static function ( $id = 0 ) { return $GLOBALS['murtadd_view']['status'][ (int) $id ] ?? 'publish'; },
	'is_404'                      => static function () { return ! empty( $GLOBALS['murtadd_view']['404'] ); },
	'has_post_thumbnail'          => static function () { return ! empty( $GLOBALS['murtadd_view']['thumbnail'] ); },
	'get_post_thumbnail_id'       => static function () { return (int) ( $GLOBALS['murtadd_view']['thumbnail']['id'] ?? 0 ); },
	'wp_get_attachment_image_src' => static function ( $id, $size = 'thumbnail' ) { return $GLOBALS['murtadd_view']['thumbnail']['src'] ?? false; },
	'wp_get_attachment_caption'   => static function ( $id ) { return $GLOBALS['murtadd_view']['thumbnail']['caption'] ?? ''; },
) as $murtadd_stub => $murtadd_impl ) {
	if ( ! function_exists( $murtadd_stub ) ) {
		$GLOBALS['murtadd_stub_impl'][ $murtadd_stub ] = $murtadd_impl;
		eval( 'function ' . $murtadd_stub . '( ...$a ) { return $GLOBALS["murtadd_stub_impl"]["' . $murtadd_stub . '"]( ...$a ); }' ); // phpcs:ignore Squiz.PHP.Eval.Discouraged -- test stubs.
	}
}

if ( ! function_exists( 'add_option' ) ) {
	/** Adds only when the option is absent, as WordPress does. */
	function add_option( $name, $value = '', $deprecated = '', $autoload = null ) {
		if ( array_key_exists( $name, $GLOBALS['murtadd_options'] ?? array() ) ) {
			return false;
		}
		$GLOBALS['murtadd_options'][ $name ] = $value;
		return true;
	}
}

/*
 * Unlisting, readable search addresses and the reading progress bar
 * (inc/unlist.php, inc/search-permalinks.php, inc/reading-progress.php).
 */
if ( ! function_exists( 'get_post_types' ) ) {
	function get_post_types( $args = array(), $output = 'names' ) {
		return $GLOBALS['murtadd_test_post_types'] ?? array( 'post' => 'post', 'page' => 'page', 'attachment' => 'attachment', 'murtadd_doubt' => 'murtadd_doubt', 'murtadd_rebuttal' => 'murtadd_rebuttal', 'murtadd_guide' => 'murtadd_guide' );
	}
}
if ( ! function_exists( 'user_trailingslashit' ) ) {
	function user_trailingslashit( $path ) {
		return trailingslashit( $path );
	}
}
if ( ! function_exists( 'wp_safe_redirect' ) ) {
	function wp_safe_redirect( $url, $status = 302 ) {
		throw new MurtaddTestRedirect( $url, $status );
	}
}
/** Thrown by the wp_safe_redirect() stub, so a test can catch the redirect. */
class MurtaddTestRedirect extends Exception {
	public $url;
	public $status;
	public function __construct( $url, $status ) {
		$this->url    = $url;
		$this->status = $status;
		parent::__construct( 'redirect' );
	}
}
if ( ! function_exists( 'delete_post_meta' ) ) {
	function delete_post_meta( $id, $k ) {
		unset( $GLOBALS['murtadd_written_meta'][ $id ][ $k ] );
		return true;
	}
}
/** A $wpdb with the one meta query inc/unlist.php runs; tests install it as needed. */
class MurtaddTestWpdb {
	public $postmeta = 'wp_postmeta';
	public function prepare( $sql, ...$args ) {
		return array( $sql, $args );
	}
	public function get_col( $query ) {
		$ids = array();
		foreach ( $GLOBALS['murtadd_written_meta'] ?? array() as $id => $meta ) {
			if ( isset( $meta[ $query[1][0] ] ) ) {
				$ids[] = $id;
			}
		}
		return $ids;
	}
}
require_once __DIR__ . '/../inc/unlist.php';
require_once __DIR__ . '/../inc/search-permalinks.php';
require_once __DIR__ . '/../inc/reading-progress.php';

if ( ! function_exists( 'wp_normalize_path' ) ) {
	function wp_normalize_path( $path ) {
		return str_replace( '\\', '/', (string) $path );
	}
}
/*
 * The loader's two functions, read from functions.php without the rest of
 * it (the rest loads every module, which the tests do one by one).
 */
( static function () {
	$src = (string) file_get_contents( dirname( __DIR__ ) . '/functions.php' );
	foreach ( array( 'murtadd_theme_files', 'murtadd_incomplete_theme', 'murtadd_incomplete_is_login', 'murtadd_incomplete_serves' ) as $name ) {
		if ( preg_match( '/^function ' . $name . '\(.*?^}\n/ms', $src, $m ) ) {
			eval( $m[0] ); // phpcs:ignore Squiz.PHP.Eval
		}
	}
} )();
require_once __DIR__ . '/../inc/dev-files.php';

if ( ! function_exists( 'wp_parse_args' ) ) {
	function wp_parse_args( $args, $defaults = array() ) {
		return array_merge( $defaults, (array) $args );
	}
}
if ( ! function_exists( 'sanitize_file_name' ) ) {
	function sanitize_file_name( $s ) {
		return preg_replace( '/[^A-Za-z0-9._-]/', '', (string) $s );
	}
}
if ( ! function_exists( 'sanitize_html_class' ) ) {
	function sanitize_html_class( $s ) {
		return preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $s );
	}
}
