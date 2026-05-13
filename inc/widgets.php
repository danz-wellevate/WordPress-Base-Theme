<?php
/**
 * Widget areas
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

add_action( 'widgets_init', 'theme_widgets_init' );

if ( ! function_exists( 'theme_widgets_init' ) ) {
	function theme_widgets_init() {
		register_sidebar( array(
			'name'          => __( 'Right Sidebar', 'base-theme' ),
			'id'            => 'right-sidebar',
			'description'   => __( 'Right sidebar widget area', 'base-theme' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );

		register_sidebar( array(
			'name'          => __( 'Left Sidebar', 'base-theme' ),
			'id'            => 'left-sidebar',
			'description'   => __( 'Left sidebar widget area', 'base-theme' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );

		register_sidebar( array(
			'name'          => __( 'Footer Full', 'base-theme' ),
			'id'            => 'footerfull',
			'description'   => __( 'Full-width footer widget area', 'base-theme' ),
			'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
}
