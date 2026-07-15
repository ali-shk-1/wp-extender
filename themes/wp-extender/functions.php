<?php
/**
 * WP Extender — lightweight block theme.
 *
 * @package WP_Extender
 */

defined( 'ABSPATH' ) || exit;

define( 'WPEXT_VERSION', '3.0.0' );
define( 'WPEXT_DIR', get_stylesheet_directory() );
define( 'WPEXT_URI', get_stylesheet_directory_uri() );

if ( is_readable( WPEXT_DIR . '/inc/woocommerce.php' ) ) {
	require_once WPEXT_DIR . '/inc/woocommerce.php';
}

/**
 * Theme setup.
 */
function wpext_setup(): void {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'wp-extender' ),
			'footer'  => __( 'Footer Menu', 'wp-extender' ),
		)
	);
}
add_action( 'after_setup_theme', 'wpext_setup' );

/**
 * Enqueue theme stylesheet only (no external fonts).
 */
function wpext_enqueue_assets(): void {
	wp_enqueue_style(
		'wp-extender-style',
		WPEXT_URI . '/style.css',
		array(),
		WPEXT_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'wpext_enqueue_assets' );
