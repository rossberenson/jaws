<?php
/**
 * Disable comments site-wide.
 *
 * @package jaws
 */

/**
 * Register the comment-disabling hooks.
 *
 * @return void
 */
function jaws_disable_comments() {
	add_filter( 'comments_open', '__return_false', 20 );
	add_filter( 'pings_open', '__return_false', 20 );
	add_filter( 'comments_array', '__return_empty_array', 10 );
	add_filter( 'get_comments_number', '__return_zero' );

	// Remove comment and trackback support from every post type.
	foreach ( get_post_types() as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}

	add_action(
		'admin_init',
		static function () {
			global $pagenow;

			if ( 'edit-comments.php' === $pagenow ) {
				wp_safe_redirect( admin_url() );
				exit;
			}

			remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
		}
	);

	add_action(
		'admin_menu',
		static function () {
			remove_menu_page( 'edit-comments.php' );
		}
	);

	add_action(
		'admin_bar_menu',
		static function ( $wp_admin_bar ) {
			$wp_admin_bar->remove_node( 'comments' );
		},
		100
	);
}
add_action( 'init', 'jaws_disable_comments', 100 );
