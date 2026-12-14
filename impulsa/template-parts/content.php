<?php
/**
 * Tarjeta de entrada en listados.
 *
 * @package Impulsa
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'impulsa-card', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php endif; ?>
	<?php if ( 'post' === get_post_type() ) : ?>
		<?php impulsa_posted_on(); ?>
	<?php endif; ?>
	<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
</article>
