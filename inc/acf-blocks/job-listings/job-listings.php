<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__job-listings';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor        = get_field('job-listings_background_color');
$header         = get_field('header');
$subheader      = get_field('subheader');
$articlesButton = get_field('articles_button');
$theme          = get_field('theme') ?: 'light';
$postsPerPage   = get_field('posts_per_page') ?: 3;
?>

<div class="block--custom-layout <?= esc_attr($class_name); ?> theme-<?= esc_attr($theme); ?>" <?= $anchor_id; ?> style="background-color: <?= esc_attr($bgColor); ?>;">
  <div class="container">

    <div class="main-header">
      <div class="headlines">
        <?php if ( ! empty( $header ) ) : ?>
          <h2 class="hero_title_text"><?= esc_html($header); ?></h2>
        <?php endif; ?>

        <?php if ( ! empty( $subheader ) ) : ?>
          <p class="hero_subtitle_text"><?= esc_html($subheader); ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="inner-container">

      <?php
      $args = [
        'post_type'      => 'jobs',
        'posts_per_page' => intval($postsPerPage),
        'orderby'        => 'date',
        'order'          => 'DESC',
      ];

      $more_query = new WP_Query($args);

      if ($more_query->have_posts()) : ?>

      <div class="job-listings-wrapper">

          <?php while ($more_query->have_posts()) : $more_query->the_post();
            $categories = get_the_category();
            ?>

            <div class="article-item">
              <div class="details">
                <div class="post-item-details">
                  <div class="category body_text">
                    <?php if ( ! empty( $categories ) ) : ?>
                      <strong>Wellevate</strong> <?= esc_html($categories[0]->name); ?>
                    <?php endif; ?>
                  </div>
                  <div class="date">
                    <?= esc_html(get_the_date('F d')); ?>
                  </div>
                </div>

                <div class="job-details">
                  <h3 class="article-title header_text">
                    <?= esc_html(get_the_title()); ?>
                  </h3>

                  <div class="work-setup">
                    <?php
                    $field = get_field_object('work_settings', get_the_ID());
                    if ( ! empty( $field['value'] ) ) :
                      foreach ( $field['value'] as $value ) :
                        $label = $field['choices'][ $value ];
                        echo '<span class="work-setting-tag small_text">' . esc_html($label) . '</span>';
                      endforeach;
                    endif; ?>
                  </div>


                  <div class="article-excerpt small_text">
                    <?php the_excerpt(); ?>
                  </div>

                  <svg xmlns="http://www.w3.org/2000/svg" width="310" height="1" viewBox="0 0 310 1" fill="none">
                    <path d="M0 0.398438H310" stroke="#868686" stroke-width="0.8"/>
                  </svg>

                  <?php $indeed_link = get_field('indeed_link', get_the_ID()); ?>
                  <?php if ( ! empty( $indeed_link ) ) : ?>
                    <a href="<?= esc_url($indeed_link['url']); ?>" target="<?= esc_attr($indeed_link['target']); ?>" class="btn btn-apply body_text">
                      <?= esc_html($indeed_link['title']); ?>
                    </a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
        <?php endwhile;
          wp_reset_postdata(); ?>

          
        
      </div>


      <?php else : ?>
          <div class="no-listings-wrapper">
            <div class="col">
              <?php if (pll_current_language() == 'de') : ?>
                <h3 class="title-text">Zurzeit sind keine Stellen offen.</h3>
              <?php else : ?>
                <h3 class="title-text">No open positions right now.</h3>
              <?php endif; ?>
              
              <?php if (pll_current_language() == 'de') : ?>
              <p class="body_text">
                Aktuell haben wir keine offenen Positionen.
                Folge uns auf LinkedIn, um auf dem Laufenden zu bleiben.
              </p>
              <?php else : ?>
              <p class="body_text">
                We're not currently hiring.<br>
                Follow us on LinkedIn to stay updated.
              </p>
              <?php endif; ?>

            </div>
            <div class="col">
            <img class="fluid-img" src="<?php echo wp_get_upload_dir()['baseurl']; ?>/2026/03/Empty-Banner-Placeholder.avif" alt="">
            </div>
          </div>

      <?php endif; ?>

      <!-- CTA Button -->
      <?php
      $jobsCTALink = get_field('cta_link');
      if ( !empty($jobsCTALink) && isset($jobsCTALink['url'], $jobsCTALink['title']) ):
      ?>
        <a href="<?php echo esc_url($jobsCTALink['url']); ?>" target="<?php echo esc_attr($jobsCTALink['target']); ?>" class="cta-btn-desktop sm">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
              <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
          </svg>
          <span><?php echo esc_html($jobsCTALink['title']); ?></span>
        </a>
      <?php endif; ?>

    </div>

  </div>
</div>