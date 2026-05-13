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

   
    $headline = get_field('kf_title');
    $description = get_field('kf_description');
    $expandable_content = get_field('kf_expandable_content');
    $column_content = get_field('kf_column_content');
   
    


    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__services_keyfeatures';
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
                    <p class="descriptor fadeIn"><?php echo $description; ?></p>
                </div>

                <!-- Accourdion Content -->
                <div class="content-repeater more-wellevate-shades">
                    <?php if( have_rows('kf_expandable_content') ): ?>
                        <?php while( have_rows('kf_expandable_content') ): the_row(); 
                            $ecHeader = get_sub_field('content_title');
                            $ecDescription = get_sub_field('content_description');
                        ?>
                            <div class="content-item fadeIn">
                                <div class="accordion-header">
                                    <h3><strong><?= $ecHeader; ?></strong></h3>
                                    <svg class="icon icon-minus"  xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 18 18" fill="none">
                                        <path d="M0 10V7.94594H7.97605V0H9.97006V7.94594H18V10H9.97006V18H7.97605V10H0Z" fill="black"/>
                                    </svg>
                                    <svg class="icon icon-plus"  xmlns="http://www.w3.org/2000/svg" width="30" height="4" viewBox="0 0 30 4" fill="none">
                                        <path d="M0 4V0H13.2934H16.6168H30V4H16.6168H13.2934H0Z" fill="black"/>
                                    </svg>
                                </div>
                                <div class="accordion-content">
                                    <p><?= $ecDescription; ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <!-- Column Content -->
                <div class="col-content fadeIn">
                    <?php if( have_rows('kf_column_content') ): ?>
                            <?php while( have_rows('kf_column_content') ): the_row(); 
                                $cctitle = get_sub_field('title');
                                $cclink = get_sub_field('link');
                            ?>

                            <div class="col-content-item">
                                <div>
                                    <h3><strong><?= $cctitle; ?></strong></h3>
                                    <ul class="list">
                                        <?php while( have_rows('list') ): the_row(); 
                                            $icon = get_sub_field('icon');
                                            $description = get_sub_field('description');
                                        ?>
                                            <li class="list-item">
                                                <?php echo $icon; ?>
                                                <?php echo $description; ?>
                                            </li>
                                        <?php endwhile; ?>
                                    </ul>
                                </div>

                                <?php if ( $cclink ) : 
                                    $link_url = $cclink['url'];
                                    $link_title = $cclink['title'];
                                    $link_target = $cclink['target'] ? $cclink['target'] : '_self';
                                ?>
                                    <div class="cta-wrapper">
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

                            <?php endwhile; ?>
                    <?php endif; ?>

                </div>


            </div>
        </div>
    </div>

<?php endif; ?>