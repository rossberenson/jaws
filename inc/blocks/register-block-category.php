<?php
/**
 * Register the theme's block categories.
 *
 * @package jaws
 */

/**
 * Add the theme's block categories, used by the "category" key in block.json.
 *
 * @param array[] $categories Registered categories.
 *
 * @return array[] Categories.
 */
function jaws_register_block_categories( $categories ) {
	$existing = wp_list_pluck( $categories, 'slug' );

	$theme_categories = [
		[
			'slug'  => 'jaws-page-headers',
			'title' => __( 'Page Headers', 'jaws' ),
		],
		[
			'slug'  => 'jaws-sections',
			'title' => __( 'Sections', 'jaws' ),
		],
		[
			'slug'  => 'jaws-components',
			'title' => __( 'Components', 'jaws' ),
		],
	];

	foreach ( $theme_categories as $category ) {
		if ( ! in_array( $category['slug'], $existing, true ) ) {
			$categories[] = $category;
		}
	}

	return $categories;
}
add_filter( 'block_categories_all', 'jaws_register_block_categories' );
