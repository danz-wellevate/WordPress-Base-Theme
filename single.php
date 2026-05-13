<?php
/**
 * The template for displaying all single posts
 *
 * @package BaseTheme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
$container = get_theme_mod( 'theme_container_type', 'container' );
$cats = get_the_category();
?>

<div class="wrapper" id="single-wrapper">
	<div class="container">
		<div class="headline">
			<div class="cat-title header_text <?php echo !empty($cats) ? 'cat--' . esc_attr(sanitize_html_class($cats[0]->slug)) : ''; ?>">
				<?php
				
				echo !empty($cats) ? '<strong>Wellevate</strong> ' . esc_html($cats[0]->name) : '';
				?>
			</div>
			<h1 class="hero_title_text"><?php the_title(); ?></h1>
			<div class="body_text"><?php the_excerpt(); ?></div>
		</div>

		<div class="author">
			<div class="flex">
				<div class="col">
					<div class="author-info-wrapper">
						<div class="author-avatar">
							<?php 
							$author_id = get_post_field('post_author', get_the_ID());
							$profile_picture = get_field('user_profile_image', 'user_' . $author_id);

							if ($profile_picture) {

								// If return format is ARRAY
								if (is_array($profile_picture) && isset($profile_picture['url'])) {
									$image_url = $profile_picture['url'];
								} else {
									// If return format is URL
									$image_url = $profile_picture;
								}

								echo '<img src="' . esc_url($image_url) . '" alt="' . esc_attr(get_the_author_meta('display_name', $author_id)) . '">';
								
							} else {
								echo get_avatar($author_id);
							}
							?>
						</div>
						<div class="author-info">
							<p>Written by </p>
							<p class="author-name">
								<?php
									$author_id = get_the_author_meta('ID');

									$first_name = get_the_author_meta('first_name', $author_id);
									$last_name  = get_the_author_meta('last_name', $author_id);
									$username   = get_the_author_meta('user_login', $author_id);

									if (!empty($first_name) || !empty($last_name)) {
										echo trim($first_name . ' ' . $last_name);
									} else {
										echo $username;
									}
								?>
							</p>
						</div>
					</div>
				</div>
				<div class="col">
					<p>Published</p>
					<p><?php the_date(); ?></p>
				</div>
			</div>
		</div>

		<div class="content-info">
			<div class="col">
				<div class="main-content body_text">
					<?php the_content(); ?>
				</div>

				<div class="post-navigation">
					<?php
					$prev_post = get_previous_post();
					$next_post = get_next_post();
					?>

					<div class="post-navigation">

						<!-- Previous -->
						<?php if ($prev_post) : ?>
							<a class="nav-btn prev body_desktop" href="<?php echo get_permalink($prev_post->ID); ?>">
								← Previous
							</a>
						<?php else : ?>
							<span class="nav-btn prev disabled">
								← Previous
							</span>
						<?php endif; ?>

						<!-- Next -->
						<?php if ($next_post) : ?>
							<a class="nav-btn next body_desktop" href="<?php echo get_permalink($next_post->ID); ?>">
								Next →
							</a>
						<?php else : ?>
							<span class="nav-btn next disabled">
								Next →
							</span>
						<?php endif; ?>

					</div>
				</div>

			</div>
			<div class="col">
				<div class="shareables">
					<div class="sidebar-header">
						<p class="body_text">Share to:</p>
					</div>
					<div class="share-wrap" aria-label="Share this page">
						<a class="share-btn" id="share-linkedin" href="#" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn">
							<i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
						</a>

						<a class="share-btn" id="share-x" href="#" target="_blank" rel="noopener noreferrer" aria-label="Share on X">
							<i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
						</a>

						<a class="share-btn" id="share-email" href="#" aria-label="Share via email">
							<i class="fa-regular fa-envelope" aria-hidden="true"></i>
						</a>

						<a class="share-btn" id="share-telegram" href="#" target="_blank" rel="noopener noreferrer" aria-label="Share on Telegram">
							<i class="fa-brands fa-telegram" aria-hidden="true"></i>
						</a>
					</div>

				</div>


				<div class="recent-posts-wrapper">
					<div class="sidebar-header">
						<p class="body_text">More from Wellevate:</p>
					</div>
					<div class="recent-post">
						<?php
							$args = array(
								'post_type'      => 'post',
								'posts_per_page' => 5,
								'post_status'    => 'publish'
							);

							$recent_query = new WP_Query($args);

							if ($recent_query->have_posts()) :

								while ($recent_query->have_posts()) : $recent_query->the_post();

									$image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
									$post_url  = get_permalink();
									$cats      = get_the_category(); // ← fetch categories for each post
									?>

									<div class="recent-post-item">
										<a href="<?php echo esc_url($post_url); ?>">
											<div class="post-details">
												<div class="post-inner-details">
													<div class="cat-title body_text <?php echo !empty($cats) ? 'cat--' . esc_attr(sanitize_html_class($cats[0]->slug)) : ''; ?>">
														<?php
														echo !empty($cats) ? '<strong>Wellevate</strong> ' . esc_html($cats[0]->name) : '';
														?>
													</div>

													<div class="date body_text">
														<?php echo get_the_date('F d'); ?>
													</div>
												</div>
												<p class="post-title body_text">
													<?php
													$title = get_the_title();
													echo mb_strimwidth($title, 0, 80, '...');
													?>

													<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
														<mask id="path-1-inside-1_2741_35605" fill="white">
															<path d="M1.29231 12L0 10.7077L8.86154 1.84615H0.923077V0H12V11.0769H10.1538V3.13846L1.29231 12Z"/>
														</mask>
														<path d="M1.29231 12L0 10.7077L8.86154 1.84615H0.923077V0H12V11.0769H10.1538V3.13846L1.29231 12Z" fill="black"/>
														<path d="M1.29231 12L-0.121906 13.4142L1.29231 14.8284L2.70652 13.4142L1.29231 12ZM0 10.7077L-1.41421 9.29348L-2.82843 10.7077L-1.41421 12.1219L0 10.7077ZM8.86154 1.84615L10.2758 3.26037L13.69 -0.153846H8.86154V1.84615ZM0.923077 1.84615H-1.07692V3.84615H0.923077V1.84615ZM0.923077 0V-2H-1.07692V0H0.923077ZM12 0H14V-2H12V0ZM12 11.0769V13.0769H14V11.0769H12ZM10.1538 11.0769H8.15385V13.0769H10.1538V11.0769ZM10.1538 3.13846H12.1538V-1.68997L8.73963 1.72425L10.1538 3.13846ZM1.29231 12L2.70652 10.5858L1.41421 9.29348L0 10.7077L-1.41421 12.1219L-0.121906 13.4142L1.29231 12ZM0 10.7077L1.41421 12.1219L10.2758 3.26037L8.86154 1.84615L7.44732 0.43194L-1.41421 9.29348L0 10.7077ZM8.86154 1.84615V-0.153846H0.923077V1.84615V3.84615H8.86154V1.84615ZM0.923077 1.84615H2.92308V0H0.923077H-1.07692V1.84615H0.923077ZM0.923077 0V2H12V0V-2H0.923077V0ZM12 0H10V11.0769H12H14V0H12ZM12 11.0769V9.07692H10.1538V11.0769V13.0769H12V11.0769ZM10.1538 11.0769H12.1538V3.13846H10.1538H8.15385V11.0769H10.1538ZM10.1538 3.13846L8.73963 1.72425L-0.121906 10.5858L1.29231 12L2.70652 13.4142L11.5681 4.55268L10.1538 3.13846Z" fill="black" mask="url(#path-1-inside-1_2741_35605)"/>
													</svg>
												</p>
											</div>
										</a>
									</div>

								<?php
								endwhile;

								wp_reset_postdata();

							else :
								echo '<p>No recent posts found.</p>';
							endif;
						?>
					</div>
				</div>


			</div>
		</div>
	</div>


</div><!-- #single-wrapper -->

<?php
get_footer();
