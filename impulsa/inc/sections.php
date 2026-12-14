<?php
/**
 * Secciones de portada: esquema único de campos.
 *
 * Este esquema alimenta a la vez:
 *  - los bloques "Impulsa" del editor (atributos y panel de ajustes),
 *  - las plantillas de template-parts/home/ (que reciben los datos ya normalizados),
 *  - la portada antigua basada en el Personalizador (valores por defecto).
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Opciones de fondo.
 *
 * @param array $keys Fondos permitidos.
 * @return array
 */
function impulsa_bg_options( $keys ) {
	$all = array(
		'paper'   => __( 'Blanco', 'impulsa' ),
		'mist'    => __( 'Gris concreto', 'impulsa' ),
		'primary' => __( 'Azul plano', 'impulsa' ),
		'ink'     => __( 'Oscuro', 'impulsa' ),
	);
	return array_intersect_key( $all, array_flip( $keys ) );
}

/**
 * Esquema de todas las secciones.
 *
 * Tipos de campo: text, textarea, lines (textarea, un elemento por línea), url, image (URL),
 * toggle, number, select, repeater (lista de elementos con sus propios campos).
 * "panel" agrupa campos en el editor; "show_if" muestra el campo solo si otro tiene ese valor.
 *
 * @return array
 */
function impulsa_sections() {
	$p_content = __( 'Contenido', 'impulsa' );
	$p_look    = __( 'Apariencia y enlace', 'impulsa' );
	$anchor    = array(
		'type'  => 'text',
		'label' => __( 'ID para enlazar (ancla)', 'impulsa' ),
		'help'  => __( 'Ej.: proyectos. Un enlace del menú a “#proyectos” llevará a esta sección. Sin espacios.', 'impulsa' ),
		'panel' => $p_look,
	);
	$light_bg  = array(
		'type'    => 'select',
		'label'   => __( 'Fondo', 'impulsa' ),
		'options' => impulsa_bg_options( array( 'paper', 'mist' ) ),
		'panel'   => $p_look,
	);
	$dark_bg   = array(
		'type'    => 'select',
		'label'   => __( 'Fondo', 'impulsa' ),
		'options' => impulsa_bg_options( array( 'primary', 'ink' ) ),
		'panel'   => $p_look,
	);
	$any_bg    = array(
		'type'    => 'select',
		'label'   => __( 'Fondo', 'impulsa' ),
		'options' => impulsa_bg_options( array( 'paper', 'mist', 'primary', 'ink' ) ),
		'panel'   => $p_look,
	);
	$title     = array(
		'type'  => 'text',
		'label' => __( 'Título', 'impulsa' ),
	);
	$intro     = array(
		'type'  => 'textarea',
		'label' => __( 'Descripción', 'impulsa' ),
	);
	$source    = array(
		'type'    => 'select',
		'label'   => __( 'Origen del contenido', 'impulsa' ),
		'options' => array(
			'auto'   => __( 'Automático (desde su menú en el escritorio)', 'impulsa' ),
			'manual' => __( 'Escribirlos aquí, en este bloque', 'impulsa' ),
		),
	);

	return array(
		'hero'         => array(
			'template'    => 'hero',
			'title'       => __( 'Hero con plano', 'impulsa' ),
			'description' => __( 'Cabecera de portada con título, botones, plano técnico animado y logos de clientes.', 'impulsa' ),
			'icon'        => 'cover-image',
			'fields'      => array(
				'kicker'       => array(
					'type'  => 'text',
					'label' => __( 'Texto sobre el título', 'impulsa' ),
				),
				'title'        => array(
					'type'  => 'text',
					'label' => __( 'Título principal (H1)', 'impulsa' ),
				),
				'text'         => $intro,
				'btn1_text'    => array(
					'type'  => 'text',
					'label' => __( 'Botón principal: texto', 'impulsa' ),
					'help'  => __( 'Vacío para ocultarlo.', 'impulsa' ),
				),
				'btn1_url'     => array(
					'type'  => 'url',
					'label' => __( 'Botón principal: enlace', 'impulsa' ),
				),
				'btn2_text'    => array(
					'type'  => 'text',
					'label' => __( 'Botón secundario: texto', 'impulsa' ),
				),
				'btn2_url'     => array(
					'type'  => 'url',
					'label' => __( 'Botón secundario: enlace', 'impulsa' ),
				),
				'plan_project' => array(
					'type'  => 'text',
					'label' => __( 'Nombre del proyecto (cajetín)', 'impulsa' ),
					'panel' => __( 'Plano', 'impulsa' ),
				),
				'plan_scale'   => array(
					'type'  => 'text',
					'label' => __( 'Escala', 'impulsa' ),
					'panel' => __( 'Plano', 'impulsa' ),
				),
				'plan_sheet'   => array(
					'type'  => 'text',
					'label' => __( 'Código de lámina', 'impulsa' ),
					'panel' => __( 'Plano', 'impulsa' ),
				),
				'plan_height'  => array(
					'type'  => 'text',
					'label' => __( 'Cota de altura total', 'impulsa' ),
					'panel' => __( 'Plano', 'impulsa' ),
				),
				'plan_span'    => array(
					'type'  => 'text',
					'label' => __( 'Cota entre ejes', 'impulsa' ),
					'panel' => __( 'Plano', 'impulsa' ),
				),
				'show_logos'   => array(
					'type'  => 'toggle',
					'label' => __( 'Mostrar tira de logos', 'impulsa' ),
					'panel' => __( 'Logos', 'impulsa' ),
				),
				'logos_label'  => array(
					'type'    => 'text',
					'label'   => __( 'Texto sobre los logos', 'impulsa' ),
					'panel'   => __( 'Logos', 'impulsa' ),
					'show_if' => array( 'show_logos' => true ),
				),
				'logos'        => array(
					'type'       => 'repeater',
					'label'      => __( 'Logos', 'impulsa' ),
					'add'        => __( 'Añadir logo', 'impulsa' ),
					'item_label' => 'name',
					'panel'      => __( 'Logos', 'impulsa' ),
					'show_if'    => array( 'show_logos' => true ),
					'fields'     => array(
						'name' => array(
							'type'  => 'text',
							'label' => __( 'Nombre', 'impulsa' ),
						),
						'logo' => array(
							'type'  => 'image',
							'label' => __( 'Logo (opcional, versión clara)', 'impulsa' ),
						),
					),
				),
			),
		),

		'servicios'    => array(
			'template'    => 'services',
			'title'       => __( 'Servicios', 'impulsa' ),
			'description' => __( 'Columnas de servicios, cada una con su lista. Añade o quita columnas.', 'impulsa' ),
			'icon'        => 'hammer',
			'fields'      => array(
				'title'  => $title,
				'text'   => $intro,
				'items'  => array(
					'type'       => 'repeater',
					'label'      => __( 'Columnas', 'impulsa' ),
					'add'        => __( 'Añadir columna', 'impulsa' ),
					'item_label' => 'title',
					'panel'      => __( 'Columnas', 'impulsa' ),
					'fields'     => array(
						'title' => array(
							'type'  => 'text',
							'label' => __( 'Título', 'impulsa' ),
						),
						'url'   => array(
							'type'  => 'url',
							'label' => __( 'Enlace (opcional)', 'impulsa' ),
						),
						'list'  => array(
							'type'  => 'lines',
							'label' => __( 'Elementos (uno por línea)', 'impulsa' ),
						),
					),
				),
				'bg'     => $light_bg,
				'anchor' => $anchor,
			),
		),

		'proceso'      => array(
			'template'    => 'process',
			'title'       => __( 'Proceso de obra', 'impulsa' ),
			'description' => __( 'Etapas numeradas. Añade, quita o reordena etapas.', 'impulsa' ),
			'icon'        => 'editor-ol',
			'fields'      => array(
				'title'  => $title,
				'text'   => $intro,
				'items'  => array(
					'type'       => 'repeater',
					'label'      => __( 'Etapas', 'impulsa' ),
					'add'        => __( 'Añadir etapa', 'impulsa' ),
					'item_label' => 'title',
					'panel'      => __( 'Etapas', 'impulsa' ),
					'fields'     => array(
						'title' => array(
							'type'  => 'text',
							'label' => __( 'Título', 'impulsa' ),
						),
						'text'  => array(
							'type'  => 'textarea',
							'label' => __( 'Descripción', 'impulsa' ),
						),
					),
				),
				'bg'     => $dark_bg,
				'anchor' => $anchor,
			),
		),

		'proyectos'    => array(
			'template'    => 'cases',
			'title'       => __( 'Proyectos ejecutados', 'impulsa' ),
			'description' => __( 'Tarjetas con la imagen destacada de cada proyecto; al hacer clic se abre su página. Usa el bloque Clúster para elegir qué proyectos o páginas mostrar.', 'impulsa' ),
			'icon'        => 'building',
			'inner'       => array(
				'template'      => array(
					array(
						'orbital/cluster',
						array(
							'display'   => 'proyecto-all',
							'rows'      => 6,
							'columns'   => 3,
							'orderby'   => 'menu_order_asc',
							'edit_mode' => false,
						),
					),
				),
				'templateLock'  => 'all',
				'allowedBlocks' => array( 'orbital/cluster' ),
				'class'         => 'cluster-slot',
			),
			'fields'      => array(
				'title'    => $title,
				'text'     => $intro,
				'btn_text' => array(
					'type'  => 'text',
					'label' => __( 'Botón “ver todos”: texto', 'impulsa' ),
					'help'  => __( 'Lleva al listado de todos los proyectos. Vacío para ocultarlo.', 'impulsa' ),
				),
				// Campos de la versión 1.1 (antes del clúster): se conservan para las secciones ya guardadas.
				'source'   => array_merge( $source, array( 'hidden' => true ) ),
				'count'    => array(
					'type'   => 'number',
					'label'  => '',
					'min'    => 1,
					'max'    => 24,
					'hidden' => true,
				),
				'items'    => array(
					'type'   => 'repeater',
					'label'  => '',
					'hidden' => true,
					'fields' => array(
						'metric' => array( 'type' => 'text', 'label' => '' ),
						'client' => array( 'type' => 'text', 'label' => '' ),
						'title'  => array( 'type' => 'text', 'label' => '' ),
						'type'   => array(
							'type'    => 'select',
							'label'   => '',
							'options' => impulsa_work_types(),
						),
						'image'  => array( 'type' => 'image', 'label' => '' ),
						'url'    => array( 'type' => 'url', 'label' => '' ),
					),
				),
				'bg'       => $light_bg,
				'anchor'   => $anchor,
			),
		),

		'cifras'       => array(
			'template'    => 'stats',
			'title'       => __( 'Cifras', 'impulsa' ),
			'description' => __( 'Franja de números destacados: obras entregadas, años, kilómetros…', 'impulsa' ),
			'icon'        => 'chart-bar',
			'fields'      => array(
				'title'  => $title,
				'text'   => $intro,
				'items'  => array(
					'type'       => 'repeater',
					'label'      => __( 'Cifras', 'impulsa' ),
					'add'        => __( 'Añadir cifra', 'impulsa' ),
					'item_label' => 'value',
					'panel'      => __( 'Cifras', 'impulsa' ),
					'fields'     => array(
						'value' => array(
							'type'  => 'text',
							'label' => __( 'Número (ej.: +120)', 'impulsa' ),
						),
						'label' => array(
							'type'  => 'text',
							'label' => __( 'Qué indica', 'impulsa' ),
						),
					),
				),
				'bg'     => $any_bg,
				'anchor' => $anchor,
			),
		),

		'necesidades'  => array(
			'template'    => 'needs',
			'title'       => __( '¿Qué necesita tu proyecto?', 'impulsa' ),
			'description' => __( 'Filas que unen cada necesidad del cliente con un servicio.', 'impulsa' ),
			'icon'        => 'list-view',
			'fields'      => array(
				'title'  => $title,
				'text'   => $intro,
				'items'  => array(
					'type'       => 'repeater',
					'label'      => __( 'Filas', 'impulsa' ),
					'add'        => __( 'Añadir fila', 'impulsa' ),
					'item_label' => 'need',
					'panel'      => __( 'Filas', 'impulsa' ),
					'fields'     => array(
						'need'  => array(
							'type'  => 'text',
							'label' => __( 'Necesidad', 'impulsa' ),
						),
						'label' => array(
							'type'  => 'text',
							'label' => __( 'Texto del botón', 'impulsa' ),
						),
						'url'   => array(
							'type'  => 'url',
							'label' => __( 'Enlace del botón', 'impulsa' ),
						),
					),
				),
				'bg'     => $light_bg,
				'anchor' => $anchor,
			),
		),

		'testimonios'  => array(
			'template'    => 'quotes',
			'title'       => __( 'Testimonios', 'impulsa' ),
			'description' => __( 'Carrusel de opiniones de clientes.', 'impulsa' ),
			'icon'        => 'format-quote',
			'fields'      => array(
				'title'  => $title,
				'source' => array_merge(
					$source,
					array(
						'help' => __( 'Automático: muestra los publicados en el menú “Testimonios”. Si aún no hay ninguno, se muestran los de la lista de abajo.', 'impulsa' ),
					)
				),
				'count'  => array(
					'type'    => 'number',
					'label'   => __( 'Cuántos mostrar', 'impulsa' ),
					'min'     => 1,
					'max'     => 24,
					'show_if' => array( 'source' => 'auto' ),
				),
				'items'  => array(
					'type'       => 'repeater',
					'label'      => __( 'Testimonios', 'impulsa' ),
					'add'        => __( 'Añadir testimonio', 'impulsa' ),
					'item_label' => 'name',
					'panel'      => __( 'Testimonios escritos aquí', 'impulsa' ),
					'fields'     => array(
						'name'  => array(
							'type'  => 'text',
							'label' => __( 'Nombre', 'impulsa' ),
						),
						'role'  => array(
							'type'  => 'text',
							'label' => __( 'Cargo y empresa', 'impulsa' ),
						),
						'quote' => array(
							'type'  => 'textarea',
							'label' => __( 'Testimonio', 'impulsa' ),
						),
						'photo' => array(
							'type'  => 'image',
							'label' => __( 'Foto (opcional)', 'impulsa' ),
						),
					),
				),
				'bg'     => $dark_bg,
				'anchor' => $anchor,
			),
		),

		'clientes'     => array(
			'template'    => 'clients',
			'title'       => __( 'Muro de clientes', 'impulsa' ),
			'description' => __( 'Logos o nombres de entidades y empresas.', 'impulsa' ),
			'icon'        => 'groups',
			'fields'      => array(
				'title'  => $title,
				'items'  => array(
					'type'       => 'repeater',
					'label'      => __( 'Clientes', 'impulsa' ),
					'add'        => __( 'Añadir cliente', 'impulsa' ),
					'item_label' => 'name',
					'panel'      => __( 'Clientes', 'impulsa' ),
					'fields'     => array(
						'name' => array(
							'type'  => 'text',
							'label' => __( 'Nombre', 'impulsa' ),
						),
						'logo' => array(
							'type'  => 'image',
							'label' => __( 'Logo (opcional)', 'impulsa' ),
						),
					),
				),
				'bg'     => $light_bg,
				'anchor' => $anchor,
			),
		),

		'empleo'       => array(
			'template'    => 'career',
			'title'       => __( 'Imagen y texto (empleo)', 'impulsa' ),
			'description' => __( 'Foto a un lado y texto con lista y botón al otro. Sirve para empleo, “nosotros”, etc.', 'impulsa' ),
			'icon'        => 'id',
			'fields'      => array(
				'title'    => $title,
				'text'     => $intro,
				'perks'    => array(
					'type'  => 'lines',
					'label' => __( 'Lista (un elemento por línea)', 'impulsa' ),
				),
				'btn_text' => array(
					'type'  => 'text',
					'label' => __( 'Botón: texto', 'impulsa' ),
				),
				'btn_url'  => array(
					'type'  => 'url',
					'label' => __( 'Botón: enlace', 'impulsa' ),
				),
				'image'    => array(
					'type'  => 'image',
					'label' => __( 'Foto', 'impulsa' ),
				),
				'reverse'  => array(
					'type'  => 'toggle',
					'label' => __( 'Foto a la derecha', 'impulsa' ),
					'panel' => $p_look,
				),
				'bg'       => $light_bg,
				'anchor'   => $anchor,
			),
		),

		'llamada'      => array(
			'template'    => 'cta',
			'title'       => __( 'Banda de llamada a la acción', 'impulsa' ),
			'description' => __( 'Franja de color con una frase y un botón.', 'impulsa' ),
			'icon'        => 'megaphone',
			'fields'      => array(
				'title'    => $title,
				'btn_text' => array(
					'type'  => 'text',
					'label' => __( 'Botón: texto', 'impulsa' ),
				),
				'btn_url'  => array(
					'type'  => 'url',
					'label' => __( 'Botón: enlace', 'impulsa' ),
				),
				'anchor'   => $anchor,
			),
		),

		'seccion'      => array(
			'template'    => 'free',
			'title'       => __( 'Sección libre', 'impulsa' ),
			'description' => __( 'Sección vacía con el estilo del tema: dentro pon los bloques que quieras (texto, imágenes, columnas, video, botones…).', 'impulsa' ),
			'icon'        => 'welcome-add-page',
			'inner'       => array( 'class' => 'free-content' ),
			'fields'      => array(
				'title'  => $title,
				'text'   => $intro,
				'bg'     => $any_bg,
				'anchor' => $anchor,
			),
		),
	);
}

/**
 * Elementos "Nombre | logo" del Personalizador como lista.
 *
 * @return array
 */
function impulsa_client_items() {
	$items = array();
	foreach ( impulsa_lines( impulsa_mod( 'clients_list' ) ) as $line ) {
		list( $name, $logo ) = impulsa_parts( $line, 2 );
		$items[]             = array(
			'name' => $name,
			'logo' => $logo,
		);
	}
	return $items;
}

/**
 * Valores iniciales de cada sección (los de Personalizar o los de ejemplo).
 *
 * @param string $key Sección.
 * @return array
 */
function impulsa_section_defaults( $key ) {
	$types = array_keys( impulsa_work_types() );

	switch ( $key ) {
		case 'hero':
			return array(
				'kicker'       => impulsa_mod( 'hero_kicker' ),
				'title'        => impulsa_mod( 'hero_title' ),
				'text'         => impulsa_mod( 'hero_text' ),
				'btn1_text'    => impulsa_mod( 'hero_btn1_text' ),
				'btn1_url'     => impulsa_mod( 'hero_btn1_url' ),
				'btn2_text'    => impulsa_mod( 'hero_btn2_text' ),
				'btn2_url'     => impulsa_mod( 'hero_btn2_url' ),
				'plan_project' => impulsa_mod( 'plan_project' ),
				'plan_scale'   => impulsa_mod( 'plan_scale' ),
				'plan_sheet'   => impulsa_mod( 'plan_sheet' ),
				'plan_height'  => impulsa_mod( 'plan_height' ),
				'plan_span'    => impulsa_mod( 'plan_span' ),
				'show_logos'   => true,
				'logos_label'  => impulsa_mod( 'hero_logos_label' ),
				'logos'        => impulsa_client_items(),
			);

		case 'servicios':
			$items = array();
			for ( $n = 1; $n <= 5; $n++ ) {
				$t = impulsa_mod( "service_{$n}_title" );
				if ( $t ) {
					$items[] = array(
						'title' => $t,
						'url'   => impulsa_mod( "service_{$n}_url" ),
						'list'  => impulsa_mod( "service_{$n}_items" ),
					);
				}
			}
			return array(
				'title'  => impulsa_mod( 'services_title' ),
				'text'   => impulsa_mod( 'services_text' ),
				'items'  => $items,
				'bg'     => 'paper',
				'anchor' => 'servicios',
			);

		case 'proceso':
			$items = array();
			for ( $n = 1; $n <= 4; $n++ ) {
				$t = impulsa_mod( "process_{$n}_title" );
				if ( $t ) {
					$items[] = array(
						'title' => $t,
						'text'  => impulsa_mod( "process_{$n}_text" ),
					);
				}
			}
			return array(
				'title'  => impulsa_mod( 'process_title' ),
				'text'   => impulsa_mod( 'process_text' ),
				'items'  => $items,
				'bg'     => 'ink',
				'anchor' => 'proceso',
			);

		case 'proyectos':
			$items = array();
			foreach ( impulsa_demo_cases() as $case ) {
				$items[] = array(
					'metric' => $case['metric'],
					'client' => $case['client'],
					'title'  => $case['title'],
					'type'   => $types[ $case['art'] % count( $types ) ],
					'image'  => '',
					'url'    => '',
				);
			}
			return array(
				'title'    => impulsa_mod( 'cases_title' ),
				'text'     => impulsa_mod( 'cases_text' ),
				'source'   => 'auto',
				'count'    => (int) impulsa_mod( 'cases_count' ),
				'btn_text' => impulsa_mod( 'cases_btn_text' ),
				'items'    => array_slice( $items, 0, max( 1, (int) impulsa_mod( 'cases_count' ) ) ),
				'bg'       => 'mist',
				'anchor'   => 'proyectos',
			);

		case 'cifras':
			return array(
				'title'  => __( 'La empresa en cifras', 'impulsa' ),
				'text'   => '',
				'items'  => array(
					array(
						'value' => '+120',
						'label' => __( 'obras entregadas', 'impulsa' ),
					),
					array(
						'value' => '15',
						'label' => __( 'años de experiencia', 'impulsa' ),
					),
					array(
						'value' => '45',
						'label' => __( 'ingenieros y técnicos', 'impulsa' ),
					),
					array(
						'value' => '100 %',
						'label' => __( 'obras con conformidad', 'impulsa' ),
					),
				),
				'bg'     => 'primary',
				'anchor' => 'cifras',
			);

		case 'necesidades':
			$items = array();
			foreach ( impulsa_lines( impulsa_mod( 'needs_list' ) ) as $line ) {
				list( $need, $label, $url ) = impulsa_parts( $line, 3 );
				$items[]                    = array(
					'need'  => $need,
					'label' => $label,
					'url'   => $url,
				);
			}
			return array(
				'title'  => impulsa_mod( 'needs_title' ),
				'text'   => impulsa_mod( 'needs_text' ),
				'items'  => $items,
				'bg'     => 'paper',
				'anchor' => 'necesidades',
			);

		case 'testimonios':
			$items = array();
			foreach ( impulsa_demo_quotes() as $q ) {
				$items[] = array(
					'name'  => $q['name'],
					'role'  => $q['role'],
					'quote' => $q['quote'],
					'photo' => '',
				);
			}
			return array(
				'title'  => impulsa_mod( 'quotes_title' ),
				'source' => 'auto',
				'count'  => 12,
				'items'  => $items,
				'bg'     => 'primary',
				'anchor' => 'testimonios',
			);

		case 'clientes':
			return array(
				'title'  => impulsa_mod( 'clients_title' ),
				'items'  => impulsa_client_items(),
				'bg'     => 'paper',
				'anchor' => 'clientes',
			);

		case 'empleo':
			return array(
				'title'    => impulsa_mod( 'career_title' ),
				'text'     => impulsa_mod( 'career_text' ),
				'perks'    => impulsa_mod( 'career_perks' ),
				'btn_text' => impulsa_mod( 'career_btn_text' ),
				'btn_url'  => impulsa_mod( 'career_btn_url' ),
				'image'    => impulsa_mod( 'career_image' ),
				'reverse'  => false,
				'bg'       => 'mist',
				'anchor'   => 'empleo',
			);

		case 'llamada':
			return array(
				'title'    => impulsa_mod( 'cta_title' ),
				'btn_text' => impulsa_mod( 'cta_btn_text' ),
				'btn_url'  => impulsa_mod( 'cta_btn_url' ),
				'anchor'   => '',
			);

		case 'seccion':
			return array(
				'title'  => __( 'Nueva sección', 'impulsa' ),
				'text'   => '',
				'bg'     => 'paper',
				'anchor' => '',
			);
	}
	return array();
}

/**
 * Valor vacío de un tipo de campo.
 *
 * @param string $type Tipo.
 * @return mixed
 */
function impulsa_field_empty( $type ) {
	switch ( $type ) {
		case 'toggle':
			return false;
		case 'number':
			return 0;
		case 'repeater':
			return array();
	}
	return '';
}

/**
 * Normaliza un valor según su campo.
 *
 * @param array $field Definición.
 * @param mixed $value Valor.
 * @return mixed
 */
function impulsa_normalize_field( $field, $value ) {
	switch ( $field['type'] ) {
		case 'toggle':
			return (bool) $value;
		case 'number':
			$n = (int) $value;
			if ( isset( $field['min'] ) ) {
				$n = max( (int) $field['min'], $n );
			}
			if ( isset( $field['max'] ) ) {
				$n = min( (int) $field['max'], $n );
			}
			return $n;
		case 'select':
			$value = is_scalar( $value ) ? (string) $value : '';
			return isset( $field['options'][ $value ] ) ? $value : (string) key( $field['options'] );
		case 'repeater':
			$out = array();
			if ( is_array( $value ) ) {
				foreach ( $value as $item ) {
					if ( ! is_array( $item ) ) {
						continue;
					}
					$row = array();
					foreach ( $field['fields'] as $sub_key => $sub ) {
						$row[ $sub_key ] = impulsa_normalize_field( $sub, isset( $item[ $sub_key ] ) ? $item[ $sub_key ] : impulsa_field_empty( $sub['type'] ) );
					}
					$out[] = $row;
				}
			}
			return $out;
	}
	return is_scalar( $value ) ? (string) $value : '';
}

/**
 * Datos completos y normalizados de una sección.
 *
 * @param string     $key  Sección (nombre del bloque sin "impulsa/").
 * @param array|null $args Valores recibidos (atributos del bloque). Vacío = valores por defecto.
 * @return array
 */
function impulsa_section_args( $key, $args = array() ) {
	$sections = impulsa_sections();
	$defaults = impulsa_section_defaults( $key );
	$args     = is_array( $args ) ? $args : array();
	$data     = array();

	foreach ( $sections[ $key ]['fields'] as $name => $field ) {
		$value         = array_key_exists( $name, $args ) ? $args[ $name ] : ( isset( $defaults[ $name ] ) ? $defaults[ $name ] : impulsa_field_empty( $field['type'] ) );
		$data[ $name ] = impulsa_normalize_field( $field, $value );
	}

	$data['anchor']  = isset( $data['anchor'] ) ? sanitize_title( $data['anchor'] ) : '';
	$data['content'] = isset( $args['content'] ) ? (string) $args['content'] : '';
	$data['is_block'] = ! empty( $args['is_block'] );
	$data['_ok']      = true;
	return $data;
}

/**
 * Atributos HTML (id y clases) de la etiqueta <section>.
 *
 * @param array  $d     Datos de la sección.
 * @param string $class Clases base.
 * @return string
 */
function impulsa_section_attrs( $d, $class = 'section' ) {
	$bg_class = array(
		'paper'   => '',
		'mist'    => 'section--mist',
		'primary' => 'section--primary',
		'ink'     => 'section--ink',
	);
	$classes  = array( $class );
	if ( ! empty( $d['bg'] ) && ! empty( $bg_class[ $d['bg'] ] ) ) {
		$classes[] = $bg_class[ $d['bg'] ];
	}
	if ( ! empty( $d['is_block'] ) ) {
		$classes[] = 'impulsa-block';
	}
	$out = ' class="' . esc_attr( trim( implode( ' ', array_filter( $classes ) ) ) ) . '"';
	if ( ! empty( $d['anchor'] ) ) {
		$out .= ' id="' . esc_attr( $d['anchor'] ) . '"';
	}
	return $out;
}

/**
 * Pinta una sección con sus datos.
 *
 * @param string $key  Sección.
 * @param array  $args Datos (opcional).
 */
function impulsa_render_section( $key, $args = array() ) {
	$sections = impulsa_sections();
	if ( empty( $sections[ $key ] ) ) {
		return;
	}
	get_template_part( 'template-parts/home/' . $sections[ $key ]['template'], null, impulsa_section_args( $key, $args ) );
}

/**
 * ¿Este contenido usa secciones de Impulsa?
 *
 * @param int|WP_Post|null $post Entrada.
 * @return bool
 */
function impulsa_has_sections( $post = null ) {
	$post = get_post( $post );
	return $post && false !== strpos( $post->post_content, '<!-- wp:impulsa/' );
}

/**
 * Columnas de una cuadrícula según cuántos elementos tiene, para que las filas queden parejas.
 *
 * @param int $count Elementos.
 * @param int $max   Máximo de columnas.
 * @return int
 */
function impulsa_grid_cols( $count, $max ) {
	$count = max( 1, (int) $count );
	if ( $count <= $max ) {
		return $count;
	}
	foreach ( array( $max, $max - 1, 3 ) as $cols ) {
		if ( $cols >= 3 && 0 === $count % $cols ) {
			return $cols;
		}
	}
	return min( 3, $max );
}

/**
 * Cabecera de sección (título + descripción).
 *
 * @param array $d Datos.
 */
function impulsa_section_head( $d ) {
	if ( empty( $d['title'] ) && empty( $d['text'] ) ) {
		return;
	}
	echo '<div class="section-head">';
	if ( ! empty( $d['title'] ) ) {
		echo '<h2>' . esc_html( $d['title'] ) . '</h2>';
	}
	if ( ! empty( $d['text'] ) ) {
		echo '<p class="lead">' . esc_html( $d['text'] ) . '</p>';
	}
	echo '</div>';
}
