<?php
/**
 * Audience Split block class.
 *
 * @package WpExtender\Blocks\Blocks\AudienceSplit
 */

namespace WpExtender\Blocks\Blocks\AudienceSplit;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Audience Split block.
 */
class AudienceSplitBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'audience-split';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Audience Split', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Two-column section with illustrations and audience labels.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'columns' => array(
				'type'    => 'array',
				'default' => array(),
				'items'   => array( 'type' => 'object' ),
			),
		);
	}
}
