<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$class_name = 'block--custom-layout__coming-soon-console';

if (!empty($block['className'])) {
  $class_name .= ' ' . $block['className'];
}

// ACF Fields
$bgColor   = get_field('coming-soon-console_background_color');
$header    = get_field('header');
$subheader = get_field('subheader');
?>

<div class="block--custom-layout <?= esc_attr($class_name); ?>" <?= $anchor_id; ?> style="background-color: <?= esc_attr($bgColor); ?>;">
  <div class="container">

    <!-- Headlines -->
    <div class="headlines">
      <?php if ($header): ?>
        <h2 class="heading title_text"><?= $header ?></h2>
      <?php endif; ?>

      <?php if ($subheader): ?>
        <p class="descriptor body_text"><?= $subheader ?></p>
      <?php endif; ?>
    </div>

    <div class="main-content">

      <!-- Full Width Image -->
      <?php 
      $fwImg = get_field('full_width_image'); 
      if ($fwImg): ?>
        <div class="fullwidth-image">
          <img src="<?= esc_url($fwImg['url']); ?>" alt="<?= esc_attr($fwImg['alt']); ?>">
        </div>
      <?php endif; ?>

      <!-- HOW IT WORKS -->
      <div class="how-it-works__wrapper">

        <?php 
        $hiwHeader = get_field('hiw_header');
        if ($hiwHeader): ?>
          <p class="header_text section-header"><?= $hiwHeader ?></p>
        <?php endif; ?>

        
        <?php if (have_rows('how_it_works')): ?>
          <div class="block-itemization-wrapper">
            <?php
            $count = 1;
            while (have_rows('how_it_works')): the_row();
              $svgIcon = get_sub_field('svg_icon');
              $desc    = get_sub_field('description');
            ?>

            <div class="step-header-card">
                <div class="step-count"><span><?= $count; ?></span></div>
                <div class="step-header-text">
                    <?php if ( $desc ): ?>
                    <div class="step-header-label header_text"><?= esc_html($desc); ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php 
            $count++; 
            endwhile; 
            ?>
          </div>
        <?php endif; ?>
        

      </div>


      <!-- WHY IT MATTERS -->
      <div class="why-it-matters__wrapper">
        <?php 
        $witHeader = get_field('wit_header');
        if ($witHeader): ?>
          <p class="header_text"><?= $witHeader ?></p>
        <?php endif; ?>

        <?php if (have_rows('why_it_matters_repeater')): ?>
          <div class="repeater-list">

            <?php
            $count = 1;
            while (have_rows('why_it_matters_repeater')): the_row();

              $svgIcon = get_sub_field('svg_icon');
              $header = get_sub_field('header');
              $desc    = get_sub_field('description');
            ?>

              <div class="item">

                <div class="svg-wrapper">
                  <?php if ($svgIcon): ?>
                    <img src="<?= esc_url($svgIcon['url']); ?>" alt="<?= esc_attr($svgIcon['alt']); ?>">
                  <?php endif; ?>
                </div>

                <div class="item-content">
                  <h3 class="header_text"><?= esc_html($header); ?></h3>
                  <div class="description body_text">
                    <?= esc_html($desc); ?>
                  </div>
                </div>

              </div>

            <?php 
            $count++; 
            endwhile; 
            ?>

          </div>
        <?php endif; ?>

      </div>

    </div>
  </div>
</div>