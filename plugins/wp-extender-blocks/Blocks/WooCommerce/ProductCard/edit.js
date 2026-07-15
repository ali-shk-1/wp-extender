import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import { ImageControl } from '../../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'product-card', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const title = attributes.title || __( 'Product Name', 'wp-extender-blocks' );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Product Card', 'wp-extender-blocks' ) }>
					<TextControl
						label={ __( 'WooCommerce Product ID', 'wp-extender-blocks' ) }
						type="number"
						value={ attributes.productId || '' }
						onChange={ ( val ) => setAttributes( { productId: parseInt( val, 10 ) || 0 } ) }
						help={ __( 'Leave 0 to use manual content below.', 'wp-extender-blocks' ) }
					/>
					<TextControl
						label={ __( 'Badge', 'wp-extender-blocks' ) }
						value={ attributes.badge || '' }
						onChange={ ( badge ) => setAttributes( { badge } ) }
					/>
					<TextControl
						label={ __( 'Title', 'wp-extender-blocks' ) }
						value={ attributes.title || '' }
						onChange={ ( title ) => setAttributes( { title } ) }
					/>
					<TextControl
						label={ __( 'Description', 'wp-extender-blocks' ) }
						value={ attributes.description || '' }
						onChange={ ( description ) => setAttributes( { description } ) }
					/>
					<TextControl
						label={ __( 'Button Text', 'wp-extender-blocks' ) }
						value={ attributes.buttonText || '' }
						onChange={ ( buttonText ) => setAttributes( { buttonText } ) }
					/>
					<TextControl
						label={ __( 'Button URL', 'wp-extender-blocks' ) }
						value={ attributes.buttonUrl || '' }
						onChange={ ( buttonUrl ) => setAttributes( { buttonUrl } ) }
					/>
					<ImageControl
						imageUrl={ attributes.imageUrl }
						imageId={ attributes.imageId }
						imageAlt={ title }
						onChange={ ( data ) => setAttributes( data ) }
					/>
					<ToggleControl
						label={ __( 'Show price', 'wp-extender-blocks' ) }
						checked={ attributes.showPrice !== false }
						onChange={ ( showPrice ) => setAttributes( { showPrice } ) }
					/>
					<ToggleControl
						label={ __( 'Show rating', 'wp-extender-blocks' ) }
						checked={ attributes.showRating !== false }
						onChange={ ( showRating ) => setAttributes( { showRating } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<article { ...blockProps }>
				<div className="wpext-product-card__inner">
					{ attributes.badge && <span className="wpext-product-card__badge">{ attributes.badge }</span> }
					{ attributes.imageUrl && (
						<div className="wpext-product-card__image">
							<img src={ attributes.imageUrl } alt={ title } />
						</div>
					) }
					<h3 className="wpext-product-card__title">{ title }</h3>
					{ attributes.description && <p className="wpext-product-card__description">{ attributes.description }</p> }
					{ attributes.productId > 0 && (
						<p className="wpext-product-card__note">{ __( 'Linked to product ID:', 'wp-extender-blocks' ) } { attributes.productId }</p>
					) }
					{ attributes.buttonText && <span className="wpext-btn wpext-btn--primary">{ attributes.buttonText }</span> }
				</div>
			</article>
		</>
	);
}
