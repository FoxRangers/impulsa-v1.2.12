<?php
/**
 * Servicios: columnas con listas.
 *
 * @package Impulsa
 */

$d = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'servicios' );
?>
<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
	<div class="wrap">
		<?php impulsa_section_head( $d ); ?>

		<?php if ( $d['items'] ) : ?>
			<div class="services services--c<?php echo (int) impulsa_grid_cols( count( $d['items'] ), 5 ); ?>">
				<?php
				foreach ( $d['items'] as $impulsa_col ) :
					$impulsa_items = impulsa_lines( $impulsa_col['list'] );
					?>
					<div class="service">
						<h3 class="service__title">
							<?php if ( $impulsa_col['url'] && '#' !== $impulsa_col['url'] ) : ?>
								<a href="<?php echo esc_url( $impulsa_col['url'] ); ?>"><?php echo esc_html( $impulsa_col['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $impulsa_col['title'] ); ?>
							<?php endif; ?>
						</h3>
						<?php if ( $impulsa_items ) : ?>
							<ul>
								<?php foreach ( $impulsa_items as $impulsa_item ) : ?>
									<li><?php echo esc_html( $impulsa_item ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
