<?php
/**
 * Theme bootstrap and module loader.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

define( 'UNIVERSITY_PROGRAMS_VERSION', '1.0.0' );
define( 'UNIVERSITY_PROGRAMS_DIR', get_template_directory() );
define( 'UNIVERSITY_PROGRAMS_URI', get_template_directory_uri() );

require_once UNIVERSITY_PROGRAMS_DIR . '/inc/setup.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/customizer.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/post-types.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/meta-fields.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/tracking-helper.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/rewrite-rules.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/breadcrumbs.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/template-tags.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/lead-admin.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/programmes-endpoint.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/tracking-endpoint.php';
require_once UNIVERSITY_PROGRAMS_DIR . '/inc/seeder.php';
