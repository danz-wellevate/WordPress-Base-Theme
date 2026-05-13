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

    $headline = get_field('st_title');
    $stlink = get_field('st_cta_link');


    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__services_savetime';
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

                <!-- Accourdion Content -->
                <div class="content-repeater">
                    <?php if( have_rows('expandable_content') ): ?>
                        <?php while( have_rows('expandable_content') ): the_row(); 
                            $stHeader = get_sub_field('title');
                            $stDescription = get_sub_field('description');
                        ?>
                            <div class="content-item fadeIn">
                                <div class="accordion-header">
                                    <h3><strong><?= $stHeader; ?></strong></h3>
                                    <svg class="icon icon-minus"  xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 18 18" fill="none">
                                        <path d="M0 10V7.94594H7.97605V0H9.97006V7.94594H18V10H9.97006V18H7.97605V10H0Z" fill="black"/>
                                    </svg>
                                    <svg class="icon icon-plus"  xmlns="http://www.w3.org/2000/svg" width="30" height="4" viewBox="0 0 30 4" fill="none">
                                        <path d="M0 4V0H13.2934H16.6168H30V4H16.6168H13.2934H0Z" fill="black"/>
                                    </svg>
                                </div>
                                <div class="accordion-content">
                                    <p><?= $stDescription; ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <?php if ( $stlink ) : 
                    $link_url = $stlink['url'];
                    $link_title = $stlink['title'];
                    $link_target = $stlink['target'] ? $stlink['target'] : '_self';
                ?>
                    <div class="cta-wrapper lower">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"  class="cta-link-content btn-arrow">
                            <?php echo esc_html($link_title); ?>

                            <div class="svg-container">
                                <div class="svg-rotate">
                                    <div class="icon">
                                        <svg width="28" height="27" viewBox="0 0 28 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#0037FF"/>
                                        </svg>
                                    </div>
                                    <!-- <div class="icon">
                                        <svg width="28" height="27" viewBox="0 0 28 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#0037FF"/>
                                        </svg>
                                    </div> -->
                                
                                </div>

                            </div>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>