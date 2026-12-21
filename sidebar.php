<?php
/**
 * The default sidebar.
 *
 * The theme's own templates call get_sidebar( 'left' ) or get_sidebar( 'right' )
 * from the content-*.php partials. This file answers the plain get_sidebar()
 * that WooCommerce and other plugins make, so it follows the same layout as
 * the rest of the site rather than always showing the right sidebar.
 *
 * @package Travelify
 */

$travelify_layout = travelify_get_layout();

if ( 'left-sidebar' !== $travelify_layout && 'right-sidebar' !== $travelify_layout ) {
	return;
}

/**
 * travelify_before_primary
 */
do_action( 'travelify_before_primary' );

/**
 * travelify_after_primary
 */
do_action( 'travelify_after_primary' );
?>

<aside id="secondary"<?php echo 'left-sidebar' === $travelify_layout ? ' class="no-margin-left"' : ''; ?> aria-label="<?php echo 'left-sidebar' === $travelify_layout ? esc_attr__( 'Left Sidebar', 'travelify' ) : esc_attr__( 'Right Sidebar', 'travelify' ); ?>">
	<?php get_sidebar( 'left-sidebar' === $travelify_layout ? 'left' : 'right' ); ?>
</aside><!-- #secondary -->
