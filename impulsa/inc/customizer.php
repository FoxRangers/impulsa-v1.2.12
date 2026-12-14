<?php
/**
 * Opciones en Apariencia › Personalizar.
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanea una casilla.
 *
 * @param mixed $value Valor.
 * @return bool
 */
function impulsa_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Opciones de «Abrir en una pestaña nueva».
 *
 * @return array
 */
function impulsa_new_tab_choices() {
	return array(
		'all'     => __( 'Todos los enlaces (menú incluido)', 'impulsa' ),
		'content' => __( 'Todos menos el menú y el logo', 'impulsa' ),
		'cards'   => __( 'Solo las tarjetas de proyectos', 'impulsa' ),
		'none'    => __( 'Ninguno: abrir en la misma pestaña', 'impulsa' ),
	);
}

/**
 * Sanea la opción de pestaña nueva.
 *
 * @param string $value Valor.
 * @return string
 */
function impulsa_sanitize_new_tab( $value ) {
	return array_key_exists( $value, impulsa_new_tab_choices() ) ? $value : 'all';
}

/**
 * Sanea un textarea multilínea (sin HTML).
 *
 * @param string $value Valor.
 * @return string
 */
function impulsa_sanitize_lines( $value ) {
	return sanitize_textarea_field( $value );
}

/**
 * Añade un ajuste + control.
 *
 * @param WP_Customize_Manager $wp_customize Gestor.
 * @param string               $section      Sección.
 * @param string               $key          Clave.
 * @param string               $label        Etiqueta.
 * @param string               $type         Tipo: text, textarea, url, checkbox, number, color, image.
 * @param string               $description  Ayuda.
 */
function impulsa_add_control( $wp_customize, $section, $key, $label, $type = 'text', $description = '' ) {
	$defaults  = impulsa_defaults();
	$sanitizer = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'impulsa_sanitize_lines',
		'url'      => 'esc_url_raw',
		'checkbox' => 'impulsa_sanitize_checkbox',
		'number'   => 'absint',
		'color'    => 'sanitize_hex_color',
		'image'    => 'esc_url_raw',
	);

	$wp_customize->add_setting(
		$key,
		array(
			'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
			'sanitize_callback' => $sanitizer[ $type ],
			'transport'         => 'refresh',
		)
	);

	$args = array(
		'label'       => $label,
		'section'     => $section,
		'description' => $description,
	);

	if ( 'color' === $type ) {
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, $args ) );
	} elseif ( 'image' === $type ) {
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, $args ) );
	} else {
		$args['type'] = 'url' === $type ? 'url' : $type;
		if ( 'number' === $type ) {
			$args['input_attrs'] = array(
				'min' => 1,
				'max' => 12,
			);
		}
		$wp_customize->add_control( $key, $args );
	}
}

/**
 * Registro del Personalizador.
 *
 * @param WP_Customize_Manager $wp_customize Gestor.
 */
function impulsa_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'impulsa_panel',
		array(
			'title'       => __( 'Opciones de Impulsa', 'impulsa' ),
			'priority'    => 30,
			'description' => __( 'Textos, enlaces y secciones de la portada. Para usar la portada, ve a Ajustes › Lectura y elige “Una página estática” (cualquier página sirve).', 'impulsa' ),
		)
	);

	$sections = array(
		'impulsa_colors'   => __( 'Colores', 'impulsa' ),
		'impulsa_header'   => __( 'Cabecera', 'impulsa' ),
		'impulsa_hero'     => __( 'Portada: Hero', 'impulsa' ),
		'impulsa_services' => __( 'Portada: Servicios', 'impulsa' ),
		'impulsa_process'  => __( 'Portada: Proceso', 'impulsa' ),
		'impulsa_cases'    => __( 'Portada: Proyectos', 'impulsa' ),
		'impulsa_needs'    => __( 'Portada: Necesidades', 'impulsa' ),
		'impulsa_quotes'   => __( 'Portada: Testimonios', 'impulsa' ),
		'impulsa_clients'  => __( 'Portada: Clientes', 'impulsa' ),
		'impulsa_career'   => __( 'Portada: Trabaja con nosotros', 'impulsa' ),
		'impulsa_cta'      => __( 'Portada: Llamada final', 'impulsa' ),
		'impulsa_footer'   => __( 'Pie de página', 'impulsa' ),
		'impulsa_links'    => __( 'Enlaces', 'impulsa' ),
	);
	$priority = 10;
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title'    => $title,
				'panel'    => 'impulsa_panel',
				'priority' => $priority,
			)
		);
		$priority += 10;
	}

	// Colores.
	impulsa_add_control( $wp_customize, 'impulsa_colors', 'color_primary', __( 'Color principal', 'impulsa' ), 'color', __( 'Fondo del hero (plano), cabecera y enlaces. Usa un tono oscuro.', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_colors', 'color_accent', __( 'Color de acción', 'impulsa' ), 'color', __( 'Botones principales y banda final. Debe contrastar con texto oscuro.', 'impulsa' ) );

	// Cabecera.
	impulsa_add_control( $wp_customize, 'impulsa_header', 'header_cta_text', __( 'Texto del botón', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_header', 'header_cta_url', __( 'Enlace del botón', 'impulsa' ), 'url' );

	// Hero.
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_kicker', __( 'Texto sobre el título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_title', __( 'Título (H1)', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_text', __( 'Descripción', 'impulsa' ), 'textarea' );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_btn1_text', __( 'Botón principal: texto', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_btn1_url', __( 'Botón principal: enlace', 'impulsa' ), 'url' );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_btn2_text', __( 'Botón secundario: texto', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_btn2_url', __( 'Botón secundario: enlace', 'impulsa' ), 'url' );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'plan_project', __( 'Plano: nombre del proyecto (cajetín)', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'plan_scale', __( 'Plano: escala', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'plan_sheet', __( 'Plano: código de lámina', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'plan_height', __( 'Plano: cota de altura total', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'plan_span', __( 'Plano: cota entre ejes', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_hero', 'hero_logos_label', __( 'Texto sobre los logos', 'impulsa' ), 'text', __( 'Los logos salen de “Portada: Clientes”.', 'impulsa' ) );

	// Servicios.
	impulsa_add_control( $wp_customize, 'impulsa_services', 'services_show', __( 'Mostrar sección', 'impulsa' ), 'checkbox' );
	impulsa_add_control( $wp_customize, 'impulsa_services', 'services_title', __( 'Título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_services', 'services_text', __( 'Descripción', 'impulsa' ), 'textarea' );
	for ( $n = 1; $n <= 5; $n++ ) {
		/* translators: %d: número de columna. */
		impulsa_add_control( $wp_customize, 'impulsa_services', "service_{$n}_title", sprintf( __( 'Columna %d: título', 'impulsa' ), $n ), 'text', 1 === $n ? __( 'Deja el título vacío para ocultar la columna.', 'impulsa' ) : '' );
		/* translators: %d: número de columna. */
		impulsa_add_control( $wp_customize, 'impulsa_services', "service_{$n}_url", sprintf( __( 'Columna %d: enlace', 'impulsa' ), $n ), 'url' );
		/* translators: %d: número de columna. */
		impulsa_add_control( $wp_customize, 'impulsa_services', "service_{$n}_items", sprintf( __( 'Columna %d: elementos (uno por línea)', 'impulsa' ), $n ), 'textarea' );
	}

	// Proceso.
	impulsa_add_control( $wp_customize, 'impulsa_process', 'process_show', __( 'Mostrar sección', 'impulsa' ), 'checkbox' );
	impulsa_add_control( $wp_customize, 'impulsa_process', 'process_title', __( 'Título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_process', 'process_text', __( 'Descripción', 'impulsa' ), 'textarea' );
	for ( $n = 1; $n <= 4; $n++ ) {
		/* translators: %d: número de etapa. */
		impulsa_add_control( $wp_customize, 'impulsa_process', "process_{$n}_title", sprintf( __( 'Etapa %d: título', 'impulsa' ), $n ), 'text', 1 === $n ? __( 'Deja el título vacío para ocultar la etapa.', 'impulsa' ) : '' );
		/* translators: %d: número de etapa. */
		impulsa_add_control( $wp_customize, 'impulsa_process', "process_{$n}_text", sprintf( __( 'Etapa %d: descripción', 'impulsa' ), $n ), 'textarea' );
	}

	// Proyectos.
	impulsa_add_control( $wp_customize, 'impulsa_cases', 'cases_show', __( 'Mostrar sección', 'impulsa' ), 'checkbox' );
	impulsa_add_control( $wp_customize, 'impulsa_cases', 'cases_title', __( 'Título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_cases', 'cases_text', __( 'Descripción', 'impulsa' ), 'textarea', __( 'Los proyectos se gestionan en el menú “Proyectos”. Mientras no haya ninguno publicado se muestran ejemplos.', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_cases', 'cases_count', __( 'Número de proyectos', 'impulsa' ), 'number' );
	impulsa_add_control( $wp_customize, 'impulsa_cases', 'cases_btn_text', __( 'Texto del botón', 'impulsa' ) );

	// Necesidades.
	impulsa_add_control( $wp_customize, 'impulsa_needs', 'needs_show', __( 'Mostrar sección', 'impulsa' ), 'checkbox' );
	impulsa_add_control( $wp_customize, 'impulsa_needs', 'needs_title', __( 'Título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_needs', 'needs_text', __( 'Descripción', 'impulsa' ), 'textarea' );
	impulsa_add_control( $wp_customize, 'impulsa_needs', 'needs_list', __( 'Filas', 'impulsa' ), 'textarea', __( 'Una por línea con el formato: Necesidad | Texto del botón | Enlace', 'impulsa' ) );

	// Testimonios.
	impulsa_add_control( $wp_customize, 'impulsa_quotes', 'quotes_show', __( 'Mostrar sección', 'impulsa' ), 'checkbox' );
	impulsa_add_control( $wp_customize, 'impulsa_quotes', 'quotes_title', __( 'Título', 'impulsa' ), 'text', __( 'Los testimonios se gestionan en el menú “Testimonios”. Mientras no haya ninguno se muestran ejemplos.', 'impulsa' ) );

	// Clientes.
	impulsa_add_control( $wp_customize, 'impulsa_clients', 'clients_show', __( 'Mostrar muro de logos', 'impulsa' ), 'checkbox' );
	impulsa_add_control( $wp_customize, 'impulsa_clients', 'clients_title', __( 'Título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_clients', 'clients_list', __( 'Clientes', 'impulsa' ), 'textarea', __( 'Uno por línea: Nombre | URL del logo. Sin URL se muestra el nombre como texto. Sube los logos en Medios y copia su URL.', 'impulsa' ) );

	// Empleo.
	impulsa_add_control( $wp_customize, 'impulsa_career', 'career_show', __( 'Mostrar sección', 'impulsa' ), 'checkbox' );
	impulsa_add_control( $wp_customize, 'impulsa_career', 'career_title', __( 'Título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_career', 'career_text', __( 'Descripción', 'impulsa' ), 'textarea' );
	impulsa_add_control( $wp_customize, 'impulsa_career', 'career_perks', __( 'Ventajas (una por línea)', 'impulsa' ), 'textarea' );
	impulsa_add_control( $wp_customize, 'impulsa_career', 'career_btn_text', __( 'Texto del botón', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_career', 'career_btn_url', __( 'Enlace del botón', 'impulsa' ), 'url' );
	impulsa_add_control( $wp_customize, 'impulsa_career', 'career_image', __( 'Foto del equipo u obra', 'impulsa' ), 'image' );

	// CTA.
	impulsa_add_control( $wp_customize, 'impulsa_cta', 'cta_show', __( 'Mostrar banda', 'impulsa' ), 'checkbox', __( 'Aparece en todas las páginas, encima del pie.', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_cta', 'cta_title', __( 'Título', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_cta', 'cta_btn_text', __( 'Texto del botón', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_cta', 'cta_btn_url', __( 'Enlace del botón', 'impulsa' ), 'url' );

	// Pie.
	impulsa_add_control( $wp_customize, 'impulsa_footer', 'footer_about', __( 'Descripción breve', 'impulsa' ), 'textarea' );
	impulsa_add_control( $wp_customize, 'impulsa_footer', 'footer_address', __( 'Dirección', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_footer', 'footer_email', __( 'Email', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_footer', 'footer_phone', __( 'Teléfono', 'impulsa' ) );
	impulsa_add_control( $wp_customize, 'impulsa_footer', 'footer_tagline', __( 'Lema (última línea del pie)', 'impulsa' ) );
	foreach ( array( 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'x' => 'X', 'youtube' => 'YouTube' ) as $net => $label ) {
		impulsa_add_control( $wp_customize, 'impulsa_footer', 'social_' . $net, $label, 'url' );
	}
	impulsa_add_control( $wp_customize, 'impulsa_footer', 'footer_copy', __( 'Texto de copyright', 'impulsa' ), 'text', __( 'Vacío: “© año Nombre del sitio”.', 'impulsa' ) );

	// Enlaces.
	$wp_customize->add_setting(
		'links_new_tab',
		array(
			'default'           => 'all',
			'sanitize_callback' => 'impulsa_sanitize_new_tab',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'links_new_tab',
		array(
			'label'       => __( 'Abrir en una pestaña nueva', 'impulsa' ),
			'section'     => 'impulsa_links',
			'type'        => 'radio',
			'choices'     => impulsa_new_tab_choices(),
			'description' => __( 'Nunca se abren en pestaña nueva los saltos dentro de la misma página (#servicios), los enlaces de correo y teléfono ni los del panel de WordPress.', 'impulsa' ),
		)
	);
}
add_action( 'customize_register', 'impulsa_customize_register' );
