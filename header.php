<?php
/**
 * Theme header template.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$programmes_url = get_post_type_archive_link( 'program' );
if ( ! $programmes_url ) {
	$programmes_url = home_url( '/programmes/' );
}

$uk_label = get_theme_mod( 'up_uk_link_label', __( 'University of Aberdeen UK', 'university-programs' ) );
$uk_url   = get_theme_mod( 'up_uk_link_url', 'https://www.abdn.ac.uk/' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main-content">
	<?php esc_html_e( 'Skip to content', 'university-programs' ); ?>
</a>
<header class="site-header">
	<div class="site-container site-header__inner">
		<div class="site-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a
					class="site-brand__link"
					href="<?php echo esc_url( home_url( '/' ) ); ?>"
					<?php echo program_track_attr( 'link', 'brand-logo', 'site-header', 'componentLink' ); ?>
				>
					<svg class="site-brand__crest" width="34" height="36" viewBox="0 0 34 36" fill="none" aria-hidden="true">
						<path d="M2 3h30v16c0 8.5-6.2 13.4-15 15.5C8.2 32.4 2 27.5 2 19V3z" stroke="#FFFFFF" stroke-width="2" fill="#0B2D40"/>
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
			<?php endif; ?>
		</div>

		<button
			type="button"
			class="site-header__toggle"
			aria-expanded="false"
			aria-controls="site-nav-panel"
			aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'university-programs' ); ?>"
			<?php echo program_track_attr( 'button', 'mobile-menu-toggle', 'site-header', 'componentButton' ); ?>
		>
			<span></span>
			<span></span>
			<span></span>
		</button>

		<div id="site-nav-panel" class="site-header__right">
			<div class="site-header__top-row">
				<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'university-programs' ); ?>">
					<?php if ( has_nav_menu( 'primary' ) ) : ?>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'site-nav__list',
								'depth'          => 1,
							)
						);
						?>
					<?php else : ?>
						<ul class="site-nav__list">
							<li>
								<a href="<?php echo esc_url( $programmes_url ); ?>" <?php echo program_track_attr( 'link', 'nav-study', 'site-header', 'componentLink' ); ?>>
									<?php esc_html_e( 'Study', 'university-programs' ); ?>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( home_url( '/admission/' ) ); ?>" <?php echo program_track_attr( 'link', 'nav-admission', 'site-header', 'componentLink' ); ?>>
									<?php esc_html_e( 'Admission', 'university-programs' ); ?>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" <?php echo program_track_attr( 'link', 'nav-about-us', 'site-header', 'componentLink' ); ?>>
									<?php esc_html_e( 'About Us', 'university-programs' ); ?>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( home_url( '/alumni/' ) ); ?>" <?php echo program_track_attr( 'link', 'nav-alumni', 'site-header', 'componentLink' ); ?>>
									<?php esc_html_e( 'Alumni', 'university-programs' ); ?>
								</a>
							</li>
							<li>
								<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" <?php echo program_track_attr( 'link', 'nav-contact-us', 'site-header', 'componentLink' ); ?>>
									<?php esc_html_e( 'Contact Us', 'university-programs' ); ?>
								</a>
							</li>
						</ul>
					<?php endif; ?>
				</nav>

				<button
					type="button"
					class="up-btn up-btn--gold up-btn--sm js-open-lead-modal"
					<?php echo program_track_attr( 'button', 'header-apply-now', 'site-header', 'componentButton' ); ?>
				>
					<?php esc_html_e( 'Apply Now', 'university-programs' ); ?>
				</button>
			</div>

			<?php if ( $uk_label && $uk_url ) : ?>
				<div class="site-header__sub-row">
					<a
						class="site-header__uk-link"
						href="<?php echo esc_url( $uk_url ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						<?php echo program_track_attr( 'link', 'university-of-aberdeen-uk', 'site-header', 'componentLink' ); ?>
					>
						<?php echo esc_html( $uk_label ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</header>
<main id="main-content" class="site-main">
