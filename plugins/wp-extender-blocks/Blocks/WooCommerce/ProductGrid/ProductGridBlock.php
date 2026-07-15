<?php
/**
 * Product Grid WooCommerce block.
 *
 * @package WpExtender\Blocks\Blocks\WooCommerce\ProductGrid
 */

namespace WpExtender\Blocks\Blocks\WooCommerce\ProductGrid;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Query and display WooCommerce products.
 */
class ProductGridBlock extends BaseBlock {

	/**
	 * @var string
	 */
	protected string $category = 'wpext-woocommerce';

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'product-grid';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Product Grid', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Display a grid of WooCommerce products.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'columns'    => array( 'type' => 'number', 'default' => 3 ),
			'perPage'    => array( 'type' => 'number', 'default' => 6 ),
			'orderby'    => array( 'type' => 'string', 'default' => 'date' ),
			'order'      => array( 'type' => 'string', 'default' => 'DESC' ),
			'category'   => array( 'type' => 'string', 'default' => '' ),
			'onSale'     => array( 'type' => 'boolean', 'default' => false ),
			'showPrice'  => array( 'type' => 'boolean', 'default' => true ),
			'showButton' => array( 'type' => 'boolean', 'default' => true ),
		);
	}
}
