<?php
/**
 * Template part for displaying a search result.
 *
 * @package jaws
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--search' ); ?>>
	<header class="entry-header">
		<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
		<p class="entry-type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? '' ); ?></p>
	</header>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>
</article>
