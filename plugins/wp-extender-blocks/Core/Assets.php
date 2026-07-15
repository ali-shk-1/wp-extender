<?php
/**
 * Asset registration and enqueuing.
 *
 * @package WpExtender\Blocks\Core
 */

namespace WpExtender\Blocks\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Manages global plugin assets.
 */
class Assets {

	/**
	 * Initialize asset hooks.
	 */
	public static function init(): void {
		add_action( 'enqueue_block_assets', array( self::class, 'enqueue_global_styles' ) );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'enqueue_editor_assets' ) );
	}

	/**
	 * Enqueue global frontend and editor styles.
	 */
	public static function enqueue_global_styles(): void {
		$style_path = WPEXT_BLOCKS_DIR . 'build/global.css';

		if ( file_exists( $style_path ) ) {
			wp_enqueue_style(
				'wpext-blocks-global',
				WPEXT_BLOCKS_URL . 'build/global.css',
				array(),
				(string) filemtime( $style_path )
			);
		}
	}

	/**
	 * Enqueue shared editor scripts (controls, components).
	 */
	public static function enqueue_editor_assets(): void {
		$script_path = WPEXT_BLOCKS_DIR . 'build/editor.js';

		if ( file_exists( $script_path ) ) {
			wp_enqueue_script(
				'wpext-blocks-editor',
				WPEXT_BLOCKS_URL . 'build/editor.js',
				array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
				(string) filemtime( $script_path ),
				true
			);
		}
	}

	/**
	 * Get the URL for a block icon SVG.
	 *
	 * @param string $icon Icon slug.
	 * @return string
	 */
	public static function get_icon_url( string $icon ): string {
		return WPEXT_BLOCKS_URL . 'assets/icons/' . $icon . '.svg';
	}

	/**
	 * Get inline SVG icon markup.
	 *
	 * @param string $icon Icon slug.
	 * @return string
	 */
	public static function get_icon_svg( string $icon ): string {
		$file = WPEXT_BLOCKS_DIR . 'assets/icons/' . $icon . '.svg';

		if ( ! file_exists( $file ) ) {
			return '';
		}

		$svg = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		return $svg ? $svg : '';
	}
}
