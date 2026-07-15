<?php
/**
 * Features block render template.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--features';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$columns       = max( 1, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$items         = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-features__inner">
		<?php if ( ! empty( $attributes['subtitle'] ) ) : ?>
			<p class="wpext-features__subtitle"><?php echo esc_html( $attributes['subtitle'] ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<h2 class="wpext-features__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['description'] ) ) : ?>
			<p class="wpext-features__description"><?php echo esc_html( $attributes['description'] ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="wpext-features__grid" style="--wpext-columns: <?php echo esc_attr( (string) $columns ); ?>">
				<?php foreach ( $items as $item ) : ?>
					<div class="wpext-features__item">
						<?php if ( ! empty( $item['icon'] ) ) : ?>
							<span class="wpext-features__icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $item['title'] ) ) : ?>
							<h3 class="wpext-features__item-title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $item['description'] ) ) : ?>
							<p class="wpext-features__item-desc"><?php echo esc_html( $item['description'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
