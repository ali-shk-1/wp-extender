<?php
/**
 * Hero 2 block class.
 *
 * @package WpExtender\Blocks\Blocks\Hero2
 */

namespace WpExtender\Blocks\Blocks\Hero2;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Hero 2 block with orbit tags and dual CTAs.
 */
class Hero2Block extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'hero-2';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Hero 2', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Two-column hero with orbit product tags and dual call-to-action buttons.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'centerImageUrl' => array( 'type' => 'string', 'default' => '' ),
			'centerImageId'  => array( 'type' => 'number', 'default' => 0 ),
			'centerLabel'    => array( 'type' => 'string', 'default' => 'WP Extender' ),
			'orbitItems'     => array(
				'type'    => 'array',
				'default' => array(),
			),
		);
	}
}
