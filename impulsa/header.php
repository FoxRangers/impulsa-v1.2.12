<?php
/**
 * Cabecera.
 *
 * @package Impulsa
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Saltar al contenido', 'impulsa' ); ?></a>

<header class="site-header" id="masthead">
	<div class="wrap site-header__bar">
		<div class="site-brand">
			<?php impulsa_brand( 'p' ); ?>
		</div>

		<nav class="main-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Principal', 'impulsa' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'container'      => false,
					'depth'          => 2,
					'fallback_cb'    => 'impulsa_primary_fallback',
				)
			);
			?>
			<?php if ( impulsa_mod( 'header_cta_text' ) ) : ?>
				<div class="mobile-cta">
					<a class="btn btn--accent" href="<?php echo esc_url( impulsa_mod( 'header_cta_url' ) ); ?>"><?php echo esc_html( impulsa_mod( 'header_cta_text' ) ); ?></a>
				</div>
			<?php endif; ?>
		</nav>

		<?php if ( impulsa_mod( 'header_cta_text' ) ) : ?>
			<a class="btn btn--accent btn--sm header-cta" href="<?php echo esc_url( impulsa_mod( 'header_cta_url' ) ); ?>"><?php echo esc_html( impulsa_mod( 'header_cta_text' ) ); ?></a>
		<?php endif; ?>

		<button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
			<span class="menu-toggle__open"><?php echo impulsa_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="menu-toggle__close" hidden><?php echo impulsa_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menú', 'impulsa' ); ?></span>
		</button>
	</div>
</header>

<main id="content" class="site-main">
