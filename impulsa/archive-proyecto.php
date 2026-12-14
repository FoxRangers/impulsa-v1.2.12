<?php
/**
 * Listado de casos de éxito.
 *
 * @package Impulsa
 */

get_header();
?>
<header class="page-hero">
	<div class="wrap">
		<h1><?php post_type_archive_title(); ?></h1>
		<?php if ( impulsa_mod( 'cases_text' ) ) : ?>
			<p class="measure"><?php echo esc_html( impulsa_mod( 'cases_text' ) ); ?></p>
		<?php endif; ?>
	</div>
</header>

<section class="section section--mist">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="cases">
				<?php
				$impulsa_i = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/case-card',
						null,
						array(
							'index'  => impulsa_art_index( get_the_ID(), $impulsa_i ),
							'url'    => get_permalink(),
							'title'  => get_the_title(),
							'client' => get_post_meta( get_the_ID(), '_impulsa_client', true ),
							'metric' => get_post_meta( get_the_ID(), '_impulsa_metric', true ),
							'image'  => has_post_thumbnail() ? get_the_post_thumbnail( null, 'impulsa-card', array( 'loading' => 'lazy' ) ) : '',
						)
					);
					$impulsa_i++;
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
