<?php
/**
 * Single Journal post (a standard post; inc/seed-journal.php).
 *
 * @package murtadd
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'murtadd-blog-post' ); ?>>
		<?php murtadd_the_banner(); ?>
		<header class="murtadd-entry-header">
			<?php murtadd_breadcrumbs(); ?>
			<?php if ( 'post' === get_post_type() ) : ?>
				<a class="murtadd-back" href="<?php echo esc_url( murtadd_journal_url() ); ?>">← <?php esc_html_e( 'Back to the Journal', 'murtadd' ); ?></a>
			<?php elseif ( get_post_type_archive_link( get_post_type() ) ) : ?>
				<a class="murtadd-back" href="<?php echo esc_url( get_post_type_archive_link( get_post_type() ) ); ?>">← <?php esc_html_e( 'Back to Guides', 'murtadd' ); ?></a>
			<?php endif; ?>
			<?php if ( 'post' === get_post_type() ) : ?>
				<?php murtadd_article_meta_row(); ?>
			<?php else : ?>
				<div class="murtadd-meta-row murtadd-journal-dateline">
					<span><?php echo esc_html( get_the_date() ); ?></span>
					<span>·</span>
					<span><?php echo esc_html( murtadd_read_time( get_the_content() ) ); ?></span>
				</div>
			<?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<?php
			if ( 'post' === get_post_type() ) {
				murtadd_article_dek();
			}
			?>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="murtadd-featured"><?php the_post_thumbnail( 'large' ); ?></figure>
		<?php endif; ?>

		<?php
		// The Journal post page (inc/article.php): "In short" and the contents before the text.
		if ( 'post' === get_post_type() ) {
			echo murtadd_article_answer_box() . murtadd_article_contents(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		}
		?>

		<div class="murtadd-blog-body murtadd-dropcap">
			<?php the_content(); ?>
		</div>

		<?php
		$murtadd_topics = get_the_terms( get_the_ID(), 'murtadd_topic' );
		if ( $murtadd_topics && ! is_wp_error( $murtadd_topics ) ) :
			?>
			<div class="murtadd-chips">
				<?php foreach ( $murtadd_topics as $murtadd_topic ) : ?>
					<a class="murtadd-chip" href="<?php echo esc_url( get_term_link( $murtadd_topic ) ); ?>"><?php echo esc_html( $murtadd_topic->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php
		// Sources, then the next step and related posts after the text.
		if ( 'post' === get_post_type() ) {
			murtadd_article_sources_panel();
			echo murtadd_article_next_step( 'end' ) . murtadd_article_related(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		}
		?>

		<?php murtadd_the_citation(); ?>
	</article>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
	<?php
endwhile;

get_footer();
