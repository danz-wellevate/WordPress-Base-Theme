<?php
/**
 * The template for displaying the footer
 *
 * @package BaseTheme
 */

defined( 'ABSPATH' ) || exit;
?>

	</div><!-- end data-barba-namespace -->

	<footer id="wrapper-footer">
		<div class="container">

			<!-- Logo + Back to Top -->
			<div class="full-width-row footer-logo fadeIn">

				<?php if ( has_custom_logo() ) : ?>
					<a rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
						<?php the_custom_logo(); ?>
					</a>
				<?php else : ?>
					<a class="footer-site-name" rel="home" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php bloginfo( 'name' ); ?>
					</a>
				<?php endif; ?>

				<button id="backToTop" type="button" aria-label="Back to top">
					<p>Back to Top</p>
					<svg xmlns="http://www.w3.org/2000/svg" width="11" height="13" viewBox="0 0 11 13" fill="none" aria-hidden="true">
						<path d="M5.31275 0.292969L0.60575 4.99997C0.21475 5.39097 0.21475 6.02297 0.60575 6.41397C0.99675 6.80497 1.62875 6.80497 2.01975 6.41397L4.31275 4.12097V11.707C4.31275 12.259 4.75975 12.707 5.31275 12.707C5.86575 12.707 6.31275 12.259 6.31275 11.707V4.12097L8.60575 6.41397C8.80075 6.60897 9.05675 6.70697 9.31275 6.70697C9.56875 6.70697 9.82475 6.60897 10.0198 6.41397C10.4108 6.02297 10.4108 5.39097 10.0198 4.99997L5.31275 0.292969Z" fill="black"/>
					</svg>
				</button>

			</div><!-- .footer-logo -->

			<div class="full-width-divider"></div>

			<!-- Footer Nav + CTA -->
			<div class="full-menu-row footer-links">

				<div class="col">
					<div class="upper-col">

						<?php if ( has_nav_menu( 'footer-services' ) ) : ?>
							<?php wp_nav_menu( array(
								'theme_location' => 'footer-services',
								'menu_class'     => 'content-repeater services-links',
								'container'      => false,
								'depth'          => 1,
								'fallback_cb'    => false,
							) ); ?>
						<?php endif; ?>

						<?php if ( has_nav_menu( 'footer-info' ) ) : ?>
							<?php wp_nav_menu( array(
								'theme_location' => 'footer-info',
								'menu_class'     => 'content-repeater footer-menu-links',
								'container'      => false,
								'depth'          => 1,
								'fallback_cb'    => false,
							) ); ?>
						<?php endif; ?>

					</div>
				</div><!-- .col -->

				<div class="col right fadeIn">
					<div>

						<div class="footer-cta fadeIn">
							<p class="question-text"><?php echo esc_html( get_theme_mod( 'footer_cta_text', __( 'Ready to get started?', 'base-theme' ) ) ); ?></p>

							<?php
							$cta_url   = get_theme_mod( 'footer_cta_url', home_url( '/' ) );
							$cta_label = get_theme_mod( 'footer_cta_label', __( 'Get Started', 'base-theme' ) );
							if ( $cta_url && $cta_label ) :
							?>
								<a href="<?php echo esc_url( $cta_url ); ?>" class="cta-btn-desktop get-started-btn">
									<svg class="arrow-svg" xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none" aria-hidden="true">
										<path d="M14.3076 0.549805L23.1074 9.5498L23.21 9.6543L23.1074 9.75879L14.3076 18.7588L14.2002 18.8691L14.0928 18.7588L12.5527 17.1846L12.4502 17.0791L12.5527 16.9746L18.4639 10.9297H0.849609V8.37891H18.4639L12.5527 2.33398L12.4502 2.22949L12.5527 2.12402L14.0928 0.549805L14.2002 0.439453L14.3076 0.549805Z" fill="black" stroke="black" stroke-width="0.3"/>
									</svg>
									<span class="btn-text"><?php echo esc_html( $cta_label ); ?></span>
								</a>
							<?php endif; ?>

							<!-- Social links -->
							<?php
							$linkedin_url = get_theme_mod( 'social_linkedin_url' );
							$youtube_url  = get_theme_mod( 'social_youtube_url' );
							if ( $linkedin_url || $youtube_url ) :
							?>
							<ul class="footer-social-links list-block-social">

								<?php if ( $linkedin_url ) : ?>
									<li>
										<a href="<?php echo esc_url( $linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="fadeIn">
											<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 20 20" fill="none" aria-hidden="true">
												<path d="M14.9722 0H5.0119C2.25218 0 0 2.25218 0 5.0119V14.9881C0 17.732 2.25218 19.9841 5.0119 19.9841H14.9881C17.7478 19.9841 20 17.732 20 14.9722V5.0119C19.9841 2.25218 17.732 0 14.9722 0ZM6.66138 16.1776H3.8065V7.93021H6.66138V16.1776ZM5.21808 6.66138C4.4092 6.66138 3.75892 6.0111 3.75892 5.20222C3.75892 4.39334 4.4092 3.74306 5.21808 3.74306C6.02696 3.74306 6.67724 4.39334 6.67724 5.20222C6.66138 6.0111 6.0111 6.66138 5.21808 6.66138ZM16.1935 16.1776H13.7986V12.1808C13.7986 11.2133 13.6717 9.97621 12.3553 9.97621C11.0071 9.97621 10.7851 11.023 10.7851 12.1174V16.1776H8.40603V7.93021H10.6265V9.04044H10.6899C11.0389 8.40603 11.8477 7.91435 13.1166 7.91435C15.7335 7.91435 16.1935 9.42109 16.1935 11.6574V16.1776Z" fill="#868686"/>
											</svg>
										</a>
									</li>
								<?php endif; ?>

								<?php if ( $youtube_url ) : ?>
									<li>
										<a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="fadeIn">
											<svg xmlns="http://www.w3.org/2000/svg" width="30" height="21" viewBox="0 0 29 20" fill="none" aria-hidden="true">
												<path d="M27.5455 3.18554C27.2214 1.97312 26.2714 1.01738 25.0667 0.690913C22.8658 0.0849609 14.0622 0.0849609 14.0622 0.0849609C14.0622 0.0849609 5.25885 0.0849609 3.05798 0.667939C1.87643 0.994061 0.903282 1.97329 0.579185 3.18554C0 5.39999 0 9.99248 0 9.99248C0 9.99248 0 14.6081 0.579185 16.7994C0.903625 18.0117 1.85326 18.9674 3.05815 19.2939C5.28202 19.9 14.0625 19.9 14.0625 19.9C14.0625 19.9 22.8658 19.9 25.0667 19.317C26.2716 18.9907 27.2214 18.035 27.5458 16.8227C28.1248 14.6081 28.1248 10.0158 28.1248 10.0158C28.1248 10.0158 28.148 5.39999 27.5455 3.18554ZM11.2593 14.2352V5.74978L18.5799 9.99248L11.2593 14.2352Z" fill="#868686"/>
											</svg>
										</a>
									</li>
								<?php endif; ?>

							</ul>
							<?php endif; ?>

						</div>

					</div>
				</div><!-- .col.right -->

			</div><!-- .footer-links -->

			<!-- Copyright row -->
			<div class="full-width-row footer-copyright">

				<nav class="policy-links fadeIn" aria-label="<?php esc_attr_e( 'Footer policy links', 'base-theme' ); ?>">
					<?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
						<?php wp_nav_menu( array(
							'theme_location' => 'footer-legal',
							'menu_class'     => 'footer-legal-links',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						) ); ?>
					<?php endif; ?>
				</nav>

				<p class="copyright fadeIn">
					<?php
					$custom_copyright = get_theme_mod( 'footer_copyright_text' );
					if ( $custom_copyright ) {
						echo wp_kses_post( $custom_copyright );
					} else {
						printf(
							'&copy; %s %s',
							esc_html( date( 'Y' ) ),
							esc_html( get_bloginfo( 'name' ) )
						);
					}
					?>
				</p>

			</div><!-- .footer-copyright -->

		</div><!-- .container -->
	</footer><!-- #wrapper-footer -->

</div><!-- #site -->

<?php wp_footer(); ?>

</body>
</html>
