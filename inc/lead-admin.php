<?php
/**
 * Database storage and admin listing for submitted programme enquiries.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

function university_programs_enquiries_table() {
	global $wpdb;

	return $wpdb->prefix . 'program_enquiries';
}

function university_programs_create_enquiries_table() {
	global $wpdb;

	$table_name      = university_programs_enquiries_table();
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE {$table_name} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		enquiring_as varchar(80) NOT NULL,
		level_slug varchar(80) NOT NULL,
		program_id bigint(20) unsigned NOT NULL DEFAULT 0,
		first_name varchar(100) NOT NULL,
		last_name varchar(100) NOT NULL,
		country varchar(100) NOT NULL,
		city varchar(100) NOT NULL,
		phone varchar(40) NOT NULL,
		email varchar(150) NOT NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY (id),
		KEY program_id (program_id)
	) {$charset_collate};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );
}
add_action( 'after_switch_theme', 'university_programs_create_enquiries_table' );

function university_programs_ensure_enquiries_table() {
	$version = '1.0.0';
	if ( get_option( 'university_programs_enquiries_db_version' ) !== $version ) {
		university_programs_create_enquiries_table();
		update_option( 'university_programs_enquiries_db_version', $version, false );
	}
}
add_action( 'init', 'university_programs_ensure_enquiries_table', 25 );

function university_programs_insert_enquiry( $data ) {
	global $wpdb;

	university_programs_ensure_enquiries_table();

	$inserted = $wpdb->insert(
		university_programs_enquiries_table(),
		array(
			'enquiring_as' => $data['enquiring_as'],
			'level_slug'   => $data['level'],
			'program_id'   => absint( $data['programme'] ),
			'first_name'   => $data['first_name'],
			'last_name'    => $data['last_name'],
			'country'      => $data['country'],
			'city'         => $data['city'],
			'phone'        => $data['phone'],
			'email'        => $data['email'],
			'created_at'   => current_time( 'mysql', true ),
		),
		array( '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	if ( false === $inserted ) {
		return false;
	}

	return (int) $wpdb->insert_id;
}

function university_programs_register_enquiries_menu() {
	add_submenu_page(
		'edit.php?post_type=program',
		__( 'Enquiries', 'university-programs' ),
		__( 'Enquiries', 'university-programs' ),
		'manage_options',
		'university-program-enquiries',
		'university_programs_render_enquiries_page'
	);
}
add_action( 'admin_menu', 'university_programs_register_enquiries_menu' );

function university_programs_render_enquiries_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized.', 'university-programs' ) );
	}

	global $wpdb;
	$table_name = university_programs_enquiries_table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$rows = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY id DESC LIMIT 100" );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Programme Enquiries', 'university-programs' ); ?></h1>
		<?php if ( empty( $rows ) ) : ?>
			<p><?php esc_html_e( 'No enquiries submitted yet.', 'university-programs' ); ?></p>
		<?php else : ?>
			<table class="widefat fixed striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'ID', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Name', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Email', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Phone', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Role', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Level', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Programme', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Location', 'university-programs' ); ?></th>
						<th><?php esc_html_e( 'Submitted (UTC)', 'university-programs' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $rows as $row ) : ?>
						<?php $program_title = $row->program_id ? get_the_title( (int) $row->program_id ) : ''; ?>
						<tr>
							<td><?php echo esc_html( (string) $row->id ); ?></td>
							<td><?php echo esc_html( $row->first_name . ' ' . $row->last_name ); ?></td>
							<td><?php echo esc_html( $row->email ); ?></td>
							<td><?php echo esc_html( $row->phone ); ?></td>
							<td><?php echo esc_html( $row->enquiring_as ); ?></td>
							<td><?php echo esc_html( $row->level_slug ); ?></td>
							<td><?php echo esc_html( $program_title ? $program_title : '#' . $row->program_id ); ?></td>
							<td><?php echo esc_html( $row->city . ', ' . $row->country ); ?></td>
							<td><?php echo esc_html( $row->created_at ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}
