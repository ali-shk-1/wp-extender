<?php
/**
 * Blog Posts block render.
 *
 * @var array<string, mixed> $attributes
 *
 * @package WpExtender\Blocks
 */

defined( 'ABSPATH' ) || exit;

use WpExtender\Blocks\Core\Helpers;

$columns      = max( 1, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$per_page     = max( 1, min( 12, (int) ( $attributes['perPage'] ?? 3 ) ) );
$read_more    = $attributes['readMoreText'] ?? __( 'Read More', 'wp-extender-blocks' );
$see_all_text = $attributes['seeAllText'] ?? __( 'See All Blogs', 'wp-extender-blocks' );
$see_all_url  = $attributes['seeAllUrl'] ?? '/blog';

$query_args = array(
	'post_type'           => 'post',
	'posts_per_page'      => $per_page,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
);

if ( ! empty( $attributes['category'] ) ) {
	$query_args['category_name'] = sanitize_title( $attributes['category'] );
}

$posts = new WP_Query( $query_args );

$wrapper_class = 'wpext-block wpext-block--blog-posts';
$wrapper_style = Helpers::build_wrapper_styles( $attributes );
?>
<section class="<?php echo esc_attr( $wrapper_class ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
	<div class="wpext-blog-posts__inner">
		<div class="wpext-blog-posts__header">
			<div class="wpext-blog-posts__header-left">
				<?php if ( ! empty( $attributes['badge'] ) ) : ?>
					<span class="wpext-blog-posts__badge"><?php echo esc_html( $attributes['badge'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['title'] ) ) : ?>
					<h2 class="wpext-blog-posts__title"><?php echo esc_html( $attributes['title'] ); ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( $see_all_text && $see_all_url ) : ?>
				<?php echo Helpers::render_button( $see_all_text, $see_all_url, 'wpext-btn wpext-btn--outline' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</div>

		<?php if ( $posts->have_posts() ) : ?>
			<div class="wpext-blog-posts__grid" style="--wpext-columns: <?php echo esc_attr( (string) $columns ); ?>">
				<?php
				while ( $posts->have_posts() ) :
					$posts->the_post();
					$categories = get_the_category();
					$cat_name   = ! empty( $categories ) ? $categories[0]->name : '';
					$author     = get_the_author();
					?>
					<article class="wpext-blog-posts__card">
						<a href="<?php the_permalink(); ?>" class="wpext-blog-posts__card-image-link">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large', array( 'class' => 'wpext-blog-posts__card-image' ) ); ?>
							<?php else : ?>
								<div class="wpext-blog-posts__card-image wpext-blog-posts__card-image--placeholder">📝</div>
							<?php endif; ?>
							<?php if ( $cat_name ) : ?>
								<span class="wpext-blog-posts__card-cat"><?php echo esc_html( strtoupper( $cat_name ) ); ?></span>
							<?php endif; ?>
						</a>
						<div class="wpext-blog-posts__card-body">
							<div class="wpext-blog-posts__card-meta">
								<span class="wpext-blog-posts__card-author"><?php echo esc_html( strtoupper( $author ) ); ?></span>
								<span class="wpext-blog-posts__card-date"><?php echo esc_html( strtoupper( get_the_date( 'F j, Y' ) ) ); ?></span>
							</div>
							<h3 class="wpext-blog-posts__card-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<?php echo Helpers::render_button( $read_more, get_permalink(), 'wpext-btn wpext-btn--outline wpext-btn--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p class="wpext-blog-posts__empty"><?php esc_html_e( 'No blog posts found.', 'wp-extender-blocks' ); ?></p>
		<?php endif; ?>
	</div>
</section>
