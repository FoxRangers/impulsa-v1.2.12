<?php
/**
 * Página de un proyecto: cabecera con la imagen destacada, ficha, contenido y otros proyectos.
 *
 * La usan los proyectos (menú «Proyectos») y las páginas con ficha de proyecto
 * (por ejemplo, páginas hijas de una página «Proyectos»).
 *
 * @package Impulsa
 */

$impulsa_id     = get_the_ID();
$impulsa_client = get_post_meta( $impulsa_id, '_impulsa_client', true );
$impulsa_metric = get_post_meta( $impulsa_id, '_impulsa_metric', true );
$impulsa_label  = get_post_meta( $impulsa_id, '_impulsa_metric_label', true );
$impulsa_place  = get_post_meta( $impulsa_id, '_impulsa_service', true );
$impulsa_year   = get_post_meta( $impulsa_id, '_impulsa_year', true );
$impulsa_type   = get_post_meta( $impulsa_id, '_impulsa_type', true );
$impulsa_types  = impulsa_work_types();
$impulsa_is_cpt = 'proyecto' === get_post_type();
$impulsa_parent = $impulsa_is_cpt ? 0 : wp_get_post_parent_id( $impulsa_id );

if ( $impulsa_is_cpt ) {
	$impulsa_back_url   = get_post_type_archive_link( 'proyecto' );
	$impulsa_back_label = __( 'Todos los proyectos', 'impulsa' );
} elseif ( $impulsa_parent ) {
	$impulsa_back_url   = get_permalink( $impulsa_parent );
	$impulsa_back_label = get_the_title( $impulsa_parent );
} else {
	$impulsa_back_url = '';
}

$impulsa_facts = array();
if ( $impulsa_metric ) {
	$impulsa_facts[] = array( $impulsa_metric, $impulsa_label ? $impulsa_label : __( 'Cifra clave', 'impulsa' ) );
}
if ( $impulsa_place ) {
	$impulsa_facts[] = array( $impulsa_place, __( 'Ubicación', 'impulsa' ) );
}
if ( $impulsa_year ) {
	$impulsa_facts[] = array( $impulsa_year, __( 'Entrega', 'impulsa' ) );
}
if ( $impulsa_type && isset( $impulsa_types[ $impulsa_type ] ) ) {
	$impulsa_facts[] = array( $impulsa_types[ $impulsa_type ], __( 'Tipo de obra', 'impulsa' ) );
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'project' ); ?>>
	<header class="project-hero<?php echo has_post_thumbnail() ? ' has-image' : ''; ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="project-hero__image"><?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) ); ?></div>
		<?php else : ?>
			<div class="project-hero__image project-hero__image--art"><?php echo impulsa_case_art( impulsa_art_index( $impulsa_id ) ); // phpcs:ignore ?></div>
		<?php endif; ?>
		<div class="wrap project-hero__inner">
			<?php if ( $impulsa_back_url ) : ?>
				<a class="project-hero__back" href="<?php echo esc_url( $impulsa_back_url ); ?>"><?php echo impulsa_icon( 'arrow' ); // phpcs:ignore ?><?php echo esc_html( $impulsa_back_label ); ?></a>
			<?php endif; ?>
			<?php if ( $impulsa_client ) : ?>
				<p class="project-hero__kicker"><?php echo esc_html( $impulsa_client ); ?></p>
			<?php endif; ?>
			<h1 class="project-hero__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="project-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( $impulsa_facts ) : ?>
		<div class="project-facts">
			<dl class="wrap project-facts__list">
				<?php foreach ( $impulsa_facts as $impulsa_fact ) : ?>
					<div class="project-fact">
						<dt><?php echo esc_html( $impulsa_fact[1] ); ?></dt>
						<dd><?php echo esc_html( $impulsa_fact[0] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	<?php endif; ?>

	<div class="content-area">
		<div class="wrap layout layout--full">
			<div class="entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</div>

	<?php
	// Otros proyectos: los demás del menú Proyectos, o las páginas hermanas.
	if ( $impulsa_is_cpt ) {
		$impulsa_others = impulsa_cluster_cards(
			array(
				'display' => 'proyecto-all',
				'rows'    => 3,
				'orderby' => 'menu_order_asc',
			),
			$impulsa_id
		);
	} elseif ( $impulsa_parent ) {
		$impulsa_others = impulsa_cluster_cards(
			array(
				'display' => 'children',
				'parent'  => $impulsa_parent,
				'rows'    => 4,
				'orderby' => 'menu_order_asc',
			),
			$impulsa_id
		);
		$impulsa_others = array_values(
			array_filter(
				$impulsa_others,
				static function ( $card ) {
					return get_permalink() !== $card['url'];
				}
			)
		);
		$impulsa_others = array_slice( $impulsa_others, 0, 3 );
	} else {
		$impulsa_others = array();
	}

	if ( $impulsa_others ) :
		?>
		<section class="section section--mist project-others">
			<div class="wrap">
				<div class="section-head">
					<h2><?php esc_html_e( 'Otros proyectos', 'impulsa' ); ?></h2>
					<?php if ( $impulsa_back_url ) : ?>
						<p class="lead"><a href="<?php echo esc_url( $impulsa_back_url ); ?>"><?php esc_html_e( 'Ver todos', 'impulsa' ); ?></a></p>
					<?php endif; ?>
				</div>
				<?php echo impulsa_cards_grid( $impulsa_others, 3 ); // phpcs:ignore ?>
			</div>
		</section>
	<?php endif; ?>
</article>
