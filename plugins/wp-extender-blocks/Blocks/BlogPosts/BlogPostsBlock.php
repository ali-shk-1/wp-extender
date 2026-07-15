<?php
/**
 * Blog Posts block class.
 *
 * @package WpExtender\Blocks\Blocks\BlogPosts
 */

namespace WpExtender\Blocks\Blocks\BlogPosts;

use WpExtender\Blocks\Core\BaseBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Latest blog posts grid block.
 */
class BlogPostsBlock extends BaseBlock {

	/**
	 * {@inheritdoc}
	 */
	public function get_slug(): string {
		return 'blog-posts';
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_title(): string {
		return __( 'Blog Posts', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	public function get_description(): string {
		return __( 'Latest blog posts grid with badge, see-all link and cards.', 'wp-extender-blocks' );
	}

	/**
	 * {@inheritdoc}
	 */
	protected function get_block_attributes(): array {
		return array(
			'badge'        => array( 'type' => 'string', 'default' => 'OUR BLOGS' ),
			'seeAllText'   => array( 'type' => 'string', 'default' => 'See All Blogs' ),
			'seeAllUrl'    => array( 'type' => 'string', 'default' => '/blog' ),
			'readMoreText' => array( 'type' => 'string', 'default' => 'Read More' ),
			'columns'      => array( 'type' => 'number', 'default' => 3 ),
			'perPage'      => array( 'type' => 'number', 'default' => 3 ),
			'category'     => array( 'type' => 'string', 'default' => '' ),
		);
	}
}
