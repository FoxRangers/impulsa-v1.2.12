<?php
/**
 * Bloque «Clúster» (orbital/cluster), traído del theme Inforcivil (basado en Orbital).
 *
 * Mantiene el mismo nombre y atributos, así que un clúster creado en Orbital o Inforcivil
 * se ve y se edita igual en Impulsa. Añade tres fuentes:
 *  - proyecto:      proyectos elegidos a mano (menú «Proyectos»),
 *  - proyecto-all:  los últimos proyectos publicados,
 *  - children:      las páginas hijas de una página (o de la página actual).
 *
 * Cada tarjeta muestra la imagen destacada y enlaza a la página del proyecto o de la entrada.
 *
 * @package Impulsa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valores por defecto de los atributos (iguales a los de block.json).
 *
 * @return array
 */
function impulsa_cluster_defaults() {
	return array(
		'columns'         => 3,
		'rows'            => 9,
		'display'         => '',
		'display_setting' => array(),
		'orderby'         => 'date',
		'excerpt'         => 'none',
		'headings'        => 'h3',
		'links'           => 'follow',
		'target'          => '_self',
		'thumbnailSize'   => 'impulsa-card',
		'button'          => '',
		'featured'        => 0,
		'settings'        => '{}',
		'edit_mode'       => false,
		'parent'          => 0,
	);
}

/**
 * Normaliza una lista de IDs.
 *
 * @param mixed $value Array o cadena separada por comas.
 * @return int[]
 */
function impulsa_cluster_ids( $value ) {
	if ( is_string( $value ) ) {
		$value = explode( ',', $value );
	}
	return array_values( array_filter( array_map( 'absint', (array) $value ) ) );
}

/**
 * Argumentos de WP_Query de un clúster.
 *
 * @param array $attributes Atributos.
 * @param int   $current_id Entrada actual (se excluye; y es la página madre por defecto en «Páginas hijas»).
 * @return array|null Null si no hay nada que mostrar.
 */
function impulsa_cluster_query_args( $attributes, $current_id = 0 ) {
	$attributes = wp_parse_args( $attributes, impulsa_cluster_defaults() );
	$display    = (string) $attributes['display'];
	$ids        = impulsa_cluster_ids( $attributes['display_setting'] );
	$rows       = max( 1, absint( $attributes['rows'] ) );
	$orderby    = (string) $attributes['orderby'];

	$args = array(
		'post_type'           => array( 'page', 'post' ),
		'post_status'         => 'publish',
		'posts_per_page'      => -1,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( $current_id ) {
		$args['post__not_in'] = array( absint( $current_id ) );
	}

	switch ( $display ) {
		case 'tag':
			if ( ! $ids ) {
				return null;
			}
			$args['post_type']      = array( 'post' );
			$args['tag__in']        = $ids;
			$args['posts_per_page'] = $rows;
			break;

		case 'category':
			if ( ! $ids ) {
				return null;
			}
			$args['post_type']      = array( 'post' );
			$args['category__in']   = $ids;
			$args['posts_per_page'] = $rows;
			break;

		case 'proyecto-all':
			$args['post_type']      = array( 'proyecto' );
			$args['posts_per_page'] = $rows;
			break;

		case 'children':
			$parent = absint( $attributes['parent'] ) ? absint( $attributes['parent'] ) : absint( $current_id );
			if ( ! $parent ) {
				return null;
			}
			$args['post_type']      = array( 'page' );
			$args['post_parent']    = $parent;
			$args['posts_per_page'] = $rows;
			unset( $args['post__not_in'] );
			break;

		case 'proyecto':
		case 'page':
		case 'post':
			if ( ! $ids ) {
				return null;
			}
			$args['post_type'] = array( 'proyecto', 'page', 'post' );
			$args['post__in']  = $ids;
			break;

		default:
			return null; // Incluye «pilar» de Orbital, que Impulsa no usa.
	}

	if ( 'post__in' === $orderby ) {
		if ( isset( $args['post__in'] ) ) {
			$args['orderby'] = 'post__in';
		} else {
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
		}
	} elseif ( 'rand' === $orderby ) {
		$args['orderby'] = 'rand';
	} else {
		$field           = preg_replace( '/_(asc|desc)$/i', '', $orderby );
		$allowed         = array( 'date', 'modified', 'title', 'name', 'ID', 'id', 'parent', 'menu_order', 'comment_count' );
		$args['orderby'] = in_array( $field, $allowed, true ) ? ( 'id' === $field ? 'ID' : $field ) : 'date';
		if ( preg_match( '/_asc$/i', $orderby ) ) {
			$args['order'] = 'ASC';
		} elseif ( preg_match( '/_desc$/i', $orderby ) ) {
			$args['order'] = 'DESC';
		}
		if ( 'menu_order' === $args['orderby'] ) {
			$args['orderby'] = array(
				'menu_order' => isset( $args['order'] ) ? $args['order'] : 'ASC',
				'date'       => 'DESC',
			);
			unset( $args['order'] );
		}
	}

	return apply_filters( 'impulsa_cluster_query_args', $args, $attributes );
}

/**
 * Atributos rel/target de un enlace.
 *
 * @param bool   $nofollow nofollow.
 * @param bool   $blank    Pestaña nueva.
 * @param string $base_rel rel base.
 * @return string
 */
function impulsa_cluster_link_attrs( $nofollow, $blank, $base_rel = '' ) {
	$rel = array_filter( array( $base_rel, $nofollow ? 'nofollow' : '' ) );
	if ( $blank ) {
		$rel[] = 'noopener';
	}
	$out = '';
	if ( $rel ) {
		$out .= ' rel="' . esc_attr( implode( ' ', array_unique( $rel ) ) ) . '"';
	}
	if ( $blank ) {
		$out .= ' target="_blank"';
	}
	return $out;
}

/**
 * HTML permitido en títulos editados con RichText.
 *
 * @param string $html Título.
 * @return string
 */
function impulsa_cluster_kses_heading( $html ) {
	return wp_kses(
		$html,
		array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'span'   => array( 'class' => true ),
			'br'     => array(),
		)
	);
}

/**
 * Tamaño de imagen válido (los de Orbital, como «thumbnail-center», no existen aquí).
 *
 * @param string $size Tamaño pedido.
 * @return string
 */
function impulsa_cluster_size( $size ) {
	$size = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $size );
	if ( 'full' === $size || in_array( $size, get_intermediate_image_sizes(), true ) ) {
		return $size;
	}
	return 'impulsa-card';
}

/**
 * Antetítulo de una tarjeta: cliente/modalidad del proyecto o categoría de la entrada.
 *
 * @param WP_Post $post Entrada.
 * @return string
 */
function impulsa_cluster_kicker( $post ) {
	$client = get_post_meta( $post->ID, '_impulsa_client', true );
	if ( $client ) {
		return $client;
	}
	if ( 'post' === $post->post_type ) {
		$cats = get_the_category( $post->ID );
		return $cats ? $cats[0]->name : '';
	}
	return '';
}

/**
 * Datos de cada tarjeta de un clúster.
 *
 * @param array $attributes Atributos.
 * @param int   $current_id Entrada actual.
 * @return array
 */
function impulsa_cluster_cards( $attributes, $current_id = 0 ) {
	$attributes = wp_parse_args( (array) $attributes, impulsa_cluster_defaults() );
	$settings   = json_decode( (string) $attributes['settings'], true );
	$settings   = is_array( $settings ) ? $settings : array();
	$size       = impulsa_cluster_size( $attributes['thumbnailSize'] );
	$featured   = absint( $attributes['featured'] );
	$g_nofollow = ( 'nofollow' === $attributes['links'] );
	$g_blank    = ( '_blank' === $attributes['target'] );
	$cards      = array();

	if ( 'custom-links' === $attributes['display'] ) {
		$rows = max( 1, absint( $attributes['rows'] ) );
		for ( $entry = 1; $entry <= $rows; $entry++ ) {
			if ( empty( $settings[ $entry ] ) || ! is_array( $settings[ $entry ] ) ) {
				continue;
			}
			$s        = $settings[ $entry ];
			$show_btn = isset( $s['enableButton'] ) ? (bool) $s['enableButton'] : true;
			$cards[]  = array(
				'index'   => $entry - 1,
				'wide'    => $entry <= $featured,
				'url'     => ! empty( $s['link'] ) ? $s['link'] : '',
				'title'   => isset( $s['heading'] ) ? impulsa_cluster_kses_heading( $s['heading'] ) : '',
				'html'    => true,
				'image'   => ! empty( $s['idThumbnail'] ) ? wp_get_attachment_image( absint( $s['idThumbnail'] ), $size, false, array( 'loading' => 'lazy' ) ) : '',
				'link'    => impulsa_cluster_link_attrs( isset( $s['nofollow'] ) ? (bool) $s['nofollow'] : $g_nofollow, isset( $s['target'] ) ? (bool) $s['target'] : $g_blank ),
				'more'    => $show_btn ? ( ! empty( $s['button'] ) ? $s['button'] : $attributes['button'] ) : '',
				'heading' => $attributes['headings'],
			);
		}
		return $cards;
	}

	$args = impulsa_cluster_query_args( $attributes, $current_id );
	if ( ! $args ) {
		return $cards;
	}

	$query = new WP_Query( $args );
	foreach ( $query->posts as $i => $post ) {
		$s       = ( isset( $settings[ $post->ID ] ) && is_array( $settings[ $post->ID ] ) ) ? $settings[ $post->ID ] : array();
		$excerpt = '';
		if ( 'yoast' === $attributes['excerpt'] ) {
			$excerpt = get_post_meta( $post->ID, '_yoast_wpseo_metadesc', true );
		} elseif ( 'default' === $attributes['excerpt'] && has_excerpt( $post ) ) {
			$excerpt = get_the_excerpt( $post );
		}
		$image = '';
		if ( ! empty( $s['idThumbnail'] ) ) {
			$image = wp_get_attachment_image( absint( $s['idThumbnail'] ), $size, false, array( 'loading' => 'lazy' ) );
		} elseif ( has_post_thumbnail( $post ) ) {
			$image = get_the_post_thumbnail( $post, $size, array( 'loading' => 'lazy' ) );
		}
		$cards[] = array(
			'index'   => impulsa_art_index( $post->ID, $i ),
			'wide'    => $i < $featured,
			'url'     => ! empty( $s['link'] ) ? $s['link'] : get_permalink( $post ),
			'title'   => ! empty( $s['heading'] ) ? impulsa_cluster_kses_heading( $s['heading'] ) : esc_html( get_the_title( $post ) ),
			'html'    => true,
			'client'  => impulsa_cluster_kicker( $post ),
			'metric'  => get_post_meta( $post->ID, '_impulsa_metric', true ),
			'excerpt' => $excerpt,
			'image'   => $image,
			'link'    => impulsa_cluster_link_attrs( isset( $s['nofollow'] ) ? (bool) $s['nofollow'] : $g_nofollow, isset( $s['target'] ) ? (bool) $s['target'] : $g_blank, 'bookmark' ),
			'heading' => $attributes['headings'],
			'more'    => ( 'proyecto' === $post->post_type || get_post_meta( $post->ID, '_impulsa_metric', true ) ) ? __( 'Ver proyecto', 'impulsa' ) : __( 'Ver más', 'impulsa' ),
		);
	}
	return $cards;
}

/**
 * Pinta una cuadrícula de tarjetas.
 *
 * @param array  $cards   Tarjetas.
 * @param int    $columns Columnas (1–7; a partir de 4 se usan 4).
 * @param string $wrapper Atributos extra del contenedor.
 * @return string
 */
function impulsa_cards_grid( $cards, $columns = 3, $wrapper = '' ) {
	if ( ! $cards ) {
		return '';
	}
	$columns = max( 1, min( 4, absint( $columns ) ) );
	ob_start();
	echo '<div class="cases cases--c' . (int) $columns . '"' . $wrapper . '>'; // phpcs:ignore
	foreach ( $cards as $card ) {
		if ( $card['wide'] && 1 === $columns ) {
			$card['wide'] = false;
		}
		get_template_part( 'template-parts/case-card', null, $card );
	}
	echo '</div>';
	return ob_get_clean();
}

/**
 * Render del bloque Clúster.
 *
 * @param array $attributes Atributos.
 * @return string
 */
function impulsa_render_cluster( $attributes ) {
	$attributes = wp_parse_args( (array) $attributes, impulsa_cluster_defaults() );
	$cards      = impulsa_cluster_cards( $attributes, get_the_ID() );

	$classes = 'impulsa-cluster';
	if ( function_exists( 'get_block_wrapper_attributes' ) && class_exists( 'WP_Block_Supports' ) && ! empty( WP_Block_Supports::$block_to_render ) ) {
		$wrapper = ' ' . get_block_wrapper_attributes( array( 'class' => $classes ) );
	} else {
		$wrapper = ' class="' . esc_attr( $classes ) . '"';
	}
	$grid = impulsa_cards_grid( $cards, $attributes['columns'] );
	return $grid ? '<div' . $wrapper . '>' . $grid . '</div>' : '';
}

/**
 * Registro del bloque.
 */
function impulsa_register_cluster() {
	register_block_type(
		get_template_directory() . '/blocks/cluster',
		array( 'render_callback' => 'impulsa_render_cluster' )
	);
}
add_action( 'init', 'impulsa_register_cluster' );

/**
 * Tamaños de imagen para el editor.
 */
function impulsa_cluster_editor_data() {
	$block = WP_Block_Type_Registry::get_instance()->get_registered( 'orbital/cluster' );
	if ( ! $block || empty( $block->editor_script_handles ) ) {
		return;
	}
	$sizes = array(
		array(
			'label' => __( 'Tarjeta 4:3 (por defecto)', 'impulsa' ),
			'value' => 'impulsa-card',
		),
	);
	foreach ( get_intermediate_image_sizes() as $name ) {
		if ( 'impulsa-card' === $name || 'impulsa-avatar' === $name ) {
			continue;
		}
		$sizes[] = array(
			'label' => ucwords( str_replace( array( '-', '_' ), ' ', $name ) ),
			'value' => $name,
		);
	}
	$sizes[] = array(
		'label' => __( 'Tamaño completo', 'impulsa' ),
		'value' => 'full',
	);
	wp_add_inline_script( $block->editor_script_handles[0], 'window.orbitalCluster = ' . wp_json_encode( array( 'imageSizes' => $sizes ) ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'impulsa_cluster_editor_data' );

/**
 * Endpoint REST de la vista previa del editor: /wp-json/impulsa/v1/cluster-items
 */
function impulsa_cluster_register_rest() {
	register_rest_route(
		'impulsa/v1',
		'/cluster-items',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'args'                => array(
				'display' => array(
					'type'     => 'string',
					'required' => true,
					'enum'     => array( 'proyecto', 'proyecto-all', 'children', 'page', 'post', 'category', 'tag' ),
				),
				'ids'     => array(
					'type'    => 'string',
					'default' => '',
				),
				'orderby' => array(
					'type'    => 'string',
					'default' => 'date',
				),
				'rows'    => array(
					'type'    => 'integer',
					'default' => 9,
				),
				'size'    => array(
					'type'    => 'string',
					'default' => 'impulsa-card',
				),
				'exclude' => array(
					'type'    => 'integer',
					'default' => 0,
				),
				'parent'  => array(
					'type'    => 'integer',
					'default' => 0,
				),
			),
			'callback'            => 'impulsa_cluster_rest_items',
		)
	);
}
add_action( 'rest_api_init', 'impulsa_cluster_register_rest' );

/**
 * Elementos que mostraría el clúster.
 *
 * @param WP_REST_Request $request Petición.
 * @return WP_REST_Response
 */
function impulsa_cluster_rest_items( $request ) {
	$args = impulsa_cluster_query_args(
		array(
			'display'         => $request['display'],
			'display_setting' => impulsa_cluster_ids( $request['ids'] ),
			'orderby'         => $request['orderby'],
			'rows'            => $request['rows'],
			'parent'          => $request['parent'],
		),
		$request['exclude']
	);
	if ( 'children' === $request['display'] && $args && ! $request['parent'] ) {
		$args['post_parent'] = absint( $request['exclude'] );
	}

	if ( ! $args ) {
		return rest_ensure_response( array() );
	}

	// En una selección manual se ven también borradores/privados que el usuario pueda leer.
	if ( in_array( $request['display'], array( 'proyecto', 'page', 'post' ), true ) ) {
		$args['post_status'] = array( 'publish', 'private', 'future', 'draft', 'pending' );
		$args['perm']        = 'readable';
	}

	$size  = impulsa_cluster_size( $request['size'] );
	$query = new WP_Query( $args );
	$items = array();

	foreach ( $query->posts as $post ) {
		$thumb_id = (int) get_post_thumbnail_id( $post );
		$items[]  = array(
			'id'       => $post->ID,
			'type'     => $post->post_type,
			'status'   => $post->post_status,
			'title'    => html_entity_decode( get_the_title( $post ), ENT_QUOTES, get_bloginfo( 'charset' ) ),
			'link'     => get_permalink( $post ),
			'image_id' => $thumb_id,
			'image'    => $thumb_id ? wp_get_attachment_image_url( $thumb_id, $size ) : '',
			'metric'   => (string) get_post_meta( $post->ID, '_impulsa_metric', true ),
			'kicker'   => impulsa_cluster_kicker( $post ),
		);
	}

	return rest_ensure_response( $items );
}
