<?php
/**
 * Editor customizations
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', 'theme_add_editor_styles' );

if ( ! function_exists( 'theme_add_editor_styles' ) ) {
	function theme_add_editor_styles() {
		add_editor_style( 'css/custom-editor-style.min.css' );
	}
}

add_filter( 'mce_buttons_2', 'theme_tiny_mce_style_formats' );

if ( ! function_exists( 'theme_tiny_mce_style_formats' ) ) {
	function theme_tiny_mce_style_formats( $buttons ) {
		array_unshift( $buttons, 'styleselect' );
		return $buttons;
	}
}

add_filter( 'tiny_mce_before_init', 'theme_tiny_mce_before_init' );

if ( ! function_exists( 'theme_tiny_mce_before_init' ) ) {
	function theme_tiny_mce_before_init( $settings ) {
		$style_formats = array(
			array(
				'title'    => __( 'Lead Paragraph', 'base-theme' ),
				'selector' => 'p',
				'classes'  => 'lead',
				'wrapper'  => true,
			),
			array(
				'title'  => _x( 'Small', 'Font size name', 'base-theme' ),
				'inline' => 'small',
			),
			array(
				'title'   => __( 'Blockquote', 'base-theme' ),
				'block'   => 'blockquote',
				'classes' => 'blockquote',
				'wrapper' => true,
			),
			array(
				'title'   => __( 'Blockquote Footer', 'base-theme' ),
				'block'   => 'footer',
				'classes' => 'blockquote-footer',
				'wrapper' => true,
			),
			array(
				'title'  => __( 'Cite', 'base-theme' ),
				'inline' => 'cite',
			),
		);

		if ( isset( $settings['style_formats'] ) ) {
			$orig = json_decode( $settings['style_formats'], true );
			if ( is_array( $orig ) ) {
				$style_formats = array_merge( $orig, $style_formats );
			}
		}

		$settings['style_formats'] = wp_json_encode( $style_formats );

		if ( isset( $settings['content_style'] ) ) {
			$settings['content_style'] .= ' body#tinymce { margin: 9px 10px; }';
		} else {
			$settings['content_style'] = 'body#tinymce { margin: 9px 10px; }';
		}

		return $settings;
	}
}

add_filter( 'mce_buttons', 'theme_tiny_mce_blockquote_button' );

if ( ! function_exists( 'theme_tiny_mce_blockquote_button' ) ) {
	function theme_tiny_mce_blockquote_button( $buttons ) {
		foreach ( $buttons as $key => $button ) {
			if ( 'blockquote' === $button ) {
				unset( $buttons[ $key ] );
			}
		}
		return $buttons;
	}
}
