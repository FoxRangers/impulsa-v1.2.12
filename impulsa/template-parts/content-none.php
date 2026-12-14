<?php
/**
 * Sin resultados.
 *
 * @package Impulsa
 */

?>
<section class="no-results">
	<?php if ( is_search() ) : ?>
		<h2><?php esc_html_e( 'No hay resultados para esa búsqueda', 'impulsa' ); ?></h2>
		<p><?php esc_html_e( 'Prueba con otras palabras o con un término más general.', 'impulsa' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<h2><?php esc_html_e( 'Todavía no hay publicaciones', 'impulsa' ); ?></h2>
		<?php if ( current_user_can( 'publish_posts' ) ) : ?>
			<p><a class="btn btn--primary" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Escribir la primera entrada', 'impulsa' ); ?></a></p>
		<?php endif; ?>
	<?php endif; ?>
</section>
