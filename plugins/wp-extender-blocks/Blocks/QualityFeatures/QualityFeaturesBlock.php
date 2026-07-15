<?php
/**
 * Quality Features block class.
 *
 * @package WpExtender\Blocks\Blocks\QualityFeatures
 */

namespace WpExtender\Blocks\Blocks\QualityFeatures;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Quality Features block.
 */
class QualityFeaturesBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'quality-features';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Quality Features', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Four-column feature cards with icons and two-line heading.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'titleLine1'  => array( 'type' => 'string', 'default' => 'The Home Of Quality' ),
			'titleLine2'  => array( 'type' => 'string', 'default' => 'WordPress Resources' ),
			'accentColor' => array( 'type' => 'string', 'default' => '#5b9fd4' ),
			'columns'     => array( 'type' => 'number', 'default' => 4 ),
			'items'       => array(
				'type'    => 'array',
				'default' => array(),
				'items'   => array( 'type' => 'object' ),
			),
		);
	}
}
