<?php
/**
 * Dynamic Hero block class.
 *
 * @package WpExtender\Blocks\Blocks\DynamicHero
 */

namespace WpExtender\Blocks\Blocks\DynamicHero;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Dynamic Hero block.
 */
class DynamicHeroBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'dynamic-hero';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Dynamic Hero', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Dark two-column hero with highlighted title text and product screenshot.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'titleHighlight' => array( 'type' => 'string', 'default' => 'with no code' ),
			'accentColor'    => array( 'type' => 'string', 'default' => '#9d68f8' ),
		);
	}
}
