<?php
/**
 * Base block class — all blocks inherit from this.
 *
 * @package WpExtender\Blocks\Core
 */

namespace WpExtender\Blocks\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Abstract base block providing shared registration and rendering.
 */
abstract class BaseBlock {

	/**
	 * Block namespace prefix.
	 */
	protected const NAMESPACE = 'wpext';

	/**
	 * Block category slug.
	 */
	protected string $category = 'wpext';

	/**
	 * Block supports configuration.
	 *
	 * @var array<string, mixed>
	 */
	protected array $supports = array(
		'align'  => array( 'wide', 'full' ),
		'anchor' => true,
		'html'   => false,
	);

	/**
	 * Get the block slug (e.g. hero, plugin-card).
	 */
	abstract public function get_slug(): string;

	/**
	 * Get the block title.
	 */
	abstract public function get_title(): string;

	/**
	 * Get the block description.
	 */
	public function get_description(): string {
		return '';
	}

	/**
	 * Get the block icon name (maps to assets/icons/).
	 */
	public function get_icon(): string {
		return $this->get_slug();
	}

	/**
	 * Get block-specific attributes merged with defaults.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public function get_attributes(): array {
		return array_merge( self::get_default_attributes(), $this->get_block_attributes() );
	}

	/**
	 * Block-specific attributes override.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	protected function get_block_attributes(): array {
		return array();
	}

	/**
	 * Standard attributes shared by every block.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_default_attributes(): array {
		return array(
			'title'            => array( 'type' => 'string', 'default' => '' ),
			'subtitle'         => array( 'type' => 'string', 'default' => '' ),
			'description'      => array( 'type' => 'string', 'default' => '' ),
			'buttonText'       => array( 'type' => 'string', 'default' => '' ),
			'buttonUrl'        => array( 'type' => 'string', 'default' => '' ),
			'buttonTextSecondary' => array( 'type' => 'string', 'default' => '' ),
			'buttonUrlSecondary'  => array( 'type' => 'string', 'default' => '' ),
			'imageUrl'         => array( 'type' => 'string', 'default' => '' ),
			'imageId'          => array( 'type' => 'number', 'default' => 0 ),
			'imageAlt'         => array( 'type' => 'string', 'default' => '' ),
			'backgroundImageUrl' => array( 'type' => 'string', 'default' => '' ),
			'icon'             => array( 'type' => 'string', 'default' => '' ),
			'backgroundColor'  => array( 'type' => 'string', 'default' => '' ),
			'textColor'        => array( 'type' => 'string', 'default' => '' ),
			'padding'          => array(
				'type'    => 'object',
				'default' => array(
					'top'    => '60',
					'right'  => '24',
					'bottom' => '60',
					'left'   => '24',
				),
			),
			'margin'           => array(
				'type'    => 'object',
				'default' => array(
					'top'    => '0',
					'right'  => '0',
					'bottom' => '0',
					'left'   => '0',
				),
			),
			'borderRadius'     => array( 'type' => 'string', 'default' => '0' ),
			'width'            => array( 'type' => 'string', 'default' => 'full' ),
			'align'            => array( 'type' => 'string', 'default' => 'center' ),
			'animation'        => array( 'type' => 'string', 'default' => '' ),
		);
	}

	/**
	 * Get the full block name.
	 */
	public function get_block_name(): string {
		return self::NAMESPACE . '/' . $this->get_slug();
	}

	/**
	 * Get the filesystem path to this block's directory.
	 */
	public function get_block_path(): string {
		$reflection = new \ReflectionClass( $this );
		return dirname( $reflection->getFileName() );
	}

	/**
	 * Register the block with WordPress.
	 */
	public function register(): void {
		$block_path = $this->get_block_path();
		$args       = $this->get_registration_args();

		if ( file_exists( $block_path . '/block.json' ) ) {
			register_block_type( $block_path, $args );
		}
	}

	/**
	 * Get additional registration arguments.
	 *
	 * @return array<string, mixed>
	 */
	protected function get_registration_args(): array {
		return array(
			'render_callback' => array( $this, 'render' ),
		);
	}

	/**
	 * Render callback for dynamic blocks.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @param string               $content    Block inner content.
	 * @param \WP_Block            $block      Block instance.
	 * @return string
	 */
	public function render( array $attributes, string $content, \WP_Block $block ): string {
		$render_file = $this->get_block_path() . '/render.php';

		if ( ! file_exists( $render_file ) ) {
			return '';
		}

		$attributes = Helpers::parse_attributes( $attributes, $this->get_attributes() );

		ob_start();
		include $render_file;
		return (string) ob_get_clean();
	}

	/**
	 * Get inline styles from common attributes.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @return string
	 */
	protected function get_wrapper_styles( array $attributes ): string {
		return Helpers::build_wrapper_styles( $attributes );
	}

	/**
	 * Get wrapper CSS classes.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @return string
	 */
	protected function get_wrapper_classes( array $attributes ): string {
		$classes = array(
			'wpext-block',
			'wpext-block--' . $this->get_slug(),
		);

		if ( ! empty( $attributes['animation'] ) ) {
			$classes[] = 'wpext-animate--' . sanitize_html_class( $attributes['animation'] );
		}

		if ( ! empty( $attributes['align'] ) ) {
			$classes[] = 'wpext-align--' . sanitize_html_class( $attributes['align'] );
		}

		return implode( ' ', $classes );
	}
}
