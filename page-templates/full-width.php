<?php
/**
 * Template Name: Elevate Full Width
 * Template Post Type: page
 *
 * @package ElevateBusiness
 */

get_header();
while ( have_posts() ) {
	the_post();
	the_content();
}
get_footer();

