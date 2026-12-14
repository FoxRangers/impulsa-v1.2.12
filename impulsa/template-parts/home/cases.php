<?php
/**
 * Proyectos ejecutados: desde el menú Proyectos o escritos en el bloque.
 *
 * @package Impulsa
 */

$d             = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'proyectos' );

/*
 * Versión con Clúster: la sección contiene un bloque Clúster (proyectos, páginas hijas…)
 * que ya trae sus tarjetas con imagen destacada y enlace a cada página.
 */
if ( '' !== trim( wp_strip_all_tags( $d['content'], true ) ) || false !== strpos( $d['content'], 'class="cases' ) ) :
	$impulsa_has_projects = (int) wp_count_posts( 'proyecto' )->publish > 0;
	?>
	<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
		<div class="wrap">
			<?php impulsa_section_head( $d ); ?>
			<?php echo $d['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML del bloque Clúster. ?>
			<?php if ( $d['btn_text'] && $impulsa_has_projects ) : ?>
				<p class="cases-more"><a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'proyecto' ) ); ?>"><?php echo esc_html( $d['btn_text'] ); ?></a></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return;
endif;

// Versión 1.1 (sin Clúster) y portada clásica del Personalizador.
$impulsa_cards = array();
$impulsa_auto  = false;

if ( 'auto' === $d['source'] ) {
	$impulsa_query = new WP_Query(
		array(
			'post_type'           => 'proyecto',
			'post_status'         => 'publish',
			'posts_per_page'      => max( 1, (int) $d['count'] ),
			'orderby'             => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	$impulsa_i     = 0;
	while ( $impulsa_query->have_posts() ) {
		$impulsa_query->the_post();
		$impulsa_cards[] = array(
			'index'  => impulsa_art_index( get_the_ID(), $impulsa_i ),
			'url'    => get_permalink(),
			'title'  => get_the_title(),
			'client' => get_post_meta( get_the_ID(), '_impulsa_client', true ),
			'metric' => get_post_meta( get_the_ID(), '_impulsa_metric', true ),
			'image'  => has_post_thumbnail() ? get_the_post_thumbnail( null, 'impulsa-card', array( 'loading' => 'lazy' ) ) : '',
		);
		$impulsa_i++;
	}
	wp_reset_postdata();
	$impulsa_auto = (bool) $impulsa_cards;
}

if ( ! $impulsa_cards ) {
	$impulsa_types = array_keys( impulsa_work_types() );
	foreach ( $d['items'] as $impulsa_i => $impulsa_item ) {
		$impulsa_pos     = array_search( $impulsa_item['type'], $impulsa_types, true );
		$impulsa_cards[] = array(
			'index'  => false === $impulsa_pos ? $impulsa_i : $impulsa_pos,
			'url'    => $impulsa_item['url'],
			'title'  => $impulsa_item['title'],
			'client' => $impulsa_item['client'],
			'metric' => $impulsa_item['metric'],
			'image'  => $impulsa_item['image'] ? '<img src="' . esc_url( $impulsa_item['image'] ) . '" alt="" loading="lazy">' : '',
		);
	}
}

// La primera tarjeta ocupa dos columnas solo si así la cuadrícula de 3 queda completa.
$impulsa_wide = ( 0 === ( count( $impulsa_cards ) + 1 ) % 3 );
?>
<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
	<div class="wrap">
		<?php impulsa_section_head( $d ); ?>

		<?php if ( $impulsa_cards ) : ?>
			<div class="cases">
				<?php
				foreach ( $impulsa_cards as $impulsa_i => $impulsa_card ) {
					$impulsa_card['wide'] = $impulsa_wide && 0 === $impulsa_i;
					get_template_part( 'template-parts/case-card', null, $impulsa_card );
				}
				?>
			</div>
		<?php endif; ?>

		<?php if ( $impulsa_auto && $d['btn_text'] ) : ?>
			<p class="cases-more"><a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'proyecto' ) ); ?>"><?php echo esc_html( $d['btn_text'] ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
