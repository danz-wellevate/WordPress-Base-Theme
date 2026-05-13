<?php
/**
 * Custom functions independent of theme templates
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'body_class', 'theme_body_classes' );

if ( ! function_exists( 'theme_body_classes' ) ) {
	function theme_body_classes( $classes ) {
		if ( is_multi_author() ) {
			$classes[] = 'group-blog';
		}
		if ( ! is_singular() ) {
			$classes[] = 'hfeed';
		}

		$sidebar_pos = get_theme_mod( 'theme_sidebar_position', 'none' );
		if ( is_page_template( array(
			'page-templates/fullwidthpage.php',
			'page-templates/no-title.php',
		) ) ) {
			$classes[] = 'no-sidebar';
		} elseif ( is_page_template( array(
			'page-templates/both-sidebarspage.php',
			'page-templates/left-sidebarpage.php',
			'page-templates/right-sidebarpage.php',
		) ) ) {
			$classes[] = 'has-sidebar';
		} elseif ( 'none' !== $sidebar_pos ) {
			$classes[] = 'has-sidebar';
		} else {
			$classes[] = 'no-sidebar';
		}

		return $classes;
	}
}

add_filter( 'get_custom_logo', 'theme_change_logo_class' );

if ( ! function_exists( 'theme_change_logo_class' ) ) {
	function theme_change_logo_class( $html ) {
		$html = str_replace( 'class="custom-logo"', 'class="site-logo"', $html );
		$html = str_replace( 'class="custom-logo-link"', 'class="custom-logo-link"', $html );
		$html = str_replace( 'alt=""', 'title="Home" alt="logo"', $html );
		return $html;
	}
}

if ( ! function_exists( 'theme_pingback' ) ) {
	function theme_pingback() {
		if ( is_singular() && pings_open() ) {
			echo '<link rel="pingback" href="' . esc_url( get_bloginfo( 'pingback_url' ) ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'theme_pingback' );

if ( ! function_exists( 'theme_mobile_web_app_meta' ) ) {
	function theme_mobile_web_app_meta() {
		echo '<meta name="mobile-web-app-capable" content="yes">' . "\n";
		echo '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
		echo '<meta name="apple-mobile-web-app-title" content="' . esc_attr( get_bloginfo( 'name' ) ) . ' - ' . esc_attr( get_bloginfo( 'description' ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'theme_mobile_web_app_meta' );

if ( ! function_exists( 'theme_default_body_attributes' ) ) {
	function theme_default_body_attributes( $atts ) {
		$atts['itemscope'] = '';
		$atts['itemtype']  = 'http://schema.org/WebSite';
		return $atts;
	}
}
add_filter( 'theme_body_attributes', 'theme_default_body_attributes' );

add_filter( 'get_the_archive_description', 'theme_escape_archive_description' );

if ( ! function_exists( 'theme_escape_archive_description' ) ) {
	function theme_escape_archive_description( $description ) {
		if ( is_author() || is_post_type_archive() ) {
			return wp_kses_post( $description );
		}
		return $description;
	}
}

add_filter( 'the_title', 'theme_kses_title' );
add_filter( 'get_the_archive_title', 'theme_kses_title' );

if ( ! function_exists( 'theme_kses_title' ) ) {
	function theme_kses_title( $data ) {
		$allowed_tags      = wp_kses_allowed_html( 'post' );
		$allowed_protocols = wp_allowed_protocols();
		if (
			in_array( 'polylang/polylang.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ), true )
			|| in_array( 'polylang-pro/polylang.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ), true )
		) {
			if ( ! in_array( 'data', $allowed_protocols, true ) ) {
				$allowed_protocols[] = 'data';
			}
		}
		return wp_kses( $data, $allowed_tags, $allowed_protocols );
	}
}

add_filter( 'excerpt_more', 'theme_custom_excerpt_more' );

if ( ! function_exists( 'theme_custom_excerpt_more' ) ) {
	function theme_custom_excerpt_more( $more ) {
		return is_admin() ? $more : '';
	}
}

function cc_mime_types( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'cc_mime_types' );

function fix_svg() {
	echo '<style type="text/css">
		.attachment-266x266, .thumbnail img {
				width: 100% !important;
				height: auto !important;
		}
	</style>';
}
add_action( 'admin_head', 'fix_svg' );
