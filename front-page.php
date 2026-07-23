<?php
/**
 * Front page.
 *
 * @package ElevateBusiness
 */

get_header();

if ( have_posts() ) {
	the_post();
	if ( elevate_business_is_elementor_page() || trim( (string) get_the_content() ) ) {
		the_content();
	} else {
		get_template_part( 'patterns/hero' );
		get_template_part( 'patterns/services' );
		get_template_part( 'patterns/results' );
		get_template_part( 'patterns/cta' );
	}
}

get_footer();

