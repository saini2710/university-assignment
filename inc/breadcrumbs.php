<?php
/**
 * Dynamic context-aware breadcrumb builder.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_get_breadcrumbs() {
	$crumbs = array(
		array(
			'label' => __( 'Home', 'university-programs' ),
			'url'   => home_url( '/' ),
		),
	);

	$archive_url = get_post_type_archive_link( 'program' );

	if ( is_post_type_archive( 'program' ) ) {
		$crumbs[] = array(
			'label' => __( 'Programmes', 'university-programs' ),
			'url'   => '',
		);
	} elseif ( is_tax( 'program-type' ) ) {
		$term     = get_queried_object();
		$crumbs[] = array(
			'label' => __( 'Programmes', 'university-programs' ),
			'url'   => $archive_url ? $archive_url : home_url( '/programmes/' ),
		);
		if ( $term instanceof WP_Term ) {
			$crumbs[] = array(
				'label' => $term->name,
				'url'   => '',
			);
		}
	} elseif ( is_singular( 'program' ) ) {
		$crumbs[] = array(
			'label' => __( 'Programmes', 'university-programs' ),
			'url'   => $archive_url ? $archive_url : home_url( '/programmes/' ),
		);

		$terms = get_the_terms( get_the_ID(), 'program-type' );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			$primary_term = reset( $terms );
			$term_link    = get_term_link( $primary_term, 'program-type' );
			if ( ! is_wp_error( $term_link ) ) {
				$crumbs[] = array(
					'label' => $primary_term->name,
					'url'   => $term_link,
				);
			}
		}

		$crumbs[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	} elseif ( is_singular() ) {
		$crumbs[] = array(
			'label' => get_the_title(),
			'url'   => '',
		);
	}

	return $crumbs;
}
