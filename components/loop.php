<?php
/**
 * The post loop used by index.php, archive.php and search.php.
 *
 * Each post is rendered with components/content-{post-type}.php, falling back
 * to components/content.php. Search results use components/content-search.php.
 *
 * @package jaws
 *
 * @var array $args {
 *     Optional. Arguments passed to get_template_part().
 *
 *     @type string $context Set to 'search' on the search results template.
 * }
 */

$jaws_context = $args['context'] ?? '';

if ( have_posts() ) :
	?>
	<div class="post-list">
		<?php
		while ( have_posts() ) :
			the_post();

			if ( 'search' === $jaws_context ) {
				get_template_part( 'components/content', 'search' );
			} else {
				get_template_part( 'components/content', get_post_type() );
			}
		endwhile;
		?>
	</div>
	<?php
	jaws_print_numeric_pagination();
else :
	get_template_part( 'components/content', 'none' );
endif;
