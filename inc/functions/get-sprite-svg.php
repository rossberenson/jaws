<?php
/**
 * Build SVG sprite markup.
 *
 * @package jaws
 */

/**
 * Return the markup for an icon from the SVG sprite.
 *
 * Icons are decorative (aria-hidden) unless a `title` is passed, in which case
 * the SVG is exposed as an image labelled by its title (and description).
 *
 * @param array $args {
 *     Icon arguments.
 *
 *     @type string     $icon         Required. Icon name (the SVG filename in src/images/icons without extension).
 *     @type string     $title        Optional. Accessible name. Omit for decorative icons.
 *     @type string     $desc         Optional. Accessible description. Requires $title.
 *     @type string     $color        Optional. Value for the `color` attribute.
 *     @type string|int $stroke-width Optional. Stroke width.
 *     @type string|int $height       Optional. Height.
 *     @type string|int $width        Optional. Width.
 * }
 *
 * @return string SVG markup, or an empty string when no icon is given.
 */
function jaws_get_sprite_svg( $args = [] ) {
	$args = wp_parse_args(
		$args,
		[
			'icon'         => '',
			'title'        => '',
			'desc'         => '',
			'color'        => '',
			'stroke-width' => '',
			'height'       => '',
			'width'        => '',
		]
	);

	$icon = sanitize_html_class( $args['icon'] );

	if ( '' === $icon ) {
		_doing_it_wrong( __FUNCTION__, esc_html__( 'An SVG icon name is required.', 'jaws' ), '1.0.0' );
		return '';
	}

	$attributes = [
		'class' => 'icon icon-' . $icon,
	];

	foreach ( [ 'color', 'stroke-width', 'height', 'width' ] as $key ) {
		if ( '' !== (string) $args[ $key ] ) {
			$attributes[ $key ] = $args[ $key ];
		}
	}

	$inner = '';

	if ( $args['title'] ) {
		$id         = wp_unique_id( 'icon-' . $icon . '-' );
		$labelledby = $id . '-title';
		$inner     .= '<title id="' . esc_attr( $id . '-title' ) . '">' . esc_html( $args['title'] ) . '</title>';

		if ( $args['desc'] ) {
			$labelledby .= ' ' . $id . '-desc';
			$inner      .= '<desc id="' . esc_attr( $id . '-desc' ) . '">' . esc_html( $args['desc'] ) . '</desc>';
		}

		$attributes['role']            = 'img';
		$attributes['aria-labelledby'] = $labelledby;
	} else {
		$attributes['aria-hidden'] = 'true';
		$attributes['focusable']   = 'false';
	}

	// The sprite is inlined on the front end; the editor/admin reference the file directly.
	$href = is_admin()
		? get_theme_file_uri( 'build/images/icons/sprite.svg' ) . '#' . $icon
		: '#' . $icon;

	$inner .= '<use href="' . esc_url( $href ) . '"></use>';

	return '<svg ' . jaws_get_attributes( $attributes ) . '>' . $inner . '</svg>';
}
