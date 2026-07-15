<?php
/**
 * Plugin Name:       WP Extender Blocks
 * Plugin URI:        https://wpextender.com
 * Description:       Custom Gutenberg block library and framework for the WP Extender website.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            WP Extender
 * Author URI:        https://wpextender.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-extender-blocks
 * Domain Path:       /languages
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

define( 'WPEXT_BLOCKS_VERSION', '1.0.0' );
define( 'WPEXT_BLOCKS_FILE', __FILE__ );
define( 'WPEXT_BLOCKS_DIR', plugin_dir_path( __FILE__ ) );
define( 'WPEXT_BLOCKS_URL', plugin_dir_url( __FILE__ ) );

/**
 * PSR-4 style autoloader for plugin classes.
 *
 * @param string $class Class name.
 */
function wpext_blocks_autoload( string $class ): void {
	$prefix   = 'WpExtender\\Blocks\\';
	$base_dir = WPEXT_BLOCKS_DIR;

	if ( 0 !== strpos( $class, $prefix ) ) {
		return;
	}

	$relative = substr( $class, strlen( $prefix ) );
	$file     = $base_dir . str_replace( '\\', '/', $relative ) . '.php';

	if ( file_exists( $file ) ) {
		require $file;
	}
}

spl_autoload_register( 'wpext_blocks_autoload' );

/**
 * Initialize the plugin.
 */
function wpext_blocks_init(): void {
	load_plugin_textdomain( 'wp-extender-blocks', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	WpExtender\Blocks\Core\Register::init();
}
add_action( 'plugins_loaded', 'wpext_blocks_init' );

/**
 * Activation hook.
 */
function wpext_blocks_activate(): void {
	// Ensure block category and assets are ready on next request.
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'wpext_blocks_activate' );
