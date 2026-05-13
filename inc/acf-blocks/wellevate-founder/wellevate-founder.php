<?php
/**
 * Wellevate Founder Block Template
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

    $headingCEO = get_field('wellevate_founder_headline');
    $nameCEO = get_field('wellevate_founder_name');
    $subheadingCEO = get_field('wellevate_founder_subheader');
    $imageCEO = get_field('wellevate_founder_image');
    $linkCtaCEO = get_field('wellevate_founder_cta_link');

    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__wellevate-founder';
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
            <div class="inner-container">
                <div class="content-wrapper">

                    <div class="content-item__image">
                        <img src="<?php echo esc_url($imageCEO['url']); ?>" alt="<?php echo esc_attr($imageCEO['alt']); ?>" />
                    </div>

                    <div class="content-item__text">

                        <div class="headlines">
                            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="41" viewBox="0 0 40 41" fill="none">
                                <path d="M23.3617 35.0771V22.7588C23.3617 13.2521 29.58 6.80882 38.3333 5.07715L39.9917 8.66215C35.9383 10.1905 33.3333 14.7255 33.3333 18.4105H40V35.0771H23.3617ZM0 35.0771V22.7588C0 13.2521 6.24667 6.80715 15 5.07715L16.66 8.66215C12.605 10.1905 10 14.7255 10 18.4105H16.6383V35.0771H0Z" fill="white"/>
                            </svg>
                            <h2 class="heading"><?= $headingCEO ?></h2>
                            <div>
                                <p class="sub-header">
                                    <?= $nameCEO ?>
                                </p>
                                <p class="descriptor">
                                    <?= $subheadingCEO ?>
                                </p>
                            </div>
        
                        </div>
                        
                    </div>

                </div>



            </div>
        </div>
    </div>

<?php endif; ?>