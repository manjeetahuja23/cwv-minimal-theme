<?php
/**
 * Not found template.
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'templates/partials/header' );
?>
<section class="container page-content">
	<h1><?php esc_html_e( 'Page not found', 'cwv-minimal' ); ?></h1>
	<p><?php esc_html_e( 'That page does not exist. Use the menu to continue.', 'cwv-minimal' ); ?></p>
</section>
<?php
get_template_part( 'templates/partials/footer' );
