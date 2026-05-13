<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__wellevate-plus-maintenance';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('wellevate-plus-maintenance_background_color');
$headline_header = get_field('headline_header');
$headline_descriptor = get_field('headline_descriptor');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->
    <div class="main-header">
      <div class="headlines">
          <?php if (!empty($headline_header)) : ?>
            <h2 class="header_text">
              <?php echo $headline_header ?>
            </h2>
          <?php endif; ?>

          <?php if (!empty($headline_descriptor)) : ?>
            <p class="body_text">
              <?php echo $headline_descriptor; ?>
            </p>
          <?php endif; ?>
      </div>
    </div>

    <div class="main-content">
      <?php if ( have_rows('web_dev_key_points') ): ?>
      <div class="key-points">
        <?php while( have_rows('web_dev_key_points') ): the_row();
          $displaySVG = get_sub_field('svg_icon');
          $headerText = get_sub_field('header');
          $descriptorText = get_sub_field('descriptor');
        ?>
        <div class="item">
          <?= $displaySVG ?>
          <p class="content-header body_text"><?= $headerText ?></p>
          <p class="content-descriptor body_text"><?= $descriptorText ?></p>
        </div>
        <?php endwhile; ?>
      </div>
      <?php endif; ?>
    </div>
    
  </div>
</div>
