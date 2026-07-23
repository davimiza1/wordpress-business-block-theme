<?php
/**
 * Search results.
 *
 * @package ElevateBusiness
 */

get_header();
?>
<div class="elevate-container elevate-content-area">
	<header class="entry-header">
		<h1 class="entry-title"><?php printf( esc_html__( 'Search results for “%s”', 'elevate-business' ), esc_html( get_search_query() ) ); ?></h1>
		<?php get_search_form(); ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="elevate-post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; ?></div>
		<?php the_posts_pagination(); ?>
	<?php else : get_template_part( 'template-parts/content', 'none' ); endif; ?>
</div>
<?php
get_footer();

