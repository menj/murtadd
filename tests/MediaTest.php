<?php
/**
 * Photographs: the registry, the markup and the format rule.
 *
 * Every raster file the theme ships is AVIF or WebP. The exceptions are the
 * files that browsers, phones and WordPress demand in PNG or ICO.
 *
 * @package Murtadd\Tests
 */

// Run from the command line only (phpdbg included): on a web server this file does nothing.
if ( ! in_array( PHP_SAPI, array( 'cli', 'phpdbg' ), true ) ) {
	exit;
}

use PHPUnit\Framework\TestCase;

final class MediaTest extends TestCase {

	protected function tearDown(): void {
		unset( $GLOBALS['murtadd_options']['murtadd_content_display'], $GLOBALS['murtadd_view']['terms'] );
	}

	public function test_every_entry_has_its_credit_fields() {
		foreach ( murtadd_media_registry() as $key => $m ) {
			foreach ( array( 'title', 'file', 'widths', 'width', 'height', 'alt', 'author', 'source', 'page', 'license' ) as $field ) {
				$this->assertNotEmpty( $m[ $field ], $key . ' lacks ' . $field );
			}
			$this->assertStringStartsWith( 'https://', $m['page'], $key );
		}
	}

	public function test_every_registered_width_ships_as_avif_and_webp() {
		$dir = dirname( __DIR__ ) . '/assets/images/photos/';
		foreach ( murtadd_media_registry() as $key => $m ) {
			foreach ( $m['widths'] as $w ) {
				foreach ( array( 'avif', 'webp' ) as $ext ) {
					$this->assertFileExists( $dir . $m['file'] . '-' . $w . '.' . $ext, $key . ' ' . $w . ' ' . $ext );
				}
			}
		}
	}

	public function test_photo_markup_offers_avif_with_a_webp_fallback() {
		$html = murtadd_photo( 'home-hero', array( 'loading' => 'eager' ) );
		$this->assertStringContainsString( '<picture class="murtadd-photo">', $html );
		$this->assertStringContainsString( 'type="image/avif"', $html );
		$this->assertStringContainsString( 'home-hero-1600.webp', $html );
		$this->assertStringContainsString( 'loading="eager"', $html );
		$this->assertStringContainsString( 'width="1600" height="640"', $html );
		$this->assertStringNotContainsString( 'style=', $html );
		$this->assertDoesNotMatchRegularExpression( '/\.(jpe?g|png|gif)/i', $html );
	}

	public function test_decorative_photo_has_empty_alt() {
		$html = murtadd_photo( 'category-scriptural', array( 'decorative' => true ) );
		$this->assertStringContainsString( 'alt=""', $html );
		$this->assertStringContainsString( 'loading="lazy"', $html );
	}

	public function test_unknown_key_and_the_off_switch_give_nothing() {
		$this->assertSame( '', murtadd_photo( 'no-such-photo' ) );
		$GLOBALS['murtadd_options']['murtadd_content_display'] = array( 'show_photos' => 0 );
		$this->assertSame( '', murtadd_photo( 'home-hero' ) );
		$this->assertSame( '', murtadd_photo_credits( array( 'home-hero' ) ) );
	}

	public function test_credits_name_author_licence_and_source() {
		$html = murtadd_photo_credits( array( 'home-hero', 'category-emotional', 'home-hero' ) );
		$this->assertStringContainsString( '<details class="murtadd-credits">', $html );
		$this->assertStringContainsString( 'Diego Delso', $html );
		$this->assertStringContainsString( 'CC BY-SA 4.0', $html );
		$this->assertStringContainsString( 'Wikimedia Commons', $html );
		$this->assertSame( 2, substr_count( $html, '<li>' ), 'A repeated key is listed once.' );
	}

	public function test_category_cards_use_a_decorative_photo() {
		$php = (string) file_get_contents( dirname( __DIR__ ) . '/template-parts/cards/card-doubt-category.php' );
		$this->assertStringContainsString( "'decorative' => true", $php );
	}

	/** Rasters under the theme are AVIF or WebP, except the files platforms require. */
	public function test_raster_images_are_avif_or_webp() {
		// Paths under assets/ that browsers and phones demand in PNG or ICO. screenshot.png sits at the theme root, outside the scan.
		$allowed = array(
			'icons/apple-touch-icon.png', 'icons/site-icon-16.png', 'icons/site-icon-32.png', 'icons/site-icon-180.png',
			'icons/site-icon-192.png', 'icons/site-icon-512.png', 'icons/site-icon-maskable-512.png',
		);
		$root = dirname( __DIR__ );
		$it   = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root . '/assets', FilesystemIterator::SKIP_DOTS ) );
		$bad  = array();
		foreach ( $it as $f ) {
			$rel = str_replace( '\\', '/', substr( $f->getPathname(), strlen( $root . '/assets/' ) ) );
			if ( preg_match( '/\.(png|jpe?g|gif|bmp|tiff?)$/i', $rel ) && ! in_array( $rel, $allowed, true ) ) {
				$bad[] = $f->getPathname();
			}
		}
		$this->assertSame( array(), $bad, 'Raster files that are neither AVIF nor WebP.' );
	}

	/** Set the entry's terms: a map of taxonomy to slug. */
	private function terms( array $map ) {
		$terms = array();
		foreach ( $map as $taxonomy => $slug ) {
			$terms[ $taxonomy ] = array( (object) array( 'slug' => $slug, 'taxonomy' => $taxonomy ) );
		}
		$GLOBALS['murtadd_view']['terms'] = $terms;
	}

	public function test_banner_follows_the_category_then_the_topic() {
		$this->terms( array( 'murtadd_doubt_category' => 'scriptural' ) );
		$this->assertSame( 'banner-scriptural', murtadd_banner_key( 1 ) );
		$this->terms( array( 'murtadd_topic' => 'reason-and-faith' ) );
		$this->assertSame( 'banner-reason-and-faith', murtadd_banner_key( 1 ) );
		// Both present: the category wins, whatever the order they are listed in.
		$this->terms( array( 'murtadd_topic' => 'reason-and-faith', 'murtadd_doubt_category' => 'scriptural' ) );
		$this->assertSame( 'banner-scriptural', murtadd_banner_key( 1 ) );
		// A category with no banner of its own yields to the topic.
		$this->terms( array( 'murtadd_doubt_category' => 'no-such-category', 'murtadd_topic' => 'reason-and-faith' ) );
		$this->assertSame( 'banner-reason-and-faith', murtadd_banner_key( 1 ) );
	}

	public function test_banner_falls_back_to_the_default() {
		$this->terms( array( 'murtadd_topic' => 'no-such-topic' ) );
		$this->assertSame( 'banner-default', murtadd_banner_key( 1 ) );
		unset( $GLOBALS['murtadd_view']['terms'] );
		$this->assertSame( 'banner-default', murtadd_banner_key( 1 ) );
	}

	public function test_banner_markup_has_the_photo_and_its_credit() {
		$this->terms( array( 'murtadd_doubt_category' => 'identity' ) );
		ob_start();
		murtadd_the_banner( 1 );
		$html = ob_get_clean();
		$this->assertStringContainsString( '<figure class="murtadd-banner">', $html );
		$this->assertStringContainsString( 'banner-identity-1600.avif', $html );
		$this->assertStringContainsString( 'alt=""', $html );
		$this->assertStringContainsString( 'murtadd-banner__credit', $html );
		$this->assertStringContainsString( 'Basssant Meligy', $html );
		$this->assertStringNotContainsString( 'style=', $html );
	}

	public function test_banner_prints_nothing_when_photographs_are_off() {
		$GLOBALS['murtadd_options']['murtadd_content_display'] = array( 'show_photos' => 0 );
		ob_start();
		murtadd_the_banner( 1 );
		$this->assertSame( '', ob_get_clean() );
	}

	public function test_every_banner_is_four_to_one() {
		foreach ( murtadd_media_registry() as $key => $m ) {
			if ( 0 === strpos( $key, 'banner-' ) ) {
				$this->assertEqualsWithDelta( 4.0, $m['width'] / $m['height'], 0.001, $key );
			}
		}
	}
}
