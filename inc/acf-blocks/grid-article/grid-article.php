<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__grid-article';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('grid-article_background_color');

// Use WordPress timezone for accurate month/year
$current_month = date( 'm', current_time( 'timestamp' ) );
$current_year  = date( 'Y', current_time( 'timestamp' ) );

// Build query args
$args = [
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
  
];

// Add Polylang language filter only if Polylang is active
if ( function_exists('pll_current_language') ) {
    $args['lang'] = pll_current_language();
}

$more_query = new WP_Query($args);
$post_count = $more_query->found_posts;
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">

    <!-- Block Content -->
    <div class="inner-container">
      <?php
        $articlesHeader      = get_field('articles_header');
        $articlesSubheader   = get_field('articles_subheader');
        $articlesDescription = get_field('description');
        $articlesButton      = get_field('button');
      ?>
      <div class="section-header">

        <?php if( !empty( $articlesHeader ) ): ?>
          <h2 class="heading"><?= $articlesHeader ?></h2>
        <?php endif; ?>

        <?php if( !empty( $articlesSubheader ) ): ?>
          <p class="descriptor"><?= $articlesSubheader ?></p>
        <?php endif; ?>

        <?php if( !empty( $articlesDescription ) ): ?>
          <div class="description article-description body_text"><?= $articlesDescription ?></div>
        <?php endif; ?>

      </div>
    </div>

    <div class="inner-container this-month-articles">

      <div class="grid-article-wrapper">
        <div class="swiper myArticleSwiper">
          <div class="swiper-wrapper">
            <?php if ( $more_query->have_posts() ) : ?>
              <?php while ( $more_query->have_posts() ) : $more_query->the_post(); ?>
                <?php
                  $thumbnail_url = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
                  $categories    = get_the_category();
                  $category_slug = ! empty( $categories ) ? esc_attr( $categories[0]->slug ) : '';
                  $category_name = ! empty( $categories ) ? esc_html( $categories[0]->name ) : '';
                ?>
                <div class="article-item swiper-slide">

                  <?php if ( $thumbnail_url ) : ?>
                    <div class="article-thumbnail">
                      <img src="<?= esc_url( $thumbnail_url ); ?>" alt="<?= esc_attr( get_the_title() ); ?>">
                    </div>
                  <?php endif; ?>

                  <div class="details">
                    <div class="post-item-details">
                      <div class="category body_text category--<?= $category_slug ?>">
                        <?php if ( $category_name ) : ?>
                          <strong>Wellevate</strong> <?= $category_name ?>
                        <?php endif; ?>
                      </div>
                      <div class="date">
                        <?php echo get_the_date('F d'); ?>
                      </div>
                    </div>

                    <a class="article-link" href="<?php the_permalink(); ?>">
                      <h3 class="article-title header_text"><?= get_the_title(); ?></h3>
                      <p class="article-excerpt body_text">
                        <?php
                          $subtitle = get_the_excerpt();
                          echo mb_strimwidth( wp_strip_all_tags( $subtitle ), 0, 80, '...' );
                        ?>
                      </p>
                      <p class="read-more">
                        Read More
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none">
                          <path d="M15 1V13.7695H14.5381V1.77051L12.8311 3.47754L1.72266 14.585L1.41406 14.2764L12.5225 3.16895L14.2295 1.46191H2.23047V1H15Z" fill="" stroke="" stroke-width=""/>
                        </svg>
                      </p>
                    </a>
                  </div>

                </div>
              <?php endwhile; ?>
              <?php wp_reset_postdata(); ?>

            <?php else : ?>
              <p class="no-posts">No articles found for this month.</p>
            <?php endif; ?>
          </div>
        </div>

        <div class="swiper-controls article-swiper-controls">
          <div class="swiper-nav">
            <div class="swiper-button-prev">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none">
                <path d="M7.2 15.6248L8.46 14.3123L3.42 9.06226H18V7.18726H3.42L8.46 1.93726L7.2 0.624756L0 8.12476L7.2 15.6248Z" fill="#868686"/>
              </svg>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none">
                <path d="M10.8 0.624756L9.54 1.93726L14.58 7.18726H0V9.06226H14.58L9.54 14.3123L10.8 15.6248L18 8.12476L10.8 0.624756Z" fill="#868686"/>
              </svg>
            </div>
          </div>
        </div>
      </div>

      <!-- Button -->
      <div class="button-wrapper">
        <?php if( !empty($articlesButton) && isset($articlesButton['url'], $articlesButton['title']) ): ?>
          <a href="<?= esc_url($articlesButton['url']); ?>" target="<?= esc_attr($articlesButton['target'] ?? '_self'); ?>" class="cta-btn-desktop">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
              <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
            </svg>
            <span><?= esc_html($articlesButton['title']); ?></span>
          </a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>