<?php
/**
 * Business Communication Block Template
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

    $bcHeadline = get_field('business_communication_headline'); 
    $bcSubheader = get_field('business_communication_subheader');
    $bcHighlight = get_field('business_communication_text_highlight');
    $bcDescriptor = get_field('business_communication_descriptor');

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__business-communication';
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
            

            <div class="inner-container">

                <div class="col">
                    <div class="headlines sticky-box">
                        <h2 class="heading"><?= $bcHeadline ?></h2>
                        <h3 class="subheading"><?= $bcSubheader ?></h3>
                        <span><?= $bcDescriptor ?></span>
                    </div>

                    <div class="headlines-mobile">
                        <h2 class="heading"><?= $bcHeadline ?></h2>
                        <h3 class="subheading"><?= $bcSubheader ?></h3>
                        <span><?= $bcDescriptor ?></span>
                    </div>
                </div>

                <div class="col">
                    <div class="content-repeater wellevate-shades">

                        <?php if( have_rows('business_solutions') ): ?>
                            <?php while( have_rows('business_solutions') ): the_row(); 
                                // Get sub field values.
                                $solutionsHeader = get_sub_field('header');
                                $solutionsDescriptor = get_sub_field('descriptor');
                                $solutionsServicesTitle = get_sub_field('services_title_repeater');
                            ?>

                                <div class="content-repeater__item fadeIn">
                                    <h3 class="header"><?= $solutionsHeader ?></h3>
                                    <div class="separator"></div>
                                    <p class="descriptor"><?= $solutionsDescriptor ?></p>
                                    
                                    <?php if( $solutionsServicesTitle ): 
                                        $link_url = $solutionsServicesTitle['url'];
                                        $link_title = $solutionsServicesTitle['title'];
                                        $link_target = $solutionsServicesTitle['target'] ? $solutionsServicesTitle['target'] : '_self';

                                        if (strpos($link_title, 'Wellevate') !== false) {
                                            $link_title = str_replace(
                                                'Wellevate',
                                                '<div class="strong">Wellevate</div> ',
                                                $link_title
                                            );
                                        }
                                    ?>

                                    <div class="cta-wrapper">

                                        <a href="#" class="cta-link-content btn-arrow">
                                            <?= $link_title; ?>

                                            <div class="svg-container">
                                                <div class="svg-rotate">
                                                    <div class="icon">
                                                        <svg width="28" height="27" viewBox="0 0 28 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#0037FF"/>
                                                        </svg>
                                                    </div>                                                
                                                </div>

                                            </div>
                                        </a>
                                    </div>

                                    <?php endif; ?>
                                </div>
                            
                            <?php endwhile; ?>
                        <?php endif; ?>

                    </div>
                </div>

            </div>

            
        </div>
    </div>

<?php endif; ?>