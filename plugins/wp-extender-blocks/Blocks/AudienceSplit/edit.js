import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, Button } from '@wordpress/components';
import { StandardAttributesPanel, ImageControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'audience-split', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const columns = attributes.columns || [];

	const updateColumn = ( index, field, value ) => {
		const next = [ ...columns ];
		next[ index ] = { ...next[ index ], [ field ]: value };
		setAttributes( { columns: next } );
	};

	const updateColumnImage = ( index, data ) => {
		const next = [ ...columns ];
		next[ index ] = { ...next[ index ], ...data };
		setAttributes( { columns: next } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Audience Split Settings', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { subtitle: false, button: false } }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Columns', 'wp-extender-blocks' ) } initialOpen={ false }>
					{ columns.map( ( col, index ) => (
						<div key={ index } style={ { marginBottom: '16px', paddingBottom: '16px', borderBottom: '1px solid #ddd' } }>
							<strong>{ __( 'Column', 'wp-extender-blocks' ) } { index + 1 }</strong>
							<TextControl
								label={ __( 'Label', 'wp-extender-blocks' ) }
								value={ col.label || '' }
								onChange={ ( label ) => updateColumn( index, 'label', label ) }
							/>
							<ImageControl
								label={ __( 'Illustration', 'wp-extender-blocks' ) }
								imageUrl={ col.imageUrl }
								imageId={ col.imageId }
								imageAlt={ col.imageAlt }
								onChange={ ( data ) => updateColumnImage( index, data ) }
							/>
							{ columns.length > 1 && (
								<Button
									isDestructive
									variant="link"
									onClick={ () => setAttributes( { columns: columns.filter( ( _, i ) => i !== index ) } ) }
								>
									{ __( 'Remove Column', 'wp-extender-blocks' ) }
								</Button>
							) }
						</div>
					) ) }
					<Button
						variant="secondary"
						onClick={ () => setAttributes( {
							columns: [ ...columns, { label: '', imageUrl: '', imageId: 0, imageAlt: '' } ],
						} ) }
					>
						{ __( 'Add Column', 'wp-extender-blocks' ) }
					</Button>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-audience-split__inner">
					<div className="wpext-audience-split__header">
						{ attributes.title && <h2 className="wpext-audience-split__title">{ attributes.title }</h2> }
						{ attributes.description && <p className="wpext-audience-split__description">{ attributes.description }</p> }
					</div>
					<div className="wpext-audience-split__grid">
						{ columns.map( ( col, index ) => (
							<div key={ index } className="wpext-audience-split__col">
								<div className="wpext-audience-split__art">
									{ col.imageUrl ? (
										<img src={ col.imageUrl } alt={ col.imageAlt || col.label } />
									) : (
										<div className="wpext-audience-split__placeholder" aria-hidden="true">🖼️</div>
									) }
								</div>
								{ col.label && <h3 className="wpext-audience-split__label">{ col.label }</h3> }
							</div>
						) ) }
					</div>
				</div>
			</section>
		</>
	);
}
