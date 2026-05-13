<?php
/**
 * The header for our theme
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php theme_body_attributes(); ?> data-barba="wrapper">
<?php do_action( 'wp_body_open' ); ?>

<?php $namespace = get_post_field( 'post_name', get_queried_object_id() ); ?>

<div class="site">

	<header id="wrapper-navbar" class="fixed-top" itemscope itemtype="http://schema.org/WPHeader">

		<a class="skip-link visually-hidden-focusable" href="#content">
			<?php esc_html_e( 'Skip to content', 'base-theme' ); ?>
		</a>

		<?php get_template_part( 'global-templates/navbar' ); ?>

	</header><!-- #wrapper-navbar -->

	<div id="curtain-transition"></div>
	<div data-barba="container" data-barba-namespace="<?php echo esc_attr( $namespace ); ?>">
