<?php
/**
 * Programmes filter bar with Interactivity API directives and non-JS link fallback.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$active_slug = ! empty( $args['active_slug'] ) ? $args['active_slug'] : 'all';
$archive_url = get_post_type_archive_link( 'program' );

$terms = get_terms(
	array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'DESC',
	)
);

$filters = array(
	array(
		'slug'  => 'all',
		'label' => __( 'All', 'university-programs' ),
		'url'   => $archive_url ? $archive_url : home_url( '/programmes/' ),
	),
);

if ( ! is_wp_error( $terms ) ) {
	foreach ( $terms as $term ) {
		$term_url = get_term_link( $term, 'program-type' );
		if ( ! is_wp_error( $term_url ) ) {
			$filters[] = array(
				'slug'  => $term->slug,
				'label' => $term->name,
				'url'   => $term_url,
			);
		}
	}
}
?>
<nav class="up-filter-bar" aria-label="<?php esc_attr_e( 'Filter programmes by type', 'university-programs' ); ?>">
	<ul class="up-filter-bar__list">
		<?php foreach ( $filters as $filter ) : ?>
			<?php $is_active = ( $active_slug === $filter['slug'] ); ?>
			<li>
				<a
					class="up-filter-bar__btn <?php echo $is_active ? 'is-active' : ''; ?>"
					href="<?php echo esc_url( $filter['url'] ); ?>"
					aria-current="<?php echo $is_active ? 'page' : 'false'; ?>"
					<?php
					echo wp_interactivity_data_wp_context(
						array(
							'filterSlug' => $filter['slug'],
							'filterUrl'  => $filter['url'],
						)
					);
					?>
					data-wp-on--click="actions.filter"
					data-wp-class--is-active="state.isFilterActive"
					data-wp-bind--aria-current="state.filterAriaCurrent"
					<?php echo program_track_attr( 'link', 'filter-' . $filter['slug'], 'programme-filter', 'componentLink' ); ?>
				>
					<?php echo esc_html( $filter['label'] ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
