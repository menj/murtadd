<?php
/**
 * Permanent redirects: Rank Math sends them, or nobody does.
 *
 * Owner's rule (2026-12-17): every 301 goes through Rank Math. With Rank Math
 * off, or its Redirections module off, the theme sends no 301. WordPress
 * core's own canonical redirects are the only exception, and they are core's.
 *
 * Every module that once sent its own 301 now calls
 * murtadd_permanent_redirect(). It returns false when Rank Math is not there to
 * own the redirect, and the caller then lets the request carry on (a 404 stays
 * a 404, a page stays a page). The temporary 302 for a pending rename and the
 * admin screens' own redirects are not permanent redirects and are not gated.
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether Rank Math is active with its Redirections module on.
 *
 * @return bool
 */
function murtadd_redirections_active() {
	if ( ! murtadd_rank_math_active() ) {
		return false;
	}
	if ( class_exists( '\RankMath\Helper' ) && method_exists( '\RankMath\Helper', 'is_module_active' ) ) {
		return (bool) \RankMath\Helper::is_module_active( 'redirections' );
	}
	return false; // Fail closed: without Rank Math's own check the theme sends nothing.
}

/**
 * Keep the redirect in Rank Math's own list, so Rank Math serves it from the
 * next request on and the owner sees it under Rank Math > Redirections.
 * Quiet when Rank Math's API is not as expected.
 *
 * @param string $from Request path, with its leading slash.
 * @param string $to   Target URL.
 */
function murtadd_redirections_remember( $from, $to ) {
	$from = trim( (string) $from, '/' );
	if ( '' === $from || ! class_exists( '\RankMath\Redirections\Redirection' ) ) {
		return;
	}
	try {
		if ( class_exists( '\RankMath\Redirections\DB' ) && method_exists( '\RankMath\Redirections\DB', 'match_redirections_source' ) && \RankMath\Redirections\DB::match_redirections_source( $from ) ) {
			return;
		}
		\RankMath\Redirections\Redirection::from(
			array(
				'url_to'      => $to,
				'header_code' => 301,
				'sources'     => array( array( 'pattern' => $from, 'comparison' => 'exact' ) ),
			)
		)->save();
	} catch ( \Throwable $e ) {
		return;
	}
}

/**
 * Send a 301 through Rank Math, or do nothing.
 *
 * @param string $url  Where to send the visitor.
 * @param string $from  Request path to remember in Rank Math; empty to skip it.
 * @param string $store Target to remember when it differs from $url, such as the bare address when $url carries the visitor's query.
 * @return bool False when Rank Math does not own redirects here; the caller carries on.
 */
function murtadd_permanent_redirect( $url, $from = '', $store = '' ) {
	if ( ! $url || ! murtadd_redirections_active() ) {
		return false;
	}
	if ( '' !== $from ) {
		murtadd_redirections_remember( $from, '' !== $store ? $store : $url );
	}
	wp_safe_redirect( $url, 301 );
	exit;
}
