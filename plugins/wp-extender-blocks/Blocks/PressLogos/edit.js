import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, Button } from '@wordpress/components';
import { StandardAttributesPanel, ImageControl } from '../../src/controls';
import { getWrapperClasses, getWrapperStyles } from '../../src/helpers';

const LOGO_POSITIONS = [ 'tl', 'tr', 'bl', 'br' ];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: getWrapperClasses( 'press-logos', attributes ),
		style: getWrapperStyles( attributes ),
	} );

	const logos = attributes.logos || [];

	const updateLogo = ( index, data ) => {
		const next = [ ...logos ];
		next[ index ] = { ...next[ index ], ...data };
		setAttributes( { logos: next } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Press Logos Settings', 'wp-extender-blocks' ) }>
					<StandardAttributesPanel
						attributes={ attributes }
						setAttributes={ setAttributes }
						show={ { subtitle: false, button: false } }
					/>
					<ImageControl
						label={ __( 'Center Logo', 'wp-extender-blocks' ) }
						imageUrl={ attributes.centerImageUrl }
						imageId={ attributes.centerImageId }
						imageAlt={ attributes.centerImageAlt }
						onChange={ ( data ) => setAttributes( {
							centerImageUrl: data.imageUrl,
							centerImageId: data.imageId,
							centerImageAlt: data.imageAlt,
						} ) }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Surrounding Logos', 'wp-extender-blocks' ) } initialOpen={ false }>
					{ logos.map( ( logo, index ) => (
						<div key={ index } style={ { marginBottom: '16px', paddingBottom: '16px', borderBottom: '1px solid #ddd' } }>
							<strong>{ __( 'Logo', 'wp-extender-blocks' ) } { index + 1 }</strong>
							<ImageControl
								label={ __( 'Image', 'wp-extender-blocks' ) }
								imageUrl={ logo.imageUrl }
								imageId={ logo.imageId }
								imageAlt={ logo.imageAlt }
								onChange={ ( data ) => updateLogo( index, data ) }
							/>
							<Button isDestructive variant="link" onClick={ () => setAttributes( { logos: logos.filter( ( _, i ) => i !== index ) } ) }>
								{ __( 'Remove', 'wp-extender-blocks' ) }
							</Button>
						</div>
					) ) }
					<Button variant="secondary" onClick={ () => setAttributes( { logos: [ ...logos, { imageUrl: '', imageId: 0, imageAlt: '' } ] } ) }>
						{ __( 'Add Logo', 'wp-extender-blocks' ) }
					</Button>
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				<div className="wpext-press-logos__inner">
					<div className="wpext-press-logos__content">
						{ attributes.title && <h2 className="wpext-press-logos__title">{ attributes.title }</h2> }
						{ attributes.description && <p className="wpext-press-logos__description">{ attributes.description }</p> }
					</div>
					<div className="wpext-press-logos__hub">
						<div className="wpext-press-logos__rings" aria-hidden="true" />
						<div className="wpext-press-logos__center">
							{ attributes.centerImageUrl ? (
								<img src={ attributes.centerImageUrl } alt={ attributes.centerImageAlt || '' } />
							) : (
								<span className="wpext-press-logos__center-placeholder">Logo</span>
							) }
						</div>
						{ logos.map( ( logo, index ) => (
							<div key={ index } className={ `wpext-press-logos__logo wpext-press-logos__logo--${ LOGO_POSITIONS[ index % 4 ] }` }>
								{ logo.imageUrl ? (
									<img src={ logo.imageUrl } alt={ logo.imageAlt || '' } />
								) : (
									<span className="wpext-press-logos__logo-placeholder">{ logo.imageAlt || 'Logo' }</span>
								) }
							</div>
						) ) }
					</div>
				</div>
			</section>
		</>
	);
}
