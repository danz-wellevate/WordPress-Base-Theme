<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__home-featured-articles';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('home-featured-articles_background_color');
$articlesButton = get_field('button'); // Get the button field
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->
     <div class="inner-container">
          <?php
            $articlesHeader = get_field('articles_header');
            $articlesSubheader = get_field('articles_subheader');
            $articlesDescription = get_field('description');
          ?>
        <div class="section-header">

          <?php if( !empty( $articlesHeader ) ): ?>
            <h2 class="heading"><?= $articlesHeader ?></h2>
          <?php endif; ?>


          <?php if( !empty( $articlesSubheader ) ): ?>
            <p class="descriptor"><?= $articlesSubheader ?></p>
          <?php endif; ?>

          <?php if( !empty( $articlesDescription ) ): ?>
            <p class="description article-description"><?= $articlesDescription ?></p>
          <?php endif; ?>

        </div>
     </div>

    <div class="inner-container">
      <div class="flex-grid">
        <div class="col">
          <div class="col-title">
            <h3>This Month</h3>
          </div>

          <div class="featured-articles-list">
            <div class="article-item">
            <?php
            $featured_post = get_field('featured_articles');
            if( $featured_post ): ?>
              <?php
                // If 'featured_articles' is a post object or an array of post objects
                if (is_array($featured_post)) {
                  foreach ($featured_post as $post) {
                    $thumbnail_url = get_the_post_thumbnail_url($post->ID, 'medium');
                    if ($thumbnail_url) {
                      echo '<div class="featured-article-image image-container">';
                      echo '<img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr(get_the_title($post->ID)) . '">';
                      echo '</div>';
                    }
                    echo '<h3>' . esc_html($post->post_title) . '</h3>';
                  }
                } else {
                  // Single post object
                  $thumbnail_url = get_the_post_thumbnail_url($featured_post->ID, 'medium');
                  if ($thumbnail_url) {
                    echo '<div class="featured-article-image image-container">';
                    echo '<img src="' . esc_url($thumbnail_url) . '" alt="' . esc_attr(get_the_title($featured_post->ID)) . '">';
                    echo '</div>';
                  }
                }
              ?>
              <div class="details">
                <h3>
                  <a href="<?= esc_url(get_permalink($featured_post->ID)); ?>">
                    <?= esc_html(get_the_title($featured_post->ID)); ?> 
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 17" fill="none">
                      <path d="M15 1.1543V13.9238H14.5381V1.9248L12.8311 3.63184L1.72266 14.7393L1.41406 14.4307L12.5225 3.32324L14.2295 1.61621H2.23047V1.1543H15Z" fill="black" stroke="black" stroke-width="2"/>
                    </svg>
                  </a>
                </h3>
                <?php if (get_the_excerpt($featured_post->ID)) : ?>
                  <div class="article-excerpt"><?php echo get_the_excerpt($featured_post->ID); ?></div>
                <?php endif; ?>
              </div>

            <?php endif; ?>
            </div>
          </div>

          <!-- Button for Desktop only -->
          <div class="button-wrapper desktop-only">
            <?php if( !empty($articlesButton) && isset($articlesButton['url'], $articlesButton['title']) ): ?>
              <a href="<?= esc_url($articlesButton['url']); ?>" target="<?= esc_attr($articlesButton['target'] ?? '_self'); ?>" class="cta-btn-desktop articles-cta">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                  <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                </svg>
                <span><?= esc_html($articlesButton['title']); ?></span>
              </a>
            <?php endif; ?>
          </div>

        </div>
        <div class="col">
          <div class="col-title">
            <h3>More from Wellevate</h3>
          </div>
          
          <div class="more-articles-list">
            <?php
            $args = [
              'post_type'      => 'post',
              'posts_per_page' => 2,
              'offset'         => 1,
              'orderby'        => 'date',
              'order'          => 'DESC',
            ];

            $more_query = new WP_Query($args);

            if ($more_query->have_posts()) :
              while ($more_query->have_posts()) : $more_query->the_post();
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                ?>
                
                <div class="article-item">
                  <?php if ($thumbnail_url) : ?>
                    <div class="featured-article-image image-container">
                      <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                    </div>
                  <?php endif; ?>
                  
                  <div class="details">
                    <h3>
                      <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?> 
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 17" fill="none">
                          <path d="M15 1.1543V13.9238H14.5381V1.9248L12.8311 3.63184L1.72266 14.7393L1.41406 14.4307L12.5225 3.32324L14.2295 1.61621H2.23047V1.1543H15Z" fill="black" stroke="black" stroke-width="2"/>
                        </svg>
                      </a>
                    </h3>
                    <?= the_excerpt(); ?>
                  </div>
                </div>

              <?php
              endwhile;
              wp_reset_postdata();
            endif;
            ?>
          </div>

        </div>
      </div>

      <!-- Button for Tablet and Mobile - appears after all articles -->
      <div class="button-wrapper tablet-mobile-only">
        <?php if( !empty($articlesButton) && isset($articlesButton['url'], $articlesButton['title']) ): ?>
          <a href="<?= esc_url($articlesButton['url']); ?>" target="<?= esc_attr($articlesButton['target'] ?? '_self'); ?>" class="cta-btn-desktop articles-cta">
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