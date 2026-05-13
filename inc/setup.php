<?php
/**
 * Theme setup
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! isset( $content_width ) ) {
	$content_width = 1280;
}

add_action( 'after_setup_theme', 'theme_setup' );

if ( ! function_exists( 'theme_setup' ) ) {
	function theme_setup() {
		load_theme_textdomain( 'base-theme', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );

		register_nav_menus( array(
			'primary'          => __( 'Primary Menu', 'base-theme' ),
			'footer-services'  => __( 'Footer: Services', 'base-theme' ),
			'footer-info'      => __( 'Footer: Info Links', 'base-theme' ),
			'footer-legal'     => __( 'Footer: Legal / Policy Links', 'base-theme' ),
		) );

		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'script',
			'style',
		) );

		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support( 'post-formats', array(
			'aside',
			'image',
			'video',
			'quote',
			'link',
		) );

		add_theme_support( 'custom-background', apply_filters(
			'theme_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		) );

		add_theme_support( 'custom-logo' );
		add_theme_support( 'responsive-embeds' );
	}
}

// Register ACF Blocks
require_once get_template_directory() . '/inc/acf-blocks/register.php';

// ACF Theme Options
if ( function_exists( 'acf_add_options_page' ) ) {

	acf_add_options_page( array(
		'page_title' => 'Theme General Settings',
		'menu_title' => 'Theme Settings',
		'menu_slug'  => 'theme-general-settings',
		'capability' => 'edit_posts',
		'redirect'   => false,
	) );

	acf_add_options_sub_page( array(
		'page_title'  => 'Theme Header Settings',
		'menu_title'  => 'Header',
		'parent_slug' => 'theme-general-settings',
	) );

	acf_add_options_sub_page( array(
		'page_title'  => 'Theme Footer Settings',
		'menu_title'  => 'Footer',
		'parent_slug' => 'theme-general-settings',
	) );
}

function theme_add_chevron_to_menu( $items, $args ) {
	foreach ( $items as &$item ) {
		$classes = is_array( $item->classes ) ? $item->classes : array();
		if ( in_array( 'menu-item-has-children', $classes ) ) {
			$item->title .= ' <i class="fa-solid fa-chevron-down"></i>';
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'theme_add_chevron_to_menu', 10, 2 );


class Walker_Mobile_Nav extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$class   = $depth > 0 ? 'sub-menu custom-submenu' : 'sub-menu';
		$output .= '<ul class="' . esc_attr( $class ) . '">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = is_array( $item->classes ) ? $item->classes : array();
		if ( $depth === 0 ) {
			$classes[] = 'top-level-item';
		}
		$class_names = implode( ' ', array_map( 'esc_attr', $classes ) );

		$output .= '<li class="' . $class_names . '">';
		$output .= '<div class="mobile-menu-item">';
		$output .= '<a href="' . esc_url( $item->url ) . '">';
		$output .= '<div class="menu-title"><div class="menu-title-inner">';

		$title   = str_replace( 'Wellevate', '<div class="highlight">Wellevate</div>', $item->title );
		$output .= $title;

		$output .= '</div></div></a>';
		$output .= '</div>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
