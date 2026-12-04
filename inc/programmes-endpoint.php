<?php
/**
 * REST endpoints for programme filtering and lead form submission.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_register_api_routes() {
	register_rest_route(
		'programs/v1',
		'/list',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'university_programs_rest_list_programmes',
			'permission_callback' => '__return_true',
			'args'                => array(
				'term' => array(
					'type'              => 'string',
					'default'           => 'all',
					'sanitize_callback' => 'sanitize_title',
				),
			),
		)
	);

	register_rest_route(
		'programs/v1',
		'/lead',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'university_programs_rest_submit_lead',
			'permission_callback' => 'university_programs_verify_lead_permission',
		)
	);
}
add_action( 'rest_api_init', 'university_programs_register_api_routes' );

function university_programs_rest_list_programmes( WP_REST_Request $request ) {
	$term_slug = sanitize_title( (string) $request->get_param( 'term' ) );
	if ( '' === $term_slug ) {
		$term_slug = 'all';
	}

	$term_args = array(
		'taxonomy'   => 'program-type',
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'DESC',
	);

	if ( 'all' !== $term_slug ) {
		$term_args['slug'] = $term_slug;
	}

	$terms = get_terms( $term_args );
	if ( is_wp_error( $terms ) ) {
		return new WP_Error( 'term_query_failed', __( 'Unable to load programme categories.', 'university-programs' ), array( 'status' => 500 ) );
	}

	$sections = array();
	foreach ( $terms as $term ) {
		$query = new WP_Query(
			array(
				'post_type'              => 'program',
				'post_status'            => 'publish',
				'posts_per_page'         => -1,
				'orderby'                => 'title',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'tax_query'              => array(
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
				$card               = university_programs_get_card_data( $program_post->ID );
				$card['trackJson']  = wp_json_encode(
					university_programs_build_track_payload(
						'link',
						$card['slug'],
						'programme-listing',
						'componentCard'
					)
				);
				$cards[]            = $card;
			}
		}
		wp_reset_postdata();

		$sections[] = array(
			'slug'  => $term->slug,
			'name'  => $term->name,
			'cards' => $cards,
		);
	}

	return rest_ensure_response(
		array(
			'activeTerm' => $term_slug,
			'sections'   => $sections,
		)
	);
}

function university_programs_verify_lead_permission( WP_REST_Request $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error(
			'rest_forbidden',
			__( 'Security check failed.', 'university-programs' ),
			array( 'status' => 403 )
		);
	}

	return true;
}

function university_programs_rest_submit_lead( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) ) {
		return new WP_Error( 'invalid_payload', __( 'Invalid request body.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$required = array( 'enquiring_as', 'level', 'programme', 'first_name', 'last_name', 'country', 'city', 'phone', 'email' );
	foreach ( $required as $key ) {
		if ( empty( $params[ $key ] ) || ! is_string( $params[ $key ] ) ) {
			return new WP_Error( 'missing_field', __( 'All required fields must be provided.', 'university-programs' ), array( 'status' => 422 ) );
		}
	}

	$email = sanitize_email( $params['email'] );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'invalid_email', __( 'Please enter a valid email address.', 'university-programs' ), array( 'status' => 422 ) );
	}

	return rest_ensure_response(
		array(
			'ok'      => true,
			'message' => __( 'Thank you for registering your interest.', 'university-programs' ),
		)
	);
}
