<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__creative-work';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('creative-work_background_color');
$header = get_field('cw_header');
$subheader = get_field('cw_sub_header');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <div class="headlines">
      <?php if( !empty( $header ) ): ?>
      <h2 class="title_text"><?= $header ?></h2>
      <?php endif; ?>

      <?php if( !empty( $subheader ) ): ?>
      <div class="subtitle_text"><?= $subheader ?></div>
      <?php endif; ?>

      <?php if( have_rows('cw_content_repeater') ): ?>
        <div class="cw_content_repeater">
          <?php while( have_rows('cw_content_repeater') ): the_row(); 
              // Get sub field values.
              $svg = get_sub_field('svg');
              $description = get_sub_field('cw_description');
          ?>
            <div class="item">
              <?= $svg; ?>
              <div class="body_text">
                <?= $description; ?>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
