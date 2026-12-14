<?php
/**
 * Barra lateral.
 *
 * @package Impulsa
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>
<aside class="sidebar" aria-label="<?php esc_attr_e( 'Barra lateral', 'impulsa' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
