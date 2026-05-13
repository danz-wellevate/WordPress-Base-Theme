<?php
/**
 * Header Navigation
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<nav id="main-nav" aria-label="Main Menu">

	<div class="container">

		<?php get_template_part( 'global-templates/navbar-branding' ); ?>

		<div class="menu-wrapper menu-desktop">

			<?php
			wp_nav_menu( array(
				'theme_location'  => 'primary',
				'menu_class'      => 'primary-menu',
				'container'       => 'nav',
				'container_class' => 'primary-nav',
				'fallback_cb'     => false,
			) );
			?>

			<?php
			$get_started = get_field( 'get_started_button', 'option' );
			if ( $get_started ) :
				$url    = esc_url( $get_started['url'] );
				$title  = esc_html( $get_started['title'] );
				$target = $get_started['target'] ? ' target="' . esc_attr( $get_started['target'] ) . '"' : '';
			?>
				<a href="<?php echo $url; ?>" class="cta-btn-desktop sm"<?php echo $target; ?>>
					<svg class="arrow-svg" xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none">
						<path d="M14.3076 0.549805L23.1074 9.5498L23.21 9.6543L23.1074 9.75879L14.3076 18.7588L14.2002 18.8691L14.0928 18.7588L12.5527 17.1846L12.4502 17.0791L12.5527 16.9746L18.4639 10.9297H0.849609V8.37891H18.4639L12.5527 2.33398L12.4502 2.22949L12.5527 2.12402L14.0928 0.549805L14.2002 0.439453L14.3076 0.549805Z" fill="black" stroke="black" stroke-width="0.3"/>
					</svg>
					<?php if ( function_exists( 'pll_current_language' ) && pll_current_language() === 'de' ) : ?>
						<span class="btn-text">Kontaktiere uns</span>
					<?php else : ?>
						<span class="btn-text"><?php echo $title; ?></span>
					<?php endif; ?>
				</a>
			<?php endif; ?>

			<?php custom_polylang_dropdown(); ?>

		</div><!-- .menu-wrapper.menu-desktop -->

		<button class="mobile-toggle" aria-label="Toggle menu">
			<svg class="hamburger-icon" viewBox="0 0 100 100" width="40">
				<rect class="line top" width="80" height="10" x="10" y="25" rx="5" />
				<rect class="line middle" width="80" height="10" x="10" y="45" rx="5" />
				<rect class="line bottom" width="80" height="10" x="10" y="65" rx="5" />
			</svg>
		</button>

		<div class="mobile-menu">
			<div class="mobile-menu-inner">

				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'menu_class'     => 'mobile-nav',
					'container'      => false,
					'walker'         => new Walker_Mobile_Nav(),
				) );
				?>

				<div class="mobile-cta-block">
					<?php
					$get_started = get_field( 'get_started_button', 'option' );
					if ( $get_started ) :
						$url    = esc_url( $get_started['url'] );
						$title  = esc_html( $get_started['title'] );
						$target = $get_started['target'] ? ' target="' . esc_attr( $get_started['target'] ) . '"' : '';
					?>
					<a href="<?php echo $url; ?>" class="cta-btn-desktop"<?php echo $target; ?>>
						<svg class="arrow-svg" xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none">
							<path d="M14.3076 0.549805L23.1074 9.5498L23.21 9.6543L23.1074 9.75879L14.3076 18.7588L14.2002 18.8691L14.0928 18.7588L12.5527 17.1846L12.4502 17.0791L12.5527 16.9746L18.4639 10.9297H0.849609V8.37891H18.4639L12.5527 2.33398L12.4502 2.22949L12.5527 2.12402L14.0928 0.549805L14.2002 0.439453L14.3076 0.549805Z" fill="black" stroke="black" stroke-width="0.3"/>
						</svg>
						<span class="btn-text"><?php echo $title; ?></span>
					</a>
					<?php endif; ?>

					<?php custom_polylang_inline(); ?>
				</div><!-- .mobile-cta-block -->

			</div><!-- .mobile-menu-inner -->
		</div><!-- .mobile-menu -->

	</div><!-- .container -->

</nav><!-- #main-nav -->

<?php
$language_parent_map = array(
	'en' => 8,
	'de' => 1818,
);

$current_lang = function_exists( 'pll_current_language' ) ? pll_current_language() : 'en';

if ( isset( $language_parent_map[ $current_lang ] ) ) {
	$parent_page_id = $language_parent_map[ $current_lang ];
} elseif ( function_exists( 'pll_get_post' ) ) {
	$translated_id  = pll_get_post( 8 );
	$parent_page_id = $translated_id ? $translated_id : 8;
} else {
	$parent_page_id = 8;
}

$subpages = new WP_Query( array(
	'post_type'      => 'page',
	'post_parent'    => $parent_page_id,
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
) );

$menu_slug_map = array(
	'en' => 'primary-menu',
	'de' => 'primary-deutsch',
);
$menu_slug     = isset( $menu_slug_map[ $current_lang ] ) ? $menu_slug_map[ $current_lang ] : 'primary-menu';

$menu_items    = wp_get_nav_menu_items( $menu_slug );
$menu_item_map = array();
if ( $menu_items ) {
	foreach ( $menu_items as $item ) {
		$menu_item_map[ $item->object_id ] = $item;
	}
}

if ( $subpages->have_posts() ) : ?>
	<nav class="subpage-menu">
		<div class="container">
			<ul class="child-pages-list">
				<?php while ( $subpages->have_posts() ) : $subpages->the_post();
					$page_id         = get_the_ID();
					$menuDescription = '';
					if ( isset( $menu_item_map[ $page_id ] ) ) {
						$menuDescription = $menu_item_map[ $page_id ]->description;
					}
				?>
					<li>
						<a href="<?php the_permalink(); ?>" class="cta-btn-desktop sm">
							<svg class="arrow-svg" xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none">
								<path d="M14.3076 0.549805L23.1074 9.5498L23.21 9.6543L23.1074 9.75879L14.3076 18.7588L14.2002 18.8691L14.0928 18.7588L12.5527 17.1846L12.4502 17.0791L12.5527 16.9746L18.4639 10.9297H0.849609V8.37891H18.4639L12.5527 2.33398L12.4502 2.22949L12.5527 2.12402L14.0928 0.549805L14.2002 0.439453L14.3076 0.549805Z" fill="black" stroke="black" stroke-width="0.3"/>
							</svg>
							<span class="btn-text">
								<?php
								$title = get_the_title();
								$title = str_replace( 'Wellevate ', '<div class="highlight"><strong>Wellevate</strong>&nbsp;</div>', $title );
								echo $title;
								?>
							</span>
						</a>

						<p class="body_text menu-subheader-desktop">
							<strong><?php echo esc_html( get_field( 'menu_subheader', get_the_ID() ) ); ?></strong>
						</p>

						<?php if ( ! empty( $menuDescription ) ) : ?>
							<p class="menu-description"><?php echo esc_html( $menuDescription ); ?></p>
						<?php endif; ?>
					</li>
				<?php endwhile; ?>
			</ul>
		</div>
	</nav>
<?php
	wp_reset_postdata();
endif;
?>
