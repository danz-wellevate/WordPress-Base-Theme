<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__wellevate-plus-our-services';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// Get the correct field names from ACF
$headline = get_field('headline');
$headline_subheader = get_field('headline_subheader');
$comparison_headline = get_field('comparison_headline');
$comparison_headline_subheader = get_field('comparison_headline_subheader');

// ACF fields
$bgColor = get_field('wellevate-plus-our-services_background_color');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->

    <div class="main-header">
      <div class="headlines">
          <?php if (!empty($headline)) : ?>
            <h2 class="title_text">
              <?php echo $headline; ?>
            </h2>
          <?php endif; ?>

          <?php if (!empty($headline_subheader)) : ?>
            <p class="description_text">
              <?php echo $headline_subheader; ?>
            </p>
          <?php endif; ?>
      </div>
    </div>

    <div class="main-content">
      <div class="featured-services">
        <?php if (have_rows('featured_services_repeater')) : ?>
          <?php while (have_rows('featured_services_repeater')) : the_row(); ?>
            <?php 
            $featured_title = get_sub_field('featured_service_title');
            $featured_subtitle = get_sub_field('featured_service_subtitle');
            $featured_description = get_sub_field('featured_service_description');
            $featured_service_cta_link = get_sub_field('featured_service_cta_link'); 
            ?>
            <div class="featured-item">
              <?php if (!empty($featured_title)) : ?>
                <h3><?php echo esc_html($featured_title); ?></h3>
              <?php endif; ?>

              <?php if (!empty($featured_subtitle)) : ?>
                <p><?php echo esc_html($featured_subtitle); ?></p>
              <?php endif; ?>

              <div class="divider"></div>
              
              <?php if (!empty($featured_description)) : ?>
                <div class="featured-text"><?php echo $featured_description; ?></div>
              <?php endif; ?>

              <?php if (!empty($featured_service_cta_link)) : ?>

                <a href="<?= esc_url($featured_service_cta_link['url']); ?>" target="<?= esc_attr($featured_service_cta_link['target'] ?: '_self'); ?>" class="cta-btn-desktop sm">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                      <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                  </svg>
                  <span><?= $featured_service_cta_link['title']; ?></span>
                </a>

              <?php endif; ?>
            </div>
          <?php endwhile; ?>
        <?php endif; ?>
      </div>

      <!-- Second Headline Section for Comparison Table -->
      <div class="main-header">
        <div class="headlines">
            <?php if (!empty($comparison_headline)) : ?>
              <h2 class="title_text">
                <?php echo $comparison_headline; ?>
              </h2>
            <?php endif; ?>

            <?php if (!empty($comparison_headline_subheader)) : ?>
              <p class="subtitle_text">
                <?php echo $comparison_headline_subheader; ?>
              </p>
            <?php endif; ?>
        </div>
      </div>

      <div class="comparison-table-wrapper">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th scope="col" class="dark-grey-bg"></th>
              <th scope="col" class="black-bg">Free Version</th>
              <th scope="col" class="black-bg">Premium Version</th>
              <th scope="col" class="black-bg">Custom Add-in</th>
            </tr>
          </thead>
          <tbody>
              <?php if (have_rows('pos_table')) : ?>
              <?php while (have_rows('pos_table')) : the_row(); ?>
                <?php
                $row_feature_icon = get_sub_field('feature_svg');
                $row_feature = get_sub_field('feature');
                $free_icon = get_sub_field('free_version_icon');
                $free_version = get_sub_field('free_version_description');
                $premium_icon = get_sub_field('premium_version_icon');
                $premium_version = get_sub_field('premium_version_description');
                $custom_add_in_icon = get_sub_field('custom_add_in_icon');
                $custom_add_in = get_sub_field('custom_add_in_description');
                ?>
                <tr>
                  <td class="grey-bg">
                    <div class="td-cell">
                      <?php if ( !empty($row_feature_icon)) : ?>
                        <img src="<?php echo esc_url($row_feature_icon['url']); ?>" alt="<?php echo esc_attr($row_feature_icon['alt']); ?>"> 
                      <?php endif;?>
                      <?php echo esc_html($row_feature); ?>
                    </div>
                  </td>
                  <td>
                    <div class="td-cell">
                      <?php if (!empty($free_icon)) : ?>
                        <img src="<?php echo esc_url($free_icon['url']); ?>" alt="<?php echo esc_attr($free_icon['alt']); ?>">
                      <?php endif; ?>
                      <?php echo esc_html($free_version); ?>
                    </div>
                  </td>
                  <td>
                    <div class="td-cell">
                      <?php if (!empty($premium_icon)) : ?>
                        <img src="<?php echo esc_url($premium_icon['url']); ?>" alt="<?php echo esc_attr($premium_icon['alt']); ?>">
                      <?php endif; ?>
                      <?php echo esc_html($premium_version); ?>
                    </div>
                  </td>
                  <td>
                    <div class="td-cell">
                      <?php if (!empty($custom_add_in_icon)) : ?>
                        <img src="<?php echo esc_url($custom_add_in_icon['url']); ?>" alt="<?php echo esc_attr($custom_add_in_icon['alt']); ?>">
                      <?php endif; ?>
                      <?php echo esc_html($custom_add_in); ?>
                    </div>
                  </td>
                </tr>
              <?php endwhile; ?>
              <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>