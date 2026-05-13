<?php
/**
 * Custom header setup
 *
 * @package BaseTheme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'theme_custom_header_setup' );

if ( ! function_exists( 'theme_custom_header_setup' ) ) {
	function theme_custom_header_setup() {
		add_theme_support(
			'custom-header',
			apply_filters(
				'theme_custom_header_args',
				array(
					'default-image' => get_parent_theme_file_uri( '/img/header.jpg' ),
					'width'         => 2000,
					'height'        => 1200,
					'flex-height'   => true,
				)
			)
		);

		register_default_headers(
			array(
				'default-image' => array(
					'url'           => '%s/img/header.jpg',
					'thumbnail_url' => '%s/img/header.jpg',
					'description'   => __( 'Default Header Image', 'base-theme' ),
				),
			)
		);
	}
}
