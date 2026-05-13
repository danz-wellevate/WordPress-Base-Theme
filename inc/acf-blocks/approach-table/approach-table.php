<?php
/**
 * Approach Table Block Template
 *
 * @package SDEV
 * @subpackage SDEV WP
 * @since SDEV WP Theme 2.0
 */  

    // Support custom "anchor" values.
    $anchor = '';
    if ( ! empty( $block['anchor'] ) ) {
        $anchor = 'id="' . esc_attr( $block['anchor'] ) . '" ';
    }

    // Get acf fields value and set default
    $theme = get_field('theme') ?: 'light';
    $background = get_field('background_color') ?: '#FFFFFF';
    $content = get_field('content');
    $business_image = get_field('business_name');
    $at_headline = get_field('table_headline');
    $at_subheader = get_field('table_subheader');


    // Create class attribute allowing for custom "className" and "align" values.
    $class_name = 'block--custom-layout__approach-table';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }
    if ( ! empty( $block['align'] ) ) {
        $class_name .= ' align' . $block['align'];
    }

    $class_name .= ' block-theme-'.$theme;

    // Show preview image in preview mode
    if(get_field('preview_image')) :

        echo '<img src="'.\SDEV\Utils::getThemeResourcePath('src/views/blocks/').get_field('preview_image').'" style="width: 100%;" />';

    else :
?>

    <div class="block--custom-layout <?= $class_name ?>" <?= $anchor ?> style="background-color:<?= $background ?>;">
        <div class="container">

            <div class="inner-container">
                <div class="headlines">
                    <h2 class="heading"><?php echo $at_headline; ?></h2>
                    <p class="descriptor">
                        <?php echo $at_subheader; ?>
                    </p>
                </div>
            </div>

            <table class="table table-business-approach fadeIn">
            

                <thead>
                        <tr>
                            <th scope="col"  ></th>
                            <th scope="col" >
                                <img src="<?php echo esc_url($business_image['url']); ?>" alt="<?php echo esc_attr($business_image['alt']); ?>" class="business_image"  />
                            </th>


                            <?php if (have_rows('approach_table_header')): ?>
                                <?php 
                                    $headers = []; 
                                    while (have_rows('approach_table_header')): the_row(); 
                                        $headers[] = get_sub_field('table_header');
                                    endwhile; 
                                ?>

                                <?php foreach ($headers as $header): ?>
                                    <th scope="col" class="hide-on-mobile">
                                        <?php echo esc_html($header); ?>
                                    </th>
                                <?php endforeach; ?>
                            <?php endif; ?>
                    

                            <?php if (!empty($headers) && in_array('freelancer', array_map('strtolower', $headers))): ?>
                            
                                    <th colspan="<?php echo count($headers) + 1; ?>">
                                        <select id="columnSelector" class="mobile-dropdown">
                                            <?php foreach ($headers as $header_option): ?>
                                                <option value="<?php echo sanitize_title($header_option); ?>-column">
                                                    <?php echo esc_html($header_option); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </th>
                            
                            <?php endif; ?>
                        </tr>
                    </thead>



                <?php 
                if( have_rows('business_approach_table') ): ?>
                    <tbody>
                        <?php while( have_rows('business_approach_table') ): the_row(); 
                            $row_title = get_sub_field('service_textarea');
                            $freelancer = get_sub_field('freelancer');
                            $agencies = get_sub_field('agencies');
                            $in_house_team = get_sub_field('in_house_team');
                            $ai_tools = get_sub_field('ai_tools');
                        ?>
                        <tr>
                            <th><?= $row_title ?></th>
                            <td class="wellevate-column">
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="25" viewBox="0 0 34 25" fill="none">
                                    <path d="M12.2886 24.5246L0.888611 13.1246L3.73861 10.2746L12.2886 18.8246L30.6386 0.474609L33.4886 3.32461L12.2886 24.5246Z" fill="#0037FF"/>
                                </svg>
                            </td>
                            <td  class="freelancer-column">
                                <?php if ($freelancer === 'yes') { ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="34" height="25" viewBox="0 0 34 25" fill="none">
                                        <path d="M11.8886 24.5246L0.488647 13.1246L3.33865 10.2746L11.8886 18.8246L30.2386 0.474609L33.0886 3.32461L11.8886 24.5246Z" fill="black"/>
                                    </svg>
                                <?php } elseif ($freelancer === 'no') { ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="31" viewBox="0 0 30 31" fill="none">
                                        <path d="M12.3993 15.4997L0.088623 27.8104L2.38368 30.1056L14.6943 17.7948L27.005 30.1054L29.3 27.8104L16.9894 15.4997L29.3 3.1891L27.005 0.894043L14.6943 13.2047L2.38368 0.894189L0.088623 3.18926L12.3993 15.4997Z" fill="#868686"/>
                                    </svg>
                                <?php } ?>
                            </td>
                            <td  class="agencies-column">
                            <?php if ($agencies === 'yes') { ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="25" viewBox="0 0 34 25" fill="none">
                                    <path d="M11.8886 24.5246L0.488647 13.1246L3.33865 10.2746L11.8886 18.8246L30.2386 0.474609L33.0886 3.32461L11.8886 24.5246Z" fill="black"/>
                                </svg>
                            <?php } elseif ($agencies === 'no') { ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="31" viewBox="0 0 30 31" fill="none">
                                    <path d="M12.3993 15.4997L0.088623 27.8104L2.38368 30.1056L14.6943 17.7948L27.005 30.1054L29.3 27.8104L16.9894 15.4997L29.3 3.1891L27.005 0.894043L14.6943 13.2047L2.38368 0.894189L0.088623 3.18926L12.3993 15.4997Z" fill="#868686"/>
                                </svg>
                            <?php } ?>
                            </td>
                            <td class="in-house-team-column">
                            <?php if ($in_house_team === 'yes') { ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="25" viewBox="0 0 34 25" fill="none">
                                    <path d="M11.8886 24.5246L0.488647 13.1246L3.33865 10.2746L11.8886 18.8246L30.2386 0.474609L33.0886 3.32461L11.8886 24.5246Z" fill="black"/>
                                </svg>
                            <?php } elseif ($in_house_team === 'no') { ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="31" viewBox="0 0 30 31" fill="none">
                                    <path d="M12.3993 15.4997L0.088623 27.8104L2.38368 30.1056L14.6943 17.7948L27.005 30.1054L29.3 27.8104L16.9894 15.4997L29.3 3.1891L27.005 0.894043L14.6943 13.2047L2.38368 0.894189L0.088623 3.18926L12.3993 15.4997Z" fill="#868686"/>
                                </svg>
                            <?php } ?>
                            </td>
                            <td class="ai-tools-column">
                            <?php if ($ai_tools === 'yes') { ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="34" height="25" viewBox="0 0 34 25" fill="none">
                                    <path d="M11.8886 24.5246L0.488647 13.1246L3.33865 10.2746L11.8886 18.8246L30.2386 0.474609L33.0886 3.32461L11.8886 24.5246Z" fill="black"/>
                                </svg>
                            <?php } elseif ($ai_tools === 'no') { ?>
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="31" viewBox="0 0 30 31" fill="none">
                                    <path d="M12.3993 15.4997L0.088623 27.8104L2.38368 30.1056L14.6943 17.7948L27.005 30.1054L29.3 27.8104L16.9894 15.4997L29.3 3.1891L27.005 0.894043L14.6943 13.2047L2.38368 0.894189L0.088623 3.18926L12.3993 15.4997Z" fill="#868686"/>
                                </svg>
                            <?php } ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                <?php endif; ?>

            </table>

        </div>
    </div>

<?php endif; ?>