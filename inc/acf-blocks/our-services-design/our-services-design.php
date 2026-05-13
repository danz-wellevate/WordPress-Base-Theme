<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__our-services-design';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('our-services-design_background_color');
$header = get_field('osd_header');
$subheader = get_field('osd_subheader');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <div class="headlines">
        <h2 class="title_text"><?= $header; ?></h2>
        <h2 class="subtitle_text"><?= $subheader; ?></h2>
    </div>

    <div>
      <?php if ( have_rows('osd_content_repeater') ) : ?>
        <div class="osd-content-wrapper">
            <?php while ( have_rows('osd_content_repeater') ) : the_row(); ?>
                <div class="osd-content-block">
                    <?php 
                      $title = get_sub_field('title');
                      $svg = get_sub_field('svg');
                    ?>
                    <div class="osd-header-block">
                      <?php if ( $svg ) : ?>
                          <div class="osd-svg">
                              <?php echo $svg;  ?>
                          </div>
                      <?php endif; ?>
                      <?php if ( $title ) : ?>
                          <h2 class="header_text"><?php echo esc_html($title); ?></h2>
                      <?php endif; ?>
                    </div>


                    <?php if ( have_rows('item_repeater') ) : ?>
                        <div class="osd-item-list">
                            <?php while ( have_rows('item_repeater') ) : the_row(); 
                                $label = get_sub_field('label');
                            ?>
                                <?php if ( $label ) : ?>
                                    <div class="osd-item body_text"><?php echo esc_html($label); ?></div>
                                <?php endif; ?>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    </div>
  </div>
</div>
