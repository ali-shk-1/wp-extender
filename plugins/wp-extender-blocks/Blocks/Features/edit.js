import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, Button, RangeControl } from '@wordpress/components';
import { StandardAttributesPanel } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'features', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const items = attributes.items || [];

	const updateItem = ( index, field, value ) => {
		const next = [ ...items ];
		next[ index ] = { ...next[ index ], [ field ]: value };
		setAttributes( { items: next } );
	};

	const addItem = () => {
		setAttributes( {
			items: [ ...items, { icon: '✨', title: '', description: '' } ],
		} );
	};

	const removeItem = ( index ) => {
		setAttributes( { items: items.filter( ( _, i ) => i !== index ) } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Features Settings', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { button: false } }
					/>
					<RangeControl
						label={ __( 'Columns', 'wp-extender-blocks' ) }
						value={ attributes.columns || 3 }
						onChange={ ( columns ) => setAttributes( { columns } ) }
						min={ 1 }
						max={ 4 }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Feature Items', 'wp-extender-blocks' ) } initialOpen={ false }>
					{ items.map( ( item, index ) => (
						<div key={ index } style={ { marginBottom: '16px', paddingBottom: '16px', borderBottom: '1px solid #ddd' } }>
							<TextControl
								label={ __( 'Icon', 'wp-extender-blocks' ) }
								value={ item.icon || '' }
								onChange={ ( icon ) => updateItem( index, 'icon', icon ) }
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
							<Button isDestructive variant="link" onClick={ () => removeItem( index ) }>
								{ __( 'Remove', 'wp-extender-blocks' ) }
							</Button>
						</div>
					) ) }
					<Button variant="secondary" onClick={ addItem }>
						{ __( 'Add Feature', 'wp-extender-blocks' ) }
					</Button>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-features__inner">
					{ attributes.subtitle && <p className="wpext-features__subtitle">{ attributes.subtitle }</p> }
					{ attributes.title && <h2 className="wpext-features__title">{ attributes.title }</h2> }
					{ attributes.description && <p className="wpext-features__description">{ attributes.description }</p> }
					<div className="wpext-features__grid" style={ { '--wpext-columns': attributes.columns || 3 } }>
						{ items.map( ( item, index ) => (
							<div key={ index } className="wpext-features__item">
								{ item.icon && <span className="wpext-features__icon">{ item.icon }</span> }
								{ item.title && <h3 className="wpext-features__item-title">{ item.title }</h3> }
								{ item.description && <p className="wpext-features__item-desc">{ item.description }</p> }
							</div>
						) ) }
					</div>
				</div>
			</section>
		</>
	);
}
