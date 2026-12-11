<?php
/**
 * Card: doubt category tile (homepage grid).
 * Expects $args['term'] (WP_Term).
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

$murtadd_term = $args['term'] ?? null;
if ( ! $murtadd_term instanceof WP_Term ) {
	return;
}
?>
<a class="murtadd-category-card" href="<?php echo esc_url( get_term_link( $murtadd_term ) ); ?>">
	<?php
	$murtadd_card_photo = murtadd_photo( 'category-' . $murtadd_term->slug, array( 'decorative' => true, 'sizes' => '(max-width: 760px) 100vw, 480px' ) );
	if ( '' !== $murtadd_card_photo ) :
		?>
		<span class="murtadd-category-card__media"><?php echo $murtadd_card_photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in murtadd_photo(). ?></span>
	<?php endif; ?>
	<h3><?php echo esc_html( $murtadd_term->name ); ?></h3>
	<p><?php echo esc_html( $murtadd_term->description ); ?></p>
	<span class="murtadd-category-count">
		<?php
		/* translators: %d: number of responses */
		printf( esc_html( _n( '%d response', '%d responses', (int) $murtadd_term->count, 'murtadd' ) ), (int) $murtadd_term->count );
		?>
	</span>
</a>
