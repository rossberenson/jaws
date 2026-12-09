<?php
/**
 * Template part for displaying page content in page.php.
 *
 * The page title is hidden visually on the front page so editors can build the
 * hero with blocks, but it remains available to assistive technology.
 *
 * @package jaws
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--page' ); ?>>
	<header class="entry-header<?php echo is_front_page() ? ' screen-reader-text' : ''; ?>">
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			[
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page sections', 'jaws' ) . '">',
				'after'  => '</nav>',
			]
		);
		?>
	</div>
</article>
