<?php
/**
 * Enqueue scripts and styles
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'theme_scripts' ) ) {
	function theme_scripts() {
		$theme_version = wp_get_theme()->get( 'Version' );

		// Third-party CSS
		wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null );
		wp_enqueue_style( 'fa-css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css', array(), null );

		// Custom compiled CSS
		$custom_css_file = get_stylesheet_directory() . '/assets/css/style.css';
		$css_version     = file_exists( $custom_css_file ) ? filemtime( $custom_css_file ) : $theme_version;
		wp_enqueue_style( 'theme-styles', get_stylesheet_directory_uri() . '/assets/css/style.css', array(), $css_version );

		// Vite bundle CSS (tippy.js and other third-party styles)
		$bundle_css = get_template_directory() . '/dist/bundle.css';
		if ( file_exists( $bundle_css ) ) {
			wp_enqueue_style( 'theme-bundle-styles', get_template_directory_uri() . '/dist/bundle.css', array(), filemtime( $bundle_css ) );
		}

		// Third-party JS
		wp_enqueue_script( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true );
		wp_enqueue_script( 'cdn-vimeo', 'https://player.vimeo.com/api/player.js', array(), null, true );

		// GSAP
		$vendor = get_stylesheet_directory_uri() . '/assets/vendor/gsap';
		wp_enqueue_script( 'gsap', $vendor . '/gsap.min.js', array(), null, true );
		wp_enqueue_script( 'gsap-scrollto', $vendor . '/ScrollToPlugin.min.js', array( 'gsap' ), null, true );
		wp_enqueue_script( 'gsap-scrolltrigger', $vendor . '/ScrollTrigger.min.js', array( 'gsap' ), null, true );
		wp_enqueue_script( 'gsap-splittext', $vendor . '/SplitText.min.js', array( 'gsap' ), null, true );
		wp_enqueue_script( 'gsap-customease', $vendor . '/CustomEase.min.js', array( 'gsap' ), null, true );

		// Vite bundle JS
		$bundle_js = get_template_directory() . '/dist/bundle.js';
		$js_version = file_exists( $bundle_js ) ? filemtime( $bundle_js ) : $theme_version;
		wp_enqueue_script(
			'theme-bundle',
			get_template_directory_uri() . '/dist/bundle.js',
			array( 'gsap', 'gsap-scrolltrigger', 'gsap-scrollto', 'gsap-splittext', 'swiper', 'gsap-customease' ),
			$js_version,
			true
		);

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'theme_scripts' );

// Remove [...] and auto-generated read-more links from excerpts
function theme_clean_excerpt( $excerpt ) {
	$excerpt = preg_replace( '/\[[^\]]*\]/', '', $excerpt );
	$excerpt = preg_replace( '/<a[^>]*>(.*?)<\/a>/', '', $excerpt );
	return trim( $excerpt );
}
add_filter( 'get_the_excerpt', 'theme_clean_excerpt', 20 );
