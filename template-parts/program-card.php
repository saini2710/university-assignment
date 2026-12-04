<?php
/**
 * Reusable Program Card component.
 *
 * Displays only: Image, Program name (title), Academic year (meta), Duration (meta).
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$post_id = ! empty( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$section = ! empty( $args['section'] ) ? $args['section'] : 'programme-listing';
$card    = university_programs_get_card_data( $post_id );

if ( empty( $card['url'] ) ) {
	return;
}
?>
<article class="up-program-card">
	<a
		class="up-program-card__link"
		href="<?php echo esc_url( $card['url'] ); ?>"
		<?php echo program_track_attr( 'link', $card['slug'], $section, 'componentCard' ); ?>
	>
		<div class="up-program-card__media">
			<img
				class="up-program-card__image"
				src="<?php echo esc_url( $card['imageUrl'] ); ?>"
				alt="<?php echo esc_attr( $card['imageAlt'] ); ?>"
				loading="lazy"
			/>
		</div>
		<div class="up-program-card__body">
			<h3 class="up-program-card__title">
				<?php echo esc_html( $card['title'] ); ?>
			</h3>
			<div class="up-program-card__rule" aria-hidden="true"></div>
			<dl class="up-program-card__meta">
				<div class="up-program-card__meta-item">
					<dt><?php esc_html_e( 'Academic Year', 'university-programs' ); ?></dt>
					<dd><?php echo esc_html( $card['academicYear'] ? $card['academicYear'] : __( 'TBA', 'university-programs' ) ); ?></dd>
				</div>
				<div class="up-program-card__meta-item">
					<dt><?php esc_html_e( 'Duration', 'university-programs' ); ?></dt>
					<dd><?php echo esc_html( $card['duration'] ? $card['duration'] : __( 'TBA', 'university-programs' ) ); ?></dd>
				</div>
			</dl>
		</div>
	</a>
</article>
