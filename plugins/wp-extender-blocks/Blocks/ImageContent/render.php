<?php
/**
 * Image Content block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$position    = in_array( $attributes['imagePosition'] ?? '', array( 'left', 'right' ), true ) ? $attributes['imagePosition'] : 'left';
$v_align     = in_array( $attributes['verticalAlign'] ?? '', array( 'top', 'center', 'bottom' ), true ) ? $attributes['verticalAlign'] : 'center';
$wrapper_cls = sprintf(
	'wpext-block wpext-block--image-content wpext-image-content--image-%s wpext-image-content--align-%s',
	sanitize_html_class( $position ),
	sanitize_html_class( $v_align )
);
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
?>
<section class="<?php echo esc_attr( $wrapper_cls ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-image-content__inner">
		<?php if ( 'left' === $position ) : ?>
			<div class="wpext-image-content__media">
				<?php if ( ! empty( $attributes['imageUrl'] ) ) : ?>
					<img src="<?php echo esc_url( $attributes['imageUrl'] ); ?>" alt="<?php echo esc_attr( $attributes['imageAlt'] ?? '' ); ?>" class="wpext-image-content__image" loading="lazy" />
				<?php endif; ?>
			</div>
			<div class="wpext-image-content__content">
				<?php if ( ! empty( $attributes['subtitle'] ) ) : ?>
					<p class="wpext-image-content__subtitle"><?php echo esc_html( $attributes['subtitle'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['title'] ) ) : ?>
					<h2 class="wpext-image-content__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['description'] ) ) : ?>
					<p class="wpext-image-content__description"><?php echo esc_html( $attributes['description'] ); ?></p>
				<?php endif; ?>
				<div class="wpext-image-content__actions">
					<?php echo Helpers::render_button( $attributes['buttonText'] ?? '', $attributes['buttonUrl'] ?? '', 'wpext-btn wpext-btn--primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo Helpers::render_button( $attributes['buttonTextSecondary'] ?? '', $attributes['buttonUrlSecondary'] ?? '', 'wpext-btn wpext-btn--secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
		<?php else : ?>
			<div class="wpext-image-content__content">
				<?php if ( ! empty( $attributes['subtitle'] ) ) : ?>
					<p class="wpext-image-content__subtitle"><?php echo esc_html( $attributes['subtitle'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['title'] ) ) : ?>
					<h2 class="wpext-image-content__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['description'] ) ) : ?>
					<p class="wpext-image-content__description"><?php echo esc_html( $attributes['description'] ); ?></p>
				<?php endif; ?>
				<div class="wpext-image-content__actions">
					<?php echo Helpers::render_button( $attributes['buttonText'] ?? '', $attributes['buttonUrl'] ?? '', 'wpext-btn wpext-btn--primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php echo Helpers::render_button( $attributes['buttonTextSecondary'] ?? '', $attributes['buttonUrlSecondary'] ?? '', 'wpext-btn wpext-btn--secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			</div>
			<div class="wpext-image-content__media">
				<?php if ( ! empty( $attributes['imageUrl'] ) ) : ?>
					<img src="<?php echo esc_url( $attributes['imageUrl'] ); ?>" alt="<?php echo esc_attr( $attributes['imageAlt'] ?? '' ); ?>" class="wpext-image-content__image" loading="lazy" />
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
