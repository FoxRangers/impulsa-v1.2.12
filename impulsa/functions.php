<?php
/**
 * Impulsa — funciones del tema.
 *
 * @package Impulsa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IMPULSA_VERSION', '1.2.1' );

require get_template_directory() . '/inc/defaults.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/post-types.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/sections.php';
require get_template_directory() . '/inc/blocks.php';
require get_template_directory() . '/inc/cluster.php';
require get_template_directory() . '/inc/setup.php';

/**
 * Configuración básica del tema.
 */
function impulsa_setup() {
	load_theme_textdomain( 'impulsa', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_theme_support( 'editor-styles' );
	add_editor_style( array( impulsa_fonts_url(), 'style.css', 'assets/css/editor.css' ) );

	add_image_size( 'impulsa-card', 800, 600, true );
	add_image_size( 'impulsa-avatar', 160, 160, true );

	register_nav_menus(
		array(
			'primary'          => __( 'Menú principal', 'impulsa' ),
			'footer-company'   => __( 'Pie · Empresa', 'impulsa' ),
			'footer-resources' => __( 'Pie · Servicios', 'impulsa' ),
			'footer-legal'     => __( 'Pie · Legal', 'impulsa' ),
		)
	);
}
add_action( 'after_setup_theme', 'impulsa_setup' );

/**
 * Ancho de contenido.
 */
function impulsa_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'impulsa_content_width', 760 );
}
add_action( 'after_setup_theme', 'impulsa_content_width', 0 );

/**
 * URL de Google Fonts.
 *
 * @return string
 */
function impulsa_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..800&display=swap';
}

/**
 * Precarga de fuentes.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Tipo.
 * @return array
 */
function impulsa_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'impulsa_resource_hints', 10, 2 );

/**
 * Estilos y scripts.
 */
function impulsa_scripts() {
	wp_enqueue_style( 'impulsa-fonts', impulsa_fonts_url(), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'impulsa-style', get_stylesheet_uri(), array( 'impulsa-fonts' ), IMPULSA_VERSION );
	wp_add_inline_style( 'impulsa-style', impulsa_color_css() );

	wp_enqueue_script( 'impulsa-main', get_template_directory_uri() . '/assets/js/main.js', array(), IMPULSA_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'impulsa-main',
		'impulsaL10n',
		array(
			'expand'   => __( 'Abrir submenú', 'impulsa' ),
			'collapse' => __( 'Cerrar submenú', 'impulsa' ),
			'newTab'   => impulsa_sanitize_new_tab( impulsa_mod( 'links_new_tab' ) ),
			'newTabSr' => __( '(se abre en una pestaña nueva)', 'impulsa' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'impulsa_scripts' );

/**
 * CSS de colores elegidos en el Personalizador.
 *
 * @return string
 */
function impulsa_color_css() {
	$primary = sanitize_hex_color( impulsa_mod( 'color_primary' ) );
	$accent  = sanitize_hex_color( impulsa_mod( 'color_accent' ) );
	$css     = '';
	if ( $primary && '#12314f' !== strtolower( $primary ) ) {
		$css .= '--c-primary:' . $primary . ';--c-primary-deep:' . impulsa_shade( $primary, -0.22 ) . ';';
	}
	if ( $accent && '#f47b20' !== strtolower( $accent ) ) {
		$css .= '--c-accent:' . $accent . ';';
	}
	return $css ? ':root{' . $css . '}' : '';
}

/**
 * Oscurece/aclara un color hex.
 *
 * @param string $hex    Color.
 * @param float  $amount -1..1.
 * @return string
 */
function impulsa_shade( $hex, $amount ) {
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$out = '#';
	for ( $i = 0; $i < 3; $i++ ) {
		$c    = hexdec( substr( $hex, $i * 2, 2 ) );
		$c    = $amount < 0 ? $c * ( 1 + $amount ) : $c + ( 255 - $c ) * $amount;
		$out .= str_pad( dechex( (int) max( 0, min( 255, round( $c ) ) ) ), 2, '0', STR_PAD_LEFT );
	}
	return $out;
}

/**
 * Zonas de widgets.
 */
function impulsa_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Barra lateral del blog', 'impulsa' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Se muestra en el blog y las entradas.', 'impulsa' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( 'Pie · Franja de certificaciones', 'impulsa' ),
			'id'            => 'footer-extra',
			'description'   => __( 'Ideal para certificaciones ISO, registros o sellos de calidad.', 'impulsa' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title screen-reader-text">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'impulsa_widgets_init' );

/**
 * Clase extra en el body.
 *
 * @param array $classes Clases.
 * @return array
 */
function impulsa_body_classes( $classes ) {
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'impulsa_body_classes' );

/**
 * Extracto más corto.
 *
 * @return int
 */
function impulsa_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'impulsa_excerpt_length' );

/**
 * Final del extracto.
 *
 * @return string
 */
function impulsa_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'impulsa_excerpt_more' );
