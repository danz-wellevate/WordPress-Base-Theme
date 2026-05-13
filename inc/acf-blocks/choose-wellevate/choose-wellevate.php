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
    $content = get_field('content');

    $wc_headline = get_field('why_choose_headline');
    $wc_descriptor = get_field('why_choose_descriptor');
    $cta_link = get_field('cta_link');

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__choose-wellevate';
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
                <h2 class="heading"><?php echo $wc_headline; ?></h2>
                <p class="descriptor">
                    <?php echo $wc_descriptor; ?>
                </p>
            </div>
            
            <div class="content-repeater">
                <?php if( have_rows('why_choose_repeater_values') ): ?>
                    <?php while( have_rows('why_choose_repeater_values') ): the_row(); 
                        // Get sub field values.
                        $valuesLogo = get_sub_field('values_logo');
                        $valuesLogoSVG = get_sub_field('values_logo_svg');
                        $valuesTitle = get_sub_field('values_header');
                        $valuesDescription = get_sub_field('values_description');
                    ?>
                        <div class="content-item fadeIn">

                            <?php if( !empty( $valuesLogo ) ): ?>
                                <div class="icon">
                                    <img src="<?php echo esc_url($valuesLogo['url']); ?>" alt="<?php echo esc_attr($valuesLogo['alt']); ?>" aria-label="<?php echo esc_attr($valuesLogo['alt']); ?>" />
                                </div>
                            <?php endif; ?>

                            <?php if( !empty( $valuesLogoSVG ) ): ?>
                                <div class="icon-svg">
                                    <?= $valuesLogoSVG ?>
                                </div>
                            <?php endif; ?>

                            <div class="content">
                                <h3 class="header"><?= $valuesTitle ?></h3>
                                <p class="descriptor"><?= $valuesDescription ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>

            <div class="cta-wrapper fadeIn">
                <a href="<?php echo esc_url($cta_link['url']); ?>" target="<?php echo esc_attr($cta_link['target']); ?>"  class="cta-link-title btn-arrow">
                    <?php echo esc_html($cta_link['title']); ?>

                    <div class="svg-container">
                        <div class="svg-rotate">
                            <div class="icon">
                                <svg width="28" height="27" viewBox="0 0 28 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#0037FF"/>
                                </svg>
                            </div>
                            <!-- <div class="icon">
                                <svg width="28" height="27" viewBox="0 0 28 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#1C1B1F"/>
                                </svg>
                            </div> -->
                        
                        </div>

                    </div>
                </a>
            </div>

        </div>
    </div>

<?php endif; ?>