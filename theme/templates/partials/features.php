<?php
/**
 * Front page feature list.
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cwv_minimal_features = array(
	__( 'Semantic templates keep content accessible.', 'cwv-minimal' ),
	__( 'The hero image is requested immediately, with width, height, and high fetch priority.', 'cwv-minimal' ),
	__( 'Navigation is in the page, so it does not depend on JavaScript.', 'cwv-minimal' ),
);
?>
<section class="features" aria-labelledby="features-title">
	<div class="container">
		<h2 id="features-title"><?php esc_html_e( 'Built for performance', 'cwv-minimal' ); ?></h2>
		<ul class="grid" role="list">
			<?php foreach ( $cwv_minimal_features as $cwv_minimal_feature ) : ?>
				<li class="feature-item">
					<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
						<path fill="currentColor" d="M20 6L9 17l-5-5 1.4-1.4L9 14.2 18.6 4.6z" />
					</svg>
					<p><?php echo esc_html( $cwv_minimal_feature ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
