<?php
/**
 * Single post.
 *
 * @package ElevateBusiness
 */

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	return;
}
?>
<div class="elevate-container elevate-content-area">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="entry-header">
				<h1 class="entry-title"><?php the_title(); ?></h1>
				<div class="entry-meta"><?php elevate_business_posted_on(); ?><?php elevate_business_posted_by(); ?></div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?><div class="entry-thumbnail"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<footer class="entry-footer"><?php the_tags( '<p>', ' · ', '</p>' ); ?></footer>
		</article>
		<?php
		the_post_navigation();
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
	endwhile;
	?>
</div>
<?php
get_footer();

