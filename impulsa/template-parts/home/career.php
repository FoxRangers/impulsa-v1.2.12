<?php
/**
 * Sección de empleo.
 *
 * @package Impulsa
 */

$d             = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'empleo' );
$impulsa_image = $d['image'];
$impulsa_perks = impulsa_lines( $d['perks'] );
?>
<section<?php echo impulsa_section_attrs( $d ); // phpcs:ignore ?>>
	<div class="wrap split<?php echo $d['reverse'] ? ' split--reverse' : ''; ?>">
		<div class="split__media<?php echo $impulsa_image ? '' : ' split__media--empty'; ?>">
			<?php if ( $impulsa_image ) : ?>
				<img src="<?php echo esc_url( $impulsa_image ); ?>" alt="" loading="lazy">
			<?php else : ?>
				<svg viewBox="0 0 200 140" aria-hidden="true" focusable="false">
					<g fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round">
						<path d="M40 96h120" stroke-width="5" />
						<path d="M52 96c0-34 20-54 48-54s48 20 48 54" />
						<path d="M86 44v-8h28v8M100 36v52" />
						<path d="M70 58c-6 10-8 22-8 38M130 58c6 10 8 22 8 38" stroke-width="2" />
						<path d="M30 118h140" stroke-dasharray="10 6" stroke-width="2" />
					</g>
				</svg>
			<?php endif; ?>
		</div>
		<div>
			<?php if ( $d['title'] ) : ?>
				<h2><?php echo esc_html( $d['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( $d['text'] ) : ?>
				<p class="lead"><?php echo esc_html( $d['text'] ); ?></p>
			<?php endif; ?>
			<?php if ( $impulsa_perks ) : ?>
				<ul class="perks">
					<?php foreach ( $impulsa_perks as $impulsa_perk ) : ?>
						<li><?php echo esc_html( $impulsa_perk ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $d['btn_text'] ) : ?>
				<a class="btn btn--primary" href="<?php echo esc_url( $d['btn_url'] ); ?>"><?php echo esc_html( $d['btn_text'] ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
