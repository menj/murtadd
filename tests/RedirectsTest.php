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

	public function test_no_module_sends_a_301_of_its_own() {
		$root = dirname( __DIR__ );
		foreach ( glob( $root . '/inc/*.php' ) as $file ) {
			if ( basename( $file ) === 'redirects.php' ) {
				continue;
			}
			$this->assertDoesNotMatchRegularExpression( '/(wp_redirect|wp_safe_redirect)\([^;]*,\s*301\s*\)/', (string) file_get_contents( $file ), basename( $file ) );
		}
		foreach ( glob( $root . '/*.php' ) as $file ) {
			$this->assertDoesNotMatchRegularExpression( '/(wp_redirect|wp_safe_redirect)\([^;]*,\s*301\s*\)/', (string) file_get_contents( $file ), basename( $file ) );
		}
	}

	public function test_the_gate_is_the_only_sender() {
		$src = (string) file_get_contents( dirname( __DIR__ ) . '/inc/redirects.php' );
		$this->assertSame( 1, substr_count( $src, 'wp_safe_redirect( $url, 301 )' ) );
		$this->assertStringContainsString( "'redirects'", (string) file_get_contents( dirname( __DIR__ ) . '/functions.php' ) );
	}
}
