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
    $content = get_field('content');
    $headline = get_field('how_it_works_headline');
    $subheader = get_field('how_it_works_sub_header');
    $hwCTALink = get_field('how_it_works_cta_link');
   
    


    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__how-it-works';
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
                    <h2 class="title_text"><?php echo $headline; ?> </h2>
                    <h2 class="subtitle_text"><?php echo $subheader; ?> </h2>
                </div>

                <div class="block-itemization-wrapper">

                    <?php if( have_rows('working_process') ): ?>
                        <?php while( have_rows('working_process') ): the_row(); 
                            // Get sub field values.
                            $hiwCount = get_sub_field('working_process_count');
                            $hiwIcon = get_sub_field('working_process_image');
                            $hiwHeader = get_sub_field('working_process_header');
                            $hiwDescription = get_sub_field('working_process_descriptor');

                            $hiwBackgroundColor = get_sub_field('working_process_background_color');
                            $hiwTextColor = get_sub_field('working_process_text_color');
                        ?>
                        <div class="step-header-card" style="background-color: <?= esc_attr($hiwBackgroundColor); ?>; ">
                            <div class="step-count"><span><?= $hiwCount; ?></span></div>
                            <div class="step-header-text">
                                <?php if ( $hiwHeader ): ?>
                                <div class="step-header-label header_text" style="color: <?= esc_attr($hiwTextColor); ?>;"><?= $hiwHeader; ?></div>
                                <?php endif; ?>

                                <?php if ( $hiwDescription ): ?>
                                <div class="body_text" style="color: <?= esc_attr($hiwTextColor); ?>;"><?= $hiwDescription; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>

                <div class="cta-buttons-wrapper">
                    <?php if ( $hwCTALink ) : 
                        $link_url = $hwCTALink['url'];
                        $link_title = $hwCTALink['title'];
                        $link_target = $hwCTALink['target'] ? $hwCTALink['target'] : '_self';
                    ?>
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" class="cta-btn-desktop sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                                <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                            </svg>
                            <span><?php echo esc_html($link_title); ?></span>
                        </a>
                    <?php endif; ?>

                    <?php 
                    $fillContactLink = get_field('fill_contact_form');
                    if ( $fillContactLink ) : 
                        $contact_url = $fillContactLink['url'];
                        $contact_title = $fillContactLink['title'];
                        $contact_target = $fillContactLink['target'] ? $fillContactLink['target'] : '_self';
                    ?>
                        <a href="<?php echo esc_url($contact_url); ?>" target="<?php echo esc_attr($contact_target); ?>" class="cta-btn-desktop sm">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                                <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                            </svg>
                            <span><?php echo esc_html($contact_title); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>