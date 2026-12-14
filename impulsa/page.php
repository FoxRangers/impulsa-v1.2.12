<?php
/**
 * Página.
 *
 * @package Impulsa
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Páginas con ficha de proyecto (p. ej. hijas de «Proyectos»): diseño de proyecto.
	if ( impulsa_is_project_page() ) {
		get_template_part( 'template-parts/project' );
		continue;
	}

	// Páginas hechas con secciones de Impulsa: a todo el ancho, sin cabecera de página.
	if ( impulsa_has_sections() ) {
		echo '<div class="impulsa-page">';
		the_content();
		echo '</div>';
		continue;
	}
	?>
	<header class="page-hero">
		<div class="wrap">
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="measure"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</header>

	<div class="content-area">
		<div class="wrap layout layout--full">
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>
		</div>
	</div>
	<?php
endwhile;

get_footer();
