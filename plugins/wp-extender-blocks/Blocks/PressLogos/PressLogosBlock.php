<?php
/**
 * Press Logos block class.
 *
 * @package WpExtender\Blocks\Blocks\PressLogos
 */

namespace WpExtender\Blocks\Blocks\PressLogos;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Press Logos block.
 */
class PressLogosBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'press-logos';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Press Logos', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Two-column section with text and a hub of publication logos.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'centerImageUrl' => array( 'type' => 'string', 'default' => '' ),
			'centerImageId'  => array( 'type' => 'number', 'default' => 0 ),
			'centerImageAlt' => array( 'type' => 'string', 'default' => '' ),
			'logos'          => array(
				'type'    => 'array',
				'default' => array(),
				'items'   => array( 'type' => 'object' ),
			),
		);
	}
}
