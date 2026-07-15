<?php
/**
 * Hero block class.
 *
 * @package WpExtender\Blocks\Blocks\Hero
 */

namespace WpExtender\Blocks\Blocks\Hero;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Hero block.
 */
class HeroBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'hero';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Hero', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Large hero section with title, description, buttons and image.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'badge' => array( 'type' => 'string', 'default' => '' ),
		);
	}
}
