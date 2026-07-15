import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, RangeControl, ToggleControl } from '@wordpress/components';
import { StandardAttributesPanel } from '../../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'product-grid', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Product Grid', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { subtitle: false, button: false } }
					/>
					<RangeControl
						label={ __( 'Columns', 'wp-extender-blocks' ) }
						value={ attributes.columns || 3 }
						onChange={ ( columns ) => setAttributes( { columns } ) }
						min={ 1 }
						max={ 4 }
					/>
					<RangeControl
						label={ __( 'Products to show', 'wp-extender-blocks' ) }
						value={ attributes.perPage || 6 }
						onChange={ ( perPage ) => setAttributes( { perPage } ) }
						min={ 1 }
						max={ 12 }
					/>
					<TextControl
						label={ __( 'Category slug', 'wp-extender-blocks' ) }
						value={ attributes.category || '' }
						onChange={ ( category ) => setAttributes( { category } ) }
						help={ __( 'Leave empty for all products.', 'wp-extender-blocks' ) }
					/>
					<ToggleControl
						label={ __( 'On sale only', 'wp-extender-blocks' ) }
						checked={ attributes.onSale || false }
						onChange={ ( onSale ) => setAttributes( { onSale } ) }
					/>
					<ToggleControl
						label={ __( 'Show price', 'wp-extender-blocks' ) }
						checked={ attributes.showPrice !== false }
						onChange={ ( showPrice ) => setAttributes( { showPrice } ) }
					/>
					<ToggleControl
						label={ __( 'Show button', 'wp-extender-blocks' ) }
						checked={ attributes.showButton !== false }
						onChange={ ( showButton ) => setAttributes( { showButton } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-product-grid__inner">
					{ attributes.title && <h2 className="wpext-product-grid__title">{ attributes.title }</h2> }
					{ attributes.description && <p className="wpext-product-grid__description">{ attributes.description }</p> }
					<div className="wpext-product-grid__placeholder">
						<p>{ __( 'Product grid preview — products render on the front end.', 'wp-extender-blocks' ) }</p>
						<p><strong>{ attributes.perPage || 6 }</strong> { __( 'products', 'wp-extender-blocks' ) } · <strong>{ attributes.columns || 3 }</strong> { __( 'columns', 'wp-extender-blocks' ) }</p>
					</div>
				</div>
			</section>
		</>
	);
}
