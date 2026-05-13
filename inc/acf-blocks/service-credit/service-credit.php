<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$background = get_field('background_color') ?: '#FFFFFF';

// Create class attribute allowing for custom "className" and "align" values.
$class_name = 'block--custom-layout__service-credit';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields - Top Section
$icon = get_field('top_icon');
$header = get_field('top_header');
$subheader = get_field('top_subheader');
$description = get_field('top_description');

// ACF fields - Bottom note
$bottom_note = get_field('bottom_note');
?>

<div class="<?= $class_name ?>" <?= $anchor_id ?> style="background-color: <?= esc_attr($background) ?>;">
    <div class="container">
        
        <!-- Top Section -->
        <div class="service-credit__top">
            <?php if ($icon): ?>
                <div class="service-credit__icon">
                    <img src="<?= esc_url($icon['url']) ?>" alt="<?= esc_attr($icon['alt']) ?>">
                </div>
            <?php endif; ?>
            
            <?php if ($header): ?>
                <h1 class="service-credit__header hero_title_text"><?= esc_html($header) ?></h1>
            <?php endif; ?>
            
            <?php if ($subheader): ?>
                <h2 class="service-credit__subheader hero_subtitle_text"><?= esc_html($subheader) ?></h2>
            <?php endif; ?>
            
            <?php if ($description): ?>
                <div class="service-credit__description body_text">
                    <?= wp_kses_post($description) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tables Section -->
        <div class="service-credit__tables">
            
            <!-- Left Table -->
            <div class="service-credit__left">
                <?php if (have_rows('left_table')): ?>
                    <table class="pricing-table pricing-table--main">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Credit Range</th>
                                <th>Cost Per Credit</th>
                                <th>Credit Expiry</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while (have_rows('left_table')): the_row(); ?>
                                <tr>
                                    <td class="font-weight-bold"><?= esc_html(get_sub_field('name')) ?></td>
                                    <td><?= esc_html(get_sub_field('credit_range')) ?></td>
                                    <td><?= esc_html(get_sub_field('cost_per_credit')) ?></td>
                                    <td><?= esc_html(get_sub_field('credit_expiry')) ?></td>
                                    <td><?= esc_html(get_sub_field('info')) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <!-- Right Boxes -->
            <div class="service-credit__right">
                <?php if (have_rows('right_boxes')): ?>
                    <?php while (have_rows('right_boxes')): the_row(); 
                        $box_header = get_sub_field('box_header');
                        $box_subheader = get_sub_field('box_subheader');
                        $col1_header = get_sub_field('column1_header');
                        $col2_header = get_sub_field('column2_header');
                        $col3_header = get_sub_field('column3_header');
                        $has_col3 = !empty($col3_header);
                    ?>
                        <div class="pricing-box">
                            
                            <?php if ($box_header): ?>
                                <h3 class="pricing-box__header title_text"><?= esc_html($box_header) ?></h3>
                            <?php endif; ?>
                            
                            <?php if ($box_subheader): ?>
                                <p class="pricing-box__subheader body_text"><?= esc_html($box_subheader) ?></p>
                            <?php endif; ?>
                            
                            <?php if (have_rows('box_table')): ?>
                                <table class="pricing-table pricing-table--secondary <?= $has_col3 ? 'pricing-table--three-col' : '' ?>">
                                    <thead>
                                        <tr>
                                            <th><?= esc_html($col1_header ?: 'Column 1') ?></th>
                                            <th><?= esc_html($col2_header ?: 'Column 2') ?></th>
                                            <?php if ($has_col3): ?>
                                                <th><?= esc_html($col3_header) ?></th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while (have_rows('box_table')): the_row(); ?>
                                            <tr>
                                                <td><?= esc_html(get_sub_field('col1')) ?></td>
                                                <td><?= esc_html(get_sub_field('col2')) ?></td>
                                                <?php if ($has_col3): ?>
                                                    <td><?= esc_html(get_sub_field('col3')) ?></td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            <?php endif; ?>
                            
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
            
        </div>

        <?php if ($bottom_note): ?>
            <div class="service-credit__note body_text">
                <?= wp_kses_post($bottom_note) ?>
            </div>
        <?php endif; ?>

    </div>
</div>