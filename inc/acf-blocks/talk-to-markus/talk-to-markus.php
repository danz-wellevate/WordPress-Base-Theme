<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__talk-to-markus';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('talk-to-markus_background_color');
$header = get_field('header');
$subheader = get_field('subheader');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  
    <!-- Block Content -->
     <div class="talk-to-markus">
      <div class="container">
        <div class="inner-content">
          <div class="col">
            <div class="headlines">
              <h2 class="hero_title_text"><?= $header; ?></h2>
              <div class="title_text"><?= $subheader ?></div>
              <?php 
                $talk_link = get_field('cta_link');
                if ( $talk_link ): ?>
                <a href="<?= esc_url($talk_link['url']); ?>" class="cta-btn-desktop sm" target="<?= esc_attr($talk_link['target'] ?: '_self'); ?>">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
                    <path d="M12.0049 0.393555L19.6055 7.89355L19.7139 8L19.6055 8.10645L12.0049 15.6064L11.9004 15.7109L11.7949 15.6064L10.4648 14.2939L10.3564 14.1875L10.4648 14.0811L15.5244 9.08789H0.349609V6.91211H15.5244L10.4648 1.91895L10.3564 1.8125L10.4648 1.70605L11.7949 0.393555L11.9004 0.289062L12.0049 0.393555Z" fill="black" stroke="black" stroke-width="0.3"/>
                  </svg>
                  <span><?= esc_html($talk_link['title']); ?></span>
                </a>
              <?php endif; ?>
            </div>
          </div>
          <div class="col">
            <div class="image-card" style="background-image: url('<?= esc_url(get_field('markus_image')['url']); ?>);">

              <div class="name">
                <?= get_field('markus_name') ?>
              </div>
            </div>
          </div>
        </div>
      </div>
     </div>

    <div class="outro">
      <div class="container">
        <div class="inner-content">
          <div class="outro-headlines">
              <?php
                $outerHeader = get_field('outer_header');
                $outerSubheader = get_field('outer_subheader');
              ?>
              <h2 class="hero_title_text"><?= $outerHeader; ?></h2>
              <div class="title_text"><?= $outerSubheader ?></div>
          </div>

        </div>
      </div>
    </div>




</div>
