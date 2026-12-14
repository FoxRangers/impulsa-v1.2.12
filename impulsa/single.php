<?php
/**
 * Entrada individual.
 *
 * @package Impulsa
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-hero">
		<div class="wrap">
			<?php impulsa_posted_on(); ?>
			<h1><?php the_title(); ?></h1>
		</div>
	</header>

	<div class="content-area">
		<div class="wrap layout<?php echo is_active_sidebar( 'sidebar-1' ) ? '' : ' layout--full'; ?>">
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
				<div class="entry-content">
					<?php
					the_tags( '<p class="meta">' . esc_html__( 'Etiquetas: ', 'impulsa' ), ', ', '</p>' );
					the_post_navigation(
						array(
							'prev_text' => '<span class="meta">' . esc_html__( 'Anterior', 'impulsa' ) . '</span><br>%title',
							'next_text' => '<span class="meta">' . esc_html__( 'Siguiente', 'impulsa' ) . '</span><br>%title',
						)
					);
					?>
				</div>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
