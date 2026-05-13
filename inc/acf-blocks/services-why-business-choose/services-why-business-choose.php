<?php
/**
 * How it works Block Template
 *
 * @package SDEV
 * @subpackage SDEV WP
 * @since SDEV WP Theme 2.0
 */

// Support custom "anchor" values.
$anchor = '';
if (!empty($block['anchor'])) {
    $anchor = 'id="' . esc_attr($block['anchor']) . '" ';
}

// Get ACF fields with fallback/default values
$theme = get_field('theme') ?: 'light';
$background = get_field('background_color') ?: '#FFFFFF';

$headline = get_field('wbc_title');
$highlighted_title = get_field('wbc_highlighted_title');
$highlighted_color = get_field('wbc_highlighted_color');
$subheader = get_field('wbc_sub_header');

// Create class attribute with custom className and align values
$class_name = 'block--custom-layout__services_why_business_choose';
if (!empty($block['className'])) {
    $class_name .= ' ' . esc_attr($block['className']);
}
if (!empty($block['align'])) {
    $class_name .= ' align' . esc_attr($block['align']);
}

$class_name .= ' block-theme-' . esc_attr($theme);

// Show preview image in preview mode
if (get_field('preview_image')) :
    echo '<img src="' . esc_url(\SDEV\Utils::getThemeResourcePath('src/views/blocks/') . get_field('preview_image')) . '" style="width: 100%;" />';
else :
?>

    <div class="block--custom-layout <?= esc_attr($class_name); ?>" <?= $anchor; ?> style="background-color:<?= esc_attr($background); ?>;">
        <div class="container">
            <div class="inner-container">

                <div class="headlines fadeIn">
                    <div class="header">
                        <h2 class="heading"><?php echo esc_html($headline); ?></h2>
                        <p class="highlight" style="background-color:<?= esc_attr($highlighted_color); ?>">
                            <strong>Wellevate </strong><?php echo esc_html($highlighted_title); ?>
                        </p>
                    </div>

                    <p class="subheader"><?php echo esc_html($subheader); ?></p>
                </div>

                <!-- Accordion Content -->
                <div class="content-repeater">
                    <?php if (have_rows('expandable_content')) : ?>
                        <?php while (have_rows('expandable_content')) : the_row(); 
                            $wbcHeader = get_sub_field('title');
                            $wbcDescription = get_sub_field('description');
                            $wbc_inside_title = get_sub_field('inside_title');
                            $wbc_inside_description = get_sub_field('inside_description');
                        ?>
                            <div class="content-item fadeIn">
                                <div class="accordion-header">
                                    <div>
                                        <h3><strong><?php echo esc_html($wbcHeader); ?></strong></h3>
                                        <p><?php echo $wbcDescription; ?></p>
                                    </div>

                                    <svg class="icon icon-minus" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                                        <path d="M0 10V7.94594H7.97605V0H9.97006V7.94594H18V10H9.97006V18H7.97605V10H0Z" fill="black"/>
                                    </svg>
                                    <svg class="icon icon-plus" xmlns="http://www.w3.org/2000/svg" width="30" height="4" viewBox="0 0 30 4" fill="none" aria-hidden="true">
                                        <path d="M0 4V0H13.2934H16.6168H30V4H16.6168H13.2934H0Z" fill="black"/>
                                    </svg>
                                </div>
                                <div class="accordion-content">
                                    <h3><?php echo esc_html($wbc_inside_title); ?></h3>
                                    <p><?php echo $wbc_inside_description; ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

<?php endif; ?>
