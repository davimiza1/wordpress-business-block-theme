<?php
/**
 * Plugin Name: Elevate Core
 * Description: Portable services, portfolio, and testimonial content for Elevate Business, including an Elementor content-grid widget.
 * Version: 1.0.0
 * Author: Muhammad Dawood
 * Author URI: https://github.com/davimiza1
 * License: GPL-2.0-or-later
 * Text Domain: elevate-core
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ELEVATE_CORE_VERSION', '1.0.0' );
define( 'ELEVATE_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once ELEVATE_CORE_PATH . 'includes/class-elevate-core-post-types.php';

add_action(
	'plugins_loaded',
	static function (): void {
		( new Elevate_Core_Post_Types() )->hooks();
	}
);

/**
 * Load Elementor integration only when Elementor is available.
 */
function elevate_core_elementor_init(): void {
	require_once ELEVATE_CORE_PATH . 'includes/class-elevate-core-widget.php';
}
add_action( 'elementor/init', 'elevate_core_elementor_init' );

/**
 * Register the portfolio widget.
 *
 * @param \Elementor\Widgets_Manager $manager Elementor widget manager.
 */
function elevate_core_register_widgets( $manager ): void {
	if ( class_exists( 'Elevate_Core_Widget' ) ) {
		$manager->register( new Elevate_Core_Widget() );
	}
}
add_action( 'elementor/widgets/register', 'elevate_core_register_widgets' );

/**
 * Load portable grid styles.
 */
function elevate_core_assets(): void {
	wp_enqueue_style(
		'elevate-core',
		plugins_url( 'assets.css', __FILE__ ),
		array(),
		ELEVATE_CORE_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'elevate_core_assets' );

register_activation_hook(
	__FILE__,
	static function (): void {
		( new Elevate_Core_Post_Types() )->register();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
