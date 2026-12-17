<?php
/**
 * Reading: the abstract box, the citation box and the end mark.
 *
 * @package Murtadd\Tests
 */

// Run from the command line only (phpdbg included): on a web server this file does nothing.
if ( ! in_array( PHP_SAPI, array( 'cli', 'phpdbg' ), true ) ) {
	exit;
}

use PHPUnit\Framework\TestCase;

final class ReadingTest extends TestCase {

	protected function setUp(): void {
		$GLOBALS['murtadd_options'] = array( 'date_format' => 'j F Y' );
		$GLOBALS['murtadd_view']    = array();
	}

	private function post() {
		$post             = new WP_Post();
		$post->ID         = 7;
		$post->post_title = 'Is "apostasy" in the Qur\'an?';
		$post->post_name  = 'apostasy-in-the-quran';
		$post->post_type  = 'murtadd_rebuttal';
		return $post;
	}

	/* ---------- Defaults and the sanitiser ---------- */

	public function test_everything_is_on_by_default() {
		foreach ( array( 'abstract_on', 'abstract_schema', 'citation_on', 'citation_auto', 'citation_copy', 'endmark_on' ) as $key ) {
			$this->assertSame( 1, murtadd_reading( $key ), $key );
		}
		$this->assertCount( 20, murtadd_reading( 'citation_formats' ) );
		$this->assertCount( 6, murtadd_reading( 'citation_exports' ) );
		$this->assertSame( '∎', murtadd_reading( 'endmark_symbol' ) );
	}

	public function test_sanitiser_keeps_only_known_values() {
		$out = murtadd_sanitize_reading(
			array(
				'abstract_on'      => '1',
				'abstract_style'   => 'nonsense',
				'abstract_accent'  => 'red',
				'abstract_bg'      => '#abc',
				'abstract_radius'  => '999',
				'abstract_font'    => 'comic',
				'citation_style'   => 'nope',
				'citation_formats' => array( 'apa', 'bogus', 'mla' ),
				'citation_exports' => array( 'ris', 'pdf' ),
				'endmark_symbol'   => 'far too long',
				'endmark_colour'   => '#0f6e56',
			)
		);
		$this->assertSame( 'modern', $out['abstract_style'] );
		$this->assertSame( '', $out['abstract_accent'], 'A colour name is not a hex colour.' );
		$this->assertSame( '#abc', $out['abstract_bg'] );
		$this->assertSame( 32, $out['abstract_radius'] );
		$this->assertSame( 'theme', $out['abstract_font'] );
		$this->assertSame( 'apa', $out['citation_style'] );
		$this->assertSame( array( 'apa', 'mla' ), $out['citation_formats'] );
		$this->assertSame( array( 'ris' ), $out['citation_exports'] );
		$this->assertSame( '∎', $out['endmark_symbol'] );
		$this->assertSame( 0, $out['citation_on'], 'An unticked switch posts nothing and means off.' );
	}

	public function test_a_list_with_nothing_ticked_offers_every_style() {
		$out = murtadd_sanitize_reading( array( 'citation_formats' => array() ) );
		$this->assertCount( 20, $out['citation_formats'] );
	}

	/* ---------- Abstract box ---------- */

	public function test_the_abstract_shortcode_prints_a_styled_box() {
		$html = murtadd_abstract_shortcode( array( 'title' => 'Summary', 'style' => 'card', 'title_tag' => 'h2' ), 'The short version.' );
		$this->assertStringContainsString( 'abstract-box abstract-box--card abstract-box--hover', $html );
		$this->assertStringContainsString( '<h2 class="abstract-box__title">Summary</h2>', $html );
		$this->assertStringContainsString( 'The short version.', $html );
	}

	public function test_the_abstract_shortcode_cleans_its_attributes() {
		$html = murtadd_abstract_shortcode( array( 'title_tag' => 'script', 'style' => 'x', 'accent_color' => '#336699', 'bg_color' => 'url(x)' ), 'Text' );
		$this->assertStringContainsString( '<div class="abstract-box__title">', $html, 'A tag outside the list becomes a div.' );
		$this->assertStringContainsString( 'abstract-box--modern', $html, 'An unknown style falls back to the saved one.' );
		$this->assertStringContainsString( '--ab-accent-color:#336699;', $html );
		$this->assertStringNotContainsString( 'url(', $html );
	}

	public function test_the_abstract_shortcode_is_silent_when_off() {
		$GLOBALS['murtadd_options']['murtadd_reading'] = array( 'abstract_on' => 0 );
		$this->assertSame( '', murtadd_abstract_shortcode( array(), 'Text' ) );
	}

	public function test_the_abstract_inline_css_follows_the_saved_colours() {
		$this->assertSame( '', murtadd_abstract_inline_css(), 'All defaults: the theme tokens decide.' );
		$GLOBALS['murtadd_options']['murtadd_reading'] = array( 'abstract_accent' => '#112233', 'abstract_radius' => 12, 'abstract_font' => 'monospace' );
		$css = murtadd_abstract_inline_css();
		$this->assertStringContainsString( '--ab-accent-color:#112233;', $css );
		$this->assertStringContainsString( '--ab-border-radius:12px;', $css );
		$this->assertStringContainsString( '--ab-font-family:ui-monospace', $css );
	}

	/* ---------- Citation box ---------- */

	public function test_there_are_twenty_styles_and_none_keeps_a_placeholder() {
		$formats = murtadd_citation_formats();
		$this->assertCount( 20, $formats );
		foreach ( array_keys( $formats ) as $id ) {
			$text = murtadd_citation_text( $id, $this->post() );
			$this->assertNotSame( '', $text, $id );
			$this->assertDoesNotMatchRegularExpression( '/\{[a-z_]+\}/', $text, $id . ' leaves a placeholder.' );
		}
	}

	public function test_the_author_is_the_site_name() {
		$text = murtadd_citation_text( 'apa', $this->post() );
		$this->assertStringStartsWith( 'Murtadd.', $text );
		$this->assertStringContainsString( '2026', $text );
		$this->assertStringContainsString( '<a href="https://murtadd.org/x/apostasy-in-the-quran/">', $text );
		$box = murtadd_citation_box( array( 'post' => $this->post() ) );
		$this->assertStringNotContainsString( 'Elfie', $box );
		$this->assertStringNotContainsString( 'Juferi', $box );
	}

	public function test_a_title_with_markup_cannot_break_out() {
		$post             = $this->post();
		$post->post_title = '<script>alert(1)</script> & more';
		$box              = murtadd_citation_box( array( 'post' => $post ) );
		$this->assertStringNotContainsString( '<script>', $box );
		$this->assertStringContainsString( '&lt;script&gt;', $box );
	}

	public function test_the_box_offers_the_chosen_styles_and_exports() {
		$box = murtadd_citation_box( array( 'post' => $this->post(), 'formats' => array( 'mla', 'apa' ), 'style' => 'mla', 'exports' => array( 'bibtex', 'ris' ) ) );
		$this->assertStringContainsString( 'data-format="apa"', $box );
		$this->assertStringContainsString( 'data-format="mla"', $box );
		$this->assertStringNotContainsString( 'data-format="ieee"', $box );
		$this->assertStringContainsString( 'data-murtadd-cite-export="bibtex"', $box );
		$this->assertStringNotContainsString( 'data-murtadd-cite-export="cff"', $box );
		$this->assertMatchesRegularExpression( '/data-format="apa" hidden/', $box, 'Only the opening style shows.' );
		$this->assertDoesNotMatchRegularExpression( '/data-format="mla" hidden/', $box );
	}

	public function test_the_box_works_without_the_script() {
		$box = murtadd_citation_box( array( 'post' => $this->post() ) );
		$this->assertStringContainsString( 'data-murtadd-cite-copy', $box );
		$this->assertMatchesRegularExpression( '/data-murtadd-cite-copy[^>]* hidden/', $box, 'The controls that need the script start hidden.' );
		$this->assertStringContainsString( 'role="status"', $box );
	}

	public function test_the_auto_box_follows_its_switch_and_post_type() {
		$GLOBALS['murtadd_view'] = array( 'post' => $this->post() );
		ob_start();
		murtadd_the_citation();
		$this->assertStringContainsString( 'murtadd-citation', (string) ob_get_clean() );
		$GLOBALS['murtadd_options']['murtadd_reading'] = array( 'citation_auto' => 0 );
		ob_start();
		murtadd_the_citation();
		$this->assertSame( '', (string) ob_get_clean() );
	}

	public function test_the_export_script_builds_all_six_files() {
		$js = (string) file_get_contents( dirname( __DIR__ ) . '/assets/js/citation.js' );
		foreach ( array_keys( murtadd_citation_exports() ) as $id ) {
			$this->assertStringContainsString( "'" . $id . "'", $js, $id );
		}
		$this->assertStringNotContainsString( 'XMLHttpRequest', $js, 'Nothing is sent anywhere.' );
		$this->assertStringNotContainsString( 'fetch(', $js );
	}

	/* ---------- End mark ---------- */

	public function test_the_mark_closes_the_last_paragraph() {
		$out = murtadd_endmark_insert( "<p>One.</p>\n<p>Two.</p>\n<h2>Notes</h2>" );
		$this->assertStringContainsString( '<p>One.</p>', $out );
		$this->assertMatchesRegularExpression( '#<p>Two\. <span class="murtadd-endmark" aria-hidden="true">∎</span></p>#u', $out );
	}

	public function test_no_paragraph_means_no_mark() {
		$this->assertSame( '<ul><li>a</li></ul>', murtadd_endmark_insert( '<ul><li>a</li></ul>' ) );
	}

	public function test_the_mark_waits_for_the_minimum_length() {
		$GLOBALS['murtadd_view'] = array( 'post' => $this->post() );
		$GLOBALS['murtadd_options']['murtadd_reading'] = array( 'endmark_min_words' => 50 );
		$this->assertStringNotContainsString( 'murtadd-endmark', murtadd_endmark_filter( '<p>Short.</p>' ) );
		$GLOBALS['murtadd_options']['murtadd_reading'] = array( 'endmark_min_words' => 0 );
		$this->assertStringContainsString( 'murtadd-endmark', murtadd_endmark_filter( '<p>Short.</p>' ) );
	}

	public function test_a_doubt_carries_no_mark() {
		$post            = $this->post();
		$post->post_type = 'murtadd_doubt';
		$GLOBALS['murtadd_view'] = array( 'post' => $post );
		$this->assertFalse( murtadd_endmark_applies() );
	}

	/* ---------- Files, tab and plugin guards ---------- */

	public function test_assets_sit_in_their_folders_with_minified_twins() {
		$root = dirname( __DIR__ ) . '/assets/';
		foreach ( array( 'css/abstract-box', 'css/citation', 'css/endmark' ) as $name ) {
			$this->assertFileExists( $root . $name . '.css', $name );
			$this->assertFileExists( $root . $name . '.min.css', $name );
		}
		$this->assertFileExists( $root . 'js/citation.js' );
		$this->assertFileExists( $root . 'js/citation.min.js' );
	}

	public function test_the_reading_tab_is_registered_with_its_group() {
		$this->assertArrayHasKey( 'reading', murtadd_settings_tabs() );
		$src = (string) file_get_contents( dirname( __DIR__ ) . '/inc/settings-page.php' );
		$this->assertStringContainsString( "case 'reading':", $src );
		$this->assertStringContainsString( "register_setting( 'murtadd_reading', 'murtadd_reading'", (string) file_get_contents( dirname( __DIR__ ) . '/inc/reading.php' ) );
	}

	public function test_each_feature_steps_aside_for_its_plugin() {
		$root = dirname( __DIR__ ) . '/inc/';
		$this->assertStringContainsString( "defined( 'ABSTRACT_BOX_VERSION' )", (string) file_get_contents( $root . 'abstract-box.php' ) );
		$this->assertStringContainsString( "defined( 'CITEPRESS_VERSION' )", (string) file_get_contents( $root . 'citation.php' ) );
		$this->assertStringContainsString( "class_exists( 'Endmark_Plugin' )", (string) file_get_contents( $root . 'endmark.php' ) );
	}
}
