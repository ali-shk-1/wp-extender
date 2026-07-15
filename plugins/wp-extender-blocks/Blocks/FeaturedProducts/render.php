<?php
/**
 * Featured Products block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$columns     = max( 2, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$button_text = $attributes['buttonLabel'] ?? __( 'Explore Now', 'wp-extender-blocks' );
$source      = $attributes['source'] ?? 'manual';
$items       = array();

if ( 'woocommerce' === $source && class_exists( 'WooCommerce' ) ) {
	$products = wc_get_products(
		array(
			'limit'  => max( 1, (int) ( $attributes['perPage'] ?? 6 ) ),
			'status' => 'publish',
		)
	);

	foreach ( $products as $product ) {
		$image_id = $product->get_image_id();
		$items[]  = array(
			'title'       => $product->get_name(),
			'description' => wp_trim_words( wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() ), 18 ),
			'imageUrl'    => $image_id ? wp_get_attachment_image_url( $image_id, 'medium_large' ) : '',
			'icon'        => '🔌',
			'iconBg'      => '#7c5cfc',
			'buttonUrl'   => get_permalink( $product->get_id() ),
		);
	}
} else {
	$items = is_array( $attributes['items'] ?? null ) ? $attributes['items'] : array();
}

$wrapper_class = 'wpext-block wpext-block--featured-products';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-featured-products__inner">
		<div class="wpext-featured-products__header">
			<?php if ( ! empty( $attributes['badge'] ) ) : ?>
				<span class="wpext-featured-products__badge"><?php echo esc_html( $attributes['badge'] ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h2 class="wpext-featured-products__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['description'] ) ) : ?>
				<p class="wpext-featured-products__description"><?php echo esc_html( $attributes['description'] ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="wpext-featured-products__grid" style="--wpext-columns: <?php echo esc_attr( (string) $columns ); ?>">
				<?php foreach ( $items as $item ) : ?>
					<article class="wpext-featured-products__card">
						<div class="wpext-featured-products__card-media">
							<?php if ( ! empty( $item['imageUrl'] ) ) : ?>
								<img src="<?php echo esc_url( $item['imageUrl'] ); ?>" alt="<?php echo esc_attr( $item['title'] ?? '' ); ?>" loading="lazy" />
							<?php else : ?>
								<div class="wpext-featured-products__card-placeholder" aria-hidden="true">🧩</div>
							<?php endif; ?>
							<?php if ( ! empty( $item['icon'] ) ) : ?>
								<span class="wpext-featured-products__card-icon" style="background: <?php echo esc_attr( $item['iconBg'] ?? '#7c5cfc' ); ?>">
									<?php echo esc_html( $item['icon'] ); ?>
								</span>
							<?php endif; ?>
						</div>
						<div class="wpext-featured-products__card-body">
							<?php if ( ! empty( $item['title'] ) ) : ?>
								<h3 class="wpext-featured-products__card-title"><?php echo esc_html( $item['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $item['description'] ) ) : ?>
								<p class="wpext-featured-products__card-desc"><?php echo esc_html( $item['description'] ); ?></p>
							<?php endif; ?>
							<?php echo Helpers::render_button( $button_text, $item['buttonUrl'] ?? '#', 'wpext-btn wpext-btn--outline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
