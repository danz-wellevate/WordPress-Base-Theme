<?php
/**
 * Theme Customizer
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'theme_customize_register' ) ) {
	function theme_customize_register( $wp_customize ) {
		$settings = array( 'blogname', 'header_textcolor' );
		foreach ( $settings as $setting ) {
			$get_setting = $wp_customize->get_setting( $setting );
			if ( $get_setting instanceof WP_Customize_Setting ) {
				$get_setting->transport = 'postMessage';
			}
		}

		$wp_customize->selective_refresh->add_partial(
			'custom_logo',
			array(
				'settings'            => array( 'custom_logo' ),
				'selector'            => '.custom-logo-link',
				'render_callback'     => 'theme_customize_partial_custom_logo',
				'container_inclusive' => false,
			)
		);
	}
}
add_action( 'customize_register', 'theme_customize_register' );

if ( ! function_exists( 'theme_customize_partial_custom_logo' ) ) {
	function theme_customize_partial_custom_logo() {
		return has_custom_logo() ? get_custom_logo() : get_bloginfo( 'name' );
	}
}

if ( ! function_exists( 'theme_customize_layout_register' ) ) {
	function theme_customize_layout_register( $wp_customize ) {

		$wp_customize->add_section(
			'theme_layout_options',
			array(
				'title'       => __( 'Theme Layout Settings', 'base-theme' ),
				'capability'  => 'edit_theme_options',
				'description' => __( 'Sidebar defaults', 'base-theme' ),
				'priority'    => 160,
			)
		);

		$wp_customize->add_setting(
			'theme_sidebar_position',
			array(
				'default'           => 'none',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'theme_customize_sanitize_select',
				'capability'        => 'edit_theme_options',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Control(
				$wp_customize,
				'theme_sidebar_position',
				array(
					'label'       => __( 'Sidebar Position', 'base-theme' ),
					'description' => __( 'Default sidebar position. Can be overridden per page.', 'base-theme' ),
					'section'     => 'theme_layout_options',
					'type'        => 'select',
					'choices'     => array(
						'right' => __( 'Right sidebar', 'base-theme' ),
						'left'  => __( 'Left sidebar', 'base-theme' ),
						'both'  => __( 'Left & Right sidebars', 'base-theme' ),
						'none'  => __( 'No sidebar', 'base-theme' ),
					),
					'priority'    => 10,
				)
			)
		);

		$wp_customize->add_setting(
			'theme_site_info_override',
			array(
				'default'           => '',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'wp_kses_post',
				'capability'        => 'edit_theme_options',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Control(
				$wp_customize,
				'theme_site_info_override',
				array(
					'label'    => __( 'Footer Site Info', 'base-theme' ),
					'section'  => 'theme_layout_options',
					'type'     => 'textarea',
					'priority' => 20,
				)
			)
		);

		$site_info = $wp_customize->get_setting( 'theme_site_info_override' );
		if ( $site_info instanceof WP_Customize_Setting ) {
			$site_info->transport = 'postMessage';
		}
	}
}
add_action( 'customize_register', 'theme_customize_layout_register' );

if ( ! function_exists( 'theme_customize_footer_register' ) ) {
	function theme_customize_footer_register( $wp_customize ) {

		$wp_customize->add_section(
			'theme_footer_options',
			array(
				'title'      => __( 'Footer Settings', 'base-theme' ),
				'capability' => 'edit_theme_options',
				'priority'   => 170,
			)
		);

		// CTA text
		$wp_customize->add_setting( 'footer_cta_text', array(
			'default'           => __( 'Ready to get started?', 'base-theme' ),
			'type'              => 'theme_mod',
			'sanitize_callback' => 'sanitize_text_field',
			'capability'        => 'edit_theme_options',
		) );
		$wp_customize->add_control( 'footer_cta_text', array(
			'label'   => __( 'CTA Heading Text', 'base-theme' ),
			'section' => 'theme_footer_options',
			'type'    => 'text',
		) );

		// CTA URL
		$wp_customize->add_setting( 'footer_cta_url', array(
			'default'           => '',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'esc_url_raw',
			'capability'        => 'edit_theme_options',
		) );
		$wp_customize->add_control( 'footer_cta_url', array(
			'label'   => __( 'CTA Button URL', 'base-theme' ),
			'section' => 'theme_footer_options',
			'type'    => 'url',
		) );

		// CTA label
		$wp_customize->add_setting( 'footer_cta_label', array(
			'default'           => __( 'Get Started', 'base-theme' ),
			'type'              => 'theme_mod',
			'sanitize_callback' => 'sanitize_text_field',
			'capability'        => 'edit_theme_options',
		) );
		$wp_customize->add_control( 'footer_cta_label', array(
			'label'   => __( 'CTA Button Label', 'base-theme' ),
			'section' => 'theme_footer_options',
			'type'    => 'text',
		) );

		// LinkedIn URL
		$wp_customize->add_setting( 'social_linkedin_url', array(
			'default'           => '',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'esc_url_raw',
			'capability'        => 'edit_theme_options',
		) );
		$wp_customize->add_control( 'social_linkedin_url', array(
			'label'   => __( 'LinkedIn URL', 'base-theme' ),
			'section' => 'theme_footer_options',
			'type'    => 'url',
		) );

		// YouTube URL
		$wp_customize->add_setting( 'social_youtube_url', array(
			'default'           => '',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'esc_url_raw',
			'capability'        => 'edit_theme_options',
		) );
		$wp_customize->add_control( 'social_youtube_url', array(
			'label'   => __( 'YouTube URL', 'base-theme' ),
			'section' => 'theme_footer_options',
			'type'    => 'url',
		) );

		// Copyright text
		$wp_customize->add_setting( 'footer_copyright_text', array(
			'default'           => '',
			'type'              => 'theme_mod',
			'sanitize_callback' => 'wp_kses_post',
			'capability'        => 'edit_theme_options',
		) );
		$wp_customize->add_control( 'footer_copyright_text', array(
			'label'       => __( 'Copyright Text', 'base-theme' ),
			'description' => __( 'Leave blank to auto-generate "© YEAR Site Name".', 'base-theme' ),
			'section'     => 'theme_footer_options',
			'type'        => 'textarea',
		) );
	}
}
add_action( 'customize_register', 'theme_customize_footer_register' );

if ( ! function_exists( 'theme_customize_sanitize_select' ) ) {
	function theme_customize_sanitize_select( $input, $setting ) {
		$input   = sanitize_key( $input );
		$control = $setting->manager->get_control( $setting->id );
		if ( ! $control instanceof WP_Customize_Control ) {
			return false;
		}
		$choices = $control->choices;
		return array_key_exists( $input, $choices ) ? $input : $setting->default;
	}
}

if ( ! function_exists( 'theme_customize_preview_js' ) ) {
	function theme_customize_preview_js() {
		$file    = '/js/customizer.js';
		$version = filemtime( get_template_directory() . $file );
		if ( false === $version ) {
			$version = time();
		}
		wp_enqueue_script(
			'theme_customizer',
			get_template_directory_uri() . $file,
			array( 'customize-preview' ),
			(string) $version,
			true
		);
	}
}
add_action( 'customize_preview_init', 'theme_customize_preview_js' );
