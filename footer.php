<?php
/**
 * Theme footer template.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$address   = get_theme_mod( 'up_footer_address', "The University of Aberdeen\nIndia Location,\nMumbai" );
$phone     = get_theme_mod( 'up_footer_phone', '+91-1212121212' );
$phone_uri = preg_replace( '/[^0-9+]/', '', $phone );
$social_x  = get_theme_mod( 'up_social_x', 'https://x.com' );
$social_ig = get_theme_mod( 'up_social_instagram', 'https://instagram.com' );
$social_li = get_theme_mod( 'up_social_linkedin', 'https://linkedin.com' );
?>
</main>
<footer id="site-footer" class="site-footer">
	<div class="site-footer__upper">
		<div class="site-container site-footer__grid">
			<div class="site-footer__info">
				<a
					class="site-brand__link site-footer__brand"
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					<?php echo program_track_attr( 'link', 'footer-logo', 'site-footer', 'componentLink' ); ?>
				>
					<svg class="site-brand__crest" width="34" height="36" viewBox="0 0 34 36" fill="none" aria-hidden="true">
						<path d="M2 3h30v16c0 8.5-6.2 13.4-15 15.5C8.2 32.4 2 27.5 2 19V3z" stroke="#FFFFFF" stroke-width="2" fill="#0A1D2E"/>
						<path d="M17 4v29M3 16h28" stroke="#F2C92E" stroke-width="1.6"/>
						<circle cx="10" cy="10" r="2.2" fill="#FFFFFF"/>
						<circle cx="24" cy="10" r="2.2" fill="#FFFFFF"/>
						<circle cx="17" cy="23" r="2.5" fill="#F2C92E"/>
					</svg>
					<span class="site-brand__text">
						<span class="site-brand__name"><?php esc_html_e( 'UNIVERSITY OF', 'university-programs' ); ?></span>
						<span class="site-brand__main"><?php esc_html_e( 'ABERDEEN', 'university-programs' ); ?></span>
						<span class="site-brand__sub"><?php esc_html_e( 'MUMBAI', 'university-programs' ); ?></span>
					</span>
				</a>

				<?php if ( $address ) : ?>
					<address class="site-footer__address">
						<?php echo nl2br( esc_html( $address ) ); ?>
					</address>
				<?php endif; ?>

				<?php if ( $phone ) : ?>
					<p class="site-footer__tel">
						<?php esc_html_e( 'Tel:', 'university-programs' ); ?>
						<a
							href="<?php echo esc_url( 'tel:' . $phone_uri ); ?>"
							<?php echo program_track_attr( 'link', 'footer-tel', 'site-footer', 'componentLink' ); ?>
						>
							<?php echo esc_html( $phone ); ?>
						</a>
					</p>
				<?php endif; ?>

				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'site-footer__links',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="site-footer__links">
						<li>
							<a
								href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"
								<?php echo program_track_attr( 'link', 'footer-contact-us', 'site-footer', 'componentLink' ); ?>
							>
								<?php esc_html_e( 'Contact Us', 'university-programs' ); ?>
							</a>
						</li>
						<li>
							<a
								href="<?php echo esc_url( home_url( '/student-policies/' ) ); ?>"
								<?php echo program_track_attr( 'link', 'footer-student-policies', 'site-footer', 'componentLink' ); ?>
							>
								<?php esc_html_e( 'Student Policies', 'university-programs' ); ?>
							</a>
						</li>
					</ul>
				<?php endif; ?>
			</div>

			<div class="site-footer__social">
				<p class="site-footer__social-title"><?php esc_html_e( 'Connect With Us', 'university-programs' ); ?></p>
				<div class="site-footer__social-icons">
					<?php if ( $social_x ) : ?>
						<a
							href="<?php echo esc_url( $social_x ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php esc_attr_e( 'X (formerly Twitter)', 'university-programs' ); ?>"
							<?php echo program_track_attr( 'link', 'social-x', 'site-footer', 'componentLink' ); ?>
						>
							<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
							</svg>
						</a>
					<?php endif; ?>
					<?php if ( $social_ig ) : ?>
						<a
							href="<?php echo esc_url( $social_ig ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php esc_attr_e( 'Instagram', 'university-programs' ); ?>"
							<?php echo program_track_attr( 'link', 'social-instagram', 'site-footer', 'componentLink' ); ?>
						>
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<rect x="2" y="2" width="20" height="20" rx="5"/>
								<circle cx="12" cy="12" r="4.5"/>
								<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
							</svg>
						</a>
					<?php endif; ?>
					<?php if ( $social_li ) : ?>
						<a
							href="<?php echo esc_url( $social_li ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php esc_attr_e( 'LinkedIn', 'university-programs' ); ?>"
							<?php echo program_track_attr( 'link', 'social-linkedin', 'site-footer', 'componentLink' ); ?>
						>
							<svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
								<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
							</svg>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="site-footer__lower">
		<div class="site-container site-footer__bottom">
			<?php if ( has_nav_menu( 'legal' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'container'      => false,
						'menu_class'     => 'site-footer__legal',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul class="site-footer__legal">
					<li>
						<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" <?php echo program_track_attr( 'link', 'footer-privacy', 'site-footer', 'componentLink' ); ?>>
							<?php esc_html_e( 'Privacy', 'university-programs' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/accessibility/' ) ); ?>" <?php echo program_track_attr( 'link', 'footer-accessibility', 'site-footer', 'componentLink' ); ?>>
							<?php esc_html_e( 'Accessibility', 'university-programs' ); ?>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>" <?php echo program_track_attr( 'link', 'footer-cookies', 'site-footer', 'componentLink' ); ?>>
							<?php esc_html_e( 'Cookies', 'university-programs' ); ?>
						</a>
					</li>
				</ul>
			<?php endif; ?>
			<p class="site-footer__copy">
				&copy; <?php echo esc_html( get_bloginfo( 'name' ) ? __( 'University of Aberdeen', 'university-programs' ) : '' ); ?>
			</p>
		</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/modal-lead-form' ); ?>
<?php wp_footer(); ?>
</body>
</html>
