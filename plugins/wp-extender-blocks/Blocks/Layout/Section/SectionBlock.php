<?php
/**
 * Section layout block.
 *
 * @package WpExtender\Blocks\Blocks\Layout\Section
 */

namespace WpExtender\Blocks\Blocks\Layout\Section;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Full-width section wrapper with InnerBlocks.
 */
class SectionBlock extends BaseBlock {

	/**
	 * @var string
	 */
	protected string $category = 'wpext-layout';

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'section';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Section', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Full-width layout section. Drop any blocks inside.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'tagName' => array( 'type' => 'string', 'default' => 'section' ),
		);
	}
}
