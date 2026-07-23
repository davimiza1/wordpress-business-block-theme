<?php
/**
 * Blog card.
 *
 * @package ElevateBusiness
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'elevate-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a><?php endif; ?>
	<div class="entry-meta"><?php elevate_business_posted_on(); ?></div>
	<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<?php the_excerpt(); ?>
</article>

