<?php
/**
 * The main template file.
 *
 * The most generic template in the hierarchy. It displays the blog posts index
 * (when home.php does not exist) and anything that no more specific template
 * handles.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package jaws
 */

get_header();
?>

<div class="content-area">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<header class="page-header">
			<h1 class="page-title"><?php single_post_title(); ?></h1>
		</header>
	<?php elseif ( is_home() ) : ?>
		<h1 class="screen-reader-text"><?php esc_html_e( 'Latest posts', 'jaws' ); ?></h1>
	<?php endif; ?>

	<?php get_template_part( 'components/loop' ); ?>
</div>

<?php
get_footer();
