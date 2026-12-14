<?php
/**
 * Banda de llamada a la acción.
 *
 * Se usa como bloque y, antes del pie, en todo el sitio (Personalizar › Portada: Llamada final).
 *
 * @package Impulsa
 */

$d = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'llamada' );
?>
<section<?php echo impulsa_section_attrs( $d, 'cta-band' ); // phpcs:ignore ?>>
	<div class="wrap cta-band__inner">
		<h2><?php echo esc_html( $d['title'] ); ?></h2>
		<?php if ( $d['btn_text'] ) : ?>
			<a class="btn btn--ink" href="<?php echo esc_url( $d['btn_url'] ); ?>"><?php echo esc_html( $d['btn_text'] ); ?></a>
		<?php endif; ?>
	</div>
</section>
