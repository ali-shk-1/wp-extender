<?php
/**
 * Shared helper utilities.
 *
 * @package WpExtender\Blocks\Core
 */

namespace WpExtender\Blocks\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Helper functions used across blocks.
 */
class Helpers {

	/**
	 * Parse and merge attributes with defaults.
	 *
	 * @param array<string, mixed> $attributes       Provided attributes.
	 * @param array<string, array<string, mixed>> $schema Attribute schema.
	 * @return array<string, mixed>
	 */
	public static function parse_attributes( array $attributes, array $schema ): array {
		$parsed = array();

		foreach ( $schema as $key => $config ) {
			if ( isset( $attributes[ $key ] ) ) {
				$parsed[ $key ] = $attributes[ $key ];
			} elseif ( isset( $config['default'] ) ) {
				$parsed[ $key ] = $config['default'];
			} else {
				$parsed[ $key ] = null;
			}
		}

		return $parsed;
	}

	/**
	 * Build inline CSS from common spacing/color attributes.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @return string
	 */
	public static function build_wrapper_styles( array $attributes ): string {
		$styles = array();

		if ( ! empty( $attributes['backgroundColor'] ) ) {
			$styles[] = 'background-color:' . esc_attr( $attributes['backgroundColor'] );
		}

		if ( ! empty( $attributes['textColor'] ) ) {
			$styles[] = 'color:' . esc_attr( $attributes['textColor'] );
		}

		if ( ! empty( $attributes['backgroundImageUrl'] ) ) {
			$styles[] = 'background-image:url(' . esc_url( $attributes['backgroundImageUrl'] ) . ')';
			$styles[] = 'background-size:cover';
			$styles[] = 'background-position:center';
		}

		if ( ! empty( $attributes['padding'] ) && is_array( $attributes['padding'] ) ) {
			$padding = $attributes['padding'];
			$styles[] = sprintf(
				'padding:%spx %spx %spx %spx',
				esc_attr( (string) ( $padding['top'] ?? '0' ) ),
				esc_attr( (string) ( $padding['right'] ?? '0' ) ),
				esc_attr( (string) ( $padding['bottom'] ?? '0' ) ),
				esc_attr( (string) ( $padding['left'] ?? '0' ) )
			);
		}

		if ( ! empty( $attributes['margin'] ) && is_array( $attributes['margin'] ) ) {
			$margin = $attributes['margin'];
			$styles[] = sprintf(
				'margin:%spx %spx %spx %spx',
				esc_attr( (string) ( $margin['top'] ?? '0' ) ),
				esc_attr( (string) ( $margin['right'] ?? '0' ) ),
				esc_attr( (string) ( $margin['bottom'] ?? '0' ) ),
				esc_attr( (string) ( $margin['left'] ?? '0' ) )
			);
		}

		if ( ! empty( $attributes['borderRadius'] ) ) {
			$styles[] = 'border-radius:' . esc_attr( $attributes['borderRadius'] ) . 'px';
		}

		return implode( ';', $styles );
	}

	/**
	 * Render a button link.
	 *
	 * @param string $text Button text.
	 * @param string $url  Button URL.
	 * @param string $class Additional CSS class.
	 * @return string
	 */
	public static function render_button( string $text, string $url, string $class = 'wpext-btn wpext-btn--primary' ): string {
		if ( empty( $text ) || empty( $url ) ) {
			return '';
		}

		return sprintf(
			'<a href="%s" class="%s">%s</a>',
			esc_url( $url ),
			esc_attr( $class ),
			esc_html( $text )
		);
	}

	/**
	 * Sanitize and render rich text (limited HTML).
	 *
	 * @param string $content Content.
	 * @return string
	 */
	public static function render_rich_text( string $content ): string {
		if ( empty( $content ) ) {
			return '';
		}

		return wp_kses_post( $content );
	}

	/**
	 * Get block.json icon property value.
	 *
	 * @param string $icon Icon slug.
	 * @return string
	 */
	public static function get_block_icon( string $icon ): string {
		return 'wpext-icon-' . $icon;
	}
}
