<?php
/**
 * Blog index.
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
		<h1 class="entry-title"><?php echo esc_html( single_post_title( '', false ) ?: __( 'Latest insights', 'elevate-business' ) ); ?></h1>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="elevate-post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</div>
<?php
get_footer();

