<?php
/**
 * Reusable click tracking attribute helper.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_build_track_payload( $event, $label, $section = 'programme-listing', $component = 'componentLink' ) {
	$allowed_events = array( 'link', 'button' );
	$event          = in_array( $event, $allowed_events, true ) ? $event : 'link';

	$clean_label     = sanitize_title( (string) $label );
	$clean_section   = sanitize_title( (string) $section );
	$clean_component = sanitize_text_field( (string) $component );

	if ( '' === $clean_label ) {
		$clean_label = 'item';
	}

	if ( '' === $clean_section ) {
		$clean_section = 'site';
	}

	if ( '' === $clean_component ) {
		$clean_component = 'button' === $event ? 'componentButton' : 'componentLink';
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

function program_track_attr( $event, $label, $section = 'programme-listing', $component = 'componentLink' ) {
	$tracking_data = university_programs_build_track_payload( $event, $label, $section, $component );

	return sprintf(
		'data-track="%s"',
		esc_attr( wp_json_encode( $tracking_data ) )
	);
}
