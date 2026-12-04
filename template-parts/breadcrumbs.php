<?php
/**
 * Dynamic breadcrumbs template part.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

$crumbs = university_programs_get_breadcrumbs();
if ( count( $crumbs ) < 2 ) {
	return;
}
?>
<nav class="up-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'university-programs' ); ?>">
	<ol class="up-breadcrumbs__list">
		<?php foreach ( $crumbs as $index => $crumb ) : ?>
			<li class="up-breadcrumbs__item">
				<?php if ( ! empty( $crumb['url'] ) ) : ?>
					<a
						class="up-breadcrumbs__link"
						href="<?php echo esc_url( $crumb['url'] ); ?>"
						<?php echo program_track_attr( 'link', 'breadcrumb-' . $crumb['label'], 'breadcrumbs', 'componentLink' ); ?>
					>
						<?php echo esc_html( $crumb['label'] ); ?>
					</a>
					<span class="up-breadcrumbs__sep" aria-hidden="true">/</span>
				<?php else : ?>
					<span class="up-breadcrumbs__current" aria-current="page">
						<?php echo esc_html( $crumb['label'] ); ?>
					</span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
