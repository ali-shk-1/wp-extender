<?php
/**
 * Block registration manager.
 *
 * @package WpExtender\Blocks\Core
 */

namespace WpExtender\Blocks\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Discovers and registers block classes.
 */
class BlockManager {

	/**
	 * Registered block class names.
	 *
	 * @var array<int, class-string<BaseBlock>>
	 */
	private static array $blocks = array();

	/**
	 * Initialize block category registration.
	 */
	public static function init(): void {
		add_filter( 'block_categories_all', array( self::class, 'register_category' ), 10, 2 );
	}

	/**
	 * Register a block class.
	 *
	 * @param class-string<BaseBlock> $block_class Block class name.
	 */
	public static function register( string $block_class ): void {
		if ( ! is_subclass_of( $block_class, BaseBlock::class ) ) {
			return;
		}

		/** @var BaseBlock $block */
		$block = new $block_class();
		$block->register();

		self::$blocks[] = $block_class;
	}

	/**
	 * Get all registered block classes.
	 *
	 * @return array<int, class-string<BaseBlock>>
	 */
	public static function get_blocks(): array {
		return self::$blocks;
	}

	/**
	 * Register the WP Extender block category.
	 *
	 * @param array<int, array<string, mixed>> $categories Existing categories.
	 * @param \WP_Block_Editor_Context         $context    Editor context.
	 * @return array<int, array<string, mixed>>
	 */
	public static function register_category( array $categories, $context ): array { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		$wpext_categories = array(
			array(
				'slug'  => 'wpext-layout',
				'title' => __( 'WP Extender Layout', 'wp-extender-blocks' ),
				'icon'  => null,
			),
			array(
				'slug'  => 'wpext-woocommerce',
				'title' => __( 'WP Extender WooCommerce', 'wp-extender-blocks' ),
				'icon'  => null,
			),
			array(
				'slug'  => 'wpext',
				'title' => __( 'WP Extender', 'wp-extender-blocks' ),
				'icon'  => null,
			),
		);

		return array_merge( $wpext_categories, $categories );
	}
}
