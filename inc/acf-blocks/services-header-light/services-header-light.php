<?php
/**
 * Header Block Template
 *
 * @package SDEV
 * @subpackage SDEV WP
 * @since SDEV WP Theme 2.0
 */

// Support custom "anchor" values
$anchor = '';
if (!empty($block['anchor'])) {
    $anchor = 'id="' . esc_attr($block['anchor']) . '"';
}

// Get ACF fields and set defaults
$theme              = get_field('theme') ?: 'light';
$headline           = get_field('services_header_header');
$headline_subheader = get_field('services_header_subheader');
$description        = get_field('services_header_description');
$image              = get_field('services_header_image');
$cta_link           = get_field('services_header_link');
$background         = get_field('background_color');
$sub_fontcolor      = get_field('subheader_color');
$disableFullHeight   = get_field('disable_full_height') ? 'disable-full-height' : '';
// Create class attribute allowing for custom "className" and "align" values
$class_name = 'block--custom-layout__service_header_light';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}
if (!empty($block['align'])) {
    $class_name .= ' align' . $block['align'];
}
$class_name .= ' block-theme-' . esc_attr($theme);

// Inline background color style if available
$bg_style = $background ? 'style="background-color:' . esc_attr($background) . ';"' : '';

// Show preview image in preview mode
if (get_field('preview_image')) :
    echo '<img src="' . esc_url(\SDEV\Utils::getThemeResourcePath('src/views/blocks/') . get_field('preview_image')) . '" style="width: 100%;" />';
else :
?>
    <div class="<?= esc_attr($class_name) ?> <?= esc_attr($disableFullHeight); ?>" <?= $anchor ?> <?= $bg_style ?>>
        <div class="container">
            <div class="inner-container justify-content-between w-100 fade-in">

                <?php if (!empty($image)) : ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="mobile" />
                <?php endif; ?>

                <div class="main-wrapper">
                    <div class="headlines">
                        <?php if (!empty($headline)) : ?>
                            <h1 class="hero_title_text split-text" style="<?php echo $sub_fontcolor ? 'color:' . esc_attr($sub_fontcolor) . ';' : ''; ?>">
                                <?php
                                $uri = $_SERVER['REQUEST_URI'];
                                $is_services = strpos($uri, '/services/') !== false || strpos($uri, '/de/services-2/') !== false;
                                ?>
                                <?php if ($is_services) : ?>
                                    <strong>Wellevate</strong>
                                <?php endif; ?>
                                <?php echo $headline ?>
                            </h1>
                        <?php endif; ?>
                        <?php if (!empty($headline_subheader)) : ?>
                            <div class="title_text split-text" style="<?php echo $sub_fontcolor ? 'color:' . esc_attr($sub_fontcolor) . ';' : ''; ?>">
                                <?php echo esc_html($headline_subheader); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($description)) : ?>
                        <div class="bottom-wrapper">
                            <div class="inner-wrapper">
                                <div class="hero_subtitle_text split-text" style="<?php echo $sub_fontcolor ? 'color:' . esc_attr($sub_fontcolor) . ';' : ''; ?>">
                                    <span class="type-container">
                                        <span class="typed-text">
                                            <?php echo $description ?>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($cta_link) && isset($cta_link['url'])) : ?>
                        <a href="<?php echo esc_url($cta_link['url']); ?>"
                           target="<?php echo esc_attr($cta_link['target'] ?: '_self'); ?>"
                           class="cta-btn-desktop">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="24"
                                 height="19"
                                 viewBox="0 0 24 19"
                                 fill="none"
                                 aria-hidden="true">
                                <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z"
                                      fill="black"
                                      stroke="black"
                                      stroke-width="0.3"/>
                            </svg>
                            <span><?php echo esc_html($cta_link['title'] ?? 'Learn more'); ?></span>
                        </a>
                    <?php endif; ?>
                </div>

                <?php if (!empty($image)) : ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="desktop" />
                <?php endif; ?>

            </div>
        </div>
    </div>
<?php endif; ?>
 
