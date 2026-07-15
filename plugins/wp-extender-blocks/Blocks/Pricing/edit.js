import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import { StandardAttributesPanel } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

const DEFAULT_FEATURES = [
	'1 Year Plugin Update',
	'1 Year Priority Support',
	'All Features Included',
];

function ensureTwoProducts( products ) {
	const slots = [ ...( products || [] ) ];
	while ( slots.length < 2 ) {
		slots.push( {
			productId: 0,
			title: '',
			subtitle: '',
			featured: slots.length === 1,
			badge: slots.length === 1 ? 'Most Popular' : '',
			priceSuffix: '/year',
			features: [ ...DEFAULT_FEATURES ],
			buttonText: 'Buy Now',
		} );
	}
	return slots.slice( 0, 2 );
}

export default function Edit( { attributes, setAttributes } ) {
	const products = ensureTwoProducts( attributes.products );

	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'pricing', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const updateProduct = ( index, field, value ) => {
		const next = ensureTwoProducts( products );
		next[ index ] = { ...next[ index ], [ field ]: value };
		setAttributes( { products: next } );
	};

	const updateFeatures = ( index, value ) => {
		const lines = value.split( '\n' ).map( ( line ) => line.trim() ).filter( Boolean );
		updateProduct( index, 'features', lines );
	};

	const visibleCount = products.filter( ( p ) => Number( p.productId ) > 0 ).length;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Pricing Settings', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { title: false, subtitle: false, description: false, button: false } }
					/>
					<TextareaControl
						label={ __( 'Footer Note', 'wp-extender-blocks' ) }
						value={ attributes.footerNote || '' }
						onChange={ ( footerNote ) => setAttributes( { footerNote } ) }
					/>
				</PanelBody>
				{ products.map( ( product, index ) => (
					<PanelBody
						key={ index }
						title={ __( 'Product', 'wp-extender-blocks' ) + ' ' + ( index + 1 ) }
						initialOpen={ index === 0 }
					>
						<TextControl
							label={ __( 'WooCommerce Product ID', 'wp-extender-blocks' ) }
							value={ product.productId ? String( product.productId ) : '' }
							onChange={ ( v ) => updateProduct( index, 'productId', parseInt( v, 10 ) || 0 ) }
							help={ __( 'Card shows only when a valid product ID is entered.', 'wp-extender-blocks' ) }
							type="number"
						/>
						<TextControl
							label={ __( 'Title (optional override)', 'wp-extender-blocks' ) }
							value={ product.title || '' }
							onChange={ ( title ) => updateProduct( index, 'title', title ) }
						/>
						<TextControl
							label={ __( 'Subtitle', 'wp-extender-blocks' ) }
							value={ product.subtitle || '' }
							onChange={ ( subtitle ) => updateProduct( index, 'subtitle', subtitle ) }
							placeholder={ __( 'e.g. 1 Domain License', 'wp-extender-blocks' ) }
						/>
						<TextControl
							label={ __( 'Price Suffix', 'wp-extender-blocks' ) }
							value={ product.priceSuffix || '/year' }
							onChange={ ( priceSuffix ) => updateProduct( index, 'priceSuffix', priceSuffix ) }
						/>
						<ToggleControl
							label={ __( 'Featured (highlighted)', 'wp-extender-blocks' ) }
							checked={ !! product.featured }
							onChange={ ( featured ) => updateProduct( index, 'featured', featured ) }
						/>
						{ product.featured && (
							<TextControl
								label={ __( 'Badge Text', 'wp-extender-blocks' ) }
								value={ product.badge || '' }
								onChange={ ( badge ) => updateProduct( index, 'badge', badge ) }
							/>
						) }
						<TextareaControl
							label={ __( 'Features (one per line)', 'wp-extender-blocks' ) }
							value={ ( product.features || [] ).join( '\n' ) }
							onChange={ ( v ) => updateFeatures( index, v ) }
						/>
						<TextControl
							label={ __( 'Button Text', 'wp-extender-blocks' ) }
							value={ product.buttonText || 'Buy Now' }
							onChange={ ( buttonText ) => updateProduct( index, 'buttonText', buttonText ) }
						/>
					</PanelBody>
				) ) }
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-pricing__inner">
					{ visibleCount === 0 ? (
						<p className="wpext-pricing__empty">{ __( 'Add a WooCommerce product ID in the block settings to show pricing cards.', 'wp-extender-blocks' ) }</p>
					) : (
						<div className="wpext-pricing__grid" style={ { '--wpext-pricing-count': visibleCount } }>
							{ products.map( ( product, index ) => {
								if ( ! Number( product.productId ) ) {
									return null;
								}
								const featured = !! product.featured;
								return (
									<article
										key={ index }
										className={ `wpext-pricing__card${ featured ? ' wpext-pricing__card--featured' : '' }` }
									>
										{ featured && product.badge && (
											<span className="wpext-pricing__badge">{ product.badge }</span>
										) }
										<div className="wpext-pricing__price-row">
											<span className="wpext-pricing__price-old">$79</span>
											<span className="wpext-pricing__price">
												<strong>$55</strong>
												{ product.priceSuffix || '/year' }
											</span>
										</div>
										<h3 className="wpext-pricing__title">{ product.title || __( 'Product', 'wp-extender-blocks' ) }</h3>
										{ product.subtitle && <p className="wpext-pricing__subtitle">{ product.subtitle }</p> }
										<span className="wpext-pricing__btn">{ product.buttonText || 'Buy Now' }</span>
										<ul className="wpext-pricing__features">
											{ ( product.features || DEFAULT_FEATURES ).map( ( feature, fi ) => (
												<li key={ fi }>{ feature }</li>
											) ) }
										</ul>
										<p className="wpext-pricing__product-id">{ __( 'Product ID:', 'wp-extender-blocks' ) } { product.productId }</p>
									</article>
								);
							} ) }
						</div>
					) }
					{ attributes.footerNote && (
						<p className="wpext-pricing__note">{ attributes.footerNote }</p>
					) }
				</div>
			</section>
		</>
	);
}
