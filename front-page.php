<?php
/**
 * Home page template matching Figma Desktop P1.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

$programmes_url    = get_post_type_archive_link( 'program' );
$ug_term           = get_term_by( 'slug', 'undergraduate', 'program-type' );
$pg_term           = get_term_by( 'slug', 'postgraduate', 'program-type' );
$undergraduate_url = $ug_term ? get_term_link( $ug_term, 'program-type' ) : home_url( '/programmes/undergraduate/' );
$postgraduate_url  = $pg_term ? get_term_link( $pg_term, 'program-type' ) : home_url( '/programmes/postgraduate/' );

$slides = array(
	array(
		'title'    => __( 'Join the University of Aberdeen in India', 'university-programs' ),
		'subtitle' => __( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'university-programs' ),
		'image'    => UNIVERSITY_PROGRAMS_URI . '/assets/images/hero-skyline.jpg',
		'url'      => $programmes_url ? $programmes_url : home_url( '/programmes/' ),
	),
	array(
		'title'    => __( 'Undergraduate Programmes in Mumbai', 'university-programs' ),
		'subtitle' => __( 'Explore industry-focused computing and engineering degrees combining Scottish academic heritage with Indian innovation', 'university-programs' ),
		'image'    => UNIVERSITY_PROGRAMS_URI . '/assets/images/lab-monitors.jpg',
		'url'      => is_string( $undergraduate_url ) ? $undergraduate_url : home_url( '/programmes/undergraduate/' ),
	),
	array(
		'title'    => __( 'Postgraduate Study & Research', 'university-programs' ),
		'subtitle' => __( 'Advance your career with specialized postgraduate degrees taught by world-leading researchers and industry practitioners', 'university-programs' ),
		'image'    => UNIVERSITY_PROGRAMS_URI . '/assets/images/pg-seminar.jpg',
		'url'      => is_string( $postgraduate_url ) ? $postgraduate_url : home_url( '/programmes/postgraduate/' ),
	),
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
			<h2><?php esc_html_e( 'Careers and Employability', 'university-programs' ); ?></h2>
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
				<p>
					<?php esc_html_e( 'Our dedicated careers and employability service connects students in Mumbai with leading technology, engineering, and global enterprise employers through internships, industry mentorship, and live applied projects.', 'university-programs' ); ?>
				</p>
				<p>
					<?php esc_html_e( 'From career coaching and CV workshops to alumni networking across India and the UK, graduates leave prepared with practical skills and recognised international qualifications.', 'university-programs' ); ?>
				</p>
				<a
					class="up-btn up-btn--gold"
					href="<?php echo esc_url( $programmes_url ? $programmes_url : home_url( '/programmes/' ) ); ?>"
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
			<article class="up-category-card">
				<div class="up-category-card__media">
					<img
						src="<?php echo esc_url( UNIVERSITY_PROGRAMS_URI . '/assets/images/ug-ai-lab.jpg' ); ?>"
						alt="<?php esc_attr_e( 'Undergraduate AI and computing technology', 'university-programs' ); ?>"
						loading="lazy"
					/>
				</div>
				<div class="up-category-card__body">
					<h3 class="up-category-card__title"><?php esc_html_e( 'Undergraduate Programmes', 'university-programs' ); ?></h3>
					<span class="up-category-card__rule" aria-hidden="true"></span>
					<p class="up-category-card__desc">
						<?php esc_html_e( 'Build strong foundations in computing, engineering, and applied sciences with practical studio and laboratory learning.', 'university-programs' ); ?>
					</p>
					<div class="up-category-card__footer">
						<a
							class="up-category-card__more"
							href="<?php echo esc_url( is_string( $undergraduate_url ) ? $undergraduate_url : home_url( '/programmes/undergraduate/' ) ); ?>"
							<?php echo program_track_attr( 'link', 'home-undergraduate-see-more', 'our-programmes', 'componentLink' ); ?>
						>
							<span><?php esc_html_e( 'See More', 'university-programs' ); ?></span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</div>
				</div>
			</article>

			<article class="up-category-card">
				<div class="up-category-card__media">
					<img
						src="<?php echo esc_url( UNIVERSITY_PROGRAMS_URI . '/assets/images/pg-seminar.jpg' ); ?>"
						alt="<?php esc_attr_e( 'Postgraduate seminar and executive study', 'university-programs' ); ?>"
						loading="lazy"
					/>
				</div>
				<div class="up-category-card__body">
					<h3 class="up-category-card__title"><?php esc_html_e( 'Postgraduate Programmes', 'university-programs' ); ?></h3>
					<span class="up-category-card__rule" aria-hidden="true"></span>
					<p class="up-category-card__desc">
						<?php esc_html_e( 'Deepen your specialist expertise through advanced postgraduate coursework, research supervision, and global industry projects.', 'university-programs' ); ?>
					</p>
					<div class="up-category-card__footer">
						<a
							class="up-category-card__more"
							href="<?php echo esc_url( is_string( $postgraduate_url ) ? $postgraduate_url : home_url( '/programmes/postgraduate/' ) ); ?>"
							<?php echo program_track_attr( 'link', 'home-postgraduate-see-more', 'our-programmes', 'componentLink' ); ?>
						>
							<span><?php esc_html_e( 'See More', 'university-programs' ); ?></span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</div>
				</div>
			</article>
		</div>
	</div>
</section>

<?php
get_footer();
