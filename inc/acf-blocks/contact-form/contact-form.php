<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__contact-form';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('contact-form_background_color');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <!-- Block Content -->

      <div class="main-header">
        <?php if (get_field('page_header') || get_field('page_subheader')): ?>
          <div class="header-section">
            <?php if (get_field('page_header')): ?>
              <h2><?php echo get_field('page_header'); ?></h2>
            <?php endif; ?>
            <?php if (get_field('page_subheader')): ?>
              <h3><?php echo get_field('page_subheader'); ?></h3>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>


      <div class="main-content">
        <div class="inner-container">

          <div class="col">
            <?php
            $brand_logo = get_field('brand_logo');
            $ci_header = get_field('ci_header');
            $ci_subheader = get_field('ci_subheader');
            ?>

            <div class="brand-logo">
              <?php if ($brand_logo): ?>
                <img src="<?php echo esc_url($brand_logo['url']); ?>" alt="<?php echo esc_attr($brand_logo['alt']); ?>" />
              <?php endif; ?>
            </div>
            <?php if ($ci_header || $ci_subheader): ?>
              <div class="ci-content">
              <?php if ($ci_header): ?>
              <h3 class="ci-header"><?php echo esc_html($ci_header); ?></h3>
              <?php endif; ?>
              <?php if ($ci_subheader): ?>
              <p class="ci-subheader"><?php echo esc_html($ci_subheader); ?></p>
              <?php endif; ?>
              </div>
            <?php endif; ?>

            <div class="divider"></div>
            
            <?php if (have_rows('contact_details')): ?>
              <div class="contact-details">
              <?php while (have_rows('contact_details')): the_row(); ?>
                <?php
                $cd_svg_icon = get_sub_field('cd_svg_icon');
                $cd_rich_text = get_sub_field('cd_rich_text');
                ?>
                <div class="contact-detail-item">
                  <?php if ($cd_svg_icon): ?>
                     <?php echo $cd_svg_icon ?>
                  <?php endif; ?>
                  <?php if ($cd_rich_text): ?>
                    <div class="contact-text">
                    <?php echo wp_kses_post($cd_rich_text); ?>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endwhile; ?>
              </div>
            <?php endif; ?>

            <?php
            $facebook_link = get_field('facebook_link');
            $linkedin_link = get_field('linkedin_link');
            ?>


            <div class="social-links list-block-social-desktop">

              <?php if ($linkedin_link): ?>
              <div class="social-media-icons" style="display: flex; gap: 10px;">
                <a href="<?php echo esc_url($linkedin_link); ?>" target="_blank" rel="noopener noreferrer">
                  <svg xmlns="http://www.w3.org/2000/svg" width="26" height="29" viewBox="0 0 26 26" fill="none">
                    <path d="M23.0003 0.261841H2.52323C1.27428 0.261841 0.26178 1.27434 0.26178 2.52329V23.0003C0.26178 24.2493 1.27428 25.2618 2.52323 25.2618H23.0003C24.2493 25.2618 25.2618 24.2493 25.2618 23.0003V2.52329C25.2618 1.27434 24.2493 0.261841 23.0003 0.261841ZM7.99784 21.8485C7.99784 22.212 7.70321 22.5066 7.33973 22.5066H4.53829C4.1748 22.5066 3.88017 22.212 3.88017 21.8485V10.105C3.88017 9.74149 4.1748 9.44685 4.53829 9.44685H7.33973C7.70321 9.44685 7.99784 9.74149 7.99784 10.105V21.8485ZM5.93901 8.33985C4.46918 8.33985 3.27762 7.14829 3.27762 5.67846C3.27762 4.20863 4.46918 3.01708 5.93901 3.01708C7.40883 3.01708 8.60039 4.20863 8.60039 5.67846C8.60039 7.14829 7.4089 8.33985 5.93901 8.33985ZM22.6381 21.9015C22.6381 22.2357 22.3671 22.5066 22.033 22.5066H19.0268C18.6927 22.5066 18.4217 22.2357 18.4217 21.9015V16.3931C18.4217 15.5714 18.6628 12.7923 16.2743 12.7923C14.4216 12.7923 14.0458 14.6945 13.9704 15.5482V21.9015C13.9704 22.2357 13.6995 22.5066 13.3652 22.5066H10.4578C10.1236 22.5066 9.85268 22.2357 9.85268 21.9015V10.052C9.85268 9.7178 10.1236 9.44685 10.4578 9.44685H13.3652C13.6994 9.44685 13.9704 9.7178 13.9704 10.052V11.0765C14.6573 10.0455 15.6783 9.2498 17.852 9.2498C22.6656 9.2498 22.6381 13.7469 22.6381 16.2179V21.9015Z" fill="#868686"/>
                  </svg>
                </a>
              </div>
              <?php endif; ?>

              <?php if ($facebook_link): ?>
              <div class="social-media-icons" style="display: flex; gap: 10px;">
                <a href="<?php echo esc_url($facebook_link); ?>" target="_blank" rel="noopener noreferrer">
                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="29" viewBox="0 0 43 30" fill="none">
                  <path d="M42.114 4.69428C41.6185 2.85867 40.1661 1.41168 38.3242 0.917412C34.9594 0 21.4995 0 21.4995 0C21.4995 0 8.04021 0 4.67531 0.88263C2.86886 1.37638 1.38102 2.85894 0.885512 4.69428C0 8.04697 0 15 0 15C0 15 0 21.9881 0.885512 25.3057C1.38155 27.1411 2.83343 28.5881 4.67558 29.0823C8.07564 30 21.5 30 21.5 30C21.5 30 34.9594 30 38.3242 29.1174C40.1664 28.6234 41.6185 27.1764 42.1146 25.341C42.9998 21.9881 42.9998 15.0353 42.9998 15.0353C42.9998 15.0353 43.0353 8.04697 42.114 4.69428ZM17.2142 21.4235V8.57655L28.4067 15L17.2142 21.4235Z" fill="#868686"/>
                </svg>
                </a>
              </div>
              <?php endif; ?>



            </div>
          </div>

          <div class="col">
            <div class="form-wrapper">
              <div class="form-header">
                <?php if (get_field('form_header')): ?>
                  <h3><?php echo esc_html(get_field('form_header')); ?></h3>
                <?php endif; ?>
                <?php if (get_field('form_subheader')): ?>
                  <p><?php echo esc_html(get_field('form_subheader')); ?></p>
                <?php endif; ?>
              </div>
              <div class="form-shortcode">
                <?php if (get_field('form_shortcode')): ?>
                  <?php echo do_shortcode( get_field('form_shortcode') ); ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

  </div>
</div>