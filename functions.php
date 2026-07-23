<?php
/**
 * Elevate Business theme bootstrap.
 *
 * @package ElevateBusiness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ELEVATE_BUSINESS_VERSION', '2.0.0' );
define( 'ELEVATE_BUSINESS_PATH', get_template_directory() );
define( 'ELEVATE_BUSINESS_URI', get_template_directory_uri() );

require_once ELEVATE_BUSINESS_PATH . '/inc/customizer.php';
require_once ELEVATE_BUSINESS_PATH . '/inc/elementor.php';
require_once ELEVATE_BUSINESS_PATH . '/inc/performance.php';
require_once ELEVATE_BUSINESS_PATH . '/inc/template-tags.php';

/**
 * Configure theme features.
 */
function elevate_business_setup(): void {
	load_theme_textdomain( 'elevate-business', ELEVATE_BUSINESS_PATH . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 280, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_editor_style( 'style.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'elevate-business' ),
			'footer'  => __( 'Footer Navigation', 'elevate-business' ),
		)
	);

	register_block_pattern_category(
		'elevate-business',
		array( 'label' => __( 'Elevate Business', 'elevate-business' ) )
	);
}
add_action( 'after_setup_theme', 'elevate_business_setup' );

/**
 * Register widget areas.
 */
function elevate_business_widgets_init(): void {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'elevate-business' ),
			'id'            => 'sidebar-1',
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'elevate_business_widgets_init' );

/**
 * Load public assets.
 */
function elevate_business_enqueue_assets(): void {
	wp_enqueue_style( 'elevate-business', get_stylesheet_uri(), array(), ELEVATE_BUSINESS_VERSION );
	wp_enqueue_script(
		'elevate-navigation',
		ELEVATE_BUSINESS_URI . '/assets/js/navigation.js',
		array(),
		ELEVATE_BUSINESS_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'elevate_business_enqueue_assets' );

/**
 * Add presentation classes selected in the Customizer.
 *
 * @param string[] $classes Existing classes.
 * @return string[]
 */
function elevate_business_body_classes( array $classes ): array {
	if ( get_theme_mod( 'elevate_dark_mode', false ) ) {
		$classes[] = 'elevate-dark';
	}
	$classes[] = 'elevate-blog-' . sanitize_html_class( get_theme_mod( 'elevate_blog_layout', 'grid' ) );
	return $classes;
}
add_filter( 'body_class', 'elevate_business_body_classes' );

