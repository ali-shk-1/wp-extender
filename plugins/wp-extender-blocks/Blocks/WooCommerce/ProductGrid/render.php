<?php
/**
 * Product Grid block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

if ( ! class_exists( 'WooCommerce' ) ) {
	echo '<p class="wpext-notice">' . esc_html__( 'WooCommerce is required for this block.', 'wp-extender-blocks' ) . '</p>';
	return;
}

$columns = max( 1, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$args    = array(
	'limit'   => max( 1, (int) ( $attributes['perPage'] ?? 6 ) ),
	'orderby' => sanitize_key( $attributes['orderby'] ?? 'date' ),
	'order'   => strtoupper( sanitize_key( $attributes['order'] ?? 'DESC' ) ),
	'status'  => 'publish',
);

if ( ! empty( $attributes['category'] ) ) {
	$args['category'] = array( sanitize_text_field( $attributes['category'] ) );
}

if ( ! empty( $attributes['onSale'] ) ) {
	$args['on_sale'] = true;
}

$products = wc_get_products( $args );

$wrapper_class = 'wpext-block wpext-block--product-grid';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-product-grid__inner">
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<h2 class="wpext-product-grid__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
		<?php endif; ?>

		<?php if ( ! empty( $attributes['description'] ) ) : ?>
			<p class="wpext-product-grid__description"><?php echo esc_html( $attributes['description'] ); ?></p>
		<?php endif; ?>

		<?php if ( empty( $products ) ) : ?>
			<p class="wpext-product-grid__empty"><?php esc_html_e( 'No products found.', 'wp-extender-blocks' ); ?></p>
		<?php else : ?>
			<div class="wpext-product-grid__grid" style="--wpext-columns: <?php echo esc_attr( (string) $columns ); ?>">
				<?php foreach ( $products as $product ) : ?>
					<?php
					$product_id  = $product->get_id();
					$image_id    = $product->get_image_id();
					$image_url   = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src();
					$permalink   = get_permalink( $product_id );
					$price_html  = $product->get_price_html();
					?>
					<article class="wpext-product-grid__card">
						<a href="<?php echo esc_url( $permalink ); ?>" class="wpext-product-grid__image-link">
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy" />
						</a>
						<h3 class="wpext-product-grid__card-title">
							<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
						</h3>
						<?php if ( ! empty( $attributes['showPrice'] ) && $price_html ) : ?>
							<div class="wpext-product-grid__price"><?php echo wp_kses_post( $price_html ); ?></div>
						<?php endif; ?>
						<?php if ( ! empty( $attributes['showButton'] ) ) : ?>
							<?php echo Helpers::render_button( __( 'View Product', 'wp-extender-blocks' ), $permalink ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
