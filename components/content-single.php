<?php
/**
 * Template part for displaying a single post.
 *
 * @package jaws
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--single' ); ?>>
	<header class="entry-header">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

		<?php if ( 'post' === get_post_type() ) : ?>
			<div class="entry-meta">
				<?php jaws_print_posted_on(); ?>
			</div>
		<?php endif; ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="entry-thumbnail">
			<?php the_post_thumbnail( 'large', [ 'fetchpriority' => 'high' ] ); ?>
		</figure>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			[
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Post pages', 'jaws' ) . '">',
				'after'  => '</nav>',
			]
		);
		?>
	</div>

	<?php if ( has_category() || has_tag() ) : ?>
		<footer class="entry-footer">
			<?php
			the_category( ', ' );
			the_tags( '<p class="entry-tags">' . esc_html__( 'Tags:', 'jaws' ) . ' ', ', ', '</p>' );
			?>
		</footer>
	<?php endif; ?>
</article>
