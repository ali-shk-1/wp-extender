<?php
/**
 * CTA block class.
 *
 * @package WpExtender\Blocks\Blocks\CTA
 */

namespace WpExtender\Blocks\Blocks\CTA;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * CTA block.
 */
class CTABlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'cta';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'CTA', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Call-to-action banner with title, description and button.', 'wp-extender-blocks' );
	}
}
