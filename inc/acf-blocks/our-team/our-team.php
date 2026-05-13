<?php
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$class_name = 'block--custom-layout__our-team';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields for the block
$bgColor = get_field('our-team_background_color');
$header = get_field('header');
$subheader = get_field('subheader');
$wellevateTeamImage = get_field('fullwidth_image');
?>

<div class="block--custom-layout <?= esc_attr($class_name) ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($bgColor) ?>;">

  <?php if (!empty($wellevateTeamImage)): ?>
    <div class="fullwidth-image">
      <?= wp_get_attachment_image(
          $wellevateTeamImage['ID'],
          'full',
          false,
          [
            'class' => 'team-image',
            'alt' => esc_attr($wellevateTeamImage['alt']),
            'loading' => 'eager'
          ]
      ); ?>
    </div>
  <?php endif; ?>

  <div class="container">

    <div class="main-header">
      <div class="headlines">
          <?php if ($header): ?>
            <h2 class="title_text"><?= esc_html($header); ?></h2>
          <?php endif; ?>

          <?php if ($subheader): ?>
            <p class="subtitle_text"><?= esc_html($subheader); ?></p>
          <?php endif; ?>
      </div>
    </div>

    <div class="main-content">

      <div class="team-filter">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="advise">Advise</button>
        <button class="filter-btn" data-filter="engage">Engage</button>
        <button class="filter-btn" data-filter="design">Design</button>
        <button class="filter-btn" data-filter="plus">Plus</button>
        <button class="filter-btn" data-filter="management">Office Management</button>
        <button class="filter-btn" data-filter="board">Board</button>
             
        <div class="filter-dropdown">
          <button class="dropdown-toggle" type="button">
            <span class="toggle-text"></span>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div class="dropdown-menu"></div>
        </div>
      </div>

      <div class="team-items" id="team-items"></div>

      <!-- Pagination -->
      <div class="team-pagination" id="team-pagination" style="display: none;">
        <button class="pagination-btn prev-btn" id="prev-btn">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 18l-6-6 6-6"/>
          </svg>
          Back
        </button>
        <div class="pagination-numbers" id="pagination-numbers"></div>
        <button class="pagination-btn next-btn" id="next-btn">
          Next
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 18l6-6-6-6"/>
          </svg>
        </button>
      </div>

    </div>

  </div>
</div>