<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__header-section';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('header-section_background_color');
$header    = get_field('header');
$subheader = get_field('subheader');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->
    <div class="headlines">
      <?php if ($header): ?>
        <h2 class="heading title_text"><?= $header ?></h2>
      <?php endif; ?>

      <?php if ($subheader): ?>
        <div class="descriptor body_text"><?= $subheader ?></div>
      <?php endif; ?>
    </div>
  </div>
</div>
