<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#404-not-found
 *
 * @package jaws
 */

get_header();
?>

<section class="content-area error-404 not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Page not found', 'jaws' ); ?></h1>
	</header>

	<div class="page-content">
		<p><?php esc_html_e( 'Nothing was found at this location. Try a search or head back to the home page.', 'jaws' ); ?></p>
		<?php get_search_form(); ?>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the home page', 'jaws' ); ?></a></p>
	</div>
</section>

<?php
get_footer();
