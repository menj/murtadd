<?php
/**
 * inc/search-setup.php: placeholder descriptions and the one-time repairs.
 *
 * @package Murtadd\Tests
 */

if ( ! in_array( PHP_SAPI, array( 'cli', 'phpdbg' ), true ) ) {
	exit;
}

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../inc/meta-tags.php';
require_once __DIR__ . '/../inc/activation.php';
require_once __DIR__ . '/../inc/search-setup.php';

final class SearchSetupTest extends TestCase {

	protected function setUp(): void {
		murtadd_test_reset_posts();
		$GLOBALS['murtadd_test_caps']    = array( 'manage_options' );
		$GLOBALS['murtadd_test_request'] = array();
		$GLOBALS['murtadd_view']         = array();
	}

	protected function tearDown(): void {
		$GLOBALS['murtadd_test_caps']    = array();
		$GLOBALS['murtadd_test_request'] = array();
		$GLOBALS['murtadd_view']         = array();
	}

	private function page( string $slug, int $id, string $content, string $modified = '2026-01-01 00:00:00' ): void {
		$GLOBALS['murtadd_posts']['page'][ $slug ] = (object) array(
			'ID'                => $id,
			'post_name'         => $slug,
			'post_type'         => 'page',
			'post_status'       => 'publish',
			'post_content'      => $content,
			'post_date_gmt'     => '2026-01-01 00:00:00',
			'post_modified_gmt' => $modified,
		);
	}

	public function test_every_placeholder_note_is_recognised(): void {
		foreach ( array( 'home', 'journal', 'start-here' ) as $slug ) {
			$body = murtadd_required_pages()[ $slug ]['body'];
			if ( 0 === strpos( $body, 'This page exists' ) ) {
				$this->assertSame( '', murtadd_rank_math_placeholder_description( $body ), $slug );
			}
		}
		$this->assertSame( 'A written one.', murtadd_rank_math_placeholder_description( 'A written one.' ) );
	}

	public function test_the_front_page_gets_the_theme_description(): void {
		$GLOBALS['murtadd_test_request'] = array( 'front' => true );
		$got = murtadd_rank_math_placeholder_description( 'This page exists so WordPress has a static front page to point at.' );
		$this->assertSame( murtadd_meta_description_text(), $got );
		$this->assertNotSame( '', $got );
	}

	public function test_the_seeded_blog_page_hands_over_to_the_journal(): void {
		$this->page( 'blog', 5, 'This page exists so WordPress has a posts page to point at. The blog index is rendered by the theme.' );
		$this->page( 'journal', 9, '' );
		update_option( 'page_for_posts', 5 );
		murtadd_retire_blog_page_once();
		$this->assertSame( 9, (int) get_option( 'page_for_posts' ) );
		$this->assertSame( 'draft', $GLOBALS['murtadd_posts']['page']['blog']->post_status );
	}

	public function test_the_handover_waits_for_a_journal_page(): void {
		$this->page( 'blog', 5, 'This page exists so WordPress has a posts page to point at.' );
		update_option( 'page_for_posts', 5 );
		murtadd_retire_blog_page_once();
		$this->assertFalse( get_option( 'murtadd_blog_page_retired' ) );

		$this->page( 'journal', 9, '' );
		murtadd_retire_blog_page_once();
		$this->assertSame( 9, (int) get_option( 'page_for_posts' ) );
		$this->assertSame( '1', get_option( 'murtadd_blog_page_retired' ) );
	}

	public function test_a_written_blog_page_is_left_alone(): void {
		$this->page( 'blog', 5, 'Notes I wrote myself.' );
		$this->page( 'journal', 9, '' );
		update_option( 'page_for_posts', 5 );
		murtadd_retire_blog_page_once();
		$this->assertSame( 5, (int) get_option( 'page_for_posts' ) );
		$this->assertSame( 'publish', $GLOBALS['murtadd_posts']['page']['blog']->post_status );
	}

	public function test_only_an_untouched_sample_page_is_drafted(): void {
		$this->page( 'sample-page', 2, 'This is an example page.', '2026-02-02 00:00:00' );
		murtadd_retire_sample_page_once();
		$this->assertSame( 'publish', $GLOBALS['murtadd_posts']['page']['sample-page']->post_status );

		delete_option( 'murtadd_sample_page_retired' );
		$this->page( 'sample-page', 2, 'This is an example page.' );
		murtadd_retire_sample_page_once();
		$this->assertSame( 'draft', $GLOBALS['murtadd_posts']['page']['sample-page']->post_status );
	}
}
