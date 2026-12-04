<?php
/**
 * Program Type taxonomy archive (/programmes/undergraduate, /programmes/postgraduate).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_term = get_queried_object();
$term_name    = ( $current_term instanceof WP_Term ) ? $current_term->name : __( 'Programmes', 'university-programs' );
$term_slug    = ( $current_term instanceof WP_Term ) ? $current_term->slug : 'all';
?>

<section class="up-page-banner">
	<div class="site-container">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
		<div class="up-page-banner__heading">
			<h1>
				<?php
				/* translators: %s: Program type name. */
				echo esc_html( sprintf( __( '%s Programmes', 'university-programs' ), $term_name ) );
				?>
			</h1>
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
			'activeTerm'      => $term_slug,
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
				'active_slug' => $term_slug,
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
			<?php if ( have_posts() ) : ?>
				<div class="up-programs-grid">
					<?php while ( have_posts() ) : ?>
						<?php the_post(); ?>
						<?php university_render_program_card( get_the_ID(), 'programme-listing' ); ?>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<div class="up-filter-empty">
					<p><?php esc_html_e( 'No programmes found in this category.', 'university-programs' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/dynamic-program-grid' ); ?>
	</div>
</section>

<?php
get_footer();
