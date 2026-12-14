<?php
/**
 * Template Name: Lienzo (sin cabecera de página)
 * Template Post Type: page, proyecto
 *
 * Solo cabecera y pie del sitio: ideal para páginas de servicio construidas con bloques.
 *
 * @package Impulsa
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'canvas' ); ?>>
		<?php the_content(); ?>
	</article>
	<?php
endwhile;

get_footer();
