<?php
/**
 * Product Card block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$product_id = (int) ( $attributes['productId'] ?? 0 );
$title      = $attributes['title'] ?? '';
$desc       = $attributes['description'] ?? '';
$image_url  = $attributes['imageUrl'] ?? '';
$button_url = $attributes['buttonUrl'] ?? '';
$price_html = '';

if ( $product_id && class_exists( 'WooCommerce' ) ) {
	$product = wc_get_product( $product_id );
	if ( $product ) {
		$title      = $product->get_name();
		$desc       = $product->get_short_description() ?: $product->get_description();
		$desc       = wp_trim_words( wp_strip_all_tags( $desc ), 30 );
		$button_url = get_permalink( $product_id );
		$price_html = $product->get_price_html();
		$image_id   = $product->get_image_id();
		if ( $image_id ) {
			$image_url = wp_get_attachment_image_url( $image_id, 'woocommerce_single' ) ?: $image_url;
		}
	}
}

$wrapper_class = 'wpext-block wpext-block--product-card';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
?>
<article class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-product-card__inner">
		<?php if ( ! empty( $attributes['badge'] ) ) : ?>
			<span class="wpext-product-card__badge"><?php echo esc_html( $attributes['badge'] ); ?></span>
		<?php endif; ?>

		<?php if ( $image_url ) : ?>
			<div class="wpext-product-card__image">
				<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" />
			</div>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<h3 class="wpext-product-card__title"><?php echo esc_html( $title ); ?></h3>
		<?php endif; ?>

		<?php if ( $desc ) : ?>
			<p class="wpext-product-card__description"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['showPrice'] ) && $price_html ) : ?>
			<div class="wpext-product-card__price"><?php echo wp_kses_post( $price_html ); ?></div>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['showRating'] ) && $product_id && class_exists( 'WooCommerce' ) ) : ?>
			<?php
			$product = wc_get_product( $product_id );
			if ( $product && $product->get_average_rating() > 0 ) :
				?>
				<div class="wpext-product-card__rating">
					<?php echo wc_get_rating_html( $product->get_average_rating() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<?php
		echo Helpers::render_button(
			$attributes['buttonText'] ?? __( 'Buy Now', 'wp-extender-blocks' ),
			$button_url ?: '#'
		);
		?>
	</div>
</article>
