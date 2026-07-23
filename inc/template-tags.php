<?php
/**
 * Reusable template functions.
 *
 * @package ElevateBusiness
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function elevate_business_posted_on(): void {
	printf(
		'<span class="posted-on">%s</span>',
		esc_html( get_the_date() )
	);
}

function elevate_business_posted_by(): void {
	printf(
		'<span class="byline">%s <a href="%s">%s</a></span>',
		esc_html__( 'By', 'elevate-business' ),
		esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

/**
 * Detect whether Elementor built the current document.
 */
function elevate_business_is_elementor_page(): bool {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$document = \Elementor\Plugin::$instance->documents->get( get_the_ID() );
	return $document && $document->is_built_with_elementor();
}

