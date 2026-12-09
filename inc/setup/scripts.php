<?php
/**
 * Enqueue scripts and styles.
 *
 * Entry points (see webpack.config.js):
 * - index:    front-end CSS/JS, also loaded in the editor canvas via add_editor_style().
 * - critical: small above-the-fold CSS inlined in <head>.
 * - editor:   block editor only (block styles, variations, filters).
 * - admin:    wp-admin CSS.
 *
 * Versions come from the *.asset.php files webpack generates, which are
 * content hashes: URLs only change when the file contents change.
 *
 * @package jaws
 */

/**
 * Enqueue front-end assets.
 *
 * @return void
 */
function jaws_enqueue_assets() {
	$critical_css = get_theme_file_path( is_rtl() ? 'build/critical-rtl.css' : 'build/critical.css' );

	if ( is_readable( $critical_css ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		$css = trim( file_get_contents( $critical_css ) );

		if ( '' !== $css ) {
			wp_register_style( 'jaws-critical', false, [], null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Inline only.
			wp_enqueue_style( 'jaws-critical' );
			wp_add_inline_style( 'jaws-critical', $css );
		}
	}

	$asset = jaws_get_asset_data( 'index' );

	if ( jaws_build_file_exists( 'index.css' ) ) {
		wp_enqueue_style( 'jaws-styles', get_theme_file_uri( 'build/index.css' ), [], $asset['version'] );
		wp_style_add_data( 'jaws-styles', 'rtl', 'replace' );
	}

	if ( jaws_build_file_exists( 'index.js' ) ) {
		wp_enqueue_script(
			'jaws-scripts',
			get_theme_file_uri( 'build/index.js' ),
			$asset['dependencies'],
			$asset['version'],
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'jaws_enqueue_assets' );

/**
 * Enqueue block editor assets (outside the editor canvas).
 *
 * @return void
 */
function jaws_enqueue_block_editor_assets() {
	if ( ! jaws_build_file_exists( 'editor.js' ) ) {
		return;
	}

	$asset = jaws_get_asset_data( 'editor' );

	wp_enqueue_script(
		'jaws-editor',
		get_theme_file_uri( 'build/editor.js' ),
		$asset['dependencies'],
		$asset['version'],
		true
	);

	wp_set_script_translations( 'jaws-editor', 'jaws', get_template_directory() . '/languages' );
}
add_action( 'enqueue_block_editor_assets', 'jaws_enqueue_block_editor_assets' );

/**
 * Enqueue wp-admin styles.
 *
 * @return void
 */
function jaws_enqueue_admin_assets() {
	if ( ! jaws_build_file_exists( 'admin.css' ) ) {
		return;
	}

	$asset = jaws_get_asset_data( 'admin' );

	wp_enqueue_style( 'jaws-admin-styles', get_theme_file_uri( 'build/admin.css' ), [], $asset['version'] );
	wp_style_add_data( 'jaws-admin-styles', 'rtl', 'replace' );
}
add_action( 'admin_enqueue_scripts', 'jaws_enqueue_admin_assets' );

/**
 * Remove core block styles the theme replaces with its own.
 *
 * @return void
 */
function jaws_dequeue_core_block_styles() {
	foreach ( [ 'heading', 'paragraph', 'table', 'list' ] as $block ) {
		wp_deregister_style( 'wp-block-' . $block );
	}
}
add_action( 'wp_enqueue_scripts', 'jaws_dequeue_core_block_styles' );
