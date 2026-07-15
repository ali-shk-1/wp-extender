import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl, Button } from '@wordpress/components';
import { StandardAttributesPanel, ImageControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'hero-2', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const orbitItems = attributes.orbitItems || [];

	const updateOrbit = ( index, field, value ) => {
		const next = [ ...orbitItems ];
		next[ index ] = { ...next[ index ], [ field ]: value };
		setAttributes( { orbitItems: next } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Hero 2 Settings', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { subtitle: false } }
					/>
					<TextControl
						label={ __( 'Center Label', 'wp-extender-blocks' ) }
						value={ attributes.centerLabel || '' }
						onChange={ ( centerLabel ) => setAttributes( { centerLabel } ) }
					/>
					<ImageControl
						label={ __( 'Center Logo', 'wp-extender-blocks' ) }
						imageUrl={ attributes.centerImageUrl }
						imageId={ attributes.centerImageId }
						imageAlt={ attributes.centerLabel }
						onChange={ ( data ) => setAttributes( {
							centerImageUrl: data.imageUrl,
							centerImageId: data.imageId,
						} ) }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Orbit Tags', 'wp-extender-blocks' ) } initialOpen={ false }>
					{ orbitItems.map( ( item, index ) => (
						<div key={ index } style={ { marginBottom: '12px', paddingBottom: '12px', borderBottom: '1px solid #ddd' } }>
							<TextControl
								label={ __( 'Label', 'wp-extender-blocks' ) }
								value={ item.label || '' }
								onChange={ ( v ) => updateOrbit( index, 'label', v ) }
							/>
							<TextControl
								label={ __( 'Icon', 'wp-extender-blocks' ) }
								value={ item.icon || '' }
								onChange={ ( v ) => updateOrbit( index, 'icon', v ) }
							/>
							<TextControl
								label={ __( 'Color', 'wp-extender-blocks' ) }
								value={ item.color || '#7c5cfc' }
								onChange={ ( v ) => updateOrbit( index, 'color', v ) }
							/>
							<Button
								isDestructive
								variant="link"
								onClick={ () => setAttributes( { orbitItems: orbitItems.filter( ( _, i ) => i !== index ) } ) }
							>
								{ __( 'Remove', 'wp-extender-blocks' ) }
							</Button>
						</div>
					) ) }
					<Button
						variant="secondary"
						onClick={ () => setAttributes( {
							orbitItems: [ ...orbitItems, { label: '', icon: '✨', color: '#7c5cfc' } ],
						} ) }
					>
						{ __( 'Add Tag', 'wp-extender-blocks' ) }
					</Button>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-hero-2__grid-bg" />
				<div className="wpext-hero-2__inner">
					<div className="wpext-hero-2__content">
						{ attributes.title && <h1 className="wpext-hero-2__title">{ attributes.title }</h1> }
						{ attributes.description && <p className="wpext-hero-2__description">{ attributes.description }</p> }
						<div className="wpext-hero-2__actions">
							{ attributes.buttonText && <span className="wpext-btn wpext-btn--primary">{ attributes.buttonText }</span> }
							{ attributes.buttonTextSecondary && <span className="wpext-btn wpext-btn--secondary-fill">{ attributes.buttonTextSecondary }</span> }
						</div>
					</div>
					<div className="wpext-hero-2__visual">
						<div className="wpext-hero-2__orbit">
							<div className="wpext-hero-2__center">
								{ attributes.centerImageUrl ? (
									<img src={ attributes.centerImageUrl } alt={ attributes.centerLabel } className="wpext-hero-2__center-img" />
								) : (
									<span className="wpext-hero-2__center-icon">🧩</span>
								) }
								<span className="wpext-hero-2__center-label">{ attributes.centerLabel }</span>
							</div>
							{ orbitItems.map( ( item, index ) => (
								<div
									key={ index }
									className={ `wpext-hero-2__tag wpext-hero-2__tag--${ ( index % 5 ) + 1 }` }
									style={ { '--tag-color': item.color || '#7c5cfc' } }
								>
									<span className="wpext-hero-2__tag-icon">{ item.icon }</span>
									<span className="wpext-hero-2__tag-label">{ item.label }</span>
								</div>
							) ) }
						</div>
					</div>
				</div>
			</section>
		</>
	);
}
