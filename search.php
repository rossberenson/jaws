<?php
/**
 * The template for displaying search results.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package jaws
 */

get_header();
?>

<div class="content-area">
	<header class="page-header">
		<h1 class="page-title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Search results for: %s', 'jaws' ),
				'<span>' . esc_html( get_search_query( false ) ) . '</span>'
			);
			?>
		</h1>
		<?php get_search_form(); ?>
	</header>

	<?php get_template_part( 'components/loop', null, [ 'context' => 'search' ] ); ?>
</div>

<?php
get_footer();
