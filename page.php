<?php
/**
 * Standard page.
 *
 * @package ElevateBusiness
 */

get_header();
?>
<div class="<?php echo elevate_business_is_elementor_page() ? 'elevate-elementor-content' : 'elevate-container elevate-content-area'; ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( ! elevate_business_is_elementor_page() ) {
			?>
			<header class="entry-header"><h1 class="entry-title"><?php the_title(); ?></h1></header>
			<?php
		}
		the_content();
		wp_link_pages();
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();

