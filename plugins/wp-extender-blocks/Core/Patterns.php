<?php
/**
 * Block patterns for quick page assembly.
 *
 * @package WpExtender\Blocks
 */

namespace WpExtender\Blocks\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Register block patterns.
 */
class Patterns {

	/**
	 * Initialize patterns.
	 */
	public static function init(): void {
		add_action( 'init', array( self::class, 'register' ) );
	}

	/**
	 * Register all patterns.
	 */
	public static function register(): void {
		if ( ! function_exists( 'register_block_pattern' ) ) {
			return;
		}

		register_block_pattern_category(
			'wpext',
			array( 'label' => __( 'WP Extender', 'wp-extender-blocks' ) )
		);

		register_block_pattern(
			'wpext/homepage',
			array(
				'title'       => __( 'Homepage', 'wp-extender-blocks' ),
				'description' => __( 'Full homepage layout inspired by product ecosystem sites.', 'wp-extender-blocks' ),
				'categories'  => array( 'wpext' ),
				'content'     => self::get_homepage_content(),
			)
		);

		register_block_pattern(
			'wpext/plugins-showcase',
			array(
				'title'       => __( 'Plugins Showcase', 'wp-extender-blocks' ),
				'description' => __( 'Grid of plugin cards.', 'wp-extender-blocks' ),
				'categories'  => array( 'wpext' ),
				'content'     => self::get_plugins_content(),
			)
		);

		register_block_pattern(
			'wpext/shop-page',
			array(
				'title'       => __( 'Shop Page', 'wp-extender-blocks' ),
				'description' => __( 'Product grid layout for WooCommerce.', 'wp-extender-blocks' ),
				'categories'  => array( 'wpext' ),
				'content'     => self::get_shop_content(),
			)
		);
	}

	/**
	 * Homepage pattern content.
	 *
	 * @return string
	 */
	private static function get_homepage_content(): string {
		return '<!-- wp:wpext/hero-2 /-->

<!-- wp:wpext/featured-products {"columns":3} /-->

<!-- wp:wpext/blog-posts {"columns":3,"perPage":3} /-->

<!-- wp:wpext/cta {"title":"Let\u0027s Build the Future Together","description":"If you care about thoughtful design, performance, and empowering others — you\u0027ll feel right at home.","buttonText":"Get Started","buttonUrl":"/contact","backgroundColor":"#7c5cfc","textColor":"#ffffff"} /-->';
	}

	/**
	 * Plugins showcase pattern content.
	 *
	 * @return string
	 */
	private static function get_plugins_content(): string {
		return '<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Our Plugins</h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:wpext/plugin-card {"pluginName":"WP Extender Pro","description":"Extend WordPress with powerful tools designed to work seamlessly together.","version":"1.0.0","category":"Productivity","price":"Free"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:wpext/plugin-card {"pluginName":"WP Extender Commerce","description":"Sell products and services without stitching together disconnected tools.","version":"2.1.0","category":"eCommerce","price":"$49"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:wpext/plugin-card {"pluginName":"WP Extender Forms","description":"Capture leads with beautiful forms that connect to your workflow.","version":"1.5.0","category":"Marketing","price":"Free"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->';
	}

	/**
	 * Shop page pattern content.
	 *
	 * @return string
	 */
	private static function get_shop_content(): string {
		return '<!-- wp:wpext/section -->
<!-- wp:wpext/container -->
<!-- wp:wpext/product-grid {"title":"Shop Our Products","description":"Products and services built to work together.","columns":3,"perPage":6} /-->
<!-- /wp:wpext/container -->
<!-- /wp:wpext/section -->';
	}
}
