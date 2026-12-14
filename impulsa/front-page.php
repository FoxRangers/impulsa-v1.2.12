<?php
/**
 * Portada.
 *
 * Si la página de inicio está hecha con secciones (bloques "Impulsa"), se muestra tal cual:
 * cada sección se edita, se añade, se quita y se reordena desde el editor de esa página.
 * Si no, se usa la portada clásica que se configura en Apariencia › Personalizar › Opciones de Impulsa.
 *
 * @package Impulsa
 */

get_header();

if ( 'page' === get_option( 'show_on_front' ) && impulsa_has_sections( get_queried_object_id() ) ) :
	while ( have_posts() ) :
		the_post();
		echo '<div class="impulsa-page">';
		the_content();
		echo '</div>';
	endwhile;
else :
	impulsa_render_section( 'hero' );

	if ( impulsa_mod( 'services_show' ) ) {
		impulsa_render_section( 'servicios' );
	}
	if ( impulsa_mod( 'process_show' ) ) {
		impulsa_render_section( 'proceso' );
	}
	if ( impulsa_mod( 'cases_show' ) ) {
		impulsa_render_section( 'proyectos' );
	}
	if ( impulsa_mod( 'needs_show' ) ) {
		impulsa_render_section( 'necesidades' );
	}

	if ( 'page' === get_option( 'show_on_front' ) ) {
		while ( have_posts() ) {
			the_post();
			if ( '' !== trim( get_the_content() ) ) {
				echo '<section class="section"><div class="wrap"><div class="entry-content">';
				the_content();
				echo '</div></div></section>';
			}
		}
	}

	if ( impulsa_mod( 'quotes_show' ) ) {
		impulsa_render_section( 'testimonios' );
	}
	if ( impulsa_mod( 'clients_show' ) ) {
		impulsa_render_section( 'clientes' );
	}
	if ( impulsa_mod( 'career_show' ) ) {
		impulsa_render_section( 'empleo' );
	}
endif;

get_footer();
