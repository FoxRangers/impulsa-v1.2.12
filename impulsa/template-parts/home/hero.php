<?php
/**
 * Hero de portada con plano técnico (elevación de pórtico con cotas y cajetín).
 *
 * @package Impulsa
 */

$d              = ( isset( $args['_ok'] ) ) ? $args : impulsa_section_args( 'hero' );
$impulsa_clients = $d['show_logos'] ? $d['logos'] : array();
$impulsa_height  = $d['plan_height'];
$impulsa_span    = $d['plan_span'];
?>
<section<?php echo impulsa_section_attrs( $d, 'hero' ); // phpcs:ignore ?>>
	<div class="wrap">
		<div class="hero__grid">
			<div class="hero__copy">
				<?php if ( $d['kicker'] ) : ?>
					<p class="hero__kicker"><?php echo esc_html( $d['kicker'] ); ?></p>
				<?php endif; ?>
				<h1 class="hero__title"><?php echo esc_html( $d['title'] ); ?></h1>
				<?php if ( $d['text'] ) : ?>
					<p class="hero__text"><?php echo esc_html( $d['text'] ); ?></p>
				<?php endif; ?>
				<div class="hero__actions">
					<?php if ( $d['btn1_text'] ) : ?>
						<a class="btn btn--accent" href="<?php echo esc_url( $d['btn1_url'] ); ?>"><?php echo esc_html( $d['btn1_text'] ); ?></a>
					<?php endif; ?>
					<?php if ( $d['btn2_text'] ) : ?>
						<a class="btn btn--ghost" href="<?php echo esc_url( $d['btn2_url'] ); ?>"><?php echo esc_html( $d['btn2_text'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<figure class="plan">
				<svg class="plan__svg" viewBox="0 0 560 450" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: nombre del proyecto. */ __( 'Plano de elevación: %s', 'impulsa' ), $d['plan_project'] ) ); ?>">
					<!-- Ejes -->
					<g class="plan__axes">
						<line x1="90" y1="54" x2="90" y2="392" />
						<line x1="210" y1="54" x2="210" y2="392" />
						<line x1="330" y1="54" x2="330" y2="392" />
						<line x1="450" y1="54" x2="450" y2="392" />
					</g>
					<g class="plan__axis-tags">
						<circle cx="90" cy="38" r="15" /><text x="90" y="43">A</text>
						<circle cx="210" cy="38" r="15" /><text x="210" y="43">B</text>
						<circle cx="330" cy="38" r="15" /><text x="330" y="43">C</text>
						<circle cx="450" cy="38" r="15" /><text x="450" y="43">D</text>
					</g>

					<!-- Terreno -->
					<g class="plan__ground">
						<line class="plan__draw" style="--d:0s" x1="20" y1="350" x2="520" y2="350" pathLength="1" />
						<path d="M30 350l-12 12M60 350l-12 12M120 350l-12 12M150 350l-12 12M180 350l-12 12M240 350l-12 12M270 350l-12 12M300 350l-12 12M360 350l-12 12M390 350l-12 12M420 350l-12 12M480 350l-12 12M510 350l-12 12" />
					</g>

					<!-- Zapatas -->
					<g class="plan__frame">
						<path class="plan__draw" style="--d:.15s" pathLength="1" d="M66 350v26h48v-26M186 350v26h48v-26M306 350v26h48v-26M426 350v26h48v-26" />
						<!-- Columnas -->
						<path class="plan__draw plan__draw--strong" style="--d:.35s" pathLength="1" d="M90 350V86M210 350V86M330 350V86M450 350V86" />
						<!-- Losas -->
						<path class="plan__draw plan__draw--strong" style="--d:.75s" pathLength="1" d="M78 284H462M78 218H462M78 152H462M78 86H462" />
						<!-- Parapeto -->
						<path class="plan__draw" style="--d:1.1s" pathLength="1" d="M78 86V70H462V86" />
						<!-- Arriostres (vanos) -->
						<path class="plan__draw plan__draw--thin" style="--d:1.25s" pathLength="1" d="M210 350L330 284M210 284L330 350" />
					</g>

					<!-- Cota vertical -->
					<g class="plan__dim">
						<path class="plan__draw plan__draw--thin" style="--d:1.4s" pathLength="1" d="M462 70H512M462 350H512M500 70V350" />
						<path d="M494 76l12-12M494 356l12-12" />
						<text class="plan__dim-text" x="0" y="0" transform="translate(522 214) rotate(-90)"><?php echo esc_html( $impulsa_height ); ?></text>
					</g>

					<!-- Cotas horizontales -->
					<g class="plan__dim">
						<path class="plan__draw plan__draw--thin" style="--d:1.5s" pathLength="1" d="M90 392v26M210 392v26M330 392v26M450 392v26M90 410H450" />
						<path d="M84 416l12-12M204 416l12-12M324 416l12-12M444 416l12-12" />
						<text class="plan__dim-text" x="150" y="402"><?php echo esc_html( $impulsa_span ); ?></text>
						<text class="plan__dim-text" x="270" y="402"><?php echo esc_html( $impulsa_span ); ?></text>
						<text class="plan__dim-text" x="390" y="402"><?php echo esc_html( $impulsa_span ); ?></text>
					</g>

					<!-- Niveles -->
					<g class="plan__levels">
						<text x="22" y="281">+3.15</text>
						<text x="22" y="215">+6.30</text>
						<text x="22" y="149">+9.45</text>
					</g>
				</svg>

				<figcaption class="plan__block">
					<span class="plan__cell plan__cell--wide"><small><?php esc_html_e( 'Proyecto', 'impulsa' ); ?></small><?php echo esc_html( $d['plan_project'] ); ?></span>
					<span class="plan__cell"><small><?php esc_html_e( 'Escala', 'impulsa' ); ?></small><?php echo esc_html( $d['plan_scale'] ); ?></span>
					<span class="plan__cell plan__cell--sheet"><small><?php esc_html_e( 'Lámina', 'impulsa' ); ?></small><?php echo esc_html( $d['plan_sheet'] ); ?></span>
				</figcaption>
			</figure>
		</div>

		<?php if ( $impulsa_clients ) : ?>
			<div class="hero__logos">
				<?php if ( $d['logos_label'] ) : ?>
					<p class="hero__logos-label"><?php echo esc_html( $d['logos_label'] ); ?></p>
				<?php endif; ?>
				<div class="marquee">
					<div class="marquee__track">
						<?php
						foreach ( array( false, true ) as $impulsa_dup ) :
							foreach ( $impulsa_clients as $impulsa_line ) :
								$impulsa_name                        = $impulsa_line['name'];
								$impulsa_logo                        = $impulsa_line['logo'];
								$impulsa_hidden                     = $impulsa_dup ? ' aria-hidden="true"' : '';
								if ( $impulsa_logo ) :
									?>
									<div class="logo-item"<?php echo $impulsa_hidden; // phpcs:ignore ?>><img src="<?php echo esc_url( $impulsa_logo ); ?>" alt="<?php echo esc_attr( $impulsa_dup ? '' : $impulsa_name ); ?>" loading="lazy"></div>
								<?php else : ?>
									<div class="logo-item logo-item--text"<?php echo $impulsa_hidden; // phpcs:ignore ?>><?php echo esc_html( $impulsa_name ); ?></div>
									<?php
								endif;
							endforeach;
						endforeach;
						?>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
