<?php
/**
 * Conflict-free custom routing for /programmes, taxonomy archives, and single programs.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_add_rewrite_rules() {
	add_rewrite_rule(
		'^programmes/?$',
		'index.php?post_type=program',
		'top'
	);

	add_rewrite_rule(
		'^programmes/page/([0-9]{1,})/?$',
		'index.php?post_type=program&paged=$matches[1]',
		'top'
	);
}
add_action( 'init', 'university_programs_add_rewrite_rules', 12 );

function university_programs_resolve_program_route( $query_vars ) {
	if ( is_admin() ) {
		return $query_vars;
	}

	$slug = '';
	if ( ! empty( $query_vars['program'] ) ) {
		$slug = sanitize_title( $query_vars['program'] );
	} elseif ( ! empty( $query_vars['post_type'] ) && 'program' === $query_vars['post_type'] && ! empty( $query_vars['name'] ) ) {
		$slug = sanitize_title( $query_vars['name'] );
	}

	if ( '' === $slug ) {
		return $query_vars;
	}

	$term = get_term_by( 'slug', $slug, 'program-type' );
	if ( $term && ! is_wp_error( $term ) ) {
		unset( $query_vars['program'], $query_vars['name'], $query_vars['post_type'] );
		$query_vars['program-type'] = $term->slug;
	}

	return $query_vars;
}
add_filter( 'request', 'university_programs_resolve_program_route' );

function university_programs_term_link( $termlink, $term, $taxonomy ) {
	if ( 'program-type' === $taxonomy && $term instanceof WP_Term ) {
		return trailingslashit( home_url( '/programmes/' . $term->slug ) );
	}

	return $termlink;
}
add_filter( 'term_link', 'university_programs_term_link', 10, 3 );

function university_programs_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'program' ) || $query->is_tax( 'program-type' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', 'title' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'university_programs_pre_get_posts' );

function university_programs_document_title_parts( $title ) {
	if ( is_post_type_archive( 'program' ) ) {
		$title['title'] = __( 'Programmes', 'university-programs' );
	} elseif ( is_tax( 'program-type' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			/* translators: %s: Program type term name. */
			$title['title'] = sprintf( __( '%s Programmes', 'university-programs' ), $term->name );
		}
	}

	return $title;
}
add_filter( 'document_title_parts', 'university_programs_document_title_parts' );

function university_programs_flush_rewrites_on_activation() {
	university_programs_register_taxonomy();
	university_programs_register_post_type();
	university_programs_add_rewrite_rules();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'university_programs_flush_rewrites_on_activation' );

function university_programs_maybe_flush_rewrites() {
	$version = '1.0.1';
	if ( get_option( 'university_programs_rewrite_version' ) !== $version ) {
		university_programs_add_rewrite_rules();
		flush_rewrite_rules( false );
		update_option( 'university_programs_rewrite_version', $version, false );
	}
}
add_action( 'init', 'university_programs_maybe_flush_rewrites', 99 );
