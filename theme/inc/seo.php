<?php
/**
 * Basic SEO meta tags and structured data.
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the meta description for the current request.
 *
 * @return string
 */
function cwv_minimal_meta_description() {
	if ( is_singular() ) {
		$excerpt = get_the_excerpt();
		if ( is_string( $excerpt ) && '' !== trim( wp_strip_all_tags( $excerpt ) ) ) {
			return wp_strip_all_tags( $excerpt );
		}
	}

	return get_bloginfo( 'description' );
}

/**
 * Returns the canonical URL for the current view without reading raw request input.
 *
 * @return string
 */
function cwv_minimal_current_url() {
	if ( is_singular() ) {
		$url = get_permalink();
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	if ( is_front_page() ) {
		return home_url( '/' );
	}

	global $wp;
	$path = '';
	if ( isset( $wp->request ) && is_string( $wp->request ) ) {
		$path = $wp->request;
	}

	return home_url( user_trailingslashit( $path ) );
}

/**
 * Prints the description, Open Graph tags, and JSON-LD.
 *
 * @return void
 */
function cwv_minimal_seo_head() {
	$description = cwv_minimal_meta_description();
	$site_name   = get_bloginfo( 'name' );
	$url         = cwv_minimal_current_url();
	$image       = get_site_icon_url();

	echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
	echo '<meta property="og:type" content="website" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";

	$organization = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => $site_name,
		'url'         => home_url( '/' ),
		'description' => $description,
	);

	if ( is_string( $image ) && '' !== $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '" />' . "\n";
		$organization['logo'] = $image;
	}

	$data = array( $organization );

	if ( is_singular() ) {
		$data[] = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => __( 'Home', 'cwv-minimal' ),
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => single_post_title( '', false ),
					'item'     => get_permalink(),
				),
			),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'cwv_minimal_seo_head' );
