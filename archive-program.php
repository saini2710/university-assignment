<?php
/**
 * Programmes archive (/programmes) grouped and ordered by program type.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

$terms = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	)
);

if ( is_wp_error( $terms ) ) {
	$terms = array();
}

$grouped_sections = array();
$total_programs   = 0;

foreach ( $terms as $term ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'program',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
			'tax_query'      => array(
				array(
					'taxonomy' => 'program-type',
					'field'    => 'term_id',
					'terms'    => $term->term_id,
				),
			),
		)
	);

	$cards = array();
	if ( $query->have_posts() ) {
		foreach ( $query->posts as $program_post ) {
			$cards[] = university_programs_get_card_data( $program_post->ID );
			++$total_programs;
		}
	}
	wp_reset_postdata();

	$grouped_sections[] = array(
		'term'  => $term,
		'cards' => $cards,
	);
}
?>

<section class="up-page-banner">
	<div class="site-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
		<div class="up-page-banner__heading">
			<h1><?php esc_html_e( 'Our Programmes', 'university-programs' ); ?></h1>
			<span class="up-page-banner__rule" aria-hidden="true"></span>
		</div>
	</div>
</section>

<section
	class="up-programmes-section"
	data-wp-interactive="programsFilter"
	data-wp-init="callbacks.init"
	<?php
	echo wp_interactivity_data_wp_context(
		array(
			'activeTerm'      => 'all',
			'isLoading'       => false,
			'hasInteracted'   => false,
			'hasError'        => false,
			'dynamicSections' => array(),
		)
	);
	?>
>
	<div class="site-container">
		<p class="up-programmes-section__intro">
			<?php esc_html_e( 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!', 'university-programs' ); ?>
		</p>

		<?php
		get_template_part(
			'template-parts/filter-bar',
			null,
			array(
				'active_slug' => 'all',
			)
		);
		?>

		<div
			class="up-filter-loading"
			data-wp-bind--hidden="!state.isLoading"
			hidden
			role="status"
			aria-live="polite"
		>
			<span class="up-spinner" aria-hidden="true"></span>
			<span><?php esc_html_e( 'Loading programmes...', 'university-programs' ); ?></span>
		</div>

		<div
			class="up-filter-empty"
			data-wp-bind--hidden="!state.isEmpty"
			hidden
			role="status"
		>
			<p><?php esc_html_e( 'No programmes found for the selected category.', 'university-programs' ); ?></p>
		</div>

		<div class="up-programmes-groups" data-wp-bind--hidden="!state.showStatic">
			<?php if ( $total_programs > 0 ) : ?>
				<?php foreach ( $grouped_sections as $group ) : ?>
					<?php $term = $group['term']; ?>
					<div class="up-programmes-group" data-term-slug="<?php echo esc_attr( $term->slug ); ?>">
						<h2 class="up-programmes-group__title">
							<?php echo esc_html( $term->name ); ?>
						</h2>

						<?php if ( ! empty( $group['cards'] ) ) : ?>
							<div class="up-programs-grid">
								<?php foreach ( $group['cards'] as $card ) : ?>
									<?php university_render_program_card( $card['id'], 'programme-listing' ); ?>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<p class="up-programmes-group__empty">
								<?php esc_html_e( 'No programmes currently listed in this category.', 'university-programs' ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			<?php else : ?>
				<div class="up-filter-empty">
					<p><?php esc_html_e( 'No programmes published yet.', 'university-programs' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/dynamic-program-grid' ); ?>
	</div>
</section>

<?php
get_footer();
