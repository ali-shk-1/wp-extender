<?php
/**
 * Container layout block.
 *
 * @package WpExtender\Blocks\Blocks\Layout\Container
 */

namespace WpExtender\Blocks\Blocks\Layout\Container;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Constrained-width container with InnerBlocks.
 */
class ContainerBlock extends BaseBlock {

	/**
	 * @var string
	 */
	protected string $category = 'wpext-layout';

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'container';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Container', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Centered content container with max-width control.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'maxWidth' => array( 'type' => 'string', 'default' => '1200' ),
		);
	}
}
