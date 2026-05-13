<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';
$theme = get_field('theme') ?: 'light';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = "block--custom-layout__what-we-do";

if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$bgColor = get_field('what-we-do_background_color');
$title = get_field('wwd_title');
$subtitle = get_field('wwd_subtitle');
$main_description = get_field('description');
$header = get_field('header');
?>

<div class="block--custom-layout <?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">
  <div class="container">
    <div class="headlines">
        <h2 class="title_text"><?php echo $title; ?></h2>
        <h2 class="subtitle_text"><?php echo $subtitle; ?></h2>
        <?php if( !empty( $main_description ) ): ?>
          <div class="description-text"><?= $main_description ?></div>
        <?php endif; ?>
        <?php if( !empty( $header ) ): ?>
          <h3 class="header-text"><?= $header ?></h3>
        <?php endif; ?>
    </div>

    <div class="steps-wrapper">
      <?php if( have_rows('wwd_steps') ): ?>
          
          <?php while( have_rows('wwd_steps') ): the_row(); 
            $step_number = get_row_index();
            $label = get_sub_field('steps_label');
            $sub_label = get_sub_field('steps_sublabel');
            $image = get_sub_field('image'); 
            $outcome_description = get_sub_field('description');
            $cta_link = get_sub_field('cta_link'); 
            $service_list_column = get_sub_field('three_column');
          ?>

          <div class="step-wrapper">
         
            <div class="step-header-card">
              <div class="step-count"><span><?= $step_number; ?></span></div>
              <div class="step-header-text">
                <?php if ( $label ): ?>
                  <div class="step-header-label header_text"><?= $label; ?></div>
                <?php endif; ?>

                <?php if ( $sub_label ): ?>
                  <div class="body_text"><?= $sub_label; ?></div>
                <?php endif; ?>
              </div>
            </div>
        
            <div>
              <p class="what-we-do header_text">What we do</p>

              <?php if( have_rows('steps_services_list') ): ?>
                <div class="services-list <?= $service_list_column ? 'three-column' : 'two-column' ?>">

                  <?php while( have_rows('steps_services_list') ): the_row(); 
                    $service_icon = get_sub_field('svg'); 
                    $service_label = get_sub_field('item_label'); 
                    $service_description = get_sub_field('description'); 
                  ?>
                    <div class="service-item">
                      <?= $service_icon ?>
                      <div class="service-item-description body_text">
                        <?= $service_label ?>
                        <?= $service_description ?>
                      </div>
                    </div>
                  
                  <?php endwhile; ?>
              </div>
              <?php endif; ?>
            </div>
            <!-- Outcome -->
            <div class="step-outcome">

              <div class="svg-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" width="44" height="40" viewBox="0 0 44 40" fill="none">
                  <path d="M21.859 20.641C21.7107 21.1204 21.9789 21.6291 22.4592 21.7773C22.548 21.8048 22.6385 21.8181 22.7273 21.8181C23.1162 21.8181 23.4757 21.5677 23.5956 21.1771C23.9058 20.1734 24.2579 19.2495 24.634 18.3635C25.9256 19.428 27.3657 20 28.9445 20C36.076 20 41.8182 10.3417 41.8182 2.3446C41.8182 1.05196 40.7662 9.48769e-10 39.4736 9.48769e-10C31.4764 -8.52264e-05 21.8182 5.74211 21.8182 12.8737C21.8182 14.3671 22.3252 15.7379 23.2792 16.9764C22.7523 18.1203 22.2675 19.3186 21.859 20.641ZM39.4736 1.81815C39.7638 1.81815 40 2.05432 40 2.3446C40 9.47353 34.8988 18.1818 28.9444 18.1818C27.6597 18.1818 26.4771 17.6598 25.421 16.6578C27.5848 12.521 30.7845 9.67637 35.8558 7.17947C36.3068 6.95753 36.4914 6.41242 36.2705 5.96233C36.0476 5.51131 35.5016 5.32841 35.0533 5.5477C29.9569 8.05705 26.572 11.0218 24.2306 15.1149C23.851 14.4078 23.6364 13.6621 23.6364 12.8737C23.6364 6.91935 32.3446 1.81815 39.4736 1.81815Z" fill="#868686"/>
                  <path d="M38.1818 28.1818C36.4072 28.1818 32.727 29.1707 30.8621 29.7064C30.6148 27.0974 27.2719 26.1739 23.8166 25.4722C22.2408 25.1526 21.0672 24.5871 19.9325 24.0393C18.5334 23.3646 17.2123 22.7272 15.4545 22.7272C13.441 22.7272 11.6075 23.1387 10.5723 23.4236C10.2985 22.4717 9.5216 21.7043 8.49163 21.4986L1.0875 20.0177C0.819376 19.9671 0.543324 20.0337 0.332898 20.2059C0.122557 20.379 0 20.6365 0 20.9091V35.4546C0 35.957 0.40662 36.3636 0.90912 36.3636H6.60512C7.72714 36.3636 8.6833 35.6493 9.09478 34.6465C11.1296 35.6167 20.5444 40 24.5455 40C28.0718 40 35.3294 36.432 40.1314 34.0713C41.3849 33.4552 42.4211 32.9457 43.0931 32.6508C43.4233 32.5053 43.6364 32.1785 43.6364 31.8181C43.6364 29.6768 41.3939 28.1818 38.1818 28.1818ZM8.85657 24.3013L7.50444 33.765C7.44137 34.2098 7.05435 34.5454 6.60512 34.5454H1.81815V22.0178L8.13478 23.2812C8.60796 23.3762 8.92492 23.8237 8.85657 24.3013ZM39.3288 32.4396C34.9609 34.5871 27.6491 38.1818 24.5455 38.1818C21.2385 38.1818 12.555 34.3101 9.48862 32.8187C9.48495 32.8169 9.48094 32.8176 9.47728 32.8158L10.5475 25.3245C11.2088 25.1173 13.2332 24.5454 15.4545 24.5454C16.796 24.5454 17.832 25.0452 19.1433 25.6773C20.3205 26.2455 21.6557 26.8891 23.4552 27.2549C27.4059 28.0556 29.0909 28.8768 29.0909 29.9999C29.0909 30.2218 29.0234 30.3585 28.8503 30.4873C28.2742 30.9188 26.0183 31.6449 17.531 29.1281C17.0508 28.9851 16.5438 29.2613 16.4009 29.7415C16.258 30.2227 16.5332 30.7287 17.0144 30.8716C21.2012 32.1128 24.4034 32.7316 26.6726 32.7316C28.1525 32.7316 29.2356 32.4688 29.9379 31.9441C29.9985 31.8989 30.0427 31.8435 30.0979 31.7948C30.1546 31.7886 30.2106 31.7955 30.2673 31.778C31.875 31.2837 36.4294 29.9999 38.1818 29.9999C39.6645 29.9999 41.2243 30.451 41.6842 31.2961C41.0494 31.5945 40.246 31.9895 39.3288 32.4396Z" fill="#868686"/>
                </svg>
              </div>
              
              <div class="outcome-description-wrapper">
                <div class="content-wrapper">
                  <p class="header_text">Outcome</p>

                  <?php if ( $outcome_description ): ?>
                    <div class="body_text">
                      <?= wp_kses_post($outcome_description); ?>
                    </div>
                  <?php endif; ?>
                </div>
                
                <div class="btn-wrapper">
                  <?php if ( $cta_link ): ?>
                  <div class="step-cta">
                    <a href="<?php echo esc_url($cta_link['url']); ?>" target="<?php echo esc_attr($cta_link['target']); ?>" class="cta-btn-desktop sm">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="19" viewBox="0 0 24 19" fill="none">
                          <path d="M14.3076 0.395508L23.1074 9.39551L23.21 9.5L23.1074 9.60449L14.3076 18.6045L14.2002 18.7148L14.0928 18.6045L12.5527 17.0303L12.4502 16.9248L12.5527 16.8203L18.4639 10.7754H0.849609V8.22461H18.4639L12.5527 2.17969L12.4502 2.0752L12.5527 1.96973L14.0928 0.395508L14.2002 0.285156L14.3076 0.395508Z" fill="black" stroke="black" stroke-width="0.3"/>
                      </svg>
                      <span><?php echo esc_html($cta_link['title']); ?></span>
                    </a>
                  </div>
                  <?php endif; ?>
                </div>


              </div>    

              
            </div>
          </div>
          <?php endwhile; ?>

      <?php endif; ?>

    </div>
  </div>
</div>