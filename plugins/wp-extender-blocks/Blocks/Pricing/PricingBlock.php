<?php
/**
 * Pricing block class.
 *
 * @package WpExtender\Blocks\Blocks\Pricing
 */

namespace WpExtender\Blocks\Blocks\Pricing;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Pricing block.
 */
class PricingBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'pricing';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Pricing', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Two-column pricing cards linked to WooCommerce products by ID.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'footerNote' => array( 'type' => 'string', 'default' => '' ),
			'products'   => array(
				'type'    => 'array',
				'default' => array(),
				'items'   => array( 'type' => 'object' ),
			),
		);
	}
}
