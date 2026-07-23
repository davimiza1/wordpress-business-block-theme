<?php
/**
 * Archive.
 *
 * @package ElevateBusiness
 */

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) {
	get_footer();
	return;
}
?>
<div class="elevate-container elevate-content-area">
	<header class="entry-header">
		<?php the_archive_title( '<h1 class="entry-title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="elevate-post-grid">
			<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : get_template_part( 'template-parts/content', 'none' ); endif; ?>
</div>
<?php
get_footer();

