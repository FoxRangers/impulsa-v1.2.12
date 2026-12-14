<?php
/**
 * Muro de logos de clientes.
 *
 * @package Impulsa
 */

$d = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'clientes' );
?>
<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
	<div class="wrap">
		<?php if ( $d['title'] ) : ?>
			<div class="section-head section-head--stack">
				<h2><?php echo esc_html( $d['title'] ); ?></h2>
			</div>
		<?php endif; ?>
		<?php if ( $d['items'] ) : ?>
			<ul class="clients" role="list">
				<?php foreach ( $d['items'] as $impulsa_client ) : ?>
					<li class="client">
						<?php if ( $impulsa_client['logo'] ) : ?>
							<img src="<?php echo esc_url( $impulsa_client['logo'] ); ?>" alt="<?php echo esc_attr( $impulsa_client['name'] ); ?>" loading="lazy">
						<?php else : ?>
							<span><?php echo esc_html( $impulsa_client['name'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
