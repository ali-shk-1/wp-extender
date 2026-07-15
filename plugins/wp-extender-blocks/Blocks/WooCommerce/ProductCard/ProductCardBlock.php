<?php
/**
 * Product Card WooCommerce block.
 *
 * @package WpExtender\Blocks\Blocks\WooCommerce\ProductCard
 */

namespace WpExtender\Blocks\Blocks\WooCommerce\ProductCard;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Single product highlight card.
 */
class ProductCardBlock extends BaseBlock {

	/**
	 * @var string
	 */
	protected string $category = 'wpext-woocommerce';

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'product-card';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Product Card', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Highlight a single WooCommerce product or custom product info.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'productId'   => array( 'type' => 'number', 'default' => 0 ),
			'showPrice'   => array( 'type' => 'boolean', 'default' => true ),
			'showRating'  => array( 'type' => 'boolean', 'default' => true ),
			'badge'       => array( 'type' => 'string', 'default' => '' ),
		);
	}
}
