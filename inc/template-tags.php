<?php
/**
 * Custom template tags
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'theme_posted_on' ) ) {
	function theme_posted_on() {
		$post = get_post();
		if ( ! $post ) return;

		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s"> (%4$s) </time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( 'c' ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( 'c' ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = apply_filters(
			'theme_posted_on',
			sprintf(
				'<span class="posted-on">%1$s <a href="%2$s" rel="bookmark">%3$s</a></span>',
				esc_html_x( 'Posted on', 'post date', 'base-theme' ),
				esc_url( get_permalink() ),
				apply_filters( 'theme_posted_on_time', $time_string )
			)
		);

		$author_id = (int) get_the_author_meta( 'ID' );
		if ( 0 === $author_id ) {
			$byline = '';
		} else {
			$byline = apply_filters(
				'theme_posted_by',
				sprintf(
					'<span class="byline"> %1$s<span class="author vcard"> <a class="url fn n" href="%2$s">%3$s</a></span></span>',
					$posted_on ? esc_html_x( 'by', 'post author', 'base-theme' ) : esc_html_x( 'Posted by', 'post author', 'base-theme' ),
					esc_url( get_author_posts_url( $author_id ) ),
					esc_html( get_the_author_meta( 'display_name', $author_id ) )
				)
			);
		}

		echo $posted_on . $byline; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

if ( ! function_exists( 'theme_entry_footer' ) ) {
	function theme_entry_footer() {
		if ( 'post' === get_post_type() ) {
			theme_categories_tags_list();
		}
		theme_comments_popup_link();
		theme_edit_post_link();
	}
}

if ( ! function_exists( 'theme_categories_tags_list' ) ) {
	function theme_categories_tags_list() {
		theme_categories_list();
		theme_tags_list();
	}
}

if ( ! function_exists( 'theme_categories_list' ) ) {
	function theme_categories_list() {
		$categories_list = get_the_category_list( theme_get_list_item_separator() );
		if ( $categories_list && theme_categorized_blog() ) {
			printf( '<span class="cat-links">' . esc_html__( 'Posted in %s', 'base-theme' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
}

if ( ! function_exists( 'theme_tags_list' ) ) {
	function theme_tags_list() {
		$tags_list = get_the_tag_list( '', theme_get_list_item_separator() );
		if ( $tags_list && ! is_wp_error( $tags_list ) ) {
			printf( '<span class="tags-links">' . esc_html__( 'Tagged %s', 'base-theme' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
}

if ( ! function_exists( 'theme_comments_popup_link' ) ) {
	function theme_comments_popup_link() {
		if ( is_single() || post_password_required() || ( ! comments_open() && 0 === absint( get_comments_number() ) ) ) {
			return;
		}
		$post_title    = get_the_title();
		$leave_comment = sprintf(
			/* translators: %s post title */
			__( 'Leave a comment<span class="screen-reader-text"> on %s</span>', 'base-theme' ),
			$post_title
		);
		$leave_comment = wp_kses( $leave_comment, array( 'span' => array( 'class' => true ) ) );

		echo '<span class="comments-link">';
		comments_popup_link( $leave_comment );
		echo '</span>';
	}
}

if ( ! function_exists( 'theme_categorized_blog' ) ) {
	function theme_categorized_blog() {
		$count = get_transient( 'theme_categories' );
		if ( false === $count ) {
			$count = count( get_categories( array(
				'fields'     => 'ids',
				'hide_empty' => 1,
				'number'     => 2,
			) ) );
			set_transient( 'theme_categories', $count );
		}
		return $count > 1;
	}
}

add_action( 'delete_category', 'theme_category_transient_flusher' );
add_action( 'save_post', 'theme_category_transient_flusher' );
add_action( 'trashed_post', 'theme_category_transient_flusher' );
add_action( 'deleted_post', 'theme_category_transient_flusher' );

if ( ! function_exists( 'theme_category_transient_flusher' ) ) {
	function theme_category_transient_flusher() {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
		delete_transient( 'theme_categories' );
	}
}

if ( ! function_exists( 'theme_body_attributes' ) ) {
	function theme_body_attributes() {
		$atts = array_unique( apply_filters( 'theme_body_attributes', array() ) );
		if ( empty( $atts ) ) return;

		$attributes = '';
		foreach ( $atts as $name => $value ) {
			if ( $value ) {
				if ( ! is_string( $value ) ) continue;
				$attributes .= sanitize_key( $name ) . '="' . esc_attr( $value ) . '" ';
			} else {
				$attributes .= sanitize_key( $name ) . ' ';
			}
		}
		echo trim( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

if ( ! function_exists( 'theme_comment_navigation' ) ) {
	function theme_comment_navigation( $nav_id ) {
		if ( get_comment_pages_count() <= 1 ) return;
		?>
		<nav class="comment-navigation" id="<?php echo esc_attr( $nav_id ); ?>">
			<h1 class="screen-reader-text"><?php esc_html_e( 'Comments navigation', 'base-theme' ); ?></h1>
			<?php if ( get_previous_comments_link() ) { ?>
				<div class="nav-previous"><?php previous_comments_link( __( '&larr; Older Comments', 'base-theme' ) ); ?></div>
			<?php } ?>
			<?php if ( get_next_comments_link() ) { ?>
				<div class="nav-next"><?php next_comments_link( __( 'Newer Comments &rarr;', 'base-theme' ) ); ?></div>
			<?php } ?>
		</nav>
		<?php
	}
}

if ( ! function_exists( 'theme_edit_post_link' ) ) {
	function theme_edit_post_link() {
		edit_post_link(
			sprintf(
				esc_html__( 'Edit %s', 'base-theme' ),
				the_title( '<span class="screen-reader-text">"', '"</span>', false )
			),
			'<span class="edit-link">',
			'</span>'
		);
	}
}

if ( ! function_exists( 'theme_post_nav' ) ) {
	function theme_post_nav() {
		global $post;
		if ( ! $post ) return;

		$previous = ( is_attachment() ) ? get_post( $post->post_parent ) : get_adjacent_post( false, '', true );
		$next     = get_adjacent_post( false, '', false );
		if ( ! $next && ! $previous ) return;
		?>
		<nav class="navigation post-navigation">
			<h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'base-theme' ); ?></h2>
			<div class="nav-links">
				<?php
				if ( get_previous_post_link() ) {
					previous_post_link( '<span class="nav-previous">%link</span>', _x( '&larr; %title', 'Previous post link', 'base-theme' ) );
				}
				if ( get_next_post_link() ) {
					next_post_link( '<span class="nav-next">%link</span>', _x( '%title &rarr;', 'Next post link', 'base-theme' ) );
				}
				?>
			</div>
		</nav>
		<?php
	}
}

if ( ! function_exists( 'theme_link_pages' ) ) {
	function theme_link_pages() {
		wp_link_pages( array(
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'base-theme' ),
			'after'  => '</div>',
		) );
	}
}

if ( ! function_exists( 'theme_get_list_item_separator' ) ) {
	function theme_get_list_item_separator() {
		if ( function_exists( 'wp_get_list_item_separator' ) ) {
			return esc_html( wp_get_list_item_separator() );
		}
		return esc_html__( ', ', 'base-theme' );
	}
}
