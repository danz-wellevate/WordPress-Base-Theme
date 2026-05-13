<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__discount-prices';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('discount-prices_background_color');
$headline = get_field('dp_header');
$description = get_field('dp_description');

$contentOne = get_field('content_repeater_title_one');
$contentTwo = get_field('content_repeater_title_two');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <div class="headlines">
      <h2 class="title_text"><?php echo $headline; ?> </h2>
      <?php if ( $description ) : ?>
        <p class="body_text"><?php echo $description; ?> </p>
      <?php endif; ?>
    </div>

    <div class="content-wrapper">
      <div class="content-one">
        <div class="section-container">
          <div class="section-title-card">
            <p class="header_text"><?php echo $contentOne; ?></p>
          </div>
          <?php if ( have_rows('content_repeater_one') ) : ?>
            <div class="content-repeater-one">
              <?php while ( have_rows('content_repeater_one') ) : the_row(); 
                $perCredit = get_sub_field('per_credit');
                $label = get_sub_field('label');
                $credit = get_sub_field('credits');
              ?>
                <div class="content-item">
                  <div class="per-credit"><p><?php echo $perCredit; ?></p></div>
                  <p class="header_text"><?php echo $label; ?></p>
                  <hr>
                  <div class="body_text"><?php echo $credit; ?></div>
                </div>
              <?php endwhile; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="content-two">
        <div class="section-container">
          <div class="section-title-card">
            <p class="header_text"><?php echo $contentTwo; ?></p>
          </div>
          <?php if ( have_rows('content_repeater_two') ) : ?>
            <div class="content-repeater-two">
              <?php while ( have_rows('content_repeater_two') ) : the_row(); 
                $perCredit = get_sub_field('per_credit');
                $label = get_sub_field('label');
                $credit = get_sub_field('credits');
              ?>
                <div class="content-item two">
                  <div class="per-credit"><p><?php echo $perCredit; ?></p></div>
                  <p class="header_text"><?php echo $label; ?></p>
                  <hr>
                  <p class="body_text"><?php echo $credit; ?></p>
                </div>
              <?php endwhile; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>