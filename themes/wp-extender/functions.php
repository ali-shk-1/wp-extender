<?php
/**
 * WP Extender — lightweight block theme.
 *
 * @package WP_Extender
 */

defined( 'ABSPATH' ) || exit;

define( 'WPEXT_VERSION', '3.0.0' );
define( 'WPEXT_DIR', get_stylesheet_directory() );
define( 'WPEXT_URI', get_stylesheet_directory_uri() );

if ( is_readable( WPEXT_DIR . '/inc/woocommerce.php' ) ) {
	require_once WPEXT_DIR . '/inc/woocommerce.php';
}

/**
 * Theme setup.
 */
function wpext_setup(): void {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'wp-extender' ),
			'footer'  => __( 'Footer Menu', 'wp-extender' ),
		)
	);
}
add_action( 'after_setup_theme', 'wpext_setup' );

/**
 * Enqueue theme stylesheet only (no external fonts).
 */
function wpext_enqueue_assets(): void {
	wp_enqueue_style(
		'wp-extender-style',
		WPEXT_URI . '/style.css',
		array(),
		WPEXT_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'wpext_enqueue_assets' );

// ─── Docs Clone Functions ─────────────────────────────────────────────────────

function docsclone_get_sidebar_map() {
    $file = get_template_directory() . '/sidebar-data.php';
    if ( file_exists( $file ) ) {
        return include $file;
    }
    return array();
}

function docsclone_get_all_slugs() {
    $map  = docsclone_get_sidebar_map();
    $flat = array();
    foreach ( $map as $section => $groups ) {
        foreach ( $groups as $key => $value ) {
            if ( is_array( $value ) ) {
                foreach ( $value as $slug => $title ) {
                    $flat[$slug] = $title;
                }
            } else {
                $flat[$key] = $value;
            }
        }
    }
    return $flat;
}

// CSS for docs layout
function docsclone_enqueue_docs_styles() {
    if ( is_page_template( 'template-docs.php' ) ) {
        wp_add_inline_style( 'global-styles', '
        .docs-layout { display: flex; gap: 0; min-height: 80vh; max-width: 100%; }
        .docs-sidebar { width: 280px; min-width: 280px; background: #111827; padding: 32px 20px; border-right: 1px solid #1f2937; }
        .sidebar-heading { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #6b7280; margin: 24px 0 8px; padding: 0 12px; }
        .sidebar-section:first-child .sidebar-heading { margin-top: 0; }
        .sidebar-group-title { font-size: 12px; font-weight: 600; color: #4b5563; padding: 4px 12px; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-link { display: block; padding: 7px 12px; color: #9ca3af; text-decoration: none; font-size: 14px; border-radius: 6px; margin: 2px 0; transition: all 0.15s; }
        .sidebar-link:hover { background: #1f2937; color: #fff; }
        .sidebar-link.active { background: #7c3aed20; color: #a78bfa; border-left: 3px solid #7c3aed; }
        .docs-content { flex: 1; padding: 48px 60px; color: #e5e7eb; }
        .docs-content h1 { font-size: 32px; font-weight: 800; color: #fff; margin-bottom: 16px; }
        .docs-content h2 { font-size: 22px; font-weight: 700; color: #fff; margin: 36px 0 12px; }
        .docs-content p { color: #9ca3af; line-height: 1.8; margin-bottom: 16px; }
        .docs-content ul { color: #9ca3af; padding-left: 24px; margin-bottom: 16px; line-height: 1.8; }
        .docs-content code { background: #1f2937; padding: 2px 8px; border-radius: 4px; font-size: 13px; color: #a78bfa; }
        .docs-content pre { background: #1f2937; padding: 20px; border-radius: 8px; overflow-x: auto; margin-bottom: 20px; }
        @media (max-width: 768px) { .docs-layout { flex-direction: column; } .docs-sidebar { width: 100%; } .docs-content { padding: 24px 20px; } }
        ' );
    }
}
add_action( 'wp_enqueue_scripts', 'docsclone_enqueue_docs_styles' );