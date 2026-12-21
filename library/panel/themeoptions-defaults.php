<?php
/**
 * Contains all the theme option default values
 *
 * Set the default values for all the settings. If no user-defined values
 * is available for any setting, these defaults will be used.
 *
 */

global $travelify_theme_options_defaults;
$travelify_theme_options_defaults = array(
	'disable_slider'       => 0,
	'exclude_slider_post'  => 0,
	'default_layout'       => 'right-sidebar',
	'reset_layout'         => 0,
	'custom_css'           => '',
	'slider_quantity'      => '4',
	'featured_post_slider' => array(),
	'transition_effect'    => 'fade',
	'transition_delay'     => '4',
	'transition_duration'  => '1',
	'social_facebook'      => '',
	'social_twitter'       => '',
	'social_pinterest'     => '',
	'social_vimeo'         => '',
	'social_linkedin'      => '',
	'social_flickr'        => '',
	'social_tumblr'        => '',
	'social_instagram'     => '',
	'social_github'        => '',
	'social_rss'           => '',
	'social_youtube'       => '',
	'customscripts_header' => '',
	'customscripts_footer' => '',
	'feed_url'             => '',
	'front_page_category'  => array(),
	'header_logo'          => '',
	'header_show'          => 'header-text',
	'button_text'          => '',
	'redirect_button_link' => '',
);
global $travelify_theme_options_settings;
$travelify_theme_options_settings = travelify_theme_options_set_defaults( $travelify_theme_options_defaults );
function travelify_theme_options_set_defaults( $travelify_theme_options_defaults ) {
	$travelify_theme_options_settings = array_merge( $travelify_theme_options_defaults, (array) get_option( 'travelify_theme_options', array() ) );
	return apply_filters( 'travelify_theme_options_settings', $travelify_theme_options_settings );
}

add_action( 'customize_preview_init', 'travelify_refresh_theme_options_settings' );
/**
 * Re-read the theme options once the Customizer preview is filtering them.
 *
 * The global above is filled on after_setup_theme, but the Customizer only
 * starts previewing unsaved option values on wp_loaded, just before this
 * action. Without re-reading, every travelify_theme_options[...] control
 * (header display, layout, slider, social links, ...) showed the saved
 * value in the preview instead of the one being edited.
 */
function travelify_refresh_theme_options_settings() {
	global $travelify_theme_options_settings, $travelify_theme_options_defaults;

	$travelify_theme_options_settings = travelify_theme_options_set_defaults( $travelify_theme_options_defaults );
}
