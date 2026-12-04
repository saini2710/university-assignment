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

		WP_CLI::success( sprintf( 'Seeded %d new programs (%d total definitions).', $created, count( $programs ) ) );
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
