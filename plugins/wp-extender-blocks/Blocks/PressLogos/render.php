<?php
/**
 * Press Logos block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--press-logos';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$logos         = is_array( $attributes['logos'] ?? null ) ? $attributes['logos'] : array();
$positions     = array( 'tl', 'tr', 'bl', 'br' );
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-press-logos__inner">
		<div class="wpext-press-logos__content">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h2 class="wpext-press-logos__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['description'] ) ) : ?>
				<p class="wpext-press-logos__description"><?php echo esc_html( $attributes['description'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="wpext-press-logos__hub">
			<div class="wpext-press-logos__rings" aria-hidden="true"></div>
			<div class="wpext-press-logos__center">
				<?php if ( ! empty( $attributes['centerImageUrl'] ) ) : ?>
					<img src="<?php echo esc_url( $attributes['centerImageUrl'] ); ?>" alt="<?php echo esc_attr( $attributes['centerImageAlt'] ?? '' ); ?>" loading="lazy" />
				<?php endif; ?>
			</div>
			<?php foreach ( $logos as $index => $logo ) : ?>
				<?php
				$pos = $positions[ $index % 4 ];
				if ( empty( $logo['imageUrl'] ) ) {
					continue;
				}
				?>
				<div class="wpext-press-logos__logo wpext-press-logos__logo--<?php echo esc_attr( $pos ); ?>">
					<img src="<?php echo esc_url( $logo['imageUrl'] ); ?>" alt="<?php echo esc_attr( $logo['imageAlt'] ?? '' ); ?>" loading="lazy" />
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
