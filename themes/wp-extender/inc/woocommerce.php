<?php
/**
 * WooCommerce compatibility.
 *
 * @package WP_Extender
 */

defined( 'ABSPATH' ) || exit;

/**
 * Declare WooCommerce theme support.
 */
function wpext_woocommerce_setup(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 400,
			'single_image_width'    => 600,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 1,
				'max_columns'     => 4,
			),
		)
	);

	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'wpext_woocommerce_setup' );

/**
 * Remove default WooCommerce wrappers (block theme handles layout).
 */
function wpext_woocommerce_remove_wrappers(): void {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
}
add_action( 'wp', 'wpext_woocommerce_remove_wrappers' );

/**
 * Create WooCommerce pages if missing after theme activation.
 */
function wpext_woocommerce_pages(): void {
	if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Install' ) ) {
		return;
	}

	WC_Install::create_pages();
}
add_action( 'after_switch_theme', 'wpext_woocommerce_pages' );
