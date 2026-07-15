<?php
/**
 * Container block render.
 *
 * @var array<string, mixed> $attributes
 * @var string               $content Inner blocks HTML.
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$max_width     = absint( $attributes['maxWidth'] ?? 1200 );
$wrapper_class = 'wpext-block wpext-block--container';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$inner_style   = sprintf( 'max-width:%dpx;margin:0 auto;', $max_width );
?>
<div class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-container__inner" style="<?php echo esc_attr( $inner_style ); ?>">
		<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>
