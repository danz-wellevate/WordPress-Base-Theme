<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__about-us-core-values';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

$subheader = get_field('core_values_subheader');

// ACF fields
$bgColor = get_field('about-us-core-values_background_color');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">

  <div class="fullwidth-section">
    <div class="container">
      <?php 
      $fw_header = get_field('header');
      $fw_subheader = get_field('subheader');
      
      if ($fw_header): ?>
      <p class="title_text"><?= $fw_header ?></p>
      <?php endif; ?>
      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 40 40" fill="none">
        <path d="M23.3617 35V22.6817C23.3617 13.175 29.58 6.73167 38.3333 5L39.9917 8.585C35.9383 10.1133 33.3333 14.6483 33.3333 18.3333H40V35H23.3617ZM0 35V22.6817C0 13.175 6.24667 6.73 15 5L16.66 8.585C12.605 10.1133 10 14.6483 10 18.3333H16.6383V35H0Z" fill="white"/>
      </svg>
      <?php if ($fw_subheader): ?>
      <h2 class="hero_title_text"><?= $fw_subheader ?></h2>
      <?php endif; ?>
    </div>
  </div>

  <div class="main-content">
    <div class="container">
      <!-- Block Content -->

      <div class="core-values__wrapper">

        <?php if ($subheader): ?>
          <h3 class="header_text"><?= $subheader ?></h3>
        <?php endif; ?>

        <?php if (have_rows('core_values_repeater')): ?>  
        <div class="repeater-list">
          <?php while (have_rows('core_values_repeater')): the_row();
            $svgIcon = get_sub_field('svg_icon');
            $header = get_sub_field('header');
            $desc    = get_sub_field('description');
          ?>

          <div class="item">
            <div class="svg-wrapper">
              <?= $svgIcon; ?>
            </div>

            <div class="item-content">
              <h3 class="subtitle_text"><?= esc_html($header); ?></h3>
              <div class="body_text">
                <?= $desc; ?>
              </div>
            </div>

          </div>
          <?php endwhile; ?>

        </div>
        <?php endif; ?>
      </div>
        
    </div>
  </div>

</div>
