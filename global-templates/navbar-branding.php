<?php
/**
 * Navbar branding
 *
 * @package BaseTheme
 * @since 1.2.0
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$siteLogo = get_field( 'default_logo', 'option' );
if ( ! empty( $siteLogo ) ) : ?>
	<a rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="url">
		<img class="site-logo" src="<?php echo esc_url($siteLogo['url']); ?>" alt="<?php echo esc_attr($siteLogo['alt']); ?>" aria-label="Wellevate Logo" />
	</a>
<?php else : ?>
	<a class="navbar-brand" rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="url">
		<?php bloginfo( 'name' ); ?>
	</a>
<?php endif; ?>