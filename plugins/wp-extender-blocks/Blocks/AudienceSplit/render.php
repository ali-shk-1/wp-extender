<?php
/**
 * Audience Split block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$wrapper_class = 'wpext-block wpext-block--audience-split';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
$columns       = is_array( $attributes['columns'] ?? null ) ? $attributes['columns'] : array();
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-audience-split__inner">
		<div class="wpext-audience-split__header">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h2 class="wpext-audience-split__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['description'] ) ) : ?>
				<p class="wpext-audience-split__description"><?php echo esc_html( $attributes['description'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( ! empty( $columns ) ) : ?>
			<div class="wpext-audience-split__grid" style="--wpext-cols: <?php echo esc_attr( (string) count( $columns ) ); ?>">
				<?php foreach ( $columns as $col ) : ?>
					<div class="wpext-audience-split__col">
						<div class="wpext-audience-split__art">
							<?php if ( ! empty( $col['imageUrl'] ) ) : ?>
								<img src="<?php echo esc_url( $col['imageUrl'] ); ?>" alt="<?php echo esc_attr( $col['imageAlt'] ?? $col['label'] ?? '' ); ?>" loading="lazy" />
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $col['label'] ) ) : ?>
							<h3 class="wpext-audience-split__label"><?php echo esc_html( $col['label'] ); ?></h3>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
