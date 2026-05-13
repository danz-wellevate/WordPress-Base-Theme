<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__add-in';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('add-in_background_color');

$header = get_field('ai_header');
$description = get_field('ai_description');
$video = get_field('ai_video');

$key_features_title = get_field('ai_key_features_title');
$key_features_image = get_field("ai_image");

$key_benefits_title = get_field('ai_key_benefits_title');
$highlighted_content_icon = get_field('ai_highlighted_content_icon');
$highlighted_content_description = get_field('ai_highlighted_content_description');
$aiCTALink = get_field('ai_cta_link');


?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <div class="headlines fadeIn">
      <h2 class="title_text"><?php echo esc_html($header); ?></h2> 
      <div class="body_text"><?php echo $description; ?></div>
    </div>

    <div class="video-section fadeIn">
      <div class="video-wrapper">
        <video controls playsinline preload="metadata">
          <?php if ( $video ) : ?>
            <source src="<?php echo esc_url( $video['url'] ); ?>" type="<?php echo esc_attr( $video['mime_type'] ); ?>">
          <?php endif; ?>
          Your browser does not support the video tag.
        </video>
      </div>
    </div>

    <h3 class="header_text"><?php echo esc_html($key_features_title); ?></h3>

    <div class="key_features_content fadeIn">
      <?php if ( have_rows('ai_table') ) : ?>
        <?php while ( have_rows('ai_table') ) : the_row(); ?>
            <?php
            $column_title_one = get_sub_field('column_title_one');
            $column_title_two = get_sub_field('column_title_two');
            ?>

            <table class="ai-table">
                <thead>
                    <tr>
                        <th></th>
                        <th><?php echo $column_title_one; ?></th>
                        <th><?php echo $column_title_two; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( have_rows('table_contents') ) : ?>
                        <?php while ( have_rows('table_contents') ) : the_row(); ?>
                            <?php
                            $label   = get_sub_field('label');
                            $icon_one = get_sub_field('icon_one');
                            $icon_two = get_sub_field('icon_two');
                            ?>
                            <tr>
                                <td>
                                    <p class="body_text"><strong><?php echo esc_html($label); ?></strong></p>
                                </td>
                                <td>
                                    <?php if ( $icon_one ) : ?>
                                        <?= $icon_one; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ( $icon_two ) : ?>
                                        <?= $icon_two; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endwhile; ?>
      <?php endif; ?>


      <div class="key_features_image">
        <?php if ( $key_features_image ) : ?>
            <img src="<?php echo esc_url($key_features_image['url']); ?>" alt="<?php echo esc_attr($key_features_image['alt']); ?>" />
        <?php endif; ?>
      </div>
    </div>

    <div class="key_benefits_section">
      <h3 class="header_text"><?php echo esc_html($key_benefits_title); ?></h3>

      <div class="key_benefits_content fadeIn">
        <?php if (have_rows('ai_content_repeater')) : ?>
            <?php while (have_rows('ai_content_repeater')) : the_row();
                $svg = get_sub_field('svg');
                $title = get_sub_field('title');
                $description = get_sub_field('description');
            ?>
                <div class="content-item">      
                    <?php if ( $svg ) : ?>
                      <?= $svg; ?>
                    <?php endif; ?>

                    <div class="text-content">
                      <h4 class="body_text"><b><?php echo esc_html($title); ?></b></h4>
                      <div class="body_text"><?php echo $description; ?></div>
                    </div>
                </div>
              <?php endwhile; ?>
          <?php endif; ?>
      </div>

      <div class="highlighted_content_card fadeIn">
        <?= $highlighted_content_icon; ?>     
        <div class="body_text"><?php echo $highlighted_content_description; ?></div>
      </div>

    </div>

     <?php if ( $aiCTALink ) : 
          $link_url = $aiCTALink['url'];
          $link_title = $aiCTALink['title'];
          $link_target = $aiCTALink['target'] ? $aiCTALink['target'] : '_self';
      ?>
          <div class="right">
            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>" class="cta-btn-desktop">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
              </svg>
              <span><?php echo esc_html($link_title); ?></span>
            </a>
          </div>
      <?php endif; ?>
  </div>
</div>
 