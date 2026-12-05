<?php
/**
 * WordPress Customizer settings for dynamic homepage, header, and footer content.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'up_header_footer',
		array(
			'title'    => __( 'Header & Footer Settings', 'university-programs' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'up_uk_link_label',
		array(
			'default'           => __( 'University of Aberdeen UK', 'university-programs' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'up_uk_link_label',
		array(
			'label'   => __( 'Header Secondary Link Label', 'university-programs' ),
			'section' => 'up_header_footer',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'up_uk_link_url',
		array(
			'default'           => 'https://www.abdn.ac.uk/',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'up_uk_link_url',
		array(
			'label'   => __( 'Header Secondary Link URL', 'university-programs' ),
			'section' => 'up_header_footer',
			'type'    => 'url',
		)
	);

	$wp_customize->add_setting(
		'up_footer_address',
		array(
			'default'           => "The University of Aberdeen\nIndia Location,\nMumbai",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'up_footer_address',
		array(
			'label'   => __( 'Campus Address', 'university-programs' ),
			'section' => 'up_header_footer',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'up_footer_phone',
		array(
			'default'           => '+91-1212121212',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'up_footer_phone',
		array(
			'label'   => __( 'Telephone Number', 'university-programs' ),
			'section' => 'up_header_footer',
			'type'    => 'text',
		)
	);

	$socials = array(
		'up_social_x'         => __( 'X (Twitter) URL', 'university-programs' ),
		'up_social_instagram' => __( 'Instagram URL', 'university-programs' ),
		'up_social_linkedin'  => __( 'LinkedIn URL', 'university-programs' ),
	);

	foreach ( $socials as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => '#',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $label,
				'section' => 'up_header_footer',
				'type'    => 'url',
			)
		);
	}

	$wp_customize->add_section(
		'up_homepage',
		array(
			'title'    => __( 'Homepage Sections', 'university-programs' ),
			'priority' => 35,
		)
	);

	$wp_customize->add_setting(
		'up_hero_title',
		array(
			'default'           => __( 'Join the University of Aberdeen in India', 'university-programs' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'up_hero_title',
		array(
			'label'   => __( 'Primary Hero Heading', 'university-programs' ),
			'section' => 'up_homepage',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'up_hero_subtitle',
		array(
			'default'           => __( 'Global challenges are waiting for new ways of thinking. Discover your true north and start creating a more inclusive and sustainable world', 'university-programs' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'up_hero_subtitle',
		array(
			'label'   => __( 'Primary Hero Subtitle', 'university-programs' ),
			'section' => 'up_homepage',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'up_careers_title',
		array(
			'default'           => __( 'Careers and Employability', 'university-programs' ),
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'up_careers_title',
		array(
			'label'   => __( 'Careers Section Title', 'university-programs' ),
			'section' => 'up_homepage',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'up_careers_text_1',
		array(
			'default'           => __( 'Our dedicated careers and employability service connects students in Mumbai with leading technology, engineering, and global enterprise employers through internships, industry mentorship, and live applied projects.', 'university-programs' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'up_careers_text_1',
		array(
			'label'   => __( 'Careers Paragraph 1', 'university-programs' ),
			'section' => 'up_homepage',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'up_careers_text_2',
		array(
			'default'           => __( 'From career coaching and CV workshops to alumni networking across India and the UK, graduates leave prepared with practical skills and recognised international qualifications.', 'university-programs' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'up_careers_text_2',
		array(
			'label'   => __( 'Careers Paragraph 2', 'university-programs' ),
			'section' => 'up_homepage',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'university_programs_customize_register' );
