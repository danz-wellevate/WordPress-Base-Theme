<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__reports';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('reports_background_color');
$header = get_field('r_header');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <div class="headlines">
      <?php if( !empty( $header ) ): ?>
      <h2 class="title_text"><?= $header ?></h2>
      <?php endif; ?>
    </div>

 <div class="swiper reports-swiper">
  <div class="reports-container">
      <?php
      $reports_query = new WP_Query(array(
        'category_name' => 'reports', 
        'posts_per_page' => -1, 
        'post_status' => 'publish'
      ));

      if ( $reports_query->have_posts() ) :
          while ( $reports_query->have_posts() ) : $reports_query->the_post();
              $report_url = get_permalink();
              $report_title = get_the_title();
              $report_thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
      ?>
          <div class="article-item">
              <div class="featured-article-image">
                  <?php if ($report_thumbnail): ?>
                      <img src="<?= esc_url($report_thumbnail); ?>" alt="<?= esc_attr($report_title); ?>">
                  <?php endif; ?>
              </div>
              <div class="details">
                  <h3>
                      <a href="<?= esc_url($report_url); ?>">
                        <?= esc_html($report_title); ?> 
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 17" fill="none">
                          <path d="M15 1.1543V13.9238H14.5381V1.9248L12.8311 3.63184L1.72266 14.7393L1.41406 14.4307L12.5225 3.32324L14.2295 1.61621H2.23047V1.1543H15Z" fill="black" stroke="black" stroke-width="2"/>
                        </svg>
                      </a>
                  </h3>
                  <p class="report-excerpt"><?= esc_html(get_the_excerpt()); ?></p>
              </div>
          </div>
      <?php
          endwhile;
          wp_reset_postdata();
      else :
          echo '<p>No reports found.</p>';
      endif;
      ?>
  </div>

  <!-- Swiper navigation -->
  <div class="swiper-button-prev">
    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="32" viewBox="0 0 19 32" fill="none">
      <path d="M6.21274 15.7933L18.9 3.10603L15.794 0L2.47955e-05 15.7933L15.794 31.5873L18.9 28.4813L6.21274 15.7933Z" fill="#868686"/>
    </svg>
  </div>
  <div class="swiper-button-next">
    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="32" viewBox="0 0 19 32" fill="none">
    <path d="M12.6873 15.7933L0 3.10603L3.10603 0L18.9 15.7933L3.10603 31.5873L0 28.4813L12.6873 15.7933Z" fill="#868686"/>
  </svg>
  </div>
</div>

  </div>
</div>
