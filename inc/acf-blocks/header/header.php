<?php
/**
 * Header Block Template
 *
 * @package SDEV
 * @subpackage SDEV WP
 * @since SDEV WP Theme 2.0
 */

// --- Anchor Support ---
$anchor = !empty($block['anchor']) ? 'id="' . $block['anchor'] . '" ' : '';

// --- ACF Fields ---
$theme                 = get_field('theme') ?: 'light';
$headline              = get_field('header_headline');
$headline_subheader    = get_field('header_subheader');
$header_text_highlight = get_field('header_text_highlight');
$cta_link              = get_field('header_cta_link');
$background            = get_field('background_color') ?: '#FFFFFF';

// --- ACF Repeater: text_highlight_animation ---
$animation_phrases = [];
$repeater = get_field('text_highlight_animation');

if (!empty($repeater)) {
    foreach ($repeater as $row) {
        if (!empty($row['animation_value'])) {
            $animation_phrases[] = $row['animation_value'];
        }
    }
}

$phrases_json = esc_attr(json_encode($animation_phrases, JSON_UNESCAPED_UNICODE));

// --- Classes ---
$class_name  = 'block--custom-layout__header';
$class_name .= !empty($block['className']) ? ' ' . $block['className'] : '';
$class_name .= !empty($block['align']) ? ' align' . $block['align'] : '';
$class_name .= ' block-theme-' . $theme;

// --- Preview Mode ---
if (get_field('preview_image')) {
    echo '<img src="' . \SDEV\Utils::getThemeResourcePath('src/views/blocks/') . get_field('preview_image') . '" style="width: 100%;" />';
} else {
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor ?> style="background-color: <?= $background ?>;">
    <div class="container">
        <div class="inner-container d-flex flex-column justify-content-between w-100">

            <div class="header-filler"></div>

            <div class="headlines">
                <?php if ($headline): ?>
                    <h1 class="split-text"><?= $headline ?></h1>
                <?php endif; ?>

                <?php if ($headline_subheader): ?>
                    <p class="subheading split-text"><?= $headline_subheader ?></p>
                <?php endif; ?>

                <?php if ($header_text_highlight): ?>
                    <p class="text-highlight split-text">
                        <?= $header_text_highlight ?>
                        <span class="type-container">
                            <span 
                                class="typed-text"
                                data-phrases="<?= $phrases_json ?>"
                            ></span>
                            <span class="cursor"></span>
                        </span>
                    </p>
                <?php endif; ?>
            </div>

            <?php if (!empty($cta_link['url']) && !empty($cta_link['title'])): ?>
                <div class="cta-wrapper fadeIn">
                    <a href="<?= $cta_link['url'] ?>" target="<?= $cta_link['target'] ?>" class="cta-btn-desktop">
                        <svg class="arrow-svg" xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none">
                            <path d="M14.3076 0.549805L23.1074 9.5498L23.21 9.6543L23.1074 9.75879L14.3076 18.7588L14.2002 18.8691L14.0928 18.7588L12.5527 17.1846L12.4502 17.0791L12.5527 16.9746L18.4639 10.9297H0.849609V8.37891H18.4639L12.5527 2.33398L12.4502 2.22949L12.5527 2.12402L14.0928 0.549805L14.2002 0.439453L14.3076 0.549805Z" fill="black" stroke="black" stroke-width="0.3"/>
                        </svg>
                        <span class="btn-text"><?= $cta_link['title'] ?></span>
                    </a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php } ?>