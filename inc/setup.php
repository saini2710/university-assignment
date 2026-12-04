<?php
/**
 * Theme setup and asset registration.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_setup() {
	load_theme_textdomain( 'university-programs', UNIVERSITY_PROGRAMS_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'university-programs' ),
			'footer'  => __( 'Footer Navigation', 'university-programs' ),
		)
	);
}
add_action( 'after_setup_theme', 'university_programs_setup' );

function university_programs_enqueue_assets() {
	$style_path = UNIVERSITY_PROGRAMS_DIR . '/build/frontend.css';

	if ( file_exists( $style_path ) ) {
		wp_enqueue_style(
			'university-programs-frontend',
			UNIVERSITY_PROGRAMS_URI . '/build/frontend.css',
			array(),
			(string) filemtime( $style_path )
		);
	} else {
		wp_enqueue_style(
			'university-programs-style',
			get_stylesheet_uri(),
			array(),
			UNIVERSITY_PROGRAMS_VERSION
		);
	}
}
add_action( 'wp_enqueue_scripts', 'university_programs_enqueue_assets' );
