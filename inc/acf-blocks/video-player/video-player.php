<?php
// Gutenberg Block Settings
$anchor_id = !empty($block['anchor']) ? 'id="' . esc_attr($block['anchor']) . '"' : '';
$bgColor   = get_field('video-player_background_color') ?: '#FFFFFF';

// CSS classes
$class_name = 'block--custom-layout__video-player';
if (!empty($block['className'])) {
    $class_name .= ' ' . $block['className'];
}

// ACF fields
$video = get_field('video_file');
?>

<div class="block--custom-layout <?php echo esc_attr($class_name); ?>"
     <?php echo $anchor_id; ?>
     style="background-color: <?php echo esc_attr($bgColor); ?>;">

    <?php if ($video): ?>
        <?php $video_url = $video['url']; ?>

        <div class="custom-video-wrapper">

            <video id="customVideo" class="custom-video" preload="metadata">
                <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
            </video>

            <div class="video-ui-overlay">

                <!-- Play/Pause Buttons -->
                <div class="video-buttons">
                    <img src="/wp-content/uploads/2025/11/play-button.png"
                        class="play-icon"
                        id="playBtn">

                    <img src="/wp-content/uploads/2025/11/pause-button.png"
                        class="pause-icon"
                        id="pauseBtn">
                </div>

                <!-- Time -->
                <div class="video-time" id="videoTime">00:00 / 00:00</div>

                <!-- Progress -->
                <div class="video-progress-container" id="videoProgressContainer">
                    <div class="video-progress" id="videoProgress"></div>
                </div>

            </div>
        </div>

    <?php endif; ?>

</div>
