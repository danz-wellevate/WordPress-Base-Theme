<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__faqs';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('faqs_background_color');
$headline = get_field('faqs_headline');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
      <div class="headlines fadeIn">
        <h2 class="title_text"><?php echo esc_html($headline); ?></h2> 
      </div>

      <!-- Accordion Content -->
      <div class="content-repeater">
          <?php if (have_rows('faqs_expandable_list')) : ?>
              <?php while (have_rows('faqs_expandable_list')) : the_row(); 
                  $title = get_sub_field('faqs_expandable_list_title');
                  $description = get_sub_field('faqs_expandable_list_description');
              ?>
                  <div class="content-item fadeIn">
                      <div class="accordion-header">
                          <div>
                              <h3 class="body_text"><strong><?php echo esc_html($title); ?></strong></h3>
                          </div>

                          <svg class="icon icon-minus" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                              <path d="M0 10V7.94594H7.97605V0H9.97006V7.94594H18V10H9.97006V18H7.97605V10H0Z" fill="black"/>
                          </svg>
                          <svg class="icon icon-plus" xmlns="http://www.w3.org/2000/svg" width="30" height="4" viewBox="0 0 30 4" fill="none" aria-hidden="true">
                              <path d="M0 4V0H13.2934H16.6168H30V4H16.6168H13.2934H0Z" fill="black"/>
                          </svg>
                      </div>
                      <div class="accordion-content body_text">
                          <?php echo $description; ?>
                      </div>
                  </div>
              <?php endwhile; ?>
          <?php endif; ?>
      </div>
  </div>
</div>
