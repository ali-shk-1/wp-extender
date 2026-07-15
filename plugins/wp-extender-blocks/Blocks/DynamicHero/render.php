<?php
/**
 * Dynamic Hero block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--dynamic-hero';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$accent        = ! empty( $attributes['accentColor'] ) ? $attributes['accentColor'] : '#9d68f8';
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-dynamic-hero__inner">
		<div class="wpext-dynamic-hero__content">
			<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['titleHighlight'] ) ) : ?>
				<h2 class="wpext-dynamic-hero__title">
					<?php if ( ! empty( $attributes['title'] ) ) : ?>
						<span><?php echo esc_html( $attributes['title'] ); ?> </span>
					<?php endif; ?>
					<?php if ( ! empty( $attributes['titleHighlight'] ) ) : ?>
						<span class="wpext-dynamic-hero__highlight" style="color: <?php echo esc_attr( $accent ); ?>"><?php echo esc_html( $attributes['titleHighlight'] ); ?></span>
					<?php endif; ?>
				</h2>
			<?php endif; ?>

			<?php if ( ! empty( $attributes['description'] ) ) : ?>
				<p class="wpext-dynamic-hero__description"><?php echo esc_html( $attributes['description'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $attributes['buttonText'] ) && ! empty( $attributes['buttonUrl'] ) ) : ?>
				<a href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>" class="wpext-dynamic-hero__btn" style="background-color: <?php echo esc_attr( $accent ); ?>">
					<?php echo esc_html( $attributes['buttonText'] ); ?> <span aria-hidden="true">›</span>
				</a>
			<?php endif; ?>
		</div>

		<div class="wpext-dynamic-hero__visual">
			<?php if ( ! empty( $attributes['imageUrl'] ) ) : ?>
				<img src="<?php echo esc_url( $attributes['imageUrl'] ); ?>" alt="<?php echo esc_attr( $attributes['imageAlt'] ?? '' ); ?>" class="wpext-dynamic-hero__image" loading="lazy" />
			<?php endif; ?>
		</div>
	</div>
</section>
