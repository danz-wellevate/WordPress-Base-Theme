<?php
/**
 * Custom hooks
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'theme_site_info' ) ) {
	function theme_site_info() {
		do_action( 'theme_site_info' );
	}
}

add_action( 'theme_site_info', 'theme_add_site_info' );

if ( ! function_exists( 'theme_add_site_info' ) ) {
	function theme_add_site_info() {
		$the_theme = wp_get_theme();

		$site_info = sprintf(
			'<a href="%1$s">%2$s</a><span class="sep"> | </span>%3$s',
			esc_url( __( 'https://wordpress.org/', 'base-theme' ) ),
			sprintf(
				esc_html__( 'Proudly powered by %s', 'base-theme' ),
				'WordPress'
			),
			sprintf(
				esc_html__( 'Theme: %s', 'base-theme' ),
				$the_theme->get( 'Name' )
			)
		);

		if ( get_theme_mod( 'theme_site_info_override' ) ) {
			$site_info = get_theme_mod( 'theme_site_info_override' );
		}

		echo apply_filters( 'theme_site_info_content', $site_info ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
