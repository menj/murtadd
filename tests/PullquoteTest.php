<?php
/**
 * Every article carries at least one pullquote, taken from its own text.
 *
 * @package murtadd
 */

if ( ! in_array( PHP_SAPI, array( 'cli', 'phpdbg' ), true ) ) {
	exit;
}

use PHPUnit\Framework\TestCase;

final class PullquoteTest extends TestCase {

	/** Every seeded article has a chosen quote that is word for word in its text. */
	public function test_every_seeded_article_has_a_quote_from_its_own_text(): void {
		$root   = dirname( __DIR__ );
		$chosen = json_decode( (string) file_get_contents( "$root/inc/data/pullquotes.json" ), true );
		foreach ( array( 'journal', 'guides', 'rebuttals' ) as $set ) {
			$data  = json_decode( (string) file_get_contents( "$root/inc/data/seed/$set.json" ), true );
			$items = isset( $data[0] ) ? $data : current( array_filter( $data, 'is_array' ) );
			foreach ( $items as $item ) {
				$this->assertArrayHasKey( $item['slug'], $chosen, $item['slug'] );
				list( $sentence, $bold ) = $chosen[ $item['slug'] ];
				$this->assertStringContainsString( murtadd_pullquote_plain( $sentence ), murtadd_pullquote_plain( $item['body'] ), $item['slug'] );
				$this->assertStringContainsString( $bold, $sentence, $item['slug'] );
			}
		}
	}

	public function test_the_fallback_passes_over_objections_and_questions(): void {
		$content = '<p>Lead.</p><p>Critics argue that the whole of this faith rests upon nothing more than social pressure and habit.</p>'
			. '<p>Why would anybody suppose that a sentence ending in a question could ever stand on its own here?</p>'
			. '<p>A person who examines the sources with patience is doing what the sources themselves ask of a reader.</p>';
		$this->assertStringStartsWith( 'A person who examines', murtadd_pullquote_pick( $content ) );
	}

	public function test_the_figure_sits_between_top_level_paragraphs(): void {
		$html = '<p>One.</p><blockquote><p>Inside.</p></blockquote><p>Two.</p><p>Three.</p>';
		$out  = murtadd_pullquote_insert( $html, '<figure></figure>', 'Three.' );
		$this->assertSame( '<p>One.</p><figure></figure><blockquote><p>Inside.</p></blockquote><p>Two.</p><p>Three.</p>', $out );
	}

	public function test_the_figure_is_hidden_from_repeat_reading_and_holds_no_paragraph(): void {
		$figure = murtadd_pullquote_markup( 'A plain sentence with bold words in it.', 'bold words' );
		$this->assertStringContainsString( 'aria-hidden="true"', $figure );
		$this->assertStringContainsString( '<strong>bold words</strong>', $figure );
		$this->assertDoesNotMatchRegularExpression( '/<p\b/', $figure );
	}
}
