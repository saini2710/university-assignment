<?php
/**
 * Home page template matching Figma Desktop P1.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

$programmes_url = get_post_type_archive_link( 'program' );
if ( ! $programmes_url ) {
	$programmes_url = home_url( '/programmes/' );
}

$hero_title    = get_theme_mod( 'up_hero_title', __( 'Join the University of Aberdeen in India', 'university-programs' ) );
$hero_subtitle = get_theme_mod( 'up_hero_subtitle', __( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'university-programs' ) );

$careers_title  = get_theme_mod( 'up_careers_title', __( 'Careers and Employability', 'university-programs' ) );
$careers_text_1 = get_theme_mod( 'up_careers_text_1', __( 'Our dedicated careers and employability service connects students in Mumbai with leading technology, engineering, and global enterprise employers through internships, industry mentorship, and live applied projects.', 'university-programs' ) );
$careers_text_2 = get_theme_mod( 'up_careers_text_2', __( 'From career coaching and CV workshops to alumni networking across India and the UK, graduates leave prepared with practical skills and recognised international qualifications.', 'university-programs' ) );

$program_types = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	)
);

if ( is_wp_error( $program_types ) ) {
	$program_types = array();
}

$slides = array(
	array(
		'title'    => $hero_title,
		'subtitle' => $hero_subtitle,
		'image'    => UNIVERSITY_PROGRAMS_URI . '/assets/images/hero-skyline.jpg',
		'url'      => $programmes_url,
	),
);

$slide_images = array(
	'undergraduate' => UNIVERSITY_PROGRAMS_URI . '/assets/images/lab-monitors.jpg',
	'postgraduate'  => UNIVERSITY_PROGRAMS_URI . '/assets/images/pg-seminar.jpg',
);

foreach ( $program_types as $term ) {
	$term_url = get_term_link( $term, 'program-type' );
	if ( is_wp_error( $term_url ) ) {
		continue;
	}

	$slides[] = array(
		/* translators: %s: Program type name. */
		'title'    => sprintf( __( '%s Programmes in Mumbai', 'university-programs' ), $term->name ),
		'subtitle' => $term->description ? $term->description : __( 'Explore industry-focused degrees combining Scottish academic heritage with practical innovation.', 'university-programs' ),
		'image'    => isset( $slide_images[ $term->slug ] ) ? $slide_images[ $term->slug ] : UNIVERSITY_PROGRAMS_URI . '/assets/images/hero-skyline.jpg',
		'url'      => $term_url,
	);
}

$category_images = array(
	'undergraduate' => UNIVERSITY_PROGRAMS_URI . '/assets/images/ug-ai-lab.jpg',
	'postgraduate'  => UNIVERSITY_PROGRAMS_URI . '/assets/images/pg-seminar.jpg',
);
?>

<section class="up-hero" aria-label="<?php esc_attr_e( 'University Highlights', 'university-programs' ); ?>">
	<div class="up-hero__slides">
		<?php foreach ( $slides as $index => $slide ) : ?>
			<div
				class="up-hero__slide <?php echo 0 === $index ? 'is-active' : ''; ?>"
				data-slide-index="<?php echo esc_attr( (string) $index ); ?>"
				aria-hidden="<?php echo 0 === $index ? 'false' : 'true'; ?>"
			>
				<img
					class="up-hero__image"
					src="<?php echo esc_url( $slide['image'] ); ?>"
					alt="<?php echo esc_attr( $slide['title'] ); ?>"
				/>
				<div class="up-hero__overlay" aria-hidden="true"></div>
				<div class="site-container up-hero__content">
					<h1 class="up-hero__title"><?php echo esc_html( $slide['title'] ); ?></h1>
					<p class="up-hero__subtitle">
						<?php echo esc_html( $slide['subtitle'] ); ?>
						<a
							class="up-hero__arrow-link"
							href="<?php echo esc_url( $slide['url'] ); ?>"
							aria-label="<?php esc_attr_e( 'Explore programmes', 'university-programs' ); ?>"
							<?php echo program_track_attr( 'link', 'hero-explore-' . ( $index + 1 ), 'hero-slideshow', 'componentLink' ); ?>
						>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<button
		type="button"
		class="up-hero__nav up-hero__nav--prev"
		aria-label="<?php esc_attr_e( 'Previous slide', 'university-programs' ); ?>"
		<?php echo program_track_attr( 'button', 'hero-prev-slide', 'hero-slideshow', 'componentButton' ); ?>
	>
		<span aria-hidden="true">&lsaquo;</span>
	</button>
	<button
		type="button"
		class="up-hero__nav up-hero__nav--next"
		aria-label="<?php esc_attr_e( 'Next slide', 'university-programs' ); ?>"
		<?php echo program_track_attr( 'button', 'hero-next-slide', 'hero-slideshow', 'componentButton' ); ?>
	>
		<span aria-hidden="true">&rsaquo;</span>
	</button>

	<div class="up-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Slide pagination', 'university-programs' ); ?>">
		<?php foreach ( $slides as $index => $slide ) : ?>
			<button
				type="button"
				class="up-hero__dot <?php echo 0 === $index ? 'is-active' : ''; ?>"
				data-dot-index="<?php echo esc_attr( (string) $index ); ?>"
				aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %d', 'university-programs' ), $index + 1 ) ); ?>"
				aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>"
				<?php echo program_track_attr( 'button', 'hero-dot-' . ( $index + 1 ), 'hero-slideshow', 'componentButton' ); ?>
			></button>
		<?php endforeach; ?>
	</div>
</section>

<section id="careers" class="up-careers">
	<div class="site-container">
		<div class="up-section-heading up-section-heading--dark">
			<h2><?php echo esc_html( $careers_title ); ?></h2>
			<span class="up-section-heading__rule" aria-hidden="true"></span>
		</div>

		<div class="up-careers__grid">
			<div class="up-careers__media">
				<img
					src="<?php echo esc_url( UNIVERSITY_PROGRAMS_URI . '/assets/images/careers-students.jpg' ); ?>"
					alt="<?php esc_attr_e( 'University students conversing outdoors on campus', 'university-programs' ); ?>"
					loading="lazy"
				/>
			</div>
			<div class="up-careers__content">
				<p><?php echo esc_html( $careers_text_1 ); ?></p>
				<p><?php echo esc_html( $careers_text_2 ); ?></p>
				<a
					class="up-btn up-btn--gold"
					href="<?php echo esc_url( $programmes_url ); ?>"
					<?php echo program_track_attr( 'link', 'careers-see-more', 'careers-employability', 'componentLink' ); ?>
				>
					<?php esc_html_e( 'See More', 'university-programs' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<section id="our-programmes" class="up-home-programmes">
	<div class="site-container">
		<div class="up-section-heading up-section-heading--center up-section-heading--gold">
			<h2><?php esc_html_e( 'Our Programmes', 'university-programs' ); ?></h2>
			<span class="up-section-heading__rule" aria-hidden="true"></span>
		</div>

		<div class="up-home-programmes__grid">
			<?php foreach ( $program_types as $term ) : ?>
				<?php
				$term_url  = get_term_link( $term, 'program-type' );
				$term_img  = isset( $category_images[ $term->slug ] ) ? $category_images[ $term->slug ] : UNIVERSITY_PROGRAMS_URI . '/assets/images/lab-monitors.jpg';
				$term_desc = $term->description
					? $term->description
					: __( 'Explore accredited degree pathways combining academic rigour with applied industry projects.', 'university-programs' );

				if ( is_wp_error( $term_url ) ) {
					continue;
				}
				?>
				<article class="up-category-card">
					<div class="up-category-card__media">
						<img
							src="<?php echo esc_url( $term_img ); ?>"
							alt="<?php echo esc_attr( sprintf( __( '%s Programmes', 'university-programs' ), $term->name ) ); ?>"
							loading="lazy"
						/>
					</div>
					<div class="up-category-card__body">
						<h3 class="up-category-card__title">
							<?php echo esc_html( sprintf( __( '%s Programmes', 'university-programs' ), $term->name ) ); ?>
						</h3>
						<span class="up-category-card__rule" aria-hidden="true"></span>
						<p class="up-category-card__desc">
							<?php echo esc_html( $term_desc ); ?>
						</p>
						<div class="up-category-card__footer">
							<a
								class="up-category-card__more"
								href="<?php echo esc_url( $term_url ); ?>"
								<?php echo program_track_attr( 'link', 'home-' . $term->slug . '-see-more', 'our-programmes', 'componentLink' ); ?>
							>
								<span><?php esc_html_e( 'See More', 'university-programs' ); ?></span>
								<span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
