<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__our-services-engage';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('our-services-engage_background_color');
$header = get_field('ose_header');
$subheader = get_field('ose_subheader');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
     <div class="headlines">
          <h2 class="title_text"><?= $header; ?></h2>
          <div class="body_text"><?= $subheader ?></div>
      </div>

      <div>
        <?php if ( have_rows('ose_content_repeater') ): ?>
            <div class="ose-content-wrapper">

                <?php 
                $outer_index = 0;
                while ( have_rows('ose_content_repeater') ): the_row(); 
                    $title = get_sub_field('title');
                    $svg = get_sub_field('svg');
                    $block_class = ($outer_index % 2 == 0) ? 'images-right' : 'images-left';
                    $outer_index++;
                ?>
                    <div class="ose-content-block <?php echo $block_class; ?>">
                        <div class="ose-header-block">
                           <?php if ( $svg ): ?>
                              <div class="ose-svg">
                                  <?php echo $svg; ?>
                              </div>
                          <?php endif; ?>
                          <?php if ( $title ): ?>
                              <div class="header_text"><?php echo $title; ?></div>
                          <?php endif; ?>
                        </div>


                        <?php if ( have_rows('inner_content_repeater') ): ?>
                            <div class="ose-inner-content">
                                <?php while ( have_rows('inner_content_repeater') ): the_row();
                                    $section_header_title = get_sub_field('header');
                                    $paragraph_1 = get_sub_field('paragraph_1');
                                    $paragraph_2 = get_sub_field('paragraph_2');
                                    $image = get_sub_field('image');

                                    // Check if both paragraphs exist
                                    $has_two_paragraphs = !empty($paragraph_1) && !empty($paragraph_2);
                                    $text_wrapper_class = $has_two_paragraphs ? 'text_wrapper two-column' : 'text_wrapper';
                                ?>
                                    <div class="ose-inner-block">
                                        <?php if ( $section_header_title ): ?>
                                            <div class="ose-section-header header_text"><?php echo wpautop($section_header_title); ?></div>
                                        <?php endif; ?>
                                        <div class="text-content-wrapper">
                                          <div class="<?php echo $text_wrapper_class; ?>">
                                            <?php if ( $has_two_paragraphs ): ?>
                                              <div class="first-column">
                                                <?php if ( $paragraph_1 ): ?>
                                                    <div class="body_text ose-text"><?php echo $paragraph_1; ?></div>
                                                <?php endif; ?>
                                              </div>

                                              <?php if ( $paragraph_2 ): ?>
                                                  <div class="body_text ose-text"><?php echo $paragraph_2; ?></div>
                                              <?php endif; ?>
                                            <?php else: ?>
                                              <?php if ( $paragraph_1 ): ?>
                                                  <div class="body_text ose-text"><?php echo $paragraph_1; ?></div>
                                              <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if ( have_rows('monthly_cycle') ): ?>
                                              <div class="monthly-cycles-wrapper">
                                                <h4 class="cycles-title">Monthly cycles:</h4>
                                                <div class="cycles-grid">
                                                  <?php while ( have_rows('monthly_cycle') ): the_row(); 
                                                    $cycle_icon = get_sub_field('icon');
                                                    $cycle_label = get_sub_field('label');
                                                  ?>
                                                    <div class="cycle-item">
                                                      <?php if ( $cycle_icon ): ?>
                                                        <div class="cycle-icon">
                                                          <img src="<?= esc_url($cycle_icon['url']); ?>" alt="<?= esc_attr($cycle_label); ?>">
                                                        </div>
                                                      <?php endif; ?>
                                                      <?php if ( $cycle_label ): ?>
                                                        <span class="cycle-label"><?= esc_html($cycle_label); ?></span>
                                                      <?php endif; ?>
                                                    </div>
                                                  <?php endwhile; ?>
                                                </div>
                                              </div>
                                            <?php endif; ?>
                                          </div>
                                        </div>

                                    </div>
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