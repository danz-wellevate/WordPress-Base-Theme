<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__what-does-wellevate-do';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// Get ACF fields for headline section
$wcwSectionHeader = get_field('wcw_title');
$wcwSectionSubheader = get_field('wcw_sub_header');

// ACF fields
$bgColor = get_field('what-does-wellevate-do_background_color');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->
    <div class="inner-container">
      <div class="section-header">

        <?php if( !empty( $wcwSectionHeader ) ): ?>
        <h2 class="heading"><?= $wcwSectionHeader ?></h2>
        <?php endif; ?>


        <?php if( !empty( $wcwSectionSubheader ) ): ?>
        <p class="descriptor"><?= $wcwSectionSubheader ?></p>
        <?php endif; ?>

      </div>
    </div>

    <div class="inner-container">
      <div class="content-repeater grid">
        <?php if( have_rows('wcw_repeater_content') ): ?>
            <?php while( have_rows('wcw_repeater_content') ): the_row(); 
                // Get sub field values.
                $wcwLogoSVG = get_sub_field('svg_icon');
                $wcwTitle = get_sub_field('title');
                $wcwDescription = get_sub_field('descriptor');
            ?>
                <div class="content-item fadeIn">

                    <?php if( !empty( $wcwLogoSVG ) ): ?>
                        <div class="icon-svg">
                            <img src="<?= esc_url($wcwLogoSVG['url']); ?>" alt="<?= esc_attr($wcwLogoSVG['alt']); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="content">
                        <h3 class="header"><?= $wcwTitle ?></h3>
                        <?= $wcwDescription ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>