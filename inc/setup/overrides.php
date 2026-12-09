<?php
/**
 * Customizer overrides.
 *
 * @package jaws
 */

/**
 * Remove Customizer sections the theme does not use.
 *
 * "Additional CSS" is removed so styles live in the repository. The static
 * front page can still be set under Settings → Reading.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 *
 * @return void
 */
function jaws_customize_register( $wp_customize ) {
	$wp_customize->remove_section( 'custom_css' );
	$wp_customize->remove_section( 'static_front_page' );
}
add_action( 'customize_register', 'jaws_customize_register', 9999 );
