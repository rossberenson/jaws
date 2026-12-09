<?php
/**
 * Theme Settings options page: header and footer scripts.
 *
 * Requires ACF PRO. Adds an "Appearance → Theme Settings" page where
 * administrators can paste tracking/verification snippets that are printed in
 * <head> and before </body>.
 *
 * Security: these fields hold raw HTML and JavaScript by design, so they are
 * never escaped on output. Instead, only users with the `manage_options`
 * capability can open the page, and values are only saved for users who also
 * have `unfiltered_html` (not available to administrators on multisite or
 * when DISALLOW_UNFILTERED_HTML is set).
 *
 * @package jaws
 */

/**
 * Register the options page and its fields.
 *
 * @return void
 */
function jaws_register_theme_settings() {
	acf_add_options_page(
		[
			'page_title'  => __( 'Theme Settings', 'jaws' ),
			'menu_title'  => __( 'Theme Settings', 'jaws' ),
			'menu_slug'   => 'jaws-theme-settings',
			'parent_slug' => 'themes.php',
			'capability'  => 'manage_options',
			'redirect'    => false,
		]
	);

	acf_add_local_field_group(
		[
			'key'      => 'group_jaws_theme_settings',
			'title'    => __( 'Scripts', 'jaws' ),
			'fields'   => [
				[
					'key'          => 'field_jaws_header_scripts',
					'label'        => __( 'Header scripts', 'jaws' ),
					'name'         => 'header_scripts',
					'type'         => 'textarea',
					'instructions' => __( 'Printed unescaped before </head>. Only paste code from trusted sources.', 'jaws' ),
					'new_lines'    => '',
					'rows'         => 8,
				],
				[
					'key'          => 'field_jaws_footer_scripts',
					'label'        => __( 'Footer scripts', 'jaws' ),
					'name'         => 'footer_scripts',
					'type'         => 'textarea',
					'instructions' => __( 'Printed unescaped before </body>. Only paste code from trusted sources.', 'jaws' ),
					'new_lines'    => '',
					'rows'         => 8,
				],
			],
			'location' => [
				[
					[
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'jaws-theme-settings',
					],
				],
			],
		]
	);
}
add_action( 'acf/init', 'jaws_register_theme_settings' );

/**
 * Refuse to save raw script fields for users without unfiltered_html.
 *
 * @param mixed      $value   New value.
 * @param int|string $post_id ACF post ID.
 * @param array      $field   Field settings.
 *
 * @return mixed Value to save.
 */
function jaws_restrict_theme_script_fields( $value, $post_id, $field ) {
	if ( current_user_can( 'unfiltered_html' ) && current_user_can( 'manage_options' ) ) {
		return $value;
	}

	// Keep the stored value unchanged.
	return get_field( $field['name'], $post_id, false );
}
add_filter( 'acf/update_value/name=header_scripts', 'jaws_restrict_theme_script_fields', 10, 3 );
add_filter( 'acf/update_value/name=footer_scripts', 'jaws_restrict_theme_script_fields', 10, 3 );

/**
 * Print a raw script field from the Theme Settings page.
 *
 * @param string $field_name Field name.
 *
 * @return void
 */
function jaws_print_theme_script_field( $field_name ) {
	if ( ! function_exists( 'get_field' ) ) {
		return;
	}

	$scripts = get_field( $field_name, 'option', false );

	if ( is_string( $scripts ) && '' !== trim( $scripts ) ) {
		echo $scripts . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Intentionally raw; saving is restricted to users with unfiltered_html.
	}
}

add_action(
	'wp_head',
	static function () {
		jaws_print_theme_script_field( 'header_scripts' );
	},
	999
);

add_action(
	'wp_footer',
	static function () {
		jaws_print_theme_script_field( 'footer_scripts' );
	},
	999
);
