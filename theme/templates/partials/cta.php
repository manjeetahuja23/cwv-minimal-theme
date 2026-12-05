<?php
/**
 * Call to action.
 *
 * The link expects a published page with the slug "contact".
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="cta" aria-labelledby="cta-title">
	<div class="container">
		<h2 id="cta-title"><?php esc_html_e( 'Ready to optimize your experience?', 'cwv-minimal' ); ?></h2>
		<p><?php esc_html_e( 'Start building with a theme that puts speed and usability first.', 'cwv-minimal' ); ?></p>
		<a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get Started', 'cwv-minimal' ); ?></a>
	</div>
</section>
