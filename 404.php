<?php
/**
 * Not found.
 *
 * @package ElevateBusiness
 */

get_header();
?>
<div class="elevate-container elevate-content-area">
	<p class="elevate-eyebrow"><?php esc_html_e( 'Error 404', 'elevate-business' ); ?></p>
	<h1 class="entry-title"><?php esc_html_e( 'This page has moved on.', 'elevate-business' ); ?></h1>
	<p><?php esc_html_e( 'Try a search or return to the homepage.', 'elevate-business' ); ?></p>
	<?php get_search_form(); ?>
</div>
<?php
get_footer();

