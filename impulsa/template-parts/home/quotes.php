<?php
/**
 * Testimonios en carrusel desplazable.
 *
 * @package Impulsa
 */

$d              = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'testimonios' );
$impulsa_quotes = array();
if ( 'auto' === $d['source'] ) {
	$impulsa_query = new WP_Query(
		array(
			'post_type'      => 'testimonio',
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, (int) $d['count'] ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'no_found_rows'  => true,
		)
	);
	while ( $impulsa_query->have_posts() ) {
		$impulsa_query->the_post();
		$impulsa_quotes[] = array(
			'name'  => get_the_title(),
			'role'  => get_post_meta( get_the_ID(), '_impulsa_role', true ),
			'quote' => wp_strip_all_tags( get_the_content() ),
			'photo' => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'impulsa-avatar' ) : '',
		);
	}
	wp_reset_postdata();
}
if ( ! $impulsa_quotes ) {
	$impulsa_quotes = $d['items'];
}
if ( ! $impulsa_quotes ) {
	return;
}
?>
<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
	<div class="wrap">
		<div class="section-head">
			<h2><?php echo esc_html( $d['title'] ); ?></h2>
			<div class="quotes-nav" data-quotes-nav>
				<button type="button" class="prev"><?php echo impulsa_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Testimonio anterior', 'impulsa' ); ?></span></button>
				<button type="button" class="next"><?php echo impulsa_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Siguiente testimonio', 'impulsa' ); ?></span></button>
			</div>
		</div>
		<div class="quotes" data-quotes tabindex="0" aria-label="<?php esc_attr_e( 'Testimonios', 'impulsa' ); ?>">
			<?php foreach ( $impulsa_quotes as $impulsa_q ) : ?>
				<figure class="quote">
					<blockquote><p><?php echo esc_html( $impulsa_q['quote'] ); ?></p></blockquote>
					<figcaption>
						<?php if ( ! empty( $impulsa_q['photo'] ) ) : ?>
							<img class="quote__avatar" src="<?php echo esc_url( $impulsa_q['photo'] ); ?>" alt="" loading="lazy" width="52" height="52">
						<?php else : ?>
							<span class="quote__initials" aria-hidden="true"><?php echo esc_html( impulsa_initials( $impulsa_q['name'] ) ); ?></span>
						<?php endif; ?>
						<span>
							<span class="quote__name"><?php echo esc_html( $impulsa_q['name'] ); ?></span>
							<?php if ( ! empty( $impulsa_q['role'] ) ) : ?>
								<span class="quote__role"><?php echo esc_html( $impulsa_q['role'] ); ?></span>
							<?php endif; ?>
						</span>
					</figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
