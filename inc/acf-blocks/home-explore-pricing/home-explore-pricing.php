<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__home-explore-pricing';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('home-explore-pricing_background_color');
$margin = get_field('home_pricing_margin');
$padding = get_field('home_pricing_no_padding');
$color = get_field('home_pricing_color');
$row_reverse = get_field('home_pricing_row_reverse');
$description = get_field('home_pricing_description');
$cta_background_color = get_field('home_explore_cta_background_color');
$cta_color = get_field('home_explore_cta_color');
?>

<div 
    class="block--custom-layout <?= esc_attr( $class_name ); ?> <?= $margin ? 'margin' : ''; ?>  <?= esc_attr( $class_name ); ?> <?= $padding ? 'no-padding' : ''; ?>" 
    <?= $anchor_id; ?> 
    style="background-color: <?= esc_attr( $bgColor ); ?>;">

  <div class="container">
    <?php
      $pricingHeader = get_field('home_pricing_header');
      $pricingSubheader = get_field('home_pricing_subheader');
      $secondaryPricingHeader = get_field('secondary_home_pricing_header');
      $secondaryPricingSubheader = get_field('secondary_home_pricing_subheader');
      $pricingCTALink = get_field('home_pricing_cta_link');
      $removeAlignCenter = get_field('allow_image_overlay') ? 'remove-align-center' : '';
      $image = get_field('home_pricing_featured_image');
      $hasOverlayImg = get_field('allow_image_overlay');
    ?>

    <div class="inner-container <?= $row_reverse ? 'row-reverse' : ''; ?> <?= esc_attr($removeAlignCenter); ?>">

      <!-- Col 1: Text Content -->
      <div class="col">
        <div class="section-header">
          <div class="headlines">
            <?php if( !empty( $pricingHeader ) ): ?>
              <h2 class="title_text" style="color: <?= esc_attr( $color ); ?>;"><?= $pricingHeader ?></h2>
            <?php endif; ?>

            <?php if( !empty( $pricingSubheader ) ): ?>
              <p class="subtitle_text"><?= $pricingSubheader ?></p>
            <?php endif; ?>
          </div>

          <?php if( !empty( $description ) ): ?>
            <div class="body_text" style="color: <?= esc_attr( $color ); ?>;"><?= $description ?></div>
          <?php endif; ?>

          <?php if( !empty( $secondaryPricingHeader ) ): ?>
          <div class="headlines">
              <h2 class="title_text" style="color: <?= esc_attr( $color ); ?>;"><?= $secondaryPricingHeader ?></h2>
          </div>
          <?php endif; ?>

          <?php if( !empty( $secondaryPricingSubheader ) ): ?>
            <div class="body_text" style="color: <?= esc_attr( $color ); ?>;"><?= $secondaryPricingSubheader ?></div>
          <?php endif; ?>

          <!-- Desktop/Tablet Button -->
          <div class="desktop-tablet-only">
            <?php if ( !empty($pricingCTALink) && isset($pricingCTALink['url'], $pricingCTALink['title']) ): ?>
              <a href="<?php echo esc_url($pricingCTALink['url']); ?>" target="<?php echo esc_attr($pricingCTALink['target'] ?? '_self'); ?>" class="cta-btn-desktop" style="background-color: <?= esc_attr( $cta_background_color ); ?>; color: <?= esc_attr( $cta_color ); ?>;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                  <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="<?= esc_attr( $cta_color ); ?>" stroke="<?= esc_attr( $cta_color ); ?>" stroke-width="0.3"/>
                </svg>
                <span><?php echo esc_html($pricingCTALink['title']); ?></span>
              </a>
            <?php endif; ?>
          </div>

        </div>
      </div>

      <!-- Col 2: Image + Mobile Button -->
      <div class="col">

        <?php if (!empty($image) && isset($image['url'], $image['alt'])): ?>
          <img 
            <?php if ($hasOverlayImg) echo 'class="overlay-img"'; ?>
            <?php if ($image['alt'] === 'credit-estimator') echo 'style="transform: scale(1.15);"'; ?>
            src="<?= esc_url($image['url']) ?>" 
            alt="<?= esc_attr($image['alt']) ?>"
          >
        <?php endif; ?>

        <!-- Mobile Button (appears after image) -->
        <div class="mobile-only">
          <?php if ( !empty($pricingCTALink) && isset($pricingCTALink['url'], $pricingCTALink['title']) ): ?>
            <a href="<?php echo esc_url($pricingCTALink['url']); ?>" target="<?php echo esc_attr($pricingCTALink['target'] ?? '_self'); ?>" class="cta-btn-desktop cta-btn-mobile" style="background-color: <?= esc_attr( $cta_background_color ); ?>; color: <?= esc_attr( $cta_color ); ?>;">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="<?= esc_attr( $cta_color ); ?>" stroke="<?= esc_attr( $cta_color ); ?>" stroke-width="0.3"/>
              </svg>
              <span><?php echo esc_html($pricingCTALink['title']); ?></span>
            </a>
          <?php endif; ?>
        </div>

      </div>

    </div>
  </div>
</div>