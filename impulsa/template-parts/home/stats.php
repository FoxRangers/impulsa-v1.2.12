<?php
/**
 * Cifras destacadas.
 *
 * @package Impulsa
 */

$d = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'cifras' );
?>
<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
	<div class="wrap">
		<?php impulsa_section_head( $d ); ?>
		<?php if ( $d['items'] ) : ?>
			<ul class="stats" role="list">
				<?php foreach ( $d['items'] as $impulsa_stat ) : ?>
					<li class="stat">
						<span class="stat__value"><?php echo esc_html( $impulsa_stat['value'] ); ?></span>
						<?php if ( $impulsa_stat['label'] ) : ?>
							<span class="stat__label"><?php echo esc_html( $impulsa_stat['label'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
