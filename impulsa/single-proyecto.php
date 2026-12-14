<?php
/**
 * Proyecto individual.
 *
 * @package Impulsa
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/project' );
endwhile;

get_footer();
