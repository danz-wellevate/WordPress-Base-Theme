<?php
/**
 * Search form template
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

$uid = wp_unique_id( 's-' );

$aria_label = '';
if ( isset( $args['aria_label'] ) && ! empty( $args['aria_label'] ) ) {
	$aria_label = 'aria-label="' . esc_attr( $args['aria_label'] ) . '"';
}
?>
<form role="search" class="search-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" <?php echo $aria_label; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<label class="screen-reader-text" for="<?php echo $uid; ?>"><?php echo esc_html_x( 'Search for:', 'label', 'base-theme' ); ?></label>
	<div class="search-form__inner">
		<input type="search" class="search-field" id="<?php echo $uid; ?>" name="s" value="<?php the_search_query(); ?>" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'base-theme' ); ?>">
		<input type="submit" class="search-submit" name="submit" value="<?php echo esc_attr_x( 'Search', 'submit button', 'base-theme' ); ?>">
	</div>
</form>
