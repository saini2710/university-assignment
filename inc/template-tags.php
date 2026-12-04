<?php
/**
 * Reusable template helper functions.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_render_program_card( $post_id, $section = 'programme-listing' ) {
	$post_id = absint( $post_id );
	if ( ! $post_id || 'program' !== get_post_type( $post_id ) ) {
		return;
	}

	get_template_part(
		'template-parts/program-card',
		null,
		array(
			'post_id' => $post_id,
			'section' => $section,
		)
	);
}

function university_programs_get_card_data( $post_id ) {
	$post_id       = absint( $post_id );
	$title         = html_entity_decode( get_the_title( $post_id ), ENT_QUOTES, 'UTF-8' );
	$permalink     = get_permalink( $post_id );
	$academic_year = get_post_meta( $post_id, 'program_academic_year', true );
	$duration      = get_post_meta( $post_id, 'program_duration', true );
	$thumb_id      = get_post_thumbnail_id( $post_id );
	$image_url     = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium_large' ) : '';
	$image_alt     = $thumb_id ? get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : '';

	if ( '' === $image_alt ) {
		$image_alt = $title;
	}

	$slug = get_post_field( 'post_name', $post_id );

	return array(
		'id'           => $post_id,
		'slug'         => $slug ? $slug : 'program-' . $post_id,
		'title'        => $title,
		'url'          => $permalink ? $permalink : '',
		'academicYear' => is_string( $academic_year ) ? $academic_year : '',
		'duration'     => is_string( $duration ) ? $duration : '',
		'imageUrl'     => $image_url ? $image_url : UNIVERSITY_PROGRAMS_URI . '/assets/images/program-placeholder.svg',
		'imageAlt'     => $image_alt,
	);
}
