<?php
/**
 * Plugin Card block class.
 *
 * @package WpExtender\Blocks\Blocks\PluginCard
 */

namespace WpExtender\Blocks\Blocks\PluginCard;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Plugin Card block.
 */
class PluginCardBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'plugin-card';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Plugin Card', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Card showcasing a WordPress plugin with icon, version and download link.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'pluginName'    => array( 'type' => 'string', 'default' => '' ),
			'version'       => array( 'type' => 'string', 'default' => '' ),
			'category'      => array( 'type' => 'string', 'default' => '' ),
			'downloadUrl'   => array( 'type' => 'string', 'default' => '' ),
			'price'         => array( 'type' => 'string', 'default' => '' ),
			'rating'        => array( 'type' => 'number', 'default' => 5 ),
		);
	}
}
