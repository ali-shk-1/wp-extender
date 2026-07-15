import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, Button, RangeControl } from '@wordpress/components';
import { StandardAttributesPanel, ImageControl, ColorPickerControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'quality-features', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const items = attributes.items || [];
	const accent = attributes.accentColor || '#5b9fd4';

	const updateItem = ( index, field, value ) => {
		const next = [ ...items ];
		next[ index ] = { ...next[ index ], [ field ]: value };
		setAttributes( { items: next } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Quality Features Settings', 'wp-extender-blocks' ) }>
					<TextControl
						label={ __( 'Title Line 1', 'wp-extender-blocks' ) }
						value={ attributes.titleLine1 || '' }
						onChange={ ( titleLine1 ) => setAttributes( { titleLine1 } ) }
					/>
					<TextControl
						label={ __( 'Title Line 2', 'wp-extender-blocks' ) }
						value={ attributes.titleLine2 || '' }
						onChange={ ( titleLine2 ) => setAttributes( { titleLine2 } ) }
					/>
					<ColorPickerControl
						label={ __( 'Accent Color (Line 2)', 'wp-extender-blocks' ) }
						value={ accent }
						onChange={ ( accentColor ) => setAttributes( { accentColor } ) }
					/>
					<RangeControl
						label={ __( 'Columns', 'wp-extender-blocks' ) }
						value={ attributes.columns || 4 }
						onChange={ ( columns ) => setAttributes( { columns } ) }
						min={ 1 }
						max={ 4 }
					/>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { title: false, subtitle: false, description: false, button: false } }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Feature Cards', 'wp-extender-blocks' ) } initialOpen={ false }>
					{ items.map( ( item, index ) => (
						<div key={ index } style={ { marginBottom: '16px', paddingBottom: '16px', borderBottom: '1px solid #ddd' } }>
							<TextControl
								label={ __( 'Icon (emoji)', 'wp-extender-blocks' ) }
								value={ item.icon || '' }
								onChange={ ( icon ) => updateItem( index, 'icon', icon ) }
								help={ __( 'Used when no image is set.', 'wp-extender-blocks' ) }
							/>
							<ImageControl
								label={ __( 'Icon Image', 'wp-extender-blocks' ) }
								imageUrl={ item.imageUrl }
								imageId={ item.imageId }
								imageAlt={ item.title }
								onChange={ ( data ) => {
									const next = [ ...items ];
									next[ index ] = { ...next[ index ], ...data };
									setAttributes( { items: next } );
								} }
							/>
							<TextControl
								label={ __( 'Title', 'wp-extender-blocks' ) }
								value={ item.title || '' }
								onChange={ ( title ) => updateItem( index, 'title', title ) }
							/>
							<TextareaControl
								label={ __( 'Description', 'wp-extender-blocks' ) }
								value={ item.description || '' }
								onChange={ ( description ) => updateItem( index, 'description', description ) }
							/>
							<Button isDestructive variant="link" onClick={ () => setAttributes( { items: items.filter( ( _, i ) => i !== index ) } ) }>
								{ __( 'Remove', 'wp-extender-blocks' ) }
							</Button>
						</div>
					) ) }
					<Button variant="secondary" onClick={ () => setAttributes( { items: [ ...items, { icon: '✨', imageUrl: '', imageId: 0, title: '', description: '' } ] } ) }>
						{ __( 'Add Card', 'wp-extender-blocks' ) }
					</Button>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-quality-features__inner">
					<h2 className="wpext-quality-features__title">
						{ attributes.titleLine1 && <span className="wpext-quality-features__title-line1">{ attributes.titleLine1 }</span> }
						{ attributes.titleLine2 && (
							<span className="wpext-quality-features__title-line2" style={ { color: accent } }>{ attributes.titleLine2 }</span>
						) }
					</h2>
					<div className="wpext-quality-features__grid" style={ { '--wpext-columns': attributes.columns || 4 } }>
						{ items.map( ( item, index ) => (
							<div key={ index } className="wpext-quality-features__card">
								<div className="wpext-quality-features__icon-wrap">
									{ item.imageUrl ? (
										<img src={ item.imageUrl } alt="" className="wpext-quality-features__icon-img" />
									) : (
										<span className="wpext-quality-features__icon" aria-hidden="true">{ item.icon }</span>
									) }
								</div>
								{ item.title && <h3 className="wpext-quality-features__card-title">{ item.title }</h3> }
								{ item.description && <p className="wpext-quality-features__card-desc">{ item.description }</p> }
							</div>
						) ) }
					</div>
				</div>
			</section>
		</>
	);
}
