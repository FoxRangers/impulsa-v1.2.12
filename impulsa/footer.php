<?php
/**
 * Pie de página.
 *
 * @package Impulsa
 */

?>
</main>

<?php
// Banda final global, salvo en el 404 o si la página ya tiene su propia banda como bloque.
if ( impulsa_mod( 'cta_show' ) && ! is_404() && ! ( is_singular() && has_block( 'impulsa/llamada' ) ) ) {
	impulsa_render_section( 'llamada' );
}
?>

<footer class="site-footer" id="contacto">
	<div class="wrap">
		<div class="footer-grid">
			<div class="footer-brand">
				<?php impulsa_brand( 'p' ); ?>
				<?php if ( impulsa_mod( 'footer_about' ) ) : ?>
					<p class="measure"><?php echo esc_html( impulsa_mod( 'footer_about' ) ); ?></p>
				<?php endif; ?>
				<ul class="footer-contact">
					<?php if ( impulsa_mod( 'footer_address' ) ) : ?>
						<li><?php echo impulsa_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( impulsa_mod( 'footer_address' ) ); ?></span></li>
					<?php endif; ?>
					<?php if ( impulsa_mod( 'footer_email' ) ) : ?>
						<li><?php echo impulsa_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( impulsa_mod( 'footer_email' ) ) ); ?>"><?php echo esc_html( antispambot( impulsa_mod( 'footer_email' ) ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( impulsa_mod( 'footer_phone' ) ) : ?>
						<li><?php echo impulsa_icon( 'phone' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', impulsa_mod( 'footer_phone' ) ) ); ?>"><?php echo esc_html( impulsa_mod( 'footer_phone' ) ); ?></a></li>
					<?php endif; ?>
				</ul>
				<div class="social">
					<?php
					$networks = array(
						'linkedin'  => 'LinkedIn',
						'instagram' => 'Instagram',
						'facebook'  => 'Facebook',
						'x'         => 'X',
						'youtube'   => 'YouTube',
					);
					foreach ( $networks as $net => $label ) :
						$url = impulsa_mod( 'social_' . $net );
						if ( ! $url ) {
							continue;
						}
						?>
						<a href="<?php echo esc_url( $url ); ?>" rel="noopener" target="_blank"><?php echo impulsa_icon( $net ); // phpcs:ignore ?><span class="screen-reader-text"><?php echo esc_html( $label ); ?></span></a>
					<?php endforeach; ?>
				</div>
			</div>

			<?php
			impulsa_footer_menu( 'footer-company', __( 'Empresa', 'impulsa' ), array( __( 'Nosotros', 'impulsa' ), __( 'Proyectos', 'impulsa' ), __( 'Trabaja con nosotros', 'impulsa' ), __( 'Blog', 'impulsa' ), __( 'Contacto', 'impulsa' ) ) );
			impulsa_footer_menu( 'footer-resources', __( 'Servicios', 'impulsa' ), array( __( 'Edificaciones', 'impulsa' ), __( 'Obras viales', 'impulsa' ), __( 'Saneamiento', 'impulsa' ), __( 'Expedientes técnicos', 'impulsa' ), __( 'Supervisión de obra', 'impulsa' ) ) );
			impulsa_footer_menu( 'footer-legal', __( 'Legal', 'impulsa' ), array( __( 'Aviso legal', 'impulsa' ), __( 'Política de privacidad', 'impulsa' ), __( 'Libro de reclamaciones', 'impulsa' ) ) );
			?>
		</div>

		<?php if ( is_active_sidebar( 'footer-extra' ) ) : ?>
			<div class="footer-extra">
				<?php dynamic_sidebar( 'footer-extra' ); ?>
			</div>
		<?php endif; ?>

		<div class="footer-bottom">
			<span>
				<?php
				$copy = impulsa_mod( 'footer_copy' );
				echo $copy ? esc_html( $copy ) : esc_html( '© ' . gmdate( 'Y' ) . ' ' . get_bloginfo( 'name' ) );
				?>
			</span>
			<span><?php echo esc_html( impulsa_mod( 'footer_tagline' ) ); ?></span>
		</div>
	</div>
</footer>

<button class="to-top" type="button"><?php echo impulsa_icon( 'arrow' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Volver arriba', 'impulsa' ); ?></span></button>

<?php wp_footer(); ?>
</body>
</html>
