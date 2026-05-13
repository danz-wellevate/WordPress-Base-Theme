<?php
/**
 * Header Block Template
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
    $headline = get_field('services_header_header');
    $headline_subheader = get_field('services_header_subheader');
    $description = get_field('services_header_description');
    $image = get_field('services_header_image');
    $cta_link = get_field('services_header_link');
    $background = get_field('background_color');

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__service_header';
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
            <div class="inner-container d-flex flex-column justify-content-between  w-100">
                <div class="header-filler">
                <!-- Blank -->
                </div>
                <div class="headlines fadeIn">
                    <h1 class="split-text"><strong>Wellevate </strong><?php echo $headline; ?></h1>
                    <p class="subheading"><?php echo $headline_subheader; ?></p>
                    
                    <div class="bottom-wrapper">
                        <?php if ($image) : ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="desktop" />
                        <?php endif; ?>

                        <div class="inner-wrapper">
                            <p class="description"><?php echo esc_html($description); ?></p>
                            <?php if ($image) : ?>
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" class="mobile" />
                            <?php endif; ?>
                            <div class="cta-wrapper">
                                <a href="<?php echo esc_url($cta_link['url']); ?>" target="<?php echo esc_attr($cta_link['target']); ?>" class="cta-link-title btn-arrow">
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

                </div>
                

            </div>

            
        </div>

        
    </div>

<?php endif; ?>