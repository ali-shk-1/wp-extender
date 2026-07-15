<?php
/**
 * Plugin bootstrap and block registration.
 *
 * @package WpExtender\Blocks\Core
 */

namespace WpExtender\Blocks\Core;

use WpExtender\Blocks\Blocks\AudienceSplit\AudienceSplitBlock;
use WpExtender\Blocks\Blocks\BlogPosts\BlogPostsBlock;
use WpExtender\Blocks\Blocks\CTA\CTABlock;
use WpExtender\Blocks\Blocks\DynamicHero\DynamicHeroBlock;
use WpExtender\Blocks\Blocks\FeaturedProducts\FeaturedProductsBlock;
use WpExtender\Blocks\Blocks\Features\FeaturesBlock;
use WpExtender\Blocks\Blocks\Hero\HeroBlock;
use WpExtender\Blocks\Blocks\Hero2\Hero2Block;
use WpExtender\Blocks\Blocks\ImageContent\ImageContentBlock;
use WpExtender\Blocks\Blocks\Layout\Container\ContainerBlock;
use WpExtender\Blocks\Blocks\Layout\Section\SectionBlock;
use WpExtender\Blocks\Blocks\PluginCard\PluginCardBlock;
use WpExtender\Blocks\Blocks\PressLogos\PressLogosBlock;
use WpExtender\Blocks\Blocks\Pricing\PricingBlock;
use WpExtender\Blocks\Blocks\QualityFeatures\QualityFeaturesBlock;
use WpExtender\Blocks\Blocks\WooCommerce\ProductCard\ProductCardBlock;
use WpExtender\Blocks\Blocks\WooCommerce\ProductGrid\ProductGridBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Register plugin hooks and blocks.
 */
class Register {

	/**
	 * Initialize the plugin.
	 */
	public static function init(): void {
		Assets::init();
		BlockManager::init();
		Patterns::init();

		add_action( 'init', array( self::class, 'register_blocks' ) );
	}

	/**
	 * Register all blocks via the manager.
	 */
	public static function register_blocks(): void {
		// Layout blocks.
		BlockManager::register( SectionBlock::class );
		BlockManager::register( ContainerBlock::class );

		// Marketing blocks.
		BlockManager::register( HeroBlock::class );
		BlockManager::register( Hero2Block::class );
		BlockManager::register( CTABlock::class );
		BlockManager::register( FeaturesBlock::class );
		BlockManager::register( AudienceSplitBlock::class );
		BlockManager::register( QualityFeaturesBlock::class );
		BlockManager::register( PressLogosBlock::class );
		BlockManager::register( DynamicHeroBlock::class );
		BlockManager::register( ImageContentBlock::class );
		BlockManager::register( PluginCardBlock::class );
		BlockManager::register( FeaturedProductsBlock::class );
		BlockManager::register( BlogPostsBlock::class );

		// WooCommerce blocks.
		BlockManager::register( PricingBlock::class );
		BlockManager::register( ProductGridBlock::class );
		BlockManager::register( ProductCardBlock::class );
	}
}
