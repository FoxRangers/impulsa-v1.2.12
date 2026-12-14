<?php
/**
 * Tipos de contenido: Casos de éxito y Testimonios.
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registro de tipos de contenido.
 */
function impulsa_register_post_types() {
	register_post_type(
		'proyecto',
		array(
			'labels'       => array(
				'name'          => __( 'Proyectos', 'impulsa' ),
				'singular_name' => __( 'Proyecto', 'impulsa' ),
				'add_new_item'  => __( 'Añadir proyecto', 'impulsa' ),
				'edit_item'     => __( 'Editar proyecto', 'impulsa' ),
				'all_items'     => __( 'Todos los proyectos', 'impulsa' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-building',
			'menu_position' => 21,
			'rewrite'      => array( 'slug' => 'proyectos' ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'testimonio',
		array(
			'labels'              => array(
				'name'          => __( 'Testimonios', 'impulsa' ),
				'singular_name' => __( 'Testimonio', 'impulsa' ),
				'add_new_item'  => __( 'Añadir testimonio', 'impulsa' ),
				'edit_item'     => __( 'Editar testimonio', 'impulsa' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'show_in_rest'        => true,
		)
	);
}
add_action( 'init', 'impulsa_register_post_types' );

/**
 * Refresca los enlaces permanentes al activar el tema.
 */
function impulsa_flush_rewrites() {
	impulsa_register_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'impulsa_flush_rewrites' );

/**
 * Campos extra de cada tipo.
 *
 * @return array
 */
function impulsa_meta_fields() {
	$fields = array(
		'proyecto' => array(
			'_impulsa_type'         => __( 'Tipo de obra (dibujo si no hay imagen)', 'impulsa' ),
			'_impulsa_client'       => __( 'Cliente o modalidad (ej.: Obra pública)', 'impulsa' ),
			'_impulsa_metric'       => __( 'Cifra clave (ej.: 8.4 km, 1,200 m³, 4 pisos)', 'impulsa' ),
			'_impulsa_metric_label' => __( 'Qué indica la cifra (ej.: vía pavimentada)', 'impulsa' ),
			'_impulsa_service'      => __( 'Ubicación (ej.: distrito, provincia)', 'impulsa' ),
			'_impulsa_year'         => __( 'Año de entrega', 'impulsa' ),
		),
		'testimonio' => array(
			'_impulsa_role' => __( 'Cargo y empresa (ej.: CEO, Nébula)', 'impulsa' ),
		),
	);
	// Las páginas pueden ser proyectos (p. ej. hijas de una página «Proyectos»).
	$fields['page'] = $fields['proyecto'];
	return $fields;
}

/**
 * ¿Esta página tiene ficha de proyecto?
 *
 * @param int|null $post_id Página.
 * @return bool
 */
function impulsa_is_project_page( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( 'page' !== get_post_type( $post_id ) || impulsa_has_sections( $post_id ) ) {
		return false;
	}
	return '' !== (string) get_post_meta( $post_id, '_impulsa_metric', true ) || '' !== (string) get_post_meta( $post_id, '_impulsa_type', true );
}

/**
 * Cajas de campos.
 */
function impulsa_add_meta_boxes() {
	foreach ( array_keys( impulsa_meta_fields() ) as $type ) {
		$title = 'page' === $type ? __( 'Ficha de proyecto (opcional)', 'impulsa' ) : __( 'Detalles', 'impulsa' );
		add_meta_box( 'impulsa_details', $title, 'impulsa_render_meta_box', $type, 'side', 'page' === $type ? 'default' : 'high' );
	}
}
add_action( 'add_meta_boxes', 'impulsa_add_meta_boxes' );

/**
 * Pinta la caja de campos.
 *
 * @param WP_Post $post Entrada.
 */
function impulsa_render_meta_box( $post ) {
	$fields = impulsa_meta_fields();
	if ( empty( $fields[ $post->post_type ] ) ) {
		return;
	}
	wp_nonce_field( 'impulsa_meta', 'impulsa_meta_nonce' );
	foreach ( $fields[ $post->post_type ] as $key => $label ) {
		if ( '_impulsa_type' === $key ) {
			$current = get_post_meta( $post->ID, $key, true );
			echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br><select class="widefat" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">';
			if ( 'page' === $post->post_type ) {
				echo '<option value="">' . esc_html__( '— No es un proyecto —', 'impulsa' ) . '</option>';
			}
			foreach ( impulsa_work_types() as $value => $name ) {
				echo '<option value="' . esc_attr( $value ) . '"' . selected( $current, $value, false ) . '>' . esc_html( $name ) . '</option>';
			}
			echo '</select></p>';
			continue;
		}
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="text" class="widefat" id="%1$s" name="%1$s" value="%3$s"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( get_post_meta( $post->ID, $key, true ) )
		);
	}
	if ( 'page' === $post->post_type ) {
		echo '<p class="description">' . esc_html__( 'Rellénala si esta página es una obra (por ejemplo, una subpágina de «Proyectos»): la página tendrá el diseño de proyecto con su imagen destacada, y la cifra aparecerá en su tarjeta del Clúster.', 'impulsa' ) . '</p>';
	} elseif ( 'testimonio' === $post->post_type ) {
		echo '<p class="description">' . esc_html__( 'Título: nombre de la persona. Contenido: la cita. Imagen destacada: su foto.', 'impulsa' ) . '</p>';
	} else {
		echo '<p class="description">' . esc_html__( 'Título: la obra (ej.: Pavimentación de 32 cuadras). Imagen destacada: foto de la obra terminada.', 'impulsa' ) . '</p>';
	}
}

/**
 * Guarda los campos.
 *
 * @param int $post_id ID.
 */
function impulsa_save_meta( $post_id ) {
	if ( ! isset( $_POST['impulsa_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['impulsa_meta_nonce'] ) ), 'impulsa_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = impulsa_meta_fields();
	$type   = get_post_type( $post_id );
	if ( empty( $fields[ $type ] ) ) {
		return;
	}
	foreach ( array_keys( $fields[ $type ] ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post', 'impulsa_save_meta' );
