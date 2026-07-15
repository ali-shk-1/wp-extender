<?php
/**
 * CTA block render template.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--cta';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-cta__inner">
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<h2 class="wpext-cta__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['description'] ) ) : ?>
			<p class="wpext-cta__description"><?php echo esc_html( $attributes['description'] ); ?></p>
		<?php endif; ?>

		<?php echo Helpers::render_button( $attributes['buttonText'] ?? '', $attributes['buttonUrl'] ?? '', 'wpext-btn wpext-btn--white' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
