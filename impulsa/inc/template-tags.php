<?php
/**
 * Funciones de ayuda para las plantillas.
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lee una opción del tema con su valor por defecto.
 *
 * @param string $key Clave.
 * @return mixed
 */
function impulsa_mod( $key ) {
	$defaults = impulsa_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( $key, $default );
}

/**
 * Convierte un textarea en líneas no vacías.
 *
 * @param string $text Texto.
 * @return array
 */
function impulsa_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Divide "a | b | c" en partes.
 *
 * @param string $line  Línea.
 * @param int    $count Número de partes.
 * @return array
 */
function impulsa_parts( $line, $count ) {
	$parts = array_map( 'trim', explode( '|', $line ) );
	return array_pad( $parts, $count, '' );
}

/**
 * Iconos SVG en línea.
 *
 * @param string $name Nombre.
 * @return string
 */
function impulsa_icon( $name ) {
	$paths = array(
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'chevron'   => '<path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'close'     => '<path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="9.5" r="2.5" fill="none" stroke="currentColor" stroke-width="2"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M3.5 6.5L12 13l8.5-6.5" fill="none" stroke="currentColor" stroke-width="2"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>',
		'linkedin'  => '<path fill="currentColor" d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3zM9.5 9.5h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.2c0-1.2 0-2.9-1.8-2.9s-2 1.4-2 2.8V21h-4z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/>',
		'facebook'  => '<path fill="currentColor" d="M14 8.5V6.8c0-.8.5-1 1-1h2.5V2h-3.4C10.6 2 10 4.6 10 6.3v2.2H7.5V12H10v10h4V12h3l.5-3.5z"/>',
		'x'         => '<path fill="currentColor" d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.3L5.3 21H2.2l7.2-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/>',
		'youtube'   => '<path fill="currentColor" d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12c0 1.3.1 2.6.4 3.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1c.3-1.2.4-2.5.4-3.8s-.1-2.6-.4-3.8zM10 15V9l5.2 3z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Logo o título del sitio.
 *
 * @param string $tag Etiqueta envolvente para el título.
 */
function impulsa_brand( $tag = 'p' ) {
	if ( function_exists( 'has_custom_logo' ) && has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<%1$s class="site-title"><a href="%2$s" rel="home">%3$s<span class="site-title__mark" aria-hidden="true"></span></a></%1$s>',
		tag_escape( $tag ),
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Menú principal de ejemplo si todavía no se ha asignado uno.
 */
function impulsa_primary_fallback() {
	$items = array(
		__( 'Servicios', 'impulsa' ) => array( __( 'Edificaciones', 'impulsa' ), __( 'Obras viales', 'impulsa' ), __( 'Saneamiento', 'impulsa' ), __( 'Estructuras', 'impulsa' ), __( 'Expedientes técnicos', 'impulsa' ), __( 'Supervisión de obra', 'impulsa' ) ),
		__( 'Proyectos', 'impulsa' ) => array(),
		__( 'Nosotros', 'impulsa' )  => array(),
		__( 'Blog', 'impulsa' )      => array(),
		__( 'Contacto', 'impulsa' )  => array(),
	);
	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $label => $children ) {
		$url = '#';
		if ( __( 'Proyectos', 'impulsa' ) === $label && function_exists( 'get_post_type_archive_link' ) ) {
			$url = get_post_type_archive_link( 'proyecto' );
		} elseif ( __( 'Contacto', 'impulsa' ) === $label ) {
			$url = '#contacto';
		}
		echo '<li class="menu-item' . ( $children ? ' menu-item-has-children' : '' ) . '"><a href="' . esc_url( $url ? $url : '#' ) . '">' . esc_html( $label ) . '</a>';
		if ( $children ) {
			echo '<ul class="sub-menu">';
			foreach ( $children as $child ) {
				echo '<li class="menu-item"><a href="#">' . esc_html( $child ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Columna de menú del pie con enlaces de ejemplo si no hay menú asignado.
 *
 * @param string $location Ubicación.
 * @param string $title    Título por defecto.
 * @param array  $demo     Enlaces de ejemplo.
 */
function impulsa_footer_menu( $location, $title, $demo ) {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations[ $location ] ) ) {
		$menu = wp_get_nav_menu_object( $locations[ $location ] );
		if ( $menu ) {
			$title = $menu->name;
		}
	}
	echo '<div class="footer-col"><h2>' . esc_html( $title ) . '</h2>';
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'depth'          => 1,
			)
		);
	} else {
		echo '<ul>';
		foreach ( $demo as $label ) {
			echo '<li><a href="#">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}
	echo '</div>';
}

/**
 * Fecha y autor de una entrada.
 */
function impulsa_posted_on() {
	printf(
		'<span class="meta"><time datetime="%1$s">%2$s</time>, %3$s %4$s</span>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html__( 'por', 'impulsa' ),
		esc_html( get_the_author() )
	);
}

/**
 * Iniciales de un nombre.
 *
 * @param string $name Nombre.
 * @return string
 */
function impulsa_initials( $name ) {
	$words    = preg_split( '/\s+/', trim( $name ) );
	$initials = '';
	foreach ( array_slice( $words, 0, 2 ) as $word ) {
		$initials .= function_exists( 'mb_substr' ) ? mb_substr( $word, 0, 1 ) : substr( $word, 0, 1 );
	}
	return strtoupper( $initials );
}

/**
 * Tipos de obra para el dibujo de relleno de los proyectos sin imagen.
 *
 * @return array
 */
function impulsa_work_types() {
	return array(
		'edificacion' => __( 'Edificación', 'impulsa' ),
		'puente'      => __( 'Puente', 'impulsa' ),
		'vial'        => __( 'Obra vial', 'impulsa' ),
		'saneamiento' => __( 'Saneamiento / reservorio', 'impulsa' ),
	);
}

/**
 * Índice de dibujo según el tipo de obra del proyecto.
 *
 * @param int $post_id  ID del proyecto.
 * @param int $fallback Índice si no hay tipo.
 * @return int
 */
function impulsa_art_index( $post_id, $fallback = 0 ) {
	$type = get_post_meta( $post_id, '_impulsa_type', true );
	$keys = array_keys( impulsa_work_types() );
	$pos  = array_search( $type, $keys, true );
	return false === $pos ? (int) $fallback : (int) $pos;
}

/**
 * Dibujo lineal de relleno (estilo plano) para proyectos sin imagen destacada.
 *
 * 0 edificación, 1 puente, 2 obra vial, 3 reservorio.
 *
 * @param int $seed Variación.
 * @return string
 */
function impulsa_case_art( $seed = 0 ) {
	$drawings = array(
		// Edificación: pórtico de 4 niveles.
		'<path d="M40 262H360"/><path class="b" d="M110 262V70M190 262V70M270 262V70"/><path class="b" d="M100 214H280M100 166H280M100 118H280M100 70H280"/><path d="M290 262V70M290 70h40M290 262h40M310 70v192"/><path class="t" d="M50 262l-10 10M80 262l-10 10M320 262l-10 10M350 262l-10 10"/>',
		// Puente en arco.
		'<path d="M20 160H380"/><path class="b" d="M60 160Q200 30 340 160"/><path d="M95 160V122M130 160V95M165 160V80M200 160V75M235 160V80M270 160V95M305 160V122"/><path class="b" d="M60 160V250M340 160V250M40 250h40M320 250h40"/><path class="t" d="M80 220q60 18 120 0t120 0"/>',
		// Obra vial en perspectiva.
		'<path d="M20 120H380"/><path class="b" d="M60 280L190 120M340 280L210 120"/><path class="d" d="M200 280V250M200 232V208M200 192V174M200 162V150M200 142V134M200 128V124"/><path d="M30 280L176 136M370 280L224 136"/><path class="t" d="M300 120V96h44v24M322 96V86"/>',
		// Reservorio elevado.
		'<path d="M40 268H360"/><path class="b" d="M150 110h100v60H150zM150 110Q200 80 250 110"/><path class="b" d="M160 170L140 268M240 170L260 268"/><path d="M152 210h96M146 240h108M160 170l88 70M240 170l-88 70"/><path class="t" d="M260 140h70v128"/>',
	);
	$svg  = '<svg class="case__art" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">';
	$svg .= '<g fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round">' . $drawings[ absint( $seed ) % count( $drawings ) ] . '</g>';
	$svg .= '</svg>';
	return $svg;
}
