<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__our-services';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('our-services_background_color');
$svg = get_field('our_services_svg');
$description = get_field('our_services_description');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">

    <!-- Block Content -->
     <?php 
      $wcwSectionHeader = get_field('our_services_headline');
      $wcwSectionSubheader = get_field('our_services_subheader');
     ?>

    <div class="inner-container">
      <div class="section-header">

        <?php if( !empty( $wcwSectionHeader ) ): ?>
        <h2 class="heading"><?= $wcwSectionHeader ?></h2>
        <?php endif; ?>


        <?php if( !empty( $wcwSectionSubheader ) ): ?>
        <p class="descriptor"><?= $wcwSectionSubheader ?></p>
        <?php endif; ?>

      </div>
    </div> 

    <div class="inner-container">
      <?php if( have_rows('our_services_repeater') ): ?>
      <div class="grid-services grid">
          <?php while( have_rows('our_services_repeater') ): the_row(); 
            $services_title = get_sub_field('services_title');
            $services_subtitle = get_sub_field('services_subtitle');
            $services_descriptor = get_sub_field('services_descriptor');
            $services_link = get_sub_field('services_link');
          ?>
            <div class="grid-item">
              <div class="service-box">
                <div>
                  <?php if ( $services_title ): ?>
                    <h3 class="service-title"><?= $services_title ?></h3>
                  <?php endif; ?>
                  <?php if ( $services_subtitle ): ?>
                    <p class="service-description"><?= $services_subtitle ?></p>
                  <?php endif; ?>
                  <hr>
                  <?php if ( $services_descriptor ): ?>
                    <p class="description"><?= $services_descriptor ?></p>
                  <?php endif; ?>
                </div>
                <?php if ( $services_link ): ?>
                  <a href="<?= esc_url($services_link['url']); ?>" class="cta-btn-desktop sm" target="<?= esc_attr($services_link['target'] ?: '_self'); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
                      <path d="M12.0049 0.393555L19.6055 7.89355L19.7139 8L19.6055 8.10645L12.0049 15.6064L11.9004 15.7109L11.7949 15.6064L10.4648 14.2939L10.3564 14.1875L10.4648 14.0811L15.5244 9.08789H0.349609V6.91211H15.5244L10.4648 1.91895L10.3564 1.8125L10.4648 1.70605L11.7949 0.393555L11.9004 0.289062L12.0049 0.393555Z" fill="black" stroke="black" stroke-width="0.3"/>
                    </svg>
                    <span><?= esc_html($services_link['title']); ?></span>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          <?php endwhile; ?>
      </div>
      <?php endif; ?>
    </div>

    <?php if( $description ): ?>
      <div class="card-item">
        <?= $svg; ?>
        <div class="body_text"><?= $description; ?></div>
      </div>
    <?php endif; ?>
  </div>
</div>
