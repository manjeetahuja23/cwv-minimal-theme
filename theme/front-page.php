<?php
/**
 * Front page template.
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part( 'templates/partials/header' );
get_template_part( 'templates/partials/hero' );
get_template_part( 'templates/partials/features' );
get_template_part( 'templates/partials/cta' );
get_template_part( 'templates/partials/footer' );
