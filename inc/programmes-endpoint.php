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
		'orderby'    => 'term_id',
		'order'      => 'ASC',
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
				$card              = university_programs_get_card_data( $program_post->ID );
				$card['trackJson'] = wp_json_encode(
					university_programs_build_track_payload(
						'link',
						$card['slug'],
						'programme-listing',
						'componentCard'
					)
				);
				$cards[]           = $card;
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

	$program_id = absint( $params['programme'] );
	if ( $program_id > 0 && 'program' !== get_post_type( $program_id ) ) {
		return new WP_Error( 'invalid_programme', __( 'Selected programme was not found.', 'university-programs' ), array( 'status' => 422 ) );
	}

	$clean_data = array(
		'enquiring_as' => sanitize_text_field( $params['enquiring_as'] ),
		'level'        => sanitize_title( $params['level'] ),
		'programme'    => $program_id,
		'first_name'   => sanitize_text_field( $params['first_name'] ),
		'last_name'    => sanitize_text_field( $params['last_name'] ),
		'country'      => sanitize_text_field( $params['country'] ),
		'city'         => sanitize_text_field( $params['city'] ),
		'phone'        => sanitize_text_field( $params['phone'] ),
		'email'        => $email,
	);

	$enquiry_id = university_programs_insert_enquiry( $clean_data );
	if ( ! $enquiry_id ) {
		return new WP_Error( 'save_failed', __( 'Unable to store your enquiry right now.', 'university-programs' ), array( 'status' => 500 ) );
	}

	$admin_email = get_option( 'admin_email' );
	if ( is_email( $admin_email ) ) {
		$program_name = $program_id ? get_the_title( $program_id ) : __( 'General Enquiry', 'university-programs' );
		$subject      = sprintf( '[%s] New Programme Enquiry: %s', get_bloginfo( 'name' ), $program_name );
		$message      = sprintf(
			"Name: %s %s\nEmail: %s\nPhone: %s\nRole: %s\nLevel: %s\nProgramme: %s\nLocation: %s, %s\n",
			$clean_data['first_name'],
			$clean_data['last_name'],
			$clean_data['email'],
			$clean_data['phone'],
			$clean_data['enquiring_as'],
			$clean_data['level'],
			$program_name,
			$clean_data['city'],
			$clean_data['country']
		);
		@wp_mail( $admin_email, $subject, $message );
	}

	return rest_ensure_response(
		array(
			'ok'         => true,
			'enquiry_id' => $enquiry_id,
			'message'    => __( 'Thank you for registering your interest.', 'university-programs' ),
		)
	);
}
