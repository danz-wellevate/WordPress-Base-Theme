<?php
/**
 * Template Name: Full Width Page
 *
 * Template for displaying a page without sidebar even if a sidebar widget is published.
 *
 * @package BaseTheme
 */

get_header();

?>

<div class="block-main-wrapper">
	<?php the_content(); ?>
</div>

<?php
get_footer();
