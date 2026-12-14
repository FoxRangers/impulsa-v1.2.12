<?php
/**
 * Sección libre: cabecera opcional + bloques interiores.
 *
 * @package Impulsa
 */

$d = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'seccion' );
?>
<section<?php echo impulsa_section_attrs( $d, 'section section--free' ); // phpcs:ignore ?>>
	<div class="wrap">
		<?php impulsa_section_head( $d ); ?>
		<div class="free-content">
			<?php echo $d['content']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML de bloques ya filtrado por WordPress. ?>
		</div>
	</div>
</section>
