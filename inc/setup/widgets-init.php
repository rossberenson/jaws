<?php
/**
 * Widget areas.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 *
 * @package jaws
 */

/**
 * Register widget areas. Display one with `dynamic_sidebar( 'sidebar-1' )`.
 *
 * @return void
 */
function jaws_widgets_init() {
	$sidebars = [
		'sidebar-1' => esc_html__( 'Sidebar 1', 'jaws' ),
	];

	foreach ( $sidebars as $sidebar_id => $sidebar_name ) {
		register_sidebar(
			[
				'name'          => $sidebar_name,
				'id'            => $sidebar_id,
				/* translators: %s: sidebar name. */
				'description'   => sprintf( esc_html__( 'Widget area for %s', 'jaws' ), $sidebar_name ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			]
		);
	}
}
add_action( 'widgets_init', 'jaws_widgets_init' );
