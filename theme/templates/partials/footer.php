<?php
/**
 * Site footer.
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>
<footer class="site-footer">
	<div class="container">
		<?php
		echo esc_html(
			sprintf(
				/* translators: 1: current year, 2: site name. */
				__( '© %1$s %2$s', 'cwv-minimal' ),
				wp_date( 'Y' ),
				get_bloginfo( 'name' )
			)
		);
		?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
