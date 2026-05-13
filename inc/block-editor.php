<?php
/**
 * Block editor (Gutenberg) setup
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'theme_block_editor_setup' );

if ( ! function_exists( 'theme_block_editor_setup' ) ) {
	function theme_block_editor_setup() {
		add_theme_support( 'editor-styles' );
		add_theme_support( 'align-wide' );

		$color_palette = theme_generate_color_palette();
		if ( $color_palette ) {
			add_theme_support( 'editor-color-palette', $color_palette );
		}
	}
}

if ( ! function_exists( 'theme_generate_color_palette' ) ) {
	function theme_generate_color_palette() {
		$color_palette = array();
		$file_path     = get_theme_file_path( '/inc/editor-color-palette.json' );

		if ( ! file_exists( $file_path ) ) {
			return $color_palette;
		}

		$json = file_get_contents( $file_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		if ( $json ) {
			$data = json_decode( $json, true );
			if ( is_array( $data ) ) {
				foreach ( $data as $key => $value ) {
					if ( ! is_string( $key ) ) continue;
					$key             = str_replace( array( '--bs-', '--' ), '', $key );
					$color_palette[] = array(
						'name'  => $key,
						'slug'  => $key,
						'color' => $value,
					);
				}
			}
		}

		return apply_filters( 'theme_editor_color_palette', $color_palette );
	}
}
