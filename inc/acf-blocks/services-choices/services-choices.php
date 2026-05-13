<?php
/**
 * Choose Wellevate Block Template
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

    // Get acf fields value and set default
    $theme = get_field('theme') ?: 'light';
    $background = get_field('background_color') ?: '#FFFFFF';


    $fc_headline = get_field('fc_header');


    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__choices';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }
    if ( ! empty( $block['align'] ) ) {
        $class_name .= ' align' . $block['align'];
    }

    $class_name .= ' block-theme-'.$theme;

    // Show preview image in preview mode
    if(get_field('preview_image')) :

        echo '<img src="'.\SDEV\Utils::getThemeResourcePath('src/views/blocks/').get_field('preview_image').'" style="width: 100%;" />';

    else :
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor ?> style="background-color:<?= $background ?>;">
        <div class="container">

            <div class="headlines">
                <h2 class="title_text"><?php echo $fc_headline; ?></h2>
            </div>
            
            <div class="content-repeater">
                <?php if( have_rows('fc_content_repeater') ): ?>
                    <?php while( have_rows('fc_content_repeater') ): the_row(); 
                        // Get sub field values.
         
                        $valuesLogoSVG = get_sub_field('icon');
                        $valuesTitle = get_sub_field('title');
                        $valuesDescription = get_sub_field('description');
                        $link = get_sub_field('link');
                    ?>
                        <div class="content-item">
                            <div class="content">
                                <div class="icon-svg">
                                    <?= $valuesLogoSVG ?>
                                </div>
                                <h3 class="header_text"><?= $valuesTitle ?></h3>
                                <p class="body_text"><?= $valuesDescription ?></p>
                            </div>

                            <?php if ( $link ) : 
                                $link_url = $link['url'];
                                $link_title = $link['title'];
                                $link_target = $link['target'] ? $link['target'] : '_self';
                            ?>
                                <div class="right">
                                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" class="cta-btn-desktop sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                                            <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                                        </svg>
                                        <span><?php echo esc_html($link_title); ?></span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php endif; ?>