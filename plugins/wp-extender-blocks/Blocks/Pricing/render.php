<?php
/**
 * Pricing block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

/**
 * Build pricing card data from slot config and WooCommerce product.
 *
 * @param array<string, mixed> $slot Product slot attributes.
 * @return array<string, mixed>|null
 */
function wpext_pricing_resolve_card( array $slot ): ?array {
	$product_id = absint( $slot['productId'] ?? 0 );

	if ( $product_id <= 0 || ! class_exists( 'WooCommerce' ) ) {
		return null;
	}

	$product = wc_get_product( $product_id );

	if ( ! $product || 'publish' !== $product->get_status() ) {
		return null;
	}

	$title    = ! empty( $slot['title'] ) ? $slot['title'] : $product->get_name();
	$subtitle = $slot['subtitle'] ?? '';

	if ( '' === $subtitle ) {
		$short = $product->get_short_description();
		$subtitle = $short ? wp_trim_words( wp_strip_all_tags( $short ), 8, '' ) : '';
	}

	$regular_raw = $product->get_regular_price();
	$sale_raw    = $product->get_sale_price();
	$price_raw   = $product->get_price();
	$on_sale     = $product->is_on_sale() && '' !== $regular_raw && '' !== $sale_raw;

	$regular_display = '' !== $regular_raw ? wc_price( $regular_raw ) : '';
	$sale_display    = '' !== $price_raw ? wc_price( $price_raw ) : '';

	$features = $slot['features'] ?? array();
	if ( ! is_array( $features ) ) {
		$features = array();
	}
	$features = array_values( array_filter( array_map( 'strval', $features ) ) );

	return array(
		'title'           => $title,
		'subtitle'        => $subtitle,
		'featured'        => ! empty( $slot['featured'] ),
		'badge'           => $slot['badge'] ?? '',
		'price_suffix'    => $slot['priceSuffix'] ?? '/year',
		'regular_price'   => $on_sale ? $regular_display : '',
		'sale_price'      => $sale_display,
		'features'        => $features,
		'button_text'     => ! empty( $slot['buttonText'] ) ? $slot['buttonText'] : __( 'Buy Now', 'wp-extender-blocks' ),
		'button_url'      => $product->add_to_cart_url(),
	);
}

$slots         = is_array( $attributes['products'] ?? null ) ? $attributes['products'] : array();
$cards         = array();

foreach ( array_slice( $slots, 0, 2 ) as $slot ) {
	if ( ! is_array( $slot ) ) {
		continue;
	}

	$card = wpext_pricing_resolve_card( $slot );

	if ( null !== $card ) {
		$cards[] = $card;
	}
}

if ( empty( $cards ) ) {
	return;
}

$wrapper_class = 'wpext-block wpext-block--pricing';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$card_count    = count( $cards );
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-pricing__inner">
		<div class="wpext-pricing__grid" style="--wpext-pricing-count: <?php echo esc_attr( (string) $card_count ); ?>">
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$card_class = 'wpext-pricing__card';
				if ( ! empty( $card['featured'] ) ) {
					$card_class .= ' wpext-pricing__card--featured';
				}
				?>
				<article class="<?php echo esc_attr( $card_class ); ?>">
					<?php if ( ! empty( $card['featured'] ) && ! empty( $card['badge'] ) ) : ?>
						<span class="wpext-pricing__badge"><?php echo esc_html( $card['badge'] ); ?></span>
					<?php endif; ?>

					<div class="wpext-pricing__price-row">
						<?php if ( ! empty( $card['regular_price'] ) ) : ?>
							<span class="wpext-pricing__price-old"><?php echo wp_kses_post( $card['regular_price'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $card['sale_price'] ) ) : ?>
							<span class="wpext-pricing__price">
								<strong><?php echo wp_kses_post( $card['sale_price'] ); ?></strong><?php echo esc_html( $card['price_suffix'] ); ?>
							</span>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $card['title'] ) ) : ?>
						<h3 class="wpext-pricing__title"><?php echo esc_html( $card['title'] ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $card['subtitle'] ) ) : ?>
						<p class="wpext-pricing__subtitle"><?php echo esc_html( $card['subtitle'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $card['button_text'] ) && ! empty( $card['button_url'] ) ) : ?>
						<a href="<?php echo esc_url( $card['button_url'] ); ?>" class="wpext-pricing__btn">
							<?php echo esc_html( $card['button_text'] ); ?>
						</a>
					<?php endif; ?>

					<?php if ( ! empty( $card['features'] ) ) : ?>
						<ul class="wpext-pricing__features">
							<?php foreach ( $card['features'] as $feature ) : ?>
								<li><?php echo esc_html( $feature ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( ! empty( $attributes['footerNote'] ) ) : ?>
			<p class="wpext-pricing__note"><?php echo esc_html( $attributes['footerNote'] ); ?></p>
		<?php endif; ?>
	</div>
</section>
