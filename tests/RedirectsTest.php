<?php
/**
 * Every 301 goes through Rank Math; with it off the theme sends none.
 *
 * @package Murtadd\Tests
 */

// Run from the command line only (phpdbg included): on a web server this file does nothing.
if ( ! in_array( PHP_SAPI, array( 'cli', 'phpdbg' ), true ) ) {
	exit;
}

use PHPUnit\Framework\TestCase;

final class RedirectsTest extends TestCase {

	public function test_without_rank_math_nothing_is_sent() {
		$this->assertFalse( defined( 'RANK_MATH_VERSION' ) );
		$this->assertFalse( murtadd_redirections_active() );
		$this->assertFalse( murtadd_permanent_redirect( 'https://murtadd.org/somewhere/', '/old/' ), 'No redirect and no exit: the request carries on.' );
	}

	/** A redirect call whose status is anything but a literal 302 (or none). */
	private const NOT_302 = '/(?:wp_redirect|wp_safe_redirect)\([^;]*,\s*+(?!302\s*\))[^,;()]+\)\s*;/';

	public function test_no_module_sends_a_301_of_its_own() {
		$root = dirname( __DIR__ );
		foreach ( array_merge( glob( $root . '/inc/*.php' ), glob( $root . '/*.php' ) ) as $file ) {
			if ( basename( $file ) === 'redirects.php' ) {
				continue;
			}
			$this->assertDoesNotMatchRegularExpression( self::NOT_302, (string) file_get_contents( $file ), basename( $file ) . ': a status other than a literal 302.' );
		}
	}

	public function test_the_gate_is_the_only_sender() {
		$src = (string) file_get_contents( dirname( __DIR__ ) . '/inc/redirects.php' );
		$this->assertSame( 1, preg_match_all( '/\bwp_(?:safe_)?redirect\(/', $src ), 'One redirect call in the gate, and it is the 301.' );
		$this->assertSame( 1, substr_count( $src, 'wp_safe_redirect( $url, 301 )' ) );
		$this->assertStringContainsString( "'redirects'", (string) file_get_contents( dirname( __DIR__ ) . '/functions.php' ) );
	}
}
