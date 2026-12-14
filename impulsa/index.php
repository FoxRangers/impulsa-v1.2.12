<?php
/**
 * Plantilla principal: blog, archivos y búsqueda.
 *
 * @package Impulsa
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	$impulsa_heading = single_post_title( '', false );
	$impulsa_sub     = '';
} elseif ( is_search() ) {
	/* translators: %s: término buscado. */
	$impulsa_heading = sprintf( __( 'Resultados para “%s”', 'impulsa' ), get_search_query() );
	$impulsa_sub     = '';
} elseif ( is_archive() ) {
	$impulsa_heading = wp_strip_all_tags( get_the_archive_title() );
	$impulsa_sub     = wp_strip_all_tags( get_the_archive_description() );
} else {
	$impulsa_heading = __( 'Blog', 'impulsa' );
	$impulsa_sub     = get_bloginfo( 'description' );
}
?>

<header class="page-hero">
	<div class="wrap">
		<h1><?php echo esc_html( $impulsa_heading ); ?></h1>
		<?php if ( $impulsa_sub ) : ?>
			<p><?php echo esc_html( $impulsa_sub ); ?></p>
		<?php endif; ?>
	</div>
</header>

<div class="content-area">
	<div class="wrap layout<?php echo is_active_sidebar( 'sidebar-1' ) ? '' : ' layout--full'; ?>">
		<div>
			<?php if ( have_posts() ) : ?>
				<div class="post-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>
				</div>
				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 1,
						'prev_text' => __( 'Anterior', 'impulsa' ),
						'next_text' => __( 'Siguiente', 'impulsa' ),
					)
				);
			else :
				get_template_part( 'template-parts/content', 'none' );
			endif;
			?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</div>

<?php
get_footer();
