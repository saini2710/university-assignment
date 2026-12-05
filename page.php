<?php
/**
 * Standard WordPress page template.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<section class="up-page-banner">
		<div class="site-container">
			<?php get_template_part( 'template-parts/breadcrumbs' ); ?>
			<div class="up-page-banner__heading">
				<h1><?php the_title(); ?></h1>
				<span class="up-page-banner__rule" aria-hidden="true"></span>
			</div>
		</div>
	</section>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'up-standard-page' ); ?>>
		<div class="site-container up-standard-page__inner">
			<div class="up-standard-page__content">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
