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


    $headline = get_field('wwo_header');
    $wwcCTALink = get_field('wwc_cta_link');
   
    


    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__services-what-we-offer';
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

                <div class="headlines fadeIn">
                    <h2 class="heading "><?php echo $headline; ?> </h2>
                </div>

                <div class="content-wwc-repeater">
                    <?php if( have_rows('wwo_content') ): ?>
                        <?php while( have_rows('wwo_content') ): the_row(); 
                            // Get sub field values.
                            $wwoIcon = get_sub_field('icon');
                            $wwoHeader = get_sub_field('header');
                            $wwoDescription = get_sub_field('description');
                        ?>
                            <div class="content-wwc-item fadeIn">
                                <?= $wwoIcon; ?>
                                <div class="text-container">
                                    <p class="wwc-header"><?= $wwoHeader; ?></p>
                                    <p class="wwc-description"><?= $wwoDescription; ?></p>
                                </div>
                                <div class="tag-wrapper">
                                    <?php if( have_rows('tags') ): ?>
                                        <?php while( have_rows('tags') ): the_row(); 
                                            // Get sub field values.
                                            $tag_label = get_sub_field('tag_label');
                                        ?>
                                            <div class="tags">
                                                <p><?= $tag_label; ?></p>
                                            </div>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <?php if ( $wwcCTALink ) : 
                    $link_url = $wwcCTALink['url'];
                    $link_title = $wwcCTALink['title'];
                    $link_target = $wwcCTALink['target'] ? $wwcCTALink['target'] : '_self';
                ?>
                <div class="cta-wrapper fadeIn">
                    <a  href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"class="cta-link-title btn-arrow">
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
                                        <path id="arrow_outward" d="M0.738714 15.023L0.738713 11.977L21.6256 11.977L12.27 2.62145L14.4457 0.445736L27.5 13.5L14.4457 26.5543L12.27 24.3786L21.6256 15.023H0.738714Z" fill="#1C1B1F"/>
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