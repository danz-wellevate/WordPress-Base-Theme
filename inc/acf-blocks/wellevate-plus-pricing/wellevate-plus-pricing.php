<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__wellevate-plus-pricing';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

$headline = get_field('pricing_headline');
$headline_subheader = get_field('pricing_headline_subheader');

// ACF fields
$bgColor = get_field('wellevate-plus-pricing_background_color');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->
    <div class="main-header">
      <div class="headlines">
          <?php if (!empty($headline)) : ?>
            <h2 class="title_text">
              <?php echo $headline ?>
            </h2>
          <?php endif; ?>

          <?php if (!empty($headline_subheader)) : ?>
            <p class="body_text">
              <?php echo $headline_subheader; ?>
            </p>
          <?php endif; ?>
      </div>
    </div>

    <div class="main-content">
      <div class="inner-container">
        <div class="col">
          <div class="title-wrapper">
            <?php $col_one_title = get_field('col_one_title'); ?>
            <?php if (!empty($col_one_title)) : ?>
              <h3><?php echo esc_html($col_one_title); ?></h3>
            <?php endif; ?>
          </div>
          <div class="description">
            <?php $col_one_description = get_field('col_one_title_description'); ?>
            <?php if (!empty($col_one_description)) : ?>
              <p><?php echo $col_one_description; ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div class="col">
          <div class="title-wrapper">
            <?php $col_two_title = get_field('col_two_title'); ?>
            <?php if (!empty($col_two_title)) : ?>
              <h3><?php echo esc_html($col_two_title); ?></h3>
            <?php endif; ?>
          </div>
          <div class="content-wrapper">
            <?php 
              $col_two_cta_link = get_field('col_two_cta_link'); 
              if (!empty($col_two_cta_link)) : 
            ?>


						<a href="<?= esc_url($col_two_cta_link['url']); ?>" target="<?= esc_attr($col_two_cta_link['target'] ?: '_self'); ?>" class="cta-btn-desktop sm">
							<svg class="arrow-svg" xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none">
								<path d="M14.3076 0.549805L23.1074 9.5498L23.21 9.6543L23.1074 9.75879L14.3076 18.7588L14.2002 18.8691L14.0928 18.7588L12.5527 17.1846L12.4502 17.0791L12.5527 16.9746L18.4639 10.9297H0.849609V8.37891H18.4639L12.5527 2.33398L12.4502 2.22949L12.5527 2.12402L14.0928 0.549805L14.2002 0.439453L14.3076 0.549805Z" fill="black" stroke="black" stroke-width="0.3"/>
							</svg>
							<span class="btn-text">
								<?= esc_html($col_two_cta_link['title']); ?>
							</span>
						</a>

            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
