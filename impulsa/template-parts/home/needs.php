<?php
/**
 * Necesidades: filas reto → servicio.
 *
 * @package Impulsa
 */

$d = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'necesidades' );
?>
<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
	<div class="wrap">
		<?php impulsa_section_head( $d ); ?>
		<?php if ( $d['items'] ) : ?>
			<div class="needs">
				<?php foreach ( $d['items'] as $impulsa_row ) : ?>
					<div class="need">
						<p><?php echo esc_html( $impulsa_row['need'] ); ?></p>
						<?php if ( $impulsa_row['label'] ) : ?>
							<a class="btn btn--primary btn--sm" href="<?php echo esc_url( $impulsa_row['url'] ? $impulsa_row['url'] : '#' ); ?>"><?php echo esc_html( $impulsa_row['label'] ); ?></a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
