<?php
/**
 * Custom post type and taxonomy registration for Programs.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_register_taxonomy() {
	$labels = array(
		'name'              => _x( 'Program Types', 'taxonomy general name', 'university-programs' ),
		'singular_name'     => _x( 'Program Type', 'taxonomy singular name', 'university-programs' ),
		'search_items'      => __( 'Search Program Types', 'university-programs' ),
		'all_items'         => __( 'All Program Types', 'university-programs' ),
		'parent_item'       => __( 'Parent Program Type', 'university-programs' ),
		'parent_item_colon' => __( 'Parent Program Type:', 'university-programs' ),
		'edit_item'         => __( 'Edit Program Type', 'university-programs' ),
		'update_item'       => __( 'Update Program Type', 'university-programs' ),
		'add_new_item'      => __( 'Add New Program Type', 'university-programs' ),
		'new_item_name'     => __( 'New Program Type Name', 'university-programs' ),
		'menu_name'         => __( 'Program Types', 'university-programs' ),
	);

	register_taxonomy(
		'program-type',
		array( 'program' ),
		array(
			'hierarchical'      => true,
			'labels'            => $labels,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'university_programs_register_taxonomy', 5 );

function university_programs_register_post_type() {
	$labels = array(
		'name'                  => _x( 'Programs', 'post type general name', 'university-programs' ),
		'singular_name'         => _x( 'Program', 'post type singular name', 'university-programs' ),
		'menu_name'             => _x( 'Programs', 'admin menu', 'university-programs' ),
		'name_admin_bar'        => _x( 'Program', 'add new on admin bar', 'university-programs' ),
		'add_new'               => _x( 'Add New', 'program', 'university-programs' ),
		'add_new_item'          => __( 'Add New Program', 'university-programs' ),
		'new_item'              => __( 'New Program', 'university-programs' ),
		'edit_item'             => __( 'Edit Program', 'university-programs' ),
		'view_item'             => __( 'View Program', 'university-programs' ),
		'all_items'             => __( 'All Programs', 'university-programs' ),
		'search_items'          => __( 'Search Programs', 'university-programs' ),
		'not_found'             => __( 'No programs found.', 'university-programs' ),
		'not_found_in_trash'    => __( 'No programs found in Trash.', 'university-programs' ),
		'featured_image'        => __( 'Program Image', 'university-programs' ),
		'set_featured_image'    => __( 'Set program image', 'university-programs' ),
		'remove_featured_image' => __( 'Remove program image', 'university-programs' ),
	);

	register_post_type(
		'program',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'programmes',
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => 'programmes',
			'hierarchical'       => false,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-welcome-learn-more',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest'       => true,
			'taxonomies'         => array( 'program-type' ),
		)
	);
}
add_action( 'init', 'university_programs_register_post_type', 10 );

function university_programs_ensure_default_terms() {
	if ( get_option( 'university_programs_terms_seeded' ) ) {
		return;
	}

	$defaults = array(
		'undergraduate' => __( 'Undergraduate', 'university-programs' ),
		'postgraduate'  => __( 'Postgraduate', 'university-programs' ),
	);

	foreach ( $defaults as $slug => $name ) {
		if ( ! term_exists( $slug, 'program-type' ) ) {
			wp_insert_term(
				$name,
				'program-type',
				array( 'slug' => $slug )
			);
		}
	}

	update_option( 'university_programs_terms_seeded', 1, false );
}
add_action( 'init', 'university_programs_ensure_default_terms', 15 );
