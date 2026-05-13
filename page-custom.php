<?php
/**
* Template Name: Custom Page
 */


get_header();

$container = get_theme_mod( 'theme_container_type', 'container' );
?>

<div class="custom-page-template">
    <?php
        while ( have_posts() ) {
            the_post();
            get_template_part( 'loop-templates/content', 'page' );
        }
    ?>
</div><!-- #page-wrapper -->

<?php
get_footer();
