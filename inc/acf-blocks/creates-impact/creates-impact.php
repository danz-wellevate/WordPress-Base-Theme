<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__creates-impact';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('creates-impact_background_color');
$header = get_field('ci_header');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
        <div class="headlines">
      <?php if( !empty( $header ) ): ?>
      <h2 class="title_text"><?= $header ?></h2>
      <?php endif; ?>

      <?php if( have_rows('ci_content_repeater') ): ?>
        <div class="ci_content_repeater">
          <?php while( have_rows('ci_content_repeater') ): the_row(); 
              // Get sub field values.
              $icon = get_sub_field('icon');
              $title = get_sub_field('title');
              $description = get_sub_field('description');
          ?>
            <div class="item">
              <?= $icon; ?>
              <div> 
                <h3 class="header_text"><?= $title; ?></h3>
                <div class="body_text">
                  <?= $description; ?>
                </div>
              </div>

            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
