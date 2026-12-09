<?php
/**
 * Template part for displaying a message when no posts are found.
 *
 * @package jaws
 */

?>
<section class="no-results not-found">
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Sorry, nothing matched your search terms. Please try again with different keywords.', 'jaws' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<h2 class="page-title"><?php esc_html_e( 'Nothing found', 'jaws' ); ?></h2>
		<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'jaws' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</section>
