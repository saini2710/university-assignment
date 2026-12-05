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
			'legal'   => __( 'Legal Navigation', 'university-programs' ),
		)
	);
}
add_action( 'after_setup_theme', 'university_programs_setup' );

function university_programs_enqueue_assets() {
	$frontend_asset_path = UNIVERSITY_PROGRAMS_DIR . '/build/frontend.asset.php';
	$frontend_asset      = file_exists( $frontend_asset_path )
		? require $frontend_asset_path
		: array(
			'dependencies' => array(),
			'version'      => UNIVERSITY_PROGRAMS_VERSION,
		);

	if ( file_exists( UNIVERSITY_PROGRAMS_DIR . '/build/frontend.css' ) ) {
		wp_enqueue_style(
			'university-programs-frontend',
			UNIVERSITY_PROGRAMS_URI . '/build/frontend.css',
			array(),
			$frontend_asset['version']
		);
	}

	if ( file_exists( UNIVERSITY_PROGRAMS_DIR . '/build/frontend.js' ) ) {
		wp_enqueue_script(
			'university-programs-frontend',
			UNIVERSITY_PROGRAMS_URI . '/build/frontend.js',
			$frontend_asset['dependencies'],
			$frontend_asset['version'],
			true
		);
	}

	$tracking_asset_path = UNIVERSITY_PROGRAMS_DIR . '/build/tracking.asset.php';
	$tracking_asset      = file_exists( $tracking_asset_path )
		? require $tracking_asset_path
		: array(
			'dependencies' => array(),
			'version'      => UNIVERSITY_PROGRAMS_VERSION,
		);

	if ( file_exists( UNIVERSITY_PROGRAMS_DIR . '/build/tracking.js' ) ) {
		wp_enqueue_script(
			'university-programs-tracking',
			UNIVERSITY_PROGRAMS_URI . '/build/tracking.js',
			$tracking_asset['dependencies'],
			$tracking_asset['version'],
			true
		);

		$config = array(
			'trackUrl'  => esc_url_raw( rest_url( 'programs/v1/track' ) ),
			'listUrl'   => esc_url_raw( rest_url( 'programs/v1/list' ) ),
			'leadUrl'   => esc_url_raw( rest_url( 'programs/v1/lead' ) ),
			'restNonce' => wp_create_nonce( 'wp_rest' ),
		);

		wp_add_inline_script(
			'university-programs-tracking',
			'window.universityProgramsConfig = ' . wp_json_encode( $config ) . ';',
			'before'
		);
	}

	if ( ( is_post_type_archive( 'program' ) || is_tax( 'program-type' ) ) && function_exists( 'wp_enqueue_script_module' ) ) {
		$filter_path  = UNIVERSITY_PROGRAMS_DIR . '/build/modules/interactivity-filter.js';
		$filter_asset = UNIVERSITY_PROGRAMS_DIR . '/build/modules/interactivity-filter.asset.php';
		$asset_data   = file_exists( $filter_asset )
			? require $filter_asset
			: array(
				'dependencies' => array(
					array(
						'id'     => '@wordpress/interactivity',
						'import' => 'static',
					),
				),
				'version'      => UNIVERSITY_PROGRAMS_VERSION,
			);

		if ( file_exists( $filter_path ) ) {
			wp_enqueue_script_module(
				'university-programs-filter',
				UNIVERSITY_PROGRAMS_URI . '/build/modules/interactivity-filter.js',
				$asset_data['dependencies'],
				$asset_data['version']
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'university_programs_enqueue_assets' );

function university_programs_nav_link_attributes( $atts, $menu_item, $args ) {
	if ( ! isset( $atts['data-track'] ) && ! empty( $menu_item->title ) ) {
		$location = isset( $args->theme_location ) ? $args->theme_location : 'primary';
		$section  = 'primary' === $location ? 'site-header' : 'site-footer';
		$prefix   = 'primary' === $location ? 'nav-' : $location . '-';
		$payload  = university_programs_build_track_payload( 'link', $prefix . $menu_item->title, $section, 'componentLink' );

		$atts['data-track'] = wp_json_encode( $payload );
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'university_programs_nav_link_attributes', 10, 3 );
