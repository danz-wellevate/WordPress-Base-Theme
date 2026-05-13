<?php
/**
 * Collaboration Logos Block Template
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

    $cl_headline = get_field('collaboration_slider_headline');

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__collaboration-logos';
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

    <div class="block--custom-layout <?= $class_name ?>" <?= $anchor ?> >
        <div class="container">
            <div class="headlines">
                <h2 class="heading"><?php echo $cl_headline; ?></h2>
            </div>

            <div class="content-repeater">
                <div class="right-overlay"></div> 
                <div class="left-overlay"></div>

                <?php if( have_rows('top_level_slider') ): ?>
                    <div class="swiper corporate-logos top-level-slider">
                        <div class="swiper-wrapper">
                        <?php while( have_rows('top_level_slider') ): the_row();
                            $topLogo = get_sub_field('top_level_image');
                        ?>
                            <div class="swiper-slide content-item">
                                <img src="<?php echo esc_url($topLogo['url']); ?>" alt="<?php echo esc_attr($topLogo['alt']); ?>" />
                            </div>
                        <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if( have_rows('bottom_level_slider') ): ?>
                    <div class="swiper corporate-logos bottom-level-slider">
                        <div class="swiper-wrapper">
                        <?php while( have_rows('bottom_level_slider') ): the_row();
                            $bottomLogo = get_sub_field('bottom_level_image');
                        ?>
                            <div class="swiper-slide content-item">
                                <img src="<?php echo esc_url($bottomLogo['url']); ?>" alt="<?php echo esc_attr($bottomLogo['alt']); ?>" />
                            </div>
                        <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

<?php endif; ?>