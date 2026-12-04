<?php
/**
 * Theme footer template.
 *
 * @package University_Programs
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<footer class="site-footer">
	<div class="site-container site-footer__inner">
		<p class="site-footer__copy">
			&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
		</p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
