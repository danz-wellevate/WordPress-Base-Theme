<?php
/**
 * Explore Pricing Block Template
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

    $spHeadline = get_field('sp_header');
    $spSubheader = get_field('sp_description');

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__services-step-process';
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
            
            <div class="inner-container fadeIn">

                <div class="headlines">
                    <h2 class="heading"><?php echo $spHeadline; ?></h2>
                    <p class="descriptor"><?= $spSubheader ?></p>
                </div>
                 
                <!-- Desktop -->
                <div class="process-wrapper desktop">
                    <div class="count-wrapper">
                        <?php if( have_rows('steps') ): ?>
                            <?php $index = 1; ?>
                            <?php while( have_rows('steps') ): the_row(); 
                                $title = get_sub_field('title');
                            ?>
                            <div class="count-item-step" data-target="content<?= $index ?>">
                                <div class="text-container">
                                    <?= $title ?>
                                    <?php
                                        if ($index == 4) {
                                            echo '<div class="subtitle-title">(with <b>Wellevate</b> Engage) <svg xmlns="http://www.w3.org/2000/svg" width="14" height="15" viewBox="0 0 14 15" fill="none"><path d="M13.8496 0.400391V13.0234H11.9961V3.5498L11.7402 3.80566L1.50684 14.0371L0.211914 12.7422L10.7002 2.25391H1.22656V0.400391H13.8496Z" fill="black" stroke="#B6B6B6" stroke-width="0.3"/></svg></div>';
                                        }
                                    ?>
                                </div>
                                <div class="number">
                                    <p><?= $index ?></p>
                                </div>
                            </div>
                            <?php $index++; ?>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>

                    <div class="step-content">
                        <?php if( have_rows('steps') ): ?>
                            <?php $index = 1; ?>
                            <?php while( have_rows('steps') ): the_row(); 
                                $content_title = get_sub_field('content_title');
                                $content_list_title = get_sub_field('content_list_title');
                                $content_lower_header = get_sub_field('content_lower_header');
                                $content_lower_description = get_sub_field('content_lower_description');
                            ?>
                                <div class="inside" id="content<?= $index ?>">
                                    <p class="header"><?= $content_title ?></p>

                                    <div>
                                        <p class="header"><?= $content_list_title ?></p>
                                        <div class="content-repeater">
                                            <?php if( have_rows('content_list_items') ): ?>
                                                <?php while( have_rows('content_list_items') ): the_row(); 
                                                    $spHeader = get_sub_field('list_title');
                                                    $spDescription = get_sub_field('list_description');
                                                ?>
                                                    <div class="content-item">
                                                        <div class="accordion-header">
                                                            <h3><?= $spHeader; ?></h3>
                                                            <svg class="icon icon-minus" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 18 18" fill="none">
                                                                <path d="M0 10V7.94594H7.97605V0H9.97006V7.94594H18V10H9.97006V18H7.97605V10H0Z" fill="black"/>
                                                            </svg>
                                                            <svg class="icon icon-plus" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 30 4" fill="none">
                                                                <path d="M0 4V0H13.2934H16.6168H30V4H16.6168H13.2934H0Z" fill="black"/>
                                                            </svg>
                                                        </div>
                                                        <div class="accordion-content">
                                                            <p><?= $spDescription; ?></p>
                                                        </div>
                                                    </div>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div>
                                        <p class="header lower-header"><?= $content_lower_header ?></p>
                                        <p class="descriptor"><?= $content_lower_description ?></p>
                                    </div>
                                </div>
                            <?php $index++; ?>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Mobile -->
                <div class="count-wrapper mobile">
                    <?php if( have_rows('steps') ): ?>
                        <?php $index = 1; ?>
                        <?php while( have_rows('steps') ): the_row(); 
                            $title = get_sub_field('title');
                            $content_title = get_sub_field('content_title');
                            $content_list_title = get_sub_field('content_list_title');
                            $content_lower_header = get_sub_field('content_lower_header');
                            $content_lower_description = get_sub_field('content_lower_description');
                        ?>
                        <div class="item-mobile fadeIn">
                            <div class="count-item-mobile"> 
                                <div class="number">
                                    <p><?= $index ?></p>
                                </div>
                                <div class="text-container">
                                    <?= $title ?>
                                    <?php
                                        if ($index == 4) {
                                            echo '<div class="subtitle-title">(with <b>Wellevate</b> Engage) <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="none"><path d="M8.90039 0.0996094V8.20801H7.71582V2.1123L7.54492 2.2832L0.96875 8.8584L0.140625 8.03027L6.7168 1.45508L6.8877 1.28418H0.791992V0.0996094H8.90039Z" fill="black" stroke="#B6B6B6" stroke-width="0.2"/></svg></div>';
                                        }
                                    ?>
                                </div>
                            </div>
                            <div class="process-content-mobile">
                                <div style="display:flex; gap: 20px; flex-direction: column; width: 100%;">
                                    <p class="header upper-header"><?= $content_title ?></p>
                                    <div>
                                        <p class="header"><?= $content_list_title ?></p>
                                        <div class="content-repeater">
                                            <?php if( have_rows('content_list_items') ): ?>
                                                <?php while( have_rows('content_list_items') ): the_row(); 
                                                    $spHeader = get_sub_field('list_title');
                                                    $spDescription = get_sub_field('list_description');
                                                ?>
                                                    <div class="content-item">
                                                        <div class="accordion-header">
                                                            <h3><?= $spHeader; ?></h3>
                                                            <svg class="icon icon-minus" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 18 18" fill="none">
                                                                <path d="M0 10V7.94594H7.97605V0H9.97006V7.94594H18V10H9.97006V18H7.97605V10H0Z" fill="black"/>
                                                            </svg>
                                                            <svg class="icon icon-plus" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 30 4" fill="none">
                                                                <path d="M0 4V0H13.2934H16.6168H30V4H16.6168H13.2934H0Z" fill="black"/>
                                                            </svg>
                                                        </div>
                                                        <div class="accordion-content">
                                                            <p><?= $spDescription; ?></p>
                                                        </div>
                                                    </div>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div>
                                        <p class="header lower-header"><?= $content_lower_header ?></p>
                                        <p class="descriptor"><?= $content_lower_description ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php $index++; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
