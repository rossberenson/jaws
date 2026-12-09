<?php
/**
 * The template for displaying single posts.
 *
 * Looks for components/content-single-{post-type}.php before falling back to
 * components/content-single.php.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package jaws
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'components/content-single', get_post_type() );

	the_post_navigation(
		[
			'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'jaws' ) . '</span> <span class="nav-title">%title</span>',
			'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'jaws' ) . '</span> <span class="nav-title">%title</span>',
		]
	);
endwhile;

get_footer();
