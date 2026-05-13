<?php
/**
 * Inquiry Outcome Block
 */

// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Custom class name
$class_name = 'block--custom-layout__inquiry-outcome';
if (!empty($block['className'])) {
    $class_name .= ' ' . esc_attr($block['className']);
}

// ACF fields
$bgColor   = get_field('inquiry-outcome_background_color') ?: $background;
$header    = get_field('io_header');
$subheader = get_field('io_subheader');
$ioCTALink = get_field('io_cta_link');
?>

<div class="block--custom-layout <?= $class_name; ?>" <?= $anchor_id; ?> style="background-color: <?= esc_attr($bgColor); ?>;">
  <div class="container">
    <div class="content-wrapper">

      <!-- ================= HEADLINE SECTION ================= -->
      <div class="headline-wrapper">
        <div class="headlines">
          <?php if ($header) : ?>
            <h2 class="title_text"><?= esc_html($header); ?></h2>
          <?php endif; ?>

          <?php if ($subheader) : ?>
            <h2 class="subtitle_text"><?= esc_html($subheader); ?></h2>
          <?php endif; ?>
        </div>
        
        <div class="desktop-tablet-only">
          <?php if ($ioCTALink) :
            $link_url    = esc_url($ioCTALink['url']);
            $link_title  = esc_html($ioCTALink['title']);
            $link_target = !empty($ioCTALink['target']) ? esc_attr($ioCTALink['target']) : '_self';
          ?>
            <div class="right">
              <a href="<?= $link_url; ?>" target="<?= $link_target; ?>" class="cta-btn-desktop">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none" aria-hidden="true">
                  <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                </svg>
                <span><?= $link_title; ?></span>
              </a>
            </div>
          <?php endif; ?>
        </div>
        
      </div><!-- /.headline-wrapper -->


      <!-- ================= SWIPER SECTION ================= -->
      <div class="carousel-wrapper">
        <div class="swiper myCaseSwiper">
          <div class="swiper-wrapper">
            <?php if (have_rows('content_repeater')) : ?>
              <?php while (have_rows('content_repeater')) : the_row();
                $icon        = get_sub_field('icon');
                $title       = get_sub_field('title');
                $description = get_sub_field('description');
              ?>
                <div class="content-item fadeIn swiper-slide">
                  <?php if ($icon) : ?>
                    <div class="icon"><?= $icon; ?></div>
                  <?php endif; ?>

                  <?php if ($title) : ?>
                    <h3 class="header_text"><?= $title; ?></h3>
                  <?php endif; ?>
                  
                  <hr>

                  <?php if ($description) : ?>
                    <div class="body_text"><?= $description; ?></div>
                  <?php endif; ?>
                </div>
              <?php endwhile; ?>
            <?php endif; ?>
          </div><!-- /.swiper-wrapper -->
        </div><!-- /.swiper -->


        <!-- ================= SWIPER CONTROLS ================= -->
        <div class="swiper-nav">
          <div class="swiper-button-prev" aria-label="Previous">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none" aria-hidden="true">
              <path d="M7.2 15.6248L8.46 14.3123L3.42 9.06226H18V7.18726H3.42L8.46 1.93726L7.2 0.624756L0 8.12476L7.2 15.6248Z" fill="#868686"/>
            </svg>
          </div>

          <div class="swiper-pagination"></div>

          <div class="swiper-button-next" aria-label="Next">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none" aria-hidden="true">
              <path d="M10.8 0.624756L9.54 1.93726L14.58 7.18726H0V9.06226H14.58L9.54 14.3123L10.8 15.6248L18 8.12476L10.8 0.624756Z" fill="#868686"/>
            </svg>
          </div>
        </div><!-- /.swiper-nav -->
      </div><!-- /.carousel-wrapper -->

      <!-- ================= MOBILE BUTTON ================= -->
      <div class="mobile-only">
        <?php if ($ioCTALink) :
          $link_url    = esc_url($ioCTALink['url']);
          $link_title  = esc_html($ioCTALink['title']);
          $link_target = !empty($ioCTALink['target']) ? esc_attr($ioCTALink['target']) : '_self';
        ?>
          <div class="right">
            <a href="<?= $link_url; ?>" target="<?= $link_target; ?>" class="cta-btn-desktop cta-btn-mobile">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none" aria-hidden="true">
                <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
              </svg>
              <span><?= $link_title; ?></span>
            </a>
          </div>
        <?php endif; ?>
      </div>

    </div><!-- /.content-wrapper -->
  </div><!-- /.container -->
</div><!-- /.block -->