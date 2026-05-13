<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__lets-talk';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('home-lets-talk_background_color');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->
     <?php
      $talkHeader = get_field('talk_header');
      $talkSubheader = get_field('talk_subheader');
      $talkCTALink = get_field('talk_cta_link');
     ?>
     <div class="inner-container">
      <div class="col">
        <div class="section-header">

          <?php if( !empty( $talkHeader ) ): ?>
          <h2 class="heading split-text"><?= $talkHeader ?></h2>
          <?php endif; ?>


          <?php if( !empty( $talkSubheader ) ): ?>
          <p class="header_text split-text"><?= $talkSubheader ?></p>
          <?php endif; ?>

          <?php
          if ( !empty($talkCTALink) && isset($talkCTALink['url'], $talkCTALink['title']) ):
          ?>
            <a href="<?php echo esc_url($talkCTALink['url']); ?>" target="<?php echo esc_attr($talkCTALink['target']); ?>" class="cta-btn-desktop">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                  <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
              </svg>
              <span><?php echo esc_html($talkCTALink['title']); ?></span>
            </a>
          <?php endif; ?>
          
          </div>
      </div>

      <div class="col">
        <div class="image-container">
          <?php
          //$image = get_field('talk_featured_image');
          if ( !empty($image) && isset($image['url'], $image['alt']) ):
          ?>
            <img src="<?= esc_url($image['url']) ?>" alt="<?= esc_attr($image['alt']) ?>">
          <?php endif; ?>
        </div>

        <?php if ( get_field('count_one') ) : ?>
        <div class="project-statistics">
            <div class="col-group left">
                <div class="item expanded">
                    <div class="inner">
                        <p class="header_text"><?php the_field('header_one'); ?></p>
                        <div class="enumeration">
                            <div class="number hero_title_text"><span data-count="<?php echo esc_attr( get_field('count_one') ); ?>"><?php echo esc_html( get_field('count_one') ); ?></span>+</div>
                            <div class="label small_text"><?php the_field('description_one'); ?></div>
                        </div>
                    </div>
                </div>
                <div class="item shrinked">
                    <div class="inner">
                        <p class="header_text"></p>
                        <div class="enumeration">
                            <div class="number title_text"><span data-count="<?php echo esc_attr( get_field('count_two') ); ?>"><?php echo esc_html( get_field('count_two') ); ?></span>+</div>
                            <div class="label small_text"><?php the_field('description_two'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-group right">
                <div class="item shrinked">
                    <div class="inner">
                        <p class="header_text"></p>
                        <div class="enumeration">
                            <div class="number title_text"><span data-count="<?php echo esc_attr( get_field('count_three') ); ?>"><?php echo esc_html( get_field('count_three') ); ?></span>+</div>
                            <div class="label small_text"><?php the_field('description_three'); ?></div>
                        </div>
                    </div>
                </div>
                <div class="item expanded">
                    <div class="inner">
                        <p class="header_text"></p>
                        <div class="enumeration">
                            <div class="number hero_title_text"><span data-count="<?php echo esc_attr( get_field('count_four') ); ?>"><?php echo esc_html( get_field('count_four') ); ?></span>+</div>
                            <div class="label small_text"><?php the_field('description_four'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

      </div>
     </div>
  </div>
</div>
