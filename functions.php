<?php
/**
 * Theme functions and definitions
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;

remove_action( 'wp_head', 'wp_generator' );

$theme_inc_dir = 'inc';

$theme_includes = array(
	'/theme-settings.php',
	'/setup.php',
	'/widgets.php',
	'/enqueue.php',
	'/template-tags.php',
	'/pagination.php',
	'/hooks.php',
	'/extras.php',
	'/customizer.php',
	'/custom-comments.php',
	'/editor.php',
	'/block-editor.php',

	'/segments/graph-ql.php',
);

if ( class_exists( 'WooCommerce' ) ) {
	$theme_includes[] = '/woocommerce.php';
}

if ( class_exists( 'Jetpack' ) ) {
	$theme_includes[] = '/jetpack.php';
}

foreach ( $theme_includes as $file ) {
	require_once get_theme_file_path( $theme_inc_dir . $file );
}


function custom_polylang_dropdown() {
	if ( ! function_exists( 'pll_the_languages' ) ) return;

	$languages = pll_the_languages( array( 'raw' => 1 ) );
	if ( empty( $languages ) ) return;

	$current = '';
	foreach ( $languages as $lang ) {
		if ( $lang['current_lang'] ) {
			$current = strtoupper( $lang['slug'] );
			break;
		}
	}
	?>
	<div class="lang-switcher">
		<button class="lang-switcher__toggle" aria-expanded="false">
			<?php echo esc_html( $current ); ?>
			<span class="lang-switcher__arrow"><i class="fa-solid fa-chevron-down"></i></span>
		</button>
		<ul class="lang-switcher__dropdown">
			<?php foreach ( $languages as $lang ) : ?>
				<li class="lang-switcher__item <?php echo $lang['current_lang'] ? 'active' : ''; ?>">
					<a href="<?php echo esc_url( $lang['url'] ); ?>">
						<?php echo strtoupper( esc_html( $lang['slug'] ) ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

function custom_polylang_inline() {
	if ( ! function_exists( 'pll_the_languages' ) ) return;

	$languages = pll_the_languages( array( 'raw' => 1 ) );
	if ( empty( $languages ) ) return;

	$items = array();
	foreach ( $languages as $lang ) {
		$slug  = strtoupper( $lang['slug'] );
		$class = 'lang-inline__item';
		if ( $lang['current_lang'] ) $class .= ' lang-inline__item--active';

		$items[] = '<a href="' . esc_url( $lang['url'] ) . '" class="' . $class . ' small-text">' . esc_html( $slug ) . '</a>';
	}

	echo '<div class="lang-inline">' . implode( ' <span class="lang-inline__sep">|</span> ', $items ) . '</div>';
}
