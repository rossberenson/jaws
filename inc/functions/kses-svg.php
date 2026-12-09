<?php
/**
 * SVG sanitizing.
 *
 * @package jaws
 */

/**
 * Sanitize SVG markup, allowing common presentational SVG elements and
 * attributes but no scripts, event handlers or foreign objects.
 *
 * @param string $svg SVG markup.
 *
 * @return string Sanitized markup.
 */
function jaws_kses_svg( $svg ) {
	$common = [
		'class'             => true,
		'id'                => true,
		'fill'              => true,
		'fill-rule'         => true,
		'clip-rule'         => true,
		'stroke'            => true,
		'stroke-width'      => true,
		'stroke-linecap'    => true,
		'stroke-linejoin'   => true,
		'stroke-miterlimit' => true,
		'opacity'           => true,
		'transform'         => true,
		'color'             => true,
		'style'             => true,
	];

	$allowed = [
		'svg'      => $common + [
			'xmlns'               => true,
			'xmlns:xlink'         => true,
			'width'               => true,
			'height'              => true,
			'viewbox'             => true, // Must be lower case.
			'preserveaspectratio' => true,
			'role'                => true,
			'aria-hidden'         => true,
			'aria-label'          => true,
			'aria-labelledby'     => true,
			'focusable'           => true,
		],
		'g'        => $common,
		'defs'     => [],
		'symbol'   => $common + [ 'viewbox' => true ],
		'title'    => [ 'id' => true ],
		'desc'     => [ 'id' => true ],
		'use'      => [
			'href'       => true,
			'xlink:href' => true,
		],
		'path'     => $common + [ 'd' => true ],
		'circle'   => $common + [
			'cx' => true,
			'cy' => true,
			'r'  => true,
		],
		'ellipse'  => $common + [
			'cx' => true,
			'cy' => true,
			'rx' => true,
			'ry' => true,
		],
		'rect'     => $common + [
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
			'ry'     => true,
		],
		'line'     => $common + [
			'x1' => true,
			'y1' => true,
			'x2' => true,
			'y2' => true,
		],
		'polyline' => $common + [ 'points' => true ],
		'polygon'  => $common + [ 'points' => true ],
	];

	$protocols = array_merge( wp_allowed_protocols(), [ 'data' ] );

	return wp_kses( $svg, $allowed, $protocols );
}
