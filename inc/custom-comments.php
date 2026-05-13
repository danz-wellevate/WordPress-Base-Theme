<?php
/**
 * Comment form customizations
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'comment_form_default_fields', 'theme_comment_form_fields' );

if ( ! function_exists( 'theme_comment_form_fields' ) ) {
	function theme_comment_form_fields( $fields ) {
		$replace = array(
			'<p class="' => '<div class="form-group ',
			'<input'     => '<input class="form-input" ',
			'</p>'       => '</div>',
		);

		foreach ( array( 'author', 'email', 'url' ) as $field ) {
			if ( isset( $fields[ $field ] ) ) {
				$fields[ $field ] = strtr( $fields[ $field ], $replace );
			}
		}

		$cookie_replace = array(
			'<p class="' => '<div class="form-group form-check ',
			'<input'     => '<input class="form-check-input" ',
			'<label'     => '<label class="form-check-label" ',
			'</p>'       => '</div>',
		);
		if ( isset( $fields['cookies'] ) ) {
			$fields['cookies'] = strtr( $fields['cookies'], $cookie_replace );
		}

		return $fields;
	}
}

add_filter( 'comment_form_defaults', 'theme_comment_form_defaults' );

if ( ! function_exists( 'theme_comment_form_defaults' ) ) {
	function theme_comment_form_defaults( $args ) {
		$replace = array(
			'<p class="' => '<div class="form-group ',
			'<textarea'  => '<textarea class="form-textarea" ',
			'</p>'       => '</div>',
		);

		if ( isset( $args['comment_field'] ) ) {
			$args['comment_field'] = strtr( $args['comment_field'], $replace );
		}

		return $args;
	}
}

add_action( 'comment_form_comments_closed', 'theme_comments_closed_notice' );

if ( ! function_exists( 'theme_comments_closed_notice' ) ) {
	function theme_comments_closed_notice() {
		$post_type = get_post_type();
		if ( false === $post_type ) return;

		if ( get_comments_number() && post_type_supports( $post_type, 'comments' ) ) {
			?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'base-theme' ); ?></p>
			<?php
		}
	}
}
