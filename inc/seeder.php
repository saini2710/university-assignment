<?php
/**
 * WP-CLI seeder for sample Programs and Media Library attachments.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

class University_Programs_Seeder_Command {

	public function seed() {
		$image_files = array(
			'ug-ai'    => UNIVERSITY_PROGRAMS_DIR . '/assets/images/ug-ai-lab.jpg',
			'lab'      => UNIVERSITY_PROGRAMS_DIR . '/assets/images/lab-monitors.jpg',
			'pg-sem'   => UNIVERSITY_PROGRAMS_DIR . '/assets/images/pg-seminar.jpg',
			'careers'  => UNIVERSITY_PROGRAMS_DIR . '/assets/images/careers-students.jpg',
			'skyline'  => UNIVERSITY_PROGRAMS_DIR . '/assets/images/hero-skyline.jpg',
		);

		$attachment_ids = array();
		foreach ( $image_files as $key => $path ) {
			if ( file_exists( $path ) ) {
				$attachment_ids[ $key ] = $this->import_theme_image( $path, 'program-sample-' . $key );
			}
		}

		$programs = array(
			array(
				'title'    => 'Bachelor of Computer Applications (BCA)',
				'slug'     => 'bachelor-of-computer-applications-bca',
				'term'     => 'undergraduate',
				'year'     => '2025-26',
				'duration' => '3 Years',
				'image'    => 'ug-ai',
				'content'  => 'Learn programming, software development, cloud architectures, and modern technologies through practical, industry-focused education tailored for global technology careers.',
				'sections' => array(
					array(
						'title'       => 'Core Curriculum & Programming Foundations',
						'description' => 'Master data structures, algorithms, full-stack web engineering, relational databases, and software design patterns through weekly hands-on lab sprints.',
						'image_key'   => 'lab',
					),
					array(
						'title'       => 'Industry Internships & Capstone Project',
						'description' => 'Complete a final-year industry capstone mentored by engineering practitioners alongside dedicated employability coaching in Mumbai.',
						'image_key'   => 'careers',
					),
				),
			),
			array(
				'title'    => 'Bachelor of Engineering (B.E.)',
				'slug'     => 'bachelor-of-engineering-be',
				'term'     => 'undergraduate',
				'year'     => '2025-26',
				'duration' => '4 Years',
				'image'    => 'lab',
				'content'  => 'Gain deep technical knowledge and practical engineering skills across computing systems, embedded electronics, and sustainable infrastructure to solve real-world challenges.',
				'sections' => array(
					array(
						'title'       => 'Engineering Design & Laboratory Practice',
						'description' => 'Apply engineering mathematics, CAD modelling, and systems analysis inside modern collaborative studio laboratories.',
						'image_key'   => 'ug-ai',
					),
					array(
						'title'       => 'Global Accreditation & Career Pathways',
						'description' => 'Prepare for chartered engineering pathways and multinational R&D roles with global academic standards.',
						'image_key'   => 'skyline',
					),
				),
			),
			array(
				'title'    => 'B.Sc. in Data Science & Artificial Intelligence',
				'slug'     => 'bsc-data-science-ai',
				'term'     => 'undergraduate',
				'year'     => '2025-26',
				'duration' => '3 Years',
				'image'    => 'ug-ai',
				'content'  => 'Build strong mathematical, statistical, and machine learning expertise to extract insights from complex datasets and design ethical AI applications.',
				'sections' => array(
					array(
						'title'       => 'Machine Learning & Statistical Computing',
						'description' => 'Study Python scientific stacks, neural networks, natural language processing, and reproducible MLOps workflows.',
						'image_key'   => 'lab',
					),
				),
			),
			array(
				'title'    => 'B.Sc. in Computing Science & Cybersecurity',
				'slug'     => 'bsc-computing-cybersecurity',
				'term'     => 'undergraduate',
				'year'     => '2025-26',
				'duration' => '3 Years',
				'image'    => 'lab',
				'content'  => 'Develop resilient software systems, secure network architectures, and digital forensics skills needed to protect modern enterprise infrastructure.',
				'sections' => array(
					array(
						'title'       => 'Network Defence & Applied Cryptography',
						'description' => 'Practice threat modelling, secure coding audits, and cloud security operations in isolated lab environments.',
						'image_key'   => 'ug-ai',
					),
				),
			),
			array(
				'title'    => 'B.A. (Hons) Business Management & Technology',
				'slug'     => 'ba-business-management-technology',
				'term'     => 'undergraduate',
				'year'     => '2026-27',
				'duration' => '3 Years',
				'image'    => 'careers',
				'content'  => 'Combine strategic business leadership, financial analytics, and digital product management to lead high-growth organisations across India and internationally.',
				'sections' => array(
					array(
						'title'       => 'Strategy, Operations & Digital Innovation',
						'description' => 'Analyze global markets, enterprise transformation case studies, and agile product delivery alongside business mentors.',
						'image_key'   => 'pg-sem',
					),
				),
			),
			array(
				'title'    => 'Master of Computer Applications (MCA)',
				'slug'     => 'master-of-computer-applications-mca',
				'term'     => 'postgraduate',
				'year'     => '2025-26',
				'duration' => '2 Years',
				'image'    => 'pg-sem',
				'content'  => 'Build advanced skills in software engineering, distributed cloud systems, and emerging AI technologies through research-led postgraduate learning.',
				'sections' => array(
					array(
						'title'       => 'Enterprise Software & Cloud Native Systems',
						'description' => 'Architect scalable microservices, container orchestration pipelines, and fault-tolerant enterprise platforms.',
						'image_key'   => 'ug-ai',
					),
					array(
						'title'       => 'Postgraduate Dissertation & Industry Lab',
						'description' => 'Deliver an original software research thesis supervised by academic specialists and industry partners.',
						'image_key'   => 'lab',
					),
				),
			),
			array(
				'title'    => 'Master of Engineering (M.E.)',
				'slug'     => 'master-of-engineering-me',
				'term'     => 'postgraduate',
				'year'     => '2025-26',
				'duration' => '2 Years',
				'image'    => 'lab',
				'content'  => 'Advance your technical expertise through specialized engineering knowledge, applied innovation, and hands-on research in sustainable industrial systems.',
				'sections' => array(
					array(
						'title'       => 'Advanced Systems & Sustainable Design',
						'description' => 'Explore computational fluid dynamics, smart energy grids, and precision automation methodologies.',
						'image_key'   => 'skyline',
					),
				),
			),
			array(
				'title'    => 'M.Sc. in Artificial Intelligence & Machine Learning',
				'slug'     => 'msc-artificial-intelligence-ml',
				'term'     => 'postgraduate',
				'year'     => '2025-26',
				'duration' => '1 Year',
				'image'    => 'ug-ai',
				'content'  => 'An intensive postgraduate conversion and specialization degree covering deep learning, computer vision, reinforcement learning, and responsible AI governance.',
				'sections' => array(
					array(
						'title'       => 'Deep Learning & Applied Research',
						'description' => 'Train and evaluate foundation models, vision pipelines, and domain-specific AI solutions in dedicated GPU labs.',
						'image_key'   => 'lab',
					),
				),
			),
			array(
				'title'    => 'M.Sc. in FinTech & Business Analytics',
				'slug'     => 'msc-fintech-business-analytics',
				'term'     => 'postgraduate',
				'year'     => '2026-27',
				'duration' => '1 Year',
				'image'    => 'skyline',
				'content'  => 'Bridge quantitative finance, predictive analytics, and regulatory technology to drive data-backed decision making across financial institutions.',
				'sections' => array(
					array(
						'title'       => 'Quantitative Modelling & Financial Systems',
						'description' => 'Work with real-world financial time series, risk simulations, and payment platform architectures.',
						'image_key'   => 'pg-sem',
					),
				),
			),
			array(
				'title'    => 'Master of Business Administration (MBA) Global',
				'slug'     => 'mba-global',
				'term'     => 'postgraduate',
				'year'     => '2025-26',
				'duration' => '2 Years',
				'image'    => 'careers',
				'content'  => 'Designed for aspiring executives seeking international strategy, corporate finance, and cross-border leadership skills in Mumbai and Aberdeen.',
				'sections' => array(
					array(
						'title'       => 'Executive Leadership & Global Immersion',
						'description' => 'Engage with live boardroom simulations, strategic consulting sprints, and international leadership workshops.',
						'image_key'   => 'pg-sem',
					),
				),
			),
		);

		$created = 0;
		foreach ( $programs as $item ) {
			$existing = get_page_by_path( $item['slug'], OBJECT, 'program' );
			if ( $existing ) {
				$post_id = $existing->ID;
			} else {
				$post_id = wp_insert_post(
					array(
						'post_type'    => 'program',
						'post_status'  => 'publish',
						'post_title'   => $item['title'],
						'post_name'    => $item['slug'],
						'post_content' => $item['content'],
						'post_excerpt' => $item['content'],
					),
					true
				);

				if ( is_wp_error( $post_id ) ) {
					WP_CLI::warning( $post_id->get_error_message() );
					continue;
				}
				++$created;
			}

			wp_set_object_terms( $post_id, $item['term'], 'program-type' );
			update_post_meta( $post_id, 'program_academic_year', $item['year'] );
			update_post_meta( $post_id, 'program_duration', $item['duration'] );

			if ( ! empty( $attachment_ids[ $item['image'] ] ) ) {
				set_post_thumbnail( $post_id, $attachment_ids[ $item['image'] ] );
			}

			$formatted_sections = array();
			foreach ( $item['sections'] as $sec ) {
				$img_id  = ! empty( $attachment_ids[ $sec['image_key'] ] ) ? $attachment_ids[ $sec['image_key'] ] : 0;
				$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : '';
				$formatted_sections[] = array(
					'title'       => $sec['title'],
					'description' => $sec['description'],
					'image_id'    => $img_id,
					'image_url'   => $img_url ? $img_url : '',
				);
			}

			update_post_meta( $post_id, 'program_content_sections', $formatted_sections );
		}

		$this->seed_terms();
		$page_ids = $this->seed_pages();
		$this->seed_menus( $page_ids );

		WP_CLI::success( sprintf( 'Seeded %d new programs (%d total definitions), pages, and navigation menus.', $created, count( $programs ) ) );
	}

	private function seed_terms() {
		$descriptions = array(
			'undergraduate' => 'Build strong foundations in computing, engineering, and business with practical studio and laboratory learning in Mumbai.',
			'postgraduate'  => 'Advance your specialist expertise through postgraduate coursework, applied research supervision, and global industry projects.',
		);

		foreach ( $descriptions as $slug => $desc ) {
			$term = get_term_by( 'slug', $slug, 'program-type' );
			if ( $term && ! is_wp_error( $term ) ) {
				wp_update_term( $term->term_id, 'program-type', array( 'description' => $desc ) );
			}
		}
	}

	private function seed_pages() {
		$pages = array(
			'admission'        => array(
				'title'   => 'Admission',
				'content' => '<p>Applications are open for the 2025-26 and 2026-27 academic intakes at our Mumbai campus. Applicants may submit academic transcripts, personal statements, and supporting documents online, or register interest for an advisory call with our admissions team.</p><h2>Key Application Steps</h2><ul><li>Select your Undergraduate or Postgraduate programme.</li><li>Review academic entry criteria and English proficiency guidelines.</li><li>Submit your application or register your interest for guidance.</li></ul>',
			),
			'about-us'         => array(
				'title'   => 'About Us',
				'content' => '<p>Combining over five centuries of Scottish academic tradition with India\'s vibrant technology and engineering ecosystem, our Mumbai campus delivers globally recognised degree programmes designed for real-world impact.</p>',
			),
			'alumni'           => array(
				'title'   => 'Alumni',
				'content' => '<p>Our global alumni network spans technology leaders, researchers, entrepreneurs, and public-sector innovators across India, the UK, and more than 120 countries worldwide.</p>',
			),
			'contact-us'       => array(
				'title'   => 'Contact Us',
				'content' => '<p>Reach our Mumbai campus admissions and student support office at <strong>+91-1212121212</strong> or use the Register Your Interest form on any programme page for a prompt callback.</p>',
			),
			'student-policies' => array(
				'title'   => 'Student Policies',
				'content' => '<p>Our academic regulations, assessment standards, student charter, and academic integrity guidelines ensure transparent and equitable support for every student.</p>',
			),
			'privacy'          => array(
				'title'   => 'Privacy',
				'content' => '<p>We respect your privacy and handle personal enquiry details strictly for admissions communication in accordance with applicable data protection standards.</p>',
			),
			'accessibility'    => array(
				'title'   => 'Accessibility',
				'content' => '<p>This website is built with semantic HTML, keyboard navigation support, and accessible contrast ratios to comply with WCAG 2.1 AA guidelines.</p>',
			),
			'cookies'          => array(
				'title'   => 'Cookies',
				'content' => '<p>Essential functional cookies and anonymous interaction telemetry help us maintain site security and improve programme discovery without storing personal tracking profiles.</p>',
			),
		);

		$ids = array();
		foreach ( $pages as $slug => $data ) {
			$existing = get_page_by_path( $slug );
			if ( $existing ) {
				$ids[ $slug ] = (int) $existing->ID;
			} else {
				$page_id = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => $data['title'],
						'post_name'    => $slug,
						'post_content' => $data['content'],
					),
					true
				);
				if ( ! is_wp_error( $page_id ) ) {
					$ids[ $slug ] = (int) $page_id;
				}
			}
		}

		if ( ! empty( $ids['privacy'] ) ) {
			update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
		}

		return $ids;
	}

	private function seed_menus( $page_ids ) {
		$locations   = get_theme_mod( 'nav_menu_locations', array() );
		$archive_url = get_post_type_archive_link( 'program' );

		$menu_defs = array(
			'primary' => array(
				'name'  => 'Primary Navigation',
				'items' => array(
					array(
						'title' => 'Study',
						'url'   => $archive_url ? $archive_url : home_url( '/programmes/' ),
					),
					array(
						'title'   => 'Admission',
						'page_id' => $page_ids['admission'] ?? 0,
					),
					array(
						'title'   => 'About Us',
						'page_id' => $page_ids['about-us'] ?? 0,
					),
					array(
						'title'   => 'Alumni',
						'page_id' => $page_ids['alumni'] ?? 0,
					),
					array(
						'title'   => 'Contact Us',
						'page_id' => $page_ids['contact-us'] ?? 0,
					),
				),
			),
			'footer'  => array(
				'name'  => 'Footer Navigation',
				'items' => array(
					array(
						'title'   => 'Contact Us',
						'page_id' => $page_ids['contact-us'] ?? 0,
					),
					array(
						'title'   => 'Student Policies',
						'page_id' => $page_ids['student-policies'] ?? 0,
					),
				),
			),
			'legal'   => array(
				'name'  => 'Legal Navigation',
				'items' => array(
					array(
						'title'   => 'Privacy',
						'page_id' => $page_ids['privacy'] ?? 0,
					),
					array(
						'title'   => 'Accessibility',
						'page_id' => $page_ids['accessibility'] ?? 0,
					),
					array(
						'title'   => 'Cookies',
						'page_id' => $page_ids['cookies'] ?? 0,
					),
				),
			),
		);

		foreach ( $menu_defs as $location => $def ) {
			$menu_obj = wp_get_nav_menu_object( $def['name'] );
			if ( $menu_obj ) {
				$menu_id = (int) $menu_obj->term_id;
			} else {
				$menu_id = wp_create_nav_menu( $def['name'] );
				if ( is_wp_error( $menu_id ) ) {
					continue;
				}
			}

			$existing_items = wp_get_nav_menu_items( $menu_id );
			if ( empty( $existing_items ) ) {
				foreach ( $def['items'] as $item ) {
					$args = array(
						'menu-item-title'  => $item['title'],
						'menu-item-status' => 'publish',
					);

					if ( ! empty( $item['page_id'] ) ) {
						$args['menu-item-type']      = 'post_type';
						$args['menu-item-object']    = 'page';
						$args['menu-item-object-id'] = $item['page_id'];
					} else {
						$args['menu-item-type'] = 'custom';
						$args['menu-item-url']  = $item['url'];
					}

					wp_update_nav_menu_item( $menu_id, 0, $args );
				}
			}

			$locations[ $location ] = $menu_id;
		}

		set_theme_mod( 'nav_menu_locations', $locations );
	}

	private function import_theme_image( $source_path, $slug ) {
		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'name'           => $slug,
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		if ( ! empty( $existing ) ) {
			return (int) $existing[0];
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$upload_dir = wp_upload_dir();
		$filename   = $slug . '.jpg';
		$dest_path  = trailingslashit( $upload_dir['path'] ) . $filename;

		if ( ! copy( $source_path, $dest_path ) ) {
			return 0;
		}

		$filetype   = wp_check_filetype( $filename, null );
		$attachment = array(
			'guid'           => trailingslashit( $upload_dir['url'] ) . $filename,
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/jpeg',
			'post_title'     => ucwords( str_replace( '-', ' ', $slug ) ),
			'post_name'      => $slug,
			'post_content'   => '',
			'post_status'    => 'inherit',
		);

		$attach_id = wp_insert_attachment( $attachment, $dest_path );
		if ( is_wp_error( $attach_id ) ) {
			return 0;
		}

		$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_path );
		wp_update_attachment_metadata( $attach_id, $attach_data );

		return (int) $attach_id;
	}
}

WP_CLI::add_command( 'programs', 'University_Programs_Seeder_Command' );
