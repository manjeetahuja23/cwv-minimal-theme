<?php
/**
 * Theme setup and asset loading.
 *
 * @package CWV_Minimal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CWV_MINIMAL_VERSION', '1.0.1' );

/**
 * Registers theme supports and the primary navigation menu.
 *
 * @return void
 */
function cwv_minimal_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'cwv-minimal' ),
		)
	);
}
add_action( 'after_setup_theme', 'cwv_minimal_setup' );

/**
 * Enqueues the theme styles.
 *
 * @return void
 */
function cwv_minimal_enqueue_assets() {
	wp_enqueue_style(
		'cwv-style',
		get_stylesheet_uri(),
		array(),
		CWV_MINIMAL_VERSION
	);

	wp_enqueue_style(
		'cwv-main',
		get_stylesheet_directory_uri() . '/assets/css/main.css',
		array( 'cwv-style' ),
		CWV_MINIMAL_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'cwv_minimal_enqueue_assets' );

/**
 * Lazy-loads attachment images that are not marked fetchpriority high.
 *
 * @param array $attr Image attributes.
 * @return array
 */
function cwv_minimal_lazy_attachment_images( $attr ) {
	$priority = '';
	if ( isset( $attr['fetchpriority'] ) ) {
		$priority = $attr['fetchpriority'];
	}

	if ( empty( $attr['loading'] ) && 'high' !== $priority ) {
		$attr['loading'] = 'lazy';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'cwv_minimal_lazy_attachment_images' );

/**
 * Prints the primary menu list when no menu is assigned.
 *
 * @return void
 */
function cwv_minimal_fallback_menu() {
	echo '<ul id="primary-menu" class="menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'cwv-minimal' ) . '</a></li>';
	wp_list_pages(
		array(
			'title_li' => '',
		)
	);
	echo '</ul>';
}

require_once get_template_directory() . '/inc/seo.php';
