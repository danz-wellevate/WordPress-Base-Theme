<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__wellevate-plus-how-to-works';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('wellevate-plus-how-to-works_background_color');
$headline = get_field('headline');
$headline_subheader = get_field('headline_subheader');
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
            <p class="subtitle_text">
              <?php echo $headline_subheader; ?>
            </p>
          <?php endif; ?>
      </div>
    </div>

    <div class="main-content">

      <div class="flex-grid how-to-toggle-gallery">

        <!-- Image column -->
        <div class="col">
          <?php if( have_rows('how_it_works') ): ?>
            <div class="image-wrapper">
              <?php 
                $index = 1;
                while ( have_rows('how_it_works') ): the_row(); 
                  $step_image = get_sub_field('step_image');
                  $image_url = $step_image['url'] ?? '';
              ?>
                <div class="how-to-img-item <?php echo $index === 1 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                  <?php if ($image_url): ?>
                    <img src="<?php echo esc_url($image_url); ?>" alt="Step Image <?php echo esc_attr($index); ?>">
                  <?php endif; ?>
                </div>
              <?php $index++; endwhile; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Text column -->
        <div class="col">
            <?php if( have_rows('how_it_works') ): ?>
            <?php 
              $index = 1;
              while( have_rows('how_it_works') ): the_row(); 
              $step_file = get_sub_field('step_number');
              $step_title = get_sub_field('step_title');
              $step_image = get_sub_field('step_image');
              $image_url = $step_image['url'] ?? '';
              $step_words = $step_file ? file_get_contents($step_file['url']) : '';
            ?>
              <div class="step-wrapper">
                <div class="grid-item <?php echo $index === 1 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>">
                  <div class="step-number">
                    <?php if ($step_words): ?>
                    <?php echo $step_words ?>
                    <?php endif; ?>
                  </div>
                  <div class="step-content">
                    <?php if ($step_title): ?>
                    <h3 class="step-title"><?php echo esc_html($step_title); ?></h3>
                    <?php endif; ?>
                  </div>
                </div>
                
      
                <?php if ($image_url): ?>
                  <div class="step-image-mobile">
                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($step_title); ?>">
                  </div>
                <?php endif; ?>
              </div>
            <?php $index++; endwhile; ?>
            <?php endif; ?>
        </div>

      </div>

      <?php 
      $link = get_field('how_it_works_cta_link');
      if( $link ): 
          $link_url = $link['url'];
          $link_title = $link['title'];
          $link_target = $link['target'] ? $link['target'] : '_self';
          ?>
          <a class="cta-btn-desktop sm" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
            <svg class="arrow-svg" xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none">
              <path d="M14.3076 0.549805L23.1074 9.5498L23.21 9.6543L23.1074 9.75879L14.3076 18.7588L14.2002 18.8691L14.0928 18.7588L12.5527 17.1846L12.4502 17.0791L12.5527 16.9746L18.4639 10.9297H0.849609V8.37891H18.4639L12.5527 2.33398L12.4502 2.22949L12.5527 2.12402L14.0928 0.549805L14.2002 0.439453L14.3076 0.549805Z" fill="black" stroke="black" stroke-width="0.3"/>
            </svg>
            <span class="btn-text"><?php echo esc_html( $link_title ); ?></span>
          </a>
      <?php endif; ?>

    </div>


  </div>
</div>