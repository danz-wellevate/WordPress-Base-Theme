<?php
/**
 * Wellevate Services Block Template
 *
 * @package SDEV
 * @subpackage SDEV WP
 * @since SDEV WP Theme 2.0
 */  

// Support custom "anchor" values.
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
}

// Get ACF fields
$theme      = get_field('theme') ?: 'light';
$background = get_field('background_color') ?: '#FFFFFF';
$content    = get_field('content');

$wsHeadline  = get_field('wellevate_services_headline');
$wsSubheader = get_field('wellevate_services_subheader');

// Create class attribute
$class_name = 'block--custom-layout__wellevate-services';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $class_name .= ' align' . $block['align'];
}
$class_name .= ' block-theme-' . $theme;

// Show preview image in editor
if(get_field('preview_image')) :

    echo '<img src="' . \SDEV\Utils::getThemeResourcePath('src/views/blocks/') . get_field('preview_image') . '" style="width: 100%;" />';

else :
?>

<div class="block--custom-layout <?= esc_attr($class_name); ?>" <?= $anchor ?>>
    <div class="container">
        <div class="inner-container">
            <div class="headlines">
                <h2 class="title_text"><?= esc_html($wsHeadline); ?></h2>
                <h3 class="subtitle_text"><?= esc_html($wsSubheader); ?></h3>
            </div>
        </div>
    </div>

    <div class="content-repeater wellevate-shades">
        <?php if (have_rows('wellevate_repeater_services')): ?>
            <?php while (have_rows('wellevate_repeater_services')): the_row();

                $label              = get_sub_field('wellevate_service_label');
                $servicesDescriptor = get_sub_field('wellevate_services_descriptor');
                $background_color   = get_sub_field('background_color');
                $color              = get_sub_field('font_color');

                $servicesLink  = get_sub_field('wellevate_services_link');
                $link_url      = $servicesLink['url'] ?? '';
                $link_title    = $servicesLink['title'] ?? '';
                $link_target   = $servicesLink['target'] ?? '_self';

                // Bold "Wellevate" in label and link
                if (strpos($link_title, 'Wellevate') !== false) {
                    $link_title = str_replace('Wellevate', '<b>Wellevate</b>', $link_title);
                }
                if (strpos($label, 'Wellevate') !== false) {
                    $label = str_replace('Wellevate', '<b>Wellevate</b>', $label);
                }
            ?>
                <div class="service-block" style="background-color: <?= esc_attr($background_color); ?>;">
                    <div class="container">
                        <div>
                            <p class="title_text" style="color: <?= $color ? '#fff' : '#000'; ?> !important;"><?= $label; ?></p>

                            <?php if ($servicesDescriptor): ?>
                                <p class="body_text" style="color: <?= $color ? '#fff' : '#000'; ?> !important;"><?= esc_html($servicesDescriptor); ?></p>
                            <?php endif; ?>
                        </div>

                        <?php if ($link_url): ?>
                            <a href="<?= esc_url($link_url); ?>" target="<?= esc_attr($link_target); ?>" class="cta-btn-desktop sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                                    <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                                </svg>
                                <span><?= $link_title; ?></span>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div><!-- .content-repeater -->

</div><!-- .block--custom-layout -->

<?php endif; ?>
