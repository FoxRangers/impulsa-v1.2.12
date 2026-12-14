<?php
/**
 * Proceso de obra en etapas numeradas.
 *
 * @package Impulsa
 */

$d = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'proceso' );
?>
<section<?php echo impulsa_section_attrs( $d, 'section process-section' ); // phpcs:ignore ?>>
	<div class="wrap">
		<?php impulsa_section_head( $d ); ?>
		<?php if ( $d['items'] ) : ?>
			<ol class="process process--c<?php echo (int) impulsa_grid_cols( count( $d['items'] ), 4 ); ?>">
				<?php foreach ( $d['items'] as $impulsa_i => $impulsa_step ) : ?>
					<li class="step">
						<span class="step__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $impulsa_i + 1 ) ); ?></span>
						<h3 class="step__title"><?php echo esc_html( $impulsa_step['title'] ); ?></h3>
						<?php if ( $impulsa_step['text'] ) : ?>
							<p><?php echo esc_html( $impulsa_step['text'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
