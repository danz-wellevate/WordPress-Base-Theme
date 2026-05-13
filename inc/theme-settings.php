<?php
/**
 * Theme default settings
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

// ACF compatibility stubs — prevents fatal errors when ACF plugin is not active.
if ( ! function_exists( 'get_field' ) ) {
	function get_field( $field_name, $post_id = false, $format_value = true ) { return null; }
}
if ( ! function_exists( 'have_rows' ) ) {
	function have_rows( $field_name, $post_id = false ) { return false; }
}
if ( ! function_exists( 'get_sub_field' ) ) {
	function get_sub_field( $field_name, $format_value = true ) { return null; }
}
if ( ! function_exists( 'the_row' ) ) {
	function the_row() { return false; }
}
if ( ! function_exists( 'acf_add_options_page' ) ) {
	function acf_add_options_page( $args = array() ) { return false; }
}
if ( ! function_exists( 'acf_add_options_sub_page' ) ) {
	function acf_add_options_sub_page( $args = array() ) { return false; }
}

if ( ! function_exists( 'theme_setup_default_settings' ) ) {
	function theme_setup_default_settings() {
		$defaults = theme_get_default_settings();
		$settings = get_theme_mods();
		foreach ( $defaults as $setting_id => $default_value ) {
			if ( ! isset( $settings[ $setting_id ] ) ) {
				set_theme_mod( $setting_id, $default_value );
			}
		}
	}
}

if ( ! function_exists( 'theme_get_default_settings' ) ) {
	function theme_get_default_settings() {
		$defaults = array(
			'theme_sidebar_position' => 'none',
		);
		return apply_filters( 'theme_default_settings', $defaults );
	}
}
