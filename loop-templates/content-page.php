<?php
/**
 * Partial template for content in page.php
 *
 * @package BaseTheme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">

	<div class="entry-content">

		<?php
		the_content();
		theme_link_pages();
		?>

	</div><!-- .entry-content -->

	<footer class="entry-footer">

		<?php // theme_edit_post_link(); ?>

	</footer><!-- .entry-footer -->

</article><!-- #post-<?php the_ID(); ?> -->
