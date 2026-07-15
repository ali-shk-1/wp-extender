<?php
/**
 * Hero 2 block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--hero-2';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$orbit_items   = is_array( $attributes['orbitItems'] ?? null ) ? $attributes['orbitItems'] : array();
$center_label  = $attributes['centerLabel'] ?? 'WP Extender';
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-hero-2__grid-bg" aria-hidden="true"></div>
	<div class="wpext-hero-2__inner">
		<div class="wpext-hero-2__content">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h1 class="wpext-hero-2__title"><?php echo esc_html( $attributes['title'] ); ?></h1>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['description'] ) ) : ?>
				<p class="wpext-hero-2__description"><?php echo esc_html( $attributes['description'] ); ?></p>
			<?php endif; ?>
			<div class="wpext-hero-2__actions">
				<?php echo Helpers::render_button( $attributes['buttonText'] ?? '', $attributes['buttonUrl'] ?? '', 'wpext-btn wpext-btn--primary' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo Helpers::render_button( $attributes['buttonTextSecondary'] ?? '', $attributes['buttonUrlSecondary'] ?? '', 'wpext-btn wpext-btn--secondary-fill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<div class="wpext-hero-2__visual">
			<div class="wpext-hero-2__orbit">
				<div class="wpext-hero-2__center">
					<?php if ( ! empty( $attributes['centerImageUrl'] ) ) : ?>
						<img src="<?php echo esc_url( $attributes['centerImageUrl'] ); ?>" alt="<?php echo esc_attr( $center_label ); ?>" class="wpext-hero-2__center-img" />
					<?php else : ?>
						<span class="wpext-hero-2__center-icon" aria-hidden="true">🧩</span>
					<?php endif; ?>
					<span class="wpext-hero-2__center-label"><?php echo esc_html( $center_label ); ?></span>
				</div>
				<?php foreach ( $orbit_items as $index => $item ) : ?>
					<?php
					$color = ! empty( $item['color'] ) ? $item['color'] : '#7c5cfc';
					$pos   = 'wpext-hero-2__tag--' . ( ( $index % 5 ) + 1 );
					?>
					<div class="wpext-hero-2__tag <?php echo esc_attr( $pos ); ?>" style="--tag-color: <?php echo esc_attr( $color ); ?>">
						<span class="wpext-hero-2__tag-icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ?? '•' ); ?></span>
						<span class="wpext-hero-2__tag-label"><?php echo esc_html( $item['label'] ?? '' ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
