<?php
/**
 * The template for displaying pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-page
 *
 * @package jaws
 */

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'components/content', 'page' );
endwhile;

get_footer();
