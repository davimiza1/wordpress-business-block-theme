<?php
/**
 * Comments.
 *
 * @package ElevateBusiness
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2><?php comments_number( __( 'No responses', 'elevate-business' ), __( 'One response', 'elevate-business' ), __( '% responses', 'elevate-business' ) ); ?></h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>

