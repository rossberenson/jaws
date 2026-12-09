<?php
/**
 * Required and recommended plugins (TGM Plugin Activation).
 *
 * ACF PRO powers the ACF blocks and the Theme Settings page. Commercial
 * plugins (ACF PRO, ACF Extended PRO) cannot be installed from WordPress.org;
 * install them manually.
 *
 * @see http://tgmpluginactivation.com/configuration/
 *
 * @package jaws
 */

if ( ! is_admin() ) {
	return;
}

require_once __DIR__ . '/class-tgm-plugin-activation.php';

/**
 * Register the theme's plugins with TGMPA.
 *
 * @return void
 */
function jaws_register_required_plugins() {
	$plugins = [
		[
			'name'     => 'Advanced Custom Fields PRO',
			'slug'     => 'advanced-custom-fields-pro',
			'required' => true,
		],
		[
			'name' => 'Advanced Custom Fields: Extended PRO',
			'slug' => 'acf-extended-pro',
		],
		[
			'name' => 'All-in-One WP Migration',
			'slug' => 'all-in-one-wp-migration',
		],
		[
			'name'     => 'Crop-Thumbnails',
			'slug'     => 'crop-thumbnails',
			'required' => true,
		],
		[
			'name'     => 'EWWW Image Optimizer',
			'slug'     => 'ewww-image-optimizer',
			'required' => true,
		],
		[
			'name'     => 'Force Regenerate Thumbnails',
			'slug'     => 'force-regenerate-thumbnails',
			'required' => true,
		],
		[
			'name'     => 'Permalink Manager Lite',
			'slug'     => 'permalink-manager',
			'required' => true,
		],
		[
			'name'     => 'SVG Support',
			'slug'     => 'svg-support',
			'required' => true,
		],
	];

	$config = [
		'id'           => 'jaws',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => false,
		'message'      => '',
	];

	tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'jaws_register_required_plugins' );
