<?php
/**
 * Bloques "Impulsa": cada sección de la portada es un bloque que se puede
 * añadir, quitar, duplicar, reordenar y editar desde el editor de páginas.
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipo de atributo de bloque según el tipo de campo.
 *
 * @param string $type Tipo de campo.
 * @return string
 */
function impulsa_block_attr_type( $type ) {
	$map = array(
		'toggle'   => 'boolean',
		'number'   => 'number',
		'repeater' => 'array',
	);
	return isset( $map[ $type ] ) ? $map[ $type ] : 'string';
}

/**
 * Atributos de un bloque a partir del esquema de la sección.
 *
 * @param string $key Sección.
 * @return array
 */
function impulsa_block_attributes( $key ) {
	$sections = impulsa_sections();
	$defaults = impulsa_section_args( $key );
	$attrs    = array(
		'align' => array(
			'type'    => 'string',
			'default' => 'full',
		),
	);
	foreach ( $sections[ $key ]['fields'] as $name => $field ) {
		$attrs[ $name ] = array(
			'type'    => impulsa_block_attr_type( $field['type'] ),
			'default' => $defaults[ $name ],
		);
	}
	return $attrs;
}

/**
 * Registro de los bloques, su script de editor y el patrón de portada completa.
 */
function impulsa_register_blocks() {
	if ( ! function_exists( 'register_block_type' ) ) {
		return;
	}

	$deps = array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n', 'wp-data', 'wp-dom-ready' );
	wp_register_script( 'impulsa-blocks', get_template_directory_uri() . '/assets/js/blocks.js', $deps, IMPULSA_VERSION, true );
	wp_set_script_translations( 'impulsa-blocks', 'impulsa', get_template_directory() . '/languages' );

	$config = array();
	foreach ( impulsa_sections() as $key => $section ) {
		$attributes = impulsa_block_attributes( $key );

		register_block_type(
			'impulsa/' . $key,
			array(
				'api_version'     => 3,
				'title'           => $section['title'],
				'description'     => $section['description'],
				'category'        => 'impulsa',
				'icon'            => $section['icon'],
				'keywords'        => array( 'impulsa', __( 'sección', 'impulsa' ), __( 'portada', 'impulsa' ) ),
				'attributes'      => $attributes,
				'supports'        => array(
					'align'           => array( 'full' ),
					'html'            => false,
					'customClassName' => false,
					'className'       => false,
				),
				'editor_script'   => 'impulsa-blocks',
				'render_callback' => static function ( $attrs, $content = '' ) use ( $key ) {
					$attrs['is_block'] = true;
					$attrs['content']  = $content;
					ob_start();
					impulsa_render_section( $key, $attrs );
					return ob_get_clean();
				},
			)
		);

		$config[ $key ] = array(
			'title'       => $section['title'],
			'description' => $section['description'],
			'icon'        => $section['icon'],
			'inner'       => ! empty( $section['inner'] ) ? $section['inner'] : false,
			'fields'      => $section['fields'],
			'attributes'  => $attributes,
		);
	}

	wp_add_inline_script(
		'impulsa-blocks',
		'window.impulsaBlocks = ' . wp_json_encode(
			array(
				'blocks'      => $config,
				'proyectosUrl' => admin_url( 'edit.php?post_type=proyecto' ),
				'testimoniosUrl' => admin_url( 'edit.php?post_type=testimonio' ),
			)
		) . ';',
		'before'
	);

	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern_category( 'impulsa', array( 'label' => __( 'Impulsa', 'impulsa' ) ) );
		register_block_pattern(
			'impulsa/portada-completa',
			array(
				'title'       => __( 'Portada completa de Impulsa', 'impulsa' ),
				'description' => __( 'Todas las secciones de la portada, listas para editar.', 'impulsa' ),
				'categories'  => array( 'impulsa' ),
				'content'     => impulsa_home_blocks_markup( false ),
			)
		);
	}
}
add_action( 'init', 'impulsa_register_blocks', 20 );

/**
 * Categoría "Secciones Impulsa" al principio del insertador.
 *
 * @param array $categories Categorías.
 * @return array
 */
function impulsa_block_categories( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'impulsa',
			'title' => __( 'Secciones Impulsa', 'impulsa' ),
			'icon'  => null,
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', 'impulsa_block_categories' );

/**
 * Estilos de la interfaz del editor (panel lateral: listas de elementos).
 */
function impulsa_block_editor_assets() {
	wp_enqueue_style( 'impulsa-blocks-ui', get_template_directory_uri() . '/assets/css/blocks-editor.css', array(), IMPULSA_VERSION );
}
add_action( 'enqueue_block_editor_assets', 'impulsa_block_editor_assets' );

/**
 * Marcado de bloques de la portada completa.
 *
 * @param bool $with_values true: guarda los textos actuales dentro de cada bloque (para la página de inicio).
 *                          false: bloques vacíos que toman los valores por defecto (para el patrón).
 * @param bool $only_shown  Solo las secciones que están visibles en Personalizar.
 * @return string
 */
function impulsa_home_blocks_markup( $with_values = true, $only_shown = false ) {
	$order = array(
		'hero'        => '',
		'servicios'   => 'services_show',
		'proceso'     => 'process_show',
		'proyectos'   => 'cases_show',
		'necesidades' => 'needs_show',
		'testimonios' => 'quotes_show',
		'clientes'    => 'clients_show',
		'empleo'      => 'career_show',
	);
	$out   = array();
	foreach ( $order as $key => $show ) {
		if ( $only_shown && $show && ! impulsa_mod( $show ) ) {
			continue;
		}
		$attrs = array( 'align' => 'full' );
		if ( $with_values ) {
			$data = impulsa_section_args( $key );
			foreach ( array_keys( impulsa_sections()[ $key ]['fields'] ) as $name ) {
				$attrs[ $name ] = $data[ $name ];
			}
		}
		$inner = '';
		if ( 'proyectos' === $key ) {
			foreach ( array( 'source', 'count', 'items' ) as $legacy ) {
				unset( $attrs[ $legacy ] );
			}
			$inner = impulsa_projects_cluster_markup();
		}
		$out[] = get_comment_delimited_block_content( 'impulsa/' . $key, $attrs, $inner );
	}
	return implode( "\n\n", $out );
}

/**
 * Bloque Clúster por defecto dentro de la sección Proyectos.
 *
 * @return string
 */
function impulsa_projects_cluster_markup() {
	$sections = impulsa_sections();
	$template = $sections['proyectos']['inner']['template'][0];
	return get_comment_delimited_block_content( $template[0], $template[1], '' );
}
