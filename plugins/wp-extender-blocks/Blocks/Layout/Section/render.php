<?php
/**
 * Section block render.
 *
 * @var array<string, mixed> $attributes
 * @var string               $content Inner blocks HTML.
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$allowed_tags  = array( 'section', 'div', 'article' );
$tag           = in_array( $attributes['tagName'] ?? 'section', $allowed_tags, true )
	? $attributes['tagName']
	: 'section';
$wrapper_class = 'wpext-block wpext-block--section alignfull';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );

printf(
	'<%1$s class="%2$s" style="%3$s"><div class="wpext-section__inner">%4$s</div></%1$s>',
	$tag, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whitelisted tag.
	esc_attr( $wrapper_class ),
	esc_attr( $wrapper_style ),
	$content // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
);
