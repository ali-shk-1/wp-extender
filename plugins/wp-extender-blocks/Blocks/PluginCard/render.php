<?php
/**
 * Plugin Card block render template.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--plugin-card';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$name          = $attributes['pluginName'] ?? $attributes['title'] ?? '';
$rating        = max( 0, min( 5, (int) ( $attributes['rating'] ?? 5 ) ) );
?>
<article class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-plugin-card__inner">
		<?php if ( ! empty( $attributes['imageUrl'] ) ) : ?>
			<div class="wpext-plugin-card__icon">
				<img src="<?php echo esc_url( $attributes['imageUrl'] ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" />
			</div>
		<?php else : ?>
			<div class="wpext-plugin-card__icon wpext-plugin-card__icon--placeholder">
				<span aria-hidden="true">🔌</span>
			</div>
		<?php endif; ?>

		<div class="wpext-plugin-card__meta">
			<?php if ( ! empty( $attributes['category'] ) ) : ?>
				<span class="wpext-plugin-card__category"><?php echo esc_html( $attributes['category'] ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['version'] ) ) : ?>
				<span class="wpext-plugin-card__version">v<?php echo esc_html( $attributes['version'] ); ?></span>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $name ) ) : ?>
			<h3 class="wpext-plugin-card__title"><?php echo esc_html( $name ); ?></h3>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['description'] ) ) : ?>
			<p class="wpext-plugin-card__description"><?php echo esc_html( $attributes['description'] ); ?></p>
		<?php endif; ?>

		<div class="wpext-plugin-card__rating" aria-label="<?php echo esc_attr( sprintf( __( 'Rating: %d out of 5', 'wp-extender-blocks' ), $rating ) ); ?>">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<span class="wpext-plugin-card__star<?php echo $i <= $rating ? ' is-filled' : ''; ?>">★</span>
			<?php endfor; ?>
		</div>

		<div class="wpext-plugin-card__footer">
			<?php if ( ! empty( $attributes['price'] ) ) : ?>
				<span class="wpext-plugin-card__price"><?php echo esc_html( $attributes['price'] ); ?></span>
			<?php endif; ?>
			<?php echo Helpers::render_button( $attributes['buttonText'] ?? 'Download', $attributes['downloadUrl'] ?? $attributes['buttonUrl'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
</article>
