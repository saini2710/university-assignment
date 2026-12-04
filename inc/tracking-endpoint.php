<?php
/**
 * Click tracking REST endpoint and protected JSON Lines logger.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

define( 'UNIVERSITY_PROGRAMS_TRACK_MAX_BYTES', 2048 );

function university_programs_register_tracking_route() {
	register_rest_route(
		'programs/v1',
		'/track',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'university_programs_handle_track_request',
			'permission_callback' => 'university_programs_track_permission_check',
		)
	);
}
add_action( 'rest_api_init', 'university_programs_register_tracking_route' );

function university_programs_track_permission_check( WP_REST_Request $request ) {
	$raw_body = (string) $request->get_body();
	if ( strlen( $raw_body ) > UNIVERSITY_PROGRAMS_TRACK_MAX_BYTES ) {
		return new WP_Error(
			'payload_too_large',
			__( 'Tracking payload exceeds maximum allowed size.', 'university-programs' ),
			array( 'status' => 413 )
		);
	}

	$site_host = wp_parse_url( home_url(), PHP_URL_HOST );
	$origin    = $request->get_header( 'Origin' );
	$referer   = $request->get_header( 'Referer' );

	if ( $origin ) {
		$origin_host = wp_parse_url( $origin, PHP_URL_HOST );
		if ( $site_host && $origin_host && 0 !== strcasecmp( $site_host, $origin_host ) ) {
			return new WP_Error(
				'invalid_origin',
				__( 'Cross-origin tracking requests are not allowed.', 'university-programs' ),
				array( 'status' => 403 )
			);
		}
	} elseif ( $referer ) {
		$referer_host = wp_parse_url( $referer, PHP_URL_HOST );
		if ( $site_host && $referer_host && 0 !== strcasecmp( $site_host, $referer_host ) ) {
			return new WP_Error(
				'invalid_referer',
				__( 'Cross-origin tracking requests are not allowed.', 'university-programs' ),
				array( 'status' => 403 )
			);
		}
	}

	// Rate limit per anonymized IP hash without storing raw IPs in logs.
	$remote_addr = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key    = 'up_track_rl_' . substr( hash_hmac( 'sha256', $remote_addr, wp_salt( 'nonce' ) ), 0, 16 );
	$hits        = (int) get_transient( $rate_key );

	if ( $hits >= 120 ) {
		return new WP_Error(
			'rate_limited',
			__( 'Too many tracking requests.', 'university-programs' ),
			array( 'status' => 429 )
		);
	}

	set_transient( $rate_key, $hits + 1, MINUTE_IN_SECONDS );

	return true;
}

function university_programs_validate_track_payload( $data ) {
	if ( ! is_array( $data ) ) {
		return new WP_Error( 'malformed_json', __( 'Payload must be a JSON object.', 'university-programs' ), array( 'status' => 400 ) );
	}

	if ( ! isset( $data['type'] ) || 'click' !== $data['type'] ) {
		return new WP_Error( 'invalid_type', __( 'Tracking type must be "click".', 'university-programs' ), array( 'status' => 400 ) );
	}

	$allowed_events = array( 'link', 'button' );
	if ( ! isset( $data['event'] ) || ! in_array( $data['event'], $allowed_events, true ) ) {
		return new WP_Error( 'invalid_event', __( 'Tracking event must be "link" or "button".', 'university-programs' ), array( 'status' => 400 ) );
	}

	$event = $data['event'];
	if ( empty( $data[ $event ] ) || ! is_array( $data[ $event ] ) || empty( $data[ $event ]['label'] ) || ! is_string( $data[ $event ]['label'] ) ) {
		return new WP_Error( 'invalid_label', __( 'Event label is required.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$clean_label = sanitize_title( substr( $data[ $event ]['label'], 0, 100 ) );
	if ( '' === $clean_label ) {
		return new WP_Error( 'invalid_label', __( 'Event label must be a valid slug.', 'university-programs' ), array( 'status' => 400 ) );
	}

	if ( empty( $data['content_data'] ) || ! is_array( $data['content_data'] ) ) {
		return new WP_Error( 'invalid_content_data', __( 'content_data object is required.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$section_raw   = isset( $data['content_data']['sectionName'] ) && is_string( $data['content_data']['sectionName'] )
		? $data['content_data']['sectionName']
		: '';
	$component_raw = isset( $data['content_data']['uiComponent'] ) && is_string( $data['content_data']['uiComponent'] )
		? $data['content_data']['uiComponent']
		: '';

	$clean_section   = sanitize_title( substr( $section_raw, 0, 80 ) );
	$clean_component = preg_replace( '/[^a-zA-Z0-9_-]/', '', sanitize_text_field( substr( $component_raw, 0, 80 ) ) );

	if ( '' === $clean_section || '' === $clean_component ) {
		return new WP_Error( 'invalid_content_data', __( 'sectionName and uiComponent are required.', 'university-programs' ), array( 'status' => 400 ) );
	}

	return array(
		'type'         => 'click',
		'event'        => $event,
		$event         => array(
			'label' => $clean_label,
		),
		'content_data' => array(
			'sectionName' => $clean_section,
			'uiComponent' => $clean_component,
		),
	);
}

function university_programs_get_log_path() {
	$uploads      = wp_upload_dir();
	$default_path = trailingslashit( $uploads['basedir'] ) . 'logs/data-track.log';

	return (string) apply_filters( 'programs_tracking_log_path', $default_path );
}

function university_programs_prepare_log_directory( $dir_path ) {
	if ( ! file_exists( $dir_path ) && ! wp_mkdir_p( $dir_path ) ) {
		return false;
	}

	$index_file = trailingslashit( $dir_path ) . 'index.php';
	if ( ! file_exists( $index_file ) ) {
		@file_put_contents( $index_file, "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	$htaccess_file = trailingslashit( $dir_path ) . '.htaccess';
	if ( ! file_exists( $htaccess_file ) ) {
		$rules = "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n";
		@file_put_contents( $htaccess_file, $rules ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	return is_writable( $dir_path );
}

function university_programs_extract_safe_page_url( WP_REST_Request $request, $raw_data ) {
	$candidate = '';
	if ( is_array( $raw_data ) && ! empty( $raw_data['page_url'] ) && is_string( $raw_data['page_url'] ) ) {
		$candidate = $raw_data['page_url'];
	} elseif ( $request->get_header( 'Referer' ) ) {
		$candidate = $request->get_header( 'Referer' );
	}

	$path = wp_parse_url( $candidate, PHP_URL_PATH );
	if ( ! is_string( $path ) || '' === $path ) {
		return '/';
	}

	$base_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( is_string( $base_path ) && '/' !== $base_path && 0 === strpos( $path, $base_path ) ) {
		$path = '/' . ltrim( substr( $path, strlen( $base_path ) ), '/' );
	}

	return '/' . ltrim( sanitize_text_field( substr( $path, 0, 200 ) ), '/' );
}

function university_programs_handle_track_request( WP_REST_Request $request ) {
	$raw_body = (string) $request->get_body();
	if ( '' === trim( $raw_body ) ) {
		return new WP_Error( 'empty_body', __( 'Empty request body.', 'university-programs' ), array( 'status' => 400 ) );
	}

	if ( strlen( $raw_body ) > UNIVERSITY_PROGRAMS_TRACK_MAX_BYTES ) {
		return new WP_Error( 'payload_too_large', __( 'Payload too large.', 'university-programs' ), array( 'status' => 413 ) );
	}

	$decoded = json_decode( $raw_body, true );
	if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $decoded ) ) {
		return new WP_Error( 'malformed_json', __( 'Malformed JSON payload.', 'university-programs' ), array( 'status' => 400 ) );
	}

	$payload_source = isset( $decoded['payload'] ) && is_array( $decoded['payload'] ) ? $decoded['payload'] : $decoded;
	$clean_payload  = university_programs_validate_track_payload( $payload_source );

	if ( is_wp_error( $clean_payload ) ) {
		return $clean_payload;
	}

	$log_entry = array(
		'timestamp' => gmdate( 'c' ),
		'page_url'  => university_programs_extract_safe_page_url( $request, $decoded ),
		'payload'   => $clean_payload,
	);

	$log_path = university_programs_get_log_path();
	$log_dir  = dirname( $log_path );

	if ( ! university_programs_prepare_log_directory( $log_dir ) ) {
		return new WP_Error( 'log_dir_error', __( 'Unable to prepare tracking log directory.', 'university-programs' ), array( 'status' => 500 ) );
	}

	$line = wp_json_encode( $log_entry, JSON_UNESCAPED_SLASHES ) . "\n";
	if ( ! is_string( $line ) ) {
		return new WP_Error( 'encode_error', __( 'Unable to encode tracking event.', 'university-programs' ), array( 'status' => 500 ) );
	}

	$handle = @fopen( $log_path, 'ab' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	if ( ! $handle ) {
		return new WP_Error( 'log_write_failed', __( 'Unable to open tracking log file.', 'university-programs' ), array( 'status' => 500 ) );
	}

	$written = false;
	if ( flock( $handle, LOCK_EX ) ) {
		$written = false !== fwrite( $handle, $line ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite
		fflush( $handle );
		flock( $handle, LOCK_UN );
	}
	fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose

	if ( ! $written ) {
		return new WP_Error( 'log_write_failed', __( 'Unable to write tracking event.', 'university-programs' ), array( 'status' => 500 ) );
	}

	return rest_ensure_response(
		array(
			'ok' => true,
		)
	);
}
