<?php
/**
 * Image Content block class.
 *
 * @package WpExtender\Blocks\Blocks\ImageContent
 */

namespace WpExtender\Blocks\Blocks\ImageContent;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Image Content block.
 */
class ImageContentBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'image-content';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Image + Content', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Two-column layout with image and text. Choose image on left or right.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'imagePosition' => array(
				'type'    => 'string',
				'default' => 'left',
			),
			'verticalAlign' => array(
				'type'    => 'string',
				'default' => 'center',
			),
		);
	}
}
