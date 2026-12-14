<?php
/**
 * Tarjeta de proyecto (también la usan las tarjetas del Clúster).
 *
 * @package Impulsa
 *
 * @var array $args index, wide, url, title, html, client, metric, excerpt, image, link, heading, more.
 */

$impulsa_args = wp_parse_args(
	$args,
	array(
		'index'   => 0,
		'wide'    => false,
		'url'     => '',
		'title'   => '',
		'html'    => false,
		'client'  => '',
		'metric'  => '',
		'excerpt' => '',
		'image'   => '',
		'link'    => '',
		'heading' => 'h3',
		'more'    => '',
	)
);
$impulsa_tag     = $impulsa_args['url'] ? 'a' : 'article';
$impulsa_href    = $impulsa_args['url'] ? ' href="' . esc_url( $impulsa_args['url'] ) . '"' . $impulsa_args['link'] : '';
$impulsa_class   = 'case' . ( $impulsa_args['wide'] ? ' case--wide' : '' );
$impulsa_heading = in_array( $impulsa_args['heading'], array( 'h2', 'h3', 'h4', 'h5', 'h6', 'p' ), true ) ? $impulsa_args['heading'] : 'h3';
$impulsa_title   = $impulsa_args['html'] ? $impulsa_args['title'] : esc_html( $impulsa_args['title'] );
?>
<<?php echo esc_html( $impulsa_tag ); ?> class="<?php echo esc_attr( $impulsa_class ); ?>"<?php echo $impulsa_href; // phpcs:ignore ?>>
	<div class="case__media">
		<?php if ( $impulsa_args['image'] ) : ?>
			<?php echo $impulsa_args['image']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $impulsa_args['metric'] ) : ?>
				<span class="case__metric case__metric--over"><?php echo esc_html( $impulsa_args['metric'] ); ?></span>
			<?php endif; ?>
		<?php else : ?>
			<div class="case__placeholder">
				<?php echo impulsa_case_art( (int) $impulsa_args['index'] ); // phpcs:ignore ?>
				<?php if ( $impulsa_args['metric'] ) : ?>
					<span class="case__metric"><?php echo esc_html( $impulsa_args['metric'] ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="case__body">
		<?php if ( $impulsa_args['client'] ) : ?>
			<span class="case__client"><?php echo esc_html( $impulsa_args['client'] ); ?></span>
		<?php endif; ?>
		<<?php echo esc_html( $impulsa_heading ); ?> class="case__title"><?php echo $impulsa_title; // phpcs:ignore -- escapado o filtrado con wp_kses. ?></<?php echo esc_html( $impulsa_heading ); ?>>
		<?php if ( $impulsa_args['excerpt'] ) : ?>
			<p class="case__excerpt"><?php echo esc_html( $impulsa_args['excerpt'] ); ?></p>
		<?php endif; ?>
		<?php if ( $impulsa_args['url'] ) : ?>
			<span class="case__more"><?php echo esc_html( $impulsa_args['more'] ? $impulsa_args['more'] : __( 'Ver proyecto', 'impulsa' ) ); ?><?php echo impulsa_icon( 'arrow' ); // phpcs:ignore ?></span>
		<?php endif; ?>
	</div>
</<?php echo esc_html( $impulsa_tag ); ?>>
