<?php
/**
 * Features block class.
 *
 * @package WpExtender\Blocks\Blocks\Features
 */

namespace WpExtender\Blocks\Blocks\Features;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Features block.
 */
class FeaturesBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'features';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Features', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Grid of feature items with icons, titles and descriptions.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'columns' => array( 'type' => 'number', 'default' => 3 ),
			'items'   => array(
				'type'    => 'array',
				'default' => array(),
				'items'   => array(
					'type' => 'object',
				),
			),
		);
	}
}
