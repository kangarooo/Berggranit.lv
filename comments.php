<?php
/**
 * Comments.
 *
 * @package Berggranit
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title">
			<?php
			$count = get_comments_number();
			printf(
				esc_html( _n( '%s komentārs', '%s komentāri', $count, 'berggranit' ) ),
				esc_html( number_format_i18n( $count ) )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size'=> 48,
			) );
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'          => __( 'Rakstīt komentāru', 'berggranit' ),
		'class_submit'         => 'button button--primary',
		'comment_notes_before' => '',
	) );
	?>
</div>
