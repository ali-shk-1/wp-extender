<?php
/**
 * Quality Features block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--quality-features';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$columns       = max( 1, min( 4, (int) ( $attributes['columns'] ?? 4 ) ) );
$items         = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
$accent        = ! empty( $attributes['accentColor'] ) ? $attributes['accentColor'] : '#5b9fd4';
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-quality-features__inner">
		<?php if ( ! empty( $attributes['titleLine1'] ) || ! empty( $attributes['titleLine2'] ) ) : ?>
			<h2 class="wpext-quality-features__title">
				<?php if ( ! empty( $attributes['titleLine1'] ) ) : ?>
					<span class="wpext-quality-features__title-line1"><?php echo esc_html( $attributes['titleLine1'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['titleLine2'] ) ) : ?>
					<span class="wpext-quality-features__title-line2" style="color: <?php echo esc_attr( $accent ); ?>"><?php echo esc_html( $attributes['titleLine2'] ); ?></span>
				<?php endif; ?>
			</h2>
		<?php endif; ?>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="wpext-quality-features__grid" style="--wpext-columns: <?php echo esc_attr( (string) $columns ); ?>">
				<?php foreach ( $items as $item ) : ?>
					<div class="wpext-quality-features__card">
						<?php if ( ! empty( $item['imageUrl'] ) || ! empty( $item['icon'] ) ) : ?>
							<div class="wpext-quality-features__icon-wrap">
								<?php if ( ! empty( $item['imageUrl'] ) ) : ?>
									<img src="<?php echo esc_url( $item['imageUrl'] ); ?>" alt="" class="wpext-quality-features__icon-img" loading="lazy" />
								<?php else : ?>
									<span class="wpext-quality-features__icon" aria-hidden="true"><?php echo esc_html( $item['icon'] ); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $item['title'] ) ) : ?>
							<h3 class="wpext-quality-features__card-title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $item['description'] ) ) : ?>
							<p class="wpext-quality-features__card-desc"><?php echo esc_html( $item['description'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
