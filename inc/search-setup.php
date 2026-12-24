<?php
/**
 * Search defaults for a live site: no placeholder descriptions, a front page
 * title when the tagline is empty, and three one-time repairs (guides in the
 * Rank Math sitemap, the Journal as the posts page, no sample page).
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * The opening words of the notes written into pages whose template never
 * shows its content (inc/activation.php), in English and as translated.
 *
 * @return string[]
 */
function murtadd_placeholder_openings() {
	return array_unique(
		array(
			'This page exists so WordPress has',
			substr( __( 'This page exists so WordPress has a static front page to point at. The homepage is rendered by the theme (front-page.php); nothing written here is displayed.', 'murtadd' ), 0, 30 ),
		)
	);
}

/**
 * Replace a description that Rank Math built from a placeholder note.
 *
 * @param string $description Rank Math's description.
 * @return string
 */
function murtadd_rank_math_placeholder_description( $description ) {
	foreach ( murtadd_placeholder_openings() as $opening ) {
		if ( 0 === strpos( trim( (string) $description ), $opening ) ) {
			// A static page that is not the front or posts page has no
			// description of its own, so none is better than the note.
			if ( is_front_page() || is_home() ) {
				return murtadd_meta_description_text();
			}
			return '';
		}
	}
	return $description;
}
add_filter( 'rank_math/frontend/description', 'murtadd_rank_math_placeholder_description', 20 );

/**
 * List guides in the Rank Math sitemap. Rank Math leaves a post type added
 * after its setup switched off. Set once, so a later choice is kept.
 */
function murtadd_guides_in_sitemap_once() {
	if ( get_option( 'murtadd_guides_sitemap_set' ) || ! current_user_can( 'manage_options' ) || ! murtadd_rank_math_active() ) {
		return;
	}
	$options = get_option( 'rank-math-options-sitemap' );
	if ( ! is_array( $options ) ) {
		return; // Rank Math is not set up yet; try again later.
	}
	$options['pt_murtadd_guide_sitemap'] = 'on';
	update_option( 'rank-math-options-sitemap', $options );
	if ( class_exists( '\RankMath\Sitemap\Cache' ) ) {
		\RankMath\Sitemap\Cache::invalidate_storage();
	}
	update_option( 'murtadd_guides_sitemap_set', '1' );
}
add_action( 'admin_init', 'murtadd_guides_in_sitemap_once' );

/**
 * Whether a page's text is the unedited note the theme seeded for a posts
 * page, in English or as the Journal note is translated.
 *
 * @param string $content Post content.
 * @return bool
 */
function murtadd_is_posts_page_note( $content ) {
	$text     = trim( wp_strip_all_tags( (string) $content ) );
	$openings = array(
		'This page exists so WordPress has a posts page',
		substr( __( 'This page exists so WordPress has a posts page to point at. The Journal index is rendered by the theme (home.php); nothing written here is displayed.', 'murtadd' ), 0, 46 ),
	);
	foreach ( $openings as $opening ) {
		if ( 0 === strpos( $text, $opening ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Where the old seeded Blog page is still the posts page beside a Journal
 * page, hand the posts to the Journal and draft the Blog page. Recognised by
 * its unedited placeholder note, so a Blog page someone wrote is left alone.
 * While there is no published Journal to hand over to, it tries again later.
 */
function murtadd_retire_blog_page_once() {
	if ( get_option( 'murtadd_blog_page_retired' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$blog = get_page_by_path( 'blog' );
	if ( $blog && (int) get_option( 'page_for_posts' ) === (int) $blog->ID && murtadd_is_posts_page_note( $blog->post_content ) ) {
		$journal = get_page_by_path( 'journal' );
		if ( ! $journal || 'publish' !== $journal->post_status ) {
			return;
		}
		update_option( 'page_for_posts', (int) $journal->ID );
		wp_update_post(
			array(
				'ID'          => $blog->ID,
				'post_status' => 'draft',
			)
		);
	}
	update_option( 'murtadd_blog_page_retired', '1' );
}
add_action( 'admin_init', 'murtadd_retire_blog_page_once' );

/**
 * Move the untouched WordPress sample page to draft, once.
 */
function murtadd_retire_sample_page_once() {
	if ( get_option( 'murtadd_sample_page_retired' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$page = get_page_by_path( 'sample-page' );
	if ( $page && 'publish' === $page->post_status
		&& false !== strpos( $page->post_content, 'This is an example page' )
		&& $page->post_date_gmt === $page->post_modified_gmt ) {
		wp_update_post(
			array(
				'ID'          => $page->ID,
				'post_status' => 'draft',
			)
		);
	}
	update_option( 'murtadd_sample_page_retired', '1' );
}
add_action( 'admin_init', 'murtadd_retire_sample_page_once' );
