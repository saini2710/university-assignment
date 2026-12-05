<?php
/**
 * Single Program detail page (/programmes/{program-slug}).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$post_id       = get_the_ID();
	$academic_year = get_post_meta( $post_id, 'program_academic_year', true );
	$duration      = get_post_meta( $post_id, 'program_duration', true );
	$sections      = get_post_meta( $post_id, 'program_content_sections', true );
	$terms         = get_the_terms( $post_id, 'program-type' );
	$archive_url    = get_post_type_archive_link( 'program' );
	$admission_page = get_page_by_path( 'admission' );
	$default_apply  = $admission_page ? get_permalink( $admission_page ) : home_url( '/admission/' );
	$apply_url      = apply_filters( 'university_program_apply_url', $default_apply, $post_id );
	?>

	<section class="up-page-banner up-page-banner--detail">
		<div class="site-container">
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

			<div class="up-detail-hero">
				<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
					<div class="up-detail-hero__terms">
						<?php foreach ( $terms as $term ) : ?>
							<?php $term_link = get_term_link( $term, 'program-type' ); ?>
							<?php if ( ! is_wp_error( $term_link ) ) : ?>
								<a
									class="up-detail-hero__badge"
									href="<?php echo esc_url( $term_link ); ?>"
									<?php echo program_track_attr( 'link', 'program-type-' . $term->slug, 'programme-overview', 'componentLink' ); ?>
								>
									<?php echo esc_html( $term->name ); ?>
								</a>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<h1 class="up-detail-hero__title"><?php the_title(); ?></h1>
				<span class="up-page-banner__rule" aria-hidden="true"></span>

				<dl class="up-detail-hero__meta">
					<?php if ( ! empty( $academic_year ) ) : ?>
						<div>
							<dt><?php esc_html_e( 'Academic Year', 'university-programs' ); ?></dt>
							<dd><?php echo esc_html( $academic_year ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $duration ) ) : ?>
						<div>
							<dt><?php esc_html_e( 'Duration', 'university-programs' ); ?></dt>
							<dd><?php echo esc_html( $duration ); ?></dd>
						</div>
					<?php endif; ?>
				</dl>
			</div>
		</div>
	</section>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'up-program-detail' ); ?>>
		<div class="site-container">
			<div class="up-program-detail__top-bar">
				<a
					class="up-back-link"
					href="<?php echo esc_url( $archive_url ? $archive_url : home_url( '/programmes/' ) ); ?>"
					<?php echo program_track_attr( 'link', 'back-to-programmes', 'programme-overview', 'componentLink' ); ?>
				>
					<span aria-hidden="true">&larr;</span>
					<span><?php esc_html_e( 'Back to programmes', 'university-programs' ); ?></span>
				</a>
			</div>

			<div class="up-program-detail__overview">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="up-program-detail__media">
						<?php the_post_thumbnail( 'large', array( 'class' => 'up-program-detail__img' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="up-program-detail__intro">
					<div class="up-program-detail__content">
						<?php the_content(); ?>
					</div>

					<div id="apply-section" class="up-program-detail__actions">
						<a
							class="up-btn up-btn--gold"
							href="<?php echo esc_url( $apply_url ); ?>"
							<?php echo program_track_attr( 'link', 'apply-now', 'programme-overview', 'componentLink' ); ?>
						>
							<?php esc_html_e( 'Apply now', 'university-programs' ); ?>
						</a>

						<button
							type="button"
							class="up-btn up-btn--navy js-open-lead-modal"
							data-program-id="<?php echo esc_attr( (string) $post_id ); ?>"
							data-program-level="<?php echo esc_attr( ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms[0]->slug : '' ); ?>"
							<?php echo program_track_attr( 'button', 'open-enquiry-form', 'programme-overview', 'componentButton' ); ?>
						>
							<?php esc_html_e( 'Enquire now', 'university-programs' ); ?>
						</button>
					</div>
				</div>
			</div>

			<?php if ( is_array( $sections ) && ! empty( $sections ) ) : ?>
				<div class="up-program-sections">
					<?php foreach ( $sections as $index => $section ) : ?>
						<?php
						$sec_title = isset( $section['title'] ) ? $section['title'] : '';
						$sec_desc  = isset( $section['description'] ) ? $section['description'] : '';
						$sec_img   = '';
						$sec_alt   = $sec_title;

						if ( ! empty( $section['image_id'] ) ) {
							$sec_img = wp_get_attachment_image_url( absint( $section['image_id'] ), 'large' );
							$alt     = get_post_meta( absint( $section['image_id'] ), '_wp_attachment_image_alt', true );
							if ( $alt ) {
								$sec_alt = $alt;
							}
						} elseif ( ! empty( $section['image_url'] ) ) {
							$sec_img = $section['image_url'];
						}
						?>
						<section class="up-program-section <?php echo $sec_img ? 'has-image' : ''; ?>">
							<div class="up-program-section__text">
								<?php if ( '' !== $sec_title ) : ?>
									<h2 class="up-program-section__title">
										<?php echo esc_html( $sec_title ); ?>
									</h2>
									<span class="up-program-section__rule" aria-hidden="true"></span>
								<?php endif; ?>

								<?php if ( '' !== $sec_desc ) : ?>
									<div class="up-program-section__body">
										<?php echo wp_kses_post( wpautop( $sec_desc ) ); ?>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( $sec_img ) : ?>
								<div class="up-program-section__media">
									<img
										src="<?php echo esc_url( $sec_img ); ?>"
										alt="<?php echo esc_attr( $sec_alt ); ?>"
										loading="lazy"
									/>
								</div>
							<?php endif; ?>
						</section>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</article>

<?php
endwhile;

get_footer();
