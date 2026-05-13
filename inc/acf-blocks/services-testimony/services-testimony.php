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
    if ( ! empty( $block['anchor'] ) ) {
        $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
    }

    // Get acf fields value and set default
    $theme = get_field('theme') ?: 'light';
    $background = get_field('background_color') ?: '#FFFFFF';

    $headline = get_field('title');
    $stlink = get_field('st_cta_link');


    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__services_testimony';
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
                <div class="headlines">
                    <h2 class="heading fadeIn"><?php echo $headline; ?> </h2>
                </div>


                <!-- Swiper container -->
                <div class="swiper testimonial-swiper">
                    <div class="swiper-wrapper">
                        <?php if( have_rows('testimony') ): ?>
                            <?php while( have_rows('testimony') ): the_row(); 
                                $content = get_sub_field('content');
                                $name = get_sub_field('name');
                                $position = get_sub_field('position');
                            ?>
                                <!-- Swiper slide -->
                                <div class="swiper-slide content-item fadeIn">
                                    <p class="content"><em>"<?php echo $content; ?>"</em></p>
                                    <p class="name"><strong><?php echo $name; ?></strong></p>
                                    <p class="position"><?php echo $position; ?></p>
                                </div>
                            <?php endwhile; ?>
                        <?php endif; ?>
                         <!-- Pagination Dots -->
                        
                    </div>
                    <div class="swiper-pagination"></div>
                   
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>