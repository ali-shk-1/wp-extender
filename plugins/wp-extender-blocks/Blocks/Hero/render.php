<?php
/**
 * Hero block render template.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--hero wpext-align--' . esc_attr( $attributes['align'] ?? 'center' );
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-hero__inner">
		<div class="wpext-hero__content">
			<?php if ( ! empty( $attributes['badge'] ) ) : ?>
				<span class="wpext-hero__badge"><?php echo esc_html( $attributes['badge'] ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $attributes['subtitle'] ) ) : ?>
				<p class="wpext-hero__subtitle"><?php echo esc_html( $attributes['subtitle'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h1 class="wpext-hero__title"><?php echo esc_html( $attributes['title'] ); ?></h1>
			<?php endif; ?>

			<?php if ( ! empty( $attributes['description'] ) ) : ?>
				<p class="wpext-hero__description"><?php echo esc_html( $attributes['description'] ); ?></p>
			<?php endif; ?>

			<div class="wpext-hero__actions">
				<?php echo Helpers::render_button( $attributes['buttonText'] ?? '', $attributes['buttonUrl'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo Helpers::render_button( $attributes['buttonTextSecondary'] ?? '', $attributes['buttonUrlSecondary'] ?? '', 'wpext-btn wpext-btn--secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<?php if ( ! empty( $attributes['imageUrl'] ) ) : ?>
			<div class="wpext-hero__media">
				<img
					src="<?php echo esc_url( $attributes['imageUrl'] ); ?>"
					alt="<?php echo esc_attr( $attributes['imageAlt'] ?? '' ); ?>"
					class="wpext-hero__image"
					loading="lazy"
				/>
			</div>
		<?php endif; ?>
	</div>
</section>
