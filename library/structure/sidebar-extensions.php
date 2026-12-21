<?php
/**
 * Shows the sidebar content.
 *
 */

/****************************************************************************************/

add_action( 'travelify_left_sidebar', 'travelify_display_left_sidebar', 10 );
/**
 * Show widgets of left sidebar.
 *
 * Shows all the widgets that are dragged and dropped on the left Sidebar.
 */
function travelify_display_left_sidebar() {
	dynamic_sidebar( 'travelify_left_sidebar' );
}

/****************************************************************************************/

add_action( 'travelify_right_sidebar', 'travelify_display_right_sidebar', 10 );
/**
 * Show widgets of right sidebar.
 *
 * Shows all the widgets that are dragged and dropped on the right Sidebar.
 */
function travelify_display_right_sidebar() {
	dynamic_sidebar( 'travelify_right_sidebar' );
}

/****************************************************************************************/

add_action( 'travelify_footer_widget', 'travelify_display_footer_widget', 10 );
/**
 * Show widgets on Footer of the theme.
 *
 * Shows all the widgets that are dragged and dropped on the Footer Sidebar.
 */
function travelify_display_footer_widget() {
	if ( is_active_sidebar( 'travelify_footer_widget' ) ) {
		?>
		<div class="widget-wrap">
			<div class="container">
				<div class="widget-area clearfix">
				<?php dynamic_sidebar( 'travelify_footer_widget' ); ?>
				</div><!-- .widget-area -->
			</div><!-- .container -->
		</div><!-- .widget-wrap -->
		<?php
	}
}

?>