<?php
/**
 * Featured Products block class.
 *
 * @package WpExtender\Blocks\Blocks\FeaturedProducts
 */

namespace WpExtender\Blocks\Blocks\FeaturedProducts;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Featured products grid block.
 */
class FeaturedProductsBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'featured-products';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Featured Products', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Product cards grid with adjustable columns per row.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'badge'       => array( 'type' => 'string', 'default' => 'OUR PRODUCTS' ),
			'columns'     => array( 'type' => 'number', 'default' => 3 ),
			'source'      => array( 'type' => 'string', 'default' => 'manual' ),
			'perPage'     => array( 'type' => 'number', 'default' => 6 ),
			'buttonLabel' => array( 'type' => 'string', 'default' => 'Explore Now' ),
			'items'       => array( 'type' => 'array', 'default' => array() ),
		);
	}
}
