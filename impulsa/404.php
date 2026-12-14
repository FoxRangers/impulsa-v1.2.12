<?php
/**
 * Página no encontrada.
 *
 * @package Impulsa
 */

get_header();
?>
<section class="section error-404">
	<div class="wrap">
		<p class="big" aria-hidden="true">404</p>
		<h1><?php esc_html_e( 'Esta página no existe', 'impulsa' ); ?></h1>
		<p class="lead measure"><?php esc_html_e( 'Puede que el enlace esté mal escrito o que la página se haya movido. Busca lo que necesitas o vuelve al inicio.', 'impulsa' ); ?></p>
		<div class="measure" style="margin-block:2rem"><?php get_search_form(); ?></div>
		<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ir al inicio', 'impulsa' ); ?></a>
	</div>
</section>
<?php
get_footer();
