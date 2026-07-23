<?php
/**
 * Elementor compatibility.
 *
 * @package ElevateBusiness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all Elementor Pro theme-builder locations.
 *
 * @param object $manager Elementor location manager.
 */
function elevate_business_register_elementor_locations( $manager ): void {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'elevate_business_register_elementor_locations' );

/**
 * Declare Elementor feature support.
 */
function elevate_business_elementor_support(): void {
	add_theme_support( 'elementor' );
	add_theme_support( 'elementor-pro' );
}
add_action( 'after_setup_theme', 'elevate_business_elementor_support' );

/**
 * Make theme width available to Elementor containers.
 *
 * @param mixed $value Existing option.
 * @return mixed
 */
function elevate_business_elementor_content_width( $value ) {
	if ( empty( $value ) ) {
		return absint( get_theme_mod( 'elevate_container_width', 1180 ) );
	}
	return $value;
}
add_filter( 'pre_option_elementor_container_width', 'elevate_business_elementor_content_width' );

