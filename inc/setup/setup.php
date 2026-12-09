<?php
/**
 * Theme setup.
 *
 * @package jaws
 */

/**
 * Set up theme defaults and register support for WordPress features.
 *
 * @return void
 */
function jaws_setup() {
	// Translations: wp.org language packs load automatically; this loads /languages for custom ones.
	load_theme_textdomain( 'jaws', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'image-crop', 1920, 1080, false );

	add_theme_support(
		'custom-logo',
		[
			'height'      => 120,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Menu', 'jaws' ),
			'footer'  => esc_html__( 'Footer Menu', 'jaws' ),
		]
	);

	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		]
	);

	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );

	// Load the front-end stylesheet into the block editor canvas.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'build/index.css' );
}
add_action( 'after_setup_theme', 'jaws_setup' );

/**
 * Set the content width used for embeds and image `sizes`.
 * Keep in sync with settings.layout.contentSize in theme.json.
 *
 * @return void
 */
function jaws_content_width() {
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Core global.
	$GLOBALS['content_width'] = 1142;
}
add_action( 'after_setup_theme', 'jaws_content_width', 0 );
