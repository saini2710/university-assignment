<?php
/**
 * Program custom post meta registration, sanitization, and metabox saving.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_sanitize_sections( $sections ) {
	if ( ! is_array( $sections ) ) {
		return array();
	}

	$sanitized = array();

	foreach ( $sections as $section ) {
		if ( ! is_array( $section ) ) {
			continue;
		}

		$title       = isset( $section['title'] ) ? sanitize_text_field( wp_unslash( $section['title'] ) ) : '';
		$description = isset( $section['description'] ) ? wp_kses_post( wp_unslash( $section['description'] ) ) : '';
		$image_id    = isset( $section['image_id'] ) ? absint( $section['image_id'] ) : 0;
		$image_url   = '';

		if ( $image_id > 0 ) {
			$attachment_url = wp_get_attachment_image_url( $image_id, 'large' );
			if ( $attachment_url ) {
				$image_url = esc_url_raw( $attachment_url );
			} else {
				$image_id = 0;
			}
		} elseif ( ! empty( $section['image_url'] ) ) {
			$image_url = esc_url_raw( wp_unslash( $section['image_url'] ) );
		}

		if ( '' === $title && '' === trim( wp_strip_all_tags( $description ) ) && 0 === $image_id ) {
			continue;
		}

		$sanitized[] = array(
			'title'       => $title,
			'description' => $description,
			'image_id'    => $image_id,
			'image_url'   => $image_url,
		);
	}

	return $sanitized;
}

function university_programs_register_meta() {
	$auth_callback = static function () {
		return current_user_can( 'edit_posts' );
	};

	register_post_meta(
		'program',
		'program_academic_year',
		array(
			'type'              => 'string',
			'description'       => __( 'Academic year for the program (e.g. 2025-26).', 'university-programs' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => $auth_callback,
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'program_duration',
		array(
			'type'              => 'string',
			'description'       => __( 'Duration of the program (e.g. 3 Years).', 'university-programs' ),
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => $auth_callback,
			'show_in_rest'      => true,
		)
	);

	register_post_meta(
		'program',
		'program_content_sections',
		array(
			'type'              => 'array',
			'description'       => __( 'Repeater content sections for the program.', 'university-programs' ),
			'single'            => true,
			'default'           => array(),
			'sanitize_callback' => 'university_programs_sanitize_sections',
			'auth_callback'     => $auth_callback,
			'show_in_rest'      => array(
				'schema' => array(
					'type'  => 'array',
					'items' => array(
						'type'       => 'object',
						'properties' => array(
							'title'       => array( 'type' => 'string' ),
							'description' => array( 'type' => 'string' ),
							'image_id'    => array( 'type' => 'integer' ),
							'image_url'   => array( 'type' => 'string' ),
						),
					),
				),
			),
		)
	);
}
add_action( 'init', 'university_programs_register_meta', 20 );

function university_programs_add_meta_box() {
	add_meta_box(
		'university-program-details',
		__( 'Program Details & Content Sections', 'university-programs' ),
		'university_programs_render_meta_box',
		'program',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'university_programs_add_meta_box' );

function university_programs_render_meta_box( $post ) {
	wp_nonce_field( 'university_programs_save_meta', 'university_programs_meta_nonce' );

	$academic_year = get_post_meta( $post->ID, 'program_academic_year', true );
	$duration      = get_post_meta( $post->ID, 'program_duration', true );
	$sections      = get_post_meta( $post->ID, 'program_content_sections', true );

	if ( ! is_array( $sections ) ) {
		$sections = array();
	}

	$payload = array(
		'academicYear'    => is_string( $academic_year ) ? $academic_year : '',
		'duration'        => is_string( $duration ) ? $duration : '',
		'contentSections' => array_values( $sections ),
	);
	?>
	<div
		id="university-program-meta-root"
		data-initial="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>"
	></div>
	<input
		type="hidden"
		id="university-program-meta-input"
		name="university_program_meta_payload"
		value="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>"
	/>
	<?php
}

function university_programs_save_meta_box( $post_id, $post ) {
	if ( ! isset( $_POST['university_programs_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['university_programs_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'university_programs_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || 'program' !== $post->post_type ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['university_program_meta_payload'] ) ) {
		return;
	}

	$raw_json = wp_unslash( $_POST['university_program_meta_payload'] );
	if ( ! is_string( $raw_json ) ) {
		return;
	}

	$decoded = json_decode( $raw_json, true );
	if ( ! is_array( $decoded ) ) {
		return;
	}

	$academic_year = isset( $decoded['academicYear'] ) ? sanitize_text_field( $decoded['academicYear'] ) : '';
	$duration      = isset( $decoded['duration'] ) ? sanitize_text_field( $decoded['duration'] ) : '';
	$sections      = isset( $decoded['contentSections'] ) && is_array( $decoded['contentSections'] )
		? university_programs_sanitize_sections( $decoded['contentSections'] )
		: array();

	update_post_meta( $post_id, 'program_academic_year', $academic_year );
	update_post_meta( $post_id, 'program_duration', $duration );
	update_post_meta( $post_id, 'program_content_sections', $sections );
}
add_action( 'save_post_program', 'university_programs_save_meta_box', 10, 2 );

function university_programs_enqueue_admin_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || 'program' !== $screen->post_type ) {
		return;
	}

	wp_enqueue_media();

	$asset_file = UNIVERSITY_PROGRAMS_DIR . '/build/admin.asset.php';
	$asset_data = file_exists( $asset_file )
		? require $asset_file
		: array(
			'dependencies' => array( 'wp-element', 'wp-i18n' ),
			'version'      => UNIVERSITY_PROGRAMS_VERSION,
		);

	if ( file_exists( UNIVERSITY_PROGRAMS_DIR . '/build/admin.js' ) ) {
		wp_enqueue_script(
			'university-programs-admin',
			UNIVERSITY_PROGRAMS_URI . '/build/admin.js',
			$asset_data['dependencies'],
			$asset_data['version'],
			true
		);
	}

	if ( file_exists( UNIVERSITY_PROGRAMS_DIR . '/build/admin.css' ) ) {
		wp_enqueue_style(
			'university-programs-admin',
			UNIVERSITY_PROGRAMS_URI . '/build/admin.css',
			array(),
			$asset_data['version']
		);
	}
}
add_action( 'admin_enqueue_scripts', 'university_programs_enqueue_admin_assets' );
