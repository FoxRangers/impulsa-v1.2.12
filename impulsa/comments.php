<?php
/**
 * Comentarios.
 *
 * @package Impulsa
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2>
			<?php
			/* translators: %s: número de comentarios. */
			printf( esc_html( _n( '%s comentario', '%s comentarios', get_comments_number(), 'impulsa' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p><?php esc_html_e( 'Los comentarios están cerrados.', 'impulsa' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
