import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, Button, RangeControl, SelectControl } from '@wordpress/components';
import { StandardAttributesPanel } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'featured-products', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const items = attributes.items || [];

	const updateItem = ( index, field, value ) => {
		const next = [ ...items ];
		next[ index ] = { ...next[ index ], [ field ]: value };
		setAttributes( { items: next } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Featured Products', 'wp-extender-blocks' ) }>
					<TextControl
						label={ __( 'Badge', 'wp-extender-blocks' ) }
						value={ attributes.badge || '' }
						onChange={ ( badge ) => setAttributes( { badge } ) }
					/>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { subtitle: false, button: false } }
					/>
					<RangeControl
						label={ __( 'Columns per row', 'wp-extender-blocks' ) }
						value={ attributes.columns || 3 }
						onChange={ ( columns ) => setAttributes( { columns } ) }
						min={ 2 }
						max={ 4 }
					/>
					<SelectControl
						label={ __( 'Product source', 'wp-extender-blocks' ) }
						value={ attributes.source || 'manual' }
						options={ [
							{ label: __( 'Manual items', 'wp-extender-blocks' ), value: 'manual' },
							{ label: __( 'WooCommerce products', 'wp-extender-blocks' ), value: 'woocommerce' },
						] }
						onChange={ ( source ) => setAttributes( { source } ) }
					/>
					{ attributes.source === 'woocommerce' && (
						<RangeControl
							label={ __( 'Products to show', 'wp-extender-blocks' ) }
							value={ attributes.perPage || 6 }
							onChange={ ( perPage ) => setAttributes( { perPage } ) }
							min={ 2 }
							max={ 12 }
						/>
					) }
					<TextControl
						label={ __( 'Button label', 'wp-extender-blocks' ) }
						value={ attributes.buttonLabel || '' }
						onChange={ ( buttonLabel ) => setAttributes( { buttonLabel } ) }
					/>
				</PanelBody>
				{ attributes.source !== 'woocommerce' && (
					<PanelBody title={ __( 'Products', 'wp-extender-blocks' ) } initialOpen={ false }>
						{ items.map( ( item, index ) => (
							<div key={ index } style={ { marginBottom: '16px', paddingBottom: '16px', borderBottom: '1px solid #ddd' } }>
								<TextControl label={ __( 'Title', 'wp-extender-blocks' ) } value={ item.title || '' } onChange={ ( v ) => updateItem( index, 'title', v ) } />
								<TextareaControl label={ __( 'Description', 'wp-extender-blocks' ) } value={ item.description || '' } onChange={ ( v ) => updateItem( index, 'description', v ) } />
								<TextControl label={ __( 'Image URL', 'wp-extender-blocks' ) } value={ item.imageUrl || '' } onChange={ ( v ) => updateItem( index, 'imageUrl', v ) } />
								<TextControl label={ __( 'Icon', 'wp-extender-blocks' ) } value={ item.icon || '' } onChange={ ( v ) => updateItem( index, 'icon', v ) } />
								<TextControl label={ __( 'Icon color', 'wp-extender-blocks' ) } value={ item.iconBg || '#7c5cfc' } onChange={ ( v ) => updateItem( index, 'iconBg', v ) } />
								<TextControl label={ __( 'Button URL', 'wp-extender-blocks' ) } value={ item.buttonUrl || '' } onChange={ ( v ) => updateItem( index, 'buttonUrl', v ) } />
								<Button isDestructive variant="link" onClick={ () => setAttributes( { items: items.filter( ( _, i ) => i !== index ) } ) }>{ __( 'Remove', 'wp-extender-blocks' ) }</Button>
							</div>
						) ) }
						<Button variant="secondary" onClick={ () => setAttributes( { items: [ ...items, { title: '', description: '', imageUrl: '', icon: '🔌', iconBg: '#7c5cfc', buttonUrl: '#' } ] } ) }>
							{ __( 'Add Product', 'wp-extender-blocks' ) }
						</Button>
					</PanelBody>
				) }
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-featured-products__inner">
					<div className="wpext-featured-products__header">
						{ attributes.badge && <span className="wpext-featured-products__badge">{ attributes.badge }</span> }
						{ attributes.title && <h2 className="wpext-featured-products__title">{ attributes.title }</h2> }
					</div>
					<div className="wpext-featured-products__grid" style={ { '--wpext-columns': attributes.columns || 3 } }>
						{ ( attributes.source === 'woocommerce' ? Array.from( { length: attributes.perPage || 3 } ) : items ).map( ( item, index ) => (
							<article key={ index } className="wpext-featured-products__card">
								<div className="wpext-featured-products__card-media">
									<div className="wpext-featured-products__card-placeholder">🧩</div>
									<span className="wpext-featured-products__card-icon" style={ { background: item?.iconBg || '#7c5cfc' } }>{ item?.icon || '🔌' }</span>
								</div>
								<div className="wpext-featured-products__card-body">
									<h3 className="wpext-featured-products__card-title">{ item?.title || __( 'Product', 'wp-extender-blocks' ) }</h3>
									<p className="wpext-featured-products__card-desc">{ item?.description || '' }</p>
									<span className="wpext-btn wpext-btn--outline">{ attributes.buttonLabel || 'Explore Now' }</span>
								</div>
							</article>
						) ) }
					</div>
				</div>
			</section>
		</>
	);
}
