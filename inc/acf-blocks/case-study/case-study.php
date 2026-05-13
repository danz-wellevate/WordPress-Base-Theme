<?php
/**
 * Case Study Block Template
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

    // Get ACF field values and set defaults
    $theme = get_field('theme') ?: 'light';
    $background = get_field('background_color') ?: '#FFFFFF';
    $content = get_field('content');

    $cs_headline = get_field('case_study_headline');
    $cs_descriptor = get_field('case_study_descriptor');



    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__case-study';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }
    if ( ! empty( $block['align'] ) ) {
        $class_name .= ' align' . $block['align'];
    }

    $class_name .= ' block-theme-' . $theme;

    // Show preview image in preview mode
    if ( get_field('preview_image') ) :
        echo '<img src="' . esc_url(\SDEV\Utils::getThemeResourcePath('src/views/blocks/') . get_field('preview_image')) . '" style="width: 100%;" />';
    else :
    ?>

    <div class="block--custom-layout <?php echo esc_attr($class_name); ?>" <?php echo $anchor; ?> style="background-color: <?php echo esc_attr($background); ?>;">
        <div class="container">
            <div class="headlines">
                <h2 class="title_text"><?php echo $cs_headline; ?></h2>
                <h2 class="subtitle_text"><?php echo $cs_descriptor; ?></h2>
            </div>
        </div>
        <div class="container background">
            <div class="wrapper">
                <div class="inner-container">
                    <div class="swiper myCaseSwiper">
                        <div class="content-repeater swiper-wrapper">
                            <?php if ( have_rows('case_study_slider') ) : ?>
                                <?php while ( have_rows('case_study_slider') ) : the_row(); 
                                    $csPersonalImg = get_sub_field('person');
                                    $csBrandLogo = get_sub_field('brand_logo');
                                    $csTextarea = get_sub_field('textarea');
                                    $personName = get_sub_field('person_name');
                                    $personTitle = get_sub_field('person_title');
                                    $subTitle = get_sub_field('sub_title');
                                    $titleDescription = get_sub_field('title_description');
                                    $csCTALink = get_sub_field('cta_link');
                                ?>
                                    <div class="content-item fadeIn swiper-slide">
                                        <div class="content-item__image">
                                            <?php if ( $csPersonalImg ) : ?>
                                                <img src="<?php echo esc_url($csPersonalImg['url']); ?>" alt="<?php echo esc_attr($csPersonalImg['alt']); ?>" />
                                            <?php endif; ?>
                                        </div>
                                        <div class="content-item__text">
                                            <?php if ( $csBrandLogo ) : ?>
                                                <img src="<?php echo esc_url($csBrandLogo['url']); ?>" alt="<?php echo esc_attr($csBrandLogo['alt']); ?>" />
                                            <?php endif; ?>
                                            <div class="text_wrapper">
                                                <div class="body_text">
                                                    <?php echo wp_kses_post($csTextarea); ?> 
                                                </div>
                                                <div>
                                                    <p class="body_text"><b><?php echo $personName; ?></b></p>
                                                    <p class="body_text"><?php echo $personTitle; ?></p>
                                                </div>
                                                <div>
                                                    <p class="body_text"><?php echo $subTitle; ?></p>
                                                    <p class="body_text"><?php echo $titleDescription; ?></p>
                                                </div>
                                            </div>

                                            <?php if ( $csCTALink ) : 
                                                $link_url = $csCTALink['url'];
                                                $link_title = $csCTALink['title'];
                                                $link_target = $csCTALink['target'] ? $csCTALink['target'] : '_self';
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
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php 
        $slides = get_field('case_study_slider');
        $slide_count = is_array($slides) ? count($slides) : 0;
        if ( $slide_count > 1 ) :
        ?>
            <div class="swiper-controls">
                <div class="swiper-nav">
                    <!-- Previous Button -->
                    <div class="swiper-button-prev">
                        <!-- LEFT ARROW (reverse) -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none">
                            <path d="M7.2 15.6248L8.46 14.3123L3.42 9.06226H18V7.18726H3.42L8.46 1.93726L7.2 0.624756L0 8.12476L7.2 15.6248Z" fill="#868686"/>
                        </svg>
                    </div>
                    <div class="swiper-pagination"></div>
                    <!-- Next Button -->
                    <div class="swiper-button-next">
                        <!-- YOUR PROVIDED RIGHT ARROW SVG -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none">
                            <path d="M10.8 0.624756L9.54 1.93726L14.58 7.18726H0V9.06226H14.58L9.54 14.3123L10.8 15.6248L18 8.12476L10.8 0.624756Z" fill="#868686"/>
                        </svg>
                    </div>
                </div>
            </div>
        <?php ?>
    </div>
    <?php endif; ?>
<?php endif; ?>
