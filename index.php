<?php
/**
 * Fallback index template.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="site-container">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No content found.', 'university-programs' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
