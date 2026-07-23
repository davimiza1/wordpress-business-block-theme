<?php
/**
 * Theme setup.
 *
 * @package ElevateBusiness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme stylesheet and pattern category.
 */
function elevate_business_setup(): void {
	add_editor_style( 'style.css' );
	register_block_pattern_category(
		'elevate-business',
		array( 'label' => __( 'Elevate Business', 'elevate-business' ) )
	);
}
add_action( 'after_setup_theme', 'elevate_business_setup' );

/**
 * Enqueue the front-end stylesheet.
 */
function elevate_business_enqueue_styles(): void {
	wp_enqueue_style(
		'elevate-business',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'elevate_business_enqueue_styles' );

